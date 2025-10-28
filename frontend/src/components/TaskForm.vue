<template>
  <div class="card task-form">
    <div class="card-header">
      <h2 class="card-title">Add New Task</h2>
    </div>
    
    <form @submit.prevent="handleSubmit">
      <div class="form-group">
        <label for="title">Title *</label>
        <input
          id="title"
          v-model="formData.title"
          type="text"
          placeholder="Enter task title"
          required
          :disabled="loading"
        />
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea
          id="description"
          v-model="formData.description"
          placeholder="Enter task description (optional)"
          :disabled="loading"
        ></textarea>
      </div>

      <div class="form-group">
        <label for="dueDate">Due Date</label>
        <input
          id="dueDate"
          v-model="formData.dueDate"
          type="datetime-local"
          :disabled="loading"
        />
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary" :disabled="loading || !formData.title.trim()">
          <span v-if="loading">Creating...</span>
          <span v-else>Create Task</span>
        </button>
        <button type="button" class="btn-secondary" @click="resetForm" :disabled="loading">
          Clear
        </button>
      </div>

      <div v-if="error" class="error-message">
        {{ error }}
      </div>

      <div v-if="success" class="success-message">
        Task created successfully!
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useTaskStore } from '../stores/taskStore'

const emit = defineEmits(['task-created'])
const taskStore = useTaskStore()

const formData = reactive({
  title: '',
  description: '',
  dueDate: '',
})

const loading = ref(false)
const error = ref(null)
const success = ref(false)

const resetForm = () => {
  formData.title = ''
  formData.description = ''
  formData.dueDate = ''
  error.value = null
  success.value = false
}

const handleSubmit = async () => {
  loading.value = true
  error.value = null
  success.value = false

  try {
    const taskData = {
      title: formData.title.trim(),
      description: formData.description.trim() || null,
      dueDate: formData.dueDate ? new Date(formData.dueDate).toISOString() : null,
      isDone: false,
    }

    await taskStore.createTask(taskData)
    
    success.value = true
    resetForm()
    emit('task-created')

    setTimeout(() => {
      success.value = false
    }, 3000)
  } catch (err) {
    error.value = err.response?.data?.error || 'Failed to create task'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.task-form {
  margin-bottom: 2rem;
}

.form-title {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 1.5rem;
  color: var(--text-primary);
}

.form-group {
  margin-bottom: 1.25rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: var(--text-primary);
  font-size: 0.875rem;
}

.form-actions {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.form-actions button {
  flex: 1;
  min-width: 120px;
}

@media (max-width: 640px) {
  .form-actions button {
    width: 100%;
  }
}
</style>
