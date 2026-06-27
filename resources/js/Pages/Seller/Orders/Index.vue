<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineProps({
    orders: Object
})

const rupiah = (n) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(n)

const badgeClass = (status) => ({
    pending: 'bg-yellow-100 text-yellow-700',
    paid: 'bg-blue-100 text-blue-700',
    processing: 'bg-purple-100 text-purple-700',
    shipped: 'bg-teal-100 text-teal-700',
    delivered: 'bg-green-100 text-green-700',
}[status] || 'bg-gray-100 text-gray-700')
</script>

<template>
    <AppLayout>
        <Head title="Pesanan Masuk" />

        <div class="max-w-6xl mx-auto px-4 py-8">
            <h1 class="text-2xl font-bold mb-6">
                📦 Pesanan Masuk
            </h1>

            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Order</th>
                            <th class="px-4 py-3 text-left">Buyer</th>
                            <th class="px-4 py-3 text-left">Total</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="order in orders.data"
                            :key="order.id"
                            class="border-t"
                        >
                            <td class="px-4 py-3">
                                {{ order.order_number }}
                            </td>

                            <td class="px-4 py-3">
                                {{ order.buyer?.name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ rupiah(order.total_amount) }}
                            </td>

                            <td class="px-4 py-3">
                                <span
                                    :class="[
                                        badgeClass(order.status),
                                        'px-3 py-1 rounded-full text-xs'
                                    ]"
                                >
                                    {{ order.status }}
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                <Link
                                    :href="route('seller.orders.show', order.id)"
                                    class="text-blue-600 hover:underline"
                                >
                                    Detail
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>