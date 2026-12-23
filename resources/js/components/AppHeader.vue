<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    NavigationMenu,
    NavigationMenuItem,
    NavigationMenuList,
    navigationMenuTriggerStyle,
} from '@/components/ui/navigation-menu';
import {
    Sheet,
    SheetContent,
    SheetFooter,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { Separator } from '@/components/ui/separator';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { getInitials } from '@/composables/useInitials';
import type { BreadcrumbItem, NavItem } from '@/types';
import { userAvatar } from '@/stores/userStore';
import { Crown, FileDown, FileUp, LayoutGrid, PlusIcon, Menu, ChevronDown } from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import axios from 'axios';
import ToggleTheme from './ToggleTheme.vue';
import { type User } from '@/types/user';

interface Props {
    breadcrumbs?: BreadcrumbItem[];
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const route = useRoute();
const user = ref<User | null>(null);
const isOpen = ref<boolean>(false);

const normalizedPath = (href: string) => (href.startsWith('/') ? href : `/${href}`);

const isCurrentRoute = computed(
    () => (url: string) => route.path === normalizedPath(url),
);

const activeItemStyles = computed(
    () => (url: string) =>
        isCurrentRoute.value(url)
            ? 'text-neutral-900 dark:bg-neutral-800 dark:text-neutral-100'
            : '',
);

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: 'dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Create New Budget',
        href: 'newbudgetincoming',
        icon: PlusIcon,
    },
    {
        title: 'Import Budget',
        href: 'importBudget',
        icon: FileUp,
    },
    {
        title: 'Export Budget',
        href: 'exportBudget',
        icon: FileDown,
    },
    {
        title: 'Premium Features',
        icon: Crown,
        children: [
            {
                title: 'Connect Accounts',
                href: 'premiumFeatures/PremiumFeaturesConnectionPage',
            },
            {
                title: 'Savings Tool',
                href: 'premiumFeatures/PremiumFeaturesSavingsCalculator',
            },
        ],
    },
];

// Use reactive avatar
const imgUrl = userAvatar;

onMounted(async () => {
    const token = localStorage.getItem('auth_token');
    if (token && !axios.defaults.headers.common['Authorization']) {
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    }

    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        user.value = userData;
        if (userData?.profile_picture) {
            userAvatar.value = userData.profile_picture;
        }
    } catch {
        user.value = null;
    }
});
</script>

<template>
    <div
        class="spaceBottom top-5 mx-auto sticky border z-40 rounded-2xl flex justify-between items-center p-2 bg-card shadow-md">
        <div class="flex w-full flex-col">
            <div class="mx-auto flex h-16 items-center px-4 md:max-w-7xl">
                <!-- Mobile Menu -->
                <RouterLink to="/dashboard" class="flex items-center gap-x-2 spaceRight">
                    <div style="margin-right: 5px;margin-left:-15px;">
                        <AppLogoIcon class="size-7 fill-current text-white dark:text-black mr-2" />
                    </div>
                    Countin Cookies
                </RouterLink>
                <div class="flex items-center lg:hidden spaceRight">
                    <Sheet v-model:open="isOpen">
                        <SheetTrigger as-child>
                            <Menu @click="isOpen = true" class="cursor-pointer" />
                        </SheetTrigger>
                        <SheetContent side="left" class="w-[300px] p-6">
                            <SheetHeader class="flex justify-start text-left">
                                <SheetTitle class="sr-only">Navigation Menu</SheetTitle>
                                <RouterLink to="/" class="font-bold text-lg flex items-center" @click="isOpen = false">
                                    <div style="margin-right: 5px;margin-left:-15px;">
                                        <AppLogoIcon class="size-7 fill-current text-white dark:text-black mr-2" />
                                    </div>
                                    Countin Cookies
                                </RouterLink>
                            </SheetHeader>

                            <div class="flex h-full flex-1 flex-col justify-between space-y-4 py-6">
                                <nav class="-mx-3 space-y-1">
                                    <div v-for="item in mainNavItems" :key="item.title">
                                        <RouterLink v-if="!item.children && item.href" :to="normalizedPath(item.href)"
                                            class="flex items-center gap-x-3 rounded-lg px-3 py-2 text-sm font-medium hover:bg-accent"
                                            :class="activeItemStyles(item.href)" @click="isOpen = false">
                                            <component v-if="item.icon" :is="item.icon" class="h-5 w-5" />
                                            {{ item.title }}
                                        </RouterLink>
                                        <DropdownMenu v-else>
                                            <DropdownMenuTrigger :class="[
                                                navigationMenuTriggerStyle(),
                                                'h-9 cursor-pointer px-3',
                                            ]">
                                                <component v-if="item.icon" :is="item.icon" class="mr-2 h-4 w-4" />
                                                {{ item.title }}
                                                <ChevronDown class="ml-1 h-4 w-4" />
                                            </DropdownMenuTrigger>

                                            <DropdownMenuContent>
                                                <RouterLink v-for="child in item.children" :key="child.href"
                                                    :to="normalizedPath(child.href!)"
                                                    class="block px-4 py-2 hover:bg-accent" @click="isOpen = false">
                                                    {{ child.title }}
                                                </RouterLink>
                                            </DropdownMenuContent>
                                        </DropdownMenu>
                                    </div>
                                </nav>
                            </div>
                            <SheetFooter class="flex-col sm:flex-col justify-start items-start">
                                <Separator class="mb-2" />
                                <ToggleTheme />
                            </SheetFooter>
                        </SheetContent>
                    </Sheet>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden h-full lg:flex lg:flex-1">
                    <NavigationMenu class="ml-10 flex h-full items-stretch">
                        <NavigationMenuList class="flex h-full items-stretch space-x-2">
                            <NavigationMenuItem v-for="(item, index) in mainNavItems" :key="index"
                                class="relative flex h-full items-center">
                                <RouterLink v-if="!item.children && item.href" :class="[
                                    navigationMenuTriggerStyle(),
                                    activeItemStyles(item.href),
                                    'h-9 cursor-pointer px-3',
                                ]" :to="normalizedPath(item.href)">
                                    <component v-if="item.icon" :is="item.icon" class="mr-2 h-4 w-4" />
                                    {{ item.title }}
                                </RouterLink>
                                <DropdownMenu v-else>
                                    <DropdownMenuTrigger :class="[
                                        navigationMenuTriggerStyle(),
                                        'h-9 cursor-pointer px-3',
                                    ]">
                                        <component v-if="item.icon" :is="item.icon" class="mr-2 h-4 w-4" />
                                        {{ item.title }}
                                        <ChevronDown class="ml-1 h-4 w-4" />
                                    </DropdownMenuTrigger>

                                    <DropdownMenuContent>
                                        <RouterLink v-for="child in item.children" :key="child.href"
                                            :to="normalizedPath(child.href!)" class="block px-4 py-2 hover:bg-accent">
                                            {{ child.title }}
                                        </RouterLink>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                                <div v-if="item.href && isCurrentRoute(item.href)"
                                    class="absolute bottom-0 left-0 h-0.5 w-full translate-y-px bg-black dark:bg-white">
                                </div>
                            </NavigationMenuItem>
                        </NavigationMenuList>
                    </NavigationMenu>
                    <div class="ml-4 flex items-center space-x-2">
                        <ToggleTheme />
                    </div>
                </div>

                <div class="ml-auto flex items-center space-x-2">
                    <DropdownMenu>
                        <DropdownMenuTrigger :as-child="true">
                            <Button variant="ghost" size="icon"
                                class="relative size-10 w-auto rounded-full p-1 focus-within:ring-2 focus-within:ring-primary">
                                <img id="user-avatar" :src="imgUrl" :alt="getInitials(user?.name)"
                                    class="relative size-10 w-auto rounded-full p-1 flex items-center justify-center overflow-hidden" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-56">
                            <UserMenuContent v-if="user" :user="user" />
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>
            </div>
        </div>

        <div v-if="props.breadcrumbs.length > 1" class="flex w-full border-b border-sidebar-border/70">
            <div class="mx-auto flex h-12 w-full items-center justify-start px-4 text-neutral-500 md:max-w-7xl">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </div>
        </div>
    </div>
</template>

<style scoped>
.spaceBottom {
    margin-bottom: 15px;
}

.spaceRight {
    margin-right: 25px;
}

.spaceLeft {
    margin-left: 25px;
}
</style>