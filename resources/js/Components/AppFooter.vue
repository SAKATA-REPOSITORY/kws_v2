<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import { Link, router } from '@inertiajs/vue3';
import { Mail, MapPin, Phone } from 'lucide-vue-next';
import { computed } from 'vue';

const { t } = useLocale();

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
    <!-- GLOBAL FOOTER (Matching KWS Official 60-30-10 Brand Identity)   -->
    <!-- 30% Hijau Tua #1B4D20 Structure with Kuning Emas #F5B800 Accents-->
    <!-- ============================================================== -->
    <div
        class="relative mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 2xl:max-w-[1680px] 2xl:px-10"
    >
        <footer
            class="mt-8 overflow-hidden rounded-t-[2.5rem] border-t border-[#F5B800]/30 bg-[#1B4D20] text-zinc-100 shadow-2xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200 sm:mt-12"
        >
            <div class="px-6 py-12 sm:px-10 sm:py-16">
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                    <!-- Brand Column (Official KWS Shield Logo) -->
                    <div class="lg:col-span-5">
                        <Link href="/" class="flex items-center gap-2.5">
                            <img
                                src="/images/logo-kws.png?v=3"
                                alt="Logo KWS - Kumpulan Wargi Sukapura (1920)"
                                class="h-9 w-9 object-contain drop-shadow sm:h-10 sm:w-10"
                            />
                            <span
                                class="text-xl font-black tracking-tight text-white sm:text-2xl"
                            >
                                KWS
                            </span>
                        </Link>
                        <p
                            class="mt-3 max-w-sm text-xs leading-relaxed text-zinc-200/90 sm:text-sm"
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
                            class="text-xs font-bold uppercase tracking-wider text-[#F5B800]"
                        >
                            Navigasi Cepat
                        </div>
                        <ul
                            class="mt-4 space-y-2 text-xs text-zinc-200 sm:text-sm"
                        >
                            <li>
                                <Link
                                    href="/"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    <span class="notranslate" translate="no">{{
                                        t('nav_home')
                                    }}</span>
                                </Link>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    class="text-left transition hover:text-[#F5B800]"
                                    @click="handleTreeClick"
                                >
                                    Pohon Silsilah
                                </button>
                            </li>
                            <li>
                                <Link
                                    href="/tentang-kami"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    <span class="notranslate" translate="no">{{
                                        t('nav_about')
                                    }}</span>
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/kontak"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    <span class="notranslate" translate="no">{{
                                        t('nav_contact')
                                    }}</span>
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/faq"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    <span class="notranslate" translate="no">{{
                                        t('nav_faq')
                                    }}</span>
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/pernyataan-aksesibilitas"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    Aksesibilitas
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/laporkan-masalah"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    Laporkan Masalah
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/superadmin/login"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    Portal Superadmin
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact Column -->
                    <div class="lg:col-span-4">
                        <div
                            class="text-xs font-bold uppercase tracking-wider text-[#F5B800]"
                        >
                            Hubungi Kami
                        </div>
                        <ul
                            class="mt-4 space-y-2.5 text-xs text-zinc-200 sm:text-sm"
                        >
                            <li class="flex items-center gap-2">
                                <Phone
                                    class="h-4 w-4 flex-shrink-0 text-[#F5B800]"
                                />
                                <span>+62 812-3456-7890</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Mail
                                    class="h-4 w-4 flex-shrink-0 text-[#F5B800]"
                                />
                                <span>info@kwsilsilah.com</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <MapPin
                                    class="h-4 w-4 flex-shrink-0 text-[#F5B800]"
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
                    class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-[#123616] pt-6 text-xs text-zinc-300 dark:border-white/10 dark:text-zinc-400 sm:flex-row"
                >
                    <p class="notranslate" translate="no">
                        © {{ currentYear }} Kumpulan Wargi Sukapura (KWS).
                        Seluruh hak cipta dilindungi.
                    </p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="transition hover:text-[#F5B800]">
                            Kebijakan Privasi
                        </a>
                        <span>•</span>
                        <a href="#" class="transition hover:text-[#F5B800]">
                            Ketentuan Layanan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Kuning Emas Vibrant Accent Stripe (10% Accent) -->
            <div class="h-2.5 w-full bg-[#F5B800]"></div>
        </footer>
    </div>
</template>
