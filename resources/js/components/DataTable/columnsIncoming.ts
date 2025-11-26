import { h } from 'vue'
import { ColumnDef } from '@tanstack/vue-table'
import DropdownAction from '@/components/DataTable/data-table-dropdown.vue'
import { ArrowUpDown, ChevronDown } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Checkbox } from '@/components/ui/checkbox'

export const columnsIncoming: ColumnDef<DataTableColumnIncoming>[] = [
        /*************************future feature update - action dropdown at the end of table row? ******************************************************/
    //  {
    //     id: 'select',
    //     header: ({ table }) => h(Checkbox, {
    //         'modelValue': table.getIsAllPageRowsSelected(),
    //         'onUpdate:modelValue': (value: boolean) => table.toggleAllPageRowsSelected(!!value),
    //         'ariaLabel': 'Select all',
    //     }),
    //     cell: ({ row }) => h(Checkbox, {
    //         'modelValue': row.getIsSelected(),
    //         'onUpdate:modelValue': (value: boolean) => row.toggleSelected(!!value),
    //         'ariaLabel': 'Select row',
    //     }),
    //     enableSorting: false,
    //     enableHiding: false,
    // },
    {
        accessorKey: 'nameofIncome',
        header: ({ column }) => {
            return h(Button, {
                variant: 'ghost',
                onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
            }, () => ['Name', h(ArrowUpDown, { class: 'ml-2 h-4 w-4' })])
        },
        cell: ({ row }) => h('div', { class: 'lowercase text-left font-medium' }, String(row.getValue('nameofIncome'))),
    },
    {
        accessorKey: 'typeofIncome',
        header: () => h('div', { class: 'text-left' }, 'Type'),
        cell: ({ row }) => {
            const typeofIncome = String(row.getValue('typeofIncome'))
            return h('div', { class: 'text-left font-medium' }, typeofIncome)
        },
    },
    {
        accessorKey: 'frequencyofIncome',
        header: () => h('div', { class: 'text-left' }, 'Frequency'),
        cell: ({ row }) => {
            const frequencyofIncome = String(row.getValue('frequencyofIncome'))
            return h('div', { class: 'text-left font-medium' }, frequencyofIncome)
        },
    },
    {
        accessorKey: 'amountofIncome',
        header: () => h('div', { class: 'text-left' }, 'Amount'),
        cell: ({ row }) => {
            const amountofIncome = Number.parseFloat(row.getValue('amountofIncome'))
            const formatted = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
            }).format(amountofIncome)

            return h('div', { class: 'text-left font-medium' }, formatted)
        },
    },

        /*************************future feature update - action dropdown at the end of table row? ******************************************************/
    // {
    //     id: 'actions',
    //     enableHiding: false,
    //     cell: ({ row }) => {
    //         const dateTable = row.original

    //         return h('div', { class: 'relative' }, h(DropdownAction, {
    //             dateTable,
    //         }))
    //     },
    // },
]