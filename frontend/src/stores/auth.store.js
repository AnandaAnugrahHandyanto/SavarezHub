import { defineStore } from 'pinia'
import AuthService from '../services/auth/auth.service.js'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem('authToken') || null,
    user: null,
    authenticated: !!localStorage.getItem('authToken'),
    loading: false,
    initialized: false,
  }),

  actions: {
    async initialize() {
      if (this.token) {
        await this.fetchCurrentUser()
      }
      this.initialized = true
    },

    async login(email, password) {
      this.loading = true
      try {
        const response = await AuthService.login(email, password)
        this.token = response.data.data.token
        this.user = response.data.data.user
        this.authenticated = true
        localStorage.setItem('authToken', this.token)
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        await AuthService.logout()
      } catch (error) {
        console.error('Logout API failed, proceeding to clear local state')
      } finally {
        this.token = null
        this.user = null
        this.authenticated = false
        localStorage.removeItem('authToken')
      }
    },

    async fetchCurrentUser() {
      this.loading = true
      try {
        const response = await AuthService.me()
        this.user = response.data.data
        this.authenticated = true
      } catch (error) {
        this.token = null
        this.user = null
        this.authenticated = false
        localStorage.removeItem('authToken')
      } finally {
        this.loading = false
      }
    },
  },
})
