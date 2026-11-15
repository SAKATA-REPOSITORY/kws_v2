<script setup lang="ts">
import { useLocale } from '@/composables/useLocale';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowDown,
    ArrowUp,
    Check,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    Edit2,
    ExternalLink,
    GripVertical,
    HelpCircle,
    Loader2,
    MessageCircle,
    Pencil,
    Plus,
    Search,
    Trash2,
    X,
} from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const { t } = useLocale();
const page = usePage();

interface FaqItem {
    id: number;
    category: string;
    q: string;
    a: string;
    order?: number;
    is_published?: boolean;
}

const props = withDefaults(
    defineProps<{
        dbFaqs?: FaqItem[];
    }>(),
    {
        dbFaqs: () => [],
    },
);

const defaultFaqs: FaqItem[] = [
    // Kategori 1: Tentang Silsilah & Leluhur (1 - 4)
    {
        id: 1,
        category: 'Tentang Silsilah',
        q: 'Apa itu platform Silsilah Keluarga KWS?',
        a: 'Silsilah Keluarga KWS (Kumpulan Wargi Sukapura) adalah platform digital resmi yang mendokumentasikan pohon silsilah, garis keturunan darah, ikatan kekerabatan, dan catatan riwayat leluhur agung wargi Sukapura lintas generasi.',
        order: 1,
        is_published: true,
    },
    {
        id: 2,
        category: 'Tentang Silsilah',
        q: 'Siapa saja yang tergolong sebagai Wargi Sukapura?',
        a: 'Wargi Sukapura adalah seluruh keturunan garis darah dari para leluhur perintis dan trah keadipatian Sukapura, baik yang berdomisili di Tasikmalaya, Priangan, maupun yang telah merantau ke berbagai penjuru Nusantara dan mancanegara.',
        order: 2,
        is_published: true,
    },
    {
        id: 3,
        category: 'Tentang Silsilah',
        q: 'Mengapa arsip silsilah keluarga ini dialihkan ke bentuk digital?',
        a: 'Digitalisasi dilakukan untuk melindungi naskah fisik dari risiko kerusakan oleh waktu, mempermudah pelacakan silsilah bagi generasi muda, serta menjadi jembatan pemersatu silaturahmi yang dapat diakses kapan saja dan di mana saja.',
        order: 3,
        is_published: true,
    },
    {
        id: 4,
        category: 'Tentang Silsilah',
        q: 'Berapa banyak generasi leluhur yang saat ini terdokumentasi dalam sistem?',
        a: 'Basis data KWS saat ini mendokumentasikan lebih dari 4 generasi utama dengan ratusan wargi terverifikasi, mulai dari generasi leluhur perintis hingga generasi anak, cucu, cicit, dan generasi penerus masa kini.',
        order: 4,
        is_published: true,
    },

    // Kategori 2: Pendaftaran & Penambahan Anggota (5 - 9)
    {
        id: 5,
        category: 'Pendaftaran Anggota',
        q: 'Bagaimana jika nama saya atau keluarga inti belum tercantum di pohon silsilah?',
        a: 'Anda dapat mengajukan penambahan data dengan menghubungi pengurus silsilah melalui tombol "Chat WhatsApp Admin" atau formulir pendaftaran anggota. Pengurus akan meminta data silsilah penghubung (nama orang tua/kakek-nenek) untuk verifikasi penempatan garis keturunan keluarga.',
        order: 5,
        is_published: true,
    },
    {
        id: 6,
        category: 'Pendaftaran Anggota',
        q: 'Dokumen atau bukti apa yang diperlukan untuk verifikasi silsilah?',
        a: 'Untuk menjaga keaslian arsip, pengurus biasanya meminta salinan dokumen keluarga (seperti catatan silsilah turun-temurun keluarga), konfirmasi dari sesepuh keluarga Sukapura yang sudah terdaftar, atau buku silsilah cetak terdahulu.',
        order: 6,
        is_published: true,
    },
    {
        id: 7,
        category: 'Pendaftaran Anggota',
        q: 'Berapa lama proses verifikasi penambahan anggota baru ke diagram silsilah?',
        a: 'Proses peninjauan dan validasi oleh tim arsiparis paguyuban KWS biasanya memakan waktu 2 hingga 5 hari kerja tergantung kelengkapan data garis keturunan penghubung.',
        order: 7,
        is_published: true,
    },
    {
        id: 8,
        category: 'Pendaftaran Anggota',
        q: 'Apakah dikenakan biaya untuk mendaftarkan nama keluarga ke silsilah KWS?',
        a: 'Tidak ada biaya sama sekali (100% gratis). Layanan pendokumentasian silsilah ini merupakan inisiatif nirlaba dari paguyuban KWS untuk kepentingan silaturahmi seluruh keluarga besar Sukapura.',
        order: 8,
        is_published: true,
    },
    {
        id: 9,
        category: 'Pendaftaran Anggota',
        q: 'Bagaimana cara memperbarui atau memperbaiki kesalahan penulisan data anggota keluarga?',
        a: 'Jika terdapat salah eja nama, tanggal lahir, tempat wafat, atau gelar kehormatan, silakan laporkan ke admin dengan menyebutkan nama anggota yang bersangkutan beserta koreksi yang benar.',
        order: 9,
        is_published: true,
    },

    // Kategori 3: Membaca & Navigasi Diagram (10 - 13)
    {
        id: 10,
        category: 'Membaca Diagram',
        q: 'Bagaimana cara membaca susunan diagram pohon silsilah?',
        a: 'Pohon silsilah disusun secara vertikal hierarkis dari atas ke bawah. Generasi paling atas merupakan leluhur generasi awal, yang kemudian mengalir ke generasi anak, cucu, cicit, hingga generasi terkini dengan garis relasi yang jelas.',
        order: 10,
        is_published: true,
    },
    {
        id: 11,
        category: 'Membaca Diagram',
        q: 'Bagaimana cara mencari sanak saudara tertentu di dalam pohon silsilah?',
        a: 'Gunakan kolom pencarian di navbar atas atau tombol "Cari Anggota". Ketik nama lengkap atau nama panggilan, lalu pilih hasil yang muncul. Sistem akan langsung menyorot posisi anggota tersebut pada diagram beserta detail biografinya.',
        order: 11,
        is_published: true,
    },
    {
        id: 12,
        category: 'Membaca Diagram',
        q: 'Apakah saya bisa melihat biodata lengkap dan riwayat hidup seorang anggota keluarga?',
        a: 'Ya. Cukup klik pada kartu nama anggota keluarga di diagram pohon silsilah untuk membuka jendela modal yang menampilkan informasi lengkap seperti gelar, tempat & tanggal lahir, riwayat hidup, pasangan, dan daftar anak.',
        order: 12,
        is_published: true,
    },
    {
        id: 13,
        category: 'Membaca Diagram',
        q: 'Apakah diagram silsilah dapat dizoom dan digeser (pan & zoom)?',
        a: 'Ya. Anda dapat memperbesar (zoom in), memperkecil (zoom out), mereset posisi tampilan, atau menggeser layar secara leluasa baik menggunakan mouse di komputer maupun sentuhan jari di layar ponsel.',
        order: 13,
        is_published: true,
    },

    // Kategori 4: Privasi & Keamanan (14 - 17)
    {
        id: 14,
        category: 'Privasi & Keamanan',
        q: 'Apakah data pribadi dan kontak anggota keluarga aman dari akses publik?',
        a: 'Ya. KWS menerapkan standar privasi data ketat. Informasi sensitif seperti nomor identitas kependudukan, nomor telepon pribadi, dan alamat domisili tidak dipublikasikan secara terbuka dan hanya dapat diakses oleh pengurus berwenang.',
        order: 14,
        is_published: true,
    },
    {
        id: 15,
        category: 'Privasi & Keamanan',
        q: 'Siapa saja yang memiliki hak akses untuk mengedit data silsilah?',
        a: 'Hanya pengurus dan admin arsiparis terverifikasi yang memiliki kredensial akun khusus yang dapat menambah, mengubah, atau menghapus entri silsilah untuk menjamin keaslian sejarah.',
        order: 15,
        is_published: true,
    },
    {
        id: 16,
        category: 'Privasi & Keamanan',
        q: 'Bagaimana KWS mengamankan data dari kehilangan atau kerusakan server?',
        a: 'Data silsilah dicadangkan secara berkala (automated cloud backup) ke server terenkripsi yang aman dengan sistem pemulihan data untuk memastikan catatan sejarah keluarga tidak pernah hilang.',
        order: 16,
        is_published: true,
    },
    {
        id: 17,
        category: 'Privasi & Keamanan',
        q: 'Apakah nama anggota keluarga yang telah wafat memiliki penanda khusus?',
        a: 'Ya, pada detail biodata anggota dicantumkan status kehidupan, tanggal/tahun wafat, serta lokasi makam keluarga jika informasinya telah terarsip oleh pihak keluarga.',
        order: 17,
        is_published: true,
    },

    // Kategori 5: Layanan, Foto & Komunitas (18 - 20)
    {
        id: 18,
        category: 'Layanan & Foto',
        q: 'Bagaimana cara menambahkan foto profil atau foto kenangan keluarga?',
        a: 'Anda dapat mengirimkan file foto digital dengan resolusi baik ke WhatsApp Admin KWS atau email arsip resmi kami, disertai keterangan nama wargi dan nomor generasi yang bersangkutan.',
        order: 18,
        is_published: true,
    },
    {
        id: 19,
        category: 'Layanan & Foto',
        q: 'Apakah KWS menyelenggarakan pertemuan silaturahmi wargi (halal bihalal)?',
        a: 'Ya, paguyuban KWS secara berkala menyelenggarakan agenda pertemuan rutin, napak tilas makam leluhur Sukapura, dan halal bihalal tahunan yang informasinya diumumkan melalui platform ini dan grup keluarga.',
        order: 19,
        is_published: true,
    },
    {
        id: 20,
        category: 'Layanan & Foto',
        q: 'Ke mana saya dapat menghubungi pengurus jika ada pertanyaan di luar daftar ini?',
        a: 'Anda dapat langsung menekan tombol "Chat WhatsApp Admin" di halaman kontak, mengirim pesan melalui widget laporan kendala di pojok kiri bawah, atau menghubungi sekretariat Kumpulan Wargi Sukapura.',
        order: 20,
        is_published: true,
    },
];

// ==========================================
// CMS SETTINGS & LIVE CUSTOMIZER SYNC
// ==========================================
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);
const customizerOverrides = ref<Record<string, any>>({});

const isSuperAdmin = computed(() => {
    const user = (page.props.auth as any)?.user;
    return Boolean(
        user &&
        (user.role === 'superadmin' || user.role?.value === 'superadmin'),
    );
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

const canManageFaq = computed(() => isCustomizerMode.value);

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

onBeforeUnmount(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('message', handleCustomizerMessage);
    }
});

// ==========================================
// DYNAMIC FAQS & CATEGORIES
// ==========================================
const localFaqs = ref<FaqItem[]>([
    ...(props.dbFaqs && props.dbFaqs.length > 0 ? props.dbFaqs : defaultFaqs),
]);

watch(
    () => props.dbFaqs,
    (newVal) => {
        if (newVal && newVal.length > 0) {
            localFaqs.value = [...newVal];
        }
    },
    { deep: true },
);

const allFaqs = computed<FaqItem[]>(() => localFaqs.value);

const availableCategories = computed(() => {
    const cats = new Set<string>();
    allFaqs.value.forEach((f) => {
        if (f.category && f.category.trim()) {
            cats.add(f.category.trim());
        }
    });
    return ['Semua', ...Array.from(cats)];
});

const selectedCategory = ref('Semua');
const searchQuery = ref('');
const openFaqId = ref<number | null>(null);

// Reset category if selectedCategory is not in availableCategories
watch(availableCategories, (newCats) => {
    if (!newCats.includes(selectedCategory.value)) {
        selectedCategory.value = 'Semua';
    }
});

function toggleFaq(id: number) {
    openFaqId.value = openFaqId.value === id ? null : id;
}

function getCategoryCount(cat: string): number {
    if (cat === 'Semua') {
        return allFaqs.value.length;
    }
    return allFaqs.value.filter((f) => f.category === cat).length;
}

const filteredFaqs = computed(() => {
    let result = allFaqs.value;

    if (selectedCategory.value !== 'Semua') {
        result = result.filter((f) => f.category === selectedCategory.value);
    }

    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        result = result.filter(
            (f) =>
                f.q.toLowerCase().includes(q) ||
                f.a.toLowerCase().includes(q) ||
                f.category.toLowerCase().includes(q),
        );
    }

    return result;
});

// Sectioning (Paginasi per 10 data FAQ)
const perSection = 10;
const activeSection = ref(1);

const totalSections = computed(() => {
    return Math.ceil(filteredFaqs.value.length / perSection) || 1;
});

watch([selectedCategory, searchQuery], () => {
    activeSection.value = 1;
    openFaqId.value = null;
});

watch(totalSections, (newTotal) => {
    if (activeSection.value > newTotal) {
        activeSection.value = newTotal;
    }
});

const paginatedFaqs = computed(() => {
    const start = (activeSection.value - 1) * perSection;
    return filteredFaqs.value.slice(start, start + perSection);
});

const sectionStartIndex = computed(() => {
    if (filteredFaqs.value.length === 0) {
        return 0;
    }
    return (activeSection.value - 1) * perSection + 1;
});

const sectionEndIndex = computed(() => {
    return Math.min(
        activeSection.value * perSection,
        filteredFaqs.value.length,
    );
});

function getSectionRange(sec: number): string {
    const start = (sec - 1) * perSection + 1;
    const end = Math.min(sec * perSection, filteredFaqs.value.length);
    return `${start}–${end}`;
}

function goToSection(sec: number) {
    if (sec >= 1 && sec <= totalSections.value) {
        activeSection.value = sec;
        openFaqId.value = null;
        scrollToFaqTop();
    }
}

function scrollToFaqTop() {
    const el = document.getElementById('faq-list-container');
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// ==========================================
// DRAG & DROP AND REORDERING FAQS
// ==========================================
const draggedFaqId = ref<number | null>(null);
const dropTargetFaqId = ref<number | null>(null);
const isDraggingFaq = ref(false);

function onFaqDragStart(e: DragEvent, faq: FaqItem) {
    if (!canManageFaq.value) return;
    draggedFaqId.value = faq.id;
    isDraggingFaq.value = true;
    if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', String(faq.id));
    }
}

function onFaqDragOver(e: DragEvent, faq: FaqItem) {
    if (!canManageFaq.value || draggedFaqId.value === null) return;
    if (draggedFaqId.value === faq.id) return;
    dropTargetFaqId.value = faq.id;
}

function onFaqDragEnd() {
    draggedFaqId.value = null;
    dropTargetFaqId.value = null;
    isDraggingFaq.value = false;
}

function onFaqDrop(e: DragEvent, targetFaq: FaqItem) {
    if (!canManageFaq.value || draggedFaqId.value === null) return;
    const sourceId = draggedFaqId.value;
    const targetId = targetFaq.id;
    if (sourceId === targetId) {
        onFaqDragEnd();
        return;
    }

    const sourceIndex = localFaqs.value.findIndex((f) => f.id === sourceId);
    const targetIndex = localFaqs.value.findIndex((f) => f.id === targetId);

    if (sourceIndex === -1 || targetIndex === -1) {
        onFaqDragEnd();
        return;
    }

    const item = localFaqs.value.splice(sourceIndex, 1)[0];
    localFaqs.value.splice(targetIndex, 0, item);

    localFaqs.value.forEach((f, idx) => {
        f.order = idx + 1;
    });

    onFaqDragEnd();
    persistFaqOrder();
}

function moveFaq(faq: FaqItem, direction: 'up' | 'down') {
    if (!canManageFaq.value) return;
    const currentLocalIdx = localFaqs.value.findIndex((f) => f.id === faq.id);
    if (currentLocalIdx === -1) return;

    const currentFilteredIdx = filteredFaqs.value.findIndex(
        (f) => f.id === faq.id,
    );
    if (currentFilteredIdx === -1) return;

    const targetFilteredIdx =
        direction === 'up' ? currentFilteredIdx - 1 : currentFilteredIdx + 1;
    if (targetFilteredIdx < 0 || targetFilteredIdx >= filteredFaqs.value.length)
        return;

    const targetFaq = filteredFaqs.value[targetFilteredIdx];
    const targetLocalIdx = localFaqs.value.findIndex(
        (f) => f.id === targetFaq.id,
    );
    if (targetLocalIdx === -1) return;

    const item = localFaqs.value.splice(currentLocalIdx, 1)[0];
    localFaqs.value.splice(targetLocalIdx, 0, item);

    localFaqs.value.forEach((f, idx) => {
        f.order = idx + 1;
    });

    persistFaqOrder();
}

function isFirstFaq(faq: FaqItem): boolean {
    const idx = filteredFaqs.value.findIndex((f) => f.id === faq.id);
    return idx <= 0;
}

function isLastFaq(faq: FaqItem): boolean {
    const idx = filteredFaqs.value.findIndex((f) => f.id === faq.id);
    return idx === -1 || idx === filteredFaqs.value.length - 1;
}

async function persistFaqOrder() {
    if (!canManageFaq.value) return;
    const orderIds = localFaqs.value.map((f) => f.id);
    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';
        const reorderUrl =
            typeof route === 'function'
                ? route('superadmin.faq.reorder')
                : '/superadmin/faq/reorder';

        const res = await fetch(reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ order: orderIds }),
        });
        if (res.ok) {
            showToast('Urutan pertanyaan (FAQ) berhasil diperbarui!');
        } else {
            showToast('Gagal menyimpan urutan FAQ ke server.', 'error');
        }
    } catch {
        showToast('Gagal menyimpan urutan FAQ ke server.', 'error');
    }
}

// Dynamic texts
const dynamicTitle = computed(() =>
    getSetting('faq_title', 'Pertanyaan yang Sering Diajukan (FAQ)'),
);

const dynamicDescription = computed(() => {
    const raw = getSetting('faq_description');
    if (raw) {
        return raw.replace('{count}', String(allFaqs.value.length));
    }
    return `Temukan ${allFaqs.value.length} panduan dan jawaban lengkap seputar silsilah leluhur Sukapura, pendaftaran anggota baru, pembacaan diagram pohon keluarga, privasi data, dan kegiatan paguyuban.`;
});

// Dynamic Bottom CTA
const ctaBadge = computed(() => getSetting('faq_cta_badge', 'Layanan Anggota'));
const ctaTitle = computed(() =>
    getSetting('faq_cta_title', 'Tambahkan Anggota Keluarga Anda!'),
);
const ctaDesc = computed(() =>
    getSetting(
        'faq_cta_desc',
        'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.',
    ),
);
const ctaBtn1Text = computed(() =>
    getSetting('faq_cta_btn1_text', 'Chat WhatsApp Admin'),
);
const ctaBtn2Text = computed(() =>
    getSetting('faq_cta_btn2_text', 'Kirim Arsip via Email'),
);
const ctaBtn2Url = computed(() => {
    const specificUrl = getSetting('faq_cta_btn2_url');
    if (
        specificUrl &&
        (specificUrl.startsWith('http://') ||
            specificUrl.startsWith('https://') ||
            specificUrl.startsWith('mailto:'))
    ) {
        return specificUrl;
    }
    if (specificUrl && specificUrl.startsWith('/')) {
        return specificUrl;
    }
    const email =
        specificUrl ||
        getSetting('contact_email') ||
        'sekretariat@silsilahkws.id';
    const subject =
        getSetting('faq_cta_btn2_subject') ||
        'Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS';
    const body =
        getSetting('faq_cta_btn2_body') ||
        'Halo Pengurus Kumpulan Wargi Sukapura (KWS),\n\nSaya ingin mengajukan arsip dan verifikasi penambahan data anggota keluarga ke dalam diagram silsilah digital.\n\nBerikut informasi ringkas keluarga kami:\n- Nama Lengkap Pemohon:\n- Nama Ayah / Kakek:\n- Jalur Trah / Daerah Asal:\n- No. Kontak / WhatsApp:\n\nMohon petunjuk untuk proses verifikasi dokumen dan piagam selanjutnya.\n\nHatur nuhun / Terima kasih.';
    return `mailto:${email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
});

const whatsappUrl = computed(() => {
    const specificUrl = getSetting('faq_cta_btn1_url');
    if (
        specificUrl &&
        (specificUrl.startsWith('http://') ||
            specificUrl.startsWith('https://'))
    ) {
        return specificUrl;
    }
    const phone = (
        specificUrl ||
        getSetting('contact_whatsapp') ||
        getSetting('contact_phone') ||
        ''
    ).replace(/\D/g, '');
    const template =
        getSetting('faq_cta_btn1_message') ||
        getSetting('faq_cta_wa_template') ||
        'Halo Pengurus KWS, saya ingin bertanya seputar silsilah keluarga Sukapura.';
    if (phone) {
        return `https://wa.me/${phone}?text=${encodeURIComponent(template)}`;
    }
    return `https://wa.me/?text=${encodeURIComponent(template)}`;
});

// ==========================================
// QUICK EDIT MODAL & LIVE CMS HIGHLIGHT
// ==========================================
interface QuickEditField {
    key: string;
    label: string;
    type: 'text' | 'textarea';
    value: string;
    placeholder?: string;
}

const showQuickEditModal = ref(false);
const quickEditTitle = ref('');
const quickEditFields = ref<QuickEditField[]>([]);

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
            },
            '*',
        );
    }
}

function openQuickEdit(section: string) {
    if (!isCustomizerMode.value) return;

    if (section === 'faq_hero') {
        quickEditTitle.value = 'Header Halaman FAQ';
        quickEditFields.value = [
            {
                key: 'faq_title',
                label: 'Judul Utama FAQ',
                type: 'text',
                value: getSetting(
                    'faq_title',
                    'Pertanyaan yang Sering Diajukan (FAQ)',
                ),
                placeholder: 'Pertanyaan yang Sering Diajukan (FAQ)',
            },
            {
                key: 'faq_description',
                label: 'Deskripsi Pengantar FAQ',
                type: 'textarea',
                value: getSetting(
                    'faq_description',
                    'Temukan jawaban seputar pendaftaran anggota keluarga, penelusuran garis keturunan, dan privasi data silsilah KWS.',
                ),
                placeholder: 'Temukan jawaban seputar...',
            },
        ];
        notifyCustomizer('faq_title');
        showQuickEditModal.value = true;
    } else if (section === 'faq_cta') {
        quickEditTitle.value = 'Layanan & Bantuan Anggota';
        quickEditFields.value = [
            {
                key: 'faq_cta_badge',
                label: 'Badge Layanan',
                type: 'text',
                value: getSetting('faq_cta_badge', 'Layanan Anggota'),
                placeholder: 'Contoh: Layanan Anggota',
            },
            {
                key: 'faq_cta_title',
                label: 'Judul Ajakan',
                type: 'text',
                value: getSetting(
                    'faq_cta_title',
                    'Tambahkan Anggota Keluarga Anda!',
                ),
                placeholder: 'Contoh: Tambahkan Anggota Keluarga Anda!',
            },
            {
                key: 'faq_cta_desc',
                label: 'Deskripsi Layanan',
                type: 'textarea',
                value: getSetting(
                    'faq_cta_desc',
                    'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.',
                ),
                placeholder: 'Deskripsi ajakan...',
            },
            {
                key: 'faq_cta_btn1_text',
                label: 'Teks Tombol WhatsApp',
                type: 'text',
                value: getSetting('faq_cta_btn1_text', 'Chat WhatsApp Admin'),
                placeholder: 'Contoh: Chat WhatsApp Admin',
            },
            {
                key: 'faq_cta_btn1_url',
                label: 'Nomor WhatsApp / Tautan WhatsApp (Opsional)',
                type: 'text',
                value: getSetting('faq_cta_btn1_url', ''),
                placeholder:
                    'Kosongkan jika menggunakan nomor WhatsApp utama KWS',
            },
            {
                key: 'faq_cta_btn2_text',
                label: 'Teks Tombol Kedua (Email / Tautan)',
                type: 'text',
                value: getSetting('faq_cta_btn2_text', 'Kirim Arsip via Email'),
                placeholder: 'Contoh: Kirim Arsip via Email',
            },
            {
                key: 'faq_cta_btn2_url',
                label: 'Alamat Email / Tautan Tombol Kedua (Opsional)',
                type: 'text',
                value: getSetting('faq_cta_btn2_url', ''),
                placeholder: 'Kosongkan jika menggunakan email sekretariat KWS',
            },
        ];
        notifyCustomizer('faq_cta_title');
        showQuickEditModal.value = true;
    }
}

function onQuickFieldChange(key: string, value: string) {
    customizerOverrides.value[key] = value;
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_FIELD_CHANGE',
                key,
                value,
            },
            '*',
        );
    }
}

// ==========================================
// MODAL & CRUD ACTIONS
// ==========================================
const showModal = ref(false);
const isEditing = ref(false);
const editingId = ref<number | null>(null);
const isSubmitting = ref(false);
const formError = ref('');

const modalForm = ref({
    category: '',
    customCategory: '',
    isCustomCategory: false,
    question: '',
    answer: '',
    order: 1,
    is_published: true,
});

// Toast notification
const toastMessage = ref('');
const toastType = ref<'success' | 'error'>('success');
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function showToast(msg: string, type: 'success' | 'error' = 'success') {
    toastMessage.value = msg;
    toastType.value = type;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastMessage.value = '';
    }, 4000);
}

function openAddModal() {
    if (!canManageFaq.value) return;
    isEditing.value = false;
    editingId.value = null;
    formError.value = '';

    const firstCat =
        availableCategories.value.find((c) => c !== 'Semua') ||
        'Tentang Silsilah';

    modalForm.value = {
        category: firstCat,
        customCategory: '',
        isCustomCategory: false,
        question: '',
        answer: '',
        order: allFaqs.value.length + 1,
        is_published: true,
    };
    showModal.value = true;
}

function openEditModal(faq: FaqItem) {
    if (!canManageFaq.value) return;
    isEditing.value = true;
    editingId.value = faq.id;
    formError.value = '';

    const isExistingCat = availableCategories.value.includes(faq.category);

    modalForm.value = {
        category: isExistingCat ? faq.category : '__new__',
        customCategory: isExistingCat ? '' : faq.category,
        isCustomCategory: !isExistingCat,
        question: faq.q,
        answer: faq.a,
        order: faq.order ?? faq.id,
        is_published: faq.is_published ?? true,
    };
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    isEditing.value = false;
    editingId.value = null;
    formError.value = '';
}

function onCategorySelectChange(e: Event) {
    const val = (e.target as HTMLSelectElement).value;
    if (val === '__new__') {
        modalForm.value.isCustomCategory = true;
        modalForm.value.category = '__new__';
    } else {
        modalForm.value.isCustomCategory = false;
        modalForm.value.category = val;
    }
}

function submitFaqModal() {
    if (!canManageFaq.value) return;
    formError.value = '';

    const finalCategory = modalForm.value.isCustomCategory
        ? modalForm.value.customCategory.trim()
        : modalForm.value.category.trim();

    if (!finalCategory) {
        formError.value = 'Silakan pilih atau masukkan kategori pertanyaan.';
        return;
    }
    if (!modalForm.value.question.trim()) {
        formError.value = 'Pertanyaan wajib diisi.';
        return;
    }
    if (!modalForm.value.answer.trim()) {
        formError.value = 'Jawaban wajib diisi.';
        return;
    }

    isSubmitting.value = true;

    const payload = {
        category: finalCategory,
        question: modalForm.value.question.trim(),
        answer: modalForm.value.answer.trim(),
        order: Number(modalForm.value.order) || 1,
        is_published: Boolean(modalForm.value.is_published),
    };

    if (isEditing.value && editingId.value) {
        router.put(route('superadmin.faq.update', editingId.value), payload, {
            preserveScroll: true,
            onSuccess: () => {
                isSubmitting.value = false;
                closeModal();
                showToast('Pertanyaan (FAQ) berhasil diperbarui!');
            },
            onError: (errs) => {
                isSubmitting.value = false;
                formError.value =
                    Object.values(errs)[0] || 'Gagal menyimpan pembaruan FAQ.';
            },
        });
    } else {
        router.post(route('superadmin.faq.store'), payload, {
            preserveScroll: true,
            onSuccess: () => {
                isSubmitting.value = false;
                closeModal();
                showToast('Pertanyaan (FAQ) baru berhasil ditambahkan!');
            },
            onError: (errs) => {
                isSubmitting.value = false;
                formError.value =
                    Object.values(errs)[0] ||
                    'Gagal menambahkan pertanyaan FAQ.';
            },
        });
    }
}

// Delete Confirmation
const showDeleteModal = ref(false);
const itemToDelete = ref<FaqItem | null>(null);
const isDeleting = ref(false);

function confirmDeleteFaq(faq: FaqItem) {
    if (!canManageFaq.value) return;
    itemToDelete.value = faq;
    showDeleteModal.value = true;
}

function cancelDelete() {
    itemToDelete.value = null;
    showDeleteModal.value = false;
    isDeleting.value = false;
}

function executeDeleteFaq() {
    if (!canManageFaq.value || !itemToDelete.value) return;

    isDeleting.value = true;
    router.delete(route('superadmin.faq.destroy', itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            isDeleting.value = false;
            cancelDelete();
            showToast('Pertanyaan (FAQ) berhasil dihapus.');
        },
        onError: () => {
            isDeleting.value = false;
            showToast('Gagal menghapus pertanyaan FAQ.', 'error');
        },
    });
}
</script>

<template>
    <PublicLayout :title="t('nav_faq')" :has-hero="false">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-10">
            <!-- Toast Notification Floating -->
            <transition
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 translate-y-3 scale-95"
                enter-to-class="opacity-100 translate-y-0 scale-100"
                leave-active-class="transition duration-200 ease-in"
                leave-from-class="opacity-100 translate-y-0 scale-100"
                leave-to-class="opacity-0 translate-y-2 scale-95"
            >
                <div
                    v-if="toastMessage"
                    class="fixed bottom-6 right-6 z-50 flex items-center gap-3 rounded-2xl px-5 py-3.5 shadow-2xl"
                    :class="[
                        toastType === 'success'
                            ? 'border border-emerald-500/40 bg-[#1B4D20] text-[#F5B800] dark:bg-[#123616]'
                            : 'border border-red-500/40 bg-red-700 text-white',
                    ]"
                >
                    <Check
                        v-if="toastType === 'success'"
                        class="h-5 w-5 shrink-0"
                    />
                    <AlertCircle v-else class="h-5 w-5 shrink-0" />
                    <span class="text-xs font-bold sm:text-sm">{{
                        toastMessage
                    }}</span>
                </div>
            </transition>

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
                    {{ t('nav_faq') }}
                </span>
            </nav>

            <!-- Superadmin / Customizer Mode Management Bar -->
            <div
                v-if="canManageFaq"
                class="mb-6 flex flex-wrap items-center justify-between gap-3.5 rounded-3xl border border-emerald-300/80 bg-gradient-to-r from-emerald-50 via-white to-emerald-50/70 p-4 shadow-sm dark:border-emerald-800/60 dark:from-emerald-950/40 dark:via-zinc-900 dark:to-emerald-950/20"
            >
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-[#1B4D20] text-[#F5B800] shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]"
                    >
                        <HelpCircle class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="text-xs font-black uppercase tracking-wider text-[#1B4D20] dark:text-[#52c25e]"
                            >
                                Mode Pengelolaan FAQ Aktif
                            </span>
                            <span
                                class="rounded-full bg-emerald-200/80 px-2.5 py-0.5 text-[10px] font-extrabold text-emerald-900 dark:bg-emerald-900/60 dark:text-emerald-200"
                            >
                                {{ allFaqs.length }} Pertanyaan
                            </span>
                        </div>
                        <p
                            class="text-[11px] text-zinc-600 dark:text-zinc-300 sm:text-xs"
                        >
                            Tambahkan pertanyaan baru atau kelola daftar tanya
                            jawab langsung dari halaman ini.
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-2xl bg-[#1B4D20] px-4 py-2 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] hover:shadow-lg active:scale-95 dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#dfa600]"
                        @click="openAddModal"
                    >
                        <Plus class="h-4 w-4" />
                        <span>+ Tambah Pertanyaan (FAQ)</span>
                    </button>
                    <a
                        :href="route('superadmin.faq.index')"
                        target="_blank"
                        class="shadow-xs inline-flex items-center gap-1.5 rounded-2xl border border-emerald-300 bg-white px-3 py-2 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-50 active:scale-95 dark:border-emerald-800 dark:bg-zinc-900 dark:text-emerald-300 dark:hover:bg-zinc-800"
                    >
                        <span>Master FAQ</span>
                        <ExternalLink class="h-3.5 w-3.5" />
                    </a>
                </div>
            </div>

            <!-- Hero Header Box -->
            <div
                class="relative mb-8 rounded-3xl p-6 shadow-xl transition-all duration-200 sm:p-10"
                :class="[
                    isCustomizerMode
                        ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                        : 'border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900/90',
                ]"
                @click="isCustomizerMode ? openQuickEdit('faq_hero') : null"
            >
                <!-- Quick Edit Pill in Live Customizer Mode -->
                <div
                    v-if="isCustomizerMode"
                    class="absolute -top-3.5 right-6 z-30"
                >
                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3.5 py-1 text-xs font-bold text-white shadow-md ring-2 ring-white transition hover:scale-105 active:scale-95 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        @click.stop="openQuickEdit('faq_hero')"
                    >
                        <Pencil class="h-3 w-3" />
                        <span>Edit Header FAQ</span>
                    </button>
                </div>

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h1
                            class="text-2xl font-black tracking-tight text-[#1B4D20] dark:text-white sm:text-4xl"
                        >
                            {{ dynamicTitle }}
                        </h1>

                        <p
                            class="mt-2 max-w-3xl text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                        >
                            {{ dynamicDescription }}
                        </p>
                    </div>

                    <button
                        v-if="canManageFaq"
                        type="button"
                        class="hidden shrink-0 items-center gap-1.5 rounded-2xl bg-[#1B4D20] px-4 py-2.5 text-xs font-bold text-[#F5B800] shadow transition hover:bg-[#123616] active:scale-95 sm:inline-flex"
                        @click.stop="openAddModal"
                    >
                        <Plus class="h-4 w-4" />
                        <span>+ Tambah Pertanyaan</span>
                    </button>
                </div>

                <!-- Search Input Box -->
                <div class="relative mt-6 max-w-3xl">
                    <Search
                        class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari pertanyaan atau kata kunci (contoh: daftar, generasi, foto, privasi)..."
                        class="w-full rounded-2xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-10 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800] sm:text-sm"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200"
                        @click="searchQuery = ''"
                    >
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <!-- Category Filter Buttons (100% Dynamic from active FAQs) -->
                <div class="mt-4 flex flex-wrap gap-2">
                    <button
                        v-for="cat in availableCategories"
                        :key="cat"
                        type="button"
                        class="rounded-xl border px-3 py-1.5 text-xs font-semibold transition active:scale-95"
                        :class="[
                            selectedCategory === cat
                                ? 'border-[#1B4D20] bg-[#1B4D20] text-[#F5B800] shadow-sm dark:border-[#52c25e] dark:bg-[#1B4D20] dark:text-[#F5B800]'
                                : 'border-zinc-200 bg-zinc-50 text-zinc-700 hover:border-zinc-300 hover:bg-[#EEF3EE] dark:border-zinc-800 dark:bg-zinc-800/80 dark:text-zinc-300',
                        ]"
                        @click="selectedCategory = cat"
                    >
                        {{ cat }}
                        <span class="ml-1 text-[11px] opacity-80"
                            >({{ getCategoryCount(cat) }})</span
                        >
                    </button>
                </div>
            </div>

            <!-- FAQs List Accordion -->
            <div id="faq-list-container" class="mt-8 scroll-mt-24">
                <!-- Result Count -->
                <div
                    class="mb-4 flex flex-col gap-2 px-1 text-xs text-zinc-500 dark:text-zinc-400 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="flex flex-wrap items-center gap-2">
                        <span>
                            Menampilkan
                            <strong
                                class="font-bold text-zinc-900 dark:text-white"
                            >
                                <template v-if="totalSections > 1">
                                    {{ sectionStartIndex }}–{{
                                        sectionEndIndex
                                    }}
                                </template>
                                <template v-else>
                                    {{ filteredFaqs.length }}
                                </template>
                            </strong>
                            <template v-if="totalSections > 1">
                                dari total
                                <strong
                                    class="font-bold text-zinc-900 dark:text-white"
                                >
                                    {{ filteredFaqs.length }}
                                </strong>
                            </template>
                            pertanyaan
                        </span>
                    </div>
                    <button
                        v-if="selectedCategory !== 'Semua' || searchQuery"
                        type="button"
                        class="self-start font-bold text-[#1B4D20] hover:underline dark:text-[#F5B800] sm:self-auto"
                        @click="
                            selectedCategory = 'Semua';
                            searchQuery = '';
                        "
                    >
                        Reset Filter
                    </button>
                </div>

                <!-- Empty State -->
                <div
                    v-if="filteredFaqs.length === 0"
                    class="rounded-3xl border border-zinc-200 bg-white p-8 text-center dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <HelpCircle class="mx-auto h-8 w-8 text-zinc-400" />
                    <p
                        class="mt-2 text-sm font-bold text-zinc-700 dark:text-zinc-300"
                    >
                        Tidak ada pertanyaan yang cocok dengan pencarian "{{
                            searchQuery
                        }}"
                    </p>
                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                        Coba gunakan kata kunci lain atau tambahkan pertanyaan
                        baru jika belum terdaftar.
                    </p>
                    <div
                        class="mt-4 flex flex-wrap items-center justify-center gap-2"
                    >
                        <button
                            type="button"
                            class="rounded-full bg-[#1B4D20] px-4 py-2 text-xs font-bold text-[#F5B800] shadow transition hover:bg-[#123616]"
                            @click="
                                searchQuery = '';
                                selectedCategory = 'Semua';
                            "
                        >
                            Tampilkan Semua Pertanyaan
                        </button>
                        <button
                            v-if="canManageFaq"
                            type="button"
                            class="rounded-full border border-emerald-300 bg-emerald-50 px-4 py-2 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100 dark:border-emerald-800 dark:bg-zinc-800 dark:text-emerald-300"
                            @click="openAddModal"
                        >
                            + Tambah Pertanyaan Sekarang
                        </button>
                    </div>
                </div>

                <!-- Accordion Items -->
                <div v-else class="space-y-3">
                    <div
                        v-for="(faq, index) in paginatedFaqs"
                        :key="faq.id"
                        :draggable="canManageFaq"
                        class="shadow-xs overflow-hidden rounded-2xl border transition-all duration-300"
                        :class="[
                            dropTargetFaqId === faq.id
                                ? 'scale-[1.005] border-[#1B4D20] bg-emerald-50/40 ring-2 ring-[#1B4D20]/40 dark:bg-emerald-950/20'
                                : draggedFaqId === faq.id
                                  ? 'border-dashed border-emerald-400 opacity-40'
                                  : openFaqId === faq.id
                                    ? 'border-[#1B4D20]/40 bg-white shadow-md dark:border-[#52c25e]/40 dark:bg-zinc-900'
                                    : 'border-zinc-200 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900/70 dark:hover:border-zinc-700',
                        ]"
                        @dragstart="onFaqDragStart($event, faq)"
                        @dragover.prevent="onFaqDragOver($event, faq)"
                        @drop.prevent="onFaqDrop($event, faq)"
                        @dragend="onFaqDragEnd"
                    >
                        <button
                            type="button"
                            class="flex w-full cursor-pointer items-center justify-between gap-3 px-5 py-4 text-left font-bold text-zinc-900 transition hover:bg-zinc-50/70 dark:text-white dark:hover:bg-zinc-800/50"
                            :aria-expanded="openFaqId === faq.id"
                            @click="toggleFaq(faq.id)"
                        >
                            <div class="flex items-center gap-2 sm:gap-3">
                                <!-- Drag Handle for Superadmin -->
                                <div
                                    v-if="canManageFaq"
                                    class="-ml-1 cursor-grab rounded-md p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-[#1B4D20] active:cursor-grabbing dark:hover:bg-zinc-800"
                                    title="Tahan dan geser untuk mengubah urutan"
                                    @click.stop
                                >
                                    <GripVertical class="h-4 w-4" />
                                </div>

                                <span
                                    class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#1B4D20]/10 text-xs font-bold text-[#1B4D20] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                                >
                                    {{
                                        (activeSection - 1) * perSection +
                                        index +
                                        1
                                    }}
                                </span>
                                <div>
                                    <span
                                        class="text-xs font-bold text-zinc-900 dark:text-white sm:text-sm"
                                    >
                                        {{ faq.q }}
                                    </span>
                                    <span
                                        class="ml-2 hidden rounded-full bg-zinc-100 px-2 py-0.5 text-[10px] font-semibold text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400 sm:inline"
                                    >
                                        {{ faq.category }}
                                    </span>
                                    <span
                                        v-if="faq.is_published === false"
                                        class="ml-2 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950/70 dark:text-amber-300"
                                    >
                                        Draf
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <!-- Superadmin Quick Actions per FAQ -->
                                <div
                                    v-if="canManageFaq"
                                    class="mr-1 flex items-center gap-0.5"
                                    @click.stop
                                >
                                    <button
                                        type="button"
                                        title="Pindah ke Atas"
                                        :disabled="isFirstFaq(faq)"
                                        class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-emerald-50 hover:text-[#1B4D20] disabled:cursor-not-allowed disabled:opacity-25 disabled:hover:bg-transparent disabled:hover:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-[#F5B800]"
                                        @click.stop="moveFaq(faq, 'up')"
                                    >
                                        <ArrowUp class="h-3.5 w-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        title="Pindah ke Bawah"
                                        :disabled="isLastFaq(faq)"
                                        class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-emerald-50 hover:text-[#1B4D20] disabled:cursor-not-allowed disabled:opacity-25 disabled:hover:bg-transparent disabled:hover:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-[#F5B800]"
                                        @click.stop="moveFaq(faq, 'down')"
                                    >
                                        <ArrowDown class="h-3.5 w-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        title="Sunting Pertanyaan"
                                        class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-emerald-50 hover:text-[#1B4D20] dark:hover:bg-zinc-800 dark:hover:text-[#F5B800]"
                                        @click.stop="openEditModal(faq)"
                                    >
                                        <Edit2 class="h-3.5 w-3.5" />
                                    </button>
                                    <button
                                        type="button"
                                        title="Hapus Pertanyaan"
                                        class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-950/40 dark:hover:text-red-400"
                                        @click.stop="confirmDeleteFaq(faq)"
                                    >
                                        <Trash2 class="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                <ChevronDown
                                    class="h-4 w-4 shrink-0 text-zinc-400 transition-transform duration-300 ease-in-out"
                                    :class="{
                                        'rotate-180 text-[#1B4D20] dark:text-[#F5B800]':
                                            openFaqId === faq.id,
                                    }"
                                />
                            </div>
                        </button>

                        <!-- Smooth Accordion Animated Collapse / Expand -->
                        <div
                            class="grid transition-all duration-300 ease-in-out"
                            :class="
                                openFaqId === faq.id
                                    ? 'grid-rows-[1fr] opacity-100'
                                    : 'grid-rows-[0fr] opacity-0'
                            "
                        >
                            <div class="overflow-hidden">
                                <div
                                    class="border-t border-zinc-100 bg-zinc-50/80 px-5 py-4 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300 sm:pl-14 sm:text-sm"
                                >
                                    {{ faq.a }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Section Selector (per 10 data FAQ) -->
                <div
                    v-if="totalSections > 1"
                    class="shadow-2xs mt-6 flex flex-col gap-3 rounded-2xl border border-zinc-200/90 bg-white p-3.5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center sm:justify-between sm:p-4"
                >
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">
                        Menampilkan
                        <strong class="font-bold text-zinc-900 dark:text-white">
                            {{ sectionStartIndex }}–{{ sectionEndIndex }}
                        </strong>
                        dari total
                        <strong class="font-bold text-zinc-900 dark:text-white">
                            {{ filteredFaqs.length }}
                        </strong>
                        pertanyaan
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            :disabled="activeSection === 1"
                            class="shadow-2xs inline-flex h-8 items-center gap-1 rounded-xl border border-zinc-200 bg-white px-3 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            @click="goToSection(activeSection - 1)"
                        >
                            <ChevronLeft class="h-3.5 w-3.5" />
                            <span>Sebelumnya</span>
                        </button>

                        <button
                            v-for="sec in totalSections"
                            :key="sec"
                            type="button"
                            class="inline-flex h-8 items-center gap-1.5 rounded-xl px-3 text-xs font-bold transition"
                            :class="[
                                activeSection === sec
                                    ? 'shadow-xs bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950'
                                    : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700',
                            ]"
                            @click="goToSection(sec)"
                        >
                            <span>Section {{ sec }}</span>
                            <span
                                class="text-[10px] font-normal"
                                :class="
                                    activeSection === sec
                                        ? 'text-emerald-100 opacity-90 dark:text-zinc-900'
                                        : 'text-zinc-500 dark:text-zinc-400'
                                "
                            >
                                ({{ getSectionRange(sec) }})
                            </span>
                        </button>

                        <button
                            type="button"
                            :disabled="activeSection === totalSections"
                            class="shadow-2xs inline-flex h-8 items-center gap-1 rounded-xl border border-zinc-200 bg-white px-3 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 disabled:cursor-not-allowed disabled:opacity-40 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700"
                            @click="goToSection(activeSection + 1)"
                        >
                            <span>Selanjutnya</span>
                            <ChevronRight class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Contact & Help Box (Dynamic from CMS) -->
            <div
                class="relative mt-12 rounded-3xl p-6 text-center shadow-xl transition-all duration-200 sm:p-10"
                :class="[
                    isCustomizerMode
                        ? 'group cursor-pointer border-2 border-dashed border-[#1B4D20] bg-emerald-50/20 hover:bg-emerald-50/40 dark:border-[#52c25e] dark:bg-emerald-950/20'
                        : 'border border-[#1B4D20]/20 bg-gradient-to-tr from-[#EEF3EE]/90 via-white to-[#F8FAF7] dark:border-zinc-800 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-900',
                ]"
                @click="isCustomizerMode ? openQuickEdit('faq_cta') : null"
            >
                <!-- Quick Edit Pill in Live Customizer Mode -->
                <div
                    v-if="isCustomizerMode"
                    class="absolute -top-3.5 right-6 z-30"
                >
                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3.5 py-1 text-xs font-bold text-white shadow-md ring-2 ring-white transition hover:scale-105 active:scale-95 dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        @click.stop="openQuickEdit('faq_cta')"
                    >
                        <Pencil class="h-3 w-3" />
                        <span>Edit Layanan Anggota</span>
                    </button>
                </div>
                <div class="mx-auto max-w-2xl text-center">
                    <span
                        class="inline-block text-xs font-black uppercase tracking-widest text-zinc-950 dark:text-zinc-100"
                    >
                        {{ ctaBadge }}
                    </span>
                    <h2
                        class="mt-2.5 text-xl font-extrabold text-[#1B4D20] dark:text-white sm:text-2xl"
                    >
                        {{ ctaTitle }}
                    </h2>
                    <p
                        class="mx-auto mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-300 sm:text-sm"
                    >
                        {{ ctaDesc }}
                    </p>

                    <div
                        class="mt-6 flex flex-wrap items-center justify-center gap-3"
                    >
                        <a
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] active:scale-95"
                        >
                            <MessageCircle class="h-4 w-4" />
                            <span>{{ ctaBtn1Text }}</span>
                        </a>

                        <a
                            :href="ctaBtn2Url"
                            :target="
                                ctaBtn2Url.startsWith('http')
                                    ? '_blank'
                                    : undefined
                            "
                            :rel="
                                ctaBtn2Url.startsWith('http')
                                    ? 'noopener noreferrer'
                                    : undefined
                            "
                            class="shadow-xs inline-flex items-center justify-center gap-1.5 rounded-full border border-zinc-300 bg-white px-5 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-[#EEF3EE] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                        >
                            <span>{{ ctaBtn2Text }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL: TAMBAH / SUNTING PERTANYAAN (FAQ)  -->
        <!-- ========================================== -->
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="canManageFaq && showModal"
                class="backdrop-blur-xs fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
                @click.self="closeModal"
            >
                <div
                    class="relative w-full max-w-lg overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Header Modal -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 bg-[#1B4D20] px-6 py-4 text-white dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-[#F5B800]"
                            >
                                <HelpCircle class="h-4 w-4" />
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[#F5B800]">
                                    {{
                                        isEditing
                                            ? 'Sunting Pertanyaan (FAQ)'
                                            : 'Tambah Pertanyaan (FAQ) Baru'
                                    }}
                                </h3>
                                <p class="text-[11px] text-white/80">
                                    Tanya jawab akan langsung aktif di situs
                                    resmi
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-white/70 hover:bg-white/10 hover:text-white"
                            @click="closeModal"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <!-- Error Alert -->
                    <div
                        v-if="formError"
                        class="mx-6 mt-4 flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700 dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-300"
                    >
                        <AlertCircle class="h-4 w-4 shrink-0" />
                        <span>{{ formError }}</span>
                    </div>

                    <!-- Form Body -->
                    <form
                        class="max-h-[75vh] space-y-4 overflow-y-auto p-6"
                        @submit.prevent="submitFaqModal"
                    >
                        <!-- Kategori Selection -->
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Kategori FAQ
                                <span class="text-red-500">*</span>
                            </label>
                            <select
                                :value="
                                    modalForm.isCustomCategory
                                        ? '__new__'
                                        : modalForm.category
                                "
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                @change="onCategorySelectChange"
                            >
                                <option
                                    v-for="cat in availableCategories.filter(
                                        (c) => c !== 'Semua',
                                    )"
                                    :key="cat"
                                    :value="cat"
                                >
                                    {{ cat }}
                                </option>
                                <option value="__new__">
                                    + Tambah Kategori Baru...
                                </option>
                            </select>

                            <!-- Custom Category Input -->
                            <div
                                v-if="modalForm.isCustomCategory"
                                class="mt-2.5"
                            >
                                <input
                                    v-model="modalForm.customCategory"
                                    type="text"
                                    placeholder="Ketik nama kategori baru (contoh: Naskah Sejarah)..."
                                    class="w-full rounded-xl border border-emerald-400 bg-emerald-50/50 px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:bg-white focus:ring-[#1B4D20] dark:border-emerald-700 dark:bg-zinc-800 dark:text-white"
                                />
                            </div>
                        </div>

                        <!-- Pertanyaan -->
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Pertanyaan (Tanya)
                                <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                v-model="modalForm.question"
                                rows="2"
                                placeholder="Tuliskan pertanyaan, contoh: Apa saja syarat pendaftaran wargi baru?"
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-3 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            ></textarea>
                        </div>

                        <!-- Jawaban -->
                        <div>
                            <label
                                class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Jawaban Lengkap
                                <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                v-model="modalForm.answer"
                                rows="4"
                                placeholder="Tuliskan jawaban atau panduan penjelasan secara rinci..."
                                class="mt-1 w-full rounded-xl border border-zinc-300 bg-white p-3 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            ></textarea>
                        </div>

                        <!-- Urutan & Publikasi -->
                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Nomor Urutan
                                </label>
                                <input
                                    v-model.number="modalForm.order"
                                    type="number"
                                    min="1"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                />
                            </div>

                            <div>
                                <label
                                    class="block text-xs font-bold text-zinc-700 dark:text-zinc-300"
                                >
                                    Status Publikasi
                                </label>
                                <label
                                    class="mt-2.5 flex cursor-pointer items-center gap-2"
                                >
                                    <input
                                        v-model="modalForm.is_published"
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-zinc-300 text-[#1B4D20] focus:ring-[#1B4D20]"
                                    />
                                    <span
                                        class="text-xs font-semibold text-zinc-700 dark:text-zinc-300"
                                    >
                                        Publikasikan
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Modal Actions Footer -->
                        <div
                            class="flex items-center justify-end gap-2.5 border-t border-zinc-100 pt-4 dark:border-zinc-800"
                        >
                            <button
                                type="button"
                                class="rounded-xl border border-zinc-300 bg-white px-4 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                                @click="closeModal"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="isSubmitting"
                                class="inline-flex items-center gap-2 rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-[#F5B800] shadow-md transition hover:bg-[#123616] disabled:opacity-50"
                            >
                                <Loader2
                                    v-if="isSubmitting"
                                    class="h-3.5 w-3.5 animate-spin"
                                />
                                <span>{{
                                    isEditing
                                        ? 'Simpan Perubahan'
                                        : 'Tambah Pertanyaan'
                                }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </transition>

        <!-- ========================================== -->
        <!-- MODAL: KONFIRMASI HAPUS PERTANYAAN (FAQ)   -->
        <!-- ========================================== -->
        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="canManageFaq && showDeleteModal"
                class="backdrop-blur-xs fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
                @click.self="cancelDelete"
            >
                <div
                    class="w-full max-w-md overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div class="flex items-start gap-4">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-red-100 text-red-600 dark:bg-red-950/60 dark:text-red-400"
                        >
                            <Trash2 class="h-5 w-5" />
                        </div>
                        <div>
                            <h3
                                class="text-sm font-bold text-zinc-900 dark:text-white"
                            >
                                Hapus Pertanyaan (FAQ)?
                            </h3>
                            <p
                                class="mt-1 text-xs text-zinc-600 dark:text-zinc-300"
                            >
                                Apakah Anda yakin ingin menghapus pertanyaan
                                ini?
                            </p>
                            <div
                                class="mt-2.5 rounded-xl border border-zinc-200 bg-zinc-50 p-2.5 text-xs font-semibold text-zinc-700 dark:border-zinc-800 dark:bg-zinc-800 dark:text-zinc-300"
                            >
                                "{{ itemToDelete?.q }}"
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-2">
                        <button
                            type="button"
                            class="rounded-xl border border-zinc-300 bg-white px-4 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                            @click="cancelDelete"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            :disabled="isDeleting"
                            class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-xs font-bold text-white shadow transition hover:bg-red-700 disabled:opacity-50"
                            @click="executeDeleteFaq"
                        >
                            <Loader2
                                v-if="isDeleting"
                                class="h-3.5 w-3.5 animate-spin"
                            />
                            <span>Ya, Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </transition>

        <!-- ========================================== -->
        <!-- QUICK EDIT MODAL (LIVE CUSTOMIZER INLINE)  -->
        <!-- ========================================== -->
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
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/15 text-amber-600 dark:bg-amber-400/20 dark:text-amber-400"
                            >
                                <Pencil class="h-4 w-4" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    {{ quickEditTitle }}
                                </h3>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Sunting langsung teks & pengaturan bagian
                                    ini
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="rounded-xl p-2 text-zinc-500 transition hover:bg-red-50 hover:text-red-600 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-red-400"
                            title="Tutup Modal"
                            @click="showQuickEditModal = false"
                        >
                            <X class="h-4 w-4 stroke-[2.5]" />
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

                            <textarea
                                v-if="field.type === 'textarea'"
                                :id="'quick-' + field.key"
                                :value="
                                    customizerOverrides[field.key] ??
                                    field.value
                                "
                                rows="3"
                                :placeholder="field.placeholder"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                @input="
                                    onQuickFieldChange(
                                        field.key,
                                        ($event.target as HTMLTextAreaElement)
                                            .value,
                                    )
                                "
                            ></textarea>

                            <input
                                v-else
                                :id="'quick-' + field.key"
                                type="text"
                                :value="
                                    customizerOverrides[field.key] ??
                                    field.value
                                "
                                :placeholder="field.placeholder"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2.5 text-xs text-zinc-900 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white dark:focus:border-[#F5B800] dark:focus:ring-[#F5B800]"
                                @input="
                                    onQuickFieldChange(
                                        field.key,
                                        ($event.target as HTMLInputElement)
                                            .value,
                                    )
                                "
                            />
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div
                        class="flex items-center justify-end gap-2 border-t border-zinc-100 p-4 dark:border-zinc-800"
                    >
                        <button
                            type="button"
                            class="shadow-2xs rounded-xl border border-zinc-200 bg-white px-3.5 py-2 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200"
                            @click="showQuickEditModal = false"
                        >
                            Lanjutkan di Editor Kiri
                        </button>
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
