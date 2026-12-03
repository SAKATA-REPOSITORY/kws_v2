<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    CategoryScale,
    Chart as ChartJS,
    Filler,
    Legend,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Title,
    Tooltip,
} from 'chart.js';
import {
    Activity,
    AlertCircle,
    ArrowRight,
    Calendar,
    CheckCircle2,
    Crown,
    Database,
    ExternalLink,
    Eye,
    Globe,
    HelpCircle,
    Image as ImageIcon,
    MapPin,
    MessageSquareQuote,
    Monitor,
    Pencil,
    Plus,
    PlusCircle,
    RefreshCw,
    Scroll,
    Shield,
    Smartphone,
    Sparkles,
    Tablet,
    Trash2,
    TreeDeciduous,
    UploadCloud,
    User,
    UserCheck,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

// Register Chart.js modules
ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Title,
    Tooltip,
    Legend,
    Filler,
    LineController,
);

interface RecentUser {
    id: number;
    name: string;
    email: string;
    role: string;
    role_label: string;
    role_badge: string;
    created_at: string;
    is_verified: boolean;
}

interface GalleryItem {
    id: number;
    title: string;
    category: string;
    category_label?: string;
    period?: string;
    location?: string;
    badge?: string;
    summary?: string;
    description?: string;
    figure?: string;
    image_url?: string;
    likes_count: number;
    is_featured: boolean;
    created_at?: string;
}

interface Stats {
    total_visitors?: number;
    today_visitors?: number;
    total_users: number;
    superadmins: number;
    admins: number;
    total_galleries?: number;
    laravel_version: string;
    php_version: string;
}

interface ActivePage {
    path: string;
    name: string;
    count: number;
    percentage: number;
}

interface LiveMetricsData {
    online_users: number;
    total_visitors?: number;
    today_visitors?: number;
    desktop: number;
    mobile: number;
    tablet: number;
    active_pages: ActivePage[];
    timestamp: string;
}

const props = defineProps<{
    stats: Stats;
    recentUsers: RecentUser[];
    galleryItems?: GalleryItem[];
}>();

// Mobile sidebar toggle
const isMobileSidebarOpen = ref(false);

// Live Monitoring State
const isAutoRefresh = ref(false);
const isRefreshing = ref(false);
const chartCanvas = ref<HTMLCanvasElement | null>(null);
let chartInstance: ChartJS | null = null;
let pollTimer: ReturnType<typeof setInterval> | null = null;

function getEvenTimeString(date: Date = new Date()): string {
    const d = new Date(date);
    let sec = d.getSeconds();
    if (sec % 2 !== 0) {
        sec -= 1;
    }
    const h = String(d.getHours()).padStart(2, '0');
    const m = String(d.getMinutes()).padStart(2, '0');
    const s = String(sec).padStart(2, '0');
    return `${h}.${m}.${s}`;
}

function normalizeToEvenTimestamp(timeStr?: string): string {
    if (!timeStr) return getEvenTimeString();
    const parts = timeStr.trim().split(/[:.]/);
    if (parts.length >= 3) {
        const h = parts[0].padStart(2, '0');
        const m = parts[1].padStart(2, '0');
        let sec = parseInt(parts[2], 10);
        if (isNaN(sec)) sec = 0;
        if (sec % 2 !== 0) {
            sec -= 1;
        }
        if (sec < 0) sec = 0;
        const s = String(sec).padStart(2, '0');
        return `${h}.${m}.${s}`;
    }
    return getEvenTimeString();
}

const liveData = ref<LiveMetricsData>({
    online_users: 0,
    total_visitors: props.stats.total_visitors ?? 0,
    today_visitors: props.stats.today_visitors ?? 0,
    desktop: 0,
    mobile: 0,
    tablet: 0,
    active_pages: [],
    timestamp: getEvenTimeString(),
});

const displayedTotalVisitors = computed(
    () => liveData.value.total_visitors ?? props.stats.total_visitors ?? 0,
);
const displayedTodayVisitors = computed(
    () => liveData.value.today_visitors ?? props.stats.today_visitors ?? 0,
);

// Chart History Data (15 rolling time points) - Plain arrays (NOT Vue refs) to prevent Vue proxy breaking Chart.js internal mutation listeners
let chartLabels: string[] = [];
let chartValues: number[] = [];

function initChartHistory() {
    const now = new Date();
    if (now.getSeconds() % 2 !== 0) {
        now.setSeconds(now.getSeconds() - 1);
    }
    chartLabels = [];
    chartValues = [];

    for (let i = 14; i >= 0; i--) {
        const timePoint = new Date(now.getTime() - i * 2000);
        chartLabels.push(getEvenTimeString(timePoint));
        chartValues.push(0);
    }
}

function updateChartData(timestamp: string, onlineCount: number) {
    if (!chartInstance) return;

    const formattedTime = normalizeToEvenTimestamp(timestamp);

    const count = Math.max(0, Number(onlineCount) || 0);

    chartLabels.push(formattedTime);
    chartValues.push(count);

    if (chartLabels.length > 15) {
        chartLabels.shift();
        chartValues.shift();
    }

    // Always assign new array copies so Chart.js triggers a complete re-parse and redraw of the curve
    chartInstance.data.labels = [...chartLabels];
    chartInstance.data.datasets[0].data = [...chartValues];

    // Ensure the y-axis scales comfortably (1 user occupies 50% height for an elegant prominent wave)
    if (chartInstance.options.scales?.y) {
        chartInstance.options.scales.y.suggestedMax = Math.max(2, count + 1);
    }

    chartInstance.update();
}

function initChart() {
    if (!chartCanvas.value) return;

    initChartHistory();

    const ctx = chartCanvas.value.getContext('2d');
    if (!ctx) return;

    // Gradient fill under the curve (Emerald to transparent)
    const gradient = ctx.createLinearGradient(0, 0, 0, 220);
    gradient.addColorStop(0, 'rgba(27, 77, 32, 0.25)');
    gradient.addColorStop(0.7, 'rgba(27, 77, 32, 0.05)');
    gradient.addColorStop(1, 'rgba(27, 77, 32, 0)');

    chartInstance = new ChartJS(chartCanvas.value, {
        type: 'line',
        data: {
            labels: [...chartLabels],
            datasets: [
                {
                    label: 'Pengguna Aktif',
                    data: [...chartValues],
                    borderColor: '#1B4D20',
                    borderWidth: 2.5,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.35,
                    clip: false,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#1B4D20',
                    pointBorderWidth: 2,
                    pointRadius: 3.5,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#F5B800',
                    pointHoverBorderColor: '#1B4D20',
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 20,
                    bottom: 12,
                    left: 8,
                    right: 14,
                },
            },
            animation: {
                duration: 400,
                easing: 'easeOutQuart',
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: 'rgba(24, 24, 27, 0.92)',
                    titleColor: '#F5B800',
                    bodyColor: '#FFFFFF',
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                    caretPadding: 6,
                    callbacks: {
                        label: (context) =>
                            ` ${context.parsed.y} Pengguna Online`,
                    },
                },
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                        drawTicks: false,
                    },
                    ticks: {
                        color: '#a1a1aa',
                        padding: 8,
                        font: {
                            size: 9,
                            family: "'Plus Jakarta Sans', sans-serif",
                        },
                        maxRotation: 0,
                        autoSkip: true,
                        maxTicksLimit: 8,
                    },
                },
                y: {
                    beginAtZero: true,
                    suggestedMax: 2,
                    min: 0,
                    grid: {
                        color: 'rgba(228, 228, 231, 0.4)',
                    },
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        padding: 8,
                        color: '#a1a1aa',
                        font: {
                            size: 10,
                            family: "'Plus Jakarta Sans', sans-serif",
                        },
                    },
                },
            },
        },
    });
}

async function fetchLiveMetrics(showSpinner: boolean = true) {
    try {
        if (showSpinner) {
            isRefreshing.value = true;
        }
        const res = await fetch('/superadmin/live-metrics', {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (res.ok) {
            const data: LiveMetricsData = await res.json();
            const formattedTime = normalizeToEvenTimestamp(data.timestamp);
            data.timestamp = formattedTime || liveData.value.timestamp;
            liveData.value = data;

            updateChartData(data.timestamp, data.online_users);
        }
    } catch {
        // Fallback local heartbeat if network delay occurs
        const nowTime = getEvenTimeString();
        liveData.value.timestamp = nowTime;
        updateChartData(nowTime, liveData.value.online_users);
    } finally {
        if (showSpinner) {
            setTimeout(() => {
                isRefreshing.value = false;
            }, 300);
        }
    }
}

function startLiveMonitoring() {
    if (pollTimer) clearInterval(pollTimer);
    if (!isAutoRefresh.value) return;
    pollTimer = setInterval(() => {
        if (isAutoRefresh.value) {
            fetchLiveMetrics(false);
        }
    }, 30000);
}

function toggleAutoRefresh() {
    isAutoRefresh.value = !isAutoRefresh.value;
    if (isAutoRefresh.value) {
        fetchLiveMetrics(true);
        startLiveMonitoring();
    } else {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    }
}

function onManualRefresh() {
    fetchLiveMetrics(true);
}

onMounted(() => {
    initChart();
    fetchLiveMetrics(false);
    window.addEventListener('keydown', handleEscapeKey);
});

onUnmounted(() => {
    if (pollTimer) clearInterval(pollTimer);
    if (chartInstance) {
        chartInstance.destroy();
        chartInstance = null;
    }
    window.removeEventListener('keydown', handleEscapeKey);
    if (typeof document !== 'undefined') {
        document.body.style.overflow = '';
    }
});

// ==============================================================
// MANAJEMEN GALERI & KHAZANAH SUKAPURA
// ==============================================================
const isShowAllGalleries = ref(false);
const activeCategoryFilter = ref<string>('all');
const isGalleryModalOpen = ref(false);
const isEditingGallery = ref(false);
const isDetailModalOpen = ref(false);
const isDeleteConfirmOpen = ref(false);
const isSubmittingGallery = ref(false);
const toastMessage = ref<string | null>(null);

const selectedGallery = ref<GalleryItem | null>(null);
const galleryToDelete = ref<GalleryItem | null>(null);

watch(
    () =>
        isGalleryModalOpen.value ||
        isDetailModalOpen.value ||
        isDeleteConfirmOpen.value,
    (isOpen) => {
        if (typeof document !== 'undefined') {
            document.body.style.overflow = isOpen ? 'hidden' : '';
        }
    },
);

function handleEscapeKey(e: KeyboardEvent) {
    if (e.key === 'Escape') {
        if (isGalleryModalOpen.value) isGalleryModalOpen.value = false;
        if (isDetailModalOpen.value) isDetailModalOpen.value = false;
        if (isDeleteConfirmOpen.value) isDeleteConfirmOpen.value = false;
    }
}

const defaultGalleryForm = () => ({
    id: 0,
    title: '',
    category: 'situs',
    period: '',
    location: '',
    badge: '',
    summary: '',
    description: '',
    figure: '',
    image: null as File | null,
    image_url: '',
    is_featured: true,
});

const galleryForm = ref(defaultGalleryForm());
const galleryImagePreview = ref<string | null>(null);
const galleryFileInputRef = ref<HTMLInputElement | null>(null);
const isGalleryDragging = ref(false);
const showGalleryManualUrl = ref(false);

function triggerGalleryFileInput() {
    galleryFileInputRef.value?.click();
}

function handleGalleryFileSelect(e: Event) {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        setGalleryFile(target.files[0]);
    }
}

function handleGalleryDrop(e: DragEvent) {
    isGalleryDragging.value = false;
    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
        const file = e.dataTransfer.files[0];
        if (file.type.startsWith('image/')) {
            setGalleryFile(file);
        }
    }
}

function setGalleryFile(file: File) {
    galleryForm.value.image = file;
    galleryImagePreview.value = URL.createObjectURL(file);
    showGalleryManualUrl.value = false;
}

function removeGallerySelectedImage() {
    galleryForm.value.image = null;
    galleryImagePreview.value = null;
    galleryForm.value.image_url = '';
    if (galleryFileInputRef.value) {
        galleryFileInputRef.value.value = '';
    }
}

const categoryOptions = [
    {
        value: 'situs',
        label: 'Situs & Kabuyutan',
        badgeClass:
            'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-950/60 dark:text-emerald-300',
    },
    {
        value: 'naskah',
        label: 'Naskah & Piagam Kuno',
        badgeClass:
            'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-950/60 dark:text-amber-300',
    },
    {
        value: 'pusaka',
        label: 'Pusaka & Artefak',
        badgeClass:
            'bg-purple-100 text-purple-800 border-purple-300 dark:bg-purple-950/60 dark:text-purple-300',
    },
    {
        value: 'foto_lawas',
        label: 'Foto Lawas Menak',
        badgeClass:
            'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-950/60 dark:text-blue-300',
    },
    {
        value: 'silaturahmi',
        label: 'Silaturahmi Akbar',
        badgeClass:
            'bg-teal-100 text-teal-800 border-teal-300 dark:bg-teal-950/60 dark:text-teal-300',
    },
];

const imagePresets = [
    { label: 'Situs & Kabuyutan (Hero)', url: '/images/hero-poster.jpg' },
    { label: 'Logo Lambang KWS', url: '/images/logo-kws.png' },
    { label: 'Lambang Sukapura', url: '/images/logo.png' },
];

function getCategoryBadgeClass(category: string): string {
    const found = categoryOptions.find((c) => c.value === category);
    return (
        found?.badgeClass ||
        'bg-zinc-100 text-zinc-800 border-zinc-300 dark:bg-zinc-800 dark:text-zinc-300'
    );
}

const allGalleries = computed<GalleryItem[]>(() => {
    return props.galleryItems || [];
});

const filteredGalleries = computed<GalleryItem[]>(() => {
    if (activeCategoryFilter.value === 'all') {
        return allGalleries.value;
    }
    return allGalleries.value.filter(
        (item) => item.category === activeCategoryFilter.value,
    );
});

const displayedGalleries = computed<GalleryItem[]>(() => {
    if (isShowAllGalleries.value) {
        return filteredGalleries.value;
    }
    return filteredGalleries.value.slice(0, 4);
});

function showToast(message: string) {
    toastMessage.value = message;
    setTimeout(() => {
        toastMessage.value = null;
    }, 3500);
}

function openCreateGalleryModal(category = 'situs') {
    galleryForm.value = defaultGalleryForm();
    galleryForm.value.category = category;
    const cat = categoryOptions.find((c) => c.value === category);
    if (cat) {
        galleryForm.value.badge = cat.label;
    }
    galleryImagePreview.value = null;
    showGalleryManualUrl.value = false;
    if (galleryFileInputRef.value) {
        galleryFileInputRef.value.value = '';
    }
    isEditingGallery.value = false;
    isGalleryModalOpen.value = true;
}

function openEditGalleryModal(item: GalleryItem) {
    galleryForm.value = {
        id: item.id,
        title: item.title,
        category: item.category,
        period: item.period || '',
        location: item.location || '',
        badge: item.badge || '',
        summary: item.summary || '',
        description: item.description || '',
        figure: item.figure || '',
        image: null,
        image_url: item.image_url || '',
        is_featured: !!item.is_featured,
    };
    galleryImagePreview.value = item.image_url || null;
    showGalleryManualUrl.value = false;
    if (galleryFileInputRef.value) {
        galleryFileInputRef.value.value = '';
    }
    isEditingGallery.value = true;
    isGalleryModalOpen.value = true;
}

function openDetailModal(item: GalleryItem) {
    selectedGallery.value = item;
    isDetailModalOpen.value = true;
}

function confirmDeleteGallery(item: GalleryItem) {
    galleryToDelete.value = item;
    isDeleteConfirmOpen.value = true;
}

function submitGalleryForm() {
    if (!galleryForm.value.title.trim()) return;

    isSubmittingGallery.value = true;

    const data: Record<string, any> = {
        title: galleryForm.value.title,
        category: galleryForm.value.category,
        period: galleryForm.value.period,
        location: galleryForm.value.location,
        badge: galleryForm.value.badge,
        summary: galleryForm.value.summary,
        description: galleryForm.value.description,
        figure: galleryForm.value.figure,
        image_url: galleryForm.value.image_url,
        is_featured: galleryForm.value.is_featured,
    };

    if (galleryForm.value.image) {
        data.image = galleryForm.value.image;
    }

    if (isEditingGallery.value) {
        data._method = 'put';
        router.post(
            route('superadmin.gallery.update', galleryForm.value.id),
            data,
            {
                preserveScroll: true,
                forceFormData: true,
                onSuccess: () => {
                    isGalleryModalOpen.value = false;
                    isSubmittingGallery.value = false;
                    showToast('Item galeri berhasil diperbarui!');
                },
                onError: () => {
                    isSubmittingGallery.value = false;
                },
            },
        );
    } else {
        router.post(route('superadmin.gallery.store'), data, {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => {
                isGalleryModalOpen.value = false;
                isSubmittingGallery.value = false;
                showToast('Item galeri baru berhasil ditambahkan!');
            },
            onError: () => {
                isSubmittingGallery.value = false;
            },
        });
    }
}

function deleteGallery() {
    if (!galleryToDelete.value) return;

    router.delete(
        route('superadmin.gallery.destroy', galleryToDelete.value.id),
        {
            preserveScroll: true,
            onSuccess: () => {
                isDeleteConfirmOpen.value = false;
                if (selectedGallery.value?.id === galleryToDelete.value?.id) {
                    isDetailModalOpen.value = false;
                }
                galleryToDelete.value = null;
                showToast('Item galeri berhasil dihapus.');
            },
        },
    );
}
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="flex min-h-screen bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 dark:bg-zinc-950 dark:text-zinc-100"
        style="
            font-family:
                'Plus Jakarta Sans',
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                sans-serif;
        "
    >
        <!-- ============================================================== -->
        <!-- LEFT SIDEBAR: Global Fixed Sidebar Component                   -->
        <!-- ============================================================== -->
        <AdminSidebar v-model="isMobileSidebarOpen" />

        <!-- ============================================================== -->
        <!-- MAIN CONTENT WORKSPACE (Offset by lg:pl-64 for fixed sidebar)  -->
        <!-- ============================================================== -->
        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <!-- Global Admin Navbar / Workspace Header -->
            <AdminNavbar
                title="Ringkasan & Analisis Website"
                subtitle="Pantauan performa silsilah, arsip, dan monitoring pengunjung real-time."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <!-- Workspace Scrollable Body -->
            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Content Section Wrapper (Pushes sticky footer down) -->
                <div class="flex-1 space-y-6">
                    <!-- ========================================================== -->
                    <!-- SECTION 1: 4 TOP STAT CARDS (Matching Reference Layout)   -->
                    <!-- ========================================================== -->
                    <div class="grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
                        <!-- Card 1: Total Pengunjung Web -->
                        <div
                            class="shadow-2xs hover:shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-5 transition dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div>
                                <span
                                    class="text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                >
                                    TOTAL PENGUNJUNG
                                </span>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span
                                        class="text-2xl font-black tabular-nums text-zinc-900 dark:text-white sm:text-3xl"
                                    >
                                        {{
                                            displayedTotalVisitors.toLocaleString(
                                                'id-ID',
                                            )
                                        }}
                                    </span>
                                </div>
                                <p
                                    class="mt-1 flex items-center gap-1 text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    <Globe class="h-3 w-3 shrink-0" />
                                    <span>{{
                                        displayedTodayVisitors > 0
                                            ? `${displayedTodayVisitors.toLocaleString('id-ID')} Pengunjung Hari Ini`
                                            : 'Kunjungan Web Tercatat'
                                    }}</span>
                                </p>
                            </div>
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-[#1B4D20] dark:bg-emerald-950/40 dark:text-emerald-400"
                            >
                                <Globe class="h-5 w-5" />
                            </div>
                        </div>

                        <!-- Card 2: Superadmin Otoritas -->
                        <div
                            class="shadow-2xs hover:shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-5 transition dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div>
                                <span
                                    class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                                >
                                    SUPERADMIN OTORITAS
                                </span>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span
                                        class="text-2xl font-black text-zinc-900 dark:text-white sm:text-3xl"
                                    >
                                        {{ stats.superadmins }}
                                    </span>
                                </div>
                                <p
                                    class="mt-1 flex items-center gap-1 text-[11px] text-emerald-600 dark:text-emerald-400"
                                >
                                    <Sparkles class="h-3 w-3" />
                                    <span>Akses Penuh Konsol</span>
                                </p>
                            </div>
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/40 dark:text-amber-400"
                            >
                                <Crown class="h-5 w-5" />
                            </div>
                        </div>

                        <!-- Card 3: Galeri Foto & Naskah -->
                        <div
                            class="shadow-2xs hover:shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-5 transition dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div>
                                <span
                                    class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                                >
                                    GALERI FOTO & NASKAH
                                </span>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span
                                        class="text-2xl font-black text-zinc-900 dark:text-white sm:text-3xl"
                                    >
                                        {{
                                            stats.total_galleries ??
                                            allGalleries.length
                                        }}
                                    </span>
                                </div>
                                <p
                                    class="mt-1 text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Dokumentasi
                                </p>
                            </div>
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400"
                            >
                                <ImageIcon class="h-5 w-5" />
                            </div>
                        </div>

                        <!-- Card 4: Ulasan & Testimoni -->
                        <div
                            class="shadow-2xs hover:shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-5 transition dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div>
                                <span
                                    class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                                >
                                    TESTIMONI WARGI
                                </span>
                                <div class="mt-1 flex items-baseline gap-2">
                                    <span
                                        class="text-2xl font-black text-zinc-900 dark:text-white sm:text-3xl"
                                    >
                                        19
                                    </span>
                                </div>
                                <p
                                    class="mt-1 text-[11px] text-emerald-600 dark:text-emerald-400"
                                >
                                    Ulasan
                                </p>
                            </div>
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40 dark:text-emerald-400"
                            >
                                <MessageSquareQuote class="h-5 w-5" />
                            </div>
                        </div>
                    </div>

                    <!-- ========================================================== -->
                    <!-- SECTION 2: LIVE MONITORING TIME-SERIES HERO WIDGET         -->
                    <!-- ========================================================== -->
                    <div
                        class="shadow-2xs rounded-3xl border border-zinc-200/90 bg-white p-5 transition-all dark:border-zinc-800 dark:bg-zinc-900 sm:p-6"
                    >
                        <!-- Live Monitoring Top Header -->
                        <div
                            class="flex flex-col justify-between gap-4 border-b border-zinc-100 pb-5 dark:border-zinc-800 sm:flex-row sm:items-center"
                        >
                            <div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-50 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400"
                                    >
                                        <span
                                            class="h-1.5 w-1.5 rounded-full"
                                            :class="
                                                isAutoRefresh
                                                    ? 'animate-ping bg-emerald-500'
                                                    : 'bg-emerald-600'
                                            "
                                        />
                                        <span>LIVE MONITORING</span>
                                    </span>
                                    <span
                                        class="text-[11px] text-zinc-400 dark:text-zinc-500"
                                    >
                                        {{
                                            isAutoRefresh
                                                ? 'Auto-refresh aktif (tiap 30 detik)'
                                                : 'Refresh manual aktif'
                                        }}
                                    </span>
                                </div>

                                <h2
                                    class="mt-2 text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                                >
                                    Pengunjung yang Sedang Melihat Web
                                </h2>
                                <p
                                    class="text-xs text-zinc-500 dark:text-zinc-400"
                                >
                                    Pantauan grafik pengguna yang sedang aktif
                                    membuka website Kumpulan Wargi Sukapura
                                    secara real-time.
                                </p>
                            </div>

                            <!-- Right Live Counter & Action Buttons -->
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center gap-3 rounded-2xl border border-emerald-200/80 bg-emerald-50/60 px-4 py-2 dark:border-emerald-900/40 dark:bg-emerald-950/30"
                                >
                                    <div class="text-right">
                                        <span
                                            class="block text-2xl font-black text-emerald-700 dark:text-emerald-400"
                                        >
                                            {{ liveData.online_users }}
                                        </span>
                                    </div>
                                    <div
                                        class="border-l border-emerald-200/80 pl-3 text-left dark:border-emerald-900/40"
                                    >
                                        <span
                                            class="block text-[11px] font-black uppercase text-emerald-900 dark:text-emerald-200"
                                        >
                                            PENGGUNA
                                        </span>
                                        <span
                                            class="block text-[10px] text-emerald-700 dark:text-emerald-400"
                                        >
                                            Sedang Online
                                        </span>
                                    </div>
                                </div>

                                <!-- Refresh Controls -->
                                <div
                                    class="flex items-center gap-1 rounded-xl border border-zinc-200 bg-zinc-50 p-1 dark:border-zinc-700 dark:bg-zinc-800"
                                >
                                    <button
                                        type="button"
                                        class="rounded-lg p-1.5 text-zinc-500 transition hover:bg-white hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-700"
                                        :title="
                                            isAutoRefresh
                                                ? 'Jeda Auto-Refresh'
                                                : 'Aktifkan Auto-Refresh'
                                        "
                                        @click="toggleAutoRefresh"
                                    >
                                        <Activity
                                            class="h-4 w-4"
                                            :class="
                                                isAutoRefresh
                                                    ? 'animate-pulse text-emerald-600'
                                                    : 'text-zinc-400'
                                            "
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        class="rounded-lg p-1.5 text-zinc-500 transition hover:bg-white hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-700"
                                        title="Segarkan Sekarang"
                                        @click="onManualRefresh"
                                    >
                                        <RefreshCw
                                            class="h-4 w-4"
                                            :class="
                                                isRefreshing
                                                    ? 'animate-spin text-[#1B4D20]'
                                                    : ''
                                            "
                                        />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Live Monitoring Center Grid: Chart & Active Pages -->
                        <div
                            class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-12"
                        >
                            <!-- Chart Area (Left - 8 Columns) -->
                            <div class="lg:col-span-8">
                                <div
                                    class="flex items-center justify-between pb-3 text-xs"
                                >
                                    <div
                                        class="flex items-center gap-1.5 font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        <Activity
                                            class="h-4 w-4 text-emerald-600"
                                        />
                                        <span
                                            >Tren Pengguna Aktif
                                            (Time-Series)</span
                                        >
                                    </div>
                                    <span
                                        class="font-mono text-[11px] text-zinc-400"
                                    >
                                        Terakhir diperbarui:
                                        {{ liveData.timestamp }}
                                    </span>
                                </div>

                                <!-- Chart.js Container -->
                                <div
                                    class="relative h-64 w-full rounded-2xl border border-zinc-100 bg-[#FCFDFB] p-2 dark:border-zinc-800/80 dark:bg-zinc-950/40"
                                >
                                    <canvas
                                        ref="chartCanvas"
                                        class="h-full w-full"
                                    />
                                </div>
                            </div>

                            <!-- Active Pages Area (Right - 4 Columns) -->
                            <div
                                class="flex flex-col justify-between rounded-2xl border border-zinc-100 bg-zinc-50/70 p-4 dark:border-zinc-800/80 dark:bg-zinc-950/40 lg:col-span-4"
                            >
                                <div>
                                    <div
                                        class="flex items-center justify-between border-b border-zinc-200/60 pb-3 dark:border-zinc-800"
                                    >
                                        <div
                                            class="flex items-center gap-1.5 text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            <Globe
                                                class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                            />
                                            <span
                                                >Halaman yang Sedang
                                                Dilihat</span
                                            >
                                        </div>
                                        <span
                                            class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:text-emerald-400"
                                        >
                                            {{ liveData.active_pages.length }}
                                            Halaman
                                        </span>
                                    </div>

                                    <!-- Active Pages List (When Visitors Present) -->
                                    <div
                                        v-if="liveData.active_pages.length > 0"
                                        class="mt-3 space-y-2.5"
                                    >
                                        <div
                                            v-for="page in liveData.active_pages"
                                            :key="page.path"
                                            class="shadow-2xs rounded-xl border border-zinc-200/80 bg-white p-3.5 transition hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-[#F5B800]/40"
                                        >
                                            <div
                                                class="flex items-center justify-between gap-3"
                                            >
                                                <div class="min-w-0 flex-1">
                                                    <div
                                                        class="flex items-center gap-2"
                                                    >
                                                        <span
                                                            class="inline-block h-2 w-2 shrink-0 animate-pulse rounded-full bg-emerald-500"
                                                        />
                                                        <span
                                                            class="truncate text-xs font-bold text-zinc-900 dark:text-white"
                                                            :title="page.name"
                                                        >
                                                            {{ page.name }}
                                                        </span>
                                                    </div>
                                                    <p
                                                        class="mt-0.5 truncate pl-4 font-mono text-[10px] text-zinc-400"
                                                    >
                                                        {{ page.path }}
                                                    </p>
                                                </div>
                                                <div
                                                    class="shrink-0 text-right"
                                                >
                                                    <span
                                                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-[#1B4D20] ring-1 ring-emerald-600/20 dark:bg-emerald-950/40 dark:text-emerald-400 dark:ring-emerald-500/30"
                                                    >
                                                        <User class="h-3 w-3" />
                                                        {{ page.count }} Orang
                                                        Online
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Empty / Waiting State (Matching Reference When 0 Visitors) -->
                                    <div
                                        v-else
                                        class="my-auto flex flex-col items-center justify-center py-8 text-center"
                                    >
                                        <div
                                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-zinc-100/90 text-zinc-400 dark:bg-zinc-800/80"
                                        >
                                            <Globe class="h-5 w-5" />
                                        </div>
                                        <p
                                            class="mt-3 text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Menunggu kunjungan pengguna...
                                        </p>
                                        <p
                                            class="mx-auto mt-1 max-w-[210px] text-[11px] leading-relaxed text-zinc-400"
                                        >
                                            Buka halaman publik di tab baru
                                            untuk melihat data langsung
                                            bertambah secara real-time.
                                        </p>
                                    </div>
                                </div>

                                <!-- Bottom Waiting Advice & Link -->
                                <div
                                    class="mt-4 border-t border-zinc-200/60 pt-3 text-[11px] text-zinc-500 dark:border-zinc-800 dark:text-zinc-400"
                                >
                                    <p class="leading-relaxed">
                                        Buka halaman publik di tab baru untuk
                                        memantau data bertambah real-time.
                                    </p>
                                    <Link
                                        href="/"
                                        target="_blank"
                                        class="mt-2 inline-flex items-center gap-1 font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                                    >
                                        <span>Buka Web Publik</span>
                                        <ExternalLink class="h-3 w-3" />
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Live Monitoring Bottom Device Breakdown (3 Cards) -->
                        <div
                            class="mt-5 grid grid-cols-3 gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800"
                        >
                            <div
                                class="flex items-center justify-center gap-2 rounded-xl border border-zinc-100 bg-[#F8FAF7] py-2.5 text-center dark:border-zinc-800 dark:bg-zinc-950/50"
                            >
                                <Monitor class="h-4 w-4 text-zinc-500" />
                                <span
                                    class="text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    DESKTOP: {{ liveData.desktop }}
                                </span>
                            </div>
                            <div
                                class="flex items-center justify-center gap-2 rounded-xl border border-zinc-100 bg-[#F8FAF7] py-2.5 text-center dark:border-zinc-800 dark:bg-zinc-950/50"
                            >
                                <Smartphone class="h-4 w-4 text-zinc-500" />
                                <span
                                    class="text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    MOBILE: {{ liveData.mobile }}
                                </span>
                            </div>
                            <div
                                class="flex items-center justify-center gap-2 rounded-xl border border-zinc-100 bg-[#F8FAF7] py-2.5 text-center dark:border-zinc-800 dark:bg-zinc-950/50"
                            >
                                <Tablet class="h-4 w-4 text-zinc-500" />
                                <span
                                    class="text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    TABLET: {{ liveData.tablet }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================================== -->
                    <!-- SECTION 3: MANAJEMEN GALERI & AKSI CEPAT NAVIGASI          -->
                    <!-- ========================================================== -->
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <!-- Left: Manajemen Galeri Khazanah & Dokumentasi (8 cols) -->
                        <div
                            class="shadow-2xs rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:p-6 lg:col-span-8"
                        >
                            <!-- Header with Title & Action Controls -->
                            <div
                                class="flex flex-col justify-between gap-4 border-b border-zinc-100 pb-4 dark:border-zinc-800 sm:flex-row sm:items-center"
                            >
                                <div>
                                    <h3
                                        class="text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                                    >
                                        Manajemen Galeri & Dokumentasi Sejarah
                                    </h3>
                                    <p
                                        class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                                    >
                                        Kelola foto kenangan, naskah piagam
                                        kuno, dan situs pusaka sejarah Sukapura
                                        secara langsung.
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <!-- + Tambah Galeri Button -->
                                    <button
                                        type="button"
                                        @click="openCreateGalleryModal('situs')"
                                        class="shadow-xs inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-3.5 py-2 text-xs font-bold text-white transition hover:bg-[#123616] active:scale-95"
                                    >
                                        <PlusCircle
                                            class="h-3.5 w-3.5 text-[#F5B800]"
                                        />
                                        <span>+ Tambah Galeri</span>
                                    </button>

                                    <!-- Toggle Lihat Semua / Ciutkan -->
                                    <button
                                        v-if="filteredGalleries.length > 4"
                                        type="button"
                                        @click="
                                            isShowAllGalleries =
                                                !isShowAllGalleries
                                        "
                                        class="inline-flex items-center gap-1 rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-xs font-bold text-zinc-700 transition hover:border-[#1B4D20]/40 hover:bg-white dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                                    >
                                        <span>{{
                                            isShowAllGalleries
                                                ? 'Ciutkan (4)'
                                                : `Lihat Semua (${filteredGalleries.length})`
                                        }}</span>
                                        <ArrowRight
                                            class="h-3.5 w-3.5 transition-transform"
                                            :class="
                                                isShowAllGalleries
                                                    ? '-rotate-90'
                                                    : 'rotate-90 sm:rotate-0'
                                            "
                                        />
                                    </button>
                                </div>
                            </div>

                            <!-- Category Filter Tabs -->
                            <div
                                class="mt-4 flex flex-wrap items-center gap-1.5 pb-2"
                            >
                                <button
                                    type="button"
                                    @click="activeCategoryFilter = 'all'"
                                    class="rounded-lg px-2.5 py-1 text-[11px] font-bold transition"
                                    :class="
                                        activeCategoryFilter === 'all'
                                            ? 'shadow-2xs bg-[#1B4D20] text-white'
                                            : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700'
                                    "
                                >
                                    Semua ({{ allGalleries.length }})
                                </button>
                                <button
                                    v-for="cat in categoryOptions"
                                    :key="cat.value"
                                    type="button"
                                    @click="activeCategoryFilter = cat.value"
                                    class="rounded-lg px-2.5 py-1 text-[11px] font-bold transition"
                                    :class="
                                        activeCategoryFilter === cat.value
                                            ? 'shadow-2xs bg-[#1B4D20] text-white'
                                            : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700'
                                    "
                                >
                                    {{ cat.label }}
                                </button>
                            </div>

                            <!-- Gallery Cards Grid -->
                            <div
                                v-if="displayedGalleries.length > 0"
                                class="mt-3 grid grid-cols-1 gap-3.5 sm:grid-cols-2"
                            >
                                <div
                                    v-for="item in displayedGalleries"
                                    :key="item.id"
                                    class="group relative flex gap-3.5 rounded-2xl border border-zinc-200/80 bg-zinc-50/60 p-3.5 transition hover:border-[#1B4D20]/40 hover:bg-white hover:shadow-sm dark:border-zinc-800 dark:bg-zinc-950/40 dark:hover:bg-zinc-900/80"
                                >
                                    <!-- Thumbnail Image with Fallback -->
                                    <div
                                        class="relative flex h-20 w-20 flex-shrink-0 items-center justify-center overflow-hidden rounded-xl border border-zinc-200/80 bg-white p-0.5 dark:border-zinc-700 dark:bg-zinc-900"
                                    >
                                        <img
                                            :src="
                                                item.image_url ||
                                                '/images/hero-poster.jpg'
                                            "
                                            :alt="item.title"
                                            class="h-full w-full rounded-lg object-cover transition-transform duration-300 group-hover:scale-105"
                                            @error="
                                                (e: any) =>
                                                    (e.target.src =
                                                        '/images/logo-kws.png')
                                            "
                                        />
                                        <span
                                            v-if="item.is_featured"
                                            title="Koleksi Unggulan"
                                            class="backdrop-blur-xs absolute bottom-1 right-1 rounded-md bg-[#1B4D20]/90 px-1 py-0.5 text-[8px] font-black text-[#F5B800]"
                                        >
                                            ★
                                        </span>
                                    </div>

                                    <!-- Item Info -->
                                    <div class="min-w-0 flex-1">
                                        <div
                                            class="flex items-start justify-between gap-2"
                                        >
                                            <h4
                                                class="line-clamp-2 text-xs font-bold leading-snug text-zinc-900 transition group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                                                :title="item.title"
                                            >
                                                {{ item.title }}
                                            </h4>

                                            <!-- Action Buttons matching reference style -->
                                            <div
                                                class="flex shrink-0 items-center gap-1 opacity-90 transition group-hover:opacity-100"
                                            >
                                                <!-- Preview Button -->
                                                <button
                                                    type="button"
                                                    @click="
                                                        openDetailModal(item)
                                                    "
                                                    title="Lihat Detail"
                                                    class="rounded-lg border border-zinc-200/80 bg-white p-1 text-zinc-500 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:text-emerald-300"
                                                >
                                                    <Eye class="h-3.5 w-3.5" />
                                                </button>

                                                <!-- Edit Button -->
                                                <button
                                                    type="button"
                                                    @click="
                                                        openEditGalleryModal(
                                                            item,
                                                        )
                                                    "
                                                    title="Edit Item"
                                                    class="rounded-lg border border-zinc-200/80 bg-white p-1 text-zinc-500 transition hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:text-amber-300"
                                                >
                                                    <Pencil
                                                        class="h-3.5 w-3.5"
                                                    />
                                                </button>

                                                <!-- Delete Button -->
                                                <button
                                                    type="button"
                                                    @click="
                                                        confirmDeleteGallery(
                                                            item,
                                                        )
                                                    "
                                                    title="Hapus Item"
                                                    class="rounded-lg border border-zinc-200/80 bg-white p-1 text-zinc-500 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:text-rose-300"
                                                >
                                                    <Trash2
                                                        class="h-3.5 w-3.5"
                                                    />
                                                </button>
                                            </div>
                                        </div>

                                        <p
                                            class="mt-1 flex items-center gap-1 text-[11px] font-semibold text-[#1B4D20] dark:text-[#F5B800]"
                                        >
                                            <Calendar class="h-3 w-3" />
                                            <span
                                                >Titimangsa:
                                                {{
                                                    item.period ||
                                                    'Sejarah Kasukapuraan'
                                                }}</span
                                            >
                                        </p>

                                        <p
                                            class="mt-0.5 flex items-center gap-1 truncate text-[10px] text-zinc-400"
                                        >
                                            <MapPin
                                                class="h-3 w-3 flex-shrink-0"
                                            />
                                            <span class="truncate">{{
                                                item.location ||
                                                'Tasikmalaya, Jawa Barat'
                                            }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Empty State -->
                            <div
                                v-else
                                class="mt-6 flex flex-col items-center justify-center rounded-2xl border border-dashed border-zinc-200 p-8 text-center dark:border-zinc-800"
                            >
                                <ImageIcon
                                    class="h-8 w-8 text-zinc-300 dark:text-zinc-600"
                                />
                                <p
                                    class="mt-2 text-xs font-semibold text-zinc-600 dark:text-zinc-400"
                                >
                                    Tidak ada entri galeri dalam kategori ini.
                                </p>
                                <button
                                    type="button"
                                    @click="openCreateGalleryModal('situs')"
                                    class="mt-3 inline-flex items-center gap-1 rounded-xl bg-[#1B4D20] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-[#123616]"
                                >
                                    <Plus class="h-3.5 w-3.5 text-[#F5B800]" />
                                    <span>Tambah Item Sekarang</span>
                                </button>
                            </div>
                        </div>

                        <!-- Right: Quick Actions & Navigation (4 cols) -->
                        <div
                            class="shadow-2xs rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:p-6 lg:col-span-4"
                        >
                            <div
                                class="border-b border-zinc-100 pb-4 dark:border-zinc-800"
                            >
                                <h3
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Aksi Cepat & Navigasi
                                </h3>
                                <p
                                    class="text-xs text-zinc-500 dark:text-zinc-400"
                                >
                                    Pintasan operasi otoritas superadmin.
                                </p>
                            </div>

                            <div class="mt-5 space-y-2.5">
                                <!-- Primary Action Button -->
                                <Link
                                    href="/#silsilah"
                                    class="shadow-xs flex w-full items-center justify-between rounded-xl bg-[#1B4D20] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#123616] active:scale-95"
                                >
                                    <span class="flex items-center gap-2">
                                        <Plus class="h-4 w-4 text-[#F5B800]" />
                                        <span
                                            >+ Buat / Tambah Entri
                                            Silsilah</span
                                        >
                                    </span>
                                    <TreeDeciduous
                                        class="h-4 w-4 text-[#F5B800]"
                                    />
                                </Link>

                                <!-- Secondary Action 1: Open Create Gallery Modal (Foto Lawas) -->
                                <button
                                    type="button"
                                    @click="
                                        openCreateGalleryModal('foto_lawas')
                                    "
                                    class="flex w-full items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:border-[#1B4D20]/40 hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                >
                                    <span>+ Tambah Galeri Kenangan</span>
                                    <ImageIcon
                                        class="h-3.5 w-3.5 text-zinc-400"
                                    />
                                </button>

                                <!-- Secondary Action 2: Open Create Gallery Modal (Naskah) -->
                                <button
                                    type="button"
                                    @click="openCreateGalleryModal('naskah')"
                                    class="flex w-full items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:border-[#1B4D20]/40 hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                >
                                    <span
                                        >+ Unggah Naskah / Piagam
                                        Kasukapuraan</span
                                    >
                                    <Scroll class="h-3.5 w-3.5 text-zinc-400" />
                                </button>

                                <!-- Link to Testimoni Section -->
                                <a
                                    href="#testimoni"
                                    class="flex items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                >
                                    <span>+ Kelola Testimoni Wargi</span>
                                    <MessageSquareQuote
                                        class="h-3.5 w-3.5 text-zinc-400"
                                    />
                                </a>

                                <!-- Link to FAQ -->
                                <Link
                                    :href="route('faq')"
                                    class="flex items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                >
                                    <span>Kelola Tanya Jawab (FAQ)</span>
                                    <HelpCircle
                                        class="h-3.5 w-3.5 text-zinc-400"
                                    />
                                </Link>

                                <!-- Link to Public Gallery -->
                                <Link
                                    :href="route('gallery')"
                                    target="_blank"
                                    class="flex items-center justify-between rounded-xl border border-emerald-200/80 bg-emerald-50/40 px-4 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-emerald-900/50 dark:bg-emerald-950/20 dark:text-emerald-400"
                                >
                                    <span>Lihat Galeri di Website Publik</span>
                                    <ExternalLink class="h-3.5 w-3.5" />
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================================== -->
                    <!-- SECTION 4: DAFTAR AKUN PENGGUNA TERDAFTAR (TABLE)          -->
                    <!-- ========================================================== -->
                    <div
                        id="kelola-pengguna"
                        class="shadow-2xs scroll-mt-24 rounded-3xl border border-zinc-200/90 bg-white dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div
                            class="flex flex-col justify-between gap-3 border-b border-zinc-200/80 px-6 py-4 dark:border-zinc-800 sm:flex-row sm:items-center"
                        >
                            <div>
                                <h2
                                    class="text-base font-bold text-zinc-900 dark:text-white"
                                >
                                    Daftar Akun Pengguna Terdaftar
                                </h2>
                                <p
                                    class="text-xs text-zinc-500 dark:text-zinc-400"
                                >
                                    Menampilkan akun administrator dan pengelola
                                    sistem dengan tingkatan hak akses konsol
                                    penuh.
                                </p>
                            </div>

                            <div
                                class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-3 py-1 text-xs font-semibold text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            >
                                <Database
                                    class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <span
                                    >{{ stats.total_users }} Akun Aktif
                                    Terdata</span
                                >
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead
                                    class="border-b border-zinc-200 bg-zinc-50 text-[11px] font-bold uppercase tracking-wider text-zinc-500 dark:border-zinc-800 dark:bg-zinc-800/50 dark:text-zinc-400"
                                >
                                    <tr>
                                        <th class="px-6 py-3">Nama</th>
                                        <th class="px-6 py-3">Email</th>
                                        <th class="px-6 py-3">Peran (Role)</th>
                                        <th class="px-6 py-3">
                                            Status Verifikasi
                                        </th>
                                        <th class="px-6 py-3">
                                            Tanggal Dibuat
                                        </th>
                                    </tr>
                                </thead>
                                <tbody
                                    class="divide-y divide-zinc-200 dark:divide-zinc-800"
                                >
                                    <tr
                                        v-for="user in recentUsers"
                                        :key="user.id"
                                        class="transition hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40"
                                    >
                                        <td
                                            class="px-6 py-4 font-semibold text-zinc-900 dark:text-white"
                                        >
                                            {{ user.name }}
                                        </td>
                                        <td
                                            class="px-6 py-4 font-mono text-zinc-600 dark:text-zinc-300"
                                        >
                                            {{ user.email }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider"
                                                :class="user.role_badge"
                                            >
                                                <Crown
                                                    v-if="
                                                        user.role ===
                                                        'superadmin'
                                                    "
                                                    class="h-3 w-3 text-[#F5B800]"
                                                />
                                                <Shield
                                                    v-else
                                                    class="h-3 w-3"
                                                />
                                                <span>{{
                                                    user.role_label
                                                }}</span>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                v-if="user.is_verified"
                                                class="inline-flex items-center gap-1 font-semibold text-emerald-600 dark:text-emerald-400"
                                            >
                                                <CheckCircle2
                                                    class="h-3.5 w-3.5"
                                                />
                                                <span>Terverifikasi</span>
                                            </span>
                                            <span
                                                v-else
                                                class="inline-flex items-center gap-1 font-semibold text-zinc-400"
                                            >
                                                <AlertCircle
                                                    class="h-3.5 w-3.5"
                                                />
                                                <span>Belum Verifikasi</span>
                                            </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-zinc-500 dark:text-zinc-400"
                                        >
                                            {{ user.created_at }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================================== -->
                <!-- DASHBOARD FOOTER COPYRIGHT (Centered in Content Area)      -->
                <!-- ========================================================== -->
                <AdminFooter />
            </main>
        </div>

        <!-- ============================================================== -->
        <!-- MODAL 1: FORM TAMBAH / EDIT ITEM GALERI                        -->
        <!-- ============================================================== -->
        <Teleport to="body">
            <div
                v-show="isGalleryModalOpen"
                class="fixed inset-0 z-50 overflow-y-auto"
                role="dialog"
                aria-modal="true"
            >
                <!-- Backdrop: Pure Opacity Transition -->
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-show="isGalleryModalOpen"
                        class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                        aria-hidden="true"
                        @click="isGalleryModalOpen = false"
                    />
                </Transition>

                <!-- Centered Modal Card Wrapper -->
                <div
                    class="flex min-h-full items-center justify-center p-4 sm:p-6"
                >
                    <Transition
                        enter-active-class="ease-out duration-300"
                        enter-from-class="opacity-0 translate-y-4 scale-95"
                        enter-to-class="opacity-100 translate-y-0 scale-100"
                        leave-active-class="ease-in duration-200"
                        leave-from-class="opacity-100 translate-y-0 scale-100"
                        leave-to-class="opacity-0 translate-y-4 scale-95"
                    >
                        <div
                            v-show="isGalleryModalOpen"
                            class="relative max-h-[90vh] w-full max-w-2xl transform overflow-y-auto rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900 sm:p-7"
                        >
                            <!-- Modal Header -->
                            <div
                                class="flex items-center justify-between border-b border-zinc-100 pb-4 dark:border-zinc-800"
                            >
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-[#1B4D20] dark:bg-emerald-950/50 dark:text-emerald-400"
                                    >
                                        <ImageIcon class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <h3
                                            class="text-base font-bold text-zinc-900 dark:text-white"
                                        >
                                            {{
                                                isEditingGallery
                                                    ? 'Edit Entri Galeri'
                                                    : 'Tambah Entri Galeri Baru'
                                            }}
                                        </h3>
                                        <p
                                            class="text-xs text-zinc-500 dark:text-zinc-400"
                                        >
                                            {{
                                                isEditingGallery
                                                    ? 'Perbarui data arsip khazanah dan dokumentasi sejarah Sukapura.'
                                                    : 'Tambahkan dokumentasi foto, naskah piagam, atau situs pusaka.'
                                            }}
                                        </p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="isGalleryModalOpen = false"
                                    class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                                >
                                    <X class="h-5 w-5" />
                                </button>
                            </div>

                            <!-- Modal Body Form -->
                            <form
                                @submit.prevent="submitGalleryForm"
                                class="mt-5 space-y-4"
                            >
                                <!-- Title Field -->
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Judul Koleksi / Dokumentasi
                                        <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        v-model="galleryForm.title"
                                        type="text"
                                        required
                                        placeholder="Contoh: Makam Karuhun Wiradadaha I (Raden Ngabehi Wirawangsa)"
                                        class="shadow-2xs mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    />
                                </div>

                                <!-- Category & Titimangsa Grid -->
                                <div
                                    class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                                >
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Kategori Khazanah
                                            <span class="text-rose-500">*</span>
                                        </label>
                                        <select
                                            v-model="galleryForm.category"
                                            class="shadow-2xs mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        >
                                            <option
                                                v-for="cat in categoryOptions"
                                                :key="cat.value"
                                                :value="cat.value"
                                            >
                                                {{ cat.label }}
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Titimangsa / Periode Waktu
                                        </label>
                                        <input
                                            v-model="galleryForm.period"
                                            type="text"
                                            placeholder="Contoh: 1632 - 1674 / 1920 Masehi"
                                            class="shadow-2xs mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>

                                <!-- Location & Tokoh Grid -->
                                <div
                                    class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                                >
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Lokasi / Asal Situs
                                        </label>
                                        <input
                                            v-model="galleryForm.location"
                                            type="text"
                                            placeholder="Contoh: Manonjaya, Kabupaten Tasikmalaya"
                                            class="shadow-2xs mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Tokoh / Dzuriah Terkait
                                        </label>
                                        <input
                                            v-model="galleryForm.figure"
                                            type="text"
                                            placeholder="Contoh: R.N. Wirawangsa (Dalem Sawidak)"
                                            class="shadow-2xs mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>

                                <!-- Image Upload Field & Preview -->
                                <div>
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <label
                                            class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                        >
                                            Unggah Foto / Gambar Galeri
                                        </label>
                                        <button
                                            type="button"
                                            class="text-[10px] font-medium text-zinc-500 underline hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200"
                                            @click="
                                                showGalleryManualUrl =
                                                    !showGalleryManualUrl
                                            "
                                        >
                                            {{
                                                showGalleryManualUrl
                                                    ? 'Gunakan Upload File'
                                                    : 'Input URL Manual (Opsional)'
                                            }}
                                        </button>
                                    </div>

                                    <!-- Upload File Area (Default) -->
                                    <div
                                        v-if="!showGalleryManualUrl"
                                        class="mt-1.5"
                                    >
                                        <!-- Preview If Image Selected / Exists -->
                                        <div
                                            v-if="galleryImagePreview"
                                            class="relative overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 p-2.5 dark:border-zinc-700 dark:bg-zinc-800/60"
                                        >
                                            <div
                                                class="relative flex h-44 w-full items-center justify-center overflow-hidden rounded-xl bg-zinc-900/90"
                                            >
                                                <img
                                                    :src="galleryImagePreview"
                                                    alt="Preview Foto Galeri"
                                                    class="h-full w-full object-contain"
                                                />
                                                <div
                                                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"
                                                />
                                                <span
                                                    class="backdrop-blur-xs absolute bottom-2.5 left-3 max-w-[70%] truncate rounded-lg bg-black/60 px-2.5 py-1 text-[11px] font-semibold text-white"
                                                >
                                                    {{
                                                        galleryForm.image
                                                            ? galleryForm.image
                                                                  .name
                                                            : galleryForm.image_url ||
                                                              'Foto Terpilih'
                                                    }}
                                                </span>
                                            </div>
                                            <div
                                                class="mt-2.5 flex items-center justify-end gap-2 px-1"
                                            >
                                                <button
                                                    type="button"
                                                    class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    @click="
                                                        triggerGalleryFileInput
                                                    "
                                                >
                                                    <UploadCloud
                                                        class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                                    />
                                                    <span>Ganti Foto</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"
                                                    @click="
                                                        removeGallerySelectedImage
                                                    "
                                                >
                                                    <Trash2
                                                        class="h-3.5 w-3.5"
                                                    />
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Empty Dropzone State -->
                                        <div
                                            v-else
                                            class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed p-6 text-center transition"
                                            :class="
                                                isGalleryDragging
                                                    ? 'border-emerald-500 bg-emerald-50/50 dark:border-emerald-400 dark:bg-emerald-950/20'
                                                    : 'border-zinc-300 bg-zinc-50/50 hover:border-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800/30 dark:hover:border-[#F5B800]'
                                            "
                                            @click="triggerGalleryFileInput"
                                            @dragover.prevent="
                                                isGalleryDragging = true
                                            "
                                            @dragleave.prevent="
                                                isGalleryDragging = false
                                            "
                                            @drop.prevent="handleGalleryDrop"
                                        >
                                            <div
                                                class="shadow-xs flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]"
                                            >
                                                <UploadCloud class="h-6 w-6" />
                                            </div>
                                            <p
                                                class="mt-2.5 text-xs font-bold text-zinc-800 dark:text-zinc-200"
                                            >
                                                Pilih berkas foto atau seret ke
                                                sini
                                            </p>
                                            <p
                                                class="mt-0.5 text-[11px] text-zinc-400"
                                            >
                                                Mendukung file JPG, PNG, WEBP,
                                                GIF hingga 10 MB
                                            </p>
                                            <button
                                                type="button"
                                                class="shadow-xs mt-3 inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-1.5 text-xs font-bold text-[#1B4D20] ring-1 ring-zinc-200 transition hover:bg-zinc-50 dark:bg-zinc-800 dark:text-[#F5B800] dark:ring-zinc-700"
                                            >
                                                <ImageIcon
                                                    class="h-3.5 w-3.5"
                                                />
                                                <span
                                                    >Pilih Foto dari
                                                    Perangkat</span
                                                >
                                            </button>
                                        </div>

                                        <input
                                            ref="galleryFileInputRef"
                                            type="file"
                                            accept="image/jpeg,image/png,image/webp,image/jpg,image/gif"
                                            class="hidden"
                                            @change="handleGalleryFileSelect"
                                        />
                                    </div>

                                    <!-- Optional Manual URL Input -->
                                    <div v-else class="mt-1.5">
                                        <input
                                            v-model="galleryForm.image_url"
                                            type="text"
                                            placeholder="Contoh: /images/hero-poster.jpg atau https://..."
                                            class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            @input="
                                                galleryImagePreview =
                                                    galleryForm.image_url
                                            "
                                        />
                                        <!-- Preset Buttons -->
                                        <div
                                            class="mt-2 flex flex-wrap items-center gap-2"
                                        >
                                            <span
                                                class="text-[10px] font-semibold text-zinc-400"
                                                >Preset:</span
                                            >
                                            <button
                                                v-for="preset in imagePresets"
                                                :key="preset.url"
                                                type="button"
                                                @click="
                                                    galleryForm.image_url =
                                                        preset.url;
                                                    galleryImagePreview =
                                                        preset.url;
                                                "
                                                class="rounded-lg border border-zinc-200 bg-zinc-50 px-2.5 py-1 text-[10px] font-medium text-zinc-600 transition hover:border-[#1B4D20] hover:bg-emerald-50 hover:text-emerald-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                            >
                                                {{ preset.label }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary Field -->
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Ringkasan Singkat (1-2 Kalimat)
                                    </label>
                                    <textarea
                                        v-model="galleryForm.summary"
                                        rows="2"
                                        placeholder="Ringkasan singkat mengenai sejarah atau nilai penting pusaka ini..."
                                        class="shadow-2xs mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    ></textarea>
                                </div>

                                <!-- Detailed Description Field -->
                                <div>
                                    <label
                                        class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Deskripsi & Catatan Sejarah Lengkap
                                    </label>
                                    <textarea
                                        v-model="galleryForm.description"
                                        rows="3"
                                        placeholder="Catatan narasi sejarah lengkap terkait naskah, pusaka, atau situs ini..."
                                        class="shadow-2xs mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    ></textarea>
                                </div>

                                <!-- Checkbox Featured -->
                                <div class="flex items-center gap-2 pt-1">
                                    <input
                                        v-model="galleryForm.is_featured"
                                        type="checkbox"
                                        id="is_featured"
                                        class="h-4 w-4 rounded-md border-zinc-300 text-[#1B4D20] focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800"
                                    />
                                    <label
                                        for="is_featured"
                                        class="cursor-pointer text-xs font-semibold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Tandai sebagai Koleksi Unggulan di
                                        Beranda
                                    </label>
                                </div>

                                <!-- Modal Actions -->
                                <div
                                    class="flex items-center justify-end gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800"
                                >
                                    <button
                                        type="button"
                                        @click="isGalleryModalOpen = false"
                                        class="rounded-xl border border-zinc-200 px-4 py-2.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        :disabled="isSubmittingGallery"
                                        class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] disabled:opacity-50"
                                    >
                                        <RefreshCw
                                            v-if="isSubmittingGallery"
                                            class="h-3.5 w-3.5 animate-spin"
                                        />
                                        <span>{{
                                            isEditingGallery
                                                ? 'Simpan Perubahan'
                                                : 'Tambahkan ke Galeri'
                                        }}</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </Transition>
                </div>
            </div>
        </Teleport>

        <!-- ============================================================== -->
        <!-- MODAL 2: DETAIL PREVIEW ITEM GALERI (LIGHTBOX)                 -->
        <!-- ============================================================== -->
        <Teleport to="body">
            <div
                v-show="isDetailModalOpen && selectedGallery"
                class="fixed inset-0 z-50 overflow-y-auto"
                role="dialog"
                aria-modal="true"
            >
                <!-- Backdrop: Pure Opacity Transition -->
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-show="isDetailModalOpen && selectedGallery"
                        class="backdrop-blur-xs fixed inset-0 bg-black/70 transition-opacity"
                        aria-hidden="true"
                        @click="isDetailModalOpen = false"
                    />
                </Transition>

                <!-- Centered Modal Card Wrapper -->
                <div
                    class="flex min-h-full items-center justify-center p-4 sm:p-6"
                >
                    <Transition
                        enter-active-class="ease-out duration-300"
                        enter-from-class="opacity-0 translate-y-4 scale-95"
                        enter-to-class="opacity-100 translate-y-0 scale-100"
                        leave-active-class="ease-in duration-200"
                        leave-from-class="opacity-100 translate-y-0 scale-100"
                        leave-to-class="opacity-0 translate-y-4 scale-95"
                    >
                        <div
                            v-if="selectedGallery"
                            class="relative max-h-[90vh] w-full max-w-xl transform overflow-y-auto rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <!-- Top Image -->
                            <div
                                class="relative h-56 w-full overflow-hidden rounded-2xl border border-zinc-200/80 bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-800"
                            >
                                <img
                                    :src="
                                        selectedGallery.image_url ||
                                        '/images/hero-poster.jpg'
                                    "
                                    :alt="selectedGallery.title"
                                    class="h-full w-full object-cover"
                                    @error="
                                        (e: any) =>
                                            (e.target.src =
                                                '/images/logo-kws.png')
                                    "
                                />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"
                                ></div>
                                <span
                                    class="shadow-xs absolute left-3 top-3 rounded-md border px-2.5 py-1 text-[10px] font-bold backdrop-blur-md"
                                    :class="
                                        getCategoryBadgeClass(
                                            selectedGallery.category,
                                        )
                                    "
                                >
                                    {{
                                        selectedGallery.badge ||
                                        selectedGallery.category_label ||
                                        'Khazanah Sukapura'
                                    }}
                                </span>
                                <button
                                    type="button"
                                    @click="isDetailModalOpen = false"
                                    class="backdrop-blur-xs absolute right-3 top-3 rounded-full bg-black/60 p-1.5 text-white transition hover:bg-black"
                                >
                                    <X class="h-4 w-4" />
                                </button>
                                <div
                                    class="absolute bottom-3 left-3 right-3 text-white"
                                >
                                    <p
                                        class="text-[11px] font-bold text-[#F5B800]"
                                    >
                                        Titimangsa:
                                        {{
                                            selectedGallery.period ||
                                            'Sejarah Kasukapuraan'
                                        }}
                                    </p>
                                    <h3
                                        class="drop-shadow-xs text-base font-bold leading-tight"
                                    >
                                        {{ selectedGallery.title }}
                                    </h3>
                                </div>
                            </div>

                            <!-- Detail Content -->
                            <div class="mt-4 space-y-3 text-xs">
                                <div
                                    class="flex flex-wrap items-center gap-4 text-zinc-500 dark:text-zinc-400"
                                >
                                    <div class="flex items-center gap-1.5">
                                        <MapPin
                                            class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                        <span>{{
                                            selectedGallery.location ||
                                            'Tasikmalaya, Jawa Barat'
                                        }}</span>
                                    </div>
                                    <div
                                        v-if="selectedGallery.figure"
                                        class="flex items-center gap-1.5"
                                    >
                                        <UserCheck
                                            class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                        <span>{{
                                            selectedGallery.figure
                                        }}</span>
                                    </div>
                                </div>

                                <div
                                    v-if="selectedGallery.summary"
                                    class="rounded-xl bg-zinc-50 p-3.5 font-medium text-zinc-700 dark:bg-zinc-800/60 dark:text-zinc-300"
                                >
                                    {{ selectedGallery.summary }}
                                </div>

                                <div>
                                    <h4
                                        class="mb-1 font-bold text-zinc-900 dark:text-white"
                                    >
                                        Catatan Sejarah:
                                    </h4>
                                    <p
                                        class="leading-relaxed text-zinc-600 dark:text-zinc-300"
                                    >
                                        {{
                                            selectedGallery.description ||
                                            selectedGallery.summary ||
                                            'Belum ada catatan deskripsi mendalam untuk arsip ini.'
                                        }}
                                    </p>
                                </div>

                                <div
                                    class="flex items-center gap-1.5 pt-2 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400"
                                >
                                    <CheckCircle2 class="h-3.5 w-3.5" />
                                    <span
                                        >Arsip Terdaftar & Terverifikasi Dewan
                                        Kasepuhan KWS</span
                                    >
                                </div>
                            </div>

                            <!-- Footer Actions -->
                            <div
                                class="mt-6 flex items-center justify-between border-t border-zinc-100 pt-4 dark:border-zinc-800"
                            >
                                <button
                                    type="button"
                                    @click="isDetailModalOpen = false"
                                    class="rounded-xl border border-zinc-200 px-4 py-2 text-xs font-bold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                >
                                    Tutup
                                </button>
                                <button
                                    type="button"
                                    @click="
                                        isDetailModalOpen = false;
                                        openEditGalleryModal(selectedGallery);
                                    "
                                    class="shadow-xs inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#123616]"
                                >
                                    <Pencil
                                        class="h-3.5 w-3.5 text-[#F5B800]"
                                    />
                                    <span>Edit Entri Ini</span>
                                </button>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Teleport>

        <!-- ============================================================== -->
        <!-- MODAL 3: KONFIRMASI HAPUS ITEM GALERI                           -->
        <!-- ============================================================== -->
        <Teleport to="body">
            <div
                v-show="isDeleteConfirmOpen && galleryToDelete"
                class="fixed inset-0 z-50 overflow-y-auto"
                role="dialog"
                aria-modal="true"
            >
                <!-- Backdrop: Pure Opacity Transition -->
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-show="isDeleteConfirmOpen && galleryToDelete"
                        class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                        aria-hidden="true"
                        @click="isDeleteConfirmOpen = false"
                    />
                </Transition>

                <!-- Centered Modal Card Wrapper -->
                <div
                    class="flex min-h-full items-center justify-center p-4 sm:p-6"
                >
                    <Transition
                        enter-active-class="ease-out duration-300"
                        enter-from-class="opacity-0 translate-y-4 scale-95"
                        enter-to-class="opacity-100 translate-y-0 scale-100"
                        leave-active-class="ease-in duration-200"
                        leave-from-class="opacity-100 translate-y-0 scale-100"
                        leave-to-class="opacity-0 translate-y-4 scale-95"
                    >
                        <div
                            v-if="galleryToDelete"
                            class="relative w-full max-w-md transform overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div class="flex items-center gap-3 text-rose-600">
                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-50 dark:bg-rose-950/50"
                                >
                                    <Trash2 class="h-5 w-5" />
                                </div>
                                <div>
                                    <h3
                                        class="text-base font-bold text-zinc-900 dark:text-white"
                                    >
                                        Hapus Item Galeri?
                                    </h3>
                                    <p
                                        class="text-xs text-zinc-500 dark:text-zinc-400"
                                    >
                                        Tindakan ini tidak dapat dibatalkan.
                                    </p>
                                </div>
                            </div>

                            <p
                                class="mt-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                            >
                                Apakah Anda yakin ingin menghapus
                                <strong class="text-zinc-900 dark:text-white"
                                    >"{{ galleryToDelete.title }}"</strong
                                >
                                dari arsip galeri?
                            </p>

                            <div
                                class="mt-6 flex items-center justify-end gap-3"
                            >
                                <button
                                    type="button"
                                    @click="isDeleteConfirmOpen = false"
                                    class="rounded-xl border border-zinc-200 px-4 py-2 text-xs font-bold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    @click="deleteGallery"
                                    class="shadow-xs inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-rose-700"
                                >
                                    <Trash2 class="h-3.5 w-3.5" />
                                    <span>Ya, Hapus Sekarang</span>
                                </button>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Teleport>

        <!-- ============================================================== -->
        <!-- FLOATING TOAST NOTIFICATION                                    -->
        <!-- ============================================================== -->
        <transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-2 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-y-0 opacity-100"
            leave-to-class="translate-y-2 opacity-0"
        >
            <div
                v-if="toastMessage"
                class="fixed bottom-6 right-6 z-50 flex items-center gap-2.5 rounded-2xl border border-emerald-500/30 bg-zinc-900/95 px-4 py-3 text-xs font-semibold text-white shadow-2xl backdrop-blur-md dark:border-emerald-500/40 dark:bg-zinc-800"
            >
                <CheckCircle2 class="h-4 w-4 text-emerald-400" />
                <span>{{ toastMessage }}</span>
            </div>
        </transition>
    </div>
</template>
