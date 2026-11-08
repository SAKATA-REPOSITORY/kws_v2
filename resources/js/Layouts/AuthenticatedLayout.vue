<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ExternalLink, LogOut, Menu, Shield, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();
const showingNavigationDropdown = ref(false);

const user = computed(() => page.props.auth?.user);

const roleBadgeText = computed(() => {
    const role = user.value?.role;
    if (role === 'superadmin') {
        return 'SUPERADMIN';
    }
    if (role === 'admin') {
        return 'ADMIN';
    }
    if (role === 'kepala_keluarga') {
        return 'KEPALA KELUARGA';
    }
    return 'WARGI';
});

const roleSubtitle = computed(() => {
    const role = user.value?.role;
    if (role === 'superadmin' || role === 'admin') {
        return 'Konsol Otoritas Pusat';
    }
    if (role === 'kepala_keluarga') {
        return 'Konsol Administrasi Keluarga';
    }
    return 'Portal Silsilah Wargi';
});

function logout() {
    router.post(route('logout'));
}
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
                        @click="logout"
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
    </div>
</template>
