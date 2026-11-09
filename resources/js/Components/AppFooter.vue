<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import { Link, usePage } from '@inertiajs/vue3';
import { Mail, MapPin, Phone } from 'lucide-vue-next';
import { computed } from 'vue';

const { t } = useLocale();
const page = usePage();

const currentYear = computed(() => new Date().getFullYear());
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);

const footerAddress = computed(
    () =>
        siteSettings.value.contact_address ||
        'Sukapura, Tasikmalaya, Jawa Barat, Indonesia',
);
const footerPhone = computed(
    () => siteSettings.value.contact_phone || '+62 812-3456-7890',
);
const footerEmail = computed(
    () => siteSettings.value.contact_email || 'info@kwsilsilah.com',
);
const footerDescription = computed(
    () =>
        siteSettings.value.site_description ||
        'Dokumentasi resmi garis keturunan Kumpulan Wargi Sukapura. Merawat ikatan leluhur, mempererat silaturahmi antar generasi melalui arsip silsilah digital.',
);
const footerCopyright = computed(
    () =>
        siteSettings.value.footer_copyright ||
        `© ${currentYear.value} Kumpulan Wargi Sukapura (KWS). Seluruh hak cipta dilindungi.`,
);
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
                            {{ footerDescription }}
                        </p>
                    </div>

                    <!-- Site Map Links (100% Synced with Navbar) -->
                    <div class="lg:col-span-3">
                        <div
                            class="text-xs font-bold uppercase tracking-wider text-[#F5B800]"
                        >
                            <span class="notranslate" translate="no">{{
                                t('nav_quick')
                            }}</span>
                        </div>
                        <ul
                            class="mt-4 space-y-2.5 text-xs text-zinc-200 sm:text-sm"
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
                                    href="/galeri"
                                    class="transition hover:text-[#F5B800]"
                                >
                                    <span class="notranslate" translate="no">{{
                                        t('nav_gallery')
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
                                <span>{{ footerPhone }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <Mail
                                    class="h-4 w-4 flex-shrink-0 text-[#F5B800]"
                                />
                                <span>{{ footerEmail }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <MapPin
                                    class="h-4 w-4 flex-shrink-0 text-[#F5B800]"
                                />
                                <span>{{ footerAddress }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Copyright Bar -->
                <div
                    class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-[#123616] pt-6 text-xs text-zinc-300 dark:border-white/10 dark:text-zinc-400 sm:flex-row"
                >
                    <p class="notranslate" translate="no">
                        {{ footerCopyright }}
                    </p>
                    <div class="flex items-center gap-4">
                        <Link
                            href="/kebijakan-privasi"
                            class="transition hover:text-[#F5B800]"
                        >
                            <span class="notranslate" translate="no">{{
                                t('nav_privacy')
                            }}</span>
                        </Link>
                        <span>•</span>
                        <Link
                            href="/ketentuan-layanan"
                            class="transition hover:text-[#F5B800]"
                        >
                            <span class="notranslate" translate="no">{{
                                t('nav_terms')
                            }}</span>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Bottom Kuning Emas Vibrant Accent Stripe (10% Accent) -->
            <div class="h-2.5 w-full bg-[#F5B800]"></div>
        </footer>
    </div>
</template>
