
<script setup>
import Navbar from '@/components/layouts/Navbar.vue'
import { ref, computed } from 'vue'

const search = ref('')
const selectedCategory = ref('Tous les jeux')

const categories = [
  { name: 'Tous les jeux', count: 54, icon: '🎰' },
  { name: 'Machines à sous', count: 14, icon: '🎰' },
  { name: 'Roulette', count: 3, icon: '🎡' },
  { name: 'Blackjack', count: 3, icon: '🃏' },
  { name: 'Baccarat', count: 2, icon: '♦️' },
  { name: 'Poker contre la banque', count: 3, icon: '♠️' },
  { name: 'Vidéo poker', count: 3, icon: '🎴' },
  { name: 'Jeux de dés', count: 2, icon: '🎲' },
  { name: 'Autres jeux de cartes', count: 3, icon: '♥️' },
  { name: 'Loterie et tirages', count: 7, icon: '🎟️' },
  { name: 'Jeux instantanés', count: 9, icon: '⚡' },
  { name: 'Tables multijoueurs temps réel', count: 3, icon: '👥' },
  { name: 'Poker multijoueur', count: 2, icon: '♣️' }
]

const games = [
  {
    id: 1,
    name: 'Royal Slots',
    category: 'Machines à sous',
    icon: '🎰',
    description: 'Machines à sous classiques et vidéo.',
    style: 'from-amber-900 via-yellow-700 to-black',
    badge: 'POPULAIRE'
  },
  {
    id: 2,
    name: 'Roulette européenne',
    category: 'Roulette',
    icon: '🎡',
    description: 'Découvrez la roulette à 37 cases.',
    style: 'from-red-950 via-red-800 to-black',
    badge: 'CLASSIQUE'
  },
  {
    id: 3,
    name: 'Blackjack classique',
    category: 'Blackjack',
    icon: '🃏',
    description: 'Affrontez le croupier et approchez-vous de 21.',
    style: 'from-emerald-950 via-green-800 to-black',
    badge: 'CLASSIQUE'
  },
  {
    id: 4,
    name: 'Baccarat Punto Banco',
    category: 'Baccarat',
    icon: '♦️',
    description: 'Une partie de cartes inspirée du casino.',
    style: 'from-blue-950 via-blue-800 to-black',
    badge: 'ÉLÉGANT'
  },
  {
    id: 5,
    name: 'Casino Hold’em',
    category: 'Poker contre la banque',
    icon: '♠️',
    description: 'Une variante du poker contre le croupier.',
    style: 'from-purple-950 via-purple-800 to-black',
    badge: 'POKER'
  },
  {
    id: 6,
    name: 'Jacks or Better',
    category: 'Vidéo poker',
    icon: '🎴',
    description: 'Une variante classique du vidéo poker.',
    style: 'from-orange-950 via-orange-800 to-black',
    badge: 'CLASSIQUE'
  },
  {
    id: 7,
    name: 'Craps',
    category: 'Jeux de dés',
    icon: '🎲',
    description: 'Découvrez le célèbre jeu de dés.',
    style: 'from-cyan-950 via-cyan-800 to-black',
    badge: 'DÉS'
  },
  {
    id: 8,
    name: 'Dragon Tiger',
    category: 'Autres jeux de cartes',
    icon: '🐉',
    description: 'Un duel de cartes rapide.',
    style: 'from-rose-950 via-red-800 to-black',
    badge: 'DUEL'
  },
  {
    id: 9,
    name: 'Keno',
    category: 'Loterie et tirages',
    icon: '🎟️',
    description: 'Un jeu de tirage avec des numéros.',
    style: 'from-indigo-950 via-indigo-800 to-black',
    badge: 'TIRAGE'
  },
  {
    id: 10,
    name: 'Crash',
    category: 'Jeux instantanés',
    icon: '🚀',
    description: 'Un jeu instantané à découvrir.',
    style: 'from-violet-950 via-violet-800 to-black',
    badge: 'INSTANTANÉ'
  },
  {
    id: 11,
    name: 'Roulette partagée',
    category: 'Tables multijoueurs temps réel',
    icon: '🌐',
    description: 'Une roulette en mode multijoueur.',
    style: 'from-teal-950 via-teal-800 to-black',
    badge: 'MULTIJOUEUR'
  },
  {
    id: 12,
    name: 'Texas Hold’em No Limit',
    category: 'Poker multijoueur',
    icon: '♣️',
    description: 'Une variante de poker multijoueur.',
    style: 'from-stone-800 via-stone-700 to-black',
    badge: 'POKER'
  }
]

const filteredGames = computed(() => {
  return games.filter((game) => {
    const matchesCategory =
      selectedCategory.value === 'Tous les jeux' ||
      game.category === selectedCategory.value

    const matchesSearch =
      game.name.toLowerCase().includes(search.value.toLowerCase())

    return matchesCategory && matchesSearch
  })
})

function selectCategory(category) {
  selectedCategory.value = category
}
</script>

<template>
  <main class="min-h-screen bg-[#080706] text-white">

    <!-- Bandeau -->
    <div class="border-b border-[#D4AF62]/10 bg-[#D4AF62]/5 px-4 py-3 text-center">
      <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#F2D99B] sm:text-xs">
        MODE TEST — Tous les crédits sont fictifs et sans valeur monétaire
      </span>
    </div>

    <Navbar />

    <!-- En-tête du lobby -->
    <section class="relative overflow-hidden px-4 pb-10 pt-20 sm:px-6 sm:pb-14">
      <div class="pointer-events-none absolute right-0 top-0 h-80 w-80 rounded-full bg-yellow-600/10 blur-[120px]"></div>

      <div class="relative mx-auto max-w-[1400px]">
        <div class="mb-4 flex items-center gap-3">
          <span class="h-px w-10 bg-[#D4AF62]"></span>
          <p class="text-xs font-semibold uppercase tracking-[0.35em] text-[#D4AF62]">
            Royal Casino
          </p>
        </div>

        <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
          <div>
            <h1 class="text-4xl font-bold sm:text-5xl lg:text-6xl">
              Explorez notre
              <span class="text-[#D4AF62]"> Casino.</span>
            </h1>

            <p class="mt-4 max-w-2xl text-sm leading-7 text-gray-400 sm:text-base">
              Découvrez notre collection de jeux virtuels dans un univers
              premium, élégant et immersif.
            </p>
          </div>

          <div class="flex items-center gap-3 rounded-xl border border-[#D4AF62]/20 bg-[#151518] px-5 py-4">
            <span class="text-3xl">🎮</span>
            <div>
              <p class="text-2xl font-bold text-[#D4AF62]">54</p>
              <p class="text-xs text-gray-400">Jeux au catalogue</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Recherche -->
    <section class="px-4 sm:px-6">
      <div class="mx-auto max-w-[1400px]">
        <div class="relative">
          <span class="absolute left-5 top-1/2 -translate-y-1/2 text-xl text-[#D4AF62]">
            ⌕
          </span>

          <input
            v-model="search"
            type="search"
            placeholder="Rechercher un jeu..."
            class="w-full rounded-xl border border-[#D4AF62]/20 bg-[#151518] py-4 pl-14 pr-5 text-sm text-white outline-none transition placeholder:text-gray-500 focus:border-[#D4AF62]"
          />
        </div>
      </div>
    </section>

    <!-- Catégories -->
    <section class="px-4 pt-10 sm:px-6">
      <div class="mx-auto max-w-[1400px]">
        <div class="mb-5 flex items-center justify-between gap-3">
          <h2 class="text-xl font-bold sm:text-2xl">
            Catégories de jeux
          </h2>

          <span class="text-xs text-gray-500">
            12 familles
          </span>
        </div>

        <div class="flex gap-3 overflow-x-auto pb-4">
          <button
            v-for="category in categories"
            :key="category.name"
            type="button"
            @click="selectCategory(category.name)"
            class="flex shrink-0 items-center gap-3 rounded-xl border px-4 py-3 text-left transition"
            :class="selectedCategory === category.name
              ? 'border-[#D4AF62] bg-[#D4AF62]/15 text-[#F2D99B]'
              : 'border-white/10 bg-[#151518] text-gray-400 hover:border-[#D4AF62]/50 hover:text-white'"
          >
            <span class="text-xl">{{ category.icon }}</span>

            <span>
              <span class="block whitespace-nowrap text-xs font-semibold">
                {{ category.name }}
              </span>
              <span class="mt-1 block text-[10px] opacity-60">
                {{ category.count }} jeux
              </span>
            </span>
          </button>
        </div>
      </div>
    </section>

    <!-- Catalogue -->
    <section id="games" class="px-4 pb-20 pt-8 sm:px-6">
      <div class="mx-auto max-w-[1400px]">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
          <div>
            <h2 class="text-2xl font-bold">
              {{ selectedCategory === 'Tous les jeux' ? 'Jeux populaires' : selectedCategory }}
            </h2>
            <p class="mt-1 text-xs text-gray-500">
              {{ filteredGames.length }} jeu(x) affiché(s) dans cette sélection
            </p>
          </div>

          <span class="rounded-full border border-[#D4AF62]/20 px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-[#D4AF62]">
            Collection Royal
          </span>
        </div>

        <div v-if="filteredGames.length" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

          <article
            v-for="game in filteredGames"
            :key="game.id"
            class="group overflow-hidden rounded-2xl border border-white/10 bg-[#151518] transition duration-300 hover:-translate-y-1 hover:border-[#D4AF62]/60 hover:shadow-xl hover:shadow-yellow-900/10"
          >
            <!-- Visuel -->
            <div
              class="relative flex h-48 items-center justify-center overflow-hidden bg-gradient-to-br"
              :class="game.style"
            >
              <div class="absolute inset-0 bg-black/10"></div>

              <div class="absolute inset-4 rounded-xl border border-white/10"></div>

              <span class="relative text-7xl drop-shadow-2xl transition duration-500 group-hover:scale-110">
                {{ game.icon }}
              </span>

              <span class="absolute left-4 top-4 rounded-full border border-[#D4AF62]/40 bg-black/60 px-3 py-1 text-[9px] font-bold tracking-wider text-[#F2D99B]">
                {{ game.badge }}
              </span>

              <span class="absolute bottom-4 right-4 text-xs text-white/60">
                ♛ ROYAL
              </span>
            </div>

            <!-- Informations -->
            <div class="p-5">
              <p class="text-[10px] font-semibold uppercase tracking-wider text-[#D4AF62]">
                {{ game.category }}
              </p>

              <h3 class="mt-2 text-lg font-bold text-white">
                {{ game.name }}
              </h3>

              <p class="mt-2 min-h-10 text-xs leading-5 text-gray-500">
                {{ game.description }}
              </p>

              <RouterLink
                :to="`/casino/jeux/${game.id}`"
                class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg border border-[#D4AF62]/50 bg-[#D4AF62]/10 px-4 py-3 text-xs font-bold text-[#F2D99B] transition hover:bg-[#D4AF62] hover:text-black"
              >
                Découvrir le jeu
                <span>→</span>
              </RouterLink>
            </div>
          </article>

        </div>

        <!-- Aucun résultat -->
        <div
          v-else
          class="rounded-2xl border border-white/10 bg-[#151518] px-5 py-16 text-center"
        >
          <span class="text-5xl">🔍</span>
          <h3 class="mt-5 text-xl font-bold">Aucun jeu trouvé</h3>
          <p class="mt-2 text-sm text-gray-500">
            Essayez un autre nom ou sélectionnez une catégorie différente.
          </p>

          <button
            type="button"
            @click="search = ''; selectCategory('Tous les jeux')"
            class="mt-6 rounded-lg border border-[#D4AF62] px-5 py-3 text-xs font-bold text-[#D4AF62] hover:bg-[#D4AF62] hover:text-black"
          >
            Réinitialiser les filtres
          </button>
        </div>

      </div>
    </section>

  </main>
</template>
