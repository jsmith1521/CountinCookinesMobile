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
    import VueDatePicker from '@vuepic/vue-datepicker';
    import '@vuepic/vue-datepicker/dist/main.css'
    const props = defineProps<{
        budgetDate: string;
        budgetName?: string;
        editData: Array<{
            id: number;
            nameofOutgoing: string;
            typeofOutgoing: string;
            frequencyofOutgoing: string;
            amountofOutgoing: string;
            dueDate: Date | null;
            datePaid: Date | null;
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
                row.remove();
            }
        } else if (button.getAttribute('data-test') === 'add-row-button') {
            addRow();
        }
    });

    function addRow(){
        const myTable = document.getElementById("outgoingTable");
        const newRow = myTable?.insertRow(-1); 
        newRow.setAttribute("class", 'border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted'); 

        const NameofOutgoing = document.createElement("Input");
        NameofOutgoing.setAttribute("id", "NameofOutgoing");
        NameofOutgoing.setAttribute("type", "text");
        NameofOutgoing.setAttribute("required", "");
        NameofOutgoing.setAttribute("autofocus", "");
        NameofOutgoing.setAttribute("tabindex", "1");
        NameofOutgoing.setAttribute("autocomplete", "NameofOutgoing");
        NameofOutgoing.setAttribute("name", "NameofOutgoing");
        NameofOutgoing.setAttribute("placeholder", "Name of Outgoing");
        NameofOutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        const TypeofOutgoing = document.createElement("Select");
        TypeofOutgoing.setAttribute("name", "TypeofOutgoing");
        for (const [key, value] of Object.entries(props.typeOfObject)) {
            const option = document.createElement("option");
            option.value = String(value);
            option.text = String(key); 
            TypeofOutgoing.appendChild(option);
        }
        
        const FrequencyofOutgoing = document.createElement("Select");
        FrequencyofOutgoing.setAttribute("name", "FrequencyofOutgoing");
        for (const [key, value] of Object.entries(props.frequencyofObject)) {
            const option = document.createElement("option");
            option.value = String(value);
            option.text = String(key); 
            FrequencyofOutgoing.appendChild(option);
        }

        const AmountofOutgoing = document.createElement("Input");
        AmountofOutgoing.setAttribute("id", "AmountofOutgoing");
        AmountofOutgoing.setAttribute("type", "text");
        AmountofOutgoing.setAttribute("required", "");
        AmountofOutgoing.setAttribute("autofocus", "");
        AmountofOutgoing.setAttribute("tabindex", "4");
        AmountofOutgoing.setAttribute("autocomplete", "AmountofOutgoing");
        AmountofOutgoing.setAttribute("name", "AmountofOutgoing");
        AmountofOutgoing.setAttribute("placeholder", "Amount of Outgoing");
        AmountofOutgoing.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        const DueDate = document.createElement("Input");
        DueDate.setAttribute("id", "DueDate");
        DueDate.setAttribute("type", "text");
        DueDate.setAttribute("required", "");
        DueDate.setAttribute("autofocus", "");
        DueDate.setAttribute("tabindex", "4");
        DueDate.setAttribute("autocomplete", "DueDate");
        DueDate.setAttribute("name", "DueDate");
        DueDate.setAttribute("placeholder", "Due Date");
        DueDate.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

        const DatePaid = document.createElement("Input");
        DatePaid.setAttribute("id", "DatePaid");
        DatePaid.setAttribute("type", "text");
        DatePaid.setAttribute("required", "");
        DatePaid.setAttribute("autofocus", "");
        DatePaid.setAttribute("tabindex", "4");
        DatePaid.setAttribute("autocomplete", "DatePaid");
        DatePaid.setAttribute("name", "DatePaid");
        DatePaid.setAttribute("placeholder", "Date Paid");
        DatePaid.setAttribute("class", "file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive")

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
        currentCell.appendChild(NameofOutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(TypeofOutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(FrequencyofOutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(AmountofOutgoing);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(DueDate);

        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(DatePaid);
        
        currentCell = newRow.insertCell(-1);
        currentCell.setAttribute("class", "p-4 align-middle [&:has([role=checkbox])]:pr-0");
        currentCell.appendChild(deleteRowBox);
    }
</script>

<template>
    <div class="w-[500px]">
            Outgoing page. Add all your incomes here. Enter the name, select the category, enter the amount. you can all as many Outgoing base entries as you want/need.
        </div>
        <Table id="outgoingTable" class="outgoingTable">
            <TableHeader>
              Selected date is {{ props.budgetDate }}
              Name of the Budget is {{ props.budgetName }}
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
              <TableCell ><Label for="DueDate">Due Date</Label></TableCell>
            </TableHead>
            <TableHead>
                <TableCell ><Label for="DatePaid">Date Paid</Label></TableCell>
            </TableHead>
            <TableHead>
                <TableCell><Label for="action">Action</Label></TableCell> 
            </TableHead>
            <TableBody>
                <TableRow v-for="(value, key) in props.editData" 
                    :key="key"
                    :rowID="value.id"
                >
                    <TableCell>
                        <input type="hidden" name="rowToUpdate" :value="value.id">
                        <Input
                            id="NameofOutgoing"
                            type="text"
                            required
                            autofocus
                            :tabindex="1"
                            autocomplete="NameofOutgoing"
                            name="NameofOutgoing"
                            placeholder="Name of Outgoing"
                            :model-value="value.nameofOutgoing"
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
                                        v-for="(typeValue, typeKey) in props.typeOfObject"
                                        :key="typeKey"
                                        :value="typeValue"
                                        :selected="typeValue === value.typeofOutgoing"
                                    >{{ typeKey }}</SelectItem>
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
                                        v-for="(freqValue, freqKey) in props.frequencyofObject"
                                        :key="freqKey"
                                        :value="freqValue"
                                        :selected="freqValue === value.frequencyofOutgoing"
                                    >{{ freqKey }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                        <InputError :message="errors.FrequencyofOutgoing" />
                    </TableCell>
                    <TableCell class="w-[180px]">
                        <Input
                            id="Amountof"
                            type="text"
                            required
                            :tabindex="4"
                            autocomplete="AmountofOutgoing"
                            name="AmountofOutgoing"
                            placeholder="Amount"
                            :model-value="value.amountofOutgoing"
                        />
                        <InputError :message="errors.AmountofOutgoing" />
                    </TableCell>
                    <TableCell class="w-[180px]">
                        <VueDatePicker 
                            v-model="value.dueDate" 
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
                            v-model="value.datePaid" 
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