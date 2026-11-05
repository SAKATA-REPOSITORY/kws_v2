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
            class="relative mx-auto w-full max-w-7xl px-3 pt-3 sm:px-6 sm:pt-4 lg:px-8 2xl:max-w-[1600px] 2xl:px-10 2xl:pt-4 3xl:max-w-[1920px] 3xl:px-12 3xl:pt-5 4xl:max-w-[2200px]"
        >
            <!-- ============================================================== -->
            <!-- HERO CONTAINER CARD (Fixed Video Background with Shadow Scrim) -->
            <!-- ============================================================== -->
            <div
                class="relative overflow-hidden rounded-[2rem] bg-zinc-950 text-white shadow-2xl transition-all sm:rounded-[2.5rem] 2xl:rounded-[3rem]"
            >
                <!-- Dedicated Hero Video Background Component (with poster, intersection observer & smooth fade-in) -->
                <HeroVideoBackground
                    ref="heroVideoBgRef"
                    v-model:is-playing="isVideoPlaying"
                />

                <!-- TOP EMBEDDED NAVIGATION BAR (Capsule Pill Style) -->
                <div
                    class="relative z-20 px-4 pt-3 sm:px-6 sm:pt-4 2xl:px-8 2xl:pt-5"
                >
                    <nav
                        class="mx-auto flex max-w-4xl items-center justify-between rounded-full border border-white/15 bg-zinc-950/80 px-4 py-1.5 text-white shadow-xl backdrop-blur-md sm:px-6 sm:py-2 2xl:max-w-5xl 2xl:px-7 2xl:py-2.5 3xl:max-w-6xl"
                    >
                        <!-- Brand Logo on the Far Left -->
                        <a
                            href="#"
                            class="flex items-center gap-2 pr-2 2xl:gap-2.5"
                        >
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FF5722] text-xs font-black text-white shadow-sm sm:h-7 sm:w-7 sm:text-sm 2xl:h-8 2xl:w-8 2xl:rounded-xl 2xl:text-base"
                            >
                                K
                            </span>
                            <span
                                class="text-sm font-extrabold tracking-tight text-white sm:text-base 2xl:text-xl"
                            >
                                KWS
                            </span>
                        </a>

                        <!-- Right Navigation Links & Controls -->
                        <div
                            class="flex items-center gap-2.5 text-xs font-medium sm:gap-4 sm:text-xs 2xl:gap-5 2xl:text-sm"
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

                            <!-- Theme Toggle (Light / Dark / Auto Device) -->
                            <ThemeToggle />

                            <Link
                                v-if="canLogin && $page.props.auth?.user"
                                :href="route('dashboard')"
                                class="hidden rounded-full bg-[#FF5722] px-3.5 py-1 text-xs font-bold text-white shadow-md transition hover:bg-[#EA580C] sm:inline-block sm:px-4 sm:py-1 sm:text-xs 2xl:px-5 2xl:py-1.5 2xl:text-sm"
                            >
                                Dashboard
                            </Link>
                            <Link
                                v-else-if="canLogin"
                                :href="route('login')"
                                class="hidden rounded-full border border-zinc-700 bg-zinc-800 px-3.5 py-1 text-xs font-bold text-white transition hover:bg-zinc-700 sm:inline-block sm:px-4 sm:py-1 sm:text-xs 2xl:px-5 2xl:py-1.5 2xl:text-sm"
                            >
                                Masuk
                            </Link>
                        </div>
                    </nav>
                </div>

                <!-- HERO MAIN CONTENT (2-Column Layout matching reference website) -->
                <div
                    class="relative z-10 px-5 pb-6 pt-4 sm:px-8 sm:pb-8 sm:pt-6 lg:px-12 lg:pb-10 2xl:px-16 2xl:pb-12 2xl:pt-8"
                >
                    <!-- 2-COLUMN GRID (Left Headline & Akses Cepat, Right Floating Frosted Card) -->
                    <div
                        class="grid items-center gap-8 lg:grid-cols-12 lg:gap-10 xl:gap-14"
                    >
                        <!-- LEFT COLUMN: Main Typography & Akses Cepat -->
                        <div class="text-left lg:col-span-7 xl:col-span-7">
                            <!-- Small Accent Badge -->
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-orange-500/30 bg-orange-500/15 px-3.5 py-1 text-xs font-bold text-orange-400 backdrop-blur-md"
                            >
                                <span
                                    class="h-2 w-2 animate-pulse rounded-full bg-[#FF5722]"
                                ></span>
                                <span>Dokumentasi Resmi Trah Sukopuro</span>
                            </div>

                            <!-- Main Headline -->
                            <h1
                                class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-white drop-shadow-md sm:text-3xl lg:text-4xl 2xl:text-5xl"
                            >
                                Membangun Generasi Unggul,<br />
                                <span class="text-[#FF5722]"
                                    >Merawat Akar Silsilah</span
                                >
                                Sukopuro
                            </h1>

                            <!-- Subtitle Description -->
                            <p
                                class="mt-3 max-w-xl text-xs font-normal leading-relaxed text-zinc-200 drop-shadow sm:text-sm 2xl:text-base"
                            >
                                Temukan catatan riwayat garis keturunan keluarga
                                besar Sukopuro, jelajahi hubungan antar
                                generasi, dan jaga kelestarian ikatan
                                silaturahmi trah dalam arsip digital terpadu.
                            </p>

                            <!-- Interactive Family Search Bar -->
                            <div class="relative mt-4 max-w-md">
                                <div class="relative">
                                    <Search
                                        class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                                    />
                                    <input
                                        v-model="searchQuery"
                                        type="text"
                                        placeholder="Cari nama keluarga..."
                                        class="w-full rounded-full border border-white/20 bg-zinc-900/80 py-2 pl-10 pr-9 text-xs text-white placeholder-zinc-400 shadow-md backdrop-blur-md transition focus:border-[#FF5722] focus:outline-none focus:ring-2 focus:ring-[#FF5722]/40 sm:text-sm"
                                        @focus="isSearchOpen = true"
                                    />
                                    <button
                                        v-if="searchQuery"
                                        type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-white"
                                        @click="searchQuery = ''"
                                    >
                                        <X class="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                <!-- Search Dropdown Results -->
                                <div
                                    v-if="isSearchOpen && searchQuery.trim()"
                                    class="absolute left-0 right-0 top-full z-30 mt-2 max-h-56 overflow-y-auto rounded-2xl border border-zinc-700 bg-zinc-900/95 p-2 text-left shadow-2xl backdrop-blur-xl 2xl:max-h-64 2xl:p-2.5"
                                >
                                    <div
                                        class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-zinc-400 2xl:text-xs"
                                    >
                                        Hasil Temuan
                                    </div>
                                    <div
                                        v-if="searchResults.length === 0"
                                        class="px-2.5 py-2 text-center text-xs text-zinc-400"
                                    >
                                        Nama "{{ searchQuery }}" tidak ditemukan
                                    </div>
                                    <ul v-else class="space-y-1">
                                        <li
                                            v-for="res in searchResults"
                                            :key="res.id"
                                            class="flex cursor-pointer items-center justify-between rounded-xl px-2.5 py-1.5 text-xs transition hover:bg-zinc-800 2xl:px-3 2xl:py-2 2xl:text-xs"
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
                                                    class="text-[10px] text-zinc-400 2xl:text-xs"
                                                >
                                                    {{ res.alias }}
                                                </div>
                                            </div>
                                            <span
                                                class="rounded-full bg-orange-500/20 px-2 py-0.5 text-[9px] font-bold text-orange-400"
                                            >
                                                Gen {{ res.generation }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Akses Cepat (Quick Access Buttons with ↗, matching reference) -->
                            <div class="mt-5">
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
                                        @click="isSearchOpen = true"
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

                        <!-- RIGHT COLUMN: Floating Frosted Glassmorphic Stats Card (exact replica of reference) -->
                        <div
                            class="flex justify-center lg:col-span-5 lg:justify-end xl:col-span-5"
                        >
                            <div
                                class="relative w-full max-w-sm overflow-hidden rounded-3xl border border-white/20 bg-zinc-950/70 p-5 shadow-2xl backdrop-blur-xl transition hover:border-[#FF5722]/50 sm:max-w-md sm:p-6 2xl:max-w-lg 2xl:p-7"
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
                                                class="text-sm font-extrabold text-white drop-shadow sm:text-base 2xl:text-lg"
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

                                <!-- 2x2 Stats Grid (Exact 4 stats from reference) -->
                                <div
                                    class="my-4 grid grid-cols-2 gap-3.5 border-y border-white/10 py-3.5 sm:gap-4 sm:py-4"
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
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl 2xl:text-3xl"
                                        >
                                            200+
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300 sm:text-[11px]"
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
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl 2xl:text-3xl"
                                        >
                                            4
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300 sm:text-[11px]"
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
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl 2xl:text-3xl"
                                        >
                                            98%
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300 sm:text-[11px]"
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
                                            class="text-xl font-black text-white drop-shadow sm:text-2xl 2xl:text-3xl"
                                        >
                                            50+
                                        </div>
                                        <div
                                            class="text-[10px] font-medium text-zinc-300 sm:text-[11px]"
                                        >
                                            Tahun Sejarah Trah
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer: Two Status Tags (Akreditasi & Kurikulum style) -->
                                <div
                                    class="flex items-center justify-between text-xs"
                                >
                                    <div class="flex flex-col">
                                        <span
                                            class="text-[9px] font-medium text-zinc-400 sm:text-[10px]"
                                            >Status Trah</span
                                        >
                                        <span
                                            class="text-xs font-bold text-white sm:text-sm"
                                            >A (Terverifikasi)</span
                                        >
                                    </div>
                                    <div class="flex flex-col text-right">
                                        <span
                                            class="text-[9px] font-medium text-zinc-400 sm:text-[10px]"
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

                    <!-- BOTTOM CENTER: SCROLL MOUSE INDICATOR (exact like reference) -->
                    <div
                        class="relative z-20 -mb-2 mt-6 flex flex-col items-center justify-center text-center sm:mt-8"
                    >
                        <a
                            href="#about-kws"
                            class="group inline-flex flex-col items-center gap-1 text-[10px] font-bold uppercase tracking-widest text-zinc-300 transition hover:text-white"
                        >
                            <span class="tracking-[0.25em]">SCROLL</span>
                            <div
                                class="flex h-5 w-3.5 items-start justify-center rounded-full border border-white/40 p-0.5"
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
                            class="text-3xl font-extrabold leading-tight tracking-tight text-zinc-900 dark:text-white sm:text-4xl lg:text-5xl 2xl:text-6xl 3xl:text-7xl 4xl:text-8xl"
                        >
                            Merawat Ikatan<br />
                            Menjadi <span class="text-[#FF5722]">Abadi!</span>
                        </h2>
                    </div>
                    <div class="lg:col-span-7">
                        <p
                            class="text-sm leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-base 2xl:text-xl 3xl:text-2xl 4xl:text-3xl"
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

                <!-- 3 Feature Highlight Cards (Dual Theme Responsive Cards) -->
                <div
                    class="mt-10 grid gap-6 sm:grid-cols-3 2xl:mt-16 2xl:gap-8 3xl:mt-20 3xl:gap-10"
                >
                    <div
                        class="group rounded-3xl border border-zinc-200/90 bg-white/90 p-6 shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 2xl:rounded-[2rem] 2xl:p-10 3xl:rounded-[2.5rem] 3xl:p-12 4xl:p-14"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FF5722]/10 text-[#FF5722] 2xl:h-16 2xl:w-16 2xl:rounded-2xl 3xl:h-20 3xl:w-20 3xl:rounded-3xl"
                        >
                            <TreeDeciduous
                                class="h-5 w-5 2xl:h-8 2xl:w-8 3xl:h-10 3xl:w-10"
                            />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-zinc-900 dark:text-white 2xl:mt-6 2xl:text-2xl 3xl:mt-8 3xl:text-3xl"
                        >
                            Struktur Trah Terorganisir
                        </h3>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 2xl:mt-3 2xl:text-base 3xl:mt-4 3xl:text-lg"
                        >
                            Navigasi vertikal memudahkan melihat jalur keturunan
                            dari kakek-nenek buyut hingga cicit.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-200/90 bg-white/90 p-6 shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 2xl:rounded-[2rem] 2xl:p-10 3xl:rounded-[2.5rem] 3xl:p-12 4xl:p-14"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/10 text-orange-400 2xl:h-16 2xl:w-16 2xl:rounded-2xl 3xl:h-20 3xl:w-20 3xl:rounded-3xl"
                        >
                            <BookOpen
                                class="h-5 w-5 2xl:h-8 2xl:w-8 3xl:h-10 3xl:w-10"
                            />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-zinc-900 dark:text-white 2xl:mt-6 2xl:text-2xl 3xl:mt-8 3xl:text-3xl"
                        >
                            Arsip Kisah & Riwayat
                        </h3>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 2xl:mt-3 2xl:text-base 3xl:mt-4 3xl:text-lg"
                        >
                            Simpan memori, tempat/tanggal lahir, serta catatan
                            perjuangan keluarga besar Sukopuro.
                        </p>
                    </div>

                    <div
                        class="group rounded-3xl border border-zinc-200/90 bg-white/90 p-6 shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#FF5722]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 2xl:rounded-[2rem] 2xl:p-10 3xl:rounded-[2.5rem] 3xl:p-12 4xl:p-14"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400 2xl:h-16 2xl:w-16 2xl:rounded-2xl 3xl:h-20 3xl:w-20 3xl:rounded-3xl"
                        >
                            <Users
                                class="h-5 w-5 2xl:h-8 2xl:w-8 3xl:h-10 3xl:w-10"
                            />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-zinc-900 dark:text-white 2xl:mt-6 2xl:text-2xl 3xl:mt-8 3xl:text-3xl"
                        >
                            Ruang Silaturahmi Digital
                        </h3>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 2xl:mt-3 2xl:text-base 3xl:mt-4 3xl:text-lg"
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
                <!-- Dual Theme Container Card -->
                <div
                    class="rounded-[2.5rem] border border-zinc-200 bg-white p-6 text-zinc-900 shadow-xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-950/95 dark:text-white dark:shadow-2xl sm:p-10 2xl:rounded-[3.5rem] 2xl:p-16 3xl:rounded-[4.5rem] 3xl:p-20 4xl:p-24"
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
                        class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-6 dark:border-zinc-800 sm:flex-row sm:items-end 2xl:pb-8 3xl:pb-10"
                    >
                        <div>
                            <span
                                class="text-xs font-bold uppercase tracking-wider text-[#FF5722] 2xl:text-sm 3xl:text-base"
                                >Diagram Silsilah</span
                            >
                            <h2
                                class="text-2xl font-extrabold tracking-tight text-zinc-900 dark:text-white sm:text-3xl 2xl:text-4xl 3xl:text-5xl 4xl:text-6xl"
                            >
                                Pohon Silsilah Keluarga
                            </h2>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm 2xl:mt-2 2xl:text-base 3xl:text-xl"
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
                                class="inline-flex rounded-full bg-zinc-100 p-1 dark:bg-zinc-900 2xl:p-1.5"
                            >
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition 2xl:px-5 2xl:py-2 2xl:text-sm 3xl:px-6 3xl:py-2.5 3xl:text-base"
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
                                    class="rounded-full px-3 py-1 text-xs font-bold transition 2xl:px-5 2xl:py-2 2xl:text-sm 3xl:px-6 3xl:py-2.5 3xl:text-base"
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
                                class="flex items-center gap-1.5 border-l border-zinc-200 pl-2 dark:border-zinc-800 2xl:pl-3"
                            >
                                <button
                                    type="button"
                                    title="Perkecil"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 2xl:p-2.5"
                                    @click="zoomOut"
                                >
                                    <ZoomOut
                                        class="h-4 w-4 2xl:h-5 2xl:w-5 3xl:h-6 3xl:w-6"
                                    />
                                </button>
                                <span
                                    class="px-1 text-xs font-bold text-zinc-600 dark:text-zinc-300 2xl:text-sm 3xl:text-base"
                                    >{{ Math.round(zoomLevel * 100) }}%</span
                                >
                                <button
                                    type="button"
                                    title="Perbesar"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 2xl:p-2.5"
                                    @click="zoomIn"
                                >
                                    <ZoomIn
                                        class="h-4 w-4 2xl:h-5 2xl:w-5 3xl:h-6 3xl:w-6"
                                    />
                                </button>
                                <button
                                    type="button"
                                    title="Reset Zoom"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 2xl:p-2.5"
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
                        class="mt-6 rounded-2xl border border-orange-200/80 bg-orange-50/80 p-4 dark:border-orange-950/50 dark:bg-orange-950/20 sm:p-5 2xl:mt-8 2xl:rounded-3xl 2xl:p-8 3xl:mt-10 3xl:p-10"
                    >
                        <div
                            class="flex items-center gap-2 text-xs font-bold text-zinc-900 dark:text-white 2xl:text-base 3xl:text-lg"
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
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >1. Arah Vertikal:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400 2xl:mt-1 2xl:text-sm"
                                >
                                    Generasi pendiri di paling atas, garis anak
                                    menurun ke bawah.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >2. Garis Cabang:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400 2xl:mt-1 2xl:text-sm"
                                >
                                    Menghubungkan orang tua dengan anak
                                    kandungnya.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >3. Tingkat Generasi:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400 2xl:mt-1 2xl:text-sm"
                                >
                                    Setiap baris mengelompokkan generasi
                                    keturunan yang setara.
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90 2xl:rounded-2xl 2xl:p-5 3xl:p-6"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >4. Klik Kartu:</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400 2xl:mt-1 2xl:text-sm"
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
                        class="relative my-8 overflow-x-auto rounded-3xl border border-zinc-200 bg-zinc-50/70 p-6 dark:border-zinc-800 dark:bg-zinc-900/40 sm:p-10 2xl:my-12 2xl:rounded-[2.5rem] 2xl:p-16 3xl:my-16 3xl:p-20 4xl:p-24"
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
                                    class="group w-60 cursor-pointer rounded-2xl border-2 border-[#FF5722] bg-white p-4 text-center shadow-lg transition hover:-translate-y-1 hover:shadow-xl dark:bg-zinc-900 2xl:w-80 2xl:rounded-3xl 2xl:p-6 3xl:w-96 3xl:p-8 4xl:w-[420px]"
                                    @click="openMemberDetail(demoTree)"
                                >
                                    <span
                                        class="inline-block rounded-full bg-[#FF5722] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white 2xl:px-4 2xl:py-1 2xl:text-xs 3xl:text-sm"
                                    >
                                        Generasi 1 • Akar
                                    </span>
                                    <div
                                        class="mt-2 text-base font-bold text-zinc-900 transition group-hover:text-[#FF5722] dark:text-white 2xl:text-2xl 3xl:text-3xl"
                                    >
                                        {{ demoTree.name }}
                                    </div>
                                    <div
                                        class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400 2xl:text-base 3xl:text-lg"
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
                                        class="3xl:w-76 4xl:w-84 group w-44 cursor-pointer rounded-2xl border border-zinc-200 bg-white p-3.5 text-center shadow-sm transition hover:-translate-y-1 hover:border-[#FF5722] hover:shadow-md dark:border-zinc-700/80 dark:bg-zinc-900 2xl:w-64 2xl:rounded-3xl 2xl:p-5 3xl:p-6"
                                        @click="openMemberDetail(child)"
                                    >
                                        <span
                                            class="rounded-full bg-zinc-100 px-2 py-0.5 text-[9px] font-bold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300 2xl:px-3 2xl:py-1 2xl:text-xs 3xl:text-sm"
                                        >
                                            Generasi 2
                                        </span>
                                        <div
                                            class="mt-1.5 text-xs font-bold text-zinc-900 transition group-hover:text-[#FF5722] dark:text-white 2xl:text-lg 3xl:text-xl"
                                        >
                                            {{ child.name }}
                                        </div>
                                        <div
                                            class="text-[10px] text-zinc-400 dark:text-zinc-400 2xl:text-xs 3xl:text-sm"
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
                                            class="h-6 w-0.5 bg-zinc-300 dark:bg-zinc-700 2xl:h-8 2xl:w-1 3xl:h-10"
                                        ></div>
                                        <div
                                            class="flex gap-2 2xl:gap-3 3xl:gap-4"
                                        >
                                            <div
                                                v-for="gc in child.children"
                                                :key="gc.id"
                                                class="shadow-xs group w-32 cursor-pointer rounded-xl border border-zinc-200 bg-white p-2.5 text-center transition hover:border-[#FF5722] dark:border-zinc-700/80 dark:bg-zinc-900 2xl:w-44 2xl:rounded-2xl 2xl:p-4 3xl:w-52 3xl:p-5 4xl:w-60"
                                                @click="openMemberDetail(gc)"
                                            >
                                                <span
                                                    class="rounded-full bg-orange-50 px-1.5 py-0.5 text-[8px] font-bold text-[#EA580C] dark:bg-orange-950/60 dark:text-orange-400 2xl:px-2.5 2xl:py-1 2xl:text-xs"
                                                >
                                                    Gen 3
                                                </span>
                                                <div
                                                    class="mt-1 truncate text-[11px] font-bold text-zinc-900 group-hover:text-[#FF5722] dark:text-white 2xl:text-sm 3xl:text-base"
                                                >
                                                    {{ gc.name }}
                                                </div>
                                                <div
                                                    class="text-[9px] text-zinc-400 dark:text-zinc-400 2xl:text-xs 3xl:text-sm"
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
                        class="my-8 flex min-h-[300px] flex-col items-center justify-center rounded-3xl border-2 border-dashed border-zinc-200 bg-zinc-50/50 p-8 text-center dark:border-zinc-800 dark:bg-zinc-900/30 2xl:my-12 2xl:min-h-[400px] 2xl:p-14"
                    >
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-zinc-100 text-zinc-400 dark:bg-zinc-800 dark:text-zinc-400 2xl:h-20 2xl:w-20"
                        >
                            <Users class="h-7 w-7 2xl:h-10 2xl:w-10" />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-zinc-800 dark:text-zinc-200 2xl:text-xl"
                        >
                            Belum ada data anggota keluarga yang aktif.
                        </h3>
                        <p
                            class="mt-1 text-xs text-zinc-500 dark:text-zinc-400 2xl:text-sm"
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
                            class="mt-1 text-3xl font-extrabold tracking-tight text-zinc-900 dark:text-white 2xl:text-4xl 3xl:text-5xl 4xl:text-6xl"
                        >
                            Pertanyaan yang Sering Diajukan
                        </h2>
                        <p
                            class="mt-2 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm 2xl:text-lg 3xl:text-xl"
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
                                class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm transition hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900/70 dark:hover:border-zinc-700 2xl:rounded-3xl"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-bold text-zinc-900 transition hover:bg-zinc-50 dark:text-white dark:hover:bg-zinc-800/50 2xl:px-8 2xl:py-6 3xl:px-10 3xl:py-7"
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
                                    class="border-t border-zinc-100 bg-zinc-50/80 px-5 py-3.5 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300 sm:text-sm 2xl:px-8 2xl:py-6 2xl:text-base 3xl:px-10 3xl:py-7 3xl:text-lg"
                                >
                                    {{ faq.a }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Call to Action Card (Reference Card: Bring Your Vision to Life!) -->
                    <div id="hubungi-kami" class="lg:col-span-5">
                        <div
                            class="relative overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-900/90 dark:shadow-2xl sm:p-8 2xl:rounded-[2.5rem] 2xl:p-12 3xl:rounded-[3rem] 3xl:p-16 4xl:p-20"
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
                                class="mt-3 text-2xl font-extrabold text-zinc-900 dark:text-white 2xl:text-3xl 3xl:text-4xl 4xl:text-5xl"
                            >
                                Tambahkan Anggota <br />Keluarga Anda!
                            </h3>
                            <p
                                class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm 2xl:text-base 3xl:text-xl"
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
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-zinc-200 bg-zinc-100 py-3 text-xs font-bold text-zinc-800 transition hover:bg-zinc-200 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm 2xl:gap-3 2xl:py-4 2xl:text-base 3xl:py-5 3xl:text-xl"
                                >
                                    <Mail
                                        class="h-4 w-4 text-[#FF5722] 2xl:h-6 2xl:w-6 3xl:h-7 3xl:w-7"
                                    />
                                    <span>Kirim Arsip via Email</span>
                                </a>
                            </div>

                            <div
                                class="mt-6 flex items-center gap-2 text-[11px] text-zinc-500 dark:text-zinc-400 2xl:mt-8 2xl:text-xs 3xl:mt-10 3xl:text-sm"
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
                class="mt-8 overflow-hidden rounded-t-[2.5rem] border-t border-zinc-200 bg-white text-zinc-800 shadow-2xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-300 2xl:mt-14 2xl:rounded-t-[3.5rem] 3xl:mt-20 3xl:rounded-t-[4rem]"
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
                                    class="text-xl font-extrabold tracking-tight text-zinc-900 dark:text-white 2xl:text-3xl 3xl:text-4xl 4xl:text-5xl"
                                >
                                    KWS
                                </span>
                            </div>
                            <p
                                class="mt-3 max-w-sm text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm 2xl:max-w-lg 2xl:text-base 3xl:max-w-xl 3xl:text-xl"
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
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-white 2xl:text-base 3xl:text-lg"
                            >
                                Navigasi Cepat
                            </div>
                            <ul
                                class="mt-4 space-y-2 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm 2xl:mt-6 2xl:space-y-3 2xl:text-base 3xl:text-lg"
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
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-white 2xl:text-base 3xl:text-lg"
                            >
                                Hubungi Kami
                            </div>
                            <ul
                                class="mt-4 space-y-2.5 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm 2xl:mt-6 2xl:space-y-3.5 2xl:text-base 3xl:text-lg"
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
                        class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-200 pt-6 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-500 sm:flex-row 2xl:mt-14 2xl:pt-8 2xl:text-sm 3xl:mt-16 3xl:text-base"
                    >
                        <p>
                            © 2025 Kumpulan Warga Sukopuro (KWS). Seluruh hak
                            cipta dilindungi.
                        </p>
                        <div class="flex items-center gap-4 2xl:gap-6">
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
                class="w-full max-w-md overflow-hidden rounded-[2rem] border border-zinc-200 bg-white text-zinc-900 shadow-2xl transition-all dark:border-zinc-700 dark:bg-zinc-900 dark:text-white 2xl:max-w-xl 2xl:rounded-[2.5rem] 3xl:max-w-2xl"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-950/80 2xl:px-8 2xl:py-5"
                >
                    <div class="flex items-center gap-2.5 2xl:gap-3">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-xs font-bold text-[#FF5722] dark:bg-orange-950/60 dark:text-orange-400 2xl:h-12 2xl:w-12 2xl:text-base"
                        >
                            G{{ selectedMember.generation }}
                        </div>
                        <div>
                            <h3
                                class="text-sm font-bold text-zinc-900 dark:text-white 2xl:text-lg"
                            >
                                Biodata Anggota Keluarga
                            </h3>
                            <span
                                class="text-[10px] text-zinc-500 dark:text-zinc-400 2xl:text-xs"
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
                            class="text-lg font-extrabold text-zinc-900 dark:text-white 2xl:text-2xl"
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
                        class="grid grid-cols-2 gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800/80 dark:bg-zinc-950/60 2xl:gap-4 2xl:p-6"
                    >
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400 2xl:text-xs"
                            >
                                Tahun Lahir
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200 2xl:text-base"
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
                                class="font-semibold text-zinc-800 dark:text-zinc-200 2xl:text-base"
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
                                class="font-semibold text-zinc-800 dark:text-zinc-200 2xl:text-base"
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
                                class="font-semibold text-zinc-800 dark:text-zinc-200 2xl:text-base"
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
                            class="mt-1 leading-relaxed text-zinc-600 dark:text-zinc-300 2xl:text-base"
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
                    class="border-t border-zinc-100 bg-zinc-50 px-6 py-3 text-right dark:border-zinc-800 dark:bg-zinc-950/80 2xl:px-8 2xl:py-4"
                >
                    <button
                        type="button"
                        class="rounded-full bg-zinc-900 px-5 py-2 text-xs font-bold text-white transition hover:bg-zinc-800 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-100 2xl:px-7 2xl:py-3 2xl:text-sm"
                        @click="closeMemberDetail"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
