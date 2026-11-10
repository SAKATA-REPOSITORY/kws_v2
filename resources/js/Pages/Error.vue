<script setup lang="ts">
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { useLocale } from '@/composables/useLocale';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    AlertTriangle,
    ArrowLeft,
    Clock,
    Compass,
    HelpCircle,
    Home,
    Lock,
    RefreshCw,
    Server,
    TreeDeciduous,
    Wrench,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Props {
    status?: number | string;
    message?: string;
}

const props = withDefaults(defineProps<Props>(), {
    status: 404,
    message: '',
});

const { t } = useLocale();

// State status interaktif (memungkinkan user/admin menguji tampilan kode error lain secara live)
const activeStatus = ref<number>(
    typeof props.status === 'number'
        ? props.status
        : parseInt(String(props.status), 10) || 404,
);

const errorDetails = computed(() => {
    switch (activeStatus.value) {
        case 403:
            return {
                code: '403',
                badge: 'Akses Ditolak • Hak Istimewa Trah',
                title: t('error_403_title') || 'Akses Arsip Dibatasi',
                subtitle: 'Wilayah Khusus Pengurus & Verifikator KWS',
                desc:
                    props.message ||
                    t('error_403_desc') ||
                    'Halaman ini memerlukan hak akses khusus pengurus atau verifikator trah Sukapura. Silakan masuk dengan akun yang sesuai.',
                colorScheme: 'amber',
                gradient: 'from-amber-500/20 via-orange-500/10 to-transparent',
                accentColor: '#F5B800',
                canReload: false,
            };
        case 419:
            return {
                code: '419',
                badge: 'Sesi Kedaluwarsa • Token Keamanan',
                title: t('error_419_title') || 'Sesi Keamanan Kedaluwarsa',
                subtitle: 'Batas Waktu Formulir Silsilah Berakhir',
                desc:
                    props.message ||
                    t('error_419_desc') ||
                    'Sesi interaksi atau formulir keamanan Anda telah berakhir karena tidak ada aktivitas. Silakan muat ulang halaman untuk melanjutkan.',
                colorScheme: 'yellow',
                gradient: 'from-yellow-500/20 via-amber-500/10 to-transparent',
                accentColor: '#F5B800',
                canReload: true,
            };
        case 500:
            return {
                code: '500',
                badge: 'Kendala Teknis • Server KWS',
                title: t('error_500_title') || 'Kendala Sistem Silsilah',
                subtitle: 'Basis Data Kasepuhan Sukapura',
                desc:
                    props.message ||
                    t('error_500_desc') ||
                    'Terjadi kendala teknis pada server basis data silsilah KWS. Pengurus teknis kami sedang memeriksa dan menanganinya.',
                colorScheme: 'rose',
                gradient: 'from-rose-500/20 via-red-500/10 to-transparent',
                accentColor: '#EF4444',
                canReload: true,
            };
        case 503:
            return {
                code: '503',
                badge: 'Pemeliharaan • Peningkatan Layanan',
                title: t('error_503_title') || 'Pemeliharaan Sistem Berkala',
                subtitle: 'Penyempurnaan Arsip & Digitalisasi Trah',
                desc:
                    props.message ||
                    t('error_503_desc') ||
                    'Platform digital silsilah KWS sedang dalam pemeliharaan berkala untuk peningkatan performa dan keandalan data trah.',
                colorScheme: 'emerald',
                gradient: 'from-emerald-500/20 via-[#1B4D20]/15 to-transparent',
                accentColor: '#1B4D20',
                canReload: true,
            };
        case 404:
        default:
            return {
                code: '404',
                badge: 'Jejak Hilang • Halaman Tidak Ditemukan',
                title: t('error_404_title') || 'Jejak Arsip Tidak Ditemukan',
                subtitle: 'Pencarian Silsilah Lintas Generasi',
                desc:
                    props.message ||
                    t('error_404_desc') ||
                    'Halaman atau catatan silsilah yang Anda cari tidak dapat ditemukan, telah dipindahkan, atau tautan yang dimasukkan kurang tepat.',
                colorScheme: 'emerald',
                gradient: 'from-emerald-500/20 via-[#F5B800]/15 to-transparent',
                accentColor: '#1B4D20',
                canReload: false,
            };
    }
});

function goBack() {
    if (typeof window !== 'undefined' && window.history.length > 1) {
        window.history.back();
    } else {
        router.visit('/');
    }
}

function reloadPage() {
    if (typeof window !== 'undefined') {
        window.location.reload();
    }
}

// Daftar status untuk tombol preview interaktif
const availableStatuses = [404, 403, 419, 500, 503];
</script>

<template>
    <Head>
        <title>{{ errorDetails.code }} - {{ errorDetails.title }} | Kumpulan Wargi Sukapura (KWS)</title>
        <meta name="robots" content="noindex, nofollow" />
    </Head>

    <!-- Standalone Dedicated Error Container (Tanpa AppNavbar & Tanpa AppFooter) -->
    <div
        class="relative flex min-h-screen flex-col justify-between overflow-hidden bg-[#F8FAF7] text-zinc-900 antialiased selection:bg-[#F5B800] selection:text-[#1B4D20] transition-colors duration-500 ease-in-out dark:bg-zinc-950 dark:text-zinc-100"
        style="
            font-family:
                'Plus Jakarta Sans',
                -apple-system,
                BlinkMacSystemFont,
                'Segoe UI',
                Roboto,
                sans-serif;
        "
    >
        <!-- Background Radial Lighting / Glow Mesh (KWS Royal Emerald & Gold) -->
        <div
            class="pointer-events-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 blur-3xl"
            aria-hidden="true"
        >
            <div
                class="h-[32rem] w-[32rem] rounded-full bg-gradient-to-tr from-[#1B4D20]/30 via-[#F5B800]/20 to-emerald-600/15 opacity-70 transition-all duration-700 sm:h-[44rem] sm:w-[44rem]"
            />
        </div>

        <!-- Geometric Grid Blueprint Overlay (Khas Silsilah Digital KWS) -->
        <div
            class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:32px_32px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)]"
            aria-hidden="true"
        />

        <!-- Top Minimal Utilities Bar (Brand Pill + Dark Mode Switcher - Bukan Navbar) -->
        <header class="relative z-20 flex w-full items-center justify-between px-5 py-4 sm:px-8 sm:py-6">
            <Link
                href="/"
                class="group inline-flex items-center gap-2.5 rounded-full border border-zinc-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-bold shadow-xs backdrop-blur-md transition hover:border-[#1B4D20]/40 hover:bg-white dark:border-zinc-800/80 dark:bg-zinc-900/80 dark:hover:border-[#F5B800]/40 dark:hover:bg-zinc-900"
                title="Kembali ke Beranda KWS"
            >
                <img
                    src="/images/logo-kws.png?v=3"
                    alt="Logo KWS"
                    class="h-6 w-auto transition-transform group-hover:scale-105"
                />
                <span class="font-extrabold text-zinc-900 dark:text-zinc-100">KWS</span>
                <span class="text-zinc-300 dark:text-zinc-700">•</span>
                <span class="text-[11px] font-semibold text-zinc-500 transition-colors group-hover:text-[#1B4D20] dark:text-zinc-400 dark:group-hover:text-[#F5B800]">
                    Kumpulan Wargi Sukapura
                </span>
            </Link>

            <div class="flex items-center gap-2">
                <ThemeToggle />
            </div>
        </header>

        <!-- Main Centered Error Stage -->
        <main class="relative z-10 flex flex-1 items-center justify-center px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-4xl">
                <div class="flex flex-col items-center text-center">
                    <!-- Top Royal Badge Capsule -->
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-[#1B4D20]/30 bg-white/85 px-4 py-1.5 text-xs font-bold shadow-xs backdrop-blur-md transition-all duration-300 dark:border-[#F5B800]/30 dark:bg-zinc-900/85"
                    >
                        <span class="flex h-2 w-2 rounded-full bg-[#F5B800] shadow-[0_0_8px_#F5B800]" />
                        <span class="text-zinc-800 dark:text-zinc-200">
                            {{ errorDetails.badge }}
                        </span>
                    </div>

                    <!-- Visual Emblem & Dynamic Illustration Centerpiece -->
                    <div class="relative mt-6 flex items-center justify-center sm:mt-8">
                        <!-- Big Backdrop Watermark Status Code -->
                        <div
                            class="select-none font-black tracking-tighter text-zinc-900/5 transition-all duration-500 dark:text-white/[0.04] text-[7.5rem] sm:text-[11rem] md:text-[14rem] lg:text-[16rem] leading-none"
                            aria-hidden="true"
                        >
                            {{ errorDetails.code }}
                        </div>

                        <!-- Foreground Thematic Illustrated Icon Box -->
                        <div
                            class="absolute inset-0 flex items-center justify-center"
                        >
                            <div
                                class="relative flex h-28 w-28 items-center justify-center rounded-3xl border border-white/70 bg-gradient-to-b from-white/95 to-zinc-100/90 shadow-[0_20px_50px_rgba(27,77,32,0.18)] backdrop-blur-xl transition-all duration-500 sm:h-36 sm:w-36 md:h-40 md:w-40 dark:border-zinc-700/80 dark:from-zinc-800/95 dark:to-zinc-900/90 dark:shadow-[0_20px_50px_rgba(0,0,0,0.6)]"
                            >
                                <!-- Ambient Inner Glow Ring -->
                                <div
                                    class="absolute -inset-1 rounded-3xl opacity-50 blur-lg transition-colors duration-500"
                                    :class="[
                                        activeStatus === 404 ? 'bg-[#F5B800]/40' : '',
                                        activeStatus === 403 ? 'bg-amber-500/40' : '',
                                        activeStatus === 419 ? 'bg-yellow-400/40' : '',
                                        activeStatus === 500 ? 'bg-rose-500/40' : '',
                                        activeStatus === 503 ? 'bg-emerald-500/40' : '',
                                    ]"
                                />

                                <!-- 404: Royal Astrolabe / Compass -->
                                <Compass
                                    v-if="activeStatus === 404"
                                    class="relative h-14 w-14 animate-[spin_20s_linear_infinite] text-[#1B4D20] sm:h-18 sm:w-18 dark:text-[#F5B800]"
                                    stroke-width="1.8"
                                />

                                <!-- 403: Royal Locked Shield -->
                                <Lock
                                    v-else-if="activeStatus === 403"
                                    class="relative h-14 w-14 text-amber-600 sm:h-18 sm:w-18 dark:text-amber-400"
                                    stroke-width="1.8"
                                />

                                <!-- 419: Time / Hourglass / Clock Refresh -->
                                <Clock
                                    v-else-if="activeStatus === 419"
                                    class="relative h-14 w-14 text-yellow-600 sm:h-18 sm:w-18 dark:text-yellow-400"
                                    stroke-width="1.8"
                                />

                                <!-- 500: Server / Alert -->
                                <Server
                                    v-else-if="activeStatus === 500"
                                    class="relative h-14 w-14 text-rose-600 sm:h-18 sm:w-18 dark:text-rose-400"
                                    stroke-width="1.8"
                                />

                                <!-- 503: Maintenance Wrench -->
                                <Wrench
                                    v-else-if="activeStatus === 503"
                                    class="relative h-14 w-14 text-emerald-700 sm:h-18 sm:w-18 dark:text-[#F5B800]"
                                    stroke-width="1.8"
                                />

                                <!-- Fallback Alert -->
                                <AlertTriangle
                                    v-else
                                    class="relative h-14 w-14 text-[#F5B800] sm:h-18 sm:w-18"
                                    stroke-width="1.8"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Main Headings -->
                    <div class="relative -mt-6 max-w-2xl sm:-mt-10">
                        <div class="mb-2 text-xs font-black uppercase tracking-widest text-[#F5B800]">
                            {{ errorDetails.subtitle }}
                        </div>
                        <h1
                            class="text-2xl font-black tracking-tight text-zinc-900 sm:text-4xl md:text-5xl dark:text-white"
                        >
                            {{ errorDetails.title }}
                        </h1>
                        <p
                            class="mt-4 text-sm leading-relaxed text-zinc-600 sm:text-base dark:text-zinc-400"
                        >
                            {{ errorDetails.desc }}
                        </p>
                    </div>

                    <!-- Primary & Secondary Action Buttons (KWS Emerald & Gold Theme - Teks Sebaris Bebas Wrap) -->
                    <div
                        class="mt-8 flex w-full max-w-2xl flex-col items-center justify-center gap-3 sm:flex-row sm:gap-4"
                    >
                        <!-- Back to Home Button -->
                        <Link
                            href="/"
                            class="group inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-2xl bg-[#1B4D20] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#1B4D20]/25 transition-all duration-300 hover:bg-[#153e1a] hover:shadow-xl hover:shadow-[#1B4D20]/35 active:scale-95 sm:w-auto dark:bg-[#F5B800] dark:text-zinc-950 dark:shadow-[0_10px_25px_rgba(245,184,0,0.25)] dark:hover:bg-amber-400"
                        >
                            <Home class="h-4 w-4 shrink-0 transition-transform group-hover:scale-110" />
                            <span class="whitespace-nowrap">{{ t('error_btn_home') || 'Kembali ke Beranda' }}</span>
                        </Link>

                        <!-- Reload Page Button (Visible if canReload) -->
                        <button
                            v-if="errorDetails.canReload"
                            type="button"
                            class="group inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-2xl border border-zinc-300 bg-white px-5 py-3.5 text-sm font-bold text-zinc-800 shadow-sm transition hover:border-[#1B4D20] hover:bg-zinc-50 active:scale-95 sm:w-auto dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:border-[#F5B800] dark:hover:bg-zinc-800"
                            @click="reloadPage"
                        >
                            <RefreshCw class="h-4 w-4 shrink-0 text-zinc-500 transition-transform group-hover:rotate-180 dark:text-zinc-400" />
                            <span class="whitespace-nowrap">{{ t('error_btn_reload') || 'Muat Ulang Halaman' }}</span>
                        </button>

                        <!-- Go Back Button (Alternative) -->
                        <button
                            v-else
                            type="button"
                            class="group inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-2xl border border-zinc-300 bg-white px-5 py-3.5 text-sm font-bold text-zinc-800 shadow-sm transition hover:border-[#1B4D20] hover:bg-zinc-50 active:scale-95 sm:w-auto dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:border-[#F5B800] dark:hover:bg-zinc-800"
                            @click="goBack"
                        >
                            <ArrowLeft class="h-4 w-4 shrink-0 transition-transform group-hover:-translate-x-1" />
                            <span class="whitespace-nowrap">{{ t('error_btn_back') || 'Halaman Sebelumnya' }}</span>
                        </button>

                        <!-- Tree Section Shortcut -->
                        <Link
                            href="/#tree-section"
                            class="group inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-2xl border border-zinc-300/80 bg-zinc-100/80 px-5 py-3.5 text-sm font-bold text-zinc-700 transition hover:bg-zinc-200 active:scale-95 sm:w-auto dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-300 dark:hover:bg-zinc-700"
                        >
                            <TreeDeciduous class="h-4 w-4 shrink-0 text-[#1B4D20] dark:text-[#F5B800]" />
                            <span class="whitespace-nowrap">{{ t('error_btn_tree') || 'Buka Pohon Silsilah' }}</span>
                        </Link>
                    </div>

                    <!-- Helpful Support Note -->
                    <div
                        class="mt-10 flex flex-wrap items-center justify-center gap-3 rounded-2xl border border-zinc-200/80 bg-white/60 px-5 py-3 text-xs text-zinc-600 shadow-xs backdrop-blur-sm dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-400"
                    >
                        <span class="flex items-center gap-1.5 font-medium">
                            <HelpCircle class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]" />
                            Butuh bantuan menemukan catatan anggota keluarga?
                        </span>
                        <a
                            href="https://wa.me/6281234567890?text=Halo%20Admin%20KWS%2C%20saya%20mengalami%20kendala%20saat%20mengakses%20halaman%20silsilah."
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-bold text-[#1B4D20] underline transition hover:text-black dark:text-[#F5B800] dark:hover:text-amber-300"
                        >
                            Hubungi Sekretariat KWS via WhatsApp &rarr;
                        </a>
                    </div>

                    <!-- Interactive Error State Switcher (Memudahkan review pengujian oleh pengembang/pengurus) -->
                    <div class="mt-12 flex flex-col items-center gap-2 border-t border-zinc-200/60 pt-6 dark:border-zinc-800/60">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500">
                            Pratinjau Kode Error Lainnya (Klik untuk Menguji):
                        </span>
                        <div class="flex flex-wrap items-center justify-center gap-1.5">
                            <button
                                v-for="code in availableStatuses"
                                :key="code"
                                type="button"
                                class="rounded-xl px-3 py-1.5 text-xs font-mono font-bold transition-all"
                                :class="[
                                    activeStatus === code
                                        ? 'bg-[#1B4D20] text-white shadow-sm dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700',
                                ]"
                                @click="activeStatus = code"
                            >
                                {{ code }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Subtle Bottom Watermark (Bukan Footer) -->
        <div class="relative z-10 pb-5 pt-2 text-center">
            <p class="text-[11px] font-medium tracking-wide text-zinc-400/80 dark:text-zinc-600">
                Kumpulan Wargi Sukapura (1920) &bull; Sistem Silsilah Trah Digital
            </p>
        </div>
    </div>
</template>
