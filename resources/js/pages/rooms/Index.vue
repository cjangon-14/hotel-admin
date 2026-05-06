<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { ref, computed, onMounted, watch } from 'vue';
import RoomStatusChart from '@/components/dashboard/RoomStatusChart.vue';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

interface Room {
    id: number;
    room_number: string;
    type: string;
    capacity: number;
    rate: number;
    status: string;
    property: {
        id: number;
        name: string;
    };
    active: boolean;
}

interface Property {
    id: number;
    name: string;
}

interface Props {
    rooms: {
        data: Room[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    properties: Property[];
    filters: {
        status?: string;
        property_id?: string;
        type?: string;
    };
    roomStatuses: string[];
    roomTypes: string[];
    roomStatusSummary: Record<string, number>;
}

const props = defineProps<Props>();

const statusFilter = ref(props.filters.status || '');
const propertyFilterId = ref(props.filters.property_id || '');
const propertyFilterQuery = ref(
    props.filters.property_id
        ? props.properties.find(
              (property) => String(property.id) === props.filters.property_id,
          )?.name || ''
        : '',
);
const typeFilter = ref(props.filters.type || '');

const appliedStatusFilter = ref(props.filters.status || '');
const appliedPropertyFilter = ref(props.filters.property_id || '');
const appliedTypeFilter = ref(props.filters.type || '');

watch(propertyFilterQuery, (newValue) => {
    const matchingProperty = props.properties.find(
        (property) =>
            property.name.toLowerCase() === newValue.toLowerCase().trim(),
    );

    propertyFilterId.value = matchingProperty
        ? String(matchingProperty.id)
        : '';
});
const hasFetched = ref(false);

onMounted(() => {
    hasFetched.value = true;
});

const filteredRooms = computed(() => {
    let rooms = props.rooms.data;

    if (appliedStatusFilter.value) {
        rooms = rooms.filter(
            (room) => room.status === appliedStatusFilter.value,
        );
    }

    if (appliedPropertyFilter.value) {
        rooms = rooms.filter(
            (room) =>
                room.property.id.toString() === appliedPropertyFilter.value,
        );
    }

    if (appliedTypeFilter.value) {
        rooms = rooms.filter((room) => room.type === appliedTypeFilter.value);
    }

    return rooms;
});

// const pageNumbers = computed(() => {
//     const pages: number[] = [];

//     for (let page = 1; page <= props.rooms.last_page; page += 1) {
//         pages.push(page);
//     }

//     return pages;
// });

const pageNumbers = computed(() => {
    const items: Array<number | string> = [];
    const totalPages = props.rooms.last_page;
    const currentPage = props.rooms.current_page;
    const visiblePages = 3;

    if (totalPages <= visiblePages + 2) {
        for (let page = 1; page <= totalPages; page += 1) {
            items.push(page);
        }

        return items;
    }

    let startPage = Math.max(2, currentPage - 1);

    const endPage = Math.min(totalPages - 1, startPage + visiblePages - 1);

    if (endPage - startPage + 1 < visiblePages) {
        startPage = Math.max(2, endPage - visiblePages + 1);
    }

    items.push(1);

    if (startPage > 2) {
        items.push('start-ellipsis');
    }

    for (let page = startPage; page <= endPage; page += 1) {
        items.push(page);
    }

    if (endPage < totalPages - 1) {
        items.push('end-ellipsis');
    }

    items.push(totalPages);

    return items;
});

function goToPage(page: number) {
    const params: Record<string, string> = {};

    if (statusFilter.value) {
        params.status = statusFilter.value;
    }

    if (propertyFilterId.value) {
        params.property_id = propertyFilterId.value;
    }

    if (typeFilter.value) {
        params.type = typeFilter.value;
    }

    params.page = String(page);

    router.get('/rooms', params, {
        preserveState: true,
        replace: true,
    });
}

const roomStatusSummary = computed(() => {
    return props.roomStatusSummary;
});

function applyFilters() {
    appliedStatusFilter.value = statusFilter.value;
    appliedPropertyFilter.value = propertyFilterId.value;
    appliedTypeFilter.value = typeFilter.value;

    const params: Record<string, string> = {};

    if (statusFilter.value) {
        params.status = statusFilter.value;
    }

    if (propertyFilterId.value) {
        params.property_id = propertyFilterId.value;
    }

    if (typeFilter.value) {
        params.type = typeFilter.value;
    }

    router.get('/rooms', params, {
        preserveState: true,
        replace: true,
    });
}

function clearFilters() {
    statusFilter.value = '';
    propertyFilterId.value = '';
    propertyFilterQuery.value = '';
    appliedStatusFilter.value = '';
    appliedPropertyFilter.value = '';
    appliedTypeFilter.value = '';

    router.get(
        '/rooms',
        {},
        {
            preserveState: true,
            replace: true,
        },
    );
}

function getStatusColor(status: string): string {
    const colors = {
        clean: 'bg-emerald-100 text-emerald-800 ',
        occupied: 'bg-red-100 text-red-800',
        vacant: 'bg-sky-100 text-sky-800',
        maintenance: 'bg-amber-100 text-amber-800',
    };

    return (
        colors[status as keyof typeof colors] ||
        'bg-muted text-muted-foreground'
    );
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
                title: 'Rooms',
                href: '/rooms',
            },
        ],
    },
});

const capitalize = (str: string) => str.charAt(0).toUpperCase() + str.slice(1);
</script>

<template>
    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <!-- <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <MetricCard
                title="Total Rooms"
                :value="metrics.totalRooms"
                :icon="Home"
            />
            <MetricCard
                title="Occupied Rooms"
                :value="metrics.occupiedRooms"
                :icon="Users"
            />
            <MetricCard
                title="Available Rooms"
                :value="metrics.availableRooms"
                :icon="CheckCircle"
            />
            <MetricCard
                title="Maintenance"
                :value="metrics.maintenanceRooms"
                :icon="ClipboardList"
            />
        </div> -->

        <div class="grid gap-4 xl:grid-cols-[1.6fr_1fr]">
            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-foreground">
                            Room Filters
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Search rooms by status, property, or type.
                        </p>
                    </div>
                    <Link
                        href="/rooms/create"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                    >
                        + Add Room
                    </Link>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label
                            for="status-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                            >Status</label
                        >
                        <!-- <select
                            id="status-filter"
                            v-model="statusFilter"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring"
                        >
                            <option value="">All Statuses</option>
                            <option v-for="status in roomStatuses" :key="status" :value="status">
                                {{ status.charAt(0).toUpperCase() + status.slice(1) }}
                            </option>
                        </select> -->

                        <Select v-model="statusFilter">
                            <SelectTrigger id="status-filter" class="w-full">
                                <SelectValue placeholder="All Statuses" />
                            </SelectTrigger>
                            <SelectContent>
                                <!-- The "All Statuses" option -->
                                <SelectItem value="all">
                                    All Statuses
                                </SelectItem>

                                <!-- Loop through statuses -->
                                <SelectItem
                                    v-for="status in roomStatuses"
                                    :key="status"
                                    :value="status"
                                >
                                    {{ capitalize(status) }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div>
                        <label
                            for="property-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                            >Property</label
                        >

                        <!-- <select
                            id="property-filter"
                            v-model="propertyFilter"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                        >
                            <option value="">All Properties</option>
                            <option
                                v-for="property in properties"
                                :key="property.id"
                                :value="String(property.id)"
                            >
                                {{ property.name }}
                            </option>
                        </select> -->

                        <Input
                            id="property-filter"
                            type="text"
                            v-model="propertyFilterQuery"
                            list="property-filter-options"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                            placeholder="Search property"
                        />
                        <datalist id="property-filter-options">
                            <option
                                v-for="property in properties"
                                :key="property.id"
                                :value="property.name"
                            />
                        </datalist>
                    </div>

                    <div>
                        <label
                            for="type-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                            >Room Type</label
                        >

                        <!-- <select
                            id="type-filter"
                            v-model="typeFilter"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground capitalize focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                        >
                            <option value="">All Types</option>
                            <option
                                v-for="type in roomTypes"
                                :key="type"
                                :value="type"
                                class="capitalize"
                            >
                                {{ type }}
                            </option>
                        </select> -->

                        <Select v-model="typeFilter">
                            <SelectTrigger id="type-filter" class="w-full">
                                <SelectValue placeholder="All Types" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">All Types</SelectItem>
                                <SelectItem
                                    v-for="type in roomTypes"
                                    :key="type"
                                    :value="type"
                                >
                                    {{ capitalize(type) }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-3">
                    <button
                        @click="applyFilters"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                    >
                        Apply Filters
                    </button>
                    <button
                        @click="clearFilters"
                        class="inline-flex items-center justify-center rounded-md bg-muted px-4 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted/90 focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                    >
                        Clear
                    </button>
                </div>
            </div>

            <RoomStatusChart :status-summary="roomStatusSummary" />
        </div>

        <div
            class="overflow-hidden rounded-lg border border-border bg-card shadow-sm"
        >
            <div class="border-b border-border px-6 py-5">
                <h3 class="text-lg font-semibold text-foreground">Room List</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Showing {{ filteredRooms.length }} rooms from the current
                    data set.
                </p>
            </div>

            <div class="overflow-x-auto">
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
                                Property
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Type
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Capacity
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Rate
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Status
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-card">
                        <tr v-if="hasFetched && filteredRooms.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="mx-auto max-w-xl space-y-2">
                                    <p
                                        class="text-base font-semibold text-foreground"
                                    >
                                        No rooms found
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Try clearing the filters or select a
                                        different status, property, or room
                                        type.
                                    </p>
                                </div>
                            </td>
                        </tr>
                        <tr
                            v-for="room in filteredRooms"
                            :key="room.id"
                            class="hover:bg-muted/80"
                        >
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50 text-muted-foreground"
                                    >
                                        <svg
                                            class="h-5 w-5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                            />
                                        </svg>
                                    </div>
                                    <div>
                                        <div
                                            class="text-sm font-semibold text-foreground"
                                        >
                                            {{ room.room_number }}
                                        </div>
                                        <div
                                            class="text-sm text-muted-foreground"
                                        >
                                            Room {{ room.room_number }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{ room.property.name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground capitalize">
                                    {{ room.type }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{ room.capacity }} guests
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{ formatCurrency(room.rate) }}
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    per night
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    :class="[
                                        'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                                        getStatusColor(room.status),
                                    ]"
                                >
                                    {{
                                        room.status.charAt(0).toUpperCase() +
                                        room.status.slice(1)
                                    }}
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-sm font-medium whitespace-nowrap"
                            >
                                <div class="flex flex-wrap gap-4 text-sm">
                                    <Link
                                        :href="`/rooms/${room.id}`"
                                        class="text-blue-500 hover:text-blue-400"
                                        >View</Link
                                    >
                                    <Link
                                        :href="`/rooms/${room.id}/edit`"
                                        class="text-indigo-500 hover:text-indigo-400"
                                        >Edit</Link
                                    >
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                class="flex flex-col gap-4 border-t border-border bg-card px-6 py-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <!-- <div class="text-sm text-muted-foreground">
                    Showing {{ props.rooms.data.length }} of
                    {{ props.rooms.total }} rooms
                </div> -->
                <p class="text-sm text-muted-foreground">
                    Page {{ props.rooms.current_page }} of
                    {{ props.rooms.last_page }}
                </p>
                <nav
                    class="flex flex-wrap items-center gap-2"
                    aria-label="Pagination"
                >
                    <button
                        :disabled="props.rooms.current_page === 1"
                        @click="goToPage(props.rooms.current_page - 1)"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Previous
                    </button>

                    <template v-for="item in pageNumbers" :key="item">
                        <span
                            v-if="
                                item === 'start-ellipsis' ||
                                item === 'end-ellipsis'
                            "
                            class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-muted-foreground"
                        >
                            ...
                        </span>
                        <button
                            v-else
                            @click="goToPage(Number(item))"
                            :class="[
                                'inline-flex items-center justify-center rounded-md border px-3 py-2 text-sm font-medium transition',
                                item === props.rooms.current_page
                                    ? 'border-blue-500 bg-blue-50 text-blue-600'
                                    : 'border-border bg-background text-foreground hover:bg-muted',
                            ]"
                        >
                            {{ item }}
                        </button>
                    </template>

                    <button
                        :disabled="
                            props.rooms.current_page === props.rooms.last_page
                        "
                        @click="goToPage(props.rooms.current_page + 1)"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Next
                    </button>
                </nav>
            </div>
        </div>
    </div>
</template>
