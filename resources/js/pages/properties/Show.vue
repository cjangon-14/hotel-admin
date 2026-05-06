<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Room {
    id: number;
    room_number: string;
    type: string;
    capacity: number;
    status: string;
    rate: number;
}

interface Property {
    id: number;
    name: string;
    address: string;
    city: string;
    state: string;
    postal_code: string;
    phone: string;
    total_rooms: number;
    active: boolean;
    rooms: Room[];
}

interface Props {
    property: Property;
    roomCount: number;
    roomStatusSummary: Record<string, number>;
}

const props = defineProps<Props>();

function getStatusColor(status: string): string {
    const colors = {
        clean: 'bg-emerald-100 text-emerald-800',
        occupied: 'bg-red-100 text-red-800',
        vacant: 'bg-sky-100 text-sky-800',
        maintenance: 'bg-amber-100 text-amber-800',
    };
    return colors[status as keyof typeof colors] || 'bg-muted text-muted-foreground';
}

function formatCurrency(amount: number): string {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(amount);
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Properties',
                href: '/properties',
            },
            {
                title: 'Property Details',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        <!-- Property Header -->
        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6 flex items-start justify-between gap-4">
                <div>
                    <h1 class="mb-2 text-2xl font-bold text-foreground">
                        {{ property.name }}
                    </h1>
                    <p class="text-muted-foreground">
                        {{ property.address }}<br />
                        {{ property.city }}, {{ property.state }} {{ property.postal_code }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <Link
                        :href="`/properties/${property.id}/edit`"
                        class="inline-flex items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-amber-700"
                    >
                        Edit
                    </Link>
                    <Link
                        href="/properties"
                        class="inline-flex items-center rounded-md border border-border bg-background px-4 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted"
                    >
                        Back
                    </Link>
                </div>
            </div>

            <!-- Property Info -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg bg-muted/30 p-4">
                    <p class="text-sm text-muted-foreground">Phone</p>
                    <p class="text-lg font-semibold text-foreground">
                        {{ property.phone }}
                    </p>
                </div>
                <div class="rounded-lg bg-muted/30 p-4">
                    <p class="text-sm text-muted-foreground">Total Rooms</p>
                    <p class="text-lg font-semibold text-foreground">
                        {{ roomCount }}
                    </p>
                </div>
                <div class="rounded-lg bg-muted/30 p-4">
                    <p class="text-sm text-muted-foreground">Status</p>
                    <span
                        :class="{
                            'bg-emerald-100 text-emerald-800': property.active,
                            'bg-red-100 text-red-800': !property.active,
                        }"
                        class="inline-flex rounded-full px-2 py-1 text-xs font-semibold"
                    >
                        {{ property.active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Room Status Summary -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <div
                v-for="(count, status) in roomStatusSummary"
                :key="status"
                class="rounded-lg border border-border bg-card p-4 shadow-sm"
            >
                <p class="text-sm text-muted-foreground capitalize">
                    {{ status }}
                </p>
                <p class="text-2xl font-bold text-foreground">
                    {{ count || 0 }}
                </p>
            </div>
        </div>

        <!-- Rooms List -->
        <div class="rounded-lg border border-border bg-card shadow-sm">
            <div class="border-b border-border px-6 py-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-foreground">
                            Rooms
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            {{ roomCount }} total rooms in this property
                        </p>
                    </div>
                    <Link
                        href="/rooms/create"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700"
                    >
                        + Add Room
                    </Link>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table v-if="property.rooms.length > 0" class="w-full text-sm text-muted-foreground">
                    <thead class="border-b border-border bg-muted/30">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-foreground">
                                Room #
                            </th>
                            <th class="px-6 py-3 text-left font-semibold text-foreground">
                                Type
                            </th>
                            <th class="px-6 py-3 text-center font-semibold text-foreground">
                                Capacity
                            </th>
                            <th class="px-6 py-3 text-right font-semibold text-foreground">
                                Rate
                            </th>
                            <th class="px-6 py-3 text-center font-semibold text-foreground">
                                Status
                            </th>
                            <th class="px-6 py-3 text-center font-semibold text-foreground">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="room in property.rooms"
                            :key="room.id"
                            class="border-b border-border hover:bg-muted/20 transition-colors"
                        >
                            <td class="px-6 py-4 font-medium text-foreground">
                                {{ room.room_number }}
                            </td>
                            <td class="px-6 py-4">
                                {{ room.type }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ room.capacity }} guests
                            </td>
                            <td class="px-6 py-4 text-right">
                                {{ formatCurrency(room.rate) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span :class="getStatusColor(room.status)" class="inline-flex rounded-full px-2 py-1 text-xs font-semibold">
                                    {{ room.status.charAt(0).toUpperCase() + room.status.slice(1) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <Link
                                    :href="`/rooms/${room.id}`"
                                    class="text-blue-600 hover:text-blue-800"
                                >
                                    View
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div v-else class="px-6 py-8 text-center text-muted-foreground">
                    <p>No rooms added yet. Add a room to get started.</p>
                </div>
            </div>
        </div>
    </div>
</template>
