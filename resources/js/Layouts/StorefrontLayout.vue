<script setup>
import SiteHeader from '@/Components/Layout/SiteHeader.vue';
import SiteFooter from '@/Components/Layout/SiteFooter.vue';
import CartDrawer from '@/Components/Cart/CartDrawer.vue';
import FlashToast from '@/Components/Layout/FlashToast.vue';
import WhatsAppButton from '@/Components/Layout/WhatsAppButton.vue';
</script>

<template>
    <div class="relative isolate min-h-screen bg-paper text-ink antialiased">
        <!-- Soft ambient shapes behind every page so the liquid-glass panels have something to refract. -->
        <div class="ambient pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
            <span class="ambient-blob left-[-10%] top-[8%] h-[46vmax] w-[46vmax]"></span>
            <span class="ambient-blob bottom-[-12%] right-[-8%] h-[40vmax] w-[40vmax] [animation-delay:-9s]"></span>
        </div>
        <SiteHeader />
        <main>
            <slot />
        </main>
        <SiteFooter />
        <CartDrawer />
        <FlashToast />
        <WhatsAppButton />
    </div>
</template>
