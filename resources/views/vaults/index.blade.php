<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#bfe0ff">
    <title>Quick Vault</title>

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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            color-scheme: light;
            --page-bg: #e4eef9;
            --bg-base: #eef4fb;
            --sky-top: #b8dcff;
            --sky-mid: #d7ebff;
            --glass-scrolled: rgba(238, 244, 251, 0.86);
            --card: #ffffff;
            --surface: rgba(255, 255, 255, 0.88);
            --input-bg: #ffffff;
            --code-bg: #edf5fc;
            --code-border: rgba(37, 99, 235, 0.12);
            --text: #0b1633;
            --text-soft: #2c3a57;
            --muted: #5b6b88;
            --border: rgba(15, 45, 115, 0.08);
            --border-strong: rgba(15, 45, 115, 0.15);
            --primary: #1a56db;
            --primary-hover: #1444b3;
            --primary-soft: rgba(26, 86, 219, 0.11);
            --primary-ring: rgba(26, 86, 219, 0.16);
            --amber: #d97706;
            --amber-soft: rgba(245, 158, 11, 0.14);
            --success: #059669;
            --success-soft: rgba(16, 185, 129, 0.13);
            --danger: #dc2626;
            --danger-soft: rgba(239, 68, 68, 0.10);
            --pin: #eab308;
            --pill-bg: rgba(130, 152, 180, 0.45);
            --card-shadow: 0 12px 28px -16px rgba(15, 45, 115, 0.16), 0 2px 6px rgba(15, 23, 42, 0.04);
            --search-shadow: 0 12px 28px -12px rgba(26, 86, 219, 0.22), 0 2px 8px rgba(15, 23, 42, 0.05);
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --page-bg: #030712;
            --bg-base: #070d1c;
            --sky-top: #0f254a;
            --sky-mid: #0a1733;
            --glass-scrolled: rgba(7, 13, 28, 0.88);
            --card: #0f172a;
            --surface: rgba(30, 41, 59, 0.78);
            --input-bg: rgba(15, 23, 42, 0.92);
            --code-bg: rgba(2, 6, 23, 0.65);
            --code-border: rgba(148, 163, 184, 0.14);
            --text: #f1f5f9;
            --text-soft: #cbd5e1;
            --muted: #94a3b8;
            --border: rgba(148, 163, 184, 0.14);
            --border-strong: rgba(148, 163, 184, 0.25);
            --primary: #3b82f6;
            --primary-hover: #60a5fa;
            --primary-soft: rgba(59, 130, 246, 0.16);
            --primary-ring: rgba(59, 130, 246, 0.22);
            --amber: #fbbf24;
            --amber-soft: rgba(251, 191, 36, 0.14);
            --success: #34d399;
            --success-soft: rgba(52, 211, 153, 0.14);
            --danger: #f87171;
            --danger-soft: rgba(248, 113, 113, 0.14);
            --pin: #fbbf24;
            --pill-bg: rgba(30, 41, 59, 0.88);
            --card-shadow: 0 18px 36px -20px rgba(0, 0, 0, 0.85), 0 2px 8px rgba(0, 0, 0, 0.4);
            --search-shadow: 0 14px 28px -14px rgba(0, 0, 0, 0.7);
        }

        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100dvh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--text);
            background-color: var(--page-bg);
            transition: background-color 0.35s ease, color 0.35s ease;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        .app-shell {
            position: relative;
            width: 100%;
            max-width: 480px;
            min-height: 100dvh;
            margin: 0 auto;
            padding-bottom: 104px;
            background: linear-gradient(180deg, var(--sky-top) 0%, var(--sky-mid) 240px, var(--bg-base) 420px, var(--bg-base) 100%);
            overflow-x: clip;
            transition: background 0.35s ease;
        }

        /* Cloud Glow & Flowing Silk Wave Ribbons */
        .sky-atmosphere {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 360px;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .cloud-puff-1 {
            position: absolute;
            top: -30px;
            right: -40px;
            width: 260px;
            height: 190px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.78) 0%, rgba(255, 255, 255, 0) 72%);
            filter: blur(18px);
        }

        .cloud-puff-2 {
            position: absolute;
            top: 70px;
            left: -50px;
            width: 250px;
            height: 170px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.72) 0%, rgba(255, 255, 255, 0) 70%);
            filter: blur(20px);
        }

        html[data-theme="dark"] .cloud-puff-1,
        html[data-theme="dark"] .cloud-puff-2 {
            background: radial-gradient(circle, rgba(59, 130, 246, 0.22) 0%, rgba(59, 130, 246, 0) 72%);
        }

        .silk-waves {
            position: absolute;
            top: 95px;
            left: -12%;
            width: 124%;
            height: 220px;
        }

        .silk-waves svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .silk-ribbon-1 {
            animation: ribbonFloat 9s ease-in-out infinite alternate;
        }

        .silk-ribbon-2 {
            animation: ribbonFloat 13s ease-in-out infinite alternate-reverse;
        }

        @keyframes ribbonFloat {
            from { transform: translateX(-10px) translateY(0); }
            to { transform: translateX(10px) translateY(-6px); }
        }

        /* Header Section (Transparent at top so clouds & waves shine through) */
        .app-header {
            position: sticky;
            top: 0;
            z-index: 1020;
            padding: calc(16px + env(safe-area-inset-top)) 18px 12px;
            background: transparent;
            transition: background-color 0.28s ease, backdrop-filter 0.28s ease, box-shadow 0.28s ease;
        }

        .app-header.is-scrolled {
            background: var(--glass-scrolled);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 6px 20px -12px rgba(15, 45, 115, 0.16);
        }

        .header-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .brand-cluster {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .brand-squircle {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(145deg, #2b72f6, #1852d6);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 1.2rem;
            box-shadow: 0 10px 20px -8px rgba(24, 82, 214, 0.55);
        }

        .brand-text-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .brand-title {
            font-size: 0.8rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: var(--text);
        }

        .count-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.8);
            color: var(--primary);
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        html[data-theme="dark"] .count-pill {
            background: rgba(30, 41, 59, 0.82);
            border-color: rgba(148, 163, 184, 0.2);
            color: #93c5fd;
        }

        .header-actions {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            gap: 8px;
        }

        /* Theme Pill Toggle */
        .theme-pill {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 3.5px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 999px;
            background: var(--pill-bg);
            backdrop-filter: blur(8px);
            cursor: pointer;
            transition: transform 0.16s ease;
        }

        .theme-pill:active {
            transform: scale(0.92);
        }

        .theme-pill .pill-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.9);
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        html[data-theme="light"] .theme-pill .dot-sun {
            background: #ffffff;
            color: #eab308;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.16);
        }

        html[data-theme="dark"] .theme-pill .dot-moon {
            background: #0f172a;
            color: #93c5fd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.4);
        }

        .logout-form {
            display: flex;
            margin: 0;
        }

        .logout-btn {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.78);
            color: var(--text);
            font-size: 0.98rem;
            cursor: pointer;
            transition: transform 0.15s ease, color 0.2s ease, background-color 0.2s ease;
        }

        html[data-theme="dark"] .logout-btn {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(148, 163, 184, 0.2);
        }

        .logout-btn:hover {
            color: var(--danger);
            background: var(--danger-soft);
        }

        .logout-btn:active {
            transform: scale(0.9);
        }

        /* Greeting (2-line bold style matching reference) */
        .greeting-wrap {
            position: relative;
            z-index: 2;
            margin-top: 18px;
        }

        .greeting {
            margin: 0;
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.035em;
            line-height: 1.14;
            color: var(--text);
        }

        /* Elevated White Search Pill */
        .search-form {
            position: relative;
            z-index: 2;
            margin-top: 18px;
        }

        .search-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 50px;
            padding: 0 12px 0 18px;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 999px;
            background: var(--input-bg);
            box-shadow: var(--search-shadow);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        html[data-theme="dark"] .search-pill {
            border-color: var(--border);
        }

        .search-pill:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-ring), var(--search-shadow);
        }

        .search-pill > .bi-search {
            flex-shrink: 0;
            color: var(--muted);
            font-size: 1rem;
        }

        .search-pill input {
            flex: 1;
            min-width: 0;
            height: 100%;
            padding: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .search-pill input::placeholder {
            color: #94a3b8;
        }

        .search-pill input::-webkit-search-cancel-button {
            display: none;
        }

        .search-reset {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 0.7rem;
            text-decoration: none;
        }

        /* Horizontal Category Chips */
        .chips {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 8px;
            margin: 14px -18px 0;
            padding: 2px 18px;
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
        }

        .chips::-webkit-scrollbar {
            display: none;
        }

        .chip {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.78);
            color: var(--text-soft);
            font-family: inherit;
            font-size: 0.83rem;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            transition: transform 0.15s ease, background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }

        html[data-theme="dark"] .chip {
            background: rgba(30, 41, 59, 0.8);
            border-color: var(--border);
        }

        .chip:active {
            transform: scale(0.94);
        }

        .chip.active {
            border-color: transparent;
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 8px 18px -8px rgba(26, 86, 219, 0.75);
        }

        .chip-manage {
            border-style: dashed;
            border-color: var(--border-strong);
            background: var(--primary-soft);
            color: var(--primary);
        }

        html[data-theme="dark"] .chip-manage {
            border-color: rgba(96, 165, 250, 0.32);
            background: rgba(59, 130, 246, 0.14);
            color: #93c5fd;
        }

        .chip-manage .bi {
            font-size: 0.86rem;
        }

        /* Main Feed */
        .app-main {
            position: relative;
            z-index: 2;
            padding: 10px 18px 0;
        }

        .app-notice {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
            padding: 12px 14px;
            border: 1px solid transparent;
            border-radius: 16px;
            font-size: 0.83rem;
            line-height: 1.5;
            animation: noticeIn 0.3s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .app-notice > .bi {
            flex-shrink: 0;
            margin-top: 2px;
            font-size: 1rem;
        }

        .app-notice.notice-success {
            border-color: rgba(5, 150, 105, 0.18);
            background: var(--success-soft);
            color: var(--success);
        }

        .app-notice.notice-error {
            border-color: rgba(220, 38, 38, 0.18);
            background: var(--danger-soft);
            color: var(--danger);
        }

        .notice-body {
            flex: 1;
            min-width: 0;
        }

        .notice-body ul {
            margin: 4px 0 0;
            padding-left: 16px;
        }

        .notice-close {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: currentColor;
            font-size: 0.7rem;
            opacity: 0.75;
            cursor: pointer;
        }

        .vault-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* Vault Card */
        .vault-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 22px;
            background: var(--card);
            box-shadow: var(--card-shadow);
            animation: fadeSlideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.16s ease, border-color 0.2s ease;
        }

        html[data-theme="dark"] .vault-card {
            border-color: var(--border);
        }

        .vault-card.is-pinned {
            border-color: rgba(234, 179, 8, 0.42);
        }

        .vault-card:active {
            transform: scale(0.988);
        }

        .card-body-area {
            padding: 16px 16px 14px;
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .cat-badge {
            display: inline-flex;
            align-items: center;
            min-width: 0;
            max-width: 100%;
            padding: 5px 13px;
            border-radius: 999px;
            background: var(--cat-bg, var(--primary-soft));
            color: var(--cat-text, var(--primary));
            font-size: 0.74rem;
            font-weight: 700;
            line-height: 1;
        }

        .cat-badge > span {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cat-blue {
            --cat-bg: rgba(59, 130, 246, 0.14);
            --cat-text: #1d4ed8;
            --cat-solid: #2563eb;
            --cat-border: rgba(37, 99, 235, 0.18);
        }

        .cat-purple {
            --cat-bg: rgba(168, 85, 247, 0.15);
            --cat-text: #7e22ce;
            --cat-solid: #9333ea;
            --cat-border: rgba(147, 51, 234, 0.18);
        }

        .cat-teal {
            --cat-bg: rgba(20, 184, 166, 0.15);
            --cat-text: #0f766e;
            --cat-solid: #0d9488;
            --cat-border: rgba(13, 148, 136, 0.18);
        }

        .cat-amber {
            --cat-bg: rgba(245, 158, 11, 0.16);
            --cat-text: #b45309;
            --cat-solid: #d97706;
            --cat-border: rgba(217, 119, 6, 0.2);
        }

        .cat-rose {
            --cat-bg: rgba(244, 63, 94, 0.13);
            --cat-text: #be123c;
            --cat-solid: #e11d48;
            --cat-border: rgba(225, 29, 72, 0.18);
        }

        .cat-emerald {
            --cat-bg: rgba(16, 185, 129, 0.14);
            --cat-text: #047857;
            --cat-solid: #059669;
            --cat-border: rgba(5, 150, 105, 0.18);
        }

        html[data-theme="dark"] .cat-blue {
            --cat-bg: rgba(59, 130, 246, 0.18);
            --cat-text: #93c5fd;
            --cat-solid: #3b82f6;
            --cat-border: rgba(96, 165, 250, 0.28);
        }

        html[data-theme="dark"] .cat-purple {
            --cat-bg: rgba(192, 132, 252, 0.16);
            --cat-text: #d8b4fe;
            --cat-solid: #a855f7;
            --cat-border: rgba(192, 132, 252, 0.28);
        }

        html[data-theme="dark"] .cat-teal {
            --cat-bg: rgba(45, 212, 191, 0.16);
            --cat-text: #5eead4;
            --cat-solid: #14b8a6;
            --cat-border: rgba(45, 212, 191, 0.28);
        }

        html[data-theme="dark"] .cat-amber {
            --cat-bg: rgba(251, 191, 36, 0.16);
            --cat-text: #fde047;
            --cat-solid: #f59e0b;
            --cat-border: rgba(251, 191, 36, 0.28);
        }

        html[data-theme="dark"] .cat-rose {
            --cat-bg: rgba(251, 113, 133, 0.16);
            --cat-text: #fda4af;
            --cat-solid: #f43f5e;
            --cat-border: rgba(251, 113, 133, 0.28);
        }

        html[data-theme="dark"] .cat-emerald {
            --cat-bg: rgba(52, 211, 153, 0.16);
            --cat-text: #6ee7b7;
            --cat-solid: #10b981;
            --cat-border: rgba(52, 211, 153, 0.28);
        }

        .cat-custom {
            --cat-bg: color-mix(in srgb, var(--custom-cat-color) 15%, transparent);
            --cat-text: var(--custom-cat-color);
            --cat-solid: var(--custom-cat-color);
            --cat-border: color-mix(in srgb, var(--custom-cat-color) 28%, transparent);
        }

        html[data-theme="dark"] .cat-custom {
            --cat-text: color-mix(in srgb, var(--custom-cat-color) 82%, white);
        }

        .pin-flag {
            color: var(--pin);
            font-size: 0.98rem;
            transform: rotate(35deg);
        }

        .vault-title {
            margin: 10px 0 8px;
            color: var(--text);
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.38;
            overflow-wrap: anywhere;
        }

        .vault-content {
            display: -webkit-box;
            margin: 0;
            overflow: hidden;
            color: var(--text-soft);
            font-size: 0.87rem;
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
        }

        .vault-content.mono {
            padding: 11px 13px;
            border: 1px solid var(--code-border);
            border-radius: 13px;
            background: var(--code-bg);
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.78rem;
            line-height: 1.68;
            color: var(--text);
        }

        .content-toggle {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 8px;
            padding: 2px 0;
            border: 0;
            background: transparent;
            color: var(--primary);
            font-family: inherit;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
        }

        .content-toggle .bi {
            font-size: 0.68rem;
        }

        .content-toggle:hover {
            text-decoration: underline;
        }

        /* Divided Bottom Action Bar (Salin | Pin | Hapus) */
        .card-actions {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            border-top: 1px solid var(--border);
        }

        .action-cell {
            position: relative;
            display: flex;
            margin: 0;
        }

        .action-cell + .action-cell {
            border-left: 1px solid var(--border);
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            height: 44px;
            padding: 0 8px;
            border: 0;
            background: transparent;
            font-family: inherit;
            font-size: 0.81rem;
            font-weight: 700;
            color: var(--text);
            cursor: pointer;
            transition: background-color 0.18s ease, color 0.18s ease, transform 0.12s ease;
        }

        .action-btn i {
            font-size: 0.88rem;
        }

        .action-btn:hover {
            background: rgba(15, 45, 115, 0.03);
        }

        html[data-theme="dark"] .action-btn:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        .action-btn:active {
            transform: scale(0.95);
        }

        .action-copy.copied {
            background: var(--success-soft);
            color: var(--success);
        }

        .action-copy.copy-failed {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .action-pin.pinned-active {
            color: var(--amber);
        }

        .action-delete {
            color: var(--danger);
        }

        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 44vh;
            padding: 32px 18px;
            text-align: center;
            animation: fadeSlideUp 0.45s ease both;
        }

        .empty-icon {
            width: 76px;
            height: 76px;
            margin-bottom: 18px;
            display: grid;
            place-items: center;
            border-radius: 22px;
            background: #a3c7ff;
            color: #0d47d9;
            font-size: 2.1rem;
            box-shadow: 0 16px 32px -14px rgba(13, 71, 217, 0.35);
            animation: gentleBob 3.6s ease-in-out infinite;
        }

        html[data-theme="dark"] .empty-icon {
            background: rgba(59, 130, 246, 0.24);
            color: #60a5fa;
        }

        @keyframes gentleBob {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .empty-state h2 {
            margin: 0 0 6px;
            font-size: 1.12rem;
            font-weight: 800;
            color: var(--text);
        }

        .empty-state p {
            max-width: 270px;
            margin: 0;
            color: var(--muted);
            font-size: 0.87rem;
            line-height: 1.55;
        }

        .empty-link {
            margin-top: 14px;
            padding: 8px 16px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
        }

        /* Floating Action Button (FAB) */
        .fab {
            position: fixed;
            right: 22px;
            bottom: calc(22px + env(safe-area-inset-bottom));
            z-index: 1030;
            width: 60px;
            height: 60px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: var(--primary);
            color: #ffffff;
            font-size: 1.65rem;
            box-shadow: 0 14px 28px -8px rgba(26, 86, 219, 0.65);
            cursor: pointer;
            transition: transform 0.18s ease, background-color 0.2s ease;
        }

        .fab:hover {
            background: var(--primary-hover);
        }

        .fab:active {
            transform: scale(0.92);
        }

        .fab-icon {
            display: block;
            transition: transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .fab.is-open .fab-icon {
            transform: rotate(135deg);
        }

        /* Toast */
        .copy-toast {
            position: fixed;
            left: 50%;
            bottom: calc(94px + env(safe-area-inset-bottom));
            z-index: 2000;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 999px;
            background: #0b1633;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate(-50%, 14px);
            box-shadow: 0 16px 34px -10px rgba(11, 22, 51, 0.5);
            transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s;
        }

        html[data-theme="dark"] .copy-toast {
            background: #f1f5f9;
            color: #0b1633;
        }

        .copy-toast.show {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }

        .copy-toast i {
            color: #34d399;
        }

        html[data-theme="dark"] .copy-toast i {
            color: #059669;
        }

        /* Bottom Sheet Offcanvas */
        .offcanvas.offcanvas-bottom {
            height: auto;
            max-height: 88vh;
            max-width: 480px;
            margin: 0 auto;
            border: 1px solid var(--border);
            border-bottom: 0;
            border-radius: 26px 26px 0 0;
            background: var(--card);
            color: var(--text);
            box-shadow: 0 -20px 50px -15px rgba(15, 45, 115, 0.22);
        }

        .offcanvas-body {
            padding: 12px 20px calc(24px + env(safe-area-inset-bottom));
            overflow-y: auto;
        }

        .sheet-handle {
            width: 40px;
            height: 5px;
            margin: 0 auto 14px;
            border-radius: 999px;
            background: var(--border-strong);
        }

        .sheet-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .sheet-eyebrow {
            display: block;
            margin-bottom: 2px;
            color: var(--primary);
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .sheet-title {
            margin: 0;
            font-size: 1.32rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .sheet-close {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 50%;
            background: var(--bg-base);
            color: var(--muted);
            font-size: 0.82rem;
            cursor: pointer;
        }

        .form-label {
            margin-bottom: 0.42rem;
            font-size: 0.81rem;
            font-weight: 700;
            color: var(--text);
        }

        .form-control {
            border: 1.5px solid var(--border-strong);
            border-radius: 14px;
            background: var(--input-bg);
            color: var(--text);
            font-family: inherit;
            font-size: 0.92rem;
            box-shadow: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: var(--card);
            color: var(--text);
            box-shadow: 0 0 0 4px var(--primary-ring);
        }

        input.form-control {
            height: 48px;
            padding: 0 14px;
        }

        .sheet-textarea {
            min-height: 112px;
            padding: 12px 14px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8rem;
            line-height: 1.6;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .category-pill {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 42px;
            min-width: 0;
            padding: 0 10px;
            overflow: hidden;
            border: 1px solid var(--cat-border, var(--border-strong));
            border-radius: 999px;
            background: var(--cat-bg, var(--bg-base));
            color: var(--cat-text, var(--text-soft));
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .category-pill > .bi {
            flex-shrink: 0;
        }

        .category-pill > span {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .btn-check:checked + .category-pill {
            border-color: transparent;
            background: var(--cat-solid, var(--primary));
            color: #ffffff;
            box-shadow: 0 8px 16px -8px var(--cat-solid, rgba(26, 86, 219, 0.7));
        }

        .btn-check:focus-visible + .category-pill {
            outline: 3px solid var(--primary-ring);
            outline-offset: 2px;
        }

        .sheet-submit {
            width: 100%;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
            border: 0;
            border-radius: 15px;
            background: var(--primary);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.98rem;
            font-weight: 700;
            box-shadow: 0 12px 24px -10px rgba(26, 86, 219, 0.58);
            cursor: pointer;
            transition: transform 0.14s ease, background-color 0.2s ease;
        }

        .sheet-submit:hover {
            background: var(--primary-hover);
        }

        .sheet-submit:active {
            transform: scale(0.97);
        }

        .invalid-note {
            margin-top: 5px;
            color: var(--danger);
            font-size: 0.76rem;
            font-weight: 600;
        }

        /* Category Manager */
        .category-empty {
            grid-column: 1 / -1;
            margin: 0;
            padding: 12px 4px;
            color: var(--muted);
            font-size: 0.82rem;
            line-height: 1.5;
        }

        .sheet-section + .sheet-section {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .sheet-section-title {
            margin: 2px 0 14px;
            color: var(--text);
            font-size: 1.04rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .category-list-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .category-list-heading .sheet-section-title {
            margin-bottom: 12px;
        }

        .category-count {
            flex-shrink: 0;
            min-width: 28px;
            padding: 5px 9px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 0.72rem;
            font-weight: 800;
            text-align: center;
        }

        .color-options {
            display: flex;
            flex-wrap: nowrap;
            gap: 8px;
            padding: 2px 0 4px;
        }

        .color-options .color-choice {
            flex: 0 1 42px;
            width: 42px;
            min-width: 0;
            height: auto;
            aspect-ratio: 1;
        }

        .color-choice {
            position: relative;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 2px solid var(--border-strong);
            border-radius: 50%;
            background: var(--bg-base);
            cursor: pointer;
            transition: transform 0.16s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .color-choice::after {
            content: '';
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--cat-solid);
            box-shadow: 0 3px 8px -2px rgba(15, 23, 42, 0.25);
        }

        .color-choice:hover {
            transform: scale(1.06);
        }

        .btn-check:checked + .color-choice {
            border-color: var(--cat-solid);
            box-shadow: 0 0 0 4px var(--cat-bg);
        }

        .color-choice-custom {
            padding: 0;
            overflow: hidden;
            font-family: inherit;
            cursor: pointer;
        }

        .color-choice-custom::after {
            position: absolute;
            inset: 4px;
            width: auto;
            height: auto;
            background: conic-gradient(from 35deg, #ef4444, #f59e0b, #facc15, #22c55e, #06b6d4, #3b82f6, #a855f7, #ec4899, #ef4444);
            box-shadow: none;
        }

        .color-choice-custom > .bi {
            position: relative;
            z-index: 1;
            color: #ffffff;
            font-size: 0.82rem;
            text-shadow: 0 1px 5px rgba(15, 23, 42, 0.55);
        }

        .color-choice-custom:hover {
            transform: scale(1.06);
        }

        .color-choice-custom:focus-visible {
            outline: 3px solid var(--primary-ring);
            outline-offset: 2px;
        }

        .btn-check:checked + .color-choice-custom {
            border-color: var(--custom-cat-color, var(--primary));
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--custom-cat-color, var(--primary)) 15%, transparent);
        }

        .custom-color-panel {
            display: grid;
            grid-template-rows: 0fr;
            margin-top: 0;
            opacity: 0;
            visibility: hidden;
            transition: grid-template-rows 0.3s ease, margin-top 0.3s ease, opacity 0.22s ease, visibility 0s linear 0.3s;
        }

        .custom-color-panel.is-open {
            grid-template-rows: 1fr;
            margin-top: 12px;
            opacity: 1;
            visibility: visible;
            transition: grid-template-rows 0.3s ease, margin-top 0.3s ease, opacity 0.22s ease, visibility 0s;
        }

        .custom-color-panel-inner {
            min-height: 0;
            overflow: hidden;
        }

        .custom-color-card {
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: var(--bg-base);
        }

        .custom-color-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 11px;
        }

        .custom-color-title {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--text);
            font-size: 0.8rem;
            font-weight: 800;
        }

        .custom-color-title .bi {
            color: var(--primary);
        }

        .custom-color-hint {
            color: var(--muted);
            font-size: 0.66rem;
            font-weight: 600;
            text-align: right;
        }

        .custom-color-controls {
            display: grid;
            grid-template-columns: minmax(82px, 0.85fr) minmax(0, 1.15fr);
            align-items: center;
            gap: 10px;
        }

        .custom-color-native {
            width: 100%;
            height: 48px;
            padding: 4px;
            border: 1.5px solid var(--border-strong);
            border-radius: 14px;
            background: var(--input-bg);
            cursor: pointer;
        }

        .custom-color-native::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        .custom-color-native::-webkit-color-swatch {
            border: 0;
            border-radius: 10px;
        }

        .custom-color-native::-moz-color-swatch {
            border: 0;
            border-radius: 10px;
        }

        .custom-color-hex {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.84rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .custom-color-feedback {
            display: none;
            margin-top: 8px;
            color: var(--danger);
            font-size: 0.72rem;
            font-weight: 600;
        }

        .custom-color-feedback.is-visible {
            display: block;
        }

        .custom-color-preview-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .custom-color-preview-label {
            flex-shrink: 0;
            color: var(--muted);
            font-size: 0.66rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .custom-color-preview {
            max-width: 100%;
            background: var(--custom-preview-bg, var(--primary-soft));
            color: var(--custom-preview-color, var(--primary));
        }

        html[data-theme="dark"] .custom-color-preview {
            color: color-mix(in srgb, var(--custom-preview-color) 82%, white);
        }

        .pin-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: var(--bg-base);
        }

        .pin-option-text {
            flex: 1;
            min-width: 0;
            margin: 0;
            color: var(--text-soft);
            font-size: 0.82rem;
            font-weight: 700;
            line-height: 1.4;
            cursor: pointer;
        }

        .pin-option-text small {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: 0.7rem;
            font-weight: 500;
            line-height: 1.45;
        }

        .pin-switch {
            flex-shrink: 0;
            min-height: auto;
            margin: 0;
            padding: 0;
        }

        .pin-switch .form-check-input {
            width: 2.75em;
            height: 1.5em;
            margin: 0;
            float: none;
            border: 0;
            background-color: var(--border-strong);
            cursor: pointer;
        }

        .pin-switch .form-check-input:checked {
            background-color: var(--primary);
        }

        .pin-switch .form-check-input:focus {
            border-color: transparent;
            box-shadow: 0 0 0 4px var(--primary-ring);
        }

        .category-manage-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .category-manage-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 50px;
            padding: 8px 8px 8px 13px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--bg-base);
        }

        .category-manage-badge {
            flex-shrink: 1;
            min-width: 0;
        }

        .category-row-actions {
            display: flex;
            flex-shrink: 0;
            gap: 2px;
        }

        .category-row-actions form {
            display: flex;
            margin: 0;
        }

        .cat-icon-btn {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: var(--muted);
            font-size: 0.82rem;
            cursor: pointer;
            transition: background-color 0.18s ease, color 0.18s ease, transform 0.12s ease;
        }

        .cat-icon-btn:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .cat-icon-btn:active {
            transform: scale(0.9);
        }

        .cat-pin-btn.is-active {
            background: var(--amber-soft);
            color: var(--pin);
        }

        .cat-delete-btn:hover {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .category-sheet-error {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 12px 0;
            padding: 10px 12px;
            border: 1px solid rgba(220, 38, 38, 0.18);
            border-radius: 12px;
            background: var(--danger-soft);
            color: var(--danger);
            font-size: 0.78rem;
            font-weight: 600;
            line-height: 1.45;
        }

        .category-sheet-error .bi {
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Detail Modal */
        .detail-modal-dialog {
            width: calc(100% - 28px);
            max-width: 460px;
            margin-right: auto;
            margin-left: auto;
        }

        .detail-modal-box {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 24px;
            background: var(--card);
            color: var(--text);
            box-shadow: 0 28px 70px -24px rgba(15, 45, 115, 0.35);
        }

        html[data-theme="dark"] .detail-modal-box {
            box-shadow: 0 30px 80px -24px rgba(0, 0, 0, 0.8);
        }

        .detail-modal-header {
            align-items: flex-start;
            gap: 12px;
            padding: 20px 20px 15px;
            border-bottom: 1px solid var(--border);
        }

        .detail-modal-heading {
            flex: 1;
            min-width: 0;
        }

        .detail-modal-actions {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-badge {
            gap: 6px;
        }

        .detail-badge i {
            font-size: 0.76rem;
        }

        .detail-modal-title {
            margin: 11px 0 0;
            color: var(--text);
            font-size: 1.16rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.38;
            overflow-wrap: anywhere;
        }

        .detail-modal-close,
        .detail-modal-search-toggle {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 50%;
            background: var(--bg-base);
            color: var(--muted);
            font-size: 0.8rem;
            cursor: pointer;
            transition: transform 0.15s ease, color 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
        }

        .detail-modal-close:hover,
        .detail-modal-search-toggle:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary);
        }

        .detail-modal-close:active,
        .detail-modal-search-toggle:active {
            transform: scale(0.9);
        }

        .detail-modal-search-toggle.is-active {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary);
        }

        .detail-modal-search-bar {
            flex: 0 0 auto;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height 0.26s ease, opacity 0.2s ease;
        }

        .detail-modal-search-bar.is-open {
            max-height: 80px;
            opacity: 1;
        }

        .modal-search-inner {
            padding: 14px 20px 0;
        }

        .modal-search-pill {
            display: flex;
            align-items: center;
            gap: 5px;
            height: 42px;
            padding: 0 6px 0 13px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--code-bg);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .modal-search-pill:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }

        .modal-search-pill > .bi-search {
            flex-shrink: 0;
            color: var(--muted);
            font-size: 0.88rem;
        }

        .modal-search-pill input {
            flex: 1;
            min-width: 0;
            height: 100%;
            padding: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font-family: inherit;
            font-size: 0.83rem;
            font-weight: 500;
        }

        .modal-search-pill input::placeholder {
            color: var(--muted);
        }

        .modal-search-pill input::-webkit-search-cancel-button {
            display: none;
        }

        .modal-search-clear {
            flex-shrink: 0;
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 0.66rem;
            cursor: pointer;
        }

        .modal-search-count {
            flex-shrink: 0;
            min-width: 36px;
            color: var(--muted);
            font-size: 0.7rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            text-align: center;
        }

        .modal-search-nav {
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: var(--text-soft);
            font-size: 0.72rem;
            cursor: pointer;
            transition: background-color 0.16s ease, color 0.16s ease, transform 0.12s ease;
        }

        .modal-search-nav:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .modal-search-nav:active {
            transform: scale(0.9);
        }

        .detail-modal-body {
            padding: 18px 20px 20px;
        }

        .detail-modal-text {
            margin: 0;
            color: var(--text-soft);
            font-size: 0.9rem;
            line-height: 1.72;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .detail-modal-text.mono {
            padding: 14px;
            border: 1px solid var(--code-border);
            border-radius: 14px;
            background: var(--code-bg);
            color: var(--text);
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.8rem;
            line-height: 1.75;
        }

        .detail-modal-text .vault-highlight {
            padding: 0 1px;
            border-radius: 3px;
            background: rgba(250, 204, 21, 0.38);
            color: inherit;
            -webkit-box-decoration-break: clone;
            box-decoration-break: clone;
        }

        html[data-theme="dark"] .detail-modal-text .vault-highlight {
            background: rgba(251, 191, 36, 0.28);
        }

        .detail-modal-text .vault-highlight.active {
            background: #fbbf24;
            color: #111827;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.22);
        }

        .detail-modal-footer {
            display: block;
            padding: 16px 20px calc(20px + env(safe-area-inset-bottom));
            border-top: 1px solid var(--border);
        }

        .detail-copy-btn {
            width: 100%;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border: 0;
            border-radius: 15px;
            background: var(--primary);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.94rem;
            font-weight: 700;
            box-shadow: 0 12px 24px -10px rgba(26, 86, 219, 0.58);
            cursor: pointer;
            transition: transform 0.14s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .detail-copy-btn:hover {
            background: var(--primary-hover);
        }

        .detail-copy-btn:active {
            transform: scale(0.98);
        }

        .detail-copy-btn.copied {
            background: #16a34a;
            color: #ffffff;
            box-shadow: 0 12px 24px -10px rgba(22, 163, 74, 0.55);
        }

        .detail-copy-btn.copied:hover {
            background: #15803d;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes noticeIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (min-width: 520px) {
            .app-shell {
                box-shadow: 0 0 70px rgba(15, 45, 115, 0.12);
            }

            .fab {
                right: calc(50vw - 240px + 22px);
            }
        }
    </style>
</head>
<body>
    @php
        $activeCategory = request('category', 'Semua');
        if (! is_string($activeCategory)) {
            $activeCategory = 'Semua';
        }
        $categoryNames = $allCategories->pluck('name');
        if ($activeCategory !== 'Semua' && ! $categoryNames->contains($activeCategory)) {
            $activeCategory = 'Semua';
        }
        $activeCategoryModel = $allCategories->firstWhere('name', $activeCategory);
        $showActiveUnpinned = $activeCategoryModel && ! $activeCategoryModel->is_pinned;
        $categoryLookup = $allCategories->keyBy('name');
        $categoryColorPresets = ['blue' => 'Biru', 'purple' => 'Ungu', 'teal' => 'Teal', 'amber' => 'Amber', 'rose' => 'Rose', 'emerald' => 'Emerald'];
        $presetCategoryColors = array_keys($categoryColorPresets);
        $isCustomCategoryColor = function ($color) {
            return is_string($color) && preg_match('/^#[0-9A-Fa-f]{6}$/', $color) === 1;
        };
        $categoryBadgeClass = function ($color) use ($presetCategoryColors, $isCustomCategoryColor) {
            if ($isCustomCategoryColor($color)) {
                return 'cat-custom';
            }

            return 'cat-'.(in_array($color, $presetCategoryColors, true) ? $color : 'blue');
        };
        $categoryBadgeStyle = function ($color) use ($isCustomCategoryColor) {
            return $isCustomCategoryColor($color) ? '--custom-cat-color: '.$color.';' : '';
        };
    @endphp

    <div class="app-shell">
        <!-- Sky Clouds & Flowing Silk Wave Ribbons -->
        <div class="sky-atmosphere" aria-hidden="true">
            <div class="cloud-puff-1"></div>
            <div class="cloud-puff-2"></div>
            <div class="silk-waves">
                <svg viewBox="0 0 600 220" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="silkGrad1" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.28"/>
                            <stop offset="50%" stop-color="#60a5fa" stop-opacity="0.14"/>
                            <stop offset="100%" stop-color="#2563eb" stop-opacity="0.26"/>
                        </linearGradient>
                        <linearGradient id="silkGrad2" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#ffffff" stop-opacity="0.65"/>
                            <stop offset="50%" stop-color="#93c5fd" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#ffffff" stop-opacity="0.55"/>
                        </linearGradient>
                    </defs>
                    <path class="silk-ribbon-1" fill="url(#silkGrad1)" d="M-20,65 C120,125 250,15 390,55 C490,85 555,50 620,25 L620,115 C540,145 465,120 375,95 C235,55 115,165 -20,110 Z"></path>
                    <path class="silk-ribbon-2" fill="url(#silkGrad2)" d="M-20,90 C130,145 270,35 415,75 C510,102 565,70 620,48 L620,135 C545,160 470,132 385,108 C245,68 120,175 -20,128 Z"></path>
                </svg>
            </div>
        </div>

        <header class="app-header" id="appHeader">
            <div class="header-top">
                <div class="brand-cluster">
                    <div class="brand-squircle" style="background: transparent; padding: 0; overflow: hidden;" aria-hidden="true">
                        <svg viewBox="0 0 100 100" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <clipPath id="qvSquircleHeader">
                                    <rect width="100" height="100" rx="24" />
                                </clipPath>
                            </defs>
                            <g clip-path="url(#qvSquircleHeader)">
                                <rect width="100" height="100" fill="#38bdf8" />
                                <polygon points="0,0 44,0 68,100 0,100" fill="#0f2964" />
                                <circle cx="33" cy="46" r="14.5" fill="none" stroke="#ffffff" stroke-width="7.5" />
                                <path d="M42 57 L58 84" stroke="#ffffff" stroke-width="7.5" stroke-linecap="round" />
                                <path d="M49 69 L57 64.5 M53.5 76.5 L61.5 72" stroke="#ffffff" stroke-width="6" stroke-linecap="round" />
                                <path d="M56 32 L68.5 60 L81 32" fill="none" stroke="#ffffff" stroke-width="7.5" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                        </svg>
                    </div>
                    <div class="brand-text-wrap">
                        <span class="brand-title">QUICK<br>VAULT</span>
                        <span class="count-pill">{{ $vaults->count() }} item</span>
                    </div>
                </div>

                <div class="header-actions">
                    <button type="button" class="theme-pill" id="themeToggle" aria-label="Ganti tema" title="Ganti tema">
                        <span class="pill-dot dot-sun"><i class="bi bi-sun-fill"></i></span>
                        <span class="pill-dot dot-moon"><i class="bi bi-moon-fill"></i></span>
                    </button>

                    <form class="logout-form" method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn" aria-label="Logout" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="greeting-wrap">
                <h1 class="greeting" id="greetingText">Selamat<br>Pagi, Ari</h1>
            </div>

            <form class="search-form" method="GET" action="{{ route('vaults.index') }}" role="search">
                @if ($activeCategory !== 'Semua')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                <div class="search-pill">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul atau isi vault..."
                        aria-label="Cari vault"
                        autocomplete="off"
                        enterkeyhint="search"
                    >
                    @if (request()->filled('search'))
                        <a class="search-reset" href="{{ route('vaults.index', array_filter(['category' => $activeCategory === 'Semua' ? null : $activeCategory])) }}" aria-label="Hapus pencarian">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>

            <nav class="chips" id="categoryChips" aria-label="Filter kategori">
                <a
                    class="chip {{ $activeCategory === 'Semua' ? 'active' : '' }}"
                    href="{{ route('vaults.index', array_filter(['search' => request('search')])) }}"
                    @if ($activeCategory === 'Semua') aria-current="page" @endif
                >
                    Semua
                </a>

                @if ($showActiveUnpinned)
                    <a
                        class="chip active"
                        href="{{ route('vaults.index', array_filter(['search' => request('search'), 'category' => $activeCategory])) }}"
                        aria-current="page"
                    >
                        {{ $activeCategory }}
                    </a>
                @endif

                @foreach ($pinnedCategories as $category)
                    @php
                        $isActive = $activeCategory === $category->name;
                        $chipParams = array_filter([
                            'search' => request('search'),
                            'category' => $category->name,
                        ]);
                    @endphp
                    <a
                        class="chip {{ $isActive ? 'active' : '' }}"
                        href="{{ route('vaults.index', $chipParams) }}"
                        @if ($isActive) aria-current="page" @endif
                    >
                        {{ $category->name }}
                    </a>
                @endforeach

                <button
                    type="button"
                    class="chip chip-manage"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#categorySheet"
                    aria-controls="categorySheet"
                >
                    <i class="bi bi-sliders" aria-hidden="true"></i>
                    <span>Atur</span>
                </button>
            </nav>
        </header>

        <main class="app-main">
            @if (session('success'))
                <div class="app-notice notice-success" role="status" data-auto-dismiss>
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <div class="notice-body">{{ session('success') }}</div>
                    <button type="button" class="notice-close" data-dismiss-notice aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="app-notice notice-error" role="alert">
                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                    <div class="notice-body">
                        <strong>Belum bisa disimpan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="notice-close" data-dismiss-notice aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            @endif

            @if ($vaults->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                    @if (request()->filled('search') || $activeCategory !== 'Semua')
                        <h2>Belum ada yang cocok</h2>
                        <p>Coba kata kunci lain atau pilih kategori <strong>Semua</strong>.</p>
                        <a class="empty-link" href="{{ route('vaults.index') }}">Reset filter</a>
                    @else
                        <h2>Vault kamu masih kosong</h2>
                        <p>Ketuk tombol <strong>+</strong> di kanan bawah untuk menyimpan catatan pertamamu.</p>
                    @endif
                </div>
            @else
                <div class="vault-list">
                    @foreach ($vaults as $vault)
                        @php
                            $categoryName = $vault->category;
                            $categoryColor = $categoryLookup->get($categoryName)?->color ?? 'blue';
                            $categoryBadgeClassValue = $categoryBadgeClass($categoryColor);
                            $categoryBadgeStyleValue = $categoryBadgeStyle($categoryColor);
                            $isMonospace = in_array($categoryName, ['Kode', 'Prompt'], true);
                        @endphp
                        <article class="vault-card {{ $vault->is_pinned ? 'is-pinned' : '' }}" style="animation-delay: {{ $loop->index * 55 }}ms">
                            <div class="card-body-area">
                                <div class="card-top">
                                    <span class="cat-badge {{ $categoryBadgeClassValue }}" @if ($categoryBadgeStyleValue !== '') style="{{ $categoryBadgeStyleValue }}" @endif><span>{{ $categoryName }}</span></span>
                                    @if ($vault->is_pinned)
                                        <span class="pin-flag" title="Disematkan">
                                            <i class="bi bi-pin-fill"></i>
                                        </span>
                                    @endif
                                </div>

                                <h2 class="vault-title">{{ $vault->title }}</h2>

                                <div class="content-wrap">
                                    <div class="vault-content {{ $isMonospace ? 'mono' : '' }}">{{ $vault->content }}</div>
                                    <button
                                        type="button"
                                        class="content-toggle d-none"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-title="{{ $vault->title }}"
                                        data-category="{{ $vault->category }}"
                                        data-color="{{ $categoryColor }}"
                                        data-content="{{ $vault->content }}"
                                    >
                                        <span>Lihat penuh</span>
                                        <i class="bi bi-arrows-angle-expand" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="card-actions">
                                <div class="action-cell">
                                    <button type="button" class="action-btn action-copy" data-copy data-content="{{ $vault->content }}">
                                        <i class="bi bi-copy" aria-hidden="true"></i>
                                        <span>Salin</span>
                                    </button>
                                </div>

                                <form class="action-cell" method="POST" action="{{ route('vaults.pin', $vault) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="action-btn action-pin {{ $vault->is_pinned ? 'pinned-active' : '' }}">
                                        <i class="bi {{ $vault->is_pinned ? 'bi-pin-fill' : 'bi-pin-angle' }}" aria-hidden="true"></i>
                                        <span>{{ $vault->is_pinned ? 'Lepas' : 'Pin' }}</span>
                                    </button>
                                </form>

                                <form class="action-cell" method="POST" action="{{ route('vaults.destroy', $vault) }}" onsubmit="return confirm('Hapus item ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn action-delete">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </main>

        <button
            type="button"
            class="fab"
            id="vaultFab"
            data-bs-toggle="offcanvas"
            data-bs-target="#vaultSheet"
            aria-controls="vaultSheet"
            aria-label="Tambah catatan baru"
        >
            <i class="bi bi-plus-lg fab-icon" aria-hidden="true"></i>
        </button>

        <div class="copy-toast" id="copyToast" role="status" aria-live="polite">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span id="copyToastText">Tersalin ke clipboard</span>
        </div>

        <div class="offcanvas offcanvas-bottom" tabindex="-1" id="vaultSheet" aria-labelledby="vaultSheetLabel">
            <div class="offcanvas-body">
                <div class="sheet-handle" aria-hidden="true"></div>

                <div class="sheet-heading">
                    <div>
                        <span class="sheet-eyebrow">Tambah baru</span>
                        <h2 class="sheet-title" id="vaultSheetLabel">Simpan ke Vault</h2>
                    </div>
                    <button type="button" class="sheet-close" data-bs-dismiss="offcanvas" aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('vaults.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Judul</label>
                        <input
                            type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            maxlength="120"
                            placeholder="Misal: Koneksi Database Laravel"
                            required
                        >
                        @error('title')
                            <div class="invalid-note">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Kategori</label>
                        <div class="category-grid">
                            @php
                                $defaultCategory = old('category', $allCategories->firstWhere('name', 'Catatan')?->name ?? $allCategories->first()?->name);
                                $categoryIconMap = [
                                    'Kode' => 'bi-code-slash',
                                    'Prompt' => 'bi-stars',
                                    'Link' => 'bi-link-45deg',
                                    'Catatan' => 'bi-journal-text',
                                ];
                            @endphp
                            @forelse ($allCategories as $category)
                                @php
                                    $categoryPillClass = $categoryBadgeClass($category->color);
                                    $categoryPillStyle = $categoryBadgeStyle($category->color);
                                @endphp
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="category"
                                    id="category-choice-{{ $category->id }}"
                                    value="{{ $category->name }}"
                                    @checked($defaultCategory === $category->name)
                                >
                                <label class="category-pill {{ $categoryPillClass }}" for="category-choice-{{ $category->id }}" @if ($categoryPillStyle !== '') style="{{ $categoryPillStyle }}" @endif>
                                    <i class="bi {{ $categoryIconMap[$category->name] ?? 'bi-tag' }}" aria-hidden="true"></i>
                                    <span>{{ $category->name }}</span>
                                </label>
                            @empty
                                <p class="category-empty">Belum ada kategori. Buka <strong>Atur</strong> untuk menambahkan kategori.</p>
                            @endforelse
                        </div>
                        @error('category')
                            <div class="invalid-note">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Isi catatan</label>
                        <textarea
                            class="form-control sheet-textarea @error('content') is-invalid @enderror"
                            id="content"
                            name="content"
                            rows="4"
                            placeholder="Tulis kode, prompt, link, atau catatanmu di sini..."
                            required
                        >{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-note">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="sheet-submit">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span>Simpan ke Vault</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="offcanvas offcanvas-bottom" tabindex="-1" id="categorySheet" aria-labelledby="categorySheetLabel">
            @php
                $categoryFormHasErrors = $errors->has('name') || $errors->has('color') || $errors->has('is_pinned');
            @endphp
            <div class="offcanvas-body">
                <div class="sheet-handle" aria-hidden="true"></div>

                <div class="sheet-heading">
                    <div>
                        <span class="sheet-eyebrow">Pengaturan</span>
                        <h2 class="sheet-title" id="categorySheetLabel">Pengaturan Kategori</h2>
                    </div>
                    <button type="button" class="sheet-close" data-bs-dismiss="offcanvas" aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <section class="sheet-section">
                    <span class="sheet-eyebrow">Baru</span>
                    <h3 class="sheet-section-title">Tambah Kategori Baru</h3>

                    <form method="POST" action="{{ route('categories.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Nama kategori</label>
                            <input
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                id="categoryName"
                                name="name"
                                value="{{ old('name') }}"
                                maxlength="30"
                                placeholder="Misal: Akun"
                                required
                            >
                            @error('name')
                                <div class="invalid-note">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Warna badge</label>
                            @php
                                $selectedCategoryColor = old('color', 'blue');
                                if (! is_string($selectedCategoryColor)) {
                                    $selectedCategoryColor = 'blue';
                                }
                                $customCategoryColorSelected = $isCustomCategoryColor($selectedCategoryColor);
                                $customCategoryColorValue = $customCategoryColorSelected ? strtoupper($selectedCategoryColor) : '#2563EB';
                                if ($customCategoryColorSelected) {
                                    $selectedPresetCategoryColor = null;
                                } else {
                                    $selectedPresetCategoryColor = isset($categoryColorPresets[$selectedCategoryColor])
                                        ? $selectedCategoryColor
                                        : 'blue';
                                }
                                $customPreviewRgb = implode(', ', array_map('hexdec', str_split(ltrim($customCategoryColorValue, '#'), 2)));
                                $customPreviewText = old('name') ?: 'Kategori Baru';
                            @endphp
                            <div class="color-options">
                                @foreach ($categoryColorPresets as $color => $colorLabel)
                                    <input
                                        type="radio"
                                        class="btn-check"
                                        name="color"
                                        id="category-color-{{ $color }}"
                                        value="{{ $color }}"
                                        @checked($selectedPresetCategoryColor === $color)
                                    >
                                    <label
                                        class="color-choice cat-{{ $color }}"
                                        for="category-color-{{ $color }}"
                                        title="Warna {{ $colorLabel }}"
                                    >
                                        <span class="visually-hidden">{{ $colorLabel }}</span>
                                    </label>
                                @endforeach
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="color"
                                    id="category-color-custom"
                                    value="{{ $customCategoryColorValue }}"
                                    aria-label="Warna kustom"
                                    @checked($customCategoryColorSelected)
                                >
                                <button
                                    type="button"
                                    class="color-choice color-choice-custom"
                                    id="customColorToggle"
                                    title="Pilih warna kustom"
                                    aria-controls="customColorPanel"
                                    aria-expanded="{{ $customCategoryColorSelected ? 'true' : 'false' }}"
                                    style="--custom-cat-color: {{ $customCategoryColorValue }};"
                                >
                                    <i class="bi bi-palette-fill" aria-hidden="true"></i>
                                    <span class="visually-hidden">Pilih warna kustom</span>
                                </button>
                            </div>

                            <div
                                class="custom-color-panel {{ $customCategoryColorSelected ? 'is-open' : '' }}"
                                id="customColorPanel"
                                aria-hidden="{{ $customCategoryColorSelected ? 'false' : 'true' }}"
                            >
                                <div class="custom-color-panel-inner">
                                    <div class="custom-color-card">
                                        <div class="custom-color-head">
                                            <span class="custom-color-title">
                                                <i class="bi bi-palette" aria-hidden="true"></i>
                                                Warna Kustom
                                            </span>
                                            <span class="custom-color-hint">Geser spektrum atau ketik HEX</span>
                                        </div>
                                        <div class="custom-color-controls">
                                            <input
                                                type="color"
                                                class="custom-color-native"
                                                id="customColorNative"
                                                value="{{ $customCategoryColorValue }}"
                                                aria-label="Pilih spektrum warna"
                                            >
                                            <input
                                                type="text"
                                                class="form-control custom-color-hex"
                                                id="customColorHex"
                                                value="{{ $customCategoryColorValue }}"
                                                maxlength="7"
                                                autocomplete="off"
                                                autocapitalize="characters"
                                                spellcheck="false"
                                                aria-label="Kode warna HEX"
                                                aria-describedby="customColorFeedback"
                                                placeholder="#2563EB"
                                            >
                                        </div>
                                        <div class="custom-color-feedback" id="customColorFeedback" role="alert">
                                            Gunakan format HEX 6 digit, misal #EC4899.
                                        </div>
                                        <div class="custom-color-preview-row">
                                            <span class="custom-color-preview-label">Pratinjau</span>
                                            <span
                                                class="cat-badge custom-color-preview"
                                                id="customColorPreview"
                                                style="--custom-preview-color: {{ $customCategoryColorValue }}; --custom-preview-bg: rgba({{ $customPreviewRgb }}, 0.14);"
                                            >
                                                <span id="customColorPreviewText">{{ $customPreviewText }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @error('color')
                                <div class="invalid-note">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pin-option">
                            <label class="pin-option-text" for="categoryPinned">
                                Tampilkan di filter atas (Pin)
                                <small>Kategori akan muncul di baris chip filter header.</small>
                            </label>
                            <div class="form-check form-switch pin-switch">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    name="is_pinned"
                                    id="categoryPinned"
                                    value="1"
                                    @checked(old('is_pinned', ! $categoryFormHasErrors))
                                >
                            </div>
                        </div>
                        @error('is_pinned')
                            <div class="invalid-note">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="sheet-submit">
                            <i class="bi bi-plus-circle" aria-hidden="true"></i>
                            <span>Tambah Kategori</span>
                        </button>
                    </form>
                </section>

                <section class="sheet-section">
                    <div class="category-list-heading">
                        <div>
                            <span class="sheet-eyebrow">Tersimpan</span>
                            <h3 class="sheet-section-title">Daftar Kategori</h3>
                        </div>
                        <span class="category-count">{{ $allCategories->count() }}</span>
                    </div>

                    @error('category_delete')
                        <div class="category-sheet-error" role="alert">
                            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror

                    <div class="category-manage-list">
                        @forelse ($allCategories as $category)
                            @php
                                $categoryManageBadgeClass = $categoryBadgeClass($category->color);
                                $categoryManageBadgeStyle = $categoryBadgeStyle($category->color);
                            @endphp
                            <div class="category-manage-row">
                                <span class="cat-badge category-manage-badge {{ $categoryManageBadgeClass }}" @if ($categoryManageBadgeStyle !== '') style="{{ $categoryManageBadgeStyle }}" @endif>
                                    <span>{{ $category->name }}</span>
                                </span>

                                <div class="category-row-actions">
                                    <form method="POST" action="{{ route('categories.pin', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="cat-icon-btn cat-pin-btn {{ $category->is_pinned ? 'is-active' : '' }}"
                                            title="{{ $category->is_pinned ? 'Lepas dari filter atas' : 'Pin ke filter atas' }}"
                                            aria-label="{{ $category->is_pinned ? 'Lepas '.$category->name.' dari filter atas' : 'Pin '.$category->name.' ke filter atas' }}"
                                        >
                                            <i class="bi {{ $category->is_pinned ? 'bi-pin-fill' : 'bi-pin-angle' }}" aria-hidden="true"></i>
                                        </button>
                                    </form>

                                    @if ($category->name !== 'Catatan')
                                        <form
                                            method="POST"
                                            action="{{ route('categories.destroy', $category) }}"
                                            onsubmit="return confirm('Hapus kategori ini? Vault terkait akan dipindahkan ke Catatan.')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="cat-icon-btn cat-delete-btn"
                                                title="Hapus kategori"
                                                aria-label="Hapus kategori {{ $category->name }}"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="category-empty">Belum ada kategori tersimpan.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable detail-modal-dialog">
            <div class="modal-content detail-modal-box">
                <div class="modal-header detail-modal-header">
                    <div class="detail-modal-heading">
                        <span class="cat-badge detail-badge cat-amber" id="detailModalBadge">
                            <i class="bi bi-journal-text" id="detailModalBadgeIcon" aria-hidden="true"></i>
                            <span id="detailModalBadgeText">Catatan</span>
                        </span>
                        <h2 class="modal-title detail-modal-title" id="detailModalTitle"></h2>
                    </div>
                    <div class="detail-modal-actions">
                        <button
                            type="button"
                            class="detail-modal-search-toggle"
                            id="toggleModalSearch"
                            aria-label="Cari di catatan"
                            aria-controls="modalSearchBar"
                            aria-expanded="false"
                            title="Cari di catatan"
                        >
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="detail-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="detail-modal-search-bar d-none" id="modalSearchBar">
                    <div class="modal-search-inner">
                        <div class="modal-search-pill">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input
                                type="search"
                                id="modalSearchInput"
                                placeholder="Cari kata di catatan ini..."
                                aria-label="Cari kata di catatan ini"
                                autocomplete="off"
                                enterkeyhint="next"
                            >
                            <button
                                type="button"
                                class="modal-search-clear d-none"
                                id="modalSearchClear"
                                aria-label="Hapus pencarian"
                            >
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                            </button>
                            <span class="modal-search-count" id="modalSearchCount" aria-live="polite">0/0</span>
                            <button type="button" class="modal-search-nav" id="modalSearchPrev" aria-label="Hasil sebelumnya" title="Sebelumnya">
                                <i class="bi bi-chevron-up" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="modal-search-nav" id="modalSearchNext" aria-label="Hasil berikutnya" title="Berikutnya">
                                <i class="bi bi-chevron-down" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal-body detail-modal-body">
                    <div class="detail-modal-text" id="detailModalContent"></div>
                </div>
                <div class="modal-footer detail-modal-footer">
                    <button type="button" class="detail-copy-btn" id="detailModalCopy" aria-live="polite">
                        <i class="bi bi-clipboard" aria-hidden="true"></i>
                        <span>Salin ke Clipboard</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var root = document.documentElement;
            var themeToggle = document.getElementById('themeToggle');
            var currentTheme = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';

            function applyTheme(theme) {
                currentTheme = theme;
                root.setAttribute('data-theme', theme);
                root.setAttribute('data-bs-theme', theme);
            }

            applyTheme(currentTheme);

            if (themeToggle) {
                themeToggle.addEventListener('click', function () {
                    var next = currentTheme === 'dark' ? 'light' : 'dark';
                    applyTheme(next);
                    try {
                        localStorage.setItem('vault-theme', next);
                    } catch (e) {}
                });
            }

            // Glass blur on header only when scrolled down
            var header = document.getElementById('appHeader');
            function onScroll() {
                if (!header) return;
                header.classList.toggle('is-scrolled', window.scrollY > 14);
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            var greeting = document.getElementById('greetingText');
            if (greeting) {
                var hour = new Date().getHours();
                var timeWord = 'Malam';
                if (hour >= 4 && hour < 11) {
                    timeWord = 'Pagi';
                } else if (hour >= 11 && hour < 15) {
                    timeWord = 'Siang';
                } else if (hour >= 15 && hour < 19) {
                    timeWord = 'Sore';
                }
                greeting.innerHTML = 'Selamat<br>' + timeWord + ', Ari';
            }

            var chips = document.getElementById('categoryChips');
            if (chips) {
                var activeChip = chips.querySelector('.chip.active');
                if (activeChip) {
                    var targetScroll = activeChip.offsetLeft - 18;
                    if (targetScroll > 0) {
                        chips.scrollLeft = targetScroll;
                    }
                }
            }

            var contentWraps = document.querySelectorAll('.content-wrap');

            function refreshContentToggles() {
                contentWraps.forEach(function (wrap) {
                    var content = wrap.querySelector('.vault-content');
                    var toggle = wrap.querySelector('.content-toggle');
                    if (!content || !toggle) return;

                    var overflowing = content.scrollHeight > content.clientHeight + 1;
                    toggle.classList.toggle('d-none', !overflowing);
                });
            }

            requestAnimationFrame(refreshContentToggles);
            window.addEventListener('load', refreshContentToggles);
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(refreshContentToggles);
            }

            var contentResizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(contentResizeTimer);
                contentResizeTimer = setTimeout(refreshContentToggles, 120);
            });

            var toast = document.getElementById('copyToast');
            var toastText = document.getElementById('copyToastText');
            var toastTimer;

            function showToast(message) {
                if (!toast || !toastText) return;
                toastText.textContent = message;
                toast.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () {
                    toast.classList.remove('show');
                }, 2000);
            }

            async function writeClipboard(text) {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                    return;
                }
                var area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.appendChild(area);
                area.select();
                var copied = document.execCommand('copy');
                area.remove();
                if (!copied) throw new Error('Clipboard unavailable');
            }

            document.querySelectorAll('[data-copy]').forEach(function (button) {
                var initialMarkup = button.innerHTML;

                button.addEventListener('click', async function () {
                    try {
                        await writeClipboard(button.dataset.content || '');
                        try { navigator.vibrate?.(30); } catch (e) {}

                        button.classList.remove('copy-failed');
                        button.classList.add('copied');
                        button.innerHTML = '<i class="bi bi-check-lg" aria-hidden="true"></i><span>Tersalin!</span>';
                        showToast('Tersalin ke clipboard');

                        clearTimeout(button.copyTimer);
                        button.copyTimer = setTimeout(function () {
                            button.classList.remove('copied');
                            button.innerHTML = initialMarkup;
                        }, 1500);
                    } catch (error) {
                        button.classList.add('copy-failed');
                        showToast('Gagal menyalin');
                        setTimeout(function () {
                            button.classList.remove('copy-failed');
                        }, 1500);
                    }
                });
            });

            var detailModal = document.getElementById('detailModal');
            var detailTitle = document.getElementById('detailModalTitle');
            var detailContent = document.getElementById('detailModalContent');
            var detailBadge = document.getElementById('detailModalBadge');
            var detailBadgeText = document.getElementById('detailModalBadgeText');
            var detailBadgeIcon = document.getElementById('detailModalBadgeIcon');
            var detailCopyButton = document.getElementById('detailModalCopy');
            var detailCopyMarkup = detailCopyButton ? detailCopyButton.innerHTML : '';
            var detailCategoryIcons = {
                'Kode': 'bi-code-slash',
                'Prompt': 'bi-stars',
                'Link': 'bi-link-45deg',
                'Catatan': 'bi-journal-text'
            };
            var detailCategoryColors = ['blue', 'purple', 'teal', 'amber', 'rose', 'emerald'];
            var detailCustomColorPattern = /^#[0-9a-f]{6}$/i;
            var detailRawContent = '';
            var modalSearchToggle = document.getElementById('toggleModalSearch');
            var modalSearchBar = document.getElementById('modalSearchBar');
            var modalSearchInput = document.getElementById('modalSearchInput');
            var modalSearchClear = document.getElementById('modalSearchClear');
            var modalSearchCount = document.getElementById('modalSearchCount');
            var modalSearchPrev = document.getElementById('modalSearchPrev');
            var modalSearchNext = document.getElementById('modalSearchNext');
            var modalSearchMatches = [];
            var modalSearchIndex = -1;
            var modalSearchHideTimer;
            var modalSearchFocusTimer;

            function escapeModalSearchHtml(value) {
                return String(value).replace(/[&<>"']/g, function (character) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[character];
                });
            }

            function updateModalSearchCount() {
                if (!modalSearchCount) return;

                var total = modalSearchMatches.length;
                modalSearchCount.textContent = total > 0 && modalSearchIndex >= 0
                    ? (modalSearchIndex + 1) + '/' + total
                    : '0/0';
            }

            function setActiveModalSearchMatch(index, shouldScroll) {
                if (!modalSearchMatches.length) {
                    modalSearchIndex = -1;
                    updateModalSearchCount();
                    return;
                }

                modalSearchIndex = (index + modalSearchMatches.length) % modalSearchMatches.length;

                modalSearchMatches.forEach(function (mark, markIndex) {
                    mark.classList.toggle('active', markIndex === modalSearchIndex);
                });

                updateModalSearchCount();

                if (shouldScroll) {
                    modalSearchMatches[modalSearchIndex].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }

            function renderModalSearch(query) {
                if (!detailContent) return;

                modalSearchMatches = [];
                modalSearchIndex = -1;

                if (!query || !query.trim()) {
                    detailContent.textContent = detailRawContent;
                    updateModalSearchCount();
                    return;
                }

                var lowerContent = detailRawContent.toLowerCase();
                var lowerQuery = query.toLowerCase();
                var html = '';
                var cursor = 0;
                var matchIndex = lowerContent.indexOf(lowerQuery);

                while (matchIndex !== -1) {
                    html += escapeModalSearchHtml(detailRawContent.slice(cursor, matchIndex));
                    html += '<mark class="vault-highlight">';
                    html += escapeModalSearchHtml(detailRawContent.slice(matchIndex, matchIndex + query.length));
                    html += '</mark>';

                    cursor = matchIndex + query.length;
                    matchIndex = lowerContent.indexOf(lowerQuery, cursor);
                }

                html += escapeModalSearchHtml(detailRawContent.slice(cursor));
                detailContent.innerHTML = html;
                modalSearchMatches = detailContent.querySelectorAll('.vault-highlight');

                if (modalSearchMatches.length) {
                    setActiveModalSearchMatch(0, true);
                } else {
                    updateModalSearchCount();
                }
            }

            function moveModalSearch(step) {
                if (!modalSearchMatches.length) return;

                setActiveModalSearchMatch(modalSearchIndex + step, true);
            }

            function resetModalSearchState() {
                modalSearchMatches = [];
                modalSearchIndex = -1;

                if (modalSearchInput) modalSearchInput.value = '';
                if (modalSearchClear) modalSearchClear.classList.add('d-none');
                if (modalSearchCount) modalSearchCount.textContent = '0/0';
                if (detailContent) detailContent.textContent = detailRawContent;
            }

            function openModalSearch() {
                if (!modalSearchBar || !modalSearchInput) return;

                clearTimeout(modalSearchHideTimer);
                modalSearchBar.classList.remove('d-none');
                void modalSearchBar.offsetWidth;
                modalSearchBar.classList.add('is-open');

                if (modalSearchToggle) {
                    modalSearchToggle.classList.add('is-active');
                    modalSearchToggle.setAttribute('aria-expanded', 'true');
                }

                clearTimeout(modalSearchFocusTimer);
                modalSearchFocusTimer = setTimeout(function () {
                    modalSearchInput.focus();
                }, 80);
            }

            function closeModalSearch(animate) {
                if (!modalSearchBar) return;

                clearTimeout(modalSearchHideTimer);
                clearTimeout(modalSearchFocusTimer);
                modalSearchBar.classList.remove('is-open');

                if (modalSearchToggle) {
                    modalSearchToggle.classList.remove('is-active');
                    modalSearchToggle.setAttribute('aria-expanded', 'false');
                }

                resetModalSearchState();

                if (animate) {
                    modalSearchHideTimer = setTimeout(function () {
                        modalSearchBar.classList.add('d-none');
                    }, 280);
                } else {
                    modalSearchBar.classList.add('d-none');
                }
            }

            if (detailModal && detailTitle && detailContent && detailBadge && detailBadgeText && detailBadgeIcon) {
                detailModal.addEventListener('show.bs.modal', function (event) {
                    var trigger = event.relatedTarget;
                    if (!trigger) return;

                    var title = trigger.getAttribute('data-title') || '';
                    var category = trigger.getAttribute('data-category') || 'Catatan';
                    var content = trigger.getAttribute('data-content') || '';
                    var categoryColor = trigger.getAttribute('data-color') || 'blue';
                    var isCustomCategoryColor = detailCustomColorPattern.test(categoryColor);

                    if (!isCustomCategoryColor && detailCategoryColors.indexOf(categoryColor) === -1) {
                        categoryColor = 'blue';
                    }

                    detailRawContent = content;
                    detailTitle.textContent = title;
                    detailContent.textContent = content;
                    detailContent.classList.toggle('mono', category === 'Kode' || category === 'Prompt');
                    detailContent.parentElement.scrollTop = 0;
                    closeModalSearch(false);

                    detailBadge.className = 'cat-badge detail-badge ' + (isCustomCategoryColor ? 'cat-custom' : 'cat-' + categoryColor);
                    if (isCustomCategoryColor) {
                        detailBadge.style.setProperty('--custom-cat-color', categoryColor);
                    } else {
                        detailBadge.style.removeProperty('--custom-cat-color');
                    }
                    detailBadgeText.textContent = category;
                    detailBadgeIcon.className = 'bi ' + (detailCategoryIcons[category] || 'bi-tag');

                    if (detailCopyButton) {
                        clearTimeout(detailCopyButton.copyTimer);
                        detailCopyButton.classList.remove('copied');
                        detailCopyButton.innerHTML = detailCopyMarkup;
                    }
                });
            }

            if (modalSearchToggle && modalSearchBar) {
                modalSearchToggle.addEventListener('click', function () {
                    if (modalSearchBar.classList.contains('is-open')) {
                        closeModalSearch(true);
                    } else {
                        openModalSearch();
                    }
                });
            }

            if (modalSearchInput) {
                modalSearchInput.addEventListener('input', function () {
                    var query = modalSearchInput.value;

                    if (modalSearchClear) {
                        modalSearchClear.classList.toggle('d-none', query.length === 0);
                    }

                    renderModalSearch(query);
                });

                modalSearchInput.addEventListener('keydown', function (event) {
                    if (event.key !== 'Enter' || event.isComposing) return;

                    event.preventDefault();
                    moveModalSearch(event.shiftKey ? -1 : 1);
                });
            }

            if (modalSearchClear && modalSearchInput) {
                modalSearchClear.addEventListener('click', function () {
                    modalSearchInput.value = '';
                    modalSearchClear.classList.add('d-none');
                    renderModalSearch('');
                    modalSearchInput.focus();
                });
            }

            if (modalSearchPrev) {
                modalSearchPrev.addEventListener('click', function () {
                    moveModalSearch(-1);
                });
            }

            if (modalSearchNext) {
                modalSearchNext.addEventListener('click', function () {
                    moveModalSearch(1);
                });
            }

            if (detailCopyButton && detailContent) {
                detailCopyButton.addEventListener('click', async function () {
                    try {
                        await writeClipboard(detailRawContent);
                        try { navigator.vibrate?.(30); } catch (e) {}

                        detailCopyButton.classList.add('copied');
                        detailCopyButton.innerHTML = '<i class="bi bi-check-lg" aria-hidden="true"></i><span>Tersalin!</span>';
                        showToast('Tersalin ke clipboard');

                        clearTimeout(detailCopyButton.copyTimer);
                        detailCopyButton.copyTimer = setTimeout(function () {
                            detailCopyButton.classList.remove('copied');
                            detailCopyButton.innerHTML = detailCopyMarkup;
                        }, 1500);
                    } catch (error) {
                        showToast('Gagal menyalin');
                    }
                });
            }

            document.querySelectorAll('[data-dismiss-notice]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var notice = button.closest('.app-notice');
                    if (notice) notice.remove();
                });
            });

            document.querySelectorAll('.app-notice[data-auto-dismiss]').forEach(function (notice) {
                setTimeout(function () {
                    if (notice.isConnected) notice.remove();
                }, 4000);
            });

            var categoryNameInput = document.getElementById('categoryName');
            var categoryColorRadios = document.querySelectorAll('input[name="color"]');
            var customColorRadio = document.getElementById('category-color-custom');
            var customColorToggle = document.getElementById('customColorToggle');
            var customColorPanel = document.getElementById('customColorPanel');
            var customColorNative = document.getElementById('customColorNative');
            var customColorHex = document.getElementById('customColorHex');
            var customColorFeedback = document.getElementById('customColorFeedback');
            var customColorPreview = document.getElementById('customColorPreview');
            var customColorPreviewText = document.getElementById('customColorPreviewText');
            var customColorForm = customColorPanel ? customColorPanel.closest('form') : null;
            var customColorPattern = /^#?([0-9a-f]{6})$/i;

            function normalizeCustomColor(value) {
                var match = customColorPattern.exec(String(value || '').trim());

                return match ? '#' + match[1].toUpperCase() : null;
            }

            function setCustomColorPanel(open) {
                if (!customColorPanel) return;

                customColorPanel.classList.toggle('is-open', open);
                customColorPanel.setAttribute('aria-hidden', open ? 'false' : 'true');

                if (customColorToggle) {
                    customColorToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                }
            }

            function setCustomColorError(visible) {
                if (!customColorHex) return;

                customColorHex.classList.toggle('is-invalid', visible);
                customColorHex.setAttribute('aria-invalid', visible ? 'true' : 'false');

                if (customColorFeedback) {
                    customColorFeedback.classList.toggle('is-visible', visible);
                }
            }

            function applyCustomColor(hex, syncText) {
                if (!hex) return;

                if (customColorRadio) {
                    customColorRadio.value = hex;
                }

                if (customColorNative) {
                    customColorNative.value = hex;
                }

                if (customColorHex && syncText) {
                    customColorHex.value = hex;
                }

                if (customColorToggle) {
                    customColorToggle.style.setProperty('--custom-cat-color', hex);
                }

                if (customColorPreview) {
                    var red = parseInt(hex.slice(1, 3), 16);
                    var green = parseInt(hex.slice(3, 5), 16);
                    var blue = parseInt(hex.slice(5, 7), 16);

                    customColorPreview.style.setProperty('--custom-preview-color', hex);
                    customColorPreview.style.setProperty('--custom-preview-bg', 'rgba(' + red + ', ' + green + ', ' + blue + ', 0.14)');
                }

                setCustomColorError(false);
            }

            function updateCustomColorPreviewText() {
                if (!customColorPreviewText) return;

                var name = categoryNameInput ? categoryNameInput.value.trim() : '';
                customColorPreviewText.textContent = name || 'Kategori Baru';
            }

            function openCustomColorPicker() {
                if (!customColorRadio || !customColorPanel) return;

                var hex = normalizeCustomColor(customColorHex ? customColorHex.value : '')
                    || normalizeCustomColor(customColorRadio.value)
                    || normalizeCustomColor(customColorNative ? customColorNative.value : '')
                    || '#2563EB';

                customColorRadio.checked = true;
                applyCustomColor(hex, true);
                updateCustomColorPreviewText();
                setCustomColorPanel(true);
            }

            if (customColorToggle) {
                customColorToggle.addEventListener('click', openCustomColorPicker);
            }

            if (customColorRadio) {
                customColorRadio.addEventListener('change', function () {
                    if (customColorRadio.checked) {
                        openCustomColorPicker();
                    } else {
                        setCustomColorPanel(false);
                    }
                });
            }

            categoryColorRadios.forEach(function (radio) {
                if (radio === customColorRadio) return;

                radio.addEventListener('change', function () {
                    if (radio.checked) {
                        setCustomColorPanel(false);
                        setCustomColorError(false);
                    }
                });
            });

            if (customColorNative) {
                var handleNativeCustomColor = function () {
                    var hex = normalizeCustomColor(customColorNative.value);
                    if (!hex) return;

                    if (customColorRadio) customColorRadio.checked = true;
                    applyCustomColor(hex, true);
                    setCustomColorPanel(true);
                };

                customColorNative.addEventListener('input', handleNativeCustomColor);
                customColorNative.addEventListener('change', handleNativeCustomColor);
            }

            if (customColorHex) {
                customColorHex.addEventListener('input', function () {
                    var value = customColorHex.value.trim();
                    var hex = normalizeCustomColor(value);

                    if (hex) {
                        if (customColorRadio) customColorRadio.checked = true;
                        applyCustomColor(hex, false);
                    } else {
                        setCustomColorError(value.length > 0);
                    }
                });

                customColorHex.addEventListener('blur', function () {
                    var value = customColorHex.value.trim();
                    var hex = normalizeCustomColor(value);

                    if (hex) {
                        applyCustomColor(hex, true);
                    } else if (value.length > 0) {
                        setCustomColorError(true);
                    }
                });
            }

            if (categoryNameInput) {
                categoryNameInput.addEventListener('input', updateCustomColorPreviewText);
            }

            if (customColorForm) {
                customColorForm.addEventListener('submit', function (event) {
                    if (!customColorRadio || !customColorRadio.checked) return;

                    var hex = normalizeCustomColor(customColorHex ? customColorHex.value : '');

                    if (!hex) {
                        event.preventDefault();
                        setCustomColorError(true);
                        setCustomColorPanel(true);
                        if (customColorHex) customColorHex.focus();
                        return;
                    }

                    applyCustomColor(hex, true);
                });
            }

            updateCustomColorPreviewText();
            if (customColorRadio && customColorRadio.checked) {
                openCustomColorPicker();
            } else {
                setCustomColorPanel(false);

                var initialCustomColor = normalizeCustomColor(customColorHex ? customColorHex.value : '');
                if (initialCustomColor) {
                    applyCustomColor(initialCustomColor, true);
                }
            }

            var fab = document.getElementById('vaultFab');
            var sheet = document.getElementById('vaultSheet');
            var categorySheet = document.getElementById('categorySheet');
            if (fab && sheet) {
                sheet.addEventListener('show.bs.offcanvas', function () {
                    fab.classList.add('is-open');
                });
                sheet.addEventListener('hide.bs.offcanvas', function () {
                    fab.classList.remove('is-open');
                });
            }

            @if ($errors->has('name') || $errors->has('color') || $errors->has('is_pinned') || $errors->has('category_delete'))
                if (categorySheet && window.bootstrap) {
                    bootstrap.Offcanvas.getOrCreateInstance(categorySheet).show();
                }
            @elseif ($errors->any())
                if (sheet && window.bootstrap) {
                    bootstrap.Offcanvas.getOrCreateInstance(sheet).show();
                }
            @endif
        })();
    </script>
</body>
</html>