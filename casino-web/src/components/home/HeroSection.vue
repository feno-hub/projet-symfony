
<template>
  <section
    id="home"
    class="relative scroll-mt-32 overflow-hidden bg-[#080706] px-4 pb-12 pt-32 sm:px-6 sm:pb-16 sm:pt-36 lg:pt-40"
  >
    <!-- Lumière de fond -->
    <div
      class="pointer-events-none absolute right-0 top-20 h-[min(90vw,550px)] w-[min(90vw,550px)] rounded-full bg-yellow-600/10 blur-[120px]"
    ></div>

    <div
      class="relative mx-auto grid max-w-[1400px] grid-cols-1 items-center gap-8 lg:grid-cols-2 lg:gap-12"
    >
      <!-- Texte -->
      <div class="z-10 min-w-0 py-8 text-center sm:py-12 lg:text-left">
        <div class="mb-6 flex items-center justify-center gap-3 lg:justify-start">
          <span class="h-px w-8 bg-[#D4AF62] sm:w-12"></span>

          <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-[#D4AF62] sm:text-xs sm:tracking-[0.4em]">
            Bienvenue chez Royal Casino
          </p>
        </div>

        <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl md:text-6xl xl:text-7xl">
          Vivez une expérience

          <span class="block text-[#D4AF62]">
            exceptionnelle.
          </span>
        </h1>

        <p class="mx-auto mt-6 max-w-xl text-sm leading-7 text-gray-400 sm:mt-7 sm:text-base sm:leading-8 md:text-lg lg:mx-0">
          Découvrez notre univers de divertissement premium.
          Profitez de jeux virtuels dans une ambiance élégante
          et immersive.
        </p>

        <!-- Boutons -->
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row sm:flex-wrap lg:justify-start">
          <a
            href=""
            
          >
          </a>

          <RouterLink 
            :to="{ name: 'casino' }"
            class="rounded-lg bg-gradient-to-r from-[#B88A35] to-[#F2D99B] px-6 py-4 text-center text-sm font-bold text-black shadow-lg shadow-yellow-600/20 transition hover:scale-105 sm:px-8 sm:text-base"
          >
            Explorer les jeux →
          </RouterLink>

          <a
            href="#about"
            class="rounded-lg border border-[#D4AF62]/60 px-6 py-4 text-center text-sm font-semibold text-[#D4AF62] transition hover:bg-[#D4AF62] hover:text-black sm:px-8 sm:text-base"
          >
            Découvrir Royal
          </a>
        </div>

        <!-- Mode test -->
        <div class="mt-9 inline-flex max-w-full items-center justify-center gap-2 rounded-full border border-[#D4AF62]/30 bg-[#D4AF62]/5 px-3 py-3 sm:mt-12 sm:gap-3 sm:px-5">
          <span class="h-2 w-2 shrink-0 rounded-full bg-green-500"></span>

          <span class="text-[9px] font-semibold tracking-wider text-[#D4AF62] sm:text-xs">
            MODE TEST — AUCUN ARGENT RÉEL
          </span>
        </div>
      </div>

      <!-- Roulette décorative -->
      <div class="relative flex min-w-0 items-center justify-center py-8 sm:py-12">
        <div
          class="pointer-events-none absolute h-[min(85vw,500px)] w-[min(85vw,500px)] rounded-full bg-[#D4AF62]/10 blur-[100px]"
        ></div>

        <div
          class="relative flex h-[min(78vw,430px)] w-[min(78vw,430px)] items-center justify-center rounded-full border-[8px] border-[#9D762D] bg-gradient-to-br from-[#E8C77B] via-[#5A3D12] to-[#D4AF62] shadow-[0_0_70px_rgba(212,175,98,0.25)] sm:border-[12px]"
        >
          <div class="absolute inset-2 rounded-full border-4 border-[#E8C77B] bg-[#11100D] sm:inset-3"></div>

          <div class="absolute inset-6 rounded-full border-2 border-dashed border-[#D4AF62] sm:inset-8"></div>

          <div 
            class="relative z-10 flex h-[42%] w-[42%] items-center justify-center rounded-full border-4 border-[#D4AF62] bg-gradient-to-br from-[#4A3513] to-black text-5xl shadow-2xl sm:border-8 sm:text-7xl">
            <span class="text-[#F2D99B]">♛</span>
          </div>


          <!-- Décorations casino -->

          <div class="absolute left-[27%] top-[-3%] z-20 -rotate-12 rounded-lg border border-[#D4AF62] bg-[#17130B] px-3 py-2 text-2xl text-red-500 shadow-xl sm:px-4 sm:py-3 sm:text-3xl">
          ♦
          </div>

          <div class="absolute right-[-2%] top-[28%] z-20 rotate-12 rounded-lg border border-[#D4AF62] bg-[#17130B] px-3 py-2 text-2xl text-white shadow-xl sm:px-4 sm:py-3 sm:text-3xl">
          ♠
          </div>

          <div class="absolute bottom-[-3%] left-[59%] z-20 -rotate-12 rounded-lg border border-[#D4AF62] bg-[#17130B] px-3 py-2 text-2xl text-white shadow-xl sm:px-4 sm:py-3 sm:text-3xl">
          ♣
          </div>

          <div class="absolute left-[-2%] top-[59%] z-20 -rotate-12 rounded-lg border border-[#D4AF62] bg-[#17130B] px-3 py-2 text-2xl text-red-500 shadow-xl sm:px-4 sm:py-3 sm:text-3xl">
          ♥
          </div>

          <div class="absolute left-[-3%] top-[12%] z-20 rotate-12 text-4xl drop-shadow-[0_0_12px_rgba(212,175,98,0.5)] sm:text-5xl">
          🎲
          </div>

          <div class="absolute bottom-[10%] right-[-5%] z-20 flex h-12 w-12 items-center justify-center rounded-full border-4 border-[#F2D99B] bg-gradient-to-br from-[#D4AF62] to-[#765019] text-xl font-black text-black shadow-xl sm:h-16 sm:w-16 sm:text-2xl">
          $
          </div>

          <div class="absolute right-[8%] top-[1%] z-20 flex h-10 w-10 items-center justify-center rounded-full border-2 border-[#D4AF62] bg-[#17130B] text-lg text-[#F2D99B] shadow-lg sm:h-12 sm:w-12 sm:text-xl">
          ♛
          </div>

          <div class="absolute bottom-[-2%] right-[17%] z-20 text-3xl text-[#F2D99B] drop-shadow-[0_0_12px_rgba(212,175,98,0.8)] sm:text-4xl">
          ✦
          </div>

        </div>
      </div>
    </div>
  </section>
</template>
