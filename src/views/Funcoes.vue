<template>
  <div class="funcoes">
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
              placeholder="Buscar funções..."
              class="search-input"
              @input="handleSearch"
            />
          </div>
        </div>
        
        <div class="buttons-container">
          <button @click="openFilterModal" class="btn-filter" :class="{ 'active': hasActiveFilters }" title="Filtrar funções">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46 22,3"></polygon>
            </svg>
            Filtros
            <span v-if="hasActiveFilters" class="filter-badge">{{ getActiveFiltersCount }}</span>
          </button>
          
          <router-link to="/funcoes/criar" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="5" x2="12" y2="19"></line>
              <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Nova Função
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

      <!-- Tabela de funções -->
      <div class="table-container">
        <div v-if="funcoesStore.loading" class="loading-container">
          <div class="spinner"></div>
          <p>Carregando funções...</p>
        </div>

        <div v-else-if="filteredFuncoes.length === 0" class="empty-state">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
            <path d="M9 12l2 2 4-4"></path>
            <path d="M21 12c-1 0-2-.5-2-1.5s1-1.5 2-1.5 2 .5 2 1.5-1 1.5-2 1.5z"></path>
            <path d="M3 12c1 0 2-.5 2-1.5S4 9 3 9s-2 .5-2 1.5 1 1.5 2 1.5z"></path>
            <path d="M12 3c0 1-.5 2-1.5 2S9 4 9 3s.5-2 1.5-2S12 2 12 3z"></path>
            <path d="M12 21c0-1 .5-2 1.5-2s1.5 1 1.5 2-.5 2-1.5 2-1.5-1-1.5-2z"></path>
          </svg>
          <h3 v-if="searchTerm.trim()">Nenhuma função encontrada</h3>
          <h3 v-else>Nenhuma função encontrada</h3>
          <p v-if="searchTerm.trim()">Tente ajustar os termos de busca</p>
          <p v-else>Clique em "Nova Função" para começar</p>
        </div>

        <table class="funcoes-table">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Status</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="funcao in filteredFuncoes" :key="funcao.id" class="funcao-row">
              <td class="name-cell">{{ funcao.nome }}</td>
                          <td class="status-cell">
              <span class="status-badge" :class="funcao.status ? 'active' : 'inactive'">
                {{ funcao.status ? 'Ativo' : 'Inativo' }}
              </span>
            </td>
              <td class="actions-cell">
                <div class="actions">
                  <router-link :to="`/funcoes/editar/${funcao.id}`" class="btn-icon edit" title="Editar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                      <path d="m18.5 2.5 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                  </router-link>
                  <button @click="confirmDelete(funcao)" class="btn-icon delete" title="Excluir">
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



    <!-- Modal de Filtros -->
    <div v-if="showFilterModal" class="modal-overlay" @click="closeFilterModal">
      <div class="modal filter-modal" @click.stop>
        <div class="modal-header">
          <h3>Filtrar Funções</h3>
          <button @click="closeFilterModal" class="btn-close">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        
        <form @submit.prevent="applyFilters" class="modal-form">
          <div class="form-group">
            <label for="filterStatus">Status</label>
            <select id="filterStatus" v-model="filterData.status" class="form-control">
              <option value="">Todos os status</option>
              <option :value="true">Ativo</option>
              <option :value="false">Inativo</option>
            </select>
          </div>
          
          <div class="modal-actions">
            <button type="button" @click="clearFilters" class="btn-secondary">
              Limpar Filtros
            </button>
            <button type="submit" class="btn-primary">
              Aplicar Filtros
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal de Confirmação de Exclusão -->
    <div v-if="showDeleteModal && funcaoToDelete" class="modal-overlay" @click="closeDeleteModal">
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
          <!-- Card da função -->
          <div class="funcao-card">
            <div class="funcao-info">
              <h3 class="funcao-name">{{ funcaoToDelete.nome }}</h3>
              <div class="funcao-meta">
                            <span class="funcao-status" :class="funcaoToDelete.status ? 'active' : 'inactive'">
              {{ funcaoToDelete.status ? 'Ativo' : 'Inativo' }}
            </span>
              </div>
            </div>
          </div>
          
          <!-- Mensagem de confirmação -->
          <div class="confirmation-message">
            <p class="main-text">
              Tem certeza que deseja excluir esta função do sistema?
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
          <button @click="deleteFuncao" class="btn-delete">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="3,6 5,6 21,6"></polyline>
              <path d="M19,6v14a2,2,0,0,1-2,2H7a2,2,0,0,1-2-2V6m3,0V4a2,2,0,0,1,2-2h4a2,2,0,0,1,2,2V6"></path>
            </svg>
            Excluir Função
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useFuncoesStore } from '@/stores/funcoes'

const funcoesStore = useFuncoesStore()

// Estado reativo
const searchTerm = ref('')
const showFilterModal = ref(false)
const showDeleteModal = ref(false)
const funcaoToDelete = ref(null)
const successVisible = ref(false)
const successMessage = ref('')

const filterData = ref({
  status: ''
})

// Computed properties
const funcoes = computed(() => funcoesStore.getFuncoes)

const filteredFuncoes = computed(() => {
  let filtered = funcoes.value
  
  if (searchTerm.value) {
    filtered = filtered.filter(funcao =>
      funcao.nome.toLowerCase().includes(searchTerm.value.toLowerCase())
    )
  }
  
          if (filterData.value.status !== '') {
          filtered = filtered.filter(funcao => funcao.status === filterData.value.status)
        }
  
  return filtered
})

const hasActiveFilters = computed(() => {
  return filterData.value.status !== ''
})

const getActiveFiltersCount = computed(() => {
  let count = 0
  if (filterData.value.status !== '') count++
  return count
})

// Métodos
const fetchFuncoes = async () => {
  try {
    await funcoesStore.fetchFuncoes()
  } catch (error) {
    console.error('Erro ao carregar funções:', error)
  }
}

const handleSearch = () => {
  // Busca em tempo real já implementada no computed
}



const openFilterModal = () => {
  showFilterModal.value = true
}

const closeFilterModal = () => {
  showFilterModal.value = false
}

const applyFilters = () => {
  closeFilterModal()
}

const clearFilters = () => {
  filterData.value = { status: '' }
  closeFilterModal()
}

const confirmDelete = (funcao) => {
  funcaoToDelete.value = funcao
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  funcaoToDelete.value = null
}

const deleteFuncao = async () => {
  if (!funcaoToDelete.value) return
  
  try {
    const result = await funcoesStore.deleteFuncao(funcaoToDelete.value.id)
    if (result.success) {
      closeDeleteModal()
      await fetchFuncoes()
      showSuccess('Função excluída com sucesso!')
    }
  } catch (error) {
    console.error('Erro ao excluir função:', error)
  }
}

const showSuccess = (message) => {
  successMessage.value = message
  successVisible.value = true
  setTimeout(() => {
    successVisible.value = false
  }, 5000)
}

// Lifecycle
onMounted(() => {
  fetchFuncoes()
})
</script>

<style scoped>
/* Estrutura principal */
.funcoes {
  min-height: 100vh;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  padding: 0;
}

.page-content {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

/* Barra de ações */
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

/* Container da tabela */
.table-container {
  background: white;
  border-radius: 12px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

/* Loading */
.loading-container {
  padding: 60px 20px;
  text-align: center;
  color: #6b7280;
}

.spinner {
  display: inline-block;
  width: 32px;
  height: 32px;
  border: 3px solid #e5e7eb;
  border-radius: 50%;
  border-top-color: #3b82f6;
  animation: spin 1s ease-in-out infinite;
  margin-bottom: 16px;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Estado vazio */
.empty-state {
  padding: 60px 20px;
  text-align: center;
  color: #6b7280;
}

.empty-state svg {
  color: #d1d5db;
  margin-bottom: 16px;
}

.empty-state h3 {
  margin: 0 0 8px 0;
  color: #374151;
  font-size: 1.125rem;
  font-weight: 600;
}

.empty-state p {
  margin: 0;
  font-size: 0.875rem;
}

/* Tabela */
.funcoes-table {
  width: 100%;
  border-collapse: collapse;
  background: white;
}

.funcoes-table th,
.funcoes-table td {
  padding: 16px;
  text-align: left;
  border-bottom: 1px solid #f1f5f9;
}

.funcoes-table th {
  background: #f8fafc;
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.funcoes-table td {
  color: #1f2937;
  font-size: 0.875rem;
}

.funcao-row:hover {
  background: #f8fafc;
}

/* Células da tabela */
.name-cell {
  font-weight: 600;
  color: #1f2937;
}

.status-cell {
  text-align: center;
}

.actions-cell {
  text-align: center;
  white-space: nowrap;
  padding: 8px;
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

/* Ações */
.actions {
  display: flex;
  gap: 8px;
  justify-content: center;
}

.btn-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.2s ease;
  color: white;
}

.btn-icon.edit {
  background: #f59e0b;
}

.btn-icon.edit:hover {
  background: #d97706;
  transform: scale(1.05);
}

.btn-icon.delete {
  background: #ef4444;
}

.btn-icon.delete:hover {
  background: #dc2626;
  transform: scale(1.05);
}

/* Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: transparent !important;
  background-color: transparent !important;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 20px;
}

.modal {
  background: white;
  border-radius: 12px;
  width: 100%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 24px;
  border-bottom: 1px solid #e5e7eb;
}

.modal-header h3 {
  margin: 0;
  color: #1f2937;
  font-size: 1.25rem;
  font-weight: 600;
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

/* Modal de filtros */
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

/* Modal de exclusão */
.delete-modal {
  max-width: 520px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  overflow: hidden;
}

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

.delete-content {
  padding: 32px;
}

.funcao-card {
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

.funcao-info {
  flex: 1;
}

.funcao-name {
  margin: 0 0 8px 0;
  font-size: 1.25rem;
  font-weight: 700;
  color: #1f2937;
  line-height: 1.3;
}

.funcao-meta {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.funcao-status {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.funcao-status.active {
  background: #dcfce7;
  color: #166534;
}

.funcao-status.inactive {
  background: #fef2f2;
  color: #991b1b;
}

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

/* Responsividade */
@media (max-width: 768px) {
  .funcoes {
    padding: 0;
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
  .btn-primary {
    width: 100%;
  }
  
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
  
  .funcao-card {
    flex-direction: column;
    text-align: center;
    gap: 16px;
    padding: 20px;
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
  .funcoes {
    padding: 0;
  }
  
  .page-content {
    padding: 15px;
  }
  
  .funcoes-table th,
  .funcoes-table td {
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
</style>
