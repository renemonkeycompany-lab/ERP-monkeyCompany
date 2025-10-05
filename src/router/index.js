import { createRouter, createWebHistory } from 'vue-router'
import { requireAuth, requireGuest } from './guards'
import Login from '@/views/auth/Login.vue'
import MainLayout from '@/layouts/MainLayout.vue'
import Dashboard from '@/views/Dashboard.vue'
import Usuarios from '@/views/Usuarios.vue'
import CriarUsuario from '@/views/CriarUsuario.vue'
import Funcoes from '@/views/Funcoes.vue'
import CriarFuncao from '@/views/CriarFuncao.vue'

const routes = [
  {
    path: '/',
    redirect: '/dashboard'
  },
  {
    path: '/login',
    name: 'Login',
    component: Login,
    beforeEnter: requireGuest
  },
  {
    path: '/dashboard',
    component: MainLayout,
    beforeEnter: requireAuth,
    children: [
      {
        path: '',
        name: 'Dashboard',
        component: Dashboard
      },
      {
        path: '/usuarios',
        name: 'Usuarios',
        component: Usuarios
      },
      {
        path: '/usuarios/criar',
        name: 'CriarUsuario',
        component: CriarUsuario
      },
      {
        path: '/usuarios/editar/:id',
        name: 'EditarUsuario',
        component: CriarUsuario
      },
      {
        path: '/funcoes',
        name: 'Funcoes',
        component: Funcoes
      },
      {
        path: '/funcoes/criar',
        name: 'CriarFuncao',
        component: CriarFuncao
      },
      {
        path: '/funcoes/editar/:id',
        name: 'EditarFuncao',
        component: CriarFuncao
      }
      // Módulos serão adicionados aqui
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router 