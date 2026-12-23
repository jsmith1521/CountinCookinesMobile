<script setup lang="ts">
import AlertError from '@/components/AlertError.vue';
import InputError from '@/components/InputError.vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { useTwoFactorAuth } from '@/composables/useTwoFactorAuth';
import { useClipboard } from '@vueuse/core';
import { Check, Copy, Loader2 } from 'lucide-vue-next';
import { computed, nextTick, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import axios from 'axios';
import { type User } from '@/types/user';

interface Props {
    requiresConfirmation: boolean;
    twoFactorEnabled: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{
    (e: 'confirmed'): void;
}>();

const isOpen = defineModel<boolean>('isOpen');
const route = useRoute();
const router = useRouter();
const user = ref<Partial<User>>({});
const { copy, copied } = useClipboard();
const { qrCodeSvg, manualSetupKey, clearSetupData, fetchSetupData, errors } =
    useTwoFactorAuth();

const showVerificationStep = ref(false);
const code = ref<string>('');
const confirmProcessing = ref<boolean>(false);
const codeError = ref<string>('');

const pinInputContainerRef = ref<HTMLElement | null>(null);

const modalConfig = computed<{
    title: string;
    description: string;
    buttonText: string;
}>(() => {
    if (props.twoFactorEnabled) {
        return {
            title: 'Two-Factor Authentication Enabled',
            description:
                'Two-factor authentication is now enabled. Scan the QR code or enter the setup key in your authenticator app.',
            buttonText: 'Close',
        };
    }

    if (showVerificationStep.value) {
        return {
            title: 'Verify Authentication Code',
            description: 'Enter the 6-digit code from your authenticator app',
            buttonText: 'Continue',
        };
    }

    return {
        title: 'Enable Two-Factor Authentication',
        description:
            'To finish enabling two-factor authentication, scan the QR code or enter the setup key in your authenticator app',
        buttonText: 'Continue',
    };
});

const handleModalNextStep = () => {
    if (props.requiresConfirmation) {
        showVerificationStep.value = true;

        nextTick(() => {
            pinInputContainerRef.value?.querySelector('input')?.focus();
        });

        return;
    }

    clearSetupData();
    isOpen.value = false;
};

async function fetchCurrentUser() {
    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        if (userData) {
            user.value = userData;
        }
    } catch (error) {
        console.error('Failed to load user in 2FA setup modal:', error);
    }
}

async function redirectToDashboard() {
    try {
        await axios.delete('/api/user/custom-disable-2fa', {
            params: {
                user: user.value,
            },
        });
    } catch (error) {
        console.error('Failed to run custom-disable-2fa cleanup:', error);
    }

    if (route.path === '/settings/setup-two-factor') {
        router.push('/dashboard');
    }
}

async function confirmTwoFactor(event: Event) {
    event.preventDefault();
    codeError.value = '';
    confirmProcessing.value = true;

    try {
        const response = await axios.post(
            '/api/user/confirmed-two-factor-authentication',
            {
                code: code.value,
            },
        );

        const isSuccess =
            response.status >= 200 &&
            response.status < 300 &&
            response.data?.status !== 422 &&
            response.data?.status !== 500;

        if (isSuccess) {
            code.value = '';
            clearSetupData();
            emit('confirmed');
            isOpen.value = false;
            await redirectToDashboard();
        } else {
            codeError.value =
                response.data?.errors?.confirmTwoFactorAuthentication?.code?.[0] ||
                response.data?.errors?.code?.[0] ||
                response.data?.message ||
                'Invalid authentication code.';
            code.value = '';
        }
    } catch (error: any) {
        codeError.value =
            error?.response?.data?.errors?.confirmTwoFactorAuthentication?.code?.[0] ||
            error?.response?.data?.errors?.code?.[0] ||
            error?.response?.data?.message ||
            'Invalid authentication code.';
        code.value = '';
    }

    confirmProcessing.value = false;
}

const resetModalState = () => {
    if (props.twoFactorEnabled) {
        clearSetupData();
    }

    showVerificationStep.value = false;
    code.value = '';
    codeError.value = '';
};

watch(
    () => isOpen.value,
    async (openVal: boolean | undefined) => {
        if (!openVal) {
            resetModalState();
            return;
        }

        if (!user.value?.id) {
            await fetchCurrentUser();
        }

        if (!qrCodeSvg.value) {
            await fetchSetupData();
        }
    },
);
</script>

<template>
    <Dialog :open="isOpen" @update:open="isOpen = $event">
        <DialogContent class="sm:max-w-md">
            <DialogHeader class="flex items-center justify-center">
                <AppLogoIcon class="h-25" />
                <DialogTitle>{{ modalConfig.title }}</DialogTitle>
                <DialogDescription class="text-center">
                    {{ modalConfig.description }}
                </DialogDescription>
            </DialogHeader>

            <div class="relative flex w-auto flex-col items-center justify-center space-y-5">
                <template v-if="!showVerificationStep">
                    <AlertError v-if="errors?.length" :errors="errors" />
                    <template v-else>
                        <div class="relative mx-auto flex max-w-md items-center overflow-hidden">
                            <div
                                class="relative mx-auto aspect-square w-64 overflow-hidden rounded-lg border border-border">
                                <div v-if="!qrCodeSvg"
                                    class="absolute inset-0 z-10 flex aspect-square h-auto w-full animate-pulse items-center justify-center bg-background">
                                    <Loader2 class="size-6 animate-spin" />
                                </div>
                                <div v-else class="relative z-10 overflow-hidden border p-5">
                                    <div v-html="qrCodeSvg"
                                        class="flex aspect-square size-full items-center justify-center" />
                                </div>
                            </div>
                        </div>

                        <div class="flex w-full items-center space-x-5">
                            <Button type="button" class="w-full" @click="handleModalNextStep">
                                {{ modalConfig.buttonText }}
                            </Button>
                        </div>

                        <div class="relative flex w-full items-center justify-center">
                            <div class="absolute inset-0 top-1/2 h-px w-full bg-border" />
                            <span class="relative bg-card px-2 py-1">or, enter the code manually</span>
                        </div>

                        <div class="flex w-full items-center justify-center space-x-2">
                            <div class="flex w-full items-stretch overflow-hidden rounded-xl border border-border">
                                <div v-if="!manualSetupKey"
                                    class="flex h-full w-full items-center justify-center bg-muted p-3">
                                    <Loader2 class="size-4 animate-spin" />
                                </div>
                                <template v-else>
                                    <input type="text" readonly :value="manualSetupKey"
                                        class="h-full w-full bg-background p-3 text-foreground" />
                                    <button type="button" @click="copy(manualSetupKey || '')"
                                        class="relative block h-auto border-l border-border px-3 hover:bg-muted">
                                        <Check v-if="copied" class="w-4 text-green-500" />
                                        <Copy v-else class="w-4" />
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </template>

                <template v-else>
                    <form @submit.prevent="confirmTwoFactor">
                        <input type="hidden" name="code" :value="code" />
                        <div ref="pinInputContainerRef" class="relative w-full space-y-3">
                            <div class="flex w-full flex-col items-center justify-center space-y-3 py-2">
                                <InputOTP id="otp" v-model="code" :maxlength="6" required>
                                    <InputOTPGroup
                                        class="gap-2.5 *:data-[slot=input-otp-slot]:rounded-md *:data-[slot=input-otp-slot]:border">
                                        <InputOTPSlot autofocus v-for="(id, index) in 6" :key="id" :index="index"
                                            :disabled="confirmProcessing" />
                                    </InputOTPGroup>
                                </InputOTP>
                                <InputError :message="codeError" />
                            </div>

                            <div class="flex w-full items-center space-x-5">
                                <Button type="button" variant="outline" class="w-auto flex-1"
                                    @click="showVerificationStep = false" :disabled="confirmProcessing">
                                    Back
                                </Button>
                                <Button type="submit" class="w-auto flex-1" :disabled="confirmProcessing || code.length < 6
                                    ">
                                    Confirm
                                </Button>
                            </div>
                        </div>
                    </form>
                </template>
            </div>
        </DialogContent>
    </Dialog>
</template>