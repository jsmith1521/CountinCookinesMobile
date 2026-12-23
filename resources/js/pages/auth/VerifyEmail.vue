<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AuthLayout from '@/layouts/AuthLayout.vue';
import axios from 'axios';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';

const props = defineProps<{
    status?: string;
}>();

const router = useRouter();
const sending = ref(false);
const loggingOut = ref(false);
const currentStatus = ref<string | undefined>(props.status);
const errorMessage = ref<string | null>(null);

async function resendVerificationEmail() {
    sending.value = true;
    errorMessage.value = null;
    currentStatus.value = undefined;

    logFrontend(
        'VerifyEmail:resendVerificationEmail:callFunction',
        { path: '/api/email/verification-notification' },
        'frontend',
    );

    try {
        await axios.post('/api/email/verification-notification');
        currentStatus.value = 'verification-link-sent';
    } catch (err: unknown) {
        errorMessage.value =
            err instanceof Error
                ? err.message
                : 'Unable to resend verification email. Please try again.';
        logFrontend(
            'VerifyEmail:resendVerificationEmail:Error',
            { error: errorMessage.value },
            'frontend',
        );
    } finally {
        sending.value = false;
    }
}

async function handleLogout() {
    loggingOut.value = true;
    try {
        await axios.post('/api/logout');
    } catch {
        // Ignore network/token errors when clearing client auth state
    } finally {
        localStorage.removeItem('token');
        localStorage.removeItem('auth_token');
        delete axios.defaults.headers.common['Authorization'];
        loggingOut.value = false;
        await router.push('/');
    }
}

onMounted(() => {
    document.title = 'Email verification | Countin Cookies';
});
</script>

<template>
    <AuthLayout title="Verify Email" description="If you just registered, please check your inbox for your verification email.
        It was sent automatically when you signed up. If you're returning to the app and haven't
        verified your email yet, click the button below to resend a new verification link.">
        <div v-if="currentStatus === 'verification-link-sent'"
            class="mb-4 text-center text-sm font-medium text-green-600">
            A new verification link has been sent to the email address you
            provided during registration.
        </div>

        <div v-if="errorMessage" class="mb-4 text-center text-sm font-medium text-red-600">
            {{ errorMessage }}
        </div>

        <form @submit.prevent="resendVerificationEmail" class="space-y-6 text-center">
            <Button type="submit" :disabled="sending" variant="secondary" class="cursor-pointer">
                <LoaderCircle v-if="sending" class="h-4 w-4 animate-spin" />
                Resend verification email
            </Button>

            <Button type="button" :disabled="loggingOut" @click="handleLogout"
                class="mx-auto block text-sm cursor-pointer bg-secondary text-white hover:bg-secondary/70 px-4 py-2 rounded-md transition-colors">
                <LoaderCircle v-if="loggingOut" class="h-4 w-4 animate-spin" />
                Log out
            </Button>
        </form>
    </AuthLayout>
</template>