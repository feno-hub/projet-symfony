import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/pages/HomeView.vue'
import CasinoView from '@/views/pages/CasinoView.vue'
import GameShowView from '@/views/pages/GameShowView.vue'
import RegisterView from '@/views/auth/RegisterView.vue'
import LoginView from '@/views/auth/LoginView.vue'
import ForgotPasswordView from '@/views/auth/ForgotPasswordView.vue'
import ResetPasswordView from '@/views/auth/ResetPasswordView.vue'
import DashboardView from '@/views/player_dashboard/DashboardView.vue'
import ProfilView from '@/views/player_dashboard/ProfilView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView
    },
    {
      path: '/casino',
      name: 'casino',
      component: CasinoView
    },
    {
      path: '/casino/jeux/:id',
      name: 'game-show',
      component: GameShowView
    },

    // Auth

    {
      path: '/inscription',
      name: 'register',
      component: RegisterView
    },
    {
      path: '/connexion',
      name: 'login',
      component: LoginView
    },
    {
      path: '/mot-de-passe-oublie',
      name: 'forgot-password',
      component: ForgotPasswordView
    },
    {
      path: '/reinitialiser-mot-de-passe/:token',
      name: 'reset-password',
      component: ResetPasswordView
    },

    // Player
    {
      path: '/joueur/espace',
      name: 'player.dashboard',
      component: DashboardView
    },
    {
      path: '/joueur/profil',
      name: 'player.profile',
      component: ProfilView
    },
  ]
})

export default router
