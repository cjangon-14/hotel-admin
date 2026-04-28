<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Edit, Calendar, Users, Home, CheckCircle } from 'lucide-vue-next';

interface Guest {
    id: number;
    name: string;
    email: string;
}

interface Room {
    id: number;
    room_number: string;
    capacity: number;
    property: {
        id: number;
        name: string;
    };
}

interface Booking {
    id: number;
    guest: Guest;
    room: Room;
    check_in_date: string;
    check_out_date: string;
    total_guests: number;
    status: string;
    notes: string | null;
}

interface Props {
    booking: Booking;
}

const props = defineProps<Props>();

function getStatusColor(status: string): string {
    const colors = {
        confirmed: 'bg-blue-100 text-blue-800',
        checked_in: 'bg-green-100 text-green-800',
        checked_out: 'bg-gray-100 text-gray-800',
        cancelled: 'bg-red-100 text-red-800',
    };

    return colors[status as keyof typeof colors] || 'bg-muted text-muted-foreground';
}

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Bookings',
                href: '/bookings',
            },
            {
                title: 'Booking Details',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center justify-between">
            <button
                @click="router.visit('/bookings')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Bookings
            </button>

            <Link
                :href="`/bookings/${props.booking.id}/edit`"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                <Edit class="mr-2 h-4 w-4" />
                Edit Booking
            </Link>
        </div>

        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-foreground">Booking #{{ props.booking.id }}</h1>
                    <p class="text-muted-foreground">View booking details for this guest and room.</p>
                </div>
                <span :class="['inline-flex rounded-full px-3 py-1 text-sm font-semibold', getStatusColor(props.booking.status)]">
                    {{ props.booking.status.charAt(0).toUpperCase() + props.booking.status.slice(1).replace('_', ' ') }}
                </span>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="text-sm font-semibold text-foreground mb-3">Guest</h2>
                    <p class="text-sm text-foreground">{{ props.booking.guest.name }}</p>
                    <p class="text-sm text-muted-foreground">{{ props.booking.guest.email }}</p>
                </div>

                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="text-sm font-semibold text-foreground mb-3">Room</h2>
                    <p class="text-sm text-foreground">Room {{ props.booking.room.room_number }}</p>
                    <p class="text-sm text-muted-foreground">{{ props.booking.room.property.name }}</p>
                    <p class="text-sm text-muted-foreground">Capacity: {{ props.booking.room.capacity }} guests</p>
                </div>

                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="text-sm font-semibold text-foreground mb-3">Dates</h2>
                    <p class="text-sm text-foreground">Check-in: {{ formatDate(props.booking.check_in_date) }}</p>
                    <p class="text-sm text-foreground">Check-out: {{ formatDate(props.booking.check_out_date) }}</p>
                </div>

                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="text-sm font-semibold text-foreground mb-3">Party Size</h2>
                    <p class="text-sm text-foreground">{{ props.booking.total_guests }} guests</p>
                </div>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="text-sm font-semibold text-foreground mb-3">Status</h2>
                    <p class="text-sm text-foreground">{{ props.booking.status.charAt(0).toUpperCase() + props.booking.status.slice(1).replace('_', ' ') }}</p>
                </div>

                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="text-sm font-semibold text-foreground mb-3">Notes</h2>
                    <p v-if="props.booking.notes" class="text-sm text-foreground">{{ props.booking.notes }}</p>
                    <p v-else class="text-sm text-muted-foreground">No notes provided.</p>
                </div>
            </div>
        </div>
    </div>
</template>
