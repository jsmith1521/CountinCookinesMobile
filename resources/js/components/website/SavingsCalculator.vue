<script setup lang="ts">
import TargetDate from "@/components/website/TargetDate.vue";
import TargetAmount from "@/components/website/TargetAmount.vue";
import {
  Tabs,
  TabsContent,
  TabsList,
  TabsTrigger,
} from '@/components/ui/tabs'
import {useSeo} from '@/composables/useSeo'
useSeo({
  title: 'Savings Goal Calculator: Monthly Contribution & Timeline | Countin Cookies',
  description: 'Calculate how much to save each month by a target date or how long it will take to reach your savings goal with interest.',
  canonicalPath: '/savings-calculator',
  ogImage: '/src/assets/logo.png',
  jsonLd: {
    '@context': 'https://schema.org',
    '@type': 'WebApplication',
    name: 'Countin Cookies Savings Calculator',
    applicationCategory: 'FinanceApplication',
    operatingSystem: 'Any',
    description: 'Interactive savings calculator to determine required monthly contributions or time needed to hit a savings goal.',
  },
})
</script>

<template>
  <section
    id="sponsors"
    class="mx-auto mt-3 max-w-7xl px-4
         grid grid-cols-1
         gap-8 items-center"
  >
    <div class="mt-6 w-full text-center">
      <h1 class="text-3xl font-bold">Savings Goal Planner</h1>
      <h2 class="text-2xl font-semibold">Map out your next big milestone and see what to save each month or when you'll hit
        your goal.</h2>
      <Tabs class="mt-5" default-value="target-date">
        <TabsList>
          <TabsTrigger value="target-date">
            Save by a Deadline
          </TabsTrigger>
          <TabsTrigger value="target-amount">
            Find Your Finish Line
          </TabsTrigger>
        </TabsList>
        <TabsContent value="target-date">
          <TargetDate />
        </TabsContent>
        <TabsContent value="target-amount">
          <TargetAmount />
        </TabsContent>
      </Tabs>
    </div>
  </section>
</template>
