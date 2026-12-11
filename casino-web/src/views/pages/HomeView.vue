<script setup lang="ts">
import AboutSection from '@/components/home/AboutSection.vue';
import Footer from '@/components/layouts/Footer.vue';
import GameSection from '@/components/home/GameSection.vue';
import HeroSection from '@/components/home/HeroSection.vue';
import Navbar from '@/components/layouts/Navbar.vue';
import PromotionSection from '@/components/home/PromotionSection.vue';

</script>


<script setup>
</script>

<template>
  <main class="min-h-screen bg-[#0B0B0D]">
    <Navbar />
    <HeroSection />
    <GameSection />
    <PromotionSection />
    <AboutSection />
    <Footer />
  </main>
</template>
