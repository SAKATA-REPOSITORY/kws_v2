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

export const translations = {
    id: {
        nav_about: 'Tentang Kami',
        nav_contact: 'Kontak',
        nav_tree: 'Pohon Silsilah',
        nav_faq: 'FAQ',
        nav_search_placeholder: 'Cari anggota keluarga...',
        nav_search_results: 'Hasil Pencarian',
        nav_search_not_found: 'Nama "{query}" tidak ditemukan',
        nav_close: 'Tutup',
        lang_title: 'Pilih Bahasa',
        hero_title_1: 'Jelajahi Silsilah',
        hero_title_2: 'untuk Keluarga',
        hero_title_accent: 'KITA!',
        hero_desc:
            'Dokumentasi digital garis keturunan Kumpulan Wargi Sukapura. Menghubungkan setiap cabang, merawat kisah leluhur, dan mempererat silaturahmi antar generasi dalam arsip silsilah terpadu.',
        quick_access: 'Akses Cepat',
        btn_tree: 'Pohon Silsilah',
        btn_search: 'Cari Anggota',
        btn_ask_admin: 'Tanya Admin',
        btn_about: 'Tentang KWS',
        stat_gen_title: '4+ Generasi',
        stat_gen_sub: 'Terdata & Terverifikasi',
        stat_gen_desc:
            'Dari perintis awal Sukapura hingga generasi muda masa kini, terhubung dalam satu rantai silsilah yang utuh.',
        stat_status_trah: 'Status Trah:',
        stat_verified: 'A (Terverifikasi)',
        stats_members: 'Anggota Keluarga',
        stats_verified_records: 'Data Terverifikasi',
        stats_generations: 'Tingkat Generasi',
        stats_heritage_years: 'Tahun Warisan Sejarah',
    },
    en: {
        nav_about: 'About Us',
        nav_contact: 'Contact',
        nav_tree: 'Family Tree',
        nav_faq: 'FAQ',
        nav_search_placeholder: 'Search family members...',
        nav_search_results: 'Search Results',
        nav_search_not_found: 'Name "{query}" not found',
        nav_close: 'Close',
        lang_title: 'Select Language',
        hero_title_1: 'Explore Lineage',
        hero_title_2: 'for OUR',
        hero_title_accent: 'FAMILY!',
        hero_desc:
            'Digital genealogy archive of Kumpulan Wargi Sukapura. Connecting every branch, honoring ancestral roots, and uniting generations in a verified historical record.',
        quick_access: 'Quick Access',
        btn_tree: 'Family Tree',
        btn_search: 'Search Member',
        btn_ask_admin: 'Ask Admin',
        btn_about: 'About KWS',
        stat_gen_title: '4+ Generations',
        stat_gen_sub: 'Documented & Verified',
        stat_gen_desc:
            'From the earliest pioneers of Sukapura to today’s generation, preserved in an unbroken family line.',
        stat_status_trah: 'Lineage Status:',
        stat_verified: 'A (Verified)',
        stats_members: 'Family Members',
        stats_verified_records: 'Verified Records',
        stats_generations: 'Generations',
        stats_heritage_years: 'Years of Heritage',
    },
    su: {
        nav_about: 'Ngeunaan Urang',
        nav_contact: 'Kontak',
        nav_tree: 'Titimangsa Silsilah',
        nav_faq: 'Patarosan',
        nav_search_placeholder: 'Milari wargi kulawarga...',
        nav_search_results: 'Hasil Pamarian',
        nav_search_not_found: 'Nami "{query}" henteu kapendak',
        nav_close: 'Tutup',
        lang_title: 'Pilih Basa',
        hero_title_1: 'Tataan Silsilah',
        hero_title_2: 'kanggo Kulawarga',
        hero_title_accent: 'URANG!',
        hero_desc:
            'Dokuméntasi digital runtuyan turunan Kumpulan Wargi Sukapura. Nyambungkeun unggal dahan, ngarumat carita karuhun, sarta ngaraketkeun silaturahmi antawis rundayan dina arsip silsilah.',
        quick_access: 'Léngkah Gancang',
        btn_tree: 'Titimangsa Silsilah',
        btn_search: 'Paluruh Wargi',
        btn_ask_admin: 'Taros Admin',
        btn_about: 'Ngeunaan KWS',
        stat_gen_title: '4+ Turunan',
        stat_gen_sub: 'Kacatet & Dipaluruh',
        stat_gen_desc:
            'Ti mimiti karuhun perintis Sukapura dugi ka wargi anom danget ieu, nganteng dina hiji runtuyan silsilah anu sauyunan.',
        stat_status_trah: 'Status Trah:',
        stat_verified: 'A (Sah / Dipaluruh)',
        stats_members: 'Wargi Kulawarga',
        stats_verified_records: 'Data Dipaluruh',
        stats_generations: 'Tingkat Turunan',
        stats_heritage_years: 'Taun Sajarah Karuhun',
    },
} as const;

export type TranslationKey = keyof (typeof translations)['id'];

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

export function useLocale() {
    function setLocale(code: LocaleCode) {
        currentLocale.value = code;
        if (typeof window !== 'undefined') {
            localStorage.setItem('kws-locale', code);
            document.documentElement.lang = code;
        }
    }

    const currentLocaleData = computed(() => {
        return (
            supportedLocales.find((l) => l.code === currentLocale.value) ||
            supportedLocales[0]
        );
    });

    function t(key: TranslationKey, params?: Record<string, string>): string {
        const dict = translations[currentLocale.value] || translations.id;
        let text: string = dict[key] || translations.id[key] || key;
        if (params) {
            for (const [k, v] of Object.entries(params)) {
                text = text.replace(new RegExp(`\\{${k}\\}`, 'g'), v);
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
    };
}

