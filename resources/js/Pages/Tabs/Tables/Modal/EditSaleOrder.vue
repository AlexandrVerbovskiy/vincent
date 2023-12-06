<script setup>
import {inject, onMounted, ref, watch} from 'vue';
import {useForm} from "@inertiajs/vue3";

import '@vuepic/vue-datepicker/dist/main.css'
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import ETAInputComponent from "@/Pages/Tabs/Tables/Parts/ETAInputComponent.vue";
import AttachmentQualityPhotos from "@/Pages/Tabs/Tables/Parts/AttachmentQualityPhotos.vue";
import OperationButton from "@/Components/Buttons/OperationButton.vue";
import OtherTermInput from "@/Pages/Tabs/Tables/Parts/Orders/SaleOrder/OtherTermInput.vue";
import VInfinityAutocomplete from "@/Components/VComponent/Lists/VInfinityAutocomplete.vue";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import DocumentSnippetInput from "@/Pages/Tabs/Tables/Parts/Snippets/DocumentSnippetInput.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);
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

let form = useForm({
    clone_id: null,

    title: null,
    contract_number: null,
    contract_date: null,
    buyer: null,
    seller: null,
    commodity: null,
    type_of_commodity: null,
    quantity: null,
    quantity_tolerance: null,
    container: null,
    containers_quantity: null,
    unit_price: null,
    currency: null,
    unit_measure: null,
    contract_value: null,
    port_discharge: null,
    port_destination: null,
    port_loading: null,
    incoterm: null,
    packing: null,
    payment: null,
    payment_terms: null,
    ETA: null,
    shipment_schedule: null,
    shipment_schedule_prefix: null,
    loading_requirement: null,
    loading_prefix: null,
    seller_bank: {
        title: null,
        bank_name: null,
        swift_code: null,
        account_number: null,
        address: null,
    },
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
        'Commodity',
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
    form.errors = '';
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
        form.container = props.item.container.name;
        form.unit_price = props.item.unit_price;
        form.currency = props.item.currency;
        form.unit_measure = props.item.unit_measure;
        form.contract_value = props.item.contract_value;

        form.packing = props.item.packing.name;
        form.payment = props.item.payment.name;

        form.ETA = props.item.etas;
        form.shipment_schedule = props.item.shipment_schedule;
        form.shipment_schedule_prefix = props.item.shipment_schedule_prefix;
        form.loading_requirement = props.item.loading_requirement;
        form.loading_prefix = props.item.loading_prefix;
        form.seller_bank = props.item.seller_bank;

        form.other_terms = props.item.other_terms;

        if(props.item.commodity){
            form.commodity = props.item.commodity.name;
        }

        if (props.item.type_of_commodity) {
            form.type_of_commodity = props.item.type_of_commodity.name;
        }

        if (props.item.payment_terms) {
            form.payment_terms = props.item.payment_terms.map(term => term.name);
        }

        if (props.item.additional_conditions) {
            form.additional_conditions = true;
        }

        if (props.item.incoterm) {
            form.incoterm = props.item.incoterm.title;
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
                shipper: props.item.bl_instructions.shipper,
                consignee: props.item.bl_instructions.consignee,
                notify_party: props.item.bl_instructions.notify_party,
            };

            form.contract_terms = props.item.bl_instructions.contract_terms;
        }

        if (props.item.documents) {
            form.documents = props.item.documents;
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
        let inputString = [form.payment];

        let regex = /(\d+)/g;

        let resultArrays = inputString.map(inputString => {
            const resultArray = [];
            let match;
            while ((match = regex.exec(inputString)) !== null) {
                resultArray.push(parseInt(match[1], 10));
            }
            deposits.value = resultArray;
        });
    }
}

const deposits = ref([]);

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
    if (value) {
        form.bl_instructions.shipper_id = value.id
    }
})
watch(() => form.bl_instructions.consignee, (value) => {
    if (value) {
        form.bl_instructions.consignee_id = value.id
    }
})
watch(() => form.bl_instructions.notify_party, (value) => {
    if (value) {
        form.bl_instructions.notify_party_id = value.id
    }
})

watch([
    () => form.quantity,
    () => form.unit_price
], (values) => {
    let hasNotNullValue = values.some((value) => value !== null);

    if (hasNotNullValue) {
        form.contract_value = form.quantity * form.unit_price;
    }
})

watch([
    () => form.contract_value,
    () => form.payment,
    () => form.payment_terms,
], (value) => {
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
                            auto-select-first
                        >
                            Seller
                        </UAutocomplete>

                        <!-- Commodity -->
                        <UCombobox
                            class="col-xxl-2 col-xl-6 col-sm-12 col-lg-6"
                            :items="models.commodities"
                            v-model="form.commodity"
                            :error="form.errors.commodity"
                        >
                            Commodity
                        </UCombobox>

                        <!-- Type Of Commodity -->
                        <UCombobox
                            class="col-xxl-2 col-xl-6 col-sm-12 col-lg-6"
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
                        <UCombobox
                            class="col-sm-4"
                            :items="models.containers"
                            v-model="form.container"
                            :error="form.errors.container"

                        >
                            Container
                        </UCombobox>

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
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            :item-title="'port_country_name'"
                            :filter-keys="['raw.port_country_name','raw.un_code']"
                            :api-route-name="'port.get'"
                            v-model="form.port_loading"
                            :items="models.ports"
                            :error="form.errors.port_loading"
                        >
                            Port Loading
                        </ULazyAutocompleteInput>

                        <!-- Port Destination -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            :item-title="'port_country_name'"
                            :filter-keys="['raw.port_country_name','raw.un_code']"
                            :api-route-name="'port.get'"
                            v-model="form.port_destination"
                            :items="models.ports"
                            :error="form.errors.port_destination"
                        >
                            Port Destination
                        </ULazyAutocompleteInput>

<!--                        <UAutocomplete-->
<!--                            class="col-sm-4"-->
<!--                            :items="models.ports"-->
<!--                            :item-title="'port_country_name'"-->
<!--                            custom-title-upper-case-->
<!--                            v-model="form.port_destination"-->
<!--                            :error="form.errors.port_destination"-->
<!--                            return-object-->
<!--                        >-->
<!--                            Port Destination-->
<!--                        </UAutocomplete>-->

                        <!-- Packing -->
                        <UCombobox
                            class="col-sm-4"
                            :items="models.packings"
                            v-model="form.packing"
                            :error="form.errors.packing"
                        >
                            Packing
                        </UCombobox>


                        <!-- Shipment Schedule Prefix -->
                        <UCombobox
                            class="col-xxl-2 col-xl-6 col-sm-12"
                            :items="models.shipment_schedule_prefixes"
                            :item-title="'title'"
                            v-model="form.shipment_schedule_prefix"
                        >
                            Shipment Schedule Prefix
                        </UCombobox>

                        <!-- Shipment Schedule -->
                        <UDatePicker
                            class="col-xxl-2 col-xl-6 col-sm-12"
                            v-model="form.shipment_schedule"
                            :error="form.errors.shipment_schedule"
                        >
                            Shipment Schedule
                        </UDatePicker>

                        <!-- Loading Prefix -->
                        <UCombobox
                            class="col-xxl-2 col-xl-6 col-sm-12"
                            :items="models.loading_prefixes"
                            :item-title="'title'"
                            v-model="form.loading_prefix"
                        >
                            Loading Prefix
                        </UCombobox>

                        <!-- Loading Requirement -->
                        <UInput
                            class="col-xxl-2 col-xl-6 col-sm-12"
                            type="number"
                            v-model="form.loading_requirement"
                            :error="form.errors.loading_requirement"
                        >
                            Loading Requirement
                        </UInput>

                        <!-- Payment -->
                        <UCombobox
                            class="col-sm-6"
                            :items="models.payments"
                            v-model="form.payment"
                            :error="form.errors.payment"
                        >
                            Payment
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
                            Payment Terms {{
                                form.payment_terms && deposits[form.payment_terms.length] ? '(for ' + deposits[form.payment_terms.length] + '%)' : null
                            }}
                        </UCombobox>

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
                                    {{ depositRounded(form.contract_value / deposit) }}
                                    {{
                                        form.payment_terms && form.payment_terms[index] ? form.payment_terms[index] : null
                                    }}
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

                        <!-- Other Terms -->
                        <OtherTermInput
                            :items="models.other_terms"
                            v-model="form.other_terms"
                            :error="form.errors.other_terms"
                        />

                        <hr>

                        <v-checkbox
                            :key="134"
                            label="Additional Conditions"
                            v-model="form.additional_conditions"
                        />

                        <!-- Documents -->
                        <h3> Documents </h3>

                        <DocumentSnippetInput
                            class="col-sm-12"
                            :items="models.documents"
                            v-model="form.documents"
                        />
<!--                        <UAutocomplete-->
<!--                            class="col-sm-12"-->
<!--                            :items="models.documents"-->
<!--                            v-model="form.documents"-->
<!--                            return-object-->
<!--                            multiple-->
<!--                        >-->
<!--                            Documents-->
<!--                        </UAutocomplete>-->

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
