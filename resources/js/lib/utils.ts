import type { Updater } from '@tanstack/vue-table';
import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';
import type { Ref } from 'vue';
import axios from 'axios';

declare global {
  interface Window {
    valueUpdater: typeof valueUpdater;
    logFrontend: typeof logFrontend;
    cn: typeof cn;
    urlIsActive: typeof urlIsActive;
    toUrl: typeof toUrl;
    nextFiveYears: typeof nextFiveYears;
    numberofDaysObject: typeof numberofDaysObject;
    typeOfIncomeObject: typeof typeOfIncomeObject;
    frequencyOfObject: typeof frequencyOfObject;
    typeOfOutgoingObject: typeof typeOfOutgoingObject;
    monthsOfTheYear: typeof monthsOfTheYear;
    timeZoneGroups: typeof timeZoneGroups;
    pfcTaxonomy: typeof pfcTaxonomy;
    reasonMap: typeof reasonMap;
    sortBudgetMonths: typeof sortBudgetMonths;
    avatars: typeof avatars;
  }
}

export type LinkTarget = string | { url?: string } | null | undefined;

export function valueUpdater<T extends Updater<any>>(
    updaterOrValue: T,
    ref: Ref,
) {
    ref.value =
        typeof updaterOrValue === 'function'
            ? updaterOrValue(ref.value)
            : updaterOrValue;
}
window.valueUpdater = valueUpdater;

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}
window.cn = cn;

export function urlIsActive(
    urlToCheck: LinkTarget,
    currentUrl: string,
) {
    return toUrl(urlToCheck) === currentUrl;
}
window.urlIsActive = urlIsActive;

export function toUrl(href: LinkTarget): string {
    if (typeof href === 'string') return href;
    return href?.url ?? '';
}
window.toUrl = toUrl;

export function nextFiveYears(){
    const currentYear = new Date().getFullYear();
    return Array.from({ length: 10 }, (_, i) => currentYear + i);
};
window.nextFiveYears = nextFiveYears;

export function logFrontend(message: string, data: any, where: string) {
  axios.post('frontendLogging', {
    message: message,
    data: data,
    where: where,
  })
  .then((response: any) => {
    console.log('Log sent successfully:', response.data);
  })
  .catch((error: any) => {
    console.error('Error sending log:', error);
  });
}
window.logFrontend = logFrontend;

export function sortBudgetMonths(monthArray: any) {
    return [...monthArray].sort((a, b) => {
        const [ma, ya] = a.split('/');
        const [mb, yb] = b.split('/');
        const da: Date = new Date(ya, ma - 1, 1);
        const db: Date = new Date(yb, mb - 1, 1);
        return db.getTime() - da.getTime();
    });
}
window.sortBudgetMonths = sortBudgetMonths;

export const  numberofDaysObject= [
  '30',
  '60',
  '90'
];
window.numberofDaysObject = numberofDaysObject;

export const typeOfIncomeObject = [
    'Job',
    'Child Support',
    'Alimony',
    'Business',
    'Investments',
    'Other',
];
window.typeOfIncomeObject = typeOfIncomeObject;

export const frequencyOfObject = [
    'Weekly',
    'Bi-Weekly',
    'Monthly',
    'Yearly',
    'One-Time',
    'Other',
];
window.frequencyOfObject = frequencyOfObject;

export const typeOfOutgoingObject = [
    'Rent',
    'Utilities',
    'Groceries',
    'Transportation',
    'Insurance',
    'Healthcare',
    'Debt Payments',
    'Entertainment',
    'Subscriptions',
    'Education',
    'Miscellaneous',
    'Other',
];
window.typeOfOutgoingObject = typeOfOutgoingObject;

export const monthsOfTheYear = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
    'July',
    'August',
    'September',
    'October',
    'November',
    'December',
];
window.monthsOfTheYear = monthsOfTheYear;

export const timeZoneGroups = [
  {
    label: "North America",
    items: [
      { value: "est", label: "Eastern Standard Time (EST)" },
      { value: "cst", label: "Central Standard Time (CST)" },
      { value: "mst", label: "Mountain Standard Time (MST)" },
      { value: "pst", label: "Pacific Standard Time (PST)" },
      { value: "akst", label: "Alaska Standard Time (AKST)" },
      { value: "hst", label: "Hawaii Standard Time (HST)" }
    ]
  },
  {
    label: "Europe & Africa",
    items: [
      { value: "gmt", label: "Greenwich Mean Time (GMT)" },
      { value: "cet", label: "Central European Time (CET)" },
      { value: "eet", label: "Eastern European Time (EET)" },
      { value: "west", label: "Western European Summer Time (WEST)" },
      { value: "cat", label: "Central Africa Time (CAT)" },
      { value: "eat", label: "East Africa Time (EAT)" }
    ]
  },
  {
    label: "Asia",
    items: [
      { value: "msk", label: "Moscow Time (MSK)" },
      { value: "ist", label: "India Standard Time (IST)" },
      { value: "cst_china", label: "China Standard Time (CST)" },
      { value: "jst", label: "Japan Standard Time (JST)" },
      { value: "kst", label: "Korea Standard Time (KST)" },
      { value: "ist_indonesia", label: "Indonesia Central Standard Time (WITA)" }
    ]
  },
  {
    label: "Australia & Pacific",
    items: [
      { value: "awst", label: "Australian Western Standard Time (AWST)" },
      { value: "acst", label: "Australian Central Standard Time (ACST)" },
      { value: "aest", label: "Australian Eastern Standard Time (AEST)" },
      { value: "nzst", label: "New Zealand Standard Time (NZST)" },
      { value: "fjt", label: "Fiji Time (FJT)" }
    ]
  },
  {
    label: "South America",
    items: [
      { value: "art", label: "Argentina Time (ART)" },
      { value: "bot", label: "Bolivia Time (BOT)" },
      { value: "brt", label: "Brasilia Time (BRT)" },
      { value: "clt", label: "Chile Standard Time (CLT)" }
    ]
  }
];
window.timeZoneGroups = timeZoneGroups;

export const pfcTaxonomy = {
    // INCOME → Deposit
    INCOME_CHILD_SUPPORT: 'Deposit',
    INCOME_CONTRACTOR: 'Deposit',
    INCOME_DIVIDENDS: 'Deposit',
    INCOME_GIG_ECONOMY: 'Deposit',
    INCOME_INTEREST_EARNED: 'Deposit',
    INCOME_LONG_TERM_DISABILITY: 'Deposit',
    INCOME_MILITARY: 'Deposit',
    INCOME_RENTAL: 'Deposit',
    INCOME_RETIREMENT_PENSION: 'Deposit',
    INCOME_SALARY: 'Deposit',
    INCOME_TAX_REFUND: 'Deposit',
    INCOME_UNEMPLOYMENT: 'Deposit',
    INCOME_OTHER: 'Deposit',

    // LOAN_DISBURSEMENTS → Deposit
    LOAN_DISBURSEMENTS_AUTO: 'Deposit',
    LOAN_DISBURSEMENTS_CASH_ADVANCES: 'Deposit',
    LOAN_DISBURSEMENTS_EWA: 'Deposit',
    LOAN_DISBURSEMENTS_MORTGAGE: 'Deposit',
    LOAN_DISBURSEMENTS_PERSONAL: 'Deposit',
    LOAN_DISBURSEMENTS_STUDENT: 'Deposit',
    LOAN_DISBURSEMENTS_OTHER_DISBURSEMENT: 'Deposit',

    // TRANSFER_IN → Deposit
    TRANSFER_IN_ACCOUNT_TRANSFER: 'Deposit',
    TRANSFER_IN_DEPOSIT: 'Deposit',
    TRANSFER_IN_INVESTMENT_AND_RETIREMENT_FUNDS: 'Deposit',
    TRANSFER_IN_SAVINGS: 'Deposit',
    TRANSFER_IN_TRANSFER_IN_FROM_APPS: 'Deposit',
    TRANSFER_IN_WIRE: 'Deposit',
    TRANSFER_IN_OTHER_TRANSFER_IN: 'Deposit',

    // LOAN_PAYMENTS → Withdraw
    LOAN_PAYMENTS_BNPL: 'Withdraw',
    LOAN_PAYMENTS_CAR_PAYMENT: 'Withdraw',
    LOAN_PAYMENTS_CASH_ADVANCES: 'Withdraw',
    LOAN_PAYMENTS_CREDIT_CARD_PAYMENT: 'Withdraw',
    LOAN_PAYMENTS_EWA: 'Withdraw',
    LOAN_PAYMENTS_MORTGAGE_PAYMENT: 'Withdraw',
    LOAN_PAYMENTS_PERSONAL_LOAN_PAYMENT: 'Withdraw',
    LOAN_PAYMENTS_STUDENT_LOAN_PAYMENT: 'Withdraw',
    LOAN_PAYMENTS_OTHER_PAYMENT: 'Withdraw',

    // TRANSFER_OUT → Withdraw
    TRANSFER_OUT_ACCOUNT_TRANSFER: 'Withdraw',
    TRANSFER_OUT_CRYPTO: 'Withdraw',
    TRANSFER_OUT_INVESTMENT_AND_RETIREMENT_FUNDS: 'Withdraw',
    TRANSFER_OUT_SAVINGS: 'Withdraw',
    TRANSFER_OUT_TRANSFER_OUT_FROM_APPS: 'Withdraw',
    TRANSFER_OUT_WIRE: 'Withdraw',
    TRANSFER_OUT_WITHDRAWAL: 'Withdraw',
    TRANSFER_OUT_OTHER_TRANSFER_OUT: 'Withdraw',

    // BANK_FEES → Withdraw
    BANK_FEES_ATM_FEES: 'Withdraw',
    BANK_FEES_INSUFFICIENT_FUNDS: 'Withdraw',
    BANK_FEES_INTEREST_CHARGE: 'Withdraw',
    BANK_FEES_FOREIGN_TRANSACTION_FEES: 'Withdraw',
    BANK_FEES_OVERDRAFT_FEES: 'Withdraw',
    BANK_FEES_LATE_FEES: 'Withdraw',
    BANK_FEES_CASH_ADVANCE: 'Withdraw',
    BANK_FEES_OTHER_BANK_FEES: 'Withdraw',

    // ENTERTAINMENT → Withdraw
    ENTERTAINMENT_CASINOS_AND_GAMBLING: 'Withdraw',
    ENTERTAINMENT_MUSIC_AND_AUDIO: 'Withdraw',
    ENTERTAINMENT_SPORTING_EVENTS_AMUSEMENT_PARKS_AND_MUSEUMS: 'Withdraw',
    ENTERTAINMENT_TV_AND_MOVIES: 'Withdraw',
    ENTERTAINMENT_VIDEO_GAMES: 'Withdraw',
    ENTERTAINMENT_OTHER_ENTERTAINMENT: 'Withdraw',

    // FOOD_AND_DRINK → Withdraw
    FOOD_AND_DRINK_BEER_WINE_AND_LIQUOR: 'Withdraw',
    FOOD_AND_DRINK_COFFEE: 'Withdraw',
    FOOD_AND_DRINK_FAST_FOOD: 'Withdraw',
    FOOD_AND_DRINK_GROCERIES: 'Withdraw',
    FOOD_AND_DRINK_RESTAURANT: 'Withdraw',
    FOOD_AND_DRINK_VENDING_MACHINES: 'Withdraw',
    FOOD_AND_DRINK_OTHER_FOOD_AND_DRINK: 'Withdraw',

    // GENERAL_MERCHANDISE → Withdraw
    GENERAL_MERCHANDISE_BOOKSTORES_AND_NEWSSTANDS: 'Withdraw',
    GENERAL_MERCHANDISE_CLOTHING_AND_ACCESSORIES: 'Withdraw',
    GENERAL_MERCHANDISE_CONVENIENCE_STORES: 'Withdraw',
    GENERAL_MERCHANDISE_DEPARTMENT_STORES: 'Withdraw',
    GENERAL_MERCHANDISE_DISCOUNT_STORES: 'Withdraw',
    GENERAL_MERCHANDISE_ELECTRONICS: 'Withdraw',
    GENERAL_MERCHANDISE_GIFTS_AND_NOVELTIES: 'Withdraw',
    GENERAL_MERCHANDISE_OFFICE_SUPPLIES: 'Withdraw',
    GENERAL_MERCHANDISE_ONLINE_MARKETPLACES: 'Withdraw',
    GENERAL_MERCHANDISE_PET_SUPPLIES: 'Withdraw',
    GENERAL_MERCHANDISE_SPORTING_GOODS: 'Withdraw',
    GENERAL_MERCHANDISE_SUPERSTORES: 'Withdraw',
    GENERAL_MERCHANDISE_TOBACCO_AND_VAPE: 'Withdraw',
    GENERAL_MERCHANDISE_OTHER_GENERAL_MERCHANDISE: 'Withdraw',

    // HOME_IMPROVEMENT → Withdraw
    HOME_IMPROVEMENT_FURNITURE: 'Withdraw',
    HOME_IMPROVEMENT_HARDWARE: 'Withdraw',
    HOME_IMPROVEMENT_REPAIR_AND_MAINTENANCE: 'Withdraw',
    HOME_IMPROVEMENT_SECURITY: 'Withdraw',
    HOME_IMPROVEMENT_OTHER_HOME_IMPROVEMENT: 'Withdraw',

    // MEDICAL → Withdraw
    MEDICAL_DENTAL_CARE: 'Withdraw',
    MEDICAL_EYE_CARE: 'Withdraw',
    MEDICAL_NURSING_CARE: 'Withdraw',
    MEDICAL_PHARMACIES_AND_SUPPLEMENTS: 'Withdraw',
    MEDICAL_PRIMARY_CARE: 'Withdraw',
    MEDICAL_VETERINARY_SERVICES: 'Withdraw',
    MEDICAL_OTHER_MEDICAL: 'Withdraw',

    // PERSONAL_CARE → Withdraw
    PERSONAL_CARE_GYMS_AND_FITNESS_CENTERS: 'Withdraw',
    PERSONAL_CARE_HAIR_AND_BEAUTY: 'Withdraw',
    PERSONAL_CARE_LAUNDRY_AND_DRY_CLEANING: 'Withdraw',
    PERSONAL_CARE_OTHER_PERSONAL_CARE: 'Withdraw',

    // GENERAL_SERVICES → Withdraw
    GENERAL_SERVICES_ACCOUNTING_AND_FINANCIAL_PLANNING: 'Withdraw',
    GENERAL_SERVICES_AUTOMOTIVE: 'Withdraw',
    GENERAL_SERVICES_CHILDCARE: 'Withdraw',
    GENERAL_SERVICES_CONSULTING_AND_LEGAL: 'Withdraw',
    GENERAL_SERVICES_EDUCATION: 'Withdraw',
    GENERAL_SERVICES_INSURANCE: 'Withdraw',
    GENERAL_SERVICES_POSTAGE_AND_SHIPPING: 'Withdraw',
    GENERAL_SERVICES_STORAGE: 'Withdraw',
    GENERAL_SERVICES_OTHER_GENERAL_SERVICES: 'Withdraw',

    // GOVERNMENT_AND_NON_PROFIT → Withdraw
    GOVERNMENT_AND_NON_PROFIT_DONATIONS: 'Withdraw',
    GOVERNMENT_AND_NON_PROFIT_GOVERNMENT_DEPARTMENTS_AND_AGENCIES: 'Withdraw',
    GOVERNMENT_AND_NON_PROFIT_TAX_PAYMENT: 'Withdraw',
    GOVERNMENT_AND_NON_PROFIT_OTHER_GOVERNMENT_AND_NON_PROFIT: 'Withdraw',

    // TRANSPORTATION → Withdraw
    TRANSPORTATION_BIKES_AND_SCOOTERS: 'Withdraw',
    TRANSPORTATION_GAS: 'Withdraw',
    TRANSPORTATION_PARKING: 'Withdraw',
    TRANSPORTATION_PUBLIC_TRANSIT: 'Withdraw',
    TRANSPORTATION_TAXIS_AND_RIDE_SHARES: 'Withdraw',
    TRANSPORTATION_TOLLS: 'Withdraw',
    TRANSPORTATION_OTHER_TRANSPORTATION: 'Withdraw',

    // TRAVEL → Withdraw
    TRAVEL_FLIGHTS: 'Withdraw',
    TRAVEL_LODGING: 'Withdraw',
    TRAVEL_RENTAL_CARS: 'Withdraw',
    TRAVEL_OTHER_TRAVEL: 'Withdraw',

    // RENT_AND_UTILITIES → Withdraw
    RENT_AND_UTILITIES_GAS_AND_ELECTRICITY: 'Withdraw',
    RENT_AND_UTILITIES_INTERNET_AND_CABLE: 'Withdraw',
    RENT_AND_UTILITIES_RENT: 'Withdraw',
    RENT_AND_UTILITIES_SEWAGE_AND_WASTE_MANAGEMENT: 'Withdraw',
    RENT_AND_UTILITIES_TELEPHONE: 'Withdraw',
    RENT_AND_UTILITIES_WATER: 'Withdraw',
    RENT_AND_UTILITIES_OTHER_UTILITIES: 'Withdraw',

    // OTHER → Withdraw
    OTHER_OTHER: 'Withdraw',
};
window.pfcTaxonomy = pfcTaxonomy;

export const reasonMap = {
    LOW_INCOME_STABILITY: "Income stability is low",
    HIGH_EXPENSE_VOLATILITY: "Expenses vary significantly",
    LOW_SAVINGS_RATE: "Savings rate is low",
    NEGATIVE_BALANCE_TREND: "Balance trend is negative",
    RISK_EVENTS_DETECTED: "Risk events detected (overdrafts, etc.)",
    STRONG_FINANCIAL_HEALTH: "Strong financial health"
};
window.reasonMap = reasonMap;

export const avatars = [
    "https://images.unsplash.com/photo-1492633423870-43d1cd2775eb?w=128&h=128&dpr=2&q=80",
    "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=128&h=128&dpr=2&q=80",
    "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?w=128&h=128&dpr=2&q=80",
    "https://images.unsplash.com/photo-1544723795-3fb6469f5b39?w=128&h=128&dpr=2&q=80",
    "https://images.unsplash.com/photo-1520813792240-56fc4a3765a7?w=128&h=128&dpr=2&q=80",
    "https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=128&h=128&dpr=2&q=80",
    "https://images.unsplash.com/photo-1524503033411-c9566986fc8f?w=128&h=128&dpr=2&q=80",
    "https://github.com/leerob.png",
    "https://github.com/sindresorhus.png",
    "https://github.com/shadcn.png",
    "https://github.com/vercel.png",
    "https://github.com/github.png",
    "https://github.com/octocat.png",
    "https://github.com/primer.png",
    "https://github.com/monalisa.png",
    "https://github.com/dependabot.png",
    "https://github.com/actions.png",
    "https://github.com/npm.png",
    "https://github.com/homebrew.png",
    "https://github.com/astro.png",
    "https://github.com/remix-run.png",
    "https://github.com/tailwindlabs.png",
    "https://github.com/nuxt.png",
    "https://github.com/denoland.png",
    "https://github.com/bun.png",
    "https://github.com/honojs.png",
    "https://github.com/withastro.png"
];
window.avatars = avatars;