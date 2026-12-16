
<script setup>
import { ref, computed } from 'vue'
import { RouterLink } from 'vue-router'
import api from '../../services/api'

const step = ref(1)
const showPassword = ref(false)
const isSubmitting = ref(false)
const apiMessage = ref('')
const apiSuccess = ref(false)
const accountCreated = ref(false)
const emailSent = ref(false)
const apiStatus = ref('')

const form = ref({
  email: '',
  password: '',
  confirmPassword: '',
  username: '',
  title: '',
  firstName: '',
  lastName: '',
  birthDate: '',
  country: '',
  currency: 'EUR',
  phone: '',
  acceptTerms: false,
  acceptPrivacy: false,
  isAdult: false,
  marketing: false,
  promoCode: '',
  referralCode: ''
})

const errors = ref({})

const passwordStrength = computed(() => {
  const password = form.value.password
  let score = 0

  if (password.length >= 12) score++
  if (/[A-Z]/.test(password)) score++
  if (/[a-z]/.test(password)) score++
  if (/[0-9]/.test(password)) score++
  if (/[^A-Za-z0-9]/.test(password)) score++

  return score
})

const passwordLabel = computed(() => {
  if (passwordStrength.value <= 2) return 'Faible'
  if (passwordStrength.value <= 3) return 'Moyen'
  return 'Fort'
})

const isAdult = computed(() => {
  if (!form.value.birthDate) return false

  const birth = new Date(`${form.value.birthDate}T00:00:00`)
  const today = new Date()

  let age = today.getFullYear() - birth.getFullYear()
  const month = today.getMonth() - birth.getMonth()

  if (month < 0 || (month === 0 && today.getDate() < birth.getDate())) {
    age--
  }

  return age >= 18 && birth <= today
})

function validateStepOne() {
  errors.value = {}

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)) {
    errors.value.email = 'Veuillez saisir une adresse e-mail valide.'
  }

  if (
    form.value.password.length < 12 ||
    !/[A-Z]/.test(form.value.password) ||
    !/[a-z]/.test(form.value.password) ||
    !/[0-9]/.test(form.value.password) ||
    !/[^A-Za-z0-9]/.test(form.value.password)
  ) {
    errors.value.password =
      'Utilisez au moins 12 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.'
  }

  if (form.value.confirmPassword !== form.value.password) {
    errors.value.confirmPassword = 'Les mots de passe ne correspondent pas.'
  }

  if (!/^[a-zA-Z0-9_-]{3,50}$/.test(form.value.username.trim())) {
    errors.value.username = 'Le pseudo doit contenir entre 3 et 50 caractères : lettres, chiffres, _ ou -.'
  }

  return Object.keys(errors.value).length === 0
}

function validateStepTwo() {
  errors.value = {}

  if (!form.value.title) errors.value.title = 'Choisissez une civilité.'
  if (!form.value.firstName.trim()) errors.value.firstName = 'Le prénom est obligatoire.'
  if (!form.value.lastName.trim()) errors.value.lastName = 'Le nom est obligatoire.'

  if (!form.value.birthDate || !isAdult.value) {
    errors.value.birthDate = 'Vous devez avoir au moins 18 ans.'
  }

  if (!form.value.country) errors.value.country = 'Sélectionnez votre pays.'
  if (!form.value.phone.trim()) errors.value.phone = 'Le téléphone est obligatoire.'

  return Object.keys(errors.value).length === 0
}

function validateStepThree() {
  errors.value = {}

  if (!form.value.acceptTerms) {
    errors.value.acceptTerms = 'Vous devez accepter les CGU.'
  }

  if (!form.value.acceptPrivacy) {
    errors.value.acceptPrivacy = 'Vous devez accepter la politique de confidentialité.'
  }

  if (!form.value.isAdult || !isAdult.value) {
    errors.value.isAdult = 'La confirmation de majorité est obligatoire.'
  }

  return Object.keys(errors.value).length === 0
}

function nextStep() {
  const valid = step.value === 1
    ? validateStepOne()
    : validateStepTwo()

  if (valid) {
    step.value++
    errors.value = {}
    apiMessage.value = ''
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

function previousStep() {
  if (step.value > 1) {
    step.value--
    errors.value = {}
    apiMessage.value = ''
  }
}


async function submitRegistration() {
  if (!validateStepThree()) return

  isSubmitting.value = true
  apiMessage.value = ''
  apiSuccess.value = false
  apiStatus.value = ''
  accountCreated.value = false
  emailSent.value = false

  try {
    const payload = {
      email: form.value.email.trim(),
      username: form.value.username.trim(),
      firstName: form.value.firstName.trim(),
      lastName: form.value.lastName.trim(),
      birthDate: form.value.birthDate,
      country: form.value.country,
      phone: form.value.phone.trim(),
      plainPassword: form.value.password,
      confirmPassword: form.value.confirmPassword,
      currency: form.value.currency,
      acceptTerms: form.value.acceptTerms,
      acceptPrivacy: form.value.acceptPrivacy,
      promoCode: form.value.promoCode.trim() || null,
      referralCode: form.value.referralCode.trim() || null,
      marketingConsent: form.value.marketing
    }

    const response = await api.post('/api/inscription', payload)

    accountCreated.value = !!response.data.accountCreated
    emailSent.value = !!response.data.emailSent

    apiSuccess.value =
      response.data.success &&
      accountCreated.value &&
      emailSent.value

    apiStatus.value = apiSuccess.value ? 'success' : 'warning'
    apiMessage.value = response.data.message

  } catch (error) {
    const data = error.response?.data

    if (data) {
      accountCreated.value = !!data.accountCreated
      emailSent.value = !!data.emailSent

      apiStatus.value =
        accountCreated.value && !emailSent.value
          ? 'warning'
          : 'error'

      apiMessage.value = data.message || 'Une erreur est survenue.'

      if (data.errors) {
        errors.value = data.errors
      }
    } else {
      apiStatus.value = 'error'
      apiMessage.value =
        'Impossible de contacter le serveur. Vérifiez que Symfony est démarré.'
    }
  } finally {
    isSubmitting.value = false
  }
}

</script>


<template>
  <main class="flex min-h-screen items-center justify-center bg-[#080706] px-4 py-12 text-white sm:px-6">

    <div class="pointer-events-none fixed -left-40 top-20 h-96 w-96 rounded-full bg-yellow-700/10 blur-[130px]"></div>
    <div class="pointer-events-none fixed -right-40 bottom-0 h-96 w-96 rounded-full bg-yellow-700/10 blur-[130px]"></div>

    <div class="relative w-full max-w-2xl">

      <!-- Logo -->
      <div class="mb-8 text-center">
        <RouterLink to="/" class="inline-flex items-center gap-2">
          <span class="text-5xl text-[#D4AF62]">♛</span>
          <span class="text-2xl font-black tracking-wide text-[#D4AF62]">
            ROYAL <span class="text-white">CASINO</span>
          </span>
        </RouterLink>

        <p class="mt-4 text-xs font-bold uppercase tracking-[0.25em] text-[#D4AF62]">
          Créez votre compte joueur
        </p>

        <p class="mt-2 text-sm text-gray-500">
          Rejoignez l'univers Royal Casino en mode test.
        </p>
      </div>

      <!-- Formulaire -->
      <div class="rounded-2xl border border-[#D4AF62]/20 bg-[#11100E] p-5 shadow-2xl sm:p-9">

        <!-- Progression -->
        <div class="mb-9">
          <div class="mb-4 flex items-center justify-between">
            <span class="text-sm font-bold text-[#F2D99B]">
              Étape {{ step }} sur 3
            </span>

            <span class="text-xs text-gray-500">
              {{ Math.round((step / 3) * 100) }} %
            </span>
          </div>

          <div class="h-2 overflow-hidden rounded-full bg-white/10">
            <div
              class="h-full rounded-full bg-gradient-to-r from-[#B88A35] to-[#F2D99B] transition-all duration-500"
              :style="{ width: `${(step / 3) * 100}%` }"
            ></div>
          </div>

          <div class="mt-5 grid grid-cols-3 gap-2 text-center">
            <div>
              <span :class="step >= 1 ? 'text-[#D4AF62]' : 'text-gray-600'">01</span>
              <p class="mt-1 text-[10px] sm:text-xs" :class="step >= 1 ? 'text-white' : 'text-gray-600'">Compte</p>
            </div>
            <div>
              <span :class="step >= 2 ? 'text-[#D4AF62]' : 'text-gray-600'">02</span>
              <p class="mt-1 text-[10px] sm:text-xs" :class="step >= 2 ? 'text-white' : 'text-gray-600'">Identité</p>
            </div>
            <div>
              <span :class="step >= 3 ? 'text-[#D4AF62]' : 'text-gray-600'">03</span>
              <p class="mt-1 text-[10px] sm:text-xs" :class="step >= 3 ? 'text-white' : 'text-gray-600'">Validation</p>
            </div>
          </div>
        </div>

        <!-- Message de réponse de l'API -->
        <div
          v-if="apiMessage"
          class="mb-6 rounded-lg border p-4 text-sm"
          :class="{
            'border-green-500/30 bg-green-500/10 text-green-400': apiStatus === 'success',
            'border-yellow-500/30 bg-yellow-500/10 text-yellow-400': apiStatus === 'warning',
            'border-red-500/30 bg-red-500/10 text-red-400': apiStatus === 'error'
          }"
        >
          {{ apiMessage }}
        </div>

        <!-- ÉTAPE 1 -->
        <div v-if="step === 1">
          <h1 class="text-2xl font-bold">Créer votre compte</h1>
          <p class="mt-2 text-sm text-gray-500">
            Vos identifiants de connexion.
          </p>

          <div class="mt-7 space-y-5">

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Adresse e-mail</label>
              <input
                v-model="form.email"
                type="email"
                autocomplete="email"
                placeholder="exemple@email.com"
                class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]"
              />
              <p v-if="errors.email" class="mt-2 text-xs text-red-400">{{ errors.email }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Mot de passe</label>

              <div class="flex overflow-hidden rounded-lg border border-white/10 bg-[#080706] focus-within:border-[#D4AF62]">
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  autocomplete="new-password"
                  placeholder="12 caractères minimum"
                  class="min-w-0 flex-1 bg-transparent px-4 py-3 text-sm outline-none"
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
                <span class="text-[10px] text-gray-500">Robustesse du mot de passe</span>
                <span class="text-xs font-bold" :class="passwordStrength >= 4 ? 'text-green-400' : 'text-yellow-500'">
                  {{ form.password ? passwordLabel : 'Non renseigné' }}
                </span>
              </div>

              <div class="mt-2 flex gap-1">
                <span
                  v-for="n in 5"
                  :key="n"
                  class="h-1.5 flex-1 rounded-full"
                  :class="passwordStrength >= n ? 'bg-[#D4AF62]' : 'bg-white/10'"
                ></span>
              </div>

              <p v-if="errors.password" class="mt-2 text-xs text-red-400">{{ errors.password }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">
                Confirmer le mot de passe
              </label>

              <input
                v-model="form.confirmPassword"
                type="password"
                autocomplete="new-password"
                placeholder="Répétez votre mot de passe"
                class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]"
              />

              <p v-if="errors.confirmPassword" class="mt-2 text-xs text-red-400">
                {{ errors.confirmPassword }}
              </p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Pseudo</label>
              <input
                v-model="form.username"
                type="text"
                autocomplete="username"
                placeholder="Votre pseudo"
                class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]"
              />
              <p v-if="errors.username" class="mt-2 text-xs text-red-400">{{ errors.username }}</p>
            </div>

          </div>
        </div>

        <!-- ÉTAPE 2 -->
        <div v-if="step === 2">
          <h1 class="text-2xl font-bold">Votre identité</h1>
          <p class="mt-2 text-sm text-gray-500">
            Renseignez vos informations personnelles.
          </p>

          <div class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Civilité</label>
              <select v-model="form.title" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]">
                <option value="">Choisir</option>
                <option value="M.">Monsieur</option>
                <option value="Mme">Madame</option>
                <option value="Autre">Autre</option>
              </select>
              <p v-if="errors.title" class="mt-2 text-xs text-red-400">{{ errors.title }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Date de naissance</label>
              <input v-model="form.birthDate" type="date" :max="new Date().toISOString().split('T')[0]" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]" />
              <p v-if="errors.birthDate" class="mt-2 text-xs text-red-400">{{ errors.birthDate }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Prénom</label>
              <input v-model="form.firstName" type="text" autocomplete="given-name" placeholder="Votre prénom" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]" />
              <p v-if="errors.firstName" class="mt-2 text-xs text-red-400">{{ errors.firstName }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Nom</label>
              <input v-model="form.lastName" type="text" autocomplete="family-name" placeholder="Votre nom" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]" />
              <p v-if="errors.lastName" class="mt-2 text-xs text-red-400">{{ errors.lastName }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Pays</label>
              <select v-model="form.country" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]">
                <option value="">Choisir un pays</option>
                <option value="Madagascar">Madagascar</option>
                <option value="France">France</option>
                <option value="Belgique">Belgique</option>
                <option value="Canada">Canada</option>
                <option value="Suisse">Suisse</option>
                <option value="Autre">Autre</option>
              </select>
              <p v-if="errors.country" class="mt-2 text-xs text-red-400">{{ errors.country }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Devise d'affichage</label>
              <select v-model="form.currency" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]">
                <option value="EUR">EUR — Euro</option>
                <option value="USD">USD — Dollar</option>
                <option value="MGA">MGA — Ariary</option>
              </select>
            </div>

            <div class="sm:col-span-2">
              <label class="mb-2 block text-xs font-semibold text-gray-300">Numéro de téléphone</label>
              <input v-model="form.phone" type="tel" autocomplete="tel" placeholder="+261 ..." class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]" />
              <p v-if="errors.phone" class="mt-2 text-xs text-red-400">{{ errors.phone }}</p>
            </div>

          </div>
        </div>

        <!-- ÉTAPE 3 -->
        <div v-if="step === 3">
          <h1 class="text-2xl font-bold">Validation du compte</h1>
          <p class="mt-2 text-sm text-gray-500">
            Vérifiez les conditions avant de terminer.
          </p>

          <div class="mt-7 space-y-5">

            <div class="rounded-xl border border-[#D4AF62]/20 bg-[#D4AF62]/5 p-4">
              <p class="text-sm font-bold text-[#F2D99B]">Récapitulatif</p>
              <p class="mt-3 text-xs text-gray-300">E-mail : {{ form.email }}</p>
              <p class="mt-2 text-xs text-gray-300">Pseudo : {{ form.username }}</p>
              <p class="mt-2 text-xs text-gray-300">Nom : {{ form.firstName }} {{ form.lastName }}</p>
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Code promo (facultatif)</label>
              <input v-model="form.promoCode" type="text" placeholder="Votre code promotionnel" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]" />
            </div>

            <div>
              <label class="mb-2 block text-xs font-semibold text-gray-300">Code de parrainage (facultatif)</label>
              <input v-model="form.referralCode" type="text" placeholder="Code de votre parrain" class="w-full rounded-lg border border-white/10 bg-[#080706] px-4 py-3 text-sm outline-none focus:border-[#D4AF62]" />
            </div>

            <div class="space-y-4 border-t border-white/10 pt-5">

              <label class="flex items-start gap-3 text-xs leading-5 text-gray-400">
                <input v-model="form.acceptTerms" type="checkbox" class="mt-1 accent-[#D4AF62]" />
                <span>J'accepte les 
                  <RouterLink to="/cgu" class="text-[#D4AF62] underline">
                    conditions générales d'utilisation
                  </RouterLink>
                  .
                </span>
              </label>
              <p v-if="errors.acceptTerms" class="text-xs text-red-400">{{ errors.acceptTerms }}</p>

              <label class="flex items-start gap-3 text-xs leading-5 text-gray-400">
                <input v-model="form.acceptPrivacy" type="checkbox" class="mt-1 accent-[#D4AF62]" />
                <span>J'accepte la 
                <RouterLink to="/confidentialite" class="text-[#D4AF62] underline">
                  politique de confidentialité
                </RouterLink>
                  .
                </span>
              </label>
              <p v-if="errors.acceptPrivacy" class="text-xs text-red-400">{{ errors.acceptPrivacy }}</p>

              <label class="flex items-start gap-3 text-xs leading-5 text-gray-400">
                <input v-model="form.isAdult" type="checkbox" class="mt-1 accent-[#D4AF62]" />
                <span>Je confirme avoir au moins 18 ans.</span>
              </label>
              <p v-if="errors.isAdult" class="text-xs text-red-400">{{ errors.isAdult }}</p>

              <label class="flex items-start gap-3 text-xs leading-5 text-gray-400">
                <input v-model="form.marketing" type="checkbox" class="mt-1 accent-[#D4AF62]" />
                <span>J'accepte de recevoir des actualités et offres promotionnelles (facultatif).</span>
              </label>

            </div>

          </div>
        </div>

        <!-- Boutons -->
        <div class="mt-9 flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">

          <button
            v-if="step > 1"
            type="button"
            @click="previousStep"
            class="rounded-lg border border-white/15 px-6 py-3 text-sm font-semibold text-gray-300 transition hover:border-[#D4AF62] hover:text-[#D4AF62]"
          >
            ← Précédent
          </button>

          <div v-else></div>

          <button
            v-if="step < 3"
            type="button"
            @click="nextStep"
            class="rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-7 py-3 text-sm font-bold text-black transition hover:brightness-110"
          >
            Continuer →
          </button>

          <button
            v-else
            type="button"
            @click="submitRegistration"
            :disabled="isSubmitting || accountCreated"
            class="rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-7 py-3 text-sm font-bold text-black transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-50"
          >
            {{
              isSubmitting
                ? 'Création du compte...'
                : accountCreated && emailSent
                  ? 'Compte créé — Vérifiez votre e-mail'
                  : accountCreated
                    ? 'Compte créé — E-mail non envoyé'
                    : 'Terminer l’inscription →'
            }}
          </button>

        </div>

      </div>

      <p class="mt-7 text-center text-sm text-gray-500">
        Vous avez déjà un compte ?
        <RouterLink to="/connexion" class="font-bold text-[#D4AF62] hover:text-white">
          Connectez-vous
        </RouterLink>
      </p>

      <p class="mt-5 text-center text-[10px] font-semibold uppercase tracking-wider text-[#D4AF62]/70">
        Mode test — Aucun argent réel — Crédits fictifs sans valeur monétaire
      </p>

    </div>
  </main>
</template>
