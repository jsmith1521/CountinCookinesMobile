<script setup lang="ts">
import { VisAxis, VisGroupedBar, VisXYContainer } from "@unovis/vue"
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
        <VisXYContainer :data="props.chartData">
          <VisGroupedBar
            :x="(d: Data) => d.date"
            :y="[(d: Data) => d.Incoming, (d: Data) => d.Outgoing]"
            :color="[props.chartConfig.Incoming.color, props.chartConfig.Outgoing.color]"
            :rounded-corners="4"
            bar-padding="0.15"
            group-padding="0"
          />
          <VisAxis
            type="x"
            :x="(d: Data) => d.date"
            :tick-line="false"
            :domain-line="false"
            :grid-line="false"
            :num-ticks="6"
            :tick-format="(d: number) => {
              const date = new Date(d)
              return date.toLocaleDateString('en-US', {
                month: 'short',
              })
            }"
            :tick-values="props.chartData?.map(d => d.date)"
          />
          <VisAxis
            type="y"
            :num-ticks="6"
            :tick-line="false"
            :domain-line="false"
          />
          <ChartTooltip/>
          <ChartCrosshair
            :template="componentToString(props.chartConfig, ChartTooltipContent, { 
              indicator: 'dot', 
              hideLabel: false, 
              labelKey: 'title',
              labelFormatter(d) {
                const date = new Date(d)
                return date.toLocaleDateString('en-US', {
                  month: 'long',
                  year: 'numeric'
                })
              }
            })"
            color="#0000"
          />
        </VisXYContainer>
        <ChartLegendContent />
      </ChartContainer>
    </CardContent>
    <CardFooter class="flex-col items-start gap-2 text-sm">
      <!-- <div class="flex gap-2 font-medium leading-none">
        Trending up by 5.2% this month <TrendingUp class="h-4 w-4" />
      </div>
      <div class="leading-none text-muted-foreground">
        Showing total visitors for the last 6 months
      </div> -->
    </CardFooter>
  </Card>
</template>
