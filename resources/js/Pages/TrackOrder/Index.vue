<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import StatusTimeline from '@/Components/Track/StatusTimeline.vue';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    filters: { type: Object, default: () => ({}) },
    order: { type: Object, default: null },
    notFound: { type: Boolean, default: false },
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
        <div class="mx-auto max-w-2xl px-5 py-12">
            <h1 class="text-3xl font-bold tracking-tight">{{ t('track.title') }}</h1>
            <p class="mt-2 text-neutral-600">{{ t('track.subtitle') }}</p>

            <form class="mt-6 grid gap-3 sm:grid-cols-[1fr_1fr_auto]" @submit.prevent="search">
                <input v-model="form.order_number" type="text" :placeholder="t('track.order_number')" class="h-11 border border-neutral-300 px-3" required />
                <input v-model="form.contact" type="text" :placeholder="t('track.contact')" class="h-11 border border-neutral-300 px-3" required />
                <button type="submit" class="h-11 bg-neutral-950 px-5 text-sm font-bold text-white">{{ t('track.search_cta') }}</button>
            </form>

            <p v-if="notFound" class="mt-6 bg-red-50 p-4 text-sm text-red-800">{{ t('track.not_found') }}</p>
            <StatusTimeline v-if="order" :order="order" class="mt-6" />
        </div>
    </StorefrontLayout>
</template>
