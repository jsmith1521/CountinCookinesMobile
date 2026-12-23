<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import SavingsCalculator from "@/components/PremiumFeaturesSavingsCalculator.vue";
import Footer from "@/components/website/Footer.vue";
import { type BreadcrumbItem } from '@/types';
import { inject } from '@vercel/analytics';
inject();
const promotions = 1;
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Pricing',
        href: '/pricing',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <SavingsCalculator />
        <Footer :promotions="promotions" />
    </AppLayout>
</template>
