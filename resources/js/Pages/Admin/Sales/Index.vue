<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    sales: Array,
    stores: Array,
    products: Array,
    stock: Array,
    filters: Object,
});

const applyFilters = (patch) => {
    router.get(route('admin.sales.index'), { ...props.filters, ...patch }, {
        preserveState: true,
        replace: true,
    });
};

const saleForm = useForm({
    store_id: '',
    product_id: '',
    quantity: 1,
});

const stockForSelectedStore = computed(() => {
    return props.stock.filter((row) => String(row.store_id) === String(saleForm.store_id));
});

const submitSale = () => {
    saleForm.post(route('admin.sales.store'), {
        onSuccess: () => saleForm.reset('product_id', 'quantity'),
        preserveScroll: true,
    });
};

const search = ref('');

const filteredSales = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.sales;
    }
    return props.sales.filter((sale) => {
        return sale.store?.name?.toLowerCase().includes(query)
            || sale.product?.sku?.toLowerCase().includes(query)
            || sale.product?.name?.toLowerCase().includes(query)
            || sale.seller?.name?.toLowerCase().includes(query);
    });
});
</script>

<template>
    <Head title="Продажи" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-100">
                Продажи
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-gray-800 p-6 shadow">
                    <h3 class="mb-4 text-sm font-semibold uppercase text-gray-400">Оформить продажу</h3>
                    <form @submit.prevent="submitSale" class="flex flex-wrap items-end gap-4">
                        <div>
                            <InputLabel
                                for="sale_store_id"
                                value="Магазин"
                                tooltip="Точка, с которой продан товар — остаток спишется именно у неё."
                            />
                            <SelectInput
                                id="sale_store_id"
                                v-model="saleForm.store_id"
                                class="mt-1 block w-48"
                                @update:model-value="saleForm.product_id = ''"
                            >
                                <option value="" disabled>Выберите</option>
                                <option v-for="store in stores" :key="store.id" :value="store.id">
                                    {{ store.name }}
                                </option>
                            </SelectInput>
                            <InputError :message="saleForm.errors.store_id" />
                        </div>
                        <div>
                            <InputLabel
                                for="sale_product_id"
                                value="Товар"
                                tooltip="Список ограничен товарами, которые есть в остатке выбранного магазина."
                            />
                            <SelectInput
                                id="sale_product_id"
                                v-model="saleForm.product_id"
                                class="mt-1 block w-64"
                                :disabled="!saleForm.store_id"
                            >
                                <option value="" disabled>
                                    {{ saleForm.store_id ? 'Выберите' : 'Сначала выберите магазин' }}
                                </option>
                                <option v-for="row in stockForSelectedStore" :key="row.product_id" :value="row.product_id">
                                    {{ row.product?.sku }} — {{ row.product?.name }} (остаток: {{ row.quantity }})
                                </option>
                            </SelectInput>
                            <InputError :message="saleForm.errors.product_id" />
                        </div>
                        <div>
                            <InputLabel for="sale_quantity" value="Количество" />
                            <TextInput id="sale_quantity" type="number" min="1" v-model="saleForm.quantity" class="mt-1 block w-28" required />
                            <InputError :message="saleForm.errors.quantity" />
                        </div>
                        <PrimaryButton :disabled="saleForm.processing">Продать</PrimaryButton>
                    </form>
                </div>

                <div class="flex flex-wrap items-end gap-4 rounded-lg bg-gray-800 p-6 shadow">
                    <div>
                        <InputLabel value="Магазин" />
                        <SelectInput
                            :model-value="filters.store_id ?? ''"
                            @update:model-value="(value) => applyFilters({ store_id: value })"
                            class="mt-1 w-48"
                        >
                            <option value="">Все магазины</option>
                            <option v-for="store in stores" :key="store.id" :value="store.id">
                                {{ store.name }}
                            </option>
                        </SelectInput>
                    </div>
                    <div>
                        <InputLabel value="Товар" />
                        <SelectInput
                            :model-value="filters.product_id ?? ''"
                            @update:model-value="(value) => applyFilters({ product_id: value })"
                            class="mt-1 w-56"
                        >
                            <option value="">Все товары</option>
                            <option v-for="product in products" :key="product.id" :value="product.id">
                                {{ product.sku }} — {{ product.name }}
                            </option>
                        </SelectInput>
                    </div>
                    <div>
                        <InputLabel for="sales_search" value="Поиск" />
                        <TextInput id="sales_search" v-model="search" class="mt-1 w-56" placeholder="Магазин, товар, продавец" />
                    </div>
                </div>

                <div class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Дата</th>
                                <th class="px-6 py-3">Магазин</th>
                                <th class="px-6 py-3">Товар</th>
                                <th class="px-6 py-3">Продавец</th>
                                <th class="px-6 py-3">Количество</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="sale in filteredSales" :key="sale.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ new Date(sale.created_at).toLocaleString('ru-RU') }}</td>
                                <td class="px-6 py-3">{{ sale.store?.name }}</td>
                                <td class="px-6 py-3">{{ sale.product?.sku }} — {{ sale.product?.name }}</td>
                                <td class="px-6 py-3">{{ sale.seller?.name }}</td>
                                <td class="px-6 py-3">{{ sale.quantity }}</td>
                            </tr>
                            <tr v-if="!filteredSales.length">
                                <td class="px-6 py-4 text-gray-500" colspan="5">
                                    {{ sales.length ? 'Ничего не найдено.' : 'Продаж пока нет.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
