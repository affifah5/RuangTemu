<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Models\CrisisAlert;

class KonselorController extends Controller
{
    public function alerts()
    {
        $alerts = CrisisAlert::with('user')
            ->where('status', 'open')
            ->latest()
            ->get();

        return view('konselor.alerts', compact('alerts'));
    }

    public function handleAlert(CrisisAlert $alert)
    {
        $alert->update(['status' => 'handled']);

        return back();
    }

    /**
     * Daftar jadwal: yang belum punya konselor (bisa diambil siapa saja)
     * dan yang sudah diambil oleh konselor yang sedang login.
     */
    public function sessions()
    {
        $sessions = CounselingSession::with('user')
            ->where(function ($query) {
                $query->whereNull('counselor_id')
                      ->orWhere('counselor_id', auth()->id());
            })
            ->orderBy('scheduled_at')
            ->get();

        return view('konselor.sessions', compact('sessions'));
    }

    /**
     * Konfirmasi jadwal. Konselor yang menekan tombol ini
     * otomatis menjadi konselor untuk jadwal tersebut.
     */
    public function confirmSession(CounselingSession $session)
    {
        // Jadwal yang sudah diambil konselor lain tidak boleh diambil alih.
        abort_unless(
            is_null($session->counselor_id) || (int) $session->counselor_id === (int) auth()->id(),
            403
        );

        if ($session->status === 'pending') {
            $session->update([
                'status'       => 'confirmed',
                'counselor_id' => auth()->id(),
            ]);
        }

        return back();
    }
}