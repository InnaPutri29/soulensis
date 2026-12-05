<script setup>
import { Head } from '@inertiajs/vue3';
import StorefrontLayout from '@/Layouts/StorefrontLayout.vue';
import HeroSection from '@/Components/Home/HeroSection.vue';
import MarqueeBand from '@/Components/Home/MarqueeBand.vue';
import CompatibilitySection from '@/Components/Home/CompatibilitySection.vue';
import BeforeAfterSlider from '@/Components/Home/BeforeAfterSlider.vue';
import LensShowcase from '@/Components/Home/LensShowcase.vue';
import InstallGuideTabs from '@/Components/Home/InstallGuideTabs.vue';
import ReviewsSection from '@/Components/Home/ReviewsSection.vue';
import FaqAccordion from '@/Components/Home/FaqAccordion.vue';
import InstagramFeed from '@/Components/Home/InstagramFeed.vue';

defineProps({
    products: { type: Array, default: () => [] },
    reviews: { type: Array, default: () => [] },
    faqs: { type: Array, default: () => [] },
    instagramPosts: { type: Array, default: () => [] },
});
</script>

<template>
    <Head title="Stick-On Corrective Lenses" />
    <StorefrontLayout>
        <HeroSection />
        <MarqueeBand />
        <CompatibilitySection />
        <BeforeAfterSlider />
        <LensShowcase :products="products" />
        <InstallGuideTabs />
        <ReviewsSection :reviews="reviews" />
        <FaqAccordion :faqs="faqs" />
        <InstagramFeed :posts="instagramPosts" />
    </StorefrontLayout>
</template>
