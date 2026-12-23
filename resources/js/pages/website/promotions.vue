<script setup lang="ts">
import Navbar from "@/components/website/Navbar.vue";
import PromotionFreeYear from "@/components/website/PromotionFreeYear.vue";
import Footer from "@/components/website/Footer.vue";
// import { inject } from '@vercel/analytics';
import { useSeo } from '@/composables/useSeo';
// inject();
const promotions = 1;
useSeo({
    title: 'Premium Cookies Giveaway & Promotions | Countin Cookies',
    description: 'Enter the Countin Cookies Premium Giveaway (Nov 12 - Dec 15, 2026) for a chance to win 1 full year of Countin Cookies Premium ($85 value).',
    canonicalPath: '/promotions',
    ogImage: '/src/assets/logo.png',
})
</script>

<template>
    <Navbar />
    <PromotionFreeYear />
    <Footer :promotions="promotions" />
</template>
