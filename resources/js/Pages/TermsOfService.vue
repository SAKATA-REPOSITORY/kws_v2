<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import {
    BookOpen,
    Calendar,
    CheckCircle2,
    HeartHandshake,
    HelpCircle,
    Landmark,
    Lock,
    MessageCircle,
    Scale,
    Scroll,
    ShieldAlert,
    ShieldCheck,
} from 'lucide-vue-next';
import { computed } from 'vue';

const { t, currentLocale } = useLocale();

const effectiveDate = computed(() => {
    const localeMap: Record<string, string> = {
        id: 'id-ID',
        su: 'id-ID',
        en: 'en-US',
    };
    const locale = localeMap[currentLocale.value] || 'id-ID';
    return new Intl.DateTimeFormat(locale, {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date());
});

// 6 Pilar Tata Tertib Penggunaan Platform Silsilah KWS
const termsPrinciples = [
    {
        number: '01',
        title: 'Keaslian Data & Kejujuran Moral',
        desc: 'Setiap anggota keluarga yang mengajukan penambahan atau pemutakhiran silsilah wajib memberikan informasi yang benar, jujur, dan berlandaskan iktikad baik.',
        icon: ShieldCheck,
    },
    {
        number: '02',
        title: 'Larangan Keras Pemalsuan Nasab',
        desc: 'Memalsukan hubungan darah, memanipulasi silsilah, atau mencatut gelar kebangsawanan tanpa naskah pendukung yang sah dilarang keras dan akan dibatalkan sepihak.',
        icon: ShieldAlert,
    },
    {
        number: '03',
        title: 'Hak Kekayaan Intelektual & Cagar Budaya',
        desc: 'Diagram pohon silsilah, arsip digital Dinasti Wiradadaha sejak 1632, dan logo KWS (1920) adalah warisan sejarah paguyuban yang dilindungi undang-undang.',
        icon: Landmark,
    },
    {
        number: '04',
        title: 'Larangan Komersialisasi Arsip Silsilah',
        desc: 'Dilarang memperjualbelikan data silsilah, menyebarluaskan untuk kepentingan komersial, atau memanfaatkannya untuk tujuan di luar ikatan silaturahmi paguyuban.',
        icon: Lock,
    },
    {
        number: '05',
        title: 'Adab Basa Sunda & Kasukapuraan',
        desc: 'Seluruh interaksi antarsesama wargi mengedepankan etika silih asih, silih asah, silih asuh, menjunjung tata krama sopan santun, dan menghindari perpecahan.',
        icon: HeartHandshake,
    },
    {
        number: '06',
        title: 'Kewenangan Mutlak Dewan Sesepuh',
        desc: 'Dewan Sesepuh dan Arsiparis KWS berhak penuh memvalidasi, menunda, atau menolak permohonan silsilah yang tidak memiliki dasar dokumen nasab otentik.',
        icon: Scale,
    },
];

// Rincian Hak & Kewajiban
const userObligations = [
    {
        title: 'Kewajiban Wargi & Pengguna Platform',
        badge: 'Kewajiban Pengguna',
        badgeColor:
            'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
        items: [
            'Menjaga kehormatan nama baik keluarga besar trah leluhur Kasukapuraan.',
            'Menyertakan salinan dokumen pendukung fisik (catatan kuno keluarga, akta, atau rekomendasi sesepuh) saat mendaftar.',
            'Tidak menyalahgunakan akun, hak akses, atau fitur platform untuk tindakan melanggar hukum.',
            'Melaporkan kepada pengurus apabila menemukan kekeliruan penulisan atau dugaan klaim silsilah tidak sah.',
            'Menjaga kerahasiaan nomor kontak atau data pribadi wargi lain yang diketahui melalui paguyuban.',
        ],
    },
    {
        title: 'Hak-Hak Resmi Anggota Terdaftar KWS',
        badge: 'Hak Istimewa Wargi',
        badgeColor:
            'bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300',
        items: [
            'Tercatat secara sah dalam basis data pohon silsilah digital Kumpulan Wargi Sukapura.',
            'Mendapatkan penerbitan lembar silsilah resmi (surat keterangan dzuriah) yang disahkan pengurus.',
            'Memperoleh undangan resmi pertemuan akbar wargi tahunan, halalbihalal, dan ziarah makam leluhur (*kabuyutan*).',
            'Hak bersuara dan mengusulkan koreksi data kekeluargaan melalui musyawarah dewan arsiparis.',
            'Mengakses fitur pencarian interaktif dan penelusuran hubungan kekerabatan antargenerasi.',
        ],
    },
];
</script>

<template>
    <PublicLayout :title="t('nav_terms')" :has-hero="false">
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
                    {{ t('nav_terms') }}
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
                        <Scroll class="h-3.5 w-3.5" />
                        <span>Tata Tertib Resmi Paguyuban</span>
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
                    Ketentuan Layanan KWS
                </h1>

                <p
                    class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                >
                    Pedoman Penggunaan Platform Silsilah Digital & Kode Etik
                    Dzuriah Sukapura
                </p>

                <p
                    class="mt-4 max-w-3xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                >
                    Selamat datang di platform digital resmi
                    <strong
                        class="notranslate text-zinc-900 dark:text-white"
                        translate="no"
                        >Kumpulan Wargi Sukapura (KWS)</strong
                    >, wadah perhimpunan kekeluargaan dzuriah Bupati Sukapura
                    (Dinasti Wiradadaha) yang didirikan secara resmi sejak tahun
                    1920. Dengan mengakses, menelusuri, atau mendaftarkan diri
                    dalam sistem silsilah ini, Anda menyetujui seluruh ketentuan
                    layanan, kode etik, dan adab kekeluargaan yang tertuang di
                    bawah ini.
                </p>

                <!-- Quick Metadata Bar -->
                <div
                    class="mt-6 flex flex-wrap items-center gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-400 sm:gap-6"
                >
                    <div class="flex items-center gap-1.5">
                        <Calendar
                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <span>Berlaku Sejak: {{ effectiveDate }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <BookOpen
                            class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                        />
                        <span>Landasan: AD/ART Paguyuban KWS (1920)</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Scale
                            class="h-4 w-4 text-blue-600 dark:text-blue-400"
                        />
                        <span>Otoritas: Dewan Sesepuh KWS</span>
                    </div>
                </div>
            </div>

            <!-- Content Sections Container -->
            <div class="mt-8 space-y-8 sm:space-y-10">
                <!-- Section 1: 6 Tata Tertib Utama -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        6 Prinsip Tata Tertib Penggunaan Platform
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Setiap wargi yang menggunakan platform silsilah digital
                        ini terikat pada pedoman keluhuran adab Kasukapuraan
                        berikut:
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="p in termsPrinciples"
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

                <!-- Section 2: Hak & Kewajiban Wargi -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Hak & Kewajiban Anggota Keluarga
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Hubungan saling menghormati dan kerja sama yang harmonis
                        antara wargi dan pengurus paguyuban KWS:
                    </p>

                    <div class="mt-6 space-y-5">
                        <div
                            v-for="cat in userObligations"
                            :key="cat.title"
                            class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/40 sm:p-6"
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <h3
                                    class="text-sm font-bold text-zinc-900 dark:text-white sm:text-base"
                                >
                                    {{ cat.title }}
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

                <!-- Section 3: Mekanisme Verifikasi Silsilah -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Alur & Mekanisme Pengesahan Silsilah Baru
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Demi menjaga kemurnian nasab leluhur, setiap penambahan
                        anggota baru melewati tahapan verifikasi yang ketat:
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-4">
                        <div
                            class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                            >
                                01
                            </div>
                            <h3
                                class="mt-3 text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                            >
                                Pengajuan Berkas
                            </h3>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                            >
                                Mengisi formulir pendaftaran anggota dengan
                                menyertakan naskah silsilah keluarga cabang.
                            </p>
                        </div>

                        <div
                            class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                            >
                                02
                            </div>
                            <h3
                                class="mt-3 text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                            >
                                Uji Silang Manuskrip
                            </h3>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                            >
                                Arsiparis mencocokkan nama leluhur dengan kitab
                                induk silsilah Dinasti Wiradadaha Sukapura.
                            </p>
                        </div>

                        <div
                            class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                            >
                                03
                            </div>
                            <h3
                                class="mt-3 text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                            >
                                Sidang Sesepuh
                            </h3>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                            >
                                Dalam hal terdapat keraguan atau variasi
                                riwayat, berkas dibahas bersama dewan sesepuh
                                KWS.
                            </p>
                        </div>

                        <div
                            class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-800/60"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                            >
                                04
                            </div>
                            <h3
                                class="mt-3 text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                            >
                                Penerbitan & Rilis
                            </h3>
                            <p
                                class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                            >
                                Data diintegrasikan secara resmi ke pohon
                                silsilah digital dan dapat diakses keluarga.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Penyelesaian Sengketa & Forum Musyawarah -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div class="grid gap-6 lg:grid-cols-12">
                        <div class="lg:col-span-8">
                            <h2
                                class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            >
                                Penyelesaian Perbedaan Pendapat secara
                                Kekeluargaan
                            </h2>
                            <p
                                class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                            >
                                Silsilah keluarga yang telah merentang selama
                                lebih dari empat abad (sejak Raden Tumenggung
                                Wiradadaha I tahun 1632) terkadang memiliki
                                variasi penuturan lisan antar-cabang keturunan.
                                Apabila timbul perbedaan pendapat mengenai
                                urutan silsilah atau penulisan gelar:
                            </p>
                            <ul
                                class="mt-4 space-y-2.5 text-xs text-zinc-600 dark:text-zinc-300 sm:text-sm"
                            >
                                <li class="flex items-start gap-2">
                                    <CheckCircle2
                                        class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span
                                        >Penyelesaian wajib diutamakan melalui
                                        musyawarah mufakat di Sekretariat Pusat
                                        KWS Tasikmalaya.</span
                                    >
                                </li>
                                <li class="flex items-start gap-2">
                                    <CheckCircle2
                                        class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span
                                        >Keputusan akhir dewan sesepuh
                                        berdasarkan manuskrip tertua dan catatan
                                        resmi KWS bersifat mengikat.</span
                                    >
                                </li>
                                <li class="flex items-start gap-2">
                                    <CheckCircle2
                                        class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span
                                        >Dilarang membawa perdebatan nasab ke
                                        ruang publik media sosial yang dapat
                                        mencoreng martabat paguyuban.</span
                                    >
                                </li>
                            </ul>
                        </div>

                        <div
                            class="flex flex-col justify-between rounded-2xl border border-[#F5B800]/30 bg-[#1B4D20]/5 p-5 dark:border-[#F5B800]/20 dark:bg-zinc-800/50 lg:col-span-4"
                        >
                            <div>
                                <div
                                    class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                >
                                    Falsafah Sunda
                                </div>
                                <blockquote
                                    class="mt-3 text-xs italic leading-relaxed text-zinc-700 dark:text-zinc-300"
                                >
                                    "Kudu silih asih, silih asah, jeung silih
                                    asuh. Rempug jukung sauyunan, sareundeuk
                                    saigel, sabobot sapihanean."
                                </blockquote>
                            </div>
                            <div
                                class="mt-4 border-t border-zinc-200/60 pt-3 text-[11px] font-semibold text-zinc-500 dark:border-zinc-700 dark:text-zinc-400"
                            >
                                Nilai Luhur Warisan Kasukapuraan
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 5: Bantuan & Kontak Pengurus -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Pertanyaan Mengenai Ketentuan Layanan?
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        Tim arsiparis dan dewan pengurus KWS siap menjawab dan
                        membantu konsultasi Anda seputar pedoman dan tata tertib
                        keanggotaan silsilah:
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <Link
                            href="/kontak"
                            class="inline-flex items-center gap-2 rounded-full bg-[#1B4D20] px-6 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#E5AC00] sm:text-sm"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>Konsultasi dengan Pengurus</span>
                        </Link>
                        <Link
                            href="/kebijakan-privasi"
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                        >
                            <ShieldCheck class="h-4 w-4" />
                            <span>Baca Kebijakan Privasi</span>
                        </Link>
                        <Link
                            href="/faq"
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                        >
                            <HelpCircle class="h-4 w-4" />
                            <span>Tanya Jawab (FAQ)</span>
                        </Link>
                    </div>
                </section>
            </div>
        </div>
    </PublicLayout>
</template>
