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
    <div class="flex border border-neutral-300 text-xs font-bold" role="group" aria-label="Language">
        <button
            v-for="code in ['id', 'en']"
            :key="code"
            type="button"
            class="h-8 px-2.5 uppercase transition-colors"
            :class="locale === code ? 'bg-neutral-950 text-white' : 'hover:bg-neutral-100'"
            :aria-pressed="locale === code"
            @click="switchTo(code)"
        >
            {{ code }}
        </button>
    </div>
</template>
