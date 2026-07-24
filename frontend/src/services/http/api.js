import axios from 'axios'

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api'

const apiClient = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  },
})

// Request Interceptor
apiClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('authToken')
    if (token) {
      config.headers.common['Authorization'] = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response Interceptor
apiClient.interceptors.response.use(
  (response) => {
    // Handle successful responses if needed, but mostly pass through
    return response
  },
  (error) => {
    if (error.response) {
      // The request was made and the server responded with a status code
      // that falls out of the range of 2xx
      const { status, data } = error.response

      // Handle specific status codes
      if (status === 401 || status === 403) {
        // TODO: Implement automatic logout or redirect to login
        console.warn('Unauthorized or Forbidden: Redirecting to login...')
      } else if (status === 422) {
        // Validation errors
        console.error('Validation Errors:', data.errors)
      } else if (status === 500) {
        // Server error
        console.error('Server Error:', data.message)
      }
    } else if (error.request) {
      // The request was made but no response was received
      console.error('No response received:', error.request)
    } else {
      // Something happened in setting up the request that triggered an Error
      console.error('Request Setup Error:', error.message)
    }

    return Promise.reject(error)
  }
)

export default apiClient
