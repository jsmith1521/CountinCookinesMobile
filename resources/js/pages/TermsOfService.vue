<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
</script>

<template>
    <div>
         <Head title="Terms of Service" />
        <a href="/" class="text-red-500 mb-6 inline-block hover:underline">
            ← Return to Home
        </a>
        <div style="margin: 20px;">

            <h1 style="font-size: 2rem; margin-bottom: 10px;">Terms of Service</h1>
            <p><strong>Last Updated: September 7, 2026</strong></p>

            <p>Welcome to CountinCookies. By using this app, you agree to the following Terms of Service. Please read
                them carefully.</p>

            <hr>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">1. Acceptance of Terms</h2>
            <p>By creating an account or using this app, you agree to these Terms of Service and our Privacy Policy. If
                you do not agree, please do not use the app.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">2. Eligibility</h2>
            <p>You must be at least 18 years old to use this app.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">3. Your Account</h2>
            <p>You are responsible for maintaining the confidentiality of your login credentials. You agree not to share
                your account or allow unauthorized access.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">4. Bank Connections</h2>
            <p>Bank connections are handled securely through <strong>Plaid</strong>. You authorize Plaid to access your
                financial data and provide it to this app solely for the purpose of displaying your accounts and
                generating insights.</p>
            <p>This app never receives your bank login credentials.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">5. Use of the App</h2>
            <p>You agree not to:</p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li>Use the app for any illegal purpose</li>
                <li>Attempt to reverse engineer or disrupt the app</li>
                <li>Upload harmful or malicious content</li>
            </ul>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">6. Data & Insights</h2>
            <p>The financial insights provided by this app are for informational purposes only. They are not financial,
                legal, or investment advice.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">7. Availability & Updates</h2>
            <p>The app may experience downtime, updates, or changes. Features may be added, modified, or removed at any
                time.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">8. Termination</h2>
            <p>You may delete your account at any time. We may suspend or terminate accounts that violate these Terms.
            </p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">9. Limitation of Liability</h2>
            <p>This app is provided “as is” without warranties of any kind. We are not responsible for financial
                decisions you make based on the insights provided.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">10. Third-Party Services</h2>
            <p>Bank connections and financial data are provided by Plaid. Your use of Plaid is subject to their terms
                and policies.</p>
            <p>
                <a href="https://plaid.com/legal" target="_blank" style="color: #0066cc;">
                    https://plaid.com/legal
                </a>
            </p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">11. Changes to Terms</h2>
            <p>We may update these Terms from time to time. Continued use of the app means you accept the updated Terms.
            </p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">12. Contact</h2>
            <p>If you have questions about these Terms, contact:</p>
            <p><strong>Support@countincookies.com</strong></p>

        </div>
    </div>
</template>
