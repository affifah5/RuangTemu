<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\CrisisAlert;
use App\Services\CrisisDetector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Halaman chatbot: percakapan baru + daftar riwayat di sisi kiri.
     */
    public function index()
    {
        return view('chat.index', [
            'sessions'      => $this->sessionList(),
            'activeSession' => null,
            'messages'      => [],
        ]);
    }

    /**
     * Tombol lama "percakapan baru" cukup membuka halaman chatbot kosong.
     * Sesi baru dibuat otomatis saat pesan pertama dikirim (lihat send).
     */
    public function store(Request $request)
    {
        return redirect()->route('chat.index');
    }

    /**
     * Membuka kembali percakapan lama beserta seluruh pesannya.
     */
    public function show($session)
    {
        $chatSession = $this->ownedSession($session);

        $messages = $chatSession->messages()
            ->orderBy('id')
            ->get()
            ->map(function ($message) {
                try {
                    $content = $message->content;
                } catch (\Throwable $e) {
                    // Pesan lama yang tidak bisa didekripsi (misalnya APP_KEY berubah).
                    $content = '[Pesan lama tidak dapat ditampilkan]';
                }

                return [
                    'role'    => $message->role,
                    'content' => $content,
                ];
            })
            ->values()
            ->all();

        return view('chat.index', [
            'sessions'      => $this->sessionList(),
            'activeSession' => $chatSession,
            'messages'      => $messages,
        ]);
    }

    /**
     * Menghapus satu percakapan beserta semua pesannya.
     */
    public function destroy(Request $request, $session)
    {
        $chatSession = $this->ownedSession($session);

        $chatSession->messages()->delete();
        $chatSession->delete();

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->route('chat.index');
    }

    /**
     * Mengirim pesan mahasiswa ke n8n (Hermes AI Agent),
     * menyimpan percakapan, dan membuat alert jika terdeteksi krisis.
     */
    public function send(Request $request, CrisisDetector $detector, $session = null)
    {
        $validated = $request->validate([
            'session_id' => 'nullable|integer',
            'messages' => 'required|array|min:1|max:20',
            'messages.*.role' => 'required|in:user,assistant',
            'messages.*.content' => 'required|string|max:4000',
        ]);

        // Pesan terakhir harus berasal dari pengguna.
        $lastMessage = end($validated['messages']);

        if (($lastMessage['role'] ?? null) !== 'user') {
            return response()->json([
                'error' => 'Pesan terakhir harus berasal dari pengguna.',
            ], 422);
        }

        // Ambil URL webhook dari konfigurasi Laravel.
        $webhookUrl = config('services.n8n.webhook_url');

        if (empty($webhookUrl)) {
            return response()->json([
                'error' => 'URL webhook n8n belum dikonfigurasi. Periksa file .env.',
            ], 500);
        }

        $userId = (int) $request->user()->id;
        $chatSession = null;
        $isCrisis = false;

        /*
         * Instruksi untuk chatbot konseling sebaya.
         * Dikirim bersama riwayat percakapan agar workflow AI
         * mengetahui konteks aplikasi.
         */
        $systemPrompt = implode(' ', [
            'Kamu adalah Teman Sebaya AI di Ruang Temu,',
            'sebuah layanan dukungan awal untuk mahasiswa.',
            'Gunakan bahasa Indonesia yang hangat, santai, empatik,',
            'tidak menghakimi, dan mudah dipahami.',
            'Dengarkan cerita pengguna dan bantu mereka mengeksplorasi',
            'perasaan serta pilihan langkah yang aman.',
            'Jangan mengaku sebagai psikolog atau manusia.',
            'Jangan memberikan diagnosis atau menjanjikan kerahasiaan mutlak.',
            'Jika pengguna berada dalam bahaya langsung atau berisiko',
            'menyakiti diri sendiri maupun orang lain, tanggapi dengan serius,',
            'dorong mereka segera menghubungi orang tepercaya dan layanan',
            'darurat setempat. Layanan ini bukan pengganti bantuan profesional.',
        ]);

        $messages = array_merge(
            [
                [
                    'role' => 'system',
                    'content' => $systemPrompt,
                ],
            ],
            $validated['messages']
        );

        try {
            // 1. Cari sesi milik pengguna, atau buat sesi baru.
            if (! empty($validated['session_id'])) {
                $chatSession = ChatSession::where('id', $validated['session_id'])
                    ->where('user_id', $userId)
                    ->first();
            }

            if (! $chatSession) {
                $chatSession = ChatSession::create([
                    'user_id' => $userId,
                    'title' => Str::limit($lastMessage['content'], 40),
                ]);
            }

            // 2. Simpan pesan mahasiswa dan deteksi krisis di sisi Laravel.
            //    Dilakukan SEBELUM memanggil n8n, supaya alert tetap tercatat
            //    walaupun n8n atau Hermes sedang bermasalah.
            $isCrisis = $detector->check($lastMessage['content']);

            $userMessage = ChatMessage::create([
                'chat_session_id' => $chatSession->id,
                'role' => 'user',
                'content' => $lastMessage['content'],
                'is_crisis' => $isCrisis,
            ]);

            $chatSession->touch();

            if ($isCrisis) {
                $this->raiseCrisisAlert($userId, $userMessage);
            }

            // 3. Kirim ke n8n beserta header rahasia.
            $response = Http::acceptJson()
                ->asJson()
                ->withHeaders([
                    'X-N8N-SECRET' => (string) config('services.n8n.secret'),
                ])
                ->timeout(60)
                ->post($webhookUrl, [
                    'messages' => $messages,
                    'message' => $lastMessage['content'],
                    'source' => 'ruang-temu',
                    'user_id' => (string) $userId,
                    'session_id' => (string) $chatSession->id,
                ]);

            if (! $response->successful()) {
                Log::error('Webhook n8n gagal merespons.', [
                    'status' => $response->status(),
                ]);

                return $this->failure(
                    'Layanan AI belum dapat menjawab. Silakan coba lagi.',
                    502,
                    $chatSession,
                    $isCrisis
                );
            }

            $data = $response->json();

            if (! is_array($data)) {
                return $this->failure(
                    'Format respons dari n8n tidak valid.',
                    502,
                    $chatSession,
                    $isCrisis
                );
            }

            // n8n bisa mengembalikan objek tunggal atau array item.
            $item = isset($data[0]) && is_array($data[0]) ? $data[0] : $data;

            $reply = data_get($item, 'reply')
                ?? data_get($item, 'output')
                ?? data_get($item, 'text')
                ?? data_get($item, 'response');

            if (! is_string($reply) || trim($reply) === '') {
                Log::warning('Respons n8n tidak memiliki teks balasan.');

                return $this->failure(
                    'Balasan AI kosong. Periksa output workflow n8n.',
                    502,
                    $chatSession,
                    $isCrisis
                );
            }

            // 4. Jika n8n yang mendeteksi krisis (dan Laravel belum), catat alert.
            $n8nCrisis = filter_var(
                data_get($item, 'is_crisis', false),
                FILTER_VALIDATE_BOOLEAN
            );

            if ($n8nCrisis && ! $isCrisis) {
                $isCrisis = true;
                $this->raiseCrisisAlert($userId, $userMessage);
            }

            // 5. Simpan balasan Hermes.
            ChatMessage::create([
                'chat_session_id' => $chatSession->id,
                'role' => 'assistant',
                'content' => trim($reply),
                'is_crisis' => false,
            ]);

            $chatSession->touch();

            return response()->json([
                'reply' => trim($reply),
                'is_crisis' => $isCrisis,
                'session_id' => $chatSession->id,
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Tidak dapat terhubung ke webhook n8n.', [
                'message' => $e->getMessage(),
            ]);

            return $this->failure(
                'Tidak dapat terhubung ke n8n. Pastikan n8n sedang berjalan dan URL webhook benar.',
                502,
                $chatSession,
                $isCrisis
            );

        } catch (\Throwable $e) {
            Log::error('Terjadi kesalahan pada chatbot Ruang Temu.', [
                'message' => $e->getMessage(),
            ]);

            return $this->failure(
                'Terjadi kesalahan saat memproses pesan. Silakan coba lagi.',
                500,
                $chatSession,
                $isCrisis
            );
        }
    }

    /**
     * Daftar riwayat percakapan milik pengguna (terbaru di atas).
     */
    private function sessionList()
    {
        return ChatSession::where('user_id', auth()->id())
            ->orderByDesc('updated_at')
            ->get(['id', 'title', 'updated_at']);
    }

    /**
     * Ambil sesi, tetapi hanya jika milik pengguna yang sedang login.
     */
    private function ownedSession($id): ChatSession
    {
        return ChatSession::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
    }

    /**
     * Tandai pesan sebagai krisis dan buat alert untuk konselor.
     * firstOrCreate mencegah alert ganda untuk pesan yang sama.
     */
    private function raiseCrisisAlert(int $userId, ChatMessage $message): void
    {
        $message->update(['is_crisis' => true]);

        CrisisAlert::firstOrCreate(
            ['chat_message_id' => $message->id],
            ['user_id' => $userId, 'status' => 'open']
        );
    }

    /**
     * Respons galat yang tetap membawa session_id dan status krisis,
     * supaya tampilan chat bisa menampilkan pesan peduli walaupun AI gagal.
     */
    private function failure(
        string $error,
        int $status,
        ?ChatSession $chatSession,
        bool $isCrisis
    ): JsonResponse {
        return response()->json([
            'error' => $error,
            'is_crisis' => $isCrisis,
            'session_id' => $chatSession?->id,
        ], $status);
    }
}