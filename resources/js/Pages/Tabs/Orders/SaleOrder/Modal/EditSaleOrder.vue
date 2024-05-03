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
import BankSnippetInput from "@/Components/Table/Snippets/Bank/BankSnippetInput.vue";
import PaymentSnippetInput from "@/Components/Table/Snippets/Payment/PaymentSnippetInput.vue";
import CommoditySnippetInput from "@/Components/Table/Snippets/Addable/Commodity/CommoditySnippetInput.vue";
import useObjects from "@/Components/composables/object.js";
import IncotermSnippetInput from "@/Components/Table/Snippets/Incoterm/IncotermSnippetInput.vue";
import ContainerSnippetInput from "@/Components/Table/Snippets/Container/ContainerSnippetInput.vue";
import PackingSnippetInput from "@/Components/Table/Snippets/Packing/PackingSnippetInput.vue";
import PaymentTermSnippetInput from "@/Components/Table/Snippets/PaymentTerms/PaymentTermSnippetInput.vue";
import useSearch from "@/Components/composables/search.js";

const loadFromServer = inject("loadFromServer");
const routes = inject('routes');
const {searchById} = useSearch();
const {models, getModels} = useModels();
const {pluckValues, trimNulls} = useObjects()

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

let form = useForm({
    clone_id: null,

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
    additional_conditions: false,
    quality_photos: null,
    attachments: null,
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
        'ShipmentSchedulePrefix'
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
        form.clone_id = props.item.id;

        form.quality_photos = props.item.quality_photos;

        form.title = props.item.title;
        form.contract_number = props.item.contract_number;
        form.contract_date = props.item.contract_date;
        form.containers_quantity = props.item.containers_quantity;
        form.buyer = props.item.buyer;
        form.seller = props.item.seller;
        form.quantity = props.item.quantity;
        form.quantity_tolerance = props.item.quantity_tolerance;
        form.container_id = props.item.container_id;
        form.unit_price = props.item.unit_price;
        form.currency = props.item.currency;
        form.unit_measure = props.item.unit_measure;
        form.contract_value = props.item.contract_value;

        form.packing_id = props.item.packing_id;
        form.payment = props.item.payment;
        form.payment_id = props.item.payment_id;

        form.ETA = props.item.etas;
        form.shipment_schedule = props.item.shipment_schedule;
        form.shipment_schedule_prefix = props.item.shipment_schedule_prefix;
        form.loading_requirement = props.item.loading_requirement;
        form.loading_prefix = props.item.loading_prefix;
        form.seller_bank_id = props.item.seller_bank_id;
        form.incoterm_id = props.item.incoterm_id;

        form.products = props.item.products;

        form.contract_terms = pluckValues(props.item.contract_terms);
        form.other_terms = pluckValues(props.item.other_terms);
        form.documents = pluckValues(props.item.documents);
        form.payment_terms = pluckValues(props.item.payment_terms);

        if (props.item.additional_conditions) {
            form.additional_conditions = true;
        }

        form.port_discharge = props.item.port_discharge;
        form.port_destination = props.item.port_destination;
        form.port_loading = props.item.port_loading;

        if (props.item.port_loading) {
            form.port_test = props.item.port_loading;
        }

        if (props.item.bl_instructions) {
            form.bl_instructions = {
                id: props.item.bl_instructions.id,
                hs_code: props.item.bl_instructions.hs_code,
                description: props.item.bl_instructions.description,
                shipper_id: props.item.bl_instructions.shipper_id,
                consignee_id: props.item.bl_instructions.consignee_id,
                notify_party_id: props.item.bl_instructions.notify_party_id,
            };
        }

        if (props.item.note) {
            form.note = props.item.note;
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

            if (models.value.payment_terms && form.payment_terms[index]) {
                depositTerm = searchById(form.payment_terms[index], models.value.payment_terms).name;
            }

            deposits.value[index] = {
                depositValue: depositValue,
                depositTerm: depositTerm,
            };
        })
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

                        <!-- Contract Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.contract_number"
                            :error="form.errors.contract_number"
                        >
                            Contract Number
                        </UInput>

                        <!-- Contract Date -->
                        <UDatePicker
                            class="col-sm-4"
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

                        <!-- Number of Containers -->
                        <UInput
                            class="col-sm-4"
                            :type="'number'"
                            v-model="form.containers_quantity"
                            :error="form.errors.containers_quantity"
                        >
                            Number of Containers
                        </UInput>

                        <!-- Container -->
                        <ContainerSnippetInput
                            class="col-sm-4"
                            :items="models.containers"
                            v-model="form.container_id"
                            :error="form.errors.container_id"
                        />

                        <!-- Incoterm -->
                        <IncotermSnippetInput
                            class="col-sm-4"
                            :items="models.incoterms"
                            v-model="form.incoterm_id"
                            :error="form.errors.incoterm_id"
                        />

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

                        <!-- Packing -->
                        <PackingSnippetInput
                            class="col-sm-12"
                            :items="models.packings"
                            v-model="form.packing_id"
                            :error="form.errors.packing_id"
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
                            :error="form.errors.shipment_schedule"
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
                            :error="form.errors.loading_requirement"
                        >
                            Loading Requirement
                        </UInput>

                        <!-- Payment -->
                        <PaymentSnippetInput
                            class="col-sm-6"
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
                        <!--                        <UCombobox-->
                        <!--                            class="col-sm-6"-->
                        <!--                            :items="models.payment_terms"-->
                        <!--                            v-model="form.payment_terms"-->
                        <!--                            :error="form.errors.payment_terms"-->
                        <!--                            multiple-->
                        <!--                            trim-selected-title-->
                        <!--                        >-->
                        <!--                            Payment Terms {{-->
                        <!--                                form.payment_terms && deposits[form.payment_terms.length] ? '(for ' + deposits[form.payment_terms.length] + '%)' : null-->
                        <!--                            }}-->
                        <!--                        </UCombobox>-->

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
                            :error="form.errors"
                        />

                        <!-- Seller Bank -->
                        <BankSnippetInput
                            class="col-sm-6"
                            label="Seller Bank"
                            v-model="form.seller_bank_id"
                            :items="models.banks"
                            :error="form.errors.seller_bank_id"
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
                            :error="form.errors['bl_instructions.description']"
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
                            :error="form.errors.other_terms"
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
                            :error="form.errors.note"
                        >
                            Note
                        </UInput>

                        <!-- check box -->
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
