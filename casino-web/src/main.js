
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { useAuthStore } from './stores/auth'
import './assets/tailwind.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)

async function initializeApp() {
    const authStore = useAuthStore(pinia)

    try {
        await authStore.fetchUser()
    } catch (error) {
        console.error('Erreur lors de la vérification de la session :', error)
    }

    app.use(router)

    await router.isReady()

    app.mount('#app')
}

initializeApp()
