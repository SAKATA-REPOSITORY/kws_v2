<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { onClickOutside } from '@vueuse/core';
import {
    ArrowDown,
    ArrowUp,
    Award,
    BookOpen,
    Calendar,
    Camera,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    Clock,
    Filter,
    GripVertical,
    Heart,
    Image as ImageIcon,
    Info,
    Landmark,
    MapPin,
    MessageCircle,
    Pencil,
    Pin,
    PlusCircle,
    Search,
    ShieldCheck,
    Sparkles,
    Star,
    TreeDeciduous,
    Upload,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, ref, watch } from 'vue';

declare const route: any;

const { t } = useLocale();

interface GalleryMemory {
    id: string | number;
    title: string;
    category:
        'situs' | 'naskah' | 'silaturahmi' | 'pusaka' | 'foto_lawas' | string;
    categoryLabel: string;
    year: string;
    location: string;
    badge: string;
    summary: string;
    description: string;
    figure: string;
    verifiedStatus: string;
    imageUrl?: string;
    isUserSubmitted?: boolean;
    submittedBy?: string;
    likesCount: number;
    gradient: string;
    is_pinned?: boolean;
    sort_order?: number;
    is_featured?: boolean;
    created_at?: string;
}

const props = withDefaults(
    defineProps<{
        galleryItems?: any[];
        databaseItems?: any[];
    }>(),
    {
        galleryItems: () => [],
        databaseItems: () => [],
    },
);

// 8 Koleksi Utama Khazanah Arsip Karuhun Sukapura (Bahasa Indonesia Baku)
const initialMemories: GalleryMemory[] = [
    {
        id: 'mem-1',
        title: 'Makam Karuhun Wiradadaha I (Raden Ngabehi Wirawangsa)',
        category: 'situs',
        categoryLabel: 'Situs & Kabuyutan',
        year: '1632 - 1674',
        location: 'Situs Karuhun Sukapura, Situ Sukarame, Tasikmalaya',
        badge: 'Pendiri Kadipaten Sukapura',
        summary:
            'Kompleks pusara karuhun pendiri dinasti Wiradadaha yang dianugerahi gelar Tumenggung atas keteguhan memimpin tatar Priangan Timur.',
        description:
            'Raden Ngabehi Wirawangsa (Dalem Sawidak) merupakan bupati pertama Kadipaten Sukapura yang diangkat secara resmi oleh Sultan Agung Mataram pada tanggal 9 Muharram 1042 H (26 Juli 1632). Makam keramat bersejarah ini menjadi pusat ziarah spiritual bagi seluruh keturunan dzuriah Sukapura untuk mengenang semangat amanah, ketakwaan, dan pengabdian kepada masyarakat.',
        figure: 'R.N. Wirawangsa (Dalem Sawidak) & Para Sesepuh',
        verifiedStatus: 'Terverifikasi Dewan Arsiparis KWS',
        imageUrl: '/images/hero-poster.jpg',
        likesCount: 148,
        gradient: 'from-emerald-900/90 via-emerald-950/80 to-zinc-950',
    },
    {
        id: 'mem-2',
        title: 'Piagam Titimangsa Kasukapuraan (1632 M)',
        category: 'naskah',
        categoryLabel: 'Naskah & Piagam Kuno',
        year: '26 Juli 1632',
        location: 'Khazanah Arsip Kasunanan Mataram & Bale Arsip KWS',
        badge: 'Titimangsa Resmi Sejarah',
        summary:
            'Piagam tembaga kuno penetapan wilayah Sukapura yang menjadi tonggak hari jadi Kabupaten & Kota Tasikmalaya.',
        description:
            'Naskah bersejarah piagam penetapan wilayah Kadipaten Sukapura oleh Sultan Agung Mataram. Piagam ini menjadi bukti otentik bahwa wilayah Sukapura memiliki otonomi pemerintahan yang sah serta menjadi dasar sejarah resmi berdirinya pemerintahan di Tasikmalaya hingga saat ini.',
        figure: 'Sultan Agung Hanyakrakusuma & R.N. Wirawangsa',
        verifiedStatus: 'Arsip Cagar Budaya Terdaftar',
        imageUrl: '/images/logo-kws.png',
        likesCount: 132,
        gradient: 'from-amber-950/90 via-stone-900 to-zinc-950',
    },
    {
        id: 'mem-3',
        title: 'Masjid Agung Manonjaya (Ibu Kota Sukapura 1832)',
        category: 'situs',
        categoryLabel: 'Situs & Kabuyutan',
        year: '1832 - 1834',
        location: 'Kecamatan Manonjaya, Kabupaten Tasikmalaya',
        badge: 'Cagar Budaya Nasional',
        summary:
            'Masjid bersejarah peninggalan Raden Tumenggung Danuningrat dengan kekhasan 60 tiang saka guru berornamen ukiran Sunda-Islam.',
        description:
            'Dibangun ketika pusat pemerintahan Kadipaten Sukapura dipindahkan dari Leuwiloa ke Manonjaya oleh Bupati Sukapura ke-VIII (Raden Tumenggung Danuningrat). Arsitektur masjid agung ini memadukan kekayaan filosofi Islam dan Sunda dengan tiang kayu jati pilihan yang kokoh berdiri selama lebih dari dua abad.',
        figure: 'R.T. Danuningrat (Bupati Sukapura VIII)',
        verifiedStatus: 'Terverifikasi Dewan Arsiparis KWS',
        imageUrl: '/images/hero-poster.jpg',
        likesCount: 165,
        gradient: 'from-[#1B4D20]/90 via-emerald-950 to-zinc-950',
    },
    {
        id: 'mem-4',
        title: 'Naskah Asli Buku Silsilah KWS Edisi Perdana (1920)',
        category: 'naskah',
        categoryLabel: 'Naskah & Piagam Kuno',
        year: '1920',
        location: 'Sekretariat Pusat KWS, Tasikmalaya',
        badge: 'Naskah Pendirian Paguyuban',
        summary:
            'Manuskrip tulisan tangan Pegon dan Cacarakan Sunda yang mendokumentasikan 7 turunan pertama keluarga besar Wiradadaha.',
        description:
            'Pada tahun 1920, para sesepuh dzuriah Sukapura bermusyawarah secara resmi mendirikan Kumpulan Wargi Sukapura (KWS) guna mencegah terputusnya mata rantai silsilah (pareumeun obor). Buku naskah perdana ini ditulis dalam aksara Pegon dan Cacarakan Sunda, memuat urutan silsilah trah dari Wiradadaha I hingga Wiradadaha VIII.',
        figure: 'Dewan Pendiri & Kasepuhan Trah Wiradadaha (1920)',
        verifiedStatus: 'Koleksi Pusaka Inti KWS',
        imageUrl: '/images/logo-kws.png',
        likesCount: 120,
        gradient: 'from-amber-900/90 via-yellow-950/80 to-zinc-950',
    },
    {
        id: 'mem-5',
        title: 'Silaturahmi Akbar Mengenang 100 Tahun KWS (1920-2020)',
        category: 'silaturahmi',
        categoryLabel: 'Silaturahmi Akbar',
        year: '1920 - 2020',
        location: 'Bale Sawala & Gedung Kesenian Tasikmalaya',
        badge: 'Satu Abad Paguyuban',
        summary:
            'Pertemuan akbar satu abad Kumpulan Wargi Sukapura yang mempertemukan ribuan keturunan dzuriah dari seluruh pelosok Nusantara.',
        description:
            'Dokumentasi bersejarah saat keluarga besar KWS menginjak usia satu abad (100 tahun). Pertemuan akbar ini dihadiri oleh ribuan keluarga dzuriah, menampilkan pagelaran seni Kasukapuraan, pameran naskah kuno, serta penandatanganan komitmen pelestarian silsilah digital lintas generasi.',
        figure: 'Ribuan Dzuriah KWS Lintas Generasi',
        verifiedStatus: 'Dokumentasi Resmi Paguyuban',
        imageUrl: '/images/hero-poster.jpg',
        likesCount: 215,
        gradient: 'from-emerald-950 via-zinc-900 to-black',
    },
    {
        id: 'mem-6',
        title: 'Pusaka Karuhun: Keris Ki Gajah & Cap Bupati Sukapura',
        category: 'pusaka',
        categoryLabel: 'Pusaka & Artefak',
        year: 'Abad ke-17 & 18',
        location: 'Museum Pusaka Sukapura, Tasikmalaya',
        badge: 'Pusaka Lambang Amanah',
        summary:
            'Senjata pusaka berpamor luhur dan stempel tembaga lambang ketetapan hukum para Adipati Sukapura tempo dulu.',
        description:
            'Pusaka peninggalan leluhur Sukapura bukan untuk tujuan mistis, melainkan menjadi simbol amanah kepemimpinan, perlindungan bagi rakyat, dan kesetiaan pada kebenaran. Cap stempel bupati diukir dengan kaligrafi Arab Melayu dan ornamen khas Pasundan tempo dulu.',
        figure: 'Para Dalem Wiradadaha Sukapura',
        verifiedStatus: 'Terverifikasi Tim Pusaka KWS',
        imageUrl: '/images/logo-kws.png',
        likesCount: 142,
        gradient: 'from-zinc-900 via-stone-900 to-neutral-950',
    },
    {
        id: 'mem-7',
        title: 'Potret Raden Adipati Aria Wiratanuningrat',
        category: 'foto_lawas',
        categoryLabel: 'Foto Lawas Menak',
        year: '1893 - 1901',
        location: 'Pendopo Kadipaten Sukapura',
        badge: 'Bupati Sukapura Ke-XII',
        summary:
            'Potret lawas resmi Bupati Sukapura ke-XII yang memimpin pada masa peralihan ke era modern awal abad ke-20.',
        description:
            'R.A.A. Wiratanuningrat merupakan bupati Sukapura ke-XII yang dikenal bijaksana, peduli pada kemajuan pendidikan, dan gigih merawat kelestarian seni tembang Sunda Kasukapuraan. Potret resmi ini diabadikan pada tahun 1895 dengan busana kebesaran bupati Priangan.',
        figure: 'R.A.A. Wiratanuningrat (Bupati Sukapura XII)',
        verifiedStatus: 'Arsip Foto KITLV & KWS',
        imageUrl: '/images/hero-poster.jpg',
        likesCount: 178,
        gradient: 'from-stone-900 via-amber-950/70 to-zinc-950',
    },
    {
        id: 'mem-8',
        title: 'Napak Tilas Ziarah Karuhun di Kabuyutan Tanjungjaya',
        category: 'silaturahmi',
        categoryLabel: 'Silaturahmi Akbar',
        year: '2024 (Rutin Tahunan)',
        location: 'Kompleks Makam Karuhun Tanjungjaya',
        badge: 'Tradisi Ziarah Dzuriah',
        summary:
            'Kegiatan tahunan generasi muda dan sesepuh KWS berziarah bersama serta merawat makam para leluhur.',
        description:
            'Tradisi ziarah kubur tahunan yang diselenggarakan oleh keluarga besar KWS menjelang bulan suci Ramadhan. Selain mendoakan para leluhur, kegiatan ini menjadi wahana edukasi sejarah langsung bagi generasi muda mengenai jasa dan perjuangan para perintis Sukapura.',
        figure: 'Dzuriah Muda & Sesepuh Paguyuban',
        verifiedStatus: 'Dokumentasi Resmi Paguyuban',
        imageUrl: '/images/hero-poster.jpg',
        likesCount: 194,
        gradient: 'from-[#1B4D20]/90 via-emerald-950 to-zinc-900',
    },
    {
        id: 'mem-9',
        title: 'Kompleks Makam Keramat Pasir Baganjing (Sukaraja)',
        category: 'situs',
        categoryLabel: 'Situs & Kabuyutan',
        year: '1654 Masehi',
        location: 'Situs Keramat Baganjing, Sukaraja, Tasikmalaya',
        badge: 'Situs & Kabuyutan',
        summary:
            'Situs cagar budaya makam para leluhur Dinasti Wiradadaha di perbukitan Sukaraja yang asri dan khidmat.',
        description:
            'Tempat peristirahatan abadi para leluhur Sukapura yang menjadi tujuan ziarah keturunan dzuriah dalam menjaga hubungan batin dengan sejarah asal-usul keluarga besar.',
        figure: 'Para Sesepuh & Karuhun Sukapura',
        verifiedStatus: 'Terverifikasi Dewan Arsiparis KWS',
        imageUrl: '/images/hero-poster.jpg',
        likesCount: 112,
        gradient: 'from-emerald-900/90 via-emerald-950 to-zinc-950',
    },
    {
        id: 'mem-10',
        title: 'Bale Kasepuhan & Gedung Pusaka Sukapura',
        category: 'situs',
        categoryLabel: 'Situs & Kabuyutan',
        year: '1920 - Sekarang',
        location: 'Jl. Mayor Elang Subandar No. 1920, Tasikmalaya',
        badge: 'Pusat Paguyuban',
        summary:
            'Pusat pertemuan sesepuh wargi Sukapura dan penyimpanan dokumen otentik silsilah keluarga.',
        description:
            'Gedung bersejarah tempat berhimpunnya para dewan kasepuhan KWS dalam memelihara keutuhan trah dan melayani penelusuran garis keturunan wargi.',
        figure: 'Pengurus Pusat & Dewan Kasepuhan KWS',
        verifiedStatus: 'Arsip Resmi Paguyuban',
        imageUrl: '/images/logo-kws.png',
        likesCount: 134,
        gradient: 'from-[#1B4D20]/90 via-emerald-950 to-zinc-950',
    },
    {
        id: 'mem-11',
        title: 'Naskah Piagam Raden Subamanggala (1723 M)',
        category: 'naskah',
        categoryLabel: 'Naskah & Piagam Kuno',
        year: 'Tahun 1723 Masehi',
        location: 'Bale Khazanah Manuskrip KWS',
        badge: 'Naskah Kuno',
        summary:
            'Manuskrip aksara Sunda kuno berisi amanah kepemimpinan dan aturan kekerabatan kasukapuraan.',
        description:
            'Dokumen arsip otentik peninggalan era keadipatian yang menjabarkan petuah leluhur tentang budi pekerti luhur, persaudaraan, dan kepedulian sosial.',
        figure: 'Raden Subamanggala & Panitera Praja',
        verifiedStatus: 'Khazanah Manuskrip Kuno',
        imageUrl: '/images/hero-poster.jpg',
        likesCount: 108,
        gradient: 'from-amber-950/90 via-stone-900 to-zinc-950',
    },
    {
        id: 'mem-12',
        title: 'Pedang Pusaka Kasukapuraan & Keris Kyai Naga',
        category: 'pusaka',
        categoryLabel: 'Pusaka & Artefak',
        year: 'Abad ke-18',
        location: 'Khazanah Pusaka Kadipaten Sukapura',
        badge: 'Pusaka & Artefak',
        summary:
            'Artefak pusaka bersejarah berlambang keteguhan menjaga keadilan dan kehormatan keluarga wargi.',
        description:
            'Koleksi pusaka leluhur dengan bilah pamor istimewa yang diwariskan turun-temurun sebagai amanah sejarah dan identitas luhur Sukapura.',
        figure: 'Para Dalem Wiradadaha Sukapura',
        verifiedStatus: 'Pusaka Terverifikasi KWS',
        imageUrl: '/images/logo-kws.png',
        likesCount: 156,
        gradient: 'from-zinc-900 via-stone-900 to-neutral-950',
    },
];

// Helper mapping database records to GalleryMemory
function mapItem(item: any): GalleryMemory {
    const categoryLabels: Record<string, string> = {
        situs: 'Situs & Kabuyutan',
        naskah: 'Naskah & Piagam Kuno',
        silaturahmi: 'Silaturahmi Akbar',
        pusaka: 'Pusaka & Artefak',
        foto_lawas: 'Foto Lawas Menak',
    };
    const gradients: Record<string, string> = {
        situs: 'from-emerald-900/90 via-emerald-950/80 to-zinc-950',
        naskah: 'from-amber-950/90 via-stone-900 to-zinc-950',
        silaturahmi: 'from-emerald-950 via-zinc-900 to-black',
        pusaka: 'from-zinc-900 via-stone-900 to-neutral-950',
        foto_lawas: 'from-stone-900 via-amber-950/70 to-zinc-950',
    };

    return {
        id: item.id,
        title: item.title || 'Tanpa Judul',
        category: item.category || 'silaturahmi',
        categoryLabel:
            item.category_label ||
            categoryLabels[item.category] ||
            'Silaturahmi Akbar',
        year: item.period || 'Sejarah KWS',
        location: item.location || 'Tasikmalaya',
        badge: item.badge || item.category_label || 'Khazanah Sukapura',
        summary:
            item.summary ||
            (item.description
                ? item.description.substring(0, 160) + '...'
                : ''),
        description: item.description || item.summary || '',
        figure: item.figure || 'Wargi Sukapura',
        verifiedStatus: 'Terverifikasi Dewan Arsiparis KWS',
        imageUrl: item.image_url || '/images/hero-poster.jpg',
        likesCount: Number(item.likes_count || 0),
        gradient:
            gradients[item.category] ||
            'from-emerald-900/90 via-emerald-950/80 to-zinc-950',
        is_pinned: Boolean(item.is_pinned),
        sort_order: Number(item.sort_order || 0),
        is_featured: Boolean(item.is_featured),
        created_at: item.created_at,
    };
}

const initialItems = computed(() => {
    const items =
        props.galleryItems && props.galleryItems.length > 0
            ? props.galleryItems
            : props.databaseItems && props.databaseItems.length > 0
              ? props.databaseItems
              : [];

    if (items.length > 0) {
        return items.map(mapItem);
    }
    return initialMemories;
});

const memories = ref<GalleryMemory[]>([...initialItems.value]);

watch(
    initialItems,
    (newVal) => {
        if (newVal && newVal.length > 0) {
            memories.value = [...newVal];
        }
    },
    { deep: true },
);

// Site Settings & Live Customizer
const page = usePage();
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);
const customizerOverrides = ref<Record<string, any>>({});

const isSuperAdmin = computed(() => {
    const user = (page.props.auth as any)?.user;
    return Boolean(user && user.role === 'superadmin');
});

const isCustomizerMode = computed(() => {
    if (!isSuperAdmin.value) return false;
    if (typeof window === 'undefined') return false;

    // Standalone public tab: never customizer mode
    if (window.self === window.top) {
        return false;
    }

    // Inside iframe: check if embedded in Superadmin CMS Live Builder
    try {
        if (
            window.parent &&
            window.parent.location.pathname.startsWith('/superadmin/cms')
        ) {
            return true;
        }
    } catch {
        // Cross-origin fallback
    }

    const urlParams = new URLSearchParams(window.location.search);
    const validToken = (page.props.auth as any)?.cmsPreviewToken;
    const hasValidToken = Boolean(
        (validToken && urlParams.get('kws_sec') === validToken) ||
        urlParams.get('live_customizer') === '1',
    );

    return hasValidToken || Boolean(window.parent && window.parent !== window);
});

function getSetting(key: string, fallback = ''): string {
    if (
        customizerOverrides.value[key] !== undefined &&
        customizerOverrides.value[key] !== null
    ) {
        return String(customizerOverrides.value[key]);
    }
    if (
        siteSettings.value[key] !== undefined &&
        siteSettings.value[key] !== null
    ) {
        return String(siteSettings.value[key]);
    }
    return fallback;
}

// Icon resolver for stats
const statIconMap: Record<string, any> = {
    Clock,
    Calendar,
    Landmark,
    TreeDeciduous,
    Award,
    Star,
    Sparkles,
    ShieldCheck,
    Users,
    Camera,
    ImageIcon,
};

function resolveIcon(name: string) {
    return statIconMap[name] || Clock;
}

// State Filter & Pencarian
const selectedCategory = ref<string>('all');
const searchQuery = ref<string>('');
const sortBy = ref<'custom' | 'newest' | 'likes' | 'year'>('custom');

const isCategoryDropdownOpen = ref(false);
const categoryDropdownRef = ref<HTMLElement | null>(null);

onClickOutside(categoryDropdownRef, () => {
    isCategoryDropdownOpen.value = false;
});

const categories = [
    { key: 'all', label: 'Semua Kenangan', icon: Sparkles },
    { key: 'situs', label: 'Situs & Kabuyutan', icon: Landmark },
    { key: 'naskah', label: 'Naskah & Piagam', icon: BookOpen },
    { key: 'silaturahmi', label: 'Silaturahmi Akbar', icon: Users },
    { key: 'pusaka', label: 'Pusaka & Artefak', icon: ShieldCheck },
    { key: 'foto_lawas', label: 'Foto Lawas Menak', icon: Camera },
];

const currentCategoryItem = computed(() => {
    return (
        categories.find((cat) => cat.key === selectedCategory.value) ||
        categories[0]
    );
});

function selectCategory(key: string) {
    selectedCategory.value = key;
    isCategoryDropdownOpen.value = false;
}

function getCategoryCount(catKey: string): number {
    if (catKey === 'all') return memories.value.length;
    return memories.value.filter((m) => m.category === catKey).length;
}

const sortedAndFilteredMemories = computed(() => {
    const filtered = memories.value.filter((item) => {
        const matchesCategory =
            selectedCategory.value === 'all' ||
            item.category === selectedCategory.value;
        const q = searchQuery.value.toLowerCase().trim();
        if (!q) {
            return matchesCategory;
        }

        const matchesQuery =
            item.title.toLowerCase().includes(q) ||
            item.summary.toLowerCase().includes(q) ||
            item.description.toLowerCase().includes(q) ||
            item.location.toLowerCase().includes(q) ||
            item.year.toLowerCase().includes(q) ||
            item.figure.toLowerCase().includes(q);

        return matchesCategory && matchesQuery;
    });

    if (sortBy.value === 'newest') {
        // Foto terbaru diunggah otomatis di posisi paling atas
        return [...filtered].sort((a, b) => {
            const idA = typeof a.id === 'number' ? a.id : 0;
            const idB = typeof b.id === 'number' ? b.id : 0;
            return idB - idA;
        });
    }

    if (sortBy.value === 'likes') {
        return [...filtered].sort(
            (a, b) => (b.likesCount || 0) - (a.likesCount || 0),
        );
    }

    if (sortBy.value === 'year') {
        return [...filtered].sort((a, b) =>
            String(a.year).localeCompare(String(b.year)),
        );
    }

    // Default: 'custom' / Urutan Kustom & Pin
    // 4 Foto teratas yang disematkan (is_pinned) selalu berada di paling atas, disusul sort_order
    return [...filtered].sort((a, b) => {
        const pinA = a.is_pinned ? 1 : 0;
        const pinB = b.is_pinned ? 1 : 0;
        if (pinA !== pinB) {
            return pinB - pinA;
        }
        return (a.sort_order || 0) - (b.sort_order || 0);
    });
});

// ==================== PAGINATION & SECTION NAVIGATION ====================
const currentPage = ref<number>(1);
const perPage = ref<number>(8); // Tetap 8 gambar per halaman (grid 4 kolom x 2 baris)

const totalMemoriesCount = computed(
    () => sortedAndFilteredMemories.value.length,
);

const totalPages = computed(() =>
    Math.max(1, Math.ceil(totalMemoriesCount.value / perPage.value)),
);

const paginatedMemories = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return sortedAndFilteredMemories.value.slice(start, start + perPage.value);
});

const pageStartIndex = computed(() => {
    if (totalMemoriesCount.value === 0) return 0;
    return (currentPage.value - 1) * perPage.value + 1;
});

const pageEndIndex = computed(() => {
    return Math.min(
        currentPage.value * perPage.value,
        totalMemoriesCount.value,
    );
});

const visiblePages = computed(() => {
    const total = totalPages.value;
    const current = currentPage.value;
    if (total <= 5) {
        return Array.from({ length: total }, (_, i) => i + 1);
    }
    if (current <= 3) {
        return [1, 2, 3, 4, 5];
    }
    if (current >= total - 2) {
        return [total - 4, total - 3, total - 2, total - 1, total];
    }
    return [current - 2, current - 1, current, current + 1, current + 2];
});

function getGlobalMemoryIndex(item: GalleryMemory): number {
    return memories.value.findIndex((m) => m.id === item.id);
}

function goToPage(page: number) {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
        scrollToGalleryTop();
    } else if (page > totalPages.value) {
        scrollToNextSection();
    }
}

function scrollToNextSection() {
    const target = document.getElementById('section-kirim-kenangan');
    if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function scrollToGalleryTop() {
    const el = document.getElementById('gallery-memories-grid');
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Reset halaman ketika filter kategori atau query pencarian berubah
watch([selectedCategory, searchQuery], () => {
    currentPage.value = 1;
});

// Pastikan currentPage selalu valid ketika totalPages berubah
watch(totalPages, (newTotal) => {
    if (currentPage.value > newTotal) {
        currentPage.value = Math.max(1, newTotal);
    }
});

// Toast feedback
const toastMessage = ref('');
let toastTimeout: any = null;
function showToast(msg: string) {
    toastMessage.value = msg;
    if (toastTimeout) clearTimeout(toastTimeout);
    toastTimeout = setTimeout(() => {
        toastMessage.value = '';
    }, 3500);
}

// Pin 4 Foto Teratas
const pinnedCount = computed(() => {
    return memories.value.filter((m) => m.is_pinned).length;
});

async function togglePin(item: GalleryMemory) {
    if (!isCustomizerMode.value) return;

    if (!item.is_pinned && pinnedCount.value >= 4) {
        alert(
            'Maksimal 4 foto dapat disematkan (pin) ke posisi teratas.\nSilakan lepas sematan foto lainnya terlebih dahulu.',
        );
        return;
    }

    const newStatus = !item.is_pinned;
    item.is_pinned = newStatus;

    if (typeof item.id === 'number') {
        try {
            const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
            const xsrfToken = match ? decodeURIComponent(match[1]) : '';
            const togglePinUrl =
                typeof route === 'function'
                    ? route('superadmin.gallery.toggle-pin', item.id)
                    : `/superadmin/gallery/${item.id}/toggle-pin`;

            const res = await fetch(togglePinUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-XSRF-TOKEN': xsrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) {
                item.is_pinned = !newStatus; // revert on error
            } else {
                showToast(
                    newStatus
                        ? 'Foto berhasil disematkan (pin) ke posisi teratas'
                        : 'Sematan foto telah dilepas',
                );
            }
        } catch {
            item.is_pinned = !newStatus; // revert on error
        }
    }
}

// Drag and Drop & Geser Kartu Foto
const draggedIndex = ref<number | null>(null);
const dropTargetIndex = ref<number | null>(null);

function onDragStart(e: DragEvent, index: number) {
    if (!isCustomizerMode.value || sortBy.value !== 'custom') return;
    draggedIndex.value = index;
    if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', String(index));
    }
}

function onDragOver(e: DragEvent, index: number) {
    if (
        !isCustomizerMode.value ||
        draggedIndex.value === null ||
        sortBy.value !== 'custom'
    )
        return;
    dropTargetIndex.value = index;
}

function onDragEnd() {
    draggedIndex.value = null;
    dropTargetIndex.value = null;
}

function onDrop(e: DragEvent, targetIndex: number) {
    if (
        !isCustomizerMode.value ||
        draggedIndex.value === null ||
        sortBy.value !== 'custom'
    )
        return;
    const from = draggedIndex.value;
    const to = targetIndex;
    if (from === to) return;

    const item = memories.value.splice(from, 1)[0];
    memories.value.splice(to, 0, item);

    memories.value.forEach((m, idx) => {
        m.sort_order = idx + 1;
    });

    onDragEnd();
    persistSortOrder();
}

function moveCard(index: number, direction: 'prev' | 'next') {
    if (!isCustomizerMode.value || sortBy.value !== 'custom') return;
    const target = direction === 'prev' ? index - 1 : index + 1;
    if (target < 0 || target >= memories.value.length) return;

    const item = memories.value.splice(index, 1)[0];
    memories.value.splice(target, 0, item);

    memories.value.forEach((m, idx) => {
        m.sort_order = idx + 1;
    });

    persistSortOrder();
}

async function persistSortOrder() {
    if (!isCustomizerMode.value) return;

    const orderIds = memories.value
        .map((m) => m.id)
        .filter((id) => typeof id === 'number');

    if (orderIds.length === 0) return;

    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';
        const reorderUrl =
            typeof route === 'function'
                ? route('superadmin.gallery.reorder')
                : '/superadmin/gallery/reorder';

        await fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ order: orderIds }),
        });
        // Autosaved silently in background: no modal interruption or annoying popup
    } catch (err) {
        console.error('Gagal menyimpan urutan foto galeri:', err);
    }
}

// Quick Edit Modal in Live Customizer
interface QuickEditField {
    key: string;
    label: string;
    type: 'text' | 'textarea';
    value: string;
}

const showQuickEditModal = ref(false);
const quickEditTitle = ref('');
const quickEditFields = ref<QuickEditField[]>([]);

function notifyCustomizer(fieldKey: string) {
    if (!isCustomizerMode.value) return;
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_ELEMENT_CLICKED',
                key: fieldKey,
                field: fieldKey,
                page: '/galeri',
            },
            '*',
        );
    }
}

function openQuickEdit(section: string) {
    if (!isCustomizerMode.value) return;

    if (section === 'gallery_hero') {
        quickEditTitle.value = 'Header Galeri Kenangan';
        quickEditFields.value = [
            {
                key: 'gallery_title',
                label: 'Judul Utama Galeri',
                type: 'text',
                value: getSetting('gallery_title', 'Galeri Kenangan Sukapura'),
            },
            {
                key: 'gallery_subtitle',
                label: 'Subjudul / Slogan Galeri',
                type: 'text',
                value: getSetting(
                    'gallery_subtitle',
                    'Khazanah Leluhur & Memori Paguyuban — Cikal Bakal Sejarah Sukapura & Tasikmalaya Sejak 1632',
                ),
            },
            {
                key: 'gallery_description',
                label: 'Deskripsi Paragraf Pengantar',
                type: 'textarea',
                value: getSetting(
                    'gallery_description',
                    'Ruang arsip digital untuk merawat dan melestarikan setiap memori, potret makam leluhur, naskah piagam bupati, artefak pusaka Wiradadaha, serta momen silaturahmi akbar dzuriah KWS lintas generasi.',
                ),
            },
            {
                key: 'gallery_btn1_text',
                label: 'Teks Tombol Aksi 1',
                type: 'text',
                value: getSetting('gallery_btn1_text', '+ Titipkan Kenangan'),
            },
            {
                key: 'gallery_btn2_text',
                label: 'Teks Tombol Aksi 2',
                type: 'text',
                value: getSetting('gallery_btn2_text', 'Konsultasi WA'),
            },
            {
                key: 'gallery_wa_url',
                label: 'Tautan / Link WhatsApp',
                type: 'text',
                value: getSetting(
                    'gallery_wa_url',
                    'https://wa.me/6281234567890?text=Halo%20Pengurus%20KWS,%20saya%20ingin%20mengirimkan%20arsip%20foto%20leluhur%20Sukapura.',
                ),
            },
        ];
        notifyCustomizer('gallery_hero');
        showQuickEditModal.value = true;
    } else if (section === 'gallery_stats') {
        quickEditTitle.value = '4 Sorotan Statistik Galeri';
        quickEditFields.value = [
            {
                key: 'gallery_meta1_val',
                label: 'Statistik 1 (Angka/Nilai)',
                type: 'text',
                value: getSetting('gallery_meta1_val', '4 Abad'),
            },
            {
                key: 'gallery_meta1_label',
                label: 'Statistik 1 (Keterangan)',
                type: 'text',
                value: getSetting('gallery_meta1_label', 'Warisan Silsilah'),
            },
            {
                key: 'gallery_meta2_val',
                label: 'Statistik 2 (Angka/Nilai)',
                type: 'text',
                value: getSetting('gallery_meta2_val', 'Tahun 1920'),
            },
            {
                key: 'gallery_meta2_label',
                label: 'Statistik 2 (Keterangan)',
                type: 'text',
                value: getSetting('gallery_meta2_label', 'Paguyuban Didirikan'),
            },
            {
                key: 'gallery_meta3_val',
                label: 'Statistik 3 (Angka/Nilai)',
                type: 'text',
                value: getSetting('gallery_meta3_val', 'Sukapura, Tasik'),
            },
            {
                key: 'gallery_meta3_label',
                label: 'Statistik 3 (Keterangan)',
                type: 'text',
                value: getSetting('gallery_meta3_label', 'Pusat Arsip Sejarah'),
            },
            {
                key: 'gallery_meta4_val',
                label: 'Statistik 4 (Angka/Nilai)',
                type: 'text',
                value: getSetting('gallery_meta4_val', 'Lintas Generasi'),
            },
            {
                key: 'gallery_meta4_label',
                label: 'Statistik 4 (Keterangan)',
                type: 'text',
                value: getSetting(
                    'gallery_meta4_label',
                    'Ribuan Dzuriah Wargi',
                ),
            },
        ];
        notifyCustomizer('gallery_stats');
        showQuickEditModal.value = true;
    } else if (section.startsWith('gallery_meta')) {
        const num = section.replace('gallery_meta', '');
        const metaFallbacks: Record<string, [string, string]> = {
            '1': ['4 Abad', 'Warisan Silsilah'],
            '2': ['Tahun 1920', 'Paguyuban Didirikan'],
            '3': ['Sukapura, Tasik', 'Pusat Arsip Sejarah'],
            '4': ['Lintas Generasi', 'Ribuan Dzuriah Wargi'],
        };
        quickEditTitle.value = `Edit Bagan Statistik ${num}`;
        quickEditFields.value = [
            {
                key: `gallery_meta${num}_val`,
                label: `Nilai / Angka Bagan ${num}`,
                type: 'text',
                value: getSetting(
                    `gallery_meta${num}_val`,
                    metaFallbacks[num]?.[0] || '',
                ),
            },
            {
                key: `gallery_meta${num}_label`,
                label: `Label / Keterangan Bagan ${num}`,
                type: 'text',
                value: getSetting(
                    `gallery_meta${num}_label`,
                    metaFallbacks[num]?.[1] || '',
                ),
            },
        ];
        notifyCustomizer(`gallery_meta${num}`);
        showQuickEditModal.value = true;
    }
}

function onQuickFieldChange(key: string, value: string) {
    customizerOverrides.value[key] = value;
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { [key]: value },
            },
            '*',
        );
    }
}

onMounted(() => {
    if (typeof window !== 'undefined') {
        window.addEventListener('message', (e) => {
            if (
                (e.data?.type === 'KWS_CMS_SETTINGS_UPDATE' ||
                    e.data?.type === 'KWS_CMS_PREVIEW_SYNC') &&
                e.data.settings
            ) {
                Object.assign(customizerOverrides.value, e.data.settings);
            }
        });
    }
});

// Modal Detail Memory (Lightbox)
const activeDetailMemory = ref<GalleryMemory | null>(null);

function openDetailModal(item: GalleryMemory) {
    activeDetailMemory.value = item;
}

function closeDetailModal() {
    activeDetailMemory.value = null;
}

function toggleLike(item: GalleryMemory) {
    item.likesCount += 1;
}

// Modal / Form Kirim & Simpan Kenangan Baru
const isUploadModalOpen = ref(false);
const newMemoryTitle = ref('');
const newMemoryCategory = ref<GalleryMemory['category']>('foto_lawas');
const newMemoryYear = ref('');
const newMemoryLocation = ref('');
const newMemorySubmitter = ref('');
const newMemoryLineage = ref('');
const newMemoryStory = ref('');
const newMemoryPhone = ref('');
const newMemoryImagePreview = ref<string | null>(null);
const isSubmitting = ref(false);
const submissionSuccess = ref(false);

function handleImageUpload(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files[0]) {
        const file = input.files[0];
        newMemoryImagePreview.value = URL.createObjectURL(file);
    }
}

function submitNewMemory() {
    if (
        !newMemoryTitle.value.trim() ||
        !newMemoryStory.value.trim() ||
        !newMemorySubmitter.value.trim()
    ) {
        return;
    }

    isSubmitting.value = true;

    setTimeout(() => {
        const categoryLabels: Record<GalleryMemory['category'], string> = {
            situs: 'Situs & Kabuyutan',
            naskah: 'Naskah & Piagam Kuno',
            silaturahmi: 'Silaturahmi Akbar',
            pusaka: 'Pusaka & Artefak',
            foto_lawas: 'Foto Lawas Menak',
        };

        const newEntry: GalleryMemory = {
            id: 'user-' + Date.now(),
            title: newMemoryTitle.value.trim(),
            category: newMemoryCategory.value,
            categoryLabel: categoryLabels[newMemoryCategory.value],
            year: newMemoryYear.value.trim() || 'Tahun Tidak Diketahui',
            location:
                newMemoryLocation.value.trim() ||
                'Koleksi Pribadi Wargi Sukapura',
            badge: 'Kenangan Baru Wargi',
            summary: newMemoryStory.value.trim().substring(0, 160) + '...',
            description: newMemoryStory.value.trim(),
            figure:
                newMemoryLineage.value.trim() ||
                `Dzuriah ${newMemorySubmitter.value.trim()}`,
            verifiedStatus: 'Menunggu Kurasi Dewan Arsiparis KWS',
            imageUrl: newMemoryImagePreview.value || '/images/hero-poster.jpg',
            isUserSubmitted: true,
            submittedBy: newMemorySubmitter.value.trim(),
            likesCount: 1,
            gradient: 'from-emerald-950 via-zinc-900 to-black',
        };

        // Masukkan ke daftar memori paling atas
        memories.value.unshift(newEntry);

        isSubmitting.value = false;
        submissionSuccess.value = true;
    }, 600);
}

function resetUploadForm() {
    newMemoryTitle.value = '';
    newMemoryCategory.value = 'foto_lawas';
    newMemoryYear.value = '';
    newMemoryLocation.value = '';
    newMemorySubmitter.value = '';
    newMemoryLineage.value = '';
    newMemoryStory.value = '';
    newMemoryPhone.value = '';
    newMemoryImagePreview.value = null;
    submissionSuccess.value = false;
    isUploadModalOpen.value = false;
}

function openWhatsAppArchivist(item: GalleryMemory) {
    const text = `Halo Dewan Arsiparis KWS,
Saya wargi Sukapura ingin mengonfirmasi / menyumbang data tambahan terkait arsip kenangan:
- Judul: ${item.title}
- Periode/Tahun: ${item.year}
- Lokasi: ${item.location}
Mohon arahan dan verifikasinya. Terima kasih.`;
    const url = `https://wa.me/6281234567890?text=${encodeURIComponent(text)}`;
    window.open(url, '_blank');
}
</script>

<template>
    <PublicLayout :title="t('nav_gallery')" :has-hero="false">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-10">
            <!-- Breadcrumb Navigation -->
            <nav
                class="mb-4 flex items-center gap-2 text-xs font-medium text-zinc-500 dark:text-zinc-400"
                aria-label="Breadcrumb"
            >
                <Link
                    href="/"
                    class="notranslate transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                    translate="no"
                >
                    {{ t('nav_home') }}
                </Link>
                <span>/</span>
                <span
                    class="notranslate font-semibold text-zinc-800 dark:text-zinc-200"
                    translate="no"
                >
                    {{ t('nav_gallery') }}
                </span>
            </nav>

            <!-- Hero Header Box (Matching Tentang Kami Style & Dynamic CMS) -->
            <div
                class="relative mb-8 rounded-3xl p-6 shadow-xl transition-all duration-200 sm:p-10"
                :class="[
                    isCustomizerMode
                        ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                        : 'border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900/90',
                ]"
                @click="isCustomizerMode ? openQuickEdit('gallery_hero') : null"
            >
                <!-- Quick Edit Pill in Live Customizer Mode -->
                <div
                    v-if="isCustomizerMode"
                    class="pointer-events-none absolute -top-3.5 right-6 z-30 opacity-0 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100"
                >
                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-full bg-amber-500 px-3.5 py-1 text-xs font-black text-zinc-950 shadow-md ring-2 ring-white transition hover:scale-105 active:scale-95"
                        @click.stop="openQuickEdit('gallery_hero')"
                    >
                        <Pencil class="h-3 w-3" />
                        <span>Edit Header Galeri</span>
                    </button>
                </div>

                <div
                    class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between"
                >
                    <div class="max-w-3xl">
                        <h1
                            class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                        >
                            {{
                                getSetting(
                                    'gallery_title',
                                    'Galeri Kenangan Sukapura',
                                )
                            }}
                        </h1>

                        <p
                            class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                        >
                            {{
                                getSetting(
                                    'gallery_subtitle',
                                    'Khazanah Leluhur & Memori Paguyuban — Cikal Bakal Sejarah Sukapura & Tasikmalaya Sejak 1632',
                                )
                            }}
                        </p>

                        <p
                            class="mt-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                        >
                            {{
                                getSetting(
                                    'gallery_description',
                                    'Ruang arsip digital untuk merawat dan melestarikan setiap memori, potret makam leluhur, naskah piagam bupati, artefak pusaka Wiradadaha, serta momen silaturahmi akbar dzuriah KWS lintas generasi.',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Call To Action Buttons (Clean & Sleek) -->
                    <div
                        class="flex flex-wrap items-center gap-2.5 sm:shrink-0"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:scale-[1.02] hover:bg-[#123616] active:scale-[0.98] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720]"
                            @click.stop="isUploadModalOpen = true"
                        >
                            <PlusCircle
                                class="h-4 w-4 text-[#F5B800] dark:text-zinc-950"
                            />
                            <span>{{
                                getSetting(
                                    'gallery_btn1_text',
                                    '+ Titipkan Kenangan',
                                )
                            }}</span>
                        </button>

                        <a
                            :href="
                                getSetting(
                                    'gallery_wa_url',
                                    'https://wa.me/6281234567890?text=Halo%20Pengurus%20KWS,%20saya%20ingin%20mengirimkan%20arsip%20foto%20leluhur%20Sukapura.',
                                )
                            "
                            target="_blank"
                            class="shadow-2xs inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-zinc-700 transition hover:border-[#1B4D20]/40 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            @click.stop
                        >
                            <MessageCircle
                                class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                            <span>{{
                                getSetting('gallery_btn2_text', 'Konsultasi WA')
                            }}</span>
                        </a>
                    </div>
                </div>

                <!-- Quick Metadata Highlights (Customizable per-bagan) -->
                <div
                    class="relative mt-6 grid grid-cols-2 gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-400 sm:grid-cols-4"
                >
                    <!-- Bagan 1 -->
                    <div
                        class="relative flex items-center gap-2 rounded-xl p-2 transition"
                        :class="{
                            'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-white hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-zinc-800':
                                isCustomizerMode,
                        }"
                        @click.stop="
                            isCustomizerMode
                                ? openQuickEdit('gallery_meta1')
                                : null
                        "
                    >
                        <div
                            v-if="isCustomizerMode"
                            class="pointer-events-none absolute -top-2 right-1 inline-flex opacity-0 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100"
                        >
                            <span
                                class="shadow-xs rounded bg-[#1B4D20] px-1.5 py-0.5 text-[9px] font-bold text-white dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                Edit Bagan 1
                            </span>
                        </div>
                        <component
                            :is="
                                resolveIcon(
                                    getSetting('gallery_meta1_icon', 'Clock'),
                                )
                            "
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{ getSetting('gallery_meta1_val', '4 Abad') }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'gallery_meta1_label',
                                        'Warisan Silsilah',
                                    )
                                }}
                            </div>
                        </div>
                    </div>

                    <!-- Bagan 2 -->
                    <div
                        class="relative flex items-center gap-2 rounded-xl p-2 transition"
                        :class="{
                            'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-white hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-zinc-800':
                                isCustomizerMode,
                        }"
                        @click.stop="
                            isCustomizerMode
                                ? openQuickEdit('gallery_meta2')
                                : null
                        "
                    >
                        <div
                            v-if="isCustomizerMode"
                            class="pointer-events-none absolute -top-2 right-1 inline-flex opacity-0 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100"
                        >
                            <span
                                class="shadow-xs rounded bg-[#1B4D20] px-1.5 py-0.5 text-[9px] font-bold text-white dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                Edit Bagan 2
                            </span>
                        </div>
                        <component
                            :is="
                                resolveIcon(
                                    getSetting(
                                        'gallery_meta2_icon',
                                        'Calendar',
                                    ),
                                )
                            "
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{
                                    getSetting(
                                        'gallery_meta2_val',
                                        'Tahun 1920',
                                    )
                                }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'gallery_meta2_label',
                                        'Paguyuban Didirikan',
                                    )
                                }}
                            </div>
                        </div>
                    </div>

                    <!-- Bagan 3 -->
                    <div
                        class="relative flex items-center gap-2 rounded-xl p-2 transition"
                        :class="{
                            'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-white hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-zinc-800':
                                isCustomizerMode,
                        }"
                        @click.stop="
                            isCustomizerMode
                                ? openQuickEdit('gallery_meta3')
                                : null
                        "
                    >
                        <div
                            v-if="isCustomizerMode"
                            class="pointer-events-none absolute -top-2 right-1 inline-flex opacity-0 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100"
                        >
                            <span
                                class="shadow-xs rounded bg-[#1B4D20] px-1.5 py-0.5 text-[9px] font-bold text-white dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                Edit Bagan 3
                            </span>
                        </div>
                        <component
                            :is="
                                resolveIcon(
                                    getSetting(
                                        'gallery_meta3_icon',
                                        'Landmark',
                                    ),
                                )
                            "
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{
                                    getSetting(
                                        'gallery_meta3_val',
                                        'Sukapura, Tasik',
                                    )
                                }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'gallery_meta3_label',
                                        'Pusat Arsip Sejarah',
                                    )
                                }}
                            </div>
                        </div>
                    </div>

                    <!-- Bagan 4 -->
                    <div
                        class="relative flex items-center gap-2 rounded-xl p-2 transition"
                        :class="{
                            'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-white hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-zinc-800':
                                isCustomizerMode,
                        }"
                        @click.stop="
                            isCustomizerMode
                                ? openQuickEdit('gallery_meta4')
                                : null
                        "
                    >
                        <div
                            v-if="isCustomizerMode"
                            class="pointer-events-none absolute -top-2 right-1 inline-flex opacity-0 transition-all duration-200 group-hover:pointer-events-auto group-hover:opacity-100"
                        >
                            <span
                                class="shadow-xs rounded bg-[#1B4D20] px-1.5 py-0.5 text-[9px] font-bold text-white dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                Edit Bagan 4
                            </span>
                        </div>
                        <component
                            :is="
                                resolveIcon(
                                    getSetting(
                                        'gallery_meta4_icon',
                                        'TreeDeciduous',
                                    ),
                                )
                            "
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{
                                    getSetting(
                                        'gallery_meta4_val',
                                        'Lintas Generasi',
                                    )
                                }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'gallery_meta4_label',
                                        'Ribuan Dzuriah Wargi',
                                    )
                                }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Stepper Bar (Navigasi Langsung Antar-Section: Galeri Foto <-> Titipkan Kenangan) -->
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div
                    class="shadow-2xs inline-flex rounded-2xl border border-zinc-200 bg-white p-1.5 dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <button
                        type="button"
                        class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white dark:bg-[#F5B800] dark:text-zinc-950"
                        @click="scrollToGalleryTop"
                    >
                        <ImageIcon class="h-4 w-4" />
                        <span>Section 1: Arsip & Galeri Kenangan</span>
                        <span
                            class="rounded-full bg-white/20 px-2 py-0.5 text-[10px] font-semibold dark:bg-black/20"
                        >
                            8 Foto / Hal
                        </span>
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-bold text-zinc-600 transition hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white"
                        @click="scrollToNextSection"
                    >
                        <Camera class="h-4 w-4" />
                        <span>Section 2: Titipkan Kenangan Keluarga</span>
                        <ArrowDown class="h-3.5 w-3.5" />
                    </button>
                </div>

                <div
                    v-if="totalPages > 1"
                    class="hidden items-center gap-2 text-xs font-bold text-zinc-600 dark:text-zinc-400 sm:flex"
                >
                    <span
                        class="rounded-lg bg-zinc-100 px-2.5 py-1 dark:bg-zinc-800"
                    >
                        Halaman {{ currentPage }} dari {{ totalPages }} (8 foto
                        per halaman)
                    </span>
                </div>
            </div>

            <!-- Filter & Search Toolbar -->
            <div
                class="mb-6 flex flex-col gap-4 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:flex-row sm:items-center sm:justify-between"
            >
                <!-- Category Select Dropdown (Custom Dropdown Mewah & Responsif) -->
                <div class="flex w-full items-center gap-2.5 sm:w-auto">
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/10 dark:text-[#F5B800]"
                    >
                        <Filter class="h-4 w-4" />
                    </div>
                    <div
                        ref="categoryDropdownRef"
                        class="relative w-full select-none sm:w-64"
                        @keydown.esc="isCategoryDropdownOpen = false"
                    >
                        <!-- Trigger Capsule Button -->
                        <button
                            type="button"
                            class="flex w-full cursor-pointer items-center justify-between rounded-xl border py-2.5 pl-3.5 pr-3 text-xs font-bold transition-all duration-200 focus:outline-none"
                            :class="[
                                isCategoryDropdownOpen
                                    ? 'border-[#1B4D20] bg-white text-[#1B4D20] shadow-sm ring-2 ring-[#1B4D20]/15 dark:border-[#F5B800] dark:bg-zinc-800 dark:text-[#F5B800] dark:ring-[#F5B800]/20'
                                    : 'border-zinc-200 bg-zinc-50/90 text-zinc-800 hover:border-zinc-300 hover:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:border-zinc-600 dark:hover:bg-zinc-700/80',
                            ]"
                            :aria-expanded="isCategoryDropdownOpen"
                            aria-label="Pilih Kategori Galeri"
                            @click="
                                isCategoryDropdownOpen = !isCategoryDropdownOpen
                            "
                        >
                            <div class="flex items-center gap-2 truncate">
                                <component
                                    :is="currentCategoryItem.icon"
                                    class="h-3.5 w-3.5 shrink-0"
                                    :class="[
                                        isCategoryDropdownOpen
                                            ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                            : 'text-zinc-500 dark:text-zinc-400',
                                    ]"
                                />
                                <span class="truncate">{{
                                    currentCategoryItem.label
                                }}</span>
                            </div>
                            <div
                                class="flex shrink-0 items-center gap-1.5 pl-1"
                            >
                                <span
                                    class="rounded-md px-1.5 py-0.5 text-[10px] font-bold"
                                    :class="[
                                        isCategoryDropdownOpen
                                            ? 'bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]'
                                            : 'bg-zinc-200/80 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300',
                                    ]"
                                >
                                    {{ getCategoryCount(selectedCategory) }}
                                </span>
                                <ChevronDown
                                    class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                    :class="{
                                        'rotate-180 text-[#1B4D20] dark:text-[#F5B800]':
                                            isCategoryDropdownOpen,
                                    }"
                                />
                            </div>
                        </button>

                        <!-- Custom Dropdown Menu Popover -->
                        <Transition
                            enter-active-class="transition duration-150 ease-out"
                            enter-from-class="transform -translate-y-1 scale-95 opacity-0"
                            enter-to-class="transform translate-y-0 scale-100 opacity-100"
                            leave-active-class="transition duration-100 ease-in"
                            leave-from-class="transform translate-y-0 scale-100 opacity-100"
                            leave-to-class="transform -translate-y-1 scale-95 opacity-0"
                        >
                            <div
                                v-if="isCategoryDropdownOpen"
                                class="absolute left-0 top-full z-50 mt-1.5 w-full min-w-[260px] rounded-2xl border border-zinc-200/90 bg-white/95 p-1.5 shadow-2xl backdrop-blur-xl dark:border-zinc-800/90 dark:bg-zinc-900/95"
                                role="listbox"
                                aria-label="Daftar Kategori Galeri"
                            >
                                <div
                                    class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                                >
                                    Kategori Kenangan
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <button
                                        v-for="cat in categories"
                                        :key="cat.key"
                                        type="button"
                                        role="option"
                                        :aria-selected="
                                            selectedCategory === cat.key
                                        "
                                        class="flex w-full items-center justify-between gap-2.5 rounded-xl px-2.5 py-2 text-xs font-semibold transition-all duration-150"
                                        :class="[
                                            selectedCategory === cat.key
                                                ? 'bg-[#1B4D20] font-bold text-white shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                                : 'text-zinc-700 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-white',
                                        ]"
                                        @click="selectCategory(cat.key)"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <component
                                                :is="cat.icon"
                                                class="h-3.5 w-3.5 shrink-0"
                                                :class="[
                                                    selectedCategory === cat.key
                                                        ? 'text-white dark:text-[#1B4D20]'
                                                        : 'text-zinc-400 dark:text-zinc-500',
                                                ]"
                                            />
                                            <span>{{ cat.label }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <span
                                                class="rounded-md px-1.5 py-0.5 text-[10px] font-bold"
                                                :class="[
                                                    selectedCategory === cat.key
                                                        ? 'bg-white/20 text-white dark:bg-[#1B4D20]/20 dark:text-[#1B4D20]'
                                                        : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400',
                                                ]"
                                            >
                                                {{ getCategoryCount(cat.key) }}
                                            </span>
                                            <Check
                                                v-if="
                                                    selectedCategory === cat.key
                                                "
                                                class="h-3.5 w-3.5 shrink-0 text-white dark:text-[#1B4D20]"
                                            />
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </Transition>
                    </div>
                </div>

                <!-- Right Controls: Live Search Box Only (Sort dropdown removed per user request) -->
                <div class="w-full sm:w-72 md:w-80">
                    <div class="relative w-full">
                        <Search
                            class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari kenangan, situs, tokoh, tahun..."
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50/80 py-2.5 pl-9 pr-8 text-xs text-zinc-900 placeholder-zinc-400 focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:placeholder-zinc-400 dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                        />
                        <button
                            v-if="searchQuery"
                            type="button"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                            @click="searchQuery = ''"
                        >
                            <X class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Superadmin Reorder & Pin Helper Banner (Only Visible in CMS Customizer Mode) -->
            <div
                v-if="isCustomizerMode"
                class="shadow-xs mb-6 flex flex-col gap-3 rounded-2xl border border-amber-300 bg-amber-50/80 p-4 dark:border-amber-900/60 dark:bg-amber-950/40 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-500/20 text-amber-800 dark:text-amber-300"
                    >
                        <Pin class="h-5 w-5 fill-current" />
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span
                                class="text-xs font-black text-amber-950 dark:text-amber-200"
                            >
                                Mode Pengaturan & Urutan Foto Aktif
                            </span>
                            <span
                                class="rounded-full bg-amber-200/90 px-2 py-0.5 text-[10px] font-black text-amber-900 dark:bg-amber-900/80 dark:text-amber-200"
                            >
                                {{ pinnedCount }}/4 Foto Disematkan
                            </span>
                        </div>
                        <p
                            class="text-[11px] text-amber-900/80 dark:text-amber-300/80"
                        >
                            Tahan dan geser (drag) kartu foto atau gunakan
                            tombol panah untuk mengubah urutan. Klik tombol
                            <strong>Pin</strong>
                            untuk menyematkan maksimal 4 foto teratas.
                        </p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <Link
                        :href="route('superadmin.gallery.index')"
                        class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-amber-300 bg-white px-3 py-1.5 text-xs font-bold text-amber-900 transition hover:bg-amber-50 dark:border-amber-800 dark:bg-zinc-800 dark:text-amber-200 dark:hover:bg-zinc-700"
                    >
                        <ImageIcon class="h-3.5 w-3.5" />
                        <span>Manajemen Galeri CRUD</span>
                    </Link>
                </div>
            </div>

            <!-- Active Results Counter & Top Pagination Bar -->
            <div
                class="shadow-2xs mb-6 flex flex-col gap-3 rounded-2xl border border-zinc-200/90 bg-white p-3.5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center sm:justify-between sm:p-4"
            >
                <div
                    class="flex flex-wrap items-center gap-2 text-xs text-zinc-600 dark:text-zinc-400"
                >
                    <span>
                        Menampilkan
                        <strong class="font-bold text-zinc-900 dark:text-white">
                            {{
                                totalMemoriesCount > 0
                                    ? `${pageStartIndex}–${pageEndIndex}`
                                    : 0
                            }}
                        </strong>
                        dari total
                        <strong class="font-bold text-zinc-900 dark:text-white">
                            {{ totalMemoriesCount }}
                        </strong>
                        kenangan
                    </span>
                    <span
                        class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300"
                    >
                        8 foto per halaman
                    </span>
                    <span
                        v-if="selectedCategory !== 'all'"
                        class="text-zinc-500"
                    >
                        • Kategori:
                        <em>{{
                            categories.find((c) => c.key === selectedCategory)
                                ?.label
                        }}</em>
                    </span>
                    <span
                        v-if="searchQuery"
                        class="font-medium text-emerald-700 dark:text-[#F5B800]"
                    >
                        • Cari: "<em>{{ searchQuery }}</em
                        >"
                    </span>
                </div>

                <!-- Top Page Navigation & Jump to Section 2 -->
                <div class="flex items-center gap-2">
                    <div v-if="totalPages > 1" class="flex items-center gap-1">
                        <button
                            type="button"
                            :disabled="currentPage === 1"
                            class="shadow-2xs inline-flex h-8 items-center gap-1 rounded-xl border border-zinc-200 bg-white px-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            title="Halaman Sebelumnya"
                            @click="goToPage(currentPage - 1)"
                        >
                            <ChevronLeft class="h-3.5 w-3.5" />
                            <span class="hidden sm:inline">Sebelumnya</span>
                        </button>

                        <button
                            v-for="page in visiblePages"
                            :key="page"
                            type="button"
                            class="h-8 min-w-[32px] rounded-xl px-2 text-xs font-bold transition"
                            :class="[
                                currentPage === page
                                    ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                    : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700',
                            ]"
                            @click="goToPage(page)"
                        >
                            {{ page }}
                        </button>

                        <button
                            type="button"
                            :disabled="currentPage === totalPages"
                            class="shadow-2xs inline-flex h-8 items-center gap-1 rounded-xl border border-zinc-200 bg-white px-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            title="Halaman Selanjutnya"
                            @click="goToPage(currentPage + 1)"
                        >
                            <span class="hidden sm:inline">Selanjutnya</span>
                            <ChevronRight class="h-3.5 w-3.5" />
                        </button>
                    </div>

                    <button
                        type="button"
                        class="inline-flex h-8 items-center gap-1.5 rounded-xl border border-emerald-300 bg-emerald-50 px-3 text-xs font-bold text-emerald-900 transition hover:bg-emerald-100 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200 dark:hover:bg-emerald-900"
                        title="Langsung ke Section 2: Titipkan Kenangan Keluarga"
                        @click="scrollToNextSection"
                    >
                        <span>Ke Section 2</span>
                        <ArrowDown class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>

            <!-- Empty State if No Matches -->
            <div
                v-if="sortedAndFilteredMemories.length === 0"
                class="rounded-3xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900"
            >
                <div
                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/10 dark:text-[#F5B800]"
                >
                    <Filter class="h-7 w-7" />
                </div>
                <h3
                    class="mt-4 text-base font-bold text-zinc-900 dark:text-white"
                >
                    Tidak Ada Kenangan yang Ditemukan
                </h3>
                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                    Coba cari menggunakan kata kunci lain atau pilih semua
                    kategori.
                </p>
                <button
                    type="button"
                    class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-zinc-100 px-4 py-2 text-xs font-semibold text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                    @click="
                        selectedCategory = 'all';
                        searchQuery = '';
                    "
                >
                    Atur Ulang Filter
                </button>
            </div>

            <!-- Memory Grid Cards -->
            <div
                v-else
                id="gallery-memories-grid"
                class="grid scroll-mt-24 grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <article
                    v-for="item in paginatedMemories"
                    :key="item.id"
                    :draggable="isCustomizerMode && sortBy === 'custom'"
                    class="group relative flex flex-col overflow-hidden rounded-2xl border bg-white shadow-sm transition-all duration-300 dark:bg-zinc-900"
                    :class="[
                        item.is_pinned
                            ? 'border-amber-400/90 shadow-amber-500/10 ring-2 ring-amber-400/40 dark:border-amber-500/70'
                            : 'border-zinc-200 hover:border-[#1B4D20]/50 hover:shadow-md dark:border-zinc-800',
                        draggedIndex === getGlobalMemoryIndex(item)
                            ? 'scale-95 border-dashed border-[#1B4D20] opacity-30'
                            : '',
                        dropTargetIndex === getGlobalMemoryIndex(item) &&
                        draggedIndex !== getGlobalMemoryIndex(item)
                            ? 'scale-[1.02] ring-4 ring-emerald-500/60'
                            : '',
                    ]"
                    @dragstart="onDragStart($event, getGlobalMemoryIndex(item))"
                    @dragover.prevent="
                        onDragOver($event, getGlobalMemoryIndex(item))
                    "
                    @drop="onDrop($event, getGlobalMemoryIndex(item))"
                    @dragend="onDragEnd"
                >
                    <!-- Superadmin Card Actions Bar (Drag Handle, Arrow Movers, Pin) - ONLY in CMS Customizer Mode -->
                    <div
                        v-if="isCustomizerMode"
                        class="absolute right-2.5 top-2.5 z-20 flex items-center gap-1 opacity-90 transition group-hover:opacity-100"
                    >
                        <!-- Drag Handle (Active in Custom Order) -->
                        <div
                            v-if="sortBy === 'custom'"
                            class="flex cursor-grab items-center rounded-lg bg-black/70 p-1 text-white shadow-md backdrop-blur-md hover:bg-black/90 active:cursor-grabbing"
                            title="Tahan dan geser (drag) kartu ini untuk mengatur urutan"
                        >
                            <GripVertical class="h-3.5 w-3.5" />
                        </div>

                        <!-- Previous / Next Mover Buttons -->
                        <div
                            v-if="sortBy === 'custom'"
                            class="flex items-center rounded-lg bg-black/70 p-0.5 text-white shadow-md backdrop-blur-md"
                        >
                            <button
                                type="button"
                                :disabled="getGlobalMemoryIndex(item) === 0"
                                class="rounded p-1 transition hover:bg-white/20 disabled:cursor-not-allowed disabled:opacity-20"
                                title="Geser ke kiri / urutan sebelumnya"
                                @click.stop="
                                    moveCard(getGlobalMemoryIndex(item), 'prev')
                                "
                            >
                                <ChevronLeft class="h-3 w-3" />
                            </button>
                            <button
                                type="button"
                                :disabled="
                                    getGlobalMemoryIndex(item) ===
                                    memories.length - 1
                                "
                                class="rounded p-1 transition hover:bg-white/20 disabled:cursor-not-allowed disabled:opacity-20"
                                title="Geser ke kanan / urutan berikutnya"
                                @click.stop="
                                    moveCard(getGlobalMemoryIndex(item), 'next')
                                "
                            >
                                <ChevronRight class="h-3 w-3" />
                            </button>
                        </div>

                        <!-- Pin 4 Foto Teratas Toggle -->
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-[10px] font-black shadow-md backdrop-blur-md transition active:scale-95"
                            :class="
                                item.is_pinned
                                    ? 'bg-amber-500 text-zinc-950 ring-1 ring-amber-300 hover:bg-amber-400'
                                    : 'bg-black/70 text-white hover:bg-black/90'
                            "
                            :title="
                                item.is_pinned
                                    ? 'Klik untuk melepas sematan'
                                    : 'Sematkan ke 4 Foto Teratas'
                            "
                            @click.stop="togglePin(item)"
                        >
                            <Pin
                                class="h-3 w-3"
                                :class="item.is_pinned ? 'fill-current' : ''"
                            />
                            <span>{{
                                item.is_pinned ? 'Disematkan' : 'Pin'
                            }}</span>
                        </button>
                    </div>

                    <!-- Visual Card Cover / Image / Gradient Banner -->
                    <div
                        class="relative h-48 w-full cursor-pointer overflow-hidden bg-zinc-100 dark:bg-zinc-800"
                        @click="openDetailModal(item)"
                    >
                        <!-- Cover Image if exists -->
                        <img
                            v-if="item.imageUrl"
                            :src="item.imageUrl"
                            :alt="item.title"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                        />

                        <!-- Overlay Badge Pills (Top Left) -->
                        <div
                            class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5"
                        >
                            <!-- Pinned Badge Indicator -->
                            <span
                                v-if="item.is_pinned"
                                class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-amber-500 to-amber-600 px-2 py-0.5 text-[10px] font-black text-white shadow-md ring-1 ring-amber-300"
                            >
                                <Pin class="h-2.5 w-2.5 fill-current" />
                                <span>Pilihan Utama</span>
                            </span>

                            <span
                                class="rounded-lg bg-[#1B4D20] px-2.5 py-1 text-[11px] font-bold text-white shadow-sm"
                            >
                                {{ item.categoryLabel }}
                            </span>
                            <span
                                v-if="item.isUserSubmitted"
                                class="rounded-lg bg-[#F5B800] px-2 py-1 text-[10px] font-bold text-zinc-950 shadow-sm"
                            >
                                Kenangan Baru
                            </span>
                        </div>

                        <!-- Year Pill on top right (repositioned if customizer action bar is visible) -->
                        <div
                            class="absolute right-3"
                            :class="isCustomizerMode ? 'bottom-3' : 'top-3'"
                        >
                            <span
                                class="flex items-center gap-1 rounded-lg bg-black/60 px-2.5 py-1 text-[11px] font-bold text-zinc-200 backdrop-blur-md"
                            >
                                <Calendar class="h-3 w-3 text-[#F5B800]" />
                                <span>{{ item.year }}</span>
                            </span>
                        </div>

                        <!-- Hover Prompt -->
                        <div
                            class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 group-hover:opacity-100"
                        >
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-zinc-900 shadow-md"
                            >
                                <Info class="h-3.5 w-3.5 text-[#1B4D20]" />
                                <span>Lihat Kisah</span>
                            </span>
                        </div>
                    </div>

                    <!-- Card Content Body -->
                    <div class="flex flex-1 flex-col p-5">
                        <!-- Location & Subtitle -->
                        <div
                            class="mb-2 flex items-center gap-1.5 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            <MapPin
                                class="h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                            <span class="truncate">{{ item.location }}</span>
                        </div>

                        <!-- Title -->
                        <h3
                            class="cursor-pointer text-base font-extrabold text-zinc-900 transition hover:text-[#1B4D20] dark:text-white dark:hover:text-[#F5B800]"
                            @click="openDetailModal(item)"
                        >
                            {{ item.title }}
                        </h3>

                        <!-- Summary -->
                        <p
                            class="mt-2 line-clamp-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                        >
                            {{ item.summary }}
                        </p>

                        <!-- Figure / Dzuriah tag -->
                        <div
                            class="mt-4 flex items-center gap-2 rounded-xl bg-zinc-50 p-2.5 text-xs dark:bg-zinc-800/60"
                        >
                            <Users
                                class="h-4 w-4 flex-shrink-0 text-zinc-400 dark:text-zinc-500"
                            />
                            <span
                                class="truncate font-medium text-zinc-700 dark:text-zinc-300"
                            >
                                {{ item.figure }}
                            </span>
                        </div>

                        <!-- Card Footer: Verification & Interactive Actions -->
                        <div
                            class="mt-4 flex items-center justify-between border-t border-zinc-100 pt-3 text-xs dark:border-zinc-800"
                        >
                            <div
                                class="flex items-center gap-1 text-[11px] font-semibold text-emerald-700 dark:text-emerald-400"
                            >
                                <ShieldCheck class="h-3.5 w-3.5" />
                                <span>Sah & Terverifikasi</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    class="flex items-center gap-1 text-xs text-zinc-500 transition hover:text-red-600 dark:text-zinc-400 dark:hover:text-red-400"
                                    title="Suka Kenangan Ini"
                                    @click="toggleLike(item)"
                                >
                                    <Heart class="h-3.5 w-3.5" />
                                    <span>{{ item.likesCount }}</span>
                                </button>

                                <button
                                    type="button"
                                    class="rounded-lg bg-zinc-100 px-2.5 py-1 text-xs font-bold text-zinc-800 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                    @click="openDetailModal(item)"
                                >
                                    Buka
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Pagination Controls & Jump to Next Section Bar -->
            <div
                v-if="sortedAndFilteredMemories.length > 0"
                class="mt-10 flex flex-col gap-6"
            >
                <!-- Pagination Toolbar (Strictly 8 Foto per Halaman) -->
                <div
                    class="shadow-xs flex flex-col items-center justify-between gap-4 rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900/90 sm:flex-row"
                >
                    <!-- Left: Counter (Strictly 8 Foto per Halaman) -->
                    <div
                        class="flex flex-wrap items-center gap-2.5 text-xs text-zinc-600 dark:text-zinc-400"
                    >
                        <span>
                            Menampilkan
                            <strong
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{ pageStartIndex }}–{{ pageEndIndex }}
                            </strong>
                            dari
                            <strong
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{ totalMemoriesCount }}
                            </strong>
                            kenangan
                        </span>

                        <span
                            class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300"
                        >
                            8 foto per halaman
                        </span>
                    </div>

                    <!-- Right: Numbered Page Navigation Buttons -->
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            :disabled="currentPage === 1"
                            class="shadow-2xs inline-flex items-center gap-1 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            @click="goToPage(currentPage - 1)"
                        >
                            <ChevronLeft class="h-3.5 w-3.5" />
                            <span>Sebelumnya</span>
                        </button>

                        <div class="flex items-center gap-1">
                            <button
                                v-for="page in visiblePages"
                                :key="page"
                                type="button"
                                class="h-8 min-w-[32px] rounded-xl px-2 text-xs font-bold transition"
                                :class="[
                                    currentPage === page
                                        ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700',
                                ]"
                                @click="goToPage(page)"
                            >
                                {{ page }}
                            </button>
                        </div>

                        <button
                            type="button"
                            class="shadow-2xs inline-flex items-center gap-1 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            @click="goToPage(currentPage + 1)"
                        >
                            <span>{{
                                currentPage === totalPages
                                    ? 'Ke Section 2'
                                    : 'Selanjutnya'
                            }}</span>
                            <ChevronRight
                                v-if="currentPage < totalPages"
                                class="h-3.5 w-3.5"
                            />
                            <ArrowDown v-else class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>

                <!-- Next Section Navigation Card ("Pagination ke section selanjutnya") -->
                <div
                    class="flex flex-col items-center justify-between gap-4 rounded-2xl border-2 border-emerald-300 bg-gradient-to-r from-emerald-50 via-white to-amber-50/60 p-5 shadow-sm transition hover:border-emerald-400 dark:border-emerald-800 dark:from-emerald-950/40 dark:via-zinc-900/60 dark:to-amber-950/30 sm:flex-row"
                >
                    <div class="flex items-center gap-3.5">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-md dark:bg-[#F5B800] dark:text-zinc-950"
                        >
                            <Camera class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="rounded-md bg-emerald-800 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white dark:bg-[#F5B800] dark:text-zinc-950"
                                >
                                    Pagination Antar-Bagian
                                </span>
                                <h4
                                    class="text-sm font-bold text-zinc-900 dark:text-white sm:text-base"
                                >
                                    Lanjut ke Section 2: Titipkan Kenangan
                                    Keluarga
                                </h4>
                            </div>
                            <p
                                class="mt-0.5 text-xs text-zinc-600 dark:text-zinc-400"
                            >
                                Selesai melihat foto di Section 1? Anda dapat
                                membuka halaman berikutnya atau langsung
                                melompat ke formulir Section 2.
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full items-center gap-2 sm:w-auto">
                        <button
                            v-if="currentPage < totalPages"
                            type="button"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 sm:flex-none"
                            @click="goToPage(currentPage + 1)"
                        >
                            <span>Hal {{ currentPage + 1 }} (8 Foto)</span>
                            <ChevronRight class="h-3.5 w-3.5" />
                        </button>

                        <button
                            type="button"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720] sm:flex-none"
                            @click="scrollToNextSection"
                        >
                            <span>Lanjut ke Section 2</span>
                            <ArrowDown class="h-4 w-4 animate-bounce" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Section 2: Banner Kirim Kenangan Keluarga (Matching Tentang Kami Style) -->
            <div
                id="section-kirim-kenangan"
                class="mt-16 scroll-mt-24 rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <div
                    class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 pb-4 dark:border-zinc-800"
                >
                    <div class="flex items-center gap-2">
                        <span
                            class="rounded-md bg-emerald-700 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-white dark:bg-[#F5B800] dark:text-zinc-950"
                        >
                            Section 2 dari 2
                        </span>
                        <span class="text-xs text-zinc-500 dark:text-zinc-400">
                            Khazanah & Partisipasi Dzuriah
                        </span>
                    </div>

                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-1.5 text-xs font-semibold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                        @click="scrollToGalleryTop"
                    >
                        <ArrowUp class="h-3.5 w-3.5" />
                        <span>Kembali ke Galeri Foto (Section 1)</span>
                    </button>
                </div>
                <div class="grid items-center gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-[#1B4D20]/10 px-3 py-1 text-xs font-bold text-[#1B4D20] dark:bg-[#F5B800]/10 dark:text-[#F5B800]"
                        >
                            <Camera class="h-4 w-4" />
                            <span>Pelestarian Kenangan Dzuriah</span>
                        </div>
                        <h2
                            class="mt-3 text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-3xl"
                        >
                            Apakah Anda Memiliki Foto Leluhur atau Dokumen
                            Silsilah?
                        </h2>
                        <p
                            class="mt-3 text-sm leading-relaxed text-zinc-600 dark:text-zinc-300"
                        >
                            Jangan biarkan kisah dan potret leluhur kita hilang
                            ditelan zaman (<em>ulah pareumeun obor</em>). Wargi
                            keluarga besar Sukapura dapat menitipkan foto makam
                            leluhur, naskah piagam kuno, pohon silsilah
                            keluarga, maupun foto pertemuan wargi agar tersimpan
                            aman dalam khazanah arsip digital KWS.
                        </p>
                        <div
                            class="mt-4 flex flex-wrap items-center gap-4 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            <span class="flex items-center gap-1.5">
                                <CheckCircle2
                                    class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                Kurasi resmi oleh Dewan Arsiparis KWS
                            </span>
                            <span class="flex items-center gap-1.5">
                                <CheckCircle2
                                    class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                Aman & terlindungi hak cipta keluarga
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 lg:col-span-4 lg:items-end">
                        <button
                            type="button"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#1B4D20] px-6 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720] sm:w-auto"
                            @click="isUploadModalOpen = true"
                        >
                            <Upload class="h-4 w-4" />
                            <span>Titipkan Kenangan Sekarang</span>
                        </button>
                        <button
                            type="button"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-zinc-300 bg-white px-5 py-3 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:w-auto"
                            @click="openWhatsAppArchivist(memories[0])"
                        >
                            <MessageCircle class="h-4 w-4 text-emerald-600" />
                            <span>Kirim Melalui WhatsApp Sekretariat</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL 1: Detail Kenangan (Lightbox) -->
        <div
            v-if="activeDetailMemory"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm sm:p-6"
            @keydown.esc="closeDetailModal"
        >
            <div
                class="relative max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900 sm:p-8"
            >
                <!-- Close Button -->
                <button
                    type="button"
                    class="absolute right-5 top-5 rounded-full bg-zinc-100 p-2 text-zinc-500 transition hover:bg-zinc-200 hover:text-zinc-900 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white"
                    @click="closeDetailModal"
                >
                    <X class="h-5 w-5" />
                </button>

                <!-- Header Modal Banner -->
                <div
                    class="relative mb-6 h-64 w-full overflow-hidden rounded-2xl bg-gradient-to-br"
                    :class="activeDetailMemory.gradient"
                >
                    <img
                        v-if="activeDetailMemory.imageUrl"
                        :src="activeDetailMemory.imageUrl"
                        :alt="activeDetailMemory.title"
                        class="h-full w-full object-cover opacity-75"
                    />
                    <div
                        class="absolute bottom-4 left-4 right-4 flex items-end justify-between"
                    >
                        <span
                            class="rounded-xl bg-black/80 px-3 py-1.5 text-xs font-bold text-[#F5B800] backdrop-blur-md"
                        >
                            {{ activeDetailMemory.categoryLabel }}
                        </span>
                        <span
                            class="rounded-xl bg-black/80 px-3 py-1.5 text-xs font-bold text-white backdrop-blur-md"
                        >
                            {{ activeDetailMemory.year }}
                        </span>
                    </div>
                </div>

                <!-- Title & Provenance -->
                <div class="mb-4">
                    <span
                        class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400"
                    >
                        {{ activeDetailMemory.badge }}
                    </span>
                    <h2
                        class="mt-1 text-2xl font-black text-zinc-900 dark:text-white sm:text-3xl"
                    >
                        {{ activeDetailMemory.title }}
                    </h2>
                    <div
                        class="mt-2 flex flex-wrap items-center gap-4 text-xs text-zinc-500 dark:text-zinc-400"
                    >
                        <span class="flex items-center gap-1">
                            <MapPin
                                class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                            {{ activeDetailMemory.location }}
                        </span>
                        <span>•</span>
                        <span class="flex items-center gap-1">
                            <Users class="h-3.5 w-3.5" />
                            {{ activeDetailMemory.figure }}
                        </span>
                    </div>
                </div>

                <!-- Deep Narrative Text -->
                <div
                    class="rounded-2xl border border-zinc-100 bg-zinc-50 p-5 text-sm leading-relaxed text-zinc-700 dark:border-zinc-800/80 dark:bg-zinc-800/50 dark:text-zinc-300"
                >
                    <h4
                        class="mb-2 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                    >
                        Riwayat & Kisah Sejarah:
                    </h4>
                    <p class="whitespace-pre-line">
                        {{ activeDetailMemory.description }}
                    </p>
                </div>

                <!-- Provenance & Archivist Verification -->
                <div
                    class="mt-6 flex flex-col gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-950/60 dark:bg-emerald-950/30 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div
                        class="flex items-center gap-2.5 text-xs text-emerald-900 dark:text-emerald-300"
                    >
                        <ShieldCheck
                            class="h-5 w-5 flex-shrink-0 text-emerald-600 dark:text-emerald-400"
                        />
                        <div>
                            <div class="font-bold">
                                {{ activeDetailMemory.verifiedStatus }}
                            </div>
                            <div
                                class="text-[11px] text-emerald-700 dark:text-emerald-400/80"
                            >
                                Divalidasi berdasarkan Piagam & Naskah Sah
                                Sukapura
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-zinc-800 shadow-sm transition hover:bg-zinc-100 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            @click="toggleLike(activeDetailMemory)"
                        >
                            <Heart class="h-4 w-4 text-red-500" />
                            <span
                                >{{ activeDetailMemory.likesCount }} Suka</span
                            >
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950"
                            @click="openWhatsAppArchivist(activeDetailMemory)"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>Diskusi Arsip</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL 2: Unggah / Titipkan Kenangan Keluarga -->
        <div
            v-if="isUploadModalOpen"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm sm:p-6"
            @keydown.esc="resetUploadForm"
        >
            <div
                class="relative max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900 sm:p-8"
            >
                <button
                    type="button"
                    class="absolute right-5 top-5 rounded-full bg-zinc-100 p-2 text-zinc-500 transition hover:bg-zinc-200 hover:text-zinc-900 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white"
                    @click="resetUploadForm"
                >
                    <X class="h-5 w-5" />
                </button>

                <!-- Header Form -->
                <div class="mb-6">
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-[#1B4D20]/10 px-3 py-1 text-xs font-bold text-[#1B4D20] dark:bg-[#F5B800]/10 dark:text-[#F5B800]"
                    >
                        <Camera class="h-4 w-4" />
                        <span>Formulir Titip Kenangan</span>
                    </div>
                    <h2
                        class="mt-2 text-2xl font-black text-zinc-900 dark:text-white"
                    >
                        Titipkan Kenangan Keluarga Sukapura
                    </h2>
                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                        Unggah potret, naskah, atau kisah sejarah keluarga Anda
                        agar menjadi warisan abadi bagi seluruh dzuriah
                        Sukapura.
                    </p>
                </div>

                <!-- Success Alert -->
                <div
                    v-if="submissionSuccess"
                    class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-center dark:border-emerald-950/60 dark:bg-emerald-950/40"
                >
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-900/50 dark:text-emerald-400"
                    >
                        <CheckCircle2 class="h-6 w-6" />
                    </div>
                    <h3
                        class="mt-3 text-base font-bold text-emerald-900 dark:text-emerald-300"
                    >
                        Terima Kasih! Kenangan Berhasil Disimpan
                    </h3>
                    <p
                        class="mt-2 text-xs leading-relaxed text-emerald-800 dark:text-emerald-400"
                    >
                        Kenangan Anda telah ditambahkan ke galeri dan akan
                        ditinjau oleh Dewan Arsiparis KWS. Untuk koordinasi
                        naskah fisik, Anda juga dapat menghubungi sekretariat
                        melalui WhatsApp.
                    </p>
                    <div class="mt-5 flex justify-center gap-3">
                        <button
                            type="button"
                            class="rounded-xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950"
                            @click="resetUploadForm"
                        >
                            Tutup & Lihat di Galeri
                        </button>
                    </div>
                </div>

                <!-- Input Form -->
                <form
                    v-else
                    class="space-y-4"
                    @submit.prevent="submitNewMemory"
                >
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                Nama Lengkap Anggota / Wargi *
                            </label>
                            <input
                                v-model="newMemorySubmitter"
                                type="text"
                                required
                                placeholder="Contoh: Raden Asep Wiradadaha"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                Garis Silsilah / Trah *
                            </label>
                            <input
                                v-model="newMemoryLineage"
                                type="text"
                                required
                                placeholder="Contoh: Keturunan Dalem Wiradadaha IV (Manonjaya)"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                        </div>
                    </div>

                    <div>
                        <label
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            Judul Kenangan / Dokumen *
                        </label>
                        <input
                            v-model="newMemoryTitle"
                            type="text"
                            required
                            placeholder="Contoh: Foto Makam Dalem Wiradadaha di Leuwiloa (1975)"
                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                        />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                Kategori *
                            </label>
                            <select
                                v-model="newMemoryCategory"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option value="foto_lawas">
                                    Foto Lawas Menak
                                </option>
                                <option value="situs">Situs & Kabuyutan</option>
                                <option value="naskah">
                                    Naskah & Piagam Kuno
                                </option>
                                <option value="silaturahmi">
                                    Silaturahmi Akbar
                                </option>
                                <option value="pusaka">Pusaka & Artefak</option>
                            </select>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                Tahun / Periode
                            </label>
                            <input
                                v-model="newMemoryYear"
                                type="text"
                                placeholder="Contoh: 1968 / Abad ke-19"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                Lokasi Dokumen / Foto
                            </label>
                            <input
                                v-model="newMemoryLocation"
                                type="text"
                                placeholder="Contoh: Manonjaya, Tasikmalaya"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                        </div>
                    </div>

                    <!-- Upload Foto / Preview -->
                    <div>
                        <label
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            Pilih Foto / Dokumen Scan (Opsional)
                        </label>
                        <div
                            class="mt-1.5 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-zinc-300 p-4 transition hover:border-[#1B4D20] dark:border-zinc-700 dark:hover:border-[#F5B800]"
                        >
                            <div
                                v-if="newMemoryImagePreview"
                                class="relative h-40 w-full overflow-hidden rounded-xl"
                            >
                                <img
                                    :src="newMemoryImagePreview"
                                    alt="Preview Foto"
                                    class="h-full w-full object-cover"
                                />
                                <button
                                    type="button"
                                    class="absolute right-2 top-2 rounded-full bg-black/70 p-1 text-white hover:bg-black"
                                    @click="newMemoryImagePreview = null"
                                >
                                    <X class="h-4 w-4" />
                                </button>
                            </div>
                            <div v-else class="text-center">
                                <ImageIcon
                                    class="mx-auto h-8 w-8 text-zinc-400"
                                />
                                <label
                                    class="mt-2 inline-block cursor-pointer text-xs font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                                >
                                    Pilih Berkas dari HP / Komputer
                                    <input
                                        type="file"
                                        accept="image/*,.pdf"
                                        class="hidden"
                                        @change="handleImageUpload"
                                    />
                                </label>
                                <p class="text-[11px] text-zinc-400">
                                    Format JPG, PNG, WEBP hingga 10 MB
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            Kisah di Balik Kenangan & Asal-usul *
                        </label>
                        <textarea
                            v-model="newMemoryStory"
                            rows="4"
                            required
                            placeholder="Tuliskan kisah lengkap mengenai foto ini: siapa saja tokoh di dalamnya, kapan diabadikan, serta kaitannya dengan sejarah Kadipaten Sukapura..."
                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white p-3 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                        />
                    </div>

                    <div>
                        <label
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            Nomor WhatsApp Anda (Untuk Konfirmasi Arsip)
                        </label>
                        <input
                            v-model="newMemoryPhone"
                            type="tel"
                            placeholder="Contoh: 081234567890"
                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                        />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3">
                        <button
                            type="button"
                            class="rounded-xl px-4 py-2 text-xs font-bold text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800"
                            @click="resetUploadForm"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-[#123616] disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720]"
                        >
                            <Upload class="h-4 w-4" />
                            <span>{{
                                isSubmitting
                                    ? 'Menyimpan Kenangan...'
                                    : 'Simpan Kenangan'
                            }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Edit Modal Popup for Live Customizer -->
        <Teleport to="body">
            <div
                v-if="isCustomizerMode && showQuickEditModal"
                class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
                role="dialog"
                aria-modal="true"
            >
                <!-- Backdrop -->
                <div
                    class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                    @click="showQuickEditModal = false"
                />

                <!-- Modal Dialog Container -->
                <div
                    class="relative z-10 flex max-h-[85vh] w-full max-w-xl flex-col rounded-3xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Modal Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 p-5 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/10 dark:text-[#F5B800]"
                            >
                                <Pencil class="h-5 w-5" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3
                                        class="text-sm font-extrabold text-zinc-900 dark:text-white"
                                    >
                                        {{ quickEditTitle }}
                                    </h3>
                                    <span
                                        class="hidden rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 sm:inline-flex"
                                    >
                                        ✓ Editor Kiri Terbuka
                                    </span>
                                </div>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan langsung tersinkronisasi ke
                                    pratinjau dan inspektor CMS di sebelah kiri.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-2 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            title="Tutup Modal"
                            @click="showQuickEditModal = false"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <!-- Modal Body (Form Inputs) -->
                    <div class="space-y-4 overflow-y-auto p-5 text-left">
                        <div
                            v-for="field in quickEditFields"
                            :key="field.key"
                            class="space-y-1.5"
                        >
                            <label
                                :for="'quick-' + field.key"
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                {{ field.label }}
                            </label>
                            <textarea
                                v-if="field.type === 'textarea'"
                                :id="'quick-' + field.key"
                                v-model="field.value"
                                rows="3"
                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white p-3 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:outline-none focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]/20"
                                @input="
                                    onQuickFieldChange(field.key, field.value)
                                "
                            />
                            <input
                                v-else
                                :id="'quick-' + field.key"
                                v-model="field.value"
                                type="text"
                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-zinc-900 transition focus:border-[#1B4D20] focus:outline-none focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]/20"
                                @input="
                                    onQuickFieldChange(field.key, field.value)
                                "
                            />
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div
                        class="flex items-center justify-between border-t border-zinc-100 p-4 dark:border-zinc-800"
                    >
                        <button
                            type="button"
                            class="shadow-2xs rounded-xl border border-zinc-200 bg-white px-3.5 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                            @click="showQuickEditModal = false"
                        >
                            Lanjutkan di Editor Kiri
                        </button>
                        <button
                            type="button"
                            class="shadow-xs inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="showQuickEditModal = false"
                        >
                            <Check class="h-3.5 w-3.5" />
                            <span>Selesai & Simpan Pratinjau</span>
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- Floating Toast Notification for Reorder & Pin -->
        <Teleport to="body">
            <transition
                enter-active-class="transform ease-out duration-300 transition"
                enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
                enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
                leave-active-class="transition ease-in duration-200"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="toastMessage"
                    class="fixed bottom-6 right-6 z-[9999] flex items-center gap-2 rounded-2xl bg-[#1B4D20] px-4 py-3 text-xs font-bold text-white shadow-2xl ring-2 ring-emerald-400/40 dark:bg-[#F5B800] dark:text-zinc-950"
                >
                    <CheckCircle2
                        class="h-4 w-4 text-[#F5B800] dark:text-zinc-950"
                    />
                    <span>{{ toastMessage }}</span>
                </div>
            </transition>
        </Teleport>
    </PublicLayout>
</template>
