<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    Award,
    BookOpen,
    Calendar,
    Check,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    FileText,
    GripVertical,
    HeartHandshake,
    HelpCircle,
    Landmark,
    Lock,
    Mail,
    MapPin,
    MessageCircle,
    Pencil,
    Phone,
    Plus,
    Scale,
    Scroll,
    Search,
    ShieldAlert,
    ShieldCheck,
    Sparkles,
    Star,
    Trash2,
    TreeDeciduous,
    UserCheck,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const { t, currentLocale } = useLocale();
const page = usePage();

// ==========================================
// DYNAMIC SETTINGS & LIVE CUSTOMIZER SYNC
// ==========================================
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);
const customizerOverrides = ref<Record<string, any>>({});
const isSavingDirectly = ref(false);
const saveSuccessNotification = ref(false);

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
        validToken && urlParams.get('kws_sec') === validToken,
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
                page: '/ketentuan-layanan',
            },
            '*',
        );
    }
}

function updateSettings(settings: Record<string, any>) {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        ...settings,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings,
            },
            '*',
        );
    }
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

// Format tanggal berlaku dinamis
const effectiveDate = computed(() => {
    const customDate = getSetting('terms_effective_date', '');
    if (customDate) return customDate;

    const localeMap: Record<string, string> = {
        id: 'id-ID',
        su: 'id-ID',
        en: 'en-US',
    };
    const locale = localeMap[currentLocale.value] || 'id-ID';
    return new Intl.DateTimeFormat(locale, {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date());
});

// ==========================================
// ICON RESOLVER & LIBRARY
// ==========================================
const iconMap: Record<string, any> = {
    'shield-check': ShieldCheck,
    'shield-alert': ShieldAlert,
    scale: Scale,
    landmark: Landmark,
    lock: Lock,
    'heart-handshake': HeartHandshake,
    'file-text': FileText,
    search: Search,
    users: Users,
    award: Award,
    'user-check': UserCheck,
    'book-open': BookOpen,
    scroll: Scroll,
    sparkles: Sparkles,
    star: Star,
    'tree-deciduous': TreeDeciduous,
    'message-circle': MessageCircle,
    phone: Phone,
    mail: Mail,
    'map-pin': MapPin,
    'help-circle': HelpCircle,
};

function getIconComponent(name?: string) {
    if (!name) return ShieldCheck;
    return iconMap[name.toLowerCase()] || ShieldCheck;
}

const iconLibraryOptions = [
    {
        value: 'shield-check',
        label: 'Perisai Kejujuran',
        icon: ShieldCheck,
        desc: 'Integritas & keaslian nasab silsilah',
    },
    {
        value: 'shield-alert',
        label: 'Peringatan / Larangan',
        icon: ShieldAlert,
        desc: 'Larangan manipulasi & pencatutan',
    },
    {
        value: 'landmark',
        label: 'Cagar Budaya & Sejarah',
        icon: Landmark,
        desc: 'Arsip Dinasti Wiradadaha & kadipaten',
    },
    {
        value: 'lock',
        label: 'Kerahasiaan & Hak Cipta',
        icon: Lock,
        desc: 'Larangan komersialisasi data',
    },
    {
        value: 'heart-handshake',
        label: 'Adab Kasukapuraan',
        icon: HeartHandshake,
        desc: 'Silih asih, asah, jeung asuh',
    },
    {
        value: 'scale',
        label: 'Kewenangan Sesepuh',
        icon: Scale,
        desc: 'Otoritas & keabsahan dewan arsiparis',
    },
    {
        value: 'file-text',
        label: 'Pengajuan Berkas',
        icon: FileText,
        desc: 'Formulir silsilah & dokumen nasab',
    },
    {
        value: 'search',
        label: 'Verifikasi & Audit',
        icon: Search,
        desc: 'Pencocokan Kitab Induk Silsilah',
    },
    {
        value: 'users',
        label: 'Sidang Pleno Sesepuh',
        icon: Users,
        desc: 'Musyawarah para inohong paguyuban',
    },
    {
        value: 'award',
        label: 'Pengesahan & Piagam',
        icon: Award,
        desc: 'Surat Keputusan resmi silsilah dzuriah',
    },
    {
        value: 'book-open',
        label: 'Pedoman AD/ART',
        icon: BookOpen,
        desc: 'Landasan hukum organisasi KWS 1920',
    },
    {
        value: 'scroll',
        label: 'Naskah Kuno Kasukapuraan',
        icon: Scroll,
        desc: 'Manuskrip & catatan leluhur',
    },
];

// Opsi Warna Badge Kategori
const badgeColorOptions = [
    {
        label: 'Hijau Kasukapuraan (Emerald)',
        value: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
    },
    {
        label: 'Kuning Emas Wargi (Amber / Emas)',
        value: 'bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300',
    },
    {
        label: 'Biru Hukum / Regulasi (Blue)',
        value: 'bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300',
    },
    {
        label: 'Merah / Tegas (Rose)',
        value: 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300',
    },
    {
        label: 'Ungu Kehormatan (Purple)',
        value: 'bg-purple-100 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300',
    },
    {
        label: 'Abu-abu Netral (Zinc)',
        value: 'bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-300',
    },
];

// ==========================================
// 1. DATA CARD ARRAYS & DEFAULTS
// ==========================================
interface PrincipleItem {
    title: string;
    desc: string;
    icon?: string;
}

const defaultPrinciples: PrincipleItem[] = [
    {
        title: 'Keaslian Data & Kejujuran Moral',
        desc: 'Setiap anggota keluarga yang mengajukan penambahan atau pemutakhiran silsilah wajib memberikan informasi yang benar, jujur, dan berlandaskan iktikad baik.',
        icon: 'shield-check',
    },
    {
        title: 'Larangan Keras Pemalsuan Nasab',
        desc: 'Memalsukan hubungan darah, memanipulasi silsilah, atau mencatut gelar kebangsawanan tanpa naskah pendukung yang sah dilarang keras dan akan dibatalkan sepihak.',
        icon: 'shield-alert',
    },
    {
        title: 'Hak Kekayaan Intelektual & Cagar Budaya',
        desc: 'Diagram pohon silsilah, arsip digital Dinasti Wiradadaha sejak 1632, dan logo KWS (1920) adalah warisan sejarah paguyuban yang dilindungi undang-undang.',
        icon: 'landmark',
    },
    {
        title: 'Larangan Komersialisasi Arsip Silsilah',
        desc: 'Dilarang memperjualbelikan data silsilah, menyebarluaskan untuk kepentingan komersial, atau memanfaatkannya untuk tujuan di luar ikatan silaturahmi paguyuban.',
        icon: 'lock',
    },
    {
        title: 'Adab Basa Sunda & Kasukapuraan',
        desc: 'Seluruh interaksi antarsesama wargi mengedepankan etika silih asih, silih asah, silih asuh, menjunjung tata krama sopan santun, dan menghindari perpecahan.',
        icon: 'heart-handshake',
    },
    {
        title: 'Kewenangan Mutlak Dewan Sesepuh',
        desc: 'Dewan Sesepuh dan Arsiparis KWS berhak penuh memvalidasi, menunda, atau menolak permohonan silsilah yang tidak memiliki dasar dokumen nasab otentik.',
        icon: 'scale',
    },
];

const principlesList = computed<PrincipleItem[]>(() => {
    const raw =
        customizerOverrides.value.terms_principles_list !== undefined
            ? customizerOverrides.value.terms_principles_list
            : siteSettings.value.terms_principles_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return defaultPrinciples;
});

function updatePrinciples(newList: PrincipleItem[]) {
    updateSettings({ terms_principles_list: newList });
}

// 2. HAK & KEWAJIBAN WARGI
interface ObligationCategory {
    title: string;
    badge: string;
    badgeColor: string;
    items: string[];
}

const defaultObligations: ObligationCategory[] = [
    {
        title: 'Kewajiban Wargi & Pengguna Platform',
        badge: 'Kewajiban Pengguna',
        badgeColor:
            'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
        items: [
            'Menjaga kehormatan nama baik keluarga besar trah leluhur Kasukapuraan.',
            'Menyertakan salinan dokumen pendukung fisik (catatan kuno keluarga, akta, atau rekomendasi sesepuh) saat mendaftar.',
            'Tidak menyalahgunakan akun, hak akses, atau fitur platform untuk tindakan melanggar hukum.',
            'Melaporkan kepada pengurus apabila menemukan kekeliruan penulisan atau dugaan klaim silsilah tidak sah.',
            'Menjaga kerahasiaan nomor kontak atau data pribadi wargi lain yang diketahui melalui paguyuban.',
        ],
    },
    {
        title: 'Hak-Hak Resmi Anggota Terdaftar KWS',
        badge: 'Hak Istimewa Wargi',
        badgeColor:
            'bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-300',
        items: [
            'Tercatat secara sah dalam basis data pohon silsilah digital Kumpulan Wargi Sukapura.',
            'Mendapatkan penerbitan lembar silsilah resmi (surat keterangan dzuriah) yang disahkan pengurus.',
            'Memperoleh undangan resmi pertemuan akbar wargi tahunan, halalbihalal, dan ziarah makam leluhur (kabuyutan).',
            'Hak bersuara dan mengusulkan koreksi data kekeluargaan melalui musyawarah dewan arsiparis.',
            'Mengakses fitur pencarian interaktif dan penelusuran hubungan kekerabatan antargenerasi.',
        ],
    },
];

const obligationsList = computed<ObligationCategory[]>(() => {
    const raw =
        customizerOverrides.value.terms_obligations_list !== undefined
            ? customizerOverrides.value.terms_obligations_list
            : siteSettings.value.terms_obligations_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return defaultObligations;
});

function updateObligations(newList: ObligationCategory[]) {
    updateSettings({ terms_obligations_list: newList });
}

// 3. ALUR VERIFIKASI SILSILAH
interface StepItem {
    title: string;
    desc: string;
    icon?: string;
}

const defaultSteps: StepItem[] = [
    {
        title: 'Pengajuan Berkas',
        desc: 'Mengisi formulir pendaftaran anggota dengan menyertakan naskah silsilah keluarga cabang.',
        icon: 'file-text',
    },
    {
        title: 'Verifikasi Dokumen',
        desc: 'Tim arsiparis mencocokkan dokumen dengan Kitab Induk Silsilah Dinasti Wiradadaha.',
        icon: 'search',
    },
    {
        title: 'Sidang Pleno Sesepuh',
        desc: 'Musyawarah berkala Dewan Sesepuh untuk mengkaji validitas nasab yang diajukan.',
        icon: 'users',
    },
    {
        title: 'Pengesahan & Penerbitan',
        desc: 'Penerbitan Surat Keputusan Dzuriah resmi dan pencatatan nomor register pohon keluarga.',
        icon: 'award',
    },
];

const stepsList = computed<StepItem[]>(() => {
    const raw =
        customizerOverrides.value.terms_steps_list !== undefined
            ? customizerOverrides.value.terms_steps_list
            : siteSettings.value.terms_steps_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return defaultSteps;
});

function updateSteps(newList: StepItem[]) {
    updateSettings({ terms_steps_list: newList });
}

// 4. BUTIR SENGKETA NASAB
const defaultDisputeItems: string[] = [
    'Segala bentuk perbedaan tafsir silsilah diselesaikan melalui musyawarah tertutup (riung mumpulung) dewan arsiparis.',
    'Keputusan akhir silsilah yang disahkan oleh Dewan Sesepuh bersifat mengikat demi menjaga marwah persatuan dzuriah.',
    'Dilarang membawa perdebatan nasab ke ruang publik media sosial yang dapat mencoreng martabat paguyuban.',
];

const disputeItemsList = computed<string[]>(() => {
    const raw =
        customizerOverrides.value.terms_dispute_list !== undefined
            ? customizerOverrides.value.terms_dispute_list
            : siteSettings.value.terms_dispute_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return defaultDisputeItems;
});

function updateDisputeItems(newList: string[]) {
    updateSettings({ terms_dispute_list: newList });
}

// ==========================================
// DRAG & DROP DAN REORDERING (GESER CARD)
// ==========================================
const draggedCardType = ref<string | null>(null);
const draggedCardIdx = ref<number | null>(null);
const dropTargetCardIdx = ref<number | null>(null);

function reorderArray<T>(list: T[], sourceIdx: number, targetIdx: number): T[] {
    const result = [...list];
    const [removed] = result.splice(sourceIdx, 1);
    result.splice(targetIdx, 0, removed);
    return result;
}

function onCardDragStart(e: DragEvent, type: string, idx: number) {
    if (!isCustomizerMode.value) return;
    draggedCardType.value = type;
    draggedCardIdx.value = idx;
    if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', String(idx));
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
        updatePrinciples(
            reorderArray(principlesList.value, sourceIdx, targetIdx),
        );
    } else if (type === 'obligation') {
        updateObligations(
            reorderArray(obligationsList.value, sourceIdx, targetIdx),
        );
    } else if (type === 'step') {
        updateSteps(reorderArray(stepsList.value, sourceIdx, targetIdx));
    }

    onCardDragEnd();
}

// Tombol Panah Geser Card
function movePrinciple(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= principlesList.value.length) return;
    updatePrinciples(reorderArray(principlesList.value, idx, targetIdx));
}

function moveObligation(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= obligationsList.value.length) return;
    updateObligations(reorderArray(obligationsList.value, idx, targetIdx));
}

function moveStep(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= stepsList.value.length) return;
    updateSteps(reorderArray(stepsList.value, idx, targetIdx));
}

// ==========================================
// CARD CRUD OPERASIONAL
// ==========================================
function addPrinciple() {
    const current = [...principlesList.value];
    const newIdx = current.length;
    current.push({
        title: 'Prinsip Tata Tertib Baru',
        desc: 'Tuliskan deskripsi pedoman tata tertib dan adab penggunaan silsilah di sini...',
        icon: 'shield-check',
    });
    updatePrinciples(current);
    openQuickEdit('principle_' + newIdx);
}

function deletePrinciple(idx: number) {
    const current = [...principlesList.value];
    if (current.length <= 1) return;
    current.splice(idx, 1);
    updatePrinciples(current);
    showQuickEditModal.value = false;
}

function addObligation() {
    const current = [...obligationsList.value];
    const newIdx = current.length;
    current.push({
        title: 'Kategori Hak / Kewajiban Baru',
        badge: 'Status Baru',
        badgeColor:
            'bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-300',
        items: [
            'Rincian butir pedoman atau hak anggota yang tercakup dalam kategori ini',
        ],
    });
    updateObligations(current);
    openQuickEdit('obligation_' + newIdx);
}

function deleteObligation(idx: number) {
    const current = [...obligationsList.value];
    if (current.length <= 1) return;
    current.splice(idx, 1);
    updateObligations(current);
    showQuickEditModal.value = false;
}

function addStep() {
    const current = [...stepsList.value];
    const newIdx = current.length;
    current.push({
        title: 'Tahapan Verifikasi Baru',
        desc: 'Tuliskan penjelasan langkah dan mekanisme pengesahan nasab anggota di sini...',
        icon: 'check-circle-2',
    });
    updateSteps(current);
    openQuickEdit('step_' + newIdx);
}

function deleteStep(idx: number) {
    const current = [...stepsList.value];
    if (current.length <= 1) return;
    current.splice(idx, 1);
    updateSteps(current);
    showQuickEditModal.value = false;
}

// ==========================================
// QUICK EDIT MODAL INTERAKTIF
// ==========================================
interface QuickEditField {
    key: string;
    label: string;
    type: 'text' | 'textarea' | 'icon' | 'badge-color';
    placeholder?: string;
    description?: string;
}

const showQuickEditModal = ref(false);
const quickEditTitle = ref('');
const quickEditFields = ref<QuickEditField[]>([]);
const quickEditValues = ref<Record<string, any>>({});
const activeEditTarget = ref<string>('');
const activeEditIdx = ref<number | null>(null);

function openQuickEdit(section: string, idx?: number) {
    notifyCustomizer(section);
    activeEditTarget.value = section;
    activeEditIdx.value = idx !== undefined ? idx : null;
    quickEditValues.value = {};

    if (section === 'hero') {
        quickEditTitle.value = 'Edit Header & Ringkasan Ketentuan Layanan';
        quickEditFields.value = [
            {
                key: 'terms_hero_title',
                label: 'Judul Utama Halaman',
                type: 'text',
                placeholder: 'Ketentuan Layanan KWS',
            },
            {
                key: 'terms_hero_subtitle',
                label: 'Subjudul / Tagline',
                type: 'text',
                placeholder:
                    'Pedoman Penggunaan Platform Silsilah Digital & Kode Etik Dzuriah Sukapura',
            },
            {
                key: 'terms_hero_desc',
                label: 'Deskripsi Pembuka / Mukadimah',
                type: 'textarea',
                placeholder:
                    'Selamat datang di platform digital resmi Kumpulan Wargi Sukapura (KWS)...',
            },
            {
                key: 'terms_effective_date',
                label: 'Tanggal Berlaku (Kosongkan untuk otomatis tanggal hari ini)',
                type: 'text',
                placeholder: '15 November 2026',
            },
            {
                key: 'terms_foundation_text',
                label: 'Landasan Organisasi',
                type: 'text',
                placeholder: 'Landasan: AD/ART Paguyuban KWS (1920)',
            },
            {
                key: 'terms_authority_text',
                label: 'Otoritas Pengesahan',
                type: 'text',
                placeholder: 'Otoritas: Dewan Sesepuh KWS',
            },
        ];
        quickEditValues.value = {
            terms_hero_title: getSetting(
                'terms_hero_title',
                'Ketentuan Layanan KWS',
            ),
            terms_hero_subtitle: getSetting(
                'terms_hero_subtitle',
                'Pedoman Penggunaan Platform Silsilah Digital & Kode Etik Dzuriah Sukapura',
            ),
            terms_hero_desc: getSetting(
                'terms_hero_desc',
                'Selamat datang di platform digital resmi Kumpulan Wargi Sukapura (KWS), wadah perhimpunan kekeluargaan dzuriah Bupati Sukapura (Dinasti Wiradadaha) yang didirikan secara resmi sejak tahun 1920. Dengan mengakses, menelusuri, atau mendaftarkan diri dalam sistem silsilah ini, Anda menyetujui seluruh ketentuan layanan, kode etik, dan adab kekeluargaan yang tertuang di bawah ini.',
            ),
            terms_effective_date: getSetting('terms_effective_date', ''),
            terms_foundation_text: getSetting(
                'terms_foundation_text',
                'Landasan: AD/ART Paguyuban KWS (1920)',
            ),
            terms_authority_text: getSetting(
                'terms_authority_text',
                'Otoritas: Dewan Sesepuh KWS',
            ),
        };
    } else if (section === 'principles_header') {
        quickEditTitle.value = 'Edit Judul Bagian Prinsip Tata Tertib';
        quickEditFields.value = [
            {
                key: 'terms_principles_title',
                label: 'Judul Bagian',
                type: 'text',
                placeholder: '6 Prinsip Tata Tertib Penggunaan Platform',
            },
            {
                key: 'terms_principles_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                placeholder:
                    'Setiap wargi yang menggunakan platform silsilah digital ini terikat pada pedoman keluhuran adab Kasukapuraan berikut:',
            },
        ];
        quickEditValues.value = {
            terms_principles_title: getSetting(
                'terms_principles_title',
                '6 Prinsip Tata Tertib Penggunaan Platform',
            ),
            terms_principles_desc: getSetting(
                'terms_principles_desc',
                'Setiap wargi yang menggunakan platform silsilah digital ini terikat pada pedoman keluhuran adab Kasukapuraan berikut:',
            ),
        };
    } else if (section.startsWith('principle_')) {
        const itemIdx =
            idx !== undefined
                ? idx
                : parseInt(section.replace('principle_', ''));
        activeEditIdx.value = itemIdx;
        const item = principlesList.value[itemIdx] || {
            title: '',
            desc: '',
            icon: 'shield-check',
        };
        quickEditTitle.value = `Edit Prinsip Tata Tertib #${itemIdx + 1}`;
        quickEditFields.value = [
            {
                key: 'title',
                label: 'Judul Prinsip Tata Tertib',
                type: 'text',
                placeholder: 'Keaslian Data & Kejujuran Moral',
            },
            {
                key: 'desc',
                label: 'Penjelasan & Ketentuan Butir',
                type: 'textarea',
                placeholder:
                    'Tuliskan pedoman terperinci mengenai butir tata tertib ini...',
            },
            {
                key: 'icon',
                label: 'Ikon Simbolik',
                type: 'icon',
                description:
                    'Pilih ikon yang paling mewakili esensi butir tata tertib ini',
            },
        ];
        quickEditValues.value = {
            title: item.title,
            desc: item.desc,
            icon: item.icon || 'shield-check',
        };
    } else if (section === 'obligations_header') {
        quickEditTitle.value = 'Edit Judul Bagian Hak & Kewajiban';
        quickEditFields.value = [
            {
                key: 'terms_obligations_title',
                label: 'Judul Bagian',
                type: 'text',
                placeholder: 'Hak & Kewajiban Anggota Keluarga',
            },
            {
                key: 'terms_obligations_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                placeholder:
                    'Hubungan saling menghormati dan kerja sama yang harmonis antara wargi dan pengurus paguyuban KWS:',
            },
        ];
        quickEditValues.value = {
            terms_obligations_title: getSetting(
                'terms_obligations_title',
                'Hak & Kewajiban Anggota Keluarga',
            ),
            terms_obligations_desc: getSetting(
                'terms_obligations_desc',
                'Hubungan saling menghormati dan kerja sama yang harmonis antara wargi dan pengurus paguyuban KWS:',
            ),
        };
    } else if (section.startsWith('obligation_')) {
        const itemIdx =
            idx !== undefined
                ? idx
                : parseInt(section.replace('obligation_', ''));
        activeEditIdx.value = itemIdx;
        const item = obligationsList.value[itemIdx] || {
            title: '',
            badge: '',
            badgeColor: badgeColorOptions[0].value,
            items: [],
        };
        quickEditTitle.value = `Edit Kategori #${itemIdx + 1}: ${item.title || 'Hak / Kewajiban'}`;
        quickEditFields.value = [
            {
                key: 'title',
                label: 'Nama Kategori / Klasifikasi',
                type: 'text',
                placeholder: 'Kewajiban Wargi & Pengguna Platform',
            },
            {
                key: 'badge',
                label: 'Teks Label Badge',
                type: 'text',
                placeholder: 'Kewajiban Pengguna',
            },
            {
                key: 'badgeColor',
                label: 'Warna Tampilan Badge',
                type: 'badge-color',
                description: 'Pilih skema warna penanda status kategori ini',
            },
            {
                key: 'items_text',
                label: 'Daftar Butir Pedoman (Satu baris per butir poin)',
                type: 'textarea',
                placeholder: 'Tuliskan butir poin per baris...',
                description:
                    'Setiap baris baru akan otomatis menjadi poin bertanda centang',
            },
        ];
        quickEditValues.value = {
            title: item.title,
            badge: item.badge,
            badgeColor: item.badgeColor || badgeColorOptions[0].value,
            items_text: (item.items || []).join('\n'),
        };
    } else if (section === 'steps_header') {
        quickEditTitle.value = 'Edit Judul Alur & Mekanisme Pengesahan';
        quickEditFields.value = [
            {
                key: 'terms_steps_title',
                label: 'Judul Bagian Alur',
                type: 'text',
                placeholder: 'Alur & Mekanisme Pengesahan Silsilah Baru',
            },
            {
                key: 'terms_steps_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                placeholder:
                    'Demi menjaga kemurnian nasab leluhur, setiap penambahan anggota baru melewati tahapan verifikasi yang ketat:',
            },
        ];
        quickEditValues.value = {
            terms_steps_title: getSetting(
                'terms_steps_title',
                'Alur & Mekanisme Pengesahan Silsilah Baru',
            ),
            terms_steps_desc: getSetting(
                'terms_steps_desc',
                'Demi menjaga kemurnian nasab leluhur, setiap penambahan anggota baru melewati tahapan verifikasi yang ketat:',
            ),
        };
    } else if (section.startsWith('step_')) {
        const itemIdx =
            idx !== undefined ? idx : parseInt(section.replace('step_', ''));
        activeEditIdx.value = itemIdx;
        const item = stepsList.value[itemIdx] || {
            title: '',
            desc: '',
            icon: 'file-text',
        };
        quickEditTitle.value = `Edit Tahapan Verifikasi #${itemIdx + 1}`;
        quickEditFields.value = [
            {
                key: 'title',
                label: 'Nama Langkah / Tahapan',
                type: 'text',
                placeholder: 'Pengajuan Berkas',
            },
            {
                key: 'desc',
                label: 'Penjelasan Tahapan',
                type: 'textarea',
                placeholder:
                    'Mengisi formulir pendaftaran anggota dengan menyertakan naskah silsilah keluarga cabang.',
            },
            {
                key: 'icon',
                label: 'Ikon Simbolik',
                type: 'icon',
            },
        ];
        quickEditValues.value = {
            title: item.title,
            desc: item.desc,
            icon: item.icon || 'file-text',
        };
    } else if (section === 'dispute_section') {
        quickEditTitle.value = 'Edit Kode Etik & Falsafah Sunda';
        quickEditFields.value = [
            {
                key: 'terms_dispute_title',
                label: 'Judul Bagian',
                type: 'text',
                placeholder: 'Kode Etik & Penyelesaian Sengketa Nasab',
            },
            {
                key: 'terms_dispute_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                placeholder:
                    'Menjaga keharmonisan dan persaudaraan antargaris keturunan Kasukapuraan:',
            },
            {
                key: 'terms_dispute_box_title',
                label: 'Judul Kotak Musyawarah',
                type: 'text',
                placeholder: 'Prinsip Tabayyun & Musyawarah Kekeluargaan',
            },
            {
                key: 'dispute_items_text',
                label: 'Butir Poin Musyawarah (Satu baris per poin)',
                type: 'textarea',
                description:
                    'Setiap baris baru akan otomatis menjadi butir poin',
            },
            {
                key: 'terms_philosophy_badge',
                label: 'Badge Falsafah',
                type: 'text',
                placeholder: 'Falsafah Sunda',
            },
            {
                key: 'terms_philosophy_quote',
                label: 'Teks Pepatah / Falsafah Sunda',
                type: 'textarea',
                placeholder:
                    '"Kudu silih asih, silih asah, jeung silih asuh. Rempug jukung sauyunan, sareundeuk saigel, sabobot sapihanean."',
            },
            {
                key: 'terms_philosophy_footnote',
                label: 'Keterangan Kaki Falsafah',
                type: 'text',
                placeholder: 'Nilai Luhur Warisan Kasukapuraan',
            },
        ];
        quickEditValues.value = {
            terms_dispute_title: getSetting(
                'terms_dispute_title',
                'Kode Etik & Penyelesaian Sengketa Nasab',
            ),
            terms_dispute_desc: getSetting(
                'terms_dispute_desc',
                'Menjaga keharmonisan dan persaudaraan antargaris keturunan Kasukapuraan:',
            ),
            terms_dispute_box_title: getSetting(
                'terms_dispute_box_title',
                'Prinsip Tabayyun & Musyawarah Kekeluargaan',
            ),
            dispute_items_text: disputeItemsList.value.join('\n'),
            terms_philosophy_badge: getSetting(
                'terms_philosophy_badge',
                'Falsafah Sunda',
            ),
            terms_philosophy_quote: getSetting(
                'terms_philosophy_quote',
                '"Kudu silih asih, silih asah, jeung silih asuh. Rempug jukung sauyunan, sareundeuk saigel, sabobot sapihanean."',
            ),
            terms_philosophy_footnote: getSetting(
                'terms_philosophy_footnote',
                'Nilai Luhur Warisan Kasukapuraan',
            ),
        };
    } else if (section === 'contact_cta') {
        quickEditTitle.value = 'Edit Bagian Bantuan & Tombol Aksi';
        quickEditFields.value = [
            {
                key: 'terms_cta_title',
                label: 'Judul Bagian Bantuan',
                type: 'text',
                placeholder: 'Pertanyaan Mengenai Ketentuan Layanan?',
            },
            {
                key: 'terms_cta_desc',
                label: 'Deskripsi Pengantar',
                type: 'textarea',
                placeholder:
                    'Tim arsiparis dan dewan pengurus KWS siap menjawab dan membantu konsultasi Anda seputar pedoman dan tata tertib keanggotaan silsilah:',
            },
            {
                key: 'terms_cta_btn1_text',
                label: 'Teks Tombol 1 (Utama)',
                type: 'text',
                placeholder: 'Konsultasi dengan Pengurus',
            },
            {
                key: 'terms_cta_btn1_url',
                label: 'Tautan URL Tombol 1',
                type: 'text',
                placeholder: '/kontak',
            },
            {
                key: 'terms_cta_btn2_text',
                label: 'Teks Tombol 2 (Privasi)',
                type: 'text',
                placeholder: 'Baca Kebijakan Privasi',
            },
            {
                key: 'terms_cta_btn2_url',
                label: 'Tautan URL Tombol 2',
                type: 'text',
                placeholder: '/kebijakan-privasi',
            },
            {
                key: 'terms_cta_btn3_text',
                label: 'Teks Tombol 3 (FAQ)',
                type: 'text',
                placeholder: 'Tanya Jawab (FAQ)',
            },
            {
                key: 'terms_cta_btn3_url',
                label: 'Tautan URL Tombol 3',
                type: 'text',
                placeholder: '/faq',
            },
        ];
        quickEditValues.value = {
            terms_cta_title: getSetting(
                'terms_cta_title',
                'Pertanyaan Mengenai Ketentuan Layanan?',
            ),
            terms_cta_desc: getSetting(
                'terms_cta_desc',
                'Tim arsiparis dan dewan pengurus KWS siap menjawab dan membantu konsultasi Anda seputar pedoman dan tata tertib keanggotaan silsilah:',
            ),
            terms_cta_btn1_text: getSetting(
                'terms_cta_btn1_text',
                'Konsultasi dengan Pengurus',
            ),
            terms_cta_btn1_url: getSetting('terms_cta_btn1_url', '/kontak'),
            terms_cta_btn2_text: getSetting(
                'terms_cta_btn2_text',
                'Baca Kebijakan Privasi',
            ),
            terms_cta_btn2_url: getSetting(
                'terms_cta_btn2_url',
                '/kebijakan-privasi',
            ),
            terms_cta_btn3_text: getSetting(
                'terms_cta_btn3_text',
                'Tanya Jawab (FAQ)',
            ),
            terms_cta_btn3_url: getSetting('terms_cta_btn3_url', '/faq'),
        };
    }

    showQuickEditModal.value = true;
}

function handleFieldInput(key: string, val: any) {
    quickEditValues.value[key] = val;
    const target = activeEditTarget.value;
    const itemIdx = activeEditIdx.value;

    if (target.startsWith('principle_') && itemIdx !== null) {
        const current = [...principlesList.value];
        current[itemIdx] = {
            ...current[itemIdx],
            [key]: val,
        };
        updatePrinciples(current);
    } else if (target.startsWith('obligation_') && itemIdx !== null) {
        const current = [...obligationsList.value];
        if (key === 'items_text') {
            const items = String(val)
                .split('\n')
                .map((s) => s.trim())
                .filter(Boolean);
            current[itemIdx] = {
                ...current[itemIdx],
                items,
            };
        } else {
            current[itemIdx] = {
                ...current[itemIdx],
                [key]: val,
            };
        }
        updateObligations(current);
    } else if (target.startsWith('step_') && itemIdx !== null) {
        const current = [...stepsList.value];
        current[itemIdx] = {
            ...current[itemIdx],
            [key]: val,
        };
        updateSteps(current);
    } else if (target === 'dispute_section' && key === 'dispute_items_text') {
        const items = String(val)
            .split('\n')
            .map((s) => s.trim())
            .filter(Boolean);
        updateDisputeItems(items);
    } else {
        updateSettings({ [key]: val });
    }
}

// Simpan Permanen ke Server
function saveDirectlyToServer() {
    if (!isSuperAdmin.value) {
        showQuickEditModal.value = false;
        return;
    }

    isSavingDirectly.value = true;
    router.put(
        '/superadmin/cms',
        {
            settings: { ...customizerOverrides.value },
        },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                isSavingDirectly.value = false;
                saveSuccessNotification.value = true;
                setTimeout(() => {
                    saveSuccessNotification.value = false;
                }, 3500);
                showQuickEditModal.value = false;
            },
            onError: () => {
                isSavingDirectly.value = false;
                showQuickEditModal.value = false;
            },
        },
    );
}
</script>

<template>
    <PublicLayout :title="t('nav_terms')" :has-hero="false">
        <div class="mx-auto max-w-7xl px-4 pt-2.5 pb-8 sm:px-6 sm:py-10">
            <!-- Toast Notifikasi Sukses Simpan -->
            <div
                v-if="saveSuccessNotification"
                class="fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-2xl border border-emerald-500/30 bg-[#1B4D20] p-4 text-white shadow-2xl transition duration-300"
            >
                <div
                    class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#F5B800] text-[#1B4D20]"
                >
                    <Check class="h-5 w-5 font-black" />
                </div>
                <div>
                    <div class="text-xs font-bold text-[#F5B800]">
                        Berhasil Disimpan
                    </div>
                    <div class="text-[11px] text-zinc-200">
                        Perubahan Ketentuan Layanan tersimpan secara permanen.
                    </div>
                </div>
            </div>

            <!-- Breadcrumb Navigation -->
            <nav
                class="mb-4 flex items-center gap-2 text-xs font-medium text-zinc-500 dark:text-zinc-400"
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
                    {{ t('nav_terms') }}
                </span>
            </nav>

            <!-- Hero Header Box -->
            <div
                class="relative overflow-hidden rounded-3xl p-6 shadow-xl transition-all sm:p-10"
                :class="
                    isCustomizerMode
                        ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                        : 'border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900/90'
                "
                @click="isCustomizerMode ? openQuickEdit('hero') : null"
            >
                <!-- Quick Edit Button in Customizer Mode -->
                <button
                    v-if="isCustomizerMode"
                    type="button"
                    class="absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white shadow-md transition-all duration-200 hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                    @click.stop="openQuickEdit('hero')"
                >
                    <Pencil class="h-3.5 w-3.5" />
                    <span>Edit Header & Metadata</span>
                </button>

                <h1
                    class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                    :class="isCustomizerMode ? 'pr-40' : ''"
                >
                    {{
                        getSetting('terms_hero_title', 'Ketentuan Layanan KWS')
                    }}
                </h1>

                <p
                    class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                >
                    {{
                        getSetting(
                            'terms_hero_subtitle',
                            'Pedoman Penggunaan Platform Silsilah Digital & Kode Etik Dzuriah Sukapura',
                        )
                    }}
                </p>

                <p
                    class="mt-4 max-w-3xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                >
                    {{
                        getSetting(
                            'terms_hero_desc',
                            'Selamat datang di platform digital resmi Kumpulan Wargi Sukapura (KWS), wadah perhimpunan kekeluargaan dzuriah Bupati Sukapura (Dinasti Wiradadaha) yang didirikan secara resmi sejak tahun 1920. Dengan mengakses, menelusuri, atau mendaftarkan diri dalam sistem silsilah ini, Anda menyetujui seluruh ketentuan layanan, kode etik, dan adab kekeluargaan yang tertuang di bawah ini.',
                        )
                    }}
                </p>

                <!-- Quick Metadata Bar -->
                <div
                    class="mt-6 flex flex-wrap items-center gap-4 border-t border-zinc-100 pt-5 text-xs text-zinc-500 dark:border-zinc-800 dark:text-zinc-400 sm:gap-6"
                >
                    <div class="flex items-center gap-1.5">
                        <Calendar
                            class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                        />
                        <span>Berlaku Sejak: {{ effectiveDate }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <BookOpen
                            class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                        />
                        <span>{{
                            getSetting(
                                'terms_foundation_text',
                                'Landasan: AD/ART Paguyuban KWS (1920)',
                            )
                        }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Scale
                            class="h-4 w-4 text-blue-600 dark:text-blue-400"
                        />
                        <span>{{
                            getSetting(
                                'terms_authority_text',
                                'Otoritas: Dewan Sesepuh KWS',
                            )
                        }}</span>
                    </div>
                </div>
            </div>

            <!-- Content Sections Container -->
            <div class="mt-8 space-y-8 sm:space-y-10">
                <!-- ======================================================== -->
                <!-- SECTION 1: 6 PRINSIP TATA TERTIB (DRAGGABLE & EDITABLE)  -->
                <!-- ======================================================== -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div
                        class="relative rounded-2xl p-4 transition-all"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('principles_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white shadow-md transition-all duration-200 hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('principles_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Seksi</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-32' : ''"
                        >
                            {{
                                getSetting(
                                    'terms_principles_title',
                                    '6 Prinsip Tata Tertib Penggunaan Platform',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'terms_principles_desc',
                                    'Setiap wargi yang menggunakan platform silsilah digital ini terikat pada pedoman keluhuran adab Kasukapuraan berikut:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Cards Grid dengan Drag & Drop Reorder seperti di Tentang Kami & Kebijakan Privasi -->
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="(p, idx) in principlesList"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="group relative flex flex-col justify-between overflow-hidden rounded-2xl p-5 shadow-sm transition-all duration-300 sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-200 bg-white hover:-translate-y-0.5 hover:border-[#1B4D20]/50 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-800/50',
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
                                    ? openQuickEdit('principle_' + idx)
                                    : null
                            "
                        >
                            <!-- Watermark Number in Corner (Dinamis 01, 02, ...) -->
                            <span
                                class="pointer-events-none absolute -right-2 -top-4 select-none text-7xl font-black text-zinc-100/80 transition-all duration-300 group-hover:text-emerald-50 dark:text-zinc-800/25 dark:group-hover:text-zinc-700/30"
                                aria-hidden="true"
                            >
                                {{ idx + 1 < 10 ? `0${idx + 1}` : idx + 1 }}
                            </span>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <!-- Reorder Controls Bar in Customizer Mode -->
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
                                                    principlesList.length - 1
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

                                        <!-- Icon Card Box -->
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#F5B800]/40 bg-[#1B4D20] text-[#F5B800] shadow-sm transition group-hover:scale-105 group-hover:border-[#F5B800] dark:border-[#1B4D20]/50 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                        >
                                            <component
                                                :is="getIconComponent(p.icon)"
                                                class="h-5 w-5"
                                            />
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1">
                                        <span
                                            class="rounded-full border border-zinc-200/80 bg-zinc-50 px-2.5 py-0.5 text-[10px] font-bold text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-zinc-400"
                                        >
                                            Prinsip
                                            {{
                                                idx + 1 < 10
                                                    ? `0${idx + 1}`
                                                    : idx + 1
                                            }}
                                        </span>

                                        <!-- Edit Card & Delete Card Action Buttons -->
                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            class="rounded p-1 text-zinc-400 hover:bg-emerald-100 hover:text-[#1B4D20] dark:hover:bg-zinc-700 dark:hover:text-white"
                                            title="Edit Prinsip Ini"
                                            @click.stop="
                                                openQuickEdit(
                                                    'principle_' + idx,
                                                )
                                            "
                                        >
                                            <Pencil class="h-3 w-3" />
                                        </button>
                                        <button
                                            v-if="
                                                isCustomizerMode &&
                                                principlesList.length > 1
                                            "
                                            type="button"
                                            class="rounded p-1 text-zinc-400 hover:bg-rose-100 hover:text-rose-600 dark:hover:bg-zinc-700 dark:hover:text-rose-400"
                                            title="Hapus Prinsip Ini"
                                            @click.stop="deletePrinciple(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <h3
                                    class="mt-4 text-sm font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] sm:text-base"
                                >
                                    {{ p.title }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                                >
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Tambah di Customizer Mode -->
                    <div
                        v-if="isCustomizerMode"
                        class="mt-6 flex justify-center"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 px-5 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30 dark:text-[#52c25e]"
                            @click="addPrinciple"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Butir Prinsip Baru</span>
                        </button>
                    </div>
                </section>

                <!-- ======================================================== -->
                <!-- SECTION 2: HAK & KEWAJIBAN WARGI (DRAGGABLE & EDITABLE)  -->
                <!-- ======================================================== -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div
                        class="relative rounded-2xl p-4 transition-all"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('obligations_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white shadow-md transition-all duration-200 hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('obligations_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Seksi</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-32' : ''"
                        >
                            {{
                                getSetting(
                                    'terms_obligations_title',
                                    'Hak & Kewajiban Anggota Keluarga',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'terms_obligations_desc',
                                    'Hubungan saling menghormati dan kerja sama yang harmonis antara wargi dan pengurus paguyuban KWS:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Cards Klasifikasi Hak & Kewajiban -->
                    <div class="mt-6 space-y-5">
                        <div
                            v-for="(cat, idx) in obligationsList"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="group relative rounded-2xl p-5 shadow-sm transition-all sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-100/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : 'border border-zinc-200 bg-zinc-50/70 hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-800/40',
                                draggedCardType === 'obligation' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'obligation' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="
                                onCardDragStart($event, 'obligation', idx)
                            "
                            @dragover.prevent="
                                onCardDragOver($event, 'obligation', idx)
                            "
                            @dragleave="
                                onCardDragLeave($event, 'obligation', idx)
                            "
                            @drop="onCardDrop($event, 'obligation', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('obligation_' + idx)
                                    : null
                            "
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <div class="flex items-center gap-2">
                                    <!-- Reorder Controls in Customizer -->
                                    <div
                                        v-if="isCustomizerMode"
                                        class="shadow-2xs flex items-center gap-0.5 rounded-lg border border-zinc-200/90 bg-white/95 p-0.5 dark:border-zinc-700 dark:bg-zinc-800/95"
                                        @click.stop
                                    >
                                        <div
                                            class="cursor-grab p-1 text-zinc-400 hover:text-zinc-700 active:cursor-grabbing dark:hover:text-zinc-200"
                                            title="Tahan & geser untuk mengubah urutan"
                                        >
                                            <GripVertical class="h-3.5 w-3.5" />
                                        </div>
                                        <button
                                            type="button"
                                            :disabled="idx === 0"
                                            class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                            title="Geser posisi ke atas"
                                            @click.stop="
                                                moveObligation(idx, 'prev')
                                            "
                                        >
                                            <ChevronLeft class="h-3 w-3" />
                                        </button>
                                        <button
                                            type="button"
                                            :disabled="
                                                idx ===
                                                obligationsList.length - 1
                                            "
                                            class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                            title="Geser posisi ke bawah"
                                            @click.stop="
                                                moveObligation(idx, 'next')
                                            "
                                        >
                                            <ChevronRight class="h-3 w-3" />
                                        </button>
                                    </div>

                                    <h3
                                        class="text-sm font-bold text-zinc-900 dark:text-white sm:text-base"
                                    >
                                        {{ cat.title }}
                                    </h3>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-bold"
                                        :class="cat.badgeColor"
                                    >
                                        {{ cat.badge }}
                                    </span>

                                    <!-- Edit & Delete Buttons -->
                                    <button
                                        v-if="isCustomizerMode"
                                        type="button"
                                        class="rounded p-1 text-zinc-400 hover:bg-emerald-100 hover:text-[#1B4D20] dark:hover:bg-zinc-700 dark:hover:text-white"
                                        title="Edit Kategori Ini"
                                        @click.stop="
                                            openQuickEdit('obligation_' + idx)
                                        "
                                    >
                                        <Pencil class="h-3 w-3" />
                                    </button>
                                    <button
                                        v-if="
                                            isCustomizerMode &&
                                            obligationsList.length > 1
                                        "
                                        type="button"
                                        class="rounded p-1 text-zinc-400 hover:bg-rose-100 hover:text-rose-600 dark:hover:bg-zinc-700 dark:hover:text-rose-400"
                                        title="Hapus Kategori Ini"
                                        @click.stop="deleteObligation(idx)"
                                    >
                                        <Trash2 class="h-3 w-3" />
                                    </button>
                                </div>
                            </div>

                            <ul class="mt-4 grid gap-2.5 sm:grid-cols-2">
                                <li
                                    v-for="(item, iIdx) in cat.items"
                                    :key="iIdx"
                                    class="flex items-start gap-2.5 text-xs text-zinc-600 dark:text-zinc-300 sm:text-sm"
                                >
                                    <CheckCircle2
                                        class="mt-0.5 h-4 w-4 flex-shrink-0 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span>{{ item }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Tombol Tambah di Customizer Mode -->
                    <div
                        v-if="isCustomizerMode"
                        class="mt-6 flex justify-center"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 px-5 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30 dark:text-[#52c25e]"
                            @click="addObligation"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Kategori Hak / Kewajiban Baru</span>
                        </button>
                    </div>
                </section>

                <!-- ======================================================== -->
                <!-- SECTION 3: MEKANISME VERIFIKASI (DRAGGABLE & EDITABLE)   -->
                <!-- ======================================================== -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div
                        class="relative rounded-2xl p-4 transition-all"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('steps_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white shadow-md transition-all duration-200 hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('steps_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Seksi</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-32' : ''"
                        >
                            {{
                                getSetting(
                                    'terms_steps_title',
                                    'Alur & Mekanisme Pengesahan Silsilah Baru',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'terms_steps_desc',
                                    'Demi menjaga kemurnian nasab leluhur, setiap penambahan anggota baru melewati tahapan verifikasi yang ketat:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Steps Grid -->
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div
                            v-for="(st, idx) in stepsList"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="group relative flex flex-col justify-between rounded-2xl p-5 shadow-sm transition-all sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-100 bg-white hover:-translate-y-0.5 hover:border-zinc-200 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-800/60',
                                draggedCardType === 'step' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'step' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="onCardDragStart($event, 'step', idx)"
                            @dragover.prevent="
                                onCardDragOver($event, 'step', idx)
                            "
                            @dragleave="onCardDragLeave($event, 'step', idx)"
                            @drop="onCardDrop($event, 'step', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('step_' + idx)
                                    : null
                            "
                        >
                            <div>
                                <div class="flex items-center justify-between">
                                    <div
                                        class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4D20] text-xs font-bold text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    >
                                        {{
                                            idx + 1 < 10
                                                ? `0${idx + 1}`
                                                : idx + 1
                                        }}
                                    </div>

                                    <div class="flex items-center gap-1">
                                        <!-- Reorder Controls -->
                                        <div
                                            v-if="isCustomizerMode"
                                            class="shadow-2xs flex items-center gap-0.5 rounded-lg border border-zinc-200/90 bg-white/95 p-0.5 dark:border-zinc-700 dark:bg-zinc-800/95"
                                            @click.stop
                                        >
                                            <div
                                                class="cursor-grab p-0.5 text-zinc-400 hover:text-zinc-700 active:cursor-grabbing dark:hover:text-zinc-200"
                                                title="Tahan & geser untuk mengubah urutan"
                                            >
                                                <GripVertical class="h-3 w-3" />
                                            </div>
                                            <button
                                                type="button"
                                                :disabled="idx === 0"
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser sebelum"
                                                @click.stop="
                                                    moveStep(idx, 'prev')
                                                "
                                            >
                                                <ChevronLeft
                                                    class="h-2.5 w-2.5"
                                                />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    idx === stepsList.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser sesudah"
                                                @click.stop="
                                                    moveStep(idx, 'next')
                                                "
                                            >
                                                <ChevronRight
                                                    class="h-2.5 w-2.5"
                                                />
                                            </button>
                                        </div>

                                        <button
                                            v-if="isCustomizerMode"
                                            type="button"
                                            class="rounded p-1 text-zinc-400 hover:bg-emerald-100 hover:text-[#1B4D20] dark:hover:bg-zinc-700 dark:hover:text-white"
                                            title="Edit Langkah Ini"
                                            @click.stop="
                                                openQuickEdit('step_' + idx)
                                            "
                                        >
                                            <Pencil class="h-3 w-3" />
                                        </button>
                                        <button
                                            v-if="
                                                isCustomizerMode &&
                                                stepsList.length > 1
                                            "
                                            type="button"
                                            class="rounded p-1 text-zinc-400 hover:bg-rose-100 hover:text-rose-600 dark:hover:bg-zinc-700 dark:hover:text-rose-400"
                                            title="Hapus Langkah Ini"
                                            @click.stop="deleteStep(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <h3
                                    class="mt-3 text-xs font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] sm:text-sm"
                                >
                                    {{ st.title }}
                                </h3>
                                <p
                                    class="mt-1 text-[11px] leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ st.desc }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Tambah di Customizer Mode -->
                    <div
                        v-if="isCustomizerMode"
                        class="mt-6 flex justify-center"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 px-5 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30 dark:text-[#52c25e]"
                            @click="addStep"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Tahapan Verifikasi Baru</span>
                        </button>
                    </div>
                </section>

                <!-- ======================================================== -->
                <!-- SECTION 4: KODE ETIK & FALSAFAH (EDITABLE)               -->
                <!-- ======================================================== -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <div
                        class="relative rounded-2xl p-4 transition-all"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('dispute_section')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white shadow-md transition-all duration-200 hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('dispute_section')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Kode Etik & Falsafah</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-44' : ''"
                        >
                            {{
                                getSetting(
                                    'terms_dispute_title',
                                    'Kode Etik & Penyelesaian Sengketa Nasab',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'terms_dispute_desc',
                                    'Menjaga keharmonisan dan persaudaraan antargaris keturunan Kasukapuraan:',
                                )
                            }}
                        </p>
                    </div>

                    <div class="mt-6 grid gap-6 lg:grid-cols-12">
                        <div
                            class="rounded-2xl transition-all sm:p-6 lg:col-span-8"
                            :class="
                                isCustomizerMode
                                    ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-5 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : 'border border-zinc-200 bg-zinc-50/70 p-5 dark:border-zinc-800 dark:bg-zinc-800/40'
                            "
                            @click="
                                isCustomizerMode
                                    ? openQuickEdit('dispute_section')
                                    : null
                            "
                        >
                            <h3
                                class="text-sm font-bold text-zinc-900 dark:text-white sm:text-base"
                            >
                                {{
                                    getSetting(
                                        'terms_dispute_box_title',
                                        'Prinsip Tabayyun & Musyawarah Kekeluargaan',
                                    )
                                }}
                            </h3>
                            <ul
                                class="mt-3 space-y-2.5 text-xs text-zinc-600 dark:text-zinc-300 sm:text-sm"
                            >
                                <li
                                    v-for="(item, dIdx) in disputeItemsList"
                                    :key="dIdx"
                                    class="flex items-start gap-2"
                                >
                                    <Scale
                                        class="mt-0.5 h-4 w-4 flex-shrink-0 text-blue-600 dark:text-blue-400"
                                    />
                                    <span>{{ item }}</span>
                                </li>
                            </ul>
                        </div>

                        <div
                            class="flex flex-col justify-between rounded-2xl transition-all sm:p-6 lg:col-span-4"
                            :class="
                                isCustomizerMode
                                    ? 'cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-5 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : 'border border-[#F5B800]/30 bg-[#1B4D20]/5 p-5 dark:border-[#F5B800]/20 dark:bg-zinc-800/50'
                            "
                            @click="
                                isCustomizerMode
                                    ? openQuickEdit('dispute_section')
                                    : null
                            "
                        >
                            <div>
                                <div
                                    class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#F5B800]"
                                >
                                    {{
                                        getSetting(
                                            'terms_philosophy_badge',
                                            'Falsafah Sunda',
                                        )
                                    }}
                                </div>
                                <blockquote
                                    class="mt-3 text-xs italic leading-relaxed text-zinc-700 dark:text-zinc-300"
                                >
                                    {{
                                        getSetting(
                                            'terms_philosophy_quote',
                                            '"Kudu silih asih, silih asah, jeung silih asuh. Rempug jukung sauyunan, sareundeuk saigel, sabobot sapihanean."',
                                        )
                                    }}
                                </blockquote>
                            </div>
                            <div
                                class="mt-4 border-t border-zinc-200/60 pt-3 text-[11px] font-semibold text-zinc-500 dark:border-zinc-700 dark:text-zinc-400"
                            >
                                {{
                                    getSetting(
                                        'terms_philosophy_footnote',
                                        'Nilai Luhur Warisan Kasukapuraan',
                                    )
                                }}
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ======================================================== -->
                <!-- SECTION 5: BANTUAN & KONTAK PENGURUS (EDITABLE)          -->
                <!-- ======================================================== -->
                <section
                    class="relative rounded-3xl p-6 shadow-sm transition-all sm:p-10"
                    :class="
                        isCustomizerMode
                            ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                            : 'border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900/90'
                    "
                    @click="
                        isCustomizerMode ? openQuickEdit('contact_cta') : null
                    "
                >
                    <!-- Header Actions for Customizer -->
                    <button
                        v-if="isCustomizerMode"
                        type="button"
                        class="absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white shadow-md transition-all duration-200 hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        @click.stop="openQuickEdit('contact_cta')"
                    >
                        <Pencil class="h-3.5 w-3.5" />
                        <span>Edit Bagian Bantuan & Tombol</span>
                    </button>

                    <h2
                        class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        {{
                            getSetting(
                                'terms_cta_title',
                                'Pertanyaan Mengenai Ketentuan Layanan?',
                            )
                        }}
                    </h2>
                    <p
                        class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        {{
                            getSetting(
                                'terms_cta_desc',
                                'Tim arsiparis dan dewan pengurus KWS siap menjawab dan membantu konsultasi Anda seputar pedoman dan tata tertib keanggotaan silsilah:',
                            )
                        }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <Link
                            :href="getSetting('terms_cta_btn1_url', '/kontak')"
                            class="inline-flex items-center gap-2 rounded-full bg-[#1B4D20] px-6 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#E5AC00] sm:text-sm"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>{{
                                getSetting(
                                    'terms_cta_btn1_text',
                                    'Konsultasi dengan Pengurus',
                                )
                            }}</span>
                        </Link>
                        <Link
                            :href="
                                getSetting(
                                    'terms_cta_btn2_url',
                                    '/kebijakan-privasi',
                                )
                            "
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                        >
                            <ShieldCheck class="h-4 w-4" />
                            <span>{{
                                getSetting(
                                    'terms_cta_btn2_text',
                                    'Baca Kebijakan Privasi',
                                )
                            }}</span>
                        </Link>
                        <Link
                            :href="getSetting('terms_cta_btn3_url', '/faq')"
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                        >
                            <HelpCircle class="h-4 w-4" />
                            <span>{{
                                getSetting(
                                    'terms_cta_btn3_text',
                                    'Tanya Jawab (FAQ)',
                                )
                            }}</span>
                        </Link>
                    </div>
                </section>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- QUICK EDIT MODAL INTERAKTIF (TELEPORT KE BODY)           -->
        <!-- ======================================================== -->
        <Teleport to="body">
            <div
                v-if="isCustomizerMode && showQuickEditModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
                role="dialog"
                aria-modal="true"
            >
                <!-- Backdrop Background -->
                <div
                    class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                    @click="showQuickEditModal = false"
                ></div>

                <!-- Modal Dialog Container -->
                <div
                    class="relative max-h-[90vh] w-full max-w-2xl overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900"
                    @click.stop
                >
                    <!-- Modal Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50/80 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-900/80"
                    >
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                <Pencil class="h-4 w-4" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-bold text-zinc-900 dark:text-white"
                                >
                                    {{ quickEditTitle }}
                                </h3>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan otomatis diperbarui secara live di
                                    pratinjau.
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-zinc-400 transition hover:bg-zinc-200 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            title="Tutup Modal"
                            @click="showQuickEditModal = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Modal Body (Form Inputs) -->
                    <div
                        class="max-h-[62vh] space-y-4 overflow-y-auto p-6 text-xs sm:text-sm"
                    >
                        <div
                            v-for="field in quickEditFields"
                            :key="field.key"
                            class="space-y-1.5"
                        >
                            <label
                                class="block font-bold text-zinc-700 dark:text-zinc-200"
                            >
                                {{ field.label }}
                            </label>

                            <!-- Input Teks Biasa -->
                            <input
                                v-if="field.type === 'text'"
                                type="text"
                                :value="quickEditValues[field.key]"
                                :placeholder="field.placeholder"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs text-zinc-800 outline-none transition focus:border-[#1B4D20] focus:bg-white focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 sm:text-sm"
                                @input="
                                    handleFieldInput(
                                        field.key,
                                        ($event.target as HTMLInputElement)
                                            .value,
                                    )
                                "
                            />

                            <!-- Textarea -->
                            <textarea
                                v-else-if="field.type === 'textarea'"
                                :value="quickEditValues[field.key]"
                                :placeholder="field.placeholder"
                                rows="3"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs text-zinc-800 outline-none transition focus:border-[#1B4D20] focus:bg-white focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 sm:text-sm"
                                @input="
                                    handleFieldInput(
                                        field.key,
                                        ($event.target as HTMLTextAreaElement)
                                            .value,
                                    )
                                "
                            ></textarea>

                            <!-- Pemilih Badge Color -->
                            <div
                                v-else-if="field.type === 'badge-color'"
                                class="grid grid-cols-2 gap-2 sm:grid-cols-3"
                            >
                                <button
                                    v-for="color in badgeColorOptions"
                                    :key="color.value"
                                    type="button"
                                    class="flex items-center gap-2 rounded-xl border p-2 text-left text-xs transition"
                                    :class="
                                        quickEditValues[field.key] ===
                                        color.value
                                            ? 'border-[#1B4D20] bg-emerald-50/50 ring-2 ring-[#1B4D20]/20 dark:border-[#F5B800] dark:bg-zinc-800'
                                            : 'border-zinc-200 bg-white hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800/60'
                                    "
                                    @click="
                                        handleFieldInput(field.key, color.value)
                                    "
                                >
                                    <span
                                        class="h-3.5 w-3.5 rounded-full"
                                        :class="color.value.split(' ')[0]"
                                    ></span>
                                    <span
                                        class="truncate font-medium text-zinc-700 dark:text-zinc-300"
                                        >{{ color.label }}</span
                                    >
                                </button>
                            </div>

                            <!-- Pemilih Ikon Simbolik -->
                            <div
                                v-else-if="field.type === 'icon'"
                                class="grid grid-cols-2 gap-2 sm:grid-cols-3"
                            >
                                <button
                                    v-for="opt in iconLibraryOptions"
                                    :key="opt.value"
                                    type="button"
                                    class="flex items-center gap-2.5 rounded-xl border p-2 text-left transition"
                                    :class="
                                        quickEditValues[field.key] === opt.value
                                            ? 'border-[#1B4D20] bg-emerald-50/50 ring-2 ring-[#1B4D20]/20 dark:border-[#F5B800] dark:bg-zinc-800'
                                            : 'border-zinc-200 bg-white hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800/60'
                                    "
                                    @click="
                                        handleFieldInput(field.key, opt.value)
                                    "
                                >
                                    <div
                                        class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-lg border border-[#F5B800]/40 bg-[#1B4D20] text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    >
                                        <component
                                            :is="opt.icon"
                                            class="h-3.5 w-3.5"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div
                                            class="truncate text-xs font-bold text-zinc-900 dark:text-white"
                                        >
                                            {{ opt.label }}
                                        </div>
                                        <div
                                            class="truncate text-[10px] text-zinc-400"
                                        >
                                            {{ opt.desc }}
                                        </div>
                                    </div>
                                </button>
                            </div>

                            <p
                                v-if="field.description"
                                class="text-[11px] text-zinc-500 dark:text-zinc-400"
                            >
                                {{ field.description }}
                            </p>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div
                        class="flex items-center justify-between border-t border-zinc-100 bg-zinc-50/70 p-4 dark:border-zinc-800 dark:bg-zinc-900/50 sm:p-5"
                    >
                        <button
                            type="button"
                            class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-xs font-semibold text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            @click="showQuickEditModal = false"
                        >
                            Tutup
                        </button>
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                class="rounded-xl border border-zinc-300 bg-white px-4 py-2 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                                @click="showQuickEditModal = false"
                            >
                                Selesai Pratinjau
                            </button>
                            <button
                                type="button"
                                :disabled="isSavingDirectly"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-[#F5B800] shadow-sm transition hover:bg-[#123616] disabled:opacity-50 dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#E5AC00]"
                                @click="saveDirectlyToServer"
                            >
                                <Check class="h-4 w-4" />
                                <span>{{
                                    isSavingDirectly
                                        ? 'Menyimpan...'
                                        : 'Simpan Permanen'
                                }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </PublicLayout>
</template>
