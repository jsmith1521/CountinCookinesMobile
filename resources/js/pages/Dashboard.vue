<script setup lang="ts" generic="TData, TValue">
    import { ref, onMounted, computed  } from 'vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import { dashboard } from '@/routes';
    import { type BreadcrumbItem } from '@/types';
    import { Head } from '@inertiajs/vue3';
    import { DonutChart } from "@/components/ui/chart-donut"
    import { BarChart } from "@/components/ui/chart-bar"
    import { LineChart } from "@/components/ui/chart-line"
    import { ChartTooltip } from '@/components/ui/chart';
    import axios from "axios";
    import { columnsIncoming } from '@/components/DataTable/columnsIncoming'
    import { columnsOutgoing } from '@/components/DataTable/columnsOutgoing'
    import DataTable from '@/components/DataTable/data-table.vue'
    import VueSelect from "vue3-select-component";
    import "vue3-select-component/styles";

    /** Global Const */
    const loading = ref(false)
    const error = ref<string | null>(null)
    const processing = computed(() => loading.value)
    const selectedOptionDataAvailableBudgetDates = ref("");
    const selectedOptionDataAvailableBudgetNames = ref("");
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Dashboard',
            href: dashboard().url,
        },
    ]

    /** Pie/Donut Chart */ 
    const valueFormatter = (tick: number | Date) => typeof tick === "number" ? `$ ${new Intl.NumberFormat("us").format(tick).toString()}` : ""
    const dataDonutIncoming = ref<any[]>([])
    const dataDonutOutgoing = ref<any[]>([])
    const dataAvailableBudgetNames = ref<any[]>([])
    const dataAvailableBudgetDates = ref<any[]>([])
    const dataNames = ref<any[]>([])
    const dataDates = ref<any[]>([])
    const fetchedData = ref<any[]>([])

    // add to utility file later
    async function fetchAvailableBudgetNamesAndDates() {
        loading.value = true
        error.value = null
        try {
            const response = await axios.get('getAvailableBudgetDates')
            fetchedData.value = response.data.data ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        for(let x = 0; x < fetchedData.value.length; x++){
            if(!dataAvailableBudgetNames.value.includes(fetchedData.value[x]['name'])){
                dataAvailableBudgetNames.value.push(fetchedData.value[x]['name'])
            }
        }
        dataNames.value = [...dataAvailableBudgetNames.value];
    }
  
    async function fetchDonutDataIncoming(date: string, budgetName: string) {
        loading.value = true
        error.value = null
        let returnData;
        try {
            const response = await axios.get('getUserInfoDonutIncoming', {
                params: {
                    date: date,
                    name: budgetName,
                }
            })

            returnData = response.data.data ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        dataDonutIncoming.value = setTotalAndName(returnData, 'Incoming');
        // console.log(dataDonutIncoming.value)
    }

    async function fetchDonutDataOutgoing(date: string, budgetName: string) {
        loading.value = true
        error.value = null
        let returnData;
        try {
            const response = await axios.get('getUserInfoDonutOutgoing', {
                params: {
                    date: date,
                    name: budgetName
                }
            })
            returnData = response.data.data ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        dataDonutOutgoing.value = setTotalAndName(returnData, 'Outgoing');
        // console.log(dataDonutOutgoing.value)
    }

    function setTotalAndName(returnData: any[], type: string) {
        if(type == 'Incoming'){
            for(let x = 0; x < returnData.length; x++){
            switch(returnData[x].frequencyofIncome){
                case 'Weekly':
                    returnData[x].total = returnData[x].total * 4;
                    returnData[x].name = returnData[x].name + ' - Because it is a weekly income, You recieve this per month.'
                    break;
                case 'Bi-Weekly':
                    returnData[x].total = returnData[x].total * 2;
                    returnData[x].name = returnData[x].name + ' - Because it is a bi-weekly income, You recieve this per month.'
                    break;
                case 'Quarterly':
                    returnData[x].total = returnData[x].total / 3;
                    returnData[x].name = returnData[x].name + ' - Because it is a quarterly income, You recieve this per month.'
                    break;
                case 'Yearly':
                    returnData[x].total = returnData[x].total / 12;
                    returnData[x].name = returnData[x].name + ' - Because it is a yearly income, You recieve this per month.'
                    break
                default:
                    // code block
                    break;
            }
        }
        } else {
            for(let x = 0; x < returnData.length; x++){
                switch(returnData[x].frequencyofOutgoing){
                    case 'Weekly':
                        returnData[x].total = returnData[x].total * 4;
                        returnData[x].name = returnData[x].name + ' - Because it is a weekly bill, You pay this per month.'
                        break;
                    case 'Bi-Weekly':
                        returnData[x].total = returnData[x].total * 2;
                        returnData[x].name = returnData[x].name + ' - Because it is a bi-Weekly bill, You pay this per month'
                        break;
                    case 'Quarterly':
                        returnData[x].total = returnData[x].total / 3;
                        returnData[x].name = returnData[x].name + ' - Because it is a quarterly bill, You pay this per month.'
                        break;
                    case 'Yearly':
                        returnData[x].total = returnData[x].total / 12;
                        returnData[x].name = returnData[x].name + ' - Because it is a yearly bill, You pay this per month.'
                        break
                    default:
                        // code block
                        break;
                }
            }
        }
        return returnData;
    }

    function getNewData(date: any) {
        const dataAvailableBudgetDatesDropdown = document.getElementById("vue-select-dataAvailableBudgetNames-combobox")?.innerText ?? '';
        fetchDonutDataIncoming(date, dataAvailableBudgetDatesDropdown);
        fetchDonutDataOutgoing(date, dataAvailableBudgetDatesDropdown);
        fetchDataMonthlyDetailsIncomingOutgoing(date, dataAvailableBudgetDatesDropdown);
        fetchDataBillsDueThisWeek(date, dataAvailableBudgetDatesDropdown);
    }

    function setDatesAvailable(value: any) {
        dataAvailableBudgetDates.value = [];
        for(let x = 0; x < fetchedData.value.length; x++){
            if(fetchedData.value[x]['name'] === value && !dataAvailableBudgetDates.value.includes(fetchedData.value[x]['budgetMonthYear'])){
                dataAvailableBudgetDates.value.push(fetchedData.value[x]['budgetMonthYear'])
            }
        }
        dataDates.value = [...dataAvailableBudgetDates.value];
        const dataAvailableBudgetDatesDropdown = document.getElementById("showDataAvailableBudgetDates");
        if (!dataAvailableBudgetDatesDropdown) return;
        dataAvailableBudgetDatesDropdown.style.display = "block";
        dataDataBillsDueThisWeek.value = [];
        dataMonthlyDetailsIncoming.value = [];
        dataMonthlyDetailsOutgoing.value = [];
        dataDonutIncoming.value = [];
        dataDonutOutgoing.value = [];
        fetchBarDataIncomingOutgoing(value);
        fetchLineDataIncomingOutgoing(value);
    }

    function hideShowDataAvailableBudgetDates() {
        const dataAvailableBudgetDatesDropdown = document.getElementById("showDataAvailableBudgetDates");
        if (!dataAvailableBudgetDatesDropdown) return;
        dataAvailableBudgetDatesDropdown.style.display = "none";
        selectedOptionDataAvailableBudgetDates.value = "";
        dataDataBillsDueThisWeek.value = [];
        dataMonthlyDetailsIncoming.value = [];
        dataMonthlyDetailsOutgoing.value = [];
        dataDonutIncoming.value = [];
        dataDonutOutgoing.value = [];
        dataBarIncomingOutgoing.value = [];
        dataLineIncomingOutgoing.value = [];
    }

    function hideDataAvailableBudgetData() {
        dataDataBillsDueThisWeek.value = [];
        dataMonthlyDetailsIncoming.value = [];
        dataMonthlyDetailsOutgoing.value = [];
        dataDonutIncoming.value = [];
        dataDonutOutgoing.value = [];
    }
   
    /** Bar Chart */
    const dataBarIncomingOutgoing = ref<any[]>([])
  
    async function fetchBarDataIncomingOutgoing(name: string) {
        loading.value = true
        error.value = null
        if (name){
            try {
                const response = await axios.get('getUserInfoBarIncomingOutgoing', {
                    params: {
                        name: name
                    }
                })
                dataBarIncomingOutgoing.value = response.data.data ?? []
            } catch (err: unknown) {
                error.value = err instanceof Error ? err.message : String(err)
            } finally {
                loading.value = false
            }
        }
        // console.log(dataBarIncomingOutgoing.value)
    }

    /** Line Chart */
    const dataLineIncomingOutgoing = ref<any[]>([])
  
    async function fetchLineDataIncomingOutgoing(name: string) {
        loading.value = true
        error.value = null
        if (name){
            try {
                const response = await axios.get('getUserInfoLineIncomingOutgoing', {
                    params: {
                        name: name
                    }
                })
                dataLineIncomingOutgoing.value = response.data.data ?? []
            } catch (err: unknown) {
                error.value = err instanceof Error ? err.message : String(err)
            } finally {
                loading.value = false
            }
        }
        // console.log(dataLineIncomingOutgoing.value)
    }

    /** Budget Details Area */
    const dataMonthlyDetailsIncoming = ref<any[]>([])
    const dataMonthlyDetailsOutgoing = ref<any[]>([])

    async function fetchDataMonthlyDetailsIncomingOutgoing(date: string, name: string) {
        loading.value = true
        error.value = null
        try {
            const response1 = await axios.get('getUserMonthlyDetailsIncoming', {
                params: {
                    date: date,
                    name: name,
                }
            })
            dataMonthlyDetailsIncoming.value = response1.data.incoming_data_table ?? []
            const response2 = await axios.get('getUserMonthlyDetailsOutgoing', {
                params: {
                    date: date,
                    name: name,
                }
            })
            dataMonthlyDetailsOutgoing.value = response2.data.outgoing_data_table ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        // console.log(dataMonthlyDetailsIncoming.value)
        // console.log(dataMonthlyDetailsOutgoing.value)
    }

    const dataDataBillsDueThisWeek = ref<any[]>([])
    async function fetchDataBillsDueThisWeek(date: string, name: string) {
        loading.value = true
        error.value = null
        try {
            const response = await axios.get('getUserBillsDueThisWeek', {
                params: {
                    date: date,
                    name: name,
                }
            })
            dataDataBillsDueThisWeek.value = response.data.data ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        // console.log(dataDataBillsDueThisWeek.value)
    }

    /** functions loaded when the page loads */
    onMounted(async () => {
        fetchAvailableBudgetNamesAndDates();
    })
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div
                    class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                <div>
                    <VueSelect
                        uid="dataAvailableBudgetNames"
                        v-model="selectedOptionDataAvailableBudgetNames"
                        :options="dataNames.map(o => ({ label: o, value: o }))"
                        placeholder="Select a budget name"
                        @option-selected="(option) => setDatesAvailable(option.value)"
                        @option-deselected="hideShowDataAvailableBudgetDates"
                        class="custom-select"
                    />
                <div id="showDataAvailableBudgetDates" name="showDataAvailableBudgetDates" style="display: none;">
                    <VueSelect
                        uid="dataAvailableBudgetDates"
                        v-model="selectedOptionDataAvailableBudgetDates"
                        :options="dataDates.map(o => ({ label: o, value: o }))"
                        placeholder="Select a budget date"
                        @option-selected="(option) => getNewData(option.value)"
                        @option-deselected="hideDataAvailableBudgetData"
                        class="custom-select"
                    />
                </div>
            </div>
                <div>
                    This box shows your current monthly incoming
                </div>
                <div v-if="loading" class="loading">Loading...</div>
                <div v-if="error" class="error">{{ error }}</div>
                <DonutChart
                    index="name"
                    :category="'total'"
                    :data="dataDonutIncoming"
                    :custom-tooltip="ChartTooltip"
                    :value-formatter="valueFormatter"
                    :colors="['red', 'orange', 'yellow', 'green', 'blue', 'indigo', 'purple']"
                />
                <div>
                    This box shows your current monthly outgoing
                </div>
                <DonutChart
                    index="name"
                    :category="'total'"
                    :data="dataDonutOutgoing"
                    :custom-tooltip="ChartTooltip"
                    :value-formatter="valueFormatter"
                    :colors="['red', 'orange', 'yellow', 'green', 'blue', 'indigo', 'purple']"
                />
            </div>
            <div
                class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <div>
                    This box shows your budget over 6 months
                </div>
                <BarChart
                    index="name"
                    :data="dataBarIncomingOutgoing"
                    :categories="['Incoming', 'Outgoing']"
                    :y-formatter="(tick, i) => {
                    return typeof tick === 'number'
                        ? `$ ${new Intl.NumberFormat('us').format(tick).toString()}`
                        : ''
                    }"
                    :rounded-corners="4"
                    :custom-tooltip="ChartTooltip"
                    :colors="['green', 'red',]"
                />
            </div>
            <div
                class="relative aspect-video rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <div>
                    This box shows your total income and outgoing over a lifetime of the budget
                </div>
                <LineChart
                :data="dataLineIncomingOutgoing"
                index="date"
                :categories="['Incoming', 'Outgoing']"
                :y-formatter="(tick, i) => {
                return typeof tick === 'number'
                    ? `$ ${new Intl.NumberFormat('us').format(tick).toString()}`
                    : ''
                }"
                :custom-tooltip="ChartTooltip"
                :colors="['green', 'red',]"
            />
            </div>
            </div>
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="container py-5 mx-auto">
                    <div>
                        This box shows your current monthly incoming budget info
                    </div>
                    <DataTable 
                        :columns="columnsIncoming" 
                        :data="dataMonthlyDetailsIncoming" 
                        :show-edit-button="true" 
                        :show-search-input="true"
                        :processing="processing"
                    />
                </div>
                <div class="container py-5 mx-auto">
                    <div>
                        This box shows your current monthly outgoing budget info
                    </div>
                    <DataTable
                        :columns="columnsOutgoing" 
                        :data="dataMonthlyDetailsOutgoing" 
                        :show-edit-button="true" 
                        :show-search-input="true"
                        :processing="processing"
                    />
                </div>
                <div class="container py-5 mx-auto">
                    <div>
                        This box shows your current monthly outgoing bills due this week
                    </div>
                    <DataTable
                        :columns="columnsOutgoing" 
                        :data="dataDataBillsDueThisWeek" 
                        :show-edit-button="false" 
                        :show-search-input="true"
                        :processing="processing"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
<style lang="css" scoped>
    .custom-select {
        --vs-border-radius: 8px;
        /* --vs-text-color: #334155;
        --vs-placeholder-color: #94a3b8;
        --vs-background-color: #000000; */
    }
</style>

