<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    ExternalLink,
    LogOut,
    Menu,
    RefreshCw,
    Shield,
    X,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const page = usePage();
const showingNavigationDropdown = ref(false);

const user = computed(() => page.props.auth?.user);

const userDisplayName = computed(() => user.value?.name || 'Superadmin KWS');
const userEmail = computed(() => user.value?.email || 'superadmin@kws.id');
const userInitial = computed(() =>
    (userDisplayName.value.charAt(0) || 'S').toUpperCase(),
);

const roleBadgeText = computed(() => {
    const role = user.value?.role;
    if (role === 'superadmin') {
        return 'SUPERADMIN';
    }
    return 'ADMIN';
});

const roleSubtitle = computed(() => {
    const role = user.value?.role;
    if (role === 'superadmin') {
        return 'Konsol Otoritas Pusat';
    }
    return 'Konsol Pengurus KWS';
});

const isLogoutModalOpen = ref(false);
const isLoggingOut = ref(false);

function openLogoutModal() {
    isLogoutModalOpen.value = true;
    showingNavigationDropdown.value = false;
}

function cancelLogout() {
    if (isLoggingOut.value) return;
    isLogoutModalOpen.value = false;
}

function executeLogout() {
    if (isLoggingOut.value) return;
    isLoggingOut.value = true;
    router.post(
        route('logout'),
        {},
        {
            onFinish: () => {
                isLoggingOut.value = false;
                isLogoutModalOpen.value = false;
            },
        },
    );
}

// Lock body scrolling when modal is open
watch(isLogoutModalOpen, (isOpen) => {
    if (typeof document !== 'undefined') {
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }
});

function handleEscapeKey(e: KeyboardEvent) {
    if (e.key === 'Escape' && isLogoutModalOpen.value && !isLoggingOut.value) {
        isLogoutModalOpen.value = false;
    }
}

onMounted(() => {
    window.addEventListener('keydown', handleEscapeKey);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleEscapeKey);
    if (typeof document !== 'undefined') {
        document.body.style.overflow = '';
    }
});
</script>

<template>
    <div
        class="min-h-screen bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 dark:bg-zinc-950 dark:text-zinc-100"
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
        <!-- Top Navigation Header (Matching Superadmin Authority Navbar) -->
        <header
            class="sticky top-0 z-40 border-b border-zinc-200 bg-white/90 backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/90"
        >
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8"
            >
                <!-- Brand Title -->
                <div class="flex items-center gap-4 sm:gap-6">
                    <Link
                        :href="route('dashboard')"
                        class="flex items-center gap-2.5 transition-transform hover:opacity-95"
                    >
                        <img
                            src="/images/logo-kws.png?v=3"
                            alt="Logo KWS"
                            class="h-9 w-9 object-contain drop-shadow"
                        />
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span
                                    class="text-sm font-black tracking-tight text-zinc-900 dark:text-zinc-100 sm:text-base"
                                >
                                    KWS
                                </span>
                                <span
                                    class="rounded bg-amber-400/20 px-1.5 py-0.5 text-[9px] font-black uppercase text-amber-800 dark:text-amber-300"
                                >
                                    {{ roleBadgeText }}
                                </span>
                            </div>
                            <p
                                class="text-[10px] text-zinc-500 dark:text-zinc-400"
                            >
                                {{ roleSubtitle }}
                            </p>
                        </div>
                    </Link>

                    <!-- Desktop Navigation Links -->
                    <nav class="hidden items-center gap-1 md:flex">
                        <Link
                            :href="route('dashboard')"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="
                                route().current('dashboard')
                                    ? 'bg-zinc-100 font-bold text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800/60 dark:hover:text-zinc-200'
                            "
                        >
                            Dashboard
                        </Link>
                        <Link
                            :href="route('profile.edit')"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="
                                route().current('profile.edit')
                                    ? 'bg-zinc-100 font-bold text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                    : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-zinc-800/60 dark:hover:text-zinc-200'
                            "
                        >
                            Profil
                        </Link>
                        <Link
                            v-if="user?.role === 'superadmin'"
                            :href="route('superadmin.dashboard')"
                            class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold text-amber-700 transition hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-950/30"
                        >
                            <Shield class="h-3.5 w-3.5" />
                            <span>Konsol Superadmin</span>
                        </Link>
                    </nav>
                </div>

                <!-- Right Action Buttons -->
                <div class="flex items-center gap-2.5 sm:gap-3">
                    <!-- User Identifier Info (Subtle Desktop Display) -->
                    <div v-if="user" class="hidden text-right lg:block">
                        <p
                            class="text-xs font-bold leading-tight text-zinc-800 dark:text-zinc-200"
                        >
                            {{ user.name }}
                        </p>
                        <p class="text-[10px] text-zinc-500 dark:text-zinc-400">
                            {{ user.email }}
                        </p>
                    </div>

                    <!-- Lihat Web Publik Button -->
                    <Link
                        href="/"
                        class="hidden items-center gap-1.5 rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-semibold text-zinc-600 transition hover:bg-zinc-50 hover:text-zinc-900 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800 sm:inline-flex"
                    >
                        <span>Lihat Web Publik</span>
                        <ExternalLink class="h-3.5 w-3.5" />
                    </Link>

                    <!-- Keluar Sesi Button -->
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100 active:scale-95 dark:border-rose-900/50 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-900/60"
                        @click="openLogoutModal"
                    >
                        <LogOut class="h-3.5 w-3.5" />
                        <span>Keluar Sesi</span>
                    </button>

                    <!-- Mobile Hamburger Button -->
                    <button
                        type="button"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-zinc-200 text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800 md:hidden"
                        :aria-label="
                            showingNavigationDropdown
                                ? 'Tutup menu'
                                : 'Buka menu'
                        "
                        @click="
                            showingNavigationDropdown =
                                !showingNavigationDropdown
                        "
                    >
                        <X v-if="showingNavigationDropdown" class="h-4 w-4" />
                        <Menu v-else class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div
                v-if="showingNavigationDropdown"
                class="border-t border-zinc-200 bg-white/95 px-4 py-3 backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/95 md:hidden"
            >
                <!-- Mobile User Info -->
                <div
                    v-if="user"
                    class="mb-3 border-b border-zinc-100 pb-2 dark:border-zinc-800"
                >
                    <p
                        class="text-xs font-bold text-zinc-900 dark:text-zinc-100"
                    >
                        {{ user.name }}
                    </p>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400">
                        {{ user.email }}
                    </p>
                </div>

                <div class="space-y-1">
                    <Link
                        :href="route('dashboard')"
                        class="block rounded-lg px-3 py-2 text-xs font-semibold transition"
                        :class="
                            route().current('dashboard')
                                ? 'bg-zinc-100 font-bold text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400'
                        "
                        @click="showingNavigationDropdown = false"
                    >
                        Dashboard
                    </Link>
                    <Link
                        :href="route('profile.edit')"
                        class="block rounded-lg px-3 py-2 text-xs font-semibold transition"
                        :class="
                            route().current('profile.edit')
                                ? 'bg-zinc-100 font-bold text-[#1B4D20] dark:bg-zinc-800 dark:text-[#F5B800]'
                                : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-900 dark:text-zinc-400'
                        "
                        @click="showingNavigationDropdown = false"
                    >
                        Profil Saya
                    </Link>
                    <Link
                        v-if="user?.role === 'superadmin'"
                        :href="route('superadmin.dashboard')"
                        class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-950/30"
                        @click="showingNavigationDropdown = false"
                    >
                        <Shield class="h-3.5 w-3.5" />
                        <span>Konsol Superadmin</span>
                    </Link>
                    <Link
                        href="/"
                        class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-zinc-600 hover:bg-zinc-50 dark:text-zinc-400"
                        @click="showingNavigationDropdown = false"
                    >
                        <ExternalLink class="h-3.5 w-3.5" />
                        <span>Lihat Web Publik</span>
                    </Link>

                    <button
                        type="button"
                        class="flex w-full items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/30"
                        @click="openLogoutModal"
                    >
                        <LogOut class="h-3.5 w-3.5" />
                        <span>Keluar Sesi</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Optional Page Heading Slot -->
        <header
            v-if="$slots.header"
            class="border-b border-zinc-200/80 bg-white/60 backdrop-blur dark:border-zinc-800/80 dark:bg-zinc-900/60"
        >
            <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <!-- Main Content Canvas -->
        <main>
            <slot />
        </main>

        <!-- ============================================================== -->
        <!-- MODAL: KONFIRMASI KELUAR SESI (LOGOUT CONFIRMATION POPUP)     -->
        <!-- Teleported to body for unconstrained full-screen centered view -->
        <!-- ============================================================== -->
        <Teleport to="body">
            <div
                v-show="isLogoutModalOpen"
                class="fixed inset-0 z-50 overflow-y-auto"
                role="dialog"
                aria-modal="true"
                aria-labelledby="modal-member-logout-title"
            >
                <!-- Backdrop: Pure Opacity Transition -->
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-show="isLogoutModalOpen"
                        class="backdrop-blur-xs fixed inset-0 bg-black/60 transition-opacity"
                        aria-hidden="true"
                        @click="cancelLogout"
                    />
                </Transition>

                <!-- Centered Modal Dialog Card Wrapper -->
                <div
                    class="flex min-h-full items-center justify-center p-4 sm:p-6"
                >
                    <Transition
                        enter-active-class="ease-out duration-300"
                        enter-from-class="opacity-0 translate-y-4 scale-95"
                        enter-to-class="opacity-100 translate-y-0 scale-100"
                        leave-active-class="ease-in duration-200"
                        leave-from-class="opacity-100 translate-y-0 scale-100"
                        leave-to-class="opacity-0 translate-y-4 scale-95"
                    >
                        <div
                            v-show="isLogoutModalOpen"
                            class="relative my-8 w-full max-w-md transform overflow-hidden rounded-3xl border border-zinc-200 bg-white p-6 text-center shadow-2xl transition-all dark:border-zinc-800 dark:bg-zinc-900"
                        >
                            <!-- Close button top-right -->
                            <button
                                type="button"
                                :disabled="isLoggingOut"
                                class="absolute right-4 top-4 rounded-xl p-1.5 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-700 disabled:opacity-40 dark:hover:bg-zinc-800 dark:hover:text-zinc-200"
                                aria-label="Tutup Dialog Konfirmasi"
                                @click="cancelLogout"
                            >
                                <X class="h-5 w-5" />
                            </button>

                            <!-- Icon Badge -->
                            <div
                                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-rose-200 bg-rose-50 text-rose-600 shadow-sm dark:border-rose-900/50 dark:bg-rose-950/40 dark:text-rose-400"
                            >
                                <LogOut class="h-7 w-7" />
                            </div>

                            <!-- Title & Description -->
                            <h3
                                id="modal-member-logout-title"
                                class="mt-4 text-base font-black tracking-tight text-zinc-900 dark:text-white"
                            >
                                Konfirmasi Keluar Sesi?
                            </h3>
                            <p
                                class="mt-1.5 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400"
                            >
                                Apakah Anda yakin ingin keluar dari sesi akun
                                saat ini? Anda dapat masuk kembali kapan saja
                                dengan email dan kata sandi Anda.
                            </p>

                            <!-- Active Account Identity Preview -->
                            <div
                                class="mt-5 flex items-center gap-3 rounded-2xl border border-zinc-200/80 bg-zinc-50/80 p-3 text-left dark:border-zinc-800 dark:bg-zinc-800/50"
                            >
                                <div
                                    class="shadow-xs flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-[#1B4D20] text-xs font-black text-[#F5B800] dark:bg-[#F5B800] dark:text-[#1B4D20]"
                                >
                                    {{ userInitial }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <p
                                            class="truncate text-xs font-bold text-zinc-900 dark:text-white"
                                        >
                                            {{ userDisplayName }}
                                        </p>
                                        <span
                                            class="inline-flex items-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-[9px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300"
                                        >
                                            Sesi Aktif
                                        </span>
                                    </div>
                                    <p
                                        class="truncate text-[11px] text-zinc-400 dark:text-zinc-500"
                                    >
                                        {{ userEmail }}
                                    </p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-6 flex items-center gap-3">
                                <button
                                    type="button"
                                    :disabled="isLoggingOut"
                                    class="flex-1 rounded-xl border border-zinc-200 bg-white py-2.5 text-xs font-bold text-zinc-700 transition hover:bg-zinc-100 disabled:opacity-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700"
                                    @click="cancelLogout"
                                >
                                    Batal
                                </button>
                                <button
                                    type="button"
                                    :disabled="isLoggingOut"
                                    class="shadow-xs active:scale-98 inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-rose-600 py-2.5 text-xs font-bold text-white transition hover:bg-rose-700 disabled:opacity-50 dark:bg-rose-600 dark:hover:bg-rose-500"
                                    @click="executeLogout"
                                >
                                    <RefreshCw
                                        v-if="isLoggingOut"
                                        class="h-3.5 w-3.5 animate-spin"
                                    />
                                    <span>{{
                                        isLoggingOut
                                            ? 'Mengakhiri Sesi...'
                                            : 'Ya, Keluar Sesi'
                                    }}</span>
                                </button>
                            </div>
                        </div>
                    </Transition>
                </div>
            </div>
        </Teleport>
    </div>
</template>
