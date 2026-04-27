<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Booking {
    id: number;
    guest: {
        first_name: string;
        last_name: string;
    };
    room: {
        room_number: string;
    };
    check_in_date: string;
    status: string;
    created_at: string;
}

interface Props {
    bookings: Booking[];
}

defineProps<Props>();

function formatStatus(status: string) {
  return status
    .split('_')
    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
    .join(' ');
}

function formatDate(dateString: string) {
  const date = new Date(dateString);

  if (Number.isNaN(date.valueOf())) {
    return dateString;
  }

  return new Intl.DateTimeFormat('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
  }).format(date);
}


</script>

<template>
    <div class="rounded-lg border bg-card p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Recent Bookings</h3>
            <Link href="/bookings" class="text-sm text-blue-600 hover:text-blue-800">
                View all
            </Link>
        </div>
        <div class="space-y-3">
            <div v-for="booking in bookings" :key="booking.id"
                 class="flex items-center justify-between p-3 rounded-lg bg-muted/50">
                <div>
                    <p class="font-medium">
                        {{ booking.guest.first_name }} {{ booking.guest.last_name }}
                    </p>
                    <p class="text-sm text-muted-foreground">
                        Room {{ booking.room.room_number }} • {{ formatDate(booking.check_in_date) }}
                    </p>
                </div>
                <span :class="[
                    'px-2 py-1 text-xs rounded-full font-semibold',
                    booking.status === 'confirmed' ? 'bg-green-100 text-green-800 ' :
                    booking.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                    booking.status === 'checked_in' ? 'bg-blue-100 text-blue-800' :
                    booking.status === 'checked_out' ? 'bg-slate-100 text-slate-800' :
                    booking.status === 'cancelled' ? 'bg-red-100 text-red-800' :
                    'bg-gray-100 text-gray-800'
                ]">
                    {{ formatStatus(booking.status) }}
                </span>
            </div>
        </div>
    </div>
</template>
