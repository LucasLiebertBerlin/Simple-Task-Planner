<template>
  <div class="container">
    <div class="task-list-container">
      <!-- Statistics -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-value">{{ taskStore.tasks.length }}</div>
          <div class="stat-label">Total Tasks</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ taskStore.pendingTasks.length }}</div>
          <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ taskStore.completedTasks.length }}</div>
          <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card stat-warning" v-if="taskStore.overdueTasks.length > 0">
          <div class="stat-value">{{ taskStore.overdueTasks.length }}</div>
          <div class="stat-label">Overdue</div>
        </div>
      </div>

      <!-- Error Message -->
      <div v-if="taskStore.error" class="error-message">
        {{ taskStore.error }}
      </div>

      <!-- Add Task Form -->
      <TaskForm @task-created="handleTaskCreated" />

      <!-- Loading State -->
      <div v-if="taskStore.loading && taskStore.tasks.length === 0" class="spinner"></div>

      <!-- Task List -->
      <div v-else class="tasks-section">
        <div v-if="taskStore.tasks.length === 0" class="empty-state">
          <p>No tasks yet. Create your first task above.</p>
        </div>

        <div v-else>
          <!-- Pending Tasks -->
          <div v-if="taskStore.pendingTasks.length > 0" class="task-group">
            <h2 class="task-group-title">Pending Tasks</h2>
            <TaskItem
              v-for="task in taskStore.pendingTasks"
              :key="task.id"
              :task="task"
              @task-updated="handleTaskUpdated"
              @task-deleted="handleTaskDeleted"
            />
          </div>

          <!-- Completed Tasks -->
          <div v-if="taskStore.completedTasks.length > 0" class="task-group">
            <h2 class="task-group-title">Completed Tasks</h2>
            <TaskItem
              v-for="task in taskStore.completedTasks"
              :key="task.id"
              :task="task"
              @task-updated="handleTaskUpdated"
              @task-deleted="handleTaskDeleted"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useTaskStore } from '../stores/taskStore'
import TaskForm from '../components/TaskForm.vue'
import TaskItem from '../components/TaskItem.vue'

const taskStore = useTaskStore()

onMounted(async () => {
  await taskStore.fetchTasks()
})

const handleTaskCreated = () => {
  // Task already added to store by TaskForm
}

const handleTaskUpdated = () => {
  // Task already updated in store by TaskItem
}

const handleTaskDeleted = () => {
  // Task already removed from store by TaskItem
}
</script>

<style scoped>
.task-list-container {
  max-width: 800px;
  margin: 0 auto;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: var(--bg-primary);
  border: 1px solid var(--border);
  padding: 16px;
  text-align: center;
  border-radius: 2px;
}

.stat-warning {
  border-color: var(--danger);
}

.stat-value {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 0.25rem;
}

.stat-label {
  font-size: 0.875rem;
  opacity: 0.9;
}

.tasks-section {
  margin-top: 2rem;
}

.task-group {
  margin-bottom: 2rem;
}

.task-group-title {
  font-size: 1.25rem;
  font-weight: 600;
  margin-bottom: 1rem;
  color: var(--text-primary);
}

.empty-state {
  text-align: center;
  padding: 3rem 1rem;
  color: var(--text-secondary);
  font-size: 1.125rem;
}

@media (min-width: 768px) {
  .stats-grid {
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  }
}
</style>
