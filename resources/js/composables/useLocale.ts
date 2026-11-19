import {
    getActiveLanguage,
    loadLanguageAsync,
    trans,
    wTrans,
} from 'laravel-vue-i18n';
import { computed, ref } from 'vue';
import en from '../../../lang/en.json';
import id from '../../../lang/id.json';
import su from '../../../lang/su.json';

export type LocaleCode = 'id' | 'en' | 'su';

export interface LocaleOption {
    code: LocaleCode;
    name: string;
    nativeName: string;
}

export const supportedLocales: LocaleOption[] = [
    {
        code: 'id',
        name: 'Bahasa Indonesia',
        nativeName: 'Indonesia',
    },
    {
        code: 'en',
        name: 'English',
        nativeName: 'English (US)',
    },
    {
        code: 'su',
        name: 'Basa Sunda',
        nativeName: 'Sunda (Priangan)',
    },
];

const dictionaries: Record<LocaleCode, Record<string, string>> = {
    id: id as Record<string, string>,
    en: en as Record<string, string>,
    su: su as Record<string, string>,
};

export function detectBrowserLocale(): LocaleCode {
    if (typeof window === 'undefined' || typeof navigator === 'undefined') {
        return 'id';
    }

    const candidateLocales: string[] = [];
    if (Array.isArray(navigator.languages) && navigator.languages.length > 0) {
        candidateLocales.push(...navigator.languages);
    }
    if (navigator.language) {
        candidateLocales.push(navigator.language);
    }

    for (const raw of candidateLocales) {
        if (!raw) {
            continue;
        }
        const lang = raw.toLowerCase().trim();
        // Deteksi Basa Sunda
        if (lang.startsWith('su') || lang === 'sun') {
            return 'su';
        }
        // Deteksi Bahasa Indonesia (termasuk kode legacy 'in')
        if (lang.startsWith('id') || lang.startsWith('in')) {
            return 'id';
        }
        // Deteksi English
        if (lang.startsWith('en')) {
            return 'en';
        }
    }

    return 'id';
}

function getInitialLocale(): LocaleCode {
    if (typeof window !== 'undefined') {
        const saved = localStorage.getItem('kws-locale') as LocaleCode | null;
        if (saved && (saved === 'id' || saved === 'en' || saved === 'su')) {
            return saved;
        }
        // Pengunjung pertama kali: otomatis mendeteksi bahasa browser/perangkat lokal
        return detectBrowserLocale();
    }
    return 'id';
}

const currentLocale = ref<LocaleCode>(getInitialLocale());

/**
 * Hapus seluruh variasi cookie 'googtrans' hingga bersih total
 */
export function clearGoogleTranslateCookies() {
    if (typeof window === 'undefined') {
        return;
    }
    const hostname = window.location.hostname;
    const parts = hostname.split('.');
    const domains = ['', hostname, '.' + hostname];
    if (parts.length > 2) {
        domains.push('.' + parts.slice(-2).join('.'));
    }
    const paths = ['/', window.location.pathname];

    for (const d of domains) {
        for (const p of paths) {
            const domainStr = d ? '; domain=' + d : '';
            const pathStr = '; path=' + p;
            document.cookie =
                'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; Max-Age=0' +
                domainStr +
                pathStr +
                '; SameSite=Lax';
            document.cookie =
                'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; Max-Age=0' +
                domainStr +
                pathStr;
        }
    }
}

/**
 * Pasang cookie terjemahan Google Translate
 */
export function setGoogleTranslateCookie(code: LocaleCode) {
    if (typeof window === 'undefined') {
        return;
    }
    const hostname = window.location.hostname;
    document.cookie = `googtrans=/id/${code}; path=/; SameSite=Lax`;
    document.cookie = `googtrans=/id/${code}; domain=${hostname}; path=/; SameSite=Lax`;
    document.cookie = `googtrans=/id/${code}; domain=.${hostname}; path=/; SameSite=Lax`;
}

// Inisialisasi bahasa awal
if (typeof window !== 'undefined') {
    const initLocale = getInitialLocale();
    loadLanguageAsync(initLocale);
    document.documentElement.lang = initLocale;
    if (initLocale === 'id') {
        clearGoogleTranslateCookies();
    } else {
        setGoogleTranslateCookie(initLocale);
        // Tunggu combo Google Translate muncul tanpa pernah me-reload halaman
        const trySelectCombo = (attempts = 0) => {
            const combo =
                document.querySelector<HTMLSelectElement>('.goog-te-combo');
            if (combo) {
                combo.value = initLocale;
                combo.dispatchEvent(new Event('change', { bubbles: true }));
            } else if (attempts < 15) {
                setTimeout(() => trySelectCombo(attempts + 1), 250);
            }
        };
        trySelectCombo();
    }
}

/**
 * Terapkan terjemahan dinamis ke seluruh DOM halaman (Headless Engine)
 */
export function applyDynamicTranslation(
    code: LocaleCode,
    prevLocale?: LocaleCode,
) {
    if (typeof window === 'undefined') {
        return;
    }

    if (code === 'id') {
        clearGoogleTranslateCookies();
        // Lewati preloader sementara khusus saat reload bahasa agar instan tanpa jeda
        sessionStorage.setItem('kws_skip_preloader', '1');

        // HANYA reload jika pengguna secara manual beralih dari bahasa non-id ke id
        if (prevLocale && prevLocale !== 'id') {
            window.location.reload();
            return;
        }
    } else {
        setGoogleTranslateCookie(code);

        const tryTriggerTranslate = (attempts = 0) => {
            const combo =
                document.querySelector<HTMLSelectElement>('.goog-te-combo');
            if (combo) {
                combo.value = code;
                combo.dispatchEvent(new Event('change', { bubbles: true }));
            } else if (attempts < 15) {
                setTimeout(() => tryTriggerTranslate(attempts + 1), 250);
            }
        };

        tryTriggerTranslate();
    }
}

export function useLocale() {
    async function setLocale(code: LocaleCode) {
        const prev = currentLocale.value;
        currentLocale.value = code;
        if (typeof window !== 'undefined') {
            localStorage.setItem('kws-locale', code);
            document.documentElement.lang = code;
        }
        await loadLanguageAsync(code);
        applyDynamicTranslation(code, prev);
    }

    const currentLocaleData = computed(() => {
        return (
            supportedLocales.find((l) => l.code === currentLocale.value) ||
            supportedLocales[0]
        );
    });

    /**
     * Helper terjemahan reaktif dan instan:
     * Mengakses currentLocale.value secara langsung agar Vue melacak ketergantungan reaktif.
     * Mengambil nilai teks langsung dari kamus in-memory tanpa jeda asinkron.
     */
    function t(key: string, replacements?: Record<string, any>): string {
        const lang = currentLocale.value;
        const dict = dictionaries[lang] || dictionaries['id'];
        let text = dict[key];

        if (!text) {
            text = trans(key, replacements);
            if (!text || text === key) {
                text = dictionaries['id'][key] || key;
            }
        }

        if (replacements && typeof text === 'string') {
            for (const [k, v] of Object.entries(replacements)) {
                text = text
                    .replace(new RegExp(`{${k}}`, 'g'), String(v))
                    .replace(new RegExp(`:${k}`, 'g'), String(v));
            }
        }

        return text;
    }

    return {
        currentLocale,
        currentLocaleData,
        locales: supportedLocales,
        setLocale,
        t,
        trans,
        wTrans,
        getActiveLanguage,
        loadLanguageAsync,
        dictionaries,
    };
}
