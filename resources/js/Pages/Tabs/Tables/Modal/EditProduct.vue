<script setup>
import {inject, onMounted, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/other/InputError.vue";
import {Link, useForm, usePage} from "@inertiajs/vue3";

import useCities from "@/Components/composables/cities.js";
import useCountries from "@/Components/composables/countries.js";
import useTypes from "@/Components/composables/types.js";
import InternalNotesComponent from "@/Pages/Tabs/Tables/Parts/InternalNotesComponent.vue";
import forms from "@tailwindcss/forms";
import AttachmentsComponent from "@/Pages/Tabs/Tables/Parts/AttachmentsComponent.vue";
import useCurrencies from "@/Components/composables/currencies.js";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);

const {countries, getCountries} = useCountries();
const {currencies, getCurrencies} = useCurrencies();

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

const selectedCountryID = ref('');
const selectedSellingCurrency = ref('');
const selectedPurchasingCurrency = ref('');

const form = useForm({
    type_commodity: '',
    product_code: '',
    vendor_product_code: '',
    suppliers: '',
    hs_code: '',
    weight_uom: '',
    packing_uom: '',
    product_description: '',
    vendor_product_description: '',
    prices: '',
    unit_net_weight: '',
    unit_gross_weight: '',
    origin_country_id: '',
    purchasing_currency_id: '',
    selling_currency_id: '',
    attachment: [],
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
            selectedCountryID.value = '';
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
    getCountries();
    getCurrencies();

    prepareForm();
}

const close = () => {
    if (props.action.method === 'post') {
        selectedCountryID.value = '';
        selectedSellingCurrency.value = '';
        selectedPurchasingCurrency.value = '';
    }
    form.errors = '';
    form.reset();
    dialog.value = false
}

const prepareForm = () => {
    if (props.item){
        form.type_commodity = props.item.type_commodity;
        form.product_code = props.item.product_code;
        form.vendor_product_code = props.item.vendor_product_code;
        form.suppliers = props.item.suppliers;
        form.hs_code = props.item.hs_code;
        form.weight_uom = props.item.weight_uom;
        form.packing_uom = props.item.packing_uom;
        form.product_description = props.item.product_description;
        form.vendor_product_description = props.item.vendor_product_description;
        form.prices = props.item.prices;
        form.unit_net_weight = props.item.unit_net_weight;
        form.unit_gross_weight = props.item.unit_gross_weight;
        form.origin_country_id = props.item.origin_country_id;
        form.purchasing_currency_id = props.item.purchasing_currency_id;
        form.selling_currency_id = props.item.selling_currency_id;


        if (props.item.country){
            selectedCountryID.value = props.item.country.name;
        }

        if (props.item.selling_currency){
            selectedSellingCurrency.value = props.item.selling_currency.id;
        }

        if (props.item.purchasing_currency){
            selectedPurchasingCurrency.value = props.item.purchasing_currency.id;
        }
    }
}

const updateAttachment = (attachment) => {
    form.attachment = attachment;
}

watch(selectedCountryID, (newValue) => {
    if (typeof newValue === "number") {
        form.origin_country_id = newValue;
    }else {
        form.origin_country_i = null;
    }
})

watch(selectedPurchasingCurrency, (newValue) => {
    if (typeof newValue === "number") {
        form.purchasing_currency_id = newValue;
    }else {
        form.purchasing_currency_id = null;
    }
})

watch(selectedSellingCurrency, (newValue) => {
    if (typeof newValue === "number") {
        form.selling_currency_id = newValue;
    }else {
        form.selling_currency_id = null;
    }
})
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
            <v-card
                min-height="500px"

            >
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
                        <!-- Type Commodity -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Type Commodity</label>
                            <input
                                v-model="form.type_commodity"
                                type="text" class="form-control"
                                placeholder="Type Commodity"
                                aria-label="Type Commodity"
                                autofocus=""
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.type_commodity"
                            />
                        </div>
                        <!-- Product Code -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Product Code</label>
                            <input
                                v-model="form.product_code"
                                type="text"
                                class="form-control"
                                placeholder="Product Code"
                                aria-label="Product Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.product_code"
                            />
                        </div>
                        <!-- Vendor Product Code -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Vendor Product Code</label>
                            <input
                                v-model="form.vendor_product_code"
                                type="text" class="form-control"
                                placeholder="Vendor Product Code"
                                aria-label="Vendor Product Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.vendor_product_code"
                            />
                        </div>

                        <!-- Origin Country -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Origin Country</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedCountryID"
                                :items="countries"
                                item-title="name"
                                item-value="id"
                                variant="outlined"
                                clearable
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError
                                class="mt-2"
                                :message="form.errors.origin_country_id"
                            />
                        </div>
                        <!-- Suppliers -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Suppliers</label>
                            <input
                                v-model="form.suppliers"
                                type="text" class="form-control"
                                placeholder="Suppliers"
                                aria-label="Suppliers"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.suppliers"
                            />
                        </div>
                        <!-- HS Code -->
                        <div class="col-sm-4">
                            <label class="form-input-label">HS Code</label>
                            <input
                                v-model="form.hs_code"
                                type="text" class="form-control"
                                placeholder="HS Code"
                                aria-label="HS Code"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.hs_code"
                            />
                        </div>

                        <!-- Weight (uom) -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Weight (uom)</label>
                            <input
                                v-model="form.weight_uom"
                                type="text" class="form-control"
                                placeholder="Weight (uom)"
                                aria-label="Weight (uom)"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.weight_uom"
                            />
                        </div>
                        <!-- Packing (uom) -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Packing (uom)</label>
                            <input
                                v-model="form.packing_uom"
                                type="text" class="form-control"
                                placeholder="Packing (uom)"
                                aria-label="Packing (uom)"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.packing_uom"
                            />
                        </div>
                        <!-- Prices -->
                        <div class="col-sm-4">
                            <label class="form-input-label">Prices</label>
                            <input
                                v-model="form.prices"
                                type="number" class="form-control"
                                placeholder="Prices"
                                aria-label="Prices"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.prices"
                            />
                        </div>

                        <!-- Unit Net Weight -->
                        <div class="col-sm-3">
                            <label class="form-input-label">Unit Net Weight</label>
                            <input
                                v-model="form.unit_net_weight"
                                type="number" step="0.1" class="form-control"
                                placeholder="Unit Net Weight"
                                aria-label="Unit Net Weight"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.unit_net_weight"
                            />
                        </div>
                        <!-- Unit Gross Weight -->
                        <div class="col-sm-3">
                            <label class="form-input-label">Unit Gross Weight</label>
                            <input
                                v-model="form.unit_gross_weight"
                                type="number" step="0.1" class="form-control"
                                placeholder="Unit Gross Weight"
                                aria-label="Unit Gross Weight"
                            >
                            <InputError
                                class="mt-2"
                                :message="form.errors.unit_gross_weight"
                            />
                        </div>
                        <!-- Purchasing Currency -->
                        <div class="col-sm-3">
                            <label class="form-input-label">Purchasing Currency</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedPurchasingCurrency"
                                :items="currencies"
                                item-title="code"
                                item-value="id"
                                variant="outlined"
                                clearable
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError
                                class="mt-2"
                                :message="form.errors.purchasing_currency_id"
                            />
                        </div>
                        <!-- Selling Currency -->
                        <div class="col-sm-3">
                            <label class="form-input-label">Selling Currency</label>
                            <v-autocomplete
                                class="nifty-autocomplete"
                                v-model="selectedSellingCurrency"
                                :items="currencies"
                                item-title="code"
                                item-value="id"
                                variant="outlined"
                                clearable
                                hide-details
                                hide-selected
                            ></v-autocomplete>
                            <InputError
                                class="mt-2"
                                :message="form.errors.selling_currency_id"
                            />
                        </div>

                        <!-- Vendor Product Description -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Vendor Product Description</label>
                            <textarea
                                v-model="form.vendor_product_description"
                                type="text"
                                class="form-control min-h-180 h-180"
                                placeholder="Vendor Product Description"
                                aria-label="Vendor Product Description"
                                style="min-height: 180px"
                            ></textarea>
                            <InputError
                                class="mt-2"
                                :message="form.errors.vendor_product_description"
                            />
                        </div>
                        <!-- Product Description -->
                        <div class="col-sm-6">
                            <label class="form-input-label">Product Description</label>
                            <textarea
                                v-model="form.product_description"
                                type="text"
                                class="form-control min-h-180 h-180"
                                placeholder="Product Description"
                                aria-label="Product Description"
                                style="min-height: 180px"
                            ></textarea>
                            <InputError
                                class="mt-2"
                                :message="form.errors.product_description"
                            />
                        </div>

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
