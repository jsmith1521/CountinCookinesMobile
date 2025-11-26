<script setup lang="ts">
  import { ref, inject } from 'vue';
  import AppLayout from '@/layouts/AppLayout.vue';
  import type { DataTableColumnIncoming } from '@/components/DataTable/columnsIncoming'
  import { columnsIncoming } from '@/components/DataTable/columnsIncoming'
  import type { DataTableColumnOutgoing } from '@/components/DataTable/columnsOutgoing'
  import { columnsOutgoing } from '@/components/DataTable/columnsOutgoing'
  import axios from "axios";
  import { editBudget } from '@/routes';
  import { type BreadcrumbItem } from '@/types';
  import { Form } from '@inertiajs/vue3';
  import { LoaderCircle } from 'lucide-vue-next';
  import { Button } from '@/components/ui/button';
  import EditBudgetIncomingTable from '@/pages/EditBudgetIncomingTable.vue';
  import EditBudgetOutgoingTable from '@/pages/EditBudgetOutgoingTable.vue';

  /** Global Const */
  const currentYear = new Date(new Date().setFullYear(new Date().getFullYear())).getFullYear();
  const fiveYearsFromCurrentYear = new Date(new Date().setFullYear(new Date().getFullYear() + 5)).getFullYear();
  const $cookies = inject<VueCookies>('$cookies'); 
  const editData = $cookies.get('editData');
  const budgetDate = $cookies.get('budgetDate').budgetDate;
  const budgetName = $cookies.get('budgetName').budgetName;
  const typeOfIncomingObject = {'Job': 'job', 'Child Support': 'childsupport', 'Alimony': 'alimony', 'Business': 'business'}
  const typeOfOutgoingObject = {'Rent': 'rent', 'Utilities': 'utilities', 'Groceries': 'groceries', 'Transportation': 'transportation'}
  const frequencyofObject = {'Weekly': 'Weekly', 'Bi-Weekly': 'biweekly', 'Monthly': 'monthly', 'Yearly': 'yearly'}
  const DueDate = ref();
  const DatePaid = ref();
  const breadcrumbs: BreadcrumbItem[] = [
      {
          title: 'Edit Budget',
          href: editBudget().url,
      },
  ]
  let action = 'Outgoing';
  if (Object.keys(Object.assign({}, ...editData))[2].includes('Income')) {
    action = 'Incoming';
  } 

  function saveEditData(post: any){
      if (action === 'Incoming'){
          saveEditIncomingInfo(post);
      } else {
          saveEditOutgoingInfo(post);
      }
  }

  function setData(post: any){
    const data = [];
    const row = post.target;
    data.push({
        key: 'budgetMonthYear',
        value: budgetDate,
    });
    data.push({
        key: 'NameofBudget',
        value: budgetName,
    });
    for (let x = 0; x < row.length; x++){
        if (row[x].nodeName == "INPUT" || row[x].nodeName == "SELECT" ){
            data.push({
                key: row[x].name,
                value: row[x].value,
            });
        }
    }
    return data;
  }
  async function saveEditIncomingInfo(post: any){
        const data = setData(post);
        axios.post('saveEditIncomeInfo', data)
        .then((response: { data: any; }) => {
            if(response.data.status == 200){
                window.location.href = "/dashboard";
            }
        });
  }

  async function saveEditOutgoingInfo(post: any){
    const data = setData(post);
    axios.post('saveEditOutgoingInfo', data)
    .then((response: { data: any; }) => {
        if(response.data.status == 200){
            window.location.href = "/dashboard";
        }
    });
  }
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
      <EditBudgetIncomingTable v-if="action === 'Incoming'"
          :budgetDate="budgetDate"
          :budgetName="budgetName"
          :editData="editData"
          :typeOfObject="typeOfIncomingObject"
          :frequencyofObject="frequencyofObject"
          :processing="processing"
          :errors="errors"
          :currentYear="currentYear"
          :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear"
      />
      <EditBudgetOutgoingTable v-if="action === 'Outgoing'"
          :budgetDate="budgetDate"
          :budgetName="budgetName"
          :editData="editData"
          :DueDate="DueDate"
          :DatePaid="DatePaid"
          :typeOfObject="typeOfOutgoingObject"
          :frequencyofObject="frequencyofObject"
          :processing="processing"
          :errors="errors"
          :currentYear="currentYear"
          :fiveYearsFromCurrentYear="fiveYearsFromCurrentYear"
      />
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
