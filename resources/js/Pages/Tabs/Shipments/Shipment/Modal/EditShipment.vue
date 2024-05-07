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
const routes = inject('routes');
import debounce from 'lodash.debounce'
import ETAInputComponent from "@/Components/Table/Parts/ETAInputComponent.vue";
import VesselSnippetInput from "@/Components/Table/Snippets/Vessel/VesselSnippetInput.vue";
import PortSnippetInput from "@/Components/Table/Snippets/Ports/PortSnippetInput.vue";
import CommoditySnippetInput from "@/Components/Table/Snippets/Addable/Commodity/CommoditySnippetInput.vue";
import TypeOfCommoditySnippetInput from "@/Components/Table/Snippets/TypeOfCommodity/TypeOfCommoditySnippetInput.vue";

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
    commodity_id: null,
    type_of_commodity_id: null,
    origin_place: null,
    port_loading: null,
    first_discharge_port: null,
    port_destination: null,
    empty_depot: null,
    terminal: null,
    vessel_id: null,
    voyage_number: null,

    // dates ---
    si_cutoff: null,
    vgm_cutoff: null,
    fcl_cutoff: null,
    estimated_departure_date: null,
    cargo_cutoff: null,
    ETA: null,
    //     ---

    shipper_id: null,
    consignee_id: null,
    notify_party_id: null,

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
        'Product',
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
        console.log(props.item);
        form.booking_number = props.item.booking_number;
        form.containers_number = props.item.containers_number;
        form.booking_status = props.item.booking_status;
        form.origin_place = props.item.origin_place;

        form.port_loading = props.item.port_loading;
        form.first_discharge_port = props.item.first_discharge_port;
        form.port_destination = props.item.port_destination;

        form.terminal = props.item.terminal;
        form.vessel_id = props.item.vessel_id;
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

        form.shipper_id = props.item.shipper_id;
        form.consignee_id = props.item.consignee_id;
        form.notify_party_id = props.item.notify_party_id;

        form.note = props.item.note;
        form.commodity_id = props.item.commodity_id;
        form.type_of_commodity_id = props.item.type_of_commodity_id;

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

//watcher for rate matches
watch([
    () => form.shipping_company,
    () => form.container,
    () => form.port_loading,
    () => form.port_destination,
], debounce((newValue) => {

    let getMatchesForm = useForm({
        container_type: form.container,
        load_port: form.port_loading,
        destination_port: form.port_destination,
        shipping_company: form.shipping_company,
    });

    let hasNullValue = newValue.some((value) => value === null);

    if (!hasNullValue) {
        getMatchesForm.post(route('v1.shipping.line.quote.get.matches'), {
            onSuccess: (response) => {
                rates.value = response.props.data;
            }
        });
    }
},2500));
</script>

<template>
    <v-dialog
        v-model="dialog"
        :persistent="true"
        width="80%"
    >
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
                        <UAutocomplete
                            class="col-sm-4"
                            v-model="form.commodity_id"
                            :items="models.products"
                            :item-title="'name'"
                            :item-value="'id'"
                            :error="form.errors.commodity_id"
                        >
                            Cargo Commodity
                        </UAutocomplete>

                        <!-- Type Of Commodity -->
                        <TypeOfCommoditySnippetInput
                            class="col-sm-4"
                            label="Type Of Commodity"
                            v-model="form.type_of_commodity_id"
                            :error="form.errors.type_of_commodity_id"
                            :items="models.type_of_commodities"
                        />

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
                        <PortSnippetInput
                            class="col-sm-4"
                            v-model="form.port_loading"
                            :items="models.ports"
                            :error="form.errors.port_loading"
                            label="Port Loading"
                        />

                        <!-- Port Destination -->
                        <PortSnippetInput
                            class="col-sm-4"
                            v-model="form.port_destination"
                            :items="models.ports"
                            :error="form.errors.port_destination"
                            label="Port Destination"
                        />

                        <!-- First Discharge Port -->
                        <PortSnippetInput
                            class="col-sm-4"
                            v-model="form.first_discharge_port"
                            :items="models.ports"
                            :error="form.errors.first_discharge_port"
                            label="First Discharge Port"
                        />

                        <!-- Empty Depot -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.depots"
                            v-model="form.empty_depot"
                            :error="form.errors.empty_depot"
                        >
                            Empty Depot
                        </UCombobox>

                        <!-- Terminal -->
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
                            v-model="form.vessel_id"
                            :items="models.vessel_code_liners"
                            :error="form.errors.vessel"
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
                            clearable
                            :error="form.errors.shipping_line_quote"
                        >
                            Rate
                        </UAutocomplete>

                        <hr>

                        <!-- ETA -->
                        <ETAInputComponent
                            @update-item="updateETA"
                            :items="form.ETA"
                            :error="form.errors"
                        />

                        <hr>

                        <!-- shipper -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            item-value="id"
                            v-model="form.shipper_id"
                            :error="form.errors.shipper_id"
                        >
                            Shipper
                        </UAutocomplete>

                        <!-- consignee -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            item-value="id"
                            v-model="form.consignee_id"
                            :error="form.errors.consignee_id"
                        >
                            Consignee
                        </UAutocomplete>

                        <!-- notify_party -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            item-value="id"
                            v-model="form.notify_party_id"
                            :error="form.errors.notify_party_id"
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
