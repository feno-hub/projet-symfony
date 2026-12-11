
<script setup>
const games = [
  {
    id: 1,
    name: 'Lucky Slots',
    category: 'MACHINES À SOUS',
    symbol: '🎰',
    description: 'Découvrez nos machines à sous virtuelles.',
    style: 'from-amber-900/60 via-[#211707] to-black'
  },
  {
    id: 2,
    name: 'Royal Roulette',
    category: 'ROULETTE',
    symbol: '🎡',
    description: 'Explorez une roulette dans un univers élégant.',
    style: 'from-yellow-900/50 via-[#211707] to-black'
  },
  {
    id: 3,
    name: 'Blackjack Elite',
    category: 'JEUX DE CARTES',
    symbol: '🃏',
    description: 'Découvrez le blackjack en simulation.',
    style: 'from-red-950/50 via-[#211707] to-black'
  }
]
</script>

<template>
  <section id="games" class="bg-[#0B0A08] px-6 py-24">

    <div class="mx-auto max-w-7xl">

      <!-- En-tête -->
      <div class="mb-14 text-center">
        <p class="mb-4 text-xs font-semibold uppercase tracking-[0.4em] text-[#D4AF62]">
          Découvrez notre univers
        </p>

        <h2 class="text-4xl font-bold text-white md:text-5xl">
          Nos jeux <span class="text-[#D4AF62]">Premium</span>
        </h2>

        <p class="mx-auto mt-5 max-w-xl text-gray-400">
          Explorez une sélection de divertissements virtuels
          dans une ambiance exclusive.
        </p>
      </div>

      <!-- Cartes -->
      <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

        <article
          v-for="game in games"
          :key="game.id"
          class="group overflow-hidden rounded-2xl border border-[#D4AF62]/20 bg-[#14120E] transition duration-500 hover:-translate-y-2 hover:border-[#D4AF62]/70 hover:shadow-[0_15px_45px_rgba(212,175,98,0.12)]"
        >

          <!-- Illustration décorative -->
          <div
            :class="game.style"
            class="relative flex h-64 items-center justify-center overflow-hidden bg-gradient-to-br"
          >
            <div class="absolute h-48 w-48 rounded-full bg-[#D4AF62]/10 blur-3xl"></div>

            <div class="relative flex h-40 w-40 items-center justify-center rounded-full border border-[#D4AF62]/50 bg-black/30 shadow-[0_0_40px_rgba(212,175,98,0.15)] transition duration-500 group-hover:scale-110">
              <span class="text-7xl drop-shadow-lg">
                {{ game.symbol }}
              </span>
            </div>

            <span class="absolute right-5 top-5 rounded-full border border-[#D4AF62]/40 bg-black/50 px-3 py-2 text-[10px] font-bold tracking-wider text-[#D4AF62]">
              MODE DÉMO
            </span>

            <div class="absolute bottom-0 h-px w-full bg-gradient-to-r from-transparent via-[#D4AF62]/70 to-transparent"></div>
          </div>

          <!-- Contenu -->
          <div class="p-7">

            <p class="mb-3 text-[10px] font-bold tracking-[0.3em] text-[#D4AF62]">
              {{ game.category }}
            </p>

            <h3 class="text-2xl font-bold text-white">
              {{ game.name }}
            </h3>

            <p class="mt-3 min-h-12 text-sm leading-6 text-gray-400">
              {{ game.description }}
            </p>

            <button
              type="button"
              disabled
              class="mt-7 w-full cursor-not-allowed rounded-lg border border-[#D4AF62]/40 py-3 text-sm font-semibold text-[#D4AF62] opacity-80"
            >
              Bientôt disponible
            </button>

          </div>
        </article>

      </div>

      <p class="mt-12 text-center text-xs tracking-wider text-gray-500">
        TOUS LES JEUX SONT FICTIFS — AUCUN ARGENT RÉEL
      </p>

    </div>
  </section>
</template>
