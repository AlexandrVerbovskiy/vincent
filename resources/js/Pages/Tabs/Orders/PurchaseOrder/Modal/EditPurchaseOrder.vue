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
import useForms from "@/Components/composables/form.js";
import useWatchers from "@/Components/composables/watchers.js";
import UDialogHeaderDefault from "@/Components/UComponent/Dialogs/Headers/UDialogHeaderDefault.vue";
import VLoadingCardText from "@/Components/VComponent/Card/VLoadingCardText.vue";
import useInertiaForm from "@/Components/composables/inertiaForm.js";
import UReplaceInput from "@/Components/UComponent/Form/UReplaceInput.vue";

const inertiaForm = useInertiaForm();
const {models, getModels} = useModels();
const {pluckValues, trimNulls} = useObjects()
const {searchById} = useSearch();
const {contractValueWatcher} = useWatchers();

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
    createFrom: {
        type: [String, null],
        default: null,
    }
});

let form = inertiaForm.get({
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
    shipment_schedule: null,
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
    document_heading_id: null,
    other_terms: null,
    sale_order_id: null,
});

const {dialog, close, submit, loading} = useForms(props, form);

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
        'SaleOrder',
    ]);
    prepareForm();
}

const prepareForm = (item) => {
    inertiaForm.prepare(item, props, form, (renderItem) => {
        form.po_number = renderItem.po_number || null;
        form.document_heading_id = renderItem.document_heading_id || null;
        form.title = renderItem.title || null;
        form.contract_date = renderItem.contract_date || null;
        form.buyer = renderItem.buyer || null;
        form.seller = renderItem.seller || null;
        form.quantity_tolerance = renderItem.quantity_tolerance || null;
        form.currency = renderItem.currency || null;
        form.unit_measure = renderItem.unit_measure || null;
        form.latest_date_shipment = renderItem.latest_date_shipment || null;
        form.shipment_schedule = renderItem.shipment_schedule || null;
        form.origin_country = renderItem.origin_country || null;
        form.ETA = renderItem.etas || null;
        form.loading = renderItem.loading || null;
        form.loading_prefix = renderItem.loading_prefix || null;
        form.loading_suffix = renderItem.loading_suffix || null;
        form.port_loading = renderItem.port_loading || null;
        form.payment = renderItem.payment || null;
        form.payment_id = renderItem.payment_id || null;
        form.packing_id = renderItem.packing_id || null;
        form.incoterm_id = renderItem.incoterm_id || null;

        form.products = renderItem.products || null;
        form.contract_terms = pluckValues(renderItem.contract_terms) || null;
        form.other_terms = pluckValues(renderItem.other_terms) || null;
        form.payment_terms = pluckValues(renderItem.payment_terms) || null;
        form.additional_conditions = Boolean(renderItem.additional_conditions) || false;
        form.sale_order_id = renderItem.sale_order_id || null;

        if (renderItem.note) {
            form.note = renderItem.note;
        }
    })
}

const onReplaceSaleOrder = (saleOrder) =>{
    saleOrder.sale_order_id = saleOrder.id;
    prepareForm(saleOrder);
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

// update contract value
contractValueWatcher(form);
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
                <u-dialog-header-default @on:close="close" :title="button.headerModal"/>

                <v-loading-card-text v-model:loading="loading" v-model:models="models">
                    <!-- Sale Order -->
                    <UReplaceInput
                        v-model="form.sale_order_id"
                        :custom-title="['title','contract_number']"
                        :items="models.sale_orders"
                        class="col-sm-12"
                        @on:replace="onReplaceSaleOrder"
                    >
                        Sale Order
                    </UReplaceInput>

                    <!-- Heading -->
                    <DocumentHeadingSnippetInput
                        class="col-sm-6"
                        v-model:error="form.errors.document_heading_id"
                        :items="models.document_titles"
                        v-model="form.document_heading_id"
                    />

                    <!-- Title -->
                    <UInput
                        class="col-sm-6"
                        v-model="form.title"
                        v-model:error="form.errors.title"
                    >
                        Title
                    </UInput>

                    <!-- PO Number -->
                    <UInput
                        class="col-sm-6"
                        v-model="form.po_number"
                        v-model:error="form.errors.po_number"
                    >
                        PO Number
                    </UInput>

                    <!-- Contract Date -->
                    <UDatePicker
                        class="col-sm-6"
                        v-model="form.contract_date"
                        v-model:error="form.errors.contract_date"
                        :default-date="new Date()"
                    >
                        Contract Date
                    </UDatePicker>

                    <!-- Buyer -->
                    <UAutocomplete
                        class="col-sm-6"
                        :items="models.parties"
                        v-model="form.buyer"
                        v-model:error="form.errors.buyer"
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
                        v-model:error="form.errors.seller"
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
                        v-model:error="form.errors.quantity_tolerance"

                    >
                        Quantity Tolerance (%)
                    </UInput>


                    <!-- Unit Measure -->
                    <UAutocomplete
                        class="col-sm-4"
                        :items="models.unit_measures"
                        v-model="form.unit_measure"
                        v-model:error="form.errors.unit_measure"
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
                        v-model:error="form.errors.currency"
                        return-object
                    >
                        Currency
                    </UAutocomplete>

                    <!-- Contract Value -->
                    <UInput
                        class="col-sm-4"
                        type="number"
                        v-model="form.contract_value"
                        v-model:error="form.errors.contract_value"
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
                        v-model:error="form.errors.origin_country"
                        return-object
                    >
                        Origin Country
                    </UAutocomplete>

                    <!-- Port Loading -->
                    <PortSnippetInput
                        class="col-sm-4"
                        label="Port Loading"

                        v-model="form.port_loading"
                        v-model:error="form.errors.port_loading"
                        :items="models.ports"
                    />

                    <!-- Incoterm -->
                    <IncotermSnippetInput
                        class="col-sm-4"
                        :items="models.incoterms"
                        v-model="form.incoterm_id"
                        v-model:error="form.errors.incoterm_id"
                    />

                    <!-- Latest Date Shipment -->
                    <UDatePicker
                        class="col-sm-4"
                        v-model="form.latest_date_shipment"
                        v-model:error="form.errors.latest_date_shipment"
                    >
                        Latest Date Shipment
                    </UDatePicker>

                    <!-- Shipment Schedule -->
                    <UDatePicker
                        class="col-sm-4"
                        v-model="form.shipment_schedule"
                        v-model:error="form.errors.shipment_schedule"
                    >
                        Shipment Schedule
                    </UDatePicker>

                    <!-- Packing -->
                    <PackingSnippetInput
                        class="col-sm-12"
                        :items="models.packings"
                        v-model="form.packing_id"
                        v-model:error="form.errors.packing_id"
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
                        v-model:error="form.errors.loading"
                    >
                        Loading Requirement
                    </UInput>

                    <!-- Loading Suffix -->
                    <UCombobox
                        class="col-sm-3"
                        :items="models.loading_suffixes"
                        v-model="form.loading_suffix"
                        v-model:error="form.errors.loading_suffix"
                    >
                        Loading Suffix
                    </UCombobox>

                    <!-- Payment -->
                    <PaymentSnippetInput
                        class="col-sm-6"
                        label="Payment"
                        v-model="form.payment"
                        :items="models.payments"
                        v-model:error="form.errors.payment_id"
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
                        v-model:error="form.errors"
                    />

                    <hr>

                    <!-- Contract Terms -->
                    <ContractTermSnippetInput
                        :items="models.contract_terms"
                        v-model="form.contract_terms"
                        v-model:error="form.errors.contract_terms"
                    />

                    <!-- Other Terms -->
                    <OtherTermSnippetInput
                        :items="models.other_terms"
                        v-model="form.other_terms"
                        v-model:error="form.errors.other_terms"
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
                        v-model:error="form.errors.note"
                    >
                        Note
                    </UInput>

                    <AttachmentsComponent
                        v-model:form-error="form.processing"
                        :attachments="props.item.attachments"
                        v-model="form.attachments"
                        :errors="form.errors"
                    />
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
