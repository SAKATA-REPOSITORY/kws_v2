<!DOCTYPE html>
@php
    $seo = \App\Support\SeoMeta::resolveForRequest(request());
@endphp
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ $seo['title'] }}</title>
        <meta name="description" content="{{ $seo['description'] }}">
        <meta name="robots" head-key="robots" content="{{ $seo['robots'] }}">
        <link rel="canonical" href="{{ $seo['canonicalUrl'] }}">

        <!-- Open Graph / Social Link Preview -->
        <meta property="og:locale" content="{{ $seo['locale'] }}">
        <meta property="og:type" content="{{ $seo['type'] }}">
        <meta property="og:site_name" content="{{ $seo['siteName'] }}">
        <meta property="og:title" content="{{ $seo['title'] }}">
        <meta property="og:description" content="{{ $seo['description'] }}">
        <meta property="og:url" content="{{ $seo['canonicalUrl'] }}">
        <meta property="og:image" content="{{ $seo['imageUrl'] }}">
        @if (str_starts_with($seo['imageUrl'], 'https://'))
        <meta property="og:image:secure_url" content="{{ $seo['imageUrl'] }}">
        @endif
        <meta property="og:image:type" content="{{ $seo['imageType'] }}">
        <meta property="og:image:width" content="{{ $seo['imageWidth'] }}">
        <meta property="og:image:height" content="{{ $seo['imageHeight'] }}">
        <meta property="og:image:alt" content="{{ $seo['imageAlt'] }}">

        <!-- Twitter Card Preview -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $seo['title'] }}">
        <meta name="twitter:description" content="{{ $seo['description'] }}">
        <meta name="twitter:image" content="{{ $seo['imageUrl'] }}">
        <meta name="twitter:image:alt" content="{{ $seo['imageAlt'] }}">

        <!-- Official KWS Favicons -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
        <link rel="icon" type="image/png" href="{{ asset('images/logo-kws.png') }}?v=2">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">
        <meta name="theme-color" content="#1B4D20">

        <!-- Theme & Locale Pre-initialization (Auto-detect System Theme & Browser Language for First-Time Visitors) -->
        <script>
            (function () {
                try {
                    // 1. Theme Detection: Periksa preferensi tersimpan atau preferensi sistem/OS perangkat
                    const storedTheme = localStorage.getItem('kws-color-scheme');
                    const systemDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                    if (storedTheme === 'dark' || (!storedTheme && systemDark) || (storedTheme === 'auto' && systemDark)) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }

                    // 2. Locale Detection: Periksa preferensi tersimpan atau otomatis deteksi dari browser pengguna
                    let activeLocale = localStorage.getItem('kws-locale');
                    if (!activeLocale) {
                        const navLangs = (navigator.languages && navigator.languages.length) ? navigator.languages : [navigator.language || 'id'];
                        for (let i = 0; i < navLangs.length; i++) {
                            const l = (navLangs[i] || '').toLowerCase().trim();
                            if (l.startsWith('su') || l === 'sun') {
                                activeLocale = 'su';
                                break;
                            }
                            if (l.startsWith('id') || l.startsWith('in')) {
                                activeLocale = 'id';
                                break;
                            }
                            if (l.startsWith('en')) {
                                activeLocale = 'en';
                                break;
                            }
                        }
                        if (!activeLocale) activeLocale = 'id';
                    }

                    document.documentElement.lang = activeLocale;

                    if (activeLocale === 'id') {
                        var h = window.location.hostname;
                        var parts = h.split('.');
                        var doms = ['', h, '.' + h];
                        if (parts.length > 2) doms.push('.' + parts.slice(-2).join('.'));
                        var paths = ['/', window.location.pathname];
                        for (var di = 0; di < doms.length; di++) {
                            for (var pi = 0; pi < paths.length; pi++) {
                                var dStr = doms[di] ? '; domain=' + doms[di] : '';
                                var pStr = '; path=' + paths[pi];
                                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; Max-Age=0' + dStr + pStr + '; SameSite=Lax';
                                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; Max-Age=0' + dStr + pStr;
                            }
                        }
                    } else {
                        var h = window.location.hostname;
                        document.cookie = 'googtrans=/id/' + activeLocale + '; path=/; SameSite=Lax';
                        document.cookie = 'googtrans=/id/' + activeLocale + '; domain=' + h + '; path=/; SameSite=Lax';
                        document.cookie = 'googtrans=/id/' + activeLocale + '; domain=.' + h + '; path=/; SameSite=Lax';
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.ts', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia

        <!-- Headless Google Translate Dynamic Engine Container -->
        <div id="google_translate_element" style="display:none"></div>
        <script type="text/javascript">
            function googleTranslateElementInit() {
                try {
                    if (window.google && window.google.translate) {
                        new window.google.translate.TranslateElement({
                            pageLanguage: 'id',
                            includedLanguages: 'id,en,su',
                            autoDisplay: false
                        }, 'google_translate_element');
                    }
                } catch (e) {
                    // Suppress translation init error if blocked by client extension
                }
            }
        </script>
        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
    </body>
</html>
