<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    Check,
    CheckCircle2,
    Clock,
    Edit2,
    ExternalLink,
    Eye,
    Image as ImageIcon,
    Inbox,
    MessageCircle,
    Pin,
    Plus,
    RefreshCw,
    Search,
    Star,
    Trash2,
    UploadCloud,
    User,
    X,
    XCircle,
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
    status?: 'approved' | 'pending' | 'rejected' | string | null;
    submitted_by?: string | null;
    submitter_phone?: string | null;
    submitter_lineage?: string | null;
    rejection_reason?: string | null;
    created_at?: string;
}

const props = defineProps<{
    galleryItems: GalleryItem[];
    counts?: {
        all: number;
        approved: number;
        pending: number;
        rejected: number;
    };
}>();

const isMobileSidebarOpen = ref(false);

// Active Tab: 'published' (Koleksi Terbit) vs 'submissions' (Respon Titipan Kenangan Wargi)
const activeTab = ref<'published' | 'submissions'>('published');

// Submissions filter: 'all' | 'pending' | 'approved' | 'rejected'
const submissionFilter = ref<'all' | 'pending' | 'approved' | 'rejected'>(
    'all',
);

const searchQuery = ref('');
const activeCategory = ref('all');

// Modal State
const isModalOpen = ref(false);
const isEditing = ref(false);
const editingId = ref<number | null>(null);

// Delete confirmation modal
const isDeleteConfirmOpen = ref(false);
const itemToDelete = ref<GalleryItem | null>(null);

// Detailed Review Modal
const isReviewModalOpen = ref(false);
const itemToReview = ref<GalleryItem | null>(null);

// Rejection Reason Modal
const isRejectModalOpen = ref(false);
const itemToReject = ref<GalleryItem | null>(null);
const rejectionForm = useForm({
    status: 'rejected',
    rejection_reason: '',
});

const isProcessingAction = ref(false);

const categories = [
    { value: 'all', label: 'Semua Kategori' },
    { value: 'situs', label: 'Situs & Kabuyutan' },
    { value: 'naskah', label: 'Naskah & Piagam Kuno' },
    { value: 'pusaka', label: 'Pusaka & Artefak' },
    { value: 'foto_lawas', label: 'Foto Lawas Menak' },
    { value: 'silaturahmi', label: 'Silaturahmi Akbar' },
];

const imagePreview = ref<string | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);
const isDragging = ref(false);
const showManualUrl = ref(false);

const form = useForm<{
    title: string;
    category: string;
    period: string;
    location: string;
    badge: string;
    summary: string;
    description: string;
    figure: string;
    image: File | null;
    image_url: string;
    is_featured: boolean;
    status: string;
    submitted_by: string;
    submitter_phone: string;
    submitter_lineage: string;
    rejection_reason: string;
}>({
    title: '',
    category: 'situs',
    period: '',
    location: '',
    badge: 'Situs & Kabuyutan',
    summary: '',
    description: '',
    figure: '',
    image: null,
    image_url: '',
    is_featured: true,
    status: 'approved',
    submitted_by: '',
    submitter_phone: '',
    submitter_lineage: '',
    rejection_reason: '',
});

function triggerFileInput() {
    fileInputRef.value?.click();
}

function handleFileSelect(e: Event) {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        setFile(target.files[0]);
    }
}

function handleDrop(e: DragEvent) {
    isDragging.value = false;
    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
        const file = e.dataTransfer.files[0];
        if (file.type.startsWith('image/')) {
            setFile(file);
        }
    }
}

function setFile(file: File) {
    form.image = file;
    imagePreview.value = URL.createObjectURL(file);
    showManualUrl.value = false;
}

function removeSelectedImage() {
    form.image = null;
    imagePreview.value = null;
    form.image_url = '';
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
}

// Computations
const allItems = computed(() => props.galleryItems || []);

const pendingSubmissionsCount = computed(() => {
    return allItems.value.filter((i) => i.status === 'pending').length;
});

const approvedItems = computed(() => {
    return allItems.value.filter((i) => i.status === 'approved' || !i.status);
});

// Items displayed in the 'published' tab
const filteredPublishedItems = computed(() => {
    let list = approvedItems.value;
    if (activeCategory.value !== 'all') {
        list = list.filter((i) => i.category === activeCategory.value);
    }
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(
            (i) =>
                i.title.toLowerCase().includes(q) ||
                (i.summary && i.summary.toLowerCase().includes(q)) ||
                (i.location && i.location.toLowerCase().includes(q)) ||
                (i.submitted_by && i.submitted_by.toLowerCase().includes(q)),
        );
    }
    return list;
});

// Submissions items: either has submitted_by or status is pending/rejected or belongs to submissions
const allSubmissionItems = computed(() => {
    return allItems.value.filter(
        (i) =>
            i.submitted_by || i.status === 'pending' || i.status === 'rejected',
    );
});

const filteredSubmissions = computed(() => {
    let list = allSubmissionItems.value;
    if (submissionFilter.value !== 'all') {
        list = list.filter((i) => i.status === submissionFilter.value);
    }
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(
            (i) =>
                i.title.toLowerCase().includes(q) ||
                (i.submitted_by && i.submitted_by.toLowerCase().includes(q)) ||
                (i.submitter_lineage &&
                    i.submitter_lineage.toLowerCase().includes(q)) ||
                (i.submitter_phone &&
                    i.submitter_phone.toLowerCase().includes(q)) ||
                (i.description && i.description.toLowerCase().includes(q)),
        );
    }
    return list;
});

// Helper for WhatsApp Link
function getWhatsAppUrl(phone?: string | null, title?: string | null) {
    if (!phone) return '#';
    let clean = phone.replace(/[^0-9]/g, '');
    if (clean.startsWith('0')) {
        clean = '62' + clean.slice(1);
    } else if (!clean.startsWith('62')) {
        clean = '62' + clean;
    }
    const message = encodeURIComponent(
        `Sampurasun wargi Kasukapuraan, mengenai titipan kenangan "${title || 'Arsip Keluarga'}" yang Anda kirimkan ke Kumpulan Wargi Sukapura (KWS)...`,
    );
    return `https://wa.me/${clean}?text=${message}`;
}

// Moderation Actions
function updateStatus(
    item: GalleryItem,
    newStatus: 'approved' | 'pending' | 'rejected',
    reason?: string,
) {
    isProcessingAction.value = true;
    router.patch(
        route('superadmin.gallery.update-status', item.id),
        {
            status: newStatus,
            rejection_reason: reason || null,
        },
        {
            preserveScroll: true,
            onFinish: () => {
                isProcessingAction.value = false;
                if (itemToReview.value && itemToReview.value.id === item.id) {
                    itemToReview.value.status = newStatus;
                    if (reason) itemToReview.value.rejection_reason = reason;
                }
            },
        },
    );
}

function openReviewModal(item: GalleryItem) {
    itemToReview.value = item;
    isReviewModalOpen.value = true;
}

function openRejectModal(item: GalleryItem) {
    itemToReject.value = item;
    rejectionForm.rejection_reason = item.rejection_reason || '';
    isRejectModalOpen.value = true;
}

function submitRejection() {
    if (!itemToReject.value) return;
    rejectionForm.patch(
        route('superadmin.gallery.update-status', itemToReject.value.id),
        {
            preserveScroll: true,
            onSuccess: () => {
                isRejectModalOpen.value = false;
                if (
                    itemToReview.value &&
                    itemToReview.value.id === itemToReject.value?.id
                ) {
                    itemToReview.value.status = 'rejected';
                    itemToReview.value.rejection_reason =
                        rejectionForm.rejection_reason;
                }
                itemToReject.value = null;
            },
        },
    );
}

function openCreateModal() {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.category =
        activeCategory.value === 'all' ? 'situs' : activeCategory.value;
    form.image = null;
    form.image_url = '';
    form.is_featured = true;
    form.status = 'approved';
    imagePreview.value = null;
    showManualUrl.value = false;
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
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
    form.image = null;
    form.image_url = item.image_url || '';
    form.is_featured = !!item.is_featured;
    form.status = item.status || 'approved';
    form.submitted_by = item.submitted_by || '';
    form.submitter_phone = item.submitter_phone || '';
    form.submitter_lineage = item.submitter_lineage || '';
    form.rejection_reason = item.rejection_reason || '';
    imagePreview.value = item.image_url || null;
    showManualUrl.value = false;
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
    isModalOpen.value = true;
}

function submitForm() {
    if (isEditing.value && editingId.value) {
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(route('superadmin.gallery.update', editingId.value), {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => {
                isModalOpen.value = false;
            },
        });
    } else {
        form.post(route('superadmin.gallery.store'), {
            preserveScroll: true,
            forceFormData: true,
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
    const deletedId = itemToDelete.value.id;
    router.delete(route('superadmin.gallery.destroy', deletedId), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleteConfirmOpen.value = false;
            if (itemToReview.value && itemToReview.value.id === deletedId) {
                isReviewModalOpen.value = false;
            }
            itemToDelete.value = null;
        },
    });
}
</script>

<template>
    <Head title="Galeri & Titipan Kenangan Wargi" />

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
                subtitle="Pusat kelola koleksi foto situs, piagam kuno, dan moderasi ACC titipan kenangan wargi."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Header & Primary Action Bar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#1B4D20] text-white shadow-sm dark:bg-[#F5B800] dark:text-zinc-950"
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
                                    class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                                >
                                    {{ allItems.length }} Total Arsip
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Kelola koleksi terbit dan verifikasi kiriman
                                titipan kenangan dari wargi keluarga besar.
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

                <!-- MAIN NAVIGATION TABS (Koleksi Terbit vs Respon Titipan Kenangan Wargi) -->
                <div
                    class="mb-6 flex flex-wrap items-center gap-2 border-b border-zinc-200 pb-3 dark:border-zinc-800"
                >
                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition"
                        :class="[
                            activeTab === 'published'
                                ? 'bg-[#1B4D20] text-white shadow-sm dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'bg-white text-zinc-600 hover:bg-zinc-100 dark:bg-zinc-900 dark:text-zinc-300',
                        ]"
                        @click="activeTab = 'published'"
                    >
                        <ImageIcon class="h-4 w-4" />
                        <span>Koleksi Galeri Terbit</span>
                        <span
                            class="rounded-full px-2 py-0.5 text-[10px] font-black"
                            :class="[
                                activeTab === 'published'
                                    ? 'bg-white/20 text-white dark:bg-zinc-900/40 dark:text-zinc-950'
                                    : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400',
                            ]"
                        >
                            {{ approvedItems.length }}
                        </span>
                    </button>

                    <button
                        type="button"
                        class="relative flex items-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition"
                        :class="[
                            activeTab === 'submissions'
                                ? 'bg-[#1B4D20] text-white shadow-sm dark:bg-[#F5B800] dark:text-zinc-950'
                                : 'bg-white text-zinc-600 hover:bg-zinc-100 dark:bg-zinc-900 dark:text-zinc-300',
                        ]"
                        @click="activeTab = 'submissions'"
                    >
                        <Inbox class="h-4 w-4" />
                        <span>Respon Titipan Kenangan Wargi</span>
                        <span
                            v-if="pendingSubmissionsCount > 0"
                            class="shadow-xs animate-pulse rounded-full bg-amber-500 px-2 py-0.5 text-[10px] font-black text-zinc-950"
                        >
                            {{ pendingSubmissionsCount }} Menunggu ACC
                        </span>
                        <span
                            v-else
                            class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                            :class="[
                                activeTab === 'submissions'
                                    ? 'bg-white/20 text-white dark:bg-zinc-900/40 dark:text-zinc-950'
                                    : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400',
                            ]"
                        >
                            {{ allSubmissionItems.length }}
                        </span>
                    </button>
                </div>

                <!-- ================= TAB 1: KOLEKSI TERBIT ================= -->
                <div v-if="activeTab === 'published'">
                    <!-- Filters & Search for Published Items -->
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
                        v-if="filteredPublishedItems.length > 0"
                        class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                    >
                        <div
                            v-for="item in filteredPublishedItems"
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
                                                item.category_label ||
                                                item.category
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
                                                    'fill-current':
                                                        item.is_pinned,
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
                                    <div
                                        v-if="item.submitted_by"
                                        class="mb-1.5 flex items-center gap-1.5 text-[10px] font-semibold text-emerald-700 dark:text-emerald-400"
                                    >
                                        <User class="h-3 w-3" />
                                        <span
                                            >Titipan:
                                            {{ item.submitted_by }}</span
                                        >
                                    </div>
                                    <h3
                                        class="line-clamp-1 text-sm font-extrabold text-zinc-900 dark:text-white"
                                    >
                                        {{ item.title }}
                                    </h3>
                                    <p
                                        class="mt-0.5 text-[11px] font-semibold text-amber-700 dark:text-amber-400"
                                    >
                                        {{ item.period || 'Masa Kasukapuraan' }}
                                        •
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
                                        title="Lihat Detail Lengkap"
                                        @click="openReviewModal(item)"
                                    >
                                        <Eye class="h-3.5 w-3.5" />
                                    </button>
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

                    <!-- Empty state -->
                    <div
                        v-else
                        class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <ImageIcon
                            class="h-12 w-12 text-zinc-300 dark:text-zinc-600"
                        />
                        <h3
                            class="mt-3 text-sm font-bold text-zinc-800 dark:text-zinc-200"
                        >
                            Tidak Ada Arsip Galeri
                        </h3>
                        <p
                            class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            Belum ada item galeri terbit untuk filter kategori
                            atau kata kunci ini.
                        </p>
                    </div>
                </div>

                <!-- ================= TAB 2: RESPON TITIPAN KENANGAN WARGI ================= -->
                <div v-else-if="activeTab === 'submissions'">
                    <!-- Info Banner -->
                    <div
                        class="mb-6 flex items-start gap-3 rounded-3xl border border-amber-200/80 bg-amber-50/70 p-4 text-xs text-amber-900 dark:border-amber-900/40 dark:bg-amber-950/20 dark:text-amber-200"
                    >
                        <AlertCircle
                            class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400"
                        />
                        <div class="space-y-1">
                            <p class="font-bold">
                                Moderasi Titipan Kenangan Wargi Sukapura
                            </p>
                            <p class="text-amber-800/90 dark:text-amber-300/90">
                                Wargi dapat menitipkan foto kenangan keluarga &
                                naskah silsilah melalui tombol
                                <strong>"+ Titipkan Kenangan"</strong> di
                                halaman publik <code>/galeri</code>. Periksa
                                cerita, trah, foto, dan kontak penyetor di bawah
                                ini. Klik <strong>ACC / Setujui</strong> untuk
                                menerbitkan foto ke galeri publik atau
                                <strong>Tolak</strong> jika tidak sesuai
                                kriteria.
                            </p>
                        </div>
                    </div>

                    <!-- Submissions Sub-Filters & Search -->
                    <div
                        class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button
                                type="button"
                                class="rounded-xl px-3 py-1.5 text-xs font-bold transition"
                                :class="[
                                    submissionFilter === 'all'
                                        ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400',
                                ]"
                                @click="submissionFilter = 'all'"
                            >
                                Semua Respon ({{ allSubmissionItems.length }})
                            </button>
                            <button
                                type="button"
                                class="flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-bold transition"
                                :class="[
                                    submissionFilter === 'pending'
                                        ? 'shadow-xs bg-amber-500 text-zinc-950 ring-1 ring-amber-400'
                                        : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400',
                                ]"
                                @click="submissionFilter = 'pending'"
                            >
                                <Clock class="h-3.5 w-3.5" />
                                <span
                                    >Menunggu ACC ({{
                                        pendingSubmissionsCount
                                    }})</span
                                >
                            </button>
                            <button
                                type="button"
                                class="flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-bold transition"
                                :class="[
                                    submissionFilter === 'approved'
                                        ? 'shadow-xs bg-emerald-600 text-white'
                                        : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400',
                                ]"
                                @click="submissionFilter = 'approved'"
                            >
                                <CheckCircle2 class="h-3.5 w-3.5" />
                                <span
                                    >Disetujui / Terbit ({{
                                        allSubmissionItems.filter(
                                            (i) => i.status === 'approved',
                                        ).length
                                    }})</span
                                >
                            </button>
                            <button
                                type="button"
                                class="flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-bold transition"
                                :class="[
                                    submissionFilter === 'rejected'
                                        ? 'shadow-xs bg-rose-600 text-white'
                                        : 'border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400',
                                ]"
                                @click="submissionFilter = 'rejected'"
                            >
                                <XCircle class="h-3.5 w-3.5" />
                                <span
                                    >Ditolak ({{
                                        allSubmissionItems.filter(
                                            (i) => i.status === 'rejected',
                                        ).length
                                    }})</span
                                >
                            </button>
                        </div>

                        <div class="relative w-full sm:w-72">
                            <Search
                                class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                            />
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Cari nama penyetor, trah, judul..."
                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white py-2 pl-9 pr-3 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                            />
                        </div>
                    </div>

                    <!-- Submissions Cards Grid -->
                    <div
                        v-if="filteredSubmissions.length > 0"
                        class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3"
                    >
                        <div
                            v-for="item in filteredSubmissions"
                            :key="item.id"
                            class="shadow-xs flex flex-col justify-between overflow-hidden rounded-3xl border bg-white transition hover:shadow-md dark:bg-zinc-900"
                            :class="[
                                item.status === 'pending'
                                    ? 'border-amber-300/80 ring-1 ring-amber-400/30 dark:border-amber-700/60'
                                    : item.status === 'approved'
                                      ? 'border-emerald-200 dark:border-emerald-900/40'
                                      : 'border-rose-200 dark:border-rose-900/40',
                            ]"
                        >
                            <div>
                                <!-- Image & Status Header -->
                                <div
                                    class="relative aspect-video w-full overflow-hidden bg-zinc-100 dark:bg-zinc-800"
                                >
                                    <img
                                        :src="
                                            item.image_url ||
                                            '/images/hero-poster.jpg'
                                        "
                                        :alt="item.title"
                                        class="h-full w-full object-cover"
                                    />
                                    <!-- Status Pill -->
                                    <div class="absolute left-3 top-3">
                                        <span
                                            v-if="item.status === 'pending'"
                                            class="flex items-center gap-1 rounded-lg bg-amber-500 px-2.5 py-1 text-[11px] font-black text-zinc-950 shadow-md ring-1 ring-amber-300"
                                        >
                                            <Clock class="h-3.5 w-3.5" />
                                            <span>Menunggu ACC</span>
                                        </span>
                                        <span
                                            v-else-if="
                                                item.status === 'approved'
                                            "
                                            class="flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-black text-white shadow-md"
                                        >
                                            <CheckCircle2 class="h-3.5 w-3.5" />
                                            <span>Disetujui / Terbit</span>
                                        </span>
                                        <span
                                            v-else-if="
                                                item.status === 'rejected'
                                            "
                                            class="flex items-center gap-1 rounded-lg bg-rose-600 px-2.5 py-1 text-[11px] font-black text-white shadow-md"
                                        >
                                            <XCircle class="h-3.5 w-3.5" />
                                            <span>Ditolak</span>
                                        </span>
                                    </div>

                                    <!-- Category Pill -->
                                    <div class="absolute right-3 top-3">
                                        <span
                                            class="backdrop-blur-xs rounded-lg bg-black/60 px-2.5 py-1 text-[10px] font-bold text-white"
                                        >
                                            {{
                                                item.category_label ||
                                                item.category
                                            }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Body Info -->
                                <div class="p-5">
                                    <!-- Submitter Details Box -->
                                    <div
                                        class="mb-3 rounded-2xl border border-zinc-100 bg-[#F8FAF7] p-3 text-xs dark:border-zinc-800 dark:bg-zinc-800/60"
                                    >
                                        <div
                                            class="flex items-center justify-between"
                                        >
                                            <div
                                                class="flex items-center gap-2"
                                            >
                                                <div
                                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-[#1B4D20]/10 font-black text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                >
                                                    <User class="h-3.5 w-3.5" />
                                                </div>
                                                <div>
                                                    <p
                                                        class="font-extrabold text-zinc-900 dark:text-white"
                                                    >
                                                        {{
                                                            item.submitted_by ||
                                                            'Anonim / Wargi'
                                                        }}
                                                    </p>
                                                    <p
                                                        class="text-[10px] text-zinc-500"
                                                    >
                                                        Trah:
                                                        <span
                                                            class="font-semibold text-[#1B4D20] dark:text-[#F5B800]"
                                                            >{{
                                                                item.submitter_lineage ||
                                                                'Tidak dicantumkan'
                                                            }}</span
                                                        >
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- WA Contact Button -->
                                            <a
                                                v-if="item.submitter_phone"
                                                :href="
                                                    getWhatsAppUrl(
                                                        item.submitter_phone,
                                                        item.title,
                                                    )
                                                "
                                                target="_blank"
                                                class="shadow-2xs flex items-center gap-1 rounded-xl bg-emerald-600 px-2.5 py-1 text-[10px] font-bold text-white hover:bg-emerald-700"
                                                title="Chat via WhatsApp"
                                            >
                                                <MessageCircle
                                                    class="h-3 w-3"
                                                />
                                                <span>Chat WA</span>
                                            </a>
                                        </div>
                                    </div>

                                    <h3
                                        class="text-sm font-black text-zinc-900 dark:text-white"
                                    >
                                        {{ item.title }}
                                    </h3>
                                    <p
                                        class="mt-0.5 text-[11px] font-semibold text-amber-700 dark:text-amber-400"
                                    >
                                        {{ item.period || 'Masa Kasukapuraan' }}
                                        • {{ item.location || 'Tasikmalaya' }}
                                    </p>
                                    <p
                                        class="mt-2 line-clamp-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                    >
                                        {{
                                            item.description ||
                                            item.summary ||
                                            'Tidak ada deskripsi cerita.'
                                        }}
                                    </p>

                                    <!-- Rejection Reason if any -->
                                    <div
                                        v-if="
                                            item.status === 'rejected' &&
                                            item.rejection_reason
                                        "
                                        class="mt-3 rounded-xl border border-rose-200 bg-rose-50/70 p-2.5 text-[11px] text-rose-800 dark:border-rose-900/40 dark:bg-rose-950/20 dark:text-rose-300"
                                    >
                                        <span class="font-bold"
                                            >Alasan Penolakan:</span
                                        >
                                        {{ item.rejection_reason }}
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Actions: ACC, Tolak, Review -->
                            <div
                                class="border-t border-zinc-100 bg-zinc-50/50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <div
                                    class="flex flex-wrap items-center justify-between gap-2"
                                >
                                    <button
                                        type="button"
                                        class="shadow-2xs flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                        @click="openReviewModal(item)"
                                    >
                                        <Eye
                                            class="h-3.5 w-3.5 text-zinc-500"
                                        />
                                        <span>Review Lengkap</span>
                                    </button>

                                    <div class="flex items-center gap-2">
                                        <!-- Tombol ACC jika belum approved -->
                                        <button
                                            v-if="item.status !== 'approved'"
                                            type="button"
                                            :disabled="isProcessingAction"
                                            class="shadow-xs flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-black text-white hover:bg-emerald-700 active:scale-95"
                                            title="Setujui dan terbitkan ke galeri publik"
                                            @click="
                                                updateStatus(item, 'approved')
                                            "
                                        >
                                            <Check class="h-3.5 w-3.5" />
                                            <span>Setujui (ACC)</span>
                                        </button>

                                        <!-- Tombol Tolak jika belum rejected -->
                                        <button
                                            v-if="item.status !== 'rejected'"
                                            type="button"
                                            :disabled="isProcessingAction"
                                            class="shadow-xs flex items-center gap-1.5 rounded-xl bg-rose-600 px-3.5 py-2 text-xs font-black text-white hover:bg-rose-700 active:scale-95"
                                            title="Tolak titipan kenangan ini"
                                            @click="openRejectModal(item)"
                                        >
                                            <X class="h-3.5 w-3.5" />
                                            <span>Tolak</span>
                                        </button>

                                        <!-- Jika sudah approved, bisa unpublish/pending kembali -->
                                        <button
                                            v-if="item.status === 'approved'"
                                            type="button"
                                            :disabled="isProcessingAction"
                                            class="flex items-center gap-1 rounded-xl border border-zinc-200 bg-white px-2.5 py-2 text-[11px] font-bold text-zinc-600 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                            title="Tarik kembali dari publik menjadi status pending"
                                            @click="
                                                updateStatus(item, 'pending')
                                            "
                                        >
                                            <Clock class="h-3 w-3" />
                                            <span>Tarik</span>
                                        </button>

                                        <!-- Delete -->
                                        <button
                                            type="button"
                                            class="rounded-xl border border-rose-200 bg-white p-2 text-rose-600 hover:bg-rose-50 dark:border-rose-900/40 dark:bg-zinc-800"
                                            title="Hapus berkas ini secara permanen"
                                            @click="confirmDelete(item)"
                                        >
                                            <Trash2 class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty state -->
                    <div
                        v-else
                        class="flex flex-col items-center justify-center rounded-3xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <Inbox
                            class="h-12 w-12 text-zinc-300 dark:text-zinc-600"
                        />
                        <h3
                            class="mt-3 text-sm font-bold text-zinc-800 dark:text-zinc-200"
                        >
                            Belum Ada Respon Titipan Kenangan
                        </h3>
                        <p
                            class="mt-1 max-w-sm text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            Ketika wargi mengirimkan foto kenangan dari form
                            publik <code>/galeri</code>, pengajuan akan masuk ke
                            sini untuk Anda kurasi dan ACC.
                        </p>
                    </div>
                </div>
            </main>

            <AdminFooter class="mt-auto" />
        </div>
    </div>

    <!-- DETAIL REVIEW MODAL -->
    <Teleport to="body">
        <div
            v-if="isReviewModalOpen && itemToReview"
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
        >
            <div
                class="backdrop-blur-xs fixed inset-0 bg-black/70 transition-opacity"
                @click="isReviewModalOpen = false"
            />
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative my-8 w-full max-w-2xl rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2">
                            <h2
                                class="text-base font-black text-zinc-900 dark:text-white"
                            >
                                Review Titipan Kenangan Wargi
                            </h2>
                            <span
                                v-if="itemToReview.status === 'pending'"
                                class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950/60 dark:text-amber-300"
                            >
                                Menunggu ACC
                            </span>
                            <span
                                v-else-if="itemToReview.status === 'approved'"
                                class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300"
                            >
                                Disetujui (Terbit)
                            </span>
                            <span
                                v-else-if="itemToReview.status === 'rejected'"
                                class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-800 dark:bg-rose-950/60 dark:text-rose-300"
                            >
                                Ditolak
                            </span>
                        </div>
                        <button
                            type="button"
                            class="rounded-lg p-1 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200"
                            @click="isReviewModalOpen = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="mt-4 space-y-4">
                        <!-- Big Image Preview -->
                        <div
                            class="relative overflow-hidden rounded-2xl bg-zinc-950"
                        >
                            <img
                                :src="
                                    itemToReview.image_url ||
                                    '/images/hero-poster.jpg'
                                "
                                :alt="itemToReview.title"
                                class="max-h-96 w-full object-contain"
                            />
                        </div>

                        <!-- Submitter Info Grid -->
                        <div
                            class="grid grid-cols-1 gap-3 rounded-2xl border border-zinc-200/80 bg-[#F8FAF7] p-4 text-xs dark:border-zinc-800 dark:bg-zinc-800/50 sm:grid-cols-3"
                        >
                            <div>
                                <span
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                    >Nama Penyetor</span
                                >
                                <span
                                    class="font-extrabold text-zinc-900 dark:text-white"
                                    >{{
                                        itemToReview.submitted_by ||
                                        'Wargi Kasukapuraan'
                                    }}</span
                                >
                            </div>
                            <div>
                                <span
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                    >Garis Silsilah / Trah</span
                                >
                                <span
                                    class="font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                    >{{
                                        itemToReview.submitter_lineage || '-'
                                    }}</span
                                >
                            </div>
                            <div>
                                <span
                                    class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                    >Kontak WhatsApp</span
                                >
                                <div class="mt-0.5 flex items-center gap-1.5">
                                    <span
                                        class="font-medium text-zinc-700 dark:text-zinc-300"
                                        >{{
                                            itemToReview.submitter_phone || '-'
                                        }}</span
                                    >
                                    <a
                                        v-if="itemToReview.submitter_phone"
                                        :href="
                                            getWhatsAppUrl(
                                                itemToReview.submitter_phone,
                                                itemToReview.title,
                                            )
                                        "
                                        target="_blank"
                                        class="rounded-lg bg-emerald-600 px-2 py-0.5 text-[10px] font-bold text-white hover:bg-emerald-700"
                                    >
                                        Chat WA
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Details Content -->
                        <div>
                            <h3
                                class="text-base font-black text-zinc-900 dark:text-white"
                            >
                                {{ itemToReview.title }}
                            </h3>
                            <p
                                class="mt-0.5 text-xs font-semibold text-amber-700 dark:text-amber-400"
                            >
                                {{
                                    itemToReview.category_label ||
                                    itemToReview.category
                                }}
                                •
                                {{ itemToReview.period || 'Masa Kasukapuraan' }}
                                • {{ itemToReview.location || 'Tasikmalaya' }}
                            </p>
                            <div
                                class="mt-3 rounded-2xl border border-zinc-100 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-950"
                            >
                                <span
                                    class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                    >Narasi & Kisah Kenangan</span
                                >
                                <p
                                    class="whitespace-pre-line text-xs leading-relaxed text-zinc-700 dark:text-zinc-300"
                                >
                                    {{
                                        itemToReview.description ||
                                        itemToReview.summary ||
                                        'Tidak ada catatan narasi yang disertakan.'
                                    }}
                                </p>
                            </div>

                            <div
                                v-if="
                                    itemToReview.status === 'rejected' &&
                                    itemToReview.rejection_reason
                                "
                                class="mt-3 rounded-2xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-800 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                            >
                                <span class="font-bold"
                                    >Catatan Penolakan:</span
                                >
                                {{ itemToReview.rejection_reason }}
                            </div>
                        </div>

                        <!-- Modal Actions Footer -->
                        <div
                            class="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800"
                        >
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    class="rounded-xl border border-zinc-200 px-4 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200"
                                    @click="isReviewModalOpen = false"
                                >
                                    Tutup
                                </button>
                                <button
                                    type="button"
                                    class="rounded-xl border border-zinc-200 px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200"
                                    title="Edit Informasi"
                                    @click="
                                        openEditModal(itemToReview);
                                        isReviewModalOpen = false;
                                    "
                                >
                                    <Edit2 class="h-3.5 w-3.5" />
                                </button>
                            </div>

                            <div class="flex items-center gap-2">
                                <button
                                    v-if="itemToReview.status !== 'rejected'"
                                    type="button"
                                    :disabled="isProcessingAction"
                                    class="flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-black text-white hover:bg-rose-700 active:scale-95"
                                    @click="openRejectModal(itemToReview)"
                                >
                                    <X class="h-4 w-4" />
                                    <span>Tolak Pengajuan</span>
                                </button>
                                <button
                                    v-if="itemToReview.status !== 'approved'"
                                    type="button"
                                    :disabled="isProcessingAction"
                                    class="flex items-center gap-1.5 rounded-xl bg-emerald-600 px-5 py-2 text-xs font-black text-white shadow-sm hover:bg-emerald-700 active:scale-95"
                                    @click="
                                        updateStatus(itemToReview, 'approved')
                                    "
                                >
                                    <Check class="h-4 w-4" />
                                    <span
                                        >Setujui & Terbitkan ke Publik
                                        (ACC)</span
                                    >
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>

    <!-- REJECTION REASON MODAL -->
    <Teleport to="body">
        <div
            v-if="isRejectModalOpen && itemToReject"
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
        >
            <div
                class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                @click="isRejectModalOpen = false"
            />
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative my-8 w-full max-w-md rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800"
                    >
                        <h3
                            class="text-base font-black text-rose-600 dark:text-rose-400"
                        >
                            Tolak Titipan Kenangan
                        </h3>
                        <button
                            type="button"
                            class="rounded-lg p-1 text-zinc-400 hover:text-zinc-700"
                            @click="isRejectModalOpen = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="mt-4 space-y-3">
                        <p class="text-xs text-zinc-600 dark:text-zinc-400">
                            Anda akan menolak pengajuan
                            <strong>"{{ itemToReject.title }}"</strong> oleh
                            {{ itemToReject.submitted_by || 'wargi' }}. Berikan
                            alasan penolakan agar tercatat rapi:
                        </p>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Alasan Penolakan (Opsional)
                            </label>
                            <textarea
                                v-model="rejectionForm.rejection_reason"
                                rows="3"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Contoh: Foto tidak fokus / data tokoh belum terverifikasi dengan data trah Sukapura..."
                            />
                        </div>

                        <div
                            class="mt-6 flex items-center justify-end gap-3 pt-2"
                        >
                            <button
                                type="button"
                                class="rounded-xl border border-zinc-200 px-4 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-200"
                                @click="isRejectModalOpen = false"
                            >
                                Batal
                            </button>
                            <button
                                type="button"
                                :disabled="rejectionForm.processing"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2 text-xs font-black text-white hover:bg-rose-700"
                                @click="submitRejection"
                            >
                                <RefreshCw
                                    v-if="rejectionForm.processing"
                                    class="h-3.5 w-3.5 animate-spin"
                                />
                                <span>Konfirmasi Tolak</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>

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

                        <!-- Unggah Foto / Berkas Galeri -->
                        <div>
                            <div class="flex items-center justify-between">
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Unggah Foto Galeri
                                </label>
                                <button
                                    type="button"
                                    class="text-[10px] font-medium text-zinc-500 underline hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200"
                                    @click="showManualUrl = !showManualUrl"
                                >
                                    {{
                                        showManualUrl
                                            ? 'Gunakan Upload File'
                                            : 'Input URL Manual (Opsional)'
                                    }}
                                </button>
                            </div>

                            <!-- Area Upload File (Default Utama) -->
                            <div v-if="!showManualUrl" class="mt-1.5">
                                <!-- Tampilan Preview Bila Foto Terpilih / Ada -->
                                <div
                                    v-if="imagePreview"
                                    class="relative overflow-hidden rounded-2xl border border-zinc-200 bg-zinc-50 p-2.5 dark:border-zinc-700 dark:bg-zinc-800/60"
                                >
                                    <div
                                        class="relative flex h-44 w-full items-center justify-center overflow-hidden rounded-xl bg-zinc-900/90"
                                    >
                                        <img
                                            :src="imagePreview"
                                            alt="Preview Foto Galeri"
                                            class="h-full w-full object-contain"
                                        />
                                        <div
                                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"
                                        />
                                        <span
                                            class="backdrop-blur-xs absolute bottom-2.5 left-3 max-w-[70%] truncate rounded-lg bg-black/60 px-2.5 py-1 text-[11px] font-semibold text-white"
                                        >
                                            {{
                                                form.image
                                                    ? form.image.name
                                                    : form.image_url ||
                                                      'Foto Terpilih'
                                            }}
                                        </span>
                                    </div>
                                    <div
                                        class="mt-2.5 flex items-center justify-end gap-2 px-1"
                                    >
                                        <button
                                            type="button"
                                            class="shadow-2xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            @click="triggerFileInput"
                                        >
                                            <UploadCloud
                                                class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                            />
                                            <span>Ganti Foto</span>
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"
                                            @click="removeSelectedImage"
                                        >
                                            <Trash2 class="h-3.5 w-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Area Drag & Drop Saat Kosong -->
                                <div
                                    v-else
                                    class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed p-6 text-center transition"
                                    :class="
                                        isDragging
                                            ? 'border-emerald-500 bg-emerald-50/50 dark:border-emerald-400 dark:bg-emerald-950/20'
                                            : 'border-zinc-300 bg-zinc-50/50 hover:border-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800/30 dark:hover:border-[#F5B800]'
                                    "
                                    @click="triggerFileInput"
                                    @dragover.prevent="isDragging = true"
                                    @dragleave.prevent="isDragging = false"
                                    @drop.prevent="handleDrop"
                                >
                                    <div
                                        class="shadow-xs flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]"
                                    >
                                        <UploadCloud class="h-6 w-6" />
                                    </div>
                                    <p
                                        class="mt-2.5 text-xs font-bold text-zinc-800 dark:text-zinc-200"
                                    >
                                        Pilih berkas foto atau seret ke sini
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-zinc-400">
                                        Mendukung file JPG, PNG, WEBP, GIF
                                        hingga 10 MB
                                    </p>
                                    <button
                                        type="button"
                                        class="shadow-xs mt-3 inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-1.5 text-xs font-bold text-[#1B4D20] ring-1 ring-zinc-200 transition hover:bg-zinc-50 dark:bg-zinc-800 dark:text-[#F5B800] dark:ring-zinc-700"
                                    >
                                        <ImageIcon class="h-3.5 w-3.5" />
                                        <span>Pilih Foto dari Perangkat</span>
                                    </button>
                                </div>

                                <input
                                    ref="fileInputRef"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp,image/jpg,image/gif"
                                    class="hidden"
                                    @change="handleFileSelect"
                                />
                            </div>

                            <!-- Input URL Manual Bila Dibutuhkan -->
                            <div v-else class="mt-1.5">
                                <input
                                    v-model="form.image_url"
                                    type="text"
                                    class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: /images/hero-poster.jpg atau https://..."
                                    @input="imagePreview = form.image_url"
                                />
                                <p class="mt-1 text-[10px] text-zinc-400">
                                    Gunakan jika gambar dihosting di server
                                    eksternal atau URL publik.
                                </p>
                            </div>

                            <p
                                v-if="form.errors.image"
                                class="mt-1.5 text-xs font-medium text-rose-500"
                            >
                                {{ form.errors.image }}
                            </p>
                            <p
                                v-if="form.errors.image_url"
                                class="mt-1.5 text-xs font-medium text-rose-500"
                            >
                                {{ form.errors.image_url }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Ringkasan Singkat
                            </label>
                            <textarea
                                v-model="form.summary"
                                rows="2"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Tuliskan ringkasan deskripsi arsip..."
                            />
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Cerita & Narasi Lengkap
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                class="mt-1.5 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Narasi lengkap mengenai kenangan ini..."
                            />
                        </div>

                        <!-- Moderation & Submitter Fields -->
                        <div
                            class="space-y-3 rounded-2xl border border-zinc-200/80 bg-[#F8FAF7] p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <span
                                class="block text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                Status & Informasi Penyetor (Opsional)
                            </span>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                    >
                                        Status Moderasi
                                    </label>
                                    <select
                                        v-model="form.status"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    >
                                        <option value="approved">
                                            Disetujui / Terbit (Approved)
                                        </option>
                                        <option value="pending">
                                            Menunggu ACC (Pending)
                                        </option>
                                        <option value="rejected">
                                            Ditolak (Rejected)
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                    >
                                        Nama Penyetor
                                    </label>
                                    <input
                                        v-model="form.submitted_by"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: R. Dadan Sukapura"
                                    />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                    >
                                        No. WhatsApp Penyetor
                                    </label>
                                    <input
                                        v-model="form.submitter_phone"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: 081234567890"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                    >
                                        Garis Trah / Silsilah
                                    </label>
                                    <input
                                        v-model="form.submitter_lineage"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-medium text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Trah Wiradadaha III"
                                    />
                                </div>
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
