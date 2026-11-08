<script setup lang="ts">
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Activity,
    AlertCircle,
    CheckCircle2,
    Crown,
    Database,
    ExternalLink,
    FileText,
    LogOut,
    Menu,
    Shield,
    ShieldAlert,
    ShieldCheck,
    UserCheck,
    Users,
    X,
} from 'lucide-vue-next';
import { ref } from 'vue';

const isMobileMenuOpen = ref(false);

interface RecentUser {
    id: number;
    name: string;
    email: string;
    role: string;
    role_label: string;
    role_badge: string;
    created_at: string;
    is_verified: boolean;
}

interface Stats {
    total_users: number;
    superadmins: number;
    admins: number;
    regular_users: number;
    laravel_version: string;
    php_version: string;
}

defineProps<{
    stats: Stats;
    recentUsers: RecentUser[];
}>();

function logout() {
    router.post(route('superadmin.logout'));
}
</script>

<template>
    <Head title="Dashboard Superadmin" />

    <div
        class="min-h-screen bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 dark:bg-zinc-950 dark:text-zinc-100"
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
        <!-- Top Superadmin Bar (KWS Authority Prestige Header) -->
        <header
            class="shadow-xs sticky top-0 z-40 border-b border-[#F5B800]/25 bg-white/95 backdrop-blur-md transition-colors duration-300 dark:border-[#F5B800]/20 dark:bg-zinc-950/95"
        >
            <!-- Top Royal Accent Line -->
            <div
                class="h-0.5 w-full bg-gradient-to-r from-[#1B4D20] via-[#F5B800] to-[#1B4D20]"
            />

            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8"
            >
                <!-- Brand Title & Authority Emblem -->
                <div class="flex items-center gap-4 sm:gap-6">
                    <Link
                        href="/"
                        class="group flex items-center gap-3 transition-transform hover:opacity-95"
                    >
                        <div
                            class="shadow-xs relative flex h-10 w-10 items-center justify-center rounded-xl border border-[#F5B800]/40 bg-gradient-to-br from-[#1B4D20]/15 to-[#F5B800]/20 p-1 transition duration-300 group-hover:scale-105"
                        >
                            <img
                                src="/images/logo-kws.png?v=3"
                                alt="Logo KWS"
                                class="h-full w-full object-contain drop-shadow"
                            />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                                >
                                    KWS
                                </span>
                                <span
                                    class="shadow-2xs inline-flex items-center gap-1 rounded-full border border-[#F5B800]/50 bg-gradient-to-r from-[#F5B800]/25 to-[#e5ad00]/15 px-2 py-0.5 text-[10px] font-black uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                >
                                    <Crown class="h-3 w-3 text-[#F5B800]" />
                                    <span>Superadmin</span>
                                </span>
                            </div>
                            <p
                                class="flex items-center gap-1.5 text-[10px] font-semibold text-zinc-500 dark:text-zinc-400"
                            >
                                <span
                                    class="inline-block h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"
                                />
                                <span
                                    >Konsol Otoritas Pusat • Silsilah Sukapura
                                    (1920)</span
                                >
                            </p>
                        </div>
                    </Link>

                    <!-- Section Quick Nav (Desktop) -->
                    <nav class="ml-2 hidden items-center gap-1 lg:flex">
                        <a
                            href="#statistik"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-zinc-200"
                        >
                            Statistik
                        </a>
                        <a
                            href="#kelola-pengguna"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-zinc-200"
                        >
                            Daftar Pengguna
                        </a>
                        <Link
                            href="/laporkan-masalah"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-900 dark:hover:text-zinc-200"
                        >
                            Laporan Masalah
                        </Link>
                    </nav>
                </div>

                <!-- Right Action Buttons & Theme Toggle -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Theme Toggle -->
                    <div class="flex items-center">
                        <ThemeToggle />
                    </div>

                    <!-- Lihat Web Publik Button -->
                    <Link
                        href="/"
                        class="shadow-2xs hidden items-center gap-1.5 rounded-xl border border-zinc-200/90 bg-white px-3.5 py-1.5 text-xs font-bold text-zinc-700 transition hover:border-[#1B4D20]/40 hover:bg-[#1B4D20]/5 hover:text-[#1B4D20] active:scale-95 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:border-[#F5B800]/40 dark:hover:bg-[#F5B800]/10 dark:hover:text-[#F5B800] sm:inline-flex"
                    >
                        <span>Lihat Web Publik</span>
                        <ExternalLink class="h-3.5 w-3.5" />
                    </Link>

                    <!-- Keluar Sesi Button -->
                    <button
                        type="button"
                        class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-1.5 text-xs font-bold text-rose-700 transition hover:border-rose-300 hover:bg-rose-100 active:scale-95 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/70"
                        @click="logout"
                    >
                        <LogOut class="h-3.5 w-3.5" />
                        <span>Keluar Sesi</span>
                    </button>

                    <!-- Mobile Menu Hamburger Button -->
                    <button
                        type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-zinc-200 text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-800 lg:hidden"
                        :aria-label="
                            isMobileMenuOpen ? 'Tutup Menu' : 'Buka Menu'
                        "
                        @click="isMobileMenuOpen = !isMobileMenuOpen"
                    >
                        <X v-if="isMobileMenuOpen" class="h-4 w-4" />
                        <Menu v-else class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div
                v-if="isMobileMenuOpen"
                class="border-t border-zinc-200/90 bg-white/95 px-4 py-3 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/95 lg:hidden"
            >
                <div class="space-y-1">
                    <a
                        href="#statistik"
                        class="block rounded-lg px-3 py-2 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-900"
                        @click="isMobileMenuOpen = false"
                    >
                        Statistik Sistem
                    </a>
                    <a
                        href="#kelola-pengguna"
                        class="block rounded-lg px-3 py-2 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-900"
                        @click="isMobileMenuOpen = false"
                    >
                        Daftar Pengguna
                    </a>
                    <Link
                        href="/laporkan-masalah"
                        class="block rounded-lg px-3 py-2 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-900"
                        @click="isMobileMenuOpen = false"
                    >
                        Laporan Masalah
                    </Link>
                    <Link
                        href="/"
                        class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-900"
                        @click="isMobileMenuOpen = false"
                    >
                        <ExternalLink class="h-3.5 w-3.5" />
                        <span>Lihat Web Publik</span>
                    </Link>
                </div>
            </div>
        </header>

        <!-- Main Dashboard Container -->
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <!-- Welcome Hero Banner -->
            <div
                class="relative overflow-hidden rounded-3xl border border-[#F5B800]/30 bg-gradient-to-r from-[#1B4D20] via-[#123616] to-[#0c260f] p-6 text-white shadow-xl sm:p-8"
            >
                <div
                    class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center"
                >
                    <div>
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#F5B800]/40 bg-[#F5B800]/15 px-3 py-0.5 text-[10px] font-black uppercase tracking-wider text-[#F5B800]"
                        >
                            <ShieldCheck class="h-3.5 w-3.5" />
                            <span>Akses Tingkat Puncak Terverifikasi</span>
                        </div>
                        <h1
                            class="mt-2 text-2xl font-black tracking-tight text-white sm:text-3xl"
                        >
                            Selamat Datang di Konsol Superadmin KWS
                        </h1>
                        <p
                            class="mt-1 max-w-2xl text-xs text-zinc-200 sm:text-sm"
                        >
                            Anda memiliki kewenangan penuh untuk mengelola
                            master data silsilah, struktur pengurus, audit
                            sistem, dan kredensial akses.
                        </p>
                    </div>

                    <div class="flex flex-shrink-0 items-center gap-2">
                        <Link
                            href="/laporkan-masalah"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-white/20 active:scale-95"
                        >
                            <FileText class="h-3.5 w-3.5 text-[#F5B800]" />
                            <span>Log Laporan</span>
                        </Link>
                    </div>
                </div>

                <!-- Ambient Glow Decoration -->
                <div
                    class="pointer-events-none absolute -bottom-10 -right-10 h-48 w-48 rounded-full bg-[#F5B800]/20 blur-3xl"
                />
            </div>

            <!-- Stats Grid -->
            <div
                id="statistik"
                class="mt-8 grid scroll-mt-24 grid-cols-2 gap-4 sm:grid-cols-4 sm:gap-6"
            >
                <!-- Total Users -->
                <div
                    class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:shadow dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="flex items-center justify-between text-zinc-500 dark:text-zinc-400"
                    >
                        <span class="text-xs font-bold uppercase tracking-wider"
                            >Total Akun</span
                        >
                        <Users
                            class="h-5 w-5 text-[#1B4D20] dark:text-[#52c25e]"
                        />
                    </div>
                    <div
                        class="mt-2 text-3xl font-black text-zinc-900 dark:text-white"
                    >
                        {{ stats.total_users }}
                    </div>
                    <p class="mt-1 text-[11px] text-zinc-500">
                        Semua pengguna terdaftar
                    </p>
                </div>

                <!-- Superadmins -->
                <div
                    class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 shadow-sm transition hover:shadow dark:border-amber-900/40 dark:bg-amber-950/20"
                >
                    <div
                        class="flex items-center justify-between text-amber-800 dark:text-amber-300"
                    >
                        <span class="text-xs font-bold uppercase tracking-wider"
                            >Superadmin</span
                        >
                        <ShieldAlert
                            class="h-5 w-5 text-amber-600 dark:text-amber-400"
                        />
                    </div>
                    <div
                        class="mt-2 text-3xl font-black text-amber-950 dark:text-amber-100"
                    >
                        {{ stats.superadmins }}
                    </div>
                    <p
                        class="mt-1 text-[11px] text-amber-800/80 dark:text-amber-300/80"
                    >
                        Otoritas penuh sistem
                    </p>
                </div>

                <!-- Admins -->
                <div
                    class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-5 shadow-sm transition hover:shadow dark:border-emerald-900/40 dark:bg-emerald-950/20"
                >
                    <div
                        class="flex items-center justify-between text-emerald-800 dark:text-emerald-300"
                    >
                        <span class="text-xs font-bold uppercase tracking-wider"
                            >Admin Pengurus</span
                        >
                        <UserCheck
                            class="h-5 w-5 text-emerald-600 dark:text-emerald-400"
                        />
                    </div>
                    <div
                        class="mt-2 text-3xl font-black text-emerald-950 dark:text-emerald-100"
                    >
                        {{ stats.admins }}
                    </div>
                    <p
                        class="mt-1 text-[11px] text-emerald-800/80 dark:text-emerald-300/80"
                    >
                        Pengelola data wargi
                    </p>
                </div>

                <!-- System Health -->
                <div
                    class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition hover:shadow dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="flex items-center justify-between text-zinc-500 dark:text-zinc-400"
                    >
                        <span class="text-xs font-bold uppercase tracking-wider"
                            >Status Sistem</span
                        >
                        <Activity
                            class="h-5 w-5 text-emerald-600 dark:text-emerald-400"
                        />
                    </div>
                    <div
                        class="mt-2 text-lg font-bold text-zinc-900 dark:text-white"
                    >
                        Laravel {{ stats.laravel_version }}
                    </div>
                    <p class="mt-1 text-[11px] text-zinc-500">
                        PHP {{ stats.php_version }} • Optimal
                    </p>
                </div>
            </div>

            <!-- Recent Users & Management Table -->
            <div
                id="kelola-pengguna"
                class="mt-8 scroll-mt-24 rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900"
            >
                <div
                    class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-800"
                >
                    <div>
                        <h2
                            class="text-base font-bold text-zinc-900 dark:text-white"
                        >
                            Daftar Akun Pengguna Terdaftar
                        </h2>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            Menampilkan akun terbaru beserta tingkatan hak akses
                            sistem.
                        </p>
                    </div>

                    <div
                        class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-3 py-1 text-xs font-semibold text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                    >
                        <Database
                            class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <span>{{ stats.total_users }} Akun Aktif</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead
                            class="border-b border-zinc-200 bg-zinc-50 text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-zinc-400"
                        >
                            <tr>
                                <th class="px-6 py-3">Nama</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Peran (Role)</th>
                                <th class="px-6 py-3">Status Verifikasi</th>
                                <th class="px-6 py-3">Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-zinc-200 dark:divide-zinc-800"
                        >
                            <tr
                                v-for="user in recentUsers"
                                :key="user.id"
                                class="transition hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40"
                            >
                                <td
                                    class="px-6 py-4 font-semibold text-zinc-900 dark:text-white"
                                >
                                    {{ user.name }}
                                </td>
                                <td
                                    class="px-6 py-4 font-mono text-zinc-600 dark:text-zinc-300"
                                >
                                    {{ user.email }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider"
                                        :class="user.role_badge"
                                    >
                                        <Shield
                                            v-if="user.role === 'superadmin'"
                                            class="h-3 w-3"
                                        />
                                        <span>{{ user.role_label }}</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        v-if="user.is_verified"
                                        class="inline-flex items-center gap-1 font-semibold text-emerald-600 dark:text-emerald-400"
                                    >
                                        <CheckCircle2 class="h-3.5 w-3.5" />
                                        <span>Terverifikasi</span>
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 font-semibold text-zinc-400"
                                    >
                                        <AlertCircle class="h-3.5 w-3.5" />
                                        <span>Belum Verifikasi</span>
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-4 text-zinc-500 dark:text-zinc-400"
                                >
                                    {{ user.created_at }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</template>
