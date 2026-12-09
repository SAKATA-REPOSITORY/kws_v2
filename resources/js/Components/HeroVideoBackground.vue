<script setup lang="ts">
import { useIntersectionObserver } from '@vueuse/core';
import { computed, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        src?: string;
        fallbackSrc?: string;
        poster?: string;
        isPlaying?: boolean;
        overlayOpacity?: string | number;
    }>(),
    {
        src: '/videos/hero-bg.mp4',
        fallbackSrc: 'https://www.w3schools.com/howto/rain.mp4',
        poster: '/videos/hero-poster.jpg',
        isPlaying: true,
        overlayOpacity: 75,
    },
);

const emit = defineEmits<{
    (e: 'update:isPlaying', value: boolean): void;
}>();

const videoRef = ref<HTMLVideoElement | null>(null);
const containerRef = ref<HTMLElement | null>(null);
const isLoaded = ref(false);
const hasError = ref(false);
const usedFallback = ref(false);

const activeSrc = computed(() => {
    if (usedFallback.value && props.fallbackSrc) {
        return props.fallbackSrc;
    }
    return props.src || props.fallbackSrc || '';
});

function onVideoLoaded() {
    hasError.value = false;
    isLoaded.value = true;
    if (props.isPlaying && videoRef.value) {
        videoRef.value.play().catch(() => {
            // Autoplay may be restricted by browser until user gesture
        });
    }
}

function onVideoError() {
    if (
        !usedFallback.value &&
        props.fallbackSrc &&
        props.src &&
        props.src !== props.fallbackSrc
    ) {
        usedFallback.value = true;
        isLoaded.value = false;
        return;
    }
    hasError.value = true;
}

watch(
    () => props.src,
    () => {
        usedFallback.value = false;
        hasError.value = false;
        isLoaded.value = false;
    },
);

// Pause video when scrolled out of view to save GPU/CPU cycles and battery life
useIntersectionObserver(containerRef, ([entry]) => {
    if (!videoRef.value) {
        return;
    }
    if (entry.isIntersecting) {
        if (props.isPlaying) {
            videoRef.value.play().catch(() => {});
        }
    } else {
        videoRef.value.pause();
    }
});

function togglePlayback() {
    if (!videoRef.value) {
        return;
    }
    if (videoRef.value.paused) {
        videoRef.value
            .play()
            .then(() => {
                emit('update:isPlaying', true);
            })
            .catch(() => {});
    } else {
        videoRef.value.pause();
        emit('update:isPlaying', false);
    }
}

defineExpose({
    videoRef,
    togglePlayback,
});
</script>

<template>
    <div
        ref="containerRef"
        class="pointer-events-none absolute inset-0 overflow-hidden rounded-[inherit]"
        style="
            border-radius: inherit;
            isolation: isolate;
            -webkit-mask-image: -webkit-radial-gradient(white, black);
            mask-image: radial-gradient(white, black);
            transform: translateZ(0);
        "
    >
        <!-- High-Resolution Poster Image (Displays immediately before video loads or on fallback) -->
        <div
            class="absolute inset-0 rounded-[inherit] bg-cover bg-center transition-opacity duration-1000"
            :class="isLoaded && !hasError ? 'opacity-30' : 'opacity-80'"
            :style="{
                backgroundImage: `url(${poster})`,
                borderRadius: 'inherit',
            }"
        ></div>

        <!-- Background Looping Video with Smooth Fade-in & Optimized Brightness -->
        <video
            v-if="activeSrc"
            :key="activeSrc"
            ref="videoRef"
            autoplay
            loop
            muted
            playsinline
            preload="auto"
            :poster="poster"
            :src="activeSrc"
            class="h-full w-full rounded-[inherit] object-cover object-center brightness-[1.12] contrast-[1.05] transition-opacity duration-1000"
            :class="isLoaded && !hasError ? 'opacity-100' : 'opacity-0'"
            style="border-radius: inherit; transform: translateZ(0)"
            @canplay="onVideoLoaded"
            @loadeddata="onVideoLoaded"
            @error="onVideoError"
        ></video>

        <!-- Dark Atmospheric Scrim (Deep neutral black shadow overlay with dynamic opacity) -->
        <div
            class="absolute inset-0 rounded-[inherit] bg-gradient-to-b from-black/85 via-black/60 to-black/90 transition-opacity duration-500"
            :style="{
                opacity: Number(overlayOpacity || 75) / 100,
                borderRadius: 'inherit',
            }"
        ></div>

        <!-- Soft Radial Vignette for Cinematic Dark Shadow -->
        <div
            class="absolute inset-0 rounded-[inherit] bg-[radial-gradient(ellipse_at_center,_rgba(0,0,0,0.15)_0%,_rgba(0,0,0,0.8)_100%)]"
            style="border-radius: inherit"
        ></div>

        <!-- Genealogy Architectural Grid Texture -->
        <div
            class="absolute inset-0 rounded-[inherit] opacity-10"
            style="
                border-radius: inherit;
                background-image:
                    linear-gradient(
                        to right,
                        rgba(255, 255, 255, 0.2) 1px,
                        transparent 1px
                    ),
                    linear-gradient(
                        to bottom,
                        rgba(255, 255, 255, 0.2) 1px,
                        transparent 1px
                    );
                background-size: 36px 36px;
            "
        ></div>
    </div>
</template>
