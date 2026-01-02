<script setup lang="ts">
    import { ref, computed, onMounted} from 'vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import axios from "axios";
    import { exportBudget } from '@/routes';
    import { type BreadcrumbItem } from '@/types';
    import { Form, Head } from '@inertiajs/vue3';
    import InputError from '@/components/InputError.vue';
    import { LoaderCircle } from 'lucide-vue-next';
    import { Button } from '@/components/ui/button';
    import VueSelect from "vue3-select-component";
    import "vue3-select-component/styles";

    /** Global Const */
    const loading = ref(false)
    const disableButton = ref(true)
    const error = ref<string | null>(null)
    const processing = computed(() => loading.value)
    const processingButton = computed(() => disableButton.value)
    const selectedOptionDataAvailableBudgetDates = ref("");
    const selectedOptionDataAvailableBudgetNames = ref("");
    const dataAvailableBudgetNames = ref<any[]>([])
    const dataAvailableBudgetDates = ref<any[]>([])
    const dataNames = ref<any[]>([])
    const dataDates = ref<any[]>([])
    const fetchedData = ref<any[]>([])
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Export Budget',
            href: exportBudget().url,
        },
    ]

    // add to utility file later
    async function fetchAvailableBudgetNamesAndDates() {
        loading.value = true
        error.value = null
        try {
            const response = await axios.get('getAvailableBudgetDates')
            fetchedData.value = response.data.data ?? []
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
        } finally {
            loading.value = false
        }
        for(let x = 0; x < fetchedData.value.length; x++){
            if(!dataAvailableBudgetNames.value.includes(fetchedData.value[x]['name'])){
                dataAvailableBudgetNames.value.push(fetchedData.value[x]['name'])
            }
        }
        dataNames.value = [...dataAvailableBudgetNames.value];
    }

    async function createReport() {
        loading.value = true
        disableButton.value = true
        error.value = null
        const data = [];
        data.push({
            key: 'dataAvailableBudgetNames',
            value: document.getElementById('vue-select-dataAvailableBudgetNames-combobox')?.innerText,
        });
        data.push({
            key: 'dataAvailableBudgetDates',
            value: document.getElementById('vue-select-dataAvailableBudgetDates-combobox')?.innerText.replace('\n', ','),
        });

        try {
            const response =await axios.post('createExportBudgetCSV', data)
            if(response.status === 200){
                window.location.href = "/exportBudgetProcessing";
            } else {
                alert("There was an error importing the budget. Please try again.");
            }
        } catch (err: unknown) {
            error.value = err instanceof Error ? err.message : String(err)
            alert(error.value);
        } finally {
            loading.value = false
        }
    }

    function setDatesAvailable(value: any) {
        dataAvailableBudgetDates.value = [];
        for(let x = 0; x < fetchedData.value.length; x++){
            if(fetchedData.value[x]['name'] === value && !dataAvailableBudgetDates.value.includes(fetchedData.value[x]['budgetMonthYear'])){
                dataAvailableBudgetDates.value.push(fetchedData.value[x]['budgetMonthYear'])
            }
        }
        dataDates.value = [...dataAvailableBudgetDates.value];
        const dataAvailableBudgetDatesDropdown = document.getElementById("showDataAvailableBudgetDates");
        if (!dataAvailableBudgetDatesDropdown) return;
        dataAvailableBudgetDatesDropdown.style.display = "block";
    }

    /** functions loaded when the page loads */
    onMounted(async () => {
        fetchAvailableBudgetNamesAndDates();
    })
</script>

<template>
    <Head title="Edit Budget" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <Form
            method="post"
            v-on:submit.prevent="createReport"
            v-slot="{ errors, processing, }"
            class="flex flex-col gap-6"
        >
            <div>
                <VueSelect
                    uid="dataAvailableBudgetNames"
                    v-model="selectedOptionDataAvailableBudgetNames"
                    :options="dataNames.map(o => ({ label: o, value: o }))"
                    placeholder="Select a budget name"
                    @option-selected="(option) => setDatesAvailable(option.value)"
                    @option-deselected="() => disableButton = true"
                    class="custom-select"
                />
                <InputError :message="errors.dataAvailableBudgetNames" />
            </div>
            <div id="showDataAvailableBudgetDates" name="showDataAvailableBudgetDates" style="display: none;">
                <VueSelect
                    uid="dataAvailableBudgetDates"
                    :options="dataDates.map(o => ({ label: o, value: o }))"
                    placeholder="Select a budget date"
                    class="custom-select"
                    :is-multi="true"
                    v-model="selectedOptionDataAvailableBudgetDates"
                    @option-selected="() => disableButton = false"
                    @option-deselected="() => disableButton = true"
                />
                <InputError :message="errors.dataAvailableBudgetDates" />
            </div>
            <Button
                type="submit"
                class="mt-2 w-full"
                tabindex="7"
                :disabled="disableButton"
                data-test="update-button"
            >
                <LoaderCircle
                    v-if="processing"
                    class="h-4 w-4 animate-spin"
                />
                Create Export
            </Button>
        </Form>
    </AppLayout>
</template>
