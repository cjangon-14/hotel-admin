<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';

interface Guest {
    id: number;
    first_name: string;
    last_name: string;
    name: string;
    email: string;
    phone: string | null;
    date_of_birth: string | null;
    bookings_count: number;
    created_at: string;
}

interface Props {
    guests: {
        data: Guest[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        from: number;
        to: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    filters: {
        search?: string;
    };
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters.search || '');
const hasFetched = ref(false);

const pageNumbers = computed(() => {
    const pages: number[] = [];

    for (let page = 1; page <= props.guests.last_page; page += 1) {
        pages.push(page);
    }

    return pages;
});

function search() {
    const params: Record<string, string> = {};

    if (searchQuery.value) {
        params.search = searchQuery.value;
    }

    router.get('/guests', params, {
        preserveState: true,
    });
}

function clearSearch() {
    searchQuery.value = '';

    router.get('/guests', {}, {
        preserveState: true,
    });
}

function goToPage(page: number) {
    const params: Record<string, string> = {};

    if (searchQuery.value) {
        params.search = searchQuery.value;
    }

    params.page = String(page);

    router.get('/guests', params, {
        preserveState: true,
    });
}

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}

function deleteGuest(id: number) {
    if (confirm('Are you sure you want to delete this guest?')) {
        router.delete(`/guests/${id}`, {
            onSuccess: () => {
                router.visit('/guests');
            },
        });
    }
}

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Guests',
                href: '/guests',
            },
        ],
    },
});
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
            <div class="mb-6 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-foreground">
                        Guests
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Search and manage all guests.
                    </p>
                </div>
                <Link
                    href="/guests/create"
                    class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    + Add Guest
                </Link>
            </div>

            <div class="mb-5 grid gap-4 md:grid-cols-2">
                <div>
                    <label
                        for="search"
                        class="mb-2 block text-sm font-medium text-muted-foreground"
                    >
                        Search Guest
                    </label>
                    <div class="flex gap-2">
                        <Input
                            id="search"
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search by name, email, or phone..."
                            @keyup.enter="search"
                        />
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button
                    @click="search"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                >
                    Search
                </button>
                <button
                    @click="clearSearch"
                    class="inline-flex items-center justify-center rounded-md bg-muted px-4 py-2 text-sm font-medium text-foreground shadow-sm hover:bg-muted/90 focus:ring-2 focus:ring-ring focus:ring-offset-2 focus:outline-none"
                >
                    Clear
                </button>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-border bg-card shadow-sm">
            <div class="border-b border-border px-6 py-5">
                <h3 class="text-lg font-semibold text-foreground">Guest List</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Showing {{ props.guests.data.length }} of
                    {{ props.guests.total }} guests
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border">
                    <thead class="bg-muted">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Name
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Email
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Phone
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Bookings
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Joined
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-card">
                        <tr v-if="hasFetched && props.guests.data.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="mx-auto max-w-xl space-y-2">
                                    <p
                                        class="text-base font-semibold text-foreground"
                                    >
                                        No guests found
                                    </p>
                                    <p class="text-sm text-muted-foreground">
                                        Try clearing your search or add a new
                                        guest.
                                    </p>
                                </div>
                            </td>
                        </tr>
                        <tr
                            v-for="guest in props.guests.data"
                            :key="guest.id"
                            class="hover:bg-muted/80"
                        >
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-foreground">
                                    {{ guest.name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{ guest.email }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-foreground">
                                    {{ guest.phone || '—' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-800">
                                    {{ guest.bookings_count }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-muted-foreground">
                                    {{ formatDate(guest.created_at) }}
                                </div>
                            </td>
                            <td
                                class="px-6 py-4 text-sm font-medium whitespace-nowrap"
                            >
                                <div class="flex flex-wrap gap-4 text-sm">
                                    <Link
                                        :href="`/guests/${guest.id}`"
                                        class="text-blue-500 hover:text-blue-400"
                                    >
                                        View
                                    </Link>
                                    <Link
                                        :href="`/guests/${guest.id}/edit`"
                                        class="text-indigo-500 hover:text-indigo-400"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="deleteGuest(guest.id)"
                                        class="text-red-500 hover:text-red-400"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                class="flex flex-col gap-4 border-t border-border bg-card px-6 py-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <!-- <div class="text-sm text-muted-foreground">
                    Showing {{ props.guests.from }} to {{ props.guests.to }} of
                    {{ props.guests.total }} guests
                </div> -->
                <p class="text-sm text-muted-foreground">
                        Page {{ props.guests.current_page }} of
                        {{ props.guests.last_page }}
                    </p>
                <nav
                    class="flex flex-wrap items-center gap-2"
                    aria-label="Pagination"
                >
                    <button
                        :disabled="props.guests.current_page === 1"
                        @click="goToPage(props.guests.current_page - 1)"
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
                            page === props.guests.current_page
                                ? 'border-blue-600 bg-blue-600 text-white'
                                : 'border-border bg-background text-foreground hover:bg-muted',
                        ]"
                    >
                        {{ page }}
                    </button>

                    <button
                        :disabled="
                            props.guests.current_page ===
                            props.guests.last_page
                        "
                        @click="goToPage(props.guests.current_page + 1)"
                        class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Next
                    </button>
                </nav>
            </div>
        </div>
    </div>
</template>
