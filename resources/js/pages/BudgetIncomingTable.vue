<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Alert, AlertDescription } from '@/components/ui/alert';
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
import { type User } from '@/types/user';
import { BxPlus, MdRoundDeleteForever } from '@kalimahapps/vue-icons';
import DatePicker from '@/components/DatePicker.vue';
import axios from 'axios';
import 'jsuites/dist/jsuites.css';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, ref, watch } from 'vue';
import { getIncomingBudgetDraft } from '@/lib/budgetDraft';

const props = defineProps<{
    processing: boolean | null;
    errors: Record<string, string>;
    loading: boolean;
    error: string | null;
    getBudgetDataToContinue: boolean | null;
    budgetName: string | null;
    budgetDate: string | null;
    addRowIncoming: (table: Element | null) => void;
    deleteRowIncoming: (e: Event) => void;
}>();

const emit = defineEmits<{
    dataMonthlyDetailsOutgoing: [value: any[]];
    'update:loading': [value: boolean];
    'update:error': [value: string | null];
}>();

const showAlert = ref<boolean>(false);
const disableButton = ref(true);
const draftBudgetDate = ref('');
const dataAvailableBudgetNames = ref<string[]>([]);
const dataAvailableBudgetDates = ref<string[]>([]);
const selectedBudgetDateToCopy = ref('');
const selectedBudgetNameToCopy = ref('');
const dataNames = ref<string[]>([]);
const dataDates = ref<string[]>([]);
const fetchedData = ref<any[]>([]);
const selected = ref<string>('');
const isLoading = ref(false);
const errorMessage = ref<string | null>(null);
const DRAFT_KEY = 'countin_cookies_incoming_budget_draft';
const dataMonthlyDetailsIncoming = ref<any[]>([]);
const dataMonthlyDetailsOutgoing = ref<any[]>([]);
const user = ref<Partial<User>>({});

function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).logFrontend === 'function') {
        (window as any).logFrontend(event, payload, source);
    }
}

async function fetchCurrentUser() {
    try {
        const response = await axios.get('/api/user');
        user.value = response.data?.user ?? response.data ?? {};
    } catch (err: unknown) {
        safeLogFrontend('BudgetIncomingTable:fetchCurrentUser:error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
    }
}

async function fetchAvailableBudgetNamesAndDates() {
    emit('update:loading', true);
    emit('update:error', null);
    try {
        safeLogFrontend('BudgetIncomingTable:fetchAvailableBudgetNamesAndDates:callFunction', { path: '/api/getAvailableBudgetDates' }, 'frontend');
        const response = await axios.get('/api/getAvailableBudgetDates');
        fetchedData.value = response.data.data ?? [];
    } catch (err: unknown) {
        const msg = err instanceof Error ? err.message : String(err);
        safeLogFrontend('BudgetIncomingTable:fetchAvailableBudgetNamesAndDates:error', { error: msg }, 'frontend');
        emit('update:error', msg);
    } finally {
        safeLogFrontend('BudgetIncomingTable:fetchAvailableBudgetNamesAndDates:finally', { loading: false }, 'frontend');
        emit('update:loading', false);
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

    disableButton.value = true;
    selectedBudgetDateToCopy.value = '';
    dataDates.value = [...dataAvailableBudgetDates.value];
    if (typeof (window as any).sortBudgetMonths === 'function') {
        dataDates.value = (window as any).sortBudgetMonths(dataDates.value);
    }

    const dataAvailableBudgetDatesDropdown = document.getElementById(
        'showDataAvailableBudgetDates',
    );
    if (dataAvailableBudgetDatesDropdown) {
        dataAvailableBudgetDatesDropdown.style.display = 'block';
    }
}

watch(selectedBudgetNameToCopy, (newName) => {
    if (newName) {
        setDatesAvailable(newName);
    }
});

watch(selectedBudgetDateToCopy, (newDate) => {
    disableButton.value = !newDate;
});

async function getBudgetDataToCopy() {
    isLoading.value = true;
    errorMessage.value = null;
    try {
        safeLogFrontend('BudgetIncomingTable:getBudgetDataToCopy:callFunction', { path: '/api/getUserMonthlyDetailsIncoming' }, 'frontend');
        const dataAvailableBudgetNameSelected = selectedBudgetNameToCopy.value;
        const dataAvailableBudgetDateSelected = selectedBudgetDateToCopy.value;

        const response1 = await axios.get('/api/getUserMonthlyDetailsIncoming', {
            params: {
                date: dataAvailableBudgetDateSelected,
                name: dataAvailableBudgetNameSelected,
            },
        });
        dataMonthlyDetailsIncoming.value =
            response1.data.incoming_data_table ?? [];

        const budgetNameElement = document.getElementById('NameofBudget') as HTMLInputElement | null;
        if (budgetNameElement && dataMonthlyDetailsIncoming.value[0]?.name) {
            budgetNameElement.value = dataMonthlyDetailsIncoming.value[0].name;
            selected.value = dataMonthlyDetailsIncoming.value[0].name;
        }

        const MonthPickerElement = document.getElementById('MonthPicker') as HTMLInputElement | null;
        if (MonthPickerElement) {
            MonthPickerElement.value = '';
        }

        safeLogFrontend('BudgetIncomingTable:getBudgetDataToCopy:callFunction', { path: '/api/getUserMonthlyDetailsOutgoing' }, 'frontend');
        const response2 = await axios.get('/api/getUserMonthlyDetailsOutgoing', {
            params: {
                date: dataAvailableBudgetDateSelected,
                name: dataAvailableBudgetNameSelected,
            },
        });
        dataMonthlyDetailsOutgoing.value =
            response2.data.outgoing_data_table ?? [];
        emit('dataMonthlyDetailsOutgoing', dataMonthlyDetailsOutgoing.value);

        showAlert.value = true;
        setTimeout(() => {
            showAlert.value = false;
        }, 5000);
    } catch (err: unknown) {
        const msg = err instanceof Error ? err.message : String(err);
        safeLogFrontend('BudgetIncomingTable:getBudgetDataToCopy:error', { error: msg }, 'frontend');
        errorMessage.value = msg;
    } finally {
        safeLogFrontend('BudgetIncomingTable:getBudgetDataToCopy:finally', { loading: false }, 'frontend');
        isLoading.value = false;
    }
}

type DraftEntry = { key: string; value: any };

function mapDraftEntriesToIncomingRows(entries: DraftEntry[]) {
    const rows: Array<{
        nameofIncome: string;
        typeofIncome: string;
        frequencyofIncome: string;
        amountofIncome: string;
    }> = [];

    const names = entries.filter((e) => e.key === 'NameofIncome').map((e) => String(e.value ?? ''));
    const types = entries.filter((e) => e.key === 'TypeofIncome').map((e) => String(e.value ?? ''));
    const freqs = entries.filter((e) => e.key === 'FrequencyofIncome').map((e) => String(e.value ?? ''));
    const amounts = entries.filter((e) => e.key === 'AmountofIncome').map((e) => String(e.value ?? ''));

    const rowCount = Math.max(names.length, types.length, freqs.length, amounts.length);

    for (let i = 0; i < rowCount; i++) {
        rows.push({
            nameofIncome: names[i] ?? '',
            typeofIncome: types[i] ?? '',
            frequencyofIncome: freqs[i] ?? '',
            amountofIncome: amounts[i] ?? '',
        });
    }

    return rows;
}

async function loadBudgetDataToContinue() {
    isLoading.value = true;
    errorMessage.value = null;
    try {
        safeLogFrontend(
            'BudgetIncomingTable:loadBudgetDataToContinue:callFunction',
            { source: 'localStorage_draft' },
            'frontend',
        );

        const draft = getIncomingBudgetDraft();
        const entries: DraftEntry[] = Array.isArray(draft?.data)
            ? draft.data
            : Array.isArray(draft)
                ? draft
                : [];

        if (entries.length === 0) {
            dataMonthlyDetailsIncoming.value = [];
            return;
        }

        const budgetNameValue =
            entries.find((item) => item.key === 'NameofBudget')?.value ?? '';
        const budgetDateValue =
            entries.find((item) => item.key === 'budgetDate')?.value ?? '';

        // Populate budget name input & v-model
        if (budgetNameValue) {
            selected.value = String(budgetNameValue);
            const budgetNameElement = document.getElementById(
                'NameofBudget',
            ) as HTMLInputElement | null;
            if (budgetNameElement) {
                budgetNameElement.value = String(budgetNameValue);
            }
        }

        // Populate budget date / MonthPicker input
        if (budgetDateValue) {
            // const monthPickerElement = (document.getElementById('MonthPicker') ??
            //     document.getElementById('budgetDate')) as HTMLInputElement | null;
            // if (monthPickerElement) {
            //     console.log('monthPickerElement:', monthPickerElement);
            //     monthPickerElement.innerText = budgetDateValue;
            // }
            draftBudgetDate.value = String(budgetDateValue);
        }

        // Normalize draft entries into the same row shape as getBudgetDataToCopy()
        dataMonthlyDetailsIncoming.value = mapDraftEntriesToIncomingRows(entries);
    } catch (err: unknown) {
        const msg = err instanceof Error ? err.message : String(err);
        safeLogFrontend(
            'BudgetIncomingTable:loadBudgetDataToContinue:error',
            { error: msg },
            'frontend',
        );
        errorMessage.value = msg;
    } finally {
        safeLogFrontend(
            'BudgetIncomingTable:loadBudgetDataToContinue:finally',
            { loading: false },
            'frontend',
        );
        isLoading.value = false;
    }
}

onMounted(async () => {
    if (props.getBudgetDataToContinue) {
        await loadBudgetDataToContinue();
    }
    await Promise.all([
        fetchCurrentUser(),
        fetchAvailableBudgetNamesAndDates(),
    ]);
});
</script>

<template>
    <div>
        <div class="grid auto-rows-min gap-4 md:grid-cols-1">
            <div class="mx-auto py-5 text-center">
                <div class="font-semibold text-lg">Income</div>
                <br>
                <div>
                    Add and manage all income entries for your selected budget.
                    Enter a name, choose a category, and specify the amount.
                    You can create as many income entries as needed to accurately
                    reflect your monthly financial activity.
                </div>
            </div>
            <div class="mx-auto py-5 text-center" v-if="user.is_premium_user == true">
                <div class="font-semibold text-lg">Copy an Existing Budget</div>
                <br>
                <div>
                    Quickly duplicate a previous budget's income and expense structure.
                    Select a budget name and date to copy, then apply it to your current
                    budgeting period. This feature saves time and keeps your financial
                    setup consistent month-to-month.
                </div>
            </div>
            <div class="mx-auto py-5" v-if="user.is_premium_user == true">
                <div class="pb-4">
                    <Select v-model="selectedBudgetNameToCopy">
                        <SelectTrigger id="dataAvailableBudgetNamesCopy" class="w-[220px]">
                            <SelectValue placeholder="Select a budget name" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Budget Names</SelectLabel>
                                <SelectItem v-for="(row) in dataNames" :key="row" :value="row" class="w-[202px]">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <div id="showDataAvailableBudgetDates" name="showDataAvailableBudgetDates" class="pb-4 hidden">
                    <Select v-model="selectedBudgetDateToCopy">
                        <SelectTrigger id="dataAvailableBudgetDates" class="w-[220px]">
                            <SelectValue placeholder="Select a budget date" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Select a budget date</SelectLabel>
                                <SelectItem v-for="(row) in dataDates" :key="row" :value="row" class="w-[202px]">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <Button type="button" class="mt-2 w-full cursor-pointer" tabindex="7" :disabled="disableButton || isLoading"
                    data-test="copy-budget-button" @click="getBudgetDataToCopy">
                    <LoaderCircle v-if="processing || isLoading" class="h-4 w-4 animate-spin" />
                    Copy Budget
                </Button>
            </div>
            <div class="w-1/2 pt-[15px] pb-[10px] mx-auto text-center" v-if="showAlert">
                <Alert style="color: green">
                    <AlertDescription style="color: green">
                        Your previous budget template is now loaded. Review and refine the entries before saving
                        your updated budget.
                    </AlertDescription>
                </Alert>
            </div>
        </div>
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="mx-auto py-5 text-center flex flex-col items-center">
                Create a New Budget
                <Input id="NameofBudget" type="text" autofocus :tabindex="1" autocomplete="NameofBudget" name="NameofBudget"
                    placeholder="Name of Budget" class="mt-2" v-model="selected"
                    :disabled="!user.is_premium_user && dataNames.length >= 1" />
                <InputError :message="errors.NameofBudget" />
            </div>
            <div class="mx-auto py-5 text-center flex flex-col items-center">
                Select an Existing Budget
                <Select v-model="selected">
                    <SelectTrigger id="existingBudgetNames" class="w-[220px]">
                        <SelectValue placeholder="Select a budget name" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectGroup>
                            <SelectLabel>Select a budget name</SelectLabel>
                            <SelectItem v-for="(row) in dataNames" :key="row" :value="row" class="w-[202px]">
                                {{ row }}
                            </SelectItem>
                        </SelectGroup>
                    </SelectContent>
                </Select>
            </div>
            <div class="mx-auto py-5 text-center flex flex-col items-center">
                Selected a Budget Date
                <DatePicker id="budgetDate" v-model="draftBudgetDate" required width="w-[195px]" name="budgetDate" />
                <InputError :message="errors.budgetDate" />
            </div>
        </div>
        <template v-if="dataMonthlyDetailsIncoming.length > 0">
            <div v-for="(value, key) in dataMonthlyDetailsIncoming" :key="key" id="income-container"
                class="border border-white rounded-md p-4 m-[10px] flex flex-col gap-4">
                <MdRoundDeleteForever @click="deleteRowIncoming" style="float:right"
                    class="flex items-center gap-2 cursor-pointer" />

                <div class="flex items-center gap-3">
                    <Label for="NameofIncome" class="w-18">Name:</Label>
                    <Input id="NameofIncoming" type="text" required autocomplete="NameofIncome" name="NameofIncome"
                        placeholder="Name" class="flex-1 min-w-0 h-9 text-sm" v-model="value.nameofIncome" />
                </div>
                <InputError :message="errors?.NameofIncome" />
                <div class="flex items-center gap-3">
                    <Label for="TypeofIncome" class="w-27 sm:w-18">Type:</Label>
                    <Select v-model="value.typeofIncome" class="w-64">
                        <SelectTrigger id="TypeofIncome">
                            <SelectValue placeholder="Select a type" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Type:</SelectLabel>
                                <div class="flex-1 min-w-0">
                                    <SelectItem v-for="row in typeOfIncomeObject" :key="row" :value="row">
                                        {{ row }}
                                    </SelectItem>
                                </div>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.TypeofIncome" />
                <div class="flex items-center gap-3">
                    <Label for="FrequencyofIncome" class="w-18">Frequency:</Label>
                    <Select v-model="value.frequencyofIncome" class="w-64">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="FrequencyofIncome">
                            <SelectValue placeholder="Select a frequency" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Frequency:</SelectLabel>
                                <div class="flex-1 min-w-0">
                                    <SelectItem v-for="row in frequencyOfObject" :key="row" :value="row">
                                        {{ row }}
                                    </SelectItem>
                                </div>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.FrequencyofIncome" />
                <div class="flex items-center gap-3">
                    <Label for="AmountofIncome" class="w-18">Amount:</Label>
                    <Input id="AmountofIncoming" type="text" required autocomplete="AmountofIncome" name="AmountofIncome"
                        placeholder="Amount" class="flex-1 min-w-0 h-9 text-sm" v-model="value.amountofIncome" />
                </div>
                <InputError :message="errors.AmountofIncome" />
            </div>
        </template>
        <template v-else>
            <div id="income-container" class="border border-white rounded-md p-4 m-[10px] flex flex-col gap-4">
                <MdRoundDeleteForever @click="deleteRowIncoming" style="float:right"
                    class="flex items-center gap-2 cursor-pointer" />

                <div class="flex items-center gap-3">
                    <Label for="NameofIncome" class="w-18">Name:</Label>
                    <Input id="NameofIncoming" type="text" required autocomplete="NameofIncome" name="NameofIncome"
                        placeholder="Name" class="flex-1 min-w-0 h-9 text-sm" />
                </div>
                <InputError :message="errors?.NameofIncome" />

                <div class="flex items-center gap-3">
                    <Label for="TypeofIncome" class="w-18 shrink-0">Type:</Label>
                    <Select class="w-64">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="TypeofIncome">
                            <SelectValue placeholder="Select a type" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Type</SelectLabel>
                                <div class="flex-1 min-w-0">
                                    <SelectItem v-for="row in typeOfIncomeObject" :key="row" :value="row">
                                        {{ row }}
                                    </SelectItem>
                                </div>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.TypeofIncome" />

                <div class="flex items-center gap-3">
                    <Label for="FrequencyofIncome" class="w-18">Frequency:</Label>
                    <Select class="w-64">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="FrequencyofIncome">
                            <SelectValue placeholder="Select a frequency" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Frequency:</SelectLabel>
                                <div class="flex-1 min-w-0">
                                    <SelectItem class="w-82" v-for="row in frequencyOfObject" :key="row" :value="row">
                                        {{ row }}
                                    </SelectItem>
                                </div>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.FrequencyofIncome" />

                <div class="flex items-center gap-3">
                    <Label for="AmountofIncome" class="w-18">Amount:</Label>
                    <Input id="AmountofIncoming" type="text" required autocomplete="AmountofIncome" name="AmountofIncome"
                        placeholder="Amount" class="flex-1 min-w-0 h-9 text-sm" />
                </div>
                <InputError :message="errors.AmountofIncome" />
            </div>
        </template>
        <div id="addRowIncoming" @click="addRowIncoming($event.currentTarget)"
            class="flex items-center gap-2 text-green-600 cursor-pointer" data-test="delete-row-button">
            <BxPlus /> Add New Entry
        </div>
    </div>
</template>