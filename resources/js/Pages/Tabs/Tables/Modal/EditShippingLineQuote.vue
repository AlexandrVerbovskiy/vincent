<script setup>
import {computed, inject, ref, watch} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";

import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'
import useModels from "@/Components/composables/models.js";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import URecalculateInput from "@/Components/UComponent/Form/URecalculateInput.vue";

const loadFromServer = inject("loadFromServer");
const routes = inject('routes');
const expectedTypes = inject('expectedTypes', null);
const {models, getModels} = useModels();

const rateStartDate = computed(() => form.rate_start_date);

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
    autoClose: {
        type: Boolean,
        default: true,
    }
});

const dialog = ref(false);

const shippingCompany = ref(null);

const form = useForm({
    recalculate: null,

    rate_start_date: '',
    rate_end_date: '',
    quote_contract_reference: '',
    routing_party: '',
    origin_country: null,
    load_port_code: '',
    load_port_name: '',
    transshipment_port_code: '',
    transshipment_port_name: '',
    destination_port_code: '',
    destination_port_name: '',
    destination_country: null,
    free_time_port_of_loading: '',
    commodity: null,
    container_size: '',
    container_type: '',
    currency: null,
    shipping_company: {
        name: '',
    },

    sea: null,
    bunker: null,
    othc: null,
    carrier_security_fee: null,
    ems_scc: null,
    destination_land_freight: null,
    document_fee: null,
    destination_thc: null,
    destination_doc_fee: null,
    equipment_maintenance_fee: null,
    cleaning_charge_destination: null,
    customs_doc_fee_destination: null,
    local_supplementary_charge_dest: null,
    cargo_release_fee: null,
    sealing_charge_destination: null,
    tax_import: null,

    overall_freight_rate: null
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
            if (props.autoClose) {
                form.reset();
                shippingCompany.value = null;
                dialog.value = false;
            }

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
        'Country',
        'Currency',
        'Commodity',
        'ShippingCompany',
        'ChargeUnit',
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
        form.rate_start_date = props.item.rate_start_date;
        form.rate_end_date = props.item.rate_end_date;
        form.quote_contract_reference = props.item.quote_contract_reference;
        form.routing_party = props.item.routing_party;
        form.origin_country = props.item.origin_country;
        form.load_port_code = props.item.load_port_code;
        form.load_port_name = props.item.load_port_name;
        form.transshipment_port_code = props.item.transshipment_port_code;
        form.transshipment_port_name = props.item.transshipment_port_name;
        form.destination_port_code = props.item.destination_port_code;
        form.destination_port_name = props.item.destination_port_name;
        form.destination_country = props.item.destination_country;
        form.free_time_port_of_loading = props.item.free_time_port_of_loading;
        form.container_size = props.item.container_size;
        form.container_type = props.item.container_type;
        form.rate_types = props.item.rate_types;

        form.overall_freight_rate = props.item.overall_freight_rate;

        form.commodity = props.item.commodity;

        if (props.item.sea) {
            form.sea = props.item.sea;
        }

        if (props.item.bunker) {
            form.bunker = props.item.bunker;
        }

        if (props.item.othc) {
            form.othc = props.item.othc;
        }

        if (props.item.carrier_security_fee) {
            form.carrier_security_fee = props.item.carrier_security_fee;
        }

        if (props.item.ems_scc) {
            form.ems_scc = props.item.ems_scc;
        }

        if (props.item.destination_land_freight) {
            form.destination_land_freight = props.item.destination_land_freight;
        }

        if (props.item.document_fee) {
            form.document_fee = props.item.document_fee;
        }

        if (props.item.destination_thc) {
            form.destination_thc = props.item.destination_thc;
        }

        if (props.item.destination_doc_fee) {
            form.destination_doc_fee = props.item.destination_doc_fee;
        }

        if (props.item.equipment_maintenance_fee) {
            form.equipment_maintenance_fee = props.item.equipment_maintenance_fee;
        }

        if (props.item.cleaning_charge_destination) {
            form.cleaning_charge_destination = props.item.cleaning_charge_destination;
        }

        if (props.item.customs_doc_fee_destination) {
            form.customs_doc_fee_destination = props.item.customs_doc_fee_destination;
        }

        if (props.item.local_supplementary_charge_dest) {
            form.local_supplementary_charge_dest = props.item.local_supplementary_charge_dest;
        }

        if (props.item.cargo_release_fee) {
            form.cargo_release_fee = props.item.cargo_release_fee;
        }

        if (props.item.sealing_charge_destination) {
            form.sealing_charge_destination = props.item.sealing_charge_destination;
        }

        if (props.item.tax_import) {
            form.tax_import = props.item.tax_import;
        }

        if (props.item.currency) {
            form.currency = props.item.currency;
        }

        // Shipping Line CMP
        if (props.item.shipping_company) {
            form.shipping_company.id = props.item.shipping_company.id;
            form.shipping_company.code = props.item.shipping_company.code;
            form.shipping_company.name = props.item.shipping_company.name;
            form.shipping_company.email = props.item.shipping_company.email;
            form.shipping_company.description = props.item.shipping_company.description;
        }
    }
}

watch(() => form.shipping_company, (value) => {
    if (typeof value === 'string') {
        form.shipping_company = {
            id: '',
            code: '',
            name: value,
            email: '',
            phone: '',
            description: '',
        }
    } else if (value === null) {
        form.shipping_company = {
            id: '',
            code: '',
            name: '',
            email: '',
            phone: '',
            description: '',
        }
    }
});

watch(rateStartDate, (value) => {
    form.rate_end_date = value;
});

// watch([
//     () => form.sea,
//     () => form.bunker,
//     () => form.document_fee,
//     () => form.equipment_maintenance_fee,
// ], (value) => {
//     form.overall_freight_rate = value.reduce((acc, value) => acc + (value || 0), 0).toFixed(2);
// })
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="1300px"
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
                    <div class="d-inline-flex row g-3 mb-4">
                        <!-- Shipping Line Code -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.shipping_company.code"
                            :error="form.errors['shipping_company.code']"
                        >
                            Shipping Line Code
                        </UInput>

                        <!-- Shipping Line Name -->
                        <UCombobox
                            class="col-sm-6"
                            v-model="form.shipping_company"
                            :items="models.shipping_companies"
                            :error="form.errors['shipping_company.name']"
                            return-object
                        >
                            Shipping Line Name
                        </UCombobox>

                        <!-- Email -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.shipping_company.email"
                            :type="'email'"
                            :error="form.errors['shipping_company.email']"
                        >
                            Email
                        </UInput>

                        <!-- Phone -->
                        <UInput
                            class="col-sm-6"
                            v-model="form.shipping_company.phone"
                            :error="form.errors['shipping_company.phone']"
                        >
                            Phone
                        </UInput>

                        <!-- Description -->
                        <UInput
                            v-model="form.shipping_company.description"
                            :type="'textarea'"
                            :error="form.errors['shipping_company.description']"
                        >
                            Description
                        </UInput>

                        <hr>
                        <h3>Rate information</h3>

                        <!-- Rate Start Date -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate Start Date</label>
                            <vue-date-picker
                                v-model="form.rate_start_date"
                                week-numbers="iso"
                                teleport-center
                                :enable-time-picker="false"
                                :min-date="new Date()"
                            ></vue-date-picker>
                        </div>
                        <!-- Rate End Date -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate End Date</label>
                            <vue-date-picker
                                v-model="form.rate_end_date"
                                week-numbers="iso"
                                teleport-center
                                :min-date="form.rate_start_date"
                                :enable-time-picker="false"
                            ></vue-date-picker>
                        </div>

                        <!-- Quote Contract Reference -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.quote_contract_reference"
                            :error="form.errors.quote_contract_reference"
                        >
                            Quote Contract Reference
                        </UInput>

                        <!-- Routing Party -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.routing_party"
                            :error="form.errors.routing_party"
                        >
                            Routing Party
                        </UInput>

                        <!-- Origin Country -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.countries"
                            v-model="form.origin_country"
                            :error="form.errors.origin_country"
                        >
                            Origin Country
                        </UAutocomplete>

                        <!-- Load Port Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Load Port Code</label>
                            <input
                                v-model="form.load_port_code"
                                type="text"
                                class="form-control"
                                placeholder="Load Port Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.load_port_code"
                            />
                        </div>
                        <!-- Load Port Name -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Load Port Name</label>
                            <input
                                v-model="form.load_port_name"
                                type="text"
                                class="form-control"
                                placeholder="Load Port Name"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.load_port_name"
                            />
                        </div>
                        <!-- Transshipment Port Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Transshipment Port Code</label>
                            <input
                                v-model="form.transshipment_port_code"
                                type="text"
                                class="form-control"
                                placeholder="Transshipment Port Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.transshipment_port_code"
                            />
                        </div>
                        <!-- Transshipment Port Name -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Transshipment Port Name</label>
                            <input
                                v-model="form.transshipment_port_name"
                                type="text"
                                class="form-control"
                                placeholder="Transshipment Port Name"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.transshipment_port_name"
                            />
                        </div>
                        <!-- Destination Port Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Destination Port Code</label>
                            <input
                                v-model="form.destination_port_code"
                                type="text"
                                class="form-control"
                                placeholder="Destination Port Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.destination_port_code"
                            />
                        </div>

                        <!-- Load Port Name -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Destination Port Name</label>
                            <input
                                v-model="form.destination_port_name"
                                type="text"
                                class="form-control"
                                placeholder="Destination Port Name"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.destination_port_name"
                            />
                        </div>
                        <!-- Destination Country -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Destination Country</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="form.destination_country"
                                :items="models.countries"
                                item-title="name"
                                item-value="name"
                                variant="outlined"
                                clearable
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError
                                class="mt-2"
                                :message="form.errors.destination_country"
                            />
                        </div>
                        <!-- Free Time Port of Loading -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Free Time Port of Loading</label>
                            <input
                                v-model="form.free_time_port_of_loading"
                                type="text"
                                class="form-control"
                                placeholder="Free Time Port of Loading"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.free_time_port_of_loading"
                            />
                        </div>
                        <!-- Commodity -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Commodity Type</label>
                            <v-combobox
                                class="nifty-autocomplete"
                                v-model="form.commodity"
                                :items="models.commodities"
                                item-title="name"
                                item-value="name"
                                variant="outlined"
                                clearable
                                hide-details
                                hide-selected
                                :return-object="false"
                            ></v-combobox>
                            <InputError
                                class="mt-2"
                                :message="form.errors.commodity"
                            />
                        </div>
                        <!-- Container Size -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Container Size</label>
                            <input
                                v-model="form.container_size"
                                type="text"
                                class="form-control"
                                placeholder="Container Size"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.container_size"
                            />
                        </div>
                        <!-- Container Type -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Container Type</label>
                            <input
                                v-model="form.container_type"
                                type="text"
                                class="form-control"
                                placeholder="Container Type"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.container_type"
                            />
                        </div>

                        <!-- Currency -->
                        <UAutocomplete
                            class="col-sm-6"
                            v-model="form.currency"
                            :items="models.currencies"
                            :item-title="'code'"
                            :error="form.errors.currency"
                            return-object
                            auto-select-first
                        >
                            Balance Currency
                        </UAutocomplete>

                        <hr>
                        <h3>Rate types</h3>


                        <!-- SEA -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.sea"
                            :error="form.errors.sea"
                        >
                            SEA
                        </URecalculateInput>

                        <!-- Bunker -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.bunker"
                            :error="form.errors.bunker"
                        >
                            Bunker
                        </URecalculateInput>

                        <!-- OTHC -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.othc"
                            :error="form.errors.othc"
                        >
                            OTHC
                        </URecalculateInput>

                        <!-- Carrier Security Fee -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.carrier_security_fee"
                            :error="form.errors.carrier_security_fee"
                        >
                            Carrier Security Fee
                        </URecalculateInput>

                        <!-- EMS SCC -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.ems_scc"
                            :error="form.errors.ems_scc"
                        >
                            EMS SCC
                        </URecalculateInput>

                        <!-- Destination Land Freight -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.destination_land_freight"
                            :error="form.errors.destination_land_freight"
                        >
                            Destination Land Freight
                        </URecalculateInput>

                        <!-- Document Fee -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.document_fee"
                            :error="form.errors.document_fee"
                        >
                            Document Fee
                        </URecalculateInput>

                        <!-- Destination THC -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.destination_thc"
                            :error="form.errors.destination_thc"
                        >
                            Destination THC
                        </URecalculateInput>

                        <!-- Destination Doc Fee -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.destination_doc_fee"
                            :error="form.errors.destination_doc_fee"
                        >
                            Destination Doc Fee
                        </URecalculateInput>

                        <!-- Equipment Maintenance Fee -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.equipment_maintenance_fee"
                            :error="form.errors.equipment_maintenance_fee"
                        >
                            Equipment Maintenance Fee
                        </URecalculateInput>

                        <!-- Cleaning Charge Destination -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.cleaning_charge_destination"
                            :error="form.errors.cleaning_charge_destination"
                        >
                            Cleaning Charge Destination
                        </URecalculateInput>

                        <!-- Customs Doc Fee Destination -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.customs_doc_fee_destination"
                            :error="form.errors.customs_doc_fee_destination"
                        >
                            Customs Doc Fee Destination
                        </URecalculateInput>

                        <!-- Local Supplementary Charge Dest -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.local_supplementary_charge_dest"
                            :error="form.errors.local_supplementary_charge_dest"
                        >
                            Local Supplementary Charge Dest
                        </URecalculateInput>

                        <!-- Cargo Release Fee -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.cargo_release_fee"
                            :error="form.errors.cargo_release_fee"
                        >
                            Cargo Release Fee
                        </URecalculateInput>

                        <!-- Sealing Charge Destination -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.sealing_charge_destination"
                            :error="form.errors.sealing_charge_destination"
                        >
                            Sealing Charge Destination
                        </URecalculateInput>

                        <!-- Tax Import -->
                        <URecalculateInput
                            class="col-sm-6"
                            :default-currency="form.currency"
                            :currencies="models.currencies"
                            :charge-units="models.charge_units"
                            v-model="form.tax_import"
                            :error="form.errors.tax_import"
                        >
                            Tax Import
                        </URecalculateInput>

                        <!-- Overall Freight Rate -->
                        <UInput
                            class="col-sm-6"
                            :type="'number'"
                            :step="'0.01'"
                            v-model="form.overall_freight_rate"
                            :error="form.errors.overall_freight_rate"
                        >
                            {{
                                form.currency ? `Overall Freight Rate (${form.currency.code})` : 'Overall Freight Rate'
                            }}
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
