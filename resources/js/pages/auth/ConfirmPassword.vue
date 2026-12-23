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
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();

const password = ref<string>('');
const processing = ref<boolean>(false);
const errors = reactive<{ password?: string }>({});

function clearErrors() {
    delete errors.password;
}

async function handleSubmit() {
    clearErrors();
    processing.value = true;

    try {
        logFrontend(
            'ConfirmPassword:handleSubmit:callFunction',
            { path: '/api/user/confirm-password' },
            'frontend',
        );

        const response = await axios.post('/api/user/confirm-password', {
            password: password.value,
        });

        const isSuccess =
            response.status >= 200 &&
            response.status < 300 &&
            response.data?.status !== 422 &&
            response.data?.status !== 500;

        if (isSuccess) {
            password.value = '';
            const redirectTo =
                typeof route.query.redirect === 'string' && route.query.redirect
                    ? route.query.redirect
                    : '/dashboard';
            await router.push(redirectTo);
            return;
        }

        if (response.data?.errors?.password?.[0]) {
            errors.password = response.data.errors.password[0];
        } else if (response.data?.message) {
            errors.password = response.data.message;
        }
    } catch (error: any) {
        if (error?.response?.data?.errors?.password?.[0]) {
            errors.password = error.response.data.errors.password[0];
        } else if (error?.response?.data?.message) {
            errors.password = error.response.data.message;
        }

        logFrontend(
            'ConfirmPassword:handleSubmit:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

onMounted(() => {
    document.title = 'Confirm password';
});
</script>

<template>
    <AuthLayout title="Confirm your password"
        description="This is a secure area of the application. Please confirm your password before continuing.">
        <form @submit.prevent="handleSubmit">
            <div class="space-y-6">
                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <Input id="password" type="password" name="password" v-model="password" class="mt-1 block w-full"
                        required autocomplete="current-password" autofocus />

                    <InputError :message="errors.password" />
                </div>

                <div class="flex items-center">
                    <Button type="submit" class="w-full cursor-pointer" :disabled="processing"
                        data-test="confirm-password-button">
                        <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                        Confirm Password
                    </Button>
                </div>
            </div>
        </form>
    </AuthLayout>
</template>