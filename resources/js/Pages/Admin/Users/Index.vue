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
    users: Array,
    stores: Array,
});

const search = ref('');

const filteredUsers = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) {
        return props.users;
    }
    return props.users.filter((user) => {
        return user.name?.toLowerCase().includes(query)
            || user.email?.toLowerCase().includes(query)
            || user.store?.toLowerCase().includes(query);
    });
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    store_id: '',
});

const submit = () => {
    form.post(route('admin.users.store'), {
        onSuccess: () => form.reset(),
    });
};

const destroy = (user) => {
    if (confirm(`Удалить продавца «${user.name}»?`)) {
        form.delete(route('admin.users.destroy', user.id));
    }
};
</script>

<template>
    <Head title="Продавцы" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-100">
                Продавцы
            </h2>
        </template>

        <div class="py-8">
            <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-lg bg-gray-800 p-6 shadow">
                    <form @submit.prevent="submit" class="flex flex-wrap items-end gap-4">
                        <div>
                            <InputLabel
                                for="name"
                                value="Имя"
                                tooltip="Имя кассира — будет отображаться в списке продавцов."
                            />
                            <TextInput id="name" v-model="form.name" class="mt-1 block w-48" required />
                            <InputError :message="form.errors.name" />
                        </div>
                        <div>
                            <InputLabel
                                for="email"
                                value="Логин"
                                tooltip="Логин кассира для входа в систему. Может быть любым (необязательно похожим на email) — главное, чтобы был уникальным."
                            />
                            <TextInput id="email" type="text" v-model="form.email" class="mt-1 block w-56" required />
                            <InputError :message="form.errors.email" />
                        </div>
                        <div>
                            <InputLabel
                                for="password"
                                value="Пароль"
                                tooltip="Пароль для входа кассира, минимум 8 символов. После создания сообщите логин и пароль кассиру лично."
                            />
                            <TextInput id="password" type="password" v-model="form.password" class="mt-1 block w-48" required />
                            <InputError :message="form.errors.password" />
                        </div>
                        <div>
                            <InputLabel
                                for="store_id"
                                value="Магазин"
                                tooltip="Точка, к которой привязывается кассир. Он будет видеть остатки и оформлять продажи только по этой точке."
                            />
                            <SelectInput id="store_id" v-model="form.store_id" class="mt-1 block w-48">
                                <option value="" disabled>Выберите</option>
                                <option v-for="store in stores" :key="store.id" :value="store.id">
                                    {{ store.name }}
                                </option>
                            </SelectInput>
                            <InputError :message="form.errors.store_id" />
                        </div>
                        <PrimaryButton :disabled="form.processing">Добавить</PrimaryButton>
                    </form>
                </div>

                <div>
                    <TextInput v-model="search" class="block w-64" placeholder="Поиск по имени, логину, магазину" />
                </div>

                <div class="overflow-x-auto rounded-lg bg-gray-800 shadow">
                    <table class="w-full text-left text-sm text-gray-300">
                        <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Имя</th>
                                <th class="px-6 py-3">Логин</th>
                                <th class="px-6 py-3">Магазин</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="user in filteredUsers" :key="user.id" class="border-t border-gray-700">
                                <td class="px-6 py-3">{{ user.name }}</td>
                                <td class="px-6 py-3">{{ user.email }}</td>
                                <td class="px-6 py-3">{{ user.store ?? '—' }}</td>
                                <td class="px-6 py-3 text-right">
                                    <button class="text-red-400 hover:text-red-300" @click="destroy(user)">
                                        Удалить
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!filteredUsers.length">
                                <td class="px-6 py-4 text-gray-500" colspan="4">
                                    {{ users.length ? 'Ничего не найдено.' : 'Продавцов пока нет.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
