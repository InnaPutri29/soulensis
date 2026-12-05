<script setup>
import { ref } from 'vue';
import { useReveal } from '@/composables/useReveal';
import { useTranslation } from '@/composables/useTranslation';

defineProps({
    posts: { type: Array, default: () => [] },
});

const { t } = useTranslation();
const root = ref(null);
useReveal(root);
</script>

<template>
    <section id="instagram" ref="root" class="scroll-mt-24 mx-auto max-w-7xl px-5 py-20 lg:px-8 lg:py-28">
        <div class="reveal flex flex-col items-center text-center">
            <h2 class="text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl">{{ t('instagram.title') }}</h2>
            <p class="mt-4 max-w-xl text-neutral-600">{{ t('instagram.subtitle') }}</p>
        </div>

        <div v-if="posts.length" class="mt-12 grid grid-cols-2 gap-1.5 sm:grid-cols-3 sm:gap-2 lg:grid-cols-5">
            <a
                v-for="(post, index) in posts"
                :key="post.id"
                :href="post.url || t('instagram.url')"
                target="_blank"
                rel="noopener"
                class="reveal group relative block aspect-square overflow-hidden rounded-xl bg-neutral-200"
                :class="{ 'hidden sm:block': index >= 6 && index < 9, 'hidden lg:block': index === 9 }"
                :style="{ transitionDelay: `${(index % 5) * 60}ms` }"
                :aria-label="post.caption || t('instagram.view_post')"
            >
                <img
                    :src="post.image"
                    :alt="post.caption || ''"
                    loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
                <span class="absolute inset-0 grid place-items-center bg-black/0 text-white opacity-0 transition duration-300 group-hover:bg-black/30 group-hover:opacity-100">
                    <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                    </svg>
                </span>
            </a>
        </div>

        <div class="reveal mt-10 flex justify-center">
            <a
                :href="t('instagram.url')"
                target="_blank"
                rel="noopener"
                class="glass inline-flex items-center gap-3 rounded-full py-2 pl-2 pr-5 text-sm font-semibold transition hover:-translate-y-0.5"
            >
                <span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-tr from-amber-400 via-pink-500 to-purple-600 text-white">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                    </svg>
                </span>
                <span>{{ t('instagram.handle') }}</span>
                <span class="text-neutral-500">· {{ t('instagram.cta') }}</span>
            </a>
        </div>
    </section>
</template>
