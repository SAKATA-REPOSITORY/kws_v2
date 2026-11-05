<script setup lang="ts">
import { useColorMode } from '@vueuse/core';
import { Check, ChevronDown, Monitor, Moon, Sun } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const mode = useColorMode({
    storageKey: 'kws-color-scheme',
    emitAuto: true,
    modes: {
        dark: 'dark',
        light: '',
    },
});

const isDropdownOpen = ref(false);
const toggleContainerRef = ref<HTMLElement | null>(null);

function selectTheme(selected: 'light' | 'dark' | 'auto') {
    mode.value = selected;
    isDropdownOpen.value = false;
}

const currentLabel = computed(() => {
    if (mode.value === 'dark') {
        return 'Mode Gelap';
    }
    if (mode.value === 'light') {
        return 'Mode Terang';
    }
    return 'Sesuai Perangkat (Otomatis)';
});

function handleOutsideClick(e: MouseEvent) {
    if (
        toggleContainerRef.value &&
        !toggleContainerRef.value.contains(e.target as Node)
    ) {
        isDropdownOpen.value = false;
    }
}

onMounted(() => {
    document.addEventListener('click', handleOutsideClick);
});

onUnmounted(() => {
    document.removeEventListener('click', handleOutsideClick);
});
</script>

<template>
    <div ref="toggleContainerRef" class="relative inline-block text-left">
        <!-- Main Quick Toggle Button -->
        <button
            type="button"
            class="group inline-flex items-center gap-2 rounded-full border border-white/20 bg-zinc-900/80 px-3 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition hover:border-[#FF5722] hover:bg-zinc-800 active:scale-95 dark:border-white/15 dark:bg-zinc-900/80 dark:text-zinc-200 dark:hover:border-[#FF5722] sm:px-3.5 sm:py-2 sm:text-sm"
            :title="`Tema saat ini: ${currentLabel}. Klik untuk mengganti.`"
            @click="isDropdownOpen = !isDropdownOpen"
        >
            <!-- Animated Icon Based on Mode -->
            <Sun
                v-if="mode === 'light'"
                class="h-4 w-4 text-amber-400 transition-transform duration-300 group-hover:rotate-45"
            />
            <Moon
                v-else-if="mode === 'dark'"
                class="h-4 w-4 text-indigo-400 transition-transform duration-300 group-hover:-rotate-12"
            />
            <Monitor
                v-else
                class="h-4 w-4 text-[#FF5722] transition-transform duration-300 group-hover:scale-110"
            />

            <!-- Subtle Mode Text Label (Hidden on small screens) -->
            <span class="hidden text-xs sm:inline">
                {{
                    mode === 'dark'
                        ? 'Gelap'
                        : mode === 'light'
                          ? 'Terang'
                          : 'Sistem'
                }}
            </span>

            <ChevronDown
                class="h-3.5 w-3.5 text-zinc-400 transition-transform duration-200"
                :class="{ 'rotate-180 text-white': isDropdownOpen }"
            />
        </button>

        <!-- Dropdown Menu for Explicit Theme Selection -->
        <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="transform scale-95 opacity-0"
            enter-to-class="transform scale-100 opacity-100"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="transform scale-100 opacity-100"
            leave-to-class="transform scale-95 opacity-0"
        >
            <div
                v-if="isDropdownOpen"
                class="absolute right-0 top-full z-50 mt-2 w-44 origin-top-right rounded-2xl border border-zinc-700/80 bg-zinc-900/95 p-1.5 text-xs text-white shadow-2xl backdrop-blur-xl dark:border-zinc-700 dark:bg-zinc-900/95"
            >
                <div
                    class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                >
                    Pilih Mode Tampilan
                </div>

                <!-- Option: Mode Terang -->
                <button
                    type="button"
                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-1.5 text-left font-medium transition hover:bg-zinc-800"
                    :class="
                        mode === 'light' ? 'text-[#FF5722]' : 'text-zinc-200'
                    "
                    @click="selectTheme('light')"
                >
                    <div class="flex items-center gap-2">
                        <Sun class="h-3.5 w-3.5 text-amber-400" />
                        <span>Mode Terang</span>
                    </div>
                    <Check v-if="mode === 'light'" class="h-3.5 w-3.5" />
                </button>

                <!-- Option: Mode Gelap -->
                <button
                    type="button"
                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-1.5 text-left font-medium transition hover:bg-zinc-800"
                    :class="
                        mode === 'dark' ? 'text-[#FF5722]' : 'text-zinc-200'
                    "
                    @click="selectTheme('dark')"
                >
                    <div class="flex items-center gap-2">
                        <Moon class="h-3.5 w-3.5 text-indigo-400" />
                        <span>Mode Gelap</span>
                    </div>
                    <Check v-if="mode === 'dark'" class="h-3.5 w-3.5" />
                </button>

                <!-- Option: Sesuai Perangkat (Default) -->
                <button
                    type="button"
                    class="flex w-full items-center justify-between rounded-xl px-2.5 py-1.5 text-left font-medium transition hover:bg-zinc-800"
                    :class="
                        mode === 'auto' ? 'text-[#FF5722]' : 'text-zinc-200'
                    "
                    @click="selectTheme('auto')"
                >
                    <div class="flex items-center gap-2">
                        <Monitor class="h-3.5 w-3.5 text-[#FF5722]" />
                        <span>Sesuai Perangkat</span>
                    </div>
                    <Check v-if="mode === 'auto'" class="h-3.5 w-3.5" />
                </button>
            </div>
        </Transition>
    </div>
</template>
