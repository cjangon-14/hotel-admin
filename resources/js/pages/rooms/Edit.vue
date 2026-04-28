<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';

interface Room {
    id: number;
    property_id: number;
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
}

interface Property {
    id: number;
    name: string;
}

interface Props {
    room: Room;
    properties: Property[];
}

const props = defineProps<Props>();

const form = useForm({
    property_id: props.room.property_id.toString(),
    room_number: props.room.room_number,
    type: props.room.type,
    capacity: props.room.capacity,
    rate: props.room.rate,
    status: props.room.status,
    description: props.room.description || '',
    active: props.room.active,
});

const roomStatuses = ['clean', 'occupied', 'vacant', 'maintenance'];
const roomTypes = ['single', 'double', 'suite', 'deluxe', 'presidential'];

function submit() {
    form.put(`/rooms/${props.room.id}`, {
        onSuccess: () => {
            router.visit('/rooms');
        },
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
                title: 'Edit Room',
                href: '/rooms/edit',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center gap-4">
            <button
                @click="router.visit('/rooms')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Rooms
            </button>
        </div>

        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">Edit Room {{ room.room_number }}</h1>
                <p class="text-muted-foreground">Update room information and settings</p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <!-- Property -->
                    <div>
                        <label for="property_id" class="block text-sm font-medium text-foreground mb-2">
                            Property <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="property_id"
                            v-model="form.property_id"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.property_id ? 'border-red-500' : 'border-border'
                            ]"
                        >
                            <option value="">Select a property</option>
                            <option v-for="property in properties" :key="property.id" :value="property.id">
                                {{ property.name }}
                            </option>
                        </select>
                        <p v-if="form.errors.property_id" class="mt-1 text-sm text-red-500">
                            {{ form.errors.property_id }}
                        </p>
                    </div>

                    <!-- Room Number -->
                    <div>
                        <label for="room_number" class="block text-sm font-medium text-foreground mb-2">
                            Room Number <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="room_number"
                            v-model="form.room_number"
                            type="text"
                            placeholder="e.g., 101, A-201"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.room_number ? 'border-red-500' : 'border-border'
                            ]"
                        />
                        <p v-if="form.errors.room_number" class="mt-1 text-sm text-red-500">
                            {{ form.errors.room_number }}
                        </p>
                    </div>

                    <!-- Room Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-foreground mb-2">
                            Room Type <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="type"
                            v-model="form.type"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.type ? 'border-red-500' : 'border-border'
                            ]"
                        >
                            <option value="">Select room type</option>
                            <option v-for="type in roomTypes" :key="type" :value="type" class="capitalize">
                                {{ type.charAt(0).toUpperCase() + type.slice(1) }}
                            </option>
                        </select>
                        <p v-if="form.errors.type" class="mt-1 text-sm text-red-500">
                            {{ form.errors.type }}
                        </p>
                    </div>

                    <!-- Capacity -->
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-foreground mb-2">
                            Capacity <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="capacity"
                            v-model.number="form.capacity"
                            type="number"
                            min="1"
                            max="10"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.capacity ? 'border-red-500' : 'border-border'
                            ]"
                        />
                        <p class="mt-1 text-sm text-muted-foreground">Maximum number of guests</p>
                        <p v-if="form.errors.capacity" class="mt-1 text-sm text-red-500">
                            {{ form.errors.capacity }}
                        </p>
                    </div>

                    <!-- Rate -->
                    <div>
                        <label for="rate" class="block text-sm font-medium text-foreground mb-2">
                            Rate per Night <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">$</span>
                            <input
                                id="rate"
                                v-model.number="form.rate"
                                type="number"
                                min="0"
                                step="0.01"
                                placeholder="0.00"
                                class="w-full rounded-lg border border-border bg-background pl-8 pr-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring"
                                :class="{ 'border-red-500': form.errors.rate }"
                            />
                        </div>
                        <p v-if="form.errors.rate" class="mt-1 text-sm text-red-500">
                            {{ form.errors.rate }}
                        </p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-foreground mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="status"
                            v-model="form.status"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.status ? 'border-red-500' : 'border-border'
                            ]"
                        >
                            <option v-for="status in roomStatuses" :key="status" :value="status" class="capitalize">
                                {{ status.charAt(0).toUpperCase() + status.slice(1) }}
                            </option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-sm text-red-500">
                            {{ form.errors.status }}
                        </p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-foreground mb-2">
                        Description
                    </label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="3"
                        placeholder="Optional room description..."
                        :class="[
                            'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                            form.errors.description ? 'border-red-500' : 'border-border'
                        ]"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-500">
                        {{ form.errors.description }}
                    </p>
                </div>

                <!-- Active -->
                <div class="flex items-center">
                    <input
                        id="active"
                        v-model="form.active"
                        type="checkbox"
                        class="h-4 w-4 rounded border-border text-blue-600 focus:ring-blue-500"
                    />
                    <label for="active" class="ml-2 block text-sm text-foreground">
                        Room is active and available for booking
                    </label>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="router.visit('/rooms')"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-4 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="form.processing">Updating...</span>
                        <span v-else>Update Room</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
