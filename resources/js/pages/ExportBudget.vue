<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import axios from 'axios';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

const router = useRouter();

/** Global Const */
const loading = ref(false);
const disableButton = ref(true);
const error = ref<string | null>(null);
const formErrors = ref<Record<string, string>>({});
const dataAvailableBudgetNames = ref<string[]>([]);
const dataAvailableBudgetDates = ref<string[]>([]);
const dataNames = ref<string[]>([]);
const dataDates = ref<string[]>([]);
const selectedBudgetName = ref('');
const selectedBudgetDates = ref<string[]>([]);
const fetchedData = ref<any[]>([]);
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Export Budget',
        href: '/exportBudget',
    },
];

function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).logFrontend === 'function') {
        (window as any).logFrontend(event, payload, source);
    }
}

async function fetchAvailableBudgetNamesAndDates() {
    loading.value = true;
    error.value = null;
    try {
        safeLogFrontend('ExportBudget:fetchAvailableBudgetNamesAndDates:callFunction', { path: '/api/getAvailableBudgetDates' }, 'frontend');
        const response = await axios.get('/api/getAvailableBudgetDates');
        fetchedData.value = response.data.data ?? [];
    } catch (err: unknown) {
        safeLogFrontend('ExportBudget:fetchAvailableBudgetNamesAndDates:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
        error.value = err instanceof Error ? err.message : String(err);
    } finally {
        safeLogFrontend('ExportBudget:fetchAvailableBudgetNamesAndDates:finally', { loading: false }, 'frontend');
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

async function createReport() {
    loading.value = true;
    disableButton.value = true;
    error.value = null;
    formErrors.value = {};

    const data = [
        {
            key: 'dataAvailableBudgetNames',
            value: selectedBudgetName.value,
        },
        {
            key: 'dataAvailableBudgetDates',
            value: selectedBudgetDates.value,
        },
    ];

    try {
        safeLogFrontend('ExportBudget:createReport:callFunction', { path: '/api/createExportBudgetCSV' }, 'frontend');
        const response = await axios.post('/api/createExportBudgetCSV', data);
        if (response.status === 200) {
            await router.push('/exportBudgetProcessing');
        } else {
            alert('There was an error exporting the budget. Please try again.');
        }
    } catch (err: unknown) {
        if (axios.isAxiosError(err) && err.response?.data?.errors) {
            formErrors.value = err.response.data.errors;
        }
        safeLogFrontend('ExportBudget:createReport:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
        error.value = err instanceof Error ? err.message : String(err);
        alert(error.value);
    } finally {
        safeLogFrontend('ExportBudget:createReport:finally', { loading: false }, 'frontend');
        loading.value = false;
        disableButton.value = selectedBudgetDates.value.length === 0;
    }
}

watch(selectedBudgetName, () => {
    dataAvailableBudgetDates.value = [];
    selectedBudgetDates.value = [];
    const budgetName = selectedBudgetName.value;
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
    dataDates.value = [...dataAvailableBudgetDates.value];
    const dataAvailableBudgetDatesDropdown = document.getElementById(
        'showDataAvailableBudgetDates',
    );
    if (!dataAvailableBudgetDatesDropdown) return;
    dataAvailableBudgetDatesDropdown.style.display = 'block';
});

watch(
    selectedBudgetDates,
    () => {
        disableButton.value = selectedBudgetDates.value.length === 0;
    },
    { deep: true },
);

/** functions loaded when the page loads */
onMounted(async () => {
    document.title = 'Export Budget | Countin Cookies';
    await fetchAvailableBudgetNamesAndDates();
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <form @submit.prevent="createReport" class="flex flex-col gap-6">
            <div style="height: 100px; width: auto; margin: 15px; padding-top: 15px;">
                <p style="padding-bottom: 15px;">Select a budget name and date to export the data to a CSV.</p>
                <Select v-model="selectedBudgetName" id="dataAvailableBudgetNames">
                    <SelectTrigger>
                        <SelectValue placeholder="Select a budget name" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectGroup>
                            <SelectLabel>Budget Names</SelectLabel>
                            <SelectItem v-for="row in dataNames" :key="row" :value="row">
                                {{ row }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>
                <InputError :message="formErrors.dataAvailableBudgetNames" />

                <div id="showDataAvailableBudgetDates" name="showDataAvailableBudgetDates"
                    style="display: none; margin-top: 15px; margin-bottom: 15px;">
                    <Select multiple v-model="selectedBudgetDates" id="dataAvailableBudgetDates">
                        <SelectTrigger>
                            <SelectValue placeholder="Select a budget date" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Budget Dates</SelectLabel>
                                <SelectItem v-for="row in dataDates" :key="row" :value="row">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                    <InputError :message="formErrors.dataAvailableBudgetDates" />
                </div>
                <Button type="submit" class="mt-2 w-full cursor-pointer" tabindex="7"
                    :disabled="disableButton || loading" data-test="update-button">
                    <LoaderCircle v-if="loading" class="h-4 w-4 animate-spin" />
                    Create Export
                </Button>
            </div>
        </form>
    </AppLayout>
</template>