
<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router';

const menuOpen = ref(false)

const links = [
  { label: 'Accueil', href: '/' },
  { label: 'Casino', href: '/casino' },
  { label: 'Promotions', href: '#promotions' },
  { label: 'VIP', href: '#vip' },
  { label: 'Tournois', href: '#tournaments' },
  { label: 'Jackpots', href: '#jackpots' },
  { label: 'Gagnants', href: '#winners' }
]

function closeMenu() {
  menuOpen.value = false
}
</script>

<template>
  <header class="fixed left-0 top-0 z-50 w-full bg-[#080706]/95 shadow-xl shadow-black/30 backdrop-blur-xl">

    <!-- Bandeau permanent mode test -->
    <!-- <div class="flex items-center justify-center gap-2 border-b border-[#D4AF62]/20 bg-[#D4AF62]/10 px-3 py-2 text-center">
      <span class="h-2 w-2 rounded-full bg-green-500"></span>
      <span class="text-[9px] font-bold uppercase tracking-[0.15em] text-[#F2D99B] sm:text-xs sm:tracking-[0.25em]">
        Mode test activé — Aucun argent réel
      </span>
    </div> -->

    <nav class="mx-auto flex max-w-[1500px] items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:py-4">

      <!-- Logo -->
      <a href="#home" class="flex shrink-0 items-center gap-2" @click="closeMenu">
        <span class="text-3xl text-[#D4AF62] sm:text-4xl">♛</span>
        <span class="whitespace-nowrap text-base font-black tracking-wide text-[#D4AF62] sm:text-xl">
          ROYAL <span class="text-white">CASINO</span>
        </span>
      </a>

      <!-- Menu ordinateur -->
      <div class="hidden items-center gap-5 xl:gap-6 lg:flex">
        <a
          v-for="link in links"
          :key="link.href"
          :href="link.href"
          class="whitespace-nowrap text-xs font-semibold text-gray-300 transition hover:text-[#D4AF62] xl:text-sm"
          :class="{ 'text-[#D4AF62]': link.href === '#home' }"
        >
          {{ link.label }}
        </a>
      </div>

      <!-- Connexion ordinateur -->
      <div class="hidden shrink-0 items-center gap-2 sm:flex">
        <RouterLink
          :to="{ name: 'login' }" 
          class="rounded-lg border border-[#D4AF62] px-3 py-3 text-center text-sm font-semibold text-[#D4AF62]">
          Connexion
        </RouterLink>

        <RouterLink
          :to="{ name: 'register' }"
          class="rounded-lg bg-gradient-to-r from-[#D4AF62] to-[#F2D99B] px-3 py-3 text-center text-sm font-bold text-black"
        >
          Inscription
        </RouterLink>
      </div>

      <!-- Hamburger mobile -->
      <button
        type="button"
        class="flex h-10 w-10 items-center justify-center rounded-lg border border-[#D4AF62]/40 text-[#D4AF62] lg:hidden"
        :aria-expanded="menuOpen"
        aria-label="Ouvrir le menu"
        @click="menuOpen = !menuOpen"
      >
        <span class="text-2xl">{{ menuOpen ? '×' : '☰' }}</span>
      </button>
    </nav>

    <!-- Menu mobile -->
    <div
      v-if="menuOpen"
      class="border-t border-[#D4AF62]/20 bg-[#0B0B0D] px-5 py-4 lg:hidden"
    >
      <div class="mx-auto flex max-w-xl flex-col gap-1">
        <a
          v-for="link in links"
          :key="link.href"
          :href="link.href"
          class="rounded-lg px-4 py-3 text-sm font-medium text-gray-300 transition hover:bg-[#D4AF62]/10 hover:text-[#D4AF62]"
          @click="closeMenu"
        >
          {{ link.label }}
        </a>

        <div class="mt-3 grid grid-cols-2 gap-3 border-t border-[#D4AF62]/20 pt-4">
          <RouterLink
            :to="{ name: 'login' }" 
            class="rounded-lg border border-[#D4AF62] px-3 py-3 text-center text-sm font-semibold text-[#D4AF62]"
          >
            Connexion
          </RouterLink>

          <RouterLink
            :to="{ name: 'register' }"
            class="rounded-lg bg-gradient-to-r from-[#D4AF62] to-[#F2D99B] px-3 py-3 text-center text-sm font-bold text-black"
          >
            Inscription
          </RouterLink>
        </div>
      </div>
    </div>

  </header>
</template>
