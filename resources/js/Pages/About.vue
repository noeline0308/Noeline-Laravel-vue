<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="About Us" />
    <FrontendLayout>
        <div class="max-w-7xl mx-auto py-12 px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">About Us</h1>
            <div class="bg-white p-8 rounded-lg shadow-sm">
                <p class="text-gray-700 leading-relaxed mb-4">
                    We are a team of developers passionate about building modern web applications.
                    This website is a demonstration of using Laravel 12 with Vue 3.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Our mission is to simplify web development and provide clean, maintainable code structures.
                </p>
            </div>
        </div>
    </FrontendLayout>
</template>