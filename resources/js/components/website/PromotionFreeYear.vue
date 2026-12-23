<script setup lang="ts">
import { Button } from "@/components/ui/button";
import AppLogoIcon from "@/components/AppLogoIcon.vue";
  
</script>

<template>
  <section
    id="sponsors"
    class="mx-auto mt-3 max-w-7xl px-4
         grid grid-cols-1 lg:grid-cols-2
         gap-8 items-center"
  >
    <div class="mt-6 w-full">
      <Card>
        <CardContent class="space-y-6 py-6">

          <div class="text-center">
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-[#E6A321]">
              🍪 Premium Cookies Giveaway
            </h1>

            <p class="mt-3 text-muted-foreground">
              We're celebrating the launch of Countin Cookies Premium!
            </p>
          </div>

          <div>
            <h3 class="text-xl font-semibold mb-3">
              Enter for a chance to win:
            </h3>

            <div class="space-y-2">
              <p>✅ 1 Full Year of Countin Cookies Premium ($85 Value)</p>
              <p>✅ Early Access to New Features</p>
              <p>✅ Premium Financial Insights</p>
            </div>
          </div>

          <div>
            <h3 class="text-xl font-semibold mb-3">
              How To Enter
            </h3>

            <ol class="list-decimal ml-6 space-y-2">
              <li>Create a FREE Countin Cookies account.</li>
              <li>Verify your email address.</li>
              <li>You're automatically entered into the giveaway.</li>
            </ol>
          </div>

          <div>
            <h3 class="text-xl font-semibold">Starts:</h3>
            <p class="mb-3">November 12, 2026</p>

            <h3 class="text-xl font-semibold">Ends:</h3>
            <p class="mb-3">December 15, 2026</p>

            <h3 class="text-xl font-semibold">Winner Announced:</h3>
            <p>December 16, 2026</p>
          </div>
          <div class="text-center">
            <p>
              One lucky winner will receive one full year of Countin Cookies Premium.
            </p>

            <p class="mt-2 font-medium">
              Good luck and thank you for supporting Countin Cookies! 🍪💰
            </p>
          </div>

          <div class="text-center">
            <Button
              class="w-full sm:w-auto bg-[#E6A321] text-black hover:bg-[#D88C1F]"
            >
              <RouterLink to="/register">
                Enter Giveaway
              </RouterLink>
            </Button>
          </div>

        </CardContent>
      </Card>
    </div>
    <div class="mt-6 flex justify-center">
      <AppLogoIcon class="w-full max-w-sm p-2" />
    </div>
  </section>
</template>
