<script setup lang="ts">
    import { ref, inject, onMounted} from 'vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { DataTableColumnIncoming } from '@/components/DataTable/columnsIncoming'
    import { columnsIncoming } from '@/components/DataTable/columnsIncoming'
    import type { DataTableColumnOutgoing } from '@/components/DataTable/columnsOutgoing'
    import { columnsOutgoing } from '@/components/DataTable/columnsOutgoing'
    import axios from "axios";
    import { editBudget } from '@/routes';
    import { type BreadcrumbItem } from '@/types';
    import { Form, Head } from '@inertiajs/vue3';
    import { LoaderCircle } from 'lucide-vue-next';
    import { Button } from '@/components/ui/button';
    import EditBudgetIncomingTable from '@/pages/EditBudgetIncomingTable.vue';
    import EditBudgetOutgoingTable from '@/pages/EditBudgetOutgoingTable.vue';
    import type { VueCookies } from 'vue-cookies-ts';

    /** Global Const */
    const currentYear = new Date(new Date().setFullYear(new Date().getFullYear())).getFullYear();
    const fiveYearsFromCurrentYear = new Date(new Date().setFullYear(new Date().getFullYear() + 5)).getFullYear();
    const $cookies = inject<VueCookies>('$cookies'); 
    const action = $cookies.get('action');
    const budgetDate = $cookies.get('budgetDate').budgetDate;
    const budgetName = $cookies.get('budgetName').budgetName;
    const typeOfOutgoingObject = ['Rent', 'Utilities', 'Groceries', 'Transportation', 'Insurance', 'Healthcare', 'Debt Payments', 'Entertainment', 'Subscriptions', 'Education', 'Miscellaneous', 'Other'];
    const frequencyOfObject = ['Weekly', 'Bi-Weekly', 'Monthly', 'Yearly', 'One-Time', 'Other'];
    const typeOfIncomingObject = ['Job', 'Child Support', 'Alimony', 'Business', 'Investments', 'Other']
    const DueDate = ref();
    const DatePaid = ref();
    const editData = ref();
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Edit Budget',
            href: editBudget().url,
        },
    ]

    function saveEditData(post: any){
        if (action === 'Incoming'){
            saveEditIncomingInfo(post);
        } else {
            saveEditOutgoingInfo(post);
        }
    }

    function setData(post: any){
        const data = [];
        const row = post.target;
        data.push({
            key: 'budgetMonthYear',
            value: budgetDate,
        });
        data.push({
            key: 'NameofBudget',
            value: budgetName,
        });
        for (let x = 0; x < row.length; x++){
            if (row[x].nodeName == "INPUT" || row[x].nodeName == "SELECT" ){
                if(row[x].id == "TypeofOutgoing" || row[x].id == "FrequencyofOutgoing" || row[x].id == "TypeofIncoming" || row[x].id == "FrequencyofIncoming"){
                    data.push({
                        key: row[x].id,
                        value: row[x].offsetParent.innerText,
                    });
                } else {
                    data.push({
                        key: row[x].name,
                        value: row[x].value,
                    });
                }
                
            }
        }
        return data;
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

        const TypeofIncoming = document.createElement("select");
        TypeofIncoming.setAttribute("name", "TypeofIncoming");
        TypeofIncoming.setAttribute("id", "TypeofIncoming");
        TypeofIncoming.setAttribute("tabindex", "2");
        TypeofIncoming.setAttribute("required", "");
        TypeofIncoming.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]");
        defaultOptionType.value = "";
        defaultOptionType.text = "Select a Type";
        TypeofIncoming.appendChild(defaultOptionType);
        for (let i = 0; i < typeOfIncomingObject.length; i++) {
            const option = document.createElement("option");
            option.value = typeOfIncomingObject[i];
            option.text = typeOfIncomingObject[i];
            TypeofIncoming.appendChild(option);
        }

        
        const FrequencyofIncoming = document.createElement("select");
        FrequencyofIncoming.setAttribute("name", "FrequencyofIncoming");
        FrequencyofIncoming.setAttribute("id", "FrequencyofIncoming");
        FrequencyofIncoming.setAttribute("tabindex", "2");
        FrequencyofIncoming.setAttribute("required", "");
        FrequencyofIncoming.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]");
        defaultOptionFrequency.value = "";
        defaultOptionFrequency.text = "Select a Frequency";
        FrequencyofIncoming.appendChild(defaultOptionFrequency);
        for (let i = 0; i < frequencyOfObject.length; i++) {
            const option = document.createElement("option");
            option.value = frequencyOfObject[i];
            option.text = frequencyOfObject[i];
            FrequencyofIncoming.appendChild(option);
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
        currentCell.appendChild(TypeofIncoming);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(FrequencyofIncoming);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(AmountofIncome);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(deleteRowBox);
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
        for (let i = 0; i < frequencyOfObject.length; i++) {
            const option = document.createElement("option");
            option.value = frequencyOfObject[i];
            option.text = frequencyOfObject[i];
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

    async function saveEditIncomingInfo(post: any){
            const data = setData(post);
            axios.post('saveEditIncomeInfo', data)
            .then((response: { data: any; }) => {
                if(response.data.status == 200){
                    // window.location.href = "/dashboard";
                }
            });
    }

    async function saveEditOutgoingInfo(post: any){
        const data = setData(post);
        axios.post('saveEditOutgoingInfo', data)
        .then((response: { data: any; }) => {
            if(response.data.status == 200){
                window.location.href = "/dashboard";
            }
        });
    }
    /** functions loaded when the page loads */
    onMounted(async () => {
        console.log(budgetDate)
        console.log(budgetName)
        if (action === 'incoming'){
            axios.get('getUserMonthlyDetailsIncoming', {
                params: {
                    date: budgetDate,
                    name: budgetName,
                }
            })
            .then((response: { data: any; }) => {
                if(response.data.status == 200){
                    editData.value = response.data.incoming_data_table;
                }
            });
        } else {
            axios.get('getUserMonthlyDetailsOutgoing', {
                params: {
                    date: budgetDate,
                    name: budgetName,
                }
            })
            .then((response: { data: any; }) => {
                if(response.data.status == 200){
                    editData.value = response.data.outgoing_data_table;
                }
            });
        }
    })
</script>

<template>
  <Head title="Edit Budget" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <Form
      method="post"
      v-on:submit.prevent="saveEditData"
      v-slot="{ errors, processing }"
      class="flex flex-col gap-6"
    >
      <EditBudgetIncomingTable v-if="action === 'incoming'"
          :budgetDate="budgetDate"
          :budgetName="budgetName"
          :editData="editData"
          :typeOfObject="typeOfIncomingObject"
          :frequencyOfObject="frequencyOfObject"
          :processing="processing"
          :errors="errors"
          :currentYear="currentYear"
          :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear"
          :addRowIncoming="addRowIncoming"
      />
      <EditBudgetOutgoingTable v-if="action === 'outgoing'"
          :budgetDate="budgetDate"
          :budgetName="budgetName"
          :editData="editData"
          :DueDate="DueDate"
          :DatePaid="DatePaid"
          :typeOfObject="typeOfOutgoingObject"
          :frequencyOfObject="frequencyOfObject"
          :processing="processing"
          :errors="errors"
          :currentYear="currentYear"
          :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear"
          :addRowOutgoing="addRowOutgoing"
      />
      <Button
          type="submit"
          class="mt-2 w-full"
          tabindex="7"
          :disabled="processing"
          data-test="update-button"
      >
          <LoaderCircle
              v-if="processing"
              class="h-4 w-4 animate-spin"
          />
          Update
      </Button>
    </Form>
  </AppLayout>
</template>
