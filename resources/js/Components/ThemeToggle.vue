<script setup lang="ts">
import { useColorMode, usePreferredDark } from '@vueuse/core';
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

const preferredDark = usePreferredDark();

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
    // Sesuai tema lokal perangkat secara default jika belum dipilih manual
    return preferredDark.value;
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
    <!-- Switch Capsule Theme Toggle (Themed with Official KWS Palette) -->
    <button
        type="button"
        role="switch"
        :aria-checked="isDark"
        class="relative inline-flex h-8 w-[58px] sm:w-16 cursor-pointer select-none items-center justify-between rounded-full p-1 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D20] active:scale-95 dark:focus-visible:ring-[#F5B800]"
        :class="[
            isNavbarLight
                ? 'border border-zinc-300/70 bg-zinc-200/50 shadow-inner'
                : 'border border-white/20 bg-white/10 shadow-inner',
        ]"
        :title="
            isDark
                ? 'Mode Gelap aktif. Klik untuk beralih ke Mode Terang.'
                : 'Mode Terang aktif. Klik untuk beralih ke Mode Gelap.'
        "
        @click="toggleTheme"
    >
        <!-- Sliding KWS Knob (Gold for Sun / Forest Green for Moon) -->
        <span
            class="absolute left-1 top-1 flex h-6 w-6 items-center justify-center rounded-full shadow-md transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]"
            :class="[
                isDark
                    ? 'translate-x-[26px] sm:translate-x-8 bg-gradient-to-tr from-[#1B4D20] via-[#123616] to-[#0c260f] text-[#F5B800] shadow-[#1B4D20]/50'
                    : 'translate-x-0 bg-gradient-to-tr from-[#F5B800] via-[#ffd54f] to-[#e0a600] text-[#123616] shadow-[#F5B800]/40',
            ]"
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
