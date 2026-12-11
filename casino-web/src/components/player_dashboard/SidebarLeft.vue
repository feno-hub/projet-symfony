
<script setup>
import { ref } from 'vue'
import { RouterLink } from 'vue-router';

const isOpen = ref(false)

const closeMenu = () => {
  isOpen.value = false
}

</script>

<template>
  <!-- <> -->

    <!-- BOUTON BURGER : MOBILE -->
    <button
      @click="isOpen = !isOpen"
      class="fixed left-5 top-5 z-[60] flex h-11 w-11
             items-center justify-center rounded-lg
             border border-[#D4AF62]/30 bg-[#151310]
             text-[#D4AF62] shadow-lg lg:hidden"
      :aria-label="isOpen ? 'Fermer le menu' : 'Ouvrir le menu'"
      :aria-expanded="isOpen"
    >
      <span class="text-2xl">
        {{ isOpen ? '✕' : '☰' }}
      </span>
    </button>

    <!-- FOND SOMBRE -->
    <Transition name="fade">
      <div
        v-if="isOpen"
        @click="closeMenu"
        class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm lg:hidden"
      ></div>
    </Transition>

    <!-- SIDEBAR -->
    <aside
      class="fixed inset-y-0 left-0 z-50 w-[280px]
             overflow-y-auto border-r border-white/10
             p-5 shadow-2xl
             asideleft
             transition-transform duration-300 ease-in-out
             lg:w-[225px] lg:translate-x-0 lg:shadow-none"
      :class="isOpen ? 'translate-x-0' : '-translate-x-full'"
    >

      <!-- LOGO -->
      <div class="mb-8 flex items-center justify-between">

        <RouterLink
          to="/"
          @click="closeMenu"
          class="flex items-center gap-3"
        >
          <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-[#D4AF62]/40 bg-[#D4AF62]/10 text-xl text-[#D4AF62]">
            ♛
          </div>

          <div>
            <h1 class="text-lg font-bold tracking-wider text-[#D4AF62]">
              ROYAL
            </h1>

            <p class="text-[9px] tracking-[0.3em] text-gray-500">
              CASINO
            </p>
          </div>
        </RouterLink>

        <!-- FERMER SUR MOBILE -->
        <button
          @click="closeMenu"
          class="text-xl text-gray-400 hover:text-[#D4AF62] lg:hidden"
          aria-label="Fermer le menu"
        >
          ✕
        </button>

      </div>

      <!-- MENU PRINCIPAL -->
      <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-gray-500">
        Menu principal
      </p>

      <nav class="space-y-1">

        <RouterLink
          to="/mon-espace"
          @click="closeMenu"
          class="flex items-center gap-3 rounded-lg bg-[#D4AF62]/15 px-3 py-3 text-sm text-[#D4AF62]"
        >
          <span>▦</span>
          Tableau de bord
        </RouterLink>

        <RouterLink
          to="/casino"
          @click="closeMenu"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-400 transition hover:bg-white/5 hover:text-white"
        >
          <span>♠</span>
          Mes jeux
        </RouterLink>

        <a
          href="#activities"
          @click="closeMenu"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-400 transition hover:bg-white/5 hover:text-white"
        >
          <span>↗</span>
          Activités
        </a>

      </nav>

      <!-- MON COMPTE -->
      <p class="mb-3 mt-9 text-[10px] font-semibold uppercase tracking-[0.2em] text-gray-500">
        Mon compte
      </p>

      <nav class="space-y-1">
<!-- 
        <a
          href="#profile"
          @click="closeMenu"
          
        >

        </a> -->

        <RouterLink
          :to="{ name:'player.profile' }"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-400 transition hover:bg-white/5 hover:text-white"
        >
          <span>♙</span>
          Mon profil
        </RouterLink>

        <a
          href="#security"
          @click="closeMenu"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-400 transition hover:bg-white/5 hover:text-white"
        >
          <span>♧</span>
          Sécurité
        </a>

      </nav>

      <!-- ESPACE ROYAL -->
      <div class="mt-10 rounded-xl border border-[#D4AF62]/20 bg-gradient-to-br from-[#332513] to-[#17120d] p-4">

        <div class="mb-3 text-2xl text-[#D4AF62]">
          ♛
        </div>

        <h3 class="font-semibold text-[#E6C77C]">
          Espace Royal
        </h3>

        <p class="mt-2 text-xs leading-5 text-gray-400">
          Profitez de votre espace de démonstration.
        </p>

        <RouterLink
          to="/casino"
          @click="closeMenu"
          class="mt-4 block rounded-lg bg-[#D4AF62] px-3 py-2 text-center text-xs font-bold text-black transition hover:bg-[#F2D99B]"
        >
          Découvrir les jeux
        </RouterLink>

      </div>

      <!-- RETOUR ACCUEIL -->
      <div class="mt-8 border-t border-white/10 pt-5">

        <RouterLink
          to="/"
          @click="closeMenu"
          class="flex items-center gap-3 text-sm text-gray-400 hover:text-[#D4AF62]"
        >
          <span>←</span>
          Retour à l'accueil
        </RouterLink>

      </div>

    </aside>

  <!-- </> -->
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.asideleft {
  background: rgba(0, 0, 0, 0.719);
}
</style>
