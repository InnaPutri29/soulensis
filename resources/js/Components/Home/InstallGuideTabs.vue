<script setup>
import { computed, ref } from 'vue';
import { useReveal } from '@/composables/useReveal';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
const root = ref(null);
useReveal(root);

// Manual Book Stick-On Lenses: 5 install steps, 7 placement tips, 4 care topics.
const tabs = [
    { key: 'install', label: 'guide.tab_install', items: [1, 2, 3, 4, 5].map((n) => [`guide.step_${n}_title`, `guide.step_${n}_desc`]) },
    { key: 'precision', label: 'guide.tab_precision', items: [1, 2, 3, 4, 5, 6, 7].map((n) => [`guide.prec_${n}_title`, `guide.prec_${n}_desc`]) },
    { key: 'care', label: 'guide.tab_care', items: ['attached', 'removed', 'avoid', 'reuse'].map((k) => [`guide.care_${k}_title`, `guide.care_${k}_desc`]) },
];

const active = ref('install');
const current = computed(() => tabs.find((tab) => tab.key === active.value));
</script>

<template>
    <section id="guide" ref="root" class="scroll-mt-24 bg-ink text-white">
        <div class="mx-auto grid max-w-7xl gap-14 px-5 py-20 lg:grid-cols-12 lg:px-8 lg:py-32">
            <div class="reveal lg:sticky lg:top-28 lg:col-span-5 lg:self-start">
                <h2 class="text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl">{{ t('guide.title') }}</h2>
                <p class="mt-5 max-w-sm text-neutral-400">{{ t('guide.subtitle') }}</p>

                <div class="mt-10 grid grid-cols-3 gap-1.5 rounded-2xl bg-white/5 p-1.5 ring-1 ring-white/10 sm:flex sm:flex-wrap sm:gap-2 sm:rounded-none sm:bg-transparent sm:p-0 sm:ring-0" role="tablist">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        role="tab"
                        :aria-selected="active === tab.key"
                        class="rounded-xl px-2 py-2.5 text-center text-[12px] font-medium leading-tight transition-colors duration-300 sm:shrink-0 sm:whitespace-nowrap sm:rounded-full sm:px-4 sm:py-2 sm:text-sm"
                        :class="active === tab.key ? 'bg-white text-ink' : 'text-neutral-400 hover:text-white sm:ring-1 sm:ring-white/20'"
                        @click="active = tab.key"
                    >
                        {{ t(tab.label) }}
                    </button>
                </div>

                <p class="mt-10 max-w-sm border-l border-sky-deep pl-4 text-sm leading-6 text-neutral-400">
                    <span class="text-white">{{ t('guide.warning_title') }}.</span> {{ t('guide.warning_desc') }}
                </p>
            </div>

            <Transition mode="out-in" enter-active-class="transition duration-400 ease-out" enter-from-class="opacity-0 translate-y-3" leave-active-class="transition duration-200" leave-to-class="opacity-0">
                <ol :key="active" class="lg:col-span-7" role="tabpanel">
                    <li v-for="([title, desc], index) in current.items" :key="title" class="grid grid-cols-[3rem_1fr] sm:grid-cols-[4.5rem_1fr] border-t border-white/15 py-8 first:border-t-0 first:pt-0">
                        <span class="text-3xl font-semibold tracking-[-0.04em] text-white/25 sm:text-4xl">{{ String(index + 1).padStart(2, '0') }}</span>
                        <div>
                            <h3 class="text-lg font-semibold">{{ t(title) }}</h3>
                            <p class="mt-2 max-w-lg leading-7 text-neutral-400">{{ t(desc) }}</p>
                        </div>
                    </li>
                </ol>
            </Transition>
        </div>
    </section>
</template>
