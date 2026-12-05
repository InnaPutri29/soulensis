<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { computed, ref } from 'vue';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import ProductGallery from '@/Components/Product/ProductGallery.vue';
import DiopterSelector from '@/Components/Product/DiopterSelector.vue';
import OpticalWarning from '@/Components/Product/OpticalWarning.vue';
import StickyBuyBar from '@/Components/Product/StickyBuyBar.vue';
import ReviewCard from '@/Components/Review/ReviewCard.vue';
import { useCart } from '@/composables/useCart';
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    product: { type: Object, required: true },
    reviews: { type: Array, default: () => [] },
    reviewSummary: { type: Object, default: () => ({ count: 0, average: 0 }) },
});

const { t } = useTranslation();
const { addItem, open } = useCart();

const leftId = ref(null);
const rightId = ref(null);
const samePower = ref(false);
const processing = ref(false);

const variantById = (id) => props.product.variants.find((variant) => variant.id === id);

// Display price only; the server recalculates on add-to-cart and checkout.
const total = computed(() => {
    const adjustment = (variantById(leftId.value)?.price_adjustment ?? 0) + (variantById(rightId.value)?.price_adjustment ?? 0);
    return props.product.base_price + adjustment;
});

const ready = computed(() => leftId.value !== null && rightId.value !== null);

const submit = (thenCheckout) => {
    processing.value = true;
    addItem(
        { product_id: props.product.id, left_variant_id: leftId.value, right_variant_id: rightId.value, quantity: 1 },
        {
            onSuccess: () => (thenCheckout ? router.visit(route('checkout.index')) : open()),
            onFinish: () => (processing.value = false),
        },
    );
};
</script>

<template>
    <Head :title="product.short_name" />
    <StorefrontLayout>
        <div class="mx-auto max-w-7xl px-5 pb-28 pt-6 md:pb-16 lg:px-8 lg:pt-10">
            <Link :href="route('products.index')" class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-neutral-500 hover:text-ink">
                <ArrowLeft class="h-4 w-4" /> {{ t('products.title') }}
            </Link>

            <div class="grid gap-8 md:grid-cols-2 md:gap-12">
                <ProductGallery :images="product.images" :alt="product.name" />

                <div class="space-y-6">
                    <div>
                        <h1 class="text-3xl font-semibold tracking-[-0.03em] sm:text-4xl">{{ product.short_name }}</h1>
                        <a v-if="reviewSummary.count" href="#product-reviews" class="mt-2 inline-flex items-center gap-2 text-sm hover:underline">
                            <span class="tracking-[0.15em] text-amber-400">{{ '★'.repeat(Math.round(reviewSummary.average)) }}<span class="text-neutral-300">{{ '★'.repeat(5 - Math.round(reviewSummary.average)) }}</span></span>
                            <span class="font-semibold">{{ reviewSummary.average }}</span>
                            <span class="text-neutral-500">· {{ t('product.reviews_count', { count: reviewSummary.count }) }}</span>
                        </a>
                        <p class="mt-2 text-neutral-600">{{ product.tagline }}</p>
                        <p class="mt-4 text-2xl font-semibold">{{ formatRupiah(total) }} <span class="text-sm font-normal text-neutral-500">{{ t('catalog.per_pair') }}</span></p>
                    </div>

                    <OpticalWarning />

                    <div>
                        <h2 class="mb-3 font-semibold">{{ t('product.select_diopter') }}</h2>
                        <DiopterSelector v-model:left="leftId" v-model:right="rightId" v-model:same="samePower" :variants="product.variants" />
                    </div>

                    <StickyBuyBar :total="total" :disabled="!ready" :processing="processing" @add-to-cart="submit(false)" @buy-now="submit(true)" />

                    <div class="space-y-4 border-t border-neutral-200 pt-6 text-sm leading-6 text-neutral-700">
                        <p>{{ product.description }}</p>
                        <div>
                            <h2 class="font-semibold text-ink">{{ t('product.placement_title') }}</h2>
                            <p class="mt-1">{{ product.placement_guide }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <section id="product-reviews" class="scroll-mt-24 mt-16 border-t border-neutral-200 pt-12 lg:mt-24">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 class="text-2xl font-semibold tracking-[-0.03em] sm:text-3xl">{{ t('product.reviews_title') }}</h2>
                    <p v-if="reviewSummary.count" class="text-sm text-neutral-500">
                        <span class="text-lg font-semibold text-ink">{{ reviewSummary.average }}</span> / 5 · {{ t('product.reviews_count', { count: reviewSummary.count }) }}
                    </p>
                </div>
                <div v-if="reviews.length" class="mt-8 columns-1 gap-5 md:columns-2 lg:columns-3">
                    <ReviewCard v-for="review in reviews" :key="review.id" :review="review" class="mb-5" />
                </div>
                <p v-else class="mt-6 text-neutral-500">{{ t('product.no_reviews') }}</p>
            </section>
        </div>
    </StorefrontLayout>
</template>
