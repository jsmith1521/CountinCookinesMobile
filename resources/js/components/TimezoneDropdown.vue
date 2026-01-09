<script setup lang="ts">
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectLabel,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import { defineProps, onMounted } from 'vue';

interface Props {
    handleTimezoneChange: (value: string) => void;
}
const props = defineProps<Props>();
const Zones: string[] = [];

/** functions loaded when the page loads */
    onMounted(async () => {
        const timeZones = Intl.supportedValuesOf('timeZone')
        timeZones.forEach((timeZone: string) => {
            Zones.push(timeZone + ' (' + getUTCOffsetFromTimezone(timeZone) + ')');
        })
    })

    function getUTCOffsetFromTimezone(timeZone: string) {
        const date = new Date(); // Use current date (or pass a specific date)
        // Configure formatter to include timezone offset
        const formatter = new Intl.DateTimeFormat("en-US", {
            timeZone,
            timeZoneName: "shortOffset", // Returns offset as ±HH:MM (e.g., "-04:00")
            hour: "numeric", // Dummy fields to ensure time is included (required for offset)
            minute: "numeric",
        });
        // Extract offset from formatted parts
        const parts = formatter.formatToParts(date);
        const offsetPart = parts.find(part => part.type === "timeZoneName");
        return offsetPart?.value || "Invalid timezone";
    }
</script>

<template>
    <Select id="timezone" name="timezone">
        <SelectTrigger id="timezoneTrigger" name="timezoneTrigger" class="w-[280px]">
            <SelectValue placeholder="Select a timezone" />
        </SelectTrigger>
        <SelectContent id="timezoneContent" name="timezoneContent" @click="props.handleTimezoneChange">
            <SelectGroup>

                <SelectItem
                    v-for="(value, key) in Zones"
                    :key="key"
                    :value="value"
                >{{ value }}</SelectItem>
            </SelectGroup>
        </SelectContent>
    </Select>
</template>
<style scoped></style>