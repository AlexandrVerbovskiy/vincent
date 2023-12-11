<script setup>
import {inject, ref} from 'vue';
import {useForm} from "@inertiajs/vue3";

import AttachmentsComponent from "@/Pages/Tabs/Tables/Parts/AttachmentsComponent.vue";
import OperationButton from "@/Components/Buttons/OperationButton.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";

const loadFromServer = inject("loadFromServer");
const expectedTypes = inject('expectedTypes', null);
const routes = inject('routes');

const {models, getModels} = useModels();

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
    origin_country: null,
    purchasing_currency: null,
    selling_currency: null,
    attachment: [],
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
    getModels(['Country','Currency']);

    prepareForm();
}

const close = () => {
    form.errors = '';
    form.reset();
    dialog.value = false
}

const prepareForm = () => {
    if (props.item) {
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
        form.origin_country = props.item.country;

        form.selling_currency = props.item.selling_currency;
        form.purchasing_currency = props.item.purchasing_currency;
    }
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        persistent
        :width="'80%'"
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
                        <UInput
                            class="col-sm-4"
                            v-model="form.type_commodity"
                            :message="form.errors.type_commodity"
                        >
                            Type Commodity
                        </UInput>

                        <!-- Product Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.product_code"
                            :message="form.errors.product_code"
                        >
                            Product Code
                        </UInput>

                        <!-- Vendor Product Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.vendor_product_code"
                            :message="form.errors.vendor_product_code"
                        >
                            Vendor Product Code
                        </UInput>

                        <!-- Origin Country -->
                        <ULazyAutocompleteInput
                            class="col-sm-4"
                            v-model="form.origin_country"
                            api-route-name="countries.get"
                            :items="models.countries"
                            :error="form.errors.origin_country"
                        >
                            Origin Country
                        </ULazyAutocompleteInput>

                        <!-- Suppliers -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.suppliers"
                            :message="form.errors.suppliers"
                        >
                            Suppliers
                        </UInput>

                        <!-- HS Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.hs_code"
                            :message="form.errors.hs_code"
                        >
                             HS Code
                        </UInput>

                        <!-- Weight (uom) -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.weight_uom"
                            :message="form.errors.weight_uom"
                        >
                            Weight (uom)
                        </UInput>

                        <!-- Packing (uom) -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.packing_uom"
                            :message="form.errors.packing_uom"
                        >
                            Packing (uom)
                        </UInput>

                        <!-- Prices -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.prices"
                            :message="form.errors.prices"
                        >
                            Prices
                        </UInput>

                        <!-- Unit Net Weight -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.unit_net_weight"
                            :message="form.errors.unit_net_weight"
                        >
                            Unit Net Weigh
                        </UInput>

                        <!-- Unit Gross Weight -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.unit_gross_weight"
                            :message="form.errors.unit_gross_weight"
                        >
                            Unit Gross Weight
                        </UInput>

                        <!-- Purchasing Currency -->
                        <UAutocomplete
                            class="col-sm-2"
                            :items="models.currencies"
                            :item-title="'code'"
                            v-model="form.purchasing_currency"
                            :error="form.errors.purchasing_currency"
                            return-object
                        >
                            Purchasing Currency
                        </UAutocomplete>

                        <!-- Selling Currency -->
                        <UAutocomplete
                            class="col-sm-2"
                            :items="models.currencies"
                            :item-title="'code'"
                            v-model="form.selling_currency"
                            :error="form.errors.selling_currency"
                            return-object
                        >
                            Selling Currency
                        </UAutocomplete>

                        <!-- Vendor Product Description -->
                        <UInput
                            class="col-sm-12"
                            type="textarea"
                            style="min-height: 200px"
                            v-model="form.vendor_product_description"
                            :message="form.errors.vendor_product_description"
                        >
                            Vendor Product Description
                        </UInput>

                        <!-- Product Description -->
                        <UInput
                            class="col-sm-12"
                            type="textarea"
                            style="min-height: 200px"
                            v-model="form.product_description"
                            :message="form.errors.product_description"
                        >
                            Product Description
                        </UInput>

                        <AttachmentsComponent
                            v-model:form-error="form.processing"
                            v-model="form.attachment"
                            :attachments="props.item.attachments"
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
