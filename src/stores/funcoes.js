import { defineStore } from 'pinia'
import api from '@/services/api'

export const useFuncoesStore = defineStore('funcoes', {
  state: () => ({
    funcoes: [],
    currentFuncao: null,
    loading: false,
    error: null
  }),

  getters: {
    getFuncoes: (state) => state.funcoes,
    getFuncaoById: (state) => (id) => state.funcoes.find(funcao => funcao.id === id),
    isLoading: (state) => state.loading,
    getError: (state) => state.error
  },

  actions: {
    /**
     * Listar todas as funções
     */
    async fetchFuncoes() {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.get('/funcoes')
        
        if (response.data.success) {
          this.funcoes = response.data.data
        } else {
          this.error = response.data.message
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao carregar funções'
        throw error
      } finally {
        this.loading = false
      }
    },

    /**
     * Buscar função específica
     */
    async fetchFuncao(id) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.get(`/funcoes/${id}`)
        
        if (response.data.success) {
          this.currentFuncao = response.data.data
          return response.data.data
        } else {
          this.error = response.data.message
          return null
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao buscar função'
        throw error
      } finally {
        this.loading = false
      }
    },

    /**
     * Criar nova função
     */
    async createFuncao(funcaoData) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.post('/funcoes', funcaoData)
        
        if (response.data.success) {
          this.funcoes.unshift(response.data.data)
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
        
        this.error = error.response?.data?.message || 'Erro ao criar função'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Atualizar função
     */
    async updateFuncao(id, funcaoData) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.put(`/funcoes/${id}`, funcaoData)
        
        if (response.data.success) {
          const index = this.funcoes.findIndex(f => f.id === id)
          if (index !== -1) {
            this.funcoes[index] = response.data.data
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
        
        this.error = error.response?.data?.message || 'Erro ao atualizar função'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Excluir função
     */
    async deleteFuncao(id) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.delete(`/funcoes/${id}`)
        
        if (response.data.success) {
          this.funcoes = this.funcoes.filter(f => f.id !== id)
          return { success: true }
        } else {
          this.error = response.data.message
          return { success: false, message: response.data.message }
        }
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao excluir função'
        return { success: false, message: this.error }
      } finally {
        this.loading = false
      }
    },

    /**
     * Limpar estado
     */
    clearError() {
      this.error = null
    },

    /**
     * Limpar função atual
     */
    clearCurrentFuncao() {
      this.currentFuncao = null
    }
  }
})
