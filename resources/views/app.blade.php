<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Theme Initialization (Device Default & Persisted Preference) -->
        <script>
            (function () {
                try {
                    const storedTheme = localStorage.getItem('kws-color-scheme');
                    const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    if (storedTheme === 'dark' || (!storedTheme && systemDark) || (storedTheme === 'auto' && systemDark)) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }

                    // Pre-sync locale cookie for dynamic whole-page translation
                    const savedLocale = localStorage.getItem('kws-locale');
                    if (!savedLocale || savedLocale === 'id') {
                        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; domain=' + window.location.hostname + '; path=/;';
                    } else {
                        document.cookie = 'googtrans=/id/' + savedLocale + '; path=/;';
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
