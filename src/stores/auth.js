import { defineStore } from 'pinia'
import api from '@/services/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: null,
    isAuthenticated: false,
    loading: false
  }),

  getters: {
    getUser: (state) => state.user,
    getToken: (state) => state.token,
    isLoggedIn: (state) => state.isAuthenticated && !!state.token,
    isLoading: (state) => state.loading
  },

  actions: {
    /**
     * Inicializar estado a partir do localStorage
     */
    initializeFromStorage() {
      try {
        const token = localStorage.getItem('token')
        const user = localStorage.getItem('user')

        if (token && user) {
          this.token = token
          this.user = JSON.parse(user)
          this.isAuthenticated = true
        }
      } catch (error) {
        console.error('Erro ao inicializar autenticação:', error)
        this.clearAuth()
      }
    },

    /**
     * Login do usuário
     */
    async login(credentials) {
      this.loading = true
      
      try {
        const response = await api.post('/auth/login', credentials)
        
        if (response.data.success) {
          const { user, token } = response.data
          
          // Salvar no localStorage
          localStorage.setItem('user', JSON.stringify(user))
          localStorage.setItem('token', token)
          
          // Atualizar estado
          this.user = user
          this.token = token
          this.isAuthenticated = true
          
          return { success: true, user }
        }
        
        return { success: false, message: response.data.message }
        
      } catch (error) {
        // Se a API retornou uma resposta com erro (422, 401, etc.)
        if (error.response?.data) {
          return { 
            success: false, 
            message: error.response.data.message || 'Erro na validação',
            errors: error.response.data.errors
          }
        }
        
        // Erro de rede ou outro tipo
        return { success: false, message: error.message || 'Erro ao fazer login' }
      } finally {
        this.loading = false
      }
    },

    /**
     * Logout do usuário
     */
    async logout() {
      try {
        // Chamar API de logout
        if (this.token) {
          await api.post('/auth/logout')
        }
      } catch (error) {
        console.error('Erro no logout:', error)
      } finally {
        // Limpar localStorage e estado
        this.clearAuth()
      }
    },

    /**
     * Verificar autenticação
     */
    async checkAuth() {
      if (!this.token) {
        return false
      }

      try {
        const response = await api.get('/auth/user')
        
        if (response.data.success) {
          const user = response.data.user
          
          // Atualizar estado
          this.user = user
          this.isAuthenticated = true
          
          // Atualizar localStorage
          localStorage.setItem('user', JSON.stringify(user))
          
          return true
        }
        
        return false
        
      } catch (error) {
        console.error('Erro ao verificar autenticação:', error)
        
        if (error.response?.status === 401) {
          // Token inválido
          this.clearAuth()
        }
        
        return false
      }
    },

    /**
     * Limpar autenticação
     */
    clearAuth() {
      this.user = null
      this.token = null
      this.isAuthenticated = false
      
      localStorage.removeItem('user')
      localStorage.removeItem('token')
    }
  }
})
