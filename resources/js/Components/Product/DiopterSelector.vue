<script setup>
import { watch } from 'vue';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    variants: { type: Array, required: true },
});

// v-models: left (OS) & right (OD) variant ids, and the "same power" toggle.
const left = defineModel('left', { type: Number, default: null });
const right = defineModel('right', { type: Number, default: null });
const same = defineModel('same', { type: Boolean, default: false });

const { t } = useTranslation();

// PRD rule: a variant is unavailable when stock < 1, or < 2 when both eyes use it.
const isDisabled = (variant) => variant.stock < (same.value ? 2 : 1);

watch([same, left], () => {
    if (same.value) right.value = left.value;
});

const eyes = [
    { key: 'left', label: 'product.left_eye', model: left },
    { key: 'right', label: 'product.right_eye', model: right },
];
</script>

<template>
    <div class="space-y-5">
        <label class="flex cursor-pointer items-center gap-3 rounded-2xl bg-sky px-4 py-3 text-sm font-semibold">
            <input v-model="same" type="checkbox" class="h-4 w-4 accent-neutral-950" />
            {{ t('product.same_power') }}
        </label>

        <fieldset v-for="eye in eyes" v-show="!(same && eye.key === 'right')" :key="eye.key">
            <legend class="mb-3 text-sm font-semibold">{{ t(eye.label) }}</legend>
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-6">
                <button
                    v-for="variant in props.variants"
                    :key="variant.id"
                    type="button"
                    :disabled="isDisabled(variant)"
                    class="h-11 rounded-full border text-sm font-medium tabular-nums transition-colors disabled:cursor-not-allowed disabled:border-dashed disabled:text-neutral-300"
                    :class="eye.model.value === variant.id ? 'border-ink bg-ink text-white' : 'border-neutral-200 hover:border-ink'"
                    :title="isDisabled(variant) ? t('product.out_of_stock') : ''"
                    @click="eye.model.value = variant.id"
                >
                    {{ variant.diopter_label }}
                </button>
            </div>
        </fieldset>
    </div>
</template>
