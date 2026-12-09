<script setup lang="ts">
import AdminFooter from '@/Components/AdminFooter.vue';
import AdminNavbar from '@/Components/AdminNavbar.vue';
import AdminSidebar from '@/Components/AdminSidebar.vue';
import IconPicker from '@/Components/IconPicker.vue';
import TipTapRichEditor from '@/Components/TipTapRichEditor.vue';
import {
    DEFAULT_ORG_BADGE,
    DEFAULT_ORG_DESC,
    DEFAULT_ORG_KORWIL_ITEMS,
    DEFAULT_ORG_KORWIL_LIST_TITLE,
    DEFAULT_ORG_PROVISIONS,
    DEFAULT_ORG_PROVISIONS_TITLE,
    DEFAULT_ORG_PUSAT,
    DEFAULT_ORG_PUSAT_ITEMS,
    DEFAULT_ORG_PUSAT_LIST_TITLE,
    DEFAULT_ORG_PUSAT_SUBTITLE,
    DEFAULT_ORG_PUSAT_TITLE,
    DEFAULT_ORG_PUSER,
    DEFAULT_ORG_PUSER_SUBTITLE,
    DEFAULT_ORG_PUSER_TITLE,
    DEFAULT_ORG_TITLE,
    type OrgArticleItem,
    type OrgOfficerItem,
    type OrgProvisionItem,
    parseOrgArticlesJson,
    parseOrgOfficersJson,
    parseOrgProvisionsJson,
} from '@/data/aboutOrgDefaults';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { onClickOutside } from '@vueuse/core';
import {
    Award,
    BookOpen,
    Building2,
    Check,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    Compass,
    Crown,
    ExternalLink,
    Eye,
    Flame,
    Globe,
    HelpCircle,
    History,
    Home,
    Image as ImageIcon,
    Landmark,
    Laptop,
    Layers,
    LayoutTemplate,
    Library,
    Lock,
    Maximize2,
    MessageCircle,
    Phone,
    Pin,
    Plus,
    RefreshCw,
    RotateCcw,
    Save,
    Scroll,
    Settings,
    Share2,
    ShieldCheck,
    Sliders,
    Smartphone,
    Sparkles,
    Star,
    Tablet,
    Trash2,
    TreeDeciduous,
    Undo2,
    Upload,
    Users,
    Video,
    X,
} from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps<{
    settings: Record<string, any>;
}>();

const isMobileSidebarOpen = ref(false);

// Device Viewport for Live Preview: 'desktop' | 'tablet' | 'mobile'
const activeViewport = ref<'desktop' | 'tablet' | 'mobile'>('desktop');

// ==========================================
// INTERACTIVE RESIZABLE SPLIT PANE & WINDOW CHASSIS
// ==========================================
const DEFAULT_SIDEBAR_WIDTH = 400;
const MIN_SIDEBAR_WIDTH = 280;
const MAX_SIDEBAR_WIDTH = 750;

const savedSidebarWidth =
    typeof window !== 'undefined'
        ? Number(localStorage.getItem('kws_cms_sidebar_width')) ||
          DEFAULT_SIDEBAR_WIDTH
        : DEFAULT_SIDEBAR_WIDTH;

const sidebarWidth = ref<number>(savedSidebarWidth);
const isSidebarCollapsed = ref<boolean>(false);
const isSplitterDragging = ref<boolean>(false);

// Window Chassis freeform width inside the preview canvas: '100%' | number in pixels
const previewWindowWidth = ref<number | '100%'>('100%');
const isWindowChassisDragging = ref<boolean>(false);
const activeDragHandle = ref<'left' | 'right' | null>(null);

const previewChassisRef = ref<HTMLDivElement | null>(null);
const previewContainerRef = ref<HTMLDivElement | null>(null);

const isAnyDragging = computed(
    () => isSplitterDragging.value || isWindowChassisDragging.value,
);

const currentDimensionLabel = computed(() => {
    if (activeViewport.value === 'mobile') return 'iPhone (390px)';
    if (activeViewport.value === 'tablet') return 'iPad (768px)';
    if (previewWindowWidth.value === '100%') return 'Desktop 100%';
    return `Kustom (${previewWindowWidth.value}px)`;
});

function startSplitterDrag(e: MouseEvent) {
    if (isSidebarCollapsed.value) {
        isSidebarCollapsed.value = false;
    }
    isSplitterDragging.value = true;
    const startX = e.clientX;
    const startWidth = sidebarWidth.value;

    function onMouseMove(moveEvent: MouseEvent) {
        const deltaX = moveEvent.clientX - startX;
        let newWidth = startWidth + deltaX;
        if (newWidth < MIN_SIDEBAR_WIDTH) newWidth = MIN_SIDEBAR_WIDTH;
        if (newWidth > MAX_SIDEBAR_WIDTH) newWidth = MAX_SIDEBAR_WIDTH;
        sidebarWidth.value = newWidth;
    }

    function onMouseUp() {
        isSplitterDragging.value = false;
        if (typeof window !== 'undefined') {
            localStorage.setItem(
                'kws_cms_sidebar_width',
                String(sidebarWidth.value),
            );
        }
        window.removeEventListener('mousemove', onMouseMove);
        window.removeEventListener('mouseup', onMouseUp);
    }

    window.addEventListener('mousemove', onMouseMove);
    window.addEventListener('mouseup', onMouseUp);
}

function toggleSidebarCollapse() {
    isSidebarCollapsed.value = !isSidebarCollapsed.value;
}

function resetSidebarWidth() {
    sidebarWidth.value = DEFAULT_SIDEBAR_WIDTH;
    isSidebarCollapsed.value = false;
    if (typeof window !== 'undefined') {
        localStorage.setItem(
            'kws_cms_sidebar_width',
            String(DEFAULT_SIDEBAR_WIDTH),
        );
    }
}

function startWindowResize(e: MouseEvent, handle: 'left' | 'right') {
    e.preventDefault();
    e.stopPropagation();
    isWindowChassisDragging.value = true;
    activeDragHandle.value = handle;

    const startX = e.clientX;
    const currentWidth =
        previewChassisRef.value?.getBoundingClientRect().width ||
        (typeof previewWindowWidth.value === 'number'
            ? previewWindowWidth.value
            : 1200);
    const containerWidth =
        previewContainerRef.value?.getBoundingClientRect().width || 1400;

    function onMouseMove(moveEvent: MouseEvent) {
        const deltaX = moveEvent.clientX - startX;
        const widthChange = handle === 'right' ? deltaX * 2 : -deltaX * 2;
        let newWidth = Math.round(currentWidth + widthChange);

        if (newWidth < 320) newWidth = 320;
        if (newWidth >= containerWidth - 30) {
            previewWindowWidth.value = '100%';
        } else {
            previewWindowWidth.value = newWidth;
            activeViewport.value = 'desktop';
        }
    }

    function onMouseUp() {
        isWindowChassisDragging.value = false;
        activeDragHandle.value = null;
        window.removeEventListener('mousemove', onMouseMove);
        window.removeEventListener('mouseup', onMouseUp);
    }

    window.addEventListener('mousemove', onMouseMove);
    window.addEventListener('mouseup', onMouseUp);
}

function setViewport(mode: 'desktop' | 'tablet' | 'mobile') {
    activeViewport.value = mode;
    if (mode === 'desktop') {
        previewWindowWidth.value = '100%';
    } else if (mode === 'tablet') {
        previewWindowWidth.value = 768;
    } else if (mode === 'mobile') {
        previewWindowWidth.value = 390;
    }
}

function resetPreviewWindow() {
    activeViewport.value = 'desktop';
    previewWindowWidth.value = '100%';
}

function toggleMaximizeRightWindow() {
    if (isSidebarCollapsed.value) {
        isSidebarCollapsed.value = false;
    } else {
        isSidebarCollapsed.value = true;
        previewWindowWidth.value = '100%';
    }
}

// Current Page being previewed in the iframe
const activePreviewPage = ref<string>('/');
const previewReloadKey = ref(1);
const iframeRef = ref<HTMLIFrameElement | null>(null);

const page = usePage();
const cmsPreviewToken = computed(
    () => (page.props.auth as any)?.cmsPreviewToken || '',
);

const previewQueryString = computed(() => {
    return cmsPreviewToken.value
        ? `kws_sec=${cmsPreviewToken.value}`
        : 'live_customizer=1';
});

// Page Switcher Dropdown Configuration & State (Replacing Native Select & Windows Emojis)
interface PreviewPageOption {
    value: string;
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
    {
        value: '/kebijakan-privasi',
        title: 'Kebijakan Privasi',
        label: 'Kebijakan Privasi',
        badge: 'Legal',
        description: 'Komitmen perlindungan data wargi',
        icon: ShieldCheck,
    },
    {
        value: '/ketentuan-layanan',
        title: 'Ketentuan Layanan',
        label: 'Ketentuan Layanan',
        badge: 'Legal',
        description: 'Pedoman kode etik & tata tertib wargi',
        icon: Scroll,
    },
    {
        value: 'global',
        title: 'Pengaturan Global',
        label: 'Pengaturan Global',
        badge: 'Sistem',
        description: 'Identitas, logo, kontak & footer',
        icon: Settings,
    },
];

const selectedPreviewPage = computed(() => {
    if (activeCmsTab.value === 'global') {
        return (
            previewPages.find((p) => p.value === 'global') || previewPages[0]
        );
    }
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

function selectPreviewPage(val: string) {
    if (val === 'global') {
        activeCmsTab.value = 'global';
        if (
            !['general', 'contact', 'social', 'footer'].includes(
                activeAccordion.value || '',
            )
        ) {
            activeAccordion.value = 'general';
        }
        isPageDropdownOpen.value = false;
        return;
    }
    activePreviewPage.value = val;
    iframeSrc.value = `${val}?${previewQueryString.value}&preview_v=${previewReloadKey.value}`;
    isPageDropdownOpen.value = false;
    if (val === '/tentang-kami') {
        activeCmsTab.value = 'about';
        if (
            !activeAccordion.value ||
            !activeAccordion.value.startsWith('about_')
        ) {
            activeAccordion.value = 'about_hero';
        }
    } else if (val === '/galeri') {
        activeCmsTab.value = 'gallery';
        if (
            !activeAccordion.value ||
            !activeAccordion.value.startsWith('gallery_')
        ) {
            activeAccordion.value = 'gallery_hero';
        }
    } else if (val === '/') {
        activeCmsTab.value = 'landing';
        if (
            !activeAccordion.value ||
            activeAccordion.value.startsWith('about_') ||
            activeAccordion.value.startsWith('gallery_')
        ) {
            activeAccordion.value = 'hero';
        }
    } else if (val === '/faq') {
        activeCmsTab.value = 'faq';
        if (
            !activeAccordion.value ||
            !activeAccordion.value.startsWith('faq_')
        ) {
            activeAccordion.value = 'faq_hero';
        }
    }
}

// Active Tab / Page Category in Customizer Inspector: 'landing' | 'about' | 'gallery' | 'faq' | 'global'
const activeCmsTab = ref<'landing' | 'about' | 'gallery' | 'faq' | 'global'>(
    'landing',
);

// Array Management Helpers for Halaman Tentang Kami
function addTimelineItem() {
    form.settings.about_history_timeline.push({
        year: 'Tahun Baru',
        era: 'Era Sukapura',
        title: 'Peristiwa Bersejarah Baru',
        desc: 'Tuliskan deskripsi peristiwa bersejarah...',
    });
}

function removeTimelineItem(index: number | string) {
    if (form.settings.about_history_timeline.length <= 1) {
        alert('Minimal harus ada satu catatan linimasa sejarah.');
        return;
    }
    form.settings.about_history_timeline.splice(Number(index), 1);
}

function addHeritageSite() {
    form.settings.about_karuhun_sites.push({
        name: 'Nama Situs Baru',
        subtitle: 'Situs Bersejarah Karuhun',
        location: 'Tasikmalaya, Jawa Barat',
        desc: 'Tuliskan deskripsi cagar budaya atau makam...',
    });
}

function removeHeritageSite(index: number | string) {
    if (form.settings.about_karuhun_sites.length <= 1) {
        alert('Minimal harus ada satu situs cagar budaya.');
        return;
    }
    form.settings.about_karuhun_sites.splice(Number(index), 1);
}

function addPhilosophyItem() {
    form.settings.about_cultural_values.push({
        title: 'Falsafah Baru',
        tagline: 'Slogan / Ungkapan',
        desc: 'Penjabaran falsafah hidup...',
    });
}

function removePhilosophyItem(index: number | string) {
    if (form.settings.about_cultural_values.length <= 1) {
        alert('Minimal harus ada satu falsafah.');
        return;
    }
    form.settings.about_cultural_values.splice(Number(index), 1);
}

function addProgramItem() {
    form.settings.about_programs.push({
        title: 'Program Kerja Baru',
        desc: 'Deskripsi kegiatan nyata paguyuban...',
    });
}

function removeProgramItem(index: number | string) {
    if (form.settings.about_programs.length <= 1) {
        alert('Minimal harus ada satu program kerja.');
        return;
    }
    form.settings.about_programs.splice(Number(index), 1);
}

// Organization Structure Management Helpers (Puser, Pusat, Korwil, Provisions)
const orgLeaderSections: Array<{
    key: 'about_org_puser' | 'about_org_pusat';
    titleKey: 'about_org_puser_title' | 'about_org_pusat_title';
    subtitleKey: 'about_org_puser_subtitle' | 'about_org_pusat_subtitle';
    label: string;
    defaultRole: string;
}> = [
    {
        key: 'about_org_puser',
        titleKey: 'about_org_puser_title',
        subtitleKey: 'about_org_puser_subtitle',
        label: 'Pimpinan Utama Tingkat Puser',
        defaultRole: 'Pengurus Puser',
    },
    {
        key: 'about_org_pusat',
        titleKey: 'about_org_pusat_title',
        subtitleKey: 'about_org_pusat_subtitle',
        label: 'Pimpinan Cabang Pusat (Terpisah)',
        defaultRole: 'Pengurus Pusat',
    },
];

const orgArticleSections: Array<{
    key: 'about_org_pusat_items' | 'about_org_korwil_items';
    titleKey: 'about_org_pusat_list_title' | 'about_org_korwil_list_title';
    label: string;
}> = [
    {
        key: 'about_org_pusat_items',
        titleKey: 'about_org_pusat_list_title',
        label: 'AD Pasal 9 · Di Tingkat Pusat',
    },
    {
        key: 'about_org_korwil_items',
        titleKey: 'about_org_korwil_list_title',
        label: 'AD Pasal 9 · Di Tingkat Korwil',
    },
];

function addOrgOfficer(
    listKey: 'about_org_puser' | 'about_org_pusat',
    defaultRole: string,
) {
    (form.settings[listKey] as OrgOfficerItem[]).push({
        id: `${listKey}-${Date.now()}`,
        role: defaultRole,
        name: '[Nama Lengkap]',
        period: '[Tahun Jabatan]',
        bio: '[Bio singkat pengurus akan ditampilkan di sini.]',
        photo: '',
        is_highlight: false,
        detail_bio: '[Profil lengkap pengurus akan ditampilkan di sini.]',
        duties: '[Tugas dan wewenang pokok jabatan ini.]',
        origin: '',
        contact: '',
    });
}

function removeOrgOfficer(
    listKey: 'about_org_puser' | 'about_org_pusat',
    index: number | string,
) {
    const list = form.settings[listKey] as OrgOfficerItem[];
    if (list.length <= 1) {
        alert('Minimal harus ada satu pengurus pada kelompok ini.');
        return;
    }
    list.splice(Number(index), 1);
}

async function uploadCmsImageFile(
    file: File,
    uploadKey: string,
    fallbackError: string,
): Promise<string | null> {
    const formData = new FormData();
    formData.append('file', file);

    isUploading.value = uploadKey;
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
            return String(data.url);
        }
        uploadError.value = data.message || fallbackError;
        return null;
    } catch {
        uploadError.value = fallbackError;
        return null;
    } finally {
        isUploading.value = null;
    }
}

function notifyUploadSuccess(filename: string) {
    syncPreview();
    toastMessage.value = `Foto "${filename}" berhasil diunggah!`;
    showSuccessToast.value = true;
    setTimeout(() => {
        showSuccessToast.value = false;
    }, 3500);
}

async function handleCmsPhotoUpload(
    event: Event,
    uploadKey: string,
    fallbackError: string,
    applyPhoto: (uploadedUrl: string) => void,
) {
    const input = event.target as HTMLInputElement;
    if (!input.files || input.files.length === 0) return;
    const file = input.files[0];

    const uploadedUrl = await uploadCmsImageFile(
        file,
        uploadKey,
        fallbackError,
    );
    if (uploadedUrl) {
        applyPhoto(uploadedUrl);
        notifyUploadSuccess(file.name);
    }
    input.value = '';
}

async function uploadOrgOfficerPhoto(
    event: Event,
    listKey: 'about_org_puser' | 'about_org_pusat',
    index: number | string,
) {
    await handleCmsPhotoUpload(
        event,
        `${listKey}_${index}`,
        'Gagal mengunggah foto pengurus.',
        (uploadedUrl) => {
            const list = form.settings[listKey] as OrgOfficerItem[];
            if (list[Number(index)]) {
                list[Number(index)].photo = uploadedUrl;
            }
        },
    );
}

async function uploadOrgArticlePhoto(
    event: Event,
    listKey: 'about_org_pusat_items' | 'about_org_korwil_items',
    index: number | string,
) {
    await handleCmsPhotoUpload(
        event,
        `${listKey}_${index}`,
        'Gagal mengunggah foto butir struktur.',
        (uploadedUrl) => {
            const list = form.settings[listKey] as OrgArticleItem[];
            if (list[Number(index)]) {
                list[Number(index)].photo = uploadedUrl;
            }
        },
    );
}

function addOrgArticleItem(
    listKey: 'about_org_pusat_items' | 'about_org_korwil_items',
) {
    (form.settings[listKey] as OrgArticleItem[]).push({
        role: 'Jabatan / Bidang Baru',
        note: 'Keterangan susunan sesuai AD/ART',
        holder: '[Nama Pejabat / Keterangan]',
        photo: '',
        authority:
            'Uraian peran, kedudukan, dan tugas pokok unit ini sesuai AD Pasal 9.',
        term: 'Masa bakti mengikuti periode kepengurusan.',
        members: [],
    });
}

function removeOrgArticleItem(
    listKey: 'about_org_pusat_items' | 'about_org_korwil_items',
    index: number | string,
) {
    const list = form.settings[listKey] as OrgArticleItem[];
    if (list.length <= 1) {
        alert('Minimal harus ada satu butir struktur.');
        return;
    }
    list.splice(Number(index), 1);
}

function addOrgArticleMember(
    listKey: 'about_org_pusat_items' | 'about_org_korwil_items',
    itemIndex: number | string,
) {
    const list = form.settings[listKey] as OrgArticleItem[];
    const item = list[Number(itemIndex)];
    if (!item) return;
    if (!Array.isArray(item.members)) {
        item.members = [];
    }
    item.members.push({
        id: `${listKey}-${itemIndex}-member-${Date.now()}`,
        role: item.role,
        name: '[Nama Lengkap Personil]',
        period: '[Tahun Jabatan]',
        bio: '[Keterangan tugas / profil singkat]',
        photo: '',
        origin: '',
        contact: '',
    });
}

function removeOrgArticleMember(
    listKey: 'about_org_pusat_items' | 'about_org_korwil_items',
    itemIndex: number | string,
    memberIndex: number | string,
) {
    const list = form.settings[listKey] as OrgArticleItem[];
    const item = list[Number(itemIndex)];
    if (!item || !Array.isArray(item.members)) return;
    item.members.splice(Number(memberIndex), 1);
}

async function uploadOrgArticleMemberPhoto(
    event: Event,
    listKey: 'about_org_pusat_items' | 'about_org_korwil_items',
    itemIndex: number | string,
    memberIndex: number | string,
) {
    await handleCmsPhotoUpload(
        event,
        `${listKey}_${itemIndex}_member_${memberIndex}`,
        'Gagal mengunggah foto personil.',
        (uploadedUrl) => {
            const list = form.settings[listKey] as OrgArticleItem[];
            const item = list[Number(itemIndex)];
            if (item?.members?.[Number(memberIndex)]) {
                item.members[Number(memberIndex)].photo = uploadedUrl;
            }
        },
    );
}

function addOrgProvision() {
    const nextIdx =
        (form.settings.about_org_provisions as OrgProvisionItem[]).length + 1;
    (form.settings.about_org_provisions as OrgProvisionItem[]).push({
        title: `Ketentuan ${nextIdx}`,
        text: 'Ketentuan pengisian jabatan...',
        basis: `Ketentuan AD Pasal 9 · Butir ${nextIdx}`,
        detail: 'Penjelasan mekanisme pelaksanaan ketentuan ini.',
    });
}

function removeOrgProvision(index: number | string) {
    const list = form.settings.about_org_provisions as OrgProvisionItem[];
    if (list.length <= 1) {
        alert('Minimal harus ada satu butir ketentuan.');
        return;
    }
    list.splice(Number(index), 1);
}

interface TreeSidebarMemberMeta {
    prefix:
        | 'tree_gen2_c1'
        | 'tree_gen2_c2'
        | 'tree_gen2_c3'
        | 'tree_gen3_c1'
        | 'tree_gen3_c2'
        | 'tree_gen3_c3'
        | 'tree_gen3_c4';
    label: string;
    aliasLabel: string;
    photoPlaceholder: string;
}

const treeGen2Fields: TreeSidebarMemberMeta[] = [
    {
        prefix: 'tree_gen2_c1',
        label: 'Nama Anak 1',
        aliasLabel: 'Gelar / Alias 1',
        photoPlaceholder: 'Foto Anak 1 (URL)...',
    },
    {
        prefix: 'tree_gen2_c2',
        label: 'Nama Anak 2',
        aliasLabel: 'Gelar / Alias 2',
        photoPlaceholder: 'Foto Anak 2 (URL)...',
    },
    {
        prefix: 'tree_gen2_c3',
        label: 'Nama Anak 3',
        aliasLabel: 'Gelar / Alias 3',
        photoPlaceholder: 'Foto Anak 3 (URL)...',
    },
];

const treeGen3Fields: TreeSidebarMemberMeta[] = [
    {
        prefix: 'tree_gen3_c1',
        label: 'Cucu 1',
        aliasLabel: 'Alias',
        photoPlaceholder: 'Foto Cucu 1 (URL)...',
    },
    {
        prefix: 'tree_gen3_c2',
        label: 'Cucu 2',
        aliasLabel: 'Alias',
        photoPlaceholder: 'Foto Cucu 2 (URL)...',
    },
    {
        prefix: 'tree_gen3_c3',
        label: 'Cucu 3',
        aliasLabel: 'Alias',
        photoPlaceholder: 'Foto Cucu 3 (URL)...',
    },
    {
        prefix: 'tree_gen3_c4',
        label: 'Cucu 4',
        aliasLabel: 'Alias',
        photoPlaceholder: 'Foto Cucu 4 (URL)...',
    },
];

function getTreeSettingVal(key: string): any {
    return (form.settings as Record<string, any>)[key] ?? '';
}

function setTreeSettingVal(key: string, val: any) {
    (form.settings as Record<string, any>)[key] = val;
}

function addCustomTreeNode() {
    const list = form.settings.tree_custom_nodes as Array<Record<string, any>>;
    list.push({
        id: `custom_${Date.now()}`,
        name: 'Anggota Baru',
        alias: 'Keturunan Tambahan',
        gender: 'male',
        generation: 3,
        photo: '',
        spouse: '',
        parentId: 1,
        notes: '',
        x: 550,
        y: 680,
        width: 170,
        height: 160,
        isCustom: true,
    });
}

function removeCustomTreeNode(index: number | string) {
    const list = form.settings.tree_custom_nodes as Array<Record<string, any>>;
    const idx = Number(index);
    const removed = list[idx];
    if (!removed) return;
    list.splice(idx, 1);

    // Alihkan anak-anak dari node yang dihapus ke induk node ini
    const fallbackParent = removed.parentId ?? 1;
    list.forEach((n) => {
        if (String(n.parentId) === String(removed.id)) {
            n.parentId = fallbackParent;
        }
    });

    const positions = form.settings.tree_node_positions as Record<string, any>;
    if (
        positions &&
        Object.prototype.hasOwnProperty.call(positions, String(removed.id))
    ) {
        delete positions[String(removed.id)];
    }
}

async function uploadCustomTreePhoto(event: Event, index: number | string) {
    await handleCmsPhotoUpload(
        event,
        `tree_custom_${index}_photo`,
        'Gagal mengunggah foto anggota tambahan.',
        (uploadedUrl) => {
            const list = form.settings.tree_custom_nodes as Array<
                Record<string, any>
            >;
            if (list[Number(index)]) {
                list[Number(index)].photo = uploadedUrl;
            }
        },
    );
}

function resetCustomTreePositions() {
    form.settings.tree_node_positions = {};
}

const hasSavedTreePositions = computed(() => {
    const pos = form.settings.tree_node_positions as
        Record<string, any> | undefined;
    return Boolean(pos && Object.keys(pos).length > 0);
});

function uploadTreePhoto(event: Event, key: string) {
    uploadFile(event, key as keyof typeof form.settings);
}

// Active Accordion Group in Inspector
const activeAccordion = ref<string>('hero_video');
const isUploading = ref<string | null>(null);
const uploadError = ref('');

const showSuccessToast = ref(false);
const toastMessage = ref('Seluruh konfigurasi web builder berhasil disimpan!');

// Main Form State with Comprehensive Dynamic Fields
const form = useForm({
    settings: {
        // 1. Hero Video Background & Visuals
        hero_video_url: props.settings.hero_video_url || '/videos/hero-bg.mp4',
        hero_video_poster:
            props.settings.hero_video_poster || '/videos/hero-poster.jpg',
        hero_overlay_opacity: props.settings.hero_overlay_opacity || '75',

        // 2. Grand Hero Headline & Badge
        hero_badge:
            props.settings.hero_badge || 'KUMPULAN WARGI SUKAPURA (1920)',
        hero_title:
            props.settings.hero_title ||
            'Jelajahi Sejarah dan Silsilah Sukapura',
        hero_title_accent: props.settings.hero_title_accent || '',
        hero_description:
            props.settings.hero_description ||
            'Dokumentasi Digital Sejarah Sukapura dan Silsilah Keturunan Bupati Sukapura. Mempersatukan garis keturunan Sukapura yang dihimpun oleh Kumpulan Wargi Sukapura.',

        // 3. Quick Access Buttons
        hero_quick_access_label:
            props.settings.hero_quick_access_label || 'Akses Cepat',
        hero_btn1_text: props.settings.hero_btn1_text || 'Pohon Silsilah',
        hero_btn1_url: props.settings.hero_btn1_url || '#pohon-keluarga',
        hero_btn2_text: props.settings.hero_btn2_text || 'Cari Anggota',
        hero_btn3_text: props.settings.hero_btn3_text || 'Tanya Admin',
        hero_btn4_text: props.settings.hero_btn4_text || 'Tentang KWS',
        hero_btn4_url: props.settings.hero_btn4_url || '/tentang-kami',

        // 4. Star Rating & Experience Card (Right Column)
        hero_card_stars: props.settings.hero_card_stars || '5',
        hero_card_title:
            props.settings.hero_card_title || 'Kumpulan Wargi Sukapura',
        hero_card_subtitle:
            props.settings.hero_card_subtitle || 'Terdata & Terverifikasi',
        hero_card_desc:
            props.settings.hero_card_desc ||
            'Melestarikan kisah leluhur serta menghubungkan dan mempererat tali silaturahmi antar generasi dalam arsip silsilah terdigitalisasi.',

        // 5. Scroll Indicator
        hero_scroll_text: props.settings.hero_scroll_text || 'SCROLL',

        // 6. 4 Bagan Statistik di Bawah Hero
        stat_verified_wargi: props.settings.stat_verified_wargi || '1.240+',
        stat_members_label:
            props.settings.stat_members_label || 'Anggota Keluarga',
        stat_records_percent: props.settings.stat_records_percent || '100%',
        stat_records_label:
            props.settings.stat_records_label || 'Data Terverifikasi',
        stat_generations_count: props.settings.stat_generations_count || '14',
        stat_generations_label:
            props.settings.stat_generations_label || 'Tingkatan Generasi',
        stat_branches_count: props.settings.stat_branches_count || '1920',
        stat_branches_label:
            props.settings.stat_branches_label || 'Tahun Pendirian Bersejarah',

        // 6b. Pilar & Visi Editorial (Section Merawat Ikatan)
        intro_title:
            props.settings.intro_title || 'Menjaga dan Menguatkan Silaturahmi',
        intro_title_sub: props.settings.intro_title_sub || 'melalui Ikatan',
        intro_title_accent:
            props.settings.intro_title_accent || 'Silsilah Keluarga',
        intro_description:
            props.settings.intro_description ||
            'Kumpulan Wargi Sukapura (K.W.S) adalah satu-satunya organisasi ikatan kekeluargaan bagi seluruh wargi rundayan (keluarga keturunan) Dalem Wirawangsa atau Bupati Sukapura Pertama atau Wiradadaha pertama. Kami tidak hanya mencatat nama tetapi merangkum dan menyatukan sejarah setiap garis keturunan dalam pohon silsilah keluarga besar sukapura.',

        intro_card1_icon: props.settings.intro_card1_icon || 'tree',
        intro_card1_title:
            props.settings.intro_card1_title ||
            'Struktur Silsilah Terorganisir',
        intro_card1_desc:
            props.settings.intro_card1_desc ||
            'Navigasi vertikal mempermudah melihat jalur keturunan setiap anggota keluarga, fitur rinci ini tidak terbuka untuk umum namun hanya bisa dilihat oleh perwakilan keluarga yang terdaftar.',

        intro_card2_icon: props.settings.intro_card2_icon || 'book',
        intro_card2_title:
            props.settings.intro_card2_title || 'Arsip Kisah dan Cerita',
        intro_card2_desc:
            props.settings.intro_card2_desc ||
            'Simpan memori dan kenangan yang indah dari setiap keluarga melalui catatan kisah dan cerita perjuangan keluarga besar sukapura',

        intro_card3_icon: props.settings.intro_card3_icon || 'users',
        intro_card3_title:
            props.settings.intro_card3_title || 'Ruang Silaturahmi Digital',
        intro_card3_desc:
            props.settings.intro_card3_desc ||
            'Memudahkan anggota keluarga terhubung dan saling mengenal antar keluarga dalam satu garis keturunan',

        // 6c. Pohon Silsilah & Panduan Diagram
        tree_badge: props.settings.tree_badge || 'DIAGRAM SILSILAH',
        tree_title: props.settings.tree_title || 'POHON SILSILAH KELUARGA',
        tree_subtitle:
            props.settings.tree_subtitle ||
            'Klik pada salah satu kotak anggota keluarga untuk melihat garis keturunan rinci serta biodata lengkap (Fitur ini tidak tersedia publik namun dapat diakses oleh keluarga yang terdaftar)',
        tree_tab_interactive:
            props.settings.tree_tab_interactive || 'Diagram Interaktif',
        tree_tab_empty: props.settings.tree_tab_empty || 'Status Kosong',
        tree_empty_title:
            props.settings.tree_empty_title ||
            'Belum ada data anggota keluarga yang aktif.',
        tree_empty_subtitle:
            props.settings.tree_empty_subtitle ||
            'Silakan beralih ke tab "Diagram Interaktif" untuk melihat contoh silsilah.',

        tree_guide_title:
            props.settings.tree_guide_title || 'Panduan Membaca Pohon Silsilah',
        tree_step1_label: props.settings.tree_step1_label || 'Arah Vertikal :',
        tree_step1_desc:
            props.settings.tree_step1_desc ||
            'Generasi awal ditempatkan paling atas, garis anak atau keturunan digambarkan dengan panah dibawahnya.',
        tree_step2_label: props.settings.tree_step2_label || 'Kotak Simbol :',
        tree_step2_desc:
            props.settings.tree_step2_desc ||
            'Simbol Orang tua digambarkan dengan Kotak Biru simbol ayah kandung dan Kotak Merah Simbol Ibu kandung.',
        tree_step3_label:
            props.settings.tree_step3_label || 'Garis Keturunan :',
        tree_step3_desc:
            props.settings.tree_step3_desc ||
            'Garis Keturunan langsung dari orang tua kandung digambarkan dengan garis tebal berwarna biru gelap.',
        tree_step4_label: props.settings.tree_step4_label || 'Klik Kartu :',
        tree_step4_desc:
            props.settings.tree_step4_desc ||
            'Klik Kotak pada nama keturunan Inti, kemudian masukan id keanggotaan KWS untuk memperoleh riwayat silsilah.',

        tree_root_badge: props.settings.tree_root_badge || 'Generasi 1 • Akar',
        tree_root_photo: props.settings.tree_root_photo ?? '',
        tree_root_name: props.settings.tree_root_name || 'Mbah Sukapura',
        tree_root_alias:
            props.settings.tree_root_alias ?? 'Generasi Pertama (Pendiri)',
        tree_root_spouse: props.settings.tree_root_spouse ?? 'Ny. Sukapura',
        tree_root_gender: props.settings.tree_root_gender ?? 'male',
        tree_root_notes: props.settings.tree_root_notes ?? '',

        tree_gen2_c1_photo: props.settings.tree_gen2_c1_photo ?? '',
        tree_gen2_c1_name:
            props.settings.tree_gen2_c1_name || 'H. Ahmad Sukapura',
        tree_gen2_c1_alias: props.settings.tree_gen2_c1_alias ?? 'Putra Sulung',
        tree_gen2_c1_spouse:
            props.settings.tree_gen2_c1_spouse ?? 'Hj. Siti Aminah',
        tree_gen2_c1_gender: props.settings.tree_gen2_c1_gender ?? 'male',
        tree_gen2_c1_notes: props.settings.tree_gen2_c1_notes ?? '',

        tree_gen2_c2_photo: props.settings.tree_gen2_c2_photo ?? '',
        tree_gen2_c2_name: props.settings.tree_gen2_c2_name || 'Hj. Fatimah',
        tree_gen2_c2_alias: props.settings.tree_gen2_c2_alias ?? 'Putri Kedua',
        tree_gen2_c2_spouse: props.settings.tree_gen2_c2_spouse ?? 'H. Ridwan',
        tree_gen2_c2_gender: props.settings.tree_gen2_c2_gender ?? 'female',
        tree_gen2_c2_notes: props.settings.tree_gen2_c2_notes ?? '',

        tree_gen2_c3_photo: props.settings.tree_gen2_c3_photo ?? '',
        tree_gen2_c3_name: props.settings.tree_gen2_c3_name || 'Drs. Bambang',
        tree_gen2_c3_alias: props.settings.tree_gen2_c3_alias ?? 'Putra Bungsu',
        tree_gen2_c3_spouse: props.settings.tree_gen2_c3_spouse ?? 'Ratna Dewi',
        tree_gen2_c3_gender: props.settings.tree_gen2_c3_gender ?? 'male',
        tree_gen2_c3_notes: props.settings.tree_gen2_c3_notes ?? '',

        tree_gen3_c1_photo: props.settings.tree_gen3_c1_photo ?? '',
        tree_gen3_c1_name: props.settings.tree_gen3_c1_name || 'Fikri Haikal',
        tree_gen3_c1_alias: props.settings.tree_gen3_c1_alias ?? 'Cucu Pertama',
        tree_gen3_c1_spouse: props.settings.tree_gen3_c1_spouse ?? '',
        tree_gen3_c1_gender: props.settings.tree_gen3_c1_gender ?? 'male',
        tree_gen3_c1_notes: props.settings.tree_gen3_c1_notes ?? '',

        tree_gen3_c2_photo: props.settings.tree_gen3_c2_photo ?? '',
        tree_gen3_c2_name: props.settings.tree_gen3_c2_name || 'Aisyah Putri',
        tree_gen3_c2_alias: props.settings.tree_gen3_c2_alias ?? 'Cucu Kedua',
        tree_gen3_c2_spouse:
            props.settings.tree_gen3_c2_spouse ?? 'Budi Santoso',
        tree_gen3_c2_gender: props.settings.tree_gen3_c2_gender ?? 'female',
        tree_gen3_c2_notes: props.settings.tree_gen3_c2_notes ?? '',

        tree_gen3_c3_photo: props.settings.tree_gen3_c3_photo ?? '',
        tree_gen3_c3_name: props.settings.tree_gen3_c3_name || 'Rizky Ramadhan',
        tree_gen3_c3_alias: props.settings.tree_gen3_c3_alias ?? 'Cucu Ketiga',
        tree_gen3_c3_spouse: props.settings.tree_gen3_c3_spouse ?? '',
        tree_gen3_c3_gender: props.settings.tree_gen3_c3_gender ?? 'male',
        tree_gen3_c3_notes: props.settings.tree_gen3_c3_notes ?? '',

        tree_gen3_c4_photo: props.settings.tree_gen3_c4_photo ?? '',
        tree_gen3_c4_name: props.settings.tree_gen3_c4_name || 'Dimas Kurnia',
        tree_gen3_c4_alias: props.settings.tree_gen3_c4_alias ?? 'Cucu Keempat',
        tree_gen3_c4_spouse: props.settings.tree_gen3_c4_spouse ?? '',
        tree_gen3_c4_gender: props.settings.tree_gen3_c4_gender ?? 'male',
        tree_gen3_c4_notes: props.settings.tree_gen3_c4_notes ?? '',

        tree_custom_nodes: Array.isArray(props.settings.tree_custom_nodes)
            ? JSON.parse(JSON.stringify(props.settings.tree_custom_nodes))
            : ([] as Array<Record<string, any>>),
        tree_node_positions:
            props.settings.tree_node_positions &&
            typeof props.settings.tree_node_positions === 'object' &&
            !Array.isArray(props.settings.tree_node_positions)
                ? JSON.parse(JSON.stringify(props.settings.tree_node_positions))
                : ({} as Record<string, { x: number; y: number }>),

        // 6d. Tanya Jawab (FAQ) & Layanan Anggota
        faq_badge: props.settings.faq_badge || 'Tanya Jawab',
        faq_title:
            props.settings.faq_title || 'Pertanyaan yang Sering Diajukan',
        faq_description:
            props.settings.faq_description ||
            'Temukan jawaban seputar pendaftaran anggota keluarga, penelusuran garis keturunan, dan privasi data silsilah KWS.',
        faq_btn_text:
            props.settings.faq_btn_text ||
            'Lihat Semua 20 Tanya Jawab (FAQ) Lengkap',
        faq_btn_url: props.settings.faq_btn_url || '/faq',

        // 5 Butir FAQ Teratas Beranda
        faq_item_1_q:
            props.settings.faq_item_1_q ||
            'Apa Itu Silsilah Keluarga Besar Sukapura?',
        faq_item_1_a:
            props.settings.faq_item_1_a ||
            'Silsilah keluarga besar sukapura yang dimaksud adalah keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI, yang memiliki silsilah keluarga yang telah diverifikasi oleh Tim yang ditunjuk oleh pengurus Kumpulan Wargi Sukapura atau yang disingkat dengan K.W.S, Tim tersebut bertugas untuk melakukan verifikasi garis silsilah yang dimiliki oleh keluarga sukapura yang belum didaftarkan untuk selanjutnya didata, diverifikasi, dan diarsipkan.',
        faq_item_2_q:
            props.settings.faq_item_2_q ||
            'Bagaimana Organisasi Kumpulan Wargi Sukapura dibentuk?',
        faq_item_2_a:
            props.settings.faq_item_2_a ||
            'Kumpulan organisasi kawargian ini didirikan pada tanggal 1 Juli 1920 di Tasikmalaya atas jasa almarhum Raden Arya Adipati Wiratanuningrat yaitu Bupati Sukupura XIV. Kumpulan Wargi Sukapura yang disingkat K.W.S yang merupakan suatu ikatan kekeluargaan bagi seluruh wargi rundayan Dalem Wirawangsa atau Bupati Sukapura Pertama atau Wiradadaha Pertama dengan tujuan membina, memelihara, dan memupuk kerukunan hidup wargi (keluarga) Sukapura dimanapun berada.',
        faq_item_3_q:
            props.settings.faq_item_3_q ||
            'Siapa Saja Anggota Organisasi Kumpulan Wargi Sukapura?',
        faq_item_3_a:
            props.settings.faq_item_3_a ||
            'Keanggotaan bersifat perorangan yang terdiri dari (1). Keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI (Keanggotaan berdasarkan Nasab) (2). Hasil perkawinan dari keturunan Bupati Sukapura (Keangotaan keluarga berdasarkan pernikahan) (3). Perorangan yang memiliki hubungan kekeluargaan dengan keturunan bupati sukapura (4). Warga Negara Indonesia lainnya yang bersimpati dan berjasa pada Organisasi.',
        faq_item_4_q:
            props.settings.faq_item_4_q ||
            'Mengapa Website Resmi sukapura.id ini dibuat?',
        faq_item_4_a:
            props.settings.faq_item_4_a ||
            'Website ini dibuat sebagai sistem informasi dan digitalisasi kawargian sukapura, website ini merupakan satu-satunya website resmi kumpulan wargi sukapura dengan nama domain sukapura.id, sebagai wadah bagi K.W.S yang merupakan satu satunya Organisasi Kawargian keturunan bupati sukapura I sampai dengan bupati Sukapura XVI.',
        faq_item_5_q:
            props.settings.faq_item_5_q ||
            'Bagaimana mencari anggota keluarga?',
        faq_item_5_a:
            props.settings.faq_item_5_a ||
            'Saat ini pencarian anggota keluarga dapat dilihat pada saat sudah terdaftar sebagai anggota keluarga sukapura, dengan menu yang disediakan setelah login maka terdapat fitur yang memungkinkan anda mencari anggota keluarga yang dicari dengan mengetikan nama pada bagian pencarian.',
        faq_item_6_q:
            props.settings.faq_item_6_q ||
            'Bagaimana Cara agar saya bisa terdaftar dalam pohon keluarga?',
        faq_item_6_a:
            props.settings.faq_item_6_a ||
            'Saat ini anda dapat mendaftar pada website ini untuk selanjutnya dilakukan verifikasi data terlebih dahulu, pihak pengelola website akan segera menghubungi anda untuk memberikan beberapa pertanyaan konfirmasi untuk selanjutnya data akan dikirimkan kepada bagian tim verifikator yang ditunjuk oleh pengurus kumpulan wargi Sukapura.',

        faq_cta_badge: props.settings.faq_cta_badge || 'Layanan Anggota',
        faq_cta_title:
            props.settings.faq_cta_title || 'Tambahkan Anggota Keluarga Anda!',
        faq_cta_desc:
            props.settings.faq_cta_desc ||
            'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.',
        faq_cta_btn1_text:
            props.settings.faq_cta_btn1_text || 'Chat WhatsApp Admin',
        faq_cta_btn1_url: props.settings.faq_cta_btn1_url || '',
        faq_cta_btn1_message:
            props.settings.faq_cta_btn1_message ||
            'Sampurasun / Halo Admin KWS, saya ingin mengajukan penambahan atau verifikasi anggota keluarga baru ke dalam silsilah resmi Kumpulan Wargi Sukapura.',
        faq_cta_btn2_text:
            props.settings.faq_cta_btn2_text || 'Kirim Arsip via Email',
        faq_cta_btn2_url: props.settings.faq_cta_btn2_url || '',
        faq_cta_btn2_subject:
            props.settings.faq_cta_btn2_subject ||
            'Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS',
        faq_cta_btn2_body:
            props.settings.faq_cta_btn2_body ||
            'Halo Pengurus Kumpulan Wargi Sukapura (KWS),\n\nSaya ingin mengajukan arsip dan verifikasi penambahan data anggota keluarga ke dalam diagram silsilah digital.\n\nBerikut informasi ringkas keluarga kami:\n- Nama Lengkap Pemohon:\n- Nama Ayah / Kakek:\n- Jalur Trah / Daerah Asal:\n- No. Kontak / WhatsApp:\n\nMohon petunjuk untuk proses verifikasi dokumen dan piagam selanjutnya.\n\nHatur nuhun / Terima kasih.',
        faq_cta_note:
            props.settings.faq_cta_note ||
            'Verifikasi dilakukan bersama pengurus paguyuban KWS.',

        // Global 1. Identitas & Slogan
        site_name: props.settings.site_name || 'Kumpulan Wargi Sukapura (KWS)',
        site_tagline:
            props.settings.site_tagline ||
            'Portal Otoritas Resmi Silsilah Kumpulan Wargi Sukapura',
        site_slogan:
            props.settings.site_slogan ||
            'Miara Obor Silsilah Abadi — Nyegah Pareumeun Obor',
        site_established_year: props.settings.site_established_year || '1920',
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

        // Global 2. Kontak & Sekretariat
        contact_address:
            props.settings.contact_address ||
            'Pendopo Kabupaten Tasikmalaya, Jalan RAA Wiratanuningrat No. 1, Kelurahan Empangsari, Kecamatan Tawang, Kota Tasikmalaya, Jawa Barat 46113',
        contact_phone: props.settings.contact_phone || '08xx-xxx-xxx',
        contact_whatsapp: props.settings.contact_whatsapp || '08xx-xxx-xxx',
        contact_email: props.settings.contact_email || 'sekretariat@kws.id',
        contact_working_hours:
            props.settings.contact_working_hours ||
            'Senin - Sabtu: 08.00 - 16.00 WIB',

        // Global 3. Media Sosial
        social_instagram:
            props.settings.social_instagram ||
            'https://instagram.com/wargisukapura',
        social_youtube:
            props.settings.social_youtube ||
            'https://youtube.com/@KumpulanWargiSukapura',
        social_facebook:
            props.settings.social_facebook ||
            'https://facebook.com/paguyubansukapura',

        // Global 4. Footer & Hak Cipta
        footer_brand_title: props.settings.footer_brand_title || 'KWS',
        footer_description:
            props.settings.footer_description ||
            'Dokumentasi resmi garis keturunan Kumpulan Wargi Sukapura. Merawat ikatan leluhur, mempererat silaturahmi antar generasi melalui arsip silsilah digital.',
        footer_nav_title: props.settings.footer_nav_title || 'Navigasi Cepat',
        footer_nav_home_label:
            props.settings.footer_nav_home_label || 'Beranda',
        footer_nav_about_label:
            props.settings.footer_nav_about_label || 'Tentang Kami',
        footer_nav_gallery_label:
            props.settings.footer_nav_gallery_label || 'Galeri',
        footer_nav_faq_label: props.settings.footer_nav_faq_label || 'FAQ',
        footer_contact_title:
            props.settings.footer_contact_title || 'Hubungi Kami',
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
        footer_privacy_label:
            props.settings.footer_privacy_label || 'Kebijakan Privasi',
        footer_terms_label:
            props.settings.footer_terms_label || 'Ketentuan Layanan',

        // ==========================================
        // 12. HALAMAN TENTANG KAMI
        // ==========================================
        about_hero_title:
            props.settings.about_hero_title ||
            'Tentang Kumpulan Wargi Sukapura (KWS)',
        about_hero_subtitle:
            props.settings.about_hero_subtitle ||
            'Paguyuban Dzuriah & Keluarga Besar Wiradadaha — Cikal Bakal Sejarah Sukapura & Tasikmalaya Sejak 1632',
        about_hero_description:
            props.settings.about_hero_description ||
            'Kumpulan Wargi Sukapura (KWS) adalah perhimpunan kekeluargaan resmi yang menghimpun anak, cucu, dan seluruh keturunan darah (dzuriah) dari para Bupati Sukapura (Dinasti Wiradadaha) beserta keluarga besar Sukapura tempo dulu. Didirikan secara formal di Tasikmalaya pada tahun 1920, KWS berkhidmat menjaga kelestarian nasab, memelihara situs makam leluhur (kabuyutan), dan memastikan obor silsilah tidak padam (ulah pareumeun obor).',
        about_meta1_val: props.settings.about_meta1_val || '26 Juli 1632',
        about_meta1_label:
            props.settings.about_meta1_label || 'Kelahiran Sukapura',
        about_meta2_val: props.settings.about_meta2_val || 'Tahun 1920',
        about_meta2_label: props.settings.about_meta2_label || 'Berdirinya KWS',
        about_meta3_val: props.settings.about_meta3_val || 'Sukapura, Tasik',
        about_meta3_label:
            props.settings.about_meta3_label || 'Pusat Tunggal Organisasi',
        about_meta4_val: props.settings.about_meta4_val || 'Lintas Generasi',
        about_meta4_label:
            props.settings.about_meta4_label || 'Ribuan Dzuriah Wargi',

        about_org_badge: props.settings.about_org_badge || DEFAULT_ORG_BADGE,
        about_org_title: props.settings.about_org_title || DEFAULT_ORG_TITLE,
        about_org_desc: props.settings.about_org_desc || DEFAULT_ORG_DESC,
        about_org_puser_title:
            props.settings.about_org_puser_title || DEFAULT_ORG_PUSER_TITLE,
        about_org_puser_subtitle:
            props.settings.about_org_puser_subtitle ||
            DEFAULT_ORG_PUSER_SUBTITLE,
        about_org_puser: parseOrgOfficersJson(
            props.settings.about_org_puser,
            DEFAULT_ORG_PUSER,
        ),
        about_org_pusat_title:
            props.settings.about_org_pusat_title || DEFAULT_ORG_PUSAT_TITLE,
        about_org_pusat_subtitle:
            props.settings.about_org_pusat_subtitle ||
            DEFAULT_ORG_PUSAT_SUBTITLE,
        about_org_pusat: parseOrgOfficersJson(
            props.settings.about_org_pusat,
            DEFAULT_ORG_PUSAT,
        ),
        about_org_pusat_list_title:
            props.settings.about_org_pusat_list_title ||
            DEFAULT_ORG_PUSAT_LIST_TITLE,
        about_org_pusat_items: parseOrgArticlesJson(
            props.settings.about_org_pusat_items,
            DEFAULT_ORG_PUSAT_ITEMS,
        ),
        about_org_korwil_list_title:
            props.settings.about_org_korwil_list_title ||
            DEFAULT_ORG_KORWIL_LIST_TITLE,
        about_org_korwil_items: parseOrgArticlesJson(
            props.settings.about_org_korwil_items,
            DEFAULT_ORG_KORWIL_ITEMS,
        ),
        about_org_provisions_title:
            props.settings.about_org_provisions_title ||
            DEFAULT_ORG_PROVISIONS_TITLE,
        about_org_provisions: parseOrgProvisionsJson(
            props.settings.about_org_provisions,
            DEFAULT_ORG_PROVISIONS,
        ),

        about_principles_title:
            props.settings.about_principles_title ||
            'Hakikat & Makna Keberadaan Paguyuban KWS',
        about_principles_desc:
            props.settings.about_principles_desc ||
            'Dalam kebudayaan masyarakat Sunda, mengenal asal-usul keluarga dan merawat hubungan kekerabatan adalah sebuah kewajiban moral yang sangat mendasar. Ungkapan klasik "Kudu nyaho ka indung bapa, nini aki, buyut, bao, jangga wareng, udeg-udeg, gantung siwur" menjadi ruh di balik berdirinya KWS.',
        about_p1_title:
            props.settings.about_p1_title || 'Satu Titik Temu Seluruh Dzuriah',
        about_p1_desc:
            props.settings.about_p1_desc ||
            'Menjadi wadah berhimpun resmi bagi seluruh keturunan keluarga besar Sukapura tanpa membedakan status sosial, ekonomi, maupun wilayah domisili tinggal.',
        about_p2_title:
            props.settings.about_p2_title || 'Merawat Obor Silsilah Abadi',
        about_p2_desc:
            props.settings.about_p2_desc ||
            'Mencegah terjadinya pareumeun obor (terputusnya rantai ingatan silsilah) melalui dokumentasi digital yang akurat, terstruktur, dan mudah ditelusuri.',
        about_p3_title:
            props.settings.about_p3_title ||
            'Menjaga Keaslian Sejarah Tasikmalaya',
        about_p3_desc:
            props.settings.about_p3_desc ||
            'Mengawal orisinalitas narasi sejarah berdirinya Kadipaten Sukapura sejak 26 Juli 1632 sebagai akar peradaban Kabupaten dan Kota Tasikmalaya hari ini.',
        about_p4_title:
            props.settings.about_p4_title ||
            'Pengabdian Nyata untuk Masyarakat',
        about_p4_desc:
            props.settings.about_p4_desc ||
            'Meneladani budi pekerti para leluhur kasukapuraan dalam memberikan sumbangsih positif bagi pendidikan, keagamaan, budaya, dan kemajuan bangsa.',
        about_key_principles:
            Array.isArray(props.settings.about_key_principles) &&
            props.settings.about_key_principles.length > 0
                ? JSON.parse(
                      JSON.stringify(props.settings.about_key_principles),
                  )
                : [
                      {
                          title:
                              props.settings.about_p1_title ||
                              'Satu Titik Temu Seluruh Dzuriah',
                          desc:
                              props.settings.about_p1_desc ||
                              'Menjadi wadah berhimpun resmi bagi seluruh keturunan keluarga besar Sukapura tanpa membedakan status sosial, ekonomi, maupun wilayah domisili tinggal.',
                      },
                      {
                          title:
                              props.settings.about_p2_title ||
                              'Merawat Obor Silsilah Abadi',
                          desc:
                              props.settings.about_p2_desc ||
                              'Mencegah terjadinya pareumeun obor (terputusnya rantai ingatan silsilah) melalui dokumentasi digital yang akurat, terstruktur, dan mudah ditelusuri.',
                      },
                      {
                          title:
                              props.settings.about_p3_title ||
                              'Menjaga Keaslian Sejarah Tasikmalaya',
                          desc:
                              props.settings.about_p3_desc ||
                              'Mengawal orisinalitas narasi sejarah berdirinya Kadipaten Sukapura sejak 26 Juli 1632 sebagai akar peradaban Kabupaten dan Kota Tasikmalaya hari ini.',
                      },
                      {
                          title:
                              props.settings.about_p4_title ||
                              'Pengabdian Nyata untuk Masyarakat',
                          desc:
                              props.settings.about_p4_desc ||
                              'Meneladani budi pekerti para leluhur kasukapuraan dalam memberikan sumbangsih positif bagi pendidikan, keagamaan, budaya, dan kemajuan bangsa.',
                      },
                  ],

        about_history_title:
            props.settings.about_history_title ||
            'Kronik Sejarah: Dari Sukakerta, Manonjaya, Hingga Tasikmalaya',
        about_history_desc:
            props.settings.about_history_desc ||
            'Kabupaten Sukapura merupakan entitas historis yang menjadi cikal bakal langsung dari Kabupaten dan Kota Tasikmalaya saat ini. Didirikan pada abad ke-17 pasca-peristiwa Dipati Ukur, kepemimpinan Sukapura dijalankan secara turun-temurun oleh para bupati dinasti Wiradadaha yang arif dan berwibawa:',
        about_history_timeline:
            Array.isArray(props.settings.about_history_timeline) &&
            props.settings.about_history_timeline.length > 0
                ? JSON.parse(
                      JSON.stringify(props.settings.about_history_timeline),
                  )
                : [
                      {
                          year: '26 Juli 1632',
                          era: 'Era Sukakerta',
                          title: 'Pengukuhan Kadipaten Sukapura',
                          desc: 'Raden Ngabehi Wirawangsa dianugerahi piagam Sultan Agung Mataram dan diangkat sebagai bupati pertama bergelar Raden Tumenggung (R.T.) Wiradadaha I pada 9 Muharam tahun Jim Akhir.',
                      },
                      {
                          year: '1632 - 1832',
                          era: 'Era Perintis',
                          title: 'Pemerintahan Sukaraja & Leuwiloa',
                          desc: 'Pusat pemerintahan awal Sukapura bertempat di Leuwiloa dan Sukaraja, melahirkan para pemimpin dinasti Wiradadaha yang meletakkan dasar ketertiban dan kemakmuran Priangan Timur.',
                      },
                      {
                          year: '1832 - 1901',
                          era: 'Era Manonjaya',
                          title: 'Era Keemasan Ibukota Manonjaya',
                          desc: 'Pemindahan ibukota ke Manonjaya (Harjawinangun) oleh R.T. Wiradadaha VIII (Dalem Danuningrat) dan dilanjutkan oleh Dalem Bintang, ditandai pembangunan Masjid Agung Manonjaya (1832).',
                      },
                      {
                          year: '1901 - 1913',
                          era: 'Era Modern',
                          title: 'Transisi Menuju Tasikmalaya',
                          desc: 'Pusat pemerintahan dipindahkan ke Tasikmalaya pada tahun 1901, hingga nama Sukapura resmi disesuaikan menjadi Kabupaten Tasikmalaya pada 1913 sebagai pusat ekonomi dan peradaban baru.',
                      },
                      {
                          year: '1920',
                          era: 'Kelahiran KWS',
                          title: 'Pendirian Resmi Paguyuban KWS',
                          desc: 'Para sesepuh dan keturunan dzuriah bupati Sukapura resmi menghimpun diri dalam wadah Kumpulan Wargi Sukapura (KWS) untuk merawat naskah kuno silsilah, makam leluhur, dan tali silaturahmi.',
                      },
                      {
                          year: 'Masa Kini',
                          era: 'Era Digital',
                          title: 'Silsilah Digital Terpadu KWS',
                          desc: 'Pengembangan platform pohon silsilah digital interaktif guna memudahkan pencarian garis keturunan, verifikasi wargi baru, dan pelestarian arsip sejarah leluhur secara abadi.',
                      },
                  ],

        about_sites_title:
            props.settings.about_sites_title ||
            'Situs Cagar Budaya & Makam Leluhur (Kabuyutan Kasukapuraan)',
        about_sites_desc:
            props.settings.about_sites_desc ||
            'Kumpulan Wargi Sukapura secara aktif merawat, menginventarisasi, dan melakukan ziarah rutin ke kompleks pemakaman para leluhur dalem serta monumen bersejarah yang tersebar di wilayah Tasikmalaya:',
        about_karuhun_sites:
            Array.isArray(props.settings.about_karuhun_sites) &&
            props.settings.about_karuhun_sites.length > 0
                ? JSON.parse(JSON.stringify(props.settings.about_karuhun_sites))
                : [
                      {
                          name: 'Kompleks Makam Pasir Baganjing (Sukaraja)',
                          subtitle:
                              'Peristirahatan Dalem Sukapura Periode Perintis',
                          location: 'Kecamatan Sukaraja, Kab. Tasikmalaya',
                          desc: 'Situs makam keramat bersejarah di Sukaraja tempat bersemayamnya pendiri Kadipaten Sukapura, Raden Tumenggung Wiradadaha I (Dalem Pasir Baganjing) beserta sesepuh perintis trah Sukakerta abad ke-17.',
                      },
                      {
                          name: 'Kompleks Makam Tanjungmalaya (Manonjaya)',
                          subtitle: 'Makam Para Dalem Era Ibukota Manonjaya',
                          location: 'Kecamatan Manonjaya, Kab. Tasikmalaya',
                          desc: 'Tempat peristirahatan terakhir para bupati Sukapura era keemasan Manonjaya, di antaranya Raden Tumenggung Wirahadiningrat (Dalem Bintang) serta para kerabat bupati dan inohong terdahulu.',
                      },
                      {
                          name: 'Kompleks Makam Keramat Pamijahan',
                          subtitle: 'Situs Bersejarah & Wisata Religi Karuhun',
                          location: 'Kecamatan Bantarkalong, Kab. Tasikmalaya',
                          desc: 'Kompleks ziarah makam Syekh Abdul Muhyi di selatan Tasikmalaya yang memiliki keterkaitan spiritual, riwayat dakwah Islam, dan pertalian nasab yang sangat erat dengan para leluhur Sukapura.',
                      },
                      {
                          name: 'Masjid Agung Manonjaya (1832)',
                          subtitle:
                              'Cagar Budaya Nasional Warisan Kasukapuraan',
                          location:
                              'Kawasan Alun-alun Manonjaya, Kab. Tasikmalaya',
                          desc: 'Masjid agung berarsitektur Sunda klasik dengan kekhasan atap tumpang dan tiang penyangga bersejarah yang dibangun oleh R.T. Wiradadaha VIII (Dalem Danuningrat) pada tahun 1832 Masehi.',
                      },
                  ],

        about_visi_title: props.settings.about_visi_title || 'Visi Kami',
        about_visi_quote:
            props.settings.about_visi_quote ||
            'Terwujudnya ikatan kekeluargaan Wargi Sukapura yang rukun, guyub, berakar kokoh pada keluhuran budi pekerti leluhur, serta adaptif dan berdaya guna dalam kemajuan peradaban bangsa.',
        about_visi_commitment_title:
            props.settings.about_visi_commitment_title ||
            'Komitmen Otentisitas Nasab',
        about_visi_commitment_desc:
            props.settings.about_visi_commitment_desc ||
            'Setiap nama dan hubungan keluarga yang tertera dalam diagram pohon silsilah telah diverifikasi melalui kitab catatan nasab resmi dan persetujuan para sesepuh wargi Sukapura.',
        about_misi_title:
            props.settings.about_misi_title || '5 Misi Strategis Paguyuban',
        about_misi1_title:
            props.settings.about_misi1_title ||
            'Dokumentasi & Digitalisasi Silsilah:',
        about_misi1_desc:
            props.settings.about_misi1_desc ||
            'Menjaga, memperbarui, dan memvalidasi keaslian naskah silsilah keluarga secara komprehensif melalui platform teknologi digital terpadu.',
        about_misi2_title:
            props.settings.about_misi2_title || 'Silaturahmi Lintas Generasi:',
        about_misi2_desc:
            props.settings.about_misi2_desc ||
            'Menyelenggarakan pertemuan rutin, halalbihalal akbar tahunan, dan sarasehan kebudayaan agar generasi muda tetap terhubung erat dengan akar keluarga.',
        about_misi3_title:
            props.settings.about_misi3_title ||
            'Pelestarian Cagar Budaya & Makam:',
        about_misi3_desc:
            props.settings.about_misi3_desc ||
            'Memelihara situs-situs makam karuhun (Baganjing, Tanjungmalaya, Pamijahan), artefak sejarah, serta nilai-nilai adat kasukapuraan.',
        about_misi4_title:
            props.settings.about_misi4_title ||
            'Pelestarian Seni & Nilai Budaya:',
        about_misi4_desc:
            props.settings.about_misi4_desc ||
            'Menghidupkan seni tradisi Sunda kasukapuraan (mamaos, kacapi suling), tata krama sopan santun bahasa lemes, dan falsafah hidup warisan karuhun.',
        about_misi5_title:
            props.settings.about_misi5_title ||
            'Kepedulian Sosial & Kebajikan Wargi:',
        about_misi5_desc:
            props.settings.about_misi5_desc ||
            'Mengembangkan dana sosial gotong royong, santunan kemanusiaan, serta pemberian beasiswa pendidikan bagi keluarga besar wargi yang membutuhkan.',
        about_misi_list:
            Array.isArray(props.settings.about_misi_list) &&
            props.settings.about_misi_list.length > 0
                ? JSON.parse(JSON.stringify(props.settings.about_misi_list))
                : [
                      {
                          title:
                              props.settings.about_misi1_title ||
                              'Dokumentasi & Digitalisasi Silsilah:',
                          desc:
                              props.settings.about_misi1_desc ||
                              'Menjaga, memperbarui, dan memvalidasi keaslian naskah silsilah keluarga secara komprehensif melalui platform teknologi digital terpadu.',
                      },
                      {
                          title:
                              props.settings.about_misi2_title ||
                              'Silaturahmi Lintas Generasi:',
                          desc:
                              props.settings.about_misi2_desc ||
                              'Menyelenggarakan pertemuan rutin, halalbihalal akbar tahunan, dan sarasehan kebudayaan agar generasi muda tetap terhubung erat dengan akar keluarga.',
                      },
                      {
                          title:
                              props.settings.about_misi3_title ||
                              'Pelestarian Cagar Budaya & Makam:',
                          desc:
                              props.settings.about_misi3_desc ||
                              'Memelihara situs-situs makam karuhun (Baganjing, Tanjungmalaya, Pamijahan), artefak sejarah, serta nilai-nilai adat kasukapuraan.',
                      },
                      {
                          title:
                              props.settings.about_misi4_title ||
                              'Pelestarian Seni & Nilai Budaya:',
                          desc:
                              props.settings.about_misi4_desc ||
                              'Menghidupkan seni tradisi Sunda kasukapuraan (mamaos, kacapi suling), tata krama sopan santun bahasa lemes, dan falsafah hidup warisan karuhun.',
                      },
                      {
                          title:
                              props.settings.about_misi5_title ||
                              'Kepedulian Sosial & Kebajikan Wargi:',
                          desc:
                              props.settings.about_misi5_desc ||
                              'Mengembangkan dana sosial gotong royong, santunan kemanusiaan, serta pemberian beasiswa pendidikan bagi keluarga besar wargi yang membutuhkan.',
                      },
                  ],

        about_falsafah_title:
            props.settings.about_falsafah_title ||
            'Falsafah Luhur & Ajaran Kasukapuraan',
        about_falsafah_desc:
            props.settings.about_falsafah_desc ||
            'Nilai-nilai luhur budaya Sunda yang senantiasa menjadi pedoman tata perilaku seluruh wargi Sukapura dalam kehidupan bermasyarakat, berbangsa, dan beragama:',
        about_cultural_values:
            Array.isArray(props.settings.about_cultural_values) &&
            props.settings.about_cultural_values.length > 0
                ? JSON.parse(
                      JSON.stringify(props.settings.about_cultural_values),
                  )
                : [
                      {
                          title: 'Inget Ka Purwadaksi',
                          tagline:
                              '"Ulah Melanggar Torek, Ulah Melanggar Titah"',
                          desc: 'Amanat luhur para karuhun Sukapura agar generasi penerus pantang melanggar tatanan adat (torek), senantiasa mematuhi kebajikan dan syariat (titah), serta selalu ingat akan jati diri dan asal-usul diri (purwadaksi).',
                      },
                      {
                          title: 'Tri Tangtu di Bumi',
                          tagline: 'Keseimbangan Kepemimpinan & Kebijakan',
                          desc: 'Konsep kearifan Sunda yang memadukan peran Rama (penuntun moral/sesepuh), Resi (pendidik, arsiparis, dan penjaga naskah silsilah), serta Ratu (pelaksana amanah) demi keteraturan dan ketenteraman bersama.',
                      },
                      {
                          title: 'Silih Asih, Asah, Asuh, Wawangi',
                          tagline: 'Pondasi Luhur Persaudaraan Dzuriah',
                          desc: 'Saling menyayangi dengan ketulusan hati (asih), saling mencerdaskan dan bertukar wawasan (asah), saling mengayomi dalam kesulitan (asuh), dan senantiasa saling mengharumkan nama baik keluarga besar (wawangi).',
                      },
                      {
                          title: 'Kasukapuraan & Handap Asor',
                          tagline: 'Integritas, Kejujuran & Kerendahan Hati',
                          desc: 'Keteladanan para Dalem Sukapura dalam kesederhanaan, kejujuran (leuleus jeujeur liat tali), pantang membanggakan diri secara berlebihan (adigung adiguna) atas garis trah, serta mengutamakan manfaat bagi sesama.',
                      },
                  ],

        about_programs_title:
            props.settings.about_programs_title ||
            'Program Kerja & Agenda Rutin Paguyuban',
        about_programs_desc:
            props.settings.about_programs_desc ||
            'Untuk merealisasikan amanah para leluhur, Kumpulan Wargi Sukapura secara konsisten menjalankan berbagai agenda kegiatan nyata di bidang sosial, keagamaan, dan kebudayaan:',
        about_programs:
            Array.isArray(props.settings.about_programs) &&
            props.settings.about_programs.length > 0
                ? JSON.parse(JSON.stringify(props.settings.about_programs))
                : [
                      {
                          title: 'Silaturahmi Akbar & Halalbihalal',
                          desc: 'Agenda tahunan temu wargi akbar yang mengumpulkan ribuan dzuriah keturunan Sukapura lintas generasi dalam suasana persaudaraan yang guyub dan hangat.',
                      },
                      {
                          title: 'Ziarah Leluhur & Napak Tilas Sejarah',
                          desc: 'Rangkaian doa bersama dan ziarah makam leluhur ke Baganjing Sukaraja, Tanjungmalaya Manonjaya, dan Pamijahan menjelang peringatan Hari Jadi Tasikmalaya.',
                      },
                      {
                          title: 'Verifikasi & Tashih Silsilah Dzuriah',
                          desc: 'Layanan penelusuran, pencocokan data kakek/buyut, dan pendaftaran keluarga baru ke dalam diagram silsilah resmi KWS tanpa dipungut biaya (gratis).',
                      },
                      {
                          title: 'Preservasi Manuskrip & Arsip Babad',
                          desc: 'Perawatan fisik manuskrip beraksara kuno, naskah silsilah cetak (1970–2000), serta piagam bersejarah agar tetap tersimpan utuh di sekretariat pusat Sukapura.',
                      },
                      {
                          title: 'Kemaslahatan Sosial & Bantuan Wargi',
                          desc: 'Jejaring gotong royong kepedulian sosial mencakup santunan bagi sesama wargi, penggalangan bantuan kemanusiaan, serta beasiswa pendidikan.',
                      },
                      {
                          title: 'Kajian Sejarah & Budaya Kasukapuraan',
                          desc: 'Sarasehan kebudayaan Sunda, pelestarian seni tradisi (seperti mamaos, kacapi suling), tata krama sopan santun bahasa lemes, dan literasi bagi anak cucu wargi.',
                      },
                  ],

        about_center_title:
            props.settings.about_center_title ||
            'Pusat Paguyuban Sukapura Tasikmalaya',
        about_center_desc:
            props.settings.about_center_desc ||
            'Kumpulan Wargi Sukapura (KWS) berdiri sebagai satu kesatuan paguyuban tunggal yang berpusat di tanah leluhur Sukapura, Tasikmalaya, Jawa Barat. Seluruh arsip fisik, catatan silsilah resmi, dan koordinasi kekeluargaan dihimpun langsung di sekretariat pusat Sukapura untuk menjaga keotentikan sejarah garis keturunan Wiradadaha.',
        about_center_location:
            props.settings.about_center_location ||
            'Sukapura, Kab. Tasikmalaya, Jawa Barat',
        about_center_badge:
            props.settings.about_center_badge ||
            'Pusat Arsip Tunggal & Terverifikasi',
        about_center_card_logo: props.settings.about_center_card_logo || '',
        about_center_card_title:
            props.settings.about_center_card_title ||
            'Satu Wadah, Satu Leluhur',
        about_center_card_desc:
            props.settings.about_center_card_desc ||
            'Menghimpun seluruh keturunan wargi Sukapura di manapun berada dalam satu ikatan silaturahmi terpusat.',

        about_cta_badge:
            props.settings.about_cta_badge || 'Silsilah & Silaturahmi',
        about_cta_title:
            props.settings.about_cta_title ||
            'Telusuri Garis Keturunan Leluhur Anda',
        about_cta_desc:
            props.settings.about_cta_desc ||
            'Jelajahi bagan pohon silsilah interaktif di beranda utama atau hubungi pengurus kami jika Anda memiliki catatan silsilah keluarga untuk diverifikasi.',
        about_cta_btn1_text:
            props.settings.about_cta_btn1_text || 'Lihat Pohon Silsilah',
        about_cta_btn2_text:
            props.settings.about_cta_btn2_text || 'Hubungi Pengurus KWS',
        about_cta_btn3_text:
            props.settings.about_cta_btn3_text || 'Pertanyaan Umum (FAQ)',

        // ==========================================
        // 13. HALAMAN GALERI KENANGAN
        // ==========================================
        gallery_title:
            props.settings.gallery_title || 'Galeri Kenangan Sukapura',
        gallery_subtitle:
            props.settings.gallery_subtitle ||
            'Khazanah Leluhur & Memori Paguyuban — Cikal Bakal Sejarah Sukapura & Tasikmalaya Sejak 1632',
        gallery_description:
            props.settings.gallery_description ||
            'Ruang arsip digital untuk merawat dan melestarikan setiap memori, potret makam leluhur, naskah piagam bupati, artefak pusaka Wiradadaha, serta momen silaturahmi akbar dzuriah KWS lintas generasi.',
        gallery_btn1_text:
            props.settings.gallery_btn1_text || '+ Titipkan Kenangan',
        gallery_btn2_text: props.settings.gallery_btn2_text || 'Konsultasi WA',
        gallery_wa_url:
            props.settings.gallery_wa_url ||
            'https://wa.me/6281234567890?text=Halo%20Pengurus%20KWS,%20saya%20ingin%20mengirimkan%20arsip%20foto%20leluhur%20Sukapura.',
        gallery_meta1_val: props.settings.gallery_meta1_val || '4 Abad',
        gallery_meta1_label:
            props.settings.gallery_meta1_label || 'Warisan Silsilah',
        gallery_meta1_icon: props.settings.gallery_meta1_icon || 'Clock',
        gallery_meta2_val: props.settings.gallery_meta2_val || 'Tahun 1920',
        gallery_meta2_label:
            props.settings.gallery_meta2_label || 'Paguyuban Didirikan',
        gallery_meta2_icon: props.settings.gallery_meta2_icon || 'Calendar',
        gallery_meta3_val:
            props.settings.gallery_meta3_val || 'Sukapura, Tasik',
        gallery_meta3_label:
            props.settings.gallery_meta3_label || 'Pusat Arsip Sejarah',
        gallery_meta3_icon: props.settings.gallery_meta3_icon || 'Landmark',
        gallery_meta4_val:
            props.settings.gallery_meta4_val || 'Lintas Generasi',
        gallery_meta4_label:
            props.settings.gallery_meta4_label || 'Ribuan Dzuriah Wargi',
        gallery_meta4_icon:
            props.settings.gallery_meta4_icon || 'TreeDeciduous',

        // Banner Ajakan Titip Kenangan (CTA)
        gallery_cta_title:
            props.settings.gallery_cta_title ||
            'Apakah Anda Memiliki Foto Leluhur atau Dokumen Silsilah?',
        gallery_cta_description:
            props.settings.gallery_cta_description ||
            'Jangan biarkan kisah dan potret leluhur kita hilang ditelan zaman (ulah pareumeun obor). Wargi keluarga besar Sukapura dapat menitipkan foto makam leluhur, naskah piagam kuno, pohon silsilah keluarga, maupun foto pertemuan wargi agar tersimpan aman dalam khazanah arsip digital KWS.',
        gallery_cta_badge1:
            props.settings.gallery_cta_badge1 ||
            'Kurasi resmi oleh Dewan Arsiparis KWS',
        gallery_cta_badge2:
            props.settings.gallery_cta_badge2 ||
            'Aman & terlindungi hak cipta keluarga',
        gallery_cta_btn1_text:
            props.settings.gallery_cta_btn1_text ||
            'Titipkan Kenangan Sekarang',
        gallery_cta_btn2_text:
            props.settings.gallery_cta_btn2_text ||
            'Kirim Melalui WhatsApp Sekretariat',
        gallery_cta_wa_url:
            props.settings.gallery_cta_wa_url ||
            props.settings.gallery_wa_url ||
            'https://wa.me/6281234567890?text=Halo%20Pengurus%20KWS,%20saya%20ingin%20mengirimkan%20arsip%20foto%20leluhur%20Sukapura.',
    },
});

// Full Preview URL with customizer query flag
const iframeSrc = ref<string>(
    `${activePreviewPage.value}?${previewQueryString.value}&preview_v=${previewReloadKey.value}`,
);

// Baseline of saved settings (snapshot taken at load and updated upon successful save/reset)
const savedBaseline = ref<Record<string, any>>(
    JSON.parse(JSON.stringify(form.settings)),
);

function isSettingEqual(a: any, b: any): boolean {
    if (a === b) return true;
    if (
        (a === undefined || a === null || a === '') &&
        (b === undefined || b === null || b === '')
    ) {
        return true;
    }
    if (typeof a === 'object' || typeof b === 'object') {
        try {
            return JSON.stringify(a) === JSON.stringify(b);
        } catch {
            return false;
        }
    }
    return String(a ?? '').trim() === String(b ?? '').trim();
}

// Unsaved changes detector
const unsavedChangesCount = computed(() => {
    let count = 0;
    const current = form.settings as Record<string, any>;
    const baseline = savedBaseline.value as Record<string, any>;
    for (const key of Object.keys(current)) {
        if (!isSettingEqual(current[key], baseline[key])) {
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
    try {
        const currentPath = iframeRef.value?.contentWindow?.location?.pathname;
        if (currentPath) {
            const cleanPath =
                currentPath.split('?')[0].replace(/\/+$/, '') || '/';
            activePreviewPage.value = cleanPath;
        }
    } catch {
        // Silently ignore cross-origin access limitations
    }
    setTimeout(() => {
        syncPreview();
    }, 250);
}

function reloadPreview() {
    previewReloadKey.value++;
    iframeSrc.value = `${activePreviewPage.value}?${previewQueryString.value}&preview_v=${previewReloadKey.value}`;
}

function resetToDefault() {
    const baseline = savedBaseline.value as Record<string, any>;
    for (const key of Object.keys(baseline)) {
        (form.settings as any)[key] = JSON.parse(JSON.stringify(baseline[key]));
    }
    syncPreview();
    toastMessage.value =
        'Perubahan editor telah dikembalikan ke kondisi tersimpan.';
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
    if (e.data?.type === 'KWS_CMS_ROUTE_CHANGED' && e.data?.pathname) {
        const rawPath = e.data.pathname as string;
        const cleanPath = rawPath.split('?')[0].replace(/\/+$/, '') || '/';
        activePreviewPage.value = cleanPath;

        if (cleanPath === '/tentang-kami') {
            activeCmsTab.value = 'about';
            if (
                !activeAccordion.value ||
                !activeAccordion.value.startsWith('about_')
            ) {
                activeAccordion.value = 'about_hero';
            }
        } else if (cleanPath === '/galeri') {
            activeCmsTab.value = 'gallery';
            if (
                !activeAccordion.value ||
                !activeAccordion.value.startsWith('gallery_')
            ) {
                activeAccordion.value = 'gallery_hero';
            }
        } else if (cleanPath === '/') {
            activeCmsTab.value = 'landing';
        } else if (cleanPath === '/faq') {
            activeCmsTab.value = 'faq';
            if (
                !activeAccordion.value ||
                !activeAccordion.value.startsWith('faq_')
            ) {
                activeAccordion.value = 'faq_hero';
            }
        }
        return;
    }

    if (e.data?.type === 'KWS_CMS_SETTINGS_UPDATE' && e.data.settings) {
        Object.assign(form.settings, e.data.settings);
        if (e.data.persisted !== false) {
            Object.assign(savedBaseline.value, e.data.settings);
        }
        return;
    }

    if (
        (e.data?.type === 'KWS_CMS_ELEMENT_CLICKED' ||
            e.data?.type === 'KWS_CMS_FIELD_FOCUS') &&
        (e.data?.key || e.data?.field)
    ) {
        const key = (e.data.key || e.data.field) as string;
        let target = 'general';
        if (key === 'hero_video') target = 'hero_video';
        else if (
            key === 'hero_badge' ||
            key === 'hero_title' ||
            key === 'hero_description'
        )
            target = 'hero';
        else if (key === 'hero_quick_access') target = 'quick_access';
        else if (key === 'hero_card') target = 'card';
        else if (
            key === 'hero_scroll' ||
            key === 'hero_stats' ||
            key.startsWith('stat_')
        )
            target = 'stats';
        else if (key === 'intro' || key.startsWith('intro_')) target = 'intro';
        else if (key === 'tree' || key.startsWith('tree_')) target = 'tree';
        else if (key === 'faq' || key.startsWith('faq_')) {
            if (
                activePreviewPage.value === '/faq' ||
                activeCmsTab.value === 'faq'
            ) {
                activeCmsTab.value = 'faq';
                if (key.startsWith('faq_cta')) {
                    target = 'faq_cta';
                } else if (key.startsWith('faq_manage')) {
                    target = 'faq_manage';
                } else {
                    target = 'faq_hero';
                }
            } else {
                target = 'faq';
            }
        } else if (key.startsWith('dalem_')) target = 'dalem';
        else if (key.startsWith('contact_')) target = 'contact';
        else if (key.startsWith('social_')) target = 'social';
        else if (key.startsWith('about_')) {
            activeCmsTab.value = 'about';
            if (activePreviewPage.value !== '/tentang-kami') {
                activePreviewPage.value = '/tentang-kami';
            }
            if (key.startsWith('about_hero') || key.startsWith('about_meta')) {
                target = 'about_hero';
            } else if (key.startsWith('about_org')) {
                target = 'about_org';
            } else if (
                key.startsWith('about_programs') ||
                key.startsWith('about_program')
            ) {
                target = 'about_programs';
            } else if (
                key.startsWith('about_hakikat') ||
                key.startsWith('about_principles') ||
                key.startsWith('about_p1') ||
                key.startsWith('about_p2') ||
                key.startsWith('about_p3') ||
                key.startsWith('about_p4') ||
                key.startsWith('about_p') ||
                key === 'about_principles_title' ||
                key === 'about_principles_desc' ||
                key === 'about_principles_badge'
            ) {
                target = 'about_principles';
            } else if (
                key.startsWith('about_history') ||
                key.startsWith('about_timeline')
            ) {
                target = 'about_history';
            } else if (
                key.startsWith('about_sites') ||
                key.startsWith('about_karuhun') ||
                key.startsWith('about_site')
            ) {
                target = 'about_sites';
            } else if (
                key.startsWith('about_visi') ||
                key.startsWith('about_misi')
            ) {
                target = 'about_visi_misi';
            } else if (
                key.startsWith('about_falsafah') ||
                key.startsWith('about_cultural')
            ) {
                target = 'about_falsafah';
            } else if (key.startsWith('about_center')) {
                target = 'about_center';
            } else if (key.startsWith('about_cta')) {
                target = 'about_cta';
            } else {
                target = 'about_hero';
            }
        } else if (key.startsWith('gallery_')) {
            activeCmsTab.value = 'gallery';
            if (activePreviewPage.value !== '/galeri') {
                activePreviewPage.value = '/galeri';
            }
            if (key.startsWith('gallery_meta') || key === 'gallery_stats') {
                target = 'gallery_stats';
            } else if (key.startsWith('gallery_reorder')) {
                target = 'gallery_reorder';
            } else if (key.startsWith('gallery_cta') || key === 'gallery_cta') {
                target = 'gallery_cta';
            } else {
                target = 'gallery_hero';
            }
        } else if (
            key.startsWith('faq_') ||
            key === 'faq_hero' ||
            key === 'faq_cta'
        ) {
            activeCmsTab.value = 'faq';
            if (activePreviewPage.value !== '/faq') {
                activePreviewPage.value = '/faq';
            }
            if (key.startsWith('faq_cta') || key === 'faq_cta') {
                target = 'faq_cta';
            } else if (
                key === 'faq_list' ||
                key.startsWith('faq_item') ||
                key.startsWith('faq_items')
            ) {
                target = 'faq_list';
            } else {
                target = 'faq_hero';
            }
        } else if (
            key === 'footer' ||
            key.startsWith('footer_') ||
            key === 'site_logo_url'
        )
            target = 'footer';
        else target = 'general';

        activeAccordion.value = target;

        setTimeout(() => {
            const accordionEl = document.getElementById(`accordion-${target}`);
            if (accordionEl) {
                accordionEl.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                });
            }
            let inputEl = document.getElementById(
                `input-${key}`,
            ) as HTMLElement | null;
            if (!inputEl) {
                if (key === 'faq_hero') {
                    inputEl = document.getElementById('input-faq_title');
                } else if (key === 'faq_cta') {
                    inputEl = document.getElementById('input-faq_cta_title');
                } else if (
                    key === 'about_falsafah_header' ||
                    key === 'about_falsafah_title' ||
                    key === 'about_falsafah_desc'
                ) {
                    inputEl = document.getElementById(
                        'input-about_falsafah_title',
                    );
                } else if (
                    key.startsWith('about_falsafah_') ||
                    key.startsWith('about_cultural_values_')
                ) {
                    const match = key.match(
                        /(?:about_falsafah_|about_cultural_values_)(\d+)/,
                    );
                    if (match) {
                        inputEl = document.getElementById(
                            `input-about_cultural_values_${match[1]}`,
                        );
                    }
                    if (!inputEl) {
                        inputEl = document.getElementById(
                            'input-about_falsafah_title',
                        );
                    }
                } else if (
                    key.startsWith('about_falsafah') ||
                    key.startsWith('about_cultural')
                ) {
                    inputEl = document.getElementById(
                        'input-about_falsafah_title',
                    );
                } else if (
                    key === 'about_programs_header' ||
                    key === 'about_programs_title' ||
                    key === 'about_programs_desc'
                ) {
                    inputEl = document.getElementById(
                        'input-about_programs_title',
                    );
                } else if (
                    key.startsWith('about_program_') ||
                    key.startsWith('about_programs_')
                ) {
                    const match = key.match(
                        /(?:about_program_|about_programs_)(\d+)/,
                    );
                    if (match) {
                        inputEl = document.getElementById(
                            `input-about_programs_${match[1]}`,
                        );
                    }
                    if (!inputEl) {
                        inputEl = document.getElementById(
                            'input-about_programs_title',
                        );
                    }
                } else if (
                    key.startsWith('about_programs') ||
                    key.startsWith('about_program')
                ) {
                    inputEl = document.getElementById(
                        'input-about_programs_title',
                    );
                } else if (key.startsWith('about_p1'))
                    inputEl = document.getElementById('input-about_p1_title');
                else if (key.startsWith('about_p2'))
                    inputEl = document.getElementById('input-about_p2_title');
                else if (key.startsWith('about_p3'))
                    inputEl = document.getElementById('input-about_p3_title');
                else if (key.startsWith('about_p4'))
                    inputEl = document.getElementById('input-about_p4_title');
                else if (
                    key.startsWith('about_principles') ||
                    key.startsWith('about_hakikat') ||
                    key.startsWith('about_p')
                )
                    inputEl = document.getElementById(
                        'input-about_principles_title',
                    );
                else if (
                    key.startsWith('about_history') ||
                    key.startsWith('about_timeline')
                ) {
                    const match = key.match(/about_timeline_(\d+)/);
                    if (match) {
                        inputEl = document.getElementById(
                            `input-about_history_timeline_${match[1]}`,
                        );
                    }
                    if (!inputEl) {
                        inputEl = document.getElementById(
                            'input-about_history_title',
                        );
                    }
                } else if (
                    key.startsWith('about_sites') ||
                    key.startsWith('about_karuhun') ||
                    key.startsWith('about_site')
                ) {
                    const match = key.match(/about_site_(\d+)/);
                    if (match) {
                        inputEl = document.getElementById(
                            `input-about_karuhun_sites_${match[1]}`,
                        );
                    }
                    if (!inputEl) {
                        inputEl = document.getElementById(
                            'input-about_sites_title',
                        );
                    }
                } else if (
                    key === 'about_visi_commitment' ||
                    key.startsWith('about_visi_commitment')
                ) {
                    inputEl = document.getElementById(
                        'input-about_visi_commitment_title',
                    );
                } else if (
                    key === 'about_misi_header' ||
                    key === 'about_misi_title'
                ) {
                    inputEl = document.getElementById('input-about_misi_title');
                } else if (
                    key.startsWith('about_misi_') ||
                    key.match(/about_misi\d+/)
                ) {
                    const match = key.match(/about_misi_?(\d+)/);
                    if (match) {
                        inputEl = document.getElementById(
                            `input-about_misi${match[1]}_title`,
                        );
                    }
                    if (!inputEl) {
                        inputEl = document.getElementById(
                            'input-about_misi_title',
                        );
                    }
                } else if (
                    key.startsWith('about_visi') ||
                    key.startsWith('about_misi')
                ) {
                    inputEl = document.getElementById('input-about_visi_title');
                } else if (
                    key === 'about_center_card' ||
                    key.startsWith('about_center_card')
                )
                    inputEl = document.getElementById(
                        'input-about_center_card_title',
                    );
                else if (key.startsWith('about_center'))
                    inputEl = document.getElementById(
                        'input-about_center_title',
                    );
                else if (key.startsWith('about_cta'))
                    inputEl = document.getElementById('input-about_cta_title');
                else if (key.startsWith('about_org')) {
                    const officerMatch = key.match(
                        /about_org_(puser|pusat)_(\d+)/,
                    );
                    const itemMatch = key.match(
                        /about_org_(pusat|korwil)_item_(\d+)/,
                    );
                    const provMatch = key.match(/about_org_provision_(\d+)/);
                    if (officerMatch) {
                        inputEl = document.getElementById(
                            `input-about_org_${officerMatch[1]}_${officerMatch[2]}`,
                        );
                    } else if (itemMatch) {
                        inputEl = document.getElementById(
                            `input-about_org_${itemMatch[1]}_items_${itemMatch[2]}`,
                        );
                    } else if (provMatch) {
                        inputEl = document.getElementById(
                            `input-about_org_provisions_${provMatch[1]}`,
                        );
                    } else if (key === 'about_org_puser_header') {
                        inputEl = document.getElementById(
                            'input-about_org_puser_title',
                        );
                    } else if (key === 'about_org_pusat_header') {
                        inputEl = document.getElementById(
                            'input-about_org_pusat_title',
                        );
                    } else if (key === 'about_org_pusat_list_header') {
                        inputEl = document.getElementById(
                            'input-about_org_pusat_list_title',
                        );
                    } else if (key === 'about_org_korwil_list_header') {
                        inputEl = document.getElementById(
                            'input-about_org_korwil_list_title',
                        );
                    } else if (key === 'about_org_provisions_header') {
                        inputEl = document.getElementById(
                            'input-about_org_provisions_title',
                        );
                    }
                    if (!inputEl) {
                        inputEl = document.getElementById(
                            'input-about_org_title',
                        );
                    }
                } else if (
                    key.startsWith('about_hero') ||
                    key.startsWith('about_meta')
                )
                    inputEl = document.getElementById('input-about_hero_title');
                else if (
                    key.startsWith('gallery_hero') ||
                    key === 'gallery_hero'
                )
                    inputEl = document.getElementById('input-gallery_title');
                else if (key.startsWith('gallery_cta') || key === 'gallery_cta')
                    inputEl = document.getElementById(
                        'input-gallery_cta_title',
                    );
                else if (key.startsWith('gallery_meta'))
                    inputEl =
                        document.getElementById(`input-${key}_val`) ||
                        document.getElementById('input-gallery_meta1_val');
                else if (key === 'gallery_stats')
                    inputEl = document.getElementById(
                        'input-gallery_meta1_val',
                    );
                else if (key === 'hero_card')
                    inputEl = document.getElementById('input-hero_card_title');
                else if (key === 'hero_quick_access')
                    inputEl = document.getElementById(
                        'input-hero_quick_access_label',
                    );
                else if (key === 'hero_scroll')
                    inputEl = document.getElementById('input-hero_scroll_text');
                else if (key === 'hero_stats')
                    inputEl = document.getElementById(
                        'input-stat_verified_wargi',
                    );
                else if (key === 'intro_desc')
                    inputEl = document.getElementById(
                        'input-intro_description',
                    );
                else if (key === 'intro_card1')
                    inputEl = document.getElementById(
                        'input-intro_card1_title',
                    );
                else if (key === 'intro_card2')
                    inputEl = document.getElementById(
                        'input-intro_card2_title',
                    );
                else if (key === 'intro_card3')
                    inputEl = document.getElementById(
                        'input-intro_card3_title',
                    );
                else if (key === 'tree_header')
                    inputEl = document.getElementById('input-tree_title');
                else if (key === 'tree_guide')
                    inputEl =
                        document.getElementById('input-tree_guide_title') ||
                        document.getElementById('input-tree_title');
                else if (key === 'tree_nodes')
                    inputEl =
                        document.getElementById('card-tree_root') ||
                        document.getElementById('input-tree_title');
                else if (key.startsWith('tree_'))
                    inputEl =
                        document.getElementById(`input-${key}_name`) ||
                        document.getElementById(`card-${key}`) ||
                        document.getElementById('input-tree_title');
                else if (key === 'faq_header' || key === 'faq_title')
                    inputEl = document.getElementById('input-faq_title');
                else if (key.startsWith('faq_item_'))
                    inputEl = document.getElementById(`input-${key}`);
                else if (key === 'faq_desc')
                    inputEl = document.getElementById('input-faq_description');
                else if (key === 'faq_btn')
                    inputEl = document.getElementById('input-faq_btn_text');
                else if (
                    key === 'faq_cta' ||
                    key === 'faq_cta_card' ||
                    key === 'faq_cta_title'
                )
                    inputEl = document.getElementById('input-faq_cta_title');
                else if (key === 'faq_cta_desc')
                    inputEl = document.getElementById('input-faq_cta_desc');
                else if (key === 'faq_cta_btn1')
                    inputEl = document.getElementById(
                        'input-faq_cta_btn1_text',
                    );
                else if (key === 'faq_cta_btn2')
                    inputEl = document.getElementById(
                        'input-faq_cta_btn2_text',
                    );
                else if (key === 'faq_cta_note')
                    inputEl = document.getElementById('input-faq_cta_note');
                else if (key === 'footer')
                    inputEl = document.getElementById(
                        'input-footer_brand_title',
                    );
                else if (key === 'site_logo_url' || key === 'footer_logo')
                    inputEl =
                        document.getElementById('input-footer_logo') ||
                        document.getElementById('input-site_logo_url');
            }
            if (inputEl) {
                inputEl.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                });
                if ('focus' in inputEl && typeof inputEl.focus === 'function') {
                    inputEl.focus();
                }
                if (
                    'select' in inputEl &&
                    typeof (inputEl as HTMLInputElement).select === 'function'
                ) {
                    (inputEl as HTMLInputElement).select();
                }
                inputEl.classList.add(
                    'ring-2',
                    'ring-[#1B4D20]',
                    'dark:ring-[#F5B800]',
                );
                setTimeout(() => {
                    inputEl?.classList.remove(
                        'ring-2',
                        'ring-[#1B4D20]',
                        'dark:ring-[#F5B800]',
                    );
                }, 1800);
            }
        }, 150);
    }
}

const realHost = ref('127.0.0.1:8000');
const isSecureProtocol = ref(false);

const fullPreviewUrl = computed(() => {
    const origin =
        typeof window !== 'undefined'
            ? window.location.origin
            : 'http://127.0.0.1:8000';
    return `${origin}${activePreviewPage.value}?${previewQueryString.value}`;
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

        const urlParams = new URLSearchParams(window.location.search);
        const pageParam = urlParams.get('page');
        if (pageParam === 'about' || pageParam === '/tentang-kami') {
            selectPreviewPage('/tentang-kami');
        } else if (pageParam === 'gallery' || pageParam === '/galeri') {
            selectPreviewPage('/galeri');
        } else if (pageParam === 'faq' || pageParam === '/faq') {
            selectPreviewPage('/faq');
        } else if (pageParam === 'global') {
            selectPreviewPage('global');
        }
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
            savedBaseline.value = JSON.parse(JSON.stringify(form.settings));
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

watch(
    () => props.settings,
    () => {
        savedBaseline.value = JSON.parse(JSON.stringify(form.settings));
    },
    { deep: true },
);
</script>

<template>
    <Head title="Web Builder" />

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
                    class="shadow-xs mb-4 flex flex-col justify-between gap-3 rounded-2xl border border-zinc-200/90 bg-white p-3.5 dark:border-zinc-800 dark:bg-zinc-900 xl:flex-row xl:items-center"
                >
                    <!-- Left: Live Customizer Badge & Page Switcher -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div
                            class="shadow-2xs inline-flex items-center gap-2 rounded-xl border border-emerald-200/80 bg-emerald-50/70 px-3 py-1.5 text-xs font-bold text-[#1B4D20] dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-[#52c25e]"
                        >
                            <Eye
                                class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#52c25e]"
                            />
                            <span class="font-extrabold">Live Customizer</span>
                            <span
                                class="py-0.2 rounded-full bg-[#1B4D20] px-1.5 text-[9px] font-bold text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                Live Sync
                            </span>
                        </div>

                        <!-- Page Switcher Dropdown (Custom Styled, Zero Windows Emoji) -->
                        <div ref="pageDropdownRef" class="relative">
                            <button
                                type="button"
                                class="shadow-2xs focus:outline-hidden dark:hover:bg-zinc-750 group flex items-center gap-2 rounded-xl border border-zinc-200/90 bg-white px-3 py-1.5 text-xs font-bold text-zinc-800 transition hover:border-[#1B4D20] hover:bg-zinc-50 focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700/80 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:border-[#F5B800]"
                                :class="[
                                    isPageDropdownOpen
                                        ? 'border-[#1B4D20] ring-2 ring-[#1B4D20]/20 dark:border-[#F5B800] dark:ring-[#F5B800]/20'
                                        : '',
                                ]"
                                aria-haspopup="listbox"
                                :aria-expanded="isPageDropdownOpen"
                                @click="
                                    isPageDropdownOpen = !isPageDropdownOpen
                                "
                            >
                                <span
                                    class="text-[11px] font-bold text-zinc-600 dark:text-zinc-400"
                                >
                                    Halaman:
                                </span>

                                <div
                                    class="flex items-center gap-1.5 font-black text-zinc-900 dark:text-white"
                                >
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
                                    :class="
                                        isPageDropdownOpen
                                            ? 'rotate-180 text-[#1B4D20] dark:text-[#F5B800]'
                                            : ''
                                    "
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
                                    <div
                                        class="px-2.5 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400"
                                    >
                                        Pilih Halaman yang Diedit
                                    </div>

                                    <div class="space-y-1">
                                        <button
                                            v-for="page in previewPages"
                                            :key="page.value"
                                            type="button"
                                            role="option"
                                            :aria-selected="
                                                activePreviewPage === page.value
                                            "
                                            class="group flex w-full items-center justify-between rounded-xl px-2.5 py-2 text-left text-xs transition"
                                            :class="[
                                                activePreviewPage === page.value
                                                    ? 'bg-[#EEF3EE] font-bold text-[#1B4D20] dark:bg-[#1B4D20]/30 dark:text-[#52c25e]'
                                                    : 'text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800/70',
                                            ]"
                                            @click="
                                                selectPreviewPage(page.value)
                                            "
                                        >
                                            <div
                                                class="flex items-center gap-2.5"
                                            >
                                                <div
                                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl transition-colors"
                                                    :class="[
                                                        activePreviewPage ===
                                                        page.value
                                                            ? 'shadow-xs bg-[#1B4D20] text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                                            : 'bg-zinc-100 text-zinc-500 group-hover:bg-zinc-200 group-hover:text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400 dark:group-hover:text-white',
                                                    ]"
                                                >
                                                    <component
                                                        :is="page.icon"
                                                        class="h-4 w-4"
                                                    />
                                                </div>
                                                <div>
                                                    <div
                                                        class="flex items-center gap-1.5"
                                                    >
                                                        <span
                                                            class="font-extrabold text-zinc-900 dark:text-white"
                                                        >
                                                            {{ page.title }}
                                                        </span>
                                                        <span
                                                            class="rounded-md px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide"
                                                            :class="[
                                                                activePreviewPage ===
                                                                page.value
                                                                    ? 'bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]'
                                                                    : 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400',
                                                            ]"
                                                        >
                                                            {{ page.badge }}
                                                        </span>
                                                    </div>
                                                    <p
                                                        class="text-[10px] text-zinc-600 dark:text-zinc-400"
                                                    >
                                                        {{ page.description }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div
                                                v-if="
                                                    activePreviewPage ===
                                                    page.value
                                                "
                                                class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            >
                                                <Check
                                                    class="h-3 w-3 stroke-[3]"
                                                />
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </Transition>
                        </div>

                        <!-- Device Viewport Switcher -->
                        <div
                            class="hidden items-center rounded-xl bg-zinc-100 p-1 dark:bg-zinc-800 md:inline-flex"
                        >
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-xs transition"
                                :class="[
                                    activeViewport === 'desktop'
                                        ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Desktop (100% Layar Penuh)"
                                @click="setViewport('desktop')"
                            >
                                <Laptop class="h-3.5 w-3.5" />
                            </button>
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-xs transition"
                                :class="[
                                    activeViewport === 'tablet'
                                        ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Tablet iPad (768px)"
                                @click="setViewport('tablet')"
                            >
                                <Tablet class="h-3.5 w-3.5" />
                            </button>
                            <button
                                type="button"
                                class="rounded-lg p-1.5 text-xs transition"
                                :class="[
                                    activeViewport === 'mobile'
                                        ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-[#F5B800]'
                                        : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white',
                                ]"
                                title="Smartphone iPhone (390px)"
                                @click="setViewport('mobile')"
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
                            <span
                                class="h-1.5 w-1.5 animate-ping rounded-full bg-amber-500"
                            />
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
                            type="button"
                            class="inline-flex items-center gap-1 rounded-xl border border-zinc-200 bg-white px-2.5 py-1.5 text-xs font-bold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            title="Muat ulang pratinjau live web"
                            @click="reloadPreview"
                        >
                            <RotateCcw class="h-3.5 w-3.5" />
                        </button>

                        <!-- Save & Publish Button -->
                        <button
                            type="button"
                            :disabled="form.processing"
                            class="shadow-xs active:scale-98 inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-black text-white transition hover:bg-[#123616] disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#e5ad00]"
                            @click="submit"
                        >
                            <RefreshCw
                                v-if="form.processing"
                                class="h-3.5 w-3.5 animate-spin"
                            />
                            <Save v-else class="h-3.5 w-3.5" />
                            <span>{{
                                form.processing
                                    ? 'Menyimpan...'
                                    : 'Terbitkan / Simpan'
                            }}</span>
                            <kbd
                                class="py-0.2 hidden rounded bg-black/20 px-1 font-mono text-[9px] sm:inline"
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
                <!-- LIVE VISUAL BUILDER (WORDPRESS CUSTOMIZER / GUTENBERG STYLE)   -->
                <!-- ============================================================== -->
                <div
                    class="relative flex flex-1 flex-col gap-4 lg:flex-row lg:gap-0 lg:overflow-hidden"
                >
                    <!-- LEFT COLUMN: CUSTOMIZER SIDEBAR / INSPECTOR -->
                    <div
                        v-show="!isSidebarCollapsed"
                        class="shadow-xs flex shrink-0 flex-col rounded-3xl border border-zinc-200/90 bg-white transition-[width] duration-75 dark:border-zinc-800 dark:bg-zinc-900"
                        :style="{
                            width: `${sidebarWidth}px`,
                            maxWidth: '100%',
                            maxHeight: 'calc(100vh - 170px)',
                        }"
                    >
                        <!-- Inspector Header -->
                        <div
                            class="flex items-center justify-between border-b border-zinc-100 px-4 py-3 dark:border-zinc-800"
                        >
                            <div class="flex items-center gap-2">
                                <Sliders
                                    class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <h2
                                    class="text-xs font-black uppercase tracking-wider text-zinc-900 dark:text-white"
                                >
                                    Inspektor Konten Web
                                </h2>
                            </div>
                            <span
                                class="rounded-full bg-emerald-500/10 px-2 py-0.5 text-[10px] font-bold text-emerald-600 dark:text-emerald-400"
                            >
                                ● Klik Elemen di Kanan
                            </span>
                        </div>

                        <!-- Accordion List with Scroll -->
                        <div class="flex-1 space-y-2 overflow-y-auto p-3">
                            <!-- ======================================================== -->
                            <!-- TAB 1: MENU HALAMAN UTAMA (LANDING PAGE)                 -->
                            <!-- ======================================================== -->
                            <div
                                v-show="activeCmsTab === 'landing'"
                                class="space-y-2"
                            >
                                <!-- Accordion 1: Video Latar Belakang & Media File -->
                                <div
                                    id="accordion-hero_video"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'hero_video'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('hero_video')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Video
                                                class="h-4 w-4 text-rose-500"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >1. Video Latar Hero</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'hero_video'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'hero_video'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <!-- Video File Upload / URL -->
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Berkas Video Latar (.mp4 / .mov
                                                / .webm / .ogg)
                                            </label>
                                            <div
                                                class="mt-1 flex items-center gap-2"
                                            >
                                                <input
                                                    id="input-hero_video_url"
                                                    v-model="
                                                        form.settings
                                                            .hero_video_url
                                                    "
                                                    type="text"
                                                    placeholder="Contoh: /videos/hero-bg.mp4 atau video .mov"
                                                    class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                                />
                                                <label
                                                    class="inline-flex flex-shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-100 px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                >
                                                    <Upload
                                                        class="h-3.5 w-3.5"
                                                    />
                                                    <span
                                                        v-if="
                                                            isUploading ===
                                                            'hero_video_url'
                                                        "
                                                        >...</span
                                                    >
                                                    <span
                                                        v-else
                                                        class="hidden sm:inline"
                                                        >Upload Video</span
                                                    >
                                                    <input
                                                        type="file"
                                                        accept="video/mp4,video/quicktime,.mov,video/webm,video/ogg,.ogg"
                                                        class="hidden"
                                                        :disabled="
                                                            isUploading !== null
                                                        "
                                                        @change="
                                                            (e) =>
                                                                uploadFile(
                                                                    e,
                                                                    'hero_video_url',
                                                                )
                                                        "
                                                    />
                                                </label>
                                            </div>
                                            <p
                                                v-if="uploadError"
                                                class="mt-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-medium text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300"
                                            >
                                                {{ uploadError }}
                                            </p>
                                        </div>

                                        <!-- Overlay Darkness Slider -->
                                        <div>
                                            <div
                                                class="flex items-center justify-between text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                <span
                                                    >Tingkat Kegelapan Lapisan
                                                    Hitam (Overlay)</span
                                                >
                                                <span
                                                    class="font-mono text-[#1B4D20] dark:text-[#F5B800]"
                                                    >{{
                                                        form.settings
                                                            .hero_overlay_opacity
                                                    }}%</span
                                                >
                                            </div>
                                            <input
                                                id="input-hero_overlay_opacity"
                                                v-model="
                                                    form.settings
                                                        .hero_overlay_opacity
                                                "
                                                type="range"
                                                min="20"
                                                max="95"
                                                class="mt-2 h-2 w-full cursor-pointer appearance-none rounded-lg bg-zinc-200 accent-[#1B4D20] dark:bg-zinc-700 dark:accent-[#F5B800]"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 2: Hero Banner & Headline -->
                                <div
                                    id="accordion-hero"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'hero'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('hero')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Sparkles
                                                class="h-4 w-4 text-[#F5B800]"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >2. Judul & Deskripsi Hero</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'hero'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'hero'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Headline Utama</label
                                            >
                                            <input
                                                id="input-hero_title"
                                                v-model="
                                                    form.settings.hero_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Aksen Judul Emas (Wavy
                                                Underline)</label
                                            >
                                            <input
                                                id="input-hero_title_accent"
                                                v-model="
                                                    form.settings
                                                        .hero_title_accent
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800]"
                                            />
                                        </div>

                                        <!-- TipTap Rich Editor for Hero Description -->
                                        <div>
                                            <div
                                                class="mb-1 flex items-center justify-between"
                                            >
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >
                                                    Deskripsi Hero (TipTap Rich
                                                    Editor)
                                                </label>
                                                <span
                                                    class="text-[9px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                >
                                                    Bisa Bold, Italic & List
                                                </span>
                                            </div>
                                            <div id="input-hero_description">
                                                <TipTapRichEditor
                                                    v-model="
                                                        form.settings
                                                            .hero_description
                                                    "
                                                    placeholder="Tuliskan kalimat pengantar hero..."
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 3: Tombol Akses Cepat -->
                                <div
                                    id="accordion-quick_access"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'quick_access'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('quick_access')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Compass
                                                class="h-4 w-4 text-emerald-600"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >3. Tombol Akses Cepat</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'quick_access'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'quick_access'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Label Akses Cepat</label
                                            >
                                            <input
                                                id="input-hero_quick_access_label"
                                                v-model="
                                                    form.settings
                                                        .hero_quick_access_label
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Tombol 1 Teks</label
                                                >
                                                <input
                                                    id="input-hero_btn1_text"
                                                    v-model="
                                                        form.settings
                                                            .hero_btn1_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Tombol 2 Teks</label
                                                >
                                                <input
                                                    id="input-hero_btn2_text"
                                                    v-model="
                                                        form.settings
                                                            .hero_btn2_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Tombol 3 Teks</label
                                                >
                                                <input
                                                    id="input-hero_btn3_text"
                                                    v-model="
                                                        form.settings
                                                            .hero_btn3_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Tombol 4 Teks</label
                                                >
                                                <input
                                                    id="input-hero_btn4_text"
                                                    v-model="
                                                        form.settings
                                                            .hero_btn4_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >Tautan Tombol 4</label
                                            >
                                            <input
                                                id="input-hero_btn4_url"
                                                v-model="
                                                    form.settings.hero_btn4_url
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 4: Kartu Bintang & Pengalaman -->
                                <div
                                    id="accordion-card"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'card'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('card')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Star
                                                class="h-4 w-4 text-amber-500"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >4. Kartu Generasi (Kanan
                                                Bawah)</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'card'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'card'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Jumlah Bintang (1 -
                                                    5)</label
                                                >
                                                <input
                                                    id="input-hero_card_stars"
                                                    v-model="
                                                        form.settings
                                                            .hero_card_stars
                                                    "
                                                    type="number"
                                                    min="1"
                                                    max="5"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Judul Kartu</label
                                                >
                                                <input
                                                    id="input-hero_card_title"
                                                    v-model="
                                                        form.settings
                                                            .hero_card_title
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Subjudul Emas</label
                                            >
                                            <input
                                                id="input-hero_card_subtitle"
                                                v-model="
                                                    form.settings
                                                        .hero_card_subtitle
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Ringkas</label
                                            >
                                            <textarea
                                                id="input-hero_card_desc"
                                                v-model="
                                                    form.settings.hero_card_desc
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 5: Bagan Statistik & Indikator Scroll -->
                                <div
                                    id="accordion-stats"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'stats'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('stats')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Users
                                                class="h-4 w-4 text-emerald-600"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >5. Bagan Statistik &
                                                Scroll</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'stats'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'stats'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Teks Indikator Scroll</label
                                            >
                                            <input
                                                id="input-hero_scroll_text"
                                                v-model="
                                                    form.settings
                                                        .hero_scroll_text
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 1 Nilai</label
                                                >
                                                <input
                                                    id="input-stat_verified_wargi"
                                                    v-model="
                                                        form.settings
                                                            .stat_verified_wargi
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 1 Label</label
                                                >
                                                <input
                                                    id="input-stat_members_label"
                                                    v-model="
                                                        form.settings
                                                            .stat_members_label
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 2 Nilai</label
                                                >
                                                <input
                                                    id="input-stat_records_percent"
                                                    v-model="
                                                        form.settings
                                                            .stat_records_percent
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 2 Label</label
                                                >
                                                <input
                                                    id="input-stat_records_label"
                                                    v-model="
                                                        form.settings
                                                            .stat_records_label
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 3 Nilai</label
                                                >
                                                <input
                                                    id="input-stat_generations_count"
                                                    v-model="
                                                        form.settings
                                                            .stat_generations_count
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 3 Label</label
                                                >
                                                <input
                                                    id="input-stat_generations_label"
                                                    v-model="
                                                        form.settings
                                                            .stat_generations_label
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 4 Nilai</label
                                                >
                                                <input
                                                    id="input-stat_branches_count"
                                                    v-model="
                                                        form.settings
                                                            .stat_branches_count
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Bagan 4 Label</label
                                                >
                                                <input
                                                    id="input-stat_branches_label"
                                                    v-model="
                                                        form.settings
                                                            .stat_branches_label
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 6: Pilar & Visi Editorial (Section Merawat Ikatan) -->
                                <div
                                    id="accordion-intro"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'intro'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('intro')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Layers
                                                class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >6. Pilar & Visi (Merawat
                                                Ikatan)</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'intro'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'intro'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <!-- Judul Utama & Aksen -->
                                        <div class="grid grid-cols-2 gap-2">
                                            <div class="col-span-2">
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >
                                                    Judul Baris 1
                                                </label>
                                                <input
                                                    id="input-intro_title"
                                                    v-model="
                                                        form.settings
                                                            .intro_title
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >
                                                    Judul Baris 2
                                                </label>
                                                <input
                                                    id="input-intro_title_sub"
                                                    v-model="
                                                        form.settings
                                                            .intro_title_sub
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >
                                                    Aksen Emas
                                                </label>
                                                <input
                                                    id="input-intro_title_accent"
                                                    v-model="
                                                        form.settings
                                                            .intro_title_accent
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-[#b88a00] focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-[#F5B800]"
                                                />
                                            </div>
                                        </div>

                                        <!-- Deskripsi Editorial -->
                                        <div>
                                            <label
                                                class="mb-1 block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Deskripsi Editorial (TipTap Rich
                                                Editor)
                                            </label>
                                            <div id="input-intro_description">
                                                <TipTapRichEditor
                                                    v-model="
                                                        form.settings
                                                            .intro_description
                                                    "
                                                    placeholder="Tuliskan narasi visi..."
                                                />
                                            </div>
                                        </div>

                                        <!-- Divider: 3 Kartu Pilar -->
                                        <div
                                            class="border-t border-zinc-200/80 pt-2 dark:border-zinc-700"
                                        >
                                            <div
                                                class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                            >
                                                3 Kartu Sorotan Pilar
                                            </div>
                                        </div>

                                        <!-- Kartu 1 -->
                                        <div
                                            class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="mb-2 flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-zinc-900 dark:text-white"
                                                    >Kartu 1</span
                                                >
                                                <IconPicker
                                                    v-model="
                                                        form.settings
                                                            .intro_card1_icon
                                                    "
                                                />
                                            </div>
                                            <div class="space-y-1.5">
                                                <input
                                                    id="input-intro_card1_title"
                                                    v-model="
                                                        form.settings
                                                            .intro_card1_title
                                                    "
                                                    type="text"
                                                    placeholder="Judul Kartu 1"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <textarea
                                                    id="input-intro_card1_desc"
                                                    v-model="
                                                        form.settings
                                                            .intro_card1_desc
                                                    "
                                                    rows="2"
                                                    placeholder="Deskripsi Kartu 1"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Kartu 2 -->
                                        <div
                                            class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="mb-2 flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-zinc-900 dark:text-white"
                                                    >Kartu 2</span
                                                >
                                                <IconPicker
                                                    v-model="
                                                        form.settings
                                                            .intro_card2_icon
                                                    "
                                                />
                                            </div>
                                            <div class="space-y-1.5">
                                                <input
                                                    id="input-intro_card2_title"
                                                    v-model="
                                                        form.settings
                                                            .intro_card2_title
                                                    "
                                                    type="text"
                                                    placeholder="Judul Kartu 2"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <textarea
                                                    id="input-intro_card2_desc"
                                                    v-model="
                                                        form.settings
                                                            .intro_card2_desc
                                                    "
                                                    rows="2"
                                                    placeholder="Deskripsi Kartu 2"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Kartu 3 -->
                                        <div
                                            class="rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="mb-2 flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-zinc-900 dark:text-white"
                                                    >Kartu 3</span
                                                >
                                                <IconPicker
                                                    v-model="
                                                        form.settings
                                                            .intro_card3_icon
                                                    "
                                                />
                                            </div>
                                            <div class="space-y-1.5">
                                                <input
                                                    id="input-intro_card3_title"
                                                    v-model="
                                                        form.settings
                                                            .intro_card3_title
                                                    "
                                                    type="text"
                                                    placeholder="Judul Kartu 3"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <textarea
                                                    id="input-intro_card3_desc"
                                                    v-model="
                                                        form.settings
                                                            .intro_card3_desc
                                                    "
                                                    rows="2"
                                                    placeholder="Deskripsi Kartu 3"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 7: Pohon Silsilah (Diagram & Panduan) -->
                                <div
                                    id="accordion-tree"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'tree'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('tree')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <TreeDeciduous
                                                class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >7. Pohon Silsilah (Diagram &
                                                Panduan)</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'tree'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'tree'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <!-- Banner Akses Cepat ke Master Silsilah -->
                                        <div
                                            class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-3 dark:border-emerald-900/50 dark:bg-emerald-950/40"
                                        >
                                            <div
                                                class="flex items-start justify-between gap-2"
                                            >
                                                <div
                                                    class="text-[11px] text-zinc-700 dark:text-zinc-300"
                                                >
                                                    <strong
                                                        class="font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                        >Master Silsilah
                                                        Lengkap:</strong
                                                    >
                                                    Kelola database pohon
                                                    keluarga secara menyeluruh
                                                    (tambah anggota, era,
                                                    riwayat & cabang) di modul
                                                    data silsilah.
                                                </div>
                                                <a
                                                    :href="
                                                        route(
                                                            'superadmin.silsilah.index',
                                                        )
                                                    "
                                                    target="_blank"
                                                    class="shadow-xs inline-flex shrink-0 items-center gap-1 rounded-lg bg-[#1B4D20] px-2.5 py-1 text-[10px] font-bold text-white hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                                >
                                                    <span>Buka Master</span>
                                                    <ExternalLink
                                                        class="h-3 w-3"
                                                    />
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Bagian 1: Header Section & Tab -->
                                        <div
                                            class="border-b border-zinc-200/80 pb-2 dark:border-zinc-700"
                                        >
                                            <div
                                                class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                            >
                                                Header & Kontrol Diagram
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Label Badge Kategori</label
                                            >
                                            <input
                                                id="input-tree_badge"
                                                v-model="
                                                    form.settings.tree_badge
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Utama Diagram</label
                                            >
                                            <input
                                                id="input-tree_title"
                                                v-model="
                                                    form.settings.tree_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Keterangan Subjudul</label
                                            >
                                            <textarea
                                                id="input-tree_subtitle"
                                                v-model="
                                                    form.settings.tree_subtitle
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div class="col-span-2">
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Judul Status Kosong</label
                                                >
                                                <input
                                                    v-model="
                                                        form.settings
                                                            .tree_empty_title
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div class="col-span-2">
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Keterangan Status
                                                    Kosong</label
                                                >
                                                <textarea
                                                    v-model="
                                                        form.settings
                                                            .tree_empty_subtitle
                                                    "
                                                    rows="1"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Bagian 2: Panduan Membaca Diagram (4 Langkah) -->
                                        <div
                                            class="border-t border-zinc-200/80 pt-3 dark:border-zinc-700"
                                        >
                                            <div
                                                class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                            >
                                                Kotak Panduan Membaca (4
                                                Langkah)
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Kotak Panduan</label
                                            >
                                            <input
                                                id="input-tree_guide_title"
                                                v-model="
                                                    form.settings
                                                        .tree_guide_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <!-- Langkah 1 & 2 -->
                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[10px] font-bold text-zinc-800 dark:text-zinc-200"
                                            >
                                                Langkah 1 & 2
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-500"
                                                        >Label 1</label
                                                    >
                                                    <input
                                                        v-model="
                                                            form.settings
                                                                .tree_step1_label
                                                        "
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-500"
                                                        >Label 2</label
                                                    >
                                                    <input
                                                        v-model="
                                                            form.settings
                                                                .tree_step2_label
                                                        "
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[9px] font-bold text-zinc-500"
                                                    >Penjelasan Langkah 1</label
                                                >
                                                <textarea
                                                    v-model="
                                                        form.settings
                                                            .tree_step1_desc
                                                    "
                                                    rows="1"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[9px] font-bold text-zinc-500"
                                                    >Penjelasan Langkah 2</label
                                                >
                                                <textarea
                                                    v-model="
                                                        form.settings
                                                            .tree_step2_desc
                                                    "
                                                    rows="1"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Langkah 3 & 4 -->
                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[10px] font-bold text-zinc-800 dark:text-zinc-200"
                                            >
                                                Langkah 3 & 4
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-500"
                                                        >Label 3</label
                                                    >
                                                    <input
                                                        v-model="
                                                            form.settings
                                                                .tree_step3_label
                                                        "
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-500"
                                                        >Label 4</label
                                                    >
                                                    <input
                                                        v-model="
                                                            form.settings
                                                                .tree_step4_label
                                                        "
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[9px] font-bold text-zinc-500"
                                                    >Penjelasan Langkah 3</label
                                                >
                                                <textarea
                                                    v-model="
                                                        form.settings
                                                            .tree_step3_desc
                                                    "
                                                    rows="1"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[9px] font-bold text-zinc-500"
                                                    >Penjelasan Langkah 4</label
                                                >
                                                <textarea
                                                    v-model="
                                                        form.settings
                                                            .tree_step4_desc
                                                    "
                                                    rows="1"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white p-1.5 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Bagian 3: Node Silsilah Utama di Beranda -->
                                        <div
                                            class="flex items-center justify-between border-t border-zinc-200/80 pt-3 dark:border-zinc-700"
                                        >
                                            <div
                                                class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                            >
                                                Node Silsilah Utama (Pratinjau
                                                Beranda)
                                            </div>
                                            <button
                                                v-if="hasSavedTreePositions"
                                                type="button"
                                                class="inline-flex items-center gap-1 rounded-lg border border-zinc-200 bg-white px-2 py-0.5 text-[10px] font-bold text-zinc-600 transition hover:border-amber-400 hover:text-amber-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                title="Kembalikan koordinat tata letak kartu silsilah ke posisi awal simetris"
                                                @click="
                                                    resetCustomTreePositions
                                                "
                                            >
                                                <RotateCcw
                                                    class="h-2.5 w-2.5"
                                                />
                                                <span>Reset Posisi</span>
                                            </button>
                                        </div>

                                        <!-- Gen 1 (Akar) -->
                                        <div
                                            id="card-tree_root"
                                            class="space-y-2 rounded-xl border border-emerald-200 bg-emerald-50/50 p-2.5 dark:border-emerald-900/60 dark:bg-emerald-950/30"
                                        >
                                            <div
                                                class="flex items-center justify-between gap-2"
                                            >
                                                <span
                                                    class="text-[11px] font-black text-[#1B4D20] dark:text-[#52c25e]"
                                                    >Generasi 1 (Akar)</span
                                                >
                                                <input
                                                    v-model="
                                                        form.settings
                                                            .tree_root_badge
                                                    "
                                                    type="text"
                                                    placeholder="Badge Generasi"
                                                    class="w-32 rounded-lg border border-zinc-300 bg-white px-2 py-0.5 text-[10px] font-bold text-zinc-800 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                />
                                            </div>

                                            <!-- Foto Avatar Leluhur -->
                                            <div>
                                                <label
                                                    class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Foto Tokoh / Avatar
                                                    Leluhur</label
                                                >
                                                <div
                                                    class="mt-1 flex items-center gap-2"
                                                >
                                                    <div
                                                        v-if="
                                                            form.settings
                                                                .tree_root_photo
                                                        "
                                                        class="relative h-8 w-8 shrink-0 overflow-hidden rounded-full border border-amber-300 ring-2 ring-[#F5B800]"
                                                    >
                                                        <img
                                                            :src="
                                                                form.settings
                                                                    .tree_root_photo
                                                            "
                                                            alt="Foto Generasi 1"
                                                            class="h-full w-full object-cover"
                                                        />
                                                    </div>
                                                    <input
                                                        v-model="
                                                            form.settings
                                                                .tree_root_photo
                                                        "
                                                        type="text"
                                                        placeholder="URL Foto atau upload..."
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <label
                                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded-lg border border-zinc-200 bg-zinc-100 px-2 py-1 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    >
                                                        <Upload
                                                            class="h-3 w-3"
                                                        />
                                                        <span
                                                            v-if="
                                                                isUploading ===
                                                                'tree_root_photo'
                                                            "
                                                            >...</span
                                                        >
                                                        <span v-else
                                                            >Upload</span
                                                        >
                                                        <input
                                                            type="file"
                                                            accept="image/*"
                                                            class="hidden"
                                                            :disabled="
                                                                isUploading !==
                                                                null
                                                            "
                                                            @change="
                                                                (e) =>
                                                                    uploadFile(
                                                                        e,
                                                                        'tree_root_photo',
                                                                    )
                                                            "
                                                        />
                                                    </label>
                                                    <button
                                                        v-if="
                                                            form.settings
                                                                .tree_root_photo
                                                        "
                                                        type="button"
                                                        class="shrink-0 rounded-lg border border-rose-200 px-2 py-1 text-[10px] font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400"
                                                        title="Hapus foto tokoh"
                                                        @click="
                                                            form.settings.tree_root_photo =
                                                                ''
                                                        "
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Nama Tokoh</label
                                                    >
                                                    <input
                                                        id="input-tree_root_name"
                                                        v-model="
                                                            form.settings
                                                                .tree_root_name
                                                        "
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Gelar / Alias</label
                                                    >
                                                    <input
                                                        v-model="
                                                            form.settings
                                                                .tree_root_alias
                                                        "
                                                        type="text"
                                                        placeholder="Opsional"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Pasangan</label
                                                    >
                                                    <input
                                                        v-model="
                                                            form.settings
                                                                .tree_root_spouse
                                                        "
                                                        type="text"
                                                        placeholder="Opsional"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Jenis Kelamin</label
                                                    >
                                                    <select
                                                        v-model="
                                                            form.settings
                                                                .tree_root_gender
                                                        "
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >
                                                        <option value="male">
                                                            Laki-laki
                                                        </option>
                                                        <option value="female">
                                                            Perempuan
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Gen 2 (Anak 1, 2, 3) -->
                                        <div
                                            class="space-y-3 rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[11px] font-black text-zinc-800 dark:text-zinc-200"
                                            >
                                                Generasi 2 (3 Anak)
                                            </div>

                                            <div
                                                v-for="item in treeGen2Fields"
                                                :id="`card-${item.prefix}`"
                                                :key="item.prefix"
                                                class="space-y-1.5 rounded-lg border border-zinc-200/70 bg-white p-2 dark:border-zinc-700 dark:bg-zinc-800/80"
                                            >
                                                <div
                                                    class="grid grid-cols-2 gap-2"
                                                >
                                                    <div>
                                                        <label
                                                            class="block text-[9px] font-bold text-zinc-500"
                                                            >{{
                                                                item.label
                                                            }}</label
                                                        >
                                                        <input
                                                            :id="`input-${item.prefix}_name`"
                                                            :value="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_name`,
                                                                )
                                                            "
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            @input="
                                                                (e) =>
                                                                    setTreeSettingVal(
                                                                        `${item.prefix}_name`,
                                                                        (
                                                                            e.target as HTMLInputElement
                                                                        ).value,
                                                                    )
                                                            "
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[9px] font-bold text-zinc-500"
                                                            >{{
                                                                item.aliasLabel
                                                            }}</label
                                                        >
                                                        <input
                                                            :value="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_alias`,
                                                                )
                                                            "
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            @input="
                                                                (e) =>
                                                                    setTreeSettingVal(
                                                                        `${item.prefix}_alias`,
                                                                        (
                                                                            e.target as HTMLInputElement
                                                                        ).value,
                                                                    )
                                                            "
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[9px] font-bold text-zinc-500"
                                                            >Pasangan
                                                            (Opsional)</label
                                                        >
                                                        <input
                                                            :value="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_spouse`,
                                                                )
                                                            "
                                                            type="text"
                                                            placeholder="Nama pasangan..."
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            @input="
                                                                (e) =>
                                                                    setTreeSettingVal(
                                                                        `${item.prefix}_spouse`,
                                                                        (
                                                                            e.target as HTMLInputElement
                                                                        ).value,
                                                                    )
                                                            "
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[9px] font-bold text-zinc-500"
                                                            >Jenis
                                                            Kelamin</label
                                                        >
                                                        <select
                                                            :value="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_gender`,
                                                                ) || 'male'
                                                            "
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] font-semibold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            @change="
                                                                (e) =>
                                                                    setTreeSettingVal(
                                                                        `${item.prefix}_gender`,
                                                                        (
                                                                            e.target as HTMLSelectElement
                                                                        ).value,
                                                                    )
                                                            "
                                                        >
                                                            <option
                                                                value="male"
                                                            >
                                                                Laki-laki
                                                            </option>
                                                            <option
                                                                value="female"
                                                            >
                                                                Perempuan
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 pt-0.5"
                                                >
                                                    <div
                                                        v-if="
                                                            getTreeSettingVal(
                                                                `${item.prefix}_photo`,
                                                            )
                                                        "
                                                        class="relative h-6 w-6 shrink-0 overflow-hidden rounded-full border border-emerald-300 ring-1 ring-[#1B4D20]"
                                                    >
                                                        <img
                                                            :src="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_photo`,
                                                                )
                                                            "
                                                            :alt="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_name`,
                                                                ) || item.label
                                                            "
                                                            class="h-full w-full object-cover"
                                                        />
                                                    </div>
                                                    <input
                                                        :value="
                                                            getTreeSettingVal(
                                                                `${item.prefix}_photo`,
                                                            )
                                                        "
                                                        type="text"
                                                        :placeholder="
                                                            item.photoPlaceholder
                                                        "
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-0.5 text-[11px] text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        @input="
                                                            (e) =>
                                                                setTreeSettingVal(
                                                                    `${item.prefix}_photo`,
                                                                    (
                                                                        e.target as HTMLInputElement
                                                                    ).value,
                                                                )
                                                        "
                                                    />
                                                    <label
                                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded-md border border-zinc-200 bg-zinc-100 px-2 py-0.5 text-[10px] font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    >
                                                        <Upload
                                                            class="h-2.5 w-2.5"
                                                        />
                                                        <span
                                                            v-if="
                                                                isUploading ===
                                                                `${item.prefix}_photo`
                                                            "
                                                            >...</span
                                                        >
                                                        <span v-else
                                                            >Upload</span
                                                        >
                                                        <input
                                                            type="file"
                                                            accept="image/*"
                                                            class="hidden"
                                                            :disabled="
                                                                isUploading !==
                                                                null
                                                            "
                                                            @change="
                                                                (e) =>
                                                                    uploadTreePhoto(
                                                                        e,
                                                                        `${item.prefix}_photo`,
                                                                    )
                                                            "
                                                        />
                                                    </label>
                                                    <button
                                                        v-if="
                                                            getTreeSettingVal(
                                                                `${item.prefix}_photo`,
                                                            )
                                                        "
                                                        type="button"
                                                        class="shrink-0 rounded-md border border-rose-200 px-1.5 py-0.5 text-[10px] font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400"
                                                        title="Hapus foto"
                                                        @click="
                                                            setTreeSettingVal(
                                                                `${item.prefix}_photo`,
                                                                '',
                                                            )
                                                        "
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Gen 3 (Cucu 1, 2, 3, 4) -->
                                        <div
                                            class="space-y-3 rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[11px] font-black text-zinc-800 dark:text-zinc-200"
                                            >
                                                Generasi 3 (4 Cucu)
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div
                                                    v-for="item in treeGen3Fields"
                                                    :id="`card-${item.prefix}`"
                                                    :key="item.prefix"
                                                    class="space-y-1 rounded-lg border border-zinc-200/70 bg-white p-1.5 dark:border-zinc-700 dark:bg-zinc-800/80"
                                                >
                                                    <label
                                                        class="block text-[9px] font-bold text-zinc-500"
                                                        >{{ item.label }}</label
                                                    >
                                                    <input
                                                        :id="`input-${item.prefix}_name`"
                                                        :value="
                                                            getTreeSettingVal(
                                                                `${item.prefix}_name`,
                                                            )
                                                        "
                                                        type="text"
                                                        placeholder="Nama"
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        @input="
                                                            (e) =>
                                                                setTreeSettingVal(
                                                                    `${item.prefix}_name`,
                                                                    (
                                                                        e.target as HTMLInputElement
                                                                    ).value,
                                                                )
                                                        "
                                                    />
                                                    <input
                                                        :value="
                                                            getTreeSettingVal(
                                                                `${item.prefix}_alias`,
                                                            )
                                                        "
                                                        type="text"
                                                        placeholder="Alias"
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-0.5 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                        @input="
                                                            (e) =>
                                                                setTreeSettingVal(
                                                                    `${item.prefix}_alias`,
                                                                    (
                                                                        e.target as HTMLInputElement
                                                                    ).value,
                                                                )
                                                        "
                                                    />
                                                    <input
                                                        :value="
                                                            getTreeSettingVal(
                                                                `${item.prefix}_spouse`,
                                                            )
                                                        "
                                                        type="text"
                                                        placeholder="Pasangan (opsional)"
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-0.5 text-[11px] text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                        @input="
                                                            (e) =>
                                                                setTreeSettingVal(
                                                                    `${item.prefix}_spouse`,
                                                                    (
                                                                        e.target as HTMLInputElement
                                                                    ).value,
                                                                )
                                                        "
                                                    />
                                                    <div
                                                        class="flex items-center gap-1 pt-0.5"
                                                    >
                                                        <div
                                                            v-if="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_photo`,
                                                                )
                                                            "
                                                            class="relative h-5 w-5 shrink-0 overflow-hidden rounded-full border border-amber-300 ring-1 ring-[#F5B800]"
                                                        >
                                                            <img
                                                                :src="
                                                                    getTreeSettingVal(
                                                                        `${item.prefix}_photo`,
                                                                    )
                                                                "
                                                                :alt="
                                                                    getTreeSettingVal(
                                                                        `${item.prefix}_name`,
                                                                    ) ||
                                                                    item.label
                                                                "
                                                                class="h-full w-full object-cover"
                                                            />
                                                        </div>
                                                        <label
                                                            class="inline-flex w-full cursor-pointer items-center justify-center gap-1 rounded border border-zinc-200 bg-zinc-100 py-0.5 text-[9px] font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                        >
                                                            <Upload
                                                                class="h-2 w-2"
                                                            />
                                                            <span
                                                                v-if="
                                                                    isUploading ===
                                                                    `${item.prefix}_photo`
                                                                "
                                                                >...</span
                                                            >
                                                            <span v-else
                                                                >Foto</span
                                                            >
                                                            <input
                                                                type="file"
                                                                accept="image/*"
                                                                class="hidden"
                                                                :disabled="
                                                                    isUploading !==
                                                                    null
                                                                "
                                                                @change="
                                                                    (e) =>
                                                                        uploadTreePhoto(
                                                                            e,
                                                                            `${item.prefix}_photo`,
                                                                        )
                                                                "
                                                            />
                                                        </label>
                                                        <button
                                                            v-if="
                                                                getTreeSettingVal(
                                                                    `${item.prefix}_photo`,
                                                                )
                                                            "
                                                            type="button"
                                                            class="shrink-0 rounded border border-rose-200 px-1.5 py-0.5 text-[9px] font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400"
                                                            title="Hapus foto"
                                                            @click="
                                                                setTreeSettingVal(
                                                                    `${item.prefix}_photo`,
                                                                    '',
                                                                )
                                                            "
                                                        >
                                                            ×
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Anggota Tambahan Kustom (Tersinkronisasi dengan Kanvas Silsilah) -->
                                        <div
                                            class="space-y-2.5 rounded-xl border border-zinc-200 bg-zinc-50/60 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="flex items-center justify-between gap-2"
                                            >
                                                <span
                                                    class="text-[11px] font-black text-zinc-800 dark:text-zinc-200"
                                                >
                                                    Anggota Tambahan ({{
                                                        form.settings
                                                            .tree_custom_nodes
                                                            ?.length || 0
                                                    }})
                                                </span>
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20] px-2 py-1 text-[10px] font-bold text-white hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#123616]"
                                                    @click="addCustomTreeNode"
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah</span>
                                                </button>
                                            </div>

                                            <p
                                                v-if="
                                                    !form.settings
                                                        .tree_custom_nodes ||
                                                    form.settings
                                                        .tree_custom_nodes
                                                        .length === 0
                                                "
                                                class="text-[10px] text-zinc-500 dark:text-zinc-400"
                                            >
                                                Anggota baru yang ditambah lewat
                                                kanvas Pohon Silsilah akan
                                                otomatis muncul dan dapat diedit
                                                di sini.
                                            </p>

                                            <div
                                                v-for="(cnode, cIdx) in form
                                                    .settings.tree_custom_nodes"
                                                :id="`card-tree_custom_${cnode.id}`"
                                                :key="cnode.id"
                                                class="space-y-1.5 rounded-lg border border-zinc-200 bg-white p-2 dark:border-zinc-700 dark:bg-zinc-800/80"
                                            >
                                                <div
                                                    class="flex items-center justify-between gap-2"
                                                >
                                                    <span
                                                        class="text-[9px] font-extrabold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                                    >
                                                        Gen
                                                        {{
                                                            cnode.generation ||
                                                            3
                                                        }}
                                                    </span>
                                                    <button
                                                        type="button"
                                                        class="text-rose-500 hover:text-rose-700"
                                                        aria-label="Hapus anggota tambahan"
                                                        @click="
                                                            removeCustomTreeNode(
                                                                cIdx,
                                                            )
                                                        "
                                                    >
                                                        <Trash2
                                                            class="h-3 w-3"
                                                        />
                                                    </button>
                                                </div>
                                                <div
                                                    class="grid grid-cols-2 gap-1.5"
                                                >
                                                    <input
                                                        :id="`input-tree_custom_${cnode.id}_name`"
                                                        v-model="cnode.name"
                                                        type="text"
                                                        placeholder="Nama lengkap"
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-xs font-bold text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <input
                                                        v-model="cnode.alias"
                                                        type="text"
                                                        placeholder="Peran / Alias"
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    />
                                                    <input
                                                        v-model="cnode.spouse"
                                                        type="text"
                                                        placeholder="Pasangan"
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    />
                                                    <select
                                                        v-model="cnode.gender"
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    >
                                                        <option value="male">
                                                            Laki-laki
                                                        </option>
                                                        <option value="female">
                                                            Perempuan
                                                        </option>
                                                    </select>
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 pt-0.5"
                                                >
                                                    <div
                                                        v-if="cnode.photo"
                                                        class="relative h-5 w-5 shrink-0 overflow-hidden rounded-full border border-emerald-300 ring-1 ring-[#1B4D20]"
                                                    >
                                                        <img
                                                            :src="cnode.photo"
                                                            :alt="cnode.name"
                                                            class="h-full w-full object-cover"
                                                        />
                                                    </div>
                                                    <input
                                                        v-model="cnode.photo"
                                                        type="text"
                                                        placeholder="URL Foto..."
                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-0.5 text-[11px] text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <label
                                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded border border-zinc-200 bg-zinc-100 px-2 py-0.5 text-[9px] font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    >
                                                        <Upload
                                                            class="h-2.5 w-2.5"
                                                        />
                                                        <span>Foto</span>
                                                        <input
                                                            type="file"
                                                            accept="image/*"
                                                            class="hidden"
                                                            :disabled="
                                                                isUploading !==
                                                                null
                                                            "
                                                            @change="
                                                                (e) =>
                                                                    uploadCustomTreePhoto(
                                                                        e,
                                                                        cIdx,
                                                                    )
                                                            "
                                                        />
                                                    </label>
                                                    <button
                                                        v-if="cnode.photo"
                                                        type="button"
                                                        class="shrink-0 rounded border border-rose-200 px-1.5 py-0.5 text-[9px] font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400"
                                                        @click="
                                                            cnode.photo = ''
                                                        "
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 8: Tanya Jawab (FAQ) & Layanan Anggota -->
                                <div
                                    id="accordion-faq"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'faq'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('faq')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <HelpCircle
                                                class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >8. Tanya Jawab (FAQ) &
                                                Layanan</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'faq'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'faq'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <!-- Banner Akses Cepat ke Master Data FAQ -->
                                        <div
                                            class="rounded-xl border border-emerald-200 bg-emerald-50/80 p-3 dark:border-emerald-900/50 dark:bg-emerald-950/40"
                                        >
                                            <div
                                                class="flex items-start justify-between gap-2"
                                            >
                                                <div
                                                    class="text-[11px] text-zinc-700 dark:text-zinc-300"
                                                >
                                                    <strong
                                                        class="font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                        >Master Tanya
                                                        Jawab:</strong
                                                    >
                                                    Kelola, tambah, urutkan, dan
                                                    sunting seluruh daftar
                                                    pertanyaan & jawaban di
                                                    modul master FAQ.
                                                </div>
                                                <a
                                                    :href="
                                                        route(
                                                            'superadmin.faq.index',
                                                        )
                                                    "
                                                    target="_blank"
                                                    class="shadow-xs inline-flex shrink-0 items-center gap-1 rounded-lg bg-[#1B4D20] px-2.5 py-1 text-[10px] font-bold text-white hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                                >
                                                    <span>Buka Master FAQ</span>
                                                    <ExternalLink
                                                        class="h-3 w-3"
                                                    />
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Section 1: Header Tanya Jawab -->
                                        <div
                                            class="border-b border-zinc-200/80 pb-2 dark:border-zinc-700"
                                        >
                                            <div
                                                class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                            >
                                                Teks Header Tanya Jawab
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Label Badge Atas</label
                                            >
                                            <input
                                                id="input-faq_badge"
                                                v-model="
                                                    form.settings.faq_badge
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Utama</label
                                            >
                                            <input
                                                id="input-faq_title"
                                                v-model="
                                                    form.settings.faq_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Pengantar</label
                                            >
                                            <textarea
                                                id="input-faq_description"
                                                v-model="
                                                    form.settings
                                                        .faq_description
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Teks Tombol Semua
                                                    FAQ</label
                                                >
                                                <input
                                                    id="input-faq_btn_text"
                                                    v-model="
                                                        form.settings
                                                            .faq_btn_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Tautan Tombol FAQ</label
                                                >
                                                <input
                                                    id="input-faq_btn_url"
                                                    v-model="
                                                        form.settings
                                                            .faq_btn_url
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Section 2: 5 Butir Tanya Jawab Beranda (Preview) -->
                                        <div
                                            class="border-t border-zinc-200/80 pt-3 dark:border-zinc-700"
                                        >
                                            <div
                                                class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                            >
                                                5 Butir Tanya Jawab Beranda
                                            </div>
                                        </div>

                                        <div class="space-y-3">
                                            <!-- Butir 1 -->
                                            <div
                                                class="rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-700 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="mb-2 text-[11px] font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                >
                                                    Butir FAQ #1
                                                </div>
                                                <div class="space-y-2">
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Pertanyaan
                                                            #1</label
                                                        >
                                                        <input
                                                            id="input-faq_item_1_q"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_1_q
                                                            "
                                                            type="text"
                                                            placeholder="Contoh: Apa itu platform Silsilah Keluarga KWS?"
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Jawaban #1</label
                                                        >
                                                        <textarea
                                                            id="input-faq_item_1_a"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_1_a
                                                            "
                                                            rows="2"
                                                            placeholder="Tuliskan jawaban..."
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        ></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Butir 2 -->
                                            <div
                                                class="rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-700 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="mb-2 text-[11px] font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                >
                                                    Butir FAQ #2
                                                </div>
                                                <div class="space-y-2">
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Pertanyaan
                                                            #2</label
                                                        >
                                                        <input
                                                            id="input-faq_item_2_q"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_2_q
                                                            "
                                                            type="text"
                                                            placeholder="Contoh: Siapa saja yang tergolong sebagai Wargi Sukapura?"
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Jawaban #2</label
                                                        >
                                                        <textarea
                                                            id="input-faq_item_2_a"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_2_a
                                                            "
                                                            rows="2"
                                                            placeholder="Tuliskan jawaban..."
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        ></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Butir 3 -->
                                            <div
                                                class="rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-700 dark:bg-zinc-800/40"
                                                id="input-faq_item_3_container"
                                            >
                                                <div
                                                    class="mb-2 text-[11px] font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                >
                                                    Butir FAQ #3
                                                </div>
                                                <div class="space-y-2">
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Pertanyaan
                                                            #3</label
                                                        >
                                                        <input
                                                            id="input-faq_item_3_q"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_3_q
                                                            "
                                                            type="text"
                                                            placeholder="Contoh: Bagaimana cara mendaftarkan diri atau keluarga ke dalam silsilah?"
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Jawaban #3</label
                                                        >
                                                        <textarea
                                                            id="input-faq_item_3_a"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_3_a
                                                            "
                                                            rows="2"
                                                            placeholder="Tuliskan jawaban..."
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        ></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Butir 4 -->
                                            <div
                                                class="rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-700 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="mb-2 text-[11px] font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                >
                                                    Butir FAQ #4
                                                </div>
                                                <div class="space-y-2">
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Pertanyaan
                                                            #4</label
                                                        >
                                                        <input
                                                            id="input-faq_item_4_q"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_4_q
                                                            "
                                                            type="text"
                                                            placeholder="Contoh: Berapa lama proses verifikasi akun wargi baru?"
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Jawaban #4</label
                                                        >
                                                        <textarea
                                                            id="input-faq_item_4_a"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_4_a
                                                            "
                                                            rows="2"
                                                            placeholder="Tuliskan jawaban..."
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        ></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Butir 5 -->
                                            <div
                                                class="rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-700 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="mb-2 text-[11px] font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                >
                                                    Butir FAQ #5
                                                </div>
                                                <div class="space-y-2">
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Pertanyaan
                                                            #5</label
                                                        >
                                                        <input
                                                            id="input-faq_item_5_q"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_5_q
                                                            "
                                                            type="text"
                                                            placeholder="Contoh: Apakah data silsilah dan kontak wargi aman?"
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Jawaban #5</label
                                                        >
                                                        <textarea
                                                            id="input-faq_item_5_a"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_5_a
                                                            "
                                                            rows="2"
                                                            placeholder="Tuliskan jawaban..."
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        ></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div
                                                id="input-faq_item_6_container"
                                                class="rounded-2xl border border-zinc-200/80 bg-zinc-50/50 p-3 transition-colors dark:border-zinc-700 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="mb-2 text-[11px] font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                >
                                                    Butir FAQ #6
                                                </div>
                                                <div class="space-y-2">
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Pertanyaan
                                                            #6</label
                                                        >
                                                        <input
                                                            id="input-faq_item_6_q"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_6_q
                                                            "
                                                            type="text"
                                                            placeholder="Contoh: Bagaimana Cara agar saya bisa terdaftar dalam pohon keluarga?"
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                            >Jawaban #6</label
                                                        >
                                                        <textarea
                                                            id="input-faq_item_6_a"
                                                            v-model="
                                                                form.settings
                                                                    .faq_item_6_a
                                                            "
                                                            rows="2"
                                                            placeholder="Tuliskan jawaban..."
                                                            class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        ></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Section 3: Kartu Layanan Anggota (Kanan) -->
                                        <div
                                            class="border-t border-zinc-200/80 pt-3 dark:border-zinc-700"
                                        >
                                            <div
                                                class="text-[11px] font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                                            >
                                                Kartu Aksi Layanan Anggota
                                                (Kanan)
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Badge Kartu Layanan</label
                                            >
                                            <input
                                                id="input-faq_cta_badge"
                                                v-model="
                                                    form.settings.faq_cta_badge
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Kartu Layanan</label
                                            >
                                            <input
                                                id="input-faq_cta_title"
                                                v-model="
                                                    form.settings.faq_cta_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Ajakan</label
                                            >
                                            <textarea
                                                id="input-faq_cta_desc"
                                                v-model="
                                                    form.settings.faq_cta_desc
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Teks Tombol WhatsApp</label
                                                >
                                                <input
                                                    id="input-faq_cta_btn1_text"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn1_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Nomor WA Khusus
                                                    (Opsional)</label
                                                >
                                                <input
                                                    id="input-faq_cta_btn1_url"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn1_url
                                                    "
                                                    type="text"
                                                    placeholder="Biarkan kosong untuk pakai default"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Template Pesan Otomatis WhatsApp -->
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >Template Pesan WhatsApp
                                                (Otomatis Muncul Saat
                                                Diklik)</label
                                            >
                                            <textarea
                                                id="input-faq_cta_btn1_message"
                                                v-model="
                                                    form.settings
                                                        .faq_cta_btn1_message
                                                "
                                                rows="2"
                                                placeholder="Tulis pesan template otomatis yang akan terisi di chat WhatsApp..."
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Teks Tombol Email</label
                                                >
                                                <input
                                                    id="input-faq_cta_btn2_text"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn2_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Surel Khusus
                                                    (Opsional)</label
                                                >
                                                <input
                                                    id="input-faq_cta_btn2_url"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn2_url
                                                    "
                                                    type="text"
                                                    placeholder="Biarkan kosong untuk pakai default"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <!-- Template Subjek & Isi Email -->
                                        <div class="space-y-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Template Subjek
                                                    Email</label
                                                >
                                                <input
                                                    id="input-faq_cta_btn2_subject"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn2_subject
                                                    "
                                                    type="text"
                                                    placeholder="Subjek email..."
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Template Isi Surat Email
                                                    (Body)</label
                                                >
                                                <textarea
                                                    id="input-faq_cta_btn2_body"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn2_body
                                                    "
                                                    rows="3"
                                                    placeholder="Tulis draf template isi email otomatis..."
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Catatan Bawah (Badge
                                                Verifikasi)</label
                                            >
                                            <input
                                                id="input-faq_cta_note"
                                                v-model="
                                                    form.settings.faq_cta_note
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 9: Kutipan Karuhun Dalem Sawidak -->
                                <div
                                    id="accordion-dalem"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'dalem'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('dalem')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Crown
                                                class="h-4 w-4 text-amber-500"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >9. Kutipan Dalem Sawidak</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'dalem'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'dalem'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Kutipan Bahasa Sunda</label
                                            >
                                            <textarea
                                                id="input-dalem_quote_sunda"
                                                v-model="
                                                    form.settings
                                                        .dalem_quote_sunda
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="mb-1 block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Makna & Terjemahan Bahasa
                                                Indonesia (TipTap)
                                            </label>
                                            <div id="input-dalem_quote_indo">
                                                <TipTapRichEditor
                                                    v-model="
                                                        form.settings
                                                            .dalem_quote_indo
                                                    "
                                                    placeholder="Tuliskan pemaknaan wejangan karuhun..."
                                                />
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Nama Tokoh Karuhun</label
                                                >
                                                <input
                                                    id="input-dalem_figure_name"
                                                    v-model="
                                                        form.settings
                                                            .dalem_figure_name
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Gelar Tokoh</label
                                                >
                                                <input
                                                    id="input-dalem_figure_title"
                                                    v-model="
                                                        form.settings
                                                            .dalem_figure_title
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ======================================================== -->
                            <!-- TAB 2: MENU KHUSUS HALAMAN TENTANG KAMI                  -->
                            <!-- ======================================================== -->
                            <div
                                v-show="activeCmsTab === 'about'"
                                class="space-y-2"
                            >
                                <!-- Accordion 1: Header & Fakta Utama -->
                                <div
                                    id="accordion-about_hero"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_hero'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('about_hero')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <BookOpen
                                                class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >1. Header & Fakta Kilat</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'about_hero'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'about_hero'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Utama Halaman</label
                                            >
                                            <input
                                                id="input-about_hero_title"
                                                v-model="
                                                    form.settings
                                                        .about_hero_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Subjudul / Slogan</label
                                            >
                                            <input
                                                id="input-about_hero_subtitle"
                                                v-model="
                                                    form.settings
                                                        .about_hero_subtitle
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Lengkap
                                                Lembaga</label
                                            >
                                            <div
                                                id="input-about_hero_description"
                                                class="mt-1"
                                            >
                                                <TipTapRichEditor
                                                    v-model="
                                                        form.settings
                                                            .about_hero_description
                                                    "
                                                    placeholder="Tuliskan deskripsi lengkap lembaga..."
                                                />
                                            </div>
                                        </div>

                                        <div
                                            class="space-y-2.5 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <span
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                >4 Fakta Metadata Kilat</span
                                            >
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Fakta 1</label
                                                    >
                                                    <input
                                                        id="input-about_meta1_val"
                                                        v-model="
                                                            form.settings
                                                                .about_meta1_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <input
                                                        id="input-about_meta1_label"
                                                        v-model="
                                                            form.settings
                                                                .about_meta1_label
                                                        "
                                                        type="text"
                                                        placeholder="Keterangan"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-[11px] text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Fakta 2</label
                                                    >
                                                    <input
                                                        id="input-about_meta2_val"
                                                        v-model="
                                                            form.settings
                                                                .about_meta2_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <input
                                                        id="input-about_meta2_label"
                                                        v-model="
                                                            form.settings
                                                                .about_meta2_label
                                                        "
                                                        type="text"
                                                        placeholder="Keterangan"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-[11px] text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Fakta 3</label
                                                    >
                                                    <input
                                                        id="input-about_meta3_val"
                                                        v-model="
                                                            form.settings
                                                                .about_meta3_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <input
                                                        id="input-about_meta3_label"
                                                        v-model="
                                                            form.settings
                                                                .about_meta3_label
                                                        "
                                                        type="text"
                                                        placeholder="Keterangan"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-[11px] text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Fakta 4</label
                                                    >
                                                    <input
                                                        id="input-about_meta4_val"
                                                        v-model="
                                                            form.settings
                                                                .about_meta4_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <input
                                                        id="input-about_meta4_label"
                                                        v-model="
                                                            form.settings
                                                                .about_meta4_label
                                                        "
                                                        type="text"
                                                        placeholder="Keterangan"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-[11px] text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 1B: Struktur Kepengurusan & AD Pasal 9 -->
                                <div
                                    id="accordion-about_org"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_org'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('about_org')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Users
                                                class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >Struktur Kepengurusan (AD Pasal
                                                9)</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'about_org'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'about_org'"
                                        class="space-y-4 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <!-- Header Struktur -->
                                        <div class="space-y-2.5">
                                            <div>
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                    >Label Seksi</label
                                                >
                                                <input
                                                    v-model="
                                                        form.settings
                                                            .about_org_badge
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                    >Judul Struktur</label
                                                >
                                                <input
                                                    id="input-about_org_title"
                                                    v-model="
                                                        form.settings
                                                            .about_org_title
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                    >Deskripsi Singkat</label
                                                >
                                                <textarea
                                                    v-model="
                                                        form.settings
                                                            .about_org_desc
                                                    "
                                                    rows="2"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                        </div>

                                        <!-- Puser & Cabang Pusat (Kartu Foto + Jabatan + Nama + Tahun + Bio) -->
                                        <div
                                            v-for="sec in orgLeaderSections"
                                            :key="sec.key"
                                            class="space-y-2.5 border-t border-zinc-200/80 pt-3 dark:border-zinc-800"
                                        >
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                                                >
                                                    {{ sec.label }}
                                                </span>
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20]/10 px-2 py-1 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                    @click="
                                                        addOrgOfficer(
                                                            sec.key,
                                                            sec.defaultRole,
                                                        )
                                                    "
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah</span>
                                                </button>
                                            </div>

                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Judul Kelompok</label
                                                    >
                                                    <input
                                                        :id="`input-${sec.titleKey}`"
                                                        v-model="
                                                            form.settings[
                                                                sec.titleKey
                                                            ]
                                                        "
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Subjudul</label
                                                    >
                                                    <input
                                                        v-model="
                                                            form.settings[
                                                                sec.subtitleKey
                                                            ]
                                                        "
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>

                                            <div
                                                v-for="(officer, idx) in form
                                                    .settings[sec.key]"
                                                :id="`input-${sec.key}_${idx}`"
                                                :key="
                                                    officer.id ||
                                                    `${sec.key}-${idx}`
                                                "
                                                class="space-y-2 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-700 dark:bg-zinc-900"
                                            >
                                                <div
                                                    class="flex items-center justify-between"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Pengurus #{{
                                                            Number(idx) + 1
                                                        }}</span
                                                    >
                                                    <div
                                                        class="flex items-center gap-2"
                                                    >
                                                        <label
                                                            class="inline-flex cursor-pointer items-center gap-1 text-[10px] font-semibold text-zinc-600 dark:text-zinc-300"
                                                        >
                                                            <input
                                                                v-model="
                                                                    officer.is_highlight
                                                                "
                                                                type="checkbox"
                                                                class="h-3.5 w-3.5 rounded border-zinc-300 text-[#1B4D20] focus:ring-[#1B4D20]"
                                                            />
                                                            <span
                                                                >Sorot
                                                                Utama</span
                                                            >
                                                        </label>
                                                        <button
                                                            type="button"
                                                            class="text-rose-500 hover:text-rose-700"
                                                            aria-label="Hapus pengurus"
                                                            @click="
                                                                removeOrgOfficer(
                                                                    sec.key,
                                                                    idx,
                                                                )
                                                            "
                                                        >
                                                            <Trash2
                                                                class="h-3 w-3"
                                                            />
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Foto Pengurus Preview & Upload -->
                                                <div
                                                    class="flex items-center gap-2.5"
                                                >
                                                    <div
                                                        class="flex h-11 w-11 flex-shrink-0 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800"
                                                    >
                                                        <img
                                                            v-if="officer.photo"
                                                            :src="officer.photo"
                                                            :alt="officer.name"
                                                            class="h-full w-full object-cover object-top"
                                                        />
                                                        <ImageIcon
                                                            v-else
                                                            class="h-4 w-4 text-zinc-400"
                                                        />
                                                    </div>
                                                    <div
                                                        class="flex flex-1 flex-wrap items-center gap-1.5"
                                                    >
                                                        <label
                                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-zinc-300 bg-zinc-50 px-2.5 py-1 text-[10px] font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                        >
                                                            <Upload
                                                                class="h-3 w-3"
                                                            />
                                                            <span>{{
                                                                isUploading ===
                                                                `${sec.key}_${idx}`
                                                                    ? 'Mengunggah...'
                                                                    : 'Unggah Foto'
                                                            }}</span>
                                                            <input
                                                                type="file"
                                                                accept="image/*"
                                                                class="hidden"
                                                                @change="
                                                                    uploadOrgOfficerPhoto(
                                                                        $event,
                                                                        sec.key,
                                                                        idx,
                                                                    )
                                                                "
                                                            />
                                                        </label>
                                                        <button
                                                            v-if="officer.photo"
                                                            type="button"
                                                            class="rounded-lg border border-rose-200 px-2 py-1 text-[10px] font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400"
                                                            @click="
                                                                officer.photo =
                                                                    ''
                                                            "
                                                        >
                                                            Hapus Foto
                                                        </button>
                                                    </div>
                                                </div>

                                                <div
                                                    class="grid grid-cols-2 gap-2"
                                                >
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Jabatan</label
                                                        >
                                                        <input
                                                            v-model="
                                                                officer.role
                                                            "
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Tahun
                                                            Jabatan</label
                                                        >
                                                        <input
                                                            v-model="
                                                                officer.period
                                                            "
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Nama Lengkap</label
                                                    >
                                                    <input
                                                        v-model="officer.name"
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Bio Singkat</label
                                                    >
                                                    <textarea
                                                        v-model="officer.bio"
                                                        rows="2"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                                <details
                                                    class="rounded-lg border border-zinc-200 bg-zinc-50/70 p-2 dark:border-zinc-700 dark:bg-zinc-800/40"
                                                >
                                                    <summary
                                                        class="cursor-pointer text-[10px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >
                                                        Detail Pop-up Lengkap
                                                        (Profil, Tugas, Wilayah,
                                                        Kontak)
                                                    </summary>
                                                    <div class="mt-2 space-y-2">
                                                        <div>
                                                            <label
                                                                class="block text-[10px] font-bold text-zinc-500"
                                                                >Profil / Bio
                                                                Lengkap</label
                                                            >
                                                            <textarea
                                                                v-model="
                                                                    officer.detail_bio
                                                                "
                                                                rows="3"
                                                                placeholder="Profil lengkap pengurus saat kartu diklik..."
                                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            ></textarea>
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-[10px] font-bold text-zinc-500"
                                                                >Tugas &amp;
                                                                Wewenang
                                                                Pokok</label
                                                            >
                                                            <textarea
                                                                v-model="
                                                                    officer.duties
                                                                "
                                                                rows="2"
                                                                placeholder="Tugas & wewenang pokok jabatan..."
                                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            ></textarea>
                                                        </div>
                                                        <div
                                                            class="grid grid-cols-2 gap-2"
                                                        >
                                                            <div>
                                                                <label
                                                                    class="block text-[10px] font-bold text-zinc-500"
                                                                    >Asal /
                                                                    Trah</label
                                                                >
                                                                <input
                                                                    v-model="
                                                                        officer.origin
                                                                    "
                                                                    type="text"
                                                                    placeholder="Opsional"
                                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                />
                                                            </div>
                                                            <div>
                                                                <label
                                                                    class="block text-[10px] font-bold text-zinc-500"
                                                                    >Kontak /
                                                                    Sekretariat</label
                                                                >
                                                                <input
                                                                    v-model="
                                                                        officer.contact
                                                                    "
                                                                    type="text"
                                                                    placeholder="Opsional"
                                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </details>
                                            </div>
                                        </div>

                                        <!-- Daftar Lengkap AD Pasal 9 (Pusat & Korwil) -->
                                        <div
                                            v-for="art in orgArticleSections"
                                            :key="art.key"
                                            class="space-y-2.5 border-t border-zinc-200/80 pt-3 dark:border-zinc-800"
                                        >
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                                                >
                                                    {{ art.label }}
                                                </span>
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20]/10 px-2 py-1 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                    @click="
                                                        addOrgArticleItem(
                                                            art.key,
                                                        )
                                                    "
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah Butir</span>
                                                </button>
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Judul Kolom</label
                                                >
                                                <input
                                                    :id="`input-${art.titleKey}`"
                                                    v-model="
                                                        form.settings[
                                                            art.titleKey
                                                        ]
                                                    "
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div
                                                v-for="(item, idx) in form
                                                    .settings[art.key]"
                                                :id="`input-${art.key}_${idx}`"
                                                :key="`${art.key}-${idx}`"
                                                class="space-y-1.5 rounded-xl border border-zinc-200 bg-white p-2.5 dark:border-zinc-700 dark:bg-zinc-900"
                                            >
                                                <div
                                                    class="flex items-center justify-between"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Butir #{{
                                                            Number(idx) + 1
                                                        }}</span
                                                    >
                                                    <button
                                                        type="button"
                                                        class="text-rose-500 hover:text-rose-700"
                                                        aria-label="Hapus butir"
                                                        @click="
                                                            removeOrgArticleItem(
                                                                art.key,
                                                                idx,
                                                            )
                                                        "
                                                    >
                                                        <Trash2
                                                            class="h-3 w-3"
                                                        />
                                                    </button>
                                                </div>

                                                <!-- Foto Item AD Pasal 9 Preview & Upload -->
                                                <div
                                                    class="flex items-center gap-2.5"
                                                >
                                                    <div
                                                        class="flex h-9 w-9 flex-shrink-0 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800"
                                                    >
                                                        <img
                                                            v-if="item.photo"
                                                            :src="item.photo"
                                                            :alt="item.role"
                                                            width="36"
                                                            height="36"
                                                            class="h-full w-full object-cover object-top"
                                                        />
                                                        <ImageIcon
                                                            v-else
                                                            class="h-4 w-4 text-zinc-400"
                                                        />
                                                    </div>
                                                    <div
                                                        class="flex flex-1 flex-wrap items-center gap-1.5"
                                                    >
                                                        <label
                                                            class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-zinc-300 bg-zinc-50 px-2.5 py-1 text-[10px] font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                        >
                                                            <Upload
                                                                class="h-3 w-3"
                                                            />
                                                            <span>{{
                                                                isUploading ===
                                                                `${art.key}_${idx}`
                                                                    ? 'Mengunggah...'
                                                                    : 'Unggah Foto'
                                                            }}</span>
                                                            <input
                                                                type="file"
                                                                accept="image/*"
                                                                class="hidden"
                                                                @change="
                                                                    uploadOrgArticlePhoto(
                                                                        $event,
                                                                        art.key,
                                                                        idx,
                                                                    )
                                                                "
                                                            />
                                                        </label>
                                                        <button
                                                            v-if="item.photo"
                                                            type="button"
                                                            class="rounded-lg border border-rose-200 px-2 py-1 text-[10px] font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400"
                                                            @click="
                                                                item.photo = ''
                                                            "
                                                        >
                                                            Hapus Foto
                                                        </button>
                                                    </div>
                                                </div>

                                                <input
                                                    v-model="item.role"
                                                    type="text"
                                                    placeholder="Nama Jabatan / Bidang"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <input
                                                    v-model="item.note"
                                                    type="text"
                                                    placeholder="Keterangan AD Pasal 9"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                />
                                                <input
                                                    v-model="item.holder"
                                                    type="text"
                                                    placeholder="Nama Pejabat / Pengisi (opsional)"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] font-medium text-[#7D4E10] dark:border-zinc-700 dark:bg-zinc-800 dark:text-[#F5B800]"
                                                />
                                                <details
                                                    class="rounded-lg border border-zinc-200 bg-zinc-50/70 p-2 dark:border-zinc-700 dark:bg-zinc-800/40"
                                                >
                                                    <summary
                                                        class="cursor-pointer text-[10px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >
                                                        Detail Pop-up &amp;
                                                        Daftar Personil ({{
                                                            item.members
                                                                ?.length || 0
                                                        }})
                                                    </summary>
                                                    <div class="mt-2 space-y-2">
                                                        <div>
                                                            <label
                                                                class="block text-[10px] font-bold text-zinc-500"
                                                                >Uraian Tugas
                                                                &amp;
                                                                Wewenang</label
                                                            >
                                                            <textarea
                                                                v-model="
                                                                    item.authority
                                                                "
                                                                rows="2"
                                                                placeholder="Uraian peran & wewenang sesuai AD Pasal 9..."
                                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            ></textarea>
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="block text-[10px] font-bold text-zinc-500"
                                                                >Ketentuan /
                                                                Masa
                                                                Bakti</label
                                                            >
                                                            <input
                                                                v-model="
                                                                    item.term
                                                                "
                                                                type="text"
                                                                placeholder="Ketentuan periode atau kuota personel..."
                                                                class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                            />
                                                        </div>
                                                        <div
                                                            class="border-t border-zinc-200/80 pt-2 dark:border-zinc-700"
                                                        >
                                                            <div
                                                                class="flex items-center justify-between"
                                                            >
                                                                <span
                                                                    class="text-[10px] font-bold text-zinc-600 dark:text-zinc-300"
                                                                >
                                                                    Personil
                                                                    Pengisi ({{
                                                                        item
                                                                            .members
                                                                            ?.length ||
                                                                        0
                                                                    }})
                                                                </span>
                                                                <button
                                                                    type="button"
                                                                    class="inline-flex items-center gap-1 rounded-md bg-[#1B4D20]/10 px-2 py-0.5 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                                    @click="
                                                                        addOrgArticleMember(
                                                                            art.key,
                                                                            idx,
                                                                        )
                                                                    "
                                                                >
                                                                    <Plus
                                                                        class="h-2.5 w-2.5"
                                                                    />
                                                                    <span
                                                                        >Tambah
                                                                        Personil</span
                                                                    >
                                                                </button>
                                                            </div>
                                                            <div
                                                                v-if="
                                                                    item.members &&
                                                                    item.members
                                                                        .length >
                                                                        0
                                                                "
                                                                class="mt-2 space-y-2"
                                                            >
                                                                <div
                                                                    v-for="(
                                                                        member,
                                                                        mIdx
                                                                    ) in item.members"
                                                                    :key="`${art.key}-${idx}-member-${mIdx}`"
                                                                    class="space-y-1.5 rounded-lg border border-zinc-200 bg-white p-2 dark:border-zinc-700 dark:bg-zinc-900"
                                                                >
                                                                    <div
                                                                        class="flex items-center justify-between"
                                                                    >
                                                                        <span
                                                                            class="text-[10px] font-bold text-zinc-500"
                                                                            >Personil
                                                                            #{{
                                                                                Number(
                                                                                    mIdx,
                                                                                ) +
                                                                                1
                                                                            }}</span
                                                                        >
                                                                        <button
                                                                            type="button"
                                                                            class="text-rose-500 hover:text-rose-700"
                                                                            aria-label="Hapus personil"
                                                                            @click="
                                                                                removeOrgArticleMember(
                                                                                    art.key,
                                                                                    idx,
                                                                                    mIdx,
                                                                                )
                                                                            "
                                                                        >
                                                                            <Trash2
                                                                                class="h-3 w-3"
                                                                            />
                                                                        </button>
                                                                    </div>
                                                                    <div
                                                                        class="flex items-center gap-2"
                                                                    >
                                                                        <div
                                                                            class="flex h-9 w-9 flex-shrink-0 items-center justify-center overflow-hidden rounded-md border border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800"
                                                                        >
                                                                            <img
                                                                                v-if="
                                                                                    member.photo
                                                                                "
                                                                                :src="
                                                                                    member.photo
                                                                                "
                                                                                :alt="
                                                                                    member.name
                                                                                "
                                                                                width="36"
                                                                                height="36"
                                                                                class="h-full w-full object-cover object-top"
                                                                            />
                                                                            <ImageIcon
                                                                                v-else
                                                                                class="h-3.5 w-3.5 text-zinc-400"
                                                                            />
                                                                        </div>
                                                                        <div
                                                                            class="flex flex-1 flex-wrap items-center gap-1"
                                                                        >
                                                                            <label
                                                                                class="inline-flex cursor-pointer items-center gap-1 rounded-md border border-zinc-300 bg-zinc-50 px-2 py-0.5 text-[10px] font-bold text-zinc-700 hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                                            >
                                                                                <Upload
                                                                                    class="h-2.5 w-2.5"
                                                                                />
                                                                                <span
                                                                                    >{{
                                                                                        isUploading ===
                                                                                        `${art.key}_${idx}_member_${mIdx}`
                                                                                            ? 'Mengunggah...'
                                                                                            : 'Unggah Foto'
                                                                                    }}</span
                                                                                >
                                                                                <input
                                                                                    type="file"
                                                                                    accept="image/*"
                                                                                    class="hidden"
                                                                                    @change="
                                                                                        uploadOrgArticleMemberPhoto(
                                                                                            $event,
                                                                                            art.key,
                                                                                            idx,
                                                                                            mIdx,
                                                                                        )
                                                                                    "
                                                                                />
                                                                            </label>
                                                                            <button
                                                                                v-if="
                                                                                    member.photo
                                                                                "
                                                                                type="button"
                                                                                class="rounded-md border border-rose-200 px-1.5 py-0.5 text-[10px] font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400"
                                                                                @click="
                                                                                    member.photo =
                                                                                        ''
                                                                                "
                                                                            >
                                                                                Hapus
                                                                                Foto
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                    <div
                                                                        class="grid grid-cols-2 gap-1.5"
                                                                    >
                                                                        <input
                                                                            v-model="
                                                                                member.role
                                                                            "
                                                                            type="text"
                                                                            placeholder="Jabatan spesifik"
                                                                            class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] font-semibold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                        />
                                                                        <input
                                                                            v-model="
                                                                                member.period
                                                                            "
                                                                            type="text"
                                                                            placeholder="Tahun jabatan"
                                                                            class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                        />
                                                                    </div>
                                                                    <input
                                                                        v-model="
                                                                            member.name
                                                                        "
                                                                        type="text"
                                                                        placeholder="Nama lengkap personil"
                                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                    />
                                                                    <textarea
                                                                        v-model="
                                                                            member.bio
                                                                        "
                                                                        rows="2"
                                                                        placeholder="Profil / keterangan singkat..."
                                                                        class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                    ></textarea>
                                                                    <div
                                                                        class="grid grid-cols-2 gap-1.5"
                                                                    >
                                                                        <input
                                                                            v-model="
                                                                                member.origin
                                                                            "
                                                                            type="text"
                                                                            placeholder="Wilayah / Trah"
                                                                            class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                        />
                                                                        <input
                                                                            v-model="
                                                                                member.contact
                                                                            "
                                                                            type="text"
                                                                            placeholder="Kontak (opsional)"
                                                                            class="w-full rounded-md border border-zinc-300 bg-white px-2 py-1 text-[11px] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                                        />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </details>
                                            </div>
                                        </div>

                                        <!-- Ketentuan Pengisian Jabatan Antar Waktu -->
                                        <div
                                            class="space-y-2.5 border-t border-zinc-200/80 pt-3 dark:border-zinc-800"
                                        >
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                                                >
                                                    Ketentuan Jabatan Antar
                                                    Waktu
                                                </span>
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20]/10 px-2 py-1 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                    @click="addOrgProvision"
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah Aturan</span>
                                                </button>
                                            </div>
                                            <input
                                                id="input-about_org_provisions_title"
                                                v-model="
                                                    form.settings
                                                        .about_org_provisions_title
                                                "
                                                type="text"
                                                placeholder="Judul Ketentuan"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <div
                                                v-for="(prov, idx) in form
                                                    .settings
                                                    .about_org_provisions"
                                                :id="`input-about_org_provisions_${idx}`"
                                                :key="`prov-edit-${idx}`"
                                                class="space-y-1.5 rounded-xl border border-zinc-200 bg-white p-2.5 dark:border-zinc-700 dark:bg-zinc-900"
                                            >
                                                <div
                                                    class="flex items-start gap-2"
                                                >
                                                    <textarea
                                                        v-model="prov.text"
                                                        rows="2"
                                                        class="flex-1 rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                    <button
                                                        type="button"
                                                        class="mt-1 text-rose-500 hover:text-rose-700"
                                                        aria-label="Hapus ketentuan"
                                                        @click="
                                                            removeOrgProvision(
                                                                idx,
                                                            )
                                                        "
                                                    >
                                                        <Trash2
                                                            class="h-3.5 w-3.5"
                                                        />
                                                    </button>
                                                </div>
                                                <details
                                                    class="rounded-lg border border-zinc-200 bg-zinc-50/70 p-2 dark:border-zinc-700 dark:bg-zinc-800/40"
                                                >
                                                    <summary
                                                        class="cursor-pointer text-[10px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >
                                                        Judul, Dasar &amp;
                                                        Penjelasan Pop-up
                                                    </summary>
                                                    <div
                                                        class="mt-2 space-y-1.5"
                                                    >
                                                        <input
                                                            v-model="prov.title"
                                                            type="text"
                                                            placeholder="Judul singkat ketentuan"
                                                            class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                        <input
                                                            v-model="prov.basis"
                                                            type="text"
                                                            placeholder="Dasar AD/ART"
                                                            class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-[11px] dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                        />
                                                        <textarea
                                                            v-model="
                                                                prov.detail
                                                            "
                                                            rows="2"
                                                            placeholder="Penjelasan mekanisme pelaksanaan..."
                                                            class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        ></textarea>
                                                    </div>
                                                </details>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 2: Hakikat & 4 Prinsip Luhur -->
                                <div
                                    id="accordion-about_principles"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_principles'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="
                                            toggleAccordion('about_principles')
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Award
                                                class="h-4 w-4 text-emerald-600"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >2. Hakikat & 4 Prinsip</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'about_principles'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion ===
                                            'about_principles'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Seksi</label
                                            >
                                            <input
                                                id="input-about_principles_title"
                                                v-model="
                                                    form.settings
                                                        .about_principles_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi / Ungkapan Falsafah
                                                Sunda</label
                                            >
                                            <div
                                                id="input-about_principles_desc"
                                                class="mt-1"
                                            >
                                                <TipTapRichEditor
                                                    v-model="
                                                        form.settings
                                                            .about_principles_desc
                                                    "
                                                    placeholder="Tuliskan penjabaran hakikat..."
                                                />
                                            </div>
                                        </div>

                                        <div class="space-y-3">
                                            <div
                                                class="space-y-1.5 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >Pilar 01</span
                                                >
                                                <input
                                                    id="input-about_p1_title"
                                                    v-model="
                                                        form.settings
                                                            .about_p1_title
                                                    "
                                                    type="text"
                                                    placeholder="Judul Pilar 01"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <textarea
                                                    id="input-about_p1_desc"
                                                    v-model="
                                                        form.settings
                                                            .about_p1_desc
                                                    "
                                                    rows="2"
                                                    placeholder="Deskripsi Pilar 01"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                            <div
                                                class="space-y-1.5 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >Pilar 02</span
                                                >
                                                <input
                                                    id="input-about_p2_title"
                                                    v-model="
                                                        form.settings
                                                            .about_p2_title
                                                    "
                                                    type="text"
                                                    placeholder="Judul Pilar 02"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <textarea
                                                    id="input-about_p2_desc"
                                                    v-model="
                                                        form.settings
                                                            .about_p2_desc
                                                    "
                                                    rows="2"
                                                    placeholder="Deskripsi Pilar 02"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                            <div
                                                class="space-y-1.5 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >Pilar 03</span
                                                >
                                                <input
                                                    id="input-about_p3_title"
                                                    v-model="
                                                        form.settings
                                                            .about_p3_title
                                                    "
                                                    type="text"
                                                    placeholder="Judul Pilar 03"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <textarea
                                                    id="input-about_p3_desc"
                                                    v-model="
                                                        form.settings
                                                            .about_p3_desc
                                                    "
                                                    rows="2"
                                                    placeholder="Deskripsi Pilar 03"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                            <div
                                                class="space-y-1.5 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >Pilar 04</span
                                                >
                                                <input
                                                    id="input-about_p4_title"
                                                    v-model="
                                                        form.settings
                                                            .about_p4_title
                                                    "
                                                    type="text"
                                                    placeholder="Judul Pilar 04"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <textarea
                                                    id="input-about_p4_desc"
                                                    v-model="
                                                        form.settings
                                                            .about_p4_desc
                                                    "
                                                    rows="2"
                                                    placeholder="Deskripsi Pilar 04"
                                                    class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 3: Kronik Sejarah Sukapura -->
                                <div
                                    id="accordion-about_history"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_history'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="
                                            toggleAccordion('about_history')
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <History
                                                class="h-4 w-4 text-amber-600"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >3. Kronik Sejarah
                                                Sukapura</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'about_history'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'about_history'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Seksi</label
                                            >
                                            <input
                                                id="input-about_history_title"
                                                v-model="
                                                    form.settings
                                                        .about_history_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Pengantar</label
                                            >
                                            <textarea
                                                id="input-about_history_desc"
                                                v-model="
                                                    form.settings
                                                        .about_history_desc
                                                "
                                                rows="3"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <!-- Linimasa Sejarah Repeater -->
                                        <div class="space-y-2.5">
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >Tonggak Linimasa
                                                    Sejarah</span
                                                >
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20]/10 px-2 py-1 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                    @click="addTimelineItem"
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah Tonggak</span>
                                                </button>
                                            </div>

                                            <div
                                                v-for="(item, idx) in form
                                                    .settings
                                                    .about_history_timeline"
                                                :key="idx"
                                                :id="
                                                    'input-about_history_timeline_' +
                                                    idx
                                                "
                                                class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="flex items-center justify-between"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Tonggak #{{
                                                            Number(idx) + 1
                                                        }}</span
                                                    >
                                                    <button
                                                        type="button"
                                                        class="text-rose-500 hover:text-rose-700"
                                                        @click="
                                                            removeTimelineItem(
                                                                Number(idx),
                                                            )
                                                        "
                                                    >
                                                        <Trash2
                                                            class="h-3 w-3"
                                                        />
                                                    </button>
                                                </div>
                                                <div
                                                    class="grid grid-cols-2 gap-2"
                                                >
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Tahun /
                                                            Periode</label
                                                        >
                                                        <input
                                                            v-model="item.year"
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Era</label
                                                        >
                                                        <input
                                                            v-model="item.era"
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Judul Peristiwa</label
                                                    >
                                                    <input
                                                        v-model="item.title"
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-semibold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Uraian Sejarah</label
                                                    >
                                                    <textarea
                                                        v-model="item.desc"
                                                        rows="2"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 4: Situs Cagar Budaya & Kabuyutan -->
                                <div
                                    id="accordion-about_sites"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_sites'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('about_sites')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Landmark
                                                class="h-4 w-4 text-emerald-700 dark:text-emerald-400"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >4. Situs Cagar Budaya &
                                                Makam</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'about_sites'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'about_sites'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Seksi</label
                                            >
                                            <input
                                                id="input-about_sites_title"
                                                v-model="
                                                    form.settings
                                                        .about_sites_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Pengantar</label
                                            >
                                            <textarea
                                                id="input-about_sites_desc"
                                                v-model="
                                                    form.settings
                                                        .about_sites_desc
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <div class="space-y-2.5">
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >Daftar Kompleks Situs Cagar
                                                    Budaya</span
                                                >
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20]/10 px-2 py-1 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                    @click="addHeritageSite"
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah Situs</span>
                                                </button>
                                            </div>

                                            <div
                                                v-for="(site, idx) in form
                                                    .settings
                                                    .about_karuhun_sites"
                                                :key="idx"
                                                :id="
                                                    'input-about_karuhun_sites_' +
                                                    idx
                                                "
                                                class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="flex items-center justify-between"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Situs #{{
                                                            Number(idx) + 1
                                                        }}</span
                                                    >
                                                    <button
                                                        type="button"
                                                        class="text-rose-500 hover:text-rose-700"
                                                        @click="
                                                            removeHeritageSite(
                                                                Number(idx),
                                                            )
                                                        "
                                                    >
                                                        <Trash2
                                                            class="h-3 w-3"
                                                        />
                                                    </button>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Nama Situs /
                                                        Makam</label
                                                    >
                                                    <input
                                                        v-model="site.name"
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div
                                                    class="grid grid-cols-2 gap-2"
                                                >
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Subjudul /
                                                            Gelar</label
                                                        >
                                                        <input
                                                            v-model="
                                                                site.subtitle
                                                            "
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Lokasi</label
                                                        >
                                                        <input
                                                            v-model="
                                                                site.location
                                                            "
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Deskripsi
                                                        Riwayat</label
                                                    >
                                                    <textarea
                                                        v-model="site.desc"
                                                        rows="2"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 5: Visi, Misi & Komitmen -->
                                <div
                                    id="accordion-about_visi_misi"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_visi_misi'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="
                                            toggleAccordion('about_visi_misi')
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Compass
                                                class="h-4 w-4 text-sky-600"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >5. Visi & 5 Misi
                                                Paguyuban</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'about_visi_misi'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion ===
                                            'about_visi_misi'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <span
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                >Visi Paguyuban</span
                                            >
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Judul Visi</label
                                                >
                                                <input
                                                    id="input-about_visi_title"
                                                    v-model="
                                                        form.settings
                                                            .about_visi_title
                                                    "
                                                    type="text"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Kutipan Pernyataan
                                                    Visi</label
                                                >
                                                <textarea
                                                    id="input-about_visi_quote"
                                                    v-model="
                                                        form.settings
                                                            .about_visi_quote
                                                    "
                                                    rows="3"
                                                    class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs italic dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                        </div>

                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <span
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                >Komitmen Otentisitas
                                                Nasab</span
                                            >
                                            <input
                                                id="input-about_visi_commitment_title"
                                                v-model="
                                                    form.settings
                                                        .about_visi_commitment_title
                                                "
                                                type="text"
                                                placeholder="Judul Komitmen"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                id="input-about_visi_commitment_desc"
                                                v-model="
                                                    form.settings
                                                        .about_visi_commitment_desc
                                                "
                                                rows="2"
                                                placeholder="Deskripsi Komitmen"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <div class="space-y-2.5">
                                            <div>
                                                <label
                                                    class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                    >Judul Misi</label
                                                >
                                                <input
                                                    id="input-about_misi_title"
                                                    v-model="
                                                        form.settings
                                                            .about_misi_title
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>

                                            <div class="space-y-2">
                                                <div
                                                    class="space-y-1 rounded-xl border border-zinc-200 bg-zinc-50/70 p-2.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Misi 1</span
                                                    >
                                                    <input
                                                        id="input-about_misi1_title"
                                                        v-model="
                                                            form.settings
                                                                .about_misi1_title
                                                        "
                                                        type="text"
                                                        placeholder="Judul Misi 1"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <textarea
                                                        id="input-about_misi1_desc"
                                                        v-model="
                                                            form.settings
                                                                .about_misi1_desc
                                                        "
                                                        rows="2"
                                                        placeholder="Uraian Misi 1"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                                <div
                                                    class="space-y-1 rounded-xl border border-zinc-200 bg-zinc-50/70 p-2.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Misi 2</span
                                                    >
                                                    <input
                                                        id="input-about_misi2_title"
                                                        v-model="
                                                            form.settings
                                                                .about_misi2_title
                                                        "
                                                        type="text"
                                                        placeholder="Judul Misi 2"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <textarea
                                                        id="input-about_misi2_desc"
                                                        v-model="
                                                            form.settings
                                                                .about_misi2_desc
                                                        "
                                                        rows="2"
                                                        placeholder="Uraian Misi 2"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                                <div
                                                    class="space-y-1 rounded-xl border border-zinc-200 bg-zinc-50/70 p-2.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Misi 3</span
                                                    >
                                                    <input
                                                        id="input-about_misi3_title"
                                                        v-model="
                                                            form.settings
                                                                .about_misi3_title
                                                        "
                                                        type="text"
                                                        placeholder="Judul Misi 3"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <textarea
                                                        id="input-about_misi3_desc"
                                                        v-model="
                                                            form.settings
                                                                .about_misi3_desc
                                                        "
                                                        rows="2"
                                                        placeholder="Uraian Misi 3"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                                <div
                                                    class="space-y-1 rounded-xl border border-zinc-200 bg-zinc-50/70 p-2.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Misi 4</span
                                                    >
                                                    <input
                                                        id="input-about_misi4_title"
                                                        v-model="
                                                            form.settings
                                                                .about_misi4_title
                                                        "
                                                        type="text"
                                                        placeholder="Judul Misi 4"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <textarea
                                                        id="input-about_misi4_desc"
                                                        v-model="
                                                            form.settings
                                                                .about_misi4_desc
                                                        "
                                                        rows="2"
                                                        placeholder="Uraian Misi 4"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                                <div
                                                    class="space-y-1 rounded-xl border border-zinc-200 bg-zinc-50/70 p-2.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Misi 5</span
                                                    >
                                                    <input
                                                        id="input-about_misi5_title"
                                                        v-model="
                                                            form.settings
                                                                .about_misi5_title
                                                        "
                                                        type="text"
                                                        placeholder="Judul Misi 5"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <textarea
                                                        id="input-about_misi5_desc"
                                                        v-model="
                                                            form.settings
                                                                .about_misi5_desc
                                                        "
                                                        rows="2"
                                                        placeholder="Uraian Misi 5"
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 6: Falsafah Luhur Kasukapuraan -->
                                <div
                                    id="accordion-about_falsafah"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_falsafah'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="
                                            toggleAccordion('about_falsafah')
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Flame
                                                class="h-4 w-4 text-amber-500"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >6. Falsafah Luhur
                                                Kasukapuraan</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'about_falsafah'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'about_falsafah'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Seksi</label
                                            >
                                            <input
                                                id="input-about_falsafah_title"
                                                v-model="
                                                    form.settings
                                                        .about_falsafah_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Pengantar</label
                                            >
                                            <textarea
                                                id="input-about_falsafah_desc"
                                                v-model="
                                                    form.settings
                                                        .about_falsafah_desc
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <div class="space-y-2.5">
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >4 Butir Falsafah
                                                    Kasukapuraan</span
                                                >
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20]/10 px-2 py-1 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                    @click="addPhilosophyItem"
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah Falsafah</span>
                                                </button>
                                            </div>

                                            <div
                                                v-for="(phil, idx) in form
                                                    .settings
                                                    .about_cultural_values"
                                                :key="idx"
                                                class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="flex items-center justify-between"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Falsafah #{{
                                                            Number(idx) + 1
                                                        }}</span
                                                    >
                                                    <button
                                                        type="button"
                                                        class="text-rose-500 hover:text-rose-700"
                                                        @click="
                                                            removePhilosophyItem(
                                                                Number(idx),
                                                            )
                                                        "
                                                    >
                                                        <Trash2
                                                            class="h-3 w-3"
                                                        />
                                                    </button>
                                                </div>
                                                <div
                                                    class="grid grid-cols-2 gap-2"
                                                >
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Nama
                                                            Falsafah</label
                                                        >
                                                        <input
                                                            :id="
                                                                'input-about_cultural_values_' +
                                                                idx
                                                            "
                                                            v-model="phil.title"
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                    <div>
                                                        <label
                                                            class="block text-[10px] font-bold text-zinc-500"
                                                            >Tagline /
                                                            Slogan</label
                                                        >
                                                        <input
                                                            v-model="
                                                                phil.tagline
                                                            "
                                                            type="text"
                                                            class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        />
                                                    </div>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Penjabaran Nilai</label
                                                    >
                                                    <textarea
                                                        v-model="phil.desc"
                                                        rows="2"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 7: Program Kerja & Kegiatan -->
                                <div
                                    id="accordion-about_programs"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_programs'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="
                                            toggleAccordion('about_programs')
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Library
                                                class="h-4 w-4 text-emerald-600"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >7. Program Kerja &
                                                Kegiatan</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'about_programs'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'about_programs'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Seksi</label
                                            >
                                            <input
                                                id="input-about_programs_title"
                                                v-model="
                                                    form.settings
                                                        .about_programs_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Pengantar</label
                                            >
                                            <textarea
                                                id="input-about_programs_desc"
                                                v-model="
                                                    form.settings
                                                        .about_programs_desc
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <div class="space-y-2.5">
                                            <div
                                                class="flex items-center justify-between"
                                            >
                                                <span
                                                    class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >Agenda Kegiatan
                                                    Paguyuban</span
                                                >
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20]/10 px-2 py-1 text-[10px] font-bold text-[#1B4D20] hover:bg-[#1B4D20]/20 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                                    @click="addProgramItem"
                                                >
                                                    <Plus class="h-3 w-3" />
                                                    <span>Tambah Program</span>
                                                </button>
                                            </div>

                                            <div
                                                v-for="(prog, idx) in form
                                                    .settings.about_programs"
                                                :key="idx"
                                                class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                            >
                                                <div
                                                    class="flex items-center justify-between"
                                                >
                                                    <span
                                                        class="text-[10px] font-bold text-zinc-500"
                                                        >Program #{{
                                                            Number(idx) + 1
                                                        }}</span
                                                    >
                                                    <button
                                                        type="button"
                                                        class="text-rose-500 hover:text-rose-700"
                                                        @click="
                                                            removeProgramItem(
                                                                Number(idx),
                                                            )
                                                        "
                                                    >
                                                        <Trash2
                                                            class="h-3 w-3"
                                                        />
                                                    </button>
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Nama Agenda /
                                                        Program</label
                                                    >
                                                    <input
                                                        :id="
                                                            'input-about_programs_' +
                                                            idx
                                                        "
                                                        v-model="prog.title"
                                                        type="text"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Deskripsi
                                                        Kegiatan</label
                                                    >
                                                    <textarea
                                                        v-model="prog.desc"
                                                        rows="2"
                                                        class="mt-0.5 w-full rounded-lg border border-zinc-300 bg-white px-2 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 8: Pusat Sekretariat Sukapura -->
                                <div
                                    id="accordion-about_center"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_center'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('about_center')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Building2
                                                class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >8. Pusat Sekretariat
                                                Sukapura</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'about_center'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'about_center'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Judul Seksi</label
                                            >
                                            <input
                                                id="input-about_center_title"
                                                v-model="
                                                    form.settings
                                                        .about_center_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Narasi Pusat Paguyuban</label
                                            >
                                            <textarea
                                                id="input-about_center_desc"
                                                v-model="
                                                    form.settings
                                                        .about_center_desc
                                                "
                                                rows="3"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Lokasi / Alamat</label
                                                >
                                                <input
                                                    id="input-about_center_location"
                                                    v-model="
                                                        form.settings
                                                            .about_center_location
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Label Badge</label
                                                >
                                                <input
                                                    id="input-about_center_badge"
                                                    v-model="
                                                        form.settings
                                                            .about_center_badge
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <span
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                >Kartu Wadah Tunggal</span
                                            >
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Logo / Lambang Gambar
                                                    (Library)</label
                                                >
                                                <div class="mt-1">
                                                    <select
                                                        id="input-about_center_card_logo"
                                                        v-model="
                                                            form.settings
                                                                .about_center_card_logo
                                                        "
                                                        class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >
                                                        <option
                                                            value="/images/logo-kws.png"
                                                        >
                                                            Logo Resmi KWS
                                                            (1920)
                                                        </option>
                                                        <option
                                                            value="landmark"
                                                        >
                                                            Kadipaten & Cagar
                                                            Budaya (Landmark -
                                                            Default)
                                                        </option>
                                                        <option value="crown">
                                                            Kasepuhan / Para
                                                            Dalem (Crown)
                                                        </option>
                                                        <option
                                                            value="building"
                                                        >
                                                            Graha & Sekretariat
                                                            KWS (Building)
                                                        </option>
                                                        <option value="tree">
                                                            Pohon Silsilah Trah
                                                            (Tree)
                                                        </option>
                                                        <option
                                                            value="shield-check"
                                                        >
                                                            Otentisitas & Marwah
                                                            (Shield Check)
                                                        </option>
                                                        <option value="users">
                                                            Wargi & Silaturahmi
                                                            (Users)
                                                        </option>
                                                        <option value="gem">
                                                            Mustika & Pusaka
                                                            Karuhun (Gem)
                                                        </option>
                                                        <option value="scroll">
                                                            Piagam & Babad Kuno
                                                            (Scroll)
                                                        </option>
                                                        <option value="flame">
                                                            Merawat Obor
                                                            Silsilah (Flame)
                                                        </option>
                                                        <option value="compass">
                                                            Falsafah Sukapura
                                                            (Compass)
                                                        </option>
                                                        <option value="flag">
                                                            Panji Kebanggaan
                                                            (Flag)
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <input
                                                id="input-about_center_card_title"
                                                v-model="
                                                    form.settings
                                                        .about_center_card_title
                                                "
                                                type="text"
                                                placeholder="Judul Kartu"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                            <textarea
                                                id="input-about_center_card_desc"
                                                v-model="
                                                    form.settings
                                                        .about_center_card_desc
                                                "
                                                rows="2"
                                                placeholder="Deskripsi Kartu"
                                                class="w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 9: Banner Aksi Silsilah (CTA Bawah) -->
                                <div
                                    id="accordion-about_cta"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'about_cta'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('about_cta')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Sparkles
                                                class="h-4 w-4 text-[#F5B800]"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >9. Banner CTA Bawah</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'about_cta'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'about_cta'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Badge Atas</label
                                                >
                                                <input
                                                    id="input-about_cta_badge"
                                                    v-model="
                                                        form.settings
                                                            .about_cta_badge
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Judul Ajakan</label
                                                >
                                                <input
                                                    id="input-about_cta_title"
                                                    v-model="
                                                        form.settings
                                                            .about_cta_title
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Deskripsi Narasi</label
                                            >
                                            <textarea
                                                id="input-about_cta_desc"
                                                v-model="
                                                    form.settings.about_cta_desc
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Tombol 1 (Pohon)</label
                                                >
                                                <input
                                                    id="input-about_cta_btn1_text"
                                                    v-model="
                                                        form.settings
                                                            .about_cta_btn1_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Tombol 2 (Kontak)</label
                                                >
                                                <input
                                                    id="input-about_cta_btn2_text"
                                                    v-model="
                                                        form.settings
                                                            .about_cta_btn2_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Tombol 3 (FAQ)</label
                                                >
                                                <input
                                                    id="input-about_cta_btn3_text"
                                                    v-model="
                                                        form.settings
                                                            .about_cta_btn3_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ======================================================== -->
                            <!-- TAB: HALAMAN GALERI KENANGAN                             -->
                            <!-- ======================================================== -->
                            <div
                                v-show="activeCmsTab === 'gallery'"
                                class="space-y-2"
                            >
                                <!-- Accordion G1: Header & Deskripsi Galeri -->
                                <div
                                    id="accordion-gallery_hero"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'gallery_hero'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white hover:bg-zinc-50/50 dark:bg-zinc-900 dark:hover:bg-zinc-800/40'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between p-3.5 text-left"
                                        @click="
                                            activeAccordion =
                                                activeAccordion ===
                                                'gallery_hero'
                                                    ? ''
                                                    : 'gallery_hero'
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-500/10 text-amber-800 dark:bg-amber-400/10 dark:text-amber-300"
                                            >
                                                <ImageIcon class="h-4 w-4" />
                                            </div>
                                            <div>
                                                <h3
                                                    class="text-xs font-black text-zinc-900 dark:text-white"
                                                >
                                                    1. Header & Deskripsi Galeri
                                                </h3>
                                                <p
                                                    class="text-[10px] text-zinc-500"
                                                >
                                                    Judul, subjudul, deskripsi &
                                                    tombol aksi
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300"
                                            >
                                                Header
                                            </span>
                                            <ChevronDown
                                                class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                                :class="{
                                                    'rotate-180':
                                                        activeAccordion ===
                                                        'gallery_hero',
                                                }"
                                            />
                                        </div>
                                    </button>

                                    <div
                                        v-show="
                                            activeAccordion === 'gallery_hero'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 text-xs dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-500"
                                                >Judul Utama Halaman
                                                Galeri</label
                                            >
                                            <input
                                                id="input-gallery_title"
                                                v-model="
                                                    form.settings.gallery_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-500"
                                                >Subjudul / Slogan Galeri</label
                                            >
                                            <input
                                                id="input-gallery_subtitle"
                                                v-model="
                                                    form.settings
                                                        .gallery_subtitle
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-500"
                                                >Deskripsi Paragraf
                                                Pengantar</label
                                            >
                                            <textarea
                                                id="input-gallery_description"
                                                v-model="
                                                    form.settings
                                                        .gallery_description
                                                "
                                                rows="3"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs leading-relaxed dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Tombol Aksi 1</label
                                                >
                                                <input
                                                    id="input-gallery_btn1_text"
                                                    v-model="
                                                        form.settings
                                                            .gallery_btn1_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Tombol Aksi 2</label
                                                >
                                                <input
                                                    id="input-gallery_btn2_text"
                                                    v-model="
                                                        form.settings
                                                            .gallery_btn2_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-500"
                                                >Link WhatsApp Konsultasi</label
                                            >
                                            <input
                                                id="input-gallery_wa_url"
                                                v-model="
                                                    form.settings.gallery_wa_url
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 font-mono text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion G2: 4 Sorotan Statistik Galeri -->
                                <div
                                    id="accordion-gallery_stats"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'gallery_stats'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white hover:bg-zinc-50/50 dark:bg-zinc-900 dark:hover:bg-zinc-800/40'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between p-3.5 text-left"
                                        @click="
                                            activeAccordion =
                                                activeAccordion ===
                                                'gallery_stats'
                                                    ? ''
                                                    : 'gallery_stats'
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-800 dark:bg-emerald-400/10 dark:text-emerald-300"
                                            >
                                                <Award class="h-4 w-4" />
                                            </div>
                                            <div>
                                                <h3
                                                    class="text-xs font-black text-zinc-900 dark:text-white"
                                                >
                                                    2. 4 Sorotan Statistik
                                                    Galeri
                                                </h3>
                                                <p
                                                    class="text-[10px] text-zinc-500"
                                                >
                                                    Angka, label & ikon per
                                                    bagan
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300"
                                            >
                                                4 Bagan
                                            </span>
                                            <ChevronDown
                                                class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                                :class="{
                                                    'rotate-180':
                                                        activeAccordion ===
                                                        'gallery_stats',
                                                }"
                                            />
                                        </div>
                                    </button>

                                    <div
                                        v-show="
                                            activeAccordion === 'gallery_stats'
                                        "
                                        class="space-y-4 border-t border-zinc-100 p-3.5 text-xs dark:border-zinc-800"
                                    >
                                        <!-- Bagan 1 -->
                                        <div
                                            class="rounded-xl border border-zinc-200/80 bg-zinc-50/50 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="mb-2 text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Bagan 1 (Statistik Utama)
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Angka / Nilai</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta1_val"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta1_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Label /
                                                        Keterangan</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta1_label"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta1_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <IconPicker
                                                    v-model="
                                                        form.settings
                                                            .gallery_meta1_icon
                                                    "
                                                    label="Ikon Bagan 1"
                                                />
                                            </div>
                                        </div>

                                        <!-- Bagan 2 -->
                                        <div
                                            class="rounded-xl border border-zinc-200/80 bg-zinc-50/50 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="mb-2 text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Bagan 2 (Tahun Pendirian)
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Angka / Nilai</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta2_val"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta2_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Label /
                                                        Keterangan</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta2_label"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta2_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <IconPicker
                                                    v-model="
                                                        form.settings
                                                            .gallery_meta2_icon
                                                    "
                                                    label="Ikon Bagan 2"
                                                />
                                            </div>
                                        </div>

                                        <!-- Bagan 3 -->
                                        <div
                                            class="rounded-xl border border-zinc-200/80 bg-zinc-50/50 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="mb-2 text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Bagan 3 (Pusat Arsip)
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Angka / Nilai</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta3_val"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta3_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Label /
                                                        Keterangan</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta3_label"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta3_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <IconPicker
                                                    v-model="
                                                        form.settings
                                                            .gallery_meta3_icon
                                                    "
                                                    label="Ikon Bagan 3"
                                                />
                                            </div>
                                        </div>

                                        <!-- Bagan 4 -->
                                        <div
                                            class="rounded-xl border border-zinc-200/80 bg-zinc-50/50 p-2.5 dark:border-zinc-700/80 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="mb-2 text-[11px] font-extrabold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Bagan 4 (Dzuriah Lintas
                                                Generasi)
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Angka / Nilai</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta4_val"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta4_val
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-500"
                                                        >Label /
                                                        Keterangan</label
                                                    >
                                                    <input
                                                        id="input-gallery_meta4_label"
                                                        v-model="
                                                            form.settings
                                                                .gallery_meta4_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <IconPicker
                                                    v-model="
                                                        form.settings
                                                            .gallery_meta4_icon
                                                    "
                                                    label="Ikon Bagan 4"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion G3: Atur Urutan Foto & Pin 4 Teratas -->
                                <div
                                    id="accordion-gallery_reorder"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'gallery_reorder'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white hover:bg-zinc-50/50 dark:bg-zinc-900 dark:hover:bg-zinc-800/40'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between p-3.5 text-left"
                                        @click="
                                            activeAccordion =
                                                activeAccordion ===
                                                'gallery_reorder'
                                                    ? ''
                                                    : 'gallery_reorder'
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-500/10 text-purple-800 dark:bg-purple-400/10 dark:text-purple-300"
                                            >
                                                <Pin
                                                    class="h-4 w-4 fill-current"
                                                />
                                            </div>
                                            <div>
                                                <h3
                                                    class="text-xs font-black text-zinc-900 dark:text-white"
                                                >
                                                    3. Urutan Foto & Pin 4
                                                    Teratas
                                                </h3>
                                                <p
                                                    class="text-[10px] text-zinc-500"
                                                >
                                                    Geser card langsung &
                                                    sematkan 4 foto
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="rounded-full bg-purple-100 px-2 py-0.5 text-[10px] font-bold text-purple-800 dark:bg-purple-950 dark:text-purple-300"
                                            >
                                                Interaktif
                                            </span>
                                            <ChevronDown
                                                class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                                :class="{
                                                    'rotate-180':
                                                        activeAccordion ===
                                                        'gallery_reorder',
                                                }"
                                            />
                                        </div>
                                    </button>

                                    <div
                                        v-show="
                                            activeAccordion ===
                                            'gallery_reorder'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 text-xs dark:border-zinc-800"
                                    >
                                        <div
                                            class="rounded-xl bg-amber-50 p-3 text-amber-900 dark:bg-amber-950/40 dark:text-amber-200"
                                        >
                                            <div
                                                class="flex items-center gap-1.5 font-bold"
                                            >
                                                <Sparkles
                                                    class="h-4 w-4 text-amber-600 dark:text-amber-400"
                                                />
                                                <span
                                                    >Fitur Pengurutan Langsung
                                                    (Live Drag)</span
                                                >
                                            </div>
                                            <p
                                                class="mt-1 text-[11px] leading-relaxed text-amber-800/90 dark:text-amber-300/90"
                                            >
                                                Anda dapat langsung menggeser
                                                kartu foto di jendela pratinjau
                                                kanan dengan mouse (drag & drop)
                                                atau tombol panah kiri/kanan.
                                                Urutan akan tersimpan otomatis.
                                            </p>
                                        </div>

                                        <div
                                            class="rounded-xl bg-emerald-50 p-3 text-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200"
                                        >
                                            <div
                                                class="flex items-center gap-1.5 font-bold"
                                            >
                                                <Pin
                                                    class="h-4 w-4 fill-current text-emerald-600 dark:text-emerald-400"
                                                />
                                                <span
                                                    >Fitur Pin 4 Foto
                                                    Teratas</span
                                                >
                                            </div>
                                            <p
                                                class="mt-1 text-[11px] leading-relaxed text-emerald-800/90 dark:text-emerald-300/90"
                                            >
                                                Klik tombol
                                                <strong>Pin</strong> di atas
                                                setiap kartu foto pada pratinjau
                                                kanan. Maksimal 4 foto pilihan
                                                utama akan diposisikan di paling
                                                atas dengan lencana emas
                                                <em>Pilihan Utama</em>.
                                            </p>
                                        </div>

                                        <div class="pt-1">
                                            <a
                                                href="/superadmin/gallery"
                                                target="_blank"
                                                class="shadow-xs inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#1B4D20] px-3.5 py-2.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-zinc-950 dark:hover:bg-[#ffc720]"
                                            >
                                                <ExternalLink
                                                    class="h-3.5 w-3.5"
                                                />
                                                <span
                                                    >Buka Manajemen Data Galeri
                                                    Lengkap</span
                                                >
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion Galeri 4: Banner Titip Kenangan (CTA) -->
                                <div
                                    id="accordion-gallery_cta"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'gallery_cta'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white hover:bg-zinc-50/50 dark:bg-zinc-900 dark:hover:bg-zinc-800/40'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between p-3.5 text-left transition"
                                        @click="
                                            activeAccordion =
                                                activeAccordion ===
                                                'gallery_cta'
                                                    ? ''
                                                    : 'gallery_cta'
                                        "
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100 text-[#1B4D20] dark:bg-emerald-950/80 dark:text-emerald-300"
                                            >
                                                <Upload class="h-3.5 w-3.5" />
                                            </div>
                                            <div>
                                                <h4
                                                    class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >
                                                    Banner Ajakan Titip Kenangan
                                                    (CTA)
                                                </h4>
                                                <p
                                                    class="text-[10px] text-zinc-400"
                                                >
                                                    Judul, narasi, keunggulan &
                                                    tombol kirim
                                                </p>
                                            </div>
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion ===
                                                'gallery_cta'
                                                    ? 'rotate-180 text-[#1B4D20] dark:text-[#F5B800]'
                                                    : ''
                                            "
                                        />
                                    </button>

                                    <div
                                        v-show="
                                            activeAccordion === 'gallery_cta'
                                        "
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800/60"
                                    >
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-500"
                                                >Judul Banner Ajakan</label
                                            >
                                            <input
                                                id="input-gallery_cta_title"
                                                v-model="
                                                    form.settings
                                                        .gallery_cta_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                placeholder="Apakah Anda Memiliki Foto Leluhur..."
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-500"
                                                >Deskripsi / Paragraf
                                                Ajakan</label
                                            >
                                            <textarea
                                                id="input-gallery_cta_description"
                                                v-model="
                                                    form.settings
                                                        .gallery_cta_description
                                                "
                                                rows="3"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                placeholder="Jangan biarkan kisah dan potret leluhur..."
                                            ></textarea>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Keunggulan 1</label
                                                >
                                                <input
                                                    id="input-gallery_cta_badge1"
                                                    v-model="
                                                        form.settings
                                                            .gallery_cta_badge1
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-medium dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    placeholder="Kurasi resmi oleh..."
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Keunggulan 2</label
                                                >
                                                <input
                                                    id="input-gallery_cta_badge2"
                                                    v-model="
                                                        form.settings
                                                            .gallery_cta_badge2
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-medium dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    placeholder="Aman & terlindungi..."
                                                />
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Teks Tombol 1
                                                    (Titip)</label
                                                >
                                                <input
                                                    id="input-gallery_cta_btn1_text"
                                                    v-model="
                                                        form.settings
                                                            .gallery_cta_btn1_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-bold dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    placeholder="Titipkan Kenangan Sekarang"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-500"
                                                    >Teks Tombol 2 (WA)</label
                                                >
                                                <input
                                                    id="input-gallery_cta_btn2_text"
                                                    v-model="
                                                        form.settings
                                                            .gallery_cta_btn2_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 text-xs font-medium dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    placeholder="Kirim Melalui WhatsApp"
                                                />
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-500"
                                                >Tautan / Link WhatsApp
                                                Sekretariat</label
                                            >
                                            <input
                                                id="input-gallery_cta_wa_url"
                                                v-model="
                                                    form.settings
                                                        .gallery_cta_wa_url
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-lg border border-zinc-300 bg-white px-2.5 py-1 font-mono text-xs text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                                placeholder="https://wa.me/6281234567890?text=..."
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ======================================================== -->
                            <!-- TAB: HALAMAN TANYA JAWAB (FAQ)                           -->
                            <!-- ======================================================== -->
                            <div
                                v-show="activeCmsTab === 'faq'"
                                class="space-y-2"
                            >
                                <!-- Accordion FAQ 1: Header & Pengantar FAQ -->
                                <div
                                    id="accordion-faq_hero"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'faq_hero'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white hover:bg-zinc-50/50 dark:bg-zinc-900 dark:hover:bg-zinc-800/40'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition"
                                        @click="toggleAccordion('faq_hero')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <HelpCircle
                                                class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                            >
                                                1. Header & Pencarian FAQ
                                            </span>
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'faq_hero'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'faq_hero'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Badge / Label Atas
                                            </label>
                                            <input
                                                id="input-faq_badge"
                                                v-model="
                                                    form.settings.faq_badge
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Judul Utama Halaman FAQ
                                            </label>
                                            <input
                                                id="input-faq_title"
                                                v-model="
                                                    form.settings.faq_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Deskripsi Pengantar
                                            </label>
                                            <textarea
                                                id="input-faq_description"
                                                v-model="
                                                    form.settings
                                                        .faq_description
                                                "
                                                rows="3"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                            <p
                                                class="mt-1 text-[10px] text-zinc-500"
                                            >
                                                Tip: Gunakan {count} untuk
                                                menampilkan total jumlah
                                                pertanyaan secara otomatis.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion FAQ 2: Kelola & Tambah Butir FAQ -->
                                <div
                                    id="accordion-faq_manage"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'faq_manage'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white hover:bg-zinc-50/50 dark:bg-zinc-900 dark:hover:bg-zinc-800/40'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition"
                                        @click="toggleAccordion('faq_manage')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Sparkles
                                                class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                            >
                                                2. Butir Tanya Jawab & Kategori
                                            </span>
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'faq_manage'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="
                                            activeAccordion === 'faq_manage'
                                        "
                                        class="space-y-3 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div
                                            class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-3.5 dark:border-emerald-900/60 dark:bg-emerald-950/40"
                                        >
                                            <div
                                                class="flex items-start gap-2.5"
                                            >
                                                <Sparkles
                                                    class="h-4 w-4 shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                                />
                                                <div
                                                    class="text-[11px] leading-relaxed text-zinc-700 dark:text-zinc-300"
                                                >
                                                    <strong
                                                        class="font-bold text-[#1B4D20] dark:text-[#52c25e]"
                                                        >Tanya Jawab (FAQ) 100%
                                                        Dinamis!</strong
                                                    ><br />
                                                    Semua kategori dan jumlah
                                                    pertanyaan otomatis
                                                    tersinkronisasi dengan data
                                                    database. Anda dapat
                                                    menambahkan, mengedit, dan
                                                    menghapus butir FAQ langsung
                                                    di layar pratinjau atau buka
                                                    Master FAQ.
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2 pt-1">
                                            <a
                                                :href="
                                                    route(
                                                        'superadmin.faq.index',
                                                    )
                                                "
                                                target="_blank"
                                                class="shadow-xs inline-flex items-center justify-center gap-2 rounded-xl bg-[#1B4D20] px-3.5 py-2.5 text-xs font-bold text-[#F5B800] transition hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            >
                                                <span>Buka Master FAQ</span>
                                                <ExternalLink
                                                    class="h-3.5 w-3.5"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion FAQ 3: Layanan Wargi (Bottom CTA) -->
                                <div
                                    id="accordion-faq_cta"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'faq_cta'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white hover:bg-zinc-50/50 dark:bg-zinc-900 dark:hover:bg-zinc-800/40'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition"
                                        @click="toggleAccordion('faq_cta')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <MessageCircle
                                                class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                            >
                                                3. Bantuan & Layanan Wargi
                                            </span>
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'faq_cta'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'faq_cta'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Badge Layanan Wargi
                                            </label>
                                            <input
                                                id="input-faq_cta_badge"
                                                v-model="
                                                    form.settings.faq_cta_badge
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Judul Ajakan
                                            </label>
                                            <input
                                                id="input-faq_cta_title"
                                                v-model="
                                                    form.settings.faq_cta_title
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                            >
                                                Deskripsi Ajakan
                                            </label>
                                            <textarea
                                                id="input-faq_cta_desc"
                                                v-model="
                                                    form.settings.faq_cta_desc
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >
                                                    Teks Tombol WhatsApp
                                                </label>
                                                <input
                                                    id="input-faq_cta_btn1_text"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn1_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >
                                                    Nomor WA (Opsional)
                                                </label>
                                                <input
                                                    id="input-faq_cta_btn1_url"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn1_url
                                                    "
                                                    type="text"
                                                    placeholder="Default kontak"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                            >
                                                Template Pesan WhatsApp Otomatis
                                            </label>
                                            <textarea
                                                id="input-faq_cta_btn1_message"
                                                v-model="
                                                    form.settings
                                                        .faq_cta_btn1_message
                                                "
                                                rows="2"
                                                placeholder="Halo Pengurus KWS, saya ingin bertanya..."
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            ></textarea>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >
                                                    Teks Tombol Kedua
                                                </label>
                                                <input
                                                    id="input-faq_cta_btn2_text"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn2_text
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >
                                                    Tautan Tombol Kedua
                                                </label>
                                                <input
                                                    id="input-faq_cta_btn2_url"
                                                    v-model="
                                                        form.settings
                                                            .faq_cta_btn2_url
                                                    "
                                                    type="text"
                                                    placeholder="/laporkan-masalah"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ======================================================== -->
                            <!-- TAB 3: PENGATURAN GLOBAL WEBSITE                         -->
                            <!-- ======================================================== -->
                            <div
                                v-show="activeCmsTab === 'global'"
                                class="space-y-2"
                            >
                                <!-- Accordion 1: Identitas & Slogan -->
                                <div
                                    id="accordion-general"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'general'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('general')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Globe
                                                class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >1. Identitas & Logo Situs</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'general'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'general'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Nama Situs Resmi</label
                                            >
                                            <input
                                                id="input-site_name"
                                                v-model="
                                                    form.settings.site_name
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Tagline Portal</label
                                            >
                                            <input
                                                id="input-site_tagline"
                                                v-model="
                                                    form.settings.site_tagline
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Slogan Kasepuhan (Sunda)</label
                                            >
                                            <input
                                                id="input-site_slogan"
                                                v-model="
                                                    form.settings.site_slogan
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Gambar Logo Resmi KWS</label
                                            >
                                            <div
                                                class="mt-1 flex items-center gap-2"
                                            >
                                                <input
                                                    id="input-site_logo_url"
                                                    v-model="
                                                        form.settings
                                                            .site_logo_url
                                                    "
                                                    type="text"
                                                    class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <label
                                                    class="inline-flex flex-shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-100 px-3 py-2 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                >
                                                    <Upload
                                                        class="h-3.5 w-3.5"
                                                    />
                                                    <span
                                                        v-if="
                                                            isUploading ===
                                                            'site_logo_url'
                                                        "
                                                        >...</span
                                                    >
                                                    <span
                                                        v-else
                                                        class="hidden sm:inline"
                                                        >Upload</span
                                                    >
                                                    <input
                                                        type="file"
                                                        accept="image/*"
                                                        class="hidden"
                                                        :disabled="
                                                            isUploading !== null
                                                        "
                                                        @change="
                                                            (e) =>
                                                                uploadFile(
                                                                    e,
                                                                    'site_logo_url',
                                                                )
                                                        "
                                                    />
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 2: Kontak & Sekretariat -->
                                <div
                                    id="accordion-contact"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'contact'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('contact')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Phone
                                                class="h-4 w-4 text-blue-500"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >2. Kontak & Sekretariat</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'contact'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'contact'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[11px] font-bold text-zinc-700 dark:text-zinc-300"
                                                >Alamat Bale Kasepuhan</label
                                            >
                                            <textarea
                                                id="input-contact_address"
                                                v-model="
                                                    form.settings
                                                        .contact_address
                                                "
                                                rows="2"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-2.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >WhatsApp Resmi</label
                                                >
                                                <input
                                                    id="input-contact_whatsapp"
                                                    v-model="
                                                        form.settings
                                                            .contact_whatsapp
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Email Resmi</label
                                                >
                                                <input
                                                    id="input-contact_email"
                                                    v-model="
                                                        form.settings
                                                            .contact_email
                                                    "
                                                    type="email"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 3: Media Sosial -->
                                <div
                                    id="accordion-social"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'social'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('social')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <Share2
                                                class="h-4 w-4 text-purple-500"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >3. Media Sosial</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'social'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'social'"
                                        class="space-y-3.5 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >Instagram</label
                                            >
                                            <input
                                                id="input-social_instagram"
                                                v-model="
                                                    form.settings
                                                        .social_instagram
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >YouTube Channel</label
                                            >
                                            <input
                                                id="input-social_youtube"
                                                v-model="
                                                    form.settings.social_youtube
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label
                                                class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                >Facebook Page</label
                                            >
                                            <input
                                                id="input-social_facebook"
                                                v-model="
                                                    form.settings
                                                        .social_facebook
                                                "
                                                type="text"
                                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion 4: Footer & Hak Cipta -->
                                <div
                                    id="accordion-footer"
                                    class="overflow-hidden rounded-2xl border border-zinc-200 transition dark:border-zinc-800"
                                    :class="
                                        activeAccordion === 'footer'
                                            ? 'bg-zinc-50/70 ring-1 ring-[#1B4D20]/40 dark:bg-zinc-800/50 dark:ring-[#F5B800]/40'
                                            : 'bg-white dark:bg-zinc-900'
                                    "
                                >
                                    <button
                                        type="button"
                                        class="flex w-full items-center justify-between px-3.5 py-3 text-left transition hover:bg-zinc-100/60 dark:hover:bg-zinc-800/80"
                                        @click="toggleAccordion('footer')"
                                    >
                                        <div class="flex items-center gap-2.5">
                                            <LayoutTemplate
                                                class="h-4 w-4 text-teal-500"
                                            />
                                            <span
                                                class="text-xs font-bold text-zinc-900 dark:text-white"
                                                >4. Footer & Hak Cipta</span
                                            >
                                        </div>
                                        <ChevronDown
                                            class="h-4 w-4 text-zinc-400 transition-transform duration-200"
                                            :class="
                                                activeAccordion === 'footer'
                                                    ? 'rotate-180'
                                                    : ''
                                            "
                                        />
                                    </button>
                                    <div
                                        v-show="activeAccordion === 'footer'"
                                        class="space-y-4 border-t border-zinc-100 p-3.5 dark:border-zinc-800"
                                    >
                                        <!-- Bagian 1: Brand & Deskripsi -->
                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Kolom 1: Brand & Profil Lembaga
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Berkas Logo Website &
                                                    Footer</label
                                                >
                                                <div
                                                    class="mt-1 flex items-center gap-2"
                                                >
                                                    <div
                                                        class="shadow-xs relative flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 bg-[#1B4D20] p-1 dark:border-zinc-700"
                                                    >
                                                        <img
                                                            :src="
                                                                form.settings
                                                                    .site_logo_url ||
                                                                '/images/logo-kws.png?v=3'
                                                            "
                                                            alt="Preview Logo"
                                                            class="h-full w-full object-contain"
                                                        />
                                                    </div>
                                                    <input
                                                        id="input-footer_logo"
                                                        v-model="
                                                            form.settings
                                                                .site_logo_url
                                                        "
                                                        type="text"
                                                        placeholder="/images/logo-kws.png"
                                                        class="w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    <label
                                                        class="inline-flex flex-shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-100 px-3 py-1.5 text-xs font-bold text-zinc-700 hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                                    >
                                                        <Upload
                                                            class="h-3.5 w-3.5"
                                                        />
                                                        <span
                                                            v-if="
                                                                isUploading ===
                                                                'site_logo_url'
                                                            "
                                                            >...</span
                                                        >
                                                        <span
                                                            v-else
                                                            class="hidden sm:inline"
                                                            >Upload</span
                                                        >
                                                        <input
                                                            type="file"
                                                            accept="image/*"
                                                            class="hidden"
                                                            :disabled="
                                                                isUploading !==
                                                                null
                                                            "
                                                            @change="
                                                                (e) =>
                                                                    uploadFile(
                                                                        e,
                                                                        'site_logo_url',
                                                                    )
                                                            "
                                                        />
                                                    </label>
                                                </div>
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Judul Brand Footer</label
                                                >
                                                <input
                                                    id="input-footer_brand_title"
                                                    v-model="
                                                        form.settings
                                                            .footer_brand_title
                                                    "
                                                    type="text"
                                                    placeholder="Contoh: KWS"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Deskripsi Ringkas
                                                    Footer</label
                                                >
                                                <div
                                                    id="input-footer_description"
                                                    class="mt-1"
                                                >
                                                    <TipTapRichEditor
                                                        v-model="
                                                            form.settings
                                                                .footer_description
                                                        "
                                                        placeholder="Tuliskan deskripsi lembaga di footer..."
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Bagian 2: Navigasi Cepat -->
                                        <div
                                            class="space-y-2.5 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Kolom 2: Navigasi Cepat
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Judul Kolom</label
                                                >
                                                <input
                                                    id="input-footer_nav_title"
                                                    v-model="
                                                        form.settings
                                                            .footer_nav_title
                                                    "
                                                    type="text"
                                                    placeholder="Navigasi Cepat"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Link 1 (Beranda)</label
                                                    >
                                                    <input
                                                        id="input-footer_nav_home_label"
                                                        v-model="
                                                            form.settings
                                                                .footer_nav_home_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Link 2 (Tentang
                                                        Kami)</label
                                                    >
                                                    <input
                                                        id="input-footer_nav_about_label"
                                                        v-model="
                                                            form.settings
                                                                .footer_nav_about_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Link 3 (Galeri)</label
                                                    >
                                                    <input
                                                        id="input-footer_nav_gallery_label"
                                                        v-model="
                                                            form.settings
                                                                .footer_nav_gallery_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Link 4 (FAQ)</label
                                                    >
                                                    <input
                                                        id="input-footer_nav_faq_label"
                                                        v-model="
                                                            form.settings
                                                                .footer_nav_faq_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Bagian 3: Hubungi Kami -->
                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Kolom 3: Hubungi Kami & Alamat
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Judul Kolom</label
                                                >
                                                <input
                                                    id="input-footer_contact_title"
                                                    v-model="
                                                        form.settings
                                                            .footer_contact_title
                                                    "
                                                    type="text"
                                                    placeholder="Hubungi Kami"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Telepon</label
                                                    >
                                                    <input
                                                        id="input-footer_phone"
                                                        v-model="
                                                            form.settings
                                                                .footer_phone
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Surel Resmi</label
                                                    >
                                                    <input
                                                        id="input-footer_email"
                                                        v-model="
                                                            form.settings
                                                                .footer_email
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Alamat Sekretariat</label
                                                >
                                                <textarea
                                                    id="input-footer_address"
                                                    v-model="
                                                        form.settings
                                                            .footer_address
                                                    "
                                                    rows="2"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                ></textarea>
                                            </div>
                                        </div>

                                        <!-- Bagian 4: Hak Cipta & Legalitas -->
                                        <div
                                            class="space-y-2 rounded-xl border border-zinc-200 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-800/40"
                                        >
                                            <div
                                                class="text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                Bilah Bawah: Hak Cipta &
                                                Legalitas
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                    >Teks Hak Cipta</label
                                                >
                                                <input
                                                    id="input-footer_copyright"
                                                    v-model="
                                                        form.settings
                                                            .footer_copyright
                                                    "
                                                    type="text"
                                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Link Kebijakan
                                                        Privasi</label
                                                    >
                                                    <input
                                                        id="input-footer_privacy_label"
                                                        v-model="
                                                            form.settings
                                                                .footer_privacy_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-bold text-zinc-600 dark:text-zinc-400"
                                                        >Link Ketentuan
                                                        Layanan</label
                                                    >
                                                    <input
                                                        id="input-footer_terms_label"
                                                        v-model="
                                                            form.settings
                                                                .footer_terms_label
                                                        "
                                                        type="text"
                                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                </div>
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
                                class="shadow-xs active:scale-98 flex w-full items-center justify-center gap-2 rounded-xl bg-[#1B4D20] py-2.5 text-xs font-black text-white transition hover:bg-[#123616] disabled:opacity-50 dark:bg-[#F5B800] dark:text-zinc-950"
                                @click="submit"
                            >
                                <RefreshCw
                                    v-if="form.processing"
                                    class="h-3.5 w-3.5 animate-spin"
                                />
                                <Save v-else class="h-3.5 w-3.5" />
                                <span>{{
                                    form.processing
                                        ? 'Menyimpan...'
                                        : 'Simpan Semua Perubahan'
                                }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- DRAGGABLE SPLIT PANE DIVIDER BAR -->
                    <div
                        class="group/splitter relative z-30 hidden cursor-col-resize select-none items-center justify-center px-1.5 transition-all lg:flex"
                        :class="
                            isSplitterDragging
                                ? 'bg-emerald-500/10 dark:bg-emerald-400/10'
                                : ''
                        "
                        title="Tahan & geser untuk melebarkan atau mengecilkan window (Double-click untuk reset)"
                        @mousedown="startSplitterDrag"
                        @dblclick="resetSidebarWidth"
                    >
                        <!-- Center Divider Line / Grip -->
                        <div
                            class="h-[80%] w-1 rounded-full bg-zinc-200 transition-all group-hover/splitter:w-1.5 group-hover/splitter:bg-[#1B4D20] dark:bg-zinc-800 dark:group-hover/splitter:bg-[#F5B800]"
                            :class="
                                isSplitterDragging
                                    ? '!w-1.5 !bg-[#1B4D20] dark:!bg-[#F5B800]'
                                    : ''
                            "
                        />

                        <!-- Toggle Collapse / Expand Button on Divider -->
                        <button
                            type="button"
                            class="absolute top-1/2 z-40 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full border border-zinc-200 bg-white text-zinc-600 shadow-md transition hover:bg-zinc-50 hover:text-[#1B4D20] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:text-[#F5B800]"
                            :title="
                                isSidebarCollapsed
                                    ? 'Buka Inspektor Konten (Tampilkan Panel Kiri)'
                                    : 'Sembunyikan Inspektor Konten (Lebarkan Layar Kanan Penuh)'
                            "
                            @click.stop="toggleSidebarCollapse"
                        >
                            <ChevronRight
                                v-if="isSidebarCollapsed"
                                class="h-3.5 w-3.5"
                            />
                            <ChevronLeft v-else class="h-3.5 w-3.5" />
                        </button>
                    </div>

                    <!-- RIGHT COLUMN: THE REAL LIVE WEBSITE VIEWPORT CANVAS -->
                    <div
                        class="flex min-w-0 flex-1 flex-col overflow-hidden rounded-3xl border border-zinc-200/90 bg-zinc-900/5 shadow-inner dark:border-zinc-800 dark:bg-black/30"
                        style="height: calc(100vh - 170px)"
                    >
                        <!-- Simulated Browser Top Bar -->
                        <div
                            class="flex flex-shrink-0 items-center justify-between border-b border-zinc-200/80 bg-white/95 px-4 py-2.5 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/95"
                        >
                            <!-- Browser Traffic Lights -->
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    class="group/tl flex h-3 w-3 items-center justify-center rounded-full bg-rose-400 transition-all hover:scale-110 hover:bg-rose-500 active:scale-95"
                                    title="Segarkan Pratinjau (Reload)"
                                    @click="reloadPreview"
                                >
                                    <span
                                        class="text-[7px] font-black leading-none text-rose-900 opacity-0 transition-opacity group-hover/tl:opacity-100"
                                        >✕</span
                                    >
                                </button>
                                <button
                                    type="button"
                                    class="group/tl flex h-3 w-3 items-center justify-center rounded-full bg-amber-400 transition-all hover:scale-110 hover:bg-amber-500 active:scale-95"
                                    title="Reset Ukuran Default Window (100%)"
                                    @click="resetPreviewWindow"
                                >
                                    <span
                                        class="text-[7px] font-black leading-none text-amber-900 opacity-0 transition-opacity group-hover/tl:opacity-100"
                                        >−</span
                                    >
                                </button>
                                <button
                                    type="button"
                                    class="group/tl flex h-3 w-3 items-center justify-center rounded-full bg-emerald-400 transition-all hover:scale-110 hover:bg-emerald-500 active:scale-95"
                                    :title="
                                        isSidebarCollapsed
                                            ? 'Kembalikan Tampilan Split'
                                            : 'Maksimalkan Layar Window (Layar Penuh)'
                                    "
                                    @click="toggleMaximizeRightWindow"
                                >
                                    <span
                                        class="text-[7px] font-black leading-none text-emerald-900 opacity-0 transition-opacity group-hover/tl:opacity-100"
                                        >+</span
                                    >
                                </button>
                            </div>

                            <!-- Address Bar with SSL Lock & Real URL -->
                            <div
                                class="shadow-2xs mx-3 flex max-w-lg flex-1 items-center justify-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-3.5 py-1 text-[11px] font-medium text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            >
                                <Lock
                                    class="h-3 w-3 flex-shrink-0"
                                    :class="
                                        isSecureProtocol
                                            ? 'text-emerald-600 dark:text-emerald-400'
                                            : 'text-zinc-400'
                                    "
                                />
                                <span
                                    class="font-mono text-zinc-800 dark:text-zinc-200"
                                >
                                    {{ realHost }}{{ activePreviewPage }}
                                </span>
                                <span
                                    class="rounded-md bg-emerald-500/10 px-1.5 py-0.5 font-mono text-[9px] font-semibold text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-400"
                                    title="Token Sesi Editor Unik Superadmin"
                                >
                                    ?kws_sec={{ cmsPreviewToken || 'auth' }}
                                </span>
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

                            <!-- Status & Dimension Badge + Reset Size Button -->
                            <div class="flex items-center gap-1.5 sm:gap-2">
                                <button
                                    v-if="isSidebarCollapsed"
                                    type="button"
                                    class="shadow-xs inline-flex items-center gap-1 rounded-lg border border-zinc-200 bg-white px-2 py-0.5 text-[10px] font-bold text-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-[#F5B800]"
                                    title="Buka Inspektor Konten"
                                    @click="isSidebarCollapsed = false"
                                >
                                    <Sliders class="h-3 w-3" />
                                    <span>Inspektor</span>
                                </button>

                                <span
                                    class="hidden items-center gap-1 rounded-full bg-[#1B4D20]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800] sm:inline-flex"
                                    title="Dimensi Ukuran Window Saat Ini"
                                >
                                    {{ currentDimensionLabel }}
                                </span>

                                <button
                                    v-if="previewWindowWidth !== '100%'"
                                    type="button"
                                    class="shadow-xs inline-flex items-center gap-1 rounded-lg border border-zinc-200 bg-white px-2 py-0.5 text-[10px] font-bold text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                    title="Kembalikan ke Lebar 100%"
                                    @click="resetPreviewWindow"
                                >
                                    <Maximize2 class="h-3 w-3" />
                                    <span>100%</span>
                                </button>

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
                            ref="previewContainerRef"
                            class="relative flex flex-1 select-none items-center justify-center overflow-auto p-2 sm:p-4"
                        >
                            <!-- Drag overlay to prevent iframe from intercepting mouse events -->
                            <div
                                v-if="isAnyDragging"
                                class="fixed inset-0 z-50 select-none"
                                :class="
                                    isSplitterDragging
                                        ? 'cursor-col-resize'
                                        : 'cursor-ew-resize'
                                "
                            />

                            <!-- Window Chassis Container with Handles -->
                            <div
                                ref="previewChassisRef"
                                class="relative h-full overflow-hidden bg-white shadow-2xl transition-all duration-150 dark:bg-zinc-950"
                                :style="
                                    activeViewport === 'desktop' &&
                                    previewWindowWidth !== '100%'
                                        ? {
                                              width: `${previewWindowWidth}px`,
                                              maxWidth: '100%',
                                          }
                                        : {}
                                "
                                :class="[
                                    activeViewport === 'desktop' &&
                                    previewWindowWidth === '100%'
                                        ? 'w-full rounded-2xl'
                                        : '',
                                    activeViewport === 'desktop' &&
                                    previewWindowWidth !== '100%'
                                        ? 'rounded-2xl border-2 border-dashed border-[#1B4D20]/40 shadow-2xl dark:border-[#52c25e]/40'
                                        : '',
                                    activeViewport === 'tablet'
                                        ? 'max-h-[920px] w-[768px] rounded-[2.5rem] border-[10px] border-zinc-800'
                                        : '',
                                    activeViewport === 'mobile'
                                        ? 'max-h-[820px] w-[390px] rounded-[3rem] border-[12px] border-zinc-800'
                                        : '',
                                ]"
                            >
                                <!-- Left Resize Handle for Freeform Window Width -->
                                <div
                                    v-if="activeViewport === 'desktop'"
                                    class="group/left-handle absolute bottom-0 left-0 top-0 z-30 flex w-3 cursor-ew-resize items-center justify-center"
                                    title="Tahan & geser untuk melebarkan atau mengecilkan window"
                                    @mousedown="
                                        startWindowResize($event, 'left')
                                    "
                                >
                                    <div
                                        class="h-14 w-1 rounded-full bg-zinc-300 opacity-40 transition-all group-hover/left-handle:w-1.5 group-hover/left-handle:bg-[#1B4D20] group-hover/left-handle:opacity-100 dark:bg-zinc-600 dark:group-hover/left-handle:bg-[#F5B800]"
                                        :class="
                                            isWindowChassisDragging &&
                                            activeDragHandle === 'left'
                                                ? '!w-1.5 !bg-[#1B4D20] !opacity-100 dark:!bg-[#F5B800]'
                                                : ''
                                        "
                                    />
                                </div>

                                <!-- Right Resize Handle for Freeform Window Width -->
                                <div
                                    v-if="activeViewport === 'desktop'"
                                    class="group/right-handle absolute bottom-0 right-0 top-0 z-30 flex w-3 cursor-ew-resize items-center justify-center"
                                    title="Tahan & geser untuk melebarkan atau mengecilkan window"
                                    @mousedown="
                                        startWindowResize($event, 'right')
                                    "
                                >
                                    <div
                                        class="h-14 w-1 rounded-full bg-zinc-300 opacity-40 transition-all group-hover/right-handle:w-1.5 group-hover/right-handle:bg-[#1B4D20] group-hover/right-handle:opacity-100 dark:bg-zinc-600 dark:group-hover/right-handle:bg-[#F5B800]"
                                        :class="
                                            isWindowChassisDragging &&
                                            activeDragHandle === 'right'
                                                ? '!w-1.5 !bg-[#1B4D20] !opacity-100 dark:!bg-[#F5B800]'
                                                : ''
                                        "
                                    />
                                </div>

                                <!-- Notch for Mobile / Tablet -->
                                <div
                                    v-if="activeViewport !== 'desktop'"
                                    class="flex h-5 w-full items-center justify-center bg-zinc-800"
                                >
                                    <div
                                        class="h-2.5 w-24 rounded-full bg-zinc-900"
                                    />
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
            </main>

            <!-- Global Admin Footer -->
            <AdminFooter />
        </div>
    </div>
</template>
