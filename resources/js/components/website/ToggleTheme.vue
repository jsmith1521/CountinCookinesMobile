<script setup lang="ts">
import { useColorMode } from "@vueuse/core";
import { Button } from "@/components/ui/button";
import { Moon, Sun } from "lucide-vue-next";

const mode = useColorMode({
  selector: "html",
  attribute: "class",
  modes: {
    light: "",
    dark: "dark",
  },
});

function toggleTheme() {
  mode.value = mode.value === "dark" ? "light" : "dark";
}
</script>

<template>
  <Button type="button" @click="toggleTheme" size="sm" variant="ghost" class="w-full justify-start">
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