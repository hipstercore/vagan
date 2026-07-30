<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SelectInput from '@/Components/SelectInput.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    sales: Array,
    stock: Array,
});

const search = ref('');

const filteredSales = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.sales;
    }
    return props.sales.filter((sale) => {
        return sale.product?.sku?.toLowerCase().includes(query)
            || sale.product?.name?.toLowerCase().includes(query);
    });
});

const form = useForm({
    product_id: '',
    quantity: 1,
});

const submit = () => {
    form.post(route('seller.sales.store'), {
        onSuccess: () => form.reset(),
        preserveScroll: true,
    });
};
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
            <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-gray-800 p-6 shadow">
                    <h3 class="mb-4 text-sm font-semibold uppercase text-gray-400">Оформить продажу</h3>
                    <form @submit.prevent="submit" class="flex flex-wrap items-end gap-4">
                        <div>
                            <InputLabel
                                for="product_id"
                                value="Товар"
                                tooltip="Товар, который вы продаёте. В скобках — текущий остаток именно на вашей точке."
                            />
                            <SelectInput id="product_id" v-model="form.product_id" class="mt-1 block w-64">
                                <option value="" disabled>Выберите</option>
                                <option v-for="row in stock" :key="row.product_id" :value="row.product_id">
                                    {{ row.product?.sku }} — {{ row.product?.name }} (остаток: {{ row.quantity }})
                                </option>
                            </SelectInput>
                            <InputError :message="form.errors.product_id" />
                        </div>
                        <div>
                            <InputLabel
                                for="quantity"
                                value="Количество"
                                tooltip="Сколько единиц продано. Спишется с остатка вашей точки — продать больше, чем есть в наличии, нельзя."
                            />
                            <TextInput id="quantity" type="number" min="1" v-model="form.quantity" class="mt-1 block w-28" required />
                            <InputError :message="form.errors.quantity" />
                        </div>
                        <PrimaryButton :disabled="form.processing">Продать</PrimaryButton>
                    </form>
                </div>

                <div>
                    <TextInput v-model="search" class="block w-64" placeholder="Поиск по товару" />
                </div>

                <div class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Дата</th>
                                <th class="px-6 py-3">Товар</th>
                                <th class="px-6 py-3">Количество</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="sale in filteredSales" :key="sale.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ new Date(sale.created_at).toLocaleString('ru-RU') }}</td>
                                <td class="px-6 py-3">{{ sale.product?.sku }} — {{ sale.product?.name }}</td>
                                <td class="px-6 py-3">{{ sale.quantity }}</td>
                            </tr>
                            <tr v-if="!filteredSales.length">
                                <td class="px-6 py-4 text-gray-500" colspan="3">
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
