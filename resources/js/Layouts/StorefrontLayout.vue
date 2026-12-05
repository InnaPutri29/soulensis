<script setup>
import SiteHeader from '@/Components/Layout/SiteHeader.vue';
import SiteFooter from '@/Components/Layout/SiteFooter.vue';
import CartDrawer from '@/Components/Cart/CartDrawer.vue';
</script>

<template>
    <div class="min-h-screen bg-neutral-50 text-neutral-950">
        <SiteHeader />
        <main>
            <slot />
        </main>
        <SiteFooter />
        <CartDrawer />
    </div>
</template>
