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

const SLIDE_DURATION_MS = 700;

function easeInOutCubic(t: number): number {
    return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
}

// Module-level persistent state: preserves both target and live interpolated slide progress across Inertia remounts
const initialTabIndex = typeof window !== 'undefined' ? getIndexFromUrl() : 0;
const sharedActiveIndex = ref(initialTabIndex);
const sharedFromIndex = ref(initialTabIndex);
const sharedAnimatedIndex = ref(initialTabIndex);
const sharedSlideProgress = ref(1);
let slideRafId: number | null = null;

function animateActiveTabTo(targetIndex: number) {
    if (
        sharedActiveIndex.value === targetIndex &&
        sharedAnimatedIndex.value === targetIndex &&
        sharedSlideProgress.value >= 1
    ) {
        return;
    }

    const previousTarget = sharedActiveIndex.value;
    sharedActiveIndex.value = targetIndex;

    if (typeof window === 'undefined') {
        sharedFromIndex.value = targetIndex;
        sharedAnimatedIndex.value = targetIndex;
        sharedSlideProgress.value = 1;
        return;
    }

    const prefersReducedMotion =
        window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ??
        false;
    if (prefersReducedMotion) {
        if (slideRafId !== null) {
            cancelAnimationFrame(slideRafId);
            slideRafId = null;
        }
        sharedFromIndex.value = targetIndex;
        sharedAnimatedIndex.value = targetIndex;
        sharedSlideProgress.value = 1;
        return;
    }

    const fromIndex = sharedAnimatedIndex.value;
    if (Math.abs(targetIndex - fromIndex) < 0.001) {
        sharedFromIndex.value = targetIndex;
        sharedAnimatedIndex.value = targetIndex;
        sharedSlideProgress.value = 1;
        return;
    }

    if (slideRafId !== null) {
        cancelAnimationFrame(slideRafId);
        slideRafId = null;
    }

    sharedFromIndex.value = previousTarget;
    sharedSlideProgress.value = 0;
    const startTime = performance.now();

    const step = (now: number) => {
        const elapsed = now - startTime;
        const progress = Math.min(1, Math.max(0, elapsed / SLIDE_DURATION_MS));
        const eased = easeInOutCubic(progress);
        sharedAnimatedIndex.value =
            fromIndex + (targetIndex - fromIndex) * eased;
        sharedSlideProgress.value = eased;

        if (progress < 1) {
            slideRafId = requestAnimationFrame(step);
        } else {
            sharedFromIndex.value = targetIndex;
            sharedAnimatedIndex.value = targetIndex;
            sharedSlideProgress.value = 1;
            slideRafId = null;
        }
    };

    slideRafId = requestAnimationFrame(step);
}
</script>

<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import { useVirtualKeyboard } from '@/composables/useVirtualKeyboard';
import { router, usePage } from '@inertiajs/vue3';
import { HelpCircle, House, Images, Info } from 'lucide-vue-next';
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
    return Math.max(280, Math.min(window.innerWidth, 448) - 24);
}

// Immediately calculate the exact viewport width on client to prevent initial width discrepancy
const measuredWidth = ref(getClientNavWidth());

const navWidth = computed(() => measuredWidth.value);

// Sub-pixel center X coordinate of the sliding notch & floating circle in pixels
const activeX = computed(() => {
    const w = navWidth.value;
    const tabW = w / tabs.length;
    return Number(((sharedAnimatedIndex.value + 0.5) * tabW).toFixed(2));
});

// Sync smoothly whenever Inertia's page.url changes
watch(
    () => page.url,
    (newUrl) => {
        const nextIdx = getIndexFromUrl(newUrl);
        if (nextIdx !== sharedActiveIndex.value) {
            animateActiveTabTo(nextIdx);
        }
    },
    { immediate: true },
);

function handleTabClick(index: number) {
    if (sharedActiveIndex.value === index && tabs[index].id !== 'home') {
        return;
    }

    animateActiveTabTo(index);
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
    animateActiveTabTo(getIndexFromUrl());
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
    const mountedIdx = getIndexFromUrl(page.url);
    if (mountedIdx !== sharedActiveIndex.value) {
        animateActiveTabTo(mountedIdx);
    }

    if (navRef.value) {
        const trueWidth = navRef.value.offsetWidth;
        if (trueWidth > 0) {
            measuredWidth.value = trueWidth;
        }
    }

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
const fromTab = computed(() => tabs[sharedFromIndex.value] || activeTab.value);

const isCrossfadingIcon = computed(
    () =>
        sharedFromIndex.value !== activeIndex.value &&
        sharedSlideProgress.value < 1,
);

const outgoingCircleIconStyle = computed(() => {
    const pOut = Math.min(1, sharedSlideProgress.value / 0.45);
    const scale = (1 - 0.45 * pOut).toFixed(3);
    const ty = (-3 * pOut).toFixed(2);
    return {
        opacity: Number((1 - pOut).toFixed(3)),
        transform: `translate3d(0, ${ty}px, 0) scale(${scale})`,
    };
});

const incomingCircleIconStyle = computed(() => {
    if (!isCrossfadingIcon.value) {
        return {
            opacity: 1,
            transform: 'translate3d(0, 0, 0) scale(1)',
        };
    }
    const pIn = Math.min(
        1,
        Math.max(0, (sharedSlideProgress.value - 0.22) / 0.78),
    );
    const scale = (0.55 + 0.45 * pIn).toFixed(3);
    const ty = (4 * (1 - pIn)).toFixed(2);
    return {
        opacity: Number(pIn.toFixed(3)),
        transform: `translate3d(0, ${ty}px, 0) scale(${scale})`,
    };
});

function getRowIconStyle(idx: number) {
    const dist = Math.abs(sharedAnimatedIndex.value - idx);
    const reveal = Math.min(1, Math.max(0, (dist - 0.15) / 0.55));
    const scale = (0.5 + 0.5 * reveal).toFixed(3);
    const ty = (-4 * (1 - reveal)).toFixed(2);
    return {
        opacity: Number(reveal.toFixed(3)),
        transform: `translate3d(0, ${ty}px, 0) scale(${scale})`,
        pointerEvents: (reveal < 0.2 ? 'none' : 'auto') as 'none' | 'auto',
    };
}

function isLabelHighlighted(idx: number): boolean {
    return Math.abs(sharedAnimatedIndex.value - idx) < 0.45;
}
</script>

<template>
    <!-- Floating Bottom Navigation Bar (Mobile Native App Style - Hidden on Desktop >= md) -->
    <div
        class="pointer-events-none fixed inset-x-0 bottom-2.5 z-40 mx-auto flex w-full max-w-md select-none justify-center px-3 pb-[env(safe-area-inset-bottom,0px)] transition-all duration-300 ease-in-out md:hidden"
        :class="
            isKeyboardOpen
                ? 'pointer-events-none translate-y-24 opacity-0'
                : 'pointer-events-none translate-y-0 opacity-100'
        "
        data-mobile-bottom-nav="true"
    >
        <nav
            ref="navRef"
            class="pointer-events-auto relative flex h-[68px] w-full touch-none flex-col justify-between drop-shadow-[0_8px_24px_rgba(0,0,0,0.12)] filter dark:drop-shadow-[0_10px_30px_rgba(0,0,0,0.6)]"
            style="
                touch-action: none;
                -webkit-tap-highlight-color: transparent;
                outline: none;
            "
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
                        <!-- Sliding black scoop cutout (driven smoothly by module-level rAF curve) -->
                        <g
                            :style="{
                                transform: `translate3d(${activeX}px, 0, 0)`,
                                willChange: 'transform',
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
                class="pointer-events-none absolute -top-[16px] left-0 flex items-center justify-center"
                :style="{
                    transform: `translate3d(${activeX}px, 0, 0) translateX(-50%)`,
                    willChange: 'transform',
                }"
            >
                <!-- Elevated White Circular Button with Soft Shadow (Matching Reference) -->
                <div
                    class="flex h-[52px] w-[52px] items-center justify-center rounded-full bg-white p-1 shadow-[0_6px_18px_rgba(0,0,0,0.12),0_2px_4px_rgba(0,0,0,0.06)] transition-transform duration-300 active:scale-95 dark:bg-zinc-800 dark:shadow-[0_8px_22px_rgba(0,0,0,0.6)]"
                >
                    <!-- Tinted Inner Disc with Smooth Cross-fading Active Icon -->
                    <div
                        class="relative flex h-full w-full items-center justify-center rounded-full bg-[#1B4D20]/10 text-[#1B4D20] transition-colors duration-300 dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                    >
                        <component
                            :is="fromTab.icon"
                            v-if="
                                isCrossfadingIcon && sharedSlideProgress < 0.5
                            "
                            class="pointer-events-none absolute h-5 w-5 stroke-[2.2]"
                            :style="outgoingCircleIconStyle"
                        />
                        <component
                            :is="activeTab.icon"
                            class="h-5 w-5 stroke-[2.2]"
                            :style="incomingCircleIconStyle"
                        />
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- 3. TAB BUTTONS ROW (4 EQUAL COLUMNS)                           -->
            <!-- ============================================================== -->
            <div
                class="relative z-10 flex w-full items-center justify-between px-2 pb-0.5 pt-2.5"
            >
                <button
                    v-for="(tab, idx) in tabs"
                    :key="tab.id"
                    type="button"
                    class="group relative flex flex-1 select-none flex-col items-center justify-end py-1 text-center transition-all focus:outline-none focus:ring-0 active:outline-none"
                    style="
                        -webkit-tap-highlight-color: transparent;
                        outline: none;
                    "
                    :aria-label="getTabLabel(tab)"
                    :aria-current="activeIndex === idx ? 'page' : undefined"
                    @click="handleTabClick(idx)"
                >
                    <!-- Inactive Icon (Smoothly fades & scales in sync with the gliding notch) -->
                    <div
                        class="flex h-5 w-5 items-center justify-center text-zinc-400 group-hover:text-zinc-700 dark:text-zinc-500 dark:group-hover:text-zinc-200"
                        :style="getRowIconStyle(idx)"
                    >
                        <component
                            :is="tab.icon"
                            class="h-5 w-5 stroke-[1.8] transition-transform duration-200 group-hover:scale-105"
                        />
                    </div>

                    <!-- Label (Bold dark when notch arrives, smooth color transition) -->
                    <span
                        class="mt-1 whitespace-nowrap text-center leading-none transition-all duration-300 ease-out"
                        :class="[
                            isLabelHighlighted(idx)
                                ? 'text-[11px] font-bold tracking-tight text-zinc-950 dark:text-white'
                                : 'text-[10px] font-medium text-zinc-500 group-hover:text-zinc-800 dark:text-zinc-400 dark:group-hover:text-zinc-200',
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
                class="pointer-events-none relative z-10 mx-auto mb-1.5 h-1 w-28 select-none rounded-full bg-zinc-300/80 dark:bg-zinc-700/80"
                aria-hidden="true"
            />
        </nav>
    </div>
</template>
