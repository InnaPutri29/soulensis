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
    <section class="group overflow-hidden border-y border-neutral-300/70 pb-9 pt-6 sm:pb-12 sm:pt-8" aria-hidden="true">
        <!-- Two identical tracks slide by one track width, so the loop is seamless. -->
        <div
            class="marquee-track flex w-max group-hover:[animation-play-state:paused]"
            :style="{ animationDuration: `${props.duration}s`, animationDirection: props.reverse ? 'reverse' : 'normal' }"
        >
            <ul v-for="copy in 2" :key="copy" class="flex shrink-0 items-center">
                <li v-for="phrase in phrases" :key="phrase" class="flex items-center">
                    <span class="mx-7 inline-block h-2.5 w-2.5 rounded-full bg-ink/80 sm:mx-11 sm:h-3 sm:w-3"></span>
                    <span class="font-script whitespace-nowrap py-2 text-[30px] font-normal leading-[1.7] text-ink sm:text-[50px]">{{ phrase }}</span>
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
