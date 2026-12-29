<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class N8nService
{
    public function chat(string $sessionId, int $userId, string $message): array
    {
        try {
            $response = Http::withHeaders(['X-N8N-SECRET' => config('services.n8n.secret')])
                ->timeout(60)
                ->post(config('services.n8n.chat_webhook'), [
                    'session_id' => $sessionId,
                    'user_id'    => $userId,
                    'message'    => $message,
                ]);

            if ($response->successful()) {
                return [
                    'reply'     => $response->json('reply', 'Maaf, aku belum bisa menjawab saat ini.'),
                    'is_crisis' => (bool) $response->json('is_crisis', false),
                ];
            }

            Log::warning('n8n error', ['status' => $response->status()]);
        } catch (\Throwable $e) {
            Log::error('n8n exception: ' . $e->getMessage());
        }

        return [
            'reply'     => 'Maaf, layanan AI sedang bermasalah. Coba lagi sebentar atau booking sesi dengan peer counselor ya.',
            'is_crisis' => false,
        ];
    }
}