
<script setup>
import Navbar from '@/components/layouts/Navbar.vue'
import Footer from '@/components/layouts/Footer.vue'

import HeroSection from '@/components/home/HeroSection.vue'
import GameSection from '@/components/home/GameSection.vue'
import PromotionSection from '@/components/home/PromotionSection.vue'
import AboutSection from '@/components/home/AboutSection.vue'
</script>

<template>
  <main class="min-h-screen bg-[#080706]">
    <Navbar />

    <HeroSection />

    <GameSection />

    <PromotionSection />

    <AboutSection />

    <Footer />
  </main>
</template>
