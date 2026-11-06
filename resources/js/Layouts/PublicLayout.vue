<script setup lang="ts">
import AccessibilityWidget from '@/Components/AccessibilityWidget.vue';
import AppFooter from '@/Components/AppFooter.vue';
import AppNavbar from '@/Components/AppNavbar.vue';
import { Head } from '@inertiajs/vue3';

interface Props {
    title?: string;
    hasHero?: boolean;
    canLogin?: boolean;
}

withDefaults(defineProps<Props>(), {
    title: '',
    hasHero: false,
    canLogin: true,
});
</script>

<template>
    <Head v-if="title" :title="title" />

    <!-- Dual Theme Outer Container (60% Neutral #F8FAF7 / Pure Dark Black zinc-950) -->
    <div
        class="flex min-h-screen flex-col bg-[#F8FAF7] text-zinc-900 antialiased transition-colors duration-500 ease-in-out selection:bg-[#F5B800] selection:text-[#1B4D20] dark:bg-zinc-950 dark:text-zinc-100"
        style="
            font-family:
                'Plus Jakarta Sans',
                -apple-system,
                BlinkMacSystemFont,
                'Segoe UI',
                Roboto,
                sans-serif;
        "
    >
        <!-- Top Glow Ambient Background Effect (Hidden in dark mode for pure dark black) -->
        <div
            class="pointer-events-none fixed inset-x-0 top-0 h-96 bg-gradient-to-b from-zinc-200/40 via-transparent to-transparent blur-3xl dark:hidden"
            aria-hidden="true"
        />

        <!-- Global Floating & Sticky Capsule Navbar -->
        <AppNavbar :has-hero="hasHero" :can-login="canLogin" />

        <!-- Main Dynamic Content Slot -->
        <main
            class="relative z-10 flex-1"
            :class="hasHero ? '' : 'pt-24 sm:pt-28 lg:pt-32'"
        >
            <slot />
        </main>

        <!-- Global KWS Footer -->
        <AppFooter />

        <!-- Global Accessibility Widget (Floating Button + Drawer) -->
        <AccessibilityWidget />
    </div>
</template>
