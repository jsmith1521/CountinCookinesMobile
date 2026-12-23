<script setup lang="ts">
import { Button } from "@/components/ui/button";
import { Badge } from '@/components/ui/badge'
import {
  Card,
  CardContent,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@/components/ui/card";
import AppLogoIcon from "./AppLogoIcon.vue";
import { SquareCheckBig } from "lucide-vue-next";
import { defineProps } from "vue";

const props = defineProps<{
  promotions: number;
}>();

enum PopularPlan {
  NO = 0,
  YES = 1,
}

interface PlanProps {
  title: string;
  popular: PopularPlan;
  promotions: number;
  description: string;
  buttonText: string;
  buttonLink: string;
  benefitList: string[];
}

const plans: PlanProps[] = [
  {
    title: "Free",
    popular: 0,
    promotions: 0,
    description:
      "Get started with essential features that help you understand your money and explore the platform.",
    buttonText: "Create My Free Account",
    buttonLink: "/register",
    benefitList: [
      "Create incoming and outgoing summaries",
      "View monthly spending summaries",
      "View monthly bills due charts",
      "Monthly trend charts",
      "6 Month trend charts",
      "Basic support",
    ],
  },
  {
    title: "Premium",
    popular: 1,
    promotions: props.promotions,
    description:
      "Unlock advanced insights, unlimited tools, and a deeper, more accurate view of your financial life.",
    buttonText: "Start My Free Trial",
    buttonLink: "/register",
    benefitList: [
      "Create unlimited incoming and outgoing summaries",
      "Connect all your financial accounts",
      "Advanced recurring charge detection",
      "Detailed monthly analytics",
      "Enhanced dashboard features",
      "Early access to new tools",
      "Priority support",
      "And more...",
    ],
  },
];

</script>

<template>
  <section id="pricing" class="container pt-[150px]">
    <h2 class="text-lg text-primary text-center mb-2 tracking-wider">
      Pricing
    </h2>

    <h2 class="text-3xl md:text-4xl text-center font-bold mb-4">
      Unlock the Full Power of Your Financial Data
    </h2>

    <h3
      class="md:w-1/2 mx-auto text-xl text-center text-muted-foreground pb-14"
    >
      Start with a free account and explore the core features. Upgrade to Premium
      anytime to access advanced insights, unlimited tools, and a deeper
      understanding of your financial life. There's no credit card required to begin.
    </h3>

    <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-8 lg:gap-4">
      <Card
        v-for="{
          title,
          popular,
          promotions,
          description,
          buttonText,
          buttonLink,
          benefitList,
        } in plans"
        :key="title"
        :class="{
          'drop-shadow-xl shadow-black/10 dark:shadow-white/10 border-[1.5px] border-primary lg:scale-[1.1]':
            popular === PopularPlan?.YES,
        }"
      >
        <Badge v-if="popular === PopularPlan.YES" variant="secondary" class="ml-2 bg-green-600 text-white dark:bg-green-700">
          FREE 7-DAY TRIAL
        </Badge>
        <h2 class="text-3xl md:text-4xl text-center font-bold mb-4">
          {{ title }}
        </h2>
        <CardHeader>
          <CardTitle class="text-center text-xl">{{ description }}</CardTitle>
        </CardHeader>
        <Card v-if="promotions === 1" class="">
          <CardContent class="text-center">
            <h3 class="text-xl font-bold text-[#E6A321]">
                🍪 Premium Cookies Giveaway
            </h3>

            <p class="mt-2">
                Create a free account and enter for a chance to win
                <span class="font-semibold">
                    1 FREE year of Countin Cookies Premium
                </span>
                ($85 value).
            </p>

            <Button
                as-child
                class="bg-[#E6A321] text-black hover:bg-[#D88C1F] mt-4"
            >
                <RouterLink to="/promotions">
                    Enter Giveaway
                </RouterLink>
            </Button>
          </CardContent>
        </Card>
        <CardContent class="flex">
          <div class="space-y-4">
            <span
              v-for="benefit in benefitList"
              :key="benefit"
              class="flex"
            >
              <SquareCheckBig class="size-5 shrink-0 text-primary mr-2 mt-0.5" />
              <h3>{{ benefit }}</h3>
            </span>
          </div>
          <div v-if="popular === PopularPlan.YES" class="flex ml-10">
            <div class="price-box">
              <h3>Try Counting Cookies <span class="free-trial">free for 7 days.</span><br>Then charged $9.99 plus taxes and fees per month.</h3>
              <h3 class="price">$10 <span>/ month</span></h3>
              <Badge variant="secondary" class="bg-green-600 text-white dark:bg-green-700 or-text">
                OR
              </Badge>
              <h4 class="price">$85 <span>/ year</span></h4>
              <span class="text-green-600 savings-text">Save $35</span>
              <AppLogoIcon class="app-logo fill-current text-white dark:text-black" />
            </div>
          </div>
        </CardContent>
        <CardFooter>
          <Button
            :variant="popular === PopularPlan?.NO ? 'secondary' : 'default'"
            class="w-full"
          >
            <RouterLink :to="buttonLink">
              {{ buttonText }}
            </RouterLink>
          </Button>
        </CardFooter>
      </Card>
    </div>
  </section>
</template>
