<template>
  <div class="criar-funcao">
    <div class="form-container">
      <form @submit.prevent="handleSubmit" class="funcao-form" novalidate>



        <!-- Layout Principal -->
        <div class="form-content">
          <!-- Nome da Função -->
          <div class="form-group">
            <label for="nome" class="form-label">
              Nome da Função <span class="required">*</span>
            </label>
            <input
              id="nome"
              v-model="form.nome"
              type="text"
              required
              placeholder="Digite o nome da função"
              :class="{ 'error': errors.nome }"
              @blur="validateField('nome')"
              aria-describedby="nome-error"
              aria-invalid="errors.nome ? 'true' : 'false'"
            />
            <span v-if="errors.nome" id="nome-error" class="field-error" role="alert">{{ errors.nome }}</span>
          </div>

          <!-- Status com toggle -->
          <div class="form-group status-block-group">
            <div class="toggle-row">
              <label class="form-label">Status</label>
              <div class="toggle-container">
                <input 
                  type="checkbox" 
                  id="status" 
                  v-model="form.status"
                  class="toggle-input"
                  aria-describedby="status-help"
                />
                <label for="status" class="toggle-label">
                  <span class="toggle-slider"></span>
                </label>
              </div>
            </div>
            <span v-if="errors.status" id="status-error" class="field-error" role="alert">{{ errors.status }}</span>
          </div>

          <!-- Descrição (Opcional) -->
          <div class="form-group">
            <label for="descricao" class="form-label">
              Descrição
            </label>
            <textarea
              id="descricao"
              v-model="form.descricao"
              placeholder="Descreva as responsabilidades desta função (opcional)"
              rows="4"
              :class="{ 'error': errors.descricao }"
              @blur="validateField('descricao')"
              aria-describedby="descricao-error"
              aria-invalid="errors.descricao ? 'true' : 'false'"
            ></textarea>
            <span v-if="errors.descricao" id="descricao-error" class="field-error" role="alert">{{ errors.descricao }}</span>
          </div>
        </div>

        <!-- Botões de Ação -->
        <div class="form-actions">
          <router-link to="/funcoes" class="btn-secondary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="19" y1="12" x2="5" y2="12"></line>
              <polyline points="12,19 5,12 12,5"></polyline>
            </svg>
            Cancelar
          </router-link>
          
          <button type="submit" class="btn-primary" :disabled="loading">
            <div v-if="loading" class="spinner"></div>
            <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22,4 12,14.01 9,11.01"/>
            </svg>
            {{ loading ? 'Salvando...' : (isEditing ? 'Atualizar Função' : 'Criar Função') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useFuncoesStore } from '@/stores/funcoes'

const route = useRoute()
const router = useRouter()
const funcoesStore = useFuncoesStore()

// Estado reativo
const loading = ref(false)
const isEditing = computed(() => route.params.id !== undefined)

const form = ref({
  nome: '',
  status: true,
  descricao: ''
})

const errors = ref({})

// Validação
const validateField = (field) => {
  errors.value[field] = ''
  
  switch (field) {
    case 'nome':
      if (!form.value.nome.trim()) {
        errors.value.nome = 'Nome da função é obrigatório'
      } else if (form.value.nome.trim().length < 3) {
        errors.value.nome = 'Nome deve ter pelo menos 3 caracteres'
      }
      break
      
    case 'status':
      if (form.value.status === undefined || form.value.status === null) {
        errors.value.status = 'Status é obrigatório'
      }
      break
      
    case 'descricao':
      if (form.value.descricao && form.value.descricao.trim().length > 500) {
        errors.value.descricao = 'Descrição deve ter no máximo 500 caracteres'
      }
      break
  }
  
  // Só considera erro se a mensagem não estiver vazia
  if (!errors.value[field]) {
    delete errors.value[field]
  }
}

const validateForm = () => {
  errors.value = {}
  validateField('nome')
  validateField('status')
  validateField('descricao')
  
  return Object.keys(errors.value).length === 0
}

// Carregar dados para edição
const loadFuncao = async () => {
  if (!isEditing.value) return
  
  try {
    loading.value = true
    const funcao = await funcoesStore.fetchFuncao(route.params.id)
    if (funcao) {
      form.value = { ...funcao }
    }
  } catch (error) {
    console.error('Erro ao carregar função:', error)
  } finally {
    loading.value = false
  }
}

// Submissão do formulário
const handleSubmit = async () => {
  if (!validateForm()) return
  
  try {
    loading.value = true
    
    let result
    if (isEditing.value) {
      result = await funcoesStore.updateFuncao(route.params.id, form.value)
    } else {
      result = await funcoesStore.createFuncao(form.value)
    }
    
    if (result.success) {
      if (isEditing.value) {
        router.push('/funcoes')
      } else {
        // Após criar, redireciona para editar a função recém-criada
        router.push(`/funcoes/editar/${result.data.id}`)
      }
    }
  } catch (error) {
    console.error('Erro ao salvar função:', error)
  } finally {
    loading.value = false
  }
}

// Lifecycle
onMounted(() => {
  loadFuncao()
})
</script>

<style scoped>
/* Estrutura principal */
.criar-funcao {
  min-height: 100vh;
  background: transparent;
  padding: 24px;
}

.form-container {
  max-width: 800px;
  margin: 0 auto;
  background: white;
  border-radius: 16px;
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

/* Título do formulário */
.form-title-section {
  background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
  padding: 32px;
  text-align: center;
  color: white;
}

.form-title {
  margin: 0;
  font-size: 2rem;
  font-weight: 700;
  letter-spacing: -0.025em;
}

/* Conteúdo do formulário */
.form-content {
  padding: 32px;
}

.form-group {
  margin-bottom: 24px;
}

.form-label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #374151;
  font-size: 0.875rem;
}

.required {
  color: #ef4444;
  font-weight: 700;
}

/* Campos de input */
.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #e5e7eb;
  border-radius: 8px;
  font-size: 1rem;
  color: #1f2937;
  background: white;
  transition: all 0.2s ease;
  box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-group input.error,
.form-group select.error,
.form-group textarea.error {
  border-color: #ef4444;
}

.form-group input::placeholder,
.form-group textarea::placeholder {
  color: #9ca3af;
}

.form-group textarea {
  resize: vertical;
  min-height: 100px;
  font-family: inherit;
}

/* Mensagens de erro */
.field-error {
  display: block;
  margin-top: 6px;
  font-size: 0.875rem;
  color: #ef4444;
  font-weight: 500;
}

/* Botões de ação */
.form-actions {
  display: flex;
  gap: 16px;
  justify-content: flex-end;
  padding: 24px 32px;
  background: #f8fafc;
  border-top: 1px solid #e5e7eb;
}

.btn-secondary,
.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 14px 24px;
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.2s ease;
  min-width: 120px;
  justify-content: center;
}

.btn-secondary {
  background: #f3f4f6;
  color: #374151;
  border: 1px solid #d1d5db;
}

.btn-secondary:hover {
  background: #e5e7eb;
  border-color: #9ca3af;
  transform: translateY(-1px);
}

.btn-primary {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  color: white;
  border: none;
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
  transform: none;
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

/* Responsividade */
@media (max-width: 768px) {
  .criar-funcao {
    padding: 16px;
  }
  
  .form-container {
    margin: 0;
  }
  
  .form-title-section {
    padding: 24px 20px;
  }
  
  .form-title {
    font-size: 1.75rem;
  }
  
  .form-content {
    padding: 24px 20px;
  }
  
  .form-actions {
    flex-direction: column;
    padding: 20px;
    gap: 12px;
  }
  
  .btn-secondary,
  .btn-primary {
    width: 100%;
    min-width: auto;
  }
}

@media (max-width: 480px) {
  .criar-funcao {
    padding: 12px;
  }
  
  .form-title-section {
    padding: 20px 16px;
  }
  
  .form-title {
    font-size: 1.5rem;
  }
  
  .form-content {
    padding: 20px 16px;
  }
  
  .form-actions {
    padding: 16px;
  }
}

/* Toggle Row */
.toggle-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
}

/* Toggle Container */
.toggle-container {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 12px;
  border: none;
  border-radius: 10px;
  height: 48px;
  margin-top: 4px;
  background: white;
  min-width: 140px;
  justify-content: center;
  margin-left: 40px;
}

.toggle-input {
  display: none;
}

.toggle-label {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  user-select: none;
}

.toggle-slider {
  width: 48px;
  height: 24px;
  background: #d1d5db;
  border-radius: 12px;
  position: relative;
  transition: all 0.2s ease;
}

.toggle-slider::before {
  content: '';
  position: absolute;
  width: 18px;
  height: 18px;
  background: white;
  border-radius: 50%;
  top: 3px;
  left: 3px;
  transition: all 0.2s ease;
}

.toggle-input:checked + .toggle-label .toggle-slider {
  background: #10b981;
}

.toggle-input:checked + .toggle-label .toggle-slider::before {
  transform: translateX(24px);
}
</style>
