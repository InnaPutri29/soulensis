<script setup>
import { ArrowRight } from '@lucide/vue';
import { ref } from 'vue';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();

// Real product photo; falls back to a soft sky panel until the file exists.
const photo = '/images/soulensis_product.png';
const photoMissing = ref(false);
</script>

<template>
    <section class="mx-auto grid max-w-7xl gap-10 px-5 pb-16 pt-10 lg:grid-cols-12 lg:gap-8 lg:px-8 lg:pb-24 lg:pt-14">
        <div class="flex flex-col justify-between lg:col-span-6 lg:py-6">
            <div>
                <p class="hero-in text-sm text-neutral-500">{{ t('hero.badge') }}</p>
                <h1 class="hero-in mt-6 text-[44px] font-semibold leading-[0.98] tracking-[-0.035em] sm:text-7xl lg:text-[84px]" style="animation-delay: 80ms">
                    {{ t('hero.title') }}
                </h1>
            </div>

            <div class="hero-in mt-10 max-w-md" style="animation-delay: 180ms">
                <p class="text-lg leading-8 text-neutral-600">{{ t('hero.subtitle') }}</p>
                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-4">
                    <a href="#catalog" class="group inline-flex h-13 items-center gap-3 rounded-full bg-ink py-4 pl-7 pr-5 text-sm font-semibold text-white transition-colors hover:bg-neutral-800">
                        {{ t('hero.cta_shop') }}
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-white/15 transition-transform duration-300 group-hover:translate-x-1">
                            <ArrowRight class="h-4 w-4" />
                        </span>
                    </a>
                    <a href="#guide" class="text-sm font-semibold underline decoration-neutral-300 underline-offset-[6px] transition-colors hover:decoration-ink">
                        {{ t('hero.cta_guide') }}
                    </a>
                </div>
            </div>
        </div>

        <figure class="hero-photo relative overflow-hidden rounded-[28px] bg-sky lg:col-span-6">
            <div class="aspect-[4/5] sm:aspect-[5/4] lg:aspect-[4/5]">
                <img v-if="!photoMissing" :src="photo" alt="Soulensis stick-on lenses" class="h-full w-full object-cover" @error="photoMissing = true" />
                <div v-else class="h-full w-full bg-gradient-to-b from-sky-deep/40 via-sky to-paper"></div>
            </div>
            <figcaption class="absolute inset-x-4 bottom-4 flex flex-wrap gap-2">
                <span v-for="n in 3" :key="n" class="rounded-full bg-white/80 px-3.5 py-1.5 text-xs font-medium backdrop-blur-md">
                    {{ t(`hero.pill_${n}`) }}
                </span>
            </figcaption>
        </figure>
    </section>
</template>

<style scoped>
.hero-in {
    animation: rise 0.9s cubic-bezier(0.2, 0.7, 0.2, 1) both;
}
.hero-photo {
    animation: settle 1.2s cubic-bezier(0.2, 0.7, 0.2, 1) both;
}
@keyframes rise {
    from { opacity: 0; transform: translateY(18px); }
    to { opacity: 1; transform: none; }
}
@keyframes settle {
    from { opacity: 0; transform: scale(0.97); }
    to { opacity: 1; transform: none; }
}
@media (prefers-reduced-motion: reduce) {
    .hero-in, .hero-photo { animation: none; }
}
</style>
