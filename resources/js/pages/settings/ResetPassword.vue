<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Alert, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, reactive, ref } from 'vue';
import { useRoute } from 'vue-router';
import { type BreadcrumbItem } from '@/types';
import { logFrontend } from '@/lib/utils';
import axios from 'axios';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';

const props = defineProps<{
    token?: string;
    email?: string;
}>();

const route = useRoute();

const token = ref<string>(
    props.token ||
    (route.params.token as string) ||
    (route.query.token as string) ||
    '',
);
const inputEmail = ref<string>(
    props.email || (route.query.email as string) || '',
);
const password = ref<string>('');
const passwordConfirmation = ref<string>('');

const processing = ref<boolean>(false);
const showAlert = ref<boolean>(false);
const errors = reactive<{
    email?: string;
    password?: string;
    password_confirmation?: string;
}>({});

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Reset Password',
        href: route.fullPath || '/settings/password',
    },
];

function clearErrors() {
    delete errors.email;
    delete errors.password;
    delete errors.password_confirmation;
}

async function handleSubmit() {
    clearErrors();
    processing.value = true;

    try {
        logFrontend(
            'ResetPassword:handleSubmit:callFunction',
            { path: '/api/reset-password' },
            'frontend',
        );

        const response = await axios.post('/api/reset-password', {
            token: token.value,
            email: inputEmail.value,
            password: password.value,
            password_confirmation: passwordConfirmation.value,
        });

        const isSuccess =
            response.status >= 200 &&
            response.status < 300 &&
            response.data?.status !== 422 &&
            response.data?.status !== 500;

        if (isSuccess) {
            password.value = '';
            passwordConfirmation.value = '';
            showAlert.value = true;
            setTimeout(() => {
                showAlert.value = false;
            }, 5000);
        } else if (response.data?.errors) {
            errors.email = response.data.errors.email?.[0];
            errors.password = response.data.errors.password?.[0];
            errors.password_confirmation =
                response.data.errors.password_confirmation?.[0];
        }
    } catch (error: any) {
        const validationErrors = error?.response?.data?.errors;
        if (validationErrors) {
            errors.email = validationErrors.email?.[0];
            errors.password = validationErrors.password?.[0];
            errors.password_confirmation =
                validationErrors.password_confirmation?.[0];
        } else if (error?.response?.data?.message) {
            errors.password = error.response.data.message;
        }

        logFrontend(
            'ResetPassword:handleSubmit:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
    }

    processing.value = false;
}

onMounted(async () => {
    document.title = 'Reset Password';

    if (!inputEmail.value) {
        try {
            const response = await axios.get('/api/user');
            const userData = response.data?.user ?? response.data;
            if (userData?.email) {
                inputEmail.value = userData.email;
            }
        } catch (error) {
            console.error('Failed to load user email:', error);
        }
    }
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <SettingsLayout>
            <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;"
                v-if="showAlert">
                <Alert style="color: green">
                    <AlertTitle>Your Password Has Been Reset</AlertTitle>
                </Alert>
            </div>

            <form @submit.prevent="handleSubmit">
                <div class="grid gap-6">
                    <div class="grid gap-2">
                        <Label for="email">Email</Label>
                        <Input id="email" type="email" name="email" autocomplete="email" v-model="inputEmail"
                            class="mt-1 block w-full" readonly />
                        <InputError :message="errors.email" class="mt-2" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="password">Password</Label>
                        <Input id="password" type="password" name="password" v-model="password"
                            autocomplete="new-password" class="mt-1 block w-full" autofocus required
                            placeholder="Password" />
                        <InputError :message="errors.password" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="password_confirmation">
                            Confirm Password
                        </Label>
                        <Input id="password_confirmation" type="password" name="password_confirmation"
                            v-model="passwordConfirmation" autocomplete="new-password" class="mt-1 block w-full"
                            required placeholder="Confirm password" />
                        <InputError :message="errors.password_confirmation" />
                    </div>

                    <Button type="submit" class="mt-4 w-full cursor-pointer" :disabled="processing"
                        data-test="reset-password-button">
                        <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                        Reset password
                    </Button>
                </div>
            </form>
        </SettingsLayout>
    </AppLayout>
</template>