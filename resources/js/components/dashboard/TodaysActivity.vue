<script setup lang="ts">
interface Booking {
    id: number;
    guest: {
        first_name: string;
        last_name: string;
    };
    room: {
        room_number: string;
    };
    check_in_date?: string;
    check_out_date?: string;
}

interface Props {
    arrivals: Booking[];
    departures: Booking[];
}

defineProps<Props>();
</script>

<template>
    <div class="rounded-lg border bg-card p-6 shadow-sm">
        <h3 class="text-lg font-semibold mb-4">Today's Activity</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Arrivals -->
            <div>
                <h4 class="font-medium text-green-600 mb-3">Arrivals ({{ arrivals.length }})</h4>
                <div class="space-y-2">
                    <div v-for="booking in arrivals" :key="booking.id"
                         class="flex justify-between items-center p-2 bg-green-50 rounded">
                        <span class="text-sm">
                            {{ booking.guest.first_name }} {{ booking.guest.last_name }}
                        </span>
                        <span class="text-xs text-muted-foreground">
                            Room {{ booking.room.room_number }}
                        </span>
                    </div>
                    <p v-if="arrivals.length === 0" class="text-sm text-muted-foreground">
                        No arrivals today
                    </p>
                </div>
            </div>

            <!-- Departures -->
            <div>
                <h4 class="font-medium text-blue-600 mb-3">Departures ({{ departures.length }})</h4>
                <div class="space-y-2">
                    <div v-for="booking in departures" :key="booking.id"
                         class="flex justify-between items-center p-2 bg-blue-50 rounded">
                        <span class="text-sm">
                            {{ booking.guest.first_name }} {{ booking.guest.last_name }}
                        </span>
                        <span class="text-xs text-muted-foreground">
                            Room {{ booking.room.room_number }}
                        </span>
                    </div>
                    <p v-if="departures.length === 0" class="text-sm text-muted-foreground">
                        No departures today
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
