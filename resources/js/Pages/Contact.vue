<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import {
    CheckCircle2,
    ChevronDown,
    Clock,
    HelpCircle,
    Landmark,
    Mail,
    MapPin,
    MessageCircle,
    Phone,
    Send,
    Tag,
    User,
} from 'lucide-vue-next';
import { ref } from 'vue';

const { t } = useLocale();

const subjects = [
    'Pendaftaran Anggota Keluarga Baru',
    'Verifikasi Garis Keturunan Leluhur',
    'Koreksi Penulisan Nama / Tanggal / Gelar',
    'Penyelamatan & Digitalisasi Arsip Fisik',
    'Informasi Pertemuan Wargi / Halalbihalal',
    'Konsultasi Hubungan Kekerabatan',
    'Lainnya / Pertanyaan Umum',
];

const name = ref('');
const email = ref('');
const phone = ref('');
const originCity = ref('');
const selectedSubject = ref(subjects[0]);
const message = ref('');

const isSubmitting = ref(false);
const isSubmitted = ref(false);

function handleSubmit() {
    if (!message.value.trim() || !name.value.trim()) {
        return;
    }

    isSubmitting.value = true;
    setTimeout(() => {
        isSubmitting.value = false;
        isSubmitted.value = true;
    }, 600);
}

function sendWhatsAppDirect() {
    const text = `Halo Pengurus Kumpulan Wargi Sukapura (KWS),
Saya ingin berkonsultasi mengenai silsilah keluarga:

- Nama Lengkap: ${name.value || 'Wargi Sukapura'}
- Kota / Domisili: ${originCity.value || 'Sukapura / Luar Daerah'}
- Keperluan: ${selectedSubject.value}
- No. WhatsApp: ${phone.value || '-'}
- Pesan: ${message.value || 'Mohon informasi dan panduan silsilah keluarga.'}`;

    const encoded = encodeURIComponent(text);
    window.open(`https://wa.me/?text=${encoded}`, '_blank');
}

function resetForm() {
    isSubmitted.value = false;
    name.value = '';
    email.value = '';
    phone.value = '';
    originCity.value = '';
    selectedSubject.value = subjects[0];
    message.value = '';
}
</script>

<template>
    <PublicLayout :title="t('nav_contact')" :has-hero="false">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-10">
            <!-- Breadcrumb Navigation -->
            <nav
                class="mb-4 flex items-center gap-2 text-xs font-medium text-zinc-500 dark:text-zinc-400"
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
                <span
                    class="notranslate font-semibold text-zinc-800 dark:text-zinc-200"
                    translate="no"
                >
                    {{ t('nav_contact') }}
                </span>
            </nav>

            <!-- Hero Header Box (Polosan Tanpa Badge Hijau) -->
            <div
                class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <h1
                    class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                >
                    <span class="notranslate" translate="no">{{
                        t('contact_heading')
                    }}</span>
                </h1>

                <p
                    class="mt-3 max-w-3xl text-sm leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-base"
                >
                    Kami siap melayani kebutuhan konsultasi silsilah, verifikasi
                    pendaftaran anggota keluarga baru, pemutakhiran data gelar
                    leluhur, serta informasi seputar paguyuban
                    <strong class="notranslate font-semibold" translate="no"
                        >Kumpulan Wargi Sukapura</strong
                    >.
                </p>

                <!-- Fast Channels Bar -->
                <div
                    class="mt-6 flex flex-wrap items-center gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-400"
                >
                    <a
                        href="https://wa.me/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center gap-2 font-bold text-emerald-700 hover:underline dark:text-emerald-400"
                    >
                        <MessageCircle class="h-4 w-4" />
                        <span>Chat WhatsApp Admin Langsung</span>
                    </a>
                    <span class="text-zinc-300 dark:text-zinc-700">|</span>
                    <div class="flex items-center gap-2">
                        <Mail
                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <span>info@kwsilsilah.com</span>
                    </div>
                    <span class="text-zinc-300 dark:text-zinc-700">|</span>
                    <div class="flex items-center gap-2">
                        <Clock
                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <span>Senin - Sabtu: 08.00 - 17.00 WIB</span>
                    </div>
                </div>
            </div>

            <!-- Main Content: Left Details + Right Form -->
            <div class="mt-8 grid gap-8 lg:grid-cols-12">
                <!-- ========================================================== -->
                <!-- LEFT COLUMN: Sekretariat & Info Pusat                    -->
                <!-- ========================================================== -->
                <div class="space-y-6 lg:col-span-5">
                    <!-- Sekretariat Card -->
                    <div
                        class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                    >
                        <h2
                            class="text-base font-extrabold text-[#1B4D20] dark:text-white sm:text-lg"
                        >
                            Sekretariat Pusat KWS
                        </h2>
                        <p
                            class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            Pusat Pengarsipan Silsilah & Naskah Keturunan
                            Sukapura
                        </p>

                        <div
                            class="mt-5 space-y-4 text-xs text-zinc-700 dark:text-zinc-300"
                        >
                            <div class="flex items-start gap-3">
                                <MapPin
                                    class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <div>
                                    <div
                                        class="font-bold text-zinc-900 dark:text-white"
                                    >
                                        Alamat Resmi:
                                    </div>
                                    <p
                                        class="mt-0.5 leading-relaxed text-zinc-600 dark:text-zinc-400"
                                    >
                                        Jl. Sukapura Raya No. 1920, Sukapura,
                                        Kabupaten Tasikmalaya, Jawa Barat 46411
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <Phone
                                    class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <div>
                                    <div
                                        class="font-bold text-zinc-900 dark:text-white"
                                    >
                                        Telepon / WhatsApp:
                                    </div>
                                    <p
                                        class="mt-0.5 text-zinc-600 dark:text-zinc-400"
                                    >
                                        +62 812-3456-7890
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <Mail
                                    class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <div>
                                    <div
                                        class="font-bold text-zinc-900 dark:text-white"
                                    >
                                        Surel (Email):
                                    </div>
                                    <p
                                        class="mt-0.5 text-zinc-600 dark:text-zinc-400"
                                    >
                                        info@kwsilsilah.com
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <Clock
                                    class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <div>
                                    <div
                                        class="font-bold text-zinc-900 dark:text-white"
                                    >
                                        Jam Operasional Layanan:
                                    </div>
                                    <p
                                        class="mt-0.5 text-zinc-600 dark:text-zinc-400"
                                    >
                                        Senin - Sabtu: 08.00 - 17.00 WIB (Minggu
                                        & Hari Libur Nasional melalui WhatsApp)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Direct WhatsApp Action Button -->
                        <div
                            class="mt-6 border-t border-zinc-100 pt-5 dark:border-zinc-800"
                        >
                            <a
                                href="https://wa.me/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="active:scale-98 flex w-full items-center justify-center gap-2 rounded-2xl bg-[#1B4D20] py-3 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616]"
                            >
                                <MessageCircle class="h-4 w-4" />
                                <span>Hubungi via WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <!-- Pusat Paguyuban Info Box -->
                    <div
                        class="rounded-3xl border border-zinc-200 bg-gradient-to-b from-[#F8FAF7] to-white p-6 shadow-sm dark:border-zinc-800 dark:from-zinc-900 dark:to-zinc-900/50 sm:p-7"
                    >
                        <div class="flex items-center gap-2">
                            <Landmark
                                class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                            <h3
                                class="text-sm font-bold text-zinc-900 dark:text-white"
                            >
                                Pusat Paguyuban Sukapura Tasikmalaya
                            </h3>
                        </div>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                        >
                            Kumpulan Wargi Sukapura (KWS) berpusat tunggal di
                            Sukapura, Tasikmalaya sebagai pusat pelestarian trah
                            leluhur dan penyimpanan seluruh arsip silsilah resmi
                            keluarga besar.
                        </p>
                        <div class="mt-4">
                            <Link
                                href="/tentang-kami"
                                class="text-xs font-bold text-[#A36B24] underline hover:text-[#7f5117] dark:text-[#F5B800]"
                            >
                                Pelajari Profil & Sejarah Paguyuban &rarr;
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- ========================================================== -->
                <!-- RIGHT COLUMN: Interactive Contact Form                     -->
                <!-- ========================================================== -->
                <div class="lg:col-span-7">
                    <div
                        class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                    >
                        <!-- Success Message -->
                        <div
                            v-if="isSubmitted"
                            class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-6 text-center dark:border-emerald-950/60 dark:bg-emerald-950/30"
                        >
                            <div
                                class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-900/50 dark:text-emerald-400"
                            >
                                <CheckCircle2 class="h-7 w-7" />
                            </div>

                            <h2
                                class="mt-3 text-lg font-bold text-emerald-900 dark:text-emerald-100"
                            >
                                Pesan Anda Telah Berhasil Terkirim
                            </h2>
                            <p
                                class="mx-auto mt-2 max-w-md text-xs leading-relaxed text-emerald-700 dark:text-emerald-300 sm:text-sm"
                            >
                                Hatur nuhun. Pengurus sekretariat KWS akan
                                segera menindaklanjuti pesan Anda melalui nomor
                                WhatsApp atau email yang telah Anda cantumkan.
                            </p>

                            <div
                                class="mt-6 flex flex-wrap items-center justify-center gap-3"
                            >
                                <button
                                    type="button"
                                    class="rounded-full bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow transition hover:bg-emerald-700"
                                    @click="resetForm"
                                >
                                    Kirim Pesan Lainnya
                                </button>
                                <Link
                                    href="/"
                                    class="rounded-full border border-zinc-300 bg-white px-5 py-2 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                >
                                    Kembali ke Beranda
                                </Link>
                            </div>
                        </div>

                        <!-- Form Input View -->
                        <form
                            v-else
                            class="space-y-5"
                            @submit.prevent="handleSubmit"
                        >
                            <div>
                                <h2
                                    class="text-lg font-black text-[#1B4D20] dark:text-white sm:text-xl"
                                >
                                    Kirim Pesan atau Konsultasi Silsilah
                                </h2>
                                <p
                                    class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                                >
                                    Isi formulir di bawah ini atau gunakan
                                    tombol WhatsApp untuk respon yang lebih
                                    cepat.
                                </p>
                            </div>

                            <!-- Name -->
                            <div>
                                <label
                                    for="name"
                                    class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                >
                                    Nama Lengkap
                                    <span
                                        class="text-[#B48200] dark:text-[#F5B800]"
                                        >*</span
                                    >
                                </label>
                                <div class="relative mt-1.5">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                    >
                                        <User class="h-4 w-4" />
                                    </div>
                                    <input
                                        id="name"
                                        v-model="name"
                                        type="text"
                                        required
                                        placeholder="Nama lengkap Anda sesuai KTP / silsilah"
                                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 py-2.5 pl-10 pr-4 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                                    />
                                </div>
                            </div>

                            <!-- Email & Phone Grid -->
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label
                                        for="email"
                                        class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                    >
                                        Alamat Email
                                        <span
                                            class="text-[#B48200] dark:text-[#F5B800]"
                                            >*</span
                                        >
                                    </label>
                                    <div class="relative mt-1.5">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                        >
                                            <Mail class="h-4 w-4" />
                                        </div>
                                        <input
                                            id="email"
                                            v-model="email"
                                            type="email"
                                            required
                                            placeholder="alamat@email.com"
                                            class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 py-2.5 pl-10 pr-4 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label
                                        for="phone"
                                        class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                    >
                                        No. WhatsApp / HP
                                        <span
                                            class="text-[#B48200] dark:text-[#F5B800]"
                                            >*</span
                                        >
                                    </label>
                                    <div class="relative mt-1.5">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                        >
                                            <Phone class="h-4 w-4" />
                                        </div>
                                        <input
                                            id="phone"
                                            v-model="phone"
                                            type="tel"
                                            required
                                            placeholder="Contoh: 08123456789"
                                            class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 py-2.5 pl-10 pr-4 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Domicile & Subject Grid -->
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label
                                        for="originCity"
                                        class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                    >
                                        Kota / Domisili Tinggal
                                    </label>
                                    <div class="relative mt-1.5">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                        >
                                            <MapPin class="h-4 w-4" />
                                        </div>
                                        <input
                                            id="originCity"
                                            v-model="originCity"
                                            type="text"
                                            placeholder="Contoh: Tasikmalaya, Bandung, Jakarta"
                                            class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 py-2.5 pl-10 pr-4 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label
                                        for="subject"
                                        class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                    >
                                        Keperluan / Subjek
                                    </label>
                                    <div class="relative mt-1.5">
                                        <div
                                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                        >
                                            <Tag class="h-4 w-4" />
                                        </div>
                                        <select
                                            id="subject"
                                            v-model="selectedSubject"
                                            class="w-full appearance-none rounded-2xl border border-zinc-200 bg-zinc-50 py-2.5 pl-10 pr-8 text-xs font-semibold text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                                        >
                                            <option
                                                v-for="s in subjects"
                                                :key="s"
                                                :value="s"
                                            >
                                                {{ s }}
                                            </option>
                                        </select>
                                        <div
                                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-zinc-400"
                                        >
                                            <ChevronDown class="h-4 w-4" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Message Content -->
                            <div>
                                <label
                                    for="message"
                                    class="block text-xs font-bold uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                >
                                    Uraian Pesan / Keterangan Silsilah
                                    <span
                                        class="text-[#B48200] dark:text-[#F5B800]"
                                        >*</span
                                    >
                                </label>
                                <textarea
                                    id="message"
                                    v-model="message"
                                    rows="4"
                                    required
                                    placeholder="Tuliskan nama orang tua/kakek, garis keturunan yang ingin ditelusuri, atau pertanyaan yang ingin Anda sampaikan..."
                                    class="mt-1.5 w-full rounded-2xl border border-zinc-200 bg-zinc-50 p-3.5 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                                ></textarea>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                                <button
                                    type="submit"
                                    :disabled="isSubmitting"
                                    class="active:scale-98 flex flex-1 items-center justify-center gap-2 rounded-2xl bg-[#1B4D20] py-3 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] disabled:opacity-50 sm:text-sm"
                                >
                                    <Send class="h-4 w-4" />
                                    <span>{{
                                        isSubmitting
                                            ? 'Mengirimkan...'
                                            : 'Kirim Pesan Formulir'
                                    }}</span>
                                </button>

                                <button
                                    type="button"
                                    class="active:scale-98 flex flex-1 items-center justify-center gap-2 rounded-2xl border border-emerald-600 bg-emerald-50 py-3 text-xs font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-950/70 sm:text-sm"
                                    @click="sendWhatsAppDirect"
                                >
                                    <MessageCircle
                                        class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                    />
                                    <span>Kirimkan via WhatsApp</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- FAQ Redirection Card -->
            <div
                class="mt-10 rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
            >
                <div
                    class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center"
                >
                    <div>
                        <h3
                            class="text-base font-extrabold text-[#1B4D20] dark:text-white"
                        >
                            Mencari Jawaban Cepat atas Pertanyaan Umum?
                        </h3>
                        <p
                            class="mt-1 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            Pelajari 20 panduan resmi mengenai silsilah,
                            verifikasi wargi, dan privasi di halaman Tanya Jawab
                            kami.
                        </p>
                    </div>
                    <Link
                        href="/faq"
                        class="inline-flex flex-shrink-0 items-center gap-2 rounded-full border border-[#1B4D20] bg-transparent px-5 py-2 text-xs font-bold text-[#1B4D20] transition hover:bg-[#1B4D20] hover:text-[#F5B800] dark:border-[#F5B800] dark:text-[#F5B800] dark:hover:bg-[#F5B800] dark:hover:text-black"
                    >
                        <HelpCircle class="h-4 w-4" />
                        <span>Buka Halaman FAQ</span>
                    </Link>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
