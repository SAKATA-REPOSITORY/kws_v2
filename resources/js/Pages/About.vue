<script setup lang="ts">
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import {
    Award,
    BookOpen,
    Compass,
    GitBranch,
    HeartHandshake,
    History,
    Landmark,
    MessageCircle,
    Shield,
    Sparkles,
    TreeDeciduous,
    Users,
} from 'lucide-vue-next';

const philosophies = [
    {
        title: 'Tri Tangtu di Bumi',
        tagline: 'Falsafah Kepemimpinan & Keseimbangan',
        desc: 'Konsep kearifan lokal Sunda yang memadukan Rama (penuntun/sesepuh), Resi (pendidik/arsiparis), dan Ratu (pelaksana amanah) demi keteraturan dan ketenteraman paguyuban wargi.',
        icon: Landmark,
    },
    {
        title: 'Silih Asih, Silih Asah, Silih Asuh',
        tagline: 'Pondasi Luhur Persaudaraan',
        desc: 'Saling menyayangi dengan ketulusan hati (asih), saling mencerdaskan serta bertukar wawasan (asah), dan saling membimbing serta mengayomi (asuh) lintas generasi wargi Sukapura.',
        icon: HeartHandshake,
    },
    {
        title: 'Kasukapuraan & Integritas',
        tagline: 'Jejak Kebajikan Leluhur Sukapura',
        desc: 'Warisan keteladanan para leluhur dalem Sukapura dalam memegang teguh kejujuran, kesederhanaan, kerendahan hati, serta kesetiaan mengabdi bagi kemaslahatan masyarakat luas.',
        icon: Award,
    },
];

const branches = [
    {
        name: 'Cabang Sukapura (Pusat)',
        region: 'Sukapura & Leuwiloa',
        role: 'Sekretariat Pusat & Penjaga Makam Leluhur Pamijahan / Sukapura',
    },
    {
        name: 'Cabang Tasikmalaya',
        region: 'Kota & Kab. Tasikmalaya',
        role: 'Pusat Koordinasi Kegiatan Silaturahmi Priangan Timur',
    },
    {
        name: 'Cabang Bandung Raya',
        region: 'Bandung, Cimahi, & Sekitarnya',
        role: 'Penghubung Akademisi, Arsiparis, & Dokumentasi Digital',
    },
    {
        name: 'Cabang Garut',
        region: 'Kabupaten Garut',
        role: 'Pelestarian Hubungan Kekerabatan Trah Limbangan & Sukapura',
    },
    {
        name: 'Cabang Ciamis & Banjar',
        region: 'Ciamis, Banjar, & Pangandaran',
        role: 'Pengembangan Basis Data Silsilah Galuh-Sukapura',
    },
    {
        name: 'Cabang Jabodetabek',
        region: 'Jakarta, Bogor, Depok, Tangerang, Bekasi',
        role: 'Wadah Temu Wargi Rantau Ibu Kota & Jejaring Profesional',
    },
    {
        name: 'Cabang Luar Jawa / Perantauan',
        region: 'Sumatra, Kalimantan, Nusantara & Mancanegara',
        role: 'Jaringan Silaturahmi Global Wargi Keturunan Sukapura',
    },
];

const milestones = [
    {
        year: '1632',
        title: 'Perintisan Kadipaten Sukapura',
        desc: 'Raden Ngabehi Wirawangsa diangkat sebagai Bupati pertama bergelar Raden Tumenggung Wiradadaha I, meletakkan dasar trah keadipatian Sukapura.',
    },
    {
        year: '1920',
        title: 'Pendirian Resmi Paguyuban KWS',
        desc: 'Para sesepuh dan keturunan Sukapura mendirikan Kumpulan Wargi Sukapura (KWS) sebagai wadah resmi mempererat tali kekerabatan dan merawat naskah silsilah fisik.',
    },
    {
        year: '1970 - 2000',
        title: 'Penerbitan Buku Silsilah Cetak',
        desc: 'Penyusunan dan kodifikasi naskah silsilah terpadu dalam buku cetak pohon keluarga yang dibagikan kepada perwakilan trah cabang.',
    },
    {
        year: 'Masa Kini',
        title: 'Transformasi Silsilah Digital Terpadu',
        desc: 'Digitalisasi silsilah interaktif lintas generasi, memudahkan pencarian silsilah, verifikasi wargi baru, dan pelestarian arsip digital selamanya.',
    },
];
</script>

<template>
    <PublicLayout
        title="Tentang Kami - Kumpulan Wargi Sukapura (KWS)"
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
                    Tentang Kami
                </span>
            </nav>

            <!-- Hero Header Box (Polosan Tanpa Badge Hijau) -->
            <div
                class="overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
            >
                <h1
                    class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                >
                    Tentang Kumpulan Wargi Sukapura (KWS)
                </h1>

                <p
                    class="mt-3 max-w-3xl text-sm leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-base"
                >
                    Didirikan pada tahun <strong class="text-zinc-900 dark:text-white">1920</strong> di Tasikmalaya, Jawa Barat,
                    <strong class="notranslate text-zinc-900 dark:text-white" translate="no">Kumpulan Wargi Sukapura (KWS)</strong>
                    merupakan paguyuban kekeluargaan resmi yang menghimpun seluruh garis darah keturunan leluhur Sukapura dari generasi perintis hingga generasi penerus di era modern.
                </p>

                <div
                    class="mt-6 flex flex-wrap items-center gap-6 border-t border-zinc-100 pt-5 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-400"
                >
                    <div class="flex items-center gap-2">
                        <History class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]" />
                        <span>Berdiri Sejak Tahun 1920</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <Users class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]" />
                        <span>Ribuan Wargi Lintas Generasi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <TreeDeciduous class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]" />
                        <span>7 Cabang Wilayah & Perantauan</span>
                    </div>
                </div>
            </div>

            <!-- Content Sections Container -->
            <div class="mt-8 space-y-8 sm:space-y-10">
                <!-- Section 1: Sejarah & Jejak Langkah -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Jejak Sejarah & Warisan Leluhur
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm">
                        Sejarah Sukapura berakar dari masa kepemimpinan Raden Ngabehi Wirawangsa yang diangkat sebagai Tumenggung Wiradadaha I pada dekade 1630-an. Sejak itu, trah Sukapura melahirkan para pemimpin, ulama, birokrat, dan budayawan yang memberikan sumbangsih besar bagi tatanan masyarakat Priangan dan Nusantara.
                    </p>

                    <!-- Timeline Milestones -->
                    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div
                            v-for="m in milestones"
                            :key="m.year"
                            class="relative flex flex-col justify-between rounded-2xl border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/50"
                        >
                            <div>
                                <span
                                    class="text-xs font-black tracking-wider text-[#A36B24] dark:text-[#F5B800]"
                                >
                                    {{ m.year }}
                                </span>
                                <h3
                                    class="mt-1 text-sm font-bold text-zinc-900 dark:text-white"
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

                <!-- Section 2: Visi & Misi Paguyuban -->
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
                                class="mt-4 rounded-2xl border-l-4 border-[#1B4D20] bg-emerald-50/60 p-4 text-xs font-medium leading-relaxed italic text-zinc-800 dark:border-[#F5B800] dark:bg-zinc-800/80 dark:text-zinc-200 sm:text-sm"
                            >
                                "Terwujudnya ikatan kekeluargaan Wargi Sukapura yang rukun, guyub, berakar kokoh pada keluhuran budi pekerti leluhur, serta adaptif dan berdaya guna dalam kemajuan peradaban bangsa."
                            </blockquote>
                        </div>

                        <div class="lg:col-span-7">
                            <h2
                                class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            >
                                Misi Utama
                            </h2>
                            <ul class="mt-4 space-y-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm">
                                <li class="flex items-start gap-3">
                                    <span class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]">1</span>
                                    <span><strong>Dokumentasi Terpadu:</strong> Menjaga dan memvalidasi keaslian naskah silsilah keluarga secara akurat melalui teknologi digital modern.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]">2</span>
                                    <span><strong>Silaturahmi Lintas Generasi:</strong> Menyelenggarakan pertemuan rutin, halalbihalal tahunan, dan temu wargi antar cabang perantauan.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]">3</span>
                                    <span><strong>Pelestarian Cagar Budaya:</strong> Memelihara situs makam leluhur, artefak bersejarah, dan nilai-nilai adat kasukapuraan.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]">4</span>
                                    <span><strong>Kepedulian Sosial Wargi:</strong> Membangun jejaring gotong royong, beasiswa pendidikan, dan bantuan kemanusiaan bagi keluarga besar wargi.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Falsafah Luhur Kasukapuraan -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        Falsafah Luhur Kasukapuraan
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm">
                        Nilai-nilai luhur budaya Sunda yang menjadi pedoman tata perilaku seluruh wargi KWS dalam kehidupan bermasyarakat:
                    </p>

                    <div class="mt-6 grid gap-6 sm:grid-cols-3">
                        <div
                            v-for="p in philosophies"
                            :key="p.title"
                            class="flex flex-col justify-between rounded-2xl border border-zinc-200 bg-gradient-to-b from-[#F8FAF7] to-white p-6 dark:border-zinc-800 dark:from-zinc-800/40 dark:to-zinc-800/10"
                        >
                            <div>
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800]">
                                    <component :is="p.icon" class="h-5 w-5" />
                                </div>
                                <h3 class="mt-4 text-base font-bold text-zinc-900 dark:text-white">
                                    {{ p.title }}
                                </h3>
                                <div class="text-[11px] font-semibold text-[#A36B24] dark:text-[#F5B800]">
                                    {{ p.tagline }}
                                </div>
                                <p class="mt-2.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300">
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Cabang-Cabang Keluarga KWS -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <h2
                                class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            >
                                Jaringan Cabang Keluarga
                            </h2>
                            <p class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm">
                                Struktur koordinasi paguyuban KWS terbagi ke dalam 7 cabang utama untuk memudahkan pelacakan silsilah di setiap wilayah:
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="b in branches"
                            :key="b.name"
                            class="rounded-2xl border border-zinc-200 bg-zinc-50/60 p-4 transition hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-800/40 dark:hover:border-[#F5B800]/40"
                        >
                            <div class="flex items-center gap-2">
                                <GitBranch class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]" />
                                <span class="font-bold text-xs text-zinc-900 dark:text-white">
                                    {{ b.name }}
                                </span>
                            </div>
                            <div class="mt-1 text-[11px] font-semibold text-[#A36B24] dark:text-[#F5B800]">
                                Wilayah: {{ b.region }}
                            </div>
                            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                                {{ b.role }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Section 5: Bottom CTA Card (Centering Harmonious Banner) -->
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
                            Jelajahi bagan pohon silsilah interaktif di beranda utama atau hubungi pengurus kami jika Anda memiliki catatan silsilah cabang untuk diverifikasi.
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
                                :href="route('contact')"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-[#EEF3EE] dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 active:scale-95"
                            >
                                <MessageCircle class="h-4 w-4" />
                                <span>Hubungi Pengurus KWS</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
