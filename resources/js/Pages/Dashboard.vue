<template>
  <AuthenticatedLayout>
    <div class="py-6">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">
            <h1 class="text-2xl font-semibold text-gray-800 mb-6">Dashboard</h1>
            
            <!-- Statistics Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
              <StatCard 
                title="Total Flocks" 
                :value="stats.total_flocks || 0" 
                icon="flock"
                color="blue"
              />
              <StatCard 
                title="Active Flocks" 
                :value="stats.active_flocks || 0" 
                icon="active"
                color="green"
              />
              <StatCard 
                title="Total Birds" 
                :value="stats.total_birds || 0" 
                icon="birds"
                color="indigo"
              />
              <StatCard 
                title="Mortality Rate" 
                :value="(stats.mortality_rate || 0) + '%'" 
                icon="health"
                color="red"
              />
            </div>
            
            <!-- Recent Activity -->
            <div class="mb-8" v-if="recentActivities && recentActivities.length">
              <h2 class="text-xl font-semibold text-gray-700 mb-4">Recent Activity</h2>
              <ActivityFeed :activities="recentActivities" />
            </div>
            
            <!-- Flock Health Overview -->
            <div v-if="healthData && healthData.length">
              <h2 class="text-xl font-semibold text-gray-700 mb-4">Flock Health Overview</h2>
              <HealthOverviewChart :health-data="healthData" />
            </div>

            <!-- Empty state if no data -->
            <div v-else class="text-center py-12">
              <p class="text-gray-500">No data available yet. Create your first flock to get started.</p>
              <Link 
                :href="route('flocks.create')" 
                class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
              >
                Create First Flock
              </Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatCard from '@/Components/StatCard.vue';
import ActivityFeed from '@/Components/ActivityFeed.vue';
import HealthOverviewChart from '@/Components/HealthOverviewChart.vue';

defineProps({
  stats: {
    type: Object,
    default: () => ({})
  },
  recentActivities: {
    type: Array,
    default: () => []
  },
  healthData: {
    type: Array,
    default: () => []
  }
});
</script>
