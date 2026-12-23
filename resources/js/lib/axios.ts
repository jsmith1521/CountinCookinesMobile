import axios from 'axios';
import router from '@/router';
import { clearAuthSession, getToken, logout } from '@/lib/auth';

axios.defaults.baseURL = import.meta.env.VITE_API_URL || '';
axios.defaults.headers.common.Accept = 'application/json';

const existingToken = getToken();
if (existingToken) {
    axios.defaults.headers.common.Authorization = `Bearer ${existingToken}`;
}

axios.interceptors.request.use((config) => {
    const token = getToken();
    if (token) {
        config.headers = config.headers ?? {};
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

let isRedirectingToLogin = false;
let isRedirectingToPricing = false;

axios.interceptors.response.use(
    (response) => response,
    async (error) => {
        const status: number | undefined = error?.response?.status;
        const requestUrl: string = error?.config?.url || '';

        const isAuthEndpoint =
            requestUrl.includes('/api/login') ||
            requestUrl.includes('/api/register') ||
            requestUrl.includes('/api/two-factor-challenge');

        if (status === 401 && !isAuthEndpoint) {
            clearAuthSession();

            if (!isRedirectingToLogin && router.currentRoute.value.name !== 'login') {
                isRedirectingToLogin = true;
                try {
                    await router.push({
                        name: 'login',
                        query: { redirect: router.currentRoute.value.fullPath },
                    });
                } finally {
                    isRedirectingToLogin = false;
                }
            }
        }

        if (status === 403) {
            const code = error?.response?.data?.code;
            const currentRoute = router.currentRoute.value;
            const isPremiumRoute =
                Boolean(currentRoute.meta?.requiresPremium) ||
                currentRoute.path.startsWith('/premiumFeatures');

            if (
                (code === 'PREMIUM_REQUIRED' || isPremiumRoute) &&
                !isRedirectingToPricing &&
                currentRoute.name !== 'pricing'
            ) {
                isRedirectingToPricing = true;
                try {
                    await router.push({
                        name: 'pricing',
                        query: { reason: 'premium_required', redirect: currentRoute.fullPath },
                    });
                } finally {
                    isRedirectingToPricing = false;
                }
            }
        }

        return Promise.reject(error);
    },
);

export { logout };