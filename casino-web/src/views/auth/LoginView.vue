
<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter, useRoute } from 'vue-router'
import api from '../../services/api'
import { useAuthStore } from '../../stores/auth'

const authStore = useAuthStore()

const router = useRouter()
const route = useRoute()

const form = ref({
  identifier: '',
  password: '',
  remember: false,
  code: ''
})

const showPassword = ref(false)
const showTwoFactor = ref(false)
const loading = ref(false)
const error = ref('')

async function submitLogin() {
  error.value = ''

  if (!form.value.identifier.trim() || !form.value.password) {
    error.value = 'Veuillez remplir tous les champs.'
    return
  }

  if (showTwoFactor.value && !/^\d{6}$/.test(form.value.code)) {
    error.value = 'Le code de sécurité doit contenir 6 chiffres.'
    return
  }

  loading.value = true

  try {
    const response = await api.post('/api/connexion', {
      email: form.value.identifier.trim(),
      password: form.value.password,
      remember: form.value.remember,
      code: showTwoFactor.value ? form.value.code : null
    })

    if (!response.data.success) {
      error.value = response.data.message || 'Identifiants incorrects.'
      return
    }

    authStore.setUser(response.data.user)

    const redirect = route.query.redirect

    const destination =
      typeof redirect === 'string' &&
      redirect.startsWith('/') &&
      !redirect.startsWith('//')
        ? redirect
        : '/joueur/espace'

    await router.push(destination)

  } catch (err) {
    error.value =
      err.response?.data?.message ||
      'Une erreur est survenue. Veuillez réessayer.'

  } finally {
    loading.value = false
  }
}
</script>


<template>
  <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#080706] px-4 py-12 text-white sm:px-6">

    <!-- Lumières décoratives -->
    <div class="pointer-events-none absolute -left-40 top-10 h-96 w-96 rounded-full bg-yellow-700/10 blur-[130px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-96 w-96 rounded-full bg-yellow-700/10 blur-[130px]"></div>

    <div class="relative w-full max-w-md">

      <!-- Logo -->
      <div class="mb-8 text-center">
        <RouterLink to="/" class="inline-flex items-center gap-2">
          <span class="text-5xl text-[#D4AF62]">♛</span>
          <span class="text-2xl font-black tracking-wide text-[#D4AF62]">
            ROYAL <span class="text-white">CASINO</span>
          </span>
        </RouterLink>

        <p class="mt-5 text-xs font-bold uppercase tracking-[0.3em] text-[#D4AF62]">
          Espace membre
        </p>

        <h1 class="mt-3 text-3xl font-bold">
          Bon retour parmi nous
        </h1>

        <p class="mt-2 text-sm text-gray-500">
          Connectez-vous à votre compte Royal Casino.
        </p>
      </div>

      <!-- Formulaire -->
      <div class="rounded-2xl border border-[#D4AF62]/20 bg-[#11100E] p-6 shadow-2xl sm:p-9">

        <form @submit.prevent="submitLogin">

          <!-- Identifiant -->
          <div>
            <label class="mb-2 block text-xs font-semibold text-gray-300">
              Adresse e-mail
            </label>

            <input
              v-model="form.identifier"
              type="text"
              autocomplete="username"
              placeholder="Votre addresse e-mail"
              class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3.5 text-sm outline-none transition focus:border-[#D4AF62]"
            />
          </div>

          <!-- Mot de passe -->
          <div class="mt-5">
            <div class="mb-2 flex items-center justify-between">
              <label class="text-xs font-semibold text-gray-300">
                Mot de passe
              </label>

              <RouterLink
                to="/mot-de-passe-oublie"
                class="text-xs text-[#D4AF62] transition hover:text-white"
              >
                Mot de passe oublié ?
              </RouterLink>
            </div>

            <div class="flex overflow-hidden rounded-lg border border-white/10 bg-[#080706] focus-within:border-[#D4AF62]">
              <input
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                placeholder="Votre mot de passe"
                class="min-w-0 flex-1 bg-transparent px-4 py-3.5 text-sm outline-none"
              />

              <button
                type="button"
                @click="showPassword = !showPassword"
                class="px-4 text-xs text-[#D4AF62]"
              >
                {{ showPassword ? 'Masquer' : 'Afficher' }}
              </button>
            </div>
          </div>

          <!-- Se souvenir -->
          <label class="mt-5 flex cursor-pointer items-center gap-3 text-xs text-gray-400">
            <input
              v-model="form.remember"
              type="checkbox"
              class="h-4 w-4 accent-[#D4AF62]"
            />
            Se souvenir de moi pendant 30 jours
          </label>

          <!-- Double authentification -->
          <div class="mt-6 border-t border-white/10 pt-5">
            <button
              type="button"
              @click="showTwoFactor = !showTwoFactor"
              class="text-xs font-semibold text-[#D4AF62] transition hover:text-white"
            >
              {{ showTwoFactor ? '− Masquer' : '+ J’ai un code de double authentification' }}
            </button>

            <div v-if="showTwoFactor" class="mt-4">
              <label class="mb-2 block text-xs font-semibold text-gray-300">
                Code de sécurité à 6 chiffres
              </label>

              <input
                v-model="form.code"
                type="text"
                inputmode="numeric"
                maxlength="6"
                placeholder="000000"
                class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3.5 text-center text-lg tracking-[0.5em] outline-none focus:border-[#D4AF62]"
              />
            </div>
          </div>

          <!-- Erreur -->
          <div
            v-if="error"
            class="mt-5 rounded-lg border border-red-500/20 bg-red-500/10 p-3 text-xs leading-5 text-red-400"
          >
            {{ error }}
          </div>

          <!-- Bouton -->
          <button
            type="submit"
            :disabled="loading"
            class="mt-7 w-full rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-6 py-4 text-sm font-bold text-black shadow-lg shadow-yellow-600/10 transition hover:brightness-110 disabled:opacity-50"
          >
            Se connecter →
          </button>

        </form>

        <!-- Sécurité -->
        <div class="mt-7 flex items-center justify-center gap-2 border-t border-white/10 pt-5">
          <span class="text-[#D4AF62]">♙</span>
          <p class="text-[10px] text-gray-500">
            Votre espace personnel est protégé.
          </p>
        </div>
      </div>

      <!-- Inscription -->
      <p class="mt-7 text-center text-sm text-gray-500">
        Vous n'avez pas encore de compte ?
        <RouterLink
          to="/inscription"
          class="font-bold text-[#D4AF62] transition hover:text-white"
        >
          Inscrivez-vous
        </RouterLink>
      </p>

      <div class="mt-6 text-center">
        <RouterLink
          to="/"
          class="text-xs text-gray-500 transition hover:text-[#D4AF62]"
        >
          ← Retour à l'accueil
        </RouterLink>
      </div>

      <p class="mt-6 text-center text-[10px] font-semibold uppercase tracking-wider text-[#D4AF62]/70">
        Mode test — Aucun argent réel
      </p>

    </div>
  </main>
</template>
