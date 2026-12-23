<script setup lang="ts">
import { ref, watch, defineProps, defineEmits } from 'vue'
import type { DateValue } from '@internationalized/date'
import { DateFormatter, getLocalTimeZone, today, parseDate } from '@internationalized/date'

import { CalendarIcon } from '@lucide/vue'
import { cn } from '@/lib/utils'
import { Button } from '@/components/ui/button'
import { Calendar } from '@/components/ui/calendar'
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from './ui/popover'

const props = defineProps<{
    id?: string
    name?: string
    modelValue?: DateValue | null
    required?: boolean
    width?: string
}>()

const emit = defineEmits<{
    'update:modelValue': [value: DateValue | null]
}>()

const date = ref(normalizeDate(props.modelValue) ?? null)

watch(
    () => props.modelValue,
    (newVal: DateValue | null | undefined) => {
        date.value = newVal ?? null
    }
)

watch(date, (newVal: DateValue | null) => {
    emit('update:modelValue', newVal)
})

const defaultPlaceholder = today(getLocalTimeZone())

const df = new DateFormatter('en-US', {
    dateStyle: 'long',
})

function normalizeDate(value: any) {
    if (!value) return null

    // Already a CalendarDate
    if (typeof value === "object" && "calendar" in value) {
        return value
    }

    // Convert "2026-10-14" → CalendarDate
    if (typeof value === "string") {
        console.log(parseDate(value))
        return parseDate(value)
    }

    // Convert JS Date → CalendarDate
    if (value instanceof Date) {
        return parseDate(value.toISOString().split("T")[0])
    }

    return null
}

const isOpen = ref(false)

function toggleOpen() {
    isOpen.value = !isOpen.value
}

function closePopover() {
    isOpen.value = false
}
</script>

<template>
    <Popover :id="props.id" :name="props.name"  :open="isOpen" @update:open="toggleOpen">
        <PopoverTrigger as-child>
            <Button :id="props.id" variant="outline"
                :class="cn(props.width ?? 'w-[240px]', ' justify-start text-left font-normal', !date && 'text-muted-foreground')">
                <CalendarIcon />
                {{ date ? df.format(date.toDate(getLocalTimeZone())) : "Pick a date" }}
            </Button>
        </PopoverTrigger>
        <PopoverContent :id="`${props.id}-content`" class="w-auto p-0" align="start">
            <Calendar :id="`${props.id}-calendar`" v-model="date" :default-placeholder="defaultPlaceholder" layout="month-and-year" initial-focus
                @update:model-value="closePopover"
            />
        </PopoverContent>
    </Popover>
</template>
