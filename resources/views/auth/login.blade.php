<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#dff1ff">
    <title>Masuk &middot; Quick Vault</title>

    <script>
        (function () {
            try {
                var stored = localStorage.getItem('vault-theme');
                var theme = stored || 'light';
                document.documentElement.setAttribute('data-theme', theme);
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            color-scheme: light;
            --bg-base: #f8fbff;
            --sky-top: rgba(125, 198, 255, 0.42);
            --sky-bottom: rgba(165, 195, 255, 0.36);
            --wave-1: rgba(59, 130, 246, 0.14);
            --wave-2: rgba(99, 102, 241, 0.11);
            --badge-bg: #a3c7ff;
            --badge-icon: #0d47d9;
            --text-main: #091534;
            --text-muted: #2c3a57;
            --dock-bg: rgba(255, 255, 255, 0.94);
            --dock-border: rgba(255, 255, 255, 0.95);
            --dock-shadow: 0 24px 48px -18px rgba(15, 45, 115, 0.18), 0 4px 16px -6px rgba(15, 23, 42, 0.06);
            --input-bg: #ffffff;
            --input-border: #dbe4f3;
            --primary: #0652dd;
            --primary-hover: #0544b8;
            --danger: #dc2626;
            --success: #059669;
            --success-soft: rgba(5, 150, 105, 0.12);
            --pill-bg: rgba(71, 85, 105, 0.55);
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --bg-base: #070d1c;
            --sky-top: rgba(37, 99, 235, 0.28);
            --sky-bottom: rgba(79, 70, 229, 0.24);
            --wave-1: rgba(59, 130, 246, 0.16);
            --wave-2: rgba(129, 140, 248, 0.12);
            --badge-bg: rgba(59, 130, 246, 0.25);
            --badge-icon: #60a5fa;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --dock-bg: rgba(15, 23, 42, 0.88);
            --dock-border: rgba(148, 163, 184, 0.16);
            --dock-shadow: 0 28px 56px -18px rgba(0, 0, 0, 0.72);
            --input-bg: rgba(15, 23, 42, 0.92);
            --input-border: rgba(148, 163, 184, 0.24);
            --primary: #2563eb;
            --primary-hover: #3b82f6;
            --danger: #f87171;
            --success: #34d399;
            --success-soft: rgba(52, 211, 153, 0.14);
            --pill-bg: rgba(30, 41, 59, 0.88);
        }

        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            min-height: 100dvh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-main);
            background-color: var(--bg-base);
            background-image:
                radial-gradient(120% 55% at 20% 0%, var(--sky-top), transparent 65%),
                radial-gradient(110% 55% at 85% 100%, var(--sky-bottom), transparent 68%);
            display: flex;
            justify-content: center;
            overflow-x: hidden;
            transition: background-color 0.35s ease, color 0.35s ease;
            -webkit-font-smoothing: antialiased;
        }

        .mobile-stage {
            position: relative;
            width: 100%;
            max-width: 440px;
            min-height: 100dvh;
            padding: max(20px, env(safe-area-inset-top)) 22px calc(32px + env(safe-area-inset-bottom));
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        /* Top Wave Ribbons */
        .wave-ribbons {
            position: absolute;
            top: 0;
            left: -10%;
            width: 120%;
            height: 230px;
            pointer-events: none;
            z-index: 0;
        }

        .wave-ribbons svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .wave-path-1 {
            fill: var(--wave-1);
            animation: waveDrift 9s ease-in-out infinite alternate;
        }

        .wave-path-2 {
            fill: var(--wave-2);
            animation: waveDrift 12s ease-in-out infinite alternate-reverse;
        }

        @keyframes waveDrift {
            from { transform: translateX(-14px) scaleY(1); }
            to { transform: translateX(14px) scaleY(1.05); }
        }

        /* Top Bar Theme Pill Switch */
        .top-bar {
            position: relative;
            z-index: 5;
            display: flex;
            justify-content: flex-end;
            padding-top: 4px;
        }

        .theme-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 999px;
            background: var(--pill-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            cursor: pointer;
            transition: transform 0.16s ease;
        }

        .theme-pill:active {
            transform: scale(0.93);
        }

        .theme-pill .pill-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.85);
            transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        html[data-theme="light"] .theme-pill .dot-sun {
            background: #ffffff;
            color: #1e293b;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.18);
        }

        html[data-theme="dark"] .theme-pill .dot-moon {
            background: #0f172a;
            color: #93c5fd;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
        }

        /* Hero Lock & Title */
        .hero-brand {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: auto 0;
            padding: 20px 8px;
            animation: heroReveal 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .lock-squircle {
            width: 82px;
            height: 82px;
            margin: 0 auto 22px;
            border-radius: 22px;
            background: var(--badge-bg);
            color: var(--badge-icon);
            display: grid;
            place-items: center;
            font-size: 2.35rem;
            box-shadow: 0 16px 32px -14px rgba(13, 71, 217, 0.35);
            animation: gentleBob 3.8s ease-in-out infinite;
        }

        @keyframes gentleBob {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .brand-title {
            margin: 0 0 10px;
            font-size: 2.15rem;
            font-weight: 800;
            letter-spacing: -0.035em;
            line-height: 1.12;
            color: var(--text-main);
        }

        .brand-subtitle {
            max-width: 270px;
            margin: 0 auto;
            font-size: 0.96rem;
            font-weight: 500;
            line-height: 1.5;
            color: var(--text-muted);
        }

        /* Bottom Elevated Card */
        .vault-dock {
            position: relative;
            z-index: 3;
            width: 100%;
            padding: 22px 20px;
            border-radius: 26px;
            background: var(--dock-bg);
            border: 1px solid var(--dock-border);
            box-shadow: var(--dock-shadow);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            animation: dockRise 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .status-note {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 12px;
            background: var(--success-soft);
            color: var(--success);
            font-size: 0.82rem;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 14px;
        }

        .input-wrap .icon-lock {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.15rem;
            pointer-events: none;
        }

        .vault-input {
            width: 100%;
            height: 54px;
            padding: 0 48px 0 46px;
            border: 1.5px solid var(--input-border);
            border-radius: 15px;
            background: var(--input-bg);
            color: var(--text-main);
            font-family: inherit;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .vault-input::placeholder {
            letter-spacing: normal;
            font-weight: 500;
            font-size: 0.92rem;
            color: #94a3b8;
        }

        .vault-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(6, 82, 221, 0.14);
        }

        .vault-input.is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
        }

        .eye-btn {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #64748b;
            display: grid;
            place-items: center;
            font-size: 1.15rem;
            cursor: pointer;
            transition: color 0.15s ease, transform 0.15s ease;
        }

        .eye-btn:active {
            transform: translateY(-50%) scale(0.9);
        }

        .field-error {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: -6px 0 12px;
            color: var(--danger);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-unlock {
            width: 100%;
            height: 54px;
            border: 0;
            border-radius: 15px;
            background: var(--primary);
            color: #ffffff;
            font-family: inherit;
            font-size: 1.02rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 12px 24px -10px rgba(6, 82, 221, 0.55);
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.14s ease, box-shadow 0.2s ease;
        }

        .btn-unlock:hover {
            background: var(--primary-hover);
        }

        .btn-unlock:active {
            transform: scale(0.97);
            box-shadow: 0 6px 14px -8px rgba(6, 82, 221, 0.6);
        }

        @keyframes heroReveal {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes dockRise {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="mobile-stage">
        <!-- Decorative Top Waves -->
        <div class="wave-ribbons" aria-hidden="true">
            <svg viewBox="0 0 500 220" preserveAspectRatio="none">
                <path class="wave-path-1" d="M0,0 L500,0 L500,115 C385,155 260,65 130,115 C65,140 25,135 0,125 Z"></path>
                <path class="wave-path-2" d="M0,0 L500,0 L500,85 C360,135 235,35 105,95 C45,122 18,118 0,108 Z"></path>
            </svg>
        </div>

        <!-- Theme Switch Pill -->
        <header class="top-bar">
            <button type="button" class="theme-pill" id="themeToggle" aria-label="Ganti tema" title="Ganti tema">
                <span class="pill-dot dot-sun"><i class="bi bi-sun-fill"></i></span>
                <span class="pill-dot dot-moon"><i class="bi bi-moon-fill"></i></span>
            </button>
        </header>

        <!-- Center Lock Emblem & Heading -->
        <section class="hero-brand">
           <!-- Center Lock Emblem & Heading -->
        <section class="hero-brand">
            <div class="lock-squircle" style="background: transparent; padding: 0; overflow: hidden;" aria-hidden="true">
                <svg viewBox="0 0 100 100" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <defs>
                        <clipPath id="qvSquircleLogin">
                            <rect width="100" height="100" rx="24" />
                        </clipPath>
                    </defs>
                    <g clip-path="url(#qvSquircleLogin)">
                        <rect width="100" height="100" fill="#38bdf8" />
                        <polygon points="0,0 44,0 68,100 0,100" fill="#0f2964" />
                        <circle cx="33" cy="46" r="14.5" fill="none" stroke="#ffffff" stroke-width="7.5" />
                        <path d="M42 57 L58 84" stroke="#ffffff" stroke-width="7.5" stroke-linecap="round" />
                        <path d="M49 69 L57 64.5 M53.5 76.5 L61.5 72" stroke="#ffffff" stroke-width="6" stroke-linecap="round" />
                        <path d="M56 32 L68.5 60 L81 32" fill="none" stroke="#ffffff" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round" />
                    </g>
                </svg>
            </div>
            <h1 class="brand-title">Quick Vault</h1>
            <p class="brand-subtitle">Masukkan kata sandi untuk membuka brankas pribadimu.</p>
        </section>

        <!-- Bottom Floating Form Card -->
        <section class="vault-dock">
            @if (session('status'))
                <div class="status-note" role="status">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" novalidate>
                @csrf

                <div class="input-wrap">
                    <i class="bi bi-lock icon-lock" aria-hidden="true"></i>
                    <input
                        type="password"
                        class="vault-input @error('password') is-invalid @enderror"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                        autofocus
                    >
                    <button type="button" class="eye-btn" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="bi bi-eye-slash" id="passwordIcon"></i>
                    </button>
                </div>

                @error('password')
                    <div class="field-error" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                <button type="submit" class="btn-unlock">Buka Vault</button>
            </form>
        </section>
    </div>

    <script>
        (function () {
            var root = document.documentElement;
            var toggle = document.getElementById('themeToggle');
            var current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';

            function applyTheme(theme) {
                current = theme;
                root.setAttribute('data-theme', theme);
                root.setAttribute('data-bs-theme', theme);
            }

            applyTheme(current);

            if (toggle) {
                toggle.addEventListener('click', function () {
                    var next = current === 'dark' ? 'light' : 'dark';
                    applyTheme(next);
                    try {
                        localStorage.setItem('vault-theme', next);
                    } catch (e) {}
                });
            }

            var password = document.getElementById('password');
            var passwordToggle = document.getElementById('togglePassword');
            var passwordIcon = document.getElementById('passwordIcon');

            if (password && passwordToggle && passwordIcon) {
                passwordToggle.addEventListener('click', function () {
                    var show = password.type === 'password';
                    password.type = show ? 'text' : 'password';
                    passwordIcon.className = show ? 'bi bi-eye' : 'bi bi-eye-slash';
                    passwordToggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                    password.focus({ preventScroll: true });
                });
            }
        })();
    </script>
</body>
</html>