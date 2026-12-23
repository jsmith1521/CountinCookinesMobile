import { Button } from '@/components/ui/button';
import { ColumnDef } from '@tanstack/vue-table';
import { ArrowUpDown } from 'lucide-vue-next';
import { h } from 'vue';

export const columnsAccounts: ColumnDef<DataTableColumnAccounts>[] = [
    /*************************future feature update - action dropdown at the end of table row? ******************************************************/
    {
        accessorKey: 'balances',
        header: () => h('div', { class: 'text-left' }, 'Balances'),
        cell: ({ row }) => {
            const balances = String(row.getValue('balances["available"]'));
            return h('div', { class: 'text-left font-medium' }, balances);
        },
    },
    {
        accessorKey: 'official_name',
        header: () => h('div', { class: 'text-left' }, 'Name'),
        cell: ({ row }) => {
            const official_name = String(row.getValue('official_name'));
            return h('div', { class: 'text-left font-medium' }, official_name);
        },
    },
    {
        accessorKey: 'subtype',
        header: () => h('div', { class: 'text-left' }, 'Sub type'),
        cell: ({ row }) => {
            const subtype = String(row.getValue('subtype'));
            return h('div', { class: 'text-left font-medium' }, subtype);
        },
    },
    {
        accessorKey: 'type',
        header: () => h('div', { class: 'text-left' }, 'Type'),
        cell: ({ row }) => {
            const type = String(row.getValue('type'));
            return h('div', { class: 'text-left font-medium' }, type);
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
