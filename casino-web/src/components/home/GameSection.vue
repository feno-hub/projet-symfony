
<script setup>
import { ref } from 'vue'

const activeCategory = ref('Tous')

const categories = [
  'Tous',
  'Machines à sous',
  'Roulette',
  'Cartes',
  'Jackpot',
]

const games = [
  {
    id: 1,
    name: 'Royal Slots',
    category: 'Machines à sous',
    description: 'Découvrez les machines à sous dans un univers royal.',
    icon: '🎰',
    color: 'from-amber-500/30 to-yellow-900/10',
    status: 'Disponible bientôt',
    tag: 'POPULAIRE',
  },
  {
    id: 2,
    name: 'Royal Roulette',
    category: 'Roulette',
    description: 'Tentez votre chance autour de notre roulette royale.',
    icon: '🎡',
    color: 'from-red-500/30 to-rose-900/10',
    status: 'Disponible bientôt',
    tag: 'CLASSIQUE',
  },
  {
    id: 3,
    name: 'Blackjack Elite',
    category: 'Cartes',
    description: 'Une expérience de cartes élégante et stratégique.',
    icon: '🃏',
    color: 'from-emerald-500/30 to-green-900/10',
    status: 'Disponible bientôt',
    tag: 'STRATÉGIE',
  },
  {
    id: 4,
    name: 'Mega Jackpot',
    category: 'Jackpot',
    description: 'Découvrez nos futurs jackpots en crédits virtuels.',
    icon: '💎',
    color: 'from-purple-500/30 to-violet-900/10',
    status: 'Disponible bientôt',
    tag: 'JACKPOT',
  },
]

const filteredGames = () => {
  if (activeCategory.value === 'Tous') return games
  return games.filter(game => game.category === activeCategory.value)
}
</script>

<template>
  <section id="games" class="relative overflow-hidden bg-[#0B0B0D] px-5 py-24 md:px-10 lg:px-20">

    <!-- Lumières décoratives -->
    <div class="pointer-events-none absolute -left-40 top-40 h-80 w-80 rounded-full bg-amber-500/5 blur-[120px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-20 h-80 w-80 rounded-full bg-yellow-500/5 blur-[120px]"></div>

    <div class="relative mx-auto max-w-7xl">

      <!-- En-tête -->
      <div class="mb-12 text-center">
        <span class="text-xs font-bold uppercase tracking-[0.4em] text-[#D6AD60]">
          L'univers Royal Casino
        </span>

        <h2 class="mt-4 text-3xl font-black text-white md:text-5xl">
          Découvrez nos
          <span class="bg-gradient-to-r from-[#F8E5A7] via-[#D6AD60] to-[#9D6B25] bg-clip-text text-transparent">
            jeux exclusifs
          </span>
        </h2>

        <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-gray-400 md:text-base">
          Explorez un univers de divertissement premium. Tous nos jeux
          fonctionnent en mode test avec des crédits entièrement virtuels.
        </p>
      </div>

      <!-- Catégories -->
      <div class="mb-10 flex flex-wrap justify-center gap-3">
        <button
          v-for="category in categories"
          :key="category"
          @click="activeCategory = category"
          class="rounded-full border px-5 py-2.5 text-xs font-semibold transition duration-300"
          :class="activeCategory === category
            ? 'border-[#D6AD60] bg-[#D6AD60] text-black shadow-lg shadow-amber-500/10'
            : 'border-white/10 bg-white/[0.03] text-gray-400 hover:border-[#D6AD60]/50 hover:text-[#D6AD60]'"
        >
          {{ category }}
        </button>
      </div>

      <!-- Jeux -->
      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

        <article
          v-for="game in filteredGames()"
          :key="game.id"
          class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#141416] transition duration-500 hover:-translate-y-2 hover:border-[#D6AD60]/50 hover:shadow-2xl hover:shadow-amber-900/10"
        >
          <!-- Illustration -->
          <div
            class="relative flex h-56 items-center justify-center overflow-hidden bg-gradient-to-br"
            :class="game.color"
          >
            <div class="absolute inset-0 bg-[radial-gradient(circle,rgba(214,173,96,0.16),transparent_65%)]"></div>

            <div class="absolute inset-4 rounded-xl border border-white/10"></div>

            <span class="relative text-8xl drop-shadow-2xl transition duration-500 group-hover:scale-125 group-hover:rotate-6">
              {{ game.icon }}
            </span>

            <span class="absolute left-5 top-5 rounded-full border border-[#D6AD60]/40 bg-black/50 px-3 py-1 text-[9px] font-bold tracking-widest text-[#E8C77E]">
              {{ game.tag }}
            </span>

            <span class="absolute bottom-5 right-5 text-xs text-[#D6AD60]/60">
              ✦ ROYAL
            </span>
          </div>

          <!-- Informations -->
          <div class="p-6">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#D6AD60]">
              {{ game.category }}
            </p>

            <h3 class="mt-2 text-xl font-bold text-white transition group-hover:text-[#E8C77E]">
              {{ game.name }}
            </h3>

            <p class="mt-3 min-h-[48px] text-sm leading-6 text-gray-400">
              {{ game.description }}
            </p>

            <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-4">
              <span class="text-[10px] font-semibold text-gray-500">
                {{ game.status }}
              </span>

              <span class="text-xl text-[#D6AD60] transition group-hover:translate-x-1">
                →
              </span>
            </div>
          </div>
        </article>

      </div>

      <!-- Bouton catalogue -->
      <div class="mt-14 text-center">
        <RouterLink
          :to="{ name: 'casino' }"
          class="inline-flex items-center gap-3 rounded-full border border-[#D6AD60]/60 px-8 py-4 text-sm font-bold text-[#E8C77E] transition duration-300 hover:bg-[#D6AD60] hover:text-black"
        >
          Explorer tous les jeux
          <span>→</span>
        </RouterLink>
      </div>

      <!-- Mention mode test -->
      <p class="mt-8 text-center text-[10px] uppercase tracking-[0.2em] text-gray-600">
        Mode test uniquement · Crédits virtuels · Aucun argent réel
      </p>

    </div>
  </section>
</template>
