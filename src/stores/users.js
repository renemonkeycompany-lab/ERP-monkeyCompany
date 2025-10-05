import { defineStore } from 'pinia'
import api from '@/services/api'

export const useUsersStore = defineStore('users', {
  state: () => ({
    users: [],
    currentUser: null,
    loading: false,
    error: null
  }),

  getters: {
    getUsers: (state) => state.users,
    getUserById: (state) => (id) => state.users.find(user => user.id === id),
    isLoading: (state) => state.loading,
    getError: (state) => state.error
  },

  actions: {
    /**
     * Listar todos os usuários
     */
    async fetchUsers() {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.get('/users')
        
        if (response.data.success) {
          this.users = response.data.data
        } else {
          this.error = response.data.message
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao carregar usuários'
        throw error
      } finally {
        this.loading = false
      }
    },

    /**
     * Buscar usuário específico
     */
    async fetchUser(id) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.get(`/users/${id}`)
        
        if (response.data.success) {
          this.currentUser = response.data.data
          return response.data.data
        } else {
          this.error = response.data.message
          return null
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao buscar usuário'
        throw error
      } finally {
        this.loading = false
      }
    },

    /**
     * Criar novo usuário
     */
    async createUser(userData) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.post('/users', userData)
        
        if (response.data.success) {
          this.users.unshift(response.data.data)
          return { success: true, data: response.data.data }
        } else {
          this.error = response.data.message
          return { success: false, message: response.data.message }
        }
      } catch (error) {
        if (error.response?.status === 422) {
          return { 
            success: false, 
            message: 'Dados inválidos',
            errors: error.response.data.errors 
          }
        }
        
        this.error = error.response?.data?.message || 'Erro ao criar usuário'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Atualizar usuário
     */
    async updateUser(id, userData) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.put(`/users/${id}`, userData)
        
        if (response.data.success) {
          const index = this.users.findIndex(user => user.id === id)
          if (index !== -1) {
            this.users[index] = response.data.data
          }
          return { success: true, data: response.data.data }
        } else {
          this.error = response.data.message
          return { success: false, message: response.data.message }
        }
      } catch (error) {
        if (error.response?.status === 422) {
          return { 
            success: false, 
            message: 'Dados inválidos',
            errors: error.response.data.errors 
          }
        }
        
        this.error = error.response?.data?.message || 'Erro ao atualizar usuário'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Excluir usuário
     */
    async deleteUser(id) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.delete(`/users/${id}`)
        
        if (response.data.success) {
          this.users = this.users.filter(user => user.id !== id)
          return { success: true, message: response.data.message }
        } else {
          this.error = response.data.message
          return { success: false, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao excluir usuário'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Ativar/Inativar usuário
     */
    async toggleUserStatus(id) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.patch(`/users/${id}/toggle-status`)
        
        if (response.data.success) {
          const index = this.users.findIndex(user => user.id === id)
          if (index !== -1) {
            this.users[index] = response.data.data
          }
          return { success: true, message: response.data.message }
        } else {
          this.error = response.data.message
          return { success: false, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao alterar status do usuário'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Bloquear/Desbloquear usuário
     */
    async toggleUserBlock(id, reason = null) {
      this.loading = true
      this.error = null
      
      try {
        const data = reason ? { reason } : {}
        const response = await api.patch(`/users/${id}/toggle-block`, data)
        
        if (response.data.success) {
          const index = this.users.findIndex(user => user.id === id)
          if (index !== -1) {
            this.users[index] = response.data.data
          }
          return { success: true, message: response.data.message }
        } else {
          this.error = response.data.message
          return { success: false, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao alterar bloqueio do usuário'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Limpar erro
     */
    clearError() {
      this.error = null
    },

    /**
     * Limpar usuário atual
     */
    clearCurrentUser() {
      this.currentUser = null
    }
  }
})
