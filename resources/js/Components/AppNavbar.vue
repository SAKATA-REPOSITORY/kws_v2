<script setup lang="ts">
import ThemeToggle from '@/Components/ThemeToggle.vue';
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

const searchQuery = ref('');
const isSearchOpen = ref(false);
const isMobileMenuOpen = ref(false);
const searchInputRef = ref<HTMLInputElement | null>(null);
const isScrolled = ref(false);

function handleScroll() {
    isScrolled.value = window.scrollY > 30;
}

onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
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
        class="pointer-events-none fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="isScrolled ? 'pt-2.5 sm:pt-3' : 'pt-3.5 sm:pt-5 lg:pt-6'"
    >
        <div
            class="pointer-events-auto mx-auto w-full max-w-[1720px] px-3 sm:px-6 lg:px-8 2xl:px-10"
        >
            <nav
                class="mx-auto flex max-w-6xl items-center justify-between gap-3 rounded-full border border-white/20 px-4 py-2 text-white shadow-2xl backdrop-blur-xl transition-all duration-300 sm:gap-5 sm:px-6 sm:py-2.5 md:py-3"
                :class="
                    isScrolled
                        ? 'border-white/25 bg-zinc-950/95 shadow-black/50'
                        : 'bg-zinc-950/85'
                "
                aria-label="Navigasi Utama KWS"
            >
                <!-- Brand Logo on Far Left -->
                <a
                    href="#"
                    class="flex flex-shrink-0 items-center gap-2.5 pr-1 transition hover:opacity-95"
                >
                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FF5722] text-sm font-black text-white shadow-md sm:h-9 sm:w-9 sm:text-base"
                    >
                        K
                    </span>
                    <span
                        class="text-base font-black tracking-tight text-white sm:text-lg"
                    >
                        KWS
                    </span>
                </a>

                <!-- CENTER: Live Family Search Bar -->
                <div
                    class="relative mx-1 max-w-[240px] flex-1 sm:max-w-xs md:max-w-sm lg:max-w-md"
                >
                    <div class="relative">
                        <Search
                            class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                        />
                        <input
                            ref="searchInputRef"
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari anggota keluarga..."
                            class="w-full rounded-full border border-white/20 bg-white/10 py-1.5 pl-10 pr-8 text-xs text-white placeholder-zinc-400 backdrop-blur-md transition focus:border-[#FF5722] focus:bg-zinc-900 focus:outline-none focus:ring-1 focus:ring-[#FF5722] sm:py-2 sm:text-sm"
                            @focus="isSearchOpen = true"
                            @blur="onSearchBlur"
                            @keydown.esc="isSearchOpen = false"
                        />
                        <button
                            v-if="searchQuery"
                            type="button"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-white"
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
                        class="absolute left-0 right-0 top-full z-50 mt-2 max-h-64 overflow-y-auto rounded-2xl border border-zinc-700 bg-zinc-950/95 p-2 text-left shadow-2xl backdrop-blur-xl"
                    >
                        <div
                            class="flex items-center justify-between px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                        >
                            <span>Hasil Pencarian</span>
                            <button
                                type="button"
                                class="text-zinc-500 hover:text-zinc-300"
                                @mousedown.prevent="isSearchOpen = false"
                            >
                                Tutup
                            </button>
                        </div>
                        <div
                            v-if="searchResults.length === 0"
                            class="px-2.5 py-3 text-center text-xs text-zinc-400"
                        >
                            Nama "{{ searchQuery }}" tidak ditemukan
                        </div>
                        <ul v-else class="space-y-1">
                            <li
                                v-for="res in searchResults"
                                :key="res.id"
                                class="flex cursor-pointer items-center justify-between rounded-xl px-2.5 py-1.5 text-xs transition hover:bg-zinc-800"
                                @mousedown.prevent="selectMember(res)"
                            >
                                <div class="min-w-0 pr-2">
                                    <div class="truncate font-bold text-white">
                                        {{ res.name }}
                                    </div>
                                    <div
                                        class="truncate text-[10px] text-zinc-400"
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

                <!-- Right Navigation Links & Controls (Desktop) -->
                <div
                    class="flex flex-shrink-0 items-center gap-2.5 text-xs font-semibold sm:gap-4 sm:text-sm md:gap-5"
                >
                    <a
                        href="#about-kws"
                        class="hidden text-zinc-300 transition hover:text-white md:inline"
                    >
                        Tentang Kami
                    </a>
                    <a
                        href="#hubungi-kami"
                        class="hidden text-zinc-300 transition hover:text-white md:inline"
                    >
                        Kontak
                    </a>
                    <button
                        type="button"
                        class="hidden text-zinc-300 transition hover:text-white sm:inline"
                        @click="handleScrollToTree"
                    >
                        Pohon Silsilah
                    </button>
                    <button
                        type="button"
                        class="hidden text-zinc-300 transition hover:text-white sm:inline"
                        @click="handleScrollToFaq"
                    >
                        FAQ
                    </button>

                    <!-- Theme Toggle Switch Capsule (Reference Image 2) -->
                    <ThemeToggle />

                    <!-- Auth Links -->
                    <Link
                        v-if="canLogin && $page.props.auth?.user"
                        :href="route('dashboard')"
                        class="hidden rounded-full bg-[#FF5722] px-4 py-1.5 text-xs font-bold text-white shadow-md transition hover:bg-[#EA580C] sm:inline-block sm:px-5 sm:py-2 sm:text-sm"
                    >
                        Dashboard
                    </Link>
                    <Link
                        v-else-if="canLogin"
                        :href="route('login')"
                        class="hidden rounded-full border border-zinc-700 bg-zinc-800 px-4 py-1.5 text-xs font-bold text-white transition hover:bg-zinc-700 sm:inline-block sm:px-5 sm:py-2 sm:text-sm"
                    >
                        Masuk
                    </Link>

                    <!-- Mobile Menu Toggle Button -->
                    <button
                        type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-zinc-900/80 text-zinc-300 transition hover:text-white sm:hidden"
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
                class="mx-auto mt-2 max-w-sm rounded-2xl border border-white/15 bg-zinc-950/95 p-4 text-white shadow-2xl backdrop-blur-xl sm:hidden"
            >
                <div class="flex flex-col gap-3 text-sm font-semibold">
                    <a
                        href="#about-kws"
                        class="rounded-xl px-3 py-2 text-zinc-300 transition hover:bg-zinc-800 hover:text-white"
                        @click="isMobileMenuOpen = false"
                    >
                        Tentang Kami
                    </a>
                    <a
                        href="#hubungi-kami"
                        class="rounded-xl px-3 py-2 text-zinc-300 transition hover:bg-zinc-800 hover:text-white"
                        @click="isMobileMenuOpen = false"
                    >
                        Kontak
                    </a>
                    <button
                        type="button"
                        class="rounded-xl px-3 py-2 text-left text-zinc-300 transition hover:bg-zinc-800 hover:text-white"
                        @click="handleScrollToTree"
                    >
                        Pohon Silsilah
                    </button>
                    <button
                        type="button"
                        class="rounded-xl px-3 py-2 text-left text-zinc-300 transition hover:bg-zinc-800 hover:text-white"
                        @click="handleScrollToFaq"
                    >
                        FAQ
                    </button>

                    <div class="border-t border-white/10 pt-2">
                        <Link
                            v-if="canLogin && $page.props.auth?.user"
                            :href="route('dashboard')"
                            class="block w-full rounded-full bg-[#FF5722] py-2 text-center text-xs font-bold text-white shadow-md"
                        >
                            Dashboard
                        </Link>
                        <Link
                            v-else-if="canLogin"
                            :href="route('login')"
                            class="block w-full rounded-full border border-zinc-700 bg-zinc-800 py-2 text-center text-xs font-bold text-white"
                        >
                            Masuk
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
