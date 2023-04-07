<template>
    <Head title="Angebote" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Angebote</h2>

        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex justify-end m-2 p-2">
                    <Link
                        href="/angebote/create"
                        class="
                        px-4 py-2 bg-indigo-500
                        hover:bg-indigo-700
                        text-white
                        rounded-md"
                    >
                       Anzeigen erstellen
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
                            <th scope="col" class="px-6 py-3">
                                price
                            </th>
                            <th scope="col" class="px-6 py-3">
                                image
                            </th>
                            <th scope="col" class="px-6 py-3">
                                categorie
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="angebote in angebotes.data" :key="angebote.id"
                            class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{ angebote.id }}
                            </th>
                            <td class="px-6 py-4">
                                {{ angebote.name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ angebote.price }}
                            </td>

                            <td class="px-6 py-4">
                               <img :src="angebote.image" alt="" class="w-12 h-12 rounded-full">
                            </td>

                            <td class="px-6 py-4">
                               {{  angebote.categories.name}}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3'


defineProps({
    angebotes: Object,
});

</script>
