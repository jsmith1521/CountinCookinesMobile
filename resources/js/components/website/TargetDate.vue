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
import DatePicker from "@/components/website/DatePicker.vue"
import AreaChart from "@/components/website/AreaChart.vue"
import type {
    ChartConfig,
} from "@/components/ui/chart"

const invalidInputForm = ref(false);
const formErrorMessages = ref<string[]>([])
const fieldErrors = ref<{
    targetAmount?: string
    needItWhen?: string
    currentSavings?: string
    interestRate?: string
}>({})
const processing = ref(false);
const targetAmount = ref("");
const tab = ref("date");
const currentSavings = ref("");
const needItWhen = ref("");
const chartTitle = ref("How much you need to save each month");
const chartDescription = ref("This chart shows the projected balance over time based on your target amount and when you'll need it.");
const pageTitle = ref("Have a specific date in mind? Enter your goal and deadline to see exactly how much to set aside each month.");
const chartData = ref<{ month: number; monthLabel: string; balance: number; }[]>([]);
const interestRate = ref("");
let requiredMonthly = ref<SavingsCalculationResult | null>(null);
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
    const target = parseStrictNumber(targetAmount.value)
    const monthly = requiredMonthly.value?.monthlyContribution ?? 0

    if (!target.isValid || target.value <= 0 || monthly <= 0) {
        return '0.0'
    }

    return ((monthly / target.value) * 100).toFixed(2)
})

function handleSubmit(event?: any) {
    if (event && typeof event.preventDefault === 'function') {
        event.preventDefault();
    }
    fieldErrors.value = {}
    invalidInputForm.value = false
    formErrorMessages.value = []

    // const parsedTarget = Number(String(targetAmount.value ?? '').replace(/[^0-9.-]/g, ''))
    const target = parseStrictNumber(targetAmount.value);
    console.log('Parsed Target:', target);
    const contribution = parseStrictNumber(needItWhen.value);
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

    // 3. Need It When (Required, numbers only, > 0)
    if (contribution.isEmpty) {
        fieldErrors.value.needItWhen = 'Need It When is required.';
    }

    // 4. Interest Rate (Optional, numbers only, >= 0)
    if (!rate.isEmpty && !rate.isValid) {
        fieldErrors.value.interestRate = 'Interest rate must be a valid number.';
    } else if (!rate.isEmpty && rate.value < 0) {
        fieldErrors.value.interestRate = 'Interest rate cannot be negative.';
    }

    const errors = Object.values(fieldErrors.value)
    if (errors.length > 0) {
        invalidInputForm.value = true
        formErrorMessages.value = errors
        return
    }

    requiredMonthly.value = calculateSavingsPlan(
        Number(target.value),
        Number(currentSavings.value),
        needItWhen.value,
        Number(interestRate.value)
    );
    chartData.value = requiredMonthly.value?.chartData ?? [];
    needItWhen.value = needItWhen.value;
    targetAmount.value = targetAmount.value;
    currentSavings.value = currentSavings.value;
    interestRate.value = interestRate.value;
}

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

interface SavingsCalculationResult {
    monthlyContribution: number;
    totalPrincipal: number;
    interestEarned: number;
    totalMonths: number;
    chartData: { month: number; monthLabel: string; balance: number }[];
}

function calculateSavingsPlan(
    targetAmount: number,
    currentSavings: number,
    targetDate: Date | string,
    annualInterestRate: number
): SavingsCalculationResult {
    const target = new Date(targetDate);
    const today = new Date();

    const yearsDiff = target.getFullYear() - today.getFullYear();
    const monthsDiff = target.getMonth() - today.getMonth();
    const totalMonths = Math.max(1, yearsDiff * 12 + monthsDiff);

    const monthlyRate = annualInterestRate / 100 / 12;

    // 1. Solve for Monthly Contribution (PMT)
    let monthlyContribution = 0;
    if (monthlyRate === 0) {
        monthlyContribution = Math.max(0, (targetAmount - currentSavings) / totalMonths);
    } else {
        const compoundFactor = Math.pow(1 + monthlyRate, totalMonths);
        const numerator = targetAmount - currentSavings * compoundFactor;
        const denominator = (compoundFactor - 1) / monthlyRate;
        monthlyContribution = Math.max(0, numerator / denominator);
    }

    // 2. Simple subtraction for Total Principal & Interest Earned
    const totalPrincipal = currentSavings + monthlyContribution * totalMonths;
    const interestEarned = Math.max(0, targetAmount - totalPrincipal);

    // 3. Build the month-by-month array for your chart
    const chartData: { month: number; monthLabel: string; balance: number }[] = [];
    let runningBalance = currentSavings;

    for (let m = 1; m <= totalMonths; m++) {
        runningBalance = runningBalance * (1 + monthlyRate) + monthlyContribution;
        chartData.push({
            month: m,
            monthLabel: `Month ${m}`,
            balance: Number(runningBalance.toFixed(2))
        });
    }

    return {
        monthlyContribution: Number(monthlyContribution.toFixed(2)),
        totalPrincipal: Number(totalPrincipal.toFixed(2)),
        interestEarned: Number(interestEarned.toFixed(2)),
        totalMonths,
        chartData,
    };
}

watch([targetAmount, currentSavings, interestRate, needItWhen], () => {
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
                <div class="text-2xl flex flex-col gap-3 md:flex-row md:gap-8">
                    <div class="flex flex-col w-full gap-1.5">
                        <Label for="targetAmount">Target Amount <span class="text-destructive">*</span></Label>
                        <Input id="targetAmount" type="text" placeholder="Target Amount" v-model="targetAmount" />
                        <p v-if="fieldErrors.targetAmount" class="text-xs text-destructive">
                            {{ fieldErrors.targetAmount }}
                        </p>
                    </div>
                    <div class="flex flex-col w-full mb-3 gap-1.5">
                        <Label for="currentSavings">Current Savings</Label>
                        <Input id="currentSavings" type="text" placeholder="Current Savings" v-model="currentSavings" />
                        <p v-if="fieldErrors.currentSavings" class="text-xs text-destructive">
                            {{ fieldErrors.currentSavings }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 md:flex-row md:gap-8">
                    <div class="flex flex-col w-full gap-1.5">
                        <Label for="needItWhen">When do you need it? <span class="text-destructive">*</span></Label>
                        <DatePicker id="needItWhen" width="w-full" name="needItWhen" v-model="needItWhen" />
                        <p v-if="fieldErrors.needItWhen" class="text-xs text-destructive">
                            {{ fieldErrors.needItWhen }}
                        </p>
                    </div>
                    <div class="flex flex-col w-full gap-1.5">
                        <Label for="interestRate">Interest Rate</Label>
                        <Input id="interestRate" type="text" placeholder="Interest Rate" v-model="interestRate" />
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
                <div class="text-2xl md:text-3xl font-medium">
                    <p>Monthly contribution</p>
                    ${{
                        new Intl.NumberFormat("unknown").format(
                            requiredMonthly?.monthlyContribution ?? 0
                        )
                    }}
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
                        <p>How long it will take: </p>
                        <p>{{ formatMonthsToYearsAndMonths(requiredMonthly?.totalMonths ?? 0) }} </p>
                        <p>({{ requiredMonthly?.totalMonths ?? 0 }} total months)</p>

                    </div>
                </div>
                <div v-if="requiredMonthly?.chartData.length > 0" class="w-[100%] mx-auto">
                    <div class="w-full h-full">
                        <AreaChart
                            :chartData="chartData"
                            :chartConfig="chartConfig"
                            :chartTitle="chartTitle"
                            :chartDescription="chartDescription"
                            :dateSelected="needItWhen"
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