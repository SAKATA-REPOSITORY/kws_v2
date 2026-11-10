<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Edit2,
    MapPin,
    Plus,
    RefreshCw,
    Search,
    Trash2,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface TrahBranch {
    id: number;
    name: string;
    slug: string;
    founder: string | null;
    generation_era: string | null;
    location: string | null;
    descendant_count: number;
    description: string | null;
    status: string;
}

const props = defineProps<{
    branches: TrahBranch[];
}>();

const isMobileSidebarOpen = ref(false);
const searchQuery = ref('');

// Modal State
const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref<number | null>(null);
const isDeleteConfirmOpen = ref(false);
const itemToDelete = ref<TrahBranch | null>(null);

const form = useForm({
    name: '',
    founder: '',
    generation_era: '',
    location: '',
    descendant_count: 0,
    description: '',
    status: 'aktif',
});

const filteredBranches = computed(() => {
    let list = props.branches || [];
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(
            (b) =>
                b.name.toLowerCase().includes(q) ||
                (b.founder && b.founder.toLowerCase().includes(q)) ||
                (b.location && b.location.toLowerCase().includes(q)),
        );
    }
    return list;
});

function openCreateModal() {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.status = 'aktif';
    isModalOpen.value = true;
}

function openEditModal(b: TrahBranch) {
    isEditing.value = true;
    editingId.value = b.id;
    form.name = b.name;
    form.founder = b.founder || '';
    form.generation_era = b.generation_era || '';
    form.location = b.location || '';
    form.descendant_count = b.descendant_count;
    form.description = b.description || '';
    form.status = b.status;
    isModalOpen.value = true;
}

function submitForm() {
    if (isEditing.value && editingId.value) {
        form.put(route('superadmin.trah.update', editingId.value), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    } else {
        form.post(route('superadmin.trah.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    }
}

function confirmDelete(b: TrahBranch) {
    itemToDelete.value = b;
    isDeleteConfirmOpen.value = true;
}

function executeDelete() {
    if (!itemToDelete.value) return;
    router.delete(route('superadmin.trah.destroy', itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteConfirmOpen.value = false;
            itemToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Manajemen Trah Wargi - Superadmin KWS" />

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
            active-item="superadmin.trah.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Daftar Trah Wargi Sukapura"
                subtitle="Kelola cabang keturunan, pendiri trah, wilayah persebaran, dan jumlah keturunan terdata."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F5B800] text-zinc-950 shadow-sm"
                        >
                            <Users class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Pusat Kendali Trah & Cabang Wargi
                                </h1>
                                <span
                                    class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950/60 dark:text-amber-300"
                                >
                                    {{ branches.length }} Cabang Terdaftar
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Data ini mengklasifikasikan seluruh wargi
                                dzuriah ke cabang trah masing-masing.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                        @click="openCreateModal"
                    >
                        <Plus class="h-4 w-4" />
                        <span>Tambah Cabang Trah</span>
                    </button>
                </div>

                <!-- Search Filter -->
                <div class="mb-6 flex items-center justify-between">
                    <div class="relative w-full sm:w-80">
                        <Search
                            class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari nama trah atau wilayah..."
                            class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-3 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                        />
                    </div>
                </div>

                <!-- Trah Branches Grid Cards -->
                <div
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="branch in filteredBranches"
                        :key="branch.id"
                        class="shadow-xs flex flex-col justify-between rounded-3xl border border-zinc-200/90 bg-white p-5 transition hover:border-[#F5B800]/50 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    {{ branch.status.toUpperCase() }}
                                </span>
                                <span
                                    class="text-[10px] font-bold text-zinc-400"
                                >
                                    {{
                                        branch.generation_era ||
                                        'Lintas Generasi'
                                    }}
                                </span>
                            </div>

                            <h3
                                class="mt-3 text-base font-black text-zinc-900 dark:text-white"
                            >
                                {{ branch.name }}
                            </h3>

                            <p
                                class="mt-1 text-xs font-semibold text-amber-700 dark:text-amber-400"
                            >
                                Pendiri: {{ branch.founder || 'Para Sesepuh' }}
                            </p>

                            <div
                                class="mt-2 flex items-center gap-1.5 text-xs text-zinc-500 dark:text-zinc-400"
                            >
                                <MapPin class="h-3.5 w-3.5 text-zinc-400" />
                                <span>{{
                                    branch.location || 'Priangan Timur'
                                }}</span>
                            </div>

                            <p
                                v-if="branch.description"
                                class="mt-3 line-clamp-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                            >
                                {{ branch.description }}
                            </p>
                        </div>

                        <div
                            class="mt-4 flex items-center justify-between border-t border-zinc-100 pt-3 dark:border-zinc-800"
                        >
                            <span
                                class="text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                {{ branch.descendant_count }} Wargi Terdata
                            </span>

                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    class="rounded-lg border border-zinc-200 p-1.5 text-zinc-600 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300"
                                    title="Edit"
                                    @click="openEditModal(branch)"
                                >
                                    <Edit2 class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    type="button"
                                    class="rounded-lg border border-rose-200 bg-rose-50 p-1.5 text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40"
                                    title="Hapus"
                                    @click="confirmDelete(branch)"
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
                                    ? 'Edit Cabang Trah'
                                    : 'Tambah Cabang Trah Baru'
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
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Nama Cabang Trah
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Contoh: Trah Wiradadaha (Pusat Sukapura)"
                            />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Leluhur Pendiri Cabang
                                </label>
                                <input
                                    v-model="form.founder"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: R.N. Wirawangsa"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Era Generasi
                                </label>
                                <input
                                    v-model="form.generation_era"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Generasi 1 (1632 M)"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Wilayah Persebaran / Kasepuhan
                                </label>
                                <input
                                    v-model="form.location"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Manonjaya & Tasikmalaya"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Jumlah Wargi Terdata
                                </label>
                                <input
                                    v-model.number="form.descendant_count"
                                    type="number"
                                    min="0"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                />
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Keterangan & Sejarah Trah
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan riwayat cabang..."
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
                                        : 'Tambah Cabang Trah'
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
                        Hapus Cabang Trah?
                    </h3>
                    <p class="mt-1 text-xs text-zinc-500">
                        Data cabang trah ini akan dihapus dari daftar cabang
                        silsilah.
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
