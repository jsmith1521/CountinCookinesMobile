export interface IncomingBudgetDraft {
    NameofBudget: string;
    budgetDate: string;
    NameofIncome?: string;
    TypeofIncome?: string;
    FrequencyofIncome: string;
    AmountofIncome: string;
}

const DRAFT_KEY = 'countin_cookies_incoming_budget_draft';

export function getIncomingBudgetDraft(): IncomingBudgetDraft | null {
    const raw = localStorage.getItem(DRAFT_KEY);
    if (!raw) return null;
    try {
        const parsed = JSON.parse(raw) as IncomingBudgetDraft;
        const budgetName = parsed.data.find((item: any) => item.key === 'NameofBudget')?.value ?? '';
        const budgetDate = parsed.data.find((item: any) => item.key === 'budgetDate')?.value ?? '';
        if (!budgetName && !budgetDate) 
            return null;
        return parsed;
    } catch {
        return null;
    }
}

export function saveIncomingBudgetDraft(draft: IncomingBudgetDraft): void {
    localStorage.setItem(
        DRAFT_KEY,
        JSON.stringify({
            ...draft,
            updatedAt: new Date().toISOString(),
        }),
    );
}

export function clearIncomingBudgetDraft(): void {
    localStorage.removeItem(DRAFT_KEY);
}