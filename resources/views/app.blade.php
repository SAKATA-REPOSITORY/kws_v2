<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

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
                        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; domain=' + window.location.hostname + '; path=/;';
                    } else {
                        document.cookie = 'googtrans=/id/' + activeLocale + '; path=/;';
                        document.cookie = 'googtrans=/id/' + activeLocale + '; domain=' + window.location.hostname + '; path=/;';
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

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
                if (window.google && window.google.translate) {
                    new window.google.translate.TranslateElement({
                        pageLanguage: 'id',
                        includedLanguages: 'id,en,su',
                        autoDisplay: false
                    }, 'google_translate_element');
                }
            }
        </script>
        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
    </body>
</html>
