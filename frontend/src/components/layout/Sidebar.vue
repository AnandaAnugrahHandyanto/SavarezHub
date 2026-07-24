<template>
  <aside class="fixed inset-y-0 left-0 w-[260px] bg-gray-900 text-white flex flex-col z-30 shadow-xl">
    <!-- Header -->
    <div class="h-16 flex items-center px-6 border-b border-gray-800">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center font-bold text-lg">S</div>
        <h1 class="text-lg font-bold tracking-tight">Savarez Hub</h1>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4">
      <ul class="space-y-1 px-3">
        <li v-for="item in navItems" :key="item.to">
          <router-link
            :to="item.to"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-200"
            :class="isActive(item.to) 
              ? 'bg-blue-600 text-white shadow-lg' 
              : 'text-gray-400 hover:bg-gray-800 hover:text-white'"
          >
            <span>{{ item.label }}</span>
          </router-link>
        </li>
      </ul>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-800 text-[10px] text-gray-500 uppercase tracking-widest text-center">
      v1.0.0
    </div>
  </aside>
</template>

<script setup>
import { useRoute } from 'vue-router'

const route = useRoute()

const navItems = [
  { label: 'Dashboard', to: '/' },
  { label: 'Users', to: '/users' },
  { label: 'Servers', to: '/servers' },
  { label: 'Agents', to: '/agents' },
  { label: 'Logs', to: '/logs' },
  { label: 'Settings', to: '/settings' },
]

function isActive(path) {
  if (path === '/') return route.path === '/'
  return route.path.startsWith(path)
}
</script>
