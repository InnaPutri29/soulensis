<script setup>
import { computed } from 'vue';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    // Seconds for one full loop; larger = slower.
    duration: { type: Number, default: 70 },
    reverse: { type: Boolean, default: false },
});

const { t } = useTranslation();
const phrases = computed(() => [1, 2, 3, 4, 5].map((n) => t(`marquee.${n}`)));
</script>

<template>
    <section class="group overflow-hidden border-y border-neutral-300/70 py-7 sm:py-9" aria-hidden="true">
        <!-- Two identical tracks slide by one track width, so the loop is seamless. -->
        <div
            class="marquee-track flex w-max group-hover:[animation-play-state:paused]"
            :style="{ animationDuration: `${props.duration}s`, animationDirection: props.reverse ? 'reverse' : 'normal' }"
        >
            <ul v-for="copy in 2" :key="copy" class="flex shrink-0 items-center">
                <li v-for="phrase in phrases" :key="phrase" class="flex items-center">
                    <span class="mx-7 inline-block h-3.5 w-3.5 rounded-full border border-ink sm:mx-11 sm:h-4 sm:w-4"></span>
                    <span class="font-display whitespace-nowrap text-[44px] uppercase leading-none tracking-[0.01em] text-transparent [-webkit-text-stroke:1.2px_var(--color-ink)] sm:text-[72px]">{{ phrase }}</span>
                </li>
            </ul>
        </div>
    </section>
</template>

<style scoped>
.marquee-track {
    animation-name: marquee-scroll;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}
@keyframes marquee-scroll {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}
@media (prefers-reduced-motion: reduce) {
    .marquee-track { animation: none; }
}
</style>
