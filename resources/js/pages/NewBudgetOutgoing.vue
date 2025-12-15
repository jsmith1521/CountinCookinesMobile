<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { type BreadcrumbItem } from '@/types';
    import { Form, Head } from '@inertiajs/vue3';
    import { LoaderCircle } from 'lucide-vue-next';
    import { Button } from '@/components/ui/button';
    import axios from "axios";
    import { newbudgetoutgoing } from '@/routes';
    import BudgetOutgoingTable from '@/pages/BudgetOutgoingTable.vue';
    import { inject } from 'vue';
    import type { VueCookies } from 'vue-cookies/types/vue-cookies';

    const typeOfOutgoingObject = ['Rent', 'Utilities', 'Groceries', 'Transportation', 'Insurance', 'Healthcare', 'Debt Payments', 'Entertainment', 'Subscriptions', 'Education', 'Miscellaneous', 'Other'];
    const frequencyOfOutgoingObject = ['Weekly', 'Bi-Weekly', 'Monthly', 'Yearly', 'One-Time', 'Other'];
    const currentYear = new Date(new Date().setFullYear(new Date().getFullYear())).getFullYear();
    const fiveYearsFromCurrentYear = new Date(new Date().setFullYear(new Date().getFullYear() + 5)).getFullYear();
    const $cookies = inject<VueCookies>('$cookies'); 
    const budgetDate = $cookies.get('userBudgetData').budgetDate;
    const NameofBudget = $cookies.get('NameofBudget');
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'newbudget',
            href: newbudgetoutgoing().url,
        },
    ];

    function saveOutgoingInfo(post: any){
        const data = [];
        const row = post.target;
        data.push({
            key: 'budgetMonthYear',
            value: budgetDate,
        });
        data.push({
            key: 'NameofBudget',
            value: NameofBudget,
        });
        for (let x = 0; x < row.length; x++){
            if (row[x].nodeName == "INPUT" || row[x].nodeName == "SELECT" ){
                data.push({
                    key: row[x].name,
                    value: row[x].value,
                });
            }
        }
        axios.post('saveOutgoingInfo', data)
        .then((response: { data: any; }) => {
            if(response.data.status == 200){
                $cookies.remove('userBudgetData');
                $cookies.remove('NameofBudget');
                window.location.href = "/dashboard";
            }
        });
    }

        function addRowOutgoing(table: Element | null) {
        if (!table) return;
        const defaultOptionType = document.createElement("option");
        const defaultOptionFrequency = document.createElement("option");
        const newRow = table.insertRow(-1); 
        newRow.setAttribute("class", 'border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted'); 

        const Nameofoutgoing = document.createElement("Input");
        Nameofoutgoing.setAttribute("id", "NameofOutgoing");
        Nameofoutgoing.setAttribute("type", "text");
        Nameofoutgoing.setAttribute("required", "");
        Nameofoutgoing.setAttribute("autofocus", "");
        Nameofoutgoing.setAttribute("tabindex", "1");
        Nameofoutgoing.setAttribute("autocomplete", "NameofOutgoing");
        Nameofoutgoing.setAttribute("name", "NameofOutgoing");
        Nameofoutgoing.setAttribute("placeholder", "Name of outgoing");
        Nameofoutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        const TypeofOutgoing = document.createElement("select");
        TypeofOutgoing.setAttribute("name", "TypeofOutgoing");
        TypeofOutgoing.setAttribute("id", "TypeofOutgoing");
        TypeofOutgoing.setAttribute("tabindex", "2");
        TypeofOutgoing.setAttribute("required", "");
        TypeofOutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]");
        defaultOptionType.value = "";
        defaultOptionType.text = "Select a Type";
        TypeofOutgoing.appendChild(defaultOptionType);
        for (let i = 0; i < typeOfOutgoingObject.length; i++) {
            const option = document.createElement("option");
            option.value = typeOfOutgoingObject[i];
            option.text = typeOfOutgoingObject[i];
            TypeofOutgoing.appendChild(option);
        }
        
        const FrequencyofOutgoing = document.createElement("select");
        FrequencyofOutgoing.setAttribute("name", "FrequencyofOutgoing");
        FrequencyofOutgoing.setAttribute("id", "FrequencyofOutgoing");
        FrequencyofOutgoing.setAttribute("tabindex", "2");
        FrequencyofOutgoing.setAttribute("required", "");
        FrequencyofOutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]");
        defaultOptionFrequency.value = "";
        defaultOptionFrequency.text = "Select a Frequency";
        FrequencyofOutgoing.appendChild(defaultOptionFrequency);
        for (let i = 0; i < frequencyOfOutgoingObject.length; i++) {
            const option = document.createElement("option");
            option.value = frequencyOfOutgoingObject[i];
            option.text = frequencyOfOutgoingObject[i];
            FrequencyofOutgoing.appendChild(option);
        }

        const Amountofoutgoing = document.createElement("Input");
        Amountofoutgoing.setAttribute("id", "AmountofOutgoing");
        Amountofoutgoing.setAttribute("type", "text");
        Amountofoutgoing.setAttribute("required", "");
        Amountofoutgoing.setAttribute("autofocus", "");
        Amountofoutgoing.setAttribute("tabindex", "4");
        Amountofoutgoing.setAttribute("autocomplete", "AmountofOutgoing");
        Amountofoutgoing.setAttribute("name", "AmountofOutgoing");
        Amountofoutgoing.setAttribute("placeholder", "Amount");
        Amountofoutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        const DueDateofOutgoing = document.createElement("Input");
        DueDateofOutgoing.setAttribute("id", "DueDate");
        DueDateofOutgoing.setAttribute("type", "date");
        DueDateofOutgoing.setAttribute("required", "");
        DueDateofOutgoing.setAttribute("autofocus", "");
        DueDateofOutgoing.setAttribute("tabindex", "4");
        DueDateofOutgoing.setAttribute("autocomplete", "DueDate");
        DueDateofOutgoing.setAttribute("name", "DueDate");
        DueDateofOutgoing.setAttribute("placeholder", "Due Date");
        DueDateofOutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive");
        
        const DatePaidofOutgoing = document.createElement("Input");
        DatePaidofOutgoing.setAttribute("id", "DatePaid");
        DatePaidofOutgoing.setAttribute("type", "date");
        DatePaidofOutgoing.setAttribute("required", "");
        DatePaidofOutgoing.setAttribute("autofocus", "");
        DatePaidofOutgoing.setAttribute("tabindex", "4");
        DatePaidofOutgoing.setAttribute("autocomplete", "DatePaid");
        DatePaidofOutgoing.setAttribute("name", "DatePaid");
        DatePaidofOutgoing.setAttribute("placeholder", "Date Paid");
        DatePaidofOutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive");
        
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
        currentCell.appendChild(Nameofoutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(TypeofOutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(FrequencyofOutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(Amountofoutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(DueDateofOutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(DatePaidofOutgoing);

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
        }
    });
</script>

<template>
    <Head title="newbudgetoutcome" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <Form
                method="post"
                v-on:submit.prevent="saveOutgoingInfo"
                v-slot="{ errors, processing }"
                class="flex flex-col gap-6"
            >
                <BudgetOutgoingTable 
                    :typeOfObject="typeOfOutgoingObject"
                    :frequencyOfObject="frequencyOfOutgoingObject"
                    :processing="processing"
                    :errors="errors"
                    :currentYear="currentYear"
                    :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear"
                    :budgetDate="budgetDate"
                    :NameofBudget="NameofBudget"
                    :addRowOutgoing="addRowOutgoing"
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
        </div>
    </AppLayout>
</template>