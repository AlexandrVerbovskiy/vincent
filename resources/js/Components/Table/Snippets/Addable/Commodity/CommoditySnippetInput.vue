<script setup>
import {ref} from "vue";
import UAddableInput from "@/Components/UComponent/Form/UAddableInput.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import useModelValue from "@/Components/composables/modelValue.js";
import TypeOfCommoditySnippetInput from "@/Components/Table/Snippets/TypeOfCommodity/TypeOfCommoditySnippetInput.vue";

const props = defineProps({
    modelValue: {
        type: [Object, null],
    },
    models: {
        type: [Object],
        required: true,
    },
    errors: [Object, String, null],
})
const modelValue = useModelValue(props);

const form = ref({
    id: null,
    product_id: null,
    type_of_commodity_id: null,
    quantity: null,
    unit_price: null,
})

const autoSelectProduct = (productID, form, index) => {
    if (productID) {
        let product = props.models.products.find(item => item.id === productID);

        form[index].type_of_commodity_id = product.type_commodity_id;
        form[index].unit_price = product.price;
        form[index].quantity = null;
    } else {
        form[index].type_of_commodity_id = null;
        form[index].unit_price = null;
        form[index].quantity = null;
    }
}
</script>

<template>
    <UAddableInput
        model-title="Commodity"
        v-model="modelValue"
        :form="form"
        :errors="errors"
        error-key="products"
    >
        <template #default="{ index, form }">
            <!-- Product -->
            <UAutocomplete
                class="col-sm-3"
                :items="models.products"
                :item-value="'id'"
                v-model="form[index].product_id"
                @update:model-value="(productID) => autoSelectProduct(productID,form,index)"
                v-model:error="errors[`products.${index}.product_id`]"
            >
                Product
            </UAutocomplete>

            <!-- Type Of Commodity -->
            <TypeOfCommoditySnippetInput
                class="col-sm-3"
                label="Type Of Commodity"
                v-model="form[index].type_of_commodity_id"
                :items="models.type_of_commodities"
                v-model:error="errors[`products.${index}.type_of_commodity_id`]"
            />

            <!-- Unit Price -->
            <UInput
                class="col-sm-3"
                type="number"
                step="0.001"
                v-model="form[index].unit_price"
                v-model:error="errors[`products.${index}.unit_price`]"
            >
                Unit Price
            </UInput>

            <!-- Quantity -->
            <UInput
                class="col-sm-3"
                type="number"
                step="0.001"
                v-model="form[index].quantity"
                v-model:error="errors[`products.${index}.quantity`]"
            >
                Quantity
            </UInput>
        </template>
    </UAddableInput>
</template>

<style scoped>

</style>

