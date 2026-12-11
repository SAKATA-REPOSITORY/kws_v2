<script setup lang="ts">
import AccessibilityWidget from '@/Components/AccessibilityWidget.vue';
import AppFooter from '@/Components/AppFooter.vue';
import AppNavbar from '@/Components/AppNavbar.vue';
import AppPreloader from '@/Components/AppPreloader.vue';
import FamilyTreeDrawio, {
    type FlowNode,
} from '@/Components/FamilyTreeDrawio.vue';
import HeroVideoBackground from '@/Components/HeroVideoBackground.vue';
import { useLocale } from '@/composables/useLocale';
import { usePreloader } from '@/composables/usePreloader';
import { demoTree, flattenMembers, type FamilyMember } from '@/data/familyData';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Archive,
    ArrowRight,
    ArrowUpRight,
    Award,
    BadgeCheck,
    BookOpen,
    Building2,
    Calendar,
    CheckCircle2,
    ChevronDown,
    Compass,
    Crown,
    ExternalLink,
    Eye,
    Feather,
    Flag,
    Flame,
    Gem,
    Globe,
    HeartHandshake,
    HelpCircle,
    History,
    Info,
    Landmark,
    Layers,
    Library,
    Lock,
    Mail,
    MapPin,
    MessageCircle,
    Network,
    Pause,
    Pencil,
    Play,
    Scale,
    Scroll,
    Search,
    Shield,
    ShieldCheck,
    Sparkles,
    Star,
    TreeDeciduous,
    UserCheck,
    Users,
    Video,
    Volume2,
    VolumeX,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        canLogin?: boolean;
        canRegister?: boolean;
        homeFaqs?: Array<{ id?: number; q: string; a: string }>;
        testimonials?: Array<any>;
    }>(),
    {
        canLogin: false,
        canRegister: false,
        homeFaqs: () => [],
        testimonials: () => [],
    },
);

const page = usePage();
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);

const isSuperAdmin = computed(() => {
    const user = (page.props.auth as any)?.user;
    return Boolean(user && user.role === 'superadmin');
});

const { t } = useLocale();

// ==========================================
// LIVE CUSTOMIZER / SITE BUILDER INTEGRATION
// ==========================================
const isCustomizerRequested = ref(false);
const isCustomizer = computed(() => {
    return Boolean(isSuperAdmin.value && isCustomizerRequested.value);
});

const canEditTreePhoto = computed(() => {
    return Boolean(isSuperAdmin.value && isCustomizer.value);
});

const customizerOverrides = ref<Record<string, any>>({});

function getSetting(key: string, fallback: any = ''): any {
    const override = customizerOverrides.value[key];
    if (
        override !== undefined &&
        override !== null &&
        override !== '' &&
        (typeof override !== 'string' || override.trim().length > 0)
    ) {
        return override;
    }
    const val = siteSettings.value[key];
    if (
        val !== undefined &&
        val !== null &&
        val !== '' &&
        (typeof val !== 'string' || val.trim().length > 0)
    ) {
        return val;
    }
    return fallback;
}

function notifyCustomizer(key: string) {
    if (isCustomizer.value && typeof window !== 'undefined' && window.parent) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_ELEMENT_CLICKED',
                key,
            },
            '*',
        );
    }
}

interface ParsedHeroTitle {
    line1: string;
    line2Prefix: string;
    accent: string;
    line2Suffix: string;
}

const parsedHeroTitle = computed<ParsedHeroTitle>(() => {
    const rawTitleSetting = getSetting('hero_title');
    const rawAccentSetting = getSetting('hero_title_accent');

    let titleText = (
        rawTitleSetting || `${t('hero_title_1')}\n${t('hero_title_2')}`
    ).trim();
    let accentText = (rawAccentSetting || t('hero_title_accent') || '').trim();

    // Auto-detect accent keyword if not explicitly provided
    if (!accentText) {
        if (titleText.includes('Sukapura')) {
            accentText = 'Sukapura';
        } else if (titleText.includes('KITA!')) {
            accentText = 'KITA!';
        }
    }

    // If title has a line break
    if (titleText.includes('\n')) {
        const lines = titleText
            .split('\n')
            .map((l: string) => l.trim())
            .filter(Boolean);
        const line1 = lines[0] || '';
        const line2 = lines.slice(1).join(' ');

        if (
            accentText &&
            line2.toLowerCase().includes(accentText.toLowerCase())
        ) {
            const regex = new RegExp(
                `(${accentText.replace(/[-/\\^$*+?.()|[\]{}]/g, '\\$&')})`,
                'i',
            );
            const parts = line2.split(regex);
            return {
                line1,
                line2Prefix: parts[0]?.trim() || '',
                accent: parts[1] || accentText,
                line2Suffix: parts.slice(2).join('').trim() || '',
            };
        }

        return {
            line1,
            line2Prefix: line2,
            accent: accentText,
            line2Suffix: '',
        };
    }

    // Title without line break: detect if accent is at the end or inside titleText
    if (
        accentText &&
        titleText.toLowerCase().includes(accentText.toLowerCase())
    ) {
        const regex = new RegExp(
            `\\s*(${accentText.replace(/[-/\\^$*+?.()|[\]{}]/g, '\\$&')})`,
            'i',
        );
        const match = titleText.match(regex);
        if (match && match.index !== undefined) {
            const before = titleText.substring(0, match.index).trim();
            const foundAccent = match[1];
            return {
                line1: before,
                line2Prefix: '',
                accent: foundAccent,
                line2Suffix: '',
            };
        }
    }

    return {
        line1: titleText,
        line2Prefix: '',
        accent: accentText,
        line2Suffix: '',
    };
});

// ==========================================
// 4 BAGAN STATISTIK QUICK EDIT IN BUILDER
// ==========================================
const showStatsQuickEdit = ref(false);
const activeStatsBagan = ref<1 | 2 | 3 | 4>(1);
const statsQuickForm = ref({
    stat_verified_wargi: '',
    stat_members_label: '',
    stat_records_percent: '',
    stat_records_label: '',
    stat_generations_count: '',
    stat_generations_label: '',
    stat_branches_count: '',
    stat_branches_label: '',
});

function openStatsQuickEdit(target?: 1 | 2 | 3 | 4 | string) {
    if (!isCustomizer.value) return;
    let b: 1 | 2 | 3 | 4 = 1;
    if (typeof target === 'number') {
        b = target;
    } else if (
        target === 'stat_records_percent' ||
        target === 'stat_records_label'
    ) {
        b = 2;
    } else if (
        target === 'stat_generations_count' ||
        target === 'stat_generations_label'
    ) {
        b = 3;
    } else if (
        target === 'stat_branches_count' ||
        target === 'stat_branches_label'
    ) {
        b = 4;
    } else {
        b = 1;
    }
    activeStatsBagan.value = b;

    statsQuickForm.value = {
        stat_verified_wargi: getSetting('stat_verified_wargi', '1.240+'),
        stat_members_label: getSetting(
            'stat_members_label',
            t('stats_members') || 'Anggota Keluarga',
        ),
        stat_records_percent: getSetting('stat_records_percent', '100%'),
        stat_records_label: getSetting(
            'stat_records_label',
            t('stats_verified_records') || 'Data Terverifikasi',
        ),
        stat_generations_count: getSetting('stat_generations_count', '14'),
        stat_generations_label: getSetting(
            'stat_generations_label',
            t('stats_generations') || 'Tingkatan Generasi',
        ),
        stat_branches_count: getSetting('stat_branches_count', '1920'),
        stat_branches_label: getSetting(
            'stat_branches_label',
            t('stats_heritage_years') || 'Tahun Pendirian Bersejarah',
        ),
    };
    showStatsQuickEdit.value = true;

    const targetKey =
        b === 1
            ? 'stat_verified_wargi'
            : b === 2
              ? 'stat_records_percent'
              : b === 3
                ? 'stat_generations_count'
                : 'stat_branches_count';
    notifyCustomizer(targetKey);
}

function switchStatsBagan(b: 1 | 2 | 3 | 4) {
    activeStatsBagan.value = b;
    const targetKey =
        b === 1
            ? 'stat_verified_wargi'
            : b === 2
              ? 'stat_records_percent'
              : b === 3
                ? 'stat_generations_count'
                : 'stat_branches_count';
    notifyCustomizer(targetKey);
}

function updateStatsQuickForm() {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        ...statsQuickForm.value,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { ...statsQuickForm.value },
            },
            '*',
        );
    }
}

// ==========================================
// PANDUAN MEMBACA DIAGRAM QUICK EDIT IN BUILDER
// ==========================================
const showTreeGuideQuickEdit = ref(false);
const activeTreeGuideTab = ref<'title' | 'step1' | 'step2' | 'step3' | 'step4'>(
    'title',
);
const treeGuideQuickForm = ref({
    tree_guide_title: '',
    tree_step1_label: '',
    tree_step1_desc: '',
    tree_step2_label: '',
    tree_step2_desc: '',
    tree_step3_label: '',
    tree_step3_desc: '',
    tree_step4_label: '',
    tree_step4_desc: '',
});

function openTreeGuideQuickEdit(
    target?: 'title' | 'step1' | 'step2' | 'step3' | 'step4' | string,
) {
    if (!isCustomizer.value) return;
    let tab: 'title' | 'step1' | 'step2' | 'step3' | 'step4' = 'title';
    if (
        target === 'step1' ||
        target === 'tree_step1_label' ||
        target === 'tree_step1_desc'
    ) {
        tab = 'step1';
    } else if (
        target === 'step2' ||
        target === 'tree_step2_label' ||
        target === 'tree_step2_desc'
    ) {
        tab = 'step2';
    } else if (
        target === 'step3' ||
        target === 'tree_step3_label' ||
        target === 'tree_step3_desc'
    ) {
        tab = 'step3';
    } else if (
        target === 'step4' ||
        target === 'tree_step4_label' ||
        target === 'tree_step4_desc'
    ) {
        tab = 'step4';
    } else {
        tab = 'title';
    }
    activeTreeGuideTab.value = tab;

    treeGuideQuickForm.value = {
        tree_guide_title: getSetting(
            'tree_guide_title',
            'Panduan Membaca Pohon Silsilah',
        ),
        tree_step1_label: getSetting('tree_step1_label', 'Arah Vertikal :'),
        tree_step1_desc: getSetting(
            'tree_step1_desc',
            'Generasi awal ditempatkan paling atas, garis anak atau keturunan digambarkan dengan panah dibawahnya.',
        ),
        tree_step2_label: getSetting('tree_step2_label', 'Kotak Simbol :'),
        tree_step2_desc: getSetting(
            'tree_step2_desc',
            'Simbol Orang tua digambarkan dengan Kotak Biru simbol ayah kandung dan Kotak Merah Simbol Ibu kandung.',
        ),
        tree_step3_label: getSetting('tree_step3_label', 'Garis Keturunan :'),
        tree_step3_desc: getSetting(
            'tree_step3_desc',
            'Garis Keturunan langsung dari orang tua kandung digambarkan dengan garis tebal berwarna biru gelap.',
        ),
        tree_step4_label: getSetting('tree_step4_label', 'Klik Kartu :'),
        tree_step4_desc: getSetting(
            'tree_step4_desc',
            'Klik Kotak pada nama keturunan Inti, kemudian masukan id keanggotaan KWS untuk memperoleh riwayat silsilah.',
        ),
    };
    showTreeGuideQuickEdit.value = true;

    const targetKey =
        tab === 'title'
            ? 'tree_guide_title'
            : tab === 'step1'
              ? 'tree_step1_label'
              : tab === 'step2'
                ? 'tree_step2_label'
                : tab === 'step3'
                  ? 'tree_step3_label'
                  : 'tree_step4_label';
    notifyCustomizer(targetKey);
}

function switchTreeGuideTab(
    tab: 'title' | 'step1' | 'step2' | 'step3' | 'step4',
) {
    activeTreeGuideTab.value = tab;
    const targetKey =
        tab === 'title'
            ? 'tree_guide_title'
            : tab === 'step1'
              ? 'tree_step1_label'
              : tab === 'step2'
                ? 'tree_step2_label'
                : tab === 'step3'
                  ? 'tree_step3_label'
                  : 'tree_step4_label';
    notifyCustomizer(targetKey);
}

function updateTreeGuideQuickForm() {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        ...treeGuideQuickForm.value,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { ...treeGuideQuickForm.value },
            },
            '*',
        );
    }
}

// ==========================================
// FAQ & LAYANAN ANGGOTA QUICK EDIT IN BUILDER
// ==========================================
const showFaqQuickEdit = ref(false);
const faqQuickTab = ref<
    'header' | 'faq1' | 'faq2' | 'faq3' | 'faq4' | 'faq5' | 'cta'
>('header');
const faqQuickForm = ref({
    faq_badge: '',
    faq_title: '',
    faq_description: '',
    faq_btn_text: '',
    faq_btn_url: '',
    faq_item_1_q: '',
    faq_item_1_a: '',
    faq_item_2_q: '',
    faq_item_2_a: '',
    faq_item_3_q: '',
    faq_item_3_a: '',
    faq_item_4_q: '',
    faq_item_4_a: '',
    faq_item_5_q: '',
    faq_item_5_a: '',
    faq_cta_badge: '',
    faq_cta_title: '',
    faq_cta_desc: '',
    faq_cta_btn1_text: '',
    faq_cta_btn1_url: '',
    faq_cta_btn1_message: '',
    faq_cta_btn2_text: '',
    faq_cta_btn2_url: '',
    faq_cta_btn2_subject: '',
    faq_cta_btn2_body: '',
    faq_cta_note: '',
});

function openFaqQuickEditItem(index: number) {
    const tab = `faq${index + 1}` as 'faq1' | 'faq2' | 'faq3' | 'faq4' | 'faq5';
    openFaqQuickEdit(tab);
}

function switchFaqTab(
    tab: 'header' | 'faq1' | 'faq2' | 'faq3' | 'faq4' | 'faq5' | 'cta',
) {
    faqQuickTab.value = tab;
    let focusKey = 'faq_title';
    if (tab === 'cta') focusKey = 'faq_cta_title';
    else if (tab === 'faq1') focusKey = 'faq_item_1_q';
    else if (tab === 'faq2') focusKey = 'faq_item_2_q';
    else if (tab === 'faq3') focusKey = 'faq_item_3_q';
    else if (tab === 'faq4') focusKey = 'faq_item_4_q';
    else if (tab === 'faq5') focusKey = 'faq_item_5_q';
    notifyCustomizer(focusKey);
}

function openFaqQuickEdit(targetKey?: string) {
    if (!isCustomizer.value) return;

    if (
        targetKey &&
        (targetKey === 'cta' ||
            targetKey.startsWith('faq_cta') ||
            targetKey === 'hubungi-kami')
    ) {
        faqQuickTab.value = 'cta';
    } else if (
        targetKey === 'faq1' ||
        targetKey === 'faq_item_1' ||
        targetKey === 'faq_item_1_q' ||
        targetKey === 'faq_item_1_a'
    ) {
        faqQuickTab.value = 'faq1';
    } else if (
        targetKey === 'faq2' ||
        targetKey === 'faq_item_2' ||
        targetKey === 'faq_item_2_q' ||
        targetKey === 'faq_item_2_a'
    ) {
        faqQuickTab.value = 'faq2';
    } else if (
        targetKey === 'faq3' ||
        targetKey === 'faq_item_3' ||
        targetKey === 'faq_item_3_q' ||
        targetKey === 'faq_item_3_a'
    ) {
        faqQuickTab.value = 'faq3';
    } else if (
        targetKey === 'faq4' ||
        targetKey === 'faq_item_4' ||
        targetKey === 'faq_item_4_q' ||
        targetKey === 'faq_item_4_a'
    ) {
        faqQuickTab.value = 'faq4';
    } else if (
        targetKey === 'faq5' ||
        targetKey === 'faq_item_5' ||
        targetKey === 'faq_item_5_q' ||
        targetKey === 'faq_item_5_a'
    ) {
        faqQuickTab.value = 'faq5';
    } else {
        faqQuickTab.value = 'header';
    }

    const currentFaqs = faqs.value;

    faqQuickForm.value = {
        faq_badge: getSetting('faq_badge', 'Tanya Jawab'),
        faq_title: getSetting('faq_title', 'Pertanyaan yang Sering Diajukan'),
        faq_description: getSetting(
            'faq_description',
            'Temukan jawaban seputar pendaftaran keanggotaan keluarga, penelusuran garis keturunan dan silsilah keluarga besar sukapura.',
        ),
        faq_btn_text: getSetting(
            'faq_btn_text',
            'Lihat Semua Tanya Jawab (FAQ) Lengkap',
        ),
        faq_btn_url: getSetting('faq_btn_url', '/faq'),

        faq_item_1_q: getSetting(
            'faq_item_1_q',
            currentFaqs[0]?.q || defaultFaqs[0]?.q || '',
        ),
        faq_item_1_a: getSetting(
            'faq_item_1_a',
            currentFaqs[0]?.a || defaultFaqs[0]?.a || '',
        ),
        faq_item_2_q: getSetting(
            'faq_item_2_q',
            currentFaqs[1]?.q || defaultFaqs[1]?.q || '',
        ),
        faq_item_2_a: getSetting(
            'faq_item_2_a',
            currentFaqs[1]?.a || defaultFaqs[1]?.a || '',
        ),
        faq_item_3_q: getSetting(
            'faq_item_3_q',
            currentFaqs[2]?.q || defaultFaqs[2]?.q || '',
        ),
        faq_item_3_a: getSetting(
            'faq_item_3_a',
            currentFaqs[2]?.a || defaultFaqs[2]?.a || '',
        ),
        faq_item_4_q: getSetting(
            'faq_item_4_q',
            currentFaqs[3]?.q || defaultFaqs[3]?.q || '',
        ),
        faq_item_4_a: getSetting(
            'faq_item_4_a',
            currentFaqs[3]?.a || defaultFaqs[3]?.a || '',
        ),
        faq_item_5_q: getSetting(
            'faq_item_5_q',
            currentFaqs[4]?.q || defaultFaqs[4]?.q || '',
        ),
        faq_item_5_a: getSetting(
            'faq_item_5_a',
            currentFaqs[4]?.a || defaultFaqs[4]?.a || '',
        ),

        faq_cta_badge: getSetting('faq_cta_badge', 'Layanan Anggota'),
        faq_cta_title: getSetting(
            'faq_cta_title',
            'Tambahkan Anggota Keluarga Anda!',
        ),
        faq_cta_desc: getSetting(
            'faq_cta_desc',
            'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.',
        ),
        faq_cta_btn1_text: getSetting(
            'faq_cta_btn1_text',
            'Chat WhatsApp Admin',
        ),
        faq_cta_btn1_url: getSetting('faq_cta_btn1_url', ''),
        faq_cta_btn1_message: getSetting(
            'faq_cta_btn1_message',
            'Sampurasun / Halo Admin KWS, saya ingin mengajukan penambahan atau verifikasi anggota keluarga baru ke dalam silsilah resmi Kumpulan Wargi Sukapura.',
        ),
        faq_cta_btn2_text: getSetting(
            'faq_cta_btn2_text',
            'Kirim Arsip via Email',
        ),
        faq_cta_btn2_url: getSetting('faq_cta_btn2_url', ''),
        faq_cta_btn2_subject: getSetting(
            'faq_cta_btn2_subject',
            'Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS',
        ),
        faq_cta_btn2_body: getSetting(
            'faq_cta_btn2_body',
            'Halo Pengurus Kumpulan Wargi Sukapura (KWS),\n\nSaya ingin mengajukan arsip dan verifikasi penambahan data anggota keluarga ke dalam diagram silsilah digital.\n\nBerikut informasi ringkas keluarga kami:\n- Nama Lengkap Pemohon:\n- Nama Ayah / Kakek:\n- Jalur Trah / Daerah Asal:\n- No. Kontak / WhatsApp:\n\nMohon petunjuk untuk proses verifikasi dokumen dan piagam selanjutnya.\n\nHatur nuhun / Terima kasih.',
        ),
        faq_cta_note: getSetting(
            'faq_cta_note',
            'Verifikasi dilakukan bersama pengurus paguyuban KWS.',
        ),
    };
    showFaqQuickEdit.value = true;
    notifyCustomizer(targetKey || 'faq_title');
}

function updateFaqQuickForm() {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        ...faqQuickForm.value,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { ...faqQuickForm.value },
            },
            '*',
        );
    }
}

// ==========================================
// EDITORIAL INTRO HELPERS & ICON MAPPING
// ==========================================
const defaultIntroDesc =
    '<strong class="font-bold text-zinc-900 dark:text-white">Kumpulan Wargi Sukapura (K.W.S)</strong> adalah satu-satunya organisasi ikatan kekeluargaan bagi seluruh wargi rundayan (keluarga keturunan) Dalem Wirawangsa atau Bupati Sukapura Pertama atau Wiradadaha pertama. Kami tidak hanya mencatat nama tetapi merangkum dan menyatukan sejarah setiap garis keturunan dalam pohon silsilah keluarga besar sukapura.';

function formatIntroDescription(desc: string): string {
    if (!desc) return defaultIntroDesc;

    let formatted = desc;

    // Convert markdown **text** to styled strong tag
    formatted = formatted.replace(
        /\*\*(.*?)\*\*/g,
        '<strong class="font-bold text-zinc-900 dark:text-white">$1</strong>',
    );

    // Ensure any existing <strong> tags have proper contrast and font-bold styling
    formatted = formatted.replace(
        /<strong(?:\s+[^>]*)?>(.*?)<\/strong>/gi,
        '<strong class="font-bold text-zinc-900 dark:text-white">$1</strong>',
    );

    // Auto-bold fallback if "Kumpulan Wargi Sukapura" is present without strong tags
    if (
        (formatted.includes('Kumpulan Wargi Sukapura (K.W.S)') ||
            formatted.includes('Kumpulan Wargi Sukapura (KWS)')) &&
        !formatted.includes('<strong')
    ) {
        formatted = formatted.replace(
            /Kumpulan Wargi Sukapura \((?:K\.W\.S|KWS)\)/,
            '<strong class="font-bold text-zinc-900 dark:text-white">Kumpulan Wargi Sukapura (K.W.S)</strong>',
        );
    }

    return formatted;
}

function isCustomImage(val?: string): boolean {
    if (!val) return false;
    return (
        val.startsWith('/') ||
        val.startsWith('http://') ||
        val.startsWith('https://') ||
        val.startsWith('data:image/')
    );
}

function getIntroIcon(icon: string) {
    switch (icon) {
        case 'book':
            return BookOpen;
        case 'users':
            return Users;
        case 'user-check':
            return UserCheck;
        case 'heart':
            return HeartHandshake;
        case 'network':
            return Network;
        case 'crown':
            return Crown;
        case 'landmark':
            return Landmark;
        case 'history':
            return History;
        case 'scroll':
            return Scroll;
        case 'gem':
            return Gem;
        case 'award':
            return Award;
        case 'shield':
            return Shield;
        case 'shield-check':
            return ShieldCheck;
        case 'sparkles':
            return Sparkles;
        case 'star':
            return Star;
        case 'flame':
            return Flame;
        case 'compass':
            return Compass;
        case 'flag':
            return Flag;
        case 'scale':
            return Scale;
        case 'feather':
            return Feather;
        case 'map-pin':
            return MapPin;
        case 'building':
            return Building2;
        case 'library':
            return Library;
        case 'globe':
            return Globe;
        case 'calendar':
            return Calendar;
        case 'message-circle':
            return MessageCircle;
        case 'search':
            return Search;
        case 'lock':
            return Lock;
        case 'archive':
            return Archive;
        case 'badge-check':
            return BadgeCheck;
        case 'eye':
            return Eye;
        case 'tree':
        default:
            return TreeDeciduous;
    }
}

// ==========================================
// FAQ CTA DYNAMIC ACTION URLS WITH TEMPLATES
// ==========================================
const faqWhatsAppUrl = computed(() => {
    const rawNumber =
        getSetting('faq_cta_btn1_url') ||
        siteSettings.value.contact_phone ||
        '6281234567890';

    if (rawNumber.startsWith('http://') || rawNumber.startsWith('https://')) {
        return rawNumber;
    }

    const cleanNumber = rawNumber.replace(/[^0-9]/g, '');
    const message = getSetting(
        'faq_cta_btn1_message',
        'Sampurasun / Halo Admin KWS, saya ingin mengajukan penambahan atau verifikasi anggota keluarga baru ke dalam silsilah resmi Kumpulan Wargi Sukapura.',
    );

    if (message && message.trim()) {
        return `https://wa.me/${cleanNumber}?text=${encodeURIComponent(message.trim())}`;
    }

    return `https://wa.me/${cleanNumber}`;
});

const faqEmailUrl = computed(() => {
    const rawEmail =
        getSetting('faq_cta_btn2_url') ||
        siteSettings.value.contact_email ||
        'info@kwsilsilah.com';

    if (rawEmail.startsWith('mailto:')) {
        return rawEmail;
    }

    const cleanEmail = rawEmail.trim();
    const subject = getSetting(
        'faq_cta_btn2_subject',
        'Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS',
    );
    const body = getSetting(
        'faq_cta_btn2_body',
        'Halo Pengurus Kumpulan Wargi Sukapura (KWS),\n\nSaya ingin mengajukan arsip dan verifikasi penambahan data anggota keluarga ke dalam diagram silsilah digital.\n\nBerikut informasi ringkas keluarga kami:\n- Nama Lengkap Pemohon:\n- Nama Ayah / Kakek:\n- Jalur Trah / Daerah Asal:\n- No. Kontak / WhatsApp:\n\nMohon petunjuk untuk proses verifikasi dokumen dan piagam selanjutnya.\n\nHatur nuhun / Terima kasih.',
    );

    const params = new URLSearchParams();
    if (subject && subject.trim()) {
        params.set('subject', subject.trim());
    }
    if (body && body.trim()) {
        params.set('body', body.trim());
    }

    const queryString = params.toString();
    return queryString
        ? `mailto:${cleanEmail}?${queryString}`
        : `mailto:${cleanEmail}`;
});

// ==========================================
// BACKGROUND VIDEO CONTROLS
// ==========================================
const heroVideoBgRef = ref<InstanceType<typeof HeroVideoBackground> | null>(
    null,
);
const isVideoPlaying = ref(true);
const isVideoMuted = ref(false);

function toggleVideoPlayback() {
    if (heroVideoBgRef.value) {
        heroVideoBgRef.value.togglePlayback();
    }
}

function toggleVideoMute() {
    if (heroVideoBgRef.value) {
        heroVideoBgRef.value.toggleMute();
    }
}

// ==========================================
// GLOBAL NAVBAR & SEARCH REF
// ==========================================
const navbarRef = ref<InstanceType<typeof AppNavbar> | null>(null);

function focusNavbarSearch() {
    navbarRef.value?.focusSearch();
}

const openFaqIndex = ref<number | null>(null);
const selectedMember = ref<FamilyMember | null>(null);

// ==========================================
// TREE FAMILY PHOTO DRAG & DROP / LIVE BUILDER (WORDPRESS-STYLE)
// ==========================================
function getMemberPhotoKey(memberId: number | string): string | null {
    switch (Number(memberId)) {
        case 1:
            return 'tree_root_photo';
        case 2:
            return 'tree_gen2_c1_photo';
        case 3:
            return 'tree_gen2_c2_photo';
        case 4:
            return 'tree_gen2_c3_photo';
        case 5:
            return 'tree_gen3_c1_photo';
        case 6:
            return 'tree_gen3_c2_photo';
        case 7:
            return 'tree_gen3_c3_photo';
        case 8:
            return 'tree_gen3_c4_photo';
        default:
            return null;
    }
}

function getOptionalTreeSetting(key: string, fallback: any = ''): any {
    if (Object.prototype.hasOwnProperty.call(customizerOverrides.value, key)) {
        const override = customizerOverrides.value[key];
        return override === undefined || override === null ? '' : override;
    }
    if (
        Object.prototype.hasOwnProperty.call(siteSettings.value, key) &&
        siteSettings.value[key] !== undefined &&
        siteSettings.value[key] !== null
    ) {
        return siteSettings.value[key];
    }
    return fallback;
}

const localMemberPhotos = ref<Record<string, string>>({});
const uploadingMemberId = ref<number | string | null>(null);

function getMemberPhoto(
    memberId: number | string,
    fallback: string = '',
): string {
    const key = getMemberPhotoKey(memberId);
    if (!key) return fallback;
    if (localMemberPhotos.value[key] !== undefined) {
        return localMemberPhotos.value[key];
    }
    return String(getOptionalTreeSetting(key, fallback) || '');
}

const treePhotoToast = ref<{
    show: boolean;
    type: 'success' | 'info' | 'error';
    message: string;
}>({
    show: false,
    type: 'success',
    message: '',
});
let treeToastTimer: any = null;

function showTreeToast(
    message: string,
    type: 'success' | 'info' | 'error' = 'success',
) {
    if (treeToastTimer) clearTimeout(treeToastTimer);
    treePhotoToast.value = { show: true, type, message };
    treeToastTimer = setTimeout(() => {
        treePhotoToast.value.show = false;
    }, 4500);
}

async function persistCmsSettings(
    updates: Record<string, any>,
    successMessage?: string,
    fallbackMessage: string = 'Perubahan tampil di pratinjau. Klik Simpan di panel CMS untuk menyimpan ke database.',
): Promise<boolean> {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        ...updates,
    };

    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: updates,
                persisted: false,
            },
            '*',
        );
    }

    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';
        const updateUrl =
            typeof route === 'function'
                ? route('superadmin.cms.update')
                : '/superadmin/cms';

        const res = await fetch(updateUrl, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                settings: updates,
            }),
        });

        if (res.ok) {
            if (
                typeof window !== 'undefined' &&
                window.parent &&
                window.parent !== window
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: updates,
                        persisted: true,
                    },
                    '*',
                );
            }
            if (successMessage) {
                showTreeToast(successMessage, 'success');
            }
            return true;
        }
        if (res.status === 401 || res.status === 403) {
            if (fallbackMessage) {
                showTreeToast(
                    'Perubahan aktif di pratinjau! Masuk sebagai Superadmin untuk menyimpan permanen ke database.',
                    'info',
                );
            }
            return false;
        }
        if (fallbackMessage) {
            showTreeToast(fallbackMessage, 'info');
        }
        return false;
    } catch {
        if (fallbackMessage) {
            showTreeToast(fallbackMessage, 'info');
        }
        return false;
    }
}

const parsedCustomNodes = computed<FlowNode[] | undefined>(() => {
    const hasOverride = Object.prototype.hasOwnProperty.call(
        customizerOverrides.value,
        'tree_custom_nodes',
    );
    const hasSetting = Object.prototype.hasOwnProperty.call(
        siteSettings.value,
        'tree_custom_nodes',
    );
    if (!hasOverride && !hasSetting) {
        return undefined;
    }
    const raw = hasOverride
        ? customizerOverrides.value.tree_custom_nodes
        : siteSettings.value.tree_custom_nodes;
    if (Array.isArray(raw)) {
        return raw;
    }
    if (typeof raw === 'string' && raw.trim()) {
        try {
            const decoded = JSON.parse(raw);
            return Array.isArray(decoded) ? decoded : [];
        } catch {
            return [];
        }
    }
    return [];
});

const parsedNodePositions = computed<
    Record<string, { x: number; y: number }> | undefined
>(() => {
    const hasOverride = Object.prototype.hasOwnProperty.call(
        customizerOverrides.value,
        'tree_node_positions',
    );
    const hasSetting = Object.prototype.hasOwnProperty.call(
        siteSettings.value,
        'tree_node_positions',
    );
    if (!hasOverride && !hasSetting) {
        return undefined;
    }
    const raw = hasOverride
        ? customizerOverrides.value.tree_node_positions
        : siteSettings.value.tree_node_positions;
    if (raw && typeof raw === 'object' && !Array.isArray(raw)) {
        return raw;
    }
    if (typeof raw === 'string' && raw.trim()) {
        try {
            const decoded = JSON.parse(raw);
            return decoded &&
                typeof decoded === 'object' &&
                !Array.isArray(decoded)
                ? decoded
                : {};
        } catch {
            return {};
        }
    }
    return {};
});

async function handleMemberPhotoUpload(member: FamilyMember, file: File) {
    if (!canEditTreePhoto.value) return;
    if (!file.type.startsWith('image/')) {
        showTreeToast(
            'Berkas harus berupa gambar (PNG, JPG, JPEG, WEBP, SVG, GIF).',
            'error',
        );
        return;
    }
    if (file.size > 25 * 1024 * 1024) {
        showTreeToast('Ukuran berkas gambar maksimal 25MB.', 'error');
        return;
    }

    const key = getMemberPhotoKey(member.id);

    // 1. Optimistic 0ms local preview untuk anggota bawaan
    if (key) {
        const reader = new FileReader();
        reader.onload = (ev) => {
            const previewUrl = ev.target?.result as string;
            localMemberPhotos.value = {
                ...localMemberPhotos.value,
                [key]: previewUrl,
            };
            customizerOverrides.value = {
                ...customizerOverrides.value,
                [key]: previewUrl,
            };
        };
        reader.readAsDataURL(file);
    }

    // 2. Upload & persist permanen ke backend database
    uploadingMemberId.value = member.id;
    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';

        const formData = new FormData();
        formData.append('file', file);

        const uploadUrl =
            typeof route === 'function'
                ? route('superadmin.cms.uploadMedia')
                : '/superadmin/cms/upload-media';

        const uploadRes = await fetch(uploadUrl, {
            method: 'POST',
            body: formData,
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!uploadRes.ok) {
            if (uploadRes.status === 401 || uploadRes.status === 403) {
                showTreeToast(
                    'Pratinjau foto langsung aktif di browser! Masuk ke Konsol Admin jika ingin menyimpan permanen ke database.',
                    'info',
                );
                return;
            }
            throw new Error(`Upload returned status ${uploadRes.status}`);
        }

        const data = await uploadRes.json();
        if (data.success && data.url) {
            const photoUrl = data.url;
            if (key) {
                delete localMemberPhotos.value[key];
                await persistCmsSettings(
                    { [key]: photoUrl },
                    `Foto ${member.name} berhasil diunggah & disimpan secara live ke website!`,
                );
            } else {
                const currentCustom = parsedCustomNodes.value
                    ? [...parsedCustomNodes.value]
                    : [];
                const nextCustom = currentCustom.map((n) =>
                    String(n.id) === String(member.id)
                        ? { ...n, photo: photoUrl }
                        : n,
                );
                await persistCmsSettings(
                    { tree_custom_nodes: nextCustom },
                    `Foto ${member.name} berhasil diunggah & disimpan secara live ke website!`,
                );
            }
        } else {
            showTreeToast(data.message || 'Gagal menyimpan foto.', 'error');
        }
    } catch {
        showTreeToast('Pratinjau foto langsung aktif di browser.', 'info');
    } finally {
        uploadingMemberId.value = null;
    }
}

function getMemberSettingPrefix(memberId: number | string): string | null {
    switch (Number(memberId)) {
        case 1:
            return 'tree_root';
        case 2:
            return 'tree_gen2_c1';
        case 3:
            return 'tree_gen2_c2';
        case 4:
            return 'tree_gen2_c3';
        case 5:
            return 'tree_gen3_c1';
        case 6:
            return 'tree_gen3_c2';
        case 7:
            return 'tree_gen3_c3';
        case 8:
            return 'tree_gen3_c4';
        default:
            return null;
    }
}

async function handleTreeNodeUpdate(updatedNode: {
    id: number | string;
    name: string;
    alias?: string;
    spouse?: string;
    gender?: 'male' | 'female';
    generation?: number;
    parentId?: number | string | null;
    notes?: string;
    photo?: string;
    isCustom?: boolean;
}) {
    if (!isCustomizer.value) return;

    if (updatedNode.isCustom) {
        const currentCustom = parsedCustomNodes.value
            ? [...parsedCustomNodes.value]
            : [];
        const nextCustom = currentCustom.map((n) =>
            String(n.id) === String(updatedNode.id)
                ? {
                      ...n,
                      name: updatedNode.name,
                      alias: updatedNode.alias || '',
                      spouse: updatedNode.spouse || '',
                      gender: updatedNode.gender || n.gender,
                      generation: updatedNode.generation || n.generation,
                      parentId: updatedNode.parentId ?? n.parentId,
                      notes: updatedNode.notes || '',
                      photo: updatedNode.photo || '',
                  }
                : n,
        );
        await persistCmsSettings(
            { tree_custom_nodes: nextCustom },
            `Data ${updatedNode.name} berhasil disimpan ke website!`,
        );
        return;
    }

    const prefix = getMemberSettingPrefix(updatedNode.id);
    if (!prefix) return;

    const updates: Record<string, string> = {
        [`${prefix}_name`]: updatedNode.name,
        [`${prefix}_alias`]: updatedNode.alias || '',
        [`${prefix}_spouse`]: updatedNode.spouse || '',
        [`${prefix}_gender`]: updatedNode.gender || 'male',
        [`${prefix}_notes`]: updatedNode.notes || '',
    };
    if (!updatedNode.photo) {
        delete localMemberPhotos.value[`${prefix}_photo`];
        updates[`${prefix}_photo`] = '';
    }

    await persistCmsSettings(
        updates,
        `Data ${updatedNode.name} berhasil disimpan ke website!`,
    );
}

async function handleCustomNodesUpdate(customNodes: FlowNode[]) {
    if (!isCustomizer.value) return;
    await persistCmsSettings({ tree_custom_nodes: customNodes }, undefined, '');
}

async function handleNodePositionsUpdate(
    positions: Record<string, { x: number; y: number }>,
) {
    if (!isCustomizer.value) return;
    await persistCmsSettings({ tree_node_positions: positions }, undefined, '');
}

function handleFocusTreeNode(nodeId: number | string) {
    const prefix = getMemberSettingPrefix(nodeId);
    if (prefix) {
        notifyCustomizer(prefix);
    } else {
        notifyCustomizer(`tree_custom_${nodeId}`);
    }
}

function hydrateTreeMember(
    base: FamilyMember,
    prefix: string,
    children?: FamilyMember[],
): FamilyMember {
    const rawGender = getOptionalTreeSetting(`${prefix}_gender`, base.gender);
    return {
        ...base,
        name: getSetting(`${prefix}_name`, base.name),
        alias: String(
            getOptionalTreeSetting(`${prefix}_alias`, base.alias || ''),
        ),
        spouse: String(
            getOptionalTreeSetting(`${prefix}_spouse`, base.spouse || ''),
        ),
        gender:
            rawGender === 'female'
                ? 'female'
                : rawGender === 'male'
                  ? 'male'
                  : base.gender,
        notes: String(
            getOptionalTreeSetting(`${prefix}_notes`, base.notes || ''),
        ),
        photo: getMemberPhoto(base.id, base.photo || ''),
        ...(children ? { children } : {}),
    };
}

const displayTree = computed<FamilyMember>(() => {
    const gen2_1Children = [
        hydrateTreeMember(demoTree.children![0].children![0], 'tree_gen3_c1'),
        hydrateTreeMember(demoTree.children![0].children![1], 'tree_gen3_c2'),
    ];
    const gen2_2Children = [
        hydrateTreeMember(demoTree.children![1].children![0], 'tree_gen3_c3'),
    ];
    const gen2_3Children = [
        hydrateTreeMember(demoTree.children![2].children![0], 'tree_gen3_c4'),
    ];

    return hydrateTreeMember(demoTree, 'tree_root', [
        hydrateTreeMember(
            demoTree.children![0],
            'tree_gen2_c1',
            gen2_1Children,
        ),
        hydrateTreeMember(
            demoTree.children![1],
            'tree_gen2_c2',
            gen2_2Children,
        ),
        hydrateTreeMember(
            demoTree.children![2],
            'tree_gen2_c3',
            gen2_3Children,
        ),
    ]);
});

const allMembers = computed<FamilyMember[]>(() => {
    const builtIn = flattenMembers(displayTree.value);
    const customList = (parsedCustomNodes.value || []).map((n) => ({
        id: n.id,
        name: n.name,
        alias: n.alias,
        gender: n.gender,
        generation: n.generation,
        photo: n.photo,
        spouse: n.spouse,
        notes: n.notes,
    }));
    return [...builtIn, ...customList];
});

onMounted(() => {
    if (typeof window !== 'undefined') {
        const params = new URLSearchParams(window.location.search);

        if (window.self === window.top) {
            isCustomizerRequested.value = false;
        } else {
            let isInsideCms = false;
            try {
                if (
                    window.parent &&
                    window.parent !== window &&
                    window.parent.location.pathname.startsWith(
                        '/superadmin/cms',
                    )
                ) {
                    isInsideCms = true;
                }
            } catch {
                // cross-origin fallback
            }

            const validToken = (page.props.auth as any)?.cmsPreviewToken;
            const hasValidToken = Boolean(
                validToken &&
                params.get('kws_sec') === validToken &&
                params.get('live_customizer') === '1',
            );

            // Only activate customizer when explicitly verified to be inside Superadmin CMS builder
            // Never activate solely because the site is rendered in an iframe/responsive preview tool
            isCustomizerRequested.value = isInsideCms || hasValidToken;
        }

        window.addEventListener('message', (event) => {
            if (!isSuperAdmin.value) return;
            if (
                event.data?.type === 'KWS_CMS_PREVIEW_SYNC' &&
                event.data.settings
            ) {
                const incoming = { ...event.data.settings };
                customizerOverrides.value = incoming;
                for (const photoKey of Object.keys(localMemberPhotos.value)) {
                    if (
                        Object.prototype.hasOwnProperty.call(incoming, photoKey)
                    ) {
                        delete localMemberPhotos.value[photoKey];
                    }
                }
            }
        });

        const memberParam = params.get('member');
        if (memberParam) {
            const id = parseInt(memberParam, 10);
            const found = allMembers.value.find((m) => m.id === id);
            if (found) {
                setTimeout(() => {
                    openMemberDetail(found);
                    scrollToTree(800);
                }, 300);
            }
        } else if (window.location.hash === '#pohon-silsilah') {
            setTimeout(() => {
                scrollToTree(800);
            }, 300);
        }
    }
});

// FAQ Items (5 Pilihan Utama di Beranda)
const defaultFaqs = [
    {
        q: 'Apa Itu Silsilah Keluarga Besar Sukapura?',
        a: 'Silsilah keluarga besar sukapura yang dimaksud adalah keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI, yang memiliki silsilah keluarga yang telah diverifikasi oleh Tim yang ditunjuk oleh pengurus Kumpulan Wargi Sukapura atau yang disingkat dengan K.W.S, Tim tersebut bertugas untuk melakukan verifikasi garis silsilah yang dimiliki oleh keluarga sukapura yang belum didaftarkan untuk selanjutnya didata, diverifikasi, dan diarsipkan.',
    },
    {
        q: 'Bagaimana Organisasi Kumpulan Wargi Sukapura dibentuk?',
        a: 'Kumpulan organisasi kawargian ini didirikan pada tanggal 1 Juli 1920 di Tasikmalaya atas jasa almarhum Raden Arya Adipati Wiratanuningrat yaitu Bupati Sukupura XIV. Kumpulan Wargi Sukapura yang disingkat K.W.S yang merupakan suatu ikatan kekeluargaan bagi seluruh wargi rundayan Dalem Wirawangsa atau Bupati Sukapura Pertama atau Wiradadaha Pertama dengan tujuan membina, memelihara, dan memupuk kerukunan hidup wargi (keluarga) Sukapura dimanapun berada.',
    },
    {
        q: 'Siapa Saja Anggota Organisasi Kumpulan Wargi Sukapura?',
        a: 'Keanggotaan bersifat perorangan yang terdiri dari (1). Keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI (Keanggotaan berdasarkan Nasab) (2). Hasil perkawinan dari keturunan Bupati Sukapura (Keangotaan keluarga berdasarkan pernikahan) (3). Perorangan yang memiliki hubungan kekeluargaan dengan keturunan bupati sukapura (4). Warga Negara Indonesia lainnya yang bersimpati dan berjasa pada Organisasi.',
    },
    {
        q: 'Mengapa Website Resmi sukapura.id ini dibuat?',
        a: 'Website ini dibuat sebagai sistem informasi dan digitalisasi kawargian sukapura, website ini merupakan satu-satunya website resmi kumpulan wargi sukapura dengan nama domain sukapura.id, sebagai wadah bagi K.W.S yang merupakan satu satunya Organisasi Kawargian keturunan bupati sukapura I sampai dengan bupati Sukapura XVI.',
    },
    {
        q: 'Bagaimana mencari anggota keluarga?',
        a: 'Saat ini pencarian anggota keluarga dapat dilihat pada saat sudah terdaftar sebagai anggota keluarga sukapura, dengan menu yang disediakan setelah login maka terdapat fitur yang memungkinkan anda mencari anggota keluarga yang dicari dengan mengetikan nama pada bagian pencarian.',
    },
];

const faqs = computed(() => {
    if (props.homeFaqs && props.homeFaqs.length > 0) {
        return props.homeFaqs;
    }
    return defaultFaqs;
});

function toggleFaq(index: number) {
    openFaqIndex.value = openFaqIndex.value === index ? null : index;
}

function getFaqQuestion(index: number, fallback: string): string {
    const key = `faq_item_${index + 1}_q`;
    const val = customizerOverrides.value[key] ?? siteSettings.value[key];
    if (typeof val === 'string' && val.trim().length > 0) {
        return val;
    }
    return fallback;
}

function getFaqAnswer(index: number, fallback: string): string {
    const key = `faq_item_${index + 1}_a`;
    const val = customizerOverrides.value[key] ?? siteSettings.value[key];
    if (typeof val === 'string' && val.trim().length > 0) {
        return val;
    }
    return fallback;
}

/**
 * Custom smooth scroll animation with cubic easing.
 * Creates a slow, cinematic gliding transition instead of an abrupt teleport.
 */
function smoothScrollToY(targetY: number, duration: number = 1500) {
    if (typeof window === 'undefined') {
        return;
    }

    const startY = window.scrollY || window.pageYOffset;
    const diff = targetY - startY;
    if (Math.abs(diff) < 5) {
        return;
    }

    let startTime: number | null = null;

    // Luxurious cubic bezier easing for smooth cinematic acceleration & deceleration
    function easeInOutCubic(t: number): number {
        return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function step(timestamp: number) {
        if (!startTime) {
            startTime = timestamp;
        }
        const elapsed = timestamp - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const ease = easeInOutCubic(progress);

        window.scrollTo(0, startY + diff * ease);

        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    }

    window.requestAnimationFrame(step);
}

function scrollToTree(duration?: number | Event) {
    const dur = typeof duration === 'number' ? duration : 1500;
    const target =
        document.getElementById('pohon-keluarga') ||
        document.getElementById('about-kws');
    if (target) {
        const navbarOffset = 80;
        const targetY =
            target.getBoundingClientRect().top + window.scrollY - navbarOffset;
        smoothScrollToY(targetY, dur);
    }
}

function scrollToAbout(duration?: number | Event) {
    const dur = typeof duration === 'number' ? duration : 1200;
    const target =
        document.getElementById('about-kws') ||
        document.querySelector('[data-stats-row]');
    if (target) {
        const navbarOffset = 70;
        const targetY =
            target.getBoundingClientRect().top + window.scrollY - navbarOffset;
        smoothScrollToY(targetY, dur);
    } else {
        smoothScrollToY(window.innerHeight, dur);
    }
}

function scrollToFaq(duration?: number | Event) {
    const dur = typeof duration === 'number' ? duration : 1500;
    const target = document.getElementById('faq-section');
    if (target) {
        const navbarOffset = 80;
        const targetY =
            target.getBoundingClientRect().top + window.scrollY - navbarOffset;
        smoothScrollToY(targetY, dur);
    }
}

function openMemberDetail(member: FamilyMember) {
    selectedMember.value = member;
}

function closeMemberDetail() {
    selectedMember.value = null;
}

const shouldShowPreloader = ref(true);
const { setPreloaderActive } = usePreloader();

if (typeof window !== 'undefined') {
    // Hapus flag permanen lama jika masih tersimpan di sessionStorage browser
    sessionStorage.removeItem('kws_preloader_seen');

    // Cek apakah ada permintaan lewati satu kali (misal saat alih bahasa terjemahan)
    const skipOnce = sessionStorage.getItem('kws_skip_preloader') === '1';
    if (skipOnce) {
        sessionStorage.removeItem('kws_skip_preloader');
        shouldShowPreloader.value = false;
        setPreloaderActive(false);
    } else if (isCustomizer.value) {
        shouldShowPreloader.value = false;
        setPreloaderActive(false);
    } else {
        setPreloaderActive(true);
    }
}

function onPreloaderFinished() {
    setPreloaderActive(false);
}
</script>

<template>
    <Head :title="t('nav_home')" />

    <!-- App Preloader / Splash Screen on Initial Load & Refresh -->
    <AppPreloader
        v-if="shouldShowPreloader"
        brand-text="KWS"
        :min-duration="isCustomizer ? 0 : 2400"
        @finished="onPreloaderFinished"
    />

    <!-- Global Floating & Sticky Capsule Navbar (Follows on Scroll & Reusable) -->
    <AppNavbar
        ref="navbarRef"
        :can-login="canLogin"
        :members="allMembers"
        @select-member="openMemberDetail"
    />

    <!-- Main Outer Wrapper: Dual Theme (Light Mode warm canvas #F8FAF7 / Dark Mode pure dark black zinc-950) -->
    <div
        class="min-h-screen bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 ease-in-out selection:bg-[#F5B800] selection:text-[#1B4D20] dark:bg-zinc-950 dark:text-zinc-100"
        style="
            font-family:
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                'Segoe UI',
                Roboto,
                'Helvetica Neue',
                Arial,
                sans-serif;
        "
    >
        <!-- Top Ambient Glow (Light mode subtle glow, hidden in dark mode for pure dark black) -->
        <div
            class="pointer-events-none fixed inset-x-0 top-0 h-96 bg-gradient-to-b from-zinc-200/40 via-transparent to-transparent blur-3xl dark:hidden"
        ></div>

        <!-- ============================================================== -->
        <!-- VIEWPORT 1 (1 SCREEN PAS): Hero Section Card + 4 Stats Cards   -->
        <!-- ============================================================== -->
        <div
            class="relative mx-auto flex min-h-[100dvh] w-full max-w-[1720px] flex-col justify-between px-2.5 pb-2.5 pt-2.5 xs:px-3 xs:pb-3 xs:pt-3 sm:px-6 sm:pb-4 sm:pt-4 lg:px-8 lg:pb-5 2xl:px-10"
        >
            <!-- HERO CONTAINER CARD (Flex-1 to gracefully fill the viewport, top-padded for floating navbar) -->
            <div
                class="relative flex flex-1 flex-col justify-between overflow-hidden rounded-[2.5rem] bg-zinc-950 pt-20 text-white shadow-2xl transition-all sm:rounded-[2.5rem] sm:pt-24 lg:rounded-[3rem] lg:pt-28"
                :class="isCustomizer ? 'group/hero' : ''"
                style="
                    isolation: isolate;
                    -webkit-mask-image: -webkit-radial-gradient(white, black);
                    mask-image: radial-gradient(white, black);
                    transform: translateZ(0);
                "
            >
                <!-- Dedicated Hero Video Background Component (with poster, intersection observer & smooth fade-in) -->
                <HeroVideoBackground
                    ref="heroVideoBgRef"
                    v-model:is-playing="isVideoPlaying"
                    v-model:is-muted="isVideoMuted"
                    :default-muted="isCustomizer"
                    :src="getSetting('hero_video_url', '/videos/hero-bg.mp4')"
                    :poster="
                        getSetting(
                            'hero_video_poster',
                            '/videos/hero-poster.jpg',
                        )
                    "
                    :overlay-opacity="getSetting('hero_overlay_opacity', '75')"
                />

                <!-- In Customizer Mode: Hotspot Button for Editing Background Video (Muncul saat hover hero) -->
                <button
                    v-if="isCustomizer"
                    type="button"
                    class="pointer-events-none absolute right-5 top-24 z-30 inline-flex items-center gap-1.5 rounded-full border border-amber-400/60 bg-black/80 px-3 py-1.5 text-xs font-bold text-amber-300 opacity-0 shadow-xl backdrop-blur-md transition-all duration-200 hover:bg-black hover:text-white group-hover/hero:pointer-events-auto group-hover/hero:opacity-100"
                    @click.stop="notifyCustomizer('hero_video')"
                >
                    <Video class="h-3.5 w-3.5" />
                    <span>Ubah Video / Latar</span>
                </button>

                <!-- 1. TOP SECTION: HEADLINE (Dinaikkan ke atas, tepat di bawah navbar) -->
                <div
                    class="relative z-10 px-5 pt-2 sm:px-8 sm:pt-3 lg:px-12 lg:pt-4"
                >
                    <div
                        class="relative mx-auto max-w-3xl text-center sm:max-w-4xl lg:max-w-5xl"
                    >
                        <!-- Decorative Star Vector (KWS Kuning Emas Accent) -->
                        <div
                            class="absolute -left-3 top-0 text-[#F5B800] sm:-left-8 sm:top-0 lg:-left-12 lg:top-0.5"
                        >
                            <svg
                                class="h-8 w-8 animate-pulse fill-current sm:h-10 sm:w-10 lg:h-14 lg:w-14"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"
                                />
                            </svg>
                        </div>

                        <!-- Grand Hero Headline (Enlarged Display Typography & Balanced Symmetry) -->
                        <div
                            class="relative"
                            :class="[
                                isCustomizer
                                    ? 'group/hero-title cursor-pointer rounded-2xl border-2 border-dashed border-[#F5B800] bg-[#F5B800]/10 p-2.5 transition hover:bg-[#F5B800]/20'
                                    : '',
                            ]"
                            @click="notifyCustomizer('hero_title')"
                        >
                            <span
                                v-if="isCustomizer"
                                class="pointer-events-none absolute -right-2 -top-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-2.5 py-0.5 text-[10px] font-bold text-[#1B4D20] opacity-0 shadow-md ring-1 ring-black/20 transition-all duration-200 group-hover/hero-title:pointer-events-auto group-hover/hero-title:opacity-100"
                            >
                                <Pencil class="h-2.5 w-2.5" />
                                Edit Judul
                            </span>

                            <h1
                                class="text-[1.7rem] font-black leading-[1.14] tracking-tight text-white drop-shadow-2xl xs:text-3xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-[4.75rem]"
                            >
                                <span class="inline sm:inline-block">{{
                                    parsedHeroTitle.line1
                                }}</span>
                                <span
                                    v-if="
                                        parsedHeroTitle.line1 &&
                                        (parsedHeroTitle.line2Prefix ||
                                            parsedHeroTitle.accent ||
                                            parsedHeroTitle.line2Suffix)
                                    "
                                    class="sm:hidden"
                                    aria-hidden="true"
                                    >{{ ' ' }}</span
                                >
                                <br class="hidden sm:block" />
                                <span
                                    v-if="parsedHeroTitle.line2Prefix"
                                    class="mr-2 inline-block sm:mr-3"
                                >
                                    {{ parsedHeroTitle.line2Prefix }}
                                </span>
                                <span
                                    v-if="parsedHeroTitle.accent"
                                    class="decoration-continuous inline-block text-[#F5B800] underline decoration-[#F5B800] decoration-wavy [text-decoration-skip-ink:none] [text-underline-offset:0.25em]"
                                    style="
                                        text-decoration-skip-ink: none;
                                        -webkit-text-decoration-skip: none;
                                        text-underline-offset: 0.25em;
                                    "
                                >
                                    {{ parsedHeroTitle.accent }}
                                </span>
                                <span
                                    v-if="parsedHeroTitle.line2Suffix"
                                    class="ml-2 inline-block sm:ml-3"
                                >
                                    {{ parsedHeroTitle.line2Suffix }}
                                </span>
                            </h1>
                        </div>

                        <!-- Hand-drawn Style Vector Arrow (KWS Kuning Emas - Pointing to KITA!) -->
                        <div
                            class="absolute -right-2 bottom-1 hidden text-[#F5B800] sm:-right-8 sm:bottom-2 sm:block lg:-right-14 lg:bottom-3"
                        >
                            <svg
                                class="h-8 w-16 -rotate-6 fill-none stroke-current drop-shadow-[0_0_12px_rgba(245,184,0,0.6)] sm:h-10 sm:w-20 lg:h-12 lg:w-24"
                                viewBox="0 0 70 30"
                                stroke-width="2.5"
                                stroke-linecap="round"
                            >
                                <path d="M5 25 C 25 10, 45 35, 60 12" />
                                <path d="M50 10 L 62 12 L 58 24" />
                            </svg>
                        </div>
                    </div>

                    <!-- Teks Kecil Penjelasan Singkat (Hero Description) Langsung di Bawah Sukapura (Hanya di Mobile < lg) -->
                    <div
                        class="relative mx-auto mt-6 max-w-xl text-center sm:mt-8 sm:max-w-2xl md:mt-10 lg:hidden"
                        :class="[
                            isCustomizer
                                ? 'group/hero-desc cursor-pointer rounded-xl border-2 border-dashed border-[#F5B800] bg-[#F5B800]/10 p-2.5 transition hover:bg-[#F5B800]/20'
                                : '',
                        ]"
                        @click="notifyCustomizer('hero_description')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="pointer-events-none absolute -right-2 -top-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-2.5 py-0.5 text-[10px] font-bold text-[#1B4D20] opacity-0 shadow-md ring-1 ring-black/20 transition-all duration-200 group-hover/hero-desc:pointer-events-auto group-hover/hero-desc:opacity-100"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Deskripsi
                        </span>
                        <div
                            class="prose prose-sm prose-invert mx-auto text-xs font-normal leading-relaxed text-zinc-200/90 drop-shadow sm:text-sm"
                            v-html="
                                getSetting('hero_description') || t('hero_desc')
                            "
                        />
                    </div>
                </div>

                <!-- 2. MIDDLE SECTION: WIDE OPEN CENTER FOR BACKGROUND VIDEO (Tengah kosong leluasa agar video terlihat jelas) -->
                <div
                    class="pointer-events-none relative z-0 min-h-[140px] flex-1 xs:min-h-[180px] sm:min-h-[220px] lg:min-h-[260px]"
                ></div>

                <!-- 3. BOTTOM SECTION: DESKTOP SIDEBARS & CENTERED SCROLL INDICATOR -->
                <div
                    class="relative z-10 px-4 pb-3 sm:px-8 sm:pb-4 lg:px-12 lg:pb-5"
                >
                    <!-- Desktop-Only Lower Row: Left Column (Quick Access) & Right Column (Rating Card) -->
                    <div
                        class="hidden items-end justify-between gap-6 lg:grid lg:grid-cols-12"
                    >
                        <!-- LEFT COLUMN: Description & Quick Access Buttons (Desktop only - Mobile uses top search & bottom nav) -->
                        <div class="text-left lg:col-span-6 xl:col-span-6">
                            <!-- Hero Description (Desktop only - Positioned directly above quick access buttons) -->
                            <div
                                class="relative mb-3.5 inline-block sm:mb-4"
                                :class="[
                                    isCustomizer
                                        ? 'group/hero-desc cursor-pointer rounded-xl border-2 border-dashed border-[#F5B800] bg-[#F5B800]/10 p-2.5 transition hover:bg-[#F5B800]/20'
                                        : '',
                                ]"
                                @click="notifyCustomizer('hero_description')"
                            >
                                <span
                                    v-if="isCustomizer"
                                    class="pointer-events-none absolute -right-2 -top-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-2.5 py-0.5 text-[10px] font-bold text-[#1B4D20] opacity-0 shadow-md ring-1 ring-black/20 transition-all duration-200 group-hover/hero-desc:pointer-events-auto group-hover/hero-desc:opacity-100"
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    Edit Deskripsi
                                </span>
                                <div
                                    class="prose prose-sm prose-invert max-w-xl text-sm font-normal leading-relaxed text-zinc-200/90 drop-shadow sm:text-base"
                                    v-html="
                                        getSetting('hero_description') ||
                                        t('hero_desc')
                                    "
                                />
                            </div>

                            <!-- Akses Cepat (Quick Access Buttons) -->
                            <div
                                :class="[
                                    isCustomizer
                                        ? 'group/qa relative cursor-pointer rounded-2xl border-2 border-dashed border-[#F5B800] bg-[#F5B800]/10 p-3 transition hover:bg-[#F5B800]/20'
                                        : '',
                                ]"
                                @click="notifyCustomizer('hero_quick_access')"
                            >
                                <span
                                    v-if="isCustomizer"
                                    class="pointer-events-none absolute -top-3 left-4 z-20 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-2.5 py-0.5 text-[10px] font-bold text-[#1B4D20] opacity-0 shadow-md ring-1 ring-black/20 transition-all duration-200 group-hover/qa:pointer-events-auto group-hover/qa:opacity-100"
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    Edit Tombol Akses Cepat
                                </span>
                                <div
                                    class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-zinc-300 drop-shadow sm:text-xs"
                                >
                                    <span
                                        class="h-1.5 w-1.5 rounded-full bg-[#F5B800] shadow-[0_0_8px_#F5B800]"
                                    ></span>
                                    <span>{{
                                        getSetting(
                                            'hero_quick_access_label',
                                            t('quick_access'),
                                        )
                                    }}</span>
                                </div>
                                <div
                                    class="mt-2 flex flex-wrap items-center gap-2 sm:gap-2.5"
                                >
                                    <button
                                        type="button"
                                        data-tooltip-title="Jelajahi Pohon Silsilah"
                                        data-tooltip-desc="Lompat langsung ke bagan pohon silsilah keluarga interaktif secara vertikal."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95"
                                        @click="scrollToTree"
                                    >
                                        <span>{{
                                            getSetting(
                                                'hero_btn1_text',
                                                t('btn_tree'),
                                            )
                                        }}</span>
                                        <ArrowUpRight
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        data-tooltip-title="Pencarian Cepat Wargi"
                                        data-tooltip-desc="Fokus langsung ke kolom pencarian di bagian atas untuk menyaring nama keluarga."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95"
                                        @click="focusNavbarSearch"
                                    >
                                        <span>{{
                                            getSetting(
                                                'hero_btn2_text',
                                                t('btn_search'),
                                            )
                                        }}</span>
                                        <Search
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        data-tooltip-title="Konsultasi Pengurus Silsilah"
                                        data-tooltip-desc="Kirim pesan langsung atau konsultasikan pengajuan penambahan nama wargi kepada admin."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95"
                                        @click="scrollToFaq"
                                    >
                                        <span>{{
                                            getSetting(
                                                'hero_btn3_text',
                                                t('btn_ask_admin'),
                                            )
                                        }}</span>
                                        <MessageCircle
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </button>
                                    <Link
                                        :href="
                                            getSetting(
                                                'hero_btn4_url',
                                                '/tentang-kami',
                                            )
                                        "
                                        data-tooltip-title="Tentang KWS (1920)"
                                        data-tooltip-desc="Pelajari sejarah asal-usul dan peran persatuan Kumpulan Wargi Sukapura."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95"
                                    >
                                        <span>{{
                                            getSetting(
                                                'hero_btn4_text',
                                                t('btn_about'),
                                            )
                                        }}</span>
                                        <ArrowUpRight
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Rating & 4+ Generasi (Desktop only) -->
                        <div
                            class="flex justify-end lg:col-span-5 lg:col-start-8 xl:col-span-5 xl:col-start-8"
                        >
                            <div
                                class="relative w-full max-w-sm rounded-2xl bg-zinc-950/75 p-4 shadow-2xl backdrop-blur-xl transition hover:border-[#F5B800]/60 hover:shadow-[0_10px_35px_rgba(245,184,0,0.2)] sm:p-5"
                                :class="[
                                    isCustomizer
                                        ? 'group/rc cursor-pointer border-2 border-dashed border-[#F5B800] bg-zinc-950/90'
                                        : 'border border-white/20',
                                ]"
                                @click="notifyCustomizer('hero_card')"
                            >
                                <span
                                    v-if="isCustomizer"
                                    class="pointer-events-none absolute -right-2 -top-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-2.5 py-0.5 text-[10px] font-bold text-[#1B4D20] opacity-0 shadow-md ring-1 ring-black/20 transition-all duration-200 group-hover/rc:pointer-events-auto group-hover/rc:opacity-100"
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    Edit Kartu Rating
                                </span>
                                <div class="flex items-center justify-between">
                                    <div
                                        class="flex items-center gap-1 text-[#F5B800]"
                                    >
                                        <Star
                                            v-for="i in Number(
                                                getSetting(
                                                    'hero_card_stars',
                                                    '5',
                                                ) || 5,
                                            )"
                                            :key="i"
                                            class="h-4 w-4 fill-current text-[#F5B800] drop-shadow-[0_0_6px_rgba(245,184,0,0.6)]"
                                        />
                                    </div>

                                    <!-- Video Audio & Playback Toggle Buttons on Desktop -->
                                    <div class="flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            data-video-audio-toggle="true"
                                            data-tooltip-title="Suara Video Latar"
                                            :data-tooltip-desc="
                                                isVideoMuted
                                                    ? 'Klik untuk menyalakan suara backsound video latar.'
                                                    : 'Klik untuk membisukan suara backsound video latar.'
                                            "
                                            class="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-white/15 bg-black/40 text-zinc-300 backdrop-blur-md transition hover:bg-black/70 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#F5B800]"
                                            :title="
                                                isVideoMuted
                                                    ? 'Nyalakan Suara Video'
                                                    : 'Bisukan Suara Video'
                                            "
                                            :aria-label="
                                                isVideoMuted
                                                    ? 'Nyalakan Suara Video Latar'
                                                    : 'Bisukan Suara Video Latar'
                                            "
                                            :aria-pressed="!isVideoMuted"
                                            @click.stop="toggleVideoMute"
                                        >
                                            <VolumeX
                                                v-if="isVideoMuted"
                                                class="h-3.5 w-3.5 text-zinc-300"
                                                aria-hidden="true"
                                            />
                                            <Volume2
                                                v-else
                                                class="h-3.5 w-3.5 text-[#F5B800]"
                                                aria-hidden="true"
                                            />
                                        </button>

                                        <button
                                            type="button"
                                            data-video-toggle="true"
                                            data-tooltip-title="Kendali Video Latar"
                                            :data-tooltip-desc="
                                                isVideoPlaying
                                                    ? 'Klik untuk menjeda pemutaran video gerak latar belakang.'
                                                    : 'Klik untuk melanjutkan pemutaran video latar belakang.'
                                            "
                                            class="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-white/15 bg-black/40 text-zinc-300 backdrop-blur-md transition hover:bg-black/70 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#F5B800]"
                                            :title="
                                                isVideoPlaying
                                                    ? 'Jeda Video Latar'
                                                    : 'Putar Video Latar'
                                            "
                                            @click.stop="toggleVideoPlayback"
                                        >
                                            <Pause
                                                v-if="isVideoPlaying"
                                                class="h-3 w-3 text-[#F5B800]"
                                            />
                                            <Play
                                                v-else
                                                class="h-3 w-3 text-[#F5B800]"
                                            />
                                        </button>
                                    </div>
                                </div>

                                <div
                                    class="mt-2 text-2xl font-black tracking-tight text-white drop-shadow sm:text-3xl"
                                >
                                    {{
                                        getSetting(
                                            'hero_card_title',
                                            t('stat_gen_title'),
                                        )
                                    }}
                                </div>
                                <div
                                    class="text-[10px] font-bold uppercase tracking-wider text-[#F5B800]"
                                >
                                    {{
                                        getSetting(
                                            'hero_card_subtitle',
                                            t('stat_gen_sub'),
                                        )
                                    }}
                                </div>

                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-300 drop-shadow"
                                >
                                    {{
                                        getSetting(
                                            'hero_card_desc',
                                            t('stat_gen_desc'),
                                        )
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Bar: Centered Scroll Indicator + Floating Mobile Video Play/Pause -->
                    <div
                        class="relative mt-3 flex items-center justify-center sm:mt-4"
                    >
                        <!-- Center: SCROLL INDICATOR (Always perfectly centered horizontally across all screens) -->
                        <div
                            class="flex flex-col items-center justify-center text-center"
                            :class="
                                isCustomizer
                                    ? 'group/scroll cursor-pointer rounded-2xl border-2 border-dashed border-[#F5B800] bg-[#F5B800]/10 p-2 transition hover:bg-[#F5B800]/20'
                                    : ''
                            "
                            @click="notifyCustomizer('hero_scroll')"
                        >
                            <span
                                v-if="isCustomizer"
                                class="pointer-events-none mb-1 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] opacity-0 shadow-md ring-1 ring-black/20 transition-all duration-200 group-hover/scroll:pointer-events-auto group-hover/scroll:opacity-100"
                            >
                                <Pencil class="h-2 w-2" />
                                Edit Scroll
                            </span>
                            <a
                                href="#about-kws"
                                class="group inline-flex flex-col items-center gap-1 transition hover:opacity-95"
                                aria-label="Scroll ke profil KWS"
                                @click.prevent="scrollToAbout(1200)"
                            >
                                <span
                                    class="pl-[0.35em] text-[10px] font-black uppercase tracking-[0.35em] text-zinc-300 drop-shadow transition group-hover:text-white sm:text-[11px]"
                                >
                                    {{
                                        getSetting('hero_scroll_text', 'SCROLL')
                                    }}
                                </span>

                                <!-- Realistic Mouse Body (Enlarged) -->
                                <div
                                    class="relative flex h-8 w-5 items-start justify-center rounded-full border-2 border-white/70 bg-black/30 p-1 shadow-[0_0_15px_rgba(245,184,0,0.35)] backdrop-blur-md transition group-hover:border-[#F5B800] sm:h-9 sm:w-5"
                                >
                                    <!-- Animated Scrolling Wheel Dot -->
                                    <div
                                        class="mouse-wheel-dot h-2 w-1 rounded-full bg-[#F5B800] shadow-[0_0_8px_#F5B800] sm:h-2.5 sm:w-1.5"
                                    ></div>
                                </div>

                                <!-- Downward Chevron indicator -->
                                <ChevronDown
                                    class="-mt-0.5 h-3.5 w-3.5 text-[#F5B800] transition-transform duration-300 group-hover:translate-y-1 sm:h-4 sm:w-4"
                                />
                            </a>
                        </div>

                        <!-- Mobile-Only Video Audio & Play/Pause Glass Buttons on Far Right -->
                        <div
                            class="absolute right-0 top-1/2 flex -translate-y-1/2 items-center gap-1.5 lg:hidden"
                        >
                            <button
                                type="button"
                                data-video-audio-toggle="true"
                                data-tooltip-title="Suara Video Latar"
                                :data-tooltip-desc="
                                    isVideoMuted
                                        ? 'Klik untuk menyalakan suara backsound video latar.'
                                        : 'Klik untuk membisukan suara backsound video latar.'
                                "
                                class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-black/50 text-zinc-300 shadow-lg backdrop-blur-md transition hover:bg-black/80 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#F5B800] active:scale-95"
                                :title="
                                    isVideoMuted
                                        ? 'Nyalakan Suara Video'
                                        : 'Bisukan Suara Video'
                                "
                                :aria-label="
                                    isVideoMuted
                                        ? 'Nyalakan Suara Video Latar'
                                        : 'Bisukan Suara Video Latar'
                                "
                                :aria-pressed="!isVideoMuted"
                                @click.stop="toggleVideoMute"
                            >
                                <VolumeX
                                    v-if="isVideoMuted"
                                    class="h-3.5 w-3.5 text-zinc-300"
                                    aria-hidden="true"
                                />
                                <Volume2
                                    v-else
                                    class="h-3.5 w-3.5 text-[#F5B800]"
                                    aria-hidden="true"
                                />
                            </button>

                            <button
                                type="button"
                                data-video-toggle="true"
                                data-tooltip-title="Kendali Video Latar"
                                :data-tooltip-desc="
                                    isVideoPlaying
                                        ? 'Klik untuk menjeda pemutaran video latar.'
                                        : 'Klik untuk memutar video latar.'
                                "
                                class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-white/20 bg-black/50 text-zinc-300 shadow-lg backdrop-blur-md transition hover:bg-black/80 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#F5B800] active:scale-95"
                                :title="
                                    isVideoPlaying
                                        ? 'Jeda Video Latar'
                                        : 'Putar Video Latar'
                                "
                                @click.stop="toggleVideoPlayback"
                            >
                                <Pause
                                    v-if="isVideoPlaying"
                                    class="h-3.5 w-3.5 text-[#F5B800]"
                                />
                                <Play
                                    v-else
                                    class="h-3.5 w-3.5 text-[#F5B800]"
                                />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- 4 BAGAN / KARTU STATISTIK RINGKASAN DI BAWAH HERO (DIKEMBALIKAN) -->
            <!-- ============================================================== -->
            <div
                class="relative mt-3 flex-shrink-0 transition-all duration-300 sm:mt-3.5"
            >
                <div
                    class="relative overflow-hidden rounded-2xl border border-zinc-200 bg-white/95 shadow-md backdrop-blur-md transition-colors duration-300 dark:border-zinc-800/80 dark:bg-zinc-900/85 dark:shadow-xl"
                >
                    <div
                        :class="
                            isCustomizer
                                ? 'grid grid-cols-2 gap-2.5 p-2 text-zinc-900 dark:text-white md:grid-cols-4 md:gap-3'
                                : 'grid grid-cols-2 divide-y divide-zinc-200 text-zinc-900 dark:divide-zinc-800/80 dark:text-white md:grid-cols-4 md:divide-x md:divide-y-0'
                        "
                    >
                        <!-- Bagan 1: Anggota Keluarga -->
                        <div
                            class="relative p-3.5 text-center transition sm:p-4"
                            :class="
                                isCustomizer
                                    ? 'group/col1 cursor-pointer rounded-xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 transition-all hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/40'
                            "
                            @click.stop="
                                isCustomizer ? openStatsQuickEdit(1) : null
                            "
                        >
                            <!-- Edit Button Bagan 1 -->
                            <button
                                v-if="isCustomizer"
                                type="button"
                                class="shadow-xs pointer-events-none absolute bottom-1.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/col1:pointer-events-auto group-hover/col1:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                title="Edit Bagan 1"
                                @click.stop="openStatsQuickEdit(1)"
                            >
                                <Pencil class="h-2 w-2" />
                                <span>Edit Bagan 1</span>
                            </button>
                            <div
                                class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                            >
                                {{
                                    getSetting('stat_verified_wargi', '1.240+')
                                }}
                            </div>
                            <div
                                class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                            >
                                {{
                                    getSetting(
                                        'stat_members_label',
                                        t('stats_members'),
                                    )
                                }}
                            </div>
                        </div>

                        <!-- Bagan 2: Data Terverifikasi -->
                        <div
                            class="relative p-3.5 text-center transition sm:p-4"
                            :class="
                                isCustomizer
                                    ? 'group/col2 cursor-pointer rounded-xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 transition-all hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/40'
                            "
                            @click.stop="
                                isCustomizer ? openStatsQuickEdit(2) : null
                            "
                        >
                            <!-- Edit Button Bagan 2 -->
                            <button
                                v-if="isCustomizer"
                                type="button"
                                class="shadow-xs pointer-events-none absolute bottom-1.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/col2:pointer-events-auto group-hover/col2:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                title="Edit Bagan 2"
                                @click.stop="openStatsQuickEdit(2)"
                            >
                                <Pencil class="h-2 w-2" />
                                <span>Edit Bagan 2</span>
                            </button>
                            <div
                                class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                            >
                                {{ getSetting('stat_records_percent', '100%') }}
                            </div>
                            <div
                                class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                            >
                                {{
                                    getSetting(
                                        'stat_records_label',
                                        t('stats_verified_records'),
                                    )
                                }}
                            </div>
                        </div>

                        <!-- Bagan 3: Tingkat Generasi -->
                        <div
                            class="relative p-3.5 text-center transition sm:p-4"
                            :class="
                                isCustomizer
                                    ? 'group/col3 cursor-pointer rounded-xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 transition-all hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/40'
                            "
                            @click.stop="
                                isCustomizer ? openStatsQuickEdit(3) : null
                            "
                        >
                            <!-- Edit Button Bagan 3 -->
                            <button
                                v-if="isCustomizer"
                                type="button"
                                class="shadow-xs pointer-events-none absolute bottom-1.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/col3:pointer-events-auto group-hover/col3:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                title="Edit Bagan 3"
                                @click.stop="openStatsQuickEdit(3)"
                            >
                                <Pencil class="h-2 w-2" />
                                <span>Edit Bagan 3</span>
                            </button>
                            <div
                                class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                            >
                                {{ getSetting('stat_generations_count', '14') }}
                            </div>
                            <div
                                class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                            >
                                {{
                                    getSetting(
                                        'stat_generations_label',
                                        t('stats_generations'),
                                    )
                                }}
                            </div>
                        </div>

                        <!-- Bagan 4: Tahun Warisan Sejarah -->
                        <div
                            class="relative p-3.5 text-center transition sm:p-4"
                            :class="
                                isCustomizer
                                    ? 'group/col4 cursor-pointer rounded-xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 transition-all hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/40'
                            "
                            @click.stop="
                                isCustomizer ? openStatsQuickEdit(4) : null
                            "
                        >
                            <!-- Edit Button Bagan 4 -->
                            <button
                                v-if="isCustomizer"
                                type="button"
                                class="shadow-xs pointer-events-none absolute bottom-1.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/col4:pointer-events-auto group-hover/col4:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                title="Edit Bagan 4"
                                @click.stop="openStatsQuickEdit(4)"
                            >
                                <Pencil class="h-2 w-2" />
                                <span>Edit Bagan 4</span>
                            </button>
                            <div
                                class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                            >
                                {{ getSetting('stat_branches_count', '1920') }}
                            </div>
                            <div
                                class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                            >
                                {{
                                    getSetting(
                                        'stat_branches_label',
                                        t('stats_heritage_years'),
                                    )
                                }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Edit Modal for Per-Bagan Statistik in Live Customizer -->
            <div
                v-if="isCustomizer && showStatsQuickEdit"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
                @click.self="showStatsQuickEdit = false"
            >
                <div
                    class="w-full max-w-lg overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                            >
                                <Users
                                    v-if="activeStatsBagan === 1"
                                    class="h-5 w-5"
                                />
                                <CheckCircle2
                                    v-else-if="activeStatsBagan === 2"
                                    class="h-5 w-5"
                                />
                                <Layers
                                    v-else-if="activeStatsBagan === 3"
                                    class="h-5 w-5"
                                />
                                <History v-else class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Edit Bagan {{ activeStatsBagan }}:
                                    {{
                                        activeStatsBagan === 1
                                            ? 'Anggota Keluarga'
                                            : activeStatsBagan === 2
                                              ? 'Data Terverifikasi'
                                              : activeStatsBagan === 3
                                                ? 'Tingkat Generasi'
                                                : 'Warisan Sejarah'
                                    }}
                                </h3>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan langsung tersinkronisasi ke
                                    halaman pratinjau dan editor.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            @click="showStatsQuickEdit = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Bagan Selector Tabs -->
                    <div
                        class="flex border-b border-zinc-200 bg-zinc-50/60 p-2 dark:border-zinc-800 dark:bg-zinc-900/60"
                    >
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeStatsBagan === 1
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchStatsBagan(1)"
                        >
                            Bagan 1
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeStatsBagan === 2
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchStatsBagan(2)"
                        >
                            Bagan 2
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeStatsBagan === 3
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchStatsBagan(3)"
                        >
                            Bagan 3
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeStatsBagan === 4
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchStatsBagan(4)"
                        >
                            Bagan 4
                        </button>
                    </div>

                    <!-- Modal Body: Single Bagan Inputs + Live Preview -->
                    <div class="space-y-4 p-6">
                        <!-- Bagan 1 Fields -->
                        <div v-if="activeStatsBagan === 1" class="space-y-3">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Nilai / Angka (Contoh: 1.240+)
                                </label>
                                <input
                                    v-model="statsQuickForm.stat_verified_wargi"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="1.240+"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Keterangan
                                </label>
                                <input
                                    v-model="statsQuickForm.stat_members_label"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Anggota Keluarga"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                        </div>

                        <!-- Bagan 2 Fields -->
                        <div
                            v-else-if="activeStatsBagan === 2"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Nilai / Persentase (Contoh: 98%)
                                </label>
                                <input
                                    v-model="
                                        statsQuickForm.stat_records_percent
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="98%"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Keterangan
                                </label>
                                <input
                                    v-model="statsQuickForm.stat_records_label"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Data Terverifikasi"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                        </div>

                        <!-- Bagan 3 Fields -->
                        <div
                            v-else-if="activeStatsBagan === 3"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Nilai / Angka (Contoh: 14)
                                </label>
                                <input
                                    v-model="
                                        statsQuickForm.stat_generations_count
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="14"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Keterangan
                                </label>
                                <input
                                    v-model="
                                        statsQuickForm.stat_generations_label
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tingkatan Generasi"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                        </div>

                        <!-- Bagan 4 Fields -->
                        <div
                            v-else-if="activeStatsBagan === 4"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Nilai / Angka (Contoh: 1920)
                                </label>
                                <input
                                    v-model="statsQuickForm.stat_branches_count"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="1920"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Keterangan
                                </label>
                                <input
                                    v-model="statsQuickForm.stat_branches_label"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tahun Pendirian Bersejarah"
                                    @input="updateStatsQuickForm"
                                />
                            </div>
                        </div>

                        <!-- Live Card Preview -->
                        <div class="mt-4">
                            <span
                                class="text-[10.5px] font-bold uppercase tracking-wider text-zinc-400"
                            >
                                Pratinjau Tampilan Bagan:
                            </span>
                            <div
                                class="mt-2 rounded-2xl border border-zinc-200 bg-zinc-50/70 p-4 text-center dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <div
                                    class="text-2xl font-black text-[#1B4D20] dark:text-[#F5B800]"
                                >
                                    {{
                                        activeStatsBagan === 1
                                            ? statsQuickForm.stat_verified_wargi ||
                                              '1.240+'
                                            : activeStatsBagan === 2
                                              ? statsQuickForm.stat_records_percent ||
                                                '100%'
                                              : activeStatsBagan === 3
                                                ? statsQuickForm.stat_generations_count ||
                                                  '14'
                                                : statsQuickForm.stat_branches_count ||
                                                  '1920'
                                    }}
                                </div>
                                <div
                                    class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                                >
                                    {{
                                        activeStatsBagan === 1
                                            ? statsQuickForm.stat_members_label ||
                                              'Anggota Keluarga'
                                            : activeStatsBagan === 2
                                              ? statsQuickForm.stat_records_label ||
                                                'Data Terverifikasi'
                                              : activeStatsBagan === 3
                                                ? statsQuickForm.stat_generations_label ||
                                                  'Tingkatan Generasi'
                                                : statsQuickForm.stat_branches_label ||
                                                  'Tahun Pendirian Bersejarah'
                                    }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div
                        class="flex items-center justify-between border-t border-zinc-200 bg-zinc-50/60 px-6 py-3.5 dark:border-zinc-800 dark:bg-zinc-900/60"
                    >
                        <div class="flex items-center gap-2">
                            <button
                                v-if="activeStatsBagan > 1"
                                type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="
                                    switchStatsBagan(
                                        (activeStatsBagan - 1) as 1 | 2 | 3 | 4,
                                    )
                                "
                            >
                                ← Bagan Sebelumnya
                            </button>
                            <button
                                v-if="activeStatsBagan < 4"
                                type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="
                                    switchStatsBagan(
                                        (activeStatsBagan + 1) as 1 | 2 | 3 | 4,
                                    )
                                "
                            >
                                Bagan Selanjutnya →
                            </button>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="showStatsQuickEdit = false"
                        >
                            Selesai
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- LOWER SECTIONS (HANYA MUNCUL KETIKA DI-SCROLL KE BAWAH)        -->
        <!-- ============================================================== -->
        <div
            class="relative mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 2xl:max-w-[1680px] 2xl:px-10"
        >
            <!-- ============================================================== -->
            <!-- SECTION 2: EDITORIAL INTRO ("Turn your Ideas into Reality")   -->
            <!-- ============================================================== -->
            <section id="about-kws" class="py-16 sm:py-20 lg:py-24">
                <div class="grid items-center gap-6 lg:grid-cols-12 lg:gap-10">
                    <div
                        class="relative lg:col-span-5"
                        :class="[
                            isCustomizer
                                ? 'group cursor-pointer rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-3.5 transition hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : '',
                        ]"
                        @click="notifyCustomizer('intro_title')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="pointer-events-none absolute -top-3 right-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 shadow-md ring-1 ring-white/50 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Judul & Aksen
                        </span>
                        <h2
                            class="text-2xl font-extrabold leading-tight tracking-tight text-[#1B4D20] dark:text-[#52c25e] sm:text-3xl lg:text-4xl"
                        >
                            {{
                                getSetting(
                                    'intro_title',
                                    'Menjaga dan Menguatkan Silaturahmi',
                                )
                            }}
                            <template
                                v-if="
                                    getSetting(
                                        'intro_title_sub',
                                        'melalui Ikatan',
                                    )
                                "
                            >
                                <br />
                                {{
                                    getSetting(
                                        'intro_title_sub',
                                        'melalui Ikatan',
                                    )
                                }}
                            </template>
                            <span
                                v-if="
                                    getSetting(
                                        'intro_title_accent',
                                        'Silsilah Keluarga',
                                    )
                                "
                                class="ml-1 text-[#B48200] dark:text-[#F5B800]"
                            >
                                {{
                                    getSetting(
                                        'intro_title_accent',
                                        'Silsilah Keluarga',
                                    )
                                }}
                            </span>
                        </h2>
                    </div>
                    <div
                        class="relative lg:col-span-7"
                        :class="[
                            isCustomizer
                                ? 'group cursor-pointer rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-3.5 transition hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : '',
                        ]"
                        @click="notifyCustomizer('intro_desc')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="pointer-events-none absolute -top-3 right-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 shadow-md ring-1 ring-white/50 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Deskripsi Editorial
                        </span>
                        <div
                            class="prose dark:prose-invert max-w-none text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm lg:text-base"
                            v-html="
                                formatIntroDescription(
                                    getSetting(
                                        'intro_description',
                                        defaultIntroDesc,
                                    ),
                                )
                            "
                        />
                    </div>
                </div>

                <!-- 3 Feature Highlight Cards (Dual Theme Responsive Cards - 1080p Standard) -->
                <div class="mt-8 grid gap-4 sm:grid-cols-3 sm:gap-5">
                    <!-- Kartu 1: Struktur Silsilah -->
                    <div
                        class="group relative flex flex-col items-center rounded-3xl p-5 text-center shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:shadow-md sm:p-6"
                        :class="[
                            isCustomizer
                                ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : 'border border-zinc-200/90 bg-white/90 hover:border-[#1B4D20]/60 dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900',
                        ]"
                        @click="notifyCustomizer('intro_card1')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="pointer-events-none absolute -top-3 right-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 shadow-md ring-1 ring-white/50 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Kartu 1
                        </span>
                        <div
                            class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] transition-transform duration-300 group-hover:scale-110 dark:bg-[#1B4D20]/30 dark:text-[#52c25e]"
                        >
                            <img
                                v-if="
                                    isCustomImage(
                                        getSetting('intro_card1_icon', 'tree'),
                                    )
                                "
                                :src="getSetting('intro_card1_icon', 'tree')"
                                class="h-6 w-6 object-contain"
                                alt="Icon"
                            />
                            <component
                                :is="
                                    getIntroIcon(
                                        getSetting('intro_card1_icon', 'tree'),
                                    )
                                "
                                v-else
                                class="h-5 w-5"
                            />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            {{
                                getSetting(
                                    'intro_card1_title',
                                    'Struktur Silsilah Terorganisir',
                                )
                            }}
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'intro_card1_desc',
                                    'Navigasi vertikal mempermudah melihat jalur keturunan setiap anggota keluarga, fitur rinci ini tidak terbuka untuk umum namun hanya bisa dilihat oleh perwakilan keluarga yang terdaftar.',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Kartu 2: Arsip Kisah dan Cerita -->
                    <div
                        class="group relative flex flex-col items-center rounded-3xl p-5 text-center shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:shadow-md sm:p-6"
                        :class="[
                            isCustomizer
                                ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : 'border border-zinc-200/90 bg-white/90 hover:border-[#F5B800]/60 dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900',
                        ]"
                        @click="notifyCustomizer('intro_card2')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="pointer-events-none absolute -top-3 right-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 shadow-md ring-1 ring-white/50 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Kartu 2
                        </span>
                        <div
                            class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-2xl bg-[#F5B800]/15 text-[#b88a00] transition-transform duration-300 group-hover:scale-110 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                        >
                            <img
                                v-if="
                                    isCustomImage(
                                        getSetting('intro_card2_icon', 'book'),
                                    )
                                "
                                :src="getSetting('intro_card2_icon', 'book')"
                                class="h-6 w-6 object-contain"
                                alt="Icon"
                            />
                            <component
                                :is="
                                    getIntroIcon(
                                        getSetting('intro_card2_icon', 'book'),
                                    )
                                "
                                v-else
                                class="h-5 w-5"
                            />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            {{
                                getSetting(
                                    'intro_card2_title',
                                    'Arsip Kisah dan Cerita',
                                )
                            }}
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'intro_card2_desc',
                                    'Simpan memori dan kenangan yang indah dari setiap keluarga melalui catatan kisah dan cerita perjuangan keluarga besar sukapura',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Kartu 3: Ruang Silaturahmi Digital -->
                    <div
                        class="group relative flex flex-col items-center rounded-3xl p-5 text-center shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:shadow-md sm:p-6"
                        :class="[
                            isCustomizer
                                ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : 'border border-zinc-200/90 bg-white/90 hover:border-[#1B4D20]/60 dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900',
                        ]"
                        @click="notifyCustomizer('intro_card3')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="pointer-events-none absolute -top-3 right-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 shadow-md ring-1 ring-white/50 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Kartu 3
                        </span>
                        <div
                            class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] transition-transform duration-300 group-hover:scale-110 dark:bg-[#1B4D20]/30 dark:text-[#52c25e]"
                        >
                            <img
                                v-if="
                                    isCustomImage(
                                        getSetting('intro_card3_icon', 'users'),
                                    )
                                "
                                :src="getSetting('intro_card3_icon', 'users')"
                                class="h-6 w-6 object-contain"
                                alt="Icon"
                            />
                            <component
                                :is="
                                    getIntroIcon(
                                        getSetting('intro_card3_icon', 'users'),
                                    )
                                "
                                v-else
                                class="h-5 w-5"
                            />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            {{
                                getSetting(
                                    'intro_card3_title',
                                    'Ruang Silaturahmi Digital',
                                )
                            }}
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'intro_card3_desc',
                                    'Memudahkan anggota keluarga terhubung dan saling mengenal antar keluarga dalam satu garis keturunan',
                                )
                            }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 3: POHON SILSILAH KELUARGA (Interactive Visualizer)   -->
            <!-- ============================================================== -->
            <section
                id="pohon-keluarga"
                class="relative pb-12 sm:pb-16 lg:pb-20"
            >
                <!-- Dual Theme Container Card (1080p Standard) -->
                <div
                    class="rounded-[2rem] border border-zinc-200 bg-white p-6 text-zinc-900 shadow-xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-950/95 dark:text-white dark:shadow-2xl sm:rounded-[2.5rem] sm:p-8 lg:p-10"
                    style="
                        background-image:
                            linear-gradient(
                                to right,
                                rgba(150, 150, 150, 0.07) 1px,
                                transparent 1px
                            ),
                            linear-gradient(
                                to bottom,
                                rgba(150, 150, 150, 0.07) 1px,
                                transparent 1px
                            );
                        background-size: 32px 32px;
                    "
                >
                    <!-- Header -->
                    <div
                        class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-5 dark:border-zinc-800 sm:flex-row sm:items-end sm:pb-6"
                    >
                        <div
                            :class="[
                                isCustomizer
                                    ? 'group relative cursor-pointer rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-3 transition hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : '',
                            ]"
                            @click="notifyCustomizer('tree_header')"
                        >
                            <span
                                v-if="isCustomizer"
                                class="pointer-events-none absolute -top-3 right-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 shadow-md ring-1 ring-white/50 transition-all duration-200 hover:scale-105 group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                <Pencil class="h-2.5 w-2.5" />
                                Edit Header Silsilah
                            </span>
                            <span
                                class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#52c25e]"
                                >{{
                                    getSetting('tree_badge', 'DIAGRAM SILSILAH')
                                }}</span
                            >
                            <h2
                                class="text-2xl font-extrabold tracking-tight text-[#1B4D20] dark:text-[#52c25e] sm:text-3xl lg:text-4xl"
                            >
                                {{
                                    getSetting(
                                        'tree_title',
                                        'POHON SILSILAH KELUARGA',
                                    )
                                }}
                            </h2>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm"
                            >
                                {{
                                    getSetting(
                                        'tree_subtitle',
                                        'Klik pada salah satu kotak anggota keluarga untuk melihat garis keturunan rinci serta biodata lengkap (Fitur ini tidak tersedia publik namun dapat diakses oleh keluarga yang terdaftar)',
                                    )
                                }}
                            </p>
                        </div>
                    </div>

                    <!-- Guide Instructions Card -->
                    <div
                        class="mt-5 rounded-2xl border border-[#1B4D20]/20 bg-[#EEF3EE]/80 p-4 dark:border-zinc-800 dark:bg-zinc-900/70 sm:p-5"
                    >
                        <!-- Header / Judul Panduan (Individually Editable) -->
                        <div
                            class="relative flex items-center justify-between transition-all"
                            :class="
                                isCustomizer
                                    ? 'group/guide-hdr cursor-pointer rounded-xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 p-2.5 hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : ''
                            "
                            @click="
                                isCustomizer
                                    ? openTreeGuideQuickEdit('title')
                                    : null
                            "
                        >
                            <div
                                class="flex items-center gap-2 text-xs font-bold text-[#1B4D20] dark:text-[#52c25e] sm:text-sm"
                            >
                                <Info class="h-4 w-4 text-[#F5B800]" />
                                <span>{{
                                    getSetting(
                                        'tree_guide_title',
                                        'Panduan Membaca Pohon Silsilah',
                                    )
                                }}</span>
                            </div>
                            <button
                                v-if="isCustomizer"
                                type="button"
                                class="shadow-xs pointer-events-none inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[9px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/guide-hdr:pointer-events-auto group-hover/guide-hdr:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                title="Edit Judul Panduan"
                                @click.stop="openTreeGuideQuickEdit('title')"
                            >
                                <Pencil class="h-2 w-2" />
                                <span>Edit Judul</span>
                            </button>
                        </div>

                        <!-- 4 Step Cards Grid (Individually Editable with Dashed Borders) -->
                        <div
                            class="mt-3 grid gap-3 text-xs sm:grid-cols-4 sm:gap-4"
                        >
                            <!-- Bagian 1: Arah Vertikal -->
                            <div
                                class="relative rounded-xl p-3 transition-all"
                                :class="
                                    isCustomizer
                                        ? 'group/step1 cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                        : 'shadow-xs border border-zinc-100 bg-white dark:border-zinc-800 dark:bg-zinc-900/90'
                                "
                                @click="
                                    isCustomizer
                                        ? openTreeGuideQuickEdit('step1')
                                        : null
                                "
                            >
                                <button
                                    v-if="isCustomizer"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute -top-2.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/step1:pointer-events-auto group-hover/step1:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Bagian 1"
                                    @click.stop="
                                        openTreeGuideQuickEdit('step1')
                                    "
                                >
                                    <Pencil class="h-2 w-2" />
                                    <span>Edit Bagian 1</span>
                                </button>
                                <strong
                                    class="text-zinc-800 dark:text-zinc-200"
                                    >{{
                                        getSetting(
                                            'tree_step1_label',
                                            'Arah Vertikal :',
                                        )
                                    }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{
                                        getSetting(
                                            'tree_step1_desc',
                                            'Generasi awal ditempatkan paling atas, garis anak atau keturunan digambarkan dengan panah dibawahnya.',
                                        )
                                    }}
                                </p>
                            </div>

                            <!-- Bagian 2: Kotak Simbol -->
                            <div
                                class="relative rounded-xl p-3 transition-all"
                                :class="
                                    isCustomizer
                                        ? 'group/step2 cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                        : 'shadow-xs border border-zinc-100 bg-white dark:border-zinc-800 dark:bg-zinc-900/90'
                                "
                                @click="
                                    isCustomizer
                                        ? openTreeGuideQuickEdit('step2')
                                        : null
                                "
                            >
                                <button
                                    v-if="isCustomizer"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute -top-2.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/step2:pointer-events-auto group-hover/step2:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Bagian 2"
                                    @click.stop="
                                        openTreeGuideQuickEdit('step2')
                                    "
                                >
                                    <Pencil class="h-2 w-2" />
                                    <span>Edit Bagian 2</span>
                                </button>
                                <strong
                                    class="text-zinc-800 dark:text-zinc-200"
                                    >{{
                                        getSetting(
                                            'tree_step2_label',
                                            'Kotak Simbol :',
                                        )
                                    }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{
                                        getSetting(
                                            'tree_step2_desc',
                                            'Simbol Orang tua digambarkan dengan Kotak Biru simbol ayah kandung dan Kotak Merah Simbol Ibu kandung.',
                                        )
                                    }}
                                </p>
                            </div>

                            <!-- Bagian 3: Garis Keturunan -->
                            <div
                                class="relative rounded-xl p-3 transition-all"
                                :class="
                                    isCustomizer
                                        ? 'group/step3 cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                        : 'shadow-xs border border-zinc-100 bg-white dark:border-zinc-800 dark:bg-zinc-900/90'
                                "
                                @click="
                                    isCustomizer
                                        ? openTreeGuideQuickEdit('step3')
                                        : null
                                "
                            >
                                <button
                                    v-if="isCustomizer"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute -top-2.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/step3:pointer-events-auto group-hover/step3:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Bagian 3"
                                    @click.stop="
                                        openTreeGuideQuickEdit('step3')
                                    "
                                >
                                    <Pencil class="h-2 w-2" />
                                    <span>Edit Bagian 3</span>
                                </button>
                                <strong
                                    class="text-zinc-800 dark:text-zinc-200"
                                    >{{
                                        getSetting(
                                            'tree_step3_label',
                                            'Garis Keturunan :',
                                        )
                                    }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{
                                        getSetting(
                                            'tree_step3_desc',
                                            'Garis Keturunan langsung dari orang tua kandung digambarkan dengan garis tebal berwarna biru gelap.',
                                        )
                                    }}
                                </p>
                            </div>

                            <!-- Bagian 4: Klik Kartu -->
                            <div
                                class="relative rounded-xl p-3 transition-all"
                                :class="
                                    isCustomizer
                                        ? 'group/step4 cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                        : 'shadow-xs border border-zinc-100 bg-white dark:border-zinc-800 dark:bg-zinc-900/90'
                                "
                                @click="
                                    isCustomizer
                                        ? openTreeGuideQuickEdit('step4')
                                        : null
                                "
                            >
                                <button
                                    v-if="isCustomizer"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute -top-2.5 right-2 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8.5px] font-bold text-white opacity-0 transition-all duration-200 hover:scale-105 group-hover/step4:pointer-events-auto group-hover/step4:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Bagian 4"
                                    @click.stop="
                                        openTreeGuideQuickEdit('step4')
                                    "
                                >
                                    <Pencil class="h-2 w-2" />
                                    <span>Edit Bagian 4</span>
                                </button>
                                <strong
                                    class="text-zinc-800 dark:text-zinc-200"
                                    >{{
                                        getSetting(
                                            'tree_step4_label',
                                            'Klik Kartu :',
                                        )
                                    }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{
                                        getSetting(
                                            'tree_step4_desc',
                                            'Klik Kotak pada nama keturunan Inti, kemudian masukan id keanggotaan KWS untuk memperoleh riwayat silsilah.',
                                        )
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- DRAW.IO INTERACTIVE FAMILY TREE CANVAS -->
                    <div v-if="displayTree" class="my-8">
                        <FamilyTreeDrawio
                            :initial-tree="displayTree"
                            :custom-nodes-data="parsedCustomNodes"
                            :node-positions-data="parsedNodePositions"
                            :can-edit="isCustomizer"
                            :can-edit-photo="canEditTreePhoto"
                            :is-customizer="isCustomizer"
                            :uploading-member-id="uploadingMemberId"
                            @select-member="openMemberDetail"
                            @upload-photo="handleMemberPhotoUpload"
                            @update-node="handleTreeNodeUpdate"
                            @update-custom-nodes="handleCustomNodesUpdate"
                            @update-node-positions="handleNodePositionsUpdate"
                            @focus-node="handleFocusTreeNode"
                        />
                    </div>

                    <!-- EMPTY STATE ALTERNATIVE -->
                    <div
                        v-else
                        class="my-8 flex min-h-[300px] flex-col items-center justify-center rounded-3xl border-2 border-dashed border-zinc-200 bg-zinc-50/50 p-8 text-center dark:border-zinc-800 dark:bg-zinc-900/30"
                    >
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-zinc-100 text-zinc-400 dark:bg-zinc-800 dark:text-zinc-400"
                        >
                            <Users class="h-7 w-7" />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-zinc-800 dark:text-zinc-200"
                        >
                            {{
                                getSetting(
                                    'tree_empty_title',
                                    'Belum ada data anggota keluarga yang aktif.',
                                )
                            }}
                        </h3>
                        <p
                            class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            {{
                                getSetting(
                                    'tree_empty_subtitle',
                                    'Silakan hubungi administrator untuk pembaharuan data silsilah.',
                                )
                            }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- TREE GUIDE (PANDUAN DIAGRAM) QUICK EDIT MODAL IN BUILDER -->
            <!-- ========================================== -->
            <div
                v-if="isCustomizer && showTreeGuideQuickEdit"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
                @click.self="showTreeGuideQuickEdit = false"
            >
                <div
                    class="w-full max-w-lg overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                            >
                                <Info
                                    v-if="activeTreeGuideTab === 'title'"
                                    class="h-5 w-5"
                                />
                                <Layers
                                    v-else-if="activeTreeGuideTab === 'step1'"
                                    class="h-5 w-5"
                                />
                                <Network
                                    v-else-if="activeTreeGuideTab === 'step2'"
                                    class="h-5 w-5"
                                />
                                <Layers
                                    v-else-if="activeTreeGuideTab === 'step3'"
                                    class="h-5 w-5"
                                />
                                <CheckCircle2 v-else class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Edit
                                    {{
                                        activeTreeGuideTab === 'title'
                                            ? 'Judul Panduan'
                                            : activeTreeGuideTab === 'step1'
                                              ? 'Bagian 1: Arah Vertikal'
                                              : activeTreeGuideTab === 'step2'
                                                ? 'Bagian 2: Garis Keturunan'
                                                : activeTreeGuideTab === 'step3'
                                                  ? 'Bagian 3: Tingkat Generasi'
                                                  : 'Bagian 4: Klik Kartu'
                                    }}
                                </h3>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan langsung tersinkronisasi ke
                                    halaman pratinjau dan editor.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            @click="showTreeGuideQuickEdit = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Tabs Selector -->
                    <div
                        class="flex border-b border-zinc-200 bg-zinc-50/60 p-2 dark:border-zinc-800 dark:bg-zinc-900/60"
                    >
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeTreeGuideTab === 'title'
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchTreeGuideTab('title')"
                        >
                            Judul
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeTreeGuideTab === 'step1'
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchTreeGuideTab('step1')"
                        >
                            Bagian 1
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeTreeGuideTab === 'step2'
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchTreeGuideTab('step2')"
                        >
                            Bagian 2
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeTreeGuideTab === 'step3'
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchTreeGuideTab('step3')"
                        >
                            Bagian 3
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl py-1.5 text-center text-xs font-bold transition"
                            :class="
                                activeTreeGuideTab === 'step4'
                                    ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                            "
                            @click="switchTreeGuideTab('step4')"
                        >
                            Bagian 4
                        </button>
                    </div>

                    <!-- Modal Body Form Inputs -->
                    <div class="space-y-4 p-6">
                        <!-- Judul Panduan Fields -->
                        <div
                            v-if="activeTreeGuideTab === 'title'"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Judul Panduan Diagram
                                </label>
                                <input
                                    v-model="
                                        treeGuideQuickForm.tree_guide_title
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Panduan Membaca Diagram"
                                    @input="updateTreeGuideQuickForm"
                                />
                            </div>
                        </div>

                        <!-- Bagian 1 Fields -->
                        <div
                            v-else-if="activeTreeGuideTab === 'step1'"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Bagian 1
                                </label>
                                <input
                                    v-model="
                                        treeGuideQuickForm.tree_step1_label
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="1. Arah Vertikal:"
                                    @input="updateTreeGuideQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Deskripsi / Penjelasan
                                </label>
                                <textarea
                                    v-model="treeGuideQuickForm.tree_step1_desc"
                                    rows="2"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Generasi pendiri di paling atas, garis anak menurun ke bawah."
                                    @input="updateTreeGuideQuickForm"
                                ></textarea>
                            </div>
                        </div>

                        <!-- Bagian 2 Fields -->
                        <div
                            v-else-if="activeTreeGuideTab === 'step2'"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Bagian 2
                                </label>
                                <input
                                    v-model="
                                        treeGuideQuickForm.tree_step2_label
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="2. Garis Keturunan:"
                                    @input="updateTreeGuideQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Deskripsi / Penjelasan
                                </label>
                                <textarea
                                    v-model="treeGuideQuickForm.tree_step2_desc"
                                    rows="2"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Menghubungkan orang tua dengan anak kandungnya."
                                    @input="updateTreeGuideQuickForm"
                                ></textarea>
                            </div>
                        </div>

                        <!-- Bagian 3 Fields -->
                        <div
                            v-else-if="activeTreeGuideTab === 'step3'"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Bagian 3
                                </label>
                                <input
                                    v-model="
                                        treeGuideQuickForm.tree_step3_label
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="3. Tingkat Generasi:"
                                    @input="updateTreeGuideQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Deskripsi / Penjelasan
                                </label>
                                <textarea
                                    v-model="treeGuideQuickForm.tree_step3_desc"
                                    rows="2"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Setiap baris mengelompokkan generasi keturunan yang setara."
                                    @input="updateTreeGuideQuickForm"
                                ></textarea>
                            </div>
                        </div>

                        <!-- Bagian 4 Fields -->
                        <div
                            v-else-if="activeTreeGuideTab === 'step4'"
                            class="space-y-3"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Label Bagian 4
                                </label>
                                <input
                                    v-model="
                                        treeGuideQuickForm.tree_step4_label
                                    "
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="4. Klik Kartu:"
                                    @input="updateTreeGuideQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Deskripsi / Penjelasan
                                </label>
                                <textarea
                                    v-model="treeGuideQuickForm.tree_step4_desc"
                                    rows="2"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Klik kotak nama untuk membuka rincian riwayat lengkap."
                                    @input="updateTreeGuideQuickForm"
                                ></textarea>
                            </div>
                        </div>

                        <!-- Live Card Preview Box -->
                        <div
                            class="mt-4 rounded-2xl border border-dashed border-[#1B4D20]/40 bg-[#EEF3EE]/60 p-4 dark:border-zinc-700 dark:bg-zinc-800/60"
                        >
                            <span
                                class="text-[10px] font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#52c25e]"
                            >
                                Pratinjau Tampilan Langsung:
                            </span>
                            <div
                                v-if="activeTreeGuideTab === 'title'"
                                class="mt-2 flex items-center gap-2 text-xs font-bold text-[#1B4D20] dark:text-[#52c25e]"
                            >
                                <Info class="h-4 w-4 text-[#F5B800]" />
                                <span>{{
                                    treeGuideQuickForm.tree_guide_title ||
                                    'Panduan Membaca Diagram'
                                }}</span>
                            </div>
                            <div
                                v-else
                                class="mt-2 rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900"
                            >
                                <strong
                                    class="text-xs text-zinc-800 dark:text-zinc-200"
                                >
                                    {{
                                        activeTreeGuideTab === 'step1'
                                            ? treeGuideQuickForm.tree_step1_label ||
                                              '1. Arah Vertikal:'
                                            : activeTreeGuideTab === 'step2'
                                              ? treeGuideQuickForm.tree_step2_label ||
                                                '2. Garis Keturunan:'
                                              : activeTreeGuideTab === 'step3'
                                                ? treeGuideQuickForm.tree_step3_label ||
                                                  '3. Tingkat Generasi:'
                                                : treeGuideQuickForm.tree_step4_label ||
                                                  '4. Klik Kartu:'
                                    }}
                                </strong>
                                <p
                                    class="mt-1 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{
                                        activeTreeGuideTab === 'step1'
                                            ? treeGuideQuickForm.tree_step1_desc ||
                                              'Generasi pendiri di paling atas, garis anak menurun ke bawah.'
                                            : activeTreeGuideTab === 'step2'
                                              ? treeGuideQuickForm.tree_step2_desc ||
                                                'Menghubungkan orang tua dengan anak kandungnya.'
                                              : activeTreeGuideTab === 'step3'
                                                ? treeGuideQuickForm.tree_step3_desc ||
                                                  'Setiap baris mengelompokkan generasi keturunan yang setara.'
                                                : treeGuideQuickForm.tree_step4_desc ||
                                                  'Klik kotak nama untuk membuka rincian riwayat lengkap.'
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div
                        class="flex items-center justify-between border-t border-zinc-200 bg-zinc-50/60 px-6 py-3.5 dark:border-zinc-800 dark:bg-zinc-900/60"
                    >
                        <div class="flex items-center gap-2">
                            <button
                                v-if="activeTreeGuideTab !== 'title'"
                                type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="
                                    switchTreeGuideTab(
                                        activeTreeGuideTab === 'step4'
                                            ? 'step3'
                                            : activeTreeGuideTab === 'step3'
                                              ? 'step2'
                                              : activeTreeGuideTab === 'step2'
                                                ? 'step1'
                                                : 'title',
                                    )
                                "
                            >
                                ← Bagian Sebelumnya
                            </button>
                            <button
                                v-if="activeTreeGuideTab !== 'step4'"
                                type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="
                                    switchTreeGuideTab(
                                        activeTreeGuideTab === 'title'
                                            ? 'step1'
                                            : activeTreeGuideTab === 'step1'
                                              ? 'step2'
                                              : activeTreeGuideTab === 'step2'
                                                ? 'step3'
                                                : 'step4',
                                    )
                                "
                            >
                                Bagian Selanjutnya →
                            </button>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="showTreeGuideQuickEdit = false"
                        >
                            Selesai
                        </button>
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION 4: FAQ & CONTACT SECTION ("Bring Your Vision to Life") -->
            <!-- ============================================================== -->
            <section id="faq-section" class="py-12 sm:py-16 lg:py-20">
                <!-- Section Header Row -->
                <div
                    class="relative mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                    :class="[
                        isCustomizer
                            ? 'group/faq-hdr rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 transition hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                            : '',
                    ]"
                >
                    <!-- In Customizer Mode: Pill Badge to Edit Header -->
                    <button
                        v-if="isCustomizer"
                        type="button"
                        class="pointer-events-none absolute -top-3.5 left-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover/faq-hdr:pointer-events-auto group-hover/faq-hdr:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        @click="openFaqQuickEdit('faq_title')"
                    >
                        <Pencil class="h-3 w-3" />
                        <span>Edit Header FAQ</span>
                    </button>

                    <div
                        :class="isCustomizer ? 'cursor-pointer' : ''"
                        @click="
                            isCustomizer ? openFaqQuickEdit('faq_title') : null
                        "
                    >
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#52c25e]"
                        >
                            {{ getSetting('faq_badge', 'Tanya Jawab') }}
                        </span>
                        <h2
                            class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B4D20] dark:text-[#52c25e] sm:text-3xl lg:text-4xl"
                        >
                            {{
                                getSetting(
                                    'faq_title',
                                    'Pertanyaan yang Sering Diajukan',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 max-w-2xl text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'faq_description',
                                    'Temukan jawaban seputar pendaftaran anggota keluarga, penelusuran garis keturunan, dan privasi data silsilah KWS.',
                                )
                            }}
                        </p>
                    </div>

                    <a
                        :href="getSetting('faq_btn_url', '/faq')"
                        class="inline-flex flex-shrink-0 items-center gap-2 rounded-full px-5 py-2.5 text-xs font-bold shadow-sm transition sm:text-sm"
                        :class="
                            isCustomizer
                                ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 text-[#1B4D20] hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/40 dark:text-[#52c25e]'
                                : 'border border-zinc-200 bg-white text-zinc-800 hover:border-[#1B4D20] hover:bg-[#1B4D20] hover:text-[#F5B800] dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:border-[#F5B800] dark:hover:bg-[#F5B800] dark:hover:text-[#1B4D20]'
                        "
                        @click="
                            isCustomizer
                                ? (openFaqQuickEdit('faq_btn_text'),
                                  $event.preventDefault())
                                : null
                        "
                    >
                        <span>{{
                            getSetting(
                                'faq_btn_text',
                                'Lihat Semua Tanya Jawab (FAQ) Lengkap',
                            )
                        }}</span>
                        <ArrowRight class="h-3.5 w-3.5" />
                    </a>
                </div>

                <!-- 2-Column Balanced Grid: Left FAQ Cards & Right Call to Action Card -->
                <div
                    class="grid items-start gap-6 lg:grid-cols-12 lg:items-stretch lg:gap-8"
                >
                    <!-- Left: FAQ Accordion Cards -->
                    <div
                        class="relative flex h-full flex-col justify-between space-y-3 lg:col-span-7"
                    >
                        <!-- In Customizer Mode: Pill bar to manage Master FAQ -->
                        <div
                            v-if="isCustomizer"
                            class="mb-1 flex items-center justify-between rounded-2xl border border-dashed border-[#1B4D20]/40 bg-[#EEF3EE]/60 px-4 py-2.5 text-xs font-bold text-[#1B4D20] dark:border-[#52c25e]/40 dark:bg-zinc-800/80 dark:text-[#52c25e]"
                        >
                            <span class="flex items-center gap-2">
                                <HelpCircle class="h-4 w-4" />
                                <span
                                    >Pratinjau {{ faqs.length }} Tanya Jawab
                                    Teratas</span
                                >
                            </span>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    class="shadow-xs inline-flex items-center gap-1 rounded-lg bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="openFaqQuickEdit('faq_title')"
                                >
                                    <Pencil class="h-3 w-3" />
                                    <span>Edit Header</span>
                                </button>
                                <a
                                    href="/superadmin/faq"
                                    target="_blank"
                                    class="shadow-xs inline-flex items-center gap-1 rounded-lg border border-[#1B4D20]/30 bg-white px-3 py-1 text-[11px] font-bold text-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                    <span>Master FAQ</span>
                                </a>
                            </div>
                        </div>

                        <div
                            v-for="(faq, index) in faqs"
                            :key="index"
                            class="group/faq-item relative overflow-hidden rounded-2xl border shadow-sm transition-all duration-300"
                            :class="[
                                isCustomizer
                                    ? 'border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : openFaqIndex === index
                                      ? 'border-[#1B4D20]/40 bg-white shadow-md dark:border-[#52c25e]/40 dark:bg-zinc-900'
                                      : 'border-zinc-200 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900/70 dark:hover:border-zinc-700',
                            ]"
                        >
                            <button
                                type="button"
                                class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left font-bold text-zinc-900 transition hover:bg-zinc-50 dark:text-white dark:hover:bg-zinc-800/50"
                                :aria-expanded="openFaqIndex === index"
                                @click="toggleFaq(index)"
                            >
                                <div
                                    class="flex min-w-0 flex-1 items-center gap-2.5"
                                >
                                    <span
                                        v-if="isCustomizer"
                                        class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#1B4D20]/10 text-[10px] font-black text-[#1B4D20] dark:bg-[#52c25e]/20 dark:text-[#52c25e]"
                                    >
                                        {{ index + 1 }}
                                    </span>
                                    <span
                                        class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                    >
                                        {{ getFaqQuestion(index, faq.q) }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button
                                        v-if="isCustomizer"
                                        type="button"
                                        class="shadow-xs inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                        title="Sunting butir FAQ ini"
                                        @click.stop="
                                            openFaqQuickEditItem(index)
                                        "
                                    >
                                        <Pencil class="h-3 w-3" />
                                        <span>Edit Butir #{{ index + 1 }}</span>
                                    </button>
                                    <ChevronDown
                                        class="h-4 w-4 flex-shrink-0 text-zinc-400 transition-transform duration-300 ease-in-out"
                                        :class="{
                                            'rotate-180 text-[#1B4D20] dark:text-[#F5B800]':
                                                openFaqIndex === index,
                                        }"
                                    />
                                </div>
                            </button>

                            <!-- Smooth Accordion Animated Collapse / Expand -->
                            <div
                                class="grid transition-all duration-300 ease-in-out"
                                :class="
                                    openFaqIndex === index
                                        ? 'grid-rows-[1fr] opacity-100'
                                        : 'grid-rows-[0fr] opacity-0'
                                "
                            >
                                <div class="overflow-hidden">
                                    <div
                                        class="border-t border-zinc-100 bg-zinc-50/80 px-5 py-3.5 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300 sm:text-sm"
                                    >
                                        {{ getFaqAnswer(index, faq.a) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Call to Action Card (Compact & Sticky at Top) -->
                    <div
                        id="hubungi-kami"
                        class="group/faq-cta relative flex h-full flex-col lg:col-span-5"
                    >
                        <!-- In Customizer Mode: Pill Badge to Edit CTA -->
                        <button
                            v-if="isCustomizer"
                            type="button"
                            class="pointer-events-none absolute -top-3.5 right-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover/faq-cta:pointer-events-auto group-hover/faq-cta:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="openFaqQuickEdit('faq_cta_title')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Kartu Layanan</span>
                        </button>

                        <div
                            class="relative flex h-full flex-col justify-between overflow-hidden rounded-3xl p-6 shadow-xl transition-all duration-300 dark:shadow-2xl sm:p-7"
                            :class="[
                                isCustomizer
                                    ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : 'border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900/90',
                            ]"
                            @click="
                                isCustomizer
                                    ? openFaqQuickEdit('faq_cta_title')
                                    : null
                            "
                        >
                            <!-- Background Accent Glow (Hidden in dark mode for pure dark black) -->
                            <div
                                class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[#1B4D20]/15 blur-2xl dark:hidden"
                            ></div>

                            <div class="text-left">
                                <span
                                    class="inline-block text-xs font-black uppercase tracking-widest text-zinc-950 dark:text-zinc-100"
                                >
                                    {{
                                        getSetting(
                                            'faq_cta_badge',
                                            'Layanan Anggota',
                                        )
                                    }}
                                </span>
                                <h3
                                    class="mt-2.5 text-xl font-extrabold text-zinc-950 dark:text-white sm:text-2xl"
                                >
                                    {{
                                        getSetting(
                                            'faq_cta_title',
                                            'Tambahkan Anggota Keluarga Anda!',
                                        )
                                    }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                                >
                                    {{
                                        getSetting(
                                            'faq_cta_desc',
                                            'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.',
                                        )
                                    }}
                                </p>
                            </div>

                            <!-- Quick Form / Action Trigger -->
                            <div class="mt-6 space-y-3">
                                <a
                                    :href="faqWhatsAppUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#1B4D20] py-3 text-xs font-bold text-[#F5B800] shadow-lg shadow-[#1B4D20]/25 transition hover:bg-[#123616] active:scale-95 sm:text-sm"
                                    @click.stop="
                                        isCustomizer
                                            ? openFaqQuickEdit(
                                                  'faq_cta_btn1_text',
                                              )
                                            : null
                                    "
                                >
                                    <MessageCircle class="h-4 w-4" />
                                    <span>{{
                                        getSetting(
                                            'faq_cta_btn1_text',
                                            'Chat WhatsApp Admin',
                                        )
                                    }}</span>
                                </a>

                                <a
                                    :href="faqEmailUrl"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-zinc-200 bg-zinc-100 py-3 text-xs font-bold text-zinc-800 transition hover:bg-[#EEF3EE] hover:text-[#1B4D20] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                                    @click.stop="
                                        isCustomizer
                                            ? openFaqQuickEdit(
                                                  'faq_cta_btn2_text',
                                              )
                                            : null
                                    "
                                >
                                    <Mail
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span>{{
                                        getSetting(
                                            'faq_cta_btn2_text',
                                            'Kirim Arsip via Email',
                                        )
                                    }}</span>
                                </a>

                                <div
                                    class="flex items-center gap-2 pt-1 text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    <CheckCircle2
                                        class="h-4 w-4 flex-shrink-0 text-emerald-500"
                                    />
                                    <span>{{
                                        getSetting(
                                            'faq_cta_note',
                                            'Verifikasi dilakukan bersama pengurus paguyuban KWS.',
                                        )
                                    }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Quick Edit Modal for FAQ & Layanan Anggota in Live Customizer -->
            <div
                v-if="isCustomizer && showFaqQuickEdit"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
                @click.self="showFaqQuickEdit = false"
            >
                <div
                    class="flex max-h-[90vh] w-full max-w-xl flex-col overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Modal Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                            >
                                <HelpCircle class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Edit Langsung: Tanya Jawab & Layanan Anggota
                                </h3>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan langsung tersinkronisasi ke web
                                    builder dan pratinjau halaman.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            @click="showFaqQuickEdit = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Tabs Switcher -->
                    <div
                        class="flex flex-wrap border-b border-zinc-200 bg-zinc-50 px-4 pt-2.5 dark:border-zinc-800 dark:bg-zinc-950/60 sm:px-6"
                    >
                        <button
                            type="button"
                            class="border-b-2 px-3 py-2 text-xs font-bold transition sm:px-4"
                            :class="
                                faqQuickTab === 'header'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="switchFaqTab('header')"
                        >
                            Header FAQ & Tautan
                        </button>
                        <button
                            type="button"
                            class="border-b-2 px-2.5 py-2 text-xs font-bold transition sm:px-3"
                            :class="
                                faqQuickTab === 'faq1'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="switchFaqTab('faq1')"
                        >
                            Butir #1
                        </button>
                        <button
                            type="button"
                            class="border-b-2 px-2.5 py-2 text-xs font-bold transition sm:px-3"
                            :class="
                                faqQuickTab === 'faq2'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="switchFaqTab('faq2')"
                        >
                            Butir #2
                        </button>
                        <button
                            type="button"
                            class="border-b-2 px-2.5 py-2 text-xs font-bold transition sm:px-3"
                            :class="
                                faqQuickTab === 'faq3'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="switchFaqTab('faq3')"
                        >
                            Butir #3
                        </button>
                        <button
                            type="button"
                            class="border-b-2 px-2.5 py-2 text-xs font-bold transition sm:px-3"
                            :class="
                                faqQuickTab === 'faq4'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="switchFaqTab('faq4')"
                        >
                            Butir #4
                        </button>
                        <button
                            type="button"
                            class="border-b-2 px-2.5 py-2 text-xs font-bold transition sm:px-3"
                            :class="
                                faqQuickTab === 'faq5'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="switchFaqTab('faq5')"
                        >
                            Butir #5
                        </button>
                        <button
                            type="button"
                            class="border-b-2 px-3 py-2 text-xs font-bold transition sm:px-4"
                            :class="
                                faqQuickTab === 'cta'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="switchFaqTab('cta')"
                        >
                            Kartu Layanan
                        </button>
                    </div>

                    <!-- Modal Body (Scrollable) -->
                    <div class="flex-1 space-y-4 overflow-y-auto p-6">
                        <!-- Tab 1: Header FAQ & Tautan -->
                        <div
                            v-show="faqQuickTab === 'header'"
                            class="space-y-4"
                        >
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Badge Atas
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_badge"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Tanya Jawab"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Judul Seksi
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_title"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Pertanyaan yang Sering Diajukan"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Deskripsi Seksi
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_description"
                                    rows="3"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Deskripsi penjelasan seputar tanya jawab..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Teks Tombol Kanan
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_btn_text"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Lihat Semua 20 Tanya Jawab (FAQ) Lengkap"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        URL / Tautan Tombol
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_btn_url"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: /faq"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <div class="flex items-center justify-end pt-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="switchFaqTab('faq1')"
                                >
                                    <span>Lanjut ke Butir #1 →</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tab: Butir FAQ #1 -->
                        <div v-show="faqQuickTab === 'faq1'" class="space-y-4">
                            <div
                                class="flex items-center justify-between rounded-xl border border-emerald-200 bg-[#EEF3EE]/80 px-3.5 py-2.5 dark:border-emerald-800/60 dark:bg-zinc-800/60"
                            >
                                <div>
                                    <div
                                        class="text-xs font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                    >
                                        Sunting Butir FAQ #1
                                    </div>
                                    <p
                                        class="text-[11px] text-zinc-600 dark:text-zinc-400"
                                    >
                                        Pertanyaan dan jawaban pertama pada
                                        deretan FAQ di beranda.
                                    </p>
                                </div>
                                <a
                                    href="/superadmin/faq"
                                    target="_blank"
                                    class="shadow-xs inline-flex items-center gap-1.5 rounded-lg border border-[#1B4D20]/30 bg-white px-2.5 py-1 text-[11px] font-bold text-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                    <span>Master FAQ</span>
                                </a>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Pertanyaan (FAQ #1)
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_item_1_q"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Apa itu platform Silsilah Keluarga KWS?"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Jawaban Lengkap (FAQ #1)
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_item_1_a"
                                    rows="4"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tuliskan jawaban yang informatif..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <!-- Live Preview Card -->
                            <div>
                                <div
                                    class="mb-1 text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                >
                                    Pratinjau Tampilan Kartu:
                                </div>
                                <div
                                    class="overflow-hidden rounded-2xl border border-[#1B4D20]/40 bg-white shadow-sm dark:border-[#52c25e]/40 dark:bg-zinc-900"
                                >
                                    <div
                                        class="flex items-center justify-between px-4 py-3 font-bold text-zinc-900 dark:text-white"
                                    >
                                        <span class="text-xs sm:text-sm">
                                            {{
                                                faqQuickForm.faq_item_1_q ||
                                                'Pertanyaan belum diisi'
                                            }}
                                        </span>
                                        <ChevronDown
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                    </div>
                                    <div
                                        class="border-t border-zinc-100 bg-zinc-50/80 px-4 py-3 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300"
                                    >
                                        {{
                                            faqQuickForm.faq_item_1_a ||
                                            'Jawaban belum diisi'
                                        }}
                                    </div>
                                </div>
                            </div>

                            <!-- Nav buttons -->
                            <div class="flex items-center justify-between pt-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                    @click="switchFaqTab('header')"
                                >
                                    <span>← Ke Header FAQ</span>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="switchFaqTab('faq2')"
                                >
                                    <span>Ke Butir #2 →</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tab: Butir FAQ #2 -->
                        <div v-show="faqQuickTab === 'faq2'" class="space-y-4">
                            <div
                                class="flex items-center justify-between rounded-xl border border-emerald-200 bg-[#EEF3EE]/80 px-3.5 py-2.5 dark:border-emerald-800/60 dark:bg-zinc-800/60"
                            >
                                <div>
                                    <div
                                        class="text-xs font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                    >
                                        Sunting Butir FAQ #2
                                    </div>
                                    <p
                                        class="text-[11px] text-zinc-600 dark:text-zinc-400"
                                    >
                                        Pertanyaan dan jawaban kedua pada
                                        deretan FAQ di beranda.
                                    </p>
                                </div>
                                <a
                                    href="/superadmin/faq"
                                    target="_blank"
                                    class="shadow-xs inline-flex items-center gap-1.5 rounded-lg border border-[#1B4D20]/30 bg-white px-2.5 py-1 text-[11px] font-bold text-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                    <span>Master FAQ</span>
                                </a>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Pertanyaan (FAQ #2)
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_item_2_q"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Siapa saja yang tergolong sebagai Wargi Sukapura?"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Jawaban Lengkap (FAQ #2)
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_item_2_a"
                                    rows="4"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tuliskan jawaban yang informatif..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <!-- Live Preview Card -->
                            <div>
                                <div
                                    class="mb-1 text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                >
                                    Pratinjau Tampilan Kartu:
                                </div>
                                <div
                                    class="overflow-hidden rounded-2xl border border-[#1B4D20]/40 bg-white shadow-sm dark:border-[#52c25e]/40 dark:bg-zinc-900"
                                >
                                    <div
                                        class="flex items-center justify-between px-4 py-3 font-bold text-zinc-900 dark:text-white"
                                    >
                                        <span class="text-xs sm:text-sm">
                                            {{
                                                faqQuickForm.faq_item_2_q ||
                                                'Pertanyaan belum diisi'
                                            }}
                                        </span>
                                        <ChevronDown
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                    </div>
                                    <div
                                        class="border-t border-zinc-100 bg-zinc-50/80 px-4 py-3 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300"
                                    >
                                        {{
                                            faqQuickForm.faq_item_2_a ||
                                            'Jawaban belum diisi'
                                        }}
                                    </div>
                                </div>
                            </div>

                            <!-- Nav buttons -->
                            <div class="flex items-center justify-between pt-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                    @click="switchFaqTab('faq1')"
                                >
                                    <span>← Ke Butir #1</span>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="switchFaqTab('faq3')"
                                >
                                    <span>Ke Butir #3 →</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tab: Butir FAQ #3 -->
                        <div v-show="faqQuickTab === 'faq3'" class="space-y-4">
                            <div
                                class="flex items-center justify-between rounded-xl border border-emerald-200 bg-[#EEF3EE]/80 px-3.5 py-2.5 dark:border-emerald-800/60 dark:bg-zinc-800/60"
                            >
                                <div>
                                    <div
                                        class="text-xs font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                    >
                                        Sunting Butir FAQ #3
                                    </div>
                                    <p
                                        class="text-[11px] text-zinc-600 dark:text-zinc-400"
                                    >
                                        Pertanyaan dan jawaban ketiga pada
                                        deretan FAQ di beranda.
                                    </p>
                                </div>
                                <a
                                    href="/superadmin/faq"
                                    target="_blank"
                                    class="shadow-xs inline-flex items-center gap-1.5 rounded-lg border border-[#1B4D20]/30 bg-white px-2.5 py-1 text-[11px] font-bold text-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                    <span>Master FAQ</span>
                                </a>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Pertanyaan (FAQ #3)
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_item_3_q"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Bagaimana cara mendaftarkan diri atau keluarga ke dalam silsilah?"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Jawaban Lengkap (FAQ #3)
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_item_3_a"
                                    rows="4"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tuliskan jawaban yang informatif..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <!-- Live Preview Card -->
                            <div>
                                <div
                                    class="mb-1 text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                >
                                    Pratinjau Tampilan Kartu:
                                </div>
                                <div
                                    class="overflow-hidden rounded-2xl border border-[#1B4D20]/40 bg-white shadow-sm dark:border-[#52c25e]/40 dark:bg-zinc-900"
                                >
                                    <div
                                        class="flex items-center justify-between px-4 py-3 font-bold text-zinc-900 dark:text-white"
                                    >
                                        <span class="text-xs sm:text-sm">
                                            {{
                                                faqQuickForm.faq_item_3_q ||
                                                'Pertanyaan belum diisi'
                                            }}
                                        </span>
                                        <ChevronDown
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                    </div>
                                    <div
                                        class="border-t border-zinc-100 bg-zinc-50/80 px-4 py-3 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300"
                                    >
                                        {{
                                            faqQuickForm.faq_item_3_a ||
                                            'Jawaban belum diisi'
                                        }}
                                    </div>
                                </div>
                            </div>

                            <!-- Nav buttons -->
                            <div class="flex items-center justify-between pt-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                    @click="switchFaqTab('faq2')"
                                >
                                    <span>← Ke Butir #2</span>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="switchFaqTab('faq4')"
                                >
                                    <span>Ke Butir #4 →</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tab: Butir FAQ #4 -->
                        <div v-show="faqQuickTab === 'faq4'" class="space-y-4">
                            <div
                                class="flex items-center justify-between rounded-xl border border-emerald-200 bg-[#EEF3EE]/80 px-3.5 py-2.5 dark:border-emerald-800/60 dark:bg-zinc-800/60"
                            >
                                <div>
                                    <div
                                        class="text-xs font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                    >
                                        Sunting Butir FAQ #4
                                    </div>
                                    <p
                                        class="text-[11px] text-zinc-600 dark:text-zinc-400"
                                    >
                                        Pertanyaan dan jawaban keempat pada
                                        deretan FAQ di beranda.
                                    </p>
                                </div>
                                <a
                                    href="/superadmin/faq"
                                    target="_blank"
                                    class="shadow-xs inline-flex items-center gap-1.5 rounded-lg border border-[#1B4D20]/30 bg-white px-2.5 py-1 text-[11px] font-bold text-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                    <span>Master FAQ</span>
                                </a>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Pertanyaan (FAQ #4)
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_item_4_q"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Berapa lama proses verifikasi akun wargi baru?"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Jawaban Lengkap (FAQ #4)
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_item_4_a"
                                    rows="4"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tuliskan jawaban yang informatif..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <!-- Live Preview Card -->
                            <div>
                                <div
                                    class="mb-1 text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                >
                                    Pratinjau Tampilan Kartu:
                                </div>
                                <div
                                    class="overflow-hidden rounded-2xl border border-[#1B4D20]/40 bg-white shadow-sm dark:border-[#52c25e]/40 dark:bg-zinc-900"
                                >
                                    <div
                                        class="flex items-center justify-between px-4 py-3 font-bold text-zinc-900 dark:text-white"
                                    >
                                        <span class="text-xs sm:text-sm">
                                            {{
                                                faqQuickForm.faq_item_4_q ||
                                                'Pertanyaan belum diisi'
                                            }}
                                        </span>
                                        <ChevronDown
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                    </div>
                                    <div
                                        class="border-t border-zinc-100 bg-zinc-50/80 px-4 py-3 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300"
                                    >
                                        {{
                                            faqQuickForm.faq_item_4_a ||
                                            'Jawaban belum diisi'
                                        }}
                                    </div>
                                </div>
                            </div>

                            <!-- Nav buttons -->
                            <div class="flex items-center justify-between pt-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                    @click="switchFaqTab('faq3')"
                                >
                                    <span>← Ke Butir #3</span>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="switchFaqTab('faq5')"
                                >
                                    <span>Ke Butir #5 →</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tab: Butir FAQ #5 -->
                        <div v-show="faqQuickTab === 'faq5'" class="space-y-4">
                            <div
                                class="flex items-center justify-between rounded-xl border border-emerald-200 bg-[#EEF3EE]/80 px-3.5 py-2.5 dark:border-emerald-800/60 dark:bg-zinc-800/60"
                            >
                                <div>
                                    <div
                                        class="text-xs font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                    >
                                        Sunting Butir FAQ #5
                                    </div>
                                    <p
                                        class="text-[11px] text-zinc-600 dark:text-zinc-400"
                                    >
                                        Pertanyaan dan jawaban kelima pada
                                        deretan FAQ di beranda.
                                    </p>
                                </div>
                                <a
                                    href="/superadmin/faq"
                                    target="_blank"
                                    class="shadow-xs inline-flex items-center gap-1.5 rounded-lg border border-[#1B4D20]/30 bg-white px-2.5 py-1 text-[11px] font-bold text-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                    <span>Master FAQ</span>
                                </a>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Pertanyaan (FAQ #5)
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_item_5_q"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Apakah data silsilah dan kontak wargi aman?"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Jawaban Lengkap (FAQ #5)
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_item_5_a"
                                    rows="4"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tuliskan jawaban yang informatif..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <!-- Live Preview Card -->
                            <div>
                                <div
                                    class="mb-1 text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                >
                                    Pratinjau Tampilan Kartu:
                                </div>
                                <div
                                    class="overflow-hidden rounded-2xl border border-[#1B4D20]/40 bg-white shadow-sm dark:border-[#52c25e]/40 dark:bg-zinc-900"
                                >
                                    <div
                                        class="flex items-center justify-between px-4 py-3 font-bold text-zinc-900 dark:text-white"
                                    >
                                        <span class="text-xs sm:text-sm">
                                            {{
                                                faqQuickForm.faq_item_5_q ||
                                                'Pertanyaan belum diisi'
                                            }}
                                        </span>
                                        <ChevronDown
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                    </div>
                                    <div
                                        class="border-t border-zinc-100 bg-zinc-50/80 px-4 py-3 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300"
                                    >
                                        {{
                                            faqQuickForm.faq_item_5_a ||
                                            'Jawaban belum diisi'
                                        }}
                                    </div>
                                </div>
                            </div>

                            <!-- Nav buttons -->
                            <div class="flex items-center justify-between pt-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                    @click="switchFaqTab('faq4')"
                                >
                                    <span>← Ke Butir #4</span>
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="switchFaqTab('cta')"
                                >
                                    <span>Ke Kartu Layanan →</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tab 2: Kartu Layanan Anggota -->
                        <div v-show="faqQuickTab === 'cta'" class="space-y-4">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Badge Kartu
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_badge"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Layanan Anggota"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Judul Kartu
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_title"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Tambahkan Anggota Keluarga Anda!"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Deskripsi Layanan
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_cta_desc"
                                    rows="3"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Jelaskan cara menghubungi admin..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Teks Tombol WhatsApp
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn1_text"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Chat WhatsApp Admin"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Nomor WA / URL Khusus
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn1_url"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Kosongkan untuk pakai default kontak"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <!-- Template Pesan Otomatis WhatsApp -->
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Template Pesan WhatsApp (Otomatis Muncul
                                    Saat Diklik)
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_cta_btn1_message"
                                    rows="2"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tulis pesan template WhatsApp yang otomatis terisi saat pengunjung chat..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Teks Tombol Email
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn2_text"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Kirim Arsip via Email"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Email Khusus
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn2_url"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Kosongkan untuk pakai default surel"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <!-- Template Subjek & Isi Pesan Email -->
                            <div class="space-y-3">
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Template Subjek Email
                                    </label>
                                    <input
                                        v-model="
                                            faqQuickForm.faq_cta_btn2_subject
                                        "
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Template Isi Surat Email (Body)
                                    </label>
                                    <textarea
                                        v-model="faqQuickForm.faq_cta_btn2_body"
                                        rows="3"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Tulis template isi email otomatis..."
                                        @input="updateFaqQuickForm"
                                    ></textarea>
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Catatan Verifikasi Bawah
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_cta_note"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Verifikasi dilakukan bersama pengurus paguyuban KWS."
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div class="flex items-center justify-start pt-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                    @click="switchFaqTab('faq5')"
                                >
                                    <span>← Ke Butir #5</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div
                        class="flex items-center justify-between border-t border-zinc-200 bg-zinc-50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-950/60"
                    >
                        <span
                            class="text-[11px] text-zinc-500 dark:text-zinc-400"
                        >
                            Perubahan langsung tersimpan di pratinjau.
                        </span>
                        <button
                            type="button"
                            class="rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="showFaqQuickEdit = false"
                        >
                            Terapkan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- GLOBAL REUSABLE FOOTER                                         -->
        <!-- ============================================================== -->
        <AppFooter
            :customizer-overrides="customizerOverrides"
            :is-customizer="isCustomizer"
        />

        <!-- ============================================================== -->
        <!-- MEMBER DETAIL MODAL                                            -->
        <!-- ============================================================== -->
        <div
            v-if="selectedMember"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
            @click.self="closeMemberDetail"
        >
            <div
                class="w-full max-w-md overflow-hidden rounded-[2rem] border border-zinc-200 bg-white text-zinc-900 shadow-2xl transition-all dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-950/80"
                >
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EEF3EE] text-xs font-bold text-[#1B4D20] dark:bg-[#1B4D20]/40 dark:text-[#52c25e]"
                        >
                            G{{ selectedMember.generation }}
                        </div>
                        <div>
                            <h3
                                class="text-sm font-bold text-zinc-900 dark:text-white"
                            >
                                Biodata Anggota Keluarga
                            </h3>
                            <span
                                class="text-[10px] text-zinc-500 dark:text-zinc-400"
                                >Tingkat Generasi ke-{{
                                    selectedMember.generation
                                }}</span
                            >
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-full p-1 text-zinc-400 hover:bg-zinc-200/60 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                        @click="closeMemberDetail"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="space-y-4 p-6 text-xs sm:text-sm">
                    <div class="flex items-center gap-3.5">
                        <div
                            v-if="selectedMember.photo"
                            class="relative h-14 w-14 shrink-0 overflow-hidden rounded-full border-2 border-[#1B4D20] shadow-md ring-2 ring-[#F5B800] dark:border-[#52c25e]"
                        >
                            <img
                                :src="selectedMember.photo"
                                :alt="selectedMember.name"
                                class="h-full w-full object-cover"
                            />
                        </div>
                        <div
                            v-else
                            class="shadow-xs flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-amber-100 text-[#1B4D20] ring-2 ring-[#F5B800] dark:from-emerald-950 dark:to-zinc-800 dark:text-[#F5B800]"
                        >
                            <Crown
                                v-if="selectedMember.generation === 1"
                                class="h-7 w-7 fill-[#F5B800]"
                            />
                            <Users v-else class="h-6 w-6" />
                        </div>
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                            >
                                Nama Lengkap
                            </div>
                            <div
                                class="text-lg font-extrabold text-zinc-900 dark:text-white"
                            >
                                {{ selectedMember.name }}
                            </div>
                            <div
                                v-if="selectedMember.alias"
                                class="text-xs font-semibold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                {{ selectedMember.alias }}
                            </div>
                        </div>
                    </div>

                    <div
                        class="grid grid-cols-2 gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800/80 dark:bg-zinc-950/60"
                    >
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Tahun Lahir
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.birthDate || '-' }}
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Tempat Lahir
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.birthPlace || '-' }}
                            </div>
                        </div>
                        <div v-if="selectedMember.spouse" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Pasangan
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.spouse }}
                            </div>
                        </div>
                        <div v-if="selectedMember.parents" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Orang Tua
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.parents }}
                            </div>
                        </div>
                    </div>

                    <div v-if="selectedMember.notes">
                        <div
                            class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                        >
                            Catatan Riwayat Hidup
                        </div>
                        <p
                            class="mt-1 leading-relaxed text-zinc-600 dark:text-zinc-300"
                        >
                            {{ selectedMember.notes }}
                        </p>
                    </div>

                    <div
                        class="flex items-center gap-2 pt-2 text-[11px] font-medium text-emerald-600"
                    >
                        <CheckCircle2 class="h-4 w-4" />
                        <span
                            >Data terverifikasi dalam arsip paguyuban KWS.</span
                        >
                    </div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="border-t border-zinc-100 bg-zinc-50 px-6 py-3 text-right dark:border-zinc-800 dark:bg-zinc-950/80"
                >
                    <button
                        type="button"
                        class="rounded-full bg-[#1B4D20] px-5 py-2 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#e0a600]"
                        @click="closeMemberDetail"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Floating Accessibility Mode Button (Bottom-Left) -->
        <AccessibilityWidget />

        <!-- Floating Tree Photo Live Update Toast -->
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-4 opacity-0 scale-95"
            enter-to-class="translate-y-0 opacity-100 scale-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-y-0 opacity-100 scale-100"
            leave-to-class="translate-y-4 opacity-0 scale-95"
        >
            <div
                v-if="treePhotoToast.show"
                class="fixed bottom-6 right-6 z-50 flex max-w-md items-center gap-3 rounded-2xl border bg-white/95 px-4 py-3 shadow-2xl backdrop-blur-md dark:bg-zinc-900/95"
                :class="[
                    treePhotoToast.type === 'error'
                        ? 'border-red-300 text-red-700 dark:border-red-800 dark:text-red-300'
                        : 'border-[#F5B800]/50 text-zinc-900 dark:text-white',
                ]"
            >
                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                    :class="[
                        treePhotoToast.type === 'error'
                            ? 'bg-red-100 text-red-600 dark:bg-red-950/60'
                            : 'bg-[#1B4D20] text-[#F5B800]',
                    ]"
                >
                    <CheckCircle2
                        v-if="treePhotoToast.type === 'success'"
                        class="h-5 w-5"
                    />
                    <Info
                        v-else-if="treePhotoToast.type === 'info'"
                        class="h-5 w-5"
                    />
                    <X v-else class="h-5 w-5" />
                </div>
                <div class="text-xs font-semibold leading-relaxed">
                    {{ treePhotoToast.message }}
                </div>
                <button
                    type="button"
                    class="ml-2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                    @click="treePhotoToast.show = false"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
/* Realistic Mouse Scroll Wheel Animation */
.mouse-wheel-dot {
    animation: mouseWheelScroll 1.8s cubic-bezier(0.65, 0, 0.35, 1) infinite;
}

@keyframes mouseWheelScroll {
    0% {
        transform: translateY(0);
        opacity: 0;
    }
    20% {
        opacity: 1;
    }
    60% {
        transform: translateY(12px);
        opacity: 1;
    }
    100% {
        transform: translateY(18px);
        opacity: 0;
    }
}
</style>
