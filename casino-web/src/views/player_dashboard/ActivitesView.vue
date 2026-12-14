
<script setup>
import { ref, computed, onMounted } from 'vue'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'
// import { getWallet, getWalletTransactions } from '@/Services/wallet'

const balance = ref('0.00')
const currency = ref('EUR')
const transactions = ref([])
const loading = ref(true)
const error = ref('')
const activeFilter = ref('Tous')

const filters = ['Tous', 'Bonus', 'Crédits', 'Autres']

const filteredTransactions = computed(() => {
  if (activeFilter.value === 'Tous') {
    return transactions.value
  }

  if (activeFilter.value === 'Bonus') {
    return transactions.value.filter(transaction =>
      transaction.type?.toLowerCase().includes('bonus')
    )
  }

  if (activeFilter.value === 'Crédits') {
    return transactions.value.filter(transaction =>
      ['credit', 'recharge', 'gain'].includes(transaction.type?.toLowerCase())
    )
  }

  return transactions.value.filter(transaction =>
    !['bonus', 'credit', 'recharge', 'gain'].includes(
      transaction.type?.toLowerCase()
    )
  )
})

function formatAmount(amount) {
  return Number(amount ?? 0).toLocaleString('fr-FR')
}

function formatDate(date) {
  if (!date) return 'Date inconnue'

  const parsedDate = new Date(date)

  if (Number.isNaN(parsedDate.getTime())) return 'Date inconnue'

  return parsedDate.toLocaleString('fr-FR', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

function transactionLabel(type) {
  const labels = {
    bonus: 'Bonus virtuel',
    credit: 'Crédits virtuels',
    recharge: 'Crédits ajoutés',
    debit: 'Utilisation de crédits',
    gain: 'Gain virtuel',
    perte: 'Perte virtuelle',
    referral: 'Bonus de parrainage',
  }

  return labels[type?.toLowerCase()] || type || 'Activité'
}

function transactionIcon(type) {
  const icons = {
    bonus: '🎁',
    credit: '🪙',
    recharge: '💰',
    debit: '🎮',
    gain: '🏆',
    perte: '🎲',
    referral: '🤝',
  }

  return icons[type?.toLowerCase()] || '✦'
}

function transactionAmountClass(amount) {
  const value = Number(amount ?? 0)

  if (value > 0) return 'text-emerald-400'
  if (value < 0) return 'text-red-400'

  return 'text-gray-400'
}

async function loadActivities() {
  loading.value = true
  error.value = ''

  try {
    const [walletResponse, historyResponse] = await Promise.all([
      getWallet(),
      getWalletTransactions(50, 0),
    ])

    if (walletResponse.success) {
      balance.value = walletResponse.wallet.balance
      currency.value = walletResponse.wallet.currency
    }

    if (historyResponse.success) {
      transactions.value = historyResponse.transactions
    } else {
      transactions.value = []
    }
  } catch (err) {
    console.error('Erreur chargement activités :', err)
    error.value = 'Impossible de charger vos activités pour le moment.'
  } finally {
    loading.value = false
  }
}

onMounted(loadActivities)
</script>

<template>
  <div class="activities-page min-h-screen text-white">

    <SidebarLeft />

    <main class="min-h-screen px-5 pb-12 pt-24 sm:px-8 lg:ml-[250px] lg:px-8 lg:pt-8 xl:px-10">

      <!-- En-tête -->
      <header class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-[#D4AF62]">
          Espace joueur
        </p>

        <h1 class="mt-3 font-title text-3xl font-bold sm:text-4xl">
          Historique des activités
        </h1>

        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-400">
          Retrouvez les mouvements de vos crédits virtuels et consultez
          l'historique des opérations de votre compte.
        </p>
      </header>

      <!-- Mode test -->
      <section class="mb-8 rounded-xl border border-[#D4AF62]/30 bg-[#D4AF62]/10 p-4">
        <div class="flex items-start gap-3">
          <span class="text-xl">🛡️</span>
          <div>
            <h2 class="text-sm font-bold text-[#F2D99B]">
              HISTORIQUE EN MODE TEST
            </h2>
            <p class="mt-1 text-xs leading-5 text-gray-400">
              Toutes les opérations affichées concernent des crédits virtuels
              sans valeur monétaire réelle.
            </p>
          </div>
        </div>
      </section>

      <!-- Résumé -->
      <section class="mb-8 grid gap-4 sm:grid-cols-2">

        <article class="activity-card rounded-2xl border border-white/10 p-6">
          <div class="flex items-center justify-between">
            <p class="text-sm text-gray-400">Solde actuel</p>
            <span class="text-2xl">💰</span>
          </div>

          <h2 v-if="loading" class="mt-4 text-2xl text-gray-400">
            Chargement...
          </h2>

          <h2 v-else class="mt-4 font-title text-3xl font-bold text-[#F2D99B]">
            {{ formatAmount(balance) }} {{ currency }}
          </h2>

          <p class="mt-2 text-xs text-gray-500">
            Crédits virtuels disponibles
          </p>
        </article>

        <article class="activity-card rounded-2xl border border-white/10 p-6">
          <div class="flex items-center justify-between">
            <p class="text-sm text-gray-400">Nombre d'activités</p>
            <span class="text-2xl">📊</span>
          </div>

          <h2 class="mt-4 font-title text-3xl font-bold text-[#F2D99B]">
            {{ transactions.length }}
          </h2>

          <p class="mt-2 text-xs text-gray-500">
            Opérations enregistrées
          </p>
        </article>

      </section>

      <!-- Historique -->
      <section class="activity-card rounded-2xl border border-white/10 p-5 md:p-7">

        <div class="mb-7">
          <h2 class="font-title text-2xl font-bold">
            Historique des opérations
          </h2>

          <p class="mt-2 text-xs text-gray-500">
            Consultez les dernières opérations enregistrées sur votre compte.
          </p>
        </div>

        <!-- Filtres -->
        <div class="mb-7 flex flex-wrap gap-2">
          <button
            v-for="filter in filters"
            :key="filter"
            @click="activeFilter = filter"
            class="rounded-full border px-4 py-2 text-xs font-semibold transition"
            :class="activeFilter === filter
              ? 'border-[#D4AF62] bg-[#D4AF62] text-black'
              : 'border-white/10 bg-[#1C1C1F] text-gray-400 hover:border-[#D4AF62]'"
          >
            {{ filter }}
          </button>
        </div>

        <!-- Chargement -->
        <div v-if="loading" class="py-16 text-center">
          <span class="text-3xl">⌛</span>
          <p class="mt-4 text-sm text-[#D4AF62]">
            Chargement de vos activités...
          </p>
        </div>

        <!-- Erreur -->
        <div
          v-else-if="error"
          class="rounded-xl border border-red-500/20 bg-red-500/5 p-6 text-center"
        >
          <p class="text-sm text-red-400">{{ error }}</p>

          <button
            @click="loadActivities"
            class="mt-4 rounded-full border border-[#D4AF62]/40 px-5 py-2 text-xs text-[#D4AF62] transition hover:bg-[#D4AF62] hover:text-black"
          >
            Réessayer
          </button>
        </div>

        <!-- Liste -->
        <div v-else-if="filteredTransactions.length" class="space-y-3">

          <article
            v-for="transaction in filteredTransactions"
            :key="transaction.id"
            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-white/5 bg-[#0B0B0D] p-4 transition hover:border-[#D4AF62]/30"
          >
            <div class="flex min-w-0 items-center gap-4">

              <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#D4AF62]/20 bg-[#D4AF62]/10 text-xl">
                {{ transactionIcon(transaction.type) }}
              </div>

              <div class="min-w-0">
                <h3 class="truncate text-sm font-semibold">
                  {{ transactionLabel(transaction.type) }}
                </h3>

                <p class="mt-1 text-xs text-gray-400">
                  {{ transaction.description || 'Activité du compte' }}
                </p>

                <p class="mt-1 text-[10px] text-gray-500">
                  {{ formatDate(transaction.createdAt) }}
                </p>
              </div>
            </div>

            <div class="text-right">
              <p
                class="text-sm font-bold"
                :class="transactionAmountClass(transaction.amount)"
              >
                {{ Number(transaction.amount) > 0 ? '+' : '' }}{{ formatAmount(transaction.amount) }}
              </p>

              <p class="mt-1 text-[10px] text-gray-500">
                {{ currency }} · Virtuel
              </p>
            </div>
          </article>

        </div>

        <!-- Aucune activité -->
        <div v-else class="py-16 text-center">

          <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#D4AF62]/20 bg-[#D4AF62]/5 text-3xl">
            ◷
          </div>

          <h3 class="mt-5 text-lg font-bold">
            {{ activeFilter === 'Tous'
              ? 'Aucune activité pour le moment'
              : 'Aucune opération dans cette catégorie' }}
          </h3>

          <p class="mx-auto mt-2 max-w-sm text-xs leading-6 text-gray-500">
            Vos mouvements de crédits virtuels apparaîtront ici
            lorsqu'une opération sera enregistrée.
          </p>
        </div>

      </section>

      <!-- Pied de page -->
      <footer class="mt-10 border-t border-white/10 pt-5 text-center">
        <p class="text-xs text-gray-500">
          ROYAL CASINO · Plateforme de démonstration · Aucun argent réel
        </p>
      </footer>

    </main>
  </div>
</template>

<style scoped>
.activities-page {
  background-image:
    linear-gradient(rgba(0, 0, 0, 0.88), rgba(0, 0, 0, 0.90)),
    url('../../assets/images/casino-background.png');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
}

.activity-card {
  background: #151518c9;
}
</style>
