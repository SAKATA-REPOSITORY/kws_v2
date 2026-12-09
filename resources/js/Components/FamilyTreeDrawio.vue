<script setup lang="ts">
import { type FamilyMember } from '@/data/familyData';
import {
    ArrowDown,
    ArrowLeft,
    ArrowRight,
    ArrowUp,
    Camera,
    Check,
    Crown,
    GitBranch,
    GripVertical,
    Hand,
    Info,
    Maximize2,
    Minimize2,
    Move,
    Pencil,
    Plus,
    RotateCcw,
    Trash2,
    UserPlus,
    X,
    ZoomIn,
    ZoomOut,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

interface Props {
    initialTree: FamilyMember;
    customNodesData?: FlowNode[];
    nodePositionsData?: Record<string, { x: number; y: number }>;
    canEdit?: boolean;
    canEditPhoto?: boolean;
    isCustomizer?: boolean;
    uploadingMemberId?: number | string | null;
}

const props = withDefaults(defineProps<Props>(), {
    customNodesData: undefined,
    nodePositionsData: undefined,
    canEdit: false,
    canEditPhoto: false,
    isCustomizer: false,
    uploadingMemberId: null,
});

const canEdit = computed(() => Boolean(props.canEdit || props.isCustomizer));
const canEditPhoto = computed(() =>
    Boolean(props.canEditPhoto && canEdit.value),
);

const emit = defineEmits<{
    (e: 'selectMember', member: FamilyMember): void;
    (e: 'uploadPhoto', member: FamilyMember, file: File): void;
    (e: 'triggerFileInput', member: FamilyMember): void;
    (e: 'updateNode', node: FlowNode): void;
    (e: 'updateCustomNodes', nodes: FlowNode[]): void;
    (
        e: 'updateNodePositions',
        positions: Record<string, { x: number; y: number }>,
    ): void;
    (e: 'focusNode', nodeId: number | string): void;
}>();

// Interface Node Interaktif (Draw.io style node)
export interface FlowNode {
    id: number | string;
    name: string;
    alias?: string;
    gender: 'male' | 'female';
    generation: number;
    photo?: string;
    spouse?: string;
    parentId?: number | string | null;
    birthDate?: string;
    birthPlace?: string;
    notes?: string;
    x: number;
    y: number;
    width: number;
    height: number;
    isCustom?: boolean;
}

// Storage keys
const STORAGE_NODES_KEY = 'kws_drawio_tree_nodes_v2';
const STORAGE_POSITIONS_KEY = 'kws_drawio_tree_positions_v2';

// Canvas Ref & State
const canvasRef = ref<HTMLDivElement | null>(null);

/**
 * Dapatkan skala zoom bawaan yang optimal berdasarkan lebar layar:
 * - Mobile portrait (< 480px, e.g. iPhone, Samsung): 0.60 (60%) agar diagram proporsional & nyaman dilihat
 * - Mobile landscape / phablet (< 768px): 0.70 (70%)
 * - Tablet (< 1024px): 0.85 (85%)
 * - Desktop (>= 1024px): 1.0 (100%)
 */
function getDefaultZoom(): number {
    if (typeof window === 'undefined') return 1;
    const w = window.innerWidth;
    if (w < 480) return 0.6;
    if (w < 768) return 0.7;
    if (w < 1024) return 0.85;
    return 1;
}

const userHasAdjustedZoom = ref<boolean>(false);
const zoomLevel = ref<number>(
    typeof window !== 'undefined' ? getDefaultZoom() : 1,
);
const isFullscreen = ref<boolean>(false);
const connectorStyle = ref<'orthogonal' | 'bezier'>('orthogonal'); // 'orthogonal' (Draw.io siku) atau 'bezier' (lengkung halus)

// Canvas Panning State (Geser Halaman Pohon Silsilah via Hand Cursor Grab/Grabbing & Multi-touch Pinch Zoom)
const isPanning = ref(false);
let panStartX = 0;
let panStartY = 0;
let panScrollLeft = 0;
let panScrollTop = 0;
let panDistance = 0;
let hasMoved = false;
let justFinishedPanning = false;
let panTimer: any = null;

// Multi-touch Pointer tracking untuk pan & pinch-to-zoom di perangkat layar sentuh / mobile
const activePointers = new Map<number, { clientX: number; clientY: number }>();
let initialPinchDistance = 0;
let initialPinchZoom = 1;
let isPinching = false;

// Node Selection & Keyboard Arrow Movement State (Superadmin)
const selectedNodeId = ref<number | string | null>(null);
const selectedNode = computed(
    () => nodes.value.find((n) => n.id === selectedNodeId.value) || null,
);

// Node Mouse Dragging State (Superadmin Drag & Drop Langsung dengan Mouse)
const activeDraggingNodeId = ref<number | string | null>(null);
let dragStartMouseX = 0;
let dragStartMouseY = 0;
let nodeInitialX = 0;
let nodeInitialY = 0;
let nodeDragDistance = 0;
let hasDraggedNode = false;
let justFinishedNodeDrag = false;
let nodeDragTimer: any = null;
let nodeDragRafId: number | null = null;
let pendingDragX = 0;
let pendingDragY = 0;
let nudgeSaveTimer: any = null;

// Drop Foto Drag & Drop State
const draggingOverMemberId = ref<number | string | null>(null);

// Modal Tambah / Edit Anggota
const isAddModalOpen = ref(false);
const isEditing = ref(false);
const editingNodeId = ref<number | string | null>(null);

const formNode = ref<{
    name: string;
    alias: string;
    gender: 'male' | 'female';
    generation: number;
    parentId: number | string | null;
    spouse: string;
    notes: string;
    photo: string;
    photoFile: File | null;
    dropX?: number;
    dropY?: number;
}>({
    name: '',
    alias: '',
    gender: 'male',
    generation: 3,
    parentId: 1,
    spouse: '',
    notes: '',
    photo: '',
    photoFile: null,
});

// Daftar Node Aktif di Canvas
const nodes = ref<FlowNode[]>([]);

/**
 * Konversi Pohon Hierarki default ke flat array dengan koordinat rapi awal
 */
function buildDefaultNodes(root: FamilyMember): FlowNode[] {
    const list: FlowNode[] = [];

    // Gen 1 - Root
    list.push({
        id: root.id,
        name: root.name,
        alias: root.alias || 'Generasi Pertama (Pendiri)',
        gender: root.gender || 'male',
        generation: 1,
        photo: root.photo || '',
        spouse: root.spouse || '',
        parentId: null,
        birthDate: root.birthDate,
        birthPlace: root.birthPlace,
        notes: root.notes,
        x: 620,
        y: 40,
        width: 250,
        height: 190,
        isCustom: false,
    });

    // Gen 2
    const children = root.children || [];
    const gen2StartX = 240;
    const gen2Gap = 380;

    children.forEach((c2, idx2) => {
        const x2 = gen2StartX + idx2 * gen2Gap;
        const y2 = 290;
        list.push({
            id: c2.id,
            name: c2.name,
            alias: c2.alias || `Putra/Putri ke-${idx2 + 1}`,
            gender: c2.gender || 'male',
            generation: 2,
            photo: c2.photo || '',
            spouse: c2.spouse || '',
            parentId: root.id,
            birthDate: c2.birthDate,
            birthPlace: c2.birthPlace,
            notes: c2.notes,
            x: x2,
            y: y2,
            width: 210,
            height: 170,
            isCustom: false,
        });

        // Gen 3
        const gChildren = c2.children || [];
        const gGap = 160;
        const gStartX = x2 - ((gChildren.length - 1) * gGap) / 2;

        gChildren.forEach((c3, idx3) => {
            list.push({
                id: c3.id,
                name: c3.name,
                alias: c3.alias || `Cucu ke-${idx3 + 1}`,
                gender: c3.gender || 'male',
                generation: 3,
                photo: c3.photo || '',
                spouse: c3.spouse || '',
                parentId: c2.id,
                birthDate: c3.birthDate,
                birthPlace: c3.birthPlace,
                notes: c3.notes,
                x: gStartX + idx3 * gGap,
                y: 520,
                width: 150,
                height: 150,
                isCustom: false,
            });
        });
    });

    return list;
}

/**
 * Terapkan peta koordinat posisi ke daftar node tanpa menimpa posisi node yang hilang
 */
function applyPositionsToNodes(
    targetNodes: FlowNode[],
    posMap?: Record<string, { x: number; y: number }>,
) {
    if (!posMap || typeof posMap !== 'object') return;
    targetNodes.forEach((node) => {
        const saved = posMap[String(node.id)];
        if (
            saved &&
            typeof saved.x === 'number' &&
            typeof saved.y === 'number'
        ) {
            node.x = saved.x;
            node.y = saved.y;
        }
    });
}

/**
 * Muat Node dari props DB (sumber kebenaran utama) lalu fallback ke localStorage admin bila perlu
 */
function loadNodes() {
    let baseNodes = buildDefaultNodes(props.initialTree);

    // Custom nodes dari database (tersedia untuk Superadmin & Pengunjung Publik)
    if (Array.isArray(props.customNodesData)) {
        const customFromDb = props.customNodesData
            .filter((n) => n && n.isCustom)
            .map((n) => ({ ...n, isCustom: true }));
        baseNodes = [...baseNodes, ...customFromDb];
    } else if (canEdit.value && typeof window !== 'undefined') {
        try {
            const savedCustomNodes = localStorage.getItem(STORAGE_NODES_KEY);
            if (savedCustomNodes) {
                const parsedCustom: FlowNode[] = JSON.parse(savedCustomNodes);
                baseNodes = [
                    ...baseNodes,
                    ...parsedCustom.filter((n) => n.isCustom),
                ];
            }
        } catch {
            // Abaikan JSON corrupt
        }
    }

    // Terapkan koordinat yang tersimpan di DB untuk semua pengguna (publik & admin)
    if (
        props.nodePositionsData &&
        Object.keys(props.nodePositionsData).length > 0
    ) {
        applyPositionsToNodes(baseNodes, props.nodePositionsData);
    } else if (canEdit.value && typeof window !== 'undefined') {
        try {
            const savedPositions = localStorage.getItem(STORAGE_POSITIONS_KEY);
            if (savedPositions) {
                applyPositionsToNodes(baseNodes, JSON.parse(savedPositions));
            }
        } catch {
            // Abaikan JSON corrupt
        }
    }

    nodes.value = baseNodes;
}

/**
 * Simpan posisi node ke localStorage & kirim pembaruan sinkronisasi ke parent/Sidebar
 */
function savePositions() {
    if (!canEdit.value) return;
    const posMap: Record<string, { x: number; y: number }> = {};
    nodes.value.forEach((n) => {
        posMap[String(n.id)] = { x: Math.round(n.x), y: Math.round(n.y) };
    });
    if (typeof window !== 'undefined') {
        try {
            localStorage.setItem(STORAGE_POSITIONS_KEY, JSON.stringify(posMap));
        } catch {
            // Abaikan galat penyimpanan storage
        }
    }
    emit('updateNodePositions', posMap);
}

/**
 * Simpan posisi node secara debounced agar tombol panah dan keyboard tidak lag
 */
function debouncedSavePositions() {
    if (nudgeSaveTimer) clearTimeout(nudgeSaveTimer);
    nudgeSaveTimer = setTimeout(() => {
        savePositions();
    }, 200);
}

/**
 * Simpan daftar custom nodes ke localStorage & kirim pembaruan sinkronisasi ke parent/Sidebar
 */
function saveCustomNodes() {
    if (!canEdit.value) return;
    const customNodes = nodes.value
        .filter((n) => n.isCustom)
        .map((n) => ({ ...n }));
    if (typeof window !== 'undefined') {
        try {
            localStorage.setItem(
                STORAGE_NODES_KEY,
                JSON.stringify(customNodes),
            );
        } catch {
            // Abaikan galat penyimpanan storage
        }
    }
    emit('updateCustomNodes', customNodes);
}

// Watch perubahan status edit / logout untuk mereset node kembali ke state default
watch(
    () => canEdit.value,
    () => {
        loadNodes();
    },
);

// Watch initialTree updates (misal dari Sidebar CMS)
watch(
    () => props.initialTree,
    (newTree) => {
        const defaultMap = new Map(
            buildDefaultNodes(newTree).map((n) => [String(n.id), n]),
        );
        nodes.value.forEach((node) => {
            const fresh = defaultMap.get(String(node.id));
            if (fresh) {
                node.name = fresh.name;
                node.alias = fresh.alias;
                node.photo = fresh.photo;
                node.spouse = fresh.spouse;
                node.gender = fresh.gender;
                node.notes = fresh.notes;
            }
        });
    },
    { deep: true },
);

// Watch customNodesData updates (misal edit/hapus/tambah custom node dari Sidebar CMS)
watch(
    () => props.customNodesData,
    (newCustomNodes) => {
        if (!Array.isArray(newCustomNodes)) return;
        const baseDefaultNodes = nodes.value.filter((n) => !n.isCustom);
        const existingPosMap = new Map(
            nodes.value.map((n) => [String(n.id), { x: n.x, y: n.y }]),
        );
        const hydratedCustom = newCustomNodes
            .filter((n) => n && n.isCustom)
            .map((n) => {
                const cloned = { ...n, isCustom: true };
                const dbPos = props.nodePositionsData?.[String(cloned.id)];
                const existingPos = existingPosMap.get(String(cloned.id));
                if (dbPos) {
                    cloned.x = dbPos.x;
                    cloned.y = dbPos.y;
                } else if (existingPos) {
                    cloned.x = existingPos.x;
                    cloned.y = existingPos.y;
                }
                return cloned;
            });
        const merged = [...baseDefaultNodes, ...hydratedCustom];
        if (JSON.stringify(merged) !== JSON.stringify(nodes.value)) {
            nodes.value = merged;
        }
    },
    { deep: true },
);

// Watch nodePositionsData updates (misal saat Reset atau reload sync dari Sidebar CMS)
watch(
    () => props.nodePositionsData,
    (newPositions) => {
        if (activeDraggingNodeId.value) return;
        if (!newPositions || Object.keys(newPositions).length === 0) {
            if (
                props.nodePositionsData !== undefined &&
                Object.keys(newPositions || {}).length === 0
            ) {
                const defaultMap = new Map(
                    buildDefaultNodes(props.initialTree).map((n) => [
                        String(n.id),
                        n,
                    ]),
                );
                nodes.value.forEach((n) => {
                    const def = defaultMap.get(String(n.id));
                    if (def) {
                        n.x = def.x;
                        n.y = def.y;
                    }
                });
            }
            return;
        }
        applyPositionsToNodes(nodes.value, newPositions);
    },
    { deep: true },
);

// Map untuk lookup node berdasarkan ID secara instan
const nodeMap = computed(() => {
    const map = new Map<string | number, FlowNode>();
    nodes.value.forEach((n) => map.set(n.id, n));
    return map;
});

// Daftar garis koneksi (Edges / Alur Garis)
interface FlowEdge {
    id: string;
    sourceId: string | number;
    targetId: string | number;
    path: string;
    startX: number;
    startY: number;
    endX: number;
    endY: number;
    parentName: string;
    childName: string;
}

const edges = computed<FlowEdge[]>(() => {
    const list: FlowEdge[] = [];

    nodes.value.forEach((child) => {
        if (child.parentId === null || child.parentId === undefined) return;
        const parent = nodeMap.value.get(child.parentId);
        if (!parent) return;

        // Titik awal: Bawah tengah node orang tua
        const startX = parent.x + parent.width / 2;
        const startY = parent.y + parent.height;

        // Titik akhir: Atas tengah node anak
        const endX = child.x + child.width / 2;
        const endY = child.y;

        let path = '';
        if (connectorStyle.value === 'orthogonal') {
            // Garis siku elegan khas Draw.io
            const midY = startY + (endY - startY) / 2;
            path = `M ${startX} ${startY} L ${startX} ${midY} L ${endX} ${midY} L ${endX} ${endY}`;
        } else {
            // Garis kurva lengkung bezier halus
            const deltaY = Math.max(30, Math.abs(endY - startY) * 0.5);
            path = `M ${startX} ${startY} C ${startX} ${startY + deltaY}, ${endX} ${endY - deltaY}, ${endX} ${endY}`;
        }

        list.push({
            id: `edge-${parent.id}-${child.id}`,
            sourceId: parent.id,
            targetId: child.id,
            path,
            startX,
            startY,
            endX,
            endY,
            parentName: parent.name,
            childName: child.name,
        });
    });

    return list;
});

// Kunci Scroll Halaman Luar selama dragging / panning kanvas pohon silsilah
let lockedScrollY = 0;
let isScrollLocked = false;

function lockWindowScroll() {
    if (typeof window === 'undefined') return;
    lockedScrollY = window.scrollY || window.pageYOffset || 0;
    isScrollLocked = true;
    window.addEventListener('scroll', onWindowScrollLocked, {
        passive: false,
    });
}

function onWindowScrollLocked() {
    if (isScrollLocked && typeof window !== 'undefined') {
        window.scrollTo(window.scrollX, lockedScrollY);
    }
}

function unlockWindowScroll() {
    isScrollLocked = false;
    if (typeof window !== 'undefined') {
        window.removeEventListener('scroll', onWindowScrollLocked);
    }
}

/**
 * Handle Canvas Panning & Multi-touch Pinch to Zoom (Model Cursor Tangan & Layar Sentuh Mobile)
 */
function onCanvasPointerDown(e: PointerEvent) {
    if (e.button !== 0 && e.pointerType === 'mouse') return;

    // Jangan geser halaman jika sedang mengklik tombol aksi, link, form control, atau kartu anggota di mode edit
    const target = e.target as HTMLElement;
    if (
        target.closest('button') ||
        target.closest('input') ||
        target.closest('select') ||
        target.closest('a') ||
        target.closest('.no-pan') ||
        (canEdit.value && target.closest('.family-tree-node'))
    ) {
        return;
    }

    if (!canvasRef.value) return;

    // 1. Kunci posisi scroll halaman luar secara ketat agar tidak ikut bergeser saat kursor/jari ditarik atas-bawah
    lockWindowScroll();

    // 2. Cegah browser memulai seleksi teks native atau autoscroll halaman saat drag mouse/cursor
    if (e.cancelable) {
        e.preventDefault();
    }

    // 3. Set Pointer Capture pada kanvas agar semua event gerakan kursor terikat ke kanvas
    try {
        canvasRef.value.setPointerCapture(e.pointerId);
    } catch {
        // Abaikan jika browser menolak pointer capture
    }

    // Catat pointer aktif (mendukung multi-touch gesture)
    activePointers.set(e.pointerId, {
        clientX: e.clientX,
        clientY: e.clientY,
    });

    if (activePointers.size === 2) {
        // Multi-touch: Mulai Pinch to Zoom di mobile
        isPinching = true;
        isPanning.value = false;
        const pts = Array.from(activePointers.values());
        initialPinchDistance = Math.hypot(
            pts[0].clientX - pts[1].clientX,
            pts[0].clientY - pts[1].clientY,
        );
        initialPinchZoom = zoomLevel.value;
    } else if (activePointers.size === 1) {
        // Single pointer: Pan / Geser kanvas
        isPanning.value = true;
        hasMoved = false;
        panDistance = 0;
        panStartX = e.clientX;
        panStartY = e.clientY;
        panScrollLeft = canvasRef.value.scrollLeft;
        panScrollTop = canvasRef.value.scrollTop;
    }

    window.addEventListener('pointermove', onCanvasPointerMove, {
        passive: false,
    });
    window.addEventListener('pointerup', onCanvasPointerUp);
    window.addEventListener('pointercancel', onCanvasPointerUp);
}

function onCanvasPointerMove(e: PointerEvent) {
    if (!canvasRef.value) return;

    if (activePointers.has(e.pointerId)) {
        activePointers.set(e.pointerId, {
            clientX: e.clientX,
            clientY: e.clientY,
        });
    }

    // 1. Gesture Pinch to Zoom di HP / Layar Sentuh
    if (isPinching && activePointers.size >= 2) {
        e.preventDefault();
        const pts = Array.from(activePointers.values());
        const currentDist = Math.hypot(
            pts[0].clientX - pts[1].clientX,
            pts[0].clientY - pts[1].clientY,
        );
        if (initialPinchDistance > 10) {
            const factor = currentDist / initialPinchDistance;
            const targetZoom = +(initialPinchZoom * factor).toFixed(2);
            zoomLevel.value = Math.min(1.8, Math.max(0.3, targetZoom));
            userHasAdjustedZoom.value = true;
        }
        return;
    }

    // 2. Gesture Pan Kanvas
    if (!isPanning.value) return;

    const dx = e.clientX - panStartX;
    const dy = e.clientY - panStartY;
    panDistance = Math.hypot(dx, dy);

    if (panDistance > 3) {
        hasMoved = true;
    }

    // Cegah highlight teks atau seleksi saat menggeser diagram
    e.preventDefault();

    canvasRef.value.scrollLeft = panScrollLeft - dx;
    canvasRef.value.scrollTop = panScrollTop - dy;
}

function onCanvasPointerUp(e: PointerEvent) {
    activePointers.delete(e.pointerId);

    try {
        if (canvasRef.value?.hasPointerCapture(e.pointerId)) {
            canvasRef.value.releasePointerCapture(e.pointerId);
        }
    } catch {
        // Abaikan jika pointer capture sudah lepas
    }

    if (activePointers.size < 2) {
        isPinching = false;
    }

    if (activePointers.size === 0) {
        unlockWindowScroll();

        if (!isPanning.value && !isPinching) return;
        isPanning.value = false;

        // Jika hanya klik murni di kartu silsilah tanpa drag (panDistance <= 3)
        if (!hasMoved && panDistance <= 3) {
            const target = e.target as HTMLElement;
            const nodeEl = target?.closest('.family-tree-node') as HTMLElement;
            if (nodeEl && !canEdit.value) {
                const nodeId = nodeEl.getAttribute('data-node-id');
                const clickedNode = nodes.value.find(
                    (n) => String(n.id) === String(nodeId),
                );
                if (clickedNode) {
                    handleNodeClick(clickedNode);
                }
            }
        }

        if (hasMoved) {
            justFinishedPanning = true;
            if (panTimer) clearTimeout(panTimer);
            panTimer = setTimeout(() => {
                justFinishedPanning = false;
                hasMoved = false;
            }, 250);
        }

        window.removeEventListener('pointermove', onCanvasPointerMove);
        window.removeEventListener('pointerup', onCanvasPointerUp);
        window.removeEventListener('pointercancel', onCanvasPointerUp);
    }
}

/**
 * Zoom halus dengan Ctrl + Wheel atau Pinch Trackpad laptop,
 * serta scroll kanvas dengan mouse wheel biasa tanpa menggeser halaman luar
 */
function onCanvasWheel(e: WheelEvent) {
    if (e.ctrlKey || e.metaKey) {
        e.preventDefault();
        userHasAdjustedZoom.value = true;
        const delta = e.deltaY < 0 ? 0.05 : -0.05;
        const nextZoom = +(zoomLevel.value + delta).toFixed(2);
        zoomLevel.value = Math.min(1.8, Math.max(0.3, nextZoom));
    } else if (canvasRef.value) {
        // Cegah halaman luar ikut tergeser saat kursor berada di dalam kanvas silsilah
        e.preventDefault();
        canvasRef.value.scrollLeft += e.shiftKey ? e.deltaY : e.deltaX;
        canvasRef.value.scrollTop += e.shiftKey ? 0 : e.deltaY;
    }
}

function onCanvasClick(e: MouseEvent) {
    if (hasMoved || justFinishedPanning || panDistance > 3) return;
    const target = e.target as HTMLElement;
    // Jika klik pada kanvas kosong (bukan kartu silsilah atau kontrol), deselect node
    if (!target.closest('.family-tree-node') && !target.closest('.no-pan')) {
        selectedNodeId.value = null;
    }
}

/**
 * Handle Arrow Keys Keyboard Navigation untuk Menggeser Posisi Node Secara Perlahan
 */
function onKeyDown(e: KeyboardEvent) {
    if (!canEdit.value) return;

    // Abaikan jika fokus sedang berada pada input form, textarea, select, dsb.
    const activeEl = document.activeElement as HTMLElement | null;
    if (
        activeEl &&
        (activeEl.tagName === 'INPUT' ||
            activeEl.tagName === 'TEXTAREA' ||
            activeEl.tagName === 'SELECT' ||
            activeEl.isContentEditable)
    ) {
        return;
    }

    // Abaikan jika modal sedang terbuka
    if (isAddModalOpen.value) {
        return;
    }

    // Jika tombol Escape ditekan, deselect node
    if (e.key === 'Escape') {
        selectedNodeId.value = null;
        return;
    }

    // Jika tidak ada node yang dipilih, abaikan
    if (!selectedNodeId.value) return;

    if (
        e.key === 'ArrowUp' ||
        e.key === 'ArrowDown' ||
        e.key === 'ArrowLeft' ||
        e.key === 'ArrowRight'
    ) {
        // Cegah halaman web ikut terscroll ke atas/bawah/kiri/kanan
        e.preventDefault();

        // Tentukan kecepatan/langkah geser:
        // Default: 10px (geser cepat & presisi tanpa delay)
        // Shift + Panah: 25px (geser lebih cepat)
        // Alt + Panah: 1px (geser mikro / ultra presisi)
        let step = 10;
        if (e.shiftKey) step = 25;
        if (e.altKey) step = 1;

        nudgeSelectedNode(
            e.key === 'ArrowUp'
                ? 'up'
                : e.key === 'ArrowDown'
                  ? 'down'
                  : e.key === 'ArrowLeft'
                    ? 'left'
                    : 'right',
            step,
        );
    }
}

function nudgeSelectedNode(
    direction: 'up' | 'down' | 'left' | 'right',
    step = 10,
) {
    if (!canEdit.value || !selectedNodeId.value) return;
    const node = nodes.value.find((n) => n.id === selectedNodeId.value);
    if (!node) return;

    if (direction === 'up') node.y = Math.max(20, node.y - step);
    if (direction === 'down') node.y = node.y + step;
    if (direction === 'left') node.x = Math.max(20, node.x - step);
    if (direction === 'right') node.x = node.x + step;

    debouncedSavePositions();
}

/**
 * Handle Direct Node Dragging dengan Mouse di Superadmin Mode (Draw.io Feel)
 */
function onNodePointerDown(e: PointerEvent, node: FlowNode) {
    if (!canEdit.value || e.button !== 0) return;

    // Jangan mulai drag jika yang diklik adalah tombol aksi (info, tambah anak, edit, tutup, input dsb.)
    const target = e.target as HTMLElement;
    if (
        target.closest('button') ||
        target.closest('input') ||
        target.closest('select') ||
        target.closest('a') ||
        target.closest('.no-drag')
    ) {
        return;
    }

    // Cegah event bubbling agar kanvas tidak ikut ter-pan saat kartu digeser dengan mouse
    e.stopPropagation();

    // Kunci scroll halaman saat node digeser
    lockWindowScroll();

    // Pilih node ini secara aktif
    selectedNodeId.value = node.id;

    activeDraggingNodeId.value = node.id;
    dragStartMouseX = e.clientX;
    dragStartMouseY = e.clientY;
    nodeInitialX = node.x;
    nodeInitialY = node.y;
    pendingDragX = node.x;
    pendingDragY = node.y;
    nodeDragDistance = 0;
    hasDraggedNode = false;

    window.addEventListener('pointermove', onNodePointerMove, {
        passive: false,
    });
    window.addEventListener('pointerup', onNodePointerUp);
    window.addEventListener('pointercancel', onNodePointerUp);
}

function onNodePointerMove(e: PointerEvent) {
    if (!activeDraggingNodeId.value) return;

    const currentZoom = zoomLevel.value || 1;
    const dx = (e.clientX - dragStartMouseX) / currentZoom;
    const dy = (e.clientY - dragStartMouseY) / currentZoom;
    nodeDragDistance = Math.hypot(dx, dy);

    if (nodeDragDistance > 3) {
        hasDraggedNode = true;
        // Cegah seleksi teks browser atau gesture scroll bawaan
        if (e.cancelable) {
            e.preventDefault();
        }
    }

    pendingDragX = Math.max(20, Math.round(nodeInitialX + dx));
    pendingDragY = Math.max(20, Math.round(nodeInitialY + dy));

    // Sinkronkan pembaruan koordinat 60fps-144fps monitor dengan requestAnimationFrame tanpa delay
    if (!nodeDragRafId) {
        nodeDragRafId = requestAnimationFrame(() => {
            nodeDragRafId = null;
            if (!activeDraggingNodeId.value) return;
            const node = nodes.value.find(
                (n) => n.id === activeDraggingNodeId.value,
            );
            if (node) {
                node.x = pendingDragX;
                node.y = pendingDragY;
            }
        });
    }
}

function onNodePointerUp() {
    if (nodeDragRafId) {
        cancelAnimationFrame(nodeDragRafId);
        nodeDragRafId = null;
    }

    if (!activeDraggingNodeId.value) return;

    if (hasDraggedNode) {
        // Terapkan koordinat akhir secara instan
        const node = nodes.value.find(
            (n) => n.id === activeDraggingNodeId.value,
        );
        if (node) {
            node.x = pendingDragX;
            node.y = pendingDragY;
        }

        savePositions();
        justFinishedNodeDrag = true;
        if (nodeDragTimer) clearTimeout(nodeDragTimer);
        nodeDragTimer = setTimeout(() => {
            justFinishedNodeDrag = false;
            hasDraggedNode = false;
            nodeDragDistance = 0;
        }, 200);
    }

    activeDraggingNodeId.value = null;
    unlockWindowScroll();

    window.removeEventListener('pointermove', onNodePointerMove);
    window.removeEventListener('pointerup', onNodePointerUp);
    window.removeEventListener('pointercancel', onNodePointerUp);
}

watch([isPanning, activeDraggingNodeId], ([panning, dragging]) => {
    if (typeof document !== 'undefined') {
        if (panning || dragging) {
            document.body.classList.add('select-none', '!cursor-grabbing');
        } else {
            document.body.classList.remove('select-none', '!cursor-grabbing');
        }
    }
});

/**
 * Susun Otomatis kembali ke struktur Tree simetris
 */
function resetLayoutToDefault() {
    if (!canEdit.value) return;

    const defaultNodes = buildDefaultNodes(props.initialTree);
    const defaultMap = new Map(defaultNodes.map((n) => [String(n.id), n]));

    nodes.value.forEach((n) => {
        const def = defaultMap.get(String(n.id));
        if (def) {
            n.x = def.x;
            n.y = def.y;
        } else if (n.isCustom) {
            // Tempatkan custom node di bawah
            n.y = 700;
        }
    });

    savePositions();
}

/**
 * Reset total semua data custom & posisi
 */
function resetAllCustomData() {
    if (!canEdit.value) return;

    if (
        confirm(
            'Apakah Anda yakin ingin mengatur ulang tata letak dan menghapus node tambahan custom?',
        )
    ) {
        localStorage.removeItem(STORAGE_NODES_KEY);
        localStorage.removeItem(STORAGE_POSITIONS_KEY);
        nodes.value = buildDefaultNodes(props.initialTree);
        emit('updateCustomNodes', []);
        emit('updateNodePositions', {});
    }
}

/**
 * Zoom Controls (Proporsional Desktop & Mobile)
 */
function zoomIn() {
    userHasAdjustedZoom.value = true;
    zoomLevel.value = Math.min(1.8, +(zoomLevel.value + 0.1).toFixed(2));
}

function zoomOut() {
    userHasAdjustedZoom.value = true;
    zoomLevel.value = Math.max(0.3, +(zoomLevel.value - 0.1).toFixed(2));
}

function resetZoom() {
    const def = getDefaultZoom();
    // Jika sedang di default dan bukan 100%, klik tombol dapat beralih ke 100% (ukuran nyata) atau sebaliknya
    if (Math.abs(zoomLevel.value - def) < 0.02 && def !== 1) {
        zoomLevel.value = 1;
        userHasAdjustedZoom.value = true;
    } else {
        zoomLevel.value = def;
        userHasAdjustedZoom.value = false;
    }
    setTimeout(() => {
        centerRootNode(true);
    }, 60);
}

/**
 * Posisikan akar silsilah (Mbah Sukapura / Generasi 1) tepat di tengah viewport kanvas
 * Memperhitungkan faktor zoom saat ini secara matematis akurat
 */
function centerRootNode(smooth = true) {
    if (!canvasRef.value) return;
    const root = nodes.value.find((n) => n.generation === 1) || nodes.value[0];
    const rootCenterX = root ? root.x + root.width / 2 : 745;
    const visualRootCenterX = rootCenterX * zoomLevel.value;
    const targetScrollLeft = Math.max(
        0,
        visualRootCenterX - canvasRef.value.clientWidth / 2,
    );
    if (smooth) {
        canvasRef.value.scrollTo({
            left: targetScrollLeft,
            top: 0,
            behavior: 'smooth',
        });
    } else {
        canvasRef.value.scrollLeft = targetScrollLeft;
        canvasRef.value.scrollTop = 0;
    }
}

/**
 * Adaptasi zoom otomatis saat layar diputar (orientasi portrait / landscape) jika pengguna belum mengubah zoom manual
 */
function handleResize() {
    if (!userHasAdjustedZoom.value) {
        const nextDefault = getDefaultZoom();
        if (Math.abs(zoomLevel.value - nextDefault) > 0.01) {
            zoomLevel.value = nextDefault;
            centerRootNode(false);
        }
    }
}

/**
 * Drag and Drop Tambah Keluarga Baru dari Toolbar ke Canvas (Draw.io feel)
 */
function onPaletteDragStart(e: DragEvent) {
    if (!canEdit.value || !e.dataTransfer) return;
    e.dataTransfer.setData('application/kws-new-node', 'true');
    e.dataTransfer.effectAllowed = 'copy';
}

function onCanvasDragOver(e: DragEvent) {
    if (!canEdit.value) return;
    if (e.dataTransfer?.types.includes('application/kws-new-node')) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
    }
}

function onCanvasDrop(e: DragEvent) {
    if (!canEdit.value) return;
    if (!e.dataTransfer?.types.includes('application/kws-new-node')) return;
    e.preventDefault();

    const canvas = canvasRef.value;
    if (!canvas) return;

    const rect = canvas.getBoundingClientRect();
    const currentZoom = zoomLevel.value || 1;
    const dropX = Math.round((e.clientX - rect.left) / currentZoom);
    const dropY = Math.round((e.clientY - rect.top) / currentZoom);

    openAddNodeModal(dropX, dropY);
}

/**
 * Buka Modal Tambah Node Baru
 */
function openAddNodeModal(
    dropX = 600,
    dropY = 400,
    presetParentId: number | string | null = 1,
) {
    if (!canEdit.value) return;

    isEditing.value = false;
    editingNodeId.value = null;

    // Tentukan generasi otomatis berdasarkan parent
    const parent = presetParentId ? nodeMap.value.get(presetParentId) : null;
    const defaultGen = parent ? parent.generation + 1 : 3;

    formNode.value = {
        name: '',
        alias: `Keturunan ${parent ? parent.name : 'Baru'}`,
        gender: 'male',
        generation: defaultGen,
        parentId: presetParentId,
        spouse: '',
        notes: '',
        photo: '',
        photoFile: null,
        dropX,
        dropY,
    };

    isAddModalOpen.value = true;
}

/**
 * Buka Modal Edit Node
 */
function openEditNodeModal(node: FlowNode) {
    if (!canEdit.value) return;

    isEditing.value = true;
    editingNodeId.value = node.id;

    formNode.value = {
        name: node.name,
        alias: node.alias || '',
        gender: node.gender,
        generation: node.generation,
        parentId: node.parentId || null,
        spouse: node.spouse || '',
        notes: node.notes || '',
        photo: node.photo || '',
        photoFile: null,
        dropX: node.x,
        dropY: node.y,
    };

    isAddModalOpen.value = true;
    emit('focusNode', node.id);
}

/**
 * Simpan Node Baru atau Hasil Edit
 */
function saveNode() {
    if (!canEdit.value) return;

    if (!formNode.value.name.trim()) {
        alert('Silakan masukkan nama anggota keluarga.');
        return;
    }

    if (isEditing.value && editingNodeId.value) {
        // Edit existing node
        const node = nodeMap.value.get(editingNodeId.value);
        if (node) {
            node.name = formNode.value.name.trim();
            node.alias = formNode.value.alias.trim();
            node.gender = formNode.value.gender;
            node.generation = Number(formNode.value.generation);
            node.parentId = formNode.value.parentId;
            node.spouse = formNode.value.spouse.trim();
            node.notes = formNode.value.notes.trim();
            if (!formNode.value.photoFile) {
                node.photo = formNode.value.photo;
            } else if (formNode.value.photo) {
                node.photo = formNode.value.photo;
            }
            emit('updateNode', { ...node });
            if (formNode.value.photoFile) {
                emit(
                    'uploadPhoto',
                    {
                        id: node.id,
                        name: node.name,
                        alias: node.alias,
                        gender: node.gender,
                        generation: node.generation,
                        photo: node.photo,
                        spouse: node.spouse,
                        notes: node.notes,
                    },
                    formNode.value.photoFile,
                );
            }
        }
    } else {
        // Tambah node baru
        const newId = `custom_${Date.now()}`;
        const pendingPhotoFile = formNode.value.photoFile;
        const newNode: FlowNode = {
            id: newId,
            name: formNode.value.name.trim(),
            alias: formNode.value.alias.trim(),
            gender: formNode.value.gender,
            generation: Number(formNode.value.generation),
            parentId: formNode.value.parentId,
            spouse: formNode.value.spouse.trim(),
            notes: formNode.value.notes.trim(),
            photo: pendingPhotoFile ? '' : formNode.value.photo || '',
            x: formNode.value.dropX || 550,
            y: formNode.value.dropY || 450,
            width: 170,
            height: 160,
            isCustom: true,
        };

        nodes.value.push(newNode);
        saveCustomNodes();
        savePositions();
        if (pendingPhotoFile) {
            if (formNode.value.photo) {
                newNode.photo = formNode.value.photo;
            }
            emit(
                'uploadPhoto',
                {
                    id: newNode.id,
                    name: newNode.name,
                    alias: newNode.alias,
                    gender: newNode.gender,
                    generation: newNode.generation,
                    photo: newNode.photo,
                    spouse: newNode.spouse,
                    notes: newNode.notes,
                },
                pendingPhotoFile,
            );
        }
        isAddModalOpen.value = false;
        emit('focusNode', newNode.id);
        return;
    }

    saveCustomNodes();
    savePositions();
    isAddModalOpen.value = false;
}

/**
 * Hapus Node Custom
 */
function deleteNode(id: number | string) {
    if (!canEdit.value) return;

    if (confirm('Hapus anggota keluarga ini dari diagram silsilah?')) {
        // Alihkan anak-anak node ini ke parent dari node ini jika ada
        const target = nodeMap.value.get(id);
        const fallbackParent = target?.parentId || null;

        nodes.value = nodes.value.filter((n) => n.id !== id);
        nodes.value.forEach((n) => {
            if (n.parentId === id) {
                n.parentId = fallbackParent;
            }
        });

        saveCustomNodes();
        savePositions();
    }
}

/**
 * Preview Foto lokal saat diupload di modal form
 */
function onModalPhotoChange(e: Event) {
    const input = e.target as HTMLInputElement;
    if (input.files && input.files[0]) {
        const file = input.files[0];
        formNode.value.photoFile = file;
        formNode.value.photo = URL.createObjectURL(file);
    }
}

/**
 * Handle Drag & Drop Foto Langsung ke Node di Canvas
 */
function onNodeDragEnter(e: DragEvent, node: FlowNode) {
    if (!canEditPhoto.value) return;
    if (e.dataTransfer?.types.includes('Files')) {
        e.preventDefault();
        draggingOverMemberId.value = node.id;
    }
}

function onNodeDragOver(e: DragEvent, node: FlowNode) {
    if (!canEditPhoto.value) return;
    if (e.dataTransfer?.types.includes('Files')) {
        e.preventDefault();
        draggingOverMemberId.value = node.id;
    }
}

function onNodeDragLeave(e: DragEvent, node: FlowNode) {
    if (!canEditPhoto.value) return;
    if (draggingOverMemberId.value === node.id) {
        draggingOverMemberId.value = null;
    }
}

function onNodeDrop(e: DragEvent, node: FlowNode) {
    if (!canEditPhoto.value) return;
    e.preventDefault();
    draggingOverMemberId.value = null;

    if (e.dataTransfer?.files && e.dataTransfer.files.length > 0) {
        const file = e.dataTransfer.files[0];
        if (file.type.startsWith('image/')) {
            // Preview lokal instan di canvas sebelum foto tersimpan permanen di server
            node.photo = URL.createObjectURL(file);

            // Emit event jika parent (Welcome.vue) ingin upload ke server
            const familyObj: FamilyMember = {
                id: node.id,
                name: node.name,
                alias: node.alias,
                gender: node.gender,
                generation: node.generation,
                photo: node.photo,
                spouse: node.spouse,
                notes: node.notes,
            };
            emit('uploadPhoto', familyObj, file);
        }
    }
}

/**
 * Klik Kartu Node
 * - Jika sedang menggeser kanvas (pan / gesture geser), abaikan klik sepenuhnya ("geser ya geser").
 * - Jika mode superadmin (canEdit): HANYA MEMILIH kartu agar siap digeser secara perlahan dengan arrow keyboard.
 *   Pop up edit HANYA terbuka jika tombol pensil Edit diklik!
 * - Jika mode publik: buka modal Biodata Anggota Keluarga.
 */
function handleNodeClick(node: FlowNode) {
    // 1. Jika baru saja menggeser kanvas halaman (pan), mouse bergerak, atau baru selesai drag node, abaikan klik sama sekali
    if (
        hasMoved ||
        justFinishedPanning ||
        panDistance > 3 ||
        hasDraggedNode ||
        justFinishedNodeDrag ||
        nodeDragDistance > 3
    ) {
        return;
    }

    // 2. Di mode superadmin (canEdit):
    //    Klik kartu HANYA untuk MEMILIH kartu agar bisa digeser dengan mouse atau tombol panah keyboard.
    //    TIDAK membuka pop up biodata atau edit. Pop up edit hanya muncul saat tombol Edit diklik!
    if (canEdit.value) {
        selectedNodeId.value = node.id;
        emit('focusNode', node.id);
        return;
    }

    // 3. Di mode publik (pengunjung biasa):
    //    Klik kartu untuk membuka modal Biodata Anggota Keluarga
    previewMemberBiodata(node);
}

/**
 * Eksplisit Pratinjau Biodata Anggota
 */
function previewMemberBiodata(node: FlowNode) {
    const familyObj: FamilyMember = {
        id: node.id,
        name: node.name,
        alias: node.alias,
        gender: node.gender,
        generation: node.generation,
        photo: node.photo,
        spouse: node.spouse,
        notes: node.notes,
    };
    emit('selectMember', familyObj);
}

let isTouchingCanvas = false;

function onGlobalTouchStart(e: TouchEvent) {
    const target = e.target as HTMLElement | null;
    if (!target) return;
    if (
        canvasRef.value &&
        (canvasRef.value === target || canvasRef.value.contains(target))
    ) {
        isTouchingCanvas = true;
    } else {
        isTouchingCanvas = false;
    }
}

function onGlobalTouchMove(e: TouchEvent) {
    // KUNCI HALAMAN MUTLAK: Jika sentuhan bergerak di dalam kanvas silsilah,
    // batalkan scroll halaman browser di capture phase agar tidak bocor ke window
    if (isTouchingCanvas) {
        if (e.cancelable) {
            e.preventDefault();
        }
    }
}

function onGlobalTouchEnd() {
    isTouchingCanvas = false;
}

onMounted(() => {
    loadNodes();
    zoomLevel.value = getDefaultZoom();
    window.addEventListener('keydown', onKeyDown);
    window.addEventListener('resize', handleResize);

    // Daftarkan listener touchmove non-passive di capture phase pada window
    // untuk menghentikan total scroll halaman saat menggeser diagram vertikal/horizontal
    window.addEventListener('touchstart', onGlobalTouchStart, {
        passive: true,
        capture: true,
    });
    window.addEventListener('touchmove', onGlobalTouchMove, {
        passive: false,
        capture: true,
    });
    window.addEventListener('touchend', onGlobalTouchEnd, {
        passive: true,
        capture: true,
    });
    window.addEventListener('touchcancel', onGlobalTouchEnd, {
        passive: true,
        capture: true,
    });

    requestAnimationFrame(() => {
        centerRootNode(false);
        setTimeout(() => {
            centerRootNode(true);
        }, 150);
    });
});

onUnmounted(() => {
    window.removeEventListener('keydown', onKeyDown);
    window.removeEventListener('resize', handleResize);
    window.removeEventListener('pointermove', onCanvasPointerMove);
    window.removeEventListener('pointerup', onCanvasPointerUp);
    window.removeEventListener('pointercancel', onCanvasPointerUp);
    window.removeEventListener('pointermove', onNodePointerMove);
    window.removeEventListener('pointerup', onNodePointerUp);
    window.removeEventListener('pointercancel', onNodePointerUp);
    window.removeEventListener('touchstart', onGlobalTouchStart, {
        capture: true,
    } as any);
    window.removeEventListener('touchmove', onGlobalTouchMove, {
        capture: true,
    } as any);
    window.removeEventListener('touchend', onGlobalTouchEnd, {
        capture: true,
    } as any);
    window.removeEventListener('touchcancel', onGlobalTouchEnd, {
        capture: true,
    } as any);
    unlockWindowScroll();
    activePointers.clear();
    if (nodeDragRafId) cancelAnimationFrame(nodeDragRafId);
    if (nudgeSaveTimer) {
        clearTimeout(nudgeSaveTimer);
        savePositions();
    }
    if (panTimer) clearTimeout(panTimer);
    if (nodeDragTimer) clearTimeout(nodeDragTimer);
    if (typeof document !== 'undefined') {
        document.body.classList.remove('select-none', '!cursor-grabbing');
    }
});
</script>

<template>
    <div
        class="relative flex flex-col overflow-hidden rounded-3xl border border-zinc-200/90 bg-[#F8FAF7] shadow-lg transition-all dark:border-zinc-800 dark:bg-zinc-950"
        :class="[
            isFullscreen ? 'fixed inset-2 z-[9999] shadow-2xl sm:inset-4' : '',
        ]"
    >
        <!-- Top Draw.io Workspace Toolbar -->
        <div
            class="flex items-center justify-between border-b border-zinc-200/80 bg-white/85 px-2.5 py-2.5 backdrop-blur-md dark:border-zinc-800/80 dark:bg-zinc-900/85 sm:px-6 sm:py-3"
            :class="
                canEdit
                    ? 'flex-wrap gap-2 sm:gap-3'
                    : 'flex-nowrap gap-1.5 sm:gap-3'
            "
        >
            <!-- Left: Add New Member Palette (Bisa di-Drag atau di-Klik) / Label Silsilah Publik -->
            <div class="flex min-w-0 items-center gap-1.5 sm:gap-2">
                <!-- Add New Member Button (Superadmin / Mode Edit) -->
                <button
                    v-if="canEdit"
                    type="button"
                    title="Tambah anggota keluarga baru ke pohon silsilah"
                    class="no-pan shadow-xs group inline-flex cursor-pointer items-center gap-2 rounded-xl border border-dashed border-[#1B4D20] bg-emerald-50/80 px-3 py-1.5 text-xs font-bold text-[#1B4D20] transition hover:bg-emerald-100 hover:shadow-md active:scale-95 dark:border-[#52c25e] dark:bg-emerald-950/40 dark:text-[#52c25e]"
                    @click="openAddNodeModal()"
                >
                    <Plus
                        class="h-4 w-4 transition-transform group-hover:scale-125"
                    />
                    <span>+ Anggota Baru</span>
                </button>

                <!-- Label Pohon Silsilah (Tampilan Publik Pengunjung) -->
                <div v-else class="flex min-w-0 items-center gap-1.5 sm:gap-2">
                    <div
                        class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-[#1B4D20] dark:bg-emerald-950/60 dark:text-[#52c25e] sm:h-7 sm:w-7"
                    >
                        <GitBranch class="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                    </div>
                    <span
                        class="truncate text-[11px] font-bold text-zinc-800 dark:text-zinc-200 sm:text-xs"
                    >
                        Pohon Silsilah
                    </span>
                </div>

                <!-- Toggle Gaya Alur Konektor (Siku / Lengkung) -->
                <div
                    class="hidden items-center gap-1 rounded-xl bg-zinc-100 p-1 dark:bg-zinc-800 md:flex"
                >
                    <button
                        type="button"
                        class="rounded-lg px-2.5 py-1 text-xs font-bold transition"
                        :class="
                            connectorStyle === 'orthogonal'
                                ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-white'
                                : 'text-zinc-500 hover:text-zinc-800 dark:text-zinc-400'
                        "
                        title="Alur Garis Siku Tegak (Draw.io Standar)"
                        @click="connectorStyle = 'orthogonal'"
                    >
                        <span class="flex items-center gap-1">
                            <GitBranch class="h-3.5 w-3.5 rotate-90" />
                            Alur Siku
                        </span>
                    </button>
                    <button
                        type="button"
                        class="rounded-lg px-2.5 py-1 text-xs font-bold transition"
                        :class="
                            connectorStyle === 'bezier'
                                ? 'shadow-xs bg-white text-[#1B4D20] dark:bg-zinc-700 dark:text-white'
                                : 'text-zinc-500 hover:text-zinc-800 dark:text-zinc-400'
                        "
                        title="Alur Garis Lengkung Halus"
                        @click="connectorStyle = 'bezier'"
                    >
                        Alur Lengkung
                    </button>
                </div>
            </div>

            <!-- Right: Canvas Navigation & Layout Tools -->
            <div class="flex flex-shrink-0 items-center gap-1 sm:gap-2">
                <!-- Susun Otomatis (Auto-Layout) -->
                <button
                    v-if="canEdit"
                    type="button"
                    class="shadow-xs inline-flex items-center gap-1.5 rounded-xl border border-zinc-200 bg-white px-3 py-1.5 text-xs font-bold text-zinc-700 transition hover:border-[#1B4D20] hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:border-[#52c25e]"
                    title="Tata ulang otomatis semua node ke posisi pohon simetris"
                    @click="resetLayoutToDefault"
                >
                    <RotateCcw
                        class="h-3.5 w-3.5 text-[#1B4D20] dark:text-[#52c25e]"
                    />
                    <span class="hidden sm:inline">Susun Otomatis</span>
                </button>

                <!-- Zoom Controls (Proporsional & Bebas Redundan di Layar HP) -->
                <div
                    class="flex items-center gap-0.5 xs:gap-1"
                    :class="
                        canEdit
                            ? 'border-l border-zinc-200 pl-2 dark:border-zinc-800'
                            : 'md:border-l md:border-zinc-200 md:pl-2 md:dark:border-zinc-800'
                    "
                >
                    <button
                        type="button"
                        data-tree-zoom="out"
                        class="flex h-7 w-7 items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-700 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 sm:h-auto sm:w-auto sm:p-1.5"
                        title="Perkecil (-)"
                        @click="zoomOut"
                    >
                        <ZoomOut class="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                    </button>
                    <span
                        class="w-8 select-none text-center text-[11px] font-bold tabular-nums text-zinc-600 dark:text-zinc-300 sm:w-11 sm:text-xs"
                    >
                        {{ Math.round(zoomLevel * 100) }}%
                    </span>
                    <button
                        type="button"
                        data-tree-zoom="in"
                        class="flex h-7 w-7 items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-700 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 sm:h-auto sm:w-auto sm:p-1.5"
                        title="Perbesar (+)"
                        @click="zoomIn"
                    >
                        <ZoomIn class="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                    </button>
                    <button
                        type="button"
                        data-tree-zoom="reset"
                        class="inline-flex h-7 w-7 items-center justify-center gap-1 rounded-lg border border-zinc-200 bg-white text-xs font-bold text-zinc-600 transition hover:bg-zinc-50 hover:text-emerald-700 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:text-emerald-400 sm:h-auto sm:w-auto sm:px-2 sm:py-1.5"
                        :title="
                            Math.abs(zoomLevel - getDefaultZoom()) < 0.02 &&
                            getDefaultZoom() !== 1
                                ? 'Lihat Ukuran Penuh (100%)'
                                : 'Atur Ulang Skala Pas Layar'
                        "
                        @click="resetZoom"
                    >
                        <RotateCcw class="h-3.5 w-3.5" />
                        <span class="hidden sm:inline">Reset</span>
                    </button>
                </div>

                <!-- Fullscreen Toggle -->
                <button
                    type="button"
                    class="flex h-7 w-7 items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 sm:h-auto sm:w-auto sm:p-1.5"
                    :title="
                        isFullscreen ? 'Kecilkan Kanvas' : 'Layar Penuh Kanvas'
                    "
                    @click="isFullscreen = !isFullscreen"
                >
                    <Minimize2
                        v-if="isFullscreen"
                        class="h-3.5 w-3.5 sm:h-4 sm:w-4"
                    />
                    <Maximize2 v-else class="h-3.5 w-3.5 sm:h-4 sm:w-4" />
                </button>

                <!-- Reset All Custom -->
                <button
                    v-if="canEdit"
                    type="button"
                    class="rounded-lg p-1.5 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40"
                    title="Reset Semua Kustomisasi Alur"
                    @click="resetAllCustomData"
                >
                    <Trash2 class="h-4 w-4" />
                </button>
            </div>
        </div>

        <!-- DRAW.IO INTERACTIVE CANVAS WORKSPACE (MODEL CURSOR TANGAN & GESER HALAMAN) -->
        <div
            ref="canvasRef"
            class="family-tree-touch-lock relative h-[520px] w-full touch-none select-none overflow-auto overscroll-contain bg-[#F8FAF7] transition-colors [-ms-overflow-style:none] [scrollbar-width:none] dark:bg-zinc-950 sm:h-[600px] lg:h-[650px] [&::-webkit-scrollbar]:hidden"
            style="
                touch-action: none;
                overscroll-behavior: contain;
                -webkit-overflow-scrolling: auto;
            "
            :class="[
                isFullscreen ? '!h-[calc(100vh-80px)]' : '',
                isPanning ? 'cursor-grabbing select-none' : 'cursor-grab',
            ]"
            @pointerdown="onCanvasPointerDown"
            @click="onCanvasClick"
            @wheel="onCanvasWheel"
            @dragstart.prevent
            @dragover="canEdit ? onCanvasDragOver($event) : null"
            @drop="canEdit ? onCanvasDrop($event) : null"
        >
            <!-- Canvas Grid Blueprint Background (Draw.io Grid Matrix) -->
            <div
                class="pointer-events-none absolute inset-0 min-h-[1600px] min-w-[2000px] bg-[linear-gradient(to_right,#80808018_1px,transparent_1px),linear-gradient(to_bottom,#80808018_1px,transparent_1px)] bg-[size:24px_24px]"
                aria-hidden="true"
            />

            <!-- Zoom & Pan Outer Container -->
            <div
                class="relative min-h-[1600px] min-w-[2000px] transition-transform duration-75"
                :style="{
                    transform: `scale(${zoomLevel})`,
                    transformOrigin: 'top left',
                }"
            >
                <!-- SVG CONNECTOR LINES LAYER (ALUR GARIS DINAMIS) -->
                <svg
                    class="pointer-events-none absolute inset-0 h-full w-full"
                    style="z-index: 5"
                >
                    <defs>
                        <!-- Glow Filter for Connecting Lines -->
                        <filter
                            id="glow"
                            x="-20%"
                            y="-20%"
                            width="140%"
                            height="140%"
                        >
                            <feDropShadow
                                dx="0"
                                dy="2"
                                stdDeviation="3"
                                flood-color="#1B4D20"
                                flood-opacity="0.3"
                            />
                        </filter>
                        <!-- End Arrow Marker -->
                        <marker
                            id="arrowMarker"
                            markerWidth="8"
                            markerHeight="8"
                            refX="5"
                            refY="4"
                            orient="auto"
                        >
                            <path
                                d="M 0 1 L 6 4 L 0 7 z"
                                fill="#1B4D20"
                                class="dark:fill-[#52c25e]"
                            />
                        </marker>
                    </defs>

                    <!-- Render Setiap Alur Hubungan Keluarga -->
                    <g v-for="edge in edges" :key="edge.id">
                        <!-- Background Glow Halo -->
                        <path
                            :d="edge.path"
                            fill="none"
                            stroke="#1B4D20"
                            stroke-width="7"
                            opacity="0.12"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="dark:stroke-[#52c25e]"
                        />

                        <!-- Main Crisp Connector Line -->
                        <path
                            :d="edge.path"
                            fill="none"
                            stroke="#1B4D20"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="transition-colors duration-200 dark:stroke-[#52c25e]"
                        />

                        <!-- Start Junction Pin Dot (Parent) -->
                        <circle
                            :cx="edge.startX"
                            :cy="edge.startY"
                            r="4.5"
                            fill="#F5B800"
                            stroke="#1B4D20"
                            stroke-width="2"
                            class="dark:stroke-zinc-900"
                        />

                        <!-- End Junction Pin Dot (Child) -->
                        <circle
                            :cx="edge.endX"
                            :cy="edge.endY"
                            r="4.5"
                            fill="#1B4D20"
                            stroke="#F5B800"
                            stroke-width="2"
                            class="dark:fill-[#52c25e]"
                        />
                    </g>
                </svg>

                <!-- FAMILY TREE NODES LAYER (MODEL CURSOR TANGAN & KLIK DETAIL) -->
                <div
                    v-for="node in nodes"
                    :key="node.id"
                    :data-node-id="node.id"
                    draggable="false"
                    class="family-tree-node absolute flex flex-col rounded-2xl border-2 bg-white text-center shadow-md transition-[border-color,box-shadow,background-color] duration-150 hover:shadow-xl dark:bg-zinc-900"
                    :class="[
                        canEdit && selectedNodeId === node.id
                            ? 'z-30 border-emerald-600 shadow-2xl ring-4 ring-emerald-500/50 !transition-none dark:border-[#F5B800] dark:ring-[#F5B800]/50'
                            : node.generation === 1
                              ? 'border-[#1B4D20] ring-4 ring-[#1B4D20]/15 dark:border-[#F5B800] dark:ring-[#F5B800]/20'
                              : 'border-zinc-300/80 hover:border-[#1B4D20] dark:border-zinc-700 dark:hover:border-[#F5B800]',
                        isPanning
                            ? 'cursor-grabbing select-none'
                            : activeDraggingNodeId === node.id
                              ? 'z-50 cursor-grabbing select-none !transition-none'
                              : canEdit && selectedNodeId === node.id
                                ? 'cursor-grab !transition-none active:cursor-grabbing'
                                : canEdit
                                  ? 'cursor-grab'
                                  : 'cursor-pointer',
                        canEditPhoto && draggingOverMemberId === node.id
                            ? 'border-[#F5B800] ring-4 ring-[#F5B800]/40'
                            : '',
                    ]"
                    :style="{
                        left: `${node.x}px`,
                        top: `${node.y}px`,
                        width: `${node.width}px`,
                        minHeight: `${node.height}px`,
                    }"
                    @pointerdown="
                        canEdit ? onNodePointerDown($event, node) : null
                    "
                    @dragenter="
                        canEditPhoto ? onNodeDragEnter($event, node) : null
                    "
                    @dragover="
                        canEditPhoto ? onNodeDragOver($event, node) : null
                    "
                    @dragleave="
                        canEditPhoto ? onNodeDragLeave($event, node) : null
                    "
                    @drop="canEditPhoto ? onNodeDrop($event, node) : null"
                    @click="handleNodeClick(node)"
                >
                    <!-- Selected Card Arrow Nudge Controller (Muncul saat kartu dipilih untuk navigasi panah keyboard / mouse) -->
                    <div
                        v-if="canEdit && selectedNodeId === node.id"
                        class="no-pan no-drag absolute -top-10 left-1/2 z-40 flex -translate-x-1/2 items-center gap-1 rounded-xl border border-emerald-500 bg-white px-2 py-0.5 shadow-xl dark:border-emerald-500 dark:bg-zinc-800"
                        title="Geser langsung kartu dengan mouse, klik panah ini, atau gunakan tombol panah keyboard"
                    >
                        <span
                            class="flex items-center gap-1 text-[10px] font-extrabold text-emerald-800 dark:text-emerald-300"
                        >
                            <Move
                                class="h-3 w-3 text-emerald-600 dark:text-emerald-400"
                            />
                            Geser:
                        </span>
                        <button
                            type="button"
                            class="rounded p-1 text-zinc-700 hover:bg-emerald-100 hover:text-emerald-900 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            title="Geser ke Atas (↑ Panah Atas Keyboard)"
                            @click.stop="nudgeSelectedNode('up', 10)"
                        >
                            <ArrowUp class="h-3 w-3" />
                        </button>
                        <button
                            type="button"
                            class="rounded p-1 text-zinc-700 hover:bg-emerald-100 hover:text-emerald-900 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            title="Geser ke Bawah (↓ Panah Bawah Keyboard)"
                            @click.stop="nudgeSelectedNode('down', 10)"
                        >
                            <ArrowDown class="h-3 w-3" />
                        </button>
                        <button
                            type="button"
                            class="rounded p-1 text-zinc-700 hover:bg-emerald-100 hover:text-emerald-900 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            title="Geser ke Kiri (← Panah Kiri Keyboard)"
                            @click.stop="nudgeSelectedNode('left', 10)"
                        >
                            <ArrowLeft class="h-3 w-3" />
                        </button>
                        <button
                            type="button"
                            class="rounded p-1 text-zinc-700 hover:bg-emerald-100 hover:text-emerald-900 dark:text-zinc-200 dark:hover:bg-zinc-700"
                            title="Geser ke Kanan (→ Panah Kanan Keyboard)"
                            @click.stop="nudgeSelectedNode('right', 10)"
                        >
                            <ArrowRight class="h-3 w-3" />
                        </button>
                        <button
                            type="button"
                            class="ml-1 rounded p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-700"
                            title="Selesai / Batal Pilih (Esc)"
                            @click.stop="selectedNodeId = null"
                        >
                            <X class="h-3 w-3" />
                        </button>
                    </div>

                    <!-- Top Move Handle Bar & Quick Action Icons -->
                    <div
                        class="flex items-center justify-between border-b border-zinc-100 bg-zinc-50/80 px-2.5 py-1 text-zinc-400 dark:border-zinc-800 dark:bg-zinc-800/60"
                        :class="
                            canEdit ? 'cursor-grab active:cursor-grabbing' : ''
                        "
                    >
                        <div
                            class="flex items-center gap-1 text-[9px] font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400"
                            :title="
                                canEdit
                                    ? 'Tahan & geser kartu dengan mouse atau gunakan panah keyboard'
                                    : 'Tingkat Generasi Silsilah'
                            "
                        >
                            <GripVertical
                                v-if="canEdit"
                                class="h-3 w-3 text-emerald-600 dark:text-[#F5B800]"
                            />
                            <span
                                class="rounded bg-zinc-200/80 px-1.5 py-0.5 text-[8.5px] font-extrabold text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200"
                                >GEN {{ node.generation }}</span
                            >
                        </div>

                        <!-- Action Buttons on Card (Only in Customizer Edit Mode) -->
                        <div
                            v-if="canEdit"
                            class="no-pan no-drag flex items-center gap-1"
                        >
                            <!-- Pratinjau Biodata (Hanya jika ingin melihat pop up biodata secara eksplisit) -->
                            <button
                                type="button"
                                class="rounded-md p-1 text-zinc-400 transition hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-blue-950/60 dark:hover:text-blue-400"
                                title="Lihat pratinjau biodata anggota ini"
                                @click.stop="previewMemberBiodata(node)"
                            >
                                <Info class="h-3 w-3" />
                            </button>

                            <!-- Quick Add Child (+ Anak) -->
                            <button
                                type="button"
                                class="rounded-md p-1 text-zinc-400 transition hover:bg-emerald-50 hover:text-[#1B4D20] dark:hover:bg-emerald-950/60 dark:hover:text-[#52c25e]"
                                title="Tambah keturunan baru dari anggota ini"
                                @click.stop="
                                    openAddNodeModal(
                                        node.x,
                                        node.y + node.height + 60,
                                        node.id,
                                    )
                                "
                            >
                                <Plus class="h-3 w-3" />
                            </button>

                            <!-- Edit Node Pop Up (Pop up HANYA terbuka saat tombol Edit pensil diklik) -->
                            <button
                                type="button"
                                class="rounded-md p-1 text-amber-600 transition hover:bg-amber-100 hover:text-amber-800 dark:text-[#F5B800] dark:hover:bg-amber-950/60"
                                title="Edit data anggota ini (Buka Pop Up Edit)"
                                @click.stop="openEditNodeModal(node)"
                            >
                                <Pencil class="h-3 w-3" />
                            </button>

                            <!-- Delete Node (Custom only) -->
                            <button
                                v-if="node.isCustom"
                                type="button"
                                class="rounded-md p-1 text-zinc-400 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/60"
                                title="Hapus anggota custom ini"
                                @click.stop="deleteNode(node.id)"
                            >
                                <Trash2 class="h-3 w-3" />
                            </button>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-3">
                        <!-- Avatar / Photo Frame -->
                        <div
                            class="relative mx-auto mb-2 flex w-fit justify-center"
                        >
                            <div
                                class="group/avatar relative overflow-hidden rounded-full border-2 border-white bg-gradient-to-br from-emerald-100 via-amber-50 to-emerald-200 shadow-sm ring-2 ring-[#1B4D20] transition-transform group-hover:scale-105 dark:border-zinc-800 dark:from-emerald-950 dark:via-zinc-800 dark:to-zinc-900 dark:ring-[#52c25e]"
                                :class="[
                                    node.generation === 1
                                        ? 'h-16 w-16 ring-4 ring-[#F5B800]'
                                        : node.generation === 2
                                          ? 'h-13 w-13'
                                          : 'h-10 w-10',
                                ]"
                            >
                                <!-- Photo loaded -->
                                <img
                                    v-if="node.photo"
                                    :src="node.photo"
                                    :alt="node.name"
                                    draggable="false"
                                    class="pointer-events-none h-full w-full select-none object-cover"
                                />

                                <!-- Default Silhouette Avatar -->
                                <div
                                    v-else
                                    class="flex h-full w-full items-center justify-center text-[#1B4D20] dark:text-[#52c25e]"
                                >
                                    <svg
                                        class="h-6 w-6 text-[#1B4D20]/75 dark:text-[#52c25e]/90"
                                        fill="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            d="M12 2a5 5 0 105 5 5 5 0 00-5-5zm0 12c-5.33 0-8 2.67-8 5v2a1 1 0 001 1h14a1 1 0 001-1v-2c0-2.33-2.67-5-8-5z"
                                        />
                                    </svg>
                                </div>
                            </div>

                            <!-- Crown Badge on Root Node -->
                            <div
                                v-if="node.generation === 1"
                                class="absolute -bottom-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-[#1B4D20] text-[#F5B800] shadow-sm ring-2 ring-white dark:ring-zinc-900"
                                title="Akar Silsilah"
                            >
                                <Crown class="h-3 w-3 fill-[#F5B800]" />
                            </div>
                        </div>

                        <!-- Name & Details -->
                        <div
                            class="truncate font-bold text-zinc-900 transition hover:text-[#1B4D20] dark:text-white dark:hover:text-[#F5B800]"
                            :class="[
                                node.generation === 1
                                    ? 'text-sm sm:text-base'
                                    : node.generation === 2
                                      ? 'text-xs sm:text-sm'
                                      : 'text-[11px]',
                            ]"
                        >
                            {{ node.name }}
                        </div>

                        <div
                            v-if="node.alias"
                            class="truncate text-[10px] text-zinc-500 dark:text-zinc-400"
                        >
                            {{ node.alias }}
                        </div>

                        <div
                            v-if="node.spouse"
                            class="mt-0.5 truncate text-[9px] text-zinc-400 dark:text-zinc-500"
                        >
                            Pasangan: {{ node.spouse }}
                        </div>

                        <!-- Drag photo hint on hover -->
                        <div
                            v-if="canEdit"
                            class="mt-1.5 hidden items-center justify-center gap-0.5 text-[8px] text-amber-700 group-hover:flex dark:text-amber-400"
                        >
                            <Move class="h-2 w-2" />
                            <span>Geser Bebas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Status & Navigation Bar (Di luar kanvas sehingga tidak pernah menutupi kartu atau diagram) -->
        <div
            class="flex items-center justify-between border-t border-zinc-200/80 bg-white/95 px-3 py-2 text-[11px] text-zinc-600 backdrop-blur-md dark:border-zinc-800/80 dark:bg-zinc-900/95 dark:text-zinc-400 sm:px-6 sm:text-xs"
            :class="canEdit ? 'flex-wrap gap-3' : 'flex-nowrap gap-2 sm:gap-3'"
        >
            <div class="flex min-w-0 items-center gap-1.5 font-medium sm:gap-2">
                <template v-if="canEdit && selectedNode">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-100 px-2 py-0.5 text-xs font-bold text-emerald-900 dark:bg-emerald-950 dark:text-emerald-300"
                    >
                        <Move class="h-3 w-3" />
                        Terpilih: {{ selectedNode.name }}
                    </span>
                    <span class="text-zinc-700 dark:text-zinc-300">
                        Geser langsung dengan mouse atau tombol panah keyboard
                        (<strong>↑ ↓ ← →</strong>) • Shift = cepat • Alt = mikro
                        • Esc = selesai
                    </span>
                </template>
                <template v-else>
                    <Hand
                        class="h-3.5 w-3.5 flex-shrink-0 text-[#1B4D20] dark:text-[#52c25e]"
                    />
                    <span v-if="canEdit" class="truncate sm:whitespace-normal">
                        Klik & geser kartu langsung dengan mouse atau gunakan
                        panah keyboard • Klik tombol Pensil untuk edit data
                    </span>
                    <span v-else class="truncate">
                        <span class="lg:hidden">Geser area silsilah</span>
                        <span class="hidden lg:inline">
                            Klik & geser area kanvas untuk menggerakkan tampilan
                            silsilah
                        </span>
                    </span>
                </template>
            </div>
            <div
                class="flex flex-shrink-0 items-center gap-1.5 whitespace-nowrap text-[11px] font-semibold tabular-nums text-zinc-500 dark:text-zinc-400 sm:gap-3"
            >
                <span v-if="selectedNode && canEdit">
                    Posisi: X: {{ Math.round(selectedNode.x) }}px, Y:
                    {{ Math.round(selectedNode.y) }}px
                </span>
                <span v-if="selectedNode && canEdit">•</span>
                <span>Skala: {{ Math.round(zoomLevel * 100) }}%</span>
                <span>•</span>
                <span>
                    <span class="hidden md:inline">Total:&nbsp;</span
                    >{{ nodes.length }} Anggota<span class="hidden md:inline"
                        >&nbsp;Terhubung</span
                    >
                </span>
            </div>
        </div>

        <!-- MODAL TAMBAH / EDIT ANGGOTA KELUARGA (DRAW.IO NODE BUILDER) -->
        <div
            v-if="canEdit && isAddModalOpen"
            class="backdrop-blur-xs fixed inset-0 z-[10000] flex items-center justify-center bg-black/60 p-4"
            @click.self="isAddModalOpen = false"
        >
            <div
                class="relative w-full max-w-lg rounded-3xl border border-zinc-200 bg-white p-6 shadow-2xl dark:border-zinc-800 dark:bg-zinc-900 sm:p-7"
            >
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between border-b border-zinc-100 pb-4 dark:border-zinc-800"
                >
                    <div class="flex items-center gap-2.5">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#1B4D20] text-white dark:bg-[#F5B800] dark:text-zinc-950"
                        >
                            <UserPlus v-if="!isEditing" class="h-5 w-5" />
                            <Pencil v-else class="h-5 w-5" />
                        </div>
                        <div>
                            <h3
                                class="text-base font-extrabold text-zinc-900 dark:text-white"
                            >
                                {{
                                    isEditing
                                        ? 'Edit Anggota Silsilah'
                                        : 'Tambah Anggota Keluarga Baru'
                                }}
                            </h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                Alur koneksi akan terhubung otomatis ke orang
                                tua / induk yang dipilih
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="rounded-xl p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700 dark:hover:bg-zinc-800"
                        @click="isAddModalOpen = false"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Modal Body Form -->
                <div class="mt-5 space-y-4 text-xs">
                    <!-- Nama Lengkap -->
                    <div>
                        <label
                            class="mb-1 block font-bold text-zinc-700 dark:text-zinc-300"
                        >
                            Nama Lengkap Anggota *
                        </label>
                        <input
                            v-model="formNode.name"
                            type="text"
                            placeholder="Contoh: Raden Bagus Sukapura"
                            class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs text-zinc-900 focus:border-[#1B4D20] focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                        />
                    </div>

                    <!-- Hubungkan Alur Dari (Orang Tua / Induk) -->
                    <div>
                        <label
                            class="mb-1 block font-bold text-zinc-700 dark:text-zinc-300"
                        >
                            Terhubung Dari (Induk Alur Silsilah) *
                        </label>
                        <select
                            v-model="formNode.parentId"
                            class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs text-zinc-900 focus:border-[#1B4D20] focus:ring-2 focus:ring-[#1B4D20]/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                        >
                            <option :value="null">
                                -- Tanpa Induk (Akar Mandiri) --
                            </option>
                            <option
                                v-for="opt in nodes"
                                :key="opt.id"
                                :value="opt.id"
                                :disabled="
                                    isEditing && opt.id === editingNodeId
                                "
                            >
                                [Gen {{ opt.generation }}] {{ opt.name }}
                                {{ opt.alias ? `(${opt.alias})` : '' }}
                            </option>
                        </select>
                        <p
                            class="mt-1 text-[11px] text-zinc-500 dark:text-zinc-400"
                        >
                            Garis alur konektor akan otomatis digambar dari
                            anggota yang Anda pilih ke anggota baru ini.
                        </p>
                    </div>

                    <!-- Tingkat Generasi & Jenis Kelamin -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label
                                class="mb-1 block font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Tingkat Generasi
                            </label>
                            <select
                                v-model.number="formNode.generation"
                                class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option :value="1">Generasi 1 (Akar)</option>
                                <option :value="2">Generasi 2</option>
                                <option :value="3">Generasi 3</option>
                                <option :value="4">Generasi 4 (Cicit)</option>
                                <option :value="5">Generasi 5</option>
                            </select>
                        </div>

                        <div>
                            <label
                                class="mb-1 block font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Jenis Kelamin
                            </label>
                            <select
                                v-model="formNode.gender"
                                class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option value="male">Laki-laki</option>
                                <option value="female">Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Peran / Gelar & Pasangan -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label
                                class="mb-1 block font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Peran / Alias
                            </label>
                            <input
                                v-model="formNode.alias"
                                type="text"
                                placeholder="Contoh: Putra Kedua / Cicit"
                                class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                        </div>

                        <div>
                            <label
                                class="mb-1 block font-bold text-zinc-700 dark:text-zinc-300"
                            >
                                Pasangan (Opsional)
                            </label>
                            <input
                                v-model="formNode.spouse"
                                type="text"
                                placeholder="Nama suami / istri"
                                class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs text-zinc-900 focus:border-[#1B4D20] dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                        </div>
                    </div>

                    <!-- Foto Anggota -->
                    <div>
                        <label
                            class="mb-1 block font-bold text-zinc-700 dark:text-zinc-300"
                        >
                            Foto Anggota (Opsional)
                        </label>
                        <div class="flex items-center gap-3">
                            <div
                                class="relative flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-zinc-200 bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800"
                            >
                                <img
                                    v-if="formNode.photo"
                                    :src="formNode.photo"
                                    alt="Preview"
                                    class="h-full w-full object-cover"
                                />
                                <Camera v-else class="h-6 w-6 text-zinc-400" />
                            </div>
                            <div
                                class="flex flex-1 flex-wrap items-center gap-2"
                            >
                                <input
                                    type="file"
                                    accept="image/*"
                                    class="text-[11px] text-zinc-500 file:mr-2 file:rounded-xl file:border-0 file:bg-[#1B4D20] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white file:hover:bg-[#153e19] dark:file:bg-[#F5B800] dark:file:text-zinc-950"
                                    @change="onModalPhotoChange"
                                />
                                <button
                                    v-if="formNode.photo"
                                    type="button"
                                    class="rounded-xl border border-rose-200 px-2.5 py-1 text-[11px] font-bold text-rose-600 transition hover:bg-rose-50 dark:border-rose-800 dark:text-rose-400 dark:hover:bg-rose-950/40"
                                    @click="
                                        formNode.photo = '';
                                        formNode.photoFile = null;
                                    "
                                >
                                    Hapus Foto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div
                    class="mt-6 flex items-center justify-end gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800"
                >
                    <button
                        type="button"
                        class="rounded-2xl border border-zinc-300 bg-white px-4 py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300"
                        @click="isAddModalOpen = false"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-2xl bg-[#1B4D20] px-5 py-2.5 text-xs font-bold text-white shadow-md transition hover:bg-[#153e19] active:scale-95 dark:bg-[#F5B800] dark:text-zinc-950"
                        @click="saveNode"
                    >
                        <Check class="h-4 w-4" />
                        <span>{{
                            isEditing
                                ? 'Simpan Perubahan'
                                : 'Tambahkan ke Alur Silsilah'
                        }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.family-tree-touch-lock,
.family-tree-touch-lock * {
    touch-action: none !important;
    overscroll-behavior: contain !important;
    -webkit-user-select: none !important;
    user-select: none !important;
}
</style>
