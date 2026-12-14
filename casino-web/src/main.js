
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { useAuthStore } from './stores/auth'
import './assets/tailwind.css'

const app = createApp(App)
const pinia = createPinia()

// Initialiser Pinia
app.use(pinia)

// Vérifier la session du joueur avant de démarrer le routeur
async function initializeApp() {
    const authStore = useAuthStore(pinia)

    await authStore.fetchUser()

    // Démarrer le routeur après la vérification
    app.use(router)

    // Attendre la fin de la navigation initiale
    await router.isReady()

    // Afficher l'application
    app.mount('#app')
}

initializeApp()
