<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { ref } from 'vue';
import ProductImage from '@/Components/ProductImage.vue';
import { formatRupiah } from '@/composables/useCurrency';
import { useReveal } from '@/composables/useReveal';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    products: { type: Array, required: true },
});

const { t } = useTranslation();
const root = ref(null);
useReveal(root);
</script>

<template>
    <section id="catalog" ref="root" class="scroll-mt-24 bg-sky">
        <div class="mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-32">
            <div class="reveal flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <h2 class="max-w-xl text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl">{{ t('catalog.title') }}</h2>
                <div class="max-w-sm">
                    <p class="text-neutral-600">{{ t('catalog.subtitle') }}</p>
                    <Link :href="route('products.index')" class="mt-4 inline-block text-sm font-semibold underline underline-offset-[6px]">{{ t('nav.all_lenses') }}</Link>
                </div>
            </div>

            <div class="mt-14 grid gap-x-5 gap-y-12 md:grid-cols-3">
                <Link
                    v-for="(product, index) in products"
                    :key="product.slug"
                    :href="route('products.show', product.slug)"
                    class="reveal group block"
                    :style="{ transitionDelay: `${index * 90}ms` }"
                >
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[22px] bg-white">
                        <div class="h-full w-full transition-transform duration-700 ease-out group-hover:scale-[1.04]">
                            <ProductImage :src="product.image" :alt="product.short_name" :lens-type="product.lens_type" />
                        </div>
                        <span class="absolute left-4 top-4 rounded-full bg-white/85 px-3 py-1 text-xs font-medium backdrop-blur">
                            {{ product.correction_type === 'reading' ? 'Plus · SPH' : 'Minus · SPH' }}
                        </span>
                        <span class="absolute bottom-4 right-4 grid h-11 w-11 translate-y-2 place-items-center rounded-full bg-ink text-white opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                            <ArrowUpRight class="h-5 w-5" />
                        </span>
                    </div>
                    <div class="mt-5 flex items-baseline justify-between gap-4">
                        <h3 class="text-xl font-semibold tracking-[-0.01em]">{{ product.short_name }}</h3>
                        <span class="shrink-0 text-sm">{{ formatRupiah(product.base_price) }}</span>
                    </div>
                    <p class="mt-1.5 text-sm leading-6 text-neutral-500">{{ product.tagline }}</p>
                </Link>
            </div>
        </div>
    </section>
</template>
