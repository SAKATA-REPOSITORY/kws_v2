<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const currentYear = computed(() => new Date().getFullYear());
</script>

<template>
    <footer
        class="mt-12 border-t border-zinc-200/80 py-8 text-center dark:border-zinc-800/80"
        aria-label="Footer Superadmin"
    >
        <div class="mx-auto flex flex-col items-center justify-center gap-2.5">
            <!-- Brand Badge -->
            <div class="flex items-center gap-2">
                <img
                    src="/images/logo-kws.png?v=3"
                    alt="Logo KWS"
                    class="h-5 w-5 object-contain"
                />
                <span
                    class="text-xs font-black tracking-tight text-zinc-900 dark:text-zinc-100"
                >
                    Kumpulan Wargi Sukapura (KWS)
                </span>
                <span class="hidden text-zinc-300 dark:text-zinc-700 sm:inline"
                    >•</span
                >
                <span
                    class="rounded-full border border-emerald-500/20 bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-950/50 dark:text-emerald-300"
                >
                    CMS Otoritas v2.0
                </span>
            </div>

            <!-- Copyright Text Centered -->
            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                &copy; {{ currentYear }} Kumpulan Wargi Sukapura. Seluruh hak cipta
                dilindungi undang-undang.
            </p>

            <!-- Navigation Links -->
            <div
                class="flex flex-wrap items-center justify-center gap-3 pt-0.5 text-[11px] text-zinc-400 dark:text-zinc-500"
            >
                <Link
                    href="/kebijakan-privasi"
                    class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                >
                    Kebijakan Privasi
                </Link>
                <span>•</span>
                <Link
                    href="/ketentuan-layanan"
                    class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                >
                    Ketentuan Layanan
                </Link>
                <span>•</span>
                <Link
                    :href="route('about')"
                    class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                >
                    Tentang Paguyuban
                </Link>
                <span>•</span>
                <Link
                    :href="route('gallery')"
                    class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                >
                    Khazanah Galeri
                </Link>
            </div>
        </div>
    </footer>
</template>

