<script setup lang="ts">
import HeadingSmall from '@/components/HeadingSmall.vue';
import TwoFactorSetupModal from '@/components/TwoFactorSetupModal.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { BreadcrumbItem } from '@/types';
import { type User } from '@/types/user';
import { logFrontend } from '@/lib/utils';
import axios from 'axios';
import { ShieldCheck } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';
import { useRouter } from 'vue-router';

interface Props {
    requiresConfirmation?: boolean;
    twoFactorEnabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    requiresConfirmation: false,
    twoFactorEnabled: false,
});

const router = useRouter();
const user = ref<Partial<User>>({});
const requiresConfirm = ref<boolean>(props.requiresConfirmation);
const isEnabled = ref<boolean>(props.twoFactorEnabled);
const processing = ref<boolean>(false);
const errorMessage = ref<string>('');

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Two-Factor Authentication',
        href: '/settings/two-factor',
    },
];

const { hasSetupData, clearTwoFactorAuthData } = useTwoFactorAuth();
const hasSetupDataRef = ref(hasSetupData);
const showSetupModal = ref<boolean>(false);

async function fetchCurrentUser() {
    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        if (userData) {
            user.value = userData;
        }
    } catch (error) {
        console.error('Failed to load user for 2FA setup:', error);
    }
}

async function handleEnableTwoFactor() {
    errorMessage.value = '';
    processing.value = true;

    try {
        logFrontend(
            'SetupTwoFactor:handleEnableTwoFactor:callFunction',
            { path: '/api/user/two-factor-authentication' },
            'frontend',
        );

        const response = await axios.post('/api/user/two-factor-authentication');
        if (response.status >= 200 && response.status < 300) {
            if (typeof response.data?.requiresConfirmation === 'boolean') {
                requiresConfirm.value = response.data.requiresConfirmation;
            }
            showSetupModal.value = true;
        } else {
            errorMessage.value =
                response.data?.message || 'Unable to start two-factor setup.';
        }
    } catch (error: any) {
        errorMessage.value =
            error?.response?.data?.message ||
            'Unable to start two-factor setup. Please try again.';
        logFrontend(
            'SetupTwoFactor:handleEnableTwoFactor:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

async function skipSetup(event: Event) {
    event.preventDefault();
    errorMessage.value = '';
    processing.value = true;

    try {
        logFrontend(
            'SetupTwoFactor:skipSetup:callFunction',
            { path: '/api/user/custom-skip-2fa' },
            'frontend',
        );

        const response = await axios.post('/api/user/custom-skip-2fa', {
            user: user.value,
        });

        if (response.status === 200) {
            router.push('/dashboard');
            return;
        }

        errorMessage.value =
            response.data?.message || 'Unable to skip two-factor setup.';
    } catch (error: any) {
        errorMessage.value =
            error?.response?.data?.message ||
            'Unable to skip two-factor setup. Please try again.';
        logFrontend(
            'SetupTwoFactor:skipSetup:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

onMounted(async () => {
    document.title = 'Setup Two-Factor Authentication';
    await fetchCurrentUser();
});

onUnmounted(() => {
    clearTwoFactorAuthData();
});
</script>

<template>
    <AuthLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6">
            <HeadingSmall title="Two-Factor Authentication"
                description="Your privacy and security are our top priority. Enabling two-factor authentication helps ensure that only you can access your account, even if someone else gets your password. Once enabled, you'll enter a secure 6-digit code from a TOTP app on your phone each time you log in." />

            <Alert v-if="errorMessage" variant="destructive">
                <AlertTitle>Error</AlertTitle>
                <AlertDescription>{{ errorMessage }}</AlertDescription>
            </Alert>

            <div class="flex flex-col items-start justify-start space-y-4">
                <Badge variant="destructive">Disabled</Badge>

                <p class="text-muted-foreground">
                    You can skip setup for now, but we'll remind you again the next time you log in. After you enable
                    and verify two-factor authentication, this message will no longer appear. You can also turn it on
                    anytime from your Settings page.
                </p>

                <div class="flex flex-wrap items-center">
                    <Button v-if="hasSetupDataRef" type="button" class="cursor-pointer" @click="showSetupModal = true">
                        <ShieldCheck />Continue Setup
                    </Button>
                    <Button v-else type="button" :disabled="processing" class="cursor-pointer"
                        @click="handleEnableTwoFactor">
                        <ShieldCheck />Enable 2FA
                    </Button>
                    <Button id="skipSetup" type="button" v-if="!hasSetupDataRef" @click="skipSetup"
                        :disabled="processing" class="ml-3 cursor-pointer">
                        <ShieldCheck />Skip Setup
                    </Button>
                </div>
            </div>

            <TwoFactorSetupModal v-model:isOpen="showSetupModal" :requiresConfirmation="requiresConfirm"
                :twoFactorEnabled="isEnabled" />
        </div>
    </AuthLayout>
</template>