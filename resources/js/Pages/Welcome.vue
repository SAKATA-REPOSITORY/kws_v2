<script setup lang="ts">
import HeroVideoBackground from '@/Components/HeroVideoBackground.vue';
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowUpRight,
    BookOpen,
    CheckCircle2,
    ChevronDown,
    Clock,
    Info,
    Layers,
    Mail,
    MapPin,
    MessageCircle,
    Pause,
    Phone,
    Play,
    RotateCcw,
    Search,
    TreeDeciduous,
    Users,
    X,
    ZoomIn,
    ZoomOut,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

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

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();

// ==========================================
// BACKGROUND VIDEO CONTROLS
// ==========================================
const heroVideoBgRef = ref<InstanceType<typeof HeroVideoBackground> | null>(
    null,
);
const isVideoPlaying = ref(true);

function toggleVideoPlayback() {
    if (heroVideoBgRef.value) {
        heroVideoBgRef.value.togglePlayback();
    }
}

// ==========================================
// SEARCH & INTERACTIVE TREE STATE
// ==========================================
const searchQuery = ref('');
const isSearchOpen = ref(false);
const navbarSearchInput = ref<HTMLInputElement | null>(null);

function focusNavbarSearch() {
    isSearchOpen.value = true;
    navbarSearchInput.value?.focus();
}

function onSearchBlur() {
    setTimeout(() => {
        isSearchOpen.value = false;
    }, 200);
}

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
</script>

<template>
    <Head title="KWS Silsilah Keluarga - Jelajahi Silsilah, Kenali Akar" />

    <!-- Main Outer Wrapper: Dual Theme (Light Mode slate-100 / Dark Mode deep charcoal #111114) -->
    <div
        class="min-h-screen bg-slate-100 text-zinc-900 antialiased transition-colors duration-300 selection:bg-[#FF5722] selection:text-white dark:bg-[#111114] dark:text-zinc-100"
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
            class="relative mx-auto w-full max-w-7xl px-4 pt-3 sm:px-6 sm:pt-4 lg:px-8"
        >
            <!-- ============================================================== -->
            <!-- HERO CONTAINER CARD (Fixed Video Background with Shadow Scrim) -->
            <!-- ============================================================== -->
            <div
                class="relative overflow-hidden rounded-[2rem] bg-zinc-950 text-white shadow-2xl transition-all sm:rounded-[2.5rem]"
            >
                <!-- Dedicated Hero Video Background Component (with poster, intersection observer & smooth fade-in) -->
                <HeroVideoBackground
                    ref="heroVideoBgRef"
                    v-model:is-playing="isVideoPlaying"
                />

                <!-- TOP EMBEDDED NAVIGATION BAR (Capsule Pill Style - 1080p Standard) -->
                <div class="relative z-30 px-3 pt-3 sm:px-6 sm:pt-4">
                    <nav
                        class="mx-auto flex max-w-5xl items-center justify-between gap-2.5 rounded-full border border-white/15 bg-zinc-950/80 px-3.5 py-1.5 text-white shadow-xl backdrop-blur-md sm:gap-4 sm:px-5 sm:py-2"
                    >
                        <!-- Brand Logo on the Far Left -->
                        <a
                            href="#"
                            class="flex flex-shrink-0 items-center gap-2 pr-1"
                        >
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FF5722] text-xs font-black text-white shadow-sm sm:h-7 sm:w-7 sm:text-sm"
                            >
                                K
                            </span>
                            <span
                                class="text-sm font-extrabold tracking-tight text-white sm:text-base"
                            >
                                KWS
                            </span>
                        </a>

                        <!-- CENTER: Live Family Search Bar (Mengisi Bagian Tengah Agar Tidak Kosong) -->
                        <div
                            class="relative mx-1 max-w-[200px] flex-1 sm:max-w-xs md:max-w-sm"
                        >
                            <div class="relative">
                                <Search
                                    class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-zinc-400"
                                />
                                <input
                                    ref="navbarSearchInput"
                                    v-model="searchQuery"
                                    type="text"
                                    placeholder="Cari anggota keluarga..."
                                    class="w-full rounded-full border border-white/15 bg-white/10 py-1 pl-8 pr-7 text-xs text-white placeholder-zinc-400 backdrop-blur-md transition focus:border-[#FF5722] focus:bg-zinc-900 focus:outline-none focus:ring-1 focus:ring-[#FF5722] sm:py-1.5 sm:text-xs"
                                    @focus="isSearchOpen = true"
                                    @blur="onSearchBlur"
                                    @keydown.esc="isSearchOpen = false"
                                />
                                <button
                                    v-if="searchQuery"
                                    type="button"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-white"
                                    @click="
                                        searchQuery = '';
                                        isSearchOpen = false;
                                    "
                                >
                                    <X class="h-3 w-3" />
                                </button>
                            </div>

                            <!-- Search Dropdown Floating Panel -->
                            <div
                                v-if="isSearchOpen && searchQuery.trim()"
                                class="absolute left-0 right-0 top-full z-50 mt-2 max-h-60 overflow-y-auto rounded-2xl border border-zinc-700 bg-zinc-950/95 p-2 text-left shadow-2xl backdrop-blur-xl"
                            >
                                <div
                                    class="flex items-center justify-between px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                >
                                    <span>Hasil Pencarian</span>
                                    <button
                                        type="button"
                                        class="text-zinc-500 hover:text-zinc-300"
                                        @mousedown.prevent="
                                            isSearchOpen = false
                                        "
                                    >
                                        Tutup
                                    </button>
                                </div>
                                <div
                                    v-if="searchResults.length === 0"
                                    class="px-2.5 py-3 text-center text-xs text-zinc-400"
                                >
                                    Nama "{{ searchQuery }}" tidak ditemukan
                                </div>
                                <ul v-else class="space-y-1">
                                    <li
                                        v-for="res in searchResults"
                                        :key="res.id"
                                        class="flex cursor-pointer items-center justify-between rounded-xl px-2.5 py-1.5 text-xs transition hover:bg-zinc-800"
                                        @mousedown.prevent="
                                            openMemberDetail(res);
                                            isSearchOpen = false;
                                        "
                                    >
                                        <div class="min-w-0 pr-2">
                                            <div
                                                class="truncate font-bold text-white"
                                            >
                                                {{ res.name }}
                                            </div>
                                            <div
                                                class="truncate text-[10px] text-zinc-400"
                                            >
                                                {{
                                                    res.alias ||
                                                    res.birthPlace ||
                                                    '-'
                                                }}
                                            </div>
                                        </div>
                                        <span
                                            class="flex-shrink-0 rounded-full bg-orange-500/20 px-2 py-0.5 text-[9px] font-bold text-orange-400"
                                        >
                                            Gen {{ res.generation }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Right Navigation Links & Controls -->
                        <div
                            class="flex flex-shrink-0 items-center gap-2 text-xs font-medium sm:gap-3.5 lg:gap-4"
                        >
                            <a
                                href="#about-kws"
                                class="hidden text-zinc-300 transition hover:text-white md:inline"
                                >Tentang Kami</a
                            >
                            <a
                                href="#hubungi-kami"
                                class="hidden text-zinc-300 transition hover:text-white md:inline"
                                >Kontak</a
                            >
                            <button
                                type="button"
                                class="hidden text-zinc-300 transition hover:text-white sm:inline"
                                @click="scrollToTree"
                            >
                                Pohon Silsilah
                            </button>
                            <button
                                type="button"
                                class="hidden text-zinc-300 transition hover:text-white sm:inline"
                                @click="scrollToFaq"
                            >
                                FAQ
                            </button>

                            <!-- Theme Toggle (Light / Dark / Auto Device) -->
                            <ThemeToggle />

                            <Link
                                v-if="canLogin && $page.props.auth?.user"
                                :href="route('dashboard')"
                                class="hidden rounded-full bg-[#FF5722] px-3.5 py-1 text-xs font-bold text-white shadow-md transition hover:bg-[#EA580C] sm:inline-block"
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

                <!-- HERO MAIN CONTENT (2-Column Layout - 1080p Standard) -->
                <div
                    class="relative z-10 px-5 pb-5 pt-3 sm:px-8 sm:pb-6 sm:pt-4 lg:px-10 lg:pb-7"
                >
                    <!-- 2-COLUMN GRID (Left Headline & Akses Cepat, Right Floating Frosted Card) -->
                    <div
                        class="grid items-center gap-6 lg:grid-cols-12 lg:gap-8"
                    >
                        <!-- LEFT COLUMN: Main Typography & Akses Cepat -->
                        <div class="text-left lg:col-span-7">
                            <!-- Small Accent Badge -->
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-orange-500/30 bg-orange-500/15 px-3 py-0.5 text-xs font-bold text-orange-400 backdrop-blur-md"
                            >
                                <span
                                    class="h-2 w-2 animate-pulse rounded-full bg-[#FF5722]"
                                ></span>
                                <span>Dokumentasi Resmi Trah Sukopuro</span>
                            </div>

                            <!-- Main Headline -->
                            <h1
                                class="mt-2.5 text-2xl font-extrabold leading-tight tracking-tight text-white drop-shadow-md sm:text-3xl lg:text-4xl"
                            >
                                Membangun Generasi Unggul,<br />
                                <span class="text-[#FF5722]"
                                    >Merawat Akar Silsilah</span
                                >
                                Sukopuro
                            </h1>

                            <!-- Subtitle Description -->
                            <p
                                class="mt-2.5 max-w-xl text-xs font-normal leading-relaxed text-zinc-200 drop-shadow sm:text-sm"
                            >
                                Temukan catatan riwayat garis keturunan keluarga
                                besar Sukopuro, jelajahi hubungan antar
                                generasi, dan jaga kelestarian ikatan
                                silaturahmi trah dalam arsip digital terpadu.
                            </p>

                            <!-- Akses Cepat (Quick Access Buttons with ↗, matching reference) -->
                            <div class="mt-5 sm:mt-6">
                                <div
                                    class="text-[11px] font-bold uppercase tracking-wider text-zinc-300 drop-shadow sm:text-xs"
                                >
                                    Akses Cepat
                                </div>
                                <div
                                    class="mt-2.5 flex flex-wrap items-center gap-2 sm:gap-2.5"
                                >
                                    <button
                                        type="button"
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/60 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition hover:border-[#FF5722] hover:bg-[#FF5722] active:scale-95 sm:px-4 sm:py-2"
                                        @click="scrollToTree"
                                    >
                                        <span>Pohon Silsilah</span>
                                        <ArrowUpRight
                                            class="h-3.5 w-3.5 text-[#FF5722] transition group-hover:text-white"
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/60 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition hover:border-[#FF5722] hover:bg-[#FF5722] active:scale-95 sm:px-4 sm:py-2"
                                        @click="focusNavbarSearch"
                                    >
                                        <span>Cari Anggota</span>
                                        <Search
                                            class="h-3.5 w-3.5 text-[#FF5722] transition group-hover:text-white"
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/60 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition hover:border-[#FF5722] hover:bg-[#FF5722] active:scale-95 sm:px-4 sm:py-2"
                                        @click="scrollToFaq"
                                    >
                                        <span>Tanya Admin</span>
                                        <MessageCircle
                                            class="h-3.5 w-3.5 text-[#FF5722] transition group-hover:text-white"
                                        />
                                    </button>
                                    <a
                                        href="#about-kws"
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/60 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition hover:border-[#FF5722] hover:bg-[#FF5722] active:scale-95 sm:px-4 sm:py-2"
                                    >
                                        <span>Tentang KWS</span>
                                        <ArrowUpRight
                                            class="h-3.5 w-3.5 text-[#FF5722] transition group-hover:text-white"
                                        />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Floating Frosted Glassmorphic Stats Card (1080p Standard) -->
                        <div
                            class="flex justify-center lg:col-span-5 lg:justify-end"
                        >
                            <div
                                class="relative w-full max-w-sm overflow-hidden rounded-3xl border border-white/20 bg-zinc-950/70 p-5 shadow-2xl backdrop-blur-xl transition hover:border-[#FF5722]/50 sm:max-w-md sm:p-5"
                            >
                                <!-- Ambient Card Glow -->
                                <div
                                    class="pointer-events-none absolute -right-12 -top-12 h-36 w-36 rounded-full bg-[#FF5722]/20 blur-2xl"
                                ></div>

                                <!-- Card Header (Icon + Org Identity + Video Toggle) -->
                                <div
                                    class="flex items-center justify-between gap-3"
                                >
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#FF5722] text-white shadow-lg shadow-orange-600/30"
                                        >
                                            <TreeDeciduous class="h-6 w-6" />
                                        </div>
                                        <div>
                                            <h2
                                                class="text-sm font-extrabold text-white drop-shadow sm:text-base"
                                            >
                                                Kumpulan Warga Sukopuro
                                            </h2>
                                            <p
                                                class="text-[11px] font-medium text-zinc-300 drop-shadow sm:text-xs"
                                            >
                                                Silsilah Trah & Arsip Digital
                                                Resmi
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Video Toggle Button -->
                                    <button
                                        type="button"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/15 bg-black/40 text-zinc-300 backdrop-blur-md transition hover:bg-black/70 hover:text-white"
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
                                    </button>
                                </div>

                                <!-- 2x2 Stats Grid (Matching Reference Layout) -->
                                <div
                                    class="my-3.5 grid grid-cols-2 gap-3 border-y border-white/10 py-3 sm:gap-3.5 sm:py-3.5"
                                >
                                    <!-- Stat 1: Anggota Keluarga -->
                                    <div class="space-y-0.5">
                                        <div
                                            class="flex items-center gap-1.5 text-orange-400"
                                        >
                                            <Users class="h-3.5 w-3.5" />
                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                            >
                                                Anggota
                                            </span>
                                        </div>
                                        <div
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl"
                                        >
                                            200+
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300"
                                        >
                                            Anggota Terdata
                                        </div>
                                    </div>

                                    <!-- Stat 2: Tingkat Generasi -->
                                    <div class="space-y-0.5">
                                        <div
                                            class="flex items-center gap-1.5 text-orange-400"
                                        >
                                            <Layers class="h-3.5 w-3.5" />
                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                            >
                                                Generasi
                                            </span>
                                        </div>
                                        <div
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl"
                                        >
                                            4
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300"
                                        >
                                            Tingkat Generasi
                                        </div>
                                    </div>

                                    <!-- Stat 3: Data Terverifikasi -->
                                    <div class="space-y-0.5">
                                        <div
                                            class="flex items-center gap-1.5 text-orange-400"
                                        >
                                            <CheckCircle2 class="h-3.5 w-3.5" />
                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                            >
                                                Validasi
                                            </span>
                                        </div>
                                        <div
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl"
                                        >
                                            98%
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300"
                                        >
                                            Data Terverifikasi
                                        </div>
                                    </div>

                                    <!-- Stat 4: Tahun Warisan Sejarah -->
                                    <div class="space-y-0.5">
                                        <div
                                            class="flex items-center gap-1.5 text-orange-400"
                                        >
                                            <Clock class="h-3.5 w-3.5" />
                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                            >
                                                Warisan
                                            </span>
                                        </div>
                                        <div
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl"
                                        >
                                            50+
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300"
                                        >
                                            Tahun Sejarah Trah
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer: Two Status Tags -->
                                <div
                                    class="flex items-center justify-between text-xs"
                                >
                                    <div class="flex flex-col">
                                        <span
                                            class="text-[9px] font-medium text-zinc-400"
                                            >Status Trah</span
                                        >
                                        <span
                                            class="text-xs font-bold text-white sm:text-sm"
                                            >A (Terverifikasi)</span
                                        >
                                    </div>
                                    <div class="flex flex-col text-right">
                                        <span
                                            class="text-[9px] font-medium text-zinc-400"
                                            >Akses Data</span
                                        >
                                        <span
                                            class="text-xs font-bold text-orange-400 sm:text-sm"
                                            >Warga Sukopuro</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BOTTOM CENTER: SCROLL MOUSE INDICATOR -->
                    <div
                        class="relative z-20 mt-4 flex flex-col items-center justify-center text-center sm:mt-5"
                    >
                        <a
                            href="#about-kws"
                            class="group inline-flex flex-col items-center gap-1 text-[10px] font-bold uppercase tracking-widest text-zinc-300 transition hover:text-white"
                        >
                            <span class="tracking-[0.25em]">SCROLL</span>
                            <div
                                class="flex h-4 w-3 items-start justify-center rounded-full border border-white/40 p-0.5"
                            >
                                <div
                                    class="h-1 w-1 animate-bounce rounded-full bg-[#FF5722]"
                                ></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- 4 BAGAN / KARTU STATISTIK RINGKASAN DI BAWAH HERO (DIKEMBALIKAN) -->
            <!-- ============================================================== -->
            <div
                class="mt-3.5 overflow-hidden rounded-2xl border border-zinc-200 bg-white/95 shadow-md backdrop-blur-md transition-colors duration-300 dark:border-zinc-800/80 dark:bg-zinc-900/85 dark:shadow-xl sm:mt-4"
            >
                <div
                    class="grid grid-cols-2 divide-y divide-zinc-200 text-zinc-900 dark:divide-zinc-800/80 dark:text-white md:grid-cols-4 md:divide-x md:divide-y-0"
                >
                    <!-- Bagan 1: Anggota Keluarga -->
                    <div
                        class="p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                    >
                        <div
                            class="text-xl font-black tracking-tight text-[#FF5722] sm:text-2xl lg:text-3xl"
                        >
                            200+
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            Anggota Keluarga
                        </div>
                    </div>

                    <!-- Bagan 2: Data Terverifikasi -->
                    <div
                        class="p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                    >
                        <div
                            class="text-xl font-black tracking-tight text-[#FF5722] sm:text-2xl lg:text-3xl"
                        >
                            98%
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            Data Terverifikasi
                        </div>
                    </div>

                    <!-- Bagan 3: Tingkat Generasi -->
                    <div
                        class="p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                    >
                        <div
                            class="text-xl font-black tracking-tight text-[#FF5722] sm:text-2xl lg:text-3xl"
                        >
                            4
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            Tingkat Generasi
                        </div>
                    </div>

                    <!-- Bagan 4: Tahun Warisan Sejarah -->
                    <div
                        class="p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                    >
                        <div
                            class="text-xl font-black tracking-tight text-[#FF5722] sm:text-2xl lg:text-3xl"
                        >
                            50+
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            Tahun Warisan Sejarah
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION 2: EDITORIAL INTRO ("Turn your Ideas into Reality")   -->
            <!-- ============================================================== -->
            <section id="about-kws" class="py-12 sm:py-16 lg:py-20">
                <div class="grid items-center gap-6 lg:grid-cols-12 lg:gap-10">
                    <div class="lg:col-span-5">
                        <h2
                            class="text-2xl font-extrabold leading-tight tracking-tight text-zinc-900 dark:text-white sm:text-3xl lg:text-4xl"
                        >
                            Merawat Ikatan<br />
                            Menjadi <span class="text-[#FF5722]">Abadi!</span>
                        </h2>
                    </div>
                    <div class="lg:col-span-7">
                        <p
                            class="text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm lg:text-base"
                        >
                            Di
                            <strong class="text-zinc-900 dark:text-white"
                                >Kumpulan Warga Sukopuro (KWS)</strong
                            >, kami tidak sekadar mencatat nama: kami
                            mendengarkan cerita para sesepuh, merangkum sejarah
                            setiap cabang, dan menyatukannya dalam sistem pohon
                            digital. Setiap anggota keluarga memiliki tempat,
                            setiap generasi mewarisi kebanggaan.
                        </p>
                    </div>
                </div>

                <!-- 3 Feature Highlight Cards (Dual Theme Responsive Cards - 1080p Standard) -->
                <div class="mt-8 grid gap-4 sm:grid-cols-3 sm:gap-5">
                    <div
                        class="group rounded-3xl border border-zinc-200/90 bg-white/90 p-5 shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 sm:p-6"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FF5722]/10 text-[#FF5722]"
                        >
                            <TreeDeciduous class="h-5 w-5" />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            Struktur Trah Terorganisir
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            Navigasi vertikal memudahkan melihat jalur keturunan
                            dari kakek-nenek buyut hingga cicit.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-200/90 bg-white/90 p-5 shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 sm:p-6"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/10 text-orange-400"
                        >
                            <BookOpen class="h-5 w-5" />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            Arsip Kisah & Riwayat
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            Simpan memori, tempat/tanggal lahir, serta catatan
                            perjuangan keluarga besar Sukopuro.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-200/90 bg-white/90 p-5 shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 sm:p-6"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400"
                        >
                            <Users class="h-5 w-5" />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            Ruang Silaturahmi Digital
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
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
                        <div>
                            <span
                                class="text-xs font-bold uppercase tracking-wider text-[#FF5722]"
                                >Diagram Silsilah</span
                            >
                            <h2
                                class="text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-3xl lg:text-4xl"
                            >
                                Pohon Silsilah Keluarga
                            </h2>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm"
                            >
                                Klik pada salah satu kotak anggota keluarga
                                untuk melihat rincian biodata lengkap
                            </p>
                        </div>

                        <!-- Zoom & View Mode Controls -->
                        <div class="flex items-center gap-2">
                            <div
                                class="inline-flex rounded-full bg-zinc-100 p-1 dark:bg-zinc-900"
                            >
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition sm:px-4"
                                    :class="
                                        activeTab === 'preview'
                                            ? 'bg-zinc-900 text-white shadow-sm dark:bg-[#FF5722]'
                                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                                    "
                                    @click="activeTab = 'preview'"
                                >
                                    Diagram Interaktif
                                </button>
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition sm:px-4"
                                    :class="
                                        activeTab === 'empty'
                                            ? 'bg-zinc-900 text-white shadow-sm dark:bg-[#FF5722]'
                                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                                    "
                                    @click="activeTab = 'empty'"
                                >
                                    Status Kosong
                                </button>
                            </div>

                            <div
                                v-if="activeTab === 'preview'"
                                class="flex items-center gap-1.5 border-l border-zinc-200 pl-2 dark:border-zinc-800 sm:pl-3"
                            >
                                <button
                                    type="button"
                                    title="Perkecil"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:p-2"
                                    @click="zoomOut"
                                >
                                    <ZoomOut class="h-4 w-4" />
                                </button>
                                <span
                                    class="px-1 text-xs font-bold text-zinc-600 dark:text-zinc-300"
                                    >{{ Math.round(zoomLevel * 100) }}%</span
                                >
                                <button
                                    type="button"
                                    title="Perbesar"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:p-2"
                                    @click="zoomIn"
                                >
                                    <ZoomIn class="h-4 w-4" />
                                </button>
                                <button
                                    type="button"
                                    title="Reset Zoom"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:p-2"
                                    @click="resetZoom"
                                >
                                    <RotateCcw class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Guide Instructions Card -->
                    <div
                        class="mt-5 rounded-2xl border border-orange-200/80 bg-orange-50/80 p-4 dark:border-orange-950/50 dark:bg-orange-950/20 sm:p-5"
                    >
                        <div
                            class="flex items-center gap-2 text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                        >
                            <Info class="h-4 w-4 text-[#FF5722]" />
                            <span>Panduan Membaca Diagram</span>
                        </div>
                        <div
                            class="mt-3 grid gap-3 text-xs sm:grid-cols-4 sm:gap-4"
                        >
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >1. Arah Vertikal:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    Generasi pendiri di paling atas, garis anak
                                    menurun ke bawah.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >2. Garis Cabang:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    Menghubungkan orang tua dengan anak
                                    kandungnya.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >3. Tingkat Generasi:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    Setiap baris mengelompokkan generasi
                                    keturunan yang setara.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >4. Klik Kartu:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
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
                        class="relative my-8 overflow-x-auto rounded-3xl border border-zinc-200 bg-zinc-50/70 p-6 dark:border-zinc-800 dark:bg-zinc-900/40 sm:p-10"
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
                                    class="group w-60 cursor-pointer rounded-2xl border-2 border-[#FF5722] bg-white p-4 text-center shadow-lg transition hover:-translate-y-1 hover:shadow-xl dark:bg-zinc-900"
                                    @click="openMemberDetail(demoTree)"
                                >
                                    <span
                                        class="inline-block rounded-full bg-[#FF5722] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white"
                                    >
                                        Generasi 1 • Akar
                                    </span>
                                    <div
                                        class="mt-2 text-base font-bold text-zinc-900 transition group-hover:text-[#FF5722] dark:text-white"
                                    >
                                        {{ demoTree.name }}
                                    </div>
                                    <div
                                        class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400"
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
                                        class="group w-44 cursor-pointer rounded-2xl border border-zinc-200 bg-white p-3.5 text-center shadow-sm transition hover:-translate-y-1 hover:border-[#FF5722] hover:shadow-md dark:border-zinc-700/80 dark:bg-zinc-900"
                                        @click="openMemberDetail(child)"
                                    >
                                        <span
                                            class="rounded-full bg-zinc-100 px-2 py-0.5 text-[9px] font-bold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300"
                                        >
                                            Generasi 2
                                        </span>
                                        <div
                                            class="mt-1.5 text-xs font-bold text-zinc-900 transition group-hover:text-[#FF5722] dark:text-white"
                                        >
                                            {{ child.name }}
                                        </div>
                                        <div
                                            class="text-[10px] text-zinc-400 dark:text-zinc-400"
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
                                            class="h-6 w-0.5 bg-zinc-300 dark:bg-zinc-700"
                                        ></div>
                                        <div class="flex gap-2">
                                            <div
                                                v-for="gc in child.children"
                                                :key="gc.id"
                                                class="shadow-xs group w-32 cursor-pointer rounded-xl border border-zinc-200 bg-white p-2.5 text-center transition hover:border-[#FF5722] dark:border-zinc-700/80 dark:bg-zinc-900"
                                                @click="openMemberDetail(gc)"
                                            >
                                                <span
                                                    class="rounded-full bg-orange-50 px-1.5 py-0.5 text-[8px] font-bold text-[#EA580C] dark:bg-orange-950/60 dark:text-orange-400"
                                                >
                                                    Gen 3
                                                </span>
                                                <div
                                                    class="mt-1 truncate text-[11px] font-bold text-zinc-900 group-hover:text-[#FF5722] dark:text-white"
                                                >
                                                    {{ gc.name }}
                                                </div>
                                                <div
                                                    class="text-[9px] text-zinc-400 dark:text-zinc-400"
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
                            Belum ada data anggota keluarga yang aktif.
                        </h3>
                        <p
                            class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            Silakan beralih ke tab "Diagram Interaktif" untuk
                            melihat contoh silsilah.
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 4: FAQ & CONTACT SECTION ("Bring Your Vision to Life") -->
            <!-- ============================================================== -->
            <section id="faq-section" class="py-12 sm:py-16 lg:py-20">
                <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
                    <!-- Left: FAQ Accordion -->
                    <div class="lg:col-span-7">
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-[#FF5722]"
                            >Tanya Jawab</span
                        >
                        <h2
                            class="mt-1 text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-3xl lg:text-4xl"
                        >
                            Pertanyaan yang Sering Diajukan
                        </h2>
                        <p
                            class="mt-2 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            Temukan jawaban seputar pendaftaran anggota
                            keluarga, pembacaan trah, dan privasi data silsilah
                            KWS.
                        </p>

                        <div class="mt-6 space-y-3 sm:mt-8">
                            <div
                                v-for="(faq, index) in faqs"
                                :key="index"
                                class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900/70 dark:hover:border-zinc-700"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-bold text-zinc-900 transition hover:bg-zinc-50 dark:text-white dark:hover:bg-zinc-800/50"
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
                                    class="border-t border-zinc-100 bg-zinc-50/80 px-5 py-3.5 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300 sm:text-sm"
                                >
                                    {{ faq.a }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Call to Action Card (Reference Card: Bring Your Vision to Life!) -->
                    <div id="hubungi-kami" class="lg:col-span-5">
                        <div
                            class="relative overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-900/90 dark:shadow-2xl sm:p-8"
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
                            <h3
                                class="mt-3 text-2xl font-extrabold text-zinc-900 dark:text-white sm:text-3xl"
                            >
                                Tambahkan Anggota <br />Keluarga Anda!
                            </h3>
                            <p
                                class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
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
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-zinc-200 bg-zinc-100 py-3 text-xs font-bold text-zinc-800 transition hover:bg-zinc-200 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                                >
                                    <Mail class="h-4 w-4 text-[#FF5722]" />
                                    <span>Kirim Arsip via Email</span>
                                </a>
                            </div>

                            <div
                                class="mt-6 flex items-center gap-2 text-[11px] text-zinc-500 dark:text-zinc-400"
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
                class="mt-8 overflow-hidden rounded-t-[2.5rem] border-t border-zinc-200 bg-white text-zinc-800 shadow-2xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-300"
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
                                    class="text-xl font-extrabold tracking-tight text-zinc-900 dark:text-white"
                                >
                                    KWS
                                </span>
                            </div>
                            <p
                                class="mt-3 max-w-sm text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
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
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-white"
                            >
                                Navigasi Cepat
                            </div>
                            <ul
                                class="mt-4 space-y-2 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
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
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-white"
                            >
                                Hubungi Kami
                            </div>
                            <ul
                                class="mt-4 space-y-2.5 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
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
                        class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-200 pt-6 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-500 sm:flex-row"
                    >
                        <p>
                            © 2025 Kumpulan Warga Sukopuro (KWS). Seluruh hak
                            cipta dilindungi.
                        </p>
                        <div class="flex items-center gap-4">
                            <a
                                href="#"
                                class="hover:text-zinc-900 dark:hover:text-white"
                                >Kebijakan Privasi</a
                            >
                            <span>•</span>
                            <a
                                href="#"
                                class="hover:text-zinc-900 dark:hover:text-white"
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
                class="w-full max-w-md overflow-hidden rounded-[2rem] border border-zinc-200 bg-white text-zinc-900 shadow-2xl transition-all dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-950/80"
                >
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-xs font-bold text-[#FF5722] dark:bg-orange-950/60 dark:text-orange-400"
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
                            class="text-xs font-semibold text-[#FF5722]"
                        >
                            {{ selectedMember.alias }}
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
                        class="rounded-full bg-zinc-900 px-5 py-2 text-xs font-bold text-white transition hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100"
                        @click="closeMemberDetail"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
