<script setup>
import {inject, ref, watch} from 'vue';
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/Form/UInput.vue";
import UDatePicker from "@/Components/Form/UDatePicker.vue";
import UCombobox from "@/Components/Form/UCombobox.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/Form/UAutocomplete.vue";
import ETAInputComponent from "@/Pages/Tabs/Tables/Parts/ETAInputComponent.vue";
import AttachmentsComponent from "@/Pages/Tabs/Tables/Parts/AttachmentsComponent.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: Object,
        default: {
            item:{
                attachments:[],
            }
        }
    },
    action: {
        method: {
            type: String,
            required: true,
        },
        route: {
            type: String,
            required: true,
        },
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
    heading: null,
    po_number: null,
    contract_date: null,
    buyer: null,
    seller: null,
    commodity: null,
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
    origin_country: null,
    payment_term: null,
    ETA: null,
    loading: null,
    contract_terms: null,
    note: {
        other_note: null,
    },
    attachments: null,
});

const submit = () => {
    switch (props.action.method) {
        case 'post':
            return post();
        case 'put':
            return put();
    }
}

const post = () => {
    form.post(route(props.action.route), {
        onSuccess: () => {
            form.reset();
            dialog.value = false;
            loadFromServer();
        }
    });
};

const put = () => {
    form.post(route(props.action.route, {id: props.item.id}), {
        onSuccess: () => {
            dialog.value = false;
            loadFromServer();
        }
    });
};

const open = () => {
    getModels([
        'Party',
        'Commodity',
        'Currency',
        'UnitMeasure',
        'Port',
        'Incoterm',
        'Packing',
        'Payment',
        'PaymentTerm',
        'Country',
        'ContractTerm'
    ]);
    prepareForm();
}

const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}

const prepareForm = () => {
    if (props.item.heading) {

        form.heading = props.item.heading;
        form.po_number = props.item.po_number;
        form.contract_date = props.item.contract_date;
        form.buyer = props.item.buyer;
        form.seller = props.item.seller;
        form.commodity = props.item.commodity.name;
        form.quantity = props.item.quantity;
        form.quantity_tolerance = props.item.quantity_tolerance;
        form.currency = props.item.currency;
        form.unit_measure = props.item.unit_measure;
        form.unit_price = props.item.unit_price;
        form.latest_date_shipment = props.item.latest_date_shipment;
        form.origin_country = props.item.origin_country;
        form.incoterm = props.item.incoterm;
        form.packing = props.item.packing.name;
        form.payment = props.item.payment.name;
        form.payment_term = props.item.payment_term.name;
        form.ETA = props.item.etas;
        form.loading = props.item.loading;
        form.contract_terms = props.item.contract_terms

        if(props.item.port_loading){
            form.port_loading = props.item.port_loading.name;
        }

        if (props.item.note) {
            form.note = props.item.note;
        }
    }
}

const updateETA = (value) => {
    form.ETA = value;
}

const updateAttachment = (attachment) => {
    form.attachments = attachment;
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="80%"
    >
        <template v-slot:activator="{ props }">
            <button
                @click="open"
                v-bind="props"
                :style="button.styles"
                :class="button.classes"
            >
                <slot name="button-icon"></slot>
                {{ button.title }}
            </button>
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
                        <UInput
                            class="col-sm-4"
                            v-model="form.heading"
                            :error="form.errors.heading"
                        >
                            Heading
                        </UInput>

                        <!-- PO Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.po_number"
                            :error="form.errors.po_number"
                        >
                            PO Number
                        </UInput>

                        <!-- Contract Date -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.contract_date"
                            :error="form.errors.contract_date"
                        >
                            Contract Date
                        </UDatePicker>

                        <!-- Buyer -->
                        <UAutocomplete
                            class="col-sm-4"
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
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.seller"
                            :error="form.errors.seller"
                            return-object
                        >
                            Seller
                        </UAutocomplete>

                        <!-- Commodity -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.commodities"
                            v-model="form.commodity"
                            :error="form.errors.commodity"
                        >
                            Commodity
                        </UCombobox>

                        <!-- Quantity -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.quantity"
                            :error="form.errors.quantity"

                        >
                            Quantity
                        </UInput>

                        <!-- Quantity Tolerance -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.quantity_tolerance"
                            :error="form.errors.quantity_tolerance"

                        >
                            Quantity Tolerance (%)
                        </UInput>

                        <!-- Unit Price -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.unit_price"
                            :error="form.errors.unit_price"
                        >
                            Unit Price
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

                        <!-- Port Loading -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.ports"
                            v-model="form.port_loading"
                            :error="form.errors.port_loading"
                        >
                            Port Loading
                        </UCombobox>

                        <!-- Latest Date Shipment -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.latest_date_shipment"
                            :error="form.errors.latest_date_shipment"
                        >
                            Latest Date Shipment
                        </UDatePicker>

                        <!-- Origin Country -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.countries"
                            :item-title="'name'"
                            v-model="form.origin_country"
                            :error="form.errors.origin_country"
                            return-object
                        >
                            Origin Country
                        </UAutocomplete>

                        <!-- Loading -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.loading"
                            :error="form.errors.loading"
                        >
                            Loading
                        </UInput>

                        <!-- Incoterm -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.incoterms"
                            :item-title="'title'"
                            v-model="form.incoterm"
                            :error="form.errors.incoterm"
                            return-object
                        >
                            Incoterm
                        </UAutocomplete>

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
                        <UCombobox
                            class="col-sm-4"
                            :items="models.payments"
                            v-model="form.payment"
                            :error="form.errors.payment"
                        >
                            Payment
                        </UCombobox>

                        <!-- Payment Term -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.payment_terms"
                            v-model="form.payment_term"
                            :error="form.errors.payment_term"
                        >
                            Payment Term
                        </UCombobox>

                        <!-- Shipment Schedule -->
                        <UDatePicker
                            class="col-sm-4"
                            v-model="form.shipment_schedule"
                            :error="form.errors.shipment_schedule"
                        >
                            Shipment Schedule
                        </UDatePicker>

                        <!-- Loading Requirement -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.loading_requirement"
                            :error="form.errors.loading_requirement"
                        >
                            Loading Requirement
                        </UInput>

                        <hr>
                        <!-- ETA -->
                        <ETAInputComponent
                            @update-item="updateETA"
                            :items="form.ETA"
                            :error="form.errors.ETA"
                        />

                        <hr>

                        <!-- Contract Terms -->
                        <UAutocomplete
                            class="col-sm-12"
                            :items="models.contract_terms"
                            :item-title="'term'"
                            v-model="form.contract_terms"
                            return-object
                            multiple
                            :error="form.errors.contract_terms"
                        >
                            Contract Terms
                        </UAutocomplete>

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
                            :attachments="props.item.attachments"
                            :on-update-attachment="updateAttachment"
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
