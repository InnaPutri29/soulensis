<script setup>
import { Star } from '@lucide/vue';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    reviews: { type: Array, default: () => [] },
});

const { t } = useTranslation();
</script>

<template>
    <section id="reviews" class="border-y border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">{{ t('reviews.eyebrow') }}</p>
            <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">{{ t('reviews.title') }}</h2>

            <div class="mt-10 grid gap-4 md:grid-cols-2">
                <blockquote v-for="review in reviews" :key="review.reviewer_name" class="border border-neutral-200 p-6">
                    <div class="flex gap-0.5" :aria-label="`${review.rating}/5`">
                        <Star v-for="n in review.rating" :key="n" class="h-4 w-4 fill-neutral-950" />
                    </div>
                    <p class="mt-4 leading-7">“{{ review.comment }}”</p>
                    <footer class="mt-4 text-sm font-bold">{{ review.reviewer_name }}</footer>
                </blockquote>
            </div>
        </div>
    </section>
</template>
