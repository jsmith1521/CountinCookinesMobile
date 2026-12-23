<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import BudgetOutgoingTable from '@/pages/BudgetOutgoingTable.vue';
import { type BreadcrumbItem } from '@/types';
import axios from 'axios';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { LoaderCircle } from 'lucide-vue-next';
import { render, h, onMounted, ref } from 'vue';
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
import { typeOfOutgoingObject, frequencyOfObject } from '@/lib/utils';
import { MdRoundDeleteForever } from '@kalimahapps/vue-icons';
import DatePicker from '@/components/DatePicker.vue';

const router = useRouter();

const currentYear = new Date(
    new Date().setFullYear(new Date().getFullYear()),
).getFullYear();
const fiveYearsFromCurrentYear = new Date(
    new Date().setFullYear(new Date().getFullYear() + 5),
).getFullYear();

function parseLocalStorageJson<T>(key: string, fallback: T): T {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    try {
        return JSON.parse(raw) as T;
    } catch {
        return raw as unknown as T;
    }
}

const storedUserBudgetData = parseLocalStorageJson<{ budgetDate?: string }>(
    'userBudgetData',
    {},
);
const budgetDate = storedUserBudgetData.budgetDate ?? '';
const NameofBudget = localStorage.getItem('NameofBudget') ?? '';
const dataMonthlyDetailsOutgoing = parseLocalStorageJson<any[]>(
    'dataMonthlyDetailsOutgoing',
    [],
);

const saving = ref(false);
const formErrors = ref<Record<string, string>>({});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'newbudget',
        href: '/newbudgetoutgoing',
    },
];

function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).logFrontend === 'function') {
        (window as any).logFrontend(event, payload, source);
    }
}

async function saveOutgoingInfo(post: any) {
    saving.value = true;
    formErrors.value = {};

    const data: { key: string; value: any }[] = [];
    const row = post.target;
    data.push({
        key: 'budgetMonthYear',
        value: budgetDate,
    });
    data.push({
        key: 'NameofBudget',
        value: NameofBudget,
    });

    for (let x = 0; x < row.length; x++) {
        if (row[x].nodeName == 'INPUT' || row[x].nodeName == 'BUTTON') {
            if (row[x].id == 'TypeofOutgoing' || row[x].id == 'FrequencyofOutgoing') {
                data.push({
                    key: row[x].id,
                    value: row[x].innerText,
                });
            } else if (row[x].id == 'DueDate' || row[x].id == 'DatePaid') {
                const date = new Date(row[x].innerText);
                const formatted =
                    date.getFullYear() +
                    '-' +
                    String(date.getMonth() + 1).padStart(2, '0') +
                    '-' +
                    String(date.getDate()).padStart(2, '0');
                data.push({
                    key: row[x].id,
                    value: formatted,
                });
            } else {
                if (row[x].id) {
                    data.push({
                        key: row[x].id,
                        value: row[x].value,
                    });
                }
            }
        }
    }

    safeLogFrontend('NewBudgetOutgoing:saveOutgoingInfo:callFunction', { path: '/api/saveOutgoingInfo' }, 'frontend');
    try {
        const response = await axios.post('/api/saveOutgoingInfo', data);
        if (response.data.status == 200 || response.status === 200) {
            localStorage.removeItem('userBudgetData');
            localStorage.removeItem('NameofBudget');
            localStorage.removeItem('dataMonthlyDetailsOutgoing');
            await router.push('/dashboard');
        }
    } catch (err: unknown) {
        if (axios.isAxiosError(err) && err.response?.data?.errors) {
            formErrors.value = err.response.data.errors;
        }
        safeLogFrontend('NewBudgetOutgoing:saveOutgoingInfo:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
    } finally {
        saving.value = false;
    }
}

function addRowOutgoing() {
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
            onClick: deleteRowOutgoing,
        },
    );
    const deleteIconRow = document.createElement('div');
    deleteIconRow.setAttribute('class', 'flex items-center gap-3');
    render(deleteIcon, deleteIconRow);

    const rowName = document.createElement('div');
    rowName.setAttribute('class', 'flex items-center gap-3');
    const labelMount = document.createElement('div');
    labelMount.setAttribute('class', 'w-18');
    const nameLabel = h(Label, { for: 'NameofOutgoing' }, () => 'Name:');
    render(nameLabel, labelMount);
    const nameMount = document.createElement('div');
    nameMount.setAttribute('class', 'flex-1 min-w-0 h-9 text-sm');
    const nameRow = h(Input, {
        id: 'NameofOutgoing',
        type: 'text',
        required: true,
        autocomplete: 'NameofOutgoing',
        name: 'NameofOutgoing',
        placeholder: 'Name',
        class: 'flex-1 min-w-0 h-9 text-sm',
    });
    render(nameRow, nameMount);
    rowName.appendChild(labelMount);
    rowName.appendChild(nameMount);
    wrapper.appendChild(rowName);

    const typeRow = document.createElement('div');
    typeRow.setAttribute('class', 'flex items-center gap-3');
    const typeLabelMount = document.createElement('div');
    typeLabelMount.setAttribute('class', 'w-18');
    const typeLabel = h(Label, { for: 'TypeofOutgoing' }, () => 'Type:');
    render(typeLabel, typeLabelMount);
    const typeMount = document.createElement('div');
    typeMount.setAttribute('class', 'flex-1 min-w-0 h-9 text-sm');
    const typeSelect = h(
        Select,
        {},
        {
            default: () => [
                h(
                    SelectTrigger,
                    { id: 'TypeofOutgoing', class: 'flex-1 min-w-0 h-9 text-sm' },
                    { default: () => h(SelectValue, { placeholder: 'Select type' }) },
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
                                        h(SelectLabel, {}, 'Type'),
                                        ...typeOfOutgoingObject.map((row) =>
                                            h(SelectItem, { key: row, value: row }, () => row),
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
    typeRow.appendChild(typeLabelMount);
    typeRow.appendChild(typeMount);
    wrapper.appendChild(typeRow);

    const freqRow = document.createElement('div');
    freqRow.setAttribute('class', 'flex items-center gap-3');
    const freqLabelMount = document.createElement('div');
    freqLabelMount.setAttribute('class', 'w-18');
    const freqLabel = h(Label, { for: 'FreqofOutgoing' }, () => 'Frequency:');
    render(freqLabel, freqLabelMount);
    const freqMount = document.createElement('div');
    freqMount.setAttribute('class', 'flex-1 min-w-0 h-9 text-sm');
    const freqSelect = h(
        Select,
        {},
        {
            default: () => [
                h(
                    SelectTrigger,
                    { id: 'FrequencyofOutgoing', class: 'flex-1 min-w-0 h-9 text-sm' },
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
                                        h(SelectLabel, {}, 'Frequency of Outgoing'),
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
    freqRow.appendChild(freqLabelMount);
    freqRow.appendChild(freqMount);
    wrapper.appendChild(freqRow);

    const rowAmount = document.createElement('div');
    rowAmount.setAttribute('class', 'flex items-center gap-3');
    const amountLabelMount = document.createElement('div');
    amountLabelMount.setAttribute('class', 'w-18');
    const amountLabel = h(Label, { for: 'AmountofOutgoing', class: 'w-18' }, () => 'Amount:');
    render(amountLabel, amountLabelMount);
    const amountMount = document.createElement('div');
    amountMount.setAttribute('class', 'flex-1 min-w-0 h-9 text-sm');
    const amountRow = h(Input, {
        id: 'AmountofOutgoing',
        type: 'text',
        required: true,
        autocomplete: 'AmountofOutgoing',
        placeholder: 'Amount',
        class: 'flex-1 min-w-0 h-9 text-sm',
        name: 'AmountofOutgoing',
    });
    render(amountRow, amountMount);
    rowAmount.appendChild(amountLabelMount);
    rowAmount.appendChild(amountMount);

    const rowdueDate = document.createElement('div');
    rowdueDate.setAttribute('class', 'flex items-center gap-3');
    const dueDateLabelMount = document.createElement('div');
    const dueDateLabel = h(Label, { for: 'DueDate', class: 'w-18' }, () => 'Due Date:');
    render(dueDateLabel, dueDateLabelMount);
    const dueDateMount = document.createElement('div');
    dueDateMount.setAttribute('class', 'flex-1 min-w-0');
    const dueDatePicker = h(DatePicker, {
        id: 'DueDate',
        name: 'DueDate',
        width: 'w-full',
        required: true,
    });
    render(dueDatePicker, dueDateMount);
    rowdueDate.appendChild(dueDateLabelMount);
    rowdueDate.appendChild(dueDateMount);

    const rowdatePaid = document.createElement('div');
    rowdatePaid.setAttribute('class', 'flex items-center gap-3');
    const datePaidLabelMount = document.createElement('div');
    const datePaidLabel = h(Label, { for: 'DatePaid', class: 'w-18' }, () => 'Date Paid:');
    render(datePaidLabel, datePaidLabelMount);
    const datePaidMount = document.createElement('div');
    datePaidMount.setAttribute('class', 'flex-1 min-w-0');
    const datePaidPicker = h(DatePicker, {
        id: 'DatePaid',
        name: 'DatePaid',
        width: 'w-full',
        required: true,
    });
    render(datePaidPicker, datePaidMount);
    rowdatePaid.appendChild(datePaidLabelMount);
    rowdatePaid.appendChild(datePaidMount);

    wrapper.appendChild(deleteIconRow);
    wrapper.appendChild(rowName);
    wrapper.appendChild(typeRow);
    wrapper.appendChild(freqRow);
    wrapper.appendChild(rowAmount);
    wrapper.appendChild(rowdueDate);
    wrapper.appendChild(rowdatePaid);

    const addButton = document.querySelector('div[id="addRowOutgoing"]');
    if (!addButton) return;

    addButton.parentNode?.insertBefore(wrapper, addButton);
}

function deleteRowOutgoing(e: any) {
    const wrapper = e.target.closest('.border');
    if (wrapper) {
        wrapper.remove();
    }
}

onMounted(() => {
    document.title = 'New Budget Outgoing | Countin Cookies';
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4" style="margin: 20px;">
            <form @submit.prevent="saveOutgoingInfo" class="flex flex-col gap-6">
                <BudgetOutgoingTable :processing="saving" :errors="formErrors" :currentYear="currentYear"
                    :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear" :budgetDate="budgetDate"
                    :NameofBudget="NameofBudget" :addRowOutgoing="addRowOutgoing" :deleteRowOutgoing="deleteRowOutgoing"
                    :copyData="dataMonthlyDetailsOutgoing" />
                <Button type="submit" class="mt-2 w-full cursor-pointer" tabindex="7" :disabled="saving"
                    data-test="save-continue-button">
                    <LoaderCircle v-if="saving" class="h-4 w-4 animate-spin" />
                    Save and Continue
                </Button>
            </form>
        </div>
    </AppLayout>
</template>