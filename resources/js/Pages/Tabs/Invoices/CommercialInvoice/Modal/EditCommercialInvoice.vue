<script setup>
import {onBeforeMount, onBeforeUnmount, onMounted, ref, watch} from 'vue';
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import PortSnippetInput from "@/Components/Table/Snippets/Ports/PortSnippetInput.vue";
import VesselSnippetInput from "@/Components/Table/Snippets/Vessel/VesselSnippetInput.vue";
import UMultipleInput from "@/Components/UComponent/Form/UMultipleInput.vue";
import CommoditySnippetInput from "@/Components/Table/Snippets/Addable/Commodity/CommoditySnippetInput.vue";
import PaymentSnippetInput from "@/Components/Table/Snippets/Payment/PaymentSnippetInput.vue";
import BankSnippetInput from "@/Components/Table/Snippets/Bank/BankSnippetInput.vue";
import useForms from "@/Components/composables/form.js";
import useWatchers from "@/Components/composables/watchers.js";
import IncotermSnippetInput from "@/Components/Table/Snippets/Incoterm/IncotermSnippetInput.vue";
import PackingSnippetInput from "@/Components/Table/Snippets/Packing/PackingSnippetInput.vue";
import PartySnippetInput from "@/Components/Table/Snippets/Party/PartySnippetInput.vue";
import VLoadingCardText from "@/Components/VComponent/Card/VLoadingCardText.vue";
import useParties from "@/Components/composables/models/party.js";

const {models, getModels} = useModels();
const {getPartyRawData} = useParties();
const {totalWeightValueWatcher, insuredInvoiceValueWatcher, invoiceValueWatcher, invoicePortsWatcher} = useWatchers();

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
    autoClose: {
        type: Boolean,
        default: true,
    },
});

const form = useForm({
    phone: null,
    fax: null,
    export_declaration_number: null,
    prefix_invoice_number: 'AUS',
    invoice_number: null,
    import_permit_number: null,
    invoice_issue_date: null,
    contract_number: null,
    agent_reference: null,
    ss_co_bkg: null,

    export_beneficiary: {
        id: null,
        raw_data: null,
    },
    consignee: {
        id: null,
        raw_data: null,
    },
    buyer: {
        id: null,
        raw_data: null,
    },
    notify_party: {
        id: null,
        raw_data: null,
    },

    shipping_company_id: null,
    vessel_id: null,
    port_loading_id: null,
    port_discharge_id: null,
    origin_country_id: null,
    destination_country_id: null,
    final_destination_id: null,
    bl_mawb_number: null,
    terms_delivery_payment: null,
    insured_percents: 10,
    insured_value: null,
    invoice_value: null,
    shipping_mark: null,
    packages: null,
    incoterm_id: null,
    packing_id: null,
    unit_measure_id: null,
    products: null,
    payment_id: null,
    deposit_term_id: null,
    total_weight: null,
    gst: 10,
    bank_id: null,
    eta: null,
    sale_order_id: null,
    shipment_id: null,
    proforma_invoice_id: null,
});

const {dialog, close, submit, loading} = useForms(props, form);

const open = () => {
    getModels([
        'Party',
        'ShippingCompany',
        'Country',
        'Incoterm',
        'PaymentTerm',
        'VesselCodeLiner',
        'Port',
        'UnitMeasure',
        'SellerBank',
        'Product',
        'TypeOfCommodity',
        'Payment',
        'SaleOrder',
        'Shipment',
        'Packing',
        'ProformaInvoice',
    ]);

    prepareForm();
}

const prepareForm = (item) => {
    // can be SO/PROFORMA INVOICE/SHIPMENT & manual
    let renderItem;

    if (!props.item && !item) {
        return false;
    }

    if (props.item) {
        renderItem = props.item
    }

    if (item) {
        renderItem = item
    }

    form.phone = renderItem.phone || null;
    form.fax = renderItem.fax || null;
    form.export_declaration_number = renderItem.export_declaration_number || null;
    form.prefix_invoice_number = renderItem.prefix_invoice_number || 'AUS';
    form.invoice_number = renderItem.invoice_number || null;
    form.import_permit_number = renderItem.import_permit_number || null;
    form.invoice_issue_date = renderItem.invoice_issue_date || null;
    form.contract_number = renderItem.contract_number || null;
    form.agent_reference = renderItem.agent_reference || null;
    form.ss_co_bkg = renderItem.ss_co_bkg || null;

    form.export_beneficiary.id = renderItem.export_beneficiary_id || null;
    form.export_beneficiary.raw_data = renderItem.export_beneficiary_raw || getPartyRawData(renderItem.export_beneficiary) || null;
    form.consignee.id = renderItem.consignee_id || null;
    form.consignee.raw_data = renderItem.consignee_raw || getPartyRawData (renderItem.consignee)|| null;
    form.notify_party.id = renderItem.notify_party_id || null;
    form.notify_party.raw_data = renderItem.notify_party_raw || getPartyRawData (renderItem.notify_party) || null;
    form.buyer.id = renderItem.buyer_id || null;
    form.buyer.raw_data = renderItem.buyer_raw || getPartyRawData (renderItem.buyer) || null;

    form.shipping_company_id = renderItem.shipping_company_id || null;
    form.vessel_id = renderItem.vessel_id || null;
    form.port_loading_id = renderItem.port_loading_id || null;
    form.port_discharge_id = renderItem.port_discharge_id || null;
    form.origin_country_id = renderItem.origin_country_id || null;
    form.destination_country_id = renderItem.destination_country_id || null;
    form.bl_mawb_number = renderItem.bl_mawb_number || null;
    form.terms_delivery_payment = renderItem.terms_delivery_payment || null;
    form.final_destination_id = renderItem.final_destination_id || renderItem.port_destination_id || null;
    form.insured_percents = renderItem.insured_percents || 10;
    form.insured_value = renderItem.insured_value || null;
    form.invoice_value = renderItem.invoice_value || null;
    form.shipping_mark = renderItem.shipping_mark || null;
    form.packages = renderItem.packages || null;
    form.incoterm_id = renderItem.incoterm_id || null;
    form.packing_id = renderItem.packing_id || null;
    form.unit_measure_id = renderItem.unit_measure_id || null;
    form.payment_id = renderItem.payment_id || null;
    form.deposit_term_id = renderItem.deposit_term_id || null;
    form.total_weight = renderItem.total_weight || renderItem.quantity || null;
    form.gst = renderItem.gst || 10;
    form.bank_id = renderItem.bank_id || renderItem.seller_bank_id || null;
    form.products = renderItem.products || null;

    //get from shipment
    form.eta = (renderItem.etas && renderItem.etas.length) ? renderItem.etas[0].date : null;

    form.sale_order_id = renderItem.sale_order_id || null;
    form.shipment_id = renderItem.shipment_id || null;
    form.proforma_invoice_id = renderItem.proforma_invoice_id || null;
}

const salesOrder = ref(props.item ? props.item.sale_order_id : null);
const shipment = ref(props.item ? props.item.shipment_id : null);
const proformaInvoice = ref(props.item ? props.item.proforma_invoice_id : null);

// sale order watcher
watch(salesOrder, () => {
    if (salesOrder.value) {
        salesOrder.value['sale_order_id'] = salesOrder.value['id'];
        prepareForm(salesOrder.value);
    } else {
        form.reset();
    }
})

// shipment watcher
watch(shipment, () => {
    if (shipment.value) {
        if (form.sale_order_id) {
            form.shipment_id = shipment.value['id'];
            form.vessel_id = shipment.value['vessel_id'];
            form.shipping_company_id = shipment.value['shipping_line_quote']['shipping_company_id'];
        } else {
            shipment.value['shipment_id'] = shipment.value['id'];
            prepareForm(shipment.value);
        }
    } else {
        form.reset();
    }
})

// proforma invoice watcher
watch(proformaInvoice, () => {
    if (proformaInvoice.value) {
        form.proforma_invoice_id = proformaInvoice.value['id'];
    } else {
        form.proforma_invoice_id = null;
    }
})

//port(country) loading & destination watcher
invoicePortsWatcher(form, models);
//total weight watcher
totalWeightValueWatcher(form);
//insured value watcher
insuredInvoiceValueWatcher(form);
//invoice value watcher
invoiceValueWatcher(form);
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
                        @click.prevent="close"
                    ></v-btn>
                </div>

                <v-loading-card-text v-model:loading="loading" v-model:models="models">
                    <div class="d-inline-flex row g-3 mb-4 w-100">
                        <!-- Sale Order -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.sale_orders"
                            :custom-title="['title','contract_number']"
                            v-model="salesOrder"
                            return-object
                        >
                            Sale Order
                        </UAutocomplete>

                        <!-- Proforma Invoice -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.proforma_invoices"
                            :custom-title="['prefix_invoice_number','invoice_number','suffix_invoice_number']"
                            :custom-title-separator="' '"
                            v-model="proformaInvoice"
                            return-object
                        >
                            Proforma Invoice
                        </UAutocomplete>

                        <!-- Shipment -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.shipments"
                            :item-title="'booking_number'"
                            v-model="shipment"
                            return-object
                        >
                            Shipment
                        </UAutocomplete>

                        <!-- Export Benificiary -->
                        <PartySnippetInput
                            class="col-lg-3"
                            label="Export Beneficiary"
                            v-model="form.export_beneficiary"
                            :errors="form.errors"
                        ></PartySnippetInput>

                        <!-- Consignee -->
                        <PartySnippetInput
                            class="col-lg-3"
                            label="Consignee"
                            :checkboxes-options="['consignee']"
                            v-model="form.consignee"
                            :errors="form.errors"
                        ></PartySnippetInput>

                        <!-- Buyer -->
                        <PartySnippetInput
                            class="col-lg-3"
                            label="Buyer"
                            :checkboxes-options="['buyer']"
                            v-model="form.buyer"
                            :errors="form.errors"
                        ></PartySnippetInput>

                        <!-- Notify Party -->
                        <PartySnippetInput
                            class="col-lg-3"
                            label="Notify Party"
                            :checkboxes-options="['notify party']"
                            v-model="form.notify_party"
                            :errors="form.errors"
                        ></PartySnippetInput>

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

                        <!-- Export Declaration Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.export_declaration_number"
                            :error="form.errors.export_declaration_number"
                        >
                            Export Declaration Number
                        </UInput>

                        <!-- Invoice Number -->
                        <UMultipleInput label="Invoice Number" class="col-sm-4">
                            <UInput
                                style="width: 25%"
                                v-model="form.prefix_invoice_number"
                                :error="form.errors.prefix_invoice_number"
                                withoutLabel
                            />

                            <UInput
                                class="col-sm"
                                style="width: 50%"
                                type="number"
                                v-model="form.invoice_number"
                                :error="form.errors.invoice_number"
                                withoutLabel
                            />
                        </UMultipleInput>

                        <!-- Import Permit Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.import_permit_number"
                            :error="form.errors.import_permit_number"
                        >
                            Import Permit Number
                        </UInput>

                        <!-- Invoice Issue Date -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.invoice_issue_date"
                            :error="form.errors.invoice_issue_date"
                        >
                            Invoice Issue Date
                        </UDatePicker>

                        <!-- Contract Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.contract_number"
                            :error="form.errors.contract_number"
                        >
                            Contract Number
                        </UInput>

                        <!-- Agent Reference -->
                        <UInput
                            class="col-sm-2"
                            v-model="form.agent_reference"
                            :error="form.errors.agent_reference"
                        >
                            Agent Reference
                        </UInput>

                        <!-- SS/CO/BKG -->
                        <UInput
                            class="col-sm-2"
                            v-model="form.ss_co_bkg"
                            :error="form.errors.ss_co_bkg"
                        >
                            SS/CO/BKG
                        </UInput>

                        <!-- Shipping Company -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.shipping_companies"
                            :item-value="'id'"
                            v-model="form.shipping_company_id"
                            :error="form.errors.shipping_company_id"
                        >
                            Shipping Company
                        </UAutocomplete>

                        <!-- Vessel -->
                        <VesselSnippetInput
                            class="col-sm-4"
                            v-model="form.vessel_id"
                            :items="models.vessel_code_liners"
                            :error="form.errors.vessel_id"
                        />

                        <!-- Port Discharge -->
                        <PortSnippetInput
                            class="col-sm-4"
                            label="Port Discharge"
                            v-model="form.port_discharge_id"
                            :items="models.ports"
                            :error="form.errors.port_discharge_id"
                            return-id
                        />

                        <!-- Port Loading -->
                        <PortSnippetInput
                            class="col-sm-3"
                            label="Port Loading"
                            v-model="form.port_loading_id"
                            :items="models.ports"
                            :error="form.errors.port_loading_id"
                            return-id
                        />

                        <!-- Origin Country -->
                        <UAutocomplete
                            class="col-sm-3"
                            :items="models.countries"
                            :item-value="'id'"
                            v-model="form.origin_country_id"
                            :error="form.errors.origin_country_id"
                        >
                            Origin Country
                        </UAutocomplete>

                        <!-- Final Destination -->
                        <PortSnippetInput
                            class="col-sm-3"
                            label="Final Destination"
                            v-model="form.final_destination_id"
                            :items="models.ports"
                            :error="form.errors.final_destination_id"
                            return-id
                        />

                        <!-- Destination Country -->
                        <UAutocomplete
                            class="col-sm-3"
                            :items="models.countries"
                            :item-value="'id'"
                            v-model="form.destination_country_id"
                            :error="form.errors.destination_country_id"
                        >
                            Destination Country
                        </UAutocomplete>

                        <!-- BILL of LADING / MAWB -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.bl_mawb_number"
                            :error="form.errors.bl_mawb_number"
                        >
                            BILL of LADING / MAWB
                        </UInput>

                        <!-- Shipping Mark -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.shipping_mark"
                            :error="form.errors.shipping_mark"
                        >
                            Shipping Mark
                        </UInput>

                        <!-- Invoice Value -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.invoice_value"
                            :error="form.errors.invoice_value"
                        >
                            Invoice Value
                        </UInput>

                        <!-- Insured Percents -->
                        <UInput
                            class="col-sm-2"
                            type="number"
                            v-model="form.insured_percents"
                            :error="form.errors.insured_percents"
                        >
                            Insured Percents (%)
                        </UInput>

                        <!-- Insured Value -->
                        <UInput
                            class="col-sm-2"
                            type="number"
                            step="0.1"
                            v-model="form.insured_value"
                            :error="form.errors.insured_value"
                        >
                            Insured Value
                        </UInput>

                        <!-- Packages -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.packages"
                            :error="form.errors.packages"
                        >
                            Packages
                        </UInput>

                        <!-- Incoterm -->
                        <IncotermSnippetInput
                            class="col-sm-4"
                            :items="models.incoterms"
                            v-model="form.incoterm_id"
                            :error="form.errors.incoterm_id"
                        />

                        <!-- Product -->
                        <CommoditySnippetInput
                            v-model="form.products"
                            :models="models"
                            :errors="form.errors"
                        />

                        <!-- Payment -->
                        <PaymentSnippetInput
                            class="col-sm-6"
                            label="Payment"
                            v-model="form.payment_id"
                            :items="models.payments"
                            :error="form.errors.payment_id"
                            return-id
                        />

                        <!-- Deposit Term -->
                        <UAutocomplete
                            class="col-sm-6"
                            :items="models.payment_terms"
                            :item-value="'id'"
                            v-model="form.deposit_term_id"
                            :error="form.errors.deposit_term_id"
                        >
                            Deposit Term
                        </UAutocomplete>

                        <!-- Total Weight -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.total_weight"
                            :error="form.errors.total_weight"
                        >
                            Total Weight
                        </UInput>

                        <!-- Unit Measure -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.unit_measures"
                            :item-value="'id'"
                            v-model="form.unit_measure_id"
                            :error="form.errors.unit_measure_id"
                        >
                            Unit Measure
                        </UAutocomplete>

                        <!-- GST -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.gst"
                            :error="form.errors.gst"
                        >
                            GST (%)
                        </UInput>

                        <!-- Packing -->
                        <PackingSnippetInput
                            class="col-sm-12"
                            :items="models.packings"
                            v-model="form.packing_id"
                            :error="form.errors.packing_id"
                        />

                        <!-- Terms Delivery & Payment -->
                        <UInput
                            class="col-sm-12"
                            style="height: 150px"
                            type="textarea"
                            v-model="form.terms_delivery_payment"
                            :error="form.errors.terms_delivery_payment"
                        >
                            Terms Delivery & Payment
                        </UInput>

                        <h3 class="mt-8"> Additional Information</h3>

                        <!-- Bank -->
                        <BankSnippetInput
                            class="col-sm-6"
                            label="Bank"
                            v-model="form.bank_id"
                            :items="models.banks"
                            :error="form.errors.bank_id"
                            return-id
                        />
                    </div>
                </v-loading-card-text>

                <v-card-actions>
                    <button
                        v-if="!autoClose"
                        class="btn btn-primary btn-lg mr-auto ml-3"
                        @click.prevent="close()"
                    >
                        Close
                    </button>

                    <button class="btn btn-primary btn-lg ml-auto mr-3" :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing">Save
                    </button>
                </v-card-actions>
            </v-card>
        </form>
    </v-dialog>
</template>

<style scoped>

</style>
