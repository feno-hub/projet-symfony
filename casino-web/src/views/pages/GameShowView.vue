
<script setup>
import Footer from '@/components/layouts/Footer.vue'
import Navbar from '@/components/layouts/Navbar.vue'
import { computed, ref, onMounted } from 'vue'
import { useRoute, RouterLink } from 'vue-router'
import api from '@/services/api'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()

const authStore = useAuthStore()

// Portefeuille virtuel
const balance = ref('0.00')
const currency = ref('EUR')

// Jeu Lucky Slots
const selectedBet = ref(10)
const symbols = ref(['❔', '❔', '❔'])
const spinning = ref(false)
const gameMessage = ref('')
const gameWon = ref(false)
const payout = ref('0.00')
const multiplier = ref(0)

// Récupération du portefeuille
async function loadWallet() {
  if (!authStore.isAuthenticated) return

  try {
    const response = await api.get('/api/wallet')

    if (response.data.success) {
      balance.value = response.data.wallet.balance
      currency.value = response.data.wallet.currency
    }
  } catch (error) {
    console.error('Erreur de chargement du portefeuille :', error)
  }
}


// Lancement d'une partie avec animation réaliste
async function playLuckySlots() {
  if (spinning.value) return

  spinning.value = true
  gameMessage.value = ''
  gameWon.value = false

  const reelTimers = []
  const availableSymbols = ['🍒', '🍋', '🍊', '🔔', '💎', '7️⃣']

  // Préparation des rouleaux
  symbols.value = ['❔', '❔', '❔']

  try {
    // Démarrage du défilement des trois rouleaux
    for (let i = 0; i < 3; i++) {
      const timer = setInterval(() => {
        const newSymbols = [...symbols.value]

        newSymbols[i] =
          availableSymbols[
            Math.floor(Math.random() * availableSymbols.length)
          ]

        symbols.value = newSymbols
      }, 65 + i * 10)

      reelTimers.push(timer)
    }

    // Demande du résultat au serveur Symfony
    const response = await api.post('/api/games/lucky-slots/spin', {
      bet: selectedBet.value
    })

    const result = response.data

    // Arrêt successif des rouleaux
    for (let i = 0; i < 3; i++) {
      clearInterval(reelTimers[i])

      const finalSymbols = [...symbols.value]
      finalSymbols[i] = result.symbols[i]
      symbols.value = finalSymbols

      // Petite pause avant l'arrêt du rouleau suivant
      await new Promise(resolve => setTimeout(resolve, 500))
    }

    // Mise à jour du portefeuille
    balance.value = result.balance
    payout.value = result.payout
    multiplier.value = result.multiplier
    gameWon.value = result.win

    gameMessage.value = result.win
      ? `Félicitations ! Vous gagnez ${result.payout} crédits !`
      : 'Dommage ! Essayez encore.'

  } catch (error) {
    gameMessage.value =
      error.response?.data?.message ||
      'Impossible de lancer la partie. Réessayez.'

  } finally {
    // Nettoyage des animations
    reelTimers.forEach(timer => clearInterval(timer))
    spinning.value = false
  }
}

onMounted(() => {
  loadWallet()
})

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

        <!-- Lucky Slots -->
        <section
          v-if="route.params.id === '1' && authStore.isAuthenticated"
          class="mt-10 rounded-3xl border border-[#D4AF62]/30 bg-gradient-to-b from-[#1C1710] to-[#080706] p-6 sm:p-10"
        >
          <div class="text-center">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#D4AF62]">
              Royal Casino
            </p>

            <h2 class="mt-3 text-3xl font-black text-[#F2D99B]">
              Lucky Slots
            </h2>

            <p class="mt-2 text-sm text-gray-400">
              Alignez trois symboles identiques pour gagner !
            </p>
          </div>

          <!-- Solde -->
          <div class="mx-auto mt-8 max-w-sm rounded-xl border border-[#D4AF62]/30 bg-black/50 p-5 text-center">
            <p class="text-xs uppercase tracking-widest text-gray-400">
              Votre solde virtuel
            </p>

            <p class="mt-2 text-3xl font-black text-[#F2D99B]">
              {{ Number(balance).toLocaleString('fr-FR', {
                minimumFractionDigits: 2
              }) }} {{ currency }}
            </p>
          </div>

          <!-- Rouleaux -->
          <div class="mx-auto mt-10 flex max-w-xl justify-center gap-3 sm:gap-6">
            <div
              v-for="(symbol, index) in symbols"
              :key="index"
              class="flex h-24 w-24 items-center justify-center rounded-2xl border-2 border-[#D4AF62]/60 bg-black text-4xl shadow-[0_0_25px_rgba(212,175,98,0.15)] sm:h-32 sm:w-32 sm:text-6xl"
              :class="{
                'reel-spinning': spinning,
                'reel-won': gameWon && !spinning
              }"
            >
              {{ symbol }}
            </div>
          </div>
          
          <!-- Message de résultat -->
          <div
            v-if="gameMessage"
            class="mt-8 text-center"
            :class="gameWon ? 'text-[#F2D99B]' : 'text-gray-300'"
          >
            <div v-if="gameWon" class="victory-panel relative overflow-hidden rounded-2xl border border-[#D4AF62]/70 bg-gradient-to-b from-[#3A2B0D] via-[#1C1710] to-black p-6 sm:p-8">

              <div class="victory-stars">✨ ✦ ✨ ✦ ✨</div>

              <p class="jackpot-title text-3xl font-black tracking-widest sm:text-5xl">
                JACKPOT !
              </p>

              <p class="mt-4 text-lg font-semibold">
                FÉLICITATIONS !
              </p>

              <p class="mt-3 text-sm text-[#E8D29A]">
                Vous remportez
              </p>

              <p class="victory-amount mt-2 text-3xl font-black sm:text-4xl">
                +{{ Number(payout).toLocaleString('fr-FR') }}
                {{ currency }}
              </p>

              <div class="mt-4 inline-block rounded-full border border-[#D4AF62]/50 bg-black/40 px-5 py-2 text-sm font-bold">
                Multiplicateur : x{{ multiplier }}
              </div>
            </div>

            <p v-else class="text-lg font-bold">
              {{ gameMessage }}
            </p>
          </div>

          <!-- Mise -->
          <div class="mt-10 text-center">
            <p class="mb-4 text-sm font-bold text-gray-300">
              Choisissez votre mise
            </p>

            <div class="flex flex-wrap justify-center gap-3">
              <button
                v-for="bet in [10, 20, 50, 100]"
                :key="bet"
                type="button"
                :disabled="spinning"
                @click="selectedBet = bet"
                class="rounded-lg border px-6 py-3 font-bold transition"
                :class="selectedBet === bet
                  ? 'border-[#F2D99B] bg-[#D4AF62] text-black'
                  : 'border-[#D4AF62]/30 bg-black text-[#F2D99B] hover:bg-[#D4AF62]/10'"
              >
                {{ bet }}
              </button>
            </div>
          </div>

          <!-- Bouton -->
          <div class="mt-8 text-center">
            <button
              type="button"
              :disabled="spinning"
              @click="playLuckySlots"
              class="rounded-xl bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-12 py-4 text-lg font-black text-black shadow-lg transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-50"
            >
              {{ spinning ? 'PARTIE EN COURS...' : '🎰 LANCER LA PARTIE' }}
            </button>
          </div>

        </section>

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

<style scoped>
.reel-spinning {
  animation: reelSpin 0.12s infinite;
  box-shadow: 0 0 30px rgba(212, 175, 98, 0.55);
  border-color: #F2D99B;
}

@keyframes reelSpin {
  0% {
    transform: translateY(-4px) rotateX(5deg);
  }

  50% {
    transform: translateY(4px) rotateX(-5deg);
  }

  100% {
    transform: translateY(-4px) rotateX(5deg);
  }
}

.reel-won {
  border-color: #F2D99B;
  box-shadow:
    0 0 15px rgba(242, 217, 155, 0.8),
    0 0 35px rgba(212, 175, 98, 0.7),
    inset 0 0 20px rgba(242, 217, 155, 0.2);
  animation: victoryGlow 1s ease-in-out infinite alternate;
}

@keyframes victoryGlow {
  from {
    box-shadow: 0 0 15px rgba(242, 217, 155, 0.5);
    transform: scale(1);
  }

  to {
    box-shadow: 0 0 40px rgba(242, 217, 155, 1);
    transform: scale(1.05);
  }
}


.victory-panel {
  animation: victoryAppear 0.7s ease-out both;
  box-shadow: 0 0 25px rgba(212, 175, 98, 0.25);
}

.jackpot-title {
  color: #F2D99B;
  text-shadow:
    0 0 10px rgba(242, 217, 155, 0.9),
    0 0 25px rgba(212, 175, 98, 0.8);
  animation: jackpotPulse 1.2s ease-in-out infinite alternate;
}

.victory-amount {
  color: #F2D99B;
  text-shadow: 0 0 18px rgba(242, 217, 155, 0.8);
  animation: amountAppear 0.8s ease-out both;
}

.victory-stars {
  margin-bottom: 12px;
  font-size: 25px;
  animation: starsGlow 1.5s ease-in-out infinite alternate;
}

@keyframes victoryAppear {
  from {
    opacity: 0;
    transform: translateY(25px) scale(0.9);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@keyframes jackpotPulse {
  from { transform: scale(1); }
  to { transform: scale(1.08); }
}

@keyframes amountAppear {
  from {
    opacity: 0;
    transform: scale(0.6);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes starsGlow {
  from { opacity: 0.5; }
  to { opacity: 1; }
}

</style>