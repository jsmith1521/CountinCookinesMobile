<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { logFrontend } from '@/lib/utils';
import { type User } from '@/types/user';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const user = ref<Partial<User>>({});
const loading = ref<boolean>(false);
const invalidInputForm = ref<boolean>(false);
const errorMessage = ref<string>('');

async function fetchCurrentUser() {
    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        if (userData) {
            user.value = userData;
        }
    } catch (error) {
        console.error('Failed to load user on annually pricing page:', error);
    }
}

async function handleStartCheckout() {
    loading.value = true;
    invalidInputForm.value = false;
    errorMessage.value = '';

    if (user.value?.is_premium_user) {
        router.push('/premiumFeatures/PremiumFeaturesConnectionPage');
        loading.value = false;
        return;
    }

    try {
        logFrontend(
            'AnnuallyPricingPage:handleStartCheckout:callFunction',
            { path: '/api/premiumFeatures/createCheckoutSession' },
            'frontend',
        );

        const response = await axios.post(
            '/api/premiumFeatures/createCheckoutSession',
            { price_id: 'annual' },
        );

        if (response.data?.url) {
            window.location.href = response.data.url;
            return;
        }

        errorMessage.value =
            response.data?.message || 'Unable to start checkout session.';
        invalidInputForm.value = true;
        setTimeout(() => {
            invalidInputForm.value = false;
        }, 5000);
    } catch (error: any) {
        const msg =
            error?.response?.data?.message ||
            (error instanceof Error ? error.message : String(error));
        errorMessage.value = msg;
        logFrontend(
            'AnnuallyPricingPage:handleStartCheckout:error',
            { error: msg, invalidInputForm: true },
            'frontend',
        );
        invalidInputForm.value = true;
        setTimeout(() => {
            invalidInputForm.value = false;
        }, 5000);
    } finally {
        logFrontend(
            'AnnuallyPricingPage:handleStartCheckout:finally',
            { loading: false },
            'frontend',
        );
        loading.value = false;
    }
}

onMounted(() => {
    fetchCurrentUser();
});
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle class="text-2xl font-bold">
                Countin Cookies Premium Annually
            </CardTitle>
            <div class="mb-4 flex items-center justify-center">
                <AppLogoIcon class="app-logo fill-current text-foreground" />
            </div>
            <CardDescription>
                Track spending, uncover trends, and take control of your finances.
            </CardDescription>
        </CardHeader>
        <CardContent>
            <p class="text-foreground">
                <span class="priceOrange font-bold">$85</span>
                <span> per year</span>
            </p>
            <p class="text-sm text-muted-foreground">
                That's $7.08 per month. A savings of $35 a year!
            </p>
        </CardContent>
        <CardFooter class="flex-col gap-2">
            <div v-if="invalidInputForm" class="text-center text-sm font-semibold text-red-700 dark:text-red-400">
                {{ errorMessage || 'Unable to start checkout. Please try again.' }}
            </div>

            <Button id="annual" type="button" :disabled="loading"
                class="w-full cursor-pointer bg-[#ff6600] text-white hover:bg-[#e55c00] dark:bg-[#ff6600] dark:hover:bg-[#e55c00]"
                @click="handleStartCheckout">
                {{ loading ? 'Starting Checkout...' : 'Start My Free Annual Trial' }}
            </Button>
        </CardFooter>
    </Card>
</template>