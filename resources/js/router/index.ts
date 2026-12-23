import { createRouter, createWebHistory } from 'vue-router';
import { authNavigationGuard } from './guards';

const appName = import.meta.env.VITE_APP_NAME || 'Countin Cookies';

const routes = [
  {
    path: '/',
    name: 'home',
    component: () => import('@/pages/website/HomePage.vue'),
  },
  {
    path: '/privacypolicy',
    name: 'privacypolicy',
    component: () => import('@/pages/website/PrivacyPolicy.vue'),
  },
  {
    path: '/termsofservice',
    name: 'termsofservice',
    component: () => import('@/pages/website/TermsOfService.vue'),
  },
  {
    path: '/refundpolicy',
    name: 'refundpolicy',
    component: () => import('@/pages/website/RefundPolicy.vue'),
  },
  {
    path: '/savingsCalculator',
    name: 'savingsCalculator',
    component: () => import('@/pages/website/savingsCalculator.vue'),
  },
  {
    path: '/promotions',
    name: 'promotions',
    component: () => import('@/pages/website/promotions.vue'),
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('@/pages/auth/Login.vue'),
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('@/pages/auth/Register.vue'),
  },
  {
    path: '/forgot-password',
    name: 'forgot-password',
    component: () => import('@/pages/auth/ForgotPassword.vue'),
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: () => import('@/pages/Dashboard.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/comingSoonPage',
    name: 'comingSoonPage',
    component: () => import('@/pages/ComingSoonPage.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/pricing',
    name: 'pricing',
    component: () => import('@/pages/pricing.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/premiumFeatures/PremiumFeaturesDashboard/:institutionId?',
    name: 'premiumFeatures/premiumFeaturesDashboard',
    component: () => import('@/pages/premium_features/PremiumFeaturesDashboard.vue'),
    meta: {
      requiresAuth: true,
      requiresPremium: true,
    },
  },
  {
    path: '/premiumFeatures/PremiumFeaturesConnectionPage',
    name: 'premiumFeatures/PremiumFeaturesConnectionPage',
    component: () => import('@/pages/premium_features/PremiumFeaturesConnectionPage.vue'),
    meta: {
      requiresAuth: true,
      requiresPremium: true,
    },
  },
  {
    path: '/premiumFeatures/PremiumFeaturesSavingsCalculator',
    name: 'premiumFeatures/PremiumFeaturesSavingsCalculator',
    component: () => import('@/pages/premium_features/PremiumFeaturesSavingsCalculator.vue'),
    meta: {
      requiresAuth: true,
      requiresPremium: true,
    },
  },
  {
    path: '/editBudget',
    name: 'EditBudget',
    component: () => import('@/pages/EditBudget.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/newbudgetincoming',
    name: 'NewBudgetIncoming',
    component: () => import('@/pages/NewBudgetIncoming.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/newbudgetoutgoing',
    name: 'NewBudgetOutgoing',
    component: () => import('@/pages/NewBudgetOutgoing.vue'),
    meta: {
      requiresAuth: true,
      requiresIncomingBudgetDraft: true,
    },
  },
  {
    path: '/importBudget',
    name: 'ImportBudget',
    component: () => import('@/pages/ImportBudget.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/exportBudget',
    name: 'ExportBudget',
    component: () => import('@/pages/ExportBudget.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/contactUs',
    name: 'ContactUs',
    component: () => import('@/pages/ContactUs.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/exportBudgetProcessing',
    name: 'ExportBudgetProcessing',
    component: () => import('@/pages/ExportBudgetProcessing.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/importBudgetProcessing',
    name: 'ImportBudgetProcessing',
    component: () => import('@/pages/ImportBudgetProcessing.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/email/verify',
    name: 'auth/VerifyEmail',
    component: () => import('@/pages/auth/VerifyEmail.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/settings',
    redirect: '/settings/profile',
  },
  {
    path: '/settings/profile',
    name: 'settings/profile',
    component: () => import('@/pages/settings/Profile.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/settings/password',
    name: 'settings/password',
    component: () => import('@/pages/settings/ResetPassword.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/settings/two-factor',
    name: 'settings/two-factor',
    component: () => import('@/pages/settings/TwoFactor.vue'),
    meta: {
      requiresAuth: true,
    },
  },
  {
    path: '/settings/SetupTwoFactor',
    name: 'settings/SetupTwoFactor',
    component: () => import('@/pages/settings/SetupTwoFactor.vue'),
    meta: {
      requiresAuth: true,
    },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,

  scrollBehavior(to, _from, savedPosition) {
    if (savedPosition) {
      return savedPosition;
    }

    if (to.hash) {
      return {
        el: to.hash,
        behavior: 'smooth',
      };
    }

    return {
      top: 0,
      behavior: 'smooth',
    };
  },
});

router.beforeEach(authNavigationGuard)

router.afterEach((to) => {
  const pageTitle = to.meta.title as string | undefined;
  document.title = pageTitle ? `${pageTitle} - ${appName}` : appName;
});

export default router;