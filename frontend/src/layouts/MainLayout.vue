<template>
  <div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 w-[260px] bg-gray-900 text-white flex flex-col z-30">
      <!-- Sidebar Header -->
      <div class="h-16 flex items-center px-6 border-b border-gray-800">
        <h1 class="text-lg font-bold tracking-wide">Savarez Hub</h1>
      </div>

      <!-- Sidebar Navigation -->
      <nav class="flex-1 overflow-y-auto py-4">
        <ul class="space-y-1 px-3">
          <li v-for="item in navItems" :key="item.to">
            <router-link
              :to="item.to"
              class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
              :class="isActive(item.to)
                ? 'bg-gray-800 text-white'
                : 'text-gray-400 hover:bg-gray-800 hover:text-white'"
            >
              <span>{{ item.label }}</span>
            </router-link>
          </li>
        </ul>
      </nav>

      <!-- Sidebar Footer -->
      <div class="p-4 border-t border-gray-800">
        <p class="text-xs text-gray-500 text-center">&copy; 2026 Savarez Hub</p>
      </div>
    </aside>

    <!-- Main Area -->
    <div class="ml-[260px] flex flex-col flex-1 min-h-screen">
      <!-- Topbar -->
      <header class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-20">
        <div>
          <h2 class="text-sm font-semibold text-gray-700">Dashboard</h2>
        </div>
        <div class="flex items-center gap-4">
          <div class="text-right">
            <p class="text-sm text-gray-500">Admin</p>
            <button @click="handleLogout" class="text-xs text-red-500 hover:text-red-700 font-medium">Logout</button>
          </div>
          <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-xs font-bold text-gray-600">
            A
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 mt-16 p-6 overflow-y-auto">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth.store.js'

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}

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
