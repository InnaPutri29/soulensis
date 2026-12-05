<script setup>
import { Head } from '@inertiajs/vue3';
import { ArrowRight, Glasses, Search, ShieldCheck, ShoppingBag, Droplets } from '@lucide/vue';

const products = [
    {
        name: 'Classic Oval',
        category: 'Myopia / Minus',
        price: 'Rp149.000',
        shape: 'oval',
        tag: 'Best seller',
    },
    {
        name: 'Extended Size',
        category: 'Myopia / Wide Coverage',
        price: 'Rp169.000',
        shape: 'extended',
        tag: 'Wide coverage',
    },
    {
        name: 'Half-Moon Reading',
        category: 'Reading / Plus',
        price: 'Rp139.000',
        shape: 'half',
        tag: 'Near vision',
    },
];
</script>

<template>
    <Head title="Soulensis — Stick-On Corrective Lenses" />

    <div class="min-h-screen bg-neutral-50 text-neutral-950">
        <header class="sticky top-0 z-50 border-b border-neutral-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 lg:px-8">
                <a href="/" class="flex items-center gap-3" aria-label="Soulensis homepage">
                    <img src="/images/logo.jpeg" alt="Soulensis" class="h-9 w-9 rounded-full object-cover" />
                    <span class="text-base font-bold tracking-[0.14em]">SOULENSIS</span>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-medium md:flex" aria-label="Primary navigation">
                    <a href="#catalog" class="transition-colors hover:text-neutral-500">Lensa</a>
                    <a href="#how-it-works" class="transition-colors hover:text-neutral-500">Cara Pakai</a>
                    <a href="#reviews" class="transition-colors hover:text-neutral-500">Ulasan</a>
                </nav>

                <div class="flex items-center gap-1">
                    <button type="button" class="grid h-10 w-10 place-items-center transition-colors hover:bg-neutral-100" aria-label="Cari">
                        <Search class="h-5 w-5" />
                    </button>
                    <button type="button" class="relative grid h-10 w-10 place-items-center transition-colors hover:bg-neutral-100" aria-label="Keranjang">
                        <ShoppingBag class="h-5 w-5" />
                        <span class="absolute right-1 top-1 h-2 w-2 rounded-full bg-neutral-950"></span>
                    </button>
                </div>
            </div>
        </header>

        <main>
            <section class="border-b border-neutral-200 bg-white">
                <div class="mx-auto grid min-h-[610px] max-w-7xl lg:grid-cols-[1fr_0.92fr]">
                    <div class="flex flex-col justify-center px-5 py-16 lg:px-8 lg:py-20">
                        <p class="mb-5 text-xs font-bold uppercase tracking-[0.22em] text-neutral-500">
                            Stick-On corrective lenses
                        </p>
                        <h1 class="max-w-2xl text-5xl font-bold leading-[0.98] tracking-tight sm:text-6xl lg:text-[82px]">
                            Vision, fitted<br />to your frame.
                        </h1>
                        <p class="mt-7 max-w-lg text-base leading-7 text-neutral-600 sm:text-lg">
                            Lensa korektif silikon yang menempel pada kacamata non-resep hanya dengan air. Praktis, reusable, dan dapat dipilih per mata.
                        </p>
                        <div class="mt-9 flex flex-wrap gap-3">
                            <a href="#catalog" class="inline-flex h-12 items-center gap-3 bg-neutral-950 px-6 text-sm font-bold text-white transition-colors hover:bg-neutral-700">
                                Belanja lensa
                                <ArrowRight class="h-4 w-4" />
                            </a>
                            <a href="#how-it-works" class="inline-flex h-12 items-center border border-neutral-300 px-6 text-sm font-bold transition-colors hover:border-neutral-950">
                                Cara pemasangan
                            </a>
                        </div>
                    </div>

                    <div class="relative min-h-[430px] overflow-hidden border-t border-neutral-200 bg-neutral-100 lg:min-h-0 lg:border-l lg:border-t-0">
                        <div class="absolute inset-0 opacity-30 [background-image:linear-gradient(to_right,#d4d4d4_1px,transparent_1px),linear-gradient(to_bottom,#d4d4d4_1px,transparent_1px)] [background-size:32px_32px]"></div>
                        <div class="absolute left-1/2 top-1/2 h-[280px] w-[280px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-neutral-300 sm:h-[360px] sm:w-[360px]"></div>
                        <div class="absolute left-1/2 top-1/2 flex w-[390px] -translate-x-1/2 -translate-y-1/2 items-center justify-center sm:w-[520px]">
                            <div class="relative h-[160px] w-full sm:h-[210px]">
                                <div class="absolute left-0 top-1/2 h-[150px] w-[178px] -translate-y-1/2 rounded-[48%_48%_44%_44%] border-[12px] border-neutral-950 sm:h-[200px] sm:w-[230px]">
                                    <div class="absolute inset-2 rounded-[48%] bg-white/65 shadow-[inset_0_0_25px_rgba(0,0,0,.12)]"></div>
                                </div>
                                <div class="absolute right-0 top-1/2 h-[150px] w-[178px] -translate-y-1/2 rounded-[48%_48%_44%_44%] border-[12px] border-neutral-950 sm:h-[200px] sm:w-[230px]">
                                    <div class="absolute inset-2 rounded-[48%] bg-white/65 shadow-[inset_0_0_25px_rgba(0,0,0,.12)]"></div>
                                </div>
                                <div class="absolute left-1/2 top-1/2 h-[18px] w-[58px] -translate-x-1/2 -translate-y-1/2 border-t-[10px] border-neutral-950"></div>
                            </div>
                        </div>
                        <div class="absolute bottom-5 left-5 border-l-2 border-neutral-950 pl-3 text-xs font-bold uppercase tracking-[0.16em]">
                            No glue · No residue
                        </div>
                    </div>
                </div>
            </section>

            <section id="catalog" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
                <div class="mb-9 flex items-end justify-between">
                    <div>
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">Katalog</p>
                        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Pilih lensa Anda</h2>
                    </div>
                    <a href="#" class="hidden items-center gap-2 text-sm font-bold sm:flex">
                        Semua produk <ArrowRight class="h-4 w-4" />
                    </a>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    <article v-for="product in products" :key="product.name" class="group border border-neutral-200 bg-white">
                        <div class="relative aspect-[4/3] overflow-hidden bg-neutral-100">
                            <span class="absolute left-4 top-4 z-10 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em]">
                                {{ product.tag }}
                            </span>
                            <div class="absolute inset-0 grid place-items-center transition-transform duration-500 group-hover:scale-[1.04]">
                                <div v-if="product.shape === 'oval'" class="h-36 w-56 rotate-[-8deg] rounded-[50%] border-[10px] border-neutral-900 shadow-[inset_0_0_20px_rgba(0,0,0,.12)]"></div>
                                <div v-else-if="product.shape === 'extended'" class="h-44 w-60 rotate-[-4deg] rounded-[28%_28%_38%_38%] border-[10px] border-neutral-900 shadow-[inset_0_0_20px_rgba(0,0,0,.12)]"></div>
                                <div v-else class="h-24 w-60 rotate-[-3deg] rounded-b-[100%] rounded-t-none border-b-[10px] border-l-[10px] border-r-[10px] border-neutral-900"></div>
                            </div>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-medium text-neutral-500">{{ product.category }}</p>
                            <h3 class="mt-1 text-xl font-bold">{{ product.name }}</h3>
                            <div class="mt-5 flex items-center justify-between border-t border-neutral-200 pt-4">
                                <span class="text-sm font-bold">{{ product.price }}</span>
                                <button type="button" class="grid h-10 w-10 place-items-center bg-neutral-950 text-white transition-colors hover:bg-neutral-700" aria-label="Tambah {{ product.name }} ke keranjang">
                                    <ShoppingBag class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <section id="how-it-works" class="border-y border-neutral-200 bg-white">
                <div class="mx-auto grid max-w-7xl lg:grid-cols-3">
                    <div class="border-b border-neutral-200 p-7 lg:border-b-0 lg:border-r lg:p-10">
                        <Droplets class="mb-8 h-6 w-6" />
                        <p class="mb-2 text-xs font-bold text-neutral-400">01</p>
                        <h3 class="text-xl font-bold">Bersihkan</h3>
                        <p class="mt-3 text-sm leading-6 text-neutral-600">Basahi permukaan dalam kacamata dengan air bersih.</p>
                    </div>
                    <div class="border-b border-neutral-200 p-7 lg:border-b-0 lg:border-r lg:p-10">
                        <Glasses class="mb-8 h-6 w-6" />
                        <p class="mb-2 text-xs font-bold text-neutral-400">02</p>
                        <h3 class="text-xl font-bold">Tempelkan</h3>
                        <p class="mt-3 text-sm leading-6 text-neutral-600">Paskan lensa tepat di depan pupil, kiri dan kanan terpisah.</p>
                    </div>
                    <div class="p-7 lg:p-10">
                        <ShieldCheck class="mb-8 h-6 w-6" />
                        <p class="mb-2 text-xs font-bold text-neutral-400">03</p>
                        <h3 class="text-xl font-bold">Gunakan</h3>
                        <p class="mt-3 text-sm leading-6 text-neutral-600">Tekan perlahan untuk mengeluarkan gelembung dan siap dipakai.</p>
                    </div>
                </div>
            </section>

            <section id="reviews" class="mx-auto max-w-7xl px-5 py-16 lg:px-8 lg:py-24">
                <div class="grid items-center gap-10 lg:grid-cols-[0.7fr_1.3fr]">
                    <div>
                        <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-neutral-500">Pengguna Soulensis</p>
                        <h2 class="text-4xl font-bold leading-tight tracking-tight">Jelas dilihat.<br />Nyaman dipakai.</h2>
                    </div>
                    <blockquote class="border-l-2 border-neutral-950 pl-6 sm:pl-8">
                        <p class="text-xl leading-8 sm:text-2xl">
                            “Mata kiri -1.50 dan kanan -2.00 bisa pilih beda dioptri langsung. Praktis banget pindah-pindah ke frame fashion non-resep.”
                        </p>
                        <footer class="mt-5 text-sm font-bold">Nadia Kusuma · Verified buyer</footer>
                    </blockquote>
                </div>
            </section>
        </main>

        <footer class="border-t border-neutral-200 bg-neutral-950 text-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                <div class="flex items-center gap-3">
                    <img src="/images/logo.jpeg" alt="" class="h-8 w-8 rounded-full object-cover grayscale" />
                    <span class="text-sm font-bold tracking-[0.14em]">SOULENSIS</span>
                </div>
                <p class="text-xs text-neutral-400">© 2026 Soulensis. Stick-On Corrective Lenses.</p>
            </div>
        </footer>
    </div>
</template>
