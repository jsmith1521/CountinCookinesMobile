<script lang="ts" setup>
import type { DateValue } from "@internationalized/date"
import type { CalendarRootEmits, CalendarRootProps } from "reka-ui"
import type { HTMLAttributes } from "vue"
import { computed, shallowRef, watch } from "vue"
import { CalendarDate, getLocalTimeZone, today } from "@internationalized/date"
import { reactiveOmit } from "@vueuse/core"
import { CalendarRoot, useDateFormatter, useForwardPropsEmits } from "reka-ui"
import { createYear, toDate } from "reka-ui/date"
import { cn } from "@/lib/utils"
import {
  CalendarCell,
  CalendarCellTrigger,
  CalendarGrid,
  CalendarGridBody,
  CalendarGridHead,
  CalendarGridRow,
  CalendarHeadCell,
  CalendarHeader,
  CalendarHeading,
  CalendarNextButton,
  CalendarPrevButton,
} from "."

export type LayoutTypes = "month-and-year" | "month-only" | "year-only" | undefined

const props = withDefaults(
  defineProps<
    CalendarRootProps & {
      class?: HTMLAttributes["class"]
      layout?: LayoutTypes
      yearRange?: DateValue[]
    }
  >(),
  {
    modelValue: undefined,
    layout: undefined,
  }
)

const FUTURE_YEARS_COUNT = 50
const emits = defineEmits<CalendarRootEmits>()

const delegatedProps = reactiveOmit(props, "class", "layout", "yearRange", "placeholder")
const forwarded = useForwardPropsEmits(delegatedProps, emits)

const formatter = useDateFormatter(props.locale ?? "en")

const rawModel = Array.isArray(props.modelValue)
  ? props.modelValue[0]
  : props.modelValue

const initialModel: DateValue | undefined = rawModel ?? undefined

const internalPlaceholder = shallowRef<DateValue>(
  props.placeholder ?? initialModel ?? today(getLocalTimeZone())
)

const yearOptions = computed(() => {
  if (props.yearRange?.length) {
    return props.yearRange
  }

  const startYear = props.minValue
    ? Math.min(props.minValue.year, internalPlaceholder.value.year - 5)
    : internalPlaceholder.value.year - 5

  const endYear = props.maxValue
    ? props.maxValue.year
    : Math.max(internalPlaceholder.value.year + FUTURE_YEARS_COUNT, startYear + FUTURE_YEARS_COUNT)

  const list: CalendarDate[] = []
  for (let y = startYear; y <= endYear; y++) {
    list.push(new CalendarDate(y, internalPlaceholder.value.month, 1))
  }
  return list
})

watch(
  () => [props.placeholder, props.modelValue] as const,
  ([nextPlaceholder, nextModel]) => {
    const singleModel = Array.isArray(nextModel) ? nextModel[0] : nextModel
    const target = nextPlaceholder ?? singleModel
    if (target && target.compare(internalPlaceholder.value) !== 0) {
      internalPlaceholder.value = target
    }
  }
)

function updatePlaceholder(next: DateValue) {
  let clamped = next
  if (props.minValue && clamped.compare(props.minValue) < 0) {
    clamped = props.minValue
  }
  if (props.maxValue && clamped.compare(props.maxValue) > 0) {
    clamped = props.maxValue
  }
  internalPlaceholder.value = clamped
}

function onMonthChange(e: Event) {
  const newMonth = Number((e.target as HTMLSelectElement).value)
  updatePlaceholder(internalPlaceholder.value.set({ month: newMonth }))
}

function onYearChange(e: Event) {
  const newYear = Number((e.target as HTMLSelectElement).value)
  updatePlaceholder(internalPlaceholder.value.set({ year: newYear }))
}
</script>

<template>
  <CalendarRoot v-slot="{ grid, weekDays }" v-model:placeholder="internalPlaceholder" :class="cn('p-3', props.class)"
    v-bind="forwarded" @update:placeholder="(val) => emits('update:placeholder', val)">
    <CalendarHeader class="flex items-center justify-between pt-1 relative w-full">
      <CalendarPrevButton class="static h-7 w-7 bg-transparent p-0 opacity-70 hover:opacity-100 disabled:opacity-25">
        <slot v-if="$slots['calendar-prev-icon']" name="calendar-prev-icon" />
      </CalendarPrevButton>

      <slot name="calendar-heading" :date="internalPlaceholder"
        :month="formatter.custom(toDate(internalPlaceholder), { month: 'long' })"
        :year="formatter.custom(toDate(internalPlaceholder), { year: 'numeric' })">
        <template v-if="layout === 'month-and-year'">
          <div class="flex items-center justify-center gap-1.5">
            <select aria-label="Select month" :value="internalPlaceholder.month"
              class="h-7 rounded-md border border-input bg-background px-2 text-xs font-medium shadow-xs focus:outline-none focus:ring-1 focus:ring-ring cursor-pointer"
              @change="onMonthChange">
              <option v-for="month in createYear({ dateObj: internalPlaceholder })" :key="month.toString()"
                :value="month.month" :disabled="Boolean(
                  (props.minValue &&
                    internalPlaceholder.year === props.minValue.year &&
                    month.month < props.minValue.month) ||
                  (props.maxValue &&
                    internalPlaceholder.year === props.maxValue.year &&
                    month.month > props.maxValue.month)
                )">
                {{ formatter.custom(toDate(month), { month: 'short' }) }}
              </option>
            </select>

            <select aria-label="Select year" :value="internalPlaceholder.year"
              class="h-7 rounded-md border border-input bg-background px-2 text-xs font-medium shadow-xs focus:outline-none focus:ring-1 focus:ring-ring cursor-pointer"
              @change="onYearChange">
              <option v-for="year in yearOptions" :key="year.toString()" :value="year.year" :disabled="Boolean(
                (props.minValue && year.year < props.minValue.year) ||
                (props.maxValue && year.year > props.maxValue.year)
              )">
                {{ formatter.custom(toDate(year), { year: 'numeric' }) }}
              </option>
            </select>
          </div>
        </template>
        <template v-else>
          <CalendarHeading />
        </template>
      </slot>

      <CalendarNextButton class="static h-7 w-7 bg-transparent p-0 opacity-70 hover:opacity-100 disabled:opacity-25">
        <slot v-if="$slots['calendar-next-icon']" name="calendar-next-icon" />
      </CalendarNextButton>
    </CalendarHeader>

    <div class="flex flex-col gap-y-4 mt-4 sm:flex-row sm:gap-x-4 sm:gap-y-0">
      <CalendarGrid v-for="month in grid" :key="month.value.toString()">
        <CalendarGridHead>
          <CalendarGridRow>
            <CalendarHeadCell v-for="day in weekDays" :key="day">
              {{ day }}
            </CalendarHeadCell>
          </CalendarGridRow>
        </CalendarGridHead>
        <CalendarGridBody>
          <CalendarGridRow v-for="(weekDates, index) in month.rows" :key="`weekDate-${index}`" class="mt-2 w-full">
            <CalendarCell v-for="weekDate in weekDates" :key="weekDate.toString()" :date="weekDate">
              <CalendarCellTrigger :day="weekDate" :month="month.value" />
            </CalendarCell>
          </CalendarGridRow>
        </CalendarGridBody>
      </CalendarGrid>
    </div>
  </CalendarRoot>
</template>