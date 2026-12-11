
<script setup>
import { ref } from 'vue'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'
import SidebarRight from '@/components/player_dashboard/SidebarRight.vue'

const player = ref({
  name: 'Joueur Royal',
  email: 'joueur@example.com',
  balance: 10000,
  bonus: 500,
  points: 250,
  level: 'Bronze',
})

const stats = [
  { label: 'Crédits virtuels', value: '10 000', icon: '💰' },
  { label: 'Bonus disponibles', value: '500', icon: '🎁' },
  { label: 'Points fidélité', value: '250', icon: '⭐' },
  { label: 'Niveau actuel', value: 'Bronze', icon: '👑' },
]

const activities = [
  { title: 'Création du compte', date: 'Aujourd’hui', amount: 'Compte créé', icon: '👤' },
  { title: 'Bonus de bienvenue', date: 'Aujourd’hui', amount: '+500 crédits', icon: '🎁' },
]

const games = [
  { name: 'Lucky Slots', category: 'Machines à sous', icon: '🎰' },
  { name: 'Royal Roulette', category: 'Roulette', icon: '🎡' },
  { name: 'Blackjack Elite', category: 'Cartes', icon: '🃏' },
]
</script>

<template>
  <div class="min-h-screen bg-[#09090B] text-white lg:h-screen lg:overflow-hidden parent">
    <SidebarLeft />

    <main
      class="min-h-screen px-5 pb-10 pt-24
             sm:px-8
             lg:ml-[225px] lg:mr-[285px]
             lg:h-screen lg:overflow-y-auto
             lg:px-8 lg:pt-8 xl:px-10"
    >
      <!-- En-tête -->
      <header class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
          <p class="mb-2 text-xs font-semibold uppercase tracking-[0.3em] text-[#D4AF62]">
            Espace joueur
          </p>

          <h1 class="font-title text-3xl font-bold sm:text-4xl lg:text-5xl">
            Tableau de bord
          </h1>

          <p class="mt-2 text-sm text-gray-400">
            Bienvenue dans votre espace Royal Casino.
          </p>
        </div>

        <div class="flex items-center gap-3 rounded-xl border border-[#D4AF62]/20 bg-[#151518] px-4 py-3">
          <span class="text-2xl">👑</span>
          <div>
            <p class="text-sm font-semibold">{{ player.name }}</p>
            <p class="text-xs text-[#D4AF62]">{{ player.level }}</p>
          </div>
        </div>
      </header>

      <!-- Mode démo -->
      <div class="mb-8 rounded-xl border border-[#D4AF62]/30 bg-[#D4AF62]/10 p-4">
        <p class="text-sm font-semibold text-[#F2D99B]">
          MODE TEST ACTIVÉ
        </p>
        <p class="mt-1 text-xs leading-5 text-gray-400">
          Tous les crédits et bonus sont virtuels et sans valeur monétaire réelle.
        </p>
      </div>

      <!-- Statistiques -->
      <section class="mb-10">
        <div class="mb-5 flex items-center justify-between">
          <h2 class="font-title text-2xl font-bold">Vue d'ensemble</h2>
          <span class="text-xs text-gray-500">Votre compte</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <article
            v-for="stat in stats"
            :key="stat.label"
            class="rounded-2xl border border-white/10 p-5 transition hover:border-[#D4AF62]/50 card"
          >
            <div class="mb-5 flex items-center justify-between">
              <span class="text-sm text-gray-400">{{ stat.label }}</span>
              <span class="text-2xl">{{ stat.icon }}</span>
            </div>

            <p class="font-title text-3xl font-bold text-[#F2D99B]">
              {{ stat.value }}
            </p>
          </article>
        </div>
      </section>

      <!-- Activité et jeux -->
      <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-2xl border border-white/10 activite p-6">
          <h2 class="mb-6 font-title text-2xl font-bold">
            Activités récentes
          </h2>

          <div
            v-for="activity in activities"
            :key="activity.title"
            class="flex items-center justify-between gap-3 border-b border-white/5 py-4 last:border-0"
          >
            <div class="flex items-center gap-3">
              <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#D4AF62]/10 text-xl">
                {{ activity.icon }}
              </div>

              <div>
                <p class="text-sm font-semibold">{{ activity.title }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ activity.date }}</p>
              </div>
            </div>

            <span class="text-xs font-semibold text-[#D4AF62]">
              {{ activity.amount }}
            </span>
          </div>
        </section>

        <section class="rounded-2xl border border-white/10 game p-6">
          <h2 class="mb-6 font-title text-2xl font-bold">
            Jeux disponibles
          </h2>

          <div
            v-for="game in games"
            :key="game.name"
            class="mb-3 flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-[#0B0B0D] p-4 last:mb-0"
          >
            <div class="flex items-center gap-3">
              <span class="text-2xl">{{ game.icon }}</span>
              <div>
                <p class="text-sm font-semibold">{{ game.name }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ game.category }}</p>
              </div>
            </div>

            <span class="rounded-full border border-[#D4AF62]/20 px-3 py-1 text-[10px] text-[#D4AF62]">
              Bientôt
            </span>
          </div>
        </section>
      </div>

      <!-- Progression -->
      <section class="mt-6 rounded-2xl border border-[#D4AF62]/20 bg-gradient-to-br from-[#332513] to-[#17120d] p-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
          <div>
            <p class="text-xs uppercase tracking-widest text-[#D4AF62]">
              Programme fidélité
            </p>
            <h2 class="mt-2 font-title text-2xl font-bold">
              Votre progression
            </h2>
            <p class="mt-2 text-sm text-gray-400">
              Continuez à explorer les fonctionnalités de démonstration.
            </p>
          </div>

          <div class="text-left sm:text-right">
            <p class="font-title text-3xl font-bold text-[#F2D99B]">
              250 XP
            </p>
            <p class="text-xs text-gray-500">Niveau Bronze</p>
          </div>
        </div>

        <div class="mt-5 h-2 overflow-hidden rounded-full bg-white/10">
          <div class="h-full w-1/4 rounded-full bg-[#D4AF62]"></div>
        </div>
        <p class="mt-2 text-right text-xs text-gray-500">25 % de progression</p>
      </section>
    </main>

    <SidebarRight :player="player" />
  </div>
</template>

<style>

  .parent {
    background-image: linear-gradient(rgba(0, 0, 0, 0.836), rgba(0, 0, 0, 0.815)),url(../../assets/images/casino-background.png);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  .card {
    background: #151518a2;
  }

  .activite {
    background: #151518a2;
  }

  .game {
    background: #151518a2;
  }

</style>