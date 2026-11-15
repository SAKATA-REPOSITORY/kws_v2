<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    Globe,
    HelpCircle,
    Image as ImageIcon,
    LayoutDashboard,
    LogOut,
    MessageSquareQuote,
    RefreshCw,
    Settings,
    UserCheck,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

interface UserData {
    id?: number;
    name?: string;
    email?: string;
    role?: string;
}

const props = withDefaults(
    defineProps<{
        modelValue?: boolean;
        user?: UserData | null;
        pendingTestimonials?: number;
        activeItem?: string;
    }>(),
    {
        modelValue: false,
        user: null,
        pendingTestimonials: 19,
        activeItem: '',
    },
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: boolean): void;
    (e: 'close'): void;
}>();

const page = usePage();

const currentUser = computed(() => {
    if (props.user) {
        return props.user;
    }
    return (page.props.auth as any)?.user || null;
});

const userDisplayName = computed(() => {
    return currentUser.value?.name || 'Superadmin KWS';
});

const userHandle = computed(() => {
    if (currentUser.value?.role) {
        return `@${currentUser.value.role}`;
    }
    return '@superadmin';
});

const userEmail = computed(() => {
    return currentUser.value?.email || 'superadmin@kws.id';
});

const userInitial = computed(() => {
    return (userDisplayName.value.charAt(0) || 'S').toUpperCase();
});

const pendingTestimonialsCount = computed(() => {
    return (
        (page.props.cmsCounts as any)?.pendingTestimonials ??
        props.pendingTestimonials ??
        0
    );
});

const openIssuesCount = computed(() => {
    return (page.props.cmsCounts as any)?.openIssues ?? 0;
});

const pendingGalleryCount = computed(() => {
    return (page.props.cmsCounts as any)?.pendingGallery ?? 0;
});

// Logout Confirmation Modal State
const isLogoutModalOpen = ref(false);
const isLoggingOut = ref(false);

function close() {
    emit('update:modelValue', false);
    emit('close');
}

// Lock body scrolling when logout modal is open
watch(
    () => isLogoutModalOpen.value,
    (isOpen) => {
        if (typeof document !== 'undefined') {
            document.body.style.overflow = isOpen ? 'hidden' : '';
        }
    },
);

function handleEscapeKey(e: KeyboardEvent) {
    if (e.key === 'Escape') {
        if (isLogoutModalOpen.value && !isLoggingOut.value) {
            isLogoutModalOpen.value = false;
        }
    }
}

onMounted(() => {
    window.addEventListener('keydown', handleEscapeKey);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleEscapeKey);
    if (typeof document !== 'undefined') {
        document.body.style.overflow = '';
    }
});

function handleLinkClick() {
    // Auto-close on mobile upon navigation
    if (window.innerWidth < 1024) {
        close();
    }
}

function isCurrent(
    routeName?: string,
    ...paths: (string | undefined)[]
): boolean {
    if (props.activeItem) {
        if (routeName && props.activeItem === routeName) return true;
        for (const p of paths) {
            if (p && props.activeItem === p) return true;
        }
    }
    // Match both /dashboard and /superadmin/dashboard interchangeably
    if (
        routeName === 'superadmin.dashboard' ||
        routeName === 'dashboard' ||
        paths.includes('/superadmin/dashboard') ||
        paths.includes('/dashboard')
    ) {
        try {
            if (
                typeof route === 'function' &&
                (route().current('dashboard') ||
                    route().current('superadmin.dashboard'))
            ) {
                return true;
            }
        } catch {
            // ignore
        }
        if (
            page.url === '/dashboard' ||
            page.url.startsWith('/dashboard') ||
            page.url === '/superadmin/dashboard' ||
            page.url.startsWith('/superadmin/dashboard')
        ) {
            return true;
        }
    }
    if (routeName) {
        try {
            if (typeof route === 'function' && route().current(routeName)) {
                return true;
            }
        } catch {
            // ignore
        }
    }
    for (const p of paths) {
        if (p && (page.url === p || page.url.startsWith(p))) {
            return true;
        }
    }
    return false;
}

function openLogoutModal() {
    isLogoutModalOpen.value = true;
}

function cancelLogout() {
    if (isLoggingOut.value) return;
    isLogoutModalOpen.value = false;
}

function executeLogout() {
    if (isLoggingOut.value) return;
    isLoggingOut.value = true;
    try {
        if (typeof route === 'function' && route().has('superadmin.logout')) {
            router.post(
                route('superadmin.logout'),
                {},
                {
                    onFinish: () => {
                        isLoggingOut.value = false;
                        isLogoutModalOpen.value = false;
                    },
                },
            );
            return;
        }
    } catch {
        // fallback to standard logout
    }
    router.post(
        route('logout'),
        {},
        {
            onFinish: () => {
                isLoggingOut.value = false;
                isLogoutModalOpen.value = false;
            },
        },
    );
}
</script>

<template>
    <!-- Mobile Backdrop Overlay -->
    <Transition
        enter-active-class="transition-opacity duration-300 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-200 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="modelValue"
            class="backdrop-blur-xs fixed inset-0 z-40 bg-black/50 lg:hidden"
            aria-hidden="true"
            @click="close"
        />
    </Transition>

    <!-- Fixed Full-Height Sidebar Component -->
    <aside
        class="fixed inset-y-0 left-0 z-40 flex h-screen w-64 flex-col border-r border-zinc-200/90 bg-white transition-transform duration-300 dark:border-zinc-800 dark:bg-zinc-900 lg:translate-x-0"
        :class="modelValue ? 'translate-x-0 shadow-2xl' : '-translate-x-full'"
        aria-label="Admin Navigation Sidebar"
    >
        <!-- Sidebar Header: Brand Logo & Title (Non-clickable, pure identity) -->
        <div
            class="flex h-20 flex-shrink-0 items-center justify-between border-b border-zinc-100 px-5 pb-2 pt-3 dark:border-zinc-800"
        >
            <div class="flex select-none items-center gap-3">
                <img
                    src="/images/logo-kws.png?v=3"
                    alt="Logo KWS"
                    class="h-10 w-10 object-contain"
                />
                <div>
                    <div class="flex items-center gap-1.5">
                        <span
                            class="text-sm font-black tracking-tight text-zinc-900 dark:text-white"
                        >
                            KWS ADMIN
                        </span>
                    </div>
                    <span
                        class="text-[9px] font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                    >
                        CMS PANEL OTORITAS
                    </span>
                </div>
            </div>

            <!-- Mobile Close Button -->
            <button
                type="button"
                class="rounded-lg p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200 lg:hidden"
                aria-label="Tutup Menu Navigasi"
                @click="close"
            >
                <X class="h-4 w-4" />
            </button>
        </div>

        <!-- Sidebar Navigation Links Scrollable Area -->
        <div class="sidebar-scroll flex-1 space-y-6 overflow-y-auto px-3 py-4">
            <!-- Group 1: Dashboard Primary -->
            <div class="space-y-1">
                <Link
                    :href="route('dashboard')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold transition"
                    :class="[
                        isCurrent(
                            'superadmin.dashboard',
                            '/superadmin/dashboard',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <LayoutDashboard
                        class="h-4 w-4"
                        :class="[
                            isCurrent(
                                'superadmin.dashboard',
                                '/superadmin/dashboard',
                            )
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-zinc-500 dark:text-zinc-400',
                        ]"
                    />
                    <span>Dashboard</span>
                </Link>
            </div>

            <!-- Group 3: Manajemen Konten -->
            <div class="space-y-1">
                <p
                    class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                >
                    Manajemen Konten
                </p>
                <Link
                    :href="route('superadmin.gallery.index')"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.gallery.index',
                            '/superadmin/gallery',
                            '/superadmin/galeri',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <div class="flex items-center gap-2.5">
                        <ImageIcon
                            class="h-4 w-4"
                            :class="[
                                isCurrent(
                                    'superadmin.gallery.index',
                                    '/superadmin/gallery',
                                    '/superadmin/galeri',
                                )
                                    ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                    : 'text-blue-500',
                            ]"
                        />
                        <span>Galeri Kenangan</span>
                    </div>
                    <span
                        v-if="pendingGalleryCount > 0"
                        class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300"
                    >
                        {{ pendingGalleryCount }}
                    </span>
                </Link>
                <Link
                    :href="route('superadmin.testimonials.index')"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.testimonials.index',
                            '/superadmin/testimoni',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <div class="flex items-center gap-3">
                        <MessageSquareQuote
                            class="h-4 w-4"
                            :class="[
                                isCurrent(
                                    'superadmin.testimonials.index',
                                    '/superadmin/testimoni',
                                )
                                    ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                    : 'text-amber-500',
                            ]"
                        />
                        <span>Ulasan Testimoni</span>
                    </div>
                    <span
                        v-if="pendingTestimonialsCount > 0"
                        class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300"
                    >
                        {{ pendingTestimonialsCount }}
                    </span>
                </Link>
                <Link
                    :href="route('superadmin.faq.index')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent('superadmin.faq.index', '/superadmin/faq')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <HelpCircle
                        class="h-4 w-4"
                        :class="[
                            isCurrent('superadmin.faq.index', '/superadmin/faq')
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-purple-500',
                        ]"
                    />
                    <span>Tanya Jawab (FAQ)</span>
                </Link>
            </div>

            <!-- Group 4: Pengaturan & Master -->
            <div class="space-y-1">
                <p
                    class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                >
                    Pengaturan
                </p>
                <Link
                    :href="route('superadmin.cms.index')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent('superadmin.cms.index', '/superadmin/cms')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <Globe
                        class="h-4 w-4"
                        :class="[
                            isCurrent('superadmin.cms.index', '/superadmin/cms')
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-emerald-500',
                        ]"
                    />
                    <span>Live Edit</span>
                </Link>
            </div>

            <!-- Group 5: Sistem & Keamanan -->
            <div class="space-y-1">
                <p
                    class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                >
                    Sistem & Keamanan
                </p>
                <Link
                    :href="route('profile.edit')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent('profile.edit', '/profile')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <UserCheck
                        class="h-4 w-4"
                        :class="[
                            isCurrent('profile.edit', '/profile')
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-blue-500',
                        ]"
                    />
                    <span>Profil & Akun</span>
                </Link>
                <Link
                    :href="route('superadmin.reports.index')"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.reports.index',
                            '/superadmin/laporan',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <div class="flex items-center gap-3">
                        <AlertCircle
                            class="h-4 w-4"
                            :class="[
                                isCurrent(
                                    'superadmin.reports.index',
                                    '/superadmin/laporan',
                                )
                                    ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                    : 'text-rose-500',
                            ]"
                        />
                        <span>Log Aktivitas & Masalah</span>
                    </div>
                    <span
                        v-if="openIssuesCount > 0"
                        class="rounded-full bg-rose-500/15 px-2 py-0.5 text-[10px] font-bold text-rose-700 dark:text-rose-300"
                    >
                        {{ openIssuesCount }}
                    </span>
                </Link>
            </div>
        </div>

        <!-- Sidebar Footer: Superadmin User Profile (Clickable for Profile Management) -->
        <div
            class="flex-shrink-0 border-t border-zinc-100 p-3 dark:border-zinc-800"
        >
            <div
                class="flex items-center justify-between rounded-xl bg-zinc-50 p-2.5 transition-colors dark:bg-zinc-800/60"
            >
                <!-- Clickable Profile Trigger -->
                <Link
                    :href="route('profile.edit')"
                    class="group flex flex-1 items-center gap-2.5 overflow-hidden rounded-lg p-1 text-left transition hover:bg-zinc-200/60 focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:hover:bg-zinc-700/60 dark:focus:ring-[#F5B800]"
                    :class="[
                        isCurrent('profile.edit', '/profile')
                            ? 'bg-zinc-200/80 dark:bg-zinc-700/80'
                            : '',
                    ]"
                    title="Kelola Profil & Pengaturan Akun Superadmin"
                    aria-label="Buka Halaman Profil Superadmin"
                    @click="handleLinkClick"
                >
                    <div
                        class="shadow-xs flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-[#1B4D20] text-xs font-black text-[#F5B800] transition group-hover:scale-105 group-hover:shadow-md dark:bg-[#F5B800] dark:text-[#1B4D20]"
                    >
                        {{ userInitial }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1">
                            <p
                                class="truncate text-xs font-bold text-zinc-900 transition group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                            >
                                {{ userDisplayName }}
                            </p>
                            <Settings
                                class="h-3 w-3 flex-shrink-0 text-zinc-400 opacity-0 transition-opacity group-hover:opacity-100"
                            />
                        </div>
                        <p
                            class="truncate text-[10px] text-zinc-400 dark:text-zinc-500"
                        >
                            {{ userHandle }} • Kelola Profil
                        </p>
                    </div>
                </Link>

                <!-- Logout Button -->
                <button
                    type="button"
                    class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                    title="Keluar Sesi"
                    aria-label="Keluar Sesi"
                    @click="openLogoutModal"
                >
                    <LogOut class="h-4 w-4" />
                </button>
            </div>
        </div>
    </aside>

    <!-- ============================================================== -->
    <!-- MODAL: KONFIRMASI KELUAR SESI (LOGOUT CONFIRMATION POPUP)     -->
    <!-- Teleported to body for unconstrained full-screen centered view -->
    <!-- ============================================================== -->
    <Teleport to="body">
        <div
            v-show="isLogoutModalOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-logout-title"
        >
            <!-- Backdrop: Pure Opacity Transition (Never scaled, no visible box borders) -->
            <Transition
                enter-active-class="ease-out duration-300"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="ease-in duration-200"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-show="isLogoutModalOpen"
                    class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                    aria-hidden="true"
                    @click="cancelLogout"
                />
            </Transition>

            <!-- Centered Modal Dialog Card Wrapper -->
            <div class="flex min-h-full items-center justify-center p-4 sm:p-6">
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0 translate-y-4 scale-95"
                    enter-to-class="opacity-100 translate-y-0 scale-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100 translate-y-0 scale-100"
                    leave-to-class="opacity-0 translate-y-4 scale-95"
                >
                    <div
                        v-show="isLogoutModalOpen"
                        class="relative my-8 w-full max-w-md transform overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 text-center shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <!-- Close button top-right -->
                        <button
                            type="button"
                            :disabled="isLoggingOut"
                            class="absolute right-4 top-4 rounded-xl p-1.5 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-40 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            aria-label="Tutup Dialog Konfirmasi"
                            @click="cancelLogout"
                        >
                            <X class="h-5 w-5" />
                        </button>

                        <!-- Icon Badge -->
                        <div
                            class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-rose-200 bg-rose-50 text-rose-600 shadow-sm dark:border-rose-900/50 dark:bg-rose-950/40 dark:text-rose-400"
                        >
                            <LogOut class="h-7 w-7" />
                        </div>

                        <!-- Title & Description -->
                        <h3
                            id="modal-logout-title"
                            class="mt-4 text-base font-black tracking-tight text-zinc-900 dark:text-white"
                        >
                            Konfirmasi Keluar Sesi?
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400"
                        >
                            Apakah Anda yakin ingin keluar dari konsol
                            Superadmin? Seluruh sesi otentikasi akan diakhiri
                            demi menjaga keamanan data silsilah dan kredensial
                            akun Anda.
                        </p>

                        <!-- Active Account Identity Preview -->
                        <div
                            class="mt-5 flex items-center gap-3 rounded-2xl border border-zinc-200/80 bg-zinc-50/80 p-3 text-left dark:border-zinc-800 dark:bg-zinc-800/50"
                        >
                            <div
                                class="shadow-xs flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20] text-xs font-black text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                {{ userInitial }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <p
                                        class="truncate text-xs font-bold text-zinc-900 dark:text-white"
                                    >
                                        {{ userDisplayName }}
                                    </p>
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-[9px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"
                                    >
                                        Sesi Aktif
                                    </span>
                                </div>
                                <p
                                    class="truncate text-[11px] text-zinc-400 dark:text-zinc-500"
                                >
                                    {{ userEmail }}
                                </p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-6 flex items-center gap-3">
                            <button
                                type="button"
                                :disabled="isLoggingOut"
                                class="flex-1 rounded-xl border border-zinc-200 bg-white py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 disabled:opacity-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                @click="cancelLogout"
                            >
                                Batal
                            </button>
                            <button
                                type="button"
                                :disabled="isLoggingOut"
                                class="shadow-xs active:scale-98 inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-rose-600 py-2.5 text-xs font-bold text-white transition hover:bg-rose-700 disabled:opacity-50 dark:bg-rose-600 dark:hover:bg-rose-500"
                                @click="executeLogout"
                            >
                                <RefreshCw
                                    v-if="isLoggingOut"
                                    class="h-3.5 w-3.5 animate-spin"
                                />
                                <span>{{
                                    isLoggingOut
                                        ? 'Mengakhiri Sesi...'
                                        : 'Ya, Keluar Sesi'
                                }}</span>
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
.sidebar-scroll {
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.3) transparent;
}

.sidebar-scroll::-webkit-scrollbar {
    width: 4px;
}

.sidebar-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: rgba(156, 163, 175, 0.3);
    border-radius: 9999px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background: rgba(156, 163, 175, 0.6);
}
</style>
