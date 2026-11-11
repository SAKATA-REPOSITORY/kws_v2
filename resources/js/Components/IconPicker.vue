<script setup lang="ts">
import { onClickOutside } from '@vueuse/core';
import {
    Archive,
    Award,
    BadgeCheck,
    BookOpen,
    Building2,
    Calendar,
    Check,
    ChevronDown,
    Compass,
    Crown,
    Eye,
    Feather,
    Flag,
    Flame,
    Gem,
    Globe,
    HeartHandshake,
    History,
    Landmark,
    Library,
    Link as LinkIcon,
    Lock,
    MapPin,
    MessageCircle,
    Network,
    Scale,
    Scroll,
    Search,
    Shield,
    ShieldCheck,
    Sparkles,
    Star,
    TreeDeciduous,
    Upload,
    UserCheck,
    Users,
    X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        modelValue?: string;
        label?: string;
    }>(),
    {
        modelValue: 'tree',
        label: 'Pilih Ikon',
    },
);

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

export interface IconItem {
    value: string;
    label: string;
    category: 'silsilah' | 'sejarah' | 'marwah' | 'organisasi';
    component: any;
    keywords: string;
}

const iconList: IconItem[] = [
    // 1. Silsilah & Keluarga
    {
        value: 'tree',
        label: 'Pohon Silsilah',
        category: 'silsilah',
        component: TreeDeciduous,
        keywords: 'pohon silsilah trah ranting keturunan akar keluarga',
    },
    {
        value: 'users',
        label: 'Ruang Wargi / Silaturahmi',
        category: 'silsilah',
        component: Users,
        keywords: 'wargi keluarga paguyuban silaturahmi himpunan orang dzuriah',
    },
    {
        value: 'user-check',
        label: 'Verifikasi Dzuriah',
        category: 'silsilah',
        component: UserCheck,
        keywords: 'verifikasi validasi dzuriah anggota resmi terdaftar',
    },
    {
        value: 'heart',
        label: 'Ikatan Kekerabatan',
        category: 'silsilah',
        component: HeartHandshake,
        keywords: 'kekerabatan silaturahmi hati kasih rukun persaudaraan',
    },
    {
        value: 'network',
        label: 'Bagan / Cabang Keturunan',
        category: 'silsilah',
        component: Network,
        keywords: 'bagan cabang jaringan garis keturunan silsilah ranting',
    },

    // 2. Kasepuhan & Sejarah Kadipaten
    {
        value: 'crown',
        label: 'Kasepuhan / Para Dalem',
        category: 'sejarah',
        component: Crown,
        keywords:
            'mahkota kasepuhan bupati dalem wiradadaha adipati karuhun raja',
    },
    {
        value: 'landmark',
        label: 'Kadipaten & Cagar Budaya',
        category: 'sejarah',
        component: Landmark,
        keywords:
            'kadipaten keraton pendopo cagar budaya peninggalan situs sukapura',
    },
    {
        value: 'history',
        label: 'Linimasa Sejarah',
        category: 'sejarah',
        component: History,
        keywords: 'sejarah linimasa waktu abad kronik perjalanan masa lalu',
    },
    {
        value: 'scroll',
        label: 'Piagam & Manuskrip Kuno',
        category: 'sejarah',
        component: Scroll,
        keywords: 'piagam naskah manuskrip prasasti surat kuno dokumen karuhun',
    },
    {
        value: 'book',
        label: 'Arsip & Naskah Riwayat',
        category: 'sejarah',
        component: BookOpen,
        keywords: 'buku arsip naskah riwayat catatan silsilah babad tarikh',
    },
    {
        value: 'gem',
        label: 'Mustika & Pusaka Karuhun',
        category: 'sejarah',
        component: Gem,
        keywords: 'mustika pusaka permata khazanah peninggalan karuhun mulia',
    },
    {
        value: 'award',
        label: 'Gelar & Bintang Jasa',
        category: 'sejarah',
        component: Award,
        keywords: 'gelar bintang jasa medali penghargaan kehormatan prestasi',
    },

    // 3. Marwah & Lambang
    {
        value: 'shield',
        label: 'Keamanan / Enkripsi',
        category: 'marwah',
        component: Shield,
        keywords: 'keamanan enkripsi perisai proteksi marwah tameng aman',
    },
    {
        value: 'shield-check',
        label: 'Otentisitas & Validasi',
        category: 'marwah',
        component: ShieldCheck,
        keywords: 'otentisitas validasi sah terverifikasi terpercaya marwah',
    },
    {
        value: 'sparkles',
        label: 'Khazanah Luhur',
        category: 'marwah',
        component: Sparkles,
        keywords: 'khazanah luhur mulia kemilau emas pusaka budaya',
    },
    {
        value: 'star',
        label: 'Bintang Kehormatan',
        category: 'marwah',
        component: Star,
        keywords: 'bintang kehormatan utama unggul luhur cahaya agung',
    },
    {
        value: 'flame',
        label: 'Merawat Obor Silsilah',
        category: 'marwah',
        component: Flame,
        keywords: 'obor api silsilah pareumeun abadi semangat penerang',
    },
    {
        value: 'compass',
        label: 'Falsafah & Pedoman Luhur',
        category: 'marwah',
        component: Compass,
        keywords: 'kompas falsafah pedoman ajaran budi pekerti arah hidup',
    },
    {
        value: 'flag',
        label: 'Panji Kebanggaan Sukapura',
        category: 'marwah',
        component: Flag,
        keywords: 'panji bendera kebanggaan lambang identitas sukapura',
    },
    {
        value: 'scale',
        label: 'Hukum Adat & Martabat',
        category: 'marwah',
        component: Scale,
        keywords: 'hukum adat martabat keadilan timbangan aturan etika',
    },
    {
        value: 'feather',
        label: 'Sastra & Pitutur Luhur',
        category: 'marwah',
        component: Feather,
        keywords: 'sastra pena tulisan pitutur nasihat karuhun wasiat sunda',
    },

    // 4. Wilayah & Organisasi
    {
        value: 'map-pin',
        label: 'Makam Karuhun & Situs',
        category: 'organisasi',
        component: MapPin,
        keywords: 'makam petilasan situs ziarah lokasi tempat tanjungjaya',
    },
    {
        value: 'building',
        label: 'Graha & Sekretariat KWS',
        category: 'organisasi',
        component: Building2,
        keywords: 'graha gedung sekretariat kantor pusat balai kws',
    },
    {
        value: 'library',
        label: 'Pusat Pustaka KWS',
        category: 'organisasi',
        component: Library,
        keywords: 'pustaka perpustakaan buku naskah dokumentasi literasi',
    },
    {
        value: 'globe',
        label: 'Wargi Se-Nusantara',
        category: 'organisasi',
        component: Globe,
        keywords: 'nusantara dunia rantau seluruh indonesia bumi lintas',
    },
    {
        value: 'calendar',
        label: 'Haul & Silaturahmi Akbar',
        category: 'organisasi',
        component: Calendar,
        keywords:
            'kalender agenda jadwal haul silaturahmi akbar temu acara reuni',
    },
    {
        value: 'message-circle',
        label: 'Forum Komunikasi Wargi',
        category: 'organisasi',
        component: MessageCircle,
        keywords: 'forum chat pesan komunikasi silaturahmi ngobrol kontak',
    },
    {
        value: 'search',
        label: 'Pencarian Anggota Trah',
        category: 'organisasi',
        component: Search,
        keywords: 'cari telusur lacak temu silsilah nama anggota keluarga',
    },
    {
        value: 'lock',
        label: 'Privasi Data Trah',
        category: 'organisasi',
        component: Lock,
        keywords: 'privasi gembok kunci aman data trah rahasia keluarga',
    },
    {
        value: 'archive',
        label: 'Preservasi Khazanah Kuno',
        category: 'organisasi',
        component: Archive,
        keywords: 'arsip simpan preservasi dokumen kuno manuskrip kotak',
    },
    {
        value: 'badge-check',
        label: 'Legalitas & Akreditasi',
        category: 'organisasi',
        component: BadgeCheck,
        keywords: 'legalitas resmi akreditasi terdaftar kumham sertifikat',
    },
    {
        value: 'eye',
        label: 'Transparansi & Observasi',
        category: 'organisasi',
        component: Eye,
        keywords: 'mata lihat tinjau observasi keterbukaan transparansi pantau',
    },
];

const containerRef = ref<HTMLElement | null>(null);
const isOpen = ref(false);
const activeTab = ref<'library' | 'custom'>('library');
const searchQuery = ref('');
const selectedCategory = ref<
    'all' | 'silsilah' | 'sejarah' | 'marwah' | 'organisasi'
>('all');
const customUrlInput = ref('');
const isUploading = ref(false);
const uploadError = ref('');
const hoveredIcon = ref<IconItem | null>(null);

onClickOutside(containerRef, () => {
    isOpen.value = false;
});

function isCustomImage(val?: string): boolean {
    if (!val) return false;
    return (
        val.startsWith('/') ||
        val.startsWith('http://') ||
        val.startsWith('https://') ||
        val.startsWith('data:image/')
    );
}

const currentItem = computed(() => {
    return iconList.find((i) => i.value === props.modelValue);
});

const currentIconComponent = computed(() => {
    return currentItem.value ? currentItem.value.component : TreeDeciduous;
});

const currentLabel = computed(() => {
    if (currentItem.value) return currentItem.value.label;
    if (isCustomImage(props.modelValue)) return 'Gambar Kustom';
    return props.modelValue || 'Pohon Silsilah';
});

const filteredIcons = computed(() => {
    const q = searchQuery.value.toLowerCase().trim();
    return iconList.filter((icon) => {
        const matchesCategory =
            selectedCategory.value === 'all' ||
            icon.category === selectedCategory.value;
        if (!matchesCategory) return false;
        if (!q) return true;
        return (
            icon.label.toLowerCase().includes(q) ||
            icon.keywords.toLowerCase().includes(q) ||
            icon.value.toLowerCase().includes(q)
        );
    });
});

function toggleDropdown() {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        if (isCustomImage(props.modelValue)) {
            customUrlInput.value = props.modelValue;
            activeTab.value = 'custom';
        } else {
            activeTab.value = 'library';
        }
    }
}

function selectIcon(val: string) {
    emit('update:modelValue', val);
    isOpen.value = false;
}

function applyCustomUrl() {
    if (!customUrlInput.value.trim()) return;
    emit('update:modelValue', customUrlInput.value.trim());
    isOpen.value = false;
}

async function uploadCustomIcon(event: Event) {
    const input = event.target as HTMLInputElement;
    if (!input.files || input.files.length === 0) return;

    const file = input.files[0];
    const formData = new FormData();
    formData.append('file', file);

    isUploading.value = true;
    uploadError.value = '';

    try {
        const match = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        const xsrfToken = match ? decodeURIComponent(match[1]) : '';

        // @ts-ignore
        const uploadUrl =
            typeof (window as any).route === 'function'
                ? (window as any).route('superadmin.cms.uploadMedia')
                : '/superadmin/cms/upload';

        const res = await fetch(uploadUrl, {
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
            customUrlInput.value = data.url;
            emit('update:modelValue', data.url);
            isOpen.value = false;
        } else {
            uploadError.value = data.message || 'Gagal mengunggah berkas ikon.';
        }
    } catch {
        uploadError.value = 'Terjadi kesalahan saat mengunggah ikon.';
    } finally {
        isUploading.value = false;
        input.value = '';
    }
}
</script>

<template>
    <div ref="containerRef" class="relative inline-block text-left">
        <!-- Trigger Button with Live Visual Icon Preview (RENDERED BEFORE CLICK) -->
        <button
            type="button"
            class="shadow-2xs group inline-flex items-center gap-2 rounded-xl border border-zinc-300 bg-white px-2.5 py-1 text-[11px] font-bold text-zinc-700 transition hover:border-[#1B4D20] hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:border-[#F5B800]"
            :title="'Klik untuk memilih ikon: ' + currentLabel"
            @click="toggleDropdown"
        >
            <!-- Preview Box Rendered Directly Before Click -->
            <span
                class="flex h-5 w-5 shrink-0 items-center justify-center overflow-hidden rounded-md bg-[#1B4D20]/10 text-[#1B4D20] transition group-hover:scale-110 dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
            >
                <img
                    v-if="isCustomImage(modelValue)"
                    :src="modelValue"
                    class="h-3.5 w-3.5 object-contain"
                    alt="Preview Ikon"
                />
                <component
                    :is="currentIconComponent"
                    v-else
                    class="h-3.5 w-3.5"
                />
            </span>

            <span class="max-w-[130px] truncate text-[11px] font-bold">
                {{ currentLabel }}
            </span>

            <ChevronDown
                class="h-3 w-3 shrink-0 text-zinc-400 transition-transform duration-200"
                :class="isOpen ? 'rotate-180' : ''"
            />
        </button>

        <!-- Dropdown Popover Modal -->
        <div
            v-if="isOpen"
            class="absolute right-0 top-full z-50 mt-1.5 w-80 rounded-2xl border border-zinc-200 bg-white p-3 shadow-2xl dark:border-zinc-700 dark:bg-zinc-900 sm:w-96"
        >
            <!-- Popover Header -->
            <div
                class="flex items-center justify-between border-b border-zinc-100 pb-2.5 dark:border-zinc-800"
            >
                <div class="flex items-center gap-2">
                    <span
                        class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                    >
                        <Sparkles class="h-3.5 w-3.5" />
                    </span>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <h4
                                class="text-xs font-black text-zinc-900 dark:text-white"
                            >
                                Katalog Ikon
                            </h4>
                            <span
                                class="py-0.2 rounded-full bg-emerald-50 px-1.5 text-[9px] font-black text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"
                            >
                                {{ iconList.length }} Pilihan
                            </span>
                        </div>
                        <p class="text-[10px] text-zinc-500 dark:text-zinc-400">
                            Pratinjau visual sebelum dipilih
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="rounded-lg p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                    title="Tutup"
                    @click="isOpen = false"
                >
                    <X class="h-3.5 w-3.5" />
                </button>
            </div>

            <!-- Active Selected Preview Card -->
            <div
                class="mt-2.5 flex items-center justify-between rounded-xl border border-zinc-200/80 bg-zinc-50/80 px-2.5 py-1.5 dark:border-zinc-800 dark:bg-zinc-800/60"
            >
                <div class="flex items-center gap-2 overflow-hidden">
                    <span
                        class="shadow-2xs flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-[#1B4D20]/20 bg-white text-[#1B4D20] dark:border-[#F5B800]/30 dark:bg-zinc-800 dark:text-[#F5B800]"
                    >
                        <img
                            v-if="isCustomImage(modelValue)"
                            :src="modelValue"
                            class="h-5 w-5 object-contain"
                            alt="Preview"
                        />
                        <component
                            :is="currentIconComponent"
                            v-else
                            class="h-4 w-4"
                        />
                    </span>
                    <div class="truncate text-left">
                        <span
                            class="block text-[9px] font-bold uppercase tracking-wider text-zinc-400"
                        >
                            Ikon Aktif
                        </span>
                        <span
                            class="block truncate text-xs font-black text-zinc-800 dark:text-white"
                        >
                            {{ currentLabel }}
                        </span>
                    </div>
                </div>
                <span
                    class="inline-flex items-center gap-1 rounded-full bg-emerald-100/80 px-2 py-0.5 text-[9px] font-black text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300"
                >
                    <Check class="h-2.5 w-2.5" /> Terpasang
                </span>
            </div>

            <!-- Tab Switcher -->
            <div
                class="mt-2.5 grid grid-cols-2 gap-1 rounded-xl bg-zinc-100 p-1 dark:bg-zinc-800"
            >
                <button
                    type="button"
                    class="rounded-lg py-1 text-[11px] font-bold transition"
                    :class="
                        activeTab === 'library'
                            ? 'shadow-2xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-white'
                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                    "
                    @click="activeTab = 'library'"
                >
                    Koleksi Ikon ({{ iconList.length }})
                </button>
                <button
                    type="button"
                    class="rounded-lg py-1 text-[11px] font-bold transition"
                    :class="
                        activeTab === 'custom'
                            ? 'shadow-2xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-white'
                            : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white'
                    "
                    @click="activeTab = 'custom'"
                >
                    Unggah / Kustom
                </button>
            </div>

            <!-- Tab 1: Library of Icons -->
            <div v-if="activeTab === 'library'" class="mt-2.5 space-y-2">
                <!-- Search Input -->
                <div class="relative">
                    <Search
                        class="absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-zinc-400"
                    />
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari ikon (misal: pohon, mahkota, piagam)..."
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-1.5 pl-8 pr-7 text-xs font-medium text-zinc-800 transition focus:border-[#1B4D20] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-zinc-200"
                    />
                    <button
                        v-if="searchQuery"
                        type="button"
                        class="absolute right-2 top-1/2 -translate-y-1/2 rounded p-0.5 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200"
                        @click="searchQuery = ''"
                    >
                        <X class="h-3 w-3" />
                    </button>
                </div>

                <!-- Category Chips -->
                <div
                    class="flex items-center gap-1 overflow-x-auto pb-1 text-[10px]"
                >
                    <button
                        type="button"
                        class="shrink-0 rounded-full px-2 py-0.5 font-bold transition"
                        :class="
                            selectedCategory === 'all'
                                ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400'
                        "
                        @click="selectedCategory = 'all'"
                    >
                        Semua
                    </button>
                    <button
                        type="button"
                        class="shrink-0 rounded-full px-2 py-0.5 font-bold transition"
                        :class="
                            selectedCategory === 'silsilah'
                                ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400'
                        "
                        @click="selectedCategory = 'silsilah'"
                    >
                        Silsilah
                    </button>
                    <button
                        type="button"
                        class="shrink-0 rounded-full px-2 py-0.5 font-bold transition"
                        :class="
                            selectedCategory === 'sejarah'
                                ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400'
                        "
                        @click="selectedCategory = 'sejarah'"
                    >
                        Sejarah
                    </button>
                    <button
                        type="button"
                        class="shrink-0 rounded-full px-2 py-0.5 font-bold transition"
                        :class="
                            selectedCategory === 'marwah'
                                ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400'
                        "
                        @click="selectedCategory = 'marwah'"
                    >
                        Marwah
                    </button>
                    <button
                        type="button"
                        class="shrink-0 rounded-full px-2 py-0.5 font-bold transition"
                        :class="
                            selectedCategory === 'organisasi'
                                ? 'bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]'
                                : 'bg-zinc-100 text-zinc-600 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400'
                        "
                        @click="selectedCategory = 'organisasi'"
                    >
                        Organisasi
                    </button>
                </div>

                <!-- Icons Grid with Instant Visual Preview -->
                <div
                    class="grid max-h-52 grid-cols-4 gap-1.5 overflow-y-auto pr-0.5 sm:grid-cols-4"
                >
                    <button
                        v-for="icon in filteredIcons"
                        :key="icon.value"
                        type="button"
                        class="group/tile relative flex flex-col items-center justify-center rounded-xl border p-2 text-center transition hover:-translate-y-0.5 hover:shadow-sm"
                        :class="
                            modelValue === icon.value
                                ? 'border-[#1B4D20] bg-[#1B4D20]/10 text-[#1B4D20] ring-2 ring-[#1B4D20]/30 dark:border-[#F5B800] dark:bg-[#F5B800]/15 dark:text-[#F5B800]'
                                : 'border-zinc-200/90 bg-white text-zinc-700 hover:border-[#1B4D20]/50 hover:bg-emerald-50/40 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-300 dark:hover:bg-zinc-800'
                        "
                        :title="icon.label"
                        @click="selectIcon(icon.value)"
                        @mouseenter="hoveredIcon = icon"
                        @mouseleave="hoveredIcon = null"
                    >
                        <!-- Visual Icon Preview -->
                        <component
                            :is="icon.component"
                            class="h-5 w-5 transition-transform group-hover/tile:scale-110"
                        />

                        <!-- Label -->
                        <span
                            class="mt-1.5 line-clamp-1 w-full text-[9px] font-bold leading-tight"
                        >
                            {{ icon.label }}
                        </span>

                        <!-- Selected Badge -->
                        <span
                            v-if="modelValue === icon.value"
                            class="absolute right-1 top-1 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-[#1B4D20] text-[8px] text-white dark:bg-[#F5B800] dark:text-[#1B4D20]"
                        >
                            <Check class="h-2 w-2" />
                        </span>
                    </button>
                </div>

                <!-- Empty State -->
                <div
                    v-if="filteredIcons.length === 0"
                    class="py-6 text-center text-xs text-zinc-400"
                >
                    Tidak ditemukan ikon dengan kata kunci "{{ searchQuery }}".
                </div>

                <!-- Hovered or Active Description Footer -->
                <div
                    class="rounded-xl border border-zinc-100 bg-zinc-50/80 px-2.5 py-1 text-[10px] text-zinc-600 dark:border-zinc-800 dark:bg-zinc-800/60 dark:text-zinc-400"
                >
                    <span class="font-bold text-zinc-800 dark:text-zinc-200">
                        {{
                            hoveredIcon
                                ? hoveredIcon.label
                                : currentItem
                                  ? currentItem.label
                                  : 'Pilih ikon di atas'
                        }}
                    </span>
                    <span
                        v-if="hoveredIcon"
                        class="ml-1 text-[9px] text-zinc-400"
                    >
                        (Klik untuk menerapkan)
                    </span>
                </div>
            </div>

            <!-- Tab 2: Custom Icon Upload / Image URL -->
            <div v-else-if="activeTab === 'custom'" class="mt-2.5 space-y-3">
                <!-- Custom Upload Box -->
                <div
                    class="relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-zinc-300 bg-zinc-50/70 p-4 text-center transition hover:border-[#1B4D20] hover:bg-emerald-50/30 dark:border-zinc-700 dark:bg-zinc-800/40"
                >
                    <input
                        type="file"
                        accept="image/png,image/svg+xml,image/jpeg,image/webp"
                        class="absolute inset-0 cursor-pointer opacity-0"
                        :disabled="isUploading"
                        @change="uploadCustomIcon"
                    />

                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#1B4D20]/10 text-[#1B4D20] dark:bg-[#F5B800]/15 dark:text-[#F5B800]"
                    >
                        <Upload
                            class="h-4 w-4"
                            :class="isUploading ? 'animate-bounce' : ''"
                        />
                    </div>
                    <span
                        class="mt-2 text-xs font-bold text-zinc-800 dark:text-white"
                    >
                        {{
                            isUploading
                                ? 'Sedang mengunggah...'
                                : 'Unggah File Ikon / Gambar'
                        }}
                    </span>
                    <span class="mt-0.5 text-[10px] text-zinc-400">
                        Format SVG, PNG, WebP (Rekomendasi 64x64px transparan)
                    </span>
                </div>

                <div
                    v-if="uploadError"
                    class="rounded-lg bg-red-50 p-2 text-[10px] font-bold text-red-600 dark:bg-red-950/40 dark:text-red-400"
                >
                    {{ uploadError }}
                </div>

                <!-- Custom URL Input -->
                <div class="space-y-1.5">
                    <label
                        class="block text-[10px] font-bold uppercase tracking-wider text-zinc-500"
                    >
                        Atau Masukkan URL Gambar:
                    </label>
                    <div class="flex items-center gap-1.5">
                        <div class="relative flex-1">
                            <LinkIcon
                                class="absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-zinc-400"
                            />
                            <input
                                v-model="customUrlInput"
                                type="text"
                                placeholder="https://... atau /images/icon.png"
                                class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-1.5 pl-8 pr-2.5 text-xs text-zinc-800 focus:border-[#1B4D20] focus:bg-white focus:outline-none dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                        </div>
                        <button
                            type="button"
                            class="rounded-xl bg-[#1B4D20] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-[#123616] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                            @click="applyCustomUrl"
                        >
                            Terapkan
                        </button>
                    </div>
                </div>

                <!-- Live Preview of Custom Image -->
                <div
                    v-if="customUrlInput"
                    class="flex items-center gap-2.5 rounded-xl border border-zinc-200 bg-white p-2.5 dark:border-zinc-700 dark:bg-zinc-800"
                >
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-zinc-200 bg-zinc-50 p-1 dark:border-zinc-700 dark:bg-zinc-900"
                    >
                        <img
                            :src="customUrlInput"
                            class="h-full w-full object-contain"
                            alt="Pratinjau Kustom"
                            @error="
                                (e) =>
                                    ((e.target as HTMLElement).style.display =
                                        'none')
                            "
                        />
                    </div>
                    <div class="truncate text-left">
                        <span
                            class="block text-xs font-bold text-zinc-800 dark:text-white"
                        >
                            Pratinjau Gambar Kustom
                        </span>
                        <span class="block truncate text-[10px] text-zinc-400">
                            {{ customUrlInput }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
