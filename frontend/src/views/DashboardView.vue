<template>
  <div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <p class="text-sm text-gray-500 font-medium">Total Users</p>
        <p class="text-2xl font-bold text-gray-900">{{ dashboard?.total_users ?? 0 }}</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <p class="text-sm text-gray-500 font-medium">Total Servers</p>
        <p class="text-2xl font-bold text-gray-900">{{ dashboard?.total_servers ?? 0 }}</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <p class="text-sm text-gray-500 font-medium">Total Agents</p>
        <p class="text-2xl font-bold text-gray-900">{{ dashboard?.total_agents ?? 0 }}</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <p class="text-sm text-gray-500 font-medium">Online Agents</p>
        <p class="text-2xl font-bold text-green-600">{{ dashboard?.online_agents ?? 0 }}</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <p class="text-sm text-gray-500 font-medium">Offline Agents</p>
        <p class="text-2xl font-bold text-red-600">{{ dashboard?.offline_agents ?? 0 }}</p>
      </div>
    </div>

    <!-- Data Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 col-span-1 lg:col-span-1">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Latest Heartbeat</h3>
        <p class="text-gray-500 text-sm">No data available.</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 col-span-1 lg:col-span-2">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h3>
        <p class="text-gray-500 text-sm">No recent activity.</p>
      </div>
      <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 col-span-1 lg:col-span-3">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Server Status</h3>
        <p class="text-gray-500 text-sm">No server status data.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DashboardService from '../services/dashboard/dashboard.service.js'

const dashboard = ref(null)

onMounted(async () => {
  try {
    const response = await DashboardService.getDashboard()
    dashboard.value = response.data
  } catch (error) {
    console.error('Failed to load dashboard statistics:', error)
  }
})
</script>
