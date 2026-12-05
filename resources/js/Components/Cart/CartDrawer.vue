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
</script>

<template>
    <Teleport to="body">
        <div v-if="isOpen" class="fixed inset-0 z-50 flex justify-end">
            <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="close"></div>

            <aside class="relative flex h-full w-full max-w-md flex-col bg-white sm:m-3 sm:h-[calc(100%-1.5rem)] sm:rounded-[22px]" role="dialog" :aria-label="t('cart.title')">
                <div class="flex h-16 items-center justify-between border-b border-neutral-200 px-5">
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
                    <ul class="flex-1 divide-y divide-neutral-200 overflow-y-auto">
                        <li v-for="item in cart.items" :key="item.id" class="flex gap-4 p-5">
                            <img :src="item.image" alt="" class="h-20 w-20 rounded-xl bg-sky object-cover" />
                            <div class="flex-1">
                                <p class="text-sm font-semibold">{{ item.product_name }}</p>
                                <p class="mt-1 text-xs text-neutral-500">
                                    {{ t('cart.left') }} {{ item.left_diopter_label }} · {{ t('cart.right') }} {{ item.right_diopter_label }}
                                </p>
                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center rounded-full border border-neutral-200">
                                        <button type="button" class="grid h-8 w-8 place-items-center" aria-label="-" @click="updateQuantity(item.id, item.quantity - 1)"><Minus class="h-3 w-3" /></button>
                                        <span class="w-8 text-center text-sm">{{ item.quantity }}</span>
                                        <button type="button" class="grid h-8 w-8 place-items-center" aria-label="+" @click="updateQuantity(item.id, item.quantity + 1)"><Plus class="h-3 w-3" /></button>
                                    </div>
                                    <span class="text-sm font-bold">{{ formatRupiah(item.line_total) }}</span>
                                </div>
                            </div>
                            <button type="button" class="self-start text-neutral-400 hover:text-neutral-950" :aria-label="t('cart.remove')" @click="removeItem(item.id)">
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </li>
                    </ul>

                    <div class="space-y-3 border-t border-neutral-200 p-5">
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
