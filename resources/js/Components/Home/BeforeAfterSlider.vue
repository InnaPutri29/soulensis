<script setup>
import { ref } from 'vue';
import { useReveal } from '@/composables/useReveal';
import { useTranslation } from '@/composables/useTranslation';

/*
 * "Lihat Bedanya": drag a divider across an original SVG illustration of the view through sunglasses.
 * Left (Sebelum) is blurred; right (Sesudah) is sharp inside the stick-on lens outline.
 * Two scenes: distance (Classic Oval, minus) and near reading (Half-Moon, plus).
 */
const { t } = useTranslation();
const root = ref(null);
useReveal(root);

const scenes = [
    { key: 'distance', label: 'compare.scene_distance' },
    { key: 'reading', label: 'compare.scene_reading' },
];
const scene = ref('distance');

// Divider position in percent of the width.
const pos = ref(50);
const stage = ref(null);
let dragging = false;

function setFromEvent(event) {
    const rect = stage.value.getBoundingClientRect();
    const x = (event.touches?.[0]?.clientX ?? event.clientX) - rect.left;
    pos.value = Math.min(100, Math.max(0, (x / rect.width) * 100));
}

function start(event) {
    dragging = true;
    stage.value.setPointerCapture?.(event.pointerId);
    setFromEvent(event);
}
const move = (event) => dragging && setFromEvent(event);
const stop = () => (dragging = false);

// SVG viewBox is 800 wide; the divider in viewBox units.
const x = () => (pos.value / 100) * 800;
</script>

<template>
    <section ref="root" class="mx-auto grid max-w-7xl items-center gap-10 px-5 pb-20 pt-6 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:pb-28 lg:pt-8">
        <div class="reveal lg:col-span-5">
            <div class="max-w-xl">
                <p class="text-sm text-neutral-500">{{ t('compare.eyebrow') }}</p>
                <h2 class="mt-3 text-3xl font-semibold leading-[1.08] tracking-[-0.03em] sm:text-5xl">{{ t('compare.title') }}</h2>
                <p class="mt-4 text-neutral-600">{{ t('compare.subtitle') }}</p>
            </div>
            <div class="glass mt-8 inline-flex rounded-full p-1" role="tablist">
                <button
                    v-for="item in scenes"
                    :key="item.key"
                    type="button"
                    role="tab"
                    :aria-selected="scene === item.key"
                    class="rounded-full px-4 py-2 text-sm font-medium transition-colors"
                    :class="scene === item.key ? 'bg-ink text-white' : 'text-neutral-600 hover:text-ink'"
                    @click="scene = item.key; pos = 50"
                >
                    {{ t(item.label) }}
                </button>
            </div>

            <p class="mt-6 hidden text-sm text-neutral-500 lg:block">{{ t('compare.note') }}</p>
        </div>

        <div class="reveal lg:col-span-7">
        <div
            ref="stage"
            class="relative aspect-[4/3] cursor-ew-resize touch-pan-y select-none overflow-hidden rounded-[28px] bg-sky"
            @pointerdown="start"
            @pointermove="move"
            @pointerup="stop"
            @pointercancel="stop"
        >
            <svg viewBox="0 0 800 600" preserveAspectRatio="xMidYMid meet" class="absolute inset-0 h-full w-full" aria-hidden="true">
                <defs>
                    <filter id="ba-blur" x="-10%" y="-10%" width="120%" height="120%"><feGaussianBlur stdDeviation="7" /></filter>
                    <filter id="ba-soft" x="-10%" y="-10%" width="120%" height="120%"><feGaussianBlur stdDeviation="2.2" /></filter>
                    <clipPath id="ba-after"><rect :x="x()" y="0" :width="800 - x()" height="600" /></clipPath>

                    <!-- ===== Scene 1: open road, distance (minus) ===== -->
                    <linearGradient id="ba-sky" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#bcd3e6" />
                        <stop offset="1" stop-color="#eef2f4" />
                    </linearGradient>
                    <linearGradient id="ba-road" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#7d8287" />
                        <stop offset="1" stop-color="#4a4e53" />
                    </linearGradient>
                    <g id="ba-road-scene">
                        <rect width="800" height="600" fill="url(#ba-sky)" />
                        <circle cx="640" cy="120" r="70" fill="#fff7e0" opacity="0.7" />
                        <path d="M0 330 Q120 250 250 300 T520 280 T800 300 V360 H0Z" fill="#a9bba9" />
                        <path d="M0 350 Q160 300 300 340 T620 330 T800 345 V380 H0Z" fill="#8ea78c" />
                        <rect y="345" width="800" height="255" fill="#93a873" />
                        <polygon points="372,345 428,345 900,600 -100,600" fill="url(#ba-road)" />
                        <polygon points="376,345 380,345 60,600 20,600" fill="#f4f4f4" />
                        <polygon points="420,345 424,345 780,600 740,600" fill="#f4f4f4" />
                        <polygon points="398,352 402,352 404,372 396,372" fill="#f2d36b" />
                        <polygon points="396,392 404,392 408,430 392,430" fill="#f2d36b" />
                        <polygon points="393,470 407,470 414,540 386,540" fill="#f2d36b" />
                        <!-- trees -->
                        <g fill="#5f7d5a">
                            <circle cx="150" cy="320" r="34" /><rect x="146" y="330" width="8" height="40" fill="#6b5a46" />
                            <circle cx="250" cy="335" r="20" /><rect x="247" y="342" width="6" height="22" fill="#6b5a46" />
                            <circle cx="315" cy="340" r="11" />
                            <circle cx="690" cy="310" r="42" /><rect x="686" y="325" width="9" height="50" fill="#6b5a46" />
                            <circle cx="480" cy="338" r="10" />
                        </g>
                        <!-- distant car -->
                        <rect x="404" y="350" width="22" height="12" rx="3" fill="#2f3a46" />
                        <rect x="406" y="357" width="4" height="2" fill="#e5484d" /><rect x="420" y="357" width="4" height="2" fill="#e5484d" />
                        <!-- road sign -->
                        <rect x="548" y="268" width="6" height="92" fill="#8b9096" />
                        <rect x="628" y="268" width="6" height="92" fill="#8b9096" />
                        <rect x="512" y="196" width="160" height="84" rx="8" fill="#1f6b45" stroke="#f4f4f4" stroke-width="3" />
                        <text x="592" y="230" text-anchor="middle" fill="#fff" font-family="Instrument Sans, sans-serif" font-weight="700" font-size="22" letter-spacing="1">SOULENSIS</text>
                        <text x="592" y="262" text-anchor="middle" fill="#fff" font-family="Instrument Sans, sans-serif" font-weight="600" font-size="20">2 KM →</text>
                        <!-- small far sign -->
                        <rect x="300" y="316" width="3" height="30" fill="#8b9096" />
                        <rect x="282" y="300" width="40" height="18" rx="3" fill="#1f6b45" />
                        <text x="302" y="313" text-anchor="middle" fill="#fff" font-family="Instrument Sans, sans-serif" font-weight="700" font-size="9">ID 12</text>
                    </g>
                    <!-- Classic Oval stick-on lens -->
                    <path id="ba-oval" d="M430 212 C470 150 650 140 720 190 C770 228 760 330 700 372 C630 420 470 410 432 352 C405 312 405 250 430 212Z" />

                    <!-- ===== Scene 2: café table, reading (plus) ===== -->
                    <linearGradient id="ba-wall" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#e9e4dc" />
                        <stop offset="1" stop-color="#d9d0c3" />
                    </linearGradient>
                    <g id="ba-cafe-back">
                        <rect width="800" height="600" fill="url(#ba-wall)" />
                        <rect x="560" y="60" width="180" height="130" rx="6" fill="#c7b9a6" />
                        <rect x="575" y="75" width="150" height="100" rx="4" fill="#a7b8a3" />
                        <circle cx="120" cy="150" r="46" fill="#ccc0ae" />
                        <rect y="300" width="800" height="300" fill="#b89a76" />
                        <rect y="300" width="800" height="8" fill="#a58866" />
                        <ellipse cx="660" cy="360" rx="62" ry="18" fill="#efe9e1" />
                        <rect x="618" y="300" width="84" height="62" rx="10" fill="#f6f3ee" />
                        <path d="M702 316 q30 4 24 26 q-6 14 -24 12" fill="none" stroke="#f6f3ee" stroke-width="8" />
                        <ellipse cx="660" cy="302" rx="42" ry="10" fill="#6b4a33" />
                    </g>
                    <g id="ba-cafe-near">
                        <!-- menu card -->
                        <g transform="rotate(-8 190 430)">
                            <rect x="70" y="330" width="230" height="250" rx="10" fill="#fbfaf7" />
                            <text x="185" y="372" text-anchor="middle" fill="#111" font-family="Instrument Sans, sans-serif" font-weight="700" font-size="22" letter-spacing="3">MENU</text>
                            <g fill="#333" font-family="Instrument Sans, sans-serif" font-size="15">
                                <text x="92" y="410">Kopi Susu</text><text x="278" y="410" text-anchor="end">25K</text>
                                <text x="92" y="440">Matcha Latte</text><text x="278" y="440" text-anchor="end">32K</text>
                                <text x="92" y="470">Teh Tarik</text><text x="278" y="470" text-anchor="end">22K</text>
                                <text x="92" y="500">Croissant</text><text x="278" y="500" text-anchor="end">28K</text>
                                <text x="92" y="530">Roti Bakar</text><text x="278" y="530" text-anchor="end">24K</text>
                            </g>
                        </g>
                        <!-- phone -->
                        <g transform="rotate(6 500 470)">
                            <rect x="400" y="320" width="190" height="330" rx="28" fill="#151515" />
                            <rect x="412" y="334" width="166" height="302" rx="20" fill="#fdfdfd" />
                            <rect x="470" y="342" width="50" height="10" rx="5" fill="#151515" />
                            <text x="428" y="384" fill="#111" font-family="Instrument Sans, sans-serif" font-weight="700" font-size="16">Pesanan</text>
                            <rect x="426" y="396" width="138" height="54" rx="12" fill="#eef1f4" />
                            <text x="436" y="418" fill="#333" font-family="Instrument Sans, sans-serif" font-size="12">Lensa kamu sudah</text>
                            <text x="436" y="436" fill="#333" font-family="Instrument Sans, sans-serif" font-size="12">dikirim hari ini 📦</text>
                            <rect x="426" y="460" width="138" height="54" rx="12" fill="#111" />
                            <text x="436" y="482" fill="#fff" font-family="Instrument Sans, sans-serif" font-size="12">Resi: JNE0012345</text>
                            <text x="436" y="500" fill="#fff" font-family="Instrument Sans, sans-serif" font-size="12">Tiba 2–3 hari</text>
                            <rect x="426" y="526" width="96" height="10" rx="5" fill="#d8dde2" />
                            <rect x="426" y="544" width="120" height="10" rx="5" fill="#d8dde2" />
                        </g>
                    </g>
                    <!-- Half-Moon stick-on lens (lower part of the eyewear lens) -->
                    <path id="ba-half" d="M150 372 C300 352 560 352 700 372 C690 470 600 540 430 548 C260 545 165 480 150 372Z" />

                    <!-- Sunglasses frame, seen from behind: everything except the big lens opening. -->
                    <path id="ba-frame" fill-rule="evenodd" d="M0 0H800V600H0Z M96 96 C250 60 560 58 712 92 C790 110 792 190 780 280 C764 420 700 540 520 568 C400 584 270 580 180 548 C80 512 48 400 52 260 C54 160 60 108 96 96Z" />
                    <clipPath id="ba-clip-oval"><use href="#ba-oval" /></clipPath>
                    <clipPath id="ba-clip-half"><use href="#ba-half" /></clipPath>
                </defs>

                <!-- Scene: distance -->
                <template v-if="scene === 'distance'">
                    <use href="#ba-road-scene" filter="url(#ba-blur)" />
                    <g clip-path="url(#ba-after)">
                        <g clip-path="url(#ba-clip-oval)"><use href="#ba-road-scene" /></g>
                        <use href="#ba-oval" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.85)" stroke-width="2.5" />
                    </g>
                </template>

                <!-- Scene: reading -->
                <template v-else>
                    <use href="#ba-cafe-back" filter="url(#ba-soft)" />
                    <use href="#ba-cafe-near" filter="url(#ba-blur)" />
                    <g clip-path="url(#ba-after)">
                        <g clip-path="url(#ba-clip-half)"><use href="#ba-cafe-near" /></g>
                        <use href="#ba-half" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.9)" stroke-width="2.5" />
                    </g>
                </template>

                <!-- Light lens tint + frame -->
                <rect width="800" height="600" fill="#1d2a33" opacity="0.08" />
                <use href="#ba-frame" fill="#121212" opacity="0.94" />
                <use href="#ba-frame" fill="none" stroke="#3a3a3a" stroke-width="3" />

                <!-- Divider -->
                <line :x1="x()" :x2="x()" y1="0" y2="600" stroke="#fff" stroke-width="3" />
            </svg>

            <span class="pointer-events-none absolute left-4 top-4 rounded-full bg-ink px-3 py-1.5 text-xs font-semibold text-white">{{ t('compare.before') }}</span>
            <span class="pointer-events-none absolute right-4 top-4 rounded-full bg-ink px-3 py-1.5 text-xs font-semibold text-white">{{ t('compare.after') }}</span>

            <!-- Handle -->
            <span
                class="glass-chip pointer-events-none absolute top-1/2 grid h-14 w-14 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full ring-2 ring-white"
                :style="{ left: `${pos}%` }"
            >
                <svg viewBox="0 0 24 24" class="h-6 w-6 text-white drop-shadow" fill="currentColor" aria-hidden="true">
                    <path d="M9 7 4 12l5 5V7Zm6 0v10l5-5-5-5Z" />
                </svg>
            </span>

            <!-- Keyboard / screen-reader control -->
            <input
                v-model.number="pos"
                type="range"
                min="0"
                max="100"
                step="1"
                class="absolute inset-0 h-full w-full cursor-ew-resize opacity-0"
                :aria-label="t('compare.drag')"
                @pointerdown.stop="start"
            />
        </div>

        <p class="mt-4 text-sm text-neutral-500 lg:hidden">{{ t('compare.note') }}</p>
        </div>
    </section>
</template>
