<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import ProductImage from '@/Components/ProductImage.vue';
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    products: { type: Array, default: () => [] },
});

const { t } = useTranslation();

const filters = [
    { key: 'all', label: 'products.filter_all' },
    { key: 'myopia', label: 'products.filter_minus' },
    { key: 'reading', label: 'products.filter_plus' },
];
const active = ref('all');

const visible = computed(() =>
    active.value === 'all' ? props.products : props.products.filter((product) => product.correction_type === active.value),
);
</script>

<template>
    <Head :title="t('products.title')" />
    <StorefrontLayout>
        <section class="mx-auto max-w-7xl px-5 pb-24 pt-10 lg:px-8 lg:pt-14">
            <div class="flex flex-col justify-between gap-6 border-b border-neutral-200 pb-8 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-4xl font-semibold tracking-[-0.03em] sm:text-6xl">{{ t('products.title') }}</h1>
                    <p class="mt-3 max-w-md text-neutral-600">{{ t('catalog.subtitle') }}</p>
                </div>
                <div class="flex flex-wrap gap-2" role="tablist">
                    <button
                        v-for="filter in filters"
                        :key="filter.key"
                        type="button"
                        role="tab"
                        :aria-selected="active === filter.key"
                        class="rounded-full px-4 py-2 text-sm font-medium transition-colors"
                        :class="active === filter.key ? 'bg-ink text-white' : 'bg-sky hover:bg-neutral-200'"
                        @click="active = filter.key"
                    >
                        {{ t(filter.label) }}
                    </button>
                </div>
            </div>

            <p class="mt-6 text-sm text-neutral-500">{{ t('products.count', { count: visible.length }) }}</p>

            <TransitionGroup
                tag="div"
                class="mt-6 grid gap-x-5 gap-y-12 sm:grid-cols-2 lg:grid-cols-3"
                enter-active-class="transition duration-300 ease-out"
                enter-from-class="opacity-0 translate-y-3"
                leave-active-class="hidden"
            >
                <Link v-for="product in visible" :key="product.slug" :href="route('products.show', product.slug)" class="group block">
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[22px] bg-sky">
                        <div class="h-full w-full transition-transform duration-700 ease-out group-hover:scale-[1.03]">
                            <ProductImage :src="product.image" :alt="product.short_name" :lens-type="product.lens_type" />
                        </div>
                        <span v-if="!product.in_stock" class="absolute left-4 top-4 rounded-full bg-ink px-3 py-1 text-xs font-medium text-white">{{ t('product.out_of_stock') }}</span>
                    </div>
                    <div class="mt-5 flex items-baseline justify-between gap-4">
                        <h2 class="text-xl font-semibold tracking-[-0.01em]">{{ product.short_name }}</h2>
                        <span class="shrink-0 text-sm">{{ formatRupiah(product.base_price) }}</span>
                    </div>
                    <p class="mt-1 text-sm text-neutral-500">
                        {{ product.correction_type === 'reading' ? 'Plus' : 'Minus' }} ·
                        {{ t('products.diopter_range', { from: product.diopter_min, to: product.diopter_max }) }}
                    </p>
                    <p class="mt-1.5 text-sm leading-6 text-neutral-500">{{ product.tagline }}</p>
                </Link>
            </TransitionGroup>

            <p v-if="!visible.length" class="mt-10 text-neutral-500">{{ t('products.empty') }}</p>
        </section>
    </StorefrontLayout>
</template>
