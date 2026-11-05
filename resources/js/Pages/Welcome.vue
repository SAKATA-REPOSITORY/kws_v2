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
    Pause,
    Phone,
    Play,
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
// BACKGROUND VIDEO CONTROLS
// ==========================================
const heroVideoRef = ref<HTMLVideoElement | null>(null);
const isVideoPlaying = ref(true);

function toggleVideoPlayback() {
    if (!heroVideoRef.value) {
        return;
    }
    if (heroVideoRef.value.paused) {
        heroVideoRef.value.play();
        isVideoPlaying.value = true;
    } else {
        heroVideoRef.value.pause();
        isVideoPlaying.value = false;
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
            class="relative mx-auto w-full max-w-7xl px-3 pt-4 sm:px-6 sm:pt-6 lg:px-8 2xl:max-w-[1720px] 2xl:px-12 2xl:pt-8 3xl:max-w-[2120px] 3xl:px-16 3xl:pt-10 4xl:max-w-[2450px] 4xl:px-20"
        >
            <!-- ============================================================== -->
            <!-- HERO CONTAINER CARD (Fixed Video Background with Shadow Scrim) -->
            <!-- ============================================================== -->
            <div
                class="relative overflow-hidden rounded-[2.5rem] bg-zinc-950 text-white shadow-2xl transition-all sm:rounded-[3rem] 2xl:rounded-[3.5rem] 3xl:rounded-[4rem]"
            >
                <!-- Background Looping Video (Fixed Cover with Shadow & Scrim) -->
                <video
                    ref="heroVideoRef"
                    autoplay
                    loop
                    muted
                    playsinline
                    class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
                >
                    <source src="/videos/hero-bg.mp4" type="video/mp4" />
                    <source
                        src="https://www.w3schools.com/howto/rain.mp4"
                        type="video/mp4"
                    />
                </video>

                <!-- Deep Gradient Shadow Scrim (Ensures text is 100% crystal-clear and readable) -->
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/95 via-black/65 to-black/80"
                ></div>

                <!-- Radial Vignette Shadow for Cinematic Focus -->
                <div
                    class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_center,_rgba(0,0,0,0.2)_0%,_rgba(0,0,0,0.85)_100%)]"
                ></div>

                <!-- Subtle Grid Texture for Genealogy Architectural Texture -->
                <div
                    class="pointer-events-none absolute inset-0 opacity-10"
                    style="
                        background-image:
                            linear-gradient(
                                to right,
                                rgba(255, 255, 255, 0.2) 1px,
                                transparent 1px
                            ),
                            linear-gradient(
                                to bottom,
                                rgba(255, 255, 255, 0.2) 1px,
                                transparent 1px
                            );
                        background-size: 36px 36px;
                    "
                ></div>

                <!-- TOP EMBEDDED NAVIGATION BAR (Capsule Pill Style) -->
                <div
                    class="relative z-20 px-4 pt-4 sm:px-8 sm:pt-6 2xl:px-12 2xl:pt-8 3xl:px-16 3xl:pt-10"
                >
                    <nav
                        class="mx-auto flex max-w-4xl items-center justify-between rounded-full border border-white/15 bg-zinc-950/80 px-4 py-2 text-white shadow-2xl backdrop-blur-md sm:px-6 sm:py-2.5 2xl:max-w-5xl 2xl:px-8 2xl:py-3.5 3xl:max-w-6xl 3xl:px-10 3xl:py-4 4xl:max-w-7xl"
                    >
                        <!-- Brand Logo on the Far Left -->
                        <a
                            href="#"
                            class="flex items-center gap-2 pr-2 2xl:gap-3 3xl:gap-4"
                        >
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FF5722] text-sm font-black text-white shadow-sm sm:h-8 sm:w-8 sm:text-base 2xl:h-10 2xl:w-10 2xl:rounded-xl 2xl:text-lg 3xl:h-12 3xl:w-12 3xl:rounded-2xl 3xl:text-xl"
                            >
                                K
                            </span>
                            <span
                                class="text-base font-extrabold tracking-tight text-white sm:text-lg 2xl:text-2xl 3xl:text-3xl"
                            >
                                KWS
                            </span>
                        </a>

                        <!-- Right Navigation Links -->
                        <div
                            class="flex items-center gap-3 text-xs font-medium sm:gap-5 sm:text-sm 2xl:gap-8 2xl:text-base 3xl:gap-10 3xl:text-lg"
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
                                class="hidden rounded-full bg-[#FF5722] px-3.5 py-1 text-xs font-bold text-white shadow-md transition hover:bg-[#EA580C] sm:inline-block sm:px-5 sm:py-1.5 sm:text-sm 2xl:px-6 2xl:py-2 2xl:text-base 3xl:px-7 3xl:py-2.5 3xl:text-lg"
                            >
                                Dashboard
                            </Link>
                            <Link
                                v-else-if="canLogin"
                                :href="route('login')"
                                class="hidden rounded-full border border-zinc-700 bg-zinc-800 px-3.5 py-1 text-xs font-bold text-white transition hover:bg-zinc-700 sm:inline-block sm:px-5 sm:py-1.5 sm:text-sm 2xl:px-6 2xl:py-2 2xl:text-base 3xl:px-7 3xl:py-2.5 3xl:text-lg"
                            >
                                Masuk
                            </Link>
                        </div>
                    </nav>
                </div>

                <!-- HERO MAIN CONTENT -->
                <div
                    class="3xl:pt-18 relative z-10 px-6 pb-12 pt-8 sm:px-10 sm:pb-16 sm:pt-10 lg:px-14 lg:pb-20 2xl:px-20 2xl:pb-28 2xl:pt-14 3xl:px-28 3xl:pb-32 4xl:px-36 4xl:pb-36 4xl:pt-20"
                >
                    <!-- Top Headline Title Area with Editorial Styling -->
                    <div
                        class="relative mx-auto max-w-3xl text-center 2xl:max-w-5xl 3xl:max-w-6xl 4xl:max-w-7xl"
                    >
                        <!-- Decorative Star Vector -->
                        <div
                            class="absolute -left-2 -top-4 text-[#FF5722] sm:-left-8 sm:-top-6 2xl:-left-12 2xl:-top-8 3xl:-left-16 3xl:-top-10"
                        >
                            <svg
                                class="3xl:h-18 3xl:w-18 h-8 w-8 animate-pulse fill-current sm:h-10 sm:w-10 2xl:h-14 2xl:w-14"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"
                                />
                            </svg>
                        </div>

                        <h1
                            class="text-3xl font-extrabold leading-[1.12] tracking-tight text-white drop-shadow-md sm:text-5xl lg:text-6xl 2xl:text-7xl 3xl:text-8xl 4xl:text-[6.5rem]"
                        >
                            Jelajahi Silsilah untuk<br />
                            Keluarga
                            <span
                                class="text-[#FF5722] underline decoration-[#FF5722]/50 decoration-wavy"
                                >KITA!</span
                            >
                        </h1>

                        <!-- Hand-drawn Style Vector Arrow -->
                        <div
                            class="absolute -right-6 top-14 hidden text-[#FF5722] sm:block 2xl:-right-10 2xl:top-20 3xl:-right-14 3xl:top-24"
                        >
                            <svg
                                class="h-8 w-16 -rotate-12 fill-none stroke-current 2xl:h-12 2xl:w-24 3xl:h-16 3xl:w-32"
                                viewBox="0 0 70 30"
                                stroke-width="2.5"
                                stroke-linecap="round"
                            >
                                <path d="M5 25 C 25 10, 45 35, 60 12" />
                                <path d="M50 10 L 62 12 L 58 24" />
                            </svg>
                        </div>
                    </div>

                    <!-- 3-COLUMN HERO GRID (Left text, Center Glassmorphic Card, Right metric) -->
                    <div
                        class="mt-8 grid items-center gap-8 lg:grid-cols-12 lg:gap-8 2xl:mt-12 2xl:gap-12 3xl:mt-16 3xl:gap-16 4xl:gap-20"
                    >
                        <!-- Left Column: Description & Search Trigger -->
                        <div class="text-center lg:col-span-3 lg:text-left">
                            <p
                                class="text-xs font-normal leading-relaxed text-zinc-200 drop-shadow sm:text-sm 2xl:text-base 3xl:text-xl 4xl:text-2xl"
                            >
                                Dokumentasi digital garis keturunan keluarga
                                besar Sukopuro. Menghubungkan setiap cabang,
                                merawat kisah leluhur, dan mempererat
                                silaturahmi antar generasi.
                            </p>

                            <!-- Interactive Search Trigger Pill -->
                            <div class="relative mt-5 2xl:mt-6 3xl:mt-8">
                                <div class="relative">
                                    <Search
                                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400 2xl:left-4 2xl:h-5 2xl:w-5 3xl:left-5 3xl:h-6 3xl:w-6"
                                    />
                                    <input
                                        v-model="searchQuery"
                                        type="text"
                                        placeholder="Cari nama keluarga..."
                                        class="3xl:py-4.5 w-full rounded-full border border-white/20 bg-zinc-900/80 py-2 pl-9 pr-8 text-xs text-white placeholder-zinc-400 shadow-md backdrop-blur-md transition focus:border-[#FF5722] focus:outline-none focus:ring-2 focus:ring-[#FF5722]/40 2xl:py-3.5 2xl:pl-12 2xl:pr-10 2xl:text-sm 3xl:pl-14 3xl:pr-12 3xl:text-lg"
                                        @focus="isSearchOpen = true"
                                    />
                                    <button
                                        v-if="searchQuery"
                                        type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-white 2xl:right-4 3xl:right-5"
                                        @click="searchQuery = ''"
                                    >
                                        <X
                                            class="h-3.5 w-3.5 2xl:h-4 2xl:w-4 3xl:h-5 3xl:w-5"
                                        />
                                    </button>
                                </div>

                                <!-- Search Dropdown Results -->
                                <div
                                    v-if="isSearchOpen && searchQuery.trim()"
                                    class="absolute left-0 right-0 top-full z-30 mt-2 max-h-64 overflow-y-auto rounded-2xl border border-zinc-700 bg-zinc-900/95 p-2 text-left shadow-2xl backdrop-blur-xl 2xl:max-h-80 2xl:p-3"
                                >
                                    <div
                                        class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-zinc-400 2xl:text-xs 3xl:text-sm"
                                    >
                                        Hasil Temuan
                                    </div>
                                    <div
                                        v-if="searchResults.length === 0"
                                        class="px-3 py-3 text-center text-xs text-zinc-400 2xl:text-sm 3xl:text-base"
                                    >
                                        Nama "{{ searchQuery }}" tidak ditemukan
                                    </div>
                                    <ul v-else class="space-y-1">
                                        <li
                                            v-for="res in searchResults"
                                            :key="res.id"
                                            class="flex cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-xs transition hover:bg-zinc-800 2xl:px-4 2xl:py-2.5 2xl:text-sm 3xl:text-base"
                                            @click="
                                                openMemberDetail(res);
                                                isSearchOpen = false;
                                            "
                                        >
                                            <div>
                                                <div
                                                    class="font-bold text-white"
                                                >
                                                    {{ res.name }}
                                                </div>
                                                <div
                                                    class="text-[10px] text-zinc-400 2xl:text-xs 3xl:text-sm"
                                                >
                                                    {{ res.alias }}
                                                </div>
                                            </div>
                                            <span
                                                class="rounded-full bg-orange-500/20 px-2 py-0.5 text-[9px] font-bold text-orange-400 2xl:text-xs 3xl:text-sm"
                                            >
                                                Gen {{ res.generation }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <button
                                type="button"
                                class="3xl:py-4.5 mt-4 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold text-white backdrop-blur-md transition hover:bg-white/20 2xl:mt-6 2xl:px-7 2xl:py-3.5 2xl:text-sm 3xl:mt-8 3xl:px-9 3xl:text-lg"
                                @click="scrollToTree"
                            >
                                <span>Buka Silsilah Lengkap</span>
                                <ArrowRight
                                    class="h-3.5 w-3.5 text-[#FF5722] 2xl:h-4 2xl:w-4 3xl:h-5 3xl:w-5"
                                />
                            </button>
                        </div>

                        <!-- Center Column: GLASSMORPHIC GENERATION SHOWCASE & CONTROLS -->
                        <div
                            class="flex flex-col items-center justify-center lg:col-span-6"
                            @mouseenter="isSliderHovered = true"
                            @mouseleave="isSliderHovered = false"
                        >
                            <!-- Glassmorphic Generation Card -->
                            <div
                                class="relative w-full max-w-md overflow-hidden rounded-3xl border border-white/20 bg-zinc-950/60 p-5 shadow-2xl backdrop-blur-xl transition hover:border-[#FF5722]/60 2xl:max-w-lg 2xl:p-7 3xl:max-w-xl 3xl:p-8"
                            >
                                <!-- Ambient Card Glow -->
                                <div
                                    class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[#FF5722]/20 blur-2xl"
                                ></div>

                                <div
                                    class="relative flex flex-col items-center text-center"
                                >
                                    <!-- Slide Items with Smooth Transitions -->
                                    <div class="w-full">
                                        <div
                                            v-for="(slide, index) in slides"
                                            :key="slide.id"
                                            v-show="currentSlide === index"
                                            class="flex flex-col items-center transition-all duration-500"
                                        >
                                            <!-- Patriarch/Branch Avatar with Glowing Ring -->
                                            <div class="relative">
                                                <img
                                                    :src="slide.image"
                                                    :alt="slide.title"
                                                    class="h-20 w-20 rounded-full object-cover object-center shadow-xl ring-2 ring-[#FF5722] 2xl:h-24 2xl:w-24 3xl:h-28 3xl:w-28"
                                                />
                                                <span
                                                    class="absolute -bottom-2 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-[#FF5722] px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white shadow-md 2xl:text-[10px]"
                                                >
                                                    {{ slide.generationBadge }}
                                                </span>
                                            </div>

                                            <h3
                                                class="mt-4 text-base font-extrabold text-white drop-shadow sm:text-lg 2xl:text-2xl 3xl:text-3xl"
                                            >
                                                {{ slide.title }}
                                            </h3>
                                            <div
                                                class="mt-0.5 text-xs font-semibold text-orange-300 drop-shadow 2xl:text-sm"
                                            >
                                                {{ slide.subtitle }}
                                            </div>
                                            <p
                                                class="mt-2 line-clamp-2 text-xs leading-relaxed text-zinc-300 drop-shadow 2xl:text-sm"
                                            >
                                                {{ slide.caption }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Slider Controls: Prev/Next & Dots -->
                                    <div
                                        class="mt-4 flex w-full items-center justify-between border-t border-white/10 pt-3"
                                    >
                                        <button
                                            type="button"
                                            aria-label="Previous Slide"
                                            class="flex h-7 w-7 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white transition hover:bg-white/20 active:scale-95 2xl:h-9 2xl:w-9"
                                            @click="prevSlide"
                                        >
                                            <ChevronLeft class="h-4 w-4" />
                                        </button>

                                        <div
                                            class="flex items-center gap-1.5 2xl:gap-2"
                                        >
                                            <button
                                                v-for="(slide, index) in slides"
                                                :key="slide.id"
                                                type="button"
                                                :aria-label="`Slide ${index + 1}`"
                                                class="h-1.5 rounded-full transition-all 2xl:h-2"
                                                :class="
                                                    currentSlide === index
                                                        ? 'w-5 bg-[#FF5722] 2xl:w-8'
                                                        : 'w-1.5 bg-white/30 hover:bg-white/50 2xl:w-2'
                                                "
                                                @click="goToSlide(index)"
                                            ></button>
                                        </div>

                                        <button
                                            type="button"
                                            aria-label="Next Slide"
                                            class="flex h-7 w-7 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white transition hover:bg-white/20 active:scale-95 2xl:h-9 2xl:w-9"
                                            @click="nextSlide"
                                        >
                                            <ChevronRight class="h-4 w-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Floating Action Pill Buttons & Video Toggle -->
                            <div
                                class="relative z-20 mt-4 flex flex-wrap items-center justify-center gap-2 2xl:mt-6 2xl:gap-3"
                            >
                                <button
                                    type="button"
                                    class="rounded-full bg-[#FF5722] px-5 py-2 text-xs font-bold text-white shadow-lg shadow-orange-600/30 transition hover:bg-[#EA580C] active:scale-95 2xl:px-8 2xl:py-3.5 2xl:text-sm 3xl:px-10 3xl:py-4 3xl:text-base 4xl:px-12 4xl:py-5 4xl:text-lg"
                                    @click="scrollToTree"
                                >
                                    Lihat Pohon Silsilah
                                </button>
                                <button
                                    type="button"
                                    class="rounded-full border border-white/20 bg-zinc-950/80 px-5 py-2 text-xs font-bold text-white shadow-lg backdrop-blur-md transition hover:bg-zinc-900 active:scale-95 2xl:px-8 2xl:py-3.5 2xl:text-sm 3xl:px-10 3xl:py-4 3xl:text-base 4xl:px-12 4xl:py-5 4xl:text-lg"
                                    @click="scrollToFaq"
                                >
                                    Tanya Admin
                                </button>

                                <!-- Video Playback Toggle Button -->
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-black/50 px-3.5 py-2 text-xs font-semibold text-zinc-300 backdrop-blur-md transition hover:bg-black/70 hover:text-white"
                                    :title="
                                        isVideoPlaying
                                            ? 'Jeda Video Latar'
                                            : 'Putar Video Latar'
                                    "
                                    @click="toggleVideoPlayback"
                                >
                                    <Pause
                                        v-if="isVideoPlaying"
                                        class="h-3.5 w-3.5 text-[#FF5722]"
                                    />
                                    <Play
                                        v-else
                                        class="h-3.5 w-3.5 text-[#FF5722]"
                                    />
                                    <span class="hidden sm:inline">{{
                                        isVideoPlaying
                                            ? 'Jeda Latar'
                                            : 'Putar Latar'
                                    }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Right Column: Rating & Heritage Experience Metric -->
                        <div class="text-center lg:col-span-3 lg:text-right">
                            <div
                                class="flex items-center justify-center gap-1 text-[#FF5722] lg:justify-end 2xl:gap-1.5 3xl:gap-2"
                            >
                                <Star
                                    class="h-4 w-4 fill-current drop-shadow 2xl:h-6 2xl:w-6 3xl:h-8 3xl:w-8"
                                />
                                <Star
                                    class="h-4 w-4 fill-current drop-shadow 2xl:h-6 2xl:w-6 3xl:h-8 3xl:w-8"
                                />
                                <Star
                                    class="h-4 w-4 fill-current drop-shadow 2xl:h-6 2xl:w-6 3xl:h-8 3xl:w-8"
                                />
                                <Star
                                    class="h-4 w-4 fill-current drop-shadow 2xl:h-6 2xl:w-6 3xl:h-8 3xl:w-8"
                                />
                                <Star
                                    class="h-4 w-4 fill-current drop-shadow 2xl:h-6 2xl:w-6 3xl:h-8 3xl:w-8"
                                />
                            </div>
                            <div
                                class="mt-2 text-3xl font-extrabold tracking-tight text-white drop-shadow sm:text-4xl 2xl:text-5xl 3xl:text-6xl 4xl:text-7xl"
                            >
                                4+ Generasi
                            </div>
                            <div
                                class="text-xs font-bold uppercase tracking-wider text-orange-400 drop-shadow 2xl:text-sm 3xl:text-base 4xl:text-lg"
                            >
                                Terdata & Terverifikasi
                            </div>
                            <p
                                class="mt-3 text-xs font-normal leading-relaxed text-zinc-200 drop-shadow 2xl:text-base 3xl:text-xl 4xl:text-2xl"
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
            <div
                class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4 2xl:mt-10 2xl:gap-6 3xl:mt-14 3xl:gap-8 4xl:mt-16 4xl:gap-10"
            >
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5 2xl:rounded-3xl 2xl:p-8 3xl:rounded-[2rem] 3xl:p-10 4xl:p-12"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl 2xl:text-5xl 3xl:text-6xl 4xl:text-7xl"
                    >
                        200+
                    </div>
                    <div
                        class="mt-1 text-xs font-semibold text-zinc-300 sm:text-sm 2xl:mt-2 2xl:text-base 3xl:text-xl 4xl:text-2xl"
                    >
                        Anggota Keluarga
                    </div>
                </div>
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5 2xl:rounded-3xl 2xl:p-8 3xl:rounded-[2rem] 3xl:p-10 4xl:p-12"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl 2xl:text-5xl 3xl:text-6xl 4xl:text-7xl"
                    >
                        98%
                    </div>
                    <div
                        class="mt-1 text-xs font-semibold text-zinc-300 sm:text-sm 2xl:mt-2 2xl:text-base 3xl:text-xl 4xl:text-2xl"
                    >
                        Data Terverifikasi
                    </div>
                </div>
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5 2xl:rounded-3xl 2xl:p-8 3xl:rounded-[2rem] 3xl:p-10 4xl:p-12"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl 2xl:text-5xl 3xl:text-6xl 4xl:text-7xl"
                    >
                        4
                    </div>
                    <div
                        class="mt-1 text-xs font-semibold text-zinc-300 sm:text-sm 2xl:mt-2 2xl:text-base 3xl:text-xl 4xl:text-2xl"
                    >
                        Tingkat Generasi
                    </div>
                </div>
                <div
                    class="rounded-2xl border border-zinc-800/80 bg-zinc-900/90 p-4 text-center shadow-lg backdrop-blur-sm transition hover:border-[#FF5722]/50 hover:bg-zinc-900 sm:p-5 2xl:rounded-3xl 2xl:p-8 3xl:rounded-[2rem] 3xl:p-10 4xl:p-12"
                >
                    <div
                        class="text-2xl font-extrabold text-[#FF5722] sm:text-3xl 2xl:text-5xl 3xl:text-6xl 4xl:text-7xl"
                    >
                        50+
                    </div>
                    <div
                        class="mt-1 text-xs font-semibold text-zinc-300 sm:text-sm 2xl:mt-2 2xl:text-base 3xl:text-xl 4xl:text-2xl"
                    >
                        Tahun Warisan Sejarah
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION 2: EDITORIAL INTRO ("Turn your Ideas into Reality")   -->
            <!-- ============================================================== -->
            <section
                id="about-kws"
                class="py-16 sm:py-20 2xl:py-28 3xl:py-36 4xl:py-44"
            >
                <div
                    class="grid items-center gap-8 lg:grid-cols-12 2xl:gap-14 3xl:gap-20"
                >
                    <div class="lg:col-span-5">
                        <h2
                            class="text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl 2xl:text-6xl 3xl:text-7xl 4xl:text-8xl"
                        >
                            Merawat Ikatan<br />
                            Menjadi <span class="text-[#FF5722]">Abadi!</span>
                        </h2>
                    </div>
                    <div class="lg:col-span-7">
                        <p
                            class="text-sm leading-relaxed text-zinc-400 sm:text-base 2xl:text-xl 3xl:text-2xl 4xl:text-3xl"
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
                <div
                    class="mt-10 grid gap-6 sm:grid-cols-3 2xl:mt-16 2xl:gap-8 3xl:mt-20 3xl:gap-10"
                >
                    <div
                        class="group rounded-3xl border border-zinc-800 bg-zinc-900/60 p-6 transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:bg-zinc-900 2xl:rounded-[2rem] 2xl:p-10 3xl:rounded-[2.5rem] 3xl:p-12 4xl:p-14"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FF5722]/10 text-[#FF5722] 2xl:h-16 2xl:w-16 2xl:rounded-2xl 3xl:h-20 3xl:w-20 3xl:rounded-3xl"
                        >
                            <TreeDeciduous
                                class="h-5 w-5 2xl:h-8 2xl:w-8 3xl:h-10 3xl:w-10"
                            />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-white 2xl:mt-6 2xl:text-2xl 3xl:mt-8 3xl:text-3xl"
                        >
                            Struktur Trah Terorganisir
                        </h3>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-400 2xl:mt-3 2xl:text-base 3xl:mt-4 3xl:text-lg"
                        >
                            Navigasi vertikal memudahkan melihat jalur keturunan
                            dari kakek-nenek buyut hingga cicit.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-800 bg-zinc-900/60 p-6 transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:bg-zinc-900 2xl:rounded-[2rem] 2xl:p-10 3xl:rounded-[2.5rem] 3xl:p-12 4xl:p-14"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/10 text-orange-400 2xl:h-16 2xl:w-16 2xl:rounded-2xl 3xl:h-20 3xl:w-20 3xl:rounded-3xl"
                        >
                            <BookOpen
                                class="h-5 w-5 2xl:h-8 2xl:w-8 3xl:h-10 3xl:w-10"
                            />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-white 2xl:mt-6 2xl:text-2xl 3xl:mt-8 3xl:text-3xl"
                        >
                            Arsip Kisah & Riwayat
                        </h3>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-400 2xl:mt-3 2xl:text-base 3xl:mt-4 3xl:text-lg"
                        >
                            Simpan memori, tempat/tanggal lahir, serta catatan
                            perjuangan keluarga besar Sukopuro.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-800 bg-zinc-900/60 p-6 transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:bg-zinc-900 2xl:rounded-[2rem] 2xl:p-10 3xl:rounded-[2.5rem] 3xl:p-12 4xl:p-14"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400 2xl:h-16 2xl:w-16 2xl:rounded-2xl 3xl:h-20 3xl:w-20 3xl:rounded-3xl"
                        >
                            <Users
                                class="h-5 w-5 2xl:h-8 2xl:w-8 3xl:h-10 3xl:w-10"
                            />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-white 2xl:mt-6 2xl:text-2xl 3xl:mt-8 3xl:text-3xl"
                        >
                            Ruang Silaturahmi Digital
                        </h3>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-400 2xl:mt-3 2xl:text-base 3xl:mt-4 3xl:text-lg"
                        >
                            Memudahkan anggota keluarga yang merantau untuk
                            tetap saling mengenal saudara satu garis keturunan.
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 3: POHON SILSILAH KELUARGA (Interactive Visualizer)   -->
            <!-- ============================================================== -->
            <section
                id="pohon-keluarga"
                class="relative pb-16 2xl:pb-28 3xl:pb-36 4xl:pb-44"
            >
                <!-- White Clean Container Card -->
                <div
                    class="rounded-[2.5rem] bg-white p-6 text-zinc-900 shadow-2xl sm:p-10 2xl:rounded-[3.5rem] 2xl:p-16 3xl:rounded-[4.5rem] 3xl:p-20 4xl:p-24"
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
                        class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-end 2xl:pb-8 3xl:pb-10"
                    >
                        <div>
                            <span
                                class="text-xs font-bold uppercase tracking-wider text-[#FF5722] 2xl:text-sm 3xl:text-base"
                                >Diagram Silsilah</span
                            >
                            <h2
                                class="text-2xl font-extrabold tracking-tight text-zinc-900 sm:text-3xl 2xl:text-4xl 3xl:text-5xl 4xl:text-6xl"
                            >
                                Pohon Silsilah Keluarga
                            </h2>
                            <p
                                class="mt-1 text-xs text-zinc-500 sm:text-sm 2xl:mt-2 2xl:text-base 3xl:text-xl"
                            >
                                Klik pada salah satu kotak anggota keluarga
                                untuk melihat rincian biodata lengkap
                            </p>
                        </div>

                        <!-- Zoom & View Mode Controls -->
                        <div
                            class="flex items-center gap-2 2xl:gap-3 3xl:gap-4"
                        >
                            <div
                                class="inline-flex rounded-full bg-zinc-100 p-1 2xl:p-1.5"
                            >
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition 2xl:px-5 2xl:py-2 2xl:text-sm 3xl:px-6 3xl:py-2.5 3xl:text-base"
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
                                    class="rounded-full px-3 py-1 text-xs font-bold transition 2xl:px-5 2xl:py-2 2xl:text-sm 3xl:px-6 3xl:py-2.5 3xl:text-base"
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
                                class="flex items-center gap-1.5 border-l border-zinc-200 pl-2 2xl:pl-3"
                            >
                                <button
                                    type="button"
                                    title="Perkecil"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 2xl:p-2.5"
                                    @click="zoomOut"
                                >
                                    <ZoomOut
                                        class="h-4 w-4 2xl:h-5 2xl:w-5 3xl:h-6 3xl:w-6"
                                    />
                                </button>
                                <span
                                    class="px-1 text-xs font-bold text-zinc-600 2xl:text-sm 3xl:text-base"
                                    >{{ Math.round(zoomLevel * 100) }}%</span
                                >
                                <button
                                    type="button"
                                    title="Perbesar"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 2xl:p-2.5"
                                    @click="zoomIn"
                                >
                                    <ZoomIn
                                        class="h-4 w-4 2xl:h-5 2xl:w-5 3xl:h-6 3xl:w-6"
                                    />
                                </button>
                                <button
                                    type="button"
                                    title="Reset Zoom"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 2xl:p-2.5"
                                    @click="resetZoom"
                                >
                                    <RotateCcw
                                        class="h-4 w-4 2xl:h-5 2xl:w-5 3xl:h-6 3xl:w-6"
                                    />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Guide Instructions Card -->
                    <div
                        class="mt-6 rounded-2xl border border-orange-100 bg-orange-50/70 p-4 sm:p-5 2xl:mt-8 2xl:rounded-3xl 2xl:p-8 3xl:mt-10 3xl:p-10"
                    >
                        <div
                            class="flex items-center gap-2 text-xs font-bold text-zinc-900 2xl:text-base 3xl:text-lg"
                        >
                            <Info
                                class="h-4 w-4 text-[#FF5722] 2xl:h-5 2xl:w-5 3xl:h-6 3xl:w-6"
                            />
                            <span>Panduan Membaca Diagram</span>
                        </div>
                        <div
                            class="mt-3 grid gap-3 text-xs sm:grid-cols-4 2xl:mt-4 2xl:gap-4 2xl:text-base 3xl:mt-6 3xl:gap-6"
                        >
                            <div
                                class="shadow-xs rounded-xl bg-white p-3 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800"
                                    >1. Arah Vertikal:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 2xl:mt-1 2xl:text-sm"
                                >
                                    Generasi pendiri di paling atas, garis anak
                                    menurun ke bawah.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl bg-white p-3 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800"
                                    >2. Garis Cabang:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 2xl:mt-1 2xl:text-sm"
                                >
                                    Menghubungkan orang tua dengan anak
                                    kandungnya.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl bg-white p-3 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800"
                                    >3. Tingkat Generasi:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 2xl:mt-1 2xl:text-sm"
                                >
                                    Setiap baris mengelompokkan generasi
                                    keturunan yang setara.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl bg-white p-3 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800"
                                    >4. Klik Kartu:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 2xl:mt-1 2xl:text-sm"
                                >
                                    Klik kotak nama untuk membuka rincian
                                    riwayat lengkap.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- TREE CANVAS -->
                    <div
                        v-if="activeTab === 'preview'"
                        class="relative my-8 overflow-x-auto rounded-3xl border border-zinc-200 bg-zinc-50/70 p-6 sm:p-10 2xl:my-12 2xl:rounded-[2.5rem] 2xl:p-16 3xl:my-16 3xl:p-20 4xl:p-24"
                    >
                        <div
                            class="flex min-w-[760px] flex-col items-center transition-transform duration-200 2xl:min-w-[1050px] 3xl:min-w-[1300px] 4xl:min-w-[1500px]"
                            :style="{
                                transform: `scale(${zoomLevel})`,
                                transformOrigin: 'top center',
                            }"
                        >
                            <!-- Gen 1 Root Node -->
                            <div class="flex flex-col items-center">
                                <div
                                    class="group w-60 cursor-pointer rounded-2xl border-2 border-[#FF5722] bg-white p-4 text-center shadow-lg transition hover:-translate-y-1 hover:shadow-xl 2xl:w-80 2xl:rounded-3xl 2xl:p-6 3xl:w-96 3xl:p-8 4xl:w-[420px]"
                                    @click="openMemberDetail(demoTree)"
                                >
                                    <span
                                        class="inline-block rounded-full bg-[#FF5722] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white 2xl:px-4 2xl:py-1 2xl:text-xs 3xl:text-sm"
                                    >
                                        Generasi 1 • Akar
                                    </span>
                                    <div
                                        class="mt-2 text-base font-bold text-zinc-900 transition group-hover:text-[#FF5722] 2xl:text-2xl 3xl:text-3xl"
                                    >
                                        {{ demoTree.name }}
                                    </div>
                                    <div
                                        class="text-[11px] font-medium text-zinc-500 2xl:text-base 3xl:text-lg"
                                    >
                                        Pasangan: {{ demoTree.spouse }}
                                    </div>
                                </div>
                                <!-- Connector -->
                                <div
                                    class="h-8 w-0.5 bg-orange-400 2xl:h-12 2xl:w-1 3xl:h-16"
                                ></div>
                                <div
                                    class="h-0.5 w-[560px] bg-orange-400 2xl:h-1 2xl:w-[820px] 3xl:w-[1040px] 4xl:w-[1240px]"
                                ></div>
                            </div>

                            <!-- Gen 2 Children Nodes -->
                            <div
                                class="mt-0 flex w-[640px] justify-between 2xl:w-[940px] 3xl:w-[1180px] 4xl:w-[1400px]"
                            >
                                <div
                                    v-for="child in demoTree.children"
                                    :key="child.id"
                                    class="flex flex-col items-center"
                                >
                                    <div
                                        class="h-6 w-0.5 bg-orange-400 2xl:h-10 2xl:w-1 3xl:h-12"
                                    ></div>
                                    <div
                                        class="3xl:w-76 4xl:w-84 group w-44 cursor-pointer rounded-2xl border border-zinc-200 bg-white p-3.5 text-center shadow-sm transition hover:-translate-y-1 hover:border-[#FF5722] hover:shadow-md 2xl:w-64 2xl:rounded-3xl 2xl:p-5 3xl:p-6"
                                        @click="openMemberDetail(child)"
                                    >
                                        <span
                                            class="rounded-full bg-zinc-100 px-2 py-0.5 text-[9px] font-bold text-zinc-600 2xl:px-3 2xl:py-1 2xl:text-xs 3xl:text-sm"
                                        >
                                            Generasi 2
                                        </span>
                                        <div
                                            class="mt-1.5 text-xs font-bold text-zinc-900 transition group-hover:text-[#FF5722] 2xl:text-lg 3xl:text-xl"
                                        >
                                            {{ child.name }}
                                        </div>
                                        <div
                                            class="text-[10px] text-zinc-400 2xl:text-xs 3xl:text-sm"
                                        >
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
                                            class="h-6 w-0.5 bg-zinc-300 2xl:h-8 2xl:w-1 3xl:h-10"
                                        ></div>
                                        <div
                                            class="flex gap-2 2xl:gap-3 3xl:gap-4"
                                        >
                                            <div
                                                v-for="gc in child.children"
                                                :key="gc.id"
                                                class="shadow-xs group w-32 cursor-pointer rounded-xl border border-zinc-200 bg-white p-2.5 text-center transition hover:border-[#FF5722] 2xl:w-44 2xl:rounded-2xl 2xl:p-4 3xl:w-52 3xl:p-5 4xl:w-60"
                                                @click="openMemberDetail(gc)"
                                            >
                                                <span
                                                    class="rounded-full bg-orange-50 px-1.5 py-0.5 text-[8px] font-bold text-[#EA580C] 2xl:px-2.5 2xl:py-1 2xl:text-xs"
                                                >
                                                    Gen 3
                                                </span>
                                                <div
                                                    class="mt-1 truncate text-[11px] font-bold text-zinc-900 group-hover:text-[#FF5722] 2xl:text-sm 3xl:text-base"
                                                >
                                                    {{ gc.name }}
                                                </div>
                                                <div
                                                    class="text-[9px] text-zinc-400 2xl:text-xs 3xl:text-sm"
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
                        class="my-8 flex min-h-[300px] flex-col items-center justify-center rounded-3xl border-2 border-dashed border-zinc-200 p-8 text-center 2xl:my-12 2xl:min-h-[400px] 2xl:p-14"
                    >
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-zinc-100 text-zinc-400 2xl:h-20 2xl:w-20"
                        >
                            <Users class="h-7 w-7 2xl:h-10 2xl:w-10" />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-zinc-800 2xl:text-xl"
                        >
                            Belum ada data anggota keluarga yang aktif.
                        </h3>
                        <p class="mt-1 text-xs text-zinc-500 2xl:text-sm">
                            Silakan beralih ke tab "Diagram Interaktif" untuk
                            melihat contoh silsilah.
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 4: FAQ & CONTACT SECTION ("Bring Your Vision to Life") -->
            <!-- ============================================================== -->
            <section
                id="faq-section"
                class="py-12 sm:py-16 2xl:py-24 3xl:py-32 4xl:py-40"
            >
                <div
                    class="grid gap-12 lg:grid-cols-12 lg:gap-8 2xl:gap-14 3xl:gap-20"
                >
                    <!-- Left: FAQ Accordion -->
                    <div class="lg:col-span-7">
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-[#FF5722] 2xl:text-base 3xl:text-lg"
                            >Tanya Jawab</span
                        >
                        <h2
                            class="mt-1 text-3xl font-extrabold tracking-tight text-white 2xl:text-4xl 3xl:text-5xl 4xl:text-6xl"
                        >
                            Pertanyaan yang Sering Diajukan
                        </h2>
                        <p
                            class="mt-2 text-xs text-zinc-400 sm:text-sm 2xl:text-lg 3xl:text-xl"
                        >
                            Temukan jawaban seputar pendaftaran anggota
                            keluarga, pembacaan trah, dan privasi data silsilah
                            KWS.
                        </p>

                        <div
                            class="mt-8 space-y-3 2xl:mt-10 2xl:space-y-4 3xl:mt-12 3xl:space-y-5"
                        >
                            <div
                                v-for="(faq, index) in faqs"
                                :key="index"
                                class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/70 transition hover:border-zinc-700 2xl:rounded-3xl"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-bold text-white transition hover:bg-zinc-800/50 2xl:px-8 2xl:py-6 3xl:px-10 3xl:py-7"
                                    @click="toggleFaq(index)"
                                >
                                    <span
                                        class="text-xs sm:text-sm 2xl:text-lg 3xl:text-xl"
                                        >{{ faq.q }}</span
                                    >
                                    <ChevronDown
                                        class="h-4 w-4 flex-shrink-0 text-zinc-400 transition-transform duration-200 2xl:h-6 2xl:w-6 3xl:h-7 3xl:w-7"
                                        :class="{
                                            'rotate-180 text-[#FF5722]':
                                                openFaqIndex === index,
                                        }"
                                    />
                                </button>
                                <div
                                    v-if="openFaqIndex === index"
                                    class="border-t border-zinc-800/80 bg-zinc-950/40 px-5 py-3.5 text-xs leading-relaxed text-zinc-300 sm:text-sm 2xl:px-8 2xl:py-6 2xl:text-base 3xl:px-10 3xl:py-7 3xl:text-lg"
                                >
                                    {{ faq.a }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Call to Action Card (Reference Card: Bring Your Vision to Life!) -->
                    <div id="hubungi-kami" class="lg:col-span-5">
                        <div
                            class="relative overflow-hidden rounded-3xl border border-zinc-800 bg-zinc-900/90 p-6 shadow-2xl sm:p-8 2xl:rounded-[2.5rem] 2xl:p-12 3xl:rounded-[3rem] 3xl:p-16 4xl:p-20"
                        >
                            <!-- Background Accent Glow -->
                            <div
                                class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[#FF5722]/20 blur-2xl 2xl:h-48 2xl:w-48 3xl:h-64 3xl:w-64"
                            ></div>

                            <span
                                class="inline-block rounded-full bg-[#FF5722]/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#FF5722] 2xl:px-4 2xl:py-1.5 2xl:text-xs 3xl:text-sm"
                            >
                                Layanan Anggota
                            </span>
                            <h3
                                class="mt-3 text-2xl font-extrabold text-white 2xl:text-3xl 3xl:text-4xl 4xl:text-5xl"
                            >
                                Tambahkan Anggota <br />Keluarga Anda!
                            </h3>
                            <p
                                class="mt-2 text-xs leading-relaxed text-zinc-400 sm:text-sm 2xl:text-base 3xl:text-xl"
                            >
                                Nama Anda atau keluarga belum tercatat dalam
                                diagram pohon silsilah? Hubungi admin utama kami
                                untuk proses verifikasi dan penambahan nama
                                secara resmi.
                            </p>

                            <!-- Quick Form / Action Trigger -->
                            <div
                                class="mt-6 space-y-3 2xl:mt-8 2xl:space-y-4 3xl:mt-10 3xl:space-y-5"
                            >
                                <a
                                    href="https://wa.me/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#FF5722] py-3 text-xs font-bold text-white shadow-lg shadow-orange-600/30 transition hover:bg-[#EA580C] active:scale-95 sm:text-sm 2xl:gap-3 2xl:py-4 2xl:text-base 3xl:py-5 3xl:text-xl"
                                >
                                    <MessageCircle
                                        class="h-4 w-4 2xl:h-6 2xl:w-6 3xl:h-7 3xl:w-7"
                                    />
                                    <span>Chat WhatsApp Admin</span>
                                </a>

                                <a
                                    href="mailto:info@kwsilsilah.com"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-zinc-700 bg-zinc-800 py-3 text-xs font-bold text-zinc-200 transition hover:bg-zinc-700 active:scale-95 sm:text-sm 2xl:gap-3 2xl:py-4 2xl:text-base 3xl:py-5 3xl:text-xl"
                                >
                                    <Mail
                                        class="h-4 w-4 text-[#FF5722] 2xl:h-6 2xl:w-6 3xl:h-7 3xl:w-7"
                                    />
                                    <span>Kirim Arsip via Email</span>
                                </a>
                            </div>

                            <div
                                class="mt-6 flex items-center gap-2 text-[11px] text-zinc-500 2xl:mt-8 2xl:text-xs 3xl:mt-10 3xl:text-sm"
                            >
                                <CheckCircle2
                                    class="h-4 w-4 flex-shrink-0 text-emerald-500 2xl:h-5 2xl:w-5"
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
                class="mt-8 overflow-hidden rounded-t-[2.5rem] bg-white text-zinc-800 shadow-2xl 2xl:mt-14 2xl:rounded-t-[3.5rem] 3xl:mt-20 3xl:rounded-t-[4rem]"
            >
                <div
                    class="px-6 py-12 sm:px-10 sm:py-16 2xl:px-16 2xl:py-20 3xl:px-24 3xl:py-28 4xl:px-32 4xl:py-36"
                >
                    <div
                        class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12 2xl:gap-14 3xl:gap-20"
                    >
                        <!-- Brand -->
                        <div class="lg:col-span-5">
                            <div
                                class="flex items-center gap-2 2xl:gap-3 3xl:gap-4"
                            >
                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FF5722] text-sm font-black text-white 2xl:h-12 2xl:w-12 2xl:rounded-2xl 2xl:text-xl 3xl:h-14 3xl:w-14 3xl:text-2xl"
                                >
                                    K
                                </span>
                                <span
                                    class="text-xl font-extrabold tracking-tight text-zinc-900 2xl:text-3xl 3xl:text-4xl 4xl:text-5xl"
                                >
                                    KWS
                                </span>
                            </div>
                            <p
                                class="mt-3 max-w-sm text-xs leading-relaxed text-zinc-600 sm:text-sm 2xl:max-w-lg 2xl:text-base 3xl:max-w-xl 3xl:text-xl"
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
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900 2xl:text-base 3xl:text-lg"
                            >
                                Navigasi Cepat
                            </div>
                            <ul
                                class="mt-4 space-y-2 text-xs text-zinc-600 sm:text-sm 2xl:mt-6 2xl:space-y-3 2xl:text-base 3xl:text-lg"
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
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900 2xl:text-base 3xl:text-lg"
                            >
                                Hubungi Kami
                            </div>
                            <ul
                                class="mt-4 space-y-2.5 text-xs text-zinc-600 sm:text-sm 2xl:mt-6 2xl:space-y-3.5 2xl:text-base 3xl:text-lg"
                            >
                                <li class="flex items-center gap-2 2xl:gap-3">
                                    <Phone
                                        class="h-4 w-4 text-[#FF5722] 2xl:h-5 2xl:w-5"
                                    />
                                    <span>+62 812-3456-7890</span>
                                </li>
                                <li class="flex items-center gap-2 2xl:gap-3">
                                    <Mail
                                        class="h-4 w-4 text-[#FF5722] 2xl:h-5 2xl:w-5"
                                    />
                                    <span>info@kwsilsilah.com</span>
                                </li>
                                <li class="flex items-center gap-2 2xl:gap-3">
                                    <MapPin
                                        class="h-4 w-4 text-[#FF5722] 2xl:h-5 2xl:w-5"
                                    />
                                    <span>Sukopuro, Jawa Timur, Indonesia</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Bottom Copyright Bar -->
                    <div
                        class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-200 pt-6 text-xs text-zinc-500 sm:flex-row 2xl:mt-14 2xl:pt-8 2xl:text-sm 3xl:mt-16 3xl:text-base"
                    >
                        <p>
                            © 2025 Kumpulan Warga Sukopuro (KWS). Seluruh hak
                            cipta dilindungi.
                        </p>
                        <div class="flex items-center gap-4 2xl:gap-6">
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
                <div class="h-2 w-full bg-[#FF5722] 2xl:h-3"></div>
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
                class="w-full max-w-md overflow-hidden rounded-[2rem] border border-zinc-200 bg-white text-zinc-900 shadow-2xl transition-all 2xl:max-w-xl 2xl:rounded-[2.5rem] 3xl:max-w-2xl"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50 px-6 py-4 2xl:px-8 2xl:py-5"
                >
                    <div class="flex items-center gap-2.5 2xl:gap-3">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-xs font-bold text-[#FF5722] 2xl:h-12 2xl:w-12 2xl:text-base"
                        >
                            G{{ selectedMember.generation }}
                        </div>
                        <div>
                            <h3
                                class="text-sm font-bold text-zinc-900 2xl:text-lg"
                            >
                                Biodata Anggota Keluarga
                            </h3>
                            <span class="text-[10px] text-zinc-500 2xl:text-xs"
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
                        <X class="h-5 w-5 2xl:h-6 2xl:w-6" />
                    </button>
                </div>

                <!-- Modal Body -->
                <div
                    class="space-y-4 p-6 text-xs sm:text-sm 2xl:space-y-6 2xl:p-8 2xl:text-base"
                >
                    <div>
                        <div
                            class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 2xl:text-xs"
                        >
                            Nama Lengkap
                        </div>
                        <div
                            class="text-lg font-extrabold text-zinc-900 2xl:text-2xl"
                        >
                            {{ selectedMember.name }}
                        </div>
                        <div
                            v-if="selectedMember.alias"
                            class="text-xs font-semibold text-[#FF5722] 2xl:text-sm"
                        >
                            {{ selectedMember.alias }}
                        </div>
                    </div>

                    <div
                        class="grid grid-cols-2 gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 2xl:gap-4 2xl:p-6"
                    >
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400 2xl:text-xs"
                            >
                                Tahun Lahir
                            </div>
                            <div
                                class="font-semibold text-zinc-800 2xl:text-base"
                            >
                                {{ selectedMember.birthDate || '-' }}
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400 2xl:text-xs"
                            >
                                Tempat Lahir
                            </div>
                            <div
                                class="font-semibold text-zinc-800 2xl:text-base"
                            >
                                {{ selectedMember.birthPlace || '-' }}
                            </div>
                        </div>
                        <div v-if="selectedMember.spouse" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400 2xl:text-xs"
                            >
                                Pasangan
                            </div>
                            <div
                                class="font-semibold text-zinc-800 2xl:text-base"
                            >
                                {{ selectedMember.spouse }}
                            </div>
                        </div>
                        <div v-if="selectedMember.parents" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400 2xl:text-xs"
                            >
                                Orang Tua
                            </div>
                            <div
                                class="font-semibold text-zinc-800 2xl:text-base"
                            >
                                {{ selectedMember.parents }}
                            </div>
                        </div>
                    </div>

                    <div v-if="selectedMember.notes">
                        <div
                            class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 2xl:text-xs"
                        >
                            Catatan Riwayat Hidup
                        </div>
                        <p
                            class="mt-1 leading-relaxed text-zinc-600 2xl:text-base"
                        >
                            {{ selectedMember.notes }}
                        </p>
                    </div>

                    <div
                        class="flex items-center gap-2 pt-2 text-[11px] font-medium text-emerald-600 2xl:text-xs"
                    >
                        <CheckCircle2 class="h-4 w-4 2xl:h-5 2xl:w-5" />
                        <span
                            >Data terverifikasi dalam arsip paguyuban KWS.</span
                        >
                    </div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="border-t border-zinc-100 bg-zinc-50 px-6 py-3 text-right 2xl:px-8 2xl:py-4"
                >
                    <button
                        type="button"
                        class="rounded-full bg-zinc-900 px-5 py-2 text-xs font-bold text-white transition hover:bg-zinc-800 2xl:px-7 2xl:py-3 2xl:text-sm"
                        @click="closeMemberDetail"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
