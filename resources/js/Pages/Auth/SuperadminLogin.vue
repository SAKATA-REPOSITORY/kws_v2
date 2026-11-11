<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    BookOpen,
    CheckCircle2,
    Crown,
    Eye,
    EyeOff,
    Fingerprint,
    Lock,
    Mail,
    Scroll,
    ShieldCheck,
    Sparkles,
    TreeDeciduous,
    Users,
    X,
} from 'lucide-vue-next';
import { onMounted, ref, watch } from 'vue';

const props = defineProps<{
    status?: string;
    defaultCredentials?: {
        email: string;
        password: string;
    };
}>();

const showPassword = ref(false);

interface FloatingToast {
    type: 'success' | 'demo' | 'error';
    title: string;
    message: string;
}

const activeToast = ref<FloatingToast | null>(null);
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function showFloatingToast(
    type: 'success' | 'demo' | 'error',
    title: string,
    message: string,
    duration = 5000,
) {
    if (toastTimer) {
        clearTimeout(toastTimer);
    }
    activeToast.value = { type, title, message };
    if (duration > 0) {
        toastTimer = setTimeout(() => {
            activeToast.value = null;
        }, duration);
    }
}

function dismissToast() {
    if (toastTimer) {
        clearTimeout(toastTimer);
    }
    activeToast.value = null;
}

function getStatusToastTitle(msg: string): string {
    const lower = msg.toLowerCase();
    if (lower.includes('berakhir') || lower.includes('kedaluwarsa')) {
        return 'Sesi Kedaluwarsa (Batas 1 Jam)';
    }
    return 'Sesi Berhasil Diakhiri';
}

onMounted(() => {
    if (props.status) {
        showFloatingToast(
            'success',
            getStatusToastTitle(props.status),
            props.status,
            7000,
        );
    }
});

watch(
    () => props.status,
    (newVal) => {
        if (newVal) {
            showFloatingToast(
                'success',
                getStatusToastTitle(newVal),
                newVal,
                7000,
            );
        }
    },
);

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

function fillDemoCredentials() {
    if (props.defaultCredentials) {
        form.email = props.defaultCredentials.email;
        form.password = props.defaultCredentials.password;
        showFloatingToast(
            'demo',
            'Akun Demo Otomatis Terisi',
            'Kredensial superadmin uji coba otomatis disiapkan di formulir.',
            4000,
        );
    }
}

function submit() {
    form.post(route('superadmin.login.store'), {
        onFinish: () => {
            form.reset('password');
        },
        onError: (errors) => {
            const firstError =
                errors.email ||
                errors.password ||
                'Kredensial yang dimasukkan tidak cocok dengan data otoritas sistem.';
            showFloatingToast('error', 'Gagal Masuk', firstError, 5000);
        },
    });
}
</script>

<template>
    <Head title="Login Superadmin" />

    <!-- Main Viewport Canvas (Warm Creamy Tone #F6F3ED / Dark Neutral Black #09090b) -->
    <div
        class="relative flex min-h-screen flex-col justify-between overflow-x-hidden bg-[#F6F3ED] text-zinc-900 antialiased transition-colors duration-500 selection:bg-[#F5B800] selection:text-[#1B4D20] dark:bg-zinc-950 dark:text-zinc-100"
        style="
            font-family:
                'Plus Jakarta Sans',
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                sans-serif;
        "
    >
        <!-- ========================================== -->
        <!-- TOP HEADER NAVBAR                          -->
        <!-- ========================================== -->
        <header
            class="relative z-20 mx-auto w-full max-w-7xl px-5 pt-6 sm:px-8 sm:pt-8"
        >
            <div class="flex items-center justify-between">
                <!-- Brand on Left (Logo KWS + Name) -->
                <Link
                    href="/"
                    class="group flex items-center gap-3 transition-transform hover:scale-[1.02]"
                >
                    <div
                        class="relative flex h-10 w-10 items-center justify-center"
                    >
                        <img
                            src="/images/logo-kws.png?v=3"
                            alt="Logo KWS (1920)"
                            class="h-full w-full object-contain drop-shadow-sm"
                        />
                    </div>
                    <div class="flex flex-col">
                        <span
                            class="text-xl font-black leading-none tracking-tight text-zinc-900 dark:text-white"
                        >
                            KWS
                        </span>
                        <span
                            class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                        >
                            Portal Otoritas Superadmin
                        </span>
                    </div>
                </Link>

                <!-- Right Action Navigation -->
                <div
                    class="flex items-center gap-3 text-xs font-semibold sm:gap-4"
                >
                    <Link
                        href="/"
                        class="hidden items-center gap-1.5 text-zinc-600 transition hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white sm:inline-flex"
                    >
                        <ArrowLeft class="h-3.5 w-3.5" />
                        <span>Beranda Silsilah</span>
                    </Link>

                    <Link
                        href="/faq"
                        class="rounded-xl bg-[#F5B800] px-4 py-2 font-bold text-zinc-950 shadow-sm transition hover:bg-[#e5ad00] active:scale-95"
                    >
                        Bantuan Akses
                    </Link>
                </div>
            </div>
        </header>

        <!-- ============================================================== -->
        <!-- CENTER STAGE: Cultural Wings + Floating Login Card             -->
        <!-- ============================================================== -->
        <div
            class="relative z-10 my-auto flex w-full items-center justify-center px-4 py-8 sm:px-6 lg:py-12"
        >
            <!-- ---------------------------------------------------------- -->
            <!-- LEFT WING: Pilar Warisan Silsilah & Titimangsa Sukapura    -->
            <!-- ---------------------------------------------------------- -->
            <div
                class="pointer-events-none absolute right-[calc(50%+240px)] top-1/2 hidden -translate-y-1/2 select-none lg:block lg:origin-right lg:scale-[0.88] xl:scale-100"
                aria-hidden="true"
            >
                <div class="relative h-[500px] w-[340px]">
                    <!-- Floating Themed Nodes (4 Pilar Otoritas KWS) -->
                    <div
                        class="absolute right-4 top-2 flex flex-col items-center gap-3"
                    >
                        <!-- Node 1: Perisai Otoritas Resmi KWS (1920) -->
                        <div
                            class="group relative flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200/90 bg-white/95 p-2 shadow-md backdrop-blur transition hover:scale-110 dark:border-zinc-800 dark:bg-zinc-900"
                            title="Otoritas Resmi Paguyuban KWS (1920)"
                        >
                            <img
                                src="/images/logo-kws.png?v=3"
                                alt="Crest KWS"
                                class="drop-shadow-xs h-7 w-7 object-contain"
                            />
                        </div>

                        <!-- Connector dash line -->
                        <div
                            class="h-5 w-px border-l-2 border-dashed border-[#1B4D20]/40 dark:border-[#F5B800]/40"
                        />

                        <!-- Node 2: Pohon Silsilah Trah Wiradadaha (Genealogy 1632) -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl border border-emerald-200/80 bg-emerald-50/90 shadow-md backdrop-blur transition hover:scale-110 dark:border-emerald-950/80 dark:bg-emerald-950/50"
                            title="Titimangsa Silsilah Dinasti Wiradadaha"
                        >
                            <TreeDeciduous
                                class="h-6 w-6 text-[#1B4D20] dark:text-emerald-400"
                            />
                        </div>

                        <!-- Connector dash line -->
                        <div
                            class="h-5 w-px border-l-2 border-dashed border-[#1B4D20]/40 dark:border-[#F5B800]/40"
                        />

                        <!-- Node 3: Khazanah Naskah & Piagam Kuno -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl border border-amber-200/80 bg-amber-50/90 shadow-md backdrop-blur transition hover:scale-110 dark:border-amber-950/80 dark:bg-amber-950/50"
                            title="Naskah & Piagam Kasunanan Kuno 1632"
                        >
                            <Scroll
                                class="h-6 w-6 text-[#F5B800] dark:text-[#F5B800]"
                            />
                        </div>

                        <!-- Connector dash line -->
                        <div
                            class="h-5 w-px border-l-2 border-dashed border-[#1B4D20]/40 dark:border-[#F5B800]/40"
                        />

                        <!-- Node 4: Dzuriah & Keturunan Kasukapuraan -->
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl border border-zinc-200/90 bg-white/95 shadow-md backdrop-blur transition hover:scale-110 dark:border-zinc-800 dark:bg-zinc-900"
                            title="Keluarga Besar Dzuriah Sukapura Lintas Generasi"
                        >
                            <Users
                                class="h-6 w-6 text-[#1B4D20] dark:text-emerald-400"
                            />
                        </div>
                    </div>

                    <!-- Monumen Titimangsa Sukapura (Menggantikan Bentuk Acak Non-Konteks) -->
                    <div class="absolute bottom-4 left-2 right-20">
                        <div
                            class="relative overflow-hidden rounded-3xl border border-[#F5B800]/40 bg-gradient-to-br from-[#1B4D20] via-[#123616] to-zinc-950 p-5 text-white shadow-2xl"
                        >
                            <!-- Ambient Glow -->
                            <div
                                class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[#F5B800]/20 blur-2xl"
                            />

                            <div
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#F5B800]/40 bg-[#F5B800]/15 px-2.5 py-1 text-[10px] font-bold text-[#F5B800]"
                            >
                                <Sparkles class="h-3 w-3" />
                                <span>Titimangsa Sajarah</span>
                            </div>

                            <h3
                                class="mt-2.5 text-base font-black tracking-tight text-white"
                            >
                                Kadipaten Sukapura
                            </h3>

                            <p class="mt-1 text-xs italic text-[#F5B800]">
                                "Sukapura Ngadaun Ngora"
                            </p>

                            <div
                                class="mt-3 space-y-1.5 border-t border-white/10 pt-3 text-[11px] text-zinc-300"
                            >
                                <div class="flex items-center gap-2">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full bg-[#F5B800]"
                                    />
                                    <span
                                        >26 Juli 1632 (9 Muharram 1042 H)</span
                                    >
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full bg-[#F5B800]"
                                    />
                                    <span>R.N. Wirawangsa (Dalem Sawidak)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stempel Segel Kasepuhan Sukapura (Menggantikan Bola Acak) -->
                    <div
                        class="absolute bottom-2 right-4 flex h-20 w-20 flex-col items-center justify-center rounded-full border-2 border-[#F5B800] bg-gradient-to-tr from-amber-600 via-[#F5B800] to-yellow-300 text-zinc-950 shadow-xl drop-shadow-md"
                        title="Segel Resmi Paguyuban KWS (1920)"
                    >
                        <Crown class="h-6 w-6 text-zinc-950" />
                        <span
                            class="text-[9px] font-black uppercase tracking-wider"
                        >
                            KWS 1920
                        </span>
                    </div>

                    <!-- Floor Ground Line -->
                    <div
                        class="absolute -bottom-1 -left-4 right-0 h-px bg-zinc-300/80 dark:bg-zinc-800"
                    />
                </div>
            </div>

            <!-- ---------------------------------------------------------- -->
            <!-- CENTER CARD: The Elegant Floating Login Box                -->
            <!-- ---------------------------------------------------------- -->
            <main class="relative z-10 w-full max-w-[440px]">
                <div
                    class="overflow-hidden rounded-[2.25rem] border border-zinc-200/80 bg-white p-7 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.06)] transition-all dark:border-zinc-800 dark:bg-zinc-900/95 dark:shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85)] sm:p-10"
                >
                    <!-- Header Title & Subtitle -->
                    <div class="text-center">
                        <div
                            class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#F5B800]/30 bg-[#1B4D20]/10 p-2.5 dark:bg-[#F5B800]/10"
                        >
                            <img
                                src="/images/logo-kws.png?v=3"
                                alt="Logo KWS"
                                class="h-full w-full object-contain"
                            />
                        </div>

                        <h1
                            class="text-2xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-3xl"
                        >
                            Login Superadmin
                        </h1>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400 sm:text-sm"
                        >
                            Portal Otoritas Resmi Silsilah Kumpulan Wargi
                            Sukapura
                        </p>
                    </div>

                    <!-- Login Form -->
                    <form class="mt-6 space-y-4" @submit.prevent="submit">
                        <!-- Email Input Field -->
                        <div>
                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                >
                                    <Mail class="h-4 w-4" />
                                </div>
                                <input
                                    id="superadmin-email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Email resmi otoritas (superadmin)"
                                    class="w-full rounded-xl border border-zinc-200 bg-zinc-50/50 py-3 pl-10 pr-4 text-xs text-zinc-900 placeholder-zinc-400 transition-colors focus:border-[#F5B800] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/25 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-white dark:placeholder-zinc-500 dark:focus:border-[#F5B800] sm:text-sm"
                                    :class="{
                                        'border-rose-500': form.errors.email,
                                    }"
                                />
                            </div>
                        </div>

                        <!-- Password Input Field -->
                        <div>
                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                >
                                    <Lock class="h-4 w-4" />
                                </div>
                                <input
                                    id="superadmin-password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Kata sandi otoritas"
                                    class="w-full rounded-xl border border-zinc-200 bg-zinc-50/50 py-3 pl-10 pr-10 text-xs text-zinc-900 placeholder-zinc-400 transition-colors focus:border-[#F5B800] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/25 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-white dark:placeholder-zinc-500 dark:focus:border-[#F5B800] sm:text-sm"
                                    :class="{
                                        'border-rose-500': form.errors.password,
                                    }"
                                />
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                                    tabindex="-1"
                                    @click="showPassword = !showPassword"
                                >
                                    <EyeOff
                                        v-if="showPassword"
                                        class="h-4 w-4"
                                    />
                                    <Eye v-else class="h-4 w-4" />
                                </button>
                            </div>
                        </div>

                        <!-- Demo Credential Trigger -->
                        <div
                            v-if="defaultCredentials"
                            class="flex items-center justify-between pt-1 text-xs"
                        >
                            <span class="text-zinc-500 dark:text-zinc-400">
                                Bantuan login pengujian:
                            </span>
                            <button
                                type="button"
                                class="font-bold text-[#1B4D20] underline transition hover:text-[#123616] dark:text-[#F5B800] dark:hover:text-yellow-300"
                                @click="fillDemoCredentials"
                            >
                                Isi Akun Demo
                            </button>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#F5B800] py-3.5 text-center text-sm font-bold text-zinc-950 shadow-md transition hover:bg-[#e5ad00] active:scale-[0.99] disabled:opacity-50"
                            >
                                <span
                                    v-if="form.processing"
                                    class="flex items-center gap-2"
                                >
                                    <svg
                                        class="h-4 w-4 animate-spin"
                                        viewBox="0 0 24 24"
                                    >
                                        <circle
                                            class="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="4"
                                            fill="none"
                                        />
                                        <path
                                            class="opacity-75"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 018-8v8H4z"
                                        />
                                    </svg>
                                    <span>Memverifikasi...</span>
                                </span>
                                <span v-else class="flex items-center gap-2">
                                    <ShieldCheck
                                        class="h-4 w-4 text-zinc-950"
                                    />
                                    <span>Masuk ke Portal Otoritas</span>
                                </span>
                            </button>
                        </div>

                        <!-- Single Sign On & Security Subtitle -->
                        <div class="pt-4 text-center">
                            <div
                                class="text-xs font-bold text-zinc-800 dark:text-zinc-200"
                            >
                                Single Sign On (SSO) Terpadu
                            </div>
                            <div
                                class="mt-1 text-[11px] text-zinc-500 dark:text-zinc-400"
                            >
                                Portal Otoritas Resmi • Kumpulan Wargi Sukapura
                                (1920)
                            </div>
                        </div>
                    </form>
                </div>
            </main>

            <!-- ---------------------------------------------------------- -->
            <!-- RIGHT WING: Konsol Digital Otoritas Silsilah KWS           -->
            <!-- ---------------------------------------------------------- -->
            <div
                class="pointer-events-none absolute left-[calc(50%+240px)] top-1/2 hidden -translate-y-1/2 select-none lg:block lg:origin-left lg:scale-[0.88] xl:scale-100"
                aria-hidden="true"
            >
                <div class="relative h-[500px] w-[340px]">
                    <!-- Floating Otoritas Console Widget Card -->
                    <div
                        class="overflow-hidden rounded-3xl border border-zinc-200/90 bg-white/95 p-6 shadow-xl backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/95"
                    >
                        <!-- Header Status Row -->
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 pb-4 dark:border-zinc-800"
                        >
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-2.5 w-2.5">
                                    <span
                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"
                                    />
                                    <span
                                        class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"
                                    />
                                </span>
                                <span
                                    class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400"
                                >
                                    Otoritas Aktif
                                </span>
                            </div>

                            <span
                                class="rounded-lg bg-[#1B4D20]/10 px-2 py-0.5 text-[10px] font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                            >
                                KWS 1920
                            </span>
                        </div>

                        <!-- Title Console -->
                        <div class="mt-4">
                            <h3
                                class="text-sm font-black text-zinc-900 dark:text-white"
                            >
                                Konsol Pusat Silsilah KWS
                            </h3>
                            <p
                                class="mt-0.5 text-[11px] text-zinc-500 dark:text-zinc-400"
                            >
                                Dewan Arsiparis & Kasepuhan Sukapura
                            </p>
                        </div>

                        <!-- 3 Live Pillar Rows -->
                        <div class="mt-5 space-y-3.5">
                            <!-- Metric 1: 14 Generasi Silsilah -->
                            <div
                                class="flex items-start gap-3 rounded-2xl border border-zinc-100 bg-zinc-50/80 p-3 transition dark:border-zinc-800/80 dark:bg-zinc-800/40"
                            >
                                <div
                                    class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-emerald-950/60 dark:text-emerald-400"
                                >
                                    <TreeDeciduous class="h-5 w-5" />
                                </div>
                                <div>
                                    <h4
                                        class="text-xs font-bold text-zinc-900 dark:text-white"
                                    >
                                        14 Generasi Garis Silsilah
                                    </h4>
                                    <p
                                        class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                    >
                                        Terhubung dari 1632 hingga kini
                                    </p>
                                </div>
                            </div>

                            <!-- Metric 2: Naskah Kuno & Piagam -->
                            <div
                                class="flex items-start gap-3 rounded-2xl border border-zinc-100 bg-zinc-50/80 p-3 transition dark:border-zinc-800/80 dark:bg-zinc-800/40"
                            >
                                <div
                                    class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#F5B800]/15 text-[#F5B800]"
                                >
                                    <BookOpen class="h-5 w-5" />
                                </div>
                                <div>
                                    <h4
                                        class="text-xs font-bold text-zinc-900 dark:text-white"
                                    >
                                        Khazanah Naskah Kuno
                                    </h4>
                                    <p
                                        class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                    >
                                        Piagam Bupati & Manuskrip 1920
                                    </p>
                                </div>
                            </div>

                            <!-- Metric 3: Standar Enkripsi UU PDP -->
                            <div
                                class="flex items-start gap-3 rounded-2xl border border-zinc-100 bg-zinc-50/80 p-3 transition dark:border-zinc-800/80 dark:bg-zinc-800/40"
                            >
                                <div
                                    class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-400"
                                >
                                    <Fingerprint class="h-5 w-5" />
                                </div>
                                <div>
                                    <h4
                                        class="text-xs font-bold text-zinc-900 dark:text-white"
                                    >
                                        Enkripsi & Privasi UU PDP
                                    </h4>
                                    <p
                                        class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                    >
                                        Kerahasiaan data berkas keluarga
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Cultural Seal Ribbon -->
                        <div
                            class="mt-5 flex items-center gap-2 rounded-2xl border border-[#F5B800]/30 bg-[#F5B800]/10 p-3 text-[11px] font-semibold text-[#1B4D20] dark:text-[#F5B800]"
                        >
                            <Sparkles
                                class="h-4 w-4 flex-shrink-0 text-[#F5B800]"
                            />
                            <span class="italic">
                                "Miara Obor Silsilah Abadi — Nyegah Pareumeun
                                Obor"
                            </span>
                        </div>
                    </div>

                    <!-- Floor Ground Line -->
                    <div
                        class="absolute -bottom-1 -left-4 right-0 h-px bg-zinc-300/80 dark:bg-zinc-800"
                    />
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- BOTTOM FOOTER                                                  -->
        <!-- ============================================================== -->
        <footer
            class="relative z-20 pb-6 pt-2 text-center text-xs text-zinc-500 dark:text-zinc-500"
        >
            <p
                class="flex flex-wrap items-center justify-center gap-2 sm:gap-4"
            >
                <span
                    >© {{ new Date().getFullYear() }} Kumpulan Wargi Sukapura
                    (KWS 1920)</span
                >
                <span class="text-zinc-300 dark:text-zinc-700">|</span>
                <Link
                    href="/kebijakan-privasi"
                    class="transition hover:text-zinc-900 dark:hover:text-zinc-300"
                >
                    Kebijakan Privasi
                </Link>
                <span class="text-zinc-300 dark:text-zinc-700">|</span>
                <Link
                    href="/ketentuan-layanan"
                    class="transition hover:text-zinc-900 dark:hover:text-zinc-300"
                >
                    Ketentuan Layanan
                </Link>
            </p>
        </footer>

        <!-- ============================================================== -->
        <!-- FLOATING NOTIFICATION (TOAST MENGAMBANG)                        -->
        <!-- Notifikasi melayang di atas layar, tidak mengganggu form      -->
        <!-- ============================================================== -->
        <Teleport to="body">
            <div
                class="pointer-events-none fixed inset-x-0 top-5 z-50 flex justify-center px-4 sm:top-7"
            >
                <Transition
                    enter-active-class="transform ease-out duration-300 transition"
                    enter-from-class="-translate-y-6 opacity-0 scale-95"
                    enter-to-class="translate-y-0 opacity-100 scale-100"
                    leave-active-class="transform ease-in duration-200 transition"
                    leave-from-class="translate-y-0 opacity-100 scale-100"
                    leave-to-class="-translate-y-5 opacity-0 scale-95"
                >
                    <div
                        v-if="activeToast"
                        class="pointer-events-auto flex w-full max-w-md items-start gap-3.5 rounded-2xl border p-4 shadow-2xl backdrop-blur-md transition-all sm:rounded-3xl"
                        :class="[
                            activeToast.type === 'success'
                                ? 'border-emerald-500/30 bg-white/95 text-zinc-900 shadow-emerald-950/15 dark:border-emerald-500/40 dark:bg-zinc-900/95 dark:text-white'
                                : activeToast.type === 'demo'
                                  ? 'border-amber-500/30 bg-white/95 text-zinc-900 shadow-amber-950/15 dark:border-amber-500/40 dark:bg-zinc-900/95 dark:text-white'
                                  : 'border-rose-500/30 bg-white/95 text-zinc-900 shadow-rose-950/15 dark:border-rose-500/40 dark:bg-zinc-900/95 dark:text-white',
                        ]"
                        role="alert"
                    >
                        <!-- Status Icon Badge -->
                        <div
                            class="shadow-xs flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl"
                            :class="[
                                activeToast.type === 'success'
                                    ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300'
                                    : activeToast.type === 'demo'
                                      ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-[#F5B800]'
                                      : 'bg-rose-100 text-rose-800 dark:bg-rose-950/80 dark:text-rose-300',
                            ]"
                        >
                            <CheckCircle2
                                v-if="activeToast.type === 'success'"
                                class="h-5 w-5"
                            />
                            <Sparkles
                                v-else-if="activeToast.type === 'demo'"
                                class="h-5 w-5 text-[#F5B800]"
                            />
                            <AlertCircle v-else class="h-5 w-5" />
                        </div>

                        <!-- Message Body -->
                        <div class="min-w-0 flex-1 pt-0.5">
                            <div class="flex items-center gap-2">
                                <p
                                    class="text-xs font-black tracking-tight"
                                    :class="[
                                        activeToast.type === 'success'
                                            ? 'text-emerald-800 dark:text-emerald-300'
                                            : activeToast.type === 'demo'
                                              ? 'text-amber-800 dark:text-[#F5B800]'
                                              : 'text-rose-800 dark:text-rose-300',
                                    ]"
                                >
                                    {{ activeToast.title }}
                                </p>
                                <span
                                    class="inline-flex items-center rounded-full px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider"
                                    :class="[
                                        activeToast.type === 'success'
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400'
                                            : activeToast.type === 'demo'
                                              ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400'
                                              : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400',
                                    ]"
                                >
                                    {{
                                        activeToast.type === 'success'
                                            ? 'Otoritas'
                                            : activeToast.type === 'demo'
                                              ? 'Uji Coba'
                                              : 'Pemberitahuan'
                                    }}
                                </span>
                            </div>
                            <p
                                class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                            >
                                {{ activeToast.message }}
                            </p>
                        </div>

                        <!-- Dismiss Close Button -->
                        <button
                            type="button"
                            class="rounded-xl p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            aria-label="Tutup Notifikasi"
                            @click="dismissToast"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </Transition>
            </div>
        </Teleport>
    </div>
</template>
