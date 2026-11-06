<script setup lang="ts">
import { useLocale, type LocaleCode } from '@/composables/useLocale';
import { onClickOutside, useMouse } from '@vueuse/core';
import {
    Accessibility,
    ArrowLeft,
    CheckCircle2,
    Contrast,
    Droplet,
    ExternalLink,
    EyeOff,
    Globe,
    ImageOff,
    Info,
    Link2,
    MessageCircle,
    MousePointer,
    RotateCcw,
    ShieldCheck,
    Sun,
    X,
    ZoomIn,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const currentView = ref<'options' | 'statement' | 'report'>('options');

// In-widget report form state
const reportCategory = ref('Teks & Ukuran Huruf');
const reportLocation = ref('');
const reportDesc = ref('');
const reportContact = ref('');
const isReportSubmitted = ref(false);

const reportCategories = [
    'Teks & Ukuran Huruf',
    'Kontras & Warna',
    'Navigasi Keyboard',
    'Pembaca Layar (Screen Reader)',
    'Gambar & Media',
    'Lainnya / Saran',
];

function submitWidgetReport() {
    if (!reportDesc.value.trim()) {
        return;
    }
    isReportSubmitted.value = true;
}

function sendWidgetWhatsApp() {
    const text = `Halo Pengurus KWS, saya ingin melaporkan kendala aksesibilitas di web Silsilah KWS:
- Kategori: ${reportCategory.value}
- Bagian: ${reportLocation.value || 'Umum'}
- Kendala: ${reportDesc.value || '-'}
- Kontak: ${reportContact.value || '-'}`;
    window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
}

function resetWidgetReport() {
    isReportSubmitted.value = false;
    reportLocation.value = '';
    reportDesc.value = '';
    reportContact.value = '';
}

interface A11ySettings {
    textSizeStep: number; // 0: normal, 1: 110%, 2: 120%, 3: 130%, 4: 140%
    biggerCursor: boolean;
    tooltips: boolean;
    hideImages: boolean;
    readableFont: boolean;
    invertColors: boolean;
    brightnessStep: number; // 0: normal, 1: 120%, 2: 140%, 3: 80%
    contrastStep: number; // 0: normal, 1: 130%, 2: 160%, 3: 200%
    grayscale: boolean;
    saturationStep: number; // 0: normal, 1: 150%, 2: 200%, 3: 50%
    readingGuide: boolean;
    highlightLinks: boolean;
}

const defaultSettings: A11ySettings = {
    textSizeStep: 0,
    biggerCursor: false,
    tooltips: false,
    hideImages: false,
    readableFont: false,
    invertColors: false,
    brightnessStep: 0,
    contrastStep: 0,
    grayscale: false,
    saturationStep: 0,
    readingGuide: false,
    highlightLinks: false,
};

const { currentLocale, currentLocaleData, setLocale, t } = useLocale();

const isOpen = ref(false);
const isHidden = ref(false);
const widgetRef = ref<HTMLElement | null>(null);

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
    if (settings.value.textSizeStep > 0) count++;
    if (settings.value.biggerCursor) count++;
    if (settings.value.tooltips) count++;
    if (settings.value.hideImages) count++;
    if (settings.value.readableFont) count++;
    if (settings.value.invertColors) count++;
    if (settings.value.brightnessStep > 0) count++;
    if (settings.value.contrastStep > 0) count++;
    if (settings.value.grayscale) count++;
    if (settings.value.saturationStep > 0) count++;
    if (settings.value.readingGuide) count++;
    if (settings.value.highlightLinks) count++;
    return count;
});

function applySettings(s: A11ySettings) {
    if (typeof document === 'undefined') {
        return;
    }
    const html = document.documentElement;

    // 1. Text Size Scaling
    const textScales = ['', '110%', '120%', '130%', '140%'];
    html.style.fontSize = textScales[s.textSizeStep] || '';

    // 2. Class Toggles
    html.classList.toggle('a11y-large-cursor', s.biggerCursor);
    html.classList.toggle('a11y-tooltips', s.tooltips);
    html.classList.toggle('a11y-hide-images', s.hideImages);
    html.classList.toggle('a11y-readable-font', s.readableFont);
    html.classList.toggle('a11y-highlight-links', s.highlightLinks);
    html.classList.toggle('a11y-invert', s.invertColors);

    // 3. Combined Color & Visual Filters
    const filters: string[] = [];
    if (s.invertColors) {
        filters.push('invert(100%) hue-rotate(180deg)');
    }
    if (s.grayscale) {
        filters.push('grayscale(100%)');
    }
    if (s.brightnessStep === 1) {
        filters.push('brightness(120%)');
    } else if (s.brightnessStep === 2) {
        filters.push('brightness(140%)');
    } else if (s.brightnessStep === 3) {
        filters.push('brightness(80%)');
    }

    if (s.contrastStep === 1) {
        filters.push('contrast(130%)');
    } else if (s.contrastStep === 2) {
        filters.push('contrast(160%)');
    } else if (s.contrastStep === 3) {
        filters.push('contrast(200%)');
    }

    if (s.saturationStep === 1) {
        filters.push('saturate(150%)');
    } else if (s.saturationStep === 2) {
        filters.push('saturate(200%)');
    } else if (s.saturationStep === 3) {
        filters.push('saturate(50%)');
    }

    html.style.filter = filters.length > 0 ? filters.join(' ') : '';

    // Save to localStorage
    try {
        localStorage.setItem('kws-accessibly-settings', JSON.stringify(s));
    } catch {
        // Ignore localStorage quota
    }
}

watch(
    settings,
    (newVal) => {
        applySettings(newVal);
    },
    { deep: true },
);

// Toggle / Step functions
function cycleTextSize() {
    settings.value.textSizeStep = (settings.value.textSizeStep + 1) % 5;
}

function cycleBrightness() {
    settings.value.brightnessStep = (settings.value.brightnessStep + 1) % 4;
}

function cycleContrast() {
    settings.value.contrastStep = (settings.value.contrastStep + 1) % 4;
}

function cycleSaturation() {
    settings.value.saturationStep = (settings.value.saturationStep + 1) % 4;
}

function toggleBoolean(key: keyof A11ySettings) {
    if (typeof settings.value[key] === 'boolean') {
        (settings.value[key] as boolean) = !(settings.value[key] as boolean);
    }
}

function cycleLanguage() {
    const order: LocaleCode[] = ['id', 'en', 'su'];
    const currentIndex = order.indexOf(currentLocale.value);
    const nextLocale = order[(currentIndex + 1) % order.length];
    setLocale(nextLocale);
}

function resetSettings() {
    settings.value = { ...defaultSettings };
    applySettings(settings.value);
    try {
        localStorage.removeItem('kws-accessibly-settings');
    } catch {
        // Ignore
    }
}

onMounted(() => {
    if (typeof window !== 'undefined') {
        window.addEventListener('keydown', handleKeyDown);

        try {
            const saved = localStorage.getItem('kws-accessibly-settings');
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
    }
});
</script>

<template>
    <Teleport to="body">
        <div ref="widgetRef" data-a11y-widget="true" class="select-none">
            <!-- Floating Reading Guide Line -->
            <div
                v-if="settings.readingGuide"
                class="pointer-events-none fixed inset-x-0 z-[99999] h-10 -translate-y-1/2 border-y-2 border-[#1B4D20] bg-[#1B4D20]/15 backdrop-blur-[0.5px] transition-transform duration-75 dark:border-[#F5B800] dark:bg-[#F5B800]/15"
                :style="{ top: `${mouseY}px` }"
                aria-hidden="true"
            />

            <!-- Floating Accessibility Trigger Button (Bottom-Left) -->
            <button
                v-if="!isHidden"
                type="button"
                class="fixed bottom-6 left-6 z-[9999] flex h-12 w-12 cursor-pointer items-center justify-center rounded-full border border-[#F5B800]/50 bg-gradient-to-tr from-[#1B4D20] via-[#123616] to-[#0c260f] text-[#F5B800] shadow-[0_8px_30px_rgba(27,77,32,0.45)] transition-all duration-300 hover:scale-110 hover:shadow-[0_12px_36px_rgba(27,77,32,0.7)] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#1B4D20]/40 active:scale-95 sm:h-14 sm:w-14"
                :aria-expanded="isOpen"
                :aria-label="t('a11y_title')"
                :title="t('a11y_title')"
                @click="isOpen = !isOpen"
            >
                <Accessibility
                    class="h-6 w-6 transition-transform duration-300 sm:h-7 sm:w-7"
                />

                <!-- Active Features Count Badge (Golden Accent) -->
                <span
                    v-if="activeFeaturesCount > 0"
                    class="absolute -right-1 -top-1 flex h-5 w-5 animate-bounce items-center justify-center rounded-full bg-[#F5B800] text-[10px] font-black text-[#123616] shadow ring-2 ring-white dark:ring-zinc-950"
                >
                    {{ activeFeaturesCount }}
                </span>
            </button>

            <!-- Unhide Small Restore Pill if Hidden -->
            <button
                v-else
                type="button"
                class="fixed bottom-3 left-3 z-[9999] flex items-center gap-1 rounded-full border border-zinc-300 bg-white/95 px-2.5 py-1 text-[10px] font-bold text-zinc-700 shadow-md backdrop-blur-md transition hover:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                @click="isHidden = false"
            >
                <Accessibility
                    class="h-3 w-3 text-[#1B4D20] dark:text-[#F5B800]"
                />
                <span>{{ t('a11y_restore_pill') }}</span>
            </button>

            <!-- Accessibility Modal Panel (Theme-Aligned with KWS Official Colors) -->
            <Transition
                enter-active-class="transition duration-250 ease-out"
                enter-from-class="transform translate-y-6 scale-95 opacity-0"
                enter-to-class="transform translate-y-0 scale-100 opacity-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="transform translate-y-0 scale-100 opacity-100"
                leave-to-class="transform translate-y-6 scale-95 opacity-0"
            >
                <div
                    v-if="isOpen"
                    class="fixed bottom-24 left-6 z-[9999] flex max-h-[calc(100vh-125px)] w-[350px] flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl transition-all duration-300 dark:border-zinc-800 dark:bg-zinc-900 sm:w-[390px]"
                    role="dialog"
                    :aria-label="t('a11y_title')"
                >
                    <!-- 1. Header (Options View) -->
                    <div
                        v-if="currentView === 'options'"
                        class="flex items-center justify-between bg-gradient-to-r from-[#1B4D20] via-[#123616] to-[#0c260f] px-4 py-3.5 text-white shadow-sm"
                    >
                        <h2
                            class="text-base font-bold tracking-tight text-white"
                        >
                            {{ t('a11y_options_title') }}
                        </h2>

                        <div class="flex items-center gap-2">
                            <!-- Language Cycle Button -->
                            <button
                                type="button"
                                class="notranslate inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 text-xs font-bold text-white transition hover:bg-white/25 active:scale-95"
                                translate="no"
                                :title="
                                    t('a11y_change_language') +
                                    ': ' +
                                    currentLocaleData.name
                                "
                                @click="cycleLanguage"
                            >
                                <Globe class="h-3.5 w-3.5" />
                                <span
                                    class="notranslate font-bold uppercase tracking-wider"
                                    translate="no"
                                    >{{
                                        currentLocale === 'en'
                                            ? 'EN'
                                            : currentLocale === 'su'
                                              ? 'SU'
                                              : 'ID'
                                    }}</span
                                >
                            </button>

                            <!-- Hide Floating Button -->
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-white/85 transition hover:bg-white/20 hover:text-white"
                                :title="t('a11y_hide_button')"
                                @click="
                                    isHidden = true;
                                    isOpen = false;
                                "
                            >
                                <EyeOff class="h-4 w-4" />
                            </button>

                            <!-- Close Button -->
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-white/85 transition hover:bg-white/20 hover:text-white"
                                :aria-label="t('nav_close')"
                                @click="isOpen = false"
                            >
                                <X class="h-4.5 w-4.5" />
                            </button>
                        </div>
                    </div>

                    <!-- 1b. Header (Sub-Page Views: Statement & Report) -->
                    <div
                        v-else
                        class="flex items-center justify-between bg-gradient-to-r from-[#1B4D20] via-[#123616] to-[#0c260f] px-4 py-3 text-white shadow-sm"
                    >
                        <button
                            type="button"
                            class="flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 text-xs font-bold text-white transition hover:bg-white/25 active:scale-95"
                            @click="currentView = 'options'"
                        >
                            <ArrowLeft class="h-3.5 w-3.5" />
                            <span>{{ t('a11y_back') }}</span>
                        </button>

                        <h2 class="text-sm font-bold tracking-tight">
                            {{
                                currentView === 'statement'
                                    ? t('a11y_statement')
                                    : t('a11y_report_issue')
                            }}
                        </h2>

                        <button
                            type="button"
                            class="rounded-lg p-1.5 text-white/85 transition hover:bg-white/20 hover:text-white"
                            :aria-label="t('nav_close')"
                            @click="isOpen = false"
                        >
                            <X class="h-4.5 w-4.5" />
                        </button>
                    </div>

                    <!-- 2. Scrollable Body: Options Grid -->
                    <div
                        v-if="currentView === 'options'"
                        class="flex-1 space-y-4 overflow-y-auto p-4 sm:p-5"
                    >
                        <!-- SECTION 1: CONTENT -->
                        <div>
                            <h3
                                class="mb-2.5 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                            >
                                {{ t('a11y_section_content') }}
                            </h3>
                            <div class="grid grid-cols-3 gap-2.5">
                                <!-- Bigger Text (Multi-step with 4 dashes) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.textSizeStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20] text-white shadow-sm dark:border-[#52c25e] dark:bg-[#1B4D20]'
                                             : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="cycleTextSize"
                                >
                                    <ZoomIn class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_bigger_text') }}</span
                                    >
                                    <!-- 4-Dash Level Indicator -->
                                    <div class="mt-2 flex w-12 gap-1">
                                        <span
                                            v-for="i in 4"
                                            :key="i"
                                            class="h-1 flex-1 rounded-full transition-colors"
                                            :class="
                                                i <= settings.textSizeStep
                                                    ? settings.textSizeStep > 0
                                                        ? 'bg-[#F5B800]'
                                                        : 'bg-[#1B4D20]'
                                                    : settings.textSizeStep > 0
                                                      ? 'bg-white/30'
                                                      : 'bg-zinc-200 dark:bg-zinc-700'
                                            "
                                        />
                                    </div>
                                </button>

                                <!-- Bigger Cursor -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.biggerCursor
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('biggerCursor')"
                                >
                                    <MousePointer class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_bigger_cursor') }}</span
                                    >
                                </button>

                                <!-- Tooltips -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.tooltips
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('tooltips')"
                                >
                                    <Info class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_tooltips') }}</span
                                    >
                                </button>

                                <!-- Hide Images -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.hideImages
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('hideImages')"
                                >
                                    <ImageOff class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_hide_images') }}</span
                                    >
                                </button>

                                <!-- Readable Font (Aa representation) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.readableFont
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('readableFont')"
                                >
                                    <span
                                        class="mb-1 font-serif text-2xl font-bold leading-none"
                                        >Aa</span
                                    >
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_readable_font') }}</span
                                    >
                                </button>
                            </div>
                        </div>

                        <!-- SECTION 2: COLORS -->
                        <div>
                            <h3
                                class="mb-2.5 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                            >
                                {{ t('a11y_section_colors') }}
                            </h3>
                            <div class="grid grid-cols-3 gap-2.5">
                                <!-- Invert Colors -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.invertColors
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('invertColors')"
                                >
                                    <Contrast class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_invert_colors') }}</span
                                    >
                                </button>

                                <!-- Brightness (3-Step Level Indicator) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.brightnessStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="cycleBrightness"
                                >
                                    <Sun class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_brightness') }}</span
                                    >
                                    <div class="mt-2 flex w-10 gap-1">
                                        <span
                                            v-for="i in 3"
                                            :key="i"
                                            class="h-1 flex-1 rounded-full transition-colors"
                                            :class="
                                                i <= settings.brightnessStep
                                                    ? 'bg-[#1B4D20] dark:bg-[#F5B800]'
                                                    : 'bg-zinc-200 dark:bg-zinc-700'
                                            "
                                        />
                                    </div>
                                </button>

                                <!-- Contrast (3-Step Level Indicator) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.contrastStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="cycleContrast"
                                >
                                    <Contrast
                                        class="mb-1.5 h-6 w-6 fill-current"
                                    />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_contrast') }}</span
                                    >
                                    <div class="mt-2 flex w-10 gap-1">
                                        <span
                                            v-for="i in 3"
                                            :key="i"
                                            class="h-1 flex-1 rounded-full transition-colors"
                                            :class="
                                                i <= settings.contrastStep
                                                    ? 'bg-[#1B4D20] dark:bg-[#F5B800]'
                                                    : 'bg-zinc-200 dark:bg-zinc-700'
                                            "
                                        />
                                    </div>
                                </button>

                                <!-- Grayscale (Overlapping Circles Icon matching Image 2) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.grayscale
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('grayscale')"
                                >
                                    <svg
                                        class="mb-1.5 h-6 w-6"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <circle cx="9" cy="12" r="5" />
                                        <circle cx="15" cy="12" r="5" />
                                    </svg>
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_grayscale') }}</span
                                    >
                                </button>

                                <!-- Saturation (3-Step Level Indicator) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.saturationStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="cycleSaturation"
                                >
                                    <Droplet class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_saturation') }}</span
                                    >
                                    <div class="mt-2 flex w-10 gap-1">
                                        <span
                                            v-for="i in 3"
                                            :key="i"
                                            class="h-1 flex-1 rounded-full transition-colors"
                                            :class="
                                                i <= settings.saturationStep
                                                    ? 'bg-[#1B4D20] dark:bg-[#F5B800]'
                                                    : 'bg-zinc-200 dark:bg-zinc-700'
                                            "
                                        />
                                    </div>
                                </button>
                            </div>
                        </div>

                        <!-- SECTION 3: NAVIGATION -->
                        <div>
                            <h3
                                class="mb-2.5 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                            >
                                {{ t('a11y_section_navigation') }}
                            </h3>
                            <div class="grid grid-cols-3 gap-2.5">
                                <!-- Reading Guide (Horizontal Pill/Line Icon) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.readingGuide
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('readingGuide')"
                                >
                                    <svg
                                        class="mb-1.5 h-6 w-6"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                        stroke-linecap="round"
                                    >
                                        <line x1="4" y1="12" x2="20" y2="12" />
                                    </svg>
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_reading_guide') }}</span
                                    >
                                </button>

                                <!-- Highlight Links (Chain Link) -->
                                <button
                                    type="button"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.highlightLinks
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleBoolean('highlightLinks')"
                                >
                                    <Link2 class="mb-1.5 h-6 w-6" />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_highlight_links') }}</span
                                    >
                                </button>
                            </div>
                        </div>

                        <!-- Reset Settings Full-Width Button -->
                        <button
                            type="button"
                            class="active:scale-98 flex w-full items-center justify-center gap-2 rounded-xl bg-[#EEF3EE] py-3 text-xs font-bold text-[#1B4D20] transition hover:bg-[#dce8dc] dark:bg-[#1B4D20]/30 dark:text-[#a3e635] dark:hover:bg-[#1B4D20]/50"
                            @click="resetSettings"
                        >
                            <RotateCcw class="h-4 w-4" />
                            <span>{{ t('a11y_reset_settings') }}</span>
                        </button>
                    </div>

                    <!-- 3. Bottom Footer (Only in Options View) -->
                    <div
                        v-if="currentView === 'options'"
                        class="flex items-center justify-between border-t border-zinc-200/80 bg-zinc-50/70 px-4 py-2.5 text-[11px] text-zinc-500 dark:border-zinc-800/80 dark:bg-zinc-950/70 dark:text-zinc-400"
                    >
                        <div class="flex flex-col text-[10px] leading-tight">
                            <button
                                type="button"
                                class="text-left font-semibold text-zinc-600 transition hover:text-[#1B4D20] hover:underline dark:text-zinc-400 dark:hover:text-[#F5B800]"
                                @click="currentView = 'statement'"
                            >
                                {{ t('a11y_statement') }}
                            </button>
                            <button
                                type="button"
                                class="text-left font-semibold text-zinc-600 transition hover:text-[#1B4D20] hover:underline dark:text-zinc-400 dark:hover:text-[#F5B800]"
                                @click="currentView = 'report'"
                            >
                                {{ t('a11y_report_issue') }}
                            </button>
                        </div>

                        <div
                            class="notranslate flex items-center gap-1.5 font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            translate="no"
                        >
                            <span
                                class="shadow-xs flex h-5 w-5 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-black text-[#F5B800] dark:bg-[#F5B800] dark:text-[#123616]"
                            >
                                K
                            </span>
                            <span
                                class="notranslate text-xs font-black tracking-tight"
                                translate="no"
                            >
                                {{ t('a11y_kws_copyright') }}
                            </span>
                        </div>
                    </div>

                    <!-- VIEW 2: ACCESSIBILITY STATEMENT (IN-WIDGET) -->
                    <div
                        v-else-if="currentView === 'statement'"
                        class="flex-1 space-y-3.5 overflow-y-auto p-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                    >
                        <div
                            class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-3 dark:border-emerald-950/60 dark:bg-emerald-950/30"
                        >
                            <div
                                class="flex items-center gap-2 font-bold text-emerald-800 dark:text-emerald-200"
                            >
                                <ShieldCheck
                                    class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                />
                                <span>Kepatuhan WCAG 2.1 Tingkat AA</span>
                            </div>
                            <p
                                class="mt-1 text-[11px] text-emerald-700 dark:text-emerald-300"
                            >
                                Kumpulan Wargi Sukapura (KWS) berkomitmen
                                memastikan situs silsilah ini ramah dan inklusif
                                bagi seluruh wargi.
                            </p>
                        </div>

                        <div>
                            <h4
                                class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-white"
                            >
                                Fitur Ramah Aksesibilitas:
                            </h4>
                            <ul class="mt-2 space-y-1.5 text-[11px]">
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Penskalaan ukuran font adaptif hingga
                                        140%</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Kursor kontras tinggi & berukuran
                                        besar</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Tipografi ramah disleksia (Readable
                                        Font)</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Mode pembalikan warna (Invert Colors)
                                        anti-silau</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Pengatur kecerahan, kontras, &
                                        saturasi</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Panduan garis baca (Reading
                                        Guide)</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Penyorotan tautan interaktif (Highlight
                                        Links)</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Navigasi keyboard lengkap (Tab,
                                        Shift+Tab, Enter)</span
                                    >
                                </li>
                                <li class="flex items-start gap-1.5">
                                    <CheckCircle2
                                        class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                                    />
                                    <span
                                        >Dukungan pembaca layar (NVDA, TalkBack,
                                        VoiceOver)</span
                                    >
                                </li>
                            </ul>
                        </div>

                        <div
                            class="space-y-2 border-t border-zinc-200 pt-3 dark:border-zinc-800"
                        >
                            <button
                                type="button"
                                class="w-full rounded-xl bg-[#EEF3EE] py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-[#dce8dc] dark:bg-[#1B4D20]/30 dark:text-emerald-300"
                                @click="currentView = 'options'"
                            >
                                {{ t('a11y_back_to_settings') }}
                            </button>

                            <a
                                href="/pernyataan-aksesibilitas"
                                class="flex items-center justify-center gap-1.5 py-1 text-[11px] font-semibold text-zinc-500 transition hover:text-[#1B4D20] dark:text-zinc-400 dark:hover:text-[#F5B800]"
                            >
                                <span>{{ t('a11y_open_full_page') }}</span>
                                <ExternalLink class="h-3 w-3" />
                            </a>
                        </div>
                    </div>

                    <!-- VIEW 3: REPORT AN ISSUE (IN-WIDGET) -->
                    <div
                        v-else-if="currentView === 'report'"
                        class="flex-1 space-y-3.5 overflow-y-auto p-4 text-xs leading-relaxed text-zinc-700 dark:text-zinc-300"
                    >
                        <!-- Success Feedback -->
                        <div
                            v-if="isReportSubmitted"
                            class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-4 text-center dark:border-emerald-950/60 dark:bg-emerald-950/30"
                        >
                            <CheckCircle2
                                class="mx-auto h-8 w-8 text-emerald-600 dark:text-emerald-400"
                            />
                            <h4
                                class="mt-2 text-xs font-bold text-emerald-900 dark:text-emerald-100"
                            >
                                {{ t('a11y_report_success_title') }}
                            </h4>
                            <p
                                class="mt-1 text-[11px] text-emerald-700 dark:text-emerald-300"
                            >
                                {{ t('a11y_report_success_desc') }}
                            </p>
                            <div class="mt-4 flex flex-col gap-2">
                                <button
                                    type="button"
                                    class="rounded-lg bg-[#1B4D20] py-2 text-xs font-bold text-white transition hover:bg-[#123616]"
                                    @click="resetWidgetReport"
                                >
                                    {{ t('a11y_report_another') }}
                                </button>
                                <button
                                    type="button"
                                    class="rounded-lg border border-zinc-300 py-1.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200"
                                    @click="currentView = 'options'"
                                >
                                    {{ t('a11y_back_to_settings') }}
                                </button>
                            </div>
                        </div>

                        <!-- Form Input -->
                        <form
                            v-else
                            class="space-y-3"
                            @submit.prevent="submitWidgetReport"
                        >
                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-400"
                                >
                                    Kategori Kendala
                                    <span class="text-[#B48200] dark:text-[#F5B800]">*</span>
                                </label>
                                <select
                                    v-model="reportCategory"
                                    class="mt-1 w-full rounded-xl border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                >
                                    <option
                                        v-for="(cat, idx) in reportCategories"
                                        :key="idx"
                                        :value="cat"
                                    >
                                        {{ cat }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-400"
                                >
                                    Bagian / Halaman
                                </label>
                                <input
                                    v-model="reportLocation"
                                    type="text"
                                    placeholder="Misal: Bagan Silsilah, Form Cari"
                                    class="mt-1 w-full rounded-xl border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-400"
                                >
                                    Uraian Kendala
                                    <span class="text-[#B48200] dark:text-[#F5B800]">*</span>
                                </label>
                                <textarea
                                    v-model="reportDesc"
                                    rows="3"
                                    required
                                    placeholder="Tuliskan teks mana yang sulit dibaca atau tombol yang tidak merespons..."
                                    class="mt-1 w-full rounded-xl border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                ></textarea>
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-400"
                                >
                                    Kontak Anda (Opsional)
                                </label>
                                <input
                                    v-model="reportContact"
                                    type="text"
                                    placeholder="No. WhatsApp / Email"
                                    class="mt-1 w-full rounded-xl border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                />
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <button
                                    type="submit"
                                    :disabled="!reportDesc.trim()"
                                    class="flex-1 rounded-xl bg-[#1B4D20] py-2 text-xs font-bold text-white shadow transition hover:bg-[#123616] disabled:opacity-50"
                                >
                                    Kirim Laporan
                                </button>

                                <button
                                    type="button"
                                    class="flex items-center justify-center gap-1 rounded-xl border border-emerald-500 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300"
                                    title="Kirim via WhatsApp"
                                    @click="sendWidgetWhatsApp"
                                >
                                    <MessageCircle
                                        class="h-4 w-4 text-emerald-600"
                                    />
                                    <span>WhatsApp</span>
                                </button>
                            </div>

                            <div class="pt-2 text-center">
                                <a
                                    href="/laporkan-masalah"
                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-zinc-500 transition hover:text-[#1B4D20] dark:text-zinc-400 dark:hover:text-[#F5B800]"
                                >
                                    <span>Buka Formulir di Halaman Penuh</span>
                                    <ExternalLink class="h-3 w-3" />
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </Transition>
        </div>
    </Teleport>
</template>
