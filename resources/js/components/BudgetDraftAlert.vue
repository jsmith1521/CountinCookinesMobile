<script setup lang="ts">
import { computed, withDefaults, defineProps, defineEmits } from 'vue';
import type { IncomingBudgetDraft } from '@/lib/budgetDraft';

const props = withDefaults(
    defineProps<{
        existingDraft: IncomingBudgetDraft;
        /** Optional wrapper classes so it can adapt to wider/narrower pages */
        containerClass?: string;
    }>(),
    {
        containerClass: 'w-full max-w-3xl mx-auto',
    },
);

const emit = defineEmits<{
    (e: 'continueDraft'): void;
    (e: 'goToOutgoingBudget'): void;
    (e: 'startFresh'): void;
}>();

const budgetName = computed(() => {
    return (
        props.existingDraft?.data?.find(
            (item: any) => item.key === 'NameofBudget',
        )?.value ?? ''
    );
});

const budgetDate = computed(() => {
    return (
        props.existingDraft?.data?.find(
            (item: any) => item.key === 'budgetDate',
        )?.value ?? ''
    );
});
</script>

<template>
    <div role="alert" :class="[
        'relative my-6 overflow-hidden rounded-t-2xl border border-amber-500/25 bg-[#121214] p-6 shadow-xl shadow-black/35 md:p-8',
        containerClass,
    ]">
        <!-- Warm gradient top glow (Tailwind v4 syntax + inline fallback) -->
        <div class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-linear-to-r from-amber-500 via-orange-500 to-amber-400"
            style="background-image: linear-gradient(to right, #f59e0b, #f97316, #fbbf24);" />

        <!-- Header / Badge Row -->
        <div class="flex items-center gap-3">
            <div
                class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-amber-500/20 bg-amber-500/10 text-2xl">
                🍪
                <span class="absolute -right-1 -bottom-1 text-xs">✨</span>
            </div>

            <span
                class="inline-flex items-center rounded-full border border-amber-500/25 bg-amber-500/10 px-3 py-1 text-xs font-semibold tracking-wider text-amber-300 uppercase">
                Budget in Progress
            </span>
        </div>

        <!-- Content -->
        <div class="mt-5 space-y-4">
            <h3 class="flex items-center gap-2 text-xl font-bold text-white md:text-2xl">
                You already have an incoming budget in progress
                <span class="hidden sm:inline">🍪</span>
            </h3>

            <!-- Distinct color-coded draft summary -->
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 px-4 py-3">
                    <div class="text-xs font-semibold tracking-wide text-amber-300/80 uppercase">
                        Draft Name
                    </div>
                    <div class="mt-0.5 text-base font-bold text-amber-200 md:text-lg">
                        {{ budgetName || 'Untitled Budget' }}
                    </div>
                </div>

                <div class="rounded-xl border border-sky-400/30 bg-sky-500/10 px-4 py-3">
                    <div class="text-xs font-semibold tracking-wide text-sky-300/80 uppercase">
                        Draft Date
                    </div>
                    <div class="mt-0.5 text-base font-bold text-sky-200 md:text-lg">
                        {{ budgetDate || 'No date set' }}
                    </div>
                </div>
            </div>

            <p class="text-base leading-relaxed text-zinc-200">
                Would you like to continue editing this draft, jump straight to outgoing expenses for these dates, or
                start fresh with a new budget?
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-zinc-800/80 pt-4">
            <div class="flex flex-wrap gap-2.5">
                <button type="button" @click="emit('continueDraft')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-linear-to-r from-orange-500 to-amber-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-orange-950/30 transition-all hover:scale-[1.02] hover:from-orange-600 hover:to-amber-600 focus:ring-2 focus:ring-orange-500/50 focus:outline-none active:scale-[0.98]">
                    <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                    Continue Draft
                </button>

                <button type="button" @click="emit('goToOutgoingBudget')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-sky-400/30 bg-sky-500/10 px-4 py-2.5 text-sm font-semibold text-sky-200 transition-all hover:bg-sky-500/20 focus:ring-2 focus:ring-sky-400/40 focus:outline-none active:scale-[0.98]">
                    <svg class="h-4 w-4 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <path d="M12 8v8M8 12h8" />
                    </svg>
                    Complete Outgoing Budget
                </button>
            </div>

            <button type="button" @click="emit('startFresh')"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-500/30 bg-red-600/15 px-4 py-2.5 text-sm font-semibold text-red-300 transition-all hover:bg-red-600/25 hover:text-red-200 focus:ring-2 focus:ring-red-500/40 focus:outline-none active:scale-[0.98]">
                <svg class="h-4 w-4 fill-none stroke-current" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2" />
                </svg>
                Start Fresh
            </button>
        </div>
    </div>
</template>