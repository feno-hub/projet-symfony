
<script setup>
defineProps({
  player: {
    type: Object,
    required: true
  }
})

const formatNumber = (number) => {
  return Number(number).toLocaleString('fr-FR')
}
</script>

<template>
  <aside
    class="w-full space-y-5 border-t border-white/10 p-5
           lg:fixed lg:inset-y-0 lg:right-0 lg:z-40
           lg:w-[285px] lg:overflow-y-auto lg:border-l
           lg:border-t-0 lg:border-white/10"
  >

    <!-- PROFIL -->
    <section id="profile" class="rounded-xl border border-white/10 bg-gradient-to-br from-[#332513] to-[#17120d] p-5">

      <div class="flex items-center justify-between">
        <p class="text-xs text-gray-400">Mon profil</p>
        <span class="text-xs text-[#D4AF62]">● Actif</span>
      </div>

      <div class="my-6 flex items-center gap-3">
        <div class="flex h-12 w-12 items-center justify-center rounded-full border border-[#D4AF62]/40 bg-[#D4AF62]/10 text-xl text-[#D4AF62]">
          ♙
        </div>

        <div class="min-w-0">
          <h3 class="truncate text-sm font-semibold">
            {{ player.name }}
          </h3>

          <p class="mt-1 truncate text-[10px] text-gray-500">
            {{ player.email }}
          </p>
        </div>
      </div>

      <div class="border-t border-white/10 pt-4">
        <p class="text-xs text-gray-500">Niveau joueur</p>

        <p class="mt-2 text-lg font-semibold text-[#D4AF62]">
          ♛ {{ player.level }}
        </p>
      </div>
    </section>

    <!-- SOLDE -->
    <section class="rounded-xl border border-white/100 p-5">

      <p class="text-xs text-gray-400">Mon solde virtuel</p>

      <h3 class="mt-3 text-3xl font-bold text-[#E6C77C]">
        {{ formatNumber(player.balance) }} {{ player.currency }}
      </h3>

      <p class="mt-2 text-[10px] text-gray-500">
        Crédits fictifs uniquement
      </p>

      <div class="my-5 border-t border-white/10"></div>

      <div class="flex items-center justify-between">
        <span class="text-xs text-gray-400">Bonus</span>
        <span class="text-sm font-semibold text-[#D4AF62]">
          {{ formatNumber(player.bonus) }}
        </span>
      </div>

      <div class="mt-3 flex items-center justify-between">
        <span class="text-xs text-gray-400">Points</span>
        <span class="text-sm font-semibold text-white">
          {{ formatNumber(player.points) }}
        </span>
      </div>
    </section>

    <!-- RACCOURCIS -->
    <section class="rounded-xl border border-white/10 p-5">

      <h3 class="mb-4 text-sm font-semibold">Accès rapide</h3>

      <RouterLink
        to="/casino"
        class="mb-3 flex items-center justify-between rounded-lg bg-white/5 p-3 transition hover:bg-white/10"
      >
        <span class="text-xs">♠ Découvrir les jeux</span>
        <span class="text-[#D4AF62]">→</span>
      </RouterLink>

      <a
        href="#activities"
        class="flex items-center justify-between rounded-lg bg-white/5 p-3 transition hover:bg-white/10"
      >
        <span class="text-xs">◷ Mes activités</span>
        <span class="text-[#D4AF62]">→</span>
      </a>
    </section>

    <!-- SECURITE -->
    <section id="security" class="rounded-xl border border-white/100  p-5">

      <div class="mb-3 flex items-center gap-2">
        <span class="text-[#D4AF62]">♧</span>
        <h3 class="text-sm font-semibold">Sécurité du compte</h3>
      </div>

      <p class="text-xs leading-5 text-gray-500">
        La gestion du mot de passe et de la double authentification sera disponible dans les paramètres du compte.
      </p>
    </section>

    <!-- MODE DEMO -->
    <div class="rounded-xl border border-[#D4AF62]/20 bg-[#D4AF62]/5 p-4">
      <p class="text-xs font-semibold text-[#D4AF62]">
        MODE DÉMONSTRATION
      </p>

      <p class="mt-2 text-[10px] leading-5 text-gray-400">
        Aucun dépôt, paiement ou retrait réel. Les crédits ne possèdent aucune valeur monétaire.
      </p>
    </div>

  </aside>
</template>
