<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    Accessibility,
    ArrowLeft,
    CheckCircle2,
    ExternalLink,
    Globe,
    HeartHandshake,
    Layers,
    Monitor,
    ShieldCheck,
    Sparkles,
} from 'lucide-vue-next';
import { computed } from 'vue';

const currentYear = computed(() => new Date().getFullYear());

const features = [
    {
        title: 'Ukuran Teks Adaptif (Bigger Text)',
        desc: 'Penskalaan ukuran font bertahap hingga 140% untuk memudahkan wargi lansia membaca silsilah.',
    },
    {
        title: 'Kursor Kontras Tinggi & Besar',
        desc: 'Ukuran kursor diperbesar dengan warna kontras untuk memudahkan navigasi bagi wargi dengan low vision.',
    },
    {
        title: 'Tipografi Ramah Disleksia (Readable Font)',
        desc: 'Font serif/sans dengan jarak karakter proporsional yang mempermudah wargi dengan disleksia.',
    },
    {
        title: 'Mode Pembalikan Warna (Invert Colors)',
        desc: 'Mengurangi silau cahaya pada malam hari dengan membalikkan skema warna latar dan teks.',
    },
    {
        title: 'Penyesuaian Kecerahan & Kontras',
        desc: 'Tiga level pengaturan kecerahan dan kontras untuk kenyamanan mata dalam berbagai kondisi cahaya.',
    },
    {
        title: 'Mode Skala Abu-abu (Grayscale)',
        desc: 'Membantu wargi yang sensitif terhadap warna cerah agar dapat membaca informasi dengan tenang.',
    },
    {
        title: 'Panduan Garis Baca (Reading Guide)',
        desc: 'Garis panduan horizontal yang mengikuti kursor untuk membantu fokus membaca baris demi baris.',
    },
    {
        title: 'Penyorotan Tautan Interaktif (Highlight Links)',
        desc: 'Menandai seluruh tombol dan tautan yang dapat diklik dengan garis bawah dan warna kontras.',
    },
    {
        title: 'Navigasi Ramah Keyboard (Tab Focus)',
        desc: 'Seluruh fitur dan pohon silsilah dapat diakses menggunakan tombol Tab, Shift+Tab, dan Enter.',
    },
    {
        title: 'Dukungan Pembaca Layar (Screen Readers)',
        desc: 'Struktur semantik HTML5 dan atribut ARIA untuk pembaca layar seperti NVDA, TalkBack, dan VoiceOver.',
    },
];
</script>

<template>
    <Head title="Pernyataan Aksesibilitas - Kumpulan Wargi Sukapura" />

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

                <!-- Action Button to Report Issue -->
                <Link
                    href="/laporkan-masalah"
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#FF5722] px-3.5 py-1.5 text-xs font-bold text-white shadow transition hover:bg-[#EA580C] sm:px-4"
                >
                    <span>Laporkan Kendala</span>
                    <ExternalLink class="h-3 w-3" />
                </Link>
            </div>
        </header>

        <!-- Main Content Container -->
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
                    <Accessibility class="h-4 w-4" />
                    <span>Inklusivitas & Akses Ramah Wargi</span>
                </div>

                <h1
                    class="mt-3 text-2xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-4xl"
                >
                    Pernyataan Aksesibilitas
                </h1>

                <p
                    class="mt-3 max-w-3xl text-sm leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-base"
                >
                    Komitmen resmi
                    <strong class="notranslate" translate="no"
                        >Kumpulan Wargi Sukapura (KWS)</strong
                    >
                    untuk menghadirkan platform silsilah digital yang ramah,
                    inklusif, dan setara bagi seluruh generasi wargi, termasuk
                    lansia dan penyandang disabilitas.
                </p>

                <div
                    class="mt-6 flex flex-wrap items-center gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-400"
                >
                    <div class="flex items-center gap-1.5">
                        <ShieldCheck class="h-4 w-4 text-emerald-500" />
                        <span>Standar WCAG 2.1 Level AA</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Globe class="h-4 w-4 text-blue-500" />
                        <span
                            >Mendukung Bahasa Indonesia, Sunda, & Inggris</span
                        >
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Sparkles class="h-4 w-4 text-[#FF5722]" />
                        <span>Pemutakhiran Resmi Tahun {{ currentYear }}</span>
                    </div>
                </div>
            </div>

            <!-- Body Sections -->
            <div class="mt-8 space-y-6 sm:space-y-8">
                <!-- Section 1: Komitmen Kami -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-[#FF5722] dark:bg-orange-950/50"
                        >
                            <HeartHandshake class="h-5 w-5" />
                        </div>
                        <div>
                            <h2
                                class="text-lg font-bold text-zinc-900 dark:text-white sm:text-xl"
                            >
                                1. Komitmen Aksesibilitas KWS
                            </h2>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Mengapa aksesibilitas penting bagi keluarga
                                besar kami
                            </p>
                        </div>
                    </div>

                    <div
                        class="mt-4 space-y-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        <p>
                            Dokumentasi silsilah dan sejarah keluarga Sukapura
                            ditujukan untuk mempererat silaturahmi seluruh
                            keturunan lintas generasi—mulai dari generasi sepuh
                            hingga generasi muda. Oleh karena itu, hambatan
                            fisik, penglihatan, pendengaran, maupun teknologi
                            tidak boleh menjadi penghalang bagi siapa pun untuk
                            menelusuri akar leluhur mereka.
                        </p>
                        <p>
                            Kami terus berupaya mengintegrasikan fitur-fitur
                            aksesibilitas modern ke dalam seluruh antarmuka web,
                            mulai dari bagan silsilah interaktif, formulir
                            pencarian, hingga konten riwayat sejarah.
                        </p>
                    </div>
                </section>

                <!-- Section 2: Standar Kepatuhan -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 dark:bg-emerald-950/50"
                        >
                            <ShieldCheck class="h-5 w-5" />
                        </div>
                        <div>
                            <h2
                                class="text-lg font-bold text-zinc-900 dark:text-white sm:text-xl"
                            >
                                2. Standar Kepatuhan WCAG 2.1 AA
                            </h2>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Pedoman global yang kami terapkan
                            </p>
                        </div>
                    </div>

                    <div
                        class="mt-4 space-y-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        <p>
                            Situs ini mengadopsi prinsip-prinsip
                            <strong
                                >Web Content Accessibility Guidelines (WCAG) 2.1
                                Level AA</strong
                            >
                            yang dirumuskan oleh World Wide Web Consortium
                            (W3C), yang bertumpu pada 4 pilar utama:
                        </p>
                        <div class="grid gap-3 pt-2 sm:grid-cols-2">
                            <div
                                class="rounded-2xl border border-zinc-100 bg-zinc-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-800/50"
                            >
                                <span
                                    class="font-bold text-zinc-900 dark:text-white"
                                    >Dapat Dilihat / Dipersepsi
                                    (Perceivable)</span
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Kontras warna cukup tinggi (rasio minimal
                                    4.5:1), teks alternatif untuk media, dan
                                    opsi zoom teks tanpa merusak tata letak.
                                </p>
                            </div>
                            <div
                                class="rounded-2xl border border-zinc-100 bg-zinc-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-800/50"
                            >
                                <span
                                    class="font-bold text-zinc-900 dark:text-white"
                                    >Dapat Dioperasikan (Operable)</span
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Dapat dinavigasi sepenuhnya melalui
                                    keyboard, fokus visual yang jelas, dan
                                    ketiadaan elemen yang memicu kejang visual.
                                </p>
                            </div>
                            <div
                                class="rounded-2xl border border-zinc-100 bg-zinc-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-800/50"
                            >
                                <span
                                    class="font-bold text-zinc-900 dark:text-white"
                                    >Dapat Dipahami (Understandable)</span
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Instruksi jelas, navigasi konsisten,
                                    pemilihan bahasa yang mudah, dan pesan
                                    kesalahan formulir yang informatif.
                                </p>
                            </div>
                            <div
                                class="rounded-2xl border border-zinc-100 bg-zinc-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-800/50"
                            >
                                <span
                                    class="font-bold text-zinc-900 dark:text-white"
                                    >Kokoh & Kompatibel (Robust)</span
                                >
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    Kode HTML semantik yang mendukung berbagai
                                    perangkat pembaca layar dan peramban
                                    generasi terkini.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Fitur yang Disediakan -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600 dark:bg-blue-950/50"
                        >
                            <Layers class="h-5 w-5" />
                        </div>
                        <div>
                            <h2
                                class="text-lg font-bold text-zinc-900 dark:text-white sm:text-xl"
                            >
                                3. Fitur Bantuan Aksesibilitas Aktif
                            </h2>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Dapat diaktifkan kapan saja melalui tombol ikon
                                aksesibilitas di pojok kiri bawah
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div
                            v-for="(f, idx) in features"
                            :key="idx"
                            class="flex items-start gap-2.5 rounded-2xl border border-zinc-100 bg-zinc-50 p-3.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <CheckCircle2
                                class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#FF5722]"
                            />
                            <div>
                                <h3
                                    class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                >
                                    {{ f.title }}
                                </h3>
                                <p
                                    class="mt-0.5 text-xs leading-normal text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ f.desc }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Kompatibilitas -->
                <section
                    class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-8"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-100 text-purple-600 dark:bg-purple-950/50"
                        >
                            <Monitor class="h-5 w-5" />
                        </div>
                        <div>
                            <h2
                                class="text-lg font-bold text-zinc-900 dark:text-white sm:text-xl"
                            >
                                4. Kompatibilitas Perangkat & Browser
                            </h2>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Lingkungan uji dan dukungan teknologi bantu
                            </p>
                        </div>
                    </div>

                    <div
                        class="mt-4 space-y-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        <p>
                            Platform KWS telah diuji dan berfungsi optimal pada:
                        </p>
                        <ul class="list-disc space-y-1 pl-5">
                            <li>
                                <strong>Peramban Desktop:</strong> Google
                                Chrome, Mozilla Firefox, Microsoft Edge, dan
                                Apple Safari versi mutakhir.
                            </li>
                            <li>
                                <strong>Perangkat Mobile:</strong> Google Chrome
                                di Android, Safari di iOS/iPadOS.
                            </li>
                            <li>
                                <strong>Pembaca Layar (Screen Readers):</strong>
                                NVDA & JAWS (Windows), Apple VoiceOver (macOS &
                                iOS), Google TalkBack (Android).
                            </li>
                        </ul>
                    </div>
                </section>

                <!-- Section 5: Hubungi Kami untuk Kendala -->
                <section
                    class="rounded-3xl border border-orange-200 bg-orange-50/60 p-6 shadow-sm dark:border-orange-950/60 dark:bg-orange-950/20 sm:p-8"
                >
                    <div
                        class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center"
                    >
                        <div>
                            <h2
                                class="text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                            >
                                Mengalami Kendala Saat Mengakses Situs?
                            </h2>
                            <p
                                class="mt-1 text-xs text-zinc-600 dark:text-zinc-300 sm:text-sm"
                            >
                                Laporan Anda sangat berharga bagi pengurus KWS
                                untuk terus menyempurnakan kenyamanan platform
                                ini.
                            </p>
                        </div>

                        <div
                            class="flex flex-shrink-0 flex-wrap items-center gap-2"
                        >
                            <Link
                                href="/laporkan-masalah"
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#FF5722] px-5 py-2.5 text-xs font-bold text-white shadow transition hover:bg-[#EA580C]"
                            >
                                <span>Laporkan Masalah Sekarang</span>
                                <ExternalLink class="h-3.5 w-3.5" />
                            </Link>

                            <Link
                                href="/"
                                class="inline-flex items-center gap-1 rounded-full border border-zinc-300 bg-white px-4 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                            >
                                <span>Kembali ke Beranda</span>
                            </Link>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
