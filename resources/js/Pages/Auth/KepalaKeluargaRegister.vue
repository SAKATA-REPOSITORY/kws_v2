<script setup lang="ts">
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ChevronLeft,
    ChevronRight,
    Eye,
    EyeOff,
    Lock,
    Mail,
    MapPin,
    Phone,
    User as UserIcon,
    X,
} from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{
    defaultBranches?: string[];
}>();

const defaultCenter = 'Sukapura, Tasikmalaya';

const form = useForm({
    name: '',
    email: '',
    family_branch: defaultCenter,
    phone: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const activeSlide = ref(0);
const slides = [
    {
        title: 'KEPALA KELUARGA SUKAPURA',
        description:
            'Kelola dan verifikasi silsilah keturunan keluarga Anda secara mandiri dalam satu sistem digital terpadu Sukapura Tasikmalaya.',
    },
    {
        title: 'VERIFIKASI WARGI BARU',
        description:
            'Validasi data permohonan penambahan anggota keluarga dari garis keturunan Anda sebelum dicatat resmi.',
    },
    {
        title: 'PRESERVASI ARSIP LELUHUR',
        description:
            'Dokumentasikan biodata, gelar silsilah, dan riwayat leluhur Sukapura dari generasi ke generasi.',
    },
];

function nextSlide() {
    activeSlide.value = (activeSlide.value + 1) % slides.length;
}

function prevSlide() {
    activeSlide.value = (activeSlide.value - 1 + slides.length) % slides.length;
}

function submit() {
    form.post(route('kepala-keluarga.register.store'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
}
</script>

<template>
    <Head title="Registrasi Kepala Keluarga - KWS (1920)" />

    <!-- Full Viewport Canvas in Warm Creamy Neutral Tone #F6F3EE (Matching Reference) -->
    <div
        class="min-h-screen bg-[#F6F3EE] p-3 text-zinc-900 transition-colors duration-500 selection:bg-[#B57A27] selection:text-white dark:bg-zinc-950 dark:text-zinc-100 sm:p-6 lg:flex lg:items-center lg:justify-center"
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
        <!-- The Floating Rounded Card Frame (Exact Copy of Reference in Image) -->
        <div
            class="relative mx-auto w-full max-w-5xl overflow-hidden rounded-[2.25rem] border border-[#E8E2D6] bg-white shadow-[0_20px_60px_-15px_rgba(0,0,0,0.07)] transition-all dark:border-zinc-800 dark:bg-zinc-900/95 dark:shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85)] sm:rounded-[2.75rem]"
        >
            <!-- TOP BAR (Inside the rounded card as pictured in mockup) -->
            <div
                class="flex items-center justify-between border-b border-[#F0EBE0] px-5 py-4 dark:border-zinc-800/80 sm:px-8 sm:py-5"
            >
                <!-- Top-Left [X] Close / Return Button -->
                <Link
                    href="/"
                    class="shadow-2xs group flex h-9 w-9 items-center justify-center rounded-xl border border-zinc-200 bg-[#F9F7F2] text-zinc-700 transition-all hover:bg-zinc-200 hover:text-black dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 dark:hover:text-white"
                    title="Kembali ke Beranda"
                >
                    <X
                        class="h-4 w-4 transition-transform group-hover:scale-110"
                    />
                </Link>

                <!-- Top-Right Actions (Sign in + Action Button) -->
                <div
                    class="flex items-center gap-3 text-xs font-semibold sm:gap-4"
                >
                    <Link
                        :href="route('login')"
                        class="text-zinc-600 transition hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white"
                    >
                        Sign in
                    </Link>

                    <Link
                        href="/"
                        class="shadow-2xs rounded-xl bg-[#373A3C] px-3.5 py-1.5 text-xs font-bold text-white transition hover:bg-zinc-900 active:scale-95 dark:bg-zinc-800 dark:hover:bg-zinc-700"
                    >
                        Beranda Silsilah
                    </Link>
                </div>
            </div>

            <!-- MAIN SPLIT CONTENT: Left Form + Right Illustration -->
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- ========================================================== -->
                <!-- LEFT COLUMN: Registration Form (Clean Line Architecture)   -->
                <!-- ========================================================== -->
                <div class="p-6 sm:p-10 lg:col-span-7 lg:p-12">
                    <div class="mb-6 sm:mb-8">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#B57A27]/10 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-[#A36B24] dark:bg-[#F5B800]/20 dark:text-[#F5B800]"
                            >
                                <MapPin class="h-3 w-3" />
                                <span>Peran: Kepala Keluarga Sukapura</span>
                            </span>
                        </div>
                        <h1
                            class="mt-3 text-2xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-3xl"
                        >
                            Create An Account
                        </h1>
                        <p
                            class="mt-1.5 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400 sm:text-sm"
                        >
                            Daftarkan akun Anda sebagai perwakilan kepala
                            keluarga dalam silsilah wargi Sukapura.
                        </p>
                    </div>

                    <form
                        class="space-y-4 sm:space-y-5"
                        @submit.prevent="submit"
                    >
                        <!-- FULL NAME FIELD -->
                        <div>
                            <label
                                for="name"
                                class="block text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                FULL NAME
                            </label>
                            <div class="relative mt-1">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1 text-zinc-400"
                                >
                                    <UserIcon class="h-4 w-4" />
                                </div>
                                <input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Enter your name"
                                    class="w-full border-0 border-b-2 border-zinc-200 bg-transparent py-2.5 pl-8 pr-3 text-sm font-medium text-zinc-900 placeholder:text-zinc-400 focus:border-[#B57A27] focus:ring-0 dark:border-zinc-700 dark:text-white dark:placeholder:text-zinc-500 dark:focus:border-[#F5B800]"
                                />
                            </div>
                            <InputError
                                class="mt-1.5"
                                :message="form.errors.name"
                            />
                        </div>

                        <!-- EMAIL FIELD -->
                        <div>
                            <label
                                for="email"
                                class="block text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                EMAIL
                            </label>
                            <div class="relative mt-1">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1 text-zinc-400"
                                >
                                    <Mail class="h-4 w-4" />
                                </div>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autocomplete="email"
                                    placeholder="Enter your email"
                                    class="w-full border-0 border-b-2 border-zinc-200 bg-transparent py-2.5 pl-8 pr-3 text-sm font-medium text-zinc-900 placeholder:text-zinc-400 focus:border-[#B57A27] focus:ring-0 dark:border-zinc-700 dark:text-white dark:placeholder:text-zinc-500 dark:focus:border-[#F5B800]"
                                />
                            </div>
                            <InputError
                                class="mt-1.5"
                                :message="form.errors.email"
                            />
                        </div>

                        <!-- DOMISILI / PUSAT PAGUYUBAN FIELD -->
                        <div>
                            <label
                                for="family_branch"
                                class="block text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                DOMISILI / PUSAT PAGUYUBAN
                            </label>
                            <div class="relative mt-1">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1 text-zinc-400"
                                >
                                    <MapPin class="h-4 w-4" />
                                </div>
                                <input
                                    id="family_branch"
                                    v-model="form.family_branch"
                                    type="text"
                                    required
                                    placeholder="Contoh: Sukapura, Tasikmalaya"
                                    class="w-full border-0 border-b-2 border-zinc-200 bg-transparent py-2.5 pl-8 pr-3 text-sm font-medium text-zinc-900 placeholder:text-zinc-400 focus:border-[#B57A27] focus:ring-0 dark:border-zinc-700 dark:text-white dark:placeholder:text-zinc-500 dark:focus:border-[#F5B800]"
                                />
                            </div>
                            <span
                                class="mt-1 block text-[11px] text-zinc-500 dark:text-zinc-400"
                            >
                                Paguyuban KWS berpusat tunggal di Sukapura,
                                Tasikmalaya.
                            </span>
                            <InputError
                                class="mt-1.5"
                                :message="form.errors.family_branch"
                            />
                        </div>

                        <!-- PHONE NUMBER FIELD -->
                        <div>
                            <label
                                for="phone"
                                class="block text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                            >
                                NOMOR WHATSAPP / KONTAK
                            </label>
                            <div class="relative mt-1">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1 text-zinc-400"
                                >
                                    <Phone class="h-4 w-4" />
                                </div>
                                <input
                                    id="phone"
                                    v-model="form.phone"
                                    type="tel"
                                    required
                                    placeholder="Contoh: 08123456789"
                                    class="w-full border-0 border-b-2 border-zinc-200 bg-transparent py-2.5 pl-8 pr-3 text-sm font-medium text-zinc-900 placeholder:text-zinc-400 focus:border-[#B57A27] focus:ring-0 dark:border-zinc-700 dark:text-white dark:placeholder:text-zinc-500 dark:focus:border-[#F5B800]"
                                />
                            </div>
                            <InputError
                                class="mt-1.5"
                                :message="form.errors.phone"
                            />
                        </div>

                        <!-- PASSWORD FIELD (Grid on Tablet+) -->
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label
                                    for="password"
                                    class="block text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                >
                                    PASSWORD
                                </label>
                                <div class="relative mt-1">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1 text-zinc-400"
                                    >
                                        <Lock class="h-4 w-4" />
                                    </div>
                                    <input
                                        id="password"
                                        v-model="form.password"
                                        :type="
                                            showPassword ? 'text' : 'password'
                                        "
                                        required
                                        autocomplete="new-password"
                                        placeholder="Minimal 8 karakter"
                                        class="w-full border-0 border-b-2 border-zinc-200 bg-transparent py-2.5 pl-8 pr-9 text-sm font-medium text-zinc-900 placeholder:text-zinc-400 focus:border-[#B57A27] focus:ring-0 dark:border-zinc-700 dark:text-white dark:placeholder:text-zinc-500 dark:focus:border-[#F5B800]"
                                    />
                                    <button
                                        type="button"
                                        class="absolute inset-y-0 right-0 flex items-center pr-1 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200"
                                        @click="showPassword = !showPassword"
                                    >
                                        <EyeOff
                                            v-if="showPassword"
                                            class="h-4 w-4"
                                        />
                                        <Eye v-else class="h-4 w-4" />
                                    </button>
                                </div>
                                <InputError
                                    class="mt-1.5"
                                    :message="form.errors.password"
                                />
                            </div>

                            <div>
                                <label
                                    for="password_confirmation"
                                    class="block text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300"
                                >
                                    CONFIRM PASSWORD
                                </label>
                                <div class="relative mt-1">
                                    <div
                                        class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-1 text-zinc-400"
                                    >
                                        <Lock class="h-4 w-4" />
                                    </div>
                                    <input
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        :type="
                                            showConfirmPassword
                                                ? 'text'
                                                : 'password'
                                        "
                                        required
                                        autocomplete="new-password"
                                        placeholder="Ulangi kata sandi"
                                        class="w-full border-0 border-b-2 border-zinc-200 bg-transparent py-2.5 pl-8 pr-9 text-sm font-medium text-zinc-900 placeholder:text-zinc-400 focus:border-[#B57A27] focus:ring-0 dark:border-zinc-700 dark:text-white dark:placeholder:text-zinc-500 dark:focus:border-[#F5B800]"
                                    />
                                    <button
                                        type="button"
                                        class="absolute inset-y-0 right-0 flex items-center pr-1 text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200"
                                        @click="
                                            showConfirmPassword =
                                                !showConfirmPassword
                                        "
                                    >
                                        <EyeOff
                                            v-if="showConfirmPassword"
                                            class="h-4 w-4"
                                        />
                                        <Eye v-else class="h-4 w-4" />
                                    </button>
                                </div>
                                <InputError
                                    class="mt-1.5"
                                    :message="form.errors.password_confirmation"
                                />
                            </div>
                        </div>

                        <!-- TERMS CHECKBOX (Matching reference design) -->
                        <div class="pt-1">
                            <label
                                class="flex cursor-pointer items-start gap-2.5 text-xs text-zinc-600 dark:text-zinc-400"
                            >
                                <input
                                    v-model="form.terms"
                                    type="checkbox"
                                    required
                                    class="mt-0.5 h-4 w-4 rounded border-zinc-300 text-[#B57A27] focus:ring-[#B57A27] dark:border-zinc-700 dark:bg-zinc-800"
                                />
                                <span>
                                    I've read and accepted the
                                    <Link
                                        href="/faq"
                                        class="font-bold text-[#A36B24] underline hover:text-[#8b5517] dark:text-[#F5B800]"
                                    >
                                        Terms and Conditions
                                    </Link>
                                    KWS.
                                </span>
                            </label>
                            <InputError
                                class="mt-1"
                                :message="form.errors.terms"
                            />
                        </div>

                        <!-- CREATE BUTTON (Warm Brown/Gold Pill as in Reference Image) -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="active:scale-98 flex w-full items-center justify-center rounded-2xl bg-[#9E641B] py-3.5 text-sm font-bold text-white shadow-lg shadow-[#9E641B]/25 transition hover:bg-[#855113] disabled:opacity-50 dark:bg-[#B57A27] dark:hover:bg-[#9E641B]"
                            >
                                <span v-if="form.processing"
                                    >Memproses Pendaftaran...</span
                                >
                                <span v-else>Create Account</span>
                            </button>
                        </div>

                        <!-- Bottom Link to Login -->
                        <div
                            class="pt-2 text-center text-xs text-zinc-500 dark:text-zinc-400"
                        >
                            Sudah memiliki akun pengurus?
                            <Link
                                :href="route('login')"
                                class="font-bold text-[#9E641B] hover:underline dark:text-[#F5B800]"
                            >
                                Masuk ke akun Anda
                            </Link>
                        </div>
                    </form>
                </div>

                <!-- ========================================================== -->
                <!-- RIGHT COLUMN: Elegant Device & Character Artwork + Slider  -->
                <!-- ========================================================== -->
                <div
                    class="relative hidden flex-col justify-between border-l border-[#F0EBE0] bg-[#FAF8F5] p-8 dark:border-zinc-800/80 dark:bg-zinc-950/50 lg:col-span-5 lg:flex lg:p-12"
                >
                    <!-- Background Soft Leaves Accent Vector (Matching Reference Image) -->
                    <svg
                        class="pointer-events-none absolute bottom-36 left-4 h-36 w-28 text-[#DBCBB5] opacity-45 dark:text-zinc-800"
                        viewBox="0 0 100 130"
                        fill="currentColor"
                    >
                        <path
                            d="M20 120 C 15 80, 5 40, 45 10 C 65 40, 55 90, 20 120 Z"
                        />
                        <path
                            d="M35 120 C 40 85, 60 50, 95 30 C 85 70, 65 100, 35 120 Z"
                            opacity="0.8"
                        />
                    </svg>

                    <!-- ILLUSTRATION: Smartphone Device with Stand-By Character -->
                    <div
                        class="relative my-auto flex items-center justify-center"
                    >
                        <div class="relative flex items-end justify-center">
                            <!-- 3D Smartphone Device Graphic (Cream/Beige Chassis with Floating Controls) -->
                            <div
                                class="relative z-10 h-[320px] w-[180px] rounded-[2.25rem] border-4 border-[#EADFCF] bg-white p-3 shadow-xl dark:border-zinc-700 dark:bg-zinc-900"
                            >
                                <!-- Smartphone Speaker Notch & Camera -->
                                <div
                                    class="mx-auto mb-3 h-1 w-10 rounded-full bg-zinc-200 dark:bg-zinc-700"
                                />

                                <!-- Display UI Screen Elements (Matching Mockup in Image) -->
                                <div class="space-y-3 pt-2">
                                    <!-- Card with Two Dots -->
                                    <div
                                        class="flex items-center justify-center gap-2 rounded-2xl border border-[#F0EAE1] bg-[#FAF8F5] p-4 dark:border-zinc-800 dark:bg-zinc-800/60"
                                    >
                                        <span
                                            class="h-3.5 w-3.5 rounded-full bg-[#E5D7C3] dark:bg-zinc-700"
                                        />
                                        <span
                                            class="h-4 w-4 rounded-full bg-[#A36B24] dark:bg-[#F5B800]"
                                        />
                                    </div>

                                    <!-- Horizontal Lines & Dots UI -->
                                    <div class="space-y-2 px-1 pt-3">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="h-2 w-2 rounded-full bg-[#A36B24]"
                                            />
                                            <div
                                                class="h-1.5 w-20 rounded-full bg-zinc-200 dark:bg-zinc-700"
                                            />
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="h-2 w-2 rounded-full bg-[#C89551]"
                                            />
                                            <div
                                                class="h-1.5 w-16 rounded-full bg-zinc-200 dark:bg-zinc-700"
                                            />
                                        </div>
                                    </div>

                                    <!-- Bottom Mini CTA Pill on Screen -->
                                    <div class="pt-4">
                                        <div
                                            class="shadow-xs ml-auto h-5 w-12 rounded-lg bg-[#A36B24]"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Modern Character Standing next to Smartphone (Warm Palette) -->
                            <svg
                                class="relative z-20 -ml-4 h-[210px] w-[95px] drop-shadow-sm"
                                viewBox="0 0 100 220"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <!-- Head & Dark Hair -->
                                <circle cx="50" cy="28" r="14" fill="#FADBC8" />
                                <path
                                    d="M38 24 C 38 12, 62 12, 62 24 C 64 26, 60 30, 56 28 C 50 32, 42 30, 38 24 Z"
                                    fill="#1E1E24"
                                />

                                <!-- Torso with Warm Brownish Shirt (Matching Image) -->
                                <path
                                    d="M35 44 L 65 44 L 62 108 L 38 108 Z"
                                    fill="#B37326"
                                />

                                <!-- Left Arm gestured towards the phone -->
                                <path
                                    d="M36 50 L 15 72 L 8 68"
                                    stroke="#FADBC8"
                                    stroke-width="7"
                                    stroke-linecap="round"
                                />
                                <path
                                    d="M36 50 L 26 62"
                                    stroke="#B37326"
                                    stroke-width="8"
                                    stroke-linecap="round"
                                />

                                <!-- Right Arm relaxed by side -->
                                <path
                                    d="M64 50 L 72 82"
                                    stroke="#B37326"
                                    stroke-width="7"
                                    stroke-linecap="round"
                                />
                                <circle cx="73" cy="88" r="4" fill="#FADBC8" />

                                <!-- Dark Trousers / Pants -->
                                <path
                                    d="M38 108 L 48 185 L 50 185 L 62 108"
                                    fill="#2B2D42"
                                />
                                <path
                                    d="M49 125 L 50 185"
                                    stroke="#1F202E"
                                    stroke-width="2"
                                />

                                <!-- White / Cream Sneakers -->
                                <ellipse
                                    cx="45"
                                    cy="190"
                                    rx="9"
                                    ry="4"
                                    fill="#FFFFFF"
                                    stroke="#2B2D42"
                                    stroke-width="1.5"
                                />
                                <ellipse
                                    cx="58"
                                    cy="190"
                                    rx="9"
                                    ry="4"
                                    fill="#FFFFFF"
                                    stroke="#2B2D42"
                                    stroke-width="1.5"
                                />
                            </svg>
                        </div>
                    </div>

                    <!-- SLIDER / CAROUSEL BOTTOM PANEL (Exact copy of reference) -->
                    <div class="mt-8 text-center">
                        <h2
                            class="text-xs font-black uppercase tracking-widest text-zinc-900 dark:text-white"
                        >
                            {{ slides[activeSlide].title }}
                        </h2>
                        <p
                            class="mx-auto mt-2 max-w-xs text-xs leading-relaxed text-zinc-500 dark:text-zinc-400"
                        >
                            {{ slides[activeSlide].description }}
                        </p>

                        <!-- Carousel Controls: (<) Left Arrow, Pagination Dots, (>) Right Arrow -->
                        <div
                            class="mt-5 flex items-center justify-center gap-4"
                        >
                            <button
                                type="button"
                                class="flex h-7 w-7 items-center justify-center rounded-full border border-[#B37326] text-[#B37326] transition hover:bg-[#B37326] hover:text-white active:scale-90"
                                @click="prevSlide"
                                aria-label="Slide sebelumnya"
                            >
                                <ChevronLeft class="h-4 w-4" />
                            </button>

                            <div class="flex items-center gap-1.5">
                                <button
                                    v-for="(s, idx) in slides"
                                    :key="idx"
                                    type="button"
                                    class="h-2 rounded-full transition-all duration-300"
                                    :class="
                                        activeSlide === idx
                                            ? 'w-5 bg-[#B37326]'
                                            : 'w-2 border border-[#B37326]/60 bg-transparent'
                                    "
                                    @click="activeSlide = idx"
                                    :aria-label="`Pindah ke slide ${idx + 1}`"
                                />
                            </div>

                            <button
                                type="button"
                                class="flex h-7 w-7 items-center justify-center rounded-full border border-[#B37326] text-[#B37326] transition hover:bg-[#B37326] hover:text-white active:scale-90"
                                @click="nextSlide"
                                aria-label="Slide berikutnya"
                            >
                                <ChevronRight class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
