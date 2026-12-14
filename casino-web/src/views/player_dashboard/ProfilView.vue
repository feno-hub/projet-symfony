
<script setup>
import { ref, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'

const authStore = useAuthStore()

const user = computed(() => authStore.user || {})

const isEditing = ref(false)
const isSaving = ref(false)
const successMessage = ref('')
const errorMessage = ref('')
const avatarPreview = ref(null)

const profile = ref({
  firstName: user.value.firstName || '',
  lastName: user.value.lastName || '',
  username: user.value.username || '',
  email: user.value.email || '',
  phone: user.value.phone || '',
  birthDate: user.value.birthDate || '',
  country: user.value.country || 'Madagascar',
  city: user.value.city || '',
  bio: user.value.bio || '',
})

const initials = computed(() => {
  const first = profile.value.firstName?.charAt(0) || ''
  const last = profile.value.lastName?.charAt(0) || ''

  return (first + last).toUpperCase() || 'RC'
})

function startEditing() {
  successMessage.value = ''
  errorMessage.value = ''
  isEditing.value = true
}

function cancelEditing() {
  profile.value = {
    firstName: user.value.firstName || '',
    lastName: user.value.lastName || '',
    username: user.value.username || '',
    email: user.value.email || '',
    phone: user.value.phone || '',
    birthDate: user.value.birthDate || '',
    country: user.value.country || 'Madagascar',
    city: user.value.city || '',
    bio: user.value.bio || '',
  }

  avatarPreview.value = null
  isEditing.value = false
  errorMessage.value = ''
}

function handleAvatar(event) {
  const file = event.target.files?.[0]

  if (!file) return

  if (!file.type.startsWith('image/')) {
    errorMessage.value = 'Veuillez sélectionner une image valide.'
    return
  }

  if (file.size > 2 * 1024 * 1024) {
    errorMessage.value = 'L’image ne doit pas dépasser 2 Mo.'
    return
  }

  errorMessage.value = ''
  avatarPreview.value = URL.createObjectURL(file)
}

async function saveProfile() {
  errorMessage.value = ''
  successMessage.value = ''

  if (!profile.value.firstName.trim() ||
      !profile.value.lastName.trim() ||
      !profile.value.username.trim() ||
      !profile.value.email.trim()) {
    errorMessage.value = 'Veuillez remplir tous les champs obligatoires.'
    return
  }

  isSaving.value = true

  try {
    // Enregistrement local temporaire.
    // La connexion à l'API Symfony sera ajoutée ensuite.
    successMessage.value = 'Vos modifications sont prêtes. La sauvegarde serveur sera activée prochainement.'
    isEditing.value = false
  } catch (error) {
    console.error(error)
    errorMessage.value = 'Une erreur est survenue.'
  } finally {
    isSaving.value = false
  }
}
</script>

<template>
  <div class="min-h-screen bg-[#0B0B0D] text-white lg:ml-[250px]">
    <SidebarLeft />

    <main class="min-h-screen px-5 py-8 md:px-8">

      <!-- En-tête -->
      <header class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-center">
        <div>
          <p class="text-xs font-bold uppercase tracking-[0.35em] text-[#D6AD60]">
            Espace personnel
          </p>

          <h1 class="mt-3 text-3xl font-black md:text-4xl">
            Mon <span class="text-[#D6AD60]">profil</span>
          </h1>

          <p class="mt-3 text-sm text-gray-400">
            Gérez vos informations personnelles et votre identité Royal Casino.
          </p>
        </div>

        <button
          v-if="!isEditing"
          type="button"
          @click="startEditing"
          class="rounded-full bg-gradient-to-r from-[#F0D58D] to-[#B9893C] px-6 py-3 text-xs font-black text-black transition hover:brightness-110"
        >
          ✎ Modifier mon profil
        </button>
      </header>

      <!-- Messages -->
      <div
        v-if="successMessage"
        class="mb-6 rounded-xl border border-green-500/20 bg-green-500/10 p-4 text-sm text-green-300"
      >
        {{ successMessage }}
      </div>

      <div
        v-if="errorMessage"
        class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300"
      >
        {{ errorMessage }}
      </div>

      <div class="grid gap-6 xl:grid-cols-[320px_1fr]">

        <!-- Carte identité -->
        <section class="h-fit rounded-2xl border border-white/10 bg-[#151517] p-6">

          <div class="flex flex-col items-center text-center">

            <div class="relative">
              <div
                class="flex h-28 w-28 items-center justify-center overflow-hidden rounded-full border-2 border-[#D6AD60] bg-gradient-to-br from-[#382914] to-[#101012] text-3xl font-black text-[#E8C77E]"
              >
                <img
                  v-if="avatarPreview"
                  :src="avatarPreview"
                  alt="Avatar du joueur"
                  class="h-full w-full object-cover"
                />

                <span v-else>{{ initials }}</span>
              </div>

              <label
                v-if="isEditing"
                class="absolute bottom-0 right-0 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-2 border-[#151517] bg-[#D6AD60] text-black"
                title="Modifier l'avatar"
              >
                ✎
                <input
                  type="file"
                  accept="image/*"
                  class="hidden"
                  @change="handleAvatar"
                />
              </label>
            </div>

            <h2 class="mt-5 text-xl font-black">
              {{ profile.username || 'Joueur Royal' }}
            </h2>

            <p class="mt-1 text-xs text-gray-500">
              {{ profile.email }}
            </p>

            <span class="mt-4 rounded-full border border-[#D6AD60]/30 bg-[#D6AD60]/10 px-4 py-2 text-[10px] font-bold uppercase tracking-widest text-[#E8C77E]">
              Membre Royal
            </span>
          </div>

          <div class="my-7 border-t border-white/10"></div>

          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-xs text-gray-500">Statut du compte</span>
              <span class="text-xs font-bold text-green-400">Actif</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-xs text-gray-500">Niveau VIP</span>
              <span class="text-xs font-bold text-[#E8C77E]">Bronze</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-xs text-gray-500">Mode</span>
              <span class="text-xs font-bold text-[#E8C77E]">Démonstration</span>
            </div>
          </div>
        </section>

        <!-- Informations -->
        <section class="rounded-2xl border border-white/10 bg-[#151517] p-6 md:p-8">

          <div class="mb-8 flex items-center justify-between">
            <div>
              <h2 class="text-lg font-bold">Informations personnelles</h2>
              <p class="mt-1 text-xs text-gray-500">
                Vos informations de compte.
              </p>
            </div>

            <span class="text-xl">👤</span>
          </div>

          <form @submit.prevent="saveProfile">

            <div class="grid gap-5 md:grid-cols-2">

              <!-- Prénom -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Prénom *
                </label>
                <input
                  v-model="profile.firstName"
                  :disabled="!isEditing"
                  type="text"
                  placeholder="Votre prénom"
                  class="profile-input"
                />
              </div>

              <!-- Nom -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Nom *
                </label>
                <input
                  v-model="profile.lastName"
                  :disabled="!isEditing"
                  type="text"
                  placeholder="Votre nom"
                  class="profile-input"
                />
              </div>

              <!-- Pseudonyme -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Pseudonyme *
                </label>
                <input
                  v-model="profile.username"
                  :disabled="!isEditing"
                  type="text"
                  placeholder="Votre pseudonyme"
                  class="profile-input"
                />
              </div>

              <!-- Email -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Adresse e-mail *
                </label>
                <input
                  v-model="profile.email"
                  :disabled="!isEditing"
                  type="email"
                  placeholder="exemple@email.com"
                  class="profile-input"
                />
              </div>

              <!-- Téléphone -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Téléphone
                </label>
                <input
                  v-model="profile.phone"
                  :disabled="!isEditing"
                  type="tel"
                  placeholder="+261 ..."
                  class="profile-input"
                />
              </div>

              <!-- Date de naissance -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Date de naissance
                </label>
                <input
                  v-model="profile.birthDate"
                  :disabled="!isEditing"
                  type="date"
                  class="profile-input"
                />
              </div>

              <!-- Pays -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Pays
                </label>
                <select
                  v-model="profile.country"
                  :disabled="!isEditing"
                  class="profile-input"
                >
                  <option value="Madagascar">Madagascar</option>
                  <option value="France">France</option>
                  <option value="Belgique">Belgique</option>
                  <option value="Suisse">Suisse</option>
                  <option value="Canada">Canada</option>
                  <option value="Autre">Autre</option>
                </select>
              </div>

              <!-- Ville -->
              <div>
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  Ville
                </label>
                <input
                  v-model="profile.city"
                  :disabled="!isEditing"
                  type="text"
                  placeholder="Votre ville"
                  class="profile-input"
                />
              </div>

              <!-- Bio -->
              <div class="md:col-span-2">
                <label class="mb-2 block text-xs font-semibold text-gray-400">
                  À propos de moi
                </label>
                <textarea
                  v-model="profile.bio"
                  :disabled="!isEditing"
                  rows="4"
                  maxlength="300"
                  placeholder="Présentez-vous en quelques mots..."
                  class="profile-input resize-none"
                ></textarea>
                <p class="mt-1 text-right text-[10px] text-gray-600">
                  {{ profile.bio.length }}/300 caractères
                </p>
              </div>

            </div>

            <!-- Actions -->
            <div
              v-if="isEditing"
              class="mt-8 flex flex-col-reverse gap-3 border-t border-white/10 pt-6 sm:flex-row sm:justify-end"
            >
              <button
                type="button"
                @click="cancelEditing"
                class="rounded-full border border-white/10 px-6 py-3 text-xs font-bold text-gray-400 transition hover:border-white/30 hover:text-white"
              >
                Annuler
              </button>

              <button
                type="submit"
                :disabled="isSaving"
                class="rounded-full bg-gradient-to-r from-[#F0D58D] to-[#B9893C] px-6 py-3 text-xs font-black text-black transition hover:brightness-110 disabled:opacity-50"
              >
                {{ isSaving ? 'Enregistrement...' : 'Enregistrer les modifications' }}
              </button>
            </div>

          </form>
        </section>
      </div>

      <!-- Note -->
      <div class="mt-8 rounded-2xl border border-[#D6AD60]/20 bg-[#D6AD60]/5 p-5">
        <div class="flex items-start gap-3">
          <span class="text-xl">🔒</span>
          <div>
            <h3 class="text-sm font-bold text-[#E8C77E]">
              Protection de vos informations
            </h3>
            <p class="mt-2 text-xs leading-6 text-gray-400">
              Vos informations personnelles sont destinées à la gestion de votre
              compte Royal Casino. La sauvegarde définitive et la sécurisation
              des données seront assurées par le serveur Symfony.
            </p>
          </div>
        </div>
      </div>

      <p class="mt-10 text-center text-[10px] uppercase tracking-widest text-gray-600">
        ROYAL CASINO · Mode démonstration · Aucun argent réel
      </p>

    </main>
  </div>
</template>

<style scoped>
.profile-input {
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

.profile-input:focus {
  border-color: #D6AD60;
}

.profile-input:disabled {
  cursor: not-allowed;
  opacity: 0.65;
}

.profile-input::placeholder {
  color: #666;
}

.profile-input option {
  background: #151517;
  color: white;
}
</style>
