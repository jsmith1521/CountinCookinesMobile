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
    } from "@/components/ui/select"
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

    const typeOfIncomeObject = {'Job': 'job', 'Child Support': 'childsupport', 'Alimony': 'alimony', 'Business': 'business'}
    const frequencyofIncomeObject = {'Weekly': 'Weekly', 'Bi-Weekly': 'biweekly', 'Monthly': 'monthly', 'Yearly': 'yearly'}

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'newbudget',
            href: 'newbudget',
        },
    ];

    function saveIncomeInfo(post: any){
        console.log(post)
        // const data = {
        //     'NameofIncome': post.target.NameofIncome.value,
        //     'TypeofIncome': post.target.TypeofIncome.textContent,
        //     'FrequencyofIncome': post.target.FrequencyofIncome.textContent,
        //     'AmountofIncome': post.target.AmountofIncome.value,
        // }
        // axios.post('saveIncomeInfo', data)
        //     .then((response: { data: any; }) => {
        //     console.log(response)
        //     });
    }

    function addRow(){
        // var myTable = document.getElementById("AmountofIncome");
        // let tr = myTable?.parentNode?.parentNode?.cloneNode(true);
        // console.log(tr)
        // const table = document.getElementById('incomeTable')?.lastElementChild;
        // table?.insertBefore(tr, table);

        var myTable = document.getElementById("incomeTable");
        console.log(myTable?.parentNode?.cloneNode(true))
        let newRow = myTable?.insertRow(-1); 
        newRow.setAttribute("class", 'border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted'); 

        var NameofIncome = document.createElement("Input");
        NameofIncome.setAttribute("id", "NameofIncome");
        NameofIncome.setAttribute("type", "text");
        NameofIncome.setAttribute("required", "");
        NameofIncome.setAttribute("autofocus", "");
        NameofIncome.setAttribute("tabindex", "1");
        NameofIncome.setAttribute("autocomplete", "NameofIncome");
        NameofIncome.setAttribute("name", "NameofIncome");
        NameofIncome.setAttribute("placeholder", "Name of Income");
        NameofIncome.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        var TypeofIncome = document.createElement("Select");
        TypeofIncome.setAttribute("name", "TypeofIncome");
        for (let [key, value] of Object.entries(typeOfIncomeObject)) {
            var option = document.createElement("option");
            option.value = value;
            option.text = key; 
            TypeofIncome.appendChild(option);
        }
        
        var FrequencyofIncome = document.createElement("Select");
        FrequencyofIncome.setAttribute("name", "FrequencyofIncome");
        for (let [key, value] of Object.entries(frequencyofIncomeObject)) {
            var option = document.createElement("option");
            option.value = value;
            option.text = key; 
            FrequencyofIncome.appendChild(option);
        }

        var AmountofIncome = document.createElement("Input");
        AmountofIncome.setAttribute("id", "AmountofIncome");
        AmountofIncome.setAttribute("type", "text");
        AmountofIncome.setAttribute("required", "");
        AmountofIncome.setAttribute("autofocus", "");
        AmountofIncome.setAttribute("tabindex", "4");
        AmountofIncome.setAttribute("autocomplete", "AmountofIncome");
        AmountofIncome.setAttribute("name", "AmountofIncome");
        AmountofIncome.setAttribute("placeholder", "Amount of Income");
        AmountofIncome.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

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
            addRow();
        }
    });
</script>

<template>
    <Head title="newbudget" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <Form
                method="post"
                v-on:submit.prevent="saveIncomeInfo"
                v-slot="{ errors, processing }"
                class="flex flex-col gap-6"
            >
                <table id="incomeTable" class="incomeTable">
                    <TableHeader class="w-[580px]">
                        Income page. Add all your incomes here. Enter the name, select the category, enter the amount. you can all as many income base entries as you want/need.
                    </TableHeader>
                    <TableHead>
                        <TableCell><Label for="NameofIncome">Name of Income</Label> </TableCell>
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="TypeofIncome">Type of Income</Label></TableCell>  
                    </TableHead>
                    <TableHead>
                       <TableCell><Label for="FrequencyofIncome">Frequency of Income</Label></TableCell> 
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="AmountofIncome">Amount of Income</Label></TableCell>
                    </TableHead>
                    <TableHead>
                        <TableCell><Label for="action">Action</Label></TableCell> 
                    </TableHead>
                    <TableBody>
                        <TableRow>
                            <TableCell>
                                <Input
                                    id="NameofIncome"
                                    type="text"
                                    required
                                    autofocus
                                    :tabindex="1"
                                    autocomplete="NameofIncome"
                                    name="NameofIncome"
                                    placeholder="Name of Income"
                                />
                                <InputError :message="errors.NameofIncome" />
                            </TableCell>
                            <TableCell>
                                <Select id="TypeofIncome">
                                    <SelectTrigger class="w-[180px]">
                                        <SelectValue placeholder="Select a Type" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectLabel></SelectLabel>
                                            <SelectItem
                                                v-for="(value, key) in typeOfIncomeObject"
                                                :key="key"
                                                :value="value"
                                            >{{ key }}</SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <InputError :message="errors.TypeofIncome" />
                            </TableCell>
                            <TableCell>
                                <Select id="FrequencyofIncome">
                                    <SelectTrigger class="w-[180px]">
                                        <SelectValue placeholder="Select a Frequency" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectLabel></SelectLabel>
                                            <SelectItem
                                                v-for="(value, key) in frequencyofIncomeObject"
                                                :key="key"
                                                :value="value"
                                            >{{ key }}</SelectItem>
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                                <InputError :message="errors.FrequencyofIncome" />
                            </TableCell>
                            <TableCell class="w-[180px]">
                                <Input
                                    id="AmountofIncome"
                                    type="text"
                                    required
                                    :tabindex="4"
                                    autocomplete="AmountofIncome"
                                    name="AmountofIncome"
                                    placeholder="Amount of Income"
                                />
                                <InputError :message="errors.AmountofIncome" />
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
