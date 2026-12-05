<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
const home = route('home');
const page = usePage();
</script>

<template>
    <footer class="overflow-hidden bg-ink pb-24 text-white md:pb-0">
        <div class="mx-auto max-w-7xl px-5 pt-16 lg:px-8 lg:pt-24">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                <p class="max-w-sm text-2xl font-medium leading-snug tracking-[-0.02em] sm:col-span-2 lg:col-span-5">{{ t('footer.tagline') }}</p>
                <nav class="flex flex-col gap-3 text-sm text-neutral-400 lg:col-span-2">
                    <a :href="`${home}#catalog`" class="w-fit transition-colors hover:text-white">{{ t('nav.lenses') }}</a>
                    <a :href="`${home}#guide`" class="w-fit transition-colors hover:text-white">{{ t('nav.guide') }}</a>
                    <a :href="`${home}#faq`" class="w-fit transition-colors hover:text-white">{{ t('nav.faq') }}</a>
                    <Link :href="route('track-order')" class="w-fit transition-colors hover:text-white">{{ t('nav.track') }}</Link>
                </nav>
                <nav v-if="page.props.footerPages?.length" class="flex flex-col gap-3 text-sm text-neutral-400 lg:col-span-2" :aria-label="t('footer.info')">
                    <Link
                        v-for="item in page.props.footerPages"
                        :key="item.slug"
                        :href="route('pages.show', item.slug)"
                        class="w-fit transition-colors hover:text-white"
                    >{{ item.title }}</Link>
                </nav>
                <p class="text-sm leading-6 text-neutral-400 sm:col-span-2 lg:col-span-3">{{ t('footer.warning') }}</p>
            </div>
        </div>

        <p class="footer-wordmark font-display mx-auto mt-16 select-none whitespace-nowrap px-5 text-center uppercase leading-[0.9]" aria-hidden="true">
            Soulensis
        </p>

        <div class="mx-auto flex max-w-7xl justify-between gap-4 border-t border-white/10 px-5 py-6 pr-24 text-xs text-neutral-500 lg:px-8 lg:pr-28">
            <span>© 2026 Soulensis</span>
            <span>{{ t('footer.rights') }}</span>
        </div>
    </footer>
</template>

<style scoped>
.footer-wordmark {
    font-family: var(--font-display);
    font-size: clamp(64px, 15vw, 210px);
    letter-spacing: 0.02em;
    color: transparent;
    -webkit-text-stroke: 1px rgba(255, 255, 255, 0.35);
    transition: -webkit-text-stroke-color 0.6s ease;
}
.footer-wordmark:hover {
    -webkit-text-stroke-color: rgba(255, 255, 255, 0.85);
}
</style>
