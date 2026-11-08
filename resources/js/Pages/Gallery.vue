<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import {
    Calendar,
    Camera,
    CheckCircle2,
    Clock,
    Filter,
    Heart,
    Image as ImageIcon,
    Info,
    Landmark,
    MapPin,
    MessageCircle,
    PlusCircle,
    Search,
    ShieldCheck,
    Sparkles,
    TreeDeciduous,
    Upload,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const { t } = useLocale();

interface GalleryMemory {
    id: string;
    title: string;
    category: 'situs' | 'naskah' | 'silaturahmi' | 'pusaka' | 'foto_lawas';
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
}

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
];

const memories = ref<GalleryMemory[]>([...initialMemories]);

// State Filter & Pencarian
const selectedCategory = ref<string>('all');
const searchQuery = ref<string>('');

const categories = [
    { key: 'all', label: 'Semua Kenangan' },
    { key: 'situs', label: 'Situs & Kabuyutan' },
    { key: 'naskah', label: 'Naskah & Piagam' },
    { key: 'silaturahmi', label: 'Silaturahmi Akbar' },
    { key: 'pusaka', label: 'Pusaka & Artefak' },
    { key: 'foto_lawas', label: 'Foto Lawas Menak' },
];

const filteredMemories = computed(() => {
    return memories.value.filter((item) => {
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

            <!-- Hero Header Box (Matching Tentang Kami Style) -->
            <div
                class="mb-8 overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <div
                    class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between"
                >
                    <div class="max-w-3xl">
                        <h1
                            class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                        >
                            Galeri Kenangan Sukapura
                        </h1>

                        <p
                            class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                        >
                            Khazanah Leluhur & Memori Paguyuban — Cikal Bakal Sejarah
                            Sukapura & Tasikmalaya Sejak 1632
                        </p>

                        <p
                            class="mt-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                        >
                            Ruang arsip digital untuk merawat dan melestarikan
                            setiap memori, potret makam leluhur, naskah piagam
                            bupati, artefak pusaka Wiradadaha, serta momen
                            silaturahmi akbar dzuriah KWS lintas generasi.
                        </p>
                    </div>

                    <!-- Call To Action Buttons (Clean & Sleek) -->
                    <div
                        class="flex flex-wrap items-center gap-2.5 sm:shrink-0"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:bg-[#123616] hover:scale-[1.02] active:scale-[0.98] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720]"
                            @click="isUploadModalOpen = true"
                        >
                            <PlusCircle class="h-4 w-4 text-[#F5B800] dark:text-zinc-950" />
                            <span>+ Titipkan Kenangan</span>
                        </button>

                        <a
                            href="https://wa.me/6281234567890?text=Halo%20Pengurus%20KWS,%20saya%20ingin%20mengirimkan%20arsip%20foto%20leluhur%20Sukapura."
                            target="_blank"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-zinc-700 shadow-2xs transition hover:border-[#1B4D20]/40 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                        >
                            <MessageCircle class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]" />
                            <span>Konsultasi WA</span>
                        </a>
                    </div>
                </div>

                <!-- Quick Metadata Highlights (Matching Tentang Kami) -->
                <div
                    class="mt-6 grid grid-cols-2 gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-400 sm:grid-cols-4"
                >
                    <div class="flex items-center gap-2">
                        <Clock
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                4 Abad
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Warisan Silsilah
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <Calendar
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                Tahun 1920
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Paguyuban Didirikan
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <Landmark
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                Sukapura, Tasik
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Pusat Arsip Sejarah
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <TreeDeciduous
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                Lintas Generasi
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Ribuan Dzuriah Wargi
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Toolbar -->
            <div
                class="mb-8 flex flex-col gap-4 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 lg:flex-row lg:items-center lg:justify-between"
            >
                <!-- Category Tabs -->
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        v-for="cat in categories"
                        :key="cat.key"
                        type="button"
                        class="rounded-xl px-3.5 py-2 text-xs font-semibold transition-all duration-200"
                        :class="[
                            selectedCategory === cat.key
                                ? 'bg-[#1B4D20] text-white shadow-md dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800/80 dark:text-zinc-300 dark:hover:bg-zinc-700/80',
                        ]"
                        @click="selectedCategory = cat.key"
                    >
                        {{ cat.label }}
                    </button>
                </div>

                <!-- Live Search Box -->
                <div class="relative w-full lg:max-w-xs">
                    <Search
                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari kenangan, situs, tahun..."
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50/80 py-2 pl-9 pr-8 text-xs text-zinc-900 placeholder-zinc-400 focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:placeholder-zinc-400 dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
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

            <!-- Active Results Counter -->
            <div
                class="mb-6 flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400"
            >
                <span>
                    Menampilkan
                    <strong>{{ filteredMemories.length }}</strong> kenangan
                    <span v-if="selectedCategory !== 'all'">
                        dalam kategori
                        <em>{{
                            categories.find((c) => c.key === selectedCategory)
                                ?.label
                        }}</em>
                    </span>
                </span>
                <span v-if="searchQuery">
                    Pencarian: "<em>{{ searchQuery }}</em
                    >"
                </span>
            </div>

            <!-- Empty State if No Matches -->
            <div
                v-if="filteredMemories.length === 0"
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
                class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
            >
                <article
                    v-for="item in filteredMemories"
                    :key="item.id"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#1B4D20]/50 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900"
                >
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

                        <!-- Overlay Badge Pills -->
                        <div
                            class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5"
                        >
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

                        <!-- Year Pill on top right -->
                        <div class="absolute right-3 top-3">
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

            <!-- Section 2: Banner Kirim Kenangan Keluarga (Matching Tentang Kami Style) -->
            <div
                class="mt-16 rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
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
    </PublicLayout>
</template>
