<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ChevronDown,
    HelpCircle,
    MessageCircle,
    Search,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface FaqItem {
    id: number;
    category: string;
    q: string;
    a: string;
}

const categories = [
    'Semua',
    'Tentang Silsilah',
    'Pendaftaran Anggota',
    'Membaca Diagram',
    'Privasi & Keamanan',
    'Layanan & Foto',
];

const faqs: FaqItem[] = [
    // Kategori 1: Tentang Silsilah & Leluhur (1 - 4)
    {
        id: 1,
        category: 'Tentang Silsilah',
        q: 'Apa itu platform Silsilah Keluarga KWS?',
        a: 'Silsilah Keluarga KWS (Kumpulan Wargi Sukapura) adalah platform digital resmi yang mendokumentasikan pohon silsilah, garis keturunan darah, ikatan kekerabatan, dan catatan riwayat leluhur agung wargi Sukapura lintas generasi.',
    },
    {
        id: 2,
        category: 'Tentang Silsilah',
        q: 'Siapa saja yang tergolong sebagai Wargi Sukapura?',
        a: 'Wargi Sukapura adalah seluruh keturunan garis darah dari para leluhur perintis dan trah keadipatian Sukapura, baik yang berdomisili di Tasikmalaya, Priangan, maupun yang telah merantau ke berbagai penjuru Nusantara dan mancanegara.',
    },
    {
        id: 3,
        category: 'Tentang Silsilah',
        q: 'Mengapa arsip silsilah keluarga ini dialihkan ke bentuk digital?',
        a: 'Digitalisasi dilakukan untuk melindungi naskah fisik dari risiko kerusakan oleh waktu, mempermudah pelacakan silsilah bagi generasi muda, serta menjadi jembatan pemersatu silaturahmi yang dapat diakses kapan saja dan di mana saja.',
    },
    {
        id: 4,
        category: 'Tentang Silsilah',
        q: 'Berapa banyak generasi leluhur yang saat ini terdokumentasi dalam sistem?',
        a: 'Basis data KWS saat ini mendokumentasikan lebih dari 4 generasi utama dengan ratusan wargi terverifikasi, mulai dari generasi leluhur perintis hingga generasi anak, cucu, cicit, dan generasi penerus masa kini.',
    },

    // Kategori 2: Pendaftaran & Penambahan Anggota (5 - 9)
    {
        id: 5,
        category: 'Pendaftaran Anggota',
        q: 'Bagaimana jika nama saya atau keluarga inti belum tercantum di pohon silsilah?',
        a: 'Anda dapat mengajukan penambahan data dengan menghubungi pengurus silsilah melalui tombol "Chat WhatsApp Admin" atau formulir pendaftaran anggota. Pengurus akan meminta data silsilah penghubung (nama orang tua/kakek-nenek) untuk verifikasi penempatan cabang.',
    },
    {
        id: 6,
        category: 'Pendaftaran Anggota',
        q: 'Dokumen atau bukti apa yang diperlukan untuk verifikasi silsilah?',
        a: 'Untuk menjaga keaslian arsip, pengurus biasanya meminta salinan dokumen keluarga (seperti catatan silsilah turun-temurun keluarga), konfirmasi dari sesepuh keluarga cabang yang sudah terdaftar, atau buku silsilah cetak terdahulu.',
    },
    {
        id: 7,
        category: 'Pendaftaran Anggota',
        q: 'Berapa lama proses verifikasi penambahan anggota baru ke diagram silsilah?',
        a: 'Proses peninjauan dan validasi oleh tim arsiparis paguyuban KWS biasanya memakan waktu 2 hingga 5 hari kerja tergantung kelengkapan data garis keturunan penghubung.',
    },
    {
        id: 8,
        category: 'Pendaftaran Anggota',
        q: 'Apakah dikenakan biaya untuk mendaftarkan nama keluarga ke silsilah KWS?',
        a: 'Tidak ada biaya sama sekali (100% gratis). Layanan pendokumentasian silsilah ini merupakan inisiatif nirlaba dari paguyuban KWS untuk kepentingan silaturahmi seluruh keluarga besar Sukapura.',
    },
    {
        id: 9,
        category: 'Pendaftaran Anggota',
        q: 'Bagaimana cara memperbarui atau memperbaiki kesalahan penulisan data anggota keluarga?',
        a: 'Jika terdapat salah eja nama, tanggal lahir, tempat wafat, atau gelar kehormatan, silakan laporkan ke admin dengan menyebutkan nama anggota yang bersangkutan beserta koreksi yang benar.',
    },

    // Kategori 3: Membaca & Navigasi Diagram (10 - 13)
    {
        id: 10,
        category: 'Membaca Diagram',
        q: 'Bagaimana cara membaca susunan diagram pohon silsilah?',
        a: 'Pohon silsilah disusun secara vertikal hierarkis dari atas ke bawah. Generasi paling atas merupakan leluhur generasi awal, yang kemudian bercabang ke generasi anak, cucu, cicit, hingga generasi terkini dengan garis relasi yang jelas.',
    },
    {
        id: 11,
        category: 'Membaca Diagram',
        q: 'Bagaimana cara mencari sanak saudara tertentu di dalam pohon silsilah?',
        a: 'Gunakan kolom pencarian di navbar atas atau tombol "Cari Anggota". Ketik nama lengkap atau nama panggilan, lalu pilih hasil yang muncul. Sistem akan langsung menyorot posisi anggota tersebut pada diagram beserta detail biografinya.',
    },
    {
        id: 12,
        category: 'Membaca Diagram',
        q: 'Apakah saya bisa melihat biodata lengkap dan riwayat hidup seorang anggota keluarga?',
        a: 'Ya. Cukup klik pada kartu nama anggota keluarga di diagram pohon silsilah untuk membuka jendela modal yang menampilkan informasi lengkap seperti gelar, tempat & tanggal lahir, riwayat hidup, pasangan, dan daftar anak.',
    },
    {
        id: 13,
        category: 'Membaca Diagram',
        q: 'Apakah diagram silsilah dapat dizoom dan digeser (pan & zoom)?',
        a: 'Ya. Anda dapat memperbesar (zoom in), memperkecil (zoom out), mereset posisi tampilan, atau menggeser layar secara leluasa baik menggunakan mouse di komputer maupun sentuhan jari di layar ponsel.',
    },

    // Kategori 4: Privasi & Keamanan (14 - 17)
    {
        id: 14,
        category: 'Privasi & Keamanan',
        q: 'Apakah data pribadi dan kontak anggota keluarga aman dari akses publik?',
        a: 'Ya. KWS menerapkan standar privasi data ketat. Informasi sensitif seperti nomor identitas kependudukan, nomor telepon pribadi, dan alamat domisili tidak dipublikasikan secara terbuka dan hanya dapat diakses oleh pengurus berwenang.',
    },
    {
        id: 15,
        category: 'Privasi & Keamanan',
        q: 'Siapa saja yang memiliki hak akses untuk mengedit data silsilah?',
        a: 'Hanya pengurus dan admin arsiparis terverifikasi yang memiliki kredensial akun khusus yang dapat menambah, mengubah, atau menghapus entri silsilah untuk menjamin keaslian sejarah.',
    },
    {
        id: 16,
        category: 'Privasi & Keamanan',
        q: 'Bagaimana KWS mengamankan data dari kehilangan atau kerusakan server?',
        a: 'Data silsilah dicadangkan secara berkala (automated cloud backup) ke server terenkripsi yang aman dengan sistem pemulihan data untuk memastikan catatan sejarah keluarga tidak pernah hilang.',
    },
    {
        id: 17,
        category: 'Privasi & Keamanan',
        q: 'Apakah nama anggota keluarga yang telah wafat memiliki penanda khusus?',
        a: 'Ya, pada detail biodata anggota dicantumkan status kehidupan, tanggal/tahun wafat, serta lokasi makam keluarga jika informasinya telah terarsip oleh pihak keluarga.',
    },

    // Kategori 5: Layanan, Foto & Komunitas (18 - 20)
    {
        id: 18,
        category: 'Layanan & Foto',
        q: 'Bagaimana cara menambahkan foto profil atau foto kenangan keluarga?',
        a: 'Anda dapat mengirimkan file foto digital dengan resolusi baik ke WhatsApp Admin KWS atau email arsip resmi kami, disertai keterangan nama wargi dan nomor generasi yang bersangkutan.',
    },
    {
        id: 19,
        category: 'Layanan & Foto',
        q: 'Apakah KWS menyelenggarakan pertemuan silaturahmi wargi (halal bihalal)?',
        a: 'Ya, paguyuban KWS secara berkala menyelenggarakan agenda pertemuan rutin, napak tilas makam leluhur Sukapura, dan halal bihalal tahunan yang informasinya diumumkan melalui platform ini dan grup keluarga.',
    },
    {
        id: 20,
        category: 'Layanan & Foto',
        q: 'Ke mana saya dapat menghubungi pengurus jika ada pertanyaan di luar daftar ini?',
        a: 'Anda dapat langsung menekan tombol "Chat WhatsApp Admin" di halaman kontak, mengirim pesan melalui widget laporan kendala di pojok kiri bawah, atau menghubungi sekretariat Kumpulan Wargi Sukapura.',
    },
];

const selectedCategory = ref('Semua');
const searchQuery = ref('');
const openFaqId = ref<number | null>(null);

function toggleFaq(id: number) {
    openFaqId.value = openFaqId.value === id ? null : id;
}

const filteredFaqs = computed(() => {
    let result = faqs;

    if (selectedCategory.value !== 'Semua') {
        result = result.filter((f) => f.category === selectedCategory.value);
    }

    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        result = result.filter(
            (f) =>
                f.q.toLowerCase().includes(q) ||
                f.a.toLowerCase().includes(q) ||
                f.category.toLowerCase().includes(q),
        );
    }

    return result;
});
</script>

<template>
    <Head
        title="Pertanyaan yang Sering Diajukan (FAQ) - Kumpulan Wargi Sukapura"
    />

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
                class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6"
            >
                <!-- Brand & Back Button -->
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

                <!-- WhatsApp Admin Link -->
                <a
                    href="https://wa.me/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#FF5722] px-3.5 py-1.5 text-xs font-bold text-white shadow transition hover:bg-[#EA580C] sm:px-4"
                >
                    <MessageCircle class="h-3.5 w-3.5" />
                    <span class="hidden sm:inline">Tanya WhatsApp Admin</span>
                    <span class="sm:hidden">Admin</span>
                </a>
            </div>
        </header>

        <!-- Main Content Area -->
        <main
            class="relative z-10 mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12"
        >
            <!-- Hero Header Box -->
            <div
                class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <div
                    class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#FF5722]"
                >
                    <HelpCircle class="h-4 w-4" />
                    <span>Pusat Bantuan & Jawaban Resmi (20 Tanya Jawab)</span>
                </div>

                <h1
                    class="mt-3 text-2xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-4xl"
                >
                    Pertanyaan yang Sering Diajukan (FAQ)
                </h1>

                <p
                    class="mt-2 max-w-3xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                >
                    Temukan 20 panduan dan jawaban lengkap seputar silsilah
                    leluhur Sukapura, pendaftaran anggota baru, pembacaan
                    diagram pohon keluarga, privasi data, dan kegiatan
                    paguyuban.
                </p>

                <!-- Search Input Box -->
                <div class="relative mt-6 max-w-2xl">
                    <Search
                        class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari pertanyaan atau kata kunci (contoh: daftar, generasi, foto, privasi)..."
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-10 text-xs text-zinc-900 transition focus:border-[#FF5722] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#FF5722] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white sm:text-sm"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200"
                        @click="searchQuery = ''"
                    >
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <!-- Category Filter Buttons -->
                <div class="mt-4 flex flex-wrap gap-2">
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
                        <span v-if="cat === 'Semua'" class="ml-1 opacity-80"
                            >(20)</span
                        >
                    </button>
                </div>
            </div>

            <!-- FAQs List Accordion -->
            <div class="mt-8">
                <!-- Result Count -->
                <div
                    class="mb-4 flex items-center justify-between px-1 text-xs text-zinc-500 dark:text-zinc-400"
                >
                    <span
                        >Menampilkan {{ filteredFaqs.length }} pertanyaan</span
                    >
                    <button
                        v-if="selectedCategory !== 'Semua' || searchQuery"
                        type="button"
                        class="font-bold text-[#FF5722] hover:underline"
                        @click="
                            selectedCategory = 'Semua';
                            searchQuery = '';
                        "
                    >
                        Reset Filter
                    </button>
                </div>

                <!-- Empty State -->
                <div
                    v-if="filteredFaqs.length === 0"
                    class="rounded-3xl border border-zinc-200 bg-white p-8 text-center dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <HelpCircle class="mx-auto h-8 w-8 text-zinc-400" />
                    <p
                        class="mt-2 text-sm font-bold text-zinc-700 dark:text-zinc-300"
                    >
                        Tidak ada pertanyaan yang cocok dengan pencarian "{{
                            searchQuery
                        }}"
                    </p>
                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                        Coba gunakan kata kunci lain atau hubungi admin langsung
                        melalui WhatsApp.
                    </p>
                    <button
                        type="button"
                        class="mt-4 rounded-full bg-[#FF5722] px-4 py-2 text-xs font-bold text-white shadow transition hover:bg-[#EA580C]"
                        @click="searchQuery = ''"
                    >
                        Tampilkan Semua Pertanyaan
                    </button>
                </div>

                <!-- Accordion Items -->
                <div v-else class="space-y-3">
                    <div
                        v-for="faq in filteredFaqs"
                        :key="faq.id"
                        class="overflow-hidden rounded-2xl border shadow-sm transition-all duration-300"
                        :class="[
                            openFaqId === faq.id
                                ? 'border-[#FF5722]/40 bg-white shadow-md dark:border-[#FF5722]/40 dark:bg-zinc-900'
                                : 'border-zinc-200 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900/70 dark:hover:border-zinc-700',
                        ]"
                    >
                        <button
                            type="button"
                            class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left font-bold text-zinc-900 transition hover:bg-zinc-50 dark:text-white dark:hover:bg-zinc-800/50"
                            :aria-expanded="openFaqId === faq.id"
                            @click="toggleFaq(faq.id)"
                        >
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-lg bg-orange-100 text-xs font-bold text-[#FF5722] dark:bg-orange-950/60"
                                >
                                    {{ faq.id }}
                                </span>
                                <div>
                                    <span
                                        class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                    >
                                        {{ faq.q }}
                                    </span>
                                    <span
                                        class="ml-2 hidden rounded-full bg-zinc-100 px-2 py-0.5 text-[10px] font-semibold text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400 sm:inline"
                                    >
                                        {{ faq.category }}
                                    </span>
                                </div>
                            </div>

                            <ChevronDown
                                class="h-4 w-4 flex-shrink-0 text-zinc-400 transition-transform duration-300 ease-in-out"
                                :class="{
                                    'rotate-180 text-[#FF5722]':
                                        openFaqId === faq.id,
                                }"
                            />
                        </button>

                        <!-- Smooth Accordion Animated Collapse / Expand -->
                        <div
                            class="grid transition-all duration-300 ease-in-out"
                            :class="
                                openFaqId === faq.id
                                    ? 'grid-rows-[1fr] opacity-100'
                                    : 'grid-rows-[0fr] opacity-0'
                            "
                        >
                            <div class="overflow-hidden">
                                <div
                                    class="border-t border-zinc-100 bg-zinc-50/80 px-5 py-4 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300 sm:pl-14 sm:text-sm"
                                >
                                    {{ faq.a }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Contact & Help Box -->
            <div
                class="mt-12 overflow-hidden rounded-3xl border border-orange-200 bg-gradient-to-tr from-orange-50 via-white to-amber-50 p-6 shadow-xl dark:border-orange-950/60 dark:from-zinc-900 dark:via-zinc-900 dark:to-orange-950/30 sm:p-10"
            >
                <div
                    class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center"
                >
                    <div>
                        <span
                            class="inline-block rounded-full bg-[#FF5722]/15 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#FF5722]"
                        >
                            Layanan Wargi
                        </span>
                        <h2
                            class="mt-2 text-xl font-bold text-zinc-900 dark:text-white sm:text-2xl"
                        >
                            Belum Menemukan Jawaban yang Dicari?
                        </h2>
                        <p
                            class="mt-1.5 max-w-xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            Pengurus paguyuban Kumpulan Wargi Sukapura siap
                            membantu Anda menelusuri garis keturunan leluhur
                            atau mendaftarkan keluarga baru ke dalam pohon
                            silsilah resmi.
                        </p>
                    </div>

                    <div
                        class="flex flex-shrink-0 flex-col gap-2.5 sm:flex-row"
                    >
                        <a
                            href="https://wa.me/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#FF5722] px-5 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-[#EA580C]"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>Hubungi WhatsApp Admin</span>
                        </a>

                        <Link
                            href="/laporkan-masalah"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-4 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                        >
                            <span>Laporkan Kendala</span>
                        </Link>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
