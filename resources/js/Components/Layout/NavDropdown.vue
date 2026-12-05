<script setup>
import { ChevronDown } from '@lucide/vue';
import { onBeforeUnmount, ref } from 'vue';

defineProps({
    label: { type: String, required: true },
    // Wider panel for rich content (e.g. product cards).
    wide: { type: Boolean, default: false },
});

const open = ref(false);
const root = ref(null);
let closeTimer = null;

// Small delay on leave so the pointer can travel from the pill to the panel.
const show = () => {
    clearTimeout(closeTimer);
    open.value = true;
};
const hide = () => {
    clearTimeout(closeTimer);
    closeTimer = setTimeout(() => (open.value = false), 120);
};
const toggle = () => (open.value ? (open.value = false) : show());

const onKeydown = (event) => {
    if (event.key === 'Escape') open.value = false;
};
const onFocusOut = (event) => {
    if (!root.value?.contains(event.relatedTarget)) open.value = false;
};

onBeforeUnmount(() => clearTimeout(closeTimer));
</script>

<template>
    <div ref="root" class="relative" @mouseenter="show" @mouseleave="hide" @keydown="onKeydown" @focusout="onFocusOut">
        <button
            type="button"
            class="nav-pill flex items-center gap-1.5"
            :class="{ 'is-active': open }"
            :aria-expanded="open"
            aria-haspopup="true"
            @click="toggle"
        >
            {{ label }}
            <ChevronDown class="h-4 w-4 transition-transform duration-300" :class="{ 'rotate-180': open }" />
        </button>

        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-2 scale-95"
            leave-active-class="transition duration-150 ease-in"
            leave-to-class="opacity-0 -translate-y-1 scale-95"
        >
            <div
                v-if="open"
                class="absolute left-1/2 top-full z-50 -translate-x-1/2 pt-3"
                :class="wide ? 'w-[560px]' : 'w-60'"
            >
                <div class="origin-top rounded-3xl border border-neutral-100 bg-white p-3 shadow-[0_20px_60px_-15px_rgba(0,0,0,0.25)]" @click="open = false">
                    <slot />
                </div>
            </div>
        </Transition>
    </div>
</template>
