import axios from 'axios'

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000'

const api = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
  },
})

export const taskApi = {
  async getAllTasks() {
    const response = await api.get('/tasks')
    return response.data
  },

  async createTask(task) {
    const response = await api.post('/tasks', task)
    return response.data
  },

  async updateTask(id, task) {
    const response = await api.put(`/tasks/${id}`, task)
    return response.data
  },

  async deleteTask(id) {
    await api.delete(`/tasks/${id}`)
  },
}

export default api
