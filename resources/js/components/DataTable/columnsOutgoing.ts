import { h } from 'vue'
import { ColumnDef } from '@tanstack/vue-table'
import DropdownAction from '@/components/DataTable/data-table-dropdown.vue'
import { ArrowUpDown, ChevronDown } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Checkbox } from '@/components/ui/checkbox'

export const columnsOutgoing: ColumnDef<DataTableColumnOutgoing>[] = [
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
        accessorKey: 'nameofOutgoing',
        header: ({ column }) => {
            return h(Button, {
                variant: 'ghost',
                onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
            }, () => ['Name', h(ArrowUpDown, { class: 'ml-2 h-4 w-4' })])
        },
        cell: ({ row }) => h('div', { class: 'lowercase text-left font-medium' }, String(row.getValue('nameofOutgoing'))),
    },
    {
        accessorKey: 'typeofOutgoing',
        header: () => h('div', { class: 'text-left' }, 'Type'),
        cell: ({ row }) => {
            const typeofOutgoing = String(row.getValue('typeofOutgoing'))
            return h('div', { class: 'text-left font-medium' }, typeofOutgoing)
        },
    },
    {
        accessorKey: 'frequencyofOutgoing',
        header: () => h('div', { class: 'text-left' }, 'Frequency'),
        cell: ({ row }) => {
            const frequencyofOutgoing = String(row.getValue('frequencyofOutgoing'))
            return h('div', { class: 'text-left font-medium' }, frequencyofOutgoing)
        },
    },
    {
        accessorKey: 'amountofOutgoing',
        header: () => h('div', { class: 'text-left' }, 'Amount'),
        cell: ({ row }) => {
            const amountofOutgoing = Number.parseFloat(row.getValue('amountofOutgoing'))
            const formatted = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
            }).format(amountofOutgoing)

            return h('div', { class: 'text-left font-medium' }, formatted)
        },
    },
    {
        accessorKey: 'dueDate',
        header: () => h('div', { class: 'text-left' }, 'Due Date'),
        cell: ({ row }) => {
            const dueDate = String(row.getValue('dueDate'))
            return h('div', { class: 'text-left font-medium' }, dueDate)
        },
    },
    {
        accessorKey: 'datePaid',
        header: () => h('div', { class: 'text-left' }, 'Date Paid'),
        cell: ({ row }) => {
            const datePaid = String(row.getValue('datePaid'))
            return h('div', { class: 'text-left font-medium' }, datePaid)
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