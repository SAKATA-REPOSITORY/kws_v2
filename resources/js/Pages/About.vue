<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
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
    getOrgArticlePhoto,
    parseOrgArticlesJson,
    parseOrgOfficersJson,
    parseOrgProvisionsJson,
} from '@/data/aboutOrgDefaults';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Award,
    BookOpen,
    Building2,
    Calendar,
    Check,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    ChevronUp,
    Compass,
    Crown,
    Eye,
    Flag,
    Flame,
    Gem,
    GripVertical,
    HeartHandshake,
    HelpCircle,
    History,
    Landmark,
    Library,
    Mail,
    MapPin,
    MessageCircle,
    Pencil,
    Plus,
    Scroll,
    Shield,
    ShieldCheck,
    Star,
    Trash2,
    TreeDeciduous,
    Upload,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

const { t } = useLocale();
const page = usePage();
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);

// ==========================================
// LIVE CUSTOMIZER & DYNAMIC SETTINGS SYNC
// ==========================================
const customizerOverrides = ref<Record<string, any>>({});

const isSuperAdmin = computed(() => {
    const user = (page.props.auth as any)?.user;
    return Boolean(user && user.role === 'superadmin');
});

const isCustomizerMode = computed(() => {
    if (!isSuperAdmin.value) return false;
    if (typeof window === 'undefined') return false;

    // Standalone public tab: never customizer mode
    if (window.self === window.top) {
        return false;
    }

    // Inside iframe: check if embedded in Superadmin CMS Live Builder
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
});

function getSetting(key: string, fallback = ''): string {
    if (
        customizerOverrides.value[key] !== undefined &&
        customizerOverrides.value[key] !== null
    ) {
        return String(customizerOverrides.value[key]);
    }
    if (
        siteSettings.value[key] !== undefined &&
        siteSettings.value[key] !== null
    ) {
        return String(siteSettings.value[key]);
    }
    return fallback;
}

// ==========================================
// 4 PRINSIP DASAR PENJAGAAN MARWAH
// ==========================================
const defaultKeyPrinciples = [
    {
        number: '1',
        title: 'Satu Titik Temu Seluruh Dzuriah',
        desc: 'Menjadi wadah berhimpun resmi bagi seluruh keturunan keluarga besar Sukapura tanpa membedakan status sosial, ekonomi, maupun wilayah domisili tinggal.',
    },
    {
        number: '2',
        title: 'Merawat Obor Silsilah Abadi',
        desc: 'Mencegah terjadinya pareumeun obor (terputusnya rantai ingatan silsilah) melalui dokumentasi digital yang akurat, terstruktur, dan mudah ditelusuri.',
    },
    {
        number: '3',
        title: 'Menjaga Keaslian Sejarah Tasikmalaya',
        desc: 'Mengawal orisinalitas narasi sejarah berdirinya Kadipaten Sukapura sejak 26 Juli 1632 sebagai akar peradaban Kabupaten dan Kota Tasikmalaya hari ini.',
    },
    {
        number: '4',
        title: 'Pengabdian Nyata untuk Masyarakat',
        desc: 'Meneladani budi pekerti para leluhur kasukapuraan dalam memberikan sumbangsih positif bagi pendidikan, keagamaan, budaya, dan kemajuan bangsa.',
    },
];

interface QuickEditField {
    key: string;
    label: string;
    type: 'text' | 'textarea' | 'image' | 'logo-library';
    value: string;
}

const iconMap: Record<string, any> = {
    landmark: Landmark,
    crown: Crown,
    building: Building2,
    tree: TreeDeciduous,
    shield: Shield,
    'shield-check': ShieldCheck,
    users: Users,
    gem: Gem,
    scroll: Scroll,
    book: BookOpen,
    award: Award,
    compass: Compass,
    flame: Flame,
    flag: Flag,
    star: Star,
    library: Library,
    history: History,
    heart: HeartHandshake,
};

function getIconComponent(name?: string) {
    if (!name) return Landmark;
    const cleanName = name.toLowerCase().trim();
    return iconMap[cleanName] || Landmark;
}

function isCustomImage(val?: string): boolean {
    if (!val) return false;
    return (
        val.startsWith('/') ||
        val.startsWith('http://') ||
        val.startsWith('https://') ||
        val.startsWith('data:image/')
    );
}

const logoLibraryOptions = [
    {
        value: '/images/logo-kws.png',
        label: 'Logo Resmi KWS (1920)',
        isImage: true,
        image: '/images/logo-kws.png',
        description: 'Lambang otoritas resmi Kasukapuraan',
    },
    {
        value: 'landmark',
        label: 'Kadipaten & Cagar Budaya',
        icon: Landmark,
        description: 'Bale kasepuhan & cagar budaya',
    },
    {
        value: 'crown',
        label: 'Kasepuhan / Para Dalem',
        icon: Crown,
        description: 'Mahkota leluhur & para bupati',
    },
    {
        value: 'building',
        label: 'Graha & Sekretariat KWS',
        icon: Building2,
        description: 'Pusat sekretariat & himpunan',
    },
    {
        value: 'tree',
        label: 'Pohon Silsilah Trah',
        icon: TreeDeciduous,
        description: 'Garis keturunan & ranting dzuriah',
    },
    {
        value: 'shield-check',
        label: 'Otentisitas & Marwah',
        icon: ShieldCheck,
        description: 'Penjaga marwah & kemurnian nasab',
    },
    {
        value: 'users',
        label: 'Wargi & Silaturahmi',
        icon: Users,
        description: 'Ikatan kekeluargaan serumpun',
    },
    {
        value: 'gem',
        label: 'Mustika & Pusaka Karuhun',
        icon: Gem,
        description: 'Khazanah & artefak bersejarah',
    },
    {
        value: 'scroll',
        label: 'Piagam & Babad Kuno',
        icon: Scroll,
        description: 'Dokumen & naskah kasukapuraan',
    },
    {
        value: 'flame',
        label: 'Merawat Obor Silsilah',
        icon: Flame,
        description: 'Semangat abadi silsilah wargi',
    },
    {
        value: 'compass',
        label: 'Falsafah Sukapura',
        icon: Compass,
        description: 'Pedoman budi pekerti karuhun',
    },
    {
        value: 'flag',
        label: 'Panji Kebanggaan',
        icon: Flag,
        description: 'Identitas & kehormatan warga',
    },
];

function getLogoLabel(val?: string): string {
    if (!val || val === 'landmark')
        return 'Kadipaten & Cagar Budaya (Ikon Default)';
    const found = logoLibraryOptions.find((opt) => opt.value === val);
    if (found) return found.label;
    if (isCustomImage(val)) return 'Logo Kustom (' + val + ')';
    return val;
}

const showQuickEditModal = ref(false);
const quickEditTitle = ref('');
const quickEditFields = ref<QuickEditField[]>([]);
const currentEditingTimelineIdx = ref<number | null>(null);
const currentEditingSiteIdx = ref<number | null>(null);
const currentEditingFalsafahIdx = ref<number | null>(null);
const currentEditingProgramIdx = ref<number | null>(null);
const currentEditingPrincipleIdx = ref<number | null>(null);
const currentEditingMisiIdx = ref<number | null>(null);
const currentEditingOrgOfficer = ref<{
    listKey: 'about_org_puser' | 'about_org_pusat';
    tierId: 'puser' | 'pusat';
    idx: number;
} | null>(null);
const currentEditingOrgArticle = ref<{
    listKey: 'about_org_pusat_items' | 'about_org_korwil_items';
    scope: 'pusat' | 'korwil';
    idx: number;
} | null>(null);
const currentEditingOrgProvisionIdx = ref<number | null>(null);
const isQuickUploading = ref(false);

const draggedCardType = ref<string | null>(null);
const draggedCardIdx = ref<number | null>(null);
const dropTargetCardIdx = ref<number | null>(null);

async function handleQuickImageUpload(event: Event, field: QuickEditField) {
    const input = event.target as HTMLInputElement;
    if (!input.files || input.files.length === 0) return;
    const file = input.files[0];
    const formData = new FormData();
    formData.append('file', file);
    isQuickUploading.value = true;
    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';
        const res = await fetch('/superadmin/cms/upload-media', {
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
            field.value = data.url;
            onQuickFieldChange(field.key, data.url);
        }
    } catch (e) {
        console.error('Upload media error:', e);
    } finally {
        isQuickUploading.value = false;
        input.value = '';
    }
}

function notifyCustomizer(fieldKey: string) {
    if (!isCustomizerMode.value) return;
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_ELEMENT_CLICKED',
                key: fieldKey,
                field: fieldKey,
                page: '/tentang-kami',
            },
            '*',
        );
    }
}

function openQuickEdit(section: string, targetKey?: string) {
    let focusKey = targetKey || '';
    if (!section.startsWith('about_timeline_')) {
        currentEditingTimelineIdx.value = null;
    }
    if (!section.startsWith('about_site_')) {
        currentEditingSiteIdx.value = null;
    }
    if (!section.startsWith('about_falsafah_')) {
        currentEditingFalsafahIdx.value = null;
    }
    if (!section.startsWith('about_program_')) {
        currentEditingProgramIdx.value = null;
    }
    if (
        !section.startsWith('about_principle_') &&
        !section.startsWith('about_p')
    ) {
        currentEditingPrincipleIdx.value = null;
    }
    if (
        !section.startsWith('about_misi_item_') &&
        !section.startsWith('about_misi_') &&
        !section.match(/^about_misi\d+$/)
    ) {
        currentEditingMisiIdx.value = null;
    }
    currentEditingOrgOfficer.value = null;
    currentEditingOrgArticle.value = null;
    currentEditingOrgProvisionIdx.value = null;

    if (section === 'about_org_header') {
        quickEditTitle.value = 'Judul & Pengantar Struktur Kepengurusan';
        focusKey = 'about_org_title';
        quickEditFields.value = [
            {
                key: 'about_org_badge',
                label: 'Badge / Pasal AD',
                type: 'text',
                value: getSetting('about_org_badge', DEFAULT_ORG_BADGE),
            },
            {
                key: 'about_org_title',
                label: 'Judul Utama Struktur',
                type: 'text',
                value: getSetting('about_org_title', DEFAULT_ORG_TITLE),
            },
            {
                key: 'about_org_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                value: getSetting('about_org_desc', DEFAULT_ORG_DESC),
            },
        ];
    } else if (
        section === 'about_org_puser_header' ||
        section === 'about_org_pusat_header'
    ) {
        const isPuser = section === 'about_org_puser_header';
        quickEditTitle.value = isPuser
            ? 'Judul Kelompok Kepengurusan Puser'
            : 'Judul Kelompok Kepengurusan Pusat';
        focusKey = section;
        quickEditFields.value = [
            {
                key: isPuser
                    ? 'about_org_puser_title'
                    : 'about_org_pusat_title',
                label: 'Judul Kelompok',
                type: 'text',
                value: getSetting(
                    isPuser ? 'about_org_puser_title' : 'about_org_pusat_title',
                    isPuser ? DEFAULT_ORG_PUSER_TITLE : DEFAULT_ORG_PUSAT_TITLE,
                ),
            },
            {
                key: isPuser
                    ? 'about_org_puser_subtitle'
                    : 'about_org_pusat_subtitle',
                label: 'Subjudul Penjelasan',
                type: 'text',
                value: getSetting(
                    isPuser
                        ? 'about_org_puser_subtitle'
                        : 'about_org_pusat_subtitle',
                    isPuser
                        ? DEFAULT_ORG_PUSER_SUBTITLE
                        : DEFAULT_ORG_PUSAT_SUBTITLE,
                ),
            },
        ];
    } else if (section.match(/^about_org_(puser|pusat)_(\d+)$/)) {
        const match = section.match(/^about_org_(puser|pusat)_(\d+)$/);
        const tierId = (match?.[1] === 'pusat' ? 'pusat' : 'puser') as
            'puser' | 'pusat';
        const idx = match ? parseInt(match[2], 10) : 0;
        const listKey =
            tierId === 'puser' ? 'about_org_puser' : 'about_org_pusat';
        const fallback =
            tierId === 'puser' ? DEFAULT_ORG_PUSER : DEFAULT_ORG_PUSAT;
        const officers = parseOrgOfficersJson(
            getDynamicSettingRaw(listKey),
            fallback,
        );
        const officer = officers[idx] || officers[0];
        currentEditingOrgOfficer.value = { listKey, tierId, idx };
        quickEditTitle.value = `Edit Pengurus #${idx + 1} (${officer?.role || tierId.toUpperCase()})`;
        focusKey = `about_org_${tierId}_${idx}`;
        quickEditFields.value = [
            {
                key: `about_org_${tierId}_${idx}_photo`,
                label: 'Foto Pengurus',
                type: 'image',
                value: officer?.photo || '',
            },
            {
                key: `about_org_${tierId}_${idx}_role`,
                label: 'Jabatan',
                type: 'text',
                value: officer?.role || '',
            },
            {
                key: `about_org_${tierId}_${idx}_name`,
                label: 'Nama Lengkap',
                type: 'text',
                value: officer?.name || '',
            },
            {
                key: `about_org_${tierId}_${idx}_period`,
                label: 'Tahun Jabatan',
                type: 'text',
                value: officer?.period || '',
            },
            {
                key: `about_org_${tierId}_${idx}_bio`,
                label: 'Bio Singkat (Tampil di Kartu)',
                type: 'textarea',
                value: officer?.bio || '',
            },
            {
                key: `about_org_${tierId}_${idx}_detail_bio`,
                label: 'Profil / Biografi Lengkap (Pop-up Detail)',
                type: 'textarea',
                value: officer?.detail_bio || '',
            },
            {
                key: `about_org_${tierId}_${idx}_duties`,
                label: 'Tugas & Wewenang Pokok (Pop-up Detail)',
                type: 'textarea',
                value: officer?.duties || '',
            },
            {
                key: `about_org_${tierId}_${idx}_origin`,
                label: 'Asal / Wilayah / Trah (Opsional)',
                type: 'text',
                value: officer?.origin || '',
            },
            {
                key: `about_org_${tierId}_${idx}_contact`,
                label: 'Kontak / Sekretariat (Opsional)',
                type: 'text',
                value: officer?.contact || '',
            },
        ];
    } else if (
        section === 'about_org_pusat_list_header' ||
        section === 'about_org_korwil_list_header'
    ) {
        const isPusat = section === 'about_org_pusat_list_header';
        quickEditTitle.value = isPusat
            ? 'Judul Kolom Di Tingkat Pusat'
            : 'Judul Kolom Di Tingkat Korwil';
        focusKey = section;
        quickEditFields.value = [
            {
                key: isPusat
                    ? 'about_org_pusat_list_title'
                    : 'about_org_korwil_list_title',
                label: 'Judul Kolom AD Pasal 9',
                type: 'text',
                value: getSetting(
                    isPusat
                        ? 'about_org_pusat_list_title'
                        : 'about_org_korwil_list_title',
                    isPusat
                        ? DEFAULT_ORG_PUSAT_LIST_TITLE
                        : DEFAULT_ORG_KORWIL_LIST_TITLE,
                ),
            },
        ];
    } else if (section.match(/^about_org_(pusat|korwil)_item_(\d+)$/)) {
        const match = section.match(/^about_org_(pusat|korwil)_item_(\d+)$/);
        const scope = (match?.[1] === 'korwil' ? 'korwil' : 'pusat') as
            'pusat' | 'korwil';
        const idx = match ? parseInt(match[2], 10) : 0;
        const listKey =
            scope === 'pusat'
                ? 'about_org_pusat_items'
                : 'about_org_korwil_items';
        const items =
            scope === 'pusat'
                ? orgPusatStructureItems.value
                : orgKorwilStructureItems.value;
        const item = items[idx] || items[0];
        currentEditingOrgArticle.value = { listKey, scope, idx };
        quickEditTitle.value = `Edit Butir #${idx + 1} (${item?.role || 'AD Pasal 9'})`;
        focusKey = `about_org_${scope}_item_${idx}`;
        quickEditFields.value = [
            {
                key: `about_org_${scope}_item_${idx}_photo`,
                label: 'Foto Pengurus / Unit',
                type: 'image',
                value: item?.photo || '',
            },
            {
                key: `about_org_${scope}_item_${idx}_role`,
                label: 'Nama Jabatan / Bidang',
                type: 'text',
                value: item?.role || '',
            },
            {
                key: `about_org_${scope}_item_${idx}_note`,
                label: 'Keterangan AD Pasal 9',
                type: 'text',
                value: item?.note || '',
            },
            {
                key: `about_org_${scope}_item_${idx}_holder`,
                label: 'Pejabat / Penanggung Jawab Utama',
                type: 'text',
                value: item?.holder || '',
            },
            {
                key: `about_org_${scope}_item_${idx}_authority`,
                label: 'Uraian Tugas & Wewenang (Pop-up Detail)',
                type: 'textarea',
                value: item?.authority || '',
            },
            {
                key: `about_org_${scope}_item_${idx}_term`,
                label: 'Ketentuan / Masa Bakti (Pop-up Detail)',
                type: 'text',
                value: item?.term || '',
            },
        ];
    } else if (section === 'about_org_provisions_header') {
        quickEditTitle.value = 'Judul Ketentuan Antar Waktu';
        focusKey = section;
        quickEditFields.value = [
            {
                key: 'about_org_provisions_title',
                label: 'Judul Kotak Ketentuan',
                type: 'text',
                value: getSetting(
                    'about_org_provisions_title',
                    DEFAULT_ORG_PROVISIONS_TITLE,
                ),
            },
        ];
    } else if (section.match(/^about_org_provision_(\d+)$/)) {
        const match = section.match(/^about_org_provision_(\d+)$/);
        const idx = match ? parseInt(match[1], 10) : 0;
        const prov = orgProvisionsList.value[idx] || orgProvisionsList.value[0];
        currentEditingOrgProvisionIdx.value = idx;
        quickEditTitle.value = `Edit Ketentuan Antar Waktu #${idx + 1}`;
        focusKey = `about_org_provision_${idx}`;
        quickEditFields.value = [
            {
                key: `about_org_provision_${idx}_title`,
                label: 'Judul Ringkas Butir',
                type: 'text',
                value: prov?.title || '',
            },
            {
                key: `about_org_provision_${idx}_basis`,
                label: 'Dasar AD/ART',
                type: 'text',
                value: prov?.basis || '',
            },
            {
                key: `about_org_provision_${idx}_text`,
                label: 'Bunyi Ketentuan',
                type: 'textarea',
                value: prov?.text || '',
            },
            {
                key: `about_org_provision_${idx}_detail`,
                label: 'Penjelasan Pelaksanaan (Pop-up Detail)',
                type: 'textarea',
                value: prov?.detail || '',
            },
        ];
    } else if (
        section.startsWith('about_falsafah_') ||
        (targetKey && targetKey.startsWith('about_falsafah_'))
    ) {
        const rawKey = targetKey || section;
        const match = rawKey.match(/about_falsafah_(\d+)/);
        const idx = match ? parseInt(match[1], 10) : 0;
        currentEditingFalsafahIdx.value = idx;
        const phil = philosophies.value[idx] || {
            title: '',
            tagline: 'Falsafah Luhur Kasukapuraan',
            desc: '',
        };
        quickEditTitle.value = `Edit Falsafah #${idx + 1} (${phil.title || 'Falsafah Kasukapuraan'})`;
        focusKey = targetKey || `about_falsafah_${idx}_title`;
        quickEditFields.value = [
            {
                key: `about_falsafah_${idx}_title`,
                label: 'Nama Falsafah',
                type: 'text',
                value: phil.title,
            },
            {
                key: `about_falsafah_${idx}_tagline`,
                label: 'Tagline / Slogan',
                type: 'text',
                value: phil.tagline,
            },
            {
                key: `about_falsafah_${idx}_desc`,
                label: 'Penjabaran Makna & Nilai',
                type: 'textarea',
                value: phil.desc,
            },
        ];
    } else if (
        section === 'about_falsafah_header' ||
        (section === 'about_falsafah' &&
            (!targetKey || !targetKey.startsWith('about_falsafah_')))
    ) {
        currentEditingFalsafahIdx.value = null;
        quickEditTitle.value = 'Judul & Pengantar Falsafah Luhur';
        focusKey = targetKey || 'about_falsafah_title';
        quickEditFields.value = [
            {
                key: 'about_falsafah_title',
                label: 'Judul Seksi',
                type: 'text',
                value: getSetting(
                    'about_falsafah_title',
                    'Falsafah Luhur & Ajaran Kasukapuraan',
                ),
            },
            {
                key: 'about_falsafah_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                value: getSetting(
                    'about_falsafah_desc',
                    'Nilai-nilai luhur budaya Sunda yang senantiasa menjadi pedoman tata perilaku seluruh wargi Sukapura dalam kehidupan bermasyarakat, berbangsa, dan beragama:',
                ),
            },
        ];
    } else if (section === 'about_hero') {
        quickEditTitle.value = 'Header Hero & Fakta Utama';
        if (!focusKey) {
            focusKey = 'about_hero_title';
        }
        quickEditFields.value = [
            {
                key: 'about_hero_title',
                label: 'Judul Hero',
                type: 'text',
                value: getSetting(
                    'about_hero_title',
                    'Menjaga Marwah Sejarah, Mempererat Silaturahmi Trah',
                ),
            },
            {
                key: 'about_hero_subtitle',
                label: 'Sub-judul Hero',
                type: 'text',
                value: getSetting(
                    'about_hero_subtitle',
                    'Mengenal Kumpulan Wargi Sukapura (KWS)',
                ),
            },
            {
                key: 'about_hero_description',
                label: 'Deskripsi Utama',
                type: 'textarea',
                value: getSetting(
                    'about_hero_description',
                    'Kumpulan Wargi Sukapura (KWS) adalah wadah paguyuban kekeluargaan dzuriah keturunan para Dalem Sukapura yang berakar dari trah Raden Tumenggung Wiradadaha I (Raden Ngabehi Wirawangsa, bupati pertama Sukapura sejak 1632 M). KWS resmi dihimpun kembali pada tahun 1920 dan terus mengabdi hingga kini lintas generasi.',
                ),
            },
            {
                key: 'about_meta1_val',
                label: 'Fakta 1 - Nilai Angka',
                type: 'text',
                value: getSetting('about_meta1_val', '26 Juli 1632'),
            },
            {
                key: 'about_meta1_label',
                label: 'Fakta 1 - Label Keterangan',
                type: 'text',
                value: getSetting(
                    'about_meta1_label',
                    'Pengukuhan Kadipaten Sukapura',
                ),
            },
            {
                key: 'about_meta2_val',
                label: 'Fakta 2 - Nilai Angka',
                type: 'text',
                value: getSetting('about_meta2_val', '1920'),
            },
            {
                key: 'about_meta2_label',
                label: 'Fakta 2 - Label Keterangan',
                type: 'text',
                value: getSetting(
                    'about_meta2_label',
                    'Himpunan Paguyuban KWS',
                ),
            },
            {
                key: 'about_meta3_val',
                label: 'Fakta 3 - Nilai Angka',
                type: 'text',
                value: getSetting('about_meta3_val', '14+'),
            },
            {
                key: 'about_meta3_label',
                label: 'Fakta 3 - Label Keterangan',
                type: 'text',
                value: getSetting(
                    'about_meta3_label',
                    'Generasi Dzuriah Sukapura',
                ),
            },
            {
                key: 'about_meta4_val',
                label: 'Fakta 4 - Nilai Angka',
                type: 'text',
                value: getSetting('about_meta4_val', 'Ribuan'),
            },
            {
                key: 'about_meta4_label',
                label: 'Fakta 4 - Label Keterangan',
                type: 'text',
                value: getSetting(
                    'about_meta4_label',
                    'Wargi Tersebar se-Nusantara',
                ),
            },
        ];
    } else if (
        section === 'about_hakikat' ||
        (section === 'about_principles' &&
            (!targetKey || targetKey.startsWith('about_principles')))
    ) {
        quickEditTitle.value = 'Hakikat & Makna Keberadaan KWS';
        focusKey = targetKey || 'about_principles_title';
        quickEditFields.value = [
            {
                key: 'about_principles_title',
                label: 'Judul Hakikat',
                type: 'text',
                value: getSetting(
                    'about_principles_title',
                    'Hakikat & Makna Keberadaan Paguyuban KWS',
                ),
            },
            {
                key: 'about_principles_desc',
                label: 'Deskripsi / Ungkapan Falsafah Sunda',
                type: 'textarea',
                value: getSetting(
                    'about_principles_desc',
                    'Dalam kebudayaan masyarakat Sunda, mengenal asal-usul keluarga dan merawat hubungan kekerabatan adalah sebuah kewajiban moral yang sangat mendasar. Ungkapan klasik "Kudu nyaho ka indung bapa, nini aki, buyut, bao, jangga wareng, udeg-udeg, gantung siwur" menjadi ruh di balik berdirinya KWS.',
                ),
            },
        ];
    } else if (
        section.startsWith('about_principle_') ||
        section.startsWith('about_p') ||
        (targetKey &&
            (targetKey.startsWith('about_principle_') ||
                targetKey.startsWith('about_p')))
    ) {
        const rawKey = targetKey || section;
        const match = rawKey.match(/about_(?:principle_|p)(\d+)/);
        let idx = 0;
        if (match) {
            const rawNum = parseInt(match[1], 10);
            idx = rawKey.includes('about_principle_') ? rawNum : rawNum - 1;
        }
        idx = Math.max(0, idx);
        currentEditingPrincipleIdx.value = idx;
        const p = keyPrinciples.value[idx] || {
            title: '',
            desc: '',
        };
        const displayNum = idx + 1 < 10 ? `0${idx + 1}` : `${idx + 1}`;
        quickEditTitle.value = `Edit Prinsip ${displayNum} (${p.title || 'Prinsip KWS'})`;
        focusKey = targetKey || `about_principle_${idx}_title`;
        quickEditFields.value = [
            {
                key: `about_principle_${idx}_title`,
                label: `Prinsip ${displayNum} - Judul`,
                type: 'text',
                value: p.title,
            },
            {
                key: `about_principle_${idx}_desc`,
                label: `Prinsip ${displayNum} - Deskripsi`,
                type: 'textarea',
                value: p.desc,
            },
        ];
    } else if (
        section.startsWith('about_timeline_') ||
        (targetKey && targetKey.startsWith('about_timeline_'))
    ) {
        const rawKey = targetKey || section;
        const match = rawKey.match(/about_timeline_(\d+)/);
        const idx = match ? parseInt(match[1], 10) : 0;
        currentEditingTimelineIdx.value = idx;
        const item = milestones.value[idx] || {
            year: '',
            era: 'Era Sukapura',
            title: '',
            desc: '',
        };
        quickEditTitle.value = `Edit Tonggak Sejarah #${idx + 1} (${item.year || 'Era Sukapura'})`;
        focusKey = targetKey || `about_timeline_${idx}_year`;
        quickEditFields.value = [
            {
                key: `about_timeline_${idx}_year`,
                label: 'Tahun / Periode',
                type: 'text',
                value: item.year,
            },
            {
                key: `about_timeline_${idx}_era`,
                label: 'Era / Badge Periode',
                type: 'text',
                value: item.era,
            },
            {
                key: `about_timeline_${idx}_title`,
                label: 'Judul Peristiwa Sejarah',
                type: 'text',
                value: item.title,
            },
            {
                key: `about_timeline_${idx}_desc`,
                label: 'Uraian & Catatan Sejarah',
                type: 'textarea',
                value: item.desc,
            },
        ];
    } else if (
        section === 'about_history_header' ||
        (section === 'about_history' &&
            (!targetKey || !targetKey.startsWith('about_timeline')))
    ) {
        currentEditingTimelineIdx.value = null;
        quickEditTitle.value = 'Judul & Pengantar Kronik Sejarah';
        focusKey = targetKey || 'about_history_title';
        quickEditFields.value = [
            {
                key: 'about_history_title',
                label: 'Judul Seksi',
                type: 'text',
                value: getSetting(
                    'about_history_title',
                    'Kronik Sejarah: Dari Sukakerta, Manonjaya, Hingga Tasikmalaya',
                ),
            },
            {
                key: 'about_history_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                value: getSetting(
                    'about_history_desc',
                    'Kabupaten Sukapura merupakan entitas historis yang menjadi cikal bakal langsung dari Kabupaten dan Kota Tasikmalaya saat ini. Didirikan pada abad ke-17 pasca-peristiwa Dipati Ukur, kepemimpinan Sukapura dijalankan secara turun-temurun oleh para bupati dinasti Wiradadaha yang arif dan berwibawa:',
                ),
            },
        ];
    } else if (
        section.startsWith('about_site_') ||
        (targetKey && targetKey.startsWith('about_site_'))
    ) {
        const rawKey = targetKey || section;
        const match = rawKey.match(/about_site_(\d+)/);
        const idx = match ? parseInt(match[1], 10) : 0;
        currentEditingSiteIdx.value = idx;
        const site = heritageSites.value[idx] || {
            name: '',
            title: '',
            location: '',
            desc: '',
        };
        quickEditTitle.value = `Edit Situs #${idx + 1} (${site.name || 'Situs Kasukapuraan'})`;
        focusKey = targetKey || `about_site_${idx}_name`;
        quickEditFields.value = [
            {
                key: `about_site_${idx}_name`,
                label: 'Nama Situs / Makam Keramat',
                type: 'text',
                value: site.name,
            },
            {
                key: `about_site_${idx}_subtitle`,
                label: 'Subjudul / Gelar Tokoh',
                type: 'text',
                value: site.title,
            },
            {
                key: `about_site_${idx}_location`,
                label: 'Lokasi Situs / Kecamatan',
                type: 'text',
                value: site.location,
            },
            {
                key: `about_site_${idx}_desc`,
                label: 'Uraian Sejarah & Deskripsi Makam',
                type: 'textarea',
                value: site.desc,
            },
        ];
    } else if (
        section === 'about_sites_header' ||
        (section === 'about_sites' &&
            (!targetKey || !targetKey.startsWith('about_site')))
    ) {
        currentEditingSiteIdx.value = null;
        quickEditTitle.value = 'Judul & Pengantar Situs Cagar Budaya';
        focusKey = targetKey || 'about_sites_title';
        quickEditFields.value = [
            {
                key: 'about_sites_title',
                label: 'Judul Seksi',
                type: 'text',
                value: getSetting(
                    'about_sites_title',
                    'Situs Cagar Budaya & Makam Leluhur (Kabuyutan Kasukapuraan)',
                ),
            },
            {
                key: 'about_sites_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                value: getSetting(
                    'about_sites_desc',
                    'Kumpulan Wargi Sukapura secara aktif merawat, menginventarisasi, dan melakukan ziarah rutin ke kompleks pemakaman para leluhur dalem serta monumen bersejarah yang tersebar di wilayah Tasikmalaya:',
                ),
            },
        ];
    } else if (section === 'about_visi') {
        quickEditTitle.value = 'Visi Kami';
        focusKey = targetKey || 'about_visi_title';
        quickEditFields.value = [
            {
                key: 'about_visi_title',
                label: 'Judul Visi',
                type: 'text',
                value: getSetting('about_visi_title', 'Visi Kami'),
            },
            {
                key: 'about_visi_quote',
                label: 'Kutipan Pernyataan Visi',
                type: 'textarea',
                value: getSetting(
                    'about_visi_quote',
                    'Terwujudnya ikatan kekeluargaan Wargi Sukapura yang rukun, guyub, berakar kokoh pada keluhuran budi pekerti leluhur, serta adaptif dan berdaya guna dalam kemajuan peradaban bangsa.',
                ),
            },
        ];
    } else if (section === 'about_visi_commitment') {
        quickEditTitle.value = 'Komitmen Otentisitas Nasab';
        focusKey = targetKey || 'about_visi_commitment_title';
        quickEditFields.value = [
            {
                key: 'about_visi_commitment_title',
                label: 'Judul Komitmen',
                type: 'text',
                value: getSetting(
                    'about_visi_commitment_title',
                    'Komitmen Otentisitas Nasab',
                ),
            },
            {
                key: 'about_visi_commitment_desc',
                label: 'Uraian Komitmen Otentisitas',
                type: 'textarea',
                value: getSetting(
                    'about_visi_commitment_desc',
                    'Setiap nama dan hubungan keluarga yang tertera dalam diagram pohon silsilah telah diverifikasi melalui kitab catatan nasab resmi dan persetujuan para sesepuh wargi Sukapura.',
                ),
            },
        ];
    } else if (section === 'about_misi_header') {
        quickEditTitle.value = 'Judul Misi Strategis';
        focusKey = targetKey || 'about_misi_title';
        quickEditFields.value = [
            {
                key: 'about_misi_title',
                label: 'Judul Misi',
                type: 'text',
                value: getSetting(
                    'about_misi_title',
                    '5 Misi Strategis Paguyuban',
                ),
            },
        ];
    } else if (
        section.startsWith('about_misi_') ||
        section.startsWith('about_misi_item_') ||
        (targetKey && targetKey.match(/about_misi/))
    ) {
        const rawKey = targetKey || section;
        const match = rawKey.match(/about_misi(?:_item)?_?(\d+)/);
        let idx = 0;
        if (match) {
            const rawNum = parseInt(match[1], 10);
            idx = rawKey.includes('about_misi_item_') ? rawNum : rawNum - 1;
        }
        idx = Math.max(0, idx);
        currentEditingMisiIdx.value = idx;
        const item = misiList.value[idx] || {
            title: `Misi ${idx + 1}:`,
            desc: '',
        };
        quickEditTitle.value = `Edit Misi #${idx + 1} (${item.title || 'Misi Paguyuban'})`;
        focusKey = targetKey || `about_misi_item_${idx}_title`;
        quickEditFields.value = [
            {
                key: `about_misi_item_${idx}_title`,
                label: `Judul Misi #${idx + 1}`,
                type: 'text',
                value: item.title,
            },
            {
                key: `about_misi_item_${idx}_desc`,
                label: `Uraian Misi #${idx + 1}`,
                type: 'textarea',
                value: item.desc,
            },
        ];
    } else if (section === 'about_visi_misi') {
        quickEditTitle.value = 'Visi & Misi Paguyuban';
        if (!focusKey) {
            focusKey = 'about_visi_title';
        }
        quickEditFields.value = [
            {
                key: 'about_visi_title',
                label: 'Judul Visi',
                type: 'text',
                value: getSetting('about_visi_title', 'Visi Kami'),
            },
            {
                key: 'about_visi_quote',
                label: 'Kutipan Pernyataan Visi',
                type: 'textarea',
                value: getSetting(
                    'about_visi_quote',
                    'Terwujudnya ikatan kekeluargaan Wargi Sukapura yang rukun, guyub, berakar kokoh pada keluhuran budi pekerti leluhur, serta adaptif dan berdaya guna dalam kemajuan peradaban bangsa.',
                ),
            },
            {
                key: 'about_misi_title',
                label: 'Judul Misi',
                type: 'text',
                value: getSetting(
                    'about_misi_title',
                    '5 Misi Strategis Paguyuban',
                ),
            },
        ];
    } else if (
        section.startsWith('about_program_') ||
        (targetKey && targetKey.startsWith('about_program_'))
    ) {
        const rawKey = targetKey || section;
        const match = rawKey.match(/about_program_(\d+)/);
        const idx = match ? parseInt(match[1], 10) : 0;
        currentEditingProgramIdx.value = idx;
        const prog = programs.value[idx] || {
            title: '',
            desc: '',
        };
        quickEditTitle.value = `Edit Program #${idx + 1} (${prog.title || 'Program Kerja'})`;
        focusKey = targetKey || `about_program_${idx}_title`;
        quickEditFields.value = [
            {
                key: `about_program_${idx}_title`,
                label: 'Nama Program / Agenda',
                type: 'text',
                value: prog.title,
            },
            {
                key: `about_program_${idx}_desc`,
                label: 'Uraian Agenda & Kegiatan',
                type: 'textarea',
                value: prog.desc,
            },
        ];
    } else if (
        section === 'about_programs_header' ||
        (section === 'about_programs' &&
            (!targetKey || !targetKey.startsWith('about_program_')))
    ) {
        currentEditingProgramIdx.value = null;
        quickEditTitle.value = 'Judul & Pengantar Program Kerja';
        focusKey = targetKey || 'about_programs_title';
        quickEditFields.value = [
            {
                key: 'about_programs_title',
                label: 'Judul Seksi',
                type: 'text',
                value: getSetting(
                    'about_programs_title',
                    'Program Kerja & Agenda Rutin Paguyuban',
                ),
            },
            {
                key: 'about_programs_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                value: getSetting(
                    'about_programs_desc',
                    'Untuk merealisasikan amanah para leluhur, Kumpulan Wargi Sukapura secara konsisten menjalankan berbagai agenda kegiatan nyata di bidang sosial, keagamaan, dan kebudayaan:',
                ),
            },
        ];
    } else if (
        section === 'about_center_card' ||
        (targetKey && targetKey.startsWith('about_center_card'))
    ) {
        quickEditTitle.value = 'Kartu Wadah Tunggal & Logo';
        focusKey = targetKey || 'about_center_card_title';
        quickEditFields.value = [
            {
                key: 'about_center_card_logo',
                label: 'Logo / Lambang Gambar Kartu',
                type: 'logo-library',
                value: getSetting('about_center_card_logo', 'landmark'),
            },
            {
                key: 'about_center_card_title',
                label: 'Judul Kartu',
                type: 'text',
                value: getSetting(
                    'about_center_card_title',
                    'Satu Wadah, Satu Leluhur',
                ),
            },
            {
                key: 'about_center_card_desc',
                label: 'Deskripsi Kartu',
                type: 'textarea',
                value: getSetting(
                    'about_center_card_desc',
                    'Menghimpun seluruh keturunan wargi Sukapura di manapun berada dalam satu ikatan silaturahmi terpusat.',
                ),
            },
        ];
    } else if (
        section === 'about_center_info' ||
        (section === 'about_center' &&
            (!targetKey || !targetKey.includes('card')))
    ) {
        quickEditTitle.value = 'Info Pusat Sekretariat Sukapura';
        focusKey = targetKey || 'about_center_title';
        quickEditFields.value = [
            {
                key: 'about_center_title',
                label: 'Judul Utama',
                type: 'text',
                value: getSetting(
                    'about_center_title',
                    'Pusat Paguyuban Sukapura Tasikmalaya',
                ),
            },
            {
                key: 'about_center_desc',
                label: 'Deskripsi Penjelasan',
                type: 'textarea',
                value: getSetting(
                    'about_center_desc',
                    'Kumpulan Wargi Sukapura (KWS) berdiri sebagai satu kesatuan paguyuban tunggal yang berpusat di tanah leluhur Sukapura, Tasikmalaya, Jawa Barat. Seluruh arsip fisik, catatan silsilah resmi, dan koordinasi kekeluargaan dihimpun langsung di sekretariat pusat Sukapura untuk menjaga keotentikan sejarah garis keturunan Wiradadaha.',
                ),
            },
            {
                key: 'about_center_location',
                label: 'Lokasi Sekretariat',
                type: 'text',
                value: getSetting(
                    'about_center_location',
                    'Sukapura, Kab. Tasikmalaya, Jawa Barat',
                ),
            },
            {
                key: 'about_center_badge',
                label: 'Status / Badge Arsip',
                type: 'text',
                value: getSetting(
                    'about_center_badge',
                    'Pusat Arsip Tunggal & Terverifikasi',
                ),
            },
        ];
    } else if (section === 'about_cta') {
        quickEditTitle.value = 'Bagian Ajakan Partisipasi (CTA)';
        if (!focusKey) {
            focusKey = 'about_cta_title';
        }
        quickEditFields.value = [
            {
                key: 'about_cta_badge',
                label: 'Badge Ajakan',
                type: 'text',
                value: getSetting(
                    'about_cta_badge',
                    'Pintu Terbuka Bagi Seluruh Dzuriah',
                ),
            },
            {
                key: 'about_cta_title',
                label: 'Judul Ajakan',
                type: 'text',
                value: getSetting(
                    'about_cta_title',
                    'Bagian dari Keturunan Sukapura? Mari Terhubung!',
                ),
            },
            {
                key: 'about_cta_desc',
                label: 'Deskripsi Ajakan',
                type: 'textarea',
                value: getSetting(
                    'about_cta_desc',
                    'Setiap tetes darah dan nama baik leluhur adalah amanah berharga. Daftarkan keluarga Anda untuk verifikasi silsilah resmi, hadir dalam silaturahmi akbar, atau kunjungi langsung sekretariat pusat.',
                ),
            },
            {
                key: 'about_cta_btn1_text',
                label: 'Label Tombol 1 (Pohon Silsilah)',
                type: 'text',
                value: getSetting('about_cta_btn1_text', 'Buka Pohon Silsilah'),
            },
            {
                key: 'about_cta_btn2_text',
                label: 'Label Tombol 2 (Daftar / Registrasi)',
                type: 'text',
                value: getSetting(
                    'about_cta_btn2_text',
                    'Daftar Sebagai Wargi Baru',
                ),
            },
            {
                key: 'about_cta_btn3_text',
                label: 'Label Tombol 3 (Kontak WhatsApp)',
                type: 'text',
                value: getSetting('about_cta_btn3_text', 'Hubungi Sekretariat'),
            },
        ];
    }

    // 1. Beritahu inspektor CMS di kolom kiri untuk membuka accordion & highlight input
    notifyCustomizer(focusKey);

    // 2. Buka popup modal in-place untuk pengeditan cepat
    showQuickEditModal.value = true;

    // 3. Jika targetKey diberikan, otomatis scroll dan fokus ke input terkait di dalam modal
    if (targetKey) {
        nextTick(() => {
            const el = document.getElementById('quick-' + targetKey);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                el.focus();
            }
        });
    }
}

function syncOrgSettingUpdate(settingKey: string, list: unknown[]) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        [settingKey]: list,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: {
                    [settingKey]: list,
                },
            },
            '*',
        );
    }
}

function onQuickFieldChange(key: string, value: string) {
    if (key.startsWith('about_org_')) {
        const officerMatch = key.match(
            /^about_org_(puser|pusat)_(\d+)_(photo|role|name|period|bio|detail_bio|duties|origin|contact)$/,
        );
        if (officerMatch) {
            const tierId = officerMatch[1] === 'pusat' ? 'pusat' : 'puser';
            const itemIdx = parseInt(officerMatch[2], 10);
            const prop = officerMatch[3] as keyof OrgOfficerItem;
            const listKey =
                tierId === 'puser' ? 'about_org_puser' : 'about_org_pusat';
            const fallback =
                tierId === 'puser' ? DEFAULT_ORG_PUSER : DEFAULT_ORG_PUSAT;
            const current = parseOrgOfficersJson(
                getDynamicSettingRaw(listKey),
                fallback,
            );
            if (current[itemIdx]) {
                (current[itemIdx] as Record<string, any>)[prop] = value;
                syncOrgSettingUpdate(listKey, current);
            }
            return;
        }

        const articleMatch = key.match(
            /^about_org_(pusat|korwil)_item_(\d+)_(photo|role|note|holder|authority|term)$/,
        );
        if (articleMatch) {
            const scope = articleMatch[1] === 'korwil' ? 'korwil' : 'pusat';
            const itemIdx = parseInt(articleMatch[2], 10);
            const prop = articleMatch[3] as keyof OrgArticleItem;
            const listKey =
                scope === 'pusat'
                    ? 'about_org_pusat_items'
                    : 'about_org_korwil_items';
            const fallback =
                scope === 'pusat'
                    ? DEFAULT_ORG_PUSAT_ITEMS
                    : DEFAULT_ORG_KORWIL_ITEMS;
            const current = parseOrgArticlesJson(
                getDynamicSettingRaw(listKey),
                fallback,
            );
            if (current[itemIdx]) {
                (current[itemIdx] as Record<string, any>)[prop] = value;
                syncOrgSettingUpdate(listKey, current);
            }
            return;
        }

        const provMatch = key.match(
            /^about_org_provision_(\d+)_(title|basis|text|detail)$/,
        );
        if (provMatch) {
            const itemIdx = parseInt(provMatch[1], 10);
            const prop = provMatch[2] as keyof OrgProvisionItem;
            const current = parseOrgProvisionsJson(
                getDynamicSettingRaw('about_org_provisions'),
                DEFAULT_ORG_PROVISIONS,
            );
            if (current[itemIdx]) {
                (current[itemIdx] as Record<string, any>)[prop] = value;
                syncOrgSettingUpdate('about_org_provisions', current);
            }
            return;
        }
    }

    if (
        key.startsWith('about_principle_') ||
        key.match(/^about_p\d+_(title|desc)$/)
    ) {
        let itemIdx = 0;
        let itemProp = '';
        const match = key.match(/about_principle_(\d+)_(title|desc)/);
        if (match) {
            itemIdx = parseInt(match[1], 10);
            itemProp = match[2];
        } else {
            const pMatch = key.match(/about_p(\d+)_(title|desc)/);
            if (pMatch) {
                itemIdx = parseInt(pMatch[1], 10) - 1;
                itemProp = pMatch[2];
            }
        }
        if (itemProp) {
            const currentPrinciples = JSON.parse(
                JSON.stringify(
                    keyPrinciples.value.map((p) => ({
                        title: p.title,
                        desc: p.desc,
                    })),
                ),
            );
            while (currentPrinciples.length <= itemIdx) {
                currentPrinciples.push({
                    title: '',
                    desc: '',
                });
            }
            currentPrinciples[itemIdx][itemProp] = value;
            customizerOverrides.value = {
                ...customizerOverrides.value,
                about_key_principles: currentPrinciples,
                [key]: value,
            };
            if (
                typeof window !== 'undefined' &&
                window.parent &&
                window.parent !== window
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: {
                            about_key_principles: currentPrinciples,
                            [key]: value,
                        },
                    },
                    '*',
                );
            }
            return;
        }
    }

    if (
        key.startsWith('about_misi_item_') ||
        key.match(/^about_misi\d+_(title|desc)$/)
    ) {
        let itemIdx = 0;
        let itemProp = '';
        const match = key.match(/about_misi_item_(\d+)_(title|desc)/);
        if (match) {
            itemIdx = parseInt(match[1], 10);
            itemProp = match[2];
        } else {
            const mMatch = key.match(/about_misi(\d+)_(title|desc)/);
            if (mMatch) {
                itemIdx = parseInt(mMatch[1], 10) - 1;
                itemProp = mMatch[2];
            }
        }
        if (itemProp) {
            const currentMisi = JSON.parse(
                JSON.stringify(
                    misiList.value.map((m) => ({
                        title: m.title,
                        desc: m.desc,
                    })),
                ),
            );
            while (currentMisi.length <= itemIdx) {
                currentMisi.push({
                    title: '',
                    desc: '',
                });
            }
            currentMisi[itemIdx][itemProp] = value;
            customizerOverrides.value = {
                ...customizerOverrides.value,
                about_misi_list: currentMisi,
                [key]: value,
            };
            if (
                typeof window !== 'undefined' &&
                window.parent &&
                window.parent !== window
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: {
                            about_misi_list: currentMisi,
                            [key]: value,
                        },
                    },
                    '*',
                );
            }
            return;
        }
    }

    if (key.startsWith('about_timeline_')) {
        const match = key.match(/about_timeline_(\d+)_(year|era|title|desc)/);
        if (match) {
            const itemIdx = parseInt(match[1], 10);
            const itemProp = match[2];
            const currentTimeline = JSON.parse(
                JSON.stringify(milestones.value),
            );
            while (currentTimeline.length <= itemIdx) {
                currentTimeline.push({
                    year: '',
                    era: 'Era Sukapura',
                    title: '',
                    desc: '',
                });
            }
            currentTimeline[itemIdx][itemProp] = value;
            customizerOverrides.value = {
                ...customizerOverrides.value,
                about_history_timeline: currentTimeline,
            };
            if (
                typeof window !== 'undefined' &&
                window.parent &&
                window.parent !== window
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: {
                            about_history_timeline: currentTimeline,
                        },
                    },
                    '*',
                );
            }
            return;
        }
    }

    if (key.startsWith('about_site_')) {
        const match = key.match(
            /about_site_(\d+)_(name|subtitle|location|desc)/,
        );
        if (match) {
            const itemIdx = parseInt(match[1], 10);
            const itemProp = match[2];
            const currentSites = JSON.parse(
                JSON.stringify(
                    heritageSites.value.map((s) => ({
                        name: s.name,
                        subtitle: s.title,
                        location: s.location,
                        desc: s.desc,
                    })),
                ),
            );
            while (currentSites.length <= itemIdx) {
                currentSites.push({
                    name: '',
                    subtitle: 'Situs Bersejarah Kasukapuraan',
                    location: 'Tasikmalaya, Jawa Barat',
                    desc: '',
                });
            }
            currentSites[itemIdx][itemProp] = value;
            customizerOverrides.value = {
                ...customizerOverrides.value,
                about_karuhun_sites: currentSites,
            };
            if (
                typeof window !== 'undefined' &&
                window.parent &&
                window.parent !== window
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: {
                            about_karuhun_sites: currentSites,
                        },
                    },
                    '*',
                );
            }
            return;
        }
    }

    if (key.startsWith('about_falsafah_')) {
        const match = key.match(/about_falsafah_(\d+)_(title|tagline|desc)/);
        if (match) {
            const itemIdx = parseInt(match[1], 10);
            const itemProp = match[2];
            const currentPhilosophies = JSON.parse(
                JSON.stringify(
                    philosophies.value.map((p) => ({
                        title: p.title,
                        tagline: p.tagline,
                        desc: p.desc,
                    })),
                ),
            );
            while (currentPhilosophies.length <= itemIdx) {
                currentPhilosophies.push({
                    title: '',
                    tagline: 'Falsafah Luhur Kasukapuraan',
                    desc: '',
                });
            }
            currentPhilosophies[itemIdx][itemProp] = value;
            customizerOverrides.value = {
                ...customizerOverrides.value,
                about_cultural_values: currentPhilosophies,
            };
            if (
                typeof window !== 'undefined' &&
                window.parent &&
                window.parent !== window
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: {
                            about_cultural_values: currentPhilosophies,
                        },
                    },
                    '*',
                );
            }
            return;
        }
    }

    if (key.startsWith('about_program_')) {
        const match = key.match(/about_program_(\d+)_(title|desc)/);
        if (match) {
            const itemIdx = parseInt(match[1], 10);
            const itemProp = match[2];
            const currentPrograms = JSON.parse(
                JSON.stringify(
                    programs.value.map((p) => ({
                        title: p.title,
                        desc: p.desc,
                    })),
                ),
            );
            while (currentPrograms.length <= itemIdx) {
                currentPrograms.push({
                    title: '',
                    desc: '',
                });
            }
            currentPrograms[itemIdx][itemProp] = value;
            customizerOverrides.value = {
                ...customizerOverrides.value,
                about_programs: currentPrograms,
            };
            if (
                typeof window !== 'undefined' &&
                window.parent &&
                window.parent !== window
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: {
                            about_programs: currentPrograms,
                        },
                    },
                    '*',
                );
            }
            return;
        }
    }

    customizerOverrides.value = {
        ...customizerOverrides.value,
        [key]: value,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: {
                    [key]: value,
                },
            },
            '*',
        );
    }
}

// ==========================================
// CARD REORDERING, DRAG & DROP AND DYNAMIC CARD CRUD
// ==========================================
function reorderArray<T>(list: T[], fromIdx: number, toIdx: number): T[] {
    const copy = [...list];
    const [removed] = copy.splice(fromIdx, 1);
    copy.splice(toIdx, 0, removed);
    return copy;
}

function onCardDragStart(e: DragEvent, type: string, idx: number) {
    if (!isCustomizerMode.value) return;
    draggedCardType.value = type;
    draggedCardIdx.value = idx;
    if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', `${type}:${idx}`);
    }
}

function onCardDragOver(e: DragEvent, type: string, idx: number) {
    if (!isCustomizerMode.value) return;
    if (draggedCardType.value !== type || draggedCardIdx.value === null) return;
    if (draggedCardIdx.value === idx) return;
    dropTargetCardIdx.value = idx;
}

function onCardDragLeave(e: DragEvent, type: string, idx: number) {
    if (dropTargetCardIdx.value === idx) {
        dropTargetCardIdx.value = null;
    }
}

function onCardDragEnd() {
    draggedCardType.value = null;
    draggedCardIdx.value = null;
    dropTargetCardIdx.value = null;
}

function onCardDrop(e: DragEvent, type: string, targetIdx: number) {
    if (!isCustomizerMode.value) return;
    if (draggedCardType.value !== type || draggedCardIdx.value === null) return;
    const sourceIdx = draggedCardIdx.value;
    if (sourceIdx === targetIdx) {
        onCardDragEnd();
        return;
    }

    if (type === 'principle') {
        const current = keyPrinciples.value.map((p) => ({
            title: p.title,
            desc: p.desc,
        }));
        updatePrinciples(reorderArray(current, sourceIdx, targetIdx));
    } else if (type === 'milestone') {
        const current = milestones.value.map((m) => ({
            year: m.year,
            era: m.era,
            title: m.title,
            desc: m.desc,
        }));
        updateMilestones(reorderArray(current, sourceIdx, targetIdx));
    } else if (type === 'site') {
        const current = heritageSites.value.map((s) => ({
            name: s.name,
            subtitle: s.title,
            location: s.location,
            desc: s.desc,
        }));
        updateSites(reorderArray(current, sourceIdx, targetIdx));
    } else if (type === 'misi') {
        const current = misiList.value.map((m) => ({
            title: m.title,
            desc: m.desc,
        }));
        updateMisiList(reorderArray(current, sourceIdx, targetIdx));
    } else if (type === 'philosophy') {
        const current = philosophies.value.map((p) => ({
            title: p.title,
            tagline: p.tagline,
            desc: p.desc,
        }));
        updatePhilosophies(reorderArray(current, sourceIdx, targetIdx));
    } else if (type === 'program') {
        const current = programs.value.map((p) => ({
            title: p.title,
            desc: p.desc,
        }));
        updatePrograms(reorderArray(current, sourceIdx, targetIdx));
    }

    onCardDragEnd();
}

// 1. Principles (Hakikat & Prinsip) CRUD
function updatePrinciples(list: any[]) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        about_key_principles: list,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { about_key_principles: list },
            },
            '*',
        );
    }
}

function movePrinciple(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= keyPrinciples.value.length) return;
    const current = keyPrinciples.value.map((p) => ({
        title: p.title,
        desc: p.desc,
    }));
    updatePrinciples(reorderArray(current, idx, targetIdx));
}

function deletePrinciple(idx: number) {
    if (keyPrinciples.value.length <= 1) return;
    const current = keyPrinciples.value.map((p) => ({
        title: p.title,
        desc: p.desc,
    }));
    current.splice(idx, 1);
    updatePrinciples(current);
    currentEditingPrincipleIdx.value = null;
    showQuickEditModal.value = false;
}

function addNewPrinciple() {
    const current = keyPrinciples.value.map((p) => ({
        title: p.title,
        desc: p.desc,
    }));
    const newIdx = current.length;
    current.push({
        title: 'Prinsip Penjagaan Marwah Baru',
        desc: 'Tuliskan deskripsi prinsip dasar keberadaan dan perjuangan KWS di sini...',
    });
    updatePrinciples(current);
    openQuickEdit('about_principle_' + newIdx);
}

// 2. Milestones (Kronik Sejarah) CRUD
function updateMilestones(list: any[]) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        about_history_timeline: list,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { about_history_timeline: list },
            },
            '*',
        );
    }
}

function moveMilestone(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= milestones.value.length) return;
    const current = milestones.value.map((m) => ({
        year: m.year,
        era: m.era,
        title: m.title,
        desc: m.desc,
    }));
    updateMilestones(reorderArray(current, idx, targetIdx));
}

function addNewMilestone() {
    const currentTimeline = JSON.parse(JSON.stringify(milestones.value));
    const newIdx = currentTimeline.length;
    currentTimeline.push({
        year: 'Tahun Baru',
        era: 'Era Sukapura',
        title: 'Peristiwa Sejarah Baru',
        desc: 'Tuliskan catatan dan uraian peristiwa sejarah di sini...',
    });
    updateMilestones(currentTimeline);
    openQuickEdit('about_timeline_' + newIdx);
}

function deleteMilestone(idx: number) {
    const currentTimeline = JSON.parse(JSON.stringify(milestones.value));
    if (currentTimeline.length <= 1) return;
    currentTimeline.splice(idx, 1);
    updateMilestones(currentTimeline);
    currentEditingTimelineIdx.value = null;
    showQuickEditModal.value = false;
}

// 3. Heritage Sites (Situs & Kabuyutan) CRUD
function updateSites(list: any[]) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        about_karuhun_sites: list,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { about_karuhun_sites: list },
            },
            '*',
        );
    }
}

function moveSite(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= heritageSites.value.length) return;
    const current = heritageSites.value.map((s) => ({
        name: s.name,
        subtitle: s.title,
        location: s.location,
        desc: s.desc,
    }));
    updateSites(reorderArray(current, idx, targetIdx));
}

function addNewSite() {
    const currentSites = JSON.parse(
        JSON.stringify(
            heritageSites.value.map((s) => ({
                name: s.name,
                subtitle: s.title,
                location: s.location,
                desc: s.desc,
            })),
        ),
    );
    const newIdx = currentSites.length;
    currentSites.push({
        name: 'Situs Baru Kasukapuraan',
        subtitle: 'Kompleks Makam / Cagar Budaya',
        location: 'Kabupaten Tasikmalaya',
        desc: 'Tuliskan deskripsi dan riwayat sejarah situs di sini...',
    });
    updateSites(currentSites);
    openQuickEdit('about_site_' + newIdx);
}

function deleteSite(idx: number) {
    const currentSites = JSON.parse(
        JSON.stringify(
            heritageSites.value.map((s) => ({
                name: s.name,
                subtitle: s.title,
                location: s.location,
                desc: s.desc,
            })),
        ),
    );
    if (currentSites.length <= 1) return;
    currentSites.splice(idx, 1);
    updateSites(currentSites);
    currentEditingSiteIdx.value = null;
    showQuickEditModal.value = false;
}

// 4. Misi Strategis CRUD
function updateMisiList(list: any[]) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        about_misi_list: list,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { about_misi_list: list },
            },
            '*',
        );
    }
}

function moveMisi(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= misiList.value.length) return;
    const current = misiList.value.map((m) => ({
        title: m.title,
        desc: m.desc,
    }));
    updateMisiList(reorderArray(current, idx, targetIdx));
}

function deleteMisi(idx: number) {
    if (misiList.value.length <= 1) return;
    const current = misiList.value.map((m) => ({
        title: m.title,
        desc: m.desc,
    }));
    current.splice(idx, 1);
    updateMisiList(current);
    currentEditingMisiIdx.value = null;
    showQuickEditModal.value = false;
}

function addNewMisi() {
    const current = misiList.value.map((m) => ({
        title: m.title,
        desc: m.desc,
    }));
    const newIdx = current.length;
    current.push({
        title: 'Misi Strategis Baru:',
        desc: 'Tuliskan deskripsi misi strategis paguyuban di sini...',
    });
    updateMisiList(current);
    openQuickEdit('about_misi_item_' + newIdx);
}

// 5. Falsafah Luhur CRUD
function updatePhilosophies(list: any[]) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        about_cultural_values: list,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { about_cultural_values: list },
            },
            '*',
        );
    }
}

function movePhilosophy(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= philosophies.value.length) return;
    const current = philosophies.value.map((p) => ({
        title: p.title,
        tagline: p.tagline,
        desc: p.desc,
    }));
    updatePhilosophies(reorderArray(current, idx, targetIdx));
}

function addNewPhilosophy() {
    const currentPhilosophies = JSON.parse(
        JSON.stringify(
            philosophies.value.map((p) => ({
                title: p.title,
                tagline: p.tagline,
                desc: p.desc,
            })),
        ),
    );
    const newIdx = currentPhilosophies.length;
    currentPhilosophies.push({
        title: 'Falsafah Baru',
        tagline: 'Falsafah Luhur Kasukapuraan',
        desc: 'Tuliskan amanat atau penjabaran nilai falsafah hidup di sini...',
    });
    updatePhilosophies(currentPhilosophies);
    openQuickEdit('about_falsafah_' + newIdx);
}

function deletePhilosophy(idx: number) {
    const currentPhilosophies = JSON.parse(
        JSON.stringify(
            philosophies.value.map((p) => ({
                title: p.title,
                tagline: p.tagline,
                desc: p.desc,
            })),
        ),
    );
    if (currentPhilosophies.length <= 1) return;
    currentPhilosophies.splice(idx, 1);
    updatePhilosophies(currentPhilosophies);
    currentEditingFalsafahIdx.value = null;
    showQuickEditModal.value = false;
}

// 6. Program Kerja CRUD
function updatePrograms(list: any[]) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        about_programs: list,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { about_programs: list },
            },
            '*',
        );
    }
}

function moveProgram(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= programs.value.length) return;
    const current = programs.value.map((p) => ({
        title: p.title,
        desc: p.desc,
    }));
    updatePrograms(reorderArray(current, idx, targetIdx));
}

function addNewProgram() {
    const currentPrograms = JSON.parse(
        JSON.stringify(
            programs.value.map((p) => ({
                title: p.title,
                desc: p.desc,
            })),
        ),
    );
    const newIdx = currentPrograms.length;
    currentPrograms.push({
        title: 'Program Kerja Baru',
        desc: 'Tuliskan deskripsi agenda kegiatan nyata paguyuban di sini...',
    });
    updatePrograms(currentPrograms);
    openQuickEdit('about_program_' + newIdx);
}

function deleteProgram(idx: number) {
    const currentPrograms = JSON.parse(
        JSON.stringify(
            programs.value.map((p) => ({
                title: p.title,
                desc: p.desc,
            })),
        ),
    );
    if (currentPrograms.length <= 1) return;
    currentPrograms.splice(idx, 1);
    updatePrograms(currentPrograms);
    currentEditingProgramIdx.value = null;
    showQuickEditModal.value = false;
}

function handleCustomizerMessage(event: MessageEvent) {
    if (
        event.data &&
        (event.data.type === 'KWS_CMS_SETTINGS_UPDATE' ||
            event.data.type === 'KWS_CMS_PREVIEW_SYNC')
    ) {
        customizerOverrides.value = {
            ...customizerOverrides.value,
            ...event.data.settings,
        };
    }
}

onMounted(() => {
    if (typeof window !== 'undefined') {
        window.addEventListener('message', handleCustomizerMessage);
    }
});

onUnmounted(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('message', handleCustomizerMessage);
    }
});

// ==========================================
// 6 TONGGAK SEJARAH SUKAPURA & KWS
// ==========================================
const defaultMilestones = [
    {
        year: '26 Juli 1632',
        title: 'Pengukuhan Kadipaten Sukapura',
        era: 'Era Sukakerta',
        desc: 'Raden Ngabehi Wirawangsa dianugerahi piagam Sultan Agung Mataram dan diangkat sebagai bupati pertama bergelar Raden Tumenggung (R.T.) Wiradadaha I pada 9 Muharam tahun Jim Akhir.',
    },
    {
        year: '1632 - 1832',
        title: 'Pemerintahan Sukaraja & Leuwiloa',
        era: 'Era Perintis',
        desc: 'Pusat pemerintahan awal Sukapura bertempat di Leuwiloa dan Sukaraja, melahirkan para pemimpin dinasti Wiradadaha yang meletakkan dasar ketertiban dan kemakmuran Priangan Timur.',
    },
    {
        year: '1832 - 1901',
        title: 'Era Keemasan Ibukota Manonjaya',
        era: 'Era Manonjaya',
        desc: 'Pemindahan ibukota ke Manonjaya (Harjawinangun) oleh R.T. Wiradadaha VIII (Dalem Danuningrat) dan dilanjutkan oleh Dalem Bintang, ditandai pembangunan Masjid Agung Manonjaya (1832).',
    },
    {
        year: '1901 - 1913',
        title: 'Transisi Menuju Tasikmalaya',
        era: 'Era Modern',
        desc: 'Pusat pemerintahan dipindahkan ke Tasikmalaya pada tahun 1901, hingga nama Sukapura resmi disesuaikan menjadi Kabupaten Tasikmalaya pada 1913 sebagai pusat ekonomi dan peradaban baru.',
    },
    {
        year: '1920',
        title: 'Pendirian Resmi Paguyuban KWS',
        era: 'Kelahiran KWS',
        desc: 'Para sesepuh dan keturunan dzuriah bupati Sukapura resmi menghimpun diri dalam wadah Kumpulan Wargi Sukapura (KWS) untuk merawat naskah kuno silsilah, makam leluhur, dan tali silaturahmi.',
    },
    {
        year: 'Masa Kini',
        title: 'Silsilah Digital Terpadu KWS',
        era: 'Era Digital',
        desc: 'Pengembangan platform pohon silsilah digital interaktif guna memudahkan pencarian garis keturunan, verifikasi wargi baru, dan pelestarian arsip sejarah leluhur secara abadi.',
    },
];

const milestones = computed(() => {
    const raw =
        customizerOverrides.value.about_history_timeline ||
        siteSettings.value.about_history_timeline;
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((m: any) => ({
            year: m.year || '',
            title: m.title || '',
            era: m.era || 'Era Sukapura',
            desc: m.desc || '',
        }));
    }
    return defaultMilestones;
});

// ==========================================
// SITUS MAKAM LELUHUR & CAGAR BUDAYA (KABUYUTAN)
// ==========================================
const defaultHeritageSites = [
    {
        name: 'Kompleks Makam Pasir Baganjing (Sukaraja)',
        title: 'Peristirahatan Dalem Sukapura Periode Perintis',
        desc: 'Situs makam keramat bersejarah di Sukaraja tempat bersemayamnya pendiri Kadipaten Sukapura, Raden Tumenggung Wiradadaha I (Dalem Pasir Baganjing) beserta sesepuh perintis trah Sukakerta abad ke-17.',
        location: 'Kecamatan Sukaraja, Kab. Tasikmalaya',
        icon: Landmark,
    },
    {
        name: 'Kompleks Makam Tanjungmalaya (Manonjaya)',
        title: 'Makam Para Dalem Era Ibukota Manonjaya',
        desc: 'Tempat peristirahatan terakhir para bupati Sukapura era keemasan Manonjaya, di antaranya Raden Tumenggung Wirahadiningrat (Dalem Bintang) serta para kerabat bupati dan inohong terdahulu.',
        location: 'Kecamatan Manonjaya, Kab. Tasikmalaya',
        icon: Landmark,
    },
    {
        name: 'Kompleks Makam Keramat Pamijahan',
        title: 'Situs Bersejarah & Wisata Religi Karuhun',
        desc: 'Kompleks ziarah makam Syekh Abdul Muhyi di selatan Tasikmalaya yang memiliki keterkaitan spiritual, riwayat dakwah Islam, dan pertalian nasab yang sangat erat dengan para leluhur Sukapura.',
        location: 'Kecamatan Bantarkalong, Kab. Tasikmalaya',
        icon: Compass,
    },
    {
        name: 'Masjid Agung Manonjaya (1832)',
        title: 'Cagar Budaya Nasional Warisan Kasukapuraan',
        desc: 'Masjid agung berarsitektur Sunda klasik dengan kekhasan atap tumpang dan tiang penyangga bersejarah yang dibangun oleh R.T. Wiradadaha VIII (Dalem Danuningrat) pada tahun 1832 Masehi.',
        location: 'Kawasan Alun-alun Manonjaya, Kab. Tasikmalaya',
        icon: Building2,
    },
];

const heritageSites = computed(() => {
    let raw =
        customizerOverrides.value.about_karuhun_sites ||
        siteSettings.value.about_karuhun_sites;
    if (typeof raw === 'string') {
        try {
            raw = JSON.parse(raw);
        } catch {
            // ignore
        }
    }
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((s: any, idx: number) => {
            const name = s.name || s.title || '';
            const subtitle =
                s.subtitle ||
                (s.title && s.title !== name ? s.title : '') ||
                'Situs Bersejarah Kasukapuraan';
            return {
                name,
                title: subtitle,
                desc: s.desc || '',
                location: s.location || 'Tasikmalaya, Jawa Barat',
                icon:
                    [Landmark, Building2, Compass, Landmark][idx % 4] ||
                    Landmark,
            };
        });
    }
    return defaultHeritageSites;
});

// ==========================================
// 4 PILAR FALSAFAH HIDUP LUHUR KASUKAPURAAN
// ==========================================
const defaultPhilosophies = [
    {
        title: 'Inget Ka Purwadaksi',
        tagline: '"Ulah Melanggar Torek, Ulah Melanggar Titah"',
        desc: 'Amanat luhur para karuhun Sukapura agar generasi penerus pantang melanggar tatanan adat (torek), senantiasa mematuhi kebajikan dan syariat (titah), serta selalu ingat akan jati diri dan asal-usul diri (purwadaksi).',
        icon: Flame,
    },
    {
        title: 'Tri Tangtu di Bumi',
        tagline: 'Keseimbangan Kepemimpinan & Kebijakan',
        desc: 'Konsep kearifan Sunda yang memadukan peran Rama (penuntun moral/sesepuh), Resi (pendidik, arsiparis, dan penjaga naskah silsilah), serta Ratu (pelaksana amanah) demi keteraturan dan ketenteraman bersama.',
        icon: Landmark,
    },
    {
        title: 'Silih Asih, Asah, Asuh, Wawangi',
        tagline: 'Pondasi Luhur Persaudaraan Dzuriah',
        desc: 'Saling menyayangi dengan ketulusan hati (asih), saling mencerdaskan dan bertukar wawasan (asah), saling mengayomi dalam kesulitan (asuh), dan senantiasa saling mengharumkan nama baik keluarga besar (wawangi).',
        icon: HeartHandshake,
    },
    {
        title: 'Kasukapuraan & Handap Asor',
        tagline: 'Integritas, Kejujuran & Kerendahan Hati',
        desc: 'Keteladanan para Dalem Sukapura dalam kesederhanaan, kejujuran (leuleus jeujeur liat tali), pantang membanggakan diri secara berlebihan (adigung adiguna) atas garis trah, serta mengutamakan manfaat bagi sesama.',
        icon: Award,
    },
];

const philosophies = computed(() => {
    let raw =
        customizerOverrides.value.about_cultural_values ||
        siteSettings.value.about_cultural_values;
    if (typeof raw === 'string') {
        try {
            raw = JSON.parse(raw);
        } catch {
            // ignore
        }
    }
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((p: any, idx: number) => ({
            title: p.title || '',
            tagline: p.tagline || 'Falsafah Luhur Kasukapuraan',
            desc: p.desc || '',
            icon: [Flame, Landmark, HeartHandshake, Award][idx % 4] || Award,
        }));
    }
    return defaultPhilosophies;
});

// ==========================================
// 6 PILAR PROGRAM KERJA & KEGIATAN KWS
// ==========================================
const defaultPrograms = [
    {
        title: 'Silaturahmi Akbar & Halalbihalal',
        desc: 'Agenda tahunan temu wargi akbar yang mengumpulkan ribuan dzuriah keturunan Sukapura lintas generasi dalam suasana persaudaraan yang guyub dan hangat.',
        icon: Users,
    },
    {
        title: 'Ziarah Leluhur & Napak Tilas Sejarah',
        desc: 'Rangkaian doa bersama dan ziarah makam leluhur ke Baganjing Sukaraja, Tanjungmalaya Manonjaya, dan Pamijahan menjelang peringatan Hari Jadi Tasikmalaya.',
        icon: Compass,
    },
    {
        title: 'Verifikasi & Tashih Silsilah Dzuriah',
        desc: 'Layanan penelusuran, pencocokan data kakek/buyut, dan pendaftaran keluarga baru ke dalam diagram silsilah resmi KWS tanpa dipungut biaya (gratis).',
        icon: BookOpen,
    },
    {
        title: 'Preservasi Manuskrip & Arsip Babad',
        desc: 'Perawatan fisik manuskrip beraksara kuno, naskah silsilah cetak (1970–2000), serta piagam bersejarah agar tetap tersimpan utuh di sekretariat pusat Sukapura.',
        icon: Scroll,
    },
    {
        title: 'Kemaslahatan Sosial & Bantuan Wargi',
        desc: 'Jejaring gotong royong kepedulian sosial mencakup santunan bagi sesama wargi, penggalangan bantuan kemanusiaan, serta beasiswa pendidikan.',
        icon: HeartHandshake,
    },
    {
        title: 'Kajian Sejarah & Budaya Kasukapuraan',
        desc: 'Sarasehan kebudayaan Sunda, pelestarian seni tradisi (seperti mamaos, kacapi suling, tata krama basa Kasukapuraan), serta literasi bagi anak cucu wargi.',
        icon: Library,
    },
];

const programs = computed(() => {
    let raw =
        customizerOverrides.value.about_programs ||
        siteSettings.value.about_programs;
    if (typeof raw === 'string') {
        try {
            raw = JSON.parse(raw);
        } catch {
            // ignore
        }
    }
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((prog: any, idx: number) => ({
            title: prog.title || '',
            desc: prog.desc || '',
            icon:
                [Users, Compass, BookOpen, Scroll, HeartHandshake, Library][
                    idx % 6
                ] || Users,
        }));
    }
    return defaultPrograms;
});

// ==========================================
// STRUKTUR KEPENGURUSAN KWS (DINAMIS DARI CMS)
// ==========================================
type OfficerCardVariant = 'puser-focal' | 'pusat-focal' | 'standard';

interface OrganizationOfficer {
    id: string;
    role: string;
    name: string;
    period: string;
    bio: string;
    photo: string | null;
    variant: OfficerCardVariant;
    orderClass: string;
    detailBio: string;
    duties: string;
    origin: string;
    contact: string;
}

interface OrganizationTier {
    id: string;
    title: string;
    subtitle: string;
    officers: OrganizationOfficer[];
}

function getDynamicSettingRaw(key: string): unknown {
    if (
        customizerOverrides.value[key] !== undefined &&
        customizerOverrides.value[key] !== null
    ) {
        return customizerOverrides.value[key];
    }
    return siteSettings.value[key];
}

function mapOfficersForTier(
    items: OrgOfficerItem[],
    focalVariant: 'puser-focal' | 'pusat-focal',
    tierPrefix: string,
): OrganizationOfficer[] {
    const isSymmetricTriple = items.length === 3;
    return items.map((item, idx) => {
        const isHighlighted = Boolean(
            item.is_highlight ?? (isSymmetricTriple && idx === 1),
        );
        let orderClass = '';
        if (isSymmetricTriple) {
            if (idx === 0) orderClass = 'order-2 md:order-1';
            else if (idx === 1) orderClass = 'order-1 md:order-2';
            else orderClass = 'order-3';
        }
        return {
            id: item.id || `${tierPrefix}-${idx}`,
            role: item.role || '',
            name: item.name || '',
            period: item.period || '',
            bio: item.bio || '',
            photo: item.photo ? item.photo : null,
            variant: isHighlighted ? focalVariant : 'standard',
            orderClass,
            detailBio: item.detail_bio || '',
            duties: item.duties || '',
            origin: item.origin || '',
            contact: item.contact || '',
        };
    });
}

const organizationTiers = computed<OrganizationTier[]>(() => {
    const rawPuser = parseOrgOfficersJson(
        getDynamicSettingRaw('about_org_puser'),
        DEFAULT_ORG_PUSER,
    );
    const rawPusat = parseOrgOfficersJson(
        getDynamicSettingRaw('about_org_pusat'),
        DEFAULT_ORG_PUSAT,
    );

    return [
        {
            id: 'puser',
            title: getSetting('about_org_puser_title', DEFAULT_ORG_PUSER_TITLE),
            subtitle: getSetting(
                'about_org_puser_subtitle',
                DEFAULT_ORG_PUSER_SUBTITLE,
            ),
            officers: mapOfficersForTier(rawPuser, 'puser-focal', 'puser'),
        },
        {
            id: 'pusat',
            title: getSetting('about_org_pusat_title', DEFAULT_ORG_PUSAT_TITLE),
            subtitle: getSetting(
                'about_org_pusat_subtitle',
                DEFAULT_ORG_PUSAT_SUBTITLE,
            ),
            officers: mapOfficersForTier(rawPusat, 'pusat-focal', 'pusat'),
        },
    ];
});

const orgPusatStructureItems = computed<OrgArticleItem[]>(() =>
    parseOrgArticlesJson(
        getDynamicSettingRaw('about_org_pusat_items'),
        DEFAULT_ORG_PUSAT_ITEMS,
    ),
);

const orgKorwilStructureItems = computed<OrgArticleItem[]>(() =>
    parseOrgArticlesJson(
        getDynamicSettingRaw('about_org_korwil_items'),
        DEFAULT_ORG_KORWIL_ITEMS,
    ),
);

const orgArticleColumns = computed(() => [
    {
        scope: 'pusat' as const,
        keyPrefix: 'pusat-ad',
        title: getSetting(
            'about_org_pusat_list_title',
            DEFAULT_ORG_PUSAT_LIST_TITLE,
        ),
        items: orgPusatStructureItems.value,
        hasProvisionsBelow: false,
    },
    {
        scope: 'korwil' as const,
        keyPrefix: 'korwil-ad',
        title: getSetting(
            'about_org_korwil_list_title',
            DEFAULT_ORG_KORWIL_LIST_TITLE,
        ),
        items: orgKorwilStructureItems.value,
        hasProvisionsBelow: true,
    },
]);

const orgProvisionsList = computed<OrgProvisionItem[]>(() =>
    parseOrgProvisionsJson(
        getDynamicSettingRaw('about_org_provisions'),
        DEFAULT_ORG_PROVISIONS,
    ),
);

type OrgDetailSelection =
    | {
          kind: 'officer';
          tierId: string;
          index: number;
      }
    | {
          kind: 'article';
          scope: 'pusat' | 'korwil';
          index: number;
      }
    | {
          kind: 'provision';
          index: number;
      };

const selectedOrgDetail = ref<OrgDetailSelection | null>(null);

const activeOrgDetail = computed(() => {
    const sel = selectedOrgDetail.value;
    if (!sel) return null;

    if (sel.kind === 'officer') {
        const tier = organizationTiers.value.find((t) => t.id === sel.tierId);
        if (!tier || tier.officers.length === 0) return null;
        const safeIdx = Math.min(
            Math.max(sel.index, 0),
            tier.officers.length - 1,
        );
        const officer = tier.officers[safeIdx];
        return {
            kind: 'officer' as const,
            eyebrow: tier.title,
            title: officer.name,
            subtitle: officer.role,
            currentIndex: safeIdx,
            totalCount: tier.officers.length,
            officer,
        };
    }

    if (sel.kind === 'article') {
        const list =
            sel.scope === 'pusat'
                ? orgPusatStructureItems.value
                : orgKorwilStructureItems.value;
        if (list.length === 0) return null;
        const safeIdx = Math.min(Math.max(sel.index, 0), list.length - 1);
        const article = list[safeIdx];
        const scopeTitle =
            sel.scope === 'pusat'
                ? getSetting(
                      'about_org_pusat_list_title',
                      DEFAULT_ORG_PUSAT_LIST_TITLE,
                  )
                : getSetting(
                      'about_org_korwil_list_title',
                      DEFAULT_ORG_KORWIL_LIST_TITLE,
                  );
        return {
            kind: 'article' as const,
            eyebrow: `AD Pasal 9 · ${scopeTitle} #${safeIdx + 1}`,
            title: article.role,
            subtitle: article.note,
            currentIndex: safeIdx,
            totalCount: list.length,
            article,
        };
    }

    const list = orgProvisionsList.value;
    if (list.length === 0) return null;
    const safeIdx = Math.min(Math.max(sel.index, 0), list.length - 1);
    const provision = list[safeIdx];
    return {
        kind: 'provision' as const,
        eyebrow:
            provision.basis || `Ketentuan AD Pasal 9 · Butir ${safeIdx + 1}`,
        title: provision.title || `Ketentuan #${safeIdx + 1}`,
        subtitle: getSetting(
            'about_org_provisions_title',
            DEFAULT_ORG_PROVISIONS_TITLE,
        ),
        currentIndex: safeIdx,
        totalCount: list.length,
        provision,
    };
});

const canDeleteEditingOrgItem = computed(() => {
    if (currentEditingOrgOfficer.value) {
        const list = parseOrgOfficersJson(
            getDynamicSettingRaw(currentEditingOrgOfficer.value.listKey),
            currentEditingOrgOfficer.value.listKey === 'about_org_puser'
                ? DEFAULT_ORG_PUSER
                : DEFAULT_ORG_PUSAT,
        );
        return list.length > 1;
    }
    if (currentEditingOrgArticle.value) {
        const list = parseOrgArticlesJson(
            getDynamicSettingRaw(currentEditingOrgArticle.value.listKey),
            currentEditingOrgArticle.value.listKey === 'about_org_pusat_items'
                ? DEFAULT_ORG_PUSAT_ITEMS
                : DEFAULT_ORG_KORWIL_ITEMS,
        );
        return list.length > 1;
    }
    if (currentEditingOrgProvisionIdx.value !== null) {
        return orgProvisionsList.value.length > 1;
    }
    return false;
});

const canPreviewEditingOrgItem = computed(
    () =>
        currentEditingOrgOfficer.value !== null ||
        currentEditingOrgArticle.value !== null ||
        currentEditingOrgProvisionIdx.value !== null,
);

function deleteCurrentOrgItem() {
    if (currentEditingOrgOfficer.value) {
        const { listKey, idx } = currentEditingOrgOfficer.value;
        const fallback =
            listKey === 'about_org_puser'
                ? DEFAULT_ORG_PUSER
                : DEFAULT_ORG_PUSAT;
        const current = parseOrgOfficersJson(
            getDynamicSettingRaw(listKey),
            fallback,
        );
        if (current.length <= 1) return;
        current.splice(idx, 1);
        syncOrgSettingUpdate(listKey, current);
        currentEditingOrgOfficer.value = null;
        showQuickEditModal.value = false;
        return;
    }
    if (currentEditingOrgArticle.value) {
        const { listKey, idx } = currentEditingOrgArticle.value;
        const fallback =
            listKey === 'about_org_pusat_items'
                ? DEFAULT_ORG_PUSAT_ITEMS
                : DEFAULT_ORG_KORWIL_ITEMS;
        const current = parseOrgArticlesJson(
            getDynamicSettingRaw(listKey),
            fallback,
        );
        if (current.length <= 1) return;
        current.splice(idx, 1);
        syncOrgSettingUpdate(listKey, current);
        currentEditingOrgArticle.value = null;
        showQuickEditModal.value = false;
        return;
    }
    if (currentEditingOrgProvisionIdx.value !== null) {
        const current = parseOrgProvisionsJson(
            getDynamicSettingRaw('about_org_provisions'),
            DEFAULT_ORG_PROVISIONS,
        );
        if (current.length <= 1) return;
        current.splice(currentEditingOrgProvisionIdx.value, 1);
        syncOrgSettingUpdate('about_org_provisions', current);
        currentEditingOrgProvisionIdx.value = null;
        showQuickEditModal.value = false;
    }
}

function previewCurrentOrgDetail() {
    if (currentEditingOrgOfficer.value) {
        const { tierId, idx } = currentEditingOrgOfficer.value;
        showQuickEditModal.value = false;
        selectedOrgDetail.value = { kind: 'officer', tierId, index: idx };
    } else if (currentEditingOrgArticle.value) {
        const { scope, idx } = currentEditingOrgArticle.value;
        showQuickEditModal.value = false;
        selectedOrgDetail.value = { kind: 'article', scope, index: idx };
    } else if (currentEditingOrgProvisionIdx.value !== null) {
        const idx = currentEditingOrgProvisionIdx.value;
        showQuickEditModal.value = false;
        selectedOrgDetail.value = { kind: 'provision', index: idx };
    }
}

function openOrgOfficerDetail(tierId: string, index: number) {
    if (isCustomizerMode.value) {
        openQuickEdit(`about_org_${tierId}_${index}`);
        return;
    }
    selectedOrgDetail.value = { kind: 'officer', tierId, index };
}

function openOrgArticleDetail(scope: 'pusat' | 'korwil', index: number) {
    if (isCustomizerMode.value) {
        openQuickEdit(`about_org_${scope}_item_${index}`);
        return;
    }
    selectedOrgDetail.value = { kind: 'article', scope, index };
}

function openOrgProvisionDetail(index: number) {
    if (isCustomizerMode.value) {
        openQuickEdit(`about_org_provision_${index}`);
        return;
    }
    selectedOrgDetail.value = { kind: 'provision', index };
}

function closeOrgDetail() {
    selectedOrgDetail.value = null;
}

function navigateOrgDetail(delta: -1 | 1) {
    const active = activeOrgDetail.value;
    const sel = selectedOrgDetail.value;
    if (!active || !sel || active.totalCount <= 1) return;

    const nextIdx =
        (active.currentIndex + delta + active.totalCount) % active.totalCount;
    selectedOrgDetail.value = { ...sel, index: nextIdx };
}

function handleOrgModalKeydown(event: KeyboardEvent) {
    if (!selectedOrgDetail.value) return;
    if (event.key === 'Escape') {
        event.preventDefault();
        closeOrgDetail();
        return;
    }
    const target = event.target as HTMLElement | null;
    const tagName =
        target && typeof target.tagName === 'string'
            ? target.tagName.toUpperCase()
            : '';
    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tagName)) {
        return;
    }
    if (event.key === 'ArrowLeft') {
        event.preventDefault();
        navigateOrgDetail(-1);
    } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        navigateOrgDetail(1);
    }
}

function setOrgModalScrollLock(locked: boolean) {
    if (typeof window === 'undefined' || typeof document === 'undefined') {
        return;
    }
    const root = document.documentElement;
    if (locked) {
        if (root.classList.contains('kws-modal-open')) {
            return;
        }
        const scrollbarGap = Math.max(0, window.innerWidth - root.clientWidth);
        root.style.setProperty('--kws-scrollbar-gap', `${scrollbarGap}px`);
        root.classList.add('kws-modal-open');
    } else {
        root.classList.remove('kws-modal-open');
        root.style.removeProperty('--kws-scrollbar-gap');
    }
}

watch(selectedOrgDetail, (val) => {
    setOrgModalScrollLock(Boolean(val));
});

onMounted(() => {
    if (typeof window !== 'undefined') {
        window.addEventListener('keydown', handleOrgModalKeydown);
    }
});

onUnmounted(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('keydown', handleOrgModalKeydown);
    }
    setOrgModalScrollLock(false);
});

const officerCardStyles: Record<
    OfficerCardVariant,
    {
        card: string;
        photoFrame: string;
        photoFallback: string;
        role: string;
        name: string;
        period: string;
        bio: string;
        cta: string;
    }
> = {
    'puser-focal': {
        card: 'border border-[#1B4D20] bg-[#123616] text-white shadow-md hover:border-[#F5B800]/80 hover:shadow-lg focus-visible:ring-[#F5B800] md:-translate-y-1.5',
        photoFrame: 'border border-dashed border-[#F5B800]/60 bg-[#0c260f]',
        photoFallback: 'text-[#F5B800]',
        role: 'text-[#F5B800]',
        name: 'text-white',
        period: 'border-[#F5B800]/35 bg-[#0c260f]/80 text-[#F5B800]',
        bio: 'text-zinc-200',
        cta: 'border-[#F5B800]/25 text-[#F5B800] group-hover/card:text-white',
    },
    'pusat-focal': {
        card: 'border border-[#1B4D20]/40 bg-[#EEF3EE]/70 text-zinc-950 hover:border-[#1B4D20]/70 hover:bg-[#EEF3EE] hover:shadow-md focus-visible:ring-[#1B4D20] dark:border-[#F5B800]/45 dark:bg-[#123616]/25 dark:text-white dark:hover:border-[#F5B800]/80 dark:hover:bg-[#123616]/40 dark:focus-visible:ring-[#F5B800] md:-translate-y-1',
        photoFrame:
            'border border-dashed border-[#1B4D20]/50 bg-white dark:border-[#F5B800]/50 dark:bg-zinc-900',
        photoFallback: 'text-[#1B4D20] dark:text-[#F5B800]',
        role: 'text-[#1B4D20] dark:text-emerald-300',
        name: 'text-zinc-950 dark:text-white',
        period: 'border-[#1B4D20]/20 bg-white/80 text-[#7D4E10] dark:border-[#F5B800]/30 dark:bg-zinc-900/70 dark:text-[#F5B800]',
        bio: 'text-zinc-700 dark:text-zinc-300',
        cta: 'border-[#1B4D20]/15 text-[#1B4D20] dark:border-[#F5B800]/25 dark:text-[#F5B800]',
    },
    standard: {
        card: 'border border-zinc-200 bg-[#F8FAF7] text-zinc-950 hover:border-[#1B4D20]/50 hover:bg-white hover:shadow-md focus-visible:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/40 dark:text-white dark:hover:border-[#F5B800]/50 dark:hover:bg-zinc-800/75 dark:focus-visible:ring-[#F5B800]',
        photoFrame:
            'border border-dashed border-zinc-400/75 bg-white dark:border-zinc-600 dark:bg-zinc-900',
        photoFallback: 'text-zinc-600 dark:text-zinc-300',
        role: 'text-[#1B4D20] dark:text-emerald-300',
        name: 'text-zinc-950 dark:text-white',
        period: 'border-zinc-200 bg-white text-[#7D4E10] dark:border-zinc-700 dark:bg-zinc-900/70 dark:text-[#F5B800]',
        bio: 'text-zinc-700 dark:text-zinc-300',
        cta: 'border-zinc-200 text-[#1B4D20] dark:border-zinc-700 dark:text-[#F5B800]',
    },
};

// ==========================================
// HALL OF FAME KETUA KWS DARI MASA KE MASA
// ==========================================
const isHallOfFamePaused = ref(false);

interface HallOfFameLeader {
    order: string;
    name: string;
    period: string;
    photo?: string | null;
}

const latestLeaderSpotlight: {
    name: string;
    period: string;
    photo: string | null;
} = {
    name: '[Nama Ketua Terbaru]',
    period: '[Tahun · Ketua Terbaru]',
    photo: null,
};

const hallOfFameLeaders: HallOfFameLeader[] = [
    {
        order: '01',
        name: 'R.A.A. Wiratanuningrat',
        period: '1920 · Pemrakarsa',
        photo: null,
    },
    {
        order: '02',
        name: '[Nama Ketua I]',
        period: '[Tahun Kepemimpinan]',
        photo: null,
    },
    {
        order: '03',
        name: '[Nama Ketua II]',
        period: '[Tahun Kepemimpinan]',
        photo: null,
    },
    {
        order: '04',
        name: '[Nama Ketua III]',
        period: '[Tahun Kepemimpinan]',
        photo: null,
    },
    {
        order: '05',
        name: '[Nama Ketua IV]',
        period: '[Tahun Kepemimpinan]',
        photo: null,
    },
];

// ==========================================
// 4 PRINSIP DASAR PENJAGAAN MARWAH (COMPUTED)
// ==========================================
const keyPrinciples = computed(() => {
    let raw =
        customizerOverrides.value.about_key_principles ||
        siteSettings.value.about_key_principles;
    if (typeof raw === 'string') {
        try {
            raw = JSON.parse(raw);
        } catch {
            // ignore
        }
    }
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((p: any, idx: number) => ({
            number: String(idx + 1),
            title: p.title || '',
            desc: p.desc || '',
        }));
    }
    return [
        {
            number: '1',
            title: getSetting('about_p1_title', defaultKeyPrinciples[0].title),
            desc: getSetting('about_p1_desc', defaultKeyPrinciples[0].desc),
        },
        {
            number: '2',
            title: getSetting('about_p2_title', defaultKeyPrinciples[1].title),
            desc: getSetting('about_p2_desc', defaultKeyPrinciples[1].desc),
        },
        {
            number: '3',
            title: getSetting('about_p3_title', defaultKeyPrinciples[2].title),
            desc: getSetting('about_p3_desc', defaultKeyPrinciples[2].desc),
        },
        {
            number: '4',
            title: getSetting('about_p4_title', defaultKeyPrinciples[3].title),
            desc: getSetting('about_p4_desc', defaultKeyPrinciples[3].desc),
        },
    ];
});

function getShortDesc(desc: string, idx: number): string {
    const defaultShorts: Record<number, string> = {
        0: 'Wadah berhimpun resmi seluruh keturunan Sukapura tanpa sekat sosial atau wilayah.',
        1: 'Mencegah pareumeun obor melalui arsip silsilah digital yang terstruktur dan akurat.',
        2: 'Mengawal sejarah Kadipaten Sukapura sejak 1632 sebagai akar peradaban Tasikmalaya.',
        3: 'Meneladani budi pekerti luhur demi kemaslahatan masyarakat, budaya, dan bangsa.',
    };

    if (
        defaultShorts[idx] &&
        (!desc || desc === defaultKeyPrinciples[idx]?.desc)
    ) {
        return defaultShorts[idx];
    }

    if (desc && desc.length > 85) {
        const truncated = desc.slice(0, 85);
        const lastSpace = truncated.lastIndexOf(' ');
        return (
            (lastSpace > 55 ? truncated.slice(0, lastSpace) : truncated) + '...'
        );
    }
    return desc;
}

function formatMilestoneYear(year: string): {
    primary: string;
    secondary: string;
} {
    if (!year) return { primary: '', secondary: '' };
    const match = year.match(/^(.*?)\s*\((.*?)\)\s*$/);
    if (match) {
        return { primary: match[1].trim(), secondary: match[2].trim() };
    }
    return { primary: year.replace(/\s*-\s*/, '–').trim(), secondary: '' };
}

// ==========================================
// 5 MISI STRATEGIS PAGUYUBAN
// ==========================================
const defaultMisiList = [
    {
        num: 1,
        title: 'Dokumentasi & Digitalisasi Silsilah:',
        desc: 'Menjaga, memperbarui, dan memvalidasi keaslian naskah silsilah keluarga secara komprehensif melalui platform teknologi digital terpadu.',
    },
    {
        num: 2,
        title: 'Silaturahmi Lintas Generasi:',
        desc: 'Menyelenggarakan pertemuan rutin, halalbihalal akbar tahunan, dan sarasehan kebudayaan agar generasi muda tetap terhubung erat dengan akar keluarga.',
    },
    {
        num: 3,
        title: 'Pelestarian Cagar Budaya & Makam:',
        desc: 'Memelihara situs-situs makam karuhun (Baganjing, Tanjungmalaya, Pamijahan), artefak sejarah, serta nilai-nilai adat kasukapuraan.',
    },
    {
        num: 4,
        title: 'Pelestarian Seni & Nilai Budaya:',
        desc: 'Menghidupkan seni tradisi Sunda kasukapuraan (mamaos, kacapi suling), tata krama sopan santun bahasa lemes, dan falsafah hidup warisan karuhun.',
    },
    {
        num: 5,
        title: 'Kepedulian Sosial & Kebajikan Wargi:',
        desc: 'Mengembangkan dana sosial gotong royong, santunan kemanusiaan, serta pemberian beasiswa pendidikan bagi keluarga besar wargi yang membutuhkan.',
    },
];

const misiList = computed(() => {
    let raw =
        customizerOverrides.value.about_misi_list ||
        siteSettings.value.about_misi_list;
    if (typeof raw === 'string') {
        try {
            raw = JSON.parse(raw);
        } catch {
            // ignore
        }
    }
    if (Array.isArray(raw) && raw.length > 0) {
        return raw.map((m: any, idx: number) => ({
            num: idx + 1,
            title: m.title || '',
            desc: m.desc || '',
        }));
    }
    return [
        {
            num: 1,
            title: getSetting('about_misi1_title', defaultMisiList[0].title),
            desc: getSetting('about_misi1_desc', defaultMisiList[0].desc),
        },
        {
            num: 2,
            title: getSetting('about_misi2_title', defaultMisiList[1].title),
            desc: getSetting('about_misi2_desc', defaultMisiList[1].desc),
        },
        {
            num: 3,
            title: getSetting('about_misi3_title', defaultMisiList[2].title),
            desc: getSetting('about_misi3_desc', defaultMisiList[2].desc),
        },
        {
            num: 4,
            title: getSetting('about_misi4_title', defaultMisiList[3].title),
            desc: getSetting('about_misi4_desc', defaultMisiList[3].desc),
        },
        {
            num: 5,
            title: getSetting('about_misi5_title', defaultMisiList[4].title),
            desc: getSetting('about_misi5_desc', defaultMisiList[4].desc),
        },
    ];
});
</script>

<template>
    <PublicLayout :title="t('nav_about')" :has-hero="false">
        <div class="mx-auto max-w-7xl px-4 pb-8 pt-2.5 sm:px-6 sm:py-10">
            <!-- Breadcrumb Navigation -->
            <nav
                class="mb-3.5 flex items-center gap-2 text-xs font-medium text-zinc-500 dark:text-zinc-400 sm:mb-4"
                aria-label="Breadcrumb"
            >
                <Link
                    href="/"
                    class="notranslate transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                    translate="no"
                >
                    {{ t('nav_home') }}
                </Link>
                <span>/</span>
                <span
                    class="notranslate font-semibold text-zinc-800 dark:text-zinc-200"
                    translate="no"
                >
                    {{ t('nav_about') }}
                </span>
            </nav>

            <!-- Hero Header Box -->
            <div
                class="relative overflow-hidden rounded-3xl p-6 shadow-xl sm:p-10"
                :class="
                    isCustomizerMode
                        ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                        : 'border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900/90'
                "
                @click="isCustomizerMode ? openQuickEdit('about_hero') : null"
            >
                <!-- Customizer Edit Badge -->
                <button
                    v-if="isCustomizerMode"
                    type="button"
                    class="pointer-events-none absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                    @click.stop="openQuickEdit('about_hero')"
                >
                    <Pencil class="h-3 w-3" />
                    <span>Edit Header & Fakta</span>
                </button>

                <h1
                    class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                >
                    <span class="notranslate" translate="no">{{
                        getSetting('about_hero_title', t('about_title'))
                    }}</span>
                </h1>

                <p
                    class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                >
                    {{
                        getSetting(
                            'about_hero_subtitle',
                            'Paguyuban Dzuriah & Keluarga Besar Wiradadaha — Cikal Bakal Sejarah Sukapura & Tasikmalaya Sejak 1632',
                        )
                    }}
                </p>

                <p
                    class="mt-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                >
                    {{
                        getSetting(
                            'about_hero_description',
                            'Kumpulan Wargi Sukapura (KWS) adalah perhimpunan kekeluargaan resmi yang menghimpun anak, cucu, dan seluruh keturunan darah (dzuriah) dari para Bupati Sukapura (Dinasti Wiradadaha) beserta keluarga besar Sukapura tempo dulu. Didirikan secara formal di Tasikmalaya pada tahun 1920, KWS berkhidmat menjaga kelestarian nasab, memelihara situs makam leluhur (kabuyutan), dan memastikan obor silsilah tidak padam (ulah pareumeun obor).',
                        )
                    }}
                </p>

                <!-- Quick Metadata Highlights -->
                <div
                    class="mt-6 grid grid-cols-2 gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-600 dark:border-zinc-800 dark:text-zinc-400 sm:grid-cols-4"
                >
                    <div class="flex items-center gap-2">
                        <History
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{
                                    getSetting(
                                        'about_meta1_val',
                                        '26 Juli 1632',
                                    )
                                }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'about_meta1_label',
                                        'Kelahiran Sukapura',
                                    )
                                }}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <Calendar
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{
                                    getSetting('about_meta2_val', 'Tahun 1920')
                                }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'about_meta2_label',
                                        'Berdirinya KWS',
                                    )
                                }}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <Landmark
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{
                                    getSetting(
                                        'about_meta3_val',
                                        'Sukapura, Tasik',
                                    )
                                }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'about_meta3_label',
                                        'Pusat Tunggal Organisasi',
                                    )
                                }}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <TreeDeciduous
                            class="h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <div>
                            <div
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                {{
                                    getSetting(
                                        'about_meta4_val',
                                        'Lintas Generasi',
                                    )
                                }}
                            </div>
                            <div class="text-[11px] text-zinc-500">
                                {{
                                    getSetting(
                                        'about_meta4_label',
                                        'Ribuan Dzuriah Wargi',
                                    )
                                }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Sections Container -->
            <div class="mt-8 space-y-8 sm:space-y-10">
                <!-- Section: Struktur Kepengurusan KWS (Puser, Cabang Pusat & Susunan Lengkap AD Pasal 9) -->
                <section
                    id="struktur-kepengurusan-kws"
                    class="relative rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm transition dark:border-zinc-800 dark:bg-zinc-900/90 sm:rounded-3xl sm:p-6 md:p-8 lg:p-10"
                >
                    <div
                        class="relative border-b border-zinc-200/80 pb-4 transition dark:border-zinc-800 sm:pb-5"
                        :class="
                            isCustomizerMode
                                ? 'group/orghdr cursor-pointer rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-3.5 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20 sm:p-4'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('about_org_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-1 text-[10px] font-bold text-white opacity-0 shadow-md transition-all duration-200 group-hover/orghdr:pointer-events-auto group-hover/orghdr:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('about_org_header')"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            <span>Edit Judul &amp; Pengantar</span>
                        </button>
                        <p
                            class="text-xs font-bold tracking-wide text-[#7D4E10] dark:text-[#F5B800]"
                            :class="isCustomizerMode ? 'pr-36' : ''"
                        >
                            {{
                                getSetting('about_org_badge', DEFAULT_ORG_BADGE)
                            }}
                        </p>
                        <h2
                            class="mt-1 text-lg font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                        >
                            {{
                                getSetting('about_org_title', DEFAULT_ORG_TITLE)
                            }}
                        </h2>
                        <p
                            class="mt-1.5 max-w-2xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{ getSetting('about_org_desc', DEFAULT_ORG_DESC) }}
                        </p>
                        <p
                            v-if="!isCustomizerMode"
                            class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-[#1B4D20] dark:text-[#F5B800]"
                        >
                            <Eye
                                class="h-3.5 w-3.5 shrink-0"
                                aria-hidden="true"
                            />
                            <span>
                                Klik kartu pengurus atau butir AD Pasal 9 untuk
                                melihat detail profil, tugas, dan daftar
                                personil.
                            </span>
                        </p>
                    </div>

                    <div class="mt-5 space-y-6 sm:mt-7 sm:space-y-9">
                        <!-- Blok 1 & 2: Pimpinan Utama Puser & Cabang Pusat (Terpisah tanpa sambungan langsung) -->
                        <div
                            v-for="(tier, tierIdx) in organizationTiers"
                            :key="tier.id"
                            :class="
                                tierIdx > 0
                                    ? 'border-t border-zinc-200/80 pt-6 dark:border-zinc-800 sm:pt-8'
                                    : ''
                            "
                        >
                            <div
                                class="relative mx-auto max-w-xl text-center transition"
                                :class="
                                    isCustomizerMode
                                        ? 'group/tierhdr cursor-pointer rounded-xl border-2 border-dashed border-[#1B4D20]/60 px-3 py-2 hover:border-[#1B4D20] hover:bg-emerald-50/30 dark:border-[#F5B800]/60 dark:hover:bg-zinc-800/40'
                                        : ''
                                "
                                @click.stop="
                                    isCustomizerMode
                                        ? openQuickEdit(
                                              `about_org_${tier.id}_header`,
                                          )
                                        : null
                                "
                            >
                                <button
                                    v-if="isCustomizerMode"
                                    type="button"
                                    class="pointer-events-none absolute -top-2.5 right-2 z-10 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[10px] font-bold text-white opacity-0 shadow transition group-hover/tierhdr:opacity-100 dark:bg-[#F5B800] dark:text-[#123616]"
                                    @click.stop="
                                        openQuickEdit(
                                            `about_org_${tier.id}_header`,
                                        )
                                    "
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    <span>Edit Judul</span>
                                </button>
                                <h3
                                    class="text-base font-extrabold text-zinc-950 dark:text-white sm:text-lg"
                                >
                                    {{ tier.title }}
                                </h3>
                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ tier.subtitle }}
                                </p>
                            </div>

                            <div
                                class="mx-auto mt-4 grid max-w-5xl grid-cols-2 items-stretch gap-2.5 sm:mt-6 sm:gap-4 md:grid-cols-3 md:gap-5"
                            >
                                <button
                                    v-for="(
                                        officer, officerIdx
                                    ) in tier.officers"
                                    :key="officer.id"
                                    type="button"
                                    class="group/card relative flex min-w-0 cursor-pointer rounded-2xl transition-all duration-200 focus-visible:outline-none focus-visible:ring-2"
                                    :class="[
                                        officer.orderClass,
                                        officerCardStyles[officer.variant].card,
                                        isCustomizerMode
                                            ? 'border-2 border-dashed border-[#1B4D20] hover:ring-2 hover:ring-[#1B4D20]/30 dark:border-[#F5B800] dark:hover:ring-[#F5B800]/30'
                                            : '',
                                        officer.variant !== 'standard'
                                            ? 'col-span-2 flex-row items-center gap-3.5 px-3.5 py-3.5 text-left sm:px-5 sm:py-4 md:col-span-1 md:flex-col md:items-center md:gap-0 md:px-5 md:py-6 md:text-center'
                                            : 'col-span-1 flex-col items-center px-2.5 py-3.5 text-center sm:px-4 sm:py-5 md:px-5 md:py-6',
                                    ]"
                                    :aria-label="
                                        isCustomizerMode
                                            ? `Edit ${officer.role}: ${officer.name}`
                                            : `Lihat detail ${officer.role}: ${officer.name}`
                                    "
                                    @click.stop="
                                        openOrgOfficerDetail(
                                            tier.id,
                                            officerIdx,
                                        )
                                    "
                                >
                                    <span
                                        v-if="isCustomizerMode"
                                        class="pointer-events-none absolute right-2 top-2 z-10 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[10px] font-bold text-white opacity-0 shadow transition-opacity duration-200 group-hover/card:opacity-100 dark:bg-[#F5B800] dark:text-[#123616]"
                                    >
                                        <Pencil class="h-2.5 w-2.5" />
                                        <span>Edit</span>
                                    </span>

                                    <!-- Foto Pengurus -->
                                    <span
                                        class="relative block flex-shrink-0 overflow-hidden rounded-xl sm:rounded-2xl"
                                        :class="[
                                            officerCardStyles[officer.variant]
                                                .photoFrame,
                                            officer.variant !== 'standard'
                                                ? 'h-14 w-14 sm:h-16 sm:w-16 md:mx-auto md:h-24 md:w-24'
                                                : 'mx-auto h-12 w-12 sm:h-16 sm:w-16 md:h-24 md:w-24',
                                        ]"
                                    >
                                        <img
                                            v-if="officer.photo"
                                            :src="officer.photo"
                                            :alt="`${officer.role} - ${officer.name}`"
                                            width="96"
                                            height="96"
                                            class="h-full w-full object-cover object-top"
                                        />
                                        <span
                                            v-else
                                            class="flex h-full w-full flex-col items-center justify-center gap-0.5"
                                            :class="
                                                officerCardStyles[
                                                    officer.variant
                                                ].photoFallback
                                            "
                                            aria-hidden="true"
                                        >
                                            <svg
                                                class="h-6 w-6 opacity-85 sm:h-7 sm:w-7 md:h-9 md:w-9"
                                                fill="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                                />
                                            </svg>
                                            <span
                                                class="text-[8px] font-semibold uppercase tracking-wider sm:text-[9px] md:text-[10px]"
                                            >
                                                Foto
                                            </span>
                                        </span>
                                    </span>

                                    <span
                                        class="flex min-w-0 flex-1 flex-col"
                                        :class="
                                            officer.variant !== 'standard'
                                                ? 'items-start text-left md:mt-4 md:w-full md:items-center md:text-center'
                                                : 'mt-2.5 w-full items-center text-center sm:mt-3 md:mt-4'
                                        "
                                    >
                                        <!-- Jabatan -->
                                        <span
                                            class="block max-w-full break-words font-extrabold uppercase tracking-wide"
                                            :class="[
                                                officerCardStyles[
                                                    officer.variant
                                                ].role,
                                                officer.variant !== 'standard'
                                                    ? 'text-[11px] sm:text-xs'
                                                    : 'text-[10px] leading-tight sm:text-xs',
                                            ]"
                                        >
                                            {{ officer.role }}
                                        </span>

                                        <!-- Nama Lengkap -->
                                        <span
                                            class="mt-0.5 block max-w-full break-words font-extrabold leading-snug sm:mt-1"
                                            :class="[
                                                officerCardStyles[
                                                    officer.variant
                                                ].name,
                                                officer.variant !== 'standard'
                                                    ? 'text-sm sm:text-base'
                                                    : 'text-xs sm:text-sm md:text-base',
                                            ]"
                                        >
                                            {{ officer.name }}
                                        </span>

                                        <!-- Tahun Jabatan -->
                                        <span
                                            class="mt-1.5 inline-flex w-fit max-w-full items-center rounded-lg border px-2 py-0.5 font-bold tabular-nums sm:mt-2 sm:px-2.5"
                                            :class="[
                                                officerCardStyles[
                                                    officer.variant
                                                ].period,
                                                officer.variant !== 'standard'
                                                    ? 'text-[11px] sm:text-xs'
                                                    : 'text-[10px] sm:text-xs',
                                            ]"
                                        >
                                            {{ officer.period }}
                                        </span>

                                        <!-- Bio Singkat -->
                                        <span
                                            class="mt-1.5 block max-w-full break-words leading-snug sm:mt-2.5 md:mt-3 md:leading-relaxed"
                                            :class="[
                                                officerCardStyles[
                                                    officer.variant
                                                ].bio,
                                                officer.variant !== 'standard'
                                                    ? 'text-[11px] sm:text-xs md:text-[13px]'
                                                    : 'text-[11px] sm:text-xs md:text-[13px]',
                                            ]"
                                        >
                                            {{ officer.bio }}
                                        </span>

                                        <!-- Indikator Klik Detail / Edit -->
                                        <span
                                            class="flex w-full items-center gap-1 border-t font-bold transition-colors md:gap-1.5"
                                            :class="[
                                                officerCardStyles[
                                                    officer.variant
                                                ].cta,
                                                officer.variant !== 'standard'
                                                    ? 'mt-2.5 justify-between pt-2 text-[11px] sm:text-xs md:mt-auto md:justify-center md:pt-3'
                                                    : 'mt-auto justify-center pt-2.5 text-[11px] sm:pt-3 sm:text-xs',
                                            ]"
                                        >
                                            <span>{{
                                                isCustomizerMode
                                                    ? 'Edit Kartu Ini'
                                                    : 'Lihat Detail'
                                            }}</span>
                                            <ChevronRight
                                                class="h-3.5 w-3.5 transition-transform duration-200 group-hover/card:translate-x-0.5"
                                                aria-hidden="true"
                                            />
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- Blok 3: Susunan Lengkap Sesuai AD Pasal 9 (Di Tingkat Pusat & Di Tingkat Korwil) -->
                        <div
                            class="border-t border-zinc-200/80 pt-6 dark:border-zinc-800 sm:pt-8"
                        >
                            <div class="text-center">
                                <p
                                    class="text-xs font-bold uppercase tracking-wider text-[#7D4E10] dark:text-[#F5B800]"
                                >
                                    AD Pasal 9
                                </p>
                                <h3
                                    class="mt-1 text-base font-extrabold text-zinc-950 dark:text-white sm:text-lg"
                                >
                                    Kelengkapan Susunan Kepengurusan Pusat &amp;
                                    Korwil
                                </h3>
                            </div>

                            <div
                                class="mx-auto mt-4 grid max-w-5xl items-start gap-4 sm:mt-6 sm:gap-6 lg:grid-cols-2"
                            >
                                <div
                                    v-for="col in orgArticleColumns"
                                    :key="col.scope"
                                    :class="
                                        col.hasProvisionsBelow
                                            ? 'space-y-4 sm:space-y-5'
                                            : ''
                                    "
                                >
                                    <div
                                        class="rounded-2xl border border-zinc-200 bg-[#F8FAF7] p-4 dark:border-zinc-800 dark:bg-zinc-800/40 sm:p-6"
                                    >
                                        <div
                                            class="relative border-b border-zinc-200/80 pb-3 transition dark:border-zinc-700"
                                            :class="
                                                isCustomizerMode
                                                    ? 'group/colhdr cursor-pointer rounded-xl border-2 border-dashed border-[#1B4D20]/60 px-2.5 py-2 hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-[#F5B800]/60'
                                                    : ''
                                            "
                                            @click.stop="
                                                isCustomizerMode
                                                    ? openQuickEdit(
                                                          `about_org_${col.scope}_list_header`,
                                                      )
                                                    : null
                                            "
                                        >
                                            <button
                                                v-if="isCustomizerMode"
                                                type="button"
                                                class="pointer-events-none absolute right-2 top-2 z-10 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[10px] font-bold text-white opacity-0 shadow transition group-hover/colhdr:opacity-100 dark:bg-[#F5B800] dark:text-[#123616]"
                                                @click.stop="
                                                    openQuickEdit(
                                                        `about_org_${col.scope}_list_header`,
                                                    )
                                                "
                                            >
                                                <Pencil class="h-2.5 w-2.5" />
                                                <span>Edit Judul</span>
                                            </button>
                                            <h4
                                                class="text-sm font-extrabold uppercase tracking-wide text-[#1B4D20] dark:text-[#F5B800] sm:text-base"
                                            >
                                                {{ col.title }}
                                            </h4>
                                        </div>
                                        <ul
                                            class="mt-3 divide-y divide-zinc-200/70 dark:divide-zinc-700/70"
                                        >
                                            <li
                                                v-for="(item, idx) in col.items"
                                                :key="`${col.keyPrefix}-${idx}`"
                                                class="py-1.5 first:pt-0 last:pb-0"
                                            >
                                                <button
                                                    type="button"
                                                    class="group/item hover:shadow-xs flex min-h-[44px] w-full cursor-pointer items-start justify-between gap-3 rounded-xl px-2.5 py-2 text-left transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D20] dark:hover:bg-zinc-900/80 dark:focus-visible:ring-[#F5B800]"
                                                    :class="
                                                        isCustomizerMode
                                                            ? 'border border-dashed border-[#1B4D20]/50 hover:border-[#1B4D20] dark:border-[#F5B800]/50 dark:hover:border-[#F5B800]'
                                                            : ''
                                                    "
                                                    :aria-label="
                                                        isCustomizerMode
                                                            ? `Edit ${item.role}`
                                                            : `Lihat detail ${item.role}`
                                                    "
                                                    @click.stop="
                                                        openOrgArticleDetail(
                                                            col.scope,
                                                            idx,
                                                        )
                                                    "
                                                >
                                                    <span
                                                        class="flex min-w-0 flex-1 items-start gap-3"
                                                    >
                                                        <span
                                                            class="relative mt-0.5 flex h-12 w-12 flex-shrink-0 items-center justify-center overflow-hidden rounded-xl border border-dashed border-[#1B4D20]/40 bg-[#EEF3EE]/70 text-[#1B4D20] dark:border-[#F5B800]/40 dark:bg-zinc-800/80 dark:text-[#F5B800]"
                                                        >
                                                            <img
                                                                v-if="
                                                                    getOrgArticlePhoto(
                                                                        item,
                                                                    )
                                                                "
                                                                :src="
                                                                    getOrgArticlePhoto(
                                                                        item,
                                                                    )
                                                                "
                                                                :alt="`${item.role}${item.holder ? ` - ${item.holder}` : ''}`"
                                                                width="48"
                                                                height="48"
                                                                class="h-full w-full object-cover object-top"
                                                            />
                                                            <span
                                                                v-else
                                                                class="flex h-full w-full flex-col items-center justify-center gap-0.5"
                                                                aria-hidden="true"
                                                            >
                                                                <svg
                                                                    class="h-4 w-4 opacity-85"
                                                                    fill="currentColor"
                                                                    viewBox="0 0 24 24"
                                                                >
                                                                    <path
                                                                        d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                                                    />
                                                                </svg>
                                                                <span
                                                                    class="text-[8px] font-semibold uppercase tracking-wider"
                                                                >
                                                                    Foto
                                                                </span>
                                                            </span>
                                                        </span>
                                                        <span
                                                            class="min-w-0 flex-1"
                                                        >
                                                            <span
                                                                class="block text-xs font-extrabold text-zinc-950 group-hover/item:text-[#1B4D20] dark:text-white dark:group-hover/item:text-[#F5B800] sm:text-sm"
                                                            >
                                                                {{ item.role }}
                                                            </span>
                                                            <span
                                                                v-if="item.note"
                                                                class="mt-0.5 block text-xs text-zinc-600 dark:text-zinc-300"
                                                            >
                                                                {{ item.note }}
                                                            </span>
                                                            <span
                                                                v-if="
                                                                    item.holder
                                                                "
                                                                class="mt-1 block text-xs font-semibold text-[#7D4E10] dark:text-[#F5B800]"
                                                            >
                                                                {{
                                                                    item.holder
                                                                }}
                                                            </span>
                                                        </span>
                                                    </span>
                                                    <span
                                                        class="inline-flex shrink-0 items-center gap-1 self-center rounded-lg px-1.5 py-1 text-[11px] font-bold text-[#1B4D20] dark:text-[#F5B800]"
                                                    >
                                                        <span
                                                            v-if="
                                                                isCustomizerMode
                                                            "
                                                            class="inline-flex items-center gap-1"
                                                        >
                                                            <Pencil
                                                                class="h-3 w-3"
                                                                aria-hidden="true"
                                                            />
                                                            <span
                                                                class="hidden sm:inline"
                                                                >Edit</span
                                                            >
                                                        </span>
                                                        <template v-else>
                                                            <span
                                                                v-if="
                                                                    item.members &&
                                                                    item.members
                                                                        .length >
                                                                        0
                                                                "
                                                                class="hidden sm:inline"
                                                            >
                                                                {{
                                                                    item.members
                                                                        .length
                                                                }}
                                                                Personil
                                                            </span>
                                                            <span
                                                                v-else
                                                                class="hidden sm:inline"
                                                            >
                                                                Detail
                                                            </span>
                                                        </template>
                                                        <ChevronRight
                                                            class="h-4 w-4 transition-transform duration-200 group-hover/item:translate-x-0.5"
                                                            aria-hidden="true"
                                                        />
                                                    </span>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Ketentuan Pengisian Jabatan Antar Waktu -->
                                    <div
                                        v-if="col.hasProvisionsBelow"
                                        class="rounded-2xl border border-[#1B4D20] bg-[#123616] p-4 text-white sm:p-6"
                                    >
                                        <div
                                            class="relative transition"
                                            :class="
                                                isCustomizerMode
                                                    ? 'group/provhdr cursor-pointer rounded-xl border border-dashed border-[#F5B800]/60 px-2.5 py-1.5 hover:border-[#F5B800]'
                                                    : ''
                                            "
                                            @click.stop="
                                                isCustomizerMode
                                                    ? openQuickEdit(
                                                          'about_org_provisions_header',
                                                      )
                                                    : null
                                            "
                                        >
                                            <button
                                                v-if="isCustomizerMode"
                                                type="button"
                                                class="pointer-events-none absolute right-2 top-1.5 z-10 inline-flex items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[10px] font-bold text-[#123616] opacity-0 shadow transition group-hover/provhdr:opacity-100"
                                                @click.stop="
                                                    openQuickEdit(
                                                        'about_org_provisions_header',
                                                    )
                                                "
                                            >
                                                <Pencil class="h-2.5 w-2.5" />
                                                <span>Edit Judul</span>
                                            </button>
                                            <h4
                                                class="text-xs font-extrabold uppercase tracking-wider text-[#F5B800] sm:text-sm"
                                            >
                                                {{
                                                    getSetting(
                                                        'about_org_provisions_title',
                                                        DEFAULT_ORG_PROVISIONS_TITLE,
                                                    )
                                                }}
                                            </h4>
                                        </div>
                                        <ol
                                            class="mt-3 space-y-1.5 text-xs leading-relaxed text-zinc-100"
                                        >
                                            <li
                                                v-for="(
                                                    prov, idx
                                                ) in orgProvisionsList"
                                                :key="`prov-${idx}`"
                                            >
                                                <button
                                                    type="button"
                                                    class="group/prov flex min-h-[44px] w-full cursor-pointer items-start justify-between gap-2.5 rounded-xl px-2.5 py-2 text-left transition hover:bg-[#1B4D20]/65 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#F5B800]"
                                                    :class="
                                                        isCustomizerMode
                                                            ? 'border border-dashed border-[#F5B800]/45 hover:border-[#F5B800]'
                                                            : ''
                                                    "
                                                    :aria-label="
                                                        isCustomizerMode
                                                            ? `Edit ${prov.title || `Ketentuan ${idx + 1}`}`
                                                            : `Lihat detail ${prov.title || `Ketentuan ${idx + 1}`}`
                                                    "
                                                    @click.stop="
                                                        openOrgProvisionDetail(
                                                            idx,
                                                        )
                                                    "
                                                >
                                                    <span
                                                        class="flex items-start gap-2"
                                                    >
                                                        <span
                                                            class="font-bold tabular-nums text-[#F5B800]"
                                                            >{{
                                                                idx + 1
                                                            }}.</span
                                                        >
                                                        <span>{{
                                                            prov.text
                                                        }}</span>
                                                    </span>
                                                    <span
                                                        class="mt-0.5 inline-flex shrink-0 items-center gap-1 text-[#F5B800]/80 group-hover/prov:text-[#F5B800]"
                                                    >
                                                        <Pencil
                                                            v-if="
                                                                isCustomizerMode
                                                            "
                                                            class="h-3 w-3"
                                                            aria-hidden="true"
                                                        />
                                                        <ChevronRight
                                                            class="h-4 w-4 transition-transform duration-200 group-hover/prov:translate-x-0.5"
                                                            aria-hidden="true"
                                                        />
                                                    </span>
                                                </button>
                                            </li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section: Hall of Fame Ketua Umum KWS dari Masa ke Masa -->
                <section
                    id="hall-of-fame-ketua"
                    class="relative overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <!-- Header Hall of Fame -->
                    <div
                        class="border-b border-zinc-200/80 pb-5 dark:border-zinc-800"
                    >
                        <p
                            class="text-xs font-bold tracking-wide text-[#7D4E10] dark:text-[#F5B800]"
                        >
                            Jejak Kepemimpinan · Sejak 1 Juli 1920
                        </p>
                        <h2
                            class="mt-1 text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                        >
                            Ketua Umum KWS dari Masa ke Masa
                        </h2>
                        <p
                            class="mt-1.5 max-w-2xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            Penghormatan bagi pemrakarsa dan para ketua umum
                            yang mengemban amanah menakhodai Kumpulan Wargi
                            Sukapura lintas generasi.
                        </p>
                    </div>

                    <!-- Asymmetric Heritage Spotlight (Left) + Compact Moving Ribbon (Right) -->
                    <div class="mt-6 grid items-stretch gap-4 lg:grid-cols-12">
                        <!-- Left Focal Plaque: Ketua Umum Terbaru -->
                        <article
                            class="flex flex-col items-center justify-center rounded-2xl bg-[#123616] px-5 py-5 text-center text-white lg:col-span-3"
                        >
                            <div
                                class="relative mx-auto h-16 w-16 flex-shrink-0 overflow-hidden rounded-xl border border-dashed border-[#F5B800]/50 bg-[#0c260f] sm:h-20 sm:w-20"
                            >
                                <img
                                    v-if="latestLeaderSpotlight.photo"
                                    :src="latestLeaderSpotlight.photo"
                                    :alt="latestLeaderSpotlight.name"
                                    width="80"
                                    height="80"
                                    class="h-full w-full object-cover object-top"
                                />
                                <div
                                    v-else
                                    class="flex h-full w-full flex-col items-center justify-center gap-0.5 text-[#F5B800]"
                                    aria-hidden="true"
                                >
                                    <svg
                                        class="h-7 w-7 opacity-85 sm:h-8 sm:w-8"
                                        fill="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                        />
                                    </svg>
                                    <span
                                        class="text-[9px] font-semibold uppercase tracking-wider"
                                    >
                                        Foto
                                    </span>
                                </div>
                            </div>
                            <h3
                                class="mt-3 text-sm font-extrabold leading-snug text-white sm:text-base"
                            >
                                {{ latestLeaderSpotlight.name }}
                            </h3>
                            <p
                                class="mt-0.5 text-xs font-bold tabular-nums text-[#F5B800]"
                            >
                                {{ latestLeaderSpotlight.period }}
                            </p>
                        </article>

                        <!-- Right Moving Marquee Track (Foto di Tengah Atas, Lalu Nama & Tahun Kepemimpinan) -->
                        <div
                            class="group/hof hof-marquee-viewport relative flex items-center overflow-hidden lg:col-span-9"
                            @touchstart.passive="isHallOfFamePaused = true"
                            @touchend.passive="isHallOfFamePaused = false"
                            @touchcancel.passive="isHallOfFamePaused = false"
                        >
                            <div
                                class="hof-marquee-track flex w-max"
                                :class="{ 'is-paused': isHallOfFamePaused }"
                            >
                                <div
                                    v-for="loopIdx in 2"
                                    :key="`hof-loop-${loopIdx}`"
                                    class="flex shrink-0 items-stretch gap-3.5 pr-3.5"
                                    :aria-hidden="
                                        loopIdx === 2 ? 'true' : undefined
                                    "
                                >
                                    <article
                                        v-for="leader in hallOfFameLeaders"
                                        :key="`hof-${loopIdx}-${leader.order}`"
                                        class="flex w-[180px] flex-shrink-0 flex-col items-center justify-center rounded-2xl border border-zinc-200 bg-[#F8FAF7] px-4 py-5 text-center transition-colors hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-800/40 dark:hover:border-[#F5B800]/40 sm:w-[200px]"
                                    >
                                        <div
                                            class="relative mx-auto h-16 w-16 flex-shrink-0 overflow-hidden rounded-xl border border-dashed border-zinc-400/75 bg-white dark:border-zinc-600 dark:bg-zinc-900 sm:h-20 sm:w-20"
                                        >
                                            <img
                                                v-if="leader.photo"
                                                :src="leader.photo"
                                                :alt="leader.name"
                                                width="80"
                                                height="80"
                                                class="h-full w-full object-cover object-top"
                                            />
                                            <div
                                                v-else
                                                class="flex h-full w-full flex-col items-center justify-center gap-0.5 text-zinc-600 dark:text-zinc-300"
                                                aria-hidden="true"
                                            >
                                                <svg
                                                    class="h-7 w-7 opacity-80 sm:h-8 sm:w-8"
                                                    fill="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                                    />
                                                </svg>
                                                <span
                                                    class="text-[9px] font-semibold uppercase tracking-wider"
                                                >
                                                    Foto
                                                </span>
                                            </div>
                                        </div>

                                        <h3
                                            class="mt-3 w-full truncate text-sm font-bold text-zinc-950 dark:text-white"
                                        >
                                            {{ leader.name }}
                                        </h3>
                                        <p
                                            class="mt-0.5 w-full truncate text-xs font-semibold tabular-nums text-[#7D4E10] dark:text-[#F5B800]"
                                        >
                                            {{ leader.period }}
                                        </p>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Kronik Sejarah Kadipaten Sukapura (1632 - Masa Kini) -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <!-- Header Kronik Sejarah (Editable Judul & Pengantar) -->
                    <div
                        class="relative rounded-2xl transition-all duration-300"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('about_history_header')
                                : null
                        "
                    >
                        <!-- Customizer Edit Badge for Header only -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('about_history_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul & Pengantar</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-32' : ''"
                        >
                            {{
                                getSetting(
                                    'about_history_title',
                                    'Kronik Sejarah: Dari Sukakerta, Manonjaya, Hingga Tasikmalaya',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                        >
                            {{
                                getSetting(
                                    'about_history_desc',
                                    'Kabupaten Sukapura merupakan entitas historis yang menjadi cikal bakal langsung dari Kabupaten dan Kota Tasikmalaya saat ini. Didirikan pada abad ke-17 pasca-peristiwa Dipati Ukur, kepemimpinan Sukapura dijalankan secara turun-temurun oleh para bupati dinasti Wiradadaha yang arif dan berwibawa:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Timeline Milestones Grid (Cards editable per card) -->
                    <div
                        class="mt-8 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3"
                    >
                        <div
                            v-for="(m, idx) in milestones"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl p-3.5 shadow-sm transition-all duration-300 xs:p-4 sm:p-5"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-200 bg-zinc-50/70 hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-800/50',
                                draggedCardType === 'milestone' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'milestone' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="
                                onCardDragStart($event, 'milestone', idx)
                            "
                            @dragover.prevent="
                                onCardDragOver($event, 'milestone', idx)
                            "
                            @dragleave="
                                onCardDragLeave($event, 'milestone', idx)
                            "
                            @drop="onCardDrop($event, 'milestone', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('about_timeline_' + idx)
                                    : null
                            "
                        >
                            <div>
                                <div
                                    class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-1.5"
                                >
                                    <!-- Year & Hijriah Block (order-2 on mobile, order-1 on desktop) -->
                                    <div
                                        class="order-2 flex flex-wrap items-baseline gap-1 sm:order-1 sm:gap-1.5"
                                    >
                                        <!-- Reorder & Drag Controls in Customizer Mode -->
                                        <div
                                            v-if="isCustomizerMode"
                                            class="shadow-2xs flex items-center gap-0.5 rounded-lg border border-zinc-200/90 bg-white/95 p-0.5 dark:border-zinc-700 dark:bg-zinc-800/95"
                                            @click.stop
                                        >
                                            <div
                                                class="cursor-grab p-1 text-zinc-400 hover:text-zinc-700 active:cursor-grabbing dark:hover:text-zinc-200"
                                                title="Tahan & geser untuk mengubah urutan"
                                            >
                                                <GripVertical
                                                    class="h-3.5 w-3.5"
                                                />
                                            </div>
                                            <button
                                                type="button"
                                                :disabled="idx === 0"
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sebelum"
                                                @click.stop="
                                                    moveMilestone(idx, 'prev')
                                                "
                                            >
                                                <ChevronLeft class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    idx ===
                                                    milestones.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sesudah"
                                                @click.stop="
                                                    moveMilestone(idx, 'next')
                                                "
                                            >
                                                <ChevronRight class="h-3 w-3" />
                                            </button>
                                        </div>

                                        <span
                                            class="whitespace-nowrap text-xs font-black tracking-tight text-[#A36B24] dark:text-[#F5B800] sm:text-sm"
                                        >
                                            {{
                                                formatMilestoneYear(m.year)
                                                    .primary
                                            }}
                                        </span>
                                        <span
                                            v-if="
                                                formatMilestoneYear(m.year)
                                                    .secondary
                                            "
                                            class="whitespace-nowrap text-[9px] font-bold text-zinc-400 dark:text-zinc-500 sm:text-[10px]"
                                        >
                                            ({{
                                                formatMilestoneYear(m.year)
                                                    .secondary
                                            }})
                                        </span>
                                    </div>

                                    <!-- Era Badge & Customizer Action (order-1 on mobile, order-2 on desktop) -->
                                    <div
                                        class="order-1 flex items-center justify-between gap-1 sm:order-2 sm:justify-end sm:gap-1.5"
                                    >
                                        <span
                                            class="rounded-md bg-zinc-200/60 px-1.5 py-0.5 text-[9px] font-semibold text-zinc-700 dark:bg-zinc-700/60 dark:text-zinc-300 sm:px-2 sm:text-[10px]"
                                        >
                                            {{ m.era }}
                                        </span>
                                        <div
                                            v-if="isCustomizerMode"
                                            class="flex items-center gap-1 sm:gap-1.5"
                                        >
                                            <button
                                                type="button"
                                                class="shadow-xs inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[9px] font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] sm:px-2.5 sm:text-[10px]"
                                                :title="
                                                    'Edit Kartu ' + (idx + 1)
                                                "
                                                @click.stop="
                                                    openQuickEdit(
                                                        'about_timeline_' + idx,
                                                    )
                                                "
                                            >
                                                <Pencil class="h-2.5 w-2.5" />
                                                <span>Edit #{{ idx + 1 }}</span>
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    milestones.length <= 1
                                                "
                                                class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-50 text-rose-600 transition hover:bg-rose-100 hover:text-rose-700 disabled:cursor-not-allowed disabled:opacity-30 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/60"
                                                title="Hapus kartu tonggak ini"
                                                @click.stop="
                                                    deleteMilestone(idx)
                                                "
                                            >
                                                <Trash2 class="h-3 w-3" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <h3
                                    class="mt-2 text-xs font-bold leading-snug text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] xs:text-sm sm:text-base"
                                >
                                    {{ m.title }}
                                </h3>
                                <p
                                    class="mt-1.5 line-clamp-4 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400 xs:line-clamp-5 sm:mt-2 sm:line-clamp-none sm:text-xs sm:leading-relaxed"
                                >
                                    {{ m.desc }}
                                </p>
                            </div>
                        </div>

                        <!-- Tambah Tonggak Baru Button in Customizer Mode -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="group flex min-h-[160px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#1B4D20]/40 bg-emerald-50/20 p-5 text-center transition hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-[#52c25e]/40 dark:bg-emerald-950/20 dark:hover:bg-emerald-950/40"
                            @click.stop="addNewMilestone"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] transition group-hover:scale-110 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Plus class="h-5 w-5" />
                            </div>
                            <span
                                class="mt-2 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                + Tambah Tonggak Baru
                            </span>
                            <span
                                class="mt-0.5 text-[10px] text-zinc-500 dark:text-zinc-400"
                            >
                                Tambah kartu linimasa sejarah
                            </span>
                        </button>
                    </div>
                </section>

                <!-- Section 4: Visi & Misi Paguyuban -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div
                        class="grid gap-10 lg:grid-cols-2 lg:items-stretch lg:gap-12"
                    >
                        <!-- Kolom Kiri: Visi Kami & Komitmen Otentisitas (50% Simetris, Tipografi Editorial) -->
                        <div class="flex h-full flex-col justify-between">
                            <!-- Kartu Visi Kami (Editable per Card) -->
                            <div
                                class="relative rounded-2xl transition-all duration-300"
                                :class="
                                    isCustomizerMode
                                        ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                        : ''
                                "
                                @click="
                                    isCustomizerMode
                                        ? openQuickEdit('about_visi')
                                        : null
                                "
                            >
                                <!-- Customizer Edit Badge for Visi -->
                                <button
                                    v-if="isCustomizerMode"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Visi Kami"
                                    @click.stop="openQuickEdit('about_visi')"
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    <span>Edit Visi</span>
                                </button>

                                <h2
                                    class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                                    :class="isCustomizerMode ? 'pr-20' : ''"
                                >
                                    {{
                                        getSetting(
                                            'about_visi_title',
                                            'Visi Kami',
                                        )
                                    }}
                                </h2>

                                <blockquote class="mt-5">
                                    <span
                                        class="block font-serif text-4xl font-bold leading-none text-[#7D4E10] dark:text-[#F5B800]"
                                        aria-hidden="true"
                                        >“</span
                                    >
                                    <p
                                        class="mt-1 text-base font-semibold leading-relaxed text-zinc-900 dark:text-zinc-100 sm:text-lg sm:leading-relaxed"
                                    >
                                        {{
                                            getSetting(
                                                'about_visi_quote',
                                                'Terwujudnya ikatan kekeluargaan Wargi Sukapura yang rukun, guyub, berakar kokoh pada keluhuran budi pekerti leluhur, serta adaptif dan berdaya guna dalam kemajuan peradaban bangsa.',
                                            )
                                        }}
                                    </p>
                                </blockquote>
                            </div>

                            <!-- Komitmen Otentisitas Nasab (Editorial Footnote dengan Hairline Rule) -->
                            <div
                                class="relative mt-8 border-t border-zinc-200 pt-6 transition-all duration-300 dark:border-zinc-800"
                                :class="
                                    isCustomizerMode
                                        ? 'group cursor-pointer rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                        : ''
                                "
                                @click="
                                    isCustomizerMode
                                        ? openQuickEdit('about_visi_commitment')
                                        : null
                                "
                            >
                                <!-- Customizer Edit Badge for Komitmen -->
                                <button
                                    v-if="isCustomizerMode"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Komitmen Otentisitas"
                                    @click.stop="
                                        openQuickEdit('about_visi_commitment')
                                    "
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    <span>Edit Komitmen</span>
                                </button>

                                <div
                                    class="flex items-center gap-2 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800] sm:text-sm"
                                    :class="isCustomizerMode ? 'pr-28' : ''"
                                >
                                    <ShieldCheck
                                        class="h-4 w-4 flex-shrink-0"
                                        aria-hidden="true"
                                    />
                                    <span>{{
                                        getSetting(
                                            'about_visi_commitment_title',
                                            'Komitmen Otentisitas Nasab',
                                        )
                                    }}</span>
                                </div>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                                >
                                    {{
                                        getSetting(
                                            'about_visi_commitment_desc',
                                            'Setiap nama dan hubungan keluarga yang tertera dalam diagram pohon silsilah telah diverifikasi melalui kitab catatan nasab resmi dan persetujuan para sesepuh wargi Sukapura.',
                                        )
                                    }}
                                </p>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Judul Misi & Daftar Bernomor Editorial (50% Simetris) -->
                        <div
                            class="flex h-full flex-col lg:border-l lg:border-zinc-200 lg:pl-12 dark:lg:border-zinc-800"
                        >
                            <!-- Judul Misi Strategis (Editable Header) -->
                            <div
                                class="relative rounded-2xl transition-all duration-300"
                                :class="
                                    isCustomizerMode
                                        ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-3 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                        : ''
                                "
                                @click="
                                    isCustomizerMode
                                        ? openQuickEdit('about_misi_header')
                                        : null
                                "
                            >
                                <!-- Customizer Edit Badge for Misi Header -->
                                <button
                                    v-if="isCustomizerMode"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute right-3 top-2.5 z-20 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Judul Misi"
                                    @click.stop="
                                        openQuickEdit('about_misi_header')
                                    "
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    <span>Edit Judul Misi</span>
                                </button>

                                <h2
                                    class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                                    :class="isCustomizerMode ? 'pr-28' : ''"
                                >
                                    {{
                                        getSetting(
                                            'about_misi_title',
                                            `${misiList.length} Misi Strategis Paguyuban`,
                                        ).replace(
                                            /^\d+(\s+Misi)/i,
                                            `${misiList.length}$1`,
                                        )
                                    }}
                                </h2>
                            </div>

                            <!-- List Misi: Hairline-Divided Editorial Rows (Tanpa Kartu-dalam-Kartu Berulang) -->
                            <ol
                                class="mt-4 flex flex-1 flex-col justify-between divide-y divide-zinc-200/80 text-xs leading-relaxed text-zinc-700 dark:divide-zinc-800 dark:text-zinc-300 sm:text-sm"
                            >
                                <li
                                    v-for="(m, idx) in misiList"
                                    :key="idx"
                                    :draggable="isCustomizerMode"
                                    class="group relative flex items-start justify-between gap-3 py-3.5 transition-all duration-200 first:pt-1 last:pb-0"
                                    :class="[
                                        isCustomizerMode
                                            ? 'cursor-grab rounded-xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 px-3 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                            : '',
                                        draggedCardType === 'misi' &&
                                        draggedCardIdx === idx
                                            ? 'scale-[0.98] opacity-40'
                                            : '',
                                        draggedCardType === 'misi' &&
                                        dropTargetCardIdx === idx
                                            ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                            : '',
                                    ]"
                                    @dragstart="
                                        onCardDragStart($event, 'misi', idx)
                                    "
                                    @dragover.prevent="
                                        onCardDragOver($event, 'misi', idx)
                                    "
                                    @dragleave="
                                        onCardDragLeave($event, 'misi', idx)
                                    "
                                    @drop="onCardDrop($event, 'misi', idx)"
                                    @dragend="onCardDragEnd"
                                    @click.stop="
                                        isCustomizerMode
                                            ? openQuickEdit(
                                                  'about_misi_item_' + idx,
                                              )
                                            : null
                                    "
                                >
                                    <div
                                        class="flex min-w-0 flex-1 items-baseline gap-3.5"
                                    >
                                        <!-- Reorder & Drag Controls in Customizer Mode -->
                                        <div
                                            v-if="isCustomizerMode"
                                            class="shadow-2xs flex items-center gap-0.5 rounded-lg border border-zinc-200/90 bg-white/95 p-0.5 dark:border-zinc-700 dark:bg-zinc-800/95"
                                            @click.stop
                                        >
                                            <div
                                                class="cursor-grab p-0.5 text-zinc-400 hover:text-zinc-700 active:cursor-grabbing dark:hover:text-zinc-200"
                                                title="Tahan & geser untuk mengubah urutan"
                                            >
                                                <GripVertical
                                                    class="h-3.5 w-3.5"
                                                />
                                            </div>
                                            <button
                                                type="button"
                                                :disabled="idx === 0"
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke atas"
                                                @click.stop="
                                                    moveMisi(idx, 'prev')
                                                "
                                            >
                                                <ChevronUp class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    idx === misiList.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke bawah"
                                                @click.stop="
                                                    moveMisi(idx, 'next')
                                                "
                                            >
                                                <ChevronDown class="h-3 w-3" />
                                            </button>
                                        </div>

                                        <span
                                            class="font-mono text-xs font-bold tabular-nums text-[#7D4E10] dark:text-[#F5B800]"
                                        >
                                            {{
                                                String(idx + 1).padStart(2, '0')
                                            }}
                                        </span>
                                        <p class="leading-relaxed">
                                            <strong
                                                class="mr-1.5 font-bold text-zinc-950 dark:text-white"
                                                >{{ m.title }}</strong
                                            >
                                            <span>{{ m.desc }}</span>
                                        </p>
                                    </div>

                                    <div
                                        class="flex shrink-0 items-center gap-1.5"
                                    >
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            class="shadow-xs inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            :title="'Edit Misi ' + (idx + 1)"
                                            @click.stop="
                                                openQuickEdit(
                                                    'about_misi_item_' + idx,
                                                )
                                            "
                                        >
                                            <Pencil class="h-2.5 w-2.5" />
                                            <span>Edit #{{ idx + 1 }}</span>
                                        </button>
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            :disabled="misiList.length <= 1"
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-50 text-rose-600 transition hover:bg-rose-100 hover:text-rose-700 disabled:cursor-not-allowed disabled:opacity-30 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/60"
                                            title="Hapus butir misi ini"
                                            @click.stop="deleteMisi(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </li>
                            </ol>

                            <!-- Tambah Misi Baru Button in Customizer Mode -->
                            <button
                                v-if="isCustomizerMode"
                                type="button"
                                class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl border-2 border-dashed border-[#1B4D20]/40 bg-emerald-50/20 p-2.5 text-center text-xs font-bold text-[#1B4D20] transition hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-[#52c25e]/40 dark:bg-emerald-950/20 dark:text-[#F5B800] dark:hover:bg-emerald-950/40"
                                @click.stop="addNewMisi"
                            >
                                <Plus class="h-4 w-4" />
                                <span>+ Tambah Butir Misi Baru</span>
                            </button>
                        </div>
                    </div>
                </section>

                <!-- Section 8: Bottom CTA Card -->
                <div
                    class="relative overflow-hidden rounded-3xl p-6 text-center shadow-xl sm:p-10"
                    :class="
                        isCustomizerMode
                            ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                            : 'border border-[#1B4D20]/20 bg-gradient-to-tr from-[#EEF3EE]/90 via-white to-[#F8FAF7] dark:border-zinc-800 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-900'
                    "
                    @click="
                        isCustomizerMode ? openQuickEdit('about_cta') : null
                    "
                >
                    <!-- Customizer Edit Badge -->
                    <button
                        v-if="isCustomizerMode"
                        type="button"
                        class="pointer-events-none absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        @click.stop="openQuickEdit('about_cta')"
                    >
                        <Pencil class="h-3 w-3" />
                        <span>Edit Banner CTA</span>
                    </button>

                    <div class="mx-auto max-w-2xl text-center">
                        <span
                            class="inline-block text-xs font-black uppercase tracking-widest text-zinc-950 dark:text-zinc-100"
                        >
                            {{
                                getSetting(
                                    'about_cta_badge',
                                    'Silsilah & Silaturahmi',
                                )
                            }}
                        </span>
                        <h2
                            class="mt-2.5 text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                        >
                            {{
                                getSetting(
                                    'about_cta_title',
                                    'Telusuri Garis Keturunan Leluhur Anda',
                                )
                            }}
                        </h2>
                        <p
                            class="mx-auto mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'about_cta_desc',
                                    'Jelajahi bagan pohon silsilah interaktif di beranda utama atau hubungi pengurus kami jika Anda memiliki catatan silsilah keluarga untuk diverifikasi.',
                                )
                            }}
                        </p>

                        <div
                            class="mt-6 flex flex-wrap items-center justify-center gap-3"
                        >
                            <Link
                                href="/"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] active:scale-95"
                            >
                                <TreeDeciduous class="h-4 w-4" />
                                <span>{{
                                    getSetting(
                                        'about_cta_btn1_text',
                                        'Lihat Pohon Silsilah',
                                    )
                                }}</span>
                            </Link>

                            <Link
                                href="/kontak"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-[#EEF3EE] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            >
                                <MessageCircle class="h-4 w-4" />
                                <span>{{
                                    getSetting(
                                        'about_cta_btn2_text',
                                        'Hubungi Pengurus KWS',
                                    )
                                }}</span>
                            </Link>

                            <Link
                                href="/faq"
                                class="inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-[#EEF3EE] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            >
                                <HelpCircle class="h-4 w-4" />
                                <span>{{
                                    getSetting(
                                        'about_cta_btn3_text',
                                        'Pertanyaan Umum (FAQ)',
                                    )
                                }}</span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Edit Modal Popup for Live Customizer -->
        <Teleport to="body">
            <div
                v-if="isCustomizerMode && showQuickEditModal"
                class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
                role="dialog"
                aria-modal="true"
            >
                <!-- Backdrop -->
                <div
                    class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                    @click="showQuickEditModal = false"
                />

                <!-- Modal Dialog Container -->
                <div
                    class="relative z-10 flex max-h-[85vh] w-full max-w-xl flex-col rounded-3xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Modal Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 p-5 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/10 dark:text-[#F5B800]"
                            >
                                <Pencil class="h-5 w-5" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3
                                        class="text-sm font-extrabold text-zinc-900 dark:text-white"
                                    >
                                        {{ quickEditTitle }}
                                    </h3>
                                    <span
                                        class="hidden rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 sm:inline-flex"
                                    >
                                        ✓ Editor Kiri Terbuka
                                    </span>
                                </div>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan di sini langsung tersinkronisasi
                                    ke pratinjau dan inspektor di kiri.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-2 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            title="Tutup Modal"
                            @click="showQuickEditModal = false"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <!-- Modal Body (Form Inputs) -->
                    <div class="space-y-4 overflow-y-auto p-5 text-left">
                        <div
                            v-for="field in quickEditFields"
                            :key="field.key"
                            class="space-y-1.5"
                        >
                            <div
                                v-if="
                                    field.key.startsWith('about_p') &&
                                    field.key.endsWith('_title')
                                "
                                class="mt-2 flex items-center gap-2 border-t border-zinc-100 pt-3 dark:border-zinc-800"
                            >
                                <span
                                    class="rounded-md bg-[#1B4D20]/10 px-2 py-0.5 text-[11px] font-black text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                                >
                                    {{
                                        field.key.includes('p1')
                                            ? 'Pilar 01'
                                            : field.key.includes('p2')
                                              ? 'Pilar 02'
                                              : field.key.includes('p3')
                                                ? 'Pilar 03'
                                                : 'Pilar 04'
                                    }}
                                </span>
                            </div>
                            <label
                                :for="'quick-' + field.key"
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                {{ field.label }}
                            </label>
                            <textarea
                                v-if="field.type === 'textarea'"
                                :id="'quick-' + field.key"
                                v-model="field.value"
                                rows="3"
                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white p-3 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:outline-none focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]/20"
                                @input="
                                    onQuickFieldChange(field.key, field.value)
                                "
                            />
                            <!-- Logo / Icon Library Selection (Tanpa Upload) -->
                            <div
                                v-else-if="field.type === 'logo-library'"
                                class="space-y-3"
                            >
                                <!-- Pratinjau Terpilih Saat Ini -->
                                <div
                                    class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-zinc-50/80 p-3 dark:border-zinc-800 dark:bg-zinc-800/50"
                                >
                                    <div
                                        class="shadow-2xs flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900"
                                    >
                                        <img
                                            v-if="isCustomImage(field.value)"
                                            :src="field.value"
                                            alt="Logo Terpilih"
                                            class="h-8 w-auto max-w-[40px] object-contain"
                                        />
                                        <component
                                            :is="getIconComponent(field.value)"
                                            v-else
                                            class="h-6 w-6 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span
                                            class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                                        >
                                            Pilihan Aktif
                                        </span>
                                        <p
                                            class="truncate text-xs font-bold text-zinc-900 dark:text-white"
                                        >
                                            {{ getLogoLabel(field.value) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Pilihan Library Logo & Ikon -->
                                <div class="space-y-2">
                                    <label
                                        class="block text-[11px] font-bold text-zinc-600 dark:text-zinc-400"
                                    >
                                        Pilih dari Library Logo & Ikon Resmi:
                                    </label>
                                    <div
                                        class="grid grid-cols-2 gap-2 sm:grid-cols-3"
                                    >
                                        <button
                                            v-for="opt in logoLibraryOptions"
                                            :key="opt.value"
                                            type="button"
                                            class="group relative flex flex-col items-center justify-center rounded-xl border p-2.5 text-center transition"
                                            :class="
                                                field.value === opt.value ||
                                                (!field.value &&
                                                    opt.value === 'landmark')
                                                    ? 'border-[#1B4D20] bg-emerald-50/50 font-bold text-[#1B4D20] ring-2 ring-[#1B4D20]/20 dark:border-[#F5B800] dark:bg-amber-950/20 dark:text-[#F5B800] dark:ring-[#F5B800]/20'
                                                    : 'border-zinc-200 bg-white text-zinc-700 hover:border-zinc-300 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800'
                                            "
                                            @click="
                                                field.value = opt.value;
                                                onQuickFieldChange(
                                                    field.key,
                                                    opt.value,
                                                );
                                            "
                                        >
                                            <!-- Checkmark badge if selected -->
                                            <span
                                                v-if="
                                                    field.value === opt.value ||
                                                    (!field.value &&
                                                        opt.value ===
                                                            'landmark')
                                                "
                                                class="absolute right-1.5 top-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-[#1B4D20] text-[9px] font-black text-white dark:bg-[#F5B800] dark:text-zinc-950"
                                            >
                                                ✓
                                            </span>

                                            <div
                                                class="flex h-9 w-9 items-center justify-center"
                                            >
                                                <img
                                                    v-if="opt.isImage"
                                                    :src="opt.image"
                                                    :alt="opt.label"
                                                    class="h-7 w-auto max-w-[32px] object-contain transition group-hover:scale-110"
                                                />
                                                <component
                                                    :is="opt.icon"
                                                    v-else
                                                    class="h-5 w-5 transition group-hover:scale-110"
                                                />
                                            </div>
                                            <span
                                                class="mt-1.5 line-clamp-1 text-[11px] leading-tight"
                                            >
                                                {{ opt.label }}
                                            </span>
                                            <span
                                                class="mt-0.5 line-clamp-1 text-[9px] text-zinc-400"
                                            >
                                                {{ opt.description }}
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div
                                v-else-if="field.type === 'image'"
                                class="space-y-2"
                            >
                                <div class="flex items-center gap-2">
                                    <input
                                        :id="'quick-' + field.key"
                                        v-model="field.value"
                                        type="text"
                                        placeholder="URL gambar (cth: /images/logo-kws.png)"
                                        class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-zinc-900 transition focus:border-[#1B4D20] focus:outline-none focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]/20"
                                        @input="
                                            onQuickFieldChange(
                                                field.key,
                                                field.value,
                                            )
                                        "
                                    />
                                    <label
                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border border-zinc-200 bg-zinc-100 px-3.5 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                    >
                                        <Upload class="h-3.5 w-3.5" />
                                        <span v-if="isQuickUploading">...</span>
                                        <span v-else>Unggah</span>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            class="hidden"
                                            :disabled="isQuickUploading"
                                            @change="
                                                handleQuickImageUpload(
                                                    $event,
                                                    field,
                                                )
                                            "
                                        />
                                    </label>
                                </div>
                                <div
                                    v-if="field.value"
                                    class="flex items-center gap-2.5 rounded-xl border border-zinc-200 bg-zinc-50 p-2.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                                >
                                    <img
                                        :src="field.value"
                                        alt="Preview Logo"
                                        class="h-10 w-10 rounded-lg border border-zinc-200 bg-white object-contain p-1 dark:border-zinc-700 dark:bg-zinc-900"
                                    />
                                    <span
                                        class="flex-1 truncate text-[11px] text-zinc-500"
                                    >
                                        {{ field.value }}
                                    </span>
                                    <button
                                        type="button"
                                        class="px-1 text-xs font-bold text-rose-500 hover:text-rose-700"
                                        @click="
                                            field.value = '';
                                            onQuickFieldChange(field.key, '');
                                        "
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                            <input
                                v-else
                                :id="'quick-' + field.key"
                                v-model="field.value"
                                type="text"
                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-zinc-900 transition focus:border-[#1B4D20] focus:outline-none focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]/20"
                                @input="
                                    onQuickFieldChange(field.key, field.value)
                                "
                            />
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div
                        class="flex items-center justify-between border-t border-zinc-100 p-4 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2">
                            <button
                                v-if="
                                    currentEditingPrincipleIdx !== null &&
                                    keyPrinciples.length > 1
                                "
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                                title="Hapus prinsip dasar ini"
                                @click="
                                    deletePrinciple(currentEditingPrincipleIdx)
                                "
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus Prinsip Ini</span>
                            </button>
                            <button
                                v-if="
                                    currentEditingMisiIdx !== null &&
                                    misiList.length > 1
                                "
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                                title="Hapus butir misi ini"
                                @click="deleteMisi(currentEditingMisiIdx)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus Misi Ini</span>
                            </button>
                            <button
                                v-if="
                                    currentEditingTimelineIdx !== null &&
                                    milestones.length > 1
                                "
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                                title="Hapus kartu tonggak sejarah ini"
                                @click="
                                    deleteMilestone(currentEditingTimelineIdx)
                                "
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus Kartu Ini</span>
                            </button>
                            <button
                                v-if="
                                    currentEditingSiteIdx !== null &&
                                    heritageSites.length > 1
                                "
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                                title="Hapus situs cagar budaya ini"
                                @click="deleteSite(currentEditingSiteIdx)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus Situs Ini</span>
                            </button>
                            <button
                                v-if="
                                    currentEditingFalsafahIdx !== null &&
                                    philosophies.length > 1
                                "
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                                title="Hapus butir falsafah ini"
                                @click="
                                    deletePhilosophy(currentEditingFalsafahIdx)
                                "
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus Falsafah Ini</span>
                            </button>
                            <button
                                v-if="
                                    currentEditingProgramIdx !== null &&
                                    programs.length > 1
                                "
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                                title="Hapus program kerja ini"
                                @click="deleteProgram(currentEditingProgramIdx)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus Program Ini</span>
                            </button>
                            <button
                                v-if="canDeleteEditingOrgItem"
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 dark:border-rose-900/40 dark:bg-rose-950/30 dark:text-rose-300"
                                title="Hapus item struktur ini"
                                @click="deleteCurrentOrgItem"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                <span>Hapus Item Ini</span>
                            </button>
                            <button
                                v-if="canPreviewEditingOrgItem"
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-[#1B4D20]/30 bg-emerald-50 px-3 py-2 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100 dark:border-[#F5B800]/30 dark:bg-zinc-800 dark:text-[#F5B800]"
                                @click="previewCurrentOrgDetail"
                            >
                                <Eye class="h-3.5 w-3.5" />
                                <span>Pratinjau Pop-up</span>
                            </button>
                            <button
                                type="button"
                                class="shadow-2xs rounded-xl border border-zinc-200 bg-white px-3.5 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="showQuickEditModal = false"
                            >
                                Tutup
                            </button>
                        </div>
                        <button
                            type="button"
                            class="shadow-xs inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="showQuickEditModal = false"
                        >
                            <Check class="h-3.5 w-3.5" />
                            <span>Selesai & Simpan Pratinjau</span>
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <!-- Modal Detail Lengkap Struktur Kepengurusan KWS -->
        <Teleport to="body">
            <div
                v-if="activeOrgDetail"
                id="org-detail-modal"
                class="fixed inset-0 z-[9999] flex items-center justify-center p-3 sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="org-detail-modal-title"
            >
                <!-- Backdrop -->
                <div
                    class="backdrop-blur-xs fixed inset-0 bg-black/65 transition-opacity"
                    aria-hidden="true"
                    @click="closeOrgDetail"
                />

                <!-- Dialog Box -->
                <div
                    class="relative z-10 flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Header -->
                    <div
                        class="flex items-start justify-between gap-4 bg-[#123616] px-5 py-4 text-white sm:px-6 sm:py-5"
                    >
                        <div class="min-w-0 flex-1">
                            <p
                                class="text-[11px] font-extrabold uppercase tracking-wider text-[#F5B800]"
                            >
                                {{ activeOrgDetail.eyebrow }}
                            </p>
                            <h3
                                id="org-detail-modal-title"
                                class="mt-1 text-base font-extrabold leading-snug text-white sm:text-xl"
                            >
                                {{ activeOrgDetail.title }}
                            </h3>
                            <p
                                v-if="activeOrgDetail.subtitle"
                                class="mt-0.5 text-xs font-medium text-zinc-200 sm:text-sm"
                            >
                                {{ activeOrgDetail.subtitle }}
                            </p>
                        </div>
                        <button
                            type="button"
                            class="inline-flex min-h-[40px] min-w-[40px] shrink-0 cursor-pointer items-center justify-center rounded-xl border border-white/15 bg-white/10 p-2 text-white transition hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#F5B800]"
                            aria-label="Tutup detail struktur"
                            @click="closeOrgDetail"
                        >
                            <X class="h-4 w-4" aria-hidden="true" />
                        </button>
                    </div>

                    <!-- Body -->
                    <div
                        class="flex-1 space-y-5 overflow-y-auto bg-white p-5 text-left dark:bg-zinc-900 sm:p-6"
                    >
                        <!-- Variant 1: Officer Detail (Puser / Pusat) -->
                        <template v-if="activeOrgDetail.kind === 'officer'">
                            <div
                                class="flex flex-col items-center gap-4 rounded-2xl border border-zinc-200 bg-[#F8FAF7] p-4 text-center dark:border-zinc-800 dark:bg-zinc-800/50 sm:flex-row sm:items-start sm:text-left"
                            >
                                <div
                                    class="relative h-28 w-28 flex-shrink-0 overflow-hidden rounded-2xl border border-dashed border-[#1B4D20]/40 bg-white dark:border-[#F5B800]/40 dark:bg-zinc-900 sm:h-32 sm:w-32"
                                >
                                    <img
                                        v-if="activeOrgDetail.officer.photo"
                                        :src="activeOrgDetail.officer.photo"
                                        :alt="`${activeOrgDetail.officer.role} - ${activeOrgDetail.officer.name}`"
                                        width="128"
                                        height="128"
                                        class="h-full w-full object-cover object-top"
                                    />
                                    <div
                                        v-else
                                        class="flex h-full w-full flex-col items-center justify-center gap-1 text-[#1B4D20] dark:text-[#F5B800]"
                                        aria-hidden="true"
                                    >
                                        <svg
                                            class="h-10 w-10 opacity-85"
                                            fill="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                            />
                                        </svg>
                                        <span
                                            class="text-[10px] font-semibold uppercase tracking-wider"
                                        >
                                            Foto
                                        </span>
                                    </div>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p
                                        class="text-xs font-extrabold uppercase tracking-wide text-[#1B4D20] dark:text-[#F5B800]"
                                    >
                                        {{ activeOrgDetail.officer.role }}
                                    </p>
                                    <h4
                                        class="mt-1 text-lg font-extrabold leading-snug text-zinc-950 dark:text-white"
                                    >
                                        {{ activeOrgDetail.officer.name }}
                                    </h4>

                                    <div
                                        class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start"
                                    >
                                        <span
                                            v-if="
                                                activeOrgDetail.officer.period
                                            "
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-2.5 py-1 text-xs font-bold tabular-nums text-[#7D4E10] dark:border-zinc-700 dark:bg-zinc-900 dark:text-[#F5B800]"
                                        >
                                            <Calendar
                                                class="h-3.5 w-3.5"
                                                aria-hidden="true"
                                            />
                                            <span>{{
                                                activeOrgDetail.officer.period
                                            }}</span>
                                        </span>
                                        <span
                                            v-if="
                                                activeOrgDetail.officer.origin
                                            "
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                        >
                                            <MapPin
                                                class="h-3.5 w-3.5 text-[#1B4D20] dark:text-emerald-300"
                                                aria-hidden="true"
                                            />
                                            <span>{{
                                                activeOrgDetail.officer.origin
                                            }}</span>
                                        </span>
                                        <span
                                            v-if="
                                                activeOrgDetail.officer.contact
                                            "
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-700 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                        >
                                            <Mail
                                                class="h-3.5 w-3.5 text-[#1B4D20] dark:text-emerald-300"
                                                aria-hidden="true"
                                            />
                                            <span>{{
                                                activeOrgDetail.officer.contact
                                            }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div v-if="activeOrgDetail.officer.detailBio">
                                    <h5
                                        class="text-xs font-extrabold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                    >
                                        Profil &amp; Biografi Lengkap
                                    </h5>
                                    <p
                                        class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-zinc-700 dark:text-zinc-200"
                                    >
                                        {{ activeOrgDetail.officer.detailBio }}
                                    </p>
                                </div>
                                <div v-else-if="activeOrgDetail.officer.bio">
                                    <h5
                                        class="text-xs font-extrabold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                    >
                                        Profil Pengurus
                                    </h5>
                                    <p
                                        class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-zinc-700 dark:text-zinc-200"
                                    >
                                        {{ activeOrgDetail.officer.bio }}
                                    </p>
                                </div>

                                <div
                                    v-if="activeOrgDetail.officer.duties"
                                    class="rounded-2xl border border-zinc-200 bg-[#F8FAF7] p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                                >
                                    <div class="flex items-center gap-2">
                                        <ShieldCheck
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                            aria-hidden="true"
                                        />
                                        <h5
                                            class="text-xs font-extrabold uppercase tracking-wider text-zinc-950 dark:text-white"
                                        >
                                            Tugas &amp; Wewenang Pokok
                                        </h5>
                                    </div>
                                    <p
                                        class="mt-2 whitespace-pre-line text-xs leading-relaxed text-zinc-700 dark:text-zinc-200 sm:text-sm"
                                    >
                                        {{ activeOrgDetail.officer.duties }}
                                    </p>
                                </div>
                            </div>
                        </template>

                        <!-- Variant 2: AD Pasal 9 Item Detail (Di Tingkat Pusat / Korwil) -->
                        <template v-if="activeOrgDetail.kind === 'article'">
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div
                                    class="rounded-2xl border border-zinc-200 bg-[#F8FAF7] p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                                >
                                    <p
                                        class="text-[11px] font-extrabold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                    >
                                        Ketetapan AD Pasal 9
                                    </p>
                                    <p
                                        class="mt-1 text-xs font-medium leading-relaxed text-zinc-700 dark:text-zinc-200 sm:text-sm"
                                    >
                                        {{
                                            activeOrgDetail.article.note || '-'
                                        }}
                                    </p>
                                </div>
                                <div
                                    class="rounded-2xl border border-zinc-200 bg-[#F8FAF7] p-4 dark:border-zinc-800 dark:bg-zinc-800/40"
                                >
                                    <p
                                        class="text-[11px] font-extrabold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                    >
                                        Ketentuan / Masa Bakti
                                    </p>
                                    <p
                                        class="mt-1 text-xs font-medium leading-relaxed text-zinc-700 dark:text-zinc-200 sm:text-sm"
                                    >
                                        {{
                                            activeOrgDetail.article.term ||
                                            'Mengikuti periode kepengurusan AD/ART K.W.S.'
                                        }}
                                    </p>
                                </div>
                            </div>

                            <div
                                v-if="
                                    activeOrgDetail.article.holder ||
                                    getOrgArticlePhoto(activeOrgDetail.article)
                                "
                                class="flex items-center gap-3.5 rounded-2xl border border-[#7D4E10]/20 bg-[#FEF9EC] px-4 py-3.5 dark:border-[#F5B800]/25 dark:bg-[#F5B800]/10"
                            >
                                <div
                                    class="relative flex h-14 w-14 flex-shrink-0 items-center justify-center overflow-hidden rounded-xl border border-dashed border-[#7D4E10]/35 bg-white text-[#7D4E10] dark:border-[#F5B800]/40 dark:bg-zinc-900 dark:text-[#F5B800]"
                                >
                                    <img
                                        v-if="
                                            getOrgArticlePhoto(
                                                activeOrgDetail.article,
                                            )
                                        "
                                        :src="
                                            getOrgArticlePhoto(
                                                activeOrgDetail.article,
                                            )
                                        "
                                        :alt="`${activeOrgDetail.article.role}${activeOrgDetail.article.holder ? ` - ${activeOrgDetail.article.holder}` : ''}`"
                                        width="56"
                                        height="56"
                                        class="h-full w-full object-cover object-top"
                                    />
                                    <div
                                        v-else
                                        class="flex h-full w-full flex-col items-center justify-center gap-0.5"
                                        aria-hidden="true"
                                    >
                                        <svg
                                            class="h-5 w-5 opacity-85"
                                            fill="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                            />
                                        </svg>
                                        <span
                                            class="text-[8px] font-semibold uppercase tracking-wider"
                                        >
                                            Foto
                                        </span>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p
                                        class="text-[11px] font-extrabold uppercase tracking-wider text-[#7D4E10] dark:text-[#F5B800]"
                                    >
                                        Pejabat / Penanggung Jawab Utama
                                    </p>
                                    <p
                                        class="mt-1 text-sm font-bold text-[#7D4E10] dark:text-[#F5B800]"
                                    >
                                        {{
                                            activeOrgDetail.article.holder ||
                                            activeOrgDetail.article.role
                                        }}
                                    </p>
                                </div>
                            </div>

                            <div
                                v-if="activeOrgDetail.article.authority"
                                class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900/60"
                            >
                                <div class="flex items-center gap-2">
                                    <Landmark
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        aria-hidden="true"
                                    />
                                    <h5
                                        class="text-xs font-extrabold uppercase tracking-wider text-zinc-950 dark:text-white"
                                    >
                                        Uraian Tugas &amp; Wewenang
                                    </h5>
                                </div>
                                <p
                                    class="mt-2 whitespace-pre-line text-xs leading-relaxed text-zinc-700 dark:text-zinc-200 sm:text-sm"
                                >
                                    {{ activeOrgDetail.article.authority }}
                                </p>
                            </div>

                            <div class="space-y-3">
                                <div
                                    class="flex items-center justify-between gap-2"
                                >
                                    <div class="flex items-center gap-2">
                                        <Users
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                            aria-hidden="true"
                                        />
                                        <h5
                                            class="text-xs font-extrabold uppercase tracking-wider text-zinc-950 dark:text-white"
                                        >
                                            Daftar Personil Pengisi
                                        </h5>
                                    </div>
                                    <span
                                        class="rounded-full bg-[#EEF3EE] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]"
                                    >
                                        {{
                                            activeOrgDetail.article.members
                                                ?.length || 0
                                        }}
                                        Orang
                                    </span>
                                </div>

                                <div
                                    v-if="
                                        activeOrgDetail.article.members &&
                                        activeOrgDetail.article.members.length >
                                            0
                                    "
                                    class="grid gap-3 sm:grid-cols-2"
                                >
                                    <div
                                        v-for="(member, mIdx) in activeOrgDetail
                                            .article.members"
                                        :key="`detail-member-${mIdx}`"
                                        class="flex flex-col gap-2.5 rounded-2xl border border-zinc-200 bg-[#F8FAF7] p-3.5 dark:border-zinc-800 dark:bg-zinc-800/40"
                                    >
                                        <div class="flex items-start gap-3">
                                            <div
                                                class="flex h-12 w-12 flex-shrink-0 items-center justify-center overflow-hidden rounded-xl border border-dashed border-zinc-300 bg-white dark:border-zinc-700 dark:bg-zinc-900"
                                            >
                                                <img
                                                    v-if="member.photo"
                                                    :src="member.photo"
                                                    :alt="member.name"
                                                    width="48"
                                                    height="48"
                                                    class="h-full w-full object-cover object-top"
                                                />
                                                <svg
                                                    v-else
                                                    class="h-6 w-6 text-zinc-500 dark:text-zinc-400"
                                                    fill="currentColor"
                                                    viewBox="0 0 24 24"
                                                    aria-hidden="true"
                                                >
                                                    <path
                                                        d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                                    />
                                                </svg>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p
                                                    v-if="member.role"
                                                    class="text-[11px] font-bold uppercase tracking-wide text-[#1B4D20] dark:text-emerald-300"
                                                >
                                                    {{ member.role }}
                                                </p>
                                                <p
                                                    class="text-sm font-extrabold leading-snug text-zinc-950 dark:text-white"
                                                >
                                                    {{ member.name }}
                                                </p>
                                                <p
                                                    v-if="member.period"
                                                    class="mt-0.5 text-xs font-semibold tabular-nums text-[#7D4E10] dark:text-[#F5B800]"
                                                >
                                                    {{ member.period }}
                                                </p>
                                            </div>
                                        </div>
                                        <p
                                            v-if="member.bio"
                                            class="text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                                        >
                                            {{ member.bio }}
                                        </p>
                                        <div
                                            v-if="
                                                member.origin || member.contact
                                            "
                                            class="flex flex-wrap gap-2 border-t border-zinc-200/70 pt-2 text-[11px] text-zinc-600 dark:border-zinc-700/70 dark:text-zinc-300"
                                        >
                                            <span
                                                v-if="member.origin"
                                                class="inline-flex items-center gap-1"
                                            >
                                                <MapPin
                                                    class="h-3 w-3 text-[#1B4D20] dark:text-emerald-300"
                                                    aria-hidden="true"
                                                />
                                                {{ member.origin }}
                                            </span>
                                            <span
                                                v-if="member.contact"
                                                class="inline-flex items-center gap-1"
                                            >
                                                <Mail
                                                    class="h-3 w-3 text-[#1B4D20] dark:text-emerald-300"
                                                    aria-hidden="true"
                                                />
                                                {{ member.contact }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    v-else
                                    class="rounded-xl border border-dashed border-zinc-300 bg-[#F8FAF7] p-4 text-xs leading-relaxed text-zinc-600 dark:border-zinc-700 dark:bg-zinc-800/40 dark:text-zinc-300"
                                >
                                    Daftar personil rinci beserta foto untuk
                                    unit ini belum ditambahkan melalui panel
                                    Superadmin CMS.
                                </div>
                            </div>
                        </template>

                        <!-- Variant 3: Provision Item Detail -->
                        <template v-if="activeOrgDetail.kind === 'provision'">
                            <div
                                class="rounded-2xl border border-[#1B4D20]/25 bg-[#EEF3EE]/70 p-4 text-sm font-semibold leading-relaxed text-zinc-900 dark:border-[#F5B800]/30 dark:bg-[#123616]/40 dark:text-zinc-100"
                            >
                                {{ activeOrgDetail.provision.text }}
                            </div>

                            <div
                                v-if="activeOrgDetail.provision.detail"
                                class="rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900/60"
                            >
                                <div class="flex items-center gap-2">
                                    <BookOpen
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        aria-hidden="true"
                                    />
                                    <h5
                                        class="text-xs font-extrabold uppercase tracking-wider text-zinc-950 dark:text-white"
                                    >
                                        Penjelasan Pelaksanaan
                                    </h5>
                                </div>
                                <p
                                    class="mt-2 whitespace-pre-line text-xs leading-relaxed text-zinc-700 dark:text-zinc-200 sm:text-sm"
                                >
                                    {{ activeOrgDetail.provision.detail }}
                                </p>
                            </div>
                        </template>

                        <div
                            v-if="isCustomizerMode"
                            class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-900 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-200"
                        >
                            Mode Pengembang CMS: ubah profil, foto, dan daftar
                            personil pop-up ini dari panel kiri pada bagian
                            <strong>Struktur Kepengurusan (AD Pasal 9)</strong>.
                        </div>
                    </div>

                    <!-- Footer Navigation -->
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-200 bg-[#F8FAF7] px-5 py-3.5 dark:border-zinc-800 dark:bg-zinc-900/95 sm:px-6"
                    >
                        <div
                            v-if="activeOrgDetail.totalCount > 1"
                            class="flex items-center gap-2"
                        >
                            <button
                                type="button"
                                class="inline-flex min-h-[40px] cursor-pointer items-center gap-1 rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold text-zinc-800 transition hover:border-[#1B4D20] hover:text-[#1B4D20] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:border-[#F5B800] dark:hover:text-[#F5B800]"
                                @click="navigateOrgDetail(-1)"
                            >
                                <ChevronLeft
                                    class="h-3.5 w-3.5"
                                    aria-hidden="true"
                                />
                                <span>Sebelumnya</span>
                            </button>
                            <span
                                class="px-1 text-xs font-bold tabular-nums text-zinc-600 dark:text-zinc-300"
                            >
                                {{ activeOrgDetail.currentIndex + 1 }} /
                                {{ activeOrgDetail.totalCount }}
                            </span>
                            <button
                                type="button"
                                class="inline-flex min-h-[40px] cursor-pointer items-center gap-1 rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold text-zinc-800 transition hover:border-[#1B4D20] hover:text-[#1B4D20] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:border-[#F5B800] dark:hover:text-[#F5B800]"
                                @click="navigateOrgDetail(1)"
                            >
                                <span>Berikutnya</span>
                                <ChevronRight
                                    class="h-3.5 w-3.5"
                                    aria-hidden="true"
                                />
                            </button>
                        </div>
                        <div v-else></div>

                        <button
                            type="button"
                            class="inline-flex min-h-[40px] cursor-pointer items-center gap-1.5 rounded-xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#123616] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D20] dark:bg-[#F5B800] dark:text-[#123616] dark:hover:bg-[#e5ab00] dark:focus-visible:ring-[#F5B800]"
                            @click="closeOrgDetail"
                        >
                            <span>Tutup</span>
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </PublicLayout>
</template>

<style scoped>
@keyframes kwsHallOfFameMarquee {
    0% {
        transform: translate3d(0, 0, 0);
    }
    100% {
        transform: translate3d(-50%, 0, 0);
    }
}

.hof-marquee-viewport {
    -webkit-mask-image: linear-gradient(
        to right,
        transparent 0,
        #000 20px,
        #000 calc(100% - 20px),
        transparent 100%
    );
    mask-image: linear-gradient(
        to right,
        transparent 0,
        #000 20px,
        #000 calc(100% - 20px),
        transparent 100%
    );
}

.hof-marquee-track {
    animation: kwsHallOfFameMarquee 36s linear infinite;
    will-change: transform;
}

.hof-marquee-track.is-paused,
.group\/hof:hover .hof-marquee-track,
.group\/hof:active .hof-marquee-track,
.group\/hof:focus-within .hof-marquee-track {
    animation-play-state: paused;
}

@media (prefers-reduced-motion: reduce) {
    .hof-marquee-viewport {
        -webkit-mask-image: none;
        mask-image: none;
        overflow-x: auto;
    }

    .hof-marquee-track {
        animation: none;
    }
}
</style>
