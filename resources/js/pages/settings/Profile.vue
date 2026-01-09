<script setup lang="ts">
    import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
    import { edit } from '@/routes/profile';
    import { send } from '@/routes/verification';
    import { Form, Head, Link, usePage } from '@inertiajs/vue3';
    import { type User } from '@/types/user';
    import DeleteUser from '@/components/DeleteUser.vue';
    import HeadingSmall from '@/components/HeadingSmall.vue';
    import InputError from '@/components/InputError.vue';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import AppLayout from '@/layouts/AppLayout.vue';
    import SettingsLayout from '@/layouts/settings/Layout.vue';
    import { ImageInput } from 'vue3-image-input'
    import '/node_modules/vue3-image-input/dist/style.css'
    import { type BreadcrumbItem } from '@/types';
    import axios from 'axios';
    import { defineProps, onMounted } from 'vue';
    import TimezoneDropdown from '@/components/TimezoneDropdown.vue';

    const breadcrumbItems: BreadcrumbItem[] = [
        {
            title: 'Profile settings',
            href: edit().url,
        },
    ];

    const page = usePage();
    const user = page.props.auth.user as User;

    async function saveProfileImage(e: Event){
        const form = e.target as HTMLFormElement | null;
        if (!form) return;
        const input = form.querySelector('input[type="file"]') as HTMLInputElement | null;
        const file = input?.files?.[0];
        if (!file) return;
        const FormDataComponent = new FormData();
        FormDataComponent.append('picture-uploader', file);
        try {
            await axios.post('profile', FormDataComponent, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
            .then(() => {
                document.getElementById('user-avatar')?.setAttribute('src', '/assets/profile_pictures/' + props.flash.profile_picture);
            });
        } catch (err) {
            //add error handling
            console.error(err);
        }
    }

    function removeProfileImage(){
        const element = document.getElementById('image-input-opaq-picture-uploader') as HTMLInputElement;
        element.files = null;
        // console.log(element);
        axios.post('deleteProfileImage')
        .then((response: { data: any; }) => {
            if(response.data.status == 200){
                // console.log(response);
            }
        });
    }

    function hideCheckboxes(){
        const weekly_bill_due_email_notification_element = document.getElementById('weekly_bill_due_email_notification_container') as HTMLInputElement;
        weekly_bill_due_email_notification_element.style.display = 'none';
        const monthly_create_new_budget_email_notification_element = document.getElementById('monthly_create_new_budget_email_notification_container') as HTMLInputElement;
        monthly_create_new_budget_email_notification_element.style.display = 'none';
    }

    function showCheckboxes(){
        const weekly_bill_due_email_notification_element = document.getElementById('weekly_bill_due_email_notification_container') as HTMLInputElement;
        weekly_bill_due_email_notification_element.style.display = 'block';
        const monthly_create_new_budget_email_notification_element = document.getElementById('monthly_create_new_budget_email_notification_container') as HTMLInputElement;
        monthly_create_new_budget_email_notification_element.style.display = 'block';
    }

    function handleTimezoneChange(post: Event){
        const labels = ["Select a timezone"];
        if(!labels.includes(post.target?.innerText)){
            showCheckboxes();
        }
    }

    /** functions loaded when the page loads */
    onMounted(async () => {
        if (user.timezone === null || user.timezone === '') {
           hideCheckboxes();
        }
    })
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Profile settings" />

        <SettingsLayout>
            <div class="flex flex-col space-y-6">
                <HeadingSmall
                    title="Profile information"
                    description="Update your personal information"
                />

                <Form
                    v-bind="ProfileController.update.form()"
                    class="space-y-6"
                    v-slot="{ errors, processing, recentlySuccessful }"
                >
                    <div class="grid gap-2">
                        <Label for="name">Name</Label>
                        <Input
                            id="name"
                            class="mt-1 block w-full"
                            name="name"
                            :default-value="user.name"
                            required
                            autocomplete="name"
                            placeholder="Full name"
                        />
                        <InputError class="mt-2" :message="errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="address1">Address 1</Label>
                        <Input
                            id="address1"
                            type="text"
                            class="mt-1 block w-full"
                            name="address1"
                            :default-value="user.address1"
                            required
                            autocomplete="address1"
                            placeholder="Address 1"
                        />
                        <InputError class="mt-2" :message="errors.address1" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="address2">Address 2</Label>
                        <Input
                            id="address2"
                            type="text"
                            class="mt-1 block w-full"
                            name="address2"
                            :default-value="user.address2"
                            autocomplete="address2"
                            placeholder="Address 2"
                        />
                        <InputError class="mt-2" :message="errors.address2" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="city">City</Label>
                        <Input
                            id="city"
                            type="text"
                            class="mt-1 block w-full"
                            name="city"
                            :default-value="user.city"
                            required
                            autocomplete="city"
                            placeholder="City"
                        />
                        <InputError class="mt-2" :message="errors.city" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="state">State</Label>
                        <Input
                            id="state"
                            type="text"
                            class="mt-1 block w-full"
                            name="state"
                            :default-value="user.state"
                            required
                            autocomplete="state"
                            placeholder="State"
                        />
                        <InputError class="mt-2" :message="errors.state" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="zip">Zip</Label>
                        <Input
                            id="zip"
                            type="text"
                            class="mt-1 block w-full"
                            name="zip"
                            :default-value="user.zip"
                            required
                            autocomplete="postal-code"
                            placeholder="Zip"
                        />
                        <InputError class="mt-2" :message="errors.zip" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="email">Email address</Label>
                        <Input
                            id="email"
                            type="email"
                            class="mt-1 block w-full"
                            name="email"
                            :default-value="user.email"
                            required
                            autocomplete="username"
                            placeholder="Email address"
                        />
                        <InputError class="mt-2" :message="errors.email" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="timezone">Time Zone</Label>
                        <TimezoneDropdown :handleTimezoneChange="handleTimezoneChange" :default-value="user.timezone" />
                        <InputError class="mt-2" :message="errors.timezone" />
                    </div>
                    <div id="weekly_bill_due_email_notification_container" class="grid gap-2">
                        <Label for="weekly_bill_due_email_notification">Weekly Bill Due Email Notification</Label>
                        <Input
                            id="weekly_bill_due_email_notification"
                            type="checkbox"
                            class="mt-1 block w-full"
                            name="weekly_bill_due_email_notification"
                            autocomplete="username"
                            :checked="user.weekly_bill_due_email_notification"
                        />
                        <InputError class="mt-2" :message="errors.weekly_bill_due_email_notification" />
                    </div>
                    <div id="monthly_create_new_budget_email_notification_container" class="grid gap-2">
                        <Label for="monthly_create_new_budget_email_notification">Monthly Create New Budget Email Notification</Label>
                        <Input
                            id="monthly_create_new_budget_email_notification"
                            type="checkbox"
                            class="mt-1 block w-full"
                            name="monthly_create_new_budget_email_notification"
                            autocomplete="username"
                            :checked="user.monthly_create_new_budget_email_notification"
                        />
                        <InputError class="mt-2" :message="errors.monthly_create_new_budget_email_notification" />
                    </div>
                    <div v-if="!user.email_verified_at">
                        <p class="-mt-4 text-sm text-muted-foreground">
                            Your email address is unverified.
                            <Link
                                :href="send()"
                                as="button"
                                class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                            >
                                Click here to resend the verification email.
                            </Link>
                        </p>

                        <div
                            v-if="user.status === 'verification-link-sent'"
                            class="mt-2 text-sm font-medium text-green-600"
                        >
                            A new verification link has been sent to your email
                            address.
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <Button
                            :disabled="processing"
                            data-test="update-profile-button"
                            >Save</Button
                        >
                        <Transition
                            enter-active-class="transition ease-in-out"
                            enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out"
                            leave-to-class="opacity-0"
                        >
                            <p
                                v-show="recentlySuccessful"
                                class="text-sm text-neutral-600"
                            >
                                Saved.
                            </p>
                        </Transition>
                    </div>
                </Form>
            </div>
            <DeleteUser />
            <template #profileImageSection>
                <div class="flex flex-col space-y-6">
                    <HeadingSmall
                        title="Upload a profile picture"
                        description="Add/Update your profile picture"
                    />

                    <Form
                        method="post"
                        v-on:submit.prevent="saveProfileImage"
                        v-slot="{ errors, processing, recentlySuccessful }"
                        class="flex flex-col gap-6"
                    >
                        <div class="grid w-full max-w-sm items-center gap-1.5">
                            <ImageInput 
                                accept="image/png, image/jpeg"
                                resizable
                                name="picture-uploader"
                                class="a-class" 
                                textPlaceholder="Upload your profile picture"
                                @onWithdraw="removeProfileImage" 
                            />
                        </div>
                        <InputError class="mt-2" :message="errors.profilePicture" />
                        <div class="grid w-full max-w-sm items-center gap-1.5">
                            <p class="text-sm text-muted-foreground">
                                Allowed file types: jpg, jpeg, png. Max file
                                size: 2MB.
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <Button
                                :disabled="processing"
                                data-test="update-profile-button"
                                >Save</Button
                            >
                            <Transition
                                enter-active-class="transition ease-in-out"
                                enter-from-class="opacity-0"
                                leave-active-class="transition ease-in-out"
                                leave-to-class="opacity-0"
                            >
                                <p
                                    v-show="recentlySuccessful"
                                    class="text-sm text-neutral-600"
                                >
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
