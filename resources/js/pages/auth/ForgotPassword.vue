<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { logFrontend } from '@/lib/utils';
import axios from 'axios';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps<{
    status?: string;
}>();

const router = useRouter();

const email = ref<string>('');
const statusMessage = ref<string>(props.status ?? '');
const processing = ref<boolean>(false);
const errors = reactive<{ email?: string }>({});

function clearErrors() {
    delete errors.email;
}

async function handleSubmit() {
    clearErrors();
    statusMessage.value = '';
    processing.value = true;

    try {
        logFrontend(
            'ForgotPassword:handleSubmit:callFunction',
            { path: '/api/forgot-password' },
            'frontend',
        );

        const response = await axios.post('/api/forgot-password', {
            email: email.value.trim(),
        });

        const isSuccess =
            response.status >= 200 &&
            response.status < 300 &&
            response.data?.status !== 422 &&
            response.data?.status !== 500;

        if (isSuccess) {
            statusMessage.value =
                response.data?.message ||
                response.data?.status ||
                'We have emailed your password reset link.';
            email.value = '';
        } else if (response.data?.errors?.email?.[0]) {
            errors.email = response.data.errors.email[0];
        } else if (response.data?.message) {
            errors.email = response.data.message;
        }
    } catch (error: any) {
        if (error?.response?.data?.errors?.email?.[0]) {
            errors.email = error.response.data.errors.email[0];
        } else if (error?.response?.data?.message) {
            errors.email = error.response.data.message;
        }

        logFrontend(
            'ForgotPassword:handleSubmit:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

onMounted(() => {
    document.title = 'Forgot password';
});
</script>

<template>
    <AuthLayout title="Forgot password" description="Enter your email to receive a password reset link">
        <div v-if="statusMessage" class="mb-4 text-center text-sm font-medium text-green-600 dark:text-green-400">
            {{ statusMessage }}
        </div>

        <div class="space-y-6">
            <form @submit.prevent="handleSubmit">
                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input id="email" type="email" name="email" v-model="email" autocomplete="off" autofocus required
                        placeholder="email@example.com" />
                    <InputError :message="errors.email" />
                </div>

                <div class="my-6 flex items-center justify-start">
                    <Button type="submit" class="w-full cursor-pointer" :disabled="processing"
                        data-test="email-password-reset-link-button">
                        <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                        Email password reset link
                    </Button>
                </div>
            </form>

            <div class="space-x-1 text-center text-sm text-muted-foreground">
                <span>Or return back to sign in</span>
                <button type="button"
                    class="cursor-pointer text-foreground underline underline-offset-4 hover:opacity-80"
                    @click="router.push('/login')">
                    log in
                </button>
            </div>
        </div>
    </AuthLayout>
</template>