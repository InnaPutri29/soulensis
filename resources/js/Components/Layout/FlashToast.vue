<script setup>
import { usePage } from '@inertiajs/vue3';
import { CircleAlert, CircleCheck, X } from '@lucide/vue';
import { onBeforeUnmount, ref, watch } from 'vue';

// Shows the server's flash success / error message as a small glass toast.
const page = usePage();
const message = ref(null);
let timer = null;

watch(
    () => [page.props.flash?.success, page.props.flash?.error],
    ([success, error]) => {
        if (!success && !error) return;
        message.value = success ? { type: 'success', text: success } : { type: 'error', text: error };
        clearTimeout(timer);
        timer = setTimeout(() => (message.value = null), 5000);
    },
    { immediate: true },
);

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <Teleport to="body">
        <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0 translate-y-3" leave-active-class="transition duration-200" leave-to-class="opacity-0 translate-y-3">
            <div
                v-if="message"
                class="glass-strong fixed inset-x-4 bottom-[max(1rem,env(safe-area-inset-bottom))] z-[60] mx-auto flex max-w-md items-start gap-3 rounded-2xl p-4 text-sm"
                role="status"
            >
                <CircleCheck v-if="message.type === 'success'" class="mt-0.5 h-5 w-5 shrink-0" />
                <CircleAlert v-else class="mt-0.5 h-5 w-5 shrink-0 text-red-600" />
                <p class="flex-1">{{ message.text }}</p>
                <button type="button" class="-m-1 p-1 opacity-60 hover:opacity-100" aria-label="Close" @click="message = null"><X class="h-4 w-4" /></button>
            </div>
        </Transition>
    </Teleport>
</template>
