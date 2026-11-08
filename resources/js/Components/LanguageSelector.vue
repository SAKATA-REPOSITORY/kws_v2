<script setup lang="ts">
import { useLocale, type LocaleCode } from '@/composables/useLocale';
import { onClickOutside } from '@vueuse/core';
import { Check, ChevronDown, Globe } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        isNavbarLight?: boolean;
        variant?: 'navbar' | 'dashboard' | 'auto';
    }>(),
    {
        isNavbarLight: false,
        variant: 'auto',
    },
);

const isDashboard = computed(() => {
    return props.variant === 'dashboard';
});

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
    const prev = currentLocale.value;
    setLocale(code);
    isOpen.value = false;
    if (code === 'id' && prev !== 'id') {
        window.location.reload();
    }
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
        <!-- Trigger Capsule Button (Dashboard Variant) -->
        <button
            v-if="isDashboard"
            type="button"
            class="notranslate shadow-2xs relative inline-flex h-8 cursor-pointer select-none items-center gap-1.5 rounded-xl border px-3 text-xs font-bold transition-all duration-200 focus:outline-none active:scale-95"
            translate="no"
            :class="[
                isOpen
                    ? 'border-[#1B4D20] bg-zinc-50 text-[#1B4D20] ring-2 ring-[#1B4D20]/10 dark:border-[#F5B800] dark:bg-zinc-800 dark:text-[#F5B800] dark:ring-[#F5B800]/20'
                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-[#1B4D20]/40 hover:bg-zinc-50 hover:text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:border-zinc-600 dark:hover:bg-zinc-700 dark:hover:text-white',
            ]"
            :aria-expanded="isOpen"
            :aria-label="t('lang_title')"
            :title="t('lang_title')"
            @click="toggleDropdown"
        >
            <Globe class="h-3.5 w-3.5 text-zinc-400 dark:text-zinc-400" />
            <span class="notranslate font-bold tracking-wider" translate="no">{{
                displayCode
            }}</span>
            <ChevronDown
                class="h-3 w-3 text-zinc-400 transition-transform duration-200 dark:text-zinc-400"
                :class="{ 'rotate-180': isOpen }"
            />
        </button>

        <!-- Trigger Capsule Button (Navbar Variant) -->
        <button
            v-else
            type="button"
            class="notranslate relative inline-flex h-8 cursor-pointer select-none items-center gap-1.5 rounded-full px-3 text-xs font-bold transition-all duration-300 focus:outline-none active:scale-95"
            translate="no"
            :class="[
                isOpen
                    ? isNavbarLight
                        ? 'border border-zinc-400/80 bg-white/90 text-zinc-950 shadow-sm'
                        : 'border border-white/40 bg-white/20 text-white shadow-sm'
                    : isNavbarLight
                      ? 'border border-zinc-300/70 bg-white/50 text-zinc-800 hover:bg-white/80 hover:text-zinc-950'
                      : 'border border-white/20 bg-white/10 text-zinc-100 hover:bg-white/20 hover:text-white',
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
                class="notranslate absolute right-0 top-full z-50 mt-2 w-52 rounded-2xl p-1.5 shadow-2xl backdrop-blur-2xl transition-all duration-200"
                translate="no"
                :class="[
                    isDashboard
                        ? 'border border-zinc-200/90 bg-white/95 text-zinc-900 shadow-xl dark:border-zinc-800/90 dark:bg-zinc-900/95 dark:text-white'
                        : isNavbarLight
                          ? 'border border-zinc-200/90 bg-white/95 text-zinc-900 shadow-[0_16px_36px_rgba(0,0,0,0.12),inset_0_1px_1px_rgba(255,255,255,0.9)]'
                          : 'border border-zinc-800/90 bg-zinc-900/95 text-white shadow-[0_16px_36px_rgba(0,0,0,0.5),inset_0_1px_1px_rgba(255,255,255,0.1)]',
                ]"
                role="listbox"
                :aria-label="t('lang_title')"
            >
                <!-- Title Header -->
                <div
                    class="notranslate px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider transition-colors"
                    :class="[
                        isDashboard
                            ? 'text-zinc-500 dark:text-zinc-400'
                            : isNavbarLight
                              ? 'text-zinc-500'
                              : 'text-zinc-400',
                    ]"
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
                            isDashboard
                                ? currentLocale === locale.code
                                    ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]'
                                    : 'text-zinc-700 hover:bg-zinc-100 hover:text-zinc-950 dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-white'
                                : currentLocale === locale.code
                                  ? isNavbarLight
                                      ? 'bg-[#1B4D20]/10 font-bold text-[#1B4D20]'
                                      : 'bg-[#F5B800]/20 font-bold text-[#F5B800]'
                                  : isNavbarLight
                                    ? 'text-zinc-800 hover:bg-zinc-100 hover:text-zinc-950'
                                    : 'text-zinc-200 hover:bg-zinc-800 hover:text-white',
                        ]"
                        @click="selectLanguage(locale.code)"
                    >
                        <div class="notranslate text-left" translate="no">
                            <p
                                class="notranslate font-semibold leading-tight"
                                translate="no"
                            >
                                {{ locale.name }}
                            </p>
                            <p
                                class="notranslate text-[10px] leading-tight transition-colors"
                                :class="[
                                    isDashboard
                                        ? currentLocale === locale.code
                                            ? 'text-[#1B4D20]/80 dark:text-[#F5B800]/90'
                                            : 'text-zinc-500 dark:text-zinc-400'
                                        : currentLocale === locale.code
                                          ? isNavbarLight
                                              ? 'text-[#1B4D20]/80'
                                              : 'text-[#F5B800]/90'
                                          : isNavbarLight
                                            ? 'text-zinc-500'
                                            : 'text-zinc-400',
                                ]"
                                translate="no"
                            >
                                {{ locale.nativeName }}
                            </p>
                        </div>
                        <Check
                            v-if="currentLocale === locale.code"
                            class="h-3.5 w-3.5 shrink-0"
                            :class="[
                                isDashboard
                                    ? 'text-[#1B4D20] dark:text-[#F5B800]'
                                    : isNavbarLight
                                      ? 'text-[#1B4D20]'
                                      : 'text-[#F5B800]',
                            ]"
                        />
                    </button>
                </div>
            </div>
        </Transition>
    </div>
</template>
