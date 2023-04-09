

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3'


defineProps({
    categories: Object
});

</script>


<template>
    <Head title="Categories" />
    <AuthenticatedLayout>
        <template #header>

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categories</h2>

        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex justify-end m-2 p-2">
                    <Link
                        href="/categories/create"
                        class="
                        px-4 py-2 bg-indigo-500
                        hover:bg-indigo-700
                        text-white
                        rounded-md"
                    >
                        Create categories
                    </Link>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                               id
                            </th>
                            <th scope="col" class="px-6 py-3">
                                name
                            </th>

                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="categorie in categories.data" :key="categorie.id"
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                               {{ categorie.id }}
                            </th>
                            <td class="px-6 py-4">
                                {{ categorie.name }}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </AuthenticatedLayout>

</template>

