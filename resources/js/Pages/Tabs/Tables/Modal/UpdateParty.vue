<script setup>
import {inject, onMounted, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/InputError.vue";
import {Link, useForm, usePage} from "@inertiajs/vue3";

const loadFromServer = inject("loadFromServer");

const props = defineProps({
    status: {
        type: String,
    },
    countries: {
        type: Object,
        required: true,
    },
    item: {
        type: Object,
        required: true,
    }
});

const dialog = ref(false);

const cities = ref([]);

const selectedCountry = ref(props.item.country_id);
const selectedCityID = ref(props.item.city_name);

const form = useForm({
    code: props.item.code,
    name: props.item.name,
    city_id: props.item.city_id,
    country_id: props.item.country_id,
    street: props.item.street_name,
    email: props.item.email,
    phone: props.item.phone,
    fax: props.item.fax,
    other_information: props.item.other_information,
    sales_term: props.item.sales_term,
    internal_note: props.item.internal_note,
});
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

watch(selectedCityID, (newValue) => {
    form.city_id = newValue;
})

watch(selectedCountry, (newValue) => {
    form.country_id = newValue;
    getCitiesByCountry();
})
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
                                v-model="selectedCountry"
                                label="Country"
                                :items="props.countries"
                                item-title="name"
                                item-value="id"
                                variant="outlined"
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError class="mt-2" :message="form.errors.country_id"/>
                        </div>
                        <div class="col-sm-4">
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedCityID"
                                label="City"
                                :items="cities"
                                item-title="name"
                                item-value="id"
                                variant="outlined"
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError class="mt-2" :message="form.errors.city_id"/>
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
                            <input v-model="form.other_information" type="text" class="form-control"
                                   placeholder="Other Information"
                                   aria-label="Other Information">
                            <InputError class="mt-2" :message="form.errors.other_information"/>
                        </div>

                        <div class="col-sm-3">
                            <input v-model="form.internal_note" type="text" class="form-control"
                                   placeholder="Internal Note"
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
