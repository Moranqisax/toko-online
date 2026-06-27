<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const auth = computed(() => page.props.auth?.user);
const flash = computed(() => page.props.flash);
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white shadow border-b">
            <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
                <Link href="/" class="font-bold text-xl text-blue-600">
                    🛍 Toko Online
                </Link>

                <div class="flex items-center gap-4">
                    <Link href="/" class="text-gray-600 hover:text-blue-600">
                        Home
                    </Link>

                    <template v-if="auth">
                        <template v-if="auth.role === 'buyer'">
                            <Link href="/dashboard" class="text-gray-600 hover:text-blue-600">
                                Dashboard Buyer
                            </Link>
                        </template>

                        <template v-if="auth.role === 'seller'">
                            <Link href="/seller/dashboard" class="text-gray-600 hover:text-blue-600">
                                Dashboard Seller
                            </Link>
                        </template>

                        <template v-if="auth.role === 'admin'">
                            <Link href="/admin/dashboard" class="text-gray-600 hover:text-blue-600">
                                Dashboard Admin
                            </Link>
                        </template>

                        <span class="text-sm text-gray-500">
                            {{ auth.name }} - {{ auth.role }}
                        </span>

                        <Link href="/logout" method="post" as="button" class="text-red-500">
                            Keluar
                        </Link>
                    </template>

                    <template v-else>
                        <Link href="/login" class="text-gray-600 hover:text-blue-600">
                            Login
                        </Link>
                        <Link href="/register" class="bg-blue-600 text-white px-4 py-2 rounded">
                            Register
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <div v-if="flash?.success" class="max-w-7xl mx-auto mt-4 bg-green-100 text-green-700 p-3 rounded">
            {{ flash.success }}
        </div>

        <div v-if="flash?.error" class="max-w-7xl mx-auto mt-4 bg-red-100 text-red-700 p-3 rounded">
            {{ flash.error }}
        </div>

        <main>
            <slot />
        </main>
    </div>
</template>