<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { onMounted } from 'vue';

onMounted(() => {
    document.title = 'Coming Soon Page | Countin Cookies';
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Coming Soon Page',
        href: '/ComingSoonPage',
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="grid min-h-svh lg:grid-cols-2">
            <div class="flex flex-col gap-4 p-6 md:p-10 bg-gradient-to-r from-black to-purple-700">
                <div class="min-h-screen flex items-center justify-center">
                    <div class="w-full max-w-3xl px-8 py-10 text-left">
                        <h1 class="mb-4 text-3xl font-bold md:text-4xl text-white">
                            Something great is on its way.
                        </h1>
                        <h1 class="pb-14 text-xl text-purple-200">
                            We're putting the finishing touches on something we think you'll really love.
                            Follow us for updates.
                        </h1>
                    </div>
                </div>
            </div>
            <!-- RIGHT SIDE IMAGE -->
            <div class="bg-muted relative hidden lg:block">
                <img src="/comingsoon.jpg" alt="Image" class="absolute inset-0 h-full w-full">
            </div>
        </div>
    </AppLayout>
</template>