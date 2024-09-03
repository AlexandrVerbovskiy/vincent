<script setup>
import {ref, watch} from 'vue';
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import useModels from "@/Components/composables/models/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import debounce from 'lodash.debounce'
import ETAInputComponent from "@/Components/Table/Parts/ETAInputComponent.vue";
import VesselSnippetInput from "@/Components/Table/Snippets/Vessel/VesselSnippetInput.vue";
import PortSnippetInput from "@/Components/Table/Snippets/Ports/PortSnippetInput.vue";
import TypeOfCommoditySnippetInput from "@/Components/Table/Snippets/TypeOfCommodity/TypeOfCommoditySnippetInput.vue";
import useForms from "@/Components/composables/form.js";
import UDialogHeaderDefault from "@/Components/UComponent/Dialogs/Headers/UDialogHeaderDefault.vue";
import VLoadingCardText from "@/Components/VComponent/Card/VLoadingCardText.vue";
import PartySnippetInput from "@/Components/Table/Snippets/Party/PartySnippetInput.vue";
import useParties from "@/Components/composables/models/party.js";
import ContainerSnippetInput from "@/Components/Table/Snippets/Container/ContainerSnippetInput.vue";
import RateInput from "@/Pages/Tabs/Shipments/Shipment/Snippets/RateInput.vue";
import EstimatedTimeArrivalInput from "@/Components/Table/Snippets/Addable/ETA/EstimatedTimeArrivalInput.vue";
import useInertiaForm from "@/Components/composables/inertiaForm.js";
import UReplaceInput from "@/Components/UComponent/Form/UReplaceInput.vue";

const inertiaForm = useInertiaForm();
const {models, getModels} = useModels();
const {getPartyRawData} = useParties();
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
    createFrom: {
        type: [String, null],
        default: null,
    }
});

let form = inertiaForm.get({
    booking_number: null,
    shipping_line_quote_id: null,
    shipping_company_id: null,
    container_id: null,
    containers_number: null,
    booking_status: null,
    commodity_id: null,
    type_of_commodity_id: null,
    origin_place_id: null,
    port_loading_id: null,
    port_destination_id: null,
    first_discharge_port_id: null,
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

    shipper: {
        id: null,
        raw_data: null,
    },
    consignee: {
        id: null,
        raw_data: null,
    },
    notify_party: {
        id: null,
        raw_data: null,
    },

    hs_code: null,
    quote_reference: null,
    note: null,

    sale_order_id: null,
});

const {dialog, close, submit, loading} = useForms(props, form);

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
        'SaleOrder',
    ]);
    prepareForm();
}

const prepareForm = (item) => {
    inertiaForm.prepare(item, props, form, (renderItem) => {
        form.booking_number = renderItem.booking_number || null;
        form.containers_number = renderItem.containers_number || null;
        form.container_id = renderItem.container_id || null;
        form.booking_status = renderItem.booking_status || null;
        form.origin_place_id = renderItem.origin_place_id || renderItem.origin_country_id || null;

        form.port_loading_id = renderItem.port_loading_id || renderItem.load_port_id || null;
        form.port_destination_id = renderItem.port_destination_id || renderItem.destination_port_id || null;
        form.first_discharge_port_id = renderItem.first_discharge_port_id || null;

        form.terminal = renderItem.terminal || null;
        form.vessel_id = renderItem.vessel_id || null;
        form.voyage_number = renderItem.voyage_number || null;

        // dates ---
        form.si_cutoff = renderItem.si_cutoff || null;
        form.vgm_cutoff = renderItem.vgm_cutoff || null;
        form.fcl_cutoff = renderItem.fcl_cutoff || null;
        form.estimated_departure_date = renderItem.estimated_departure_date || null;
        form.cargo_cutoff = renderItem.cargo_cutoff || null;
        form.ETA = renderItem.etas || null;

        //     ---
        form.hs_code = renderItem.hs_code || null;
        form.quote_reference = renderItem.quote_reference || null;

        form.shipper.id = renderItem.shipper_id || null;
        form.shipper.raw_data = renderItem.shipper_raw || getPartyRawData(renderItem.shipper) || null;
        form.consignee.id = renderItem.consignee_id || null;
        form.consignee.raw_data = renderItem.consignee_raw || getPartyRawData(renderItem.consignee) || null;
        form.notify_party.id = renderItem.notify_party_id || null;
        form.notify_party.raw_data = renderItem.notify_party_raw || getPartyRawData(renderItem.notify_party) || null;

        form.note = renderItem.note || null;
        form.commodity_id = renderItem.commodity_id || null;
        form.type_of_commodity_id = renderItem.type_of_commodity_id || renderItem.commodity_type_id || null;

        form.empty_depot = renderItem.empty_depot && renderItem.empty_depot.name || null;
        form.shipping_company_id = renderItem.shipping_line_quote && renderItem.shipping_line_quote.shipping_company_id || renderItem.shipping_company_id || null;

        form.sale_order_id = renderItem.sale_order_id || null;
        form.shipping_line_quote_id = renderItem.shipping_line_quote_id || null;
    });
}

const onReplaceSaleOrder = (saleOrder) => {
    saleOrder.sale_order_id = saleOrder.id;
    prepareForm(saleOrder);
}

const onReplaceShippingLineQuote = (shippingLineQuote) => {
    shippingLineQuote.shipping_line_quote_id = shippingLineQuote.id;
    prepareForm(shippingLineQuote);
}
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
                <u-dialog-header-default @on:close="close" :title="button.headerModal"/>

                <v-loading-card-text v-model:loading="loading" v-model:models="models">
                    <!-- Sale Order -->
                    <UReplaceInput
                        v-model="form.sale_order_id"
                        :custom-title="['title','contract_number']"
                        :items="models.sale_orders"
                        class="col-sm-6"
                        @on:replace="onReplaceSaleOrder"
                    >
                        Sale Order
                    </UReplaceInput>

                    <!-- Rate -->
                    <rate-input
                        v-model="form.shipping_line_quote_id"
                        v-model:error="form.errors.shipping_line_quote_id"
                        class="col-sm-6"
                        label="Rate"
                        @on:replace="onReplaceShippingLineQuote"
                    />

                    <!-- Booking Number -->
                    <UInput
                        class="col-sm-3"
                        v-model="form.booking_number"
                        v-model:error="form.errors.booking_number"
                    >
                        Booking Number
                    </UInput>

                    <!--  HS Code -->
                    <UInput
                        class="col-sm-3"
                        v-model="form.hs_code"
                        v-model:error="form.errors.hs_code"
                    >
                        HS Code
                    </UInput>

                    <!-- Quote Reference -->
                    <UInput
                        class="col-sm-3"
                        v-model="form.quote_reference"
                        v-model:error="form.errors.quote_reference"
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
                        v-model:error="form.errors.booking_status"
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
                        v-model:error="form.errors.commodity_id"
                    >
                        Cargo Commodity
                    </UAutocomplete>

                    <!-- Type Of Commodity -->
                    <TypeOfCommoditySnippetInput
                        class="col-sm-4"
                        label="Type Of Commodity"
                        v-model="form.type_of_commodity_id"
                        v-model:error="form.errors.type_of_commodity_id"
                        :items="models.type_of_commodities"
                    />

                    <!-- origin_place -->
                    <UAutocomplete
                        class="col-sm-4"
                        :items="models.countries"
                        v-model="form.origin_place_id"
                        v-model:error="form.errors.origin_place_id"
                    >
                        Origin Place
                    </UAutocomplete>

                    <!-- Shipping Company -->
                    <UAutocomplete
                        class="col-sm-4"
                        :items="models.shipping_companies"
                        v-model="form.shipping_company_id"
                        v-model:error="form.errors.shipping_company_id"
                    >
                        Shipping Company
                    </UAutocomplete>

                    <!-- Container -->
                    <ContainerSnippetInput
                        class="col-sm-4"
                        :items="models.containers"
                        v-model="form.container_id"
                        v-model:error="form.errors.container_id"
                    />

                    <!-- Number of Containers -->
                    <UInput
                        class="col-sm-4"
                        :type="'number'"
                        v-model="form.containers_number"
                        v-model:error="form.errors.containers_number"
                    >
                        Number of Containers
                    </UInput>

                    <!-- Port Loading -->
                    <PortSnippetInput
                        class="col-sm-4"
                        v-model="form.port_loading_id"
                        :items="models.ports"
                        v-model:error="form.errors.port_loading_id"
                        label="Port Loading"
                        return-id
                    />

                    <!-- Port Destination -->
                    <PortSnippetInput
                        class="col-sm-4"
                        v-model="form.port_destination_id"
                        :items="models.ports"
                        v-model:error="form.errors.port_destination_id"
                        label="Port Destination"
                        return-id
                    />

                    <!-- First Discharge Port -->
                    <PortSnippetInput
                        class="col-sm-4"
                        v-model="form.first_discharge_port_id"
                        :items="models.ports"
                        v-model:error="form.errors.first_discharge_port_id"
                        label="First Discharge Port"
                        return-id
                    />

                    <!-- Empty Depot -->
                    <UCombobox
                        class="col-sm-4"
                        :items="models.depots"
                        v-model="form.empty_depot"
                        v-model:error="form.errors.empty_depot"
                    >
                        Empty Depot
                    </UCombobox>

                    <!-- Terminal -->
                    <UAutocomplete
                        class="col-sm-4"
                        :items="models.terminals"
                        v-model="form.terminal"
                        v-model:error="form.errors.terminal"
                        return-object
                    >
                        Terminal
                    </UAutocomplete>

                    <!-- Vessel -->
                    <VesselSnippetInput
                        class="col-sm-4"
                        v-model="form.vessel_id"
                        :items="models.vessel_code_liners"
                        v-model:error="form.errors.vessel"
                    />

                    <!-- voyage_number -->
                    <UInput
                        class="col-sm-4"
                        v-model="form.voyage_number"
                        v-model:error="form.errors.voyage_number"
                    >
                        Voyage Number
                    </UInput>

                    <!-- estimated_departure_date -->
                    <UDatePicker
                        class="col-sm-4"
                        v-model="form.estimated_departure_date"
                        v-model:error="form.errors.estimated_departure_date"
                    >
                        Estimated Departure Date
                    </UDatePicker>

                    <!-- si_cutoff -->
                    <UDatePicker
                        class="col-sm-4"
                        v-model="form.si_cutoff"
                        v-model:error="form.errors.si_cutoff"
                    >
                        SI Cutoff
                    </UDatePicker>

                    <!-- vgm_cutoff -->
                    <UDatePicker
                        class="col-sm-4"
                        v-model="form.vgm_cutoff"
                        v-model:error="form.errors.vgm_cutoff"
                    >
                        VGM Cutoff
                    </UDatePicker>

                    <!-- fcl_cutoff -->
                    <UDatePicker
                        class="col-sm-4"
                        v-model="form.fcl_cutoff"
                        v-model:error="form.errors.fcl_cutoff"
                    >
                        FCL Cutoff
                    </UDatePicker>

                    <!-- cargo_cutoff -->
                    <UDatePicker
                        class="col-sm-4"
                        v-model="form.cargo_cutoff"
                        v-model:error="form.errors.cargo_cutoff"
                    >
                        Cargo Cutoff
                    </UDatePicker>

                    <hr>

                    <!-- ETA -->
                    <EstimatedTimeArrivalInput
                        v-model="form.ETA"
                        :models="models"
                        :errors="form.errors"
                    />

                    <hr>

                    <!-- Shipper -->
                    <PartySnippetInput
                        class="col-lg-4"
                        label="Shipper"
                        v-model="form.shipper"
                        :errors="form.errors"
                    ></PartySnippetInput>

                    <!-- Consignee -->
                    <PartySnippetInput
                        class="col-lg-4"
                        label="Consignee"
                        v-model="form.consignee"
                        :errors="form.errors"
                    ></PartySnippetInput>

                    <!-- Notify Party -->
                    <PartySnippetInput
                        class="col-lg-4"
                        label="Notify Party"
                        v-model="form.notify_party"
                        :errors="form.errors"
                    ></PartySnippetInput>

                    <hr>

                    <UInput
                        class="col-sm-12"
                        :type="'textarea'"
                        v-model="form.note"
                        v-model:error="form.errors.note"
                    >
                        Internal Note
                    </UInput>
                </v-loading-card-text>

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
