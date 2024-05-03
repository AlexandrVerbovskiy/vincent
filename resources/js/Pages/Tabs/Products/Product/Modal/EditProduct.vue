<script setup>
import {inject, ref} from 'vue';
import {useForm} from "@inertiajs/vue3";

import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import useModels from "@/Components/composables/models.js";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import AttachmentsComponent from "@/Components/Table/Parts/AttachmentsComponent.vue";
import TypeOfCommoditySnippetInput from "@/Components/Table/Snippets/TypeOfCommodity/TypeOfCommoditySnippetInput.vue";

const loadFromServer = inject("loadFromServer");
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
    name: null,
    type_commodity_id: null,
    product_code: null,
    vendor_product_code:null,
    supplier_id: null,
    hs_code: null,
    unit_measure_id: null,
    weight_uom: null,
    packing_uom: null,
    product_description: null,
    vendor_product_description: null,
    price: null,
    unit_net_weight: null,
    unit_gross_weight: null,
    origin_country_id: null,
    purchasing_currency_id: null,
    selling_currency_id: null,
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
    getModels([
        'Country',
        'Currency',
        'UnitMeasure',
        'TypeOfCommodity',
        'Supplier',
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
        form.name = props.item.name;
        form.type_commodity_id = props.item.type_commodity_id;
        form.product_code = props.item.product_code;
        form.vendor_product_code = props.item.vendor_product_code;
        form.supplier_id = props.item.supplier_id;
        form.hs_code = props.item.hs_code;
        form.unit_measure_id = props.item.unit_measure_id;
        form.weight_uom = props.item.weight_uom;
        form.packing_uom = props.item.packing_uom;
        form.product_description = props.item.product_description;
        form.vendor_product_description = props.item.vendor_product_description;
        form.price = props.item.price;
        form.unit_net_weight = props.item.unit_net_weight;
        form.unit_gross_weight = props.item.unit_gross_weight;
        form.origin_country_id = props.item.origin_country_id;

        form.selling_currency_id = props.item.selling_currency_id;
        form.purchasing_currency_id = props.item.purchasing_currency_id;
    }
}
</script>

<template>
    <v-dialog
        v-model="dialog"
        :persistent="true"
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
                        <!-- Product Name -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.name"
                            :error="form.errors.name"
                        >
                            Product Name
                        </UInput>

                        <!-- Type Commodity -->
                        <TypeOfCommoditySnippetInput
                            class="col-sm-4"
                            label="Type Commodity"
                            v-model="form.type_commodity_id"
                            :items="models.type_of_commodities"
                            :error="form.errors.type_commodity_id"
                        />

                        <!-- Product Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.product_code"
                            :error="form.errors.product_code"
                        >
                            Product Code
                        </UInput>

                        <!-- Vendor Product Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.vendor_product_code"
                            :error="form.errors.vendor_product_code"
                        >
                            Vendor Product Code
                        </UInput>

                        <!-- Origin Country -->
                        <UAutocomplete
                            class="col-sm-4"
                            v-model="form.origin_country_id"
                            :items="models.countries"
                            :item-value="'id'"
                            :error="form.errors.origin_country_id"
                        >
                            Origin Country
                        </UAutocomplete>

                        <!-- Suppliers -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.suppliers"
                            :item-value="'id'"
                            v-model="form.supplier_id"
                            :error="form.errors.supplier_id"
                        >
                            Supplier
                        </UAutocomplete>

                        <!-- HS Code -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.hs_code"
                            :error="form.errors.hs_code"
                        >
                            HS Code
                        </UInput>

                        <!-- Unit Measure -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.unit_measures"
                            :item-value="'id'"
                            v-model="form.unit_measure_id"
                            :error="form.errors.unit_measure_id"
                        >
                            Unit Measure
                        </UAutocomplete>

                        <!-- Weight (uom) -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.weight_uom"
                            :error="form.errors.weight_uom"
                        >
                            Weight (uom)
                        </UInput>

                        <!-- Packing (uom) -->
                        <UInput
                            class="col-sm-4"
                            v-model="form.packing_uom"
                            :error="form.errors.packing_uom"
                        >
                            Packing (uom)
                        </UInput>

                        <!-- Price -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.price"
                            :error="form.errors.price"
                        >
                            Price
                        </UInput>

                        <!-- Unit Net Weight -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.unit_net_weight"
                            :error="form.errors.unit_net_weight"
                        >
                            Unit Net Weigh
                        </UInput>

                        <!-- Unit Gross Weight -->
                        <UInput
                            class="col-sm-4"
                            type="number"
                            step="0.1"
                            v-model="form.unit_gross_weight"
                            :error="form.errors.unit_gross_weight"
                        >
                            Unit Gross Weight
                        </UInput>

                        <!-- Purchasing Currency -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.currencies"
                            :item-title="'code'"
                            :item-value="'id'"
                            v-model="form.purchasing_currency_id"
                            :error="form.errors.purchasing_currency_id"
                        >
                            Purchasing Currency
                        </UAutocomplete>

                        <!-- Selling Currency -->
                        <UAutocomplete
                            class="col-sm-4"
                            :items="models.currencies"
                            :item-title="'code'"
                            :item-value="'id'"
                            v-model="form.selling_currency_id"
                            :error="form.errors.selling_currency_id"
                        >
                            Selling Currency
                        </UAutocomplete>

                        <!-- Vendor Product Description -->
                        <UInput
                            class="col-sm-12"
                            type="textarea"
                            style="min-height: 200px"
                            v-model="form.vendor_product_description"
                            :error="form.errors.vendor_product_description"
                        >
                            Vendor Product Description
                        </UInput>

                        <!-- Product Description -->
                        <UInput
                            class="col-sm-12"
                            type="textarea"
                            style="min-height: 200px"
                            v-model="form.product_description"
                            :error="form.errors.product_description"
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
