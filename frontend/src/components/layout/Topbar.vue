<template>
  <header class="fixed top-0 right-0 left-[260px] h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-20">
    <!-- Page Title -->
    <div>
      <h2 class="text-lg font-semibold text-gray-800">Dashboard</h2>
    </div>

    <!-- Right Side Elements -->
    <div class="flex items-center gap-6">
      <!-- Search Placeholder -->
      <div class="relative">
        <input 
          type="text" 
          placeholder="Search..." 
          class="w-64 pl-4 pr-10 py-1.5 border border-gray-300 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
      </div>

      <!-- Notification Icon Placeholder -->
      <button class="relative text-gray-500 hover:text-gray-700">
        <span class="w-5 h-5 block border-2 border-current rounded-sm"></span>
        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
      </button>

      <!-- User Avatar Placeholder -->
      <div class="flex items-center gap-3">
        <div class="text-right hidden sm:block">
          <p class="text-sm font-medium text-gray-700">Admin</p>
          <p class="text-xs text-gray-500">Administrator</p>
        </div>
        <div class="w-9 h-9 rounded-full bg-blue-100 border border-blue-200 flex items-center justify-center text-sm font-bold text-blue-600 uppercase">
          A
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
// Placeholder for future logic
</script>
