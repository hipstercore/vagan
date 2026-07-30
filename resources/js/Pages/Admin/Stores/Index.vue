<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    stores: Array,
});

const search = ref('');

const filteredStores = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.stores;
    }
    return props.stores.filter((store) => {
        return store.name?.toLowerCase().includes(query)
            || store.address?.toLowerCase().includes(query);
    });
});

const editingId = ref(null);

const form = useForm({
    name: '',
    address: '',
});

const submit = () => {
    if (editingId.value) {
        form.put(route('admin.stores.update', editingId.value), {
            onSuccess: () => cancelEdit(),
        });
    } else {
        form.post(route('admin.stores.store'), {
            onSuccess: () => form.reset(),
        });
    }
};

const edit = (store) => {
    editingId.value = store.id;
    form.name = store.name;
    form.address = store.address ?? '';
};

const cancelEdit = () => {
    editingId.value = null;
    form.reset();
};

const destroy = (store) => {
    if (confirm(`Удалить магазин «${store.name}»?`)) {
        form.delete(route('admin.stores.destroy', store.id));
    }
};
</script>

<template>
    <Head title="Магазины" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-100">
                Магазины
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-gray-800 p-6 shadow">
                    <form @submit.prevent="submit" class="flex flex-wrap items-end gap-4">
                        <div>
                            <InputLabel
                                for="name"
                                value="Название"
                                tooltip="Название точки продаж (магазина) — под ним она будет видна при выборе точки для остатков и кассиров."
                            />
                            <TextInput id="name" v-model="form.name" class="mt-1 block w-56" required />
                            <InputError :message="form.errors.name" />
                        </div>
                        <div>
                            <InputLabel
                                for="address"
                                value="Адрес"
                                tooltip="Необязательное поле — для удобства идентификации точки, на работу системы не влияет."
                            />
                            <TextInput id="address" v-model="form.address" class="mt-1 block w-64" />
                            <InputError :message="form.errors.address" />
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
                    <TextInput v-model="search" class="block w-64" placeholder="Поиск по названию или адресу" />
                </div>

                <div class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Название</th>
                                <th class="px-6 py-3">Адрес</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="store in filteredStores" :key="store.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ store.name }}</td>
                                <td class="px-6 py-3">{{ store.address ?? '—' }}</td>
                                <td class="px-6 py-3 text-right">
                                    <button class="mr-3 text-indigo-400 hover:text-indigo-300" @click="edit(store)">
                                        Изменить
                                    </button>
                                    <button class="text-red-400 hover:text-red-300" @click="destroy(store)">
                                        Удалить
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!filteredStores.length">
                                <td class="px-6 py-4 text-gray-500" colspan="3">
                                    {{ stores.length ? 'Ничего не найдено.' : 'Пока нет ни одного магазина.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
