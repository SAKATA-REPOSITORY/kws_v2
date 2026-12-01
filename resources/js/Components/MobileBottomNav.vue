<script lang="ts">
import { ref } from 'vue';

function getIndexFromUrl(urlPath?: string): number {
    const raw =
        urlPath ||
        (typeof window !== 'undefined'
            ? window.location.pathname + window.location.hash
            : '/');
    if (
        raw.startsWith('/tentang-kami') ||
        raw.startsWith('/tentang') ||
        raw.startsWith('/about')
    )
        return 1;
    if (raw.startsWith('/galeri') || raw.startsWith('/gallery')) return 2;
    if (raw.startsWith('/faq')) return 3;
    return 0;
}

// Module-level persistent state: preserves tab position across SPA page component remounts
const sharedActiveIndex = ref(
    typeof window !== 'undefined' ? getIndexFromUrl() : 0,
);
</script>

<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import { useVirtualKeyboard } from '@/composables/useVirtualKeyboard';
import { router, usePage } from '@inertiajs/vue3';
import {
    HelpCircle,
    House,
    Images,
    Info,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, watch } from 'vue';

const { t, currentLocale } = useLocale();
const page = usePage();

interface NavTab {
    id: string;
    labelKey?: string;
    fallbackLabel: string;
    icon: any;
    path: string;
}

const tabs: NavTab[] = [
    {
        id: 'home',
        labelKey: 'nav_home',
        fallbackLabel: 'Beranda',
        icon: House,
        path: '/',
    },
    {
        id: 'about',
        labelKey: 'nav_about',
        fallbackLabel: 'Tentang',
        icon: Info,
        path: '/tentang-kami',
    },
    {
        id: 'gallery',
        labelKey: 'nav_gallery',
        fallbackLabel: 'Galeri',
        icon: Images,
        path: '/galeri',
    },
    {
        id: 'faq',
        labelKey: 'nav_faq',
        fallbackLabel: 'FAQ',
        icon: HelpCircle,
        path: '/faq',
    },
];

const activeIndex = sharedActiveIndex;
const navRef = ref<HTMLElement | null>(null);

function getClientNavWidth(): number {
    if (typeof window === 'undefined') return 360;
    // Navbar container is w-full max-w-md (448px) with px-3 (24px horizontal padding)
    return Math.min(Math.max(280, window.innerWidth - 24), 448);
}

// Immediately calculate the exact viewport width on client to prevent initial width discrepancy
const measuredWidth = ref(getClientNavWidth());

// Instance-scoped animation flag: starts false on every page mount to avoid width-adjustment sliding glitches
const isAnimationReady = ref(false);

const navWidth = computed(() => measuredWidth.value);

// Center X coordinate of active tab in pixels for the SVG scoop
const activeX = computed(() => {
    const w = navWidth.value;
    const tabW = w / tabs.length;
    return Math.round((activeIndex.value + 0.5) * tabW);
});

// Sync immediately whenever Inertia's page.url changes
watch(
    () => page.url,
    (newUrl) => {
        sharedActiveIndex.value = getIndexFromUrl(newUrl);
    },
    { immediate: true },
);

function handleTabClick(index: number) {
    if (sharedActiveIndex.value === index && tabs[index].id !== 'home') {
        return;
    }

    sharedActiveIndex.value = index;
    const target = tabs[index];

    if (target.id === 'home') {
        if (
            typeof window !== 'undefined' &&
            window.location.pathname === '/' &&
            !window.location.hash
        ) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            router.visit('/', {
                onSuccess: () => {
                    if (typeof window !== 'undefined') {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },
            });
        }
        return;
    }

    router.visit(target.path);
}

function getTabLabel(tab: NavTab): string {
    if (tab.id === 'about') {
        const lang = currentLocale.value;
        if (lang === 'en') return 'About';
        if (lang === 'su') return 'Ngeunaan';
        return 'Tentang';
    }
    if (tab.labelKey) {
        return t(tab.labelKey) || tab.fallbackLabel;
    }
    return tab.fallbackLabel;
}

function onUrlEvent() {
    sharedActiveIndex.value = getIndexFromUrl();
}

function onResize() {
    if (navRef.value) {
        const trueWidth = navRef.value.offsetWidth;
        if (trueWidth > 0) {
            measuredWidth.value = trueWidth;
        }
    }
}

onMounted(() => {
    sharedActiveIndex.value = getIndexFromUrl(page.url);

    if (navRef.value) {
        const trueWidth = navRef.value.offsetWidth;
        if (trueWidth > 0) {
            measuredWidth.value = trueWidth;
        }
    }

    // Wait until initial static paint has fully rendered before enabling slide transition
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            setTimeout(() => {
                isAnimationReady.value = true;
            }, 60);
        });
    });

    window.addEventListener('popstate', onUrlEvent);
    window.addEventListener('hashchange', onUrlEvent);
    window.addEventListener('resize', onResize);
});

onUnmounted(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('popstate', onUrlEvent);
        window.removeEventListener('hashchange', onUrlEvent);
        window.removeEventListener('resize', onResize);
    }
});

const { isKeyboardOpen } = useVirtualKeyboard();

const activeTab = computed(() => tabs[activeIndex.value] || tabs[0]);
</script>

<template>
    <!-- Floating Bottom Navigation Bar (Mobile Native App Style - Hidden on Desktop >= md) -->
    <div
        class="pointer-events-none fixed inset-x-0 bottom-2.5 z-40 mx-auto flex w-full max-w-md justify-center px-3 pb-[env(safe-area-inset-bottom,0px)] md:hidden select-none transition-all duration-300 ease-in-out"
        :class="
            isKeyboardOpen
                ? 'pointer-events-none translate-y-24 opacity-0'
                : 'pointer-events-none translate-y-0 opacity-100'
        "
        data-mobile-bottom-nav="true"
    >
        <nav
            ref="navRef"
            class="pointer-events-auto relative flex h-[68px] w-full flex-col justify-between filter drop-shadow-[0_8px_24px_rgba(0,0,0,0.12)] dark:drop-shadow-[0_10px_30px_rgba(0,0,0,0.6)] touch-none"
            style="touch-action: none; -webkit-tap-highlight-color: transparent; outline: none;"
            aria-label="Navigasi Menu Mobile"
        >
            <!-- ============================================================== -->
            <!-- 1. DYNAMIC SVG BACKGROUND WITH ANIMATED DOWNWARD SCOOP CUTOUT  -->
            <!-- ============================================================== -->
            <svg
                class="pointer-events-none absolute inset-0 h-full w-full overflow-visible"
                :viewBox="`0 0 ${navWidth} 68`"
                fill="none"
            >
                <defs>
                    <!-- Unique Mask for Cutting Out the Downward Scoop -->
                    <mask id="kws-mobile-nav-scoop-mask">
                        <!-- Solid white base rectangle covering entire navbar (shown) -->
                        <rect
                            x="0"
                            y="0"
                            :width="navWidth"
                            height="68"
                            rx="28"
                            fill="white"
                        />
                        <!-- Sliding black scoop cutout (hidden / cut out) -->
                        <g
                            :style="{
                                transform: `translateX(${activeX}px)`,
                                transition: isAnimationReady
                                    ? 'transform 380ms cubic-bezier(0.34, 1.25, 0.64, 1)'
                                    : 'none',
                            }"
                        >
                            <path
                                d="M -44,-4 L -44,0 C -30,0 -20,33 0,33 C 20,33 30,0 44,0 L 44,-4 Z"
                                fill="black"
                            />
                        </g>
                    </mask>
                </defs>

                <!-- Navbar Solid Body (Masked so the scoop is a 100% transparent cutout) -->
                <rect
                    x="0"
                    y="0"
                    :width="navWidth"
                    height="68"
                    rx="28"
                    class="fill-white dark:fill-zinc-900"
                    mask="url(#kws-mobile-nav-scoop-mask)"
                />

                <!-- Subtle Outer Contour Border Tracing the Navbar Body -->
                <rect
                    x="0.6"
                    y="0.6"
                    :width="Math.max(0, navWidth - 1.2)"
                    height="66.8"
                    rx="27.4"
                    fill="none"
                    class="stroke-zinc-200/80 dark:stroke-zinc-800/80"
                    stroke-width="1.2"
                    mask="url(#kws-mobile-nav-scoop-mask)"
                />
            </svg>

            <!-- ============================================================== -->
            <!-- 2. FLOATING WHITE CIRCULAR BUTTON (PROTRUDING ABOVE THE SCOOP) -->
            <!-- ============================================================== -->
            <div
                class="pointer-events-none absolute -top-[16px] flex items-center justify-center"
                :style="{
                    left: `${(activeIndex * 25) + 12.5}%`,
                    transform: 'translateX(-50%)',
                    transition: isAnimationReady
                        ? 'left 380ms cubic-bezier(0.34, 1.25, 0.64, 1)'
                        : 'none',
                }"
            >
                <!-- Elevated White Circular Button with Soft Shadow (Matching Reference) -->
                <div
                    class="flex h-[52px] w-[52px] items-center justify-center rounded-full bg-white p-1 shadow-[0_6px_18px_rgba(0,0,0,0.12),0_2px_4px_rgba(0,0,0,0.06)] transition-transform duration-300 active:scale-95 dark:bg-zinc-800 dark:shadow-[0_8px_22px_rgba(0,0,0,0.6)]"
                >
                    <!-- Tinted Inner Disc with the Active Icon -->
                    <div
                        class="flex h-full w-full items-center justify-center rounded-full bg-[#1B4D20]/10 text-[#1B4D20] transition-colors duration-300 dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                    >
                        <component
                            :is="activeTab.icon"
                            class="h-5 w-5 stroke-[2.2] transition-transform duration-300"
                        />
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- 3. TAB BUTTONS ROW (4 EQUAL COLUMNS)                           -->
            <!-- ============================================================== -->
            <div class="relative z-10 flex w-full items-center justify-between px-2 pt-2.5 pb-0.5">
                <button
                    v-for="(tab, idx) in tabs"
                    :key="tab.id"
                    type="button"
                    class="group relative flex flex-1 flex-col items-center justify-end py-1 text-center transition-all select-none focus:outline-none focus:ring-0 active:outline-none"
                    style="-webkit-tap-highlight-color: transparent; outline: none;"
                    :aria-label="getTabLabel(tab)"
                    :aria-current="activeIndex === idx ? 'page' : undefined"
                    @click="handleTabClick(idx)"
                >
                    <!-- Inactive Icon (Fades out when tab becomes active so it doesn't clash) -->
                    <div
                        class="flex h-5 w-5 items-center justify-center transition-all duration-200"
                        :class="[
                            activeIndex === idx
                                ? 'opacity-0 scale-50 pointer-events-none -translate-y-1'
                                : 'opacity-100 text-zinc-400 group-hover:text-zinc-700 dark:text-zinc-500 dark:group-hover:text-zinc-200 group-hover:scale-105',
                        ]"
                    >
                        <component
                            :is="tab.icon"
                            class="h-5 w-5 stroke-[1.8] transition-transform"
                        />
                    </div>

                    <!-- Label (Bold dark on active tab, neat grey on inactive) -->
                    <span
                        class="mt-1 text-center leading-none whitespace-nowrap transition-all duration-200"
                        :class="[
                            activeIndex === idx
                                ? 'font-bold text-[11px] text-zinc-950 dark:text-white tracking-tight'
                                : 'font-medium text-[10px] text-zinc-500 group-hover:text-zinc-800 dark:text-zinc-400 dark:group-hover:text-zinc-200',
                        ]"
                    >
                        {{ getTabLabel(tab) }}
                    </span>
                </button>
            </div>

            <!-- ============================================================== -->
            <!-- 4. iOS HOME INDICATOR BAR (AUTHENTIC NATIVE APP TOUCH)         -->
            <!-- ============================================================== -->
            <div
                class="relative z-10 mx-auto mb-1.5 h-1 w-28 rounded-full bg-zinc-300/80 dark:bg-zinc-700/80 pointer-events-none select-none"
                aria-hidden="true"
            />
        </nav>
    </div>
</template>
