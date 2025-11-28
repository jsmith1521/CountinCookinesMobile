<script setup lang="ts">
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from "@/components/ui/select"
    import TableBody from '@/components/ui/table/TableBody.vue';
    import Table from '@/components/ui/table/Table.vue';
    import TableHeader from '@/components/ui/table/TableHeader.vue';
    import TableHead from '@/components/ui/table/TableHead.vue';
    import TableRow from '@/components/ui/table/TableRow.vue';
    import TableCell from '@/components/ui/table/TableCell.vue';
    import TableFooter from '@/components/ui/table/TableFooter.vue';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import InputError from '@/components/InputError.vue';
    import { Button } from '@/components/ui/button';
    import dataTableRow from "@/components/DataTable/data-table-row-incoming.vue";
    import { h } from "vue";
    import { createColumnHelper } from '@tanstack/vue-table';

    const props = defineProps<{
        budgetDate: string;
        budgetName?: string;
        editData: Array<{
            id: number;
            nameofIncome: string;
            typeofIncome: string;
            frequencyofIncome: string;
            amountofIncome: string;
        }>;
        typeOfObject: Record<string, string>;
        frequencyofObject: Record<string, string>;
        processing?: boolean;
        errors: Record<string, string>;
        currentYear: number;
        fiveYearsFromCurrentYear: number;
    }>();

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
                console.log("Deleting row:", row);
                row.remove();
            }
        } else if (button.getAttribute('data-test') === 'add-row-button') {
            addRow();
        }
    });

    function addRow(){
        const myTable = document.getElementById("incomeTable");
        const newRow = myTable?.insertRow(-1); 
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

        const TypeofIncoming = document.createElement("Select");
        TypeofIncoming.setAttribute("name", "TypeofIncoming");
        TypeofIncoming.setAttribute("id", "TypeofIncoming");
        for (const [key, value] of Object.entries(props.typeOfObject)) {
            const option = document.createElement("option");
            option.value = String(value);
            option.text = key; 
            TypeofIncoming.appendChild(option);
        }
        
        const FrequencyofIncoming = document.createElement("Select");
        FrequencyofIncoming.setAttribute("name", "FrequencyofIncoming");
        FrequencyofIncoming.setAttribute("id", "FrequencyofIncoming");
        for (const [key, value] of Object.entries(props.frequencyofObject)) {
            const option = document.createElement("option");
            option.value = String(value);
            option.text = key; 
            FrequencyofIncoming.appendChild(option);
        }

        // FlexRender(Component: any, props: any) {
        //     return h(Select, { name: "FrequencyofIncome", id: "FrequencyofIncome" }, [
        //         h(SelectTrigger, { class: "w-[180px]" }, [
        //             h(SelectValue, { placeholder: "Select a Frequency" })
        //         ]),
        //         h(SelectContent, null, [
        //             h(SelectGroup, null, [
        //                 h(SelectLabel, null),
        //                 ...Object.entries(props.frequencyofObject).map(([key, value]) =>
        //                     h(SelectItem, {
        //                         value: value,
        //                         selected: value === ''
        //                     }, key)
        //                 )
        //             ])
        //         ])
        //     ]);
        // }   
        const AmountofIncome = document.createElement("Input");
        AmountofIncome.setAttribute("id", "AmountofIncome");
        AmountofIncome.setAttribute("type", "text");
        AmountofIncome.setAttribute("required", "");
        AmountofIncome.setAttribute("autofocus", "");
        AmountofIncome.setAttribute("tabindex", "4");
        AmountofIncome.setAttribute("autocomplete", "AmountofIncome");
        AmountofIncome.setAttribute("name", "AmountofIncome");
        AmountofIncome.setAttribute("placeholder", "Amount of Income");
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
        // currentCell.appendChild('<div>' + h(Select, { name: "FrequencyofIncome", id: "FrequencyofIncome" }, [
        //         h(SelectTrigger, { class: "w-[180px]" }, [
        //             h(SelectValue, { placeholder: "Select a Frequency" })
        //         ]),
        //         h(SelectContent, null, [
        //             h(SelectGroup, null, [
        //                 h(SelectLabel, null),
        //                 ...Object.entries(props.frequencyofObject).map(([key, value]) =>
        //                     h(SelectItem, {
        //                         value: value,
        //                         selected: value === ''
        //                     }, key)
        //                 )
        //             ])
        //         ])
        // ] + '</div>')
        // );
        
        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(AmountofIncome);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(deleteRowBox);
    }

</script>

<template>
    <div class="w-[500px]">
            Income page. Add all your incomes here. Enter the name, select the category, enter the amount. you can all as many income base entries as you want/need.
        </div>
        <Table id="incomeTable" class="incomeTable">
            <TableHeader>
              Selected date is {{ props.budgetDate }}
              Name of the Budget is {{ props.budgetName }}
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
                <TableRow v-for="(value, key) in editData" 
                    :key="key"
                >
                    <TableCell>
                        <input type="hidden" name="rowToUpdate" :value="value.id">
                        <Input
                            id="NameofIncoming"
                            type="text"
                            required
                            autofocus
                            :tabindex="1"
                            autocomplete="NameofIncome"
                            name="NameofIncome"
                            placeholder="Name of Income"
                            :model-value="value.nameofIncome"
                        />
                        <InputError :message="errors?.NameofIncome" />
                    </TableCell>
                    <TableCell>
                        <Select id="TypeofIncoming" name="TypeofIncoming" >
                            <SelectTrigger class="w-[180px]">
                                <SelectValue placeholder="Select a Type" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectLabel></SelectLabel>
                                    <SelectItem
                                        v-for="(typeValue, typeKey) in props.typeOfObject"
                                        :selected="typeValue === value.typeofIncome ? true : false"
                                        :key="typeKey"
                                        :value="typeValue"
                                    >{{ typeKey }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                        <InputError :message="errors.TypeofIncome" />
                    </TableCell>
                    <TableCell>
                        <Select id="FrequencyofIncoming" name="FrequencyofIncoming">
                            <SelectTrigger class="w-[180px]">
                                <SelectValue placeholder="Select a Frequency" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectLabel></SelectLabel>
                                    <SelectItem
                                        v-for="(freqValue, freqKey) in props.frequencyofObject"
                                        :key="freqKey"
                                        :value="freqValue"
                                        :selected="freqValue === value.frequencyofIncome"
                                    >{{ freqKey }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                        <InputError :message="errors.FrequencyofIncome" />
                    </TableCell>
                    <TableCell class="w-[180px]">
                        <Input
                            id="AmountofIncoming"
                            type="text"
                            required
                            :tabindex="4"
                            autocomplete="AmountofIncome"
                            name="AmountofIncome"
                            placeholder="Amount"
                            :model-value="value.amountofIncome"
                        />
                        <InputError :message="errors.AmountofIncome" />
                    </TableCell>
                    <TableCell>
                        <Button
                            type="button"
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
                type="button"
                class="mt-2 w-half"
                tabindex="6"
                :disabled="processing"
                data-test="add-row-button"
            >
                Add New Row
            </Button>
        </table>
</template>