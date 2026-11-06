<script setup lang="ts">
import { useIntersectionObserver } from '@vueuse/core';
import { ref } from 'vue';

const props = withDefaults(
    defineProps<{
        src?: string;
        fallbackSrc?: string;
        poster?: string;
        isPlaying?: boolean;
    }>(),
    {
        src: '/videos/hero-bg.mp4',
        fallbackSrc: 'https://www.w3schools.com/howto/rain.mp4',
        poster: '/videos/hero-poster.jpg',
        isPlaying: true,
    },
);

const emit = defineEmits<{
    (e: 'update:isPlaying', value: boolean): void;
}>();

const videoRef = ref<HTMLVideoElement | null>(null);
const containerRef = ref<HTMLElement | null>(null);
const isLoaded = ref(false);
const hasError = ref(false);

function onVideoLoaded() {
    isLoaded.value = true;
    if (props.isPlaying && videoRef.value) {
        videoRef.value.play().catch(() => {
            // Autoplay may be restricted by browser until user gesture
        });
    }
}

function onVideoError() {
    hasError.value = true;
}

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
        class="pointer-events-none absolute inset-0 overflow-hidden"
    >
        <!-- High-Resolution Poster Image (Displays immediately before video loads or on fallback) -->
        <div
            class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000"
            :class="isLoaded && !hasError ? 'opacity-30' : 'opacity-80'"
            :style="{ backgroundImage: `url(${poster})` }"
        ></div>

        <!-- Background Looping Video with Smooth Fade-in & Optimized Brightness -->
        <video
            ref="videoRef"
            autoplay
            loop
            muted
            playsinline
            preload="auto"
            :poster="poster"
            class="h-full w-full object-cover object-center brightness-[1.12] contrast-[1.05] transition-opacity duration-1000"
            :class="isLoaded && !hasError ? 'opacity-100' : 'opacity-0'"
            @canplay="onVideoLoaded"
            @loadeddata="onVideoLoaded"
            @error="onVideoError"
        >
            <source :src="src" type="video/mp4" />
            <source v-if="fallbackSrc" :src="fallbackSrc" type="video/mp4" />
        </video>

        <!-- Hijau Tua #1B4D20 Atmospheric Cultural Scrim (30% Structure) -->
        <div
            class="absolute inset-0 bg-gradient-to-b from-[#1B4D20]/85 via-[#123616]/75 to-[#0c260f]/90"
        ></div>

        <!-- Soft Radial Vignette for Cinematic Glow -->
        <div
            class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_rgba(27,77,32,0.1)_0%,_rgba(12,38,15,0.7)_100%)]"
        ></div>

        <!-- Genealogy Architectural Grid Texture -->
        <div
            class="absolute inset-0 opacity-10"
            style="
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
