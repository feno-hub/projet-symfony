
<script setup>
import { ref, computed } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import api from '../../services/api'

const route = useRoute()

const password = ref('')
const confirmation = ref('')
const showPassword = ref(false)
const success = ref(false)
const loading = ref(false)
const error = ref('')

const token = route.params.token

const strength = computed(() => {
  let score = 0

  if (password.value.length >= 12) score++
  if (/[A-Z]/.test(password.value)) score++
  if (/[a-z]/.test(password.value)) score++
  if (/[0-9]/.test(password.value)) score++
  if (/[^A-Za-z0-9]/.test(password.value)) score++

  return score
})

const strengthLabel = computed(() => {
  if (!password.value) return 'Non renseigné'
  if (strength.value <= 2) return 'Faible'
  if (strength.value <= 4) return 'Moyen'
  return 'Fort'
})

async function resetPassword() {
  error.value = ''

  if (!password.value || !confirmation.value) {
    error.value = 'Veuillez remplir les deux champs.'
    return
  }

  if (password.value.length < 12) {
    error.value = 'Le mot de passe doit contenir au moins 12 caractères.'
    return
  }

  if (password.value !== confirmation.value) {
    error.value = 'Les deux mots de passe ne correspondent pas.'
    return
  }

  if (!token) {
    error.value = 'Lien de réinitialisation invalide.'
    return
  }

  loading.value = true

  try {
    const response = await api.post('/api/reinitialiser-mot-de-passe', {
      token,
      password: password.value,
      confirmation: confirmation.value,
    })

    if (response.data.success) {
      success.value = true
      password.value = ''
      confirmation.value = ''
    } else {
      error.value = response.data.message || 'La réinitialisation a échoué.'
    }
  } catch (err) {
    error.value =
      err.response?.data?.message ||
      'Impossible de réinitialiser le mot de passe. Veuillez réessayer.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#080706] px-4 py-12 text-white sm:px-6">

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
      </div>

      <div class="rounded-2xl border border-[#D4AF62]/20 bg-[#11100E] p-6 shadow-2xl sm:p-9">

        <!-- Formulaire -->
        <div v-if="!success">

          <div class="mb-7 flex h-16 w-16 items-center justify-center rounded-2xl border border-[#D4AF62]/30 bg-[#D4AF62]/10 text-3xl text-[#D4AF62]">
            🔐
          </div>

          <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#D4AF62]">
            Sécurité du compte
          </p>

          <h1 class="mt-3 text-3xl font-bold">
            Nouveau mot de passe
          </h1>

          <p class="mt-3 text-sm leading-7 text-gray-400">
            Choisissez un nouveau mot de passe sécurisé pour votre compte ROYAL CASINO.
          </p>

          <form @submit.prevent="resetPassword" class="mt-8 space-y-6">

            <!-- Nouveau mot de passe -->
            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">
                Nouveau mot de passe
              </label>

              <div class="relative">
                <input
                  v-model="password"
                  :type="showPassword ? 'text' : 'password'"
                  autocomplete="new-password"
                  placeholder="Minimum 12 caractères"
                  class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-4 pr-16 text-sm outline-none transition focus:border-[#D4AF62]"
                />

                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#D4AF62]"
                >
                  {{ showPassword ? 'Masquer' : 'Afficher' }}
                </button>
              </div>

              <!-- Indicateur de force -->
              <div class="mt-3">
                <div class="flex justify-between text-xs">
                  <span class="text-gray-400">Force du mot de passe</span>
                  <span :class="strength >= 4 ? 'text-green-400' : 'text-[#D4AF62]'">
                    {{ strengthLabel }}
                  </span>
                </div>

                <div class="mt-2 flex gap-1">
                  <div
                    v-for="level in 5"
                    :key="level"
                    class="h-1.5 flex-1 rounded-full transition"
                    :class="strength >= level ? 'bg-[#D4AF62]' : 'bg-white/10'"
                  ></div>
                </div>

                <p class="mt-2 text-xs text-gray-500">
                  Utilisez au moins 12 caractères, des majuscules, des minuscules,
                  des chiffres et des caractères spéciaux.
                </p>
              </div>
            </div>

            <!-- Confirmation -->
            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">
                Confirmer le mot de passe
              </label>

              <input
                v-model="confirmation"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="new-password"
                placeholder="Confirmez votre mot de passe"
                class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-4 text-sm outline-none transition focus:border-[#D4AF62]"
              />
            </div>

            <p v-if="error" class="rounded-lg border border-red-500/20 bg-red-500/10 p-3 text-xs leading-5 text-red-400">
              {{ error }}
            </p>

            <button
              type="submit"
              :disabled="loading"
              class="w-full rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-6 py-4 text-sm font-bold text-black transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-60"
            >
              {{ loading ? 'Réinitialisation en cours...' : 'Réinitialiser mon mot de passe →' }}
            </button>

          </form>
        </div>

        <!-- Succès -->
        <div v-else class="py-5 text-center">
          <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full border border-green-500/30 bg-green-500/10 text-4xl text-green-400">
            ✓
          </div>

          <h1 class="mt-7 text-2xl font-bold">
            Mot de passe modifié !
          </h1>

          <p class="mt-4 text-sm leading-7 text-gray-400">
            Votre mot de passe a été réinitialisé.
            Vous pouvez maintenant vous connecter avec vos nouveaux identifiants.
          </p>

          <RouterLink
            to="/connexion"
            class="mt-7 block rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-6 py-4 text-sm font-bold text-black"
          >
            Aller à la connexion →
          </RouterLink>
        </div>

      </div>

      <div class="mt-7 text-center">
        <RouterLink
          to="/connexion"
          class="text-sm text-gray-400 transition hover:text-[#D4AF62]"
        >
          ← Retour à la connexion
        </RouterLink>
      </div>

    </div>
  </main>
</template>
