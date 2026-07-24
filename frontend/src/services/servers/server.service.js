import apiClient from '../http/api.js'

class ServerService {
  index() {
    return apiClient.get('/servers')
  }

  show(id) {
    return apiClient.get(`/servers/${id}`)
  }

  store(data) {
    return apiClient.post('/servers', data)
  }

  update(id, data) {
    return apiClient.put(`/servers/${id}`, data)
  }

  destroy(id) {
    return apiClient.delete(`/servers/${id}`)
  }
}

export default new ServerService()
