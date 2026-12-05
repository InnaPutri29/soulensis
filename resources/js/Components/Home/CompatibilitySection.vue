<script setup>
import { Glasses, HardHat, Sun, Waves } from '@lucide/vue';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();

const cards = [
    { key: 'glasses', icon: Glasses },
    { key: 'utility', icon: HardHat },
    { key: 'sunglasses', icon: Sun },
    { key: 'goggles', icon: Waves },
];
</script>

<template>
    <section class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">{{ t('compat.eyebrow') }}</p>
        <h2 class="max-w-2xl text-3xl font-bold tracking-tight sm:text-4xl">{{ t('compat.title') }}</h2>
        <p class="mt-3 max-w-xl text-neutral-600">{{ t('compat.subtitle') }}</p>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <article v-for="card in cards" :key="card.key" class="border border-neutral-200 bg-white p-6">
                <component :is="card.icon" class="mb-6 h-6 w-6" />
                <h3 class="font-bold">{{ t(`compat.${card.key}_title`) }}</h3>
                <p class="mt-2 text-sm leading-6 text-neutral-600">{{ t(`compat.${card.key}_desc`) }}</p>
            </article>
        </div>
    </section>
</template>
