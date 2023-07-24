<script setup>
import {inject, onMounted, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/InputError.vue";
import {Link, useForm, usePage} from "@inertiajs/vue3";

const loadFromServer = inject("loadFromServer");

const props = defineProps({
    countries: {
        type: Object,
        required: true,
    },
    item: {
        type: Object,
        required: true,
    },
    form: Object,
});

const dialog = ref(false);

const form = useForm(props.form);
const submit = () => {
    form.put(route('party.update', {id: props.item.id}), {
        onSuccess: () => {
            firstRender.value = true;
            dialog.value = false;
            loadFromServer();
        }
    });
};

const firstRender = ref(true);

const getCitiesByCountry = async () => {
    try {
        let response = await axios.get('/cities/', {params: {country_id: form.country_id}});
        cities.value = response.data;

        if (!firstRender.value) {
            selectedCityID.value = '';
        }

        firstRender.value = false;
    } catch (error) {

    }
};

const open = () => {
    getCitiesByCountry();
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="1000px"
    >
        <template v-slot:activator="{ props }">
            <button
                @click="open"
                v-bind="props"
                style="font-size: 22px;"
                class="mdi mdi-text-box-edit-outline"
            ></button>
        </template>

        <form @submit.prevent="submit">
            <v-card>
                <div class="modal-create-user">
                    <h1> Update Party</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click="dialog = false"
                    ></v-btn>
                </div>
                <v-card-text>
                    <div class="d-inline-flex row g-3 mb-4">
                        <slot></slot>
                    </div>
                </v-card-text>

                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button class="btn btn-primary btn-lg" :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing">Save
                    </button>
                </v-card-actions>
            </v-card>
        </form>
    </v-dialog>
</template>

<style scoped>

</style>
