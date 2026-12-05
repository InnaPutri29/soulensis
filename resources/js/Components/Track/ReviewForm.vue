<script setup>
import { useForm } from '@inertiajs/vue3';
import { Check, Star } from '@lucide/vue';
import { ref } from 'vue';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    items: { type: Array, required: true },
    orderNumber: { type: String, required: true },
    contact: { type: String, required: true },
});

const { t } = useTranslation();
const eyewearTypes = ['glasses', 'utility', 'sunglasses', 'goggles'];

// One open form at a time.
const openFor = ref(null);
const hoverRating = ref(0);

const form = useForm({
    order_number: props.orderNumber,
    contact: props.contact,
    product_id: null,
    rating: 5,
    eyewear_type: 'glasses',
    reviewer_name: '',
    comment: '',
});

function start(productId) {
    form.reset('rating', 'eyewear_type', 'reviewer_name', 'comment');
    form.clearErrors();
    form.product_id = productId;
    openFor.value = productId;
}

function submit() {
    form.post(route('reviews.store'), {
        preserveScroll: true,
        onSuccess: () => (openFor.value = null),
    });
}
</script>

<template>
    <section class="glass mt-6 rounded-[22px] p-5 sm:p-6">
        <h2 class="text-lg font-semibold">{{ t('review.section_title') }}</h2>
        <p class="mt-1 text-sm text-neutral-600">{{ t('review.section_subtitle') }}</p>

        <ul class="mt-5 space-y-3">
            <li v-for="item in items" :key="item.product_id" class="rounded-2xl bg-white/70 p-4 ring-1 ring-black/5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-medium">{{ item.product_name }}</span>
                    <span v-if="item.reviewed" class="inline-flex items-center gap-1.5 text-sm text-neutral-500">
                        <Check class="h-4 w-4" /> {{ t('review.reviewed') }}
                    </span>
                    <button
                        v-else-if="openFor !== item.product_id"
                        type="button"
                        class="rounded-full bg-ink px-4 py-2 text-sm font-semibold text-white transition active:scale-95"
                        @click="start(item.product_id)"
                    >
                        {{ t('review.write_cta') }}
                    </button>
                </div>

                <form v-if="openFor === item.product_id && !item.reviewed" class="mt-4 space-y-4" @submit.prevent="submit">
                    <div>
                        <p class="mb-2 text-sm font-medium">{{ t('review.rating_label') }}</p>
                        <div class="flex gap-1" @mouseleave="hoverRating = 0">
                            <button
                                v-for="n in 5"
                                :key="n"
                                type="button"
                                class="p-1 transition active:scale-90"
                                :aria-label="`${n}/5`"
                                @mouseenter="hoverRating = n"
                                @click="form.rating = n"
                            >
                                <Star class="h-7 w-7" :class="n <= (hoverRating || form.rating) ? 'fill-amber-400 text-amber-400' : 'text-neutral-300'" />
                            </button>
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-medium">{{ t('review.eyewear_label') }}</p>
                        <div class="flex flex-wrap gap-2">
                            <button
                                v-for="type in eyewearTypes"
                                :key="type"
                                type="button"
                                class="rounded-full px-3.5 py-2 text-sm transition"
                                :class="form.eyewear_type === type ? 'bg-ink text-white' : 'bg-white ring-1 ring-black/10 hover:ring-black/30'"
                                @click="form.eyewear_type = type"
                            >
                                {{ t(`review.eyewear.${type}`) }}
                            </button>
                        </div>
                    </div>

                    <label class="block">
                        <span class="mb-2 block text-sm font-medium">{{ t('review.name_label') }}</span>
                        <input v-model="form.reviewer_name" type="text" maxlength="60" class="h-11 w-full rounded-xl border border-neutral-200 bg-white px-4 outline-none focus:border-ink" />
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-sm font-medium">{{ t('review.comment_label') }}</span>
                        <textarea
                            v-model="form.comment"
                            rows="4"
                            maxlength="1000"
                            required
                            :placeholder="t('review.comment_placeholder')"
                            class="w-full rounded-xl border border-neutral-200 bg-white px-4 py-3 outline-none focus:border-ink"
                        ></textarea>
                        <span v-if="form.errors.comment" class="mt-1 block text-sm text-red-600">{{ form.errors.comment }}</span>
                    </label>

                    <p class="text-xs text-neutral-500">{{ t('review.pending_note') }}</p>

                    <div class="flex gap-2">
                        <button type="submit" :disabled="form.processing" class="h-11 rounded-full bg-ink px-6 text-sm font-semibold text-white transition active:scale-95 disabled:opacity-50">
                            {{ t('review.submit') }}
                        </button>
                        <button type="button" class="h-11 rounded-full px-5 text-sm font-medium hover:bg-black/5" @click="openFor = null">{{ t('review.cancel') }}</button>
                    </div>
                </form>
            </li>
        </ul>
    </section>
</template>
