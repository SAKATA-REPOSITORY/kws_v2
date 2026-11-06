<script setup lang="ts">
import LanguageSelector from '@/Components/LanguageSelector.vue';
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { useLocale } from '@/composables/useLocale';
import { Link } from '@inertiajs/vue3';
import { Menu, Search, X } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

export interface FamilyMember {
    id: number;
    name: string;
    alias?: string;
    gender: 'male' | 'female';
    generation: number;
    birthDate?: string;
    birthPlace?: string;
    spouse?: string;
    parents?: string;
    childrenCount?: number;
    notes?: string;
    children?: FamilyMember[];
}

interface Props {
    canLogin?: boolean;
    members?: FamilyMember[];
}

const props = withDefaults(defineProps<Props>(), {
    canLogin: true,
    members: () => [],
});

const emit = defineEmits<{
    (e: 'select-member', member: FamilyMember): void;
    (e: 'scroll-to-tree'): void;
    (e: 'scroll-to-faq'): void;
}>();

const { t } = useLocale();

const searchQuery = ref('');
const isSearchOpen = ref(false);
const isMobileMenuOpen = ref(false);
const searchInputRef = ref<HTMLInputElement | null>(null);

const isScrolled = ref(false);
const isPastHero = ref(false);
const isDarkMode = ref(false);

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

onMounted(() => {
    updateState();
    window.addEventListener('scroll', updateState, { passive: true });
    window.addEventListener('resize', updateState, { passive: true });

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
    mutationObserver?.disconnect();
});

/**
 * Logika adaptif warna navbar:
 * - Mode Terang (Light Mode):
 *   1. Di area paling atas (Hero): PUTIH (isNavbarLight = true)
 *   2. Setelah di-scroll ke bawah melewati Hero: GELAP (isNavbarLight = false)
 *
 * - Mode Gelap (Dark Mode) - Berlawanan persis dengan Mode Terang:
 *   1. Di area paling atas (Hero): GELAP (isNavbarLight = false)
 *   2. Setelah di-scroll ke bawah melewati Hero: PUTIH (isNavbarLight = true)
 */
const isNavbarLight = computed(() => {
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
}

function handleScrollToTree() {
    emit('scroll-to-tree');
    isMobileMenuOpen.value = false;
}

function handleScrollToFaq() {
    emit('scroll-to-faq');
    isMobileMenuOpen.value = false;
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
                class="mx-auto flex max-w-6xl items-center justify-between gap-3 rounded-full px-4 py-2 shadow-2xl backdrop-blur-md backdrop-saturate-150 transition-all duration-500 ease-in-out sm:gap-5 sm:px-6 sm:py-2.5 md:py-3"
                :class="[
                    isNavbarLight
                        ? 'border border-white/70 bg-white/65 text-zinc-900 shadow-[0_12px_40px_0_rgba(0,0,0,0.06),inset_0_1px_1px_0_rgba(255,255,255,0.9)]'
                        : 'border border-white/20 bg-zinc-950/50 text-white shadow-[0_12px_40px_0_rgba(0,0,0,0.35),inset_0_1px_1px_0_rgba(255,255,255,0.2)]',
                ]"
                aria-label="Navigasi Utama KWS (Kumpulan Wargi Sukapura)"
            >
                <!-- Brand Logo on Far Left -->
                <a
                    href="#"
                    class="flex flex-shrink-0 items-center gap-2.5 pr-1 transition-opacity duration-300 hover:opacity-95"
                >
                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FF5722] text-sm font-black text-white shadow-md sm:h-9 sm:w-9 sm:text-base"
                    >
                        K
                    </span>
                    <span
                        class="text-base font-black tracking-tight transition-colors duration-500 sm:text-lg"
                        :class="isNavbarLight ? 'text-zinc-950' : 'text-white'"
                    >
                        KWS
                    </span>
                </a>

                <!-- CENTER: Live Family Search Bar -->
                <div
                    class="relative mx-1 max-w-[240px] flex-1 sm:max-w-xs md:max-w-sm lg:max-w-md"
                >
                    <div class="group relative">
                        <Search
                            class="pointer-events-none absolute left-3.5 top-1/2 z-10 h-4 w-4 -translate-y-1/2 transition-colors duration-150 group-focus-within:text-[#FF5722]"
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
                            :placeholder="t('nav_search_placeholder')"
                            class="w-full rounded-full py-1.5 pl-10 pr-8 text-xs ring-1 ring-transparent backdrop-blur-sm transition-colors duration-150 ease-out focus:border-[#FF5722] focus:outline-none focus:ring-[#FF5722] sm:py-2 sm:text-sm"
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
                        class="absolute left-0 right-0 top-full z-50 mt-2 max-h-64 overflow-y-auto rounded-2xl p-2 text-left shadow-2xl backdrop-blur-2xl transition-all duration-300"
                        :class="[
                            isNavbarLight
                                ? 'border border-zinc-200/90 bg-white/95 text-zinc-900'
                                : 'border border-zinc-700 bg-zinc-950/95 text-white',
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
                                    class="flex-shrink-0 rounded-full bg-orange-500/20 px-2 py-0.5 text-[9px] font-bold text-orange-400"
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
                    <a
                        href="#about-kws"
                        class="hidden rounded-full px-2 py-1 transition-all duration-300 md:inline"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-800 hover:text-black'
                                : 'text-zinc-100 hover:text-white'
                        "
                    >
                        {{ t('nav_about') }}
                    </a>
                    <a
                        href="#hubungi-kami"
                        class="hidden rounded-full px-2 py-1 transition-all duration-300 md:inline"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-800 hover:text-black'
                                : 'text-zinc-100 hover:text-white'
                        "
                    >
                        {{ t('nav_contact') }}
                    </a>
                    <button
                        type="button"
                        class="hidden rounded-full px-2 py-1 transition-all duration-300 sm:inline"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-800 hover:text-black'
                                : 'text-zinc-100 hover:text-white'
                        "
                        @click="handleScrollToTree"
                    >
                        {{ t('nav_tree') }}
                    </button>
                    <button
                        type="button"
                        class="notranslate hidden rounded-full px-2 py-1 transition-all duration-300 sm:inline"
                        translate="no"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-800 hover:text-black'
                                : 'text-zinc-100 hover:text-white'
                        "
                        @click="handleScrollToFaq"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_faq')
                        }}</span>
                    </button>

                    <!-- Theme Toggle Switch Capsule -->
                    <ThemeToggle :is-navbar-light="isNavbarLight" />

                    <!-- Vertical Divider Line | -->
                    <div
                        class="h-5 w-px self-center rounded-full transition-colors duration-300"
                        :class="isNavbarLight ? 'bg-zinc-300' : 'bg-white/20'"
                        aria-hidden="true"
                    />

                    <!-- Language Selector Setting -->
                    <LanguageSelector :is-navbar-light="isNavbarLight" />

                    <!-- Authenticated Dashboard Link (Masuk button is hidden) -->
                    <Link
                        v-if="canLogin && $page.props.auth?.user"
                        :href="route('dashboard')"
                        class="hidden rounded-full bg-[#FF5722] px-4 py-1.5 text-xs font-bold text-white shadow-md transition-all duration-300 hover:bg-[#EA580C] sm:inline-block sm:px-5 sm:py-2 sm:text-sm"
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
                class="mx-auto mt-2 max-w-sm rounded-2xl p-4 shadow-2xl backdrop-blur-2xl transition-all duration-300 sm:hidden"
                :class="[
                    isNavbarLight
                        ? 'border border-zinc-200/90 bg-white/95 text-zinc-900'
                        : 'border border-white/15 bg-zinc-950/95 text-white',
                ]"
            >
                <div class="flex flex-col gap-3 text-sm font-semibold">
                    <a
                        href="#about-kws"
                        class="rounded-xl px-3 py-2 transition"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                : 'text-zinc-300 hover:bg-zinc-800 hover:text-white'
                        "
                        @click="isMobileMenuOpen = false"
                    >
                        {{ t('nav_about') }}
                    </a>
                    <a
                        href="#hubungi-kami"
                        class="rounded-xl px-3 py-2 transition"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                : 'text-zinc-300 hover:bg-zinc-800 hover:text-white'
                        "
                        @click="isMobileMenuOpen = false"
                    >
                        {{ t('nav_contact') }}
                    </a>
                    <button
                        type="button"
                        class="rounded-xl px-3 py-2 text-left transition"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                : 'text-zinc-300 hover:bg-zinc-800 hover:text-white'
                        "
                        @click="handleScrollToTree"
                    >
                        {{ t('nav_tree') }}
                    </button>
                    <button
                        type="button"
                        class="notranslate rounded-xl px-3 py-2 text-left transition"
                        translate="no"
                        :class="
                            isNavbarLight
                                ? 'text-zinc-700 hover:bg-zinc-100 hover:text-black'
                                : 'text-zinc-300 hover:bg-zinc-800 hover:text-white'
                        "
                        @click="handleScrollToFaq"
                    >
                        <span class="notranslate" translate="no">{{
                            t('nav_faq')
                        }}</span>
                    </button>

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

                    <!-- Authenticated User Dashboard (Masuk button is hidden) -->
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
                            :href="route('dashboard')"
                            class="block w-full rounded-full bg-[#FF5722] py-2 text-center text-xs font-bold text-white shadow-md"
                        >
                            Dashboard
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
