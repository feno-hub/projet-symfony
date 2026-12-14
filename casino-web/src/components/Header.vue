<script setup>

</script>

<template>

    <!-- Bannière -->
    <section class="relative overflow-hidden border-b border-white/10 bg-[#111113] px-5 pb-16 pt-32 md:px-10 lg:px-20">

      <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-amber-500/10 blur-[120px]"></div>

      <div class="relative mx-auto max-w-7xl">
        <span class="text-xs font-bold uppercase tracking-[0.4em] text-[#D6AD60]">
            <slot />
        </span>

        <h1 class="mt-5 text-4xl font-black md:text-6xl">
          Explorez nos
          <span class="bg-gradient-to-r from-[#F8E5A7] via-[#D6AD60] to-[#9D6B25] bg-clip-text text-transparent">
            jeux exclusifs
          </span>
        </h1>

        <p class="mt-5 max-w-2xl text-sm leading-7 text-gray-400 md:text-base">
          Découvrez notre catalogue de jeux et profitez d'une expérience
          de divertissement dans un environnement entièrement virtuel.
        </p>

        <div class="mt-8 flex flex-wrap gap-6 text-sm">
          <div>
            <span class="block text-2xl font-black text-[#E8C77E]">54</span>
            <span class="text-xs text-gray-500">Jeux prévus</span>
          </div>

          <div>
            <span class="block text-2xl font-black text-[#E8C77E]">12</span>
            <span class="text-xs text-gray-500">Familles prévues</span>
          </div>

          <div>
            <span class="block text-2xl font-black text-[#E8C77E]">100%</span>
            <span class="text-xs text-gray-500">Virtuel</span>
          </div>
        </div>
      </div>
    </section>
</template>