
<script setup>
import { RouterLink } from 'vue-router'
</script>

<template>
  <section
    id="home"
    class="relative isolate flex min-h-[720px] items-center overflow-hidden bg-[#080706] px-5 pb-20 pt-32 sm:px-8 lg:min-h-[850px] lg:px-12"
  >
    <!-- Background -->
    <div class="absolute inset-0 -z-20 bg-[radial-gradient(ellipse_at_75%_45%,rgba(174,127,43,0.17),transparent_45%),linear-gradient(110deg,#080706_20%,#100d08_65%,#080706)]"></div>

    <div class="absolute inset-0 -z-10 opacity-[0.07] [background-image:linear-gradient(rgba(212,175,98,0.3)_1px,transparent_1px),linear-gradient(90deg,rgba(212,175,98,0.3)_1px,transparent_1px)] [background-size:55px_55px]"></div>

    <div class="absolute -left-40 top-20 -z-10 h-96 w-96 rounded-full bg-amber-600/10 blur-[130px]"></div>

    <div class="mx-auto grid w-full max-w-[1450px] items-center gap-16 lg:grid-cols-[1.05fr_0.95fr]">

      <!-- Texte principal -->
      <div class="relative z-10 text-center lg:text-left">

        <div class="mb-8 inline-flex items-center gap-3 rounded-full border border-[#D4AF62]/30 bg-[#D4AF62]/5 px-5 py-3">
          <span class="h-2 w-2 animate-pulse rounded-full bg-[#D4AF62]"></span>
          <span class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#E8CC8C]">
            Bienvenue dans l'univers Royal
          </span>
        </div>

        <h1 class="font-serif text-5xl font-bold leading-[1.12] text-white sm:text-6xl md:text-7xl xl:text-[82px]">
          L'art du jeu.
          <span class="mt-2 block bg-gradient-to-r from-[#A8792C] via-[#F4D994] to-[#B78A3D] bg-clip-text text-transparent">
            L'élégance du
          </span>
          <span class="block text-white">prestige.</span>
        </h1>

        <p class="mx-auto mt-8 max-w-xl text-sm leading-8 text-gray-400 sm:text-base lg:mx-0">
          Entrez dans un univers de divertissement virtuel où
          chaque détail est pensé pour vous offrir une expérience
          immersive, élégante et exceptionnelle.
        </p>

        <!-- Actions -->
        <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row lg:justify-start">

          <RouterLink
            :to="{ name: 'casino' }"
            class="group inline-flex items-center justify-center gap-3 rounded-sm bg-gradient-to-r from-[#A8792C] via-[#E8C77B] to-[#B78A3D] px-8 py-4 text-sm font-bold uppercase tracking-wider text-[#130E05] shadow-[0_10px_35px_rgba(212,175,98,0.2)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_15px_45px_rgba(212,175,98,0.35)]"
          >
            Explorer le casino
            <span class="transition group-hover:translate-x-1">→</span>
          </RouterLink>

          <RouterLink
            :to="{ name: 'register' }"
            class="inline-flex items-center justify-center rounded-sm border border-[#D4AF62]/50 px-8 py-4 text-sm font-semibold uppercase tracking-wider text-[#E8CC8C] transition duration-300 hover:border-[#D4AF62] hover:bg-[#D4AF62]/10"
          >
            Créer un compte
          </RouterLink>

        </div>

        <!-- Informations -->
        <div class="mt-12 flex flex-wrap items-center justify-center gap-6 border-t border-white/10 pt-7 lg:justify-start">

          <div>
            <p class="text-2xl font-bold text-[#E8CC8C]">100 %</p>
            <p class="mt-1 text-[9px] uppercase tracking-[0.2em] text-gray-500">Virtuel</p>
          </div>

          <div class="h-10 w-px bg-white/10"></div>

          <div>
            <p class="text-2xl font-bold text-[#E8CC8C]">54</p>
            <p class="mt-1 text-[9px] uppercase tracking-[0.2em] text-gray-500">Jeux prévus</p>
          </div>

          <div class="h-10 w-px bg-white/10"></div>

          <div>
            <p class="text-2xl font-bold text-[#E8CC8C]">12</p>
            <p class="mt-1 text-[9px] uppercase tracking-[0.2em] text-gray-500">Familles</p>
          </div>

        </div>
      </div>

      <!-- Illustration casino -->
      <div class="relative mx-auto flex w-full max-w-[560px] items-center justify-center">

        <!-- Lumière extérieure -->
        <div class="absolute h-[85%] w-[85%] rounded-full bg-[#C99A45]/15 blur-[100px]"></div>

        <!-- Cercles décoratifs -->
        <div class="absolute h-[98%] w-[98%] rounded-full border border-[#D4AF62]/10"></div>
        <div class="absolute h-[88%] w-[88%] rounded-full border border-dashed border-[#D4AF62]/25"></div>

        <!-- Roulette principale -->
        <div class="relative aspect-square w-[82%] rounded-full border-[10px] border-[#9C702D] bg-gradient-to-br from-[#F2D99B] via-[#5D4119] to-[#D4AF62] p-3 shadow-[0_0_100px_rgba(212,175,98,0.25)] sm:border-[14px] sm:p-4">

          <div class="relative flex h-full w-full items-center justify-center rounded-full border-4 border-[#E7C779] bg-[conic-gradient(from_0deg,#8e2020_0deg_30deg,#111_30deg_60deg,#a82020_60deg_90deg,#111_90deg_120deg,#a82020_120deg_150deg,#111_150deg_180deg,#a82020_180deg_210deg,#111_210deg_240deg,#a82020_240deg_270deg,#111_270deg_300deg,#a82020_300deg_330deg,#111_330deg_360deg)] cercle">

            <div class="absolute inset-4 rounded-full border-2 border-[#E8C77B]/70 sm:inset-6"></div>
            <div class="absolute inset-10 rounded-full border border-[#E8C77B]/50 sm:inset-14"></div>

            <!-- Centre -->
            <div class="relative z-10 flex h-[38%] w-[38%] items-center justify-center rounded-full border-4 border-[#E8C77B] bg-gradient-to-br from-[#61471C] via-[#17120A] to-black shadow-[0_0_45px_rgba(0,0,0,0.8)] sm:border-8">
              <span class="font-serif text-6xl text-[#F2D99B] drop-shadow-[0_0_15px_rgba(242,217,155,0.6)] sm:text-8xl">♛</span>
            </div>

            <div class="absolute top-3 left-1/2 -translate-x-1/2 text-sm font-black text-[#F2D99B] sm:top-5 sm:text-lg">0</div>
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 text-sm font-black text-[#F2D99B] sm:bottom-5 sm:text-lg">00</div>
          </div>
        </div>

        <!-- Cartes et symboles autour de la roulette -->

        <!-- Haut gauche : carreau -->
        <div class="absolute left-[10%] top-[10%] z-20 flex h-14 w-10 -rotate-[15deg] items-center justify-center rounded-lg border border-[#D4AF62] bg-[#17120B] text-3xl text-red-500 shadow-xl sm:h-20 sm:w-14 sm:text-4xl">
          ♦
        </div>

        <!-- Haut droite : pique -->
        <div class="absolute right-[10%] top-[8%] z-20 flex h-14 w-10 rotate-[15deg] items-center justify-center rounded-lg border border-[#D4AF62] bg-[#17120B] text-3xl text-white shadow-xl sm:h-20 sm:w-14 sm:text-4xl icon">
          ♠
        </div>

        <!-- Milieu gauche : cœur -->
        <div class="absolute left-[-1%] top-[43%] z-20 flex h-12 w-10 -rotate-[12deg] items-center justify-center rounded-lg border border-[#D4AF62] bg-[#17120B] text-3xl text-red-500 shadow-xl sm:h-16 sm:w-12 sm:text-4xl">
          ♥
        </div>

        <!-- Milieu droite : trèfle -->
        <div class="absolute right-[-1%] top-[43%] z-20 flex h-12 w-10 rotate-[12deg] items-center justify-center rounded-lg border border-[#D4AF62] bg-[#17120B] text-3xl text-white shadow-xl sm:h-16 sm:w-12 sm:text-4xl">
          ♣
        </div>

        <!-- Bas gauche : dés -->
        <div class="absolute bottom-[12%] left-[8%] z-20 rotate-[-12deg] text-4xl drop-shadow-[0_0_15px_rgba(212,175,98,0.6)] sm:text-5xl icon">
          🎲
        </div>

        <!-- Bas droite : jeton -->
        <div class="absolute bottom-[10%] right-[8%] z-20 flex h-14 w-14 rotate-12 items-center justify-center rounded-full border-4 border-[#F2D99B] bg-gradient-to-br from-[#D4AF62] to-[#765019] text-xl font-black text-black shadow-xl sm:h-16 sm:w-16 sm:text-2xl icon" >
          7
        </div>

        <!-- Haut centre : étoile -->
        <div class="absolute left-1/2 top-[-2%] z-20 -translate-x-1/2 text-3xl text-[#F2D99B] drop-shadow-[0_0_15px_rgba(212,175,98,0.8)] sm:text-4xl">
          ✦
        </div>

        <!-- Bas centre : couronne -->
        <div class="absolute bottom-[-2%] left-1/2 z-20 -translate-x-1/2 text-4xl text-[#E8C77B] drop-shadow-[0_0_15px_rgba(212,175,98,0.8)] sm:text-5xl">
          ♛
        </div>

        <!-- Petites étoiles -->
        <div class="absolute left-[23%] top-[27%] z-20 text-xl text-[#F2D99B] sm:text-2xl">✧</div>
        <div class="absolute right-[23%] bottom-[27%] z-20 text-xl text-[#F2D99B] sm:text-2xl">✧</div>

      </div>


    </div>

    <!-- Mention mode test -->
    <div class="absolute bottom-5 left-0 right-0 flex justify-center px-4">
      <p class="rounded-full border border-[#D4AF62]/20 bg-black/40 px-5 py-3 text-center text-[9px] font-semibold tracking-[0.2em] text-[#D4AF62] sm:text-[10px]">
        MODE TEST · CRÉDITS VIRTUELS · AUCUN ARGENT RÉEL
      </p>
    </div>

  </section>
</template>

<style scoped>
.cercle {
  animation: rotation 2s linear infinite;
}

.icon {
  animation: scales 2s linear infinite alternate;
}

@keyframes rotation {
  to {
    transform: rotate(360deg);
  }
}

@keyframes scales {
  to {
    transform: scale(1.5);
  }
}
</style>
