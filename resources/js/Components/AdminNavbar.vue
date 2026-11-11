<script setup lang="ts">
import LanguageSelector from '@/Components/LanguageSelector.vue';
import ThemeToggle from '@/Components/ThemeToggle.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { Clock, ExternalLink, Menu, ShieldCheck } from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

export interface BreadcrumbItem {
    label: string;
    href?: string;
}

withDefaults(
    defineProps<{
        title?: string;
        subtitle?: string;
        breadcrumbs?: BreadcrumbItem[];
        showWebsiteLink?: boolean;
        showStatusBadge?: boolean;
        showLanguageSelector?: boolean;
        showThemeToggle?: boolean;
        statusText?: string;
        sidebarOpen?: boolean;
    }>(),
    {
        title: 'Ringkasan & Analisis Website',
        subtitle:
            'Pantauan performa silsilah, arsip, dan monitoring pengunjung real-time.',
        breadcrumbs: () => [],
        showWebsiteLink: true,
        showStatusBadge: true,
        showLanguageSelector: true,
        showThemeToggle: true,
        statusText: 'Sesi Terotentikasi',
        sidebarOpen: false,
    },
);

const emit = defineEmits<{
    (e: 'toggleSidebar'): void;
    (e: 'update:sidebarOpen', value: boolean): void;
}>();

function onHamburgerClick() {
    emit('toggleSidebar');
    emit('update:sidebarOpen', true);
}

const page = usePage();
const adminSession = computed(
    () =>
        (
            page.props.auth as {
                adminSession?: {
                    expiresAt: number;
                    remainingSeconds: number;
                    lifetimeSeconds: number;
                };
            }
        )?.adminSession,
);

const secondsLeft = ref<number>(adminSession.value?.remainingSeconds ?? 3600);
let timerInterval: ReturnType<typeof setInterval> | null = null;
let hasAutoLoggedOut = false;

function updateCountdown() {
    if (!adminSession.value?.expiresAt) return;
    const now = Math.floor(Date.now() / 1000);
    const diff = Math.max(0, adminSession.value.expiresAt - now);
    secondsLeft.value = diff;

    if (diff <= 0 && !hasAutoLoggedOut) {
        hasAutoLoggedOut = true;
        if (timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
        triggerAutoLogout();
    }
}

function triggerAutoLogout() {
    if (typeof route === 'function' && route().has('superadmin.logout')) {
        router.post(
            route('superadmin.logout'),
            {},
            {
                onFinish: () => {
                    window.location.href = route('superadmin.login');
                },
            },
        );
    } else {
        window.location.href = '/superadmin/login';
    }
}

const formattedTimeLeft = computed(() => {
    const s = secondsLeft.value;
    const m = Math.floor(s / 60);
    const sec = s % 60;
    return `${m}m ${sec < 10 ? '0' : ''}${sec}s`;
});

const isSessionExpiringSoon = computed(() => {
    return secondsLeft.value <= 300 && secondsLeft.value > 0;
});

watch(
    () => adminSession.value?.expiresAt,
    () => {
        updateCountdown();
    },
);

onMounted(() => {
    if (adminSession.value?.expiresAt) {
        updateCountdown();
        timerInterval = setInterval(updateCountdown, 1000);
    }
});

onUnmounted(() => {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
});
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-zinc-200/80 bg-white/90 px-4 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/90 sm:px-6 lg:px-8"
        aria-label="Navbar Admin Workspace"
    >
        <!-- Left: Mobile Menu Trigger, Breadcrumb & Title -->
        <div class="flex items-center gap-3">
            <!-- Mobile Hamburger Button -->
            <button
                type="button"
                class="rounded-lg p-2 text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800 lg:hidden"
                aria-label="Buka Menu Navigasi"
                @click="onHamburgerClick"
            >
                <Menu class="h-5 w-5" />
            </button>

            <div>
                <!-- Optional Breadcrumb -->
                <nav
                    v-if="breadcrumbs.length > 0"
                    aria-label="Breadcrumb"
                    class="flex items-center gap-1.5 text-[11px] font-semibold text-zinc-400 dark:text-zinc-500"
                >
                    <template v-for="(item, idx) in breadcrumbs" :key="idx">
                        <Link
                            v-if="item.href"
                            :href="item.href"
                            class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                        >
                            {{ item.label }}
                        </Link>
                        <span v-else class="text-zinc-700 dark:text-zinc-300">
                            {{ item.label }}
                        </span>
                        <span
                            v-if="idx < breadcrumbs.length - 1"
                            class="text-zinc-300 dark:text-zinc-700"
                            >/</span
                        >
                    </template>
                </nav>

                <slot name="title">
                    <h1
                        class="text-base font-black tracking-tight text-zinc-900 dark:text-white sm:text-lg"
                    >
                        {{ title }}
                    </h1>
                </slot>

                <slot name="subtitle">
                    <p
                        v-if="subtitle"
                        class="hidden text-xs text-zinc-500 dark:text-zinc-400 sm:block"
                    >
                        {{ subtitle }}
                    </p>
                </slot>
            </div>
        </div>

        <!-- Right Header Actions (Status, Language, Theme Toggle, Public Web Link) -->
        <div class="flex items-center gap-2.5 sm:gap-3">
            <slot name="actions-left" />

            <!-- Authenticated Session Status Badge with Live 1-Hour Auto-Logout Timer -->
            <span
                v-if="showStatusBadge"
                class="hidden items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-bold transition-all duration-300 sm:inline-flex"
                :class="[
                    isSessionExpiringSoon
                        ? 'animate-pulse border-amber-500/50 bg-amber-50 text-amber-900 dark:border-amber-500/40 dark:bg-amber-950/60 dark:text-amber-300'
                        : 'border-emerald-500/30 bg-emerald-50 text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-950/40 dark:text-emerald-300',
                ]"
                :title="
                    adminSession?.expiresAt
                        ? `Batas waktu sesi login superadmin: 1 jam. Sisa: ${formattedTimeLeft}. Akan logout otomatis demi keamanan.`
                        : statusText
                "
            >
                <Clock
                    v-if="adminSession?.expiresAt"
                    class="h-3.5 w-3.5"
                    :class="
                        isSessionExpiringSoon
                            ? 'text-amber-600 dark:text-amber-400'
                            : 'text-emerald-600 dark:text-emerald-400'
                    "
                />
                <ShieldCheck
                    v-else
                    class="h-3.5 w-3.5 text-emerald-600 dark:text-emerald-400"
                />
                <span v-if="adminSession?.expiresAt">
                    Sesi: {{ formattedTimeLeft }}
                </span>
                <span v-else>{{ statusText }}</span>
            </span>

            <!-- Language Selector (Dashboard Pill Variant) -->
            <LanguageSelector v-if="showLanguageSelector" variant="dashboard" />

            <!-- Theme Toggle (Light / Dark) -->
            <ThemeToggle v-if="showThemeToggle" />

            <!-- Link to Public Website -->
            <Link
                v-if="showWebsiteLink"
                href="/"
                target="_blank"
                class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-zinc-700 transition hover:border-[#1B4D20]/40 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
            >
                <span>Lihat Website Publik</span>
                <ExternalLink class="h-3.5 w-3.5 text-zinc-400" />
            </Link>

            <slot name="actions-right" />
        </div>
    </header>
</template>
