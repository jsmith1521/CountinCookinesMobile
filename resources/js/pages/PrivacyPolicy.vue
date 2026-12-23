<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
</script>

<template>
    <div>
         <Head title="Privacy Policy" />
        <a href="/" class="text-red-500 mb-6 inline-block hover:underline">
            ← Return to Home
        </a>
        <div style="margin: 20px;">
            <h1 style="font-size: 2rem; margin-bottom: 10px;">Privacy Policy</h1>
            <p><strong>Last Updated: September 7, 2026</strong></p>

            <p>Your privacy matters. This app was built to give you clear financial insights without ever compromising
                your security. This policy explains what information is collected, how it’s used, and how it’s
                protected.</p>

            <hr>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">1. Information You Provide</h2>
            <p>When you create an account, you may provide:</p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li>Your name</li>
                <li>Your email address</li>
                <li>A password you create</li>
            </ul>
            <p>This information is used only to create and manage your account.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">2. Bank Connections & Financial Data</h2>
            <p>When you connect a bank, the connection is handled securely through <strong>Plaid</strong>, a trusted
                financial data provider used by major apps and banks.</p>

            <p>This app receives:</p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li>Account names</li>
                <li>Account balances</li>
                <li>Transactions</li>
                <li>Institution identifiers</li>
            </ul>

            <p>This app <strong>never</strong> receives your bank login credentials.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">3. Encryption & Security</h2>
            <p>Sensitive data such as access tokens and account information is encrypted before being stored. Encryption
                ensures that even if someone accessed the database, the data would be unreadable.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">4. How Your Data Is Used</h2>
            <p>Your data is used only to:</p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li>Display your accounts</li>
                <li>Generate insights</li>
                <li>Update your financial dashboard</li>
                <li>Provide real-time changes when your bank updates</li>
            </ul>
            <p>Your data is <strong>never</strong> sold, shared, or used for advertising.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">5. Logging</h2>
            <p>The app logs certain events (like updates, errors, or webhook notifications) to help improve reliability.
                Logs do <strong>not</strong> contain sensitive financial data.</p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">6. Your Control</h2>
            <p>You can:</p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li>Disconnect your bank at any time</li>
                <li>Delete your account</li>
                <li>Request removal of your data</li>
            </ul>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">7. Third-Party Services</h2>
            <p>Bank connections are powered by Plaid. You can read Plaid’s privacy policy here:</p>
            <p>
                <a href="https://plaid.com/legal/#end-user-privacy-policy" target="_blank" style="color: #0066cc;">
                    https://plaid.com/legal/#end-user-privacy-policy
                </a>
            </p>

            <h2 style="font-size: 1.5rem; margin-top: 25px;">8. Contact</h2>
            <p>If you have questions or concerns, contact:</p>
            <p><strong>Support@countincookies.com</strong></p>

        </div>
    </div>
</template>
