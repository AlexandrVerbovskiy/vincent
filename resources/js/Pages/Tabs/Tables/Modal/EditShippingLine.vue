<script setup>
import {computed, inject, ref, watch} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {useForm} from "@inertiajs/vue3";

import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'
import useCurrencies from "@/Components/composables/currencies.js";
import useCountries from "@/Components/composables/countries.js";
import useCommodities from "@/Components/composables/commodities.js";
import useModels from "@/Components/composables/models.js";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);
const {models, getModels} = useModels();

const rateStartDate = computed(() => form.rate_information.rate_start_date);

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

const shippingCompany = ref(null);

const form = useForm({
    shipping_company: {
        id: '',
        code: '',
        name: '',
        email: '',
        phone: '',
        description: '',
    },
    rate_information: {
        id: '',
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
        destination_country: null,
        free_time_port_of_loading: '',
        commodity: null,
        container_size: '',
        container_type: '',
        rate_types: '',
        per_container_shipment: '',
        currency: null,
        amount: '',
    }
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
            shippingCompany.value = null;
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
    getModels(['Country', 'Currency', 'Commodity', 'ShippingCompany']);
    prepareForm();
}

const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}

const prepareForm = () => {

    if (props.item) {
        // Shipping Line
        if (props.item.shipping_company) {
            form.shipping_company.code = props.item.shipping_company.code;
            shippingCompany.value = props.item.shipping_company;
            form.shipping_company.email = props.item.shipping_company.email;
            form.shipping_company.phone = props.item.shipping_company.phone;
            form.shipping_company.description = props.item.shipping_company.description;
        }

        // Rate information
        if (props.item.rate_information) {
            form.rate_information.id = props.item.rate_information.id;
            form.rate_information.rate_start_date = props.item.rate_information.rate_start_date;
            form.rate_information.rate_end_date = props.item.rate_information.rate_end_date;
            form.rate_information.quote_contract_reference = props.item.rate_information.quote_contract_reference;
            form.rate_information.routing_party = props.item.rate_information.routing_party;
            form.rate_information.origin_country = props.item.rate_information.origin_country;
            form.rate_information.load_port_code = props.item.rate_information.load_port_code;
            form.rate_information.load_port_name = props.item.rate_information.load_port_name;
            form.rate_information.transshipment_port_code = props.item.rate_information.transshipment_port_code;
            form.rate_information.transshipment_port_name = props.item.rate_information.transshipment_port_name;
            form.rate_information.destination_port_code = props.item.rate_information.destination_port_code;
            form.rate_information.destination_country = props.item.rate_information.destination_country;
            form.rate_information.free_time_port_of_loading = props.item.rate_information.free_time_port_of_loading;
            form.rate_information.container_size = props.item.rate_information.container_size;
            form.rate_information.container_type = props.item.rate_information.container_type;
            form.rate_information.rate_types = props.item.rate_information.rate_types;
            form.rate_information.per_container_shipment = props.item.rate_information.per_container_shipment;
            form.rate_information.currency = props.item.rate_information.currency;
            form.rate_information.amount = props.item.rate_information.amount;

            form.rate_information.commodity = props.item.rate_information.commodity.name;
        }
    }
}

watch(shippingCompany, (value) => {
    if (typeof value === 'object'){
        if (value === null){
            form.shipping_company = {
                id: '',
                code: '',
                name: '',
                email: '',
                phone: '',
                description: '',
            }
        }else {
            form.shipping_company = value;
        }
    }else {
        form.shipping_company = {
            id: '',
            code: '',
            name: value,
            email: '',
            phone: '',
            description: '',
        }
    }
})

watch(rateStartDate, (value) => {
    form.rate_information.rate_end_date = value;
});


</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        width="1000px"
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
                        <div class="col-sm-6">
                            <label class="form-input-label">Shipping Line Code</label>
                            <input
                                v-model="form.shipping_company.code"
                                type="text"
                                class="form-control"
                                placeholder="Shipping Line Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['shipping_company.code']"
                            />
                        </div>
                        <!-- Shipping Line Name -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Shipping Line Name</label>
                            <v-combobox
                                class="nifty-autocomplete"
                                v-model="shippingCompany"
                                :items="models.shipping_companies"
                                item-title="name"
                                item-value="name"
                                variant="outlined"
                                hide-details
                                hide-selected
                                :clearable="true"
                            ></v-combobox>
                            <InputError
                                class="mt-2"
                                :message="form.errors['shipping_company.name']"
                            />
                        </div>
                        <!-- Email -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Email</label>
                            <input
                                v-model="form.shipping_company.email"
                                type="email"
                                class="form-control"
                                placeholder="Email"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['shipping_company.email']"
                            />
                        </div>
                        <!-- Phone -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Phone</label>
                            <input
                                v-model="form.shipping_company.phone"
                                type="text"
                                class="form-control"
                                placeholder="Phone"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['shipping_company.phone']"
                            />
                        </div>
                        <!-- Description -->
                        <div class="col-sm-12">
                            <label class="form-input-label">Description</label>
                            <textarea
                                style="min-height: 200px"
                                v-model="form.shipping_company.description"
                                type="text"
                                class="form-control"
                                placeholder="Description"
                            ></textarea>
                            <InputError
                                class="mt-2"
                                :message="form.errors['shipping_company.description']"
                            />
                        </div>

                        <hr>
                        <div class="item-header">Rate Information</div>

                        <!-- Rate Start Date -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate Start Date</label>
                            <vue-date-picker
                                v-model="form.rate_information.rate_start_date"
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
                                v-model="form.rate_information.rate_end_date"
                                week-numbers="iso"
                                teleport-center
                                :min-date="form.rate_information.rate_start_date"
                                :enable-time-picker="false"
                            ></vue-date-picker>
                        </div>

                        <!-- Quote Contract Reference -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Quote Contract Reference</label>
                            <input
                                v-model="form.rate_information.quote_contract_reference"
                                type="text"
                                class="form-control"
                                placeholder="Quote Contract Reference"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.quote_contract_reference']"
                            />
                        </div>
                        <!-- Routing Party -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Routing Party</label>
                            <input
                                v-model="form.rate_information.routing_party"
                                type="text"
                                class="form-control"
                                placeholder="Routing Party"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.routing_party']"
                            />
                        </div>
                        <!-- Origin Country -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Origin Country</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="form.rate_information.origin_country"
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
                                :message="form.errors['rate_information.origin_country']"
                            />
                        </div>
                        <!-- Load Port Code -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Load Port Code</label>
                            <input
                                v-model="form.rate_information.load_port_code"
                                type="text"
                                class="form-control"
                                placeholder="Load Port Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.load_port_code']"
                            />
                        </div>
                        <!-- Load Port Name -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Load Port Name</label>
                            <input
                                v-model="form.rate_information.load_port_name"
                                type="text"
                                class="form-control"
                                placeholder="Load Port Name"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.load_port_name']"
                            />
                        </div>
                        <!-- Transshipment Port Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Transshipment Port Code</label>
                            <input
                                v-model="form.rate_information.transshipment_port_code"
                                type="text"
                                class="form-control"
                                placeholder="Transshipment Port Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.transshipment_port_code']"
                            />
                        </div>
                        <!-- Transshipment Port Name -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Transshipment Port Name</label>
                            <input
                                v-model="form.rate_information.transshipment_port_name"
                                type="text"
                                class="form-control"
                                placeholder="Transshipment Port Name"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.transshipment_port_name']"
                            />
                        </div>
                        <!-- Destination Port Code -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Destination Port Code</label>
                            <input
                                v-model="form.rate_information.destination_port_code"
                                type="text"
                                class="form-control"
                                placeholder="Destination Port Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.destination_port_code']"
                            />
                        </div>
                        <!-- Destination Country -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Destination Country</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="form.rate_information.destination_country"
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
                                :message="form.errors['rate_information.destination_country']"
                            />
                        </div>
                        <!-- Free Time Port of Loading -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Free Time Port of Loading</label>
                            <input
                                v-model="form.rate_information.free_time_port_of_loading"
                                type="text"
                                class="form-control"
                                placeholder="Free Time Port of Loading"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.free_time_port_of_loading']"
                            />
                        </div>
                        <!-- Commodity -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Commodity</label>
                            <v-combobox
                                class="nifty-autocomplete"
                                v-model="form.rate_information.commodity"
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
                                :message="form.errors['rate_information.commodity']"
                            />
                        </div>
                        <!-- Container Size -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Container Size</label>
                            <input
                                v-model="form.rate_information.container_size"
                                type="text"
                                class="form-control"
                                placeholder="Container Size"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.container_size']"
                            />
                        </div>
                        <!-- Container Type -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Container Type</label>
                            <input
                                v-model="form.rate_information.container_type"
                                type="text"
                                class="form-control"
                                placeholder="Container Type"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.container_type']"
                            />
                        </div>
                        <!-- Rate Types -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Rate Types</label>
                            <input
                                v-model="form.rate_information.rate_types"
                                type="text"
                                class="form-control"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.rate_types']"
                            />
                        </div>
                        <!-- Per Container Shipment -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Per Container Shipment</label>
                            <input
                                v-model="form.rate_information.per_container_shipment"
                                type="text"
                                class="form-control"
                                placeholder="Per Container Shipment"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.per_container_shipment']"
                            />
                        </div>
                        <!-- Currency -->
                        <div class="col-sm-3">
                            <label class="form-input-label">Currency</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="form.rate_information.currency"
                                :items="models.currencies"
                                item-title="code"
                                item-value="code"
                                variant="outlined"
                                clearable
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.currency']"
                            />
                        </div>
                        <!-- Amount -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Amount</label>
                            <input
                                v-model="form.rate_information.amount"
                                type="number"
                                step="1"
                                class="form-control"
                                placeholder="Amount"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors['rate_information.amount']"
                            />
                        </div>
                        <hr>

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
