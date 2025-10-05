<template>
  <div class="dashboard">
    <!-- Welcome Section -->
    <div class="welcome-section">
      <h1 class="welcome-title">Bem-vindo, {{ user?.name || 'Usuário' }}!</h1>
      <p class="welcome-subtitle">Gerencie seus negócios de forma eficiente e organizada</p>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-content">
      <p class="info-text">Módulos serão adicionados aqui conforme solicitado.</p>
    </div>
  </div>
</template>

<script setup>
import { computed, inject } from 'vue'
import { useAuthStore } from '@/stores/auth'

// Composables
const authStore = useAuthStore()

// Inject
const sidebarCollapsed = inject('sidebarCollapsed', false)

// Computed
const user = computed(() => authStore.getUser)
</script>

<style scoped>
.dashboard {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.welcome-section {
  text-align: center;
  margin-bottom: 40px;
  padding: 40px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}

.welcome-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #1f2937;
  margin: 0 0 16px 0;
}

.welcome-subtitle {
  font-size: 1.2rem;
  color: #6b7280;
  margin: 0;
}

.dashboard-content {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  text-align: center;
}

.info-text {
  font-size: 1.1rem;
  color: #6b7280;
  margin: 0;
}

/* Responsividade */
@media (max-width: 768px) {
  .dashboard {
    padding: 15px;
  }
  
  .welcome-section {
    padding: 30px 20px;
  }
  
  .welcome-title {
    font-size: 2rem;
  }
  
  .welcome-subtitle {
    font-size: 1rem;
  }
}

@media (max-width: 480px) {
  .dashboard {
    padding: 10px;
  }
  
  .welcome-section {
    padding: 20px 15px;
  }
  
  .welcome-title {
    font-size: 1.75rem;
  }
  
  .dashboard-content {
    padding: 20px 15px;
  }
}
</style>
