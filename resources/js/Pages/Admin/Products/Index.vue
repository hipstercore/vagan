<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    products: Array,
});

const search = ref('');

const filteredProducts = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.products;
    }
    return props.products.filter((product) => {
        return product.sku?.toLowerCase().includes(query)
            || product.name?.toLowerCase().includes(query)
            || product.type?.toLowerCase().includes(query);
    });
});

const editingId = ref(null);

const form = useForm({
    sku: '',
    name: '',
    type: '',
    description: '',
});

const submit = () => {
    if (editingId.value) {
        form.put(route('admin.products.update', editingId.value), {
            onSuccess: () => cancelEdit(),
        });
    } else {
        form.post(route('admin.products.store'), {
            onSuccess: () => form.reset(),
        });
    }
};

const edit = (product) => {
    editingId.value = product.id;
    form.sku = product.sku;
    form.name = product.name;
    form.type = product.type ?? '';
    form.description = product.description ?? '';
};

const cancelEdit = () => {
    editingId.value = null;
    form.reset();
};

const destroy = (product) => {
    if (confirm(`Удалить товар «${product.name}»?`)) {
        form.delete(route('admin.products.destroy', product.id));
    }
};
</script>

<template>
    <Head title="Товары" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-100">
                Товары
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-gray-800 p-6 shadow">
                    <form @submit.prevent="submit" class="flex flex-wrap items-end gap-4">
                        <div>
                            <InputLabel
                                for="sku"
                                value="Артикул"
                                tooltip="Уникальный код товара — по нему удобно искать товар в остатках и продажах."
                            />
                            <TextInput id="sku" v-model="form.sku" class="mt-1 block w-40" required />
                            <InputError :message="form.errors.sku" />
                        </div>
                        <div>
                            <InputLabel
                                for="name"
                                value="Название"
                                tooltip="Название товара — его увидят кассиры при выборе товара для продажи."
                            />
                            <TextInput id="name" v-model="form.name" class="mt-1 block w-56" required />
                            <InputError :message="form.errors.name" />
                        </div>
                        <div>
                            <InputLabel
                                for="type"
                                value="Вид товара"
                                tooltip="Свободное текстовое поле — например, «Оправы» или «Линзы». Не привязано к справочнику, просто помогает ориентироваться в списке."
                            />
                            <TextInput id="type" v-model="form.type" class="mt-1 block w-44" />
                            <InputError :message="form.errors.type" />
                        </div>
                        <div class="w-full">
                            <InputLabel
                                for="description"
                                value="Описание"
                                tooltip="Необязательное поле для внутренних заметок о товаре, на продажи не влияет."
                            />
                            <TextInput id="description" v-model="form.description" class="mt-1 block w-full" />
                            <InputError :message="form.errors.description" />
                        </div>
                        <PrimaryButton :disabled="form.processing">
                            {{ editingId ? 'Сохранить' : 'Добавить' }}
                        </PrimaryButton>
                        <button
                            v-if="editingId"
                            type="button"
                            class="text-sm text-gray-400 hover:text-gray-200"
                            @click="cancelEdit"
                        >
                            Отмена
                        </button>
                    </form>
                </div>

                <div>
                    <TextInput v-model="search" class="block w-64" placeholder="Поиск по артикулу, названию, виду" />
                </div>

                <div class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Артикул</th>
                                <th class="px-6 py-3">Название</th>
                                <th class="px-6 py-3">Вид</th>
                                <th class="px-6 py-3">Описание</th>
                                <th class="px-6 py-3">Остатки по точкам</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="product in filteredProducts" :key="product.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ product.sku }}</td>
                                <td class="px-6 py-3">{{ product.name }}</td>
                                <td class="px-6 py-3">{{ product.type ?? '—' }}</td>
                                <td class="px-6 py-3 text-gray-400">{{ product.description ?? '—' }}</td>
                                <td class="px-6 py-3">
                                    <span v-if="!product.stock.length" class="text-gray-500">Нет остатков</span>
                                    <span v-else class="space-x-2">
                                        <span
                                            v-for="row in product.stock"
                                            :key="row.id"
                                            class="inline-block rounded bg-gray-700 px-2 py-0.5 text-xs"
                                        >
                                            {{ row.store?.name }}: {{ row.quantity }}
                                        </span>
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <button class="mr-3 text-indigo-400 hover:text-indigo-300" @click="edit(product)">
                                        Изменить
                                    </button>
                                    <button class="text-red-400 hover:text-red-300" @click="destroy(product)">
                                        Удалить
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!filteredProducts.length">
                                <td class="px-6 py-4 text-gray-500" colspan="6">
                                    {{ products.length ? 'Ничего не найдено.' : 'Пока нет ни одного товара.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
