import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth.store.js'
import MainLayout from '../layouts/MainLayout.vue'
import DashboardView from '../views/DashboardView.vue'
import LoginView from '../views/LoginView.vue'
import UsersView from '../views/UsersView.vue'
import ServersView from '../views/ServersView.vue'
import AgentsView from '../views/AgentsView.vue'
import LogsView from '../views/LogsView.vue'
import SettingsView from '../views/SettingsView.vue'

const routes = [
  {
    path: '/login',
    component: LoginView,
    meta: { guest: true }
  },
  {
    path: '/',
    component: MainLayout,
    meta: { requiresAuth: true },
    children: [
      { path: '', component: DashboardView },
      { path: 'users', component: UsersView },
      { path: 'servers', component: ServersView },
      { path: 'agents', component: AgentsView },
      { path: 'logs', component: LogsView },
      { path: 'settings', component: SettingsView },
    ]
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()

  if (!authStore.initialized) {
    await authStore.initialize()
  }

  if (to.meta.requiresAuth && !authStore.authenticated) {
    next('/login')
  } else if (to.meta.guest && authStore.authenticated) {
    next('/')
  } else {
    next()
  }
})

export default router
