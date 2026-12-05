import { router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// Shared across components so the header button and the drawer stay in sync.
const isOpen = ref(false);

/**
 * Global cart state (shared Inertia prop `cart`) and drawer controls.
 */
export function useCart() {
    const page = usePage();
    const cart = computed(() => page.props.cart);

    const options = { preserveScroll: true, preserveState: true };

    return {
        cart,
        isOpen,
        open: () => (isOpen.value = true),
        close: () => (isOpen.value = false),
        addItem: (payload, visitOptions = {}) => router.post(route('cart.items.store'), payload, { ...options, ...visitOptions }),
        updateQuantity: (itemId, quantity, visitOptions = {}) =>
            router.patch(route('cart.items.update', itemId), { quantity }, { ...options, ...visitOptions }),
        removeItem: (itemId, visitOptions = {}) => router.delete(route('cart.items.destroy', itemId), { ...options, ...visitOptions }),
        applyVoucher: (code) => router.post(route('cart.voucher.apply'), { code }, options),
        removeVoucher: () => router.delete(route('cart.voucher.remove'), options),
    };
}
