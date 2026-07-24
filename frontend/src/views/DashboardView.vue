<template>
  <div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
      <div v-for="stat in stats" :key="stat.label" class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <p class="text-sm text-gray-500 font-medium">{{ stat.label }}</p>
        <p class="text-2xl font-bold text-gray-900 mt-1">{{ stat.value }}</p>
      </div>
    </div>

    <!-- Data Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Latest Heartbeat -->
      <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 class="font-semibold text-gray-800 mb-4">Latest Heartbeat</h3>
        <div class="space-y-3 text-sm text-gray-600">
          <p>Agent-01: 2 mins ago</p>
          <p>Agent-02: 5 mins ago</p>
          <p>Agent-03: 8 mins ago</p>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 class="font-semibold text-gray-800 mb-4">Recent Activity</h3>
        <div class="space-y-3 text-sm text-gray-600">
          <p>User admin login</p>
          <p>Server-01 registered</p>
          <p>Agent-04 deployment</p>
        </div>
      </div>

      <!-- Server Status -->
      <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 class="font-semibold text-gray-800 mb-4">Server Status</h3>
        <div class="space-y-3 text-sm text-gray-600">
          <p>Server-01: Online</p>
          <p>Server-02: Online</p>
          <p>Server-03: Offline</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const stats = [
  { label: 'Total Users', value: '12' },
  { label: 'Total Servers', value: '8' },
  { label: 'Total Agents', value: '24' },
  { label: 'Online Agents', value: '21' },
  { label: 'Offline Agents', value: '3' },
]
</script>
