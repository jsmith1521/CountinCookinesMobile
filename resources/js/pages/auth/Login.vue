<script setup lang="ts">
import LoginForm from "@/components/LogininForm.vue"
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
  <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
    <div class="flex w-full max-w-sm flex-col gap-6">
      <div class="flex items-center justify-center gap-3">
        <div class="text-primary-foreground flex items-center justify-center rounded-md">
          <AppLogoIcon class="size-30" />
        </div>
        <span class="text-lg font-semibold">
          <RouterLink to="/">
            Countin Cookies
          </RouterLink>
        </span>
      </div>
      <LoginForm />
    </div>
  </div>
</template>
