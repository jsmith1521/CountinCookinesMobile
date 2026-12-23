<script setup lang="ts">
import UserInfo from '@/components/UserInfo.vue';
import {
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
} from '@/components/ui/dropdown-menu';
import type { User } from '@/types';
import axios from 'axios';
import { LogOut, Settings, Mail } from 'lucide-vue-next';
import { defineProps } from 'vue';
import { RouterLink, useRouter } from 'vue-router';

interface Props {
    user: User;
}

defineProps<Props>();

const router = useRouter();

async function handleLogout() {
    try {
        await axios.post('/api/logout');
    } catch {
        // Proceed with local cleanup even if the token was already invalid/expired
    } finally {
        localStorage.removeItem('auth_token');
        delete axios.defaults.headers.common['Authorization'];
        await router.push('/');
    }
}
</script>

<template>
    <div>
        <DropdownMenuLabel class="p-0 font-normal">
            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                <UserInfo :user="user" :show-email="true" />
            </div>
        </DropdownMenuLabel>
        <DropdownMenuSeparator />
        <DropdownMenuGroup>
            <DropdownMenuItem :as-child="true">
                <RouterLink to="/settings" class="flex w-full items-center cursor-pointer">
                    <Settings class="mr-2 h-4 w-4" />
                    Settings
                </RouterLink>
            </DropdownMenuItem>
        </DropdownMenuGroup>
        <DropdownMenuSeparator />
        <DropdownMenuGroup>
            <DropdownMenuItem :as-child="true">
                <RouterLink to="/contactUs" class="flex w-full items-center cursor-pointer">
                    <Mail class="mr-2 h-4 w-4" />
                    Contact Us
                </RouterLink>
            </DropdownMenuItem>
        </DropdownMenuGroup>
        <DropdownMenuSeparator />
        <DropdownMenuItem :as-child="true">
            <button type="button" class="flex w-full items-center cursor-pointer" data-test="logout-button"
                @click="handleLogout">
                <LogOut class="mr-2 h-4 w-4" />
                Log out
            </button>
        </DropdownMenuItem>
    </div>
</template>