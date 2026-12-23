<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
</script>

<template>
    <div>
         <Head title="Refund Policy" />
        <a href="/" class="text-red-500 mb-6 inline-block hover:underline">
            ← Return to Home
        </a>
        <div style="margin: 20px;">
            <h1 style="font-size: 2rem; margin-bottom: 10px;">Refund Policy</h1>
            <p><strong>Last Updated: October 31, 2026</strong></p><br>

            <p>Your satisfaction matters. This app was built to give you clear financial insights without ever
                compromising
                your security. This policy explains the conditions under which refunds are issued.</p>

            <hr>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">1. Refund Policy</h2><br>
            <p>Countin Cookies offers a free 7-day trial for Premium subscriptions.</p><br>

            <p>You may cancel your subscription at any time before the trial period ends to avoid being charged.</p><br>

            <p>Because users have the opportunity to evaluate Premium features during the free trial period,
                subscription
                payments are generally non-refundable.</p><br>

            <p>If you believe you were charged in error, please contact support and we will review your request on a
                case-by-case basis.</p><br>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">2. Contact</h2><br>
            <p>If you have questions or concerns, contact:</p><br>
            <p><strong>Support@countincookies.com</strong></p><br>

        </div>
    </div>
</template>
