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
import ETAInputComponent from "@/Components/Table/Parts/ETAInputComponent.vue";
import AttachmentsComponent from "@/Components/Table/Parts/AttachmentsComponent.vue";
import OtherTermSnippetInput from "@/Components/Table/Snippets/OtherTerms/OtherTermSnippetInput.vue";
import ContractTermSnippetInput from "@/Components/Table/Snippets/ContractTerms/ContractTermSnippetInput.vue";
import DocumentHeadingSnippetInput from "@/Components/Table/Snippets/DocumentHeading/DocumentHeadingSnippetInput.vue";
import PortSnippetInput from "@/Components/Table/Snippets/Ports/PortSnippetInput.vue";
import CommoditySnippetInput from "@/Components/Table/Snippets/Addable/Commodity/CommoditySnippetInput.vue";
import PaymentSnippetInput from "@/Components/Table/Snippets/Payment/PaymentSnippetInput.vue";
import {el} from "vuetify/locale";

const loadFromServer = inject("loadFromServer");
const routes = inject('routes');

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: Object,
        default: {
            item: {
                attachments: [],
            }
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

let form = useForm({
    po_number: null,
    title: null,
    contract_date: null,
    buyer: null,
    seller: null,
    commodity_id: null,
    type_of_commodity: null,
    quantity: null,
    quantity_tolerance: null,
    currency: null,
    unit_measure: null,
    unit_price: null,
    port_loading: null,
    latest_date_shipment: null,
    incoterm: null,
    packing: null,
    payment: null,
    payment_id: null,
    origin_country: null,
    contract_value: null,
    payment_terms: null,
    ETA: null,
    loading: null,
    loading_prefix: null,
    loading_suffix: null,
    contract_terms: null,
    note: {
        other_note: null,
    },
    attachments: null,
    additional_conditions: false,
    heading: null,
    other_terms: null,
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
        'Product',
        'TypeOfCommodity',
        'Currency',
        'UnitMeasure',
        'Port',
        'Incoterm',
        'Packing',
        'Payment',
        'PaymentTerm',
        'OtherTerm',
        'Country',
        'ContractTerm',
        'LoadingPrefix',
        'LoadingSuffix',
        'DocumentTitle',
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
        form.po_number = props.item.po_number;
        form.title = props.item.title;
        form.contract_date = props.item.contract_date;
        form.buyer = props.item.buyer;
        form.seller = props.item.seller;
        form.quantity = props.item.quantity;
        form.quantity_tolerance = props.item.quantity_tolerance;
        form.currency = props.item.currency;
        form.unit_measure = props.item.unit_measure;
        form.unit_price = props.item.unit_price;
        form.latest_date_shipment = props.item.latest_date_shipment;
        form.origin_country = props.item.origin_country;
        form.ETA = props.item.etas;
        form.loading = props.item.loading;
        form.loading_prefix = props.item.loading_prefix;
        form.loading_suffix = props.item.loading_suffix;

        form.port_loading = props.item.port_loading

        form.other_terms = props.item.other_terms;
        form.commodity_id = props.item.commodity_id;
        form.payment_id = props.item.payment_id;

        if (props.item.contract_terms) {
            form.contract_terms = props.item.contract_terms;
        }

        if (props.item.payment_terms) {
            form.payment_terms = props.item.payment_terms.map(term => term.name);
        }

        if (props.item.payment){
            form.payment = props.item.payment;
        }

        if (props.item.additional_conditions) {
            form.additional_conditions = true;
        }

        if (props.item.incoterm) {
            form.incoterm = props.item.incoterm.title;
        }

        if (props.item.packing) {
            form.packing = props.item.packing.name;

        }

        if(props.item.type_of_commodity){
            form.type_of_commodity = props.item.type_of_commodity.name;
        }

        if (props.item.note) {
            form.note = props.item.note;
        }

        if (props.item.document_heading) {
            form.heading = props.item.document_heading;
        }
    }
}

const updateETA = (value) => {
    form.ETA = value;
}

const depositRounded = (value) => {
    return Math.round(value);
}

const updatePaymentDeposits = () => {
    if (form.payment) {
        form.payment_id = form.payment.id;
        let inputString = [form.payment.name];

        let regex = /(\d+)/g;

        let resultArrays = inputString.map(inputString => {
            const resultArray = [];
            let match;
            while ((match = regex.exec(inputString)) !== null) {
                resultArray.push(parseInt(match[1], 10));
            }
            deposits.value = resultArray;
        });
    }else{
        form.payment_id = null;
    }
}

const deposits = ref([]);

// update contract value
watch([
    () => form.quantity,
    () => form.unit_price
], (values) => {
    let hasNotNullValue = values.some((value) => value !== null);

    if (hasNotNullValue) {
        form.contract_value = form.quantity * form.unit_price;
    }
})

// update depostis
watch([
    () => form.contract_value,
    () => form.payment,
    () => form.payment_terms,
], () => {
    updatePaymentDeposits();
})
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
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

                        <!-- Heading -->
                        <DocumentHeadingSnippetInput
                            class="col-sm-6"
                            :error="form.errors.heading"
                            :items="models.document_titles"
                            v-model="form.heading"
                        />

                        <!-- Title -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.title"
                            :error="form.errors.title"
                        >
                            Title
                        </UInput>

                        <!-- PO Number -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.po_number"
                            :error="form.errors.po_number"
                        >
                            PO Number
                        </UInput>

                        <!-- Contract Date -->
                        <UDatePicker
                            class="col-sm-6"
                            v-model="form.contract_date"
                            :error="form.errors.contract_date"
                            :default-date="new Date()"
                        >
                            Contract Date
                        </UDatePicker>

                        <!-- Buyer -->
                        <UAutocomplete
                            class="col-sm-6"
                            :items="models.parties"
                            v-model="form.buyer"
                            :error="form.errors.buyer"
                            return-object
                            auto-select-first
                        >
                            Buyer
                        </UAutocomplete>

                        <!-- Seller -->
                        <UAutocomplete
                            class="col-sm-6"
                            :items="models.parties"
                            v-model="form.seller"
                            :error="form.errors.seller"
                            return-object
                        >
                            Seller
                        </UAutocomplete>

                        <!-- Commodity -->
                        <UAutocomplete
                            class="col-sm-6"
                            v-model="form.commodity_id"
                            :items="models.products"
                            :item-title="'name'"
                            :item-value="'id'"
                            :error="form.errors.commodity_id"
                        >
                            Commodity
                        </UAutocomplete>

                        <!-- Type Of Commodity -->
                        <UCombobox
                            class="col-sm-6"
                            :items="models.type_of_commodities"
                            v-model="form.type_of_commodity"
                            :error="form.errors.type_of_commodity"
                        >
                            Type Of Commodity
                        </UCombobox>

                        <!-- Quantity Tolerance -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.quantity_tolerance"
                            :error="form.errors.quantity_tolerance"

                        >
                            Quantity Tolerance (%)
                        </UInput>

                        <!-- Quantity -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.quantity"
                            :error="form.errors.quantity"

                        >
                            Quantity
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

                        <!-- Currency -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.currencies"
                            :item-title="'code'"
                            v-model="form.currency"
                            :error="form.errors.currency"
                            return-object
                        >
                            Currency
                        </UAutocomplete>

                        <!-- Unit Price -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.unit_price"
                            :error="form.errors.unit_price"
                        >
                            Unit Price
                        </UInput>

                        <!-- Origin Country -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.countries"
                            :item-title="'name'"
                            v-model="form.origin_country"
                            :default-item="11"
                            :error="form.errors.origin_country"
                            return-object
                        >
                            Origin Country
                        </UAutocomplete>

                        <!-- Port Loading -->
                        <PortSnippetInput
                            class="col-sm-4"
                            label="Port Loading"

                            v-model="form.port_loading"
                            :error="form.errors.port_loading"
                            :items="models.ports"
                        />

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

                        <!-- Latest Date Shipment -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.latest_date_shipment"
                            :error="form.errors.latest_date_shipment"
                        >
                            Latest Date Shipment
                        </UDatePicker>

                        <!-- Packing -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.packings"
                            v-model="form.packing"
                            :error="form.errors.packing"
                        >
                            Packing
                        </UCombobox>

                        <!-- Payment -->
                        <PaymentSnippetInput
                            class="col-sm-4"
                            label="Payment"
                            v-model="form.payment"
                            :items="models.payments"
                            :error="form.errors.payment_id"
                        />

                        <!-- Payment Terms -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.payment_terms"
                            v-model="form.payment_terms"
                            :error="form.errors.payment_terms"
                            multiple
                            trim-selected-title
                        >
                            Payment Terms {{
                                form.payment_terms && deposits[form.payment_terms.length] ? '(for ' + deposits[form.payment_terms.length] + '%)' : null
                            }}
                        </UCombobox>

                        <!-- Shipment Schedule -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.shipment_schedule"
                            :error="form.errors.shipment_schedule"
                        >
                            Shipment Schedule
                        </UDatePicker>

                        <!-- Deposits -->
                        <div
                            class="col-sm-8"
                            style="display: flex;flex-direction: column;align-items: flex-start;justify-content: center;"
                        >
                            <div v-for="(deposit, index)  in deposits" class="d-flex">
                                <div v-if="index === 0">
                                    <div>deposit</div>
                                </div>
                                <div v-else-if="deposit > 0 && index < deposits.length - 1">
                                    <div>other</div>
                                </div>
                                <div v-else>
                                    <div>balance</div>
                                </div>
                                <div style="margin-left: 5px">
                                    {{ deposit }}% {{ form.currency ? form.currency.code : 'USD' }}
                                    {{ depositRounded((form.contract_value * deposit) / 100) }}
                                    {{
                                        form.payment_terms && form.payment_terms[index] ? form.payment_terms[index] : null
                                    }}
                                </div>
                            </div>
                        </div>

                        <!-- Loading Prefix -->
                        <UCombobox
                            class="col-sm-2"
                            :items="models.loading_prefixes"
                            :item-title="'title'"
                            v-model="form.loading_prefix"
                        >
                            Loading Prefix
                        </UCombobox>

                        <!-- Loading Requirement -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.loading"
                            :error="form.errors.loading"
                        >
                            Loading Requirement
                        </UInput>

                        <!-- Loading Suffix -->
                        <UCombobox
                            class="col-sm-2"
                            :items="models.loading_suffixes"
                            v-model="form.loading_suffix"
                            :error="form.errors.loading_suffix"
                        >
                            Loading Suffix
                        </UCombobox>

                        <hr>
                        <!-- ETA -->
                        <ETAInputComponent
                            @update-item="updateETA"
                            :items="form.ETA"
                            :error="form.errors"
                        />

                        <hr>

                        <!-- Contract Terms -->
                        <ContractTermSnippetInput
                            :items="models.contract_terms"
                            v-model="form.contract_terms"
                            :error="form.errors.contract_terms"
                        />

                        <!-- Other Terms -->
                        <OtherTermSnippetInput
                            :items="models.other_terms"
                            v-model="form.other_terms"
                            :error="form.errors.other_terms"
                        />

                        <v-checkbox
                            label="Additional Conditions"
                            v-model="form.additional_conditions"
                            hide-details
                        />
                        <hr>

                        <!-- Note -->
                        <UInput
                            class="col-sm-12"
                            style="min-height: 155px"
                            :type="'textarea'"
                            v-model="form.note.other_note"
                            :error="form.errors.note"
                        >
                            Note
                        </UInput>

                        <AttachmentsComponent
                            v-model:form-error="form.processing"
                            :attachments="props.item.attachments"
                            v-model="form.attachments"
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
