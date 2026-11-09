<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    HelpCircle,
    Image as ImageIcon,
    Info,
    Layers,
    LayoutDashboard,
    LogOut,
    MessageSquareQuote,
    PhoneCall,
    Scroll,
    TreeDeciduous,
    UserCheck,
    Users,
    X,
} from 'lucide-vue-next';
import { computed } from 'vue';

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

const userInitial = computed(() => {
    return (userDisplayName.value.charAt(0) || 'S').toUpperCase();
});

function close() {
    emit('update:modelValue', false);
    emit('close');
}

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
    if (routeName) {
        try {
            if (typeof route === 'function' && route().current(routeName)) {
                return true;
            }
        } catch {
            // ignore
        }
    }
    if (path && page.url === path) {
        return true;
    }
    return false;
}

function logout() {
    try {
        if (typeof route === 'function' && route().has('superadmin.logout')) {
            router.post(route('superadmin.logout'));
            return;
        }
    } catch {
        // fallback to standard logout
    }
    router.post(route('logout'));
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
            class="fixed inset-0 z-40 bg-black/50 backdrop-blur-xs lg:hidden"
            aria-hidden="true"
            @click="close"
        />
    </Transition>

    <!-- Fixed Full-Height Sidebar Component -->
    <aside
        class="fixed inset-y-0 left-0 z-40 flex h-screen w-64 flex-col border-r border-zinc-200/90 bg-white transition-transform duration-300 dark:border-zinc-800 dark:bg-zinc-900 lg:translate-x-0"
        :class="
            modelValue
                ? 'translate-x-0 shadow-2xl'
                : '-translate-x-full'
        "
        aria-label="Admin Navigation Sidebar"
    >
        <!-- Sidebar Header: Brand Logo & Title (Non-clickable, pure identity) -->
        <div
            class="flex h-20 flex-shrink-0 items-center justify-between border-b border-zinc-100 px-5 pb-2 pt-3 dark:border-zinc-800"
        >
            <div class="flex select-none items-center gap-3">
                <div
                    class="shadow-xs flex h-10 w-10 items-center justify-center rounded-xl border border-[#F5B800]/30 bg-[#1B4D20]/10 p-1.5 dark:bg-[#1B4D20]/30"
                >
                    <img
                        src="/images/logo-kws.png?v=3"
                        alt="Logo KWS"
                        class="h-full w-full object-contain"
                    />
                </div>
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
                    :href="route('superadmin.dashboard')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-xs font-semibold transition"
                    :class="[
                        isCurrent('superadmin.dashboard', '/superadmin/dashboard')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                    ]"
                    @click="handleLinkClick"
                >
                    <LayoutDashboard
                        class="h-4 w-4"
                        :class="[
                            isCurrent('superadmin.dashboard', '/superadmin/dashboard')
                                ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                : 'text-zinc-500 dark:text-zinc-400',
                        ]"
                    />
                    <span>Dashboard</span>
                </Link>
            </div>

            <!-- Group 2: Silsilah & Trah -->
            <div class="space-y-1">
                <p
                    class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                >
                    Silsilah & Trah
                </p>
                <Link
                    href="/#silsilah"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    @click="handleLinkClick"
                >
                    <TreeDeciduous class="h-4 w-4 text-emerald-600" />
                    <span>Pohon Silsilah</span>
                </Link>
                <a
                    href="#kelola-pengguna"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    @click="handleLinkClick"
                >
                    <Users class="h-4 w-4 text-[#F5B800]" />
                    <span>Daftar Trah Wargi</span>
                </a>
            </div>

            <!-- Group 3: Manajemen Konten -->
            <div class="space-y-1">
                <p
                    class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                >
                    Manajemen Konten
                </p>
                <Link
                    :href="route('gallery')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    :class="[
                        isCurrent('gallery', '/galeri')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : '',
                    ]"
                    @click="handleLinkClick"
                >
                    <ImageIcon class="h-4 w-4 text-blue-500" />
                    <span>Galeri Kenangan</span>
                </Link>
                <a
                    href="#testimoni"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    @click="handleLinkClick"
                >
                    <div class="flex items-center gap-3">
                        <MessageSquareQuote class="h-4 w-4 text-amber-500" />
                        <span>Ulasan Testimoni</span>
                    </div>
                    <span
                        v-if="pendingTestimonials > 0"
                        class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300"
                    >
                        {{ pendingTestimonials }}
                    </span>
                </a>
                <Link
                    :href="route('faq')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    :class="[
                        isCurrent('faq', '/tanya-jawab')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : '',
                    ]"
                    @click="handleLinkClick"
                >
                    <HelpCircle class="h-4 w-4 text-purple-500" />
                    <span>Tanya Jawab (FAQ)</span>
                </Link>
                <Link
                    :href="route('about')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    :class="[
                        isCurrent('about', '/tentang-kami')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : '',
                    ]"
                    @click="handleLinkClick"
                >
                    <Info class="h-4 w-4 text-teal-500" />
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
                <a
                    href="#kelola-pengguna"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    @click="handleLinkClick"
                >
                    <Layers class="h-4 w-4 text-indigo-500" />
                    <span>Kategori & Trah Cabang</span>
                </a>
                <Link
                    :href="route('gallery')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    @click="handleLinkClick"
                >
                    <Scroll class="h-4 w-4 text-rose-500" />
                    <span>Naskah & Piagam</span>
                </Link>
                <Link
                    :href="route('contact')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    :class="[
                        isCurrent('contact', '/kontak')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : '',
                    ]"
                    @click="handleLinkClick"
                >
                    <PhoneCall class="h-4 w-4 text-emerald-500" />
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
                <Link
                    :href="route('profile.edit')"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    :class="[
                        isCurrent('profile.edit', '/profile')
                            ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                            : '',
                    ]"
                    @click="handleLinkClick"
                >
                    <UserCheck class="h-4 w-4 text-blue-500" />
                    <span>Profil & Akun</span>
                </Link>
                <Link
                    href="/laporkan-masalah"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    @click="handleLinkClick"
                >
                    <AlertCircle class="h-4 w-4 text-rose-500" />
                    <span>Log Aktivitas & Masalah</span>
                </Link>
            </div>
        </div>

        <!-- Sidebar Footer: Superadmin User Profile (Fixed at bottom) -->
        <div class="flex-shrink-0 border-t border-zinc-100 p-3 dark:border-zinc-800">
            <div
                class="flex items-center justify-between rounded-xl bg-zinc-50 p-2.5 dark:bg-zinc-800/60"
            >
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div
                        class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-[#1B4D20] text-xs font-black text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                    >
                        {{ userInitial }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p
                            class="truncate text-xs font-bold text-zinc-900 dark:text-white"
                        >
                            {{ userDisplayName }}
                        </p>
                        <p class="truncate text-[10px] text-zinc-400 dark:text-zinc-500">
                            {{ userHandle }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                    title="Keluar Sesi"
                    aria-label="Keluar Sesi"
                    @click="logout"
                >
                    <LogOut class="h-4 w-4" />
                </button>
            </div>
        </div>
    </aside>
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

