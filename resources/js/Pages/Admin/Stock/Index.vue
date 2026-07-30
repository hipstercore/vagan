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
    stock: Array,
    stores: Array,
    products: Array,
});

const search = ref('');

const filteredStock = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.stock;
    }
    return props.stock.filter((row) => {
        return row.store?.name?.toLowerCase().includes(query)
            || row.product?.sku?.toLowerCase().includes(query)
            || row.product?.name?.toLowerCase().includes(query);
    });
});

const form = useForm({
    store_id: '',
    product_id: '',
    quantity: 1,
});

const submit = () => {
    form.post(route('admin.stock.incoming'), {
        onSuccess: () => form.reset('quantity'),
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Остатки" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-100">
                Остатки
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-gray-800 p-6 shadow">
                    <h3 class="mb-4 text-sm font-semibold uppercase text-gray-400">Приход товара</h3>
                    <form @submit.prevent="submit" class="flex flex-wrap items-end gap-4">
                        <div>
                            <InputLabel
                                for="store_id"
                                value="Магазин"
                                tooltip="Точка, на которую поступает товар — остаток увеличится именно у неё, у других точек не изменится."
                            />
                            <SelectInput id="store_id" v-model="form.store_id" class="mt-1 block w-48">
                                <option value="" disabled>Выберите</option>
                                <option v-for="store in stores" :key="store.id" :value="store.id">
                                    {{ store.name }}
                                </option>
                            </SelectInput>
                            <InputError :message="form.errors.store_id" />
                        </div>
                        <div>
                            <InputLabel
                                for="product_id"
                                value="Товар"
                                tooltip="Товар, который поступил на выбранную точку."
                            />
                            <SelectInput id="product_id" v-model="form.product_id" class="mt-1 block w-56">
                                <option value="" disabled>Выберите</option>
                                <option v-for="product in products" :key="product.id" :value="product.id">
                                    {{ product.sku }} — {{ product.name }}
                                </option>
                            </SelectInput>
                            <InputError :message="form.errors.product_id" />
                        </div>
                        <div>
                            <InputLabel
                                for="quantity"
                                value="Количество"
                                tooltip="Сколько единиц товара поступило — прибавится к текущему остатку выбранной точки."
                            />
                            <TextInput id="quantity" type="number" min="1" v-model="form.quantity" class="mt-1 block w-28" required />
                            <InputError :message="form.errors.quantity" />
                        </div>
                        <PrimaryButton :disabled="form.processing">Оприходовать</PrimaryButton>
                    </form>
                </div>

                <div>
                    <TextInput v-model="search" class="block w-64" placeholder="Поиск по магазину или товару" />
                </div>

                <div class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Магазин</th>
                                <th class="px-6 py-3">Товар</th>
                                <th class="px-6 py-3">Остаток</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row in filteredStock" :key="row.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ row.store?.name }}</td>
                                <td class="px-6 py-3">{{ row.product?.sku }} — {{ row.product?.name }}</td>
                                <td class="px-6 py-3">{{ row.quantity }}</td>
                            </tr>
                            <tr v-if="!filteredStock.length">
                                <td class="px-6 py-4 text-gray-500" colspan="3">
                                    {{ stock.length ? 'Ничего не найдено.' : 'Остатков пока нет.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
