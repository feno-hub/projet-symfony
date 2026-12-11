
<template>
  <section
    id="about"
    class="relative overflow-hidden bg-[#0B0B0D] px-5 py-24 md:px-10 lg:px-20"
  >
    <!-- Lumières décoratives -->
    <div class="pointer-events-none absolute left-0 top-1/2 h-80 w-80 -translate-y-1/2 rounded-full bg-amber-500/5 blur-[130px]"></div>

    <div class="relative mx-auto max-w-7xl">

      <div class="grid items-center gap-16 lg:grid-cols-2">

        <!-- Partie visuelle -->
        <div class="relative mx-auto w-full max-w-lg">

          <div class="absolute inset-0 rounded-full bg-[#D6AD60]/10 blur-[100px]"></div>

          <div class="relative rounded-3xl border border-[#D6AD60]/30 bg-gradient-to-br from-[#211A10] via-[#151416] to-[#0B0B0D] p-8 md:p-12">

            <div class="absolute inset-4 rounded-2xl border border-white/10"></div>

            <div class="relative flex flex-col items-center py-8 text-center">

              <div class="flex h-28 w-28 items-center justify-center rounded-full border border-[#D6AD60]/50 bg-black/40 shadow-2xl shadow-amber-500/10">
                <span class="text-6xl">👑</span>
              </div>

              <h3 class="mt-8 text-3xl font-black tracking-[0.2em] text-[#E8C77E]">
                ROYAL
              </h3>

              <p class="mt-2 text-xs font-semibold uppercase tracking-[0.5em] text-gray-400">
                Casino
              </p>

              <div class="my-8 h-px w-24 bg-gradient-to-r from-transparent via-[#D6AD60] to-transparent"></div>

              <p class="max-w-xs text-sm leading-7 text-gray-400">
                L'élégance du divertissement dans un univers virtuel unique.
              </p>

              <div class="mt-8 flex items-center gap-3 text-xs font-bold tracking-widest text-[#D6AD60]">
                <span>✦</span>
                <span>PRESTIGE · ÉLÉGANCE · DIVERTISSEMENT</span>
                <span>✦</span>
              </div>

            </div>
          </div>

          <div class="absolute -bottom-5 -right-5 rounded-2xl border border-[#D6AD60]/30 bg-[#171719] px-6 py-4 shadow-xl">
            <p class="text-xs font-bold text-[#E8C77E]">100 % VIRTUEL</p>
            <p class="mt-1 text-[10px] text-gray-500">Environnement de démonstration</p>
          </div>

        </div>

        <!-- Partie texte -->
        <div>

          <span class="text-xs font-bold uppercase tracking-[0.4em] text-[#D6AD60]">
            À propos de Royal Casino
          </span>

          <h2 class="mt-5 text-3xl font-black leading-tight text-white md:text-5xl">
            Plus qu'un casino,
            <span class="bg-gradient-to-r from-[#F8E5A7] via-[#D6AD60] to-[#9D6B25] bg-clip-text text-transparent">
              une expérience.
            </span>
          </h2>

          <p class="mt-6 text-sm leading-8 text-gray-400 md:text-base">
            Royal Casino est une plateforme de divertissement conçue pour
            proposer une expérience immersive, élégante et moderne.
            Découvrez différents univers de jeux dans un environnement
            entièrement virtuel.
          </p>

          <div class="mt-10 space-y-7">

            <div class="flex gap-5">
              <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#D6AD60]/30 bg-[#D6AD60]/10 text-2xl">
                ♛
              </div>

              <div>
                <h3 class="font-bold text-white">Élégance & Prestige</h3>
                <p class="mt-2 text-sm leading-6 text-gray-500">
                  Une identité visuelle raffinée et une ambiance inspirée
                  des casinos de luxe.
                </p>
              </div>
            </div>

            <div class="flex gap-5">
              <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#D6AD60]/30 bg-[#D6AD60]/10 text-2xl">
                🎮
              </div>

              <div>
                <h3 class="font-bold text-white">Divertissement virtuel</h3>
                <p class="mt-2 text-sm leading-6 text-gray-500">
                  Des expériences de jeux accessibles avec des crédits
                  virtuels, sans argent réel.
                </p>
              </div>
            </div>

            <div class="flex gap-5">
              <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#D6AD60]/30 bg-[#D6AD60]/10 text-2xl">
                🛡️
              </div>

              <div>
                <h3 class="font-bold text-white">Une expérience sécurisée</h3>
                <p class="mt-2 text-sm leading-6 text-gray-500">
                  Un espace pensé pour protéger les comptes et les données
                  des utilisateurs.
                </p>
              </div>
            </div>

          </div>

          <div class="mt-10 rounded-xl border border-[#D6AD60]/20 bg-[#D6AD60]/5 p-5">
            <p class="text-xs font-bold uppercase tracking-widest text-[#D6AD60]">
              <span class="mr-2">ⓘ</span> Mode démonstration
            </p>

            <p class="mt-2 text-sm leading-6 text-gray-400">
              Royal Casino fonctionne exclusivement avec des crédits virtuels.
              Aucun dépôt, retrait ou paiement en argent réel n'est proposé.
            </p>
          </div>

        </div>
      </div>
    </div>
  </section>
</template>
