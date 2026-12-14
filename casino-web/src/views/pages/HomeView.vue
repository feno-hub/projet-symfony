
<script setup>
import AboutSection from '@/components/home/AboutSection.vue'
import GameSection from '@/components/home/GameSection.vue'
import HeroSection from '@/components/home/HeroSection.vue'
import PromotionSection from '@/components/home/PromotionSection.vue'
import Footer from '@/components/layouts/Footer.vue';
import Navbar from '@/components/layouts/Navbar.vue';
</script>

<template>
  <Navbar />
  <HeroSection />
  <GameSection />
  <PromotionSection />
  <AboutSection />
  <Footer />
</template>
