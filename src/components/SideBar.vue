<template>
  <div class="sidebar" :class="{ 'collapsed': isCollapsed }">
    <!-- Header com Logo e Botão Toggle -->
    <div class="sidebar-header">
      <!-- Logo e Nome -->
      <div class="logo-container" v-show="!isCollapsed">
        <div class="logo-icon">
          <img src="@/assets/images/Monkey-branco.png" alt="Logo" />
        </div>
        <h1 class="company-name">Monkey Company</h1>
      </div>
      
      <!-- Botão Toggle com Chevron -->
      <button @click="$emit('toggle')" class="sidebar-toggle">
        <ChevronLeft v-if="!isCollapsed" class="toggle-icon" size="18" />
        <ChevronRight v-else class="toggle-icon" size="18" />
      </button>
    </div>

    <!-- Navegação Principal -->
    <nav class="sidebar-nav">
      <!-- Dashboard -->
      <div class="nav-section">
        <div class="nav-item" :class="{ 'active': $route.path === '/dashboard' }">
          <router-link to="/dashboard" class="nav-link">
            <span class="nav-text">Dashboard</span>
          </router-link>
        </div>
      </div>

      <!-- Sistema -->
      <div class="nav-section">
        <div class="nav-item" :class="{ 'expanded': sistemaExpanded }">
          <div class="nav-link" @click="toggleSistema">
            <span class="nav-text">Sistema</span>
            <ChevronDown v-if="!sistemaExpanded" class="expand-icon" size="16" />
            <ChevronUp v-else class="expand-icon" size="16" />
          </div>
          
          <!-- Submenu Sistema -->
          <div class="submenu" v-show="sistemaExpanded">
            <div class="submenu-item" :class="{ 'active': $route.path === '/usuarios' }">
              <router-link to="/usuarios" class="submenu-link">
                <span class="submenu-text">Usuários</span>
              </router-link>
            </div>
            
            <div class="submenu-item" :class="{ 'active': $route.path === '/funcoes' }">
              <router-link to="/funcoes" class="submenu-link">
                <span class="submenu-text">Função</span>
              </router-link>
            </div>
          </div>
        </div>
      </div>

      <!-- Configurações -->
      <div class="nav-section">
        <div class="nav-item">
          <div class="nav-link">
            <span class="nav-text">Configurações</span>
          </div>
        </div>
      </div>
    </nav>

    <!-- Footer com Perfil e Logout -->
    <div class="sidebar-footer">
      <!-- Perfil do Usuário -->
      <div class="user-profile">
        <div class="user-avatar">
          <img 
            v-if="user?.avatar && user.avatar.startsWith('data:')" 
            :src="user.avatar" 
            :alt="user?.name || 'Usuário'"
            class="avatar-image"
          />
          <div v-else class="avatar-placeholder">
            {{ user?.name ? user.name.charAt(0).toUpperCase() : 'U' }}
          </div>
        </div>
        <div class="user-info" v-show="!isCollapsed">
          <h3 class="user-name">{{ user?.name || 'Usuário' }}</h3>
          <p class="user-role">{{ user?.role || 'Usuário' }}</p>
        </div>
      </div>

      <!-- Separador -->
      <div class="footer-divider" v-show="!isCollapsed"></div>

      <!-- Logout -->
      <button @click="handleLogout" class="logout-button">
        <LogOut class="logout-icon" size="18" />
        <span class="logout-text" v-show="!isCollapsed">Sair</span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import { LogOut, ChevronLeft, ChevronRight, ChevronDown, ChevronUp } from 'lucide-vue-next'
import { useAuthStore } from '@/stores/auth'

// Props
const props = defineProps({
  collapsed: {
    type: Boolean,
    default: false
  }
})

// Emits
const emit = defineEmits(['toggle'])

// Composables
const router = useRouter()
const authStore = useAuthStore()

// Computed
const isCollapsed = computed(() => props.collapsed)
const user = computed(() => authStore.getUser)

// State
const sistemaExpanded = ref(false)

// Methods
const toggleSistema = () => {
  sistemaExpanded.value = !sistemaExpanded.value
}

const handleLogout = async () => {
  try {
    await authStore.logout()
    router.push('/login')
  } catch (error) {
    console.error('Erro no logout:', error)
  }
}
</script>

<style scoped>
.sidebar {
  width: 260px;
  height: 100vh;
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
  position: fixed;
  left: 0;
  top: 0;
  z-index: 1000;
  transition: all 0.3s ease;
  box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
  display: flex;
  flex-direction: column;
  border-right: 1px solid rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(10px);
}

.sidebar.collapsed {
  width: 70px;
}

.sidebar-header {
  padding: 1.5rem 1.25rem 1.25rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo-container {
  display: flex;
  align-items: center;
  gap: 0.875rem;
  position: relative;
  z-index: 1;
  flex: 1;
}

.logo-icon {
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 10px;
  padding: 6px;
}

.logo-icon img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  filter: brightness(0) invert(1);
}

.company-name {
  color: white;
  font-size: 1.125rem;
  font-weight: 700;
  margin: 0;
  white-space: nowrap;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.sidebar-toggle {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  padding: 6px;
  cursor: pointer;
  color: rgba(255, 255, 255, 0.8);
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 32px;
  height: 32px;
  flex-shrink: 0;
}

.sidebar-toggle:hover {
  background: rgba(255, 255, 255, 0.2);
  color: white;
  transform: scale(1.05);
}

.toggle-icon {
  color: inherit;
  transition: all 0.3s ease;
}

.sidebar-nav {
  flex: 1;
  padding: 1.25rem 0;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
}

.nav-section {
  padding: 0 0.875rem;
}



.nav-item {
  margin: 0.125rem 0;
  border-radius: 10px;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.nav-item.active {
  background: rgba(255, 255, 255, 0.15);
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
}

.nav-link {
  display: flex;
  align-items: center;
  padding: 0.875rem 1rem;
  color: rgba(255, 255, 255, 0.8);
  text-decoration: none;
  transition: all 0.3s ease;
  border-radius: 10px;
  white-space: nowrap;
  position: relative;
  z-index: 1;
}

.nav-link:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
  transform: translateX(4px);
}

/* Sistema expandido tem hover sutil */
.nav-item.expanded .nav-link:hover {
  background: rgba(255, 255, 255, 0.08);
  transform: translateX(2px);
}

.nav-link {
  cursor: pointer;
}

.expand-icon {
  margin-left: auto;
  transition: transform 0.3s ease;
  color: rgba(255, 255, 255, 0.6);
}

.nav-item.expanded .nav-link {
  color: rgba(255, 255, 255, 0.9);
}

.nav-item.active .nav-link {
  color: white;
  font-weight: 600;
}

/* Sistema expandido - rastro fraco */
.nav-item.expanded .nav-link {
  background: rgba(255, 255, 255, 0.05);
  color: rgba(255, 255, 255, 0.9);
  border-left: 3px solid rgba(255, 255, 255, 0.3);
}



.nav-text {
  font-weight: 500;
  font-size: 0.875rem;
  flex: 1;
}

/* Submenu */
.submenu {
  margin-left: 1rem;
  margin-top: 0.25rem;
  border-left: 2px solid rgba(255, 255, 255, 0.1);
  padding-left: 1rem;
}

.submenu-item {
  margin: 0.25rem 0;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.submenu-item:first-child {
  margin-top: 0.5rem;
}

.submenu-item:last-child {
  margin-bottom: 0.5rem;
}

.submenu-item.active {
  background: rgba(255, 255, 255, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.submenu-link {
  display: flex;
  align-items: center;
  padding: 0.5rem 0.75rem;
  color: rgba(255, 255, 255, 0.7);
  text-decoration: none;
  transition: all 0.3s ease;
  border-radius: 8px;
  font-size: 0.8rem;
}

.submenu-link:hover {
  background: rgba(255, 255, 255, 0.1);
  color: white;
  transform: translateX(2px);
}

.submenu-item.active .submenu-link {
  color: white;
  font-weight: 600;
}

.submenu-text {
  font-weight: 500;
}

.sidebar-footer {
  padding: 1rem;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  margin-top: auto;
}

/* Perfil do Usuário */
.user-profile {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.5rem;
  border-radius: 8px;
  transition: all 0.3s ease;
  cursor: pointer;
}

.user-profile:hover {
  background: rgba(255, 255, 255, 0.05);
}

.user-avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
  border: 2px solid rgba(255, 255, 255, 0.2);
  flex-shrink: 0;
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
  transition: all 0.3s ease;
  overflow: hidden;
}

.user-avatar:hover {
  transform: scale(1.05);
  box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
}

.avatar-placeholder {
  color: white;
  font-weight: 700;
  font-size: 0.8rem;
}

.avatar-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.user-info {
  flex: 1;
  min-width: 0;
}

.user-name {
  color: white;
  font-size: 0.875rem;
  font-weight: 600;
  margin: 0 0 0.125rem 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.user-role {
  color: rgba(255, 255, 255, 0.7);
  font-size: 0.75rem;
  margin: 0;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Separador */
.footer-divider {
  height: 1px;
  background: rgba(255, 255, 255, 0.1);
  margin: 0.25rem 0;
}

/* Botão de Logout */
.logout-button {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 0.5rem;
  background: none;
  border: none;
  border-radius: 8px;
  color: rgba(255, 255, 255, 0.8);
  cursor: pointer;
  transition: all 0.3s ease;
  width: 100%;
  text-align: left;
  font-size: 0.875rem;
  font-weight: 500;
}

.logout-button:hover {
  background: rgba(220, 38, 38, 0.1);
  color: #ef4444;
  transform: translateX(2px);
}

.logout-button:active {
  transform: translateX(0);
}

.logout-icon {
  min-width: 18px;
  flex-shrink: 0;
  transition: all 0.3s ease;
}

.logout-button:hover .logout-icon {
  color: #ef4444;
}

.logout-text {
  font-weight: 500;
}

/* Sidebar Collapsed Styles */
.sidebar.collapsed .sidebar-header {
  justify-content: center;
}

.sidebar.collapsed .logo-container {
  display: none;
}

/* Responsive - Mostrar apenas ícones em telas pequenas */
@media (max-width: 768px) {
  .sidebar {
    width: 100%;
    height: auto;
    position: relative;
  }
  
  .sidebar.collapsed {
    width: 100%;
  }
  
  .sidebar-header {
    padding: 1rem;
  }
  
  .sidebar-nav {
    padding: 1rem 0;
  }
  
  .nav-link {
    padding: 0.75rem 1rem;
  }
  
  /* Em telas pequenas, sempre mostrar apenas ícones */
  .nav-text {
    display: none !important;
  }
  
  .user-info {
    display: none !important;
  }
  
  .company-name {
    display: none !important;
  }
  
  .logo-container {
    display: none !important;
  }
  
  .sidebar-header {
    justify-content: center;
  }
}

/* Responsive para telas muito pequenas */
@media (max-width: 480px) {
  .sidebar {
    width: 100%;
    height: auto;
  }
  
  .sidebar-header {
    padding: 0.75rem;
  }
  
  .sidebar-nav {
    padding: 0.75rem 0;
  }
  
  .nav-link {
    padding: 0.75rem;
    justify-content: center;
  }
  
  .sidebar-footer {
    padding: 1rem 0.75rem;
  }
}
</style> 