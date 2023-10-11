<script setup>
import InputError from "@/Components/other/InputError.vue";
import {ref, watch} from "vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: [Object, String, Number],
    items: {
        type: [Object, Array],
        required: true,
        default: [],
    },
    itemTitle: {
        type: String,
        default: 'name'
    },
    itemValue: {
        type: String,
        default: 'name'
    },
    error: {
        type: [String, undefined],
    },
    returnObject: {
        type: Boolean,
        default: false,
    },
    multiple:{
        type: Boolean,
        default: false,
    }
});

let value = ref(props.modelValue);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});
</script>

<template>
    <div>
        <label class="form-input-label">
            <slot></slot>
        </label>
        <v-autocomplete
            class="nifty-autocomplete"
            v-model="value"
            :items="items"
            :item-title="itemTitle"
            :item-value="itemValue"
            variant="outlined"
            hide-details
            hide-selected
            :return-object="returnObject"
            :multiple="multiple"
        ></v-autocomplete>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
