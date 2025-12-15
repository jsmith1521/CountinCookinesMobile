<script setup lang="ts" generic="TData, TValue">
import { 
    ColumnDef, 
    SortingState, 
    ColumnFiltersState,
    VisibilityState,
    useVueTable,
} from '@tanstack/vue-table'
import { Input } from '@/components/ui/input'
import { ref, computed, inject } from 'vue'
import {
  FlexRender,
  getCoreRowModel,
  getPaginationRowModel,
  getSortedRowModel,
  getFilteredRowModel,
} from '@tanstack/vue-table'
import { valueUpdater } from '@/components/DataTable/utils'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { Button } from '@/components/ui/button'
import { LoaderCircle } from 'lucide-vue-next';
import Pagination from '@/components/DataTable/pagination.vue';
import type { VueCookies } from 'vue-cookies/types/vue-cookies';

const props = defineProps<{
    columns: ColumnDef<TData, TValue>[]
    data: TData[]
    processing?: boolean
    showEditButton?: boolean
    showSearchInput?: boolean
}>()

// console.log('DataTable props data:', props.data);
const columnSearchName = computed(() => ((props.columns[0] as any)?.accessorKey === 'nameofIncome' ? 'nameofIncome' : 'nameofOutgoing'))
const $cookies = inject<VueCookies>('$cookies'); 
const INITIAL_PAGE_INDEX = 0
const goToPageNumber = ref(INITIAL_PAGE_INDEX + 1)
const sorting = ref<SortingState>([])
const columnFilters = ref<ColumnFiltersState>([])
const columnVisibility = ref<VisibilityState>({})
const rowSelection = ref({})
const table = useVueTable({
    get data() { return props.data },
    get columns() { return props.columns },
    getCoreRowModel: getCoreRowModel(),
    getPaginationRowModel: getPaginationRowModel(),
    getSortedRowModel: getSortedRowModel(),
    onSortingChange: (updaterOrValue: any) => valueUpdater(updaterOrValue, sorting),
    onColumnFiltersChange: (updaterOrValue: any) => valueUpdater(updaterOrValue, columnFilters),
    getFilteredRowModel: getFilteredRowModel(),
    onColumnVisibilityChange: (updaterOrValue: any) => valueUpdater(updaterOrValue, columnVisibility),
    onRowSelectionChange: (updaterOrValue: any) => valueUpdater(updaterOrValue, rowSelection),
    state: {
        get sorting() { return sorting.value },
        get columnFilters() { return columnFilters.value },
        get columnVisibility() { return columnVisibility.value },
        get rowSelection() { return rowSelection.value },
    },
})

function handleGoToPage(e: any) {
    if(Number(e.target.value) <= table.getPageCount()){
        table.getPageCount()
        const page = e.target.value ? Number(e.target.value) - 1 : 0
        goToPageNumber.value = page + 1
        table.setPageIndex(page)
    }
}

function goToEditPage() {
    const budgetName = document.getElementById('vue-select-dataAvailableBudgetNames-combobox')?.innerText;
    const budgetDate = document.getElementById('showDataAvailableBudgetDates')?.innerText;
    if ((props.columns[0] as any)?.accessorKey === 'nameofIncome') {
        $cookies?.set('action', 'incoming');
    } else {
        $cookies?.set('action', 'outgoing');
    }
    $cookies?.set('budgetName', {budgetName: budgetName});
    $cookies?.set('budgetDate', {budgetDate: budgetDate});
    window.location.assign("/editBudget");
}
</script>
<template>
    <div class="flex items-center">
        <Input class="max-w-sm" placeholder="Filter name..." v-if="showSearchInput"
            :model-value="table.getColumn(columnSearchName)?.getFilterValue() as string"
            @update:model-value=" table.getColumn(columnSearchName)?.setFilterValue($event)" />
        <Button
            type="text"
            class="mt-2 w-22 ml-auto"
            tabindex="7"
            :disabled="processing"
            data-test="edit-budget-button"
            @click="goToEditPage"
            v-if="showEditButton && props.data.length"
        >
            <LoaderCircle
                v-if="processing"
                class="h-4 w-4 animate-spin"
            />
            Edit Budget
        </Button>
    </div>
    <div class="border rounded-md">
        <Table>
            <TableHeader>
                <TableRow v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id">
                <TableHead v-for="header in headerGroup.headers" :key="header.id">
                    <FlexRender
                    v-if="!header.isPlaceholder" :render="header.column.columnDef.header"
                    :props="header.getContext()"
                    />
                </TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <template v-if="table.getRowModel().rows?.length">
                    <TableRow v-for="row in table.getRowModel().rows" :key="row.id"  :data-state="row.getIsSelected() ? 'selected' : undefined">
                        <TableCell v-for="cell in row.getVisibleCells()" :key="cell.id" :name="cell.column.id">
                        <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                        </TableCell>
                    </TableRow>
                </template>
                <template v-else>
                    <TableRow>
                        <TableCell :colspan="columns.length" class="h-24 text-center">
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