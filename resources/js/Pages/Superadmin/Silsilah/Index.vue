<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Edit2,
    ExternalLink,
    Plus,
    RefreshCw,
    Search,
    Trash2,
    TreeDeciduous,
    User,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface SilsilahNode {
    id: number;
    name: string;
    title_honorific: string | null;
    generation: number;
    era_period: string | null;
    parent_name: string | null;
    trah_name: string | null;
    birth_death_years: string | null;
    brief_history: string | null;
    photo_url: string | null;
    order: number;
}

interface TrahBranch {
    id: number;
    name: string;
}

const props = defineProps<{
    nodes: SilsilahNode[];
    branches: TrahBranch[];
}>();

const isMobileSidebarOpen = ref(false);
const searchQuery = ref('');
const selectedGen = ref<number | 'all'>('all');

// Modal state
const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref<number | null>(null);
const isDeleteConfirmOpen = ref(false);
const itemToDelete = ref<SilsilahNode | null>(null);

const form = useForm({
    name: '',
    title_honorific: '',
    generation: 1,
    era_period: '',
    parent_name: '',
    trah_name: 'Trah Wiradadaha',
    birth_death_years: '',
    brief_history: '',
    photo_url: '/images/hero-poster.jpg',
});

const generationsList = computed(() => {
    const gens = new Set(props.nodes.map((n) => n.generation));
    return Array.from(gens).sort((a, b) => a - b);
});

const filteredNodes = computed(() => {
    let list = props.nodes;
    if (selectedGen.value !== 'all') {
        list = list.filter((n) => n.generation === selectedGen.value);
    }
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(
            (n) =>
                n.name.toLowerCase().includes(q) ||
                (n.title_honorific &&
                    n.title_honorific.toLowerCase().includes(q)) ||
                (n.trah_name && n.trah_name.toLowerCase().includes(q)) ||
                (n.parent_name && n.parent_name.toLowerCase().includes(q)),
        );
    }
    return list;
});

function openCreateModal() {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.generation = selectedGen.value === 'all' ? 1 : selectedGen.value;
    form.photo_url = '/images/hero-poster.jpg';
    isModalOpen.value = true;
}

function openEditModal(n: SilsilahNode) {
    isEditing.value = true;
    editingId.value = n.id;
    form.name = n.name;
    form.title_honorific = n.title_honorific || '';
    form.generation = n.generation;
    form.era_period = n.era_period || '';
    form.parent_name = n.parent_name || '';
    form.trah_name = n.trah_name || 'Trah Wiradadaha';
    form.birth_death_years = n.birth_death_years || '';
    form.brief_history = n.brief_history || '';
    form.photo_url = n.photo_url || '/images/hero-poster.jpg';
    isModalOpen.value = true;
}

function submitForm() {
    if (isEditing.value && editingId.value) {
        form.put(route('superadmin.silsilah.update', editingId.value), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    } else {
        form.post(route('superadmin.silsilah.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    }
}

function confirmDelete(n: SilsilahNode) {
    itemToDelete.value = n;
    isDeleteConfirmOpen.value = true;
}

function executeDelete() {
    if (!itemToDelete.value) return;
    router.delete(route('superadmin.silsilah.destroy', itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteConfirmOpen.value = false;
            itemToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Manajemen Pohon Silsilah - Superadmin KWS" />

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
            active-item="superadmin.silsilah.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Pohon Silsilah & Generasi Trah"
                subtitle="Kelola bagan keturunan, entri tokoh karuhun, generasi, dan riwayat silsilah Sukapura."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-sm dark:bg-emerald-700"
                        >
                            <TreeDeciduous class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Editor Bagan Pohon Silsilah
                                </h1>
                                <span
                                    class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    {{ nodes.length }} Tokoh Terdata
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Hubungkan garis keturunan dari Dalem Sawidak
                                hingga generasi terkini.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a
                            href="/#silsilah"
                            target="_blank"
                            class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            <span>Lihat Diagram Publik</span>
                            <ExternalLink class="h-3 w-3 text-zinc-400" />
                        </a>

                        <button
                            type="button"
                            class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="openCreateModal"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Tokoh Silsilah</span>
                        </button>
                    </div>
                </div>

                <!-- Generation Tabs & Search -->
                <div
                    class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            class="rounded-xl px-3 py-1.5 text-xs font-bold transition"
                            :class="[
                                selectedGen === 'all'
                                    ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                    : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400',
                            ]"
                            @click="selectedGen = 'all'"
                        >
                            Semua Generasi
                        </button>
                        <button
                            v-for="g in generationsList"
                            :key="g"
                            type="button"
                            class="rounded-xl px-3 py-1.5 text-xs font-bold transition"
                            :class="[
                                selectedGen === g
                                    ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                    : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400',
                            ]"
                            @click="selectedGen = g"
                        >
                            Generasi {{ g }}
                        </button>
                    </div>

                    <div class="relative w-full sm:w-72">
                        <Search
                            class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari nama tokoh silsilah..."
                            class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-3 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                        />
                    </div>
                </div>

                <!-- Silsilah Nodes Grid Cards -->
                <div
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="node in filteredNodes"
                        :key="node.id"
                        class="shadow-xs flex flex-col justify-between rounded-3xl border border-zinc-200/90 bg-white p-5 transition hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    Generasi ke-{{ node.generation }}
                                </span>
                                <span
                                    class="text-[10px] font-bold text-zinc-400"
                                >
                                    {{ node.era_period || 'Periode Karuhun' }}
                                </span>
                            </div>

                            <div class="mt-3 flex items-start gap-3">
                                <div
                                    class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    <User class="h-5 w-5" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3
                                        class="truncate text-sm font-black text-zinc-900 dark:text-white"
                                    >
                                        {{ node.name }}
                                    </h3>
                                    <p
                                        class="truncate text-xs font-semibold text-amber-700 dark:text-amber-400"
                                    >
                                        {{ node.title_honorific || '-' }}
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-zinc-500">
                                        Trah:
                                        {{ node.trah_name || 'Wiradadaha' }}
                                    </p>
                                </div>
                            </div>

                            <p
                                v-if="node.brief_history"
                                class="mt-3 line-clamp-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                            >
                                {{ node.brief_history }}
                            </p>
                        </div>

                        <div
                            class="mt-4 flex items-center justify-between border-t border-zinc-100 pt-3 dark:border-zinc-800"
                        >
                            <span class="text-[10px] text-zinc-400">
                                Orang tua:
                                {{ node.parent_name || 'Leluhur Utama' }}
                            </span>

                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    class="rounded-lg border border-zinc-200 p-1.5 text-zinc-600 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300"
                                    title="Edit"
                                    @click="openEditModal(node)"
                                >
                                    <Edit2 class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    type="button"
                                    class="rounded-lg border border-rose-200 bg-rose-50 p-1.5 text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40"
                                    title="Hapus"
                                    @click="confirmDelete(node)"
                                >
                                    <Trash2 class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <AdminFooter class="mt-auto" />
        </div>
    </div>

    <!-- CREATE/EDIT MODAL -->
    <Teleport to="body">
        <div
            v-if="isModalOpen"
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
        >
            <div
                class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                @click="isModalOpen = false"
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
                            {{
                                isEditing
                                    ? 'Edit Tokoh Silsilah'
                                    : 'Tambah Tokoh Silsilah Baru'
                            }}
                        </h2>
                        <button
                            type="button"
                            class="rounded-lg p-1 text-zinc-400 hover:text-zinc-700"
                            @click="isModalOpen = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <form @submit.prevent="submitForm" class="mt-4 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Nama Tokoh
                                </label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: R.N. Wirawangsa"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Gelar Kehormatan
                                </label>
                                <input
                                    v-model="form.title_honorific"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Tumenggung Wiradadaha I"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Generasi (Tingkat 1 - 30)
                                </label>
                                <input
                                    v-model.number="form.generation"
                                    type="number"
                                    min="1"
                                    max="30"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Periode / Tahun Era
                                </label>
                                <input
                                    v-model="form.era_period"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: 1632 - 1674 M"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Nama Orang Tua (Garis Ayah/Ibu)
                                </label>
                                <input
                                    v-model="form.parent_name"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Prabu Dimuntur"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Cabang Trah
                                </label>
                                <input
                                    v-model="form.trah_name"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Trah Wiradadaha"
                                />
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Riwayat Singkat / Jasa Sejarah
                            </label>
                            <textarea
                                v-model="form.brief_history"
                                rows="3"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan catatan sejarah tokoh..."
                            />
                        </div>

                        <div
                            class="mt-6 flex items-center justify-end gap-3 pt-2"
                        >
                            <button
                                type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="isModalOpen = false"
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
                                <span>{{
                                    isEditing
                                        ? 'Simpan Perubahan'
                                        : 'Tambah Tokoh'
                                }}</span>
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
                        Hapus Tokoh Silsilah?
                    </h3>
                    <p class="mt-1 text-xs text-zinc-500">
                        Entri tokoh ini akan dihapus dari diagram pohon silsilah
                        resmi.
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
</template>
