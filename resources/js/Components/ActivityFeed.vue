<template>
  <div class="flow-root">
    <ul role="list" class="-mb-8">
      <li v-for="(activity, activityIdx) in activities" :key="activity.id">
        <div class="relative pb-8">
          <span v-if="activityIdx !== activities.length - 1" 
                class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" 
                aria-hidden="true" />
          <div class="relative flex space-x-3">
            <div>
              <span :class="[activity.iconBackground, 'h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white']">
                <!-- Simple icon representation -->
                <span class="text-white text-sm">{{ activity.iconText }}</span>
              </span>
            </div>
            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
              <div>
                <p class="text-sm text-gray-500">
                  {{ activity.content }}
                </p>
              </div>
              <div class="text-right text-sm whitespace-nowrap text-gray-500">
                <time :datetime="activity.datetime">{{ activity.date }}</time>
              </div>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</template>

<script setup>
defineProps({
  activities: Array
});
</script>