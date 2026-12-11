<script setup lang="ts">
import { useIntersectionObserver } from '@vueuse/core';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        src?: string;
        fallbackSrc?: string;
        poster?: string;
        isPlaying?: boolean;
        isMuted?: boolean;
        defaultMuted?: boolean;
        overlayOpacity?: string | number;
    }>(),
    {
        src: '/videos/hero-bg.mp4',
        fallbackSrc: 'https://www.w3schools.com/howto/rain.mp4',
        poster: '/videos/hero-poster.jpg',
        isPlaying: true,
        isMuted: undefined,
        defaultMuted: false,
        overlayOpacity: 75,
    },
);

const emit = defineEmits<{
    (e: 'update:isPlaying', value: boolean): void;
    (e: 'update:isMuted', value: boolean): void;
}>();

const videoRef = ref<HTMLVideoElement | null>(null);
const containerRef = ref<HTMLElement | null>(null);
const isLoaded = ref(false);
const hasError = ref(false);
const usedFallback = ref(false);
const userMuted = ref(Boolean(props.defaultMuted));
const audioBlockedByBrowser = ref(false);
const visibilityRatio = ref(1);
let volumeAnimFrame: number | null = null;
let hasRegisteredGestureUnlock = false;

const activeSrc = computed(() => {
    if (usedFallback.value && props.fallbackSrc) {
        return props.fallbackSrc;
    }
    return props.src || props.fallbackSrc || '';
});

const effectiveMutedState = computed(() => {
    return (
        userMuted.value ||
        audioBlockedByBrowser.value ||
        visibilityRatio.value <= 0.1 ||
        !props.isPlaying
    );
});

watch(
    () => props.defaultMuted,
    (val) => {
        if (val) {
            userMuted.value = true;
            syncAudioState();
        }
    },
);

watch(effectiveMutedState, () => {
    emit('update:isMuted', effectiveMutedState.value);
});

function measureVisibilityRatio(): number {
    if (typeof window === 'undefined' || !containerRef.value) {
        return 1;
    }
    const rect = containerRef.value.getBoundingClientRect();
    if (rect.height <= 0) {
        return 0;
    }
    const viewportHeight =
        window.innerHeight || document.documentElement.clientHeight;
    const visibleTop = Math.max(0, rect.top);
    const visibleBottom = Math.min(viewportHeight, rect.bottom);
    const visiblePx = Math.max(0, visibleBottom - visibleTop);
    return Math.min(1, Math.max(0, visiblePx / rect.height));
}

function computeTargetVolume(ratio: number): number {
    if (ratio <= 0.1) {
        return 0;
    }
    if (ratio >= 0.75) {
        return 1;
    }
    return Math.min(1, Math.max(0, (ratio - 0.1) / 0.65));
}

function animateVolumeTo(target: number, shouldMuteAfterZero: boolean) {
    const video = videoRef.value;
    if (!video) {
        return;
    }
    if (volumeAnimFrame !== null) {
        cancelAnimationFrame(volumeAnimFrame);
        volumeAnimFrame = null;
    }

    const startVol = Number.isFinite(video.volume) ? video.volume : 0;
    if (Math.abs(startVol - target) < 0.02) {
        video.volume = target;
        if (shouldMuteAfterZero && target === 0) {
            video.muted = true;
        }
        return;
    }

    if (target > 0) {
        video.muted = false;
    }

    const durationMs = 140;
    const startTime = performance.now();

    const step = (now: number) => {
        const el = videoRef.value;
        if (!el) {
            volumeAnimFrame = null;
            return;
        }
        const progress = Math.min(1, (now - startTime) / durationMs);
        const eased = 1 - Math.pow(1 - progress, 2);
        el.volume = Math.min(
            1,
            Math.max(0, startVol + (target - startVol) * eased),
        );
        if (progress < 1) {
            volumeAnimFrame = requestAnimationFrame(step);
        } else {
            volumeAnimFrame = null;
            if (shouldMuteAfterZero && target === 0) {
                el.muted = true;
            }
        }
    };

    volumeAnimFrame = requestAnimationFrame(step);
}

function syncAudioState() {
    const video = videoRef.value;
    if (!video) {
        return;
    }

    const ratio = measureVisibilityRatio();
    visibilityRatio.value = ratio;
    const inView =
        ratio > 0.1 && !(typeof document !== 'undefined' && document.hidden);

    if (!inView || !props.isPlaying) {
        animateVolumeTo(0, true);
        if (!inView) {
            video.pause();
        }
        return;
    }

    if (video.paused && props.isPlaying) {
        attemptPlaybackWithAudioPreference();
        return;
    }

    if (userMuted.value || audioBlockedByBrowser.value) {
        video.muted = true;
        video.volume = 0;
        emit('update:isMuted', true);
        return;
    }

    const targetVol = computeTargetVolume(ratio);
    video.muted = targetVol <= 0;
    animateVolumeTo(targetVol, targetVol <= 0);
    emit('update:isMuted', targetVol <= 0);
}

function registerGestureUnlock() {
    if (hasRegisteredGestureUnlock || typeof window === 'undefined') {
        return;
    }
    hasRegisteredGestureUnlock = true;
    window.addEventListener('pointerdown', onUserGestureUnlock, {
        passive: true,
    });
    window.addEventListener('touchstart', onUserGestureUnlock, {
        passive: true,
    });
    window.addEventListener('keydown', onUserGestureUnlock, { passive: true });
}

function unregisterGestureUnlock() {
    if (!hasRegisteredGestureUnlock || typeof window === 'undefined') {
        return;
    }
    hasRegisteredGestureUnlock = false;
    window.removeEventListener('pointerdown', onUserGestureUnlock);
    window.removeEventListener('touchstart', onUserGestureUnlock);
    window.removeEventListener('keydown', onUserGestureUnlock);
}

function onUserGestureUnlock() {
    audioBlockedByBrowser.value = false;
    unregisterGestureUnlock();
    const video = videoRef.value;
    if (!video) {
        return;
    }
    const ratio = measureVisibilityRatio();
    visibilityRatio.value = ratio;
    if (
        !userMuted.value &&
        props.isPlaying &&
        ratio > 0.1 &&
        !document.hidden
    ) {
        const targetVol = computeTargetVolume(ratio);
        video.muted = false;
        video.volume = targetVol;
        video.play().catch(() => {});
        emit('update:isMuted', false);
    }
}

async function attemptPlaybackWithAudioPreference() {
    const video = videoRef.value;
    if (!video || !props.isPlaying) {
        return;
    }

    const ratio = measureVisibilityRatio();
    visibilityRatio.value = ratio;
    if (ratio <= 0.1 || (typeof document !== 'undefined' && document.hidden)) {
        video.muted = true;
        video.pause();
        return;
    }

    const wantsSound = !userMuted.value && !audioBlockedByBrowser.value;
    const targetVol = wantsSound ? computeTargetVolume(ratio) : 0;

    video.muted = !wantsSound;
    video.volume = targetVol;

    try {
        await video.play();
        emit('update:isMuted', video.muted || targetVol <= 0);
    } catch {
        // Browser menolak autoplay bersuara sebelum ada interaksi pengguna:
        // tetap putar visual hero secara senyap & aktifkan suara otomatis saat interaksi pertama.
        if (wantsSound) {
            audioBlockedByBrowser.value = true;
            video.muted = true;
            video.volume = 0;
            emit('update:isMuted', true);
            registerGestureUnlock();
            video.play().catch(() => {});
        }
    }
}

function onVideoLoaded() {
    hasError.value = false;
    isLoaded.value = true;
    attemptPlaybackWithAudioPreference();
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

// Pantau visibilitas hero video dengan ambang halus agar volume turun bertahap & berhenti saat di-scroll jauh
useIntersectionObserver(
    containerRef,
    () => {
        syncAudioState();
    },
    {
        threshold: [0, 0.05, 0.1, 0.2, 0.35, 0.5, 0.65, 0.75, 0.9, 1],
    },
);

function onWindowScrollOrResize() {
    syncAudioState();
}

function onDocumentVisibilityChange() {
    syncAudioState();
}

onMounted(() => {
    emit('update:isMuted', effectiveMutedState.value);
    if (typeof window !== 'undefined') {
        window.addEventListener('scroll', onWindowScrollOrResize, {
            passive: true,
        });
        window.addEventListener('resize', onWindowScrollOrResize, {
            passive: true,
        });
        document.addEventListener(
            'visibilitychange',
            onDocumentVisibilityChange,
        );
    }
});

onUnmounted(() => {
    unregisterGestureUnlock();
    if (volumeAnimFrame !== null) {
        cancelAnimationFrame(volumeAnimFrame);
        volumeAnimFrame = null;
    }
    if (videoRef.value) {
        videoRef.value.pause();
        videoRef.value.muted = true;
    }
    if (typeof window !== 'undefined') {
        window.removeEventListener('scroll', onWindowScrollOrResize);
        window.removeEventListener('resize', onWindowScrollOrResize);
        document.removeEventListener(
            'visibilitychange',
            onDocumentVisibilityChange,
        );
    }
});

function togglePlayback() {
    const video = videoRef.value;
    if (!video) {
        return;
    }
    if (video.paused) {
        const ratio = measureVisibilityRatio();
        visibilityRatio.value = ratio;
        if (!userMuted.value && ratio > 0.1) {
            audioBlockedByBrowser.value = false;
            video.muted = false;
            video.volume = computeTargetVolume(ratio);
        }
        video
            .play()
            .then(() => {
                emit('update:isPlaying', true);
                emit('update:isMuted', video.muted);
            })
            .catch(() => {});
    } else {
        video.pause();
        emit('update:isPlaying', false);
    }
}

function toggleMute() {
    const video = videoRef.value;
    if (
        effectiveMutedState.value ||
        userMuted.value ||
        audioBlockedByBrowser.value
    ) {
        userMuted.value = false;
        audioBlockedByBrowser.value = false;
        unregisterGestureUnlock();
        const ratio = measureVisibilityRatio();
        visibilityRatio.value = ratio;
        if (video) {
            const targetVol = computeTargetVolume(Math.max(ratio, 0.75));
            video.muted = false;
            video.volume = targetVol;
            if (video.paused && props.isPlaying) {
                video.play().catch(() => {});
            }
        }
        emit('update:isMuted', false);
    } else {
        userMuted.value = true;
        if (video) {
            video.muted = true;
            video.volume = 0;
        }
        emit('update:isMuted', true);
    }
}

defineExpose({
    videoRef,
    togglePlayback,
    toggleMute,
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

        <!-- Background Looping Video with Smooth Fade-in & Scroll-Synced Audio -->
        <video
            v-if="activeSrc"
            :key="activeSrc"
            ref="videoRef"
            autoplay
            loop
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
