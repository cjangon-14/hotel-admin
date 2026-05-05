<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import {
    DateFormatter,
    getLocalTimeZone,
    parseDate,
    today,
} from '@internationalized/date';
import { ArrowLeft } from 'lucide-vue-next';
import { CalendarIcon } from 'lucide-vue-next';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import { Calendar } from '@/components/ui/calendar';
import { Input } from '@/components/ui/input';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { cn } from '@/lib/utils';

interface Staff {
    id: number;
    property_id: number;
    first_name: string;
    last_name: string;
    email: string;
    phone: string | null;
    role: string;
    status: string;
    hire_date: string;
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
    staff: Staff;
    properties: Property[];
}

const props = defineProps<Props>();

const df = new DateFormatter('en-US', { dateStyle: 'long' });

// Bridge for form.hire_date
const hireDateValue = computed({
    get: () => (form.hire_date ? parseDate(form.hire_date) : undefined),
    set: (val) => {
        form.hire_date = val ? val.toString() : '';
    },
});

const now = today(getLocalTimeZone());

const form = useForm({
    property_id: props.staff.property_id.toString(),
    full_name: `${props.staff.first_name} ${props.staff.last_name}`,
    email: props.staff.email,
    phone: props.staff.phone || '',
    role: props.staff.role,
    status: props.staff.status,
    hire_date: props.staff.hire_date.split('T')[0], // Format for date input
});

const staffStatuses = ['active', 'inactive', 'on_leave'];
const staffRoles = [
    'manager',
    'housekeeper',
    'receptionist',
    'maintenance',
    'chef',
    'server',
];

function submit() {
    form.put(`/staff/${props.staff.id}`, {
        onSuccess: () => {
            router.visit('/staff');
        },
    });
}

const humanize = (str: string) =>
    str
        .replace(/_/g, ' ')
        .split(' ')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Staff',
                href: '/staff',
            },
            {
                title: 'Edit Staff Member',
                href: '/staff/edit',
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
                @click="router.visit('/staff')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Staff
            </button>
        </div>

        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">
                    Edit Staff Member: {{ staff.first_name }}
                    {{ staff.last_name }}
                </h1>
                <p class="text-muted-foreground">
                    Update staff member information
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <!-- Property -->
                    <div>
                        <label
                            for="property_id"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Property <span class="text-red-500">*</span>
                        </label>
                        <Select v-model="form.property_id">
                            <SelectTrigger
                                id="property_id"
                                :class="[
                                    'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                    form.errors.property_id
                                        ? 'border-red-500'
                                        : 'border-border',
                                ]"
                            >
                                <SelectValue
                                    :placeholder="staff.property.name"
                                />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="property in properties"
                                    :key="property.id"
                                    :value="String(property.id)"
                                >
                                    {{ property.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <p
                            v-if="form.errors.property_id"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.property_id }}
                        </p>
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label
                            for="full_name"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="full_name"
                            v-model="form.full_name"
                            type="text"
                            placeholder="e.g., John Doe"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                form.errors.full_name
                                    ? 'border-red-500'
                                    : 'border-border',
                            ]"
                        />
                        <p
                            v-if="form.errors.full_name"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.full_name }}
                        </p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label
                            for="email"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Email <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="e.g., john.doe@example.com"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                form.errors.email
                                    ? 'border-red-500'
                                    : 'border-border',
                            ]"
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
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Phone
                        </label>
                        <Input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            placeholder="e.g., +1 (555) 123-4567"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                form.errors.phone
                                    ? 'border-red-500'
                                    : 'border-border',
                            ]"
                        />
                        <p
                            v-if="form.errors.phone"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.phone }}
                        </p>
                    </div>

                    <!-- Role -->
                    <div>
                        <label
                            for="role"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Role <span class="text-red-500">*</span>
                        </label>

                        <Select v-model="form.role">
                            <SelectTrigger
                                id="role"
                                :class="[
                                    'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                    form.errors.role
                                        ? 'border-red-500'
                                        : 'border-border',
                                ]"
                            >
                                <SelectValue
                                    :placeholder="humanize(staff.role)"
                                />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="role in staffRoles"
                                    :key="role"
                                    :value="role"
                                >
                                    {{ humanize(role) }}
                                </SelectItem>
                            </SelectContent>
                        </Select>

                        <p
                            v-if="form.errors.role"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.role }}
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
                                <SelectValue
                                    :placeholder="humanize(staff.status)"
                                />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="status in staffStatuses"
                                    :key="status"
                                    :value="status"
                                >
                                    {{ humanize(status) }}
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

                    <!-- Hire Date -->
                    <!-- <div>
                        <label
                            for="hire_date"
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Hire Date <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="hire_date"
                            v-model="form.hire_date"
                            type="date"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none',
                                form.errors.hire_date
                                    ? 'border-red-500'
                                    : 'border-border',
                            ]"
                        />
                        <p
                            v-if="form.errors.hire_date"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.hire_date }}
                        </p>
                    </div> -->

                    <div>
                        <label
                            class="mb-2 block text-sm font-medium text-foreground"
                        >
                            Hire Date <span class="text-red-500">*</span>
                        </label>

                        <Popover>
                            <PopoverTrigger as-child>
                                <Button
                                    variant="outline"
                                    :class="
                                        cn(
                                            'w-full justify-start text-left font-normal',
                                            !form.hire_date &&
                                                'text-muted-foreground',
                                            form.errors.hire_date &&
                                                'border-red-500',
                                        )
                                    "
                                >
                                    <CalendarIcon class="mr-2 h-4 w-4" />
                                    {{
                                        hireDateValue
                                            ? df.format(
                                                  hireDateValue.toDate(
                                                      getLocalTimeZone(),
                                                  ),
                                              )
                                            : 'Select hire date'
                                    }}
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent class="w-auto p-0">
                                <Calendar
                                    v-model="hireDateValue"
                                    :initial-focus="true"
                                    :default-placeholder="now"
                                    layout="month-and-year"
                                />
                            </PopoverContent>
                        </Popover>

                        <p
                            v-if="form.errors.hire_date"
                            class="mt-1 text-sm text-red-500"
                        >
                            {{ form.errors.hire_date }}
                        </p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="router.visit('/staff')"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-4 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="form.processing">Updating...</span>
                        <span v-else>Update Staff Member</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
