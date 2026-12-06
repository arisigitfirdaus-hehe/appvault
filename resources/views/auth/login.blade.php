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
            --bg-base: #f6faff;
            --sky-top: rgba(147, 197, 253, 0.50);
            --sky-bottom: rgba(165, 195, 255, 0.34);
            --sky-glow-a: rgba(125, 198, 255, 0.58);
            --sky-glow-b: rgba(129, 140, 248, 0.30);
            --sky-glow-c: rgba(255, 255, 255, 0.88);
            --cloud-tint: rgba(255, 255, 255, 0.74);
            --cloud-tint-2: rgba(219, 239, 255, 0.58);
            --wave-back-a: rgba(147, 197, 253, 0.62);
            --wave-back-b: rgba(224, 242, 254, 0.12);
            --wave-mid-a: rgba(99, 102, 241, 0.17);
            --wave-mid-b: rgba(191, 219, 254, 0.10);
            --wave-front-a: rgba(255, 255, 255, 0.72);
            --wave-front-b: rgba(255, 255, 255, 0.03);
            --sparkle-color: rgba(255, 255, 255, 0.96);
            --sparkle-glow: rgba(147, 197, 253, 0.92);
            --logo-halo: rgba(56, 189, 248, 0.42);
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
            --bg-base: #050b18;
            --sky-top: rgba(37, 99, 235, 0.30);
            --sky-bottom: rgba(79, 70, 229, 0.22);
            --sky-glow-a: rgba(37, 99, 235, 0.42);
            --sky-glow-b: rgba(99, 102, 241, 0.34);
            --sky-glow-c: rgba(56, 189, 248, 0.15);
            --cloud-tint: rgba(59, 130, 246, 0.16);
            --cloud-tint-2: rgba(30, 64, 175, 0.20);
            --wave-back-a: rgba(30, 64, 175, 0.55);
            --wave-back-b: rgba(7, 13, 28, 0.05);
            --wave-mid-a: rgba(79, 70, 229, 0.36);
            --wave-mid-b: rgba(2, 6, 23, 0.04);
            --wave-front-a: rgba(96, 165, 250, 0.16);
            --wave-front-b: rgba(2, 6, 23, 0.00);
            --sparkle-color: rgba(219, 234, 254, 0.95);
            --sparkle-glow: rgba(96, 165, 250, 0.95);
            --logo-halo: rgba(59, 130, 246, 0.42);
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
            position: relative;
            min-height: 100dvh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-main);
            background-color: var(--bg-base);
            background-image:
                radial-gradient(130% 72% at 50% -15%, var(--sky-top), transparent 62%),
                radial-gradient(110% 60% at 88% 105%, var(--sky-bottom), transparent 68%);
            display: flex;
            justify-content: center;
            overflow-x: hidden;
            transition: background-color 0.35s ease, color 0.35s ease;
            -webkit-font-smoothing: antialiased;
        }

        .mobile-stage {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            min-height: 100dvh;
            padding: max(20px, env(safe-area-inset-top)) 22px calc(32px + env(safe-area-inset-bottom));
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        /* Full-viewport sky, waves, clouds and sparkles */
        .sky-atmosphere {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .ambient-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(6px);
            animation: glowPulse 11s ease-in-out infinite alternate;
            will-change: transform, opacity;
        }

        .glow-left {
            top: -18vw;
            left: -14vw;
            width: min(58vw, 620px);
            height: min(58vw, 620px);
            background: radial-gradient(circle, var(--sky-glow-a) 0%, transparent 68%);
        }

        .glow-right {
            top: -15vw;
            right: -16vw;
            width: min(55vw, 580px);
            height: min(55vw, 580px);
            background: radial-gradient(circle, var(--sky-glow-b) 0%, transparent 68%);
            animation-delay: -3.5s;
        }

        .glow-center {
            top: 15%;
            left: 0;
            right: 0;
            width: min(70vw, 700px);
            height: min(70vw, 700px);
            margin: 0 auto;
            opacity: 0.78;
            background: radial-gradient(circle, var(--sky-glow-c) 0%, transparent 70%);
            animation-delay: -6s;
        }

        .soft-cloud {
            position: absolute;
            height: clamp(90px, 18vw, 180px);
            border-radius: 50%;
            background: radial-gradient(ellipse at center, var(--cloud-tint) 0%, transparent 72%);
            filter: blur(16px);
            opacity: 0.82;
            animation: cloudDrift 22s ease-in-out infinite alternate;
            will-change: transform, opacity;
        }

        .cloud-left {
            top: 2%;
            left: -6%;
            width: min(68vw, 640px);
        }

        .cloud-right {
            top: 12%;
            right: -10%;
            width: min(58vw, 540px);
            background: radial-gradient(ellipse at center, var(--cloud-tint-2) 0%, transparent 72%);
            animation-delay: -8s;
        }

        .cloud-mid {
            top: 30%;
            left: 12%;
            right: 12%;
            height: clamp(70px, 12vw, 130px);
            background: radial-gradient(ellipse at center, var(--cloud-tint-2) 0%, transparent 75%);
            opacity: 0.62;
            animation-delay: -14s;
        }

        .sky-waves {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            width: 100vw;
            height: clamp(280px, 62vh, 640px);
        }

        .wave-layer {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: block;
            transform-origin: 50% 0;
            will-change: transform;
        }

        .wave-back {
            animation: waveSway 16s ease-in-out infinite alternate;
        }

        .wave-mid {
            animation: waveSway 22s ease-in-out infinite alternate-reverse;
        }

        .wave-front {
            animation: waveSway 28s ease-in-out infinite alternate;
        }

        .wave-stop-back-a { stop-color: var(--wave-back-a); }
        .wave-stop-back-b { stop-color: var(--wave-back-b); }
        .wave-stop-mid-a { stop-color: var(--wave-mid-a); }
        .wave-stop-mid-b { stop-color: var(--wave-mid-b); }
        .wave-stop-front-a { stop-color: var(--wave-front-a); }
        .wave-stop-front-b { stop-color: var(--wave-front-b); }

        .sparkle-layer {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
        }

        .sparkle {
            position: absolute;
            top: var(--y);
            left: var(--x);
            width: var(--s, 3px);
            height: var(--s, 3px);
            border-radius: 50%;
            background: var(--sparkle-color);
            box-shadow: 0 0 6px 1px var(--sparkle-glow);
            opacity: 0.35;
            animation: twinkle var(--d, 5s) ease-in-out infinite;
            animation-delay: var(--delay, 0s);
        }

        @keyframes waveSway {
            from { transform: translate3d(-1.5%, 0, 0) scaleX(1.04) scaleY(0.98); }
            to { transform: translate3d(1.5%, 0, 0) scaleX(1.04) scaleY(1.05); }
        }

        @keyframes glowPulse {
            from { opacity: 0.5; transform: translate3d(0, 0, 0) scale(0.92); }
            to { opacity: 0.95; transform: translate3d(0, 14px, 0) scale(1.06); }
        }

        @keyframes cloudDrift {
            from { opacity: 0.55; transform: translate3d(-12px, 0, 0) scale(0.98); }
            to { opacity: 0.9; transform: translate3d(18px, 10px, 0) scale(1.04); }
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.15; transform: scale(0.7); }
            50% { opacity: 1; transform: scale(1.2); }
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

        .hero-brand::before {
            content: "";
            position: absolute;
            top: 8px;
            left: 50%;
            width: min(70vw, 320px);
            height: min(70vw, 320px);
            transform: translateX(-50%);
            border-radius: 50%;
            background: radial-gradient(circle, var(--logo-halo) 0%, transparent 66%);
            filter: blur(8px);
            z-index: -1;
            animation: logoHalo 7s ease-in-out infinite;
        }

        @keyframes logoHalo {
            0%, 100% { opacity: 0.5; transform: translateX(-50%) scale(0.9); }
            50% { opacity: 1; transform: translateX(-50%) scale(1.08); }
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

        @media (max-width: 480px) {
            .sky-waves {
                height: clamp(240px, 56vh, 460px);
            }

            .glow-left {
                top: -120px;
                left: -34vw;
                width: 78vw;
                height: 78vw;
            }

            .glow-right {
                top: -80px;
                right: -36vw;
                width: 70vw;
                height: 70vw;
            }

            .glow-center {
                top: 17%;
                width: 92vw;
                height: 92vw;
            }

            .cloud-left {
                left: -18%;
                width: 88vw;
            }

            .cloud-right {
                right: -22%;
                width: 80vw;
            }

            .cloud-mid {
                left: 4%;
                right: 4%;
            }

            .sparkle:nth-child(n + 11) {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .ambient-glow,
            .soft-cloud,
            .wave-layer,
            .sparkle,
            .lock-squircle,
            .hero-brand,
            .hero-brand::before,
            .vault-dock {
                animation: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="sky-atmosphere" aria-hidden="true">
        <div class="ambient-glow glow-left"></div>
        <div class="ambient-glow glow-right"></div>
        <div class="ambient-glow glow-center"></div>

        <div class="soft-cloud cloud-left"></div>
        <div class="soft-cloud cloud-right"></div>
        <div class="soft-cloud cloud-mid"></div>

        <div class="sky-waves">
            <svg class="wave-layer wave-back" viewBox="0 0 1440 560" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="loginWaveBack" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" class="wave-stop-back-a"></stop>
                        <stop offset="100%" class="wave-stop-back-b"></stop>
                    </linearGradient>
                </defs>
                <path d="M0,0 H1440 V310 C1260,410 1100,210 880,300 C680,382 510,230 300,318 C185,365 80,340 0,318 Z" fill="url(#loginWaveBack)"></path>
            </svg>

            <svg class="wave-layer wave-mid" viewBox="0 0 1440 560" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="loginWaveMid" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" class="wave-stop-mid-a"></stop>
                        <stop offset="100%" class="wave-stop-mid-b"></stop>
                    </linearGradient>
                </defs>
                <path d="M0,0 H1440 V190 C1310,305 1120,130 900,215 C690,295 515,145 305,228 C190,275 75,255 0,238 Z" fill="url(#loginWaveMid)"></path>
            </svg>

            <svg class="wave-layer wave-front" viewBox="0 0 1440 560" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="loginWaveFront" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" class="wave-stop-front-a"></stop>
                        <stop offset="100%" class="wave-stop-front-b"></stop>
                    </linearGradient>
                </defs>
                <path d="M0,0 H1440 V100 C1310,205 1130,70 920,140 C730,202 550,65 345,132 C215,175 85,160 0,146 Z" fill="url(#loginWaveFront)"></path>
            </svg>
        </div>

        <div class="sparkle-layer">
            <span class="sparkle" style="--x: 7%; --y: 10%; --s: 3px; --d: 4.5s; --delay: 0.1s"></span>
            <span class="sparkle" style="--x: 18%; --y: 23%; --s: 2px; --d: 5.4s; --delay: 0.8s"></span>
            <span class="sparkle" style="--x: 30%; --y: 8%; --s: 4px; --d: 6.2s; --delay: 0.4s"></span>
            <span class="sparkle" style="--x: 43%; --y: 17%; --s: 2px; --d: 4.8s; --delay: 1.3s"></span>
            <span class="sparkle" style="--x: 58%; --y: 7%; --s: 3px; --d: 5.7s; --delay: 0.9s"></span>
            <span class="sparkle" style="--x: 70%; --y: 20%; --s: 2px; --d: 4.2s; --delay: 0.3s"></span>
            <span class="sparkle" style="--x: 82%; --y: 11%; --s: 4px; --d: 6.5s; --delay: 1.1s"></span>
            <span class="sparkle" style="--x: 93%; --y: 27%; --s: 2px; --d: 5.1s; --delay: 0.6s"></span>
            <span class="sparkle" style="--x: 12%; --y: 38%; --s: 3px; --d: 6.8s; --delay: 1.6s"></span>
            <span class="sparkle" style="--x: 36%; --y: 31%; --s: 2px; --d: 4.6s; --delay: 0.2s"></span>
            <span class="sparkle" style="--x: 64%; --y: 36%; --s: 3px; --d: 5.9s; --delay: 1.4s"></span>
            <span class="sparkle" style="--x: 88%; --y: 41%; --s: 2px; --d: 4.4s; --delay: 0.7s"></span>
        </div>
    </div>

    <div class="mobile-stage">
        <!-- Theme Switch Pill -->
        <header class="top-bar">
            <button type="button" class="theme-pill" id="themeToggle" aria-label="Ganti tema" title="Ganti tema">
                <span class="pill-dot dot-sun"><i class="bi bi-sun-fill"></i></span>
                <span class="pill-dot dot-moon"><i class="bi bi-moon-fill"></i></span>
            </button>
        </header>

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
            var themeColor = document.querySelector('meta[name="theme-color"]');
            var current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';

            function applyTheme(theme) {
                current = theme;
                root.setAttribute('data-theme', theme);
                root.setAttribute('data-bs-theme', theme);

                if (themeColor) {
                    themeColor.setAttribute('content', theme === 'dark' ? '#050b18' : '#dff1ff');
                }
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