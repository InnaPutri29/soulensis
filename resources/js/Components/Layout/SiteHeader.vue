<script setup>
import { Link } from '@inertiajs/vue3';
import { ShoppingBag } from '@lucide/vue';
import LocaleSwitcher from '@/Components/Layout/LocaleSwitcher.vue';
import { useCart } from '@/composables/useCart';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
const { cart, open } = useCart();
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-neutral-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 lg:px-8">
            <Link :href="route('home')" class="flex items-center gap-3" aria-label="Soulensis">
                <img src="/images/logo.jpeg" alt="Soulensis" class="h-9 w-9 rounded-full object-cover" />
                <span class="text-base font-bold tracking-[0.14em]">SOULENSIS</span>
            </Link>

            <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
                <Link :href="route('home') + '#catalog'" class="hover:text-neutral-500">{{ t('nav.catalog') }}</Link>
                <Link :href="route('home') + '#guide'" class="hover:text-neutral-500">{{ t('nav.guide') }}</Link>
                <Link :href="route('home') + '#faq'" class="hover:text-neutral-500">{{ t('nav.faq') }}</Link>
                <Link :href="route('track-order')" class="hover:text-neutral-500">{{ t('nav.track') }}</Link>
            </nav>

            <div class="flex items-center gap-2">
                <LocaleSwitcher />
                <button type="button" class="relative grid h-10 w-10 place-items-center hover:bg-neutral-100" :aria-label="t('nav.cart')" @click="open">
                    <ShoppingBag class="h-5 w-5" />
                    <span v-if="cart?.items_count" class="absolute right-0.5 top-0.5 grid h-4 min-w-4 place-items-center rounded-full bg-neutral-950 px-1 text-[10px] font-bold text-white">
                        {{ cart.items_count }}
                    </span>
                </button>
            </div>
        </div>
    </header>
</template>
