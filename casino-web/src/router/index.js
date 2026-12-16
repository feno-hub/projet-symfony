
import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import HomeView from '../views/pages/HomeView.vue'
import CasinoView from '../views/pages/CasinoView.vue'
import GameShowView from '../views/pages/GameShowView.vue'
import PromotionView from '@/views/pages/PromotionView.vue'
import TournoisView from '@/views/pages/TournoisView.vue'
import VipView from '@/views/pages/VipView.vue'
import JackpotView from '@/views/pages/JackpotView.vue'

import RegisterView from '../views/auth/RegisterView.vue'
import LoginView from '../views/auth/LoginView.vue'
import ForgotPasswordView from '../views/auth/ForgotPasswordView.vue'
import ResetPasswordView from '../views/auth/ResetPasswordView.vue'

import DashboardView from '../views/player_dashboard/DashboardView.vue'
import ProfilView from '../views/player_dashboard/ProfilView.vue'
import JeuxView from '../views/player_dashboard/JeuxView.vue'
import ActivitesView from '../views/player_dashboard/ActivitesView.vue'
import SecuriteView from '../views/player_dashboard/SecuriteView.vue'
import GagnantView from '@/views/pages/GagnantView.vue'
import PlayerPromotionView from '@/views/player_dashboard/PlayerPromotionView.vue'
import PlayerVipView from '@/views/player_dashboard/PlayerVipView.vue'
import PlayerTournamentsView from '@/views/player_dashboard/PlayerTournamentsView.vue'
import VerifyEmailView from '@/views/auth/VerifyEmailView.vue'


const router = createRouter({
    history: createWebHistory(),
    routes: [
        // Pages publiques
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
        {
            path: '/promotions',
            name: 'promotion',
            component: PromotionView
        },
        {
            path: '/tournois',
            name: 'tournois',
            component: TournoisView
        },
        {
            path: '/vip',
            name: 'vip',
            component: VipView
        },
        {
            path: '/jackpots',
            name: 'jackpots',
            component: JackpotView
        },
        {
            path: '/gagnant',
            name: 'gagnant',
            component: GagnantView
        },

        // Authentification
        {
            path: '/inscription',
            name: 'register',
            component: RegisterView,
            meta: { guestOnly: true }
        },
        {
            path: '/connexion',
            name: 'login',
            component: LoginView,
            meta: { guestOnly: true }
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
        {
            path: '/verification-email',
            name: 'verify-email',
            component: VerifyEmailView
        },

        // Espace joueur : routes protégées
        {
            path: '/joueur/espace',
            name: 'player.dashboard',
            component: DashboardView,
            meta: {
                requiresAuth: true
            }
        },
        {
            path: '/joueur/profil',
            name: 'player.profile',
            component: ProfilView,
            meta: {
                requiresAuth: true
            }
        },
        {
            path: '/joueur/jeux',
            name: 'player.games',
            component: JeuxView,
            meta: { requiresAuth: true }
        },
        {
            path: '/joueur/activites',
            name: 'player.activities',
            component: ActivitesView,
            meta: { requiresAuth: true }
        },
        {
            path: '/joueur/securite',
            name: 'player.security',
            component: SecuriteView,
            meta: { requiresAuth: true }
        },
        {
            path: '/joueur/promotions',
            name: 'player.promotions',
            component: PlayerPromotionView,
            meta: { requiresAuth: true }
        },
        {
            path: '/joueur/vip',
            name: 'player.vip',
            component: PlayerVipView,
            meta: { requiresAuth: true }
        },
        {
            path: '/joueur/tournois',
            name: 'player.tournaments',
            component: PlayerTournamentsView,
            meta: { requiresAuth: true }
        },
    ]
})

// Protection des routes
router.beforeEach(async (to) => {
    const authStore = useAuthStore()

    // Vérifier l'authentification avant d'accéder
    // aux pages protégées ou réservées aux visiteurs
    if (
        (to.meta.requiresAuth || to.meta.guestOnly) &&
        !authStore.initialized
    ) {
        await authStore.fetchUser()
    }

    // Empêcher les visiteurs d'accéder à l'espace joueur
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        return {
            name: 'login',
            query: { redirect: to.fullPath }
        }
    }

    // Empêcher les utilisateurs connectés
    // d'accéder à la connexion et à l'inscription
    if (to.meta.guestOnly && authStore.isAuthenticated) {
        return { name: 'player.dashboard' }
    }

    return true
})

export default router
