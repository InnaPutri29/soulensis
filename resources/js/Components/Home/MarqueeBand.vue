<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    // Seconds for one full loop; larger = slower.
    duration: { type: Number, default: 70 },
    reverse: { type: Boolean, default: false },
});

// Phrases come from the admin ("Konten Situs"), falling back to the lang file defaults.
const page = usePage();
const phrases = computed(() => page.props.marquee ?? []);
</script>

<template>
    <section v-if="phrases.length" class="group overflow-hidden border-y border-neutral-300/70 py-6 sm:py-8" aria-hidden="true">
        <!-- Two identical tracks slide by one track width, so the loop is seamless. -->
        <div
            class="marquee-track flex w-max group-hover:[animation-play-state:paused]"
            :style="{ animationDuration: `${props.duration}s`, animationDirection: props.reverse ? 'reverse' : 'normal' }"
        >
            <ul v-for="copy in 2" :key="copy" class="flex shrink-0 items-center">
                <li v-for="(phrase, index) in phrases" :key="index" class="flex items-center">
                    <span class="mx-6 inline-block h-1.5 w-1.5 rounded-full bg-ink/70 sm:mx-9 sm:h-2 sm:w-2"></span>
                    <span class="font-serif whitespace-nowrap text-[22px] font-bold leading-none text-ink sm:text-[32px]">{{ phrase }}</span>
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
