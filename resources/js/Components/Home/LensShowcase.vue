<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    products: { type: Array, required: true },
});

const { t } = useTranslation();
</script>

<template>
    <section id="catalog" class="border-y border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">{{ t('catalog.eyebrow') }}</p>
            <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">{{ t('catalog.title') }}</h2>
            <p class="mt-3 max-w-xl text-neutral-600">{{ t('catalog.subtitle') }}</p>

            <div class="mt-10 grid gap-4 md:grid-cols-3">
                <Link
                    v-for="product in products"
                    :key="product.slug"
                    :href="route('products.show', product.slug)"
                    class="group border border-neutral-200 bg-neutral-50 transition-colors hover:border-neutral-950"
                >
                    <div class="relative aspect-[4/3] overflow-hidden bg-neutral-100">
                        <div class="absolute inset-0 grid place-items-center transition-transform duration-500 group-hover:scale-[1.04]">
                            <div v-if="product.lens_type === 'classic_oval'" class="h-32 w-52 rounded-[50%] border-[10px] border-neutral-900"></div>
                            <div v-else-if="product.lens_type === 'extended_size'" class="h-40 w-56 rounded-[28%_28%_38%_38%] border-[10px] border-neutral-900"></div>
                            <div v-else class="h-24 w-56 rounded-b-[100%] border-x-[10px] border-b-[10px] border-neutral-900"></div>
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="text-lg font-bold">{{ product.name }}</h3>
                        <p class="mt-1 text-sm text-neutral-600">{{ product.tagline }}</p>
                        <div class="mt-5 flex items-center justify-between border-t border-neutral-200 pt-4">
                            <span class="text-sm">
                                {{ t('catalog.from') }} <strong>{{ formatRupiah(product.base_price) }}</strong> {{ t('catalog.per_pair') }}
                            </span>
                            <ArrowRight class="h-4 w-4" />
                        </div>
                    </div>
                </Link>
            </div>
        </div>
    </section>
</template>
