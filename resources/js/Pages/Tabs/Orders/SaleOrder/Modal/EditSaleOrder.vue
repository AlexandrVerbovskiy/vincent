<script setup>
import {ref, watch} from 'vue';

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import useModels from "@/Components/composables/models/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import AttachmentQualityPhotos from "@/Components/Table/Parts/AttachmentQualityPhotos.vue";
import ETAInputComponent from "@/Components/Table/Parts/ETAInputComponent.vue";
import DocumentSnippetInput from "@/Components/Table/Snippets/Document/DocumentSnippetInput.vue";
import OtherTermSnippetInput from "@/Components/Table/Snippets/OtherTerms/OtherTermSnippetInput.vue";
import ContractTermSnippetInput from "@/Components/Table/Snippets/ContractTerms/ContractTermSnippetInput.vue";
import PortSnippetInput from "@/Components/Table/Snippets/Ports/PortSnippetInput.vue";
import BankSnippetInput from "@/Components/Table/Snippets/Bank/BankSnippetInput.vue";
import PaymentSnippetInput from "@/Components/Table/Snippets/Payment/PaymentSnippetInput.vue";
import CommoditySnippetInput from "@/Components/Table/Snippets/Addable/Commodity/CommoditySnippetInput.vue";
import useObjects from "@/Components/composables/object.js";
import IncotermSnippetInput from "@/Components/Table/Snippets/Incoterm/IncotermSnippetInput.vue";
import ContainerSnippetInput from "@/Components/Table/Snippets/Container/ContainerSnippetInput.vue";
import PackingSnippetInput from "@/Components/Table/Snippets/Packing/PackingSnippetInput.vue";
import PaymentTermSnippetInput from "@/Components/Table/Snippets/PaymentTerms/PaymentTermSnippetInput.vue";
import useSearch from "@/Components/composables/search.js";
import useForms from "@/Components/composables/form.js";
import useWatchers from "@/Components/composables/watchers.js";
import UDialogHeaderDefault from "@/Components/UComponent/Dialogs/Headers/UDialogHeaderDefault.vue";
import VLoadingCardText from "@/Components/VComponent/Card/VLoadingCardText.vue";
import useInertiaForm from "@/Components/composables/inertiaForm.js";
import UReplaceInput from "@/Components/UComponent/Form/UReplaceInput.vue";

const inertiaForm = useInertiaForm();
const {searchById} = useSearch();
const {models, getModels} = useModels();
const {pluckValues, trimNulls} = useObjects()
const {contractValueWatcher} = useWatchers()

const props = defineProps({
    item: {
        type: Object,
    },
    isClone: {
        type: Boolean,
        default: false,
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
    createFrom: {
        type: [String, null],
        default: null,
    }
});

let form = inertiaForm.get({
    clone_id: null, // for cloning photos
    purchase_order_id: null,
    shipment_id: null,

    title: null,
    contract_number: null,
    contract_date: null,
    buyer: null,
    seller: null,
    products: null,
    quantity_tolerance: null,
    container_id: null,
    containers_quantity: null,
    currency: null,
    unit_measure: null,
    contract_value: null,
    port_discharge: null,
    port_destination: null,
    port_loading: null,
    incoterm_id: null,
    packing_id: null,
    payment: null,
    payment_id: null,
    payment_terms: null,
    ETA: null,
    shipment_schedule: null,
    shipment_schedule_prefix: null,
    loading_requirement: null,
    loading_prefix: null,
    seller_bank_id: null,
    bl_instructions: {},
    note: {
        other_note: null,
    },
    documents: null,
    contract_terms: null,
    other_terms: null,
    additional_conditions: null,
    quality_photos: null,
    attachments: null,
});

const {dialog, close, submit, loading} = useForms(props, form);

const open = () => {
    getModels([
        'Party',
        'Product',
        'TypeOfCommodity',
        'Currency',
        'Container',
        'UnitMeasure',
        'Port',
        'Incoterm',
        'Packing',
        'Payment',
        'PaymentTerm',
        'SellerBank',
        'BLInstuction',
        'Document',
        'ContractTerm',
        'OtherTerm',
        'LoadingPrefix',
        'ShipmentSchedulePrefix',
        'PurchaseOrder',
        'Shipment'
    ]);
    prepareForm();
}

const prepareForm = (item) => {
    inertiaForm.prepare(item, props, form, (renderItem) => {
        if (props.isClone) {
            form.clone_id = renderItem.id;
        }

        form.quality_photos = renderItem.quality_photos;

        form.title = renderItem.title;
        form.contract_number = renderItem.contract_number;
        form.contract_date = renderItem.contract_date;
        form.containers_quantity = renderItem.containers_quantity;
        form.buyer = renderItem.buyer;
        form.seller = renderItem.seller;
        form.quantity = renderItem.quantity;
        form.quantity_tolerance = renderItem.quantity_tolerance;
        form.container_id = renderItem.container_id;
        form.unit_price = renderItem.unit_price;
        form.currency = renderItem.currency;
        form.unit_measure = renderItem.unit_measure;
        form.contract_value = renderItem.contract_value;

        form.packing_id = renderItem.packing_id;
        form.payment = renderItem.payment;
        form.payment_id = renderItem.payment_id;

        form.ETA = renderItem.etas;
        form.shipment_schedule = renderItem.shipment_schedule;
        form.shipment_schedule_prefix = renderItem.shipment_schedule_prefix;
        form.loading_requirement = renderItem.loading_requirement;
        form.loading_prefix = renderItem.loading_prefix;
        form.seller_bank_id = renderItem.seller_bank_id;
        form.incoterm_id = renderItem.incoterm_id;

        form.products = renderItem.products;

        form.contract_terms = pluckValues(renderItem.contract_terms);
        form.other_terms = pluckValues(renderItem.other_terms);
        form.documents = pluckValues(renderItem.documents);
        form.payment_terms = pluckValues(renderItem.payment_terms);
        form.additional_conditions = Boolean(renderItem.additional_conditions);

        form.port_discharge = renderItem.port_discharge;
        form.port_destination = renderItem.port_destination;
        form.port_loading = renderItem.port_loading;
        form.purchase_order_id = renderItem.purchase_order_id;
        form.shipment_id = renderItem.shipment_id;

        if (renderItem.bl_instructions) {
            form.bl_instructions = {
                id: renderItem.bl_instructions.id,
                hs_code: renderItem.bl_instructions.hs_code,
                description: renderItem.bl_instructions.description,
                shipper_id: renderItem.bl_instructions.shipper_id,
                consignee_id: renderItem.bl_instructions.consignee_id,
                notify_party_id: renderItem.bl_instructions.notify_party_id,
            };
        }

        if (renderItem.note) {
            form.note = renderItem.note;
        }
    });
}

const onReplacePurchaseOrder = (purchaseOrder) => {
    purchaseOrder.purchase_order_id = purchaseOrder.id;
    prepareForm(purchaseOrder);
}

const onReplaceShipment = (shipment) => {
    shipment.shipment_id = shipment.id;
    prepareForm(shipment);
}

const updateETA = (value) => {
    form.ETA = value;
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
                    <!-- Purchase Order -->
                    <UReplaceInput
                        v-model="form.purchase_order_id"
                        :custom-title="['title','po_number']"
                        :items="models.purchase_orders"
                        class="col-sm-6"
                        @on:replace="onReplacePurchaseOrder"
                    >
                        Purchase Order
                    </UReplaceInput>

                    <!-- Shipment -->
                    <UReplaceInput
                        v-model="form.shipment_id"
                        :item-title="'booking_number'"
                        :items="models.shipments"
                        class="col-sm-6"
                        @on:replace="onReplaceShipment"
                    >
                        Shipment
                    </UReplaceInput>

                    <!-- Title -->
                    <UInput
                        class="col-sm-4"
                        v-model="form.title"
                        v-model:error="form.errors.title"
                    >
                        Title
                    </UInput>

                    <!-- Contract Number -->
                    <UInput
                        class="col-sm-4"
                        v-model="form.contract_number"
                        v-model:error="form.errors.contract_number"
                    >
                        Contract Number
                    </UInput>

                    <!-- Contract Date -->
                    <UDatePicker
                        class="col-sm-4"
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
                        auto-select-first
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

                    <!-- Number of Containers -->
                    <UInput
                        class="col-sm-4"
                        :type="'number'"
                        v-model="form.containers_quantity"
                        v-model:error="form.errors.containers_quantity"
                    >
                        Number of Containers
                    </UInput>

                    <!-- Container -->
                    <ContainerSnippetInput
                        class="col-sm-4"
                        :items="models.containers"
                        v-model="form.container_id"
                        v-model:error="form.errors.container_id"
                    />

                    <!-- Incoterm -->
                    <IncotermSnippetInput
                        class="col-sm-4"
                        :items="models.incoterms"
                        v-model="form.incoterm_id"
                        v-model:error="form.errors.incoterm_id"
                    />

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

                    <!-- Port Loading -->
                    <PortSnippetInput
                        class="col-sm-4"
                        v-model="form.port_loading"
                        :items="models.ports"
                        v-model:error="form.errors.port_loading"
                        label="Port Loading"
                    />

                    <!-- Port Destination -->
                    <PortSnippetInput
                        class="col-sm-4"
                        v-model="form.port_destination"
                        :items="models.ports"
                        v-model:error="form.errors.port_destination"
                        label="Port Destination"
                    />

                    <!-- Packing -->
                    <PackingSnippetInput
                        class="col-sm-12"
                        :items="models.packings"
                        v-model="form.packing_id"
                        v-model:error="form.errors.packing_id"
                    />

                    <UCombobox
                        class="col-xxl-3 col-xl-3 col-lg-4 col-sm-12"
                        :items="models.shipment_schedule_prefixes"
                        :item-title="'title'"
                        v-model="form.shipment_schedule_prefix"
                    >
                        Shipment Schedule Prefix
                    </UCombobox>

                    <!-- Shipment Schedule -->
                    <UDatePicker
                        class="col-xxl-3 col-xl-3 col-lg-4 col-sm-12"
                        v-model="form.shipment_schedule"
                        v-model:error="form.errors.shipment_schedule"
                    >
                        Shipment Schedule
                    </UDatePicker>

                    <!-- Loading Prefix -->
                    <UCombobox
                        class="col-xxl-3 col-xl-3 col-lg-4 col-sm-12"
                        :items="models.loading_prefixes"
                        :item-title="'title'"
                        v-model="form.loading_prefix"
                    >
                        Loading Prefix
                    </UCombobox>

                    <!-- Loading Requirement -->
                    <UInput
                        class="col-xxl-3 col-xl-3 col-lg-4 col-sm-12"
                        type="number"
                        v-model="form.loading_requirement"
                        v-model:error="form.errors.loading_requirement"
                    >
                        Loading Requirement
                    </UInput>

                    <!-- Payment -->
                    <PaymentSnippetInput
                        class="col-sm-6"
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
                                {{ ((item.depositValue / 100) * form.contract_value).toFixed(2) }}
                                {{ item.depositTerm }}
                            </div>
                        </div>
                    </div>

                    <!-- Quality Photos -->
                    <AttachmentQualityPhotos
                        :item-id="props.item ? props.item.id : null"
                        v-model:form-error="form.processing"
                        v-model="form.quality_photos"
                        :attachments="props.item ? props.item.quality_photos : []"
                        :errors="form.errors.quality_photos"
                    />

                    <hr>
                    <!-- ETA -->
                    <ETAInputComponent
                        @update-item="updateETA"
                        :items="form.ETA"
                        v-model:error="form.errors"
                    />

                    <!-- Seller Bank -->
                    <BankSnippetInput
                        class="col-sm-12"
                        label="Seller Bank"
                        v-model="form.seller_bank_id"
                        :items="models.banks"
                        v-model:error="form.errors.seller_bank_id"
                    />

                    <hr>

                    <h3> BL Instruction </h3>

                    <!-- Shipper -->
                    <UAutocomplete
                        class="col-sm-4"
                        :items="models.parties"
                        v-model="form.bl_instructions.shipper_id"
                    >
                        Shipper
                    </UAutocomplete>

                    <!-- Consignee -->
                    <UAutocomplete
                        class="col-sm-4"
                        :items="models.parties"
                        v-model="form.bl_instructions.consignee_id"
                    >
                        Consignee
                    </UAutocomplete>

                    <!-- Notify Party -->
                    <UAutocomplete
                        class="col-sm-4"
                        :items="models.parties"
                        v-model="form.bl_instructions.notify_party_id"
                    >
                        Notify Party
                    </UAutocomplete>

                    <!--  HS Code -->
                    <UInput
                        class="col-sm-4"
                        v-model="form.bl_instructions.hs_code"
                    >
                        HS Code
                    </UInput>

                    <!-- Description -->
                    <UInput
                        class="col-sm-12"
                        style="min-height: 155px"
                        :type="'textarea'"
                        v-model="form.bl_instructions.description"
                        v-model:error="form.errors['bl_instructions.description']"
                    >
                        Description
                    </UInput>

                    <!-- Contract Terms -->
                    <ContractTermSnippetInput
                        :items="models.contract_terms"
                        v-model="form.contract_terms"
                    />

                    <!-- Other Terms -->
                    <OtherTermSnippetInput
                        :items="models.other_terms"
                        v-model="form.other_terms"
                        v-model:error="form.errors.other_terms"
                    />

                    <hr>
                    <!-- Documents -->
                    <h3> Documents </h3>

                    <DocumentSnippetInput
                        class="col-sm-12"
                        :items="models.documents"
                        v-model="form.documents"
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

                    <!-- check box -->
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
