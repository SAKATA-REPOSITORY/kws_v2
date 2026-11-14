<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import {
    Calendar,
    CheckCircle2,
    Database,
    EyeOff,
    FileText,
    Lock,
    Mail,
    MapPin,
    MessageCircle,
    Scale,
    Shield,
    ShieldCheck,
    TreeDeciduous,
    UserCheck,
    Users,
} from 'lucide-vue-next';

const { t } = useLocale();

// 6 Pilar Komitmen Pelindungan Data KWS
const policyPrinciples = [
    {
        number: '01',
        title: 'Penghormatan Privasi Dzuriah',
        desc: 'Kami memandang data silsilah keluarga sebagai amanah kehormatan leluhur yang wajib dijaga kerahasiaannya dengan penuh rasa tanggung jawab moral dan hukum.',
        icon: ShieldCheck,
    },
    {
        number: '02',
        title: 'Kepatuhan Regulasi UU PDP',
        desc: 'Seluruh mekanisme pengumpulan, pemrosesan, dan penyimpanan data tunduk pada ketentuan Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.',
        icon: Scale,
    },
    {
        number: '03',
        title: 'Pemisahan Data Publik & Rahasia',
        desc: 'Informasi kontak pribadi, NIK, dan dokumen identitas dipisahkan secara ketat dan TIDAK PERNAH ditampilkan di diagram silsilah publik.',
        icon: EyeOff,
    },
    {
        number: '04',
        title: 'Verifikasi Berbasis Naskah Resmi',
        desc: 'Data silsilah hanya ditambahkan setelah melalui validasi silang dengan kitab catatan nasab resmi Sukapura dan konfirmasi dewan sesepuh.',
        icon: Database,
    },
    {
        number: '05',
        title: 'Hak Koreksi & Pemutakhiran Wargi',
        desc: 'Setiap anggota keluarga memiliki hak penuh untuk memeriksa, mengoreksi kekeliruan penulisan, atau memohon pembaruan data silsilah mereka.',
        icon: UserCheck,
    },
    {
        number: '06',
        title: 'Pencadangan Aman Terenkripsi',
        desc: 'Arsip silsilah digital dicadangkan secara berkala ke infrastruktur cloud terenkripsi guna mencegah risiko kehilangan data bersejarah.',
        icon: Lock,
    },
];

// Rincian Klasifikasi Data
const dataCategories = [
    {
        category: 'Data Silsilah Publik (Dapat Diakses Terbuka)',
        badge: 'Publik Terbatas',
        badgeColor:
            'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
        items: [
            'Nama lengkap wargi dan nama panggilan keluarga',
            'Hubungan garis keturunan (orang tua, anak, saudara kandung, pasangan)',
            'Tingkat generasi dalam trah keadipatian Sukapura',
            'Gelar kehormatan / trah adat tradisi kasukapuraan (misalnya: Raden, Raden Ayu, Raden Tumenggung)',
            'Status kehidupan (hidup atau tahun wafat)',
            'Lokasi makam leluhur bersejarah (khusus figur leluhur kasukapuraan)',
        ],
    },
    {
        category: 'Data Sensitif & Rahasia (Hanya Akses Admin Arsiparis)',
        badge: 'Rahasia & Terenkripsi',
        badgeColor:
            'bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300',
        items: [
            'Nomor Induk Kependudukan (NIK) dan dokumen kependudukan (KTP/KK)',
            'Nomor telepon / kontak WhatsApp pribadi',
            'Alamat surat elektronik (email) pribadi',
            'Alamat domisili tempat tinggal lengkap anggota keluarga',
            'Foto dokumen fisik akta kelahiran atau naskah keluarga kuno yang bersifat privat',
            'Catatan internal verifikasi hubungan kekerabatan oleh pengurus',
        ],
    },
    {
        category: 'Data Teknis & Aksesibilitas Sistem',
        badge: 'Lokal Perangkat',
        badgeColor:
            'bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300',
        items: [
            'Pilihan tema visual (mode terang atau mode gelap)',
            'Pilihan bahasa antarmuka (Bahasa Indonesia, Basa Sunda, English)',
            'Pengaturan aksesibilitas pengguna (skala ukuran teks, kontras tinggi, font disleksia)',
            'Log keamanan sesi untuk mencegah akses tidak sah dan upaya peretasan',
        ],
    },
];
</script>

<template>
    <PublicLayout :title="t('nav_privacy')" :has-hero="false">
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
                    {{ t('nav_privacy') }}
                </span>
            </nav>

            <!-- Hero Header Box -->
            <div
                class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <div class="flex items-center gap-2.5">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#1B4D20]/20 bg-[#1B4D20]/10 px-3 py-1 text-xs font-bold text-[#1B4D20] dark:border-[#F5B800]/30 dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                    >
                        <Shield class="h-3.5 w-3.5" />
                        <span>Dokumen Resmi Paguyuban</span>
                    </span>
                    <span
                        class="rounded-full bg-zinc-100 px-3 py-1 text-xs font-medium text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400"
                    >
                        Versi 2.0 (2026)
                    </span>
                </div>

                <h1
                    class="mt-4 text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                >
                    Kebijakan Privasi KWS
                </h1>

                <p
                    class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                >
                    Komitmen Perlindungan Data Pribadi & Kerahasiaan Silsilah
                    Keluarga Kasukapuraan
                </p>

                <p
                    class="mt-4 max-w-3xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                >
                    <strong
                        class="notranslate text-zinc-900 dark:text-white"
                        translate="no"
                        >Kumpulan Wargi Sukapura (KWS)</strong
                    >
                    berkomitmen penuh untuk melindungi privasi, integritas, dan
                    keamanan informasi seluruh anggota keluarga besar dzuriah
                    Bupati Sukapura (Dinasti Wiradadaha). Dokumen ini
                    menjelaskan bagaimana kami mengumpulkan, mengelola,
                    memverifikasi, dan menjaga catatan silsilah Anda dengan
                    aman, bermartabat, dan sesuai hukum yang berlaku di
                    Indonesia.
                </p>

                <!-- Quick Metadata Bar -->
                <div
                    class="mt-6 flex flex-wrap items-center gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-400 sm:gap-6"
                >
                    <div class="flex items-center gap-1.5">
                        <Calendar
                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <span>Berlaku Efektif: 1 Januari 2026</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Scale
                            class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                        />
                        <span>Kepatuhan: UU No. 27/2022 (PDP)</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Users
                            class="h-4 w-4 text-blue-600 dark:text-blue-400"
                        />
                        <span>Dewan Arsiparis Paguyuban KWS</span>
                    </div>
                </div>
            </div>

            <!-- Content Sections Container -->
            <div class="mt-8 space-y-8 sm:space-y-10">
                <!-- Section 1: 6 Prinsip Pelindungan Data -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        6 Prinsip Utama Pelindungan Data Silsilah
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        KWS memegang teguh prinsip-prinsip moralitas Sunda dan
                        standar hukum modern dalam pengelolaan setiap baris data
                        garis keturunan:
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="p in policyPrinciples"
                            :key="p.number"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:border-[#1B4D20]/50 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-800/50 sm:p-6"
                        >
                            <span
                                class="pointer-events-none absolute -right-2 -top-4 select-none text-7xl font-black text-zinc-100/80 transition-all duration-300 group-hover:text-emerald-50 dark:text-zinc-800/25 dark:group-hover:text-zinc-700/30"
                                aria-hidden="true"
                            >
                                {{ p.number }}
                            </span>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#F5B800]/40 bg-[#1B4D20] text-[#F5B800] shadow-sm transition group-hover:scale-105 group-hover:border-[#F5B800] dark:border-[#1B4D20]/50 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    >
                                        <component
                                            :is="p.icon"
                                            class="h-5 w-5"
                                        />
                                    </div>
                                    <span
                                        class="rounded-full border border-zinc-200/80 bg-zinc-50 px-2.5 py-0.5 text-[10px] font-bold text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-zinc-400"
                                    >
                                        {{ p.number }}
                                    </span>
                                </div>

                                <h3
                                    class="mt-4 text-sm font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] sm:text-base"
                                >
                                    {{ p.title }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                                >
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Klasifikasi Data yang Dikelola -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Klasifikasi & Batasan Keterbukaan Data
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Kami membedakan secara tegas antara informasi silsilah
                        yang dapat diakses bersama dengan data kontak pribadi
                        yang dirahasiakan:
                    </p>

                    <div class="mt-6 space-y-5">
                        <div
                            v-for="cat in dataCategories"
                            :key="cat.category"
                            class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/40 sm:p-6"
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <h3
                                    class="text-sm font-bold text-zinc-900 dark:text-white sm:text-base"
                                >
                                    {{ cat.category }}
                                </h3>
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    :class="cat.badgeColor"
                                >
                                    {{ cat.badge }}
                                </span>
                            </div>

                            <ul class="mt-4 grid gap-2.5 sm:grid-cols-2">
                                <li
                                    v-for="item in cat.items"
                                    :key="item"
                                    class="flex items-start gap-2.5 text-xs text-zinc-600 dark:text-zinc-300 sm:text-sm"
                                >
                                    <CheckCircle2
                                        class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span>{{ item }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Tujuan & Pemanfaatan Data -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Tujuan Pemrosesan Data Silsilah
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Data yang dipercayakan kepada KWS hanya digunakan
                        semata-mata untuk kepentingan pelestarian keluarga
                        besar, antara lain:
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div
                            class="flex items-start gap-3.5 rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <TreeDeciduous class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    Merawat Obor Silsilah (Ulah Pareumeun Obor)
                                </h3>
                                <p
                                    class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    Mendokumentasikan rantai garis keturunan
                                    agar generasi penerus tetap mengenal
                                    leluhur, asal-usul darah, dan saudara
                                    seketurunan.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-3.5 rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <ShieldCheck class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    Validasi & Autentikasi Keturunan
                                </h3>
                                <p
                                    class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    Memverifikasi klaim silsilah baru
                                    berdasarkan kitab catatan kuno, manuskrip
                                    Raden Tumenggung Wiradadaha, dan konfirmasi
                                    para inohong.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-3.5 rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Users class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    Silaturahmi & Pertemuan Akbar Wargi
                                </h3>
                                <p
                                    class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    Menghubungi anggota keluarga untuk undangan
                                    resmi halalbihalal tahunan, sarasehan
                                    budaya, serta agenda ziarah makam leluhur
                                    (*kabuyutan*).
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-3.5 rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Lock class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    Tidak Ada Komersialisasi Data
                                </h3>
                                <p
                                    class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    KWS berjanji tidak akan pernah menjual,
                                    menyewakan, atau memberikan data pribadi
                                    wargi kepada pihak ketiga atau pengiklan
                                    mana pun.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Hak Anggota Keluarga -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Hak-Hak Anda Selaku Anggota Keluarga
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Sesuai amanat undang-undang dan etika kekeluargaan KWS,
                        Anda memiliki hak-hak penting berikut:
                    </p>

                    <div class="mt-6 space-y-3.5">
                        <div
                            class="flex items-start gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <span
                                class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                                >1</span
                            >
                            <div>
                                <strong
                                    class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                    >Hak Memeriksa & Mengakses Catatan:</strong
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Anda berhak mengetahui garis silsilah
                                    keluarga Anda yang telah tercatat dalam
                                    sistem arsip KWS.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <span
                                class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                                >2</span
                            >
                            <div>
                                <strong
                                    class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                    >Hak Mengoreksi Data (Ralat):</strong
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Jika terdapat kekeliruan penulisan nama,
                                    tanggal kelahiran/wafat, atau hubungan
                                    nasab, Anda dapat mengajukan ralat dengan
                                    menyertakan bukti pendukung.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <span
                                class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                                >3</span
                            >
                            <div>
                                <strong
                                    class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                    >Hak Pembatasan Tampilan Publik:</strong
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Atas permohonan tertulis yang sah, wargi
                                    dapat meminta data tertentu hanya disimpan
                                    dalam arsip internal tanpa dipublikasikan
                                    secara terbuka.
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-start gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <span
                                class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                                >4</span
                            >
                            <div>
                                <strong
                                    class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                    >Hak Konsultasi Nasab Langsung:</strong
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Anda dapat berkonsultasi langsung dengan
                                    dewan arsiparis KWS melalui jalur komunikasi
                                    resmi kami.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 5: Kontak Petugas Data & Sekretariat -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Saluran Komunikasi Privasi Data
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Apabila Anda memiliki pertanyaan, keberatan, atau ingin
                        mengajukan permohonan koreksi data silsilah, silakan
                        hubungi kami melalui saluran resmi berikut:
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <div
                            class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/50"
                        >
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800]"
                            >
                                <Mail class="h-4 w-4" />
                            </div>
                            <div
                                class="mt-3 text-xs font-bold text-zinc-900 dark:text-white"
                            >
                                Email Arsiparis
                            </div>
                            <div
                                class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                            >
                                info@kwsilsilah.com
                            </div>
                        </div>

                        <div
                            class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/50"
                        >
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white"
                            >
                                <MessageCircle class="h-4 w-4" />
                            </div>
                            <div
                                class="mt-3 text-xs font-bold text-zinc-900 dark:text-white"
                            >
                                WhatsApp Pengurus
                            </div>
                            <div
                                class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                            >
                                Layanan Konsultasi Cepat
                            </div>
                        </div>

                        <div
                            class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/50"
                        >
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800]"
                            >
                                <MapPin class="h-4 w-4" />
                            </div>
                            <div
                                class="mt-3 text-xs font-bold text-zinc-900 dark:text-white"
                            >
                                Sekretariat Pusat
                            </div>
                            <div
                                class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                            >
                                Sukapura & Pamijahan, Tasikmalaya
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <Link
                            href="/kontak"
                            class="inline-flex items-center gap-2 rounded-full bg-[#1B4D20] px-6 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#E5AC00] sm:text-sm"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>Hubungi Sekretariat Sekarang</span>
                        </Link>
                        <Link
                            href="/ketentuan-layanan"
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                        >
                            <FileText class="h-4 w-4" />
                            <span>Baca Ketentuan Layanan</span>
                        </Link>
                    </div>
                </section>
            </div>
        </div>
    </PublicLayout>
</template>
