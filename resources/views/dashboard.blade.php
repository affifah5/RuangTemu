<x-app-layout>
    @php
        $hour = now()->hour;
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        $firstName = \Illuminate\Support\Str::of(Auth::user()->name)->trim()->before(' ');
        $initial = mb_strtoupper(mb_substr(Auth::user()->name, 0, 1));
        $today = now()->translatedFormat('l, d F Y');

        $quotes = [
            'Tidak apa-apa untuk tidak baik-baik saja. Kamu tidak sendirian.',
            'Langkah kecil hari ini tetap sebuah kemajuan.',
            'Beristirahat bukan berarti menyerah.',
            'Perasaanmu valid, sekecil apa pun itu.',
            'Meminta bantuan adalah tanda keberanian.',
            'Kamu sudah berusaha sebaik yang kamu bisa hari ini.',
            'Pelan-pelan saja, kamu tidak harus sempurna.',
        ];
        $quote = $quotes[now()->dayOfYear % count($quotes)];

        $nextSession = \App\Models\CounselingSession::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->first();

        $chatCount = \App\Models\ChatSession::where('user_id', Auth::id())->count();
        $sessionCount = \App\Models\CounselingSession::where('user_id', Auth::id())->count();

        $recentChats = \App\Models\ChatSession::where('user_id', Auth::id())
            ->orderByDesc('updated_at')
            ->limit(4)
            ->get(['id', 'title', 'updated_at']);
    @endphp

    <style>
        .dh { max-width: 1120px; margin: 0 auto; padding: 32px 20px 16px; display: grid; gap: 34px; }

        /* ---------- Hero ---------- */
        .dh-hero { position: relative; display: grid; grid-template-columns: 1.45fr 1fr; gap: 36px; align-items: center; overflow: hidden; padding: 52px; border-radius: 32px; color: #fff;
            background:
                radial-gradient(circle at 12% 18%, rgba(255, 255, 255, .13) 0, rgba(255, 255, 255, 0) 38%),
                linear-gradient(135deg, #6E8266 0%, #8A9C7F 55%, #9BAB8C 100%);
            box-shadow: 0 22px 46px rgba(101, 120, 94, .26); }
        .dh-hero::before { content: ""; position: absolute; inset: 0; pointer-events: none; opacity: .5;
            background-image: radial-gradient(rgba(255, 255, 255, .22) 1.2px, transparent 1.3px); background-size: 26px 26px;
            -webkit-mask-image: linear-gradient(120deg, transparent 35%, #000 100%); mask-image: linear-gradient(120deg, transparent 35%, #000 100%); }
        .dh-blob { position: absolute; border-radius: 50%; pointer-events: none; }
        .dh-blob-a { top: -110px; right: -70px; width: 340px; height: 340px; background: #fff; opacity: .09; }
        .dh-blob-b { bottom: -130px; left: 36%; width: 270px; height: 270px; background: #A3B18A; opacity: .38; }
        .dh-hero > div, .dh-hero > aside { position: relative; z-index: 1; }

        .dh-pill { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border: 1px solid rgba(255, 255, 255, .3); border-radius: 999px; background: rgba(255, 255, 255, .12); font-size: 12px; font-weight: 600; letter-spacing: .06em; color: #F4F5EC; }
        .dh-pill i { width: 8px; height: 8px; border-radius: 50%; background: #D8E6BE; box-shadow: 0 0 0 4px rgba(216, 230, 190, .25); }
        .dh-hero h1 { margin: 18px 0 0; font-size: 40px; font-weight: 700; line-height: 1.14; letter-spacing: -.015em; }
        .dh-date { margin: 12px 0 0; font-size: 14px; font-weight: 500; color: rgba(255, 255, 255, .78); }
        .dh-lead { max-width: 480px; margin: 16px 0 0; font-size: 16px; line-height: 1.75; color: rgba(255, 255, 255, .92); }
        .dh-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
        .dh-btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 24px; border-radius: 16px; font-size: 15px; font-weight: 600; text-decoration: none; transition: transform .18s, background .18s, box-shadow .18s; }
        .dh-btn svg { width: 18px; height: 18px; }
        .dh-btn-primary { background: #F6F3EB; color: #65503B; box-shadow: 0 8px 20px rgba(0, 0, 0, .14); }
        .dh-btn-primary:hover { background: #fff; transform: translateY(-2px); }
        .dh-btn-ghost { border: 1.5px solid rgba(255, 255, 255, .55); color: #fff; }
        .dh-btn-ghost:hover { background: rgba(255, 255, 255, .14); transform: translateY(-2px); }

        .dh-quote { padding: 28px; border: 1px solid rgba(255, 255, 255, .3); border-radius: 26px; background: rgba(255, 255, 255, .14); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
        .dh-quote-mark { display: block; height: 34px; font-size: 56px; font-weight: 700; line-height: .9; color: rgba(255, 255, 255, .5); font-family: Georgia, serif; }
        .dh-quote p { margin: 6px 0 0; font-size: 20px; font-weight: 500; line-height: 1.55; }
        .dh-quote small { display: flex; align-items: center; gap: 10px; margin-top: 18px; font-size: 12px; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: rgba(255, 255, 255, .8); }
        .dh-avatar { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; background: #F6F3EB; font-size: 13px; font-weight: 700; letter-spacing: 0; color: #65785E; }

        /* ---------- Ringkasan ---------- */
        .dh-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .dh-stat { position: relative; display: flex; align-items: center; gap: 16px; overflow: hidden; padding: 22px 24px; border: 1px solid #E1E5D9; border-radius: 22px; background: #fff; box-shadow: 0 6px 20px rgba(53, 69, 54, .05); }
        .dh-stat::after { content: ""; position: absolute; left: 0; top: 22px; bottom: 22px; width: 4px; border-radius: 0 4px 4px 0; background: #A3B18A; }
        .dh-stat:nth-child(2)::after { background: #C5AD91; }
        .dh-stat:nth-child(3)::after { background: #788B70; }
        .dh-stat-icon { display: flex; align-items: center; justify-content: center; flex: none; width: 50px; height: 50px; border-radius: 16px; background: #E9EDE4; color: #788B70; }
        .dh-stat:nth-child(2) .dh-stat-icon { background: #F1E7DA; color: #8B6F50; }
        .dh-stat-icon svg { width: 25px; height: 25px; }
        .dh-stat-label { margin: 0; font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: #8A8478; }
        .dh-stat-value { margin: 5px 0 0; font-size: 19px; font-weight: 700; color: #65503B; }
        .dh-stat-note { margin: 2px 0 0; font-size: 13px; color: #777064; }

        /* ---------- Judul bagian ---------- */
        .dh-section-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
        .dh-section-title { margin: 0; font-size: 23px; font-weight: 700; letter-spacing: -.01em; color: #65503B; }
        .dh-section-sub { margin: 6px 0 0; font-size: 14px; color: #777064; }

        /* ---------- Kartu layanan ---------- */
        .dh-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .dh-card { position: relative; display: flex; flex-direction: column; overflow: hidden; padding: 30px; border: 1px solid #E1E5D9; border-radius: 26px; background: #fff; text-decoration: none; box-shadow: 0 6px 20px rgba(53, 69, 54, .05); transition: transform .22s, box-shadow .22s, border-color .22s; }
        .dh-card::before { content: ""; position: absolute; top: -60px; right: -50px; width: 190px; height: 190px; border-radius: 50%; background: #E9EDE4; opacity: .7; transition: transform .35s; }
        .dh-card > * { position: relative; }
        .dh-card:hover { transform: translateY(-5px); border-color: #A3B18A; box-shadow: 0 18px 36px rgba(53, 69, 54, .11); }
        .dh-card:hover::before { transform: scale(1.12); }
        .dh-card-icon { display: flex; align-items: center; justify-content: center; width: 58px; height: 58px; border-radius: 19px; background: #788B70; color: #fff; box-shadow: 0 8px 18px rgba(120, 139, 112, .3); }
        .dh-card-icon svg { width: 28px; height: 28px; }
        .dh-card h3 { margin: 22px 0 0; font-size: 20px; font-weight: 700; color: #65503B; }
        .dh-card p { margin: 8px 0 0; font-size: 14px; line-height: 1.75; color: #777064; }
        .dh-card-link { display: inline-flex; align-items: center; gap: 8px; margin-top: 24px; font-size: 14px; font-weight: 600; color: #65785E; }
        .dh-card-link svg { width: 16px; height: 16px; transition: transform .2s; }
        .dh-card:hover .dh-card-link svg { transform: translateX(5px); }

        .dh-card-warm::before { background: #F1E7DA; }
        .dh-card-warm:hover { border-color: #C5AD91; }
        .dh-card-warm .dh-card-icon { background: #8B6F50; box-shadow: 0 8px 18px rgba(139, 111, 80, .3); }
        .dh-card-warm .dh-card-link { color: #8B6F50; }

        .dh-card-alert { background: #FDF6F1; border-color: #E8CFC0; }
        .dh-card-alert::before { background: #F3DDD0; }
        .dh-card-alert:hover { border-color: #D9AE97; }
        .dh-card-alert .dh-card-icon { background: #B66A4F; box-shadow: 0 8px 18px rgba(182, 106, 79, .28); }
        .dh-card-alert h3, .dh-card-alert .dh-card-link { color: #80513E; }
        .dh-card-alert p { color: #8A6552; }

        /* ---------- Dua kolom: riwayat + latihan napas ---------- */
        .dh-duo { display: grid; grid-template-columns: 1.1fr 1fr; gap: 20px; }
        .dh-panel { padding: 28px; border: 1px solid #E1E5D9; border-radius: 26px; background: #fff; box-shadow: 0 6px 20px rgba(53, 69, 54, .05); }
        .dh-panel h3 { margin: 0; font-size: 19px; font-weight: 700; color: #65503B; }
        .dh-panel-sub { margin: 6px 0 18px; font-size: 13px; line-height: 1.6; color: #777064; }
        .dh-recent { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; }
        .dh-recent a { display: flex; align-items: center; gap: 14px; padding: 12px 14px; border: 1px solid #EDEFE8; border-radius: 16px; background: #FAFAF6; text-decoration: none; transition: background .18s, border-color .18s, transform .18s; }
        .dh-recent a:hover { background: #F2F5EE; border-color: #C9D4C1; transform: translateX(3px); }
        .dh-recent-icon { display: flex; align-items: center; justify-content: center; flex: none; width: 40px; height: 40px; border-radius: 13px; background: #E9EDE4; color: #788B70; }
        .dh-recent-icon svg { width: 20px; height: 20px; }
        .dh-recent-text { min-width: 0; flex: 1; }
        .dh-recent-title { display: block; overflow: hidden; font-size: 14px; font-weight: 600; color: #344B3A; text-overflow: ellipsis; white-space: nowrap; }
        .dh-recent-time { display: block; margin-top: 2px; font-size: 12px; color: #8A8478; }
        .dh-recent-arrow { flex: none; width: 16px; height: 16px; color: #A39D90; }
        .dh-empty { padding: 22px; border: 1.5px dashed #D5DCCE; border-radius: 18px; background: #FAFAF6; text-align: center; font-size: 14px; line-height: 1.7; color: #777064; }
        .dh-empty a { font-weight: 600; color: #65785E; }

        .dh-breath { display: flex; flex-direction: column; align-items: center; text-align: center; background: linear-gradient(180deg, #F4F7F0 0%, #fff 70%); }
        .dh-stage { position: relative; display: flex; align-items: center; justify-content: center; width: 190px; height: 190px; margin: 4px 0 6px; }
        .dh-ring { position: absolute; inset: 0; border: 1.5px dashed #BFCBB6; border-radius: 50%; }
        .dh-orb { width: 128px; height: 128px; border-radius: 50%; background: radial-gradient(circle at 35% 30%, #B7C6A6, #788B70 70%); box-shadow: 0 10px 30px rgba(120, 139, 112, .35); transform: scale(.62); transition: transform 1s ease-in-out; }
        .dh-orb[data-phase="in"] { transform: scale(1.12); transition-duration: 4s; }
        .dh-orb[data-phase="hold"] { transform: scale(1.12); transition-duration: .3s; }
        .dh-orb[data-phase="out"] { transform: scale(.62); transition-duration: 6s; }
        .dh-breath-label { min-height: 26px; margin: 6px 0 0; font-size: 17px; font-weight: 600; color: #65503B; }
        .dh-breath-btn { margin-top: 14px; padding: 11px 28px; border: 0; border-radius: 14px; background: #788B70; font-family: inherit; font-size: 14px; font-weight: 600; color: #fff; cursor: pointer; box-shadow: 0 6px 14px rgba(120, 139, 112, .28); transition: background .18s, transform .18s; }
        .dh-breath-btn:hover { background: #65785E; transform: translateY(-1px); }
        .dh-breath-note { margin: 14px 0 0; font-size: 12px; line-height: 1.6; color: #8A8478; }

        /* ---------- Pengingat ---------- */
        .dh-care { display: flex; align-items: flex-start; gap: 18px; padding: 28px 30px; border: 1px solid #DDD0B9; border-radius: 26px; background: linear-gradient(135deg, #F4ECE0 0%, #EFE3D2 100%); }
        .dh-care-icon { display: flex; align-items: center; justify-content: center; flex: none; width: 48px; height: 48px; border-radius: 16px; background: rgba(255, 255, 255, .65); color: #8B6F50; }
        .dh-care-icon svg { width: 25px; height: 25px; }
        .dh-care h4 { margin: 0; font-size: 16px; font-weight: 700; color: #65503B; }
        .dh-care p { margin: 8px 0 0; font-size: 14px; line-height: 1.75; color: #756653; }

        @media (max-width: 960px) {
            .dh-hero { grid-template-columns: 1fr; padding: 38px 30px; }
            .dh-hero h1 { font-size: 33px; }
            .dh-stats { grid-template-columns: 1fr; }
            .dh-duo { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .dh { padding: 20px 14px 8px; gap: 28px; }
            .dh-grid { grid-template-columns: 1fr; }
            .dh-hero { padding: 30px 22px; border-radius: 26px; }
            .dh-hero h1 { font-size: 28px; }
            .dh-card, .dh-panel { padding: 24px 20px; }
            .dh-care { padding: 22px 20px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .dh-card, .dh-card::before, .dh-btn, .dh-card-link svg, .dh-recent a, .dh-orb, .dh-breath-btn { transition: none; }
            .dh-card:hover, .dh-btn:hover, .dh-recent a:hover { transform: none; }
        }
    </style>

    <div class="dh">

        {{-- Sambutan --}}
        <section class="dh-hero">
            <span class="dh-blob dh-blob-a"></span>
            <span class="dh-blob dh-blob-b"></span>

            <div>
                <span class="dh-pill"><i></i> Ruang aman untukmu</span>
                <h1>{{ $greeting }}, {{ $firstName }}.<br>Senang kamu di sini.</h1>
                <p class="dh-date">{{ $today }}</p>
                <p class="dh-lead">
                    Setiap perasaanmu berarti. Ceritakan apa yang sedang kamu rasakan
                    dan temukan dukungan yang kamu butuhkan di Ruang Temu.
                </p>

                <div class="dh-actions">
                    <a href="{{ route('chat.index') }}" class="dh-btn dh-btn-primary">
                        Mulai bercerita
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('counseling.index') }}" class="dh-btn dh-btn-ghost">
                        Buat jadwal temu
                    </a>
                </div>
            </div>

            <aside class="dh-quote" aria-label="Pengingat hari ini">
                <span class="dh-quote-mark" aria-hidden="true">&ldquo;</span>
                <p>{{ $quote }}</p>
                <small>
                    <span class="dh-avatar">{{ $initial }}</span>
                    Pengingat hari ini
                </small>
            </aside>
        </section>

        {{-- Ringkasan --}}
        <section class="dh-stats" aria-label="Ringkasan aktivitasmu">
            <div class="dh-stat">
                <div class="dh-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </div>
                <div>
                    <p class="dh-stat-label">Jadwal terdekat</p>
                    @if ($nextSession)
                        <p class="dh-stat-value">{{ $nextSession->scheduled_at->translatedFormat('d M Y · H:i') }}</p>
                        <p class="dh-stat-note">{{ $nextSession->status === 'confirmed' ? 'Sudah dikonfirmasi' : 'Menunggu konfirmasi' }}</p>
                    @else
                        <p class="dh-stat-value">Belum ada</p>
                        <p class="dh-stat-note">Buat jadwal temu kapan saja</p>
                    @endif
                </div>
            </div>

            <div class="dh-stat">
                <div class="dh-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.4A8 8 0 1 1 21 12z"/></svg>
                </div>
                <div>
                    <p class="dh-stat-label">Percakapan AI</p>
                    <p class="dh-stat-value">{{ $chatCount }}</p>
                    <p class="dh-stat-note">Sesi bercerita</p>
                </div>
            </div>

            <div class="dh-stat">
                <div class="dh-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                </div>
                <div>
                    <p class="dh-stat-label">Jadwal konseling</p>
                    <p class="dh-stat-value">{{ $sessionCount }}</p>
                    <p class="dh-stat-note">Total permintaanmu</p>
                </div>
            </div>
        </section>

        {{-- Pilihan layanan --}}
        <section>
            <div class="dh-section-head">
                <div>
                    <h2 class="dh-section-title">Apa yang ingin kamu lakukan?</h2>
                    <p class="dh-section-sub">Pilih layanan yang sesuai dengan kebutuhanmu.</p>
                </div>
            </div>

            <div class="dh-grid">
                <a href="{{ route('chat.index') }}" class="dh-card">
                    <div class="dh-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.4A8 8 0 1 1 21 12z"/></svg>
                    </div>
                    <h3>Teman Sebaya AI</h3>
                    <p>
                        Ceritakan apa yang kamu rasakan. Dapatkan teman berbicara yang
                        merespons dengan hangat dan tanpa menghakimi.
                    </p>
                    <span class="dh-card-link">
                        Buka chatbot
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </a>

                <a href="{{ route('counseling.index') }}" class="dh-card dh-card-warm">
                    <div class="dh-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                    </div>
                    <h3>Konseling Sebaya</h3>
                    <p>
                        Jadwalkan sesi konseling dengan konselor sebaya untuk
                        mendapatkan dukungan secara langsung.
                    </p>
                    <span class="dh-card-link">
                        Buat jadwal
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                </a>
            </div>
        </section>

        {{-- Percakapan terakhir + latihan napas --}}
        <section class="dh-duo">
            <div class="dh-panel">
                <h3>Percakapan terakhir</h3>
                <p class="dh-panel-sub">Lanjutkan cerita yang sempat tertunda.</p>

                @if ($recentChats->isEmpty())
                    <div class="dh-empty">
                        Belum ada percakapan.<br>
                        <a href="{{ route('chat.index') }}">Mulai bercerita sekarang</a>
                    </div>
                @else
                    <ul class="dh-recent">
                        @foreach ($recentChats as $chat)
                            <li>
                                <a href="{{ route('chat.show', $chat->id) }}">
                                    <span class="dh-recent-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.4A8 8 0 1 1 21 12z"/></svg>
                                    </span>
                                    <span class="dh-recent-text">
                                        <span class="dh-recent-title">{{ $chat->title }}</span>
                                        <span class="dh-recent-time">{{ $chat->updated_at->diffForHumans() }}</span>
                                    </span>
                                    <svg class="dh-recent-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="dh-panel dh-breath">
                <h3>Tarik napas sejenak</h3>
                <p class="dh-panel-sub">Ikuti lingkaran untuk menenangkan diri selama satu menit.</p>

                <div class="dh-stage" aria-hidden="true">
                    <span class="dh-ring"></span>
                    <span id="breathOrb" class="dh-orb" data-phase="idle"></span>
                </div>

                <p id="breathLabel" class="dh-breath-label" aria-live="polite">Siap?</p>
                <button type="button" id="breathBtn" class="dh-breath-btn">Mulai</button>
                <p class="dh-breath-note">
                    Tarik napas 4 detik, tahan 2 detik, hembuskan pelan 6 detik.
                </p>
            </div>
        </section>

        {{-- Layanan khusus konselor dan admin --}}
        @if (in_array(Auth::user()->role, ['konselor', 'admin']))
            <section>
                <div class="dh-section-head">
                    <div>
                        <h2 class="dh-section-title">Panel Konselor</h2>
                        <p class="dh-section-sub">Kelola permintaan konseling dan pantau kebutuhan mahasiswa.</p>
                    </div>
                </div>

                <div class="dh-grid">
                    <a href="{{ route('konselor.alerts') }}" class="dh-card dh-card-alert">
                        <div class="dh-card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.5"/><path d="M5.6 5.6l3.9 3.9M14.5 14.5l3.9 3.9M18.4 5.6l-3.9 3.9M9.5 14.5l-3.9 3.9"/></svg>
                        </div>
                        <h3>Alert Krisis</h3>
                        <p>
                            Periksa laporan atau kondisi mahasiswa yang membutuhkan
                            tindak lanjut segera.
                        </p>
                        <span class="dh-card-link">
                            Lihat alert
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </span>
                    </a>

                    <a href="{{ route('konselor.sessions') }}" class="dh-card">
                        <div class="dh-card-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M8 3v4M16 3v4M3.5 10h17"/></svg>
                        </div>
                        <h3>Sesi Saya</h3>
                        <p>
                            Lihat dan tindak lanjuti permintaan sesi konseling dari mahasiswa.
                        </p>
                        <span class="dh-card-link">
                            Lihat sesi
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </span>
                    </a>
                </div>
            </section>
        @endif

        {{-- Pengingat keamanan --}}
        <section class="dh-care">
            <div class="dh-care-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19c0-8 5-13 14-14 0 9-5 14-13 14z"/><path d="M5 19c2-4 5-7 9-9"/></svg>
            </div>
            <div>
                <h4>Kamu tidak harus menghadapi semuanya sendirian</h4>
                <p>
                    Ruang Temu merupakan layanan dukungan awal, bukan pengganti psikolog
                    atau tenaga profesional. Jika kamu merasa tidak aman atau berada dalam
                    bahaya, hubungi orang tepercaya dan layanan darurat setempat.
                </p>
            </div>
        </section>

    </div>

    <script>
        (function () {
            var btn = document.getElementById('breathBtn');
            var orb = document.getElementById('breathOrb');
            var label = document.getElementById('breathLabel');
            if (!btn || !orb || !label) return;

            // [teks, durasi (ms), fase]
            var phases = [
                ['Tarik napas…', 4000, 'in'],
                ['Tahan…', 2000, 'hold'],
                ['Hembuskan pelan…', 6000, 'out']
            ];
            var timer = null;
            var running = false;
            var index = 0;

            function step() {
                var phase = phases[index];
                label.textContent = phase[0];
                orb.setAttribute('data-phase', phase[2]);

                timer = setTimeout(function () {
                    index = (index + 1) % phases.length;
                    step();
                }, phase[1]);
            }

            btn.addEventListener('click', function () {
                if (running) {
                    clearTimeout(timer);
                    running = false;
                    orb.setAttribute('data-phase', 'idle');
                    label.textContent = 'Siap?';
                    btn.textContent = 'Mulai';
                } else {
                    running = true;
                    index = 0;
                    btn.textContent = 'Berhenti';
                    step();
                }
            });
        })();
    </script>
</x-app-layout>