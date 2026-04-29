<script setup lang="ts">
import { useForm, router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    date_of_birth: '',
    id_number: '',
    notes: '',
});

function submit() {
    form.post('/guests', {
        onSuccess: () => {
            router.visit('/guests');
        },
    });
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Guests',
                href: '/guests',
            },
            {
                title: 'Create Guest',
                href: '/guests/create',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center gap-4">
            <button
                @click="router.visit('/guests')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Guests
            </button>
        </div>

        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">Add New Guest</h1>
                <p class="text-muted-foreground">
                    Enter guest information to create a new guest record.
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <!-- First Name -->
                    <div>
                        <label
                            for="first_name"
                            class="block text-sm font-medium text-foreground mb-2"
                        >
                            First Name <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="first_name"
                            v-model="form.first_name"
                            type="text"
                            placeholder="John"
                            :class="
                                form.errors.first_name ? 'border-red-500' : ''
                            "
                        />
                        <p
                            v-if="form.errors.first_name"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.first_name }}
                        </p>
                    </div>

                    <!-- Last Name -->
                    <div>
                        <label
                            for="last_name"
                            class="block text-sm font-medium text-foreground mb-2"
                        >
                            Last Name <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="last_name"
                            v-model="form.last_name"
                            type="text"
                            placeholder="Doe"
                            :class="
                                form.errors.last_name ? 'border-red-500' : ''
                            "
                        />
                        <p
                            v-if="form.errors.last_name"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.last_name }}
                        </p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label
                            for="email"
                            class="block text-sm font-medium text-foreground mb-2"
                        >
                            Email <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="john@example.com"
                            :class="form.errors.email ? 'border-red-500' : ''"
                        />
                        <p
                            v-if="form.errors.email"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.email }}
                        </p>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label
                            for="phone"
                            class="block text-sm font-medium text-foreground mb-2"
                        >
                            Phone
                        </label>
                        <Input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            placeholder="+1 (555) 123-4567"
                            :class="form.errors.phone ? 'border-red-500' : ''"
                        />
                        <p
                            v-if="form.errors.phone"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.phone }}
                        </p>
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label
                            for="date_of_birth"
                            class="block text-sm font-medium text-foreground mb-2"
                        >
                            Date of Birth
                        </label>
                        <Input
                            id="date_of_birth"
                            v-model="form.date_of_birth"
                            type="date"
                            :class="
                                form.errors.date_of_birth
                                    ? 'border-red-500'
                                    : ''
                            "
                        />
                        <p
                            v-if="form.errors.date_of_birth"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.date_of_birth }}
                        </p>
                    </div>

                    <!-- ID Number -->
                    <div>
                        <label
                            for="id_number"
                            class="block text-sm font-medium text-foreground mb-2"
                        >
                            ID/Passport Number
                        </label>
                        <Input
                            id="id_number"
                            v-model="form.id_number"
                            type="text"
                            placeholder="ABC123456"
                            :class="
                                form.errors.id_number ? 'border-red-500' : ''
                            "
                        />
                        <p
                            v-if="form.errors.id_number"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.id_number }}
                        </p>
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label
                            for="notes"
                            class="block text-sm font-medium text-foreground mb-2"
                        >
                            Notes
                        </label>
                        <textarea
                            id="notes"
                            v-model="form.notes"
                            placeholder="Add any additional notes about the guest..."
                            rows="3"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.notes
                                    ? 'border-red-500'
                                    : 'border-border',
                            ]"
                        />
                        <p
                            v-if="form.errors.notes"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.notes }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <Button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Guest' }}
                    </Button>
                    <button
                        type="button"
                        @click="router.visit('/guests')"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-4 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
                    >
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
