import { Button } from '@/components/ui/button';
import { ColumnDef } from '@tanstack/vue-table';
import { ArrowUpDown } from 'lucide-vue-next';
import { h } from 'vue';

export const columnsOutgoing: ColumnDef<DataTableColumnOutgoing>[] = [
    /*************************future feature update - action dropdown at the end of table row? ******************************************************/
    {
        accessorKey: 'nameofOutgoing',
        header: ({ column }) => {
            return h(
                Button,
                {
                    variant: 'ghost',
                    onClick: () =>
                        column.toggleSorting(column.getIsSorted() === 'asc'),
                },
                () => ['Name', h(ArrowUpDown, { class: 'ml-2 h-4 w-4' })],
            );
        },
        cell: ({ row }) =>
            h(
                'div',
                { class: 'lowercase text-left font-medium w-[115px] break-words whitespace-normal' },
                String(row.getValue('nameofOutgoing')),
            ),
    },
    {
        accessorKey: 'typeofOutgoing',
        header: () => h('div', { class: 'text-left' }, 'Type'),
        cell: ({ row }) => {
            const typeofOutgoing = String(row.getValue('typeofOutgoing'));
            return h('div', { class: 'text-left font-medium w-[100px] truncate' }, typeofOutgoing);
        },
    },
    {
        accessorKey: 'frequencyofOutgoing',
        header: () => h('div', { class: 'text-left' }, 'Frequency'),
        cell: ({ row }) => {
            const frequencyofOutgoing = String(
                row.getValue('frequencyofOutgoing'),
            );
            return h(
                'div',
                { class: 'text-left font-medium w-[100px] truncate' },
                frequencyofOutgoing,
            );
        },
    },
    {
        accessorKey: 'amountofOutgoing',
        header: () => h('div', { class: 'text-left' }, 'Amount'),
        cell: ({ row }) => {
            const amountofOutgoing = Number.parseFloat(
                row.getValue('amountofOutgoing'),
            );
            const formatted = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
            }).format(amountofOutgoing);

            return h('div', { class: 'text-left font-medium' }, formatted);
        },
    },
    {
        accessorKey: 'dueDate',
        header: () => h('div', { class: 'text-left' }, 'Due Date'),
        cell: ({ row }) => {
            const dueDate = String(row.getValue('dueDate'));
            const formatted = formatDate(dueDate);
            return h('div', { class: 'text-left font-medium w-[85px]' }, formatted);
        },
    },
    {
        accessorKey: 'datePaid',
        header: () => h('div', { class: 'text-left' }, 'Date Paid'),
        cell: ({ row }) => {
            const datePaid = String(row.getValue('datePaid'));
            const formatted = formatDate(datePaid);
            return h('div', { class: 'text-left font-medium text-left font-medium w-[85px]' }, formatted);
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
];

function formatDate(dateString: string) {
  const date = new Date(dateString);
  return date.toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric"
  }).replace(',','');
}
