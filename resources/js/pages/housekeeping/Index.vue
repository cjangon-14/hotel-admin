<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

interface HousekeepingTask {
    id: number;
    room: {
        id: number;
        room_number: string;
        property: {
            id: number;
            name: string;
        };
    };
    staff: {
        id: number;
        first_name: string;
        last_name: string;
        full_name?: string;
    } | null;
    task_type: string;
    priority: string;
    status: string;
    description: string | null;
    completed_at: string | null;
}

interface Room {
    id: number;
    room_number: string;
    property_id: number;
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

interface Props {
    tasks: {
        data: HousekeepingTask[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    rooms: Room[];
    staff: Staff[];
    filters: {
        status?: string;
        priority?: string;
        room_id?: string;
        staff_id?: string;
        task_type?: string;
    };
    taskStatuses: string[];
    taskPriorities: string[];
    taskTypes: string[];
    taskStatusSummary: Record<string, number>;
    prioritySummary: Record<string, number>;
}

const props = defineProps<Props>();

const statusFilter = ref(props.filters.status || '');
const priorityFilter = ref(props.filters.priority || '');
const roomFilterName = ref('');
const staffFilterId = ref(props.filters.staff_id || '');
const taskTypeFilter = ref(props.filters.task_type || '');

const appliedStatusFilter = ref(props.filters.status || '');
const appliedPriorityFilter = ref(props.filters.priority || '');
const appliedRoomFilter = ref(props.filters.room_id || '');
const appliedStaffFilter = ref(props.filters.staff_id || '');
const appliedTaskTypeFilter = ref(props.filters.task_type || '');

const hasFetched = ref(false);

onMounted(() => {
    hasFetched.value = true;
});

const pageNumbers = computed(() => {
    const pages: number[] = [];

    for (let page = 1; page <= props.tasks.last_page; page += 1) {
        pages.push(page);
    }

    return pages;
});

// const pendingTasks = computed(() => {
//     return props.tasks.data.filter((task) => task.status === 'pending').length;
// });

// const inProgressTasks = computed(() => {
//     return props.tasks.data.filter((task) => task.status === 'in_progress')
//         .length;
// });

// const completedTasks = computed(() => {
//     return props.tasks.data.filter((task) => task.status === 'completed')
//         .length;
// });

function applyFilters() {
    const params: Record<string, string> = {};

    if (statusFilter.value) {
        params.status = statusFilter.value;
    }

    if (priorityFilter.value) {
        params.priority = priorityFilter.value;
    }

    if (roomFilterName.value) {
        const selectedRoom = props.rooms.find(
            (room) =>
                `${room.room_number} — ${room.property.name}` ===
                roomFilterName.value,
        );

        if (selectedRoom) {
            params.room_id = String(selectedRoom.id);
            // Keep the name for the UI label, or ID if preferred
            appliedRoomFilter.value = roomFilterName.value;
        }
    }

    if (staffFilterId.value) {
        const selectedMember = props.staff.find(
            (member) =>
                `${member.first_name} ${member.last_name}` ===
                staffFilterId.value,
        );

        if (selectedMember) {
            params.staff_id = String(selectedMember.id);
            appliedStaffFilter.value = staffFilterId.value;
        }
    }

    if (taskTypeFilter.value) {
        params.task_type = taskTypeFilter.value;
    }

    appliedStatusFilter.value = statusFilter.value;
    appliedPriorityFilter.value = priorityFilter.value;
    appliedRoomFilter.value = roomFilterName.value;
    appliedStaffFilter.value = staffFilterId.value;
    appliedTaskTypeFilter.value = taskTypeFilter.value;

    router.get('/housekeeping', params, {
        preserveState: true,
        replace: true,
    });
}

function clearFilters() {
    statusFilter.value = '';
    priorityFilter.value = '';
    roomFilterName.value = '';
    staffFilterId.value = '';
    taskTypeFilter.value = '';

    appliedStatusFilter.value = '';
    appliedPriorityFilter.value = '';
    appliedRoomFilter.value = '';
    appliedStaffFilter.value = '';
    appliedTaskTypeFilter.value = '';

    router.get(
        '/housekeeping',
        {},
        {
            preserveState: true,
            replace: true,
        },
    );
}

function goToPage(page: number) {
    const params: Record<string, string> = {};

    if (appliedStatusFilter.value) {
        params.status = appliedStatusFilter.value;
    }

    if (appliedPriorityFilter.value) {
        params.priority = appliedPriorityFilter.value;
    }

    if (appliedRoomFilter.value) {
        params.room_id = appliedRoomFilter.value;
    }

    if (appliedStaffFilter.value) {
        params.staff_id = appliedStaffFilter.value;
    }

    if (appliedTaskTypeFilter.value) {
        params.task_type = appliedTaskTypeFilter.value;
    }

    params.page = String(page);

    router.get('/housekeeping', params, {
        preserveState: true,
        replace: true,
    });
}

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
         // Low: Calm Green
        low: 'bg-emerald-50 text-emerald-700 border-emerald-200 border',

        // Medium: Informative Blue/Slate
        medium: 'bg-slate-50 text-slate-700 border-slate-200 border',

        // High: Warning Orange
        high: 'bg-amber-50 text-amber-700 border-amber-200 border',

        // Urgent: Critical Red
        urgent: 'bg-rose-50 text-rose-700 border-rose-200 border font-bold',
    };

    return colors[priority] || 'bg-muted text-muted-foreground';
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

function deleteTask(id: number) {
    if (confirm('Are you sure you want to delete this housekeeping task?')) {
        router.delete(`/housekeeping/${id}`, {
            onSuccess: () => {
                router.visit('/housekeeping');
            },
        });
    }
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Housekeeping',
                href: '/housekeeping',
            },
        ],
    },
});
</script>

<template>
    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <!-- Summary Cards -->
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                    <p class="text-sm text-muted-foreground">Pending</p>
                        <p class="text-3xl font-bold text-foreground">
                            {{ props.taskStatusSummary['pending'] || 0 }}
                        </p>
                    </div>
                    <div class="rounded-full bg-yellow-100 p-3">
                        <span class="text-lg text-yellow-800">⏳</span>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-muted-foreground">In Progress</p>
                        <!-- In Progress Card -->
                        <p class="text-3xl font-bold text-foreground">
                            {{ props.taskStatusSummary['in_progress'] || 0 }}
                        </p>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3">
                        <span class="text-lg text-blue-800">🔄</span>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-muted-foreground">Completed</p>
                        <!-- Completed Card -->
                        <p class="text-3xl font-bold text-foreground">
                            {{ props.taskStatusSummary['completed'] || 0 }}
                        </p>
                    </div>
                    <div class="rounded-full bg-green-100 p-3">
                        <span class="text-lg text-green-800">✅</span>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-muted-foreground">Total Tasks</p>
                        <!-- Total Card (Uses pagination total) -->
                        <p class="text-3xl font-bold text-foreground">
                            {{ props.tasks.total }}
                        </p>
                    </div>
                    <div class="rounded-full bg-purple-100 p-3">
                        <span class="text-lg text-purple-800">📋</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-foreground">
                        Task Filters
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Filter tasks by status, priority, room, or staff.
                    </p>
                </div>
                <Link
                    href="/housekeeping/create"
                    class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    + Add Task
                </Link>
            </div>

            <div class="grid gap-4 md:grid-cols-5">
                <!-- Status Filter -->
                <div>
                    <label
                        for="status-filter"
                        class="mb-2 block text-sm font-medium text-muted-foreground"
                    >
                        Status
                    </label>
                    <!-- <select
                        id="status-filter"
                        v-model="statusFilter"
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                    >
                        <option value="">All Statuses</option>
                        <option
                            v-for="status in props.taskStatuses"
                            :key="status"
                            :value="status"
                        >
                            {{ formatStatus(status) }}
                        </option>
                    </select> -->
                    <Select v-model="statusFilter">
                        <SelectTrigger id="status-filter" class="w-full">
                            <SelectValue placeholder="All Statuses" />
                        </SelectTrigger>
                        <SelectContent>
                            <!-- The "All Statuses" option -->
                            <SelectItem value="all"> All Statuses </SelectItem>

                            <!-- Loop through statuses -->
                            <SelectItem
                                v-for="status in props.taskStatuses"
                                :key="status"
                                :value="status"
                            >
                                {{ formatStatus(status) }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <!-- Priority Filter -->
                <div>
                    <label
                        for="priority-filter"
                        class="mb-2 block text-sm font-medium text-muted-foreground"
                    >
                        Priority
                    </label>
                    <!-- <select
                        id="priority-filter"
                        v-model="priorityFilter"
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                    >
                        <option value="">All Priorities</option>
                        <option
                            v-for="priority in props.taskPriorities"
                            :key="priority"
                            :value="priority"
                        >
                            {{
                                priority.charAt(0).toUpperCase() +
                                priority.slice(1)
                            }}
                        </option>
                    </select> -->

                    <Select v-model="priorityFilter">
                        <SelectTrigger id="priority-filter" class="w-full">
                            <SelectValue placeholder="All Priorities" />
                        </SelectTrigger>
                        <SelectContent>
                            <!-- The "All Priorities" option -->
                            <SelectItem value="all">
                                All Priorities
                            </SelectItem>

                            <!-- Loop through priorities -->
                            <SelectItem
                                v-for="priority in props.taskPriorities"
                                :key="priority"
                                :value="priority"
                            >
                                {{
                                    priority.charAt(0).toUpperCase() +
                                    priority.slice(1)
                                }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <!-- Room Filter -->
                <div>
                    <label
                        for="room-filter"
                        class="mb-2 block text-sm font-medium text-muted-foreground"
                    >
                        Room
                    </label>
                    <!-- <select
                        id="room-filter"
                        v-model="roomFilterId"
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                    >
                        <option value="">All Rooms</option>
                        <option
                            v-for="room in props.rooms"
                            :key="room.id"
                            :value="String(room.id)"
                        >
                            {{ room.room_number }} — {{ room.property.name }}
                        </option>
                    </select> -->

                    <Input
                        id="room-filter"
                        type="text"
                        v-model="roomFilterName"
                        list="room-filter-options"
                        class="..."
                        placeholder="Search room"
                    />
                    <datalist id="room-filter-options">
                        <option
                            v-for="room in props.rooms"
                            :key="room.id"
                            :value="`${room.room_number} — ${room.property.name}`"
                        />
                    </datalist>
                </div>

                <!-- Staff Filter -->
                <div>
                    <label
                        for="staff-filter"
                        class="mb-2 block text-sm font-medium text-muted-foreground"
                    >
                        Staff
                    </label>
                    <!-- <select
                        id="staff-filter"
                        v-model="staffFilterId"
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                    >
                        <option value="">All Staff</option>
                        <option
                            v-for="member in props.staff"
                            :key="member.id"
                            :value="String(member.id)"
                        >
                            {{ member.first_name }} {{ member.last_name }}
                        </option>
                    </select> -->

                    <Input
                        id="staff-filter"
                        type="text"
                        v-model="staffFilterId"
                        list="staff-filter-options"
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                        placeholder="Search staff"
                    />
                    <datalist id="staff-filter-options">
                        <option
                            v-for="member in props.staff"
                            :key="member.id"
                            :value="`${member.first_name} ${member.last_name}`"
                        />
                    </datalist>
                </div>

                <!-- Task Type Filter -->
                <div>
                    <label
                        for="task-type-filter"
                        class="mb-2 block text-sm font-medium text-muted-foreground"
                    >
                        Task Type
                    </label>
                    <!-- <select
                        id="task-type-filter"
                        v-model="taskTypeFilter"
                        class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:ring-2 focus:ring-ring focus:outline-none"
                    >
                        <option value="">All Types</option>
                        <option
                            v-for="type in props.taskTypes"
                            :key="type"
                            :value="type"
                        >
                            {{ type.charAt(0).toUpperCase() + type.slice(1) }}
                        </option>
                    </select> -->

                    <Select v-model="taskTypeFilter">
                        <SelectTrigger id="task-type-filter" class="w-full">
                            <SelectValue placeholder="All Types" />
                        </SelectTrigger>
                        <SelectContent>
                            <!-- The "All Types" option -->
                            <SelectItem value="all"> All Types </SelectItem>

                            <!-- Loop through types -->
                            <SelectItem
                                v-for="type in props.taskTypes"
                                :key="type"
                                :value="type"
                            >
                                {{
                                    type.charAt(0).toUpperCase() + type.slice(1)
                                }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                <button
                    @click="applyFilters"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    Apply Filters
                </button>
                <button
                    @click="clearFilters"
                    class="inline-flex items-center justify-center rounded-md bg-muted px-4 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted/90 focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                >
                    Clear
                </button>
            </div>
        </div>

        <!-- Tasks Table -->
        <div
            class="overflow-hidden rounded-lg border border-border bg-card shadow-sm"
        >
            <div class="border-b border-border px-6 py-5">
                <h3 class="text-lg font-semibold text-foreground">
                    Housekeeping Tasks
                </h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Showing {{ props.tasks.data.length }} of
                    {{ props.tasks.total }} tasks
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border">
                    <thead class="bg-muted">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Room
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Task Type
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Priority
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Status
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Assigned To
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-if="props.tasks.data.length === 0">
                            <td
                                colspan="6"
                                class="px-6 py-8 text-center text-muted-foreground"
                            >
                                No housekeeping tasks found. Try adjusting your
                                filters.
                            </td>
                        </tr>
                        <tr
                            v-for="task in props.tasks.data"
                            :key="task.id"
                            class="transition hover:bg-muted/50"
                        >
                            <td
                                class="px-6 py-4 text-sm whitespace-nowrap text-foreground"
                            >
                                <div class="font-medium text-foreground">
                                    {{ task.room.room_number }} —
                                    {{ task.room.property.name }}
                                </div>
                            </td>
                            <td
                                class="px-6 py-4 text-sm whitespace-nowrap text-foreground"
                            >
                                {{
                                    task.task_type.charAt(0).toUpperCase() +
                                    task.task_type.slice(1)
                                }}
                            </td>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                <span
                                    :class="[
                                        'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                                        getPriorityColor(task.priority),
                                    ]"
                                >
                                    {{
                                        task.priority.charAt(0).toUpperCase() +
                                        task.priority.slice(1)
                                    }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                <span
                                    :class="[
                                        'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                                        getStatusColor(task.status),
                                    ]"
                                >
                                    {{ formatStatus(task.status) }}
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 text-sm whitespace-nowrap text-foreground"
                            >
                                {{ getStaffName(task.staff) }}
                            </td>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <Link
                                        :href="`/housekeeping/${task.id}`"
                                        class="text-blue-600 transition hover:text-blue-800"
                                        title="View"
                                    >
                                        View
                                    </Link>
                                    <Link
                                        :href="`/housekeeping/${task.id}/edit`"
                                        class="text-indigo-500 transition hover:text-indigo-400"
                                        title="Edit"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="deleteTask(task.id)"
                                        class="text-red-600 transition hover:text-red-800"
                                        title="Delete"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-border px-6 py-4">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-muted-foreground">
                        Page {{ props.tasks.current_page }} of
                        {{ props.tasks.last_page }}
                    </p>
                    <div class="flex gap-2">
                        <nav
                            class="flex flex-wrap items-center gap-2"
                            aria-label="Pagination"
                        >
                            <button
                                :disabled="!props.tasks.prev_page_url"
                                @click="goToPage(props.tasks.current_page - 1)"
                                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                Previous
                            </button>

                            <button
                                v-for="page in pageNumbers"
                                :key="page"
                                @click="goToPage(page)"
                                :class="[
                                    'inline-flex items-center justify-center rounded-md border px-3 py-2 text-sm font-medium transition',
                                    page === props.tasks.current_page
                                        ? 'border-blue-600 bg-blue-600 text-white'
                                        : 'border-border bg-background text-foreground hover:bg-muted',
                                ]"
                            >
                                {{ page }}
                            </button>

                            <button
                                :disabled="!props.tasks.next_page_url"
                                @click="goToPage(props.tasks.current_page + 1)"
                                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                Next
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
