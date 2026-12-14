
<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'
// import { getWallet } from '@/Services/wallet'

const search = ref('')
const activeCategory = ref('Tous')
const balance = ref(0)
const currency = ref('EUR')
const loading = ref(false)
const walletError = ref('')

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
  const query = search.value.trim().toLowerCase()

  return games.filter((game) => {
    const matchesCategory =
      activeCategory.value === 'Tous' ||
      game.category === activeCategory.value

    const matchesSearch =
      game.name.toLowerCase().includes(query) ||
      game.description.toLowerCase().includes(query)

    return matchesCategory && matchesSearch
  })
})

const formattedBalance = computed(() => {
  return new Intl.NumberFormat('fr-FR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(balance.value)
})

async function loadWallet() {
  loading.value = true
  walletError.value = ''

  try {
    const response = await getWallet()

    // Accepte les deux formats de réponse possibles.
    const wallet = response.wallet ?? response

    balance.value = Number(wallet.balance ?? 0)
    currency.value = wallet.currency || 'EUR'
  } catch (error) {
    console.error('Erreur de chargement du portefeuille :', error)
    walletError.value = 'Impossible de charger votre solde virtuel.'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadWallet()
})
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
          Mes <span class="text-[#D6AD60]">jeux</span>
        </h1>

        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-400">
          Retrouvez les jeux de votre univers Royal Casino et explorez
          les différentes catégories de divertissement virtuel.
        </p>
      </header>

      <!-- Statistiques -->
      <section class="mb-10 grid gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-white/10 bg-[#151517] p-5">
          <p class="text-xs text-gray-500">Jeux disponibles</p>
          <p class="mt-3 text-3xl font-black text-[#E8C77E]">
            {{ games.length }}
          </p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#151517] p-5">
          <p class="text-xs text-gray-500">Catégories</p>
          <p class="mt-3 text-3xl font-black text-[#E8C77E]">
            {{ categories.length - 1 }}
          </p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-[#151517] p-5">
          <p class="text-xs text-gray-500">Mon solde virtuel</p>

          <p v-if="loading" class="mt-3 text-lg text-gray-400">
            Chargement...
          </p>

          <p v-else class="mt-3 break-words text-2xl font-black text-[#E8C77E]">
            {{ formattedBalance }} {{ currency }}
          </p>
        </div>

      </section>

      <p
        v-if="walletError"
        class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-300"
      >
        {{ walletError }}
      </p>

      <!-- Recherche -->
      <section class="mb-8">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

          <div>
            <h2 class="text-xl font-bold">Bibliothèque de jeux</h2>
            <p class="mt-2 text-xs text-gray-500">
              Choisissez votre prochain divertissement.
            </p>
          </div>

          <input
            v-model="search"
            type="search"
            placeholder="Rechercher un jeu..."
            aria-label="Rechercher un jeu"
            class="w-full rounded-full border border-white/10 bg-[#171719] px-5 py-3 text-sm outline-none transition focus:border-[#D6AD60] md:max-w-xs"
          />

        </div>
      </section>

      <!-- Catégories -->
      <div class="mb-8 flex flex-wrap gap-2">

        <button
          v-for="category in categories"
          :key="category"
          type="button"
          @click="activeCategory = category"
          class="rounded-full border px-4 py-2.5 text-xs font-semibold transition"
          :class="activeCategory === category
            ? 'border-[#D6AD60] bg-[#D6AD60] text-black'
            : 'border-white/10 bg-[#171719] text-gray-400 hover:border-[#D6AD60] hover:text-[#E8C77E]'"
        >
          {{ category }}
        </button>

      </div>

      <!-- Résultats -->
      <div class="mb-5 flex items-center justify-between gap-3">

        <p class="text-xs text-gray-400">
          {{ filteredGames.length }} jeu(x) disponible(s)
        </p>

        <span class="text-[10px] font-bold tracking-widest text-[#D6AD60]">
          MODE DÉMONSTRATION
        </span>

      </div>

      <!-- Jeux -->
      <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">

        <article
          v-for="game in filteredGames"
          :key="game.id"
          class="group overflow-hidden rounded-2xl border border-white/10 bg-[#151517] transition duration-300 hover:-translate-y-1 hover:border-[#D6AD60]/50"
        >

          <div class="relative flex h-44 items-center justify-center overflow-hidden bg-gradient-to-br from-[#382914] via-[#191714] to-[#101012]">

            <div class="absolute inset-0 bg-[radial-gradient(circle,rgba(214,173,96,0.2),transparent_65%)]"></div>

            <span class="relative text-7xl transition duration-500 group-hover:scale-110">
              {{ game.icon }}
            </span>

            <span class="absolute left-4 top-4 rounded-full border border-[#D6AD60]/30 bg-black/60 px-3 py-1.5 text-[9px] font-bold uppercase tracking-widest text-[#E8C77E]">
              {{ game.tag }}
            </span>

          </div>

          <div class="p-5">

            <p class="text-[10px] font-bold uppercase tracking-widest text-[#D6AD60]">
              {{ game.category }}
            </p>

            <h3 class="mt-2 text-lg font-bold">
              {{ game.name }}
            </h3>

            <p class="mt-2 min-h-10 text-xs leading-5 text-gray-500">
              {{ game.description }}
            </p>

            <RouterLink
              :to="{ name: 'game-show', params: { id: game.id } }"
              class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#F0D58D] to-[#B9893C] py-3 text-xs font-black text-black transition hover:brightness-110"
            >
              Découvrir le jeu
              <span>→</span>
            </RouterLink>

          </div>
        </article>

      </section>

      <!-- Aucun résultat -->
      <div
        v-if="filteredGames.length === 0"
        class="py-20 text-center"
      >
        <p class="text-4xl">🎮</p>

        <h3 class="mt-4 text-lg font-bold">
          Aucun jeu trouvé
        </h3>

        <p class="mt-2 text-xs text-gray-500">
          Essayez une autre recherche ou catégorie.
        </p>

        <button
          type="button"
          @click="search = ''; activeCategory = 'Tous'"
          class="mt-5 text-xs font-bold text-[#D6AD60] hover:text-[#E8C77E]"
        >
          Réinitialiser les filtres
        </button>
      </div>

      <p class="mt-12 text-center text-[10px] uppercase tracking-widest text-gray-600">
        Crédits virtuels uniquement · Aucun argent réel
      </p>

    </main>
  </div>
</template>
