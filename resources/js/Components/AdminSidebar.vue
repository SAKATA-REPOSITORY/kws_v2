<script setup lang="ts">
import { Link, router, useForm, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    CheckCircle2,
    Crown,
    ExternalLink,
    Eye,
    EyeOff,
    HelpCircle,
    Image as ImageIcon,
    Info,
    KeyRound,
    Layers,
    LayoutDashboard,
    Lock,
    LogOut,
    Mail,
    MessageSquareQuote,
    PhoneCall,
    RefreshCw,
    Scroll,
    Settings,
    TreeDeciduous,
    User,
    UserCheck,
    Users,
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

// Profile Management Modal State
const isProfileModalOpen = ref(false);
const activeProfileTab = ref<'info' | 'security'>('info');
const profileSuccessMessage = ref('');
const passwordSuccessMessage = ref('');

// Logout Confirmation Modal State
const isLogoutModalOpen = ref(false);
const isLoggingOut = ref(false);

// Password Visibility Toggles
const showCurrentPassword = ref(false);
const showNewPassword = ref(false);
const showConfirmPassword = ref(false);

// Forms
const profileForm = useForm({
    name: '',
    email: '',
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function openProfileModal() {
    profileForm.name = currentUser.value?.name || 'Superadmin KWS';
    profileForm.email = currentUser.value?.email || 'superadmin@kws.id';
    profileForm.clearErrors();
    passwordForm.reset();
    passwordForm.clearErrors();
    profileSuccessMessage.value = '';
    passwordSuccessMessage.value = '';
    showCurrentPassword.value = false;
    showNewPassword.value = false;
    showConfirmPassword.value = false;
    activeProfileTab.value = 'info';
    isProfileModalOpen.value = true;
}

function submitProfile() {
    profileForm.patch(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            profileSuccessMessage.value =
                'Data profil Superadmin berhasil diperbarui!';
            setTimeout(() => {
                profileSuccessMessage.value = '';
            }, 3500);
        },
    });
}

function submitPassword() {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
            passwordSuccessMessage.value =
                'Kata sandi akun Superadmin berhasil diperbarui!';
            setTimeout(() => {
                passwordSuccessMessage.value = '';
            }, 3500);
        },
    });
}

function close() {
    emit('update:modelValue', false);
    emit('close');
}

// Lock body scrolling when profile modal or logout modal is open
watch(
    () => isProfileModalOpen.value || isLogoutModalOpen.value,
    (isOpen) => {
        if (typeof document !== 'undefined') {
            document.body.style.overflow = isOpen ? 'hidden' : '';
        }
    },
);

function handleEscapeKey(e: KeyboardEvent) {
    if (e.key === 'Escape') {
        if (isProfileModalOpen.value) {
            isProfileModalOpen.value = false;
        }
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

function isCurrent(routeName?: string, path?: string): boolean {
    if (props.activeItem) {
        if (routeName && props.activeItem === routeName) return true;
        if (path && props.activeItem === path) return true;
    }
    // Match both /dashboard and /superadmin/dashboard interchangeably
    if (
        routeName === 'superadmin.dashboard' ||
        routeName === 'dashboard' ||
        path === '/superadmin/dashboard' ||
        path === '/dashboard'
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
    if (path && (page.url === path || page.url.startsWith(path))) {
        return true;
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

            <!-- Group 2: Silsilah & Keturunan -->
            <div class="space-y-1">
                <p
                    class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                >
                    Silsilah & Keturunan
                </p>
                <Link
                    :href="route('superadmin.silsilah.index')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.silsilah.index',
                            '/superadmin/silsilah',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <TreeDeciduous
                        class="h-4 w-4"
                        :class="[
                            isCurrent(
                                'superadmin.silsilah.index',
                                '/superadmin/silsilah',
                            )
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-emerald-600',
                        ]"
                    />
                    <span>Pohon Silsilah</span>
                </Link>
                <Link
                    :href="route('superadmin.trah.index')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent('superadmin.trah.index', '/superadmin/trah')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <Users
                        class="h-4 w-4"
                        :class="[
                            isCurrent(
                                'superadmin.trah.index',
                                '/superadmin/trah',
                            )
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-[#F5B800]',
                        ]"
                    />
                    <span>Daftar Cabang Silsilah</span>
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
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.gallery.index',
                            '/superadmin/galeri',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <ImageIcon
                        class="h-4 w-4"
                        :class="[
                            isCurrent(
                                'superadmin.gallery.index',
                                '/superadmin/galeri',
                            )
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-blue-500',
                        ]"
                    />
                    <span>Galeri Kenangan</span>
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
                <Link
                    :href="route('superadmin.about.index')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.about.index',
                            '/superadmin/tentang-kami',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <Info
                        class="h-4 w-4"
                        :class="[
                            isCurrent(
                                'superadmin.about.index',
                                '/superadmin/tentang-kami',
                            )
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-teal-500',
                        ]"
                    />
                    <span>Tentang Kami</span>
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
                    :href="route('superadmin.categories.index')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.categories.index',
                            '/superadmin/kategori',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <Layers
                        class="h-4 w-4"
                        :class="[
                            isCurrent(
                                'superadmin.categories.index',
                                '/superadmin/kategori',
                            )
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-indigo-500',
                        ]"
                    />
                    <span>Kategori & Cabang Silsilah</span>
                </Link>
                <Link
                    :href="route('superadmin.manuscripts.index')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium transition"
                    :class="[
                        isCurrent(
                            'superadmin.manuscripts.index',
                            '/superadmin/naskah',
                        )
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <Scroll
                        class="h-4 w-4"
                        :class="[
                            isCurrent(
                                'superadmin.manuscripts.index',
                                '/superadmin/naskah',
                            )
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-rose-500',
                        ]"
                    />
                    <span>Naskah & Piagam</span>
                </Link>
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
                    <PhoneCall
                        class="h-4 w-4"
                        :class="[
                            isCurrent('superadmin.cms.index', '/superadmin/cms')
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-emerald-500',
                        ]"
                    />
                    <span>Kontak & CMS</span>
                </Link>
            </div>

            <!-- Group 5: Sistem & Keamanan -->
            <div class="space-y-1">
                <p
                    class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                >
                    Sistem & Keamanan
                </p>
                <button
                    type="button"
                    class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    @click="openProfileModal"
                >
                    <UserCheck class="h-4 w-4 text-blue-500" />
                    <span>Profil & Akun</span>
                </button>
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
                <button
                    type="button"
                    class="group flex flex-1 items-center gap-2.5 overflow-hidden rounded-lg p-1 text-left transition hover:bg-zinc-200/60 focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:hover:bg-zinc-700/60 dark:focus:ring-[#F5B800]"
                    title="Kelola Profil & Pengaturan Akun Superadmin"
                    aria-label="Buka Manajemen Profil Superadmin"
                    @click="openProfileModal"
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
                </button>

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
    <!-- MODAL: MANAJEMEN PROFIL & AKUN SUPERADMIN                      -->
    <!-- Teleported to body for unconstrained full-screen centered view -->
    <!-- ============================================================== -->
    <Teleport to="body">
        <div
            v-show="isProfileModalOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-profile-title"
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
                    v-show="isProfileModalOpen"
                    class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                    aria-hidden="true"
                    @click="isProfileModalOpen = false"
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
                        v-show="isProfileModalOpen"
                        class="relative my-8 w-full max-w-lg transform overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <!-- Modal Header -->
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50/50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-2xl border border-[#F5B800]/40 bg-[#1B4D20] text-[#F5B800] shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                >
                                    <Crown class="h-5 w-5" />
                                </div>
                                <div>
                                    <h2
                                        id="modal-profile-title"
                                        class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                    >
                                        Manajemen Profil Superadmin
                                    </h2>
                                    <p
                                        class="text-xs text-zinc-500 dark:text-zinc-400"
                                    >
                                        Pusat kendali akun otoritas & kredensial
                                        sistem KWS
                                    </p>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="rounded-xl p-1.5 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                                aria-label="Tutup Modal"
                                @click="isProfileModalOpen = false"
                            >
                                <X class="h-5 w-5" />
                            </button>
                        </div>

                        <!-- Modal Body Container -->
                        <div class="max-h-[75vh] space-y-6 overflow-y-auto p-6">
                            <!-- Identity Card Preview -->
                            <div
                                class="flex items-center gap-4 rounded-2xl border border-[#1B4D20]/15 bg-gradient-to-r from-emerald-50/50 via-white to-amber-50/30 p-4 dark:border-zinc-700/80 dark:from-zinc-800/80 dark:via-zinc-800/50 dark:to-zinc-800/80"
                            >
                                <div
                                    class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-[#1B4D20] text-lg font-black text-[#F5B800] shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                >
                                    {{ userInitial }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="flex flex-wrap items-center gap-2"
                                    >
                                        <h3
                                            class="truncate text-sm font-extrabold text-zinc-900 dark:text-white"
                                        >
                                            {{ userDisplayName }}
                                        </h3>
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full border border-amber-500/30 bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:border-amber-400/30 dark:bg-amber-950/50 dark:text-amber-300"
                                        >
                                            <Crown class="h-2.5 w-2.5" />
                                            <span>SUPERADMIN</span>
                                        </span>
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full border border-emerald-500/30 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:border-emerald-400/30 dark:bg-emerald-950/50 dark:text-emerald-300"
                                        >
                                            <CheckCircle2 class="h-2.5 w-2.5" />
                                            <span>Terverifikasi</span>
                                        </span>
                                    </div>
                                    <p
                                        class="mt-0.5 truncate text-xs text-zinc-500 dark:text-zinc-400"
                                    >
                                        {{ userEmail }}
                                    </p>
                                </div>
                            </div>

                            <!-- Tab Controls -->
                            <div
                                class="flex items-center rounded-xl border border-zinc-200 bg-zinc-100/80 p-1 dark:border-zinc-800 dark:bg-zinc-800/80"
                            >
                                <button
                                    type="button"
                                    class="flex-1 rounded-lg py-2 text-xs font-bold transition"
                                    :class="[
                                        activeProfileTab === 'info'
                                            ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-[#F5B800]'
                                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-200',
                                    ]"
                                    @click="activeProfileTab = 'info'"
                                >
                                    Informasi Akun
                                </button>
                                <button
                                    type="button"
                                    class="flex-1 rounded-lg py-2 text-xs font-bold transition"
                                    :class="[
                                        activeProfileTab === 'security'
                                            ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-[#F5B800]'
                                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-200',
                                    ]"
                                    @click="activeProfileTab = 'security'"
                                >
                                    Keamanan & Sandi
                                </button>
                            </div>

                            <!-- TAB 1: INFORMASI AKUN (PROFILE FORM) -->
                            <div v-show="activeProfileTab === 'info'">
                                <!-- Success Alert -->
                                <div
                                    v-if="profileSuccessMessage"
                                    class="mb-4 flex items-center gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 p-3 text-xs font-semibold text-emerald-800 dark:border-emerald-500/40 dark:bg-emerald-950/50 dark:text-emerald-300"
                                >
                                    <CheckCircle2
                                        class="h-4 w-4 flex-shrink-0"
                                    />
                                    <span>{{ profileSuccessMessage }}</span>
                                </div>

                                <form
                                    @submit.prevent="submitProfile"
                                    class="space-y-4"
                                >
                                    <!-- Name Input -->
                                    <div>
                                        <label
                                            for="superadmin_profile_name"
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Nama Lengkap Superadmin
                                        </label>
                                        <div class="relative mt-1.5">
                                            <User
                                                class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                                            />
                                            <input
                                                id="superadmin_profile_name"
                                                v-model="profileForm.name"
                                                type="text"
                                                required
                                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-3 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                placeholder="Nama lengkap"
                                            />
                                        </div>
                                        <p
                                            v-if="profileForm.errors.name"
                                            class="mt-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400"
                                        >
                                            {{ profileForm.errors.name }}
                                        </p>
                                    </div>

                                    <!-- Email Input -->
                                    <div>
                                        <label
                                            for="superadmin_profile_email"
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Alamat Email Resmi
                                        </label>
                                        <div class="relative mt-1.5">
                                            <Mail
                                                class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                                            />
                                            <input
                                                id="superadmin_profile_email"
                                                v-model="profileForm.email"
                                                type="email"
                                                required
                                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-3 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                placeholder="email@kws.id"
                                            />
                                        </div>
                                        <p
                                            v-if="profileForm.errors.email"
                                            class="mt-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400"
                                        >
                                            {{ profileForm.errors.email }}
                                        </p>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="flex justify-end pt-2">
                                        <button
                                            type="submit"
                                            :disabled="profileForm.processing"
                                            class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720]"
                                        >
                                            <RefreshCw
                                                v-if="profileForm.processing"
                                                class="h-3.5 w-3.5 animate-spin"
                                            />
                                            <span>Simpan Perubahan Profil</span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- TAB 2: KEAMANAN & KATA SANDI (PASSWORD FORM) -->
                            <div v-show="activeProfileTab === 'security'">
                                <!-- Success Alert -->
                                <div
                                    v-if="passwordSuccessMessage"
                                    class="mb-4 flex items-center gap-2 rounded-xl border border-emerald-500/30 bg-emerald-50 p-3 text-xs font-semibold text-emerald-800 dark:border-emerald-500/40 dark:bg-emerald-950/50 dark:text-emerald-300"
                                >
                                    <CheckCircle2
                                        class="h-4 w-4 flex-shrink-0"
                                    />
                                    <span>{{ passwordSuccessMessage }}</span>
                                </div>

                                <form
                                    @submit.prevent="submitPassword"
                                    class="space-y-4"
                                >
                                    <!-- Current Password -->
                                    <div>
                                        <label
                                            for="superadmin_current_password"
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Kata Sandi Saat Ini
                                        </label>
                                        <div class="relative mt-1.5">
                                            <Lock
                                                class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                                            />
                                            <input
                                                id="superadmin_current_password"
                                                v-model="
                                                    passwordForm.current_password
                                                "
                                                :type="
                                                    showCurrentPassword
                                                        ? 'text'
                                                        : 'password'
                                                "
                                                required
                                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-10 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                placeholder="••••••••"
                                            />
                                            <button
                                                type="button"
                                                class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                                                @click="
                                                    showCurrentPassword =
                                                        !showCurrentPassword
                                                "
                                            >
                                                <EyeOff
                                                    v-if="showCurrentPassword"
                                                    class="h-4 w-4"
                                                />
                                                <Eye v-else class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <p
                                            v-if="
                                                passwordForm.errors
                                                    .current_password
                                            "
                                            class="mt-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400"
                                        >
                                            {{
                                                passwordForm.errors
                                                    .current_password
                                            }}
                                        </p>
                                    </div>

                                    <!-- New Password -->
                                    <div>
                                        <label
                                            for="superadmin_new_password"
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Kata Sandi Baru
                                        </label>
                                        <div class="relative mt-1.5">
                                            <KeyRound
                                                class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                                            />
                                            <input
                                                id="superadmin_new_password"
                                                v-model="passwordForm.password"
                                                :type="
                                                    showNewPassword
                                                        ? 'text'
                                                        : 'password'
                                                "
                                                required
                                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-10 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                placeholder="Minimal 8 karakter"
                                            />
                                            <button
                                                type="button"
                                                class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                                                @click="
                                                    showNewPassword =
                                                        !showNewPassword
                                                "
                                            >
                                                <EyeOff
                                                    v-if="showNewPassword"
                                                    class="h-4 w-4"
                                                />
                                                <Eye v-else class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <p
                                            v-if="passwordForm.errors.password"
                                            class="mt-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400"
                                        >
                                            {{ passwordForm.errors.password }}
                                        </p>
                                    </div>

                                    <!-- Confirm New Password -->
                                    <div>
                                        <label
                                            for="superadmin_confirm_password"
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Konfirmasi Kata Sandi Baru
                                        </label>
                                        <div class="relative mt-1.5">
                                            <KeyRound
                                                class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                                            />
                                            <input
                                                id="superadmin_confirm_password"
                                                v-model="
                                                    passwordForm.password_confirmation
                                                "
                                                :type="
                                                    showConfirmPassword
                                                        ? 'text'
                                                        : 'password'
                                                "
                                                required
                                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-10 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                placeholder="Ulangi kata sandi baru"
                                            />
                                            <button
                                                type="button"
                                                class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                                                @click="
                                                    showConfirmPassword =
                                                        !showConfirmPassword
                                                "
                                            >
                                                <EyeOff
                                                    v-if="showConfirmPassword"
                                                    class="h-4 w-4"
                                                />
                                                <Eye v-else class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <p
                                            v-if="
                                                passwordForm.errors
                                                    .password_confirmation
                                            "
                                            class="mt-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400"
                                        >
                                            {{
                                                passwordForm.errors
                                                    .password_confirmation
                                            }}
                                        </p>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="flex justify-end pt-2">
                                        <button
                                            type="submit"
                                            :disabled="passwordForm.processing"
                                            class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720]"
                                        >
                                            <RefreshCw
                                                v-if="passwordForm.processing"
                                                class="h-3.5 w-3.5 animate-spin"
                                            />
                                            <span>Perbarui Kata Sandi</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div
                            class="flex items-center justify-between border-t border-zinc-100 bg-zinc-50/50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <Link
                                :href="route('profile.edit')"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-600 transition hover:text-[#1B4D20] dark:text-zinc-400 dark:hover:text-[#F5B800]"
                                @click="isProfileModalOpen = false"
                            >
                                <span>Buka Halaman Profil Penuh</span>
                                <ExternalLink class="h-3.5 w-3.5" />
                            </Link>

                            <button
                                type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                @click="isProfileModalOpen = false"
                            >
                                Tutup
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </div>
    </Teleport>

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
