<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import { router } from "@inertiajs/vue3";
import { ref, computed, onMounted, watch } from "vue";
import { Input } from "@/components/ui/input";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";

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
  full_name: string;
}

interface Property {
  id: number;
  name: string;
}

interface Props {
  staff: {
    data: Staff[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
  properties: Property[];
  filters: {
    status?: string;
    property_id?: string;
    role?: string;
  };
  staffStatuses: string[];
  staffRoles: string[];
  staffStatusSummary: Record<string, number>;
}

const props = defineProps<Props>();

const statusFilter = ref(props.filters.status || "");
const propertyFilterId = ref(props.filters.property_id || "");
const propertyFilterQuery = ref(
  props.filters.property_id
    ? props.properties.find(
        (property) => String(property.id) === props.filters.property_id
      )?.name || ""
    : ""
);
const roleFilter = ref(props.filters.role || "");

const appliedStatusFilter = ref(props.filters.status || "");
const appliedPropertyFilter = ref(props.filters.property_id || "");
const appliedRoleFilter = ref(props.filters.role || "");

watch(propertyFilterQuery, (newValue) => {
  const matchingProperty = props.properties.find(
    (property) => property.name.toLowerCase() === newValue.toLowerCase().trim()
  );

  propertyFilterId.value = matchingProperty ? String(matchingProperty.id) : "";
});

const hasFetched = ref(false);

onMounted(() => {
  hasFetched.value = true;
});

const filteredStaff = computed(() => {
  let staff = props.staff.data;

  if (appliedStatusFilter.value && appliedStatusFilter.value !== "all") {
    staff = staff.filter((member) => member.status === appliedStatusFilter.value);
  }

  if (appliedPropertyFilter.value) {
    staff = staff.filter(
      (member) => member.property.id.toString() === appliedPropertyFilter.value
    );
  }

  if (appliedRoleFilter.value && appliedRoleFilter.value !== "all") {
    staff = staff.filter((member) => member.role === appliedRoleFilter.value);
  }

  return staff;
});

const pageNumbers = computed(() => {
  const items: Array<number | string> = [];
  const totalPages = props.staff.last_page;
  const currentPage = props.staff.current_page;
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
    items.push("start-ellipsis");
  }

  for (let page = startPage; page <= endPage; page += 1) {
    items.push(page);
  }

  if (endPage < totalPages - 1) {
    items.push("end-ellipsis");
  }

  items.push(totalPages);

  return items;
});

function goToPage(page: number) {
  const params: Record<string, string> = {};

  if (statusFilter.value && statusFilter.value !== "all") {
    params.status = statusFilter.value;
  }

  if (propertyFilterId.value) {
    params.property_id = propertyFilterId.value;
  }

  if (roleFilter.value && roleFilter.value !== "all") {
    params.role = roleFilter.value;
  }

  params.page = String(page);

  router.get("/staff", params, {
    preserveState: true,
    replace: true,
  });
}

const staffStatusSummary = computed(() => {
  return props.staffStatusSummary;
});

function applyFilters() {
  appliedStatusFilter.value = statusFilter.value;
  appliedPropertyFilter.value = propertyFilterId.value;
  appliedRoleFilter.value = roleFilter.value;

  const params: Record<string, string> = {};

  if (statusFilter.value && statusFilter.value !== "all") {
    params.status = statusFilter.value;
  }

  if (propertyFilterId.value) {
    params.property_id = propertyFilterId.value;
  }

  if (roleFilter.value && roleFilter.value !== "all") {
    params.role = roleFilter.value;
  }

  router.get("/staff", params, {
    preserveState: true,
    replace: true,
  });
}

function clearFilters() {
  statusFilter.value = "";
  propertyFilterId.value = "";
  propertyFilterQuery.value = "";
  roleFilter.value = "";
  appliedStatusFilter.value = "";
  appliedPropertyFilter.value = "";
  appliedRoleFilter.value = "";

  router.get(
    "/staff",
    {},
    {
      preserveState: true,
      replace: true,
    }
  );
}

function getStatusColor(status: string): string {
  const colors = {
    active: "bg-emerald-100 text-emerald-800",
    inactive: "bg-gray-100 text-gray-800",
    on_leave: "bg-amber-100 text-amber-800",
  };

  return colors[status as keyof typeof colors] || "bg-muted text-muted-foreground";
}

defineOptions({
  layout: {
    breadcrumbs: [
      {
        title: "Staff",
        href: "/staff",
      },
    ],
  },
});

function getStaffFullName(member: Staff): string {
  const name = [member.first_name, member.last_name].filter(Boolean).join(" ");

  return name || member.email || "Unknown";
}

function getStaffAvatarUrl(member: Staff): string {
  const seed = encodeURIComponent(member.email.toLowerCase());
  const style = "pixel-art";

  return `https://api.dicebear.com/9.x/${style}/svg?seed=${seed}`;
}

const capitalize = (str: string) =>
  str
    .replace(/_/g, " ")
    .split(" ")
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
    .join(" ");
</script>

<template>
  <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
    <div class="grid gap-4 xl:grid-cols-[1.6fr_1fr]">
      <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between gap-4">
          <div>
            <h2 class="text-lg font-semibold text-foreground">Staff Filters</h2>
            <p class="text-sm text-muted-foreground">
              Search staff by status, property, or role.
            </p>
          </div>
          <Link
            href="/staff/create"
            class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
          >
            + Add Staff Member
          </Link>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
          <div>
            <label
              for="status-filter"
              class="mb-2 block text-sm font-medium text-muted-foreground"
              >Status</label
            >

            <Select v-model="statusFilter">
              <SelectTrigger id="status-filter" class="w-full">
                <SelectValue placeholder="All Statuses" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all"> All Statuses </SelectItem>
                <SelectItem v-for="status in staffStatuses" :key="status" :value="status">
                  {{ capitalize(status) }}
                </SelectItem>
              </SelectContent>
            </Select>
          </div>

          <div>
            <label
              for="property-filter"
              class="mb-2 block text-sm font-medium text-muted-foreground"
              >Property</label
            >

            <Input
              id="property-filter"
              type="text"
              v-model="propertyFilterQuery"
              list="property-filter-options"
              class="w-full rounded-lg border border-border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring"
              placeholder="Search property"
            />
            <datalist id="property-filter-options">
              <option
                v-for="property in properties"
                :key="property.id"
                :value="property.name"
              />
            </datalist>
          </div>

          <div>
            <label
              for="role-filter"
              class="mb-2 block text-sm font-medium text-muted-foreground"
              >Role</label
            >

            <Select v-model="roleFilter">
              <SelectTrigger id="role-filter" class="w-full">
                <SelectValue placeholder="All Roles" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">All Roles</SelectItem>
                <SelectItem v-for="role in staffRoles" :key="role" :value="role">
                  {{ capitalize(role) }}
                </SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-3">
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

      <div class="rounded-lg border border-border bg-card p-6 shadow-sm">
        <h3 class="text-lg font-semibold text-foreground mb-4">Staff Status Summary</h3>
        <div class="space-y-3">
          <div
            v-for="(count, status) in staffStatusSummary"
            :key="status"
            class="flex items-center justify-between"
          >
            <span class="text-sm text-muted-foreground capitalize">{{
              capitalize(status)
            }}</span>
            <span class="text-sm font-medium text-foreground">{{ count }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-border bg-card shadow-sm">
      <div class="border-b border-border px-6 py-5">
        <h3 class="text-lg font-semibold text-foreground">Staff List</h3>
        <p class="mt-1 text-sm text-muted-foreground">
          Showing {{ filteredStaff.length }} staff members from the current data set.
        </p>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-border">
          <thead class="bg-muted">
            <tr>
              <th
                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
              >
                Staff Member
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
              >
                Property
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
              >
                Role
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
              >
                Contact
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
              >
                Hire Date
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
              >
                Status
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-semibold tracking-wider text-muted-foreground uppercase"
              >
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border bg-card">
            <tr v-if="hasFetched && filteredStaff.length === 0">
              <td colspan="7" class="px-6 py-12 text-center">
                <div class="mx-auto max-w-xl space-y-2">
                  <p class="text-base font-semibold text-foreground">
                    No staff members found
                  </p>
                  <p class="text-sm text-muted-foreground">
                    Try clearing the filters or select a different status, property, or
                    role.
                  </p>
                </div>
              </td>
            </tr>
            <tr
              v-for="member in filteredStaff"
              :key="member.id"
              class="hover:bg-muted/80"
            >
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center gap-4">
                  <!--To disable Dicebear avatars and use the original placeholder, comment out the <img> block below and uncomment the SVG block. -->
                  <img
                    class="h-10 w-10 rounded-full border border-border object-cover"
                    :src="getStaffAvatarUrl(member)"
                    :alt="`Avatar for ${getStaffFullName(member)}`"
                  />

                  <!-- <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-muted/50 text-muted-foreground"
                  >
                    <svg
                      class="h-5 w-5"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                      />
                    </svg>
                  </div> -->

                  <div>
                    <div class="text-sm font-semibold text-foreground">
                      {{ getStaffFullName(member) }}
                    </div>
                    <div class="text-sm text-muted-foreground">
                      {{ member.email }}
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-foreground">
                  {{ member.property.name }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-foreground">
                  {{ capitalize(member.role) }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-foreground">
                  {{ member.phone || "N/A" }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-foreground">
                  {{ new Date(member.hire_date).toLocaleDateString() }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span
                  :class="[
                    'inline-flex rounded-full px-2 py-1 text-xs font-semibold',
                    getStatusColor(member.status),
                  ]"
                >
                  {{ capitalize(member.status) }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                <div class="flex flex-wrap gap-4 text-sm">
                  <Link
                    :href="`/staff/${member.id}`"
                    class="text-blue-500 hover:text-blue-400"
                    >View</Link
                  >
                  <Link
                    :href="`/staff/${member.id}/edit`"
                    class="text-indigo-500 hover:text-indigo-400"
                    >Edit</Link
                  >
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        class="flex flex-col gap-4 border-t border-border bg-card px-6 py-4 sm:flex-row sm:items-center sm:justify-between"
      >
        <p class="text-sm text-muted-foreground">
          Page {{ props.staff.current_page }} of
          {{ props.staff.last_page }}
        </p>
        <nav class="flex flex-wrap items-center gap-2" aria-label="Pagination">
          <button
            :disabled="props.staff.current_page === 1"
            @click="goToPage(props.staff.current_page - 1)"
            class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
          >
            Previous
          </button>

          <template v-for="item in pageNumbers" :key="item">
            <span
              v-if="item === 'start-ellipsis' || item === 'end-ellipsis'"
              class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-muted-foreground"
            >
              ...
            </span>
            <button
              v-else
              @click="goToPage(Number(item))"
              :class="[
                'inline-flex items-center justify-center rounded-md border px-3 py-2 text-sm font-medium transition',
                item === props.staff.current_page
                  ? 'border-blue-500 bg-blue-50 text-blue-600'
                  : 'border-border bg-background text-foreground hover:bg-muted',
              ]"
            >
              {{ item }}
            </button>
          </template>

          <button
            :disabled="props.staff.current_page === props.staff.last_page"
            @click="goToPage(props.staff.current_page + 1)"
            class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm font-medium text-foreground transition hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
          >
            Next
          </button>
        </nav>
      </div>
    </div>
  </div>
</template>
