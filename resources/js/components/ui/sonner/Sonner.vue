<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';
import { Toaster as SonnerPrimitive } from 'vue-sonner';
import { onMounted, ref } from 'vue';
import 'vue-sonner/style.css';

const { resolvedAppearance } = useAppearance();
const mounted = ref(false);

onMounted(() => {
    mounted.value = true;
});
</script>

<template>
    <SonnerPrimitive
        v-if="mounted"
        :theme="resolvedAppearance"
        class="toaster group"
        position="bottom-right"
        :style="{
            '--normal-bg': 'var(--popover)',
            '--normal-text': 'var(--popover-foreground)',
            '--normal-border': 'var(--border)',
        }"
    />
</template>
