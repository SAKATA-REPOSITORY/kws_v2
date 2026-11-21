<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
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
    Flag,
    Flame,
    Gem,
    GripVertical,
    HeartHandshake,
    HelpCircle,
    History,
    Landmark,
    Library,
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
import { computed, nextTick, onMounted, onUnmounted, ref } from 'vue';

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

    if (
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

function onQuickFieldChange(key: string, value: string) {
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
                <!-- Section 1: Hakikat & Peran Luhur KWS -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <!-- Hakikat Header Block (Diedit tersendiri: Edit Hakikat) -->
                    <div
                        class="relative rounded-2xl p-4 transition-all"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('about_hakikat')
                                : null
                        "
                    >
                        <!-- Customizer Edit Badge: Edit Hakikat -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('about_hakikat')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Hakikat</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-28' : ''"
                        >
                            {{
                                getSetting(
                                    'about_principles_title',
                                    'Hakikat & Makna Keberadaan Paguyuban KWS',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                        >
                            {{
                                getSetting(
                                    'about_principles_desc',
                                    'Dalam kebudayaan masyarakat Sunda, mengenal asal-usul keluarga dan merawat hubungan kekerabatan adalah sebuah kewajiban moral yang sangat mendasar. Ungkapan klasik "Kudu nyaho ka indung bapa, nini aki, buyut, bao, jangga wareng, udeg-udeg, gantung siwur" menjadi ruh di balik berdirinya KWS.',
                                )
                            }}
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4">
                        <div
                            v-for="(p, idx) in keyPrinciples"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl p-3.5 shadow-sm transition-all duration-300 xs:p-4 sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-200 bg-white hover:border-[#1B4D20]/50 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-800/50',
                                draggedCardType === 'principle' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'principle' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="
                                onCardDragStart($event, 'principle', idx)
                            "
                            @dragover.prevent="
                                onCardDragOver($event, 'principle', idx)
                            "
                            @dragleave="
                                onCardDragLeave($event, 'principle', idx)
                            "
                            @drop="onCardDrop($event, 'principle', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('about_principle_' + idx)
                                    : null
                            "
                        >
                            <!-- Watermark Number in Corner -->
                            <span
                                class="pointer-events-none absolute -right-1 -top-2 select-none text-5xl font-black text-zinc-100/80 transition-all duration-300 group-hover:text-emerald-50 dark:text-zinc-800/25 dark:group-hover:text-zinc-700/30 sm:-right-2 sm:-top-4 sm:text-7xl"
                                aria-hidden="true"
                            >
                                0{{ idx + 1 }}
                            </span>

                            <div class="relative z-10">
                                <div
                                    class="flex items-center justify-between gap-1.5 sm:gap-2"
                                >
                                    <div
                                        class="flex items-center gap-1.5 sm:gap-2"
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
                                                    movePrinciple(idx, 'prev')
                                                "
                                            >
                                                <ChevronLeft class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    idx ===
                                                    keyPrinciples.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sesudah"
                                                @click.stop="
                                                    movePrinciple(idx, 'next')
                                                "
                                            >
                                                <ChevronRight class="h-3 w-3" />
                                            </button>
                                        </div>

                                        <div
                                            class="flex h-8 w-8 items-center justify-center rounded-xl border border-[#F5B800]/40 bg-[#1B4D20] text-xs font-black tracking-wide text-[#F5B800] shadow-sm transition duration-300 group-hover:scale-105 group-hover:border-[#F5B800] dark:border-[#1B4D20]/50 dark:bg-[#F5B800] dark:text-[#1B4D20] sm:h-10 sm:w-10 sm:text-sm"
                                        >
                                            0{{ idx + 1 }}
                                        </div>
                                    </div>

                                    <div
                                        class="flex items-center gap-1 sm:gap-1.5"
                                    >
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            class="shadow-xs inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[9px] font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] sm:px-2.5 sm:text-[10px]"
                                            :title="'Edit Prinsip ' + (idx + 1)"
                                            @click.stop="
                                                openQuickEdit(
                                                    'about_principle_' + idx,
                                                )
                                            "
                                        >
                                            <Pencil class="h-2.5 w-2.5" />
                                            <span>Edit 0{{ idx + 1 }}</span>
                                        </button>
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            :disabled="
                                                keyPrinciples.length <= 1
                                            "
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-50 text-rose-600 transition hover:bg-rose-100 hover:text-rose-700 disabled:cursor-not-allowed disabled:opacity-30 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/60"
                                            title="Hapus kartu prinsip ini"
                                            @click.stop="deletePrinciple(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                        <span
                                            class="rounded-full border border-zinc-200/80 bg-zinc-50 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-zinc-400 sm:px-2.5 sm:text-[10px]"
                                        >
                                            0{{ idx + 1 }} /
                                            {{
                                                keyPrinciples.length < 10
                                                    ? '0' + keyPrinciples.length
                                                    : keyPrinciples.length
                                            }}
                                        </span>
                                    </div>
                                </div>

                                <h3
                                    class="mt-2 text-xs font-bold leading-snug text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] xs:text-sm sm:mt-4 sm:text-base"
                                >
                                    {{ p.title }}
                                </h3>
                                <!-- Mobile Shortened Description (Ringkas & Padat) -->
                                <p
                                    class="mt-1.5 line-clamp-4 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400 sm:hidden"
                                    :title="p.desc"
                                >
                                    {{ getShortDesc(p.desc, idx) }}
                                </p>
                                <!-- Desktop Full Description -->
                                <p
                                    class="mt-2 hidden text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:block sm:text-sm sm:leading-relaxed"
                                >
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>

                        <!-- Tambah Prinsip Baru Button in Customizer Mode -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="group flex min-h-[160px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#1B4D20]/40 bg-emerald-50/20 p-5 text-center transition hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-[#52c25e]/40 dark:bg-emerald-950/20 dark:hover:bg-emerald-950/40"
                            @click.stop="addNewPrinciple"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] transition group-hover:scale-110 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Plus class="h-5 w-5" />
                            </div>
                            <span
                                class="mt-2 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                + Tambah Prinsip Baru
                            </span>
                            <span
                                class="mt-0.5 text-[10px] text-zinc-500 dark:text-zinc-400"
                            >
                                Tambah pilar penjagaan marwah KWS
                            </span>
                        </button>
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

                <!-- Section 3: Situs Makam Leluhur & Cagar Budaya (Kabuyutan) -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <!-- Header Situs & Kabuyutan (Editable Judul & Pengantar) -->
                    <div
                        class="relative rounded-2xl transition-all duration-300"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('about_sites_header')
                                : null
                        "
                    >
                        <!-- Customizer Edit Badge for Header only -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('about_sites_header')"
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
                                    'about_sites_title',
                                    'Situs Cagar Budaya & Makam Leluhur (Kabuyutan Kasukapuraan)',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                        >
                            {{
                                getSetting(
                                    'about_sites_desc',
                                    'Kumpulan Wargi Sukapura secara aktif merawat, menginventarisasi, dan melakukan ziarah rutin ke kompleks pemakaman para leluhur dalem serta monumen bersejarah yang tersebar di wilayah Tasikmalaya:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Heritage Sites Grid (Cards editable per card) -->
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div
                            v-for="(site, idx) in heritageSites"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl p-5 shadow-sm transition-all duration-300 sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-200 bg-gradient-to-b from-[#F8FAF7] to-white hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:from-zinc-800/40 dark:to-zinc-800/10',
                                draggedCardType === 'site' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'site' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="onCardDragStart($event, 'site', idx)"
                            @dragover.prevent="
                                onCardDragOver($event, 'site', idx)
                            "
                            @dragleave="onCardDragLeave($event, 'site', idx)"
                            @drop="onCardDrop($event, 'site', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('about_site_' + idx)
                                    : null
                            "
                        >
                            <div>
                                <div
                                    class="flex items-center justify-between gap-2"
                                >
                                    <div class="flex items-center gap-2">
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
                                                    moveSite(idx, 'prev')
                                                "
                                            >
                                                <ChevronLeft class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    idx ===
                                                    heritageSites.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sesudah"
                                                @click.stop="
                                                    moveSite(idx, 'next')
                                                "
                                            >
                                                <ChevronRight class="h-3 w-3" />
                                            </button>
                                        </div>

                                        <div
                                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800] dark:bg-[#1B4D20]/80"
                                        >
                                            <component
                                                :is="site.icon"
                                                class="h-4 w-4"
                                            />
                                        </div>
                                        <div>
                                            <h3
                                                class="text-sm font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                                            >
                                                {{ site.name }}
                                            </h3>
                                            <div
                                                class="text-[11px] font-semibold text-[#A36B24] dark:text-[#F5B800]"
                                            >
                                                {{ site.title }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            class="shadow-xs inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            :title="'Edit Situs ' + (idx + 1)"
                                            @click.stop="
                                                openQuickEdit(
                                                    'about_site_' + idx,
                                                )
                                            "
                                        >
                                            <Pencil class="h-2.5 w-2.5" />
                                            <span>Edit #{{ idx + 1 }}</span>
                                        </button>
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            :disabled="
                                                heritageSites.length <= 1
                                            "
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-50 text-rose-600 transition hover:bg-rose-100 hover:text-rose-700 disabled:cursor-not-allowed disabled:opacity-30 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/60"
                                            title="Hapus situs cagar budaya ini"
                                            @click.stop="deleteSite(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <p
                                    class="mt-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ site.desc }}
                                </p>
                            </div>

                            <div
                                class="mt-4 flex items-center gap-1.5 border-t border-zinc-100 pt-3 text-[11px] font-medium text-zinc-500 dark:border-zinc-800/80 dark:text-zinc-400"
                            >
                                <MapPin
                                    class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                />
                                <span>{{ site.location }}</span>
                            </div>
                        </div>

                        <!-- Tambah Situs Baru Button in Customizer Mode -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="group flex min-h-[160px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#1B4D20]/40 bg-emerald-50/20 p-5 text-center transition hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-[#52c25e]/40 dark:bg-emerald-950/20 dark:hover:bg-emerald-950/40"
                            @click.stop="addNewSite"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] transition group-hover:scale-110 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Plus class="h-5 w-5" />
                            </div>
                            <span
                                class="mt-2 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                + Tambah Situs Baru
                            </span>
                            <span
                                class="mt-0.5 text-[10px] text-zinc-500 dark:text-zinc-400"
                            >
                                Tambah data cagar budaya atau makam karuhun
                            </span>
                        </button>
                    </div>
                </section>

                <!-- Section 4: Visi & Misi Paguyuban -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div class="grid gap-8 lg:grid-cols-12">
                        <!-- Kolom Kiri: Visi & Komitmen -->
                        <div
                            class="flex flex-col justify-between lg:col-span-5"
                        >
                            <div>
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
                                        @click.stop="
                                            openQuickEdit('about_visi')
                                        "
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
                                    <blockquote
                                        class="mt-4 rounded-2xl border-l-4 border-[#1B4D20] bg-emerald-50/60 p-5 text-xs font-medium italic leading-relaxed text-zinc-800 dark:border-[#F5B800] dark:bg-zinc-800/80 dark:text-zinc-200 sm:text-sm"
                                    >
                                        "{{
                                            getSetting(
                                                'about_visi_quote',
                                                'Terwujudnya ikatan kekeluargaan Wargi Sukapura yang rukun, guyub, berakar kokoh pada keluhuran budi pekerti leluhur, serta adaptif dan berdaya guna dalam kemajuan peradaban bangsa.',
                                            )
                                        }}"
                                    </blockquote>
                                </div>

                                <!-- Kartu Komitmen Otentisitas Nasab (Editable per Card) -->
                                <div
                                    class="relative mt-6 rounded-2xl p-4 transition-all duration-300"
                                    :class="
                                        isCustomizerMode
                                            ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                            : 'border border-zinc-100 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-800/40'
                                    "
                                    @click="
                                        isCustomizerMode
                                            ? openQuickEdit(
                                                  'about_visi_commitment',
                                              )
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
                                            openQuickEdit(
                                                'about_visi_commitment',
                                            )
                                        "
                                    >
                                        <Pencil class="h-2.5 w-2.5" />
                                        <span>Edit Komitmen</span>
                                    </button>

                                    <div
                                        class="flex items-center gap-2 text-xs font-bold text-zinc-900 dark:text-white"
                                        :class="isCustomizerMode ? 'pr-28' : ''"
                                    >
                                        <ShieldCheck
                                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                        />
                                        <span>{{
                                            getSetting(
                                                'about_visi_commitment_title',
                                                'Komitmen Otentisitas Nasab',
                                            )
                                        }}</span>
                                    </div>
                                    <p
                                        class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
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
                        </div>

                        <!-- Kolom Kanan: Judul Misi & 5 Kartu Misi -->
                        <div class="lg:col-span-7">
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

                            <!-- List Misi (Editable per Card) -->
                            <ul
                                class="mt-4 space-y-3 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                            >
                                <li
                                    v-for="(m, idx) in misiList"
                                    :key="idx"
                                    :draggable="isCustomizerMode"
                                    class="group relative flex items-start justify-between gap-3 rounded-2xl transition-all duration-300"
                                    :class="[
                                        isCustomizerMode
                                            ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 p-3.5 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                            : 'p-1',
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
                                        class="flex min-w-0 flex-1 items-start gap-2.5"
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
                                            class="mt-0.5 flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-[10px] font-bold text-[#F5B800]"
                                        >
                                            {{ idx + 1 }}
                                        </span>
                                        <span class="leading-relaxed">
                                            <strong
                                                class="text-zinc-900 dark:text-white"
                                            >
                                                {{ m.title }}
                                            </strong>
                                            <span> {{ m.desc }}</span>
                                        </span>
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
                            </ul>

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

                <!-- Section 5: Falsafah Luhur Kasukapuraan -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <!-- Header Section 5 (Editable header only) -->
                    <div
                        class="relative rounded-2xl transition-all duration-300"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('about_falsafah_header')
                                : null
                        "
                    >
                        <!-- Customizer Edit Badge for Header only -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('about_falsafah_header')"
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
                                    'about_falsafah_title',
                                    'Falsafah Luhur & Ajaran Kasukapuraan',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                        >
                            {{
                                getSetting(
                                    'about_falsafah_desc',
                                    'Nilai-nilai luhur budaya Sunda yang senantiasa menjadi pedoman tata perilaku seluruh wargi Sukapura dalam kehidupan bermasyarakat, berbangsa, dan beragama:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Philosophies Grid (Cards editable per card) -->
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div
                            v-for="(p, pIdx) in philosophies"
                            :key="pIdx"
                            :draggable="isCustomizerMode"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl p-5 shadow-sm transition-all duration-300 sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-200 bg-gradient-to-b from-[#F8FAF7] to-white hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:from-zinc-800/40 dark:to-zinc-800/10',
                                draggedCardType === 'philosophy' &&
                                draggedCardIdx === pIdx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'philosophy' &&
                                dropTargetCardIdx === pIdx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="
                                onCardDragStart($event, 'philosophy', pIdx)
                            "
                            @dragover.prevent="
                                onCardDragOver($event, 'philosophy', pIdx)
                            "
                            @dragleave="
                                onCardDragLeave($event, 'philosophy', pIdx)
                            "
                            @drop="onCardDrop($event, 'philosophy', pIdx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('about_falsafah_' + pIdx)
                                    : null
                            "
                        >
                            <div>
                                <div
                                    class="flex items-center justify-between gap-2"
                                >
                                    <div class="flex items-center gap-2">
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
                                                :disabled="pIdx === 0"
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sebelum"
                                                @click.stop="
                                                    movePhilosophy(pIdx, 'prev')
                                                "
                                            >
                                                <ChevronLeft class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    pIdx ===
                                                    philosophies.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sesudah"
                                                @click.stop="
                                                    movePhilosophy(pIdx, 'next')
                                                "
                                            >
                                                <ChevronRight class="h-3 w-3" />
                                            </button>
                                        </div>

                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800] dark:bg-[#1B4D20]/80"
                                        >
                                            <component
                                                :is="p.icon"
                                                class="h-5 w-5"
                                            />
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            class="shadow-xs inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            :title="
                                                'Edit Falsafah ' + (pIdx + 1)
                                            "
                                            @click.stop="
                                                openQuickEdit(
                                                    'about_falsafah_' + pIdx,
                                                )
                                            "
                                        >
                                            <Pencil class="h-2.5 w-2.5" />
                                            <span>Edit #{{ pIdx + 1 }}</span>
                                        </button>
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            :disabled="philosophies.length <= 1"
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-50 text-rose-600 transition hover:bg-rose-100 hover:text-rose-700 disabled:cursor-not-allowed disabled:opacity-30 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/60"
                                            title="Hapus falsafah ini"
                                            @click.stop="deletePhilosophy(pIdx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <h3
                                    class="mt-4 text-base font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                                >
                                    {{ p.title }}
                                </h3>
                                <div
                                    class="text-[11px] font-semibold text-[#A36B24] dark:text-[#F5B800]"
                                >
                                    {{ p.tagline }}
                                </div>
                                <p
                                    class="mt-2.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                                >
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>

                        <!-- Tambah Falsafah Baru Button in Customizer Mode -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="group flex min-h-[160px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#1B4D20]/40 bg-emerald-50/20 p-5 text-center transition hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-[#52c25e]/40 dark:bg-emerald-950/20 dark:hover:bg-emerald-950/40 sm:p-6"
                            @click.stop="addNewPhilosophy"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] transition group-hover:scale-110 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Plus class="h-5 w-5" />
                            </div>
                            <span
                                class="mt-2 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                + Tambah Falsafah Baru
                            </span>
                            <span
                                class="mt-0.5 text-[10px] text-zinc-500 dark:text-zinc-400"
                            >
                                Tambah butir falsafah & nilai luhur kasukapuraan
                            </span>
                        </button>
                    </div>
                </section>

                <!-- Section 6: Pilar Program Kerja Paguyuban -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <!-- Header Section 6 (Editable header only) -->
                    <div
                        class="relative rounded-2xl transition-all duration-300"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('about_programs_header')
                                : null
                        "
                    >
                        <!-- Customizer Edit Badge for Header only -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('about_programs_header')"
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
                                    'about_programs_title',
                                    'Program Kerja & Agenda Rutin Paguyuban',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                        >
                            {{
                                getSetting(
                                    'about_programs_desc',
                                    'Untuk merealisasikan amanah para leluhur, Kumpulan Wargi Sukapura secara konsisten menjalankan berbagai agenda kegiatan nyata di bidang sosial, keagamaan, dan kebudayaan:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Programs Grid (Cards editable per card) -->
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="(prog, pIdx) in programs"
                            :key="pIdx"
                            :draggable="isCustomizerMode"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl p-5 shadow-sm transition-all duration-300"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-200 bg-zinc-50/70 hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-800/50',
                                draggedCardType === 'program' &&
                                draggedCardIdx === pIdx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'program' &&
                                dropTargetCardIdx === pIdx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="
                                onCardDragStart($event, 'program', pIdx)
                            "
                            @dragover.prevent="
                                onCardDragOver($event, 'program', pIdx)
                            "
                            @dragleave="
                                onCardDragLeave($event, 'program', pIdx)
                            "
                            @drop="onCardDrop($event, 'program', pIdx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('about_program_' + pIdx)
                                    : null
                            "
                        >
                            <div>
                                <div
                                    class="flex items-center justify-between gap-1.5"
                                >
                                    <div class="flex items-center gap-1.5">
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
                                                :disabled="pIdx === 0"
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sebelum"
                                                @click.stop="
                                                    moveProgram(pIdx, 'prev')
                                                "
                                            >
                                                <ChevronLeft class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    pIdx === programs.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sesudah"
                                                @click.stop="
                                                    moveProgram(pIdx, 'next')
                                                "
                                            >
                                                <ChevronRight class="h-3 w-3" />
                                            </button>
                                        </div>

                                        <div
                                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                        >
                                            <component
                                                :is="prog.icon"
                                                class="h-4 w-4"
                                            />
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            class="shadow-xs inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                            :title="
                                                'Edit Program ' + (pIdx + 1)
                                            "
                                            @click.stop="
                                                openQuickEdit(
                                                    'about_program_' + pIdx,
                                                )
                                            "
                                        >
                                            <Pencil class="h-2.5 w-2.5" />
                                            <span>Edit #{{ pIdx + 1 }}</span>
                                        </button>
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            :disabled="programs.length <= 1"
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-50 text-rose-600 transition hover:bg-rose-100 hover:text-rose-700 disabled:cursor-not-allowed disabled:opacity-30 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/60"
                                            title="Hapus program kerja ini"
                                            @click.stop="deleteProgram(pIdx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <h3
                                    class="mt-3 text-sm font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                                >
                                    {{ prog.title }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ prog.desc }}
                                </p>
                            </div>
                        </div>

                        <!-- Tambah Program Baru Button in Customizer Mode -->
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="group flex min-h-[160px] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#1B4D20]/40 bg-emerald-50/20 p-5 text-center transition hover:border-[#1B4D20] hover:bg-emerald-50/40 dark:border-[#52c25e]/40 dark:bg-emerald-950/20 dark:hover:bg-emerald-950/40"
                            @click.stop="addNewProgram"
                        >
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] transition group-hover:scale-110 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <Plus class="h-5 w-5" />
                            </div>
                            <span
                                class="mt-2 text-xs font-bold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                + Tambah Program Baru
                            </span>
                            <span
                                class="mt-0.5 text-[10px] text-zinc-500 dark:text-zinc-400"
                            >
                                Tambah agenda atau kegiatan nyata paguyuban
                            </span>
                        </button>
                    </div>
                </section>

                <!-- Section 7: Pusat Paguyuban Tunggal Sukapura -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div class="grid gap-6 lg:grid-cols-12 lg:items-stretch">
                        <!-- Kolom Kiri: Info Sekretariat Pusat (Editable) -->
                        <div
                            class="relative flex h-full flex-col justify-between rounded-2xl transition-all duration-300 lg:col-span-8"
                            :class="
                                isCustomizerMode
                                    ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-5 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20 sm:p-7'
                                    : 'p-1'
                            "
                            @click="
                                isCustomizerMode
                                    ? openQuickEdit('about_center_info')
                                    : null
                            "
                        >
                            <!-- Customizer Edit Badge for Info -->
                            <button
                                v-if="isCustomizerMode"
                                type="button"
                                class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                @click.stop="openQuickEdit('about_center_info')"
                            >
                                <Pencil class="h-3 w-3" />
                                <span>Edit Info Sekretariat</span>
                            </button>

                            <div>
                                <h2
                                    class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                                    :class="isCustomizerMode ? 'pr-36' : ''"
                                >
                                    {{
                                        getSetting(
                                            'about_center_title',
                                            'Pusat Paguyuban Sukapura Tasikmalaya',
                                        )
                                    }}
                                </h2>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                                >
                                    {{
                                        getSetting(
                                            'about_center_desc',
                                            'Kumpulan Wargi Sukapura (KWS) berdiri sebagai satu kesatuan paguyuban tunggal yang berpusat di tanah leluhur Sukapura, Tasikmalaya, Jawa Barat. Seluruh arsip fisik, catatan silsilah resmi, dan koordinasi kekeluargaan dihimpun langsung di sekretariat pusat Sukapura untuk menjaga keotentikan sejarah garis keturunan Wiradadaha.',
                                        )
                                    }}
                                </p>
                            </div>

                            <div
                                class="mt-6 flex flex-wrap items-center gap-4 text-xs font-semibold text-zinc-700 dark:text-zinc-300"
                            >
                                <div class="flex items-center gap-1.5">
                                    <MapPin
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span>{{
                                        getSetting(
                                            'about_center_location',
                                            'Sukapura, Kab. Tasikmalaya, Jawa Barat',
                                        )
                                    }}</span>
                                </div>
                                <span class="text-zinc-300 dark:text-zinc-700"
                                    >|</span
                                >
                                <div class="flex items-center gap-1.5">
                                    <Shield
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span>{{
                                        getSetting(
                                            'about_center_badge',
                                            'Pusat Arsip Tunggal & Terverifikasi',
                                        )
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Kartu Wadah Tunggal & Ganti Logo (Editable) -->
                        <div class="h-full lg:col-span-4">
                            <div
                                class="group relative flex h-full flex-col items-center justify-center rounded-2xl p-6 text-center transition-all duration-300 sm:p-7"
                                :class="
                                    isCustomizerMode
                                        ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                        : 'border border-[#1B4D20]/20 bg-emerald-50/50 dark:border-zinc-800 dark:bg-zinc-800/50'
                                "
                                @click.stop="
                                    isCustomizerMode
                                        ? openQuickEdit('about_center_card')
                                        : null
                                "
                            >
                                <button
                                    v-if="isCustomizerMode"
                                    type="button"
                                    class="shadow-xs pointer-events-none absolute right-3 top-3 inline-flex items-center gap-1 rounded-full bg-[#1B4D20] px-2.5 py-0.5 text-[10px] font-bold text-white opacity-0 transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    title="Edit Kartu Wadah & Ganti Logo"
                                    @click.stop="
                                        openQuickEdit('about_center_card')
                                    "
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    <span>Edit Kartu & Logo</span>
                                </button>

                                <!-- Logo / Icon (Bisa diganti dengan gambar logo baru) -->
                                <div class="flex items-center justify-center">
                                    <img
                                        v-if="
                                            isCustomImage(
                                                getSetting(
                                                    'about_center_card_logo',
                                                    '',
                                                ),
                                            )
                                        "
                                        :src="
                                            getSetting('about_center_card_logo')
                                        "
                                        alt="Logo Wadah"
                                        class="mx-auto h-12 w-auto max-w-[120px] object-contain transition duration-200 group-hover:scale-105"
                                    />
                                    <div
                                        v-else
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                    >
                                        <component
                                            :is="
                                                getIconComponent(
                                                    getSetting(
                                                        'about_center_card_logo',
                                                        'landmark',
                                                    ),
                                                )
                                            "
                                            class="h-6 w-6"
                                        />
                                    </div>
                                </div>

                                <h3
                                    class="mt-3 text-sm font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                                >
                                    {{
                                        getSetting(
                                            'about_center_card_title',
                                            'Satu Wadah, Satu Leluhur',
                                        )
                                    }}
                                </h3>
                                <p
                                    class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{
                                        getSetting(
                                            'about_center_card_desc',
                                            'Menghimpun seluruh keturunan wargi Sukapura di manapun berada dalam satu ikatan silaturahmi terpusat.',
                                        )
                                    }}
                                </p>
                            </div>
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
    </PublicLayout>
</template>
