<script setup lang="ts">
import { defineProps } from 'vue';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { typeOfOutgoingObject, frequencyOfObject } from '@/lib/utils';
import { BxPlus, MdRoundDeleteForever } from '@kalimahapps/vue-icons';
import DatePicker from '@/components/DatePicker.vue';

const props = defineProps<{
    processing?: boolean;
    errors: Record<string, string>;
    currentYear: number;
    fiveYearsFromCurrentYear: number;
    budgetDate: string;
    NameofBudget: string;
    addRowOutgoing: (table: HTMLElement | null) => void;
    copyData?: any;
    deleteRowOutgoing: (e: Event) => void;
}>();
</script>

<template>
    <div>
        <div class="grid auto-rows-min gap-4 md:grid-cols-1">
            <div class="mx-auto py-5 text-center">
                <div class="font-semibold text-lg">Outgoing</div>
                <br>
                <div>
                    Add and manage all outgoing expenses for your selected budget.
                    Enter a name, choose a category, set the frequency, and specify
                    the amount. You can create as many outgoing entries as needed
                    to accurately reflect your monthly spending.
                </div>
                <br>
                <div>Budget Name: {{ props.NameofBudget }}</div>
                <div>Selected Date: {{ props.budgetDate }}</div>
            </div>
        </div>
        <div class="mx-auto py-5 text-center" v-if="copyData && copyData.length > 0">
            <div class="font-semibold text-lg">Copied Outgoing Entries</div>
            <br>
            <div>
                These outgoing expenses were copied from the budget you selected to copy earlier and appears here
                automatically.
                Review each entry and make any adjustments needed for this budgeting period.
                You can add new entries or update existing categories, frequencies, amounts, and dates before saving.
            </div>
        </div>
        <template v-if="copyData && copyData.length > 0">
            <div id="Outgoing-container" v-for="(value, key) in copyData" :key="key"
                class="border border-white rounded-md p-4 m-[10px] flex flex-col gap-4">
                <MdRoundDeleteForever @click="deleteRowOutgoing" style="float:right"
                    class="flex items-center gap-2 cursor-pointer" />

                <div class="flex items-center gap-3">
                    <Label for="NameofOutgoing" class="w-18">Name:</Label>
                    <Input id="NameofOutgoing" type="text" required autocomplete="NameofOutgoing" name="NameofOutgoing"
                        placeholder="Name" class="flex-1 min-w-0 h-9 text-sm" v-model="value.nameofOutgoing" />
                </div>
                <InputError :message="errors?.NameofOutgoing" />
                <div class="flex items-center gap-3">
                    <Label for="TypeofOutgoing" class="w-18">Type:</Label>
                    <Select class="w-64" v-model="value.typeofOutgoing">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="TypeofOutgoing">
                            <SelectValue placeholder="Select a type" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Type</SelectLabel>
                                <SelectItem v-for="row in typeOfOutgoingObject" :key="row" :value="row">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.TypeofOutgoing" />
                <div class="flex items-center gap-3">
                    <Label for="FrequencyofOutgoing" class="w-18">Frequency:</Label>
                    <Select v-model="value.frequencyofOutgoing">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="FrequencyofOutgoing">
                            <SelectValue placeholder="Select a frequency" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Frequency</SelectLabel>
                                <SelectItem v-for="row in frequencyOfObject" :key="row" :value="row">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.FrequencyofOutgoing" />
                <div class="flex items-center gap-3">
                    <Label for="AmountofOutgoing" class="w-18">Amount:</Label>
                    <Input id="AmountofOutgoing" type="text" required autocomplete="AmountofOutgoing"
                        name="AmountofOutgoing" placeholder="Amount" class="flex-1 min-w-0 h-9 text-sm"
                        v-model="value.amountofOutgoing" />
                </div>
                <InputError :message="errors.AmountofOutgoing" />
                <div class="flex items-center gap-3">
                    <Label for="DueDate" class="w-18">Due Date:</Label>
                    <DatePicker width="flex-1 min-w-0 h-9 text-sm" id="DueDate" v-model="value.dueDate" required />
                </div>
                <InputError :message="errors.dueDate" />

                <div class="flex items-center gap-3">
                    <Label for="DatePaid" class="w-18">Date Paid:</Label>
                    <DatePicker width="flex-1 min-w-0 h-9 text-sm" id="DatePaid" v-model="value.datePaid" required />
                </div>
                <InputError :message="errors.datePaid" />
            </div>
        </template>
        <template v-else>
            <div id="Outgoing-container" class="border border-white rounded-md p-4 m-[10px] flex flex-col gap-4">
                <MdRoundDeleteForever @click="deleteRowOutgoing" style="float:right"
                    class="flex items-center gap-2 cursor-pointer" />

                <div class="flex items-center gap-3">
                    <Label for="NameofOutgoing" class="w-18">Name:</Label>
                    <Input id="NameofOutgoing" type="text" required autocomplete="NameofOutgoing" name="NameofOutgoing"
                        placeholder="Name" class="flex-1 min-w-0 h-9 text-sm" />
                </div>
                <InputError :message="errors?.NameofOutgoing" />

                <div class="flex items-center gap-3">
                    <Label for="TypeofOutgoing" class="w-18">Type:</Label>
                    <Select class="w-64">
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="TypeofOutgoing">
                            <SelectValue placeholder="Select a type" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Type:</SelectLabel>
                                <SelectItem v-for="row in typeOfOutgoingObject" :key="row" :value="row">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.TypeofOutgoing" />

                <div class="flex items-center gap-3">
                    <Label for="FrequencyofOutgoing" class="w-18">Frequency:</Label>
                    <Select>
                        <SelectTrigger class="flex-1 min-w-0 h-9 text-sm" id="FrequencyofOutgoing">
                            <SelectValue placeholder="Select a frequency" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectGroup>
                                <SelectLabel>Frequency:</SelectLabel>
                                <SelectItem v-for="row in frequencyOfObject" :key="row" :value="row">
                                    {{ row }}
                                </SelectItem>
                            </SelectGroup>
                        </SelectContent>
                    </Select>
                </div>
                <InputError :message="errors.FrequencyofOutgoing" />

                <div class="flex items-center gap-3">
                    <Label for="AmountofOutgoing" class="w-18">Amount:</Label>
                    <Input id="AmountofOutgoing" type="text" required autocomplete="AmountofOutgoing"
                        name="AmountofOutgoing" placeholder="Amount" class="flex-1 min-w-0 h-9 text-sm" />
                </div>
                <InputError :message="errors.AmountofOutgoing" />
                <div class="flex items-center gap-3">
                    <Label for="DueDate" class="w-18">Due Date:</Label>
                    <DatePicker width="flex-1 min-w-0 h-9 text-sm" id="DueDate" name="DueDate" required />
                </div>
                <InputError :message="errors.dueDate" />

                <div class="flex items-center gap-3">
                    <Label for="DatePaid" class="w-18">Date Paid:</Label>
                    <DatePicker width="flex-1 min-w-0 h-9 text-sm" id="DatePaid" name="DatePaid" required />
                </div>
                <InputError :message="errors.datePaid" />
            </div>
        </template>
        <div id="addRowOutgoing" @click="addRowOutgoing($event.currentTarget)"
            class="flex items-center gap-2 text-green-600 cursor-pointer" data-test="delete-row-button">
            <BxPlus /> Add New Entry
        </div>
    </div>
</template>