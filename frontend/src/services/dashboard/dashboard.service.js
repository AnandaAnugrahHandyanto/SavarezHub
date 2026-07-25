import apiClient from '../http/api.js'

class DashboardService {
  getDashboard() {
    return apiClient.get('/dashboard')
      .then(response => response.data)
  }
}

export default new DashboardService()
