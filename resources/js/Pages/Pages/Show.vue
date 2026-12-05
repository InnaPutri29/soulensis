<script setup>
import { Head } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    page: { type: Object, required: true },
});

const { t, locale } = useTranslation();

const formatDate = (date) => new Date(date).toLocaleDateString(locale.value === 'en' ? 'en-GB' : 'id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
</script>

<template>
    <Head :title="page.title" />
    <StorefrontLayout>
        <article class="mx-auto max-w-3xl px-5 pb-24 pt-8 lg:pt-14">
            <h1 class="text-3xl font-semibold tracking-[-0.03em] sm:text-5xl">{{ page.title }}</h1>
            <p v-if="page.updated_at" class="mt-3 text-sm text-neutral-500">{{ t('page.updated', { date: formatDate(page.updated_at) }) }}</p>

            <!-- Server-rendered from Markdown with raw HTML stripped (Page::bodyHtml). -->
            <div class="page-body glass mt-8 rounded-[26px] p-6 sm:p-10" v-html="page.html"></div>
        </article>
    </StorefrontLayout>
</template>

<style scoped>
.page-body {
    color: #3f3f46;
    line-height: 1.75;
}
.page-body :deep(h2) {
    margin-top: 2rem;
    margin-bottom: 0.75rem;
    font-size: 1.25rem;
    font-weight: 600;
    letter-spacing: -0.01em;
    color: #111;
}
.page-body :deep(h2:first-child) {
    margin-top: 0;
}
.page-body :deep(p) {
    margin: 0.75rem 0;
}
.page-body :deep(ul),
.page-body :deep(ol) {
    margin: 0.75rem 0;
    padding-left: 1.25rem;
}
.page-body :deep(ul) {
    list-style: disc;
}
.page-body :deep(ol) {
    list-style: decimal;
}
.page-body :deep(li) {
    margin: 0.35rem 0;
}
.page-body :deep(strong) {
    color: #111;
    font-weight: 600;
}
.page-body :deep(a) {
    color: #111;
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
}
</style>
