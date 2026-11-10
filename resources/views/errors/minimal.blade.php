<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('code') - @yield('title') | {{ config('app.name', 'Kumpulan Wargi Sukapura') }} (KWS)</title>

        <!-- Official KWS Favicons -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
        <meta name="theme-color" content="#1B4D20">

        <!-- Theme Detection -->
        <script>
            (function () {
                try {
                    const storedTheme = localStorage.getItem('kws-color-scheme');
                    const systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                    if (storedTheme === 'dark' || (!storedTheme && systemDark) || (storedTheme === 'auto' && systemDark)) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <style>
            *, ::after, ::before {
                box-sizing: border-box;
                border-width: 0;
                border-style: solid;
                border-color: #e5e7eb;
            }
            body {
                margin: 0;
                font-family: 'Figtree', sans-serif;
                background-color: #F8FAF7;
                color: #18181b;
                display: flex;
                min-height: 100vh;
                flex-direction: column;
                justify-content: space-between;
                transition: background-color 0.3s ease, color 0.3s ease;
            }
            html.dark body {
                background-color: #04060d;
                color: #f4f4f5;
            }
            .kws-container {
                max-width: 56rem;
                margin-left: auto;
                margin-right: auto;
                padding: 3rem 1.5rem;
                text-align: center;
                position: relative;
                z-index: 10;
            }
            .kws-pill {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.375rem 1rem;
                border-radius: 9999px;
                border: 1px solid rgba(27, 77, 32, 0.3);
                background-color: rgba(255, 255, 255, 0.85);
                font-size: 0.75rem;
                font-weight: 700;
                color: #27272a;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            }
            html.dark .kws-pill {
                border-color: rgba(245, 184, 0, 0.3);
                background-color: rgba(24, 24, 27, 0.85);
                color: #e4e4e7;
            }
            .kws-dot {
                width: 0.5rem;
                height: 0.5rem;
                border-radius: 9999px;
                background-color: #F5B800;
                box-shadow: 0 0 8px #F5B800;
            }
            .kws-code-watermark {
                font-size: clamp(6rem, 18vw, 15rem);
                font-weight: 900;
                line-height: 1;
                letter-spacing: -0.05em;
                color: rgba(0, 0, 0, 0.04);
                user-select: none;
                margin-top: 1rem;
            }
            html.dark .kws-code-watermark {
                color: rgba(255, 255, 255, 0.04);
            }
            .kws-emblem-box {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 7rem;
                height: 7rem;
                border-radius: 1.5rem;
                background: linear-gradient(to bottom, rgba(255, 255, 255, 0.98), rgba(244, 244, 245, 0.9));
                border: 1px solid rgba(255, 255, 255, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 20px 40px rgba(27, 77, 32, 0.15);
            }
            html.dark .kws-emblem-box {
                background: linear-gradient(to bottom, rgba(39, 39, 42, 0.98), rgba(24, 24, 27, 0.9));
                border-color: rgba(63, 63, 70, 0.8);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            }
            .kws-title {
                font-size: clamp(1.75rem, 4vw, 2.75rem);
                font-weight: 900;
                letter-spacing: -0.025em;
                margin-top: -1.5rem;
                margin-bottom: 0.75rem;
            }
            .kws-desc {
                max-width: 36rem;
                margin-left: auto;
                margin-right: auto;
                font-size: 0.95rem;
                line-height: 1.6;
                color: #52525b;
            }
            html.dark .kws-desc {
                color: #a1a1aa;
            }
            .kws-btn-group {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 0.75rem;
                margin-top: 2rem;
            }
            .kws-btn-primary {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                white-space: nowrap;
                background-color: #1B4D20;
                color: #ffffff;
                padding: 0.85rem 1.5rem;
                border-radius: 1rem;
                font-weight: 700;
                font-size: 0.875rem;
                text-decoration: none;
                box-shadow: 0 10px 20px rgba(27, 77, 32, 0.25);
                transition: all 0.2s ease;
            }
            .kws-btn-primary:hover {
                background-color: #133917;
                transform: translateY(-2px);
            }
            html.dark .kws-btn-primary {
                background-color: #F5B800;
                color: #09090b;
                box-shadow: 0 10px 20px rgba(245, 184, 0, 0.25);
            }
            html.dark .kws-btn-primary:hover {
                background-color: #e5ab00;
            }
            .kws-btn-ghost {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                white-space: nowrap;
                background-color: #ffffff;
                color: #27272a;
                border: 1px solid #d4d4d8;
                padding: 0.85rem 1.5rem;
                border-radius: 1rem;
                font-weight: 700;
                font-size: 0.875rem;
                text-decoration: none;
                cursor: pointer;
                transition: all 0.2s ease;
            }
            .kws-btn-ghost:hover {
                background-color: #f4f4f5;
                border-color: #1B4D20;
            }
            html.dark .kws-btn-ghost {
                background-color: #18181b;
                border-color: #3f3f46;
                color: #e4e4e7;
            }
            html.dark .kws-btn-ghost:hover {
                background-color: #27272a;
                border-color: #F5B800;
            }
            .kws-footer-bar {
                padding: 1.5rem;
                text-align: center;
                font-size: 0.75rem;
                color: #71717a;
                border-top: 1px solid rgba(0, 0, 0, 0.06);
            }
            html.dark .kws-footer-bar {
                border-color: rgba(255, 255, 255, 0.06);
                color: #71717a;
            }
        </style>
    </head>
    <body>
        <!-- Header Brand Minimal -->
        <header style="padding: 1.5rem; display: flex; justify-content: center; align-items: center;">
            <a href="/" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: inherit;">
                <img src="{{ asset('images/logo-kws.png?v=3') }}" alt="Logo KWS" style="height: 2.25rem; width: auto;" />
                <span style="font-weight: 900; font-size: 1.125rem; letter-spacing: -0.02em;">KWS</span>
            </a>
        </header>

        <!-- Main Error Content Container -->
        <main class="kws-container">
            <div class="kws-pill">
                <span class="kws-dot"></span>
                <span>KUMPULAN WARGI SUKAPURA (1920) • KODE STATUS @yield('code')</span>
            </div>

            <div style="position: relative; margin: 1rem 0;">
                <div class="kws-code-watermark">@yield('code')</div>
                <div class="kws-emblem-box">
                    @yield('icon')
                </div>
            </div>

            <div style="font-size: 0.75rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; color: #F5B800; margin-bottom: 0.5rem;">
                @yield('subtitle', 'Silsilah Digital Trah Sukapura')
            </div>

            <h1 class="kws-title">@yield('title')</h1>
            <p class="kws-desc">@yield('message')</p>

            <div class="kws-btn-group">
                <a href="/" class="kws-btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
                <button type="button" class="kws-btn-ghost" onclick="window.history.length > 1 ? window.history.back() : window.location.href='/'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7"/>
                        <path d="M19 12H5"/>
                    </svg>
                    <span>Halaman Sebelumnya</span>
                </button>
                <button type="button" class="kws-btn-ghost" onclick="window.location.reload()">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                        <path d="M21 3v5h-5"/>
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/>
                        <path d="M8 16H3v5"/>
                    </svg>
                    <span>Muat Ulang</span>
                </button>
            </div>
        </main>

        <!-- Subtle Bottom Text (Bukan Footer) -->
        <div style="padding: 1.5rem; text-align: center; font-size: 0.75rem; color: #71717a;">
            Kumpulan Wargi Sukapura (1920) &bull; Sistem Silsilah Trah Digital
        </div>
    </body>
</html>

