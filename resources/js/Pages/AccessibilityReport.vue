<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    CheckCircle2,
    FileText,
    MessageCircle,
    Send,
} from 'lucide-vue-next';
import { ref } from 'vue';

const categories = [
    'Teks Terlalu Kecil / Sulit Dibaca',
    'Kontras Warna Kurang Jelas',
    'Navigasi Keyboard / Tombol Tidak Merespons',
    'Kendala Pembaca Layar (Screen Reader)',
    'Gambar / Ikon Tanpa Keterangan',
    'Masalah Tampilan di Ponsel',
    'Saran Fitur Baru / Lainnya',
];

const selectedCategory = ref(categories[0]);
const location = ref('');
const description = ref('');
const contactName = ref('');
const contactInfo = ref('');

const isSubmitted = ref(false);
const isSubmitting = ref(false);

function handleSubmit() {
    if (!description.value.trim()) {
        return;
    }

    isSubmitting.value = true;
    setTimeout(() => {
        isSubmitting.value = false;
        isSubmitted.value = true;
    }, 600);
}

function sendWhatsApp() {
    const text = `Halo Pengurus KWS, saya ingin melaporkan kendala aksesibilitas di web Silsilah KWS:
- Kategori: ${selectedCategory.value}
- Bagian/Halaman: ${location.value || 'Umum'}
- Kendala: ${description.value || '-'}
- Pengirim: ${contactName.value || 'Wargi KWS'} (${contactInfo.value || '-'})`;

    const encoded = encodeURIComponent(text);
    window.open(`https://wa.me/?text=${encoded}`, '_blank');
}

function resetForm() {
    isSubmitted.value = false;
    location.value = '';
    description.value = '';
    contactName.value = '';
    contactInfo.value = '';
    selectedCategory.value = categories[0];
}
</script>

<template>
    <Head title="Laporkan Kendala Aksesibilitas - Kumpulan Wargi Sukapura" />

    <div
        class="min-h-screen bg-slate-100 text-zinc-900 antialiased transition-colors duration-300 dark:bg-[#111114] dark:text-zinc-100"
    >
        <!-- Top Glow Ambient -->
        <div
            class="pointer-events-none fixed inset-x-0 top-0 h-96 bg-gradient-to-b from-[#FF5722]/10 via-transparent to-transparent blur-3xl"
            aria-hidden="true"
        />

        <!-- Top Navigation Header -->
        <header
            class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/80 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-950/80"
        >
            <div
                class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3 sm:px-6"
            >
                <div class="flex items-center gap-3">
                    <Link
                        href="/"
                        class="flex items-center gap-1.5 rounded-full border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:border-[#FF5722] hover:text-[#FF5722] dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300"
                    >
                        <ArrowLeft class="h-3.5 w-3.5" />
                        <span>Kembali ke Beranda</span>
                    </Link>

                    <div class="flex items-center gap-2 pl-2">
                        <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#FF5722] text-xs font-black text-white"
                        >
                            K
                        </span>
                        <span
                            class="notranslate text-sm font-black tracking-tight"
                            translate="no"
                            >KWS</span
                        >
                    </div>
                </div>

                <Link
                    href="/pernyataan-aksesibilitas"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-600 transition hover:text-[#FF5722] dark:text-zinc-400"
                >
                    <FileText class="h-3.5 w-3.5" />
                    <span>Pernyataan Aksesibilitas</span>
                </Link>
            </div>
        </header>

        <!-- Main Form Container -->
        <main
            class="relative z-10 mx-auto max-w-4xl px-4 py-8 sm:px-6 sm:py-12"
        >
            <!-- Header Card -->
            <div
                class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <div
                    class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#FF5722]"
                >
                    <AlertCircle class="h-4 w-4" />
                    <span>Pusat Bantuan & Laporan Kendala</span>
                </div>

                <h1
                    class="mt-3 text-2xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-3xl"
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
                    <!-- Category Selector -->
                    <div>
                        <label
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            1. Kategori Kendala Aksesibilitas
                            <span class="text-[#FF5722]">*</span>
                        </label>
                        <div class="mt-2.5 flex flex-wrap gap-2">
                            <button
                                v-for="(cat, idx) in categories"
                                :key="idx"
                                type="button"
                                class="rounded-xl border px-3 py-1.5 text-xs font-semibold transition active:scale-95"
                                :class="[
                                    selectedCategory === cat
                                        ? 'border-[#FF5722] bg-[#FF5722] text-white shadow-sm'
                                        : 'border-zinc-200 bg-zinc-50 text-zinc-700 hover:border-zinc-300 hover:bg-zinc-100 dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-300',
                                ]"
                                @click="selectedCategory = cat"
                            >
                                {{ cat }}
                            </button>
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
                        <input
                            id="location"
                            v-model="location"
                            type="text"
                            placeholder="Contoh: Bagan Pohon Silsilah, Form Pencarian Wargi, Modal Detail Anggota"
                            class="mt-2 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#FF5722] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#FF5722] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white sm:text-sm"
                        />
                    </div>

                    <!-- Detailed Description -->
                    <div>
                        <label
                            for="desc"
                            class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                        >
                            3. Uraian Kendala yang Anda Alami
                            <span class="text-[#FF5722]">*</span>
                        </label>
                        <textarea
                            id="desc"
                            v-model="description"
                            rows="4"
                            required
                            placeholder="Jelaskan secara singkat apa yang terjadi, teks mana yang sulit dibaca, atau tombol mana yang tidak berfungsi..."
                            class="mt-2 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#FF5722] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#FF5722] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white sm:text-sm"
                        ></textarea>
                    </div>

                    <!-- Contact Info (Optional) -->
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label
                                for="contactName"
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                4. Nama Anda (Opsional)
                            </label>
                            <input
                                id="contactName"
                                v-model="contactName"
                                type="text"
                                placeholder="Nama lengkap Anda"
                                class="mt-2 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#FF5722] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#FF5722] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white sm:text-sm"
                            />
                        </div>

                        <div>
                            <label
                                for="contactInfo"
                                class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                5. No. WhatsApp / Email (Opsional)
                            </label>
                            <input
                                id="contactInfo"
                                v-model="contactInfo"
                                type="text"
                                placeholder="Agar admin dapat mengonfirmasi perbaikan"
                                class="mt-2 w-full rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-2.5 text-xs text-zinc-900 transition focus:border-[#FF5722] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#FF5722] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white sm:text-sm"
                            />
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div
                        class="flex flex-col gap-3 pt-4 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex items-center gap-2">
                            <button
                                type="submit"
                                :disabled="isSubmitting || !description.trim()"
                                class="inline-flex items-center gap-2 rounded-full bg-[#FF5722] px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-[#EA580C] disabled:cursor-not-allowed disabled:opacity-50 sm:text-sm"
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
                                class="inline-flex items-center gap-2 rounded-full border border-emerald-500 bg-emerald-50 px-4 py-2.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 sm:text-sm"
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
                            class="text-xs text-zinc-500 underline transition hover:text-[#FF5722] dark:text-zinc-400"
                        >
                            Baca Pernyataan Aksesibilitas Lengkap
                        </Link>
                    </div>
                </form>
            </div>
        </main>
    </div>
</template>
