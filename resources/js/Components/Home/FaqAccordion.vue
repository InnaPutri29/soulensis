<script setup>
import { ref } from 'vue';
import { useReveal } from '@/composables/useReveal';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    faqs: { type: Array, default: () => [] },
});

const { t } = useTranslation();
const root = ref(null);
useReveal(root);

// First question starts open.
const open = ref(0);
const toggle = (n) => (open.value = open.value === n ? null : n);
</script>

<template>
    <section v-if="faqs.length" id="faq" ref="root" class="scroll-mt-24 border-t border-neutral-300/70">
        <div class="mx-auto grid max-w-7xl gap-12 px-5 py-20 lg:grid-cols-12 lg:px-8 lg:py-32">
            <h2 class="reveal text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl lg:col-span-5">{{ t('faq.title') }}</h2>

            <div class="reveal lg:col-span-7">
                <div v-for="(faq, n) in faqs" :key="faq.id" class="border-b border-neutral-300/70 first:border-t">
                    <button type="button" class="flex w-full items-center justify-between gap-6 py-6 text-left text-lg font-medium" :aria-expanded="open === n" @click="toggle(n)">
                        {{ faq.question }}
                        <span class="relative h-4 w-4 shrink-0">
                            <span class="absolute left-0 top-1/2 h-px w-4 bg-ink"></span>
                            <span class="absolute left-0 top-1/2 h-px w-4 bg-ink transition-transform duration-300" :class="open === n ? 'rotate-0' : 'rotate-90'"></span>
                        </span>
                    </button>
                    <div class="grid transition-[grid-template-rows] duration-400 ease-out" :class="open === n ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'">
                        <p class="overflow-hidden pr-10 leading-7 whitespace-pre-line text-neutral-600" :class="open === n ? 'pb-6' : ''">{{ faq.answer }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
