<script setup lang="ts">
import { dashboard, login, register } from '@/routes';
import { Head, Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import Navbar from '../components/website/Navbar.vue';
import Hero from "../components/website/Hero.vue";
import Benefits from "../components/website/Benefits.vue";
import Features from "../components/website/Features.vue";
import Services from "../components/website/Services.vue";
import HowItWorks from "../components/website/HowItWorks.vue";
import Sponsors from "../components/website/Sponsors.vue";
import Testimonials from "../components/website/Testimonials.vue";
import Team from "../components/website/Team.vue";
import Pricing from "../components/website/Pricing.vue";
import Community from "../components/website/Community.vue";
import Contact from "../components/website/Contact.vue";
import FAQ from "../components/website/FAQ.vue";
import Footer from "../components/website/Footer.vue";

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);
</script>

<template>
   
<!-- <p class="mb-6">
    Welcome to the Countin Cookies web application! This app is
    designed to help you manage your budget effectively and
    efficiently. With Countin Cookies, you can easily track your
    income and expenses, set financial goals, and monitor your
    progress over time. Whether you're looking to save for a big purchase,
    pay off debt, or simply get a better handle on your finances, Countin
    Cookies has you covered. Get started today and take control of your
    financial future!
</p>
<p>Enjoy budgeting!</p> -->

    <Navbar />
    <Hero />
    <Sponsors />
    <Benefits />
    <Features />
    <!-- <Services /> -->
    <!-- <HowItWorks /> -->
    <!-- <Testimonials /> -->
    <!-- <Team /> -->
    <Community />
    <Pricing />
    <Contact />
    <!-- <FAQ /> -->
    <Footer />
</template>
