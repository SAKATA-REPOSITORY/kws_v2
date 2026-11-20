<script setup lang="ts">
import { useLocale, type LocaleCode } from '@/composables/useLocale';
import { usePreloader } from '@/composables/usePreloader';
import { useVirtualKeyboard } from '@/composables/useVirtualKeyboard';
import { router } from '@inertiajs/vue3';
import { onClickOutside, useMouse } from '@vueuse/core';
import {
    Accessibility,
    ArrowLeft,
    Camera,
    CheckCircle2,
    ChevronDown,
    Contrast,
    Droplet,
    ExternalLink,
    EyeOff,
    Globe,
    ImageOff,
    Info,
    Lightbulb,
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
const { isPreloaderActive } = usePreloader();
const { isKeyboardOpen } = useVirtualKeyboard();

// In-widget report form state
const reportCategory = ref('Teks & Ukuran Huruf');
const reportDesc = ref('');
const reportContact = ref('');
const isReportSubmitted = ref(false);
const isSubmittingReport = ref(false);
const reportScreenshot = ref<File | null>(null);
const screenshotPreview = ref<string | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);
const uploadError = ref<string | null>(null);

function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    uploadError.value = null;
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        uploadError.value = 'File bukti harus berupa gambar (JPG, PNG, WEBP).';
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        uploadError.value = 'Ukuran gambar maksimal 5 MB.';
        return;
    }

    reportScreenshot.value = file;
    screenshotPreview.value = URL.createObjectURL(file);
}

function removeScreenshot() {
    reportScreenshot.value = null;
    if (screenshotPreview.value) {
        URL.revokeObjectURL(screenshotPreview.value);
        screenshotPreview.value = null;
    }
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
    uploadError.value = null;
}

const reportCategories = [
    'Teks & Ukuran Huruf',
    'Kontras & Warna',
    'Navigasi Keyboard',
    'Pembaca Layar (Screen Reader)',
    'Gambar & Media',
    'Lainnya / Saran',
];

interface LocationOptionGroup {
    group: string;
    items: string[];
}

const locationOptions: LocationOptionGroup[] = [
    {
        group: 'Halaman & Fitur Utama',
        items: [
            'Beranda / Landing Page Utama',
            'Bagan Pohon Silsilah Keluarga (Tree Diagram)',
            'Pencarian Silsilah & Garis Keturunan',
            'Tanya Jawab (FAQ)',
            'Galeri & Khazanah Arsip Foto',
            'Tentang KWS & Sejarah Sukapura',
            'Hubungi Kami / Kontak Sekretariat',
        ],
    },
    {
        group: 'Layanan & Keanggotaan',
        items: [
            'Formulir Pendaftaran Anggota (Wargi)',
            'Formulir Registrasi Kepala Keluarga',
            'Halaman Masuk (Login)',
            'Profil & Pengaturan Akun',
            'Formulir Titip Kenangan / Foto Galeri',
        ],
    },
    {
        group: 'Komponen & Tampilan',
        items: [
            'Menu Navigasi (Header / Bilah Atas)',
            'Bilah Bawah (Footer)',
            'Widget Alat Bantu Aksesibilitas',
            'Tampilan Layar Ponsel (Mobile)',
        ],
    },
    {
        group: 'Pilihan Lainnya',
        items: [
            'Lainnya (Ketik Manual / Spesifik)',
        ],
    },
];

function detectCurrentPageInfo(): { name: string; path: string } {
    if (typeof window === 'undefined') {
        return { name: 'Beranda / Landing Page Utama', path: '/' };
    }
    const path = window.location.pathname;
    if (path === '/' || path === '') {
        return { name: 'Beranda / Landing Page Utama', path: '/' };
    }
    if (path.startsWith('/galeri') || path.startsWith('/gallery')) {
        return { name: 'Galeri & Khazanah Arsip Foto', path: '/galeri' };
    }
    if (path.startsWith('/faq')) {
        return { name: 'Tanya Jawab (FAQ)', path: '/faq' };
    }
    if (path.startsWith('/tentang-kami') || path.startsWith('/about')) {
        return { name: 'Tentang KWS & Sejarah Sukapura', path: '/tentang-kami' };
    }
    if (path.startsWith('/kontak') || path.startsWith('/contact')) {
        return { name: 'Hubungi Kami / Kontak Sekretariat', path: '/kontak' };
    }
    if (path.startsWith('/register/kepala-keluarga')) {
        return { name: 'Formulir Registrasi Kepala Keluarga', path: '/register/kepala-keluarga' };
    }
    if (path.startsWith('/register')) {
        return { name: 'Formulir Pendaftaran Anggota (Wargi)', path: '/register' };
    }
    if (path.startsWith('/login')) {
        return { name: 'Halaman Masuk (Login)', path: '/login' };
    }
    if (path.startsWith('/profile')) {
        return { name: 'Profil & Pengaturan Akun', path: '/profile' };
    }
    if (path.startsWith('/kebijakan-privasi') || path.startsWith('/privacy-policy')) {
        return { name: 'Kebijakan Privasi', path: '/kebijakan-privasi' };
    }
    if (path.startsWith('/ketentuan-layanan') || path.startsWith('/terms-of-service')) {
        return { name: 'Ketentuan Layanan', path: '/ketentuan-layanan' };
    }
    if (path.startsWith('/pernyataan-aksesibilitas')) {
        return { name: 'Pernyataan Aksesibilitas', path: '/pernyataan-aksesibilitas' };
    }
    if (path.startsWith('/laporkan-masalah')) {
        return { name: 'Formulir Laporan Masalah', path: '/laporkan-masalah' };
    }
    if (path.startsWith('/superadmin')) {
        return { name: `Panel Superadmin (${path})`, path };
    }
    return { name: document.title ? document.title.split('|')[0].trim() : path, path };
}

const detectedPage = ref({ name: 'Beranda / Landing Page Utama', path: '/' });
const selectedLocation = ref('');
const customLocation = ref('');

function initDetectedPage() {
    detectedPage.value = detectCurrentPageInfo();
    if (!selectedLocation.value || selectedLocation.value.startsWith('Halaman Saat Ini:')) {
        selectedLocation.value = `Halaman Saat Ini: ${detectedPage.value.name}`;
    }
}

const effectiveReportLocation = computed(() => {
    if (selectedLocation.value === 'Lainnya (Ketik Manual / Spesifik)') {
        return customLocation.value.trim() || 'Bagian / Halaman Lainnya';
    }
    return (
        selectedLocation.value ||
        (typeof window !== 'undefined' ? window.location.pathname : 'Umum')
    );
});

watch(currentView, (val) => {
    if (val === 'report') {
        initDetectedPage();
    }
});

function submitWidgetReport() {
    if (!reportDesc.value.trim()) {
        return;
    }
    isSubmittingReport.value = true;
    uploadError.value = null;

    const payload: Record<string, any> = {
        category: reportCategory.value,
        page_url: effectiveReportLocation.value,
        description: reportDesc.value,
        reporter_name: 'Wargi (via Widget Aksesibilitas)',
        reporter_email: reportContact.value,
        severity: 'normal',
    };

    if (reportScreenshot.value) {
        payload.screenshot = reportScreenshot.value;
    }

    router.post(
        '/laporkan-masalah',
        payload,
        {
            preserveScroll: true,
            preserveState: true,
            forceFormData: true,
            onSuccess: () => {
                isSubmittingReport.value = false;
                isReportSubmitted.value = true;
            },
            onError: (errors: Record<string, string>) => {
                isSubmittingReport.value = false;
                if (errors.screenshot || errors.image) {
                    uploadError.value = errors.screenshot || errors.image;
                } else {
                    isReportSubmitted.value = true;
                }
            },
        },
    );
}

function sendWidgetWhatsApp() {
    const hasImageText = reportScreenshot.value
        ? `\n- Bukti Gambar: ${reportScreenshot.value.name} (terlampir di tiket web)`
        : '';
    const text = `Halo Pengurus KWS, saya ingin melaporkan kendala aksesibilitas di web Silsilah KWS:
- Kategori: ${reportCategory.value}
- Bagian: ${effectiveReportLocation.value}
- Kendala: ${reportDesc.value || '-'}${hasImageText}
- Kontak: ${reportContact.value || '-'}`;
    window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
}

function resetWidgetReport() {
    isReportSubmitted.value = false;
    customLocation.value = '';
    reportDesc.value = '';
    reportContact.value = '';
    removeScreenshot();
    initDetectedPage();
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

// =========================================================================
// DRAGGABLE FLOATING ACCESSIBILITY BUTTON (MOBILE & DESKTOP FREELY MOVABLE)
// =========================================================================
interface Point {
    x: number;
    y: number;
}

const btnPos = ref<{ x: number | null; y: number | null }>({
    x: null,
    y: null,
});

const isMobile = ref(typeof window !== 'undefined' ? window.innerWidth < 640 : false);
const isDragging = ref(false);
let isPointerPressed = false;
let dragStartX = 0;
let dragStartY = 0;
let initialBtnX = 0;
let initialBtnY = 0;
let hasMoved = false;
let ignoreNextClick = false;
let activeTouchMoveHandler: ((e: TouchEvent) => void) | null = null;
let activeTouchEndHandler: ((e: TouchEvent) => void) | null = null;

function cleanupTouchListeners() {
    if (typeof window !== 'undefined') {
        if (activeTouchMoveHandler) {
            window.removeEventListener('touchmove', activeTouchMoveHandler);
            activeTouchMoveHandler = null;
        }
        if (activeTouchEndHandler) {
            window.removeEventListener('touchend', activeTouchEndHandler);
            window.removeEventListener('touchcancel', activeTouchEndHandler);
            activeTouchEndHandler = null;
        }
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
        document.body.style.overscrollBehavior = '';
        document.body.style.userSelect = '';
        document.body.style.touchAction = '';
    }
}

function getButtonDimensions() {
    if (typeof window === 'undefined') return { width: 48, height: 48 };
    const isSmall = window.innerWidth < 375;
    const isMedium = window.innerWidth >= 375 && window.innerWidth < 640;
    const size = isSmall ? 44 : isMedium ? 48 : 56;
    return { width: size, height: size };
}

function clampPosition(x: number, y: number): Point {
    if (typeof window === 'undefined') return { x, y };
    const { width, height } = getButtonDimensions();
    const margin = 12;
    const minX = margin;
    const maxX = Math.max(margin, window.innerWidth - width - margin);
    const minY = 65; // Clear of top capsule navbar
    const maxY = Math.max(minY, window.innerHeight - height - 85); // Clear of bottom navbar

    return {
        x: Math.max(minX, Math.min(maxX, x)),
        y: Math.max(minY, Math.min(maxY, y)),
    };
}

function snapToEdge(currentX: number, currentY: number): Point {
    if (typeof window === 'undefined') return { x: currentX, y: currentY };
    const { width } = getButtonDimensions();
    const margin = 14;
    const centerX = currentX + width / 2;
    const targetX =
        centerX < window.innerWidth / 2 ? margin : Math.max(margin, window.innerWidth - width - margin);
    const clamped = clampPosition(targetX, currentY);
    return { x: targetX, y: clamped.y };
}

function initBtnPos() {
    if (typeof window === 'undefined') return;
    isMobile.value = window.innerWidth < 640;

    // Desktop mode: position is strictly fixed at bottom-6 left-6 (managed via CSS)
    if (!isMobile.value) {
        btnPos.value = { x: null, y: null };
        return;
    }

    try {
        const saved = localStorage.getItem('kws-a11y-btn-pos');
        if (saved) {
            const parsed = JSON.parse(saved);
            if (typeof parsed.x === 'number' && typeof parsed.y === 'number') {
                btnPos.value = clampPosition(parsed.x, parsed.y);
                return;
            }
        }
    } catch {
        // Fallback
    }

    // Default position on mobile: middle-right side (away from bottom bar and left headings)
    const { width } = getButtonDimensions();
    const defaultX = Math.max(14, window.innerWidth - width - 14);
    const defaultY = Math.round(window.innerHeight * 0.58);
    btnPos.value = clampPosition(defaultX, defaultY);
}

function onTouchStart(e: TouchEvent) {
    if (e.touches.length !== 1) return;

    // CRITICAL: Immediately prevent default on the initial touch event!
    // Per W3C Touch Events spec: "If touchstart is canceled, no scrolling or zooming gestures will be started by the user agent."
    if (e.cancelable) {
        e.preventDefault();
    }
    e.stopPropagation();

    const touch = e.touches[0];
    startDrag(touch.clientX, touch.clientY);

    // Clean up any stale listeners first
    cleanupTouchListeners();

    activeTouchMoveHandler = (moveEvt: TouchEvent) => {
        if (!isPointerPressed) return;
        // CRITICAL: Stop mobile browser from initiating background page scroll!
        if (moveEvt.cancelable) {
            moveEvt.preventDefault();
        }
        moveEvt.stopPropagation();

        if (moveEvt.touches.length === 1) {
            const currentTouch = moveEvt.touches[0];
            handleMove(currentTouch.clientX, currentTouch.clientY);
        }
    };

    activeTouchEndHandler = (endEvt: TouchEvent) => {
        const touch = endEvt.changedTouches?.[0];
        const endX = touch ? touch.clientX : dragStartX;
        const endY = touch ? touch.clientY : dragStartY;
        const totalDist = Math.hypot(endX - dragStartX, endY - dragStartY);

        cleanupTouchListeners();

        if (!hasMoved && totalDist <= 6) {
            // It was a tap! Open/close accessibility menu directly
            isPointerPressed = false;
            isDragging.value = false;
            ignoreNextClick = true;
            isOpen.value = !isOpen.value;
            setTimeout(() => {
                ignoreNextClick = false;
            }, 300);
        } else {
            // It was an intentional drag
            endDrag();
        }
    };

    window.addEventListener('touchmove', activeTouchMoveHandler, { passive: false });
    window.addEventListener('touchend', activeTouchEndHandler, { passive: false });
    window.addEventListener('touchcancel', activeTouchEndHandler, { passive: false });
}

function onMouseDown(e: MouseEvent) {
    if (e.button !== 0) return;
    // Desktop button is strictly fixed; do not allow mouse dragging
    if (!isMobile.value) return;

    if (e.cancelable) {
        e.preventDefault();
    }
    e.stopPropagation();

    startDrag(e.clientX, e.clientY);

    const onMouseMove = (moveEvent: MouseEvent) => {
        if (moveEvent.cancelable) {
            moveEvent.preventDefault();
        }
        moveEvent.stopPropagation();
        handleMove(moveEvent.clientX, moveEvent.clientY);
    };

    const onMouseUp = (upEvent: MouseEvent) => {
        window.removeEventListener('mousemove', onMouseMove);
        window.removeEventListener('mouseup', onMouseUp);
        cleanupTouchListeners();

        const totalDist = Math.hypot(upEvent.clientX - dragStartX, upEvent.clientY - dragStartY);
        if (!hasMoved && totalDist <= 6) {
            isPointerPressed = false;
            isDragging.value = false;
            isOpen.value = !isOpen.value;
            ignoreNextClick = true;
            setTimeout(() => {
                ignoreNextClick = false;
            }, 300);
        } else {
            endDrag();
        }
    };

    window.addEventListener('mousemove', onMouseMove, { passive: false });
    window.addEventListener('mouseup', onMouseUp);
}

function startDrag(clientX: number, clientY: number) {
    isPointerPressed = true;
    hasMoved = false;
    dragStartX = clientX;
    dragStartY = clientY;

    if (btnPos.value.x === null || btnPos.value.y === null) {
        initBtnPos();
    }

    initialBtnX = btnPos.value.x ?? (window.innerWidth - 48 - 14);
    initialBtnY = btnPos.value.y ?? Math.round(window.innerHeight * 0.58);
}

function handleMove(clientX: number, clientY: number) {
    if (!isPointerPressed) return;
    const dx = clientX - dragStartX;
    const dy = clientY - dragStartY;

    if (!hasMoved && Math.hypot(dx, dy) > 4) {
        hasMoved = true;
        isDragging.value = true;
        if (typeof document !== 'undefined') {
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';
            document.body.style.overscrollBehavior = 'none';
            document.body.style.userSelect = 'none';
            document.body.style.touchAction = 'none';
        }
    }

    if (hasMoved) {
        btnPos.value = clampPosition(initialBtnX + dx, initialBtnY + dy);
    }
}

function endDrag() {
    if (!isPointerPressed) return;
    isPointerPressed = false;

    if (hasMoved) {
        ignoreNextClick = true;
        isDragging.value = false;

        if (btnPos.value.x !== null && btnPos.value.y !== null) {
            const snapped = snapToEdge(btnPos.value.x, btnPos.value.y);
            btnPos.value = snapped;
            try {
                localStorage.setItem('kws-a11y-btn-pos', JSON.stringify(snapped));
            } catch {}
        }

        setTimeout(() => {
            ignoreNextClick = false;
        }, 300);
    } else {
        isDragging.value = false;
    }
}

function handleBtnClick() {
    if (ignoreNextClick) return;
    isOpen.value = !isOpen.value;
}

function handleWindowResize() {
    if (typeof window === 'undefined') return;
    const prevMobile = isMobile.value;
    isMobile.value = window.innerWidth < 640;

    if (!isMobile.value) {
        // Desktop: button is strictly fixed at bottom-6 left-6
        btnPos.value = { x: null, y: null };
        isDragging.value = false;
        cleanupTouchListeners();
    } else if (!prevMobile && isMobile.value) {
        // Transitioned from desktop to mobile: initialize mobile position
        initBtnPos();
    } else if (btnPos.value.x !== null && btnPos.value.y !== null) {
        btnPos.value = clampPosition(btnPos.value.x, btnPos.value.y);
    }
}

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

// ==========================================
// ACCESSIBLE SMART TOOLTIPS ENGINE
// ==========================================
const showTooltipBanner = ref(false);
let bannerTimeout: ReturnType<typeof setTimeout> | null = null;

interface TooltipState {
    visible: boolean;
    title: string;
    description: string;
    actionHint?: string;
    x: number;
    y: number;
    arrowLeft: number;
    placement: 'top' | 'bottom';
}

const activeTooltip = ref<TooltipState>({
    visible: false,
    title: '',
    description: '',
    actionHint: '',
    x: 0,
    y: 0,
    arrowLeft: 20,
    placement: 'top',
});

function toggleTooltips() {
    settings.value.tooltips = !settings.value.tooltips;
    if (settings.value.tooltips) {
        showTooltipBanner.value = true;
        if (bannerTimeout) clearTimeout(bannerTimeout);
        bannerTimeout = setTimeout(() => {
            showTooltipBanner.value = false;
        }, 8000);
    } else {
        showTooltipBanner.value = false;
        hideTooltip();
    }
}

function hideTooltip() {
    activeTooltip.value.visible = false;
}

function findTooltipData(
    el: HTMLElement,
): { title: string; desc: string; hint?: string } | null {
    // Navigation elements never show tooltip preview boxes
    if (
        el.closest('[data-mobile-bottom-nav]') ||
        el.closest('[data-navbar]') ||
        el.closest('nav')
    ) {
        return null;
    }

    // 1. Explicit data attributes on element or its parents
    const explicitDesc =
        el.getAttribute('data-tooltip-desc') || el.getAttribute('data-tooltip');
    const explicitTitle =
        el.getAttribute('data-tooltip-title') || el.getAttribute('aria-label');

    if (explicitDesc) {
        return {
            title: explicitTitle || 'Panduan Elemen',
            desc: explicitDesc,
            hint: el.getAttribute('data-tooltip-hint') || undefined,
        };
    }

    // 2. Suppress and extract native title if present
    const nativeTitle =
        el.getAttribute('title') || el.getAttribute('data-a11y-title');
    if (nativeTitle) {
        if (!el.getAttribute('data-a11y-title')) {
            el.setAttribute('data-a11y-title', nativeTitle);
            el.removeAttribute('title'); // suppress browser default delayed gray tooltip
        }
        return {
            title: el.getAttribute('aria-label') || 'Keterangan Elemen',
            desc: nativeTitle,
            hint:
                el.tagName === 'BUTTON'
                    ? 'Klik untuk memilih'
                    : el.tagName === 'A'
                      ? 'Klik untuk membuka tautan'
                      : undefined,
        };
    }

    // 3. Accessibility widget options detection
    if (el.closest('[data-a11y-opt="text-size"]')) {
        return {
            title: 'Perbesar Ukuran Teks',
            desc: 'Meningkatkan ukuran huruf di seluruh halaman (hingga 140%) untuk mempermudah pembacaan.',
            hint: 'Klik untuk berganti level ukuran (Normal -> 110% -> 120% -> 130% -> 140%)',
        };
    }
    if (el.closest('[data-a11y-opt="cursor"]')) {
        return {
            title: 'Kursor Ukuran Besar',
            desc: 'Mengubah kursor mouse menjadi penunjuk besar berwarna kontras tinggi agar mudah dilacak di layar.',
            hint: 'Klik untuk mengaktifkan / menonaktifkan',
        };
    }
    if (el.closest('[data-a11y-opt="tooltips"]')) {
        return {
            title: 'Petunjuk Info Interaktif (Tooltips)',
            desc: settings.value.tooltips
                ? 'Mode petunjuk info sedang aktif. Menampilkan kotak panduan fungsi secara instan saat kursor diarahkan ke elemen website.'
                : 'Mengaktifkan kotak panduan petunjuk fungsi instan saat kursor diarahkan ke tombol, menu, atau kartu.',
            hint: settings.value.tooltips
                ? 'Klik untuk menonaktifkan panduan'
                : 'Klik untuk mengaktifkan panduan',
        };
    }
    if (el.closest('[data-a11y-opt="hide-images"]')) {
        return {
            title: 'Sembunyikan Gambar',
            desc: 'Menyembunyikan gambar latar dan visual untuk fokus penuh pada membaca arsip teks.',
            hint: 'Klik untuk menyembunyikan / menampilkan kembali gambar',
        };
    }
    if (el.closest('[data-a11y-opt="readable-font"]')) {
        return {
            title: 'Font Ramah Baca',
            desc: 'Mengubah jenis huruf di seluruh situs menjadi font sans-serif standar yang jelas dan mudah dieja bagi penyandang disleksia.',
            hint: 'Klik untuk beralih font ramah baca',
        };
    }
    if (el.closest('[data-a11y-opt="invert"]')) {
        return {
            title: 'Inversi Warna',
            desc: 'Membalikkan spektrum warna layar untuk menciptakan kontras tinggi dan mengurangi ketegangan mata.',
            hint: 'Klik untuk membalik warna tampilan',
        };
    }
    if (el.closest('[data-a11y-opt="brightness"]')) {
        return {
            title: 'Pengaturan Kecerahan Layar',
            desc: 'Menyesuaikan tingkat terang atau redupnya layar (Normal, 120%, 140%, atau 80%).',
            hint: 'Klik untuk mengganti tingkat kecerahan',
        };
    }
    if (el.closest('[data-a11y-opt="contrast"]')) {
        return {
            title: 'Pengaturan Kontras Warna',
            desc: 'Meningkatkan ketajaman perbedaan antara warna latar belakang dan teks hingga 200%.',
            hint: 'Klik untuk mengganti rasio kontras',
        };
    }
    if (el.closest('[data-a11y-opt="grayscale"]')) {
        return {
            title: 'Mode Skala Abu-abu (Monokrom)',
            desc: 'Menghilangkan semua warna dan menampilkan tampilan situs dalam nuansa hitam putih murni.',
            hint: 'Klik untuk mengaktifkan / menonaktifkan mode monokrom',
        };
    }
    if (el.closest('[data-a11y-opt="saturation"]')) {
        return {
            title: 'Tingkat Kejenuhan Warna (Saturasi)',
            desc: 'Mengatur kepekatan dan intensitas warna (Normal, 150%, 200%, atau 50% warna pastel).',
            hint: 'Klik untuk mengatur saturasi warna',
        };
    }
    if (el.closest('[data-a11y-opt="reading-guide"]')) {
        return {
            title: 'Garis Panduan Membaca',
            desc: 'Menampilkan mistar horizontal penuntun mata yang bergerak mengikuti kursor mouse saat membaca paragraf.',
            hint: 'Klik untuk menampilkan / menyembunyikan garis panduan',
        };
    }
    if (el.closest('[data-a11y-opt="highlight-links"]')) {
        return {
            title: 'Sorot Tautan (Highlight Links)',
            desc: 'Memberi penanda stabilo kuning terang dan garis bawah tebal pada setiap teks tautan yang bisa diklik.',
            hint: 'Klik untuk menandai semua tautan di layar',
        };
    }
    if (el.closest('[data-a11y-opt="reset"]')) {
        return {
            title: 'Atur Ulang Pengaturan',
            desc: 'Mengembalikan seluruh pengaturan aksesibilitas ke kondisi default.',
            hint: 'Klik untuk me-reset pengaturan',
        };
    }

    // Interactive elements across the landing page & navbar
    if (el.tagName === 'INPUT' && (el as HTMLInputElement).type === 'text') {
        return {
            title: 'Pencarian Anggota Silsilah',
            desc: 'Ketik nama lengkap, nama panggilan, atau tempat lahir untuk menemukan posisi anggota dalam diagram silsilah keluarga.',
            hint: 'Ketik kata kunci untuk mencari instan',
        };
    }

    const text = el.innerText?.trim();
    const href = el.getAttribute('href');

    if (el.closest('[data-brand-logo]')) {
        return {
            title: 'Lambang Resmi KWS (1920)',
            desc: 'Identitas resmi lambang kebesaran Kumpulan Wargi Sukapura yang berdiri sejak tahun 1920 menjaga sejarah leluhur Sukapura.',
            hint: 'Lambang identitas resmi organisasi',
        };
    }

    if (el.closest('[data-theme-toggle]') || el.closest('#theme-toggle')) {
        return {
            title: 'Ganti Mode Tampilan (Tema)',
            desc: 'Beralih antara Mode Terang (kanvas hangat #F8FAF7) dan Mode Gelap (warna hitam netral zinc-950).',
            hint: 'Klik untuk beralih mode terang / gelap',
        };
    }

    if (el.closest('[data-lang-selector]')) {
        return {
            title: 'Pilihan Bahasa Situs',
            desc: 'Mengubah bahasa tampilan website antara Bahasa Indonesia, English (US), dan Basa Sunda.',
            hint: 'Klik untuk memilih bahasa',
        };
    }

    if (el.closest('a[href*="/superadmin"], button[data-superadmin]')) {
        return {
            title: 'Portal Otoritas Superadmin',
            desc: 'Akses masuk khusus bagi pengurus dan administrator utama sistem silsilah KWS.',
            hint: 'Klik untuk membuka login superadmin',
        };
    }

    if (
        el.closest('#pohon-silsilah') ||
        el.closest('.family-node') ||
        el.closest('[data-member-id]')
    ) {
        return {
            title: 'Kartu Anggota Silsilah',
            desc: 'Klik kartu ini untuk membuka biodata lengkap, tanggal lahir, riwayat pasangan, dan anak keturunan.',
            hint: 'Klik untuk detail lengkap anggota',
        };
    }

    if (el.closest('[data-tree-zoom="in"]')) {
        return {
            title: 'Perbesar Bagan Pohon (+)',
            desc: 'Memperbesar diagram silsilah agar nama dan garis keturunan terlihat lebih besar dan jelas.',
            hint: 'Klik untuk memperbesar tampilan bagan',
        };
    }

    if (el.closest('[data-tree-zoom="out"]')) {
        return {
            title: 'Perkecil Bagan Pohon (-)',
            desc: 'Memperkecil diagram silsilah untuk melihat gambaran menyeluruh beberapa generasi sekaligus.',
            hint: 'Klik untuk memperkecil tampilan bagan',
        };
    }

    if (el.closest('[data-tree-zoom="reset"]')) {
        return {
            title: 'Atur Ulang Skala Perbesaran',
            desc: 'Mengembalikan ukuran tampilan pohon silsilah ke skala optimal yang pas di layar perangkat.',
            hint: 'Klik untuk mereset skala perbesaran',
        };
    }

    if (el.closest('[data-video-toggle]')) {
        return {
            title: 'Kendali Pemutaran Video Latar',
            desc: 'Jeda atau putar kembali video latar belakang gerak sinematik suasana Sukapura.',
            hint: 'Klik untuk jeda / putar video',
        };
    }

    // Quick access buttons
    if (text?.includes('Pohon Silsilah')) {
        return {
            title: 'Jelajahi Pohon Silsilah',
            desc: 'Lompat langsung ke diagram bagan silsilah keluarga interaktif.',
            hint: 'Klik untuk menuju diagram pohon',
        };
    }
    if (text?.includes('Cari Anggota')) {
        return {
            title: 'Pencarian Cepat Wargi',
            desc: 'Membuka dan memfokuskan kursor ke kolom pencarian anggota keluarga di bagian atas.',
            hint: 'Klik untuk mulai mencari nama',
        };
    }
    if (text?.includes('Tanya Admin')) {
        return {
            title: 'Konsultasi Pengurus Silsilah',
            desc: 'Kirim pesan atau konsultasikan penambahan data silsilah keluarga kepada pengurus KWS.',
            hint: 'Klik untuk konsultasi',
        };
    }
    if (text?.includes('Tentang KWS')) {
        return {
            title: 'Arsip Sejarah KWS',
            desc: 'Pelajari kilas balik pendirian Kumpulan Wargi Sukapura sejak tahun 1920.',
            hint: 'Klik untuk membaca sejarah',
        };
    }

    // Accessibility widget trigger button itself
    if (
        el.closest('button[data-a11y-trigger]') ||
        el.getAttribute('aria-label') === t('a11y_title')
    ) {
        return {
            title: 'Opsi Aksesibilitas Web',
            desc: 'Buka menu panel pengaturan ukuran teks, kontras, warna, dan fitur pembaca ramah disabilitas.',
            hint: 'Klik untuk membuka panel aksesibilitas',
        };
    }

    // Generic fallback for buttons or links with aria-label or inner text
    const aria = el.getAttribute('aria-label');
    if (aria) {
        return {
            title: 'Panduan Navigasi',
            desc: aria,
            hint:
                el.tagName === 'A'
                    ? 'Klik untuk membuka tautan'
                    : 'Klik untuk memilih',
        };
    }

    if (
        text &&
        text.length > 2 &&
        text.length < 50 &&
        (el.tagName === 'BUTTON' || el.tagName === 'A')
    ) {
        return {
            title: text,
            desc: `Elemen interaktif "${text}".`,
            hint:
                el.tagName === 'A' ? 'Klik untuk navigasi' : 'Klik untuk aksi',
        };
    }

    return null;
}

function handlePointerOver(e: Event) {
    if (!settings.value.tooltips) return;
    const rawTarget = e.target as HTMLElement | null;
    if (
        !rawTarget ||
        rawTarget.closest('[data-mobile-bottom-nav]') ||
        rawTarget.closest('[data-navbar]') ||
        rawTarget.closest('nav')
    ) {
        hideTooltip();
        return;
    }

    const target = rawTarget.closest(
        'button, a, input, select, textarea, [data-tooltip], [title], [aria-label], [data-a11y-opt], [role="button"]',
    ) as HTMLElement | null;

    if (!target) {
        hideTooltip();
        return;
    }

    const data = findTooltipData(target);
    if (!data) {
        hideTooltip();
        return;
    }

    const rect = target.getBoundingClientRect();
    const tooltipWidth = 280;
    const tooltipHeight = 110;

    let x = rect.left + rect.width / 2 - tooltipWidth / 2;
    if (x < 16) x = 16;
    if (
        typeof window !== 'undefined' &&
        x + tooltipWidth > window.innerWidth - 16
    ) {
        x = window.innerWidth - tooltipWidth - 16;
    }

    let placement: 'top' | 'bottom' = 'top';
    let y = rect.top - tooltipHeight - 12;

    if (rect.top < tooltipHeight + 20) {
        placement = 'bottom';
        y = rect.bottom + 12;
    }

    const targetCenter = rect.left + rect.width / 2;
    const arrowLeft = Math.max(
        16,
        Math.min(tooltipWidth - 16, targetCenter - x),
    );

    activeTooltip.value = {
        visible: true,
        title: data.title,
        description: data.desc,
        actionHint: data.hint,
        x,
        y,
        arrowLeft,
        placement,
    };
}

function handlePointerOut(e: Event) {
    if (!settings.value.tooltips) return;
    const related = (e as MouseEvent).relatedTarget as HTMLElement | null;
    if (
        !related ||
        !related.closest(
            'button, a, input, select, textarea, [data-tooltip], [title], [aria-label], [data-a11y-opt], [role="button"]',
        )
    ) {
        hideTooltip();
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
    showTooltipBanner.value = false;
    hideTooltip();
    try {
        localStorage.removeItem('kws-accessibly-settings');
    } catch {
        // Ignore
    }
}

onMounted(() => {
    initDetectedPage();
    if (typeof window !== 'undefined') {
        initBtnPos();
        window.addEventListener('resize', handleWindowResize, { passive: true });
        window.addEventListener('keydown', handleKeyDown);
        document.addEventListener('pointerover', handlePointerOver, {
            passive: true,
        });
        document.addEventListener('pointerout', handlePointerOut, {
            passive: true,
        });
        document.addEventListener('focusin', handlePointerOver, {
            passive: true,
        });
        document.addEventListener('focusout', handlePointerOut, {
            passive: true,
        });
        window.addEventListener('scroll', hideTooltip, { passive: true });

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
    cleanupTouchListeners();
    if (typeof window !== 'undefined') {
        window.removeEventListener('resize', handleWindowResize);
        window.removeEventListener('keydown', handleKeyDown);
        document.removeEventListener('pointerover', handlePointerOver);
        document.removeEventListener('pointerout', handlePointerOut);
        document.removeEventListener('focusin', handlePointerOver);
        document.removeEventListener('focusout', handlePointerOut);
        window.removeEventListener('scroll', hideTooltip);
        if (bannerTimeout) clearTimeout(bannerTimeout);
    }
});
</script>

<template>
    <Teleport to="body">
        <div ref="widgetRef" data-a11y-widget="true" class="select-none">
            <!-- Mode Petunjuk Info Aktif Floating Banner Notification -->
            <Transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="-translate-y-12 opacity-0"
                enter-to-class="translate-y-0 opacity-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="translate-y-0 opacity-100"
                leave-to-class="-translate-y-12 opacity-0"
            >
                <div
                    v-if="showTooltipBanner && settings.tooltips"
                    class="fixed inset-x-2.5 top-3 z-[999999] mx-auto flex max-w-xl items-center justify-between gap-2.5 rounded-2xl border-2 border-[#F5B800] bg-gradient-to-r from-[#1B4D20] via-[#123616] to-[#0c1b10] p-2.5 text-white shadow-2xl backdrop-blur-md xs:inset-x-3 xs:p-3 sm:inset-x-0 sm:top-4 sm:p-3.5"
                >
                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <div
                            class="flex h-8 w-8 xs:h-9 xs:w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#F5B800] text-[#123616] shadow-sm"
                        >
                            <Info class="h-4 w-4 xs:h-5 xs:w-5" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-xs font-black uppercase tracking-wider text-[#F5B800]"
                                >
                                    Mode Petunjuk Info Aktif
                                </span>
                            </div>
                            <p class="text-xs leading-snug text-zinc-200">
                                Arahkan kursor atau sentuh elemen (tombol, menu,
                                kolom pencarian, kartu silsilah) untuk melihat
                                panduan fungsinya!
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="flex-shrink-0 rounded-lg bg-white/20 px-2.5 py-1.5 xs:px-3 text-xs font-bold text-white transition hover:bg-[#F5B800] hover:text-[#123616] active:scale-95"
                        @click="showTooltipBanner = false"
                    >
                        Mengerti
                    </button>
                </div>
            </Transition>

            <!-- High-Contrast Accessible Floating Tooltip Overlay -->
            <Transition
                enter-active-class="transition duration-150 ease-out"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="transition duration-100 ease-in"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
            >
                <div
                    v-if="settings.tooltips && activeTooltip.visible"
                    class="pointer-events-none fixed z-[999999] w-[calc(100vw-24px)] max-w-[290px] rounded-2xl border-2 border-[#F5B800] bg-[#0c1b10]/95 p-3 xs:p-3.5 text-white shadow-[0_16px_40px_rgba(0,0,0,0.85)] backdrop-blur-md transition-all duration-75"
                    :style="{
                        left: `${activeTooltip.x}px`,
                        top: `${activeTooltip.y}px`,
                    }"
                >
                    <!-- Pointer notch -->
                    <div
                        class="absolute h-3 w-3 rotate-45 border-l-2 border-t-2 border-[#F5B800] bg-[#0c1b10]"
                        :class="[
                            activeTooltip.placement === 'top'
                                ? '-bottom-1.5 border-b-2 border-l-0 border-r-2 border-t-0'
                                : '-top-1.5 border-b-0 border-l-2 border-r-0 border-t-2',
                        ]"
                        :style="{ left: `${activeTooltip.arrowLeft - 6}px` }"
                    />

                    <div class="flex items-start gap-2.5">
                        <div
                            class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-lg bg-[#F5B800] text-[#123616] shadow-sm"
                        >
                            <Info class="h-4 w-4" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div
                                class="flex items-center justify-between gap-1"
                            >
                                <span
                                    class="text-xs font-black tracking-tight text-[#F5B800]"
                                >
                                    {{ activeTooltip.title }}
                                </span>
                                <span
                                    class="rounded bg-white/15 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white/90"
                                >
                                    Panduan
                                </span>
                            </div>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-zinc-100"
                            >
                                {{ activeTooltip.description }}
                            </p>
                            <div
                                v-if="activeTooltip.actionHint"
                                class="mt-2 flex items-center gap-1.5 text-[10px] font-bold text-[#F5B800]"
                            >
                                <Lightbulb
                                    class="h-3 w-3 flex-shrink-0 text-[#F5B800]"
                                />
                                <span>{{ activeTooltip.actionHint }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>

            <!-- Floating Reading Guide Line -->
            <div
                v-if="settings.readingGuide"
                class="pointer-events-none fixed inset-x-0 z-[99999] h-10 -translate-y-1/2 border-y-2 border-[#1B4D20] bg-[#1B4D20]/15 backdrop-blur-[0.5px] transition-transform duration-75 dark:border-[#F5B800] dark:bg-[#F5B800]/15"
                :style="{ top: `${mouseY}px` }"
                aria-hidden="true"
            />

            <!-- Floating Accessibility Trigger Button (Fixed on Desktop, Draggable on Mobile) -->
            <Transition
                enter-active-class="transition duration-400 ease-out"
                enter-from-class="opacity-0 scale-75"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-75"
            >
                <button
                    v-if="!isHidden && !isPreloaderActive && !isKeyboardOpen"
                    type="button"
                    data-a11y-trigger="true"
                    class="fixed z-[9999] flex h-11 w-11 xs:h-12 xs:w-12 sm:h-14 sm:w-14 items-center justify-center rounded-full border border-[#F5B800]/50 bg-gradient-to-tr from-[#1B4D20] via-[#123616] to-[#0c260f] text-[#F5B800] shadow-[0_8px_30px_rgba(27,77,32,0.45)] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#1B4D20]/40 select-none touch-none"
                    :class="[
                        isMobile && isDragging
                            ? 'transition-none scale-105 shadow-[0_12px_36px_rgba(27,77,32,0.7)] cursor-grabbing'
                            : 'transition-all duration-300 hover:scale-110 hover:shadow-[0_12px_36px_rgba(27,77,32,0.7)] active:scale-95',
                        isMobile
                            ? (btnPos.x === null ? 'bottom-28 right-3.5 cursor-grab' : 'cursor-grab')
                            : 'bottom-6 left-6 cursor-pointer',
                    ]"
                    :style="{
                        ...(isMobile && btnPos.x !== null
                            ? { left: `${btnPos.x}px`, top: `${btnPos.y}px` }
                            : {}),
                        touchAction: 'none',
                        userSelect: 'none',
                        WebkitUserSelect: 'none',
                    }"
                    :aria-expanded="isOpen"
                    :aria-label="t('a11y_title')"
                    :title="t('a11y_title')"
                    @click="handleBtnClick"
                    @touchstart.prevent="onTouchStart"
                    @mousedown="onMouseDown"
                >
                    <Accessibility
                        class="h-5 w-5 xs:h-6 xs:w-6 sm:h-7 sm:w-7 transition-transform duration-300 pointer-events-none"
                    />

                    <!-- Active Features Count Badge (Golden Accent) -->
                    <span
                        v-if="activeFeaturesCount > 0"
                        class="absolute -right-1 -top-1 flex h-4.5 w-4.5 xs:h-5 xs:w-5 animate-bounce items-center justify-center rounded-full bg-[#F5B800] text-[9px] xs:text-[10px] font-black text-[#123616] shadow ring-2 ring-white dark:ring-zinc-950 pointer-events-none"
                    >
                        {{ activeFeaturesCount }}
                    </span>
                </button>
            </Transition>

            <!-- Unhide Small Restore Pill if Hidden -->
            <button
                v-if="isHidden && !isPreloaderActive && !isKeyboardOpen"
                type="button"
                data-a11y-trigger-pill="true"
                class="fixed z-[9999] flex items-center gap-1 rounded-full border border-zinc-300 bg-white/95 px-2.5 py-1 text-[10px] font-bold text-zinc-700 shadow-md backdrop-blur-md transition hover:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                :class="isMobile ? 'bottom-28 right-3.5' : 'bottom-6 left-6'"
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
                    v-if="isOpen && !isPreloaderActive"
                    class="fixed bottom-22 xs:bottom-24 inset-x-2.5 xs:inset-x-3 sm:inset-x-auto sm:left-6 sm:bottom-24 z-[9999] flex max-h-[calc(100dvh-100px)] sm:max-h-[calc(100vh-125px)] w-auto sm:w-[390px] max-w-full flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-2xl transition-all duration-300 dark:border-zinc-800 dark:bg-zinc-900"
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
                                <X class="h-4 w-4" />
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
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <!-- 2. Scrollable Body: Options Grid -->
                    <div
                        v-if="currentView === 'options'"
                        class="flex-1 space-y-3.5 xs:space-y-4 overflow-y-auto p-3 xs:p-4 sm:p-5"
                    >
                        <!-- SECTION 1: CONTENT -->
                        <div>
                            <h3
                                class="mb-2 text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 xs:mb-2.5"
                            >
                                {{ t('a11y_section_content') }}
                            </h3>
                            <div class="grid grid-cols-3 gap-2 xs:gap-2.5">
                                <!-- Bigger Text (Multi-step with 4 dashes) -->
                                <button
                                    type="button"
                                    data-a11y-opt="text-size"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.textSizeStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20] text-white shadow-sm hover:bg-[#123616] dark:border-[#52c25e] dark:bg-[#1B4D20] dark:hover:bg-[#123616]'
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
                                    data-a11y-opt="cursor"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.biggerCursor
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                                    data-a11y-opt="tooltips"
                                    class="relative flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.tooltips
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20] text-white shadow-md hover:border-[#123616] hover:bg-[#123616] dark:border-[#F5B800] dark:bg-[#1B4D20] dark:hover:bg-[#123616]'
                                            : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-200 dark:hover:bg-zinc-800',
                                    ]"
                                    @click="toggleTooltips"
                                >
                                    <Info
                                        class="mb-1.5 h-6 w-6 transition-colors"
                                        :class="
                                            settings.tooltips
                                                ? 'text-[#F5B800]'
                                                : ''
                                        "
                                    />
                                    <span
                                        class="text-[11px] font-semibold leading-tight"
                                        >{{ t('a11y_tooltips') }}</span
                                    >
                                </button>

                                <!-- Hide Images -->
                                <button
                                    type="button"
                                    data-a11y-opt="hide-images"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.hideImages
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                                    data-a11y-opt="readable-font"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.readableFont
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                            <div class="grid grid-cols-3 gap-2 xs:gap-2.5">
                                <!-- Invert Colors -->
                                <button
                                    type="button"
                                    data-a11y-opt="invert"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.invertColors
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                                    data-a11y-opt="brightness"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.brightnessStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                                    data-a11y-opt="contrast"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.contrastStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                                    data-a11y-opt="grayscale"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.grayscale
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                                    data-a11y-opt="saturation"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.saturationStep > 0
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                            <div class="grid grid-cols-3 gap-2 xs:gap-2.5">
                                <!-- Reading Guide (Horizontal Pill/Line Icon) -->
                                <button
                                    type="button"
                                    data-a11y-opt="reading-guide"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.readingGuide
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                                    data-a11y-opt="highlight-links"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-xl border p-2.5 text-center transition-all active:scale-95"
                                    :class="[
                                        settings.highlightLinks
                                            ? 'border-2 border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:border-[#52c25e] dark:bg-[#1B4D20]/30 dark:text-[#52c25e] dark:hover:bg-[#1B4D20]/40'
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
                            data-a11y-opt="reset"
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
                                    <span
                                        class="text-[#B48200] dark:text-[#F5B800]"
                                        >*</span
                                    >
                                </label>
                                <div class="relative mt-1">
                                    <select
                                        v-model="reportCategory"
                                        class="w-full appearance-none rounded-xl border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 pr-8 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                    >
                                        <option
                                            v-for="(cat, idx) in reportCategories"
                                            :key="idx"
                                            :value="cat"
                                        >
                                            {{ cat }}
                                        </option>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-zinc-400"
                                    >
                                        <ChevronDown class="h-3.5 w-3.5" />
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-400"
                                >
                                    Bagian / Halaman
                                    <span
                                        class="text-[#B48200] dark:text-[#F5B800]"
                                        >*</span
                                    >
                                </label>
                                <div class="relative mt-1">
                                    <select
                                        v-model="selectedLocation"
                                        class="w-full appearance-none rounded-xl border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 pr-8 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                    >
                                        <optgroup label="Otomatis Terdeteksi">
                                            <option
                                                :value="`Halaman Saat Ini: ${detectedPage.name}`"
                                            >
                                                Halaman Saat Ini: {{ detectedPage.name }}
                                            </option>
                                        </optgroup>
                                        <optgroup
                                            v-for="grp in locationOptions"
                                            :key="grp.group"
                                            :label="grp.group"
                                        >
                                            <option
                                                v-for="item in grp.items"
                                                :key="item"
                                                :value="item"
                                            >
                                                {{ item }}
                                            </option>
                                        </optgroup>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2.5 text-zinc-400"
                                    >
                                        <ChevronDown class="h-3.5 w-3.5" />
                                    </div>
                                </div>

                                <!-- Input manual jika memilih opsi 'Lainnya (Ketik Manual / Spesifik)' -->
                                <div
                                    v-if="
                                        selectedLocation ===
                                        'Lainnya (Ketik Manual / Spesifik)'
                                    "
                                    class="mt-1.5"
                                >
                                    <input
                                        v-model="customLocation"
                                        type="text"
                                        placeholder="Tuliskan nama bagian atau halaman spesifik..."
                                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                    />
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-600 dark:text-zinc-400"
                                >
                                    Uraian Kendala
                                    <span
                                        class="text-[#B48200] dark:text-[#F5B800]"
                                        >*</span
                                    >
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
                                    Foto Bukti / Tangkapan Layar (Opsional)
                                </label>

                                <input
                                    ref="fileInputRef"
                                    type="file"
                                    accept="image/png,image/jpeg,image/jpg,image/webp"
                                    class="hidden"
                                    @change="handleFileChange"
                                />

                                <div v-if="!screenshotPreview" class="mt-1">
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-dashed border-zinc-300 bg-zinc-50/80 px-2.5 py-2 text-xs font-semibold text-zinc-600 transition hover:border-[#1B4D20] hover:bg-emerald-50/40 hover:text-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:border-[#F5B800] dark:hover:text-[#F5B800]"
                                        @click="fileInputRef?.click()"
                                    >
                                        <Camera class="h-3.5 w-3.5 text-zinc-500 dark:text-zinc-400" />
                                        <span>Unggah Tangkapan Layar (Maks 5MB)</span>
                                    </button>
                                </div>

                                <div
                                    v-else
                                    class="mt-1 flex items-center justify-between gap-2 rounded-xl border border-zinc-200 bg-zinc-50 p-1.5 dark:border-zinc-800 dark:bg-zinc-800/80"
                                >
                                    <div class="flex items-center gap-2 overflow-hidden">
                                        <img
                                            :src="screenshotPreview"
                                            alt="Preview bukti"
                                            class="h-9 w-9 shrink-0 rounded-lg border border-zinc-200 object-cover dark:border-zinc-700"
                                        />
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-[11px] font-bold text-zinc-800 dark:text-zinc-200">
                                                {{ reportScreenshot?.name }}
                                            </p>
                                            <p class="text-[10px] text-zinc-400">
                                                {{ reportScreenshot ? (reportScreenshot.size / 1024).toFixed(0) + ' KB' : '' }}
                                            </p>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        class="shrink-0 rounded-lg p-1 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40 dark:hover:text-rose-400"
                                        title="Hapus foto"
                                        @click="removeScreenshot"
                                    >
                                        <X class="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                <p v-if="uploadError" class="mt-1 text-[10px] font-medium text-rose-600 dark:text-rose-400">
                                    {{ uploadError }}
                                </p>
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
                                    :disabled="
                                        isSubmittingReport || !reportDesc.trim()
                                    "
                                    class="flex-1 rounded-xl bg-[#1B4D20] py-2 text-xs font-bold text-white shadow transition hover:bg-[#123616] disabled:opacity-50"
                                >
                                    {{
                                        isSubmittingReport
                                            ? 'Mengirim...'
                                            : 'Kirim Laporan'
                                    }}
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
                                    :href="`/laporkan-masalah?halaman=${encodeURIComponent(effectiveReportLocation)}`"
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
