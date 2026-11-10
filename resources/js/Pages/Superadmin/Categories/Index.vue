<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, FolderKanban, Layers, Users } from 'lucide-vue-next';
import { ref } from 'vue';

interface CategoryCount {
    key: string;
    name: string;
    count: number;
}

interface TrahBranch {
    id: number;
    name: string;
    founder: string | null;
    location: string | null;
    descendant_count: number;
}

defineProps<{
    galleryCategories: CategoryCount[];
    branches: TrahBranch[];
}>();

const isMobileSidebarOpen = ref(false);
</script>

<template>
    <Head title="Kategori & Trah Cabang - Superadmin KWS" />

    <div
        class="flex min-h-screen bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 dark:bg-zinc-950 dark:text-zinc-100"
        style="
            font-family:
                'Plus Jakarta Sans',
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                sans-serif;
        "
    >
        <AdminSidebar
            v-model="isMobileSidebarOpen"
            active-item="superadmin.categories.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Kategori & Trah Cabang"
                subtitle="Master data klasifikasi arsip sejarah, kategori galeri, dan pembagian trah kasepuhan."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Header Card -->
                <div
                    class="shadow-xs mb-6 flex items-center justify-between rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-sm dark:bg-indigo-700"
                        >
                            <Layers class="h-6 w-6" />
                        </div>
                        <div>
                            <h1
                                class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                            >
                                Master Kategori & Cabang Trah
                            </h1>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Taksonomi pembagian data untuk memudahkan
                                pencarian silsilah dan dokumentasi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Grid: 2 Main Sections -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Column 1: Kategori Khazanah & Galeri -->
                    <div class="space-y-4">
                        <div
                            class="flex items-center justify-between border-b border-zinc-200 pb-2 dark:border-zinc-800"
                        >
                            <div class="flex items-center gap-2">
                                <FolderKanban class="h-4 w-4 text-blue-600" />
                                <h2
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Kategori Khazanah Arsip
                                </h2>
                            </div>
                            <Link
                                :href="route('superadmin.gallery.index')"
                                class="inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                            >
                                <span>Kelola di Galeri</span>
                                <ArrowRight class="h-3 w-3" />
                            </Link>
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="cat in galleryCategories"
                                :key="cat.key"
                                class="shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900"
                            >
                                <div>
                                    <p
                                        class="text-xs font-black text-zinc-900 dark:text-white"
                                    >
                                        {{ cat.name }}
                                    </p>
                                    <p class="text-[11px] text-zinc-400">
                                        Kode Kategori: {{ cat.key }}
                                    </p>
                                </div>
                                <span
                                    class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300"
                                >
                                    {{ cat.count }} Item
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Cabang Trah Wargi -->
                    <div class="space-y-4">
                        <div
                            class="flex items-center justify-between border-b border-zinc-200 pb-2 dark:border-zinc-800"
                        >
                            <div class="flex items-center gap-2">
                                <Users class="h-4 w-4 text-[#F5B800]" />
                                <h2
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Cabang Trah Keturunan
                                </h2>
                            </div>
                            <Link
                                :href="route('superadmin.trah.index')"
                                class="inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                            >
                                <span>Kelola di Trah</span>
                                <ArrowRight class="h-3 w-3" />
                            </Link>
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="b in branches"
                                :key="b.id"
                                class="shadow-xs flex items-center justify-between rounded-2xl border border-zinc-200/90 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900"
                            >
                                <div>
                                    <p
                                        class="text-xs font-black text-zinc-900 dark:text-white"
                                    >
                                        {{ b.name }}
                                    </p>
                                    <p class="text-[11px] text-zinc-400">
                                        Pendiri: {{ b.founder || '-' }} •
                                        {{ b.location || 'Priangan' }}
                                    </p>
                                </div>
                                <span
                                    class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-700 dark:bg-amber-950/60 dark:text-amber-300"
                                >
                                    {{ b.descendant_count }} Wargi
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <AdminFooter class="mt-auto" />
        </div>
    </div>
</template>
