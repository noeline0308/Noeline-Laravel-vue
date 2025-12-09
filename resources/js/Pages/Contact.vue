<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Contact Us" />
    <FrontendLayout>
        <div class="max-w-7xl mx-auto py-12 px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Contact Us</h1>
            
            <div class="bg-white p-8 rounded-lg shadow-sm max-w-2xl">
                <form class="space-y-6">
                    <div>
                        <label class="block text-gray-700 mb-2">Your Name</label>
                        <input type="text" class="w-full border border-gray-300 p-2 rounded focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Email Address</label>
                        <input type="email" class="w-full border border-gray-300 p-2 rounded focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Message</label>
                        <textarea rows="4" class="w-full border border-gray-300 p-2 rounded focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>
                    <button class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Send Message</button>
                </form>
            </div>
        </div>
    </FrontendLayout>
</template>