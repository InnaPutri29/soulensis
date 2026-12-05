<script setup>
import { router } from '@inertiajs/vue3';
import { ChevronDown } from '@lucide/vue';
import { onBeforeUnmount, onMounted, ref } from 'vue';

defineProps({
    label: { type: String, required: true },
    active: { type: Boolean, default: false },
});

// Click-to-open: stays open until clicking outside, pressing Esc, picking an item, or clicking the pill again.
const open = ref(false);
const root = ref(null);

const onDocumentClick = (event) => {
    if (open.value && !root.value?.contains(event.target)) open.value = false;
};
const onKeydown = (event) => {
    if (event.key === 'Escape') open.value = false;
};

let removeNavListener;
onMounted(() => {
    document.addEventListener('click', onDocumentClick);
    document.addEventListener('keydown', onKeydown);
    removeNavListener = router.on('navigate', () => (open.value = false));
});
onBeforeUnmount(() => {
    document.removeEventListener('click', onDocumentClick);
    document.removeEventListener('keydown', onKeydown);
    removeNavListener?.();
});
</script>

<template>
    <div ref="root" class="relative">
        <button
            type="button"
            class="nav-pill flex items-center gap-1.5"
            :class="{ 'is-active': open || active }"
            :aria-expanded="open"
            aria-haspopup="true"
            @click="open = !open"
        >
            {{ label }}
            <ChevronDown class="h-4 w-4 transition-transform duration-300" :class="{ 'rotate-180': open }" />
        </button>

        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-1"
            leave-active-class="transition duration-150 ease-in"
            leave-to-class="opacity-0 -translate-y-1"
        >
            <div v-if="open" class="absolute left-1/2 top-full z-50 w-60 -translate-x-1/2 pt-3">
                <div class="rounded-2xl border border-neutral-200 bg-white p-2 shadow-[0_12px_32px_-12px_rgba(0,0,0,0.2)]" @click="open = false">
                    <slot />
                </div>
            </div>
        </Transition>
    </div>
</template>
