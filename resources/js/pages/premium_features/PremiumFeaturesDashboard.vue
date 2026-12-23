<script lang="ts">
export const iframeHeight = "800px";
export const description = "A dashboard with sidebar, data table, and analytics cards.";
</script>

<script setup lang="ts">
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import { Button } from "@/components/ui/button";
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from "@/components/ui/accordion";
import {
    Empty,
    EmptyContent,
    EmptyDescription,
    EmptyHeader,
    EmptyMedia,
    EmptyTitle,
} from "@/components/ui/empty";
import { Alert, AlertTitle } from "@/components/ui/alert";
import { onMounted, ref, computed, onUnmounted, watch } from "vue";
import { useRouter, useRoute } from "vue-router";
import AppLayout from "@/layouts/AppLayout.vue";
import { type BreadcrumbItem } from "@/types";
import axios from "axios";
import { LoaderCircle } from "lucide-vue-next";
import { columnsTransactions } from "@/components/DataTable/columnsTransactions";
import DataTable from "@/components/DataTable/data-table.vue";
import customAccordion from "@/components/Accordion.vue";
import { reasonMap, safeLogFrontend } from "@/lib/utils";
import Echo from "@/echo";

const router = useRouter();
const route = useRoute();

/** Global State */
const loading = ref(false);
const loadingDashboard = ref(false);
const processing = computed(() => loading.value);
const transactionData = ref<any[]>([]);
const transactionDataCopy = ref<any[]>([]);
const instituteInsight = ref<any>({});
const ConnectedName = ref<string>("");
const liabilitiesContent = ref<any[]>([]);
const investmentsHoldingsContent = ref<any[]>([]);
const investmentsTransactionsContent = ref<any[]>([]);
const investmentsRefreshContent = ref<any[]>([]);
const transactionsRecurring = ref<any>({});
const institutionLogo = ref<string>("");
const depositTotal = ref<any>(0);
const accounts = ref<any[]>([]);
const tokens = ref<any[]>([]);
const selected = ref<string>("");
const dataAreaIncomingOutgoing = ref<any[]>([]);
const showAlert = ref<boolean>(false);

const props = defineProps<{
    institutionId?: string;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: "Premium Features Dashboard",
        href: "/premiumFeatures/PremiumFeaturesDashboard",
    },
];

const isLoading = ref(true);

function resolveInstitutionId(institution_Id: string | null = null): string {
    if (institution_Id) return institution_Id;
    const rawId = props.institutionId || (route.params.institutionId as string) || "";
    if (!rawId) return "";
    try {
        return atob(rawId);
    } catch {
        return rawId;
    }
}

/** Safe logger wrapper if global safeLogFrontend isn't imported yet */
function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).safeLogFrontend === 'function') {
        (window as any).logFrontend(event, payload, source);
    }
}

async function getConnectedData(institution_Id: string | null = null) {
    loadingDashboard.value = true;
    const bank_Id = resolveInstitutionId(institution_Id);

    safeLogFrontend(
        "PremiumFeaturesDashboard:getConnectedData:callFunction",
        { path: "/api/premiumFeatures/PremiumFeaturesDashboard/getConnectedData" },
        "frontend"
    );

    await axios
        .post("/api/premiumFeatures/PremiumFeaturesDashboard/getConnectedData", {
            institutionId: bank_Id,
        })
        .then((response: any) => {
            accounts.value = response.data.accounts?.accounts || [];
            transactionData.value = response.data.transactions?.added || [];
            transactionDataCopy.value = [...transactionData.value];
            transactionsRecurring.value = response.data.transactionsRecurring || {};
            ConnectedName.value = response.data.institution_name || "";
            liabilitiesContent.value = response.data.liabilitiesContent || [];
            investmentsHoldingsContent.value = response.data.investmentsHoldingsContent || [];
            investmentsTransactionsContent.value = response.data.investmentsTransactionsContent || [];
            investmentsRefreshContent.value = response.data.investmentsRefreshContent || [];
            instituteInsight.value = response.data.instituteInsight || {};
            institutionLogo.value = response.data.institutionLogo || "";
            depositTotal.value = response.data.accountsDepositTotal ?? 0;

            accounts.value.forEach((accountsDataRow: any) => {
                if (accountsDataRow.type) {
                    accountsDataRow.type = titleCase(accountsDataRow.type);
                }
                if (accountsDataRow.subtype) {
                    accountsDataRow.subtype = titleCase(accountsDataRow.subtype);
                }
            });

            transactionData.value.forEach((transactionDataRow: any) => {
                accounts.value.forEach((accountsRow: any) => {
                    if (accountsRow.account_id == transactionDataRow.account_id) {
                        transactionDataRow.account_name = accountsRow.name;
                    }
                });
                if (transactionDataRow.payment_channel) {
                    transactionDataRow.payment_channel = titleCase(transactionDataRow.payment_channel);
                }
            });
        })
        .catch((error: any) => {
            safeLogFrontend(
                "PremiumFeaturesDashboard:getConnectedData:Error",
                { error: error instanceof Error ? error.message : String(error) },
                "frontend"
            );
        });

    loadingDashboard.value = false;
}

function titleCase(str: string) {
    if (!str) return "";
    const splitStr = str.toLowerCase().split(" ");
    for (let i = 0; i < splitStr.length; i++) {
        splitStr[i] = splitStr[i].charAt(0).toUpperCase() + splitStr[i].substring(1);
    }
    return splitStr.join(" ");
}

function scoreLabel(score: any) {
    if (score >= 80) return "Excellent";
    if (score >= 60) return "Good";
    if (score >= 40) return "Fair";
    return "Poor";
}

function scoreColor(score: any) {
    if (score >= 80) return "bg-green-700 text-white";
    if (score >= 60) return "bg-yellow-600 text-black";
    if (score >= 40) return "bg-orange-600 text-white";
    return "bg-red-700 text-white";
}

async function dashboardGetConnectedTokens() {
    safeLogFrontend(
        "PremiumFeaturesDashboard:dashboardGetConnectedTokens:callFunction",
        { path: "/api/premiumFeatures/getConnectedTokens" },
        "frontend"
    );

    await axios
        .post("/api/premiumFeatures/getConnectedTokens")
        .then((response: any) => {
            if (response.data.content) {
                tokens.value = response.data.content;
            }
        })
        .catch((error: any) => {
            safeLogFrontend(
                "PremiumFeaturesDashboard:dashboardGetConnectedTokens:Error",
                { error: error instanceof Error ? error.message : String(error) },
                "frontend"
            );
        });
}

async function updatDaysCount() {
    loading.value = true;
    const numberOfDays = Number(document.getElementById("numberOfDays")?.innerText || 0);

    const now = new Date();
    const pastDate = new Date(now.getTime() - numberOfDays * 24 * 60 * 60 * 1000);
    const formattedPastDate = `${pastDate.getFullYear()}-${String(
        pastDate.getMonth() + 1
    ).padStart(2, "0")}-${String(pastDate.getDate()).padStart(2, "0")}`;

    const filtered = transactionDataCopy.value.filter((tx: any) => {
        return tx.date >= formattedPastDate;
    });

    transactionData.value = filtered;
    showAlert.value = true;
    setTimeout(() => {
        showAlert.value = false;
    }, 2000);
    loading.value = false;
}

function money(moneyVal: any) {
    return moneyVal < 0
        ? `-$${Math.abs(moneyVal)
            .toFixed(2)
            .replace(/\d(?=(\d{3})+\.)/g, "$&,")}`
        : `$${Math.abs(moneyVal)
            .toFixed(2)
            .replace(/\d(?=(\d{3})+\.)/g, "$&,")}`;
}

function selectNewConnection() {
    if (!selected.value) return;
    router.push(`/premiumFeatures/PremiumFeaturesDashboard/${btoa(selected.value)}`);
}

function refreshBalances() {
    getConnectedData();
}

function refreshTransactions() {
    getConnectedData();
}

function refreshItemStatus() {
    console.log("Refreshing item status...");
}

function refreshTransfers() {
    console.log("Refreshing transfers...");
}

watch(
    () => [props.institutionId, route.params.institutionId],
    () => {
        getConnectedData();
    }
);

onMounted(async () => {
    document.title = "Premium Features Dashboard";
    getConnectedData();
    dashboardGetConnectedTokens();

    Echo.private("ProcessPlaidWebhook").listen(".ProcessPlaidWebhook", (payload: any) => {
        console.log("Plaid Event Received:", payload);

        switch (payload.event) {
            case "balance.updated":
                refreshBalances();
                break;
            case "transactions.updated":
                refreshTransactions();
                break;
            case "item.status":
                refreshItemStatus();
                break;
            case "transfer.updated":
                refreshTransfers();
                break;
            default:
                console.log("Unknown Plaid event:", payload.event);
        }
    });
});

onUnmounted(() => {
    Echo.private("ProcessPlaidWebhook").stopListening(".ProcessPlaidWebhook");
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div v-if="isLoading && loadingDashboard" class="p-6 space-y-4">
            <Empty class="w-full">
                <EmptyHeader>
                    <EmptyMedia variant="icon" style="width: 250px; height: auto">
                        <img src="/logo.png" class="animate-pulse" alt="Countin Cookies Logo" />
                    </EmptyMedia>
                    <EmptyTitle>Preparing Your Premium Dashboard</EmptyTitle>
                    <EmptyDescription>
                        We're securely loading your connected accounts, balances, recurring bills,
                        and institution insights. This may take a moment — please avoid refreshing
                        the page while everything is being prepared.
                    </EmptyDescription>
                </EmptyHeader>
                <EmptyContent></EmptyContent>
            </Empty>
        </div>

        <div v-if="!loadingDashboard">
            <div class="mx-auto w-full max-w-5xl px-4 py-5">
                <h1 class="mb-4 text-center text-3xl font-bold md:text-4xl flex items-center justify-center gap-3">
                    <img v-if="institutionLogo" :src="'data:image/png;base64,' + institutionLogo" alt="Bank Logo"
                        class="h-10 w-10 rounded-full object-contain" />
                    {{ ConnectedName }}
                </h1>
            </div>

            <div class="mx-auto max-w-5xl px-4 py-5 text-center">
                <div class="inline-block m-2">
                    Select a new connection to display, then click 'Go'
                </div>
                <div class="inline-block m-2 w-full sm:w-1/2">
                    <Select v-model="selected" class="w-full">
                        <SelectTrigger id="selectNewConnnection">
                            <SelectValue placeholder="Select a connection name" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel></SelectLabel>
                                <SelectItem v-for="row in tokens" :key="row.institution_id"
                                    :value="String(row.institution_id)">
                                    {{ row.institution_name }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <div class="inline-block m-2">
                    <Button type="button" class="mt-2" tabindex="7" :disabled="processing || !selected"
                        data-test="select-new-connection-button" @click="selectNewConnection">
                        <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                        Go
                    </Button>
                </div>
            </div>

            <div class="grid auto-rows-min gap-4 md:grid-cols-3 m-2">
                <div
                    class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <p class="boxHeader">Accounts and balances</p>
                    <div class="text-center text-xl font-semibold mt-4">
                        Total Deposit Accounts: ${{ depositTotal }}
                    </div>

                    <customAccordion :data="accounts || []" dataName="accounts" />
                </div>

                <div
                    class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <p class="boxHeader">Recurring Bills</p>
                    <customAccordion :data="transactionsRecurring" dataName="transactionsRecurring" />
                </div>

                <div
                    class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <p class="boxHeader">Institution Insight</p>
                    <div class="p-2 space-y-8">
                        <Card class="border border-gray-700 rounded-lg bg-gray-900">
                            <CardHeader class="text-xl font-semibold">
                                <CardTitle>Lending Score</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div class="flex items-center gap-4">
                                    <div class="text-5xl font-bold">
                                        {{ instituteInsight["lend_score"]?.score ?? 0 }}
                                    </div>

                                    <div :class="scoreColor(instituteInsight['lend_score']?.score)"
                                        class="px-3 py-1 rounded-md text-sm font-medium">
                                        {{ scoreLabel(instituteInsight["lend_score"]?.score ?? 0) }}
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <h3 class="text-sm font-semibold mb-2">Reason Codes</h3>
                                    <ul class="text-gray-300 text-sm space-y-1">
                                        <li v-for="row in instituteInsight['lend_score']?.reason_codes" :key="row">
                                            • {{ reasonMap[row] }}
                                        </li>
                                    </ul>
                                </div>
                            </CardContent>
                        </Card>

                        <section class="border border-gray-700 rounded-lg p-5 bg-gray-900">
                            <Accordion type="single" collapsible>
                                <AccordionItem value="Insight">
                                    <AccordionTrigger>
                                        <h2 class="text-xl font-semibold mb-3">Insight</h2>
                                    </AccordionTrigger>
                                    <AccordionContent>
                                        <div class="space-y-3 text-sm">
                                            <customAccordion :data="instituteInsight['30_days'] || []"
                                                dataName="Insight" :money="money" :title="'30 Day Insight'"
                                                :chartData="dataAreaIncomingOutgoing" />
                                            <customAccordion :data="instituteInsight['60_days'] || []"
                                                dataName="Insight" :money="money" :title="'60 Day Insight'" />
                                            <customAccordion :data="instituteInsight['90_days'] || []"
                                                dataName="Insight" :money="money" :title="'90 Day Insight'" />
                                        </div>
                                    </AccordionContent>
                                </AccordionItem>
                            </Accordion>
                        </section>

                        <section class="border border-gray-700 rounded-lg p-5 bg-gray-900">
                            <Accordion type="single" collapsible>
                                <AccordionItem value="Category_Drift">
                                    <AccordionTrigger>
                                        <h2 class="text-xl font-semibold mb-3">Category Drift</h2>
                                    </AccordionTrigger>
                                    <AccordionContent>
                                        <div class="space-y-3 text-sm">
                                            <customAccordion
                                                :data="instituteInsight['category_drift']?.['30_to_60'] || []"
                                                dataName="Drift" :money="money" :title="'30 → 60 Days'" />
                                            <customAccordion
                                                :data="instituteInsight['category_drift']?.['60_to_90'] || []"
                                                dataName="Drift" :money="money" :title="'60 → 90 Days'" />
                                            <customAccordion
                                                :data="instituteInsight['category_drift']?.['30_to_90'] || []"
                                                dataName="Drift" :money="money" :title="'30 → 90 Days'" />
                                        </div>
                                    </AccordionContent>
                                </AccordionItem>
                            </Accordion>
                        </section>

                        <section class="border border-gray-700 rounded-lg p-5 bg-gray-900">
                            <Accordion type="single" collapsible>
                                <AccordionItem value="Merchant_Drift">
                                    <AccordionTrigger>
                                        <h2 class="text-xl font-semibold mb-3">Merchant Drift</h2>
                                    </AccordionTrigger>
                                    <AccordionContent>
                                        <div class="space-y-3 text-sm">
                                            <customAccordion
                                                :data="instituteInsight['merchant_drift']?.['30_to_60'] || []"
                                                dataName="Drift" :money="money" :title="'30 → 60 Days'" />
                                            <customAccordion
                                                :data="instituteInsight['merchant_drift']?.['60_to_90'] || []"
                                                dataName="Drift" :money="money" :title="'60 → 90 Days'" />
                                            <customAccordion
                                                :data="instituteInsight['merchant_drift']?.['30_to_90'] || []"
                                                dataName="Drift" :money="money" :title="'30 → 90 Days'" />
                                        </div>
                                    </AccordionContent>
                                </AccordionItem>
                            </Accordion>
                        </section>
                    </div>
                </div>
            </div>

            <div class="flex justify-center py-5">
                <div class="border border-white rounded-md p-3 m-2.5 flex flex-col gap-4 max-w-81.25 md:max-w-none">
                    <p class="boxHeader">
                        This box shows your transactions for the last 90 days. You can change the time range to show
                        transactions for the last 30, 60 or 90 days.
                    </p>
                    <div class="max-h-96.25 overflow-y-auto">
                        <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;"
                            v-if="showAlert">
                            <Alert style="color: green">
                                <AlertTitle>Success! Transaction Data updated</AlertTitle>
                            </Alert>
                        </div>
                        <DataTable :columns="columnsTransactions" :data="transactionData || []"
                            :show-edit-button="false" :show-search-input="true" :show-select-input="true"
                            :processing="processing" :updatDaysCount="updatDaysCount" searchName="name" />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>