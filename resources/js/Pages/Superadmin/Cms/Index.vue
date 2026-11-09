<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Crown,
    ExternalLink,
    Eye,
    Globe,
    HelpCircle,
    Info,
    LayoutTemplate,
    MapPin,
    MessageSquare,
    Phone,
    RefreshCw,
    Save,
    Share2,
    Sliders,
    Sparkles,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    settings: Record<string, any>;
}>();

const isMobileSidebarOpen = ref(false);
const activeTab = ref<
    'general' | 'hero' | 'dalem' | 'stats' | 'contact' | 'social' | 'footer'
>('general');
const showSuccessToast = ref(false);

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
            props.settings.dalem_figure_name || 'R.N. Wirawangsa (Dalem Sawidak)',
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

function submit() {
    form.put(route('superadmin.cms.update'), {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessToast.value = true;
            setTimeout(() => {
                showSuccessToast.value = false;
            }, 4000);
        },
    });
}
</script>

<template>
    <Head title="Web Builder & Pengaturan Konten - Superadmin KWS" />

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
        <AdminSidebar v-model="isMobileSidebarOpen" active-item="superadmin.cms.index" />

        <!-- Main Content Area -->
        <div class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64">
            <!-- Global Admin Navbar -->
            <AdminNavbar
                title="Kontak & CMS (Web Builder)"
                subtitle="Editor konten visual dinamis — ubah identitas, hero banner, teks kutipan, kontak, dan footer situs publik."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <!-- Main Workspace Canvas -->
            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar Bar -->
                <div
                    class="mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1B4D20] text-[#F5B800] shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Sliders class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-lg font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Web Builder WordPress-Style
                                </h1>
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    Mode Editor Aktif
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Setiap perubahan yang disimpan langsung memperbarui tampilan situs publik.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a
                            href="/"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-bold text-zinc-700 shadow-2xs transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                        >
                            <Eye class="h-4 w-4 text-emerald-600 dark:text-emerald-400" />
                            <span>Lihat Web Publik</span>
                            <ExternalLink class="h-3 w-3 text-zinc-400" />
                        </a>

                        <button
                            type="button"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-[#123616] active:scale-98 disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="submit"
                        >
                            <RefreshCw
                                v-if="form.processing"
                                class="h-4 w-4 animate-spin"
                            />
                            <Save v-else class="h-4 w-4" />
                            <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan Web' }}</span>
                        </button>
                    </div>
                </div>

                <!-- Success Toast Floating Banner -->
                <div
                    v-if="showSuccessToast"
                    class="mb-6 flex items-center justify-between rounded-2xl border border-emerald-500/30 bg-emerald-50 p-4 text-xs font-bold text-emerald-800 shadow-sm dark:border-emerald-500/40 dark:bg-emerald-950/60 dark:text-emerald-300"
                >
                    <div class="flex items-center gap-3">
                        <CheckCircle2 class="h-5 w-5 text-emerald-600 dark:text-emerald-400" />
                        <span>Seluruh konfigurasi web builder berhasil disimpan dan diterapkan ke situs publik!</span>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1 text-emerald-600 hover:bg-emerald-100 dark:text-emerald-400 dark:hover:bg-emerald-900"
                        @click="showSuccessToast = false"
                    >
                        Tutup
                    </button>
                </div>

                <!-- Editor Grid: Navigation Tabs on Left, Field Editor in Center, Live Preview on Right -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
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
                                <Globe class="h-4 w-4" />
                                <span>Identitas & Slogan</span>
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
                                <LayoutTemplate class="h-4 w-4" />
                                <span>Hero Banner & CTA</span>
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
                                <span>Kutipan Dalem Sawidak</span>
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
                                <Sparkles class="h-4 w-4" />
                                <span>Statistik Portal</span>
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
                                <span>Kontak & Sekretariat</span>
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
                                <span>Media Sosial Resmi</span>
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
                                <MessageSquare class="h-4 w-4" />
                                <span>Footer & Hak Cipta</span>
                            </button>
                        </div>
                    </div>

                    <!-- Center & Right: Form Editor Workspace (9 Cols) -->
                    <div class="lg:col-span-9">
                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- TAB 1: IDENTITAS & BRANDING -->
                            <div
                                v-show="activeTab === 'general'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Identitas & Branding Utama
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Pengaturan nama lembaga, semboyan, tahun berdiri, dan logo resmi.
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Nama Lembaga / Situs
                                        </label>
                                        <input
                                            v-model="form.settings.site_name"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Tagline / Subjudul Resmi
                                        </label>
                                        <input
                                            v-model="form.settings.site_tagline"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Semboyan / Falsafah Utama Sukapura
                                        </label>
                                        <input
                                            v-model="form.settings.site_slogan"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Tahun Pendirian Paguyuban
                                        </label>
                                        <input
                                            v-model="form.settings.site_established_year"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            URL Gambar Logo
                                        </label>
                                        <input
                                            v-model="form.settings.site_logo_url"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 2: HERO BANNER & CTA -->
                            <div
                                v-show="activeTab === 'hero'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Hero Banner & Panggilan Aksi (CTA)
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Teks yang tampil paling awal saat pengunjung membuka beranda portal KWS.
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Teks Badge Atas
                                        </label>
                                        <input
                                            v-model="form.settings.hero_badge"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Judul Utama Hero
                                        </label>
                                        <input
                                            v-model="form.settings.hero_title"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Deskripsi Penjelas Hero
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
                                                Tombol Utama: Label
                                            </label>
                                            <input
                                                v-model="form.settings.hero_cta_primary_text"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Tombol Utama: Target URL
                                            </label>
                                            <input
                                                v-model="form.settings.hero_cta_primary_url"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Tombol Kedua: Label
                                            </label>
                                            <input
                                                v-model="form.settings.hero_cta_secondary_text"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Tombol Kedua: Target URL
                                            </label>
                                            <input
                                                v-model="form.settings.hero_cta_secondary_url"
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
                                        Banner Sejarah & Falsafah Dalem Sawidak
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Petuah leluhur pendiri Sukapura yang ditampilkan pada bagian tengah beranda.
                                    </p>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Kutipan Basa Sunda
                                        </label>
                                        <textarea
                                            v-model="form.settings.dalem_quote_sunda"
                                            rows="2"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Terjemahan Bahasa Indonesia
                                        </label>
                                        <textarea
                                            v-model="form.settings.dalem_quote_indo"
                                            rows="2"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Nama Tokoh
                                            </label>
                                            <input
                                                v-model="form.settings.dalem_figure_name"
                                                type="text"
                                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                                Gelar & Jabatan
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

                            <!-- TAB 4: STATISTIK PORTAL -->
                            <div
                                v-show="activeTab === 'stats'"
                                class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 space-y-5"
                            >
                                <div class="border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                    <h2 class="text-sm font-black text-zinc-900 dark:text-white">
                                        Angka Statistik Portal Silsilah
                                    </h2>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        Pencapaian dan data ringkas yang ditampilkan di kartu sorotan publik.
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Jumlah Cabang Trah
                                        </label>
                                        <input
                                            v-model="form.settings.stat_branches_count"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Jumlah Generasi Tercatat
                                        </label>
                                        <input
                                            v-model="form.settings.stat_generations_count"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Jumlah Naskah Kuno
                                        </label>
                                        <input
                                            v-model="form.settings.stat_manuscripts_count"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                            Estimasi Wargi Terverifikasi
                                        </label>
                                        <input
                                            v-model="form.settings.stat_verified_wargi"
                                            type="text"
                                            class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 shadow-2xs focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- TAB 5: KONTAK & SEKRETARIAT -->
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

                            <!-- TAB 7: FOOTER & HAK CIPTA -->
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
                                    <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan Web' }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>

            <!-- Global Admin Footer -->
            <AdminFooter class="mt-auto" />
        </div>
    </div>
</template>
