
<script setup>
import { ref, computed } from 'vue'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

// Mot de passe
const passwordForm = ref({
  currentPassword: '',
  newPassword: '',
  confirmPassword: '',
})

const showCurrentPassword = ref(false)
const showNewPassword = ref(false)
const showConfirmPassword = ref(false)
const isChangingPassword = ref(false)
const passwordMessage = ref('')
const passwordError = ref('')

// Authentification à deux facteurs
const twoFactorEnabled = ref(false)
const isConfiguring2FA = ref(false)

// Sessions
const sessions = ref([
  {
    id: 1,
    device: 'Ordinateur Windows',
    browser: 'Google Chrome',
    location: 'Session actuelle',
    date: 'Connecté actuellement',
    current: true,
  },
])

// Codes de récupération fictifs pour la maquette uniquement
const recoveryCodes = ref([])
const showRecoveryCodes = ref(false)

const passwordStrength = computed(() => {
  const password = passwordForm.value.newPassword

  if (!password) return 0

  let score = 0

  if (password.length >= 8) score++
  if (/[A-Z]/.test(password)) score++
  if (/[a-z]/.test(password)) score++
  if (/[0-9]/.test(password)) score++
  if (/[^A-Za-z0-9]/.test(password)) score++

  return score
})

const strengthLabel = computed(() => {
  if (!passwordForm.value.newPassword) return 'Aucun mot de passe'
  if (passwordStrength.value <= 2) return 'Faible'
  if (passwordStrength.value <= 3) return 'Moyen'
  if (passwordStrength.value === 4) return 'Bon'
  return 'Excellent'
})

const strengthColor = computed(() => {
  if (passwordStrength.value <= 2) return 'bg-red-500'
  if (passwordStrength.value <= 3) return 'bg-yellow-500'
  if (passwordStrength.value === 4) return 'bg-blue-500'
  return 'bg-green-500'
})

async function changePassword() {
  passwordMessage.value = ''
  passwordError.value = ''

  if (!passwordForm.value.currentPassword ||
      !passwordForm.value.newPassword ||
      !passwordForm.value.confirmPassword) {
    passwordError.value = 'Veuillez remplir tous les champs.'
    return
  }

  if (passwordForm.value.newPassword.length < 8) {
    passwordError.value = 'Le nouveau mot de passe doit contenir au moins 8 caractères.'
    return
  }

  if (passwordForm.value.newPassword !== passwordForm.value.confirmPassword) {
    passwordError.value = 'Les deux nouveaux mots de passe ne correspondent pas.'
    return
  }

  if (passwordForm.value.currentPassword === passwordForm.value.newPassword) {
    passwordError.value = 'Choisissez un mot de passe différent de l’ancien.'
    return
  }

  // La modification réelle sera connectée à Symfony.
  passwordError.value = 'La modification du mot de passe sera activée après connexion à l’API Symfony.'
}

async function toggleTwoFactor() {
  if (isConfiguring2FA.value) return

  isConfiguring2FA.value = true

  try {
    // À connecter à Symfony et à une application d'authentification.
    passwordMessage.value = 'La configuration 2FA sera disponible après son intégration au serveur.'
  } finally {
    isConfiguring2FA.value = false
  }
}

function generateRecoveryCodes() {
  // Ne génère pas de vrais codes de récupération côté client.
  passwordError.value = 'Les codes de récupération seront générés et sécurisés par Symfony lors de l’activation de la 2FA.'
}

function revokeSession(id) {
  if (sessions.value.find(session => session.id === id)?.current) {
    return
  }

  sessions.value = sessions.value.filter(session => session.id !== id)
}
</script>

<template>
  <div class="min-h-screen bg-[#0B0B0D] text-white lg:ml-[250px]">
    <SidebarLeft />

    <main class="min-h-screen px-5 py-8 md:px-8">

      <!-- En-tête -->
      <header class="mb-10">
        <p class="text-xs font-bold uppercase tracking-[0.35em] text-[#D6AD60]">
          Espace personnel
        </p>

        <h1 class="mt-3 text-3xl font-black md:text-4xl">
          Sécurité du <span class="text-[#D6AD60]">compte</span>
        </h1>

        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-400">
          Protégez votre compte Royal Casino et gérez vos paramètres
          de sécurité en toute simplicité.
        </p>
      </header>

      <!-- État de sécurité -->
      <section class="mb-8 grid gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-white/10 bg-[#151517] p-5">
          <div class="flex items-center justify-between">
            <p class="text-xs text-gray-500">État du compte</p>
            <span class="text-xl">🛡️</span>
          </div>

          <p class="mt-3 text-xl font-black text-[#E8C77E]">
            Protection standard
          </p>

          <p class="mt-2 text-xs text-gray-500">
            Renforcez votre protection en activant la double authentification.
          </p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#151517] p-5">
          <div class="flex items-center justify-between">
            <p class="text-xs text-gray-500">Authentification 2FA</p>
            <span class="text-xl">🔐</span>
          </div>

          <p
            class="mt-3 text-xl font-black"
            :class="twoFactorEnabled ? 'text-green-400' : 'text-yellow-400'"
          >
            {{ twoFactorEnabled ? 'Activée' : 'Non activée' }}
          </p>

          <p class="mt-2 text-xs text-gray-500">
            Une protection supplémentaire pour votre compte.
          </p>
        </div>

      </section>

      <!-- Messages -->
      <div
        v-if="passwordMessage"
        class="mb-5 rounded-xl border border-[#D6AD60]/20 bg-[#D6AD60]/10 p-4 text-sm text-[#E8C77E]"
      >
        {{ passwordMessage }}
      </div>

      <div
        v-if="passwordError"
        class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300"
      >
        {{ passwordError }}
      </div>

      <!-- Mot de passe -->
      <section class="mb-6 rounded-2xl border border-white/10 bg-[#151517] p-6 md:p-8">

        <div class="mb-7 flex items-center gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6AD60]/10 text-xl">
            🔑
          </div>

          <div>
            <h2 class="text-lg font-bold">Modifier le mot de passe</h2>
            <p class="mt-1 text-xs text-gray-500">
              Utilisez un mot de passe unique et difficile à deviner.
            </p>
          </div>
        </div>

        <form @submit.prevent="changePassword" class="space-y-5">

          <div>
            <label class="mb-2 block text-xs font-semibold text-gray-400">
              Mot de passe actuel
            </label>

            <div class="relative">
              <input
                v-model="passwordForm.currentPassword"
                :type="showCurrentPassword ? 'text' : 'password'"
                autocomplete="current-password"
                placeholder="Votre mot de passe actuel"
                class="security-input pr-16"
              />

              <button
                type="button"
                @click="showCurrentPassword = !showCurrentPassword"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#D6AD60]"
              >
                {{ showCurrentPassword ? 'Masquer' : 'Afficher' }}
              </button>
            </div>
          </div>

          <div>
            <label class="mb-2 block text-xs font-semibold text-gray-400">
              Nouveau mot de passe
            </label>

            <div class="relative">
              <input
                v-model="passwordForm.newPassword"
                :type="showNewPassword ? 'text' : 'password'"
                autocomplete="new-password"
                placeholder="Minimum 8 caractères"
                class="security-input pr-16"
              />

              <button
                type="button"
                @click="showNewPassword = !showNewPassword"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#D6AD60]"
              >
                {{ showNewPassword ? 'Masquer' : 'Afficher' }}
              </button>
            </div>

            <div class="mt-3">
              <div class="mb-2 flex justify-between text-[10px]">
                <span class="text-gray-500">Force du mot de passe</span>
                <span class="font-bold text-[#E8C77E]">
                  {{ strengthLabel }}
                </span>
              </div>

              <div class="flex gap-1.5">
                <div
                  v-for="index in 5"
                  :key="index"
                  class="h-1.5 flex-1 rounded-full bg-white/10"
                  :class="index <= passwordStrength ? strengthColor : ''"
                ></div>
              </div>
            </div>
          </div>

          <div>
            <label class="mb-2 block text-xs font-semibold text-gray-400">
              Confirmer le nouveau mot de passe
            </label>

            <div class="relative">
              <input
                v-model="passwordForm.confirmPassword"
                :type="showConfirmPassword ? 'text' : 'password'"
                autocomplete="new-password"
                placeholder="Confirmez votre mot de passe"
                class="security-input pr-16"
              />

              <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-[#D6AD60]"
              >
                {{ showConfirmPassword ? 'Masquer' : 'Afficher' }}
              </button>
            </div>
          </div>

          <button
            type="submit"
            class="rounded-full bg-gradient-to-r from-[#F0D58D] to-[#B9893C] px-7 py-3 text-xs font-black text-black transition hover:brightness-110"
          >
            Modifier mon mot de passe
          </button>

        </form>
      </section>

      <!-- Double authentification -->
      <section class="mb-6 rounded-2xl border border-white/10 bg-[#151517] p-6 md:p-8">

        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

          <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#D6AD60]/10 text-xl">
              📱
            </div>

            <div>
              <h2 class="text-lg font-bold">
                Authentification à deux facteurs
              </h2>

              <p class="mt-2 max-w-xl text-xs leading-6 text-gray-500">
                Ajoutez une deuxième étape de vérification avec une application
                d'authentification compatible.
              </p>

              <p
                class="mt-3 text-xs font-bold"
                :class="twoFactorEnabled ? 'text-green-400' : 'text-yellow-400'"
              >
                {{ twoFactorEnabled ? 'Protection activée' : 'Protection désactivée' }}
              </p>
            </div>
          </div>

          <button
            type="button"
            @click="toggleTwoFactor"
            :disabled="isConfiguring2FA"
            class="shrink-0 rounded-full border border-[#D6AD60]/40 px-6 py-3 text-xs font-bold text-[#E8C77E] transition hover:bg-[#D6AD60]/10 disabled:opacity-50"
          >
            {{ isConfiguring2FA ? 'Chargement...' : 'Configurer la 2FA' }}
          </button>

        </div>
      </section>

      <!-- Codes de récupération -->
      <section class="mb-6 rounded-2xl border border-white/10 bg-[#151517] p-6 md:p-8">

        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

          <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#D6AD60]/10 text-xl">
              🗝️
            </div>

            <div>
              <h2 class="text-lg font-bold">Codes de récupération</h2>
              <p class="mt-2 max-w-xl text-xs leading-6 text-gray-500">
                Ils permettront de retrouver l'accès à votre compte si vous
                perdez l'accès à votre méthode de double authentification.
              </p>
            </div>
          </div>

          <button
            type="button"
            @click="generateRecoveryCodes"
            class="shrink-0 rounded-full border border-white/10 px-6 py-3 text-xs font-bold text-gray-300 transition hover:border-[#D6AD60] hover:text-[#E8C77E]"
          >
            Générer les codes
          </button>

        </div>
      </section>

      <!-- Sessions actives -->
      <section class="mb-6 rounded-2xl border border-white/10 bg-[#151517] p-6 md:p-8">

        <div class="mb-7 flex items-center gap-4">
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6AD60]/10 text-xl">
            💻
          </div>

          <div>
            <h2 class="text-lg font-bold">Sessions actives</h2>
            <p class="mt-1 text-xs text-gray-500">
              Consultez les appareils connectés à votre compte.
            </p>
          </div>
        </div>

        <div
          v-for="session in sessions"
          :key="session.id"
          class="flex flex-col justify-between gap-4 rounded-xl border border-white/10 bg-[#101012] p-5 sm:flex-row sm:items-center"
        >
          <div class="flex items-center gap-4">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/5 text-xl">
              💻
            </div>

            <div>
              <h3 class="text-sm font-bold">
                {{ session.device }}
              </h3>

              <p class="mt-1 text-xs text-gray-500">
                {{ session.browser }} · {{ session.location }}
              </p>

              <p class="mt-2 text-[10px] text-gray-600">
                {{ session.date }}
              </p>
            </div>
          </div>

          <span
            v-if="session.current"
            class="w-fit rounded-full border border-green-500/20 bg-green-500/10 px-3 py-2 text-[10px] font-bold text-green-400"
          >
            Session actuelle
          </span>

          <button
            v-else
            type="button"
            @click="revokeSession(session.id)"
            class="text-xs font-bold text-red-400 hover:text-red-300"
          >
            Déconnecter
          </button>
        </div>

        <p class="mt-4 text-[10px] leading-5 text-gray-600">
          La liste réelle des sessions et leur révocation seront gérées par le serveur.
        </p>
      </section>

      <!-- Conseils -->
      <section class="rounded-2xl border border-[#D6AD60]/20 bg-[#D6AD60]/5 p-6">

        <div class="flex items-start gap-4">
          <span class="text-2xl">🛡️</span>

          <div>
            <h2 class="text-sm font-bold text-[#E8C77E]">
              Conseils pour sécuriser votre compte
            </h2>

            <ul class="mt-4 space-y-3 text-xs leading-5 text-gray-400">
              <li>• Utilisez un mot de passe unique d'au moins 8 caractères.</li>
              <li>• Ne partagez jamais votre mot de passe ou vos codes de récupération.</li>
              <li>• Activez la double authentification lorsqu'elle sera disponible.</li>
              <li>• Déconnectez-vous des appareils que vous ne reconnaissez pas.</li>
              <li>• N'ouvrez pas les liens suspects reçus par e-mail.</li>
            </ul>
          </div>
        </div>
      </section>

      <p class="mt-10 text-center text-[10px] uppercase tracking-widest text-gray-600">
        ROYAL CASINO · Sécurité du compte · Mode démonstration
      </p>

    </main>
  </div>
</template>

<style scoped>
.security-input {
  width: 100%;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  background: #101012;
  padding: 13px 15px;
  color: white;
  font-size: 13px;
  outline: none;
  transition: border-color 0.2s;
}

.security-input:focus {
  border-color: #D6AD60;
}

.security-input::placeholder {
  color: #666;
}
</style>
