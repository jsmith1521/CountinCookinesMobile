<script setup lang="ts">
    import { ref, onMounted} from 'vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import axios from "axios";
    import { exportBudget } from '@/routes';
    import { type BreadcrumbItem } from '@/types';
    import { Form, Head } from '@inertiajs/vue3';
    import { LoaderCircle } from 'lucide-vue-next';
    import { Button } from '@/components/ui/button';
    import { Progress } from '@/components/ui/progress'

    /** Global Const */
    const loading = ref(false)
    const error = ref<string | null>(null)
    const files = ref<File[]>([]);
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Export Budget',
            href: exportBudget().url,
        },
    ]

    // add to utility file later
    async function processUpload(e: Event) {
        loading.value = true
        error.value = null
        const form = e.target as HTMLFormElement | null;
        if (!form) {
            alert("Please upload a valid CSV file.");
            loading.value = false;
            return;
        }
        const input = form.querySelector('input[type="file"]') as HTMLInputElement | null;
        const file = input?.files?.[0];
        if (!file){
            alert("Please upload a valid CSV file.");
            loading.value = false;
            return;
        }
        
        if(file.name.includes(".csv")){
            const FormDataComponent = new FormData();
            FormDataComponent.append('import-csv-uploader', file);
            try {
                const response = await axios.post('importCsv', FormDataComponent,  {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
                if(response.status === 200){
                    window.location.href = "/importBudgetProcessing";
                } else {
                    alert("There was an error importing the budget. Please try again.");
                }
            } catch (err: unknown) {
                error.value = err instanceof Error ? err.message : String(err)
                alert(error.value);
            } finally {
                loading.value = false
            }
        } else {
            alert("Please upload a valid CSV file.")
            loading.value = false
        }
        const uploadElement = document.getElementById('upload_file');
        if (uploadElement) {
            (uploadElement as HTMLInputElement).value = ''
        }
    }
</script>

<template>
    <Head title="Edit Budget" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <Form
            method="post"
            v-on:submit.prevent="processUpload"
            v-slot="{ processing }"
            class="flex flex-col gap-6 items-center justify-center"
        >
            <div class="grid w-full max-w-sm items-center gap-1.5">
                <p class="mb-6 text-center">
                    Please upload a CSV file in the following format:
                
                    "Name of Budget","Name of Income","Type of Income","Frequency of Income","Amount of Income","Budget Month Year"
                    "test 1",Disney,Job,Quarterly,6000,12/2025

                    "Name of Budget","Name of Outgoing","Type of Outgoing","Frequency of Outgoing","Amount of Outgoing","Due Date","Date Paid","Budget Month Year"
                    "test 1",rent,Rent,Bi-Weekly,1500,2025-12-26,2025-12-26,12/2025
                </p>
                <Label for="upload_file">Upload a file</Label>
                <Input type="file" id="upload_file" />
                <!-- <Progress :model-value="33" :max="100" /> feature to add for later -->
                <Button
                    type="submit"
                    class="mt-2 w-full"
                    tabindex="7"
                    :disabled="processing"
                    data-test="import-button"
                >
                    <LoaderCircle
                        v-if="processing"
                        class="h-4 w-4 animate-spin"
                    />
                    Upload
                </Button>
            </div>
        </Form>
    </AppLayout>
</template>
