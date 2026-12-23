<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { defineProps } from 'vue';
const props = defineProps<{
    data: any[];
    idAndName?: string;
    placeholder?: string;
    selected?: any;
    required?: any;
}>();

const click = (e: Event) => {
    const value = (e.target as HTMLElement).innerHTML;
    const el = document.getElementById(props.idAndName ?? '');
    if (
        el instanceof HTMLInputElement ||
        el instanceof HTMLSelectElement ||
        el instanceof HTMLTextAreaElement
    ) {
        el.value = String(value ?? '');
    }
};
</script>
<template>
    <Select
        :id="props.idAndName"
        :name="props.idAndName"
        :model-value="props.selected"
        :required="props.required"
    >
        <SelectTrigger
            :id="props.idAndName + 'Trigger'"
            :name="props.idAndName + 'Trigger'"
        >
            <SelectValue
                :placeholder="props.placeholder ?? 'Select from menu'"
            />
        </SelectTrigger>
        <SelectContent @click="click">
            <SelectGroup>
                <SelectLabel>{{
                    props.placeholder ?? 'Select from menu'
                }}</SelectLabel>
                <SelectItem
                    v-for="(value, key) in props.data"
                    :key="key"
                    :value="value"
                    >{{ value }}</SelectItem
                >
            </SelectGroup>
        </SelectContent>
    </Select>
</template>
