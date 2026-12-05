<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import StatusTimeline from '@/Components/Track/StatusTimeline.vue';
import ReviewForm from '@/Components/Track/ReviewForm.vue';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    filters: { type: Object, default: () => ({}) },
    order: { type: Object, default: null },
    notFound: { type: Boolean, default: false },
    reviewItems: { type: Array, default: () => [] },
});

const { t } = useTranslation();

const form = useForm({
    order_number: props.filters.order_number ?? '',
    contact: props.filters.contact ?? '',
});

const search = () => form.get(route('track-order'), { preserveState: true });
</script>

<template>
    <Head :title="t('track.title')" />
    <StorefrontLayout>
        <div class="mx-auto max-w-2xl px-5 pb-20 pt-8 lg:pt-14">
            <h1 class="text-3xl font-semibold tracking-[-0.03em] sm:text-4xl">{{ t('track.title') }}</h1>
            <p class="mt-2 text-neutral-600">{{ t('track.subtitle') }}</p>

            <form class="mt-8 grid gap-3 glass rounded-[22px] p-4 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto]" @submit.prevent="search">
                <input v-model="form.order_number" type="text" :placeholder="t('track.order_number')" class="h-12 w-full min-w-0 rounded-xl border border-neutral-200 bg-white px-4 outline-none focus:border-ink" required />
                <input v-model="form.contact" type="text" :placeholder="t('track.contact')" class="h-12 w-full min-w-0 rounded-xl border border-neutral-200 bg-white px-4 outline-none focus:border-ink" required />
                <button type="submit" class="h-12 whitespace-nowrap rounded-full bg-ink px-6 text-sm font-semibold text-white transition active:scale-95">{{ t('track.search_cta') }}</button>
            </form>

            <p v-if="notFound" class="mt-6 rounded-2xl bg-red-50 p-4 text-sm text-red-800">{{ t('track.not_found') }}</p>
            <StatusTimeline v-if="order" :order="order" class="mt-6" />
            <ReviewForm
                v-if="order && reviewItems.length"
                :key="order.order_number"
                :items="reviewItems"
                :order-number="filters.order_number"
                :contact="filters.contact"
            />
        </div>
    </StorefrontLayout>
</template>
