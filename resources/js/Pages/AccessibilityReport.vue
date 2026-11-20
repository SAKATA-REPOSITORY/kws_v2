<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import {
    Camera,
    CheckCircle2,
    ChevronDown,
    MessageCircle,
    Send,
    Tag,
    Upload,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

const { t } = useLocale();

interface CategoryGroup {
    group: string;
    items: string[];
}

const categoryGroups: CategoryGroup[] = [
    {
        group: 'Tampilan & Keterbacaan Visual',
        items: [
            'Teks Terlalu Kecil / Sulit Dibaca',
            'Kontras Warna Kurang Jelas / Teks Samar',
            'Jenis Font Sulit Dibaca (Butuh Mode Ramah Disleksia)',
            'Spasi Baris Terlalu Rapat / Teks Bertumpuk',
            'Mode Gelap / Terang Terlalu Menyilaukan',
            'Garis Panduan Membaca Kurang Nyaman',
        ],
    },
    {
        group: 'Navigasi, Tombol & Kursor',
        items: [
            'Navigasi Keyboard (Tab / Enter) Tidak Merespons',
            'Indikator Fokus Keyboard Tidak Terlihat',
            'Ukuran Tombol Terlalu Kecil / Sulit Diklik',
            'Kursor Sulit Terlihat / Butuh Ukuran Besar',
            'Tautan Interaktif Tidak Terlihat Jelas',
            'Menu Navigasi Tidak Bisa Dibuka / Ditutup',
        ],
    },
    {
        group: 'Bagan Pohon Silsilah Digital',
        items: [
            'Bagan Silsilah Sulit Diperbesar / Diperkecil (Zoom)',
            'Garis Hubungan Keturunan Kurang Jelas / Membingungkan',
            'Kartu Anggota Keluarga Terpotong / Bertumpuk',
            'Geser Bagan (Pan/Drag) Terasa Lambat / Macet',
            'Detail Gelar & Periode Leluhur Tidak Terbaca',
        ],
    },
    {
        group: 'Alat Bantu Disabilitas & Screen Reader',
        items: [
            'Pembaca Layar (Screen Reader / TalkBack) Tidak Membaca Konten',
            'Gambar / Foto Leluhur Tanpa Deskripsi Teks (Alt Text)',
            'Ikon Tanpa Keterangan Audio untuk Tunanetra',
            'Urutan Pembacaan Layar Meloncat-loncat',
        ],
    },
    {
        group: 'Tampilan Ponsel & Tablet (Mobile)',
        items: [
            'Tampilan Melebar / Terpotong di Layar HP',
            'Jendela Dialog (Pop-up/Modal) Tidak Bisa Ditutup di Ponsel',
            'Formulir Terhalang Keyboard Virtual Ponsel',
            'Rotasi Layar Horizontal / Vertikal Bermasalah',
        ],
    },
    {
        group: 'Bahasa & Glosarium Tradisional',
        items: [
            'Terjemahan Bahasa Sunda Kurang Tepat',
            'Terjemahan Bahasa Inggris Bermasalah',
            'Istilah Silsilah Tradisional Sukapura Membingungkan',
        ],
    },
    {
        group: 'Saran & Lainnya',
        items: [
            'Saran Penambahan Fitur Aksesibilitas Baru',
            'Kendala Aksesibilitas Lainnya',
        ],
    },
];

const selectedCategory = ref(categoryGroups[0].items[0]);

interface LocationOptionGroup {
    group: string;
    items: string[];
}

const locationOptions: LocationOptionGroup[] = [
    {
        group: 'Halaman & Fitur Utama',
        items: [
            'Bagan Pohon Silsilah Keluarga (Tree Diagram)',
            'Pencarian Silsilah & Garis Keturunan',
            'Beranda / Landing Page Utama',
            'Tanya Jawab (FAQ)',
            'Galeri & Khazanah Arsip Foto',
            'Tentang KWS & Sejarah Sukapura',
            'Hubungi Kami / Kontak Sekretariat',
        ],
    },
    {
        group: 'Layanan & Keanggotaan',
        items: [
            'Formulir Pendaftaran Anggota (Wargi)',
            'Formulir Registrasi Kepala Keluarga',
            'Halaman Masuk (Login)',
            'Profil & Pengaturan Akun',
            'Formulir Titip Kenangan / Foto Galeri',
        ],
    },
    {
        group: 'Komponen & Tampilan',
        items: [
            'Menu Navigasi (Header / Bilah Atas)',
            'Bilah Bawah (Footer)',
            'Widget Alat Bantu Aksesibilitas',
            'Tampilan Layar Ponsel (Mobile)',
        ],
    },
    {
        group: 'Pilihan Lainnya',
        items: [
            'Lainnya (Ketik Manual / Spesifik)',
        ],
    },
];

const selectedLocation = ref(locationOptions[0].items[0]);
const customLocation = ref('');
const referrerLocation = ref<string | null>(null);

onMounted(() => {
    if (typeof window !== 'undefined') {
        const urlParams = new URLSearchParams(window.location.search);
        const queryHalaman = urlParams.get('halaman') || urlParams.get('page');
        if (queryHalaman) {
            referrerLocation.value = queryHalaman;
            selectedLocation.value = queryHalaman;
        } else if (document.referrer) {
            try {
                const refUrl = new URL(document.referrer);
                if (refUrl.origin === window.location.origin) {
                    const refPath = refUrl.pathname;
                    if (refPath.includes('galeri')) {
                        referrerLocation.value = 'Galeri & Khazanah Arsip Foto';
                    } else if (refPath.includes('faq')) {
                        referrerLocation.value = 'Tanya Jawab (FAQ)';
                    } else if (refPath.includes('tentang')) {
                        referrerLocation.value = 'Tentang KWS & Sejarah Sukapura';
                    } else if (refPath.includes('kontak')) {
                        referrerLocation.value = 'Hubungi Kami / Kontak Sekretariat';
                    } else if (refPath.includes('register')) {
                        referrerLocation.value = 'Formulir Pendaftaran Anggota (Wargi)';
                    } else if (refPath.includes('login')) {
                        referrerLocation.value = 'Halaman Masuk (Login)';
                    } else if (refPath === '/') {
                        referrerLocation.value = 'Beranda / Landing Page Utama';
                    }

                    if (referrerLocation.value) {
                        selectedLocation.value = `Halaman Asal: ${referrerLocation.value}`;
                    }
                }
            } catch {
                // Ignore
            }
        }
    }
});

const effectiveLocation = computed(() => {
    if (selectedLocation.value === 'Lainnya (Ketik Manual / Spesifik)') {
        return customLocation.value.trim() || 'Bagian / Halaman Lainnya';
    }
    return selectedLocation.value;
});

const description = ref('');
const contactName = ref('');
const contactInfo = ref('');
const screenshotFile = ref<File | null>(null);
const screenshotPreview = ref<string | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);
const uploadError = ref<string | null>(null);

function handleFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    uploadError.value = null;
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        uploadError.value = 'File bukti harus berupa gambar (JPG, PNG, WEBP).';
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        uploadError.value = 'Ukuran gambar maksimal 5 MB.';
        return;
    }

    screenshotFile.value = file;
    screenshotPreview.value = URL.createObjectURL(file);
}

function removeScreenshot() {
    screenshotFile.value = null;
    if (screenshotPreview.value) {
        URL.revokeObjectURL(screenshotPreview.value);
        screenshotPreview.value = null;
    }
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
    uploadError.value = null;
}

const isSubmitted = ref(false);
const isSubmitting = ref(false);

function handleSubmit() {
    if (!description.value.trim()) {
        return;
    }

    isSubmitting.value = true;
    uploadError.value = null;

    const payload: Record<string, any> = {
        category: selectedCategory.value,
        page_url: effectiveLocation.value,
        description: description.value,
        reporter_name: contactName.value,
        reporter_email: contactInfo.value,
        severity: 'normal',
    };

    if (screenshotFile.value) {
        payload.screenshot = screenshotFile.value;
    }

    router.post(
        '/laporkan-masalah',
        payload,
        {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => {
                isSubmitting.value = false;
                isSubmitted.value = true;
            },
            onError: (err: Record<string, string>) => {
                isSubmitting.value = false;
                if (err.screenshot || err.image) {
                    uploadError.value = err.screenshot || err.image;
                }
            },
        },
    );
}

function sendWhatsApp() {
    const hasImageText = screenshotFile.value
        ? `\n- Bukti Gambar: ${screenshotFile.value.name} (terlampir di tiket web)`
        : '';
    const text = `Halo Pengurus KWS, saya ingin melaporkan kendala aksesibilitas di web Silsilah KWS:
- Kategori: ${selectedCategory.value}
- Bagian/Halaman: ${effectiveLocation.value || 'Umum'}
- Kendala: ${description.value || '-'}${hasImageText}
- Pengirim: ${contactName.value || 'Wargi KWS'} (${contactInfo.value || '-'})`;

    const encoded = encodeURIComponent(text);
    window.open(`https://wa.me/?text=${encoded}`, '_blank');
}

function resetForm() {
    isSubmitted.value = false;
    selectedLocation.value = locationOptions[0].items[0];
    customLocation.value = '';
    description.value = '';
    contactName.value = '';
    contactInfo.value = '';
    removeScreenshot();
    selectedCategory.value = categoryGroups[0].items[0];
}
</script>

<template>
    <PublicLayout title="Lapor Kendala Aksesibilitas" :has-hero="false">
        <div class="mx-auto max-w-4xl px-3 xs:px-4 pt-2.5 pb-8 sm:px-6 sm:py-8">
            <!-- Breadcrumb Navigation -->
            <nav
                class="mb-3.5 sm:mb-4 flex items-center gap-2 text-xs font-medium text-zinc-500 dark:text-zinc-400"
                aria-label="Breadcrumb"
            >
                <Link
                    href="/"
                    class="notranslate transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                    translate="no"
                >
                    {{ t('nav_home') }}
                </Link>
                <span>/</span>
                <Link
                    href="/pernyataan-aksesibilitas"
                    class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                >
                    Aksesibilitas
                </Link>
                <span>/</span>
                <span class="font-semibold text-zinc-800 dark:text-zinc-200">
                    Laporkan Masalah
                </span>
            </nav>

            <!-- Header Card -->
            <div
                class="rounded-2xl sm:rounded-3xl border border-zinc-200 bg-white p-4 xs:p-6 sm:p-10 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90"
            >
                <h1
                    class="text-xl xs:text-2xl sm:text-3xl font-black tracking-tight text-[#1B4D20] dark:text-white"
                >
                    Laporkan Kendala Aksesibilitas
                </h1>

                <p
                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                >
                    Bantu kami menyempurnakan platform silsilah digital
                    <strong class="notranslate" translate="no">KWS</strong>.
                    Jika Anda menemukan teks yang sulit dibaca, kontras yang
                    kurang jelas, atau tombol yang tidak dapat diakses keyboard,
                    sampaikan kendala Anda di bawah ini agar segera kami
                    tindaklanjuti.
                </p>

                <!-- Success Alert View -->
                <div
                    v-if="isSubmitted"
                    class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50/80 p-6 text-center dark:border-emerald-950/60 dark:bg-emerald-950/30"
                >
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-900/50 dark:text-emerald-400"
                    >
                        <CheckCircle2 class="h-7 w-7" />
                    </div>

                    <h2
                        class="mt-3 text-lg font-bold text-emerald-900 dark:text-emerald-100"
                    >
                        Hatur Nuhun! Laporan Anda Berhasil Diterima
                    </h2>

                    <p
                        class="mx-auto mt-2 max-w-lg text-xs leading-relaxed text-emerald-700 dark:text-emerald-300 sm:text-sm"
                    >
                        Pengurus KWS akan segera meninjau dan memperbaiki
                        kendala aksesibilitas yang Anda sampaikan demi
                        kenyamanan seluruh keluarga besar.
                    </p>

                    <div
                        class="mt-6 flex flex-wrap items-center justify-center gap-3"
                    >
                        <button
                            type="button"
                            class="rounded-full bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow transition hover:bg-emerald-700"
                            @click="resetForm"
                        >
                            Kirim Laporan Lainnya
                        </button>

                        <Link
                            href="/"
                            class="rounded-full border border-zinc-300 bg-white px-5 py-2 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            Kembali ke Beranda
                        </Link>
                    </div>
                </div>

                <!-- Form View -->
                <form
                    v-else
                    class="mt-8 space-y-6"
                    @submit.prevent="handleSubmit"
                >
                    <!-- Category Selector (Dropdown with Extended Options) -->
                    <div>
                        <label
                            for="category"
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            1. Kategori Kendala Aksesibilitas
                            <span class="text-[#B48200] dark:text-[#F5B800]"
                                >*</span
                            >
                        </label>
                        <p
                            class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            Pilih kategori yang paling sesuai dengan kendala
                            yang Anda temui.
                        </p>

                        <div class="relative mt-2">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                            >
                                <Tag class="h-4 w-4" />
                            </div>

                            <select
                                id="category"
                                v-model="selectedCategory"
                                required
                                class="w-full appearance-none rounded-2xl border border-zinc-200 bg-zinc-50 py-3 pl-10 pr-10 text-xs font-semibold text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                            >
                                <optgroup
                                    v-for="grp in categoryGroups"
                                    :key="grp.group"
                                    :label="grp.group"
                                    class="font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                >
                                    <option
                                        v-for="cat in grp.items"
                                        :key="cat"
                                        :value="cat"
                                        class="font-medium text-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
                                    >
                                        {{ cat }}
                                    </option>
                                </optgroup>
                            </select>

                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-zinc-400"
                            >
                                <ChevronDown class="h-4 w-4" />
                            </div>
                        </div>

                        <!-- Selected Category Visual Confirmation Badge -->
                        <div
                            class="mt-2.5 flex items-center gap-2 text-xs text-zinc-600 dark:text-zinc-400"
                        >
                            <span class="font-medium">Kategori terpilih:</span>
                            <span
                                class="rounded-lg bg-[#1B4D20]/10 px-2.5 py-1 text-xs font-bold text-[#1B4D20] dark:bg-[#52c25e]/15 dark:text-[#52c25e]"
                            >
                                {{ selectedCategory }}
                            </span>
                        </div>
                    </div>

                    <!-- Component Location -->
                    <div>
                        <label
                            for="location"
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            2. Bagian / Halaman yang Mengalami Kendala
                        </label>
                        <div class="relative mt-2">
                            <select
                                id="location"
                                v-model="selectedLocation"
                                class="w-full appearance-none rounded-2xl border border-zinc-200 bg-zinc-50 py-3 pl-4 pr-10 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                            >
                                <optgroup
                                    v-if="referrerLocation"
                                    label="Halaman Asal Terdeteksi"
                                    class="font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                >
                                    <option
                                        :value="`Halaman Asal: ${referrerLocation}`"
                                        class="font-medium text-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
                                    >
                                        Halaman Asal: {{ referrerLocation }}
                                    </option>
                                </optgroup>
                                <optgroup
                                    v-for="grp in locationOptions"
                                    :key="grp.group"
                                    :label="grp.group"
                                    class="font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                >
                                    <option
                                        v-for="item in grp.items"
                                        :key="item"
                                        :value="item"
                                        class="font-medium text-zinc-800 dark:bg-zinc-900 dark:text-zinc-200"
                                    >
                                        {{ item }}
                                    </option>
                                </optgroup>
                            </select>

                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-zinc-400"
                            >
                                <ChevronDown class="h-4 w-4" />
                            </div>
                        </div>

                        <!-- Manual input if 'Lainnya' selected -->
                        <div
                            v-if="selectedLocation === 'Lainnya (Ketik Manual / Spesifik)'"
                            class="mt-2.5"
                        >
                            <input
                                v-model="customLocation"
                                type="text"
                                placeholder="Contoh: Tombol zoom silsilah, Form Cari, Modal Detail Leluhur..."
                                class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                            />
                        </div>
                    </div>

                    <!-- Detailed Description -->
                    <div>
                        <label
                            for="desc"
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            3. Uraian Kendala yang Anda Alami
                            <span class="text-[#B48200] dark:text-[#F5B800]"
                                >*</span
                            >
                        </label>
                        <textarea
                            id="desc"
                            v-model="description"
                            rows="4"
                            required
                            placeholder="Jelaskan secara singkat apa yang terjadi, teks mana yang sulit dibaca, atau tombol mana yang tidak berfungsi..."
                            class="mt-2 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                        ></textarea>
                    </div>

                    <!-- Screenshot / Image Upload Proof -->
                    <div>
                        <label
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            4. Foto Bukti / Tangkapan Layar Kendala (Opsional)
                        </label>

                        <input
                            ref="fileInputRef"
                            type="file"
                            accept="image/png,image/jpeg,image/jpg,image/webp"
                            class="hidden"
                            @change="handleFileChange"
                        />

                        <!-- Upload Trigger Box -->
                        <div v-if="!screenshotPreview" class="mt-2">
                            <div
                                class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-zinc-300 bg-zinc-50/70 p-6 transition hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-zinc-800 dark:bg-zinc-900/40 dark:hover:border-[#F5B800] dark:hover:bg-zinc-800/60"
                                @click="fileInputRef?.click()"
                            >
                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-full bg-zinc-100 text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]"
                                >
                                    <Camera class="h-6 w-6" />
                                </div>
                                <p
                                    class="mt-2 text-xs font-bold text-zinc-800 dark:text-zinc-200"
                                >
                                    Klik untuk Mengunggah Tangkapan Layar (Screenshot)
                                </p>
                                <p class="mt-1 text-[11px] text-zinc-500 dark:text-zinc-400">
                                    Format: PNG, JPG, JPEG, atau WEBP (Maksimal 5 MB)
                                </p>
                            </div>
                        </div>

                        <!-- Image Preview Box -->
                        <div
                            v-else
                            class="mt-2 flex items-center justify-between gap-4 rounded-2xl border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div class="flex items-center gap-3 overflow-hidden">
                                <img
                                    :src="screenshotPreview"
                                    alt="Preview bukti kendala"
                                    class="h-16 w-16 shrink-0 rounded-xl border border-zinc-200 object-cover dark:border-zinc-700"
                                />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-bold text-zinc-800 dark:text-zinc-200">
                                        {{ screenshotFile?.name }}
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-zinc-500">
                                        Ukuran: {{ screenshotFile ? (screenshotFile.size / 1024).toFixed(0) + ' KB' : '' }}
                                    </p>
                                    <span class="mt-1 inline-flex items-center gap-1 rounded-md bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                        Siap Terkirim
                                    </span>
                                </div>
                            </div>

                            <button
                                type="button"
                                class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"
                                @click="removeScreenshot"
                            >
                                <X class="h-3.5 w-3.5" />
                                <span>Hapus</span>
                            </button>
                        </div>

                        <p
                            v-if="uploadError"
                            class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400"
                        >
                            {{ uploadError }}
                        </p>
                    </div>

                    <!-- Contact Info (Optional) -->
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label
                                for="contactName"
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                5. Nama Anda (Opsional)
                            </label>
                            <input
                                id="contactName"
                                v-model="contactName"
                                type="text"
                                placeholder="Nama lengkap Anda"
                                class="mt-2 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                            />
                        </div>

                        <div>
                            <label
                                for="contactInfo"
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                6. No. WhatsApp / Email (Opsional)
                            </label>
                            <input
                                id="contactInfo"
                                v-model="contactInfo"
                                type="text"
                                placeholder="Agar admin dapat mengonfirmasi perbaikan"
                                class="mt-2 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                            />
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div
                        class="flex flex-col gap-3 pt-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2 sm:gap-2.5">
                            <button
                                type="submit"
                                :disabled="isSubmitting || !description.trim()"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1B4D20] px-5 sm:px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-[#123616] disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
                            >
                                <Send class="h-4 w-4" />
                                <span>{{
                                    isSubmitting
                                        ? 'Mengirim...'
                                        : 'Kirim Laporan'
                                }}</span>
                            </button>

                            <button
                                type="button"
                                class="inline-flex items-center justify-center gap-2 rounded-full border border-emerald-500 bg-emerald-50 px-4 py-2.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 sm:text-sm"
                                @click="sendWhatsApp"
                            >
                                <MessageCircle
                                    class="h-4 w-4 text-emerald-600"
                                />
                                <span>Kirim via WhatsApp</span>
                            </button>
                        </div>

                        <Link
                            href="/pernyataan-aksesibilitas"
                            class="text-xs text-zinc-500 underline transition hover:text-[#1B4D20] dark:text-zinc-400 dark:hover:text-[#F5B800]"
                        >
                            Baca Pernyataan Aksesibilitas Lengkap
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </PublicLayout>
</template>
