<script setup>
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    rates: { type: Array, default: () => [] },
    loading: { type: Boolean, default: false },
    error: { type: String, default: '' },
});

const selected = defineModel({ type: String, default: '' });
const { t } = useTranslation();
</script>

<template>
    <section class="rounded-[22px] bg-sky p-5 sm:p-6">
        <h2 class="font-semibold">{{ t('checkout.courier_title') }}</h2>
        <p v-if="loading" class="mt-3 text-sm text-neutral-500">{{ t('checkout.loading_rates') }}</p>
        <p v-else-if="!rates.length" class="mt-3 text-sm text-neutral-500">{{ t('checkout.courier_hint') }}</p>

        <div v-else class="mt-3 space-y-2">
            <label
                v-for="rate in rates"
                :key="rate.service"
                class="flex cursor-pointer items-center justify-between rounded-xl border bg-white p-4 text-sm transition-colors"
                :class="selected === rate.service ? 'border-ink' : 'border-transparent'"
            >
                <span class="flex items-center gap-3">
                    <input v-model="selected" type="radio" name="courier" :value="rate.service" class="accent-neutral-950" />
                    <span>
                        <strong>{{ rate.courier_name }}</strong> {{ rate.service }}
                        <span class="block text-xs text-neutral-500">{{ rate.etd }}</span>
                    </span>
                </span>
                <strong>{{ formatRupiah(rate.cost) }}</strong>
            </label>
        </div>
        <p v-if="error" class="mt-2 text-xs text-red-600">{{ error }}</p>
    </section>
</template>
