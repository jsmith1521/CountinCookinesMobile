<script setup lang="ts">
import { SidebarProvider } from '@/components/ui/sidebar';

interface Props {
    variant?: 'header' | 'sidebar';
    defaultOpen?: boolean;
}

withDefaults(defineProps<Props>(), {
    defaultOpen: true,
});
</script>

<template>
    <div v-if="variant === 'header'" class="flex min-h-screen w-full flex-col">
        <slot />
    </div>
    <SidebarProvider v-else :default-open="defaultOpen">
        <slot />
    </SidebarProvider>
</template>