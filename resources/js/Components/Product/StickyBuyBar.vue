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
    <div class="fixed inset-x-0 bottom-0 z-30 flex items-center gap-2 glass-strong rounded-t-[24px] px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] md:static md:rounded-none md:!shadow-none md:!backdrop-blur-none md:!border-0 md:border-0 md:bg-transparent md:p-0">
        <div class="mr-1 shrink-0 md:hidden">
            <p class="text-xs text-neutral-500">{{ t('cart.total') }}</p>
            <p class="font-bold">{{ formatRupiah(total) }}</p>
        </div>
        <button type="button" class="h-12 flex-1 rounded-full border border-ink px-3 text-sm font-semibold leading-tight transition-colors hover:bg-sky disabled:opacity-40" :disabled="disabled || processing" @click="$emit('add-to-cart')">
            {{ t('product.add_to_cart') }}
        </button>
        <button type="button" class="h-12 flex-1 rounded-full bg-ink px-3 text-sm font-semibold leading-tight text-white transition-colors hover:bg-neutral-800 disabled:opacity-40" :disabled="disabled || processing" @click="$emit('buy-now')">
            {{ t('product.buy_now') }}
        </button>
    </div>
</template>
