import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { taskApi } from '../services/api'

export const useTaskStore = defineStore('tasks', () => {
  const tasks = ref([])
  const loading = ref(false)
  const error = ref(null)

  const completedTasks = computed(() => 
    tasks.value.filter(task => task.isDone)
  )

  const pendingTasks = computed(() => 
    tasks.value.filter(task => !task.isDone)
  )

  const overdueTasks = computed(() => 
    tasks.value.filter(task => {
      if (!task.dueDate || task.isDone) return false
      return new Date(task.dueDate) < new Date()
    })
  )

  async function fetchTasks() {
    loading.value = true
    error.value = null
    try {
      tasks.value = await taskApi.getAllTasks()
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to fetch tasks'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function createTask(taskData) {
    loading.value = true
    error.value = null
    try {
      const newTask = await taskApi.createTask(taskData)
      tasks.value.push(newTask)
      return newTask
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to create task'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function updateTask(id, taskData) {
    loading.value = true
    error.value = null
    try {
      const updatedTask = await taskApi.updateTask(id, taskData)
      const index = tasks.value.findIndex(t => t.id === id)
      if (index !== -1) {
        tasks.value[index] = updatedTask
      }
      return updatedTask
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to update task'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function deleteTask(id) {
    loading.value = true
    error.value = null
    try {
      await taskApi.deleteTask(id)
      tasks.value = tasks.value.filter(t => t.id !== id)
    } catch (err) {
      error.value = err.response?.data?.message || 'Failed to delete task'
      throw err
    } finally {
      loading.value = false
    }
  }

  async function toggleTaskStatus(id) {
    const task = tasks.value.find(t => t.id === id)
    if (task) {
      await updateTask(id, { ...task, isDone: !task.isDone })
    }
  }

  return {
    tasks,
    loading,
    error,
    completedTasks,
    pendingTasks,
    overdueTasks,
    fetchTasks,
    createTask,
    updateTask,
    deleteTask,
    toggleTaskStatus,
  }
})
