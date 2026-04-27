<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { DollarSign, Users, Home, CheckCircle } from 'lucide-vue-next';
import MetricCard from '@/components/dashboard/MetricCard.vue';
import RecentBookings from '@/components/dashboard/RecentBookings.vue';
import RoomStatusChart from '@/components/dashboard/RoomStatusChart.vue';
import TodaysActivity from '@/components/dashboard/TodaysActivity.vue';
import { dashboard } from '@/routes';

interface Props {
    metrics: {
        totalRooms: number;
        occupiedRooms: number;
        availableRooms: number;
        occupancyRate: number;
        monthlyRevenue: number;
        pendingTasks: number;
    };
    todaysArrivals: any[];
    todaysDepartures: any[];
    roomStatusSummary: Record<string, number>;
    recentBookings: any[];
}

const props = defineProps<Props>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <!-- Metrics Cards -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <MetricCard
                title="Total Rooms"
                :value="metrics.totalRooms"
                :icon="Home"
            />
            <MetricCard
                title="Occupancy Rate"
                :value="`${metrics.occupancyRate}%`"
                :icon="Users"
            />
            <MetricCard
                title="Available Rooms"
                :value="metrics.availableRooms"
                :icon="CheckCircle"
            />
            <MetricCard
                title="Monthly Revenue"
                :value="`$${metrics.monthlyRevenue.toLocaleString()}`"
                :icon="DollarSign"
            />
        </div>

        <!-- Charts and Activity -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <RoomStatusChart :status-summary="roomStatusSummary" />
            <TodaysActivity
                :arrivals="todaysArrivals"
                :departures="todaysDepartures"
            />
            <RecentBookings :bookings="recentBookings" />
        </div>
    </div>
</template>
