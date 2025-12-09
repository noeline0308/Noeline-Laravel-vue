    <script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Home" />

    <AppLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <h1 class="text-4xl font-bold mb-4">Welcome to Our Website</h1>
                    <p class="text-lg text-gray-700 mb-6">
                        We build high-quality solutions for your digital needs.
                    </p>
                    <Link :href="route('products')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-500">
                        View Our Services
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>