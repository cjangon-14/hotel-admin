<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Edit, User, Phone, Mail, Calendar, CheckCircle, AlertTriangle, Clock, Trash2, Plus } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface Schedule {
    id: number;
    day_of_week: number;
    start_time: string;
    end_time: string;
    status: string;
    notes: string | null;
}

interface Staff {
    id: number;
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
    housekeepingTasks?: Array<{
        id: number;
        task_type: string;
        status: string;
        scheduled_date: string;
        completed_at: string | null;
        room: {
            id: number;
            room_number: string;
        };
    }>;
    schedules?: Schedule[];
    full_name: string;
}

interface Props {
    staff: Staff;
}

const props = defineProps<Props>();
const showScheduleForm = ref(false);
const editingSchedule = ref<Schedule | null>(null);

const scheduleForm = useForm({
    day_of_week: 0,
    start_time: '08:00',
    end_time: '17:00',
    status: 'active',
    notes: '',
});

const recentTasks = computed(() => {
    if (!props.staff.housekeepingTasks) {
        return [];
    }

    return [...props.staff.housekeepingTasks]
        .sort((a, b) => new Date(b.scheduled_date).getTime() - new Date(a.scheduled_date).getTime())
        .slice(0, 10);
});

const completedTasks = computed(() => {
    if (!props.staff.housekeepingTasks) {
        return 0;
    }

    return props.staff.housekeepingTasks.filter(task => task.status === 'completed').length;
});

const pendingTasks = computed(() => {
    if (!props.staff.housekeepingTasks) {
        return 0;
    }

    return props.staff.housekeepingTasks.filter(task => task.status === 'pending').length;
});

const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

function getStatusColor(status: string): string {
    const colors = {
        active: 'bg-emerald-100 text-emerald-800',
        inactive: 'bg-gray-100 text-gray-800',
        on_leave: 'bg-amber-100 text-amber-800',
        pending: 'bg-yellow-100 text-yellow-800',
        completed: 'bg-green-100 text-green-800',
        in_progress: 'bg-blue-100 text-blue-800',
    };

    return colors[status as keyof typeof colors] || 'bg-muted text-muted-foreground';
}

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}

function capitalize(str: string): string {
    return str
        .replace(/_/g, ' ')
        .split(' ')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function editSchedule(schedule: Schedule) {
    editingSchedule.value = schedule;
    scheduleForm.day_of_week = schedule.day_of_week;
    scheduleForm.start_time = schedule.start_time.substring(0, 5);
    scheduleForm.end_time = schedule.end_time.substring(0, 5);
    scheduleForm.status = schedule.status;
    scheduleForm.notes = schedule.notes || '';
    showScheduleForm.value = true;
}

function submitSchedule() {
    if (editingSchedule.value) {
        scheduleForm.put(`/staff/${props.staff.id}/schedules/${editingSchedule.value.id}`, {
            onSuccess: () => {
                showScheduleForm.value = false;
                editingSchedule.value = null;
                scheduleForm.reset();
            },
        });
    } else {
        scheduleForm.post(`/staff/${props.staff.id}/schedules`, {
            onSuccess: () => {
                showScheduleForm.value = false;
                editingSchedule.value = null;
                scheduleForm.reset();
            },
        });
    }
}

function deleteSchedule(schedule: Schedule) {
    if (confirm('Are you sure you want to delete this schedule?')) {
        router.delete(`/staff/${props.staff.id}/schedules/${schedule.id}`, {
            onSuccess: () => {
                scheduleForm.reset();
            },
        });
    }
}

function cancelSchedule() {
    showScheduleForm.value = false;
    editingSchedule.value = null;
    scheduleForm.reset();
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Staff',
                href: '/staff',
            },
            {
                title: 'Staff Details',
                href: '/staff/show',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button
                    @click="router.visit('/staff')"
                    class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted"
                >
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    Back to Staff
                </button>
            </div>
            <Link
                :href="`/staff/${staff.id}/edit`"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                <Edit class="mr-2 h-4 w-4" />
                Edit Staff Member
            </Link>
        </div>

        <!-- Staff Overview -->
        <div class="grid gap-6 md:grid-cols-3">
            <!-- Staff Details Card -->
            <div class="rounded-lg border border-border bg-card p-6 shadow-sm md:col-span-2">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-foreground">{{ staff.full_name }}</h1>
                        <p class="text-muted-foreground">{{ staff.property.name }}</p>
                    </div>
                    <span :class="[
                        'inline-flex rounded-full px-3 py-1 text-sm font-semibold',
                        getStatusColor(staff.status)
                    ]">
                        {{ staff.status.charAt(0).toUpperCase() + staff.status.slice(1) }}
                    </span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <User class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ capitalize(staff.role) }}</p>
                            <p class="text-xs text-muted-foreground">Role</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <Mail class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ staff.email }}</p>
                            <p class="text-xs text-muted-foreground">Email</p>
                        </div>
                    </div>

                    <div v-if="staff.phone" class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <Phone class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ staff.phone }}</p>
                            <p class="text-xs text-muted-foreground">Phone</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                            <Calendar class="h-5 w-5 text-muted-foreground" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ formatDate(staff.hire_date) }}</p>
                            <p class="text-xs text-muted-foreground">Hire Date</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-foreground mb-4">Quick Stats</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground">Total Tasks</span>
                        <span class="text-sm font-medium text-foreground">{{ staff.housekeepingTasks?.length || 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground">Completed</span>
                        <span class="text-sm font-medium text-foreground">{{ completedTasks }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-muted-foreground">Pending</span>
                        <span class="text-sm font-medium text-foreground">{{ pendingTasks }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Housekeeping Tasks -->
        <div class="rounded-lg border border-border bg-card shadow-sm">
            <div class="px-6 py-5 border-b border-border">
                <h3 class="text-lg font-semibold text-foreground">Housekeeping Tasks</h3>
                <p class="mt-1 text-sm text-muted-foreground">Tasks assigned to this staff member</p>
            </div>

            <div class="p-6">
                <div v-if="recentTasks.length === 0" class="text-center py-8">
                    <CheckCircle class="mx-auto h-12 w-12 text-muted-foreground/50" />
                    <p class="mt-2 text-sm text-muted-foreground">No housekeeping tasks assigned</p>
                </div>

                <div v-else class="space-y-4">
                    <div v-for="task in recentTasks" :key="task.id" class="flex items-center justify-between p-4 rounded-lg border border-border">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50">
                                <AlertTriangle class="h-5 w-5 text-muted-foreground" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-foreground capitalize">{{ task.task_type.replace('_', ' ') }}</p>
                                <p class="text-xs text-muted-foreground">Room {{ task.room.room_number }} • {{ formatDate(task.scheduled_date) }}</p>
                                <p v-if="task.completed_at" class="text-xs text-muted-foreground">
                                    Completed: {{ formatDate(task.completed_at) }}
                                </p>
                            </div>
                        </div>
                        <span :class="[
                            'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                            getStatusColor(task.status)
                        ]">
                            {{ task.status.replace('_', ' ').charAt(0).toUpperCase() + task.status.replace('_', ' ').slice(1) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Schedules -->
        <div class="rounded-lg border border-border bg-card shadow-sm">
            <div class="flex items-center justify-between px-6 py-5 border-b border-border">
                <div>
                    <h3 class="text-lg font-semibold text-foreground">Work Schedule</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Weekly schedule and availability</p>
                </div>
                <button
                    v-if="!showScheduleForm"
                    @click="showScheduleForm = true"
                    class="inline-flex items-center justify-center rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white shadow-sm hover:bg-green-700"
                >
                    <Plus class="mr-2 h-4 w-4" />
                    Add Schedule
                </button>
            </div>

            <div class="p-6">
                <!-- Add/Edit Schedule Form -->
                <div v-if="showScheduleForm" class="mb-6 p-4 rounded-lg border border-border bg-muted/50">
                    <h4 class="font-semibold text-foreground mb-4">{{ editingSchedule ? 'Edit Schedule' : 'Add New Schedule' }}</h4>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-foreground mb-2">Day of Week</label>
                            <select v-model.number="scheduleForm.day_of_week" class="w-full px-3 py-2 border border-border rounded-md bg-background text-foreground">
                                <option v-for="(day, idx) in days" :key="idx" :value="idx">{{ day }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-foreground mb-2">Status</label>
                            <select v-model="scheduleForm.status" class="w-full px-3 py-2 border border-border rounded-md bg-background text-foreground">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-foreground mb-2">Start Time</label>
                            <input v-model="scheduleForm.start_time" type="time" class="w-full px-3 py-2 border border-border rounded-md bg-background text-foreground" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-foreground mb-2">End Time</label>
                            <input v-model="scheduleForm.end_time" type="time" class="w-full px-3 py-2 border border-border rounded-md bg-background text-foreground" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-foreground mb-2">Notes (Optional)</label>
                            <textarea v-model="scheduleForm.notes" class="w-full px-3 py-2 border border-border rounded-md bg-background text-foreground" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button
                            @click="submitSchedule"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700"
                        >
                            {{ editingSchedule ? 'Update' : 'Create' }}
                        </button>
                        <button
                            @click="cancelSchedule"
                            class="inline-flex items-center justify-center rounded-md border border-border bg-background px-4 py-2 text-sm font-medium text-foreground hover:bg-muted"
                        >
                            Cancel
                        </button>
                    </div>
                </div>

                <!-- Schedules List -->
                <div v-if="(staff.schedules?.length || 0) === 0" class="text-center py-8">
                    <Clock class="mx-auto h-12 w-12 text-muted-foreground/50" />
                    <p class="mt-2 text-sm text-muted-foreground">No schedules set yet</p>
                </div>

                <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="schedule in staff.schedules"
                        :key="schedule.id"
                        class="p-4 rounded-lg border border-border bg-muted/30 space-y-3"
                    >
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-semibold text-foreground">{{ days[schedule.day_of_week] }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{ schedule.start_time.substring(0, 5) }} - {{ schedule.end_time.substring(0, 5) }}
                                </p>
                            </div>
                            <span :class="[
                                'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                                getStatusColor(schedule.status)
                            ]">
                                {{ schedule.status.charAt(0).toUpperCase() + schedule.status.slice(1) }}
                            </span>
                        </div>
                        <p v-if="schedule.notes" class="text-xs text-muted-foreground">{{ schedule.notes }}</p>
                        <div class="flex gap-2 pt-2 border-t border-border">
                            <button
                                @click="editSchedule(schedule)"
                                class="flex-1 inline-flex items-center justify-center rounded-md bg-blue-100 px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-200"
                            >
                                <Edit class="h-3 w-3 mr-1" />
                                Edit
                            </button>
                            <button
                                @click="deleteSchedule(schedule)"
                                class="flex-1 inline-flex items-center justify-center rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700 hover:bg-red-200"
                            >
                                <Trash2 class="h-3 w-3 mr-1" />
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
