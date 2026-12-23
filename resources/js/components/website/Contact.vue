<script setup lang="ts">
import { ref, reactive } from "vue";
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
import {  FeInstagram, CoBrandTiktok, FeClock, FeMail, BsPersonFillAdd, DeFacebookOriginal } from '@kalimahapps/vue-icons';
import axios from "axios"; 

interface ContactFormeProps {
  firstName: string;
  lastName: string;
  email: string;
  subject: string;
  message: string;
  accessKey: string;
}

// const $cookies = inject<VueCookies>('cookies'); 
const contactForm = reactive<ContactFormeProps>({
  firstName: "",
  lastName: "",
  email: "",
  subject: "Blank Subject",
  message: "",
  accessKey: import.meta.env.VITE_APP_API_KEY,
});

const invalidInputForm = ref<boolean>(false);
const processing = ref<boolean>(false);
const showAlert = ref<boolean>(false);

async function handleSubmit(this: any, event: Event) {
  event.preventDefault();
  processing.value = true;
  try {
    const response = await axios.post(import.meta.env.VITE_APP_EMAIL_URL, contactForm);
    if (response.data.status == 200) {
      showAlert.value = true;
      setTimeout(() => {
        showAlert.value = false;
        contactForm.firstName = '';
        contactForm.lastName = '';
        contactForm.email = '';
        contactForm.subject = '';
        contactForm.message = '';
      }, 5000);
    } else {
      invalidInputForm.value = true;
      setTimeout(() => {
        invalidInputForm.value = false;
      }, 5000);
    }
  } catch (error: any) {
    console.error('Error sending email:', error);
    invalidInputForm.value = true;
    setTimeout(() => {
      invalidInputForm.value = false;
    }, 5000);
  }
  processing.value = false;
};
</script>

<template>
  <section
    id="contact"
    class="container pt-[150px]"
  >
    <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;" v-if="showAlert">
      <Alert style="color: green">
        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
        <AlertTitle>Success! Your Email Has Been Sent</AlertTitle>
        <AlertDescription style="color: green">
          Your Email has been sent to the support team for farther review. We will get back to you as soon as possible.
        </AlertDescription>
      </Alert>
    </div>
    <div style="width: 50%; padding-top: 15px; padding-bottom: 10px; margin: auto; text-align: center;" v-if="invalidInputForm">
      <Alert variant="destructive">
        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
        <AlertTitle>Error</AlertTitle>
        <AlertDescription>
          There is an error in the form. Please check your inputs and try again. Make sure to fill out the form
          completely.
        </AlertDescription>
      </Alert>
    </div>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <div>
        <div class="mb-4">
          <h2 class="text-lg text-primary mb-2 tracking-wider benefits-text">Contact</h2>

          <h2 class="text-3xl md:text-4xl font-bold benefits-text">Connect With Us</h2>
        </div>
        <p class="mb-8 text-muted-foreground lg:w-5/6 benefits-text">
          Have questions about Countin Cookies or need help getting started?
          Our team is here to support you. Whether you're exploring features,
          looking for guidance, or simply want to share feedback, feel free to
          reach out. We're always happy to help.
        </p>

        <div class="flex flex-col gap-4 benefits-text">
          <!-- <div>
            <div class="flex gap-2 mb-1 benefits-text">
              <FeMail class="text-xl size-6"/>
              <div class="font-bold">Mail Us</div>
            </div>

            <div>support@countincookies.com</div>
          </div> -->
          <div>
              <div class="flex gap-2">
                <FeMail class="text-xl size-6" />
                <div class="font-bold">Mail Us</div>
              </div>
            </div>
            <div class="flex gap-2 mb-2" style="margin-top: -10px;">support@countincookies.com</div>
          <div>
            <div class="flex gap-2 mb-1">
              <FeClock class="text-xl size-6"/>
              <div class="font-bold">Hours of Availability</div>
            </div>

            <div>
              <div>Monday - Friday</div>
              <div>8AM - 5PM</div>
            </div>
          </div>
          <div>
            <div class="flex gap-2 mb-1">
              <BsPersonFillAdd class="text-xl size-6" />
              <div class="font-bold">Follow Us</div>
            </div>
            <a href="https://www.facebook.com/profile.php?id=61593277178280" 
              target="_blank"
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
          <Form
            @submit.prevent="handleSubmit"
            class="grid gap-4"
          >
            <div class="flex flex-col md:flex-row gap-8">
              <div class="flex flex-col w-full gap-1.5">
                <Label for="first-name">First Name</Label>
                <Input
                  id="first-name"
                  type="text"
                  placeholder="First Name"
                  v-model="contactForm.firstName"
                />
              </div>

              <div class="flex flex-col w-full gap-1.5">
                <Label for="last-name">Last Name</Label>
                <Input
                  id="last-name"
                  type="text"
                  placeholder="Last Name"
                  v-model="contactForm.lastName"
                />
              </div>
            </div>

            <div class="flex flex-col gap-1.5">
              <Label for="email">Email</Label>
              <Input
                id="email"
                type="email"
                placeholder="Your email address"
                v-model="contactForm.email"
              />
            </div>

            <div class="flex flex-col gap-1.5">
              <Label for="subject">Subject</Label>
              <Select id="emailSubject" v-model="contactForm.subject">
                <SelectTrigger>
                  <SelectValue placeholder="Select a subject" />
                </SelectTrigger>
                <SelectContent>
                  <SelectGroup>
                    <SelectItem value="General Question">
                      Generanl Question
                    </SelectItem>
                    <SelectItem value="Support">
                      Support
                    </SelectItem>
                    <SelectItem value="FeedBack">FeedBack</SelectItem>
                  </SelectGroup>
                </SelectContent>
              </Select>
            </div>
            <div class="flex flex-col gap-1.5">
              <Label for="message">Message</Label>
              <Textarea
                id="message"
                placeholder="Your message..."
                rows="5"
                v-model="contactForm.message"
              />
            </div>
            <Alert
              v-if="invalidInputForm"
              variant="destructive"
            >
              <AlertCircle class="w-4 h-4" />
              <AlertTitle>Error</AlertTitle>
              <AlertDescription>
                There is an error in the form. Please check your input.
              </AlertDescription>
            </Alert>

            <Button :disabled="processing" data-test="update-profile-button" class="mt-4">Send message</Button>
            
          </Form>
        </CardContent>

        <CardFooter></CardFooter>
      </Card>
    </section>
  </section>
</template>