<script setup>
import {inject, onMounted, ref, watch, watchEffect} from 'vue';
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
import {el} from "vuetify/locale";

const loadFromServer = inject("loadFromServer");
const routes = inject('routes');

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
    autoClose: {
        type: Boolean,
        default: true,
    },
});

const dialog = ref(false);

const GST = ref(10); // default value

const form = useForm({
    export_beneficiary_id: null,
    phone: null,
    fax: null,
    export_declaration_number: null,
    prefix_invoice_number: 'AUS',
    invoice_number: null,
    suffix_invoice_number: null,
    import_permit_number: null,
    invoice_issue_date: null,
    contract_number: null,
    agent_reference: null,
    ss_co_bkg: null,
    consignee_id: null,
    buyer_id: null,
    shipping_company_id: null,
    notify_party_id: null,
    vessel_id: null,
    port_loading_id: null,
    port_discharge_id: null,
    origin_country_id: null,
    destination_country_id: null,
    bl_mawb_number: null,
    terms_delivery_payment: null,
    final_destination_id: null,
    insured_value: null,
    shipping_mark: null,
    packages: null,
    unit_measure_id: null,
    commodity_id: null,
    payment_id: null,
    deposit_term_id: null,
    unit_price: null,
    total_weight: null,
    gst: GST.value,
    bank_id: null,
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
        'Party',
        'ShippingCompany',
        'Country',
        'Incoterm',
        'PaymentTerm',
        'VesselCodeLiner',
        'Port',
        'UnitMeasure',
        'SellerBank',
        'Commodity',
        'Payment',
        'SaleOrder',
    ]);

    prepareForm();
}
const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}
const prepareForm = (item) => {
    let renderItem;

    if (!props.item && !item){
        return false;
    }

    if (props.item) {
        renderItem = props.item
    }

    if (item){
        renderItem = item
    }

    form.export_beneficiary_id = renderItem.export_beneficiary_id || renderItem.seller_id;
    form.phone = renderItem.phone;
    form.fax = renderItem.fax;
    form.export_declaration_number = renderItem.export_declaration_number;
    form.prefix_invoice_number = renderItem.prefix_invoice_number;
    form.invoice_number = renderItem.invoice_number;
    form.suffix_invoice_number = renderItem.suffix_invoice_number;
    form.import_permit_number = renderItem.import_permit_number;
    form.invoice_issue_date = renderItem.invoice_issue_date;
    form.contract_number = renderItem.contract_number;
    form.agent_reference = renderItem.agent_reference;
    form.ss_co_bkg = renderItem.ss_co_bkg;
    form.consignee_id = renderItem.consignee_id || renderItem.bl_instructions.consignee_id;
    form.buyer_id = renderItem.buyer_id;
    form.shipping_company_id = renderItem.shipping_company_id;
    form.notify_party_id = renderItem.notify_party_id || renderItem.bl_instructions.notify_party_id;
    form.vessel_id = renderItem.vessel_id;
    form.port_loading_id = renderItem.port_loading_id;
    form.port_discharge_id = renderItem.port_discharge_id;
    form.origin_country_id = renderItem.origin_country_id;
    form.destination_country_id = renderItem.destination_country_id;
    form.bl_mawb_number = renderItem.bl_mawb_number;
    form.terms_delivery_payment = renderItem.terms_delivery_payment;
    form.final_destination_id = renderItem.final_destination_id || renderItem.port_destination_id;
    form.insured_value = renderItem.insured_value;
    form.shipping_mark = renderItem.shipping_mark;
    form.packages = renderItem.packages;
    form.unit_measure_id = renderItem.unit_measure_id;
    form.commodity_id = renderItem.commodity_id;
    form.payment_id = renderItem.payment_id;
    form.deposit_term_id = renderItem.deposit_term_id;
    form.unit_price = renderItem.unit_price;
    form.total_weight = renderItem.total_weight || renderItem.quantity;
    form.gst = renderItem.gst || GST.value;
    form.bank_id = renderItem.bank_id || renderItem.seller_bank_id;
}

const salesOrder = ref();

watch(salesOrder, () => {
    if (salesOrder.value){
        prepareForm(salesOrder.value);
    }else {
        form.reset();
    }
})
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

                <v-card-text class="edit-modal-body">
                    <div class="d-inline-flex row g-3 mb-4 w-100">
                        <!-- Sale Order -->
                        <UAutocomplete
                            class="col-sm-12"
                            :items="models.sale_orders"
                            :custom-title="['title','contract_number']"
                            v-model="salesOrder"
                            return-object
                        >
                            Sale Order
                        </UAutocomplete>

                        <!-- Export Benificiary -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            :item-value="'id'"
                            v-model="form.export_beneficiary_id"
                            :error="form.errors.export_beneficiary_id"
                        >
                            Export/Beneficiary
                        </UAutocomplete>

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
                                class="col-sm-6"
                                style="width: 50%"
                                type="number"
                                v-model="form.invoice_number"
                                :error="form.errors.invoice_number"
                                withoutLabel
                            />

                            <!-- Suffix -->
                            <UAutocomplete
                                style="width: 25%"
                                :items="['A','B','C','D','E','F','G']"
                                v-model="form.suffix_invoice_number"
                                :error="form.errors.suffix_invoice_number"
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

                        <!-- Consignee -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            :item-value="'id'"
                            v-model="form.consignee_id"
                            :error="form.errors.consignee_id"
                        >
                            Consignee
                        </UAutocomplete>

                        <!-- Buyer -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            :item-value="'id'"
                            v-model="form.buyer_id"
                            :error="form.errors.buyer_id"
                        >
                            Buyer
                        </UAutocomplete>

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

                        <!-- Notify Party -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            :item-value="'id'"
                            v-model="form.notify_party_id"
                            :error="form.errors.notify_party_id"
                        >
                            Notify Party
                        </UAutocomplete>

                        <!-- Vessel -->
                        <VesselSnippetInput
                            class="col-sm-4"
                            v-model="form.vessel_id"
                            :items="models.vessel_code_liners"
                            :error="form.errors.vessel_id"
                        />

                        <!-- Port Loading -->
                        <PortSnippetInput
                            class="col-sm-4"
                            label="Port Loading"
                            v-model="form.port_loading_id"
                            :items="models.ports"
                            :error="form.errors.port_loading_id"
                            return-id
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

                        <!-- Origin Country -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.countries"
                            :item-value="'id'"
                            v-model="form.origin_country_id"
                            :error="form.errors.origin_country_id"
                        >
                            Origin Country
                        </UAutocomplete>

                        <!-- Destination Country -->
                        <UAutocomplete
                            class="col-sm-4"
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

                        <!-- Final Destination -->
                        <PortSnippetInput
                            class="col-sm-4"
                            label="Final Destination"
                            v-model="form.final_destination_id"
                            :items="models.ports"
                            :error="form.errors.final_destination_id"
                            return-id
                        />

                        <!-- Insured Value -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.insured_value"
                            :error="form.errors.insured_value"
                        >
                            Insured Value
                        </UInput>

                        <!-- Shipping Mark -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.shipping_mark"
                            :error="form.errors.shipping_mark"
                        >
                            Shipping Mark
                        </UInput>

                        <!-- Packages -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.packages"
                            :error="form.errors.packages"
                        >
                            Packages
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

                        <!-- Product -->
                        <CommoditySnippetInput
                            class="col-sm-4"
                            label="Product"
                            v-model="form.commodity_id"
                            :items="models.commodities"
                            :error="form.errors.commodity_id"
                            return-id
                        />

                        <!-- Payment -->
                        <PaymentSnippetInput
                            class="col-sm-4"
                            label="Payment"
                            v-model="form.payment_id"
                            :items="models.payments"
                            :error="form.errors.payment_id"
                            return-id
                        />

                        <!-- Deposit Term -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.payment_terms"
                            :item-value="'id'"
                            v-model="form.deposit_term_id"
                            :error="form.errors.deposit_term_id"
                        >
                            Deposit Term
                        </UAutocomplete>

                        <!-- Unit Price -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.unit_price"
                            :error="form.errors.unit_price"
                        >
                            Unit Price
                        </UInput>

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

                        <!-- GST -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.gst"
                            :error="form.errors.gst"
                        >
                            GST (%)
                        </UInput>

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
                </v-card-text>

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
