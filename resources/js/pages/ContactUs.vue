<script setup lang="ts">
import { ref, reactive, onMounted } from "vue";
import { Button } from "@/components/ui/button";
import { Card, CardHeader, CardContent, CardFooter } from "@/components/ui/card";
import { Label } from "@/components/ui/label";
import { Input } from "@/components/ui/input";
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import { Textarea } from "@/components/ui/textarea";
import { Alert, AlertDescription, AlertTitle } from "@/components/ui/alert";
import { Mail, Clock } from "lucide-vue-next";
import AppLayout from "@/layouts/AppLayout.vue";
import { type BreadcrumbItem } from "@/types";
import axios from "axios";
import { FeInstagram, CoBrandTiktok, BsPersonFillAdd, DeFacebookOriginal } from "@kalimahapps/vue-icons";

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: "Contact Us",
        href: "/contactUs",
    },
];

interface ContactFormProps {
    firstName: string;
    lastName: string;
    email: string;
    subject: string;
    message: string;
    accessKey: string;
}

const contactForm = reactive<ContactFormProps>({
    firstName: "",
    lastName: "",
    email: "",
    subject: "Blank Subject",
    message: "",
    accessKey: import.meta.env.VITE_APP_MAIL_API_KEY,
});

const invalidInputForm = ref<boolean>(false);
const processing = ref<boolean>(false);
const showAlert = ref<boolean>(false);

function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).logFrontend === "function") {
        (window as any).logFrontend(event, payload, source);
    }
}

onMounted(() => {
    document.title = "Contact Us | Countin Cookies";
});

async function handleSubmit(event: Event) {
    event.preventDefault();
    processing.value = true;
    try {
        safeLogFrontend("ContactUs:handleSubmit:callFunction", { path: "/api/sendEmailFromApp" }, "frontend");
        const response = await axios.post("/api/sendEmailFromApp", contactForm);
        if (response.data.status == 200) {
            showAlert.value = true;
            setTimeout(() => {
                showAlert.value = false;
                contactForm.firstName = "";
                contactForm.lastName = "";
                contactForm.email = "";
                contactForm.subject = "Blank Subject";
                contactForm.message = "";
            }, 5000);
        } else {
            safeLogFrontend("ContactUs:handleSubmit:error", { error: response.data.message }, "frontend");
            invalidInputForm.value = true;
            setTimeout(() => {
                invalidInputForm.value = false;
            }, 5000);
        }
    } catch (error: unknown) {
        safeLogFrontend("ContactUs:handleSubmit:error", { error: error instanceof Error ? error.message : String(error) }, "frontend");
        invalidInputForm.value = true;
        setTimeout(() => {
            invalidInputForm.value = false;
        }, 5000);
    } finally {
        processing.value = false;
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div style="width: 80%; margin: auto;">
            <section id="contact" class="container py-24 sm:py-32">
                <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;"
                    v-if="showAlert">
                    <Alert style="color: green">
                        <AlertTitle>Success! Your Email Has Been Sent</AlertTitle>
                        <AlertDescription style="color: green">
                            Your Email has been sent to the support team for farther review. We will get back to you as
                            soon as possible.
                        </AlertDescription>
                    </Alert>
                </div>
                <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;"
                    v-if="invalidInputForm">
                    <Alert variant="destructive">
                        <AlertTitle>Error</AlertTitle>
                        <AlertDescription class="text-center">
                            There is an error in the form. Please check your inputs and try again. Make sure to fill out
                            the form completely.
                        </AlertDescription>
                    </Alert>
                </div>
                <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <div class="mb-4">
                            <h2 class="text-lg text-primary mb-2 tracking-wider">Contact</h2>

                            <h2 class="text-3xl md:text-4xl font-bold">Connect With Us</h2>
                        </div>
                        <p class="mb-8 text-muted-foreground lg:w-5/6">
                            Have questions, feedback, or collaboration ideas? We'd love to hear
                            from you! Reach out to us through the contact form, and our team will
                            get back to you as soon as possible.
                        </p>

                        <div class="flex flex-col gap-4">
                            <div>
                                <div class="flex gap-2 mb-1">
                                    <Mail />
                                    <div class="font-bold">Mail Us</div>
                                </div>

                                <div>support@countincookies.com</div>
                            </div>

                            <div>
                                <div class="flex gap-2 mb-1">
                                    <Clock />
                                    <div class="font-bold">Visit Us</div>
                                </div>

                                <div>
                                    <div>Monday - Friday</div>
                                    <div>8AM - 5PM</div>
                                </div>
                            </div>
                            <div>
                                <div class="flex gap-2 mb-1">
                                    <BsPersonFillAdd class="size-5" />
                                    <div class="font-bold">Follow Us</div>
                                </div>
                                <a href="https://www.facebook.com/profile.php?id=61593277178280" target="_blank"
                                    class="mb-1 flex items-center gap-2 opacity-60 hover:opacity-100">
                                    <DeFacebookOriginal class="size-5" />
                                    <span>Facebook</span>
                                </a>
                                <a href="https://www.instagram.com/countincookies/" target="_blank"
                                    class="mb-1 flex items-center gap-2 opacity-60 hover:opacity-100">
                                    <FeInstagram class="size-5" />
                                    <span>Instagram</span>
                                </a>
                                <a href="https://www.tiktok.com/@countin.cookies.l?lang=en" target="_blank"
                                    class="mb-1 flex items-center gap-2 opacity-60 hover:opacity-100">
                                    <CoBrandTiktok class="size-5" />
                                    <span>TikTok</span>
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- form -->
                    <Card class="bg-muted/60 dark:bg-card">
                        <CardHeader class="text-primary text-2xl"> </CardHeader>
                        <CardContent>
                            <form @submit.prevent.stop="handleSubmit" class="grid gap-4">
                                <div class="flex flex-col md:flex-row gap-8">
                                    <div class="flex flex-col w-full gap-1.5">
                                        <Label for="first-name">First Name</Label>
                                        <Input id="first-name" type="text" placeholder="First Name"
                                            v-model="contactForm.firstName" />
                                    </div>

                                    <div class="flex flex-col w-full gap-1.5">
                                        <Label for="last-name">Last Name</Label>
                                        <Input id="last-name" type="text" placeholder="Last Name"
                                            v-model="contactForm.lastName" />
                                    </div>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <Label for="email">Email</Label>
                                    <Input id="email" type="email" placeholder="Your email address"
                                        v-model="contactForm.email" />
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <Label for="emailSubject">Subject</Label>
                                    <Select id="emailSubject" name="emailSubject" v-model="contactForm.subject">
                                        <SelectTrigger>
                                            <SelectValue placeholder="Select a subject" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectGroup>
                                                <SelectItem value="General Question">General Question</SelectItem>
                                                <SelectItem value="Support">Support</SelectItem>
                                                <SelectItem value="FeedBack">FeedBack</SelectItem>
                                            </SelectGroup>
                                        </SelectContent>
                                    </Select>
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <Label for="message">Message</Label>
                                    <Textarea id="message" placeholder="Your message..." rows="5"
                                        v-model="contactForm.message" />
                                </div>
                                <Button type="submit" :disabled="processing" data-test="update-profile-button"
                                    class="mt-4 cursor-pointer">Send message</Button>
                            </form>
                        </CardContent>
                        <CardFooter></CardFooter>
                    </Card>
                </section>
            </section>
        </div>
    </AppLayout>
</template>