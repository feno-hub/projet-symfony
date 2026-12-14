
<script setup>
import Footer from '@/components/layouts/Footer.vue'
import Navbar from '@/components/layouts/Navbar.vue'
import { computed, ref } from 'vue'

const activeFilter = ref('Tous')

const jackpots = ref([
  {
    id: 1,
    name: 'MINI JACKPOT',
    amount: 1250,
    seed: 1000,
    cap: 2500,
    contribution: 1,
    type: 'Local',
    game: 'Royal Slots',
    games: ['Royal Slots'],
    color: 'from-cyan-500 to-blue-400',
    text: 'text-cyan-400',
    border: 'border-cyan-500/30',
    icon: '🎰',
    featured: false,
  },
  {
    id: 2,
    name: 'MINOR JACKPOT',
    amount: 8500,
    seed: 5000,
    cap: 15000,
    contribution: 1,
    type: 'Réseau',
    game: 'Plusieurs jeux',
    games: ['Royal Slots', 'Golden Fortune'],
    color: 'from-emerald-500 to-green-300',
    text: 'text-emerald-400',
    border: 'border-emerald-500/30',
    icon: '💰',
    featured: false,
  },
  {
    id: 3,
    name: 'MAJOR JACKPOT',
    amount: 42500,
    seed: 25000,
    cap: 75000,
    contribution: 1,
    type: 'Réseau',
    game: 'Plusieurs jeux',
    games: ['Royal Slots', 'Golden Fortune', 'Mega Jackpot'],
    color: 'from-yellow-600 to-yellow-300',
    text: 'text-yellow-400',
    border: 'border-yellow-500/30',
    icon: '👑',
    featured: true,
  },
  {
    id: 4,
    name: 'GRAND JACKPOT',
    amount: 185000,
    seed: 100000,
    cap: 300000,
    contribution: 1,
    type: 'Réseau',
    game: 'Tous les jeux éligibles',
    games: ['Royal Slots', 'Golden Fortune', 'Mega Jackpot'],
    color: 'from-purple-500 to-fuchsia-300',
    text: 'text-purple-400',
    border: 'border-purple-500/30',
    icon: '💎',
    featured: false,
  },
])

const winners = ref([
  {
    pseudo: 'RoyalPlayer01',
    jackpot: 'MINI JACKPOT',
    amount: 1180,
    game: 'Royal Slots',
    date: '12/12/2026',
    icon: '🥉',
  },
  {
    pseudo: 'GoldenStar',
    jackpot: 'MINOR JACKPOT',
    amount: 7200,
    game: 'Golden Fortune',
    date: '10/12/2026',
    icon: '🥈',
  },
  {
    pseudo: 'LuckyKing',
    jackpot: 'MAJOR JACKPOT',
    amount: 38500,
    game: 'Mega Jackpot',
    date: '08/12/2026',
    icon: '🥇',
  },
])

const filters = ['Tous', 'Local', 'Réseau']

const filteredJackpots = computed(() => {
  if (activeFilter.value === 'Tous') {
    return jackpots.value
  }

  return jackpots.value.filter(
    jackpot => jackpot.type === activeFilter.value
  )
})

const totalJackpots = computed(() =>
  jackpots.value.reduce((total, jackpot) => total + jackpot.amount, 0)
)

const formatCredits = value =>
  new Intl.NumberFormat('fr-FR').format(value)

const progress = jackpot => {
  const range = jackpot.cap - jackpot.seed

  if (range <= 0) return 100

  return Math.min(
    100,
    Math.max(
      0,
      ((jackpot.amount - jackpot.seed) / range) * 100
    )
  )
}
</script>

<template>

  <Navbar />

  <main class="min-h-screen bg-[#080808] text-white pt-20 sm:pt-24">

    <!-- HERO -->
    <section class="relative overflow-hidden border-b border-yellow-500/10">
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(201,151,55,0.18),_transparent_65%)]"></div>

      <div class="relative mx-auto max-w-7xl px-5 py-20 text-center md:px-10">

        <span class="inline-flex items-center gap-2 rounded-full border border-yellow-500/30 bg-yellow-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-yellow-400">
          <span>♛</span>
          Les jackpots Royal Casino
        </span>

        <h1 class="mt-7 text-4xl font-black uppercase md:text-6xl">
          JACKPOTS <span class="text-yellow-400">PROGRESSIFS</span>
        </h1>

        <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-gray-400 md:text-base">
          Découvrez quatre niveaux de jackpots virtuels.
          Chaque niveau possède son propre montant de départ
          et son plafond configurable.
        </p>

        <div class="mt-9 inline-flex flex-col items-center rounded-2xl border border-yellow-500/20 bg-black/40 px-10 py-6">
          <span class="text-xs font-bold uppercase tracking-widest text-gray-500">
            Total des jackpots affichés
          </span>

          <span class="mt-3 text-4xl font-black text-yellow-400 md:text-5xl">
            {{ formatCredits(totalJackpots) }}
          </span>

          <span class="mt-2 text-xs text-gray-500">
            Crédits virtuels de démonstration
          </span>
        </div>
      </div>
    </section>

    <!-- JACKPOT LEVELS -->
    <section class="mx-auto max-w-7xl px-5 py-16 md:px-10">

      <div class="mb-9 flex flex-wrap items-end justify-between gap-5">
        <div>
          <p class="text-xs font-bold uppercase tracking-[0.25em] text-yellow-500">
            Les quatre niveaux
          </p>

          <h2 class="mt-3 text-3xl font-black">
            Choisissez votre jackpot
          </h2>

          <p class="mt-3 text-sm text-gray-500">
            Montants fictifs affichés à titre de démonstration.
          </p>
        </div>

        <div class="flex flex-wrap gap-2">
          <button
            v-for="filter in filters"
            :key="filter"
            @click="activeFilter = filter"
            class="rounded-lg border px-4 py-2 text-xs font-bold transition"
            :class="activeFilter === filter
              ? 'border-yellow-500 bg-yellow-500 text-black'
              : 'border-white/10 bg-[#151515] text-gray-400 hover:border-yellow-500/40'"
          >
            {{ filter }}
          </button>
        </div>
      </div>

      <div class="grid gap-6 md:grid-cols-2">

        <article
          v-for="jackpot in filteredJackpots"
          :key="jackpot.id"
          class="relative overflow-hidden rounded-2xl border bg-[#111] p-7 transition duration-300 hover:-translate-y-1"
          :class="jackpot.border"
        >

          <div
            class="absolute -right-16 -top-16 h-48 w-48 rounded-full opacity-10 blur-3xl"
            :class="`bg-gradient-to-br ${jackpot.color}`"
          ></div>

          <div class="relative">

            <div class="flex items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em]"
                      :class="jackpot.text">
                  {{ jackpot.name }}
                </span>

                <div class="mt-2 flex items-center gap-2">
                  <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold text-gray-400">
                    {{ jackpot.type }}
                  </span>

                  <span
                    v-if="jackpot.featured"
                    class="rounded-full bg-yellow-500/15 px-3 py-1 text-[10px] font-bold text-yellow-400"
                  >
                    JACKPOT VEDETTE
                  </span>
                </div>
              </div>

              <div class="text-5xl">
                {{ jackpot.icon }}
              </div>
            </div>

            <div class="mt-9">
              <p class="text-xs uppercase tracking-widest text-gray-500">
                Montant actuel
              </p>

              <div class="mt-2 text-4xl font-black md:text-5xl"
                   :class="jackpot.text">
                {{ formatCredits(jackpot.amount) }}
              </div>

              <p class="mt-2 text-xs text-gray-500">
                Crédits virtuels
              </p>
            </div>

            <div class="mt-8">
              <div class="mb-3 flex justify-between text-xs">
                <span class="text-gray-500">Progression vers le plafond</span>
                <span class="font-bold" :class="jackpot.text">
                  {{ progress(jackpot).toFixed(1) }} %
                </span>
              </div>

              <div class="h-2 overflow-hidden rounded-full bg-white/10">
                <div
                  class="h-full rounded-full bg-gradient-to-r transition-all"
                  :class="jackpot.color"
                  :style="{ width: `${progress(jackpot)}%` }"
                ></div>
              </div>

              <div class="mt-3 flex justify-between text-[11px] text-gray-500">
                <span>Départ : {{ formatCredits(jackpot.seed) }}</span>
                <span>Plafond : {{ formatCredits(jackpot.cap) }}</span>
              </div>
            </div>

            <div class="mt-7 space-y-3 border-t border-white/10 pt-6">
              <div class="flex justify-between gap-3 text-sm">
                <span class="text-gray-500">Type de jackpot</span>
                <span class="font-semibold">{{ jackpot.type }}</span>
              </div>

              <div class="flex justify-between gap-3 text-sm">
                <span class="text-gray-500">Jeux associés</span>
                <span class="text-right font-semibold">{{ jackpot.game }}</span>
              </div>

              <div class="flex justify-between gap-3 text-sm">
                <span class="text-gray-500">Contribution de démonstration</span>
                <span class="font-semibold text-yellow-400">
                  {{ jackpot.contribution }} %
                </span>
              </div>
            </div>

            <div class="mt-7 rounded-xl border border-white/10 bg-black/30 p-4">
              <p class="text-xs font-bold uppercase tracking-widest text-gray-400">
                Jeux éligibles
              </p>

              <div class="mt-3 flex flex-wrap gap-2">
                <span
                  v-for="game in jackpot.games"
                  :key="game"
                  class="rounded-lg bg-white/5 px-3 py-2 text-xs text-gray-300"
                >
                  {{ game }}
                </span>
              </div>
            </div>

          </div>
        </article>

      </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="border-y border-white/5 bg-[#0d0d0d]">
      <div class="mx-auto max-w-7xl px-5 py-16 md:px-10">

        <div class="mb-10 text-center">
          <p class="text-xs font-bold uppercase tracking-[0.25em] text-yellow-500">
            Fonctionnement
          </p>

          <h2 class="mt-3 text-3xl font-black">
            Comment fonctionnent les jackpots ?
          </h2>

          <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-gray-500">
            Le montant d'un jackpot progressif évolue grâce aux
            contributions des jeux éligibles, selon les paramètres
            définis par l'administration.
          </p>
        </div>

        <div class="grid gap-5 md:grid-cols-3">

          <div class="rounded-2xl border border-white/10 bg-[#151515] p-7">
            <div class="text-3xl">🎮</div>

            <h3 class="mt-5 font-bold">1. Jeux éligibles</h3>

            <p class="mt-3 text-sm leading-7 text-gray-500">
              Chaque jackpot peut être associé à un seul jeu
              ou à plusieurs jeux du réseau.
            </p>
          </div>

          <div class="rounded-2xl border border-white/10 bg-[#151515] p-7">
            <div class="text-3xl">📈</div>

            <h3 class="mt-5 font-bold">2. Contribution virtuelle</h3>

            <p class="mt-3 text-sm leading-7 text-gray-500">
              Une contribution configurable, par exemple 1 %,
              est calculée sur les mises virtuelles éligibles.
            </p>
          </div>

          <div class="rounded-2xl border border-white/10 bg-[#151515] p-7">
            <div class="text-3xl">🏆</div>

            <h3 class="mt-5 font-bold">3. Attribution du jackpot</h3>

            <p class="mt-3 text-sm leading-7 text-gray-500">
              Lorsqu'un jackpot est attribué, le serveur doit
              garantir un seul versement et enregistrer le résultat.
            </p>
          </div>

        </div>
      </div>
    </section>

    <!-- WINNERS HISTORY -->
    <section class="mx-auto max-w-7xl px-5 py-16 md:px-10">

      <div class="mb-9">
        <p class="text-xs font-bold uppercase tracking-[0.25em] text-yellow-500">
          Historique
        </p>

        <h2 class="mt-3 text-3xl font-black">
          Derniers gagnants
        </h2>

        <p class="mt-3 text-sm text-gray-500">
          Exemples fictifs de résultats. Aucun gagnant réel n'est présenté.
        </p>
      </div>

      <div class="overflow-x-auto rounded-2xl border border-white/10 bg-[#111]">
        <table class="w-full min-w-[650px] text-left">
          <thead class="border-b border-white/10 bg-white/[0.03]">
            <tr class="text-xs uppercase tracking-wider text-gray-500">
              <th class="px-6 py-5">Joueur</th>
              <th class="px-6 py-5">Jackpot</th>
              <th class="px-6 py-5">Jeu</th>
              <th class="px-6 py-5">Récompense virtuelle</th>
              <th class="px-6 py-5">Date</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="winner in winners"
              :key="winner.pseudo"
              class="border-b border-white/5 transition hover:bg-white/[0.03]"
            >
              <td class="px-6 py-5">
                <div class="flex items-center gap-3">
                  <span class="text-xl">{{ winner.icon }}</span>
                  <span class="text-sm font-bold">{{ winner.pseudo }}</span>
                </div>
              </td>

              <td class="px-6 py-5 text-xs text-gray-400">
                {{ winner.jackpot }}
              </td>

              <td class="px-6 py-5 text-sm text-gray-400">
                {{ winner.game }}
              </td>

              <td class="px-6 py-5 text-sm font-bold text-yellow-400">
                {{ formatCredits(winner.amount) }} crédits
              </td>

              <td class="px-6 py-5 text-xs text-gray-500">
                {{ winner.date }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- DISCLAIMER -->
    <section class="mx-auto max-w-7xl px-5 pb-16 md:px-10">
      <div class="rounded-xl border border-yellow-500/20 bg-yellow-500/5 p-6 text-center">
        <p class="text-sm font-bold text-yellow-400">
          Mode démonstration uniquement
        </p>

        <p class="mx-auto mt-3 max-w-3xl text-xs leading-6 text-gray-400">
          Les jackpots, les mises, les contributions et les récompenses
          affichés sont fictifs. Ils ne possèdent aucune valeur monétaire.
          Aucun dépôt, retrait ou versement d'argent réel n'est proposé.
          Les données de cette page sont des exemples et ne sont pas
          encore synchronisées avec le serveur.
        </p>
      </div>
    </section>

  </main>

  <Footer />

</template>
