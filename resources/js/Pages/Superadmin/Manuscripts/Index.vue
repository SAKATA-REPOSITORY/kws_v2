<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Plus, Scroll } from 'lucide-vue-next';
import { ref } from 'vue';

interface Manuscript {
    id: number;
    title: string;
    period?: string;
    location?: string;
    summary?: string;
    description?: string;
    figure?: string;
    image_url?: string;
}

defineProps<{
    manuscripts: Manuscript[];
}>();

const isMobileSidebarOpen = ref(false);
</script>

<template>
    <Head title="Naskah & Piagam Kuno - Superadmin KWS" />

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
            active-item="superadmin.manuscripts.index"
        />

        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <AdminNavbar
                title="Khazanah Naskah & Piagam Kuno"
                subtitle="Preservasi digital manuskrip bersejarah, piagam bupati 1632, naskah babad, dan surat keputusan kasepuhan."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <main class="flex flex-1 flex-col p-4 sm:p-6 lg:p-8">
                <!-- Top Toolbar -->
                <div
                    class="shadow-xs mb-6 flex flex-col justify-between gap-4 rounded-3xl border border-zinc-200/90 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-600 text-white shadow-sm dark:bg-rose-700"
                        >
                            <Scroll class="h-6 w-6" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h1
                                    class="text-base font-black tracking-tight text-zinc-900 dark:text-white"
                                >
                                    Preservasi Naskah & Piagam Sukapura
                                </h1>
                                <span
                                    class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-800 dark:bg-rose-950/60 dark:text-rose-300"
                                >
                                    {{ manuscripts.length }} Naskah Terdata
                                </span>
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Manuskrip berharga dengan transkripsi huruf
                                Pegon, Sunda Kuno, dan Latin.
                            </p>
                        </div>
                    </div>

                    <Link
                        :href="route('superadmin.gallery.index')"
                        class="shadow-xs inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                    >
                        <Plus class="h-4 w-4" />
                        <span>Tambah Naskah / Piagam</span>
                    </Link>
                </div>

                <!-- Manuscripts Grid -->
                <div
                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <div
                        v-for="ms in manuscripts"
                        :key="ms.id"
                        class="shadow-xs flex flex-col justify-between overflow-hidden rounded-3xl border border-zinc-200/90 bg-white transition hover:border-rose-400 dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div>
                            <div
                                class="aspect-video w-full overflow-hidden bg-zinc-100 dark:bg-zinc-800"
                            >
                                <img
                                    :src="
                                        ms.image_url ||
                                        '/images/hero-poster.jpg'
                                    "
                                    :alt="ms.title"
                                    class="h-full w-full object-cover"
                                />
                            </div>

                            <div class="p-5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="rounded-lg bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700 dark:bg-rose-950/60 dark:text-rose-300"
                                    >
                                        Naskah Kuno
                                    </span>
                                    <span
                                        class="text-[10px] font-bold text-zinc-400"
                                    >
                                        {{ ms.period || '1632 M' }}
                                    </span>
                                </div>

                                <h3
                                    class="mt-2 text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    {{ ms.title }}
                                </h3>

                                <p
                                    class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                                >
                                    Lokasi Arsip:
                                    {{
                                        ms.location || 'Bale Kasepuhan Sukapura'
                                    }}
                                </p>

                                <p
                                    class="mt-3 line-clamp-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                                >
                                    {{ ms.summary || ms.description }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-between border-t border-zinc-100 p-4 dark:border-zinc-800"
                        >
                            <span class="text-[10px] text-zinc-400">
                                Tokoh: {{ ms.figure || '-' }}
                            </span>
                            <Link
                                :href="route('superadmin.gallery.index')"
                                class="inline-flex items-center gap-1 text-xs font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800]"
                            >
                                <span>Kelola di Galeri</span>
                                <ArrowRight class="h-3 w-3" />
                            </Link>
                        </div>
                    </div>
                </div>

                <div
                    v-if="manuscripts.length === 0"
                    class="rounded-3xl border border-dashed border-zinc-300 bg-white p-12 text-center dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <Scroll class="mx-auto h-10 w-10 text-zinc-300" />
                    <p
                        class="mt-3 text-sm font-bold text-zinc-600 dark:text-zinc-400"
                    >
                        Belum ada arsip naskah khusus yang ditandai.
                    </p>
                </div>
            </main>

            <AdminFooter class="mt-auto" />
        </div>
    </div>
</template>
