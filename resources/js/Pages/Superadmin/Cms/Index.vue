<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import TipTapRichEditor from '@/Components/TipTapRichEditor.vue';
import { Head, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    BookOpen,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronRight,
    Compass,
    Crown,
    ExternalLink,
    Eye,
    Globe,
    HeartHandshake,
    HelpCircle,
    Home,
    Image as ImageIcon,
    Info,
    Laptop,
    Layers,
    LayoutTemplate,
    Lock,
    Mail,
    MapPin,
    Monitor,
    MousePointer,
    Phone,
    RefreshCw,
    RotateCcw,
    Save,
    Search,
    Share2,
    Shield,
    Sliders,
    Smartphone,
    Sparkles,
    Star,
    Tablet,
    TreeDeciduous,
    Undo2,
    Upload,
    Users,
    Video,
    X,
} from 'lucide-vue-next';
import { onClickOutside } from '@vueuse/core';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps<{
    settings: Record<string, any>;
}>();

const isMobileSidebarOpen = ref(false);

// View Mode: 'builder' (WordPress Site Editor / Customizer) or 'form' (Classic Tabs)
const viewMode = ref<'builder' | 'form'>('builder');

// Device Viewport for Live Preview: 'desktop' | 'tablet' | 'mobile'
const activeViewport = ref<'desktop' | 'tablet' | 'mobile'>('desktop');

// Current Page being previewed in the iframe
const activePreviewPage = ref<'/' | '/tentang-kami' | '/galeri' | '/faq'>('/');
const previewReloadKey = ref(1);
const iframeRef = ref<HTMLIFrameElement | null>(null);

// Page Switcher Dropdown Configuration & State (Replacing Native Select & Windows Emojis)
interface PreviewPageOption {
    value: '/' | '/tentang-kami' | '/galeri' | '/faq';
    title: string;
    label: string;
    badge: string;
    description: string;
    icon: any;
}

const previewPages: PreviewPageOption[] = [
    {
        value: '/',
        title: 'Beranda',
        label: 'Beranda (Home)',
        badge: 'Utama',
        description: 'Halaman beranda & diagram silsilah',
        icon: Home,
    },
    {
        value: '/tentang-kami',
        title: 'Tentang Kami',
        label: 'Tentang Kami',
        badge: 'Profil',
        description: 'Sejarah, visi misi & riwayat wargi',
        icon: BookOpen,
    },
    {
        value: '/galeri',
        title: 'Galeri Kenangan',
        label: 'Galeri Kenangan',
        badge: 'Media',
        description: 'Arsip foto naskah & piagam bersejarah',
        icon: ImageIcon,
    },
    {
        value: '/faq',
        title: 'Tanya Jawab',
        label: 'Tanya Jawab (FAQ)',
        badge: 'Bantuan',
        description: 'Pusat bantuan & tanya jawab anggota',
        icon: HelpCircle,
    },
];

const selectedPreviewPage = computed(() => {
    return (
        previewPages.find((p) => p.value === activePreviewPage.value) ||
        previewPages[0]
    );
});

const isPageDropdownOpen = ref(false);
const pageDropdownRef = ref<HTMLElement | null>(null);

onClickOutside(pageDropdownRef, () => {
    isPageDropdownOpen.value = false;
});

function selectPreviewPage(val: '/' | '/tentang-kami' | '/galeri' | '/faq') {
    activePreviewPage.value = val;
    isPageDropdownOpen.value = false;
}

// Active Accordion Group in Inspector
const activeAccordion = ref<string>('hero_video');
const isUploading = ref<string | null>(null);
const uploadError = ref('');

// Classic Form Active Tab
const activeTab = ref<
    | 'video'
    | 'hero'
    | 'quick_access'
    | 'card'
    | 'stats'
    | 'intro'
    | 'tree'
    | 'general'
    | 'dalem'
    | 'contact'
    | 'social'
    | 'footer'
>('video');

const introIconOptions = [
    { value: 'tree', label: 'Pohon Silsilah' },
    { value: 'book', label: 'Arsip & Naskah' },
    { value: 'users', label: 'Ruang Wargi / Silaturahmi' },
    { value: 'shield', label: 'Keamanan / Enkripsi' },
    { value: 'crown', label: 'Kasepuhan / Adipati' },
    { value: 'heart', label: 'Ikatan Kekerabatan' },
    { value: 'sparkles', label: 'Khazanah Luhur' },
    { value: 'star', label: 'Bintang Kehormatan' },
];

const showSuccessToast = ref(false);
const toastMessage = ref('Seluruh konfigurasi web builder berhasil disimpan!');

// Main Form State with Comprehensive Dynamic Fields
const form = useForm({
    settings: {
        // 1. Hero Video Background & Visuals
        hero_video_url:
            props.settings.hero_video_url || '/videos/hero-bg.mp4',
        hero_video_poster:
            props.settings.hero_video_poster || '/videos/hero-poster.jpg',
        hero_overlay_opacity:
            props.settings.hero_overlay_opacity || '75',

        // 2. Grand Hero Headline & Badge
        hero_badge:
            props.settings.hero_badge || 'KUMPULAN WARGI SUKAPURA (1920)',
        hero_title:
            props.settings.hero_title ||
            'Menelusuri Jejak Luhur Silsilah Sukapura Lintas Generasi',
        hero_title_accent:
            props.settings.hero_title_accent || 'Keluarga Besar Kita',
        hero_description:
            props.settings.hero_description ||
            'Dokumentasi digital pohon silsilah keluarga, ikatan garis keturunan, piagam kuno, dan khazanah sejarah agung leluhur Sukapura dari masa ke masa.',

        // 3. Quick Access Buttons
        hero_quick_access_label:
            props.settings.hero_quick_access_label || 'Akses Cepat',
        hero_btn1_text:
            props.settings.hero_btn1_text || 'Pohon Silsilah',
        hero_btn1_url:
            props.settings.hero_btn1_url || '#pohon-keluarga',
        hero_btn2_text:
            props.settings.hero_btn2_text || 'Cari Anggota',
        hero_btn3_text:
            props.settings.hero_btn3_text || 'Tanya Admin',
        hero_btn4_text:
            props.settings.hero_btn4_text || 'Tentang KWS',
        hero_btn4_url:
            props.settings.hero_btn4_url || '/tentang-kami',

        // 4. Star Rating & Experience Card (Right Column)
        hero_card_stars:
            props.settings.hero_card_stars || '5',
        hero_card_title:
            props.settings.hero_card_title || '4+ Generasi',
        hero_card_subtitle:
            props.settings.hero_card_subtitle || 'TERDATA & TERVERIFIKASI',
        hero_card_desc:
            props.settings.hero_card_desc ||
            'Dari perintis awal Sukapura hingga generasi muda masa kini, terhubung dalam satu rantai silsilah yang utuh.',

        // 5. Scroll Indicator
        hero_scroll_text:
            props.settings.hero_scroll_text || 'SCROLL',

        // 6. 4 Bagan Statistik di Bawah Hero
        stat_verified_wargi:
            props.settings.stat_verified_wargi || '200+',
        stat_members_label:
            props.settings.stat_members_label || 'Anggota Keluarga',
        stat_records_percent:
            props.settings.stat_records_percent || '98%',
        stat_records_label:
            props.settings.stat_records_label || 'Data Terverifikasi',
        stat_generations_count:
            props.settings.stat_generations_count || '4',
        stat_generations_label:
            props.settings.stat_generations_label || 'Tingkat Generasi',
        stat_branches_count:
            props.settings.stat_branches_count || '50+',
        stat_branches_label:
            props.settings.stat_branches_label || 'Tahun Warisan Sejarah',

        // 6b. Pilar & Visi Editorial (Section Merawat Ikatan)
        intro_title:
            props.settings.intro_title || 'Merawat Ikatan',
        intro_title_sub:
            props.settings.intro_title_sub || 'Menjadi',
        intro_title_accent:
            props.settings.intro_title_accent || 'Abadi!',
        intro_description:
            props.settings.intro_description ||
            'Di Kumpulan Wargi Sukapura (KWS), kami tidak sekadar mencatat nama: kami mendengarkan cerita para sesepuh, merangkum sejarah setiap garis keluarga, dan menyatukannya dalam sistem pohon digital. Setiap anggota keluarga memiliki tempat, setiap generasi mewarisi kebanggaan.',

        intro_card1_icon:
            props.settings.intro_card1_icon || 'tree',
        intro_card1_title:
            props.settings.intro_card1_title || 'Struktur Silsilah Terorganisir',
        intro_card1_desc:
            props.settings.intro_card1_desc ||
            'Navigasi vertikal memudahkan melihat jalur keturunan dari kakek-nenek buyut hingga cicit.',

        intro_card2_icon:
            props.settings.intro_card2_icon || 'book',
        intro_card2_title:
            props.settings.intro_card2_title || 'Arsip Kisah & Riwayat',
        intro_card2_desc:
            props.settings.intro_card2_desc ||
            'Simpan memori, tempat/tanggal lahir, serta catatan perjuangan keluarga besar Sukapura.',

        intro_card3_icon:
            props.settings.intro_card3_icon || 'users',
        intro_card3_title:
            props.settings.intro_card3_title || 'Ruang Silaturahmi Digital',
        intro_card3_desc:
            props.settings.intro_card3_desc ||
            'Memudahkan anggota keluarga yang merantau untuk tetap saling mengenal saudara satu garis keturunan.',

        // 6c. Pohon Silsilah & Panduan Diagram
        tree_badge:
            props.settings.tree_badge || 'Diagram Silsilah',
        tree_title:
            props.settings.tree_title || 'Pohon Silsilah Keluarga',
        tree_subtitle:
            props.settings.tree_subtitle ||
            'Klik pada salah satu kotak anggota keluarga untuk melihat rincian biodata lengkap',
        tree_tab_interactive:
            props.settings.tree_tab_interactive || 'Diagram Interaktif',
        tree_tab_empty:
            props.settings.tree_tab_empty || 'Status Kosong',
        tree_empty_title:
            props.settings.tree_empty_title ||
            'Belum ada data anggota keluarga yang aktif.',
        tree_empty_subtitle:
            props.settings.tree_empty_subtitle ||
            'Silakan beralih ke tab "Diagram Interaktif" untuk melihat contoh silsilah.',

        tree_guide_title:
            props.settings.tree_guide_title || 'Panduan Membaca Diagram',
        tree_step1_label:
            props.settings.tree_step1_label || '1. Arah Vertikal:',
        tree_step1_desc:
            props.settings.tree_step1_desc ||
            'Generasi pendiri di paling atas, garis anak menurun ke bawah.',
        tree_step2_label:
            props.settings.tree_step2_label || '2. Garis Keturunan:',
        tree_step2_desc:
            props.settings.tree_step2_desc ||
            'Menghubungkan orang tua dengan anak kandungnya.',
        tree_step3_label:
            props.settings.tree_step3_label || '3. Tingkat Generasi:',
        tree_step3_desc:
            props.settings.tree_step3_desc ||
            'Setiap baris mengelompokkan generasi keturunan yang setara.',
        tree_step4_label:
            props.settings.tree_step4_label || '4. Klik Kartu:',
        tree_step4_desc:
            props.settings.tree_step4_desc ||
            'Klik kotak nama untuk membuka rincian riwayat lengkap.',

        tree_root_badge:
            props.settings.tree_root_badge || 'Generasi 1 • Akar',
        tree_root_photo:
            props.settings.tree_root_photo || '',
        tree_root_name:
            props.settings.tree_root_name || 'Mbah Sukapura',
        tree_root_alias:
            props.settings.tree_root_alias || 'Generasi Pertama (Pendiri)',
        tree_root_spouse:
            props.settings.tree_root_spouse || 'Ny. Sukapura',

        tree_gen2_c1_name:
            props.settings.tree_gen2_c1_name || 'H. Ahmad Sukapura',
        tree_gen2_c1_alias:
            props.settings.tree_gen2_c1_alias || 'Putra Sulung',
        tree_gen2_c2_name:
            props.settings.tree_gen2_c2_name || 'Hj. Fatimah',
        tree_gen2_c2_alias:
            props.settings.tree_gen2_c2_alias || 'Putri Kedua',
        tree_gen2_c3_name:
            props.settings.tree_gen2_c3_name || 'Drs. Bambang',
        tree_gen2_c3_alias:
            props.settings.tree_gen2_c3_alias || 'Putra Bungsu',

        tree_gen3_c1_name:
            props.settings.tree_gen3_c1_name || 'Fikri Haikal',
        tree_gen3_c1_alias:
            props.settings.tree_gen3_c1_alias || 'Cucu Pertama',
        tree_gen3_c2_name:
            props.settings.tree_gen3_c2_name || 'Aisyah Putri',
        tree_gen3_c2_alias:
            props.settings.tree_gen3_c2_alias || 'Cucu Kedua',
        tree_gen3_c3_name:
            props.settings.tree_gen3_c3_name || 'Rizky Ramadhan',
        tree_gen3_c3_alias:
            props.settings.tree_gen3_c3_alias || 'Cucu Ketiga',
        tree_gen3_c4_name:
            props.settings.tree_gen3_c4_name || 'Dimas Kurnia',
        tree_gen3_c4_alias:
            props.settings.tree_gen3_c4_alias || 'Cucu Keempat',

        // 6d. Tanya Jawab (FAQ) & Layanan Anggota
        faq_badge:
            props.settings.faq_badge || 'Tanya Jawab',
        faq_title:
            props.settings.faq_title || 'Pertanyaan yang Sering Diajukan',
        faq_description:
            props.settings.faq_description ||
            'Temukan jawaban seputar pendaftaran anggota keluarga, penelusuran garis keturunan, dan privasi data silsilah KWS.',
        faq_btn_text:
            props.settings.faq_btn_text || 'Lihat Semua 20 Tanya Jawab (FAQ) Lengkap',
        faq_btn_url:
            props.settings.faq_btn_url || '/faq',

        faq_cta_badge:
            props.settings.faq_cta_badge || 'Layanan Anggota',
        faq_cta_title:
            props.settings.faq_cta_title || 'Tambahkan Anggota Keluarga Anda!',
        faq_cta_desc:
            props.settings.faq_cta_desc ||
            'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.',
        faq_cta_btn1_text:
            props.settings.faq_cta_btn1_text || 'Chat WhatsApp Admin',
        faq_cta_btn1_url:
            props.settings.faq_cta_btn1_url || '',
        faq_cta_btn2_text:
            props.settings.faq_cta_btn2_text || 'Kirim Arsip via Email',
        faq_cta_btn2_url:
            props.settings.faq_cta_btn2_url || '',
        faq_cta_note:
            props.settings.faq_cta_note ||
            'Verifikasi dilakukan bersama pengurus paguyuban KWS.',

        // 7. Identitas & Slogan
        site_name:
            props.settings.site_name || 'Kumpulan Wargi Sukapura (KWS)',
        site_tagline:
            props.settings.site_tagline ||
            'Portal Otoritas Resmi Silsilah Kumpulan Wargi Sukapura',
        site_slogan:
            props.settings.site_slogan ||
            'Miara Obor Silsilah Abadi — Nyegah Pareumeun Obor',
        site_established_year:
            props.settings.site_established_year || '1920',
        site_logo_url:
            props.settings.site_logo_url || '/images/logo-kws.png?v=3',

        // 8. Kutipan Dalem Sawidak
        dalem_quote_sunda:
            props.settings.dalem_quote_sunda ||
            'Miara obor silsilah karuhun, raketkeun tali silaturahmi sakumna wargi dzuriah Sukapura sangkan teu pareumeun obor.',
        dalem_quote_indo:
            props.settings.dalem_quote_indo ||
            'Merawat pelita silsilah leluhur, mempererat tali silaturahmi seluruh keluarga keturunan Sukapura agar tidak pernah padam obor silsilahnya.',
        dalem_figure_name:
            props.settings.dalem_figure_name ||
            'R.N. Wirawangsa (Dalem Sawidak)',
        dalem_figure_title:
            props.settings.dalem_figure_title ||
            'Bupati Sukapura I (Muharram 1042 H / 1632 M)',

        // 9. Kontak & Sekretariat
        contact_address:
            props.settings.contact_address ||
            'Bale Kasepuhan Sukapura, Jl. Mayor Elang Subandar No. 1920, Tasikmalaya, Jawa Barat',
        contact_phone:
            props.settings.contact_phone || '+62 265 334 1920',
        contact_whatsapp:
            props.settings.contact_whatsapp || '+62 812 1920 1632',
        contact_email:
            props.settings.contact_email || 'sekretariat@kws.id',
        contact_working_hours:
            props.settings.contact_working_hours ||
            'Senin - Sabtu: 08.00 - 16.00 WIB',

        // 10. Media Sosial
        social_instagram:
            props.settings.social_instagram ||
            'https://instagram.com/wargisukapura',
        social_youtube:
            props.settings.social_youtube ||
            'https://youtube.com/@KumpulanWargiSukapura',
        social_facebook:
            props.settings.social_facebook ||
            'https://facebook.com/paguyubansukapura',

        // 11. Footer & Hak Cipta
        footer_brand_title: props.settings.footer_brand_title || 'KWS',
        footer_description:
            props.settings.footer_description ||
            'Dokumentasi resmi garis keturunan Kumpulan Wargi Sukapura. Merawat ikatan leluhur, mempererat silaturahmi antar generasi melalui arsip silsilah digital.',
        footer_nav_title: props.settings.footer_nav_title || 'Navigasi Cepat',
        footer_nav_home_label: props.settings.footer_nav_home_label || 'Beranda',
        footer_nav_about_label: props.settings.footer_nav_about_label || 'Tentang Kami',
        footer_nav_gallery_label: props.settings.footer_nav_gallery_label || 'Galeri',
        footer_nav_faq_label: props.settings.footer_nav_faq_label || 'FAQ',
        footer_contact_title: props.settings.footer_contact_title || 'Hubungi Kami',
        footer_phone:
            props.settings.footer_phone ||
            props.settings.contact_phone ||
            '+62 265 334 1920',
        footer_email:
            props.settings.footer_email ||
            props.settings.contact_email ||
            'sekretariat@kws.id',
        footer_address:
            props.settings.footer_address ||
            props.settings.contact_address ||
            'Bale Kasepuhan Sukapura, Jl. Mayor Elang Subandar No. 1920, Tasikmalaya, Jawa Barat',
        footer_copyright:
            props.settings.footer_copyright ||
            '© 2026 Kumpulan Wargi Sukapura. Seluruh hak cipta dilindungi undang-undang.',
        footer_privacy_label: props.settings.footer_privacy_label || 'Kebijakan Privasi',
        footer_terms_label: props.settings.footer_terms_label || 'Ketentuan Layanan',
    },
});

// Full Preview URL with customizer query flag
const iframeSrc = computed(() => {
    return `${activePreviewPage.value}?live_customizer=1&preview_v=${previewReloadKey.value}`;
});

// Unsaved changes detector
const unsavedChangesCount = computed(() => {
    let count = 0;
    const current = form.settings as Record<string, any>;
    const initial = props.settings as Record<string, any>;
    for (const key of Object.keys(current)) {
        if (current[key] !== (initial[key] ?? '')) {
            count++;
        }
    }
    return count;
});

// Send real-time updates to the embedded website via postMessage
function syncPreview() {
    if (iframeRef.value?.contentWindow) {
        iframeRef.value.contentWindow.postMessage(
            {
                type: 'KWS_CMS_PREVIEW_SYNC',
                settings: JSON.parse(JSON.stringify(form.settings)),
            },
            '*',
        );
    }
}

// Watch settings and sync to iframe instantly
watch(
    () => form.settings,
    () => {
        syncPreview();
    },
    { deep: true },
);

function onIframeLoaded() {
    setTimeout(() => {
        syncPreview();
    }, 250);
}

function reloadPreview() {
    previewReloadKey.value++;
}

function resetToDefault() {
    const initial = props.settings as Record<string, any>;
    for (const key of Object.keys(form.settings)) {
        if (key in initial) {
            (form.settings as any)[key] = initial[key];
        }
    }
    toastMessage.value = 'Perubahan editor telah dikembalikan ke kondisi awal.';
    showSuccessToast.value = true;
    setTimeout(() => {
        showSuccessToast.value = false;
    }, 3000);
}

function toggleAccordion(id: string) {
    activeAccordion.value = activeAccordion.value === id ? '' : id;
}

// Upload Media File (Video, Poster, Logo) via Asynchronous Endpoint
async function uploadFile(event: Event, targetKey: keyof typeof form.settings) {
    const input = event.target as HTMLInputElement;
    if (!input.files || input.files.length === 0) return;

    const file = input.files[0];
    const formData = new FormData();
    formData.append('file', file);

    isUploading.value = targetKey as string;
    uploadError.value = '';

    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';

        const res = await fetch(route('superadmin.cms.uploadMedia'), {
            method: 'POST',
            body: formData,
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        const data = await res.json();
        if (data.success && data.url) {
            (form.settings as any)[targetKey] = data.url;
            syncPreview();
            toastMessage.value = `Berkas "${file.name}" berhasil diunggah!`;
            showSuccessToast.value = true;
            setTimeout(() => {
                showSuccessToast.value = false;
            }, 3500);
        } else {
            uploadError.value = data.message || 'Gagal mengunggah berkas.';
        }
    } catch (err: any) {
        uploadError.value = 'Terjadi kesalahan saat mengunggah berkas media.';
    } finally {
        isUploading.value = null;
        input.value = '';
    }
}

function handleMessageEvent(e: MessageEvent) {
    if (e.data?.type === 'KWS_CMS_SETTINGS_UPDATE' && e.data.settings) {
        Object.assign(form.settings, e.data.settings);
        return;
    }

    if (e.data?.type === 'KWS_CMS_ELEMENT_CLICKED' && e.data.key) {
        const key = e.data.key as string;
        let target = 'general';
        if (key === 'hero_video') target = 'hero_video';
        else if (
            key === 'hero_badge' ||
            key === 'hero_title' ||
            key === 'hero_description'
        )
            target = 'hero';
        else if (key === 'hero_quick_access')
            target = 'quick_access';
        else if (key === 'hero_card') target = 'card';
        else if (
            key === 'hero_scroll' ||
            key === 'hero_stats' ||
            key.startsWith('stat_')
        )
            target = 'stats';
        else if (key === 'intro' || key.startsWith('intro_'))
            target = 'intro';
        else if (key === 'tree' || key.startsWith('tree_'))
            target = 'tree';
        else if (key === 'faq' || key.startsWith('faq_'))
            target = 'faq';
        else if (key.startsWith('dalem_')) target = 'dalem';
        else if (key.startsWith('contact_')) target = 'contact';
        else if (key.startsWith('social_')) target = 'social';
        else if (key === 'footer' || key.startsWith('footer_')) target = 'footer';
        else target = 'general';

        activeAccordion.value = target;

        setTimeout(() => {
            const accordionEl = document.getElementById(`accordion-${target}`);
            if (accordionEl) {
                accordionEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
            let inputEl = document.getElementById(`input-${key}`) as HTMLElement | null;
            if (!inputEl) {
                if (key === 'hero_card') inputEl = document.getElementById('input-hero_card_title');
                else if (key === 'hero_quick_access') inputEl = document.getElementById('input-hero_quick_access_label');
                else if (key === 'hero_scroll') inputEl = document.getElementById('input-hero_scroll_text');
                else if (key === 'hero_stats') inputEl = document.getElementById('input-stat_verified_wargi');
                else if (key === 'intro_desc') inputEl = document.getElementById('input-intro_description');
                else if (key === 'intro_card1') inputEl = document.getElementById('input-intro_card1_title');
                else if (key === 'intro_card2') inputEl = document.getElementById('input-intro_card2_title');
                else if (key === 'intro_card3') inputEl = document.getElementById('input-intro_card3_title');
                else if (key === 'tree_header') inputEl = document.getElementById('input-tree_title');
                else if (key === 'tree_guide' || key === 'tree_nodes') inputEl = document.getElementById('input-tree_title');
                else if (key === 'faq_header' || key === 'faq_title') inputEl = document.getElementById('input-faq_title');
                else if (key === 'faq_desc') inputEl = document.getElementById('input-faq_description');
                else if (key === 'faq_btn') inputEl = document.getElementById('input-faq_btn_text');
                else if (key === 'faq_cta' || key === 'faq_cta_card' || key === 'faq_cta_title') inputEl = document.getElementById('input-faq_cta_title');
                else if (key === 'faq_cta_desc') inputEl = document.getElementById('input-faq_cta_desc');
                else if (key === 'faq_cta_btn1') inputEl = document.getElementById('input-faq_cta_btn1_text');
                else if (key === 'faq_cta_btn2') inputEl = document.getElementById('input-faq_cta_btn2_text');
                else if (key === 'faq_cta_note') inputEl = document.getElementById('input-faq_cta_note');
                else if (key === 'footer') inputEl = document.getElementById('input-footer_brand_title');
            }
            if (inputEl) {
                if ('focus' in inputEl && typeof inputEl.focus === 'function') {
                    inputEl.focus();
                }
                if ('select' in inputEl && typeof (inputEl as HTMLInputElement).select === 'function') {
                    (inputEl as HTMLInputElement).select();
                }
                inputEl.classList.add('ring-2', 'ring-[#1B4D20]', 'dark:ring-[#F5B800]');
                setTimeout(() => {
                    inputEl?.classList.remove('ring-2', 'ring-[#1B4D20]', 'dark:ring-[#F5B800]');
                }, 1800);
            }
        }, 120);
    }
}

const realHost = ref('127.0.0.1:8000');
const isSecureProtocol = ref(false);

const fullPreviewUrl = computed(() => {
    const origin =
        typeof window !== 'undefined'
            ? window.location.origin
            : 'http://127.0.0.1:8000';
    return `${origin}${activePreviewPage.value}?live_customizer=1`;
});

function handleKeydown(e: KeyboardEvent) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
        e.preventDefault();
        submit();
    }
}

onMounted(() => {
    if (typeof window !== 'undefined') {
        realHost.value = window.location.host;
        isSecureProtocol.value = window.location.protocol === 'https:';
        window.addEventListener('message', handleMessageEvent);
        window.addEventListener('keydown', handleKeydown);
    }
});

onBeforeUnmount(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('message', handleMessageEvent);
        window.removeEventListener('keydown', handleKeydown);
    }
});

function submit() {
    form.put(route('superadmin.cms.update'), {
        preserveScroll: true,
        onSuccess: () => {
            toastMessage.value =
                'Perubahan Web Builder berhasil disimpan dan langsung aktif di situs publik!';
            showSuccessToast.value = true;
            syncPreview();
            setTimeout(() => {
                showSuccessToast.value = false;
            }, 4000);
        },
    });
}
</script>

<template>
    <Head title="Live Web Builder & Customizer - Superadmin KWS" />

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
        <!-- Global Admin Sidebar -->
        <AdminSidebar
            v-model="isMobileSidebarOpen"
            active-item="superadmin.cms.index"
        />

        <!-- Main Content Area -->
        <div
            class="flex min-h-screen min-w-0 flex-1 flex-col overflow-x-hidden lg:pl-64"
        >
            <!-- Global Admin Navbar -->
            <AdminNavbar
                title="Live Web Builder & CMS"
                subtitle="WordPress-Style Live Site Customizer — Pratinjau langsung web publik, edit video, teks, tombol, kartu, dan statistik seketika."
                @toggle-sidebar="isMobileSidebarOpen = true"
            />

            <!-- Main Workspace Canvas -->
            <main class="flex flex-1 flex-col p-3 sm:p-4 lg:p-5">
                <!-- Top Header Bar: Mode Switcher, Page Selector, Device Switcher, Save Action -->
                <div
                    class="mb-4 flex flex-col justify-between gap-3 rounded-2xl border border-zinc-200/90 bg-white p-3.5 shadow-xs dark:border-zinc-800 dark:bg-zinc-900 xl:flex-row xl:items-center"
                >
                    <!-- Left: Mode Switcher & Page Switcher -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Mode Switcher -->
                        <div
                            class="inline-flex rounded-xl bg-zinc-100 p-1 dark:bg-zinc-800"
                        >
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-black transition"
                                :class="[
                                    viewMode === 'builder'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white',
                                ]"
                                @click="viewMode = 'builder'"
                            >
                                <Eye class="h-3.5 w-3.5" />
                                <span>Live Customizer</span>
                                <span
                                    class="rounded-full bg-white/20 px-1.5 py-0.2 text-[9px] font-bold"
                                    >Live Sync</span
                                >
                            </button>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition"
                                :class="[
                                    viewMode === 'form'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white',
                                ]"
                                @click="viewMode = 'form'"
                            >
                                <Sliders class="h-3.5 w-3.5" />
                                <span>Form Klasik</span>
                            </button>
                        </div>

                        <!-- Page Switcher Dropdown (Custom Styled, Zero Windows Emoji) -->
                        <div
                            v-if="viewMode === 'builder'"
                            ref="pageDropdownRef"
                            class="relative"
                        >
                            <button
                                type="button"
                                class="group flex items-center gap-2 rounded-xl border border-zinc-200/90 bg-white px-3 py-1.5 text-xs font-bold text-zinc-800 shadow-2xs transition hover:border-[#1B4D20] hover:bg-zinc-50 focus:outline-hidden focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700/80 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:border-[#F5B800] dark:hover:bg-zinc-750"
                                :class="[
                                    isPageDropdownOpen
                                        ? 'border-[#1B4D20] ring-2 ring-[#1B4D20]/20 dark:border-[#F5B800] dark:ring-[#F5B800]/20'
                                        : '',
                                ]"
                                aria-haspopup="listbox"
                                :aria-expanded="isPageDropdownOpen"
                                @click="isPageDropdownOpen = !isPageDropdownOpen"
                            >
                                <span class="text-[11px] font-bold text-zinc-600 dark:text-zinc-400">
                                    Halaman:
                                </span>

                                <div class="flex items-center gap-1.5 font-black text-zinc-900 dark:text-white">
                                    <div
                                        class="flex h-5 w-5 items-center justify-center rounded-md bg-[#EEF3EE] text-[#1B4D20] dark:bg-[#1B4D20]/40 dark:text-[#52c25e]"
                                    >
                                        <component
                                            :is="selectedPreviewPage.icon"
                                            class="h-3.5 w-3.5"
                                        />
                                    </div>
                                    <span>{{ selectedPreviewPage.label }}</span>
                                </div>

                                <ChevronDown
                                    class="h-3.5 w-3.5 text-zinc-400 transition-transform duration-200 group-hover:text-zinc-600 dark:group-hover:text-zinc-200"
                                    :class="isPageDropdownOpen ? 'rotate-180 text-[#1B4D20] dark:text-[#F5B800]' : ''"
                                />
                            </button>

                            <!-- Dropdown Menu Popover -->
                            <Transition
                                enter-active-class="transition duration-150 ease-out"
                                enter-from-class="scale-95 opacity-0 -translate-y-1"
                                enter-to-class="scale-100 opacity-100 translate-y-0"
                                leave-active-class="transition duration-100 ease-in"
                                leave-from-class="scale-100 opacity-100 translate-y-0"
                                leave-to-class="scale-95 opacity-0 -translate-y-1"
                            >
                                <div
                                    v-if="isPageDropdownOpen"
                                    class="absolute left-0 top-full z-50 mt-1.5 w-72 origin-top-left rounded-2xl border border-zinc-200/90 bg-white/95 p-1.5 shadow-xl backdrop-blur-md dark:border-zinc-700/80 dark:bg-zinc-900/95"
                                    role="listbox"
                                >
                                    <div class="px-2.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400">
                                        Pilih Halaman yang Diedit
                                    </div>

                                    <div class="space-y-1">
                                        <button
                                            v-for="page in previewPages"
                                            :key="page.value"
                                            type="button"
                                            role="option"
                                            :aria-selected="activePreviewPage === page.value"
                                            class="group flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left text-xs transition"
                                            :class="[
                                                activePreviewPage === page.value
                                                    ? 'bg-[#EEF3EE] font-bold text-[#1B4D20] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                                    : 'text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800/70',
                                            ]"
                                            @click="selectPreviewPage(page.value)"
                                        >
                                            <div class="flex items-center gap-2.5">
                                                <div
                                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl transition-colors"
                                                    :class="[
                                                        activePreviewPage === page.value
                                                            ? 'bg-[#1B4D20] text-[#F5B800] shadow-xs dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                                            : 'bg-zinc-100 text-zinc-500 group-hover:bg-zinc-200 group-hover:text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400 dark:group-hover:text-white',
                                                    ]"
                                                >
                                                    <component
                                                        :is="page.icon"
                                                        class="h-4 w-4"
                                                    />
                                                </div>
                                                <div>
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-extrabold text-zinc-900 dark:text-white">
                                                            {{ page.title }}
                                                        </span>
                                                        <span
                                                            class="rounded-md px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide"
                                                            :class="[
                                                                activePreviewPage === page.value
                                                                    ? 'bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]'
                                                                    : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400',
                                                            ]"
                                                        >
                                                            {{ page.badge }}
                                                        </span>
                                                    </div>
                                                    <p class="text-[10px] text-zinc-600 dark:text-zinc-400">
                                                        {{ page.description }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div
                                                v-if="activePreviewPage === page.value"
                                                class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            >
                                                <Check class="h-3 w-3 stroke-[3]" />
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </Transition>
                        </div>

                        <!-- Device Viewport Switcher -->
                        <div
                            v-if="viewMode === 'builder'"
                            class="hidden items-center rounded-xl bg-zinc-100 p-1 dark:bg-zinc-800 md:inline-flex"
                        >
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-xs transition"
                                :class="[
                                    activeViewport === 'desktop'
                                        ? 'bg-white text-[#1B4D20] shadow-xs dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Desktop (100% Layar Penuh)"
                                @click="activeViewport = 'desktop'"
                            >
                                <Laptop class="h-3.5 w-3.5" />
                            </button>
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-xs transition"
                                :class="[
                                    activeViewport === 'tablet'
                                        ? 'bg-white text-[#1B4D20] shadow-xs dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Tablet iPad (768px)"
                                @click="activeViewport = 'tablet'"
                            >
                                <Tablet class="h-3.5 w-3.5" />
                            </button>
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-xs transition"
                                :class="[
                                    activeViewport === 'mobile'
                                        ? 'bg-white text-[#1B4D20] shadow-xs dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Smartphone iPhone (390px)"
                                @click="activeViewport = 'mobile'"
                            >
                                <Smartphone class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </div>

                    <!-- Right Actions: Unsaved Edits Counter, Reset, Refresh Preview, Save Button -->
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Unsaved Badge -->
                        <span
                            v-if="unsavedChangesCount > 0"
                            class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-800 dark:bg-amber-950/70 dark:text-amber-300"
                        >
                            <span class="h-1.5 w-1.5 animate-ping rounded-full bg-amber-500" />
                            {{ unsavedChangesCount }} Belum Disimpan
                        </span>

                        <!-- Reset Changes -->
                        <button
                            v-if="unsavedChangesCount > 0"
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            title="Kembalikan perubahan ke kondisi database awal"
                            @click="resetToDefault"
                        >
                            <Undo2 class="h-3.5 w-3.5" />
                            <span class="hidden sm:inline">Reset</span>
                        </button>

                        <!-- Refresh Iframe Preview -->
                        <button
                            v-if="viewMode === 'builder'"
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-zinc-200 bg-white px-2.5 py-1.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            title="Muat ulang pratinjau live web"
                            @click="reloadPreview"
                        >
                            <RotateCcw class="h-3.5 w-3.5" />
                        </button>

                        <!-- Open Public Web in New Tab -->
                        <a
                            :href="activePreviewPage"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 shadow-2xs transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                            title="Buka halaman web ini di tab peramban baru"
                        >
                            <Globe class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]" />
                            <span class="hidden sm:inline">Lihat Web</span>
                            <ExternalLink class="h-3 w-3 text-zinc-400" />
                        </a>

                        <!-- Save & Publish Button -->
                        <button
                            type="button"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-black text-white shadow-xs transition hover:bg-[#123616] active:scale-98 disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="submit"
                        >
                            <RefreshCw
                                v-if="form.processing"
                                class="h-3.5 w-3.5 animate-spin"
                            />
                            <Save v-else class="h-3.5 w-3.5" />
                            <span>{{
                                form.processing ? 'Menyimpan...' : 'Terbitkan / Simpan'
                            }}</span>
                            <kbd
                                class="hidden rounded bg-black/20 px-1 py-0.2 font-mono text-[9px] sm:inline"
                                >Ctrl+S</kbd
                            >
                        </button>
                    </div>
                </div>

                <!-- Success Toast Notification -->
                <Transition
                    enter-active-class="transition duration-300 ease-out"
                    enter-from-class="opacity-0 -translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition duration-200 ease-in"
                    leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-2"
                >
                    <div
                        v-if="showSuccessToast"
                        class="mb-3 flex items-center justify-between rounded-xl border border-emerald-500/30 bg-emerald-50 p-3.5 text-xs font-bold text-emerald-800 shadow-sm dark:border-emerald-500/40 dark:bg-emerald-950/60 dark:text-emerald-300"
                    >
                        <div class="flex items-center gap-2.5">
                            <CheckCircle2
                                class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                            />
                            <span>{{ toastMessage }}</span>
                        </div>
                        <button
                            type="button"
                            class="rounded-lg p-1 text-emerald-600 hover:bg-emerald-100 dark:text-emerald-400 dark:hover:bg-emerald-900"
                            @click="showSuccessToast = false"
                        >
                            <X class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </Transition>

                <!-- ============================================================== -->
                <!-- 1. LIVE VISUAL BUILDER (WORDPRESS CUSTOMIZER / GUTENBERG STYLE) -->
                <!-- ============================================================== -->
                <div
                    v-if="viewMode === 'builder'"
                    class="grid flex-1 grid-cols-1 gap-4 lg:grid-cols-12 xl:gap-5"
                >
                    <!-- LEFT COLUMN: CUSTOMIZER SIDEBAR / INSPECTOR (4 Cols) -->
                    <div
                        class="flex flex-col rounded-3xl border border-zinc-200/90 bg-white shadow-xs dark:border-zinc-800 dark:bg-zinc-900 lg:col-span-5 xl:col-span-4"
                        style="max-height: calc(100vh - 170px);"
                    >
                        <!-- Inspector Header -->
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 px-4 py-3 dark:border-zinc-800"
                        >
                            <div class="flex items-center gap-2">
                                <Sliders class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]" />
                                <h2 class="text-xs font-black uppercase tracking-wider text-zinc-900 dark:text-white">
                                    Inspektor Konten Web
                                </h2>
                            </div>
                            <span class="rounded-full bg-emerald-500/10 px-2 py-0.5 text-[10px] font-bold text-emerald-600 dark:text-emerald-400">
                                ● Klik Elemen di Kanan
                            </span>
                        </div>

                        <!-- Accordion List with Scroll -->
                        <div class="flex-1 space-y-2 overflow-y-auto p-3">
                            <!-- Accordion 0: Video Latar Belakang & Media File -->
                            <div
                                id="accordion-hero_video"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'hero_video' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('hero_video')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Video class="h-4 w-4 text-rose-500" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">0. Video Latar Hero</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'hero_video' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'hero_video'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <!-- Video File Upload / URL -->
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                            Berkas Video Latar (.mp4 / .webm)
                                        </label>
                                        <div class="mt-1 flex items-center gap-2">
                                            <input
                                                id="input-hero_video_url"
                                                v-model="form.settings.hero_video_url"
                                                type="text"
                                                placeholder="Contoh: /videos/hero-bg.mp4"
                                                class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                            />
                                            <label
                                                class="inline-flex cursor-pointer flex-shrink-0 items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-100 px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <Upload class="h-3.5 w-3.5" />
                                                <span v-if="isUploading === 'hero_video_url'">...</span>
                                                <span v-else class="hidden sm:inline">Upload Video</span>
                                                <input
                                                    type="file"
                                                    accept="video/mp4,video/webm"
                                                    class="hidden"
                                                    :disabled="isUploading !== null"
                                                    @change="(e) => uploadFile(e, 'hero_video_url')"
                                                />
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Overlay Darkness Slider -->
                                    <div>
                                        <div class="flex items-center justify-between text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                            <span>Tingkat Kegelapan Lapisan Hitam (Overlay)</span>
                                            <span class="font-mono text-[#1B4D20] dark:text-[#F5B800]">{{ form.settings.hero_overlay_opacity }}%</span>
                                        </div>
                                        <input
                                            id="input-hero_overlay_opacity"
                                            v-model="form.settings.hero_overlay_opacity"
                                            type="range"
                                            min="20"
                                            max="95"
                                            class="mt-2 h-2 w-full cursor-pointer appearance-none rounded-lg bg-zinc-200 accent-[#1B4D20] dark:bg-zinc-700 dark:accent-[#F5B800]"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 1: Hero Banner & Headline -->
                            <div
                                id="accordion-hero"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'hero' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('hero')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Sparkles class="h-4 w-4 text-[#F5B800]" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">1. Judul & Deskripsi Hero</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'hero' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'hero'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Judul Headline Utama</label>
                                        <input
                                            id="input-hero_title"
                                            v-model="form.settings.hero_title"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Aksen Judul Emas (Wavy Underline)</label>
                                        <input
                                            id="input-hero_title_accent"
                                            v-model="form.settings.hero_title_accent"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                        />
                                    </div>

                                    <!-- TipTap Rich Editor for Hero Description -->
                                    <div>
                                        <div class="mb-1 flex items-center justify-between">
                                            <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                                Deskripsi Hero (TipTap Rich Editor)
                                            </label>
                                            <span class="text-[9px] font-bold text-[#1B4D20] dark:text-[#F5B800]">
                                                Bisa Bold, Italic & List
                                            </span>
                                        </div>
                                        <div id="input-hero_description">
                                            <TipTapRichEditor
                                                v-model="form.settings.hero_description"
                                                placeholder="Tuliskan kalimat pengantar hero..."
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 2: Tombol Akses Cepat -->
                            <div
                                id="accordion-quick_access"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'quick_access' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('quick_access')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Compass class="h-4 w-4 text-emerald-600" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">2. Tombol Akses Cepat</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'quick_access' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'quick_access'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Label Akses Cepat</label>
                                        <input
                                            id="input-hero_quick_access_label"
                                            v-model="form.settings.hero_quick_access_label"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tombol 1 Teks</label>
                                            <input
                                                id="input-hero_btn1_text"
                                                v-model="form.settings.hero_btn1_text"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tombol 2 Teks</label>
                                            <input
                                                id="input-hero_btn2_text"
                                                v-model="form.settings.hero_btn2_text"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tombol 3 Teks</label>
                                            <input
                                                id="input-hero_btn3_text"
                                                v-model="form.settings.hero_btn3_text"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tombol 4 Teks</label>
                                            <input
                                                id="input-hero_btn4_text"
                                                v-model="form.settings.hero_btn4_text"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tautan Tombol 4</label>
                                        <input
                                            id="input-hero_btn4_url"
                                            v-model="form.settings.hero_btn4_url"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 3: Kartu Bintang & Pengalaman -->
                            <div
                                id="accordion-card"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'card' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('card')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Star class="h-4 w-4 text-amber-500" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">3. Kartu Generasi (Kanan Bawah)</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'card' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'card'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Jumlah Bintang (1 - 5)</label>
                                            <input
                                                id="input-hero_card_stars"
                                                v-model="form.settings.hero_card_stars"
                                                type="number"
                                                min="1"
                                                max="5"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Judul Kartu</label>
                                            <input
                                                id="input-hero_card_title"
                                                v-model="form.settings.hero_card_title"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Subjudul Emas</label>
                                        <input
                                            id="input-hero_card_subtitle"
                                            v-model="form.settings.hero_card_subtitle"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Deskripsi Ringkas</label>
                                        <textarea
                                            id="input-hero_card_desc"
                                            v-model="form.settings.hero_card_desc"
                                            rows="2"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 4: 4 Bagan Statistik & Indikator Scroll -->
                            <div
                                id="accordion-stats"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'stats' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('stats')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Users class="h-4 w-4 text-emerald-600" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">4. 4 Bagan Statistik & Scroll</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'stats' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'stats'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Teks Indikator Scroll</label>
                                        <input
                                            id="input-hero_scroll_text"
                                            v-model="form.settings.hero_scroll_text"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 1 Nilai</label>
                                            <input
                                                id="input-stat_verified_wargi"
                                                v-model="form.settings.stat_verified_wargi"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 1 Label</label>
                                            <input
                                                id="input-stat_members_label"
                                                v-model="form.settings.stat_members_label"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 2 Nilai</label>
                                            <input
                                                id="input-stat_records_percent"
                                                v-model="form.settings.stat_records_percent"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 2 Label</label>
                                            <input
                                                id="input-stat_records_label"
                                                v-model="form.settings.stat_records_label"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 3 Nilai</label>
                                            <input
                                                id="input-stat_generations_count"
                                                v-model="form.settings.stat_generations_count"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 3 Label</label>
                                            <input
                                                id="input-stat_generations_label"
                                                v-model="form.settings.stat_generations_label"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 4 Nilai</label>
                                            <input
                                                id="input-stat_branches_count"
                                                v-model="form.settings.stat_branches_count"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Bagan 4 Label</label>
                                            <input
                                                id="input-stat_branches_label"
                                                v-model="form.settings.stat_branches_label"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 4b: Pilar & Visi Editorial (Section Merawat Ikatan) -->
                            <div
                                id="accordion-intro"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'intro' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('intro')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Layers class="h-4 w-4 text-emerald-600 dark:text-emerald-400" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">4b. Pilar & Visi (Merawat Ikatan)</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'intro' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'intro'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <!-- Judul Utama & Aksen -->
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="col-span-2">
                                            <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                                Judul Baris 1
                                            </label>
                                            <input
                                                id="input-intro_title"
                                                v-model="form.settings.intro_title"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                                Judul Baris 2
                                            </label>
                                            <input
                                                id="input-intro_title_sub"
                                                v-model="form.settings.intro_title_sub"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                                Aksen Emas
                                            </label>
                                            <input
                                                id="input-intro_title_accent"
                                                v-model="form.settings.intro_title_accent"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-[#b88a00] focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-[#F5B800]"
                                            />
                                        </div>
                                    </div>

                                    <!-- Deskripsi Editorial -->
                                    <div>
                                        <label class="mb-1 block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                            Deskripsi Editorial (TipTap Rich Editor)
                                        </label>
                                        <div id="input-intro_description">
                                            <TipTapRichEditor
                                                v-model="form.settings.intro_description"
                                                placeholder="Tuliskan narasi visi..."
                                            />
                                        </div>
                                    </div>

                                    <!-- Divider: 3 Kartu Pilar -->
                                    <div class="border-t border-zinc-200/80 pt-2 dark:border-zinc-700">
                                        <div class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                            3 Kartu Sorotan Pilar
                                        </div>
                                    </div>

                                    <!-- Kartu 1 -->
                                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40">
                                        <div class="mb-2 flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-zinc-900 dark:text-white">Kartu 1</span>
                                            <select
                                                v-model="form.settings.intro_card1_icon"
                                                class="rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[10px] font-bold text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <option v-for="opt in introIconOptions" :key="opt.value" :value="opt.value">
                                                    {{ opt.label }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <input
                                                id="input-intro_card1_title"
                                                v-model="form.settings.intro_card1_title"
                                                type="text"
                                                placeholder="Judul Kartu 1"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                id="input-intro_card1_desc"
                                                v-model="form.settings.intro_card1_desc"
                                                rows="2"
                                                placeholder="Deskripsi Kartu 1"
                                                class="w-full rounded-lg border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Kartu 2 -->
                                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40">
                                        <div class="mb-2 flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-zinc-900 dark:text-white">Kartu 2</span>
                                            <select
                                                v-model="form.settings.intro_card2_icon"
                                                class="rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[10px] font-bold text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <option v-for="opt in introIconOptions" :key="opt.value" :value="opt.value">
                                                    {{ opt.label }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <input
                                                id="input-intro_card2_title"
                                                v-model="form.settings.intro_card2_title"
                                                type="text"
                                                placeholder="Judul Kartu 2"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                id="input-intro_card2_desc"
                                                v-model="form.settings.intro_card2_desc"
                                                rows="2"
                                                placeholder="Deskripsi Kartu 2"
                                                class="w-full rounded-lg border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Kartu 3 -->
                                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40">
                                        <div class="mb-2 flex items-center justify-between">
                                            <span class="text-[11px] font-bold text-zinc-900 dark:text-white">Kartu 3</span>
                                            <select
                                                v-model="form.settings.intro_card3_icon"
                                                class="rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[10px] font-bold text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <option v-for="opt in introIconOptions" :key="opt.value" :value="opt.value">
                                                    {{ opt.label }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <input
                                                id="input-intro_card3_title"
                                                v-model="form.settings.intro_card3_title"
                                                type="text"
                                                placeholder="Judul Kartu 3"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                id="input-intro_card3_desc"
                                                v-model="form.settings.intro_card3_desc"
                                                rows="2"
                                                placeholder="Deskripsi Kartu 3"
                                                class="w-full rounded-lg border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 4c: Pohon Silsilah (Diagram & Panduan) -->
                            <div
                                id="accordion-tree"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'tree' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('tree')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <TreeDeciduous class="h-4 w-4 text-emerald-600 dark:text-emerald-400" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">4c. Pohon Silsilah (Diagram & Panduan)</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'tree' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'tree'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <!-- Banner Akses Cepat ke Master Silsilah -->
                                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-3 dark:border-emerald-900/50 dark:bg-emerald-950/40">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="text-[11px] text-zinc-700 dark:text-zinc-300">
                                                <strong class="font-bold text-[#1B4D20] dark:text-[#52c25e]">Master Silsilah Lengkap:</strong>
                                                Kelola database pohon keluarga secara menyeluruh (tambah anggota, era, riwayat & cabang) di modul data silsilah.
                                            </div>
                                            <a
                                                :href="route('superadmin.silsilah.index')"
                                                target="_blank"
                                                class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-[#1B4D20] px-2.5 py-1 text-[10px] font-bold text-white shadow-xs hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            >
                                                <span>Buka Master</span>
                                                <ExternalLink class="h-3 w-3" />
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Bagian 1: Header Section & Tab -->
                                    <div class="border-b border-zinc-200/80 pb-2 dark:border-zinc-700">
                                        <div class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                            Header & Kontrol Diagram
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Label Badge Kategori</label>
                                        <input
                                            id="input-tree_badge"
                                            v-model="form.settings.tree_badge"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Judul Utama Diagram</label>
                                        <input
                                            id="input-tree_title"
                                            v-model="form.settings.tree_title"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Keterangan Subjudul</label>
                                        <textarea
                                            id="input-tree_subtitle"
                                            v-model="form.settings.tree_subtitle"
                                            rows="2"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tombol Tab Interaktif</label>
                                            <input
                                                v-model="form.settings.tree_tab_interactive"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tombol Tab Kosong</label>
                                            <input
                                                v-model="form.settings.tree_tab_empty"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="col-span-2">
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Judul Status Kosong</label>
                                            <input
                                                v-model="form.settings.tree_empty_title"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="col-span-2">
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Keterangan Status Kosong</label>
                                            <textarea
                                                v-model="form.settings.tree_empty_subtitle"
                                                rows="1"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Bagian 2: Panduan Membaca Diagram (4 Langkah) -->
                                    <div class="border-t border-zinc-200/80 pt-3 dark:border-zinc-700">
                                        <div class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                            Kotak Panduan Membaca (4 Langkah)
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Judul Kotak Panduan</label>
                                        <input
                                            v-model="form.settings.tree_guide_title"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <!-- Langkah 1 & 2 -->
                                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 space-y-2 dark:border-zinc-700/80 dark:bg-zinc-800/40">
                                        <div class="text-[10px] font-bold text-zinc-800 dark:text-zinc-200">Langkah 1 & 2</div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Label 1</label>
                                                <input
                                                    v-model="form.settings.tree_step1_label"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Label 2</label>
                                                <input
                                                    v-model="form.settings.tree_step2_label"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[9px] font-bold text-zinc-500">Penjelasan Langkah 1</label>
                                            <textarea
                                                v-model="form.settings.tree_step1_desc"
                                                rows="1"
                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[9px] font-bold text-zinc-500">Penjelasan Langkah 2</label>
                                            <textarea
                                                v-model="form.settings.tree_step2_desc"
                                                rows="1"
                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Langkah 3 & 4 -->
                                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 space-y-2 dark:border-zinc-700/80 dark:bg-zinc-800/40">
                                        <div class="text-[10px] font-bold text-zinc-800 dark:text-zinc-200">Langkah 3 & 4</div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Label 3</label>
                                                <input
                                                    v-model="form.settings.tree_step3_label"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Label 4</label>
                                                <input
                                                    v-model="form.settings.tree_step4_label"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[9px] font-bold text-zinc-500">Penjelasan Langkah 3</label>
                                            <textarea
                                                v-model="form.settings.tree_step3_desc"
                                                rows="1"
                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[9px] font-bold text-zinc-500">Penjelasan Langkah 4</label>
                                            <textarea
                                                v-model="form.settings.tree_step4_desc"
                                                rows="1"
                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Bagian 3: Node Silsilah Utama di Beranda -->
                                    <div class="border-t border-zinc-200/80 pt-3 dark:border-zinc-700">
                                        <div class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                            Node Silsilah Utama (Pratinjau Beranda)
                                        </div>
                                    </div>

                                    <!-- Gen 1 (Akar) -->
                                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-2.5 space-y-2 dark:border-emerald-900/60 dark:bg-emerald-950/30">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[11px] font-black text-[#1B4D20] dark:text-[#52c25e]">Generasi 1 (Akar)</span>
                                            <input
                                                v-model="form.settings.tree_root_badge"
                                                type="text"
                                                placeholder="Badge Generasi"
                                                class="w-32 rounded-lg border border-zinc-300 bg-white px-2 py-0.5 text-[10px] font-bold text-zinc-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            />
                                        </div>

                                        <!-- Foto Avatar Leluhur -->
                                        <div>
                                            <label class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400">Foto Tokoh / Avatar Leluhur</label>
                                            <div class="mt-1 flex items-center gap-2">
                                                <div v-if="form.settings.tree_root_photo" class="relative h-8 w-8 shrink-0 overflow-hidden rounded-full border border-amber-300 ring-2 ring-[#F5B800]">
                                                    <img :src="form.settings.tree_root_photo" class="h-full w-full object-cover" />
                                                </div>
                                                <input
                                                    v-model="form.settings.tree_root_photo"
                                                    type="text"
                                                    placeholder="URL Foto atau upload..."
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <label class="inline-flex cursor-pointer shrink-0 items-center gap-1 rounded-lg border border-zinc-200 bg-zinc-100 px-2 py-1 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                                    <Upload class="h-3 w-3" />
                                                    <span v-if="isUploading === 'tree_root_photo'">...</span>
                                                    <span v-else>Upload</span>
                                                    <input
                                                        type="file"
                                                        accept="image/*"
                                                        class="hidden"
                                                        :disabled="isUploading !== null"
                                                        @change="(e) => uploadFile(e, 'tree_root_photo')"
                                                    />
                                                </label>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400">Nama Tokoh</label>
                                                <input
                                                    v-model="form.settings.tree_root_name"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400">Pasangan</label>
                                                <input
                                                    v-model="form.settings.tree_root_spouse"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gen 2 (Anak 1, 2, 3) -->
                                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 space-y-2 dark:border-zinc-700/80 dark:bg-zinc-800/40">
                                        <div class="text-[11px] font-black text-zinc-800 dark:text-zinc-200">Generasi 2 (3 Anak)</div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Nama Anak 1</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c1_name"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Gelar / Alias 1</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c1_alias"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Nama Anak 2</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c2_name"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Gelar / Alias 2</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c2_alias"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Nama Anak 3</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c3_name"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Gelar / Alias 3</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c3_alias"
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gen 3 (Cucu 1, 2, 3, 4) -->
                                    <div class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 space-y-2 dark:border-zinc-700/80 dark:bg-zinc-800/40">
                                        <div class="text-[11px] font-black text-zinc-800 dark:text-zinc-200">Generasi 3 (4 Cucu)</div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 1 (Nama & Alias)</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c1_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c1_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 2 (Nama & Alias)</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c2_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c2_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 3 (Nama & Alias)</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c3_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c3_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 4 (Nama & Alias)</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c4_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c4_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 4d: Tanya Jawab (FAQ) & Layanan Anggota -->
                            <div
                                id="accordion-faq"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'faq' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('faq')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <HelpCircle class="h-4 w-4 text-emerald-600 dark:text-emerald-400" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">4d. Tanya Jawab (FAQ) & Layanan</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'faq' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'faq'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <!-- Banner Akses Cepat ke Master Data FAQ -->
                                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-3 dark:border-emerald-900/50 dark:bg-emerald-950/40">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="text-[11px] text-zinc-700 dark:text-zinc-300">
                                                <strong class="font-bold text-[#1B4D20] dark:text-[#52c25e]">Master Tanya Jawab:</strong>
                                                Kelola, tambah, urutkan, dan sunting seluruh daftar pertanyaan & jawaban di modul master FAQ.
                                            </div>
                                            <a
                                                :href="route('superadmin.faq.index')"
                                                target="_blank"
                                                class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-[#1B4D20] px-2.5 py-1 text-[10px] font-bold text-white shadow-xs hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            >
                                                <span>Buka Master FAQ</span>
                                                <ExternalLink class="h-3 w-3" />
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Section 1: Header Tanya Jawab -->
                                    <div class="border-b border-zinc-200/80 pb-2 dark:border-zinc-700">
                                        <div class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                            Teks Header Tanya Jawab
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Label Badge Atas</label>
                                        <input
                                            id="input-faq_badge"
                                            v-model="form.settings.faq_badge"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Judul Utama</label>
                                        <input
                                            id="input-faq_title"
                                            v-model="form.settings.faq_title"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Deskripsi Pengantar</label>
                                        <textarea
                                            id="input-faq_description"
                                            v-model="form.settings.faq_description"
                                            rows="2"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Teks Tombol Semua FAQ</label>
                                            <input
                                                id="input-faq_btn_text"
                                                v-model="form.settings.faq_btn_text"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Tautan Tombol FAQ</label>
                                            <input
                                                id="input-faq_btn_url"
                                                v-model="form.settings.faq_btn_url"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Section 2: Kartu Layanan Anggota (Kanan) -->
                                    <div class="border-t border-zinc-200/80 pt-3 dark:border-zinc-700">
                                        <div class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                            Kartu Aksi Layanan Anggota (Kanan)
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Badge Kartu Layanan</label>
                                        <input
                                            id="input-faq_cta_badge"
                                            v-model="form.settings.faq_cta_badge"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Judul Kartu Layanan</label>
                                        <input
                                            id="input-faq_cta_title"
                                            v-model="form.settings.faq_cta_title"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Deskripsi Ajakan</label>
                                        <textarea
                                            id="input-faq_cta_desc"
                                            v-model="form.settings.faq_cta_desc"
                                            rows="2"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Teks Tombol WhatsApp</label>
                                            <input
                                                id="input-faq_cta_btn1_text"
                                                v-model="form.settings.faq_cta_btn1_text"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Nomor WA Khusus (Opsional)</label>
                                            <input
                                                id="input-faq_cta_btn1_url"
                                                v-model="form.settings.faq_cta_btn1_url"
                                                type="text"
                                                placeholder="Biarkan kosong untuk pakai default"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Teks Tombol Email</label>
                                            <input
                                                id="input-faq_cta_btn2_text"
                                                v-model="form.settings.faq_cta_btn2_text"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Surel Khusus (Opsional)</label>
                                            <input
                                                id="input-faq_cta_btn2_url"
                                                v-model="form.settings.faq_cta_btn2_url"
                                                type="text"
                                                placeholder="Biarkan kosong untuk pakai default"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Catatan Bawah (Badge Verifikasi)</label>
                                        <input
                                            id="input-faq_cta_note"
                                            v-model="form.settings.faq_cta_note"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 5: Identitas & Slogan -->
                            <div
                                id="accordion-general"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'general' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('general')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Globe class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">5. Identitas & Logo Situs</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'general' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'general'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Nama Situs Resmi</label>
                                        <input
                                            id="input-site_name"
                                            v-model="form.settings.site_name"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Tagline Portal</label>
                                        <input
                                            id="input-site_tagline"
                                            v-model="form.settings.site_tagline"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Slogan Kasepuhan (Sunda)</label>
                                        <input
                                            id="input-site_slogan"
                                            v-model="form.settings.site_slogan"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Gambar Logo Resmi KWS</label>
                                        <div class="mt-1 flex items-center gap-2">
                                            <input
                                                id="input-site_logo_url"
                                                v-model="form.settings.site_logo_url"
                                                type="text"
                                                class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <label
                                                class="inline-flex cursor-pointer flex-shrink-0 items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-100 px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <Upload class="h-3.5 w-3.5" />
                                                <span v-if="isUploading === 'site_logo_url'">...</span>
                                                <span v-else class="hidden sm:inline">Upload</span>
                                                <input
                                                    type="file"
                                                    accept="image/*"
                                                    class="hidden"
                                                    :disabled="isUploading !== null"
                                                    @change="(e) => uploadFile(e, 'site_logo_url')"
                                                />
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 6: Kutipan Karuhun Dalem Sawidak -->
                            <div
                                id="accordion-dalem"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'dalem' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('dalem')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Crown class="h-4 w-4 text-amber-500" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">6. Kutipan Dalem Sawidak</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'dalem' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'dalem'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Kutipan Bahasa Sunda</label>
                                        <textarea
                                            id="input-dalem_quote_sunda"
                                            v-model="form.settings.dalem_quote_sunda"
                                            rows="2"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">
                                            Makna & Terjemahan Bahasa Indonesia (TipTap)
                                        </label>
                                        <div id="input-dalem_quote_indo">
                                            <TipTapRichEditor
                                                v-model="form.settings.dalem_quote_indo"
                                                placeholder="Tuliskan pemaknaan wejangan karuhun..."
                                            />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Nama Tokoh Karuhun</label>
                                            <input
                                                id="input-dalem_figure_name"
                                                v-model="form.settings.dalem_figure_name"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Gelar Tokoh</label>
                                            <input
                                                id="input-dalem_figure_title"
                                                v-model="form.settings.dalem_figure_title"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 7: Kontak & Sekretariat -->
                            <div
                                id="accordion-contact"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'contact' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('contact')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Phone class="h-4 w-4 text-blue-500" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">7. Kontak & Sekretariat</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'contact' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'contact'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div>
                                        <label class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300">Alamat Bale Kasepuhan</label>
                                        <textarea
                                            id="input-contact_address"
                                            v-model="form.settings.contact_address"
                                            rows="2"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">WhatsApp Resmi</label>
                                            <input
                                                id="input-contact_whatsapp"
                                                v-model="form.settings.contact_whatsapp"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Email Resmi</label>
                                            <input
                                                id="input-contact_email"
                                                v-model="form.settings.contact_email"
                                                type="email"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 8: Media Sosial -->
                            <div
                                id="accordion-social"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'social' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('social')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <Share2 class="h-4 w-4 text-purple-500" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">8. Media Sosial</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'social' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'social'"
                                    class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Instagram</label>
                                        <input
                                            id="input-social_instagram"
                                            v-model="form.settings.social_instagram"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">YouTube Channel</label>
                                        <input
                                            id="input-social_youtube"
                                            v-model="form.settings.social_youtube"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Facebook Page</label>
                                        <input
                                            id="input-social_facebook"
                                            v-model="form.settings.social_facebook"
                                            type="text"
                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion 9: Footer & Hak Cipta -->
                            <div
                                id="accordion-footer"
                                class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                :class="activeAccordion === 'footer' ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40' : 'bg-white dark:bg-zinc-900'"
                            >
                                <button
                                    type="button"
                                    class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                    @click="toggleAccordion('footer')"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <LayoutTemplate class="h-4 w-4 text-teal-500" />
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white">9. Footer & Hak Cipta</span>
                                    </div>
                                    <ChevronDown
                                        class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                        :class="activeAccordion === 'footer' ? 'rotate-180' : ''"
                                    />
                                </button>
                                <div
                                    v-show="activeAccordion === 'footer'"
                                    class="space-y-4 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                >
                                    <!-- Bagian 1: Brand & Deskripsi -->
                                    <div class="space-y-2 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40">
                                        <div class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]">
                                            Kolom 1: Brand & Profil Lembaga
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Judul Brand Footer</label>
                                            <input
                                                id="input-footer_brand_title"
                                                v-model="form.settings.footer_brand_title"
                                                type="text"
                                                placeholder="Contoh: KWS"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Deskripsi Ringkas Footer</label>
                                            <div id="input-footer_description" class="mt-1">
                                                <TipTapRichEditor
                                                    v-model="form.settings.footer_description"
                                                    placeholder="Tuliskan deskripsi lembaga di footer..."
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bagian 2: Navigasi Cepat -->
                                    <div class="space-y-2.5 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40">
                                        <div class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]">
                                            Kolom 2: Navigasi Cepat
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Judul Kolom</label>
                                            <input
                                                id="input-footer_nav_title"
                                                v-model="form.settings.footer_nav_title"
                                                type="text"
                                                placeholder="Navigasi Cepat"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Link 1 (Beranda)</label>
                                                <input
                                                    id="input-footer_nav_home_label"
                                                    v-model="form.settings.footer_nav_home_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Link 2 (Tentang Kami)</label>
                                                <input
                                                    id="input-footer_nav_about_label"
                                                    v-model="form.settings.footer_nav_about_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Link 3 (Galeri)</label>
                                                <input
                                                    id="input-footer_nav_gallery_label"
                                                    v-model="form.settings.footer_nav_gallery_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Link 4 (FAQ)</label>
                                                <input
                                                    id="input-footer_nav_faq_label"
                                                    v-model="form.settings.footer_nav_faq_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bagian 3: Hubungi Kami -->
                                    <div class="space-y-2 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40">
                                        <div class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]">
                                            Kolom 3: Hubungi Kami & Alamat
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Judul Kolom</label>
                                            <input
                                                id="input-footer_contact_title"
                                                v-model="form.settings.footer_contact_title"
                                                type="text"
                                                placeholder="Hubungi Kami"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Telepon</label>
                                                <input
                                                    id="input-footer_phone"
                                                    v-model="form.settings.footer_phone"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Surel Resmi</label>
                                                <input
                                                    id="input-footer_email"
                                                    v-model="form.settings.footer_email"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Alamat Sekretariat</label>
                                            <textarea
                                                id="input-footer_address"
                                                v-model="form.settings.footer_address"
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>
                                    </div>

                                    <!-- Bagian 4: Hak Cipta & Legalitas -->
                                    <div class="space-y-2 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40">
                                        <div class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]">
                                            Bilah Bawah: Hak Cipta & Legalitas
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Teks Hak Cipta</label>
                                            <input
                                                id="input-footer_copyright"
                                                v-model="form.settings.footer_copyright"
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Link Kebijakan Privasi</label>
                                                <input
                                                    id="input-footer_privacy_label"
                                                    v-model="form.settings.footer_privacy_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Link Ketentuan Layanan</label>
                                                <input
                                                    id="input-footer_terms_label"
                                                    v-model="form.settings.footer_terms_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sticky Inspector Footer: Quick Save Button -->
                        <div
                            class="border-t border-zinc-100 bg-zinc-50/90 p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                        >
                            <button
                                type="button"
                                :disabled="form.processing"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#1B4D20] py-2.5 text-xs font-black text-white shadow-xs transition hover:bg-[#123616] active:scale-98 disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950"
                                @click="submit"
                            >
                                <RefreshCw
                                    v-if="form.processing"
                                    class="h-3.5 w-3.5 animate-spin"
                                />
                                <Save v-else class="h-3.5 w-3.5" />
                                <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Semua Perubahan' }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: THE REAL LIVE WEBSITE VIEWPORT CANVAS (8 Cols) -->
                    <div
                        class="flex flex-1 flex-col overflow-hidden rounded-3xl border border-zinc-200/90 bg-zinc-900/5 shadow-inner dark:border-zinc-800 dark:bg-black/30 lg:col-span-7 xl:col-span-8"
                        style="height: calc(100vh - 170px);"
                    >
                        <!-- Simulated Browser Top Bar -->
                        <div
                            class="flex flex-shrink-0 items-center justify-between border-b border-zinc-200/80 bg-white/95 px-4 py-2.5 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/95"
                        >
                            <!-- Browser Traffic Lights -->
                            <div class="flex items-center gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-rose-400" />
                                <span class="h-2.5 w-2.5 rounded-full bg-amber-400" />
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400" />
                            </div>

                            <!-- Address Bar with SSL Lock & Real URL -->
                            <div
                                class="mx-3 flex max-w-lg flex-1 items-center justify-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-3.5 py-1 text-[11px] font-medium text-zinc-600 shadow-2xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            >
                                <Lock
                                    class="h-3 w-3 flex-shrink-0"
                                    :class="isSecureProtocol ? 'text-emerald-600 dark:text-emerald-400' : 'text-zinc-400'"
                                />
                                <span class="font-mono text-zinc-800 dark:text-zinc-200">
                                    {{ realHost }}{{ activePreviewPage }}
                                </span>
                                <span class="text-[9px] text-zinc-400">?live_customizer=1</span>
                                <a
                                    :href="fullPreviewUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="ml-1 inline-flex items-center text-zinc-400 transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                                    title="Buka Halaman di Tab Baru"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                </a>
                            </div>

                            <!-- Status & Dimension Badge -->
                            <div class="flex items-center gap-2">
                                <span
                                    class="hidden items-center gap-1 rounded-full bg-[#1B4D20]/10 px-2 py-0.5 text-[10px] font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800] sm:inline-flex"
                                >
                                    {{
                                        activeViewport === 'desktop'
                                            ? 'Desktop 100%'
                                            : activeViewport === 'tablet'
                                              ? 'iPad 768px'
                                              : 'iPhone 390px'
                                    }}
                                </span>
                                <button
                                    type="button"
                                    class="rounded-lg p-1 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white"
                                    title="Segarkan Pratinjau"
                                    @click="reloadPreview"
                                >
                                    <RotateCcw class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </div>

                        <!-- Iframe Preview Wrapper with Responsive Device Chassis -->
                        <div
                            class="flex flex-1 items-center justify-center overflow-auto p-2 sm:p-4"
                        >
                            <div
                                class="h-full overflow-hidden bg-white shadow-2xl transition-all duration-300 dark:bg-zinc-950"
                                :class="[
                                    activeViewport === 'desktop'
                                        ? 'w-full rounded-2xl'
                                        : '',
                                    activeViewport === 'tablet'
                                        ? 'max-h-[920px] w-[768px] rounded-[2.5rem] border-[10px] border-zinc-800'
                                        : '',
                                    activeViewport === 'mobile'
                                        ? 'max-h-[820px] w-[390px] rounded-[3rem] border-[12px] border-zinc-800'
                                        : '',
                                ]"
                            >
                                <!-- Notch for Mobile / Tablet -->
                                <div
                                    v-if="activeViewport !== 'desktop'"
                                    class="flex h-5 w-full items-center justify-center bg-zinc-800"
                                >
                                    <div class="h-2.5 w-24 rounded-full bg-zinc-900" />
                                </div>

                                <!-- The Real Embedded Website Iframe -->
                                <iframe
                                    ref="iframeRef"
                                    :src="iframeSrc"
                                    class="h-full w-full border-0 bg-white"
                                    title="Pratinjau Live Website KWS"
                                    @load="onIframeLoaded"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- 2. CLASSIC FORM MODE (TABBED SETTINGS FOR DETAILED ENTRY)      -->
                <!-- ============================================================== -->
                <div v-else class="grid grid-cols-1 gap-5 lg:grid-cols-12">
                    <!-- Left Tab Navigation -->
                    <div class="space-y-1.5 lg:col-span-3">
                        <div
                            class="rounded-2xl border border-zinc-200/90 bg-white p-2 shadow-xs dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <p
                                class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500"
                            >
                                Modul Pengaturan Situs
                            </p>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'video'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'video'"
                            >
                                <Video class="h-4 w-4" />
                                <span>1. Video Latar Hero</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'hero'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'hero'"
                            >
                                <Sparkles class="h-4 w-4" />
                                <span>2. Hero Banner & TipTap</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'quick_access'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'quick_access'"
                            >
                                <Compass class="h-4 w-4" />
                                <span>3. Tombol Akses Cepat</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'card'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'card'"
                            >
                                <Star class="h-4 w-4" />
                                <span>4. Kartu Generasi & Rating</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'stats'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'stats'"
                            >
                                <Users class="h-4 w-4" />
                                <span>5. Statistik Silsilah & Scroll</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'intro'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'intro'"
                            >
                                <Layers class="h-4 w-4" />
                                <span>6. Pilar & Visi Editorial</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'tree'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'tree'"
                            >
                                <TreeDeciduous class="h-4 w-4" />
                                <span>7. Pohon Silsilah & Panduan</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'general'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'general'"
                            >
                                <LayoutTemplate class="h-4 w-4" />
                                <span>8. Identitas & Slogan</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'dalem'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'dalem'"
                            >
                                <Crown class="h-4 w-4" />
                                <span>9. Kutipan Dalem Sawidak</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'contact'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'contact'"
                            >
                                <Phone class="h-4 w-4" />
                                <span>10. Kontak & Sekretariat</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'social'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'social'"
                            >
                                <Share2 class="h-4 w-4" />
                                <span>11. Media Sosial</span>
                            </button>

                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-bold transition"
                                :class="[
                                    activeTab === 'footer'
                                        ? 'bg-[#1B4D20] text-white shadow-xs dark:bg-[#F5B800] dark:text-zinc-950'
                                        : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-200',
                                ]"
                                @click="activeTab = 'footer'"
                            >
                                <LayoutTemplate class="h-4 w-4" />
                                <span>12. Footer & Hak Cipta</span>
                            </button>
                        </div>
                    </div>

                    <!-- Right Tab Panel (9 Cols) -->
                    <div class="lg:col-span-9">
                        <div
                            class="rounded-3xl border border-zinc-200/90 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <!-- Tab 1: Video -->
                            <div v-if="activeTab === 'video'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Video Latar Hero</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Berkas Video Latar (.mp4 / .webm)</label>
                                        <div class="mt-1.5 flex items-center gap-2">
                                            <input
                                                v-model="form.settings.hero_video_url"
                                                type="text"
                                                class="w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-2xl border border-zinc-200 bg-white px-4 py-2.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                                <Upload class="h-4 w-4" />
                                                <span>Upload</span>
                                                <input
                                                    type="file"
                                                    accept="video/*"
                                                    class="hidden"
                                                    @change="(e) => uploadFile(e, 'hero_video_url')"
                                                />
                                            </label>
                                        </div>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tingkat Kegelapan Lapisan Hitam (Overlay): {{ form.settings.hero_overlay_opacity }}%</label>
                                        <input
                                            v-model="form.settings.hero_overlay_opacity"
                                            type="range"
                                            min="20"
                                            max="95"
                                            class="mt-2 h-2.5 w-full cursor-pointer appearance-none rounded-lg bg-zinc-200 accent-[#1B4D20] dark:bg-zinc-700 dark:accent-[#F5B800]"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 2: Hero -->
                            <div v-else-if="activeTab === 'hero'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Hero Banner & Headline</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Headline</label>
                                        <input
                                            v-model="form.settings.hero_title"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Aksen Emas Wavy</label>
                                        <input
                                            v-model="form.settings.hero_title_accent"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="mb-1.5 block text-xs font-bold text-zinc-700 dark:text-zinc-300">Deskripsi Hero (TipTap Rich Editor)</label>
                                        <TipTapRichEditor
                                            v-model="form.settings.hero_description"
                                            placeholder="Tuliskan deskripsi..."
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 3: Quick Access -->
                            <div v-else-if="activeTab === 'quick_access'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Tombol Akses Cepat</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Label Badge</label>
                                        <input
                                            v-model="form.settings.hero_quick_access_label"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tombol 1 (Pohon Silsilah)</label>
                                        <input
                                            v-model="form.settings.hero_btn1_text"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tombol 2 (Cari Anggota)</label>
                                        <input
                                            v-model="form.settings.hero_btn2_text"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tombol 3 (Tanya Admin)</label>
                                        <input
                                            v-model="form.settings.hero_btn3_text"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tombol 4 (Tentang KWS)</label>
                                        <input
                                            v-model="form.settings.hero_btn4_text"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 4: Card -->
                            <div v-else-if="activeTab === 'card'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Kartu Generasi & Rating (Kanan Bawah)</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Bintang (1 - 5)</label>
                                        <input
                                            v-model="form.settings.hero_card_stars"
                                            type="number"
                                            min="1"
                                            max="5"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Kartu</label>
                                        <input
                                            v-model="form.settings.hero_card_title"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Subjudul Emas</label>
                                        <input
                                            v-model="form.settings.hero_card_subtitle"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Deskripsi Ringkas</label>
                                        <textarea
                                            v-model="form.settings.hero_card_desc"
                                            rows="2"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 p-3.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 5: Stats -->
                            <div v-else-if="activeTab === 'stats'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Statistik Silsilah & Scroll</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Teks Indikator Scroll</label>
                                        <input
                                            v-model="form.settings.hero_scroll_text"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Bagan 1 (Nilai & Label)</label>
                                        <div class="grid grid-cols-2 gap-2 mt-1.5">
                                            <input
                                                v-model="form.settings.stat_verified_wargi"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <input
                                                v-model="form.settings.stat_members_label"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Bagan 2 (Nilai & Label)</label>
                                        <div class="grid grid-cols-2 gap-2 mt-1.5">
                                            <input
                                                v-model="form.settings.stat_records_percent"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <input
                                                v-model="form.settings.stat_records_label"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Bagan 3 (Nilai & Label)</label>
                                        <div class="grid grid-cols-2 gap-2 mt-1.5">
                                            <input
                                                v-model="form.settings.stat_generations_count"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <input
                                                v-model="form.settings.stat_generations_label"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Bagan 4 (Nilai & Label)</label>
                                        <div class="grid grid-cols-2 gap-2 mt-1.5">
                                            <input
                                                v-model="form.settings.stat_branches_count"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <input
                                                v-model="form.settings.stat_branches_label"
                                                type="text"
                                                class="rounded-xl border border-zinc-300 bg-zinc-50 px-3 py-2 text-sm font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 6: Intro (Pilar & Visi Editorial) -->
                            <div v-else-if="activeTab === 'intro'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Pilar & Visi Editorial (Section Merawat Ikatan)</h3>
                                <div class="grid gap-4 sm:grid-cols-3">
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Baris 1</label>
                                        <input
                                            v-model="form.settings.intro_title"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Baris 2</label>
                                        <input
                                            v-model="form.settings.intro_title_sub"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Aksen Warna Emas</label>
                                        <input
                                            v-model="form.settings.intro_title_accent"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-[#b88a00] focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-[#F5B800]"
                                        />
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="mb-1.5 block text-xs font-bold text-zinc-700 dark:text-zinc-300">Deskripsi Editorial (TipTap Rich Editor)</label>
                                        <TipTapRichEditor
                                            v-model="form.settings.intro_description"
                                            placeholder="Tuliskan deskripsi visi dan misi..."
                                        />
                                    </div>

                                    <!-- Kartu 1 -->
                                    <div class="rounded-2xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/50">
                                        <div class="mb-3 flex items-center justify-between">
                                            <span class="text-xs font-bold text-zinc-900 dark:text-white">Kartu 1</span>
                                            <select
                                                v-model="form.settings.intro_card1_icon"
                                                class="rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <option v-for="opt in introIconOptions" :key="opt.value" :value="opt.value">
                                                    {{ opt.label }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="space-y-2">
                                            <input
                                                v-model="form.settings.intro_card1_title"
                                                type="text"
                                                placeholder="Judul Kartu 1"
                                                class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                v-model="form.settings.intro_card1_desc"
                                                rows="3"
                                                placeholder="Deskripsi Kartu 1"
                                                class="w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Kartu 2 -->
                                    <div class="rounded-2xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/50">
                                        <div class="mb-3 flex items-center justify-between">
                                            <span class="text-xs font-bold text-zinc-900 dark:text-white">Kartu 2</span>
                                            <select
                                                v-model="form.settings.intro_card2_icon"
                                                class="rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <option v-for="opt in introIconOptions" :key="opt.value" :value="opt.value">
                                                    {{ opt.label }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="space-y-2">
                                            <input
                                                v-model="form.settings.intro_card2_title"
                                                type="text"
                                                placeholder="Judul Kartu 2"
                                                class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                v-model="form.settings.intro_card2_desc"
                                                rows="3"
                                                placeholder="Deskripsi Kartu 2"
                                                class="w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>

                                    <!-- Kartu 3 -->
                                    <div class="rounded-2xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/50">
                                        <div class="mb-3 flex items-center justify-between">
                                            <span class="text-xs font-bold text-zinc-900 dark:text-white">Kartu 3</span>
                                            <select
                                                v-model="form.settings.intro_card3_icon"
                                                class="rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            >
                                                <option v-for="opt in introIconOptions" :key="opt.value" :value="opt.value">
                                                    {{ opt.label }}
                                                </option>
                                            </select>
                                        </div>
                                        <div class="space-y-2">
                                            <input
                                                v-model="form.settings.intro_card3_title"
                                                type="text"
                                                placeholder="Judul Kartu 3"
                                                class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                v-model="form.settings.intro_card3_desc"
                                                rows="3"
                                                placeholder="Deskripsi Kartu 3"
                                                class="w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 7: Pohon Silsilah & Panduan Diagram -->
                            <div v-else-if="activeTab === 'tree'" class="space-y-6">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-base font-black text-zinc-900 dark:text-white">Pohon Silsilah (Diagram & Panduan)</h3>
                                    <a
                                        :href="route('superadmin.silsilah.index')"
                                        target="_blank"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-3 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    >
                                        <span>Buka Master Data Silsilah</span>
                                        <ExternalLink class="h-3.5 w-3.5" />
                                    </a>
                                </div>

                                <!-- Banner Callout -->
                                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/30">
                                    <div class="flex items-start gap-3">
                                        <Info class="h-5 w-5 shrink-0 text-emerald-700 dark:text-emerald-400" />
                                        <div class="text-xs text-zinc-700 dark:text-zinc-300">
                                            <p class="font-bold text-[#1B4D20] dark:text-[#52c25e]">Sistem Pengaturan Silsilah Beranda:</p>
                                            <p class="mt-0.5">
                                                Formulir ini mengatur judul, label, instruksi 4 langkah panduan membaca, teks tab, serta nama tokoh-tokoh utama yang tampil di bagan interaktif Beranda (Welcome). Untuk menambah/mengubah ratusan entri pohon keluarga lengkap di database, gunakan tombol "Buka Master Data Silsilah" di kanan atas.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-bagian A: Header & Tab Controls -->
                                <div class="rounded-2xl border border-zinc-200 bg-zinc-50/60 p-4.5 space-y-4 dark:border-zinc-800 dark:bg-zinc-800/40">
                                    <h4 class="text-xs font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300">1. Header & Tab Diagram</h4>
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Label Badge Kategori</label>
                                            <input
                                                v-model="form.settings.tree_badge"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Utama Diagram</label>
                                            <input
                                                v-model="form.settings.tree_title"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Keterangan Subjudul</label>
                                            <textarea
                                                v-model="form.settings.tree_subtitle"
                                                rows="2"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-white p-3 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tombol Tab Interaktif</label>
                                            <input
                                                v-model="form.settings.tree_tab_interactive"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tombol Tab Kosong</label>
                                            <input
                                                v-model="form.settings.tree_tab_empty"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Status Kosong</label>
                                            <input
                                                v-model="form.settings.tree_empty_title"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Keterangan Status Kosong</label>
                                            <input
                                                v-model="form.settings.tree_empty_subtitle"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-white px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-bagian B: Panduan Membaca Diagram -->
                                <div class="rounded-2xl border border-zinc-200 bg-zinc-50/60 p-4.5 space-y-4 dark:border-zinc-800 dark:bg-zinc-800/40">
                                    <div class="flex items-center justify-between">
                                        <h4 class="text-xs font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300">2. Kotak Panduan Membaca (4 Langkah)</h4>
                                        <input
                                            v-model="form.settings.tree_guide_title"
                                            type="text"
                                            placeholder="Judul Panduan"
                                            class="w-64 rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-xl border border-zinc-200 bg-white p-3 space-y-1.5 dark:border-zinc-700 dark:bg-zinc-800">
                                            <label class="block text-[11px] font-bold text-zinc-800 dark:text-zinc-200">Langkah 1</label>
                                            <input
                                                v-model="form.settings.tree_step1_label"
                                                type="text"
                                                placeholder="Label 1"
                                                class="w-full rounded-lg border border-zinc-300 px-3 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white"
                                            />
                                            <textarea
                                                v-model="form.settings.tree_step1_desc"
                                                rows="2"
                                                placeholder="Deskripsi langkah 1..."
                                                class="w-full rounded-lg border border-zinc-300 p-2 text-xs text-zinc-700 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-200"
                                            />
                                        </div>
                                        <div class="rounded-xl border border-zinc-200 bg-white p-3 space-y-1.5 dark:border-zinc-700 dark:bg-zinc-800">
                                            <label class="block text-[11px] font-bold text-zinc-800 dark:text-zinc-200">Langkah 2</label>
                                            <input
                                                v-model="form.settings.tree_step2_label"
                                                type="text"
                                                placeholder="Label 2"
                                                class="w-full rounded-lg border border-zinc-300 px-3 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white"
                                            />
                                            <textarea
                                                v-model="form.settings.tree_step2_desc"
                                                rows="2"
                                                placeholder="Deskripsi langkah 2..."
                                                class="w-full rounded-lg border border-zinc-300 p-2 text-xs text-zinc-700 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-200"
                                            />
                                        </div>
                                        <div class="rounded-xl border border-zinc-200 bg-white p-3 space-y-1.5 dark:border-zinc-700 dark:bg-zinc-800">
                                            <label class="block text-[11px] font-bold text-zinc-800 dark:text-zinc-200">Langkah 3</label>
                                            <input
                                                v-model="form.settings.tree_step3_label"
                                                type="text"
                                                placeholder="Label 3"
                                                class="w-full rounded-lg border border-zinc-300 px-3 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white"
                                            />
                                            <textarea
                                                v-model="form.settings.tree_step3_desc"
                                                rows="2"
                                                placeholder="Deskripsi langkah 3..."
                                                class="w-full rounded-lg border border-zinc-300 p-2 text-xs text-zinc-700 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-200"
                                            />
                                        </div>
                                        <div class="rounded-xl border border-zinc-200 bg-white p-3 space-y-1.5 dark:border-zinc-700 dark:bg-zinc-800">
                                            <label class="block text-[11px] font-bold text-zinc-800 dark:text-zinc-200">Langkah 4</label>
                                            <input
                                                v-model="form.settings.tree_step4_label"
                                                type="text"
                                                placeholder="Label 4"
                                                class="w-full rounded-lg border border-zinc-300 px-3 py-1.5 text-xs font-bold text-zinc-900 dark:border-zinc-600 dark:bg-zinc-700 dark:text-white"
                                            />
                                            <textarea
                                                v-model="form.settings.tree_step4_desc"
                                                rows="2"
                                                placeholder="Deskripsi langkah 4..."
                                                class="w-full rounded-lg border border-zinc-300 p-2 text-xs text-zinc-700 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-200"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Sub-bagian C: Node Silsilah Utama -->
                                <div class="rounded-2xl border border-zinc-200 bg-zinc-50/60 p-4.5 space-y-4 dark:border-zinc-800 dark:bg-zinc-800/40">
                                    <h4 class="text-xs font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300">3. Node Tokoh Utama Silsilah (Pratinjau Beranda)</h4>
                                    
                                    <!-- Gen 1 Akar -->
                                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-3.5 space-y-3 dark:border-emerald-900 dark:bg-emerald-950/20">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-black text-[#1B4D20] dark:text-[#52c25e]">Generasi 1 • Akar</span>
                                            <input
                                                v-model="form.settings.tree_root_badge"
                                                type="text"
                                                placeholder="Badge Generasi"
                                                class="w-36 rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold text-zinc-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                            />
                                        </div>

                                        <!-- Foto Tokoh / Avatar Leluhur -->
                                        <div>
                                            <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Foto Tokoh / Avatar Leluhur (Mendukung Drag & Drop Langsung di Web)</label>
                                            <div class="mt-1.5 flex items-center gap-3">
                                                <div v-if="form.settings.tree_root_photo" class="relative h-11 w-11 shrink-0 overflow-hidden rounded-full border-2 border-amber-300 ring-2 ring-[#F5B800] shadow-sm">
                                                    <img :src="form.settings.tree_root_photo" class="h-full w-full object-cover" />
                                                </div>
                                                <div v-else class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[#1B4D20] ring-2 ring-emerald-300 dark:bg-emerald-950 dark:text-emerald-300">
                                                    <Crown class="h-5 w-5" />
                                                </div>
                                                <input
                                                    v-model="form.settings.tree_root_photo"
                                                    type="text"
                                                    placeholder="URL Foto atau upload berkas foto..."
                                                    class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <label class="inline-flex cursor-pointer shrink-0 items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-100 px-3.5 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                                    <Upload class="h-3.5 w-3.5" />
                                                    <span v-if="isUploading === 'tree_root_photo'">...</span>
                                                    <span v-else>Upload Foto</span>
                                                    <input
                                                        type="file"
                                                        accept="image/*"
                                                        class="hidden"
                                                        :disabled="isUploading !== null"
                                                        @change="(e) => uploadFile(e, 'tree_root_photo')"
                                                    />
                                                </label>
                                            </div>
                                        </div>

                                        <div class="grid gap-3 sm:grid-cols-3">
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Nama Tokoh</label>
                                                <input
                                                    v-model="form.settings.tree_root_name"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Gelar / Alias</label>
                                                <input
                                                    v-model="form.settings.tree_root_alias"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Pasangan</label>
                                                <input
                                                    v-model="form.settings.tree_root_spouse"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gen 2 Anak -->
                                    <div class="rounded-xl border border-zinc-200 bg-white p-3.5 space-y-3 dark:border-zinc-700 dark:bg-zinc-800">
                                        <span class="text-xs font-black text-zinc-900 dark:text-white">Generasi 2 (3 Anak)</span>
                                        <div class="grid gap-3 sm:grid-cols-3">
                                            <div class="rounded-lg border border-zinc-100 bg-zinc-50 p-2.5 space-y-1 dark:border-zinc-700 dark:bg-zinc-900/50">
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Anak 1 (Nama & Alias)</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c1_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen2_c1_alias"
                                                    type="text"
                                                    placeholder="Gelar"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                            <div class="rounded-lg border border-zinc-100 bg-zinc-50 p-2.5 space-y-1 dark:border-zinc-700 dark:bg-zinc-900/50">
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Anak 2 (Nama & Alias)</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c2_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen2_c2_alias"
                                                    type="text"
                                                    placeholder="Gelar"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                            <div class="rounded-lg border border-zinc-100 bg-zinc-50 p-2.5 space-y-1 dark:border-zinc-700 dark:bg-zinc-900/50">
                                                <label class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400">Anak 3 (Nama & Alias)</label>
                                                <input
                                                    v-model="form.settings.tree_gen2_c3_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen2_c3_alias"
                                                    type="text"
                                                    placeholder="Gelar"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gen 3 Cucu -->
                                    <div class="rounded-xl border border-zinc-200 bg-white p-3.5 space-y-3 dark:border-zinc-700 dark:bg-zinc-800">
                                        <span class="text-xs font-black text-zinc-900 dark:text-white">Generasi 3 (4 Cucu)</span>
                                        <div class="grid gap-3 sm:grid-cols-4">
                                            <div class="rounded-lg border border-zinc-100 bg-zinc-50 p-2 space-y-1 dark:border-zinc-700 dark:bg-zinc-900/50">
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 1</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c1_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c1_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                            <div class="rounded-lg border border-zinc-100 bg-zinc-50 p-2 space-y-1 dark:border-zinc-700 dark:bg-zinc-900/50">
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 2</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c2_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c2_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                            <div class="rounded-lg border border-zinc-100 bg-zinc-50 p-2 space-y-1 dark:border-zinc-700 dark:bg-zinc-900/50">
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 3</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c3_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c3_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                            <div class="rounded-lg border border-zinc-100 bg-zinc-50 p-2 space-y-1 dark:border-zinc-700 dark:bg-zinc-900/50">
                                                <label class="block text-[9px] font-bold text-zinc-500">Cucu 4</label>
                                                <input
                                                    v-model="form.settings.tree_gen3_c4_name"
                                                    type="text"
                                                    placeholder="Nama"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="form.settings.tree_gen3_c4_alias"
                                                    type="text"
                                                    placeholder="Alias"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 8: General -->
                            <div v-else-if="activeTab === 'general'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Identitas & Logo Situs</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Nama Situs Resmi</label>
                                        <input
                                            v-model="form.settings.site_name"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Tagline Resmi</label>
                                        <input
                                            v-model="form.settings.site_tagline"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Slogan Kasepuhan (Bahasa Sunda)</label>
                                        <input
                                            v-model="form.settings.site_slogan"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">URL Gambar Logo KWS</label>
                                        <div class="mt-1.5 flex items-center gap-2">
                                            <input
                                                v-model="form.settings.site_logo_url"
                                                type="text"
                                                class="w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-2xl border border-zinc-200 bg-white px-4 py-2.5 text-xs font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                                <Upload class="h-4 w-4" />
                                                <span>Upload</span>
                                                <input
                                                    type="file"
                                                    accept="image/*"
                                                    class="hidden"
                                                    @change="(e) => uploadFile(e, 'site_logo_url')"
                                                />
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 7: Dalem Sawidak -->
                            <div v-else-if="activeTab === 'dalem'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Kutipan Dalem Sawidak</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Kutipan Bahasa Sunda</label>
                                        <textarea
                                            v-model="form.settings.dalem_quote_sunda"
                                            rows="2"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 p-3.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="mb-1.5 block text-xs font-bold text-zinc-700 dark:text-zinc-300">Terjemahan Bahasa Indonesia (TipTap)</label>
                                        <TipTapRichEditor
                                            v-model="form.settings.dalem_quote_indo"
                                            placeholder="Tulis terjemahan..."
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Nama Tokoh Karuhun</label>
                                        <input
                                            v-model="form.settings.dalem_figure_name"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Gelar Tokoh / Jabatan</label>
                                        <input
                                            v-model="form.settings.dalem_figure_title"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 8: Contact -->
                            <div v-else-if="activeTab === 'contact'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Kontak & Sekretariat</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Alamat Bale Kasepuhan</label>
                                        <textarea
                                            v-model="form.settings.contact_address"
                                            rows="2"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 p-3.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">WhatsApp Resmi</label>
                                        <input
                                            v-model="form.settings.contact_whatsapp"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Email Resmi</label>
                                        <input
                                            v-model="form.settings.contact_email"
                                            type="email"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Jam Layanan</label>
                                        <input
                                            v-model="form.settings.contact_working_hours"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 9: Social -->
                            <div v-else-if="activeTab === 'social'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Media Sosial Paguyuban</h3>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Instagram</label>
                                        <input
                                            v-model="form.settings.social_instagram"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">YouTube</label>
                                        <input
                                            v-model="form.settings.social_youtube"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Facebook</label>
                                        <input
                                            v-model="form.settings.social_facebook"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 10: Footer -->
                            <div v-else-if="activeTab === 'footer'" class="space-y-5">
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">Footer & Hak Cipta</h3>
                                <div class="space-y-4">
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Brand Footer</label>
                                            <input
                                                v-model="form.settings.footer_brand_title"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="mb-1.5 block text-xs font-bold text-zinc-700 dark:text-zinc-300">Deskripsi Lembaga di Bagian Footer (TipTap)</label>
                                            <TipTapRichEditor
                                                v-model="form.settings.footer_description"
                                                placeholder="Tuliskan deskripsi lembaga di footer..."
                                            />
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-zinc-200 bg-zinc-50/50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40">
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]">Kolom Navigasi Cepat</h4>
                                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <div class="sm:col-span-2">
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Kolom</label>
                                                <input
                                                    v-model="form.settings.footer_nav_title"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Link Beranda</label>
                                                <input
                                                    v-model="form.settings.footer_nav_home_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Link Tentang Kami</label>
                                                <input
                                                    v-model="form.settings.footer_nav_about_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Link Galeri</label>
                                                <input
                                                    v-model="form.settings.footer_nav_gallery_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Link FAQ</label>
                                                <input
                                                    v-model="form.settings.footer_nav_faq_label"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-zinc-200 bg-zinc-50/50 p-4 dark:border-zinc-800 dark:bg-zinc-800/40">
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]">Kolom Hubungi Kami</h4>
                                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <div class="sm:col-span-2">
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Judul Kolom</label>
                                                <input
                                                    v-model="form.settings.footer_contact_title"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Telepon</label>
                                                <input
                                                    v-model="form.settings.footer_phone"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Surel Resmi</label>
                                                <input
                                                    v-model="form.settings.footer_email"
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Alamat</label>
                                                <textarea
                                                    v-model="form.settings.footer_address"
                                                    rows="2"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Teks Hak Cipta (Footer Copyright)</label>
                                        <input
                                            v-model="form.settings.footer_copyright"
                                            type="text"
                                            class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        />
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Teks Kebijakan Privasi</label>
                                            <input
                                                v-model="form.settings.footer_privacy_label"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">Teks Ketentuan Layanan</label>
                                            <input
                                                v-model="form.settings.footer_terms_label"
                                                type="text"
                                                class="mt-1.5 w-full rounded-2xl border border-zinc-300 bg-zinc-50 px-4 py-2.5 text-sm font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Action -->
                            <div class="mt-8 flex justify-end border-t border-zinc-100 pt-5 dark:border-zinc-800">
                                <button
                                    type="button"
                                    :disabled="form.processing"
                                    class="inline-flex items-center gap-2 rounded-2xl bg-[#1B4D20] px-6 py-3 text-xs font-black text-white shadow-xs transition hover:bg-[#123616] active:scale-98 disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950"
                                    @click="submit"
                                >
                                    <RefreshCw
                                        v-if="form.processing"
                                        class="h-4 w-4 animate-spin"
                                    />
                                    <Save v-else class="h-4 w-4" />
                                    <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Semua Konfigurasi' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Global Admin Footer -->
            <AdminFooter />
        </div>
    </div>
</template>
