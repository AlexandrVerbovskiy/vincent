<script setup>
import {ref} from "vue";
import UAddableInput from "@/Components/UComponent/Form/UAddableInput.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import useModelValue from "@/Components/composables/modelValue.js";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";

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
    date: null,
    quantity: null,
})
</script>

<template>
    <UAddableInput
        model-title="Estimated Time of Arrival"
        v-model="modelValue"
        :form="form"
        :errors="errors"
        error-key="ETA"
    >
        <template #default="{ index, form }">
            <!-- Quantity -->
            <UInput
                class="col-sm-4"
                type="number"
                step="0.01"
                v-model="form[index].quantity"
                v-model:error="errors[`ETA.${index}.quantity`]"
            >
                Quantity
            </UInput>

            <!-- Date -->
            <UDatePicker
                v-model="form[index].date"
                class="col-sm-4"
                v-model:error="errors[`ETA.${index}.date`]"
            >
                Date
            </UDatePicker>
        </template>
    </UAddableInput>
</template>

<style scoped>

</style>

