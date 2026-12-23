<script setup lang="ts">
import {
    Empty,
    EmptyContent,
    EmptyDescription,
    EmptyHeader,
    EmptyMedia,
    EmptyTitle,
} from '@/components/ui/empty';
import { defineProps } from 'vue';

interface Props {
    title: string;
    description?: string;
}

defineProps<Props>();
</script>

<template>
    <Empty class="w-full">
        <EmptyHeader>
            <EmptyMedia variant="icon" style="width: 250px; height: auto;">
                <img src="/logo.png" class="animate-pulse" alt="Countin Cookies Logo" />
            </EmptyMedia>
            <EmptyTitle>{{ title }}</EmptyTitle>
            <EmptyDescription>{{ description }}</EmptyDescription>
        </EmptyHeader>
        <EmptyContent></EmptyContent>
    </Empty>
</template>
