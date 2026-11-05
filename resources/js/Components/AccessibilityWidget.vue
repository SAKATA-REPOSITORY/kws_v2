<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import { onClickOutside, useMouse } from '@vueuse/core';
import {
    Accessibility,
    AlignLeft,
    BookOpen,
    Check,
    Contrast,
    Eye,
    Minus,
    MousePointer,
    Pause,
    Plus,
    RotateCcw,
    Sparkles,
    Type,
    Underline,
    Volume2,
    VolumeX,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

interface A11ySettings {
    fontSizeScale: number; // 90 to 130
    highContrast: boolean;
    grayscale: boolean;
    invert: boolean;
    dyslexic: boolean;
    letterSpacing: boolean;
    lineHeight: boolean;
    underlineLinks: boolean;
    largeCursor: boolean;
    readingGuide: boolean;
    reduceMotion: boolean;
}

const defaultSettings: A11ySettings = {
    fontSizeScale: 100,
    highContrast: false,
    grayscale: false,
    invert: false,
    dyslexic: false,
    letterSpacing: false,
    lineHeight: false,
    underlineLinks: false,
    largeCursor: false,
    readingGuide: false,
    reduceMotion: false,
};

const { t, currentLocale } = useLocale();

const isOpen = ref(false);
const widgetRef = ref<HTMLElement | null>(null);
const isSpeaking = ref(false);

const settings = ref<A11ySettings>({ ...defaultSettings });

// Reading guide mouse tracker
const { y: mouseY } = useMouse({ type: 'client' });

// Close on outside click
onClickOutside(widgetRef, () => {
    isOpen.value = false;
});

// Close on Escape key
function handleKeyDown(event: KeyboardEvent) {
    if (event.key === 'Escape' && isOpen.value) {
        isOpen.value = false;
    }
}

// Active items counter
const activeFeaturesCount = computed(() => {
    let count = 0;
    if (settings.value.fontSizeScale !== 100) {
        count++;
    }
    if (settings.value.highContrast) {
        count++;
    }
    if (settings.value.grayscale) {
        count++;
    }
    if (settings.value.invert) {
        count++;
    }
    if (settings.value.dyslexic) {
        count++;
    }
    if (settings.value.letterSpacing) {
        count++;
    }
    if (settings.value.lineHeight) {
        count++;
    }
    if (settings.value.underlineLinks) {
        count++;
    }
    if (settings.value.largeCursor) {
        count++;
    }
    if (settings.value.readingGuide) {
        count++;
    }
    if (settings.value.reduceMotion) {
        count++;
    }
    return count;
});

function applySettings(s: A11ySettings) {
    if (typeof document === 'undefined') {
        return;
    }
    const html = document.documentElement;

    // Font Size Scaling
    html.style.fontSize = s.fontSizeScale === 100 ? '' : `${s.fontSizeScale}%`;

    // High Contrast
    html.classList.toggle('a11y-high-contrast', s.highContrast);

    // Grayscale
    html.classList.toggle('a11y-grayscale', s.grayscale);

    // Invert
    html.classList.toggle('a11y-invert', s.invert);

    // Dyslexic Font
    html.classList.toggle('a11y-dyslexic', s.dyslexic);

    // Letter Spacing
    html.classList.toggle('a11y-letter-spacing', s.letterSpacing);

    // Line Height
    html.classList.toggle('a11y-line-height', s.lineHeight);

    // Underline Links
    html.classList.toggle('a11y-underline-links', s.underlineLinks);

    // Large Cursor
    html.classList.toggle('a11y-large-cursor', s.largeCursor);

    // Reduce Motion
    html.classList.toggle('a11y-reduce-motion', s.reduceMotion);

    // Save to localStorage
    try {
        localStorage.setItem('kws-a11y-settings', JSON.stringify(s));
    } catch {
        // Ignore localStorage quota errors
    }
}

watch(
    settings,
    (newVal) => {
        applySettings(newVal);
    },
    { deep: true },
);

function changeFontSize(delta: number) {
    const next = Math.min(
        130,
        Math.max(90, settings.value.fontSizeScale + delta),
    );
    settings.value.fontSizeScale = next;
}

function toggleFeature(key: keyof Omit<A11ySettings, 'fontSizeScale'>) {
    settings.value[key] = !settings.value[key];
}

function resetAll() {
    settings.value = { ...defaultSettings };
    if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }
    isSpeaking.value = false;
    applySettings(settings.value);
    try {
        localStorage.removeItem('kws-a11y-settings');
    } catch {
        // Ignore
    }
}

function toggleSpeech() {
    if (typeof window === 'undefined' || !('speechSynthesis' in window)) {
        return;
    }

    if (isSpeaking.value) {
        window.speechSynthesis.cancel();
        isSpeaking.value = false;
        return;
    }

    window.speechSynthesis.cancel();

    // Prioritaskan teks terpilih oleh kursor pengguna
    const selection = window.getSelection()?.toString().trim();
    const fallbackText = `${document.title}. ${t('hero_title_1')} ${t('hero_title_2')} ${t('hero_title_accent')}. ${t('hero_desc')}`;
    const textToSpeak = selection || fallbackText;

    const utterance = new SpeechSynthesisUtterance(textToSpeak);
    utterance.lang = currentLocale.value === 'en' ? 'en-US' : 'id-ID';
    utterance.rate = 0.95;

    utterance.onend = () => {
        isSpeaking.value = false;
    };
    utterance.onerror = () => {
        isSpeaking.value = false;
    };

    isSpeaking.value = true;
    window.speechSynthesis.speak(utterance);
}

onMounted(() => {
    if (typeof window !== 'undefined') {
        window.addEventListener('keydown', handleKeyDown);

        try {
            const saved = localStorage.getItem('kws-a11y-settings');
            if (saved) {
                const parsed = JSON.parse(saved);
                settings.value = { ...defaultSettings, ...parsed };
                applySettings(settings.value);
            }
        } catch {
            // Ignore parse errors
        }
    }
});

onUnmounted(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('keydown', handleKeyDown);
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
    }
});
</script>

<template>
    <div
        ref="widgetRef"
        data-no-invert="true"
        class="fixed bottom-6 left-6 z-50 select-none"
    >
        <!-- Floating Reading Guide Line (Teleported to root body) -->
        <Teleport to="body">
            <div
                v-if="settings.readingGuide"
                class="pointer-events-none fixed inset-x-0 z-[99999] h-10 -translate-y-1/2 border-y-2 border-[#FF5722] bg-[#FF5722]/20 backdrop-blur-[0.5px] transition-transform duration-75"
                :style="{ top: `${mouseY}px` }"
                aria-hidden="true"
            />
        </Teleport>

        <!-- Floating Accessibility Trigger Button (Bottom-Left) -->
        <button
            type="button"
            class="group relative flex h-12 w-12 cursor-pointer items-center justify-center rounded-full bg-gradient-to-tr from-[#FF5722] via-[#FF6B2B] to-[#F59E0B] text-white shadow-[0_8px_30px_rgba(255,87,34,0.45)] transition-all duration-300 hover:scale-110 hover:shadow-[0_12px_36px_rgba(255,87,34,0.7)] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#FF5722]/40 active:scale-95 sm:h-14 sm:w-14"
            :aria-expanded="isOpen"
            :aria-label="t('a11y_title')"
            :title="t('a11y_title')"
            @click="isOpen = !isOpen"
        >
            <Accessibility
                class="h-6 w-6 transition-transform duration-300 group-hover:rotate-12 sm:h-7 sm:w-7"
            />

            <!-- Active Features Count Badge -->
            <span
                v-if="activeFeaturesCount > 0"
                class="absolute -right-1 -top-1 flex h-5 w-5 animate-bounce items-center justify-center rounded-full bg-emerald-500 text-[10px] font-black text-white shadow ring-2 ring-white dark:ring-zinc-950"
            >
                {{ activeFeaturesCount }}
            </span>
        </button>

        <!-- Floating Accessibility Menu Flyout Panel -->
        <Transition
            enter-active-class="transition duration-250 ease-out"
            enter-from-class="transform translate-y-4 scale-95 opacity-0"
            enter-to-class="transform translate-y-0 scale-100 opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="transform translate-y-0 scale-100 opacity-100"
            leave-to-class="transform translate-y-4 scale-95 opacity-0"
        >
            <div
                v-if="isOpen"
                class="bottom-22 fixed left-6 z-50 flex max-h-[82vh] w-[330px] flex-col overflow-hidden rounded-3xl border border-zinc-200 bg-white/95 shadow-2xl backdrop-blur-2xl transition-all duration-300 dark:border-zinc-800 dark:bg-zinc-950/95 dark:text-white sm:w-[370px]"
                role="dialog"
                :aria-label="t('a11y_title')"
            >
                <!-- Panel Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-200/80 px-4 py-3.5 dark:border-zinc-800/80 sm:px-5"
                >
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FF5722]/15 text-[#FF5722]"
                        >
                            <Accessibility class="h-4.5 w-4.5" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold leading-tight">
                                {{ t('a11y_title') }}
                            </h3>
                            <p
                                class="text-[10px] text-zinc-500 dark:text-zinc-400"
                            >
                                {{ t('a11y_subtitle') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1">
                        <!-- Reset All Button -->
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-lg px-2 py-1 text-[11px] font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-black dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-white"
                            :title="t('a11y_reset')"
                            @click="resetAll"
                        >
                            <RotateCcw class="h-3 w-3" />
                            <span>{{ t('a11y_reset') }}</span>
                        </button>

                        <!-- Close Button -->
                        <button
                            type="button"
                            class="rounded-lg p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            :aria-label="t('nav_close')"
                            @click="isOpen = false"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <!-- Scrollable Body Content -->
                <div class="space-y-4 overflow-y-auto p-4 sm:p-5">
                    <!-- SECTION 1: Text Size Control -->
                    <div
                        class="rounded-2xl border border-zinc-200/80 bg-zinc-50/70 p-3 dark:border-zinc-800/80 dark:bg-zinc-900/50"
                    >
                        <div
                            class="mb-2 flex items-center justify-between text-xs font-semibold"
                        >
                            <span class="text-zinc-700 dark:text-zinc-300">{{
                                t('a11y_text_size')
                            }}</span>
                            <span class="font-bold text-[#FF5722]"
                                >{{ settings.fontSizeScale }}%</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                class="flex h-8 flex-1 items-center justify-center gap-1 rounded-xl border border-zinc-300 bg-white text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-100 active:scale-95 disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                :disabled="settings.fontSizeScale <= 90"
                                @click="changeFontSize(-10)"
                            >
                                <Minus class="h-3.5 w-3.5" />
                                <span>Kecil</span>
                            </button>
                            <button
                                type="button"
                                class="flex h-8 items-center justify-center rounded-xl border border-zinc-300 bg-white px-3 text-[11px] font-semibold text-zinc-700 shadow-sm transition hover:bg-zinc-100 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                @click="settings.fontSizeScale = 100"
                            >
                                100%
                            </button>
                            <button
                                type="button"
                                class="flex h-8 flex-1 items-center justify-center gap-1 rounded-xl border border-zinc-300 bg-white text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-100 active:scale-95 disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                :disabled="settings.fontSizeScale >= 130"
                                @click="changeFontSize(10)"
                            >
                                <Plus class="h-3.5 w-3.5" />
                                <span>Besar</span>
                            </button>
                        </div>
                    </div>

                    <!-- SECTION 2: Feature Toggles Grid -->
                    <div class="grid grid-cols-2 gap-2 sm:gap-2.5">
                        <!-- High Contrast -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.highContrast
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('highContrast')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <Contrast class="h-4 w-4" />
                                <Check
                                    v-if="settings.highContrast"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_contrast')
                            }}</span>
                        </button>

                        <!-- Grayscale -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.grayscale
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('grayscale')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <Eye class="h-4 w-4" />
                                <Check
                                    v-if="settings.grayscale"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_grayscale')
                            }}</span>
                        </button>

                        <!-- Invert Colors -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.invert
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('invert')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <Sparkles class="h-4 w-4" />
                                <Check
                                    v-if="settings.invert"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_invert')
                            }}</span>
                        </button>

                        <!-- Dyslexia Font -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.dyslexic
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('dyslexic')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <Type class="h-4 w-4" />
                                <Check
                                    v-if="settings.dyslexic"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_dyslexia')
                            }}</span>
                        </button>

                        <!-- Letter Spacing -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.letterSpacing
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('letterSpacing')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <AlignLeft class="h-4 w-4" />
                                <Check
                                    v-if="settings.letterSpacing"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_spacing')
                            }}</span>
                        </button>

                        <!-- Line Height -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.lineHeight
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('lineHeight')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <AlignLeft class="h-4 w-4 rotate-90" />
                                <Check
                                    v-if="settings.lineHeight"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_line_height')
                            }}</span>
                        </button>

                        <!-- Underline Links -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.underlineLinks
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('underlineLinks')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <Underline class="h-4 w-4" />
                                <Check
                                    v-if="settings.underlineLinks"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_links')
                            }}</span>
                        </button>

                        <!-- Large Cursor -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.largeCursor
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('largeCursor')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <MousePointer class="h-4 w-4" />
                                <Check
                                    v-if="settings.largeCursor"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_large_cursor')
                            }}</span>
                        </button>

                        <!-- Reading Guide -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.readingGuide
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('readingGuide')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <BookOpen class="h-4 w-4" />
                                <Check
                                    v-if="settings.readingGuide"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_reading_guide')
                            }}</span>
                        </button>

                        <!-- Reduce Motion -->
                        <button
                            type="button"
                            class="flex flex-col items-start rounded-2xl border p-2.5 text-left transition-all duration-200 active:scale-95"
                            :class="[
                                settings.reduceMotion
                                    ? 'border-[#FF5722] bg-[#FF5722]/10 text-[#FF5722]'
                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800/80 dark:bg-zinc-900/60 dark:text-zinc-300 dark:hover:bg-zinc-800',
                            ]"
                            @click="toggleFeature('reduceMotion')"
                        >
                            <div
                                class="mb-1.5 flex w-full items-center justify-between"
                            >
                                <Pause class="h-4 w-4" />
                                <Check
                                    v-if="settings.reduceMotion"
                                    class="h-3.5 w-3.5 text-[#FF5722]"
                                />
                            </div>
                            <span class="text-xs font-semibold leading-tight">{{
                                t('a11y_reduce_motion')
                            }}</span>
                        </button>
                    </div>

                    <!-- SECTION 3: Screen Reader / Speech Synthesis -->
                    <button
                        type="button"
                        class="flex w-full items-center justify-between rounded-2xl border p-3 transition-all duration-200 active:scale-[0.98]"
                        :class="[
                            isSpeaking
                                ? 'border-[#FF5722] bg-[#FF5722] text-white shadow-lg shadow-[#FF5722]/30'
                                : 'border-zinc-200 bg-zinc-50 text-zinc-800 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                        ]"
                        @click="toggleSpeech"
                    >
                        <div class="flex items-center gap-2.5">
                            <VolumeX
                                v-if="isSpeaking"
                                class="h-4.5 w-4.5 animate-pulse"
                            />
                            <Volume2
                                v-else
                                class="h-4.5 w-4.5 text-[#FF5722]"
                            />
                            <div class="text-left">
                                <p class="text-xs font-bold leading-tight">
                                    {{
                                        isSpeaking
                                            ? t('a11y_stop_reading')
                                            : t('a11y_screen_reader')
                                    }}
                                </p>
                                <p
                                    class="text-[10px] opacity-75"
                                    :class="
                                        isSpeaking
                                            ? 'text-white'
                                            : 'text-zinc-500 dark:text-zinc-400'
                                    "
                                >
                                    {{
                                        isSpeaking
                                            ? 'Klik untuk mematikan suara'
                                            : 'Bacakan teks halaman atau teks yang disorot'
                                    }}
                                </p>
                            </div>
                        </div>
                        <span
                            class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider"
                            :class="
                                isSpeaking
                                    ? 'bg-white/20 text-white'
                                    : 'bg-[#FF5722]/15 text-[#FF5722]'
                            "
                        >
                            {{ isSpeaking ? 'Membaca...' : 'TTS' }}
                        </span>
                    </button>
                </div>
            </div>
        </Transition>
    </div>
</template>
