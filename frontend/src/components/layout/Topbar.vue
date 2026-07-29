<template>
  <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
    <!-- Left -->
    <div class="flex items-center gap-3">
      <button @click="$emit('toggle-sidebar')" class="lg:hidden text-gray-600 hover:text-gray-900">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
      <h2 class="text-lg font-semibold text-gray-800">Savarez Hub</h2>
    </div>

    <!-- Right -->
    <div class="flex items-center gap-4">
      <div class="hidden md:flex items-center gap-3">
        <div class="text-right">
          <p class="text-sm font-medium text-gray-700">{{ authStore.user?.role?.name || 'User' }}</p>
          <button @click="handleLogout" class="text-xs text-red-500 hover:text-red-700 font-medium">Logout</button>
        </div>
        <div class="w-9 h-9 rounded-full bg-blue-100 border border-blue-200 flex items-center justify-center text-sm font-bold text-blue-600 uppercase">
          A
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth.store.js'

defineEmits(['toggle-sidebar'])

const router = useRouter()
const authStore = useAuthStore()

async function handleLogout() {
  await authStore.logout()
  router.push('/login')
}
</script>
