<script setup lang="ts" generic="TData, TValue">
    import { ref, onMounted, computed, inject  } from 'vue';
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
    import { Button } from '@/components/ui/button'
    import { Input } from '@/components/ui/input'
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from "@/components/ui/select"

    /** Global Const */
    const loading = ref(false)
    const error = ref<string | null>(null)
    // processing mirrors loading state for template usage (e.g. disabling buttons/showing loaders)
    const processing = computed(() => loading.value)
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
  
    async function fetchDonutDataIncoming(date: string) {
        loading.value = true
        error.value = null
        try {
            const response = await axios.get('getUserInfoDonutIncoming', {
                params: {
                    date: date
                }
            })
            dataDonutIncoming.value = response.data.data ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        // console.log(dataDonutIncoming.value)
    }

    async function fetchDonutDataOutgoing(date: string) {
        loading.value = true
        error.value = null
        try {
            const response = await axios.get('getUserInfoDonutOutgoing', {
                params: {
                    date: date
                }
            })
            dataDonutOutgoing.value = response.data.data ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        // console.log(dataDonutOutgoing.value)
    }

    function getNewData(event: any) {
        fetchDonutDataIncoming(event.target.innerText);
        fetchDonutDataOutgoing(event.target.innerText);
        const dataAvailableBudgetDatesDropdown = document.getElementById("dataAvailableBudgetNamesTrigger")?.innerText ?? '';
        fetchDataMonthlyDetailsIncomingOutgoing(event.target.innerText, dataAvailableBudgetDatesDropdown);
        fetchDataBillsDueThisWeek(event.target.innerText, dataAvailableBudgetDatesDropdown);
    }

    function setDatesAvailable(event: any) {
        dataAvailableBudgetDates.value = [];
        for(let x = 0; x < fetchedData.value.length; x++){
            if(fetchedData.value[x]['name'] === event.target.innerText){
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
        fetchBarDataIncomingOutgoing(event.target.innerText);
        fetchLineDataIncomingOutgoing(event.target.innerText);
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
            const response = await axios.get('getUserMonthlyDetailsDonutIncoming', {
                params: {
                    date: date,
                    name: name,
                }
            })
            dataMonthlyDetailsIncoming.value = response.data.incoming_data_table ?? []
            dataMonthlyDetailsOutgoing.value = response.data.outgoing_data_table ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        console.log(dataMonthlyDetailsIncoming.value)
        console.log(dataMonthlyDetailsOutgoing.value)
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
        console.log(dataDataBillsDueThisWeek.value)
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
                <Select id="dataAvailableBudgetNames" name="dataAvailableBudgetNames">
                    <SelectTrigger id="dataAvailableBudgetNamesTrigger" name="dataAvailableBudgetNamesTrigger">
                        <SelectValue placeholder="Select a budget name" />
                    </SelectTrigger>
                    <SelectContent @click="setDatesAvailable">
                        <SelectGroup>
                            <SelectLabel>Select a budget name</SelectLabel>
                            <SelectItem
                                v-for="(value, key) in dataNames"
                                :key="key"
                                :value="value"
                            >{{ value }}</SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>
                <div id="showDataAvailableBudgetDates" name="showDataAvailableBudgetDates" style="display: none;">
                    <Select id="dataAvailableBudgetDates" name="dataAvailableBudgetDates">
                        <SelectTrigger>
                            <SelectValue placeholder="Select a budget date" />
                        </SelectTrigger>
                        <SelectContent @click="getNewData">
                            <SelectGroup>
                                <SelectLabel>Select a budget date</SelectLabel>
                                <SelectItem
                                    v-for="(value, key) in dataDates"
                                    :key="key"
                                    :value="value"
                                >{{ value }}</SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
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
                    This box shows your budget over a length of time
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
                    This box shows your total income and outgoing over a few years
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
<style>
html {
  font-family: sans-serif;
  font-size: 14px;
}

table {
  border: 1px solid lightgray;
}

tbody {
  border-bottom: 1px solid lightgray;
}

th {
  border-bottom: 1px solid lightgray;
  border-right: 1px solid lightgray;
  padding: 2px 4px;
}

tfoot {
  color: gray;
}

tfoot th {
  font-weight: normal;
}
</style>

