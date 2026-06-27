<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    order: Object,
});

const form = useForm({
    payment_proof: null,
});

const previewUrl = ref(null);

const rupiah = (n) => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
}).format(n);

const onFileChange = (e) => {
    form.payment_proof = e.target.files[0];
    previewUrl.value = URL.createObjectURL(form.payment_proof);
};

const submit = () => {
    form.post(route('orders.payment.upload', props.order.id), {
        forceFormData: true,
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Upload Bukti Pembayaran" />

        <div class="max-w-xl mx-auto px-4 py-8">
            <Link href="/orders" class="text-gray-400 hover:text-gray-600 text-sm">
                ← Kembali ke Pesanan
            </Link>

            <h1 class="text-2xl font-bold mt-2 mb-6">
                💳 Upload Bukti Pembayaran
            </h1>

            <div class="bg-white rounded-xl shadow p-6 mb-4">
                <p class="font-mono text-sm text-gray-500">
                    {{ order.order_number }}
                </p>

                <p class="text-xl font-bold text-rose-600 mt-2">
                    Total: {{ rupiah(order.total_amount) }}
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="font-bold mb-4">Preview Bukti Bayar</h2>

                <img
                    v-if="previewUrl"
                    :src="previewUrl"
                    class="w-full max-w-xs rounded-xl mb-4 border"
                />

                <input
                    type="file"
                    accept="image/*"
                    @change="onFileChange"
                    class="block w-full border rounded-lg p-2"
                />

                <p v-if="form.errors.payment_proof" class="text-red-600 text-sm mt-2">
                    {{ form.errors.payment_proof }}
                </p>

                <button
                    @click="submit"
                    :disabled="!form.payment_proof || form.processing"
                    class="w-full bg-rose-600 text-white py-3 rounded-lg font-bold mt-4 disabled:opacity-50"
                >
                    {{ form.processing ? 'Mengirim...' : '📤 Kirim Bukti Pembayaran' }}
                </button>
            </div>
        </div>
    </AppLayout>
</template>