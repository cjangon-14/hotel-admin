<script setup lang="ts">
import { useForm, router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';
import { Input } from '@/components/ui/input';

interface Guest {
    id: number;
    name: string;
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
    guests: Guest[];
    rooms: Room[];
}

const props = defineProps<Props>();

const form = useForm({
    guest_id: String(props.booking.guest.id),
    room_id: String(props.booking.room.id),
    check_in_date: props.booking.check_in_date,
    check_out_date: props.booking.check_out_date,
    total_guests: props.booking.total_guests,
    status: props.booking.status,
    notes: props.booking.notes || '',
});

const guestName = ref(props.booking.guest.name);

watch(guestName, (newValue) => {
    const matchingGuest = props.guests.find(
        (guest) => guest.name.toLowerCase() === newValue.toLowerCase().trim(),
    );

    form.guest_id = matchingGuest ? String(matchingGuest.id) : '';
});

const bookingStatuses = ['confirmed', 'checked_in', 'checked_out', 'cancelled'];

const selectedRoom = computed(() =>
    props.rooms.find((room) => String(room.id) === String(form.room_id)),
);

const capacityMessage = computed(() => {
    if (!selectedRoom.value) {
        return 'Select a room to check capacity.';
    }

    return `Room capacity: ${selectedRoom.value.capacity} guests`;
});

const isCapacityValid = computed(() => {
    if (!selectedRoom.value) {
        return true;
    }

    return form.total_guests <= selectedRoom.value.capacity;
});

function submit() {
    if (!isCapacityValid.value && selectedRoom.value) {
        form.setError(
            'total_guests',
            `Guest party size exceeds selected room capacity (${selectedRoom.value.capacity})`,
        );

        return;
    }

    form.put(`/bookings/${props.booking.id}`, {
        onSuccess: () => {
            router.visit('/bookings');
        },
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
                title: 'Edit Booking',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center gap-4">
            <button
                @click="router.visit('/bookings')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Bookings
            </button>
        </div>

        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">Edit Booking {{ props.booking.id }}</h1>
                <p class="text-muted-foreground">Update the booking details and make sure the guest count fits the room capacity.</p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="guest_name" class="block text-sm font-medium text-foreground mb-2">
                            Guest <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="guest_name"
                            type="text"
                            v-model="guestName"
                            list="guest-options"
                            class="w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring"
                            placeholder="Search guest"
                        />
                        <datalist id="guest-options">
                            <option
                                v-for="guest in props.guests"
                                :key="guest.id"
                                :value="guest.name"
                            />
                        </datalist>
                        <p v-if="form.errors.guest_id" class="mt-1 text-sm text-red-500">{{ form.errors.guest_id }}</p>
                    </div>

                    <div>
                        <label for="room_id" class="block text-sm font-medium text-foreground mb-2">
                            Room <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="room_id"
                            v-model="form.room_id"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.room_id ? 'border-red-500' : 'border-border',
                            ]"
                        >
                            <option value="">Select a room</option>
                            <option
                                v-for="room in props.rooms"
                                :key="room.id"
                                :value="room.id"
                            >
                                {{ room.room_number }} — {{ room.property.name }} ({{ room.capacity }} guests)
                            </option>
                        </select>
                        <p class="mt-1 text-sm text-muted-foreground">{{ capacityMessage }}</p>
                        <p v-if="form.errors.room_id" class="mt-1 text-sm text-red-500">{{ form.errors.room_id }}</p>
                    </div>

                    <div>
                        <label for="check_in_date" class="block text-sm font-medium text-foreground mb-2">
                            Check-in Date <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="check_in_date"
                            type="date"
                            v-model="form.check_in_date"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.check_in_date ? 'border-red-500' : 'border-border',
                            ]"
                        />
                        <p v-if="form.errors.check_in_date" class="mt-1 text-sm text-red-500">{{ form.errors.check_in_date }}</p>
                    </div>

                    <div>
                        <label for="check_out_date" class="block text-sm font-medium text-foreground mb-2">
                            Check-out Date <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="check_out_date"
                            type="date"
                            v-model="form.check_out_date"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.check_out_date ? 'border-red-500' : 'border-border',
                            ]"
                        />
                        <p v-if="form.errors.check_out_date" class="mt-1 text-sm text-red-500">{{ form.errors.check_out_date }}</p>
                    </div>

                    <div>
                        <label for="total_guests" class="block text-sm font-medium text-foreground mb-2">
                            Total Guests <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="total_guests"
                            type="number"
                            min="1"
                            v-model.number="form.total_guests"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.total_guests ? 'border-red-500' : 'border-border',
                            ]"
                        />
                        <p class="mt-1 text-sm text-muted-foreground">Enter the total number of guests for this booking.</p>
                        <p v-if="form.errors.total_guests" class="mt-1 text-sm text-red-500">{{ form.errors.total_guests }}</p>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-foreground mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="status"
                            v-model="form.status"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.status ? 'border-red-500' : 'border-border',
                            ]"
                        >
                            <option v-for="status in bookingStatuses" :key="status" :value="status">
                                {{ status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ') }}
                            </option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-sm text-red-500">{{ form.errors.status }}</p>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-foreground mb-2">Notes</label>
                    <textarea
                        id="notes"
                        v-model="form.notes"
                        rows="4"
                        placeholder="Optional notes for this booking"
                        :class="[
                            'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                            form.errors.notes ? 'border-red-500' : 'border-border',
                        ]"
                    ></textarea>
                    <p v-if="form.errors.notes" class="mt-1 text-sm text-red-500">{{ form.errors.notes }}</p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="router.visit('/bookings')"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-4 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="form.processing">Saving...</span>
                        <span v-else>Save Booking</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
