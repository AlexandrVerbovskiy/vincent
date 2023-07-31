<script setup>
import {inject, onMounted, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {Link, useForm, usePage} from "@inertiajs/vue3";

import useCities from "@/Components/composables/cities.js";
import useCountries from "@/Components/composables/countries.js";
import useTypes from "@/Components/composables/types.js";

const loadFromServer = inject("loadFromServer");

const {cities, getCitiesByCountry} = useCities();
const {countries, getCountries} = useCountries();
const {types, getTypes} = useTypes();

const props = defineProps({
    item: {
        type: Object,
        default: {
            country_id: false,
        }
    },
    action: {
        method: {
            type: String,
            required: true,
        },
        route: {
            type: String,
            required: true,
        },
    },
    button: {
        title: {
            type: String,
        },
        headerModal: {
            type: String,
        },
        icon: {
            type: String,
            default: 'mdi mdi-radiobox-blank',
        },
        classes: {
            type: String,
            default() {
                return this.icon;
            },
        },
        styles: {
            type: String,
        }
    }
});

const dialog = ref(false);

const selectedCountryID = ref('');
const selectedCityID = ref('');
const selectedTypesID = ref([]);

const form = useForm({
    code: '',
    name: '',
    city_id: '',
    country_id: '',
    street_names: '',
    email: '',
    phone: '',
    fax: '',
    other_information: '',
    sales_term: '',
    internal_note: '',
    party_types_id: [],
});

const submit = () => {
    switch (props.action.method) {
        case 'post':
            return post();
        case 'put':
            return put();
    }
}

const post = () => {
    form.post(route(props.action.route), {
        onSuccess: () => {
            form.reset();
            selectedCountryID.value = '';
            dialog.value = false;
            loadFromServer();
        }
    });
};

const put = () => {
    form.put(route(props.action.route, {id: props.item.id}), {
        onSuccess: () => {
            dialog.value = false;
            loadFromServer();
        }
    });
};

const open = () => {
    getCountries();
    getTypes();

    if (props.item.country_id) {
        getCitiesByCountry(props.item.country_id);
        prepareForm();
    }
}
const close = () => {
    if (props.action.method === 'post') {
        selectedCountryID.value = '';
        selectedCityID.value = '';
    }
    form.reset();
    dialog.value = false
}

const prepareForm = () => {
    form.code = props.item.code;
    form.name = props.item.name;
    form.city_id = props.item.city_id;
    form.country_id = props.item.country_id;
    form.street_names = props.item.street_names;
    form.email = props.item.email;
    form.phone = props.item.phone;
    form.fax = props.item.fax;
    form.other_information = props.item.other_information;
    form.sales_term = props.item.sales_term;
    form.internal_note = props.item.internal_note;

    selectedCountryID.value = props.item.country_name;
    selectedCityID.value = props.item.city_name;
    selectedTypesID.value = props.item.types;
}

watch(selectedCityID, (newValue) => {
    if (typeof newValue === "number") {
        form.city_id = newValue;
    }
})

watch(selectedTypesID, (newValue) => {
    form.party_types_id = newValue;
})

watch(selectedCountryID, (newValue) => {
    if (typeof newValue === "number") {
        form.country_id = newValue;
        selectedCityID.value = '';
        getCitiesByCountry(selectedCountryID.value);
    }
})

const prepareTypes = () => {
    console.log(item.types);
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
                :style="button.styles"
                :class="button.classes"
            >
                <slot name="button-icon"></slot>
                {{ button.title }}
            </button>
        </template>

        <form @submit.prevent="submit">
            <v-card min-height="500px">

                <div class="modal-create-user">
                    <h1> {{ button.headerModal }}</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click="close"
                    ></v-btn>
                </div>

                <v-card-text>
                    <div class="d-inline-flex row g-3 mb-4">
                        <div class="col-sm-2">
                            <input
                                v-model="form.code"
                                type="text" class="form-control"
                                placeholder="Code"
                                aria-label="Code"
                                autofocus=""
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.code"
                            />
                        </div>
                        <div class="col-sm-4">
                            <input
                                v-model="form.name"
                                type="text"
                                class="form-control"
                                placeholder="Name"
                                aria-label="Name"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.name"
                            />
                        </div>
                        <div class="col-sm-6">
                            <input
                                v-model="form.email"
                                type="email" class="form-control"
                                placeholder="Email"
                                aria-label="Email"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.email"
                            />
                        </div>

                        <div class="col-sm-4">
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedCountryID"
                                label="Country"
                                :items="countries"
                                item-title="name"
                                item-value="id"
                                variant="outlined"
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError
                                class="mt-2"
                                :message="form.errors.country_id"
                            />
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
                            <InputError
                                class="mt-2"
                                :message="form.errors.city_id"
                            />
                        </div>
                        <div class="col-sm-4">
                            <input
                                v-model="form.street_names"
                                type="text" class="form-control"
                                placeholder="Street"
                                aria-label="Street"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.street_names"
                            />
                        </div>

                        <div class="col-sm-4">
                            <input
                                v-model="form.phone"
                                type="tel" class="form-control"
                                placeholder="Phone"
                                aria-label="Phone">
                            <InputError
                                class="mt-2"
                                :message="form.errors.phone"
                            />
                        </div>

                        <div class="col-sm-4">
                            <input
                                v-model="form.fax"
                                type="text" class="form-control"
                                placeholder="Fax"
                                aria-label="Fax"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.fax"
                            />
                        </div>

                        <div class="col-sm-4">
                            <input
                                v-model="form.sales_term"
                                type="text" class="form-control"
                                placeholder="Sales term"
                                aria-label="Sales term"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.sales_term"
                            />
                        </div>

                        <div class="col-sm-6 ">
                            <textarea
                                v-model="form.other_information"
                                type="text"
                                class="form-control min-h-180 h-180"
                                placeholder="Other Information"
                                aria-label="Other Information"
                                style="min-height: 180px"
                            ></textarea>
                            <InputError class="mt-2" :message="form.errors.other_information"/>
                        </div>

                        <div class="col-sm-6 min-h-50">
                            <textarea
                                v-model="form.internal_note"
                                type="text"
                                class="form-control min-h-180 h-180"
                                placeholder="Internal Note"
                                aria-label="Internal Note"
                                style="min-height: 180px"
                            ></textarea>
                            <InputError class="mt-2" :message="form.errors.internal_note"/>
                        </div>

                        <div style="width: 570px;">
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedTypesID"
                                label="Party type"
                                :items="types"
                                item-title="title"
                                item-value="id"
                                variant="outlined"
                                multiple
                                chips
                                clearable
                                hide-details
                                hide-selected
                                closable-chips
                            ></v-autocomplete>
                            <InputError
                                class="mt-2"
                                :message="form.errors.party_types_id"
                            />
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
