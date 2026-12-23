<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { useColorMode } from '@vueuse/core';
import { Moon, Sun } from 'lucide-vue-next';

const mode = useColorMode<'light' | 'dark'>({
    selector: 'html',
    attribute: 'class',
    initialValue: 'light',
    storageKey: 'vueuse-color-scheme',
    modes: {
        light: '',
        dark: 'dark',
    },
});

if (mode.value !== 'light' && mode.value !== 'dark') {
    mode.value = 'light';
}

function toggleTheme() {
    mode.value = mode.value === 'dark' ? 'light' : 'dark';
}
</script>

<template>
    <Button type="button" size="sm" variant="ghost" class="w-full cursor-pointer justify-start" @click="toggleTheme">
        <div v-if="mode === 'light'" class="flex items-center gap-2">
            <Moon class="size-5" />
            <span class="block lg:hidden">Dark</span>
        </div>

        <div v-else class="flex items-center gap-2">
            <Sun class="size-5" />
            <span class="block lg:hidden">Light</span>
        </div>

        <span class="sr-only">Toggle theme</span>
    </Button>
</template>