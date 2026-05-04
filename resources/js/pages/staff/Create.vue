<script setup lang="ts">
import { useForm } from "@inertiajs/vue3";
import { router } from "@inertiajs/vue3";
import { ArrowLeft } from "lucide-vue-next";
import { ref, watch } from "vue";
import { Input } from "@/components/ui/input";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";

interface Property {
  id: number;
  name: string;
}

interface Props {
  properties: Property[];
}

const props = defineProps<Props>();

const form = useForm({
  property_id: "",
  full_name: "",
  email: "",
  phone: "",
  role: "",
  status: "active",
  hire_date: new Date().toISOString().split('T')[0], // Today's date in YYYY-MM-DD format
});

const propertyName = ref("");

watch(propertyName, (newValue) => {
  const matchingProperty = props.properties.find(
    (property) => property.name.toLowerCase() === newValue.toLowerCase().trim()
  );

  form.property_id = matchingProperty ? String(matchingProperty.id) : "";
});

const staffStatuses = ["active", "inactive", "on_leave"];
const staffRoles = ["manager", "housekeeper", "receptionist", "maintenance", "chef", "server"];

function submit() {
  form.post("/staff", {
    onSuccess: () => {
      router.visit("/staff");
    },
  });
}

const humanize = (str: string) =>
  str
    .replace(/_/g, " ")
    .split(" ")
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
    .join(" ");

defineOptions({
  layout: {
    breadcrumbs: [
      {
        title: "Staff",
        href: "/staff",
      },
      {
        title: "Create Staff Member",
        href: "/staff/create",
      },
    ],
  },
});
</script>

<template>
  <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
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
        <h1 class="text-2xl font-bold text-foreground">Create New Staff Member</h1>
        <p class="text-muted-foreground">Add a new staff member to your property</p>
      </div>

      <form @submit.prevent="submit" class="space-y-6">
        <div class="grid gap-6 md:grid-cols-2">
          <!-- Property -->
          <div>
            <label
              for="property_name"
              class="block text-sm font-medium text-foreground mb-2"
            >
              Property <span class="text-red-500">*</span>
            </label>
            <Input
              id="property_name"
              type="text"
              v-model="propertyName"
              list="property-options"
              class="w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring"
              placeholder="Search property"
            />
            <datalist id="property-options">
              <option
                v-for="property in props.properties"
                :key="property.id"
                :value="property.name"
              />
            </datalist>
            <p v-if="form.errors.property_id" class="mt-1 text-sm text-red-500">
              {{ form.errors.property_id }}
            </p>
          </div>

          <!-- Full Name -->
          <div>
            <label
              for="full_name"
              class="block text-sm font-medium text-foreground mb-2"
            >
              Full Name <span class="text-red-500">*</span>
            </label>
            <Input
              id="full_name"
              v-model="form.full_name"
              type="text"
              placeholder="e.g., John Doe"
              :class="[
                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                form.errors.full_name ? 'border-red-500' : 'border-border',
              ]"
            />
            <p v-if="form.errors.full_name" class="mt-1 text-sm text-red-500">
              {{ form.errors.full_name }}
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
              placeholder="e.g., john.doe@example.com"
              :class="[
                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                form.errors.email ? 'border-red-500' : 'border-border',
              ]"
            />
            <p v-if="form.errors.email" class="mt-1 text-sm text-red-500">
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
              placeholder="e.g., +1 (555) 123-4567"
              :class="[
                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                form.errors.phone ? 'border-red-500' : 'border-border',
              ]"
            />
            <p v-if="form.errors.phone" class="mt-1 text-sm text-red-500">
              {{ form.errors.phone }}
            </p>
          </div>

          <!-- Role -->
          <div>
            <label for="role" class="block text-sm font-medium text-foreground mb-2">
              Role <span class="text-red-500">*</span>
            </label>

            <Select v-model="form.role">
              <SelectTrigger
                id="role"
                :class="[
                  'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                  form.errors.role ? 'border-red-500' : 'border-border',
                ]"
              >
                <SelectValue placeholder="Select role" />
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

            <p v-if="form.errors.role" class="mt-1 text-sm text-red-500">
              {{ form.errors.role }}
            </p>
          </div>

          <!-- Status -->
          <div>
            <label for="status" class="block text-sm font-medium text-foreground mb-2">
              Status <span class="text-red-500">*</span>
            </label>

            <Select v-model="form.status">
              <SelectTrigger
                id="status"
                :class="[
                  'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                  form.errors.status ? 'border-red-500' : 'border-border',
                ]"
              >
                <SelectValue placeholder="Select status" />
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

            <p v-if="form.errors.status" class="mt-1 text-sm text-red-500">
              {{ form.errors.status }}
            </p>
          </div>

          <!-- Hire Date -->
          <div>
            <label for="hire_date" class="block text-sm font-medium text-foreground mb-2">
              Hire Date <span class="text-red-500">*</span>
            </label>
            <Input
              id="hire_date"
              v-model="form.hire_date"
              type="date"
              :class="[
                'w-full rounded-lg border bg-background px-3 py-2 text-sm text-foreground focus:border-ring focus:outline-none focus:ring-2 focus:ring-ring',
                form.errors.hire_date ? 'border-red-500' : 'border-border',
              ]"
            />
            <p v-if="form.errors.hire_date" class="mt-1 text-sm text-red-500">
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
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
          >
            <span v-if="form.processing">Creating...</span>
            <span v-else>Create Staff Member</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>
