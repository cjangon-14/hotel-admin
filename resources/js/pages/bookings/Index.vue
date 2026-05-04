<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { DateFormatter, getLocalTimeZone } from '@internationalized/date';
import { Calendar as CalendarIcon } from 'lucide-vue-next';
import type { DateRange } from 'radix-vue';
import { ref, computed, onMounted, watch } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { RangeCalendar } from '@/components/ui/range-calendar';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { cn } from '@/lib/utils';

interface Booking {
    id: number;
    guest: {
        id: number;
        name: string;
        email: string;
    };
    room: {
        id: number;
        room_number: string;
        property: {
            id: number;
            name: string;
        };
    };
    check_in_date: string;
    check_out_date: string;
    total_guests: number;
    status: string;
}

interface Guest {
    id: number;
    name: string;
}

interface Props {
    bookings: {
        data: Booking[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    guests: Guest[];
    rooms: Array<{
        id: number;
        room_number: string;
        property: {
            id: number;
            name: string;
        };
    }>;
    filters: {
        check_in_date?: string;
        check_out_date?: string;
        status?: string;
        guest_id?: string;
        room_id?: string;
    };
    bookingStatuses: string[];
}

const props = defineProps<Props>();

const checkInFilter = ref(props.filters.check_in_date || '');
const checkOutFilter = ref(props.filters.check_out_date || '');
const statusFilter = ref(props.filters.status || '');
const guestFilterId = ref(props.filters.guest_id || '');
const guestFilterQuery = ref(
    props.filters.guest_id
        ? props.guests.find(
              (guest) => String(guest.id) === props.filters.guest_id,
          )?.name || ''
        : '',
);
const roomFilterId = ref(props.filters.room_id || '');
const roomFilterQuery = ref(
    props.filters.room_id
        ? props.rooms.find(
              (room) => String(room.id) === props.filters.room_id,
          )
              ? `${props.rooms.find(
                    (room) => String(room.id) === props.filters.room_id,
                )?.room_number} — ${props.rooms.find(
                    (room) => String(room.id) === props.filters.room_id,
                )?.property.name}`
              : ''
        : '',
);
const hasFetched = ref(false);

watch(guestFilterQuery, (newValue) => {
    const matchingGuest = props.guests.find(
        (guest) => guest.name.toLowerCase() === newValue.toLowerCase().trim(),
    );

    guestFilterId.value = matchingGuest ? String(matchingGuest.id) : '';
});

watch(roomFilterQuery, (newValue) => {
    const matchingRoom = props.rooms.find(
        (room) =>
            `${room.room_number} — ${room.property.name}`.toLowerCase() ===
            newValue.toLowerCase().trim(),
    );

    roomFilterId.value = matchingRoom ? String(matchingRoom.id) : '';
});

onMounted(() => {
    hasFetched.value = true;
});

const pageNumbers = computed(() => {
    const pages: number[] = [];

    for (let page = 1; page <= props.bookings.last_page; page += 1) {
        pages.push(page);
    }

    return pages;
});

const activeBookings = computed(() => {
    return props.bookings.data.filter(
        (booking) => booking.status === 'checked_in',
    ).length;
});

const upcomingBookings = computed(() => {
    const today = new Date().toISOString().split('T')[0];

    return props.bookings.data.filter(
        (booking) =>
            booking.status === 'confirmed' && booking.check_in_date > today,
    ).length;
});

function applyFilters() {
    const params: Record<string, string> = {};

    if (checkInFilter.value) {
        params.check_in_date = checkInFilter.value;
    }

    if (checkOutFilter.value) {
        params.check_out_date = checkOutFilter.value;
    }

    if (statusFilter.value && statusFilter.value !== 'all') {
        params.status = statusFilter.value;
    }

    if (guestFilterId.value) {
        params.guest_id = guestFilterId.value;
    }

    if (roomFilterId.value) {
        params.room_id = roomFilterId.value;
    }

    router.get('/bookings', params, {
        preserveState: true,
        replace: true,
    });
}

function clearFilters() {
    checkInFilter.value = '';
    checkOutFilter.value = '';
    statusFilter.value = '';
    guestFilterId.value = '';
    guestFilterQuery.value = '';
    roomFilterId.value = '';
    roomFilterQuery.value = '';
    value.value = undefined;

    router.get(
        '/bookings',
        {},
        {
            preserveState: true,
            replace: true,
        },
    );
}

function goToPage(page: number) {
    const params: Record<string, string> = {};

    if (checkInFilter.value) {
        params.check_in_date = checkInFilter.value;
    }

    if (checkOutFilter.value) {
        params.check_out_date = checkOutFilter.value;
    }

    if (statusFilter.value && statusFilter.value !== 'all') {
        params.status = statusFilter.value;
    }

    if (guestFilterId.value) {
        params.guest_id = guestFilterId.value;
    }

    if (roomFilterId.value) {
        params.room_id = roomFilterId.value;
    }

    params.page = String(page);

    router.get('/bookings', params, {
        preserveState: true,
        replace: true,
    });
}

function deleteBooking(id: number) {
    if (!confirm('Are you sure you want to delete this booking?')) {
        return;
    }

    router.delete(`/bookings/${id}`, {
        preserveState: false,
        replace: true,
    });
}

function getStatusColor(status: string): string {
    const colors = {
        confirmed: 'bg-blue-100 text-blue-800',
        checked_in: 'bg-green-100 text-green-800',
        checked_out: 'bg-gray-100 text-gray-800',
        cancelled: 'bg-red-100 text-red-800',
        pending: 'bg-yellow-100 text-yellow-800',
    };

    return (
        colors[status as keyof typeof colors] ||
        'bg-muted text-muted-foreground'
    );
}

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}

function formatStatus(status: string) {
    return status
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Bookings',
                href: '/bookings',
            },
        ],
    },
});

const df = new DateFormatter('en-US', {
    dateStyle: 'medium',
});

// Initialize empty on first load
const value = ref<DateRange | undefined>();

// Watch the date range and update filters
watch(
    value,
    (newValue) => {
        if (newValue?.start) {
            checkInFilter.value = newValue.start.toString();
        }

        if (newValue?.end) {
            checkOutFilter.value = newValue.end.toString();
        }
    },
    { deep: true },
);

const capitalize = (str: string) => str.charAt(0).toUpperCase() + str.slice(1);
</script>

<template>
    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="grid gap-4 xl:grid-cols-[1.6fr_1fr]">
            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-foreground">
                            Booking Filters
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Search bookings by dates, status, or guest.
                        </p>
                    </div>
                    <Link
                        href="/bookings/create"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                    >
                        + Add Booking
                    </Link>
                </div>

                <div class="grid gap-4 md:grid-cols-4">
                    <!-- <div>
                        <label
                            for="check-in-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                            >Check-in Date</label
                        >
                        <input
                            id="check-in-filter"
                            type="date"
                            v-model="checkInFilter"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                        />
                    </div>
                    <div>
                        <label
                            for="check-out-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                            >Check-out Date</label
                        >
                        <input
                            id="check-out-filter"
                            type="date"
                            v-model="checkOutFilter"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                        />
                    </div> -->

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-muted-foreground"
                            >Select Dates</label
                        >
                        <div :class="cn('grid gap-2', $attrs.class ?? '')">
                            <Popover>
                                <PopoverTrigger as-child>
                                    <Button
                                        id="date"
                                        variant="outline"
                                        :class="
                                            cn(
                                                'w-full justify-start px-3 text-left font-normal',
                                                !value?.start &&
                                                    'text-muted-foreground',
                                            )
                                        "
                                    >
                                        <CalendarIcon class="mr-2 h-4 w-4" />
                                        <template v-if="value?.start">
                                            <template v-if="value?.end">
                                                {{
                                                    df.format(
                                                        value.start.toDate(
                                                            getLocalTimeZone(),
                                                        ),
                                                    )
                                                }}
                                                -
                                                {{
                                                    df.format(
                                                        value.end.toDate(
                                                            getLocalTimeZone(),
                                                        ),
                                                    )
                                                }}
                                            </template>
                                            <template v-else>
                                                {{
                                                    df.format(
                                                        value.start.toDate(
                                                            getLocalTimeZone(),
                                                        ),
                                                    )
                                                }}
                                            </template>
                                        </template>
                                        <template v-else>
                                            Pick a date
                                        </template>
                                    </Button>
                                </PopoverTrigger>
                                <PopoverContent
                                    class="w-auto p-0"
                                    align="start"
                                >
                                    <RangeCalendar
                                        v-model="value"
                                        initial-focus
                                        :number-of-months="2"
                                    />
                                </PopoverContent>
                            </Popover>
                        </div>
                    </div>
                    <div>
                        <label
                            for="status-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                        >
                            Status
                        </label>
                        <!-- <select
                            id="status-filter"
                            v-model="statusFilter"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                        >
                            <option value="">All Statuses</option>
                            <option
                                v-for="status in bookingStatuses"
                                :key="status"
                                :value="status"
                            >
                                {{
                                    status.charAt(0).toUpperCase() +
                                    status.slice(1)
                                }}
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
                                    v-for="status in bookingStatuses"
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
                            for="guest-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                            >Guest</label
                        >

                        <Input
                            id="guest-filter"
                            type="text"
                            v-model="guestFilterQuery"
                            list="guest-filter-options"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                            placeholder="Search guest"
                        />
                        <datalist id="guest-filter-options">
                            <option
                                v-for="guest in guests"
                                :key="guest.id"
                                :value="guest.name"
                            />
                        </datalist>
                    </div>

                    <div>
                        <label
                            for="room-filter"
                            class="mb-2 block text-sm font-medium text-muted-foreground"
                            >Room</label
                        >
                        <Input
                            id="room-filter"
                            type="text"
                            v-model="roomFilterQuery"
                            list="room-filter-options"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                            placeholder="Search room"
                        />
                        <datalist id="room-filter-options">
                            <option
                                v-for="room in props.rooms"
                                :key="room.id"
                                :value="`${room.room_number} — ${room.property.name}`"
                            />
                        </datalist>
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

            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-semibold text-foreground">
                    Booking Summary
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground"
                            >Total Bookings</span
                        >
                        <span class="font-semibold">{{ bookings.total }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground"
                            >Active</span
                        >
                        <span class="font-semibold">{{ activeBookings }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground"
                            >Upcoming</span
                        >
                        <span class="font-semibold">{{
                            upcomingBookings
                        }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="overflow-hidden rounded-lg border border-border bg-card shadow-sm"
        >
            <div class="border-b border-border px-6 py-5">
                <h3 class="text-lg font-semibold text-foreground">
                    Booking List
                </h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Showing {{ bookings.data.length }} of
                    {{ bookings.total }} bookings.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border">
                    <thead class="bg-muted">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Guest
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Room
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Check-in
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Check-out
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Party Size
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
                        <tr v-if="hasFetched && bookings.data.length === 0">
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="mx-auto max-w-xl space-y-2">
                                    <p
                                        class="text-base font-semibold text-foreground"
                                    >
                                        No bookings found
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Try clearing the filters or select a
                                        different date range, status, or guest.
                                    </p>
                                </div>
                            </td>
                        </tr>
                        <tr
                            v-for="booking in bookings.data"
                            :key="booking.id"
                            class="hover:bg-muted/80"
                        >
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div
                                    class="text-sm font-semibold text-foreground"
                                >
                                    {{ booking.guest.name }}
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    {{ booking.guest.email }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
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
                                    {{ booking.total_guests }}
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
                            <td
                                class="px-6 py-4 text-sm font-medium whitespace-nowrap"
                            >
                                <div class="flex flex-wrap gap-4 text-sm">
                                    <Link
                                        :href="`/bookings/${booking.id}`"
                                        class="text-blue-500 hover:text-blue-400"
                                        >View</Link
                                    >
                                    <Link
                                        :href="`/bookings/${booking.id}/edit`"
                                        class="text-indigo-500 hover:text-indigo-400"
                                        >Edit</Link
                                    >
                                    <button
                                        @click.prevent="deleteBooking(booking.id)"
                                        class="text-red-500 hover:text-red-400"
                                    >
                                        Delete
                                    </button>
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
                    Showing {{ bookings.from }} to {{ bookings.to }} of
                    {{ bookings.total }} bookings
                </div> -->
                <p class="text-sm text-muted-foreground">
                    Page {{ bookings.current_page }} of
                    {{ bookings.last_page }}
                </p>
                <nav
                    class="flex flex-wrap items-center gap-2"
                    aria-label="Pagination"
                >
                    <button
                        :disabled="!bookings.prev_page_url"
                        @click="goToPage(bookings.current_page - 1)"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Previous
                    </button>

                    <button
                        v-for="page in pageNumbers"
                        :key="page"
                        @click="goToPage(page)"
                        :class="[
                            'inline-flex items-center justify-center rounded-md border px-3 py-2 text-sm font-medium transition',
                            page === bookings.current_page
                                ? 'border-blue-600 bg-blue-600 text-white'
                                : 'border-border bg-background text-foreground hover:bg-muted',
                        ]"
                    >
                        {{ page }}
                    </button>

                    <button
                        :disabled="!bookings.next_page_url"
                        @click="goToPage(bookings.current_page + 1)"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Next
                    </button>
                </nav>
            </div>
        </div>
    </div>
</template>
