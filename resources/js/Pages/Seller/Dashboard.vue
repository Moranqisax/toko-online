<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <AppLayout>
        <Head title="Dashboard Seller" />

        <div class="max-w-7xl mx-auto px-4 py-10">
            <h1 class="text-3xl font-bold text-gray-800">
                Dashboard Seller
            </h1>
            <p class="text-green-600 mt-2">role: seller ✅</p>
        </div>
    </AppLayout>
</template>