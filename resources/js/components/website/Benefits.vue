<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";

import {
  Sparkle,
  Tag,
  Paintbrush,
  Blocks,
  LineChart,
  Wallet,
  BadgeDollarSign,
} from "lucide-vue-next";

interface BenefitsProps {
  icon: string;
  title: string;
  description: string;
}

const benefitList: BenefitsProps[] = [
  {
    icon: "blocks",
    title: "Unified Financial View",
    description:
      "Connect your accounts and see your income, spending, and trends all in one clean, intuitive dashboard.",
  },
  {
    icon: "lineChart",
    title: "Smart Insights & Trends",
    description:
      "Track monthly changes, spot patterns, and understand exactly where your money is going with clear visual charts.",
  },
  {
    icon: "wallet",
    title: "Identify Recurring Charges",
    description:
      "Automatically detect recurring withdrawals so you can eliminate waste, optimize spending, and keep more of what you earn.",
  },
  {
    icon: "badgeDollarSign",
    title: "Financial Confidence",
    description:
      "Make informed decisions with clarity. Countin Cookies helps you stay organized, reduce stress, and take control of your financial future.",
  },
];

const iconMap: Record<
  string,
  | typeof Sparkle
  | typeof Tag
  | typeof Paintbrush
  | typeof Blocks
  | typeof LineChart
  | typeof Wallet
  | typeof BadgeDollarSign
> = {
  sparkle: Sparkle,
  tag: Tag,
  paintbrush: Paintbrush,
  blocks: Blocks,
  lineChart: LineChart,
  wallet: Wallet,
  badgeDollarSign: BadgeDollarSign,
};
</script>

<template>
  <section
    id="benefits"
    class="container pt-37.5"
  >
    <div class="grid lg:grid-cols-2 place-items-center lg:gap-24 benefits-text">
      <div>
        <h2 class="text-lg text-primary mb-2 tracking-wider">Benefits</h2>

        <h2 class="text-3xl md:text-4xl font-bold mb-4">
          Clarity That Puts You in Control
        </h2>
        <p class="text-xl text-muted-foreground mb-8">
          Countin Cookies gives you a clear, accurate view of your financial life.
          Connect your accounts, understand your spending and income patterns, and
          uncover recurring charges with ease. Whether you're managing personal
          finances or running a business, Countin Cookies helps you make confident,
          informed decisions every day.
        </p>
      </div>

      <div class="grid lg:grid-cols-2 gap-4 w-full">
        <Card
          v-for="({ icon, title, description }) in benefitList"
          :key="title"
          class="bg-muted/50 dark:bg-card hover:bg-background dark:hover:bg-background transition-all delay-75 group/number"
        >
          <CardHeader>
            <div class="flex justify-between">
              <component
                class="size-8 mb-6 text-primary benefits-text"
                :is="iconMap[icon]"
              />
 
              <!-- <span
                class="text-5xl text-muted-foreground/15 font-medium transition-all delay-75 group-hover/number:text-muted-foreground/30"
                >0{{ index + 1 }}</span> -->
              
            </div>

            <CardTitle class="text-2xl">{{ title }}</CardTitle>
          </CardHeader>

          <CardContent class="text-muted-foreground">
            {{ description }}
          </CardContent>
        </Card>
      </div>
    </div>
  </section>
</template>
