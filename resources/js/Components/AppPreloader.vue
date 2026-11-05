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
     * Default: 2400ms (2.4s) to allow letter-by-letter entrance animation
     * to play smoothly while preparing background assets/video.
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
        aria-label="Memuat KWS Silsilah"
        role="status"
    >
        <!-- Top Clearance Spacer -->
        <div class="h-8 w-full"></div>

        <!-- Center: Pure KWS Branding with Sequential Staggered Letter Entrance -->
        <div class="flex flex-col items-center justify-center text-center">
            <!-- Custom Image Icon if provided later by user -->
            <div
                v-if="iconSrc"
                class="relative mb-6 flex h-24 w-24 items-center justify-center transition-transform duration-500 hover:scale-105"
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

            <!-- Main KWS Typography (Only KWS, Animated Per Letter on Entrance) -->
            <div class="relative flex items-center justify-center">
                <!-- Warm Sunset Glow radiating behind the letters -->
                <div
                    class="absolute -inset-10 animate-pulse rounded-full bg-gradient-to-r from-[#FF5722]/40 via-amber-500/30 to-[#E11D48]/30 opacity-80 blur-3xl"
                    style="animation-duration: 2.5s"
                ></div>

                <!-- Animated Container for KWS with subtle floating after entry -->
                <div
                    class="kws-container relative flex items-center justify-center"
                >
                    <!-- Letter K (Enters 1st at 0.15s) -->
                    <span
                        class="letter-anim letter-k kws-letter inline-block font-sans text-6xl font-black uppercase tracking-[0.25em] text-white drop-shadow-[0_10px_35px_rgba(255,87,34,0.4)] sm:text-7xl md:text-8xl lg:text-9xl"
                    >
                        K
                    </span>

                    <!-- Letter W (Enters 2nd at 0.45s) -->
                    <span
                        class="letter-anim letter-w kws-letter inline-block font-sans text-6xl font-black uppercase tracking-[0.25em] text-white drop-shadow-[0_10px_35px_rgba(255,87,34,0.4)] sm:text-7xl md:text-8xl lg:text-9xl"
                    >
                        W
                    </span>

                    <!-- Letter S (Enters 3rd at 0.75s) -->
                    <span
                        class="letter-anim letter-s kws-letter inline-block font-sans text-6xl font-black uppercase tracking-[0.25em] text-white drop-shadow-[0_10px_35px_rgba(255,87,34,0.4)] sm:text-7xl md:text-8xl lg:text-9xl"
                    >
                        S
                    </span>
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
/* Sequential Staggered Letter Entrance Animation */
.letter-anim {
    opacity: 0;
    transform: translateY(35px) scale(0.85);
    filter: blur(8px);
    animation: letterEntrance 0.75s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.letter-k {
    animation-delay: 0.15s;
}

.letter-w {
    animation-delay: 0.45s;
}

.letter-s {
    animation-delay: 0.75s;
}

@keyframes letterEntrance {
    0% {
        opacity: 0;
        transform: translateY(35px) scale(0.85);
        filter: blur(8px);
    }
    60% {
        opacity: 1;
        transform: translateY(-5px) scale(1.05);
        filter: blur(0px);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
        filter: blur(0px);
    }
}

/* Subtle Breathing Motion for KWS Container After Letters Have Entered */
.kws-container {
    animation: containerFloat 3.2s ease-in-out infinite 1.2s;
}

@keyframes containerFloat {
    0%,
    100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-6px);
    }
}

/* Continuous Shimmer Light Sweep on the Letters */
.kws-letter {
    background: linear-gradient(
        105deg,
        #ffffff 0%,
        #ffe2d6 25%,
        #ff7a33 50%,
        #ffe2d6 75%,
        #ffffff 100%
    );
    background-size: 250% 100%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: letterShimmer 3.5s ease-in-out infinite 1.2s;
}

@keyframes letterShimmer {
    0% {
        background-position: 100% 0;
    }
    100% {
        background-position: -100% 0;
    }
}
</style>
