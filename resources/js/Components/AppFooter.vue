<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Mail, MapPin, Phone } from 'lucide-vue-next';
import { computed } from 'vue';

const emit = defineEmits<{
    (e: 'scroll-to-tree'): void;
}>();

const currentYear = computed(() => new Date().getFullYear());

function handleTreeClick() {
    if (typeof window !== 'undefined' && window.location.pathname === '/') {
        emit('scroll-to-tree');
        const el = document.getElementById('pohon-silsilah');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth' });
        }
    } else {
        router.visit('/#pohon-silsilah');
    }
}
</script>

<template>
    <!-- ============================================================== -->
    <!-- GLOBAL FOOTER (Matching KWS Reference with Orange Accent Bar) -->
    <!-- Constrained in matching max-w-[1600px] container like Landing Page -->
    <!-- ============================================================== -->
    <div
        class="relative mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 2xl:max-w-[1680px] 2xl:px-10"
    >
        <footer
            class="mt-8 overflow-hidden rounded-t-[2.5rem] border-t border-zinc-200 bg-white text-zinc-800 shadow-2xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-300 sm:mt-12"
        >
            <div class="px-6 py-12 sm:px-10 sm:py-16">
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                    <!-- Brand -->
                    <div class="lg:col-span-5">
                        <Link href="/" class="flex items-center gap-2">
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#FF5722] text-sm font-black text-white"
                            >
                                K
                            </span>
                            <span
                                class="text-xl font-extrabold tracking-tight text-zinc-900 dark:text-white"
                            >
                                KWS
                            </span>
                        </Link>
                        <p
                            class="mt-3 max-w-sm text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            Dokumentasi resmi garis keturunan Kumpulan Wargi
                            Sukapura. Merawat ikatan leluhur, mempererat
                            silaturahmi antar generasi melalui arsip silsilah
                            digital.
                        </p>
                    </div>

                    <!-- Site Map Links -->
                    <div class="lg:col-span-3">
                        <div
                            class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-white"
                        >
                            Navigasi Cepat
                        </div>
                        <ul
                            class="mt-4 space-y-2 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            <li>
                                <Link
                                    href="/"
                                    class="transition hover:text-[#FF5722]"
                                >
                                    Beranda
                                </Link>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    class="text-left transition hover:text-[#FF5722]"
                                    @click="handleTreeClick"
                                >
                                    Pohon Silsilah
                                </button>
                            </li>
                            <li>
                                <a
                                    href="/#about-kws"
                                    class="transition hover:text-[#FF5722]"
                                >
                                    Tentang Sukapura
                                </a>
                            </li>
                            <li>
                                <Link
                                    href="/faq"
                                    class="transition hover:text-[#FF5722]"
                                >
                                    Pertanyaan Umum (FAQ)
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/pernyataan-aksesibilitas"
                                    class="transition hover:text-[#FF5722]"
                                >
                                    Aksesibilitas
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/laporkan-masalah"
                                    class="transition hover:text-[#FF5722]"
                                >
                                    Laporkan Masalah
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact Column -->
                    <div class="lg:col-span-4">
                        <div
                            class="text-xs font-bold uppercase tracking-wider text-zinc-900 dark:text-white"
                        >
                            Hubungi Kami
                        </div>
                        <ul
                            class="mt-4 space-y-2.5 text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            <li class="flex items-center gap-2">
                                <Phone
                                    class="h-4 w-4 flex-shrink-0 text-[#FF5722]"
                                />
                                <span>+62 812-3456-7890</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Mail
                                    class="h-4 w-4 flex-shrink-0 text-[#FF5722]"
                                />
                                <span>info@kwsilsilah.com</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <MapPin
                                    class="h-4 w-4 flex-shrink-0 text-[#FF5722]"
                                />
                                <span
                                    >Sukapura, Tasikmalaya, Jawa Barat,
                                    Indonesia</span
                                >
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Copyright Bar -->
                <div
                    class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-zinc-200 pt-6 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-500 sm:flex-row"
                >
                    <p class="notranslate" translate="no">
                        © {{ currentYear }} Kumpulan Wargi Sukapura (KWS).
                        Seluruh hak cipta dilindungi.
                    </p>
                    <div class="flex items-center gap-4">
                        <a
                            href="#"
                            class="hover:text-zinc-900 dark:hover:text-white"
                        >
                            Kebijakan Privasi
                        </a>
                        <span>•</span>
                        <a
                            href="#"
                            class="hover:text-zinc-900 dark:hover:text-white"
                        >
                            Ketentuan Layanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Orange Vibrant Accent Stripe (Exact Reference Detail) -->
            <div class="h-2 w-full bg-[#FF5722]"></div>
        </footer>
    </div>
</template>
