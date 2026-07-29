<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-semibold text-gray-800">Users</h1>
      <button
        v-if="!showForm"
        @click="openCreateForm"
        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors"
      >
        New User
      </button>
    </div>

    <!-- Search and Filters -->
    <div v-if="!showForm" class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search by name or email..."
          class="col-span-1 md:col-span-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500"
          @input="handleSearch"
        />
        <select v-model="filters.verified" @change="applyFilters" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <option value="">All Verification</option>
          <option value="1">Verified</option>
          <option value="0">Unverified</option>
        </select>
        <input v-model="filters.created_from" type="date" @change="applyFilters" class="px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="From Date" />
        <input v-model="filters.created_to" type="date" @change="applyFilters" class="px-3 py-2 border border-gray-300 rounded-lg text-sm" placeholder="To Date" />
      </div>
      <div class="flex justify-end">
        <button @click="clearFilters" class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 underline">
          Clear Filters
        </button>
      </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden relative">
      <!-- Loading Overlay -->
      <div v-if="loading" class="absolute inset-0 bg-white/50 z-10 flex items-center justify-center">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>

      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th @click="handleSort('name')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
              Name {{ getSortIndicator('name') }}
            </th>
            <th @click="handleSort('email')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
              Email {{ getSortIndicator('email') }}
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th @click="handleSort('created_at')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
              Created At {{ getSortIndicator('created_at') }}
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="user in users" :key="user.id">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ user.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.email }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                    {{ user.role?.name || 'No Role' }}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.status ?? '-' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              {{ user.created_at ? new Date(user.created_at).toLocaleDateString() : '-' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
              <button @click="openEditForm(user)" class="text-blue-600 hover:text-blue-800 font-medium mr-3">Edit</button>
              <button @click="openDeleteDialog(user)" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
            </td>
          </tr>
          <tr v-if="users.length === 0 && !loading">
            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
              <p class="text-lg">No users found.</p>
              <p class="text-sm mt-1">Try changing your search keyword or clearing the filters.</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="paginationData.total > 0" class="flex items-center justify-between">
      <div class="text-sm text-gray-700">
        Showing {{ paginationData.from }} to {{ paginationData.to }} of {{ paginationData.total }} results
      </div>
      <div class="flex gap-2">
        <button @click="goToPage(currentPage - 1)" :disabled="currentPage === 1" class="px-3 py-1 border rounded-lg text-sm disabled:opacity-50">Previous</button>
        <button v-for="page in totalPages" :key="page" @click="goToPage(page)" class="px-3 py-1 border rounded-lg text-sm" :class="page === currentPage ? 'bg-blue-600 text-white' : ''">{{ page }}</button>
        <button @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages" class="px-3 py-1 border rounded-lg text-sm disabled:opacity-50">Next</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import UsersService from '../services/users/users.service.js'

const router = useRouter()
const route = useRoute()

const users = ref([])
const loading = ref(true)
const searchQuery = ref(route.query.search || '')
const currentPage = ref(parseInt(route.query.page) || 1)
const totalPages = ref(1)
const filters = ref({
  verified: route.query.verified || '',
  created_from: route.query.created_from || '',
  created_to: route.query.created_to || ''
})
const currentSort = ref(route.query.sort || 'created_at')
const currentOrder = ref(route.query.order || 'desc')
const paginationData = ref({ from: 0, to: 0, total: 0 })

// Update URL params
function updateURL() {
  router.push({
    query: {
      ...filters.value,
      search: searchQuery.value || undefined,
      page: currentPage.value,
      sort: currentSort.value,
      order: currentOrder.value
    }
  })
}

async function fetchUsers(page = currentPage.value) {
  loading.value = true
  currentPage.value = page
  updateURL()
  try {
    const response = await UsersService.getUsers(page, 10, searchQuery.value, currentSort.value, currentOrder.value, filters.value)
    users.value = response.data
    totalPages.value = response.meta.last_page
    paginationData.value = response.meta
  } finally {
    loading.value = false
  }
}

const showForm = ref(false)
const editingUser = ref(null)

function openCreateForm() {
  showForm.value = true
  editingUser.value = null
}

function openEditForm(user) {
  editingUser.value = user
  showForm.value = true
}

function openDeleteDialog(user) {
  if (confirm('Are you sure you want to delete this user?')) {
    UsersService.deleteUser(user.id).then(() => fetchUsers(currentPage.value))
  }
}
let searchTimeout = null
function handleSearch() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    currentPage.value = 1
    fetchUsers(1)
  }, 500)
}

function applyFilters() {
  currentPage.value = 1
  fetchUsers(1)
}

function clearFilters() {
  searchQuery.value = ''
  filters.value = { verified: '', created_from: '', created_to: '' }
  currentSort.value = 'created_at'
  currentOrder.value = 'desc'
  currentPage.value = 1
  fetchUsers(1)
}

function handleSort(field) {
  if (currentSort.value === field) {
    currentOrder.value = currentOrder.value === 'asc' ? 'desc' : 'asc'
  } else {
    currentSort.value = field
    currentOrder.value = 'asc'
  }
  fetchUsers(1)
}

function getSortIndicator(field) {
  if (currentSort.value !== field) return ''
  return currentOrder.value === 'asc' ? '▲' : '▼'
}

function goToPage(page) {
  if (page >= 1 && page <= totalPages.value) fetchUsers(page)
}

onMounted(() => fetchUsers(currentPage.value))
</script>
