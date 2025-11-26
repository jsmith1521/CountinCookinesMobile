<script setup lang="ts">
    import {
        TableRow,
        TableCell,
    } from '@/components/ui/table';
    import { Input } from '@/components/ui/input';
    import { Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue, } from "@/components/ui/select";
    import { Button } from '@/components/ui/button';    

    interface Errors {
        [key: string]: string | undefined;
    }

    const props = defineProps<{
        errors?: Errors;
        typeOfObject?: Record<string, string>;
        frequencyofObject?: Record<string, string>;
        processing?: boolean;
    }>();
</script>
<template>
    <TableRow id="rowToCopy">
        <TableCell>
            <Input
                id="NameofIncome"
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
            <Select id="TypeofIncome" >
                <SelectTrigger class="w-[180px]">
                    <SelectValue placeholder="Select a Type" />
                </SelectTrigger>
                <SelectContent>
                    <SelectGroup>
                        <SelectLabel></SelectLabel>
                        <SelectItem
                            v-for="(typeValue, typeKey) in props.typeOfObject"
                            :key="typeKey"
                            :value="typeValue"
                        >{{ typeKey }}</SelectItem>
                    </SelectGroup>
                </SelectContent>
            </Select>
            <InputError :message="errors?.TypeofIncome" />
        </TableCell>
        <TableCell>
            <Select id="FrequencyofIncome">
                <SelectTrigger class="w-[180px]">
                    <SelectValue placeholder="Select a Frequency" />
                </SelectTrigger>
                <SelectContent>
                    <SelectGroup>
                        <SelectLabel></SelectLabel>
                        <SelectItem
                            v-for="(freqValue, freqKey) in props.frequencyofObject"
                            :key="freqKey"
                            :value="freqValue"
                        >{{ freqKey }}</SelectItem>
                    </SelectGroup>
                </SelectContent>
            </Select>
            <InputError :message="errors?.FrequencyofIncome" />
        </TableCell>
        <TableCell class="w-[180px]">
            <Input
                id="AmountofIncome"
                type="text"
                required
                :tabindex="4"
                autocomplete="AmountofIncome"
                name="AmountofIncome"
                placeholder="Amount"
            />
            <InputError :message="errors?.AmountofIncome" />
        </TableCell>
        <TableCell>
            <Button
                type="button"
                class="mt-2 w-full"
                tabindex="5"
                :disabled="processing"
                data-test="delete-row-button"
            >
                Delete Row
            </Button>
        </TableCell>
    </TableRow>
</template>