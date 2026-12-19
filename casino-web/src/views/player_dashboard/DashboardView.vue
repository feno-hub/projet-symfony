
<script setup>
import { ref, computed, onMounted } from 'vue'
import { RouterLink } from 'vue-router'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'
import { getWallet, getWalletTransactions } from '@/services/wallet'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

const loading = ref(true)
const errorMessage = ref('')

const wallet = ref({
  balance: '0.00',
  currency: 'EUR',
})

const transactions = ref([])
const selectedPeriod = ref('7 jours')

const playerName = computed(() => {
  const user = authStore.user

  if (!user) return 'Joueur Royal'

  return `${user.firstName ?? ''} ${user.lastName ?? ''}`.trim() || 'Joueur Royal'
})

const games = [
  {
    name: 'Royal Slots',
    icon: '🎰',
    category: 'Machines à sous',
    status: 'Disponible',
  },
  {
    name: 'Royal Roulette',
    icon: '🎡',
    category: 'Roulette',
    status: 'Disponible',
  },
  {
    name: 'Blackjack Elite',
    icon: '🃏',
    category: 'Jeux de cartes',
    status: 'Disponible',
  },
]

const stats = computed(() => [
  {
    label: 'Crédits virtuels',
    value: formatNumber(wallet.value.balance),
    icon: '💰',
    description: 'Solde disponible',
  },
  {
    label: 'Bonus disponibles',
    value: '0',
    icon: '🎁',
    description: 'Bonus virtuels',
  },
  {
    label: 'Points fidélité',
    value: '0 XP',
    icon: '⭐',
    description: 'Points accumulés',
  },
  {
    label: 'Niveau VIP',
    value: 'Bronze',
    icon: '👑',
    description: 'Votre statut actuel',
  },
])

// const games = [
//   { name: 'Lucky Slots', category: 'Machines à sous', icon: '🎰', status: 'Disponible' },
//   { name: 'Royal Roulette', category: 'Roulette', icon: '🎡', status: 'Disponible' },
//   { name: 'Blackjack Elite', category: 'Jeux de cartes', icon: '🃏', status: 'Bientôt' },
// ]

const missions = [
  {
    title: 'Découvrir un jeu',
    description: 'Explorez un jeu du casino.',
    reward: '50 crédits virtuels',
    progress: 0,
    total: 1,
  },
  {
    title: 'Visiter le casino',
    description: 'Consultez les jeux disponibles.',
    reward: '25 crédits virtuels',
    progress: 0,
    total: 1,
  },
  {
    title: 'Compléter votre profil',
    description: 'Renseignez vos informations.',
    reward: '100 crédits virtuels',
    progress: 0,
    total: 1,
  },
]

const tournaments = [
  {
    name: 'Royal Gold Championship',
    date: 'Tournoi de démonstration',
    prize: '5 000 crédits virtuels',
    status: 'En cours',
  },
  {
    name: 'Lucky Weekend',
    date: 'Prochainement',
    prize: '2 500 crédits virtuels',
    status: 'À venir',
  },
]

const vipProgress = 0
const nextVipLevel = 'Silver'
const vipPointsRemaining = 1000

function formatNumber(value) {
  return Number(value ?? 0).toLocaleString('fr-FR')
}

function formatDate(date) {
  if (!date) return ''

  return new Date(date).toLocaleString('fr-FR', {
    dateStyle: 'short',
    timeStyle: 'short',
  })
}

function transactionLabel(type) {
  const labels = {
    bonus: 'Bonus virtuel',
    gain: 'Gain virtuel',
    perte: 'Perte virtuelle',
    referral: 'Bonus de parrainage',
  }

  return labels[type] ?? type
}

async function loadDashboard() {
  loading.value = true
  errorMessage.value = ''

  try {
    const [walletResponse, transactionsResponse] = await Promise.all([
      getWallet(),
      getWalletTransactions(5, 0),
    ])

    if (walletResponse.success) {
      wallet.value = walletResponse.wallet
    }

    if (transactionsResponse.success) {
      transactions.value = transactionsResponse.transactions
    }
  } catch (error) {
    errorMessage.value = 'Impossible de charger les informations du tableau de bord.'
    console.error(error)
  } finally {
    loading.value = false
  }
}

onMounted(loadDashboard)
</script>

<template>
  <div class="dashboard min-h-screen text-white">
    <SidebarLeft />

    <main class="min-h-screen px-5 pb-12 pt-24 sm:px-8 lg:ml-[250px] lg:px-8 lg:pt-8 xl:px-10">

      <!-- En-tête -->
      <header class="mb-8 flex flex-col justify-between gap-5 md:flex-row md:items-center">
        <div>
          <p class="mb-2 text-xs font-semibold uppercase tracking-[0.3em] text-[#D4AF62]">
            Espace joueur
          </p>

          <h1 class="font-title text-3xl font-bold sm:text-4xl">
            Tableau de bord
          </h1>

          <p class="mt-2 text-sm text-gray-400">
            Bienvenue, {{ playerName }}. Heureux de vous retrouver !
          </p>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#D4AF62]/20 bg-[#151518] px-5 py-3">
          <span class="text-3xl">👑</span>
          <div>
            <p class="text-sm font-semibold">{{ playerName }}</p>
            <p class="text-xs text-[#D4AF62]">Membre Bronze</p>
          </div>
        </div>
      </header>

      <!-- Mode test -->
      <section class="mb-8 rounded-xl border border-[#D4AF62]/30 bg-[#D4AF62]/10 p-4">
        <div class="flex items-start gap-3">
          <span class="text-xl">🛡️</span>
          <div>
            <h2 class="text-sm font-bold text-[#F2D99B]">
              MODE TEST ACTIVÉ
            </h2>
            <p class="mt-1 text-xs leading-5 text-gray-400">
              Tous les crédits, bonus et récompenses sont virtuels et sans valeur monétaire réelle.
              Aucun dépôt, retrait ou paiement réel n'est disponible.
            </p>
          </div>
        </div>
      </section>

      <!-- Erreur -->
      <p v-if="errorMessage" class="mb-6 rounded-lg bg-red-500/10 p-4 text-sm text-red-400">
        {{ errorMessage }}
      </p>

      <!-- Statistiques -->
      <section class="mb-10">
        <div class="mb-5 flex items-center justify-between">
          <div>
            <h2 class="font-title text-2xl font-bold">Vue d'ensemble</h2>
            <p class="mt-1 text-xs text-gray-500">Résumé de votre compte</p>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <article
            v-for="stat in stats"
            :key="stat.label"
            class="stat-card rounded-2xl border border-white/10 p-5 transition hover:border-[#D4AF62]/50"
          >
            <div class="mb-5 flex items-center justify-between">
              <span class="text-sm text-gray-400">{{ stat.label }}</span>
              <span class="text-2xl">{{ stat.icon }}</span>
            </div>

            <p v-if="loading && stat.label === 'Crédits virtuels'" class="text-2xl text-gray-400">
              Chargement...
            </p>
            <p v-else class="font-title text-3xl font-bold text-[#F2D99B]">
              {{ stat.value }}
            </p>

            <p class="mt-2 text-xs text-gray-500">{{ stat.description }}</p>
          </article>
        </div>
      </section>

      <!-- VIP et bonus -->
      <div class="mb-8 grid grid-cols-1 gap-6 xl:grid-cols-2">

        <section class="vip-card rounded-2xl border border-[#D4AF62]/20 p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase tracking-widest text-[#D4AF62]">
                Programme fidélité
              </p>
              <h2 class="mt-2 font-title text-2xl font-bold">Votre progression VIP</h2>
            </div>
            <span class="text-4xl">👑</span>
          </div>

          <div class="mt-6 flex items-center justify-between">
            <div>
              <p class="text-lg font-bold text-[#F2D99B]">Bronze</p>
              <p class="text-xs text-gray-400">Niveau actuel</p>
            </div>
            <div class="text-right">
              <p class="text-lg font-bold text-white">{{ nextVipLevel }}</p>
              <p class="text-xs text-gray-400">Prochain niveau</p>
            </div>
          </div>

          <div class="mt-5 h-2 overflow-hidden rounded-full bg-white/10">
            <div
              class="h-full rounded-full bg-[#D4AF62]"
              :style="{ width: `${vipProgress}%` }"
            ></div>
          </div>

          <p class="mt-3 text-xs text-gray-400">
            Encore {{ formatNumber(vipPointsRemaining) }} points pour atteindre Silver.
          </p>

          <RouterLink to="/vip" class="mt-5 inline-block text-xs font-semibold text-[#D4AF62] hover:text-[#F2D99B]">
            Découvrir les avantages VIP →
          </RouterLink>
        </section>

        <section class="stat-card rounded-2xl border border-white/10 p-6">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs uppercase tracking-widest text-[#D4AF62]">
                Mes récompenses
              </p>
              <h2 class="mt-2 font-title text-2xl font-bold">Bonus actifs</h2>
            </div>
            <span class="text-4xl">🎁</span>
          </div>

          <div class="mt-7 rounded-xl border border-white/10 bg-black/20 p-5">
            <p class="text-sm font-semibold">Aucun bonus actif</p>
            <p class="mt-2 text-xs leading-5 text-gray-400">
              Vos prochaines récompenses virtuelles apparaîtront ici.
            </p>
          </div>

          <RouterLink to="/promotions" class="mt-5 inline-block text-xs font-semibold text-[#D4AF62] hover:text-[#F2D99B]">
            Découvrir les promotions →
          </RouterLink>
        </section>
      </div>

      <!-- Statistiques de jeu -->
      <section class="stat-card mb-8 rounded-2xl border border-white/10 p-6">
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
          <div>
            <h2 class="font-title text-2xl font-bold">Statistiques de jeu</h2>
            <p class="mt-1 text-xs text-gray-500">Résumé de votre activité</p>
          </div>

          <div class="flex gap-2">
            <button
              v-for="period in ['7 jours', '30 jours']"
              :key="period"
              @click="selectedPeriod = period"
              class="rounded-lg border px-4 py-2 text-xs transition"
              :class="selectedPeriod === period
                ? 'border-[#D4AF62] bg-[#D4AF62]/15 text-[#D4AF62]'
                : 'border-white/10 text-gray-400 hover:border-[#D4AF62]/40'"
            >
              {{ period }}
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div class="rounded-xl bg-black/20 p-4">
            <p class="text-xs text-gray-400">Parties jouées</p>
            <p class="mt-2 text-2xl font-bold">0</p>
          </div>
          <div class="rounded-xl bg-black/20 p-4">
            <p class="text-xs text-gray-400">Gains virtuels</p>
            <p class="mt-2 text-2xl font-bold text-[#D4AF62]">0</p>
          </div>
          <div class="rounded-xl bg-black/20 p-4">
            <p class="text-xs text-gray-400">Résultat net virtuel</p>
            <p class="mt-2 text-2xl font-bold">0</p>
          </div>
        </div>

        <p class="mt-4 text-xs text-gray-500">
          Les statistiques seront calculées à partir de votre historique réel de jeu de démonstration.
        </p>
      </section>

      <!-- Activités et jeux -->
      <div class="mb-8 grid grid-cols-1 gap-6 xl:grid-cols-2">

        <section class="stat-card rounded-2xl border border-white/10 p-6">
          <div class="mb-6 flex items-center justify-between">
            <h2 class="font-title text-2xl font-bold">Activités récentes</h2>
            <RouterLink to="/joueur/activites" class="text-xs text-[#D4AF62] hover:text-[#F2D99B]">
              Tout voir →
            </RouterLink>
          </div>

          <p v-if="loading" class="text-sm text-gray-400">
            Chargement des transactions...
          </p>

          <p v-else-if="transactions.length === 0" class="text-sm text-gray-400">
            Aucune activité pour le moment.
          </p>

          <div
            v-for="transaction in transactions"
            :key="transaction.id"
            class="flex items-center justify-between gap-3 border-b border-white/5 py-4 last:border-0"
          >
            <div>
              <p class="text-sm font-semibold">{{ transactionLabel(transaction.type) }}</p>
              <p class="mt-1 text-xs text-gray-500">{{ formatDate(transaction.createdAt) }}</p>
            </div>
            <span class="text-sm font-semibold text-[#D4AF62]">
              {{ formatNumber(transaction.amount) }}
            </span>
          </div>
        </section>

        <section class="stat-card rounded-2xl border border-white/10 p-6">
          <div class="mb-6 flex items-center justify-between">
            <h2 class="font-title text-2xl font-bold">Mes jeux</h2>
            <RouterLink to="/joueur/jeux" class="text-xs text-[#D4AF62] hover:text-[#F2D99B]">
              Voir les jeux →
            </RouterLink>
          </div>

          <div
            v-for="game in games"
            :key="game.name"
            class="mb-3 flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-[#0B0B0D] p-4 last:mb-0"
          >
            <div class="flex items-center gap-3">
              <span class="text-2xl">{{ game.icon }}</span>
              <div>
                <p class="text-sm font-semibold">{{ game.name }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ game.category }}</p>
              </div>
            </div>

            <span class="rounded-full border border-[#D4AF62]/20 px-3 py-1 text-[10px] text-[#D4AF62]">
              {{ game.status }}
            </span>
          </div>
        </section>
      </div>

      <!-- Missions quotidiennes -->
      <section class="stat-card mb-8 rounded-2xl border border-white/10 p-6">
        <div class="mb-6 flex items-center justify-between">
          <div>
            <h2 class="font-title text-2xl font-bold">Missions quotidiennes</h2>
            <p class="mt-1 text-xs text-gray-500">Vos objectifs de démonstration</p>
          </div>
          <span class="text-3xl">🎯</span>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
          <article
            v-for="mission in missions"
            :key="mission.title"
            class="rounded-xl border border-white/10 bg-black/20 p-4"
          >
            <h3 class="text-sm font-semibold">{{ mission.title }}</h3>
            <p class="mt-2 text-xs text-gray-400">{{ mission.description }}</p>

            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-white/10">
              <div
                class="h-full rounded-full bg-[#D4AF62]"
                :style="{ width: `${(mission.progress / mission.total) * 100}%` }"
              ></div>
            </div>

            <div class="mt-3 flex items-center justify-between gap-2">
              <span class="text-[10px] text-gray-500">
                {{ mission.progress }}/{{ mission.total }}
              </span>
              <span class="text-[10px] font-semibold text-[#D4AF62]">
                {{ mission.reward }}
              </span>
            </div>
          </article>
        </div>
      </section>

      <!-- Tournois -->
      <section class="stat-card mb-8 rounded-2xl border border-white/10 p-6">
        <div class="mb-6 flex items-center justify-between">
          <h2 class="font-title text-2xl font-bold">Tournois</h2>
          <RouterLink to="/tournois" class="text-xs text-[#D4AF62] hover:text-[#F2D99B]">
            Tous les tournois →
          </RouterLink>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
          <article
            v-for="tournament in tournaments"
            :key="tournament.name"
            class="rounded-xl border border-white/10 bg-black/20 p-5"
          >
            <div class="flex items-center justify-between gap-2">
              <h3 class="text-sm font-semibold">{{ tournament.name }}</h3>
              <span class="text-[10px] text-[#D4AF62]">{{ tournament.status }}</span>
            </div>
            <p class="mt-3 text-xs text-gray-400">{{ tournament.date }}</p>
            <p class="mt-3 text-sm font-bold text-[#F2D99B]">
              {{ tournament.prize }}
            </p>
          </article>
        </div>
      </section>

      <!-- Roue quotidienne -->
      <section class="vip-card rounded-2xl border border-[#D4AF62]/20 p-6">
        <div class="flex flex-col items-center justify-between gap-5 sm:flex-row">
          <div>
            <p class="text-xs uppercase tracking-widest text-[#D4AF62]">
              Récompense quotidienne
            </p>
            <h2 class="mt-2 font-title text-2xl font-bold">
              La roue Royal
            </h2>
            <p class="mt-2 text-sm text-gray-400">
              Découvrez bientôt votre roue de récompenses virtuelles quotidiennes.
            </p>
          </div>

          <div class="text-6xl">🎡</div>
        </div>
      </section>

      <!-- Bas de page -->
      <footer class="mt-10 border-t border-white/10 pt-5 text-center">
        <p class="text-xs text-gray-500">
          ROYAL CASINO · Plateforme de démonstration · Aucun argent réel
        </p>
      </footer>

    </main>
  </div>
</template>

<style scoped>
.dashboard {
  background-image:
    linear-gradient(rgba(0, 0, 0, 0.88), rgba(0, 0, 0, 0.90)),
    url('../../assets/images/casino-background.png');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
}

.stat-card {
  background: #151518c9;
}

.vip-card {
  background: linear-gradient(135deg, #332513, #17120d);
}
</style>
