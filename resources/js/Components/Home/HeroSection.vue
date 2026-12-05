<script setup>
import { ArrowRight } from '@lucide/vue';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
</script>

<template>
    <section class="border-b border-neutral-200 bg-white">
        <div class="mx-auto grid min-h-[560px] max-w-7xl lg:grid-cols-[1fr_0.92fr]">
            <div class="flex flex-col justify-center px-5 py-16 lg:px-8 lg:py-20">
                <p class="mb-5 text-xs font-bold uppercase tracking-[0.22em] text-neutral-500">{{ t('hero.badge') }}</p>
                <h1 class="max-w-2xl text-4xl font-bold leading-[1.02] tracking-tight sm:text-6xl">{{ t('hero.title') }}</h1>
                <p class="mt-7 max-w-lg text-base leading-7 text-neutral-600 sm:text-lg">{{ t('hero.subtitle') }}</p>
                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="#catalog" class="inline-flex h-12 items-center gap-3 bg-neutral-950 px-6 text-sm font-bold text-white hover:bg-neutral-700">
                        {{ t('hero.cta_shop') }} <ArrowRight class="h-4 w-4" />
                    </a>
                    <a href="#guide" class="inline-flex h-12 items-center border border-neutral-300 px-6 text-sm font-bold hover:border-neutral-950">
                        {{ t('hero.cta_guide') }}
                    </a>
                </div>
                <ul class="mt-8 flex flex-wrap gap-2 text-xs font-bold">
                    <li v-for="n in 3" :key="n" class="border border-neutral-300 px-3 py-1.5">{{ t(`hero.pill_${n}`) }}</li>
                </ul>
            </div>

            <div class="relative min-h-[360px] overflow-hidden border-t border-neutral-200 bg-neutral-100 lg:border-l lg:border-t-0">
                <div class="absolute inset-0 opacity-30 [background-image:linear-gradient(to_right,#d4d4d4_1px,transparent_1px),linear-gradient(to_bottom,#d4d4d4_1px,transparent_1px)] [background-size:32px_32px]"></div>
                <div class="absolute left-1/2 top-1/2 flex w-[320px] -translate-x-1/2 -translate-y-1/2 items-center justify-between sm:w-[480px]">
                    <div class="h-[130px] w-[150px] rounded-[48%_48%_44%_44%] border-[10px] border-neutral-950 bg-white/65 sm:h-[180px] sm:w-[210px]"></div>
                    <div class="h-[130px] w-[150px] rounded-[48%_48%_44%_44%] border-[10px] border-neutral-950 bg-white/65 sm:h-[180px] sm:w-[210px]"></div>
                </div>
            </div>
        </div>
    </section>
</template>
