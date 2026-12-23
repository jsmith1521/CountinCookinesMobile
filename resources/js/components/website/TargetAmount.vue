<script setup lang="ts">
import { ref, watch, computed } from "vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
    Alert,
    AlertDescription,
    AlertTitle,
} from "@/components/ui/alert";
import { AlertCircle, XCircle } from "lucide-vue-next";
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle
} from '@/components/ui/card'
// import { AreaChart } from '@/components/ui/areaChart';
import type { ChartConfig, } from "@/components/ui/chart"
import  AreaChart  from "@/components/website/AreaChart.vue"

const invalidInputForm = ref(false);
const formErrorMessages = ref<string[]>([])
const fieldErrors = ref<{
    targetAmount?: string
    currentSavings?: string
    plannedContribution?: string
    interestRate?: string
}>({})
const processing = ref(false);
const targetAmount = ref("");
const currentSavings = ref("");
const projectedDate = ref("");
const tab = ref("amount");
const plannedContribution = ref("");
const chartData = ref<{ month: number; monthLabel: string; balance: number; }[]>([]);
const interestRate = ref("");
const chartTitle = ref("When you'll reach your savings goal");
const chartDescription = ref("This chart shows the projected balance over time based on your target amount and your planned contributions.");
const pageTitle = ref("Know what you can save each month? Enter your planned contribution to see how fast your savings will reach your target.");
let requiredMonthly = ref<TimeToTargetResult | null>(null);
const chartConfig = {
    balance: {
        label: "Balance",
        color: "var(--chart-1)"
    },
} satisfies ChartConfig

// Helper: validates that a string is a clean number (allows optional $, %, commas, and decimals)
function parseStrictNumber(raw: unknown): { isEmpty: boolean; isValid: boolean; value: number } {
    const str = String(raw ?? '').trim();
    if (str === '') {
        return { isEmpty: true, isValid: true, value: 0 };
    }

    // Strip optional leading '$', trailing '%', and commas
    const cleaned = str.replace(/^\$/, '').replace(/%$/, '').replace(/,/g, '').trim();

    // Must match a valid integer or decimal (e.g. "500", "500.50", ".5", "-10")
    if (!/^-?(\d+\.?\d*|\.\d+)$/.test(cleaned)) {
        return { isEmpty: false, isValid: false, value: NaN };
    }

    const num = Number(cleaned);
    return {
        isEmpty: false,
        isValid: Number.isFinite(num),
        value: num,
    };
}

const percentage = computed(() => {
    const target = parseStrictNumber(targetAmount.value);
    const contribution = parseStrictNumber(plannedContribution.value);

    if (!target.isValid || target.value <= 0 || !contribution.isValid || contribution.value <= 0) {
        return '0.0';
    }

    return ((contribution.value / target.value) * 100).toFixed(2);
});

function handleSubmit(event?: Event) {
    if (event && typeof event.preventDefault === 'function') {
        event.preventDefault();
    }

    fieldErrors.value = {};
    invalidInputForm.value = false;
    formErrorMessages.value = [];

    const target = parseStrictNumber(targetAmount.value);
    const contribution = parseStrictNumber(plannedContribution.value);
    const savings = parseStrictNumber(currentSavings.value);
    const rate = parseStrictNumber(interestRate.value);

    // 1. Target Amount (Required, numbers only, > 0)
    if (target.isEmpty) {
        fieldErrors.value.targetAmount = 'Target amount is required.';
    } else if (!target.isValid) {
        fieldErrors.value.targetAmount = 'Target amount must be a valid number.';
    } else if (target.value <= 0) {
        fieldErrors.value.targetAmount = 'Target amount must be greater than 0.';
    }

    // 2. Current Savings (Optional, numbers only, >= 0)
    if (!savings.isEmpty && !savings.isValid) {
        fieldErrors.value.currentSavings = 'Current savings must be a valid number.';
    } else if (!savings.isEmpty && savings.value < 0) {
        fieldErrors.value.currentSavings = 'Current savings cannot be negative.';
    }

    // 3. Planned Contribution (Required, numbers only, > 0)
    if (contribution.isEmpty) {
        fieldErrors.value.plannedContribution = 'Planned contribution is required.';
    } else if (!contribution.isValid) {
        fieldErrors.value.plannedContribution = 'Planned contribution must be a valid number.';
    } else if (contribution.value <= 0) {
        fieldErrors.value.plannedContribution = 'Planned contribution must be greater than 0.';
    }

    // 4. Interest Rate (Optional, numbers only, >= 0)
    if (!rate.isEmpty && !rate.isValid) {
        fieldErrors.value.interestRate = 'Interest rate must be a valid number.';
    } else if (!rate.isEmpty && rate.value < 0) {
        fieldErrors.value.interestRate = 'Interest rate cannot be negative.';
    }

    const errors = Object.values(fieldErrors.value);
    if (errors.length > 0) {
        invalidInputForm.value = true;
        formErrorMessages.value = errors;
        return;
    }

    requiredMonthly.value = calculateTimeToTarget(
        target.value,
        savings.value,
        contribution.value,
        rate.value
    );
    chartData.value = requiredMonthly.value?.chartData ?? [];
    projectedDate.value = requiredMonthly.value?.projectedDate.toISOString().split('T')[0] ?? '';
}

watch([targetAmount, currentSavings, plannedContribution, interestRate], () => {
    if (invalidInputForm.value) {
        invalidInputForm.value = false;
        fieldErrors.value = {};
        formErrorMessages.value = [];
    }
});

function formatMonthsToYearsAndMonths(totalMonths: number): string {
    const years = Math.floor(totalMonths / 12);
    const months = totalMonths % 12;

    if (years > 0 && months > 0) {
        return `${years} Years ${months} months`;
    } else if (years > 0) {
        return `${years} Years`;
    } else {
        return `${months} months`;
    }
}

interface TimeToTargetResult {
    monthlyContribution: number;
    totalPrincipal: number;
    interestEarned: number;
    totalMonths: number;
    years: number;
    remainingMonths: number;
    projectedDate: Date;
    chartData: {
        month: number;
        monthLabel: string;
        balance: number;
    }[];
}

function calculateTimeToTarget(
    targetAmount: number,
    currentSavings: number,
    plannedContribution: number,
    annualInterestRate: number
): TimeToTargetResult {
    const monthlyRate = annualInterestRate / 100 / 12;
    const today = new Date();
    if (currentSavings >= targetAmount) {
        return {
            monthlyContribution: Number(plannedContribution.toFixed(2)),
            totalPrincipal: Number(currentSavings.toFixed(2)),
            interestEarned: 0,
            totalMonths: 0,
            years: 0,
            remainingMonths: 0,
            projectedDate: today,
            chartData: [
                {
                    month: 0,
                    monthLabel: 'm0',
                    balance: Number(currentSavings.toFixed(2)),
                },
            ],
        };
    }

    if (plannedContribution <= 0 && monthlyRate <= 0) {
        return {
            monthlyContribution: 0,
            totalPrincipal: Number(currentSavings.toFixed(2)),
            interestEarned: 0,
            totalMonths: Infinity,
            years: Infinity,
            remainingMonths: 0,
            projectedDate: today,
            chartData: [],
        };
    }

    const MAX_MONTHS = 1200;
    const chartData: {
        month: number;
        monthLabel: string;
        balance: number;
    }[] = [];

    let runningBalance = currentSavings;
    let totalMonths;
    for (totalMonths = 1; runningBalance < targetAmount && totalMonths < MAX_MONTHS; totalMonths++) {
        runningBalance = runningBalance * (1 + monthlyRate) + plannedContribution;
        chartData.push({
            month: totalMonths,
            monthLabel: `Month ${totalMonths}`,
            balance: Number(runningBalance.toFixed(2)),
        });
    }

    totalMonths = totalMonths -1; // Adjust for the last increment that exceeded the target
    const totalPrincipal = currentSavings + plannedContribution * totalMonths;
    const interestEarned = Math.max(0, runningBalance - totalPrincipal);
    const years = Math.floor(totalMonths / 12);
    const remainingMonths = totalMonths % 12;
    const projectedDate = new Date(today.getFullYear(), today.getMonth() + totalMonths, 1);

    return {
        monthlyContribution: Number(plannedContribution.toFixed(2)),
        totalPrincipal: Number(totalPrincipal.toFixed(2)),
        interestEarned: Number(interestEarned.toFixed(2)),
        totalMonths,
        years,
        remainingMonths,
        projectedDate,
        chartData,
    };
}

watch([targetAmount, plannedContribution], () => {
    if (invalidInputForm.value) {
        invalidInputForm.value = false
        fieldErrors.value = {}
    }
})
</script>

<template>
   <Card class="md:w-[60%] mx-auto">
        <CardHeader>
            <CardTitle class="text-xl">{{ pageTitle }}</CardTitle>
        </CardHeader>
        <CardContent class="space-y-6 py-6">
            <Form @submit="handleSubmit" class="">
                <div class="flex flex-col gap-3 md:flex-row md:gap-8">
                    <div class="flex flex-col w-full gap-1.5">
                        <Label for="target-amount">Target Amount <span class="text-destructive">*</span></Label>
                        <Input id="target-amount" type="text" placeholder="Target Amount" v-model="targetAmount" />
                        <p v-if="fieldErrors.targetAmount" class="text-xs text-destructive">
                            {{ fieldErrors.targetAmount }}
                        </p>
                    </div>
                    <div class="flex flex-col w-full mb-3 gap-1.5">
                        <Label for="current-savings">Current Savings</Label>
                        <Input id="current-savings" type="text" placeholder="Current Savings" v-model="currentSavings" />
                        <p v-if="fieldErrors.currentSavings" class="text-xs text-destructive">
                            {{ fieldErrors.currentSavings }}
                        </p>
                    </div>
                </div>
                <div class="flex flex-col gap-3 md:flex-row md:gap-8">
                    <div class="flex flex-col w-full gap-1.5">
                        <Label for="planned-contribution">Planned Contribution <span class="text-destructive">*</span></Label>
                        <Input id="planned-contribution" type="text" placeholder="Planned Contribution" v-model="plannedContribution" />
                        <p v-if="fieldErrors.plannedContribution" class="text-xs text-destructive">
                            {{ fieldErrors.plannedContribution }}
                        </p>
                    </div>
                    <div class="flex flex-col w-full gap-1.5">
                        <Label for="interest-rate">Interest Rate</Label>
                        <Input id="interest-rate" type="text" placeholder="Interest Rate" v-model="interestRate" />
                        <p v-if="fieldErrors.interestRate" class="text-xs text-destructive">
                            {{ fieldErrors.interestRate }}
                        </p>
                    </div>
                </div>
                <Alert v-if="invalidInputForm" variant="destructive" class="mt-4">
                    <AlertCircle class="w-4 h-4" />
                    <AlertTitle>Error</AlertTitle>
                    <AlertDescription class="text-left">
                        <ul class="mt-1.5 flex flex-col items-start gap-1.5 text-left">
                            <li v-for="(message, index) in formErrorMessages" :key="index"
                                class="flex w-full items-start justify-start gap-2 text-left text-sm">
                                <XCircle class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                                <span class="text-left">{{ message }}</span>
                            </li>
                        </ul>
                    </AlertDescription>
                </Alert>
                <Button type="submit" :disabled="processing" data-test="Calculate-button" class="mt-4">
                    Calculate
                </Button>
            </Form>
            <template v-if="requiredMonthly">
                <div>
                    <p class="text-2xl md:text-3xl font-medium">
                        It will take {{ formatMonthsToYearsAndMonths(requiredMonthly?.totalMonths ?? 0) }} to reach your
                        goal.
                    </p>
                    <p class="text-sm font-semibold text-muted-foreground">
                        {{ requiredMonthly?.totalMonths ?? 0 }} total months
                    </p>
                </div>
                <div class="grid grid-cols-3">
                    <div>
                        <p>Total principal: </p>
                        ${{
                            new Intl.NumberFormat("unknown").format(
                                requiredMonthly?.totalPrincipal ?? 0
                            )
                        }}
                    </div>
                    <div>
                        <p>Interest earned: </p>
                        ${{
                            new Intl.NumberFormat("unknown").format(
                                requiredMonthly?.interestEarned ?? 0
                            )
                        }}
                    </div>
                    <div>
                        <p>Monthly contribution: </p>
                        ${{
                            new Intl.NumberFormat("unknown").format(
                                requiredMonthly?.monthlyContribution ?? 0
                            )
                        }}
                    </div>
                </div>
                <div v-if="requiredMonthly?.chartData.length > 0" class="w-[100%] mx-auto">
                    <div class="w-full h-full">
                        <AreaChart
                            :chartData="chartData"
                            :chartConfig="chartConfig"
                            :chartTitle="chartTitle"
                            :chartDescription="chartDescription"
                            :dateSelected="projectedDate"
                            :targetAmount="parseStrictNumber(targetAmount).value"
                            :currentSavings="parseStrictNumber(currentSavings).value"
                            :percentage="percentage"
                            :tab="tab"
                        />
                    </div>
                </div>
                <div>
                    <p class="text-sm text-muted-foreground">
                        Every big goal starts with a single deposit! Note: Estimates assume steady contributions.
                    </p>
                </div>
            </template>
        </CardContent>
    </Card>
</template>