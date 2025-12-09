<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Home" />

    <FrontendLayout>
        <div class="bg-indigo-600 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h1 class="text-5xl font-bold mb-4">Welcome to Our Website</h1>
                <p class="text-xl mb-8">Building great experiences with Laravel and Vue.</p>
                <Link :href="route('products')" class="bg-white text-indigo-600 px-6 py-3 rounded-full font-bold hover:bg-gray-100 transition">
                    View Our Products
                </Link>
            </div>
        </div>

        <div class="py-16 max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 bg-white rounded-lg shadow-md text-center">
                <h3 class="text-xl font-bold mb-2">Fast Performance</h3>
                <p class="text-gray-600">Powered by Inertia.js for a seamless SPA experience.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow-md text-center">
                <h3 class="text-xl font-bold mb-2">Modern Design</h3>
                <p class="text-gray-600">Styled efficiently using Tailwind CSS.</p>
            </div>
            <div class="p-6 bg-white rounded-lg shadow-md text-center">
                <h3 class="text-xl font-bold mb-2">Secure</h3>
                <p class="text-gray-600">Backed by the robust security of Laravel.</p>
            </div>
        </div>
    </FrontendLayout>
</template>