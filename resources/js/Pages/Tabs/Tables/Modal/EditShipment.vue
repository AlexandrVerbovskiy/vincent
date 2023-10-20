<script setup>
import {inject, ref, watch} from 'vue';
import {useForm, usePage} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/Form/UInput.vue";
import UDatePicker from "@/Components/Form/UDatePicker.vue";
import UCombobox from "@/Components/Form/UCombobox.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/Form/UAutocomplete.vue";
import ETAInputComponent from "@/Pages/Tabs/Tables/Parts/ETAInputComponent.vue";
import UFlashMessage from "@/Components/UComponent/UFlashMessage.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: Object,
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
    getModels([
        'ShippingCompany',
        'ShippingLineQuote',
        'Container',
        'Commodity',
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
        form.commodity = props.item.commodity.name;
        form.origin_place = props.item.origin_place;
        form.port_loading = props.item.port_loading.name;
        form.first_discharge_port = props.item.first_discharge_port.name;
        form.port_destination = props.item.port_destination.name;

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

        form.shipper = '';
        form.consignee = '';
        form.notify_party = '';

        if (props.item.empty_depot) {
            form.empty_depot = props.item.empty_depot.name;
        }

        if (props.item.container) {
            form.container = props.item.container.name;
        }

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
    let array = [];

    if (model.value.shipping_line_quotes){
        array = model.value.shipping_line_quotes;
    }

    function filterObjects(obj) {
        return searchCriteria.every(criteria => {
            if (criteria.key === 'shipping_company') {
                return obj.shipping_company.name === criteria.value;
            }
            return obj[criteria.key] === criteria.value;
        });
    }

    return array.filter(filterObjects);
}

let alertTimer = false;

const show = ref(false);

watch([
    () => form.shipping_company,
    () => form.container,
    () => form.port_loading,
    () => form.port_destination,
], (newValue) => {
    if(alertTimer){
        clearTimeout(alertTimer);
    }

    let searchCriteria = [
        { key: 'container_type', value: form.container },
        { key: 'load_port_name', value: form.port_loading },
        { key: 'destination_port_name', value: form.port_destination },
        { key: 'shipping_company', value: form.shipping_company ? form.shipping_company.name : '' },
    ];

    let hasNullValue = newValue.some((value) => value === null);

    if (!hasNullValue) {
        let quotes = filterRate(searchCriteria);
        if (quotes.length){
            rates.value = quotes;
        }else {
           alertTimer = setTimeout(function (){
              show.value = true;
               rates.value = [];
               form.shipping_line_quote = null;
           },3500);
        }
    }
});

// watch(models,() => {
//     let searchCriteria = [
//         { key: 'container_type', value: form.container },
//         { key: 'load_port_name', value: form.port_loading },
//         { key: 'destination_port_name', value: form.port_destination },
//         { key: 'shipping_company', value: form.shipping_company.name },
//     ];
//
//     rates.value = filterRate(searchCriteria,form.shipping_company);
// })
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="80%"
    >
       <UFlashMessage v-model="show" :message="'There is no any matched quotation found. Please add valid quotation to be used'"/>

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
                            class="col-sm-4"
                            v-model="form.booking_number"
                            :error="form.errors.booking_number"
                        >
                            Booking Number
                        </UInput>

                        <!-- booking_status -->
                        <UAutocomplete
                            class="col-sm-4"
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

                        <!-- Commodity -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.commodities"
                            v-model="form.commodity"
                            :error="form.errors.commodity"
                        >
                            Commodity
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

                        <!-- Containers Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.containers_number"
                            :error="form.errors.containers_number"
                        >
                            Containers Number
                        </UInput>

                        <!-- Port Loading -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.ports"
                            v-model="form.port_loading"
                            :error="form.errors.port_loading"
                        >
                            Port Loading
                        </UCombobox>

                        <!-- port_destination -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.ports"
                            v-model="form.port_destination"
                            :error="form.errors.port_destination"
                        >
                            Port Destination
                        </UCombobox>

                        <!-- first_discharge_port -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.ports"
                            v-model="form.first_discharge_port"
                            :error="form.errors.first_discharge_port"
                        >
                            First Discharge Port
                        </UCombobox>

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

                        <!-- vessel -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.vessel_code_liners"
                            v-model="form.vessel"
                            :error="form.errors.vessel"
                            return-object
                        >
                            Vessel
                        </UAutocomplete>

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
                            :custom-title="['shipping_company.name','load_port_name','destination_port_name','amount']"
                            return-object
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
