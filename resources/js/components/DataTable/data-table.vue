<script setup lang="ts" generic="TData, TValue">
import Pagination from '@/components/DataTable/pagination.vue';
import { valueUpdater } from '@/components/DataTable/utils';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'
import {
    ColumnDef,
    ColumnFiltersState,
    FlexRender,
    SortingState,
    VisibilityState,
    getCoreRowModel,
    getFilteredRowModel,
    getPaginationRowModel,
    getSortedRowModel,
    useVueTable,
} from '@tanstack/vue-table';
import { LoaderCircle } from 'lucide-vue-next';
import { computed, inject, ref } from 'vue';
import type { VueCookies } from 'vue-cookies/types/vue-cookies';
import {numberofDaysObject} from '@/lib/utils'

const props = defineProps<{
    columns: ColumnDef<TData, TValue>[];
    data: TData[];
    processing?: boolean;
    showEditButton?: boolean;
    showSearchInput?: boolean;
    showSelectInput?: boolean;
    showGoButton?: boolean;
    searchName?: string;
    budgeName?: string;
    budgeDate?: string;
    updatDaysCount?: (days: string) => void;
}>();
const columnSearchName = computed(() => {
    if(props.searchName){
        return props.searchName;
    } else {
        return (props.columns[0] as any)?.accessorKey === 'nameofIncome'
            ? 'nameofIncome'
            : 'nameofOutgoing';
    }
});

const $cookies = inject<VueCookies>('$cookies');
const INITIAL_PAGE_INDEX = 0;
const goToPageNumber = ref(INITIAL_PAGE_INDEX + 1);
const sorting = ref<SortingState>([]);
const columnFilters = ref<ColumnFiltersState>([]);
const columnVisibility = ref<VisibilityState>({});
const rowSelection = ref({});
const table = useVueTable({
    get data() {
        return props.data;
    },
    get columns() {
        return props.columns;
    },
    getCoreRowModel: getCoreRowModel(),
    getPaginationRowModel: getPaginationRowModel(),
    getSortedRowModel: getSortedRowModel(),
    onSortingChange: (updaterOrValue: any) =>
        valueUpdater(updaterOrValue, sorting),
    onColumnFiltersChange: (updaterOrValue: any) =>
        valueUpdater(updaterOrValue, columnFilters),
    getFilteredRowModel: getFilteredRowModel(),
    onColumnVisibilityChange: (updaterOrValue: any) =>
        valueUpdater(updaterOrValue, columnVisibility),
    onRowSelectionChange: (updaterOrValue: any) =>
        valueUpdater(updaterOrValue, rowSelection),
    state: {
        get sorting() {
            return sorting.value;
        },
        get columnFilters() {
            return columnFilters.value;
        },
        get columnVisibility() {
            return columnVisibility.value;
        },
        get rowSelection() {
            return rowSelection.value;
        },
    },
});

function goToEditPage() {
    const budgetName = props.budgeName;
    const budgetDate = props.budgeDate;
    if ((props.columns[0] as any)?.accessorKey === 'nameofIncome') {
        $cookies?.set('action', 'incoming');
    } else {
        $cookies?.set('action', 'outgoing');
    }
    $cookies?.set('budgetName', { budgetName: budgetName });
    $cookies?.set('budgetDate', { budgetDate: budgetDate });
    window.location.assign('/editBudget');
}
</script>
<template>
    <div class="flex items-center">
        <Input
            class="max-w-sm"
            style="margin-bottom: 10px; margin-top: 10px;"
            placeholder="Filter..."
            v-if="showSearchInput"
            :model-value="
                table.getColumn(columnSearchName)?.getFilterValue() as string
            "
            @update:model-value="
                table.getColumn(columnSearchName)?.setFilterValue($event)
            "
        />
        <div class="flex items-center gap-3 w-130 ml-3 mr-3">
            <Select v-if="showSelectInput" class="w-full">
                <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="numberOfDays">
                    <SelectValue placeholder="Select a Number of Days" />
                </SelectTrigger>
                <SelectContent>
                    <SelectGroup>
                        <SelectLabel class="flex items-center">Number of Days</SelectLabel>
                        <div class="flex-1 min-w-0">
                            <SelectItem v-for="row in numberofDaysObject" :key="row" :value="row">
                                {{ row }}
                            </SelectItem>
                        </div>
                    </SelectGroup>
                </SelectContent>
            </Select>
            <Button 
                type="text" 
                class="mt-2 ml-auto w-22 cursor-pointer" 
                style="margin-bottom: 10px; margin-top: 10px;" 
                tabindex="7"
                :disabled="processing" 
                data-test="edit-budget-button" 
                @click="updatDaysCount"
                v-if="showGoButton"
            >
                <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                Go
            </Button>
        </div>
        <Button
            type="text"
            class="mt-2 ml-auto w-22 cursor-pointer"
            style="margin-bottom: 10px; margin-top: 10px;"
            tabindex="7"
            :disabled="processing"
            data-test="edit-budget-button"
            @click="goToEditPage"
            v-if="showEditButton && props.data.length"
        >
            <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
            Edit Budget
        </Button>
    </div>
    <div class="rounded-md border">
        <Table>
            <TableHeader>
                <TableRow
                    v-for="headerGroup in table.getHeaderGroups()"
                    :key="headerGroup.id"
                >
                    <TableHead
                        v-for="header in headerGroup.headers"
                        :key="header.id"
                    >
                        <FlexRender
                            v-if="!header.isPlaceholder"
                            :render="header.column.columnDef.header"
                            :props="header.getContext()"
                        />
                    </TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <template v-if="table.getRowModel().rows?.length">
                    <TableRow
                        v-for="row in table.getRowModel().rows"
                        :key="row.id"
                        :data-state="
                            row.getIsSelected() ? 'selected' : undefined
                        "
                    >
                        <TableCell
                            v-for="cell in row.getVisibleCells()"
                            :key="cell.id"
                            :name="cell.column.id"
                        >
                            <FlexRender
                                :render="cell.column.columnDef.cell"
                                :props="cell.getContext()"
                            />
                        </TableCell>
                    </TableRow>
                </template>
                <template v-else>
                    <TableRow>
                        <TableCell
                            :colspan="columns.length"
                            class="h-24 text-center"
                        >
                            No results.
                        </TableCell>
                    </TableRow>
                </template>
            </TableBody>
        </Table>
    </div>
    <Pagination
        :table="table"
        :goToPageNumber="goToPageNumber"
        :handleGoToPage="handleGoToPage"
        :processing="props.processing"
    />
</template>
