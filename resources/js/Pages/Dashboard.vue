<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    FileText,
    Image as ImageIcon,
    Shield,
    ShieldCheck,
    Sparkles,
    TreeDeciduous,
    User,
} from 'lucide-vue-next';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const roleLabel = computed(() => {
    switch (user.value?.role) {
        case 'superadmin':
            return 'Superadmin Otoritas';
        case 'admin':
            return 'Admin Pengurus';
        case 'kepala_keluarga':
            return 'Kepala Keluarga';
        default:
            return 'Wargi Terdaftar';
    }
});
</script>

<template>
    <Head title="Dashboard Wargi & Pengurus" />

    <AuthenticatedLayout>
        <template #header>
            <div
                class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h2
                        class="text-lg font-black tracking-tight text-zinc-900 dark:text-zinc-100 sm:text-xl"
                    >
                        Dashboard
                    </h2>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        Pusat navigasi layanan internal wargi dan pengurus KWS.
                    </p>
                </div>
                <div class="mt-2 flex items-center gap-2 sm:mt-0">
                    <span
                        class="inline-flex items-center gap-1 rounded-full border border-[#1B4D20]/20 bg-[#1B4D20]/10 px-2.5 py-1 text-[11px] font-bold text-[#1B4D20] dark:border-[#F5B800]/30 dark:bg-[#F5B800]/10 dark:text-[#F5B800]"
                    >
                        <ShieldCheck class="h-3 w-3" />
                        <span>Sesi Terautentikasi Aktif</span>
                    </span>
                </div>
            </div>
        </template>

        <div class="py-8 sm:py-10">
            <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                <!-- Welcome Hero Banner with Sukapura Heritage Palette -->
                <div
                    class="relative overflow-hidden rounded-3xl border border-[#F5B800]/30 bg-gradient-to-r from-[#1B4D20] via-[#123616] to-[#0c260f] p-6 text-white shadow-xl sm:p-8"
                >
                    <div
                        class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-center"
                    >
                        <div class="max-w-2xl space-y-3">
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-[#F5B800]/40 bg-[#F5B800]/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#F5B800]"
                            >
                                <Sparkles class="h-3.5 w-3.5" />
                                <span>Kumpulan Wargi Sukapura (1920)</span>
                            </div>

                            <h1
                                class="text-2xl font-black tracking-tight text-white sm:text-3xl"
                            >
                                Wilujeng Sumping,
                                <span class="text-[#F5B800]">{{
                                    user?.name || 'Wargi KWS'
                                }}</span>
                            </h1>

                            <p
                                class="text-xs leading-relaxed text-zinc-200 sm:text-sm"
                            >
                                Selamat datang di portal akun resmi silsilah
                                keluarga besar Sukapura. Akses silsilah
                                keluarga, kelola dokumen, dan pantau informasi
                                trah leluhur secara aman dan terverifikasi.
                            </p>

                            <div
                                class="flex flex-wrap items-center gap-3 pt-1 text-xs"
                            >
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-white/10 px-3 py-1.5 font-semibold text-zinc-100 backdrop-blur"
                                >
                                    <Shield
                                        class="h-3.5 w-3.5 text-[#F5B800]"
                                    />
                                    <span>Hak Akses: {{ roleLabel }}</span>
                                </span>
                                <span
                                    v-if="user?.family_branch"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-white/10 bg-white/10 px-3 py-1.5 font-semibold text-zinc-100 backdrop-blur"
                                >
                                    <TreeDeciduous
                                        class="h-3.5 w-3.5 text-emerald-400"
                                    />
                                    <span>Trah: {{ user.family_branch }}</span>
                                </span>
                            </div>
                        </div>

                        <!-- Quick Action Button in Banner -->
                        <div
                            class="flex flex-col gap-3 sm:flex-row lg:flex-col"
                        >
                            <Link
                                v-if="user?.role === 'superadmin'"
                                :href="route('superadmin.dashboard')"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F5B800] px-5 py-3 text-xs font-bold text-zinc-950 shadow-lg transition hover:bg-[#e5ad00] active:scale-95"
                            >
                                <ShieldCheck class="h-4 w-4" />
                                <span>Buka Konsol Superadmin</span>
                            </Link>

                            <Link
                                :href="route('profile.edit')"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-xs font-bold text-white backdrop-blur transition hover:bg-white/20 active:scale-95"
                            >
                                <User class="h-4 w-4" />
                                <span>Kelola Profil Akun</span>
                            </Link>
                        </div>
                    </div>

                    <!-- Watermark Logo -->
                    <div
                        class="pointer-events-none absolute -bottom-10 -right-8 opacity-10"
                    >
                        <img
                            src="/images/logo-kws.png?v=3"
                            alt="Logo Watermark"
                            class="h-64 w-64 object-contain"
                        />
                    </div>
                </div>

                <!-- Navigation Quick Cards Grid -->
                <div>
                    <h3
                        class="mb-4 text-sm font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                    >
                        Navigasi Cepat Portal
                    </h3>
                    <div
                        class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"
                    >
                        <!-- Card 1: Pohon Silsilah -->
                        <Link
                            href="/#silsilah"
                            class="shadow-xs group relative overflow-hidden rounded-2xl border border-zinc-200/80 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-[#1B4D20]/40 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-[#1B4D20] dark:bg-emerald-950/40 dark:text-emerald-400"
                            >
                                <TreeDeciduous class="h-5 w-5" />
                            </div>
                            <h4
                                class="mt-4 text-sm font-bold text-zinc-900 transition group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                            >
                                Pohon Silsilah
                            </h4>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                            >
                                Jelajahi bagan silsilah trah Sukapura dari
                                generasi ke generasi.
                            </p>
                            <div
                                class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                <span>Lihat Bagan</span>
                                <ArrowRight
                                    class="h-3.5 w-3.5 transition group-hover:translate-x-1"
                                />
                            </div>
                        </Link>

                        <!-- Card 2: Galeri Kenangan -->
                        <Link
                            :href="route('gallery')"
                            class="shadow-xs group relative overflow-hidden rounded-2xl border border-zinc-200/80 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-[#F5B800]/50 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-[#F5B800] dark:bg-amber-950/40 dark:text-amber-400"
                            >
                                <ImageIcon class="h-5 w-5" />
                            </div>
                            <h4
                                class="mt-4 text-sm font-bold text-zinc-900 transition group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                            >
                                Galeri Kenangan
                            </h4>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                            >
                                Arsip naskah kuno, makam karuhun, artefak, dan
                                silaturahmi akbar.
                            </p>
                            <div
                                class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                <span>Buka Galeri</span>
                                <ArrowRight
                                    class="h-3.5 w-3.5 transition group-hover:translate-x-1"
                                />
                            </div>
                        </Link>

                        <!-- Card 3: Profil & Keamanan -->
                        <Link
                            :href="route('profile.edit')"
                            class="shadow-xs group relative overflow-hidden rounded-2xl border border-zinc-200/80 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-zinc-300 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400"
                            >
                                <User class="h-5 w-5" />
                            </div>
                            <h4
                                class="mt-4 text-sm font-bold text-zinc-900 transition group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                            >
                                Pengaturan Akun
                            </h4>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                            >
                                Perbarui informasi personal, kata sandi, dan
                                privasi akun Anda.
                            </p>
                            <div
                                class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                <span>Edit Akun</span>
                                <ArrowRight
                                    class="h-3.5 w-3.5 transition group-hover:translate-x-1"
                                />
                            </div>
                        </Link>

                        <!-- Card 4: Bantuan & FAQ -->
                        <Link
                            :href="route('faq')"
                            class="shadow-xs group relative overflow-hidden rounded-2xl border border-zinc-200/80 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-zinc-300 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-950/40 dark:text-purple-400"
                            >
                                <FileText class="h-5 w-5" />
                            </div>
                            <h4
                                class="mt-4 text-sm font-bold text-zinc-900 transition group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                            >
                                Tanya Jawab (FAQ)
                            </h4>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                            >
                                Panduan pendaftaran keluarga, verifikasi trah,
                                dan kontak admin.
                            </p>
                            <div
                                class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                <span>Pusat Bantuan</span>
                                <ArrowRight
                                    class="h-3.5 w-3.5 transition group-hover:translate-x-1"
                                />
                            </div>
                        </Link>
                    </div>
                </div>

                <!-- Account Information Summary Card -->
                <div
                    class="shadow-xs rounded-3xl border border-zinc-200/80 bg-white p-6 dark:border-zinc-800 dark:bg-zinc-900 sm:p-8"
                >
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 pb-4 dark:border-zinc-800"
                    >
                        <div>
                            <h3
                                class="text-base font-bold text-zinc-900 dark:text-white"
                            >
                                Informasi Ringkas Akun
                            </h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Data terdaftar pada sistem basis data silsilah
                                KWS.
                            </p>
                        </div>
                        <Link
                            :href="route('profile.edit')"
                            class="rounded-xl border border-zinc-200 px-3 py-1.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800"
                        >
                            Ubah Data
                        </Link>
                    </div>

                    <div
                        class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <div
                            class="rounded-2xl border border-zinc-100 bg-[#F8FAF7] p-4 dark:border-zinc-800 dark:bg-zinc-950/40"
                        >
                            <span
                                class="text-[11px] font-bold uppercase tracking-wider text-zinc-400"
                            >
                                Nama Lengkap
                            </span>
                            <p
                                class="mt-1 text-sm font-bold text-zinc-900 dark:text-zinc-100"
                            >
                                {{ user?.name }}
                            </p>
                        </div>

                        <div
                            class="rounded-2xl border border-zinc-100 bg-[#F8FAF7] p-4 dark:border-zinc-800 dark:bg-zinc-950/40"
                        >
                            <span
                                class="text-[11px] font-bold uppercase tracking-wider text-zinc-400"
                            >
                                Alamat Email
                            </span>
                            <p
                                class="mt-1 text-sm font-bold text-zinc-900 dark:text-zinc-100"
                            >
                                {{ user?.email }}
                            </p>
                        </div>

                        <div
                            class="rounded-2xl border border-zinc-100 bg-[#F8FAF7] p-4 dark:border-zinc-800 dark:bg-zinc-950/40"
                        >
                            <span
                                class="text-[11px] font-bold uppercase tracking-wider text-zinc-400"
                            >
                                Tingkat Hak Akses
                            </span>
                            <p
                                class="mt-1 text-sm font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                {{ roleLabel }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
