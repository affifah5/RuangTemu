<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\CounselingSessionController;
use App\Http\Controllers\KonselorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Fitur untuk pengguna yang sudah login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Chatbot Ruang Temu - n8n dan Hermes AI Agent
    Route::get('/chat', [ChatController::class, 'index'])
        ->name('chat.index');

    Route::post('/chat', [ChatController::class, 'store'])
        ->name('chat.store');

    Route::post('/chat/send', [ChatController::class, 'send'])
        ->middleware('throttle:20,1')
        ->name('chat.send');

    Route::get('/chat/{session}', [ChatController::class, 'show'])
        ->name('chat.show');

    Route::delete('/chat/{session}', [ChatController::class, 'destroy'])
        ->name('chat.destroy');

    // Pemesanan sesi konseling sebaya
    Route::get('/konseling', [CounselingSessionController::class, 'index'])
        ->name('counseling.index');

    Route::post('/konseling', [CounselingSessionController::class, 'store'])
        ->name('counseling.store');
});

/*
|--------------------------------------------------------------------------
| Panel konselor dan admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:konselor,admin'])
    ->prefix('konselor')
    ->name('konselor.')
    ->group(function () {

        Route::get('/alerts', [KonselorController::class, 'alerts'])
            ->name('alerts');

        Route::patch('/alerts/{alert}', [KonselorController::class, 'handleAlert'])
            ->name('alerts.handle');

        Route::get('/sesi', [KonselorController::class, 'sessions'])
            ->name('sessions');

        Route::patch('/sesi/{session}', [KonselorController::class, 'confirmSession'])
            ->name('sessions.confirm');
    });

require __DIR__ . '/auth.php';