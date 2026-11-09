<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Award,
    BookOpen,
    Building2,
    Calendar,
    Compass,
    Flame,
    HeartHandshake,
    HelpCircle,
    History,
    Landmark,
    Library,
    MapPin,
    MessageCircle,
    Scroll,
    Shield,
    ShieldCheck,
    TreeDeciduous,
    Users,
} from 'lucide-vue-next';
import { computed } from 'vue';

const { t } = useLocale();
const page = usePage();
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);

// 6 Tonggak Sejarah Sukapura & KWS
const defaultMilestones = [
    {
        year: '26 Juli 1632',
        title: 'Pengukuhan Kadipaten Sukapura',
        era: 'Era Sukakerta',
        desc: 'Raden Ngabehi Wirawangsa dianugerahi piagam Sultan Agung Mataram dan diangkat sebagai bupati pertama bergelar Raden Tumenggung (R.T.) Wiradadaha I pada 9 Muharam tahun Jim Akhir.',
    },
    {
        year: '1632 - 1832',
        title: 'Pemerintahan Sukaraja & Leuwiloa',
        era: 'Era Perintis',
        desc: 'Pusat pemerintahan awal Sukapura bertempat di Leuwiloa dan Sukaraja, melahirkan para pemimpin dinasti Wiradadaha yang meletakkan dasar ketertiban dan kemakmuran Priangan Timur.',
    },
    {
        year: '1832 - 1901',
        title: 'Era Keemasan Ibukota Manonjaya',
        era: 'Era Manonjaya',
        desc: 'Pemindahan ibukota ke Manonjaya (Harjawinangun) oleh R.T. Wiradadaha VIII (Dalem Danuningrat) dan dilanjutkan oleh Dalem Bintang, ditandai pembangunan Masjid Agung Manonjaya (1832).',
    },
    {
        year: '1901 - 1913',
        title: 'Transisi Menuju Tasikmalaya',
        era: 'Era Modern',
        desc: 'Pusat pemerintahan dipindahkan ke Tasikmalaya pada tahun 1901, hingga nama Sukapura resmi disesuaikan menjadi Kabupaten Tasikmalaya pada 1913 sebagai pusat ekonomi dan peradaban baru.',
    },
    {
        year: '1920',
        title: 'Pendirian Resmi Paguyuban KWS',
        era: 'Kelahiran KWS',
        desc: 'Para sesepuh dan keturunan dzuriah bupati Sukapura resmi menghimpun diri dalam wadah Kumpulan Wargi Sukapura (KWS) untuk merawat naskah kuno silsilah, makam leluhur, dan tali silaturahmi.',
    },
    {
        year: 'Masa Kini',
        title: 'Silsilah Digital Terpadu KWS',
        era: 'Era Digital',
        desc: 'Pengembangan platform pohon silsilah digital interaktif guna memudahkan pencarian garis keturunan, verifikasi wargi baru, dan pelestarian arsip sejarah leluhur secara abadi.',
    },
];

const milestones = computed(() => {
    const raw = siteSettings.value.about_history_timeline;
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((m: any) => ({
            year: m.year || '',
            title: m.title || '',
            era: m.era || 'Era Sukapura',
            desc: m.desc || '',
        }));
    }
    return defaultMilestones;
});

// Situs Makam Leluhur & Cagar Budaya (Kabuyutan)
const defaultHeritageSites = [
    {
        name: 'Kompleks Makam Pasir Baganjing (Sukaraja)',
        title: 'Peristirahatan Dalem Sukapura Periode Perintis',
        desc: 'Situs makam keramat bersejarah di Sukaraja tempat bersemayamnya pendiri Kadipaten Sukapura, Raden Tumenggung Wiradadaha I (Dalem Pasir Baganjing) beserta sesepuh perintis trah Sukakerta abad ke-17.',
        location: 'Kecamatan Sukaraja, Kab. Tasikmalaya',
        icon: Landmark,
    },
    {
        name: 'Kompleks Makam Tanjungmalaya (Manonjaya)',
        title: 'Makam Para Dalem Era Ibukota Manonjaya',
        desc: 'Tempat peristirahatan terakhir para bupati Sukapura era keemasan Manonjaya, di antaranya Raden Tumenggung Wirahadiningrat (Dalem Bintang) serta para kerabat bupati dan inohong terdahulu.',
        location: 'Kecamatan Manonjaya, Kab. Tasikmalaya',
        icon: Landmark,
    },
    {
        name: 'Kompleks Makam Keramat Pamijahan',
        title: 'Situs Bersejarah & Wisata Religi Karuhun',
        desc: 'Kompleks ziarah makam Syekh Abdul Muhyi di selatan Tasikmalaya yang memiliki keterkaitan spiritual, riwayat dakwah Islam, dan pertalian nasab yang sangat erat dengan para leluhur Sukapura.',
        location: 'Kecamatan Bantarkalong, Kab. Tasikmalaya',
        icon: Compass,
    },
    {
        name: 'Masjid Agung Manonjaya (1832)',
        title: 'Cagar Budaya Nasional Warisan Kasukapuraan',
        desc: 'Masjid agung berarsitektur Sunda klasik dengan kekhasan atap tumpang dan tiang penyangga bersejarah yang dibangun oleh R.T. Wiradadaha VIII (Dalem Danuningrat) pada tahun 1832 Masehi.',
        location: 'Kawasan Alun-alun Manonjaya, Kab. Tasikmalaya',
        icon: Building2,
    },
];

const heritageSites = computed(() => {
    const raw = siteSettings.value.about_karuhun_sites;
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((s: any, idx: number) => ({
            name: s.title || s.name || '',
            title: s.location || 'Situs Bersejarah Karuhun Sukapura',
            desc: s.desc || '',
            location: s.location || 'Tasikmalaya, Jawa Barat',
            icon: idx % 2 === 0 ? Landmark : Building2,
        }));
    }
    return defaultHeritageSites;
});

// 4 Pilar Falsafah Hidup Luhur Kasukapuraan
const defaultPhilosophies = [
    {
        title: 'Inget Ka Purwadaksi',
        tagline: '"Ulah Melanggar Torek, Ulah Melanggar Titah"',
        desc: 'Amanat luhur para karuhun Sukapura agar generasi penerus pantang melanggar tatanan adat (torek), senantiasa mematuhi kebajikan dan syariat (titah), serta selalu ingat akan jati diri dan asal-usul diri (purwadaksi).',
        icon: Flame,
    },
    {
        title: 'Tri Tangtu di Bumi',
        tagline: 'Keseimbangan Kepemimpinan & Kebijakan',
        desc: 'Konsep kearifan Sunda yang memadukan peran Rama (penuntun moral/sesepuh), Resi (pendidik, arsiparis, dan penjaga naskah silsilah), serta Ratu (pelaksana amanah) demi keteraturan dan ketenteraman bersama.',
        icon: Landmark,
    },
    {
        title: 'Silih Asih, Asah, Asuh, Wawangi',
        tagline: 'Pondasi Luhur Persaudaraan Dzuriah',
        desc: 'Saling menyayangi dengan ketulusan hati (asih), saling mencerdaskan dan bertukar wawasan (asah), saling mengayomi dalam kesulitan (asuh), dan senantiasa saling mengharumkan nama baik keluarga besar (wawangi).',
        icon: HeartHandshake,
    },
    {
        title: 'Kasukapuraan & Handap Asor',
        tagline: 'Integritas, Kejujuran & Kerendahan Hati',
        desc: 'Keteladanan para Dalem Sukapura dalam kesederhanaan, kejujuran (leuleus jeujeur liat tali), pantang membanggakan diri secara berlebihan (adigung adiguna) atas garis trah, serta mengutamakan manfaat bagi sesama.',
        icon: Award,
    },
];

const philosophies = computed(() => {
    const raw = siteSettings.value.about_cultural_values;
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((p: any, idx: number) => ({
            title: p.title || '',
            tagline: p.tagline || 'Falsafah Luhur Kasukapuraan',
            desc: p.desc || '',
            icon: [Flame, Landmark, HeartHandshake, Award][idx % 4] || Award,
        }));
    }
    return defaultPhilosophies;
});

// 6 Pilar Program & Kegiatan Nyata KWS
const programs = [
    {
        title: 'Silaturahmi Akbar & Halalbihalal',
        desc: 'Agenda tahunan temu wargi akbar yang mengumpulkan ribuan dzuriah keturunan Sukapura lintas generasi dalam suasana persaudaraan yang guyub dan hangat.',
        icon: Users,
    },
    {
        title: 'Ziarah Leluhur & Napak Tilas Sejarah',
        desc: 'Rangkaian doa bersama dan ziarah makam leluhur ke Baganjing Sukaraja, Tanjungmalaya Manonjaya, dan Pamijahan menjelang peringatan Hari Jadi Tasikmalaya.',
        icon: Compass,
    },
    {
        title: 'Verifikasi & Tashih Silsilah Dzuriah',
        desc: 'Layanan penelusuran, pencocokan data kakek/buyut, dan pendaftaran keluarga baru ke dalam diagram silsilah resmi KWS tanpa dipungut biaya (gratis).',
        icon: BookOpen,
    },
    {
        title: 'Preservasi Manuskrip & Arsip Babad',
        desc: 'Perawatan fisik manuskrip beraksara kuno, naskah silsilah cetak (1970–2000), serta piagam bersejarah agar tetap tersimpan utuh di sekretariat pusat Sukapura.',
        icon: Scroll,
    },
    {
        title: 'Kemaslahatan Sosial & Bantuan Wargi',
        desc: 'Jejaring gotong royong kepedulian sosial mencakup santunan bagi sesama wargi, penggalangan bantuan kemanusiaan, serta beasiswa pendidikan.',
        icon: HeartHandshake,
    },
    {
        title: 'Kajian Sejarah & Budaya Kasukapuraan',
        desc: 'Sarasehan kebudayaan Sunda, pelestarian seni tradisi (seperti mamaos, kacapi suling, tata krama basa Kasukapuraan), serta literasi bagi anak cucu wargi.',
        icon: Library,
    },
];

// 4 Prinsip Dasar Penjagaan Marwah
const keyPrinciples = [
    {
        number: '1',
        title: 'Satu Titik Temu Seluruh Dzuriah',
        desc: 'Menjadi wadah berhimpun resmi bagi seluruh keturunan keluarga besar Sukapura tanpa membedakan status sosial, ekonomi, maupun wilayah domisili tinggal.',
    },
    {
        number: '2',
        title: 'Merawat Obor Silsilah Abadi',
        desc: 'Mencegah terjadinya pareumeun obor (terputusnya rantai ingatan silsilah) melalui dokumentasi digital yang akurat, terstruktur, dan mudah ditelusuri.',
    },
    {
        number: '3',
        title: 'Menjaga Keaslian Sejarah Tasikmalaya',
        desc: 'Mengawal orisinalitas narasi sejarah berdirinya Kadipaten Sukapura sejak 26 Juli 1632 sebagai akar peradaban Kabupaten dan Kota Tasikmalaya hari ini.',
    },
    {
        number: '4',
        title: 'Pengabdian Nyata untuk Masyarakat',
        desc: 'Meneladani budi pekerti para leluhur kasukapuraan dalam memberikan sumbangsih positif bagi pendidikan, keagamaan, budaya, dan kemajuan bangsa.',
    },
];
</script>

<template>
    <PublicLayout :title="t('nav_about')" :has-hero="false">
        <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8">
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
                    {{ t('nav_about') }}
                </span>
            </nav>

            <!-- Hero Header Box -->
            <div
                class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <h1
                    class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                >
                    <span class="notranslate" translate="no">{{
                        t('about_title')
                    }}</span>
                </h1>

                <p
                    class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                >
                    Paguyuban Dzuriah & Keluarga Besar Wiradadaha — Cikal Bakal Sejarah
                    Sukapura & Tasikmalaya Sejak 1632
                </p>

                <p
                    class="mt-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                >
                    <strong
                        class="notranslate text-zinc-900 dark:text-white"
                        translate="no"
                        >Kumpulan Wargi Sukapura (KWS)</strong
                    >
                    adalah perhimpunan kekeluargaan resmi yang menghimpun anak,
                    cucu, dan seluruh keturunan darah (<em class="italic"
                        >dzuriah</em
                    >) dari para Bupati Sukapura (Dinasti Wiradadaha) beserta
                    keluarga besar Sukapura tempo dulu. Didirikan secara formal
                    di Tasikmalaya pada tahun
                    <strong class="text-zinc-900 dark:text-white">1920</strong>,
                    KWS berkhidmat menjaga kelestarian nasab, memelihara situs
                    makam leluhur (<em class="italic">kabuyutan</em>), dan
                    memastikan obor silsilah tidak padam (<em class="italic"
                        >ulah pareumeun obor</em
                    >).
                </p>

                <!-- Quick Metadata Highlights -->
                <div
                    class="mt-6 grid grid-cols-2 gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-400 sm:grid-cols-4"
                >
                    <div class="flex items-center gap-2">
                        <History
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                26 Juli 1632
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Kelahiran Sukapura
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <Calendar
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                Tahun 1920
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Berdirinya KWS
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <Landmark
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                Sukapura, Tasik
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Pusat Tunggal Organisasi
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <TreeDeciduous
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                Lintas Generasi
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                Ribuan Dzuriah Wargi
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Sections Container -->
            <div class="mt-8 space-y-8 sm:space-y-10">
                <!-- Section 1: Hakikat & Peran Luhur KWS -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Hakikat & Makna Keberadaan Paguyuban KWS
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                    >
                        Dalam kebudayaan masyarakat Sunda, mengenal asal-usul
                        keluarga dan merawat hubungan kekerabatan adalah sebuah
                        kewajiban moral yang sangat mendasar. Ungkapan klasik
                        <em
                            class="font-semibold text-zinc-900 dark:text-zinc-100"
                            >"Kudu nyaho ka indung bapa, nini aki, buyut, bao,
                            jangga wareng, udeg-udeg, gantung siwur"</em
                        >
                        menjadi ruh di balik berdirinya KWS.
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div
                            v-for="p in keyPrinciples"
                            :key="p.number"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm transition-all duration-300 hover:border-[#1B4D20]/50 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-800/50 sm:p-6"
                        >
                            <!-- Watermark Number in Corner -->
                            <span
                                class="pointer-events-none absolute -right-2 -top-4 select-none text-7xl font-black text-zinc-100/80 transition-all duration-300 group-hover:text-emerald-50 dark:text-zinc-800/25 dark:group-hover:text-zinc-700/30"
                                aria-hidden="true"
                            >
                                0{{ p.number }}
                            </span>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#F5B800]/40 bg-[#1B4D20] text-sm font-black tracking-wide text-[#F5B800] shadow-sm transition duration-300 group-hover:scale-105 group-hover:border-[#F5B800] dark:border-[#1B4D20]/50 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    >
                                        0{{ p.number }}
                                    </div>
                                    <span
                                        class="rounded-full border border-zinc-200/80 bg-zinc-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-zinc-400"
                                    >
                                        0{{ p.number }} / 04
                                    </span>
                                </div>

                                <h3
                                    class="mt-4 text-sm font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] sm:text-base"
                                >
                                    {{ p.title }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm sm:leading-relaxed"
                                >
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Kronik Sejarah Kadipaten Sukapura (1632 - Masa Kini) -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Kronik Sejarah: Dari Sukakerta, Manonjaya, Hingga
                        Tasikmalaya
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                    >
                        Kabupaten Sukapura merupakan entitas historis yang
                        menjadi cikal bakal langsung dari Kabupaten dan Kota
                        Tasikmalaya saat ini. Didirikan pada abad ke-17
                        pasca-peristiwa Dipati Ukur, kepemimpinan Sukapura
                        dijalankan secara turun-temurun oleh para bupati dinasti
                        Wiradadaha yang arif dan berwibawa:
                    </p>

                    <!-- Timeline Milestones (6 Cards) -->
                    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="m in milestones"
                            :key="m.year"
                            class="flex flex-col justify-between rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 transition hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-800/50"
                        >
                            <div>
                                <div class="flex items-center justify-between">
                                    <span
                                        class="text-xs font-black tracking-wider text-[#A36B24] dark:text-[#F5B800]"
                                    >
                                        {{ m.year }}
                                    </span>
                                    <span
                                        class="rounded-md bg-zinc-200/60 px-2 py-0.5 text-[10px] font-semibold text-zinc-700 dark:bg-zinc-700/60 dark:text-zinc-300"
                                    >
                                        {{ m.era }}
                                    </span>
                                </div>
                                <h3
                                    class="mt-2 text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    {{ m.title }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ m.desc }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Situs Makam Leluhur & Cagar Budaya (Kabuyutan) -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Situs Cagar Budaya & Makam Leluhur (Kabuyutan
                        Kasukapuraan)
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                    >
                        Kumpulan Wargi Sukapura secara aktif merawat,
                        menginventarisasi, dan melakukan ziarah rutin ke
                        kompleks pemakaman para leluhur dalem serta monumen
                        bersejarah yang tersebar di wilayah Tasikmalaya:
                    </p>

                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div
                            v-for="site in heritageSites"
                            :key="site.name"
                            class="flex flex-col justify-between rounded-2xl border border-zinc-200 bg-gradient-to-b from-[#F8FAF7] to-white p-5 dark:border-zinc-800 dark:from-zinc-800/40 dark:to-zinc-800/10 sm:p-6"
                        >
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800] dark:bg-[#1B4D20]/80"
                                    >
                                        <component
                                            :is="site.icon"
                                            class="h-4 w-4"
                                        />
                                    </div>
                                    <div>
                                        <h3
                                            class="text-sm font-bold text-zinc-900 dark:text-white"
                                        >
                                            {{ site.name }}
                                        </h3>
                                        <div
                                            class="text-[11px] font-semibold text-[#A36B24] dark:text-[#F5B800]"
                                        >
                                            {{ site.title }}
                                        </div>
                                    </div>
                                </div>

                                <p
                                    class="mt-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ site.desc }}
                                </p>
                            </div>

                            <div
                                class="mt-4 flex items-center gap-1.5 border-t border-zinc-100 pt-3 text-[11px] font-medium text-zinc-500 dark:border-zinc-800/80 dark:text-zinc-400"
                            >
                                <MapPin
                                    class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <span>{{ site.location }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Visi & Misi Paguyuban -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div class="grid gap-8 lg:grid-cols-12">
                        <div class="lg:col-span-5">
                            <h2
                                class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            >
                                Visi Kami
                            </h2>
                            <blockquote
                                class="mt-4 rounded-2xl border-l-4 border-[#1B4D20] bg-emerald-50/60 p-5 text-xs font-medium italic leading-relaxed text-zinc-800 dark:border-[#F5B800] dark:bg-zinc-800/80 dark:text-zinc-200 sm:text-sm"
                            >
                                "Terwujudnya ikatan kekeluargaan Wargi Sukapura
                                yang rukun, guyub, berakar kokoh pada keluhuran
                                budi pekerti leluhur, serta adaptif dan berdaya
                                guna dalam kemajuan peradaban bangsa."
                            </blockquote>

                            <div
                                class="mt-6 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <div
                                    class="flex items-center gap-2 text-xs font-bold text-zinc-900 dark:text-white"
                                >
                                    <ShieldCheck
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span>Komitmen Otentisitas Nasab</span>
                                </div>
                                <p
                                    class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    Setiap nama dan hubungan keluarga yang
                                    tertera dalam diagram pohon silsilah telah
                                    diverifikasi melalui kitab catatan nasab
                                    resmi dan persetujuan para sesepuh wargi
                                    Sukapura.
                                </p>
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <h2
                                class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            >
                                5 Misi Strategis Paguyuban
                            </h2>
                            <ul
                                class="mt-4 space-y-3.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                            >
                                <li class="flex items-start gap-3">
                                    <span
                                        class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]"
                                        >1</span
                                    >
                                    <span
                                        ><strong
                                            >Dokumentasi & Digitalisasi
                                            Silsilah:</strong
                                        >
                                        Menjaga, memperbarui, dan memvalidasi
                                        keaslian naskah silsilah keluarga secara
                                        komprehensif melalui platform teknologi
                                        digital terpadu.</span
                                    >
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]"
                                        >2</span
                                    >
                                    <span
                                        ><strong
                                            >Silaturahmi Lintas
                                            Generasi:</strong
                                        >
                                        Menyelenggarakan pertemuan rutin,
                                        halalbihalal akbar tahunan, dan
                                        sarasehan kebudayaan agar generasi muda
                                        tetap terhubung erat dengan akar
                                        keluarga.</span
                                    >
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]"
                                        >3</span
                                    >
                                    <span
                                        ><strong
                                            >Pelestarian Cagar Budaya &
                                            Makam:</strong
                                        >
                                        Memelihara situs-situs makam karuhun
                                        (Baganjing, Tanjungmalaya, Pamijahan),
                                        artefak sejarah, serta nilai-nilai adat
                                        kasukapuraan.</span
                                    >
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]"
                                        >4</span
                                    >
                                    <span
                                        ><strong
                                            >Pelestarian Seni & Nilai
                                            Budaya:</strong
                                        >
                                        Menghidupkan seni tradisi Sunda
                                        kasukapuraan (mamaos, kacapi suling),
                                        tata krama sopan santun bahasa lemes,
                                        dan falsafah hidup warisan
                                        karuhun.</span
                                    >
                                </li>
                                <li class="flex items-start gap-3">
                                    <span
                                        class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]"
                                        >5</span
                                    >
                                    <span
                                        ><strong
                                            >Kepedulian Sosial & Kebajikan
                                            Wargi:</strong
                                        >
                                        Mengembangkan dana sosial gotong royong,
                                        santunan kemanusiaan, serta pemberian
                                        beasiswa pendidikan bagi keluarga besar
                                        wargi yang membutuhkan.</span
                                    >
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Section 5: Falsafah Luhur Kasukapuraan -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Falsafah Luhur & Ajaran Kasukapuraan
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                    >
                        Nilai-nilai luhur budaya Sunda yang senantiasa menjadi
                        pedoman tata perilaku seluruh wargi Sukapura dalam
                        kehidupan bermasyarakat, berbangsa, dan beragama:
                    </p>

                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div
                            v-for="p in philosophies"
                            :key="p.title"
                            class="flex flex-col justify-between rounded-2xl border border-zinc-200 bg-gradient-to-b from-[#F8FAF7] to-white p-5 dark:border-zinc-800 dark:from-zinc-800/40 dark:to-zinc-800/10 sm:p-6"
                        >
                            <div>
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800]"
                                >
                                    <component :is="p.icon" class="h-5 w-5" />
                                </div>
                                <h3
                                    class="mt-4 text-base font-bold text-zinc-900 dark:text-white"
                                >
                                    {{ p.title }}
                                </h3>
                                <div
                                    class="text-[11px] font-semibold text-[#A36B24] dark:text-[#F5B800]"
                                >
                                    {{ p.tagline }}
                                </div>
                                <p
                                    class="mt-2.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                                >
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 6: Pilar Program Kerja Paguyuban -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Program Kerja & Agenda Rutin Paguyuban
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                    >
                        Untuk merealisasikan amanah para leluhur, Kumpulan Wargi
                        Sukapura secara konsisten menjalankan berbagai agenda
                        kegiatan nyata di bidang sosial, keagamaan, dan
                        kebudayaan:
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="prog in programs"
                            :key="prog.title"
                            class="flex flex-col justify-between rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/50"
                        >
                            <div>
                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                >
                                    <component
                                        :is="prog.icon"
                                        class="h-4 w-4"
                                    />
                                </div>
                                <h3
                                    class="mt-3 text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    {{ prog.title }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ prog.desc }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 7: Pusat Paguyuban Tunggal Sukapura -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div class="grid gap-6 lg:grid-cols-12 lg:items-center">
                        <div class="lg:col-span-8">
                            <h2
                                class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            >
                                Pusat Paguyuban Sukapura Tasikmalaya
                            </h2>
                            <p
                                class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                            >
                                Kumpulan Wargi Sukapura (KWS) berdiri sebagai
                                satu kesatuan paguyuban tunggal yang berpusat di
                                tanah leluhur Sukapura, Tasikmalaya, Jawa Barat.
                                Seluruh arsip fisik, catatan silsilah resmi, dan
                                koordinasi kekeluargaan dihimpun langsung di
                                sekretariat pusat Sukapura untuk menjaga
                                keotentikan sejarah garis keturunan Wiradadaha.
                            </p>
                            <div
                                class="mt-4 flex flex-wrap items-center gap-4 text-xs font-semibold text-zinc-700 dark:text-zinc-300"
                            >
                                <div class="flex items-center gap-1.5">
                                    <MapPin
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span
                                        >Sukapura, Kab. Tasikmalaya, Jawa
                                        Barat</span
                                    >
                                </div>
                                <span class="text-zinc-300 dark:text-zinc-700"
                                    >|</span
                                >
                                <div class="flex items-center gap-1.5">
                                    <Shield
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span
                                        >Pusat Arsip Tunggal &
                                        Terverifikasi</span
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-4">
                            <div
                                class="rounded-2xl border border-[#1B4D20]/20 bg-emerald-50/50 p-5 text-center dark:border-zinc-800 dark:bg-zinc-800/50"
                            >
                                <Landmark
                                    class="mx-auto h-8 w-8 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <h3
                                    class="mt-2 text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    Satu Wadah, Satu Leluhur
                                </h3>
                                <p
                                    class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    Menghimpun seluruh keturunan wargi Sukapura
                                    di manapun berada dalam satu ikatan
                                    silaturahmi terpusat.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 8: Bottom CTA Card -->
                <div
                    class="overflow-hidden rounded-3xl border border-[#1B4D20]/20 bg-gradient-to-tr from-[#EEF3EE]/90 via-white to-[#F8FAF7] p-6 text-center shadow-xl dark:border-zinc-800 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-900 sm:p-10"
                >
                    <div class="mx-auto max-w-2xl text-center">
                        <span
                            class="inline-block text-xs font-black uppercase tracking-widest text-zinc-950 dark:text-zinc-100"
                        >
                            Silsilah & Silaturahmi
                        </span>
                        <h2
                            class="mt-2.5 text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                        >
                            Telusuri Garis Keturunan Leluhur Anda
                        </h2>
                        <p
                            class="mx-auto mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            Jelajahi bagan pohon silsilah interaktif di beranda
                            utama atau hubungi pengurus kami jika Anda memiliki
                            catatan silsilah keluarga untuk diverifikasi.
                        </p>

                        <div
                            class="mt-6 flex flex-wrap items-center justify-center gap-3"
                        >
                            <Link
                                href="/"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] active:scale-95"
                            >
                                <TreeDeciduous class="h-4 w-4" />
                                <span>Lihat Pohon Silsilah</span>
                            </Link>

                            <Link
                                href="/kontak"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-[#EEF3EE] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            >
                                <MessageCircle class="h-4 w-4" />
                                <span>Hubungi Pengurus KWS</span>
                            </Link>

                            <Link
                                href="/faq"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-[#EEF3EE] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            >
                                <HelpCircle class="h-4 w-4" />
                                <span>Pertanyaan Umum (FAQ)</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
