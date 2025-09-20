<template>
  <AppLayout>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      <!-- Header Card -->
      <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-6 text-white overflow-hidden">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <h2 class="text-2xl font-bold flex items-center gap-2">
            🐔 Flock Details: {{ flock?.name ?? 'N/A' }}
          </h2>
          <div class="flex space-x-2">
            <Link
              :href="route('flocks.edit', flock?.id)"
              class="px-4 py-2 bg-indigo-500 hover:bg-indigo-700 text-white text-sm rounded-lg shadow transition duration-150"
            >
              ✏️ Edit
            </Link>
            <Link
              :href="route('flocks.index')"
              class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white text-sm rounded-lg shadow transition duration-150"
            >
              ⬅ Back
            </Link>
          </div>
        </div>
        <span class="absolute top-2 right-4 text-6xl opacity-20 select-none">🐔</span>
      </div>

      <!-- Flash Messages -->
      <transition name="fade">
        <div v-if="successMessage" class="bg-green-50 border-l-4 border-green-400 p-4 rounded shadow">
          {{ successMessage }}
        </div>
      </transition>
      <transition name="fade">
        <div v-if="errorMessage" class="bg-red-50 border-l-4 border-red-400 p-4 rounded shadow">
          {{ errorMessage }}
        </div>
      </transition>

      <!-- Flock Summary Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-r from-blue-100 to-blue-50 shadow rounded-lg p-5 text-center hover:shadow-lg transition relative overflow-hidden">
          <p class="text-sm text-gray-500 font-medium">Bird Count</p>
          <p class="text-2xl font-bold text-blue-600 mt-1">{{ flock?.current_count ?? '-' }} / {{ flock?.initial_count ?? '-' }}</p>
          <span class="absolute top-2 right-2 text-2xl opacity-10">🐣</span>
        </div>
        <div class="bg-gradient-to-r from-green-100 to-green-50 shadow rounded-lg p-5 text-center hover:shadow-lg transition relative overflow-hidden">
          <p class="text-sm text-gray-500 font-medium">Mortality Rate</p>
          <p class="text-2xl font-bold text-green-600 mt-1">{{ healthStats?.mortality_rate ?? '-' }}%</p>
          <span class="absolute top-2 right-2 text-2xl opacity-10">💀</span>
        </div>
        <div class="bg-gradient-to-r from-purple-100 to-purple-50 shadow rounded-lg p-5 text-center hover:shadow-lg transition relative overflow-hidden">
          <p class="text-sm text-gray-500 font-medium">Age</p>
          <p class="text-2xl font-bold text-purple-600 mt-1">{{ flock?.age_days ?? '-' }} days</p>
          <span class="absolute top-2 right-2 text-2xl opacity-10">⏳</span>
        </div>
        <div class="bg-gradient-to-r from-yellow-100 to-yellow-50 shadow rounded-lg p-5 text-center hover:shadow-lg transition relative overflow-hidden">
          <p class="text-sm text-gray-500 font-medium">Status</p>
          <span
            class="px-3 py-1 inline-flex text-sm font-semibold rounded-full mt-1"
            :class="{
              'bg-green-100 text-green-800': flock?.status === 'active',
              'bg-yellow-100 text-yellow-800': flock?.status === 'sold',
              'bg-red-100 text-red-800': flock?.status === 'culled',
              'bg-gray-100 text-gray-800': flock?.status === 'completed'
            }"
          >
            {{ flock?.status ?? '-' }}
          </span>
          <span class="absolute top-2 right-2 text-2xl opacity-10">📌</span>
        </div>
      </div>

      <!-- Health Records Table -->
      <div class="bg-white shadow rounded-lg p-5 hover:shadow-lg transition">
        <div class="flex justify-between items-center mb-4">
          <h3 class="font-semibold text-gray-700 text-lg">Health Records</h3>
          <button
            @click="openModal()"
            class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm transition"
          >
            ➕ Add Record
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm divide-y divide-gray-200">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase tracking-wider">Mortality</th>
                <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase tracking-wider">Feed (kg)</th>
                <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase tracking-wider">Avg. Weight</th>
                <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase tracking-wider">Notes</th>
                <th class="px-6 py-3 text-left font-medium text-gray-600 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="record in flock.healthRecords || []"
                :key="record.id"
                class="hover:bg-gray-50 transition"
              >
                <td class="px-6 py-3 text-gray-700 font-medium">{{ formatDate(record.record_date) }}</td>
                <td class="px-6 py-3">{{ record.mortality_count }}</td>
                <td class="px-6 py-3">{{ record.feed_consumption }}</td>
                <td class="px-6 py-3">{{ record.average_weight }} g</td>
                <td class="px-6 py-3 text-gray-500">{{ record.notes || '—' }}</td>
                <td class="px-6 py-3 space-x-1">
                  <button @click="openModal(record)" class="px-2 py-1 bg-yellow-400 text-white rounded text-xs">Edit</button>
                  <button @click="deleteRecord(record.id)" class="px-2 py-1 bg-red-500 text-white rounded text-xs">Delete</button>
                </td>
              </tr>
              <tr v-if="!flock?.healthRecords || flock.healthRecords.length === 0">
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">No health records found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal for Add/Edit Health Record -->
      <transition name="fade">
        <div v-if="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
          <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md relative">
            <h3 class="text-lg font-semibold mb-4">{{ editingRecord ? 'Edit' : 'Add' }} Health Record</h3>
            <form @submit.prevent="saveRecord">
              <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" v-model="form.record_date" class="mt-1 block w-full border rounded px-3 py-2" required>
              </div>
              <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Mortality</label>
                <input type="number" v-model.number="form.mortality_count" class="mt-1 block w-full border rounded px-3 py-2" min="0" required>
              </div>
              <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Feed (kg)</label>
                <input type="number" v-model.number="form.feed_consumption" class="mt-1 block w-full border rounded px-3 py-2" step="0.01" required>
              </div>
              <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700">Avg. Weight (g)</label>
                <input type="number" v-model.number="form.average_weight" class="mt-1 block w-full border rounded px-3 py-2">
              </div>
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea v-model="form.notes" class="mt-1 block w-full border rounded px-3 py-2" rows="3"></textarea>
              </div>

              <div class="flex justify-end space-x-2">
                <button type="button" @click="modalOpen = false" class="px-3 py-1 bg-gray-300 rounded">Cancel</button>
                <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">{{ editingRecord ? 'Update' : 'Add' }}</button>
              </div>
            </form>
          </div>
        </div>
      </transition>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  flock: Object,
  healthStats: Object,
  successMessage: String,
  errorMessage: String
});

const modalOpen = ref(false);
const editingRecord = ref(null);

const form = ref({
  record_date: '',
  mortality_count: 0,
  feed_consumption: 0,
  average_weight: 0,
  notes: ''
});

function openModal(record = null) {
  if (record) {
    editingRecord.value = record;
    form.value = { ...record };
  } else {
    editingRecord.value = null;
    form.value = {
      record_date: '',
      mortality_count: 0,
      feed_consumption: 0,
      average_weight: 0,
      notes: ''
    };
  }
  modalOpen.value = true;
}

function formatDate(date) {
  return new Date(date).toLocaleDateString();
}

function saveRecord() {
  if (editingRecord.value) {
    router.put(route('health-records.update', editingRecord.value.id), form.value, {
      onSuccess: () => modalOpen.value = false
    });
  } else {
    router.post(route('health-records.store', props.flock.id), form.value, {
      onSuccess: () => modalOpen.value = false
    });
  }
}

function deleteRecord(id) {
  if (!confirm('Are you sure you want to delete this record?')) return;
  router.delete(route('health-records.destroy', id));
}
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.2s;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
