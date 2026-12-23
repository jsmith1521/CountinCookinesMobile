<script setup lang="ts">
import type { ChartConfig } from "@/components/ui/chart"
import { VisArea, VisAxis, VisLine, VisXYContainer } from "@unovis/vue"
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
} from "@/components/ui/chart"
import { computed } from 'vue'

const props = defineProps<{
    chartData: { month: number; monthLabel: string; balance: number }[];
    chartConfig: ChartConfig;
    chartTitle: string;
    chartDescription: string;
    dateSelected: Date | string;
    targetAmount: number;
    currentSavings: number;
    percentage?: string;
    tab?: string;
}>()

type Data = (typeof props.chartData)[number]

const trendSummary = computed(() => {
    const data = props.chartData ?? []
    if (data.length < 2) {
        return {
            text: 'Not enough data to calculate trend',
            direction: 'flat' as const,
        }
    }

    const previous = Number(data[data.length - 2]?.balance ?? 0)
    const current = Number(data[data.length - 1]?.balance ?? 0)

    if (previous === 0) {
        return {
            text: current > 0 ? 'Trending up (new activity)' : 'No change this period',
            direction: current > 0 ? ('up' as const) : ('flat' as const),
        }
    }

    const rawChange = ((current - previous) / Math.abs(previous)) * 100
    const displayPct = props.percentage ?? Math.abs(rawChange).toFixed(1)
console.log(props)
    if (rawChange > 0) {
        if (props.tab === 'amount') {
            return {
                text: `You are saving ${displayPct}% of your goal each month to hit $${new Intl.NumberFormat("en-US").format(
                    props.targetAmount ?? 0
                )} by ${new Date(props.dateSelected).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}`,
                direction: 'up' as const,
            }
        }
        return {
            text: `Saving ${displayPct}% of your target amount each month to hit $${new Intl.NumberFormat("en-US").format(
                props.targetAmount ?? 0
            )} by ${new Date(props.dateSelected).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })}`,
            direction: 'up' as const,
        }
    }

    if (rawChange < 0) {
        return {
            text: `Trending down by ${displayPct}% this period`,
            direction: 'down' as const,
        }
    }

    return {
        text: 'No change (0.0%) this period',
        direction: 'flat' as const,
    }
})

const formattedDateRange = computed(() => {
    const now = new Date()
    const picked = new Date(props.dateSelected)
    const fmt = (date: Date) =>
        date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
    return `${fmt(now)} - ${fmt(picked)}`
})

const xDomain = computed<[number, number] | undefined>(() => {
    if (!props.chartData?.length) return undefined
    const first = props.chartData[0].month
    const last = props.chartData[props.chartData.length - 1].month
    return first === last ? [first, first + 1] : [first, last]
})

const formatXTick = (d: number) => {
    const match = props.chartData?.find((item) => item.month === Math.round(d))
    return match?.monthLabel ?? `m${Math.round(d)}`
}

const formatYTick = (d: number) => {
    if (d >= 1000) return `$${Math.round(d / 1000)}k`
    return `$${Math.round(d)}`
}
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle class="text-[23px] md:text-3xl font-medium">{{ chartTitle }}</CardTitle>
            <CardDescription>
                {{ chartDescription }}
            </CardDescription>
        </CardHeader>
        <CardContent>
            <ChartContainer :config="props.chartConfig">
                <VisXYContainer :data="props.chartData" :xDomain="xDomain"
                    :padding="{ left: 0, right: 12, top: 10, bottom: 0 }">
                    <VisArea :x="(d: Data) => d.month" :y="(d: Data) => d.balance"
                        :color="props.chartConfig.balance.color" :opacity="0.35" />

                    <VisLine :x="(d: Data) => d.month" :y="(d: Data) => d.balance"
                        :color="props.chartConfig.balance.color" :line-width="2" />

                    <VisAxis type="x" :tick-line="false" :domain-line="false" :grid-line="false" :num-ticks="6"
                        :tick-format="formatXTick" />

                    <VisAxis type="y" :num-ticks="3" :tick-line="false" :domain-line="false"
                        :tick-format="formatYTick" />

                    <ChartTooltip />
                    <ChartCrosshair
                        :template="componentToString(props.chartConfig, ChartTooltipContent, { labelKey: 'monthLabel' })"
                        :color="props.chartConfig.balance.color" />
                </VisXYContainer>
            </ChartContainer>
        </CardContent>
        <CardFooter>
            <div class="flex w-full items-start gap-2 text-sm">
                <div class="grid gap-2">
                    <div class="flex items-center gap-8 leading-none font-medium">
                        <span class="leading-relaxed">{{ trendSummary.text }}</span>
                    </div>
                    <div class="text-muted-foreground flex items-center gap-2 leading-none">
                        {{ formattedDateRange }}
                    </div>
                </div>
            </div>
        </CardFooter>
    </Card>
</template>