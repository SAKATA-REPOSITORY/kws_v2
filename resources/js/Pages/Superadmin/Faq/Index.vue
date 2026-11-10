<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Edit2,
    ExternalLink,
    HelpCircle,
    Plus,
    RefreshCw,
    Search,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface FaqItem {
    id: number;
    category: string;
    question: string;
    answer: string;
    order: number;
    is_published: boolean;
}

const props = defineProps<{
    faqs: FaqItem[];
    categories: string[];
}>();

const isMobileSidebarOpen = ref(false);
const searchQuery = ref('');
const activeCategory = ref('Semua');

// Modal State
const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref<number | null>(null);
const isDeleteConfirmOpen = ref(false);
const itemToDelete = ref<FaqItem | null>(null);

const form = useForm({
    category: 'Tentang Silsilah',
    question: '',
    answer: '',
    order: 0,
    is_published: true,
});

const filteredFaqs = computed(() => {
    let list = props.faqs || [];
    if (activeCategory.value !== 'Semua') {
        list = list.filter((f) => f.category === activeCategory.value);
    }
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(
            (f) =>
                f.question.toLowerCase().includes(q) ||
                f.answer.toLowerCase().includes(q) ||
                f.category.toLowerCase().includes(q),
        );
    }
    return list;
});

function openCreateModal() {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.category =
        activeCategory.value === 'Semua'
            ? 'Tentang Silsilah'
            : activeCategory.value;
    form.order = props.faqs.length + 1;
    form.is_published = true;
    isModalOpen.value = true;
}

function openEditModal(faq: FaqItem) {
    isEditing.value = true;
    editingId.value = faq.id;
    form.category = faq.category;
    form.question = faq.question;
    form.answer = faq.answer;
    form.order = faq.order;
    form.is_published = faq.is_published;
    isModalOpen.value = true;
}

function submitForm() {
    if (isEditing.value && editingId.value) {
        form.put(route('superadmin.faq.update', editingId.value), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    } else {
        form.post(route('superadmin.faq.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    }
}

function confirmDelete(faq: FaqItem) {
    itemToDelete.value = faq;
    isDeleteConfirmOpen.value = true;
}

function executeDelete() {
    if (!itemToDelete.value) return;
    router.delete(route('superadmin.faq.destroy', itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteConfirmOpen.value = false;
            itemToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Manajemen FAQ - Superadmin KWS" />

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
            active-item="superadmin.faq.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Tanya Jawab (FAQ)"
                subtitle="Kelola butir tanya jawab, kategori, dan panduan bantuan yang tampil di halaman FAQ publik."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1B4D20] text-[#F5B800] shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <HelpCircle class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Pusat Kendali Tanya Jawab (FAQ)
                                </h1>
                                <span
                                    class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    {{ faqs.length }} Butir Terdaftar
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Seluruh pertanyaan ini terhubung langsung ke
                                halaman FAQ wargi.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a
                            href="/faq"
                            target="_blank"
                            class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            <span>Lihat di Web Publik</span>
                            <ExternalLink class="h-3 w-3 text-zinc-400" />
                        </a>

                        <button
                            type="button"
                            class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="openCreateModal"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Butir FAQ</span>
                        </button>
                    </div>
                </div>

                <!-- Filters & Search Bar -->
                <div
                    class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            v-for="cat in categories"
                            :key="cat"
                            type="button"
                            class="rounded-xl px-3 py-1.5 text-xs font-bold transition"
                            :class="[
                                activeCategory === cat
                                    ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                    : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800',
                            ]"
                            @click="activeCategory = cat"
                        >
                            {{ cat }}
                        </button>
                    </div>

                    <div class="relative w-full sm:w-72">
                        <Search
                            class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari pertanyaan atau jawaban..."
                            class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-3 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                        />
                    </div>
                </div>

                <!-- FAQ List Cards -->
                <div class="space-y-3">
                    <div
                        v-for="faq in filteredFaqs"
                        :key="faq.id"
                        class="shadow-xs flex flex-col justify-between gap-4 rounded-2xl border border-zinc-200/90 bg-white p-5 transition hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-[#F5B800]/40 sm:flex-row sm:items-start"
                    >
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="rounded-lg bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    {{ faq.category }}
                                </span>
                                <span
                                    class="text-[10px] font-bold text-zinc-400"
                                >
                                    Urutan: #{{ faq.order }}
                                </span>
                            </div>
                            <h3
                                class="text-sm font-extrabold text-zinc-900 dark:text-white"
                            >
                                {{ faq.question }}
                            </h3>
                            <p
                                class="text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                            >
                                {{ faq.answer }}
                            </p>
                        </div>

                        <div
                            class="flex flex-shrink-0 items-center gap-2 pt-1 sm:pt-0"
                        >
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                @click="openEditModal(faq)"
                            >
                                <Edit2 class="h-3.5 w-3.5" />
                                <span>Edit</span>
                            </button>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"
                                @click="confirmDelete(faq)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus</span>
                            </button>
                        </div>
                    </div>

                    <div
                        v-if="filteredFaqs.length === 0"
                        class="rounded-3xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <HelpCircle
                            class="mx-auto h-10 w-10 text-zinc-300 dark:text-zinc-700"
                        />
                        <h3
                            class="mt-3 text-sm font-bold text-zinc-700 dark:text-zinc-300"
                        >
                            Tidak ada butir FAQ ditemukan
                        </h3>
                        <p class="mt-1 text-xs text-zinc-500">
                            Coba sesuaikan kata kunci pencarian atau tambahkan
                            FAQ baru.
                        </p>
                    </div>
                </div>
            </main>

            <AdminFooter class="mt-auto" />
        </div>
    </div>

    <!-- CREATE / EDIT MODAL -->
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
                    class="relative my-8 w-full max-w-lg transform overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800"
                    >
                        <h2
                            class="text-base font-black text-zinc-900 dark:text-white"
                        >
                            {{
                                isEditing
                                    ? 'Edit Butir FAQ'
                                    : 'Tambah Butir FAQ Baru'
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
                                Kategori
                            </label>
                            <select
                                v-model="form.category"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option
                                    v-for="cat in categories.filter(
                                        (c) => c !== 'Semua',
                                    )"
                                    :key="cat"
                                    :value="cat"
                                >
                                    {{ cat }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Pertanyaan
                            </label>
                            <input
                                v-model="form.question"
                                type="text"
                                required
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan pertanyaan wargi..."
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Jawaban Penjelasan
                            </label>
                            <textarea
                                v-model="form.answer"
                                rows="4"
                                required
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan jawaban yang rinci dan akurat..."
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Urutan Tampil (Order)
                            </label>
                            <input
                                v-model.number="form.order"
                                type="number"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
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
                                        : 'Tambah FAQ'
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
                        Hapus Butir FAQ?
                    </h3>
                    <p class="mt-1 text-xs text-zinc-500">
                        Pertanyaan ini akan dihapus permanen dari daftar tanya
                        jawab portal.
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
