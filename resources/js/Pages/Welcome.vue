<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    Info,
    Mail,
    MapPin,
    MessageCircle,
    Phone,
    RotateCcw,
    Search,
    Star,
    TreeDeciduous,
    Users,
    X,
    ZoomIn,
    ZoomOut,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

interface FamilyMember {
    id: number;
    name: string;
    alias?: string;
    gender: 'male' | 'female';
    generation: number;
    birthDate?: string;
    birthPlace?: string;
    spouse?: string;
    parents?: string;
    childrenCount?: number;
    notes?: string;
    children?: FamilyMember[];
}

interface SlideItem {
    id: number;
    title: string;
    subtitle: string;
    caption: string;
    generationBadge: string;
    image: string;
    accentWord: string;
}

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();

// ==========================================
// HERO SLIDER STATE & LOGIC
// ==========================================
const currentSlide = ref(0);
const isSliderHovered = ref(false);
let sliderInterval: ReturnType<typeof setInterval> | null = null;

const slides: SlideItem[] = [
    {
        id: 1,
        title: 'Mbah Sukopuro',
        subtitle: 'Perintis Garis Keturunan',
        caption:
            'Leluhur pendiri keluarga besar Sukopuro. Tonggak awal sejarah, nilai luhur, dan ikatan trah yang kita rawat bersama.',
        generationBadge: 'Generasi 1 • Akar Keluarga',
        image: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=80',
        accentWord: 'Leluhur',
    },
    {
        id: 2,
        title: 'H. Ahmad Sukopuro & Hj. Aminah',
        subtitle: 'Pilar Penerus & Pendidik',
        caption:
            'Membina generasi kedua dengan keteladanan, memperluas cabang keluarga, dan menjaga silaturahmi tetap guyub rukun.',
        generationBadge: 'Generasi 2 • Cabang Utama',
        image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=80',
        accentWord: 'Keluarga',
    },
    {
        id: 3,
        title: 'Generasi Muda KWS',
        subtitle: 'Penjaga Warisan di Era Modern',
        caption:
            'Meneruskan semangat gotong royong melalui arsip silsilah digital agar anak cucu kelak senantiasa mengenal akarnya.',
        generationBadge: 'Generasi 3 & 4 • Tunas Masa Depan',
        image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=80',
        accentWord: 'Generasi',
    },
];

function nextSlide() {
    currentSlide.value = (currentSlide.value + 1) % slides.length;
}

function prevSlide() {
    currentSlide.value =
        (currentSlide.value - 1 + slides.length) % slides.length;
}

function goToSlide(index: number) {
    currentSlide.value = index;
}

function startSlider() {
    stopSlider();
    sliderInterval = setInterval(() => {
        if (!isSliderHovered.value) {
            nextSlide();
        }
    }, 4500);
}

function stopSlider() {
    if (sliderInterval) {
        clearInterval(sliderInterval);
        sliderInterval = null;
    }
}

// ==========================================
// SEARCH & INTERACTIVE TREE STATE
// ==========================================
const searchQuery = ref('');
const isSearchOpen = ref(false);
const activeTab = ref<'preview' | 'empty'>('preview');
const openFaqIndex = ref<number | null>(0);
const selectedMember = ref<FamilyMember | null>(null);
const zoomLevel = ref(1);

const demoTree: FamilyMember = {
    id: 1,
    name: 'Mbah Sukopuro',
    alias: 'Generasi Pertama (Pendiri)',
    gender: 'male',
    generation: 1,
    birthDate: '1935',
    birthPlace: 'Sukopuro',
    spouse: 'Ny. Sukopuro',
    childrenCount: 3,
    notes: 'Leluhur perintis keluarga besar Sukopuro yang menjadi akar keturunan seluruh warga trah.',
    children: [
        {
            id: 2,
            name: 'H. Ahmad Sukopuro',
            alias: 'Putra Sulung',
            gender: 'male',
            generation: 2,
            birthDate: '1960',
            birthPlace: 'Sukopuro',
            spouse: 'Hj. Siti Aminah',
            parents: 'Mbah Sukopuro & Ny. Sukopuro',
            childrenCount: 2,
            notes: 'Tokoh masyarakat dan pembina paguyuban keluarga besar.',
            children: [
                {
                    id: 5,
                    name: 'Fikri Haikal',
                    alias: 'Cucu Pertama',
                    gender: 'male',
                    generation: 3,
                    birthDate: '1988',
                    birthPlace: 'Malang',
                    parents: 'H. Ahmad Sukopuro & Hj. Siti Aminah',
                    notes: 'Generasi penerus yang menginisiasi digitalisasi silsilah KWS.',
                },
                {
                    id: 6,
                    name: 'Aisyah Putri',
                    alias: 'Cucu Kedua',
                    gender: 'female',
                    generation: 3,
                    birthDate: '1992',
                    birthPlace: 'Surabaya',
                    spouse: 'Budi Santoso',
                    parents: 'H. Ahmad Sukopuro & Hj. Siti Aminah',
                    notes: 'Alumni Universitas Brawijaya, aktif dalam dokumentasi arsip.',
                },
            ],
        },
        {
            id: 3,
            name: 'Hj. Fatimah',
            alias: 'Putri Kedua',
            gender: 'female',
            generation: 2,
            birthDate: '1964',
            birthPlace: 'Sukopuro',
            spouse: 'H. Ridwan',
            parents: 'Mbah Sukopuro & Ny. Sukopuro',
            childrenCount: 1,
            notes: 'Pendidik dan pemerhati catatan riwayat keluarga.',
            children: [
                {
                    id: 7,
                    name: 'Rizky Ramadhan',
                    alias: 'Cucu Ketiga',
                    gender: 'male',
                    generation: 3,
                    birthDate: '1995',
                    birthPlace: 'Malang',
                    parents: 'H. Ridwan & Hj. Fatimah',
                    notes: 'Praktisi teknologi dan pengembang arsip silsilah.',
                },
            ],
        },
        {
            id: 4,
            name: 'Drs. Bambang',
            alias: 'Putra Bungsu',
            gender: 'male',
            generation: 2,
            birthDate: '1970',
            birthPlace: 'Sukopuro',
            spouse: 'Ratna Dewi',
            parents: 'Mbah Sukopuro & Ny. Sukopuro',
            childrenCount: 1,
            notes: 'Wiraswasta di bidang kerajinan dan pegiat kebudayaan desa.',
            children: [
                {
                    id: 8,
                    name: 'Dimas Kurnia',
                    alias: 'Cucu Keempat',
                    gender: 'male',
                    generation: 3,
                    birthDate: '2001',
                    birthPlace: 'Sukopuro',
                    parents: 'Drs. Bambang & Ratna Dewi',
                    notes: 'Generasi muda yang sedang menempuh pendidikan perguruan tinggi.',
                },
            ],
        },
    ],
};

function flattenMembers(member: FamilyMember): FamilyMember[] {
    const list: FamilyMember[] = [member];
    if (member.children && member.children.length > 0) {
        for (const child of member.children) {
            list.push(...flattenMembers(child));
        }
    }
    return list;
}

const allMembers = computed(() => flattenMembers(demoTree));

const searchResults = computed(() => {
    if (!searchQuery.value.trim()) {
        return [];
    }
    const q = searchQuery.value.toLowerCase();
    return allMembers.value.filter(
        (m) =>
            m.name.toLowerCase().includes(q) ||
            (m.alias && m.alias.toLowerCase().includes(q)) ||
            (m.birthPlace && m.birthPlace.toLowerCase().includes(q)),
    );
});

// FAQ Items
const faqs = [
    {
        q: 'Apa itu Silsilah Keluarga KWS?',
        a: 'Silsilah Keluarga KWS (Kumpulan Warga Sukopuro) adalah platform digital resmi yang mendokumentasikan garis keturunan, ikatan kekerabatan, dan riwayat sejarah leluhur warga Sukopuro dari generasi ke generasi.',
    },
    {
        q: 'Mengapa website ini dibuat?',
        a: 'Website ini dibuat untuk menjaga kelestarian arsip sejarah trah, mempererat tali silaturahmi antar generasi, serta memastikan generasi penerus dapat dengan mudah mengenali para leluhur dan sanak saudaranya.',
    },
    {
        q: 'Bagaimana cara membaca pohon keluarga?',
        a: 'Pohon keluarga dibaca secara vertikal dari atas ke bawah. Generasi tertua (leluhur/akar) berada di posisi paling atas, dihubungkan dengan garis keturunan ke generasi anak, cucu, cicit, dan seterusnya.',
    },
    {
        q: 'Bagaimana cara mencari anggota keluarga?',
        a: 'Gunakan kolom pencarian di bagian atas atau tombol navigasi. Ketik nama lengkap atau nama panggilan untuk melihat posisinya di diagram serta biodata lengkapnya.',
    },
    {
        q: 'Bagaimana jika nama saya belum ada di pohon keluarga?',
        a: 'Silakan gunakan tombol "Chat Admin" di formulir kontak untuk mengajukan penambahan data atau pembaruan anggota keluarga kepada pengurus silsilah.',
    },
    {
        q: 'Apakah data pribadi saya aman?',
        a: 'Ya, data disimpan secara aman dan website ini dirancang untuk dokumentasi internal keluarga besar KWS tanpa menyebarkan informasi sensitif ke pihak luar.',
    },
    {
        q: 'Bagaimana cara menambahkan foto keluarga?',
        a: 'Hubungi pengurus/admin melalui WhatsApp dengan menyertakan foto yang jelas, nama lengkap anggota keluarga, dan nomor generasi yang bersangkutan.',
    },
];

function toggleFaq(index: number) {
    openFaqIndex.value = openFaqIndex.value === index ? null : index;
}

function scrollToTree() {
    document
        .getElementById('pohon-keluarga')
        ?.scrollIntoView({ behavior: 'smooth' });
}

function scrollToFaq() {
    document
        .getElementById('faq-section')
        ?.scrollIntoView({ behavior: 'smooth' });
}

function openMemberDetail(member: FamilyMember) {
    selectedMember.value = member;
}

function closeMemberDetail() {
    selectedMember.value = null;
}

function zoomIn() {
    if (zoomLevel.value < 1.4) {
        zoomLevel.value = +(zoomLevel.value + 0.1).toFixed(1);
    }
}

function zoomOut() {
    if (zoomLevel.value > 0.7) {
        zoomLevel.value = +(zoomLevel.value - 0.1).toFixed(1);
    }
}

function resetZoom() {
    zoomLevel.value = 1;
}

onMounted(() => {
    startSlider();
});

onUnmounted(() => {
    stopSlider();
});
</script>

<template>
    <Head title="KWS Silsilah Keluarga - Jelajahi Silsilah, Kenali Akar" />

    <!-- Main Outer Wrapper: Deep Charcoal Canvas with Warm Amber Accents (Reference Design Aesthetic) -->
    <div
        class="min-h-screen bg-[#111114] text-zinc-100 antialiased selection:bg-[#FF5722] selection:text-white"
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
        <!-- Top Ambient Glow -->
        <div
            class="pointer-events-none fixed inset-x-0 top-0 h-96 bg-gradient-to-b from-[#FF5722]/10 via-transparent to-transparent blur-3xl"
        ></div>

        <div
            class="relative mx-auto max-w-7xl px-3 pt-4 sm:px-6 sm:pt-6 lg:px-8"
        >
            <!-- ============================================================== -->
            <!-- HERO CONTAINER CARD (Light Background with Graph Grid Pattern) -->
            <!-- ============================================================== -->
            <div
                class="relative overflow-hidden rounded-[2.5rem] bg-white text-zinc-900 shadow-2xl transition-all sm:rounded-[3rem]"
                style="
                    background-image:
                        linear-gradient(
                            to right,
                            rgba(0, 0, 0, 0.04) 1px,
                            transparent 1px
                        ),
                        linear-gradient(
                            to bottom,
                            rgba(0, 0, 0, 0.04) 1px,
                            transparent 1px
                        );
                    background-size: 36px 36px;
                "
            >
                <!-- TOP EMBEDDED NAVIGATION BAR (Capsule Pill Style) -->
                <div class="px-4 pt-4 sm:px-8 sm:pt-6">
                    <nav
                        class="mx-auto flex max-w-4xl items-center justify-between rounded-full bg-zinc-900/90 px-4 py-2 text-white shadow-lg backdrop-blur-md sm:px-6 sm:py-2.5"
                    >
                        <!-- Left Navigation Links -->
                        <div
                            class="flex items-center gap-4 text-xs font-medium sm:gap-6 sm:text-sm"
                        >
                            <a
                                href="#about-kws"
                                class="text-zinc-300 transition hover:text-white"
                                >Tentang Kami</a
                            >
                            <a
                                href="#hubungi-kami"
                                class="text-zinc-300 transition hover:text-white"
                                >Kontak</a
                            >
                        </div>

                        <!-- Center Brand Logo -->
                        <a href="#" class="flex items-center gap-1.5 px-2">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FF5722] text-sm font-black text-white shadow-sm"
                            >
                                K
                            </span>
                            <span
                                class="text-base font-extrabold tracking-tight text-white sm:text-lg"
                            >
                                Silsilah<span class="text-[#FF5722]">-KWS</span>
                            </span>
                        </a>

                        <!-- Right Navigation Links -->
                        <div
                            class="flex items-center gap-3 text-xs font-medium sm:gap-5 sm:text-sm"
                        >
                            <button
                                type="button"
                                class="text-zinc-300 transition hover:text-white"
                                @click="scrollToTree"
                            >
                                Pohon Silsilah
                            </button>
                            <button
                                type="button"
                                class="text-zinc-300 transition hover:text-white"
                                @click="scrollToFaq"
                            >
                                FAQ
                            </button>
                            <Link
                                v-if="canLogin && $page.props.auth?.user"
                                :href="route('dashboard')"
                                class="hidden rounded-full bg-[#FF5722] px-3.5 py-1 text-xs font-bold text-white transition hover:bg-[#EA580C] sm:inline-block"
                            >
                                Dashboard
                            </Link>
                            <Link
                                v-else-if="canLogin"
                                :href="route('login')"
                                class="hidden rounded-full border border-zinc-700 bg-zinc-800 px-3.5 py-1 text-xs font-bold text-white transition hover:bg-zinc-700 sm:inline-block"
                            >
                                Masuk
                            </Link>
                        </div>
                    </nav>
                </div>

                <!-- HERO MAIN CONTENT -->
                <div
                    class="relative px-6 pb-12 pt-8 sm:px-10 sm:pb-16 sm:pt-10 lg:px-14 lg:pb-20"
                >
                    <!-- Top Headline Title Area with Editorial Styling -->
                    <div class="relative mx-auto max-w-3xl text-center">
                        <!-- Decorative Star Vector -->
                        <div
                            class="absolute -left-2 -top-4 text-[#FF5722] sm:-left-8 sm:-top-6"
                        >
                            <svg
                                class="h-8 w-8 animate-pulse fill-current sm:h-10 sm:w-10"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"
                                />
                            </svg>
                        </div>

                        <h1
                            class="text-3xl font-extrabold leading-[1.15] tracking-tight text-zinc-900 sm:text-5xl lg:text-6xl"
                        >
                            Jelajahi Silsilah untuk<br />
                            Keluarga
                            <span
                                class="text-[#FF5722] underline decoration-[#FF5722]/30 decoration-wavy"
                                >KITA!</span
                            >
                        </h1>

                        <!-- Hand-drawn Style Vector Arrow -->
                        <div
                            class="absolute -right-6 top-14 hidden text-[#FF5722] sm:block"
                        >
                            <svg
                                class="h-8 w-16 -rotate-12 fill-none stroke-current"
                                viewBox="0 0 70 30"
                                stroke-width="2.5"
                                stroke-linecap="round"
                            >
                                <path d="M5 25 C 25 10, 45 35, 60 12" />
                                <path d="M50 10 L 62 12 L 58 24" />
                            </svg>
                        </div>
                    </div>

                    <!-- 3-COLUMN HERO GRID (Left text, Center Auto-Slider, Right metric) -->
                    <div
                        class="mt-8 grid items-center gap-8 lg:grid-cols-12 lg:gap-6"
                    >
                        <!-- Left Column: Description & Search Trigger -->
                        <div class="text-center lg:col-span-3 lg:text-left">
                            <p
                                class="text-xs font-normal leading-relaxed text-zinc-600 sm:text-sm"
                            >
                                Dokumentasi digital garis keturunan keluarga
                                besar Sukopuro. Menghubungkan setiap cabang,
                                merawat kisah leluhur, dan mempererat
                                silaturahmi antar generasi.
                            </p>

                            <!-- Interactive Search Trigger Pill -->
                            <div class="relative mt-5">
                                <div class="relative">
                                    <Search
                                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                                    />
                                    <input
                                        v-model="searchQuery"
                                        type="text"
                                        placeholder="Cari nama keluarga..."
                                        class="w-full rounded-full border border-zinc-300 bg-white/90 py-2 pl-9 pr-8 text-xs text-zinc-800 placeholder-zinc-400 shadow-sm transition focus:border-[#FF5722] focus:outline-none focus:ring-2 focus:ring-[#FF5722]/20"
                                        @focus="isSearchOpen = true"
                                    />
                                    <button
                                        v-if="searchQuery"
                                        type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600"
                                        @click="searchQuery = ''"
                                    >
                                        <X class="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                <!-- Search Dropdown Results -->
                                <div
                                    v-if="isSearchOpen && searchQuery.trim()"
                                    class="absolute left-0 right-0 top-full z-30 mt-2 max-h-64 overflow-y-auto rounded-2xl border border-zinc-200 bg-white p-2 text-left shadow-2xl"
                                >
                                    <div
                                        class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                    >
                                        Hasil Temuan
                                    </div>
                                    <div
                                        v-if="searchResults.length === 0"
                                        class="px-3 py-3 text-center text-xs text-zinc-500"
                                    >
                                        Nama "{{ searchQuery }}" tidak ditemukan
                                    </div>
                                    <ul v-else class="space-y-1">
                                        <li
                                            v-for="res in searchResults"
                                            :key="res.id"
                                            class="flex cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-xs transition hover:bg-orange-50"
                                            @click="
                                                openMemberDetail(res);
                                                isSearchOpen = false;
                                            "
                                        >
                                            <div>
                                                <div
                                                    class="font-bold text-zinc-900"
                                                >
                                                    {{ res.name }}
                                                </div>
                                                <div
                                                    class="text-[10px] text-zinc-500"
                                                >
                                                    {{ res.alias }}
                                                </div>
                                            </div>
                                            <span
                                                class="rounded-full bg-orange-100 px-2 py-0.5 text-[9px] font-bold text-[#EA580C]"
                                            >
                                                Gen {{ res.generation }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <button
                                type="button"
                                class="mt-4 inline-flex items-center gap-1.5 rounded-full border border-zinc-900/80 bg-zinc-900 px-4 py-2 text-xs font-bold text-white transition hover:bg-zinc-800"
                                @click="scrollToTree"
                            >
                                <span>Buka Silsilah Lengkap</span>
                                <ArrowRight
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </button>
                        </div>

                        <!-- Center Column: THE AUTO-IMAGE SLIDER (Reference Pedestal Cutout) -->
                        <div
                            class="flex flex-col items-center justify-center lg:col-span-6"
                            @mouseenter="isSliderHovered = true"
                            @mouseleave="isSliderHovered = false"
                        >
                            <!-- Radial Pedestal Background & Image Frame -->
                            <div class="relative flex flex-col items-center">
                                <!-- Pedestal Arch Halo Background -->
                                <div
                                    class="sm:h-84 sm:w-84 relative flex h-72 w-72 items-center justify-center rounded-full bg-gradient-to-b from-zinc-200/90 to-zinc-100/30 p-2 shadow-inner md:h-96 md:w-96"
                                >
                                    <!-- Inner Slide Card with Cutout Arch -->
                                    <div
                                        class="relative h-full w-full overflow-hidden rounded-full shadow-2xl"
                                    >
                                        <div
                                            v-for="(slide, index) in slides"
                                            :key="slide.id"
                                            class="absolute inset-0 transition-all duration-700 ease-in-out"
                                            :class="{
                                                'z-10 scale-100 opacity-100':
                                                    currentSlide === index,
                                                'pointer-events-none z-0 scale-95 opacity-0':
                                                    currentSlide !== index,
                                            }"
                                        >
                                            <img
                                                :src="slide.image"
                                                :alt="slide.title"
                                                class="saturate-105 h-full w-full object-cover object-center filter"
                                            />
                                            <!-- Subtle vignette overlay -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"
                                            ></div>

                                            <!-- Bottom Text inside slide -->
                                            <div
                                                class="absolute inset-x-0 bottom-4 px-6 text-center text-white"
                                            >
                                                <span
                                                    class="inline-block rounded-full bg-[#FF5722] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-md"
                                                >
                                                    {{ slide.generationBadge }}
                                                </span>
                                                <h3
                                                    class="mt-1 text-base font-bold text-white drop-shadow sm:text-lg"
                                                >
                                                    {{ slide.title }}
                                                </h3>
                                                <p
                                                    class="line-clamp-1 text-[11px] text-zinc-300 drop-shadow"
                                                >
                                                    {{ slide.subtitle }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Prev / Next Manual Nav Buttons -->
                                    <button
                                        type="button"
                                        aria-label="Previous Slide"
                                        class="absolute left-2 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-zinc-800 shadow-md transition hover:bg-white active:scale-95"
                                        @click="prevSlide"
                                    >
                                        <ChevronLeft class="h-4 w-4" />
                                    </button>
                                    <button
                                        type="button"
                                        aria-label="Next Slide"
                                        class="absolute right-2 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-zinc-800 shadow-md transition hover:bg-white active:scale-95"
                                        @click="nextSlide"
                                    >
                                        <ChevronRight class="h-4 w-4" />
                                    </button>
                                </div>

                                <!-- Floating Action Pill Buttons (Matching Reference Design: Hire Now / Get Enquiry) -->
                                <div
                                    class="relative z-20 -mt-6 flex items-center gap-2 rounded-full border border-zinc-200/80 bg-white/95 p-1.5 shadow-xl backdrop-blur-md"
                                >
                                    <button
                                        type="button"
                                        class="rounded-full bg-[#FF5722] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#EA580C] active:scale-95"
                                        @click="scrollToTree"
                                    >
                                        Lihat Pohon Silsilah
                                    </button>
                                    <button
                                        type="button"
                                        class="rounded-full bg-zinc-900 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-zinc-800 active:scale-95"
                                        @click="scrollToFaq"
                                    >
                                        Tanya Admin
                                    </button>
                                </div>

                                <!-- Slider Pagination Dots -->
                                <div class="mt-4 flex items-center gap-2">
                                    <button
                                        v-for="(slide, index) in slides"
                                        :key="slide.id"
                                        type="button"
                                        :aria-label="`Slide ${index + 1}`"
                                        class="h-2 rounded-full transition-all"
                                        :class="
                                            currentSlide === index
                                                ? 'w-6 bg-[#FF5722]'
                                                : 'w-2 bg-zinc-300 hover:bg-zinc-400'
                                        "
                                        @click="goToSlide(index)"
                                    ></button>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Rating & Heritage Experience Metric -->
                        <div class="text-center lg:col-span-3 lg:text-right">
                            <div
                                class="flex items-center justify-center gap-1 text-[#FF5722] lg:justify-end"
                            >
                                <Star class="h-4 w-4 fill-current" />
                                <Star class="h-4 w-4 fill-current" />
                                <Star class="h-4 w-4 fill-current" />
                                <Star class="h-4 w-4 fill-current" />
                                <Star class="h-4 w-4 fill-current" />
                            </div>
                            <div
                                class="mt-2 text-3xl font-extrabold tracking-tight text-zinc-900 sm:text-4xl"
                            >
                                4+ Generasi
                            </div>
                            <div
                                class="text-xs font-bold uppercase tracking-wider text-zinc-500"
                            >
                                Terdata & Terverifikasi
                            </div>
                            <p
                                class="mt-3 text-xs font-normal leading-relaxed text-zinc-600"
                            >
                                Dari perintis awal Sukopuro hingga generasi muda
                                masa kini, terhubung dalam satu rantai silsilah
                                yang utuh.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- STATS BAR (Dark Frosted Cards Row below the White Hero Card) -->
            <!-- ============================================================== -->
            <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4">
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl"
                    >
                        200+
                    </div>
                    <div class="mt-1 text-xs font-semibold text-zinc-300">
                        Anggota Keluarga
                    </div>
                </div>
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl"
                    >
                        98%
                    </div>
                    <div class="mt-1 text-xs font-semibold text-zinc-300">
                        Data Terverifikasi
                    </div>
                </div>
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl"
                    >
                        4
                    </div>
                    <div class="mt-1 text-xs font-semibold text-zinc-300">
                        Tingkat Generasi
                    </div>
                </div>
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl"
                    >
                        50+
                    </div>
                    <div class="mt-1 text-xs font-semibold text-zinc-300">
                        Tahun Warisan Sejarah
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION 2: EDITORIAL INTRO ("Turn your Ideas into Reality")   -->
            <!-- ============================================================== -->
            <section id="about-kws" class="py-16 sm:py-20">
                <div class="grid items-center gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <h2
                            class="text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl"
                        >
                            Merawat Ikatan<br />
                            Menjadi <span class="text-[#FF5722]">Abadi!</span>
                        </h2>
                    </div>
                    <div class="lg:col-span-7">
                        <p
                            class="text-sm leading-relaxed text-zinc-400 sm:text-base"
                        >
                            Di
                            <strong class="text-white"
                                >Kumpulan Warga Sukopuro (KWS)</strong
                            >, kami tidak sekadar mencatat nama: kami
                            mendengarkan cerita para sesepuh, merangkum sejarah
                            setiap cabang, dan menyatukannya dalam sistem pohon
                            digital. Setiap anggota keluarga memiliki tempat,
                            setiap generasi mewarisi kebanggaan.
                        </p>
                    </div>
                </div>

                <!-- 3 Feature Highlight Cards (Dark Rounded Cards with Accents) -->
                <div class="mt-10 grid gap-6 sm:grid-cols-3">
                    <div
                        class="group rounded-3xl border border-zinc-800 bg-zinc-900/60 p-6 transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:bg-zinc-900"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FF5722]/10 text-[#FF5722]"
                        >
                            <TreeDeciduous class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-white">
                            Struktur Trah Terorganisir
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-zinc-400">
                            Navigasi vertikal memudahkan melihat jalur keturunan
                            dari kakek-nenek buyut hingga cicit.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-800 bg-zinc-900/60 p-6 transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:bg-zinc-900"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/10 text-orange-400"
                        >
                            <BookOpen class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-white">
                            Arsip Kisah & Riwayat
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-zinc-400">
                            Simpan memori, tempat/tanggal lahir, serta catatan
                            perjuangan keluarga besar Sukopuro.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-800 bg-zinc-900/60 p-6 transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:bg-zinc-900"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400"
                        >
                            <Users class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-white">
                            Ruang Silaturahmi Digital
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-zinc-400">
                            Memudahkan anggota keluarga yang merantau untuk
                            tetap saling mengenal saudara satu garis keturunan.
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 3: POHON SILSILAH KELUARGA (Interactive Visualizer)   -->
            <!-- ============================================================== -->
            <section id="pohon-keluarga" class="relative pb-16">
                <!-- White Clean Container Card -->
                <div
                    class="rounded-[2.5rem] bg-white p-6 text-zinc-900 shadow-2xl sm:p-10"
                    style="
                        background-image:
                            linear-gradient(
                                to right,
                                rgba(0, 0, 0, 0.03) 1px,
                                transparent 1px
                            ),
                            linear-gradient(
                                to bottom,
                                rgba(0, 0, 0, 0.03) 1px,
                                transparent 1px
                            );
                        background-size: 32px 32px;
                    "
                >
                    <!-- Header -->
                    <div
                        class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-end"
                    >
                        <div>
                            <span
                                class="text-xs font-bold uppercase tracking-wider text-[#FF5722]"
                                >Diagram Silsilah</span
                            >
                            <h2
                                class="text-2xl font-extrabold tracking-tight text-zinc-900 sm:text-3xl"
                            >
                                Pohon Silsilah Keluarga
                            </h2>
                            <p class="mt-1 text-xs text-zinc-500 sm:text-sm">
                                Klik pada salah satu kotak anggota keluarga
                                untuk melihat rincian biodata lengkap
                            </p>
                        </div>

                        <!-- Zoom & View Mode Controls -->
                        <div class="flex items-center gap-2">
                            <div
                                class="inline-flex rounded-full bg-zinc-100 p-1"
                            >
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition"
                                    :class="
                                        activeTab === 'preview'
                                            ? 'bg-zinc-900 text-white shadow-sm'
                                            : 'text-zinc-600 hover:text-zinc-900'
                                    "
                                    @click="activeTab = 'preview'"
                                >
                                    Diagram Interaktif
                                </button>
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition"
                                    :class="
                                        activeTab === 'empty'
                                            ? 'bg-zinc-900 text-white shadow-sm'
                                            : 'text-zinc-600 hover:text-zinc-900'
                                    "
                                    @click="activeTab = 'empty'"
                                >
                                    Status Kosong
                                </button>
                            </div>

                            <div
                                v-if="activeTab === 'preview'"
                                class="flex items-center gap-1 border-l border-zinc-200 pl-2"
                            >
                                <button
                                    type="button"
                                    title="Perkecil"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50"
                                    @click="zoomOut"
                                >
                                    <ZoomOut class="h-4 w-4" />
                                </button>
                                <span
                                    class="px-1 text-xs font-bold text-zinc-600"
                                    >{{ Math.round(zoomLevel * 100) }}%</span
                                >
                                <button
                                    type="button"
                                    title="Perbesar"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50"
                                    @click="zoomIn"
                                >
                                    <ZoomIn class="h-4 w-4" />
                                </button>
                                <button
                                    type="button"
                                    title="Reset Zoom"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50"
                                    @click="resetZoom"
                                >
                                    <RotateCcw class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Guide Instructions Card -->
                    <div
                        class="mt-6 rounded-2xl border border-orange-100 bg-orange-50/70 p-4 sm:p-5"
                    >
                        <div
                            class="flex items-center gap-2 text-xs font-bold text-zinc-900"
                        >
                            <Info class="h-4 w-4 text-[#FF5722]" />
                            <span>Panduan Membaca Diagram</span>
                        </div>
                        <div class="mt-3 grid gap-3 text-xs sm:grid-cols-4">
                            <div class="shadow-xs rounded-xl bg-white p-3">
                                <strong class="text-zinc-800"
                                    >1. Arah Vertikal:</strong
                                >
                                <p class="mt-0.5 text-[11px] text-zinc-600">
                                    Generasi pendiri di paling atas, garis anak
                                    menurun ke bawah.
                                </p>
                            </div>
                            <div class="shadow-xs rounded-xl bg-white p-3">
                                <strong class="text-zinc-800"
                                    >2. Garis Cabang:</strong
                                >
                                <p class="mt-0.5 text-[11px] text-zinc-600">
                                    Menghubungkan orang tua dengan anak
                                    kandungnya.
                                </p>
                            </div>
                            <div class="shadow-xs rounded-xl bg-white p-3">
                                <strong class="text-zinc-800"
                                    >3. Tingkat Generasi:</strong
                                >
                                <p class="mt-0.5 text-[11px] text-zinc-600">
                                    Setiap baris mengelompokkan generasi
                                    keturunan yang setara.
                                </p>
                            </div>
                            <div class="shadow-xs rounded-xl bg-white p-3">
                                <strong class="text-zinc-800"
                                    >4. Klik Kartu:</strong
                                >
                                <p class="mt-0.5 text-[11px] text-zinc-600">
                                    Klik kotak nama untuk membuka rincian
                                    riwayat lengkap.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- TREE CANVAS -->
                    <div
                        v-if="activeTab === 'preview'"
                        class="relative my-8 overflow-x-auto rounded-3xl border border-zinc-200 bg-zinc-50/70 p-6 sm:p-10"
                    >
                        <div
                            class="flex min-w-[760px] flex-col items-center transition-transform duration-200"
                            :style="{
                                transform: `scale(${zoomLevel})`,
                                transformOrigin: 'top center',
                            }"
                        >
                            <!-- Gen 1 Root Node -->
                            <div class="flex flex-col items-center">
                                <div
                                    class="group w-60 cursor-pointer rounded-2xl border-2 border-[#FF5722] bg-white p-4 text-center shadow-lg transition hover:-translate-y-1 hover:shadow-xl"
                                    @click="openMemberDetail(demoTree)"
                                >
                                    <span
                                        class="inline-block rounded-full bg-[#FF5722] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white"
                                    >
                                        Generasi 1 • Akar
                                    </span>
                                    <div
                                        class="mt-2 text-base font-bold text-zinc-900 transition group-hover:text-[#FF5722]"
                                    >
                                        {{ demoTree.name }}
                                    </div>
                                    <div
                                        class="text-[11px] font-medium text-zinc-500"
                                    >
                                        Pasangan: {{ demoTree.spouse }}
                                    </div>
                                </div>
                                <!-- Connector -->
                                <div class="h-8 w-0.5 bg-orange-400"></div>
                                <div
                                    class="h-0.5 w-[560px] bg-orange-400"
                                ></div>
                            </div>

                            <!-- Gen 2 Children Nodes -->
                            <div class="mt-0 flex w-[640px] justify-between">
                                <div
                                    v-for="child in demoTree.children"
                                    :key="child.id"
                                    class="flex flex-col items-center"
                                >
                                    <div class="h-6 w-0.5 bg-orange-400"></div>
                                    <div
                                        class="group w-44 cursor-pointer rounded-2xl border border-zinc-200 bg-white p-3.5 text-center shadow-sm transition hover:-translate-y-1 hover:border-[#FF5722] hover:shadow-md"
                                        @click="openMemberDetail(child)"
                                    >
                                        <span
                                            class="rounded-full bg-zinc-100 px-2 py-0.5 text-[9px] font-bold text-zinc-600"
                                        >
                                            Generasi 2
                                        </span>
                                        <div
                                            class="mt-1.5 text-xs font-bold text-zinc-900 transition group-hover:text-[#FF5722]"
                                        >
                                            {{ child.name }}
                                        </div>
                                        <div class="text-[10px] text-zinc-400">
                                            {{ child.alias }}
                                        </div>
                                    </div>

                                    <!-- Gen 3 Grandchildren -->
                                    <div
                                        v-if="
                                            child.children &&
                                            child.children.length > 0
                                        "
                                        class="flex flex-col items-center"
                                    >
                                        <div
                                            class="h-6 w-0.5 bg-zinc-300"
                                        ></div>
                                        <div class="flex gap-2">
                                            <div
                                                v-for="gc in child.children"
                                                :key="gc.id"
                                                class="shadow-xs group w-32 cursor-pointer rounded-xl border border-zinc-200 bg-white p-2.5 text-center transition hover:border-[#FF5722]"
                                                @click="openMemberDetail(gc)"
                                            >
                                                <span
                                                    class="rounded-full bg-orange-50 px-1.5 py-0.5 text-[8px] font-bold text-[#EA580C]"
                                                >
                                                    Gen 3
                                                </span>
                                                <div
                                                    class="mt-1 truncate text-[11px] font-bold text-zinc-900 group-hover:text-[#FF5722]"
                                                >
                                                    {{ gc.name }}
                                                </div>
                                                <div
                                                    class="text-[9px] text-zinc-400"
                                                >
                                                    {{ gc.alias }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- EMPTY STATE ALTERNATIVE -->
                    <div
                        v-else
                        class="my-8 flex min-h-[300px] flex-col items-center justify-center rounded-3xl border-2 border-dashed border-zinc-200 p-8 text-center"
                    >
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-zinc-100 text-zinc-400"
                        >
                            <Users class="h-7 w-7" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-zinc-800">
                            Belum ada data anggota keluarga yang aktif.
                        </h3>
                        <p class="mt-1 text-xs text-zinc-500">
                            Silakan beralih ke tab "Diagram Interaktif" untuk
                            melihat contoh silsilah.
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 4: FAQ & CONTACT SECTION ("Bring Your Vision to Life") -->
            <!-- ============================================================== -->
            <section id="faq-section" class="py-12 sm:py-16">
                <div class="grid gap-12 lg:grid-cols-12 lg:gap-8">
                    <!-- Left: FAQ Accordion -->
                    <div class="lg:col-span-7">
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-[#FF5722]"
                            >Tanya Jawab</span
                        >
                        <h2
                            class="mt-1 text-3xl font-extrabold tracking-tight text-white"
                        >
                            Pertanyaan yang Sering Diajukan
                        </h2>
                        <p class="mt-2 text-xs text-zinc-400 sm:text-sm">
                            Temukan jawaban seputar pendaftaran anggota
                            keluarga, pembacaan trah, dan privasi data silsilah
                            KWS.
                        </p>

                        <div class="mt-8 space-y-3">
                            <div
                                v-for="(faq, index) in faqs"
                                :key="index"
                                class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/70 transition hover:border-zinc-700"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-bold text-white transition hover:bg-zinc-800/50"
                                    @click="toggleFaq(index)"
                                >
                                    <span class="text-xs sm:text-sm">{{
                                        faq.q
                                    }}</span>
                                    <ChevronDown
                                        class="h-4 w-4 flex-shrink-0 text-zinc-400 transition-transform duration-200"
                                        :class="{
                                            'rotate-180 text-[#FF5722]':
                                                openFaqIndex === index,
                                        }"
                                    />
                                </button>
                                <div
                                    v-if="openFaqIndex === index"
                                    class="border-t border-zinc-800/80 bg-zinc-950/40 px-5 py-3.5 text-xs leading-relaxed text-zinc-300 sm:text-sm"
                                >
                                    {{ faq.a }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Call to Action Card (Reference Card: Bring Your Vision to Life!) -->
                    <div id="hubungi-kami" class="lg:col-span-5">
                        <div
                            class="relative overflow-hidden rounded-3xl border border-zinc-800 bg-zinc-900/90 p-6 shadow-2xl sm:p-8"
                        >
                            <!-- Background Accent Glow -->
                            <div
                                class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[#FF5722]/20 blur-2xl"
                            ></div>

                            <span
                                class="inline-block rounded-full bg-[#FF5722]/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#FF5722]"
                            >
                                Layanan Anggota
                            </span>
                            <h3 class="mt-3 text-2xl font-extrabold text-white">
                                Tambahkan Anggota <br />Keluarga Anda!
                            </h3>
                            <p
                                class="mt-2 text-xs leading-relaxed text-zinc-400 sm:text-sm"
                            >
                                Nama Anda atau keluarga belum tercatat dalam
                                diagram pohon silsilah? Hubungi admin utama kami
                                untuk proses verifikasi dan penambahan nama
                                secara resmi.
                            </p>

                            <!-- Quick Form / Action Trigger -->
                            <div class="mt-6 space-y-3">
                                <a
                                    href="https://wa.me/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#FF5722] py-3 text-xs font-bold text-white shadow-lg shadow-orange-600/30 transition hover:bg-[#EA580C] active:scale-95 sm:text-sm"
                                >
                                    <MessageCircle class="h-4 w-4" />
                                    <span>Chat WhatsApp Admin</span>
                                </a>

                                <a
                                    href="mailto:info@kwsilsilah.com"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-zinc-700 bg-zinc-800 py-3 text-xs font-bold text-zinc-200 transition hover:bg-zinc-700 active:scale-95 sm:text-sm"
                                >
                                    <Mail class="h-4 w-4 text-[#FF5722]" />
                                    <span>Kirim Arsip via Email</span>
                                </a>
                            </div>

                            <div
                                class="mt-6 flex items-center gap-2 text-[11px] text-zinc-500"
                            >
                                <CheckCircle2
                                    class="h-4 w-4 flex-shrink-0 text-emerald-500"
                                />
                                <span
                                    >Verifikasi dilakukan bersama pengurus
                                    paguyuban KWS.</span
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- FOOTER (Matching Reference Lower Style with Orange Accent Bar) -->
            <!-- ============================================================== -->
            <footer
                class="mt-8 overflow-hidden rounded-t-[2.5rem] bg-white text-zinc-800 shadow-2xl"
            >
                <div class="px-6 py-12 sm:px-10 sm:py-16">
                    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                        <!-- Brand -->
                        <div class="lg:col-span-5">
                            <div class="flex items-center gap-2">
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FF5722] text-sm font-black text-white"
                                >
                                    K
                                </span>
                                <span
                                    class="text-xl font-extrabold tracking-tight text-zinc-900"
                                >
                                    Silsilah<span class="text-[#FF5722]"
                                        >-KWS</span
                                    >
                                </span>
                            </div>
                            <p
                                class="mt-3 max-w-sm text-xs leading-relaxed text-zinc-600 sm:text-sm"
                            >
                                Dokumentasi resmi garis keturunan Kumpulan Warga
                                Sukopuro. Merawat ikatan leluhur, mempererat
                                silaturahmi antar generasi melalui arsip
                                silsilah digital.
                            </p>
                        </div>

                        <!-- Site Map Links -->
                        <div class="lg:col-span-3">
                            <div
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900"
                            >
                                Navigasi Cepat
                            </div>
                            <ul
                                class="mt-4 space-y-2 text-xs text-zinc-600 sm:text-sm"
                            >
                                <li>
                                    <a
                                        href="#"
                                        class="transition hover:text-[#FF5722]"
                                        >Beranda</a
                                    >
                                </li>
                                <li>
                                    <button
                                        type="button"
                                        class="transition hover:text-[#FF5722]"
                                        @click="scrollToTree"
                                    >
                                        Pohon Silsilah
                                    </button>
                                </li>
                                <li>
                                    <a
                                        href="#about-kws"
                                        class="transition hover:text-[#FF5722]"
                                        >Tentang Sukopuro</a
                                    >
                                </li>
                                <li>
                                    <button
                                        type="button"
                                        class="transition hover:text-[#FF5722]"
                                        @click="scrollToFaq"
                                    >
                                        Pertanyaan Umum
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <!-- Contact Column -->
                        <div class="lg:col-span-4">
                            <div
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900"
                            >
                                Hubungi Kami
                            </div>
                            <ul
                                class="mt-4 space-y-2.5 text-xs text-zinc-600 sm:text-sm"
                            >
                                <li class="flex items-center gap-2">
                                    <Phone class="h-4 w-4 text-[#FF5722]" />
                                    <span>+62 812-3456-7890</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <Mail class="h-4 w-4 text-[#FF5722]" />
                                    <span>info@kwsilsilah.com</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <MapPin class="h-4 w-4 text-[#FF5722]" />
                                    <span>Sukopuro, Jawa Timur, Indonesia</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Bottom Copyright Bar -->
                    <div
                        class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-200 pt-6 text-xs text-zinc-500 sm:flex-row"
                    >
                        <p>
                            © 2025 Kumpulan Warga Sukopuro (KWS). Seluruh hak
                            cipta dilindungi.
                        </p>
                        <div class="flex items-center gap-4">
                            <a href="#" class="hover:text-zinc-800"
                                >Kebijakan Privasi</a
                            >
                            <span>•</span>
                            <a href="#" class="hover:text-zinc-800"
                                >Ketentuan Layanan</a
                            >
                        </div>
                    </div>
                </div>

                <!-- Bottom Orange Vibrant Accent Stripe (Exact Reference Detail) -->
                <div class="h-2 w-full bg-[#FF5722]"></div>
            </footer>
        </div>

        <!-- ============================================================== -->
        <!-- MEMBER DETAIL MODAL                                            -->
        <!-- ============================================================== -->
        <div
            v-if="selectedMember"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
            @click.self="closeMemberDetail"
        >
            <div
                class="w-full max-w-md overflow-hidden rounded-[2rem] border border-zinc-200 bg-white text-zinc-900 shadow-2xl transition-all"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50 px-6 py-4"
                >
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-xs font-bold text-[#FF5722]"
                        >
                            G{{ selectedMember.generation }}
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-zinc-900">
                                Biodata Anggota Keluarga
                            </h3>
                            <span class="text-[10px] text-zinc-500"
                                >Tingkat Generasi ke-{{
                                    selectedMember.generation
                                }}</span
                            >
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-full p-1 text-zinc-400 hover:bg-zinc-200/60 hover:text-zinc-700"
                        @click="closeMemberDetail"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="space-y-4 p-6 text-xs sm:text-sm">
                    <div>
                        <div
                            class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                        >
                            Nama Lengkap
                        </div>
                        <div class="text-lg font-extrabold text-zinc-900">
                            {{ selectedMember.name }}
                        </div>
                        <div
                            v-if="selectedMember.alias"
                            class="text-xs font-semibold text-[#FF5722]"
                        >
                            {{ selectedMember.alias }}
                        </div>
                    </div>

                    <div
                        class="grid grid-cols-2 gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4"
                    >
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Tahun Lahir
                            </div>
                            <div class="font-semibold text-zinc-800">
                                {{ selectedMember.birthDate || '-' }}
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Tempat Lahir
                            </div>
                            <div class="font-semibold text-zinc-800">
                                {{ selectedMember.birthPlace || '-' }}
                            </div>
                        </div>
                        <div v-if="selectedMember.spouse" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Pasangan
                            </div>
                            <div class="font-semibold text-zinc-800">
                                {{ selectedMember.spouse }}
                            </div>
                        </div>
                        <div v-if="selectedMember.parents" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Orang Tua
                            </div>
                            <div class="font-semibold text-zinc-800">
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
                        <p class="mt-1 leading-relaxed text-zinc-600">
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
                    class="border-t border-zinc-100 bg-zinc-50 px-6 py-3 text-right"
                >
                    <button
                        type="button"
                        class="rounded-full bg-zinc-900 px-5 py-2 text-xs font-bold text-white transition hover:bg-zinc-800"
                        @click="closeMemberDetail"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
