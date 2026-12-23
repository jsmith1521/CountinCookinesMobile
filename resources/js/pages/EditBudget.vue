<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import EditBudgetIncomingTable from '@/pages/EditBudgetIncomingTable.vue';
import EditBudgetOutgoingTable from '@/pages/EditBudgetOutgoingTable.vue';
import { type BreadcrumbItem } from '@/types';
import axios from 'axios';
import { LoaderCircle } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

/** Global Const */
const currentYear = new Date().getFullYear();
const fiveYearsFromCurrentYear = currentYear + 5;

function parseLocalStorageJson<T>(key: string, fallback: T): T {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    try {
        return JSON.parse(raw) as T;
    } catch {
        return raw as unknown as T;
    }
}

const action = parseLocalStorageJson<string>('action', '');
const storedBudgetDate = parseLocalStorageJson<{ budgetDate?: string } | string>(
    'budgetDate',
    '',
);
const budgetDate =
    typeof storedBudgetDate === 'string'
        ? storedBudgetDate
        : (storedBudgetDate?.budgetDate ?? '');

const storedBudgetName = parseLocalStorageJson<{ budgetName?: string } | string>(
    'budgetName',
    '',
);
const budgetName =
    typeof storedBudgetName === 'string'
        ? storedBudgetName
        : (storedBudgetName?.budgetName ?? '');

const saving = ref(false);
const formErrors = ref<Record<string, string>>({});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Edit Budget',
        href: '/editBudget',
    },
];

async function saveEditData(post: any) {
    if (action === 'incoming') {
        await saveEditIncomingInfo(post);
    } else {
        await saveEditOutgoingInfo(post);
    }
}

function setData(post: any) {
    const data: { key: string; value: any }[] = [];
    const row = post.target;
    data.push({
        key: 'budgetMonthYear',
        value: budgetDate,
    });
    data.push({
        key: 'NameofBudget',
        value: budgetName,
    });

    for (let x = 0; x < row.length; x++) {
        if (row[x].nodeName == 'INPUT' || row[x].nodeName == 'BUTTON') {
            if (
                row[x].id == 'TypeofOutgoing' ||
                row[x].id == 'FrequencyofOutgoing' ||
                row[x].id == 'TypeofIncome' ||
                row[x].id == 'FrequencyofIncome'
            ) {
                data.push({
                    key: row[x].id,
                    value: row[x].innerText,
                });
            } else if (
                row[x].id == 'DueDate' ||
                row[x].id == 'DatePaid'
            ) {
                const date = new Date(row[x].innerText);
                const formatted =
                    date.getFullYear() +
                    '-' +
                    String(date.getMonth() + 1).padStart(2, '0') +
                    '-' +
                    String(date.getDate()).padStart(2, '0');
                data.push({
                    key: row[x].id,
                    value: formatted,
                });
            } else {
                if (row[x].name != '' && row[x].value != '') {
                    data.push({
                        key: row[x].name,
                        value: row[x].value,
                    });
                }
            }
        }
    }
    return data;
}

async function saveEditIncomingInfo(post: any) {
    saving.value = true;
    formErrors.value = {};
    const data = setData(post);
    LogFrontend('EditBudget:saveEditIncomingInfo:callFunction', { path: '/api/saveEditIncomeInfo' }, 'frontend');
    try {
        const response = await axios.post('/api/saveEditIncomeInfo', data);
        if (response.data.status == 200 || response.status === 200) {
            await router.push('/dashboard');
        }
    } catch (err: unknown) {
        if (axios.isAxiosError(err) && err.response?.data?.errors) {
            formErrors.value = err.response.data.errors;
        }
        LogFrontend('EditBudget:saveEditIncomingInfo:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
    } finally {
        saving.value = false;
    }
}

async function saveEditOutgoingInfo(post: any) {
    saving.value = true;
    formErrors.value = {};
    const data = setData(post);
    LogFrontend('EditBudget:saveEditOutgoingInfo:callFunction', { path: '/api/saveEditOutgoingInfo' }, 'frontend');
    try {
        const response = await axios.post('/api/saveEditOutgoingInfo', data);
        if (response.data.status == 200 || response.status === 200) {
            await router.push('/dashboard');
        }
    } catch (err: any) {
        if (axios.isAxiosError(err) && err.response?.data?.errors) {
            formErrors.value = err.response.data.errors;
        }
        LogFrontend('EditBudget:saveEditOutgoingInfo:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
    } finally {
        saving.value = false;
    }
}

onMounted(() => {
    document.title = 'Edit Budget | Countin Cookies';
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <form @submit.prevent="saveEditData" class="flex flex-col gap-6">
            <div class="m-5">
                <EditBudgetIncomingTable v-if="action === 'incoming'" :budgetDate="budgetDate" :budgetName="budgetName"
                    :processing="saving" :errors="formErrors" :currentYear="currentYear"
                    :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear" />
                <EditBudgetOutgoingTable v-if="action === 'outgoing'" :budgetDate="budgetDate" :budgetName="budgetName"
                    :processing="saving" :errors="formErrors" :currentYear="currentYear"
                    :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear" />
                <Button type="submit" class="mt-2 w-full cursor-pointer" tabindex="7" :disabled="saving"
                    data-test="update-button">
                    <LoaderCircle v-if="saving" class="h-4 w-4 animate-spin" />
                    Update
                </Button>
            </div>
        </form>
    </AppLayout>
</template>