
<script setup>
const links = [
  { label: 'Accueil', href: '#home' },
  { label: 'Nos jeux', href: '#games' },
  { label: 'Promotions', href: '#promotions' },
  { label: 'À propos', href: '#about' }
]

const year = new Date().getFullYear()
</script>

<template>
  <footer class="relative overflow-hidden border-t border-[#D4AF62]/20 bg-[#080706]">

    <div class="mx-auto max-w-7xl px-6 py-16">

      <div class="grid gap-12 md:grid-cols-3">

        <!-- Logo et présentation -->
        <div>
          <a href="#home" class="inline-flex items-center gap-3">
            <span class="text-4xl text-[#D4AF62]">♛</span>

            <span class="text-xl font-black tracking-wide text-white">
              <span class="text-[#D4AF62]">ROYAL</span> CASINO
            </span>
          </a>

          <p class="mt-6 max-w-sm text-sm leading-7 text-gray-400">
            Découvrez un univers de divertissement virtuel
            élégant, moderne et immersif.
          </p>

          <p class="mt-5 text-xs font-bold tracking-[0.2em] text-[#D4AF62]">
            L'ÉLÉGANCE DU DIVERTISSEMENT
          </p>
        </div>

        <!-- Navigation -->
        <div>
          <h3 class="text-sm font-bold uppercase tracking-[0.25em] text-white">
            Navigation
          </h3>

          <ul class="mt-6 space-y-4">
            <li v-for="link in links" :key="link.label">
              <a
                :href="link.href"
                class="text-sm text-gray-400 transition hover:text-[#D4AF62]"
              >
                {{ link.label }}
              </a>
            </li>
          </ul>
        </div>

        <!-- Informations -->
        <div>
          <h3 class="text-sm font-bold uppercase tracking-[0.25em] text-white">
            Notre plateforme
          </h3>

          <p class="mt-6 text-sm leading-7 text-gray-400">
            ROYAL CASINO est une plateforme de démonstration
            consacrée au divertissement virtuel.
          </p>

          <div class="mt-6 inline-flex items-center gap-2 rounded-full border border-[#D4AF62]/30 bg-[#D4AF62]/5 px-4 py-2">
            <span class="h-2 w-2 rounded-full bg-green-500"></span>
            <span class="text-[10px] font-bold tracking-wider text-[#D4AF62]">
              MODE TEST ACTIVÉ
            </span>
          </div>
        </div>

      </div>

      <!-- Séparateur -->
      <div class="my-12 h-px bg-gradient-to-r from-transparent via-[#D4AF62]/40 to-transparent"></div>

      <!-- Bas du footer -->
      <div class="flex flex-col items-center justify-between gap-5 text-center md:flex-row">

        <p class="text-xs text-gray-500">
          © {{ year }} ROYAL CASINO. Tous droits réservés.
        </p>

        <p class="text-[10px] font-semibold tracking-wider text-[#D4AF62]">
          PLATEFORME VIRTUELLE — AUCUN ARGENT RÉEL
        </p>

      </div>

    </div>
  </footer>
</template>
