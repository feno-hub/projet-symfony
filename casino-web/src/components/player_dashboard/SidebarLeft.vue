
<script setup>
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const isOpen = ref(false)
const isLoggingOut = ref(false)
const logoutError = ref('')

const closeMenu = () => {
  isOpen.value = false
}

const handleLogout = async () => {
  if (isLoggingOut.value) return

  isLoggingOut.value = true
  logoutError.value = ''

  try {
    await authStore.logout()
    closeMenu()
    await router.replace('/')
  } catch (error) {
    logoutError.value = 'Impossible de vous déconnecter. Réessayez.'
    console.error(error)
  } finally {
    isLoggingOut.value = false
  }
}
</script>

<template>
  <!-- Bouton mobile -->
  <button
    @click="isOpen = !isOpen"
    class="fixed left-5 top-5 z-[60] flex h-11 w-11 items-center justify-center rounded-lg border border-[#D4AF62]/30 bg-[#151310] text-[#D4AF62] shadow-lg lg:hidden"
  >
    {{ isOpen ? '✕' : '☰' }}
  </button>

  <!-- Fond mobile -->
  <div
    v-if="isOpen"
    @click="closeMenu"
    class="fixed inset-0 z-40 bg-black/70 lg:hidden"
  ></div>

  <!-- Sidebar -->
  <aside
    class="asideleft fixed inset-y-0 left-0 z-50 flex w-[280px] flex-col overflow-y-auto border-r border-white/10 p-5 transition-transform duration-300 lg:w-[250px] lg:translate-x-0"
    :class="isOpen ? 'translate-x-0' : '-translate-x-full'"
  >
    <!-- Logo -->
    <div class="mb-9 flex items-center justify-between">
      <RouterLink to="/" @click="closeMenu" class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#D4AF62]/40 bg-[#D4AF62]/10 text-2xl text-[#D4AF62]">
          ♛
        </div>
        <div>
          <h1 class="text-lg font-bold tracking-wider text-[#D4AF62]">ROYAL</h1>
          <p class="text-[9px] tracking-[0.3em] text-gray-500">CASINO</p>
        </div>
      </RouterLink>

      <button @click="closeMenu" class="text-xl text-gray-400 lg:hidden">
        ✕
      </button>
    </div>

    <!-- Menu principal -->
    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-gray-500">
      Espace joueur
    </p>

    <nav class="space-y-1">
      <RouterLink to="/joueur/espace" exact-active-class="active-link" class="menu-link" @click="closeMenu">
        <span>▦</span> Tableau de bord
      </RouterLink>

      <RouterLink to="/joueur/jeux" active-class="active-link" class="menu-link" @click="closeMenu">
        <span>♠</span> Mes jeux
      </RouterLink>

      <RouterLink to="/joueur/activites" active-class="active-link" class="menu-link" @click="closeMenu">
        <span>↗</span> Historique des activités
      </RouterLink>
    </nav>

    <!-- Découvrir -->
    <p class="mb-3 mt-8 text-[10px] font-semibold uppercase tracking-[0.2em] text-gray-500">
      Découvrir
    </p>

    <nav class="space-y-1">
      <RouterLink to="/joueur/promotions" active-class="active-link" class="menu-link" @click="closeMenu">
        <span>🎁</span> Promotions
      </RouterLink>

      <RouterLink to="/joueur/tournois" active-class="active-link" class="menu-link" @click="closeMenu">
        <span>🏆</span> Tournois
      </RouterLink>

      <RouterLink to="/joueur/vip" active-class="active-link" class="menu-link" @click="closeMenu">
        <span>👑</span> Programme VIP
      </RouterLink>
    </nav>

    <!-- Mon compte -->
    <p class="mb-3 mt-8 text-[10px] font-semibold uppercase tracking-[0.2em] text-gray-500">
      Mon compte
    </p>

    <nav class="space-y-1">
      <RouterLink :to="{ name: 'player.profile' }" active-class="active-link" class="menu-link" @click="closeMenu">
        <span>♙</span> Mon profil
      </RouterLink>

      <RouterLink to="/joueur/securite" active-class="active-link" class="menu-link" @click="closeMenu">
        <span>♧</span> Sécurité
      </RouterLink>
    </nav>

    <!-- Espace Royal -->
    <div class="mt-auto rounded-xl border border-[#D4AF62]/20 bg-gradient-to-br from-[#332513] to-[#17120d] p-4">
      <div class="mb-3 text-2xl text-[#D4AF62]">♛</div>
      <h3 class="font-semibold text-[#E6C77C]">Espace Royal</h3>
      <p class="mt-2 text-xs leading-5 text-gray-400">
        Profitez de votre espace de démonstration.
      </p>

      <RouterLink to="/casino" @click="closeMenu" class="mt-4 block rounded-lg bg-[#D4AF62] px-3 py-2 text-center text-xs font-bold text-black hover:bg-[#F2D99B]">
        Découvrir les jeux
      </RouterLink>
    </div>

    <!-- Déconnexion -->
    <div class="mt-5 border-t border-white/10 pt-5">
      <button
        @click="handleLogout"
        :disabled="isLoggingOut"
        class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-sm text-red-400 hover:bg-red-500/10 disabled:opacity-50"
      >
        <span>↪</span>
        {{ isLoggingOut ? 'Déconnexion...' : 'Déconnexion' }}
      </button>

      <p v-if="logoutError" class="mt-2 text-xs text-red-400">
        {{ logoutError }}
      </p>
    </div>
  </aside>
</template>

<style scoped>
.asideleft {
  background: linear-gradient(180deg, #100e0b 0%, #090909 55%, #100d08 100%);
  scrollbar-width: thin;
  scrollbar-color: #a9823d #100e0b;
}

.asideleft::-webkit-scrollbar {
  width: 5px;
}

.asideleft::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #f2d99b, #b58a42, #765322);
  border-radius: 20px;
}

.menu-link {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  border-radius: 8px;
  color: #9ca3af;
  font-size: 14px;
  transition: 0.2s;
}

.menu-link:hover {
  background: rgba(255,255,255,0.05);
  color: white;
}

.menu-link.active-link {
  background: rgba(212,175,98,0.15);
  color: #D4AF62;
  border: 1px solid rgba(212,175,98,0.2);
}
</style>
