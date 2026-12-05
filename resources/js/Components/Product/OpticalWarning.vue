<script setup>
import { TriangleAlert } from '@lucide/vue';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
</script>

<template>
    <div class="flex gap-3 border-l-2 border-amber-500 bg-amber-50 p-4 text-sm">
        <TriangleAlert class="h-5 w-5 shrink-0 text-amber-600" />
        <div>
            <p class="font-bold">{{ t('product.warning_title') }}</p>
            <p class="mt-1 text-neutral-700">{{ t('product.warning_body') }}</p>
        </div>
    </div>
</template>
