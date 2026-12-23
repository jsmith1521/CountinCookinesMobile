<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { typeOfIncomeObject, frequencyOfObject, typeOfOutgoingObject } from '@/lib/utils';
import axios from 'axios';
import { LoaderCircle, BadgeCheckIcon } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

/** Global Const */
const loading = ref(false);
const error = ref<string | null>(null);
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Import Budget',
        href: '/importBudget',
    },
];

function safeLogFrontend(event: string, payload: Record<string, any>, source: string) {
    if (typeof (window as any).logFrontend === 'function') {
        (window as any).logFrontend(event, payload, source);
    }
}

async function processUpload(e: Event) {
    loading.value = true;
    error.value = null;
    const form = e.target as HTMLFormElement | null;
    if (!form) {
        alert('Please upload a valid CSV file.');
        loading.value = false;
        return;
    }

    const input = form.querySelector(
        'input[type="file"]',
    ) as HTMLInputElement | null;
    const file = input?.files?.[0];
    if (!file) {
        alert('Please upload a valid CSV file.');
        loading.value = false;
        return;
    }

    if (file.name.toLowerCase().endsWith('.csv')) {
        const formData = new FormData();
        formData.append('import-csv-uploader', file);
        try {
            safeLogFrontend('ImportBudget:processUpload:callFunction', { path: '/api/importCsv' }, 'frontend');
            const response = await axios.post('/api/importCsv', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            if (response.status === 200) {
                await router.push('/importBudgetProcessing');
            } else {
                alert(
                    'There was an error importing the budget. Please try again.',
                );
            }
        } catch (err: unknown) {
            safeLogFrontend('ImportBudget:processUpload:Error', { error: err instanceof Error ? err.message : String(err) }, 'frontend');
            error.value = err instanceof Error ? err.message : String(err);
            alert(error.value);
        } finally {
            safeLogFrontend('ImportBudget:processUpload:finally', { loading: false }, 'frontend');
            loading.value = false;
        }
    } else {
        alert('Please upload a valid CSV file.');
        loading.value = false;
    }

    const uploadElement = document.getElementById('upload_file') as HTMLInputElement | null;
    if (uploadElement) {
        uploadElement.value = '';
    }
}

onMounted(() => {
    document.title = 'Import Budget | Countin Cookies';
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <form @submit.prevent="processUpload" class="flex flex-col items-center justify-center gap-6">
            <div class="text-left" style="height: 100px; width: auto; margin: auto; padding-top: 15px;">
                <div class="pt-4">
                    <p class="pt-4 text-center font-semibold">
                        CSV Upload Format
                    </p>

                    <p class="pt-4">
                        To upload a CSV, please follow the required format below.
                    </p>

                    <p class="pt-4">
                        <span class="text-green-500 font-medium">Incoming Budgets</span> —
                        Name of Budget, Name of Income, Type of Income, Frequency of Income,
                        Amount of Income, Budget Month/Year
                    </p>

                    <p class="pt-4 italic">
                        Example: test 1, my job, Job, Quarterly, 6000, 12/2025
                    </p>

                    <p class="pt-4">
                        <span class="text-red-500 font-medium">Outgoing Budgets</span> —
                        Name of Budget, Name of Outgoing, Type of Outgoing, Frequency of Outgoing,
                        Amount of Outgoing, Due Date, Date Paid, Budget Month/Year
                    </p>

                    <p class="pt-4 italic">
                        Example: test 1, rent, Rent, Bi-Weekly, 1500, 2025-12-26, 2025-12-26, 12/2025
                    </p>
                </div>

                <div class="pt-6">
                    <p class="pb-2">
                        Ensure the budget names match exactly across both incoming and outgoing entries.
                    </p>
                    <p class="pb-2">
                        Confirm that your CSV contains no extra spaces, blank lines, or formatting issues.
                    </p>
                    <p class="pb-2">
                        Refer to the lists below for the accepted income types, outgoing types,
                        and frequency values.
                    </p>
                    <p class="pb-2">
                        If you need a template, you can download one
                        <a href="/budgetTemplateSample.csv" class="text-blue-600 underline">here</a>.
                    </p>
                </div>

                <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div class="container mx-auto py-5">
                        <p class="font-medium pb-2">Accepted Income Types</p>
                        <div v-for="item in typeOfIncomeObject" :key="item">
                            <Badge variant="secondary" class="bg-blue-500 text-white dark:bg-blue-600">
                                <BadgeCheckIcon />
                                {{ item }}
                            </Badge>
                        </div>
                    </div>

                    <div class="container mx-auto py-5">
                        <p class="font-medium pb-2">Accepted Outgoing Types</p>
                        <div v-for="item in typeOfOutgoingObject" :key="item">
                            <Badge variant="secondary" class="bg-blue-500 text-white dark:bg-blue-600">
                                <BadgeCheckIcon />
                                {{ item }}
                            </Badge>
                        </div>
                    </div>

                    <div class="container mx-auto py-5">
                        <p class="font-medium pb-2">Accepted Frequency Values</p>
                        <div v-for="item in frequencyOfObject" :key="item">
                            <Badge variant="secondary" class="bg-blue-500 text-white dark:bg-blue-600">
                                <BadgeCheckIcon />
                                {{ item }}
                            </Badge>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-8">
                    <Label for="upload_file" class="font-medium">Upload a File</Label>
                    <Input type="file" id="upload_file" class="cursor-pointer border border-white ml-2 pl-2 w-1/2" />
                </div>
                <div class="text-center" style="margin-top: 35px">
                    <Button type="submit" class="mt-2 w-full mb-3 cursor-pointer" tabindex="7" :disabled="loading"
                        data-test="import-button">
                        <LoaderCircle v-if="loading" class="h-4 w-4 animate-spin" />
                        Upload
                    </Button>
                </div>
            </div>
        </form>
    </AppLayout>
</template>