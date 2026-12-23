<script setup lang="ts">
import { defineOptions, defineProps } from 'vue';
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
  <img
    src="../../../../public/logo.png"
    :class="className"
    alt="Countin Cookies Logo"
    v-bind="$attrs"
  />
</template>
