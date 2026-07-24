import apiClient from '../http/api.js'

class UserService {
  index() {
    return apiClient.get('/users')
  }

  show(id) {
    return apiClient.get(`/users/${id}`)
  }

  store(data) {
    return apiClient.post('/users', data)
  }

  update(id, data) {
    return apiClient.put(`/users/${id}`, data)
  }

  destroy(id) {
    return apiClient.delete(`/users/${id}`)
  }
}

export default new UserService()
