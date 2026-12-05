<script setup>
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    form: { type: Object, required: true },
    destinations: { type: Array, default: () => [] },
});

defineEmits(['city-changed']);

const { t } = useTranslation();

const fields = [
    { key: 'customer_name', label: 'checkout.name', type: 'text', autocomplete: 'name' },
    { key: 'customer_phone', label: 'checkout.phone', type: 'tel', autocomplete: 'tel' },
    { key: 'customer_email', label: 'checkout.email', type: 'email', autocomplete: 'email' },
];
</script>

<template>
    <section class="space-y-4 rounded-[22px] bg-sky p-5 sm:p-6">
        <h2 class="font-semibold">{{ t('checkout.shipping_info') }}</h2>

        <label v-for="field in fields" :key="field.key" class="block text-sm">
            <span class="text-neutral-600">{{ t(field.label) }}</span>
            <input v-model="form[field.key]" :type="field.type" :autocomplete="field.autocomplete" class="mt-1.5 h-12 w-full rounded-xl border border-neutral-200 bg-white px-4 outline-none transition focus:border-ink" required />
            <span v-if="form.errors[field.key]" class="text-xs text-red-600">{{ form.errors[field.key] }}</span>
        </label>

        <label class="block text-sm">
            <span class="text-neutral-600">{{ t('checkout.city') }}</span>
            <select v-model="form.city_code" class="mt-1.5 h-12 w-full rounded-xl border border-neutral-200 bg-white px-4 outline-none transition focus:border-ink" required @change="$emit('city-changed')">
                <option value="" disabled>{{ t('checkout.select_city') }}</option>
                <option v-for="city in destinations" :key="city.city_code" :value="city.city_code">
                    {{ city.city_name }}, {{ city.province_name }}
                </option>
            </select>
        </label>

        <label class="block text-sm">
            <span class="text-neutral-600">{{ t('checkout.postal_code') }}</span>
            <input v-model="form.postal_code" type="text" inputmode="numeric" autocomplete="postal-code" class="mt-1.5 h-12 w-full rounded-xl border border-neutral-200 bg-white px-4 outline-none transition focus:border-ink" />
        </label>

        <label class="block text-sm">
            <span class="text-neutral-600">{{ t('checkout.address') }}</span>
            <textarea v-model="form.shipping_address" rows="3" autocomplete="street-address" class="mt-1.5 w-full rounded-xl border border-neutral-200 bg-white p-4 outline-none transition focus:border-ink" required></textarea>
            <span v-if="form.errors.shipping_address" class="text-xs text-red-600">{{ form.errors.shipping_address }}</span>
        </label>

        <label class="block text-sm">
            <span class="text-neutral-600">{{ t('checkout.notes') }}</span>
            <input v-model="form.notes" type="text" class="mt-1.5 h-12 w-full rounded-xl border border-neutral-200 bg-white px-4 outline-none transition focus:border-ink" />
        </label>
    </section>
</template>
