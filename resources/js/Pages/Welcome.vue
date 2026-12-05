<script setup>
import { Head } from '@inertiajs/vue3';
import { Glasses, ShieldCheck, Droplets } from '@lucide/vue';

defineProps({
    stack: Object,
});
</script>

<template>
    <Head title="Soulensis — Stick-On Corrective Lenses" />
    <div class="min-h-screen bg-white text-neutral-900 flex flex-col items-center justify-center p-6">
        <div class="max-w-lg w-full border border-neutral-200 rounded-2xl p-8 text-center shadow-sm">
            <img
                src="/images/logo.jpeg"
                alt="Soulensis"
                class="h-12 mx-auto mb-6 object-contain"
            />
            <h1 class="text-2xl font-bold tracking-tight mb-2">
                Soulensis E-Commerce Platform
            </h1>
            <p class="text-sm text-neutral-600 mb-6">
                Water-Activated Stick-On Corrective Lenses — Fase 1 Setup Ready.
            </p>
            <div class="grid grid-cols-3 gap-3 text-xs text-neutral-700 mb-6">
                <div class="border border-neutral-200 rounded-xl p-3 flex flex-col items-center gap-1.5">
                    <Droplets class="w-4 h-4" />
                    <span>Water-Activated</span>
                </div>
                <div class="border border-neutral-200 rounded-xl p-3 flex flex-col items-center gap-1.5">
                    <Glasses class="w-4 h-4" />
                    <span>SPH OS / OD</span>
                </div>
                <div class="border border-neutral-200 rounded-xl p-3 flex flex-col items-center gap-1.5">
                    <ShieldCheck class="w-4 h-4" />
                    <span>Reusable</span>
                </div>
            </div>
            <div class="text-xs text-neutral-500 bg-neutral-50 rounded-xl p-3 font-mono">
                Laravel {{ stack?.laravel }} • Vue {{ stack?.vue }} • Filament v5
            </div>
        </div>
    </div>
</template>
