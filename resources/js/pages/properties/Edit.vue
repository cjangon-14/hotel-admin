<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Input } from '@/components/ui/input';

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
}

interface Props {
    property: Property;
}

const props = defineProps<Props>();

const form = useForm({
    name: props.property.name,
    address: props.property.address,
    city: props.property.city,
    state: props.property.state,
    postal_code: props.property.postal_code,
    phone: props.property.phone,
    total_rooms: props.property.total_rooms,
    active: props.property.active,
});

const errors = ref<Record<string, string>>({});

function submit() {
    form.put(`/properties/${props.property.id}`, {
        onError: (err) => {
            errors.value = err as Record<string, string>;
        },
    });
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Properties',
                href: '/properties',
            },
            {
                title: 'Edit',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-foreground">
                    Edit Property
                </h2>
                <p class="text-sm text-muted-foreground">
                    Update property details.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label
                            for="name"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Property Name
                        </label>
                        <Input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="e.g., Hotel Downtown"
                            :class="{
                                'border-red-500': errors.name,
                            }"
                        />
                        <p v-if="errors.name" class="mt-1 text-sm text-red-500">
                            {{ errors.name }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="phone"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Phone
                        </label>
                        <Input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            placeholder="e.g., +1 (555) 123-4567"
                            :class="{
                                'border-red-500': errors.phone,
                            }"
                        />
                        <p v-if="errors.phone" class="mt-1 text-sm text-red-500">
                            {{ errors.phone }}
                        </p>
                    </div>
                </div>

                <div>
                    <label
                        for="address"
                        class="mb-2 block text-sm font-medium text-foreground"
                    >
                        Address
                    </label>
                    <Input
                        id="address"
                        v-model="form.address"
                        type="text"
                        placeholder="Street address"
                        :class="{
                            'border-red-500': errors.address,
                        }"
                    />
                    <p v-if="errors.address" class="mt-1 text-sm text-red-500">
                        {{ errors.address }}
                    </p>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    <div>
                        <label
                            for="city"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            City
                        </label>
                        <Input
                            id="city"
                            v-model="form.city"
                            type="text"
                            placeholder="City"
                            :class="{
                                'border-red-500': errors.city,
                            }"
                        />
                        <p v-if="errors.city" class="mt-1 text-sm text-red-500">
                            {{ errors.city }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="state"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            State
                        </label>
                        <Input
                            id="state"
                            v-model="form.state"
                            type="text"
                            placeholder="State"
                            :class="{
                                'border-red-500': errors.state,
                            }"
                        />
                        <p v-if="errors.state" class="mt-1 text-sm text-red-500">
                            {{ errors.state }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="postal_code"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Postal Code
                        </label>
                        <Input
                            id="postal_code"
                            v-model="form.postal_code"
                            type="text"
                            placeholder="ZIP code"
                            :class="{
                                'border-red-500': errors.postal_code,
                            }"
                        />
                        <p v-if="errors.postal_code" class="mt-1 text-sm text-red-500">
                            {{ errors.postal_code }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label
                            for="total_rooms"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Total Rooms
                        </label>
                        <Input
                            id="total_rooms"
                            v-model.number="form.total_rooms"
                            type="number"
                            min="1"
                            placeholder="Number of rooms"
                            :class="{
                                'border-red-500': errors.total_rooms,
                            }"
                        />
                        <p v-if="errors.total_rooms" class="mt-1 text-sm text-red-500">
                            {{ errors.total_rooms }}
                        </p>
                    </div>

                    <div>
                        <label
                            for="active"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Status
                        </label>
                        <select
                            id="active"
                            v-model="form.active"
                            class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring"
                        >
                            <option :value="true">Active</option>
                            <option :value="false">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center rounded-md bg-blue-600 px-6 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Changes' }}
                    </button>
                    <a
                        :href="`/properties/${property.id}`"
                        class="inline-flex items-center rounded-md border border-border bg-background px-6 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</template>
