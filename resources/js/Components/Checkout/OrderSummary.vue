<script setup>
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    cart: { type: Object, required: true },
    shippingCost: { type: Number, default: 0 },
});

const { t } = useTranslation();
</script>

<template>
    <!-- Display only: the server recalculates every amount at checkout (PRD §6). -->
    <section class="rounded-[22px] bg-sky p-5 sm:p-6">
        <h2 class="font-semibold">{{ t('checkout.summary_title') }}</h2>
        <ul class="mt-4 space-y-3 text-sm">
            <li v-for="item in cart.items" :key="item.id" class="flex justify-between gap-3">
                <span>
                    {{ item.product_name }} × {{ item.quantity }}
                    <span class="block text-xs text-neutral-500">{{ t('cart.left') }} {{ item.left_diopter_label }} · {{ t('cart.right') }} {{ item.right_diopter_label }}</span>
                </span>
                <span>{{ formatRupiah(item.line_total) }}</span>
            </li>
        </ul>
        <dl class="mt-4 space-y-1 border-t border-neutral-300/70 pt-4 text-sm">
            <div class="flex justify-between"><dt>{{ t('cart.subtotal') }}</dt><dd>{{ formatRupiah(cart.subtotal) }}</dd></div>
            <div v-if="cart.discount_amount" class="flex justify-between text-green-700"><dt>{{ t('cart.discount') }}</dt><dd>-{{ formatRupiah(cart.discount_amount) }}</dd></div>
            <div class="flex justify-between"><dt>{{ t('checkout.shipping_cost') }}</dt><dd>{{ formatRupiah(shippingCost) }}</dd></div>
            <div class="flex justify-between text-base font-bold"><dt>{{ t('checkout.grand_total') }}</dt><dd>{{ formatRupiah(cart.total_after_discount + shippingCost) }}</dd></div>
        </dl>
    </section>
</template>
