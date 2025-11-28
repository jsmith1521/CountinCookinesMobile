<script setup lang="ts">
    import AppLayout from '@/layouts/AppLayout.vue';
    import { type BreadcrumbItem } from '@/types';
    import { Form } from '@inertiajs/vue3';
    import { LoaderCircle } from 'lucide-vue-next';
    import { Input } from '@/components/ui/input';
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from "@/components/ui/select";
    import { Label } from '@/components/ui/label';
    import InputError from '@/components/InputError.vue';
    import { Button } from '@/components/ui/button';
    import axios from "axios";
    import TableBody from '@/components/ui/table/TableBody.vue';
    import Table from '@/components/ui/table/Table.vue';
    import TableHeader from '@/components/ui/table/TableHeader.vue';
    import TableHead from '@/components/ui/table/TableHead.vue';
    import TableRow from '@/components/ui/table/TableRow.vue';
    import TableCell from '@/components/ui/table/TableCell.vue';
    import TableFooter from '@/components/ui/table/TableFooter.vue';
    import { newbudgetoutgoing } from '@/routes';
    import { ref, inject } from 'vue';
    import VueDatePicker from '@vuepic/vue-datepicker';
    import '@vuepic/vue-datepicker/dist/main.css';

    const typeOfOutgoingObject = {'Rent': 'rent', 'Utilities': 'utilities', 'Groceries': 'groceries', 'Transportation': 'transportation'}
    const frequencyofOutgoingObject = {'Weekly': 'Weekly', 'Bi-Weekly': 'biweekly', 'Monthly': 'monthly', 'Yearly': 'yearly'};
    const DueDate = ref();
    const DatePaid = ref();
    const $cookies = inject<VueCookies>('$cookies'); 
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'newbudget',
            href: newbudgetoutgoing().url,
        },
    ];
    const budgetDate = $cookies.get('userBudgetData').budgetDate;
    const NameofBudget = $cookies.get('NameofBudget');
    const currentYear = new Date(new Date().setFullYear(new Date().getFullYear())).getFullYear();
    const fiveYearsFromCurrentYear = new Date(new Date().setFullYear(new Date().getFullYear() + 5)).getFullYear();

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
            window.location.href = "/dashboard";
        });
    }

    function addRow(){
        var myTable = document.getElementById("outgoingTable");
        let newRow = myTable?.insertRow(-1); 
        newRow.setAttribute("class", 'border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted'); 

        var Nameofoutgoing = document.createElement("Input");
        Nameofoutgoing.setAttribute("id", "NameofOutgoing");
        Nameofoutgoing.setAttribute("type", "text");
        Nameofoutgoing.setAttribute("required", "");
        Nameofoutgoing.setAttribute("autofocus", "");
        Nameofoutgoing.setAttribute("tabindex", "1");
        Nameofoutgoing.setAttribute("autocomplete", "NameofOutgoing");
        Nameofoutgoing.setAttribute("name", "NameofOutgoing");
        Nameofoutgoing.setAttribute("placeholder", "Name of outgoing");
        Nameofoutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        var Typeofoutgoing = document.createElement("Select");
        Typeofoutgoing.setAttribute("name", "TypeofOutgoing");
        for (let [key, value] of Object.entries(typeOfOutgoingObject)) {
            var option = document.createElement("option");
            option.value = value;
            option.text = key; 
            Typeofoutgoing.appendChild(option);
        }
        
        var Frequencyofoutgoing = document.createElement("Select");
        Frequencyofoutgoing.setAttribute("name", "FrequencyofOutgoing");
        for (let [key, value] of Object.entries(frequencyofOutgoingObject)) {
            var option = document.createElement("option");
            option.value = value;
            option.text = key; 
            Frequencyofoutgoing.appendChild(option);
        }

        var Amountofoutgoing = document.createElement("Input");
        Amountofoutgoing.setAttribute("id", "AmountofOutgoing");
        Amountofoutgoing.setAttribute("type", "text");
        Amountofoutgoing.setAttribute("required", "");
        Amountofoutgoing.setAttribute("autofocus", "");
        Amountofoutgoing.setAttribute("tabindex", "4");
        Amountofoutgoing.setAttribute("autocomplete", "AmountofOutgoing");
        Amountofoutgoing.setAttribute("name", "AmountofOutgoing");
        Amountofoutgoing.setAttribute("placeholder", "Amount of outgoing");
        Amountofoutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        var deleteRowBox = document.createElement("Button");
        deleteRowBox.setAttribute("type", "text");
        deleteRowBox.setAttribute("data-slot", "button");
        deleteRowBox.setAttribute("data-test", "delete-row-button");
        deleteRowBox.setAttribute("tabindex", "4");
        deleteRowBox.setAttribute("data-test", "delete-row-button");
        deleteRowBox.setAttribute(":disabled", "processing");
        deleteRowBox.setAttribute("class", "mt-2 w-full inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg:not([class*='size-'])]:size-4 shrink-0 [&_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive bg-primary text-primary-foreground shadow-xs hover:bg-primary/90 h-9 px-4 py-2 has-[>svg]:px-3 mt-2 w-full");
        deleteRowBox.innerHTML = 'Delete Row';

        var currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(Nameofoutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(Typeofoutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(Frequencyofoutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(Amountofoutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(Amountofoutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(Amountofoutgoing);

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
            addRow();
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
                <div class="w-[500px]">
                    Outgoing page. Add all your outging bills here. Enter the name, select the category, enter the amount. you can all as many outgoing base entries as you want/need.
                </div>
                <Table id="outgoingTable" class="outgoingTable">
                    <TableHeader>
                        Selected date is {{budgetDate}} the Name of the budget is {{ NameofBudget }}
                    </TableHeader>
                    <TableHead>
                        <TableCell><Label for="NameofOutgoing">Name of Outgoing</Label> </TableCell>
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="TypeofOutgoing">Type of Outgoing</Label></TableCell>  
                    </TableHead>
                    <TableHead>
                       <TableCell><Label for="FrequencyofOutgoing">Frequency of Outgoing</Label></TableCell> 
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="AmountofOutgoing">Amount of Outgoing</Label></TableCell>
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="DueDate">Due Date</Label></TableCell>
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="DatePaid">Date Paid</Label></TableCell>
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="action">Action</Label></TableCell> 
                    </TableHead>
                    <TableBody>
                        <TableRow>
                            <TableCell>
                                <Input
                                    id="NameofOutgoing"
                                    type="text"
                                    required
                                    autofocus
                                    :tabindex="1"
                                    autocomplete="NameofOutgoing"
                                    name="NameofOutgoing"
                                    placeholder="Name of outgoing"
                                />
                                <InputError :message="errors.NameofOutgoing" />
                            </TableCell>
                            <TableCell>
                                <Select id="TypeofOutgoing" name="TypeofOutgoing">
                                    <SelectTrigger class="w-[180px]">
                                        <SelectValue placeholder="Select a Type" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectLabel></SelectLabel>
                                            <SelectItem
                                                v-for="(value, key) in typeOfOutgoingObject"
                                                :key="key"
                                                :value="value"
                                            >{{ key }}</SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <InputError :message="errors.TypeofOutgoing" />
                            </TableCell>
                            <TableCell>
                                <Select id="FrequencyofOutgoing" name="FrequencyofOutgoing">
                                    <SelectTrigger class="w-[180px]">
                                        <SelectValue placeholder="Select a Frequency" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectLabel></SelectLabel>
                                            <SelectItem
                                                v-for="(value, key) in frequencyofOutgoingObject"
                                                :key="key"
                                                :value="value"
                                            >{{ key }}</SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <InputError :message="errors.FrequencyofOutgoing" />
                            </TableCell>
                            <TableCell class="w-[180px]">
                                <Input
                                    id="AmountofOutgoing"
                                    type="text"
                                    required
                                    :tabindex="4"
                                    autocomplete="AmountofOutgoing"
                                    name="AmountofOutgoing"
                                    placeholder="Amount of outgoing"
                                />
                                <InputError :message="errors.AmountofOutgoing" />
                            </TableCell>
                            <TableCell class="w-[180px]">
                                <VueDatePicker 
                                    v-model="DueDate" 
                                    :min-date="new Date()" 
                                    month-name-format="long"
                                    select-text="Pick"
                                    cancel-text="Close"
                                    :month-change-on-arrows="false"
                                    :state="false"
                                    placeholder="Select Date"
                                    name="DueDate"
                                    required 
                                    dark
                                    :year-range="[currentYear, fiveYearsFromCurrentYear]" 
                                    :action-row="{ showNow: true }"
                                />
                            </TableCell>
                            <TableCell class="w-[180px]">
                                <VueDatePicker 
                                    v-model="DatePaid" 
                                    :min-date="new Date()"
                                    month-name-format="long"
                                    select-text="Pick"
                                    cancel-text="Close"
                                    :month-change-on-arrows="false"
                                    :state="false"
                                    placeholder="Select Date"
                                    name="DatePaid"
                                    required 
                                    dark
                                    :year-range="[currentYear, fiveYearsFromCurrentYear]" 
                                    :action-row="{ showNow: true }"
                                />
                            </TableCell>
                            <TableCell>
                                <Button
                                    type="text"
                                    class="mt-2 w-full"
                                    tabindex="5"
                                    :disabled="processing"
                                    data-test="delete-row-button"
                                >
                                    Delete Row
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                     <Button
                            type="text"
                            class="mt-2 w-half"
                            tabindex="6"
                            :disabled="processing"
                            data-test="add-row-button"
                        >
                            Add New Row
                        </Button>
                </table>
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