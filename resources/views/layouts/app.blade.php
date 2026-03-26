<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Instagram Dashboard')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ──────────────────────────────────────────────────────
           CSS Custom Properties & Reset
        ────────────────────────────────────────────────────── */
        :root {
            --ig-gradient: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            --ig-purple:   #833ab4;
            --ig-pink:     #fd1d1d;
            --ig-orange:   #fcb045;
            --surface:     #ffffff;
            --surface-2:   #fafafa;
            --surface-3:   #f3f3f3;
            --border:      #dbdbdb;
            --text-1:      #262626;
            --text-2:      #737373;
            --text-3:      #a8a8a8;
            --radius-sm:   8px;
            --radius-md:   12px;
            --radius-lg:   20px;
            --shadow-sm:   0 1px 3px rgba(0,0,0,.08);
            --shadow-md:   0 4px 16px rgba(0,0,0,.10);
            --shadow-lg:   0 8px 32px rgba(0,0,0,.14);
            --transition:  .2s ease;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--surface-2);
            color: var(--text-1);
            line-height: 1.6;
            min-height: 100vh;
        }

        a { text-decoration: none; color: inherit; }

        img { display: block; max-width: 100%; }

        /* ──────────────────────────────────────────────────────
           Scrollbar
        ────────────────────────────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d0d0d0; border-radius: 3px; }

        /* ──────────────────────────────────────────────────────
           Navbar
        ────────────────────────────────────────────────────── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .navbar-brand .ig-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: var(--ig-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
        }

        .navbar-spacer { flex: 1; }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid transparent;
            background: var(--ig-gradient);
            padding: 2px;
            cursor: pointer;
        }

        .navbar-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--surface);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            border: 1px solid var(--border);
            border-radius: 24px;
            background: var(--surface);
            color: var(--text-2);
            font-size: .85rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-logout:hover {
            background: #fff0f0;
            border-color: #ff4d4d;
            color: #ff4d4d;
        }

        /* ──────────────────────────────────────────────────────
           Flash Messages
        ────────────────────────────────────────────────────── */
        .flash {
            padding: 12px 20px;
            border-radius: var(--radius-sm);
            font-size: .9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 0;
        }

        .flash-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
        .flash-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

        .flash-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 380px;
        }

        /* ──────────────────────────────────────────────────────
           Modal Base
        ────────────────────────────────────────────────────── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            backdrop-filter: blur(4px);
            z-index: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .modal {
            background: var(--surface);
            border-radius: var(--radius-lg);
            width: 90vw;
            max-width: 860px;
            max-height: 90vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-lg);
            transform: scale(.95);
            transition: transform .25s ease;
        }

        .modal-overlay.active .modal { transform: scale(1); }

        /* ──────────────────────────────────────────────────────
           Utilities
        ────────────────────────────────────────────────────── */
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }

        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            display: inline-block;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

    @stack('styles')
</head>
<body>

    {{-- ─── Navbar ────────────────────────────────────────────────────────── --}}
    <nav class="navbar">
        <div class="navbar-brand">
            <div class="ig-icon"><i class="fab fa-instagram"></i></div>
            <span>InstaBoard</span>
        </div>

        <div class="navbar-spacer"></div>

        @if(session('instagram_access_token'))
        <div class="navbar-user">
            @if(isset($profile['profile_picture_url']))
            <div class="navbar-avatar">
                <img src="{{ $profile['profile_picture_url'] }}" alt="Profile">
            </div>
            @endif

            <span style="font-size:.9rem;font-weight:500;color:var(--text-2)">
                {{ $profile['username'] ?? 'My Account' }}
            </span>

            <form method="POST" action="{{ route('instagram.auth.logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
        @endif
    </nav>

    {{-- ─── Page Content ──────────────────────────────────────────────────── --}}
    @yield('content')

    {{-- ─── Flash Messages ────────────────────────────────────────────────── --}}
    <div class="flash-container" id="flashContainer">
        @if(session('success'))
        <div class="flash flash-success" id="flashMsg">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="flash flash-error" id="flashMsg">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
        @endif
    </div>

    <script>
        // Auto-dismiss flash messages
        setTimeout(() => {
            document.querySelectorAll('#flashMsg').forEach(el => {
                el.style.transition = 'opacity .4s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 400);
            });
        }, 4000);
    </script>

    @stack('scripts')
</body>
</html>
