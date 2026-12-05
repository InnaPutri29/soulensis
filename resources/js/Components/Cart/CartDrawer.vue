<script setup>
import { Link } from '@inertiajs/vue3';
import { Minus, Plus, Trash2, X } from '@lucide/vue';
import { ref } from 'vue';
import { useCart } from '@/composables/useCart';
import { formatRupiah } from '@/composables/useCurrency';
import { useTranslation } from '@/composables/useTranslation';

const { t } = useTranslation();
const { cart, isOpen, close, updateQuantity, removeItem, applyVoucher, removeVoucher } = useCart();
const voucherCode = ref('');

// Optimistic quantities + per-item busy flag, so taps feel instant even on a slow connection.
const pendingQty = ref({});
const busy = ref({});
const error = ref('');

const qtyOf = (item) => pendingQty.value[item.id] ?? item.quantity;

function changeQty(item, delta) {
    const next = qtyOf(item) + delta;
    if (next < 1 || next > 50 || busy.value[item.id]) return;
    error.value = '';
    pendingQty.value = { ...pendingQty.value, [item.id]: next };
    busy.value = { ...busy.value, [item.id]: true };
    updateQuantity(item.id, next, {
        onError: (errors) => (error.value = Object.values(errors)[0] ?? t('cart.update_failed')),
        onFinish: () => {
            const { [item.id]: _q, ...restQty } = pendingQty.value;
            const { [item.id]: _b, ...restBusy } = busy.value;
            pendingQty.value = restQty;
            busy.value = restBusy;
        },
    });
}

function remove(item) {
    busy.value = { ...busy.value, [item.id]: true };
    removeItem(item.id, { onFinish: () => (busy.value = { ...busy.value, [item.id]: false }) });
}
</script>

<template>
    <Teleport to="body">
        <div v-if="isOpen" class="fixed inset-0 z-50 flex justify-end">
            <div class="absolute inset-0 bg-black/25" @click="close"></div>

            <aside class="glass-strong relative flex h-full w-full max-w-md flex-col sm:m-3 sm:h-[calc(100%-1.5rem)] sm:rounded-[26px]" role="dialog" :aria-label="t('cart.title')">
                <div class="flex h-16 items-center justify-between border-b border-black/5 px-5">
                    <h2 class="text-lg font-semibold">{{ t('cart.title') }}</h2>
                    <button type="button" class="grid h-10 w-10 place-items-center rounded-full hover:bg-neutral-100" aria-label="Close" @click="close">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div v-if="!cart?.items?.length" class="flex flex-1 flex-col items-center justify-center gap-4 p-8 text-center">
                    <p class="text-neutral-500">{{ t('cart.empty') }}</p>
                    <Link :href="route('home') + '#catalog'" class="rounded-full bg-ink px-6 py-3 text-sm font-semibold text-white" @click="close">{{ t('cart.browse') }}</Link>
                </div>

                <template v-else>
                    <ul class="flex-1 divide-y divide-black/5 overflow-y-auto">
                        <li v-if="error" class="px-5 py-3 text-sm text-red-600" role="alert">{{ error }}</li>
                        <li v-for="item in cart.items" :key="item.id" class="flex gap-4 p-5 transition-opacity" :class="{ 'opacity-60': busy[item.id] }">
                            <img :src="item.image" alt="" class="h-20 w-20 rounded-xl bg-sky object-cover" />
                            <div class="flex-1">
                                <p class="text-sm font-semibold">{{ item.product_name }}</p>
                                <p class="mt-1 text-xs text-neutral-500">
                                    {{ t('cart.left') }} {{ item.left_diopter_label }} · {{ t('cart.right') }} {{ item.right_diopter_label }}
                                </p>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center rounded-full border border-black/10 bg-white/60">
                                        <button type="button" class="grid h-10 w-10 place-items-center rounded-full transition active:scale-90 active:bg-neutral-100 disabled:opacity-30" aria-label="-" :disabled="qtyOf(item) <= 1" @click="changeQty(item, -1)"><Minus class="h-3.5 w-3.5" /></button>
                                        <span class="w-7 text-center text-sm font-semibold tabular-nums">{{ qtyOf(item) }}</span>
                                        <button type="button" class="grid h-10 w-10 place-items-center rounded-full transition active:scale-90 active:bg-neutral-100 disabled:opacity-30" aria-label="+" :disabled="qtyOf(item) >= 50" @click="changeQty(item, 1)"><Plus class="h-3.5 w-3.5" /></button>
                                    </div>
                                    <span class="text-sm font-bold">{{ formatRupiah(item.line_total) }}</span>
                                </div>
                            </div>
                            <button type="button" class="self-start text-neutral-400 hover:text-neutral-950" :aria-label="t('cart.remove')" @click="remove(item)">
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </li>
                    </ul>

                    <div class="space-y-3 border-t border-black/5 p-5">
                        <form v-if="!cart.voucher" class="flex gap-2" @submit.prevent="applyVoucher(voucherCode)">
                            <input v-model="voucherCode" type="text" :placeholder="t('cart.voucher_placeholder')" class="h-11 flex-1 rounded-full border border-neutral-200 px-4 text-sm uppercase outline-none focus:border-ink" />
                            <button type="submit" class="h-11 rounded-full bg-ink px-5 text-sm font-semibold text-white">{{ t('cart.apply') }}</button>
                        </form>
                        <div v-else class="flex items-center justify-between rounded-full bg-sky px-4 py-2 text-sm">
                            <span class="font-bold">{{ cart.voucher.code }}</span>
                            <button type="button" class="text-xs underline" @click="removeVoucher">{{ t('cart.remove') }}</button>
                        </div>

                        <dl class="space-y-1 text-sm">
                            <div class="flex justify-between"><dt>{{ t('cart.subtotal') }}</dt><dd>{{ formatRupiah(cart.subtotal) }}</dd></div>
                            <div v-if="cart.discount_amount" class="flex justify-between text-green-700"><dt>{{ t('cart.discount') }}</dt><dd>-{{ formatRupiah(cart.discount_amount) }}</dd></div>
                            <div class="flex justify-between text-base font-bold"><dt>{{ t('cart.total') }}</dt><dd>{{ formatRupiah(cart.total_after_discount) }}</dd></div>
                        </dl>

                        <Link :href="route('checkout.index')" class="flex h-13 w-full items-center justify-center rounded-full bg-ink py-4 text-sm font-semibold text-white" @click="close">
                            {{ t('cart.checkout_cta') }}
                        </Link>
                    </div>
                </template>
            </aside>
        </div>
    </Teleport>
</template>
