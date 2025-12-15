<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { type BreadcrumbItem } from '@/types';
    import { Form, Head } from '@inertiajs/vue3';
    import { LoaderCircle } from 'lucide-vue-next';
    import { Button } from '@/components/ui/button';
    import axios from "axios";
    import { newbudgetincoming } from '@/routes';
    import { ref, inject, onMounted } from 'vue';
    import '@vuepic/vue-datepicker/dist/main.css'
    import BudgetIncomingTable from '@/pages/BudgetIncomingTable.vue';
    import type { VueCookies } from 'vue-cookies/types/vue-cookies';

    const typeOfIncomeObject = ['Job', 'Child Support', 'Alimony', 'Business', 'Investments', 'Other']
    const frequencyofIncomeObject = ['Weekly', 'Bi-Weekly', 'Monthly', 'Yearly', 'One-Time', 'Other']
    const $cookies = inject<VueCookies>('$cookies'); 
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'newbudget',
            href: newbudgetincoming().url,
        },
    ];
    const dataNames = ref<any[]>([])
    const fetchedData = ref<any[]>([])
    const loading = ref(false)
    const error = ref<string | null>(null)
    const dataAvailableBudgetNames = ref<any[]>([])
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

    async function saveIncomeInfo(post: any){
        const data = [];
        let budgetDate = '';
        let NameofBudget = '';
        const row = post.target;
        for (let x = 0; x < row.length; x++){
            if (row[x].nodeName == "INPUT" || row[x].nodeName == "SELECT" ){
                if(row[x].name == 'MonthPicker'){
                    const dateControlarray = row[x].value.split("-");
                    budgetDate = dateControlarray[1] + '/' + dateControlarray[0];
                    data.push({
                        key: row[x].name,
                        value: budgetDate,
                    });
                    continue;
                }
                if(row[x].name == 'NameofBudget'){
                    NameofBudget = row[x].value;
                }
                data.push({
                    key: row[x].name,
                    value: row[x].value,
                });
            }
        }
        axios.post('saveIncomeInfo', data)
        .then((response: { data: any; }) => {
            if(response.data.status == 200){
                console.log(response);
                $cookies.set('userBudgetData', {budgetDate:budgetDate});
                $cookies.set('NameofBudget', NameofBudget);
                window.location.href = "/newbudgetoutgoing";
            }
        });
    }

    function addRowIncoming(table: Element | null) {
        const defaultOptionType = document.createElement("option");
        const defaultOptionFrequency = document.createElement("option");
        const newRow = table?.insertRow(-1); 
        newRow.setAttribute("class", 'border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted'); 

        const NameofIncome = document.createElement("Input");
        NameofIncome.setAttribute("id", "NameofIncome");
        NameofIncome.setAttribute("type", "text");
        NameofIncome.setAttribute("required", "");
        NameofIncome.setAttribute("autofocus", "");
        NameofIncome.setAttribute("tabindex", "1");
        NameofIncome.setAttribute("autocomplete", "NameofIncome");
        NameofIncome.setAttribute("name", "NameofIncome");
        NameofIncome.setAttribute("placeholder", "Name of Income");
        NameofIncome.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        const TypeofIncome = document.createElement("select");
        TypeofIncome.setAttribute("name", "TypeofIncome");
        TypeofIncome.setAttribute("id", "TypeofIncome");
        TypeofIncome.setAttribute("tabindex", "2");
        TypeofIncome.setAttribute("required", "");
        TypeofIncome.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]");
        defaultOptionType.value = "";
        defaultOptionType.text = "Select a Type";
        TypeofIncome.appendChild(defaultOptionType);
        for (let i = 0; i < typeOfIncomeObject.length; i++) {
            const option = document.createElement("option");
            option.value = typeOfIncomeObject[i];
            option.text = typeOfIncomeObject[i];
            TypeofIncome.appendChild(option);
        }

        
        const FrequencyofIncome = document.createElement("select");
        FrequencyofIncome.setAttribute("name", "FrequencyofIncome");
        FrequencyofIncome.setAttribute("id", "FrequencyofIncome");
        FrequencyofIncome.setAttribute("tabindex", "2");
        FrequencyofIncome.setAttribute("required", "");
        FrequencyofIncome.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]");
        defaultOptionFrequency.value = "";
        defaultOptionFrequency.text = "Select a Frequency";
        FrequencyofIncome.appendChild(defaultOptionFrequency);
        for (let i = 0; i < frequencyofIncomeObject.length; i++) {
            const option = document.createElement("option");
            option.value = frequencyofIncomeObject[i];
            option.text = frequencyofIncomeObject[i];
            FrequencyofIncome.appendChild(option);
        }

        const AmountofIncome = document.createElement("Input");
        AmountofIncome.setAttribute("id", "AmountofIncome");
        AmountofIncome.setAttribute("type", "text");
        AmountofIncome.setAttribute("required", "");
        AmountofIncome.setAttribute("autofocus", "");
        AmountofIncome.setAttribute("tabindex", "4");
        AmountofIncome.setAttribute("autocomplete", "AmountofIncome");
        AmountofIncome.setAttribute("name", "AmountofIncome");
        AmountofIncome.setAttribute("placeholder", "Amount");
        AmountofIncome.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        const deleteRowBox = document.createElement("Button");
        deleteRowBox.setAttribute("type", "text");
        deleteRowBox.setAttribute("data-slot", "button");
        deleteRowBox.setAttribute("data-test", "delete-row-button");
        deleteRowBox.setAttribute("tabindex", "4");
        deleteRowBox.setAttribute("data-test", "delete-row-button");
        deleteRowBox.setAttribute(":disabled", "processing");
        deleteRowBox.setAttribute("class", "mt-2 w-full inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg:not([class*='size-'])]:size-4 shrink-0 [&_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive bg-primary text-primary-foreground shadow-xs hover:bg-primary/90 h-9 px-4 py-2 has-[>svg]:px-3 mt-2 w-full");
        deleteRowBox.innerHTML = 'Delete Row';

        let currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(NameofIncome);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(TypeofIncome);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(FrequencyofIncome);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(AmountofIncome);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(deleteRowBox);
    }

    document.addEventListener('click', (e: Event) => {
        const target = e.target as HTMLElement | null;
        if (!target) return;

        // Find the nearest button ancestor of the clicked element
        const button = target.closest('button');
        if (!button) return;

        // Only handle buttons that are inside a table to match the original selector
        if (!button.closest('table')) return;

        // If this is a delete-row button (matches the original data-test), remove its row
        if (button.getAttribute('data-test') === 'delete-row-button') {
            const row = button.closest('tr');
            if (row) {
                row.remove();
            }
        } else if (button.getAttribute('data-test') === 'add-row-button') {
            const table = target.closest('table');
            addRow(table);
        }
    });

    /** functions loaded when the page loads */
    onMounted(async () => {
        fetchAvailableBudgetNamesAndDates();
    })
</script>

<template>
    <Head title="New Budget Incoming" />
    <AppLayout :breadcrumbs="breadcrumbs">
            <Form
                method="post"
                v-on:submit.prevent="saveIncomeInfo"
                v-slot="{ errors, processing }"
                class="flex flex-col gap-6"
            >
                <BudgetIncomingTable 
                    :typeOfObject="typeOfIncomeObject" 
                    :frequencyofObject="frequencyofIncomeObject" 
                    :errors="errors" 
                    :processing="processing"
                    :addRowIncoming="addRowIncoming"
                    :loading="loading"
                    :error="error"
                />
                <Button
                    type="submit"
                    class="mt-2 w-full"
                    tabindex="7"
                    :disabled="processing"
                    data-test="save-continue-button"
                >
                    <LoaderCircle
                        v-if="processing"
                        class="h-4 w-4 animate-spin"
                    />
                    Save and Continue
                </Button>
            </Form>
    </AppLayout>
</template>
