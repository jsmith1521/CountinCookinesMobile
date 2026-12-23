<script setup lang="ts">
import { ref, reactive } from 'vue';
import axios from 'axios';
import HeadingSmall from '@/components/HeadingSmall.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import InputError from '@/components/InputError.vue';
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

const passwordInput = ref<InstanceType<typeof Input> | null>(null);
const password = ref<string>('');
const errors = reactive<{ password?: string }>({});

const invalidInputForm = ref<boolean>(false);
const processing = ref<boolean>(false);
const showAlert = ref<boolean>(false);

function clearErrors() {
    delete errors.password;
}

function resetForm() {
    password.value = '';
    clearErrors();
}

async function handleSubmit(event: Event) {
    event.preventDefault();
    clearErrors();
    processing.value = true;

    try {
        logFrontend(
            'DeletePremium:handleSubmit:callFunction',
            { path: '/api/settings/deletePremiumSubscription' },
            'frontend',
        );

        const response = await axios.post('/api/settings/deletePremiumSubscription', {
            password: password.value,
        });

        const isSuccess =
            response.status >= 200 &&
            response.status < 300 &&
            response.data?.status !== 422 &&
            response.data?.status !== 500;

        if (isSuccess) {
            showAlert.value = true;
            resetForm();
            setTimeout(() => {
                showAlert.value = false;
            }, 5000);
        } else {
            if (response.data?.errors?.password?.[0]) {
                errors.password = response.data.errors.password[0];
            } else if (response.data?.message) {
                errors.password = response.data.message;
            }
            passwordInput.value?.$el?.focus();
            logFrontend(
                'DeletePremium:handleSubmit:error',
                { error: response.data?.message || 'Failed to delete subscription' },
                'frontend',
            );
            invalidInputForm.value = true;
            setTimeout(() => {
                invalidInputForm.value = false;
            }, 5000);
        }
    } catch (error: any) {
        const validationMsg =
            error?.response?.data?.errors?.password?.[0] ||
            error?.response?.data?.message;
        if (validationMsg) {
            errors.password = validationMsg;
        }
        passwordInput.value?.$el?.focus();

        logFrontend(
            'DeletePremium:handleSubmit:error',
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
        <HeadingSmall title="Delete premium subscription"
            description="Delete your premium subscription and all of its resources" />
        <div class="space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10">
            <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;"
                v-if="showAlert">
                <Alert style="color: green">
                    <AlertTitle>Success! Your Premium Subscription Has Been Deleted</AlertTitle>
                    <AlertDescription style="color: green">
                        Your Premium Subscription has been deleted successfully. We hope to see you back soon.
                    </AlertDescription>
                </Alert>
            </div>
            <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;"
                v-if="invalidInputForm">
                <Alert variant="destructive">
                    <AlertTitle>Error</AlertTitle>
                    <AlertDescription class="text-center">
                        There is an error deleting your premium subscription. Please try again.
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
                    <Button variant="destructive" data-test="delete-user-button" class="cursor-pointer">
                        Delete subscription
                    </Button>
                </DialogTrigger>
                <DialogContent>
                    <form @submit.prevent.stop="handleSubmit" class="space-y-6">
                        <DialogHeader class="space-y-3">
                            <DialogTitle>
                                Are you sure you want to delete your premium subscription?
                            </DialogTitle>
                            <DialogDescription>
                                Once your premium subscription is deleted, all of its
                                resources and data will also be permanently
                                deleted. Please enter your password to confirm
                                you would like to permanently delete your
                                premium subscription.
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
                                <Button type="button" variant="secondary" class="cursor-pointer" @click="resetForm">
                                    Cancel
                                </Button>
                            </DialogClose>

                            <Button type="submit" variant="destructive" :disabled="processing"
                                data-test="confirm-delete-subscription-button" class="cursor-pointer">
                                Delete subscription
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </div>
</template>