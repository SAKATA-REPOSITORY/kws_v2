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
    flag: string;
}

export const supportedLocales: LocaleOption[] = [
    {
        code: 'id',
        name: 'Bahasa Indonesia',
        nativeName: 'Indonesia',
        flag: '🇮🇩',
    },
    {
        code: 'en',
        name: 'English',
        nativeName: 'English (US)',
        flag: '🇬🇧',
    },
    {
        code: 'su',
        name: 'Basa Sunda',
        nativeName: 'Sunda (Priangan)',
        flag: '🌿',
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

export function useLocale() {
    async function setLocale(code: LocaleCode) {
        currentLocale.value = code;
        if (typeof window !== 'undefined') {
            localStorage.setItem('kws-locale', code);
            document.documentElement.lang = code;
        }
        await loadLanguageAsync(code);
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
