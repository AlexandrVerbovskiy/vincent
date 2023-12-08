<script setup>
import {inject, ref, watch} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";

import useCities from "@/Components/composables/cities.js";
import useCountries from "@/Components/composables/countries.js";
import useTypes from "@/Components/composables/types.js";
import InternalNotesComponent from "@/Pages/Tabs/Tables/Parts/Notes/InternalNotesComponent.vue";
import StreetInputComponent from "@/Pages/Tabs/Tables/Parts/StreetInputComponent.vue";
import AttachmentsComponent from "@/Pages/Tabs/Tables/Parts/AttachmentsComponent.vue";
import OperationButton from "@/Components/Buttons/OperationButton.vue";
import UEditDialog from "@/Components/UComponent/UEditDialog.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import useModels from "@/Components/composables/models.js";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);
const routes = inject('routes');

const {models, getModels} = useModels();
const {cities, getCitiesByCountry} = useCities();
const {types, getTypes} = useTypes();

const props = defineProps({
    item: {
        type: Object,
        default: {
            country_id: false,
        }
    },
    action: {
        type: String,
        required: true,
    },
    button: {
        title: {
            type: String,
        },
        icon: {
            type: String,
            default: 'mdi mdi-radiobox-blank',
        },
        class: {
            type: String,
        },
        style: {
            type: String,
        }
    },
});

const dialog = ref(false);

const selectedTypesID = ref([]);

const form = useForm({
    code: '',
    name: '',
    city: null,
    country: null,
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
    switch (props.action) {
        case 'create':
            return post();
        case 'update':
            return put();
    }
}

const post = () => {
    form.post(route(routes.store), {
        onSuccess: () => {
            form.reset();
            dialog.value = false;
            loadFromServer();
        }
    });
};

const put = () => {
    form.post(route(routes.update, {id: props.item.id}), {
        onSuccess: () => {
            dialog.value = false;
            loadFromServer();
        }
    });
};

const prepareForm = () => {
    if (props.item) {
        form.code = props.item.code;
        form.name = props.item.name;

        form.city = props.item.city;
        form.country = props.item.country;

        form.street_names = props.item.street_names;
        form.post_code = props.item.post_code;
        form.email = props.item.email;
        form.phone = props.item.phone;
        form.fax = props.item.fax;
        form.other_information = props.item.other_information;
        form.sales_term = props.item.sales_term;
        form.internal_note = props.item.note;

        if (props.item.country){
            getCitiesByCountry(props.item.country.id);
        }

        if ( props.item.type){
            selectedTypesID.value = props.item.types.map(type => type.id);
        }
    }
}

const updateNote = (note) => {
    form.internal_note = note;
}

const updateStreets = (streets) => {
    if (streets && streets.length <= 0) {
        form.street_names = null;
    } else {
        form.street_names = streets.join(', ');
    }
}

watch(() => form.city, (newValue) => {
    if (newValue) {
        form.city = newValue;
    }
})

watch(selectedTypesID, (newValue) => {
    form.party_types_id = newValue;
})

watch(() => form.country, (newValue) => {
    if (newValue){
        form.country = newValue;
        getCitiesByCountry(form.country.id);
    }else {
        form.city = null;
    }
})

watch(dialog, (open) => {
    if (open) {
        // open dialog
        getModels(['Country']);
        getTypes(expectedTypes);
        prepareForm();
    } else {
        // close dialog
        form.errors = '';
        form.reset();
    }
})
</script>

<template>
    <UEditDialog
        v-model:dialog="dialog"
        :button="button"
    >
        <form @submit.prevent="submit">
            <v-card min-height="500px">
                <div class="modal-create-user">
                    <h1> {{ button.headerModal }}</h1>
                    <v-btn
                        style="font-size: 35px"
                        class="mdi mdi-close"
                        variant="text"
                        @click="dialog = false"
                    ></v-btn>
                </div>

                <v-card-text class="edit-modal-body">
                    <div class="d-inline-flex row g-3 mb-4">
                        <!-- Code -->
                        <UInput
                            class="col-sm-2"
                            v-model="form.code"
                            :message="form.errors.code"
                        >
                            Code
                        </UInput>

                        <!-- Name -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.name"
                            :message="form.errors.name"
                        >
                            Name
                        </UInput>

                        <!-- Email -->
                        <UInput
                            class="col-sm-6"
                            type="email"
                            v-model="form.email"
                            :message="form.errors.email"
                        >
                            Email
                        </UInput>

                        <!-- Country -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            v-model="form.country"
                            api-route-name="countries.get"
                            :items="models.countries"
                            :error="form.errors.country"
                        >
                            Country
                        </ULazyAutocompleteInput>

                        <!-- City -->
                        <div class="col-sm-4">
                            <label class="form-input-label">City</label>

                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="form.city"
                                :items="cities"
                                item-title="name"
                                item-value="id"
                                variant="outlined"
                                hide-details
                                hide-selected
                                return-object
                            ></v-autocomplete>

                            <InputError
                                class="mt-2"
                                :message="form.errors.city"
                            />
                        </div>

                        <!-- Post Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.post_code"
                            :error="form.errors.post_code"
                        >
                            Post Code
                        </UInput>

                        <!-- Street -->
                        <StreetInputComponent
                            :streets="props.item.streets"
                            :on-update-streets="updateStreets"
                        ></StreetInputComponent>

                        <!-- Phone -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.phone"
                            :error="form.errors.phone"
                        >
                            Phone
                        </UInput>

                        <!-- Fax -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.fax"
                            :error="form.errors.fax"
                        >
                            Fax
                        </UInput>

                        <!-- Sales term -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.sales_term"
                            :error="form.errors.sales_term"
                        >
                            Sales term
                        </UInput>

                        <!-- Party type -->
                        <UAutocomplete
                            v-model="selectedTypesID"
                            :items="types"
                            item-title="title"
                            item-value="id"
                            multiple
                            :error="form.errors.party_types_id"
                        >
                            Party type
                        </UAutocomplete>

                        <!-- Other Information -->
                        <UInput
                            class="col-sm-12"
                            type="textarea"
                            style="min-height: 200px"
                            v-model="form.other_information"
                            :error="form.errors.other_information"
                        >
                            Other Information
                        </UInput>

                        <InternalNotesComponent
                            :note="props.item.note"
                            :on-update-note="updateNote"
                            :errors="form.errors"
                        >
                            <template #attachments>
                                <AttachmentsComponent
                                    v-model:form-error="form.processing"
                                    :attachments="props.item.attachments"
                                    v-model="form.attachment"
                                    :errors="form.errors"
                                />
                            </template>
                        </InternalNotesComponent>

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
    </UEditDialog>
</template>

<style scoped>

</style>
