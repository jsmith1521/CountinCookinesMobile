<script setup lang="ts">
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { timeZoneGroups } from "@/lib/utils"
</script>

<template>
    <Select>
        <SelectTrigger class="w-[577px]">
            <SelectValue placeholder="Select a timezone" />
        </SelectTrigger>
        <SelectContent>
            <SelectGroup v-for="(object) in timeZoneGroups" :key="object.label">
                <SelectLabel>{{object.label}}</SelectLabel>
                <SelectItem v-for="item in object.items" 
                    :key="item.value" 
                    :value="item.value"
                >
                    {{ item.label }}
                </SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>
</template>