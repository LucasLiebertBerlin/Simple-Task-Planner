<template>
  <div class="card task-item" :class="{ 'task-done': task.isDone, 'task-overdue': isOverdue }">
    <div v-if="!isEditing" class="task-view">
      <div class="task-header">
        <div class="task-checkbox">
          <input
            type="checkbox"
            :checked="task.isDone"
            @change="toggleStatus"
            :disabled="loading"
          />
        </div>
        <div class="task-content">
          <h3 class="task-title" :class="{ 'task-title-done': task.isDone }">
            {{ task.title }}
          </h3>
          <p v-if="task.description" class="task-description">
            {{ task.description }}
          </p>
          <div class="task-meta">
            <span v-if="task.dueDate" class="task-due-date" :class="{ 'overdue': isOverdue && !task.isDone }">
              Due: {{ formatDate(task.dueDate) }}
            </span>
          </div>
        </div>
      </div>
      <div class="task-actions">
        <button class="btn-secondary btn-sm" @click="startEdit" :disabled="loading">
          Edit
        </button>
        <button class="btn-danger btn-sm" @click="handleDelete" :disabled="loading">
          Delete
        </button>
      </div>
    </div>

    <div v-else class="task-edit">
      <div class="form-group">
        <input
          v-model="editData.title"
          type="text"
          placeholder="Task title"
          required
        />
      </div>
      <div class="form-group">
        <textarea
          v-model="editData.description"
          placeholder="Task description"
        ></textarea>
      </div>
      <div class="form-group">
        <input
          v-model="editData.dueDate"
          type="datetime-local"
        />
      </div>
      <div class="task-actions">
        <button class="btn-success btn-sm" @click="saveEdit" :disabled="loading || !editData.title.trim()">
          Save
        </button>
        <button class="btn-secondary btn-sm" @click="cancelEdit" :disabled="loading">
          Cancel
        </button>
      </div>
    </div>

    <div v-if="error" class="error-message">
      {{ error }}
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useTaskStore } from '../stores/taskStore'

const props = defineProps({
  task: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['task-updated', 'task-deleted'])
const taskStore = useTaskStore()

const isEditing = ref(false)
const loading = ref(false)
const error = ref(null)

const editData = reactive({
  title: '',
  description: '',
  dueDate: '',
})

const isOverdue = computed(() => {
  if (!props.task.dueDate || props.task.isDone) return false
  return new Date(props.task.dueDate) < new Date()
})

const formatDate = (dateString) => {
  const date = new Date(dateString)
  const now = new Date()
  const diffTime = date - now
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))

  const formatted = date.toLocaleDateString('de-DE', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })

  if (diffDays < 0) {
    return `${formatted} (Overdue)`
  } else if (diffDays === 0) {
    return `${formatted} (Today)`
  } else if (diffDays === 1) {
    return `${formatted} (Tomorrow)`
  }

  return formatted
}

const toggleStatus = async () => {
  loading.value = true
  error.value = null
  try {
    await taskStore.toggleTaskStatus(props.task.id)
    emit('task-updated')
  } catch (err) {
    error.value = 'Failed to update task status'
  } finally {
    loading.value = false
  }
}

const startEdit = () => {
  editData.title = props.task.title
  editData.description = props.task.description || ''
  editData.dueDate = props.task.dueDate 
    ? new Date(props.task.dueDate).toISOString().slice(0, 16)
    : ''
  isEditing.value = true
  error.value = null
}

const cancelEdit = () => {
  isEditing.value = false
  error.value = null
}

const saveEdit = async () => {
  loading.value = true
  error.value = null
  try {
    const updatedData = {
      title: editData.title.trim(),
      description: editData.description.trim() || null,
      dueDate: editData.dueDate ? new Date(editData.dueDate).toISOString() : null,
      isDone: props.task.isDone,
    }

    await taskStore.updateTask(props.task.id, updatedData)
    isEditing.value = false
    emit('task-updated')
  } catch (err) {
    error.value = 'Failed to update task'
  } finally {
    loading.value = false
  }
}

const handleDelete = async () => {
  if (!confirm('Are you sure you want to delete this task?')) {
    return
  }

  loading.value = true
  error.value = null
  try {
    await taskStore.deleteTask(props.task.id)
    emit('task-deleted')
  } catch (err) {
    error.value = 'Failed to delete task'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.task-item {
  transition: all 0.3s ease;
}

.task-item:hover {
  box-shadow: var(--shadow-lg);
}

.task-done {
  opacity: 0.7;
  background-color: #f0fdf4;
}

.task-overdue {
  border-left: 4px solid var(--danger-color);
}

.task-view {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.task-header {
  display: flex;
  gap: 1rem;
  align-items: flex-start;
}

.task-checkbox {
  flex-shrink: 0;
  padding-top: 0.25rem;
}

.task-content {
  flex: 1;
  min-width: 0;
}

.task-title {
  font-size: 1.125rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
  word-wrap: break-word;
}

.task-title-done {
  text-decoration: line-through;
  color: var(--text-secondary);
}

.task-description {
  color: var(--text-secondary);
  margin-bottom: 0.5rem;
  word-wrap: break-word;
}

.task-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
  font-size: 0.875rem;
}

.task-due-date {
  color: var(--text-secondary);
}

.task-due-date.overdue {
  color: var(--danger-color);
  font-weight: 600;
}

.task-actions {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}

.btn-sm {
  padding: 0.375rem 0.75rem;
  font-size: 0.8125rem;
}

.task-edit .form-group {
  margin-bottom: 0.75rem;
}

@media (min-width: 768px) {
  .task-view {
    flex-direction: row;
    justify-content: space-between;
    align-items: flex-start;
  }

  .task-actions {
    flex-shrink: 0;
  }
}

@media (max-width: 640px) {
  .task-actions button {
    flex: 1;
  }
}
</style>
