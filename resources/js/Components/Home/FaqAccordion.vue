<script setup>
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
</script>

<template>
    <section id="faq" class="mx-auto max-w-3xl px-5 py-16 lg:py-24">
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">{{ t('faq.eyebrow') }}</p>
        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">{{ t('faq.title') }}</h2>

        <div class="mt-8 divide-y divide-neutral-200 border-y border-neutral-200">
            <details v-for="n in 4" :key="n" class="group py-5">
                <summary class="flex cursor-pointer list-none items-center justify-between font-bold">
                    {{ t(`faq.q${n}`) }}
                    <span class="text-xl transition-transform group-open:rotate-45">+</span>
                </summary>
                <p class="mt-3 text-sm leading-6 text-neutral-600">{{ t(`faq.a${n}`) }}</p>
            </details>
        </div>
    </section>
</template>
