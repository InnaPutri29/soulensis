<script setup>
import { router } from '@inertiajs/vue3';
import { useTranslation } from '@/composables/useTranslation';

const { locale } = useTranslation();

const switchTo = (value) => {
    if (value !== locale.value) {
        router.post(route('locale.update'), { locale: value }, { preserveScroll: true });
    }
};
</script>

<template>
    <div class="flex rounded-full bg-black/5 p-1 text-xs font-bold" role="group" aria-label="Language">
        <button
            v-for="code in ['id', 'en']"
            :key="code"
            type="button"
            class="h-8 rounded-full px-3 uppercase transition-all duration-300"
            :class="locale === code ? 'bg-neutral-950 text-white shadow' : 'text-neutral-500 hover:text-neutral-950'"
            :aria-pressed="locale === code"
            @click="switchTo(code)"
        >
            {{ code }}
        </button>
    </div>
</template>
