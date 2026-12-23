<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    PinInput,
    PinInputGroup,
    PinInputSlot,
} from '@/components/ui/pin-input';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { logFrontend } from '@/lib/utils';
import axios from 'axios';
import { computed, onMounted, reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';

interface AuthConfigContent {
    title: string;
    description: string;
    toggleText: string;
}

const route = useRoute();
const router = useRouter();

const showRecoveryInput = ref<boolean>(false);
const code = ref<number[]>([]);
const recoveryCode = ref<string>('');
const processing = ref<boolean>(false);
const errors = reactive<{
    code?: string;
    recovery_code?: string;
}>({});

const codeValue = computed<string>(() => code.value.join(''));

const authConfigContent = computed<AuthConfigContent>(() => {
    if (showRecoveryInput.value) {
        return {
            title: 'Enter Recovery Code',
            description:
                'Please confirm access to your account by entering one of your emergency recovery codes.',
            toggleText: 'login using an authentication code',
        };
    }

    return {
        title: 'Enter Authentication Code',
        description:
            'Enter the authentication code provided by your authenticator application.',
        toggleText: 'login using a recovery code',
    };
});

function clearErrors() {
    delete errors.code;
    delete errors.recovery_code;
}

function toggleRecoveryMode() {
    showRecoveryInput.value = !showRecoveryInput.value;
    clearErrors();
    code.value = [];
    recoveryCode.value = '';
}

function applyAuthPayload(data: any) {
    const token = data?.token || data?.access_token;
    if (token) {
        localStorage.setItem('token', token);
        localStorage.setItem('auth_token', token);
        axios.defaults.headers.common.Authorization = `Bearer ${token}`;
    }
    if (data?.user) {
        localStorage.setItem('user', JSON.stringify(data.user));
    }
}

async function submitChallenge(payload: Record<string, string>) {
    clearErrors();
    processing.value = true;

    try {
        logFrontend(
            'TwoFactorChallenge:submitChallenge:callFunction',
            { path: '/api/two-factor-challenge' },
            'frontend',
        );

        const response = await axios.post('/api/two-factor-challenge', payload);
        const isSuccess =
            response.status >= 200 &&
            response.status < 300 &&
            response.data?.status !== 422 &&
            response.data?.status !== 500;

        if (isSuccess) {
            applyAuthPayload(response.data);
            code.value = [];
            recoveryCode.value = '';
            const redirectTo =
                typeof route.query.redirect === 'string' && route.query.redirect
                    ? route.query.redirect
                    : '/dashboard';
            await router.push(redirectTo);
            return;
        }

        if (payload.recovery_code !== undefined) {
            errors.recovery_code =
                response.data?.errors?.recovery_code?.[0] ||
                response.data?.message ||
                'Invalid recovery code.';
            recoveryCode.value = '';
        } else {
            errors.code =
                response.data?.errors?.code?.[0] ||
                response.data?.message ||
                'Invalid authentication code.';
            code.value = [];
        }
    } catch (error: any) {
        const validationErrors = error?.response?.data?.errors;
        if (payload.recovery_code !== undefined) {
            errors.recovery_code =
                validationErrors?.recovery_code?.[0] ||
                error?.response?.data?.message ||
                'Invalid recovery code.';
            recoveryCode.value = '';
        } else {
            errors.code =
                validationErrors?.code?.[0] ||
                error?.response?.data?.message ||
                'Invalid authentication code.';
            code.value = [];
        }

        logFrontend(
            'TwoFactorChallenge:submitChallenge:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

async function handleOtpSubmit(event: Event) {
    event.preventDefault();
    await submitChallenge({ code: codeValue.value });
}

async function handleRecoverySubmit(event: Event) {
    event.preventDefault();
    await submitChallenge({ recovery_code: recoveryCode.value.trim() });
}

onMounted(() => {
    document.title = 'Two-Factor Authentication';
});
</script>

<template>
    <AuthLayout :title="authConfigContent.title" :description="authConfigContent.description">
        <div class="space-y-6">
            <template v-if="!showRecoveryInput">
                <form class="space-y-4" @submit="handleOtpSubmit">
                    <input type="hidden" name="code" :value="codeValue" />
                    <div class="flex flex-col items-center justify-center space-y-3 text-center">
                        Verification code
                        <div class="flex w-full items-center justify-center">
                            <PinInput id="otp" placeholder="" v-model="code" type="number" otp>
                                <PinInputGroup class="gap-1">
                                    <template v-for="(id, index) in 6" :key="id">
                                        <PinInputSlot :index="index" :disabled="processing" autofocus
                                            class="rounded-md border" />
                                    </template>
                                </PinInputGroup>
                            </PinInput>
                        </div>
                        <InputError :message="errors.code" />
                    </div>
                    <Button type="submit" class="w-full cursor-pointer" :disabled="processing">
                        Verify
                    </Button>
                    <div class="text-center text-sm text-muted-foreground">
                        <span>or you can </span>
                        <button type="button"
                            class="cursor-pointer text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                            @click="toggleRecoveryMode">
                            {{ authConfigContent.toggleText }}
                        </button>
                    </div>
                </form>
            </template>

            <template v-else>
                <form class="space-y-4" @submit="handleRecoverySubmit">
                    <Input v-model="recoveryCode" name="recovery_code" type="text" placeholder="Enter recovery code"
                        :autofocus="showRecoveryInput" required />
                    <InputError :message="errors.recovery_code" />
                    <Button type="submit" class="w-full cursor-pointer" :disabled="processing">
                        Continue
                    </Button>

                    <div class="text-center text-sm text-muted-foreground">
                        <span>or you can </span>
                        <button type="button"
                            class="cursor-pointer text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                            @click="toggleRecoveryMode">
                            {{ authConfigContent.toggleText }}
                        </button>
                    </div>
                </form>
            </template>
        </div>
    </AuthLayout>
</template>