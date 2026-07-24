<template>
  <div class="min-h-screen bg-gray-100 flex flex-col justify-center items-center py-12 px-6">
    <!-- Header -->
    <div class="text-center mb-10">
      <div class="w-16 h-16 bg-blue-600 rounded-xl flex items-center justify-center font-bold text-3xl text-white mx-auto mb-4">S</div>
      <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Savarez Hub</h1>
      <p class="mt-2 text-gray-600">Centralized Infrastructure Management</p>
    </div>

    <!-- Login Form Component Container -->
    <div class="w-full max-w-md">
      <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-200">
        <!-- LoginForm Component -->
        <LoginForm />
      </div>
    </div>
  </div>
</template>

<script setup>
import LoginForm from '../components/auth/LoginForm.vue'
</script>
