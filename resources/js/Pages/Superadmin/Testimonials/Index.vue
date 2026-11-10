<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Check,
    Edit2,
    MessageSquareQuote,
    Plus,
    RefreshCw,
    Star,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Testimonial {
    id: number;
    author_name: string;
    author_role: string | null;
    content: string;
    rating: number;
    status: 'approved' | 'pending' | 'rejected';
    is_featured: boolean;
    created_at?: string;
}

const props = defineProps<{
    testimonials: Testimonial[];
}>();

const isMobileSidebarOpen = ref(false);
const activeTab = ref<'all' | 'pending' | 'approved' | 'rejected'>('all');

// Modal State
const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref<number | null>(null);
const isDeleteConfirmOpen = ref(false);
const itemToDelete = ref<Testimonial | null>(null);

const form = useForm({
    author_name: '',
    author_role: '',
    content: '',
    rating: 5,
    status: 'approved',
    is_featured: false,
});

const filteredTestimonials = computed(() => {
    if (activeTab.value === 'all') return props.testimonials;
    return props.testimonials.filter((t) => t.status === activeTab.value);
});

const counts = computed(() => {
    return {
        all: props.testimonials.length,
        pending: props.testimonials.filter((t) => t.status === 'pending')
            .length,
        approved: props.testimonials.filter((t) => t.status === 'approved')
            .length,
        rejected: props.testimonials.filter((t) => t.status === 'rejected')
            .length,
    };
});

function openCreateModal() {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.rating = 5;
    form.status = 'approved';
    isModalOpen.value = true;
}

function openEditModal(t: Testimonial) {
    isEditing.value = true;
    editingId.value = t.id;
    form.author_name = t.author_name;
    form.author_role = t.author_role || '';
    form.content = t.content;
    form.rating = t.rating;
    form.status = t.status;
    form.is_featured = t.is_featured;
    isModalOpen.value = true;
}

function submitForm() {
    if (isEditing.value && editingId.value) {
        form.put(route('superadmin.testimonials.update', editingId.value), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    } else {
        form.post(route('superadmin.testimonials.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    }
}

function updateStatus(t: Testimonial, newStatus: string) {
    router.patch(
        route('superadmin.testimonials.update-status', t.id),
        { status: newStatus },
        { preserveScroll: true },
    );
}

function confirmDelete(t: Testimonial) {
    itemToDelete.value = t;
    isDeleteConfirmOpen.value = true;
}

function executeDelete() {
    if (!itemToDelete.value) return;
    router.delete(
        route('superadmin.testimonials.destroy', itemToDelete.value.id),
        {
            preserveScroll: true,
            onSuccess: () => {
                isDeleteConfirmOpen.value = false;
                itemToDelete.value = null;
            },
        },
    );
}
</script>

<template>
    <Head title="Manajemen Testimoni - Superadmin KWS" />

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
            active-item="superadmin.testimonials.index"
            :pending-testimonials="counts.pending"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Ulasan Testimoni Wargi"
                subtitle="Moderasi dan kelola ulasan silaturahmi dzuriah wargi Sukapura."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-sm dark:bg-amber-600"
                        >
                            <MessageSquareQuote class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Pusat Moderasi Testimoni
                                </h1>
                                <span
                                    v-if="counts.pending > 0"
                                    class="rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:text-amber-300"
                                >
                                    {{ counts.pending }} Menunggu Tinjauan
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Setujui ulasan wargi untuk ditampilkan di kartu
                                kutipan beranda.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                        @click="openCreateModal"
                    >
                        <Plus class="h-4 w-4" />
                        <span>Tambah Testimoni Baru</span>
                    </button>
                </div>

                <!-- Status Filter Tabs -->
                <div
                    class="mb-6 flex items-center gap-2 border-b border-zinc-200 pb-3 dark:border-zinc-800"
                >
                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'all'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800',
                        ]"
                        @click="activeTab = 'all'"
                    >
                        <span>Semua</span>
                        <span
                            class="py-0.2 rounded-full bg-black/10 px-1.5 text-[10px]"
                            >{{ counts.all }}</span
                        >
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'pending'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800',
                        ]"
                        @click="activeTab = 'pending'"
                    >
                        <span>Menunggu Tinjauan</span>
                        <span
                            class="py-0.2 rounded-full bg-amber-500/20 px-1.5 text-[10px] text-amber-700 dark:text-amber-300"
                        >
                            {{ counts.pending }}
                        </span>
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'approved'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800',
                        ]"
                        @click="activeTab = 'approved'"
                    >
                        <span>Disetujui</span>
                        <span
                            class="py-0.2 rounded-full bg-emerald-500/20 px-1.5 text-[10px] text-emerald-700 dark:text-emerald-300"
                        >
                            {{ counts.approved }}
                        </span>
                    </button>

                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                        :class="[
                            activeTab === 'rejected'
                                ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800',
                        ]"
                        @click="activeTab = 'rejected'"
                    >
                        <span>Ditolak</span>
                        <span
                            class="py-0.2 rounded-full bg-rose-500/20 px-1.5 text-[10px] text-rose-700 dark:text-rose-300"
                        >
                            {{ counts.rejected }}
                        </span>
                    </button>
                </div>

                <!-- Testimonials Grid Cards -->
                <div
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="item in filteredTestimonials"
                        :key="item.id"
                        class="shadow-xs flex flex-col justify-between rounded-3xl border border-zinc-200/90 bg-white p-5 transition hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div>
                            <div class="flex items-center justify-between">
                                <div
                                    class="flex items-center gap-1 text-[#F5B800]"
                                >
                                    <Star
                                        v-for="s in 5"
                                        :key="s"
                                        class="h-3.5 w-3.5"
                                        :class="
                                            s <= item.rating
                                                ? 'fill-current'
                                                : 'text-zinc-300 dark:text-zinc-700'
                                        "
                                    />
                                </div>

                                <span
                                    class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                    :class="[
                                        item.status === 'approved'
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                            : item.status === 'pending'
                                              ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300'
                                              : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
                                    ]"
                                >
                                    {{
                                        item.status === 'approved'
                                            ? 'Disetujui'
                                            : item.status === 'pending'
                                              ? 'Menunggu'
                                              : 'Ditolak'
                                    }}
                                </span>
                            </div>

                            <p
                                class="mt-3 text-xs leading-relaxed text-zinc-700 dark:text-zinc-300"
                            >
                                "{{ item.content }}"
                            </p>
                        </div>

                        <div
                            class="mt-4 border-t border-zinc-100 pt-3 dark:border-zinc-800"
                        >
                            <div class="flex items-center justify-between">
                                <div>
                                    <p
                                        class="text-xs font-bold text-zinc-900 dark:text-white"
                                    >
                                        {{ item.author_name }}
                                    </p>
                                    <p class="text-[11px] text-zinc-400">
                                        {{
                                            item.author_role || 'Wargi Sukapura'
                                        }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-1">
                                    <button
                                        v-if="item.status !== 'approved'"
                                        type="button"
                                        class="rounded-lg bg-emerald-50 p-1.5 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300"
                                        title="Setujui Testimoni"
                                        @click="updateStatus(item, 'approved')"
                                    >
                                        <Check class="h-3.5 w-3.5" />
                                    </button>

                                    <button
                                        v-if="item.status !== 'rejected'"
                                        type="button"
                                        class="rounded-lg bg-rose-50 p-1.5 text-rose-700 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-300"
                                        title="Tolak Testimoni"
                                        @click="updateStatus(item, 'rejected')"
                                    >
                                        <X class="h-3.5 w-3.5" />
                                    </button>

                                    <button
                                        type="button"
                                        class="rounded-lg p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800"
                                        title="Edit"
                                        @click="openEditModal(item)"
                                    >
                                        <Edit2 class="h-3.5 w-3.5" />
                                    </button>

                                    <button
                                        type="button"
                                        class="rounded-lg p-1.5 text-zinc-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                                        title="Hapus"
                                        @click="confirmDelete(item)"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="filteredTestimonials.length === 0"
                    class="rounded-3xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <MessageSquareQuote
                        class="mx-auto h-10 w-10 text-zinc-300 dark:text-zinc-700"
                    />
                    <p
                        class="mt-3 text-sm font-bold text-zinc-600 dark:text-zinc-400"
                    >
                        Tidak ada testimoni pada tab ini.
                    </p>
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
                                    ? 'Edit Ulasan Testimoni'
                                    : 'Tambah Testimoni Baru'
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
                                Nama Pengulas
                            </label>
                            <input
                                v-model="form.author_name"
                                type="text"
                                required
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Nama lengkap..."
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Trah / Peran Keturunan
                            </label>
                            <input
                                v-model="form.author_role"
                                type="text"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Contoh: Dzuriah Trah Manonjaya (Gen ke-11)"
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Isi Ulasan Testimoni
                            </label>
                            <textarea
                                v-model="form.content"
                                rows="3"
                                required
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan ulasan..."
                            />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Rating (Bintang 1-5)
                                </label>
                                <select
                                    v-model.number="form.rating"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                >
                                    <option :value="5">
                                        ⭐⭐⭐⭐⭐ (5 Bintang)
                                    </option>
                                    <option :value="4">
                                        ⭐⭐⭐⭐ (4 Bintang)
                                    </option>
                                    <option :value="3">
                                        ⭐⭐⭐ (3 Bintang)
                                    </option>
                                    <option :value="2">⭐⭐ (2 Bintang)</option>
                                    <option :value="1">⭐ (1 Bintang)</option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Status Moderasi
                                </label>
                                <select
                                    v-model="form.status"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                >
                                    <option value="approved">
                                        Disetujui (Approved)
                                    </option>
                                    <option value="pending">
                                        Menunggu (Pending)
                                    </option>
                                    <option value="rejected">
                                        Ditolak (Rejected)
                                    </option>
                                </select>
                            </div>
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
                                        : 'Tambah Testimoni'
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
                        Hapus Testimoni Ini?
                    </h3>
                    <p class="mt-1 text-xs text-zinc-500">
                        Ulasan ini akan dihapus dari sistem dan tidak tampil
                        lagi di web publik.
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
