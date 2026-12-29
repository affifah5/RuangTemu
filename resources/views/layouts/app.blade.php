
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Ruang Temu</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sage: #788B70;
            --sage-light: #A3B18A;
            --sage-pale: #E9EDE4;
            --brown: #8B6F50;
            --brown-dark: #65503B;
            --cream: #F6F3EB;
            --white: #FFFFFF;
            --text: #354536;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        .rt-navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 16px 5%;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #E5E7DE;
            box-shadow: 0 3px 15px rgba(53, 69, 54, 0.04);
        }

        .rt-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--brown-dark);
            font-size: 22px;
            font-weight: 700;
            white-space: nowrap;
        }

        .rt-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: var(--sage);
            color: white;
            font-size: 23px;
            box-shadow: 0 5px 12px rgba(120, 139, 112, 0.2);
        }

        .rt-nav-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .rt-nav-link {
            display: inline-flex;
            align-items: center;
            padding: 11px 16px;
            border-radius: 12px;
            text-decoration: none;
            color: #655D50;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .rt-nav-link:hover,
        .rt-nav-link.active {
            color: var(--brown-dark);
            background: var(--sage-pale);
        }

        .rt-user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rt-user-name {
            padding: 10px 15px;
            border: 1px solid #E2E5DA;
            border-radius: 12px;
            color: var(--brown-dark);
            font-size: 14px;
            font-weight: 600;
        }

        .rt-logout {
            padding: 10px 14px;
            border: 0;
            border-radius: 10px;
            background: #F5E7DE;
            color: #8B4D36;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .rt-logout:hover {
            background: #EED8CA;
        }

        .rt-page {
            min-height: calc(100vh - 76px);
            padding-bottom: 45px;
        }

        .rt-page-header {
            margin: 28px auto 0;
            max-width: 1240px;
            padding: 25px 28px;
            background: var(--white);
            border: 1px solid #E5E7DE;
            border-radius: 20px;
            box-shadow: 0 5px 18px rgba(53, 69, 54, 0.04);
        }

        .rt-page-header h2 {
            margin: 0;
            color: var(--brown-dark);
            font-size: 25px;
            font-weight: 700;
        }

        .rt-page-header p {
            margin-top: 7px;
            color: #777064;
            font-size: 14px;
        }

        .rt-main {
            width: 100%;
        }

        .rt-footer {
            padding: 20px;
            color: #7D796D;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 760px) {
            .rt-navbar {
                flex-wrap: wrap;
                padding: 14px 5%;
            }

            .rt-brand {
                font-size: 19px;
            }

            .rt-nav-links {
                order: 3;
                width: 100%;
            }

            .rt-nav-link {
                padding: 9px 11px;
                font-size: 13px;
            }

            .rt-user-area {
                gap: 7px;
            }

            .rt-user-name {
                max-width: 100px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .rt-page-header {
                margin: 18px 16px 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="min-h-screen">

        <nav class="rt-navbar">
            <a href="{{ route('dashboard') }}" class="rt-brand">
                <span class="rt-logo">♡</span>
                <span>Ruang Temu</span>
            </a>

            <div class="rt-nav-links">
                <a href="{{ route('dashboard') }}"
                   class="rt-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('chat.index') }}"
                   class="rt-nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
                    Chatbot
                </a>

                <a href="{{ route('counseling.index') }}"
                   class="rt-nav-link {{ request()->routeIs('counseling.*') ? 'active' : '' }}">
                    Konseling
                </a>
            </div>

            <div class="rt-user-area">
                @auth
                    <span class="rt-user-name">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rt-logout">
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </nav>

        <div class="rt-page">
            @isset($header)
                <header class="rt-page-header">
                    {{ $header }}
                </header>
            @endisset

            <main class="rt-main">
                {{ $slot }}
            </main>
        </div>

        <footer class="rt-footer">
            &copy; {{ date('Y') }} Ruang Temu.
            Ruang aman untuk berbagi, didengarkan, dan bertumbuh.
        </footer>

    </div>
</body>
</html>