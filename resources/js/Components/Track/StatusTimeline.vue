<script setup>
import { computed, ref } from 'vue';
import { Check, Copy } from '@lucide/vue';
import { useTranslation } from '@/composables/useTranslation';

const props = defineProps({
    order: { type: Object, required: true },
});

const { t, locale } = useTranslation();
const copied = ref(false);

const logs = computed(() => props.order.status_logs ?? props.order.statusLogs ?? []);

const copyResi = async () => {
    await navigator.clipboard.writeText(props.order.tracking_number);
    copied.value = true;
    setTimeout(() => (copied.value = false), 2000);
};
</script>

<template>
    <section class="rounded-[22px] bg-sky p-5 sm:p-6">
        <h2 class="font-semibold">{{ t('track.timeline_title') }}</h2>

        <div v-if="order.tracking_number" class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-white px-4 py-3 text-sm">
            <span>{{ order.courier_service }} · <strong>{{ order.tracking_number }}</strong></span>
            <button type="button" class="flex items-center gap-1 text-xs font-bold" @click="copyResi">
                <component :is="copied ? Check : Copy" class="h-4 w-4" />
                {{ copied ? t('track.copied') : t('track.copy_resi') }}
            </button>
        </div>

        <ol class="mt-6 space-y-6 border-l-2 border-neutral-300 pl-6">
            <li v-for="(log, index) in logs" :key="log.id" class="relative">
                <span class="absolute -left-[31px] top-1 h-3 w-3 rounded-full" :class="index === 0 ? 'bg-neutral-950' : 'bg-neutral-300'"></span>
                <p class="text-sm font-bold">{{ locale === 'en' ? (log.title_en ?? log.status) : (log.title_id ?? log.status) }}</p>
                <p class="text-sm text-neutral-600">{{ locale === 'en' ? log.description_en : log.description_id }}</p>
                <p class="mt-1 text-xs text-neutral-400">{{ new Date(log.created_at).toLocaleString(locale === 'en' ? 'en-GB' : 'id-ID') }}</p>
            </li>
        </ol>
    </section>
</template>
