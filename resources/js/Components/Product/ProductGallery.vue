<script setup>
import { ref } from 'vue';

const props = defineProps({
    images: { type: Array, default: () => [] },
    alt: { type: String, default: '' },
});

const current = ref(0);
</script>

<template>
    <div>
        <div class="aspect-square overflow-hidden rounded-[22px] bg-sky">
            <img v-if="props.images.length" :src="props.images[current]" :alt="alt" class="h-full w-full object-cover" />
        </div>
        <div v-if="props.images.length > 1" class="mt-3 flex gap-2">
            <button
                v-for="(image, index) in props.images"
                :key="image"
                type="button"
                class="h-16 w-16 overflow-hidden rounded-xl border-2"
                :class="index === current ? 'border-neutral-950' : 'border-transparent'"
                @click="current = index"
            >
                <img :src="image" alt="" class="h-full w-full object-cover" />
            </button>
        </div>
    </div>
</template>
