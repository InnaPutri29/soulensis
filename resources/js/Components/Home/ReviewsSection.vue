<script setup>
import { ref } from 'vue';
import ReviewCard from '@/Components/Review/ReviewCard.vue';
import { useReveal } from '@/composables/useReveal';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    reviews: { type: Array, default: () => [] },
});

const { t } = useTranslation();
const root = ref(null);
useReveal(root);
</script>

<template>
    <section v-if="reviews.length" id="reviews" ref="root" class="scroll-mt-24 mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-32">
        <h2 class="reveal max-w-2xl text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl">{{ t('reviews.title') }}</h2>

        <div class="mt-14 columns-1 gap-5 md:columns-2">
            <ReviewCard
                v-for="(review, index) in reviews"
                :key="review.id"
                :review="review"
                :dark="index % 3 === 0"
                show-product
                class="reveal mb-5"
                :style="{ transitionDelay: `${(index % 2) * 90}ms` }"
            />
        </div>
    </section>
</template>
