<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowDown,
    BookOpen,
    CheckCircle2,
    ChevronDown,
    ExternalLink,
    Heart,
    Info,
    Mail,
    MapPin,
    MessageCircle,
    Network,
    Phone,
    RotateCcw,
    Search,
    User,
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

// State
const searchQuery = ref('');
const isSearchOpen = ref(false);
const activeTab = ref<'empty' | 'preview'>('empty');
const openFaqIndex = ref<number | null>(null);
const selectedMember = ref<FamilyMember | null>(null);
const zoomLevel = ref(1);

// Demo data for preview mode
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
    notes: 'Leluhur perintis keluarga besar Sukopuro.',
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
            notes: 'Tokoh masyarakat dan pembina yayasan keluarga.',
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
                    notes: 'Generasi penerus yang aktif mengelola data silsilah digital.',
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
                    notes: 'Alumni Universitas Brawijaya.',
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
            notes: 'Pendidik dan pemerhati arsip sejarah keluarga.',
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
                    notes: 'Praktisi teknologi informasi.',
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
            notes: 'Wiraswasta di bidang kerajinan lokal.',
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
                    notes: 'Sedang menempuh pendidikan perguruan tinggi.',
                },
            ],
        },
    ],
};

// Flatten demo tree for search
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

// FAQ Items exactly from screenshot
const faqs = [
    {
        q: 'Apa itu Silsilah Keluarga KWS?',
        a: 'Silsilah Keluarga KWS (Kumpulan Warga Sukopuro) adalah platform digital yang mendokumentasikan garis keturunan, hubungan kekerabatan, dan riwayat sejarah keluarga besar Sukopuro dari generasi ke generasi.',
    },
    {
        q: 'Mengapa website ini dibuat?',
        a: 'Website ini dibuat untuk menjaga kelestarian sejarah keluarga, mempererat tali silaturahmi antar generasi, serta memudahkan anggota keluarga baru untuk mengenal para leluhur dan kerabat besarnya.',
    },
    {
        q: 'Bagaimana cara membaca pohon keluarga?',
        a: 'Pohon keluarga dibaca secara vertikal dari atas ke bawah. Generasi tertua (leluhur/akar) berada di posisi paling atas, dihubungkan dengan garis keturunan ke generasi anak, cucu, cicit, dan seterusnya.',
    },
    {
        q: 'Bagaimana cara mencari anggota keluarga?',
        a: 'Anda dapat menggunakan kolom pencarian di bagian navigasi atas. Masukkan nama lengkap atau nama panggilan untuk melihat detail hubungan keluarga dan posisinya dalam diagram.',
    },
    {
        q: 'Bagaimana jika nama saya belum ada di pohon keluarga?',
        a: 'Silakan gunakan tombol "Chat Admin" di bagian bawah FAQ untuk melaporkan data diri atau anggota keluarga Anda yang belum tercatat kepada pengurus silsilah keluarga.',
    },
    {
        q: 'Apakah data pribadi saya aman?',
        a: 'Ya, data disimpan secara aman dan website ini dirancang untuk kepentingan dokumentasi internal keluarga besar KWS tanpa menyebarkan informasi sensitif ke pihak luar.',
    },
    {
        q: 'Bagaimana cara menambahkan foto keluarga?',
        a: 'Hubungi pengurus/admin melalui WhatsApp dengan menyertakan foto berkualitas baik, nama lengkap anggota keluarga, dan nomor generasi untuk diperbarui di sistem.',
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

function openMemberDetail(member: FamilyMember) {
    selectedMember.value = member;
}

function closeMemberDetail() {
    selectedMember.value = null;
}

function zoomIn() {
    if (zoomLevel.value < 1.5) {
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
    <Head title="Silsilah Keluarga KWS - Jelajahi Silsilah, Kenali Akar" />

    <div
        class="min-h-screen bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white"
    >
        <!-- Floating Navigation Bar -->
        <header class="sticky top-0 z-40 w-full px-4 pt-3 sm:px-6 lg:px-8">
            <nav
                class="mx-auto flex max-w-6xl items-center justify-between gap-4 rounded-full border border-slate-200/80 bg-white/95 px-5 py-2.5 shadow-md shadow-slate-200/50 backdrop-blur-md transition-all sm:px-6"
            >
                <!-- Brand Logo -->
                <a href="#" class="flex items-center gap-2.5">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-700 to-blue-500 text-white shadow-sm shadow-blue-500/30"
                    >
                        <Network class="h-5 w-5" />
                    </div>
                    <div class="flex flex-col">
                        <span
                            class="text-base font-bold leading-tight tracking-tight text-blue-900"
                            >KWS</span
                        >
                        <span
                            class="hidden text-[10px] font-medium leading-none text-slate-500 sm:inline"
                        >
                            Silsilah Keluarga
                        </span>
                    </div>
                </a>

                <!-- Search Input with Dropdown -->
                <div class="relative max-w-xs flex-1 sm:max-w-md">
                    <div class="relative">
                        <Search
                            class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari anggota keluarga..."
                            class="w-full rounded-full border border-slate-200 bg-slate-100/80 py-1.5 pl-10 pr-4 text-xs text-slate-800 placeholder-slate-400 transition focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 sm:text-sm"
                            @focus="isSearchOpen = true"
                        />
                        <button
                            v-if="searchQuery"
                            type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            @click="searchQuery = ''"
                        >
                            <X class="h-3.5 w-3.5" />
                        </button>
                    </div>

                    <!-- Search Result Popover -->
                    <div
                        v-if="isSearchOpen && searchQuery.trim()"
                        class="absolute left-0 right-0 top-full mt-2 max-h-72 overflow-y-auto rounded-2xl border border-slate-200 bg-white p-2 shadow-xl"
                    >
                        <div
                            class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400"
                        >
                            Hasil Pencarian
                        </div>
                        <div
                            v-if="searchResults.length === 0"
                            class="px-3 py-4 text-center text-xs text-slate-500"
                        >
                            Tidak ditemukan anggota dengan kata kunci "{{
                                searchQuery
                            }}"
                        </div>
                        <ul v-else class="space-y-1">
                            <li
                                v-for="res in searchResults"
                                :key="res.id"
                                class="flex cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-xs transition hover:bg-blue-50"
                                @click="
                                    openMemberDetail(res);
                                    isSearchOpen = false;
                                "
                            >
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="flex h-7 w-7 items-center justify-center rounded-lg"
                                        :class="
                                            res.gender === 'male'
                                                ? 'bg-blue-100 text-blue-700'
                                                : 'bg-pink-100 text-pink-700'
                                        "
                                    >
                                        <User class="h-3.5 w-3.5" />
                                    </div>
                                    <div>
                                        <div
                                            class="font-semibold text-slate-800"
                                        >
                                            {{ res.name }}
                                        </div>
                                        <div class="text-[10px] text-slate-500">
                                            {{
                                                res.alias || 'Anggota Keluarga'
                                            }}
                                        </div>
                                    </div>
                                </div>
                                <span
                                    class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-600"
                                >
                                    Gen {{ res.generation }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="flex items-center gap-1 sm:gap-2">
                    <a
                        href="#"
                        class="hidden rounded-full px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:text-blue-600 sm:text-sm md:inline-block"
                    >
                        Beranda
                    </a>
                    <button
                        type="button"
                        class="rounded-full px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:text-blue-600 sm:text-sm"
                        @click="scrollToTree"
                    >
                        Pohon
                    </button>
                    <a
                        href="#faq"
                        class="hidden rounded-full px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:text-blue-600 sm:inline-block sm:text-sm"
                    >
                        Tentang
                    </a>
                    <a
                        href="#footer"
                        class="hidden rounded-full px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:text-blue-600 sm:text-sm lg:inline-block"
                    >
                        Galeri
                    </a>

                    <Link
                        v-if="canLogin && $page.props.auth?.user"
                        :href="route('dashboard')"
                        class="ml-1 rounded-full bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700"
                    >
                        Dashboard
                    </Link>
                    <Link
                        v-else-if="canLogin"
                        :href="route('login')"
                        class="ml-1 rounded-full border border-blue-600 px-3.5 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-50"
                    >
                        Masuk
                    </Link>
                </div>
            </nav>
        </header>

        <!-- HERO SECTION -->
        <section
            class="relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-800 pb-20 pt-12 text-white sm:pt-16 lg:pb-28"
        >
            <!-- Decorative Vector Background SVGs (No emojis!) -->
            <div
                class="pointer-events-none absolute -left-12 top-10 opacity-10"
            >
                <Users class="h-64 w-64 text-white" />
            </div>
            <div
                class="pointer-events-none absolute -right-12 top-6 opacity-10"
            >
                <Heart class="h-72 w-72 text-white" />
            </div>

            <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-8">
                    <!-- Left Hero Content -->
                    <div class="lg:col-span-7">
                        <h1
                            class="text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-5xl"
                        >
                            Jelajahi Silsilah,<br />
                            <span class="text-blue-200">Kenali Akar</span>
                        </h1>
                        <p
                            class="mt-4 max-w-xl text-sm leading-relaxed text-blue-100/90 sm:text-base"
                        >
                            Selamat datang di Silsilah Keluarga KWS. Temukan
                            sejarah, warisan, dan ikatan keluarga yang
                            menghubungkan generasi. Setiap cabang menceritakan
                            kisah, setiap anggota memiliki tempat dalam pohon
                            keluarga kita.
                        </p>

                        <!-- CTA Button -->
                        <div class="mt-7 flex flex-wrap items-center gap-4">
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-slate-900 shadow-lg shadow-amber-500/20 transition hover:bg-amber-300 hover:shadow-amber-500/30 active:scale-95"
                                @click="scrollToTree"
                            >
                                <ArrowDown class="h-4 w-4" />
                                <span>Lihat Pohon Keluarga</span>
                            </button>
                        </div>

                        <!-- Status Indicators -->
                        <div
                            class="mt-6 flex flex-wrap items-center gap-4 text-xs font-medium text-blue-100"
                        >
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-2 w-2">
                                    <span
                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"
                                    ></span>
                                    <span
                                        class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"
                                    ></span>
                                </span>
                                <span>0+ Anggota Keluarga</span>
                            </div>
                            <span class="text-blue-300/40">•</span>
                            <div class="flex items-center gap-2">
                                <span
                                    class="h-2 w-2 rounded-full bg-emerald-400"
                                ></span>
                                <span>Diperbarui Berkala</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Hero Graphic / Tree Icon Card -->
                    <div
                        class="flex justify-center lg:col-span-5 lg:justify-end"
                    >
                        <div
                            class="relative flex h-60 w-60 items-center justify-center rounded-3xl border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur-md sm:h-72 sm:w-72"
                        >
                            <div
                                class="absolute inset-0 rounded-3xl bg-gradient-to-tr from-white/5 to-transparent"
                            ></div>
                            <!-- Hierarchy Vector Icon Illustration -->
                            <div class="flex flex-col items-center">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 shadow-inner"
                                >
                                    <Network class="h-7 w-7 text-white" />
                                </div>
                                <div class="h-6 w-0.5 bg-white/40"></div>
                                <div class="h-0.5 w-28 bg-white/40"></div>
                                <div class="flex w-28 justify-between">
                                    <div class="h-4 w-0.5 bg-white/40"></div>
                                    <div class="h-4 w-0.5 bg-white/40"></div>
                                    <div class="h-4 w-0.5 bg-white/40"></div>
                                </div>
                                <div class="flex w-36 justify-between pt-1">
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/20"
                                    >
                                        <User class="h-4 w-4 text-white" />
                                    </div>
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/20"
                                    >
                                        <User class="h-4 w-4 text-white" />
                                    </div>
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/20"
                                    >
                                        <User class="h-4 w-4 text-white" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4 Stats Metric Cards -->
                <div
                    class="mt-12 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4"
                >
                    <div
                        class="rounded-2xl border border-white/15 bg-white/10 p-4 text-left backdrop-blur-md transition hover:bg-white/15 sm:p-5"
                    >
                        <div
                            class="text-2xl font-extrabold text-white sm:text-3xl"
                        >
                            0+
                        </div>
                        <div
                            class="mt-1 text-xs font-medium text-blue-100/90 sm:text-sm"
                        >
                            Anggota Keluarga
                        </div>
                    </div>
                    <div
                        class="rounded-2xl border border-white/15 bg-white/10 p-4 text-left backdrop-blur-md transition hover:bg-white/15 sm:p-5"
                    >
                        <div
                            class="text-2xl font-extrabold text-white sm:text-3xl"
                        >
                            0+
                        </div>
                        <div
                            class="mt-1 text-xs font-medium text-blue-100/90 sm:text-sm"
                        >
                            Generasi
                        </div>
                    </div>
                    <div
                        class="rounded-2xl border border-white/15 bg-white/10 p-4 text-left backdrop-blur-md transition hover:bg-white/15 sm:p-5"
                    >
                        <div
                            class="text-2xl font-extrabold text-white sm:text-3xl"
                        >
                            0+
                        </div>
                        <div
                            class="mt-1 text-xs font-medium text-blue-100/90 sm:text-sm"
                        >
                            Pasangan Menikah
                        </div>
                    </div>
                    <div
                        class="rounded-2xl border border-white/15 bg-white/10 p-4 text-left backdrop-blur-md transition hover:bg-white/15 sm:p-5"
                    >
                        <div
                            class="text-2xl font-extrabold text-white sm:text-3xl"
                        >
                            0+
                        </div>
                        <div
                            class="mt-1 text-xs font-medium text-blue-100/90 sm:text-sm"
                        >
                            Tahun Sejarah
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- POHON SILSILAH KELUARGA SECTION -->
        <section
            id="pohon-keluarga"
            class="relative mx-auto -mt-6 max-w-6xl px-4 sm:-mt-10 sm:px-6 lg:px-8"
        >
            <div
                class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl sm:p-8 md:p-10"
            >
                <!-- Section Header -->
                <div class="text-center">
                    <h2
                        class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"
                    >
                        Pohon Silsilah Keluarga
                    </h2>
                    <p class="mt-2 text-xs text-slate-500 sm:text-sm">
                        Klik pada anggota keluarga untuk melihat detail lengkap
                    </p>
                </div>

                <!-- Cara Membaca Pohon Keluarga Guide Box -->
                <div
                    class="mt-8 rounded-2xl border border-blue-100 bg-blue-50/70 p-5 sm:p-6"
                >
                    <div
                        class="flex items-center gap-2 text-xs font-bold text-blue-900 sm:text-sm"
                    >
                        <Info class="h-4 w-4 text-blue-600" />
                        <span>Cara Membaca Pohon Keluarga</span>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-xl bg-white/80 p-3.5 shadow-sm">
                            <div class="text-xs font-bold text-slate-800">
                                Arah Baca
                            </div>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-slate-600"
                            >
                                Baca dari atas ke bawah. Generasi tertua di
                                atas, generasi muda di bawah.
                            </p>
                        </div>
                        <div class="rounded-xl bg-white/80 p-3.5 shadow-sm">
                            <div class="text-xs font-bold text-slate-800">
                                Garis Penghubung
                            </div>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-slate-600"
                            >
                                Garis menghubungkan orang tua dengan
                                anak-anaknya.
                            </p>
                        </div>
                        <div class="rounded-xl bg-white/80 p-3.5 shadow-sm">
                            <div class="text-xs font-bold text-slate-800">
                                Generasi
                            </div>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-slate-600"
                            >
                                Angka generasi menunjukkan tingkat keturunan
                                dari pendiri keluarga.
                            </p>
                        </div>
                        <div class="rounded-xl bg-white/80 p-3.5 shadow-sm">
                            <div class="text-xs font-bold text-slate-800">
                                Detail Anggota
                            </div>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-slate-600"
                            >
                                Klik pada kotak nama untuk melihat informasi
                                lengkap anggota keluarga.
                            </p>
                        </div>
                    </div>

                    <div
                        class="mt-4 border-t border-blue-100/80 pt-3 text-[11px] text-slate-600"
                    >
                        <span class="font-semibold text-blue-900">Tips:</span>
                        Klik pada kartu nama anggota untuk melihat informasi
                        lengkap seperti tempat/tgl lahir, kontak, dan riwayat
                        hidup. Gunakan scroll horizontal jika pohon keluarga
                        sangat lebar.
                    </div>
                </div>

                <!-- View Mode Controls (Allows toggling between Empty State and Demo Tree Preview) -->
                <div
                    class="mt-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4"
                >
                    <div class="inline-flex rounded-xl bg-slate-100 p-1">
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="
                                activeTab === 'empty'
                                    ? 'bg-white text-blue-700 shadow-sm'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            @click="activeTab = 'empty'"
                        >
                            Tampilan Asli (Kosong)
                        </button>
                        <button
                            type="button"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="
                                activeTab === 'preview'
                                    ? 'bg-white text-blue-700 shadow-sm'
                                    : 'text-slate-600 hover:text-slate-900'
                            "
                            @click="activeTab = 'preview'"
                        >
                            Pratinjau Pohon Interaktif
                        </button>
                    </div>

                    <!-- Zoom Controls (for tree) -->
                    <div
                        v-if="activeTab === 'preview'"
                        class="flex items-center gap-1 text-slate-600"
                    >
                        <button
                            type="button"
                            title="Perkecil"
                            class="rounded-lg border border-slate-200 bg-white p-1.5 transition hover:bg-slate-50"
                            @click="zoomOut"
                        >
                            <ZoomOut class="h-4 w-4" />
                        </button>
                        <span class="px-2 text-xs font-medium text-slate-500"
                            >{{ Math.round(zoomLevel * 100) }}%</span
                        >
                        <button
                            type="button"
                            title="Perbesar"
                            class="rounded-lg border border-slate-200 bg-white p-1.5 transition hover:bg-slate-50"
                            @click="zoomIn"
                        >
                            <ZoomIn class="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            title="Reset Zoom"
                            class="rounded-lg border border-slate-200 bg-white p-1.5 transition hover:bg-slate-50"
                            @click="resetZoom"
                        >
                            <RotateCcw class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <!-- TREE CANVAS AREA -->
                <!-- 1. EMPTY STATE (Exact match to uploaded design) -->
                <div
                    v-if="activeTab === 'empty'"
                    class="my-10 flex min-h-[300px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 p-8 text-center"
                >
                    <div
                        class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400"
                    >
                        <Users class="h-8 w-8" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-800">
                        Belum ada data anggota keluarga yang tersedia.
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Silakan hubungi admin untuk menambahkan anggota
                        keluarga.
                    </p>
                    <button
                        type="button"
                        class="mt-5 inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                        @click="activeTab = 'preview'"
                    >
                        <span>Coba Pratinjau Pohon Interaktif</span>
                        <ExternalLink class="h-3.5 w-3.5" />
                    </button>
                </div>

                <!-- 2. INTERACTIVE DEMO TREE VISUALIZER -->
                <div
                    v-else
                    class="relative my-8 overflow-x-auto rounded-2xl border border-slate-100 bg-slate-50/50 p-6"
                >
                    <div
                        class="flex min-w-[700px] flex-col items-center transition-transform duration-200"
                        :style="{
                            transform: `scale(${zoomLevel})`,
                            transformOrigin: 'top center',
                        }"
                    >
                        <!-- Gen 1 Root Node -->
                        <div class="flex flex-col items-center">
                            <div
                                class="group w-56 cursor-pointer rounded-2xl border border-blue-200 bg-white p-4 text-center shadow-md transition hover:-translate-y-1 hover:border-blue-400 hover:shadow-lg"
                                @click="openMemberDetail(demoTree)"
                            >
                                <span
                                    class="rounded-full bg-blue-100 px-2.5 py-0.5 text-[10px] font-bold uppercase text-blue-700"
                                >
                                    Generasi 1 (Akar)
                                </span>
                                <div class="mt-2 font-bold text-slate-800">
                                    {{ demoTree.name }}
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    {{ demoTree.spouse }}
                                </div>
                            </div>
                            <!-- Connector Line -->
                            <div class="h-8 w-0.5 bg-blue-300"></div>
                            <!-- Crossbar for children -->
                            <div class="h-0.5 w-[500px] bg-blue-300"></div>
                        </div>

                        <!-- Gen 2 Children Nodes -->
                        <div class="mt-0 flex w-[600px] justify-between">
                            <div
                                v-for="child in demoTree.children"
                                :key="child.id"
                                class="flex flex-col items-center"
                            >
                                <div class="h-6 w-0.5 bg-blue-300"></div>
                                <div
                                    class="group w-44 cursor-pointer rounded-2xl border border-slate-200 bg-white p-3.5 text-center shadow-sm transition hover:-translate-y-1 hover:border-blue-400 hover:shadow-md"
                                    @click="openMemberDetail(child)"
                                >
                                    <span
                                        class="rounded-full bg-slate-100 px-2 py-0.5 text-[9px] font-semibold text-slate-600"
                                    >
                                        Generasi 2
                                    </span>
                                    <div
                                        class="mt-1 text-xs font-bold text-slate-800"
                                    >
                                        {{ child.name }}
                                    </div>
                                    <div class="text-[10px] text-slate-400">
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
                                    <div class="h-6 w-0.5 bg-slate-300"></div>
                                    <div class="flex gap-2">
                                        <div
                                            v-for="gc in child.children"
                                            :key="gc.id"
                                            class="w-32 cursor-pointer rounded-xl border border-slate-200 bg-white p-2.5 text-center shadow-sm transition hover:border-blue-400"
                                            @click="openMemberDetail(gc)"
                                        >
                                            <span
                                                class="rounded-full bg-emerald-50 px-1.5 py-0.5 text-[8px] font-semibold text-emerald-700"
                                            >
                                                Gen 3
                                            </span>
                                            <div
                                                class="mt-1 truncate text-[11px] font-bold text-slate-800"
                                            >
                                                {{ gc.name }}
                                            </div>
                                            <div
                                                class="text-[9px] text-slate-400"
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
            </div>
        </section>

        <!-- FAQ SECTION -->
        <section id="faq" class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2
                    class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl"
                >
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="mt-2 text-xs text-slate-500 sm:text-sm">
                    Temukan jawaban untuk pertanyaan umum tentang Silsilah
                    Keluarga KWS
                </p>
            </div>

            <!-- Accordion List -->
            <div class="mt-10 space-y-3">
                <div
                    v-for="(faq, index) in faqs"
                    :key="index"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300"
                >
                    <button
                        type="button"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-semibold text-slate-800 transition hover:bg-slate-50"
                        @click="toggleFaq(index)"
                    >
                        <span class="text-xs sm:text-sm">{{ faq.q }}</span>
                        <ChevronDown
                            class="h-4 w-4 flex-shrink-0 text-slate-400 transition-transform duration-200"
                            :class="{
                                'rotate-180 text-blue-600':
                                    openFaqIndex === index,
                            }"
                        />
                    </button>
                    <div
                        v-if="openFaqIndex === index"
                        class="border-t border-slate-100 bg-slate-50/60 px-5 py-3.5 text-xs leading-relaxed text-slate-600 sm:text-sm"
                    >
                        {{ faq.a }}
                    </div>
                </div>
            </div>

            <!-- Masih Ada Pertanyaan CTA Banner -->
            <div
                class="mt-12 rounded-3xl bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 p-8 text-center text-white shadow-xl"
            >
                <h3 class="text-xl font-bold sm:text-2xl">
                    Masih Ada Pertanyaan?
                </h3>
                <p
                    class="mx-auto mt-2 max-w-lg text-xs text-blue-100 sm:text-sm"
                >
                    Tim kami siap membantu Anda. Jangan ragu untuk menghubungi
                    admin utama kami.
                </p>
                <div
                    class="mt-6 flex flex-wrap items-center justify-center gap-3"
                >
                    <a
                        href="https://wa.me/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5 text-xs font-bold text-blue-700 shadow-md transition hover:bg-blue-50 active:scale-95 sm:text-sm"
                    >
                        <MessageCircle class="h-4 w-4" />
                        <span>Chat Admin</span>
                    </a>
                    <a
                        href="#footer"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-2.5 text-xs font-bold text-white backdrop-blur transition hover:bg-white/20 active:scale-95 sm:text-sm"
                    >
                        <BookOpen class="h-4 w-4" />
                        <span>Pelajari Lebih Lanjut</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- FOOTER SECTION -->
        <footer
            id="footer"
            class="border-t border-slate-800 bg-[#0A1128] text-slate-400"
        >
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
                <div
                    class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8"
                >
                    <!-- Brand Column -->
                    <div class="lg:col-span-6">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white shadow-md"
                            >
                                <Network class="h-5 w-5" />
                            </div>
                            <div>
                                <span
                                    class="text-lg font-bold tracking-tight text-white"
                                    >KWS</span
                                >
                                <div
                                    class="text-[11px] font-medium text-slate-400"
                                >
                                    Kumpulan Warga Sukopuro
                                </div>
                            </div>
                        </div>
                        <p
                            class="mt-4 max-w-md text-xs leading-relaxed text-slate-400 sm:text-sm"
                        >
                            Dokumentasi lengkap silsilah keluarga untuk generasi
                            sekarang dan yang akan datang. Menjaga warisan
                            keluarga tetap hidup dengan teknologi modern.
                        </p>

                        <!-- Social Media Vector Icons (No Windows emojis!) -->
                        <div class="mt-6 flex items-center gap-2.5">
                            <a
                                href="#"
                                title="Facebook"
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800/80 text-slate-300 transition hover:bg-blue-600 hover:text-white"
                            >
                                <svg
                                    class="h-4 w-4 fill-current"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"
                                    />
                                </svg>
                            </a>
                            <a
                                href="#"
                                title="Instagram"
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800/80 text-slate-300 transition hover:bg-pink-600 hover:text-white"
                            >
                                <svg
                                    class="h-4 w-4 fill-current"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"
                                    />
                                </svg>
                            </a>
                            <a
                                href="#"
                                title="Twitter / X"
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800/80 text-slate-300 transition hover:bg-slate-700 hover:text-white"
                            >
                                <svg
                                    class="h-3.5 w-3.5 fill-current"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"
                                    />
                                </svg>
                            </a>
                            <a
                                href="#"
                                title="YouTube"
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-800/80 text-slate-300 transition hover:bg-red-600 hover:text-white"
                            >
                                <svg
                                    class="h-4 w-4 fill-current"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"
                                    />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Menu Cepat Column -->
                    <div class="lg:col-span-3">
                        <div
                            class="text-xs font-bold uppercase tracking-wider text-white"
                        >
                            Menu Cepat
                        </div>
                        <ul class="mt-4 space-y-2 text-xs sm:text-sm">
                            <li>
                                <a href="#" class="transition hover:text-white"
                                    >Beranda</a
                                >
                            </li>
                            <li>
                                <button
                                    type="button"
                                    class="transition hover:text-white"
                                    @click="scrollToTree"
                                >
                                    Pohon Keluarga
                                </button>
                            </li>
                            <li>
                                <a
                                    href="#faq"
                                    class="transition hover:text-white"
                                    >Tentang Kami</a
                                >
                            </li>
                            <li>
                                <a
                                    href="#footer"
                                    class="transition hover:text-white"
                                    >Galeri Foto</a
                                >
                            </li>
                        </ul>
                    </div>

                    <!-- Hubungi Kami Column -->
                    <div class="lg:col-span-3">
                        <div
                            class="text-xs font-bold uppercase tracking-wider text-white"
                        >
                            Hubungi Kami
                        </div>
                        <ul class="mt-4 space-y-3 text-xs sm:text-sm">
                            <li class="flex items-start gap-2.5">
                                <Mail
                                    class="mt-0.5 h-4 w-4 flex-shrink-0 text-blue-400"
                                />
                                <span>info@kwsilsilah.com</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <Phone
                                    class="mt-0.5 h-4 w-4 flex-shrink-0 text-blue-400"
                                />
                                <span>+62 xxx-xxxx-xxxx</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <MapPin
                                    class="mt-0.5 h-4 w-4 flex-shrink-0 text-blue-400"
                                />
                                <span>Sukopuro, Indonesia</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Copyright Bar -->
                <div
                    class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-800/80 pt-6 text-xs sm:flex-row"
                >
                    <p>
                        © 2025 Kumpulan Warga Sukopuro (KWS). Hak Cipta
                        Dilindungi.
                    </p>
                    <a href="#" class="transition hover:text-white"
                        >Kebijakan Privasi</a
                    >
                </div>
            </div>
        </footer>

        <!-- MEMBER DETAIL MODAL -->
        <div
            v-if="selectedMember"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
            @click.self="closeMemberDetail"
        >
            <div
                class="w-full max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl transition-all"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-6 py-4"
                >
                    <div class="flex items-center gap-2">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-xl"
                            :class="
                                selectedMember.gender === 'male'
                                    ? 'bg-blue-100 text-blue-700'
                                    : 'bg-pink-100 text-pink-700'
                            "
                        >
                            <User class="h-4 w-4" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">
                                Detail Anggota Keluarga
                            </h3>
                            <span class="text-[10px] text-slate-500"
                                >Tingkat Generasi ke-{{
                                    selectedMember.generation
                                }}</span
                            >
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-full p-1 text-slate-400 hover:bg-slate-200/60 hover:text-slate-600"
                        @click="closeMemberDetail"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="space-y-4 p-6 text-xs sm:text-sm">
                    <div>
                        <div
                            class="text-[11px] font-semibold uppercase text-slate-400"
                        >
                            Nama Lengkap
                        </div>
                        <div class="text-base font-bold text-slate-900">
                            {{ selectedMember.name }}
                        </div>
                        <div
                            v-if="selectedMember.alias"
                            class="text-xs font-medium text-blue-600"
                        >
                            {{ selectedMember.alias }}
                        </div>
                    </div>

                    <div
                        class="grid grid-cols-2 gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-3.5"
                    >
                        <div>
                            <div
                                class="text-[10px] font-semibold uppercase text-slate-400"
                            >
                                Tahun Lahir
                            </div>
                            <div class="font-medium text-slate-700">
                                {{ selectedMember.birthDate || '-' }}
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-[10px] font-semibold uppercase text-slate-400"
                            >
                                Tempat Lahir
                            </div>
                            <div class="font-medium text-slate-700">
                                {{ selectedMember.birthPlace || '-' }}
                            </div>
                        </div>
                        <div v-if="selectedMember.spouse" class="col-span-2">
                            <div
                                class="text-[10px] font-semibold uppercase text-slate-400"
                            >
                                Pasangan
                            </div>
                            <div class="font-medium text-slate-700">
                                {{ selectedMember.spouse }}
                            </div>
                        </div>
                        <div v-if="selectedMember.parents" class="col-span-2">
                            <div
                                class="text-[10px] font-semibold uppercase text-slate-400"
                            >
                                Orang Tua
                            </div>
                            <div class="font-medium text-slate-700">
                                {{ selectedMember.parents }}
                            </div>
                        </div>
                    </div>

                    <div v-if="selectedMember.notes">
                        <div
                            class="text-[11px] font-semibold uppercase text-slate-400"
                        >
                            Catatan / Riwayat
                        </div>
                        <p class="mt-1 leading-relaxed text-slate-600">
                            {{ selectedMember.notes }}
                        </p>
                    </div>

                    <div
                        class="flex items-center gap-2 pt-2 text-[11px] text-emerald-600"
                    >
                        <CheckCircle2 class="h-4 w-4" />
                        <span
                            >Data terverifikasi oleh pengurus silsilah keluarga
                            KWS.</span
                        >
                    </div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="border-t border-slate-100 bg-slate-50 px-6 py-3 text-right"
                >
                    <button
                        type="button"
                        class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-700"
                        @click="closeMemberDetail"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
