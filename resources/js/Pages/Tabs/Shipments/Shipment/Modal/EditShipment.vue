<script setup>
import {inject, ref, watch} from 'vue';
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import UFlashMessage from "@/Components/UComponent/UFlashMessage.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);
const routes = inject('routes');
import debounce from 'lodash.debounce'
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import ETAInputComponent from "@/Components/Table/Parts/ETAInputComponent.vue";
import VesselSnippetInput from "@/Components/Table/Snippets/Vessel/VesselSnippetInput.vue";

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: Object,
    },
    action: {
        type: String,
        required: true,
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

const model = ref(models);

const rates = ref([]);

let form = useForm({
    booking_number: null,
    shipping_line_quote: null,
    shipping_company: null,
    container: null,
    containers_number: null,
    booking_status: null,
    commodity: null,
    type_of_commodity: null,
    origin_place: null,
    port_loading: null,
    first_discharge_port: null,
    port_destination: null,
    empty_depot: null,
    terminal: null,
    vessel: {
        name: null,
        imo: null,
    },
    voyage_number: null,

    // dates ---
    si_cutoff: null,
    vgm_cutoff: null,
    fcl_cutoff: null,
    estimated_departure_date: null,
    cargo_cutoff: null,
    ETA: null,
    //     ---

    shipper: null,
    consignee: null,
    notify_party: null,

    hs_code: null,
    quote_reference: null,
    note: null,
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

const open = () => {
    getModels([
        'ShippingCompany',
        'ShippingLineQuote',
        'Container',
        'Commodity',
        'TypeOfCommodity',
        'Country',
        'Depot',
        'Terminal',
        'VesselCodeLiner',
        'Party',
        'Port',
    ]);
    prepareForm();
}

const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}

const prepareForm = () => {
    if (props.item) {
        form.booking_number = props.item.booking_number;
        form.containers_number = props.item.containers_number;
        form.booking_status = props.item.booking_status;
        form.origin_place = props.item.origin_place;

        form.port_loading = props.item.port_loading;
        form.first_discharge_port = props.item.first_discharge_port;
        form.port_destination = props.item.port_destination;

        form.terminal = props.item.terminal;
        form.vessel = props.item.vessel;
        form.voyage_number = props.item.voyage_number;

        // dates ---
        form.si_cutoff = props.item.si_cutoff;
        form.vgm_cutoff = props.item.vgm_cutoff;
        form.fcl_cutoff = props.item.fcl_cutoff;
        form.estimated_departure_date = props.item.estimated_departure_date;
        form.cargo_cutoff = props.item.cargo_cutoff;
        form.ETA = props.item.etas;
        //     ---

        form.hs_code = props.item.hs_code;
        form.quote_reference = props.item.quote_reference;

        form.shipper = props.item.shipper;
        form.consignee = props.item.consignee;
        form.notify_party = props.item.notify_party;

        form.note = props.item.note;

        if (props.item.commodity) {
            form.commodity = props.item.commodity.name;
        }

        if (props.item.type_of_commodity) {
            form.type_of_commodity = props.item.type_of_commodity.name;
        }

        if (props.item.empty_depot) {
            form.empty_depot = props.item.empty_depot.name;
        }

        if (props.item.container) {
            form.container = props.item.container.name;
        }

        console.log(props.item.shipping_line_quote);

        if (props.item.shipping_line_quote) {
            form.shipping_line_quote = props.item.shipping_line_quote;
            form.shipping_company = props.item.shipping_line_quote.shipping_company;
        }
    }
}

const updateETA = (value) => {
    form.ETA = value;
}

const filterRate = (searchCriteria) => {
    let array = models.value.shipping_line_quotes;

    function filterObjects(obj) {
        return searchCriteria.every(criteria => {
            if (criteria.key.includes('.')) {
                // Если ключ содержит точку, разбиваем его на части
                const keys = criteria.key.split('.');

                let nestedObj = obj;

                // Проходим по вложенным свойствам объекта
                for (const keyPart of keys) {
                    if (nestedObj && nestedObj.hasOwnProperty(keyPart)) {
                        nestedObj = nestedObj[keyPart];
                    } else {
                        return false; // Если вложенного свойства нет, возвращаем false
                    }
                }

                return nestedObj === criteria.value;
            } else {
                // Если ключ не содержит точку, просто сравниваем свойство объекта
                return obj[criteria.key] === criteria.value;
            }
        });
    }

    return array.filter(filterObjects);
}

const show = ref(false);

watch([
    () => form.shipping_company,
    () => form.container,
    () => form.port_loading,
    () => form.port_destination,
], (newValue) => {

    let searchCriteria = [
        {key: 'container_type', value: form.container},
        {key: 'load_port.name', value: form.port_loading},
        {key: 'destination_port.name', value: form.port_destination},
        {key: 'shipping_company.name', value: form.shipping_company ? form.shipping_company.name : ''},
    ];

    let hasNullValue = newValue.some((value) => value === null);

    if (!hasNullValue) {
        hasModels(searchCriteria)
    }
});

const updateRates = debounce((quotes) => {
    if (quotes.length) {
        rates.value = quotes;
    } else {
        // clear form and show error
        show.value = true;
        rates.value = [];
    }
}, 3000)

let hasModels = debounce((searchCriteria) => {
    if (Object.keys(models.value).length > 0) {
        updateRates(filterRate(searchCriteria))
    } else {
        hasModels(searchCriteria);
    }
}, 1500);

</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="80%"
    >
        <UFlashMessage
            v-model="show"
            :message="'There is no any matched quotation found. Please add valid quotation to be used'"
        />

        <template v-slot:activator="{ props }">
            <OperationButton
                @click="open"
                v-bind="props"
                :icon="button.icon"
                :style="button.styles"
                :class="button.class"
            >
                {{ button.title }}
            </OperationButton>
        </template>

        <form @submit.prevent="submit">
            <v-card>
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
                    <div class="d-inline-flex row g-3 mb-4 w-100">
                        <!-- Booking Number -->
                        <UInput
                            class="col-sm-3"
                            v-model="form.booking_number"
                            :error="form.errors.booking_number"
                        >
                            Booking Number
                        </UInput>

                        <!--  HS Code -->
                        <UInput
                            class="col-sm-3"
                            v-model="form.hs_code"
                            :error="form.errors.hs_code"
                        >
                            HS Code
                        </UInput>

                        <!-- Quote Reference -->
                        <UInput
                            class="col-sm-3"
                            v-model="form.quote_reference"
                            :error="form.errors.quote_reference"
                        >
                            Quote Reference
                        </UInput>

                        <!-- booking_status -->
                        <UAutocomplete
                            class="col-sm-3"
                            :items="[
                                'Pending',
                                'Confirmed - Original',
                                'Confirmed - Amended',
                                'Cancelled',
                                'Archieved',
                            ]"
                            v-model="form.booking_status"
                            :error="form.errors.booking_status"
                        >
                            Booking Status
                        </UAutocomplete>

                        <!-- Cargo Commodity -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.commodities"
                            v-model="form.commodity"
                            :error="form.errors.commodity"
                        >
                            Cargo Commodity
                        </UCombobox>

                        <!-- Type Of Commodity -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.type_of_commodities"
                            v-model="form.type_of_commodity"
                            :error="form.errors.type_of_commodity"
                        >
                            Type Of Commodity
                        </UCombobox>

                        <!-- origin_place -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.countries"
                            v-model="form.origin_place"
                            :error="form.errors.origin_place"
                            return-object
                        >
                            Origin Place
                        </UAutocomplete>

                        <!-- Shipping Company -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.shipping_companies"
                            v-model="form.shipping_company"
                            :error="form.errors.shipping_company"
                            return-object
                        >
                            Shipping Company
                        </UAutocomplete>

                        <!-- Container -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.containers"
                            v-model="form.container"
                            :error="form.errors.container"
                        >
                            Container
                        </UAutocomplete>

                        <!-- Number of Containers -->
                        <UInput
                            class="col-sm-4"
                            :type="'number'"
                            v-model="form.containers_number"
                            :error="form.errors.containers_number"
                        >
                            Number of Containers
                        </UInput>

                        <!-- Port Loading -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            :item-title="'port_country_name'"
                            :filter-keys="['raw.port_country_name','raw.un_code']"
                            :api-route-name="'port.get'"
                            v-model="form.port_loading"
                            :items="models.ports"
                            :error="form.errors.port_loading"
                        >
                            Port Loading
                        </ULazyAutocompleteInput>

                        <!-- Port Destination -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            :item-title="'port_country_name'"
                            :filter-keys="['raw.port_country_name','raw.un_code']"
                            :api-route-name="'port.get'"
                            v-model="form.port_destination"
                            :items="models.ports"
                            :error="form.errors.port_destination"
                        >
                            Port Destination
                        </ULazyAutocompleteInput>

                        <!-- first_discharge_port -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            :item-title="'port_country_name'"
                            :filter-keys="['raw.port_country_name','raw.un_code']"
                            :api-route-name="'port.get'"
                            v-model="form.first_discharge_port"
                            :items="models.ports"
                            :error="form.errors.first_discharge_port"
                        >
                            First Discharge Port
                        </ULazyAutocompleteInput>

                        <!-- empty_depot -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.depots"
                            v-model="form.empty_depot"
                            :error="form.errors.empty_depot"
                        >
                            Empty Depot
                        </UCombobox>

                        <!-- terminal -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.terminals"
                            v-model="form.terminal"
                            :error="form.errors.terminal"
                            return-object
                        >
                            Terminal
                        </UAutocomplete>

                        <!-- Vessel -->
                        <VesselSnippetInput
                            class="col-sm-4"
                            v-model="form.vessel"
                            :items="models.vessel_code_liners"
                            :error="form.errors.vessel"
                            :multiple="false"
                        />

                        <!-- voyage_number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.voyage_number"
                            :error="form.errors.voyage_number"
                        >
                            Voyage Number
                        </UInput>

                        <!-- estimated_departure_date -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.estimated_departure_date"
                            :error="form.errors.estimated_departure_date"
                        >
                            Estimated Departure Date
                        </UDatePicker>

                        <!-- si_cutoff -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.si_cutoff"
                            :error="form.errors.si_cutoff"
                        >
                            SI Cutoff
                        </UDatePicker>

                        <!-- vgm_cutoff -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.vgm_cutoff"
                            :error="form.errors.vgm_cutoff"
                        >
                            VGM Cutoff
                        </UDatePicker>

                        <!-- fcl_cutoff -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.fcl_cutoff"
                            :error="form.errors.fcl_cutoff"
                        >
                            FCL Cutoff
                        </UDatePicker>

                        <!-- cargo_cutoff -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.cargo_cutoff"
                            :error="form.errors.cargo_cutoff"
                        >
                            Cargo Cutoff
                        </UDatePicker>

                        <hr>

                        <!-- Rate -->
                        <UAutocomplete
                            v-model="form.shipping_line_quote"
                            :items="rates"
                            :custom-title="['shipping_company.name','load_port.name','destination_port.name','overall_freight_rate']"
                            return-object
                            :error="form.errors.shipping_line_quote"
                        >
                            Rate
                        </UAutocomplete>

                        <hr>

                        <!-- ETA -->
                        <ETAInputComponent
                            @update-item="updateETA"
                            :items="form.ETA"
                            :error="form.errors.ETA"
                        />

                        <hr>

                        <!-- shipper -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.shipper"
                            :error="form.errors.shipper"
                            return-object
                        >
                            Shipper
                        </UAutocomplete>

                        <!-- consignee -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.consignee"
                            :error="form.errors.consignee"
                            return-object
                        >
                            Consignee
                        </UAutocomplete>

                        <!-- notify_party -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.notify_party"
                            :error="form.errors.notify_party"
                            return-object
                        >
                            Notify Party
                        </UAutocomplete>

                        <hr>

                        <UInput
                            class="col-sm-12"
                            style="height: 350px"
                            :type="'textarea'"
                            v-model="form.note"
                            :error="form.errors.note"
                        >
                            Internal Note
                        </UInput>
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
