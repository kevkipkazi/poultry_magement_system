<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Edit Health Record for {{ flock.name }}
      </h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">
            <div class="flex justify-between items-center mb-6">
              <h1 class="text-2xl font-semibold text-gray-800">Edit Health Record</h1>
              <Link 
                :href="route('flocks.health-records.index', flock.id)" 
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md"
              >
                Back to Records
              </Link>
            </div>
            
            <form @submit.prevent="submit">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                  <h3 class="text-lg font-medium text-gray-800">Basic Information</h3>
                  
                  <div>
                    <label for="record_date" class="block text-sm font-medium text-gray-700">Record Date *</label>
                    <input 
                      type="date" 
                      id="record_date" 
                      v-model="form.record_date" 
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-500': errors.record_date }"
                    />
                    <p v-if="errors.record_date" class="mt-1 text-sm text-red-600">{{ errors.record_date }}</p>
                  </div>
                  
                  <div>
                    <label for="mortality_count" class="block text-sm font-medium text-gray-700">Mortality Count *</label>
                    <input 
                      type="number" 
                      id="mortality_count" 
                      v-model="form.mortality_count" 
                      min="0" 
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-500': errors.mortality_count }"
                    />
                    <p v-if="errors.mortality_count" class="mt-1 text-sm text-red-600">{{ errors.mortality_count }}</p>
                  </div>
                  
                  <div>
                    <label for="feed_consumption" class="block text-sm font-medium text-gray-700">Feed Consumption (kg) *</label>
                    <input 
                      type="number" 
                      id="feed_consumption" 
                      v-model="form.feed_consumption" 
                      step="0.01" 
                      min="0" 
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-500': errors.feed_consumption }"
                    />
                    <p v-if="errors.feed_consumption" class="mt-1 text-sm text-red-600">{{ errors.feed_consumption }}</p>
                  </div>
                </div>
                
                <!-- Additional Information -->
                <div class="space-y-4">
                  <h3 class="text-lg font-medium text-gray-800">Additional Information</h3>
                  
                  <div>
                    <label for="average_weight" class="block text-sm font-medium text-gray-700">Average Weight (g)</label>
                    <input 
                      type="number" 
                      id="average_weight" 
                      v-model="form.average_weight" 
                      step="0.01" 
                      min="0" 
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-500': errors.average_weight }"
                    />
                    <p v-if="errors.average_weight" class="mt-1 text-sm text-red-600">{{ errors.average_weight }}</p>
                  </div>
                  
                  <div>
                    <label for="temperature" class="block text-sm font-medium text-gray-700">Temperature (°C)</label>
                    <input 
                      type="number" 
                      id="temperature" 
                      v-model="form.temperature" 
                      step="0.1" 
                      min="0" 
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-500': errors.temperature }"
                    />
                    <p v-if="errors.temperature" class="mt-1 text-sm text-red-600">{{ errors.temperature }}</p>
                  </div>
                  
                  <div>
                    <label for="humidity" class="block text-sm font-medium text-gray-700">Humidity (%)</label>
                    <input 
                      type="number" 
                      id="humidity" 
                      v-model="form.humidity" 
                      step="0.1" 
                      min="0" 
                      max="100" 
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                      :class="{ 'border-red-500': errors.humidity }"
                    />
                    <p v-if="errors.humidity" class="mt-1 text-sm text-red-600">{{ errors.humidity }}</p>
                  </div>
                </div>
              </div>
              
              <!-- Notes Section -->
              <div class="mt-6">
                <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea 
                  id="notes" 
                  v-model="form.notes" 
                  rows="3" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  :class="{ 'border-red-500': errors.notes }"
                ></textarea>
                <p v-if="errors.notes" class="mt-1 text-sm text-red-600">{{ errors.notes }}</p>
              </div>
              
              <div class="mt-6 flex justify-end space-x-3">
                <Link 
                  :href="route('flocks.health-records.index', flock.id)" 
                  class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md"
                >
                  Cancel
                </Link>
                <button 
                  type="submit" 
                  class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md"
                  :disabled="form.processing"
                >
                  {{ form.processing ? 'Updating...' : 'Update Record' }}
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
import { Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  flock: Object,
  healthRecord: Object,
  errors: Object
});

const form = useForm({
  record_date: props.healthRecord.record_date,
  mortality_count: props.healthRecord.mortality_count,
  feed_consumption: props.healthRecord.feed_consumption,
  average_weight: props.healthRecord.average_weight,
  temperature: props.healthRecord.temperature,
  humidity: props.healthRecord.humidity,
  notes: props.healthRecord.notes || ''
});

function submit() {
  form.put(route('flocks.health-records.update', [props.flock.id, props.healthRecord.id]));
}
</script>