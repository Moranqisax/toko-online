<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

const props = defineProps({
    order: Object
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
    cancelled: 'bg-red-100 text-red-700',
}[status] || 'bg-gray-100 text-gray-700')
</script>

<template>
    <AppLayout>
        <Head :title="order.order_number" />

        <div class="max-w-4xl mx-auto px-4 py-8">
            <Link
                href="/seller/orders"
                class="text-gray-400 hover:text-gray-600 text-sm"
            >
                ← Kembali ke Pesanan Masuk
            </Link>

            <div class="flex justify-between items-center mt-3 mb-6">
                <h1 class="text-2xl font-bold font-mono">
                    {{ order.order_number }}
                </h1>

                <span
                    :class="[
                        badgeClass(order.status),
                        'px-4 py-2 rounded-full text-sm font-bold'
                    ]"
                >
                    {{ order.status }}
                </span>
            </div>

            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="font-bold mb-4">👤 Data Buyer</h2>

                <p>Nama: {{ order.buyer?.name }}</p>
                <p>Email: {{ order.buyer?.email }}</p>
                <p>Telepon: {{ order.phone }}</p>
                <p>Alamat: {{ order.shipping_address }}</p>

                <p v-if="order.notes" class="mt-2 text-gray-500">
                    Catatan: {{ order.notes }}
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="font-bold mb-4">📦 Item Pesanan</h2>

                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-right">Harga</th>
                            <th class="px-3 py-2 text-center">Qty</th>
                            <th class="px-3 py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="item in order.items"
                            :key="item.id"
                            class="border-b"
                        >
                            <td class="px-3 py-3">
                                {{ item.product_name }}
                            </td>

                            <td class="px-3 py-3 text-right">
                                {{ rupiah(item.price) }}
                            </td>

                            <td class="px-3 py-3 text-center">
                                {{ item.qty }}
                            </td>

                            <td class="px-3 py-3 text-right font-bold">
                                {{ rupiah(item.price * item.qty) }}
                            </td>
                        </tr>
                    </tbody>

                    <tfoot>
                        <tr class="bg-gray-50">
                            <td colspan="3" class="px-3 py-3 font-bold text-right">
                                Total
                            </td>

                            <td class="px-3 py-3 text-right font-bold text-teal-700 text-lg">
                                {{ rupiah(order.total_amount) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div
                v-if="order.status === 'paid'"
                class="bg-white rounded-xl shadow p-6 mb-6"
            >
                <h2 class="font-bold mb-4">💳 Bukti Pembayaran</h2>

                <img
                    v-if="order.payment_proof"
                    :src="'/storage/' + order.payment_proof"
                    class="w-64 rounded-xl border mb-4"
                />

                <div class="flex gap-3">
                    <Link
                        :href="route('seller.orders.verify', order.id)"
                        method="post"
                        as="button"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold"
                    >
                        ✅ Konfirmasi Pembayaran
                    </Link>

                    <Link
                        :href="route('seller.orders.reject', order.id)"
                        method="post"
                        as="button"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg font-bold"
                    >
                        ❌ Tolak Bukti Bayar
                    </Link>
                </div>
            </div>

            <div
                v-if="order.status === 'processing'"
                class="bg-white rounded-xl shadow p-6 mb-6"
            >
                <h2 class="font-bold mb-4">🚚 Pengiriman</h2>

                <p class="text-gray-600 mb-4">
                    Pesanan sudah dikonfirmasi dan siap dikirim.
                </p>

                <Link
                    :href="route('seller.orders.ship', order.id)"
                    method="post"
                    as="button"
                    class="bg-teal-600 text-white px-4 py-2 rounded-lg font-bold"
                >
                    🚚 Tandai Sudah Dikirim
                </Link>
            </div>
        </div>
    </AppLayout>
</template>