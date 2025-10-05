<template>
  <div class="usuarios">

    <div class="page-content">
      <!-- Barra de ações com busca e botões -->
      <div class="actions-bar">
        <div class="search-container">
          <div class="search-input-wrapper">
            <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input
              v-model="searchTerm"
              type="text"
              placeholder="Buscar usuários..."
              class="search-input"
              @input="handleSearch"
            />
          </div>
        </div>
        
        <div class="buttons-container">
          <button @click="openFilterModal" class="btn-filter" :class="{ 'active': hasActiveFilters }" title="Filtrar usuários">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
            </svg>
            Filtros
            <span v-if="hasActiveFilters" class="filter-badge">{{ getActiveFiltersCount }}</span>
          </button>
          
          <router-link to="/usuarios/criar" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Novo Usuário
          </router-link>
        </div>
      </div>

      <!-- Mensagem de sucesso -->
      <transition name="fade">
        <div v-if="successVisible" class="success-message">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22,4 12,14.01 9,11.01"/>
          </svg>
          {{ successMessage }}
          <button @click="successVisible = false" class="close-success" title="Fechar">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
      </transition>

      <!-- Tabela de usuários -->
      <div class="table-container">
        <div v-if="usersStore.loading" class="loading-container">
          <div class="spinner"></div>
          <p>Carregando usuários...</p>
        </div>

        <div v-else-if="filteredUsers.length === 0" class="empty-state">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
          <h3 v-if="searchTerm.trim()">Nenhum usuário encontrado</h3>
          <h3 v-else>Nenhum usuário encontrado</h3>
          <p v-if="searchTerm.trim()">Tente ajustar os termos de busca</p>
          <p v-else>Clique em "Novo Usuário" para começar</p>
        </div>

        <table class="users-table">
          <thead>
            <tr>
              <th>Avatar</th>
              <th>Nome</th>
              <th>Função</th>
              <th>Status</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="user in filteredUsers" :key="user.id" class="user-row">
              <td class="avatar-cell">
                <div class="user-avatar">
                  <img v-if="user.avatar" :src="user.avatar" :alt="user.name" />
                  <div v-else class="avatar-placeholder">
                    {{ user.name.charAt(0).toUpperCase() }}
                  </div>
                </div>
              </td>
              <td class="name-cell">{{ user.name }}</td>
              <td class="role-cell">
                <span class="role-badge" :class="user.role === 'Administrador' ? 'admin' : 'user'">
                  {{ user.role }}
                </span>
              </td>
              <td class="status-cell">
                <span class="status-badge" :class="user.is_active ? 'active' : 'inactive'">
                  {{ user.is_active ? 'Ativo' : 'Inativo' }}
                </span>
              </td>
              <td class="actions-cell">
                <div class="actions">
                  <router-link :to="`/usuarios/editar/${user.id}`" class="btn-icon edit" title="Editar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                      <path d="m18.5 2.5 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                  </router-link>
                  <button @click="confirmDelete(user)" class="btn-icon delete" title="Excluir">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M3 6h18"/>
                      <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                      <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>



    <!-- Modal de Confirmação de Exclusão -->
    <div v-if="showDeleteModal && userToDelete" class="modal-overlay" @click="closeDeleteModal">
      <div class="modal delete-modal" @click.stop>
        <!-- Header com ícone de alerta -->
        <div class="delete-header">
          <div class="delete-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
              <line x1="12" y1="9" x2="12" y2="13"/>
              <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
          </div>
          <h2 class="delete-title">Confirmar Exclusão</h2>
          <button @click="closeDeleteModal" class="delete-close-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        
        <!-- Conteúdo principal -->
        <div class="delete-content">
          <!-- Card do usuário -->
          <div class="user-card">
            <div class="user-avatar">
              <img v-if="userToDelete.avatar" :src="userToDelete.avatar" :alt="userToDelete.name" />
              <span v-else>{{ userToDelete.name.charAt(0).toUpperCase() }}</span>
            </div>
            <div class="user-info">
              <h3 class="user-name">{{ userToDelete.name }}</h3>
              <div class="user-meta">
                <span class="user-role">{{ userToDelete.role }}</span>
                <span class="user-status" :class="userToDelete.is_active ? 'active' : 'inactive'">
                  {{ userToDelete.is_active ? 'Ativo' : 'Inativo' }}
                </span>
              </div>
            </div>
          </div>
          
          <!-- Mensagem de confirmação -->
          <div class="confirmation-message">
            <p class="main-text">
              Tem certeza que deseja excluir este usuário do sistema?
            </p>
            <div class="warning-box">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
              </svg>
              <span>Esta ação não pode ser desfeita</span>
            </div>
          </div>
        </div>
        
        <!-- Botões de ação -->
        <div class="delete-actions">
          <button @click="closeDeleteModal" class="btn-cancel">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
            Cancelar
          </button>
          <button @click="deleteUser" class="btn-delete">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3,6 5,6 21,6"></polyline>
              <path d="M19,6v14a2,2 0 0,1 -2,2H7a2,2 0 0,1 -2,-2V6m3,0V4a2,2 0 0,1 2,-2h4a2,2 0 0,1 2,2v2"></path>
            </svg>
            Excluir Usuário
          </button>
        </div>
      </div>
    </div>

    <!-- Modal de filtros -->
    <div v-if="showFilterModal" class="modal-overlay" @click="closeFilterModal">
      <div class="modal filter-modal" @click.stop>
        <div class="modal-header">
          <h2>Filtros</h2>
          <button @click="closeFilterModal" class="btn-close">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>

        <form @submit.prevent="applyFilters" class="modal-form">
          <div class="form-group">
            <label for="filter-role">Função</label>
            <select id="filter-role" v-model="filters.role" class="form-control">
              <option value="">Todas as funções</option>
              <option value="Administrador">Administrador</option>
              <option value="Usuário">Usuário</option>
            </select>
          </div>

          <div class="form-group">
            <label for="filter-status">Status</label>
            <select id="filter-status" v-model="filters.status" class="form-control">
              <option value="">Todos os status</option>
              <option value="ativo">Ativo</option>
              <option value="inativo">Inativo</option>
            </select>
          </div>

          <div class="modal-actions">
            <button type="button" @click="clearFilters" class="btn-secondary" :disabled="!hasActiveFilters">
              Limpar Filtros
            </button>
            <button type="submit" class="btn-primary">
              Aplicar Filtros
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import { useUsersStore } from '@/stores/users'
import { useRoute, useRouter } from 'vue-router'

const usersStore = useUsersStore()
const route = useRoute()
const router = useRouter()

// Estado do componente
const searchTerm = ref('')
const showDeleteModal = ref(false)
const userToDelete = ref(null)
const showFilterModal = ref(false)
const successMessage = ref('')
const successVisible = ref(false)
  // Filtros
  const filters = ref({
    role: '',
    status: ''
  })

// Computed para usuários filtrados
const filteredUsers = computed(() => {
  let users = usersStore.users
  
  // Aplicar filtros
  if (filters.value.role) {
    users = users.filter(user => user.role === filters.value.role)
  }
  
  if (filters.value.status === 'ativo') {
    users = users.filter(user => user.is_active)
  } else if (filters.value.status === 'inativo') {
    users = users.filter(user => !user.is_active)
  }
  
  // Aplicar busca
  if (searchTerm.value.trim()) {
    const term = searchTerm.value.toLowerCase().trim()
    users = users.filter(user => 
      user.name.toLowerCase().includes(term) ||
      user.email.toLowerCase().includes(term) ||
      user.role.toLowerCase().includes(term)
    )
  }
  
  return users
})

// Computed para verificar filtros ativos
const hasActiveFilters = computed(() => {
  return filters.value.role || filters.value.status
})

// Computed para contar filtros ativos
const getActiveFiltersCount = computed(() => {
  let count = 0
  if (filters.value.role) count++
  if (filters.value.status) count++
  return count
})



// Lifecycle
onMounted(async () => {
  await loadUsers()
})

// Função para mostrar mensagem de sucesso
const showSuccessMessage = (message) => {
  successMessage.value = message
  successVisible.value = true
  
  // Timer para remover a mensagem
  setTimeout(() => {
    successVisible.value = false
  }, 3000)
}

// Watch para mensagem de sucesso
watch(() => route.query.success, (newSuccess) => {

  if (newSuccess) {
    showSuccessMessage(newSuccess)
    // Limpa a query da URL
    router.replace({ query: {} })
  }
}, { immediate: true })

// Verificar mensagem de sucesso ao montar o componente
onMounted(() => {
  if (route.query.success) {

    showSuccessMessage(route.query.success)
    // Limpa a query da URL
    router.replace({ query: {} })
  }
})

// Métodos

const loadUsers = async () => {
  try {
    await usersStore.fetchUsers()
  } catch (error) {
    console.error('Erro ao carregar usuários:', error)
  }
}



const confirmDelete = (user) => {
  userToDelete.value = user
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  userToDelete.value = null
}

/**
 * Excluir usuário
 */
const deleteUser = async () => {
  if (!userToDelete.value) return
  
  try {
    const result = await usersStore.deleteUser(userToDelete.value.id)
    
    if (result.success) {
      const userName = userToDelete.value.name
      closeDeleteModal()
      showSuccessMessage(`Usuário "${userName}" foi excluído com sucesso!`)
      await loadUsers() // Recarregar a lista de usuários
    } else {
      console.error('Erro ao excluir usuário:', result.message)
      // Aqui você pode adicionar uma mensagem de erro se necessário
    }
  } catch (error) {
    console.error('Erro ao excluir usuário:', error)
    // Aqui você pode adicionar uma mensagem de erro se necessário
  }
}

const openFilterModal = () => {
  showFilterModal.value = true
}

const closeFilterModal = () => {
  showFilterModal.value = false
}

const applyFilters = () => {
  closeFilterModal()
  // Os filtros são aplicados automaticamente pelo computed
}

/**
 * Limpar todos os filtros
 */
const clearFilters = () => {
  filters.value = {
    role: '',
    status: ''
  }
  closeFilterModal()
}


</script>

<style scoped>
.usuarios {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.page-header {
  text-align: center;
  margin-bottom: 40px;
  padding: 40px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.page-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #1f2937;
  margin: 0 0 16px 0;
}

.page-subtitle {
  font-size: 1.2rem;
  color: #6b7280;
  margin: 0;
}

.page-content {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.actions-bar {
  margin-bottom: 24px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
}

.search-container {
  flex-grow: 1;
  max-width: 750px;
}

.search-input-wrapper {
  display: flex;
  align-items: center;
  background: white;
  border: 1px solid #d1d5db;
  border-radius: 10px;
  padding: 0 20px;
  transition: all 0.2s ease;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
  flex-grow: 1;
}

.search-input-wrapper:focus-within {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-input {
  width: 100%;
  padding: 16px 16px;
  border: none;
  background: transparent;
  font-size: 1.1rem;
  color: #374151;
}

.search-input::placeholder {
  color: #9ca3af;
}

.search-input:focus {
  outline: none;
}

.search-icon {
  color: #6b7280;
  flex-shrink: 0;
}

.buttons-container {
  display: flex;
  gap: 12px;
  align-items: center;
  flex-shrink: 0;
}

.btn-filter {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 20px;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  color: #475569;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  font-size: 0.95rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  flex-shrink: 0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.btn-filter:hover:not(:disabled) {
  background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
  border-color: #cbd5e1;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.btn-filter:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-filter.active {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  color: white;
  border-color: #3b82f6;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.btn-filter.active:hover:not(:disabled) {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  transform: translateY(-1px);
  box-shadow: 0 6px 16px rgba(59, 130, 246, 0.35);
}

.btn-filter.active .filter-badge {
  background-color: white;
  color: #3b82f6;
  border-radius: 10px;
  padding: 2px 8px;
  font-size: 0.75rem;
  font-weight: 600;
  margin-left: 8px;
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 24px;
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 0.95rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.btn-primary:hover:not(:disabled) {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
}

.btn-primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.table-container {
  overflow-x: auto;
}

.loading-container {
  text-align: center;
  padding: 40px;
}

.spinner {
  width: 32px;
  height: 32px;
  border: 3px solid #e5e7eb;
  border-top: 3px solid #3b82f6;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 16px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #6b7280;
}

.empty-state svg {
  margin-bottom: 16px;
  color: #d1d5db;
}

.empty-state h3 {
  margin: 0 0 8px 0;
  color: #374151;
}

.empty-state p {
  margin: 0;
}

.users-table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.users-table th,
.users-table td {
  padding: 16px;
  text-align: left;
  border-bottom: 1px solid #e5e7eb;
}

.users-table th {
  background: #f9fafb;
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.users-table td {
  color: #374151;
}

.avatar {
  width: 40px;
  height: 40px;
  background: #3b82f6;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 0.875rem;
}

.role-badge {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.role-badge.admin {
  background: #fef3c7;
  color: #92400e;
}

.role-badge.user {
  background: #dbeafe;
  color: #1e40af;
}

.actions {
  display: flex;
  gap: 4px;
  justify-content: center;
  align-items: center;
}

.btn-icon {
  width: 36px;
  height: 36px;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}

.btn-icon.edit {
  background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
  color: #92400e;
  border: 1px solid #fbbf24;
}

.btn-icon.edit:hover {
  background: linear-gradient(135deg, #fde68a 0%, #fcd34d 100%);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(251, 191, 36, 0.25);
}

/* Estilo para router-link de edição */
.btn-icon.edit {
  text-decoration: none;
  display: inline-flex;
}

.btn-icon.delete {
  background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
  color: #dc2626;
  border: 1px solid #f87171;
}

.btn-icon.delete:hover {
  background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
}

/* Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal {
  background: white;
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 24px 24px 0;
  border-bottom: 1px solid #e5e7eb;
  padding-bottom: 16px;
}

.modal-header h2 {
  margin: 0;
  color: #1f2937;
  font-size: 1.5rem;
}

.btn-close {
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
  border-radius: 4px;
  color: #6b7280;
  transition: all 0.2s ease;
}

.btn-close:hover {
  background: #f3f4f6;
  color: #374151;
}

.modal-form {
  padding: 24px;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #374151;
}

.form-group input,
.form-group select {
  width: 100%;
  padding: 12px;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 1rem;
  transition: all 0.2s ease;
  box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-group input.error,
.form-group select.error {
  border-color: #ef4444;
}

.field-error {
  display: block;
  margin-top: 6px;
  font-size: 0.875rem;
  color: #ef4444;
}

.modal-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  padding-top: 24px;
  border-top: 1px solid #e5e7eb;
}

.btn-secondary {
  padding: 12px 24px;
  background: #f3f4f6;
  color: #374151;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-secondary:hover {
  background: #e5e7eb;
}

.btn-danger {
  padding: 12px 24px;
  background: #ef4444;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-danger:hover:not(:disabled) {
  background: #dc2626;
}

.btn-danger:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Modal de exclusão - Design moderno e organizado */
.delete-modal {
  max-width: 520px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  overflow: hidden;
}

/* Header do modal */
.delete-header {
  position: relative;
  background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
  padding: 32px 32px 24px;
  text-align: center;
  border-bottom: 1px solid #fecaca;
}

.delete-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 64px;
  height: 64px;
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  border-radius: 50%;
  color: white;
  margin-bottom: 16px;
  box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
}

.delete-title {
  margin: 0;
  font-size: 1.75rem;
  font-weight: 700;
  color: #1f2937;
  letter-spacing: -0.025em;
}

.delete-close-btn {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(255, 255, 255, 0.8);
  border: none;
  border-radius: 50%;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
  color: #6b7280;
}

.delete-close-btn:hover {
  background: white;
  color: #374151;
  transform: scale(1.1);
}

/* Conteúdo principal */
.delete-content {
  padding: 32px;
}

/* Card do usuário */
.user-card {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 24px;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  margin-bottom: 24px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.user-avatar {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
  color: white;
  border-radius: 50%;
  font-size: 1.5rem;
  font-weight: 700;
  text-transform: uppercase;
  box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
  flex-shrink: 0;
  overflow: hidden;
}

.user-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.user-info {
  flex: 1;
}

.user-name {
  margin: 0 0 8px 0;
  font-size: 1.25rem;
  font-weight: 700;
  color: #1f2937;
  line-height: 1.3;
}

.user-meta {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.user-role {
  padding: 6px 12px;
  background: #dbeafe;
  color: #1e40af;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: capitalize;
}

.user-status {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.user-status.active {
  background: #dcfce7;
  color: #166534;
}

.user-status.inactive {
  background: #fef2f2;
  color: #991b1b;
}

/* Mensagem de confirmação */
.confirmation-message {
  text-align: center;
}

.main-text {
  margin: 0 0 20px 0;
  font-size: 1.125rem;
  color: #374151;
  line-height: 1.6;
  font-weight: 500;
}

.warning-box {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 16px 20px;
  background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
  border: 1px solid #fecaca;
  border-radius: 12px;
  font-size: 0.875rem;
  color: #991b1b;
  font-weight: 600;
  box-shadow: 0 2px 8px rgba(239, 68, 68, 0.1);
}

.warning-box svg {
  color: #ef4444;
  flex-shrink: 0;
}

/* Botões de ação */
.delete-actions {
  display: flex;
  gap: 16px;
  padding: 0 32px 32px;
  justify-content: center;
}

.btn-cancel {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 14px 24px;
  background: #f8fafc;
  color: #475569;
  border: 2px solid #e2e8f0;
  border-radius: 12px;
  font-size: 0.875rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  min-width: 120px;
  justify-content: center;
}

.btn-cancel:hover {
  background: #f1f5f9;
  border-color: #cbd5e1;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.btn-delete {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 14px 24px;
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 0.875rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  min-width: 140px;
  justify-content: center;
  box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.btn-delete:hover:not(:disabled) {
  background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
}

.btn-delete:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

/* Modal de filtros */
.filter-modal .modal-form {
  padding: 24px;
}

.filter-modal .modal-form .form-group {
  margin-bottom: 20px;
}

.filter-modal .modal-form label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #374151;
  font-size: 0.9rem;
}

.filter-modal .modal-form .form-control {
  width: 100%;
  padding: 12px;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 1rem;
  color: #374151;
  box-sizing: border-box;
  transition: all 0.2s ease;
}

.filter-modal .modal-form .form-control:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-modal .modal-actions {
  padding-top: 24px;
  border-top: 1px solid #e5e7eb;
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

/* Responsividade */
@media (max-width: 768px) {
  .usuarios {
    padding: 15px;
  }
  
  .page-header {
    padding: 30px 20px;
  }
  
  .page-title {
    font-size: 2rem;
  }
  
  .page-subtitle {
    font-size: 1rem;
  }
  
  .page-content {
    padding: 20px;
  }
  
  .actions-bar {
    flex-direction: column;
    align-items: stretch;
    gap: 16px;
  }

  .search-container {
    width: 100%;
  }

  .buttons-container {
    width: 100%;
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
  }

  .btn-filter,
  .btn-primary {
    width: 100%;
    justify-content: center;
  }

  .modal {
    width: 95%;
    margin: 20px;
  }
  
  .modal-header,
  .modal-form {
    padding: 20px;
  }
  
  .modal-actions {
    flex-direction: column;
  }
  
  .btn-secondary,
  .btn-primary,
  .btn-danger {
    width: 100%;
  }
  
  /* Modal de exclusão responsivo */
  .delete-modal {
    max-width: 95%;
    margin: 20px;
  }
  
  .delete-header {
    padding: 24px 20px 20px;
  }
  
  .delete-icon {
    width: 48px;
    height: 48px;
    margin-bottom: 12px;
  }
  
  .delete-title {
    font-size: 1.5rem;
  }
  
  .delete-content {
    padding: 24px 20px;
  }
  
  .user-card {
    flex-direction: column;
    text-align: center;
    gap: 16px;
    padding: 20px;
  }
  
  .user-avatar {
    width: 56px;
    height: 56px;
    font-size: 1.25rem;
  }
  
  .user-info {
    text-align: center;
  }
  
  .user-meta {
    justify-content: center;
    gap: 8px;
  }
  
  .delete-actions {
    flex-direction: column;
    padding: 0 20px 24px;
    gap: 12px;
  }
  
  .btn-cancel,
  .btn-delete {
    width: 100%;
    min-width: auto;
  }
}

@media (max-width: 480px) {
  .usuarios {
    padding: 10px;
  }
  
  .page-header {
    padding: 20px 15px;
  }
  
  .page-title {
    font-size: 1.75rem;
  }
  
  .page-content {
    padding: 15px;
  }
  
  .users-table th,
  .users-table td {
    padding: 12px 8px;
    font-size: 0.875rem;
  }
  
  .actions {
    flex-direction: column;
    gap: 4px;
  }
  
  .btn-icon {
    width: 28px;
    height: 28px;
  }
}

/* Badges de Status */
.status-badge {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.status-badge.active {
  background-color: #dcfce7;
  color: #166534;
  border: 1px solid #bbf7d0;
}

.status-badge.inactive {
  background-color: #fef2f2;
  color: #991b1b;
  border: 1px solid #fecaca;
}





/* Células da tabela */
.avatar-cell {
  width: 60px;
  text-align: center;
}

.name-cell {
  font-weight: 600;
  color: #1f2937;
}

.role-cell {
  text-align: center;
}

.status-cell {
  text-align: center;
}

.actions-cell {
  text-align: center;
  white-space: nowrap;
  padding: 8px;
}

/* Avatar do usuário */
.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  overflow: hidden;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  color: white;
  font-weight: 600;
  font-size: 1rem;
}

.user-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.avatar-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  color: white;
  font-weight: 600;
  font-size: 1rem;
}

  /* Checkbox personalizado */
  .checkbox-group {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 4px;
  }

  .form-checkbox {
    width: 18px;
    height: 18px;
    accent-color: #3b82f6;
    cursor: pointer;
  }

  .checkbox-label {
    font-size: 0.9rem;
    color: #374151;
    cursor: pointer;
    user-select: none;
  }

  .checkbox-group:hover .checkbox-label {
    color: #1f2937;
  }

  /* Seção de Status */
  .form-section {
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
  }

  .section-title {
    margin: 0 0 16px 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
  }

  .status-indicator {
    display: inline-block;
    margin-right: 8px;
    font-size: 1.2rem;
    line-height: 1;
  }

  .status-indicator.active {
    color: #10b981;
  }

  .status-indicator.blocked {
    color: #ef4444;
  }

  /* Spinner de loading */
  .spinner {
    display: inline-block;
    width: 16px;
    height: 16px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s ease-in-out infinite;
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
  }

  /* Mensagem de sucesso */
  .success-message {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #059669;
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  }

  .success-message svg {
    color: #10b981;
    flex-shrink: 0;
  }

/* Animações */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
  opacity: 1;
}

/* Botão de fechar mensagem de sucesso */
.close-success {
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
  border-radius: 4px;
  color: #059669;
  transition: all 0.2s ease;
  margin-left: auto;
}

.close-success:hover {
  background: rgba(5, 150, 105, 0.1);
  color: #047857;
}
</style>
