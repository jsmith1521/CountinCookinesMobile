<script setup lang="ts">
import Separator from "@/components/ui/separator/Separator.vue";
import AppLogoIcon from "@/components/website/AppLogoIcon.vue";
import { FeInstagram, CoBrandTiktok, DeFacebookOriginal } from '@kalimahapps/vue-icons';
import { RouterLink } from 'vue-router'
import { defineProps } from "vue";

const props = defineProps<{
  promotions?: number;
}>();
const currentYear = new Date().getFullYear();
</script>

<template>
  <footer
    id="footer"
    class="container py-24 pb-16 sm:py-32 sm:pb-24"
  >
    <div class="p-10 bg-muted/50 dark:bg-card border rounded-2xl">
      <div
        class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-6 gap-x-12 gap-y-8"
      >
        <div class="col-span-full xl:col-span-2">
          <a
            href="#"
            class="flex font-bold items-center"
          >
            <div style="margin-right: 5px">
              <AppLogoIcon class="h-24 w-24 mx-auto mb-4 fill-current text-white dark:text-black mr-2" />
            </div>
            
            <h3 class="text-2xl">Countin Cookies</h3>
          </a>
        </div>

        <div class="flex flex-col gap-6">
          <h3 class="font-bold text-lg">Follow Us</h3>
          <div>
            <a
              href="https://www.facebook.com/profile.php?id=61593277178280"
              target="_blank"
              class="flex items-center gap-2 opacity-60 hover:opacity-100"
            >
              <DeFacebookOriginal class="size-5" />Facebook
            </a>
          </div>
          <div>
            <a href="https://www.instagram.com/countincookies/"
              target="_blank"
              class="flex items-center gap-2 opacity-60 hover:opacity-100">
              <FeInstagram class="size-5" />
              <span>Instagram</span>
            </a>
          </div>
          <div>
            <a href="https://www.tiktok.com/@countin.cookies.l?lang=en" 
            target="_blank"
            class="flex items-center gap-2 opacity-60 hover:opacity-100">
              <CoBrandTiktok class="size-5" />TikTok
            </a>
          </div>
        </div>

        <div class="flex flex-col gap-6">
          <h3 class="font-bold text-lg">Help</h3>
          <div>
            <a
              href="#contact"
              class="opacity-60 hover:opacity-100"
            >
              Contact Us
            </a>
          </div>
          <div>
            <a
              href="#contact"
              class="opacity-60 hover:opacity-100"
            >
              Feedback
            </a>
          </div>
        </div>
        <div class="flex flex-col gap-6">
          <h3 class="font-bold text-lg">Company</h3>
          <div v-if="props.promotions">
            <RouterLink to="/promotions" class="opacity-60 hover:opacity-100">Enter Giveaway</RouterLink>
          </div>
          <div>
            <RouterLink to="/savingsCalculator" class="opacity-60 hover:opacity-100">Savings Calculator</RouterLink>
          </div>
          <div>
            <RouterLink to="/privacypolicy" class="opacity-60 hover:opacity-100">Privacy Policy</RouterLink>
          </div>
          <div>
            <RouterLink to="/termsofservice" class="opacity-60 hover:opacity-100">Terms of Service</RouterLink>
          </div>
          <div>
            <RouterLink to="/refundpolicy" class="opacity-60 hover:opacity-100">Refund Policy</RouterLink>
          </div>
        </div>
      </div>
      <div class="flex flex-col gap-6 xl:col-span-4 mt-10 benefits-text">
        <h3 class="font-bold text-lg">About Countin Cookies</h3>
        <div>
          <p class="text-muted-foreground text-sm leading-relaxed">
            A modern financial clarity platform that helps you understand your income,
            spending, recurring charges, and monthly trends all in one clean dashboard.
          </p>
        </div>
      </div>
     
      <Separator class="my-6" />
      <section className="benefits-text">
        <h3 class="">
          &copy; {{ currentYear }} Designed and Developed by Countin Cookies, LLC
        </h3>
      </section>
    </div>
  </footer>
</template>
