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
import PaymentSnippetInput from "@/Components/Table/Snippets/Payment/PaymentSnippetInput.vue";
import useObjects from "@/Components/composables/object.js";
import CommoditySnippetInput from "@/Components/Table/Snippets/Addable/Commodity/CommoditySnippetInput.vue";
import PackingSnippetInput from "@/Components/Table/Snippets/Packing/PackingSnippetInput.vue";
import useSearch from "@/Components/composables/search.js";
import PaymentTermSnippetInput from "@/Components/Table/Snippets/PaymentTerms/PaymentTermSnippetInput.vue";
import IncotermSnippetInput from "@/Components/Table/Snippets/Incoterm/IncotermSnippetInput.vue";

const loadFromServer = inject("loadFromServer");
const routes = inject('routes');
const {models, getModels} = useModels();
const {pluckValues, trimNulls} = useObjects()
const {searchById} = useSearch();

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
    products: null,
    quantity_tolerance: null,
    currency: null,
    unit_measure: null,
    port_loading: null,
    latest_date_shipment: null,
    incoterm_id: null,
    packing_id: null,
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
    form.errors = {};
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
        form.quantity_tolerance = props.item.quantity_tolerance;
        form.currency = props.item.currency;
        form.unit_measure = props.item.unit_measure;
        form.latest_date_shipment = props.item.latest_date_shipment;
        form.origin_country = props.item.origin_country;
        form.ETA = props.item.etas;
        form.loading = props.item.loading;
        form.loading_prefix = props.item.loading_prefix;
        form.loading_suffix = props.item.loading_suffix;
        form.port_loading = props.item.port_loading
        form.payment = props.item.payment;
        form.payment_id = props.item.payment_id;
        form.packing_id = props.item.packing_id;
        form.incoterm_id = props.item.incoterm_id;

        form.products = props.item.products;
        form.contract_terms = pluckValues(props.item.contract_terms);
        form.other_terms = pluckValues(props.item.other_terms);
        form.payment_terms = pluckValues(props.item.payment_terms);

        if (props.item.additional_conditions) {
            form.additional_conditions = true;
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
        let depositsValue = trimNulls([
            form.payment.deposit,
            form.payment.next_payment_1,
            form.payment.next_payment_2,
            form.payment.next_payment_3,
            form.payment.next_payment_4,
            form.payment.next_payment_5,
            form.payment.balance,
        ]);

        deposits.value = [];
        depositsValue.forEach((depositValue, index) => {
            let depositTerm = null;

            if (models.value.payment_terms && form.payment_terms && form.payment_terms[index]) {
                depositTerm = searchById(form.payment_terms[index], models.value.payment_terms).name;
            }

            deposits.value[index] = {
                depositValue: depositValue,
                depositTerm: depositTerm,
            };
        })

        form.payment_id = form.payment.id;
    } else {
        form.payment_id = null;
    }
}

const deposits = ref([]);

// update deposits
watch([
    () => models.value.payment_terms,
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
                        <CommoditySnippetInput
                            v-model="form.products"
                            :models="models"
                            :errors="form.errors"
                        />

                        <!-- Quantity Tolerance -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.quantity_tolerance"
                            :error="form.errors.quantity_tolerance"

                        >
                            Quantity Tolerance (%)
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

                        <!-- Contract Value -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.contract_value"
                            :error="form.errors.contract_value"
                        >
                            Contract Value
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
                        <IncotermSnippetInput
                            class="col-sm-4"
                            :items="models.incoterms"
                            v-model="form.incoterm_id"
                            :error="form.errors.incoterm_id"
                        />

                        <!-- Latest Date Shipment -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.latest_date_shipment"
                            :error="form.errors.latest_date_shipment"
                        >
                            Latest Date Shipment
                        </UDatePicker>

                        <!-- Shipment Schedule -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.shipment_schedule"
                            :error="form.errors.shipment_schedule"
                        >
                            Shipment Schedule
                        </UDatePicker>

                        <!-- Packing -->
                        <PackingSnippetInput
                            class="col-sm-12"
                            :items="models.packings"
                            v-model="form.packing_id"
                            :error="form.errors.packing_id"
                        />

                        <!-- Loading Prefix -->
                        <UCombobox
                            class="col-sm-3"
                            :items="models.loading_prefixes"
                            :item-title="'title'"
                            v-model="form.loading_prefix"
                        >
                            Loading Prefix
                        </UCombobox>

                        <!-- Loading Requirement -->
                        <UInput
                            class="col-sm-6"
                            type="number"
                            v-model="form.loading"
                            :error="form.errors.loading"
                        >
                            Loading Requirement
                        </UInput>

                        <!-- Loading Suffix -->
                        <UCombobox
                            class="col-sm-3"
                            :items="models.loading_suffixes"
                            v-model="form.loading_suffix"
                            :error="form.errors.loading_suffix"
                        >
                            Loading Suffix
                        </UCombobox>

                        <!-- Payment -->
                        <PaymentSnippetInput
                            class="col-sm-6"
                            label="Payment"
                            v-model="form.payment"
                            :items="models.payments"
                            :error="form.errors.payment_id"
                        />

                        <!-- Payment Terms -->
                        <PaymentTermSnippetInput
                            class="col-sm-6"
                            :items="models.payment_terms"
                            v-model="form.payment_terms"
                        />

                        <!-- Deposits -->
                        <div
                            v-if="form.payment"
                            class="col-sm-8"
                            style="display: flex;flex-direction: column;align-items: flex-start;justify-content: center;"
                        >
                            <div v-for="(item, index)  in deposits" class="d-flex">
                                <div v-if="index === 0">
                                    <div>deposit</div>
                                </div>
                                <div v-else-if="item > 0 && index < deposits.length - 1">
                                    <div>other</div>
                                </div>
                                <div v-else>
                                    <div>balance</div>
                                </div>
                                <div style="margin-left: 5px">
                                    {{ item.depositValue }}% {{ form.currency ? form.currency.code : 'USD' }}
                                    {{ depositRounded((item.depositValue / 100) * form.contract_value) }}
                                    {{ item.depositTerm }}
                                </div>
                            </div>
                        </div>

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
