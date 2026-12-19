
<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import api from '../../services/api'

const email = ref('')
const submitted = ref(false)
const error = ref('')
const loading = ref(false)

async function submitRequest() {
  error.value = ''

  const cleanEmail = email.value.trim()

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(cleanEmail)) {
    error.value = 'Veuillez saisir une adresse e-mail valide.'
    return
  }

  loading.value = true

  try {
    const response = await api.post('/api/mot-de-passe-oublie', {
      email: cleanEmail,
    })

    if (response.data.success) {
      email.value = cleanEmail
      submitted.value = true
    } else {
      error.value = response.data.message || 'Une erreur est survenue.'
    }
  } catch (err) {
    error.value =
      err.response?.data?.message ||
      'Impossible de traiter votre demande. Veuillez réessayer.'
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

      <div class="mb-8 text-center">
        <RouterLink to="/" class="inline-flex items-center gap-2">
          <span class="text-5xl text-[#D4AF62]">♛</span>
          <span class="text-2xl font-black tracking-wide text-[#D4AF62]">
            ROYAL <span class="text-white">CASINO</span>
          </span>
        </RouterLink>
      </div>

      <div class="rounded-2xl border border-[#D4AF62]/20 bg-[#11100E] p-6 shadow-2xl sm:p-9">

        <div v-if="!submitted">

          <div class="mb-7 flex h-16 w-16 items-center justify-center rounded-2xl border border-[#D4AF62]/30 bg-[#D4AF62]/10 text-3xl text-[#D4AF62]">
            ✉
          </div>

          <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#D4AF62]">
            Assistance
          </p>

          <h1 class="mt-3 text-3xl font-bold">
            Mot de passe oublié ?
          </h1>

          <p class="mt-3 text-sm leading-7 text-gray-400">
            Pas d'inquiétude. Saisissez l'adresse e-mail associée à votre compte.
            Nous vous expliquerons comment réinitialiser votre mot de passe.
          </p>

          <form @submit.prevent="submitRequest" class="mt-8">

            <label class="mb-2 block text-xs font-semibold text-gray-300">
              Adresse e-mail
            </label>

            <input
              v-model="email"
              type="email"
              autocomplete="email"
              placeholder="exemple@email.com"
              :disabled="loading"
              required
              class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-4 text-sm outline-none transition focus:border-[#D4AF62] disabled:opacity-50"
            />

            <p v-if="error" class="mt-2 text-xs text-red-400">
              {{ error }}
            </p>

            <button
              type="submit"
              :disabled="loading"
              class="mt-6 w-full rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-6 py-4 text-sm font-bold text-black transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-60"
            >
              {{ loading ? 'Envoi en cours...' : 'Envoyer le lien →' }}
            </button>

          </form>
        </div>

        <div v-else class="py-5 text-center">

          <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full border border-green-500/30 bg-green-500/10 text-4xl text-green-400">
            ✓
          </div>

          <h1 class="mt-7 text-2xl font-bold">
            Vérifiez votre boîte e-mail
          </h1>

          <p class="mt-4 text-sm leading-7 text-gray-400">
            Si un compte correspond à cette adresse, vous recevrez un message
            contenant les instructions de réinitialisation.
          </p>

          <p class="mt-4 break-all text-sm font-semibold text-[#D4AF62]">
            {{ email }}
          </p>

          <p class="mt-5 text-xs leading-6 text-gray-500">
            Le lien de réinitialisation sera unique et valable pendant 30 minutes.
          </p>

          <button
            @click="submitted = false; error = ''"
            type="button"
            class="mt-7 text-xs font-semibold text-[#D4AF62] hover:text-white"
          >
            Utiliser une autre adresse
          </button>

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
