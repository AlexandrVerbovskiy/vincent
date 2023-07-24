<script setup>
import {onMounted, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/InputError.vue";
import {Link, useForm, usePage} from "@inertiajs/vue3";

const props = defineProps({
    status: {
        type: String,
    },
    countries: {
        type: Object,
        required: true,
    }
});

const dialog = ref(false);

const cities = ref([]);

const selectedCountry = ref('');

const form = useForm({
    code: '',
    name: '',
    city_id: '',
    country_id: '',
    street: '',
    email: '',
    phone: '',
    fax: '',
    other_information: '',
    sales_term: '',
    internal_note: '',
});
const submit = () => {
    form.post(route('party.store'), {
        onFinish: () => form.reset(),
        onSuccess: () => {
            form.reset();
            dialog.value = false;
        }
    });
};

const getCitiesByCountry = async () => {
    try {
        let response = await axios.get('/cities/', { params: { country_id: form.country_id } });
        cities.value = response.data;
        form.city_id = '';
    } catch (error) {

    }
};

watchEffect(() => {
    getCitiesByCountry();
});
</script>

<template >
    <v-dialog
        v-model="dialog"
        persistent
        width="1000px"
    >
        <template v-slot:activator="{ props }">
            <button v-bind="props" style="margin: 25px 25px 10px 0px;"
                    class="btn btn-primary hstack gap-2 align-self-center">
                <i class="demo-psi-add fs-5"></i>
                <span class="vr"></span>
                Add New Party
            </button>
        </template>

        <form @submit.prevent="submit">
            <v-card >
                <div class="modal-create-user">
                    <h1> Add New Party</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click="dialog = false"
                    ></v-btn>
                </div>
                <v-card-text>
                    <div class="d-inline-flex row g-3 mb-4">
                        <div class="col-sm-2">
                            <input v-model="form.code" type="text" class="form-control" placeholder="Code"
                                   aria-label="Code" autofocus="">
                            <InputError class="mt-2" :message="form.errors.code"/>
                        </div>
                        <div class="col-sm-4">
                            <input v-model="form.name" type="text" class="form-control" placeholder="Name"
                                   aria-label="Name">
                            <InputError class="mt-2" :message="form.errors.name"/>
                        </div>
                        <div class="col-sm-6">
                            <input v-model="form.email" type="email" class="form-control" placeholder="Email"
                                   aria-label="Email">
                            <InputError class="mt-2" :message="form.errors.email"/>
                        </div>

                        <div class="col-sm-4">
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="form.country_id"
                                label="Country"
                                :items="props.countries"
                                item-title="name"
                                item-value="id"
                                variant="outlined"
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                        </div>
                        <div class="col-sm-4">
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="form.city_id"
                                label="City"
                                :items="cities"
                                item-title="name"
                                item-value="id"
                                variant="outlined"
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                        </div>
                        <div class="col-sm-4">
                            <input v-model="form.street" type="text" class="form-control" placeholder="Street"
                                   aria-label="Street">
                            <InputError class="mt-2" :message="form.errors.street"/>
                        </div>

                        <div class="col-sm-3">
                            <input v-model="form.phone" type="tel" class="form-control" placeholder="Phone"
                                   aria-label="Phone">
                            <InputError class="mt-2" :message="form.errors.phone"/>
                        </div>

                        <div class="col-sm-3">
                            <input v-model="form.fax" type="text" class="form-control" placeholder="Fax"
                                   aria-label="Fax">
                            <InputError class="mt-2" :message="form.errors.fax"/>
                        </div>

                        <div class="col-sm-3">
                            <input v-model="form.sales_term" type="text" class="form-control" placeholder="Sales term"
                                   aria-label="Sales term">
                            <InputError class="mt-2" :message="form.errors.sales_term"/>
                        </div>

                        <div class="col-sm-3">
                            <input v-model="form.other_information" type="text" class="form-control" placeholder="Other Information"
                                   aria-label="Other Information">
                            <InputError class="mt-2" :message="form.errors.other_information"/>
                        </div>

                        <div class="col-sm-3">
                            <input v-model="form.internal_note" type="text" class="form-control" placeholder="Internal Note"
                                   aria-label="Internal Note">
                            <InputError class="mt-2" :message="form.errors.internal_note"/>
                        </div>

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
