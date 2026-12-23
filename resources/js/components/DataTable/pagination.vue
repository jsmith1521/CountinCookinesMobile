<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { LoaderCircle } from 'lucide-vue-next';

const props = defineProps<{
    table: any;
    goToPageNumber?: number;
    processing: boolean;
    handleGoToPage?: (e: any) => void;
}>();
</script>
<template>
    <div class="flex items-center justify-end space-x-2 py-4">
        <span class="flex items-center gap-1"  v-if="props.table.getPageCount() > 0">
            <div>Page</div>
            <strong>
                {{ props.table.getState().pagination.pageIndex + 1 }} of
                {{ props.table.getPageCount() }}
            </strong>
        </span>
        <Button 
            variant="outline" 
            size="sm" 
            :disabled="!props.table.getCanPreviousPage()"
            @click="props.table.previousPage()" 
            v-if="props.table.getPageCount() > 0"
        >
            <LoaderCircle 
                v-if="props.processing" c
                lass="h-4 w-4 animate-spin" 
            />
            Previous
        </Button>
        <Button
            variant="outline"
            size="sm"
            :disabled="!props.table.getCanNextPage()"
            @click="props.table.nextPage()"
            v-if="props.table.getPageCount() > 0"
        >
            <LoaderCircle
                v-if="props.processing"
                class="h-4 w-4 animate-spin"
            />
            Next
        </Button>
    </div>
</template>
