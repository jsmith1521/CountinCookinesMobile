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
    import DropDown from "@/components/DropDown.vue";

    const props = defineProps<{
        typeOfObject: Record<string, string>;
        frequencyOfObject: Record<string, string>;
        processing?: boolean;
        errors: Record<string, string>;
        currentYear: number;
        fiveYearsFromCurrentYear: number;
        budgetDate: string;
        NameofBudget: string;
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
                row.remove();
            }
        } else if (button.getAttribute('data-test') === 'add-row-button') {
            const table = target.closest('table');
            props.addRowOutgoing(table);
        }
    });
 
</script>

<template>
    <div class="grid auto-rows-min gap-4 md:grid-cols-2">
        <div class="container py-5 mx-auto">
            <div>
                Outgoing page. Add all your outgoings here. Enter the name, select the category, enter the amount. you can all as many outgoing base entries as you want/need.
            </div>
        </div>
        <div class="container py-5 mx-auto">
            Selected date is {{props.budgetDate}} the Name of the budget is {{ props.NameofBudget }}
        </div>
    </div>
    <Table id="outgoingTable" class="outgoingTable">
        <TableHeader>
            <TableHead>
                <TableCell><Label for="NameofOutgoing">Name of Outgoing</Label></TableCell>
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
        </TableHeader>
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
                        placeholder="Name of Outgoing"
                        
                    />
                    <InputError :message="errors?.NameofOutgoing" />
                </TableCell>
                <TableCell>
                    <DropDown 
                        :data="props.typeOfObject" 
                        idAndName="TypeofOutgoing"
                        placeholder="Select a Type"
                    />
                    <InputError :message="errors.TypeofOutgoing" />
                </TableCell>
                <TableCell>
                    <DropDown 
                        :data="props.frequencyOfObject" 
                        idAndName="FrequencyofOutgoing"
                        placeholder="Select a Frequency"
                    />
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
                        placeholder="Amount"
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
                        placeholder="Date Paid" 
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
                    <InputError :message="errors.DueDate" />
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
                    <InputError :message="errors.DatePaid" />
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