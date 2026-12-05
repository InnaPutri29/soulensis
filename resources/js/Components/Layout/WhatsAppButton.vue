<script setup>
import { computed, onMounted, ref } from 'vue';
import { X } from '@lucide/vue';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();

// Number is set by the admin on "Teks Website" → WhatsApp; the button stays hidden until then.
const number = computed(() => {
    let digits = (t('whatsapp.number') || '').replace(/\D/g, '');
    if (digits.startsWith('0')) digits = `62${digits.slice(1)}`;
    return digits.length >= 9 ? digits : '';
});
const chatUrl = computed(() => `https://wa.me/${number.value}?text=${encodeURIComponent(t('whatsapp.message'))}`);

const open = ref(false);
const raised = ref(false);

onMounted(() => {
    // Product pages have a sticky buy bar on mobile: sit above it.
    raised.value = route().current('products.show');
});
</script>

<template>
    <div
        v-if="number"
        class="fixed right-4 z-30 flex flex-col items-end gap-3 sm:right-6"
        :class="raised ? 'bottom-24 md:bottom-6' : 'bottom-4 sm:bottom-6'"
    >
        <Transition
            enter-from-class="translate-y-2 scale-95 opacity-0"
            leave-to-class="translate-y-2 scale-95 opacity-0"
            enter-active-class="transition duration-200 origin-bottom-right"
            leave-active-class="transition duration-150 origin-bottom-right"
        >
            <div v-if="open" class="glass-strong !bg-white/95 w-[19rem] max-w-[calc(100vw-2rem)] overflow-hidden rounded-[22px]" role="dialog" :aria-label="t('whatsapp.title')">
                <div class="flex items-start gap-3 bg-ink p-4 text-white">
                    <img src="/favicon-32.png" alt="" class="h-10 w-10 shrink-0 rounded-full bg-white p-1.5" />
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold leading-tight">{{ t('whatsapp.title') }}</p>
                        <p class="mt-0.5 text-xs text-white/85">{{ t('whatsapp.status') }}</p>
                    </div>
                    <button type="button" class="-m-1 rounded-full p-1 hover:bg-white/15" :aria-label="t('whatsapp.close')" @click="open = false">
                        <X class="h-4 w-4" />
                    </button>
                </div>
                <div class="p-4">
                    <p class="rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-sm text-neutral-700 shadow-sm">{{ t('whatsapp.greeting') }}</p>
                    <a
                        :href="chatUrl"
                        target="_blank"
                        rel="noopener"
                        class="mt-4 flex items-center justify-center gap-2 rounded-full bg-ink px-4 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800"
                    >
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2c-1.6 0-3.1-.4-4.4-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1.1 2.7c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>
                        {{ t('whatsapp.cta') }}
                    </a>
                </div>
            </div>
        </Transition>

        <button
            type="button"
            class="grid h-14 w-14 place-items-center rounded-full bg-ink text-white shadow-lg shadow-black/20 ring-4 ring-white/70 transition hover:scale-105"
            :aria-label="t('whatsapp.title')"
            :aria-expanded="open"
            @click="open = !open"
        >
            <X v-if="open" class="h-6 w-6" />
            <svg v-else viewBox="0 0 24 24" class="h-7 w-7" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2c-1.6 0-3.1-.4-4.4-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1.1 2.7c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>
        </button>
    </div>
</template>
