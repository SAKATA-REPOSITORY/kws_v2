<script setup lang="ts">
import LanguageSelector from '@/Components/LanguageSelector.vue';
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { useLocale } from '@/composables/useLocale';
import { defaultMembers, type FamilyMember } from '@/data/familyData';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Menu, Search, Shield, X } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

export type { FamilyMember };

interface Props {
    canLogin?: boolean;
    members?: FamilyMember[];
    hasHero?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    canLogin: true,
    members: () => defaultMembers,
    hasHero: true,
});

const emit = defineEmits<{
    (e: 'select-member', member: FamilyMember): void;
}>();

const { t } = useLocale();
const page = usePage();
const isFaqActive = computed(() => page.url.startsWith('/faq'));
const isAboutActive = computed(() => page.url.startsWith('/tentang-kami'));
const isGalleryActive = computed(
    () => page.url.startsWith('/galeri') || page.url.startsWith('/gallery'),
);
const isHomeActive = computed(
    () =>
        page.url === '/' ||
        page.url.startsWith('/?') ||
        page.url.startsWith('/#'),
);

function onHomeClick() {
    if (typeof window !== 'undefined' && window.location.pathname === '/') {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function onMobileHomeClick() {
    isMobileMenuOpen.value = false;
    if (typeof window !== 'undefined' && window.location.pathname === '/') {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

const searchQuery = ref('');
const isSearchOpen = ref(false);
const isMobileMenuOpen = ref(false);
const searchInputRef = ref<HTMLInputElement | null>(null);

const isScrolled = ref(
    typeof window !== 'undefined' ? window.scrollY > 30 : false,
);
const isPastHero = ref(
    typeof window !== 'undefined' ? window.scrollY > 120 : false,
);
const isDarkMode = ref(
    typeof document !== 'undefined'
        ? document.documentElement.classList.contains('dark')
        : false,
);

function updateState() {
    if (typeof document !== 'undefined') {
        isDarkMode.value = document.documentElement.classList.contains('dark');
    }
    if (typeof window !== 'undefined') {
        isScrolled.value = window.scrollY > 30;
        // Transisi saat mulai scroll ke bawah melewati hero (120px)
        isPastHero.value = window.scrollY > 120;
    }
}

let mutationObserver: MutationObserver | null = null;
let visitorPingTimer: ReturnType<typeof setInterval> | null = null;
let removeNavListener: (() => void) | null = null;

function getTabId(): string {
    if (typeof window === 'undefined') return 'tab_default';
    try {
        let tid = sessionStorage.getItem('kws_client_tab_id');
        if (!tid) {
            tid =
                'tab_' +
                Math.random().toString(36).substring(2, 9) +
                '_' +
                Date.now();
            sessionStorage.setItem('kws_client_tab_id', tid);
        }
        return tid;
    } catch {
        return 'tab_' + Math.random().toString(36).substring(2, 9);
    }
}

function sendVisitorPing() {
    if (typeof window === 'undefined') return;
    const currentPath = window.location.pathname || '/';
    if (currentPath.startsWith('/superadmin')) return;

    const payload = JSON.stringify({
        path: currentPath,
        tab_id: getTabId(),
    });

    try {
        fetch('/api/visitor-ping', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: payload,
            keepalive: true,
        }).catch(() => {});
    } catch {
        // Silently ignore network quirks
    }
}

function sendVisitorLeave() {
    if (typeof window === 'undefined') return;
    const currentPath = window.location.pathname || '/';
    if (currentPath.startsWith('/superadmin')) return;

    const payload = JSON.stringify({
        path: currentPath,
        tab_id: getTabId(),
    });

    try {
        if (navigator.sendBeacon) {
            const blob = new Blob([payload], { type: 'application/json' });
            navigator.sendBeacon('/api/visitor-leave', blob);
        } else {
            fetch('/api/visitor-leave', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: payload,
                keepalive: true,
            }).catch(() => {});
        }
    } catch {
        // Silently ignore
    }
}

function onVisibilityChange() {
    if (
        typeof document !== 'undefined' &&
        document.visibilityState === 'visible'
    ) {
        sendVisitorPing();
    }
}

onMounted(() => {
    updateState();
    window.addEventListener('scroll', updateState, { passive: true });
    window.addEventListener('resize', updateState, { passive: true });

    // Initial ping and heartbeat every 5 seconds
    sendVisitorPing();
    visitorPingTimer = setInterval(sendVisitorPing, 5000);

    // Track SPA page navigation within Inertia
    removeNavListener = router.on('navigate', () => {
        setTimeout(sendVisitorPing, 80);
    });

    // Instant tracking when switching back to tab
    document.addEventListener('visibilitychange', onVisibilityChange);

    // Instant leave tracking when tab closes or refreshes
    window.addEventListener('beforeunload', sendVisitorLeave);
    window.addEventListener('pagehide', sendVisitorLeave);

    if (
        typeof MutationObserver !== 'undefined' &&
        typeof document !== 'undefined'
    ) {
        mutationObserver = new MutationObserver(() => {
            isDarkMode.value =
                document.documentElement.classList.contains('dark');
        });
        mutationObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class'],
        });
    }
});

onUnmounted(() => {
    window.removeEventListener('scroll', updateState);
    window.removeEventListener('resize', updateState);
    document.removeEventListener('visibilitychange', onVisibilityChange);
    window.removeEventListener('beforeunload', sendVisitorLeave);
    window.removeEventListener('pagehide', sendVisitorLeave);
    mutationObserver?.disconnect();
    removeNavListener?.();
    if (visitorPingTimer) clearInterval(visitorPingTimer);
});

/**
 * Logika adaptif warna navbar:
 * - Pada Halaman Non-Hero (FAQ, Aksesibilitas, dsb):
 *   1. Background Halaman Putih / Terang: Navbar tampil dalam MODE GELAP (isNavbarLight = false) agar kontras dan terbaca jelas.
 *   2. Sebaliknya saat Mode Gelap (Background Hitam): Navbar tampil dalam MODE TERANG (isNavbarLight = true).
 *
 * - Pada Halaman Beranda (dengan Hero Section):
 *   - Mode Terang: Di area Hero hitam -> Navbar PUTIH (true). Saat scroll ke bawah ke konten putih -> Navbar GELAP (false).
 *   - Mode Gelap: Di area Hero hitam -> Navbar GELAP (false). Saat scroll ke bawah ke konten hitam -> Navbar PUTIH (true).
 */
const isNavbarLight = computed(() => {
    if (!props.hasHero) {
        // Pada halaman non-hero (FAQ, Aksesibilitas, dsb):
        // Ketika background putih (light mode) -> navbar mode GELAP (isNavbarLight = false)
        // Sebaliknya ketika background hitam (dark mode) -> navbar mode TERANG (isNavbarLight = true)
        return isDarkMode.value;
    }
    if (isDarkMode.value) {
        // Mode Gelap: Paling atas jadi GELAP (false), saat scroll ke bawah jadi PUTIH (true)
        return isPastHero.value;
    }
    // Mode Terang: Paling atas jadi PUTIH (true), saat scroll ke bawah jadi GELAP (false)
    return !isPastHero.value;
});

const searchResults = computed(() => {
    if (!searchQuery.value.trim() || !props.members.length) {
        return [];
    }
    const q = searchQuery.value.toLowerCase();
    return props.members.filter(
        (m) =>
            m.name.toLowerCase().includes(q) ||
            (m.alias && m.alias.toLowerCase().includes(q)) ||
            (m.birthPlace && m.birthPlace.toLowerCase().includes(q)),
    );
});

function focusSearch() {
    isSearchOpen.value = true;
    setTimeout(() => {
        searchInputRef.value?.focus();
    }, 100);
}

function onSearchBlur() {
    setTimeout(() => {
        isSearchOpen.value = false;
    }, 200);
}

function selectMember(member: FamilyMember) {
    emit('select-member', member);
    isSearchOpen.value = false;
    isMobileMenuOpen.value = false;
    if (typeof window !== 'undefined' && window.location.pathname !== '/') {
        router.visit(`/?member=${member.id}`);
    }
}

defineExpose({
    focusSearch,
});
</script>

<template>
    <header
        class="pointer-events-none fixed inset-x-0 top-0 z-50 transition-all duration-500 ease-in-out"
        :class="isScrolled ? 'pt-2.5 sm:pt-3' : 'pt-3.5 sm:pt-5 lg:pt-6'"
    >
        <div
            class="pointer-events-auto mx-auto w-full max-w-[1720px] px-3 sm:px-6 lg:px-8 2xl:px-10"
        >
            <!-- Capsule Glassmorphism Navbar (Smooth Adaptive Light / Dark Glass) -->
            <nav
                class="mx-auto flex max-w-6xl items-center justify-between gap-3 rounded-full px-4 py-2 shadow-2xl backdrop-blur-2xl transition-all duration-500 ease-in-out sm:gap-5 sm:px-6 sm:py-2.5 md:py-3"
                :class="[
                    isNavbarLight
                        ? 'border border-zinc-200/80 bg-white/85 text-zinc-900 shadow-[0_12px_40px_0_rgba(0,0,0,0.08),inset_0_1px_1px_0_rgba(255,255,255,1)]'
                        : 'border border-white/15 bg-zinc-950/80 text-white shadow-[0_12px_40px_0_rgba(0,0,0,0.45),inset_0_1px_1px_0_rgba(255,255,255,0.15)]',
                ]"
                aria-label="Navigasi Utama KWS (Kumpulan Wargi Sukapura)"
            >
                <!-- Brand Logo on Far Left (Official KWS Shield Logo) - Static (No Hyperlink) -->
                <div
                    data-brand-logo="true"
                    data-tooltip-title="Lambang Resmi KWS (1920)"
                    data-tooltip-desc="Identitas lambang kebesaran Kumpulan Wargi Sukapura yang berdiri sejak tahun 1920."
                    class="flex flex-shrink-0 cursor-default select-none items-center gap-2.5 pr-1"
                >
                    <img
                        src="/images/logo-kws.png?v=3"
                        alt="Logo KWS - Kumpulan Wargi Sukapura (1920)"
                        class="h-8 w-8 object-contain drop-shadow-sm sm:h-9 sm:w-9"
                    />
                    <span
                        class="text-lg font-black tracking-tight transition-colors duration-500 sm:text-xl"
                        :class="isNavbarLight ? 'text-zinc-950' : 'text-white'"
                    >
                        KWS
                    </span>
                </div>

                <!-- CENTER: Live Family Search Bar -->
                <div
                    class="relative mx-1 max-w-[240px] flex-1 sm:max-w-xs md:max-w-sm lg:max-w-md"
                >
                    <div class="group relative">
                        <Search
                            class="pointer-events-none absolute left-3.5 top-1/2 z-10 h-4 w-4 -translate-y-1/2 transition-colors duration-150 group-focus-within:text-[#1B4D20] dark:group-focus-within:text-[#F5B800]"
                            :class="
                                isNavbarLight
                                    ? 'text-zinc-500'
                                    : 'text-zinc-400'
                            "
                        />
                        <input
                            ref="searchInputRef"
                            v-model="searchQuery"
                            type="text"
                            data-tooltip-title="Pencarian Silsilah Keluarga"
                            data-tooltip-desc="Ketik nama anggota, nama panggilan, atau kota kelahiran untuk menemukan posisinya di diagram silsilah."
                            :placeholder="t('nav_search_placeholder')"
                            class="w-full rounded-full py-1.5 pl-10 pr-8 text-xs ring-1 ring-transparent backdrop-blur-sm transition-colors duration-150 ease-out focus:border-[#1B4D20] focus:outline-none focus:ring-[#1B4D20] dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:py-2 sm:text-sm"
                            :class="[
                                isNavbarLight
                                    ? 'border border-zinc-300/70 bg-white/50 text-zinc-900 placeholder-zinc-500 focus:bg-white/90'
                                    : 'border border-white/20 bg-white/10 text-white placeholder-zinc-300 focus:bg-zinc-900/80',
                            ]"
                            @focus="isSearchOpen = true"
                            @blur="onSearchBlur"
                            @keydown.esc="isSearchOpen = false"
                        />
                        <button
                            v-if="searchQuery"
                            type="button"
                            class="absolute right-3 top-1/2 z-10 -translate-y-1/2 transition-colors duration-200"
                            :class="
                                isNavbarLight
                                    ? 'text-zinc-400 hover:text-zinc-800'
                                    : 'text-zinc-400 hover:text-white'
                            "
                            @click="
                                searchQuery = '';
                                isSearchOpen = false;
                            "
                        >
                            <X class="h-3.5 w-3.5" />
                        </button>
                    </div>

                    <!-- Search Dropdown Floating Panel -->
                    <div
                        v-if="isSearchOpen && searchQuery.trim()"
                        class="absolute left-0 right-0 top-full z-50 mt-2 max-h-64 overflow-y-auto rounded-2xl p-2 text-left shadow-2xl backdrop-blur-2xl transition-all duration-200"
                        :class="[
                            isNavbarLight
                                ? 'border border-zinc-200/90 bg-white/95 text-zinc-900 shadow-[0_16px_36px_rgba(0,0,0,0.12),inset_0_1px_1px_rgba(255,255,255,0.9)]'
                                : 'border border-zinc-800/90 bg-zinc-900/95 text-white shadow-[0_16px_36px_rgba(0,0,0,0.5),inset_0_1px_1px_rgba(255,255,255,0.1)]',
                        ]"
                    >
                        <div
                            class="flex items-center justify-between px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider transition-colors"
                            :class="
                                isNavbarLight
                                    ? 'text-zinc-500'
                                    : 'text-zinc-400'
                            "
                        >
                            <span>{{ t('nav_search_results') }}</span>
                            <button
                                type="button"
                                class="transition-colors hover:underline"
                                :class="
                                    isNavbarLight
                                        ? 'text-zinc-600 hover:text-black'
                                        : 'text-zinc-400 hover:text-zinc-200'
                                "
                                @mousedown.prevent="isSearchOpen = false"
                            >
                                {{ t('nav_close') }}
                            </button>
                        </div>
                        <div
                            v-if="searchResults.length === 0"
                            class="px-2.5 py-3 text-center text-xs"
                            :class="
                                isNavbarLight
                                    ? 'text-zinc-500'
                                    : 'text-zinc-400'
                            "
                        >
                            {{
                                t('nav_search_not_found', {
                                    query: searchQuery,
                                })
                            }}
                        </div>
                        <ul v-else class="space-y-1">
                            <li
                                v-for="res in searchResults"
                                :key="res.id"
                                class="flex cursor-pointer items-center justify-between rounded-xl px-2.5 py-1.5 text-xs transition"
                                :class="
                                    isNavbarLight
                                        ? 'hover:bg-zinc-100'
                                        : 'hover:bg-zinc-800'
                                "
                                @mousedown.prevent="selectMember(res)"
                            >
                                <div class="min-w-0 pr-2">
                                    <div
                                        class="truncate font-bold"
                                        :class="
                                            isNavbarLight
                                                ? 'text-zinc-950'
                                                : 'text-white'
                                        "
                                    >
                                        {{ res.name }}
                                    </div>
                                    <div
                                        class="truncate text-[10px]"
                                        :class="
                                            isNavbarLight
                                                ? 'text-zinc-500'
                                                : 'text-zinc-400'
                                        "
                                    >
                                        {{ res.alias || res.birthPlace || '-' }}
                                    </div>
                                </div>
                                <span
                                    class="flex-shrink-0 rounded-full bg-[#1B4D20]/10 px-2 py-0.5 text-[9px] font-bold text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                >
                                    Gen {{ res.generation }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right Navigation Links & Controls -->
                <div
                    class="flex flex-shrink-0 items-center gap-2.5 text-xs font-semibold sm:gap-4 sm:text-sm md:gap-5"
                >
                    <Link
                        href="/"
                        data-tooltip-title="Beranda Silsilah"
                        data-tooltip-desc="Kembali ke halaman utama dan tampilan silsilah pohon keluarga KWS."
                        class="notranslate hidden rounded-full px-2 py-1 transition-all duration-300 md:inline"
                        translate="no"
                        :class="[
                            isHomeActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#1B4D20]'
                                    : 'font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-800 hover:text-black'
                                  : 'text-zinc-100 hover:text-white',
                        ]"
                        @click="onHomeClick"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_home')
                        }}</span>
                    </Link>
                    <Link
                        href="/tentang-kami"
                        data-tooltip-title="Tentang Sukapura"
                        data-tooltip-desc="Menuju ringkasan sejarah, nilai leluhur, dan falsafah Kumpulan Wargi Sukapura (1920)."
                        class="notranslate hidden rounded-full px-2 py-1 transition-all duration-300 md:inline"
                        translate="no"
                        :class="[
                            isAboutActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#1B4D20]'
                                    : 'font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-800 hover:text-black'
                                  : 'text-zinc-100 hover:text-white',
                        ]"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_about')
                        }}</span>
                    </Link>
                    <Link
                        href="/galeri"
                        data-tooltip-title="Galeri Kenangan Sukapura"
                        data-tooltip-desc="Jelajahi dokumentasi foto bersejarah, naskah kuno, makam karuhun, dan kenangan dzuriah Sukapura."
                        class="notranslate hidden rounded-full px-2 py-1 transition-all duration-300 md:inline"
                        translate="no"
                        :class="[
                            isGalleryActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#1B4D20]'
                                    : 'font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-800 hover:text-black'
                                  : 'text-zinc-100 hover:text-white',
                        ]"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_gallery')
                        }}</span>
                    </Link>
                    <Link
                        href="/faq"
                        data-tooltip-title="Tanya Jawab (FAQ)"
                        data-tooltip-desc="Jawaban atas pertanyaan umum seputar silsilah, tata cara baca bagan pohon keluarga, dan arsip."
                        class="notranslate hidden rounded-full px-2 py-1 transition-all duration-300 sm:inline"
                        translate="no"
                        :class="[
                            isFaqActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#1B4D20]'
                                    : 'font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-800 hover:text-black'
                                  : 'text-zinc-100 hover:text-white',
                        ]"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_faq')
                        }}</span>
                    </Link>

                    <!-- Theme Toggle Switch Capsule -->
                    <div
                        data-theme-toggle="true"
                        data-tooltip-title="Ganti Mode Tampilan (Tema)"
                        data-tooltip-desc="Beralih antara Mode Terang (kanvas hangat) dan Mode Gelap (warna hitam netral zinc-950)."
                    >
                        <ThemeToggle :is-navbar-light="isNavbarLight" />
                    </div>

                    <!-- Vertical Divider Line | -->
                    <div
                        class="h-5 w-px self-center rounded-full transition-colors duration-300"
                        :class="isNavbarLight ? 'bg-zinc-300' : 'bg-white/20'"
                        aria-hidden="true"
                    />

                    <!-- Language Selector Setting -->
                    <div
                        data-lang-selector="true"
                        data-tooltip-title="Pilihan Bahasa Situs"
                        data-tooltip-desc="Mengubah bahasa tampilan website antara Bahasa Indonesia, English (US), dan Basa Sunda."
                    >
                        <LanguageSelector :is-navbar-light="isNavbarLight" />
                    </div>

                    <!-- Superadmin Dashboard Link (only if already logged in as Superadmin) -->
                    <Link
                        v-if="$page.props.auth?.user?.role === 'superadmin'"
                        :href="route('superadmin.dashboard')"
                        data-tooltip-title="Konsol Superadmin"
                        data-tooltip-desc="Buka konsol manajemen otoritas pusat silsilah KWS."
                        class="hidden items-center gap-1.5 rounded-full border border-[#F5B800]/50 bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-[#F5B800] shadow-md transition-all duration-300 hover:bg-[#123616] sm:inline-flex sm:px-4 sm:py-2 sm:text-sm"
                    >
                        <Shield class="h-3.5 w-3.5" />
                        <span>Superadmin</span>
                    </Link>

                    <!-- Authenticated Regular Dashboard Link -->
                    <Link
                        v-else-if="canLogin && $page.props.auth?.user"
                        :href="route('dashboard')"
                        data-tooltip-title="Dashboard Pengguna"
                        data-tooltip-desc="Buka dashboard profil akun wargi terdaftar."
                        class="hidden rounded-full border border-[#F5B800]/40 bg-[#1B4D20] px-4 py-1.5 text-xs font-bold text-[#F5B800] shadow-md transition-all duration-300 hover:bg-[#123616] sm:inline-block sm:px-5 sm:py-2 sm:text-sm"
                    >
                        Dashboard
                    </Link>

                    <!-- Mobile Menu Toggle Button -->
                    <button
                        type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full transition-colors duration-300 sm:hidden"
                        :class="[
                            isNavbarLight
                                ? 'border border-zinc-300/70 bg-zinc-200/50 text-zinc-800 hover:bg-zinc-200/80'
                                : 'border border-white/20 bg-white/10 text-zinc-100 hover:bg-white/20',
                        ]"
                        :aria-label="
                            isMobileMenuOpen ? 'Tutup Menu' : 'Buka Menu'
                        "
                        @click="isMobileMenuOpen = !isMobileMenuOpen"
                    >
                        <X v-if="isMobileMenuOpen" class="h-4 w-4" />
                        <Menu v-else class="h-4 w-4" />
                    </button>
                </div>
            </nav>

            <!-- Mobile Dropdown Navigation Menu -->
            <div
                v-if="isMobileMenuOpen"
                class="mx-auto mt-2 max-w-sm rounded-2xl p-4 shadow-2xl backdrop-blur-2xl transition-all duration-200 sm:hidden"
                :class="[
                    isNavbarLight
                        ? 'border border-zinc-200/90 bg-white/95 text-zinc-900 shadow-[0_16px_36px_rgba(0,0,0,0.12),inset_0_1px_1px_rgba(255,255,255,0.9)]'
                        : 'border border-zinc-800/90 bg-zinc-900/95 text-white shadow-[0_16px_36px_rgba(0,0,0,0.5),inset_0_1px_1px_rgba(255,255,255,0.1)]',
                ]"
            >
                <div class="flex flex-col gap-3 text-sm font-semibold">
                    <Link
                        href="/"
                        class="notranslate rounded-xl px-3 py-2 transition"
                        translate="no"
                        :class="[
                            isHomeActive
                                ? isNavbarLight
                                    ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20]'
                                    : 'bg-[#F5B800]/20 font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                  : 'text-zinc-300 hover:bg-zinc-800 hover:text-white',
                        ]"
                        @click="onMobileHomeClick"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_home')
                        }}</span>
                    </Link>
                    <Link
                        href="/tentang-kami"
                        class="notranslate rounded-xl px-3 py-2 transition"
                        translate="no"
                        :class="[
                            isAboutActive
                                ? isNavbarLight
                                    ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20]'
                                    : 'bg-[#F5B800]/20 font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                  : 'text-zinc-300 hover:bg-zinc-800 hover:text-white',
                        ]"
                        @click="isMobileMenuOpen = false"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_about')
                        }}</span>
                    </Link>
                    <Link
                        href="/galeri"
                        class="notranslate rounded-xl px-3 py-2 transition"
                        translate="no"
                        :class="[
                            isGalleryActive
                                ? isNavbarLight
                                    ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20]'
                                    : 'bg-[#F5B800]/20 font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                  : 'text-zinc-300 hover:bg-zinc-800 hover:text-white',
                        ]"
                        @click="isMobileMenuOpen = false"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_gallery')
                        }}</span>
                    </Link>
                    <Link
                        href="/faq"
                        class="notranslate rounded-xl px-3 py-2 text-left transition"
                        translate="no"
                        :class="[
                            isFaqActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#1B4D20]'
                                    : 'font-bold text-[#F5B800]'
                                : isNavbarLight
                                  ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                  : 'text-zinc-300 hover:bg-zinc-800 hover:text-white',
                        ]"
                        @click="isMobileMenuOpen = false"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_faq')
                        }}</span>
                    </Link>

                    <!-- Mobile Language Selector Row -->
                    <div
                        class="flex items-center justify-between border-t pt-3"
                        :class="
                            isNavbarLight
                                ? 'border-zinc-200'
                                : 'border-white/10'
                        "
                    >
                        <span
                            class="text-xs font-semibold"
                            :class="
                                isNavbarLight
                                    ? 'text-zinc-600'
                                    : 'text-zinc-400'
                            "
                        >
                            {{ t('lang_title') }}
                        </span>
                        <LanguageSelector :is-navbar-light="isNavbarLight" />
                    </div>

                    <!-- Authenticated User / Superadmin Dashboard -->
                    <div
                        v-if="canLogin && $page.props.auth?.user"
                        class="border-t pt-2"
                        :class="
                            isNavbarLight
                                ? 'border-zinc-200'
                                : 'border-white/10'
                        "
                    >
                        <Link
                            :href="
                                $page.props.auth.user.role === 'superadmin'
                                    ? route('superadmin.dashboard')
                                    : route('dashboard')
                            "
                            class="flex w-full items-center justify-center gap-2 rounded-full border border-[#F5B800]/40 bg-[#1B4D20] py-2 text-center text-xs font-bold text-[#F5B800] shadow-md"
                        >
                            <Shield
                                v-if="
                                    $page.props.auth.user.role === 'superadmin'
                                "
                                class="h-3.5 w-3.5"
                            />
                            <span>{{
                                $page.props.auth.user.role === 'superadmin'
                                    ? 'Konsol Superadmin'
                                    : 'Dashboard'
                            }}</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
