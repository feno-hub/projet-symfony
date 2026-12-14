
<script setup>
import Footer from '@/components/layouts/Footer.vue'
import Navbar from '@/components/layouts/Navbar.vue'
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'

const playerPoints = ref(0)

const vipLevels = [
  {
    name: 'Bronze',
    points: 0,
    cashback: 0,
    color: 'from-amber-800 to-amber-500',
    border: 'border-amber-700/40',
    text: 'text-amber-500',
    icon: '🥉',
    benefits: [
      'Accès aux jeux du casino',
      'Missions quotidiennes',
      'Participation aux événements publics',
    ],
  },
  {
    name: 'Silver',
    points: 1000,
    cashback: 5,
    color: 'from-slate-400 to-slate-200',
    border: 'border-slate-400/40',
    text: 'text-slate-300',
    icon: '🥈',
    benefits: [
      'Cashback virtuel de 5 %',
      'Bonus anniversaire',
      'Avantages Bronze',
    ],
  },
  {
    name: 'Gold',
    points: 5000,
    cashback: 8,
    color: 'from-yellow-600 to-yellow-300',
    border: 'border-yellow-500/40',
    text: 'text-yellow-400',
    icon: '🥇',
    benefits: [
      'Cashback virtuel de 8 %',
      'Tours gratuits hebdomadaires',
      'Avantages Silver',
    ],
  },
  {
    name: 'Platinum',
    points: 20000,
    cashback: 12,
    color: 'from-cyan-500 to-slate-200',
    border: 'border-cyan-400/40',
    text: 'text-cyan-300',
    icon: '💎',
    benefits: [
      'Cashback virtuel de 12 %',
      'Bonus exclusifs',
      'Accompagnement VIP',
      'Avantages Gold',
    ],
  },
  {
    name: 'Diamond',
    points: 100000,
    cashback: 15,
    color: 'from-violet-500 to-fuchsia-300',
    border: 'border-violet-400/40',
    text: 'text-violet-300',
    icon: '👑',
    benefits: [
      'Cashback virtuel de 15 %',
      'Accès aux tables VIP',
      'Limites virtuelles supérieures',
      'Invitations aux tournois privés',
      'Tous les avantages précédents',
    ],
  },
]

const currentLevel = computed(() => {
  return [...vipLevels]
    .reverse()
    .find(level => playerPoints.value >= level.points)
})

const nextLevel = computed(() => {
  return vipLevels.find(
    level => level.points > playerPoints.value
  ) || null
})

const progress = computed(() => {
  if (!nextLevel.value) return 100

  const previousPoints = currentLevel.value.points
  const nextPoints = nextLevel.value.points

  return Math.min(
    100,
    Math.max(
      0,
      ((playerPoints.value - previousPoints) /
        (nextPoints - previousPoints)) * 100
    )
  )
})

const pointsRemaining = computed(() => {
  if (!nextLevel.value) return 0

  return nextLevel.value.points - playerPoints.value
})

const formatPoints = value =>
  new Intl.NumberFormat('fr-FR').format(value)
</script>

<template>
  
  <Navbar />

  <main class="min-h-screen bg-[#080808] text-white pt-20 sm:pt-24">

    <!-- HERO -->
    <section class="relative overflow-hidden border-b border-yellow-500/10">
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(201,151,55,0.16),_transparent_65%)]"></div>

      <div class="relative mx-auto max-w-7xl px-5 py-20 text-center md:px-10">
        <span class="inline-flex items-center gap-2 rounded-full border border-yellow-500/30 bg-yellow-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-yellow-400">
          <span>♛</span>
          Programme de fidélité
        </span>

        <h1 class="mt-7 text-4xl font-black uppercase tracking-wide md:text-6xl">
          Royal <span class="text-yellow-400">VIP</span>
        </h1>

        <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-gray-400 md:text-base">
          Progressez parmi cinq niveaux prestigieux et profitez
          de récompenses virtuelles exclusives.
        </p>

        <div class="mt-9 flex flex-wrap justify-center gap-4">
          <a href="#niveaux"
             class="rounded-lg bg-yellow-500 px-7 py-3 font-bold text-black transition hover:bg-yellow-400">
            Découvrir les niveaux
          </a>

          <RouterLink to="/joueur/espace"
            class="rounded-lg border border-white/15 px-7 py-3 font-semibold text-white transition hover:border-yellow-500/50">
            Mon espace joueur
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- CURRENT STATUS -->
    <section class="mx-auto max-w-7xl px-5 py-12 md:px-10">
      <div class="grid gap-6 lg:grid-cols-3">

        <div class="rounded-2xl border border-yellow-500/20 bg-gradient-to-br from-[#211b10] to-[#111] p-7 lg:col-span-2">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
              <p class="text-xs font-bold uppercase tracking-widest text-gray-400">
                Votre niveau actuel
              </p>

              <h2 class="mt-3 text-3xl font-black text-yellow-400">
                {{ currentLevel.name }}
              </h2>
            </div>

            <div class="text-5xl">
              {{ currentLevel.icon }}
            </div>
          </div>

          <div class="mt-8 flex items-center justify-between text-sm">
            <span class="text-gray-400">Progression VIP</span>
            <span class="font-bold text-yellow-400">
              {{ formatPoints(playerPoints) }} points
            </span>
          </div>

          <div class="mt-3 h-3 overflow-hidden rounded-full bg-white/10">
            <div
              class="h-full rounded-full bg-gradient-to-r from-yellow-700 to-yellow-300 transition-all duration-500"
              :style="{ width: `${progress}%` }"
            ></div>
          </div>

          <div class="mt-4 flex flex-wrap justify-between gap-2 text-xs text-gray-400">
            <span>
              {{ currentLevel.name }}
            </span>

            <span v-if="nextLevel">
              Encore {{ formatPoints(pointsRemaining) }} points pour {{ nextLevel.name }}
            </span>

            <span v-else>
              Niveau VIP maximum atteint !
            </span>
          </div>
        </div>

        <div class="flex flex-col justify-center rounded-2xl border border-white/10 bg-[#111] p-7">
          <p class="text-xs font-bold uppercase tracking-widest text-gray-500">
            Votre cashback virtuel
          </p>

          <div class="mt-3 text-5xl font-black text-yellow-400">
            {{ currentLevel.cashback }}%
          </div>

          <p class="mt-3 text-sm leading-6 text-gray-400">
            Taux associé à votre niveau VIP actuel.
            Les récompenses restent exclusivement virtuelles.
          </p>
        </div>
      </div>
    </section>

    <!-- VIP LEVELS -->
    <section id="niveaux" class="mx-auto max-w-7xl px-5 py-12 md:px-10">
      <div class="mb-10 text-center">
        <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-500">
          Les privilèges Royal Casino
        </p>

        <h2 class="mt-3 text-3xl font-black md:text-4xl">
          Découvrez les niveaux VIP
        </h2>

        <p class="mt-4 text-sm text-gray-400">
          Chaque niveau débloque de nouveaux avantages.
        </p>
      </div>

      <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-5">
        <article
          v-for="(level, index) in vipLevels"
          :key="level.name"
          class="relative flex flex-col overflow-hidden rounded-2xl border bg-[#111] p-6 transition duration-300 hover:-translate-y-2 hover:border-yellow-500/40"
          :class="level.border"
        >
          <div
            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r"
            :class="level.color"
          ></div>

          <div class="text-center">
            <div class="text-5xl">{{ level.icon }}</div>

            <h3 class="mt-4 text-xl font-black uppercase"
                :class="level.text">
              {{ level.name }}
            </h3>

            <p class="mt-2 text-xs text-gray-500">
              {{ formatPoints(level.points) }} points requis
            </p>
          </div>

          <div class="my-6 border-t border-white/10"></div>

          <div class="text-center">
            <p class="text-3xl font-black text-white">
              {{ level.cashback }}%
            </p>
            <p class="mt-1 text-xs text-gray-500">
              Cashback virtuel
            </p>
          </div>

          <ul class="mt-6 flex-1 space-y-3">
            <li
              v-for="benefit in level.benefits"
              :key="benefit"
              class="flex items-start gap-2 text-xs leading-5 text-gray-300"
            >
              <span class="text-yellow-500">✦</span>
              <span>{{ benefit }}</span>
            </li>
          </ul>

          <div
            v-if="currentLevel.name === level.name"
            class="mt-6 rounded-lg border border-yellow-500/30 bg-yellow-500/10 py-2 text-center text-xs font-bold text-yellow-400"
          >
            Votre niveau actuel
          </div>

          <div
            v-else-if="playerPoints >= level.points"
            class="mt-6 rounded-lg bg-white/5 py-2 text-center text-xs text-gray-400"
          >
            Niveau débloqué
          </div>

          <div
            v-else
            class="mt-6 rounded-lg bg-white/5 py-2 text-center text-xs text-gray-500"
          >
            {{ formatPoints(level.points - playerPoints) }} points restants
          </div>
        </article>
      </div>
    </section>

    <!-- POINTS SYSTEM -->
    <section class="border-y border-white/5 bg-[#0d0d0d]">
      <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 md:grid-cols-2 md:px-10">

        <div>
          <p class="text-xs font-bold uppercase tracking-[0.25em] text-yellow-500">
            Fidélité
          </p>

          <h2 class="mt-3 text-3xl font-black">
            Comment gagner des points ?
          </h2>

          <p class="mt-5 text-sm leading-7 text-gray-400">
            Les points VIP sont attribués en fonction de l'activité
            de jeu virtuelle et de la contribution de chaque catégorie
            de jeux.
          </p>

          <div class="mt-7 rounded-xl border border-yellow-500/20 bg-yellow-500/5 p-5">
            <p class="text-sm font-bold text-yellow-400">
              Exemple de calcul
            </p>

            <p class="mt-2 text-sm leading-6 text-gray-300">
              Le barème de référence est de 1 point pour 10 unités
              virtuelles jouées, avant application du coefficient
              de contribution du jeu.
            </p>
          </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#151515] p-7">
          <h3 class="text-lg font-bold">Contribution des jeux</h3>

          <div class="mt-6 space-y-5">
            <div v-for="item in [
              { name: 'Slots et cartes à gratter', rate: '100%' },
              { name: 'Keno, bingo et jeux instantanés', rate: '50%' },
              { name: 'Roulette, dés et Dragon Tiger', rate: '10%' },
              { name: 'Blackjack, baccarat et vidéo poker', rate: '5%' },
              { name: 'Poker multijoueur', rate: '0%' },
            ]" :key="item.name">
              <div class="mb-2 flex justify-between gap-3 text-sm">
                <span class="text-gray-300">{{ item.name }}</span>
                <span class="font-bold text-yellow-400">{{ item.rate }}</span>
              </div>

              <div class="h-2 overflow-hidden rounded-full bg-white/10">
                <div
                  class="h-full rounded-full bg-gradient-to-r from-yellow-700 to-yellow-400"
                  :style="{ width: item.rate }"
                ></div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- RULES -->
    <section class="mx-auto max-w-7xl px-5 py-16 md:px-10">
      <div class="rounded-2xl border border-yellow-500/20 bg-gradient-to-br from-[#1a160e] to-[#101010] p-7 md:p-10">
        <div class="grid gap-8 md:grid-cols-2">
          <div>
            <h2 class="text-2xl font-black">
              Règles du programme VIP
            </h2>

            <p class="mt-4 text-sm leading-7 text-gray-400">
              Le classement VIP est recalculé chaque mois
              selon les points cumulés par le joueur.
            </p>
          </div>

          <ul class="space-y-4 text-sm text-gray-300">
            <li class="flex gap-3">
              <span class="text-yellow-500">✓</span>
              Les points dépendent de l'activité de jeu admissible.
            </li>
            <li class="flex gap-3">
              <span class="text-yellow-500">✓</span>
              Les coefficients de contribution varient selon les jeux.
            </li>
            <li class="flex gap-3">
              <span class="text-yellow-500">✓</span>
              Les avantages sont des récompenses virtuelles.
            </li>
            <li class="flex gap-3">
              <span class="text-yellow-500">✓</span>
              Les niveaux et avantages sont soumis aux règles du programme.
            </li>
          </ul>
        </div>
      </div>
    </section>

    <!-- FOOTER DISCLAIMER -->
    <section class="mx-auto max-w-7xl px-5 pb-16 md:px-10">
      <div class="rounded-xl border border-white/10 bg-[#111] p-5 text-center">
        <p class="text-xs leading-6 text-gray-500">
          ROYAL CASINO fonctionne en mode démonstration.
          Les points, crédits, bonus et récompenses sont fictifs,
          sans valeur monétaire. Aucun dépôt, retrait ou gain en argent
          réel n'est proposé.
        </p>
      </div>
    </section>

  </main>

  <Footer />

</template>
