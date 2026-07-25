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
    <div v-if="!showForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div class="col-span-1 md:col-span-1">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search..."
          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
          @input="handleSearch"
        />
      </div>
      <div>
        <select v-model="filters.verified" @change="fetchUsers(1)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <option value="">All Verification</option>
          <option value="1">Verified</option>
          <option value="0">Unverified</option>
        </select>
      </div>
      <div>
        <input v-model="filters.created_from" type="date" @change="fetchUsers(1)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" />
      </div>
      <div>
        <input v-model="filters.created_to" type="date" @change="fetchUsers(1)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm" />
      </div>
    </div>

    <!-- Delete User Modal -->
    <div v-if="showDeleteDialog" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Delete User</h2>
        <p class="text-sm text-gray-600 mb-4">Are you sure you want to delete this user?</p>
        <div class="bg-gray-50 p-3 rounded text-sm mb-6">
          <p><strong>Name:</strong> {{ userToDelete?.name }}</p>
          <p><strong>Email:</strong> {{ userToDelete?.email }}</p>
        </div>
        <div class="flex gap-3">
          <button @click="closeDeleteDialog" class="flex-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg">Cancel</button>
          <button @click="handleDelete" :disabled="deleting" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg disabled:opacity-50">
            {{ deleting ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Create/Edit User Form Modal -->
    <div v-if="showForm" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">{{ editingUser ? 'Edit User' : 'Create User' }}</h2>

        <!-- Validation Errors -->
        <div v-if="validationErrors.length > 0" class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg">
          <ul class="list-disc list-inside">
            <li v-for="(err, index) in validationErrors" :key="index">{{ err }}</li>
          </ul>
        </div>

        <!-- Success Message -->
        <div v-if="successMessage" class="mb-4 p-3 bg-green-50 border border-green-200 text-green-600 text-sm rounded-lg">
          {{ successMessage }}
        </div>

        <form @submit.prevent="handleSubmit" class="space-y-4">
          <!-- Name -->
          <div>
            <label for="edit-name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input
              id="edit-name"
              v-model="form.name"
              type="text"
              required
              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>

          <!-- Email -->
          <div>
            <label for="edit-email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input
              id="edit-email"
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>

          <!-- Password -->
          <div>
            <label for="edit-password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-gray-400">(optional)</span></label>
            <input
              id="edit-password"
              v-model="form.password"
              type="password"
              autocomplete="new-password"
              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>

          <!-- Confirm Password -->
          <div v-if="form.password">
            <label for="edit-password-confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <input
              id="edit-password-confirmation"
              v-model="form.password_confirmation"
              type="password"
              autocomplete="new-password"
              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>

          <!-- Buttons -->
          <div class="flex gap-3 pt-2">
            <button
              type="submit"
              :disabled="submitting"
              class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ submitting ? 'Saving...' : (editingUser ? 'Update User' : 'Create User') }}
            </button>
            <button
              type="button"
              @click="closeForm"
              class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors"
            >
              Cancel
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-10 text-gray-500">
      Loading...
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-50 p-4 rounded-lg border border-red-200 text-red-600">
      {{ error }}
    </div>

    <!-- Empty State -->
    <div v-else-if="users.length === 0" class="text-center py-10 text-gray-500 bg-white rounded-lg border border-gray-200">
      {{ searchQuery ? `No users found matching "${searchQuery}"` : 'No users found.' }}
    </div>

    <!-- Users Table -->
    <div v-else class="bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th @click="handleSort('name')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
              Name <span class="text-gray-400">{{ getSortIndicator('name') }}</span>
            </th>
            <th @click="handleSort('email')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
              Email <span class="text-gray-400">{{ getSortIndicator('email') }}</span>
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th @click="handleSort('created_at')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100">
              Created At <span class="text-gray-400">{{ getSortIndicator('created_at') }}</span>
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="user in users" :key="user.id">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ user.name }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.email }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.role ?? '-' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.status ?? '-' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.created_at ? new Date(user.created_at).toLocaleDateString() : '-' }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
              <button @click="openEditForm(user)" class="text-blue-600 hover:text-blue-800 font-medium mr-3">Edit</button>
              <button @click="openDeleteDialog(user)" class="text-red-600 hover:text-red-800 font-medium">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <div class="text-sm text-gray-700">
          Showing <span class="font-medium">{{ paginationData.from }}</span> to <span class="font-medium">{{ paginationData.to }}</span> of <span class="font-medium">{{ paginationData.total }}</span> results
        </div>
        <div class="flex gap-2">
          <!-- Previous Button -->
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            :class="currentPage === 1 ? 'bg-gray-100 text-gray-400' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'"
          >
            Previous
          </button>

          <!-- Page Numbers -->
          <button
            v-for="page in totalPages"
            :key="page"
            @click="goToPage(page)"
            class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors"
            :class="page === currentPage ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'"
          >
            {{ page }}
          </button>

          <!-- Next Button -->
          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
            class="px-3 py-1.5 text-sm font-medium rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            :class="currentPage === totalPages ? 'bg-gray-100 text-gray-400' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import UsersService from '../services/users/users.service.js'

const users = ref([])
const loading = ref(true)
const error = ref(null)

const showForm = ref(false)
const showDeleteDialog = ref(false)
const userToDelete = ref(null)
const deleting = ref(false)

const submitting = ref(false)
const validationErrors = ref([])
const successMessage = ref('')
const editingUser = ref(null)

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

// Search state
const searchQuery = ref('')
let searchTimeout = null

// Filtering state
const filters = ref({
  verified: '',
  created_from: '',
  created_to: ''
})

// Sorting state
const currentSort = ref('created_at')
const currentOrder = ref('desc')

// Pagination state
const currentPage = ref(1)
const totalPages = ref(1)
const paginationData = ref({
  current_page: 1,
  last_page: 1,
  per_page: 10,
  total: 0,
  from: 0,
  to: 0,
  links: []
})

function openCreateForm() {
  editingUser.value = null
  form.value = { name: '', email: '', password: '', password_confirmation: '' }
  validationErrors.value = []
  successMessage.value = ''
  showForm.value = true
}

function openEditForm(user) {
  editingUser.value = user
  form.value = { name: user.name, email: user.email, password: '', password_confirmation: '' }
  validationErrors.value = []
  successMessage.value = ''
  showForm.value = true
}

function closeForm() {
  showForm.value = false
  editingUser.value = null
  validationErrors.value = []
  successMessage.value = ''
}

function openDeleteDialog(user) {
  userToDelete.value = user
  showDeleteDialog.value = true
}

function closeDeleteDialog() {
  showDeleteDialog.value = false
  userToDelete.value = null
}

function handleSearch() {
  if (searchTimeout) {
    clearTimeout(searchTimeout)
  }
  searchTimeout = setTimeout(() => {
    currentPage.value = 1
    fetchUsers(1)
  }, 300)
}

function handleSort(field) {
  if (currentSort.value === field) {
    // Toggle order: asc -> desc -> default
    if (currentOrder.value === 'asc') {
      currentOrder.value = 'desc'
    } else {
      currentOrder.value = 'asc'
    }
  } else {
    currentSort.value = field
    currentOrder.value = 'asc'
  }
  currentPage.value = 1
  fetchUsers(1)
}

function getSortIndicator(field) {
  if (currentSort.value !== field) return ''
  return currentOrder.value === 'asc' ? '↑' : '↓'
}

async function fetchUsers(page = 1) {
  try {
    loading.value = true
    const response = await UsersService.getUsers(page, 10, searchQuery.value, currentSort.value, currentOrder.value, filters.value)

    // Edge case: if we requested a page that no longer exists (e.g. after delete),
    // go back to the last available page
    if (response.meta.current_page > response.meta.last_page && response.meta.last_page > 0) {
      currentPage.value = response.meta.last_page
      loading.value = false
      await fetchUsers(response.meta.last_page)
      return
    }

    users.value = response.data
    currentPage.value = response.meta.current_page
    totalPages.value = response.meta.last_page
    paginationData.value = {
      current_page: response.meta.current_page,
      last_page: response.meta.last_page,
      per_page: response.meta.per_page,
      total: response.meta.total,
      from: response.meta.from,
      to: response.meta.to,
      links: response.meta.links
    }
  } catch (err) {
    error.value = 'Failed to load users. Please try again later.'
    console.error(err)
  } finally {
    loading.value = false
  }
}

async function goToPage(page) {
  if (page < 1 || page > totalPages.value) return
  await fetchUsers(page)
}

async function handleDelete() {
  if (!userToDelete.value) return

  deleting.value = true
  try {
    await UsersService.deleteUser(userToDelete.value.id)
    successMessage.value = 'User deleted successfully.'
    closeDeleteDialog()
    await fetchUsers(currentPage.value)
  } catch (err) {
    console.error('Delete failed:', err)
    error.value = err.response?.data?.message || 'Failed to delete user.'
  } finally {
    deleting.value = false
  }
}

async function handleSubmit() {
  submitting.value = true
  validationErrors.value = []
  successMessage.value = ''

  try {
    if (editingUser.value) {
      const payload = { name: form.value.name, email: form.value.email }
      if (form.value.password) {
        payload.password = form.value.password
        payload.password_confirmation = form.value.password_confirmation
      }
      await UsersService.updateUser(editingUser.value.id, payload)
      successMessage.value = 'User updated successfully.'
    } else {
      await UsersService.createUser(form.value)
      successMessage.value = 'User created successfully.'
    }
    showForm.value = false
    await fetchUsers(currentPage.value)
  } catch (err) {
    if (err.response?.status === 422) {
      const errors = err.response.data.errors
      validationErrors.value = Object.values(errors).flat()
    } else {
      validationErrors.value = ['An unexpected error occurred.']
    }
  } finally {
    submitting.value = false
  }
}

onMounted(() => fetchUsers(1))
</script>
