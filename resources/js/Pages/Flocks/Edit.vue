<template>
  <AppLayout>
    <div class="py-10">
      <div class="max-w-5xl mx-auto px-6 lg:px-8">
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">

          <!-- Card Header -->
          <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
              <h1 class="text-2xl font-bold text-white">Edit Flock Details</h1>
              <p class="text-white/80 mt-1">{{ flock.name }}</p>
            </div>

            <Link
              :href="route('flocks.index')"
              class="self-start sm:self-auto text-sm font-medium bg-white text-gray-800 hover:bg-gray-100 px-4 py-2 rounded-lg shadow-sm transition"
            >
              ← Back to List
            </Link>
          </div>

          <!-- Form -->
          <form @submit.prevent="submit" class="p-8 space-y-12">

            <!-- Section: Basic Information -->
            <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                📌 Basic Information
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Name -->
                <div>
                  <label for="name" class="block text-sm font-medium text-gray-600">Flock Name *</label>
                  <input
                    type="text"
                    id="name"
                    v-model="form.name"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                    :class="{ 'border-red-500': errors.name }"
                  />
                  <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                </div>

                <!-- Type -->
                <div>
                  <label for="type" class="block text-sm font-medium text-gray-600">Flock Type *</label>
                  <select
                    id="type"
                    v-model="form.type"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                    :class="{ 'border-red-500': errors.type }"
                  >
                    <option disabled value="">Select type</option>
                    <option value="broiler">Broiler</option>
                    <option value="layer">Layer</option>
                    <option value="breeder">Breeder</option>
                  </select>
                  <p v-if="errors.type" class="mt-1 text-sm text-red-600">{{ errors.type }}</p>
                </div>

                <!-- Current Count -->
                <div>
                  <label for="current_count" class="block text-sm font-medium text-gray-600">Current Bird Count *</label>
                  <input
                    type="number"
                    id="current_count"
                    v-model.number="form.current_count"
                    min="0"
                    :max="flock.initial_count"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                    :class="{ 'border-red-500': errors.current_count || form.current_count > flock.initial_count }"
                  />
                  <p v-if="errors.current_count" class="mt-1 text-sm text-red-600">{{ errors.current_count }}</p>
                  <p v-else-if="form.current_count > flock.initial_count" class="mt-1 text-sm text-red-600">
                    Current count cannot exceed initial count ({{ flock.initial_count }})
                  </p>
                  <p class="mt-1 text-sm text-gray-500">Initial Count: {{ flock.initial_count }}</p>
                </div>

              </div>
            </div>

            <!-- Section: Additional Information -->
            <div>
              <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                📖 Additional Information
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Status -->
                <div>
                  <label for="status" class="block text-sm font-medium text-gray-600">Status *</label>
                  <select
                    id="status"
                    v-model="form.status"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                    :class="{ 'border-red-500': errors.status }"
                  >
                    <option disabled value="">Select status</option>
                    <option value="active">Active</option>
                    <option value="sold">Sold</option>
                    <option value="culled">Culled</option>
                    <option value="completed">Completed</option>
                  </select>
                  <p v-if="errors.status" class="mt-1 text-sm text-red-600">{{ errors.status }}</p>
                </div>

                <!-- Notes -->
                <div>
                  <label for="notes" class="block text-sm font-medium text-gray-600">Notes</label>
                  <textarea
                    id="notes"
                    v-model="form.notes"
                    rows="4"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm px-3 py-2 focus:border-blue-500 focus:ring focus:ring-blue-200"
                    :class="{ 'border-red-500': errors.notes }"
                  ></textarea>
                  <p v-if="errors.notes" class="mt-1 text-sm text-red-600">{{ errors.notes }}</p>
                </div>

              </div>
            </div>

            <!-- Section: Read-only -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
              <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                ℹ️ Read-only Information
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                <div>
                  <span class="block text-gray-500">Initial Bird Count</span>
                  <p class="text-gray-900 font-medium">{{ flock.initial_count }}</p>
                </div>
                <div>
                  <span class="block text-gray-500">Arrival Date</span>
                  <p class="text-gray-900 font-medium">{{ formatDate(flock.arrival_date) }}</p>
                </div>
                <div>
                  <span class="block text-gray-500">Source</span>
                  <p class="text-gray-900 font-medium">{{ flock.source }}</p>
                </div>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 border-t pt-6">
              <Link
                :href="route('flocks.show', flock.id)"
                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition"
              >
                Cancel
              </Link>
              <button
                type="submit"
                class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow-md transition disabled:opacity-50"
                :disabled="form.processing || form.current_count > flock.initial_count"
              >
                {{ form.processing ? 'Updating...' : 'Update Flock' }}
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  flock: Object,
  errors: Object
});

// Use Inertia form
const form = useForm({
  name: props.flock.name,
  type: props.flock.type,
  current_count: props.flock.current_count,
  status: props.flock.status,
  notes: props.flock.notes || ''
});

// Submit handler
function submit() {
  form.put(route('flocks.update', props.flock.id));
}

// Helper to format date
function formatDate(dateString) {
  const options = { year: 'numeric', month: 'short', day: 'numeric' };
  return new Date(dateString).toLocaleDateString(undefined, options);
}
</script>
