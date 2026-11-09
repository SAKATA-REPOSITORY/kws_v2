<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowRight,
    ArrowUpRight,
    BookOpen,
    Check,
    CheckCircle2,
    ChevronRight,
    Crown,
    Edit3,
    ExternalLink,
    Eye,
    Globe,
    HelpCircle,
    Info,
    Laptop,
    Layers,
    LayoutTemplate,
    Mail,
    MapPin,
    MessageCircle,
    MessageSquare,
    Monitor,
    Pencil,
    Phone,
    RefreshCw,
    RotateCcw,
    Save,
    Share2,
    Sliders,
    Smartphone,
    Sparkles,
    Star,
    Tablet,
    TreeDeciduous,
    Undo2,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    settings: Record<string, any>;
}>();

const isMobileSidebarOpen = ref(false);

// View Mode: 'builder' (Live Visual Editor) or 'form' (Classic Tabbed Form)
const viewMode = ref<'builder' | 'form'>('builder');

// Device Viewport for Live Preview: 'desktop' | 'tablet' | 'mobile'
const activeViewport = ref<'desktop' | 'tablet' | 'mobile'>('desktop');

// Toggle Click-to-Edit Overlay Mode
const isClickToEditActive = ref(true);

// Classic Form Active Tab
const activeTab = ref<
    'general' | 'hero' | 'dalem' | 'stats' | 'contact' | 'social' | 'footer'
>('general');

const showSuccessToast = ref(false);
const toastMessage = ref('Seluruh konfigurasi web builder berhasil disimpan!');

// Main Form State
const form = useForm({
    settings: {
        site_name: props.settings.site_name || 'Kumpulan Wargi Sukapura (KWS)',
        site_tagline:
            props.settings.site_tagline ||
            'Portal Otoritas Resmi Silsilah Kumpulan Wargi Sukapura',
        site_slogan:
            props.settings.site_slogan ||
            'Miara Obor Silsilah Abadi — Nyegah Pareumeun Obor',
        site_established_year: props.settings.site_established_year || '1920',
        site_logo_url:
            props.settings.site_logo_url || '/images/logo-kws.png?v=3',

        hero_badge:
            props.settings.hero_badge || 'KUMPULAN WARGI SUKAPURA (1920)',
        hero_title:
            props.settings.hero_title ||
            'Menelusuri Jejak Luhur Trah Sukapura Lintas Generasi',
        hero_title_accent:
            props.settings.hero_title_accent || 'Keluarga Besar Kita',
        hero_description:
            props.settings.hero_description ||
            'Dokumentasi digital pohon silsilah keluarga, ikatan trah darah, piagam kuno, dan khazanah sejarah agung leluhur Sukapura dari masa ke masa.',
        hero_cta_primary_text:
            props.settings.hero_cta_primary_text || 'Jelajahi Pohon Silsilah',
        hero_cta_primary_url:
            props.settings.hero_cta_primary_url || '/#silsilah',
        hero_cta_secondary_text:
            props.settings.hero_cta_secondary_text || 'Buka Galeri Kenangan',
        hero_cta_secondary_url:
            props.settings.hero_cta_secondary_url || '/galeri',

        dalem_quote_sunda:
            props.settings.dalem_quote_sunda ||
            'Miara obor silsilah karuhun, raketkeun tali silaturahmi sakumna wargi dzuriah Sukapura sangkan teu pareumeun obor.',
        dalem_quote_indo:
            props.settings.dalem_quote_indo ||
            'Merawat pelita silsilah leluhur, mempererat tali silaturahmi seluruh keluarga keturunan Sukapura agar tidak pernah padam obor silsilahnya.',
        dalem_figure_name:
            props.settings.dalem_figure_name ||
            'R.N. Wirawangsa (Dalem Sawidak)',
        dalem_figure_title:
            props.settings.dalem_figure_title ||
            'Bupati Sukapura I (Muharram 1042 H / 1632 M)',

        stat_branches_count: props.settings.stat_branches_count || '14',
        stat_generations_count: props.settings.stat_generations_count || '14',
        stat_manuscripts_count: props.settings.stat_manuscripts_count || '8',
        stat_verified_wargi: props.settings.stat_verified_wargi || '1.240+',

        contact_address:
            props.settings.contact_address ||
            'Bale Kasepuhan Sukapura, Jl. Mayor Elang Subandar No. 1920, Tasikmalaya, Jawa Barat',
        contact_phone: props.settings.contact_phone || '+62 265 334 1920',
        contact_whatsapp: props.settings.contact_whatsapp || '+62 812 1920 1632',
        contact_email: props.settings.contact_email || 'sekretariat@kws.id',
        contact_working_hours:
            props.settings.contact_working_hours ||
            'Senin - Sabtu: 08.00 - 16.00 WIB',

        social_instagram:
            props.settings.social_instagram ||
            'https://instagram.com/wargisukapura',
        social_youtube:
            props.settings.social_youtube ||
            'https://youtube.com/@KumpulanWargiSukapura',
        social_facebook:
            props.settings.social_facebook ||
            'https://facebook.com/paguyubansukapura',

        footer_copyright:
            props.settings.footer_copyright ||
            '© 2026 Kumpulan Wargi Sukapura. Seluruh hak cipta dilindungi undang-undang.',
        footer_description:
            props.settings.footer_description ||
            'Lembaga wadah silaturahmi akbar dzuriah trah Kasukapuraan Priangan Timur, didirikan sejak 1920 untuk menjaga keaslian silsilah dan muruah leluhur.',
    },
});

// Quick-Edit Modal State for Click-to-Edit Elements
interface QuickEditTarget {
    key: keyof typeof form.settings;
    label: string;
    section: string;
    type: 'input' | 'textarea';
    hint?: string;
    rows?: number;
}

const activeTarget = ref<QuickEditTarget | null>(null);
const isQuickEditOpen = ref(false);

function triggerClickToEdit(target: QuickEditTarget) {
    if (!isClickToEditActive.value) return;
    activeTarget.value = target;
    isQuickEditOpen.value = true;
}

function closeQuickEdit() {
    isQuickEditOpen.value = false;
    activeTarget.value = null;
}

// Track Unsaved Edits
const unsavedChangesCount = computed(() => {
    let count = 0;
    const current = form.settings as Record<string, any>;
    const initial = props.settings as Record<string, any>;
    for (const key of Object.keys(current)) {
        if (current[key] !== (initial[key] ?? '')) {
            count++;
        }
    }
    return count;
});

function resetToDefault() {
    const initial = props.settings as Record<string, any>;
    for (const key of Object.keys(form.settings)) {
        if (key in initial) {
            (form.settings as any)[key] = initial[key];
        }
    }
    toastMessage.value = 'Perubahan editor telah dikembalikan ke kondisi awal.';
    showSuccessToast.value = true;
    setTimeout(() => {
        showSuccessToast.value = false;
    }, 3000);
}

function submit() {
    form.put(route('superadmin.cms.update'), {
        preserveScroll: true,
        onSuccess: () => {
            toastMessage.value =
                'Seluruh perubahan Web Builder berhasil disimpan dan langsung aktif di web publik!';
            showSuccessToast.value = true;
            if (isQuickEditOpen.value) {
                closeQuickEdit();
            }
            setTimeout(() => {
                showSuccessToast.value = false;
            }, 4000);
        },
    });
}
</script>

<template>
    <Head title="Live Web Builder (Click-to-Edit) - Superadmin KWS" />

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
        <!-- Global Admin Sidebar -->
        <AdminSidebar
            v-model="isMobileSidebarOpen"
            active-item="superadmin.cms.index"
        />

        <!-- Main Content Area -->
        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <!-- Global Admin Navbar -->
            <AdminNavbar
                title="Kontak & CMS (Live Web Builder)"
                subtitle="Visual Editor WordPress-Style — Pratinjau langsung, klik elemen di layar untuk mengedit teks seketika."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <!-- Main Workspace Canvas -->
            <main class="flex flex-1 flex-col p-3 sm:p-5 lg:p-6">
                <!-- Top Toolbar: Mode Switcher, Device Switcher, Save Action -->
                <div
                    class="mb-5 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-4 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <!-- Mode Switcher: Live Builder vs Standard Form -->
                    <div class="flex flex-wrap items-center gap-2">
                        <div
                            class="inline-flex rounded-2xl bg-zinc-100 p-1 dark:bg-zinc-800"
                        >
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-black transition"
                                :class="[
                                    viewMode === 'builder'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white',
                                ]"
                                @click="viewMode = 'builder'"
                            >
                                <Eye class="h-3.5 w-3.5" />
                                <span>Live Visual Builder</span>
                                <span
                                    class="rounded-full bg-white/20 px-1.5 py-0.2 text-[9px]"
                                    >Interaktif</span
                                >
                            </button>
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                                :class="[
                                    viewMode === 'form'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white',
                                ]"
                                @click="viewMode = 'form'"
                            >
                                <Sliders class="h-3.5 w-3.5" />
                                <span>Form Konfigurasi</span>
                            </button>
                        </div>

                        <!-- Device Viewport Switcher (Active in Builder Mode) -->
                        <div
                            v-if="viewMode === 'builder'"
                            class="hidden items-center rounded-2xl bg-zinc-100 p-1 dark:bg-zinc-800 md:inline-flex"
                        >
                            <button
                                type="button"
                                class="rounded-xl p-2 text-xs transition"
                                :class="[
                                    activeViewport === 'desktop'
                                        ? 'bg-white text-[#1B4D20] shadow-xs dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Desktop (100% Layar Penuh)"
                                @click="activeViewport = 'desktop'"
                            >
                                <Laptop class="h-4 w-4" />
                            </button>
                            <button
                                type="button"
                                class="rounded-xl p-2 text-xs transition"
                                :class="[
                                    activeViewport === 'tablet'
                                        ? 'bg-white text-[#1B4D20] shadow-xs dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Tablet (768px)"
                                @click="activeViewport = 'tablet'"
                            >
                                <Tablet class="h-4 w-4" />
                            </button>
                            <button
                                type="button"
                                class="rounded-xl p-2 text-xs transition"
                                :class="[
                                    activeViewport === 'mobile'
                                        ? 'bg-white text-[#1B4D20] shadow-xs dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Smartphone (390px)"
                                @click="activeViewport = 'mobile'"
                            >
                                <Smartphone class="h-4 w-4" />
                            </button>
                        </div>

                        <!-- Click-to-Edit Mode Pill Toggle -->
                        <button
                            v-if="viewMode === 'builder'"
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-2xl border px-3 py-1.5 text-xs font-bold transition"
                            :class="[
                                isClickToEditActive
                                    ? 'border-emerald-500/40 bg-emerald-50 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300'
                                    : 'border-zinc-200 bg-zinc-50 text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800',
                            ]"
                            @click="isClickToEditActive = !isClickToEditActive"
                        >
                            <span
                                class="h-2 w-2 rounded-full"
                                :class="
                                    isClickToEditActive
                                        ? 'animate-pulse bg-emerald-500'
                                        : 'bg-zinc-400'
                                "
                            />
                            <span>{{
                                isClickToEditActive
                                    ? 'Klik-untuk-Edit: Aktif'
                                    : 'Pratinjau Murni'
                            }}</span>
                        </button>
                    </div>

                    <!-- Right Actions: Unsaved Edits Counter, Reset, Save, Open Web -->
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Unsaved Badge -->
                        <span
                            v-if="unsavedChangesCount > 0"
                            class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-800 dark:bg-amber-950/70 dark:text-amber-300"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500" />
                            {{ unsavedChangesCount }} Perubahan Baru
                        </span>

                        <!-- Reset Changes -->
                        <button
                            v-if="unsavedChangesCount > 0"
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-xs font-bold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            title="Batalkan perubahan ke nilai database"
                            @click="resetToDefault"
                        >
                            <Undo2 class="h-3.5 w-3.5" />
                            <span class="hidden sm:inline">Reset</span>
                        </button>

                        <!-- Public Website -->
                        <a
                            href="/"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2 text-xs font-bold text-zinc-700 shadow-2xs transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                        >
                            <Globe class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]" />
                            <span class="hidden sm:inline">Lihat Web</span>
                            <ExternalLink class="h-3 w-3 text-zinc-400" />
                        </a>

                        <!-- Save Button -->
                        <button
                            type="button"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-[#123616] active:scale-98 disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="submit"
                        >
                            <RefreshCw
                                v-if="form.processing"
                                class="h-4 w-4 animate-spin"
                            />
                            <Save v-else class="h-4 w-4" />
                            <span>{{
                                form.processing ? 'Menyimpan...' : 'Simpan Perubahan Web'
                            }}</span>
                        </button>
                    </div>
                </div>

                <!-- Success Toast Notification -->
                <Transition
                    enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 -translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-200 ease-in"
                    leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-2"
                >
                    <div
                        v-if="showSuccessToast"
                        class="mb-4 flex items-center justify-between rounded-2xl border border-emerald-500/30 bg-emerald-50 p-4 text-xs font-bold text-emerald-800 shadow-sm dark:border-emerald-500/40 dark:bg-emerald-950/60 dark:text-emerald-300"
                    >
                        <div class="flex items-center gap-3">
                            <CheckCircle2
                                class="h-5 w-5 text-emerald-600 dark:text-emerald-400"
                            />
                            <span>{{ toastMessage }}</span>
                        </div>
                        <button
                            type="button"
                            class="rounded-lg p-1 text-emerald-600 hover:bg-emerald-100 dark:text-emerald-400 dark:hover:bg-emerald-900"
                            @click="showSuccessToast = false"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </Transition>

                <!-- ============================================================== -->
                <!-- 1. LIVE VISUAL BUILDER (CLICK-TO-EDIT INTERACTIVE CANVAS)      -->
                <!-- ============================================================== -->
                <div v-if="viewMode === 'builder'" class="space-y-4">
                    <!-- Helper Instruction Pill -->
                    <div
                        v-if="isClickToEditActive"
                        class="flex items-center justify-between rounded-2xl border border-[#F5B800]/30 bg-[#F5B800]/10 px-4 py-2.5 text-xs text-zinc-800 dark:text-zinc-200"
                    >
                        <div class="flex items-center gap-2 font-medium">
                            <Sparkles class="h-4 w-4 text-[#B48200] dark:text-[#F5B800]" />
                            <span>
                                <strong>Mode Live Click-to-Edit Aktif:</strong>
                                Arahkan kursor ke elemen mana saja yang memiliki garis putus-putus kuning, lalu <strong>klik untuk mengedit teks secara langsung</strong>.
                            </span>
                        </div>
                        <span class="hidden text-[11px] font-bold text-zinc-500 sm:inline">
                            Perubahan akan tampil seketika (live preview)
                        </span>
                    </div>

                    <!-- Outer Canvas Screen Frame -->
                    <div
                        class="flex justify-center rounded-3xl border border-zinc-200/90 bg-zinc-900/10 p-2 transition-all dark:border-zinc-800 dark:bg-black/30 sm:p-4"
                    >
                        <!-- Responsive Chassis Frame matching selected Viewport -->
                        <div
                            class="overflow-hidden bg-[#F8FAF7] text-zinc-900 shadow-2xl transition-all duration-300 dark:bg-zinc-950 dark:text-zinc-100"
                            :class="[
                                activeViewport === 'desktop'
                                    ? 'w-full rounded-2xl'
                                    : '',
                                activeViewport === 'tablet'
                                    ? 'w-[768px] rounded-[2.5rem] border-8 border-zinc-800'
                                    : '',
                                activeViewport === 'mobile'
                                    ? 'w-[390px] rounded-[3rem] border-8 border-zinc-800'
                                    : '',
                            ]"
                        >
                            <!-- Simulator Top Notch for Mobile/Tablet -->
                            <div
                                v-if="activeViewport !== 'desktop'"
                                class="flex h-6 w-full items-center justify-center bg-zinc-800"
                            >
                                <div
                                    class="h-3 w-28 rounded-full bg-zinc-900"
                                />
                            </div>

                            <!-- SIMULATED MOCK WEBSITE BODY -->
                            <div class="p-3 sm:p-5">
                                <!-- SIMULATED TOP NAVBAR -->
                                <div
                                    class="mb-4 flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white/90 px-4 py-3 shadow-xs backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/90"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <img
                                            :src="form.settings.site_logo_url"
                                            alt="Logo KWS"
                                            class="h-8 w-8 object-contain"
                                        />
                                        <div>
                                            <p
                                                class="text-xs font-black tracking-tight text-zinc-900 dark:text-white"
                                            >
                                                {{ form.settings.site_name }}
                                            </p>
                                            <!-- Editable Tagline -->
                                            <div
                                                class="group relative inline-block cursor-pointer transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                                                :class="[
                                                    isClickToEditActive
                                                        ? 'rounded border border-dashed border-[#F5B800]/50 px-1'
                                                        : '',
                                                ]"
                                                @click="
                                                    triggerClickToEdit({
                                                        key: 'site_tagline',
                                                        label: 'Tagline Situs Web',
                                                        section: 'Identitas & Header',
                                                        type: 'input',
                                                        hint: 'Sub-teks kecil di bawah logo situs.',
                                                    })
                                                "
                                            >
                                                <p
                                                    class="text-[10px] text-zinc-500 dark:text-zinc-400"
                                                >
                                                    {{ form.settings.site_tagline }}
                                                </p>
                                                <span
                                                    v-if="isClickToEditActive"
                                                    class="absolute -top-3 right-0 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                                >
                                                    Edit
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="hidden items-center gap-3 text-xs font-bold text-zinc-600 dark:text-zinc-300 md:flex"
                                    >
                                        <span class="text-[#1B4D20] dark:text-[#F5B800]"
                                            >Beranda</span
                                        >
                                        <span>Tentang Kami</span>
                                        <span>Pohon Silsilah</span>
                                        <span>Galeri</span>
                                        <span>FAQ</span>
                                    </div>
                                </div>

                                <!-- SIMULATED HERO BANNER VIEWPORT -->
                                <div
                                    class="relative overflow-hidden rounded-3xl bg-zinc-950 p-6 text-white shadow-xl sm:p-10"
                                >
                                    <!-- Ambient Video/Image Gradient Mockup -->
                                    <div
                                        class="pointer-events-none absolute inset-0 bg-radial from-emerald-900/30 via-zinc-950/80 to-zinc-950"
                                    />

                                    <div
                                        class="relative z-10 mx-auto max-w-3xl text-center"
                                    >
                                        <!-- 1. EDITABLE: HERO BADGE -->
                                        <div
                                            class="group relative mx-auto mb-4 inline-block cursor-pointer transition"
                                            :class="[
                                                isClickToEditActive
                                                    ? 'rounded-full border-2 border-dashed border-[#F5B800] hover:bg-[#F5B800]/15'
                                                    : '',
                                            ]"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'hero_badge',
                                                    label: 'Lencana / Badge Hero',
                                                    section: 'Hero Banner',
                                                    type: 'input',
                                                    hint: 'Teks lencana kecil di paling atas judul.',
                                                })
                                            "
                                        >
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20]/90 px-3.5 py-1 text-[11px] font-black uppercase tracking-wider text-[#F5B800] shadow-sm"
                                            >
                                                <Crown class="h-3 w-3" />
                                                {{ form.settings.hero_badge }}
                                            </span>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                                            >
                                                <Pencil class="h-2.5 w-2.5" />
                                                Edit Badge
                                            </span>
                                        </div>

                                        <!-- 2. EDITABLE: HERO TITLE & ACCENT -->
                                        <div
                                            class="group relative mx-auto mb-4 cursor-pointer transition"
                                            :class="[
                                                isClickToEditActive
                                                    ? 'rounded-2xl border-2 border-dashed border-[#F5B800] p-2 hover:bg-[#F5B800]/10'
                                                    : '',
                                            ]"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'hero_title',
                                                    label: 'Judul Utama Hero Banner',
                                                    section: 'Hero Banner',
                                                    type: 'textarea',
                                                    rows: 2,
                                                    hint: 'Headline besar display pembuka website.',
                                                })
                                            "
                                        >
                                            <h1
                                                class="text-2xl font-black leading-tight tracking-tight text-white drop-shadow-md sm:text-4xl"
                                            >
                                                {{ form.settings.hero_title }}
                                                <span
                                                    class="ml-1 bg-gradient-to-r from-[#F5B800] via-yellow-300 to-amber-200 bg-clip-text text-transparent underline decoration-[#F5B800]/80 decoration-wavy"
                                                >
                                                    {{ form.settings.hero_title_accent }}
                                                </span>
                                            </h1>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                                            >
                                                <Pencil class="h-2.5 w-2.5" />
                                                Klik Edit Judul
                                            </span>
                                        </div>

                                        <!-- 3. EDITABLE: HERO DESCRIPTION -->
                                        <div
                                            class="group relative mx-auto mb-6 max-w-2xl cursor-pointer transition"
                                            :class="[
                                                isClickToEditActive
                                                    ? 'rounded-xl border-2 border-dashed border-[#F5B800] p-2 hover:bg-[#F5B800]/10'
                                                    : '',
                                            ]"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'hero_description',
                                                    label: 'Deskripsi Hero Banner',
                                                    section: 'Hero Banner',
                                                    type: 'textarea',
                                                    rows: 3,
                                                    hint: 'Paragraf pengantar di bawah judul hero.',
                                                })
                                            "
                                        >
                                            <p
                                                class="text-xs leading-relaxed text-zinc-300 sm:text-sm"
                                            >
                                                {{ form.settings.hero_description }}
                                            </p>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                                            >
                                                <Pencil class="h-2.5 w-2.5" />
                                                Edit Deskripsi
                                            </span>
                                        </div>

                                        <!-- 4. EDITABLE: CTA BUTTONS -->
                                        <div
                                            class="flex flex-wrap items-center justify-center gap-3"
                                        >
                                            <div
                                                class="group relative inline-block cursor-pointer"
                                                :class="[
                                                    isClickToEditActive
                                                        ? 'rounded-full border-2 border-dashed border-[#F5B800]'
                                                        : '',
                                                ]"
                                                @click="
                                                    triggerClickToEdit({
                                                        key: 'hero_cta_primary_text',
                                                        label: 'Teks Tombol Utama',
                                                        section: 'Hero Banner',
                                                        type: 'input',
                                                        hint: 'Teks label tombol aksi utama di hero.',
                                                    })
                                                "
                                            >
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#F5B800] px-4 py-2 text-xs font-black text-[#1B4D20] shadow-md"
                                                >
                                                    {{ form.settings.hero_cta_primary_text }}
                                                    <ArrowRight class="h-3.5 w-3.5" />
                                                </span>
                                                <span
                                                    v-if="isClickToEditActive"
                                                    class="absolute -top-3 -right-2 z-20 hidden rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8px] font-bold text-white group-hover:inline-block"
                                                >
                                                    Edit
                                                </span>
                                            </div>

                                            <div
                                                class="group relative inline-block cursor-pointer"
                                                :class="[
                                                    isClickToEditActive
                                                        ? 'rounded-full border-2 border-dashed border-white/60'
                                                        : '',
                                                ]"
                                                @click="
                                                    triggerClickToEdit({
                                                        key: 'hero_cta_secondary_text',
                                                        label: 'Teks Tombol Sekunder',
                                                        section: 'Hero Banner',
                                                        type: 'input',
                                                        hint: 'Teks label tombol kedua.',
                                                    })
                                                "
                                            >
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/80 px-4 py-2 text-xs font-bold text-white shadow-sm"
                                                >
                                                    {{ form.settings.hero_cta_secondary_text }}
                                                    <ArrowUpRight class="h-3.5 w-3.5 text-[#F5B800]" />
                                                </span>
                                                <span
                                                    v-if="isClickToEditActive"
                                                    class="absolute -top-3 -right-2 z-20 hidden rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8px] font-bold text-white group-hover:inline-block"
                                                >
                                                    Edit
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SIMULATED DALEM SAWIDAK HISTORICAL QUOTE CARD -->
                                <div
                                    class="my-5 rounded-3xl border border-amber-300/60 bg-gradient-to-br from-amber-50 via-white to-amber-50/50 p-5 shadow-sm dark:border-amber-700/40 dark:from-zinc-900 dark:via-zinc-900/90 dark:to-amber-950/20 sm:p-7"
                                >
                                    <div
                                        class="flex items-center gap-2 text-xs font-black uppercase tracking-wider text-[#B48200] dark:text-[#F5B800]"
                                    >
                                        <Sparkles class="h-4 w-4" />
                                        <span>Falsafah & Amanat Karuhun Sukapura</span>
                                    </div>

                                    <!-- 5. EDITABLE: KUTIPAN SUNDA -->
                                    <div
                                        class="group relative my-3 cursor-pointer"
                                        :class="[
                                            isClickToEditActive
                                                ? 'rounded-xl border-2 border-dashed border-[#F5B800] p-2 hover:bg-[#F5B800]/10'
                                                : '',
                                        ]"
                                        @click="
                                            triggerClickToEdit({
                                                key: 'dalem_quote_sunda',
                                                label: 'Kutipan Basa Sunda Dalem Sawidak',
                                                section: 'Amanat Karuhun',
                                                type: 'textarea',
                                                rows: 3,
                                                hint: 'Teks pepatah asli dalam Basa Sunda.',
                                            })
                                        "
                                    >
                                        <blockquote
                                            class="text-sm font-extrabold italic text-zinc-900 dark:text-white sm:text-base"
                                        >
                                            "{{ form.settings.dalem_quote_sunda }}"
                                        </blockquote>
                                        <span
                                            v-if="isClickToEditActive"
                                            class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                                        >
                                            <Pencil class="h-2.5 w-2.5" />
                                            Edit Kutipan Sunda
                                        </span>
                                    </div>

                                    <!-- 6. EDITABLE: TERJEMAHAN INDONESIA -->
                                    <div
                                        class="group relative mb-4 cursor-pointer"
                                        :class="[
                                            isClickToEditActive
                                                ? 'rounded-xl border border-dashed border-[#F5B800]/60 p-2 hover:bg-[#F5B800]/10'
                                                : '',
                                        ]"
                                        @click="
                                            triggerClickToEdit({
                                                key: 'dalem_quote_indo',
                                                label: 'Terjemahan Bahasa Indonesia',
                                                section: 'Amanat Karuhun',
                                                type: 'textarea',
                                                rows: 2,
                                                hint: 'Makna kutipan dalam Bahasa Indonesia.',
                                            })
                                        "
                                    >
                                        <p
                                            class="text-xs text-zinc-600 dark:text-zinc-300 sm:text-sm"
                                        >
                                            Makna: "{{ form.settings.dalem_quote_indo }}"
                                        </p>
                                        <span
                                            v-if="isClickToEditActive"
                                            class="absolute -top-3 -right-2 z-20 hidden rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8px] font-bold text-white group-hover:inline-block"
                                        >
                                            Edit Makna
                                        </span>
                                    </div>

                                    <!-- 7. EDITABLE: TOKOH & TAHUN -->
                                    <div class="flex items-center justify-between border-t border-amber-200/60 pt-3 dark:border-zinc-800">
                                        <div
                                            class="group relative cursor-pointer"
                                            :class="[
                                                isClickToEditActive
                                                    ? 'rounded border border-dashed border-[#F5B800] px-2 py-1'
                                                    : '',
                                            ]"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'dalem_figure_name',
                                                    label: 'Nama Tokoh Karuhun',
                                                    section: 'Amanat Karuhun',
                                                    type: 'input',
                                                    hint: 'Nama tokoh pengucap amanat.',
                                                })
                                            "
                                        >
                                            <p
                                                class="text-xs font-black text-zinc-900 dark:text-white"
                                            >
                                                {{ form.settings.dalem_figure_name }}
                                            </p>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-3 right-0 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                            >
                                                Edit
                                            </span>
                                        </div>

                                        <div
                                            class="group relative cursor-pointer"
                                            :class="[
                                                isClickToEditActive
                                                    ? 'rounded border border-dashed border-[#F5B800] px-2 py-1'
                                                    : '',
                                            ]"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'dalem_figure_title',
                                                    label: 'Gelar & Tahun Sejarah',
                                                    section: 'Amanat Karuhun',
                                                    type: 'input',
                                                    hint: 'Gelar jabatan atau tahun peristiwa.',
                                                })
                                            "
                                        >
                                            <p
                                                class="text-[11px] font-semibold text-zinc-500 dark:text-zinc-400"
                                            >
                                                {{ form.settings.dalem_figure_title }}
                                            </p>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-3 right-0 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                            >
                                                Edit
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- SIMULATED 4 STATS CARDS -->
                                <div class="my-5 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                                    <!-- Stat 1: Generasi -->
                                    <div
                                        class="group relative cursor-pointer rounded-2xl border border-zinc-200/90 bg-white p-4 text-center shadow-xs transition hover:border-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-900"
                                        :class="[
                                            isClickToEditActive
                                                ? 'border-dashed border-[#F5B800] hover:bg-[#F5B800]/10'
                                                : '',
                                        ]"
                                        @click="
                                            triggerClickToEdit({
                                                key: 'stat_generations_count',
                                                label: 'Jumlah Generasi Trah',
                                                section: 'Statistik',
                                                type: 'input',
                                                hint: 'Contoh: 14',
                                            })
                                        "
                                    >
                                        <p
                                            class="text-xl font-black text-[#1B4D20] dark:text-[#F5B800]"
                                        >
                                            {{ form.settings.stat_generations_count }}+
                                        </p>
                                        <p class="text-[11px] font-bold text-zinc-600 dark:text-zinc-400">
                                            Generasi Trah
                                        </p>
                                        <span
                                            v-if="isClickToEditActive"
                                            class="absolute -top-2 right-2 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                        >
                                            Edit
                                        </span>
                                    </div>

                                    <!-- Stat 2: Dzuriah Terverifikasi -->
                                    <div
                                        class="group relative cursor-pointer rounded-2xl border border-zinc-200/90 bg-white p-4 text-center shadow-xs transition hover:border-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-900"
                                        :class="[
                                            isClickToEditActive
                                                ? 'border-dashed border-[#F5B800] hover:bg-[#F5B800]/10'
                                                : '',
                                        ]"
                                        @click="
                                            triggerClickToEdit({
                                                key: 'stat_verified_wargi',
                                                label: 'Jumlah Wargi Terverifikasi',
                                                section: 'Statistik',
                                                type: 'input',
                                                hint: 'Contoh: 1.240+ atau 3.500+',
                                            })
                                        "
                                    >
                                        <p
                                            class="text-xl font-black text-[#1B4D20] dark:text-[#F5B800]"
                                        >
                                            {{ form.settings.stat_verified_wargi }}
                                        </p>
                                        <p class="text-[11px] font-bold text-zinc-600 dark:text-zinc-400">
                                            Dzuriah Terverifikasi
                                        </p>
                                        <span
                                            v-if="isClickToEditActive"
                                            class="absolute -top-2 right-2 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                        >
                                            Edit
                                        </span>
                                    </div>

                                    <!-- Stat 3: Cabang Trah -->
                                    <div
                                        class="group relative cursor-pointer rounded-2xl border border-zinc-200/90 bg-white p-4 text-center shadow-xs transition hover:border-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-900"
                                        :class="[
                                            isClickToEditActive
                                                ? 'border-dashed border-[#F5B800] hover:bg-[#F5B800]/10'
                                                : '',
                                        ]"
                                        @click="
                                            triggerClickToEdit({
                                                key: 'stat_branches_count',
                                                label: 'Jumlah Cabang Trah Wargi',
                                                section: 'Statistik',
                                                type: 'input',
                                                hint: 'Contoh: 14',
                                            })
                                        "
                                    >
                                        <p
                                            class="text-xl font-black text-[#1B4D20] dark:text-[#F5B800]"
                                        >
                                            {{ form.settings.stat_branches_count }}
                                        </p>
                                        <p class="text-[11px] font-bold text-zinc-600 dark:text-zinc-400">
                                            Cabang Trah
                                        </p>
                                        <span
                                            v-if="isClickToEditActive"
                                            class="absolute -top-2 right-2 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                        >
                                            Edit
                                        </span>
                                    </div>

                                    <!-- Stat 4: Manuskrip & Piagam -->
                                    <div
                                        class="group relative cursor-pointer rounded-2xl border border-zinc-200/90 bg-white p-4 text-center shadow-xs transition hover:border-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-900"
                                        :class="[
                                            isClickToEditActive
                                                ? 'border-dashed border-[#F5B800] hover:bg-[#F5B800]/10'
                                                : '',
                                        ]"
                                        @click="
                                            triggerClickToEdit({
                                                key: 'stat_manuscripts_count',
                                                label: 'Jumlah Piagam & Manuskrip Kuno',
                                                section: 'Statistik',
                                                type: 'input',
                                                hint: 'Contoh: 8 atau 24',
                                            })
                                        "
                                    >
                                        <p
                                            class="text-xl font-black text-[#1B4D20] dark:text-[#F5B800]"
                                        >
                                            {{ form.settings.stat_manuscripts_count }}
                                        </p>
                                        <p class="text-[11px] font-bold text-zinc-600 dark:text-zinc-400">
                                            Naskah & Piagam
                                        </p>
                                        <span
                                            v-if="isClickToEditActive"
                                            class="absolute -top-2 right-2 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                        >
                                            Edit
                                        </span>
                                    </div>
                                </div>

                                <!-- SIMULATED KONTAK & FOOTER BAR -->
                                <div
                                    class="my-5 rounded-3xl border border-zinc-200/90 bg-white p-5 shadow-xs dark:border-zinc-800 dark:bg-zinc-900"
                                >
                                    <h3
                                        class="text-xs font-black uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                    >
                                        Bale Kasepuhan & Sekretariat KWS
                                    </h3>

                                    <div class="mt-3 grid gap-3 sm:grid-cols-3">
                                        <!-- Alamat -->
                                        <div
                                            class="group relative cursor-pointer rounded-xl border border-dashed border-zinc-300 p-2.5 transition hover:border-[#F5B800] dark:border-zinc-700"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'contact_address',
                                                    label: 'Alamat Sekretariat Bale Kasepuhan',
                                                    section: 'Kontak',
                                                    type: 'textarea',
                                                    rows: 2,
                                                })
                                            "
                                        >
                                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase text-zinc-400">
                                                <MapPin class="h-3 w-3" />
                                                Alamat
                                            </p>
                                            <p class="mt-1 text-xs text-zinc-700 dark:text-zinc-300">
                                                {{ form.settings.contact_address }}
                                            </p>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-2 right-2 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                            >
                                                Edit
                                            </span>
                                        </div>

                                        <!-- Telepon & WhatsApp -->
                                        <div
                                            class="group relative cursor-pointer rounded-xl border border-dashed border-zinc-300 p-2.5 transition hover:border-[#F5B800] dark:border-zinc-700"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'contact_phone',
                                                    label: 'Telepon Resmi',
                                                    section: 'Kontak',
                                                    type: 'input',
                                                })
                                            "
                                        >
                                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase text-zinc-400">
                                                <Phone class="h-3 w-3" />
                                                Telepon & WhatsApp
                                            </p>
                                            <p class="mt-1 text-xs text-zinc-700 dark:text-zinc-300">
                                                {{ form.settings.contact_phone }} / {{ form.settings.contact_whatsapp }}
                                            </p>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-2 right-2 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                            >
                                                Edit
                                            </span>
                                        </div>

                                        <!-- Surel Email -->
                                        <div
                                            class="group relative cursor-pointer rounded-xl border border-dashed border-zinc-300 p-2.5 transition hover:border-[#F5B800] dark:border-zinc-700"
                                            @click="
                                                triggerClickToEdit({
                                                    key: 'contact_email',
                                                    label: 'Surel / Email Resmi',
                                                    section: 'Kontak',
                                                    type: 'input',
                                                })
                                            "
                                        >
                                            <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase text-zinc-400">
                                                <Mail class="h-3 w-3" />
                                                Email
                                            </p>
                                            <p class="mt-1 text-xs text-zinc-700 dark:text-zinc-300">
                                                {{ form.settings.contact_email }}
                                            </p>
                                            <span
                                                v-if="isClickToEditActive"
                                                class="absolute -top-2 right-2 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                            >
                                                Edit
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- SIMULATED FOOTER COPYRIGHT -->
                                <div
                                    class="group relative cursor-pointer rounded-2xl border border-dashed border-zinc-300 bg-zinc-100 p-3 text-center text-xs text-zinc-500 transition hover:border-[#F5B800] dark:border-zinc-800 dark:bg-zinc-900/60 dark:text-zinc-400"
                                    @click="
                                        triggerClickToEdit({
                                            key: 'footer_copyright',
                                            label: 'Teks Hak Cipta (Footer Copyright)',
                                            section: 'Footer & Legal',
                                            type: 'input',
                                        })
                                    "
                                >
                                    <p>{{ form.settings.footer_copyright }}</p>
                                    <span
                                        v-if="isClickToEditActive"
                                        class="absolute -top-2 right-3 hidden rounded bg-[#F5B800] px-1 py-0.2 text-[8px] font-bold text-[#1B4D20] group-hover:inline-block"
                                    >
                                        Edit Copyright
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- 2. CLASSIC FORM MODE (TABBED SETTINGS)                         -->
                <!-- ============================================================== -->
                <div v-else class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    <!-- Left Tab Navigation (3 Cols) -->
                    <div class="space-y-1.5 lg:col-span-3">
                        <div
                            class="rounded-2xl border border-zinc-200/90 bg-white p-2 shadow-xs dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <p
                                class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                            >
                                Modul Pengaturan Situs
                            </p>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'general'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'general'"
                            >
                                <LayoutTemplate class="h-4 w-4" />
                                <span>1. Identitas & Slogan</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'hero'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'hero'"
                            >
                                <Sparkles class="h-4 w-4" />
                                <span>2. Hero Banner & CTA</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'dalem'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'dalem'"
                            >
                                <Crown class="h-4 w-4" />
                                <span>3. Kutipan Dalem Sawidak</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'stats'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'stats'"
                            >
                                <Users class="h-4 w-4" />
                                <span>4. Statistik Silsilah</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'contact'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'contact'"
                            >
                                <Phone class="h-4 w-4" />
                                <span>5. Kontak & Sekretariat</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'social'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'social'"
                            >
                                <Share2 class="h-4 w-4" />
                                <span>6. Media Sosial</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'footer'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'footer'"
                            >
                                <Info class="h-4 w-4" />
                                <span>7. Footer & Hak Cipta</span>
                            </button>
                        </div>
                    </div>

                    <!-- Right Form Fields (9 Cols) -->
                    <div class="lg:col-span-9">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- TAB 1: IDENTITAS & SLOGAN -->
                            <div
                                v-show="activeTab === 'general'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Identitas Pokok & Slogan Resmi Paguyuban
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Pengaturan nama lembaga, moto abadi, dan tahun pendirian.
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Nama Situs / Organisasi
                                            </label>
                                            <input
                                                v-model="form.settings.site_name"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Tahun Pendirian Resmi
                                            </label>
                                            <input
                                                v-model="form.settings.site_established_year"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Tagline Portal Otoritas
                                        </label>
                                        <input
                                            v-model="form.settings.site_tagline"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Slogan Filosofis Sukapura
                                        </label>
                                        <input
                                            v-model="form.settings.site_slogan"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 2: HERO BANNER -->
                            <div
                                v-show="activeTab === 'hero'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Hero Banner & Panggilan Aksi (CTA)
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Teks pembuka beranda, lencana atas, dan tombol arah navigasi pengunjung.
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Lencana Atas (Hero Badge)
                                        </label>
                                        <input
                                            v-model="form.settings.hero_badge"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Judul Utama Hero (Baris 1)
                                            </label>
                                            <input
                                                v-model="form.settings.hero_title"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Kata Aksen Kuning Emas
                                            </label>
                                            <input
                                                v-model="form.settings.hero_title_accent"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Deskripsi Penjelasan Hero
                                        </label>
                                        <textarea
                                            v-model="form.settings.hero_description"
                                            rows="3"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Teks Tombol Utama
                                            </label>
                                            <input
                                                v-model="form.settings.hero_cta_primary_text"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Teks Tombol Sekunder
                                            </label>
                                            <input
                                                v-model="form.settings.hero_cta_secondary_text"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 3: KUTIPAN DALEM SAWIDAK -->
                            <div
                                v-show="activeTab === 'dalem'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Kutipan Karuhun Dalem Sawidak
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Amanat luhur pendiri Kadipaten Sukapura Raden Tumenggung Wiradadaha I (1632 M).
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Kutipan Basa Sunda Asli
                                        </label>
                                        <textarea
                                            v-model="form.settings.dalem_quote_sunda"
                                            rows="3"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Terjemahan Bahasa Indonesia
                                        </label>
                                        <textarea
                                            v-model="form.settings.dalem_quote_indo"
                                            rows="3"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Nama Tokoh Karuhun
                                            </label>
                                            <input
                                                v-model="form.settings.dalem_figure_name"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Gelar & Tahun Jabatan
                                            </label>
                                            <input
                                                v-model="form.settings.dalem_figure_title"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 4: STATISTIK -->
                            <div
                                v-show="activeTab === 'stats'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Statistik & Angka Kunci Kasukapuraan
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Data angka yang ditampilkan di kartu sorotan halaman beranda publik.
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Jumlah Generasi Trah
                                        </label>
                                        <input
                                            v-model="form.settings.stat_generations_count"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Jumlah Dzuriah Terverifikasi
                                        </label>
                                        <input
                                            v-model="form.settings.stat_verified_wargi"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Jumlah Cabang Trah Wargi
                                        </label>
                                        <input
                                            v-model="form.settings.stat_branches_count"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Jumlah Piagam & Manuskrip Kuno
                                        </label>
                                        <input
                                            v-model="form.settings.stat_manuscripts_count"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 5: KONTAK -->
                            <div
                                v-show="activeTab === 'contact'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Kontak & Alamat Sekretariat Bale Kasepuhan
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Pusat informasi dan kanal komunikasi resmi bagi seluruh dzuriah wargi Sukapura.
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Alamat Lengkap Sekretariat
                                        </label>
                                        <textarea
                                            v-model="form.settings.contact_address"
                                            rows="2"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Telepon Kantor
                                            </label>
                                            <input
                                                v-model="form.settings.contact_phone"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                WhatsApp Layanan Wargi
                                            </label>
                                            <input
                                                v-model="form.settings.contact_whatsapp"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Surel (Email) Resmi
                                            </label>
                                            <input
                                                v-model="form.settings.contact_email"
                                                type="email"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Jam Pelayanan Sekretariat
                                            </label>
                                            <input
                                                v-model="form.settings.contact_working_hours"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 6: MEDIA SOSIAL -->
                            <div
                                v-show="activeTab === 'social'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Media Sosial Resmi Paguyuban
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Tautan akun resmi KWS untuk disematkan pada navigasi dan footer publik.
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Instagram URL
                                        </label>
                                        <input
                                            v-model="form.settings.social_instagram"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            YouTube Channel URL
                                        </label>
                                        <input
                                            v-model="form.settings.social_youtube"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Facebook Group / Page URL
                                        </label>
                                        <input
                                            v-model="form.settings.social_facebook"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 7: FOOTER -->
                            <div
                                v-show="activeTab === 'footer'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Footer & Pernyataan Hak Cipta
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Pengaturan teks legalitas dan ringkasan lembaga di dasar halaman.
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Teks Hak Cipta (Copyright)
                                        </label>
                                        <input
                                            v-model="form.settings.footer_copyright"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Deskripsi Ringkas Footer
                                        </label>
                                        <textarea
                                            v-model="form.settings.footer_description"
                                            rows="3"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Sticky Save Action Footer Bar -->
                            <div
                                class="flex items-center justify-between rounded-2xl border border-zinc-200/80 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-900/60"
                            >
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                    Klik tombol simpan untuk menyinkronkan seluruh perubahan ke web publik.
                                </p>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#123616] active:scale-98 disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                                >
                                    <RefreshCw
                                        v-if="form.processing"
                                        class="h-4 w-4 animate-spin"
                                    />
                                    <Save v-else class="h-4 w-4" />
                                    <span>{{
                                        form.processing ? 'Menyimpan...' : 'Simpan Perubahan Web'
                                    }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>

            <!-- Global Admin Footer -->
            <AdminFooter class="mt-auto" />
        </div>

        <!-- ============================================================== -->
        <!-- QUICK-EDIT FLOATING MODAL DIALOG (REAL-TIME LIVE BINDING)      -->
        <!-- ============================================================== -->
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-95"
        >
            <div
                v-if="isQuickEditOpen && activeTarget"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
                @click.self="closeQuickEdit"
            >
                <div
                    class="w-full max-w-lg overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition-all dark:border-zinc-700 dark:bg-zinc-900"
                >
                    <!-- Modal Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 px-6 py-4 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F5B800]/20 text-[#B48200] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Pencil class="h-4 w-4" />
                            </div>
                            <div>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                >
                                    {{ activeTarget.section }}
                                </span>
                                <h3
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    {{ activeTarget.label }}
                                </h3>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            @click="closeQuickEdit"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <!-- Modal Body: Direct Two-Way Bound Input -->
                    <div class="p-6 space-y-4">
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Edit Nilai Konten:
                            </label>

                            <!-- Multi-line Textarea -->
                            <textarea
                                v-if="activeTarget.type === 'textarea'"
                                v-model="form.settings[activeTarget.key]"
                                :rows="activeTarget.rows || 3"
                                class="mt-2 w-full rounded-2xl border border-zinc-300 bg-zinc-50 p-3.5 text-sm font-medium text-zinc-900 shadow-inner transition focus:border-[#1B4D20] focus:bg-white focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                placeholder="Ketik teks baru di sini..."
                            />

                            <!-- Single-line Text Input -->
                            <input
                                v-else
                                v-model="form.settings[activeTarget.key]"
                                type="text"
                                class="mt-2 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-3 text-sm font-medium text-zinc-900 shadow-inner transition focus:border-[#1B4D20] focus:bg-white focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                placeholder="Ketik teks baru di sini..."
                            />

                            <p
                                v-if="activeTarget.hint"
                                class="mt-2 text-[11px] text-zinc-500 dark:text-zinc-400"
                            >
                                💡 {{ activeTarget.hint }}
                            </p>
                        </div>

                        <!-- Live Typing Sync Notice -->
                        <div
                            class="flex items-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-[11px] font-semibold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                        >
                            <Sparkles class="h-3.5 w-3.5 text-emerald-600" />
                            <span>
                                Teks di live preview berubah secara otomatis saat Anda mengetik.
                            </span>
                        </div>
                    </div>

                    <!-- Modal Actions Footer -->
                    <div
                        class="flex items-center justify-between border-t border-zinc-100 bg-zinc-50/80 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-900/60"
                    >
                        <button
                            type="button"
                            class="rounded-xl px-4 py-2 text-xs font-bold text-zinc-600 transition hover:bg-zinc-200 dark:text-zinc-400 dark:hover:bg-zinc-800"
                            @click="closeQuickEdit"
                        >
                            Tutup & Terapkan
                        </button>

                        <button
                            type="button"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-black text-white shadow-xs transition hover:bg-[#123616] active:scale-98 disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950"
                            @click="submit"
                        >
                            <Save class="h-3.5 w-3.5" />
                            <span>Simpan ke Database</span>
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </div>
</template>
