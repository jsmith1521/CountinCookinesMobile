<script setup lang="ts" generic="TData, TValue">
import { columnsIncoming } from '@/components/DataTable/columnsIncoming';
import { columnsOutgoing } from '@/components/DataTable/columnsOutgoing';
import DataTable from '@/components/DataTable/data-table.vue';
import type { ChartConfig } from '@/components/ui/chart';
import { BarChart } from '@/components/ui/barChart';
import { PieChart } from '@/components/ui/pieChart';
import { AreaChart } from '@/components/ui/areaChart';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import axios from 'axios';
import { computed, onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { AlertCircleIcon, X } from 'lucide-vue-next';
import {
    Alert,
    AlertDescription,
    AlertTitle,
} from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Card,
    CardContent,
} from '@/components/ui/card';
import Loading from '@/components/Loading.vue';

const router = useRouter();

/** Global Const and Functions */
const loading = ref(false);
const error = ref<string | null>(null);
const successMessage = ref<string | null>(null);
const processing = computed(() => loading.value);
const showAlert = ref(true);
const selectedBudgetName = ref('');
const selectedBudgetDate = ref('');
const dataAvailableBudgetDatesDropdown = ref(false);
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];
const promotions = 1;
const showPromotionCard = ref(true);

const closePromotionCard = () => {
    showPromotionCard.value = false;
    localStorage.setItem(
        'premium-cookies-giveaway-dismissed-at',
        Date.now().toString()
    );
};

function handleApiError(err: unknown) {
    if (axios.isAxiosError(err) && err.response?.status === 401) {
        localStorage.removeItem('auth_token');
        delete axios.defaults.headers.common['Authorization'];
        router.push('/login');
        return;
    }
    error.value = err instanceof Error ? err.message : String(err);
}

/** Pie Chart */
const dataPieIncoming = ref<any[]>([]);
const dataPieOutgoing = ref<any[]>([]);
const dataAvailableBudgetNames = ref<string[]>([]);
const dataAvailableBudgetDates = ref<string[]>([]);
const dataNames = ref<string[]>([]);
const dataDates = ref<string[]>([]);
const fetchedData = ref<any[]>([]);

const pieChartConfigIncoming = {
    Amount: {
        label: 'Amount',
        color: 'green',
    },
    Investments: {
        label: 'Investments',
        color: 'var(--chart-1)',
    },
    Job: {
        label: 'Job',
        color: 'var(--chart-2)',
    },
    'Child Support': {
        label: 'Child Support',
        color: 'var(--chart-3)',
    },
    Alimony: {
        label: 'Alimony',
        color: 'var(--chart-4)',
    },
    Business: {
        label: 'Business',
        color: 'var(--chart-5)',
    },
    Other: {
        label: 'Other',
        color: 'orange',
    },
} satisfies ChartConfig;

const pieChartConfigOutgoing = {
    Amount: {
        label: 'Amount',
        color: 'red',
    },
    Rent: {
        label: 'Rent',
        color: 'var(--chart-1)',
    },
    Utilities: {
        label: 'Utilities',
        color: 'var(--chart-2)',
    },
    Groceries: {
        label: 'Groceries',
        color: 'var(--chart-3)',
    },
    Transportation: {
        label: 'Transportation',
        color: 'var(--chart-4)',
    },
    Insurance: {
        label: 'Insurance',
        color: 'var(--chart-5)',
    },
    Healthcare: {
        label: 'Healthcare',
        color: 'purple',
    },
    'Debt Payments': {
        label: 'Debt Payments',
        color: 'red',
    },
    Entertainment: {
        label: 'Entertainment',
        color: 'blue',
    },
    Subscriptions: {
        label: 'Subscriptions',
        color: 'yellow',
    },
    Education: {
        label: 'Education',
        color: 'green',
    },
    Miscellaneous: {
        label: 'Miscellaneous',
        color: 'red',
    },
    Other: {
        label: 'Other',
        color: 'purple',
    },
} satisfies ChartConfig;

const pieChartTitleIncoming = 'Incoming Overview';
const pieChartDescriptionIncoming = 'Distribution of your incoming amounts for the selected month.';
const pieChartTitleOutgoing = 'Outgoing Overview';
const pieChartDescriptionOutgoing = 'Distribution of your expenses for the selected month.';

async function fetchAvailableBudgetNamesAndDates() {
    loading.value = true;
    error.value = null;
    try {
        const response = await axios.get('/api/getAvailableBudgetDates');
        fetchedData.value = response.data.data ?? [];
    } catch (err: unknown) {
        handleApiError(err);
    } finally {
        loading.value = false;
    }

    dataAvailableBudgetNames.value = [];
    for (let x = 0; x < fetchedData.value.length; x++) {
        const name = fetchedData.value[x]['name'];
        if (name && !dataAvailableBudgetNames.value.includes(name)) {
            dataAvailableBudgetNames.value.push(name);
        }
    }
    dataNames.value = [...dataAvailableBudgetNames.value];
}

function getNewData() {
    const budgetName = selectedBudgetName.value;
    const budgetDate = selectedBudgetDate.value;
    if (!budgetName || !budgetDate) return;

    fetchPieDataIncoming(budgetDate, budgetName);
    fetchPieDataOutgoing(budgetDate, budgetName);
    fetchDataMonthlyDetailsIncomingOutgoing(budgetDate, budgetName);
    fetchDataBillsDueThisWeek(budgetDate, budgetName);
}

function setDatesAvailable(budgetName: string) {
    if (!budgetName) return;

    dataAvailableBudgetDates.value = [];
    for (let x = 0; x < fetchedData.value.length; x++) {
        if (
            fetchedData.value[x]['name'] === budgetName &&
            !dataAvailableBudgetDates.value.includes(
                fetchedData.value[x]['budgetMonthYear'],
            )
        ) {
            dataAvailableBudgetDates.value.push(
                fetchedData.value[x]['budgetMonthYear'],
            );
        }
    }
    selectedBudgetDate.value = '';
    dataDates.value = [...dataAvailableBudgetDates.value];
    if (typeof sortBudgetMonths === 'function') {
        dataDates.value = sortBudgetMonths(dataDates.value);
    }
    dataAvailableBudgetDatesDropdown.value = true;
    dataDataBillsDueThisWeek.value = [];
    dataMonthlyDetailsIncoming.value = [];
    dataMonthlyDetailsOutgoing.value = [];
    fetchBarDataIncomingOutgoing(budgetName);
    fetchAreaDataIncomingOutgoing(budgetName);
}

async function fetchPieDataIncoming(date: string, budgetName: string) {
    loading.value = true;
    error.value = null;
    let returnData: any[] = [];
    try {
        const response = await axios.get('/api/getUserInfoPieIncoming', {
            params: {
                date,
                name: budgetName,
            },
        });
        returnData = response.data.data ?? [];
    } catch (err: unknown) {
        handleApiError(err);
    } finally {
        loading.value = false;
    }
    dataPieIncoming.value = setTotalAndName(returnData, 'Incoming');
    dataPieIncoming.value.forEach(function (arrayItem: any) {
        arrayItem.title = arrayItem.title + ' - ' + arrayItem.type;
    });
}

async function fetchPieDataOutgoing(date: string, budgetName: string) {
    loading.value = true;
    error.value = null;
    let returnData: any[] = [];
    try {
        const response = await axios.get('/api/getUserInfoPieOutgoing', {
            params: {
                date,
                name: budgetName,
            },
        });
        returnData = response.data.data ?? [];
    } catch (err: unknown) {
        handleApiError(err);
    } finally {
        loading.value = false;
    }
    dataPieOutgoing.value = setTotalAndName(returnData, 'Outgoing');
    dataPieOutgoing.value.forEach(function (arrayItem: any) {
        arrayItem.title = arrayItem.title + ' - ' + arrayItem.type;
    });
}

function setTotalAndName(returnData: any[], type: string) {
    if (type == 'Incoming') {
        for (let x = 0; x < returnData.length; x++) {
            switch (returnData[x].frequencyofIncome) {
                case 'Weekly':
                    returnData[x].Amount = returnData[x].Amount * 4;
                    returnData[x].title =
                        returnData[x].title +
                        ' - Because it is a weekly income, You recieve this per month.';
                    break;
                case 'Bi-Weekly':
                    returnData[x].Amount = returnData[x].Amount * 2;
                    returnData[x].title =
                        returnData[x].title +
                        ' - Because it is a bi-weekly income, You recieve this per month.';
                    break;
                case 'Quarterly':
                    returnData[x].Amount = returnData[x].Amount / 3;
                    returnData[x].title =
                        returnData[x].title +
                        ' - Because it is a quarterly income, You recieve this per month.';
                    break;
                case 'Yearly':
                    returnData[x].Amount = returnData[x].Amount / 12;
                    returnData[x].title =
                        returnData[x].title +
                        ' - Because it is a yearly income, You recieve this per month.';
                    break;
                default:
                    break;
            }
        }
    } else {
        for (let x = 0; x < returnData.length; x++) {
            switch (returnData[x].frequencyofOutgoing) {
                case 'Weekly':
                    returnData[x].total = returnData[x].total * 4;
                    returnData[x].name =
                        returnData[x].name +
                        ' - Because it is a weekly bill, You pay this per month.';
                    break;
                case 'Bi-Weekly':
                    returnData[x].total = returnData[x].total * 2;
                    returnData[x].name =
                        returnData[x].name +
                        ' - Because it is a bi-Weekly bill, You pay this per month';
                    break;
                case 'Quarterly':
                    returnData[x].total = returnData[x].total / 3;
                    returnData[x].name =
                        returnData[x].name +
                        ' - Because it is a quarterly bill, You pay this per month.';
                    break;
                case 'Yearly':
                    returnData[x].total = returnData[x].total / 12;
                    returnData[x].name =
                        returnData[x].name +
                        ' - Because it is a yearly bill, You pay this per month.';
                    break;
                default:
                    break;
            }
        }
    }
    return returnData;
}

/** Bar Chart */
const dataBarIncomingOutgoing = ref<any[]>([]);
const barChartConfig = {
    Incoming: {
        label: 'Incoming',
        color: 'var(--chart-1)',
    },
    Outgoing: {
        label: 'Outgoing',
        color: 'var(--chart-2)',
    },
} satisfies ChartConfig;
const barChartTitle = '6-Month Income vs Spending';
const barChartDescription = 'Monthly totals for incoming and outgoing amounts over the last six months.';

async function fetchBarDataIncomingOutgoing(name: string) {
    loading.value = true;
    error.value = null;
    if (name) {
        try {
            const response = await axios.get('/api/getUserInfoBarIncomingOutgoing', {
                params: {
                    name,
                },
            });
            dataBarIncomingOutgoing.value = response.data.data ?? [];
            dataBarIncomingOutgoing.value.forEach(function (arrayItem: any) {
                arrayItem.date = new Date(arrayItem.date);
            });
        } catch (err: unknown) {
            handleApiError(err);
        } finally {
            loading.value = false;
        }
    }
}

/** Area Chart */
const dataAreaIncomingOutgoing = ref<any[]>([]);
const areaChartConfig = {
    Incoming: {
        label: 'Incoming',
        color: 'var(--chart-1)',
    },
    Outgoing: {
        label: 'Outgoing',
        color: 'var(--chart-2)',
    },
} satisfies ChartConfig;
const areaChartTitle = '9-Month Financial Trend';
const areaChartDescription = 'Total incoming and outgoing movement across the last nine months.';

async function fetchAreaDataIncomingOutgoing(name: string) {
    loading.value = true;
    error.value = null;
    if (name) {
        try {
            const response = await axios.get('/api/getUserInfoAreaIncomingOutgoing', {
                params: {
                    name,
                },
            });
            dataAreaIncomingOutgoing.value = response.data.data ?? [];
        } catch (err: unknown) {
            handleApiError(err);
        } finally {
            loading.value = false;
        }
    }
}

/** Budget Details Tables */
const dataMonthlyDetailsIncoming = ref<any[]>([]);
const dataMonthlyDetailsOutgoing = ref<any[]>([]);

async function fetchDataMonthlyDetailsIncomingOutgoing(
    date: string,
    name: string,
) {
    loading.value = true;
    error.value = null;
    try {
        const response1 = await axios.get('/api/getUserMonthlyDetailsIncoming', {
            params: {
                date,
                name,
            },
        });
        dataMonthlyDetailsIncoming.value =
            response1.data.incoming_data_table ?? [];

        const response2 = await axios.get('/api/getUserMonthlyDetailsOutgoing', {
            params: {
                date,
                name,
            },
        });
        dataMonthlyDetailsOutgoing.value =
            response2.data.outgoing_data_table ?? [];
    } catch (err: unknown) {
        handleApiError(err);
    } finally {
        loading.value = false;
    }
}

const dataDataBillsDueThisWeek = ref<any[]>([]);
async function fetchDataBillsDueThisWeek(date: string, name: string) {
    loading.value = true;
    error.value = null;
    try {
        const response = await axios.get('/api/getUserBillsDueThisWeek', {
            params: {
                date,
                name,
            },
        });
        dataDataBillsDueThisWeek.value = response.data.data ?? [];
    } catch (err: unknown) {
        handleApiError(err);
    } finally {
        loading.value = false;
    }
}

watch(selectedBudgetName, (newName) => {
    if (newName) {
        setDatesAvailable(newName);
    }
});

watch(selectedBudgetDate, (value: string) => {
    if (!value) return;
    getNewData();
});

/** functions loaded when the page loads */
onMounted(async () => {
    document.title = 'Dashboard | Countin Cookies';
    await fetchAvailableBudgetNamesAndDates();

    setTimeout(() => {
        showAlert.value = false;
    }, 4000);

    if (showPromotionCard.value === true) {
        const dismissedAt = localStorage.getItem(
            'premium-cookies-giveaway-dismissed-at'
        );

        if (dismissedAt) {
            const oneDay = 1000 * 60 * 60 * 24;
            if (Date.now() - Number(dismissedAt) < oneDay) {
                showPromotionCard.value = false;
            }
        }
    }
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div v-if="successMessage" class="error">{{ successMessage }}</div>
            <div v-if="error" class="error" style="height: 50px; width: auto; margin: auto;">
                <Alert v-if="showAlert" variant="destructive">
                    <AlertCircleIcon />
                    <AlertTitle>Error</AlertTitle>
                    <AlertDescription>
                        {{ error }}
                    </AlertDescription>
                </Alert>
            </div>
            <div v-if="loading" class="w-full flex flex-col items-center pt-4 gap-3">
                <Loading title="Loading Your Dashboard"
                    description="Preparing your budget data, recent activity, and account overview. This will only take a moment — please avoid refreshing the page while everything loads." />
            </div>
            <div v-if="!loading" class="w-full flex flex-col items-center pt-4 gap-3">
                <Card v-if="promotions === 1 && showPromotionCard" class="relative">
                    <Button variant="ghost" size="icon" class="absolute right-2 top-2 h-6 w-6"
                        @click="closePromotionCard">
                        <X class="h-4 w-4" />
                    </Button>
                    <CardContent class="text-center">
                        <h3 class="text-sm font-bold text-[#E6A321]">
                            🍪 Premium Cookies Giveaway
                        </h3>
                        <p class="mt-2">
                            Congratulations!
                            You have been entered in the Premium Cookies Giveaway.
                            ($85 value).
                        </p>
                    </CardContent>
                </Card>
                <Select v-model="selectedBudgetName" id="dataAvailableBudgetNames">
                    <SelectTrigger class="w-[220px]">
                        <SelectValue placeholder="Select a budget name" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectGroup>
                            <SelectLabel>Budget Name</SelectLabel>
                            <SelectItem v-for="(value) in dataNames" :key="value" :value="value" class="w-[202px]">
                                {{ value }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>
                <div v-if="dataAvailableBudgetDatesDropdown" id="showDataAvailableBudgetDates">
                    <Select v-model="selectedBudgetDate">
                        <SelectTrigger class="w-[220px]">
                            <SelectValue placeholder="Select a budget date" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Budget Dates</SelectLabel>
                                <SelectItem v-for="(value) in dataDates" :key="value" :value="value" class="w-[202px]">
                                    {{ value }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
            </div>
            <div class="grid auto-rows-min gap-4 md:grid-cols-4" style="margin-top: 50px;">
                <div v-if="dataPieIncoming.length > 0 && !loading"
                    class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <PieChart :chartData="dataPieIncoming" :chartConfig="pieChartConfigIncoming"
                        :chartTitle="pieChartTitleIncoming" :chartDecription="pieChartDescriptionIncoming" />
                </div>
                <div v-if="dataPieOutgoing.length > 0 && !loading"
                    class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <PieChart :chartData="dataPieOutgoing" :chartConfig="pieChartConfigOutgoing"
                        :chartTitle="pieChartTitleOutgoing" :chartDecription="pieChartDescriptionOutgoing" />
                </div>
                <div v-if="dataBarIncomingOutgoing.length > 0 && !loading">
                    <BarChart :chartData="dataBarIncomingOutgoing" :chartConfig="barChartConfig"
                        :chartTitle="barChartTitle" :chartDecription="barChartDescription" />
                </div>
                <div v-if="dataAreaIncomingOutgoing.length > 0 && !loading">
                    <AreaChart :chartData="dataAreaIncomingOutgoing" :chartConfig="areaChartConfig"
                        :chartTitle="areaChartTitle" :chartDecription="areaChartDescription" />
                </div>
            </div>
            <div class="grid auto-rows-min gap-4 justify-center justify-items-center">
                <div v-if="dataMonthlyDetailsIncoming.length > 0 && !loading" class="flex py-5">
                    <div class="border border-white rounded-md p-3 m-2.5 flex flex-col gap-4 max-w-81.25 md:max-w-none">
                        <p class="boxHeader">
                            Current Monthly Incoming Overview
                        </p>
                        <div class="max-h-96.25 overflow-y-auto">
                            <DataTable :columns="columnsIncoming" :data="dataMonthlyDetailsIncoming"
                                :show-edit-button="true" :show-search-input="true" :processing="processing"
                                :budgeName="selectedBudgetName" :budgeDate="selectedBudgetDate" />
                        </div>
                    </div>
                </div>
                <div v-if="dataMonthlyDetailsOutgoing.length > 0 && !loading" class="flex py-5">
                    <div class="border border-white rounded-md p-3 m-2.5 flex flex-col gap-4 max-w-81.25 md:max-w-none">
                        <p class="boxHeader">
                            Current Monthly Outgoing Overview
                        </p>
                        <div class="max-h-96.25 overflow-y-auto">
                            <DataTable :columns="columnsOutgoing" :data="dataMonthlyDetailsOutgoing"
                                :show-edit-button="true" :show-search-input="true" :processing="processing"
                                :budgeName="selectedBudgetName" :budgeDate="selectedBudgetDate" />
                        </div>
                    </div>
                </div>
                <div v-if="dataDataBillsDueThisWeek.length > 0 && !loading" class="flex py-5">
                    <div class="border border-white rounded-md p-3 m-2.5 flex flex-col gap-4 max-w-81.25 md:max-w-none">
                        <p class="boxHeader">
                            Bills Due This Week
                        </p>
                        <div class="max-h-96.25 overflow-y-auto">
                            <DataTable :columns="columnsOutgoing" :data="dataDataBillsDueThisWeek"
                                :show-edit-button="false" :show-search-input="true" :processing="processing"
                                :budgeName="selectedBudgetName" :budgeDate="selectedBudgetDate" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>