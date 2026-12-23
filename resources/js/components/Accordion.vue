<script setup lang="ts">
import {
  Accordion,
  AccordionContent,
  AccordionItem,
  AccordionTrigger,
} from '@/components/ui/accordion'
import { defineProps, computed, ref } from 'vue';
import type { ChartConfig } from "@/components/ui/chart"

// import { Area, AreaChart, CartesianGrid, XAxis, YAxis } from "recharts"
import { VisArea, VisAxis, VisLine, VisXYContainer } from "@unovis/vue"
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/components/ui/card"
import {
    ChartContainer,
    ChartCrosshair,
    ChartLegendContent,
    ChartTooltip,
    ChartTooltipContent,
    componentToString,
} from "@/components/ui/chart"

const props = defineProps<{
    data?: any;
    dataName: string;
    title?: any;
    money?: (value: number) => string;
    chartData?: any;
    chartConfig?: any;  
    chartTitle?: string;
    chartDecription?: string;
}>();

const normalizedWebsite = computed(() => {
    const site = props.data[0].original.counterparties?.[0]?.website;
    if (!site) return null;

    if (site.startsWith('http://') || site.startsWith('https://')) {
        return site;
    }

    return 'https://' + site;
});

const merchantLogo = computed(() => {
    const o = props.data[0].original;

    // Primary logo
    if (o.logo_url) return o.logo_url;

    // Fallback to counterparty logo
    if (o.counterparties?.[0]?.logo_url) return o.counterparties[0].logo_url;

    return null;
});

console.log(props.data);

</script>

<template>
    <Accordion v-if="props.dataName == 'accounts'" type="single" collapsible class="accountsAccountAccordion">
        <div v-if="props.data?.length === 0" class="w-full text-center py-4">
            No Data returned.
        </div>
        <AccordionItem v-for="(value, key) in props.data"
                        :key="key"
                        :value="value">
            <AccordionTrigger>{{ value.name }}</AccordionTrigger>
            <AccordionContent>
                <p class="mt-2" v-if="value.official_name">The official account name: {{ value.official_name }}</p>
                <p class="mt-2" v-else>The Account name: {{ value.name }}</p>
                <p class="mt-2">The type of account: {{ value.subtype }}</p>
                <p class="mt-2">The account is {{ value.type }}</p>
                <p class="mt-2" style="font-size: 20px">Account Details</p>
                <p class="mt-2" v-if="value.balances.available !== null">
                    Available Balance: {{ new Intl.NumberFormat("us-US", 
                    { 
                        style: "currency", currency: "USD" 
                    }).format(value.balances.available,) + ' '+ value.balances.iso_currency_code }}
                </p>
                <p class="mt-2" v-if="value.balances.current !== null">
                    Current Balance: {{ new Intl.NumberFormat("us-US",
                        {
                            style: "currency", currency: "USD"
                        }).format(value.balances.current,) + ' ' + value.balances.iso_currency_code }}
                </p>
                <p class="mt-2" v-if="value.balances.limit !== null">
                    Limit Balance: {{ new Intl.NumberFormat("us-US",
                        {
                            style: "currency", currency: "USD"
                        }).format(value.balances.limit,) + ' ' + value.balances.iso_currency_code }}
                </p>
                <p class="mt-2" v-if="value.balances.limit !== null && value.balances.current !== null">
                    Current Balance Spent: {{ new Intl.NumberFormat("us-US",
                        {
                            style: "currency", currency: "USD"
                        }).format(value.balances.limit - value.balances.current) + ' ' + value.balances.iso_currency_code }}
                </p>
            </AccordionContent>
        </AccordionItem>
    </Accordion>
    <Accordion v-if="props.dataName == 'transactionsRecurring'" type="single" collapsible class="accountsRecurringBillAccordion">
        <p class="mt-2" style="color: green;">Incoming Bills</p>
        <div v-if="props.data?.inflow_streams?.length === 0" class="w-full text-center py-4">
            No Data returned.
        </div>
        <AccordionItem v-for="(value, key) in props.data.inflow_streams"
                        :key="key"
                        :value="value">
            <AccordionTrigger>{{ value.merchant }}</AccordionTrigger>
            <AccordionContent>
                <p class="mt-2">{{ value.merchant }} is deposited, on avarage, ${{ value.amount.toFixed(2).toString().slice(1) }} into your 
                    {{value.account_name}} account, in the last 90 days.</p>
                <p class="mt-2">The frequency of the deposit is {{ value.cadence }}.</p> 
                <p class="mt-2">The last time a deposit was made was on {{ 
                    new Date(value.last_date).toLocaleDateString("en-US", {
                        year: "numeric",
                        month: "long",
                        day: "numeric"
                    }) 
                }}.</p>
                <p class="mt-2">The category: {{ value.category }}.</p>
                <p class="mt-2">The deposits are currently <span v-if='value.is_active'>active</span><span v-else>inactive</span>.</p>     
            </AccordionContent>
        </AccordionItem>
        <p class="mt-2" style="color: red;">Outgoing Bills</p>
        <div v-if="props.data?.outflow_streams?.length === 0" class="w-full text-center py-4">
            No Data returned.
        </div>
        <AccordionItem v-for="(value, key) in props.data.outflow_streams"
                        :key="key"
                        :value="value">
            <AccordionTrigger>{{ value.merchant }}</AccordionTrigger>
            <AccordionContent>
                <p class="mt-2">{{ value.merchant }} is withdrawing, on avarage, ${{ value.amount.toFixed(2) }} from your {{value.account_name}} account, in the last 90 days.</p> 
                <p class="mt-2">The frequency of the withdrawal is {{ value.cadence }}.</p> 
                <p class="mt-2">The last time a withdrawal was made was on {{ 
                    new Date(value.last_date).toLocaleDateString("en-US", {
                        year: "numeric",
                        month: "long",
                        day: "numeric"
                    }) 
                }}.</p>
                <p class="mt-2">The category: {{ value.category }}.</p>
                <p class="mt-2">The withdrawals are currently <span v-if='value.is_active'>active</span><span v-else>inactive</span>.</p>  
            </AccordionContent>
        </AccordionItem>
    </Accordion>
    <Accordion v-if="props.dataName == 'Insight'" type="single" collapsible class="insightAccordion">
        <div v-if="props.data?.length === 0" class="w-full text-center py-4">
            No Data returned.
        </div>
        <AccordionItem :value="props.dataName">
            <AccordionTrigger>
                {{ props.title }}
            </AccordionTrigger>
            <AccordionContent>
                <Card class="border border-gray-700 rounded-lg bg-gray-900">
                    <CardContent class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-400">Transaction Count</p>
                            <p class="text-lg font-bold">{{ props.data.transaction_count }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Total Income</p>
                            <p class="text-lg font-bold">{{ props.money(props.data.total_income) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Total Expenses</p>
                            <p class="text-lg font-bold">{{ props.money(props.data.total_spent) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Net Flow</p>
                            <p class="text-lg font-bold">{{ props.money(props.data.total_spent) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400">Average Income Per Day</p>
                            <p class="text-lg font-bold">{{ props.money(props.data.avg_income_per_day) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-400">Average Spent Per Day</p>
                            <p class="text-lg font-bold">{{ props.money(props.data.avg_spent_per_day) }}</p>
                        </div>
                        <div class="col-span-2">
                        <AreaChart v-if="props.chartData && props.chartConfig"
                            :chartData="props.chartData" 
                            :chartConfig="props.chartConfigCashflow"
                            :chartTitle="props.chartTitle" 
                            :chartDecription="props.chartDecription" 
                        />
                        </div>
                        <div class="col-span-2">

                        </div>
                    </CardContent>
                </Card>
            </AccordionContent>
        </AccordionItem>
    </Accordion>
    <Accordion v-if="props.dataName == 'Drift'"  type="single" collapsible class="driftAccordion">
        <div v-if="props.data?.length === 0" class="w-full text-center py-4">
            No Data returned.
        </div>
        <AccordionItem :value="props.dataName">
            <AccordionTrigger>
                {{ props.title }}
            </AccordionTrigger>
            <AccordionContent>
                <div>
                    <div class="space-y-4">
                        <div v-for="(value, key) in props.data" :key="key" :value="value"
                            class="border border-gray-600 rounded-md p-4 bg-gray-800">
                            <h3 class="text-lg font-bold mb-2">
                                    {{ key }}
                                </h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-400">Old</p>
                                    <p class="font-semibold">{{ props.money(value.old) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">New</p>
                                    <p class="font-semibold">{{ props.money(value.new) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Change</p>
                                    <p class="font-semibold">{{ props.money(value.change) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-400">Percent Change</p>
                                    <p class="font-semibold">{{ value.percent_change }}%</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-gray-400">Direction</p>
                                    <p class="font-semibold capitalize" :class="{
                                        'text-green-400': value.direction === 'up',
                                        'text-red-400': value.direction === 'down',
                                        'text-gray-300': value.direction === 'flat'
                                    }">
                                        {{ value.direction }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </AccordionContent>
        </AccordionItem>
    </Accordion>
    <Accordion v-if="props.dataName != 'accounts' && props.dataName != 'transactionsRecurring' && props.dataName != 'Insight' && props.dataName != 'Drift'"
        type="single" collapsible class="accountsTableAccordion">
        <div v-if="props.data?.length === 0" class="w-full text-center py-4">
            No Data returned.
        </div>
        <AccordionItem :value="props.dataName">
            <AccordionTrigger>
                <img v-if="merchantLogo"
                    :src="merchantLogo" 
                    alt="Merchant Logo"
                    class="h-5 w-5 rounded object-contain" 
                />
                <span v-if="props.data[0].original.merchant_name">{{ props.data[0].original.merchant_name }}</span>
                <span v-else>{{ props.data[0].original.name }}</span>
            </AccordionTrigger>
            <AccordionContent>
                <p class="mt-2">Date authorized on: {{
                    new Date(props.data[0].original.authorized_date).toLocaleDateString("en-US", {
                        year: "numeric",
                        month: "long",
                        day: "numeric"
                    })
                }}</p>

                <p class="mt-2" v-if="props.data[0].original.counterparties &&
                    props.data[0].original.counterparties[0] &&
                    props.data[0].original.counterparties[0].website">
                    Website:
                    <a 
                        v-if="normalizedWebsite"
                        :href="normalizedWebsite" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        class="text-blue-600 hover:underline"
                    >
                        {{ props.data[0].original.counterparties[0].website }}
                    </a>
                </p>
                <p class="mt-2 flex items-center gap-2">
                    <span>Company category:</span>

                    <img v-if="props.data[0].original.personal_finance_category_icon_url"
                        :src="props.data[0].original.personal_finance_category_icon_url" class="h-5 w-5 object-contain"
                        alt="Category Icon" />

                    <span>
                        {{
                            props.data[0].original.personal_finance_category?.detailed
                            ?? props.data[0].original.category?.[0]
                        ?? 'Unknown'
                        }}
                    </span>
                </p>
            </AccordionContent>
        </AccordionItem>
    </Accordion>
</template>
