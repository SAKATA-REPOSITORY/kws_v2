<script setup lang="ts">
import { computed } from 'vue';

const currentYear = computed(() => new Date().getFullYear());
</script>

<template>
    <footer
        class="mt-auto border-t border-zinc-200/80 pb-6 pt-8 text-center dark:border-zinc-800/80"
        aria-label="Footer Copyright"
    >
        <p class="text-xs text-zinc-500 dark:text-zinc-400">
            &copy; {{ currentYear }} Kumpulan Wargi Sukapura. Seluruh hak cipta
            dilindungi undang-undang.
        </p>
    </footer>
</template>
