import apiClient from '../http/api.js'

class UsersService {
  getUsers() {
    return apiClient.get('/users').then(response => response.data)
  }

  getUser(id) {
    return apiClient.get(`/users/${id}`).then(response => response.data)
  }

  createUser(data) {
    return apiClient.post('/users', data).then(response => response.data)
  }

  updateUser(id, data) {
    return apiClient.put(`/users/${id}`, data).then(response => response.data)
  }

  deleteUser(id) {
    return apiClient.delete(`/users/${id}`).then(response => response.data)
  }
}

export default new UsersService()
