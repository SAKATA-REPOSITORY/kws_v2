<script setup lang="ts">
import { defineAsyncComponent } from 'vue';

const KepalaKeluargaRegister = defineAsyncComponent(
    () => import('./KepalaKeluargaRegister.vue'),
);

defineProps<{
    defaultBranches?: string[];
}>();
</script>

<template>
    <KepalaKeluargaRegister :default-branches="defaultBranches" />
</template>

