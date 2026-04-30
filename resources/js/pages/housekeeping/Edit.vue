<script setup lang="ts">
import { useForm, router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import { Input } from '@/components/ui/input';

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

interface HousekeepingTask {
    id: number;
    room: Room;
    staff: Staff | null;
    task_type: string;
    priority: string;
    status: string;
    description: string | null;
}

interface Props {
    task: HousekeepingTask;
    rooms: Room[];
    staff: Staff[];
    taskPriorities: string[];
    taskTypes: string[];
    taskStatuses: string[];
}

const props = defineProps<Props>();

const form = useForm({
    room_id: String(props.task.room.id),
    staff_id: props.task.staff ? String(props.task.staff.id) : '',
    task_type: props.task.task_type,
    priority: props.task.priority,
    status: props.task.status,
    description: props.task.description || '',
});

const roomName = ref(`${props.task.room.room_number} — ${props.task.room.property.name}`);

watch(roomName, (newValue) => {
    const matchingRoom = props.rooms.find(
        (room) => `${room.room_number} — ${room.property.name}`.toLowerCase() === newValue.toLowerCase().trim(),
    );

    form.room_id = matchingRoom ? String(matchingRoom.id) : '';
});

function submit() {
    form.put(`/housekeeping/${props.task.id}`, {
        onSuccess: () => {
            router.visit('/housekeeping');
        },
    });
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Housekeeping',
                href: '/housekeeping',
            },
            {
                title: 'Edit Task',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center gap-4">
            <button
                @click="router.visit('/housekeeping')"
                class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
            >
                <ArrowLeft class="mr-2 h-4 w-4" />
                Back to Housekeeping
            </button>
        </div>

        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-foreground">Edit Housekeeping Task #{{ props.task.id }}</h1>
                <p class="text-muted-foreground">Update the task details and assignment information.</p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <!-- Room -->
                    <div>
                        <label for="room_name" class="block text-sm font-medium text-foreground mb-2">
                            Room <span class="text-red-500">*</span>
                        </label>
                        <Input
                            id="room_name"
                            type="text"
                            v-model="roomName"
                            list="room-options"
                            class="w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring"
                            placeholder="Search room"
                        />
                        <datalist id="room-options">
                            <option
                                v-for="room in props.rooms"
                                :key="room.id"
                                :value="`${room.room_number} — ${room.property.name}`"
                            />
                        </datalist>
                        <p v-if="form.errors.room_id" class="mt-1 text-sm text-red-500">{{ form.errors.room_id }}</p>
                    </div>

                    <!-- Staff -->
                    <div>
                        <label for="staff_id" class="block text-sm font-medium text-foreground mb-2">
                            Assigned Staff
                        </label>
                        <select
                            id="staff_id"
                            v-model="form.staff_id"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.staff_id ? 'border-red-500' : 'border-border',
                            ]"
                        >
                            <option value="">Unassigned</option>
                            <option
                                v-for="member in props.staff"
                                :key="member.id"
                                :value="member.id"
                            >
                                {{ member.first_name }} {{ member.last_name }}
                            </option>
                        </select>
                        <p class="mt-1 text-sm text-muted-foreground">Leave empty for unassigned tasks.</p>
                        <p v-if="form.errors.staff_id" class="mt-1 text-sm text-red-500">{{ form.errors.staff_id }}</p>
                    </div>

                    <!-- Task Type -->
                    <div>
                        <label for="task_type" class="block text-sm font-medium text-foreground mb-2">
                            Task Type <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="task_type"
                            v-model="form.task_type"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.task_type ? 'border-red-500' : 'border-border',
                            ]"
                        >
                            <option value="">Select task type</option>
                            <option v-for="type in props.taskTypes" :key="type" :value="type">
                                {{ type.charAt(0).toUpperCase() + type.slice(1) }}
                            </option>
                        </select>
                        <p v-if="form.errors.task_type" class="mt-1 text-sm text-red-500">{{ form.errors.task_type }}</p>
                    </div>

                    <!-- Priority -->
                    <div>
                        <label for="priority" class="block text-sm font-medium text-foreground mb-2">
                            Priority <span class="text-red-500">*</span>
                        </label>
                        <select
                            id="priority"
                            v-model="form.priority"
                            :class="[
                                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                                form.errors.priority ? 'border-red-500' : 'border-border',
                            ]"
                        >
                            <option v-for="priority in props.taskPriorities" :key="priority" :value="priority">
                                {{ priority.charAt(0).toUpperCase() + priority.slice(1) }}
                            </option>
                        </select>
                        <p v-if="form.errors.priority" class="mt-1 text-sm text-red-500">{{ form.errors.priority }}</p>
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
                                form.errors.status ? 'border-red-500' : 'border-border',
                            ]"
                        >
                            <option v-for="taskStatus in props.taskStatuses" :key="taskStatus" :value="taskStatus">
                                {{ taskStatus.charAt(0).toUpperCase() + taskStatus.slice(1).replace('_', ' ') }}
                            </option>
                        </select>
                        <p v-if="form.errors.status" class="mt-1 text-sm text-red-500">{{ form.errors.status }}</p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-foreground mb-2">Description</label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="4"
                        placeholder="Optional details about the task (e.g., specific areas to clean, maintenance items)"
                        :class="[
                            'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                            form.errors.description ? 'border-red-500' : 'border-border',
                        ]"
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-500">{{ form.errors.description }}</p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="router.visit('/housekeeping')"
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
                        <span v-else>Update Task</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
