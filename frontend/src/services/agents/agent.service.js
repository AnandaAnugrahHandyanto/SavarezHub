import apiClient from '../http/api.js'

class AgentService {
  index() {
    return apiClient.get('/agents')
  }

  show(id) {
    return apiClient.get(`/agents/${id}`)
  }

  store(data) {
    return apiClient.post('/agents', data)
  }

  update(id, data) {
    return apiClient.put(`/agents/${id}`, data)
  }

  destroy(id) {
    return apiClient.delete(`/agents/${id}`)
  }
}

export default new AgentService()
