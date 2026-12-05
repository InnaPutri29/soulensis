<script setup>
import { ref } from 'vue';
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
    <section id="reviews" ref="root" class="scroll-mt-24 mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-32">
        <h2 class="reveal max-w-2xl text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl">{{ t('reviews.title') }}</h2>

        <div class="mt-14 columns-1 gap-5 md:columns-2">
            <figure
                v-for="(review, index) in reviews"
                :key="review.reviewer_name"
                class="reveal mb-5 break-inside-avoid rounded-[22px] p-7 sm:p-9"
                :class="index % 3 === 0 ? 'bg-ink text-white' : 'bg-sky'"
                :style="{ transitionDelay: `${(index % 2) * 90}ms` }"
            >
                <p class="text-sm tracking-[0.2em]" :aria-label="`${review.rating}/5`">{{ '★'.repeat(review.rating) }}</p>
                <blockquote class="mt-5 text-xl leading-[1.45] tracking-[-0.01em]">{{ review.comment }}</blockquote>
                <figcaption class="mt-6 flex items-center gap-3 text-sm">
                    <span class="grid h-9 w-9 place-items-center rounded-full text-xs font-semibold" :class="index % 3 === 0 ? 'bg-white text-ink' : 'bg-ink text-white'">{{ review.reviewer_name.charAt(0) }}</span>
                    <span>
                        <span class="block font-semibold">{{ review.reviewer_name }}</span>
                        <span class="capitalize opacity-60">{{ review.eyewear_type }}</span>
                    </span>
                </figcaption>
            </figure>
        </div>
    </section>
</template>
