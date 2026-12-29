<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar | Ruang Temu</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sage: #788B70;
            --sage-dark: #65785E;
            --sage-light: #A3B18A;
            --sage-pale: #E9EDE4;
            --brown-dark: #65503B;
            --cream: #F6F3EB;
            --text: #354536;
            --muted: #777064;
            --border: #E1E5D9;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: var(--cream);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .rt-auth {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 24px;
            align-items: stretch;
            min-height: 100vh;
            max-width: 1120px;
            margin: 0 auto;
            padding: 24px;
        }

        /* Panel sambutan (sama seperti kartu sambutan di dashboard) */
        .rt-hero {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 40px;
            border-radius: 24px;
            background: var(--sage);
            color: #fff;
            box-shadow: 0 10px 28px rgba(53, 69, 54, 0.16);
        }
        .rt-hero::before,
        .rt-hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .rt-hero::before {
            top: -64px;
            right: -40px;
            width: 256px;
            height: 256px;
            background: #fff;
            opacity: 0.1;
        }
        .rt-hero::after {
            bottom: -70px;
            right: 140px;
            width: 192px;
            height: 192px;
            background: var(--sage-light);
            opacity: 0.4;
        }
        .rt-hero > * { position: relative; z-index: 1; }

        .rt-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 700;
            text-decoration: none;
            color: inherit;
        }
        .rt-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: var(--cream);
            color: var(--sage);
            font-size: 23px;
        }
        .rt-eyebrow {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #F0F1E6;
        }
        .rt-hero h1 {
            margin: 14px 0 0;
            font-size: 34px;
            font-weight: 700;
            line-height: 1.2;
        }
        .rt-hero p.rt-lead {
            max-width: 420px;
            margin: 16px 0 0;
            font-size: 16px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
        }
        .rt-points {
            display: grid;
            gap: 12px;
            margin: 28px 0 0;
            padding: 0;
            list-style: none;
            font-size: 15px;
        }
        .rt-points li {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .rt-points li span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            font-size: 13px;
        }

        /* Kartu form */
        .rt-panel {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .rt-card {
            width: 100%;
            max-width: 440px;
            padding: 36px 32px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 5px 18px rgba(53, 69, 54, 0.06);
        }
        .rt-mobile-brand { display: none; }
        .rt-card h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
            color: var(--brown-dark);
        }
        .rt-sub {
            margin: 8px 0 24px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--muted);
        }

        .rt-field { margin-top: 16px; }
        .rt-field:first-of-type { margin-top: 0; }
        .rt-label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            color: var(--brown-dark);
        }
        .rt-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #DCE5D8;
            border-radius: 12px;
            background: #F7F6F0;
            font-family: inherit;
            font-size: 15px;
            color: var(--text);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .rt-input::placeholder { color: #A39D90; }
        .rt-input:focus {
            outline: none;
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(120, 139, 112, 0.2);
        }
        .rt-input.is-invalid { border-color: #D9A592; }
        .rt-error {
            margin: 6px 0 0;
            font-size: 13px;
            color: #B4452F;
        }
        .rt-status {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 12px;
            background: var(--sage-pale);
            font-size: 14px;
            color: var(--sage-dark);
        }

        .rt-pass { position: relative; }
        .rt-pass .rt-input { padding-right: 104px; }
        .rt-toggle {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            padding: 6px 10px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            color: var(--sage-dark);
            cursor: pointer;
        }
        .rt-toggle:hover { background: var(--sage-pale); }

        .rt-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 16px;
            flex-wrap: wrap;
        }
        .rt-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--muted);
            cursor: pointer;
        }
        .rt-check input {
            width: 16px;
            height: 16px;
            accent-color: var(--sage);
        }
        .rt-link {
            font-size: 14px;
            font-weight: 600;
            color: var(--sage-dark);
            text-decoration: underline;
        }
        .rt-link:hover { color: var(--brown-dark); }

        .rt-btn {
            width: 100%;
            margin-top: 24px;
            padding: 13px 20px;
            border: 0;
            border-radius: 12px;
            background: var(--sage);
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(120, 139, 112, 0.25);
            transition: background 0.15s, transform 0.15s;
        }
        .rt-btn:hover { background: var(--sage-dark); transform: translateY(-1px); }
        .rt-btn:focus-visible { outline: 3px solid rgba(120, 139, 112, 0.35); outline-offset: 2px; }

        .rt-switch {
            margin: 20px 0 0;
            text-align: center;
            font-size: 14px;
            color: var(--muted);
        }
        .rt-note {
            margin: 22px 0 0;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
            color: #8A8478;
        }

        .rt-grid2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .rt-grid2 .rt-field { margin-top: 16px; }

        @media (max-width: 900px) {
            .rt-auth {
                grid-template-columns: 1fr;
                padding: 16px;
            }
            .rt-hero { display: none; }
            .rt-mobile-brand {
                display: flex;
                justify-content: center;
                margin-bottom: 22px;
                color: var(--brown-dark);
            }
            .rt-mobile-brand .rt-logo {
                background: var(--sage);
                color: #fff;
            }
        }
        @media (max-width: 480px) {
            .rt-card { padding: 28px 20px; }
            .rt-grid2 { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>
    <main class="rt-auth">

        <section class="rt-hero" aria-hidden="true">
            <a href="/" class="rt-brand">
                <span class="rt-logo">♡</span>
                <span>Ruang Temu</span>
            </a>

            <div>
                <p class="rt-eyebrow">Bergabung bersama kami</p>
                <h1>Mulai perjalananmu di Ruang Temu 🌱</h1>
                <p class="rt-lead">
                    Setiap perasaanmu berarti. Buat akun untuk bercerita,
                    didengarkan, dan terhubung dengan konselor sebaya di kampusmu.
                </p>

                <ul class="rt-points">
                    <li><span>✓</span> Gratis untuk seluruh mahasiswa</li>
                    <li><span>✓</span> Teman Sebaya AI siap mendengarkan</li>
                    <li><span>✓</span> Booking sesi dengan konselor sebaya</li>
                </ul>
            </div>

            <p class="rt-eyebrow" style="letter-spacing: 0.05em; text-transform: none; font-weight: 500;">
                Layanan ini adalah dukungan awal, bukan pengganti tenaga profesional.
            </p>
        </section>

        <section class="rt-panel">
            <div class="rt-card">

                <a href="/" class="rt-brand rt-mobile-brand">
                    <span class="rt-logo">♡</span>
                    <span>Ruang Temu</span>
                </a>

                <h2>Buat akun</h2>
                <p class="rt-sub">
                    Daftar untuk mulai bercerita dan terhubung dengan peer counselor.
                </p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="rt-field">
                        <label class="rt-label" for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text"
                               class="rt-input @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="Nama kamu"
                               required autofocus autocomplete="name">
                        @error('name')
                            <p class="rt-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rt-grid2">
                        <div class="rt-field">
                            <label class="rt-label" for="nim">NIM</label>
                            <input id="nim" name="nim" type="text"
                                   class="rt-input @error('nim') is-invalid @enderror"
                                   value="{{ old('nim') }}" placeholder="Nomor Induk Mahasiswa"
                                   required>
                            @error('nim')
                                <p class="rt-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rt-field">
                            <label class="rt-label" for="jurusan">Jurusan / Prodi</label>
                            <input id="jurusan" name="jurusan" type="text"
                                   class="rt-input @error('jurusan') is-invalid @enderror"
                                   value="{{ old('jurusan') }}" placeholder="Contoh: Psikologi"
                                   required>
                            @error('jurusan')
                                <p class="rt-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="rt-field">
                        <label class="rt-label" for="email">Email</label>
                        <input id="email" name="email" type="email"
                               class="rt-input @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="nama@email.com"
                               required autocomplete="username">
                        @error('email')
                            <p class="rt-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rt-field">
                        <label class="rt-label" for="password">Kata sandi</label>
                        <div class="rt-pass">
                            <input id="password" name="password" type="password"
                                   class="rt-input @error('password') is-invalid @enderror"
                                   placeholder="Minimal 8 karakter"
                                   required autocomplete="new-password">
                            <button type="button" class="rt-toggle" data-target="password">Lihat</button>
                        </div>
                        @error('password')
                            <p class="rt-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rt-field">
                        <label class="rt-label" for="password_confirmation">Konfirmasi kata sandi</label>
                        <div class="rt-pass">
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                   class="rt-input @error('password_confirmation') is-invalid @enderror"
                                   placeholder="Ulangi kata sandi"
                                   required autocomplete="new-password">
                            <button type="button" class="rt-toggle" data-target="password_confirmation">Lihat</button>
                        </div>
                        @error('password_confirmation')
                            <p class="rt-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="rt-btn">Daftar</button>
                </form>

                <p class="rt-switch">
                    Sudah punya akun?
                    <a class="rt-link" href="{{ route('login') }}">Masuk</a>
                </p>

                <p class="rt-note">
                    Ruang Temu memberikan dukungan awal dan bukan pengganti psikolog
                    atau tenaga profesional.
                </p>
            </div>
        </section>
    </main>

    <script>
        document.querySelectorAll('.rt-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyikan' : 'Lihat';
            });
        });
    </script>
</body>
</html>