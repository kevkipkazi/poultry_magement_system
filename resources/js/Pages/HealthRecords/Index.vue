<template>
  <AppLayout>
    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
      <h2 class="text-2xl font-bold mb-4">🐣 Health Records for {{ flock.name }}</h2>
      <table class="min-w-full divide-y divide-gray-200">
        <thead>
          <tr>
            <th>Date</th>
            <th>Mortality</th>
            <th>Feed (kg)</th>
            <th>Avg. Weight</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="record in healthRecords.data" :key="record.id">
            <td>{{ new Date(record.record_date).toLocaleDateString() }}</td>
            <td>{{ record.mortality_count }}</td>
            <td>{{ record.feed_consumption }}</td>
            <td>{{ record.average_weight }}</td>
            <td>{{ record.notes || '-' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
const props = defineProps({
  flock: Object,
  healthRecords: Object
});
</script>
