
<script setup>
const offers = [
  {
    id: 1,
    label: 'OFFRE DÉCOUVERTE',
    title: 'Bienvenue dans',
    highlight: 'ROYAL CASINO',
    credits: '1 000',
    description: 'Découvrez notre univers premium grâce à vos crédits virtuels de démonstration.',
    icon: '♛'
  },
  {
    id: 2,
    label: 'EXPÉRIENCE VIP',
    title: 'Pack découverte',
    credits: '500',
    icon: '✦',
    description: 'Explorez nos jeux en mode simulation.'
  },
  {
    id: 3,
    label: 'BONUS DÉMO',
    title: 'Récompense virtuelle',
    credits: '250',
    icon: '◇',
    description: 'Découvrez davantage de fonctionnalités.'
  }
]
</script>

<template>
  <section id="promotions" class="relative overflow-hidden bg-[#0D0B08] px-6 py-28">

    <div class="absolute -left-40 top-20 h-96 w-96 rounded-full bg-[#D4AF62]/10 blur-[130px]"></div>
    <div class="absolute -right-40 bottom-0 h-96 w-96 rounded-full bg-amber-700/10 blur-[130px]"></div>

    <div class="relative mx-auto max-w-7xl">

      <!-- Titre -->
      <div class="mb-14">
        <p class="text-xs font-bold uppercase tracking-[0.4em] text-[#D4AF62]">
          Des privilèges exclusifs
        </p>

        <div class="mt-4 flex flex-wrap items-end justify-between gap-5">
          <h2 class="text-4xl font-bold text-white md:text-5xl">
            L'univers des
            <span class="text-[#D4AF62]">offres Royal</span>
          </h2>

          <span class="text-xs tracking-widest text-gray-500">
            AVANTAGES 100 % VIRTUELS
          </span>
        </div>
      </div>

      <!-- Grande composition promotionnelle -->
      <div class="grid gap-6 lg:grid-cols-5">

        <!-- Offre principale -->
        <article class="group relative flex min-h-[440px] flex-col justify-between overflow-hidden rounded-3xl border border-[#D4AF62]/50 bg-gradient-to-br from-[#44300F] via-[#201808] to-[#090806] p-8 md:p-12 lg:col-span-3">

          <div class="absolute -right-16 top-10 text-[260px] leading-none text-[#D4AF62]/10 transition duration-700 group-hover:rotate-12">
            ♛
          </div>

          <div class="relative z-10">
            <span class="inline-flex rounded-full border border-[#E7C779]/50 bg-black/30 px-4 py-2 text-[10px] font-bold tracking-[0.25em] text-[#F2D99B]">
              {{ offers[0].label }}
            </span>

            <h3 class="mt-10 text-3xl font-semibold leading-tight text-white md:text-5xl">
              {{ offers[0].title }}
              <span class="block text-[#E6BF69]">
                {{ offers[0].highlight }}
              </span>
            </h3>

            <p class="mt-5 max-w-md text-sm leading-7 text-gray-300">
              {{ offers[0].description }}
            </p>
          </div>

          <div class="relative z-10 mt-10 flex flex-wrap items-end justify-between gap-6">
            <div>
              <p class="text-6xl font-black tracking-tight text-[#F2D99B] md:text-7xl">
                {{ offers[0].credits }}
              </p>
              <p class="mt-2 text-xs font-bold tracking-[0.25em] text-[#D4AF62]">
                CRÉDITS VIRTUELS
              </p>
            </div>

            <span class="text-6xl text-[#D4AF62]">✦</span>
          </div>

          <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-transparent via-[#D4AF62] to-transparent"></div>
        </article>

        <!-- Offres secondaires -->
        <div class="flex flex-col gap-6 lg:col-span-2">

          <article
            v-for="offer in offers.slice(1)"
            :key="offer.id"
            class="group relative flex flex-1 items-center gap-5 overflow-hidden rounded-2xl border border-[#D4AF62]/20 bg-[#17130D] p-7 transition duration-500 hover:border-[#D4AF62]/70 hover:bg-[#211A0E]"
          >
            <div class="absolute -right-8 -top-10 text-9xl text-[#D4AF62]/5">
              {{ offer.icon }}
            </div>

            <div class="relative flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-[#D4AF62]/40 bg-[#D4AF62]/10 text-4xl text-[#E6BF69] transition group-hover:scale-105">
              {{ offer.icon }}
            </div>

            <div class="relative min-w-0">
              <p class="text-[9px] font-bold tracking-[0.25em] text-[#D4AF62]">
                {{ offer.label }}
              </p>

              <h3 class="mt-2 text-lg font-bold text-white">
                {{ offer.title }}
              </h3>

              <p class="mt-1 text-xs leading-5 text-gray-400">
                {{ offer.description }}
              </p>

              <p class="mt-3 text-xl font-black text-[#E6BF69]">
                {{ offer.credits }}
                <span class="text-[9px] font-semibold tracking-wider">CRÉDITS</span>
              </p>
            </div>
          </article>

        </div>
      </div>

      <!-- Mention légale -->
      <div class="mt-10 flex flex-wrap items-center justify-center gap-3 border-t border-[#D4AF62]/20 pt-7 text-center">
        <span class="text-[#D4AF62]">♛</span>
        <p class="text-xs tracking-wider text-gray-400">
          CRÉDITS FICTIFS — AUCUNE VALEUR MONÉTAIRE — AUCUN ARGENT RÉEL
        </p>
      </div>

    </div>
  </section>
</template>
