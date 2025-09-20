<template>
  <AppLayout>
    <!-- Page Header -->
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="font-bold text-2xl text-gray-800">🐔 Flocks Management</h2>
        <Link
          :href="route('flocks.create')"
          class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow transition"
        >
          <i class="fas fa-plus mr-2"></i> Add New Flock
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
        <!-- Filters -->
        <div class="bg-white shadow rounded-xl p-6">
          <h3 class="font-semibold text-gray-700 mb-4">Filters</h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Search</label>
              <input
                type="text"
                v-model="filters.search"
                placeholder="Search flocks..."
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Type</label>
              <select
                v-model="filters.type"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
              >
                <option value="">All Types</option>
                <option value="broiler">Broiler</option>
                <option value="layer">Layer</option>
                <option value="breeder">Breeder</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Status</label>
              <select
                v-model="filters.status"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
              >
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="sold">Sold</option>
                <option value="culled">Culled</option>
                <option value="completed">Completed</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Card Grid -->
        <div
          v-if="flocks.data.length"
          class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
        >
          <div
            v-for="flock in flocks.data"
            :key="flock.id"
            class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition"
          >
            <!-- Header -->
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-bold text-lg text-gray-800">
                {{ flock.name }}
              </h3>
              <span
                class="px-2 py-1 text-xs font-medium rounded-full"
                :class="{
                  'bg-blue-100 text-blue-700': flock.type === 'broiler',
                  'bg-green-100 text-green-700': flock.type === 'layer',
                  'bg-purple-100 text-purple-700': flock.type === 'breeder'
                }"
              >
                {{ flock.type }}
              </span>
            </div>

            <!-- Stats -->
            <div class="space-y-2 text-sm text-gray-600 mb-4">
              <p><i class="fas fa-drumstick-bite mr-2 text-blue-500"></i>
                <span class="font-medium">{{ flock.current_count }}</span> /
                {{ flock.initial_count }} birds
              </p>
              <p><i class="fas fa-calendar-alt mr-2 text-green-500"></i>
                Age: <span class="font-medium">{{ flock.age_days }}</span> days
              </p>
              <p>
                <i class="fas fa-tag mr-2 text-purple-500"></i>
                Status:
                <span
                  class="px-2 py-1 text-xs font-medium rounded-full"
                  :class="{
                    'bg-green-100 text-green-700': flock.status === 'active',
                    'bg-yellow-100 text-yellow-700': flock.status === 'sold',
                    'bg-red-100 text-red-700': flock.status === 'culled',
                    'bg-gray-100 text-gray-700': flock.status === 'completed'
                  }"
                >
                  {{ flock.status }}
                </span>
              </p>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-3 text-sm">
              <Link
                :href="route('flocks.show', flock.id)"
                class="text-blue-600 hover:text-blue-800"
              >
                <i class="fas fa-eye"></i>
              </Link>
              <Link
                :href="route('flocks.edit', flock.id)"
                class="text-indigo-600 hover:text-indigo-800"
              >
                <i class="fas fa-edit"></i>
              </Link>
              <button
                @click="deleteFlock(flock)"
                class="text-red-600 hover:text-red-800"
              >
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div
          v-else
          class="bg-white rounded-xl shadow p-10 text-center text-gray-500"
        >
          <i class="fas fa-dove text-4xl text-gray-400 mb-4"></i>
          <p>No flocks found.</p>
          <Link
            :href="route('flocks.create')"
            class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700"
          >
            Create your first flock
          </Link>
        </div>

        <!-- Pagination -->
        <Pagination :links="flocks.links" class="mt-6" />
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from "@inertiajs/vue3";
import { reactive, watch } from "vue";
import { debounce } from "lodash";
import AppLayout from "@/Layouts/AppLayout.vue";
import Pagination from "@/Components/UI/Pagination.vue";

const props = defineProps({
  flocks: Object,
  filters: Object,
});

const filters = reactive({
  search: props.filters.search || "",
  type: props.filters.type || "",
  status: props.filters.status || "",
});

// Watch filters with debounce
watch(
  filters,
  debounce(() => {
    router.get(route("flocks.index"), filters, {
      preserveState: true,
      replace: true,
    });
  }, 300)
);

function deleteFlock(flock) {
  if (confirm("Are you sure you want to delete this flock?")) {
    router.delete(route("flocks.destroy", flock.id));
  }
}
</script>
