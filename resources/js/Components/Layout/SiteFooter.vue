<script setup>
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
</script>

<template>
    <footer class="border-t border-neutral-200 bg-neutral-950 pb-24 text-white md:pb-0">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <div>
                <div class="flex items-center gap-3">
                    <img src="/images/logo.jpeg" alt="" class="h-8 w-8 rounded-full object-cover grayscale" />
                    <span class="text-sm font-bold tracking-[0.14em]">SOULENSIS</span>
                </div>
                <p class="mt-3 max-w-md text-xs text-neutral-400">{{ t('footer.warning') }}</p>
            </div>
            <p class="text-xs text-neutral-400">© 2026 Soulensis. {{ t('footer.rights') }}</p>
        </div>
    </footer>
</template>
