<template>
  <div class="bg-gray-50 p-4 rounded-md">
    <h3 class="text-lg font-medium text-gray-800 mb-4">Health Overview</h3>
    <div class="h-64 flex items-end space-x-2">
      <div v-for="(item, index) in healthData" :key="index" class="flex flex-col items-center">
        <div 
          :style="{ height: item.value * 2 + 'px' }" 
          class="w-8 bg-blue-500 rounded-t"
        ></div>
        <span class="text-xs text-gray-500 mt-2">{{ item.label }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  healthData: Array
});
</script>