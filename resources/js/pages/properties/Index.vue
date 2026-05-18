<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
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
    address: string;
    city: string;
    state: string;
    postal_code: string;
    phone: string;
    total_rooms: number;
    active: boolean;
    rooms_count: number;
    created_at: string;
}

interface Props {
    properties: {
        data: Property[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    filters: {
        active?: string;
    };
}

const props = defineProps<Props>();

const activeFilter = ref(props.filters.active || 'all');

const paginationItems = computed(() => {
    const items: Array<number | string> = [];
    const totalPages = props.properties.last_page;
    const currentPage = props.properties.current_page;
    const visiblePages = 3;

    if (totalPages <= visiblePages + 2) {
        for (let page = 1; page <= totalPages; page += 1) {
            items.push(page);
        }

        return items;
    }

    let startPage = Math.max(2, currentPage - 1);
    const endPage = Math.min(totalPages - 1, startPage + visiblePages - 1);

    if (endPage - startPage + 1 < visiblePages) {
        startPage = Math.max(2, endPage - visiblePages + 1);
    }

    items.push(1);

    if (startPage > 2) {
        items.push('start-ellipsis');
    }

    for (let page = startPage; page <= endPage; page += 1) {
        items.push(page);
    }

    if (endPage < totalPages - 1) {
        items.push('end-ellipsis');
    }

    items.push(totalPages);

    return items;
});

function goToPage(page: number) {
    const params: Record<string, string> = {};

    if (activeFilter.value !== 'all') {
        params.active = activeFilter.value;
    }

    params.page = String(page);

    router.get('/properties', params, {
        preserveState: true,
        replace: true,
    });
}

function applyFilters() {
    const params: Record<string, string> = {};

    if (activeFilter.value !== 'all') {
        params.active = activeFilter.value;
    }

    router.get('/properties', params, {
        preserveState: true,
        replace: true,
    });
}

function clearFilters() {
    activeFilter.value = 'all';
    router.get(
        '/properties',
        {},
        {
            preserveState: true,
            replace: true,
        },
    );
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Properties',
                href: '/properties',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-foreground">
                        Properties
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Manage all hotel properties.
                    </p>
                </div>
                <Link
                    href="/properties/create"
                    class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    + Add Property
                </Link>
            </div>

            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label
                        for="active-filter"
                        class="mb-2 block text-sm font-medium text-muted-foreground"
                    >
                        Status
                    </label>
                    <Select v-model="activeFilter">
                        <SelectTrigger id="active-filter" class="w-full">
                            <SelectValue placeholder="All Properties" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All Properties</SelectItem>
                            <SelectItem value="true">Active</SelectItem>
                            <SelectItem value="false">Inactive</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div class="flex items-end gap-2">
                    <button
                        @click="applyFilters"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700"
                    >
                        Apply Filters
                    </button>
                    <button
                        @click="clearFilters"
                        class="inline-flex items-center rounded-md border border-border bg-background px-4 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted"
                    >
                        Clear
                    </button>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-border bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-muted-foreground">
                    <thead class="border-b border-border bg-muted/30">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-foreground">
                                Name
                            </th>
                            <th class="px-6 py-3 text-left font-semibold text-foreground">
                                Address
                            </th>
                            <th class="px-6 py-3 text-left font-semibold text-foreground">
                                City
                            </th>
                            <th class="px-6 py-3 text-center font-semibold text-foreground">
                                Rooms
                            </th>
                            <th class="px-6 py-3 text-center font-semibold text-foreground">
                                Status
                            </th>
                            <th class="px-6 py-3 text-center font-semibold text-foreground">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="property in properties.data"
                            :key="property.id"
                            class="border-b border-border hover:bg-muted/20 transition-colors"
                        >
                            <td class="px-6 py-4 font-medium text-foreground">
                                {{ property.name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ property.address }}
                            </td>
                            <td class="px-6 py-4">
                                {{ property.city }}, {{ property.state }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ property.rooms_count }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span
                                    :class="{
                                        'bg-emerald-100 text-emerald-800': property.active,
                                        'bg-red-100 text-red-800': !property.active,
                                    }"
                                    class="inline-flex rounded-full px-2 py-1 text-xs font-semibold"
                                >
                                    {{ property.active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <Link
                                    :href="`/properties/${property.id}`"
                                    class="mr-2 text-blue-600 hover:text-blue-800 focus:outline-none"
                                >
                                    View
                                </Link>
                                <Link
                                    :href="`/properties/${property.id}/edit`"
                                    class="mr-2 text-indigo-500 hover:text-indigo-400 focus:outline-none"
                                >
                                    Edit
                                </Link>
                                <Link
                                    :href="`/properties/${property.id}`"
                                    method="delete"
                                    as="button"
                                    class="text-red-600 hover:text-red-800 focus:outline-none"
                                >
                                    Delete
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                v-if="properties.last_page > 1"
                class="flex items-center justify-center gap-2 border-t border-border px-6 py-4"
            >
                <Link
                    v-if="properties.current_page > 1"
                    :href="`/properties?page=${properties.current_page - 1}`"
                    class="rounded-md bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700"
                >
                    ← Previous
                </Link>

                <button
                    v-for="item in paginationItems"
                    :key="item"
                    @click="
                        typeof item === 'number'
                            ? goToPage(item)
                            : null
                    "
                    :disabled="item === '...' || item === 'start-ellipsis' || item === 'end-ellipsis'"
                    :class="{
                        'bg-blue-600 text-white':
                            typeof item === 'number' &&
                            item === properties.current_page,
                        'bg-muted text-foreground hover:bg-muted/80':
                            typeof item === 'number' &&
                            item !== properties.current_page,
                        'text-muted-foreground': item === '...' || item === 'start-ellipsis' || item === 'end-ellipsis',
                    }"
                    class="rounded-md px-3 py-1 text-sm disabled:cursor-not-allowed"
                >
                    {{ item === 'start-ellipsis' || item === 'end-ellipsis' ? '...' : item }}
                </button>

                <Link
                    v-if="properties.current_page < properties.last_page"
                    :href="`/properties?page=${properties.current_page + 1}`"
                    class="rounded-md bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700"
                >
                    Next →
                </Link>
            </div>
        </div>
    </div>
</template>
