<script setup lang="ts">
import Navbar from "@/components/website/Navbar.vue";
import Content from "@/components/website/Content.vue";
import Benefits from "@/components/website/Benefits.vue";
import Features from "@/components/website/Features.vue";
// import Services from "@/components/website/Services.vue";
// import HowItWorks from "@/components/website/HowItWorks.vue";
// import WhoUseCountinCookies from "@/components/website/WhoUseCountinCookies.vue";
// import Testimonials from "@/components/website/Testimonials.vue";
// import Team from "@/components/website/Team.vue";
import Pricing from "@/components/website/Pricing.vue";
// import JoinTheCommunity from "@/components/website/JoinTheCommunity.vue";
import Contact from "@/components/website/Contact.vue";
// import FAQ from "@/components/website/FAQ.vue";
import Footer from "@/components/website/Footer.vue";
import { inject } from '@vercel/analytics';
import { useSeo } from '@/composables/useSeo';

inject();
const promotions=0;
useSeo({
    title: 'Countin Cookies | Savings Goals, Financial Tools & Member Perks',
    description: 'Plan savings milestones, estimate monthly contributions or payoff timelines, and explore Countin Cookies promotions and Premium perks.',
    canonicalPath: '/',
    ogImage: '/src/assets/logo.png',
})
</script>

<template>
    <Navbar />
    <Content :promotions="promotions"/>
    <!-- <WhoUseCountinCookies /> -->
    <Benefits />
    <Features />
    <!-- <Services /> -->
    <!-- <HowItWorks /> -->
    <!-- <Testimonials /> -->
    <!-- <Team /> -->
    <!-- <JoinTheCommunity /> -->
    <Pricing :promotions="promotions"/>
    <Contact />
    <!-- <FAQ /> -->
    <Footer :promotions="promotions"/>
</template>
