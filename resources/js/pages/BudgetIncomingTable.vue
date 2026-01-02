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
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import InputError from '@/components/InputError.vue';
    import { Button } from '@/components/ui/button';
    import { onMounted, ref} from "vue";
    import { LoaderCircle } from 'lucide-vue-next';
    import DropDown from "@/components/DropDown.vue";
    import axios from "axios";
    import { Calendar } from "jsuites/vue";
    import 'jsuites/dist/jsuites.css'

    const props = defineProps<{
        typeOfObject: string[];
        frequencyofObject: string[];
        processing?: boolean;
        errors: Record<string, string>;
        loading: boolean;
        error: string | null;
        addRowIncoming: (table: Element | null) => void;
    }>();

    const dataAvailableBudgetNames = ref<any[]>([])
    const dataNames = ref<any[]>([])
    const fetchedData = ref<any[]>([])
    const selected = ref<string | null>('')
    const currentYear = new Date(new Date().setFullYear(new Date().getFullYear())).getFullYear();
    const fiveYearsFromCurrentYear = new Date(new Date().setFullYear(new Date().getFullYear() + 5)).getFullYear();

   
/*************************************************fix display of date picker top month. might need to update date picker 
    document.addEventListener('change', () => {
        const dateControl = document.querySelector('input[type="date"]');
        if (!dateControl) return;
        const dateControlarray = dateControl.value.split("-");
        MonthPicker.value = dateControlarray[1] + '/' + dateControlarray[0];
        console.log(dateControl); // prints "MM/YYYY"
    });

*/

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
            props.addRowIncoming(table);
        }
    });

    // add to utility file later
    async function fetchAvailableBudgetNamesAndDates() {
        props.loading = true
        props.error = null
        try {
            const response = await axios.get('getAvailableBudgetDates')
            fetchedData.value = response.data.data ?? []
        } catch (err: unknown) {
            props.error = err instanceof Error ? err.message : String(err)
        } finally {
            props.loading = false
        }
        for(let x = 0; x < fetchedData.value.length; x++){
            if(!dataAvailableBudgetNames.value.includes(fetchedData.value[x]['name'])){
                dataAvailableBudgetNames.value.push(fetchedData.value[x]['name'])
            }
        }
        dataNames.value = [...dataAvailableBudgetNames.value];
    }
    
/** functions loaded when the page loads */
    onMounted(async () => {
        fetchAvailableBudgetNamesAndDates();
    })
</script>

<template>
    <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <div class="container py-5 mx-auto">
            <div>
                Income page. Add all your incomes here. Enter the name, select the category, enter the amount. you can all as many income base entries as you want/need.
            </div>
        </div>
        <div class="container py-5 mx-auto">
            Create a new Budget Name
            <Input
                id="NameofBudget"
                type="text"
                autofocus
                :tabindex="1"
                autocomplete="NameofBudget"
                name="NameofBudget"
                placeholder="Name of Budget"
                class="mt-2"
                v-model="selected"
            />
            <InputError :message="errors.NameofBudget" />
            Or select from existing budget names:
            <DropDown 
                :data="dataNames" 
                idAndName="dataAvailableBudgetNames"
                placeholder="Select a budget name"
                v-model="selected"
            />
        </div>
        <div class="container py-5 mx-auto">
            Selected date is 
            <input 
                id="MonthPicker" 
                type="date" 
                required 
                autofocus
                tabindex="4" 
                autocomplete="MonthPicker" 
                name="MonthPicker"
                :min="currentYear + '-01-01'"
                :max="fiveYearsFromCurrentYear + '-12-31'"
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
        </div>
    </div>
    <Table id="incomeTable" class="incomeTable">
        <TableHeader>
            <TableHead>
                <TableCell><Label for="NameofIncome">Name of Income</Label></TableCell>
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
        </TableHeader>
        <TableBody>
            <TableRow>
                <TableCell>
                    <Input
                        id="NameofIncoming"
                        type="text"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="NameofIncome"
                        name="NameofIncome"
                        placeholder="Name of Income"
                        
                    />
                    <InputError :message="errors?.NameofIncome" />
                </TableCell>
                <TableCell>
                    <DropDown 
                        :data="props.typeOfObject" 
                        idAndName="TypeofIncome"
                        placeholder="Select a Type"
                    />
                    <InputError :message="errors.TypeofIncome" />
                </TableCell>
                <TableCell>
                    <DropDown 
                        :data="props.frequencyofObject" 
                        idAndName="FrequencyofIncome"
                        placeholder="Select a Frequency"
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