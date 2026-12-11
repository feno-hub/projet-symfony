
<script setup>
import { ref, computed } from 'vue'
import { RouterLink, useRoute } from 'vue-router'

const route = useRoute()

const password = ref('')
const confirmation = ref('')
const showPassword = ref(false)
const success = ref(false)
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

function resetPassword() {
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

  // À connecter à Symfony :
  // POST /auth/password/reset
  // Le serveur vérifiera le token, son expiration
  // et révoquera toutes les sessions existantes.

  error.value = 'La réinitialisation sera activée après connexion à Symfony.'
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
            Choisissez un nouveau mot de passe pour retrouver
            l'accès à votre compte Royal Casino.
          </p>

          <form @submit.prevent="resetPassword" class="mt-8 space-y-5">

            <!-- Nouveau mot de passe -->
            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">
                Nouveau mot de passe
              </label>

              <div class="flex overflow-hidden rounded-lg border border-white/10 bg-[#080706] focus-within:border-[#D4AF62]">
                <input
                  v-model="password"
                  :type="showPassword ? 'text' : 'password'"
                  autocomplete="new-password"
                  placeholder="12 caractères minimum"
                  class="min-w-0 flex-1 bg-transparent px-4 py-4 text-sm outline-none"
                />

                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="px-4 text-xs text-[#D4AF62]"
                >
                  {{ showPassword ? 'Masquer' : 'Afficher' }}
                </button>
              </div>

              <div class="mt-3 flex items-center justify-between">
                <span class="text-[10px] text-gray-500">Robustesse</span>
                <span class="text-xs font-bold text-[#D4AF62]">
                  {{ password ? (strength >= 4 ? 'Fort' : strength >= 3 ? 'Moyen' : 'Faible') : 'Non renseigné' }}
                </span>
              </div>

              <div class="mt-2 flex gap-1">
                <span
                  v-for="n in 5"
                  :key="n"
                  class="h-1.5 flex-1 rounded-full"
                  :class="strength >= n ? 'bg-[#D4AF62]' : 'bg-white/10'"
                ></span>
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
              class="w-full rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-6 py-4 text-sm font-bold text-black transition hover:brightness-110"
            >
              Réinitialiser mon mot de passe →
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

      <p class="mt-6 text-center text-[10px] font-semibold uppercase tracking-wider text-[#D4AF62]/70">
        ROYAL CASINO — MODE TEST
      </p>

    </div>
  </main>
</template>
