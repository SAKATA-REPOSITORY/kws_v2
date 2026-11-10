<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, useForm } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Clock,
    ExternalLink,
    Info,
    Landmark,
    Plus,
    RefreshCw,
    Save,
    Sparkles,
    Trash2,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    timeline: Array<{ year: string; title: string; desc: string }>;
    karuhunSites: Array<{ title: string; location: string; desc: string }>;
    culturalValues: Array<{ title: string; desc: string }>;
}>();

const isMobileSidebarOpen = ref(false);
const showSuccessToast = ref(false);
const activeTab = ref<'timeline' | 'sites' | 'values'>('timeline');

const form = useForm({
    about_history_timeline: props.timeline.length
        ? [...props.timeline]
        : [
              {
                  year: '1632 M (1042 H)',
                  title: 'Pengukuhan Kadipaten Sukapura',
                  desc: 'Sultan Agung Mataram menganugerahkan piagam pengukuhan kepada R.N. Wirawangsa.',
              },
          ],
    about_karuhun_sites: props.karuhunSites.length
        ? [...props.karuhunSites]
        : [
              {
                  title: 'Makam Dalem Sawidak',
                  location: 'Sukaraja, Tasikmalaya',
                  desc: 'Peristirahatan bupati pertama pendiri Sukapura.',
              },
          ],
    about_cultural_values: props.culturalValues.length
        ? [...props.culturalValues]
        : [
              {
                  title: 'Inget Ka Purwadaksi',
                  desc: 'Senantiasa mengingat asal-usul diri dan jejak leluhur.',
              },
          ],
});

function addTimelineItem() {
    form.about_history_timeline.push({
        year: 'Tahun...',
        title: 'Peristiwa Baru...',
        desc: 'Deskripsi rincian peristiwa...',
    });
}

function removeTimelineItem(index: number) {
    form.about_history_timeline.splice(index, 1);
}

function addSiteItem() {
    form.about_karuhun_sites.push({
        title: 'Nama Situs/Makam...',
        location: 'Lokasi...',
        desc: 'Keterangan sejarah situs...',
    });
}

function removeSiteItem(index: number) {
    form.about_karuhun_sites.splice(index, 1);
}

function addValueItem() {
    form.about_cultural_values.push({
        title: 'Falsafah Baru...',
        desc: 'Makna dan amanah leluhur...',
    });
}

function removeValueItem(index: number) {
    form.about_cultural_values.splice(index, 1);
}

function submit() {
    form.put(route('superadmin.about.update'), {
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
    <Head title="Manajemen Tentang Kami - Superadmin KWS" />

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
        <AdminSidebar
            v-model="isMobileSidebarOpen"
            active-item="superadmin.about.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Halaman Tentang Kami"
                subtitle="Kelola linimasa sejarah, situs makam leluhur, dan falsafah luhur Kasukapuraan."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-600 text-white shadow-sm dark:bg-teal-700"
                        >
                            <Info class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Editor Konten Halaman Tentang Kami
                                </h1>
                                <span
                                    class="rounded-full bg-teal-50 px-2 py-0.5 text-[10px] font-bold text-teal-800 dark:bg-teal-950/60 dark:text-teal-300"
                                >
                                    Dinamis
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Perubahan di sini langsung tampil pada halaman
                                publik /tentang-kami.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a
                            href="/tentang-kami"
                            target="_blank"
                            class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            <span>Lihat di Web Publik</span>
                            <ExternalLink class="h-3 w-3 text-zinc-400" />
                        </a>

                        <button
                            type="button"
                            :disabled="form.processing"
                            class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="submit"
                        >
                            <RefreshCw
                                v-if="form.processing"
                                class="h-4 w-4 animate-spin"
                            />
                            <Save v-else class="h-4 w-4" />
                            <span>{{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Simpan Perubahan'
                            }}</span>
                        </button>
                    </div>
                </div>

                <!-- Success Toast -->
                <div
                    v-if="showSuccessToast"
                    class="mb-6 flex items-center justify-between rounded-2xl border border-emerald-500/30 bg-emerald-50 p-4 text-xs font-bold text-emerald-800 shadow-sm dark:border-emerald-500/40 dark:bg-emerald-950/60 dark:text-emerald-300"
                >
                    <div class="flex items-center gap-3">
                        <CheckCircle2
                            class="h-5 w-5 text-emerald-600 dark:text-emerald-400"
                        />
                        <span
                            >Konten Halaman Tentang Kami berhasil disimpan dan
                            disinkronkan ke web publik!</span
                        >
                    </div>
                    <button
                        type="button"
                        class="rounded-lg p-1 text-emerald-600 hover:bg-emerald-100"
                        @click="showSuccessToast = false"
                    >
                        Tutup
                    </button>
                </div>

                <!-- Tabs Navigation -->
                <div
                    class="mb-6 flex items-center gap-2 border-b border-zinc-200 pb-3 dark:border-zinc-800"
                >
                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'timeline'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800',
                        ]"
                        @click="activeTab = 'timeline'"
                    >
                        <Clock class="h-4 w-4" />
                        <span>Linimasa Sejarah Sukapura</span>
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'sites'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800',
                        ]"
                        @click="activeTab = 'sites'"
                    >
                        <Landmark class="h-4 w-4" />
                        <span>Situs Makam & Cagar Budaya</span>
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'values'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800',
                        ]"
                        @click="activeTab = 'values'"
                    >
                        <Sparkles class="h-4 w-4" />
                        <span>Falsafah Luhur Kasukapuraan</span>
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <!-- SECTION 1: TIMELINE -->
                    <div
                        v-show="activeTab === 'timeline'"
                        class="shadow-xs space-y-4 rounded-3xl border border-zinc-200/90 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800"
                        >
                            <div>
                                <h2
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Linimasa Perjalanan Sejarah Sukapura (1632 -
                                    Kini)
                                </h2>
                                <p class="text-xs text-zinc-500">
                                    Tambah atau sesuaikan rentang tahun dan
                                    babad peristiwa penting keadipatian.
                                </p>
                            </div>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="addTimelineItem"
                            >
                                <Plus class="h-3.5 w-3.5" />
                                <span>Tambah Peristiwa</span>
                            </button>
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="(
                                    item, idx
                                ) in form.about_history_timeline"
                                :key="idx"
                                class="flex items-start gap-3 rounded-2xl border border-zinc-200/80 bg-zinc-50/50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <div class="w-32 flex-shrink-0">
                                    <label
                                        class="block text-[10px] font-bold uppercase text-zinc-400"
                                    >
                                        Tahun / Periode
                                    </label>
                                    <input
                                        v-model="item.year"
                                        type="text"
                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    />
                                </div>

                                <div class="min-w-0 flex-1 space-y-2">
                                    <div>
                                        <label
                                            class="block text-[10px] font-bold uppercase text-zinc-400"
                                        >
                                            Judul Peristiwa
                                        </label>
                                        <input
                                            v-model="item.title"
                                            type="text"
                                            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-bold uppercase text-zinc-400"
                                        >
                                            Rincian Catatan Babad
                                        </label>
                                        <textarea
                                            v-model="item.desc"
                                            rows="2"
                                            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    class="rounded-lg p-1.5 text-zinc-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                                    title="Hapus"
                                    @click="removeTimelineItem(idx)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: KARUHUN SITES -->
                    <div
                        v-show="activeTab === 'sites'"
                        class="shadow-xs space-y-4 rounded-3xl border border-zinc-200/90 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800"
                        >
                            <div>
                                <h2
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Situs Makam Karuhun & Wisata Religi Ziarah
                                </h2>
                                <p class="text-xs text-zinc-500">
                                    Kelola daftar situs bersejarah yang dapat
                                    dikunjungi dzuriah untuk napak tilas.
                                </p>
                            </div>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="addSiteItem"
                            >
                                <Plus class="h-3.5 w-3.5" />
                                <span>Tambah Situs Makam</span>
                            </button>
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="(site, idx) in form.about_karuhun_sites"
                                :key="idx"
                                class="flex items-start gap-3 rounded-2xl border border-zinc-200/80 bg-zinc-50/50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <div class="min-w-0 flex-1 space-y-2">
                                    <div
                                        class="grid grid-cols-1 gap-2 sm:grid-cols-2"
                                    >
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold uppercase text-zinc-400"
                                            >
                                                Nama Situs / Makam Karuhun
                                            </label>
                                            <input
                                                v-model="site.title"
                                                type="text"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold uppercase text-zinc-400"
                                            >
                                                Lokasi / Wilayah
                                            </label>
                                            <input
                                                v-model="site.location"
                                                type="text"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-bold uppercase text-zinc-400"
                                        >
                                            Keterangan Sejarah
                                        </label>
                                        <textarea
                                            v-model="site.desc"
                                            rows="2"
                                            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    class="rounded-lg p-1.5 text-zinc-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                                    title="Hapus"
                                    @click="removeSiteItem(idx)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: CULTURAL VALUES -->
                    <div
                        v-show="activeTab === 'values'"
                        class="shadow-xs space-y-4 rounded-3xl border border-zinc-200/90 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800"
                        >
                            <div>
                                <h2
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Nilai-nilai Falsafah Luhur Kasukapuraan
                                </h2>
                                <p class="text-xs text-zinc-500">
                                    Ajaran moral dan kearifan lokal pegangan
                                    dzuriah wargi Sukapura.
                                </p>
                            </div>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="addValueItem"
                            >
                                <Plus class="h-3.5 w-3.5" />
                                <span>Tambah Falsafah</span>
                            </button>
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="(val, idx) in form.about_cultural_values"
                                :key="idx"
                                class="flex items-start gap-3 rounded-2xl border border-zinc-200/80 bg-zinc-50/50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <div class="min-w-0 flex-1 space-y-2">
                                    <div>
                                        <label
                                            class="block text-[10px] font-bold uppercase text-zinc-400"
                                        >
                                            Semboyan / Falsafah
                                        </label>
                                        <input
                                            v-model="val.title"
                                            type="text"
                                            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-[10px] font-bold uppercase text-zinc-400"
                                        >
                                            Makna & Penjabaran Nilai
                                        </label>
                                        <textarea
                                            v-model="val.desc"
                                            rows="2"
                                            class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    class="rounded-lg p-1.5 text-zinc-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                                    title="Hapus"
                                    @click="removeValueItem(idx)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sticky Save Bar -->
                    <div
                        class="flex items-center justify-between rounded-2xl border border-zinc-200/80 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-900/60"
                    >
                        <p class="text-xs text-zinc-500">
                            Perubahan ini langsung memperbarui isi babad dan
                            situs pada halaman publik Tentang Kami.
                        </p>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950"
                        >
                            <RefreshCw
                                v-if="form.processing"
                                class="h-4 w-4 animate-spin"
                            />
                            <Save v-else class="h-4 w-4" />
                            <span>{{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Simpan Konten Tentang Kami'
                            }}</span>
                        </button>
                    </div>
                </form>
            </main>

            <AdminFooter class="mt-auto" />
        </div>
    </div>
</template>
