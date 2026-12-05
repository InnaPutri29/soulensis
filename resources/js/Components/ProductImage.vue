<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    src: { type: String, default: null },
    alt: { type: String, default: '' },
    // Shape drawn when the photo is missing or fails to load.
    lensType: { type: String, default: 'classic_oval' },
});

const failed = ref(!props.src || props.src.endsWith('logo.jpeg'));
watch(() => props.src, (src) => (failed.value = !src || src.endsWith('logo.jpeg')));
</script>

<template>
    <img v-if="!failed" :src="src" :alt="alt" loading="lazy" class="h-full w-full object-cover" @error="failed = true" />
    <div v-else class="grid h-full w-full place-items-center bg-gradient-to-b from-neutral-200 to-neutral-100" role="img" :aria-label="alt">
        <span v-if="lensType === 'classic_oval'" class="block h-[38%] w-[52%] rounded-[50%] border border-white/80 bg-white/40 shadow-[inset_0_2px_12px_rgba(255,255,255,.9)] backdrop-blur-sm"></span>
        <span v-else-if="lensType === 'extended_size'" class="block h-[46%] w-[52%] rounded-[32%_32%_40%_40%] border border-white/80 bg-white/40 shadow-[inset_0_2px_12px_rgba(255,255,255,.9)]"></span>
        <span v-else class="block h-[24%] w-[52%] rounded-b-full border border-t-0 border-white/80 bg-white/40 shadow-[inset_0_2px_12px_rgba(255,255,255,.9)]"></span>
    </div>
</template>
