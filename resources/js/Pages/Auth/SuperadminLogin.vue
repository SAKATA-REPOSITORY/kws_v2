<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    AlertCircle,
    ArrowLeft,
    CheckCircle2,
    Eye,
    EyeOff,
    Lock,
    Mail,
    Shield,
    TreeDeciduous,
    Users,
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    status?: string;
    defaultCredentials?: {
        email: string;
        password: string;
    };
}>();

const showPassword = ref(false);
const showDemoAlert = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: true,
});

function fillDemoCredentials() {
    if (props.defaultCredentials) {
        form.email = props.defaultCredentials.email;
        form.password = props.defaultCredentials.password;
        showDemoAlert.value = true;
        setTimeout(() => {
            showDemoAlert.value = false;
        }, 4000);
    }
}

function submit() {
    form.post(route('superadmin.login.store'), {
        onFinish: () => {
            form.reset('password');
        },
    });
}
</script>

<template>
    <Head title="Login Superadmin - Kumpulan Wargi Sukapura (1920)" />

    <!-- Main Viewport Canvas (Warm Creamy Tone #F6F3ED matching reference / Dark Neutral Black #09090b) -->
    <div
        class="relative flex min-h-screen flex-col justify-between overflow-x-hidden bg-[#F6F3ED] text-zinc-900 antialiased transition-colors duration-500 selection:bg-[#F5B800] selection:text-[#1B4D20] dark:bg-zinc-950 dark:text-zinc-100"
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
        <!-- ========================================== -->
        <!-- TOP HEADER NAVBAR (Matching reference)     -->
        <!-- ========================================== -->
        <header
            class="relative z-20 mx-auto w-full max-w-7xl px-5 pt-6 sm:px-8 sm:pt-8"
        >
            <div class="flex items-center justify-between">
                <!-- Brand on Left (Logo KWS + Name) -->
                <Link
                    href="/"
                    class="hover:scale-102 group flex items-center gap-3 transition-transform"
                >
                    <div
                        class="relative flex h-10 w-10 items-center justify-center"
                    >
                        <img
                            src="/images/logo-kws.png?v=3"
                            alt="Logo KWS (1920)"
                            class="drop-shadow-xs h-full w-full object-contain"
                        />
                    </div>
                    <div class="flex flex-col">
                        <span
                            class="text-xl font-black leading-none tracking-tight text-zinc-900 dark:text-white"
                        >
                            KWS
                        </span>
                        <span
                            class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-zinc-900 dark:text-zinc-100"
                        >
                            Superadmin
                        </span>
                    </div>
                </Link>

                <!-- Right Action Navigation (Sign up / Request Demo equivalent) -->
                <div
                    class="flex items-center gap-3 text-xs font-semibold sm:gap-4"
                >
                    <Link
                        href="/"
                        class="hidden items-center gap-1.5 text-zinc-600 transition hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white sm:inline-flex"
                    >
                        <ArrowLeft class="h-3.5 w-3.5" />
                        <span>Beranda Silsilah</span>
                    </Link>

                    <Link
                        href="/faq"
                        class="shadow-xs rounded-xl bg-[#F5B800] px-4 py-2 font-bold text-zinc-950 transition hover:bg-[#e5ad00] active:scale-95"
                    >
                        Bantuan Akses
                    </Link>
                </div>
            </div>
        </header>

        <!-- ============================================================== -->
        <!-- CENTER STAGE: Artistic Illustrations + Floating Login Card    -->
        <!-- ============================================================== -->
        <div
            class="relative z-10 my-auto flex w-full items-center justify-center px-4 py-8 sm:px-6 lg:py-12"
        >
            <!-- ---------------------------------------------------------- -->
            <!-- LEFT ILLUSTRATION: 3D Shapes, Terrazzo Cylinder, Nodes     -->
            <!-- ---------------------------------------------------------- -->
            <div
                class="pointer-events-none absolute right-[calc(50%+230px)] top-1/2 hidden -translate-y-1/2 select-none lg:block lg:origin-right lg:scale-[0.88] xl:scale-100"
                aria-hidden="true"
            >
                <div class="relative h-[480px] w-[300px]">
                    <!-- Delicate Squiggle Line (Doodle vector) -->
                    <svg
                        class="absolute left-2 top-36 h-28 w-24 text-zinc-300/80 dark:text-zinc-700/60"
                        viewBox="0 0 100 120"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.75"
                        stroke-linecap="round"
                    >
                        <path
                            d="M10 20 C 40 10, 60 70, 20 80 C -10 90, 50 110, 80 95"
                        />
                    </svg>

                    <!-- Floating Node Icons on Left (Social / Feature Badges) -->
                    <div
                        class="absolute right-14 top-6 flex flex-col items-center gap-3.5"
                    >
                        <!-- Node 1: Shield Square -->
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl border border-zinc-200 bg-white/90 shadow-sm backdrop-blur transition hover:scale-110 dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <Shield
                                class="h-5 w-5 text-[#1B4D20] dark:text-[#F5B800]"
                            />
                        </div>

                        <!-- Connector dash line -->
                        <div
                            class="h-6 w-px border-l border-dashed border-zinc-300 dark:border-zinc-700"
                        />

                        <!-- Node 2: Tree Diamond -->
                        <div
                            class="flex h-12 w-12 rotate-45 items-center justify-center rounded-xl border border-zinc-200 bg-white shadow-sm transition hover:scale-110 dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <TreeDeciduous
                                class="h-5 w-5 -rotate-45 text-[#1B4D20] dark:text-emerald-400"
                            />
                        </div>

                        <!-- Connector dash line -->
                        <div
                            class="h-6 w-px border-l border-dashed border-zinc-300 dark:border-zinc-700"
                        />

                        <!-- Node 3: Users Circle -->
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-full border border-zinc-200 bg-white shadow-sm transition hover:scale-110 dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <Users
                                class="h-5 w-5 text-amber-600 dark:text-amber-400"
                            />
                        </div>
                    </div>

                    <!-- Modern 3D Terrazzo Pattern Cylinder (Bottom-Left) -->
                    <div class="absolute bottom-6 right-24">
                        <div
                            class="relative h-44 w-28 overflow-hidden rounded-3xl border-2 border-zinc-800 bg-[#F5B800] shadow-[0_12px_30px_rgba(245,184,0,0.25)] dark:border-zinc-700"
                        >
                            <!-- Playful Terrazzo / Confetti Geometric Dots inside Cylinder -->
                            <svg
                                class="h-full w-full opacity-85"
                                viewBox="0 0 112 176"
                                fill="currentColor"
                            >
                                <circle cx="24" cy="30" r="3" fill="#18181b" />
                                <rect
                                    x="65"
                                    y="24"
                                    width="7"
                                    height="7"
                                    rx="2"
                                    fill="#18181b"
                                />
                                <polygon
                                    points="35,65 42,52 49,65"
                                    fill="#18181b"
                                />
                                <circle cx="80" cy="75" r="4" fill="#18181b" />
                                <rect
                                    x="20"
                                    y="100"
                                    width="8"
                                    height="5"
                                    rx="1.5"
                                    transform="rotate(25 20 100)"
                                    fill="#18181b"
                                />
                                <circle
                                    cx="60"
                                    cy="118"
                                    r="3.5"
                                    fill="#18181b"
                                />
                                <polygon
                                    points="80,145 88,132 96,145"
                                    fill="#18181b"
                                />
                                <circle cx="28" cy="150" r="3" fill="#18181b" />
                            </svg>
                        </div>
                    </div>

                    <!-- 3D Shaded Sphere (Beside the cylinder, close to card) -->
                    <div
                        class="absolute bottom-6 right-2 h-20 w-20 rounded-full border-2 border-zinc-800 bg-gradient-to-tr from-zinc-300 via-zinc-100 to-white shadow-lg dark:border-zinc-700 dark:from-zinc-800 dark:via-zinc-700 dark:to-zinc-600"
                    >
                        <!-- Sphere inner 3D highlight -->
                        <div
                            class="blur-xs absolute right-3 top-3 h-4 w-4 rounded-full bg-white/70"
                        />
                    </div>

                    <!-- Bottom Floor Ground Line -->
                    <div
                        class="absolute -bottom-2 -left-6 right-0 h-px bg-zinc-300/80 dark:bg-zinc-800"
                    />
                </div>
            </div>

            <!-- ---------------------------------------------------------- -->
            <!-- CENTER CARD: The Elegant Floating Login Box (As Reference) -->
            <!-- ---------------------------------------------------------- -->
            <main class="relative z-10 w-full max-w-[440px]">
                <div
                    class="overflow-hidden rounded-[2.25rem] border border-zinc-200/80 bg-white p-7 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.06)] transition-all dark:border-zinc-800 dark:bg-zinc-900/95 dark:shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85)] sm:p-10"
                >
                    <!-- Header Title & Subtitle (Exact layout of reference) -->
                    <div class="text-center">
                        <h1
                            class="text-2xl font-black tracking-tight text-zinc-900 dark:text-white sm:text-3xl"
                        >
                            Login
                        </h1>
                        <p
                            class="mt-2 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400 sm:text-sm"
                        >
                            Hey, Enter your details to sign in to your account
                        </p>
                    </div>

                    <!-- Session Status Alert -->
                    <div
                        v-if="status"
                        class="mt-5 flex items-center gap-2 rounded-xl border border-emerald-300 bg-emerald-50 px-3 py-2.5 text-xs font-semibold text-emerald-800 dark:border-emerald-700/50 dark:bg-emerald-950/40 dark:text-emerald-200"
                    >
                        <CheckCircle2
                            class="h-4 w-4 flex-shrink-0 text-emerald-600 dark:text-emerald-400"
                        />
                        <span>{{ status }}</span>
                    </div>

                    <!-- Validation Error Summary -->
                    <div
                        v-if="form.errors.email || form.errors.password"
                        class="mt-5 flex items-start gap-2 rounded-xl border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-200"
                    >
                        <AlertCircle
                            class="mt-0.5 h-4 w-4 flex-shrink-0 text-rose-600 dark:text-rose-400"
                        />
                        <div class="space-y-0.5">
                            <div v-if="form.errors.email">
                                {{ form.errors.email }}
                            </div>
                            <div v-if="form.errors.password">
                                {{ form.errors.password }}
                            </div>
                        </div>
                    </div>

                    <!-- Login Form (Clean inputs matching reference, NO social buttons) -->
                    <form class="mt-6 space-y-4" @submit.prevent="submit">
                        <!-- Email Input Field -->
                        <div>
                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                >
                                    <Mail class="h-4 w-4" />
                                </div>
                                <input
                                    id="superadmin-email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Enter your email here"
                                    class="w-full rounded-xl border border-zinc-200 bg-zinc-50/50 py-3 pl-10 pr-4 text-xs text-zinc-900 placeholder-zinc-400 transition-colors focus:border-[#F5B800] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/25 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-white dark:placeholder-zinc-500 dark:focus:border-[#F5B800] sm:text-sm"
                                    :class="{
                                        'border-rose-500': form.errors.email,
                                    }"
                                />
                            </div>
                        </div>

                        <!-- Password Input Field (with Show/Hide Eye Toggle) -->
                        <div>
                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-zinc-400"
                                >
                                    <Lock class="h-4 w-4" />
                                </div>
                                <input
                                    id="superadmin-password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password here"
                                    class="w-full rounded-xl border border-zinc-200 bg-zinc-50/50 py-3 pl-10 pr-10 text-xs text-zinc-900 placeholder-zinc-400 transition-colors focus:border-[#F5B800] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/25 dark:border-zinc-700 dark:bg-zinc-800/80 dark:text-white dark:placeholder-zinc-500 dark:focus:border-[#F5B800] sm:text-sm"
                                    :class="{
                                        'border-rose-500': form.errors.password,
                                    }"
                                />
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-zinc-400 transition hover:text-zinc-600 dark:hover:text-zinc-200"
                                    :aria-label="
                                        showPassword
                                            ? 'Sembunyikan kata sandi'
                                            : 'Tampilkan kata sandi'
                                    "
                                    @click="showPassword = !showPassword"
                                >
                                    <EyeOff
                                        v-if="showPassword"
                                        class="h-4 w-4"
                                    />
                                    <Eye v-else class="h-4 w-4" />
                                </button>
                            </div>
                        </div>

                        <!-- Having trouble signing in? Helper Link -->
                        <div
                            class="flex items-center justify-center pt-1 text-center"
                        >
                            <button
                                type="button"
                                class="text-xs font-medium text-zinc-600 transition hover:text-zinc-900 hover:underline dark:text-zinc-400 dark:hover:text-white"
                                @click="fillDemoCredentials"
                            >
                                Having trouble signing in?
                                <span
                                    class="font-bold text-amber-700 dark:text-[#F5B800]"
                                    >(Isi Akun Demo)</span
                                >
                            </button>
                        </div>

                        <!-- Demo Fill Toast Feedback -->
                        <div
                            v-if="showDemoAlert"
                            class="rounded-lg bg-emerald-50 px-3 py-1.5 text-center text-[11px] font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400"
                        >
                            ✓ Kredensial default superadmin@kws.id telah diisi!
                        </div>

                        <!-- Big Warm Yellow Login Button (As in reference) -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="shadow-xs group relative flex w-full items-center justify-center rounded-xl bg-[#F5B800] py-3.5 text-sm font-bold text-zinc-950 transition-all duration-200 hover:bg-[#e5ad00] hover:shadow-md active:scale-[0.99] disabled:opacity-50"
                            >
                                <span
                                    v-if="form.processing"
                                    class="flex items-center gap-2"
                                >
                                    <svg
                                        class="h-4 w-4 animate-spin"
                                        viewBox="0 0 24 24"
                                    >
                                        <circle
                                            class="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="4"
                                            fill="none"
                                        />
                                        <path
                                            class="opacity-75"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 018-8v8H4z"
                                        />
                                    </svg>
                                    <span>Memverifikasi...</span>
                                </span>
                                <span v-else>Login</span>
                            </button>
                        </div>

                        <!-- Single Sign On & Security Subtitle -->
                        <div class="pt-4 text-center">
                            <div
                                class="text-xs font-bold text-zinc-800 dark:text-zinc-200"
                            >
                                Single Sign On
                            </div>
                            <div
                                class="mt-1 text-[11px] text-zinc-400 dark:text-zinc-500"
                            >
                                Portal Otoritas Resmi • Kumpulan Wargi Sukapura
                                (1920)
                            </div>
                        </div>
                    </form>
                </div>
            </main>

            <!-- ---------------------------------------------------------- -->
            <!-- RIGHT ILLUSTRATION: Character with Laptop on Cube Block   -->
            <!-- ---------------------------------------------------------- -->
            <div
                class="pointer-events-none absolute left-[calc(50%+230px)] top-1/2 hidden -translate-y-1/2 select-none lg:block lg:origin-left lg:scale-[0.88] xl:scale-100"
                aria-hidden="true"
            >
                <div class="relative h-[480px] w-[320px]">
                    <!-- Floating Wireframe UI Card above Character -->
                    <div
                        class="absolute left-6 top-4 rounded-2xl border border-zinc-200 bg-white/90 p-3 shadow-sm backdrop-blur dark:border-zinc-800 dark:bg-zinc-900"
                    >
                        <div class="flex items-center gap-2">
                            <span
                                class="h-2 w-2 rounded-full bg-[#1B4D20] dark:bg-[#F5B800]"
                            />
                            <div
                                class="h-2 w-16 rounded-full bg-zinc-200 dark:bg-zinc-700"
                            />
                        </div>
                        <div
                            class="mt-2 h-1.5 w-24 rounded-full bg-zinc-100 dark:bg-zinc-800"
                        />
                    </div>

                    <!-- Decorative Hand-Drawn Curly Squiggle (Right of character) -->
                    <svg
                        class="absolute right-4 top-16 h-16 w-20 text-zinc-300/80 dark:text-zinc-700/60"
                        viewBox="0 0 100 60"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.75"
                        stroke-linecap="round"
                    >
                        <path
                            d="M5 25 C 25 5, 45 45, 65 25 C 80 10, 95 30, 95 20"
                        />
                    </svg>

                    <!-- Vector Illustration of Modern Character Working on Laptop on 3D Block -->
                    <svg
                        class="absolute bottom-6 left-2 h-[380px] w-[290px] drop-shadow-sm"
                        viewBox="0 0 320 400"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <!-- 3D Pedestal Cube Block -->
                        <g id="pedestal-cube">
                            <!-- Front face -->
                            <rect
                                x="140"
                                y="260"
                                width="90"
                                height="110"
                                rx="10"
                                class="fill-white stroke-zinc-800 dark:fill-zinc-900 dark:stroke-zinc-600"
                                stroke-width="2.5"
                            />
                            <!-- Small terrazzo cylinder behind cube -->
                            <rect
                                x="245"
                                y="300"
                                width="45"
                                height="70"
                                rx="12"
                                fill="#F5B800"
                                stroke="#18181b"
                                stroke-width="2"
                            />
                            <circle cx="260" cy="320" r="2.5" fill="#18181b" />
                            <circle cx="275" cy="335" r="2" fill="#18181b" />
                            <rect
                                x="255"
                                y="345"
                                width="5"
                                height="5"
                                rx="1"
                                fill="#18181b"
                            />
                        </g>

                        <!-- Character Sitting on the Block with Laptop -->
                        <g id="character-person">
                            <!-- Legs & Sneakers -->
                            <!-- Back leg -->
                            <path
                                d="M165 240 L165 315 L145 315"
                                stroke="#18181b"
                                stroke-width="12"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="stroke-white dark:stroke-zinc-200"
                            />
                            <path
                                d="M165 240 L165 315 L145 315"
                                stroke="#18181b"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <!-- Front leg dangling down -->
                            <path
                                d="M185 240 L185 305 L205 320"
                                stroke="#18181b"
                                stroke-width="14"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="stroke-white dark:stroke-zinc-200"
                            />
                            <path
                                d="M185 240 L185 305 L205 320"
                                stroke="#18181b"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <!-- Sneaker Shoes (Black & White sleek sneakers) -->
                            <ellipse
                                cx="140"
                                cy="318"
                                rx="14"
                                ry="7"
                                fill="#18181b"
                            />
                            <ellipse
                                cx="212"
                                cy="324"
                                rx="15"
                                ry="8"
                                fill="#18181b"
                            />

                            <!-- Torso & Patterned Top -->
                            <path
                                d="M175 160 C160 170 155 210 160 245 L200 245 C205 210 200 170 185 160 Z"
                                fill="#18181b"
                                stroke="#18181b"
                                stroke-width="2"
                            />
                            <!-- Playful Confetti/Speckles on shirt -->
                            <circle cx="170" cy="190" r="1.5" fill="#ffffff" />
                            <circle cx="185" cy="180" r="1.5" fill="#ffffff" />
                            <circle cx="175" cy="210" r="1.5" fill="#ffffff" />
                            <circle cx="190" cy="225" r="1.5" fill="#ffffff" />

                            <!-- Arms reaching forward to laptop -->
                            <path
                                d="M170 175 C145 190 125 200 115 205"
                                stroke="#18181b"
                                stroke-width="7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                fill="none"
                            />
                            <path
                                d="M175 185 C150 200 135 208 120 210"
                                stroke="#18181b"
                                stroke-width="7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                fill="none"
                            />

                            <!-- Hands -->
                            <circle
                                cx="112"
                                cy="205"
                                r="4.5"
                                fill="#fcd34d"
                                stroke="#18181b"
                                stroke-width="1.5"
                            />
                            <circle
                                cx="118"
                                cy="210"
                                r="4.5"
                                fill="#fcd34d"
                                stroke="#18181b"
                                stroke-width="1.5"
                            />

                            <!-- Modern Laptop (Warm Golden accent) -->
                            <!-- Screen base -->
                            <line
                                x1="90"
                                y1="218"
                                x2="140"
                                y2="218"
                                stroke="#18181b"
                                stroke-width="3.5"
                                stroke-linecap="round"
                            />
                            <!-- Screen display angled back -->
                            <polygon
                                points="95,216 112,175 142,175 125,216"
                                fill="#F5B800"
                                stroke="#18181b"
                                stroke-width="2"
                            />

                            <!-- Head & Neck -->
                            <path
                                d="M175 150 L175 162"
                                stroke="#18181b"
                                stroke-width="6"
                                stroke-linecap="round"
                            />
                            <circle
                                cx="175"
                                cy="140"
                                r="14"
                                fill="#fcd34d"
                                stroke="#18181b"
                                stroke-width="2"
                            />

                            <!-- Stylish Hair with Top Bun (Matching character in reference) -->
                            <path
                                d="M165 145 C160 128 180 125 185 132 C192 135 194 145 188 152 C185 148 180 142 165 145 Z"
                                fill="#18181b"
                            />
                            <ellipse
                                cx="180"
                                cy="123"
                                rx="7"
                                ry="8"
                                fill="#18181b"
                            />
                        </g>

                        <!-- Ground Baseline -->
                        <line
                            x1="0"
                            y1="370"
                            x2="320"
                            y2="370"
                            stroke="#d4d4d8"
                            stroke-width="1.5"
                            class="stroke-zinc-300 dark:stroke-zinc-800"
                        />
                    </svg>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- BOTTOM FOOTER (Exact copy of reference: Copyright @kws ...)    -->
        <!-- ============================================================== -->
        <footer
            class="relative z-20 pb-6 pt-2 text-center text-xs text-zinc-500 dark:text-zinc-500"
        >
            <p
                class="flex flex-wrap items-center justify-center gap-2 sm:gap-4"
            >
                <span>Copyright @kws {{ new Date().getFullYear() }}</span>
                <span class="text-zinc-300 dark:text-zinc-700">|</span>
                <Link
                    href="/"
                    class="transition hover:text-zinc-900 dark:hover:text-zinc-300"
                    >Privacy Policy</Link
                >
                <span class="text-zinc-300 dark:text-zinc-700">|</span>
                <Link
                    href="/faq"
                    class="transition hover:text-zinc-900 dark:hover:text-zinc-300"
                    >Terms & Conditions</Link
                >
            </p>
        </footer>
    </div>
</template>
