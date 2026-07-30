<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    stores: Array,
    stock: Array,
    selectedStoreId: [Number, String],
});

const search = ref('');

const selectStore = (storeId) => {
    router.get(route('admin.stock-by-store.index'), { store_id: storeId }, {
        preserveState: true,
        replace: true,
    });
};

const filteredStock = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.stock;
    }
    return props.stock.filter((row) => {
        return row.product?.sku?.toLowerCase().includes(query)
            || row.product?.name?.toLowerCase().includes(query)
            || row.product?.type?.toLowerCase().includes(query);
    });
});
</script>

<template>
    <Head title="Остатки по магазинам" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-100">
                Остатки по магазинам
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end gap-4 rounded-lg bg-gray-800 p-6 shadow">
                    <div>
                        <InputLabel
                            for="store_id"
                            value="Магазин"
                            tooltip="Выбери точку, чтобы увидеть все остатки товаров именно в ней."
                        />
                        <SelectInput
                            id="store_id"
                            :model-value="selectedStoreId ?? ''"
                            @update:model-value="selectStore"
                            class="mt-1 block w-64"
                        >
                            <option value="" disabled>Выберите магазин</option>
                            <option v-for="store in stores" :key="store.id" :value="store.id">
                                {{ store.name }}
                            </option>
                        </SelectInput>
                    </div>
                    <div v-if="selectedStoreId">
                        <InputLabel for="search" value="Поиск по товару" />
                        <TextInput id="search" v-model="search" class="mt-1 block w-64" placeholder="Артикул, название, вид" />
                    </div>
                </div>

                <div v-if="selectedStoreId" class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Артикул</th>
                                <th class="px-6 py-3">Товар</th>
                                <th class="px-6 py-3">Вид</th>
                                <th class="px-6 py-3">Остаток</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in filteredStock" :key="row.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ row.product?.sku }}</td>
                                <td class="px-6 py-3">{{ row.product?.name }}</td>
                                <td class="px-6 py-3">{{ row.product?.type ?? '—' }}</td>
                                <td class="px-6 py-3">{{ row.quantity }}</td>
                            </tr>
                            <tr v-if="!filteredStock.length">
                                <td class="px-6 py-4 text-gray-500" colspan="4">
                                    {{ stock.length ? 'Ничего не найдено.' : 'В этом магазине пока нет остатков.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-else class="rounded-lg bg-gray-800 p-6 text-gray-500 shadow">
                    Выберите магазин, чтобы увидеть остатки.
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
