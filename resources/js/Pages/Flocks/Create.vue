<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        🐔 Create New Flock
      </h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
              <h1 class="text-2xl font-semibold text-gray-800">New Flock Details</h1>
              <Link 
                :href="route('flocks.index')" 
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md shadow-sm transition"
              >
                ← Back to List
              </Link>
            </div>
            
            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-8">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="bg-gray-50 p-4 rounded-lg shadow-inner space-y-4">
                  <h3 class="text-lg font-medium text-gray-800 border-b pb-2">Basic Information</h3>
                  
                  <!-- Name -->
                  <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Flock Name *</label>
                    <input 
                      type="text" id="name" v-model="form.name"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                      :class="{ 'border-red-500': errors.name }"
                    />
                    <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
                  </div>

                  <!-- Type -->
                  <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Flock Type *</label>
                    <select 
                      id="type" v-model="form.type"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                      :class="{ 'border-red-500': errors.type }"
                    >
                      <option value="">Select Type</option>
                      <option value="broiler">Broiler</option>
                      <option value="layer">Layer</option>
                      <option value="breeder">Breeder</option>
                    </select>
                    <p v-if="errors.type" class="mt-1 text-sm text-red-600">{{ errors.type }}</p>
                  </div>

                  <!-- Initial Count -->
                  <div>
                    <label for="initial_count" class="block text-sm font-medium text-gray-700">Initial Bird Count *</label>
                    <input 
                      type="number" id="initial_count" min="1"
                      v-model="form.initial_count"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                      :class="{ 'border-red-500': errors.initial_count }"
                    />
                    <p v-if="errors.initial_count" class="mt-1 text-sm text-red-600">{{ errors.initial_count }}</p>
                  </div>

                  <!-- Arrival Date -->
                  <div>
                    <label for="arrival_date" class="block text-sm font-medium text-gray-700">Arrival Date *</label>
                    <input 
                      type="date" id="arrival_date" v-model="form.arrival_date"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                      :class="{ 'border-red-500': errors.arrival_date }"
                    />
                    <p v-if="errors.arrival_date" class="mt-1 text-sm text-red-600">{{ errors.arrival_date }}</p>
                  </div>
                </div>
                
                <!-- Additional Information -->
                <div class="bg-gray-50 p-4 rounded-lg shadow-inner space-y-4">
                  <h3 class="text-lg font-medium text-gray-800 border-b pb-2">Additional Information</h3>
                  
                  <!-- Source -->
                  <div>
                    <label for="source" class="block text-sm font-medium text-gray-700">Source *</label>
                    <input 
                      type="text" id="source" v-model="form.source"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                      :class="{ 'border-red-500': errors.source }"
                    />
                    <p v-if="errors.source" class="mt-1 text-sm text-red-600">{{ errors.source }}</p>
                  </div>
                  
                  <!-- Status -->
                  <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                    <select 
                      id="status" v-model="form.status"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                      :class="{ 'border-red-500': errors.status }"
                    >
                      <option value="active">Active</option>
                      <option value="sold">Sold</option>
                      <option value="culled">Culled</option>
                      <option value="completed">Completed</option>
                    </select>
                    <p v-if="errors.status" class="mt-1 text-sm text-red-600">{{ errors.status }}</p>
                  </div>

                  <!-- Notes -->
                  <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea 
                      id="notes" rows="3" v-model="form.notes"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200"
                      :class="{ 'border-red-500': errors.notes }"
                    ></textarea>
                    <p v-if="errors.notes" class="mt-1 text-sm text-red-600">{{ errors.notes }}</p>
                  </div>
                </div>
              </div>
              
              <!-- Buttons -->
              <div class="flex justify-end space-x-3 pt-4 border-t">
                <Link 
                  :href="route('flocks.index')" 
                  class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md shadow-sm transition"
                >
                  Cancel
                </Link>
                <button 
                  type="submit" 
                  class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md shadow-sm transition disabled:opacity-50"
                  :disabled="form.processing"
                >
                  {{ form.processing ? 'Creating...' : 'Create Flock' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const form = useForm({
  name: '',
  type: '',
  initial_count: '',
  arrival_date: '',
  source: '',
  status: 'active',
  notes: ''
})

const props = defineProps({
  errors: Object
})

function submit() {
  form.post(route('flocks.store'))
}
</script>
