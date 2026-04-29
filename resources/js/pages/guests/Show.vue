<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface Guest {
    id: number;
    first_name: string;
    last_name: string;
    name: string;
    email: string;
    phone: string | null;
    date_of_birth: string | null;
    id_number: string | null;
    notes: string | null;
    created_at: string;
}

interface Room {
    id: number;
    room_number: string;
    type: string;
    property: {
        id: number;
        name: string;
    };
}

interface Booking {
    id: number;
    room_id: number;
    check_in_date: string;
    check_out_date: string;
    status: string;
    total_guests: number;
    total_price: string;
    notes: string | null;
    room: Room;
}

interface Props {
    guest: Guest;
    bookings: Booking[];
}

const props = defineProps<Props>();

function getStatusColor(status: string): string {
    const colors: Record<string, string> = {
        confirmed: 'bg-blue-100 text-blue-800',
        checked_in: 'bg-green-100 text-green-800',
        checked_out: 'bg-gray-100 text-gray-800',
        cancelled: 'bg-red-100 text-red-800',
        pending: 'bg-yellow-100 text-yellow-800',
    };

    return colors[status] || 'bg-muted text-muted-foreground';
}

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}

function formatCurrency(amount: string): string {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(Number(amount));
}

function getDuration(checkIn: string, checkOut: string): number {
    const start = new Date(checkIn);
    const end = new Date(checkOut);

    return Math.ceil(
        (end.getTime() - start.getTime()) / (1000 * 60 * 60 * 24),
    );
}

function formatStatus(status: string): string {
    return status
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Guests',
                href: '/guests',
            },
            {
                title: 'Guest Details',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center gap-4">
            <button
                @click="router.visit('/guests')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Guests
            </button>
        </div>

        <!-- Guest Info Card -->
        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6 flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-foreground">
                        {{ props.guest.name }}
                    </h1>
                    <p class="text-sm text-muted-foreground">
                        Guest ID: #{{ props.guest.id }}
                    </p>
                </div>
                <Link
                    :href="`/guests/${props.guest.id}/edit`"
                    class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    Edit Guest
                </Link>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Email -->
                <div>
                    <label class="text-xs font-semibold text-muted-foreground uppercase"
                        >Email</label
                    >
                    <p class="mt-1 text-sm text-foreground">
                        {{ props.guest.email }}
                    </p>
                </div>

                <!-- Phone -->
                <div>
                    <label class="text-xs font-semibold text-muted-foreground uppercase"
                        >Phone</label
                    >
                    <p class="mt-1 text-sm text-foreground">
                        {{ props.guest.phone || '—' }}
                    </p>
                </div>

                <!-- Date of Birth -->
                <div>
                    <label class="text-xs font-semibold text-muted-foreground uppercase"
                        >Date of Birth</label
                    >
                    <p class="mt-1 text-sm text-foreground">
                        {{
                            props.guest.date_of_birth
                                ? formatDate(props.guest.date_of_birth)
                                : '—'
                        }}
                    </p>
                </div>

                <!-- ID Number -->
                <div>
                    <label class="text-xs font-semibold text-muted-foreground uppercase"
                        >ID/Passport Number</label
                    >
                    <p class="mt-1 text-sm text-foreground">
                        {{ props.guest.id_number || '—' }}
                    </p>
                </div>

                <!-- Member Since -->
                <div>
                    <label class="text-xs font-semibold text-muted-foreground uppercase"
                        >Member Since</label
                    >
                    <p class="mt-1 text-sm text-foreground">
                        {{ formatDate(props.guest.created_at) }}
                    </p>
                </div>

                <!-- Total Bookings -->
                <div>
                    <label class="text-xs font-semibold text-muted-foreground uppercase"
                        >Total Bookings</label
                    >
                    <p class="mt-1 text-sm text-foreground">
                        {{ props.bookings.length }}
                    </p>
                </div>

                <!-- Notes -->
                <div v-if="props.guest.notes" class="md:col-span-2">
                    <label class="text-xs font-semibold text-muted-foreground uppercase"
                        >Notes</label
                    >
                    <p class="mt-1 text-sm text-foreground">
                        {{ props.guest.notes }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Booking History -->
        <div class="rounded-lg border border-border bg-card shadow-sm">
            <div class="border-b border-border px-6 py-5">
                <h2 class="text-lg font-semibold text-foreground">
                    Booking History
                </h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{
                        props.bookings.length > 0
                            ? `${props.bookings.length} booking${props.bookings.length !== 1 ? 's' : ''}`
                            : 'No bookings yet'
                    }}
                </p>
            </div>

            <div v-if="props.bookings.length === 0" class="px-6 py-12 text-center">
                <div class="mx-auto max-w-xl space-y-2">
                    <p class="text-base font-semibold text-foreground">
                        No bookings found
                    </p>
                    <p class="text-sm text-muted-foreground">
                        This guest hasn't made any bookings yet.
                    </p>
                </div>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border">
                    <thead class="bg-muted">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Room
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Check-In
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Check-Out
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Duration
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Price
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Status
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-card">
                        <tr
                            v-for="booking in props.bookings"
                            :key="booking.id"
                            class="hover:bg-muted/80"
                        >
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-foreground">
                                    {{ booking.room.room_number }}
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    {{ booking.room.property.name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{ formatDate(booking.check_in_date) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{ formatDate(booking.check_out_date) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{
                                        getDuration(
                                            booking.check_in_date,
                                            booking.check_out_date,
                                        )
                                    }}
                                    night{{
                                        getDuration(
                                            booking.check_in_date,
                                            booking.check_out_date,
                                        ) !== 1
                                            ? 's'
                                            : ''
                                    }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-foreground">
                                    {{ formatCurrency(booking.total_price) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    :class="[
                                        'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                                        getStatusColor(booking.status),
                                    ]"
                                >
                                    {{ formatStatus(booking.status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                <Link
                                    :href="`/bookings/${booking.id}`"
                                    class="text-blue-500 hover:text-blue-400"
                                >
                                    View Booking
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
