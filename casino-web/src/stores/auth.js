
import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null)
    const loading = ref(false)
    const initialized = ref(false)

    const isAuthenticated = ref(false)

    async function fetchUser() {
        loading.value = true

        try {
            const response = await api.get('/api/me')

            if (response.data.success) {
                user.value = response.data.user
                isAuthenticated.value = true
                return true
            }

            user.value = null
            isAuthenticated.value = false
            return false

        } catch (error) {
            user.value = null
            isAuthenticated.value = false
            return false

        } finally {
            loading.value = false
            initialized.value = true
        }
    }

    function setUser(userData) {
        user.value = userData
        isAuthenticated.value = !!userData
    }

    async function logout() {
        await api.post('/api/deconnexion')

        user.value = null
        isAuthenticated.value = false
    }

    return {
        user,
        loading,
        initialized,
        isAuthenticated,
        fetchUser,
        setUser,
        logout
    }
})
