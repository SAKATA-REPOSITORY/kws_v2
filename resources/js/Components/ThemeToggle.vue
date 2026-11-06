<script setup lang="ts">
import { useColorMode } from '@vueuse/core';
import { Moon, Sun } from 'lucide-vue-next';
import { computed, watch } from 'vue';

withDefaults(
    defineProps<{
        isNavbarLight?: boolean;
    }>(),
    {
        isNavbarLight: false,
    },
);

const mode = useColorMode({
    storageKey: 'kws-color-scheme',
    emitAuto: true,
    modes: {
        dark: 'dark',
        light: '',
    },
});

const isDark = computed(() => {
    if (mode.value === 'dark') {
        return true;
    }
    if (mode.value === 'light') {
        return false;
    }
    // Sesuai perangkat secara default jika belum dipilih manual
    if (typeof window !== 'undefined' && window.matchMedia) {
        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    return false;
});

// Terapkan transisi halus saat mode berubah
watch(mode, () => {
    if (typeof document !== 'undefined') {
        const docEl = document.documentElement;
        docEl.classList.add('theme-transitioning');
        setTimeout(() => {
            docEl.classList.remove('theme-transitioning');
        }, 550);
    }
});

function toggleTheme() {
    const nextMode = isDark.value ? 'light' : 'dark';

    if (typeof document !== 'undefined') {
        const docEl = document.documentElement;
        docEl.classList.add('theme-transitioning');
        setTimeout(() => {
            docEl.classList.remove('theme-transitioning');
        }, 550);

        // Jika browser mendukung View Transitions API, gunakan transisi halus bawaan browser
        if ('startViewTransition' in document) {
            (document as any).startViewTransition(() => {
                mode.value = nextMode;
            });
            return;
        }
    }

    mode.value = nextMode;
}
</script>

<template>
    <!-- Switch Capsule Theme Toggle (Themed with KWS Sunset Orange & Amber) -->
    <button
        type="button"
        role="switch"
        :aria-checked="isDark"
        class="relative inline-flex h-8 w-16 cursor-pointer select-none items-center justify-between rounded-full p-1 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722] active:scale-95"
        :class="[
            isNavbarLight
                ? 'border border-zinc-200/90 bg-zinc-100/80 shadow-inner'
                : 'border border-zinc-700/80 bg-zinc-950/90 shadow-inner',
        ]"
        :title="
            isDark
                ? 'Mode Gelap aktif. Klik untuk beralih ke Mode Terang.'
                : 'Mode Terang aktif. Klik untuk beralih ke Mode Gelap.'
        "
        @click="toggleTheme"
    >
        <!-- Sliding KWS Sunset Orange & Amber Knob -->
        <span
            class="absolute left-1 top-1 flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-tr from-[#FF5722] via-[#FF6B2B] to-[#F59E0B] text-white shadow-md shadow-[#FF5722]/35 transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
            :class="isDark ? 'translate-x-8' : 'translate-x-0'"
        >
            <Moon v-if="isDark" class="h-3.5 w-3.5 fill-current" />
            <Sun v-else class="h-3.5 w-3.5 fill-current" />
        </span>

        <!-- Left Slot: Sun Icon (visible in dark mode) -->
        <span
            class="relative z-10 flex h-6 w-6 items-center justify-center transition-opacity duration-200"
            :class="[
                isDark
                    ? isNavbarLight
                        ? 'text-zinc-600 opacity-80 hover:opacity-100'
                        : 'text-zinc-400 opacity-70 hover:opacity-100'
                    : 'opacity-0',
            ]"
        >
            <Sun class="h-3.5 w-3.5" />
        </span>

        <!-- Right Slot: Moon Icon (visible in light mode) -->
        <span
            class="relative z-10 flex h-6 w-6 items-center justify-center transition-opacity duration-200"
            :class="[
                isDark
                    ? 'opacity-0'
                    : isNavbarLight
                      ? 'text-zinc-600 opacity-80 hover:opacity-100'
                      : 'text-zinc-400 opacity-70 hover:opacity-100',
            ]"
        >
            <Moon class="h-3.5 w-3.5" />
        </span>
    </button>
</template>
