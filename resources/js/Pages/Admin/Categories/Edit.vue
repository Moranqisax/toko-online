<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm, Link, Head } from '@inertiajs/vue3';

const props = defineProps({
    category: Object,
});

const form = useForm({
    name: props.category.name,
    description: props.category.description || '',
    icon: props.category.icon || '',
    is_active: props.category.is_active,
    sort_order: props.category.sort_order,
});

const submit = () => {
    form.put(route('admin.categories.update', props.category.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Edit Kategori" />

        <div class="max-w-2xl mx-auto px-4 py-8">
            <div class="flex items-center gap-3 mb-6">
                <Link :href="route('admin.categories.index')" class="text-gray-400 hover:text-gray-600">
                    ← Kembali
                </Link>

                <h1 class="text-2xl font-bold">
                    Edit Kategori
                </h1>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded p-3 mb-4 text-sm text-yellow-700">
                ⚠ Mengubah nama akan mengubah slug otomatis.
                Slug saat ini:
                <code class="font-mono">{{ category.slug }}</code>
            </div>

            <div class="bg-white rounded shadow p-6">
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>

                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full border rounded px-3 py-2"
                            :class="form.errors.name && 'border-red-500'"
                        />

                        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                            {{ form.errors.name }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi
                        </label>

                        <textarea
                            v-model="form.description"
                            rows="3"
                            class="w-full border rounded px-3 py-2"
                        />

                        <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                            {{ form.errors.description }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Icon Emoji
                            </label>

                            <input
                                v-model="form.icon"
                                type="text"
                                class="w-full border rounded px-3 py-2"
                                maxlength="10"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Urutan Tampil
                            </label>

                            <input
                                v-model.number="form.sort_order"
                                type="number"
                                class="w-full border rounded px-3 py-2"
                                min="0"
                            />
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input
                            v-model="form.is_active"
                            type="checkbox"
                            id="is_active"
                            class="w-4 h-4"
                        />

                        <label for="is_active" class="text-sm font-medium text-gray-700">
                            Kategori aktif
                        </label>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                        </button>

                        <Link
                            :href="route('admin.categories.index')"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded"
                        >
                            Batal
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>