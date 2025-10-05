<template>
  <div class="criar-usuario">
    <div class="form-container">
      <form @submit.prevent="handleSubmit" class="user-form" novalidate>

        <!-- Título do Formulário -->
        <div class="form-title-section">
          <h1 class="form-title">{{ isEditing ? 'Editar Usuário' : 'Criar Novo Usuário' }}</h1>
        </div>

        <!-- Layout Principal em Grid -->
        <div class="form-grid">
          <!-- Coluna Esquerda: Foto -->
          <div class="left-column">
            <!-- Foto do Usuário -->
            <div class="avatar-section">
              <div class="avatar-container">
                <div v-if="!avatarPreview" class="avatar-placeholder" @click="triggerFileInput" role="button" tabindex="0" @keydown.enter="triggerFileInput">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 1-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                  </svg>
                  <span>Foto</span>
                </div>
                <img v-else :src="avatarPreview" :alt="`Foto de ${form.name || 'usuário'}`" class="avatar-image" @click="triggerFileInput" role="button" tabindex="0" @keydown.enter="triggerFileInput" />
                <input 
                  ref="fileInput" 
                  type="file" 
                  accept="image/*" 
                  @change="handleAvatarChange" 
                  style="display: none;"
                  aria-label="Selecionar foto do usuário"
                />
              </div>
            </div>
          </div>

          <!-- Coluna Direita: Nome/CPF + Email/Telefone -->
          <div class="right-column">
            <!-- Nome e CPF lado a lado -->
            <div class="fields-row">
              <div class="form-group">
                <label for="name" class="form-label">
                  Nome <span class="required">*</span>
                </label>
                <input
                  id="name"
                  v-model="form.name"
                  type="text"
                  required
                  placeholder="Nome completo"
                  :class="{ 'error': errors.name }"
                  @blur="validateField('name')"
                  aria-describedby="name-error"
                  aria-invalid="errors.name ? 'true' : 'false'"
                />
                <span v-if="errors.name" id="name-error" class="field-error" role="alert">{{ errors.name }}</span>
              </div>

              <div class="form-group">
                <label for="cpf" class="form-label">
                  CPF <span class="required">*</span>
                </label>
                <input
                  id="cpf"
                  v-model="form.cpf"
                  type="text"
                  required
                  placeholder="000.000.000-00"
                  :class="{ 'error': errors.cpf }"
                  @blur="validateField('cpf')"
                  @input="formatCPF"
                  maxlength="14"
                  aria-describedby="cpf-error"
                  aria-invalid="errors.cpf ? 'true' : 'false'"
                />
                <span v-if="errors.cpf" id="cpf-error" class="field-error" role="alert">{{ errors.cpf }}</span>
              </div>
            </div>

            <!-- Email e Telefone lado a lado -->
            <div class="fields-row">
              <div class="form-group">
                <label for="email" class="form-label">
                  Email <span class="required">*</span>
                </label>
                <input
                  id="email"
                  v-model="form.email"
                  type="email"
                  required
                  placeholder="usuario@exemplo.com"
                  :class="{ 'error': errors.email }"
                  @blur="validateField('email')"
                  aria-describedby="email-error"
                  aria-invalid="errors.email ? 'true' : 'false'"
                />
                <span v-if="errors.email" id="email-error" class="field-error" role="alert">{{ errors.email }}</span>
              </div>

              <div class="form-group">
                <label for="phone" class="form-label">
                  Telefone <span class="required">*</span>
                </label>
                <input
                  id="phone"
                  v-model="form.phone"
                  type="tel"
                  required
                  placeholder="(00) 00000-0000"
                  :class="{ 'error': errors.phone }"
                  @blur="validateField('phone')"
                  @input="formatPhone"
                  maxlength="15"
                  aria-describedby="phone-error"
                  aria-invalid="errors.phone ? 'true' : 'false'"
                />
                <span v-if="errors.phone" id="phone-error" class="field-error" role="alert">{{ errors.phone }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Campos Secundários em Linha Única -->
        <div class="secondary-fields">
          <!-- Senha e Função lado a lado (apenas para criação) -->
          <div class="fields-row" v-if="!isEditing">
            <div class="form-group">
              <label for="password" class="form-label">
                Senha <span class="required">*</span>
              </label>
              <div class="password-container">
                <input
                  id="password"
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  placeholder="Senha"
                  :class="{ 'error': errors.password }"
                  @blur="validateField('password')"
                  aria-describedby="password-error password-help"
                  aria-invalid="errors.password ? 'true' : 'false'"
                />
                <button 
                  type="button" 
                  class="password-toggle" 
                  @click="togglePassword"
                  :aria-label="showPassword ? 'Ocultar senha' : 'Mostrar senha'"
                  tabindex="0"
                >
                  <svg v-if="showPassword" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                    <line x1="1" y1="1" x2="23" y2="15"/>
                  </svg>
                  <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                  </svg>
                </button>
              </div>
              <span v-if="errors.password" id="password-error" class="field-error" role="alert">{{ errors.password }}</span>
            </div>

            <div class="form-group">
              <label for="role" class="form-label">
                Função <span class="required">*</span>
              </label>
              <select 
                id="role" 
                v-model="form.role" 
                required
                :class="{ 'error': errors.role }"
                @blur="validateField('role')"
                aria-describedby="role-error"
                aria-invalid="errors.role ? 'true' : 'false'"
              >
                <option value="">Selecione</option>
                <option value="Administrador">Administrador</option>
                <option value="Usuário">Usuário</option>
                <option value="Gerente">Gerente</option>
                <option value="Analista">Analista</option>
              </select>
              <span v-if="errors.role" id="role-error" class="field-error" role="alert">{{ errors.role }}</span>
            </div>
          </div>

          <!-- Apenas Função quando estiver editando -->
          <div class="form-group" v-if="isEditing">
            <label for="role" class="form-label">
              Função <span class="required">*</span>
            </label>
            <select 
              id="role" 
              v-model="form.role" 
              required
              :class="{ 'error': errors.role }"
              @blur="validateField('role')"
              aria-describedby="role-error"
              aria-invalid="errors.role ? 'true' : 'false'"
            >
              <option value="">Selecione</option>
              <option value="Administrador">Administrador</option>
              <option value="Usuário">Usuário</option>
            </select>
            <span v-if="errors.role" id="role-error" class="field-error" role="alert">{{ errors.role }}</span>
          </div>

          <!-- Status e Bloqueio com toggles na frente -->
          <div class="form-group status-block-group">
            <div class="toggle-row">
              <label class="form-label">Status</label>
              <div class="toggle-container">
                <input 
                  type="checkbox" 
                  id="is_active" 
                  v-model="form.is_active"
                  class="toggle-input"
                  aria-describedby="status-help"
                />
                <label for="is_active" class="toggle-label">
                  <span class="toggle-slider"></span>
                </label>
              </div>
            </div>
          </div>
          
          <div class="form-group status-block-group">
            <div class="toggle-row">
              <label class="form-label">Bloqueio</label>
              <div class="toggle-container">
                <input 
                  type="checkbox" 
                  id="is_blocked" 
                  v-model="form.is_blocked"
                  class="toggle-input"
                  aria-describedby="block-help"
                />
                <label for="is_blocked" class="toggle-label">
                  <span class="toggle-slider"></span>
                </label>
              </div>
            </div>
          </div>

          <!-- Avatar opcional -->
          <div class="form-group">
            <label for="avatar" class="form-label">Avatar</label>
            <input
              id="avatar"
              v-model="form.avatar"
              type="text"
              placeholder="Iniciais ou URL"
              maxlength="100"
              aria-describedby="avatar-help"
            />
            <small id="avatar-help" class="form-help">Opcional</small>
          </div>
        </div>

        <!-- Botões de Ação -->
        <div class="form-actions">
          <router-link to="/usuarios" class="btn-secondary" role="button">
            Cancelar
          </router-link>
          <button 
            type="submit" 
            class="btn-primary" 
            :disabled="!isFormValid || usersStore.loading"
            :aria-describedby="!isFormValid ? 'validation-error' : ''"
          >
            <span v-if="usersStore.loading" class="spinner" aria-hidden="true"></span>
            <span v-else>{{ usersStore.loading ? (isEditing ? 'Atualizando...' : 'Criando...') : (isEditing ? 'Atualizar Usuário' : 'Criar Usuário') }}</span>
          </button>
        </div>

        <!-- Mensagem de Erro Geral -->
        <div v-if="errors.general" id="validation-error" class="error-message" role="alert">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="10"/>
            <line x1="15" y1="9" x2="9" y2="15"/>
            <line x1="9" y1="9" x2="15" y2="15"/>
          </svg>
          {{ errors.general }}
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useUsersStore } from '@/stores/users'

const router = useRouter()
const route = useRoute()
const usersStore = useUsersStore()

// Verificar se está editando
const isEditing = computed(() => route.name === 'EditarUsuario')
const userId = computed(() => route.params.id)

// Refs
const fileInput = ref(null)
const avatarPreview = ref('')
const showPassword = ref(false)

// Form data
const form = ref({
  name: '',
  cpf: '',
  email: '',
  phone: '',
  password: '',
  role: '',
  avatar: '',
  is_active: true,
  is_blocked: false
})

// Errors
const errors = ref({})

// Computed
const isFormValid = computed(() => {
  const requiredFields = ['name', 'cpf', 'email', 'phone', 'role']
  const hasRequiredFields = requiredFields.every(field => form.value[field].trim())
  
  // Se estiver editando, senha não é necessária
  if (isEditing.value) {
    return hasRequiredFields
  }
  
  // Se estiver criando, senha é obrigatória
  return hasRequiredFields && form.value.password.trim()
})

// Methods
const triggerFileInput = () => {
  fileInput.value.click()
}

const handleAvatarChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      avatarPreview.value = e.target.result
      form.value.avatar = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const togglePassword = () => {
  showPassword.value = !showPassword.value
}

const formatCPF = (event) => {
  let value = event.target.value.replace(/\D/g, '')
  value = value.replace(/(\d{3})(\d)/, '$1.$2')
  value = value.replace(/(\d{3})(\d)/, '$1.$2')
  value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2')
  form.value.cpf = value
}

const formatPhone = (event) => {
  let value = event.target.value.replace(/\D/g, '')
  if (value.length <= 11) {
    value = value.replace(/(\d{2})(\d)/, '($1) $2')
    value = value.replace(/(\d{5})(\d)/, '$1-$2')
  }
  form.value.phone = value
}

const validateField = (fieldName) => {
  const field = form.value[fieldName]
  const trimmedField = field.trim()
  
  errors.value[fieldName] = ''
  
  switch (fieldName) {
    case 'name':
      if (!trimmedField) {
        errors.value[fieldName] = 'Nome é obrigatório'
      } else if (trimmedField.length < 2) {
        errors.value[fieldName] = 'Nome deve ter pelo menos 2 caracteres'
      }
      break
      
    case 'cpf':
      if (!trimmedField) {
        errors.value[fieldName] = 'CPF é obrigatório'
      } else if (trimmedField.length < 14) {
        errors.value[fieldName] = 'CPF deve ter 11 dígitos'
      }
      break
      
    case 'email':
      if (!trimmedField) {
        errors.value[fieldName] = 'Email é obrigatório'
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmedField)) {
        errors.value[fieldName] = 'Email deve ter um formato válido'
      }
      break
      
    case 'phone':
      if (!trimmedField) {
        errors.value[fieldName] = 'Telefone é obrigatório'
      } else if (trimmedField.length < 15) {
        errors.value[fieldName] = 'Telefone deve ter 11 dígitos'
      }
      break
      
    case 'password':
      // Senha só é obrigatória ao criar, não ao editar
      if (!isEditing.value && !trimmedField) {
        errors.value[fieldName] = 'Senha é obrigatória'
      } else if (trimmedField && trimmedField.length < 6) {
        errors.value[fieldName] = 'Senha deve ter pelo menos 6 caracteres'
      }
      break
      
    case 'role':
      if (!trimmedField) {
        errors.value[fieldName] = 'Função é obrigatória'
      }
      break
  }
}

const handleSubmit = async () => {
  // Validar campos obrigatórios
  const fieldsToValidate = ['name', 'cpf', 'email', 'phone', 'role']
  
  // Se estiver criando, incluir senha na validação
  if (!isEditing.value) {
    fieldsToValidate.push('password')
  }
  
  fieldsToValidate.forEach(field => {
    validateField(field)
  })
  
  // Verificar se há erros
  if (Object.values(errors.value).some(error => error)) {
    return
  }
  
  try {
    errors.value = {}
    
    let result
    if (isEditing.value) {
      // Atualizar usuário existente
      const userData = { ...form.value }
      
      // Remover campo de senha ao editar (não deve ser enviado)
      delete userData.password
      

      
      result = await usersStore.updateUser(userId.value, userData)
      
      if (result.success) {
  
        router.push({
          path: '/usuarios',
          query: { success: 'Usuário atualizado com sucesso!' }
        })
      }
    } else {
      // Criar novo usuário
      result = await usersStore.createUser(form.value)
      
      if (result.success) {
  
        router.push({
          path: '/usuarios',
          query: { success: 'Usuário criado com sucesso!' }
        })
      }
    }
    
    if (!result.success) {
      if (result.errors) {
        errors.value = result.errors
      } else {
        errors.value.general = result.message || `Erro ao ${isEditing.value ? 'atualizar' : 'criar'} usuário`
      }
    }
  } catch (error) {
    console.error(`Erro ao ${isEditing.value ? 'atualizar' : 'criar'} usuário:`, error)
    errors.value.general = 'Erro interno do sistema'
  }
}

// Reset form on mount
onMounted(async () => {
  if (isEditing.value && userId.value) {
    // Carregar dados do usuário para edição
    try {
      const user = await usersStore.fetchUser(userId.value)
      if (user) {
        form.value = {
          name: user.name || '',
          cpf: user.cpf || '',
          email: user.email || '',
          phone: user.phone || '',
          password: '', // Senha vazia para não alterar
          role: user.role || '',
          avatar: user.avatar || '',
          is_active: Boolean(user.is_active),
          is_blocked: Boolean(user.is_blocked)
        }
        
        
        
        // Se tiver avatar, mostrar preview
        if (user.avatar) {
          avatarPreview.value = user.avatar
        }
      }
    } catch (error) {
      console.error('Erro ao carregar usuário:', error)
      errors.value.general = 'Erro ao carregar dados do usuário'
    }
  } else {
    // Reset form para criação
    form.value = {
      name: '',
      cpf: '',
      email: '',
      phone: '',
      password: '',
      role: '',
      avatar: '',
      is_active: true,
      is_blocked: false
    }
  }
  errors.value = {}
})
</script>

<style scoped>
/* Main Container */
.criar-usuario {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

/* Form Container */
.form-container {
  background: white;
  border-radius: 12px;
  padding: 30px;
  width: 100%;
  margin: 0 auto;
}

/* Título do Formulário */
.form-title-section {
  margin-bottom: 24px;
  text-align: center;
}

.form-title {
  font-size: 1.75rem;
  font-weight: 600;
  color: #1f2937;
  margin: 0;
}



/* Form Header */
.form-header {
  margin-bottom: 24px;
  text-align: left;
}

.form-title {
  font-size: 1.5rem;
  font-weight: 600;
  color: #374151;
  margin: 0;
}

.form-subtitle {
  font-size: 1.2rem;
  color: #6b7280;
  margin: 0;
}

/* Form Grid Layout */
.form-grid {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 40px;
  margin-bottom: 32px;
  align-items: start;
}

/* Left Column */
.left-column {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex-shrink: 0;
}

/* Right Column */
.right-column {
  display: flex;
  flex-direction: column;
  gap: 24px;
  flex: 1;
}

/* Avatar Section */
.avatar-section {
  display: flex;
  justify-content: center;
  margin-bottom: 0;
}

.avatar-container {
  width: 140px;
  height: 186px;
  border-radius: 16px;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.3s ease;
  border: 3px solid #e5e7eb;
}

.avatar-container:hover {
  transform: scale(1.02);
  border-color: #3b82f6;
}

.avatar-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  color: white;
  font-size: 1rem;
  font-weight: 500;
  gap: 8px;
}

.avatar-placeholder svg {
  color: white;
}

.avatar-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  cursor: pointer;
}

/* Secondary Fields */
.secondary-fields {
  display: flex;
  flex-direction: column;
  gap: 24px;
  margin-bottom: 32px;
}

/* Fields Row */
.fields-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

/* Form Group */
.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 8px;
}

/* Status e Bloqueio com espaçamento reduzido */
.status-block-group {
  margin-bottom: 0px;
  margin-top: -30px;
}

/* Form Group para Status e Bloqueio */
.form-group.status-block-group {
  margin-bottom: 0px;
  margin-top: -30px;
}

/* Reduzir espaçamento entre labels */
.status-block-group .form-label {
  margin-bottom: 0px;
}

/* Reduzir espaçamento entre os grupos */
.status-block-group + .status-block-group {
  margin-top: -40px;
}

/* Form Label */
.form-label {
  margin-bottom: 8px;
  font-size: 0.95rem;
  font-weight: 600;
  color: #374151;
}

.required {
  color: #ef4444;
  font-weight: 700;
}

/* Input Fields */
input, select {
  width: 100%;
  padding: 16px 16px;
  border: 1px solid #d1d5db;
  border-radius: 10px;
  font-size: 1.1rem;
  transition: all 0.2s ease;
  min-height: 48px;
  background: white;
  color: #374151;
}

input:focus, select:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

input.error, select.error {
  border-color: #ef4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

input::placeholder {
  color: #9ca3af;
}

/* Password Container */
.password-container {
  position: relative;
}

.password-toggle {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
  border-radius: 4px;
  color: #6b7280;
  transition: all 0.2s ease;
}

.password-toggle:hover {
  color: #374151;
  background: #f3f4f6;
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

.toggle-text {
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
}

/* Form Help */
.form-help {
  margin-top: 6px;
  font-size: 0.875rem;
  color: #6b7280;
}

/* Field Error */
.field-error {
  margin-top: 6px;
  font-size: 0.875rem;
  color: #ef4444;
  font-weight: 500;
}

/* Error Message */
.error-message {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #dc2626;
  padding: 16px;
  border-radius: 8px;
  margin-top: 20px;
  font-size: 0.95rem;
  font-weight: 500;
}

/* Form Actions */
.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 16px;
  padding-top: 24px;
  margin-top: 24px;
  border-top: 1px solid #e5e7eb;
}

/* Buttons */
.btn-primary, .btn-secondary {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 24px;
  border-radius: 12px;
  font-size: 0.95rem;
  font-weight: 600;
  min-height: 48px;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  justify-content: center;
}

.btn-primary {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  color: white;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.btn-primary:hover  {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
}

.btn-secondary {
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  color: #475569;
  border: 1px solid #e2e8f0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.btn-secondary:hover {
  background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
  border-color: #cbd5e1;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Spinner */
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

/* Responsive Design */
@media (max-width: 768px) {
  .criar-usuario {
    padding: 16px;
  }
  
  .form-container {
    border-radius: 8px;
    padding: 20px;
  }
  
  .form-header {
    margin-bottom: 20px;
  }
  
  .form-title {
    font-size: 1.25rem;
  }
  
  .form-grid {
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 20px;
  }
  
  .left-column {
    align-items: center;
    margin-bottom: 8px;
  }
  
  .right-column {
    gap: 16px;
  }
  
  .secondary-fields {
    gap: 16px;
    margin-bottom: 20px;
  }
  
  .fields-row {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .avatar-container {
    width: 100px;
    height: 133px;
  }
  
  .form-actions {
    flex-direction: column;
    padding-top: 16px;
    margin-top: 16px;
  }
  
  .btn-primary,
  .btn-secondary {
    width: 100%;
    justify-content: center;
  }
  
  input, select {
    padding: 14px 14px;
    min-height: 44px;
    font-size: 1rem;
  }
  
  .toggle-container {
    padding: 6px 10px;
    height: 44px;
  }
  
  .btn-primary, .btn-secondary {
    padding: 12px 20px;
    min-height: 44px;
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  .criar-usuario {
    padding: 12px;
  }
  
  .form-container {
    padding: 16px;
    border-radius: 6px;
  }
  
  .form-header {
    margin-bottom: 16px;
  }
  
  .form-title {
    font-size: 1.125rem;
  }
  
  .form-grid {
    gap: 16px;
    margin-bottom: 16px;
  }
  
  .right-column {
    gap: 12px;
  }
  
  .secondary-fields {
    gap: 12px;
    margin-bottom: 16px;
  }
  
  .fields-row {
    gap: 12px;
  }
  
  .avatar-container {
    width: 80px;
    height: 107px;
  }
  
  .form-actions {
    padding-top: 12px;
    margin-top: 12px;
  }
  
  .avatar-placeholder {
    font-size: 0.75rem;
    gap: 4px;
  }
  
  input, select {
    padding: 12px 12px;
    min-height: 40px;
    font-size: 0.9rem;
  }
  
  .toggle-container {
    padding: 4px 8px;
    height: 40px;
  }
  
  .btn-primary, .btn-secondary {
    padding: 10px 16px;
    min-height: 40px;
    font-size: 0.85rem;
  }
}

/* High Contrast Mode */
@media (prefers-contrast: high) {
  .form-group input,
  .form-group select {
    border-width: 3px;
  }
  
  .btn-primary {
    border: 2px solid #1d4ed8;
  }
  
  .btn-secondary {
    border-width: 3px;
  }
}

/* Reduced Motion */
@media (prefers-reduced-motion: reduce) {
  .avatar-container,
  .btn-primary,
  .btn-secondary,
  .toggle-slider,
  .toggle-slider::before {
    transition: none;
  }
  
  .btn-primary:hover:not(:disabled) {
    transform: none;
  }
  
  .btn-secondary:hover {
    transform: none;
  }
}

/* Focus Visible */
.btn-primary:focus-visible,
.btn-secondary:focus-visible,
.password-toggle:focus-visible,
.avatar-container:focus-visible {
  outline: none;
}
</style>

