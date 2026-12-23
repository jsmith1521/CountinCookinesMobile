<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import BudgetIncomingTable from '@/pages/BudgetIncomingTable.vue';
import { type BreadcrumbItem } from '@/types';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import '@vuepic/vue-datepicker/dist/main.css';
import axios from 'axios';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, ref, render, h } from 'vue';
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
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle
} from '@/components/ui/card'
import { typeOfIncomeObject, frequencyOfObject } from '@/lib/utils';
import { MdRoundDeleteForever } from '@kalimahapps/vue-icons';
import {
    clearIncomingBudgetDraft,
    getIncomingBudgetDraft,
    type IncomingBudgetDraft,
} from '@/lib/budgetDraft';
import BudgetDraftAlert from '@/components/BudgetDraftAlert.vue';

const existingDraft = ref<IncomingBudgetDraft | null>(null);

const router = useRouter();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'newbudget',
        href: '/newbudgetincoming',
    },
];

const dataNames = ref<any[]>([]);
const dataMonthlyDetailsOutgoingRef = ref<any[]>([]);
const fetchedData = ref<any[]>([]);
const loading = ref(false);
const saving = ref(false);
const getBudgetDataToContinue = ref<boolean | null>(false);
const formErrors = ref<Record<string, any>>({});
const error = ref<string | null>(null);
const budgetName = ref<string | null>(null);
const budgetDate = ref<string | null>(null);
const dataAvailableBudgetNames = ref<any[]>([]);

function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).safeLogFrontend === 'function') {
        (window as any).logFrontend(event, payload, source);
    }
}

async function fetchAvailableBudgetNamesAndDates() {
    loading.value = true;
    error.value = null;
    try {
        safeLogFrontend('NewBudgetIncoming:fetchAvailableBudgetNamesAndDates:callFunction', { path: '/api/getAvailableBudgetDates' }, 'frontend');
        const response = await axios.get('/api/getAvailableBudgetDates');
        fetchedData.value = response.data.data ?? [];
    } catch (err: unknown) {
        safeLogFrontend('NewBudgetIncoming:fetchAvailableBudgetNamesAndDates:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
        error.value = err instanceof Error ? err.message : String(err);
    } finally {
        safeLogFrontend('NewBudgetIncoming:fetchAvailableBudgetNamesAndDates:finally', { loading: false }, 'frontend');
        loading.value = false;
    }

    dataAvailableBudgetNames.value = [];
    for (let x = 0; x < fetchedData.value.length; x++) {
        if (
            !dataAvailableBudgetNames.value.includes(
                fetchedData.value[x]['name'],
            )
        ) {
            dataAvailableBudgetNames.value.push(fetchedData.value[x]['name']);
        }
    }
    dataNames.value = [...dataAvailableBudgetNames.value];
}

async function saveIncomeInfo(post: any) {
    saving.value = true;
    formErrors.value = {};
    const data: { key: string; value: string }[] = [];
    let budgetDate = '';
    let NameofBudget = '';
    const row = post.target;

    for (let x = 0; x < row.length; x++) {
        if (row[x].nodeName == 'INPUT' || row[x].nodeName == 'BUTTON') {
            if (row[x].id == 'NameofBudget') {
                NameofBudget = row[x].value;
                data.push({
                    key: row[x].id,
                    value: row[x].value,
                });
            } else if (row[x].id == 'budgetDate') {
                const date = new Date(row[x].innerText);
                const formatted =
                    String(date.getMonth() + 1).padStart(2, '0') +
                    '/' +
                    date.getFullYear();
                data.push({
                    key: row[x].id,
                    value: formatted,
                });
                budgetDate = formatted;
            } else if (row[x].id == 'TypeofIncome' || row[x].id == 'FrequencyofIncome') {
                data.push({
                    key: row[x].id,
                    value: row[x].innerText,
                });
            } else {
                if (row[x].name != '') {
                    data.push({
                        key: row[x].name,
                        value: row[x].value,
                    });
                }
            }
        }
    }

    safeLogFrontend('NewBudgetIncoming:saveIncomeInfo:callFunction', { path: '/api/saveIncomeInfo' }, 'frontend');
    try {
        localStorage.setItem('countin_cookies_incoming_budget_draft', JSON.stringify({ data }));
        console.log('Budget saved successfully', localStorage.getItem('countin_cookies_incoming_budget_draft'));
        await router.push('/newbudgetoutgoing');
    } catch (err: any) {
        if (axios.isAxiosError(err) && err.response?.data?.errors) {
            formErrors.value = err.response.data.errors;
        }
        error.value = err instanceof Error ? err.message : String(err);
        safeLogFrontend('NewBudgetIncoming:saveIncomeInfo:Error', { error: error.value }, 'frontend');
    } finally {
        saving.value = false;
    }
}

function addRowIncoming() {
    const wrapper = document.createElement('div');
    wrapper.setAttribute(
        'class',
        'border border-white rounded-md p-4 m-[10px] flex flex-col gap-4',
    );

    const deleteIcon = h(
        MdRoundDeleteForever,
        {
            style: 'float:right',
            class: 'flex items-center gap-2 cursor-pointer',
            onClick: deleteRowIncoming,
        },
    );
    const deleteIconRow = document.createElement('div');
    deleteIconRow.setAttribute('class', 'flex items-center gap-3');
    render(deleteIcon, deleteIconRow);

    const rowName = document.createElement('div');
    rowName.setAttribute('class', 'flex items-center gap-3');

    const labelMount = document.createElement('div');
    const nameLabel = h(Label, { for: 'NameofIncome', class: 'w-[80px] shrink-0' }, () => 'Name:');
    render(nameLabel, labelMount);

    const nameMount = document.createElement('div');
    nameMount.setAttribute('class', 'flex-1 min-w-0');
    const nameRow = h(Input, {
        id: 'NameofIncome',
        type: 'text',
        required: true,
        autocomplete: 'NameofIncome',
        name: 'NameofIncome',
        placeholder: 'Name',
        class: 'flex-1 min-w-0 h-9 text-sm',
    });
    render(nameRow, nameMount);
    rowName.appendChild(labelMount);
    rowName.appendChild(nameMount);

    const typeRow = document.createElement('div');
    typeRow.setAttribute('class', 'flex items-center gap-3');

    const typeLabel = document.createElement('Label');
    typeLabel.setAttribute('for', 'TypeofIncome');
    typeLabel.setAttribute('class', 'w-[80px] shrink-0');
    typeLabel.textContent = 'Type:';

    const typeMount = document.createElement('div');
    typeMount.setAttribute('class', 'flex-1 min-w-0');

    const typeSelect = h(
        Select,
        {},
        {
            default: () => [
                h(
                    SelectTrigger,
                    { id: 'TypeofIncome', class: 'flex-1 min-w-0 h-9 text-sm' },
                    { default: () => h(SelectValue, { placeholder: 'Select a type' }) },
                ),
                h(
                    SelectContent,
                    {},
                    {
                        default: () =>
                            h(
                                SelectGroup,
                                {},
                                {
                                    default: () => [
                                        h(SelectLabel, {}, 'Type of Income'),
                                        ...typeOfIncomeObject.map((row) =>
                                            h(
                                                SelectItem,
                                                { key: row, value: row },
                                                { default: () => row },
                                            ),
                                        ),
                                    ],
                                },
                            ),
                    },
                ),
            ],
        },
    );

    render(typeSelect, typeMount);

    typeRow.appendChild(typeLabel);
    typeRow.appendChild(typeMount);
    wrapper.appendChild(typeRow);

    const freqRow = document.createElement('div');
    freqRow.setAttribute('class', 'flex items-center gap-3');

    const freqLabel = document.createElement('Label');
    freqLabel.setAttribute('for', 'FrequencyofIncome');
    freqLabel.setAttribute('class', 'w-[80px] shrink-0');
    freqLabel.textContent = 'Frequency:';

    const freqMount = document.createElement('div');
    freqMount.setAttribute('class', 'flex-1 min-w-0');

    const freqSelect = h(
        Select,
        {},
        {
            default: () => [
                h(
                    SelectTrigger,
                    { id: 'FrequencyofIncome', class: 'flex-1 min-w-0 h-9 text-sm' },
                    { default: () => h(SelectValue, { placeholder: 'Select a frequency' }) },
                ),
                h(
                    SelectContent,
                    {},
                    {
                        default: () =>
                            h(
                                SelectGroup,
                                {},
                                {
                                    default: () => [
                                        h(SelectLabel, {}, 'Frequency of Income'),
                                        ...frequencyOfObject.map((row) =>
                                            h(
                                                SelectItem,
                                                { key: row, value: row },
                                                { default: () => row },
                                            ),
                                        ),
                                    ],
                                },
                            ),
                    },
                ),
            ],
        },
    );

    render(freqSelect, freqMount);

    freqRow.appendChild(freqLabel);
    freqRow.appendChild(freqMount);
    wrapper.appendChild(freqRow);

    const rowAmount = document.createElement('div');
    rowAmount.setAttribute('class', 'flex items-center gap-3');
    const amountLabelMount = document.createElement('div');
    const amountLabel = h(Label, { for: 'AmountofIncome', class: 'w-[80px] shrink-0' }, () => 'Amount:');
    render(amountLabel, amountLabelMount);
    const amountMount = document.createElement('div');
    amountMount.setAttribute('class', 'flex-1 min-w-0');
    const amountRow = h(Input, {
        id: 'AmountofIncome',
        type: 'text',
        required: true,
        autocomplete: 'AmountofIncome',
        name: 'AmountofIncome',
        placeholder: 'Amount',
        class: 'flex-1 min-w-0 h-9 text-sm',
    });
    render(amountRow, amountMount);
    rowAmount.appendChild(amountLabelMount);
    rowAmount.appendChild(amountMount);

    wrapper.appendChild(deleteIconRow);
    wrapper.appendChild(rowName);
    wrapper.appendChild(typeRow);
    wrapper.appendChild(freqRow);
    wrapper.appendChild(rowAmount);

    const addButton = document.querySelector('div[id="addRowIncoming"]');
    if (!addButton) return;

    addButton.parentNode?.insertBefore(wrapper, addButton);
}

function deleteRowIncoming(e: any) {
    const wrapper = e.target.closest('.border');
    if (wrapper) {
        wrapper.remove();
    }
}

function receiveEmit(dataMonthlyDetailsOutgoing: any) {
    dataMonthlyDetailsOutgoingRef.value = dataMonthlyDetailsOutgoing;
}

function continueDraft() {
    if (!existingDraft.value) return;
    getBudgetDataToContinue.value = true;
    existingDraft.value = null;
}

function goToOutgoingBudget() {
    router.push({ name: 'NewBudgetOutgoing' });
}

function startFresh() {
    clearIncomingBudgetDraft();
    existingDraft.value = null;
}

onMounted(async () => {
    existingDraft.value = getIncomingBudgetDraft();
    if (existingDraft.value) {
        budgetName.value = existingDraft.value.data.find((item: any) => item.key === 'NameofBudget')?.value ?? '';
        budgetDate.value = existingDraft.value.data.find((item: any) => item.key === 'budgetDate')?.value ?? '';
    }
    document.title = 'New Budget Incoming | Countin Cookies';
    await fetchAvailableBudgetNamesAndDates();
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mr-2">
            <BudgetDraftAlert 
                v-if="existingDraft" 
                :existingDraft="existingDraft"
                @continueDraft="continueDraft" 
                @goToOutgoingBudget="goToOutgoingBudget"
                @startFresh="startFresh" 
              />
            <form v-else @submit.prevent="saveIncomeInfo" class="flex flex-col gap-6">
                <BudgetIncomingTable 
                    :errors="formErrors" 
                    :processing="saving" 
                    :addRowIncoming="addRowIncoming"
                    :deleteRowIncoming="deleteRowIncoming" 
                    :loading="loading" 
                    :error="error"
                    :budgetName="budgetName"
                    :budgetDate="budgetDate"
                    :getBudgetDataToContinue="getBudgetDataToContinue"
                    @dataMonthlyDetailsOutgoing="receiveEmit" />
                <Button 
                    type="submit" 
                    class="mt-2 w-full cursor-pointer" 
                    tabindex="7" 
                    :disabled="saving"
                    data-test="save-continue-button"
                >
                    <LoaderCircle v-if="saving" class="h-4 w-4 animate-spin" />
                    Save and Continue
                </Button>
            </form>
        </div>
    </AppLayout>
</template>