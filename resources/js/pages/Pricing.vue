<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { SquareCheckBig } from 'lucide-vue-next';
import { Badge } from '@/components/ui/badge';
import { onMounted } from 'vue';
import {
    Tabs,
    TabsContent,
    TabsList,
    TabsTrigger,
} from '@/components/ui/tabs';
import MonthlyPricingPage from '@/components/MonthlyPricingPage.vue';
import AnnuallyPricingPage from '@/components/AnnuallyPricingPage.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Pricing',
        href: '/pricing',
    },
];

enum PopularPlan {
    NO = 0,
    YES = 1,
}

interface PlanProps {
    title: string;
    popular: PopularPlan;
    description: string;
    buttonText: string;
    benefitList: string[];
}

const plans: PlanProps[] = [
    {
        title: 'Start Your Free 7-Day Trial',
        popular: PopularPlan.YES,
        description: 'Connect your accounts, automate transaction tracking and unlock powerful financial insights.',
        buttonText: 'Start My Free Trial',
        benefitList: [
            'Create unlimited incoming and outgoing summaries',
            'Connect all your financial accounts',
            'Advanced recurring charge detection',
            'Detailed monthly analytics',
            'Enhanced dashboard features',
            'Early access to new tools',
            'Priority support',
            'And more...',
        ],
    },
];

onMounted(() => {
    document.title = 'Premium Features Pricing Page | Countin Cookies';
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <section id="pricing" class="container pt-[15px]">
            <div class="grid grid-cols-1 justify-items-center gap-8 lg:gap-4">
                <Card v-for="{
                    title,
                    popular,
                    description,
                    benefitList,
                } in plans" :key="title" :class="{
                        'w-full max-w-3xl':
                            popular === PopularPlan.YES,
                    }">
                    <Badge variant="secondary" class="ml-2 mt-2 bg-green-600 text-white dark:bg-green-700">
                        FREE 7-DAY TRIAL
                    </Badge>
                    <h2 class="text-3xl md:text-4xl text-center font-bold mb-4">
                        {{ title }}
                    </h2>
                    <CardHeader>
                        <CardTitle class="pb-2 text-center">{{ description }}</CardTitle>
                    </CardHeader>
                    <CardContent class="flex justify-center">
                        <div class="flex">
                            <div class="space-y-8">
                                <div class="space-y-4">
                                    <p class="included-text text-[#E6A321]">
                                        Everything Included in Premium:
                                    </p>

                                    <span v-for="benefit in benefitList" :key="benefit" class="flex">
                                        <SquareCheckBig class="text-[#ff6600] size-5 shrink-0 mr-2 mt-0.5" />
                                        <h3>{{ benefit }}</h3>
                                    </span>
                                </div>
                                <Tabs default-value="monthly" class="text-center">
                                    <TabsList>
                                        <TabsTrigger value="monthly"
                                            class="data-[state=active]:bg-green-600 data-[state=active]:text-white">
                                            Monthly
                                        </TabsTrigger>
                                        <TabsTrigger value="annually"
                                            class="data-[state=active]:bg-orange-600 data-[state=active]:text-white">
                                            Annually
                                        </TabsTrigger>
                                    </TabsList>
                                    <TabsContent value="monthly">
                                        <MonthlyPricingPage />
                                    </TabsContent>
                                    <TabsContent value="annually">
                                        <AnnuallyPricingPage />
                                    </TabsContent>
                                </Tabs>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </section>
    </AppLayout>
</template>