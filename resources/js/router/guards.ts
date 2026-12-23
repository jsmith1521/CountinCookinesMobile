import type { NavigationGuardWithThis } from 'vue-router';
import { getCachedUser, isAuthenticated, isPremiumUser, logout } from '@/lib/auth';
import { getIncomingBudgetDraft } from '@/lib/budgetDraft';

const AUTH_REQUIRED_PATHS = new Set([
    '/dashboard',
    '/newbudgetincoming',
    '/newbudgetoutgoing',
    '/importBudget',
    '/exportBudget',
    '/settings/profile',
    '/settings/password',
    '/settings/two-factor',
    '/contactUs',
    '/logout',
]);

const PREMIUM_REQUIRED_PATHS = [
    '/premiumFeatures/PremiumFeaturesSavingsCalculator',
    '/premiumFeatures/PremiumFeaturesConnectionPage',
    '/premiumFeatures/PremiumFeaturesDashboard',
];

export const authNavigationGuard: NavigationGuardWithThis<undefined> = async (to) => {
    const loggedIn = isAuthenticated();

    const needsAuth =
        Boolean(to.meta?.requiresAuth) ||
        Boolean(to.meta?.requiresPremium) ||
        AUTH_REQUIRED_PATHS.has(to.path) ||
        PREMIUM_REQUIRED_PATHS.some((prefix) => to.path.startsWith(prefix));

    if (needsAuth && !loggedIn) {
        return {
            name: 'login',
            query: { redirect: to.fullPath },
        };
    }

    if (to.path === '/logout' || to.name === 'logout') {
        await logout(false);
        return { name: 'login' };
    }

    if (to.meta?.guestOnly && loggedIn) {
        return { name: 'dashboard' };
    }

    const needsPremium =
        Boolean(to.meta?.requiresPremium) ||
        PREMIUM_REQUIRED_PATHS.some((prefix) => to.path.startsWith(prefix));

    if (needsPremium && !isPremiumUser()) {
        return {
            name: 'pricing',
            query: { reason: 'premium_required', redirect: to.fullPath, user: getCachedUser() },
        };
    }

    if (to.meta.requiresIncomingBudgetDraft) {
        const draft = getIncomingBudgetDraft();
        if (!draft) {
            return {
                name: 'NewBudgetIncoming',
                query: { reason: 'missing_incoming_draft' },
            };
        }

        // if (to.name === 'NewBudgetOutgoing') {
        //     return { 
        //         name: 'NewBudgetIncoming', 
        //         query: { reason: 'cant use url directly' } 
        //     };
        // }
    }
};