<script setup lang="ts">
import type { Component } from 'vue';

interface Props {
    title: string;
    value: string | number;
    icon?: Component;
    trend?: {
        value: number;
        label: string;
    };
}

const props = withDefaults(defineProps<Props>(), {
    icon: undefined,
});
</script>

<template>
    <div class="rounded-lg border bg-card p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-muted-foreground">{{ title }}</p>
                <p class="text-2xl font-bold">{{ value }}</p>
                <div v-if="trend" class="flex items-center text-xs text-muted-foreground">
                    <span :class="trend.value > 0 ? 'text-green-600' : 'text-red-600'">
                        {{ trend.value > 0 ? '+' : '' }}{{ trend.value }}%
                    </span>
                    <span class="ml-1">{{ trend.label }}</span>
                </div>
            </div>
            <div v-if="icon" class="h-8 w-8 text-muted-foreground">
                <component :is="icon" />
            </div>
        </div>
    </div>
</template>
