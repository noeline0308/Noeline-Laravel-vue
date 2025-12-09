<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <Link :href="route('home')" class="text-xl font-bold text-indigo-600">
                            MyWebsite
                        </Link>
                    </div>

                    <div class="flex items-center space-x-8">
                        <Link :href="route('home')" class="text-gray-700 hover:text-indigo-600 font-medium">
                            Home
                        </Link>
                        <Link :href="route('products')" class="text-gray-700 hover:text-indigo-600 font-medium">
                            Products
                        </Link>
                        <Link :href="route('about')" class="text-gray-700 hover:text-indigo-600 font-medium">
                            About Us
                        </Link>
                        <Link :href="route('contact')" class="text-gray-700 hover:text-indigo-600 font-medium">
                            Contact
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <slot />
        </main>

        <footer class="bg-gray-800 text-white py-6 mt-12">
            <div class="max-w-7xl mx-auto text-center">
                <p>&copy; 2024 MyWebsite. All rights reserved.</p>
            </div>
        </footer>
    </div>
</template>