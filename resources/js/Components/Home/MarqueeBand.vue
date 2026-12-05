<script setup>
import { computed } from 'vue';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    // Seconds for one full loop; larger = slower.
    duration: { type: Number, default: 30 },
    reverse: { type: Boolean, default: false },
});

const { t } = useTranslation();

const phrases = computed(() => [1, 2, 3, 4, 5].map((n) => t(`marquee.${n}`)));
</script>

<template>
    <section class="marquee group overflow-hidden border-b border-neutral-200 bg-white py-6 sm:py-8" aria-label="Soulensis">
        <!-- Two identical tracks: the list slides by exactly one track width, so the loop is seamless. -->
        <div
            class="marquee-track flex w-max group-hover:[animation-play-state:paused]"
            :style="{ animationDuration: `${props.duration}s`, animationDirection: props.reverse ? 'reverse' : 'normal' }"
        >
            <ul v-for="copy in 2" :key="copy" class="flex shrink-0 items-center" :aria-hidden="copy === 2">
                <li v-for="phrase in phrases" :key="phrase" class="flex items-center">
                    <span class="mx-6 inline-block h-3.5 w-3.5 rounded-full border border-neutral-950 sm:mx-10 sm:h-4 sm:w-4"></span>
                    <span class="marquee-text whitespace-nowrap text-4xl font-semibold uppercase tracking-tight sm:text-6xl">
                        {{ phrase }}
                    </span>
                </li>
            </ul>
        </div>
    </section>
</template>

<style scoped>
.marquee-text {
    color: transparent;
    -webkit-text-stroke: 1px #0a0a0a;
}

.marquee-track {
    animation-name: marquee-scroll;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}

@keyframes marquee-scroll {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

@media (prefers-reduced-motion: reduce) {
    .marquee-track {
        animation: none;
    }
}
</style>
