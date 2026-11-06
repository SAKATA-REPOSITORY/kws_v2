import {
    getActiveLanguage,
    loadLanguageAsync,
    trans,
    wTrans,
} from 'laravel-vue-i18n';
import { computed, ref } from 'vue';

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

function getInitialLocale(): LocaleCode {
    if (typeof window !== 'undefined') {
        const saved = localStorage.getItem('kws-locale') as LocaleCode | null;
        if (saved && (saved === 'id' || saved === 'en' || saved === 'su')) {
            return saved;
        }
    }
    return 'id';
}

const currentLocale = ref<LocaleCode>(getInitialLocale());

// Inisialisasi bahasa awal secara asinkron dari file dinamis lang/*.json
if (typeof window !== 'undefined') {
    const initLocale = getInitialLocale();
    loadLanguageAsync(initLocale);
    document.documentElement.lang = initLocale;
}

/**
 * Terapkan terjemahan dinamis ke seluruh DOM halaman (Headless Engine)
 */
export function applyDynamicTranslation(code: LocaleCode) {
    if (typeof window === 'undefined') {
        return;
    }

    const hostname = window.location.hostname;

    if (code === 'id') {
        // Hapus cookie Google Translate untuk kembali ke teks asli Indonesia
        document.cookie =
            'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
        document.cookie = `googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; domain=${hostname}; path=/;`;
        document.cookie = `googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; domain=.${hostname}; path=/;`;
        window.location.reload();
        return;
    } else {
        // Terapkan terjemahan dinamis seluruh halaman
        document.cookie = `googtrans=/id/${code}; path=/;`;
        document.cookie = `googtrans=/id/${code}; domain=${hostname}; path=/;`;
        document.cookie = `googtrans=/id/${code}; domain=.${hostname}; path=/;`;
    }

    // Trigger elemen Google Translate jika sudah terpasang
    const combo = document.querySelector<HTMLSelectElement>('.goog-te-combo');
    if (combo) {
        combo.value = code;
        combo.dispatchEvent(new Event('change'));
    } else {
        // Jika belum terpasang atau saat pertama kali beralih, refresh halaman
        window.location.reload();
    }
}

export function useLocale() {
    async function setLocale(code: LocaleCode) {
        currentLocale.value = code;
        if (typeof window !== 'undefined') {
            localStorage.setItem('kws-locale', code);
            document.documentElement.lang = code;
        }
        await loadLanguageAsync(code);
        applyDynamicTranslation(code);
    }

    const currentLocaleData = computed(() => {
        return (
            supportedLocales.find((l) => l.code === currentLocale.value) ||
            supportedLocales[0]
        );
    });

    /**
     * Helper terjemahan reaktif menggunakan laravel-vue-i18n
     */
    function t(key: string, replacements?: Record<string, any>): string {
        return trans(key, replacements);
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
    };
}
