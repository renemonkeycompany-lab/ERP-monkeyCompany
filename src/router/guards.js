import { useAuthStore } from '@/stores/auth'

export function requireAuth(to, from, next) {
  const authStore = useAuthStore()
  
  // Se já está autenticado, permitir acesso
  if (authStore.isAuthenticated) {
    next()
    return
  }
  
  // Verificar se há token no localStorage
  const token = localStorage.getItem('token')
  if (!token) {
    next('/login')
    return
  }
  
  // Verificar autenticação apenas se houver token
  authStore.checkAuth().then(isAuth => {
    if (isAuth) {
      next()
    } else {
      next('/login')
    }
  }).catch(() => {
    next('/login')
  })
}

export function requireGuest(to, from, next) {
  const authStore = useAuthStore()
  
  // Se já está autenticado, redirecionar para dashboard
  if (authStore.isAuthenticated) {
    next('/dashboard')
    return
  }
  
  // Verificar se há token no localStorage
  const token = localStorage.getItem('token')
  if (!token) {
    next()
    return
  }
  
  // Verificar autenticação apenas se houver token
  authStore.checkAuth().then(isAuth => {
    if (isAuth) {
      next('/dashboard')
    } else {
      next()
    }
  }).catch(() => {
    next()
  })
}

export function checkAuthStatus() {
  const authStore = useAuthStore()
  return authStore.checkAuth()
}
