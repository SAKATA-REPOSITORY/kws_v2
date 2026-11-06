<script setup lang="ts">
import { useLocale, type LocaleCode } from '@/composables/useLocale';
import { onClickOutside } from '@vueuse/core';
import { Check, ChevronDown } from 'lucide-vue-next';
import { computed, ref } from 'vue';

withDefaults(
    defineProps<{
        isNavbarLight?: boolean;
    }>(),
    {
        isNavbarLight: false,
    },
);

const { currentLocale, locales, setLocale, t } = useLocale();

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

const displayCode = computed(() => {
    switch (currentLocale.value) {
        case 'en':
            return 'EN';
        case 'su':
            return 'SU';
        case 'id':
        default:
            return 'ID';
    }
});
</script>

<template>
    <div
        ref="dropdownRef"
        class="notranslate relative inline-block text-left"
        translate="no"
    >
        <!-- Trigger Capsule Button -->
        <button
            type="button"
            class="notranslate relative inline-flex h-8 cursor-pointer select-none items-center gap-1 rounded-full px-3 text-xs font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FF5722] active:scale-95"
            translate="no"
            :class="[
                isNavbarLight
                    ? 'border border-zinc-200/90 bg-zinc-100/80 text-zinc-800 hover:bg-zinc-200/80'
                    : 'border border-zinc-700/80 bg-zinc-950/90 text-zinc-200 hover:bg-zinc-800/80',
            ]"
            :aria-expanded="isOpen"
            :aria-label="t('lang_title')"
            :title="t('lang_title')"
            @click="toggleDropdown"
        >
            <span class="notranslate font-bold tracking-wider" translate="no">{{
                displayCode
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
                class="notranslate absolute right-0 top-full z-50 mt-2 w-48 rounded-2xl border p-1.5 shadow-2xl backdrop-blur-2xl transition-all duration-300"
                translate="no"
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
                    class="notranslate px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                    translate="no"
                >
                    {{ t('lang_title') }}
                </div>

                <!-- Languages List -->
                <div class="notranslate flex flex-col gap-0.5" translate="no">
                    <button
                        v-for="locale in locales"
                        :key="locale.code"
                        type="button"
                        role="option"
                        :aria-selected="currentLocale === locale.code"
                        class="notranslate flex w-full items-center justify-between gap-2 rounded-xl px-2.5 py-2 text-xs font-medium transition-colors"
                        translate="no"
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
                        <div class="notranslate text-left" translate="no">
                            <p class="notranslate leading-tight" translate="no">
                                {{ locale.name }}
                            </p>
                            <p
                                class="notranslate text-[10px] leading-tight opacity-60"
                                translate="no"
                            >
                                {{ locale.nativeName }}
                            </p>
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
