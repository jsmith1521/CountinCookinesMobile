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
    import { defineProps } from 'vue';
    import axios from 'axios';
    import VueSelect from "vue3-select-component";
    import "vue3-select-component/styles";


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
        typeOfObject: string[];
        frequencyOfObject: string[];
        processing?: boolean;
        errors: Record<string, string>;
        currentYear: number;
        fiveYearsFromCurrentYear: number;
        addRowIncoming: (table: HTMLElement | null) => void;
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
                        axios.delete('deleteRow', { data: { rowToDelete: rowToUpdate, tableName: 'incoming_data_table' } })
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
            props.addRowIncoming(table);
        }
    });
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
                        <VueSelect
                            inputId="TypeofIncoming"
                            v-model="value.typeofIncome"
                            :options="props.typeOfObject.map(o => ({ label: o, value: o }))"
                            placeholder="Select a type of income"
                            class="custom-select"
                        />
                        <InputError :message="errors.TypeofIncome" />
                    </TableCell>
                    <TableCell>
                        <VueSelect
                            inputId="FrequencyofIncoming"
                            v-model="value.frequencyofIncome"
                            :options="props.frequencyOfObject.map(o => ({ label: o, value: o }))"
                            placeholder="Select a frequency"
                            class="custom-select"
                        />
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
                            <LoaderCircle
                                v-if="processing"
                                class="h-4 w-4 animate-spin"
                            />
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
                <LoaderCircle
                    v-if="processing"
                    class="h-4 w-4 animate-spin"
                />
                Add New Row
            </Button>
        </table>
</template>