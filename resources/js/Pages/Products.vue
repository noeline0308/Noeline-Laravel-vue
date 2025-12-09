<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Products" />
    <FrontendLayout>
        <div class="max-w-7xl mx-auto py-12 px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Our Products</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 border rounded shadow-sm">
                    <h2 class="text-xl font-bold mb-2">Starter Kit Basic</h2>
                    <p class="text-gray-600 mb-4">Perfect for small websites.</p>
                    <span class="text-indigo-600 font-bold">$29</span>
                </div>
                <div class="bg-white p-6 border rounded shadow-sm">
                    <h2 class="text-xl font-bold mb-2">Starter Kit Pro</h2>
                    <p class="text-gray-600 mb-4">For enterprise applications.</p>
                    <span class="text-indigo-600 font-bold">$99</span>
                </div>
            </div>
        </div>
    </FrontendLayout>
</template>