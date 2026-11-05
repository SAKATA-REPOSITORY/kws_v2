<script setup lang="ts">
import { useColorMode } from '@vueuse/core';
import { Moon, Sun } from 'lucide-vue-next';
import { computed } from 'vue';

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

function toggleTheme() {
    mode.value = isDark.value ? 'light' : 'dark';
}
</script>

<template>
    <!-- Switch Capsule Theme Toggle (Inspired by Reference Image 2) -->
    <button
        type="button"
        role="switch"
        :aria-checked="isDark"
        class="relative inline-flex h-8 w-16 cursor-pointer select-none items-center justify-between rounded-full p-1 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0062FF] active:scale-95"
        :class="[
            isDark
                ? 'border border-zinc-700/80 bg-zinc-900 shadow-inner'
                : 'border border-zinc-200/90 bg-white shadow-sm',
        ]"
        :title="
            isDark
                ? 'Mode Gelap aktif. Klik untuk ganti ke Mode Terang.'
                : 'Mode Terang aktif. Klik untuk ganti ke Mode Gelap.'
        "
        @click="toggleTheme"
    >
        <!-- Sliding Electric Blue Knob (Faithful to Reference Image 2) -->
        <span
            class="absolute left-1 top-1 flex h-6 w-6 items-center justify-center rounded-full bg-[#0062FF] shadow-md transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
            :class="isDark ? 'translate-x-8' : 'translate-x-0'"
        ></span>

        <!-- Left Slot: Sun Icon (White when active in Light Mode, Muted Zinc in Dark Mode) -->
        <span
            class="relative z-10 flex h-6 w-6 items-center justify-center transition-colors duration-200"
            :class="isDark ? 'text-zinc-500' : 'text-white'"
        >
            <Sun class="h-3.5 w-3.5 fill-current" />
        </span>

        <!-- Right Slot: Moon Icon (White when active in Dark Mode, Muted Slate in Light Mode) -->
        <span
            class="relative z-10 flex h-6 w-6 items-center justify-center transition-colors duration-200"
            :class="isDark ? 'text-white' : 'text-slate-400'"
        >
            <Moon class="h-3.5 w-3.5 fill-current" />
        </span>
    </button>
</template>
