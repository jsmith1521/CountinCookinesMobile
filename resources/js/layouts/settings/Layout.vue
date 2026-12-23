<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { toUrl, urlIsActive } from '@/lib/utils';
import { type NavItem } from '@/types';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { type User } from '@/types/user';
import {
    TriangleAlert,
    Ban,
    Shapes,
    NotebookPen,
    Info,
    TvMinimalPlay,
} from 'lucide-vue-next';
import axios from 'axios';
import { computed, onMounted, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';

const props = defineProps<{
    user?: Partial<User> | null;
}>();

const route = useRoute();
const user = ref<Partial<User>>(props.user ?? {});

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profile',
        href: '/settings/profile',
    },
    {
        title: 'Reset Password',
        href: '/settings/password',
    },
    {
        title: 'Two-Factor Auth',
        href: '/settings/two-factor',
    },
];

const currentPath = computed(() => route.path || window.location.pathname || '');

const formatDate = (date: string | null | undefined) => {
    if (!date) return 'N/A';

    return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
};

const getSubscriptionStatusColor = (status: string | null | undefined) => {
    switch (status) {
        case 'active':
            return 'text-green-500';

        case 'trial':
            return 'text-green-500';

        case 'canceling':
            return 'text-amber-500';

        case 'payment_failed':
            return 'text-red-500';

        case 'inactive':
            return 'text-red-500';

        default:
            return 'text-white';
    }
};

onMounted(async () => {
    if (props.user && Object.keys(props.user).length > 0) {
        user.value = props.user;
        return;
    }

    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        if (userData) {
            user.value = userData;
        }
    } catch (error) {
        console.error('Failed to load user for settings layout:', error);
    }
});
</script>

<template>
    <div class="px-4 py-6">
        <Heading title="Settings" description="Manage your profile and account settings" />

        <div class="flex flex-col lg:flex-row lg:space-x-12">
            <aside class="w-full max-w-xl lg:w-48">
                <nav class="flex flex-col space-y-1 space-x-0">
                    <Button v-for="item in sidebarNavItems" :key="toUrl(item.href)" variant="ghost" :class="[
                        'w-full justify-start',
                        { 'bg-muted': urlIsActive(currentPath, toUrl(item.href)) },
                    ]" as-child>
                        <RouterLink :to="toUrl(item.href)">
                            <component v-if="item.icon" :is="item.icon" class="h-4 w-4" />
                            {{ item.title }}
                        </RouterLink>
                    </Button>
                </nav>
                <Card>
                    <CardHeader class="layout-settings-stripe-card-title">
                        <CardTitle>
                            Premium Subscription
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="layout-settings-stripe-card-content">
                        <div class="mb-3 ml-2"
                            v-if="user?.stripe_subscription_status && user?.stripe_subscription_status !== 'payment_failed'">
                            <div class="flex items-center gap-2">
                                <Info class="h-4 w-4 text-[#E6A321] capitalize" />
                                <span class="font-medium text-gray-400">Status:</span>
                            </div>
                            <div :class="[
                                'ml-6 mt-1',
                                getSubscriptionStatusColor(user?.stripe_subscription_status),
                                'capitalize',
                            ]">
                                {{ user?.stripe_subscription_status }}
                            </div>
                        </div>
                        <div class="mb-3 ml-2"
                            v-if="user?.stripe_subscription_interval && user?.stripe_subscription_status !== 'payment_failed'">
                            <div class="flex items-center gap-2">
                                <NotebookPen class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Plan:</span>
                            </div>
                            <div class="ml-6 mt-1 text-[#22c55e] capitalize">
                                {{ user?.stripe_subscription_interval }}
                            </div>
                        </div>
                        <div class="mb-3 ml-2" v-if="
                            user?.premium_subscription_start_date &&
                            user?.is_premium_user &&
                            user?.stripe_subscription_status === 'active'
                        ">
                            <div class="flex items-center gap-2">
                                <TvMinimalPlay class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Started:</span>
                            </div>
                            <div class="ml-6 mt-1 text-zinc-100">
                                {{ formatDate(user?.premium_subscription_start_date) }}
                            </div>
                        </div>
                        <div class="mb-3 ml-2" v-if="
                            user?.premium_subscription_end_date &&
                            user?.is_premium_user &&
                            (user?.stripe_subscription_status === 'active' ||
                                user?.stripe_subscription_status === 'canceling')
                        ">
                            <div class="flex items-center gap-2">
                                <Ban class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Ends:</span>
                            </div>
                            <div class="ml-6 mt-1 text-zinc-100">
                                {{ formatDate(user?.premium_subscription_end_date) }}
                            </div>
                        </div>
                        <div class="mb-3 ml-2"
                            v-if="user?.trial_starts_at && user?.stripe_subscription_status === 'trial'">
                            <div class="flex items-center gap-2">
                                <Shapes class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Trial Started:</span>
                            </div>
                            <div class="ml-6 mt-1 text-zinc-100">
                                {{ formatDate(user?.trial_starts_at) }}
                            </div>
                        </div>
                        <div class="mb-3 ml-2"
                            v-if="user?.trial_ends_at && user?.stripe_subscription_status === 'trial'">
                            <div class="flex items-center gap-2">
                                <Shapes class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Trial Ends:</span>
                            </div>
                            <div class="ml-6 mt-1 text-zinc-100">
                                {{ formatDate(user?.trial_ends_at) }}
                            </div>
                        </div>
                        <div class="mb-3 ml-2"
                            v-if="user?.stripe_canceled_at && user?.stripe_subscription_status === 'inactive'">
                            <div class="flex items-center gap-2">
                                <Ban class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Canceled:</span>
                            </div>
                            <div class="ml-6 mt-1 text-zinc-100">
                                {{ formatDate(user?.stripe_canceled_at) }}
                            </div>
                        </div>
                        <div class="mb-3 ml-2" v-if="user?.stripe_subscription_status === 'payment_failed'">
                            <div class="flex items-center gap-2">
                                <TriangleAlert class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Payment Failed</span>
                            </div>
                            <div class="ml-6 mt-1 text-gray-400">
                                We're unable to renew your Premium subscription because your payment could not be
                                processed.
                                Please update your payment method to keep your Premium features active.
                            </div>
                        </div>
                        <div class="mb-3 ml-2" v-if="user?.stripe_subscription_status === 'canceling'">
                            <div class="flex items-center gap-2">
                                <TriangleAlert class="h-4 w-4 text-[#E6A321]" />
                                <span class="font-medium text-gray-400">Canceling</span>
                            </div>
                            <div class="ml-6 mt-1 text-gray-400">
                                Your Premium subscription will be canceled at the end of the current billing period.
                                You can continue to use Premium features until then.
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </aside>

            <Separator class="my-6 lg:hidden" />

            <div class="flex-1 md:max-w-2xl">
                <section class="max-w-xl space-y-12">
                    <slot />
                </section>
            </div>
            <div class="flex-1 md:max-w-2xl">
                <section class="max-w-xl space-y-12">
                    <slot name="profileImageSection" />
                </section>
            </div>
        </div>
    </div>
</template>