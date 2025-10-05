<template>
  <div class="login-container">
    <div class="login-card">
      <!-- Header -->
      <div class="login-header">
        <div class="logo">
          <img src="@/assets/images/Monkey-branco.png" alt="Monkey Company" />
        </div>
        <h1>Monkey Company</h1>
        <p>Sistemas de ERP</p>
      </div>

      <!-- Formulário -->
      <div class="login-form">
        <h2>Acesse sua conta</h2>
        <p>Entre com suas credenciais para continuar</p>
        
        <form novalidate>
          <div class="form-group">
            <label for="email">E-mail</label>
            <div class="input-wrapper" :class="{ 'error': errors.email }">
              <svg class="input-icon" width="16" height="16" viewBox="0 0 20 20" fill="none">
                <path d="M2.5 5.83333C2.5 4.91286 3.24619 4.16667 4.16667 4.16667H15.8333C16.7538 4.16667 17.5 4.91286 17.5 5.83333V14.1667C17.5 15.0871 16.7538 15.8333 15.8333 15.8333H4.16667C3.24619 15.8333 2.5 15.0871 2.5 14.1667V5.83333Z" stroke="#6B7280" stroke-width="1.5"/>
                <path d="M2.5 6.66667L10 11.6667L17.5 6.66667" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <input
                id="email"
                v-model="form.email"
                type="email"
                placeholder="seu@email.com"
                :disabled="loading"
                :class="{ 'error': errors.email }"
              />
            </div>
            <span v-if="errors.email" class="field-error">{{ errors.email }}</span>
          </div>

          <div class="form-group">
            <label for="password">Senha</label>
            <div class="input-wrapper" :class="{ 'error': errors.password }">
              <svg class="input-icon" width="16" height="16" viewBox="0 0 20 20" fill="none">
                <path d="M15.8333 9.16667H4.16667C3.24619 9.16667 2.5 9.91286 2.5 10.8333V16.6667C2.5 17.5871 3.24619 18.3333 4.16667 18.3333H15.8333C16.7538 18.3333 17.5 17.5871 17.5 16.6667V10.8333C17.5 9.91286 16.7538 9.16667 15.8333 9.16667Z" stroke="#6B7280" stroke-width="1.5"/>
                <path d="M6.66667 9.16667V6.66667C6.66667 4.08934 8.75601 2 11.3333 2C13.9107 2 16 4.08934 16 6.66667V9.16667" stroke="#6B7280" stroke-width="1.5"/>
              </svg>
              <input
                id="password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="Sua senha"
                :disabled="loading"
                :class="{ 'error': errors.password }"
              />
              <button
                type="button"
                @click="togglePassword"
                class="password-toggle"
                :disabled="loading"
              >
                <svg v-if="!showPassword" width="16" height="16" viewBox="0 0 20 20" fill="none">
                  <path d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z" stroke="#6B7280" stroke-width="1.5"/>
                  <path d="M17.5 10C17.5 10 15 15 10 15C5 15 2.5 10 2.5 10C2.5 10 5 5 10 5C15 5 17.5 10 17.5 10Z" stroke="#6B7280" stroke-width="1.5"/>
                </svg>
                <svg v-else width="16" height="16" viewBox="0 0 20 20" fill="none">
                  <path d="M2.5 2.5L17.5 17.5" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round"/>
                  <path d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z" stroke="#6B7280" stroke-width="1.5"/>
                  <path d="M17.5 10C17.5 10 15 15 10 15C5 15 2.5 10 2.5 10C2.5 10 5 5 10 5C15 5 17.5 10 17.5 10Z" stroke="#6B7280" stroke-width="1.5"/>
                </svg>
              </button>
            </div>
            <span v-if="errors.password" class="field-error">{{ errors.password }}</span>
          </div>

          <div class="form-options">
            <label class="checkbox">
              <input
                v-model="form.remember"
                type="checkbox"
                :disabled="loading"
              />
              <span>Lembrar de mim</span>
            </label>
          </div>

          <div v-if="errors.general" class="error-message">
            {{ errors.general }}
          </div>

          <button type="button" @click.prevent="handleLogin" class="login-btn" :disabled="loading || !isFormValid">
            <span v-if="loading" class="spinner"></span>
            <span v-else>Entrar</span>
          </button>

          <div class="form-footer">
            <p>
              Esqueceu sua senha?
              <span class="contact-info">Entre em contato</span>
            </p>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const form = ref({
  email: '',
  password: '',
  remember: false
})

const errors = ref({})
const loading = ref(false)
const showPassword = ref(false)

// Inicializar dados do localStorage se "lembrar de mim" estiver ativo
const initializeFormFromStorage = () => {
  const rememberedEmail = localStorage.getItem('rememberedEmail')
  const rememberedPassword = localStorage.getItem('rememberedPassword')
  const rememberMe = localStorage.getItem('rememberMe') === 'true'
  
  if (rememberMe && rememberedEmail && rememberedPassword) {
    form.value.email = rememberedEmail
    form.value.password = rememberedPassword
    form.value.remember = true
  }
}

// Salvar dados no localStorage quando "lembrar de mim" estiver ativo
const saveFormToStorage = () => {
  if (form.value.remember) {
    localStorage.setItem('rememberedEmail', form.value.email)
    localStorage.setItem('rememberedPassword', form.value.password)
    localStorage.setItem('rememberMe', 'true')
  } else {
    localStorage.removeItem('rememberedEmail')
    localStorage.removeItem('rememberedPassword')
    localStorage.setItem('rememberMe', 'false')
  }
}

// Limpar dados do localStorage
const clearFormFromStorage = () => {
  localStorage.removeItem('rememberedEmail')
  localStorage.removeItem('rememberedPassword')
  localStorage.removeItem('rememberMe')
}

// Inicializar formulário quando componente for montado
onMounted(() => {
  initializeFormFromStorage()
})

// Watcher para o checkbox "lembrar de mim"
watch(() => form.value.remember, (newValue) => {
  if (!newValue) {
    // Se desmarcou, limpar dados salvos
    clearFormFromStorage()
  }
})

const isFormValid = computed(() => {
  return form.value.email && form.value.password
})

const handleLogin = async (event) => {
  // Prevenir comportamento padrão do formulário
  if (event) {
    event.preventDefault()
    event.stopPropagation()
  }
  
  loading.value = true
  errors.value = {}

  try {
    // Validação básica do frontend
    let hasErrors = false
    
    if (!form.value.email) {
      errors.value.email = 'E-mail é obrigatório'
      hasErrors = true
    }
    
    if (!form.value.password) {
      errors.value.password = 'Senha é obrigatória'
      hasErrors = true
    }

    if (hasErrors) {
      loading.value = false
      return
    }

    // Tentar fazer login
    const result = await authStore.login({
      email: form.value.email,
      password: form.value.password,
      remember: form.value.remember
    })

    if (result.success) {
      // Salvar dados se "lembrar de mim" estiver ativo
      saveFormToStorage()
      router.push('/dashboard')
    } else {
      // Se há erros específicos de validação
      if (result.errors) {
        Object.keys(result.errors).forEach(field => {
          if (field === 'email') {
            errors.value.email = result.errors.email[0]
          } else if (field === 'password') {
            errors.value.password = result.errors.password[0]
          }
        })
      } else {
        // Erro geral
        errors.value.general = result.message || 'Erro ao fazer login'
      }
    }
    
  } catch (error) {
    errors.value.general = 'Erro inesperado. Tente novamente.'
  } finally {
    loading.value = false
  }
}

const togglePassword = () => {
  showPassword.value = !showPassword.value
}
</script>

<style scoped>
.login-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
  padding: 20px;
  position: relative;
  overflow: hidden;
}

.login-container::before {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 200px;
  background: radial-gradient(ellipse at bottom, rgba(15, 23, 42, 0.3) 0%, transparent 70%);
  pointer-events: none;
}

.login-card {
  background: rgba(30, 41, 59, 0.8);
  border-radius: 16px;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
  width: 100%;
  max-width: 450px;
  overflow: hidden;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.login-header {
  background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
  color: white;
  text-align: center;
  padding: 30px 20px;
  position: relative;
}

.logo {
  width: 60px;
  height: 60px;
  margin: 0 auto 15px;
}

.logo img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  filter: brightness(0) invert(1);
}

.login-header h1 {
  margin: 0 0 8px;
  font-size: 1.8rem;
  font-weight: 700;
  color: white;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.login-header p {
  margin: 0;
  font-size: 0.9rem;
  color: rgba(255, 255, 255, 0.8);
  font-weight: 400;
}

.login-form {
  padding: 30px 25px;
  background: rgba(51, 65, 85, 0.6);
}

.login-form h2 {
  margin: 0 0 8px;
  font-size: 1.4rem;
  font-weight: 600;
  color: white;
  text-align: center;
}

.login-form p {
  margin: 0 0 25px;
  font-size: 0.9rem;
  color: rgba(255, 255, 255, 0.7);
  text-align: center;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-size: 0.9rem;
  font-weight: 500;
  color: rgba(255, 255, 255, 0.9);
}

.input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.input-wrapper.error input {
  border-color: #ef4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
}

.input-icon {
  position: absolute;
  left: 12px;
  color: #6b7280;
  z-index: 2;
}

.form-group input {
  width: 100%;
  padding: 12px 12px 12px 40px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  font-size: 0.9rem;
  color: white;
  background: rgba(255, 255, 255, 0.1);
  transition: all 0.2s ease;
  box-sizing: border-box;
}

.form-group input:focus {
  outline: none;
  border-color: #3b82f6;
  background: rgba(255, 255, 255, 0.15);
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}

.form-group input.error {
  border-color: #ef4444;
  box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
}

.form-group input::placeholder {
  color: rgba(255, 255, 255, 0.5);
}

.field-error {
  display: block;
  margin-top: 5px;
  font-size: 0.75rem;
  color: #fca5a5;
}

.password-toggle {
  position: absolute;
  right: 12px;
  background: none;
  border: none;
  color: rgba(255, 255, 255, 0.6);
  cursor: pointer;
  padding: 4px;
  border-radius: 4px;
  transition: all 0.2s ease;
}

.password-toggle:hover {
  color: white;
  background: rgba(255, 255, 255, 0.1);
}

.form-options {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  margin-bottom: 20px;
}

.checkbox {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  font-size: 0.85rem;
  color: rgba(255, 255, 255, 0.8);
}

.checkbox input {
  width: auto;
  margin: 0;
}

.error-message {
  background: rgba(239, 68, 68, 0.2);
  border: 1px solid rgba(239, 68, 68, 0.4);
  color: #fca5a5;
  padding: 12px;
  border-radius: 8px;
  font-size: 0.85rem;
  text-align: center;
  margin-bottom: 20px;
}

.login-btn {
  width: 100%;
  padding: 14px;
  background: #3b82f6;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.login-btn:hover:not(:disabled) {
  background: #2563eb;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.login-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

.spinner {
  width: 16px;
  height: 16px;
  border: 2px solid transparent;
  border-top: 2px solid currentColor;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.form-footer {
  text-align: center;
  margin-top: 20px;
}

.form-footer p {
  margin: 0;
  font-size: 0.85rem;
  color: rgba(255, 255, 255, 0.7);
}

.contact-info {
  color: #3b82f6;
  font-weight: 500;
}

/* Responsividade */
@media (max-width: 480px) {
  .login-container {
    padding: 15px;
  }
  
  .login-card {
    max-width: 100%;
  }
  
  .login-header {
    padding: 25px 15px;
  }
  
  .login-form {
    padding: 25px 20px;
  }
}
</style> 