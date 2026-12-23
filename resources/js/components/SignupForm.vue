<script setup lang="ts">
import { onMounted, reactive, ref, type HTMLAttributes } from "vue"
import { useRouter } from "vue-router"
import axios from "axios"
import { cn } from "@/lib/utils"
import { Button } from "@/components/ui/button"
import { Card, CardContent } from "@/components/ui/card"
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
    FieldSeparator,
} from "@/components/ui/field"
import { Input } from "@/components/ui/input"
import InputError from "@/components/InputError.vue"
import { LoaderCircle } from "lucide-vue-next"
import AppLogoIcon from "@/components/AppLogoIcon.vue"

const props = defineProps<{
    class?: HTMLAttributes["class"]
}>()

const router = useRouter()

onMounted(() => {
    document.title = "Register | Countin Cookies"
})

const form = reactive({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
})

const processing = ref(false)
const errors = ref<Record<string, string | string[]>>({})
const generalError = ref<string | null>(null)

function getFirstError(field: string): string | undefined {
    const err = errors.value[field]
    if (!err) return undefined
    return Array.isArray(err) ? err[0] : err
}

async function handleSubmit() {
    processing.value = true
    errors.value = {}
    generalError.value = null

    try {
        const response = await axios.post("/api/register", {
            name: form.name,
            email: form.email,
            password: form.password,
            password_confirmation: form.password_confirmation,
        })

        const token = response.data?.token
        if (token) {
            localStorage.setItem("auth_token", token)
            axios.defaults.headers.common["Authorization"] = `Bearer ${token}`
        }

        form.password = ""
        form.password_confirmation = ""
        await router.push("/dashboard")
    } catch (error: unknown) {
        if (axios.isAxiosError(error)) {
            if (error.response?.status === 422 && error.response.data?.errors) {
                errors.value = error.response.data.errors
            } else {
                generalError.value =
                    error.response?.data?.message || "Unable to create your account. Please try again."
            }
        } else {
            generalError.value = "An unexpected error occurred. Please try again."
        }
    } finally {
        processing.value = false
    }
}

const loginWithGithub = () => {
    window.location.href = "/auth/github"
}
const loginWithGoogle = () => {
    window.location.href = "/auth/google"
}
const loginWithFacebook = () => {
    window.location.href = "/auth/facebook"
}
</script>

<template>
    <div :class="cn('flex flex-col gap-6', props.class)">
        <Card class="overflow-hidden p-0">
            <CardContent class="grid p-0">
                <form @submit.prevent="handleSubmit" class="p-6 md:p-8 flex flex-col gap-6">
                    <FieldGroup>
                        <div class="flex flex-col items-center gap-2 text-center">
                            <h1 class="text-2xl font-bold">
                                Create your account
                            </h1>
                            <p class="text-muted-foreground text-sm text-balance">
                                Enter your details below to create your account
                            </p>
                        </div>

                        <p v-if="generalError" class="text-sm font-medium text-destructive text-center">
                            {{ generalError }}
                        </p>

                        <Field>
                            <FieldLabel for="name">
                                Name
                            </FieldLabel>
                            <Input id="name" v-model="form.name" type="text" required autofocus :tabindex="1"
                                autocomplete="name" name="name" placeholder="Full name" />
                            <InputError :message="getFirstError('name')" />
                            <FieldDescription>
                                First and Last Name
                            </FieldDescription>
                        </Field>

                        <Field>
                            <FieldLabel for="email">
                                Email Address
                            </FieldLabel>
                            <Input id="email" v-model="form.email" type="email" required :tabindex="2"
                                autocomplete="email" name="email" placeholder="email@example.com" />
                            <InputError :message="getFirstError('email')" />
                            <FieldDescription>
                                We'll use this to contact you. We will not share your
                                email with anyone else.
                            </FieldDescription>
                        </Field>

                        <Field>
                            <Field class="grid grid-cols-2 gap-4">
                                <Field>
                                    <FieldLabel for="password">
                                        Password
                                    </FieldLabel>
                                    <Input id="password" v-model="form.password" type="password" required :tabindex="3"
                                        autocomplete="new-password" name="password" placeholder="Password" />
                                    <InputError :message="getFirstError('password')" />
                                </Field>
                                <Field>
                                    <FieldLabel for="password_confirmation">
                                        Confirm Password
                                    </FieldLabel>
                                    <Input id="password_confirmation" v-model="form.password_confirmation"
                                        type="password" required :tabindex="4" autocomplete="new-password"
                                        name="password_confirmation" placeholder="Confirm password" />
                                    <InputError :message="getFirstError('password_confirmation')" />
                                </Field>
                            </Field>
                            <FieldDescription>
                                Must be at least 8 characters long.
                            </FieldDescription>
                        </Field>

                        <Field>
                            <Button type="submit" class="mt-2 w-full" :tabindex="5" :disabled="processing"
                                data-test="register-user-button">
                                <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
                                Create account
                            </Button>
                        </Field>

                        <FieldSeparator class="*:data-[slot=field-separator-content]:bg-card">
                            Or continue with
                        </FieldSeparator>

                        <Field class="grid grid-cols-3 gap-4">
                            <Button variant="outline" type="button" @click="loginWithGoogle">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path
                                        d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"
                                        fill="currentColor" />
                                </svg>
                                Google
                            </Button>
                            <Button variant="outline" type="button" @click="loginWithFacebook">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path
                                        d="M6.915 4.03c-1.968 0-3.683 1.28-4.871 3.113C.704 9.208 0 11.883 0 14.449c0 .706.07 1.369.21 1.973a6.624 6.624 0 0 0 .265.86 5.297 5.297 0 0 0 .371.761c.696 1.159 1.818 1.927 3.593 1.927 1.497 0 2.633-.671 3.965-2.444.76-1.012 1.144-1.626 2.663-4.32l.756-1.339.186-.325c.061.1.121.196.183.3l2.152 3.595c.724 1.21 1.665 2.556 2.47 3.314 1.046.987 1.992 1.22 3.06 1.22 1.075 0 1.876-.355 2.455-.843a3.743 3.743 0 0 0 .81-.973c.542-.939.861-2.127.861-3.745 0-2.72-.681-5.357-2.084-7.45-1.282-1.912-2.957-2.93-4.716-2.93-1.047 0-2.088.467-3.053 1.308-.652.57-1.257 1.29-1.82 2.05-.69-.875-1.335-1.547-1.958-2.056-1.182-.966-2.315-1.303-3.454-1.303zm10.16 2.053c1.147 0 2.188.758 2.992 1.999 1.132 1.748 1.647 4.195 1.647 6.4 0 1.548-.368 2.9-1.839 2.9-.58 0-1.027-.23-1.664-1.004-.496-.601-1.343-1.878-2.832-4.358l-.617-1.028a44.908 44.908 0 0 0-1.255-1.98c.07-.109.141-.224.211-.327 1.12-1.667 2.118-2.602 3.358-2.602zm-10.201.553c1.265 0 2.058.791 2.675 1.446.307.327.737.871 1.234 1.579l-1.02 1.566c-.757 1.163-1.882 3.017-2.837 4.338-1.191 1.649-1.81 1.817-2.486 1.817-.524 0-1.038-.237-1.383-.794-.263-.426-.464-1.13-.464-2.046 0-2.221.63-4.535 1.66-6.088.454-.687.964-1.226 1.533-1.533a2.264 2.264 0 0 1 1.088-.285z"
                                        fill="currentColor" />
                                </svg>
                                Meta
                            </Button>
                            <Button variant="outline" type="button" @click="loginWithGithub">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path
                                        d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"
                                        fill="currentColor" />
                                </svg>
                                GitHub
                            </Button>
                        </Field>

                        <FieldDescription class="text-center">
                            Already have an account?
                            <RouterLink to="/login" class="underline underline-offset-4" :tabindex="6">
                                Log in
                            </RouterLink>
                        </FieldDescription>
                    </FieldGroup>
                </form>
            </CardContent>
        </Card>
    </div>
</template>