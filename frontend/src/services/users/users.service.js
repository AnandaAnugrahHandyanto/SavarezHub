import apiClient from '../http/api.js'

class UsersService {
  getUsers(page = 1, perPage = 10, search = '', sort = 'created_at', order = 'desc', filters = {}) {
    const params = new URLSearchParams({ page, per_page: perPage, sort, order, ...filters })
    if (search) {
      params.append('search', search)
    }
    // Remove empty filters
    for (const key in filters) {
      if (!filters[key]) params.delete(key)
    }
    return apiClient.get(`/users?${params.toString()}`).then(response => response.data)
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
