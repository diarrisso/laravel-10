<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head , useForm} from '@inertiajs/vue3';


defineProps({
    categories: []
})




const form = useForm({
    name: '',
    price: '',
    image: null,
    categories_id: '',

});

const submit = () => {
    form.post(route('angebote.store'), {

    });
};


</script>

<template>
    <Head title="Anzeigen erstellen" />
    <AuthenticatedLayout>
        <template #header>

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Anzeigen</h2>

        </template>

        <div class="py-12">
            <div class="max-w-md mx-auto sm:px-6 lg:px-8 bg-white">
                <form class="p-4" @submit.prevent="submit">
                    <div>

                        <InputLabel for="categories_id" value="Categories" />

                        <select
                            v-model="form.categories_id"
                            name="categories_id"
                            id="categories_id"
                            class="
                              mt-1
                              block
                              w-full
                              pr-3
                              pl-10
                              text-base
                              border-gray-300
                              focus:outline-none focus:ring-indigo-500 focus:border-indigo-500
                              sm:text-sm
                              rounded-md
                            "
                        >
                            <option v-for="categorie in categories" :key="categorie.id" :value="categorie.id">{{ categorie.name}}</option>
                        </select>

                    </div>
                    <div>
                        <InputLabel for="name" value="Name" />

                        <TextInput
                            id="name"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.name"
                        />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div class="mt-2">
                        <InputLabel for="price" value="Price" />

                        <TextInput
                            id="price"
                            type="text"
                            class="mt-1 block w-full"
                            v-model="form.price"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.price" />
                    </div>

                    <div class="mt-4">
                        <InputLabel for="image" value="Image" />

                        <TextInput
                            id="image"
                            type="file"
                            class="mt-1 block w-full"
                            @input="form.image = $event.target.files[0]"

                        />

                        <InputError class="mt-2" :message="form.errors.image" />
                    </div>


                    <div class="flex items-center justify-end mt-4">

                        <PrimaryButton class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Add Anzeigen
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>

</template>
