
<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import backgroundImage from '@/assets/images/casino-background.png'

const profile = ref({
  firstName: 'Joueur',
  lastName: 'Royal',
  username: 'royal_player',
  email: 'joueur@example.com',
  phone: '',
  country: 'Madagascar'
})

const message = ref('')

function saveProfile() {
  message.value = 'Votre profil a été mis à jour en mode démonstration.'
}
</script>

<template>
  <div
    class="relative min-h-screen bg-cover bg-center bg-fixed"
    :style="{ backgroundImage: `url(${backgroundImage})` }"
  >
    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-[#080706]/75"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-black/50 to-black/90"></div>

    <div class="relative z-10 min-h-screen px-4 py-8 text-white sm:px-8 lg:px-12">

      <div class="mx-auto max-w-7xl">

        <!-- HEADER -->
        <header class="mb-10 flex flex-wrap items-center justify-between gap-5">
          <div>
            <p class="text-xs font-bold uppercase tracking-[0.4em] text-[#D4AF62]">
              ♛ ROYAL CASINO
            </p>

            <h1 class="mt-3 font-title text-3xl font-bold sm:text-4xl">
              Mon profil
            </h1>

            <p class="mt-2 text-sm text-gray-400">
              Gérez vos informations personnelles et votre compte.
            </p>
          </div>

          <RouterLink
            to="/joueur/espace"
            class="rounded-xl border border-[#D4AF62]/40 bg-black/40 px-5 py-3 text-sm text-[#F2D99B] backdrop-blur-xl transition hover:bg-[#D4AF62] hover:text-black"
          >
            ← Retour au dashboard
          </RouterLink>
        </header>

        <!-- PROFILE GRID -->
        <div class="grid items-start gap-7 lg:grid-cols-[340px_minmax(0,1fr)]">

          <!-- LEFT PROFILE CARD -->
          <aside class="overflow-hidden rounded-3xl border border-[#D4AF62]/30 bg-black/55 shadow-2xl shadow-black/40 backdrop-blur-xl">

            <div class="relative h-36 overflow-hidden bg-gradient-to-br from-[#8A6425] via-[#30210D] to-black">
              <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(242,217,155,0.35),transparent_70%)]"></div>

              <span class="absolute right-6 top-3 text-6xl text-[#F2D99B]/30">
                ♛
              </span>

              <div class="absolute bottom-4 left-6">
                <p class="text-xs uppercase tracking-[0.3em] text-[#F2D99B]">
                  Royal member
                </p>
              </div>
            </div>

            <div class="px-6 pb-7">

              <!-- AVATAR -->
              <div class="-mt-16 flex justify-center">
                <div class="flex h-32 w-32 items-center justify-center rounded-full border-4 border-[#17130C] bg-gradient-to-br from-[#F2D99B] to-[#8A6425] shadow-[0_0_35px_rgba(212,175,98,0.3)]">
                  <div class="flex h-28 w-28 items-center justify-center rounded-full border border-[#F2D99B]/50 bg-[#17130C] text-6xl">
                    👑
                  </div>
                </div>
              </div>

              <!-- IDENTITY -->
              <div class="mt-5 text-center">
                <h2 class="font-title text-2xl font-bold">
                  {{ profile.firstName }} {{ profile.lastName }}
                </h2>

                <p class="mt-1 text-sm text-gray-400">
                  @{{ profile.username }}
                </p>

                <span class="mt-4 inline-flex rounded-full border border-[#D4AF62]/40 bg-[#D4AF62]/10 px-5 py-2 text-xs font-bold tracking-wider text-[#F2D99B]">
                  ♛ MEMBRE BRONZE
                </span>
              </div>

              <div class="my-7 border-t border-white/10"></div>

              <!-- STATISTICS -->
              <h3 class="mb-5 text-xs font-bold uppercase tracking-[0.2em] text-[#D4AF62]">
                Mes statistiques
              </h3>

              <div class="space-y-4">

                <div class="flex items-center justify-between rounded-xl border border-white/5 bg-white/5 p-4">
                  <div>
                    <p class="text-xs text-gray-400">Crédits virtuels</p>
                    <p class="mt-1 text-lg font-bold text-[#F2D99B]">10 000</p>
                  </div>
                  <span class="text-2xl">🪙</span>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-white/5 bg-white/5 p-4">
                  <div>
                    <p class="text-xs text-gray-400">Points fidélité</p>
                    <p class="mt-1 text-lg font-bold">250 XP</p>
                  </div>
                  <span class="text-2xl">⭐</span>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-white/5 bg-white/5 p-4">
                  <div>
                    <p class="text-xs text-gray-400">Bonus virtuels</p>
                    <p class="mt-1 text-lg font-bold text-[#F2D99B]">500</p>
                  </div>
                  <span class="text-2xl">🎁</span>
                </div>

              </div>

              <!-- DEMO NOTICE -->
              <div class="mt-6 rounded-xl border border-[#D4AF62]/20 bg-[#D4AF62]/10 p-4">
                <p class="text-xs font-bold tracking-wider text-[#F2D99B]">
                  MODE TEST ACTIVÉ
                </p>
                <p class="mt-2 text-xs leading-5 text-gray-400">
                  Tous les crédits et bonus affichés sont fictifs et sans valeur monétaire.
                </p>
              </div>

            </div>
          </aside>

          <!-- RIGHT CONTENT -->
          <main class="space-y-7">

            <!-- PERSONAL INFORMATION -->
            <section class="rounded-3xl border border-[#D4AF62]/25 bg-black/60 p-6 shadow-2xl shadow-black/30 backdrop-blur-xl sm:p-9">

              <div class="mb-8 flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#D4AF62]/30 bg-[#D4AF62]/10 text-2xl">
                  👤
                </div>

                <div>
                  <h2 class="font-title text-2xl font-bold">
                    Informations personnelles
                  </h2>
                  <p class="mt-1 text-sm text-gray-400">
                    Modifiez les informations de votre profil.
                  </p>
                </div>
              </div>

              <form @submit.prevent="saveProfile" class="space-y-6">

                <div class="grid gap-5 sm:grid-cols-2">

                  <div>
                    <label class="mb-2 block text-sm text-gray-300">Prénom</label>
                    <input
                      v-model="profile.firstName"
                      type="text"
                      required
                      class="w-full rounded-xl border border-white/10 bg-black/50 px-4 py-3.5 text-sm outline-none transition placeholder:text-gray-600 focus:border-[#D4AF62] focus:ring-1 focus:ring-[#D4AF62]"
                    />
                  </div>

                  <div>
                    <label class="mb-2 block text-sm text-gray-300">Nom</label>
                    <input
                      v-model="profile.lastName"
                      type="text"
                      required
                      class="w-full rounded-xl border border-white/10 bg-black/50 px-4 py-3.5 text-sm outline-none transition focus:border-[#D4AF62] focus:ring-1 focus:ring-[#D4AF62]"
                    />
                  </div>

                  <div>
                    <label class="mb-2 block text-sm text-gray-300">Nom d'utilisateur</label>
                    <input
                      v-model="profile.username"
                      type="text"
                      required
                      class="w-full rounded-xl border border-white/10 bg-black/50 px-4 py-3.5 text-sm outline-none transition focus:border-[#D4AF62] focus:ring-1 focus:ring-[#D4AF62]"
                    />
                  </div>

                  <div>
                    <label class="mb-2 block text-sm text-gray-300">Adresse e-mail</label>
                    <input
                      v-model="profile.email"
                      type="email"
                      required
                      class="w-full rounded-xl border border-white/10 bg-black/50 px-4 py-3.5 text-sm outline-none transition focus:border-[#D4AF62] focus:ring-1 focus:ring-[#D4AF62]"
                    />
                  </div>

                  <div>
                    <label class="mb-2 block text-sm text-gray-300">Téléphone</label>
                    <input
                      v-model="profile.phone"
                      type="tel"
                      placeholder="+261 ..."
                      class="w-full rounded-xl border border-white/10 bg-black/50 px-4 py-3.5 text-sm outline-none transition focus:border-[#D4AF62] focus:ring-1 focus:ring-[#D4AF62]"
                    />
                  </div>

                  <div>
                    <label class="mb-2 block text-sm text-gray-300">Pays</label>
                    <select
                      v-model="profile.country"
                      class="w-full rounded-xl border border-white/10 bg-[#15120D] px-4 py-3.5 text-sm outline-none transition focus:border-[#D4AF62] focus:ring-1 focus:ring-[#D4AF62]"
                    >
                      <option>Madagascar</option>
                      <option>France</option>
                      <option>Comores</option>
                      <option>Maurice</option>
                      <option>Autre</option>
                    </select>
                  </div>

                </div>

                <div
                  v-if="message"
                  class="rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-400"
                >
                  {{ message }}
                </div>

                <div class="flex justify-end border-t border-white/10 pt-6">
                  <button
                    type="submit"
                    class="rounded-xl bg-gradient-to-r from-[#B58A3A] to-[#F2D99B] px-7 py-3.5 text-sm font-bold text-black shadow-lg shadow-[#D4AF62]/10 transition hover:scale-[1.02] hover:brightness-110"
                  >
                    Enregistrer les modifications
                  </button>
                </div>

              </form>
            </section>

            <!-- ACCOUNT INFORMATION -->
            <section class="rounded-3xl border border-[#D4AF62]/25 bg-black/60 p-6 shadow-xl shadow-black/30 backdrop-blur-xl sm:p-9">

              <div class="mb-6 flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D4AF62]/10 text-xl">
                  🛡️
                </div>

                <div>
                  <h2 class="font-title text-xl font-bold">
                    Informations du compte
                  </h2>
                  <p class="mt-1 text-sm text-gray-400">
                    Les détails de votre inscription.
                  </p>
                </div>
              </div>

              <div class="grid gap-5 sm:grid-cols-2">

                <div class="rounded-xl border border-white/5 bg-white/5 p-5">
                  <p class="text-xs text-gray-400">Identifiant joueur</p>
                  <p class="mt-2 font-bold tracking-wider text-[#F2D99B]">
                    RC-000001
                  </p>
                </div>

                <div class="rounded-xl border border-white/5 bg-white/5 p-5">
                  <p class="text-xs text-gray-400">Date d'inscription</p>
                  <p class="mt-2 font-bold text-white">
                    Décembre 2026
                  </p>
                </div>

              </div>
            </section>

          </main>
        </div>

        <footer class="mt-10 border-t border-white/10 py-6 text-center text-xs tracking-wider text-gray-500">
          ROYAL CASINO · ESPACE JOUEUR · MODE DÉMONSTRATION
        </footer>

      </div>
    </div>
  </div>
</template>
