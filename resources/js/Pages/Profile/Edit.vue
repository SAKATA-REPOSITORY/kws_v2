<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import LanguageSelector from '@/Components/LanguageSelector.vue';
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Calendar,
    CheckCircle2,
    Crown,
    ExternalLink,
    Landmark,
    Menu,
    Shield,
    ShieldCheck,
    Sparkles,
    User,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';

defineProps<{
    mustVerifyEmail?: boolean;
    status?: string;
}>();

const page = usePage();
const currentUser = computed(() => (page.props.auth as any)?.user || null);

const isMobileSidebarOpen = ref(false);

const userDisplayName = computed(() => {
    return currentUser.value?.name || 'Superadmin KWS';
});

const userRole = computed(() => {
    return currentUser.value?.role || 'superadmin';
});

const isSuperadmin = computed(() => {
    return userRole.value === 'superadmin';
});

const userInitial = computed(() => {
    return (userDisplayName.value.charAt(0) || 'S').toUpperCase();
});

const userEmail = computed(() => {
    return currentUser.value?.email || 'superadmin@kws.id';
});

const joinedDate = computed(() => {
    if (currentUser.value?.created_at) {
        try {
            return new Date(currentUser.value.created_at).toLocaleDateString(
                'id-ID',
                {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                },
            );
        } catch {
            return '08 Nov 2026';
        }
    }
    return '08 Nov 2026';
});
</script>

<template>
    <Head title="Manajemen Profil & Akun - Superadmin KWS" />

    <div
        class="flex min-h-screen bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 dark:bg-zinc-950 dark:text-zinc-100"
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
        <!-- ============================================================== -->
        <!-- LEFT SIDEBAR: Global Fixed Admin Sidebar                       -->
        <!-- ============================================================== -->
        <AdminSidebar active-item="profile.edit" v-model="isMobileSidebarOpen" />

        <!-- ============================================================== -->
        <!-- MAIN CONTENT WORKSPACE (Offset by lg:pl-64 for fixed sidebar)  -->
        <!-- ============================================================== -->
        <div class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64">
            <!-- Top Workspace Header -->
            <header
                class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-zinc-200/80 bg-white/90 px-4 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/90 sm:px-6 lg:px-8"
            >
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <button
                        type="button"
                        class="rounded-lg p-2 text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800 lg:hidden"
                        aria-label="Buka Menu Navigasi"
                        @click="isMobileSidebarOpen = true"
                    >
                        <Menu class="h-5 w-5" />
                    </button>

                    <div>
                        <!-- Breadcrumb -->
                        <div
                            class="flex items-center gap-1.5 text-[11px] font-semibold text-zinc-400 dark:text-zinc-500"
                        >
                            <Link
                                :href="route('superadmin.dashboard')"
                                class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                            >
                                Dashboard
                            </Link>
                            <span>/</span>
                            <span class="text-zinc-700 dark:text-zinc-300">
                                Profil & Keamanan
                            </span>
                        </div>
                        <h1
                            class="text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                        >
                            Manajemen Profil & Akun
                        </h1>
                    </div>
                </div>

                <!-- Right Header Actions: Verification Badge, Language, Theme Toggle -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Status Badge -->
                    <span
                        class="hidden items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-950/40 dark:text-emerald-300 sm:inline-flex"
                    >
                        <ShieldCheck class="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400" />
                        <span>Sesi Terotentikasi</span>
                    </span>

                    <LanguageSelector />
                    <ThemeToggle />
                </div>
            </header>

            <!-- Main Scrollable Content Body -->
            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Content Section Wrapper (Pushes sticky footer down) -->
                <div class="flex-1 space-y-8">
                    <!-- ========================================================== -->
                    <!-- HERO PROFILE IDENTITY CARD                                 -->
                    <!-- ========================================================== -->
                <div
                    class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                >
                    <div
                        class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between"
                    >
                        <!-- Left: Avatar & User Identity -->
                        <div class="flex items-center gap-4 sm:gap-6">
                            <div
                                class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-3xl border-2 border-[#F5B800]/50 bg-[#1B4D20] text-2xl font-black text-[#F5B800] shadow-md dark:border-[#1B4D20]/50 dark:bg-[#F5B800] dark:text-[#1B4D20] sm:h-20 sm:w-20 sm:text-3xl"
                            >
                                {{ userInitial }}
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2
                                        class="text-xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-2xl"
                                    >
                                        {{ userDisplayName }}
                                    </h2>
                                    <span
                                        v-if="isSuperadmin"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-50 px-2.5 py-0.5 text-[11px] font-black uppercase tracking-wider text-amber-800 dark:border-amber-400/30 dark:bg-amber-950/50 dark:text-amber-300"
                                    >
                                        <Crown class="h-3 w-3 text-amber-600 dark:text-amber-400" />
                                        <span>SUPERADMIN</span>
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-black uppercase tracking-wider text-emerald-800 dark:border-emerald-400/30 dark:bg-emerald-950/50 dark:text-emerald-300"
                                    >
                                        <Shield class="h-3 w-3 text-emerald-600 dark:text-emerald-400" />
                                        <span>ADMIN PENGURUS</span>
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border border-emerald-500/20 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300"
                                    >
                                        <CheckCircle2 class="h-3 w-3" />
                                        <span>Terverifikasi</span>
                                    </span>
                                </div>

                                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm">
                                    {{ userEmail }}
                                </p>

                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                                >
                                    Pemegang otoritas sistem portal digital Kumpulan Wargi Sukapura (KWS).
                                </p>
                            </div>
                        </div>

                        <!-- Right: Quick Portal Link -->
                        <div class="flex items-center gap-3 sm:shrink-0">
                            <Link
                                :href="route('superadmin.dashboard')"
                                class="inline-flex items-center gap-2 rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs font-bold text-zinc-700 shadow-2xs transition hover:bg-zinc-100 hover:text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            >
                                <span>Kembali ke Dashboard</span>
                                <ExternalLink class="h-3.5 w-3.5" />
                            </Link>
                        </div>
                    </div>

                    <!-- Metadata Highlights at Bottom of Hero Card -->
                    <div
                        class="mt-6 grid grid-cols-2 gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-400 sm:grid-cols-3"
                    >
                        <div class="flex items-center gap-2.5">
                            <Landmark
                                class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                            <div>
                                <div class="font-bold text-zinc-900 dark:text-white">
                                    KWS Otoritas
                                </div>
                                <div class="text-[11px] text-zinc-400">
                                    Sukapura (1920)
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <Sparkles
                                class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                            <div>
                                <div class="font-bold text-zinc-900 dark:text-white">
                                    Hak Akses Sistem
                                </div>
                                <div class="text-[11px] text-zinc-400">
                                    Otoritas Penuh CMS
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <Calendar
                                class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                            <div>
                                <div class="font-bold text-zinc-900 dark:text-white">
                                    Tanggal Terdaftar
                                </div>
                                <div class="text-[11px] text-zinc-400">
                                    {{ joinedDate }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================================== -->
                <!-- FORMS SECTIONS: PROFILE INFORMATION & PASSWORD UPDATE      -->
                <!-- ========================================================== -->
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <!-- Form 1: Informasi Profil -->
                    <div
                        class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                    >
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                        />
                    </div>

                    <!-- Form 2: Pembaruan Kata Sandi -->
                    <div
                        class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                    >
                        <UpdatePasswordForm />
                    </div>
                </div>

                <!-- ========================================================== -->
                <!-- DANGER ZONE: HAPUS AKUN                                    -->
                <!-- ========================================================== -->
                <div
                    class="rounded-3xl border border-rose-200/80 bg-white p-6 shadow-sm dark:border-rose-950/60 dark:bg-zinc-900/90 sm:p-8"
                >
                    <DeleteUserForm />
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- FOOTER COPYRIGHT (Centered at bottom)                      -->
            <!-- ========================================================== -->
            <AdminFooter />
        </main>
        </div>
    </div>
</template>
