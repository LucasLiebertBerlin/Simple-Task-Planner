<template>
  <div id="app">
    <header class="header">
      <div class="container">
        <h1 class="header-title">Task Manager</h1>
      </div>
    </header>
    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

<script setup>
</script>

<style scoped>
.header {
  background: var(--bg-primary);
  border-bottom: 1px solid var(--border);
  padding: 16px 0;
}

.header-title {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-primary);
  margin: 0;
}

.main-content {
  padding-top: 20px;
}
</style>
