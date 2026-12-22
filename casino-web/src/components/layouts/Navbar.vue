
<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const menuOpen = ref(false)
const authStore = useAuthStore()

const links = [
  { label: 'Accueil', href: '/' },
  { label: 'Casino', href: '/casino' },
  { label: 'Promotions', href: '/promotions' },
  { label: 'VIP', href: '/vip' },
  { label: 'Tournois', href: '/tournois' },
  { label: 'Jackpots', href: '/jackpots' },
  { label: 'Gagnants', href: '/gagnant' }
]

function closeMenu() {
  menuOpen.value = false
}
</script>

<template>
  <header
    class="fixed left-0 top-0 z-50 w-full border-b border-[#D4AF62]/15 bg-[#080706]/95 shadow-xl shadow-black/30 backdrop-blur-xl"
  >
    <nav
      class="mx-auto flex max-w-[1500px] items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-10 lg:py-4"
    >
      <!-- Logo -->
      <RouterLink
        to="/"
        class="flex shrink-0 items-center gap-2"
        @click="closeMenu"
      >
        <span class="text-3xl text-[#D4AF62] sm:text-4xl">♛</span>

        <span class="whitespace-nowrap text-base font-black tracking-wide text-[#D4AF62] sm:text-xl">
          ROYAL <span class="text-white">CASINO</span>
        </span>
      </RouterLink>

      <!-- Navigation ordinateur -->
      <div class="hidden items-center gap-4 lg:flex xl:gap-6">
        <RouterLink
          v-for="link in links"
          :key="link.href"
          :to="link.href"
          exact-active-class="!text-[#D4AF62] after:w-full"
          class="relative whitespace-nowrap py-2 text-xs font-semibold text-gray-300 transition duration-300 hover:text-[#D4AF62] after:absolute after:bottom-0 after:left-0 after:h-[2px] after:w-0 after:bg-[#D4AF62] after:transition-all after:duration-300 hover:after:w-full xl:text-sm"
        >
          {{ link.label }}
        </RouterLink>
      </div>

      <!-- Actions ordinateur -->
      <div class="hidden shrink-0 items-center gap-3 lg:flex">

        <RouterLink
          v-if="authStore.isAuthenticated"
          to="/joueur/espace"
          class="flex items-center gap-2 rounded-sm bg-gradient-to-r from-[#A8792C] to-[#E8C77B] px-6 py-3 text-xs font-bold uppercase tracking-wider text-black shadow-lg transition hover:-translate-y-1"
        >
          <span>👤</span>
          Mon profil
        </RouterLink>

        <template v-else>
          <RouterLink
            :to="{ name: 'login' }"
            class="rounded-sm border border-[#D4AF62]/60 px-5 py-3 text-xs font-bold uppercase tracking-wider text-[#D4AF62] transition hover:bg-[#D4AF62]/10"
          >
            Connexion
          </RouterLink>

          <RouterLink
            :to="{ name: 'register' }"
            class="rounded-sm bg-gradient-to-r from-[#A8792C] via-[#E8C77B] to-[#B78A3D] px-5 py-3 text-xs font-bold uppercase tracking-wider text-black shadow-lg transition hover:-translate-y-1"
          >
            Inscription
          </RouterLink>
        </template>

      </div>

      <!-- Bouton menu mobile -->
      <button
        type="button"
        class="flex h-10 w-10 items-center justify-center rounded-sm border border-[#D4AF62]/40 text-[#D4AF62] transition hover:bg-[#D4AF62]/10 lg:hidden"
        :aria-expanded="menuOpen"
        aria-controls="mobile-menu"
        :aria-label="menuOpen ? 'Fermer le menu' : 'Ouvrir le menu'"
        @click="menuOpen = !menuOpen"
      >
        <span class="text-2xl">
          {{ menuOpen ? '×' : '☰' }}
        </span>
      </button>
    </nav>

    <!-- Navigation mobile -->
    <Transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="-translate-y-3 opacity-0"
      enter-to-class="translate-y-0 opacity-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="translate-y-0 opacity-100"
      leave-to-class="-translate-y-3 opacity-0"
    >
      <div
        v-if="menuOpen"
        id="mobile-menu"
        class="border-t border-[#D4AF62]/20 bg-[#0B0B0D] px-5 py-5 lg:hidden"
      >
        <div class="mx-auto flex max-w-xl flex-col gap-1">

          <RouterLink
            v-for="link in links"
            :key="link.href"
            :to="link.href"
            exact-active-class="!bg-[#D4AF62]/10 !text-[#D4AF62]"
            class="rounded-sm px-4 py-3 text-sm font-medium text-gray-300 transition duration-300 hover:bg-[#D4AF62]/10 hover:text-[#D4AF62]"
            @click="closeMenu"
          >
            {{ link.label }}
          </RouterLink>

          <!-- Actions mobile -->
          <div class="mt-4 border-t border-[#D4AF62]/20 pt-5">

            <RouterLink
              v-if="authStore.isAuthenticated"
              to="/joueur/espace"
              class="block rounded-sm bg-gradient-to-r from-[#A8792C] to-[#E8C77B] px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-black"
              @click="closeMenu"
            >
              👤 Mon profil
            </RouterLink>

            <div v-else class="grid grid-cols-2 gap-3">
              <RouterLink
                :to="{ name: 'login' }"
                class="rounded-sm border border-[#D4AF62]/60 px-3 py-3 text-center text-xs font-bold uppercase tracking-wider text-[#D4AF62]"
                @click="closeMenu"
              >
                Connexion
              </RouterLink>

              <RouterLink
                :to="{ name: 'register' }"
                class="rounded-sm bg-gradient-to-r from-[#A8792C] to-[#E8C77B] px-3 py-3 text-center text-xs font-bold uppercase tracking-wider text-black"
                @click="closeMenu"
              >
                Inscription
              </RouterLink>
            </div>

          </div>

          <p class="mt-5 text-center text-[9px] uppercase tracking-[0.2em] text-[#D4AF62]/50">
            Royal Casino · Univers Premium
          </p>
        </div>
      </div>
    </Transition>
  </header>
</template>
