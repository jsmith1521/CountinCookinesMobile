<script setup lang="ts">
import type {
  ChartConfig,
} from "@/components/ui/chart"
// import { Area, AreaChart, CartesianGrid, XAxis, YAxis } from "recharts"
import { VisArea, VisAxis, VisLine, VisXYContainer } from "@unovis/vue"

import { TrendingUp } from "lucide-vue-next"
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
  ChartCrosshair,
  ChartTooltip,
  ChartTooltipContent,
  componentToString,
  ChartLegendContent,
} from "@/components/ui/chart"
import { defineProps } from 'vue';

const props = defineProps<{
    chartData: any[];
    chartConfig: any;
    chartTitle: string;
    chartDecription: string;
    svgDefs?: string
}>();

type Data = typeof props.chartData[number]

</script>

<template>
  <Card>
    <CardHeader>
      <CardTitle><p class="boxHeader">{{ props.chartTitle }}</p></CardTitle>
      <CardDescription><p class="boxHeader">{{ props.chartDecription }}</p></CardDescription>
    </CardHeader>
    <CardContent>
      <ChartContainer :config="props.chartConfig" class="mx-auto aspect-square max-h-62.5">
        <VisXYContainer :data="props.chartData" :svg-defs="svgDefs">
          <VisArea
            :x="(d: Data) => d.month"
            :y="[(d: Data) => d.Outgoing, (d: Data) => d.Incoming]"
            :color="(d: Data, i: number) => [props.chartConfig.Outgoing.color, props.chartConfig.Incoming.color][i]"
            :opacity="0.4"
          />
          <VisLine
            :x="(d: Data) => d.month"
            :y="[(d: Data) => d.Outgoing, (d: Data) => d.Outgoing + d.Incoming]"
            :color="(d: Data, i: number) => [props.chartConfig.Outgoing.color, props.chartConfig.Incoming.color][i]"
            :line-width="1"
          />
          <VisAxis
            type="x"
            :x="(d: Data) => d.month"
            :tick-line="false"
            :domain-line="false"
            :grid-line="false"
            :num-ticks="props.chartData.length - 1"
            :tick-format="(_, index) => {
              const item = props.chartData?.[index];
              const label = item?.monthLabel;
              return label ? label.slice(0, 3) : '';
            }"
          />
          <VisAxis
            type="y"
            :num-ticks="6"
            :tick-line="false"
            :domain-line="false"
          />
          <ChartTooltip />
          <ChartCrosshair
            :template="componentToString(props.chartConfig, ChartTooltipContent, { 
                labelKey: 'monthYearLabel'
            })"
            :color="(d: Data, i: number) => [props.chartConfig.Outgoing.color, props.chartConfig.Incoming.color][i % 2]"
          />
        </VisXYContainer>
        <ChartLegendContent />
      </ChartContainer>
    </CardContent>
    <CardFooter>
      <!-- <div class="flex w-full items-start gap-2 text-sm">
        <div class="grid gap-2">
          <div class="flex items-center gap-2 leading-none font-medium">
            Trending up by 5.2% this month <TrendingUp class="h-4 w-4" />
          </div>
          <div class="text-muted-foreground flex items-center gap-2 leading-none">
            January - June 2024
          </div>
        </div>
      </div> -->
    </CardFooter>
  </Card>
</template>
