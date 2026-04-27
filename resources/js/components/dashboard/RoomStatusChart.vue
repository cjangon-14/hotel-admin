<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    statusSummary: Record<string, number>;
}

const props = defineProps<Props>();

const chartData = computed(() => {
    return Object.entries(props.statusSummary).map(([status, count]) => ({
        status,
        count,
        color: getStatusColor(status),
    }));
});

function getStatusColor(status: string): string {
    const colors = {
        clean: '#10b981',      // green
        occupied: '#ef4444',   // red
        vacant: '#3b82f6',     // blue
        maintenance: '#f59e0b', // amber
    };

    return colors[status as keyof typeof colors] || '#6b7280';
}
</script>

<template>
    <div class="rounded-lg border bg-card p-6 shadow-sm">
        <h3 class="text-lg font-semibold mb-4">Room Status</h3>
        <div class="space-y-3">
            <div v-for="item in chartData" :key="item.status" class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div
                        class="w-3 h-3 rounded-full"
                        :style="{ backgroundColor: item.color }"
                    ></div>
                    <span class="text-sm capitalize">{{ item.status }}</span>
                </div>
                <span class="font-semibold">{{ item.count }}</span>
            </div>
        </div>
    </div>
</template>
