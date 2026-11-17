<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    Camera,
    CheckCircle2,
    Edit2,
    ExternalLink,
    Maximize2,
    RefreshCw,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface IssueReport {
    id: number;
    reporter_name: string | null;
    reporter_email: string | null;
    page_url: string | null;
    issue_type: string;
    severity: string;
    description: string;
    screenshot_path?: string | null;
    screenshot_url?: string | null;
    status: 'baru' | 'proses' | 'selesai';
    admin_notes: string | null;
    created_at?: string;
}

const props = defineProps<{
    reports: IssueReport[];
}>();

const isMobileSidebarOpen = ref(false);
const activeTab = ref<'all' | 'baru' | 'proses' | 'selesai'>('all');

// Edit Status Modal
const isEditModalOpen = ref(false);
const selectedReport = ref<IssueReport | null>(null);
const isDeleteConfirmOpen = ref(false);
const itemToDelete = ref<IssueReport | null>(null);
const previewImageUrl = ref<string | null>(null);

function openImagePreview(url: string) {
    previewImageUrl.value = url;
}

function closeImagePreview() {
    previewImageUrl.value = null;
}

const form = useForm({
    status: 'baru',
    admin_notes: '',
});

const filteredReports = computed(() => {
    if (activeTab.value === 'all') return props.reports;
    return props.reports.filter((r) => r.status === activeTab.value);
});

const counts = computed(() => {
    return {
        all: props.reports.length,
        baru: props.reports.filter((r) => r.status === 'baru').length,
        proses: props.reports.filter((r) => r.status === 'proses').length,
        selesai: props.reports.filter((r) => r.status === 'selesai').length,
    };
});

function openEditModal(report: IssueReport) {
    selectedReport.value = report;
    form.status = report.status;
    form.admin_notes = report.admin_notes || '';
    isEditModalOpen.value = true;
}

function submitStatus() {
    if (!selectedReport.value) return;
    form.put(route('superadmin.reports.update', selectedReport.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isEditModalOpen.value = false;
            selectedReport.value = null;
        },
    });
}

function confirmDelete(report: IssueReport) {
    itemToDelete.value = report;
    isDeleteConfirmOpen.value = true;
}

function executeDelete() {
    if (!itemToDelete.value) return;
    router.delete(route('superadmin.reports.destroy', itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteConfirmOpen.value = false;
            itemToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Log Aktivitas" />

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
            active-item="superadmin.reports.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Log Aktivitas & Masalah"
                subtitle="Pusat tindak lanjut tiket pengaduan teknis wargi, masalah aksesibilitas, dan audit sistem."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 dark:bg-rose-950/40 dark:text-rose-400"
                        >
                            <AlertCircle class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Log Masalah & Tiket Pengaduan
                                </h1>
                                <span
                                    v-if="counts.baru > 0"
                                    class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700 dark:bg-rose-950/60 dark:text-rose-300"
                                >
                                    {{ counts.baru }} Tiket Baru
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Laporan yang dikirimkan wargi melalui formulir
                                /laporkan-masalah terhubung ke sini.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <div
                    class="mb-6 flex items-center gap-2 border-b border-zinc-200 pb-3 dark:border-zinc-800"
                >
                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'all'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400',
                        ]"
                        @click="activeTab = 'all'"
                    >
                        <span>Semua Laporan</span>
                        <span
                            class="py-0.2 rounded-full bg-black/10 px-1.5 text-[10px]"
                            >{{ counts.all }}</span
                        >
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'baru'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400',
                        ]"
                        @click="activeTab = 'baru'"
                    >
                        <span>Tiket Baru</span>
                        <span
                            class="py-0.2 rounded-full bg-rose-500/20 px-1.5 text-[10px] text-rose-700 dark:text-rose-300"
                        >
                            {{ counts.baru }}
                        </span>
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'proses'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400',
                        ]"
                        @click="activeTab = 'proses'"
                    >
                        <span>Dalam Proses</span>
                        <span
                            class="py-0.2 rounded-full bg-amber-500/20 px-1.5 text-[10px] text-amber-700 dark:text-amber-300"
                        >
                            {{ counts.proses }}
                        </span>
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'selesai'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400',
                        ]"
                        @click="activeTab = 'selesai'"
                    >
                        <span>Selesai Ditangani</span>
                        <span
                            class="py-0.2 rounded-full bg-emerald-500/20 px-1.5 text-[10px] text-emerald-700 dark:text-emerald-300"
                        >
                            {{ counts.selesai }}
                        </span>
                    </button>
                </div>

                <!-- Reports Cards List -->
                <div class="space-y-3">
                    <div
                        v-for="report in filteredReports"
                        :key="report.id"
                        class="shadow-xs flex flex-col justify-between gap-4 rounded-2xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-start"
                    >
                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                    :class="[
                                        report.status === 'baru'
                                            ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                            : report.status === 'proses'
                                              ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300'
                                              : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
                                    ]"
                                >
                                    {{ report.status.toUpperCase() }}
                                </span>

                                <span
                                    class="rounded-full bg-zinc-100 px-2 py-0.5 text-[10px] font-bold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300"
                                >
                                    {{ report.issue_type }}
                                </span>

                                <span class="text-[11px] text-zinc-400">
                                    Pelapor:
                                    {{ report.reporter_name || 'Anonim' }} ({{
                                        report.reporter_email ||
                                        'Tidak ada email'
                                    }})
                                </span>
                            </div>

                            <p
                                class="text-xs leading-relaxed text-zinc-800 dark:text-zinc-200"
                            >
                                {{ report.description }}
                            </p>

                            <p
                                v-if="report.page_url"
                                class="text-[11px] text-blue-600 dark:text-blue-400"
                            >
                                Lokasi Halaman: {{ report.page_url }}
                            </p>

                            <!-- Screenshot Proof Thumbnail -->
                            <div v-if="report.screenshot_url" class="mt-2.5">
                                <div class="mb-1 flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                    <Camera class="h-3 w-3 text-[#1B4D20] dark:text-[#F5B800]" />
                                    <span>Bukti Tangkapan Layar:</span>
                                </div>
                                <div
                                    class="group relative inline-block cursor-pointer overflow-hidden rounded-xl border border-zinc-200 bg-zinc-100 shadow-2xs transition hover:border-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800"
                                    @click="openImagePreview(report.screenshot_url)"
                                >
                                    <img
                                        :src="report.screenshot_url"
                                        alt="Bukti kendala"
                                        class="h-24 w-auto max-w-xs rounded-xl object-cover transition duration-300 group-hover:scale-105"
                                    />
                                    <div
                                        class="absolute inset-0 flex items-center justify-center gap-1 bg-black/50 text-[11px] font-bold text-white opacity-0 transition group-hover:opacity-100"
                                    >
                                        <Maximize2 class="h-3.5 w-3.5" />
                                        <span>Perbesar Gambar</span>
                                    </div>
                                </div>
                            </div>

                            <div
                                v-if="report.admin_notes"
                                class="rounded-xl border border-zinc-200 bg-zinc-50 p-3 text-xs text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800/60 dark:text-zinc-300"
                            >
                                <span class="font-bold">Catatan Otoritas:</span>
                                {{ report.admin_notes }}
                            </div>
                        </div>

                        <div class="flex flex-shrink-0 items-center gap-2">
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="openEditModal(report)"
                            >
                                <Edit2 class="h-3.5 w-3.5" />
                                <span>Tindak Lanjut</span>
                            </button>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40"
                                @click="confirmDelete(report)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus</span>
                            </button>
                        </div>
                    </div>

                    <div
                        v-if="filteredReports.length === 0"
                        class="rounded-3xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <CheckCircle2
                            class="mx-auto h-10 w-10 text-emerald-500"
                        />
                        <p
                            class="mt-3 text-sm font-bold text-zinc-700 dark:text-zinc-300"
                        >
                            Tidak ada masalah terbuka pada filter ini.
                        </p>
                    </div>
                </div>
            </main>

            <AdminFooter class="mt-auto" />
        </div>
    </div>

    <!-- UPDATE STATUS MODAL -->
    <Teleport to="body">
        <div
            v-if="isEditModalOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
        >
            <div
                class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                @click="isEditModalOpen = false"
            />
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative my-8 w-full max-w-lg rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800"
                    >
                        <h2
                            class="text-base font-black text-zinc-900 dark:text-white"
                        >
                            Tindak Lanjut Laporan Masalah
                        </h2>
                        <button
                            type="button"
                            class="rounded-lg p-1 text-zinc-400 hover:text-zinc-700"
                            @click="isEditModalOpen = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <form @submit.prevent="submitStatus" class="mt-4 space-y-4">
                        <!-- Bukti Screenshot jika ada -->
                        <div
                            v-if="selectedReport?.screenshot_url"
                            class="rounded-xl border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div class="mb-2 flex items-center justify-between">
                                <span class="flex items-center gap-1.5 text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                    <Camera class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]" />
                                    <span>Bukti Tangkapan Layar Pelapor:</span>
                                </span>
                                <button
                                    type="button"
                                    class="text-xs font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                                    @click="openImagePreview(selectedReport.screenshot_url)"
                                >
                                    Perbesar
                                </button>
                            </div>
                            <div
                                class="cursor-pointer overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700"
                                @click="openImagePreview(selectedReport.screenshot_url)"
                            >
                                <img
                                    :src="selectedReport.screenshot_url"
                                    alt="Bukti kendala"
                                    class="max-h-48 w-full object-contain bg-zinc-900/10 dark:bg-zinc-950/40"
                                />
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Status Penanganan
                            </label>
                            <select
                                v-model="form.status"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option value="baru">
                                    Tiket Baru (Belum Ditangani)
                                </option>
                                <option value="proses">
                                    Dalam Proses Investigasi/Perbaikan
                                </option>
                                <option value="selesai">
                                    Selesai Dituntaskan
                                </option>
                            </select>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Catatan Penanganan Otoritas
                            </label>
                            <textarea
                                v-model="form.admin_notes"
                                rows="4"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan tindakan perbaikan atau tindak lanjut..."
                            />
                        </div>

                        <div
                            class="mt-6 flex items-center justify-end gap-3 pt-2"
                        >
                            <button
                                type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="isEditModalOpen = false"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950"
                            >
                                <RefreshCw
                                    v-if="form.processing"
                                    class="h-3.5 w-3.5 animate-spin"
                                />
                                <span>Simpan Status</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </Teleport>

    <!-- DELETE CONFIRM MODAL -->
    <Teleport to="body">
        <div
            v-if="isDeleteConfirmOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
        >
            <div
                class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                @click="isDeleteConfirmOpen = false"
            />
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative my-8 w-full max-w-sm rounded-3xl border border-zinc-200 bg-white p-6 text-center shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 dark:bg-rose-950/40"
                    >
                        <Trash2 class="h-6 w-6" />
                    </div>
                    <h3
                        class="mt-4 text-base font-black text-zinc-900 dark:text-white"
                    >
                        Hapus Laporan Ini?
                    </h3>
                    <p class="mt-1 text-xs text-zinc-500">
                        Laporan masalah ini akan dihapus permanen dari sistem.
                    </p>
                    <div class="mt-6 flex items-center gap-3">
                        <button
                            type="button"
                            class="flex-1 rounded-xl border border-zinc-200 py-2.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200"
                            @click="isDeleteConfirmOpen = false"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            class="flex-1 rounded-xl bg-rose-600 py-2.5 text-xs font-bold text-white hover:bg-rose-700"
                            @click="executeDelete"
                        >
                            Ya, Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>

    <!-- IMAGE LIGHTBOX / ZOOM MODAL -->
    <Teleport to="body">
        <div
            v-if="previewImageUrl"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
        >
            <div
                class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"
                @click="closeImagePreview"
            />
            <div
                class="relative z-10 flex max-h-[90vh] max-w-4xl flex-col items-center overflow-hidden rounded-2xl bg-zinc-900 p-2 shadow-2xl"
            >
                <div class="flex w-full items-center justify-between px-3 py-2 text-white">
                    <span class="flex items-center gap-1.5 text-xs font-bold">
                        <Camera class="h-4 w-4 text-[#F5B800]" />
                        <span>Bukti Tangkapan Layar Kendala</span>
                    </span>
                    <div class="flex items-center gap-2">
                        <a
                            :href="previewImageUrl"
                            target="_blank"
                            class="inline-flex items-center gap-1 rounded-lg bg-white/10 px-2.5 py-1 text-xs font-semibold text-white transition hover:bg-white/20"
                        >
                            <span>Tab Baru</span>
                            <ExternalLink class="h-3.5 w-3.5" />
                        </a>
                        <button
                            type="button"
                            class="rounded-lg p-1 text-zinc-400 transition hover:bg-white/10 hover:text-white"
                            @click="closeImagePreview"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                </div>
                <div class="max-h-[80vh] overflow-auto p-2">
                    <img
                        :src="previewImageUrl"
                        alt="Bukti kendala diperbesar"
                        class="max-h-[75vh] w-auto rounded-lg object-contain"
                    />
                </div>
            </div>
        </div>
    </Teleport>
</template>
