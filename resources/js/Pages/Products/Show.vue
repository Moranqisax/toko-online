<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, Head } from '@inertiajs/vue3';

const props = defineProps({
    product: Object,
    produkLain: Array,
});

const rupiah = (n) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(n);
</script>

<template>
    <AppLayout>
        <Head :title="product.name" />

        <div class="max-w-6xl mx-auto px-4 py-8">

            <nav class="text-sm text-gray-500 mb-6 flex gap-2">
                <Link href="/">Beranda</Link>
                <span>/</span>
                <Link href="/products">Katalog</Link>
                <span>/</span>
                <span>{{ product.name }}</span>
            </nav>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <div>
                    <img
                        :src="product.image ? '/storage/' + product.image : '/img/no-image.png'"
                        class="w-full rounded-2xl shadow-lg object-cover"
                    />
                </div>

                <div>
                    <div class="flex gap-2 flex-wrap mb-4">
                        <span
                            v-for="cat in product.categories"
                            :key="cat.id"
                            class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm"
                        >
                            {{ cat.icon }} {{ cat.name }}
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold">
                        {{ product.name }}
                    </h1>

                    <p class="text-4xl font-bold text-indigo-600 mt-3">
                        {{ rupiah(product.price) }}
                    </p>

                    <div class="flex gap-6 text-sm text-gray-500 mt-4">
                        <span>Stok: {{ product.stock }}</span>
                        <span>Dilihat: {{ product.views }}x</span>
                    </div>

                    <p class="text-gray-700 mt-6 leading-relaxed">
                        {{ product.description }}
                    </p>
                </div>
            </div>

            <section
                v-if="produkLain.length"
                class="mt-12"
            >
                <h2 class="text-2xl font-bold mb-6">
                    Produk Lain
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <Link
                        v-for="prod in produkLain"
                        :key="prod.id"
                        :href="route('products.show', prod.slug)"
                        class="bg-white border rounded-xl p-3 hover:shadow-md"
                    >
                        <img
                            :src="prod.image ? '/storage/' + prod.image : '/img/no-image.png'"
                            class="w-full h-32 object-cover rounded-lg mb-2"
                        />

                        <h3 class="text-sm font-semibold">
                            {{ prod.name }}
                        </h3>

                        <p class="text-indigo-600 font-bold text-sm">
                            {{ rupiah(prod.price) }}
                        </p>
                    </Link>
                </div>
            </section>

        </div>
    </AppLayout>
</template>