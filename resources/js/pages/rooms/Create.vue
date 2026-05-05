<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

interface Property {
    id: number;
    name: string;
}

interface Props {
    properties: Property[];
}

const props = defineProps<Props>();

const form = useForm({
    property_id: '',
    room_number: '',
    type: '',
    capacity: 2,
    rate: 0,
    status: 'vacant',
    description: '',
    active: true,
});

const propertyName = ref('');

watch(propertyName, (newValue) => {
    const matchingProperty = props.properties.find(
        (property) =>
            property.name.toLowerCase() === newValue.toLowerCase().trim(),
    );

    form.property_id = matchingProperty ? String(matchingProperty.id) : '';
});

const roomStatuses = ['clean', 'occupied', 'vacant', 'maintenance'];
const roomTypes = ['single', 'double', 'suite', 'deluxe', 'presidential'];

function submit() {
    form.post('/rooms', {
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
                title: 'Create Room',
                href: '/rooms/create',
            },
        ],
    },
});
</script>

<template>
    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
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
                <h1 class="text-2xl font-bold text-foreground">
                    Create New Room
                </h1>
                <p class="text-muted-foreground">
                    Add a new room to your property inventory
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <!-- Property -->
                    <div>
                        <label
                            for="property_name"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Property <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="property_name"
                            type="text"
                            v-model="propertyName"
                            list="property-options"
                            class="w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                            placeholder="Search property"
                        />
                        <datalist id="property-options">
                            <option
                                v-for="property in props.properties"
                                :key="property.id"
                                :value="property.name"
                            />
                        </datalist>
                        <p
                            v-if="form.errors.property_id"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.property_id }}
                        </p>
                    </div>

                    <!-- Room Number -->
                    <div>
                        <label
                            for="room_number"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Room Number <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="room_number"
                            v-model="form.room_number"
                            type="text"
                            placeholder="e.g., 101, A-201"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                form.errors.room_number
                                    ? 'border-red-500'
                                    : 'border-border',
                            ]"
                        />
                        <p
                            v-if="form.errors.room_number"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.room_number }}
                        </p>
                    </div>

                    <!-- Room Type -->
                    <div>
                        <label
                            for="type"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Room Type <span class="text-red-500">*</span>
                        </label>

                        <!-- <select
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
                        </select> -->

                        <Select v-model="form.type">
                            <SelectTrigger
                                id="type"
                                :class="[
                                    'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                    form.errors.type
                                        ? 'border-red-500'
                                        : 'border-border',
                                ]"
                            >
                                <SelectValue placeholder="Select room type" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">All Types</SelectItem>
                                <SelectItem
                                    v-for="type in roomTypes"
                                    :key="type"
                                    :value="type"
                                    class="capitalize"
                                >
                                    {{
                                        type.charAt(0).toUpperCase() +
                                        type.slice(1)
                                    }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <p
                            v-if="form.errors.type"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.type }}
                        </p>
                    </div>

                    <!-- Capacity -->
                    <div>
                        <label
                            for="capacity"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Capacity <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="capacity"
                            v-model.number="form.capacity"
                            type="number"
                            min="1"
                            max="10"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                form.errors.capacity
                                    ? 'border-red-500'
                                    : 'border-border',
                            ]"
                        />
                        <p class="mt-1 text-sm text-muted-foreground">
                            Maximum number of guests
                        </p>
                        <p
                            v-if="form.errors.capacity"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.capacity }}
                        </p>
                    </div>

                    <!-- Rate -->
                    <div>
                        <label
                            for="rate"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Rate per Night <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span
                                class="absolute top-1/2 left-3 -translate-y-1/2 text-muted-foreground"
                                >$</span
                            >
                            <Input
                                id="rate"
                                v-model.number="form.rate"
                                type="number"
                                min="0"
                                step="0.01"
                                placeholder="0.00"
                                class="w-full rounded-lg border border-border bg-background py-2 pr-3 pl-8 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                                :class="{ 'border-red-500': form.errors.rate }"
                            />
                        </div>
                        <p
                            v-if="form.errors.rate"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.rate }}
                        </p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label
                            for="status"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Status <span class="text-red-500">*</span>
                        </label>

                        <!-- <select
              id="status"
              v-model="form.status"
              :class="[
                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                form.errors.status ? 'border-red-500' : 'border-border',
              ]"
            >
              <option
                v-for="status in roomStatuses"
                :key="status"
                :value="status"
                class="capitalize"
              >
                {{ status.charAt(0).toUpperCase() + status.slice(1) }}
              </option>
            </select> -->

                        <Select v-model="form.status">
                            <SelectTrigger
                                id="status"
                                :class="[
                                    'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                    form.errors.status
                                        ? 'border-red-500'
                                        : 'border-border',
                                ]"
                            >
                                <SelectValue placeholder="Select room status" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all"
                                    >All Statuses</SelectItem
                                >
                                <SelectItem
                                    v-for="status in roomStatuses"
                                    :key="status"
                                    :value="status"
                                    class="capitalize"
                                >
                                    {{
                                        status.charAt(0).toUpperCase() +
                                        status.slice(1)
                                    }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <p
                            v-if="form.errors.status"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.status }}
                        </p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label
                        for="description"
                        class="mb-2 block text-sm font-medium text-foreground"
                    >
                        Description
                    </label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="3"
                        placeholder="Optional room description..."
                        :class="[
                            'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                            form.errors.description
                                ? 'border-red-500'
                                : 'border-border',
                        ]"
                    >
                    </textarea>
                    <p
                        v-if="form.errors.description"
                        class="mt-1 text-sm text-red-500"
                    >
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
                    <label
                        for="active"
                        class="ml-2 block text-sm text-foreground"
                    >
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
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="form.processing">Creating...</span>
                        <span v-else>Create Room</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
