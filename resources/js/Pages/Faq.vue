<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import {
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
    <PublicLayout
        title="Pertanyaan yang Sering Diajukan (FAQ) - Kumpulan Wargi Sukapura"
        :has-hero="false"
    >
        <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8">
            <!-- Breadcrumb Navigation -->
            <nav
                class="mb-4 flex items-center gap-2 text-xs font-medium text-zinc-500 dark:text-zinc-400"
                aria-label="Breadcrumb"
            >
                <Link
                    href="/"
                    class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                >
                    Beranda
                </Link>
                <span>/</span>
                <span class="font-semibold text-zinc-800 dark:text-zinc-200">
                    Tanya Jawab (FAQ)
                </span>
            </nav>

            <!-- Hero Header Box -->
            <div
                class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-[#1B4D20]/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:bg-[#52c25e]/15 dark:text-[#52c25e]"
                >
                    <HelpCircle class="h-4 w-4" />
                    <span>Pusat Bantuan & Jawaban Resmi (20 Tanya Jawab)</span>
                </div>

                <h1
                    class="mt-3 text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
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
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-10 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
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
                                ? 'border-[#1B4D20] bg-[#1B4D20] text-[#F5B800] shadow-sm dark:border-[#52c25e] dark:bg-[#1B4D20] dark:text-[#F5B800]'
                                : 'border-zinc-200 bg-zinc-50 text-zinc-700 hover:border-zinc-300 hover:bg-[#EEF3EE] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-300',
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
                        class="font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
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
                        class="mt-4 rounded-full bg-[#1B4D20] px-4 py-2 text-xs font-bold text-[#F5B800] shadow transition hover:bg-[#123616]"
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
                                ? 'border-[#1B4D20]/40 bg-white shadow-md dark:border-[#52c25e]/40 dark:bg-zinc-900'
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
                                    class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-lg bg-[#1B4D20]/10 text-xs font-bold text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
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
                                    'rotate-180 text-[#1B4D20] dark:text-[#F5B800]':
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
                class="mt-12 overflow-hidden rounded-3xl border border-[#1B4D20]/20 bg-gradient-to-tr from-[#EEF3EE]/90 via-white to-[#F8FAF7] p-6 shadow-xl dark:border-zinc-800 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-900 sm:p-10"
            >
                <div
                    class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center"
                >
                    <div>
                        <span
                            class="inline-block rounded-full bg-[#1B4D20]/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#1B4D20] dark:bg-[#52c25e]/15 dark:text-[#52c25e]"
                        >
                            Layanan Wargi
                        </span>
                        <h2
                            class="mt-2 text-xl font-bold text-[#1B4D20] dark:text-white sm:text-2xl"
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
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616]"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>Hubungi WhatsApp Admin</span>
                        </a>

                        <Link
                            href="/laporkan-masalah"
                            class="inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-4 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-[#EEF3EE] dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                        >
                            <span>Laporkan Kendala</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
