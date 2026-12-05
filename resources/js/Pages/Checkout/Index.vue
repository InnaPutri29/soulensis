<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { computed, ref, watch } from 'vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import ShippingForm from '@/Components/Checkout/ShippingForm.vue';
import CourierPicker from '@/Components/Checkout/CourierPicker.vue';
import OrderSummary from '@/Components/Checkout/OrderSummary.vue';
import { useCart } from '@/composables/useCart';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    destinations: { type: Array, default: () => [] },
    paymentDriver: { type: String, default: 'mock' },
    midtransClientKey: { type: String, default: '' },
});

const { t } = useTranslation();
const { cart } = useCart();

const form = useForm({
    customer_name: '',
    customer_phone: '',
    customer_email: '',
    shipping_address: '',
    city_code: '',
    postal_code: '',
    courier_service: '',
    notes: '',
});

const rates = ref([]);
const loadingRates = ref(false);

const loadRates = async () => {
    form.courier_service = '';
    rates.value = [];
    if (!form.city_code) return;

    loadingRates.value = true;
    try {
        const { data } = await axios.post(route('checkout.shipping-rates'), {
            city_code: form.city_code,
            postal_code: form.postal_code || null,
        });
        rates.value = data.rates;
    } finally {
        loadingRates.value = false;
    }
};

watch(() => form.city_code, loadRates);

const shippingCost = computed(() => rates.value.find((rate) => rate.service === form.courier_service)?.cost ?? 0);

const submit = () => form.post(route('checkout.store'));
</script>

<template>
    <Head :title="t('checkout.title')" />
    <StorefrontLayout>
        <form class="mx-auto max-w-5xl px-5 pb-28 pt-6 lg:px-8 lg:pb-16 lg:pt-10" @submit.prevent="submit">
            <h1 class="text-3xl font-semibold tracking-[-0.03em] sm:text-4xl">{{ t('checkout.title') }}</h1>
            <p class="mt-2 text-neutral-600">{{ t('checkout.subtitle') }}</p>

            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_380px]">
                <div class="space-y-6">
                    <ShippingForm :form="form" :destinations="destinations" />
                    <CourierPicker v-model="form.courier_service" :rates="rates" :loading="loadingRates" :error="form.errors.courier_service" />
                </div>

                <div class="space-y-4">
                    <OrderSummary v-if="cart" :cart="cart" :shipping-cost="shippingCost" />
                    <p v-if="form.errors.cart" class="text-sm text-red-600">{{ form.errors.cart }}</p>
                    <button
                        type="submit"
                        class="fixed inset-x-4 bottom-[max(1rem,env(safe-area-inset-bottom))] z-30 h-14 rounded-full bg-ink text-sm font-semibold text-white shadow-lg transition-colors hover:bg-neutral-800 disabled:bg-neutral-400 lg:static lg:h-12 lg:w-full lg:shadow-none"
                        :disabled="form.processing || !cart?.items?.length || !form.courier_service"
                    >
                        {{ form.processing ? t('checkout.processing') : t('checkout.pay_now') }}
                    </button>
                </div>
            </div>
        </form>
    </StorefrontLayout>
</template>
