<script setup>
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    total: { type: Number, required: true },
    disabled: { type: Boolean, default: false },
    processing: { type: Boolean, default: false },
});

defineEmits(['add-to-cart', 'buy-now']);

const { t } = useTranslation();
</script>

<template>
    <!-- Mobile-first sticky CTA bar (Shopee style); inline on desktop. -->
    <div class="fixed inset-x-0 bottom-0 z-30 flex items-center gap-3 border-t border-neutral-200 bg-white p-3 md:static md:border-0 md:p-0">
        <div class="flex-1 md:hidden">
            <p class="text-xs text-neutral-500">{{ t('cart.total') }}</p>
            <p class="font-bold">{{ formatRupiah(total) }}</p>
        </div>
        <button type="button" class="h-12 flex-1 border border-neutral-950 px-4 text-sm font-bold disabled:opacity-40" :disabled="disabled || processing" @click="$emit('add-to-cart')">
            {{ t('product.add_to_cart') }}
        </button>
        <button type="button" class="h-12 flex-1 bg-neutral-950 px-4 text-sm font-bold text-white disabled:opacity-40" :disabled="disabled || processing" @click="$emit('buy-now')">
            {{ t('product.buy_now') }}
        </button>
    </div>
</template>
