<script setup>
import {inject, ref, watch} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";

import useCities from "@/Components/composables/cities.js";
import useCountries from "@/Components/composables/countries.js";
import useTypes from "@/Components/composables/types.js";
import InternalNotesComponent from "@/Pages/Tabs/Tables/Parts/InternalNotesComponent.vue";
import StreetInputComponent from "@/Pages/Tabs/Tables/Parts/StreetInputComponent.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);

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
    },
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
    post_code: '',
    email: '',
    phone: '',
    fax: '',
    other_information: '',
    sales_term: '',
    internal_note: '',
    party_types_id: [],
    attachment: [],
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
    form.post(route(props.action.route, {id: props.item.id}), {
        onSuccess: () => {
            dialog.value = false;
            loadFromServer();
        }
    });
};

const open = () => {
    getCountries();
    getTypes(expectedTypes);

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
    form.errors = '';
    form.reset();
    dialog.value = false
}

const prepareForm = () => {
    form.code = props.item.code;
    form.name = props.item.name;
    form.city_id = props.item.city_id;
    form.country_id = props.item.country_id;
    form.street_names = props.item.street_names;
    form.post_code = props.item.post_code,
    form.email = props.item.email;
    form.phone = props.item.phone;
    form.fax = props.item.fax;
    form.other_information = props.item.other_information;
    form.sales_term = props.item.sales_term;
    form.internal_note = props.item.note;

    selectedCountryID.value = props.item.country_name;
    selectedCityID.value = props.item.city_name;
    selectedTypesID.value = props.item.types.map(type => type.id);
}

const updateNote = (note) => {
    form.internal_note = note;
}

const updateStreets = (streets) => {
    if (streets && streets.length <= 0 ){
        form.street_names = null;
    }else {
        form.street_names = streets.join(', ');

    }
}

const updateAttachment = (attachment) => {
    form.attachment = attachment;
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
            <v-card
                min-height="500px"

            >

                <div class="modal-create-user">
                    <h1> {{ button.headerModal }}</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click="close"
                    ></v-btn>
                </div>

                <v-card-text class="edit-modal-body">
                    <div class="d-inline-flex row g-3 mb-4">
                        <!-- Code -->
                        <div class="col-sm-2">
                            <label class="form-input-label">Code</label>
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
                        <!-- Name -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Name</label>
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
                        <!-- Email -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Email</label>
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

                        <!-- Country -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Country</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedCountryID"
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
                        <!-- City -->
                        <div class="col-sm-4">
                            <label class="form-input-label">City</label>

                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedCityID"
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
                        <!-- Post Code -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Post Code</label>
                            <input
                                v-model="form.post_code"
                                type="text"
                                class="form-control"
                                placeholder="Post Code"
                                aria-label="Post Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.post_code"
                            />
                        </div>

                        <!-- Street -->
                        <StreetInputComponent :streets="props.item.streets" :on-update-streets="updateStreets"></StreetInputComponent>


                        <!--                        <div class="col-sm-12">-->
                        <!--                            <label class="form-input-label">Street</label>-->

                        <!--                            <input-->
                        <!--                                v-model="form.street_names"-->
                        <!--                                type="text" class="form-control"-->
                        <!--                                placeholder="Street (Street 1,Street 2, Street 3, etc.)"-->
                        <!--                                aria-label="Street"-->
                        <!--                            >-->
                        <!--                            <InputError-->
                        <!--                                class="mt-2"-->
                        <!--                                :message="form.errors.street_names"-->
                        <!--                            />-->
                        <!--                        </div>-->

                        <!-- Phone -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Phone</label>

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
                        <!-- Fax -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Fax</label>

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
                        <!-- Sales term -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Sales term</label>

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

                        <!-- Party type -->
                        <div class="col-sm-12">
                            <label class="form-input-label">Party type</label>

                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedTypesID"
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

                        <!-- Other Information -->
                        <div class="col-sm-12 ">
                            <label class="form-input-label">Other Information</label>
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

                        <InternalNotesComponent
                            :attachments="props.item.attachments"
                            :note="props.item.note"
                            :on-update-note="updateNote"
                            :on-update-attachment="updateAttachment"
                            :errors="form.errors"
                        />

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
