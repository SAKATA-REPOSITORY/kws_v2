<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Camera,
    LayoutTemplate,
    Mail,
    MapPin,
    Pencil,
    Phone,
    RefreshCw,
    UploadCloud,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        customizerOverrides?: Record<string, any>;
        isCustomizer?: boolean;
    }>(),
    {
        customizerOverrides: () => ({}),
        isCustomizer: false,
    },
);

const { t } = useLocale();
const page = usePage();

const isFaqActive = computed(() => page.url.startsWith('/faq'));
const isAboutActive = computed(() => page.url.startsWith('/tentang-kami'));
const isGalleryActive = computed(
    () => page.url.startsWith('/galeri') || page.url.startsWith('/gallery'),
);
const isHomeActive = computed(
    () =>
        page.url === '/' ||
        page.url.startsWith('/?') ||
        page.url.startsWith('/#'),
);
const isPrivacyActive = computed(
    () =>
        page.url.startsWith('/kebijakan-privasi') ||
        page.url.startsWith('/privacy-policy'),
);
const isTermsActive = computed(
    () =>
        page.url.startsWith('/ketentuan-layanan') ||
        page.url.startsWith('/terms-of-service'),
);

const currentYear = computed(() => new Date().getFullYear());
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);

const isSuperAdmin = computed(() => {
    const user = (page.props.auth as any)?.user;
    return Boolean(user && user.role === 'superadmin');
});

const isCustomizerMode = computed(() => {
    if (!isSuperAdmin.value) return false;
    if (props.isCustomizer) return true;
    if (typeof window !== 'undefined') {
        if (window.self === window.top) return false;
        try {
            if (
                window.parent &&
                window.parent !== window &&
                window.parent.location.pathname.startsWith('/superadmin/cms')
            ) {
                return true;
            }
        } catch {
            // Cross-origin fallback
        }
        const urlParams = new URLSearchParams(window.location.search);
        const validToken = (page.props.auth as any)?.cmsPreviewToken;
        const hasValidToken = Boolean(
            validToken &&
            urlParams.get('kws_sec') === validToken &&
            urlParams.get('live_customizer') === '1',
        );
        return hasValidToken;
    }
    return false;
});

const localOverrides = ref<Record<string, any>>({});

onMounted(() => {
    if (typeof window !== 'undefined') {
        window.addEventListener('message', (event) => {
            if (!isSuperAdmin.value) return;
            if (
                event.data?.type === 'KWS_CMS_SETTINGS_UPDATE' &&
                event.data.settings
            ) {
                localOverrides.value = {
                    ...localOverrides.value,
                    ...event.data.settings,
                };
            }
        });
    }
});

function getSetting(key: string, fallback = ''): string {
    if (
        localOverrides.value[key] !== undefined &&
        localOverrides.value[key] !== null &&
        localOverrides.value[key] !== ''
    ) {
        return localOverrides.value[key];
    }
    if (
        props.customizerOverrides &&
        props.customizerOverrides[key] !== undefined &&
        props.customizerOverrides[key] !== null &&
        props.customizerOverrides[key] !== ''
    ) {
        return props.customizerOverrides[key];
    }
    if (
        siteSettings.value[key] !== undefined &&
        siteSettings.value[key] !== null &&
        siteSettings.value[key] !== ''
    ) {
        return siteSettings.value[key];
    }
    return fallback;
}

// ==========================================
// FOOTER QUICK EDIT IN BUILDER & LOGO UPLOAD
// ==========================================
const logoFileInputRef = ref<HTMLInputElement | null>(null);
const isDraggingOverLogo = ref(false);
const isUploadingLogo = ref(false);

function triggerLogoFileInput() {
    if (!isCustomizerMode.value) return;
    logoFileInputRef.value?.click();
}

function onLogoFileInputChange(e: Event) {
    const input = e.target as HTMLInputElement;
    if (input.files && input.files.length > 0) {
        uploadLogoFile(input.files[0]);
    }
}

function onLogoDragEnter(e: DragEvent) {
    if (!isCustomizerMode.value) return;
    if (e.dataTransfer?.types.includes('Files')) {
        e.preventDefault();
        isDraggingOverLogo.value = true;
    }
}

function onLogoDragOver(e: DragEvent) {
    if (!isCustomizerMode.value) return;
    if (e.dataTransfer?.types.includes('Files')) {
        e.preventDefault();
        isDraggingOverLogo.value = true;
    }
}

function onLogoDragLeave() {
    if (!isCustomizerMode.value) return;
    isDraggingOverLogo.value = false;
}

function onLogoDrop(e: DragEvent) {
    if (!isCustomizerMode.value) return;
    e.preventDefault();
    isDraggingOverLogo.value = false;
    if (e.dataTransfer?.files && e.dataTransfer.files.length > 0) {
        uploadLogoFile(e.dataTransfer.files[0]);
    }
}

async function uploadLogoFile(file: File) {
    if (!isCustomizerMode.value) return;
    if (!file.type.startsWith('image/')) {
        alert('Berkas harus berupa gambar (PNG, JPG, WEBP, SVG, GIF).');
        return;
    }

    // 1. Optimistic 0ms local preview (WordPress live edit feel)
    const reader = new FileReader();
    reader.onload = (e) => {
        const previewUrl = e.target?.result as string;
        localOverrides.value = {
            ...localOverrides.value,
            site_logo_url: previewUrl,
        };
        footerQuickForm.value.site_logo_url = previewUrl;
    };
    reader.readAsDataURL(file);

    // 2. Upload ke backend CMS
    isUploadingLogo.value = true;
    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';

        const formData = new FormData();
        formData.append('file', file);

        const uploadUrl =
            typeof route === 'function'
                ? route('superadmin.cms.uploadMedia')
                : '/superadmin/cms/upload-media';

        const uploadRes = await fetch(uploadUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData,
        });

        if (uploadRes.ok) {
            const data = await uploadRes.json();
            if (data.success && data.url) {
                const newLogoUrl = data.url;
                localOverrides.value = {
                    ...localOverrides.value,
                    site_logo_url: newLogoUrl,
                };
                footerQuickForm.value.site_logo_url = newLogoUrl;

                // Simpan permanen ke database settings CMS
                const updateUrl =
                    typeof route === 'function'
                        ? route('superadmin.cms.update')
                        : '/superadmin/cms';

                await fetch(updateUrl, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-XSRF-TOKEN': xsrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        settings: {
                            site_logo_url: newLogoUrl,
                        },
                    }),
                });

                // Sinkronkan ke parent customizer drawer
                if (
                    typeof window !== 'undefined' &&
                    window.parent &&
                    window.parent !== window
                ) {
                    window.parent.postMessage(
                        {
                            type: 'KWS_CMS_SETTINGS_UPDATE',
                            settings: {
                                site_logo_url: newLogoUrl,
                            },
                        },
                        '*',
                    );
                }
            }
        }
    } catch (err) {
        console.error('Gagal upload logo:', err);
    } finally {
        isUploadingLogo.value = false;
    }
}

function resetLogoToDefault() {
    const defaultLogo = '/images/logo-kws.png?v=3';
    localOverrides.value = {
        ...localOverrides.value,
        site_logo_url: defaultLogo,
    };
    footerQuickForm.value.site_logo_url = defaultLogo;
    updateFooterQuickForm();
}

const showFooterQuickEdit = ref(false);
const footerQuickTab = ref<'brand' | 'nav' | 'contact' | 'legal'>('brand');
const footerQuickForm = ref({
    site_logo_url: '',
    footer_brand_title: '',
    footer_description: '',
    footer_nav_title: '',
    footer_nav_home_label: '',
    footer_nav_about_label: '',
    footer_nav_gallery_label: '',
    footer_nav_faq_label: '',
    footer_contact_title: '',
    footer_phone: '',
    footer_email: '',
    footer_address: '',
    footer_copyright: '',
    footer_privacy_label: '',
    footer_terms_label: '',
});

function openFooterQuickEdit(
    tab: 'brand' | 'nav' | 'contact' | 'legal' = 'brand',
    targetKey?: string,
) {
    if (!isCustomizerMode.value) return;
    footerQuickTab.value = tab;
    footerQuickForm.value = {
        site_logo_url: getSetting('site_logo_url', '/images/logo-kws.png?v=3'),
        footer_brand_title: getSetting('footer_brand_title', 'KWS'),
        footer_description: getSetting(
            'footer_description',
            'Dokumentasi resmi garis keturunan Kumpulan Wargi Sukapura. Merawat ikatan leluhur, mempererat silaturahmi antar generasi melalui arsip silsilah digital.',
        ),
        footer_nav_title: getSetting('footer_nav_title', 'Navigasi Cepat'),
        footer_nav_home_label: getSetting('footer_nav_home_label', 'Beranda'),
        footer_nav_about_label: getSetting(
            'footer_nav_about_label',
            'Tentang Kami',
        ),
        footer_nav_gallery_label: getSetting(
            'footer_nav_gallery_label',
            'Galeri',
        ),
        footer_nav_faq_label: getSetting('footer_nav_faq_label', 'FAQ'),
        footer_contact_title: getSetting(
            'footer_contact_title',
            'Hubungi Kami',
        ),
        footer_phone: getSetting(
            'footer_phone',
            siteSettings.value.contact_phone || '08xx-xxx-xxx',
        ),
        footer_email: getSetting(
            'footer_email',
            siteSettings.value.contact_email || 'sekretariat@kws.id',
        ),
        footer_address: getSetting(
            'footer_address',
            siteSettings.value.contact_address ||
                'Pendopo Kabupaten Tasikmalaya, Jalan RAA Wiratanuningrat No. 1, Kelurahan Empangsari, Kecamatan Tawang, Kota Tasikmalaya, Jawa Barat 46113',
        ),
        footer_copyright: getSetting(
            'footer_copyright',
            `© ${currentYear.value} Kumpulan Wargi Sukapura. Seluruh hak cipta dilindungi undang-undang.`,
        ),
        footer_privacy_label: getSetting(
            'footer_privacy_label',
            'Kebijakan Privasi',
        ),
        footer_terms_label: getSetting(
            'footer_terms_label',
            'Ketentuan Layanan',
        ),
    };
    showFooterQuickEdit.value = true;
    notifyCustomizer(targetKey || 'footer_brand_title');
}

function updateFooterQuickForm() {
    localOverrides.value = {
        ...localOverrides.value,
        ...footerQuickForm.value,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { ...footerQuickForm.value },
            },
            '*',
        );
    }
}

function notifyCustomizer(key: string) {
    if (
        isCustomizerMode.value &&
        typeof window !== 'undefined' &&
        window.parent
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_ELEMENT_CLICKED',
                key,
            },
            '*',
        );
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
        :class="isCustomizerMode ? 'group/footer-container' : ''"
    >
        <!-- Floating Edit Badge when in Customizer Mode -->
        <button
            v-if="isCustomizerMode"
            type="button"
            class="absolute right-8 top-2 z-30 inline-flex items-center gap-1.5 rounded-full border border-amber-400/80 bg-black/90 px-3.5 py-1.5 text-xs font-bold text-[#F5B800] shadow-xl backdrop-blur-md transition hover:scale-105 hover:bg-black"
            @click.stop="openFooterQuickEdit('brand', 'footer')"
        >
            <Pencil class="h-3.5 w-3.5" />
            <span>Edit Footer</span>
        </button>

        <footer
            class="relative mt-6 overflow-hidden rounded-t-[2rem] border-t border-[#F5B800]/30 bg-[#1B4D20] text-zinc-100 shadow-2xl transition-all duration-300 dark:border-zinc-800 dark:bg-zinc-950 dark:text-zinc-200 sm:mt-12 sm:rounded-t-[2.5rem]"
            :class="
                isCustomizerMode
                    ? 'border-dashed hover:ring-2 hover:ring-[#F5B800]/60'
                    : ''
            "
        >
            <div class="px-4 pt-5 pb-20 xs:px-5 xs:pt-6 sm:px-10 sm:py-16 md:pb-16">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-8 lg:grid-cols-12 lg:gap-10">
                    <!-- Brand Column (Official KWS Shield Logo - Live Customizable) -->
                    <div
                        class="group/brand relative rounded-xl transition sm:col-span-2 lg:col-span-5 lg:rounded-2xl"
                        :class="
                            isCustomizerMode
                                ? 'cursor-pointer border-2 border-dashed border-[#F5B800] bg-white/5 p-3 sm:p-4'
                                : ''
                        "
                    >
                        <!-- Floating Edit Badge for Brand & Logo in Customizer -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="absolute -top-3 left-3 z-20 inline-flex items-center gap-1 rounded-full border border-[#F5B800]/40 bg-[#1B4D20] px-2.5 py-0.5 text-[9px] font-black text-[#F5B800] shadow-md ring-1 ring-black/20"
                            @click.stop="
                                openFooterQuickEdit('brand', 'site_logo_url')
                            "
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            <span>Edit Logo & Brand Footer</span>
                        </button>

                        <!-- Hidden File Input for Direct Logo Picking -->
                        <input
                            v-if="isCustomizerMode"
                            ref="logoFileInputRef"
                            type="file"
                            accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml,image/gif"
                            class="hidden"
                            @change="onLogoFileInputChange"
                        />

                        <div class="flex items-center gap-3">
                            <!-- Logo Frame with Camera Hover & Drag-and-Drop Zone (Customizer Mode) -->
                            <div
                                class="group/logo-frame relative flex shrink-0 items-center justify-center rounded-xl p-1 transition-all"
                                :class="[
                                    isCustomizerMode
                                        ? 'cursor-pointer hover:bg-white/10'
                                        : '',
                                    isDraggingOverLogo
                                        ? 'scale-105 ring-4 ring-[#F5B800]'
                                        : '',
                                ]"
                                :title="
                                    isCustomizerMode
                                        ? 'Klik atau tarik & lepas gambar untuk mengganti Logo'
                                        : 'Logo KWS'
                                "
                                @click="
                                    isCustomizerMode
                                        ? triggerLogoFileInput()
                                        : null
                                "
                                @dragenter="
                                    isCustomizerMode
                                        ? onLogoDragEnter($event)
                                        : null
                                "
                                @dragover="
                                    isCustomizerMode
                                        ? onLogoDragOver($event)
                                        : null
                                "
                                @dragleave="
                                    isCustomizerMode ? onLogoDragLeave() : null
                                "
                                @drop="
                                    isCustomizerMode ? onLogoDrop($event) : null
                                "
                            >
                                <img
                                    :src="
                                        getSetting(
                                            'site_logo_url',
                                            '/images/logo-kws.png?v=3',
                                        )
                                    "
                                    alt="Logo KWS - Kumpulan Wargi Sukapura (1920)"
                                    class="h-7 w-7 object-contain drop-shadow transition-transform duration-200 sm:h-10 sm:w-10"
                                />

                                <!-- Hover Camera Overlay in Customizer Mode -->
                                <div
                                    v-if="isCustomizerMode"
                                    class="backdrop-blur-xs absolute inset-0 flex flex-col items-center justify-center rounded-xl bg-black/60 text-white opacity-0 transition-opacity duration-200 group-hover/logo-frame:opacity-100"
                                >
                                    <Camera class="h-4 w-4 text-[#F5B800]" />
                                    <span
                                        class="text-[7px] font-black uppercase tracking-wider text-white"
                                        >Ganti</span
                                    >
                                </div>

                                <!-- Drag-and-Drop Active Overlay -->
                                <div
                                    v-if="
                                        isCustomizerMode && isDraggingOverLogo
                                    "
                                    class="backdrop-blur-xs absolute -inset-2 z-20 flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#F5B800] bg-emerald-950/90 p-1 text-center text-white"
                                >
                                    <UploadCloud
                                        class="h-5 w-5 animate-bounce text-[#F5B800]"
                                    />
                                    <span
                                        class="text-[8px] font-bold text-[#F5B800]"
                                        >Lepas Logo</span
                                    >
                                </div>

                                <!-- Uploading Spinner Overlay -->
                                <div
                                    v-if="isUploadingLogo"
                                    class="backdrop-blur-xs absolute inset-0 z-10 flex flex-col items-center justify-center rounded-xl bg-black/70 text-white"
                                >
                                    <RefreshCw
                                        class="h-4 w-4 animate-spin text-[#F5B800]"
                                    />
                                </div>
                            </div>

                            <Link
                                href="/"
                                class="flex items-center"
                                @click="
                                    isCustomizerMode
                                        ? openFooterQuickEdit(
                                              'brand',
                                              'footer_brand_title',
                                          )
                                        : null
                                "
                            >
                                <span
                                    class="text-lg font-black tracking-tight text-white transition hover:text-[#F5B800] sm:text-2xl"
                                >
                                    {{
                                        getSetting(
                                            'footer_brand_title',
                                            siteSettings.site_name || 'KWS',
                                        )
                                    }}
                                </span>
                            </Link>
                        </div>

                        <p
                            class="mt-1.5 max-w-sm line-clamp-2 text-[11px] leading-relaxed text-zinc-200/90 sm:mt-3 sm:line-clamp-none sm:text-sm"
                            :class="
                                isCustomizerMode
                                    ? 'cursor-pointer hover:text-white'
                                    : ''
                            "
                            @click="
                                isCustomizerMode
                                    ? openFooterQuickEdit(
                                          'brand',
                                          'footer_description',
                                      )
                                    : null
                            "
                        >
                            {{
                                getSetting(
                                    'footer_description',
                                    'Dokumentasi resmi garis keturunan Kumpulan Wargi Sukapura. Merawat ikatan leluhur, mempererat silaturahmi antar generasi melalui arsip silsilah digital.',
                                )
                            }}
                        </p>
                    </div>

                    <!-- 2-Kolom Navigasi Cepat & Hubungi Kami Berdampingan di Mobile (Kiri & Kanan) -->
                    <div class="grid grid-cols-2 gap-4 sm:col-span-2 sm:grid-cols-2 lg:col-span-7 lg:grid-cols-7 lg:gap-8">
                        <!-- Site Map Links (Kiri di Mobile, 3 Kolom di Desktop) -->
                        <div
                            class="group/nav relative rounded-xl transition lg:col-span-3 lg:rounded-2xl"
                            :class="
                                isCustomizerMode
                                    ? 'cursor-pointer border-2 border-dashed border-[#F5B800] bg-white/5 p-3 sm:p-4'
                                    : ''
                            "
                        @click="
                            isCustomizerMode
                                ? openFooterQuickEdit('nav', 'footer_nav_title')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="absolute -top-3 left-3 z-20 inline-flex items-center gap-1 rounded-full border border-[#F5B800]/40 bg-[#1B4D20] px-2.5 py-0.5 text-[9px] font-black text-[#F5B800] shadow-md ring-1 ring-black/20"
                            @click.stop="
                                openFooterQuickEdit('nav', 'footer_nav_title')
                            "
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            <span>Edit Navigasi</span>
                        </button>
                        <div
                            class="text-[10px] font-bold uppercase tracking-wider text-[#F5B800] sm:text-xs"
                        >
                            <span class="notranslate" translate="no">{{
                                getSetting(
                                    'footer_nav_title',
                                    t('nav_quick') || 'Navigasi Cepat',
                                )
                            }}</span>
                        </div>
                        <ul class="mt-2 space-y-1.5 text-[11px] sm:mt-4 sm:space-y-2.5 sm:text-sm">
                            <li>
                                <Link
                                    href="/"
                                    class="transition"
                                    :class="
                                        isHomeActive
                                            ? 'font-semibold text-[#F5B800]'
                                            : 'text-zinc-200 hover:text-[#F5B800]'
                                    "
                                >
                                    <span class="notranslate" translate="no">{{
                                        getSetting(
                                            'footer_nav_home_label',
                                            t('nav_home') || 'Beranda',
                                        )
                                    }}</span>
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/tentang-kami"
                                    class="transition"
                                    :class="
                                        isAboutActive
                                            ? 'font-semibold text-[#F5B800]'
                                            : 'text-zinc-200 hover:text-[#F5B800]'
                                    "
                                >
                                    <span class="notranslate" translate="no">{{
                                        getSetting(
                                            'footer_nav_about_label',
                                            t('nav_about') || 'Tentang Kami',
                                        )
                                    }}</span>
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/galeri"
                                    class="transition"
                                    :class="
                                        isGalleryActive
                                            ? 'font-semibold text-[#F5B800]'
                                            : 'text-zinc-200 hover:text-[#F5B800]'
                                    "
                                >
                                    <span class="notranslate" translate="no">{{
                                        getSetting(
                                            'footer_nav_gallery_label',
                                            t('nav_gallery') || 'Galeri',
                                        )
                                    }}</span>
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/faq"
                                    class="transition"
                                    :class="
                                        isFaqActive
                                            ? 'font-semibold text-[#F5B800]'
                                            : 'text-zinc-200 hover:text-[#F5B800]'
                                    "
                                >
                                    <span class="notranslate" translate="no">{{
                                        getSetting(
                                            'footer_nav_faq_label',
                                            t('nav_faq') || 'FAQ',
                                        )
                                    }}</span>
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact Column (Kanan di Mobile, 4 Kolom di Desktop) -->
                    <div
                        class="group/contact relative rounded-xl transition lg:col-span-4 lg:rounded-2xl"
                        :class="
                            isCustomizerMode
                                ? 'cursor-pointer border-2 border-dashed border-[#F5B800] bg-white/5 p-3 sm:p-4'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openFooterQuickEdit(
                                      'contact',
                                      'footer_contact_title',
                                  )
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="absolute -top-3 left-3 z-20 inline-flex items-center gap-1 rounded-full border border-[#F5B800]/40 bg-[#1B4D20] px-2.5 py-0.5 text-[9px] font-black text-[#F5B800] shadow-md ring-1 ring-black/20"
                            @click.stop="
                                openFooterQuickEdit(
                                    'contact',
                                    'footer_contact_title',
                                )
                            "
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            <span>Edit Kontak</span>
                        </button>
                        <div
                            class="text-[10px] font-bold uppercase tracking-wider text-[#F5B800] sm:text-xs"
                        >
                            {{
                                getSetting(
                                    'footer_contact_title',
                                    'Hubungi Kami',
                                )
                            }}
                        </div>
                        <ul
                            class="mt-2 space-y-1.5 text-[11px] text-zinc-200 sm:mt-4 sm:space-y-2.5 sm:text-sm"
                        >
                            <li class="flex items-center gap-1.5 sm:gap-2">
                                <Phone
                                    class="h-3 w-3 shrink-0 text-[#F5B800] sm:h-4 sm:w-4"
                                />
                                <span class="truncate">{{
                                    getSetting(
                                        'footer_phone',
                                        siteSettings.contact_phone ||
                                            '08xx-xxx-xxx',
                                    )
                                }}</span>
                            </li>
                            <li class="flex items-center gap-1.5 sm:gap-2">
                                <Mail
                                    class="h-3 w-3 shrink-0 text-[#F5B800] sm:h-4 sm:w-4"
                                />
                                <span class="truncate">{{
                                    getSetting(
                                        'footer_email',
                                        siteSettings.contact_email ||
                                            'sekretariat@kws.id',
                                    )
                                }}</span>
                            </li>
                            <li class="flex items-start gap-1.5 sm:gap-2">
                                <MapPin
                                    class="mt-0.5 h-3 w-3 shrink-0 text-[#F5B800] sm:h-4 sm:w-4"
                                />
                                <span class="line-clamp-2 leading-tight sm:line-clamp-none sm:leading-relaxed">{{
                                    getSetting(
                                        'footer_address',
                                        siteSettings.contact_address ||
                                            'Pendopo Kabupaten Tasikmalaya, Jalan RAA Wiratanuningrat No. 1, Kelurahan Empangsari, Kecamatan Tawang, Kota Tasikmalaya, Jawa Barat 46113',
                                    )
                                }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div
                class="relative mt-4 flex flex-col items-center justify-between gap-2 border-t border-[#123616] pt-3 text-[10px] text-zinc-300 transition dark:border-white/10 dark:text-zinc-400 sm:mt-10 sm:flex-row sm:gap-4 sm:pt-6 sm:text-xs"
                :class="
                    isCustomizerMode
                        ? 'cursor-pointer rounded-xl border-2 border-dashed border-[#F5B800] bg-white/5 p-4'
                        : ''
                "
                @click="
                    isCustomizerMode
                        ? openFooterQuickEdit('legal', 'footer_copyright')
                        : null
                "
            >
                <button
                    v-if="isCustomizerMode"
                    type="button"
                    class="absolute -top-3 left-3 z-20 inline-flex items-center gap-1 rounded-full border border-[#F5B800]/40 bg-[#1B4D20] px-2.5 py-0.5 text-[9px] font-black text-[#F5B800] shadow-md ring-1 ring-black/20"
                    @click.stop="
                        openFooterQuickEdit('legal', 'footer_copyright')
                    "
                >
                    <Pencil class="h-2.5 w-2.5" />
                    <span>Edit Hak Cipta</span>
                </button>
                <p class="notranslate text-center sm:text-left" translate="no">
                    {{
                        getSetting(
                            'footer_copyright',
                            `© ${currentYear} Kumpulan Wargi Sukapura. Seluruh hak cipta dilindungi undang-undang.`,
                        )
                    }}
                </p>
                <div class="flex items-center gap-3 sm:gap-4">
                    <Link
                        href="/kebijakan-privasi"
                        class="transition"
                        :class="
                            isPrivacyActive
                                ? 'font-semibold text-[#F5B800]'
                                : 'hover:text-[#F5B800]'
                        "
                    >
                        <span class="notranslate" translate="no">{{
                            getSetting(
                                'footer_privacy_label',
                                t('nav_privacy') || 'Kebijakan Privasi',
                            )
                        }}</span>
                    </Link>
                    <span>•</span>
                    <Link
                        href="/ketentuan-layanan"
                        class="transition"
                        :class="
                            isTermsActive
                                ? 'font-semibold text-[#F5B800]'
                                : 'hover:text-[#F5B800]'
                        "
                    >
                        <span class="notranslate" translate="no">{{
                            getSetting(
                                'footer_terms_label',
                                t('nav_terms') || 'Ketentuan Layanan',
                            )
                        }}</span>
                    </Link>
                </div>
            </div>
        </div>

        <!-- Bottom Kuning Emas Vibrant Accent Stripe (10% Accent) -->
        <div class="h-2 w-full bg-[#F5B800] sm:h-2.5"></div>
    </footer>

        <!-- ============================================================== -->
        <!-- QUICK EDIT MODAL FOR FOOTER (LIVE BUILDER)                     -->
        <!-- ============================================================== -->
        <div
            v-if="isCustomizerMode && showFooterQuickEdit"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
            @click.self="showFooterQuickEdit = false"
        >
            <div
                class="flex max-h-[90vh] w-full max-w-xl flex-col overflow-hidden rounded-3xl border border-zinc-200 bg-white text-zinc-900 shadow-2xl transition dark:border-zinc-800 dark:bg-zinc-900 dark:text-white"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-800"
                >
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                        >
                            <LayoutTemplate class="h-5 w-5" />
                        </div>
                        <div>
                            <h3
                                class="text-sm font-black text-zinc-900 dark:text-white"
                            >
                                Edit Langsung: Bagian Footer
                            </h3>
                            <p
                                class="text-[11px] text-zinc-500 dark:text-zinc-400"
                            >
                                Perubahan langsung tersinkronisasi ke web
                                builder dan tampilan publik.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                        @click="showFooterQuickEdit = false"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Tabs Switcher -->
                <div
                    class="flex border-b border-zinc-200 bg-zinc-50 px-6 pt-3 dark:border-zinc-800 dark:bg-zinc-950/60"
                >
                    <button
                        type="button"
                        class="border-b-2 px-3 py-2 text-xs font-bold transition"
                        :class="
                            footerQuickTab === 'brand'
                                ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                        "
                        @click="footerQuickTab = 'brand'"
                    >
                        Brand & Profil
                    </button>
                    <button
                        type="button"
                        class="border-b-2 px-3 py-2 text-xs font-bold transition"
                        :class="
                            footerQuickTab === 'nav'
                                ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                        "
                        @click="footerQuickTab = 'nav'"
                    >
                        Navigasi
                    </button>
                    <button
                        type="button"
                        class="border-b-2 px-3 py-2 text-xs font-bold transition"
                        :class="
                            footerQuickTab === 'contact'
                                ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                        "
                        @click="footerQuickTab = 'contact'"
                    >
                        Kontak & Alamat
                    </button>
                    <button
                        type="button"
                        class="border-b-2 px-3 py-2 text-xs font-bold transition"
                        :class="
                            footerQuickTab === 'legal'
                                ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                        "
                        @click="footerQuickTab = 'legal'"
                    >
                        Hak Cipta
                    </button>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="flex-1 space-y-4 overflow-y-auto p-6">
                    <!-- Tab 1: Brand & Profil -->
                    <div v-show="footerQuickTab === 'brand'" class="space-y-4">
                        <!-- Custom Logo Footer / Website -->
                        <div
                            class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-3.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                        >
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Berkas Logo Website & Footer
                            </label>
                            <div class="mt-2.5 flex items-center gap-3.5">
                                <div
                                    class="shadow-xs relative flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl border-2 border-zinc-200 bg-[#1B4D20] p-1.5 dark:border-zinc-700"
                                >
                                    <img
                                        :src="
                                            footerQuickForm.site_logo_url ||
                                            '/images/logo-kws.png?v=3'
                                        "
                                        alt="Preview Logo"
                                        class="h-full w-full object-contain"
                                    />
                                </div>
                                <div class="flex-1 space-y-1.5">
                                    <div class="flex gap-2">
                                        <input
                                            v-model="
                                                footerQuickForm.site_logo_url
                                            "
                                            type="text"
                                            placeholder="/images/logo-kws.png"
                                            class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            @input="updateFooterQuickForm"
                                        />
                                        <button
                                            type="button"
                                            class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-[#1B4D20] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-zinc-950"
                                            @click="triggerLogoFileInput"
                                        >
                                            <UploadCloud class="h-3.5 w-3.5" />
                                            <span>Upload</span>
                                        </button>
                                    </div>
                                    <button
                                        type="button"
                                        class="text-[11px] font-semibold text-[#1B4D20] underline hover:text-[#153e19] dark:text-[#F5B800]"
                                        @click="resetLogoToDefault"
                                    >
                                        Kembalikan ke Logo Default KWS
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Judul Brand Footer
                            </label>
                            <input
                                v-model="footerQuickForm.footer_brand_title"
                                type="text"
                                placeholder="Contoh: KWS"
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                @input="updateFooterQuickForm"
                            />
                        </div>
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Deskripsi Profil Lembaga
                            </label>
                            <textarea
                                v-model="footerQuickForm.footer_description"
                                rows="3"
                                placeholder="Tuliskan deskripsi ringkas lembaga..."
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                @input="updateFooterQuickForm"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Tab 2: Navigasi Cepat -->
                    <div v-show="footerQuickTab === 'nav'" class="space-y-4">
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Judul Kolom Navigasi
                            </label>
                            <input
                                v-model="footerQuickForm.footer_nav_title"
                                type="text"
                                placeholder="Contoh: Navigasi Cepat"
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                @input="updateFooterQuickForm"
                            />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Link 1: Beranda
                                </label>
                                <input
                                    v-model="
                                        footerQuickForm.footer_nav_home_label
                                    "
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Link 2: Tentang Kami
                                </label>
                                <input
                                    v-model="
                                        footerQuickForm.footer_nav_about_label
                                    "
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Link 3: Galeri
                                </label>
                                <input
                                    v-model="
                                        footerQuickForm.footer_nav_gallery_label
                                    "
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Link 4: FAQ
                                </label>
                                <input
                                    v-model="
                                        footerQuickForm.footer_nav_faq_label
                                    "
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: Kontak & Alamat -->
                    <div
                        v-show="footerQuickTab === 'contact'"
                        class="space-y-4"
                    >
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Judul Kolom Kontak
                            </label>
                            <input
                                v-model="footerQuickForm.footer_contact_title"
                                type="text"
                                placeholder="Contoh: Hubungi Kami"
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                @input="updateFooterQuickForm"
                            />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Telepon
                                </label>
                                <input
                                    v-model="footerQuickForm.footer_phone"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Surel Resmi
                                </label>
                                <input
                                    v-model="footerQuickForm.footer_email"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Alamat Sekretariat
                            </label>
                            <textarea
                                v-model="footerQuickForm.footer_address"
                                rows="2"
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                @input="updateFooterQuickForm"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Tab 4: Hak Cipta & Legalitas -->
                    <div v-show="footerQuickTab === 'legal'" class="space-y-4">
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Teks Hak Cipta
                            </label>
                            <input
                                v-model="footerQuickForm.footer_copyright"
                                type="text"
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                @input="updateFooterQuickForm"
                            />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Link Kebijakan Privasi
                                </label>
                                <input
                                    v-model="
                                        footerQuickForm.footer_privacy_label
                                    "
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Link Ketentuan Layanan
                                </label>
                                <input
                                    v-model="footerQuickForm.footer_terms_label"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    @input="updateFooterQuickForm"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="flex items-center justify-between border-t border-zinc-200 bg-zinc-50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-950/60"
                >
                    <span class="text-[11px] text-zinc-500 dark:text-zinc-400">
                        Perubahan langsung tersimpan di pratinjau.
                    </span>
                    <button
                        type="button"
                        class="rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        @click="showFooterQuickEdit = false"
                    >
                        Terapkan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
