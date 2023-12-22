<script setup>
import {inject, ref, watch} from 'vue';
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import AttachmentQualityPhotos from "@/Components/Table/Parts/AttachmentQualityPhotos.vue";
import ETAInputComponent from "@/Components/Table/Parts/ETAInputComponent.vue";
import DocumentSnippetInput from "@/Components/Table/Snippets/Document/DocumentSnippetInput.vue";
import OtherTermSnippetInput from "@/Components/Table/Snippets/OtherTerms/OtherTermSnippetInput.vue";
import ContractTermSnippetInput from "@/Components/Table/Snippets/ContractTerms/ContractTermSnippetInput.vue";
import PortSnippetInput from "@/Components/Table/Snippets/Ports/PortSnippetInput.vue";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import VesselSnippetInput from "@/Components/Table/Snippets/Vessel/VesselSnippetInput.vue";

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
    }
});

const dialog = ref(false);

const form = useForm({
    logo: null,
    title: null,
    invoice_number: null,
    invoice_issue_date: null,
    contract_number: null,

    buyer: null,
    exporter: null,
    consignee: null,
    notify_party: null,
    shipping_company: null,
    origin_country: null,
    destination_country: null,

    // BILL OF LADING // ( none)
    incoterm: null,
    payment_terms: null,
    vessel: null,
    port_loading: null,
    port_discharge: null,
    port_destination: null,

    insured_value: null,
    mark: null,
    number_of_packing: null,

    unit_measure: null,

    description_of_goods: null,
    net_cargo_weight: null,
    unit_price: null,
    total_value: null,
    deposit_paid: null,
    balance_due: null,

    ETA: null,

    bank: {
        title: null,
        bank_name: null,
        swift_code: null,
        account_number: null,
        address: null,
    },

    additional_information: null,
    lc_number: null,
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
        form.logo = props.item.logo;
        form.title = props.item.title;
        form.invoice_number = props.item.invoice_number;
        form.invoice_issue_date = props.item.invoice_issue_date;
        form.contract_number = props.item.contract_number;

        form.buyer = props.item.buyer;
        form.exporter = props.item.exporter;
        form.consignee = props.item.consignee;
        form.notify_party = props.item.notify_party;
        form.shipping_company = props.item.shipping_company;
        form.origin_country = props.item.origin_country;
        form.destination_country = props.item.destination_country;

        // BILL OF LADING // ( none)
        form.incoterm = props.item.incoterm;

        if (props.item.payment_terms) {
            form.payment_terms = props.item.payment_terms.map(term => term.name);
        }

        form.vessel = props.item.vessel;
        form.port_loading = props.item.port_loading;
        form.port_discharge = props.item.port_discharge;
        form.port_destination = props.item.port_destination;

        form.insured_value = props.item.insured_value;
        form.mark = props.item.mark;
        form.number_of_packing = props.item.number_of_packing;

        form.unit_measure = props.item.unit_measure;

        form.description_of_goods = props.item.description_of_goods;
        form.net_cargo_weight = props.item.net_cargo_weight;
        form.unit_price = props.item.unit_price;
        form.total_value = props.item.total_value;
        form.deposit_paid = props.item.deposit_paid;
        form.balance_due = props.item.balance_due;

        form.ETA = props.item.etas;

        form.bank = props.item.bank;

        form.additional_information = props.item.additional_information;
        form.lc_number = props.item.lc_number;
    }
}

const updateETA = (value) => {
    form.ETA = value;
}

//bank watcher
watch(() => form.bank.title, (value) => {
    if (typeof value === 'object' && value != null) {
        form.bank.title = value.title;
        form.bank.bank_name = value.bank_name;
        form.bank.swift_code = value.swift_code;
        form.bank.swift_code = value.swift_code;
        form.bank.account_number = value.account_number;
        form.bank.address = value.address;
    } else if (typeof value === 'string') {
        form.bank.title = value;
    } else {
        form.bank = {
            title: null,
            bank_name: null,
            swift_code: null,
            account_number: null,
            address: null,
        };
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
                        <!-- Title -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.title"
                            :error="form.errors.title"
                        >
                            Title
                        </UInput>

                        <!-- Invoice Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.invoice_number"
                            :error="form.errors.invoice_number"
                        >
                            Invoice Number
                        </UInput>

                        <!-- Invoice Issue Date -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.invoice_issue_date"
                            :error="form.errors.invoice_issue_date"
                            :default-date="new Date()"
                        >
                            Invoice Issue Date
                        </UDatePicker>

                        <!-- Contract Number -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.contract_number"
                            :error="form.errors.contract_number"
                        >
                            Contract Number
                        </UInput>

                        <!-- Buyer -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.buyer"
                            :error="form.errors.buyer"
                            return-object
                        >
                            Buyer
                        </UAutocomplete>

                        <!-- Exporter -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.exporter"
                            :error="form.errors.exporter"
                            return-object
                        >
                            Exporter
                        </UAutocomplete>

                        <!-- Consignee -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.consignee"
                            :error="form.errors.consignee"
                            return-object
                        >
                            Consignee
                        </UAutocomplete>

                        <!-- Notify Party -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.notify_party"
                            :error="form.errors.notify_party"
                            return-object
                        >
                            Notify Party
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

                        <!-- Origin Country -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            api-route-name="countries.get"
                            v-model="form.origin_country"
                            :items="models.countries"
                            :error="form.errors.origin_country"
                        >
                            Origin Country
                        </ULazyAutocompleteInput>

                        <!-- Destination Country -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            api-route-name="countries.get"
                            v-model="form.destination_country"
                            :items="models.countries"
                            :error="form.errors.destination_country"
                        >
                            Destination Country
                        </ULazyAutocompleteInput>

                        <!-- Incoterm -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.incoterms"
                            :item-title="'title'"
                            v-model="form.incoterm"
                            :error="form.errors.incoterm"
                        >
                            Incoterm
                        </UCombobox>

                        <!-- Payment Terms -->
                        <UCombobox
                            class="col-sm-6"
                            :items="models.payment_terms"
                            v-model="form.payment_terms"
                            :error="form.errors.payment_terms"
                            multiple
                            trim-selected-title
                        >
                            Payment Terms
                        </UCombobox>

                        <!-- Vessel -->
                        <VesselSnippetInput
                            class="col-sm-4"
                            v-model="form.vessel"
                            :items="models.vessel_code_liners"
                            :error="form.errors.vessel"
                            :multiple="false"
                        />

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

                        <!-- Port Discharge -->
                        <PortSnippetInput
                            class="col-sm-4"
                            v-model="form.port_discharge"
                            :items="models.ports"
                            :error="form.errors.port_discharge"
                            label="Port Discharge"
                        />

                        <!-- Insured Value -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.01"
                            v-model="form.insured_value"
                            :error="form.errors.insured_value"
                        >
                            Insured Value
                        </UInput>

                        <!-- Mark -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.mark"
                            :error="form.errors.mark"
                        >
                            Mark
                        </UInput>

                        <!-- Number of Packing -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.number_of_packing"
                            :error="form.errors.number_of_packing"
                        >
                            Number of Packing
                        </UInput>

                        <!-- Unit Measure -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.unit_measures"
                            v-model="form.unit_measure"
                            :error="form.errors.unit_measure"
                            return-object
                        >
                            Unit Measure
                        </UAutocomplete>

                        <!--  Description of Goods -->
                        <UInput
                            class="col-sm-12"
                            style="min-height: 155px"
                            :type="'textarea'"
                            v-model="form.description_of_goods"
                            :error="form.errors.description_of_goods"
                        >
                            Description of Goods
                        </UInput>

                        <!-- Net Cargo Weight -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.01"
                            v-model="form.net_cargo_weight"
                            :error="form.errors.net_cargo_weight"
                        >
                            Net Cargo Weight
                        </UInput>

                        <!-- Unit Price -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.01"
                            v-model="form.unit_price"
                            :error="form.errors.unit_price"
                        >
                            Unit Price
                        </UInput>

                        <!-- Total Value -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.01"
                            v-model="form.total_value"
                            :error="form.errors.total_value"
                        >
                            Total Value
                        </UInput>

                        <!-- Deposit Paid -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.01"
                            v-model="form.deposit_paid"
                            :error="form.errors.deposit_paid"
                        >
                            Deposit Paid
                        </UInput>

                        <!-- Balance Due -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.01"
                            v-model="form.balance_due"
                            :error="form.errors.balance_due"
                        >
                            Balance Due
                        </UInput>

                        <hr>

                        <!-- ETA -->
                        <ETAInputComponent
                            @update-item="updateETA"
                            :items="form.ETA"
                            :error="form.errors.ETA"
                        />

                        <hr>

                        <h3> Bank Details</h3>
                        <!-- Bank Details -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.seller_banks"
                            :item-title="'title'"
                            v-model="form.bank.title"
                            :error="form.errors['bank.title']"
                            return-object
                        >
                            Bank Title
                        </UCombobox>

                        <!-- Bank Name -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.bank.bank_name"
                            :error="form.errors['bank.bank_name']"
                        >
                            Bank Name
                        </UInput>

                        <!-- Account Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.bank.account_number"
                            :error="form.errors['bank.account_number']"
                        >
                            Account Number
                        </UInput>

                        <!-- Swift Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.bank.swift_code"
                            :error="form.errors['bank.swift_code']"
                        >
                            Swift Code
                        </UInput>

                        <!-- Address -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.bank.address"
                            :error="form.errors['bank.address']"
                        >
                            Address
                        </UInput>

                        <hr>

                        <!--  Additional Information -->
                        <UInput
                            class="col-sm-12"
                            style="min-height: 155px"
                            :type="'textarea'"
                            v-model="form.additional_information"
                            :error="form.errors.additional_information"
                        >
                            Additional Information
                        </UInput>

                        <!--  LC Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.lc_number"
                            :error="form.errors.lc_number"
                        >
                            LC Number
                        </UInput>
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
