<script setup lang="ts">
    import { ref, inject, onMounted} from 'vue';
    import AppLayout from '@/layouts/AppLayout.vue';
    import type { DataTableColumnIncoming } from '@/components/DataTable/columnsIncoming'
    import { columnsIncoming } from '@/components/DataTable/columnsIncoming'
    import type { DataTableColumnOutgoing } from '@/components/DataTable/columnsOutgoing'
    import { columnsOutgoing } from '@/components/DataTable/columnsOutgoing'
    import axios from "axios";
    import { exportBudget } from '@/routes';
    import { type BreadcrumbItem } from '@/types';
    import { Form, Head } from '@inertiajs/vue3';
    import { LoaderCircle } from 'lucide-vue-next';
    import { Button } from '@/components/ui/button';
    import EditBudgetIncomingTable from '@/pages/EditBudgetIncomingTable.vue';
    import EditBudgetOutgoingTable from '@/pages/EditBudgetOutgoingTable.vue';
    import type { VueCookies } from 'vue-cookies-ts';

    /** Global Const */
    const loading = ref(false)
    const error = ref<string | null>(null)
    const processing = computed(() => loading.value)
    const selectedOptionDataAvailableBudgetDates = ref("");
    const selectedOptionDataAvailableBudgetNames = ref("");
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
        v-on:submit.prevent="saveEditData"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
        >
            <div>
                <VueSelect
                    uid="dataAvailableBudgetNames"
                    v-model="selectedOptionDataAvailableBudgetNames"
                    :options="dataNames.map(o => ({ label: o, value: o }))"
                    placeholder="Select a budget name"
                    @option-selected="(option) => setDatesAvailable(option.value)"
                    @option-deselected="hideShowDataAvailableBudgetDates"
                    class="custom-select"
                />
            </div>
            <div id="showDataAvailableBudgetDates" name="showDataAvailableBudgetDates" style="display: none;">
                <VueSelect
                    uid="dataAvailableBudgetDates"
                    v-model="selectedOptionDataAvailableBudgetDates"
                    :options="dataDates.map(o => ({ label: o, value: o }))"
                    placeholder="Select a budget date"
                    @option-selected="(option) => getNewData(option.value)"
                    @option-deselected="hideDataAvailableBudgetData"
                    class="custom-select"
                />
            </div>
            <Button
                type="submit"
                class="mt-2 w-full"
                tabindex="7"
                :disabled="processing"
                data-test="update-button"
            >
                <LoaderCircle
                    v-if="processing"
                    class="h-4 w-4 animate-spin"
                />
                Update
            </Button>
        </Form>
    </AppLayout>
</template>
