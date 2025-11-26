<script setup lang="ts">
    import { Button } from '@/components/ui/button'
    import { LoaderCircle } from 'lucide-vue-next';

    const props = defineProps<{
        table: any,
        goToPageNumber?: number,
        processing: boolean,
        handleGoToPage?: (e: any) => void,
    }>();
</script>
<template>  
    <div class="flex items-center justify-end py-4 space-x-2">
        <Button
            variant="outline"
            size="sm"
            @click="() => props.table.setPageIndex(0)"
            :disabled="!props.table.getCanPreviousPage()"
        >
            <LoaderCircle
                v-if="props.processing"
                class="h-4 w-4 animate-spin"
            />
            First
        </Button>
        <Button
            variant="outline"
            size="sm"
            :disabled="!props.table.getCanPreviousPage()"
            @click="props.table.previousPage()"
        >
            <LoaderCircle
                v-if="props.processing"
                class="h-4 w-4 animate-spin"
            />
            Previous
        </Button>
        <span class="flex items-center gap-1">
            <div>Page</div>
            <strong>
                {{ props.table.getState().pagination.pageIndex + 1 }} of
                {{ props.table.getPageCount() }}
            </strong>
        </span>
        <span class="flex items-center gap-1">
            | Go to page:
            <input
                type="number"
                :value="goToPageNumber"
                @change="handleGoToPage"
                class="border p-1 rounded w-16"
            />
        </span> 
        <Button
            variant="outline"
            size="sm"
            :disabled="!props.table.getCanNextPage()"
            @click="props.table.nextPage()"
        >
            <LoaderCircle
                v-if="props.processing"
                class="h-4 w-4 animate-spin"
            />
            Next
        </Button>
        <Button
            variant="outline"
            size="sm"
            @click="() => props.table.setPageIndex(props.table.getPageCount() - 1)"
            :disabled="!props.table.getCanNextPage()"
        >
            <LoaderCircle
                v-if="props.processing"
                class="h-4 w-4 animate-spin"
            />
            Last
        </Button>
    </div>
</template>