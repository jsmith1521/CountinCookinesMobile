<script setup lang="ts">
    import TableBody from '@/components/ui/table/TableBody.vue';
    import Table from '@/components/ui/table/Table.vue';
    import TableHeader from '@/components/ui/table/TableHeader.vue';
    import TableHead from '@/components/ui/table/TableHead.vue';
    import TableRow from '@/components/ui/table/TableRow.vue';
    import TableCell from '@/components/ui/table/TableCell.vue';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import InputError from '@/components/InputError.vue';
    import { Button } from '@/components/ui/button';
    import { LoaderCircle } from 'lucide-vue-next';
    import DropDown from '@/components/DropDown.vue';
    import { ref, defineProps } from 'vue';
    import axios from 'axios';
    import VueSelect from "vue3-select-component";
    import "vue3-select-component/styles";
    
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
        typeOfObject: string[];
        frequencyOfObject: string[];
        processing?: boolean;
        errors: Record<string, string>;
        currentYear: number;
        fiveYearsFromCurrentYear: number;
        addRowOutgoing: (table: HTMLElement | null) => void;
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
                if (confirm('Are you sure you want to delete this row?')) {
                    row.remove();
                    const rowToUpdate = row?.querySelector('input[name="rowToUpdate"]')?.getAttribute('value');
                    if(rowToUpdate){
                        axios.delete('deleteRow', { data: { rowToDelete: rowToUpdate, tableName: 'outgoing_data_table' } })
                        .then((response: { data: any; }) => {
                            if(response.data.status !== 200){
                                console.log(response);
                            }
                        });
                    }
                }
            }
        } else if (button.getAttribute('data-test') === 'add-row-button') {
            const table = target.closest('table');
            props.addRowOutgoing(table);
        }
    });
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
                        <VueSelect
                            inputId="TypeofOutgoing"
                            v-model="value.typeofOutgoing"
                            :options="props.typeOfObject.map(o => ({ label: o, value: o }))"
                            placeholder="Select a type of outgoing"
                            class="custom-select"
                            name="TypeofOutgoing"
                            :value="value.typeofOutgoing"
                        />
                        <InputError :message="errors.TypeofOutgoing" />
                    </TableCell>
                    <TableCell>
                        <VueSelect
                            inputId="FrequencyofOutgoing"
                            v-model="value.frequencyofOutgoing"
                            :options="props.frequencyOfObject.map(o => ({ label: o, value: o }))"
                            placeholder="Select a frequency of outgoing"
                            class="custom-select"
                            name="FrequencyofOutgoing"
                            :value="value.frequencyofOutgoing"
                        />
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
                        <input 
                        id="DueDate" 
                        type="date" 
                        required
                        autofocus
                        tabindex="4" 
                        autocomplete="DueDate" 
                        name="DueDate" 
                        placeholder="Due Date" 
                        :value="value.dueDate"
                        class="
                            file:text-foreground 
                            placeholder:text-muted-foreground 
                            selection:bg-primary 
                            selection:text-primary-foreground 
                            dark:bg-input/30 
                            border-input 
                            flex h-9 w-full 
                            min-w-0 
                            rounded-md 
                            border 
                            bg-transparent 
                            px-3 
                            py-1 
                            text-base 
                            shadow-xs 
                            transition-[color,box-shadow] 
                            outline-none 
                            file:inline-flex 
                            file:h-7 
                            file:border-0 
                            file:bg-transparent 
                            file:text-sm 
                            file:font-medium 
                            disabled:pointer-events-none 
                            disabled:cursor-not-allowed 
                            disabled:opacity-50 
                            md:text-sm 
                            focus-visible:border-ring 
                            focus-visible:ring-ring/50 
                            focus-visible:ring-[3px] 
                            aria-invalid:ring-destructive/20 
                            dark:aria-invalid:ring-destructive/40 
                            aria-invalid:border-destructive
                        "
                    >
                    </TableCell>
                    <TableCell class="w-[180px]">
                        <input 
                            id="DatePaid" 
                            type="date" 
                            required
                            autofocus
                            tabindex="4" 
                            autocomplete="DatePaid" 
                            name="DatePaid" 
                            placeholder="Date Paid" 
                            :value = "value.datePaid"
                            class="
                                file:text-foreground 
                                placeholder:text-muted-foreground 
                                selection:bg-primary 
                                selection:text-primary-foreground 
                                dark:bg-input/30 
                                border-input 
                                flex h-9 w-full 
                                min-w-0 
                                rounded-md 
                                border 
                                bg-transparent 
                                px-3 
                                py-1 
                                text-base 
                                shadow-xs 
                                transition-[color,box-shadow] 
                                outline-none 
                                file:inline-flex 
                                file:h-7 
                                file:border-0 
                                file:bg-transparent 
                                file:text-sm 
                                file:font-medium 
                                disabled:pointer-events-none 
                                disabled:cursor-not-allowed 
                                disabled:opacity-50 
                                md:text-sm 
                                focus-visible:border-ring 
                                focus-visible:ring-ring/50 
                                focus-visible:ring-[3px] 
                                aria-invalid:ring-destructive/20 
                                dark:aria-invalid:ring-destructive/40 
                                aria-invalid:border-destructive
                            "
                        >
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