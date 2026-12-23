<script setup lang="ts">
import Navbar from "@/components/website/Navbar.vue";
import SavingsCalculator from "@/components/website/SavingsCalculator.vue";
import Footer from "@/components/website/Footer.vue";
// import { inject } from '@vercel/analytics';
// inject();
const promotions = 1;
</script>

<template>
    <Navbar />
    <SavingsCalculator />
    <Footer :promotions="promotions" />
</template>
