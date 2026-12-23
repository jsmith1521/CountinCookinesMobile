<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

interface Props {
    className?: HTMLAttributes['class'];
}

defineProps<Props>();
</script>

<template>
    <!-- Replace the SVG with your logo image -->
    <img src="/logo.png" :class="className" alt="Countin Cookies Logo" v-bind="$attrs" />
</template>
