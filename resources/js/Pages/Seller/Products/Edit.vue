<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link, Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    product: Object,
    categories: Array,
});

const form = useForm({
    name: props.product.name,
    description: props.product.description || '',
    price: props.product.price,
    stock: props.product.stock,
    status: props.product.status,
    image: null,
    category_ids: props.product.categories.map((category) => category.id),
});

const previewUrl = ref(
    props.product.image ? '/storage/' + props.product.image : null
);

const onFileChange = (e) => {
    form.image = e.target.files[0];
    previewUrl.value = URL.createObjectURL(form.image);
};

const submit = () => {
    form.post(route('seller.products.update', props.product.id), {
        forceFormData: true,
        _method: 'put',
    });
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Produk" />

        <div class="max-w-3xl mx-auto px-4 py-8">
            <div class="flex items-center gap-3 mb-6">
                <Link
                    :href="route('seller.products.index')"
                    class="text-gray-400 hover:text-gray-600"
                >
                    ← Kembali
                </Link>

                <h1 class="text-2xl font-bold">Edit Produk</h1>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block font-medium mb-1">Nama Produk *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full border rounded-lg px-3 py-2"
                            :class="form.errors.name && 'border-red-500'"
                        />
                        <p v-if="form.errors.name" class="text-red-600 text-sm mt-1">
                            {{ form.errors.name }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Slug akan berubah otomatis mengikuti nama produk.
                        </p>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Deskripsi</label>
                        <textarea
                            v-model="form.description"
                            rows="4"
                            class="w-full border rounded-lg px-3 py-2"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium mb-1">Harga (Rp) *</label>
                            <input
                                v-model.number="form.price"
                                type="number"
                                min="0"
                                class="w-full border rounded-lg px-3 py-2"
                                :class="form.errors.price && 'border-red-500'"
                            />
                            <p v-if="form.errors.price" class="text-red-600 text-sm mt-1">
                                {{ form.errors.price }}
                            </p>
                        </div>

                        <div>
                            <label class="block font-medium mb-1">Stok *</label>
                            <input
                                v-model.number="form.stock"
                                type="number"
                                min="0"
                                class="w-full border rounded-lg px-3 py-2"
                                :class="form.errors.stock && 'border-red-500'"
                            />
                            <p v-if="form.errors.stock" class="text-red-600 text-sm mt-1">
                                {{ form.errors.stock }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Status Produk</label>
                        <select
                            v-model="form.status"
                            class="w-full border rounded-lg px-3 py-2"
                        >
                            <option value="draft">Draft</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Foto Produk</label>

                        <div class="flex items-start gap-4">
                            <div
                                v-if="previewUrl"
                                class="w-32 h-32 rounded-xl overflow-hidden border"
                            >
                                <img
                                    :src="previewUrl"
                                    class="w-full h-full object-cover"
                                />
                            </div>

                            <div>
                                <input
                                    type="file"
                                    accept="image/*"
                                    @change="onFileChange"
                                    class="block text-sm text-gray-500"
                                />
                                <p class="text-xs text-gray-400 mt-1">
                                    Kosongkan jika tidak ingin mengganti foto. JPG, PNG, WebP. Maks 2MB.
                                </p>
                                <p v-if="form.errors.image" class="text-red-600 text-sm mt-1">
                                    {{ form.errors.image }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium mb-2">Kategori</label>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                            <label
                                v-for="cat in categories"
                                :key="cat.id"
                                class="flex items-center gap-2 p-2 rounded-lg border cursor-pointer hover:bg-orange-50"
                                :class="form.category_ids.includes(cat.id) && 'border-orange-500 bg-orange-50'"
                            >
                                <input
                                    type="checkbox"
                                    :value="cat.id"
                                    v-model="form.category_ids"
                                />
                                <span>{{ cat.icon }} {{ cat.name }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Update Produk' }}
                        </button>

                        <Link
                            :href="route('seller.products.index')"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300"
                        >
                            Batal
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>