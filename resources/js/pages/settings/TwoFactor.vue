<script setup lang="ts">
import HeadingSmall from '@/components/HeadingSmall.vue';
import TwoFactorRecoveryCodes from '@/components/TwoFactorRecoveryCodes.vue';
import TwoFactorSetupModal from '@/components/TwoFactorSetupModal.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { type BreadcrumbItem } from '@/types';
import { logFrontend } from '@/lib/utils';
import axios from 'axios';
import { ShieldBan, ShieldCheck } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';

interface Props {
    requiresConfirmation?: boolean;
    twoFactorEnabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    requiresConfirmation: false,
    twoFactorEnabled: false,
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Two-Factor Authentication',
        href: '/settings/two-factor',
    },
];

const { hasSetupData, clearTwoFactorAuthData } = useTwoFactorAuth();
const showSetupModal = ref<boolean>(false);
const isEnabled = ref<boolean>(props.twoFactorEnabled);
const requiresConfirm = ref<boolean>(props.requiresConfirmation);
const processing = ref<boolean>(false);
const errorMessage = ref<string>('');

async function fetchTwoFactorStatus() {
    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        if (userData) {
            if (typeof userData.two_factor_enabled === 'boolean') {
                isEnabled.value = userData.two_factor_enabled;
            } else if (userData.two_factor_secret) {
                isEnabled.value = Boolean(userData.two_factor_confirmed_at || true);
            }
        }
    } catch (error) {
        console.error('Failed to load two-factor status:', error);
    }
}

async function handleEnableTwoFactor() {
    errorMessage.value = '';
    processing.value = true;

    try {
        logFrontend(
            'TwoFactor:handleEnableTwoFactor:callFunction',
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
            'TwoFactor:handleEnableTwoFactor:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

async function handleDisableTwoFactor() {
    errorMessage.value = '';
    processing.value = true;

    try {
        logFrontend(
            'TwoFactor:handleDisableTwoFactor:callFunction',
            { path: '/api/user/two-factor-authentication' },
            'frontend',
        );

        const response = await axios.delete('/api/user/two-factor-authentication');
        if (response.status >= 200 && response.status < 300) {
            isEnabled.value = false;
            showSetupModal.value = false;
            clearTwoFactorAuthData();
        } else {
            errorMessage.value =
                response.data?.message || 'Unable to disable two-factor authentication.';
        }
    } catch (error: any) {
        errorMessage.value =
            error?.response?.data?.message ||
            'Unable to disable two-factor authentication. Please try again.';
        logFrontend(
            'TwoFactor:handleDisableTwoFactor:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

onMounted(async () => {
    document.title = 'Two-Factor Authentication';
    await fetchTwoFactorStatus();
});

onUnmounted(() => {
    clearTwoFactorAuthData();
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall title="Two-Factor Authentication"
                    description="Your privacy and security are our top priority. Enabling two-factor authentication helps protect your data and ensure that only you can access your account, even if someone else gets your password. Once enabled, you'll enter a secure 6-digit code from a TOTP app on your phone each time you log in." />

                <Alert v-if="errorMessage" variant="destructive">
                    <AlertTitle>Error</AlertTitle>
                    <AlertDescription>{{ errorMessage }}</AlertDescription>
                </Alert>

                <div v-if="!isEnabled" class="flex flex-col items-start justify-start space-y-4">
                    <Badge variant="destructive">Disabled</Badge>

                    <p class="text-muted-foreground">
                        You can skip setup for now, but we'll remind you again the next time you log in. After you
                        enable
                        and verify two-factor authentication, this message will no longer appear. You can also turn it
                        on
                        anytime from your Settings page.
                    </p>

                    <div>
                        <Button v-if="hasSetupData" class="cursor-pointer" @click="showSetupModal = true">
                            <ShieldCheck />Continue Setup
                        </Button>
                        <Button v-else type="button" :disabled="processing" class="cursor-pointer"
                            @click="handleEnableTwoFactor">
                            <ShieldCheck />Enable 2FA
                        </Button>
                    </div>
                </div>

                <div v-else class="flex flex-col items-start justify-start space-y-4">
                    <Badge variant="default">Enabled</Badge>

                    <p class="text-muted-foreground">
                        With two-factor authentication enabled, you will be
                        prompted for a secure, random pin during login, which
                        you can retrieve from the TOTP-supported application on
                        your phone.
                    </p>

                    <TwoFactorRecoveryCodes />

                    <div class="relative inline">
                        <Button type="button" variant="destructive" class="cursor-pointer" :disabled="processing"
                            @click="handleDisableTwoFactor">
                            <ShieldBan />
                            Disable 2FA
                        </Button>
                    </div>
                </div>

                <TwoFactorSetupModal v-model:isOpen="showSetupModal" :requiresConfirmation="requiresConfirm"
                    :twoFactorEnabled="isEnabled" />
            </div>
        </SettingsLayout>
    </AppLayout>
</template>