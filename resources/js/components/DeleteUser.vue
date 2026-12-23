<script setup lang="ts">
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

// Components
import HeadingSmall from '@/components/HeadingSmall.vue';
import InputError from '@/components/InputError.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { logFrontend } from '@/lib/utils';

const router = useRouter();
const passwordInput = ref<InstanceType<typeof Input> | null>(null);
const password = ref<string>('');
const errors = reactive<{ password?: string }>({});

const invalidInputForm = ref<boolean>(false);
const processing = ref<boolean>(false);

function clearErrors() {
    delete errors.password;
}

function resetForm() {
    password.value = '';
    clearErrors();
}

function clearAuthSession() {
    localStorage.removeItem('token');
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user');
    delete axios.defaults.headers.common.Authorization;
}

async function handleSubmit(event: Event) {
    event.preventDefault();
    clearErrors();
    processing.value = true;

    try {
        logFrontend(
            'DeleteUser:handleSubmit:callFunction',
            { path: '/api/profile/destroy' },
            'frontend',
        );

        const response = await axios.delete('/api/profile/destroy', {
            data: {
                password: password.value,
            },
        });

        const isSuccess =
            response.status >= 200 &&
            response.status < 300 &&
            response.data?.status !== 422 &&
            response.data?.status !== 500;

        if (isSuccess) {
            resetForm();
            clearAuthSession();
            router.push('/login');
            return;
        }

        if (response.data?.errors?.password?.[0]) {
            errors.password = response.data.errors.password[0];
        } else if (response.data?.message) {
            errors.password = response.data.message;
        }
        passwordInput.value?.$el?.focus();
        invalidInputForm.value = true;
        setTimeout(() => {
            invalidInputForm.value = false;
        }, 5000);
    } catch (error: any) {
        const validationMsg =
            error?.response?.data?.errors?.password?.[0] ||
            error?.response?.data?.message;
        if (validationMsg) {
            errors.password = validationMsg;
        }
        passwordInput.value?.$el?.focus();

        logFrontend(
            'DeleteUser:handleSubmit:error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
        invalidInputForm.value = true;
        setTimeout(() => {
            invalidInputForm.value = false;
        }, 5000);
    }

    processing.value = false;
}
</script>

<template>
    <div class="space-y-6">
        <HeadingSmall title="Delete account" description="Delete your account and all of its resources" />
        <div class="space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10">
            <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;"
                v-if="invalidInputForm">
                <Alert variant="destructive">
                    <AlertTitle>Error</AlertTitle>
                    <AlertDescription class="text-center">
                        {{ errors.password || 'There is an error deleting your account. Please try again.' }}
                    </AlertDescription>
                </Alert>
            </div>
            <div class="relative space-y-0.5 text-red-600 dark:text-red-100">
                <p class="font-medium">Warning</p>
                <p class="text-sm">
                    Please proceed with caution, this cannot be undone.
                </p>
            </div>
            <Dialog>
                <DialogTrigger as-child>
                    <Button variant="destructive" data-test="delete-user-button">
                        Delete account
                    </Button>
                </DialogTrigger>
                <DialogContent>
                    <form @submit.prevent.stop="handleSubmit" class="space-y-6">
                        <DialogHeader class="space-y-3">
                            <DialogTitle>
                                Are you sure you want to delete your account?
                            </DialogTitle>
                            <DialogDescription>
                                Once your account is deleted, all of its
                                resources and data will also be permanently
                                deleted. Please enter your password to confirm
                                you would like to permanently delete your
                                account.
                            </DialogDescription>
                        </DialogHeader>

                        <div class="grid gap-2">
                            <Label for="password" class="sr-only">Password</Label>
                            <Input id="password" type="password" name="password" ref="passwordInput" v-model="password"
                                placeholder="Password" required />
                            <InputError :message="errors.password" />
                        </div>

                        <DialogFooter class="gap-2">
                            <DialogClose as-child>
                                <Button type="button" variant="secondary" @click="resetForm">
                                    Cancel
                                </Button>
                            </DialogClose>

                            <Button type="submit" variant="destructive" :disabled="processing"
                                data-test="confirm-delete-user-button">
                                Delete account
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </div>
</template>