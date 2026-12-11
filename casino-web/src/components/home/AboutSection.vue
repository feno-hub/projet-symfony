
<script setup>
const values = [
  {
    number: '01',
    icon: '♛',
    title: 'Élégance & Prestige',
    description: 'Un univers visuel raffiné inspiré des établissements de divertissement haut de gamme.'
  },
  {
    number: '02',
    icon: '✦',
    title: 'Divertissement',
    description: 'Une collection de jeux fictifs pour découvrir une expérience immersive et interactive.'
  },
  {
    number: '03',
    icon: '◇',
    title: 'Expérience moderne',
    description: 'Une plateforme intuitive, accessible et agréable sur ordinateur, tablette et mobile.'
  }
]
</script>

<template>
  <section id="about" class="relative overflow-hidden bg-[#090806] px-6 py-28">

    <!-- Lumières décoratives -->
    <div class="absolute left-1/2 top-0 h-[450px] w-[450px] -translate-x-1/2 rounded-full bg-[#D4AF62]/10 blur-[150px]"></div>

    <div class="relative mx-auto max-w-7xl">

      <!-- En-tête -->
      <div class="text-center">
        <p class="text-xs font-bold uppercase tracking-[0.5em] text-[#D4AF62]">
          L'esprit Royal Casino
        </p>

        <h2 class="mt-6 text-4xl font-black text-white md:text-6xl">
          L'excellence au cœur de
          <span class="block text-[#D4AF62]">notre univers.</span>
        </h2>

        <p class="mx-auto mt-6 max-w-2xl text-sm leading-8 text-gray-400 md:text-base">
          Bienvenue dans ROYAL CASINO, une plateforme de divertissement
          virtuel imaginée pour offrir une expérience élégante,
          moderne et immersive.
        </p>
      </div>

      <!-- Emblème central -->
      <div class="relative mx-auto my-20 flex max-w-3xl flex-col items-center overflow-hidden rounded-3xl border border-[#D4AF62]/30 bg-gradient-to-br from-[#30220E] via-[#151109] to-[#090806] px-6 py-16">

        <div class="absolute inset-0 bg-[radial-gradient(circle,rgba(212,175,98,0.13),transparent_65%)]"></div>

        <div class="relative flex h-36 w-36 items-center justify-center rounded-full border-2 border-[#D4AF62] bg-black/50 shadow-[0_0_70px_rgba(212,175,98,0.2)]">
          <span class="text-7xl text-[#F2D99B]">♛</span>
        </div>

        <h3 class="relative mt-8 text-3xl font-black tracking-[0.18em] text-[#D4AF62] md:text-5xl">
          ROYAL CASINO
        </h3>

        <div class="relative mt-5 h-px w-40 bg-gradient-to-r from-transparent via-[#D4AF62] to-transparent"></div>

        <p class="relative mt-5 text-center text-xs tracking-[0.4em] text-gray-300">
          L'ÉLÉGANCE DU DIVERTISSEMENT
        </p>

      </div>

      <!-- Valeurs -->
      <div class="mb-12 text-center">
        <p class="text-xs font-bold uppercase tracking-[0.4em] text-[#D4AF62]">
          Notre identité
        </p>

        <h3 class="mt-4 text-3xl font-bold text-white md:text-4xl">
          Ce qui nous <span class="text-[#D4AF62]">distingue</span>
        </h3>
      </div>

      <div class="grid gap-6 md:grid-cols-3">

        <article
          v-for="value in values"
          :key="value.number"
          class="group relative overflow-hidden rounded-2xl border border-[#D4AF62]/20 bg-[#15120C] p-8 transition duration-500 hover:-translate-y-2 hover:border-[#D4AF62]/70 hover:shadow-[0_15px_40px_rgba(212,175,98,0.10)]"
        >
          <div class="flex items-center justify-between">
            <span class="text-xs tracking-widest text-[#D4AF62]/60">
              {{ value.number }}
            </span>

            <span class="text-4xl text-[#D4AF62] transition duration-500 group-hover:scale-110">
              {{ value.icon }}
            </span>
          </div>

          <h4 class="mt-9 text-xl font-bold text-white">
            {{ value.title }}
          </h4>

          <p class="mt-4 text-sm leading-7 text-gray-400">
            {{ value.description }}
          </p>

          <div class="mt-8 h-px w-12 bg-[#D4AF62] transition-all duration-500 group-hover:w-full"></div>
        </article>

      </div>

      <!-- Mode test -->
      <p class="mt-16 text-center text-[10px] font-semibold tracking-[0.3em] text-[#D4AF62]">
        ROYAL CASINO — EXPÉRIENCE VIRTUELLE — AUCUN ARGENT RÉEL
      </p>

    </div>
  </section>
</template>
