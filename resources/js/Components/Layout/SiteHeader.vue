<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, ArrowUpRight, Menu, ShoppingBag, X } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import LocaleSwitcher from '@/Components/Layout/LocaleSwitcher.vue';
import NavDropdown from '@/Components/Layout/NavDropdown.vue';
import { useCart } from '@/composables/useCart';
import { useTranslation } from '@/composables/useTranslation';

const page = usePage();
const { t } = useTranslation();
const { cart, open: openCart } = useCart();

const products = computed(() => page.props.navProducts ?? []);
const home = route('home');

const helpLinks = computed(() => [
    { label: t('nav.guide'), href: `${home}#guide` },
    { label: t('nav.faq'), href: `${home}#faq` },
    { label: t('nav.track'), href: route('track-order') },
]);

// Header shrinks and gains a shadow once the page is scrolled.
const scrolled = ref(false);
const onScroll = () => (scrolled.value = window.scrollY > 12);
onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));

// Cart badge "pops" whenever the item count changes.
const bump = ref(false);
watch(
    () => cart.value?.items_count,
    (now, before) => {
        if (before === undefined || now === before) return;
        bump.value = false;
        requestAnimationFrame(() => (bump.value = true));
    },
);

const mobileOpen = ref(false);
watch(mobileOpen, (isOpen) => document.body.classList.toggle('overflow-hidden', isOpen));
</script>

<template>
    <header
        class="sticky top-0 z-40 transition-all duration-300"
        :class="scrolled ? 'bg-paper/80 shadow-[0_1px_0_rgba(0,0,0,0.06)] backdrop-blur-xl' : 'bg-paper'"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 transition-all duration-300 lg:px-8" :class="scrolled ? 'h-16' : 'h-20'">
            <Link :href="home" class="group flex items-center gap-3" aria-label="Soulensis">
                <img
                    src="/images/logo.jpeg"
                    alt="Soulensis"
                    class="h-9 w-9 rounded-full object-cover"
                />
                <span class="text-base font-bold tracking-[0.14em]">SOULENSIS</span>
            </Link>

            <nav class="hidden items-center gap-1 text-[15px] font-medium lg:flex" :aria-label="t('nav.menu')">
                <NavDropdown :label="t('nav.lenses')" wide>
                    <div class="grid grid-cols-3 gap-2">
                        <Link
                            v-for="product in products"
                            :key="product.slug"
                            :href="route('products.show', product.slug)"
                            class="group/card rounded-2xl p-4 transition-colors hover:bg-neutral-100"
                        >
                            <span class="mb-3 grid h-14 place-items-center rounded-xl bg-neutral-100 transition-colors group-hover/card:bg-white">
                                <span v-if="product.slug === 'classic-oval'" class="h-7 w-11 rounded-[50%] border-[3px] border-neutral-900"></span>
                                <span v-else-if="product.slug === 'extended-size'" class="h-9 w-11 rounded-[30%_30%_40%_40%] border-[3px] border-neutral-900"></span>
                                <span v-else class="h-5 w-11 rounded-b-full border-x-[3px] border-b-[3px] border-neutral-900"></span>
                            </span>
                            <span class="block text-sm font-bold leading-tight">{{ product.name.replace(/^Soulensis\s+/, '').replace(/\s*\(.*\)$/, '') }}</span>
                            <span class="mt-1 block text-xs text-neutral-500">{{ product.correction_type === 'reading' ? 'Plus' : 'Minus' }}</span>
                        </Link>
                    </div>
                    <Link
                        :href="`${home}#catalog`"
                        class="group/all mt-2 flex items-center justify-between rounded-2xl bg-neutral-950 px-4 py-3 text-sm font-bold text-white"
                    >
                        {{ t('nav.all_lenses') }}
                        <ArrowRight class="h-4 w-4 transition-transform group-hover/all:translate-x-1" />
                    </Link>
                </NavDropdown>

                <Link :href="`${home}#guide`" class="nav-pill">{{ t('nav.guide') }}</Link>
                <Link :href="`${home}#reviews`" class="nav-pill">{{ t('nav.reviews') }}</Link>

                <NavDropdown :label="t('nav.help')">
                    <Link
                        v-for="link in helpLinks"
                        :key="link.label"
                        :href="link.href"
                        class="group/item flex items-center justify-between rounded-xl px-4 py-2.5 transition-colors hover:bg-neutral-100"
                    >
                        <span class="transition-transform duration-200 group-hover/item:translate-x-1">{{ link.label }}</span>
                        <ArrowUpRight class="h-4 w-4 opacity-0 transition-opacity group-hover/item:opacity-100" />
                    </Link>
                </NavDropdown>
            </nav>

            <div class="flex items-center gap-2">
                <LocaleSwitcher class="hidden sm:flex" />
                <button
                    type="button"
                    class="relative grid h-11 w-11 place-items-center rounded-full transition-all duration-200 hover:bg-neutral-950 hover:text-white active:scale-90"
                    :aria-label="t('nav.cart')"
                    @click="openCart"
                >
                    <ShoppingBag class="h-5 w-5" />
                    <span
                        v-if="cart?.items_count"
                        class="absolute -right-0.5 -top-0.5 grid h-5 min-w-5 place-items-center rounded-full bg-neutral-950 px-1 text-[10px] font-bold text-white ring-2 ring-white"
                        :class="{ 'badge-pop': bump }"
                        @animationend="bump = false"
                    >
                        {{ cart.items_count }}
                    </span>
                </button>
                <button
                    type="button"
                    class="grid h-11 w-11 place-items-center rounded-full transition-colors hover:bg-neutral-100 lg:hidden"
                    :aria-label="t('nav.menu')"
                    :aria-expanded="mobileOpen"
                    @click="mobileOpen = true"
                >
                    <Menu class="h-5 w-5" />
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <Teleport to="body">
            <Transition enter-active-class="transition-opacity duration-300" enter-from-class="opacity-0" leave-active-class="transition-opacity duration-200" leave-to-class="opacity-0">
                <div v-if="mobileOpen" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm lg:hidden" @click="mobileOpen = false"></div>
            </Transition>
            <Transition
                enter-active-class="transition-transform duration-300 ease-out"
                enter-from-class="translate-x-full"
                leave-active-class="transition-transform duration-200 ease-in"
                leave-to-class="translate-x-full"
            >
                <aside v-if="mobileOpen" class="fixed inset-y-0 right-0 z-50 flex w-[85%] max-w-sm flex-col bg-white lg:hidden" role="dialog" :aria-label="t('nav.menu')">
                    <div class="flex h-20 items-center justify-between px-5">
                        <LocaleSwitcher />
                        <button type="button" class="grid h-11 w-11 place-items-center rounded-full hover:bg-neutral-100" :aria-label="t('nav.close')" @click="mobileOpen = false">
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                    <nav class="flex-1 overflow-y-auto px-5 pb-8" @click="mobileOpen = false">
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-neutral-400">{{ t('nav.lenses') }}</p>
                        <Link
                            v-for="(product, index) in products"
                            :key="product.slug"
                            :href="route('products.show', product.slug)"
                            class="mobile-item flex items-center justify-between border-b border-neutral-100 py-4 text-xl font-bold"
                            :style="{ animationDelay: `${index * 60}ms` }"
                        >
                            {{ product.name.replace(/^Soulensis\s+/, '').replace(/\s*\(.*\)$/, '') }}
                            <ArrowRight class="h-5 w-5" />
                        </Link>
                        <p class="mb-2 mt-8 text-xs font-bold uppercase tracking-[0.18em] text-neutral-400">{{ t('nav.help') }}</p>
                        <Link
                            v-for="(link, index) in helpLinks"
                            :key="link.label"
                            :href="link.href"
                            class="mobile-item block py-3 text-lg font-medium"
                            :style="{ animationDelay: `${(products.length + index) * 60}ms` }"
                        >
                            {{ link.label }}
                        </Link>
                    </nav>
                </aside>
            </Transition>
        </Teleport>
    </header>
</template>

<style scoped>
/* Pill nav item: black fill grows in on hover / when its dropdown is open. */
:deep(.nav-pill) {
    position: relative;
    isolation: isolate;
    border-radius: 9999px;
    padding: 0.625rem 1.25rem;
    transition: color 0.25s ease;
}
:deep(.nav-pill)::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: -1;
    border-radius: inherit;
    background: var(--color-ink);
    transform: scale(0.6);
    opacity: 0;
    transition:
        transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1),
        opacity 0.2s ease;
}
:deep(.nav-pill:hover),
:deep(.nav-pill.is-active),
:deep(.nav-pill:focus-visible) {
    color: #fff;
}
:deep(.nav-pill:hover)::before,
:deep(.nav-pill.is-active)::before,
:deep(.nav-pill:focus-visible)::before {
    transform: scale(1);
    opacity: 1;
}

.badge-pop {
    animation: badge-pop 0.45s cubic-bezier(0.3, 1.6, 0.5, 1);
}
@keyframes badge-pop {
    0% { transform: scale(0.4); }
    60% { transform: scale(1.25); }
    100% { transform: scale(1); }
}

.mobile-item {
    animation: slide-in 0.4s ease-out both;
}
@keyframes slide-in {
    from { opacity: 0; transform: translateX(24px); }
    to { opacity: 1; transform: translateX(0); }
}

@media (prefers-reduced-motion: reduce) {
    .badge-pop,
    .mobile-item {
        animation: none;
    }
}
</style>
