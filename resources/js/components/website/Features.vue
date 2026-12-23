<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";

import {
  Paintbrush,
  MessageCircle,
  TabletSmartphone,
  BadgeCheck,
  Goal,
  PictureInPicture,
  TrendingUpDown,
  LayoutDashboard,
  MousePointerClick,
  Newspaper,
} from "lucide-vue-next";

interface FeaturesProps {
  icon: string;
  title: string;
  description: string;
}

const featureList: FeaturesProps[] = [
  {
    icon: "tabletSmartphone",
    title: "Fully Responsive Experience",
    description:
      "Countin Cookies works seamlessly across all devices, giving you instant access to your financial insights wherever you are.",
  },
  {
    icon: "badgeCheck",
    title: "Secure Account Connections",
    description:
      "Connect your financial accounts with industry-standard security. Your data is encrypted, protected, and always under your control.",
  },
  {
    icon: "goal",
    title: "Track Income & Spending",
    description:
      "See your income, spending, and monthly changes in one place. Clear visuals help you understand your financial patterns instantly.",
  },
  {
    icon: "trendingUpDown",
    title: "Powerful Visual Charts",
    description:
      "View clean, dynamic charts that reveal trends, highlight changes, and make your financial picture easy to understand.",
  },
  {
    icon: "newspaper",
    title: "Recurring Charge Detection",
    description:
      "Automatically identify recurring withdrawals so you can eliminate waste, optimize spending, and keep more of your money.",
  },
  {
    icon: "layoutDashboard",
    title: "Insight-Driven Dashboard",
    description:
      "Your dashboard delivers meaningful insights at a glance helping you stay organized, informed, and in control of your financial future.",
  },
];

const iconMap: Record<
  string,
  | typeof TabletSmartphone
  | typeof BadgeCheck
  | typeof Goal
  | typeof PictureInPicture
  | typeof Paintbrush
  | typeof MousePointerClick
  | typeof MessageCircle
  | typeof Newspaper
  | typeof TrendingUpDown
  | typeof LayoutDashboard
> = {
  tabletSmartphone: TabletSmartphone,
  badgeCheck: BadgeCheck,
  goal: Goal,
  pictureInPicture: PictureInPicture,
  paintbrush: Paintbrush,
  mousePointerClick: MousePointerClick,
  messageCircle: MessageCircle,
  newspaper: Newspaper,
  trendingUpDown: TrendingUpDown,
  layoutDashboard: LayoutDashboard,
};
</script>

<template>
  <section
    id="features"
    class="container pt-[150px]"
  >
    <h2 class="text-lg text-primary text-center mb-2 tracking-wider">
      Features
    </h2>

    <h2 class="text-3xl md:text-4xl text-center font-bold mb-4">
      What Makes Us Different
    </h2>

    <h3 class="md:w-1/2 mx-auto text-xl text-center text-muted-foreground mb-8">
      Countin Cookies delivers powerful financial insights through a clean, intuitive
      experience. Connect your accounts, understand your money, and make confident
      decisions with features built for clarity and control.
    </h3>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 benefits-text">
      <div
        v-for="{ icon, title, description } in featureList"
        :key="title"
      >
        <Card class="h-full bg-background border-0 shadow-none">
          <CardHeader class="flex flex-col justify-center items-center gap-3 text-center">
            <div class="bg-primary/20 p-2 rounded-full ring-8 ring-primary/10">
              <component :is="iconMap[icon]" class="size-6 text-primary" />
            </div>
            <CardTitle class="text-2xl">{{ title }}</CardTitle>
          </CardHeader>
          <CardContent class="text-muted-foreground text-center">
            {{ description }}
          </CardContent>
        </Card>
      </div>
    </div>
  </section>
</template>

<style lang="less" scoped></style>
