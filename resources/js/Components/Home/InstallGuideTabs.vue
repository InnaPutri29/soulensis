<script setup>
import { ref } from 'vue';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();

// Manual Book Stick-On Lenses: 5 install steps, 7 placement-precision tips, 4 care topics.
const tabs = [
    { key: 'install', label: 'guide.tab_install', items: [1, 2, 3, 4, 5].map((n) => [`guide.step_${n}_title`, `guide.step_${n}_desc`]) },
    { key: 'precision', label: 'guide.tab_precision', items: [1, 2, 3, 4, 5, 6, 7].map((n) => [`guide.prec_${n}_title`, `guide.prec_${n}_desc`]) },
    { key: 'care', label: 'guide.tab_care', items: ['attached', 'removed', 'avoid', 'reuse'].map((k) => [`guide.care_${k}_title`, `guide.care_${k}_desc`]) },
];

const active = ref('install');
</script>

<template>
    <section id="guide" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">{{ t('guide.eyebrow') }}</p>
        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">{{ t('guide.title') }}</h2>
        <p class="mt-3 max-w-xl text-neutral-600">{{ t('guide.subtitle') }}</p>

        <div class="mt-8 flex gap-2 overflow-x-auto" role="tablist">
            <button
                v-for="tab in tabs"
                :key="tab.key"
                type="button"
                role="tab"
                :aria-selected="active === tab.key"
                class="h-10 shrink-0 border px-4 text-sm font-bold"
                :class="active === tab.key ? 'border-neutral-950 bg-neutral-950 text-white' : 'border-neutral-300'"
                @click="active = tab.key"
            >
                {{ t(tab.label) }}
            </button>
        </div>

        <template v-for="tab in tabs" :key="tab.key">
            <ol v-if="active === tab.key" class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" role="tabpanel">
                <li v-for="([title, desc], index) in tab.items" :key="title" class="border border-neutral-200 bg-white p-6">
                    <p class="mb-2 text-xs font-bold text-neutral-400">{{ String(index + 1).padStart(2, '0') }}</p>
                    <h3 class="font-bold">{{ t(title) }}</h3>
                    <p class="mt-2 text-sm leading-6 text-neutral-600">{{ t(desc) }}</p>
                </li>
            </ol>
        </template>

        <div class="mt-6 border-l-2 border-amber-500 bg-amber-50 p-4 text-sm">
            <strong>{{ t('guide.warning_title') }}</strong> — {{ t('guide.warning_desc') }}
        </div>
    </section>
</template>
