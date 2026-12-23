<script lang="ts" setup>
import { ref } from "vue";

import { useColorMode } from "@vueuse/core";
const mode = useColorMode({
  selector: "html",
  attribute: "class",
  modes: {
    light: "",
    dark: "dark",
  },
});
// mode.value = "dark";

import {
  NavigationMenu,
  NavigationMenuItem,
  NavigationMenuLink,
  NavigationMenuList,
} from "@/components/ui/navigation-menu";
import {
  Sheet,
  SheetContent,
  SheetFooter,
  SheetHeader,
  SheetTitle,
  SheetTrigger,
} from "@/components/ui/sheet";

import { Button } from "@/components/ui/button";
import { Separator } from "@/components/ui/separator";

import { Menu } from "lucide-vue-next";
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import ToggleTheme from "@/components/ToggleTheme.vue";

interface RouteProps {
  href: string;
  label: string;
}

const routeList: RouteProps[] = [
  {
    href: "/#benefits",
    label: "Benefits",
  },
  {
    href: "/#features",
    label: "Features",
  },
  {
    href: "/#testimonials",
    label: "Testimonials",
  },
  {
    href: "/#pricing",
    label: "Pricing",
  },
  {
    href: "/#contact",
    label: "Contact",
  },
  {
    href: "/savingsCalculator",
    label: "Savings Calculator",
  },
];

// const featureList: FeatureProps[] = [
  // {
  //   title: "Countin Cookies Banking",
  //   description: "Features that allow you to log into your bank account, create new accounts and even transfer money easily.",
  // },
  // {
  //   title: "Build Trust",
  //   description:
  //     "Built with security at its core, Countin Cookies ensures your data and transactions are protected with advanced encryption and fraud detection.",
  // },
  // {
  //   title: "User-Friendly Interface",
  //   description:
  //     "Experience a sleek and intuitive design that makes managing your finances effortless, whether you're checking balances or making payments.",
  // },
  // {
  //   title: "Seamless Integration",
  //   description:
  //     "Easily connect Countin Cookies with your existing financial tools and services for a unified banking experience.",
  // },
  // {
  //   title: "See More, Do More",
  //   description: "Click here to see more features that Countin Cookies has to offer.",
  // },
// ];

const isOpen = ref<boolean>(false);
</script>

<template>
  <header
    :class="{
      'shadow-light': mode === 'light',
      'shadow-dark': mode === 'dark',
      'w-[90%] md:w-[70%] lg:w-[75%] lg:max-w-screen-xl top-5 mx-auto sticky border z-40 rounded-2xl flex justify-between items-center p-2 bg-card shadow-md': true,
    }"
  >
    <RouterLink
      to="/"
      class="font-bold text-lg flex items-center"
    >
      <div style="margin-right: 5px;">
        <AppLogoIcon class="size-7 fill-current text-white dark:text-black mr-2" />
      </div>
      
      Countin Cookies
    </RouterLink>
    <!-- Mobile -->
    <div class="flex items-center lg:hidden">
      <Sheet v-model:open="isOpen">
        <SheetTrigger as-child>
          <Menu
            @click="isOpen = true"
            class="cursor-pointer"
          />
        </SheetTrigger>

        <SheetContent
          side="left"
          class="flex flex-col justify-between rounded-tr-2xl rounded-br-2xl bg-card"
        >
          <div>
            <SheetHeader class="mb-4 ml-4">
              <SheetTitle class="flex items-center">
                <RouterLink
                  to="/"
                  class="flex items-center"
                >
                  <div style="margin-right: 5px;">
                    <AppLogoIcon class="size-7 fill-current text-white dark:text-black mr-2" />
                  </div>
                  Countin Cookies
                </RouterLink>
              </SheetTitle>
            </SheetHeader>

            <div class="flex flex-col gap-2">
              <Button
                v-for="{ href, label } in routeList"
                :key="label"
                as-child
                variant="ghost"
                class="justify-start text-base"
              >
                <RouterLink
                  @click="isOpen = false"
                  :to="href"
                >
                  {{ label }}
                </RouterLink>
              </Button>
            </div>
          </div>

          <SheetFooter class="flex-col sm:flex-col justify-start items-start">
            <Separator class="mb-2" />

            <ToggleTheme />
            <Button as-child size="sm" variant="ghost" aria-label="Countin Cookies">
              <a aria-label="Countin Cookies Login" href="/login">
                Login
              </a>
            </Button>
            <Button as-child size="sm" variant="ghost" aria-label="Countin Cookies">
              <a aria-label="Countin Cookies Register" href="/register">
                Register
              </a>
            </Button>
          </SheetFooter>
        </SheetContent>
      </Sheet>
    </div>

   <!-- Desktop -->
    <NavigationMenu class="hidden lg:flex">
      <NavigationMenuList class="flex flex-row items-center gap-1 whitespace-nowrap">
        <NavigationMenuItem v-for="{ href, label } in routeList" :key="label">
          <NavigationMenuLink as-child>
            <Button as-child variant="ghost" class="text-base whitespace-nowrap">
              <RouterLink :to="href">
                {{ label }}
              </RouterLink>
            </Button>
          </NavigationMenuLink>
        </NavigationMenuItem>
      </NavigationMenuList>
    </NavigationMenu>

    <div class="hidden lg:flex">
      <ToggleTheme class="w-10" />
      <Button
        as-child
        size="sm"
        variant="ghost"
        aria-label="Countin Cookies"
      >
        <RouterLink to="/login">
          Login
        </RouterLink>
      </Button>
      <Button
        as-child
        size="sm"
        variant="ghost"
        aria-label="Countin Cookies"
      >
        <RouterLink to="/register">
          Register
        </RouterLink>
      </Button>
    </div>
  </header>
</template>

<style scoped>
.shadow-light {
  box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.085);
}

.shadow-dark {
  box-shadow: inset 0 0 5px rgba(255, 255, 255, 0.141);
}
</style>
