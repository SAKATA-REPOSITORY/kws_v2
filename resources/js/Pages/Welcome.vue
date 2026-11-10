<script setup lang="ts">
import AccessibilityWidget from '@/Components/AccessibilityWidget.vue';
import AppFooter from '@/Components/AppFooter.vue';
import AppNavbar from '@/Components/AppNavbar.vue';
import AppPreloader from '@/Components/AppPreloader.vue';
import HeroVideoBackground from '@/Components/HeroVideoBackground.vue';
import { useLocale } from '@/composables/useLocale';
import { demoTree, flattenMembers, type FamilyMember } from '@/data/familyData';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    ArrowUpRight,
    BookOpen,
    Camera,
    CheckCircle2,
    ChevronDown,
    Crown,
    ExternalLink,
    HeartHandshake,
    HelpCircle,
    Info,
    Mail,
    MessageCircle,
    Pause,
    Pencil,
    Play,
    RefreshCw,
    RotateCcw,
    Save,
    Search,
    Shield,
    Sliders,
    Sparkles,
    Star,
    TreeDeciduous,
    UploadCloud,
    Users,
    Video,
    X,
    ZoomIn,
    ZoomOut,
} from 'lucide-vue-next';
import { computed, onMounted, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        canLogin?: boolean;
        canRegister?: boolean;
        homeFaqs?: Array<{ q: string; a: string }>;
        testimonials?: Array<any>;
    }>(),
    {
        canLogin: false,
        canRegister: false,
        homeFaqs: () => [],
        testimonials: () => [],
    },
);

const page = usePage();
const siteSettings = computed(
    () => (page.props.siteSettings as Record<string, any>) || {},
);

const isSuperAdmin = computed(() => {
    const user = (page.props.auth as any)?.user;
    return Boolean(user && user.role === 'superadmin');
});

const { t } = useLocale();

// ==========================================
// LIVE CUSTOMIZER / SITE BUILDER INTEGRATION
// ==========================================
const isCustomizerRequested = ref(false);
const isCustomizer = computed(() => {
    return Boolean(isSuperAdmin.value && isCustomizerRequested.value);
});

const canEditTreePhoto = computed(() => {
    return Boolean(isSuperAdmin.value && isCustomizer.value);
});

const customizerOverrides = ref<Record<string, any>>({});

function getSetting(key: string, fallback: any = ''): any {
    return (
        customizerOverrides.value[key] ??
        siteSettings.value[key] ??
        fallback
    );
}

function notifyCustomizer(key: string) {
    if (isCustomizer.value && typeof window !== 'undefined' && window.parent) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_ELEMENT_CLICKED',
                key,
            },
            '*',
        );
    }
}

// ==========================================
// 4 BAGAN STATISTIK QUICK EDIT IN BUILDER
// ==========================================
const showStatsQuickEdit = ref(false);
const statsQuickForm = ref({
    stat_verified_wargi: '',
    stat_members_label: '',
    stat_records_percent: '',
    stat_records_label: '',
    stat_generations_count: '',
    stat_generations_label: '',
    stat_branches_count: '',
    stat_branches_label: '',
});

function openStatsQuickEdit(targetCol?: string) {
    if (!isCustomizer.value) return;
    statsQuickForm.value = {
        stat_verified_wargi: getSetting('stat_verified_wargi', '1.240+'),
        stat_members_label: getSetting('stat_members_label', t('stats_members') || 'Anggota Keluarga'),
        stat_records_percent: getSetting('stat_records_percent', '98%'),
        stat_records_label: getSetting('stat_records_label', t('stats_verified_records') || 'Data Terverifikasi'),
        stat_generations_count: getSetting('stat_generations_count', '14'),
        stat_generations_label: getSetting('stat_generations_label', t('stats_generations') || 'Tingkat Generasi'),
        stat_branches_count: getSetting('stat_branches_count', '14'),
        stat_branches_label: getSetting('stat_branches_label', t('stats_heritage_years') || 'Tahun Warisan Sejarah'),
    };
    showStatsQuickEdit.value = true;
    notifyCustomizer(targetCol || 'hero_stats');
}

function updateStatsQuickForm() {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        ...statsQuickForm.value,
    };
    if (typeof window !== 'undefined' && window.parent && window.parent !== window) {
        window.parent.postMessage({
            type: 'KWS_CMS_SETTINGS_UPDATE',
            settings: { ...statsQuickForm.value },
        }, '*');
    }
}

// ==========================================
// FAQ & LAYANAN ANGGOTA QUICK EDIT IN BUILDER
// ==========================================
const showFaqQuickEdit = ref(false);
const faqQuickTab = ref<'header' | 'cta'>('header');
const faqQuickForm = ref({
    faq_badge: '',
    faq_title: '',
    faq_description: '',
    faq_btn_text: '',
    faq_btn_url: '',
    faq_cta_badge: '',
    faq_cta_title: '',
    faq_cta_desc: '',
    faq_cta_btn1_text: '',
    faq_cta_btn1_url: '',
    faq_cta_btn1_message: '',
    faq_cta_btn2_text: '',
    faq_cta_btn2_url: '',
    faq_cta_btn2_subject: '',
    faq_cta_btn2_body: '',
    faq_cta_note: '',
});

function openFaqQuickEdit(targetKey?: string) {
    if (!isCustomizer.value) return;
    if (targetKey && (targetKey.startsWith('faq_cta') || targetKey === 'hubungi-kami')) {
        faqQuickTab.value = 'cta';
    } else {
        faqQuickTab.value = 'header';
    }

    faqQuickForm.value = {
        faq_badge: getSetting('faq_badge', 'Tanya Jawab'),
        faq_title: getSetting('faq_title', 'Pertanyaan yang Sering Diajukan'),
        faq_description: getSetting(
            'faq_description',
            'Temukan jawaban seputar pendaftaran anggota keluarga, penelusuran garis keturunan, dan privasi data silsilah KWS.'
        ),
        faq_btn_text: getSetting(
            'faq_btn_text',
            'Lihat Semua 20 Tanya Jawab (FAQ) Lengkap'
        ),
        faq_btn_url: getSetting('faq_btn_url', '/faq'),
        faq_cta_badge: getSetting('faq_cta_badge', 'Layanan Anggota'),
        faq_cta_title: getSetting(
            'faq_cta_title',
            'Tambahkan Anggota Keluarga Anda!'
        ),
        faq_cta_desc: getSetting(
            'faq_cta_desc',
            'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.'
        ),
        faq_cta_btn1_text: getSetting(
            'faq_cta_btn1_text',
            'Chat WhatsApp Admin',
        ),
        faq_cta_btn1_url: getSetting('faq_cta_btn1_url', ''),
        faq_cta_btn1_message: getSetting(
            'faq_cta_btn1_message',
            'Sampurasun / Halo Admin KWS, saya ingin mengajukan penambahan atau verifikasi anggota keluarga baru ke dalam silsilah resmi Kumpulan Wargi Sukapura.',
        ),
        faq_cta_btn2_text: getSetting(
            'faq_cta_btn2_text',
            'Kirim Arsip via Email',
        ),
        faq_cta_btn2_url: getSetting('faq_cta_btn2_url', ''),
        faq_cta_btn2_subject: getSetting(
            'faq_cta_btn2_subject',
            'Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS',
        ),
        faq_cta_btn2_body: getSetting(
            'faq_cta_btn2_body',
            'Halo Pengurus Kumpulan Wargi Sukapura (KWS),\n\nSaya ingin mengajukan arsip dan verifikasi penambahan data anggota keluarga ke dalam diagram silsilah digital.\n\nBerikut informasi ringkas keluarga kami:\n- Nama Lengkap Pemohon:\n- Nama Ayah / Kakek:\n- Jalur Trah / Daerah Asal:\n- No. Kontak / WhatsApp:\n\nMohon petunjuk untuk proses verifikasi dokumen dan piagam selanjutnya.\n\nHatur nuhun / Terima kasih.',
        ),
        faq_cta_note: getSetting(
            'faq_cta_note',
            'Verifikasi dilakukan bersama pengurus paguyuban KWS.'
        ),
    };
    showFaqQuickEdit.value = true;
    notifyCustomizer(targetKey || 'faq_title');
}

function updateFaqQuickForm() {
    customizerOverrides.value = {
        ...customizerOverrides.value,
        ...faqQuickForm.value,
    };
    if (
        typeof window !== 'undefined' &&
        window.parent &&
        window.parent !== window
    ) {
        window.parent.postMessage(
            {
                type: 'KWS_CMS_SETTINGS_UPDATE',
                settings: { ...faqQuickForm.value },
            },
            '*'
        );
    }
}

// ==========================================
// EDITORIAL INTRO HELPERS & ICON MAPPING
// ==========================================
const defaultIntroDesc =
    'Di <strong>Kumpulan Wargi Sukapura (KWS)</strong>, kami tidak sekadar mencatat nama: kami mendengarkan cerita para sesepuh, merangkum sejarah setiap garis keluarga, dan menyatukannya dalam sistem pohon digital. Setiap anggota keluarga memiliki tempat, setiap generasi mewarisi kebanggaan.';

function formatIntroDescription(desc: string): string {
    if (!desc) return defaultIntroDesc;
    return desc.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
}

function getIntroIcon(icon: string) {
    switch (icon) {
        case 'book':
            return BookOpen;
        case 'users':
            return Users;
        case 'shield':
            return Shield;
        case 'crown':
            return Crown;
        case 'heart':
            return HeartHandshake;
        case 'sparkles':
            return Sparkles;
        case 'star':
            return Star;
        case 'tree':
        default:
            return TreeDeciduous;
    }
}

// ==========================================
// FAQ CTA DYNAMIC ACTION URLS WITH TEMPLATES
// ==========================================
const faqWhatsAppUrl = computed(() => {
    const rawNumber =
        getSetting('faq_cta_btn1_url') ||
        siteSettings.value.contact_phone ||
        '6281234567890';

    if (rawNumber.startsWith('http://') || rawNumber.startsWith('https://')) {
        return rawNumber;
    }

    const cleanNumber = rawNumber.replace(/[^0-9]/g, '');
    const message = getSetting(
        'faq_cta_btn1_message',
        'Sampurasun / Halo Admin KWS, saya ingin mengajukan penambahan atau verifikasi anggota keluarga baru ke dalam silsilah resmi Kumpulan Wargi Sukapura.',
    );

    if (message && message.trim()) {
        return `https://wa.me/${cleanNumber}?text=${encodeURIComponent(message.trim())}`;
    }

    return `https://wa.me/${cleanNumber}`;
});

const faqEmailUrl = computed(() => {
    const rawEmail =
        getSetting('faq_cta_btn2_url') ||
        siteSettings.value.contact_email ||
        'info@kwsilsilah.com';

    if (rawEmail.startsWith('mailto:')) {
        return rawEmail;
    }

    const cleanEmail = rawEmail.trim();
    const subject = getSetting(
        'faq_cta_btn2_subject',
        'Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS',
    );
    const body = getSetting(
        'faq_cta_btn2_body',
        'Halo Pengurus Kumpulan Wargi Sukapura (KWS),\n\nSaya ingin mengajukan arsip dan verifikasi penambahan data anggota keluarga ke dalam diagram silsilah digital.\n\nBerikut informasi ringkas keluarga kami:\n- Nama Lengkap Pemohon:\n- Nama Ayah / Kakek:\n- Jalur Trah / Daerah Asal:\n- No. Kontak / WhatsApp:\n\nMohon petunjuk untuk proses verifikasi dokumen dan piagam selanjutnya.\n\nHatur nuhun / Terima kasih.',
    );

    const params = new URLSearchParams();
    if (subject && subject.trim()) {
        params.set('subject', subject.trim());
    }
    if (body && body.trim()) {
        params.set('body', body.trim());
    }

    const queryString = params.toString();
    return queryString
        ? `mailto:${cleanEmail}?${queryString}`
        : `mailto:${cleanEmail}`;
});

// ==========================================
// BACKGROUND VIDEO CONTROLS
// ==========================================
const heroVideoBgRef = ref<InstanceType<typeof HeroVideoBackground> | null>(
    null,
);
const isVideoPlaying = ref(true);

function toggleVideoPlayback() {
    if (heroVideoBgRef.value) {
        heroVideoBgRef.value.togglePlayback();
    }
}

// ==========================================
// GLOBAL NAVBAR & SEARCH REF
// ==========================================
const navbarRef = ref<InstanceType<typeof AppNavbar> | null>(null);

function focusNavbarSearch() {
    navbarRef.value?.focusSearch();
}

const activeTab = ref<'preview' | 'empty'>('preview');
const openFaqIndex = ref<number | null>(null);
const selectedMember = ref<FamilyMember | null>(null);
const zoomLevel = ref(1);

// ==========================================
// TREE FAMILY PHOTO DRAG & DROP / LIVE BUILDER (WORDPRESS-STYLE)
// ==========================================
function getMemberPhotoKey(memberId: number): string {
    switch (memberId) {
        case 1:
            return 'tree_root_photo';
        case 2:
            return 'tree_gen2_c1_photo';
        case 3:
            return 'tree_gen2_c2_photo';
        case 4:
            return 'tree_gen2_c3_photo';
        case 5:
            return 'tree_gen3_c1_photo';
        case 6:
            return 'tree_gen3_c2_photo';
        case 7:
            return 'tree_gen3_c3_photo';
        case 8:
            return 'tree_gen3_c4_photo';
        default:
            return `tree_member_${memberId}_photo`;
    }
}

const localMemberPhotos = ref<Record<string, string>>({});
const draggingOverMemberId = ref<number | null>(null);
const uploadingMemberId = ref<number | null>(null);
const activeUploadMember = ref<FamilyMember | null>(null);
const memberFileInputRef = ref<HTMLInputElement | null>(null);

function getMemberPhoto(memberId: number, fallback: string = ''): string {
    const key = getMemberPhotoKey(memberId);
    return localMemberPhotos.value[key] || getSetting(key, fallback);
}

const treePhotoToast = ref<{
    show: boolean;
    type: 'success' | 'info' | 'error';
    message: string;
}>({
    show: false,
    type: 'success',
    message: '',
});
let treeToastTimer: any = null;

function showTreeToast(
    message: string,
    type: 'success' | 'info' | 'error' = 'success',
) {
    if (treeToastTimer) clearTimeout(treeToastTimer);
    treePhotoToast.value = { show: true, type, message };
    treeToastTimer = setTimeout(() => {
        treePhotoToast.value.show = false;
    }, 4500);
}

function triggerMemberPhotoSelect(member: FamilyMember) {
    if (!canEditTreePhoto.value) return;
    activeUploadMember.value = member;
    memberFileInputRef.value?.click();
}

function onMemberFileInputChange(e: Event) {
    if (!canEditTreePhoto.value || !activeUploadMember.value) return;
    const target = e.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        handleMemberPhotoUpload(activeUploadMember.value, target.files[0]);
        target.value = '';
    }
}

function onMemberDragEnter(e: DragEvent, member: FamilyMember) {
    if (!canEditTreePhoto.value) return;
    e.preventDefault();
    draggingOverMemberId.value = member.id;
}

function onMemberDragOver(e: DragEvent, member: FamilyMember) {
    if (!canEditTreePhoto.value) return;
    e.preventDefault();
    if (e.dataTransfer) {
        e.dataTransfer.dropEffect = 'copy';
    }
    if (draggingOverMemberId.value !== member.id) {
        draggingOverMemberId.value = member.id;
    }
}

function onMemberDragLeave(e: DragEvent, member: FamilyMember) {
    if (!canEditTreePhoto.value) return;
    e.preventDefault();
    const rect = (e.currentTarget as HTMLElement)?.getBoundingClientRect();
    if (rect) {
        if (
            e.clientX <= rect.left ||
            e.clientX >= rect.right ||
            e.clientY <= rect.top ||
            e.clientY >= rect.bottom
        ) {
            if (draggingOverMemberId.value === member.id) {
                draggingOverMemberId.value = null;
            }
        }
    } else {
        draggingOverMemberId.value = null;
    }
}

function onMemberDrop(e: DragEvent, member: FamilyMember) {
    if (!canEditTreePhoto.value) return;
    e.preventDefault();
    draggingOverMemberId.value = null;
    const files = e.dataTransfer?.files;
    if (files && files.length > 0) {
        handleMemberPhotoUpload(member, files[0]);
    }
}

async function handleMemberPhotoUpload(member: FamilyMember, file: File) {
    if (!canEditTreePhoto.value) return;
    if (!file.type.startsWith('image/')) {
        showTreeToast(
            'Berkas harus berupa gambar (PNG, JPG, JPEG, WEBP, SVG, GIF).',
            'error',
        );
        return;
    }
    if (file.size > 25 * 1024 * 1024) {
        showTreeToast('Ukuran berkas gambar maksimal 25MB.', 'error');
        return;
    }

    const key = getMemberPhotoKey(member.id);

    // 1. Optimistic 0ms local preview (WordPress live edit experience)
    const reader = new FileReader();
    reader.onload = (ev) => {
        const previewUrl = ev.target?.result as string;
        localMemberPhotos.value = {
            ...localMemberPhotos.value,
            [key]: previewUrl,
        };
        customizerOverrides.value = {
            ...customizerOverrides.value,
            [key]: previewUrl,
        };
    };
    reader.readAsDataURL(file);

    // 2. Perform backend upload & persist
    uploadingMemberId.value = member.id;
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
            body: formData,
            headers: {
                Accept: 'application/json',
                'X-XSRF-TOKEN': xsrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!uploadRes.ok) {
            if (uploadRes.status === 401 || uploadRes.status === 403) {
                showTreeToast(
                    'Pratinjau foto langsung aktif di browser! Masuk ke Konsol Admin jika ingin menyimpan permanen ke database.',
                    'info',
                );
                return;
            }
            throw new Error(`Upload returned status ${uploadRes.status}`);
        }

        const data = await uploadRes.json();
        if (data.success && data.url) {
            const photoUrl = data.url;
            localMemberPhotos.value = {
                ...localMemberPhotos.value,
                [key]: photoUrl,
            };
            customizerOverrides.value = {
                ...customizerOverrides.value,
                [key]: photoUrl,
            };

            // Persist setting to backend database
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
                        [key]: photoUrl,
                    },
                }),
            });

            // Keep parent CMS drawer in sync if running inside customizer iframe
            if (
                isCustomizer.value &&
                typeof window !== 'undefined' &&
                window.parent
            ) {
                window.parent.postMessage(
                    {
                        type: 'KWS_CMS_SETTINGS_UPDATE',
                        settings: {
                            [key]: photoUrl,
                        },
                    },
                    '*',
                );
            }

            showTreeToast(
                `Foto ${member.name} berhasil diunggah & disimpan secara live ke website!`,
                'success',
            );
        } else {
            showTreeToast(data.message || 'Gagal menyimpan foto.', 'error');
        }
    } catch (err) {
        showTreeToast('Pratinjau foto langsung aktif di browser.', 'info');
    } finally {
        uploadingMemberId.value = null;
    }
}

const displayTree = computed<FamilyMember>(() => {
    return {
        ...demoTree,
        name: getSetting('tree_root_name', demoTree.name),
        alias: getSetting('tree_root_alias', demoTree.alias),
        spouse: getSetting('tree_root_spouse', demoTree.spouse),
        photo: getMemberPhoto(1, demoTree.photo || ''),
        children: [
            {
                ...demoTree.children![0],
                name: getSetting('tree_gen2_c1_name', demoTree.children![0].name),
                alias: getSetting('tree_gen2_c1_alias', demoTree.children![0].alias),
                photo: getMemberPhoto(2, demoTree.children![0].photo || ''),
                children: [
                    {
                        ...demoTree.children![0].children![0],
                        name: getSetting('tree_gen3_c1_name', demoTree.children![0].children![0].name),
                        alias: getSetting('tree_gen3_c1_alias', demoTree.children![0].children![0].alias),
                        photo: getMemberPhoto(5, demoTree.children![0].children![0].photo || ''),
                    },
                    {
                        ...demoTree.children![0].children![1],
                        name: getSetting('tree_gen3_c2_name', demoTree.children![0].children![1].name),
                        alias: getSetting('tree_gen3_c2_alias', demoTree.children![0].children![1].alias),
                        photo: getMemberPhoto(6, demoTree.children![0].children![1].photo || ''),
                    },
                ],
            },
            {
                ...demoTree.children![1],
                name: getSetting('tree_gen2_c2_name', demoTree.children![1].name),
                alias: getSetting('tree_gen2_c2_alias', demoTree.children![1].alias),
                photo: getMemberPhoto(3, demoTree.children![1].photo || ''),
                children: [
                    {
                        ...demoTree.children![1].children![0],
                        name: getSetting('tree_gen3_c3_name', demoTree.children![1].children![0].name),
                        alias: getSetting('tree_gen3_c3_alias', demoTree.children![1].children![0].alias),
                        photo: getMemberPhoto(7, demoTree.children![1].children![0].photo || ''),
                    },
                ],
            },
            {
                ...demoTree.children![2],
                name: getSetting('tree_gen2_c3_name', demoTree.children![2].name),
                alias: getSetting('tree_gen2_c3_alias', demoTree.children![2].alias),
                photo: getMemberPhoto(4, demoTree.children![2].photo || ''),
                children: [
                    {
                        ...demoTree.children![2].children![0],
                        name: getSetting('tree_gen3_c4_name', demoTree.children![2].children![0].name),
                        alias: getSetting('tree_gen3_c4_alias', demoTree.children![2].children![0].alias),
                        photo: getMemberPhoto(8, demoTree.children![2].children![0].photo || ''),
                    },
                ],
            },
        ],
    };
});

const allMembers = computed(() => flattenMembers(displayTree.value));

onMounted(() => {
    if (typeof window !== 'undefined') {
        const params = new URLSearchParams(window.location.search);
        isCustomizerRequested.value =
            params.get('live_customizer') === '1' || window.self !== window.top;

        window.addEventListener('message', (event) => {
            if (!isSuperAdmin.value) return;
            if (
                event.data?.type === 'KWS_CMS_PREVIEW_SYNC' &&
                event.data.settings
            ) {
                customizerOverrides.value = { ...event.data.settings };
            }
        });

        const memberParam = params.get('member');
        if (memberParam) {
            const id = parseInt(memberParam, 10);
            const found = allMembers.value.find((m) => m.id === id);
            if (found) {
                setTimeout(() => {
                    openMemberDetail(found);
                    scrollToTree(800);
                }, 300);
            }
        } else if (window.location.hash === '#pohon-silsilah') {
            setTimeout(() => {
                scrollToTree(800);
            }, 300);
        }
    }
});

// FAQ Items (5 Pilihan Utama di Beranda)
const defaultFaqs = [
    {
        q: 'Apa itu Silsilah Keluarga KWS?',
        a: 'Silsilah Keluarga KWS (Kumpulan Wargi Sukapura) adalah platform digital resmi yang mendokumentasikan garis keturunan, ikatan kekerabatan, dan riwayat sejarah leluhur wargi Sukapura dari generasi ke generasi.',
    },
    {
        q: 'Mengapa website ini dibuat?',
        a: 'Website ini dibuat untuk menjaga kelestarian arsip silsilah keluarga, mempererat tali silaturahmi antar generasi, serta memastikan generasi penerus dapat dengan mudah mengenali para leluhur dan sanak saudaranya.',
    },
    {
        q: 'Bagaimana cara membaca pohon keluarga?',
        a: 'Pohon keluarga dibaca secara vertikal dari atas ke bawah. Generasi tertua (leluhur/akar) berada di posisi paling atas, dihubungkan dengan garis keturunan ke generasi anak, cucu, cicit, dan seterusnya.',
    },
    {
        q: 'Bagaimana cara mencari anggota keluarga?',
        a: 'Gunakan kolom pencarian di bagian atas atau tombol navigasi. Ketik nama lengkap atau nama panggilan untuk melihat posisinya di diagram serta biodata lengkapnya.',
    },
    {
        q: 'Bagaimana jika nama saya belum ada di pohon keluarga?',
        a: 'Silakan gunakan tombol "Chat Admin" di formulir kontak untuk mengajukan penambahan data atau pembaruan anggota keluarga kepada pengurus silsilah.',
    },
];

const faqs = computed(() => {
    if (props.homeFaqs && props.homeFaqs.length > 0) {
        return props.homeFaqs;
    }
    return defaultFaqs;
});

function toggleFaq(index: number) {
    openFaqIndex.value = openFaqIndex.value === index ? null : index;
}

/**
 * Custom smooth scroll animation with cubic easing.
 * Creates a slow, cinematic gliding transition instead of an abrupt teleport.
 */
function smoothScrollToY(targetY: number, duration: number = 1500) {
    if (typeof window === 'undefined') {
        return;
    }

    const startY = window.scrollY || window.pageYOffset;
    const diff = targetY - startY;
    if (Math.abs(diff) < 5) {
        return;
    }

    let startTime: number | null = null;

    // Luxurious cubic bezier easing for smooth cinematic acceleration & deceleration
    function easeInOutCubic(t: number): number {
        return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function step(timestamp: number) {
        if (!startTime) {
            startTime = timestamp;
        }
        const elapsed = timestamp - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const ease = easeInOutCubic(progress);

        window.scrollTo(0, startY + diff * ease);

        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    }

    window.requestAnimationFrame(step);
}

function scrollToTree(duration?: number | Event) {
    const dur = typeof duration === 'number' ? duration : 1500;
    const target = document.getElementById('pohon-keluarga');
    if (target) {
        const navbarOffset = 80;
        const targetY =
            target.getBoundingClientRect().top + window.scrollY - navbarOffset;
        smoothScrollToY(targetY, dur);
    }
}

function scrollToFaq(duration?: number | Event) {
    const dur = typeof duration === 'number' ? duration : 1500;
    const target = document.getElementById('faq-section');
    if (target) {
        const navbarOffset = 80;
        const targetY =
            target.getBoundingClientRect().top + window.scrollY - navbarOffset;
        smoothScrollToY(targetY, dur);
    }
}

function openMemberDetail(member: FamilyMember) {
    selectedMember.value = member;
}

function closeMemberDetail() {
    selectedMember.value = null;
}

function zoomIn() {
    if (zoomLevel.value < 1.4) {
        zoomLevel.value = +(zoomLevel.value + 0.1).toFixed(1);
    }
}

function zoomOut() {
    if (zoomLevel.value > 0.7) {
        zoomLevel.value = +(zoomLevel.value - 0.1).toFixed(1);
    }
}

function resetZoom() {
    zoomLevel.value = 1;
}

const shouldShowPreloader = ref(true);

if (typeof window !== 'undefined') {
    // Hapus flag permanen lama jika masih tersimpan di sessionStorage browser
    sessionStorage.removeItem('kws_preloader_seen');

    // Cek apakah ada permintaan lewati satu kali (misal saat alih bahasa terjemahan)
    const skipOnce = sessionStorage.getItem('kws_skip_preloader') === '1';
    if (skipOnce) {
        sessionStorage.removeItem('kws_skip_preloader');
        shouldShowPreloader.value = false;
    } else if (isCustomizer.value) {
        shouldShowPreloader.value = false;
    }
}

function onPreloaderFinished() {
    // Preloader selesai tayang dengan animasi halus
}
</script>

<template>
    <Head :title="t('nav_home')" />

    <!-- App Preloader / Splash Screen on Initial Load & Refresh -->
    <AppPreloader
        v-if="shouldShowPreloader"
        brand-text="KWS"
        :min-duration="isCustomizer ? 0 : 2400"
        @finished="onPreloaderFinished"
    />

    <!-- Global Floating & Sticky Capsule Navbar (Follows on Scroll & Reusable) -->
    <AppNavbar
        ref="navbarRef"
        :can-login="canLogin"
        :members="allMembers"
        @select-member="openMemberDetail"
    />

    <!-- Main Outer Wrapper: Dual Theme (Light Mode warm canvas #F8FAF7 / Dark Mode pure dark black zinc-950) -->
    <div
        class="min-h-screen bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 ease-in-out selection:bg-[#F5B800] selection:text-[#1B4D20] dark:bg-zinc-950 dark:text-zinc-100"
        style="
            font-family:
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                'Segoe UI',
                Roboto,
                'Helvetica Neue',
                Arial,
                sans-serif;
        "
    >
        <!-- Top Ambient Glow (Light mode subtle glow, hidden in dark mode for pure dark black) -->
        <div
            class="pointer-events-none fixed inset-x-0 top-0 h-96 bg-gradient-to-b from-zinc-200/40 via-transparent to-transparent blur-3xl dark:hidden"
        ></div>

        <!-- ============================================================== -->
        <!-- VIEWPORT 1 (1 SCREEN PAS): Hero Section Card + 4 Stats Cards   -->
        <!-- ============================================================== -->
        <div
            class="relative mx-auto flex min-h-[100dvh] w-full max-w-[1720px] flex-col justify-between px-3 pb-3 pt-3 sm:px-6 sm:pb-4 sm:pt-4 lg:px-8 lg:pb-5 2xl:px-10"
        >
            <!-- HERO CONTAINER CARD (Flex-1 to gracefully fill the viewport, top-padded for floating navbar) -->
            <div
                class="relative flex flex-1 flex-col justify-between overflow-hidden rounded-[2rem] bg-zinc-950 pt-20 text-white shadow-2xl transition-all sm:rounded-[2.5rem] sm:pt-24 lg:pt-28"
            >
                <!-- Dedicated Hero Video Background Component (with poster, intersection observer & smooth fade-in) -->
                <HeroVideoBackground
                    ref="heroVideoBgRef"
                    v-model:is-playing="isVideoPlaying"
                    :src="getSetting('hero_video_url', '/videos/hero-bg.mp4')"
                    :poster="getSetting('hero_video_poster', '/videos/hero-poster.jpg')"
                    :overlay-opacity="getSetting('hero_overlay_opacity', '75')"
                />

                <!-- In Customizer Mode: Hotspot Button for Editing Background Video -->
                <button
                    v-if="isCustomizer"
                    type="button"
                    class="absolute top-24 right-5 z-30 inline-flex items-center gap-1.5 rounded-full border border-amber-400/60 bg-black/80 px-3 py-1.5 text-xs font-bold text-amber-300 shadow-xl backdrop-blur-md transition hover:bg-black hover:text-white"
                    @click.stop="notifyCustomizer('hero_video')"
                >
                    <Video class="h-3.5 w-3.5" />
                    <span>Ubah Video / Latar</span>
                </button>

                <!-- 1. TOP SECTION: HEADLINE (Dinaikkan ke atas, tepat di bawah navbar) -->
                <div
                    class="relative z-10 px-5 pt-2 sm:px-8 sm:pt-3 lg:px-12 lg:pt-4"
                >
                    <div
                        class="relative mx-auto max-w-3xl text-center sm:max-w-4xl lg:max-w-5xl"
                    >
                        <!-- Decorative Star Vector (KWS Kuning Emas Accent) -->
                        <div
                            class="absolute -left-3 top-0 text-[#F5B800] sm:-left-8 sm:top-0 lg:-left-12 lg:top-0.5"
                        >
                            <svg
                                class="h-8 w-8 animate-pulse fill-current sm:h-10 sm:w-10 lg:h-14 lg:w-14"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"
                                />
                            </svg>
                        </div>

                        <!-- Grand Hero Headline (Enlarged Display Typography & Balanced Symmetry) -->
                        <div
                            class="relative"
                            :class="[
                                isCustomizer
                                    ? 'group cursor-pointer rounded-2xl border-2 border-dashed border-[#F5B800]/70 p-2 transition hover:bg-[#F5B800]/10'
                                    : '',
                            ]"
                            @click="notifyCustomizer('hero_title')"
                        >
                            <span
                                v-if="isCustomizer"
                                class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                            >
                                <Pencil class="h-2.5 w-2.5" />
                                Edit Judul
                            </span>

                            <h1
                                class="text-3xl font-black leading-[1.14] tracking-tight text-white drop-shadow-2xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-[4.75rem]"
                            >
                                <template v-if="getSetting('hero_title')">
                                    {{ getSetting('hero_title') }}
                                    <span
                                        v-if="getSetting('hero_title_accent')"
                                        class="ml-2 inline-block text-[#F5B800] underline decoration-[#F5B800] decoration-wavy decoration-continuous [text-decoration-skip-ink:none] [text-underline-offset:0.25em]"
                                        style="text-decoration-skip-ink: none; -webkit-text-decoration-skip: none; text-underline-offset: 0.25em;"
                                    >
                                        {{ getSetting('hero_title_accent') }}
                                    </span>
                                </template>
                                <template v-else>
                                    {{ t('hero_title_1') }}<br class="sm:block" />
                                    <span class="inline-block">{{
                                        t('hero_title_2')
                                    }}</span>
                                    <span
                                        class="ml-2 inline-block text-[#F5B800] underline decoration-[#F5B800] decoration-wavy decoration-continuous [text-decoration-skip-ink:none] [text-underline-offset:0.25em]"
                                        style="text-decoration-skip-ink: none; -webkit-text-decoration-skip: none; text-underline-offset: 0.25em;"
                                        >{{ t('hero_title_accent') }}</span
                                    >
                                </template>
                            </h1>
                        </div>

                        <!-- Hand-drawn Style Vector Arrow (KWS Kuning Emas - Pointing to KITA!) -->
                        <div
                            class="absolute -right-2 bottom-1 hidden text-[#F5B800] sm:-right-8 sm:bottom-2 sm:block lg:-right-14 lg:bottom-3"
                        >
                            <svg
                                class="h-8 w-16 -rotate-6 fill-none stroke-current drop-shadow-[0_0_12px_rgba(245,184,0,0.6)] sm:h-10 sm:w-20 lg:h-12 lg:w-24"
                                viewBox="0 0 70 30"
                                stroke-width="2.5"
                                stroke-linecap="round"
                            >
                                <path d="M5 25 C 25 10, 45 35, 60 12" />
                                <path d="M50 10 L 62 12 L 58 24" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- 2. MIDDLE SECTION: WIDE OPEN CENTER FOR BACKGROUND VIDEO (Tengah kosong leluasa untuk video) -->
                <div
                    class="pointer-events-none relative z-0 min-h-[48px] flex-1 sm:min-h-[80px] lg:min-h-[120px] xl:min-h-[160px]"
                ></div>

                <!-- 3. BOTTOM SECTION: LOWER COLUMNS (Kiri & Kanan dikebawahkan) + SCROLL INDICATOR -->
                <div
                    class="relative z-10 px-5 pb-3 sm:px-8 sm:pb-4 lg:px-12 lg:pb-5"
                >
                    <!-- 2-COLUMN LOWER ROW (Baseline-aligned for visual elegance & balance) -->
                    <div class="grid items-end gap-6 sm:gap-8 lg:grid-cols-12">
                        <!-- LEFT COLUMN: Description & Quick Access Buttons -->
                        <div class="text-left lg:col-span-7">
                            <div
                                class="relative inline-block"
                                :class="[
                                    isCustomizer
                                        ? 'group cursor-pointer rounded-xl border-2 border-dashed border-[#F5B800]/70 p-2 transition hover:bg-[#F5B800]/10'
                                        : '',
                                ]"
                                @click="notifyCustomizer('hero_description')"
                            >
                                <span
                                    v-if="isCustomizer"
                                    class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    Edit Deskripsi
                                </span>
                                <div
                                    class="max-w-xl text-sm font-normal leading-relaxed text-zinc-200/90 drop-shadow sm:text-base prose prose-sm prose-invert"
                                    v-html="
                                        getSetting('hero_description') ||
                                        t('hero_desc')
                                    "
                                />
                            </div>

                            <!-- Akses Cepat (Quick Access Buttons with Customizer Hotspot) -->
                            <div
                                class="mt-3.5 sm:mt-4"
                                :class="[
                                    isCustomizer
                                        ? 'group/qa cursor-pointer rounded-2xl border-2 border-dashed border-[#F5B800]/60 p-2.5 transition hover:bg-[#F5B800]/10'
                                        : '',
                                ]"
                                @click="notifyCustomizer('hero_quick_access')"
                            >
                                <span
                                    v-if="isCustomizer"
                                    class="mb-1 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover/qa:inline-flex"
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    Edit Tombol Akses Cepat
                                </span>
                                <div
                                    class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-zinc-300 drop-shadow sm:text-xs"
                                >
                                    <span
                                        class="h-1.5 w-1.5 rounded-full bg-[#F5B800] shadow-[0_0_8px_#F5B800]"
                                    ></span>
                                    <span>{{ getSetting('hero_quick_access_label', t('quick_access')) }}</span>
                                </div>
                                <div
                                    class="mt-2 flex flex-wrap items-center gap-2 sm:gap-2.5"
                                >
                                    <button
                                        type="button"
                                        data-tooltip-title="Jelajahi Pohon Silsilah"
                                        data-tooltip-desc="Lompat langsung ke bagan pohon silsilah keluarga interaktif secara vertikal."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95 sm:px-4 sm:py-2 sm:text-sm"
                                        @click="scrollToTree"
                                    >
                                        <span>{{ getSetting('hero_btn1_text', t('btn_tree')) }}</span>
                                        <ArrowUpRight
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        data-tooltip-title="Pencarian Cepat Wargi"
                                        data-tooltip-desc="Fokus langsung ke kolom pencarian di bagian atas untuk menyaring nama keluarga."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95 sm:px-4 sm:py-2 sm:text-sm"
                                        @click="focusNavbarSearch"
                                    >
                                        <span>{{ getSetting('hero_btn2_text', t('btn_search')) }}</span>
                                        <Search
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </button>
                                    <button
                                        type="button"
                                        data-tooltip-title="Konsultasi Pengurus Silsilah"
                                        data-tooltip-desc="Kirim pesan langsung atau konsultasikan pengajuan penambahan nama wargi kepada admin."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95 sm:px-4 sm:py-2 sm:text-sm"
                                        @click="scrollToFaq"
                                    >
                                        <span>{{ getSetting('hero_btn3_text', t('btn_ask_admin')) }}</span>
                                        <MessageCircle
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </button>
                                    <Link
                                        :href="getSetting('hero_btn4_url', '/tentang-kami')"
                                        data-tooltip-title="Tentang KWS (1920)"
                                        data-tooltip-desc="Pelajari sejarah asal-usul dan peran persatuan Kumpulan Wargi Sukapura."
                                        class="group inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-zinc-900/70 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm backdrop-blur-md transition-all duration-300 hover:border-[#F5B800] hover:bg-[#F5B800] hover:text-[#1B4D20] hover:shadow-[0_0_15px_rgba(245,184,0,0.4)] active:scale-95 sm:px-4 sm:py-2 sm:text-sm"
                                    >
                                        <span>{{ getSetting('hero_btn4_text', t('btn_about')) }}</span>
                                        <ArrowUpRight
                                            class="h-3.5 w-3.5 text-[#F5B800] transition-colors group-hover:text-[#1B4D20]"
                                        />
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Rating & 4+ Generasi (Exact Reference Style: ★★★★★ 5+ Years Experience) -->
                        <div
                            class="flex justify-start lg:col-span-5 lg:justify-end"
                        >
                            <div
                                class="relative w-full max-w-sm rounded-2xl border border-white/20 bg-zinc-950/75 p-4 shadow-2xl backdrop-blur-xl transition hover:border-[#F5B800]/60 hover:shadow-[0_10px_35px_rgba(245,184,0,0.2)] sm:p-5"
                                :class="[
                                    isCustomizer
                                        ? 'group/rc cursor-pointer border-2 border-dashed border-[#F5B800]/70'
                                        : '',
                                ]"
                                @click="notifyCustomizer('hero_card')"
                            >
                                <span
                                    v-if="isCustomizer"
                                    class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover/rc:inline-flex"
                                >
                                    <Pencil class="h-2.5 w-2.5" />
                                    Edit Kartu Rating
                                </span>
                                <div class="flex items-center justify-between">
                                    <div
                                        class="flex items-center gap-1 text-[#F5B800]"
                                    >
                                        <Star
                                            v-for="i in Number(getSetting('hero_card_stars', '5') || 5)"
                                            :key="i"
                                            class="h-4 w-4 fill-current text-[#F5B800] drop-shadow-[0_0_6px_rgba(245,184,0,0.6)]"
                                        />
                                    </div>

                                    <!-- Video Toggle Button -->
                                    <button
                                        type="button"
                                        data-video-toggle="true"
                                        data-tooltip-title="Kendali Video Latar"
                                        :data-tooltip-desc="
                                            isVideoPlaying
                                                ? 'Klik untuk menjeda pemutaran video gerak latar belakang.'
                                                : 'Klik untuk melanjutkan pemutaran video latar belakang.'
                                        "
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full border border-white/15 bg-black/40 text-zinc-300 backdrop-blur-md transition hover:bg-black/70 hover:text-white"
                                        :title="
                                            isVideoPlaying
                                                ? 'Jeda Video Latar'
                                                : 'Putar Video Latar'
                                        "
                                        @click.stop="toggleVideoPlayback"
                                    >
                                        <Pause
                                            v-if="isVideoPlaying"
                                            class="h-3 w-3 text-[#F5B800]"
                                        />
                                        <Play
                                            v-else
                                            class="h-3 w-3 text-[#F5B800]"
                                        />
                                    </button>
                                </div>

                                <div
                                    class="mt-2 text-2xl font-black tracking-tight text-white drop-shadow sm:text-3xl"
                                >
                                    {{ getSetting('hero_card_title', t('stat_gen_title')) }}
                                </div>
                                <div
                                    class="text-[10px] font-bold uppercase tracking-wider text-[#F5B800]"
                                >
                                    {{ getSetting('hero_card_subtitle', t('stat_gen_sub')) }}
                                </div>

                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-300 drop-shadow"
                                >
                                    {{ getSetting('hero_card_desc', t('stat_gen_desc')) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- BOTTOM CENTER: SCROLL MOUSE INDICATOR (Enlarged + Realistic Wheel Scroll Animation) -->
                    <div
                        class="mt-3 flex flex-col items-center justify-center text-center sm:mt-4"
                        :class="isCustomizer ? 'cursor-pointer hover:opacity-80' : ''"
                        @click="notifyCustomizer('hero_scroll')"
                    >
                        <a
                            href="#pohon-keluarga"
                            class="group inline-flex flex-col items-center gap-1 transition hover:opacity-95"
                            aria-label="Scroll ke Pohon Silsilah Keluarga"
                            @click.prevent="scrollToTree(1500)"
                        >
                            <span
                                class="text-[10px] font-black uppercase tracking-[0.35em] text-zinc-300 drop-shadow transition group-hover:text-white sm:text-[11px]"
                            >
                                {{ getSetting('hero_scroll_text', 'SCROLL') }}
                            </span>

                            <!-- Realistic Mouse Body (Enlarged) -->
                            <div
                                class="relative flex h-8 w-5 items-start justify-center rounded-full border-2 border-white/70 bg-black/30 p-1 shadow-[0_0_15px_rgba(245,184,0,0.35)] backdrop-blur-md transition group-hover:border-[#F5B800] sm:h-9 sm:w-5"
                            >
                                <!-- Animated Scrolling Wheel Dot -->
                                <div
                                    class="mouse-wheel-dot h-2 w-1 rounded-full bg-[#F5B800] shadow-[0_0_8px_#F5B800] sm:h-2.5 sm:w-1.5"
                                ></div>
                            </div>

                            <!-- Downward Chevron indicator -->
                            <ChevronDown
                                class="-mt-0.5 h-3.5 w-3.5 text-[#F5B800] transition-transform duration-300 group-hover:translate-y-1 sm:h-4 sm:w-4"
                            />
                        </a>
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- 4 BAGAN / KARTU STATISTIK RINGKASAN DI BAWAH HERO (DIKEMBALIKAN) -->
            <!-- ============================================================== -->
            <div
                class="relative mt-3 flex-shrink-0 overflow-hidden rounded-2xl border border-zinc-200 bg-white/95 shadow-md backdrop-blur-md transition-colors duration-300 dark:border-zinc-800/80 dark:bg-zinc-900/85 dark:shadow-xl sm:mt-3.5"
                :class="isCustomizer ? 'group/st cursor-pointer border-2 border-dashed border-[#F5B800] p-0.5' : ''"
                @click="isCustomizer ? openStatsQuickEdit('hero_stats') : null"
            >
                <!-- Floating Master Edit Pill Badge -->
                <button
                    v-if="isCustomizer"
                    type="button"
                    class="absolute -top-3.5 right-4 z-30 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[10px] font-black text-white shadow-lg transition hover:scale-105 hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                    @click.stop="openStatsQuickEdit('hero_stats')"
                >
                    <Pencil class="h-3 w-3" />
                    <span>Edit 4 Bagan Statistik</span>
                </button>

                <div
                    class="grid grid-cols-2 divide-y divide-zinc-200 text-zinc-900 dark:divide-zinc-800/80 dark:text-white md:grid-cols-4 md:divide-x md:divide-y-0"
                >
                    <!-- Bagan 1: Anggota Keluarga -->
                    <div
                        class="relative p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                        :class="isCustomizer ? 'group/col1 cursor-pointer transition hover:bg-amber-400/15' : ''"
                        @click.stop="isCustomizer ? openStatsQuickEdit('stat_verified_wargi') : null"
                    >
                        <span
                            v-if="isCustomizer"
                            class="absolute top-1.5 right-2 z-20 hidden items-center gap-0.5 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8px] font-black text-white shadow-xs group-hover/col1:inline-flex dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2 w-2" />
                            Edit Bagan 1
                        </span>
                        <div
                            class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                        >
                            {{ getSetting('stat_verified_wargi', '1.240+') }}
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            {{ getSetting('stat_members_label', t('stats_members')) }}
                        </div>
                    </div>

                    <!-- Bagan 2: Data Terverifikasi -->
                    <div
                        class="relative p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                        :class="isCustomizer ? 'group/col2 cursor-pointer transition hover:bg-amber-400/15' : ''"
                        @click.stop="isCustomizer ? openStatsQuickEdit('stat_records_percent') : null"
                    >
                        <span
                            v-if="isCustomizer"
                            class="absolute top-1.5 right-2 z-20 hidden items-center gap-0.5 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8px] font-black text-white shadow-xs group-hover/col2:inline-flex dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2 w-2" />
                            Edit Bagan 2
                        </span>
                        <div
                            class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                        >
                            {{ getSetting('stat_records_percent', '98%') }}
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            {{ getSetting('stat_records_label', t('stats_verified_records')) }}
                        </div>
                    </div>

                    <!-- Bagan 3: Tingkat Generasi -->
                    <div
                        class="relative p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                        :class="isCustomizer ? 'group/col3 cursor-pointer transition hover:bg-amber-400/15' : ''"
                        @click.stop="isCustomizer ? openStatsQuickEdit('stat_generations_count') : null"
                    >
                        <span
                            v-if="isCustomizer"
                            class="absolute top-1.5 right-2 z-20 hidden items-center gap-0.5 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8px] font-black text-white shadow-xs group-hover/col3:inline-flex dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2 w-2" />
                            Edit Bagan 3
                        </span>
                        <div
                            class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                        >
                            {{ getSetting('stat_generations_count', '14') }}
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            {{ getSetting('stat_generations_label', t('stats_generations')) }}
                        </div>
                    </div>

                    <!-- Bagan 4: Tahun Warisan Sejarah -->
                    <div
                        class="relative p-3.5 text-center transition hover:bg-zinc-50 dark:hover:bg-zinc-800/40 sm:p-4"
                        :class="isCustomizer ? 'group/col4 cursor-pointer transition hover:bg-amber-400/15' : ''"
                        @click.stop="isCustomizer ? openStatsQuickEdit('stat_branches_count') : null"
                    >
                        <span
                            v-if="isCustomizer"
                            class="absolute top-1.5 right-2 z-20 hidden items-center gap-0.5 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[8px] font-black text-white shadow-xs group-hover/col4:inline-flex dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2 w-2" />
                            Edit Bagan 4
                        </span>
                        <div
                            class="text-xl font-black tracking-tight text-[#1B4D20] dark:text-[#F5B800] sm:text-2xl lg:text-3xl"
                        >
                            {{ getSetting('stat_branches_count', '14') }}
                        </div>
                        <div
                            class="mt-0.5 text-xs font-semibold text-zinc-600 dark:text-zinc-300"
                        >
                            {{ getSetting('stat_branches_label', t('stats_heritage_years')) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Edit Modal for 4 Bagan Statistik in Live Customizer -->
            <div
                v-if="isCustomizer && showStatsQuickEdit"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
                @click.self="showStatsQuickEdit = false"
            >
                <div
                    class="w-full max-w-xl overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <div
                        class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                            >
                                <Users class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Edit Langsung: 4 Bagan Statistik Hero
                                </h3>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan langsung tersinkronisasi ke web builder dan situs publik.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            @click="showStatsQuickEdit = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <div class="space-y-4 p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Bagan 1 -->
                            <div
                                class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-3.5 space-y-2 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <span class="text-xs font-bold text-zinc-800 dark:text-zinc-200">Bagan 1 (Anggota)</span>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Nilai / Angka</label>
                                    <input
                                        v-model="statsQuickForm.stat_verified_wargi"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Label Keterangan</label>
                                    <input
                                        v-model="statsQuickForm.stat_members_label"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                            </div>

                            <!-- Bagan 2 -->
                            <div
                                class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-3.5 space-y-2 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <span class="text-xs font-bold text-zinc-800 dark:text-zinc-200">Bagan 2 (Terverifikasi)</span>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Nilai / Persentase</label>
                                    <input
                                        v-model="statsQuickForm.stat_records_percent"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Label Keterangan</label>
                                    <input
                                        v-model="statsQuickForm.stat_records_label"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                            </div>

                            <!-- Bagan 3 -->
                            <div
                                class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-3.5 space-y-2 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <span class="text-xs font-bold text-zinc-800 dark:text-zinc-200">Bagan 3 (Generasi)</span>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Nilai / Angka</label>
                                    <input
                                        v-model="statsQuickForm.stat_generations_count"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Label Keterangan</label>
                                    <input
                                        v-model="statsQuickForm.stat_generations_label"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                            </div>

                            <!-- Bagan 4 -->
                            <div
                                class="rounded-2xl border border-zinc-200 bg-zinc-50/70 p-3.5 space-y-2 dark:border-zinc-800 dark:bg-zinc-800/40"
                            >
                                <span class="text-xs font-bold text-zinc-800 dark:text-zinc-200">Bagan 4 (Tahun/Cabang)</span>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Nilai / Angka</label>
                                    <input
                                        v-model="statsQuickForm.stat_branches_count"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-bold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500">Label Keterangan</label>
                                    <input
                                        v-model="statsQuickForm.stat_branches_label"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        @input="updateStatsQuickForm"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between border-t border-zinc-200 bg-zinc-50/60 px-6 py-3.5 dark:border-zinc-800 dark:bg-zinc-900/60"
                    >
                        <span class="text-[11px] font-medium text-zinc-500">
                            Perubahan langsung tersimpan di pratinjau.
                        </span>
                        <button
                            type="button"
                            class="rounded-xl bg-[#1B4D20] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="showStatsQuickEdit = false"
                        >
                            Terapkan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- LOWER SECTIONS (HANYA MUNCUL KETIKA DI-SCROLL KE BAWAH)        -->
        <!-- ============================================================== -->
        <div
            class="relative mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 2xl:max-w-[1680px] 2xl:px-10"
        >
            <!-- ============================================================== -->
            <!-- SECTION 2: EDITORIAL INTRO ("Turn your Ideas into Reality")   -->
            <!-- ============================================================== -->
            <section id="about-kws" class="py-16 sm:py-20 lg:py-24">
                <div class="grid items-center gap-6 lg:grid-cols-12 lg:gap-10">
                    <div
                        class="lg:col-span-5"
                        :class="[
                            isCustomizer
                                ? 'group/intro-title cursor-pointer rounded-2xl border-2 border-dashed border-[#F5B800]/70 p-2.5 transition hover:bg-[#F5B800]/10'
                                : '',
                        ]"
                        @click="notifyCustomizer('intro_title')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="mb-1 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover/intro-title:inline-flex"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Judul & Aksen
                        </span>
                        <h2
                            class="text-2xl font-extrabold leading-tight tracking-tight text-[#1B4D20] dark:text-[#52c25e] sm:text-3xl lg:text-4xl"
                        >
                            {{ getSetting('intro_title', 'Merawat Ikatan') }}<br />
                            {{ getSetting('intro_title_sub', 'Menjadi') }}
                            <span class="text-[#B48200] dark:text-[#F5B800]">
                                {{ getSetting('intro_title_accent', 'Abadi!') }}
                            </span>
                        </h2>
                    </div>
                    <div
                        class="lg:col-span-7"
                        :class="[
                            isCustomizer
                                ? 'group/intro-desc cursor-pointer rounded-2xl border-2 border-dashed border-[#F5B800]/70 p-2.5 transition hover:bg-[#F5B800]/10'
                                : '',
                        ]"
                        @click="notifyCustomizer('intro_desc')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="mb-1 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover/intro-desc:inline-flex"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Deskripsi Editorial
                        </span>
                        <div
                            class="text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm lg:text-base prose dark:prose-invert max-w-none"
                            v-html="formatIntroDescription(getSetting('intro_description', defaultIntroDesc))"
                        />
                    </div>
                </div>

                <!-- 3 Feature Highlight Cards (Dual Theme Responsive Cards - 1080p Standard) -->
                <div class="mt-8 grid gap-4 sm:grid-cols-3 sm:gap-5">
                    <!-- Kartu 1: Struktur Silsilah -->
                    <div
                        class="group flex flex-col items-center rounded-3xl border border-zinc-200/90 bg-white/90 p-5 text-center shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#1B4D20]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 sm:p-6"
                        :class="[
                            isCustomizer
                                ? 'cursor-pointer border-2 border-dashed border-[#F5B800]/60 hover:bg-[#F5B800]/10'
                                : '',
                        ]"
                        @click="notifyCustomizer('intro_card1')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="mb-1.5 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Kartu 1
                        </span>
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] transition-transform duration-300 group-hover:scale-110 dark:bg-[#1B4D20]/30 dark:text-[#52c25e]"
                        >
                            <component
                                :is="getIntroIcon(getSetting('intro_card1_icon', 'tree'))"
                                class="h-5 w-5"
                            />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            {{ getSetting('intro_card1_title', 'Struktur Silsilah Terorganisir') }}
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{ getSetting('intro_card1_desc', 'Navigasi vertikal memudahkan melihat jalur keturunan dari kakek-nenek buyut hingga cicit.') }}
                        </p>
                    </div>

                    <!-- Kartu 2: Arsip Kisah & Riwayat -->
                    <div
                        class="group flex flex-col items-center rounded-3xl border border-zinc-200/90 bg-white/90 p-5 text-center shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#F5B800]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 sm:p-6"
                        :class="[
                            isCustomizer
                                ? 'cursor-pointer border-2 border-dashed border-[#F5B800]/60 hover:bg-[#F5B800]/10'
                                : '',
                        ]"
                        @click="notifyCustomizer('intro_card2')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="mb-1.5 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Kartu 2
                        </span>
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F5B800]/15 text-[#b88a00] transition-transform duration-300 group-hover:scale-110 dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                        >
                            <component
                                :is="getIntroIcon(getSetting('intro_card2_icon', 'book'))"
                                class="h-5 w-5"
                            />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            {{ getSetting('intro_card2_title', 'Arsip Kisah & Riwayat') }}
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{ getSetting('intro_card2_desc', 'Simpan memori, tempat/tanggal lahir, serta catatan perjuangan keluarga besar Sukapura.') }}
                        </p>
                    </div>

                    <!-- Kartu 3: Ruang Silaturahmi Digital -->
                    <div
                        class="group flex flex-col items-center rounded-3xl border border-zinc-200/90 bg-white/90 p-5 text-center shadow-sm backdrop-blur-md transition hover:-translate-y-1 hover:border-[#1B4D20]/60 hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900/60 dark:hover:bg-zinc-900 sm:p-6"
                        :class="[
                            isCustomizer
                                ? 'cursor-pointer border-2 border-dashed border-[#F5B800]/60 hover:bg-[#F5B800]/10'
                                : '',
                        ]"
                        @click="notifyCustomizer('intro_card3')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="mb-1.5 hidden items-center gap-1 rounded-full bg-[#F5B800] px-2 py-0.5 text-[9px] font-black text-[#1B4D20] shadow-md group-hover:inline-flex"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Kartu 3
                        </span>
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#1B4D20]/10 text-[#1B4D20] transition-transform duration-300 group-hover:scale-110 dark:bg-[#1B4D20]/30 dark:text-[#52c25e]"
                        >
                            <component
                                :is="getIntroIcon(getSetting('intro_card3_icon', 'users'))"
                                class="h-5 w-5"
                            />
                        </div>
                        <h3
                            class="mt-3.5 text-base font-bold text-zinc-900 dark:text-white sm:text-lg"
                        >
                            {{ getSetting('intro_card3_title', 'Ruang Silaturahmi Digital') }}
                        </h3>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{ getSetting('intro_card3_desc', 'Memudahkan anggota keluarga yang merantau untuk tetap saling mengenal saudara satu garis keturunan.') }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 3: POHON SILSILAH KELUARGA (Interactive Visualizer)   -->
            <!-- ============================================================== -->
            <section
                id="pohon-keluarga"
                class="relative pb-12 sm:pb-16 lg:pb-20"
            >
                <!-- Dual Theme Container Card (1080p Standard) -->
                <div
                    class="rounded-[2rem] border border-zinc-200 bg-white p-6 text-zinc-900 shadow-xl transition-colors duration-300 dark:border-zinc-800 dark:bg-zinc-950/95 dark:text-white dark:shadow-2xl sm:rounded-[2.5rem] sm:p-8 lg:p-10"
                    style="
                        background-image:
                            linear-gradient(
                                to right,
                                rgba(150, 150, 150, 0.07) 1px,
                                transparent 1px
                            ),
                            linear-gradient(
                                to bottom,
                                rgba(150, 150, 150, 0.07) 1px,
                                transparent 1px
                            );
                        background-size: 32px 32px;
                    "
                >
                    <!-- Header -->
                    <div
                        class="flex flex-col justify-between gap-4 border-b border-zinc-200 pb-5 dark:border-zinc-800 sm:flex-row sm:items-end sm:pb-6"
                    >
                        <div
                            :class="[
                                isCustomizer
                                    ? 'group relative cursor-pointer rounded-2xl border-2 border-dashed border-[#1B4D20]/50 p-2.5 transition hover:border-[#1B4D20] hover:bg-[#1B4D20]/5 dark:border-[#52c25e]/50 dark:hover:bg-[#52c25e]/10'
                                    : '',
                            ]"
                            @click="notifyCustomizer('tree_header')"
                        >
                            <span
                                v-if="isCustomizer"
                                class="absolute -top-3 -right-2 z-20 hidden items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[9px] font-black text-white shadow-md group-hover:inline-flex dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            >
                                <Pencil class="h-2.5 w-2.5" />
                                Edit Header Silsilah
                            </span>
                            <span
                                class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#52c25e]"
                                >{{ getSetting('tree_badge', 'Diagram Silsilah') }}</span
                            >
                            <h2
                                class="text-2xl font-extrabold tracking-tight text-[#1B4D20] dark:text-[#52c25e] sm:text-3xl lg:text-4xl"
                            >
                                {{ getSetting('tree_title', 'Pohon Silsilah Keluarga') }}
                            </h2>
                            <p
                                class="mt-1 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm"
                            >
                                {{ getSetting('tree_subtitle', 'Klik pada salah satu kotak anggota keluarga untuk melihat rincian biodata lengkap') }}
                            </p>
                        </div>

                        <!-- Zoom & View Mode Controls -->
                        <div class="flex items-center gap-2">
                            <div
                                class="inline-flex rounded-full bg-[#EEF3EE] p-1 dark:bg-zinc-900"
                            >
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition sm:px-4"
                                    :class="
                                        activeTab === 'preview'
                                            ? 'bg-[#1B4D20] text-white shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                                    "
                                    @click="activeTab = 'preview'"
                                >
                                    {{ getSetting('tree_tab_interactive', 'Diagram Interaktif') }}
                                </button>
                                <button
                                    type="button"
                                    class="rounded-full px-3 py-1 text-xs font-bold transition sm:px-4"
                                    :class="
                                        activeTab === 'empty'
                                            ? 'bg-[#1B4D20] text-white shadow-sm dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                                    "
                                    @click="activeTab = 'empty'"
                                >
                                    {{ getSetting('tree_tab_empty', 'Status Kosong') }}
                                </button>
                            </div>

                            <div
                                v-if="activeTab === 'preview'"
                                class="flex items-center gap-1.5 border-l border-zinc-200 pl-2 dark:border-zinc-800 sm:pl-3"
                            >
                                <button
                                    type="button"
                                    data-tree-zoom="out"
                                    data-tooltip-title="Perkecil Bagan Silsilah (-)"
                                    data-tooltip-desc="Perkecil skala tampilan bagan silsilah untuk melihat gambaran umum beberapa generasi."
                                    title="Perkecil"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:p-2"
                                    @click="zoomOut"
                                >
                                    <ZoomOut class="h-4 w-4" />
                                </button>
                                <span
                                    class="px-1 text-xs font-bold text-zinc-600 dark:text-zinc-300"
                                    >{{ Math.round(zoomLevel * 100) }}%</span
                                >
                                <button
                                    type="button"
                                    data-tree-zoom="in"
                                    data-tooltip-title="Perbesar Bagan Silsilah (+)"
                                    data-tooltip-desc="Perbesar skala diagram agar nama wargi dan garis hubungan terlihat lebih besar dan detail."
                                    title="Perbesar"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:p-2"
                                    @click="zoomIn"
                                >
                                    <ZoomIn class="h-4 w-4" />
                                </button>
                                <button
                                    type="button"
                                    data-tree-zoom="reset"
                                    data-tooltip-title="Atur Ulang Zoom (100%)"
                                    data-tooltip-desc="Kembalikan skala perbesaran pohon keluarga ke ukuran normal standar 100%."
                                    title="Reset Zoom"
                                    class="rounded-lg border border-zinc-200 bg-white p-1.5 text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:p-2"
                                    @click="resetZoom"
                                >
                                    <RotateCcw class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Guide Instructions Card -->
                    <div
                        class="mt-5 rounded-2xl border border-[#1B4D20]/20 bg-[#EEF3EE]/80 p-4 dark:border-zinc-800 dark:bg-zinc-900/70 sm:p-5"
                        :class="[
                            isCustomizer
                                ? 'group relative cursor-pointer border-2 border-dashed border-[#1B4D20]/60 transition hover:bg-[#EEF3EE] dark:border-[#52c25e]/60'
                                : '',
                        ]"
                        @click="notifyCustomizer('tree_guide')"
                    >
                        <span
                            v-if="isCustomizer"
                            class="absolute -top-3 right-4 z-20 hidden items-center gap-1 rounded-full bg-[#1B4D20] px-2 py-0.5 text-[9px] font-black text-white shadow-md group-hover:inline-flex dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Pencil class="h-2.5 w-2.5" />
                            Edit Panduan Diagram
                        </span>
                        <div
                            class="flex items-center gap-2 text-xs font-bold text-[#1B4D20] dark:text-[#52c25e] sm:text-sm"
                        >
                            <Info class="h-4 w-4 text-[#F5B800]" />
                            <span>{{ getSetting('tree_guide_title', 'Panduan Membaca Diagram') }}</span>
                        </div>
                        <div
                            class="mt-3 grid gap-3 text-xs sm:grid-cols-4 sm:gap-4"
                        >
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >{{ getSetting('tree_step1_label', '1. Arah Vertikal:') }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ getSetting('tree_step1_desc', 'Generasi pendiri di paling atas, garis anak menurun ke bawah.') }}
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >{{ getSetting('tree_step2_label', '2. Garis Keturunan:') }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ getSetting('tree_step2_desc', 'Menghubungkan orang tua dengan anak kandungnya.') }}
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >{{ getSetting('tree_step3_label', '3. Tingkat Generasi:') }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ getSetting('tree_step3_desc', 'Setiap baris mengelompokkan generasi keturunan yang setara.') }}
                                </p>
                            </div>
                            <div
                                class="shadow-xs rounded-xl border border-zinc-100 bg-white p-3 dark:border-zinc-800 dark:bg-zinc-900/90"
                            >
                                <strong class="text-zinc-800 dark:text-zinc-200"
                                    >{{ getSetting('tree_step4_label', '4. Klik Kartu:') }}</strong
                                >
                                <p
                                    class="mt-0.5 text-[11px] text-zinc-600 dark:text-zinc-400"
                                >
                                    {{ getSetting('tree_step4_desc', 'Klik kotak nama untuk membuka rincian riwayat lengkap.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- TREE CANVAS -->
                    <div
                        v-if="activeTab === 'preview'"
                        class="relative my-8 overflow-x-auto rounded-3xl border border-zinc-200 bg-zinc-50/70 p-6 dark:border-zinc-800 dark:bg-zinc-900/40 sm:p-10"
                        :class="[
                            isCustomizer
                                ? 'group border-2 border-dashed border-[#1B4D20]/40'
                                : '',
                        ]"
                    >
                        <div
                            v-if="isCustomizer"
                            class="absolute top-3 right-3 z-30 flex cursor-pointer items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[10px] font-bold text-white shadow-md hover:bg-[#153e19] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="notifyCustomizer('tree_nodes')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Node Silsilah</span>
                        </div>

                        <div
                            class="flex min-w-[760px] flex-col items-center transition-transform duration-200"
                            :style="{
                                transform: `scale(${zoomLevel})`,
                                transformOrigin: 'top center',
                            }"
                        >
                            <!-- Hidden File Input for Click-to-upload on Any Member (Only in Customizer) -->
                            <input
                                v-if="canEditTreePhoto"
                                ref="memberFileInputRef"
                                type="file"
                                accept="image/png,image/jpeg,image/jpg,image/webp,image/gif,image/svg+xml"
                                class="hidden"
                                @change="onMemberFileInputChange"
                            />

                            <!-- Gen 1 Root Node (Live Drag & Drop Photo + Details) -->
                            <div class="flex flex-col items-center">
                                <div
                                    class="group/node relative w-64 cursor-pointer rounded-2xl border-2 bg-white p-4 pt-5 text-center shadow-lg transition-all duration-200 dark:bg-zinc-900"
                                    :class="[
                                        canEditTreePhoto && draggingOverMemberId === displayTree.id
                                            ? 'border-[#F5B800] ring-4 ring-[#F5B800]/40 scale-[1.03] shadow-2xl'
                                            : 'border-[#1B4D20] hover:-translate-y-1 hover:border-[#F5B800] hover:shadow-xl dark:border-[#52c25e]',
                                    ]"
                                    @dragenter="canEditTreePhoto ? onMemberDragEnter($event, displayTree) : null"
                                    @dragover="canEditTreePhoto ? onMemberDragOver($event, displayTree) : null"
                                    @dragleave="canEditTreePhoto ? onMemberDragLeave($event, displayTree) : null"
                                    @drop="canEditTreePhoto ? onMemberDrop($event, displayTree) : null"
                                    @click="
                                        if (isCustomizer) notifyCustomizer('tree_nodes');
                                        openMemberDetail(displayTree);
                                    "
                                >
                                    <!-- Real-time Drag and Drop Active Overlay (WordPress Style - Only when Superadmin in Customizer) -->
                                    <div
                                        v-if="canEditTreePhoto && draggingOverMemberId === displayTree.id"
                                        class="absolute inset-0 z-20 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#F5B800] bg-emerald-950/90 p-4 text-center text-white backdrop-blur-xs"
                                    >
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-[#F5B800] text-[#1B4D20] shadow-lg animate-bounce">
                                            <UploadCloud class="h-6 w-6 stroke-[2.5]" />
                                        </div>
                                        <div class="mt-2 text-xs font-black text-[#F5B800]">
                                            Lepaskan Foto di Sini
                                        </div>
                                        <div class="text-[10px] text-zinc-200">
                                            Ganti foto {{ displayTree.name }} secara langsung
                                        </div>
                                    </div>

                                    <!-- Ancestor Photo Frame with Crown Badge & Camera Hover Trigger -->
                                    <div class="relative mx-auto mb-3 flex w-fit justify-center">
                                        <div
                                            class="group/avatar relative h-20 w-20 overflow-hidden rounded-full border-2 border-white bg-gradient-to-br from-emerald-100 via-amber-50 to-emerald-200 shadow-md ring-4 ring-[#F5B800] ring-offset-2 ring-offset-white transition-transform duration-200 group-hover/node:scale-105 dark:border-zinc-800 dark:from-emerald-950 dark:via-zinc-800 dark:to-zinc-900 dark:ring-[#F5B800] dark:ring-offset-zinc-900"
                                            :title="canEditTreePhoto ? 'Tarik & lepas foto ke sini atau klik untuk mengganti foto' : displayTree.name"
                                            @click.stop="canEditTreePhoto ? triggerMemberPhotoSelect(displayTree) : openMemberDetail(displayTree)"
                                        >
                                            <!-- Loaded Photo -->
                                            <img
                                                v-if="displayTree.photo"
                                                :src="displayTree.photo"
                                                :alt="displayTree.name"
                                                class="h-full w-full object-cover transition duration-300"
                                            />
                                            <!-- Default Regal Ancestor Avatar Placeholder -->
                                            <div
                                                v-else
                                                class="flex h-full w-full flex-col items-center justify-center text-[#1B4D20] dark:text-[#F5B800]"
                                            >
                                                <svg class="h-10 w-10 text-[#1B4D20]/75 dark:text-[#F5B800]/90" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z" />
                                                </svg>
                                            </div>

                                            <!-- Uploading Spinner Overlay -->
                                            <div
                                                v-if="canEditTreePhoto && uploadingMemberId === displayTree.id"
                                                class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-black/60 text-white backdrop-blur-xs"
                                            >
                                                <RefreshCw class="h-5 w-5 animate-spin text-[#F5B800]" />
                                                <span class="mt-1 text-[8px] font-bold text-white">Menyimpan...</span>
                                            </div>

                                            <!-- Hover Camera Overlay (WordPress Live Edit feel - ONLY when canEditTreePhoto) -->
                                            <div
                                                v-else-if="canEditTreePhoto"
                                                class="absolute inset-0 flex flex-col items-center justify-center bg-black/55 text-white opacity-0 transition-opacity duration-200 group-hover/avatar:opacity-100"
                                            >
                                                <Camera class="h-5 w-5 text-[#F5B800]" />
                                                <span class="mt-0.5 text-[8px] font-bold uppercase tracking-wider text-white">
                                                    Ganti Foto
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Royal Crown Badge at bottom-right corner of avatar -->
                                        <div
                                            class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-[#1B4D20] text-[#F5B800] shadow-md ring-2 ring-white dark:ring-zinc-900"
                                            title="Leluhur Utama • Akar Silsilah"
                                        >
                                            <Crown class="h-3.5 w-3.5 fill-[#F5B800]" />
                                        </div>
                                    </div>

                                    <!-- Ancestor Name & Spouse Info -->
                                    <div
                                        class="text-base font-bold text-zinc-900 transition group-hover/node:text-[#1B4D20] dark:text-white dark:group-hover/node:text-[#F5B800]"
                                    >
                                        {{ displayTree.name }}
                                    </div>
                                    <div
                                        v-if="displayTree.spouse"
                                        class="mt-0.5 text-[11px] font-medium text-zinc-500 dark:text-zinc-400"
                                    >
                                        Pasangan: {{ displayTree.spouse }}
                                    </div>
                                    <div
                                        v-if="displayTree.alias"
                                        class="text-[10px] text-zinc-400 dark:text-zinc-500"
                                    >
                                        {{ displayTree.alias }}
                                    </div>

                                    <!-- Drag & Drop Hint Helper Pill (Subtle WordPress style badge - ONLY when canEditTreePhoto) -->
                                    <div
                                        v-if="canEditTreePhoto"
                                        class="mt-2.5 inline-flex items-center gap-1 rounded-full border border-dashed border-amber-300 bg-amber-50/70 px-2.5 py-0.5 text-[9px] font-medium text-amber-800 transition hover:bg-amber-100/90 dark:border-amber-700/50 dark:bg-amber-950/30 dark:text-amber-300"
                                        @click.stop="triggerMemberPhotoSelect(displayTree)"
                                    >
                                        <Camera class="h-2.5 w-2.5 text-[#F5B800]" />
                                        <span>Tarik & lepas foto di sini</span>
                                    </div>
                                </div>
                                <!-- Connector -->
                                <div
                                    class="h-8 w-0.5 bg-[#1B4D20]/60 dark:bg-[#52c25e]/60"
                                ></div>
                                <div
                                    class="h-0.5 w-[560px] bg-[#1B4D20]/60 dark:bg-[#52c25e]/60"
                                ></div>
                            </div>

                            <!-- Gen 2 Children Nodes -->
                            <div class="mt-0 flex w-[680px] justify-between">
                                <div
                                    v-for="child in displayTree.children"
                                    :key="child.id"
                                    class="flex flex-col items-center"
                                >
                                    <div
                                        class="h-6 w-0.5 bg-[#1B4D20]/60 dark:bg-[#52c25e]/60"
                                    ></div>
                                    <div
                                        class="group/cnode relative w-48 cursor-pointer rounded-2xl border bg-white p-3.5 text-center shadow-sm transition-all duration-200 dark:bg-zinc-900"
                                        :class="[
                                            canEditTreePhoto && draggingOverMemberId === child.id
                                                ? 'border-[#F5B800] ring-4 ring-[#F5B800]/40 scale-[1.03] shadow-xl'
                                                : 'border-zinc-200 hover:-translate-y-1 hover:border-[#1B4D20] hover:shadow-md dark:border-zinc-700/80 dark:hover:border-[#F5B800]',
                                        ]"
                                        @dragenter="canEditTreePhoto ? onMemberDragEnter($event, child) : null"
                                        @dragover="canEditTreePhoto ? onMemberDragOver($event, child) : null"
                                        @dragleave="canEditTreePhoto ? onMemberDragLeave($event, child) : null"
                                        @drop="canEditTreePhoto ? onMemberDrop($event, child) : null"
                                        @click="
                                            if (isCustomizer) notifyCustomizer('tree_nodes');
                                            openMemberDetail(child);
                                        "
                                    >
                                        <!-- Real-time Drag and Drop Active Overlay (WordPress Style) -->
                                        <div
                                            v-if="canEditTreePhoto && draggingOverMemberId === child.id"
                                            class="absolute inset-0 z-20 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#F5B800] bg-emerald-950/90 p-2 text-center text-white backdrop-blur-xs"
                                        >
                                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F5B800] text-[#1B4D20] shadow-md animate-bounce">
                                                <UploadCloud class="h-4 w-4 stroke-[2.5]" />
                                            </div>
                                            <div class="mt-1 text-[11px] font-black text-[#F5B800]">
                                                Lepaskan Foto
                                            </div>
                                            <div class="line-clamp-1 text-[9px] text-zinc-200">
                                                {{ child.name }}
                                            </div>
                                        </div>

                                        <span
                                            class="rounded-full bg-zinc-100 px-2 py-0.5 text-[9px] font-bold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300"
                                        >
                                            Generasi 2
                                        </span>

                                        <!-- Avatar Frame -->
                                        <div class="relative mx-auto my-2 flex w-fit justify-center">
                                            <div
                                                class="group/avatar relative h-14 w-14 overflow-hidden rounded-full border-2 border-white bg-gradient-to-br from-emerald-100 via-zinc-50 to-emerald-200 shadow-sm ring-2 ring-[#1B4D20] transition-transform duration-200 group-hover/cnode:scale-105 dark:border-zinc-800 dark:from-emerald-950 dark:via-zinc-800 dark:to-zinc-900 dark:ring-[#52c25e]"
                                                :title="canEditTreePhoto ? 'Tarik & lepas foto ke sini atau klik untuk mengganti foto' : child.name"
                                                @click.stop="canEditTreePhoto ? triggerMemberPhotoSelect(child) : openMemberDetail(child)"
                                            >
                                                <!-- Loaded Photo -->
                                                <img
                                                    v-if="child.photo"
                                                    :src="child.photo"
                                                    :alt="child.name"
                                                    class="h-full w-full object-cover transition duration-300"
                                                />
                                                <!-- Default Silhouette Avatar -->
                                                <div
                                                    v-else
                                                    class="flex h-full w-full flex-col items-center justify-center text-[#1B4D20] dark:text-[#52c25e]"
                                                >
                                                    <svg class="h-7 w-7 text-[#1B4D20]/70 dark:text-[#52c25e]/80" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z" />
                                                    </svg>
                                                </div>

                                                <!-- Uploading Spinner Overlay -->
                                                <div
                                                    v-if="canEditTreePhoto && uploadingMemberId === child.id"
                                                    class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-black/60 text-white backdrop-blur-xs"
                                                >
                                                    <RefreshCw class="h-4 w-4 animate-spin text-[#F5B800]" />
                                                    <span class="mt-0.5 text-[7px] font-bold text-white">Menyimpan...</span>
                                                </div>

                                                <!-- Hover Camera Overlay (Customizer Only) -->
                                                <div
                                                    v-else-if="canEditTreePhoto"
                                                    class="absolute inset-0 flex flex-col items-center justify-center bg-black/55 text-white opacity-0 transition-opacity duration-200 group-hover/avatar:opacity-100"
                                                >
                                                    <Camera class="h-4 w-4 text-[#F5B800]" />
                                                    <span class="mt-0.5 text-[7px] font-bold uppercase tracking-wider text-white">
                                                        Ganti Foto
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="mt-1 text-xs font-bold text-zinc-900 transition group-hover/cnode:text-[#1B4D20] dark:text-white dark:group-hover/cnode:text-[#F5B800]"
                                        >
                                            {{ child.name }}
                                        </div>
                                        <div
                                            class="text-[10px] text-zinc-400 dark:text-zinc-400"
                                        >
                                            {{ child.alias }}
                                        </div>

                                        <!-- Drag & Drop Hint Helper Pill (Customizer Only) -->
                                        <div
                                            v-if="canEditTreePhoto"
                                            class="mt-2 inline-flex items-center gap-1 rounded-full border border-dashed border-amber-300 bg-amber-50/70 px-2 py-0.5 text-[8px] font-medium text-amber-800 transition hover:bg-amber-100/90 dark:border-amber-700/50 dark:bg-amber-950/30 dark:text-amber-300"
                                            @click.stop="triggerMemberPhotoSelect(child)"
                                        >
                                            <Camera class="h-2 w-2 text-[#F5B800]" />
                                            <span>Tarik & lepas foto</span>
                                        </div>
                                    </div>

                                    <!-- Gen 3 Grandchildren -->
                                    <div
                                        v-if="
                                            child.children &&
                                            child.children.length > 0
                                        "
                                        class="flex flex-col items-center"
                                    >
                                        <div
                                            class="h-6 w-0.5 bg-zinc-300 dark:bg-zinc-700"
                                        ></div>
                                        <div class="flex gap-2">
                                            <div
                                                v-for="gc in child.children"
                                                :key="gc.id"
                                                class="shadow-xs group/gcnode relative w-32 cursor-pointer rounded-xl border bg-white p-2 text-center transition-all duration-200 dark:bg-zinc-900"
                                                :class="[
                                                    canEditTreePhoto && draggingOverMemberId === gc.id
                                                        ? 'border-[#F5B800] ring-3 ring-[#F5B800]/40 scale-[1.04] shadow-lg'
                                                        : 'border-zinc-200 hover:-translate-y-0.5 hover:border-[#1B4D20] hover:shadow-sm dark:border-zinc-700/80 dark:hover:border-[#F5B800]',
                                                ]"
                                                @dragenter="canEditTreePhoto ? onMemberDragEnter($event, gc) : null"
                                                @dragover="canEditTreePhoto ? onMemberDragOver($event, gc) : null"
                                                @dragleave="canEditTreePhoto ? onMemberDragLeave($event, gc) : null"
                                                @drop="canEditTreePhoto ? onMemberDrop($event, gc) : null"
                                                @click="
                                                    if (isCustomizer) notifyCustomizer('tree_nodes');
                                                    openMemberDetail(gc);
                                                "
                                            >
                                                <!-- Real-time Drag and Drop Active Overlay (WordPress Style) -->
                                                <div
                                                    v-if="canEditTreePhoto && draggingOverMemberId === gc.id"
                                                    class="absolute inset-0 z-20 flex flex-col items-center justify-center rounded-xl border border-dashed border-[#F5B800] bg-emerald-950/90 p-1 text-center text-white backdrop-blur-xs"
                                                >
                                                    <div class="flex h-7 w-7 items-center justify-center rounded-full bg-[#F5B800] text-[#1B4D20] shadow-xs animate-bounce">
                                                        <UploadCloud class="h-3.5 w-3.5 stroke-[2.5]" />
                                                    </div>
                                                    <div class="mt-0.5 text-[9px] font-black text-[#F5B800]">
                                                        Lepaskan Foto
                                                    </div>
                                                    <div class="truncate text-[8px] text-zinc-200">
                                                        {{ gc.name }}
                                                    </div>
                                                </div>

                                                <!-- Gen 3 Badge -->
                                                <span
                                                    class="rounded-full bg-[#EEF3EE] px-1.5 py-0.5 text-[8px] font-bold text-[#1B4D20] dark:bg-[#1B4D20]/40 dark:text-[#52c25e]"
                                                >
                                                    Gen 3
                                                </span>

                                                <!-- Avatar Frame -->
                                                <div class="relative mx-auto my-1.5 flex w-fit justify-center">
                                                    <div
                                                        class="group/avatar relative h-10 w-10 overflow-hidden rounded-full border border-white bg-gradient-to-br from-amber-50 via-zinc-100 to-emerald-50 shadow-xs ring-1 ring-[#F5B800]/80 transition-transform duration-200 group-hover/gcnode:scale-105 dark:border-zinc-800 dark:from-zinc-800 dark:to-zinc-900 dark:ring-[#F5B800]"
                                                        :title="canEditTreePhoto ? 'Tarik & lepas foto ke sini atau klik untuk mengganti foto' : gc.name"
                                                        @click.stop="canEditTreePhoto ? triggerMemberPhotoSelect(gc) : openMemberDetail(gc)"
                                                    >
                                                        <!-- Loaded Photo -->
                                                        <img
                                                            v-if="gc.photo"
                                                            :src="gc.photo"
                                                            :alt="gc.name"
                                                            class="h-full w-full object-cover transition duration-300"
                                                        />
                                                        <!-- Default Silhouette Avatar -->
                                                        <div
                                                            v-else
                                                            class="flex h-full w-full flex-col items-center justify-center text-[#1B4D20] dark:text-[#F5B800]"
                                                        >
                                                            <svg class="h-5 w-5 text-[#1B4D20]/60 dark:text-[#F5B800]/70" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z" />
                                                            </svg>
                                                        </div>

                                                        <!-- Uploading Spinner Overlay -->
                                                        <div
                                                            v-if="canEditTreePhoto && uploadingMemberId === gc.id"
                                                            class="absolute inset-0 z-10 flex flex-col items-center justify-center bg-black/60 text-white backdrop-blur-xs"
                                                        >
                                                            <RefreshCw class="h-3.5 w-3.5 animate-spin text-[#F5B800]" />
                                                        </div>

                                                        <!-- Hover Camera Overlay (Customizer Only) -->
                                                        <div
                                                            v-else-if="canEditTreePhoto"
                                                            class="absolute inset-0 flex flex-col items-center justify-center bg-black/55 text-white opacity-0 transition-opacity duration-200 group-hover/avatar:opacity-100"
                                                        >
                                                            <Camera class="h-3.5 w-3.5 text-[#F5B800]" />
                                                        </div>
                                                    </div>
                                                </div>

                                                <div
                                                    class="truncate text-[11px] font-bold text-zinc-900 group-hover/gcnode:text-[#1B4D20] dark:text-white dark:group-hover/gcnode:text-[#F5B800]"
                                                >
                                                    {{ gc.name }}
                                                </div>
                                                <div
                                                    class="text-[9px] text-zinc-400 dark:text-zinc-400"
                                                >
                                                    {{ gc.alias }}
                                                </div>

                                                <!-- Drag & Drop Hint Helper Pill (Customizer Only) -->
                                                <div
                                                    v-if="canEditTreePhoto"
                                                    class="mt-1.5 inline-flex items-center gap-0.5 rounded-full border border-dashed border-amber-300 bg-amber-50/70 px-1.5 py-0.5 text-[7px] font-medium text-amber-800 transition hover:bg-amber-100/90 dark:border-amber-700/50 dark:bg-amber-950/30 dark:text-amber-300"
                                                    @click.stop="triggerMemberPhotoSelect(gc)"
                                                >
                                                    <Camera class="h-2 w-2 text-[#F5B800]" />
                                                    <span>Foto</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- EMPTY STATE ALTERNATIVE -->
                    <div
                        v-else
                        class="my-8 flex min-h-[300px] flex-col items-center justify-center rounded-3xl border-2 border-dashed border-zinc-200 bg-zinc-50/50 p-8 text-center dark:border-zinc-800 dark:bg-zinc-900/30"
                    >
                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-full bg-zinc-100 text-zinc-400 dark:bg-zinc-800 dark:text-zinc-400"
                        >
                            <Users class="h-7 w-7" />
                        </div>
                        <h3
                            class="mt-4 text-base font-bold text-zinc-800 dark:text-zinc-200"
                        >
                            {{ getSetting('tree_empty_title', 'Belum ada data anggota keluarga yang aktif.') }}
                        </h3>
                        <p
                            class="mt-1 text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            {{ getSetting('tree_empty_subtitle', 'Silakan beralih ke tab "Diagram Interaktif" untuk melihat contoh silsilah.') }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============================================================== -->
            <!-- SECTION 4: FAQ & CONTACT SECTION ("Bring Your Vision to Life") -->
            <!-- ============================================================== -->
            <section id="faq-section" class="py-12 sm:py-16 lg:py-20">
                <!-- Section Header Row -->
                <div
                    class="relative mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
                    :class="[
                        isCustomizer
                            ? 'group/faq-hdr rounded-2xl border-2 border-dashed border-[#1B4D20]/40 p-4 transition hover:bg-[#1B4D20]/5 dark:border-[#52c25e]/40'
                            : '',
                    ]"
                >
                    <!-- In Customizer Mode: Pill Badge to Edit Header -->
                    <button
                        v-if="isCustomizer"
                        type="button"
                        class="absolute -top-3.5 left-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white shadow-md hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        @click="openFaqQuickEdit('faq_title')"
                    >
                        <Pencil class="h-3 w-3" />
                        <span>Edit Header FAQ</span>
                    </button>

                    <div
                        :class="isCustomizer ? 'cursor-pointer' : ''"
                        @click="isCustomizer ? openFaqQuickEdit('faq_title') : null"
                    >
                        <span
                            class="text-xs font-bold uppercase tracking-wider text-[#1B4D20] dark:text-[#52c25e]"
                        >
                            {{ getSetting('faq_badge', 'Tanya Jawab') }}
                        </span>
                        <h2
                            class="mt-1 text-2xl font-extrabold tracking-tight text-[#1B4D20] dark:text-[#52c25e] sm:text-3xl lg:text-4xl"
                        >
                            {{ getSetting('faq_title', 'Pertanyaan yang Sering Diajukan') }}
                        </h2>
                        <p
                            class="mt-2 max-w-2xl text-xs text-zinc-600 dark:text-zinc-400 sm:text-sm"
                        >
                            {{ getSetting('faq_description', 'Temukan jawaban seputar pendaftaran anggota keluarga, penelusuran garis keturunan, dan privasi data silsilah KWS.') }}
                        </p>
                    </div>

                    <a
                        :href="getSetting('faq_btn_url', '/faq')"
                        class="inline-flex flex-shrink-0 items-center gap-2 rounded-full border border-zinc-200 bg-white px-5 py-2.5 text-xs font-bold text-zinc-800 shadow-sm transition hover:border-[#1B4D20] hover:bg-[#1B4D20] hover:text-[#F5B800] dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-200 dark:hover:border-[#F5B800] dark:hover:bg-[#F5B800] dark:hover:text-[#1B4D20] sm:text-sm"
                        :class="isCustomizer ? 'cursor-pointer hover:ring-2 hover:ring-[#1B4D20]' : ''"
                        @click="isCustomizer ? (openFaqQuickEdit('faq_btn_text'), $event.preventDefault()) : null"
                    >
                        <span>{{ getSetting('faq_btn_text', 'Lihat Semua 20 Tanya Jawab (FAQ) Lengkap') }}</span>
                        <ArrowRight class="h-3.5 w-3.5" />
                    </a>
                </div>

                <!-- 2-Column Balanced Grid: Left 5 FAQ Cards & Right Call to Action Card -->
                <div class="grid items-stretch gap-6 lg:grid-cols-12 lg:gap-8">
                    <!-- Left: 5 FAQ Accordion Cards (Equal Height Container) -->
                    <div
                        class="relative flex flex-col justify-between space-y-3 lg:col-span-7"
                    >
                        <!-- In Customizer Mode: Pill bar to manage Master FAQ -->
                        <div
                            v-if="isCustomizer"
                            class="mb-1 flex items-center justify-between rounded-2xl border border-dashed border-[#1B4D20]/40 bg-[#EEF3EE]/60 px-4 py-2.5 text-xs font-bold text-[#1B4D20] dark:border-[#52c25e]/40 dark:bg-zinc-800/80 dark:text-[#52c25e]"
                        >
                            <span class="flex items-center gap-2">
                                <HelpCircle class="h-4 w-4" />
                                <span>Pratinjau 5 Tanya Jawab Teratas</span>
                            </span>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1 rounded-lg bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white shadow-xs hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    @click="openFaqQuickEdit('faq_title')"
                                >
                                    <Pencil class="h-3 w-3" />
                                    <span>Edit Header</span>
                                </button>
                                <a
                                    href="/superadmin/faq"
                                    target="_blank"
                                    class="inline-flex items-center gap-1 rounded-lg border border-[#1B4D20]/30 bg-white px-3 py-1 text-[11px] font-bold text-[#1B4D20] shadow-xs hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                                >
                                    <ExternalLink class="h-3 w-3" />
                                    <span>Master FAQ</span>
                                </a>
                            </div>
                        </div>

                        <div
                            v-for="(faq, index) in faqs"
                            :key="index"
                            class="overflow-hidden rounded-2xl border shadow-sm transition-all duration-300"
                            :class="[
                                openFaqIndex === index
                                    ? 'border-[#1B4D20]/40 bg-white shadow-md dark:border-[#52c25e]/40 dark:bg-zinc-900'
                                    : 'border-zinc-200 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900/70 dark:hover:border-zinc-700',
                            ]"
                        >
                            <button
                                type="button"
                                class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left font-bold text-zinc-900 transition hover:bg-zinc-50 dark:text-white dark:hover:bg-zinc-800/50"
                                :aria-expanded="openFaqIndex === index"
                                @click="toggleFaq(index)"
                            >
                                <span class="text-xs sm:text-sm">{{
                                    faq.q
                                }}</span>
                                <ChevronDown
                                    class="h-4 w-4 flex-shrink-0 text-zinc-400 transition-transform duration-300 ease-in-out"
                                    :class="{
                                        'rotate-180 text-[#1B4D20] dark:text-[#F5B800]':
                                            openFaqIndex === index,
                                    }"
                                />
                            </button>

                            <!-- Smooth Accordion Animated Collapse / Expand -->
                            <div
                                class="grid transition-all duration-300 ease-in-out"
                                :class="
                                    openFaqIndex === index
                                        ? 'grid-rows-[1fr] opacity-100'
                                        : 'grid-rows-[0fr] opacity-0'
                                "
                            >
                                <div class="overflow-hidden">
                                    <div
                                        class="border-t border-zinc-100 bg-zinc-50/80 px-5 py-3.5 text-xs leading-relaxed text-zinc-600 dark:border-zinc-800/80 dark:bg-zinc-950/40 dark:text-zinc-300 sm:text-sm"
                                    >
                                        {{ faq.a }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Call to Action Card (Equal Height & Flush with 5 FAQ Cards) -->
                    <div id="hubungi-kami" class="relative group/faq-cta lg:col-span-5">
                        <!-- In Customizer Mode: Pill Badge to Edit CTA -->
                        <button
                            v-if="isCustomizer"
                            type="button"
                            class="absolute -top-3.5 right-4 z-20 inline-flex items-center gap-1.5 rounded-full bg-[#1B4D20] px-3 py-1 text-[11px] font-bold text-white shadow-md hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="openFaqQuickEdit('faq_cta_title')"
                        >
                            <Pencil class="h-3 w-3" />
                            <span>Edit Kartu Layanan</span>
                        </button>

                        <div
                            class="relative flex h-full flex-col justify-between overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 shadow-xl transition-all duration-300 dark:border-zinc-800 dark:bg-zinc-900/90 dark:shadow-2xl sm:p-7"
                            :class="[
                                isCustomizer
                                    ? 'cursor-pointer hover:border-[#1B4D20] hover:ring-2 hover:ring-[#1B4D20]/20 dark:hover:border-[#F5B800]'
                                    : '',
                            ]"
                            @click="isCustomizer ? openFaqQuickEdit('faq_cta_title') : null"
                        >
                            <!-- Background Accent Glow (Hidden in dark mode for pure dark black) -->
                            <div
                                class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[#1B4D20]/15 blur-2xl dark:hidden"
                            ></div>

                            <div class="text-left">
                                <span
                                    class="inline-block text-xs font-black uppercase tracking-widest text-zinc-950 dark:text-zinc-100"
                                >
                                    {{ getSetting('faq_cta_badge', 'Layanan Anggota') }}
                                </span>
                                <h3
                                    class="mt-2.5 text-xl font-extrabold text-zinc-950 dark:text-white sm:text-2xl"
                                >
                                    {{ getSetting('faq_cta_title', 'Tambahkan Anggota Keluarga Anda!') }}
                                </h3>
                                <p
                                    class="mt-2 text-xs leading-relaxed text-zinc-600 dark:text-zinc-400 sm:text-sm"
                                >
                                    {{ getSetting('faq_cta_desc', 'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.') }}
                                </p>
                            </div>

                            <!-- Quick Form / Action Trigger -->
                            <div class="mt-6 space-y-3">
                                <a
                                    :href="faqWhatsAppUrl"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#1B4D20] py-3 text-xs font-bold text-[#F5B800] shadow-lg shadow-[#1B4D20]/25 transition hover:bg-[#123616] active:scale-95 sm:text-sm"
                                    @click.stop="isCustomizer ? openFaqQuickEdit('faq_cta_btn1_text') : null"
                                >
                                    <MessageCircle class="h-4 w-4" />
                                    <span>{{ getSetting('faq_cta_btn1_text', 'Chat WhatsApp Admin') }}</span>
                                </a>

                                <a
                                    :href="faqEmailUrl"
                                    class="flex w-full items-center justify-center gap-2 rounded-2xl border border-zinc-200 bg-zinc-100 py-3 text-xs font-bold text-zinc-800 transition hover:bg-[#EEF3EE] hover:text-[#1B4D20] active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:text-sm"
                                    @click.stop="isCustomizer ? openFaqQuickEdit('faq_cta_btn2_text') : null"
                                >
                                    <Mail
                                        class="h-4 w-4 text-[#1B4D20] dark:text-[#F5B800]"
                                    />
                                    <span>{{ getSetting('faq_cta_btn2_text', 'Kirim Arsip via Email') }}</span>
                                </a>

                                <div
                                    class="flex items-center gap-2 pt-1 text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    <CheckCircle2
                                        class="h-4 w-4 flex-shrink-0 text-emerald-500"
                                    />
                                    <span>{{ getSetting('faq_cta_note', 'Verifikasi dilakukan bersama pengurus paguyuban KWS.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Quick Edit Modal for FAQ & Layanan Anggota in Live Customizer -->
            <div
                v-if="isCustomizer && showFaqQuickEdit"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
                @click.self="showFaqQuickEdit = false"
            >
                <div
                    class="flex max-h-[90vh] w-full max-w-xl flex-col overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-2xl transition dark:border-zinc-800 dark:bg-zinc-900"
                >
                    <!-- Modal Header -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-800"
                    >
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                            >
                                <HelpCircle class="h-5 w-5" />
                            </div>
                            <div>
                                <h3
                                    class="text-sm font-black text-zinc-900 dark:text-white"
                                >
                                    Edit Langsung: Tanya Jawab & Layanan Anggota
                                </h3>
                                <p
                                    class="text-[11px] text-zinc-500 dark:text-zinc-400"
                                >
                                    Perubahan langsung tersinkronisasi ke web builder dan pratinjau halaman.
                                </p>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                            @click="showFaqQuickEdit = false"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Tabs Switcher -->
                    <div class="flex border-b border-zinc-200 bg-zinc-50 px-6 pt-3 dark:border-zinc-800 dark:bg-zinc-950/60">
                        <button
                            type="button"
                            class="border-b-2 px-4 py-2 text-xs font-bold transition"
                            :class="
                                faqQuickTab === 'header'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="faqQuickTab = 'header'"
                        >
                            Header FAQ & Tautan
                        </button>
                        <button
                            type="button"
                            class="border-b-2 px-4 py-2 text-xs font-bold transition"
                            :class="
                                faqQuickTab === 'cta'
                                    ? 'border-[#1B4D20] text-[#1B4D20] dark:border-[#F5B800] dark:text-[#F5B800]'
                                    : 'border-transparent text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200'
                            "
                            @click="faqQuickTab = 'cta'"
                        >
                            Kartu Layanan Anggota
                        </button>
                    </div>

                    <!-- Modal Body (Scrollable) -->
                    <div class="flex-1 space-y-4 overflow-y-auto p-6">
                        <!-- Tab 1: Header FAQ & Tautan -->
                        <div v-show="faqQuickTab === 'header'" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                    Badge Atas
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_badge"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Tanya Jawab"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                    Judul Seksi
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_title"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Pertanyaan yang Sering Diajukan"
                                    @input="updateFaqQuickForm"
                                />
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                    Deskripsi Seksi
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_description"
                                    rows="3"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Deskripsi penjelasan seputar tanya jawab..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Teks Tombol Kanan
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_btn_text"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Lihat Semua 20 Tanya Jawab (FAQ) Lengkap"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        URL / Tautan Tombol
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_btn_url"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: /faq"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <div class="rounded-2xl border border-emerald-200 bg-[#EEF3EE]/80 p-3.5 dark:border-emerald-800/60 dark:bg-zinc-800/60">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs font-bold text-[#1B4D20] dark:text-[#52c25e]">
                                            Kelola Butir Tanya Jawab (Master FAQ)
                                        </div>
                                        <p class="text-[11px] text-zinc-600 dark:text-zinc-400">
                                            Tambah pertanyaan baru, susun urutan, atau aktifkan/nonaktifkan FAQ.
                                        </p>
                                    </div>
                                    <a
                                        href="/superadmin/faq"
                                        target="_blank"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-[#1B4D20] px-3 py-1.5 text-xs font-bold text-white shadow-xs hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                    >
                                        <span>Buka Master FAQ</span>
                                        <ExternalLink class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: Kartu Layanan Anggota -->
                        <div v-show="faqQuickTab === 'cta'" class="space-y-4">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Badge Kartu
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_badge"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Layanan Anggota"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Judul Kartu
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_title"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Tambahkan Anggota Keluarga Anda!"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                    Deskripsi Layanan
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_cta_desc"
                                    rows="3"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Jelaskan cara menghubungi admin..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Teks Tombol WhatsApp
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn1_text"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Chat WhatsApp Admin"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Nomor WA / URL Khusus
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn1_url"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Kosongkan untuk pakai default kontak"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <!-- Template Pesan Otomatis WhatsApp -->
                            <div>
                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                    Template Pesan WhatsApp (Otomatis Muncul Saat Diklik)
                                </label>
                                <textarea
                                    v-model="faqQuickForm.faq_cta_btn1_message"
                                    rows="2"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Tulis pesan template WhatsApp yang otomatis terisi saat pengunjung chat..."
                                    @input="updateFaqQuickForm"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Teks Tombol Email
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn2_text"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Kirim Arsip via Email"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Email Khusus
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn2_url"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Kosongkan untuk pakai default surel"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                            </div>

                            <!-- Template Subjek & Isi Pesan Email -->
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Template Subjek Email
                                    </label>
                                    <input
                                        v-model="faqQuickForm.faq_cta_btn2_subject"
                                        type="text"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Contoh: Pengajuan Arsip & Verifikasi Anggota Keluarga - KWS"
                                        @input="updateFaqQuickForm"
                                    />
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        Template Isi Surat Email (Body)
                                    </label>
                                    <textarea
                                        v-model="faqQuickForm.faq_cta_btn2_body"
                                        rows="3"
                                        class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                        placeholder="Tulis template isi email otomatis..."
                                        @input="updateFaqQuickForm"
                                    ></textarea>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                    Catatan Verifikasi Bawah
                                </label>
                                <input
                                    v-model="faqQuickForm.faq_cta_note"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-900 focus:border-[#1B4D20] focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                    placeholder="Contoh: Verifikasi dilakukan bersama pengurus paguyuban KWS."
                                    @input="updateFaqQuickForm"
                                />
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
                            @click="showFaqQuickEdit = false"
                        >
                            Terapkan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- GLOBAL REUSABLE FOOTER                                         -->
        <!-- ============================================================== -->
        <AppFooter
            :customizer-overrides="customizerOverrides"
            :is-customizer="isCustomizer"
        />

        <!-- ============================================================== -->
        <!-- MEMBER DETAIL MODAL                                            -->
        <!-- ============================================================== -->
        <div
            v-if="selectedMember"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
            @click.self="closeMemberDetail"
        >
            <div
                class="w-full max-w-md overflow-hidden rounded-[2rem] border border-zinc-200 bg-white text-zinc-900 shadow-2xl transition-all dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50 px-6 py-4 dark:border-zinc-800 dark:bg-zinc-950/80"
                >
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EEF3EE] text-xs font-bold text-[#1B4D20] dark:bg-[#1B4D20]/40 dark:text-[#52c25e]"
                        >
                            G{{ selectedMember.generation }}
                        </div>
                        <div>
                            <h3
                                class="text-sm font-bold text-zinc-900 dark:text-white"
                            >
                                Biodata Anggota Keluarga
                            </h3>
                            <span
                                class="text-[10px] text-zinc-500 dark:text-zinc-400"
                                >Tingkat Generasi ke-{{
                                    selectedMember.generation
                                }}</span
                            >
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-full p-1 text-zinc-400 hover:bg-zinc-200/60 hover:text-zinc-700 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                        @click="closeMemberDetail"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="space-y-4 p-6 text-xs sm:text-sm">
                    <div class="flex items-center gap-3.5">
                        <div
                            v-if="selectedMember.photo"
                            class="relative h-14 w-14 shrink-0 overflow-hidden rounded-full border-2 border-[#1B4D20] ring-2 ring-[#F5B800] shadow-md dark:border-[#52c25e]"
                        >
                            <img
                                :src="selectedMember.photo"
                                :alt="selectedMember.name"
                                class="h-full w-full object-cover"
                            />
                        </div>
                        <div
                            v-else
                            class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-100 to-amber-100 text-[#1B4D20] ring-2 ring-[#F5B800] shadow-xs dark:from-emerald-950 dark:to-zinc-800 dark:text-[#F5B800]"
                        >
                            <Crown
                                v-if="selectedMember.generation === 1"
                                class="h-7 w-7 fill-[#F5B800]"
                            />
                            <Users v-else class="h-6 w-6" />
                        </div>
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                            >
                                Nama Lengkap
                            </div>
                            <div
                                class="text-lg font-extrabold text-zinc-900 dark:text-white"
                            >
                                {{ selectedMember.name }}
                            </div>
                            <div
                                v-if="selectedMember.alias"
                                class="text-xs font-semibold text-[#1B4D20] dark:text-[#F5B800]"
                            >
                                {{ selectedMember.alias }}
                            </div>
                        </div>
                    </div>

                    <div
                        class="grid grid-cols-2 gap-3 rounded-2xl border border-zinc-100 bg-zinc-50 p-4 dark:border-zinc-800/80 dark:bg-zinc-950/60"
                    >
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Tahun Lahir
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.birthDate || '-' }}
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Tempat Lahir
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.birthPlace || '-' }}
                            </div>
                        </div>
                        <div v-if="selectedMember.spouse" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Pasangan
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.spouse }}
                            </div>
                        </div>
                        <div v-if="selectedMember.parents" class="col-span-2">
                            <div
                                class="text-[10px] font-bold uppercase text-zinc-400"
                            >
                                Orang Tua
                            </div>
                            <div
                                class="font-semibold text-zinc-800 dark:text-zinc-200"
                            >
                                {{ selectedMember.parents }}
                            </div>
                        </div>
                    </div>

                    <div v-if="selectedMember.notes">
                        <div
                            class="text-[10px] font-bold uppercase tracking-wider text-zinc-400"
                        >
                            Catatan Riwayat Hidup
                        </div>
                        <p
                            class="mt-1 leading-relaxed text-zinc-600 dark:text-zinc-300"
                        >
                            {{ selectedMember.notes }}
                        </p>
                    </div>

                    <div
                        class="flex items-center gap-2 pt-2 text-[11px] font-medium text-emerald-600"
                    >
                        <CheckCircle2 class="h-4 w-4" />
                        <span
                            >Data terverifikasi dalam arsip paguyuban KWS.</span
                        >
                    </div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="border-t border-zinc-100 bg-zinc-50 px-6 py-3 text-right dark:border-zinc-800 dark:bg-zinc-950/80"
                >
                    <button
                        type="button"
                        class="rounded-full bg-[#1B4D20] px-5 py-2 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20] dark:hover:bg-[#e0a600]"
                        @click="closeMemberDetail"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Floating Accessibility Mode Button (Bottom-Left) -->
        <AccessibilityWidget />

        <!-- Floating Tree Photo Live Update Toast -->
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-4 opacity-0 scale-95"
            enter-to-class="translate-y-0 opacity-100 scale-100"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="translate-y-0 opacity-100 scale-100"
            leave-to-class="translate-y-4 opacity-0 scale-95"
        >
            <div
                v-if="treePhotoToast.show"
                class="fixed bottom-6 right-6 z-50 flex max-w-md items-center gap-3 rounded-2xl border bg-white/95 px-4 py-3 shadow-2xl backdrop-blur-md dark:bg-zinc-900/95"
                :class="[
                    treePhotoToast.type === 'error'
                        ? 'border-red-300 text-red-700 dark:border-red-800 dark:text-red-300'
                        : 'border-[#F5B800]/50 text-zinc-900 dark:text-white',
                ]"
            >
                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                    :class="[
                        treePhotoToast.type === 'error'
                            ? 'bg-red-100 text-red-600 dark:bg-red-950/60'
                            : 'bg-[#1B4D20] text-[#F5B800]',
                    ]"
                >
                    <CheckCircle2
                        v-if="treePhotoToast.type === 'success'"
                        class="h-5 w-5"
                    />
                    <Info
                        v-else-if="treePhotoToast.type === 'info'"
                        class="h-5 w-5"
                    />
                    <X v-else class="h-5 w-5" />
                </div>
                <div class="text-xs font-semibold leading-relaxed">
                    {{ treePhotoToast.message }}
                </div>
                <button
                    type="button"
                    class="ml-2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                    @click="treePhotoToast.show = false"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
/* Realistic Mouse Scroll Wheel Animation */
.mouse-wheel-dot {
    animation: mouseWheelScroll 1.8s cubic-bezier(0.65, 0, 0.35, 1) infinite;
}

@keyframes mouseWheelScroll {
    0% {
        transform: translateY(0);
        opacity: 0;
    }
    20% {
        opacity: 1;
    }
    60% {
        transform: translateY(12px);
        opacity: 1;
    }
    100% {
        transform: translateY(18px);
        opacity: 0;
    }
}
</style>
