
<script setup>
import Footer from '@/components/layouts/Footer.vue'
import Navbar from '@/components/layouts/Navbar.vue'
import { ref, computed } from 'vue'
import { RouterLink } from 'vue-router'

const search = ref('')
const activeCategory = ref('Tous')

const categories = [
  'Tous',
  'Machines à sous',
  'Roulette',
  'Jeux de cartes',
  'Jackpot',
  'Jeux classiques',
]

const games = [
  {
    id: 1,
    name: 'Royal Slots',
    category: 'Machines à sous',
    icon: '🎰',
    description: 'Découvrez un univers de machines à sous.',
    tag: 'Populaire',
  },
  {
    id: 2,
    name: 'Royal Roulette',
    category: 'Roulette',
    icon: '🎡',
    description: 'La roulette dans une ambiance prestigieuse.',
    tag: 'Classique',
  },
  {
    id: 3,
    name: 'Blackjack Elite',
    category: 'Jeux de cartes',
    icon: '🃏',
    description: 'Une expérience de cartes stratégique.',
    tag: 'Premium',
  },
  {
    id: 4,
    name: 'Mega Jackpot',
    category: 'Jackpot',
    icon: '💎',
    description: 'Découvrez nos futurs jackpots virtuels.',
    tag: 'Jackpot',
  },
  {
    id: 5,
    name: 'Poker Royal',
    category: 'Jeux de cartes',
    icon: '♠️',
    description: 'Entrez dans une ambiance de poker élégante.',
    tag: 'Premium',
  },
  {
    id: 6,
    name: 'Lucky Seven',
    category: 'Jeux classiques',
    icon: '🎲',
    description: 'Un jeu classique dans un univers royal.',
    tag: 'Nouveau',
  },
  {
    id: 7,
    name: 'Golden Fortune',
    category: 'Machines à sous',
    icon: '🪙',
    description: 'Explorez les trésors de Golden Fortune.',
    tag: 'Populaire',
  },
  {
    id: 8,
    name: 'Royal Cards',
    category: 'Jeux de cartes',
    icon: '👑',
    description: 'Découvrez nos jeux de cartes virtuels.',
    tag: 'Premium',
  },
]

const filteredGames = computed(() => {
  return games.filter((game) => {
    const matchesCategory =
      activeCategory.value === 'Tous' ||
      game.category === activeCategory.value

    const matchesSearch =
      game.name.toLowerCase().includes(search.value.toLowerCase())

    return matchesCategory && matchesSearch
  })
})
</script>

<template>

  <Navbar />

  <main class="min-h-screen bg-[#0B0B0D] text-white">

    <!-- Bannière -->
    <section class="relative overflow-hidden border-b border-white/10 bg-[#111113] px-5 pb-16 pt-32 md:px-10 lg:px-20">

      <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-amber-500/10 blur-[120px]"></div>

      <div class="relative mx-auto max-w-7xl">
        <span class="text-xs font-bold uppercase tracking-[0.4em] text-[#D6AD60]">
          L'univers Royal Casino
        </span>

        <h1 class="mt-5 text-4xl font-black md:text-6xl">
          Explorez nos
          <span class="bg-gradient-to-r from-[#F8E5A7] via-[#D6AD60] to-[#9D6B25] bg-clip-text text-transparent">
            jeux exclusifs
          </span>
        </h1>

        <p class="mt-5 max-w-2xl text-sm leading-7 text-gray-400 md:text-base">
          Découvrez notre catalogue de jeux et profitez d'une expérience
          de divertissement dans un environnement entièrement virtuel.
        </p>

        <div class="mt-8 flex flex-wrap gap-6 text-sm">
          <div>
            <span class="block text-2xl font-black text-[#E8C77E]">54</span>
            <span class="text-xs text-gray-500">Jeux prévus</span>
          </div>

          <div>
            <span class="block text-2xl font-black text-[#E8C77E]">12</span>
            <span class="text-xs text-gray-500">Familles prévues</span>
          </div>

          <div>
            <span class="block text-2xl font-black text-[#E8C77E]">100%</span>
            <span class="text-xs text-gray-500">Virtuel</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Catalogue -->
    <section class="px-5 py-16 md:px-10 lg:px-20">
      <div class="mx-auto max-w-7xl">

        <!-- Recherche -->
        <div class="mb-8 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">

          <div>
            <h2 class="text-2xl font-bold">Catalogue des jeux</h2>
            <p class="mt-2 text-sm text-gray-500">
              Trouvez votre prochaine expérience.
            </p>
          </div>

          <div class="relative w-full md:max-w-sm">
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
              ⌕
            </span>

            <input
              v-model="search"
              type="search"
              placeholder="Rechercher un jeu..."
              class="w-full rounded-full border border-white/10 bg-[#171719] py-4 pl-12 pr-5 text-sm text-white outline-none transition focus:border-[#D6AD60]"
            />
          </div>
        </div>

        <!-- Filtres -->
        <div class="mb-10 flex flex-wrap gap-3">
          <button
            v-for="category in categories"
            :key="category"
            @click="activeCategory = category"
            class="rounded-full border px-5 py-3 text-xs font-semibold transition"
            :class="activeCategory === category
              ? 'border-[#D6AD60] bg-[#D6AD60] text-black'
              : 'border-white/10 bg-[#171719] text-gray-400 hover:border-[#D6AD60]/50 hover:text-[#E8C77E]'"
          >
            {{ category }}
          </button>
        </div>

        <!-- Résultats -->
        <div class="mb-6 flex items-center justify-between">
          <p class="text-sm text-gray-400">
            {{ filteredGames.length }} jeu(x) trouvé(s)
          </p>

          <span class="text-xs text-[#D6AD60]">
            MODE DÉMONSTRATION
          </span>
        </div>

        <!-- Cartes -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

          <article
            v-for="game in filteredGames"
            :key="game.id"
            class="group overflow-hidden rounded-2xl border border-white/10 bg-[#151517] transition duration-500 hover:-translate-y-2 hover:border-[#D6AD60]/50"
          >
            <div class="relative flex h-52 items-center justify-center overflow-hidden bg-gradient-to-br from-[#382914] via-[#191714] to-[#101012]">

              <div class="absolute inset-0 bg-[radial-gradient(circle,rgba(214,173,96,0.18),transparent_65%)]"></div>

              <div class="absolute inset-4 rounded-xl border border-[#D6AD60]/10"></div>

              <span class="relative text-8xl transition duration-500 group-hover:scale-125">
                {{ game.icon }}
              </span>

              <span class="absolute left-5 top-5 rounded-full border border-[#D6AD60]/30 bg-black/50 px-3 py-2 text-[9px] font-bold tracking-widest text-[#E8C77E]">
                {{ game.tag }}
              </span>
            </div>

            <div class="p-5">
              <p class="text-[10px] font-bold uppercase tracking-widest text-[#D6AD60]">
                {{ game.category }}
              </p>

              <h3 class="mt-3 text-xl font-bold">
                {{ game.name }}
              </h3>

              <p class="mt-3 min-h-12 text-sm leading-6 text-gray-500">
                {{ game.description }}
              </p>

              <RouterLink
                :to="{ name: 'game-show', params: { id: game.id } }"
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-full border border-[#D6AD60]/50 py-3 text-xs font-bold text-[#E8C77E] transition hover:bg-[#D6AD60] hover:text-black"
              >
                Voir le jeu
                <span>→</span>
              </RouterLink>
            </div>
          </article>

        </div>

        <!-- Aucun résultat -->
        <div
          v-if="filteredGames.length === 0"
          class="py-20 text-center"
        >
          <span class="text-5xl">🔍</span>
          <h3 class="mt-5 text-xl font-bold">Aucun jeu trouvé</h3>
          <p class="mt-2 text-sm text-gray-500">
            Essayez une autre recherche ou catégorie.
          </p>
        </div>

        <p class="mt-12 text-center text-[10px] uppercase tracking-widest text-gray-600">
          Crédits virtuels uniquement · Aucun argent réel
        </p>

      </div>
    </section>
  </main>

  <Footer />
</template>
