<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';

interface Props {
    /**
     * Optional custom icon image URL.
     * When user sends their custom icon later, pass the URL here or put it in public/.
     */
    iconSrc?: string;
    /**
     * Color theme for the preloader logo:
     * 'cyan' matches the reference image (layered cyan & blue hexagons)
     * 'brand' uses KWS warm orange & amber sunset gradient
     */
    colorScheme?: 'cyan' | 'brand';
    /**
     * Text displayed below the logo (default: 'kws', styled like 'oxa' in reference)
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
    colorScheme: 'cyan',
    brandText: 'kws',
    subtitle: '',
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
        class="duration-600 fixed inset-0 z-[9999] flex select-none flex-col items-center justify-between bg-[#040711] px-6 py-12 transition-all ease-out sm:py-16"
        :class="[
            isLeaving
                ? 'pointer-events-none scale-105 opacity-0'
                : 'scale-100 opacity-100',
        ]"
        aria-label="Memuat KWS Silsilah"
        role="status"
    >
        <!-- Top Spacer (matches phone screen status bar clearance) -->
        <div class="h-8 w-full"></div>

        <!-- Center: Logo Icon & Brand Typography (Faithful to Reference Image) -->
        <div class="flex flex-col items-center justify-center text-center">
            <!-- Custom Image Icon if provided by user -->
            <div
                v-if="iconSrc"
                class="relative mb-6 flex h-28 w-28 items-center justify-center transition-transform duration-500 hover:scale-105"
            >
                <div
                    class="absolute inset-0 rounded-full blur-2xl"
                    :class="
                        colorScheme === 'brand'
                            ? 'bg-[#FF5722]/30'
                            : 'bg-cyan-500/30'
                    "
                ></div>
                <img
                    :src="iconSrc"
                    alt="KWS Logo"
                    class="relative h-full w-full object-contain drop-shadow-2xl"
                />
            </div>

            <!-- Layered Geometric Icon (Matches exact reference design in attached image) -->
            <div
                v-else
                class="relative mb-8 flex items-center justify-center transition-transform duration-700 ease-out"
            >
                <!-- Subtle Ambient Glow -->
                <div
                    class="absolute -inset-6 rounded-full opacity-60 blur-3xl"
                    :class="
                        colorScheme === 'brand'
                            ? 'bg-gradient-to-r from-[#FF5722]/30 via-amber-500/20 to-[#E11D48]/30'
                            : 'bg-gradient-to-r from-[#00D5FF]/30 via-[#0072FF]/25 to-[#002878]/30'
                    "
                ></div>

                <!-- 3 Overlapping Rounded Hexagons Matching Reference -->
                <svg
                    class="relative h-20 w-44 sm:h-24 sm:w-52"
                    viewBox="0 0 200 90"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <defs>
                        <!-- Reference Cyan / Electric Blue Palette -->
                        <linearGradient
                            id="refCyan1"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#00E5FF" />
                            <stop offset="100%" stop-color="#00B8F5" />
                        </linearGradient>
                        <linearGradient
                            id="refCyan2"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#0091FF" />
                            <stop offset="100%" stop-color="#0066FF" />
                        </linearGradient>
                        <linearGradient
                            id="refCyan3"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#0047D4" />
                            <stop offset="100%" stop-color="#002275" />
                        </linearGradient>

                        <!-- Brand KWS Warm Sunset Palette -->
                        <linearGradient
                            id="refBrand1"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#FF7A33" />
                            <stop offset="100%" stop-color="#FF5722" />
                        </linearGradient>
                        <linearGradient
                            id="refBrand2"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#FF5722" />
                            <stop offset="100%" stop-color="#D93800" />
                        </linearGradient>
                        <linearGradient
                            id="refBrand3"
                            x1="0%"
                            y1="0%"
                            x2="100%"
                            y2="100%"
                        >
                            <stop offset="0%" stop-color="#B82E00" />
                            <stop offset="100%" stop-color="#6E1600" />
                        </linearGradient>

                        <!-- Soft Drop Shadow -->
                        <filter
                            id="hexShadow"
                            x="-15%"
                            y="-15%"
                            width="140%"
                            height="140%"
                        >
                            <feDropShadow
                                dx="1"
                                dy="4"
                                stdDeviation="3.5"
                                flood-color="#000000"
                                flood-opacity="0.4"
                            />
                        </filter>
                    </defs>

                    <!-- Hexagon 1 (Left - Lightest Layer) -->
                    <path
                        d="M32 15 C36 10, 44 10, 48 15 L74 38 C78 41, 78 49, 74 52 L48 75 C44 80, 36 80, 32 75 L6 52 C2 49, 2 41, 6 38 Z"
                        :fill="
                            colorScheme === 'brand'
                                ? 'url(#refBrand1)'
                                : 'url(#refCyan1)'
                        "
                        filter="url(#hexShadow)"
                    />

                    <!-- Hexagon 2 (Middle - Mid Tone Layer) -->
                    <path
                        d="M92 15 C96 10, 104 10, 108 15 L134 38 C138 41, 138 49, 134 52 L108 75 C104 80, 96 80, 92 75 L66 52 C62 49, 62 41, 66 38 Z"
                        :fill="
                            colorScheme === 'brand'
                                ? 'url(#refBrand2)'
                                : 'url(#refCyan2)'
                        "
                        filter="url(#hexShadow)"
                    />

                    <!-- Hexagon 3 (Right - Deep Contrast Layer) -->
                    <path
                        d="M152 15 C156 10, 164 10, 168 15 L194 38 C198 41, 198 49, 194 52 L168 75 C164 80, 156 80, 152 75 L126 52 C122 49, 122 41, 126 38 Z"
                        :fill="
                            colorScheme === 'brand'
                                ? 'url(#refBrand3)'
                                : 'url(#refCyan3)'
                        "
                        filter="url(#hexShadow)"
                    />
                </svg>
            </div>

            <!-- Brand Typography: 'kws' (Styled like 'oxa' in the reference) -->
            <div class="space-y-2">
                <h1
                    class="font-sans text-5xl font-bold lowercase tracking-[0.22em] text-white sm:text-6xl"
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
                    class="text-xs font-medium uppercase tracking-[0.25em] text-zinc-400"
                >
                    {{ subtitle }}
                </p>
            </div>
        </div>

        <!-- Bottom: Radial Dot Spinner & 'L O A D I N G' (Faithful to Reference Image) -->
        <div class="flex flex-col items-center justify-center gap-3.5 pb-4">
            <!-- Native iOS-Style 12-Dot Radial Spinner -->
            <div class="relative flex h-6 w-6 items-center justify-center">
                <svg
                    class="h-5 w-5 animate-spin text-zinc-400"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    style="animation-duration: 0.9s"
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
                class="text-[10px] font-semibold uppercase tracking-[0.38em] text-zinc-400"
            >
                L O A D I N G
            </span>
        </div>
    </div>
</template>
