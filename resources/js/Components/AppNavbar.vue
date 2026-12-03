<script setup lang="ts">
import LanguageSelector from '@/Components/LanguageSelector.vue';
import MobileBottomNav from '@/Components/MobileBottomNav.vue';
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { useLocale } from '@/composables/useLocale';
import { defaultMembers, type FamilyMember } from '@/data/familyData';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Search, X } from 'lucide-vue-next';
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

const searchQuery = ref('');
const isSearchOpen = ref(false);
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
    if (typeof window === 'undefined') return 'tab_ssr';
    const win = window as any;
    if (!win.__kws_client_tab_id) {
        win.__kws_client_tab_id =
            'tab_' +
            Math.random().toString(36).substring(2, 9) +
            '_' +
            Date.now();
    }
    return win.__kws_client_tab_id;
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

    // Initial ping and heartbeat every 4 seconds
    sendVisitorPing();
    visitorPingTimer = setInterval(sendVisitorPing, 4000);

    // Track SPA page navigation within Inertia
    removeNavListener = router.on('navigate', () => {
        setTimeout(sendVisitorPing, 80);
    });

    // Instant tracking when switching back to tab or focusing window
    document.addEventListener('visibilitychange', onVisibilityChange);
    window.addEventListener('focus', sendVisitorPing);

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
    window.removeEventListener('focus', sendVisitorPing);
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
        data-kws-fixed-bar
        class="pointer-events-none fixed left-0 right-0 top-0 z-50 transition-[padding] duration-500 ease-in-out"
        :class="isScrolled ? 'pt-2 sm:pt-3' : 'pt-2.5 sm:pt-5 lg:pt-6'"
    >
        <div
            class="pointer-events-auto mx-auto w-full max-w-[1720px] px-2.5 xs:px-3 sm:px-6 lg:px-8 2xl:px-10"
        >
            <!-- Capsule Frosted Glass Navbar (Adaptive Translucent Light / Dark Glass) -->
            <nav
                data-navbar="true"
                class="mx-auto flex max-w-6xl items-center justify-between gap-1.5 rounded-full px-2.5 py-1.5 backdrop-blur-2xl backdrop-saturate-150 transition-all duration-500 ease-in-out xs:gap-2 xs:px-3 sm:gap-4 sm:px-6 sm:py-2.5 md:gap-5 md:py-3"
                :class="[
                    isNavbarLight
                        ? 'border border-white/75 bg-white/70 text-zinc-950 shadow-[0_12px_36px_rgba(15,23,42,0.14),inset_0_1px_1px_rgba(255,255,255,0.95),inset_0_-1px_1px_rgba(255,255,255,0.3)]'
                        : 'border border-white/25 bg-zinc-950/70 text-white shadow-[0_12px_38px_rgba(0,0,0,0.42),inset_0_1px_1px_rgba(255,255,255,0.35),inset_0_-1px_1px_rgba(255,255,255,0.08)]',
                ]"
                aria-label="Navigasi Utama KWS (Kumpulan Wargi Sukapura)"
            >
                <!-- Brand Logo on Far Left (Official KWS Shield Logo) - Static (No Hyperlink) -->
                <div
                    data-brand-logo="true"
                    data-tooltip-title="Lambang Resmi KWS (1920)"
                    data-tooltip-desc="Identitas lambang kebesaran Kumpulan Wargi Sukapura yang berdiri sejak tahun 1920."
                    class="flex flex-shrink-0 cursor-default select-none items-center lg:gap-2.5 lg:pr-1"
                >
                    <img
                        src="/images/logo-kws.png?v=3"
                        alt="Logo KWS - Kumpulan Wargi Sukapura (1920)"
                        class="xs:h-7.5 xs:w-7.5 h-7 w-7 object-contain drop-shadow-sm sm:h-8 sm:w-8 md:h-9 md:w-9"
                    />
                    <span
                        class="notranslate hidden text-lg font-black tracking-tight transition-colors duration-500 lg:inline xl:text-xl"
                        translate="no"
                        :class="isNavbarLight ? 'text-zinc-950' : 'text-white'"
                    >
                        KWS
                    </span>
                </div>

                <!-- CENTER: Live Family Search Bar -->
                <div
                    class="relative min-w-0 max-w-[180px] flex-1 xs:max-w-[210px] sm:max-w-xs md:max-w-sm lg:max-w-md"
                >
                    <div class="group relative flex items-center">
                        <Search
                            class="pointer-events-none absolute left-2.5 top-1/2 z-10 h-3.5 w-3.5 -translate-y-1/2 transition-colors duration-150 group-focus-within:text-[#143D18] dark:group-focus-within:text-emerald-300 xs:left-3 sm:left-3.5 sm:h-4 sm:w-4"
                            :class="
                                isNavbarLight
                                    ? 'text-zinc-700'
                                    : 'text-zinc-300'
                            "
                        />
                        <input
                            ref="searchInputRef"
                            v-model="searchQuery"
                            type="text"
                            data-tooltip-title="Pencarian Silsilah Keluarga"
                            data-tooltip-desc="Ketik nama anggota, nama panggilan, atau kota kelahiran untuk menemukan posisinya di diagram silsilah."
                            :placeholder="t('nav_search_placeholder')"
                            class="w-full min-w-0 truncate rounded-full py-1 pl-7 pr-6 text-[11px] ring-1 ring-transparent backdrop-blur-md transition-colors duration-150 ease-out focus:border-[#1B4D20] focus:outline-none focus:ring-[#1B4D20] dark:focus:border-emerald-400 dark:focus:ring-emerald-400 xs:py-1.5 xs:pl-8 xs:pr-7 xs:text-xs sm:py-2 sm:pl-10 sm:pr-8 sm:text-sm"
                            :class="[
                                isNavbarLight
                                    ? 'border border-zinc-400/45 bg-white/60 text-zinc-950 placeholder-zinc-700 focus:bg-white/90'
                                    : 'border border-white/25 bg-white/15 text-white placeholder-zinc-200 focus:bg-white/25',
                            ]"
                            @focus="isSearchOpen = true"
                            @blur="onSearchBlur"
                            @keydown.esc="isSearchOpen = false"
                        />
                        <button
                            v-if="searchQuery"
                            type="button"
                            class="absolute right-2 top-1/2 z-10 -translate-y-1/2 transition-colors duration-200 xs:right-2.5"
                            :class="
                                isNavbarLight
                                    ? 'text-zinc-600 hover:text-zinc-950'
                                    : 'text-zinc-300 hover:text-white'
                            "
                            @click="
                                searchQuery = '';
                                isSearchOpen = false;
                            "
                        >
                            <X class="h-3 w-3 sm:h-3.5 sm:w-3.5" />
                        </button>
                    </div>

                    <!-- Search Dropdown Floating Panel -->
                    <div
                        v-if="isSearchOpen && searchQuery.trim()"
                        class="absolute left-0 right-0 top-full z-50 mt-2 max-h-64 overflow-y-auto rounded-2xl p-2 text-left backdrop-blur-2xl backdrop-saturate-150 transition-all duration-200"
                        :class="[
                            isNavbarLight
                                ? 'border border-white/70 bg-white/75 text-zinc-950 shadow-[0_16px_36px_rgba(15,23,42,0.16),inset_0_1px_1px_rgba(255,255,255,0.9)]'
                                : 'border border-white/20 bg-zinc-950/75 text-white shadow-[0_16px_36px_rgba(0,0,0,0.5),inset_0_1px_1px_rgba(255,255,255,0.2)]',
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
                                        ? 'text-zinc-700 hover:text-black'
                                        : 'text-zinc-300 hover:text-white'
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
                                    ? 'text-zinc-700'
                                    : 'text-zinc-300'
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
                                        ? 'hover:bg-white/70'
                                        : 'hover:bg-white/10'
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
                                                ? 'text-zinc-700'
                                                : 'text-zinc-300'
                                        "
                                    >
                                        {{ res.alias || res.birthPlace || '-' }}
                                    </div>
                                </div>
                                <span
                                    class="flex-shrink-0 rounded-full bg-[#1B4D20]/10 px-2 py-0.5 text-[9px] font-bold text-[#1B4D20] dark:bg-emerald-500/20 dark:text-emerald-400"
                                >
                                    Gen {{ res.generation }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right Navigation Links & Controls -->
                <div
                    class="flex flex-shrink-0 items-center gap-1.5 text-xs font-semibold xs:gap-2 sm:gap-4 sm:text-sm md:gap-5"
                >
                    <Link
                        href="/"
                        class="notranslate hidden px-2 py-1 transition-colors duration-200 md:inline"
                        translate="no"
                        :class="[
                            isHomeActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#143D18] hover:text-[#0d2a10]'
                                    : 'font-bold text-emerald-200 hover:text-emerald-100'
                                : isNavbarLight
                                  ? 'text-zinc-900 hover:text-black'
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
                        class="notranslate hidden px-2 py-1 transition-colors duration-200 md:inline"
                        translate="no"
                        :class="[
                            isAboutActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#143D18] hover:text-[#0d2a10]'
                                    : 'font-bold text-emerald-200 hover:text-emerald-100'
                                : isNavbarLight
                                  ? 'text-zinc-900 hover:text-black'
                                  : 'text-zinc-100 hover:text-white',
                        ]"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_about')
                        }}</span>
                    </Link>
                    <Link
                        href="/galeri"
                        class="notranslate hidden px-2 py-1 transition-colors duration-200 md:inline"
                        translate="no"
                        :class="[
                            isGalleryActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#143D18] hover:text-[#0d2a10]'
                                    : 'font-bold text-emerald-200 hover:text-emerald-100'
                                : isNavbarLight
                                  ? 'text-zinc-900 hover:text-black'
                                  : 'text-zinc-100 hover:text-white',
                        ]"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_gallery')
                        }}</span>
                    </Link>
                    <Link
                        href="/faq"
                        class="notranslate hidden px-2 py-1 transition-colors duration-200 md:inline"
                        translate="no"
                        :class="[
                            isFaqActive
                                ? isNavbarLight
                                    ? 'font-bold text-[#143D18] hover:text-[#0d2a10]'
                                    : 'font-bold text-emerald-200 hover:text-emerald-100'
                                : isNavbarLight
                                  ? 'text-zinc-900 hover:text-black'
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
                        class="flex items-center"
                    >
                        <ThemeToggle :is-navbar-light="isNavbarLight" />
                    </div>

                    <!-- Vertical Divider Line | -->
                    <div
                        class="h-4 w-px self-center rounded-full transition-colors duration-300 sm:h-5"
                        :class="
                            isNavbarLight ? 'bg-zinc-900/20' : 'bg-white/25'
                        "
                        aria-hidden="true"
                    />

                    <!-- Language Selector Setting -->
                    <div
                        data-lang-selector="true"
                        data-tooltip-title="Pilihan Bahasa Situs"
                        data-tooltip-desc="Mengubah bahasa tampilan website antara Bahasa Indonesia, English (US), dan Basa Sunda."
                        class="flex items-center"
                    >
                        <LanguageSelector :is-navbar-light="isNavbarLight" />
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Mobile Bottom Navigation (Native App Style with Smooth Hover Notch) -->
    <Teleport to="body">
        <MobileBottomNav />
    </Teleport>
</template>
