<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';

interface Props {
    /**
     * Optional custom icon image URL.
     * When user sends their custom icon file later, pass the URL here.
     */
    iconSrc?: string;
    /**
     * Color theme for the preloader logo:
     * 'brand' uses KWS signature orange & amber sunset gradient from landing page (default)
     * 'cyan' uses the reference cyan/blue palette
     */
    colorScheme?: 'brand' | 'cyan';
    /**
     * Text displayed below the logo (default: 'KWS' - uppercase capslock)
     */
    brandText?: string;
    /**
     * Optional subtitle displayed below the brand text
     */
    subtitle?: string;
    /**
     * Minimum display time in milliseconds to prevent flashing (default: 850ms)
     */
    minDuration?: number;
}

const props = withDefaults(defineProps<Props>(), {
    iconSrc: '',
    colorScheme: 'brand',
    brandText: 'KWS',
    subtitle: 'Silsilah & Trah Sukopuro',
    minDuration: 850,
});

const emit = defineEmits<{
    (e: 'finished'): void;
}>();

const isLeaving = ref(false);
const isDestroyed = ref(false);

const startTime = Date.now();

function finishLoading() {
    if (isLeaving.value || isDestroyed.value) {
        return;
    }

    const elapsed = Date.now() - startTime;
    const remainingTime = Math.max(0, props.minDuration - elapsed);

    setTimeout(() => {
        isLeaving.value = true;
        // Wait for exit transition (600ms) before unmounting completely
        setTimeout(() => {
            isDestroyed.value = true;
            document.body.style.overflow = '';
            emit('finished');
        }, 600);
    }, remainingTime);
}

onMounted(() => {
    // Lock scroll while preloader is active
    document.body.style.overflow = 'hidden';

    if (document.readyState === 'complete') {
        finishLoading();
    } else {
        window.addEventListener('load', finishLoading, { once: true });
        // Fallback max wait 2.5s in case external assets or slow networks hang
        setTimeout(finishLoading, 2500);
    }
});

onUnmounted(() => {
    document.body.style.overflow = '';
});
</script>

<template>
    <div
        v-if="!isDestroyed"
        class="duration-600 fixed inset-0 z-[9999] flex select-none flex-col items-center justify-between bg-[#06080e] px-6 py-12 transition-all ease-out sm:py-16"
        :class="[
            isLeaving
                ? 'pointer-events-none scale-105 opacity-0'
                : 'scale-100 opacity-100',
        ]"
        aria-label="Memuat KWS Silsilah"
        role="status"
    >
        <!-- Top Spacer (with subtle brand pill) -->
        <div class="flex h-8 w-full items-center justify-center">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-white/5 bg-white/[0.03] px-3.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-zinc-400 backdrop-blur-md"
            >
                <span
                    class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#FF5722] shadow-[0_0_8px_#FF5722]"
                ></span>
                KWS Official Portal
            </span>
        </div>

        <!-- Center: Animated Brand Icon & Capslock KWS Typography -->
        <div class="flex flex-col items-center justify-center text-center">
            <!-- Custom Image Icon if provided by user -->
            <div
                v-if="iconSrc"
                class="relative mb-6 flex h-28 w-28 items-center justify-center transition-transform duration-500 hover:scale-105"
            >
                <div
                    class="absolute inset-0 animate-pulse rounded-full bg-[#FF5722]/30 blur-2xl"
                ></div>
                <img
                    :src="iconSrc"
                    alt="KWS Logo"
                    class="relative h-full w-full object-contain drop-shadow-2xl"
                />
            </div>

            <!-- Layered Geometric Icon with KWS Landing Page Sunset Gradient -->
            <div v-else class="relative mb-8 flex items-center justify-center">
                <!-- Warm Amber & Orange Ambient Glow -->
                <div
                    class="absolute -inset-8 rounded-full opacity-70 blur-3xl"
                    :class="
                        colorScheme === 'brand'
                            ? 'animate-pulse bg-gradient-to-r from-[#FF5722]/40 via-amber-500/35 to-[#E11D48]/35'
                            : 'animate-pulse bg-gradient-to-r from-cyan-400/35 via-blue-500/30 to-indigo-600/35'
                    "
                    style="animation-duration: 3s"
                ></div>

                <!-- 3 Overlapping Rounded Hexagons with Organic Floating Waves -->
                <svg
                    class="icon-floating h-22 sm:h-26 relative w-48 sm:w-56"
                    viewBox="0 0 200 90"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <defs>
                        <!-- KWS Signature Sunset Orange Palette (Matches Landing Page) -->
                        <linearGradient
                            id="kwsSunset1"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#FFA040" />
                            <stop offset="45%" stop-color="#FF6B2B" />
                            <stop offset="100%" stop-color="#FF5722" />
                        </linearGradient>

                        <linearGradient
                            id="kwsSunset2"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#FF5722" />
                            <stop offset="60%" stop-color="#EA580C" />
                            <stop offset="100%" stop-color="#C2410C" />
                        </linearGradient>

                        <linearGradient
                            id="kwsSunset3"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#C2410C" />
                            <stop offset="60%" stop-color="#9A3412" />
                            <stop offset="100%" stop-color="#691605" />
                        </linearGradient>

                        <!-- Cyan/Blue Alternative Palette -->
                        <linearGradient
                            id="kwsCyan1"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#00E5FF" />
                            <stop offset="100%" stop-color="#00B8F5" />
                        </linearGradient>
                        <linearGradient
                            id="kwsCyan2"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#0091FF" />
                            <stop offset="100%" stop-color="#0066FF" />
                        </linearGradient>
                        <linearGradient
                            id="kwsCyan3"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#0047D4" />
                            <stop offset="100%" stop-color="#002275" />
                        </linearGradient>

                        <!-- Soft Drop Shadow with Warm Glow -->
                        <filter
                            id="hexShadow"
                            x="-20%"
                            y="-20%"
                            width="140%"
                            height="140%"
                        >
                            <feDropShadow
                                dx="1"
                                dy="5"
                                stdDeviation="4"
                                flood-color="#000000"
                                flood-opacity="0.5"
                            />
                        </filter>
                    </defs>

                    <!-- Hexagon 1 (Left - Bright Coral / Amber Layer) -->
                    <path
                        class="shape-wave-1"
                        d="M32 15 C36 10, 44 10, 48 15 L74 38 C78 41, 78 49, 74 52 L48 75 C44 80, 36 80, 32 75 L6 52 C2 49, 2 41, 6 38 Z"
                        :fill="
                            colorScheme === 'brand'
                                ? 'url(#kwsSunset1)'
                                : 'url(#kwsCyan1)'
                        "
                        filter="url(#hexShadow)"
                    />

                    <!-- Hexagon 2 (Middle - Signature KWS Deep Orange Layer) -->
                    <path
                        class="shape-wave-2"
                        d="M92 15 C96 10, 104 10, 108 15 L134 38 C138 41, 138 49, 134 52 L108 75 C104 80, 96 80, 92 75 L66 52 C62 49, 62 41, 66 38 Z"
                        :fill="
                            colorScheme === 'brand'
                                ? 'url(#kwsSunset2)'
                                : 'url(#kwsCyan2)'
                        "
                        filter="url(#hexShadow)"
                    />

                    <!-- Hexagon 3 (Right - Terracotta / Deep Sunset Layer) -->
                    <path
                        class="shape-wave-3"
                        d="M152 15 C156 10, 164 10, 168 15 L194 38 C198 41, 198 49, 194 52 L168 75 C164 80, 156 80, 152 75 L126 52 C122 49, 122 41, 126 38 Z"
                        :fill="
                            colorScheme === 'brand'
                                ? 'url(#kwsSunset3)'
                                : 'url(#kwsCyan3)'
                        "
                        filter="url(#hexShadow)"
                    />
                </svg>
            </div>

            <!-- Brand Typography: 'KWS' (CAPSLOCK + Shimmering Gradient Animation) -->
            <div class="relative space-y-2">
                <!-- Warm Subtle Aura behind KWS text -->
                <div
                    class="absolute -inset-4 animate-pulse rounded-full bg-[#FF5722]/15 blur-xl"
                ></div>

                <h1
                    class="kws-shimmer-text relative font-sans text-5xl font-black uppercase tracking-[0.28em] sm:text-6xl"
                    style="
                        font-family:
                            system-ui,
                            -apple-system,
                            BlinkMacSystemFont,
                            'Segoe UI',
                            Roboto,
                            sans-serif;
                    "
                >
                    {{ brandText }}
                </h1>

                <p
                    v-if="subtitle"
                    class="relative text-xs font-semibold uppercase tracking-[0.28em] text-zinc-400 drop-shadow"
                >
                    {{ subtitle }}
                </p>
            </div>
        </div>

        <!-- Bottom: Radial Dot Spinner & 'L O A D I N G' (Themed with Warm Glow) -->
        <div class="flex flex-col items-center justify-center gap-3.5 pb-4">
            <!-- Native iOS-Style 12-Dot Radial Spinner in KWS Sunset Orange -->
            <div class="relative flex h-6 w-6 items-center justify-center">
                <svg
                    class="h-5 w-5 animate-spin text-[#FF5722] drop-shadow-[0_0_8px_rgba(255,87,34,0.6)]"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    style="animation-duration: 0.85s"
                >
                    <!-- 12 Radial Dots arranged in a circle with decreasing opacities -->
                    <circle
                        cx="12"
                        cy="2.5"
                        r="1.3"
                        fill="currentColor"
                        opacity="1.0"
                    />
                    <circle
                        cx="16.75"
                        cy="3.77"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.91"
                    />
                    <circle
                        cx="20.23"
                        cy="7.25"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.83"
                    />
                    <circle
                        cx="21.5"
                        cy="12"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.75"
                    />
                    <circle
                        cx="20.23"
                        cy="16.75"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.66"
                    />
                    <circle
                        cx="16.75"
                        cy="20.23"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.58"
                    />
                    <circle
                        cx="12"
                        cy="21.5"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.5"
                    />
                    <circle
                        cx="7.25"
                        cy="20.23"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.41"
                    />
                    <circle
                        cx="3.77"
                        cy="16.75"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.33"
                    />
                    <circle
                        cx="2.5"
                        cy="12"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.25"
                    />
                    <circle
                        cx="3.77"
                        cy="7.25"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.16"
                    />
                    <circle
                        cx="7.25"
                        cy="3.77"
                        r="1.3"
                        fill="currentColor"
                        opacity="0.08"
                    />
                </svg>
            </div>

            <!-- LOADING text with wide letter-spacing -->
            <span
                class="animate-pulse text-[10px] font-bold uppercase tracking-[0.4em] text-zinc-400"
            >
                L O A D I N G
            </span>
        </div>
    </div>
</template>

<style scoped>
/* Icon Floating & Breathing Animation */
.icon-floating {
    animation: iconFloat 3.2s ease-in-out infinite;
    transform-origin: center;
}

@keyframes iconFloat {
    0%,
    100% {
        transform: translateY(0px) scale(1);
    }
    50% {
        transform: translateY(-5px) scale(1.02);
    }
}

/* Staggered Organic Wave for the 3 Layered Shapes */
.shape-wave-1 {
    animation: shapeWave 3s ease-in-out infinite;
}
.shape-wave-2 {
    animation: shapeWave 3s ease-in-out 0.25s infinite;
}
.shape-wave-3 {
    animation: shapeWave 3s ease-in-out 0.5s infinite;
}

@keyframes shapeWave {
    0%,
    100% {
        opacity: 0.95;
    }
    50% {
        opacity: 1;
        filter: drop-shadow(0 0 8px rgba(255, 87, 34, 0.45));
    }
}

/* Shimmering Gradient Text Animation for KWS */
.kws-shimmer-text {
    background: linear-gradient(
        90deg,
        #ffffff 0%,
        #ffe0d3 20%,
        #ff7a33 40%,
        #ffffff 60%,
        #ffe0d3 80%,
        #ffffff 100%
    );
    background-size: 250% 100%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shimmerSweep 3.5s ease-in-out infinite;
    display: inline-block;
}

@keyframes shimmerSweep {
    0% {
        background-position: 100% 0;
    }
    100% {
        background-position: -100% 0;
    }
}
</style>
