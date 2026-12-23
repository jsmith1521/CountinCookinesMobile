<script setup lang="ts">
import { Button } from "@/components/ui/button";
import {
  Card,
  CardContent,
} from "@/components/ui/card";
import { defineProps } from "vue";
import InstallAppBanner from "@/components/website/InstallAppBanner.vue";
import AppLogoIcon from '@/components/website/AppLogoIcon.vue';

const props = defineProps<{
  promotions?: number;
}>();
</script>

<template>
  <section class="container">
    <InstallAppBanner class="max-w-screen-md mx-auto mt-4" />
    <div
      class="grid place-items-center lg:max-w-screen-xl gap-8 mx-auto"
    >
     
      <div class="text-center space-y-8">
        <Card v-if="props.promotions === 1" class="mt-7">
          <CardContent class="text-center">
            <h3 class="text-sm font-bold text-[#E6A321]">
                🍪 Premium Cookies Giveaway
            </h3>
            <p class="mt-2">
                Want to win a FREE year of Premium?
                Enter the Premium Cookies Giveaway.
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
        <div
          class="max-w-screen-md mx-auto text-center text-5xl md:text-6xl font-bold"
        >
          <div class="flex flex-col items-center gap-4">
            <div style="margin-right: 5px;">
              <AppLogoIcon class="h-[300px] w-[300px] mb-[10px] mt-[50px]" />
            </div>
          </div>
          <h1>
            <span
              class="text-transparent bg-gradient-to-r from-[#D247BF] to-primary bg-clip-text"
              >Countin Cookies
            </span>
          </h1>
        </div>

        <p class="gradient-fade mx-auto max-w-xl px-5 py-3 text-center text-xl text-muted-foreground">
          The ultimate solution for managing your money and tracking your expenses
          with ease.
        </p>
      </div>

      <div class="relative group mt-14">
        <h2>
          <p class="mb-2 text-lg md:text-xl leading-relaxed benefits-text">
            <b>Your money, clearly explained.</b><br><br>
            Countin Cookies connects your accounts and turns your financial activity into simple, meaningful insights.
            Track your income, spending, recurring withdrawals, and monthly trends all in one clean dashboard.<br><br>

            See what's changing, what's draining your money, and what truly matters.<br><br>
            <b>Financial clarity starts here.</b>
          </p>
        </h2>
      </div>
    </div>
  </section>
</template>

<style scoped>
.img-shadow-animation {
  animation-name: img-shadow-animation;
  animation-iteration-count: infinite;
  animation-duration: 2s;
  animation-timing-function: linear;
  animation-direction: alternate;
}

.img-border-animation {
  animation-name: img-border-animation;
  animation-iteration-count: infinite;
  animation-duration: 2s;
  animation-timing-function: linear;
  animation-direction: alternate;
}
.gradient-fade {
  position: relative;
}

.gradient-fade::before {
  content: "";
  position: absolute;
  inset: 0;
  z-index: -1;
  border-radius: 1rem;
  background: linear-gradient(90deg,
      rgba(139, 92, 246, 0.25),
      rgba(236, 72, 153, 0.25),
      rgba(251, 146, 60, 0.25));
  filter: blur(10px);
  animation: fadePulse 6s ease-in-out infinite;
}

@keyframes fadePulse {
  0% {
    opacity: 0.15;
  }

  50% {
    opacity: 0.60;
  }

  100% {
    opacity: 0.15;
  }
}
@keyframes img-shadow-animation {
  from {
    opacity: 0.5;
    transform: translateY(30px);
  }

  to {
    opacity: 1;
    transform: translateY(0px);
  }
}
@keyframes img-border-animation {
  from {
    border-top-color: hsl(var(--primary) / 0.1);
  }

  to {
    border-top-color: hsl(var(--primary) / 0.6);
  }
}
</style>
