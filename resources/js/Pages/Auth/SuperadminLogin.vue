<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    CheckCircle2,
    Eye,
    EyeOff,
    KeyRound,
    Lock,
    Mail,
    Shield,
    ShieldCheck,
    Sparkles,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    status?: string;
    defaultCredentials?: {
        email: string;
        password: string;
    };
}>();

const showPassword = ref(false);
const showDemoAlert = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

function fillDemoCredentials() {
    if (props.defaultCredentials) {
        form.email = props.defaultCredentials.email;
        form.password = props.defaultCredentials.password;
        showDemoAlert.value = true;
        setTimeout(() => {
            showDemoAlert.value = false;
        }, 4000);
    }
}

function submit() {
    form.post(route('superadmin.login.store'), {
        onFinish: () => {
            form.reset('password');
        },
    });
}
</script>

<template>
    <Head title="Login Superadmin - Kumpulan Wargi Sukapura (1920)" />

    <!-- 60% Warm Canvas / Dark Neutral Black -->
    <div
        class="relative flex min-h-screen flex-col justify-between bg-[#F8FAF7] text-zinc-900 antialiased selection:bg-[#F5B800] selection:text-[#1B4D20] transition-colors duration-500 dark:bg-zinc-950 dark:text-zinc-100"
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
        <!-- Subtle Top Glow in Light Mode, Hidden in Dark Mode -->
        <div
            class="pointer-events-none fixed inset-x-0 top-0 h-96 bg-gradient-to-b from-[#1B4D20]/10 via-transparent to-transparent blur-3xl dark:hidden"
            aria-hidden="true"
        />

        <!-- Top Header Navigation -->
        <header class="relative z-10 mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 sm:pt-8">
            <div class="flex items-center justify-between">
                <Link
                    href="/"
                    class="group inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white/80 px-4 py-2 text-xs font-semibold text-zinc-700 shadow-sm backdrop-blur transition hover:border-[#1B4D20]/40 hover:text-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-900/80 dark:text-zinc-300 dark:hover:border-zinc-700 dark:hover:text-white"
                >
                    <ArrowLeft class="h-3.5 w-3.5 transition-transform group-hover:-translate-x-0.5" />
                    <span>Kembali ke Beranda Silsilah</span>
                </Link>

                <div class="inline-flex items-center gap-1.5 rounded-full border border-amber-300/60 bg-amber-50/80 px-3 py-1 text-[11px] font-bold tracking-wide text-amber-900 shadow-xs dark:border-amber-500/30 dark:bg-amber-950/40 dark:text-amber-300">
                    <ShieldCheck class="h-3.5 w-3.5 text-amber-600 dark:text-amber-400" />
                    <span>Portal Otoritas Tertinggi KWS</span>
                </div>
            </div>
        </header>

        <!-- Main Center Login Card -->
        <main class="relative z-10 mx-auto my-auto w-full max-w-md px-4 py-8 sm:px-6">
            <div
                class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900/90 dark:shadow-[0_20px_50px_rgba(0,0,0,0.8)] sm:p-8"
            >
                <!-- Brand Crest & Header -->
                <div class="text-center">
                    <div class="relative mx-auto mb-4 flex h-20 w-20 items-center justify-center">
                        <div
                            class="absolute inset-0 rounded-full bg-gradient-to-tr from-[#1B4D20]/30 via-[#F5B800]/25 to-[#1B4D20]/20 blur-xl"
                        ></div>
                        <img
                            src="/images/logo-kws.png?v=3"
                            alt="Logo KWS (1920)"
                            class="relative h-full w-full object-contain drop-shadow-md"
                        />
                    </div>

                    <div class="inline-flex items-center gap-1.5 rounded-full border border-[#1B4D20]/20 bg-[#EEF3EE] px-3 py-0.5 text-[10px] font-black uppercase tracking-widest text-[#1B4D20] dark:border-[#52c25e]/30 dark:bg-[#1B4D20]/40 dark:text-[#52c25e]">
                        <Shield class="h-3 w-3" />
                        <span>Superadmin Portal</span>
                    </div>

                    <h1 class="mt-2 text-2xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-3xl">
                        Masuk Superadmin
                    </h1>
                    <p class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400">
                        Konsol administrasi resmi silsilah & konfigurasi sistem Kumpulan Wargi Sukapura.
                    </p>
                </div>

                <!-- Session Flash Status -->
                <div
                    v-if="status"
                    class="mt-4 flex items-center gap-2 rounded-xl border border-emerald-300 bg-emerald-50 px-3 py-2.5 text-xs font-semibold text-emerald-800 dark:border-emerald-700/50 dark:bg-emerald-950/40 dark:text-emerald-200"
                >
                    <CheckCircle2 class="h-4 w-4 flex-shrink-0 text-emerald-600 dark:text-emerald-400" />
                    <span>{{ status }}</span>
                </div>

                <!-- Validation Error Summary -->
                <div
                    v-if="form.errors.email || form.errors.password"
                    class="mt-4 flex items-start gap-2 rounded-xl border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
                >
                    <AlertCircle class="mt-0.5 h-4 w-4 flex-shrink-0 text-rose-600 dark:text-rose-400" />
                    <div class="space-y-0.5">
                        <div v-if="form.errors.email">{{ form.errors.email }}</div>
                        <div v-if="form.errors.password">{{ form.errors.password }}</div>
                    </div>
                </div>

                <!-- Quick Demo Auto-fill Helper Banner -->
                <div
                    v-if="defaultCredentials"
                    class="mt-5 rounded-2xl border border-dashed border-[#F5B800]/70 bg-[#F5B800]/10 p-3 transition hover:bg-[#F5B800]/15 dark:border-[#F5B800]/40 dark:bg-[#F5B800]/5"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <Sparkles class="h-4 w-4 text-[#b88a00] dark:text-[#F5B800]" />
                            <span class="text-xs font-bold text-zinc-800 dark:text-zinc-200">Kredensial Default</span>
                        </div>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20] px-2.5 py-1 text-[11px] font-bold text-white shadow-xs transition hover:bg-[#123616] active:scale-95"
                            @click="fillDemoCredentials"
                        >
                            <KeyRound class="h-3 w-3 text-[#F5B800]" />
                            <span>Isi Otomatis</span>
                        </button>
                    </div>
                    <div class="mt-2 text-[11px] text-zinc-600 dark:text-zinc-400">
                        <span class="font-mono font-medium text-zinc-900 dark:text-zinc-200">{{ defaultCredentials.email }}</span>
                        <span class="mx-1">•</span>
                        <span class="font-mono text-zinc-500 dark:text-zinc-400">{{ defaultCredentials.password }}</span>
                    </div>
                    <div v-if="showDemoAlert" class="mt-1.5 text-[10px] font-semibold text-emerald-700 dark:text-emerald-400">
                        ✓ Kredensial telah diisikan ke dalam formulir!
                    </div>
                </div>

                <!-- Login Form -->
                <form class="mt-6 space-y-4" @submit.prevent="submit">
                    <!-- Email Input -->
                    <div>
                        <label
                            for="superadmin-email"
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            Email Superadmin
                        </label>
                        <div class="relative mt-1.5">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400">
                                <Mail class="h-4 w-4" />
                            </div>
                            <input
                                id="superadmin-email"
                                v-model="form.email"
                                type="email"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="superadmin@kws.id"
                                class="w-full rounded-xl border border-zinc-300 bg-zinc-50/60 py-2.5 pl-10 pr-4 text-sm text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]/20"
                                :class="{ 'border-rose-500': form.errors.email }"
                            />
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label
                            for="superadmin-password"
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            Kata Sandi
                        </label>
                        <div class="relative mt-1.5">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400">
                                <Lock class="h-4 w-4" />
                            </div>
                            <input
                                id="superadmin-password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••••••"
                                class="w-full rounded-xl border border-zinc-300 bg-zinc-50/60 py-2.5 pl-10 pr-10 text-sm text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]/20"
                                :class="{ 'border-rose-500': form.errors.password }"
                            />
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                                :title="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                @click="showPassword = !showPassword"
                            >
                                <EyeOff v-if="showPassword" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me Option -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex cursor-pointer items-center gap-2 select-none">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-zinc-300 text-[#1B4D20] focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:focus:ring-[#F5B800]"
                            />
                            <span class="text-xs font-medium text-zinc-600 dark:text-zinc-400">
                                Pertahankan sesi login
                            </span>
                        </label>

                        <span class="text-[11px] font-semibold text-zinc-400">
                            Enkripsi TLS 1.3
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="group relative mt-2 flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl border border-[#F5B800]/30 bg-[#1B4D20] py-3 text-sm font-bold text-white shadow-lg transition-all duration-300 hover:bg-[#123616] hover:shadow-xl active:scale-[0.99] disabled:opacity-50 dark:border-[#F5B800]/20 dark:hover:bg-[#16401b]"
                    >
                        <ShieldCheck class="h-4 w-4 text-[#F5B800] transition-transform group-hover:scale-110" />
                        <span>{{ form.processing ? 'Memverifikasi Kredensial...' : 'Masuk ke Konsol Superadmin' }}</span>
                    </button>
                </form>

                <!-- Footer Notice inside Card -->
                <div class="mt-6 border-t border-zinc-100 pt-4 text-center dark:border-zinc-800">
                    <p class="text-[11px] leading-relaxed text-zinc-500 dark:text-zinc-400">
                        Portal ini diawasi dengan pencatatan alamat IP dan sistem proteksi brute-force.
                    </p>
                    <div class="mt-2">
                        <Link
                            :href="route('login')"
                            class="text-xs font-semibold text-zinc-600 hover:text-[#1B4D20] hover:underline dark:text-zinc-400 dark:hover:text-[#F5B800]"
                        >
                            Bukan Superadmin? Buka Login Umum Wargi →
                        </Link>
                    </div>
                </div>
            </div>
        </main>

        <!-- Page Footer -->
        <footer class="relative z-10 py-6 text-center text-xs text-zinc-500 dark:text-zinc-500">
            <p>© {{ new Date().getFullYear() }} Kumpulan Wargi Sukapura (KWS 1920). Seluruh hak cipta dilindungi.</p>
        </footer>
    </div>
</template>

