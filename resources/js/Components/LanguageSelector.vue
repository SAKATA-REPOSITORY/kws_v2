<script setup lang="ts">
import { useLocale, type LocaleCode } from '@/composables/useLocale';
import { onClickOutside } from '@vueuse/core';
import { Check, ChevronDown } from 'lucide-vue-next';
import { ref } from 'vue';

withDefaults(
    defineProps<{
        isNavbarLight?: boolean;
    }>(),
    {
        isNavbarLight: false,
    },
);

const { currentLocale, currentLocaleData, locales, setLocale, t } = useLocale();

const isOpen = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);

onClickOutside(dropdownRef, () => {
    isOpen.value = false;
});

function toggleDropdown() {
    isOpen.value = !isOpen.value;
}

function selectLanguage(code: LocaleCode) {
    setLocale(code);
    isOpen.value = false;
}
</script>

<template>
    <div ref="dropdownRef" class="relative inline-block text-left">
        <!-- Trigger Capsule Button -->
        <button
            type="button"
            class="relative inline-flex h-8 cursor-pointer select-none items-center gap-1.5 rounded-full px-2.5 text-xs font-semibold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722] active:scale-95 sm:px-3"
            :class="[
                isNavbarLight
                    ? 'border border-black/10 bg-black/[0.04] text-zinc-800 hover:bg-black/[0.08]'
                    : 'border border-zinc-700/80 bg-zinc-950/90 text-zinc-200 hover:bg-zinc-800/80',
            ]"
            :aria-expanded="isOpen"
            :aria-label="t('lang_title')"
            :title="t('lang_title')"
            @click="toggleDropdown"
        >
            <span class="text-xs leading-none">{{
                currentLocaleData.flag
            }}</span>
            <span class="uppercase tracking-wide">{{
                currentLocaleData.code
            }}</span>
            <ChevronDown
                class="h-3 w-3 transition-transform duration-200"
                :class="{ 'rotate-180': isOpen }"
            />
        </button>

        <!-- Dropdown Menu -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="transform -translate-y-1 scale-95 opacity-0"
            enter-to-class="transform translate-y-0 scale-100 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="transform translate-y-0 scale-100 opacity-100"
            leave-to-class="transform -translate-y-1 scale-95 opacity-0"
        >
            <div
                v-if="isOpen"
                class="absolute right-0 top-full z-50 mt-2 w-48 rounded-2xl border p-1.5 shadow-2xl backdrop-blur-2xl transition-all duration-300"
                :class="[
                    isNavbarLight
                        ? 'border-zinc-200/90 bg-white/95 text-zinc-800 shadow-[0_12px_36px_rgba(0,0,0,0.12)]'
                        : 'border-zinc-800 bg-zinc-950/95 text-zinc-100 shadow-[0_12px_36px_rgba(0,0,0,0.6)]',
                ]"
                role="listbox"
                :aria-label="t('lang_title')"
            >
                <!-- Title Header -->
                <div
                    class="px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider"
                    :class="
                        isNavbarLight
                            ? 'text-zinc-500'
                            : 'text-zinc-400 dark:text-zinc-500'
                    "
                >
                    {{ t('lang_title') }}
                </div>

                <!-- Languages List -->
                <div class="flex flex-col gap-0.5">
                    <button
                        v-for="locale in locales"
                        :key="locale.code"
                        type="button"
                        role="option"
                        :aria-selected="currentLocale === locale.code"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-2.5 py-2 text-xs font-medium transition-colors"
                        :class="[
                            currentLocale === locale.code
                                ? isNavbarLight
                                    ? 'bg-[#FF5722]/10 font-bold text-[#FF5722]'
                                    : 'bg-[#FF5722]/15 font-bold text-[#FF5722]'
                                : isNavbarLight
                                  ? 'text-zinc-700 hover:bg-black/5 hover:text-black'
                                  : 'text-zinc-300 hover:bg-white/10 hover:text-white',
                        ]"
                        @click="selectLanguage(locale.code)"
                    >
                        <div class="flex items-center gap-2">
                            <span class="text-sm">{{ locale.flag }}</span>
                            <div class="text-left">
                                <p class="leading-tight">{{ locale.name }}</p>
                                <p class="text-[10px] leading-tight opacity-60">
                                    {{ locale.nativeName }}
                                </p>
                            </div>
                        </div>
                        <Check
                            v-if="currentLocale === locale.code"
                            class="h-3.5 w-3.5 shrink-0 text-[#FF5722]"
                        />
                    </button>
                </div>
            </div>
        </Transition>
    </div>
</template>
