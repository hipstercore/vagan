<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    stock: Array,
});

const search = ref('');

const filteredStock = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.stock;
    }
    return props.stock.filter((row) => {
        return row.product?.sku?.toLowerCase().includes(query)
            || row.product?.name?.toLowerCase().includes(query);
    });
});
</script>

<template>
    <Head title="Остатки" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-100">
                Остатки моего магазина
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div>
                    <TextInput v-model="search" class="block w-64" placeholder="Поиск по товару" />
                </div>

                <div class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Артикул</th>
                                <th class="px-6 py-3">Товар</th>
                                <th class="px-6 py-3">Остаток</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in filteredStock" :key="row.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ row.product?.sku }}</td>
                                <td class="px-6 py-3">{{ row.product?.name }}</td>
                                <td class="px-6 py-3">{{ row.quantity }}</td>
                            </tr>
                            <tr v-if="!filteredStock.length">
                                <td class="px-6 py-4 text-gray-500" colspan="3">
                                    {{ stock.length ? 'Ничего не найдено.' : 'В магазине пока нет остатков.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
