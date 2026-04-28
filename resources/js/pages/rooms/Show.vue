<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { ArrowLeft, Edit, Calendar, Users, DollarSign, Home, CheckCircle, AlertTriangle } from 'lucide-vue-next';
import { computed } from 'vue';

interface Room {
    id: number;
    room_number: string;
    type: string;
    capacity: number;
    rate: number;
    status: string;
    description: string | null;
    active: boolean;
    property: {
        id: number;
        name: string;
    };
    bookings?: Array<{
        id: number;
        check_in_date: string;
        check_out_date: string;
        status: string;
        total_price: number;
        guest: {
            id: number;
            name: string;
        };
    }>;
    housekeepingTasks?: Array<{
        id: number;
        task_type: string;
        status: string;
        scheduled_date: string;
        completed_at: string | null;
        staff: {
            id: number;
            name: string;
        } | null;
    }>;
}

interface Props {
    room: Room;
}

const props = defineProps<Props>();

const recentBookings = computed(() => {
    if (!props.room.bookings) {
        return [];
    }

    return [...props.room.bookings]
        .sort((a, b) => new Date(b.check_in_date).getTime() - new Date(a.check_in_date).getTime())
        .slice(0, 5);
});

const upcomingBookings = computed(() => {
    if (!props.room.bookings) {
        return [];
    }

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    return [...props.room.bookings]
        .filter(booking => new Date(booking.check_in_date) >= today && booking.status === 'confirmed')
        .sort((a, b) => new Date(a.check_in_date).getTime() - new Date(b.check_in_date).getTime())
        .slice(0, 3);
});

const recentTasks = computed(() => {
    if (!props.room.housekeepingTasks) {
        return [];
    }

    return [...props.room.housekeepingTasks]
        .sort((a, b) => new Date(b.scheduled_date).getTime() - new Date(a.scheduled_date).getTime())
        .slice(0, 5);
});

function getStatusColor(status: string): string {
    const colors = {
        clean: 'bg-emerald-100 text-emerald-800',
        occupied: 'bg-red-100 text-red-800',
        vacant: 'bg-sky-100 text-sky-800',
        maintenance: 'bg-amber-100 text-amber-800',
        confirmed: 'bg-blue-100 text-blue-800',
        checked_in: 'bg-green-100 text-green-800',
        checked_out: 'bg-gray-100 text-gray-800',
        cancelled: 'bg-red-100 text-red-800',
        pending: 'bg-yellow-100 text-yellow-800',
        completed: 'bg-green-100 text-green-800',
    };

    return colors[status as keyof typeof colors] || 'bg-muted text-muted-foreground';
}

function formatCurrency(amount: number): string {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(amount);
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
                title: 'Rooms',
                href: '/rooms',
            },
            {
                title: 'Room Details',
                href: '/rooms/show',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button
                    @click="router.visit('/rooms')"
                    class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
                >
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    Back to Rooms
                </button>
            </div>
            <Link
                :href="`/rooms/${room.id}/edit`"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                <Edit class="mr-2 h-4 w-4" />
                Edit Room
            </Link>
        </div>

        <!-- Room Overview -->
        <div class="grid gap-6 md:grid-cols-3">
            <!-- Room Details Card -->
            <div class="rounded-lg border border-border bg-card p-6 shadow-sm md:col-span-2">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-foreground">Room {{ room.room_number }}</h1>
                        <p class="text-muted-foreground">{{ room.property.name }}</p>
                    </div>
                    <span :class="[
                        'inline-flex rounded-full px-3 py-1 text-sm font-semibold',
                        getStatusColor(room.status)
                    ]">
                        {{ room.status.charAt(0).toUpperCase() + room.status.slice(1) }}
                    </span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <Home class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground capitalize">{{ room.type }}</p>
                            <p class="text-xs text-muted-foreground">Room Type</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <Users class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ room.capacity }} guests</p>
                            <p class="text-xs text-muted-foreground">Capacity</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <DollarSign class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ formatCurrency(room.rate) }}</p>
                            <p class="text-xs text-muted-foreground">Per Night</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <CheckCircle class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ room.active ? 'Active' : 'Inactive' }}</p>
                            <p class="text-xs text-muted-foreground">Status</p>
                        </div>
                    </div>
                </div>

                <div v-if="room.description" class="mt-4">
                    <h3 class="text-sm font-medium text-foreground mb-2">Description</h3>
                    <p class="text-sm text-muted-foreground">{{ room.description }}</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-foreground mb-4">Quick Stats</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground">Total Bookings</span>
                        <span class="text-sm font-medium text-foreground">{{ room.bookings?.length || 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground">Upcoming</span>
                        <span class="text-sm font-medium text-foreground">{{ upcomingBookings?.length || 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground">Housekeeping Tasks</span>
                        <span class="text-sm font-medium text-foreground">{{ room.housekeepingTasks?.length || 0 }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings and Tasks -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Recent Bookings -->
            <div class="rounded-lg border border-border bg-card shadow-sm">
                <div class="px-6 py-5 border-b border-border">
                    <h3 class="text-lg font-semibold text-foreground">Recent Bookings</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Latest booking activity for this room</p>
                </div>

                <div class="p-6">
                    <div v-if="recentBookings.length === 0" class="text-center py-8">
                        <Calendar class="mx-auto h-12 w-12 text-muted-foreground/50" />
                        <p class="mt-2 text-sm text-muted-foreground">No bookings found</p>
                    </div>

                    <div v-else class="space-y-4">
                        <div v-for="booking in recentBookings" :key="booking.id" class="flex items-center justify-between p-4 rounded-lg border border-border">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                                    <Users class="h-5 w-5 text-muted-foreground" />
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-foreground">{{ booking.guest.name }}</p>
                                    <p class="text-xs text-muted-foreground">
                                        {{ formatDate(booking.check_in_date) }} - {{ formatDate(booking.check_out_date) }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span :class="[
                                    'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                                    getStatusColor(booking.status)
                                ]">
                                    {{ booking.status.replace('_', ' ').charAt(0).toUpperCase() + booking.status.replace('_', ' ').slice(1) }}
                                </span>
                                <p class="text-xs text-muted-foreground mt-1">{{ formatCurrency(booking.total_price) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Housekeeping Tasks -->
            <div class="rounded-lg border border-border bg-card shadow-sm">
                <div class="px-6 py-5 border-b border-border">
                    <h3 class="text-lg font-semibold text-foreground">Housekeeping Tasks</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Maintenance and cleaning schedule</p>
                </div>

                <div class="p-6">
                    <div v-if="recentTasks.length === 0" class="text-center py-8">
                        <CheckCircle class="mx-auto h-12 w-12 text-muted-foreground/50" />
                        <p class="mt-2 text-sm text-muted-foreground">No housekeeping tasks</p>
                    </div>

                    <div v-else class="space-y-4">
                        <div v-for="task in recentTasks" :key="task.id" class="flex items-center justify-between p-4 rounded-lg border border-border">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                                    <AlertTriangle class="h-5 w-5 text-muted-foreground" />
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-foreground capitalize">{{ task.task_type.replace('_', ' ') }}</p>
                                    <p class="text-xs text-muted-foreground">{{ formatDate(task.scheduled_date) }}</p>
                                    <p v-if="task.staff" class="text-xs text-muted-foreground">by {{ task.staff.name }}</p>
                                </div>
                            </div>
                            <span :class="[
                                'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                                getStatusColor(task.status)
                            ]">
                                {{ task.status.charAt(0).toUpperCase() + task.status.slice(1) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Bookings -->
        <div v-if="upcomingBookings.length > 0" class="rounded-lg border border-border bg-card shadow-sm">
            <div class="px-6 py-5 border-b border-border">
                <h3 class="text-lg font-semibold text-foreground">Upcoming Bookings</h3>
                <p class="mt-1 text-sm text-muted-foreground">Confirmed reservations for this room</p>
            </div>

            <div class="p-6">
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="booking in upcomingBookings" :key="booking.id" class="p-4 rounded-lg border border-border">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-foreground">{{ booking.guest.name }}</span>
                            <span :class="[
                                'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                                getStatusColor(booking.status)
                            ]">
                                {{ booking.status.charAt(0).toUpperCase() + booking.status.slice(1) }}
                            </span>
                        </div>
                        <p class="text-sm text-muted-foreground">
                            {{ formatDate(booking.check_in_date) }} - {{ formatDate(booking.check_out_date) }}
                        </p>
                        <p class="text-sm font-medium text-foreground mt-1">{{ formatCurrency(booking.total_price) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
