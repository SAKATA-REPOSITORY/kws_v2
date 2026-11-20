<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Award,
    BookOpen,
    Calendar,
    Check,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    EyeOff,
    FileText,
    GripVertical,
    HeartHandshake,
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
                page: '/kebijakan-privasi',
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

// Format tanggal hari ini dinamis
const effectiveDate = computed(() => {
    const customDate = getSetting('privacy_effective_date', '');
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
    scale: Scale,
    'eye-off': EyeOff,
    'user-check': UserCheck,
    lock: Lock,
    'file-text': FileText,
    tree: TreeDeciduous,
    users: Users,
    mail: Mail,
    'message-circle': MessageCircle,
    'map-pin': MapPin,
    phone: Phone,
    award: Award,
    landmark: Landmark,
    'heart-handshake': HeartHandshake,
    star: Star,
    'book-open': BookOpen,
    scroll: Scroll,
    sparkles: Sparkles,
    'shield-alert': ShieldAlert,
};

function getIconComponent(name?: string) {
    if (!name) return ShieldCheck;
    return iconMap[name.toLowerCase()] || ShieldCheck;
}

const iconLibraryOptions = [
    {
        value: 'shield-check',
        label: 'Perisai Perlindungan',
        icon: ShieldCheck,
        desc: 'Simbol marwah & kerahasiaan silsilah',
    },
    {
        value: 'scale',
        label: 'Timbangan Regulasi / Hukum',
        icon: Scale,
        desc: 'Kepatuhan UU PDP & etika hukum',
    },
    {
        value: 'eye-off',
        label: 'Pemisahan Privasi / Sensor',
        icon: EyeOff,
        desc: 'Perlindungan data sensitif anggota',
    },
    {
        value: 'user-check',
        label: 'Verifikasi & Tabayyun',
        icon: UserCheck,
        desc: 'Autentikasi berlapis para sesepuh',
    },
    {
        value: 'lock',
        label: 'Keamanan Enkripsi Digital',
        icon: Lock,
        desc: 'Perlindungan server & pangkalan data',
    },
    {
        value: 'file-text',
        label: 'Piagam & Hak Subjek Data',
        icon: FileText,
        desc: 'Transparansi dokumen & hak wargi',
    },
    {
        value: 'tree',
        label: 'Pohon Silsilah Trah',
        icon: TreeDeciduous,
        desc: 'Merawat obor rantai keturunan',
    },
    {
        value: 'users',
        label: 'Wargi & Silaturahmi',
        icon: Users,
        desc: 'Persaudaraan paguyuban agung',
    },
    {
        value: 'award',
        label: 'Kehormatan Sukapura',
        icon: Award,
        desc: 'Marwah leluhur Dinasti Wiradadaha',
    },
    {
        value: 'landmark',
        label: 'Keraton & Cagar Budaya',
        icon: Landmark,
        desc: 'Warisan peradaban Kadipaten',
    },
    {
        value: 'heart-handshake',
        label: 'Amanah & Kebersamaan',
        icon: HeartHandshake,
        desc: 'Etika kekeluargaan & guyub rukun',
    },
    {
        value: 'star',
        label: 'Bintang Kejayaan',
        icon: Star,
        desc: 'Kemuliaan martabat dzuriah',
    },
    {
        value: 'mail',
        label: 'Email Arsiparis',
        icon: Mail,
        desc: 'Surat elektronik resmi KWS',
    },
    {
        value: 'message-circle',
        label: 'WhatsApp / Pesan',
        icon: MessageCircle,
        desc: 'Layanan konsultasi cepat wargi',
    },
    {
        value: 'map-pin',
        label: 'Sekretariat / Lokasi',
        icon: MapPin,
        desc: 'Pusat arsip & kantor paguyuban',
    },
    {
        value: 'phone',
        label: 'Telepon Langsung',
        icon: Phone,
        desc: 'Saluran komunikasi telepon',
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
        title: 'Penghormatan Privasi Dzuriah',
        desc: 'Kami memandang data silsilah keluarga sebagai amanah kehormatan leluhur yang wajib dijaga kerahasiaannya dengan penuh rasa tanggung jawab moral dan hukum.',
        icon: 'shield-check',
    },
    {
        title: 'Kepatuhan Regulasi UU PDP',
        desc: 'Seluruh mekanisme pengumpulan, verifikasi, penyimpanan, dan pemutakhiran data wargi diselaraskan secara ketat dengan Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.',
        icon: 'scale',
    },
    {
        title: 'Pemisahan Data Publik & Rahasia',
        desc: 'Informasi keturunan (nama dan garis nasab) dipisahkan secara tegas dari data sensitif (NIK, kontak pribadi, alamat domisili) yang memerlukan verifikasi otorisasi khusus.',
        icon: 'eye-off',
    },
    {
        title: 'Prinsip Akurasi & Tabayyun',
        desc: 'Data arsip diverifikasi berlapis melalui naskah kuno, piagam bupati, dan konfirmasi para inohong/sesepuh sebelum disahkan ke dalam sistem pohon silsilah.',
        icon: 'user-check',
    },
    {
        title: 'Keamanan Infrastruktur Digital',
        desc: 'Pangkalan data silsilah dilindungi dengan enkripsi standar industri, audit akses berkala, pembatasan hak akses berbasis peran, dan cadangan data terdistribusi.',
        icon: 'lock',
    },
    {
        title: 'Transparansi & Hak Subjek Data',
        desc: 'Setiap anggota keluarga yang terdaftar memiliki hak mutlak untuk meninjau data keluarga, meminta ralat jika terdapat kekeliruan nasab, dan membatasi visibilitas publik.',
        icon: 'file-text',
    },
];

const principlesList = computed<PrincipleItem[]>(() => {
    const raw =
        customizerOverrides.value.privacy_principles_list !== undefined
            ? customizerOverrides.value.privacy_principles_list
            : siteSettings.value.privacy_principles_list;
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
    updateSettings({ privacy_principles_list: newList });
}

// 2. KLASIFIKASI DATA
interface ClassificationCategory {
    category: string;
    badge: string;
    badgeColor: string;
    items: string[];
}

const defaultCategories: ClassificationCategory[] = [
    {
        category: 'Kategori Data Publik Silsilah',
        badge: 'Publik Terbuka',
        badgeColor:
            'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-400',
        items: [
            'Nama lengkap anggota dan gelar kehormatan (Raden, Rd. Ayu, dsb.)',
            'Garis nasab leluhur dan hubungan kekerabatan langsung',
            'Periode masa hidup (tahun kelahiran dan wafat jika telah tiada)',
            'Generasi trah Bupati Sukapura (Wiradadaha I s.d. XII)',
        ],
    },
    {
        category: 'Kategori Data Terbatas Dzuriah',
        badge: 'Khusus Wargi Terverifikasi',
        badgeColor:
            'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-400',
        items: [
            'Riwayat pernikahan dan garis keturunan lintas cabang',
            'Dokumentasi arsip foto keluarga dan piagam silsilah lama',
            'Catatan makam leluhur (kabuyutan) dan situs ziarah keluarga',
            'Informasi cabang perantauan untuk keperluan silaturahmi akbar',
        ],
    },
    {
        category: 'Kategori Data Rahasia & Dilindungi',
        badge: 'Kerahasiaan Mutlak',
        badgeColor:
            'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-400',
        items: [
            'Nomor Induk Kependudukan (NIK) dan salinan identitas resmi',
            'Alamat domisili lengkap dan nomor telepon/WhatsApp pribadi',
            'Informasi keuangan, donasi kas paguyuban, atau iuran wargi',
            'Kata sandi akun portal otoritas dan data kredensial akses',
        ],
    },
];

const categoriesList = computed<ClassificationCategory[]>(() => {
    const raw =
        customizerOverrides.value.privacy_classification_list !== undefined
            ? customizerOverrides.value.privacy_classification_list
            : siteSettings.value.privacy_classification_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return defaultCategories;
});

function updateCategories(newList: ClassificationCategory[]) {
    updateSettings({ privacy_classification_list: newList });
}

// 3. TUJUAN PEMROSESAN DATA
interface PurposeItem {
    title: string;
    desc: string;
    icon?: string;
}

const defaultPurposes: PurposeItem[] = [
    {
        title: 'Merawat Obor Silsilah (Ulah Pareumeun Obor)',
        desc: 'Mendokumentasikan rantai garis keturunan agar generasi penerus tetap mengenal leluhur, asal-usul darah, dan saudara seketurunan.',
        icon: 'tree',
    },
    {
        title: 'Validasi & Autentikasi Keturunan',
        desc: 'Memverifikasi klaim silsilah baru berdasarkan kitab catatan kuno, manuskrip Raden Tumenggung Wiradadaha, dan konfirmasi para inohong.',
        icon: 'shield-check',
    },
    {
        title: 'Silaturahmi & Pertemuan Akbar Wargi',
        desc: 'Menghubungi anggota keluarga untuk undangan resmi halalbihalal tahunan, sarasehan budaya, serta agenda ziarah makam leluhur (kabuyutan).',
        icon: 'users',
    },
    {
        title: 'Tidak Ada Komersialisasi Data',
        desc: 'KWS berjanji tidak akan pernah menjual, menyewakan, atau memberikan data pribadi wargi kepada pihak ketiga atau pengiklan mana pun.',
        icon: 'lock',
    },
];

const purposesList = computed<PurposeItem[]>(() => {
    const raw =
        customizerOverrides.value.privacy_purposes_list !== undefined
            ? customizerOverrides.value.privacy_purposes_list
            : siteSettings.value.privacy_purposes_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return defaultPurposes;
});

function updatePurposes(newList: PurposeItem[]) {
    updateSettings({ privacy_purposes_list: newList });
}

// 4. HAK ANGGOTA KELUARGA
interface RightItem {
    title: string;
    desc: string;
}

const defaultRights: RightItem[] = [
    {
        title: 'Hak Memeriksa & Mengakses Catatan',
        desc: 'Anda berhak mengetahui garis silsilah keluarga Anda yang telah tercatat dalam sistem arsip KWS.',
    },
    {
        title: 'Hak Mengoreksi Data (Ralat)',
        desc: 'Jika terdapat kekeliruan penulisan nama, tanggal kelahiran/wafat, atau hubungan nasab, Anda dapat mengajukan ralat dengan menyertakan bukti pendukung.',
    },
    {
        title: 'Hak Pembatasan Tampilan Publik',
        desc: 'Atas permohonan tertulis yang sah, wargi dapat meminta data tertentu hanya disimpan dalam arsip internal tanpa dipublikasikan secara terbuka.',
    },
    {
        title: 'Hak Konsultasi Nasab Langsung',
        desc: 'Anda dapat berkonsultasi langsung dengan dewan arsiparis KWS melalui jalur komunikasi resmi kami.',
    },
];

const rightsList = computed<RightItem[]>(() => {
    const raw =
        customizerOverrides.value.privacy_rights_list !== undefined
            ? customizerOverrides.value.privacy_rights_list
            : siteSettings.value.privacy_rights_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return defaultRights;
});

function updateRights(newList: RightItem[]) {
    updateSettings({ privacy_rights_list: newList });
}

// 5. SALURAN KOMUNIKASI & KONTAK
interface ContactItem {
    title: string;
    value: string;
    icon?: string;
}

const contactsList = computed<ContactItem[]>(() => {
    const raw =
        customizerOverrides.value.privacy_contacts_list !== undefined
            ? customizerOverrides.value.privacy_contacts_list
            : siteSettings.value.privacy_contacts_list;
    if (Array.isArray(raw)) return raw;
    if (typeof raw === 'string' && raw.trim().startsWith('[')) {
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        } catch {
            // fallback
        }
    }
    return [
        {
            title: 'Email Arsiparis',
            value: getSetting('privacy_contact_email', 'info@kwsilsilah.com'),
            icon: 'mail',
        },
        {
            title: 'WhatsApp Pengurus',
            value: getSetting(
                'privacy_contact_phone',
                'Layanan Konsultasi Cepat',
            ),
            icon: 'message-circle',
        },
        {
            title: 'Sekretariat Pusat',
            value: getSetting(
                'privacy_contact_office',
                'Sukapura & Pamijahan, Tasikmalaya',
            ),
            icon: 'map-pin',
        },
    ];
});

function updateContacts(newList: ContactItem[]) {
    updateSettings({ privacy_contacts_list: newList });
}

// ==========================================
// DRAG & DROP DAN REORDERING (GESER CARD)
// ==========================================
const draggedCardType = ref<string | null>(null);
const draggedCardIdx = ref<number | null>(null);
const dropTargetCardIdx = ref<number | null>(null);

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
        updatePrinciples(
            reorderArray(principlesList.value, sourceIdx, targetIdx),
        );
    } else if (type === 'category') {
        updateCategories(
            reorderArray(categoriesList.value, sourceIdx, targetIdx),
        );
    } else if (type === 'purpose') {
        updatePurposes(reorderArray(purposesList.value, sourceIdx, targetIdx));
    } else if (type === 'right') {
        updateRights(reorderArray(rightsList.value, sourceIdx, targetIdx));
    } else if (type === 'contact') {
        updateContacts(reorderArray(contactsList.value, sourceIdx, targetIdx));
    }
    onCardDragEnd();
}

function movePrinciple(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= principlesList.value.length) return;
    updatePrinciples(reorderArray(principlesList.value, idx, targetIdx));
}

function moveCategory(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= categoriesList.value.length) return;
    updateCategories(reorderArray(categoriesList.value, idx, targetIdx));
}

function movePurpose(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= purposesList.value.length) return;
    updatePurposes(reorderArray(purposesList.value, idx, targetIdx));
}

function moveRight(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= rightsList.value.length) return;
    updateRights(reorderArray(rightsList.value, idx, targetIdx));
}

function moveContact(idx: number, direction: 'prev' | 'next') {
    const targetIdx = direction === 'prev' ? idx - 1 : idx + 1;
    if (targetIdx < 0 || targetIdx >= contactsList.value.length) return;
    updateContacts(reorderArray(contactsList.value, idx, targetIdx));
}

// ==========================================
// CARD CRUD OPERASIONAL
// ==========================================
function addPrinciple() {
    const current = [...principlesList.value];
    const newIdx = current.length;
    current.push({
        title: 'Prinsip Pelindungan Baru',
        desc: 'Tuliskan deskripsi komitmen tata kelola dan perlindungan data keluarga di sini...',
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

function addCategory() {
    const current = [...categoriesList.value];
    const newIdx = current.length;
    current.push({
        category: 'Kategori Data Baru',
        badge: 'Status Baru',
        badgeColor:
            'bg-blue-100 text-blue-800 dark:bg-blue-950/60 dark:text-blue-400',
        items: [
            'Deskripsi item atau atribut data yang tercakup dalam klasifikasi ini',
        ],
    });
    updateCategories(current);
    openQuickEdit('category_' + newIdx);
}

function deleteCategory(idx: number) {
    const current = [...categoriesList.value];
    if (current.length <= 1) return;
    current.splice(idx, 1);
    updateCategories(current);
    showQuickEditModal.value = false;
}

function addPurpose() {
    const current = [...purposesList.value];
    const newIdx = current.length;
    current.push({
        title: 'Tujuan Pemrosesan Baru',
        desc: 'Tuliskan rincian maksud dan pemanfaatan data silsilah keluarga paguyuban di sini...',
        icon: 'users',
    });
    updatePurposes(current);
    openQuickEdit('purpose_' + newIdx);
}

function deletePurpose(idx: number) {
    const current = [...purposesList.value];
    if (current.length <= 1) return;
    current.splice(idx, 1);
    updatePurposes(current);
    showQuickEditModal.value = false;
}

function addRight() {
    const current = [...rightsList.value];
    const newIdx = current.length;
    current.push({
        title: 'Hak Anggota Baru',
        desc: 'Tuliskan hak hukum atau etika kekeluargaan yang dimiliki oleh setiap anggota keluarga di sini...',
    });
    updateRights(current);
    openQuickEdit('right_' + newIdx);
}

function deleteRight(idx: number) {
    const current = [...rightsList.value];
    if (current.length <= 1) return;
    current.splice(idx, 1);
    updateRights(current);
    showQuickEditModal.value = false;
}

function addContact() {
    const current = [...contactsList.value];
    const newIdx = current.length;
    current.push({
        title: 'Saluran Kontak Baru',
        value: 'Layanan Pengurus / Sekretariat',
        icon: 'phone',
    });
    updateContacts(current);
    openQuickEdit('contact_' + newIdx);
}

function deleteContact(idx: number) {
    const current = [...contactsList.value];
    if (current.length <= 1) return;
    current.splice(idx, 1);
    updateContacts(current);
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
    activeEditTarget.value = section;
    activeEditIdx.value = idx !== undefined ? idx : null;
    quickEditValues.value = {};

    notifyCustomizer(section);

    if (section === 'hero') {
        quickEditTitle.value = 'Edit Header & Metadata Kebijakan';
        quickEditFields.value = [
            {
                key: 'privacy_title',
                label: 'Judul Utama Halaman',
                type: 'text',
                placeholder: 'Kebijakan Privasi KWS',
            },
            {
                key: 'privacy_subtitle',
                label: 'Sub-judul / Tagline Halaman',
                type: 'text',
                placeholder:
                    'Komitmen Perlindungan Data Pribadi & Kerahasiaan Silsilah',
            },
            {
                key: 'privacy_description',
                label: 'Paragraf Penjelasan Pembuka',
                type: 'textarea',
                placeholder: 'Tuliskan komitmen perlindungan data di sini...',
            },
            {
                key: 'privacy_effective_date',
                label: 'Tanggal Berlaku (Kosongkan untuk otomatis tanggal hari ini)',
                type: 'text',
                placeholder: 'Contoh: 15 November 2026',
            },
            {
                key: 'privacy_compliance_text',
                label: 'Kepatuhan Regulasi',
                type: 'text',
                placeholder: 'Kepatuhan: UU No. 27/2022 (PDP)',
            },
            {
                key: 'privacy_authority_text',
                label: 'Otoritas Pelindung Data',
                type: 'text',
                placeholder: 'Dewan Arsiparis Paguyuban KWS',
            },
        ];
        quickEditValues.value = {
            privacy_title: getSetting('privacy_title', 'Kebijakan Privasi KWS'),
            privacy_subtitle: getSetting(
                'privacy_subtitle',
                'Komitmen Perlindungan Data Pribadi & Kerahasiaan Silsilah Keluarga Kasukapuraan',
            ),
            privacy_description: getSetting(
                'privacy_description',
                'Kumpulan Wargi Sukapura (KWS) berkomitmen penuh untuk melindungi privasi, integritas, dan keamanan informasi seluruh anggota keluarga besar dzuriah Bupati Sukapura (Dinasti Wiradadaha). Dokumen ini menjelaskan bagaimana kami mengumpulkan, mengelola, memverifikasi, dan menjaga catatan silsilah Anda dengan aman, bermartabat, dan sesuai hukum yang berlaku di Indonesia.',
            ),
            privacy_effective_date: getSetting('privacy_effective_date', ''),
            privacy_compliance_text: getSetting(
                'privacy_compliance_text',
                'Kepatuhan: UU No. 27/2022 (PDP)',
            ),
            privacy_authority_text: getSetting(
                'privacy_authority_text',
                'Dewan Arsiparis Paguyuban KWS',
            ),
        };
    } else if (section === 'principles_header') {
        quickEditTitle.value = 'Edit Judul Seksi Prinsip Pelindungan';
        quickEditFields.value = [
            {
                key: 'privacy_principles_title',
                label: 'Judul Seksi',
                type: 'text',
                placeholder: '6 Prinsip Utama Pelindungan Data Silsilah',
            },
            {
                key: 'privacy_principles_desc',
                label: 'Deskripsi Seksi',
                type: 'textarea',
                placeholder: 'KWS memegang teguh prinsip-prinsip...',
            },
        ];
        quickEditValues.value = {
            privacy_principles_title: getSetting(
                'privacy_principles_title',
                '6 Prinsip Utama Pelindungan Data Silsilah',
            ),
            privacy_principles_desc: getSetting(
                'privacy_principles_desc',
                'KWS memegang teguh prinsip-prinsip moralitas Sunda dan standar hukum modern dalam pengelolaan setiap baris data garis keturunan:',
            ),
        };
    } else if (section.startsWith('principle_')) {
        const itemIdx =
            idx !== undefined ? idx : parseInt(section.split('_')[1], 10);
        activeEditIdx.value = itemIdx;
        const item = principlesList.value[itemIdx] || {
            title: '',
            desc: '',
            icon: 'shield-check',
        };
        quickEditTitle.value = `Edit Prinsip #${itemIdx + 1} (${item.title || 'Prinsip'})`;
        quickEditFields.value = [
            {
                key: 'title',
                label: 'Judul Prinsip',
                type: 'text',
                placeholder: 'Contoh: Penghormatan Privasi Dzuriah',
            },
            {
                key: 'icon',
                label: 'Ikon Prinsip',
                type: 'icon',
                description: 'Pilih lambang visual representasi prinsip',
            },
            {
                key: 'desc',
                label: 'Uraian Penjelasan Prinsip',
                type: 'textarea',
                placeholder: 'Tuliskan komitmen moral dan hukum prinsip ini...',
            },
        ];
        quickEditValues.value = {
            title: item.title,
            icon: item.icon || 'shield-check',
            desc: item.desc,
        };
    } else if (section === 'classification_header') {
        quickEditTitle.value = 'Edit Judul Seksi Klasifikasi Data';
        quickEditFields.value = [
            {
                key: 'privacy_classification_title',
                label: 'Judul Seksi',
                type: 'text',
                placeholder: 'Klasifikasi & Batasan Keterbukaan Data',
            },
            {
                key: 'privacy_classification_desc',
                label: 'Deskripsi Seksi',
                type: 'textarea',
                placeholder: 'Kami membedakan secara tegas...',
            },
        ];
        quickEditValues.value = {
            privacy_classification_title: getSetting(
                'privacy_classification_title',
                'Klasifikasi & Batasan Keterbukaan Data',
            ),
            privacy_classification_desc: getSetting(
                'privacy_classification_desc',
                'Kami membedakan secara tegas antara informasi silsilah yang dapat diakses bersama dengan data kontak pribadi yang dirahasiakan:',
            ),
        };
    } else if (section.startsWith('category_')) {
        const itemIdx =
            idx !== undefined ? idx : parseInt(section.split('_')[1], 10);
        activeEditIdx.value = itemIdx;
        const item = categoriesList.value[itemIdx] || {
            category: '',
            badge: '',
            badgeColor: '',
            items: [],
        };
        quickEditTitle.value = `Edit Klasifikasi #${itemIdx + 1} (${item.category || 'Kategori'})`;
        quickEditFields.value = [
            {
                key: 'category',
                label: 'Nama Kategori Klasifikasi',
                type: 'text',
                placeholder: 'Contoh: Kategori Data Publik Silsilah',
            },
            {
                key: 'badge',
                label: 'Teks Badge Status',
                type: 'text',
                placeholder: 'Contoh: Publik Terbuka',
            },
            {
                key: 'items_text',
                label: 'Daftar Item / Cakupan Data (Pisahkan per baris)',
                type: 'textarea',
                placeholder: 'Item 1\nItem 2\nItem 3',
                description: 'Tuliskan tiap cakupan data pada baris baru',
            },
        ];
        quickEditValues.value = {
            category: item.category,
            badge: item.badge,
            items_text: (item.items || []).join('\n'),
        };
    } else if (section === 'purposes_header') {
        quickEditTitle.value = 'Edit Judul Seksi Tujuan Pemrosesan';
        quickEditFields.value = [
            {
                key: 'privacy_purposes_title',
                label: 'Judul Seksi',
                type: 'text',
                placeholder: 'Tujuan Pemrosesan Data Silsilah',
            },
            {
                key: 'privacy_purposes_desc',
                label: 'Deskripsi Seksi',
                type: 'textarea',
                placeholder: 'Data yang dipercayakan kepada KWS...',
            },
        ];
        quickEditValues.value = {
            privacy_purposes_title: getSetting(
                'privacy_purposes_title',
                'Tujuan Pemrosesan Data Silsilah',
            ),
            privacy_purposes_desc: getSetting(
                'privacy_purposes_desc',
                'Data yang dipercayakan kepada KWS hanya digunakan semata-mata untuk kepentingan pelestarian keluarga besar, antara lain:',
            ),
        };
    } else if (section.startsWith('purpose_')) {
        const itemIdx =
            idx !== undefined ? idx : parseInt(section.split('_')[1], 10);
        activeEditIdx.value = itemIdx;
        const item = purposesList.value[itemIdx] || {
            title: '',
            desc: '',
            icon: 'tree',
        };
        quickEditTitle.value = `Edit Tujuan #${itemIdx + 1} (${item.title || 'Tujuan'})`;
        quickEditFields.value = [
            {
                key: 'title',
                label: 'Judul Tujuan',
                type: 'text',
                placeholder: 'Contoh: Merawat Obor Silsilah',
            },
            {
                key: 'icon',
                label: 'Ikon Tujuan',
                type: 'icon',
            },
            {
                key: 'desc',
                label: 'Deskripsi Tujuan',
                type: 'textarea',
                placeholder: 'Tuliskan penjelasan tujuan ini...',
            },
        ];
        quickEditValues.value = {
            title: item.title,
            icon: item.icon || 'tree',
            desc: item.desc,
        };
    } else if (section === 'rights_header') {
        quickEditTitle.value = 'Edit Judul Seksi Hak Anggota';
        quickEditFields.value = [
            {
                key: 'privacy_rights_title',
                label: 'Judul Seksi',
                type: 'text',
                placeholder: 'Hak-Hak Anda Selaku Anggota Keluarga',
            },
            {
                key: 'privacy_rights_desc',
                label: 'Deskripsi Seksi',
                type: 'textarea',
                placeholder: 'Sesuai amanat undang-undang...',
            },
        ];
        quickEditValues.value = {
            privacy_rights_title: getSetting(
                'privacy_rights_title',
                'Hak-Hak Anda Selaku Anggota Keluarga',
            ),
            privacy_rights_desc: getSetting(
                'privacy_rights_desc',
                'Sesuai amanat undang-undang dan etika kekeluargaan KWS, Anda memiliki hak-hak penting berikut:',
            ),
        };
    } else if (section.startsWith('right_')) {
        const itemIdx =
            idx !== undefined ? idx : parseInt(section.split('_')[1], 10);
        activeEditIdx.value = itemIdx;
        const item = rightsList.value[itemIdx] || {
            title: '',
            desc: '',
        };
        quickEditTitle.value = `Edit Hak #${itemIdx + 1} (${item.title || 'Hak'})`;
        quickEditFields.value = [
            {
                key: 'title',
                label: 'Judul Hak Anggota',
                type: 'text',
                placeholder: 'Contoh: Hak Memeriksa & Mengakses Catatan',
            },
            {
                key: 'desc',
                label: 'Penjelasan Hak Anggota',
                type: 'textarea',
                placeholder: 'Tuliskan mekanisme hak anggota ini...',
            },
        ];
        quickEditValues.value = {
            title: item.title,
            desc: item.desc,
        };
    } else if (section === 'contact' || section === 'contact_header') {
        quickEditTitle.value = 'Edit Judul & Deskripsi Saluran Kontak';
        quickEditFields.value = [
            {
                key: 'privacy_contact_title',
                label: 'Judul Seksi Kontak',
                type: 'text',
                placeholder: 'Saluran Komunikasi Privasi Data',
            },
            {
                key: 'privacy_contact_desc',
                label: 'Deskripsi Seksi Kontak',
                type: 'textarea',
                placeholder:
                    'Apabila Anda memiliki pertanyaan, keberatan, atau ingin mengajukan permohonan koreksi data silsilah, silakan hubungi kami melalui saluran resmi berikut:',
            },
        ];
        quickEditValues.value = {
            privacy_contact_title: getSetting(
                'privacy_contact_title',
                'Saluran Komunikasi Privasi Data',
            ),
            privacy_contact_desc: getSetting(
                'privacy_contact_desc',
                'Apabila Anda memiliki pertanyaan, keberatan, atau ingin mengajukan permohonan koreksi data silsilah, silakan hubungi kami melalui saluran resmi berikut:',
            ),
        };
    } else if (
        section.startsWith('contact_') &&
        !section.startsWith('contact_header') &&
        !section.startsWith('contact_cta')
    ) {
        const itemIdx =
            idx !== undefined ? idx : parseInt(section.split('_')[1], 10);
        activeEditIdx.value = itemIdx;
        const item = contactsList.value[itemIdx] || {
            title: '',
            value: '',
            icon: 'mail',
        };
        quickEditTitle.value = `Edit Saluran Kontak #${itemIdx + 1} (${item.title || 'Kontak'})`;
        quickEditFields.value = [
            {
                key: 'title',
                label: 'Nama Saluran Kontak',
                type: 'text',
                placeholder: 'Contoh: Email Arsiparis',
            },
            {
                key: 'icon',
                label: 'Ikon Saluran',
                type: 'icon',
                description: 'Pilih lambang representasi saluran komunikasi',
            },
            {
                key: 'value',
                label: 'Informasi / Alamat Kontak',
                type: 'text',
                placeholder: 'Contoh: info@kwsilsilah.com',
            },
        ];
        quickEditValues.value = {
            title: item.title,
            icon: item.icon || 'mail',
            value: item.value,
        };
    } else if (section === 'contact_cta') {
        quickEditTitle.value = 'Edit Tombol Tautan Aksi Kontak';
        quickEditFields.value = [
            {
                key: 'privacy_cta_contact_text',
                label: 'Teks Tombol Kontak',
                type: 'text',
                placeholder: 'Hubungi Sekretariat Sekarang',
            },
            {
                key: 'privacy_cta_contact_url',
                label: 'Tautan URL Kontak',
                type: 'text',
                placeholder: '/kontak',
            },
            {
                key: 'privacy_cta_tos_text',
                label: 'Teks Tombol Ketentuan',
                type: 'text',
                placeholder: 'Baca Ketentuan Layanan',
            },
            {
                key: 'privacy_cta_tos_url',
                label: 'Tautan URL Ketentuan',
                type: 'text',
                placeholder: '/ketentuan-layanan',
            },
        ];
        quickEditValues.value = {
            privacy_cta_contact_text: getSetting(
                'privacy_cta_contact_text',
                'Hubungi Sekretariat Sekarang',
            ),
            privacy_cta_contact_url: getSetting(
                'privacy_cta_contact_url',
                '/kontak',
            ),
            privacy_cta_tos_text: getSetting(
                'privacy_cta_tos_text',
                'Baca Ketentuan Layanan',
            ),
            privacy_cta_tos_url: getSetting(
                'privacy_cta_tos_url',
                '/ketentuan-layanan',
            ),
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
    } else if (target.startsWith('category_') && itemIdx !== null) {
        const current = [...categoriesList.value];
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
        updateCategories(current);
    } else if (target.startsWith('purpose_') && itemIdx !== null) {
        const current = [...purposesList.value];
        current[itemIdx] = {
            ...current[itemIdx],
            [key]: val,
        };
        updatePurposes(current);
    } else if (target.startsWith('right_') && itemIdx !== null) {
        const current = [...rightsList.value];
        current[itemIdx] = {
            ...current[itemIdx],
            [key]: val,
        };
        updateRights(current);
    } else if (
        target.startsWith('contact_') &&
        !target.startsWith('contact_header') &&
        !target.startsWith('contact_cta') &&
        itemIdx !== null
    ) {
        const current = [...contactsList.value];
        current[itemIdx] = {
            ...current[itemIdx],
            [key]: val,
        };
        updateContacts(current);
    } else {
        updateSettings({ [key]: val });
    }
}
</script>

<template>
    <PublicLayout>
        <div class="mx-auto max-w-5xl px-4 pt-2.5 pb-8 sm:px-6 sm:py-10 lg:px-8">
            <!-- Breadcrumbs Nav -->
            <nav
                class="mb-3.5 sm:mb-6 flex items-center gap-2 text-xs font-semibold text-zinc-500 dark:text-zinc-400"
                aria-label="Breadcrumb"
            >
                <Link
                    href="/"
                    class="transition hover:text-[#1B4D20] dark:hover:text-[#F5B800]"
                >
                    {{ t('nav_home') }}
                </Link>
                <span>/</span>
                <span class="text-[#1B4D20] dark:text-[#F5B800]">
                    {{ t('nav_privacy') }}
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
                <!-- Customizer Edit Badge Button -->
                <button
                    v-if="isCustomizerMode"
                    type="button"
                    class="pointer-events-none absolute right-4 top-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3.5 py-1.5 text-xs font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                    @click.stop="openQuickEdit('hero')"
                >
                    <Pencil class="h-3.5 w-3.5" />
                    <span>Edit Header & Metadata</span>
                </button>

                <h1
                    class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                    :class="isCustomizerMode ? 'pr-32' : ''"
                >
                    {{ getSetting('privacy_title', 'Kebijakan Privasi KWS') }}
                </h1>

                <p
                    class="mt-2 text-sm font-semibold text-[#A36B24] dark:text-[#F5B800] sm:text-base"
                >
                    {{
                        getSetting(
                            'privacy_subtitle',
                            'Komitmen Perlindungan Data Pribadi & Kerahasiaan Silsilah Keluarga Kasukapuraan',
                        )
                    }}
                </p>

                <p
                    class="mt-4 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm sm:leading-relaxed"
                >
                    {{
                        getSetting(
                            'privacy_description',
                            'Kumpulan Wargi Sukapura (KWS) berkomitmen penuh untuk melindungi privasi, integritas, dan keamanan informasi seluruh anggota keluarga besar dzuriah Bupati Sukapura (Dinasti Wiradadaha). Dokumen ini menjelaskan bagaimana kami mengumpulkan, mengelola, memverifikasi, dan menjaga catatan silsilah Anda dengan aman, bermartabat, dan sesuai hukum yang berlaku di Indonesia.',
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
                        <span>Berlaku Efektif: {{ effectiveDate }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Scale
                            class="h-4 w-4 text-emerald-600 dark:text-emerald-400"
                        />
                        <span>{{
                            getSetting(
                                'privacy_compliance_text',
                                'Kepatuhan: UU No. 27/2022 (PDP)',
                            )
                        }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <Users
                            class="h-4 w-4 text-blue-600 dark:text-blue-400"
                        />
                        <span>{{
                            getSetting(
                                'privacy_authority_text',
                                'Dewan Arsiparis Paguyuban KWS',
                            )
                        }}</span>
                    </div>
                </div>
            </div>

            <!-- Content Sections Container -->
            <div class="mt-8 space-y-8 sm:space-y-10">
                <!-- ========================================================= -->
                <!-- SECTION 1: PRINSIP PELINDUNGAN DATA (DRAGGABLE & REORDER) -->
                <!-- ========================================================= -->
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
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('principles_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Seksi</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-28' : ''"
                        >
                            {{
                                getSetting(
                                    'privacy_principles_title',
                                    '6 Prinsip Utama Pelindungan Data Silsilah',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'privacy_principles_desc',
                                    'KWS memegang teguh prinsip-prinsip moralitas Sunda dan standar hukum modern dalam pengelolaan setiap baris data garis keturunan:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Cards Grid dengan Drag & Drop Reorder seperti di Tentang Kami -->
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
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300"
                                >
                                    {{ p.desc }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tambah Prinsip Button in Customizer Mode -->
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
                            <span>Tambah Prinsip Pelindungan Data</span>
                        </button>
                    </div>
                </section>

                <!-- ========================================================= -->
                <!-- SECTION 2: KLASIFIKASI DATA (DRAGGABLE & REORDER)         -->
                <!-- ========================================================= -->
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
                                ? openQuickEdit('classification_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('classification_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Seksi</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-28' : ''"
                        >
                            {{
                                getSetting(
                                    'privacy_classification_title',
                                    'Klasifikasi & Batasan Keterbukaan Data',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'privacy_classification_desc',
                                    'Kami membedakan secara tegas antara informasi silsilah yang dapat diakses bersama dengan data kontak pribadi yang dirahasiakan:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Categories Cards Stack -->
                    <div class="mt-6 space-y-5">
                        <div
                            v-for="(cat, idx) in categoriesList"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="shadow-xs group relative rounded-2xl p-5 transition-all duration-300 sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-100/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : 'border border-zinc-200 bg-zinc-50/70 hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-800/40',
                                draggedCardType === 'category' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'category' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="
                                onCardDragStart($event, 'category', idx)
                            "
                            @dragover.prevent="
                                onCardDragOver($event, 'category', idx)
                            "
                            @dragleave="
                                onCardDragLeave($event, 'category', idx)
                            "
                            @drop="onCardDrop($event, 'category', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('category_' + idx)
                                    : null
                            "
                        >
                            <div
                                class="flex flex-wrap items-center justify-between gap-2"
                            >
                                <div class="flex items-center gap-2.5">
                                    <!-- Reorder Controls Bar -->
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
                                            title="Geser ke atas"
                                            @click.stop="
                                                moveCategory(idx, 'prev')
                                            "
                                        >
                                            <ChevronLeft class="h-3 w-3" />
                                        </button>
                                        <button
                                            type="button"
                                            :disabled="
                                                idx ===
                                                categoriesList.length - 1
                                            "
                                            class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                            title="Geser ke bawah"
                                            @click.stop="
                                                moveCategory(idx, 'next')
                                            "
                                        >
                                            <ChevronRight class="h-3 w-3" />
                                        </button>
                                    </div>

                                    <h3
                                        class="text-sm font-bold text-zinc-900 dark:text-white sm:text-base"
                                    >
                                        {{ cat.category }}
                                    </h3>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-bold"
                                        :class="cat.badgeColor"
                                    >
                                        {{ cat.badge }}
                                    </span>
                                    <button
                                        v-if="isCustomizerMode"
                                        type="button"
                                        class="rounded p-1 text-zinc-400 hover:bg-emerald-100 hover:text-[#1B4D20] dark:hover:bg-zinc-700 dark:hover:text-white"
                                        title="Edit Klasifikasi Ini"
                                        @click.stop="
                                            openQuickEdit('category_' + idx)
                                        "
                                    >
                                        <Pencil class="h-3 w-3" />
                                    </button>
                                    <button
                                        v-if="
                                            isCustomizerMode &&
                                            categoriesList.length > 1
                                        "
                                        type="button"
                                        class="rounded p-1 text-zinc-400 hover:bg-rose-100 hover:text-rose-600 dark:hover:bg-zinc-700 dark:hover:text-rose-400"
                                        title="Hapus Klasifikasi Ini"
                                        @click.stop="deleteCategory(idx)"
                                    >
                                        <Trash2 class="h-3 w-3" />
                                    </button>
                                </div>
                            </div>

                            <ul class="mt-4 grid gap-2.5 sm:grid-cols-2">
                                <li
                                    v-for="(item, itemIdx) in cat.items"
                                    :key="itemIdx"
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

                    <!-- Tambah Klasifikasi Button -->
                    <div
                        v-if="isCustomizerMode"
                        class="mt-6 flex justify-center"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 px-5 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30 dark:text-[#52c25e]"
                            @click="addCategory"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Kategori Klasifikasi Data</span>
                        </button>
                    </div>
                </section>

                <!-- ========================================================= -->
                <!-- SECTION 3: TUJUAN PEMROSESAN (DRAGGABLE & REORDER)        -->
                <!-- ========================================================= -->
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
                                ? openQuickEdit('purposes_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('purposes_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Seksi</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-28' : ''"
                        >
                            {{
                                getSetting(
                                    'privacy_purposes_title',
                                    'Tujuan Pemrosesan Data Silsilah',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'privacy_purposes_desc',
                                    'Data yang dipercayakan kepada KWS hanya digunakan semata-mata untuk kepentingan pelestarian keluarga besar, antara lain:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Cards Grid 2 Columns -->
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div
                            v-for="(pur, idx) in purposesList"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="shadow-xs group relative flex items-start gap-3.5 rounded-2xl p-5 transition-all duration-300 sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-100/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : 'border border-zinc-100 bg-white hover:border-[#1B4D20]/40 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-800/60',
                                draggedCardType === 'purpose' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'purpose' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="onCardDragStart($event, 'purpose', idx)"
                            @dragover.prevent="
                                onCardDragOver($event, 'purpose', idx)
                            "
                            @dragleave="onCardDragLeave($event, 'purpose', idx)"
                            @drop="onCardDrop($event, 'purpose', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('purpose_' + idx)
                                    : null
                            "
                        >
                            <div
                                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <component
                                    :is="getIconComponent(pur.icon)"
                                    class="h-5 w-5"
                                />
                            </div>

                            <div class="flex-1">
                                <div
                                    class="flex items-center justify-between gap-2"
                                >
                                    <h3
                                        class="text-sm font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800]"
                                    >
                                        {{ pur.title }}
                                    </h3>

                                    <!-- Reorder & Action Controls -->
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
                                                movePurpose(idx, 'prev')
                                            "
                                        >
                                            <ChevronLeft class="h-3 w-3" />
                                        </button>
                                        <button
                                            type="button"
                                            :disabled="
                                                idx === purposesList.length - 1
                                            "
                                            class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                            title="Geser sesudah"
                                            @click.stop="
                                                movePurpose(idx, 'next')
                                            "
                                        >
                                            <ChevronRight class="h-3 w-3" />
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded p-0.5 text-zinc-400 hover:bg-emerald-100 hover:text-[#1B4D20] dark:hover:bg-zinc-700 dark:hover:text-white"
                                            title="Edit Tujuan Ini"
                                            @click.stop="
                                                openQuickEdit('purpose_' + idx)
                                            "
                                        >
                                            <Pencil class="h-3 w-3" />
                                        </button>
                                        <button
                                            v-if="purposesList.length > 1"
                                            type="button"
                                            class="rounded p-0.5 text-zinc-400 hover:bg-rose-100 hover:text-rose-600 dark:hover:bg-zinc-700 dark:hover:text-rose-400"
                                            title="Hapus Tujuan Ini"
                                            @click.stop="deletePurpose(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <p
                                    class="mt-1 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ pur.desc }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tambah Tujuan Button -->
                    <div
                        v-if="isCustomizerMode"
                        class="mt-6 flex justify-center"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 px-5 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30 dark:text-[#52c25e]"
                            @click="addPurpose"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Tujuan Pemrosesan Baru</span>
                        </button>
                    </div>
                </section>

                <!-- ========================================================= -->
                <!-- SECTION 4: HAK ANGGOTA (DRAGGABLE & REORDER)              -->
                <!-- ========================================================= -->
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
                                ? openQuickEdit('rights_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('rights_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Seksi</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-28' : ''"
                        >
                            {{
                                getSetting(
                                    'privacy_rights_title',
                                    'Hak-Hak Anda Selaku Anggota Keluarga',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'privacy_rights_desc',
                                    'Sesuai amanat undang-undang dan etika kekeluargaan KWS, Anda memiliki hak-hak penting berikut:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Rights List Stack -->
                    <div class="mt-6 space-y-3.5">
                        <div
                            v-for="(r, idx) in rightsList"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="shadow-2xs group relative flex items-start gap-3 rounded-2xl p-4 transition-all duration-300"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-100/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                    : 'border border-zinc-100 bg-zinc-50 hover:border-[#1B4D20]/40 dark:border-zinc-800 dark:bg-zinc-800/40',
                                draggedCardType === 'right' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'right' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="onCardDragStart($event, 'right', idx)"
                            @dragover.prevent="
                                onCardDragOver($event, 'right', idx)
                            "
                            @dragleave="onCardDragLeave($event, 'right', idx)"
                            @drop="onCardDrop($event, 'right', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('right_' + idx)
                                    : null
                            "
                        >
                            <span
                                class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-[#1B4D20] text-xs font-bold text-[#F5B800]"
                            >
                                {{ idx + 1 }}
                            </span>

                            <div class="flex-1">
                                <div
                                    class="flex items-center justify-between gap-2"
                                >
                                    <strong
                                        class="text-xs font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] sm:text-sm"
                                    >
                                        {{ r.title }}
                                    </strong>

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
                                            title="Geser ke atas"
                                            @click.stop="moveRight(idx, 'prev')"
                                        >
                                            <ChevronLeft class="h-3 w-3" />
                                        </button>
                                        <button
                                            type="button"
                                            :disabled="
                                                idx === rightsList.length - 1
                                            "
                                            class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                            title="Geser ke bawah"
                                            @click.stop="moveRight(idx, 'next')"
                                        >
                                            <ChevronRight class="h-3 w-3" />
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded p-0.5 text-zinc-400 hover:bg-emerald-100 hover:text-[#1B4D20] dark:hover:bg-zinc-700 dark:hover:text-white"
                                            title="Edit Hak Ini"
                                            @click.stop="
                                                openQuickEdit('right_' + idx)
                                            "
                                        >
                                            <Pencil class="h-3 w-3" />
                                        </button>
                                        <button
                                            v-if="rightsList.length > 1"
                                            type="button"
                                            class="rounded p-0.5 text-zinc-400 hover:bg-rose-100 hover:text-rose-600 dark:hover:bg-zinc-700 dark:hover:text-rose-400"
                                            title="Hapus Hak Ini"
                                            @click.stop="deleteRight(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <p
                                    class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ r.desc }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tambah Hak Button -->
                    <div
                        v-if="isCustomizerMode"
                        class="mt-6 flex justify-center"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 px-5 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30 dark:text-[#52c25e]"
                            @click="addRight"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Hak Anggota Baru</span>
                        </button>
                    </div>
                </section>

                <!-- ========================================================= -->
                <!-- SECTION 5: SALURAN KOMUNIKASI & KONTAK (DRAGGABLE CARDS)  -->
                <!-- ========================================================= -->
                <section
                    class="relative rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900/90 sm:p-10"
                >
                    <!-- Header Block with Dashed Border in Customizer Mode -->
                    <div
                        class="relative rounded-2xl p-4 transition-all"
                        :class="
                            isCustomizerMode
                                ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('contact_header')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('contact_header')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Judul Kontak</span>
                        </button>

                        <h2
                            class="text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                            :class="isCustomizerMode ? 'pr-28' : ''"
                        >
                            {{
                                getSetting(
                                    'privacy_contact_title',
                                    'Saluran Komunikasi Privasi Data',
                                )
                            }}
                        </h2>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{
                                getSetting(
                                    'privacy_contact_desc',
                                    'Apabila Anda memiliki pertanyaan, keberatan, atau ingin mengajukan permohonan koreksi data silsilah, silakan hubungi kami melalui saluran resmi berikut:',
                                )
                            }}
                        </p>
                    </div>

                    <!-- Cards Grid dengan Drag & Drop Reorder seperti di Tentang Kami -->
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div
                            v-for="(c, idx) in contactsList"
                            :key="idx"
                            :draggable="isCustomizerMode"
                            class="shadow-xs group relative flex flex-col justify-between overflow-hidden rounded-2xl p-5 transition-all duration-300 sm:p-6"
                            :class="[
                                isCustomizerMode
                                    ? 'cursor-grab border-2 border-dashed border-[#1B4D20] bg-emerald-50/30 hover:bg-emerald-100/50 dark:border-[#52c25e] dark:bg-emerald-950/30'
                                    : 'border border-zinc-200 bg-zinc-50/70 hover:-translate-y-0.5 hover:border-[#1B4D20]/40 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-800/50',
                                draggedCardType === 'contact' &&
                                draggedCardIdx === idx
                                    ? 'scale-[0.98] opacity-40'
                                    : '',
                                draggedCardType === 'contact' &&
                                dropTargetCardIdx === idx
                                    ? 'ring-2 ring-[#1B4D20] ring-offset-2 dark:ring-[#F5B800]'
                                    : '',
                            ]"
                            @dragstart="onCardDragStart($event, 'contact', idx)"
                            @dragover.prevent="
                                onCardDragOver($event, 'contact', idx)
                            "
                            @dragleave="onCardDragLeave($event, 'contact', idx)"
                            @drop="onCardDrop($event, 'contact', idx)"
                            @dragend="onCardDragEnd"
                            @click.stop="
                                isCustomizerMode
                                    ? openQuickEdit('contact_' + idx)
                                    : null
                            "
                        >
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
                                                    moveContact(idx, 'prev')
                                                "
                                            >
                                                <ChevronLeft class="h-3 w-3" />
                                            </button>
                                            <button
                                                type="button"
                                                :disabled="
                                                    idx ===
                                                    contactsList.length - 1
                                                "
                                                class="rounded p-0.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-25 dark:hover:bg-zinc-700 dark:hover:text-zinc-200"
                                                title="Geser posisi ke sesudah"
                                                @click.stop="
                                                    moveContact(idx, 'next')
                                                "
                                            >
                                                <ChevronRight class="h-3 w-3" />
                                            </button>
                                        </div>

                                        <!-- Icon Card Box -->
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4D20] text-[#F5B800] shadow-sm transition group-hover:scale-105 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                        >
                                            <component
                                                :is="getIconComponent(c.icon)"
                                                class="h-5 w-5"
                                            />
                                        </div>
                                    </div>

                                    <!-- Edit & Delete Action Buttons -->
                                    <div
                                        v-if="isCustomizerMode"
                                        class="flex items-center gap-1"
                                    >
                                        <button
                                            type="button"
                                            class="rounded p-1 text-zinc-400 hover:bg-emerald-100 hover:text-[#1B4D20] dark:hover:bg-zinc-700 dark:hover:text-white"
                                            title="Edit Saluran Ini"
                                            @click.stop="
                                                openQuickEdit('contact_' + idx)
                                            "
                                        >
                                            <Pencil class="h-3 w-3" />
                                        </button>
                                        <button
                                            v-if="contactsList.length > 1"
                                            type="button"
                                            class="rounded p-1 text-zinc-400 hover:bg-rose-100 hover:text-rose-600 dark:hover:bg-zinc-700 dark:hover:text-rose-400"
                                            title="Hapus Saluran Ini"
                                            @click.stop="deleteContact(idx)"
                                        >
                                            <Trash2 class="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div
                                        class="text-xs font-bold text-zinc-900 transition-colors group-hover:text-[#1B4D20] dark:text-white dark:group-hover:text-[#F5B800] sm:text-sm"
                                    >
                                        {{ c.title }}
                                    </div>
                                    <div
                                        class="mt-1 text-xs text-zinc-600 dark:text-zinc-400"
                                    >
                                        {{ c.value }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tambah Saluran Kontak Button in Customizer Mode -->
                    <div
                        v-if="isCustomizerMode"
                        class="mt-6 flex justify-center"
                    >
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-2xl border-2 border-dashed border-[#1B4D20] bg-emerald-50/40 px-5 py-2.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100/60 dark:border-[#52c25e] dark:bg-emerald-950/30 dark:text-[#52c25e]"
                            @click="addContact"
                        >
                            <Plus class="h-4 w-4" />
                            <span>Tambah Saluran Kontak Baru</span>
                        </button>
                    </div>

                    <!-- Bottom Action Links (CTA) with Dashed Border in Customizer Mode -->
                    <div
                        class="mt-8 flex flex-wrap items-center gap-3 rounded-2xl transition-all"
                        :class="
                            isCustomizerMode
                                ? 'group relative cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 p-4 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                                : ''
                        "
                        @click="
                            isCustomizerMode
                                ? openQuickEdit('contact_cta')
                                : null
                        "
                    >
                        <button
                            v-if="isCustomizerMode"
                            type="button"
                            class="pointer-events-none absolute right-3 top-3 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white opacity-0 shadow-md transition-all duration-200 hover:bg-[#123616] group-hover:pointer-events-auto group-hover:opacity-100 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click.stop="openQuickEdit('contact_cta')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Tombol Tautan</span>
                        </button>

                        <Link
                            :href="
                                getSetting('privacy_cta_contact_url', '/kontak')
                            "
                            class="inline-flex items-center gap-2 rounded-full bg-[#1B4D20] px-6 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#E5AC00] sm:text-sm"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>{{
                                getSetting(
                                    'privacy_cta_contact_text',
                                    'Hubungi Sekretariat Sekarang',
                                )
                            }}</span>
                        </Link>
                        <Link
                            :href="
                                getSetting(
                                    'privacy_cta_tos_url',
                                    '/ketentuan-layanan',
                                )
                            "
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                        >
                            <FileText class="h-4 w-4" />
                            <span>{{
                                getSetting(
                                    'privacy_cta_tos_text',
                                    'Baca Ketentuan Layanan',
                                )
                            }}</span>
                        </Link>
                    </div>
                </section>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- QUICK EDIT MODAL INTERAKTIF (TELEPORT KE BODY)            -->
        <!-- ========================================================= -->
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
                                        ✓ Editor Terbuka
                                    </span>
                                </div>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan langsung tersinkronisasi ke
                                    pratinjau & inspektor CMS.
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
                            <label
                                :for="'quick-' + field.key"
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                {{ field.label }}
                            </label>

                            <!-- Text Input -->
                            <input
                                v-if="field.type === 'text'"
                                :id="'quick-' + field.key"
                                type="text"
                                :value="quickEditValues[field.key] || ''"
                                :placeholder="field.placeholder"
                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                @input="
                                    (e) =>
                                        handleFieldInput(
                                            field.key,
                                            (e.target as HTMLInputElement)
                                                .value,
                                        )
                                "
                            />

                            <!-- Textarea Input -->
                            <textarea
                                v-else-if="field.type === 'textarea'"
                                :id="'quick-' + field.key"
                                rows="3"
                                :value="quickEditValues[field.key] || ''"
                                :placeholder="field.placeholder"
                                class="shadow-2xs w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-medium text-zinc-900 transition focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                @input="
                                    (e) =>
                                        handleFieldInput(
                                            field.key,
                                            (e.target as HTMLTextAreaElement)
                                                .value,
                                        )
                                "
                            />

                            <!-- Icon Selector -->
                            <div
                                v-else-if="field.type === 'icon'"
                                class="grid grid-cols-2 gap-2 sm:grid-cols-3"
                            >
                                <button
                                    v-for="opt in iconLibraryOptions"
                                    :key="opt.value"
                                    type="button"
                                    class="flex items-center gap-2.5 rounded-xl border p-2.5 text-left transition"
                                    :class="
                                        quickEditValues[field.key] === opt.value
                                            ? 'border-[#1B4D20] bg-emerald-50/60 ring-2 ring-[#1B4D20]/20 dark:border-[#F5B800] dark:bg-emerald-950/40'
                                            : 'border-zinc-200 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-800/80 dark:hover:border-zinc-700'
                                    "
                                    @click="
                                        handleFieldInput(field.key, opt.value)
                                    "
                                >
                                    <div
                                        class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                    >
                                        <component
                                            :is="opt.icon"
                                            class="h-4 w-4"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div
                                            class="truncate text-[11px] font-bold text-zinc-900 dark:text-white"
                                        >
                                            {{ opt.label }}
                                        </div>
                                    </div>
                                    <Check
                                        v-if="
                                            quickEditValues[field.key] ===
                                            opt.value
                                        "
                                        class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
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
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-[#F5B800] shadow-sm transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#E5AC00]"
                            @click="showQuickEditModal = false"
                        >
                            <Check class="h-4 w-4" />
                            <span>Selesai & Simpan Pratinjau</span>
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </PublicLayout>
</template>
