<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';

interface Props {
    /**
     * Optional custom icon image URL if provided later by the user.
     */
    iconSrc?: string;
    /**
     * Brand text to display (default: 'KWS')
     */
    brandText?: string;
    /**
     * Minimum display time in milliseconds.
     * Default: 2400ms (2.4s) to allow letter entrance animation
     * and page assets to buffer cleanly.
     */
    minDuration?: number;
}

const props = withDefaults(defineProps<Props>(), {
    iconSrc: '',
    brandText: 'KWS',
    minDuration: 2400,
});

const emit = defineEmits<{
    (e: 'finished'): void;
}>();

const isLeaving = ref(false);
const isDestroyed = ref(false);
const progressPercent = ref(0);

const startTime = Date.now();
let progressTimer: number | null = null;

function triggerFinish() {
    if (isLeaving.value || isDestroyed.value) {
        return;
    }

    const elapsed = Date.now() - startTime;
    const remainingTime = Math.max(0, props.minDuration - elapsed);

    setTimeout(() => {
        progressPercent.value = 100;
        if (progressTimer) {
            clearInterval(progressTimer);
        }

        // Brief delay at 100% completion before smooth fade-out
        setTimeout(() => {
            isLeaving.value = true;
            // 700ms smooth fade transition before unmounting
            setTimeout(() => {
                isDestroyed.value = true;
                document.body.style.overflow = '';
                emit('finished');
            }, 700);
        }, 220);
    }, remainingTime);
}

onMounted(() => {
    // Lock scroll during preloader
    document.body.style.overflow = 'hidden';

    // Progress bar incremental tracker
    const intervalTime = 30;
    const step = 100 / (props.minDuration / intervalTime);
    progressTimer = window.setInterval(() => {
        if (progressPercent.value < 96) {
            progressPercent.value = Math.min(
                96,
                Math.round(progressPercent.value + step),
            );
        }
    }, intervalTime);

    if (document.readyState === 'complete') {
        triggerFinish();
    } else {
        window.addEventListener('load', triggerFinish, { once: true });
        // Fallback max wait 3.5s in case external video assets or slow networks hang
        setTimeout(triggerFinish, 3500);
    }
});

onUnmounted(() => {
    if (progressTimer) {
        clearInterval(progressTimer);
    }
    document.body.style.overflow = '';
});
</script>

<template>
    <div
        v-if="!isDestroyed"
        class="fixed inset-0 z-[9999] flex select-none flex-col items-center justify-between bg-[#04060d] px-6 py-12 transition-all duration-700 ease-out sm:py-16"
        :class="[
            isLeaving
                ? 'pointer-events-none scale-105 opacity-0'
                : 'scale-100 opacity-100',
        ]"
        aria-label="Memuat Silsilah Kumpulan Wargi Sukapura (KWS)"
        role="status"
    >
        <!-- Top Spacer (Clean, no badges) -->
        <div class="h-8 w-full"></div>

        <!-- Center: Iconic Layered Logo + Animated KWS Brand Typography -->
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

            <!-- Layered Geometric Icon with KWS Sunset Landing Page Palette -->
            <div v-else class="relative mb-7 flex items-center justify-center">
                <!-- Warm Ambient Sunset Glow behind the Icon -->
                <div
                    class="absolute -inset-10 animate-pulse rounded-full bg-gradient-to-r from-[#FF5722]/40 via-amber-500/35 to-[#E11D48]/35 opacity-80 blur-3xl"
                    style="animation-duration: 2.8s"
                ></div>

                <!-- 3 Overlapping Rounded Hexagons with Organic Wave & Floating Animation -->
                <svg
                    class="icon-floating relative h-20 w-44 sm:h-24 sm:w-52"
                    viewBox="0 0 200 90"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <defs>
                        <!-- KWS Sunset Orange Palette 1 (Left - Bright Coral / Amber) -->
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

                        <!-- KWS Sunset Orange Palette 2 (Middle - Signature KWS Deep Orange) -->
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

                        <!-- KWS Sunset Orange Palette 3 (Right - Terracotta / Deep Crimson) -->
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
                        fill="url(#kwsSunset1)"
                        filter="url(#hexShadow)"
                    />

                    <!-- Hexagon 2 (Middle - Signature KWS Deep Orange Layer) -->
                    <path
                        class="shape-wave-2"
                        d="M92 15 C96 10, 104 10, 108 15 L134 38 C138 41, 138 49, 134 52 L108 75 C104 80, 96 80, 92 75 L66 52 C62 49, 62 41, 66 38 Z"
                        fill="url(#kwsSunset2)"
                        filter="url(#hexShadow)"
                    />

                    <!-- Hexagon 3 (Right - Terracotta / Deep Sunset Layer) -->
                    <path
                        class="shape-wave-3"
                        d="M152 15 C156 10, 164 10, 168 15 L194 38 C198 41, 198 49, 194 52 L168 75 C164 80, 156 80, 152 75 L126 52 C122 49, 122 41, 126 38 Z"
                        fill="url(#kwsSunset3)"
                        filter="url(#hexShadow)"
                    />
                </svg>
            </div>

            <!-- Staggered Animated KWS Brand Typography -->
            <div class="relative flex items-center justify-center">
                <!-- Warm Glow radiating behind typography -->
                <div
                    class="absolute -inset-8 animate-pulse rounded-full bg-gradient-to-r from-[#FF5722]/30 via-amber-500/25 to-[#E11D48]/25 opacity-70 blur-2xl"
                    style="animation-duration: 2.6s"
                ></div>

                <!-- Animated Container with Staggered Entrance per Letter -->
                <div
                    class="kws-container relative flex items-center justify-center space-x-1 sm:space-x-2"
                >
                    <!-- Letter K Wrapper (Enters 1st at 0.12s) -->
                    <div class="letter-entry letter-k">
                        <span
                            class="kws-char text-5xl font-black uppercase tracking-[0.2em] sm:text-6xl md:text-7xl"
                        >
                            K
                        </span>
                    </div>

                    <!-- Letter W Wrapper (Enters 2nd at 0.32s) -->
                    <div class="letter-entry letter-w">
                        <span
                            class="kws-char text-5xl font-black uppercase tracking-[0.2em] sm:text-6xl md:text-7xl"
                        >
                            W
                        </span>
                    </div>

                    <!-- Letter S Wrapper (Enters 3rd at 0.52s) -->
                    <div class="letter-entry letter-s">
                        <span
                            class="kws-char text-5xl font-black uppercase tracking-[0.2em] sm:text-6xl md:text-7xl"
                        >
                            S
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom: Radial Dot Spinner, LOADING Text & Smooth Minimalist Progress Line -->
        <div class="flex flex-col items-center justify-center gap-3 pb-4">
            <!-- Native iOS-Style 12-Dot Radial Spinner in KWS Sunset Orange -->
            <div class="relative flex h-6 w-6 items-center justify-center">
                <svg
                    class="h-5 w-5 animate-spin text-[#FF5722] drop-shadow-[0_0_10px_rgba(255,87,34,0.7)]"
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
                class="animate-pulse text-[10px] font-bold uppercase tracking-[0.42em] text-zinc-400"
            >
                L O A D I N G
            </span>

            <!-- Minimalist Slim Progress Bar (Shows Preparation of Page Assets) -->
            <div
                class="mt-1 h-0.5 w-28 overflow-hidden rounded-full bg-white/10 sm:w-36"
            >
                <div
                    class="h-full rounded-full bg-gradient-to-r from-[#FF5722] to-amber-400 transition-all duration-150 ease-out"
                    :style="{ width: `${progressPercent}%` }"
                ></div>
            </div>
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
        filter: drop-shadow(0 0 10px rgba(255, 87, 34, 0.55));
    }
}

/* Staggered Entrance per Letter Wrapper */
.letter-entry {
    display: inline-flex;
    opacity: 0;
    transform: translateY(24px) scale(0.9);
    filter: blur(6px);
    animation: letterIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.letter-k {
    animation-delay: 0.12s;
}

.letter-w {
    animation-delay: 0.32s;
}

.letter-s {
    animation-delay: 0.52s;
}

@keyframes letterIn {
    0% {
        opacity: 0;
        transform: translateY(24px) scale(0.9);
        filter: blur(6px);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
        filter: blur(0px);
    }
}

/* Container gentle float after letters have entered */
.kws-container {
    animation: kwsGentleFloat 3.4s ease-in-out infinite 0.9s;
}

@keyframes kwsGentleFloat {
    0%,
    100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-4px);
    }
}

/* KWS Character Styling & Continuous Shimmer */
.kws-char {
    display: inline-block;
    color: #ffffff;
    background: linear-gradient(
        105deg,
        #ffffff 0%,
        #ffe4d6 20%,
        #ff7a33 45%,
        #ffe4d6 70%,
        #ffffff 100%
    );
    background-size: 250% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 4px 18px rgba(255, 87, 34, 0.45));
    animation: charShimmer 3.8s ease-in-out infinite 0.9s;
}

@keyframes charShimmer {
    0% {
        background-position: 100% 0;
    }
    100% {
        background-position: -100% 0;
    }
}
</style>
