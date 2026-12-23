<script setup lang="ts">
import UserInfo from '@/components/UserInfo.vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';
import { type User } from '@/types/user';
import axios from 'axios';
import { ChevronsUpDown } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import UserMenuContent from './UserMenuContent.vue';

function getCachedUser(): Partial<User> {
    const raw = localStorage.getItem('user');
    if (!raw) return {};
    try {
        return JSON.parse(raw) as Partial<User>;
    } catch {
        return {};
    }
}

const user = ref<Partial<User>>(getCachedUser());
const { isMobile, state } = useSidebar();

async function fetchCurrentUser() {
    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        if (userData && typeof userData === 'object') {
            user.value = userData;
            localStorage.setItem('user', JSON.stringify(userData));
        }
    } catch (error) {
        console.error('Failed to load user in NavUser:', error);
    }
}

onMounted(() => {
    fetchCurrentUser();
});
</script>

<template>
    <SidebarMenu>
        <SidebarMenuItem>
            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <SidebarMenuButton size="lg"
                        class="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground"
                        data-test="sidebar-menu-button">
                        <UserInfo :user="user as User" />
                        <ChevronsUpDown class="ml-auto size-4" />
                    </SidebarMenuButton>
                </DropdownMenuTrigger>
                <DropdownMenuContent class="w-(--reka-dropdown-menu-trigger-width) min-w-56 rounded-lg" :side="isMobile
                        ? 'bottom'
                        : state === 'collapsed'
                            ? 'left'
                            : 'bottom'
                    " align="end" :side-offset="4">
                    <UserMenuContent :user="user as User" />
                </DropdownMenuContent>
            </DropdownMenu>
        </SidebarMenuItem>
    </SidebarMenu>
</template>