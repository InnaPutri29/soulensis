<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    order: { type: Object, required: true },
    driver: { type: String, default: 'mock' },
    snapToken: { type: String, default: null },
    midtransClientKey: { type: String, default: '' },
    midtransIsProduction: { type: Boolean, default: false },
});

const { t } = useTranslation();

const simulate = (action) =>
    router.post(route('checkout.mock-pay.process', props.order.order_number), { action }, { preserveScroll: true });

// TODO(Fase 5): load Midtrans Snap.js with midtransClientKey and call window.snap.pay(snapToken).
</script>

<template>
    <Head :title="t('payment.title')" />
    <StorefrontLayout>
        <div class="mx-auto max-w-lg px-5 py-12">
            <h1 class="text-3xl font-semibold tracking-[-0.03em]">{{ t('payment.title') }}</h1>
            <span v-if="driver === 'mock'" class="mt-3 inline-block rounded-full bg-sky px-3 py-1 text-xs font-bold">{{ t('payment.sandbox_badge') }}</span>

            <dl class="mt-6 space-y-2 rounded-[22px] bg-sky p-5 text-sm">
                <div class="flex justify-between"><dt>{{ t('payment.order_number') }}</dt><dd class="font-bold">{{ order.order_number }}</dd></div>
                <div class="flex justify-between"><dt>{{ t('payment.total_due') }}</dt><dd class="font-bold">{{ formatRupiah(order.total_amount) }}</dd></div>
            </dl>

            <p v-if="order.payment_status === 'paid'" class="mt-6 rounded-2xl bg-sky p-4 text-sm">{{ t('payment.paid_notice') }}</p>
            <p v-else-if="['expired', 'cancelled', 'failed'].includes(order.payment_status)" class="mt-6 rounded-2xl bg-red-50 p-4 text-sm text-red-800">{{ t('payment.cancelled_notice') }}</p>

            <div v-else-if="driver === 'mock'" class="mt-6 grid gap-3">
                <p class="text-sm font-bold">{{ t('payment.choose_method') }}</p>
                <button type="button" class="h-12 rounded-full bg-ink text-sm font-semibold text-white" @click="simulate('pay')">{{ t('payment.simulate_paid') }}</button>
                <button type="button" class="h-12 rounded-full border border-neutral-300 text-sm font-semibold" @click="simulate('expire')">{{ t('payment.simulate_expire') }}</button>
            </div>

            <Link :href="route('track-order', { order_number: order.order_number })" class="mt-6 block text-center text-sm font-bold underline">
                {{ t('payment.track_cta') }}
            </Link>
        </div>
    </StorefrontLayout>
</template>
