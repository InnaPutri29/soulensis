<script setup>
import { ref } from 'vue';
import { useReveal } from '@/composables/useReveal';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
const root = ref(null);
useReveal(root);

const rows = ['glasses', 'utility', 'sunglasses', 'goggles'];
</script>

<template>
    <section ref="root" class="mx-auto max-w-7xl px-5 pb-10 pt-12 lg:px-8 lg:pb-12 lg:pt-20">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="reveal lg:col-span-5">
                <h2 class="text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl">{{ t('compat.title') }}</h2>
                <p class="mt-5 max-w-sm text-neutral-600">{{ t('compat.subtitle') }}</p>
            </div>

            <ol class="lg:col-span-7">
                <li
                    v-for="(row, index) in rows"
                    :key="row"
                    class="reveal group grid grid-cols-[2.5rem_1fr] gap-x-3 sm:gap-x-4 border-t border-neutral-300/70 py-7 last:border-b sm:grid-cols-[4rem_1fr_1fr]"
                    :style="{ transitionDelay: `${index * 70}ms` }"
                >
                    <span class="font-mono text-sm text-neutral-400 transition-colors group-hover:text-sky-deep">0{{ index + 1 }}</span>
                    <h3 class="text-xl font-semibold tracking-[-0.01em] transition-transform duration-300 group-hover:translate-x-1.5">{{ t(`compat.${row}_title`) }}</h3>
                    <p class="col-start-2 mt-2 text-sm leading-6 text-neutral-600 sm:col-start-3 sm:mt-0">{{ t(`compat.${row}_desc`) }}</p>
                </li>
            </ol>
        </div>
    </section>
</template>
