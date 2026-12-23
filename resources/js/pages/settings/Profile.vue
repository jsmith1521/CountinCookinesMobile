<script setup lang="ts">
import DeleteUser from '@/components/DeleteUser.vue';
import DeletePremium from '@/components/DeletePremium.vue';
import HeadingSmall from '@/components/HeadingSmall.vue';
import TimezoneDropdown from '@/components/TimezoneDropdown.vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { type BreadcrumbItem } from '@/types';
import { type User } from '@/types/user';
import { userAvatar } from '@/stores/userStore';
import { logFrontend } from '@/lib/utils';
import axios from 'axios';
import { onMounted, ref, reactive } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import {avatars} from '@/lib/utils';

const router = useRouter();
const route = useRoute();

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Profile settings',
        href: route.fullPath || '/settings/profile',
    },
];

const invalidInputForm = ref<boolean>(false);
const processing = ref<boolean>(false);
const showAlert = ref<boolean>(false);
const showAlertAvatar = ref<boolean>(false);
const invalidInputFormAvatar = ref<boolean>(false);
const recentlySuccessful = ref<boolean>(false);
const verificationSent = ref<boolean>(false);
const sendingVerification = ref<boolean>(false);

const user = ref<Partial<User>>({});

interface ProfileFormProps {
    name: string;
    address1: string;
    address2: string;
    city: string;
    state: string;
    zip: string;
    timezone: string;
    email: string;
    weekly_bill_due_email_notification: boolean;
    monthly_create_new_budget_email_notification: boolean;
}

const profileForm = reactive<ProfileFormProps>({
    name: '',
    address1: '',
    address2: '',
    city: '',
    state: '',
    zip: '',
    timezone: '',
    email: '',
    weekly_bill_due_email_notification: false,
    monthly_create_new_budget_email_notification: false,
});

function applyUserToForm(userData: Partial<User>) {
    user.value = userData;
    profileForm.name = userData.name ?? '';
    profileForm.address1 = userData.address1 ?? '';
    profileForm.address2 = userData.address2 ?? '';
    profileForm.city = userData.city ?? '';
    profileForm.state = userData.state ?? '';
    profileForm.zip = userData.zip ?? '';
    profileForm.timezone = userData.timezone ?? '';
    profileForm.email = userData.email ?? '';
    profileForm.weekly_bill_due_email_notification =
        Boolean(userData.weekly_bill_due_email_notification) ||
        userData.weekly_bill_due_email_notification === 1;
    profileForm.monthly_create_new_budget_email_notification =
        Boolean(userData.monthly_create_new_budget_email_notification) ||
        userData.monthly_create_new_budget_email_notification === 1;

    if (userData.avatar) {
        userAvatar.value = userData.avatar;
    }
}

function hideCheckboxes() {
    const weeklyEl = document.getElementById(
        'weekly_bill_due_email_notification_container',
    ) as HTMLElement | null;
    if (weeklyEl) weeklyEl.style.display = 'none';

    const monthlyEl = document.getElementById(
        'monthly_create_new_budget_email_notification_container',
    ) as HTMLElement | null;
    if (monthlyEl) monthlyEl.style.display = 'none';
}

function showCheckboxes() {
    const weeklyEl = document.getElementById(
        'weekly_bill_due_email_notification_container',
    ) as HTMLElement | null;
    if (weeklyEl) weeklyEl.style.display = 'block';

    const monthlyEl = document.getElementById(
        'monthly_create_new_budget_email_notification_container',
    ) as HTMLElement | null;
    if (monthlyEl) monthlyEl.style.display = 'block';
}

function handleTimezoneChange(event: Event) {
    const target = event.target as HTMLElement | null;
    const labels = ['Select a timezone'];
    if (target?.innerText && !labels.includes(target.innerText.trim())) {
        showCheckboxes();
    }
}

function triggerSavedNotice() {
    recentlySuccessful.value = true;
    setTimeout(() => {
        recentlySuccessful.value = false;
    }, 3000);
}

async function handleSubmit(event: Event) {
    event.preventDefault();
    const submitEvent = event as SubmitEvent;
    const buttonText = (submitEvent.submitter as HTMLElement | null)?.innerText?.trim();

    if (buttonText === 'Become a Subscriber') {
        router.push('/pricing');
        return;
    }

    processing.value = true;
    try {
        logFrontend(
            'Profile:handleSubmit:callFunction',
            { path: '/api/profile/update' },
            'frontend',
        );
        const response = await axios.post('/api/profile/update', profileForm);
        if (response.status >= 200 && response.status < 300 && response.data.status !== 422 && response.data.status !== 500) {
            showAlert.value = true;
            triggerSavedNotice();
            setTimeout(() => {
                showAlert.value = false;
            }, 5000);
        } else {
            invalidInputForm.value = true;
            setTimeout(() => {
                invalidInputForm.value = false;
            }, 5000);
        }
    } catch (error: any) {
        logFrontend(
            'Profile:handleSubmit:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
        console.error('Error updating profile:', error);
        invalidInputForm.value = true;
        setTimeout(() => {
            invalidInputForm.value = false;
        }, 5000);
    }
    processing.value = false;
}

const selectedAvatar = ref<string | null>(null);

function selectAvatar(url: string) {
    selectedAvatar.value = url;
}

async function handleSubmitAvatar(event: Event) {
    event.preventDefault();
    if (!selectedAvatar.value) return;

    processing.value = true;
    try {
        logFrontend(
            'Profile:handleSubmitAvatar:callFunction',
            { path: '/api/profile/avatar' },
            'frontend',
        );
        const response = await axios.post('/api/profile/avatar', {
            'picture-uploader': selectedAvatar.value,
            avatar: selectedAvatar.value,
        });
        if (response.status >= 200 && response.status < 300 && response.data.status !== 422 && response.data.status !== 500) {
            showAlertAvatar.value = true;
            userAvatar.value = selectedAvatar.value;
            triggerSavedNotice();
            setTimeout(() => {
                showAlertAvatar.value = false;
            }, 5000);
        } else {
            invalidInputFormAvatar.value = true;
            setTimeout(() => {
                invalidInputFormAvatar.value = false;
            }, 5000);
        }
    } catch (error: any) {
        logFrontend(
            'Profile:handleSubmitAvatar:Error',
            { error: error instanceof Error ? error.message : String(error) },
            'frontend',
        );
        console.error('Error updating avatar:', error);
        invalidInputFormAvatar.value = true;
        setTimeout(() => {
            invalidInputFormAvatar.value = false;
        }, 5000);
    }
    processing.value = false;
}

async function resendVerificationEmail() {
    sendingVerification.value = true;
    try {
        await axios.post('/api/email/verification-notification');
        verificationSent.value = true;
    } catch (error) {
        console.error('Error resending verification email:', error);
    }
    sendingVerification.value = false;
}

async function fetchCurrentUser() {
    try {
        const response = await axios.get('/api/user');
        const userData = response.data?.user ?? response.data;
        if (userData) {
            applyUserToForm(userData);
            if (!userData.timezone) {
                hideCheckboxes();
            }
        }
    } catch (error) {
        console.error('Failed to load user profile:', error);
    }
}

onMounted(async () => {
    document.title = 'Profile settings';
    await fetchCurrentUser();
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <SettingsLayout>
            <div class="flex flex-col space-y-6">
                <HeadingSmall title="Profile information" description="Update your personal information" />

                <div style="width: 50%; padding-top: 15px; margin: auto; text-align: center;" v-if="showAlert">
                    <Alert style="color: green">
                        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
                        <AlertTitle>Your Profile Has Been Updated</AlertTitle>
                    </Alert>
                </div>

                <div style="width: 50%; padding-top: 15px; margin: auto; text-align: center;" v-if="invalidInputForm">
                    <Alert variant="destructive">
                        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
                        <AlertTitle>Error</AlertTitle>
                        <AlertDescription>
                            There is an error in the form. Please check your input.
                        </AlertDescription>
                    </Alert>
                </div>

                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <div class="grid gap-2">
                        <Label for="name">Name</Label>
                        <Input id="name" class="mt-1 block w-full" name="name" v-model="profileForm.name" required
                            autocomplete="name" placeholder="Full name" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="address1">Address 1</Label>
                        <Input id="address1" type="text" class="mt-1 block w-full" name="address1"
                            v-model="profileForm.address1" required autocomplete="address1" placeholder="Address 1" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="address2">Address 2</Label>
                        <Input id="address2" type="text" class="mt-1 block w-full" name="address2"
                            v-model="profileForm.address2" autocomplete="address2" placeholder="Address 2" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="city">City</Label>
                        <Input id="city" type="text" class="mt-1 block w-full" name="city" v-model="profileForm.city"
                            required autocomplete="city" placeholder="City" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="state">State</Label>
                        <Input id="state" type="text" class="mt-1 block w-full" name="state" v-model="profileForm.state"
                            required autocomplete="state" placeholder="State" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="zip">Zip</Label>
                        <Input id="zip" type="text" class="mt-1 block w-full" name="zip" v-model="profileForm.zip"
                            required autocomplete="postal-code" placeholder="Zip" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="email">Email address</Label>
                        <Input id="email" type="email" class="mt-1 block w-full" name="email"
                            v-model="profileForm.email" required autocomplete="username" placeholder="Email address" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="timezone">Time Zone</Label>
                        <TimezoneDropdown :handleTimezoneChange="handleTimezoneChange" v-model="profileForm.timezone" />
                    </div>

                    <div v-if="user.email_verified_at && user.is_premium_user">
                        <div id="weekly_bill_due_email_notification_container" class="grid gap-2 mb-3">
                            <Label
                                class="hover:bg-accent/50 flex items-start gap-3 rounded-lg border p-3 has-[[aria-checked=true]]:border-green-600 has-[[aria-checked=true]]:bg-green-50 dark:has-[[aria-checked=true]]:border-green-900 dark:has-[[aria-checked=true]]:bg-green-950">
                                <Checkbox v-model="profileForm.weekly_bill_due_email_notification"
                                    class="data-[state=checked]:border-amber-600 data-[state=checked]:bg-amber-600 data-[state=checked]:text-white dark:data-[state=checked]:border-amber-700 dark:data-[state=checked]:bg-amber-700" />
                                <div class="grid gap-1.5 font-normal">
                                    <p class="text-sm leading-none font-medium">
                                        Enable notifications
                                    </p>
                                    <p class="text-muted-foreground text-sm">
                                        Weekly Bill Due Email Notification
                                    </p>
                                </div>
                            </Label>
                        </div>

                        <div id="monthly_create_new_budget_email_notification_container" class="grid gap-2">
                            <Label
                                class="hover:bg-accent/50 flex items-start gap-3 rounded-lg border p-3 has-[[aria-checked=true]]:border-green-600 has-[[aria-checked=true]]:bg-green-50 dark:has-[[aria-checked=true]]:border-green-900 dark:has-[[aria-checked=true]]:bg-green-950">
                                <Checkbox v-model="profileForm.monthly_create_new_budget_email_notification"
                                    class="data-[state=checked]:border-amber-600 data-[state=checked]:bg-amber-600 data-[state=checked]:text-white dark:data-[state=checked]:border-amber-700 dark:data-[state=checked]:bg-amber-700" />
                                <div class="grid gap-1.5 font-normal">
                                    <p class="text-sm leading-none font-medium">
                                        Enable notifications
                                    </p>
                                    <p class="text-muted-foreground text-sm">
                                        Monthly Create New Budget Email Notification
                                    </p>
                                </div>
                            </Label>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <Button :disabled="processing" data-test="update-profile-button"
                            class="cursor-pointer">Save</Button>
                        <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
                            <p v-show="recentlySuccessful" class="text-sm text-neutral-600">
                                Saved.
                            </p>
                        </Transition>
                    </div>
                </Form>
            </div>
            <DeletePremium />
            <DeleteUser v-if="user.is_premium_user &&
                (user.stripe_subscription_status === 'active' ||
                    user.stripe_subscription_status === 'canceling' ||
                    user.stripe_subscription_status === 'trial')" />
            <template #profileImageSection>
                <div class="flex flex-col space-y-6">
                    <HeadingSmall title="Upload a profile picture" description="Add/Update your profile picture" />
                    <div style="width: 50%; padding-top: 15px; margin: auto; text-align: center;"
                        v-if="showAlertAvatar">
                        <Alert style="color: green">
                            <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
                            <AlertTitle>Your Profile Has Been Updated</AlertTitle>
                        </Alert>
                    </div>
                    <div style="width: 50%; padding-top: 15px; margin: auto; text-align: center;"
                        v-if="invalidInputFormAvatar">
                        <Alert variant="destructive">
                            <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
                            <AlertTitle>Error</AlertTitle>
                            <AlertDescription>
                                There is an error in the form. Please check your input.
                            </AlertDescription>
                        </Alert>
                    </div>
                    <Form @submit.prevent="handleSubmitAvatar" class="flex flex-col gap-6">
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold">Choose Your Avatar</h3>

                            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-4">
                                <div v-for="avatar in avatars" :key="avatar"
                                    class="cursor-pointer rounded-full border-4 transition-all"
                                    :class="selectedAvatar === avatar ? 'border-blue-500' : 'border-transparent'"
                                    @click="selectAvatar(avatar)">
                                    <img :src="avatar" class="rounded-full w-20 h-20 object-cover" />
                                </div>
                            </div>

                            <div v-if="selectedAvatar" class="pt-4">
                                <p class="text-sm text-muted-foreground">Selected Avatar:</p>
                                <img :src="selectedAvatar" class="w-24 h-24 rounded-full mt-2" />
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <Button :disabled="processing" data-test="update-profile-button"
                                class="cursor-pointer">Save</Button>
                            <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
                                <p v-show="recentlySuccessful" class="text-sm text-neutral-600">
                                    Saved.
                                </p>
                            </Transition>
                        </div>
                    </Form>
                </div>
            </template>
        </SettingsLayout>
    </AppLayout>
</template>
                            