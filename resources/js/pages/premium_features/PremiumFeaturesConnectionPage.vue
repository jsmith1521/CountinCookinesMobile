<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import axios from 'axios';
import {
    PopoverClose,
    PopoverContent,
    PopoverRoot,
    PopoverTrigger,
} from 'reka-ui';
import { h, onMounted, ref, render } from 'vue';
import { useRouter } from 'vue-router';
import PlaidLink from 'vue-plaid-link2';
import Loading from '@/components/Loading.vue';

const router = useRouter();

/** Safe logger wrapper if global safeLogFrontend isn't imported yet */
function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).safeLogFrontend === 'function') {
        (window as any).logFrontend(event, payload, source);
    }
}

/** Global Const */
const loading = ref(false);
const showAlert = ref<boolean>(false);
const showError = ref<boolean>(false);
const LinkToken = ref<string | null>(null);
const requiresUpdate = ref(false);
const updateLinkToken = ref<string | null>(null);
const errorMessage = ref<string | string[]>([]);
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Premium Features Connection Page',
        href: '/premiumFeatures/PremiumFeaturesConnectionPage',
    },
];

const PlaidConfig = {
    name: 'Countin Cookies',
    methods: {
        onLoad() {
            safeLogFrontend('premiumFeaturesConnectionPage:PlaidConfigConst:onLoad', { 'message:': 'Plaid Loaded' }, 'frontend');
        },
        onSuccess(public_token: any, metadata: any) {
            getPublicAccessToken(public_token, metadata);
            safeLogFrontend('premiumFeaturesConnectionPage:PlaidConfigConst:onSuccess', { 'function call:': 'getPublicAccessToken(public_token, metadata)' }, 'frontend');
        },
        onExit(err: any, metadata: any) {
            safeLogFrontend('premiumFeaturesConnectionPage:PlaidConfigConst:onExit', { 'Plaid Exit:': err, 'metadata: ': metadata }, 'frontend');
        },
        onEvent(eventName: any, metadata: any) {
            safeLogFrontend('premiumFeaturesConnectionPage:PlaidConfigConst:onEvent', { 'Plaid eventName: ': eventName, 'metadata: ': metadata }, 'frontend');
        },
    },
};

function createConnectionBox(data: any) {
    const wrapperDiv = document.createElement('div');
    wrapperDiv.setAttribute('class', 'wrapper mb-4 text-left');
    wrapperDiv.setAttribute('id', data.institution_id);
    const displayDiv = document.createElement('div');
    displayDiv.setAttribute('style', 'display: inline-block;');
    const textTitle = document.createElement('p');
    textTitle.setAttribute('class', 'textTitle');
    const textDescription = document.createElement('p');
    textDescription.setAttribute('class', 'textDescription');
    const blankDiv = document.createElement('div');
    const button = document.createElement('button');
    button.setAttribute('class', 'buttonToDashBoard');

    const PopoverComponentMount = document.createElement('div');
    const PopoverComponent = h(
        PopoverRoot,
        {},
        {
            default: () => [
                h(
                    PopoverTrigger,
                    {
                        class: 'buttonToDashBoard',
                    },
                    () => 'Delete Connection',
                ),
                h(
                    PopoverContent,
                    {
                        class: 'p-4 bg-gray-900 border border-gray-700 rounded-md w-64 space-y-4',
                    },
                    () => [
                        h(
                            'p',
                            { class: 'text-sm text-gray-300' },
                            'Are you sure you want to delete this connection? This action cannot be undone.',
                        ),
                        h('div', { class: 'flex justify-end gap-3' }, [
                            h(
                                PopoverClose,
                                {
                                    class: 'px-3 py-2 bg-gray-700 text-white rounded-md',
                                },
                                () => 'Cancel',
                            ),
                            h(
                                PopoverClose,
                                {
                                    class: 'px-3 py-2 bg-red-600 text-white rounded-md',
                                    onClick: () =>
                                        deleteConnection(data.institution_id),
                                },
                                () => 'Yes',
                            ),
                        ]),
                    ],
                ),
            ],
        },
    );
    render(PopoverComponent, PopoverComponentMount);

    wrapperDiv.appendChild(displayDiv);
    displayDiv.appendChild(textTitle);
    displayDiv.appendChild(textDescription);
    wrapperDiv.appendChild(blankDiv);
    blankDiv.appendChild(button);
    wrapperDiv.appendChild(PopoverComponentMount);
    const connectionBoxes = document.getElementById('connectionBoxes');
    if (connectionBoxes) {
        connectionBoxes.appendChild(wrapperDiv);
    }

    textTitle.textContent = data.institution_name;
    textDescription.textContent =
        'You are successfully connected. You can now access premium features!';
    button.textContent = 'Go to Dashboard';

    button.addEventListener('click', async () => {
        safeLogFrontend('PremiumFeaturesConnectionPage:button.addEventListener:callFunction', { path: 'getConnectedData', institution_id: data.institution_id }, 'frontend');
        try {
            const response = await axios.post('/api/premiumFeatures/checkItemStatus', {
                institution_id: data.institution_id,
            });
            if (!response) return;

            if (response.status === 200 && !response.data?.requires_update) {
                goToDashboard(data.institution_id);
                return;
            }
            requiresUpdate.value = Boolean(response.data?.requires_update);
            updateLinkToken.value = response.data?.updateAccessToken?.link_token ?? null;
        } catch (error: any) {
            safeLogFrontend(':Error', { error }, 'frontend');
        }
    });
}

async function deleteConnection(institution_id: any) {
    safeLogFrontend('premiumFeaturesConnectionPage:deleteConnection:callFunction', { path: 'deleteConnection' }, 'frontend');
    try {
        const response = await axios.post('/api/premiumFeatures/deleteConnection', {
            institution_id,
        });
        if (response.data.statusCode === 200) {
            const connectionBoxe = document.getElementById(institution_id);
            if (connectionBoxe) {
                connectionBoxe.remove();
            }
            showAlert.value = true;
            setTimeout(() => {
                showAlert.value = false;
            }, 5000);
        } else {
            showError.value = true;
            setTimeout(() => {
                showError.value = false;
            }, 5000);
        }
        safeLogFrontend('premiumFeatureController:deleteConnection:callFunction', { results: response }, 'frontend');
    } catch (error: any) {
        safeLogFrontend('premiumFeatureController:deleteConnection:error', { error }, 'frontend');
        showError.value = true;
        setTimeout(() => {
            showError.value = false;
        }, 5000);
    }
}

async function getPublicAccessToken(public_token: any, metadata: any) {
    loading.value = true;
    safeLogFrontend('premiumFeaturesConnectionPage:getPublicAccessToken:callFunction', { path: 'getPublicAccessToken' }, 'frontend');
    try {
        const response = await axios.post('/api/premiumFeatures/getPublicAccessToken', {
            public_token,
            metadata,
            requiresUpdate: requiresUpdate.value,
        });
        safeLogFrontend('premiumFeaturesConnectionPage:getPublicAccessToken:results', { data: response.data }, 'frontend');
        if (response.data.statusCode === 200 && requiresUpdate.value === false) {
            createConnectionBox(response.data);
        } else if (response.data.statusCode !== 200 && requiresUpdate.value === false) {
            showError.value = true;
            errorMessage.value = response.data.message;
            setTimeout(() => {
                showError.value = false;
            }, 5000);
        }
    } catch (error: any) {
        safeLogFrontend('premiumFeaturesConnectionPage:getPublicAccessToken:error', { error }, 'frontend');
    } finally {
        loading.value = false;
    }
}

async function getConnectedTokens() {
    loading.value = true;
    safeLogFrontend('premiumFeaturesConnectionPage:getConnectedTokens:callFunction', { path: 'getConnectedTokens' }, 'frontend');
    try {
        const response = await axios.post('/api/premiumFeatures/getConnectedTokens');
        if (response.data.content) {
            const tokens = response.data.content;
            tokens.forEach((token: any) => {
                createConnectionBox(token);
            });
        }
    } catch (error: any) {
        safeLogFrontend('premiumFeaturesConnectionPage:getConnectedTokens:error', { error }, 'frontend');
    } finally {
        loading.value = false;
    }
}

async function createLinkToken() {
    safeLogFrontend('premiumFeaturesConnectionPage:createLinkToken:callFunction', { path: 'createLinkToken' }, 'frontend');
    try {
        const response = await axios.post('/api/premiumFeatures/createLinkToken');
        LinkToken.value = response.data.content.link_token;
    } catch (error: any) {
        safeLogFrontend('premiumFeaturesConnectionPage:createLinkToken:error', { error }, 'frontend');
    }
}

function goToDashboard(institutionId: string) {
    router.push(`/premiumFeatures/PremiumFeaturesDashboard/${btoa(institutionId)}`);
}

/** functions loaded when the page loads */
onMounted(async () => {
    document.title = 'Premium Features Connection Page | Countin Cookies';
    await getConnectedTokens();
    await createLinkToken();
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-3xl px-4 py-5">
            <h1 class="mb-4 text-center text-3xl font-bold md:text-4xl">
                Premium Features Connection
            </h1>
            <h1 class="pb-14 text-center text-xl text-muted-foreground">
                Connect your financial accounts to unlock advanced insights, recurring charge
                detection, and the full power of Countin Cookies. Click the button below to
                begin securely linking your bank through Plaid.
            </h1>
            <div v-if="showAlert" style="
                    width: 50%;
                    padding-top: 15px;
                    padding-bottom: 10px;
                    margin: auto;
                    text-align: center;
                ">
                <Alert style="color: green">
                    <AlertTitle>Success!</AlertTitle>
                    <AlertDescription style="color: green">
                        You have successfully disconnected your bank account.
                    </AlertDescription>
                </Alert>
            </div>
            <div v-if="showError" style="
                    width: 50%;
                    padding-top: 15px;
                    padding-bottom: 10px;
                    margin: auto;
                    text-align: center;
                ">
                <Alert variant="destructive">
                    <AlertTitle>Error</AlertTitle>
                    <AlertDescription class="text-center">
                        {{ errorMessage }}
                    </AlertDescription>
                </Alert>
            </div>
            <div class="mb-4 text-center text-3xl font-bold md:text-4xl">
                <PlaidLink :clientName="PlaidConfig.name" env="production" :link_token="LinkToken"
                    :products="['auth', 'transactions', 'identity']"
                    webhook="https://www.app.countincookies.com/api/premiumFeatures/handlePlaidWebhooks"
                    :onLoad="PlaidConfig.methods.onLoad" :onSuccess="PlaidConfig.methods.onSuccess"
                    :onExit="PlaidConfig.methods.onExit" :onEvent="PlaidConfig.methods.onEvent">
                    <button v-if="LinkToken && !loading && !requiresUpdate" class="buttonToConnect">
                        Connect to a Bank Account
                    </button>
                </PlaidLink>
            </div>
            <div v-if="requiresUpdate" class="mb-4 text-center text-3xl font-bold md:text-4xl">
                <PlaidLink :clientName="PlaidConfig.name" env="production" :link_token="updateLinkToken"
                    :products="['auth', 'transactions', 'identity']"
                    webhook="https://www.app.countincookies.com/api/premiumFeatures/handlePlaidWebhooks"
                    :onLoad="PlaidConfig.methods.onLoad" :onSuccess="PlaidConfig.methods.onSuccess"
                    :onExit="PlaidConfig.methods.onExit" :onEvent="PlaidConfig.methods.onEvent">
                    <p>There was an issue. Try again</p>
                    <button class="buttonToConnect">Update Connection</button>
                </PlaidLink>
            </div>
            <p v-if="!loading" class="plaid-notice">
                By connecting your bank, you allow Countin Cookies to access
                your account balances and transactions using Plaid. You consent
                to this data being used to provide budgeting insights only. See
                our
                <a href="/privacyPolicy" class="text-blue-500 underline" target="_blank">Privacy Policy</a>
                and
                <a href="/termsOfService" class="text-blue-500 underline" target="_blank">Terms of Service</a>
                for details.
            </p>
            <div v-if="loading" class="w-full flex flex-col items-center pt-4 gap-3">
                <Loading title="Preparing Your Connections"
                    description="We're securely loading your linked institutions and connection details. This will only take a moment — please avoid refreshing the page while we get everything ready." />
            </div>
            <div id="connectionBoxes"></div>
        </div>
    </AppLayout>
</template>

<style>
.textTitle {
    font-weight: bold;
    margin-left: 15px;
    margin-top: 10px;
    font-size: 15px;
}

.textDescription {
    margin-left: 15px;
    margin-right: 15px;
    margin-top: 5px;
    margin-bottom: 10px;
    font-size: 15px;
    color: gray;
}

.wrapper {
    border: 0.5px solid white;
    display: flex;
    flex-direction: column;
    /* mobile */
    justify-content: space-between;
    align-items: flex-start;
    padding-right: 10px;
    margin-bottom: 16px;
    gap: 12px;
}

@media (min-width: 768px) {
    .wrapper {
        flex-direction: row;
        /* desktop */
        align-items: center;
    }
}

.plaid-notice {
    font-size: 0.85rem;
    color: #6b7280;
    line-height: 1.4;
    align-items: center;
    text-align: center;
    margin: 15px;
}

.buttonToDashBoard {
    text-align: center;
    transition-duration: 0.4s;
    cursor: pointer;
    padding: 5px 10px;
    float: right;
    border: 1px solid white;
    border-radius: 5px;
    font-size: 15px;
}

.buttonToConnect {
    text-align: center;
    transition-duration: 0.4s;
    cursor: pointer;
    padding: 5px 10px;
    float: center;
    border: 1px solid white;
    border-radius: 5px;
    font-size: 15px;
}

.buttonToConnect:hover,
.buttonToDashBoard:hover {
    background-color: #e7e7e7;
    color: black;
}
</style>