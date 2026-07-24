import apiClient from '../http/api.js'

class AuthService {
  login(email, password) {
    return apiClient.post('/auth/login', { email, password })
  }

  logout() {
    return apiClient.post('/auth/logout')
  }

  me() {
    return apiClient.get('/auth/me')
  }
}

export default new AuthService()
