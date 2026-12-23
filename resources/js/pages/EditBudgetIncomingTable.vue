<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import axios from 'axios';
import { onMounted, ref, h, render, defineProps } from 'vue';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { typeOfIncomeObject, frequencyOfObject } from '@/lib/utils';
import { BxPlus, MdRoundDeleteForever } from '@kalimahapps/vue-icons';

const props = defineProps<{
    budgetDate: string;
    budgetName?: string;
    processing?: boolean;
    errors: Record<string, string>;
    currentYear: number;
    fiveYearsFromCurrentYear: number;
}>();

console.log('props', props);

function addRowIncoming() {
    const wrapper = document.createElement('div');
    wrapper.setAttribute(
        'class',
        'border border-white rounded-md p-4 m-[10px] flex flex-col gap-4',
    );
    wrapper.setAttribute('id', 'income-container');

    const deleteIcon = h(
        MdRoundDeleteForever,
        {
            style: 'float:right',
            class: 'flex items-center gap-2 cursor-pointer',
            onClick: deleteRowIncoming,
        },
    );
    const deleteIconRow = document.createElement('div');
    deleteIconRow.setAttribute('class', 'flex items-center gap-2 cursor-pointer');
    render(deleteIcon, deleteIconRow);

    const rowName = document.createElement('div');
    rowName.setAttribute('class', 'flex items-center gap-3');
    const labelMount = document.createElement('div');
    labelMount.setAttribute('class', 'w-18');
    const nameLabel = h(Label, { for: 'NameofIncome' }, () => 'Name:');
    render(nameLabel, labelMount);
    const nameMount = document.createElement('div');
    nameMount.setAttribute('class', 'flex-1 min-w-0 h-9 text-sm');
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
    wrapper.appendChild(rowName);

    const typeRow = document.createElement('div');
    typeRow.setAttribute('class', 'flex items-center gap-3');
    const typeLabelMount = document.createElement('div');
    typeLabelMount.setAttribute('class', 'w-18');
    const typeLabel = h(Label, { for: 'TypeofIncome' }, () => 'Type:');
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
                    { id: 'TypeofIncome', class: 'flex-1 min-w-0 h-9 text-sm' },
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
                                        ...typeOfIncomeObject.map((row) =>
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
    const freqLabel = h(Label, { for: 'FreqofIncome' }, () => 'Frequency:');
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
                    { id: 'FrequencyofIncome', class: 'flex-1 min-w-0 h-9 text-sm' },
                    { default: () => h(SelectValue, { placeholder: 'Select a Frequency' }) },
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
    freqRow.appendChild(freqLabelMount);
    freqRow.appendChild(freqMount);
    wrapper.appendChild(freqRow);

    const rowAmount = document.createElement('div');
    rowAmount.setAttribute('class', 'flex items-center gap-3');
    const amountLabelMount = document.createElement('div');
    amountLabelMount.setAttribute('class', 'w-18');
    const amountLabel = h(Label, { for: 'AmountofIncome', class: 'w-18' }, () => 'Amount:');
    render(amountLabel, amountLabelMount);
    const amountMount = document.createElement('div');
    amountMount.setAttribute('class', 'flex-1 min-w-0 h-9 text-sm');
    const amountRow = h(Input, {
        id: 'AmountofIncome',
        type: 'text',
        required: true,
        autocomplete: 'AmountofIncome',
        placeholder: 'Amount',
        class: 'flex-1 min-w-0 h-9 text-sm',
        name: 'AmountofIncome',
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

async function deleteRowIncoming(e: any) {
    if (!confirm('Are you sure you want to delete this entry?')) {
        return;
    }

    const wrapper = e.target.closest('.border') as HTMLElement | null;
    if (!wrapper) return;

    const rowId = wrapper.getAttribute('rowid');
    if (rowId) {
        LogFrontend('EditBudgetIncomingTable:deleteRowIncoming:callFunction', { path: '/api/deleteRow' }, 'frontend');
        try {
            const response = await axios.delete('/api/deleteRow', {
                params: {
                    rowToDelete: rowId,
                    tableName: 'incoming_data_table',
                },
            });
            LogFrontend('EditBudgetIncomingTable:deleteRowIncoming:response', { status: response.data.status }, 'frontend');
            if (response.data.status == 200 || response.status === 200) {
                wrapper.remove();
            }
        } catch (err: unknown) {
            LogFrontend('EditBudgetIncomingTable:deleteRowIncoming:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
        }
    } else {
        wrapper.remove();
    }
}

const loading = ref(true);
const editData = ref<any[]>([]);

onMounted(async () => {
    LogFrontend('EditBudgetIncomingTable:onMounted:callFunction', { path: '/api/getUserMonthlyDetailsIncoming' }, 'frontend');
    try {
        const { data } = await axios.get('/api/getUserMonthlyDetailsIncoming', {
            params: {
                date: props.budgetDate,
                name: props.budgetName,
            },
        });

        if (data.status === 200) {
            editData.value = data.incoming_data_table ?? [];
        }
    } catch (err: unknown) {
        LogFrontend('EditBudgetIncomingTable:onMounted:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div>
        <div class="grid auto-rows-min gap-4 md:grid-cols-1">
            <div class="mx-auto py-5 text-center">
                <div class="font-semibold text-lg">Edit Income</div>
                <br>
                <div>
                    Review and update the income entries for your selected budget.
                    Adjust names, categories, and amounts as needed to ensure your
                    monthly financial data remains accurate and up to date.
                </div>
                <br>
                <div style="text-align: center;">Name of the Budget is {{ props.budgetName }}</div>
                <div style="text-align: center;">Selected date is {{ props.budgetDate }}</div>
            </div>
        </div>
        <div v-if="loading">
            Loading Incoming budget…
        </div>
        <template v-else>
            <div id="income-container" v-for="(value, key) in editData" :key="key" :rowID="value.id"
                class="border border-white rounded-md p-4 m-[10px] flex flex-col gap-4">
                <MdRoundDeleteForever @click="deleteRowIncoming" style="float:right"
                    class="flex items-center gap-2 cursor-pointer" />
                <div class="flex items-center gap-3">
                    <Label for="NameofIncome" class="w-18">Name:</Label>
                    <Input id="NameofIncome" type="text" required autocomplete="NameofIncome" name="NameofIncome"
                        placeholder="Name" class="flex-1 min-w-0 h-9 text-sm" v-model="value.nameofIncome" />
                </div>
                <InputError :message="errors?.NameofIncome" />
                <div class="flex items-center gap-3">
                    <Label for="TypeofIncome" class="w-18">Type:</Label>
                    <Select v-model="value.typeofIncome">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="TypeofIncome">
                            <SelectValue placeholder="Select a type" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Type</SelectLabel>
                                <SelectItem v-for="row in typeOfIncomeObject" :key="row" :value="row">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.TypeofIncome" />
                <div class="flex items-center gap-3">
                    <Label for="FrequencyofIncome" class="w-18">Frequency:</Label>
                    <Select v-model="value.frequencyofIncome">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="FrequencyofIncome">
                            <SelectValue placeholder="Select a frequency" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Frequency</SelectLabel>
                                <SelectItem v-for="row in frequencyOfObject" :key="row" :value="row">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.FrequencyofIncome" />
                <div class="flex items-center gap-3">
                    <Label for="AmountofIncome" class="w-18">Amount:</Label>
                    <Input id="AmountofIncome" type="text" required autocomplete="AmountofIncome" name="AmountofIncome"
                        placeholder="Amount" class="flex-1 min-w-0 h-9 text-sm" v-model="value.amountofIncome" />
                </div>
                <InputError :message="errors.amountofIncome" />
                <Input id="rowToUpdate" name="rowToUpdate" type="text" hidden v-model="value.id" />
            </div>
        </template>
        <div id="addRowIncoming" @click="addRowIncoming" class="flex items-center gap-2 text-green-600 cursor-pointer"
            data-test="delete-row-button">
            <BxPlus /> Add New Entry
        </div>
    </div>
</template>