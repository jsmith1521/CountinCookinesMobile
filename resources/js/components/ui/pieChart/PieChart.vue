<script setup lang="ts">
import type {
  ChartConfig,
} from "@/components/ui/chart"

import { Donut } from "@unovis/ts"
import { VisDonut, VisSingleContainer } from "@unovis/vue"
import { TrendingUp } from "lucide-vue-next"
import { computed } from "vue"
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from "@/components/ui/card"
import {
  ChartContainer,
  ChartTooltip,
  ChartTooltipContent,
  componentToString,
} from "@/components/ui/chart"
import { defineProps } from 'vue';

const props = defineProps<{
    chartData: any[];
    chartConfig: any;
    chartTitle: string;
    chartDecription: string;
}>();

type Data = typeof props.chartData[number]

const total = computed(() => props.chartData.reduce((acc, curr) => acc + curr.Amount, 0))
</script>

<template>
  <Card class="flex flex-col">
    <CardHeader class="items-center pb-0">
      <CardTitle><p class="boxHeader">{{ props.chartTitle }}</p></CardTitle>
      <CardDescription><p class="boxHeader">{{ props.chartDecription }}</p></CardDescription>
    </CardHeader>
    <CardContent class="flex-1 pb-0">
      <ChartContainer
        :config="props.chartConfig"
        class="mx-auto aspect-square max-h-67"
        :style="{
          '--vis-donut-central-label-font-size': 'var(--text-3xl)',
          '--vis-donut-central-label-font-weight': 'var(--font-weight-bold)',
          '--vis-donut-central-label-text-color': 'var(--foreground)',
          '--vis-donut-central-sub-label-text-color': 'var(--muted-foreground)',
        }"
      >
        <VisSingleContainer
          :data="props.chartData"
          :margin="{ top: 30, bottom: 30 }"
        >
          <VisDonut
            :value="(d: Data) => d.Amount"
            :color="(d: Data) => props.chartConfig[d.type as keyof typeof props.chartConfig].color"
            :arc-width="30"
            :central-label-offset-y="10"
            :central-label="total.toLocaleString()"
            central-sub-label="Total"
          />
          <ChartTooltip
            :triggers="{
              [Donut.selectors.segment]: componentToString(props.chartConfig, ChartTooltipContent, { 
                hideLabel: false, 
                labelKey: 'title',
                indicator: 'dot', 
              }),
            }"
          />
        </VisSingleContainer>
      </ChartContainer>
    </CardContent>
    <CardFooter class="flex-col gap-2 text-sm">
      <!-- <div class="flex items-center gap-2 font-medium leading-none">
        Trending up by 5.2% this month <TrendingUp class="h-4 w-4" />
      </div>
      <div class="leading-none text-muted-foreground">
        Showing total visitors for the last 6 months
      </div> -->
    </CardFooter>
  </Card>
</template>
