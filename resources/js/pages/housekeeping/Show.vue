<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Edit } from 'lucide-vue-next';

interface Room {
    id: number;
    room_number: string;
    property: {
        id: number;
        name: string;
    };
}

interface Staff {
    id: number;
    first_name: string;
    last_name: string;
}

interface HousekeepingTask {
    id: number;
    room: Room;
    staff: Staff | null;
    task_type: string;
    priority: string;
    status: string;
    description: string | null;
    completed_at: string | null;
    created_at: string;
}

interface Props {
    task: HousekeepingTask;
}

const props = defineProps<Props>();

function getStatusColor(status: string): string {
    const colors: Record<string, string> = {
        pending: 'bg-yellow-100 text-yellow-800',
        in_progress: 'bg-blue-100 text-blue-800',
        completed: 'bg-green-100 text-green-800',
    };

    return colors[status] || 'bg-muted text-muted-foreground';
}

function getPriorityColor(priority: string): string {
    const colors: Record<string, string> = {
        low: 'bg-green-100 text-green-800',
        medium: 'bg-blue-100 text-blue-800',
        high: 'bg-orange-100 text-orange-800',
        urgent: 'bg-red-100 text-red-800',
    };

    return colors[priority] || 'bg-muted text-muted-foreground';
}

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}

function formatDateTime(date: string): string {
    return new Date(date).toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function formatStatus(status: string): string {
    return status
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function getStaffName(staff: Staff | null): string {
    if (!staff) {
        return 'Unassigned';
    }

    return `${staff.first_name} ${staff.last_name}`;
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Housekeeping',
                href: '/housekeeping',
            },
            {
                title: 'Task Details',
            },
        ],
    },
});
</script>

<template>
    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="flex items-center justify-between">
            <button
                @click="router.visit('/housekeeping')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Housekeeping
            </button>

            <Link
                :href="`/housekeeping/${props.task.id}/edit`"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
            >
                <Edit class="mr-2 h-4 w-4" />
                Edit Task
            </Link>
        </div>

        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6 flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-foreground">
                        Task #{{ props.task.id }}
                    </h1>
                    <p class="text-muted-foreground">
                        {{
                            props.task.task_type.charAt(0).toUpperCase() +
                            props.task.task_type.slice(1)
                        }}
                        - {{ props.task.room.room_number }}
                    </p>
                </div>
                <span
                    :class="[
                        'inline-flex rounded-full px-3 py-1 text-sm font-semibold',
                        getStatusColor(props.task.status),
                    ]"
                >
                    {{ formatStatus(props.task.status) }}
                </span>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Room Info -->
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="mb-3 text-sm font-semibold text-foreground">
                        Room
                    </h2>
                    <p class="text-sm text-foreground">
                        {{ props.task.room.room_number }}
                    </p>
                    <p class="text-sm text-muted-foreground">
                        {{ props.task.room.property.name }}
                    </p>
                </div>

                <!-- Staff Assignment -->
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="mb-3 text-sm font-semibold text-foreground">
                        Assigned To
                    </h2>
                    <p class="text-sm text-foreground">
                        {{ getStaffName(props.task.staff) }}
                    </p>
                    <p
                        v-if="props.task.staff"
                        class="text-sm text-muted-foreground"
                    >
                        Housekeeping Staff
                    </p>
                </div>

                <!-- Task Type -->
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="mb-3 text-sm font-semibold text-foreground">
                        Task Type
                    </h2>
                    <p class="text-sm text-foreground">
                        {{
                            props.task.task_type.charAt(0).toUpperCase() +
                            props.task.task_type.slice(1)
                        }}
                    </p>
                </div>

                <!-- Priority -->
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="mb-3 text-sm font-semibold text-foreground">
                        Priority
                    </h2>
                    <span
                        :class="[
                            'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                            getPriorityColor(props.task.priority),
                        ]"
                    >
                        {{
                            props.task.priority.charAt(0).toUpperCase() +
                            props.task.priority.slice(1)
                        }}
                    </span>
                </div>

                <!-- Status -->
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="mb-3 text-sm font-semibold text-foreground">
                        Status
                    </h2>
                    <p class="text-sm text-foreground">
                        {{ formatStatus(props.task.status) }}
                    </p>
                </div>

                <!-- Created Date -->
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="mb-3 text-sm font-semibold text-foreground">
                        Created
                    </h2>
                    <p class="text-sm text-foreground">
                        {{ formatDate(props.task.created_at) }}
                    </p>
                    <p class="text-sm text-muted-foreground">
                        {{ formatDateTime(props.task.created_at) }}
                    </p>
                </div>

                <!-- Completed Date -->
                <div class="rounded-lg border border-border bg-background p-5">
                    <h2 class="mb-3 text-sm font-semibold text-foreground">
                        Completed
                    </h2>
                    <p
                        v-if="props.task.completed_at"
                        class="text-sm text-foreground"
                    >
                        {{ formatDate(props.task.completed_at) }}
                    </p>
                    <p
                        v-if="props.task.completed_at"
                        class="text-sm text-muted-foreground"
                    >
                        {{ formatDateTime(props.task.completed_at) }}
                    </p>
                    <p v-else class="text-sm text-muted-foreground">
                        Not completed yet
                    </p>
                </div>
            </div>

            <!-- Description -->
            <div class="mt-6 rounded-lg border border-border bg-background p-5">
                <h2 class="mb-3 text-sm font-semibold text-foreground">
                    Description
                </h2>
                <p
                    v-if="props.task.description"
                    class="text-sm whitespace-pre-wrap text-foreground"
                >
                    {{ props.task.description }}
                </p>
                <p v-else class="text-sm text-muted-foreground">
                    No description provided.
                </p>
            </div>
        </div>
    </div>
</template>
