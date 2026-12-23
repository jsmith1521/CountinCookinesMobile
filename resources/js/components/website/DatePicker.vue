<script setup lang="ts">
import { ref, shallowRef, watch } from 'vue'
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
} from '@/components/ui/popover'

const props = defineProps<{
    id?: string
    name?: string
    modelValue?: DateValue | string | Date | null
    required?: boolean
    width?: string
}>()

const emit = defineEmits<{
    'update:modelValue': [value: DateValue | null]
}>()

const tz = getLocalTimeZone()
const minDate = today(tz)

function normalizeDate(value: unknown): DateValue | null {
    if (!value) return null

    if (typeof value === 'object' && value !== null && 'calendar' in value) {
        return value as DateValue
    }

    if (typeof value === 'string') {
        return parseDate(value.split('T')[0])
    }

    if (value instanceof Date && !Number.isNaN(value.getTime())) {
        const year = value.getFullYear()
        const month = String(value.getMonth() + 1).padStart(2, '0')
        const day = String(value.getDate()).padStart(2, '0')
        return parseDate(`${year}-${month}-${day}`)
    }

    return null
}

const selectedDate = shallowRef<DateValue | undefined>(
    props.modelValue !== undefined
        ? (normalizeDate(props.modelValue) ?? undefined)
        : minDate
)
const placeholder = shallowRef<DateValue>(selectedDate.value ?? minDate)
const isOpen = ref(false)

const df = new DateFormatter('en-US', {
    dateStyle: 'long',
})

function isDateDisabled(day: DateValue) {
    return day.compare(minDate) < 0
}

// When the user clicks a day in Calendar, v-model updates selectedDate
watch(selectedDate, (newVal: DateValue | undefined) => {
    if (newVal) {
        const dateVal = newVal as DateValue
        placeholder.value = dateVal
        emit('update:modelValue', dateVal)
    } else {
        emit('update:modelValue', null)
    }
    isOpen.value = false
})

// When parent changes modelValue prop externally
watch(
    () => props.modelValue,
    (newVal: unknown) => {
        if (newVal === undefined) return
        const normalized = normalizeDate(newVal) ?? undefined
        if (normalized?.compare(selectedDate.value ?? minDate) !== 0) {
            selectedDate.value = normalized
            if (normalized) {
                placeholder.value = normalized
            }
        }
    }
)
</script>

<template>
    <Popover :id="props.id" v-model:open="isOpen">
        <PopoverTrigger as-child>
            <Button :id="props.id" type="button" variant="outline" :class="cn(
                props.width ?? 'w-[240px]',
                'justify-start text-left font-normal',
                !selectedDate && 'text-muted-foreground'
            )">
                <CalendarIcon class="mr-2 h-4 w-4" />
                {{ selectedDate ? df.format(selectedDate.toDate(tz)) : 'Pick a date' }}
            </Button>
        </PopoverTrigger>
        <PopoverContent :id="`${props.id}-content`" class="w-auto p-0" align="start">
            <Calendar 
                :id="`${props.id}-calendar`" 
                v-model="selectedDate" 
                v-model:placeholder="placeholder"
                layout="month-and-year" 
                :min-value="minDate" 
                :is-date-disabled="isDateDisabled"
                initial-focus 
            />
        </PopoverContent>
    </Popover>
</template>