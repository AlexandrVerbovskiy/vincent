<script setup>
import {ref} from "vue";
import UAddableInput from "@/Components/UComponent/Form/UAddableInput.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import useModelValue from "@/Components/composables/modelValue.js";
import TypeOfCommoditySnippetInput from "@/Components/Table/Snippets/TypeOfCommodity/TypeOfCommoditySnippetInput.vue";

const emits = defineEmits(['update:modelValue']);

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
    product_id: null,
    type_of_commodity_id: null,
    quantity: null,
    unit_price: null,
})
</script>

<template>
    <UAddableInput
        model-title="Commodity"
        v-model="modelValue"
        :form="form"
        :errors="errors"
        error-key="sale_order_products"
    >
        <template #default="{ index, form }">
            <!-- Product -->
            <UAutocomplete
                class="col-sm-3"
                :items="models.products"
                :item-value="'id'"
                v-model="form[index].product_id"
                :error="errors[`sale_order_products.${index}.product_id`]"
            >
                Product
            </UAutocomplete>

            <!-- Type Of Commodity -->
            <TypeOfCommoditySnippetInput
                class="col-sm-3"
                label="Type Of Commodity"
                v-model="form[index].type_of_commodity_id"
                :items="models.type_of_commodities"
                :error="errors[`sale_order_products.${index}.type_of_commodity_id`]"
                return-id
            />

            <!-- Quantity -->
            <UInput
                class="col-sm-3"
                type="number"
                v-model="form[index].quantity"
                :error="errors[`sale_order_products.${index}.quantity`]"
            >
                Quantity
            </UInput>

            <!-- Unit Price -->
            <UInput
                class="col-sm-3"
                type="number"
                v-model="form[index].unit_price"
                :error="errors[`sale_order_products.${index}.unit_price`]"
            >
                Unit Price
            </UInput>
        </template>
    </UAddableInput>
</template>

<style scoped>

</style>

