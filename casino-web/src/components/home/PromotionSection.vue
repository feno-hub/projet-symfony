
<script setup>
import { RouterLink } from 'vue-router'

const promotions = [
  {
    id: 1,
    label: 'BIENVENUE',
    title: 'Bonus de bienvenue',
    value: '1 000',
    unit: 'CRÉDITS VIRTUELS',
    description: 'Découvrez Royal Casino avec un premier solde de crédits virtuels.',
    icon: '👑',
    style: 'from-[#D6AD60]/20 via-[#8A642D]/10 to-transparent',
  },
  {
    id: 2,
    label: 'EXPÉRIENCE VIP',
    title: 'Programme Royal VIP',
    value: 'VIP',
    unit: 'AVANTAGES EXCLUSIFS',
    description: 'Découvrez des privilèges, des récompenses et des avantages virtuels.',
    icon: '💎',
    style: 'from-purple-500/20 via-purple-900/10 to-transparent',
  },
  {
    id: 3,
    label: 'RÉCOMPENSE',
    title: 'Récompenses Royal',
    value: '250',
    unit: 'CRÉDITS VIRTUELS',
    description: 'Participez aux futures animations et découvrez nos récompenses.',
    icon: '🎁',
    style: 'from-emerald-500/20 via-emerald-900/10 to-transparent',
  },
]
</script>

<template>
  <section
    id="promotions"
    class="relative overflow-hidden bg-[#101012] px-5 py-24 md:px-10 lg:px-20"
  >
    <!-- Décoration -->
    <div class="pointer-events-none absolute -left-40 top-20 h-80 w-80 rounded-full bg-amber-500/10 blur-[130px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-80 w-80 rounded-full bg-purple-500/5 blur-[130px]"></div>

    <div class="relative mx-auto max-w-7xl">

      <!-- En-tête -->
      <div class="mb-14 text-center">
        <span class="text-xs font-bold uppercase tracking-[0.4em] text-[#D6AD60]">
          Privilèges & récompenses
        </span>

        <h2 class="mt-4 text-3xl font-black text-white md:text-5xl">
          Entrez dans l'univers
          <span class="bg-gradient-to-r from-[#F8E5A7] via-[#D6AD60] to-[#9D6B25] bg-clip-text text-transparent">
            Royal
          </span>
        </h2>

        <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-gray-400 md:text-base">
          Découvrez les avantages et les expériences virtuelles
          imaginés pour les membres de Royal Casino.
        </p>
      </div>

      <!-- Cartes promotions -->
      <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">

        <article
          v-for="promotion in promotions"
          :key="promotion.id"
          class="group relative overflow-hidden rounded-3xl border border-white/10 bg-[#171719] transition duration-500 hover:-translate-y-2 hover:border-[#D6AD60]/50"
        >
          <div
            class="absolute inset-0 bg-gradient-to-br opacity-80"
            :class="promotion.style"
          ></div>

          <div class="relative p-8">

            <div class="flex items-center justify-between">
              <span class="rounded-full border border-[#D6AD60]/30 bg-black/30 px-4 py-2 text-[9px] font-bold tracking-[0.2em] text-[#E8C77E]">
                {{ promotion.label }}
              </span>

              <span class="text-3xl transition duration-500 group-hover:scale-125">
                {{ promotion.icon }}
              </span>
            </div>

            <h3 class="mt-10 text-2xl font-bold text-white">
              {{ promotion.title }}
            </h3>

            <div class="mt-6">
              <span class="bg-gradient-to-r from-[#F8E5A7] to-[#B98535] bg-clip-text text-5xl font-black text-transparent">
                {{ promotion.value }}
              </span>

              <p class="mt-2 text-[10px] font-bold tracking-[0.25em] text-[#D6AD60]">
                {{ promotion.unit }}
              </p>
            </div>

            <p class="mt-6 min-h-[72px] text-sm leading-7 text-gray-400">
              {{ promotion.description }}
            </p>

            <div class="mt-8 border-t border-white/10 pt-5">
              <RouterLink
                :to="{ name: 'register' }"
                class="flex items-center justify-between text-sm font-bold text-[#E8C77E] transition hover:text-white"
              >
                Découvrir
                <span class="text-xl transition group-hover:translate-x-2">→</span>
              </RouterLink>
            </div>

          </div>
        </article>

      </div>

      <!-- Bandeau VIP -->
      <div class="relative mt-16 overflow-hidden rounded-3xl border border-[#D6AD60]/30 bg-gradient-to-r from-[#21190D] via-[#17130D] to-[#21190D] p-8 md:p-12">
        <div class="absolute -right-10 -top-16 text-[180px] opacity-[0.06]">
          👑
        </div>

        <div class="relative flex flex-col items-center justify-between gap-8 md:flex-row">
          <div>
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#D6AD60]">
              Royal VIP Club
            </span>

            <h3 class="mt-3 text-2xl font-black text-white md:text-3xl">
              Le prestige a ses privilèges.
            </h3>

            <p class="mt-3 max-w-xl text-sm leading-7 text-gray-400">
              Un espace dédié aux membres, avec des niveaux VIP et des avantages
              virtuels à découvrir.
            </p>
          </div>

          <RouterLink
            :to="{ name: 'register' }"
            class="shrink-0 rounded-full bg-gradient-to-r from-[#F8E5A7] to-[#B98535] px-8 py-4 text-sm font-black text-[#17110A] transition hover:scale-105"
          >
            Rejoindre Royal Casino
          </RouterLink>
        </div>
      </div>

      <p class="mt-8 text-center text-[10px] uppercase tracking-[0.2em] text-gray-600">
        Avantages de démonstration · Crédits virtuels uniquement · Aucun argent réel
      </p>

    </div>
  </section>
</template>
