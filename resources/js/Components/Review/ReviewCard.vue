<script setup>
import { BadgeCheck } from '@lucide/vue';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    review: { type: Object, required: true },
    dark: { type: Boolean, default: false },
    showProduct: { type: Boolean, default: false },
});

const { t } = useTranslation();
</script>

<template>
    <figure class="break-inside-avoid rounded-[22px] p-7 sm:p-9" :class="dark ? 'bg-ink text-white' : 'glass'">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm tracking-[0.2em]" :aria-label="`${review.rating}/5`">
                <span class="text-amber-400">{{ '★'.repeat(review.rating) }}</span><span class="text-neutral-300">{{ '★'.repeat(5 - review.rating) }}</span>
            </p>
            <span v-if="showProduct && review.product_name" class="text-xs opacity-60">{{ review.product_name }}</span>
        </div>
        <blockquote class="mt-5 text-lg leading-[1.5] tracking-[-0.01em] sm:text-xl">{{ review.comment }}</blockquote>
        <figcaption class="mt-6 flex items-center gap-3 text-sm">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-xs font-semibold" :class="dark ? 'bg-white text-ink' : 'bg-ink text-white'">
                {{ review.reviewer_name.charAt(0) }}
            </span>
            <span>
                <span class="flex items-center gap-1.5 font-semibold">
                    {{ review.reviewer_name }}
                    <BadgeCheck v-if="review.is_verified" class="h-4 w-4" :aria-label="t('review.verified')" />
                </span>
                <span class="opacity-60">{{ t(`review.eyewear.${review.eyewear_type}`) }}</span>
            </span>
        </figcaption>
    </figure>
</template>
