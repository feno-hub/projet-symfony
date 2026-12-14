
<script setup>
import Footer from '@/components/layouts/Footer.vue'
import Navbar from '@/components/layouts/Navbar.vue'
import { computed } from 'vue'
import { useRoute, RouterLink } from 'vue-router'

const route = useRoute()

const games = {
  1: {
    name: 'Machine à sous classique',
    category: 'Machines à sous',
    icon: '🎰',
    description: 'Retrouvez l’ambiance des machines de casino traditionnelles avec trois rouleaux et des symboles classiques.',
    format: '3 rouleaux × 3 rangées',
    rtp: '96 %',
    volatility: 'Faible à moyenne',
    rules: [
      'La machine comporte trois rouleaux et trois rangées.',
      'Le joueur choisit entre 1 et 5 lignes de paiement.',
      'Les combinaisons gagnantes sont déterminées par les symboles obtenus.',
      'Les symboles comprennent cerise, citron, orange, prune, cloche, BAR et 7 rouge.'
    ],
    color: 'from-amber-900 via-yellow-700 to-black'
  },
  2: {
    name: 'Roulette européenne',
    category: 'Roulette',
    icon: '🎡',
    description: 'Une roulette classique composée de 37 cases, numérotées de 0 à 36.',
    format: '37 cases : 0 à 36',
    rtp: '97,30 %',
    volatility: 'Faible à élevée selon les mises',
    rules: [
      'Choisissez un ou plusieurs numéros ou types de mises.',
      'Placez vos jetons sur le tapis de roulette.',
      'Le cylindre tourne et la bille détermine le numéro gagnant.',
      'Les paiements dépendent du type de mise choisi.'
    ],
    color: 'from-red-950 via-red-800 to-black'
  },
  3: {
    name: 'Blackjack classique',
    category: 'Blackjack',
    icon: '🃏',
    description: 'Le but est de battre le croupier en obtenant une main qui se rapproche de 21 sans dépasser ce total.',
    format: '6 jeux de 52 cartes',
    rtp: 'Environ 99,5 %',
    volatility: 'Faible',
    rules: [
      'L’As vaut 1 ou 11, les figures valent 10.',
      'Le joueur peut tirer une carte ou rester.',
      'Il peut également doubler ou séparer une paire selon les règles.',
      'Le croupier tire jusqu’à 16 et reste sur tous les 17.'
    ],
    color: 'from-emerald-950 via-green-800 to-black'
  },
  4: {
    name: 'Baccarat Punto Banco',
    category: 'Baccarat',
    icon: '♦️',
    description: 'Un jeu de cartes où le but est de miser sur la main qui sera la plus proche de 9.',
    format: '8 jeux de 52 cartes',
    rtp: null,
    volatility: null,
    rules: [
      'Choisissez la main Joueur, Banquier ou Égalité.',
      'Les cartes sont distribuées automatiquement.',
      'Les règles de tirage déterminent si une troisième carte est nécessaire.',
      'Le résultat dépend de la main qui se rapproche le plus de 9.'
    ],
    payouts: [
      'Joueur : RTP 98,76 %',
      'Banquier : RTP 98,94 %',
      'Égalité : RTP 85,64 %'
    ],
    color: 'from-blue-950 via-blue-800 to-black'
  }
}

const game = computed(() => games[route.params.id] ?? null)
</script>

<template>
  <Navbar />
  <main class="min-h-screen bg-[#080706] px-4 pb-20 pt-36 text-white sm:px-6">

    <div class="mx-auto max-w-[1200px]">

      <RouterLink
        to="/casino"
        class="inline-flex items-center gap-2 text-sm text-[#D4AF62] transition hover:text-white"
      >
        ← Retour au casino
      </RouterLink>

      <div v-if="game" class="mt-8">

        <!-- Présentation -->
        <div
          class="relative overflow-hidden rounded-3xl border border-[#D4AF62]/20 bg-gradient-to-br p-6 sm:p-10 lg:p-14"
          :class="game.color"
        >
          <div class="absolute inset-0 bg-black/30"></div>

          <div class="relative z-10 grid items-center gap-8 lg:grid-cols-2">

            <div>
              <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#F2D99B]">
                {{ game.category }}
              </p>

              <h1 class="mt-4 text-4xl font-black sm:text-5xl lg:text-6xl">
                {{ game.name }}
              </h1>

              <p class="mt-5 max-w-xl text-sm leading-7 text-gray-300 sm:text-base">
                {{ game.description }}
              </p>

              <div class="mt-8 flex flex-wrap gap-3">

                <RouterLink
                  :to="{
                    name: 'login',
                    query: { redirect: route.fullPath }
                  }"
                  class="rounded-lg bg-gradient-to-r from-[#D4AF62] to-[#F2D99B] px-7 py-4 text-sm font-bold text-black transition hover:brightness-110"
                >
                  Se connecter pour jouer →
                </RouterLink>


                <span class="rounded-lg border border-[#D4AF62]/40 bg-black/30 px-5 py-4 text-xs font-semibold text-[#F2D99B]">
                  MODE TEST
                </span>
              </div>
            </div>

            <div class="flex items-center justify-center">
              <div class="flex h-56 w-56 items-center justify-center rounded-full border-2 border-[#D4AF62]/50 bg-black/30 text-8xl shadow-[0_0_70px_rgba(212,175,98,0.2)] sm:h-72 sm:w-72 sm:text-9xl">
                {{ game.icon }}
              </div>
            </div>

          </div>
        </div>

        <!-- Informations -->
        <section class="mt-10">
          <h2 class="text-2xl font-bold">
            Informations du jeu
          </h2>

          <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl border border-white/10 bg-[#151518] p-5">
              <p class="text-xs text-gray-500">Format</p>
              <p class="mt-2 text-lg font-bold text-[#D4AF62]">
                {{ game.format }}
              </p>
            </div>

            <div v-if="game.rtp" class="rounded-xl border border-white/10 bg-[#151518] p-5">
              <p class="text-xs text-gray-500">RTP théorique</p>
              <p class="mt-2 text-lg font-bold text-[#D4AF62]">
                {{ game.rtp }}
              </p>
            </div>

            <div v-if="game.volatility" class="rounded-xl border border-white/10 bg-[#151518] p-5">
              <p class="text-xs text-gray-500">Volatilité</p>
              <p class="mt-2 text-lg font-bold text-[#D4AF62]">
                {{ game.volatility }}
              </p>
            </div>

          </div>

          <div v-if="game.payouts" class="mt-5 rounded-xl border border-white/10 bg-[#151518] p-5">
            <h3 class="font-bold text-[#D4AF62]">RTP selon le type de mise</h3>
            <ul class="mt-3 space-y-2 text-sm text-gray-300">
              <li v-for="payout in game.payouts" :key="payout">
                {{ payout }}
              </li>
            </ul>
          </div>
        </section>

        <!-- Règles -->
        <section class="mt-10">
          <h2 class="text-2xl font-bold">
            Comment jouer ?
          </h2>

          <div class="mt-5 rounded-xl border border-white/10 bg-[#151518] p-6">
            <ol class="space-y-4">
              <li
                v-for="(rule, index) in game.rules"
                :key="index"
                class="flex items-start gap-4 text-sm leading-6 text-gray-300"
              >
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#D4AF62]/40 bg-[#D4AF62]/10 font-bold text-[#D4AF62]">
                  {{ index + 1 }}
                </span>
                <span class="pt-1">{{ rule }}</span>
              </li>
            </ol>
          </div>
        </section>

        <!-- Mode test -->
        <div class="mt-10 rounded-xl border border-[#D4AF62]/20 bg-[#D4AF62]/5 p-5 text-center">
          <p class="text-sm font-bold text-[#F2D99B]">
            ROYAL CASINO — MODE TEST
          </p>
          <p class="mt-2 text-xs leading-6 text-gray-400">
            Les crédits et résultats de jeu sont fictifs et sans valeur monétaire.
            Les parties ne sont pas encore activées.
          </p>
        </div>

      </div>

      <div v-else class="py-24 text-center">
        <h1 class="text-3xl font-bold">Jeu introuvable</h1>
        <p class="mt-3 text-gray-400">
          Cette fiche de jeu n'est pas encore disponible.
        </p>
        <RouterLink
          to="/casino"
          class="mt-6 inline-block rounded-lg bg-[#D4AF62] px-6 py-3 font-bold text-black"
        >
          Retour au casino
        </RouterLink>
      </div>

    </div>
  </main>

  <Footer />
</template>
