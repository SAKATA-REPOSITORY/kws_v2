<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    Edit2,
    ExternalLink,
    Image as ImageIcon,
    Pin,
    Plus,
    RefreshCw,
    Search,
    Star,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface GalleryItem {
    id: number;
    title: string;
    category: string;
    category_label?: string;
    period?: string;
    location?: string;
    badge?: string;
    summary?: string;
    description?: string;
    figure?: string;
    image_url?: string;
    is_featured: boolean;
    is_pinned?: boolean;
    sort_order?: number;
}

const props = defineProps<{
    galleryItems: GalleryItem[];
}>();

const isMobileSidebarOpen = ref(false);
const searchQuery = ref('');
const activeCategory = ref('all');

// Modal State
const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref<number | null>(null);
const isDeleteConfirmOpen = ref(false);
const itemToDelete = ref<GalleryItem | null>(null);

const categories = [
    { value: 'all', label: 'Semua Kategori' },
    { value: 'situs', label: 'Situs & Kabuyutan' },
    { value: 'naskah', label: 'Naskah & Piagam Kuno' },
    { value: 'pusaka', label: 'Pusaka & Artefak' },
    { value: 'foto_lawas', label: 'Foto Lawas Menak' },
    { value: 'silaturahmi', label: 'Silaturahmi Akbar' },
];

const form = useForm({
    title: '',
    category: 'situs',
    period: '',
    location: '',
    badge: 'Situs & Kabuyutan',
    summary: '',
    description: '',
    figure: '',
    image_url: '/images/hero-poster.jpg',
    is_featured: true,
});

const filteredItems = computed(() => {
    let list = props.galleryItems || [];
    if (activeCategory.value !== 'all') {
        list = list.filter((i) => i.category === activeCategory.value);
    }
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(
            (i) =>
                i.title.toLowerCase().includes(q) ||
                (i.summary && i.summary.toLowerCase().includes(q)) ||
                (i.location && i.location.toLowerCase().includes(q)),
        );
    }
    return list;
});

function openCreateModal() {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.category =
        activeCategory.value === 'all' ? 'situs' : activeCategory.value;
    form.image_url = '/images/hero-poster.jpg';
    form.is_featured = true;
    isModalOpen.value = true;
}

function openEditModal(item: GalleryItem) {
    isEditing.value = true;
    editingId.value = item.id;
    form.title = item.title;
    form.category = item.category;
    form.period = item.period || '';
    form.location = item.location || '';
    form.badge = item.badge || '';
    form.summary = item.summary || '';
    form.description = item.description || '';
    form.figure = item.figure || '';
    form.image_url = item.image_url || '/images/hero-poster.jpg';
    form.is_featured = !!item.is_featured;
    isModalOpen.value = true;
}

function submitForm() {
    if (isEditing.value && editingId.value) {
        form.put(route('superadmin.gallery.update', editingId.value), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    } else {
        form.post(route('superadmin.gallery.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    }
}

function toggleFeatured(item: GalleryItem) {
    router.patch(
        route('superadmin.gallery.toggle-featured', item.id),
        {},
        { preserveScroll: true },
    );
}

function togglePin(item: GalleryItem) {
    router.patch(
        route('superadmin.gallery.toggle-pin', item.id),
        {},
        { preserveScroll: true },
    );
}

function confirmDelete(item: GalleryItem) {
    itemToDelete.value = item;
    isDeleteConfirmOpen.value = true;
}

function executeDelete() {
    if (!itemToDelete.value) return;
    router.delete(route('superadmin.gallery.destroy', itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteConfirmOpen.value = false;
            itemToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Manajemen Galeri - Superadmin KWS" />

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
            active-item="superadmin.gallery.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Galeri Kenangan & Arsip Sejarah"
                subtitle="Pusat kelola foto situs, naskah kuno, pusaka artefak, dan dokumentasi silaturahmi akbar."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-sm dark:bg-blue-700"
                        >
                            <ImageIcon class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Pusat Kendali Galeri & Khazanah
                                </h1>
                                <span
                                    class="rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-800 dark:bg-blue-950/60 dark:text-blue-300"
                                >
                                    {{ galleryItems.length }} Item Terdata
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Seluruh arsip foto dan naskah ini ditampilkan di
                                halaman /galeri publik.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a
                            href="/galeri"
                            target="_blank"
                            class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            <span>Lihat Galeri Publik</span>
                            <ExternalLink class="h-3 w-3 text-zinc-400" />
                        </a>

                        <button
                            type="button"
                            class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="openCreateModal"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Item Galeri</span>
                        </button>
                    </div>
                </div>

                <!-- Filters & Search -->
                <div
                    class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            v-for="cat in categories"
                            :key="cat.value"
                            type="button"
                            class="rounded-xl px-3 py-1.5 text-xs font-bold transition"
                            :class="[
                                activeCategory === cat.value
                                    ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                    : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400',
                            ]"
                            @click="activeCategory = cat.value"
                        >
                            {{ cat.label }}
                        </button>
                    </div>

                    <div class="relative w-full sm:w-72">
                        <Search
                            class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                        />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari arsip galeri..."
                            class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-3 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                        />
                    </div>
                </div>

                <!-- Gallery Items Grid -->
                <div
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                    <div
                        v-for="item in filteredItems"
                        :key="item.id"
                        class="shadow-xs group flex flex-col justify-between overflow-hidden rounded-3xl border border-zinc-200/90 bg-white transition hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div>
                            <div
                                class="relative aspect-video w-full overflow-hidden bg-zinc-100 dark:bg-zinc-800"
                            >
                                <img
                                    :src="
                                        item.image_url ||
                                        '/images/hero-poster.jpg'
                                    "
                                    :alt="item.title"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                />
                                <div
                                    class="absolute left-2.5 top-2.5 flex flex-wrap items-center gap-1.5"
                                >
                                    <span
                                        v-if="item.is_pinned"
                                        class="rounded-lg bg-amber-500 px-2 py-0.5 text-[10px] font-black text-zinc-950 shadow-sm"
                                    >
                                        📌 Pilihan Utama
                                    </span>
                                    <span
                                        class="backdrop-blur-xs rounded-lg bg-black/60 px-2 py-0.5 text-[10px] font-bold text-white"
                                    >
                                        {{
                                            item.category_label || item.category
                                        }}
                                    </span>
                                </div>
                                <div
                                    class="absolute right-2.5 top-2.5 flex items-center gap-1"
                                >
                                    <button
                                        type="button"
                                        class="backdrop-blur-xs rounded-lg p-1.5 transition"
                                        :class="
                                            item.is_pinned
                                                ? 'bg-amber-500 text-zinc-950 shadow-md ring-1 ring-amber-300'
                                                : 'bg-black/50 text-white hover:bg-black/80'
                                        "
                                        :title="
                                            item.is_pinned
                                                ? 'Lepas Sematan (Unpin)'
                                                : 'Sematkan ke 4 Foto Teratas (Pin)'
                                        "
                                        @click="togglePin(item)"
                                    >
                                        <Pin
                                            class="h-3.5 w-3.5"
                                            :class="{
                                                'fill-current': item.is_pinned,
                                            }"
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        class="backdrop-blur-xs rounded-lg p-1.5 transition"
                                        :class="
                                            item.is_featured
                                                ? 'bg-[#F5B800] text-zinc-950'
                                                : 'bg-black/50 text-white hover:bg-black/80'
                                        "
                                        :title="
                                            item.is_featured
                                                ? 'Sorotan Beranda Aktif'
                                                : 'Jadikan Sorotan'
                                        "
                                        @click="toggleFeatured(item)"
                                    >
                                        <Star
                                            class="h-3.5 w-3.5"
                                            :class="{
                                                'fill-current':
                                                    item.is_featured,
                                            }"
                                        />
                                    </button>
                                </div>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="line-clamp-1 text-sm font-extrabold text-zinc-900 dark:text-white"
                                >
                                    {{ item.title }}
                                </h3>
                                <p
                                    class="mt-0.5 text-[11px] font-semibold text-amber-700 dark:text-amber-400"
                                >
                                    {{ item.period || 'Masa Kasukapuraan' }} •
                                    {{ item.location || 'Tasikmalaya' }}
                                </p>
                                <p
                                    class="mt-2 line-clamp-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ item.summary || item.description }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-between border-t border-zinc-100 p-3 dark:border-zinc-800"
                        >
                            <span class="text-[10px] text-zinc-400">
                                Tokoh: {{ item.figure || '-' }}
                            </span>
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    class="rounded-lg border border-zinc-200 p-1.5 text-zinc-600 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300"
                                    title="Edit"
                                    @click="openEditModal(item)"
                                >
                                    <Edit2 class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    type="button"
                                    class="rounded-lg border border-rose-200 bg-rose-50 p-1.5 text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40"
                                    title="Hapus"
                                    @click="confirmDelete(item)"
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
                                    ? 'Edit Item Galeri'
                                    : 'Tambah Item Galeri Baru'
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
                                Judul Item Galeri
                            </label>
                            <input
                                v-model="form.title"
                                type="text"
                                required
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Contoh: Naskah Asli Babad Sukapura"
                            />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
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
                                        v-for="c in categories.filter(
                                            (x) => x.value !== 'all',
                                        )"
                                        :key="c.value"
                                        :value="c.value"
                                    >
                                        {{ c.label }}
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Periode / Tahun
                                </label>
                                <input
                                    v-model="form.period"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: 1632 Masehi"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Lokasi / Tempat Arsip
                                </label>
                                <input
                                    v-model="form.location"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Bale Kasepuhan Sukapura"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Tokoh Terkait
                                </label>
                                <input
                                    v-model="form.figure"
                                    type="text"
                                    class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: R.N. Wirawangsa"
                                />
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                URL Gambar Foto
                            </label>
                            <input
                                v-model="form.image_url"
                                type="text"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="/images/hero-poster.jpg"
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Ringkasan Singkat
                            </label>
                            <textarea
                                v-model="form.summary"
                                rows="3"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan ringkasan deskripsi arsip..."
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
                                        : 'Tambah Galeri'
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
                        Hapus Item Galeri?
                    </h3>
                    <p class="mt-1 text-xs text-zinc-500">
                        Item galeri ini akan dihapus permanen dari khazanah
                        digital KWS.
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
