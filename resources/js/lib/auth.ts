import axios from 'axios';
import router from '@/router';
import type { User } from '@/types';

const TOKEN_KEY = 'auth_token';
const USER_KEY = 'user';

export interface PremiumCapableUser extends Partial<User> {
    is_premium_user?: boolean;
    stripe_subscription_status?: string;
    stripe_subscription_interval?: string;
}

export function getToken(): string | null {
    return localStorage.getItem(TOKEN_KEY);
}

export function setAuthSession(token: string, user?: Partial<User> | null): void {
    localStorage.setItem(TOKEN_KEY, token);
    axios.defaults.headers.common.Authorization = `Bearer ${token}`;

    if (user) {
        localStorage.setItem(USER_KEY, JSON.stringify(user));
    }
}

export function clearAuthSession(): void {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
    delete axios.defaults.headers.common.Authorization;
}

export function getCachedUser(): PremiumCapableUser | null {
    const raw = localStorage.getItem(USER_KEY);
    if (!raw) return null;

    try {
        return JSON.parse(raw) as PremiumCapableUser;
    } catch {
        return null;
    }
}

export function isAuthenticated(): boolean {
    return Boolean(getToken());
}

export function isPremiumUser(user: PremiumCapableUser | null = getCachedUser()): boolean {
    if (!user) return false;

    if (user.is_premium_user === true) {
        return true;
    }

    const status = user.stripe_subscription_status?.toLowerCase();
    if (status === 'active' || status === 'trialing' || status === 'premium') {
        return true;
    }

    const plan = user.stripe_subscription_interval?.toLowerCase();
    return plan === 'monthly' || plan === 'annual' || plan === 'yearly';
}

export async function fetchCurrentUser(): Promise<User | null> {
    if (!getToken()) return null;

    const response = await axios.get('/api/user');
    const userData = (response.data?.user ?? response.data) as User | undefined;

    if (userData && typeof userData === 'object') {
        localStorage.setItem(USER_KEY, JSON.stringify(userData));
        return userData;
    }

    return null;
}

export async function logout(redirectToLogin = true): Promise<void> {
    try {
        if (getToken()) {
            await axios.post('/api/logout');
        }
    } catch {
        // Ignore network/token errors during logout so local session is still cleared
    } finally {
        clearAuthSession();
        if (redirectToLogin && router.currentRoute.value.name !== 'login') {
            await router.push({ name: 'login' });
        }
    }
}