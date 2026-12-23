import { Button } from '@/components/ui/button';
import { ColumnDef } from '@tanstack/vue-table';
import { ArrowUpDown } from 'lucide-vue-next';
import {Checkbox} from '@/components/ui/checkbox';
import { h, render } from 'vue';
import Accordion from '@/components/Accordion.vue'
import {pfcTaxonomy} from '@/lib/utils'

type DataTableColumnTransactions = {
    date: string;
    account_name: string;
    name: string;
    payment_channel: string;
    amount: number;
    iso_currency_code?: string;
    personal_finance_category?: {
        detailed?: string;
    };
};

export const columnsTransactions: ColumnDef<DataTableColumnTransactions>[] = [
    {
        accessorKey: 'date',
        header: ({ column }) => {
            return h(
                Button,
                {
                    variant: 'ghost',
                    onClick: () =>
                        column.toggleSorting(column.getIsSorted() === 'asc'),
                },
                () => ['Date', h(ArrowUpDown, { class: 'ml-2 h-4 w-4' })],
            );
        },
        cell: ({ row }) =>
            h(
                'div',
                { class: 'lowercase text-left font-medium' },
                String(row.getValue('date')),
            ),
    },
    {
        accessorKey: 'account_name',
        header: () => h('div', { class: 'text-left' }, 'Account Name'),
        cell: ({ row }) => {
            const accountName = String(row.getValue('account_name'));
            return h('div', { class: 'text-left font-medium' }, accountName);
        },
    },
    {
        accessorKey: 'name',
        header: () => h('div', { class: 'text-left' }, 'Description'),
        cell: ({ row }) => {
            const name = String(
                row.getValue('name'),
        );
        const AccordionComponent = h(Accordion, {
            data: [row],
            dataName: name,
        })
            return h('div', { class: 'text-left font-medium' }, AccordionComponent);
        },
    },
    {
        accessorKey: 'payment_channel',
        header: () => h('div', { class: 'text-left' }, 'Category'),
        cell: ({ row }) => {
            const payment_channel = String(
                row.getValue('payment_channel'),
            );
            return h('div', { class: 'text-left font-medium' }, payment_channel);
        },
    },
    {
        accessorKey: 'amount',
        header: () => h('div', { class: 'text-left' }, 'Amount'),
        cell: ({ row }) => {
            const amount = Number(row.getValue('amount') || 0);
            const currency = row.original.iso_currency_code || 'USD';
            return h('div', { class: 'text-left font-medium' }, '$' + Math.abs(amount).toFixed(2) + ' ' + currency);
        },
    },
    {
        accessorKey: 'type',
        header: () => h('div', { class: 'text-left' }, 'Type'),
        cell: ({ row }) => {
           const category = row.original.personal_finance_category || { detailed: 'OTHER_OTHER' };
            const detailed = category.detailed as keyof typeof pfcTaxonomy;
            const Type = pfcTaxonomy[detailed] || 'Unknown';
            return h('div', { class: 'text-left font-medium' }, Type);
        },
    },
];
