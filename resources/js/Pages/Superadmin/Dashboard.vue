<script setup lang="ts">
import ThemeToggle from '@/Components/ThemeToggle.vue';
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
    CheckCircle2,
    Crown,
    Database,
    ExternalLink,
    HelpCircle,
    Image as ImageIcon,
    Info,
    Layers,
    LayoutDashboard,
    LogOut,
    Menu,
    MessageSquareQuote,
    Monitor,
    PhoneCall,
    Plus,
    RefreshCw,
    Scroll,
    Shield,
    Smartphone,
    Sparkles,
    Tablet,
    TreeDeciduous,
    UserCheck,
    Users,
    X,
} from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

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

interface Stats {
    total_users: number;
    superadmins: number;
    admins: number;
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
    desktop: number;
    mobile: number;
    tablet: number;
    active_pages: ActivePage[];
    timestamp: string;
}

defineProps<{
    stats: Stats;
    recentUsers: RecentUser[];
}>();

// Mobile sidebar toggle
const isMobileSidebarOpen = ref(false);

// Live Monitoring State
const isAutoRefresh = ref(true);
const isRefreshing = ref(false);
const chartCanvas = ref<HTMLCanvasElement | null>(null);
let chartInstance: ChartJS | null = null;
let pollTimer: ReturnType<typeof setInterval> | null = null;

const liveData = ref<LiveMetricsData>({
    online_users: 0,
    desktop: 0,
    mobile: 0,
    tablet: 0,
    active_pages: [],
    timestamp: new Date().toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    }),
});

// Chart History Data (15 rolling time points) - Plain arrays (NOT Vue refs) to prevent Vue proxy breaking Chart.js internal mutation listeners
let chartLabels: string[] = [];
let chartValues: number[] = [];

function initChartHistory() {
    const now = new Date();
    chartLabels = [];
    chartValues = [];

    for (let i = 14; i >= 0; i--) {
        const timePoint = new Date(now.getTime() - i * 2000);
        chartLabels.push(
            timePoint.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
            }),
        );
        chartValues.push(0);
    }
}

function updateChartData(timestamp: string, onlineCount: number) {
    if (!chartInstance) return;

    const formattedTime = (
        timestamp ||
        new Date().toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        })
    ).replace(/:/g, '.');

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

async function fetchLiveMetrics() {
    try {
        isRefreshing.value = true;
        const res = await fetch('/superadmin/live-metrics', {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (res.ok) {
            const data: LiveMetricsData = await res.json();
            const formattedTime = (data.timestamp || '').replace(/:/g, '.');
            data.timestamp = formattedTime || liveData.value.timestamp;
            liveData.value = data;

            updateChartData(data.timestamp, data.online_users);
        }
    } catch {
        // Fallback local heartbeat if network delay occurs
        const nowTime = new Date().toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        });
        liveData.value.timestamp = nowTime;
        updateChartData(nowTime, liveData.value.online_users);
    } finally {
        setTimeout(() => {
            isRefreshing.value = false;
        }, 300);
    }
}

function startLiveMonitoring() {
    if (pollTimer) clearInterval(pollTimer);
    pollTimer = setInterval(() => {
        if (isAutoRefresh.value) {
            fetchLiveMetrics();
        }
    }, 2000);
}

function toggleAutoRefresh() {
    isAutoRefresh.value = !isAutoRefresh.value;
    if (isAutoRefresh.value) {
        fetchLiveMetrics();
    }
}

function logout() {
    router.post(route('superadmin.logout'));
}

onMounted(() => {
    initChart();
    fetchLiveMetrics();
    startLiveMonitoring();
});

onUnmounted(() => {
    if (pollTimer) clearInterval(pollTimer);
    if (chartInstance) {
        chartInstance.destroy();
        chartInstance = null;
    }
});

// Featured Heritage Items (Khazanah Kasukapuraan) matching reference cards
const featuredHeritageItems = [
    {
        id: 1,
        title: 'Makam Karuhun Wiradadaha I (Raden Ngabehi Wirawangsa)',
        period: '1632 - 1674',
        location: 'Situs Karuhun Sukapura, Situ Sukarame',
        badge: 'Situs & Kabuyutan',
        image: '/images/makam-wiradadaha.png',
    },
    {
        id: 2,
        title: 'Piagam Titimangsa Kasukapuraan (1632 M)',
        period: '26 Juli 1632',
        location: 'Khazanah Kasunanan Mataram & Sukapura',
        badge: 'Naskah & Piagam Kuno',
        image: '/images/piagam-1632.png',
    },
    {
        id: 3,
        title: 'Masjid Agung Manonjaya (Ibu Kota Sukapura 1832)',
        period: '1832 - 1834',
        location: 'Kecamatan Manonjaya, Kabupaten Tasikmalaya',
        badge: 'Situs Warisan Adat',
        image: '/images/masjid-manonjaya.png',
    },
    {
        id: 4,
        title: 'Naskah Asli Buku Silsilah KWS Edisi Perdana (1920)',
        period: '1920 Masehi',
        location: 'Sekretariat Puseur KWS, Tasikmalaya',
        badge: 'Arsip Manuskrip KWS',
        image: '/images/naskah-1920.png',
    },
];
</script>

<template>
    <Head title="Ringkasan & Analisis Website - Superadmin KWS" />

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
        <!-- LEFT SIDEBAR: CMS Panel Navigation Menu                        -->
        <!-- ============================================================== -->
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-zinc-200/90 bg-white transition-transform duration-300 dark:border-zinc-800 dark:bg-zinc-900 lg:static lg:translate-x-0"
            :class="
                isMobileSidebarOpen
                    ? 'translate-x-0 shadow-2xl'
                    : '-translate-x-full'
            "
        >
            <!-- Sidebar Header / Brand Logo -->
            <div
                class="flex h-20 items-center justify-between border-b border-zinc-100 px-5 pb-2 pt-3 dark:border-zinc-800"
            >
                <Link href="/" class="flex items-center gap-3">
                    <div
                        class="shadow-xs flex h-10 w-10 items-center justify-center rounded-xl border border-[#F5B800]/30 bg-[#1B4D20]/10 p-1.5 dark:bg-[#1B4D20]/30"
                    >
                        <img
                            src="/images/logo-kws.png?v=3"
                            alt="Logo KWS"
                            class="h-full w-full object-contain"
                        />
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span
                                class="text-sm font-black tracking-tight text-zinc-900 dark:text-white"
                            >
                                KWS ADMIN
                            </span>
                        </div>
                        <span
                            class="text-[9px] font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                        >
                            CMS PANEL OTORITAS
                        </span>
                    </div>
                </Link>

                <!-- Mobile Close Button -->
                <button
                    type="button"
                    class="rounded-lg p-1.5 text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 lg:hidden"
                    @click="isMobileSidebarOpen = false"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>

            <!-- Sidebar Navigation Links Scrollable Area -->
            <div class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
                <!-- Group 1: Dashboard Primary -->
                <div class="space-y-1">
                    <Link
                        :href="route('superadmin.dashboard')"
                        class="flex items-center gap-3 rounded-xl bg-[#1B4D20]/10 px-3.5 py-2.5 text-xs font-bold text-[#1B4D20] transition dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                    >
                        <LayoutDashboard
                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <span>Dashboard</span>
                    </Link>
                </div>

                <!-- Group 2: Silsilah & Trah -->
                <div class="space-y-1">
                    <p
                        class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                    >
                        Silsilah & Trah
                    </p>
                    <Link
                        href="/#silsilah"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <TreeDeciduous class="h-4 w-4 text-emerald-600" />
                        <span>Pohon Silsilah</span>
                    </Link>
                    <a
                        href="#kelola-pengguna"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <Users class="h-4 w-4 text-[#F5B800]" />
                        <span>Daftar Trah Wargi</span>
                    </a>
                </div>

                <!-- Group 3: Manajemen Konten -->
                <div class="space-y-1">
                    <p
                        class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                    >
                        Manajemen Konten
                    </p>
                    <Link
                        :href="route('gallery')"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <ImageIcon class="h-4 w-4 text-blue-500" />
                        <span>Galeri Kenangan</span>
                    </Link>
                    <a
                        href="#testimoni"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <div class="flex items-center gap-3">
                            <MessageSquareQuote
                                class="h-4 w-4 text-amber-500"
                            />
                            <span>Ulasan Testimoni</span>
                        </div>
                        <span
                            class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300"
                        >
                            19
                        </span>
                    </a>
                    <Link
                        :href="route('faq')"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <HelpCircle class="h-4 w-4 text-purple-500" />
                        <span>Tanya Jawab (FAQ)</span>
                    </Link>
                    <Link
                        :href="route('about')"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <Info class="h-4 w-4 text-teal-500" />
                        <span>Tentang Kami</span>
                    </Link>
                </div>

                <!-- Group 4: Pengaturan & Master -->
                <div class="space-y-1">
                    <p
                        class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                    >
                        Pengaturan
                    </p>
                    <a
                        href="#kelola-pengguna"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <Layers class="h-4 w-4 text-indigo-500" />
                        <span>Kategori & Trah Cabang</span>
                    </a>
                    <Link
                        :href="route('gallery')"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <Scroll class="h-4 w-4 text-rose-500" />
                        <span>Naskah & Piagam</span>
                    </Link>
                    <Link
                        :href="route('gallery')"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <PhoneCall class="h-4 w-4 text-emerald-500" />
                        <span>Kontak & CMS</span>
                    </Link>
                </div>

                <!-- Group 5: Sistem & Keamanan -->
                <div class="space-y-1">
                    <p
                        class="px-3 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                    >
                        Sistem & Keamanan
                    </p>
                    <Link
                        :href="route('profile.edit')"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <UserCheck class="h-4 w-4 text-blue-500" />
                        <span>Profil & Akun</span>
                    </Link>
                    <Link
                        href="/laporkan-masalah"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 text-xs font-medium text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    >
                        <AlertCircle class="h-4 w-4 text-rose-500" />
                        <span>Log Aktivitas & Masalah</span>
                    </Link>
                </div>
            </div>

            <!-- Sidebar Footer: Superadmin User Profile -->
            <div class="border-t border-zinc-100 p-3 dark:border-zinc-800">
                <div
                    class="flex items-center justify-between rounded-xl bg-zinc-50 p-2.5 dark:bg-zinc-800/60"
                >
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div
                            class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-[#1B4D20] text-xs font-black text-[#F5B800]"
                        >
                            S
                        </div>
                        <div class="min-w-0 flex-1">
                            <p
                                class="truncate text-xs font-bold text-zinc-900 dark:text-white"
                            >
                                Superadmin KWS
                            </p>
                            <p class="truncate text-[10px] text-zinc-400">
                                @superadmin
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                        title="Keluar Sesi"
                        @click="logout"
                    >
                        <LogOut class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </aside>

        <!-- Mobile Overlay -->
        <div
            v-if="isMobileSidebarOpen"
            class="backdrop-blur-xs fixed inset-0 z-40 bg-black/40 lg:hidden"
            @click="isMobileSidebarOpen = false"
        />

        <!-- ============================================================== -->
        <!-- MAIN CONTENT WORKSPACE                                         -->
        <!-- ============================================================== -->
        <div class="flex flex-1 flex-col overflow-x-hidden">
            <!-- Top Workspace Header -->
            <header
                class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-zinc-200/80 bg-white/90 px-4 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/90 sm:px-6 lg:px-8"
            >
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger -->
                    <button
                        type="button"
                        class="rounded-lg p-2 text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800 lg:hidden"
                        @click="isMobileSidebarOpen = true"
                    >
                        <Menu class="h-5 w-5" />
                    </button>

                    <div>
                        <h1
                            class="text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                        >
                            Ringkasan & Analisis Website
                        </h1>
                        <p
                            class="hidden text-xs text-zinc-500 dark:text-zinc-400 sm:block"
                        >
                            Pantauan performa silsilah, arsip, dan monitoring
                            pengunjung real-time.
                        </p>
                    </div>
                </div>

                <!-- Right Header Actions -->
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <ThemeToggle />

                    <Link
                        href="/"
                        target="_blank"
                        class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-zinc-700 transition hover:border-[#1B4D20]/40 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                    >
                        <span>Lihat Website Publik</span>
                        <ExternalLink class="h-3.5 w-3.5 text-zinc-400" />
                    </Link>
                </div>
            </header>

            <!-- Workspace Scrollable Body -->
            <main class="flex-1 space-y-6 p-4 sm:p-6 lg:p-8">
                <!-- ========================================================== -->
                <!-- SECTION 1: 4 TOP STAT CARDS (Matching Reference Layout)   -->
                <!-- ========================================================== -->
                <div class="grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
                    <!-- Card 1: Total Pengguna Terdaftar -->
                    <div
                        class="shadow-2xs hover:shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-5 transition dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div>
                            <span
                                class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                            >
                                TOTAL PENGGUNA
                            </span>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span
                                    class="text-2xl font-black text-zinc-900 dark:text-white sm:text-3xl"
                                >
                                    {{ stats.total_users }}
                                </span>
                            </div>
                            <p
                                class="mt-1 flex items-center gap-1 text-[11px] text-zinc-500 dark:text-zinc-400"
                            >
                                <span>Akun Terdaftar</span>
                            </p>
                        </div>
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-[#1B4D20] dark:bg-emerald-950/40 dark:text-emerald-400"
                        >
                            <TreeDeciduous class="h-5 w-5" />
                        </div>
                    </div>

                    <!-- Card 2: Admin Pengurus -->
                    <div
                        class="shadow-2xs hover:shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-5 transition dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div>
                            <span
                                class="text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                            >
                                ADMIN PENGURUS
                            </span>
                            <div class="mt-1 flex items-baseline gap-2">
                                <span
                                    class="text-2xl font-black text-zinc-900 dark:text-white sm:text-3xl"
                                >
                                    {{ stats.admins }}
                                </span>
                            </div>
                            <p
                                class="mt-1 flex items-center gap-1 text-[11px] text-emerald-600 dark:text-emerald-400"
                            >
                                <Sparkles class="h-3 w-3" />
                                <span>Terverifikasi</span>
                            </p>
                        </div>
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/40 dark:text-amber-400"
                        >
                            <Sparkles class="h-5 w-5" />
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
                                    8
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
                                        class="h-1.5 w-1.5 animate-ping rounded-full bg-emerald-500"
                                    />
                                    <span>LIVE MONITORING</span>
                                </span>
                                <span
                                    class="text-[11px] text-zinc-400 dark:text-zinc-500"
                                >
                                    {{
                                        isAutoRefresh
                                            ? 'Auto-refresh tiap 2 detik'
                                            : 'Refresh manual aktif'
                                    }}
                                </span>
                            </div>

                            <h2
                                class="mt-2 text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                            >
                                Pengunjung yang Sedang Melihat Web
                            </h2>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Pantauan grafik pengguna yang sedang aktif
                                membuka website Kumpulan Wargi Sukapura secara
                                real-time.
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
                                    @click="fetchLiveMetrics"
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
                    <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-12">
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
                                        >Tren Pengguna Aktif (Time-Series)</span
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
                                        <span>Halaman yang Sedang Dilihat</span>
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
                                    class="mt-3 space-y-2"
                                >
                                    <div
                                        v-for="page in liveData.active_pages"
                                        :key="page.path"
                                        class="shadow-2xs rounded-xl border border-zinc-200/70 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900"
                                    >
                                        <div
                                            class="flex items-center justify-between text-xs"
                                        >
                                            <span
                                                class="truncate font-bold text-zinc-900 dark:text-white"
                                                :title="page.name"
                                            >
                                                {{ page.name }}
                                            </span>
                                            <span
                                                class="font-mono font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                {{ page.count }} online
                                            </span>
                                        </div>
                                        <p
                                            class="truncate font-mono text-[10px] text-zinc-400"
                                        >
                                            {{ page.path }}
                                        </p>
                                        <div
                                            class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800"
                                        >
                                            <div
                                                class="h-full rounded-full bg-[#1B4D20] dark:bg-[#F5B800]"
                                                :style="{
                                                    width: `${page.percentage}%`,
                                                }"
                                            />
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
                                        Buka halaman publik di tab baru untuk
                                        melihat data langsung bertambah secara
                                        real-time.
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
                <!-- SECTION 3: BOTTOM SPLIT (Featured Heritage & Quick Actions)-->
                <!-- ========================================================== -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <!-- Left: Featured Heritage & Documentation (8 cols) -->
                    <div
                        class="shadow-2xs rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:p-6 lg:col-span-8"
                    >
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 pb-4 dark:border-zinc-800"
                        >
                            <div>
                                <h3
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Dokumentasi & Khazanah Silsilah Unggulan
                                </h3>
                                <p
                                    class="text-xs text-zinc-500 dark:text-zinc-400"
                                >
                                    Arsip titimangsa dan pusaka sejarah yang
                                    ditampilkan di beranda.
                                </p>
                            </div>
                            <Link
                                :href="route('gallery')"
                                class="inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                            >
                                <span>Lihat Semua (8)</span>
                                <ArrowRight class="h-3.5 w-3.5" />
                            </Link>
                        </div>

                        <!-- 2x2 Heritage Cards Grid -->
                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div
                                v-for="item in featuredHeritageItems"
                                :key="item.id"
                                class="flex gap-3.5 rounded-2xl border border-zinc-200/80 bg-zinc-50/60 p-3.5 transition hover:border-[#1B4D20]/40 hover:bg-white dark:border-zinc-800 dark:bg-zinc-950/40 dark:hover:bg-zinc-800/40"
                            >
                                <div
                                    class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-xl border border-zinc-200/80 bg-white p-1 dark:border-zinc-700 dark:bg-zinc-900"
                                >
                                    <img
                                        src="/images/logo-kws.png?v=3"
                                        :alt="item.title"
                                        class="h-full w-full object-contain"
                                    />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <span
                                        class="inline-block rounded-md bg-[#1B4D20]/10 px-2 py-0.5 text-[9px] font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                                    >
                                        {{ item.badge }}
                                    </span>
                                    <h4
                                        class="mt-1 line-clamp-2 text-xs font-bold leading-snug text-zinc-900 dark:text-white"
                                        :title="item.title"
                                    >
                                        {{ item.title }}
                                    </h4>
                                    <p
                                        class="mt-1 text-[11px] font-semibold text-[#1B4D20] dark:text-[#F5B800]"
                                    >
                                        Titimangsa: {{ item.period }}
                                    </p>
                                    <p
                                        class="truncate text-[10px] text-zinc-400"
                                    >
                                        {{ item.location }}
                                    </p>
                                </div>
                            </div>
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
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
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
                                    <span>+ Buat / Tambah Entri Silsilah</span>
                                </span>
                                <TreeDeciduous class="h-4 w-4 text-[#F5B800]" />
                            </Link>

                            <!-- Secondary Action Links -->
                            <Link
                                :href="route('gallery')"
                                class="flex items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                            >
                                <span>+ Tambah Galeri Kenangan</span>
                                <ImageIcon class="h-3.5 w-3.5 text-zinc-400" />
                            </Link>

                            <Link
                                :href="route('gallery')"
                                class="flex items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                            >
                                <span
                                    >+ Unggah Naskah / Piagam Kasukapuraan</span
                                >
                                <Scroll class="h-3.5 w-3.5 text-zinc-400" />
                            </Link>

                            <a
                                href="#testimoni"
                                class="flex items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                            >
                                <span>+ Kelola Testimoni Wargi</span>
                                <MessageSquareQuote
                                    class="h-3.5 w-3.5 text-zinc-400"
                                />
                            </a>

                            <Link
                                :href="route('faq')"
                                class="flex items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                            >
                                <span>Kelola Tanya Jawab (FAQ)</span>
                                <HelpCircle class="h-3.5 w-3.5 text-zinc-400" />
                            </Link>

                            <Link
                                href="/laporkan-masalah"
                                class="flex items-center justify-between rounded-xl border border-zinc-200/90 bg-zinc-50/70 px-4 py-2.5 text-xs font-semibold text-zinc-700 transition hover:bg-white hover:text-zinc-900 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800"
                            >
                                <span>Pengaturan Kontak & Pengurus</span>
                                <PhoneCall class="h-3.5 w-3.5 text-zinc-400" />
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
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Menampilkan akun Superadmin dan Admin Pengurus beserta
                                tingkatan hak akses sistem.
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
                                    <th class="px-6 py-3">Status Verifikasi</th>
                                    <th class="px-6 py-3">Tanggal Dibuat</th>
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
                                                    user.role === 'superadmin'
                                                "
                                                class="h-3 w-3 text-[#F5B800]"
                                            />
                                            <Shield v-else class="h-3 w-3" />
                                            <span>{{ user.role_label }}</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            v-if="user.is_verified"
                                            class="inline-flex items-center gap-1 font-semibold text-emerald-600 dark:text-emerald-400"
                                        >
                                            <CheckCircle2 class="h-3.5 w-3.5" />
                                            <span>Terverifikasi</span>
                                        </span>
                                        <span
                                            v-else
                                            class="inline-flex items-center gap-1 font-semibold text-zinc-400"
                                        >
                                            <AlertCircle class="h-3.5 w-3.5" />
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
            </main>
        </div>
    </div>
</template>
