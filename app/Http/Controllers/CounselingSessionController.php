<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use Illuminate\Http\Request;

class CounselingSessionController extends Controller
{
    /**
     * Halaman konseling: form jadwal temu + daftar jadwal milik mahasiswa.
     */
    public function index()
    {
        $sessions = CounselingSession::with('counselor')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('counseling.index', compact('sessions'));
    }

    /**
     * Menyimpan jadwal temu (status awal: pending).
     * Konselor ditentukan nanti, saat konselor mengonfirmasi jadwal.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'topic'        => ['required', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date', 'after:now'],
        ], [
            'topic.required'        => 'Tulis topik singkat yang ingin kamu ceritakan.',
            'topic.max'             => 'Topik maksimal 255 karakter.',
            'scheduled_at.required' => 'Pilih tanggal dan jam sesi.',
            'scheduled_at.date'     => 'Format tanggal dan jam tidak valid.',
            'scheduled_at.after'    => 'Pilih waktu yang masih akan datang.',
        ]);

        CounselingSession::create($data + [
            'user_id' => auth()->id(),
            'status'  => 'pending',
        ]);

        return redirect()
            ->route('counseling.index')
            ->with('success', 'Jadwal berhasil dibuat. Tunggu konfirmasi dari konselor ya.');
    }
}