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

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);

const {models, getModels} = useModels();

const props = defineProps({
    item: {
        type: Object,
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
    title: null,
    contract_number: null,
    buyer: null,
    seller: null,
    commodity: null,
    quantity: null,
    quantity_tolerance: null,
    container: null,
    unit_price: null,
    currency: null,
    unit_measure: null,
    total_value: null,
    contract_value: null,
    port_discharge: null,
    port_destination: null,
    incoterm: null,
    packing: null,
    payment: null,
    payment_term: null,
    ETA: null,
    shipment_schedule: null,
    loading_requirement: null,
    seller_bank: {
        title: null,
        bank_name: null,
        swift_code: null,
        account_number: null,
        address: null,
    },
    bl_instructions: {
        hs_code: null,
        description: null,
        shipper: null,
        consignee: null,
        notify_party: null,
    },
    note: {
        other_note: null,
    },
    documents: null,
    additional_conditions: false,
    contract_terms: null,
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
    if (props.item) {
        form.heading = props.item.heading;
        form.title = props.item.title;
        form.contract_number = props.item.contract_number;
        form.buyer = props.item.buyer;
        form.seller = props.item.seller;
        form.commodity = props.item.commodity.name;
        form.quantity = props.item.quantity;
        form.quantity_tolerance = props.item.quantity_tolerance;
        form.container = props.item.container.name;
        form.unit_price = props.item.unit_price;
        form.currency = props.item.currency;
        form.unit_measure = props.item.unit_measure;
        form.total_value = props.item.total_value;
        form.contract_value = props.item.contract_value;
        form.incoterm = props.item.incoterm;
        form.packing = props.item.packing.name;
        form.payment = props.item.payment.name;
        form.payment_term = props.item.payment_term.name;
        form.ETA = props.item.etas;
        form.shipment_schedule = props.item.shipment_schedule;
        form.loading_requirement = props.item.loading_requirement;
        form.seller_bank = props.item.seller_bank;
        form.additional_conditions = props.item.additional_conditions;

        if(props.item.port_discharge){
            form.port_discharge = props.item.port_discharge.name;
        }

        if (props.item.port_destination){
            form.port_destination = props.item.port_destination.name;
        }

        if (props.item.bl_instructions){
            form.bl_instructions = {
                id: props.item.bl_instructions.id,
                hs_code:  props.item.bl_instructions.hs_code,
                description: props.item.bl_instructions.description,
                shipper: props.item.bl_instructions.shipper,
                consignee: props.item.bl_instructions.consignee,
                notify_party: props.item.bl_instructions.notify_party,
            };

            form.contract_terms = props.item.bl_instructions.contract_terms;
        }

        if (props.item.documents){
            form.documents = props.item.documents;
        }

        if (props.item.note){
            form.note = props.item.note;
        }
    }
}

const updateETA = (value) => {
    form.ETA = value;
}

// seller bank watcher
watch(() => form.seller_bank.title, (value) => {
    if (typeof value === 'object' && value != null) {
        form.seller_bank.title = value.title;
        form.seller_bank.bank_name = value.bank_name;
        form.seller_bank.swift_code = value.swift_code;
        form.seller_bank.swift_code = value.swift_code;
        form.seller_bank.account_number = value.account_number;
        form.seller_bank.address = value.address;
    } else if (typeof value === 'string') {
        form.seller_bank.title = value;
    } else {
        form.seller_bank = {
            title: null,
            bank_name: null,
            swift_code: null,
            account_number: null,
            address: null,
        };
    }
})

watch(() => form.bl_instructions.shipper, (value) => {
    if (value){
        form.bl_instructions.shipper_id = value.id
    }
})
watch(() => form.bl_instructions.consignee, (value) => {
    if (value){
        form.bl_instructions.consignee_id = value.id
    }
})
watch(() => form.bl_instructions.notify_party, (value) => {
    if (value){
        form.bl_instructions.notify_party_id = value.id
    }
})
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

                        <!-- Container -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.containers"
                            v-model="form.container"
                            :error="form.errors.container"

                        >
                            Container
                        </UCombobox>

                        <!-- Unit Price -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.unit_price"
                            :error="form.errors.unit_price"

                        >
                            Unit Price
                        </UInput>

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

                        <!-- Total Value -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.total_value"
                            :error="form.errors.total_value"
                        >
                            Total Value
                        </UInput>

                        <!-- Contract Value -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            v-model="form.contract_value"
                            :error="form.errors.contract_value"
                        >
                            Contract Value
                        </UInput>

                        <!-- Port Discharge -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.ports"
                            v-model="form.port_discharge"
                            :error="form.errors.port_discharge"
                        >
                            Port Discharge
                        </UCombobox>

                        <!-- Port Destination -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.ports"
                            v-model="form.port_destination"
                            :error="form.errors.port_destination"
                        >
                            Port Destination
                        </UCombobox>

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

                        <hr>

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
                        <h3> Seller Bank </h3>
                        <!-- Seller Bank -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.seller_banks"
                            :item-title="'title'"
                            v-model="form.seller_bank.title"
                            :error="form.errors['seller_bank.title']"
                            return-object
                        >
                            Bank Title
                        </UCombobox>

                        <!-- Bank Name -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.seller_bank.bank_name"
                            :error="form.errors['seller_bank.bank_name']"
                        >
                            Bank Name
                        </UInput>

                        <!-- Account Number -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.seller_bank.account_number"
                            :error="form.errors['seller_bank.account_number']"
                        >
                            Account Number
                        </UInput>

                        <!-- Swift Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.seller_bank.swift_code"
                            :error="form.errors['seller_bank.swift_code']"
                        >
                            Swift Code
                        </UInput>

                        <!-- Address -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.seller_bank.address"
                            :error="form.errors['seller_bank.address']"
                        >
                            Address
                        </UInput>

                        <hr>

                        <h3> BL Instruction </h3>

                        <!-- Shipper -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.bl_instructions.shipper"
                            return-object
                        >
                            Shipper
                        </UAutocomplete>

                        <!-- Consignee -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.bl_instructions.consignee"
                            return-object
                        >
                            Consignee
                        </UAutocomplete>

                        <!-- Notify Party -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.parties"
                            v-model="form.bl_instructions.notify_party"
                            return-object
                        >
                            Notify Party
                        </UAutocomplete>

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

                        <!-- Documents -->
                        <h3> Documents </h3>
                        <UAutocomplete
                            class="col-sm-12"
                            :items="models.documents"
                            v-model="form.documents"
                            return-object
                            multiple
                        >
                            Documents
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

                        <!-- check box -->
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
