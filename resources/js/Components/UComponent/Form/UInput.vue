<script setup>
import useModelValue from "@/Components/composables/modelValue.js";
import useErrors from "@/Components/composables/errors.js";
import {watch} from "vue";

const props = defineProps({
    modelValue: [String, Number],
    placeholder: {
        type: String,
    },
    type: {
        type: [String],
        default: 'text',
    },
    step: {
        type: String,
        default: null,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    },
    hideDetails: {
        type: Boolean,
        default: false,
    },
    label: {
        type: String,
        default: '',
    },
    withoutLabel: {
        type: Boolean,
        default: false,
    },
    readonly: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    rules: {
        type: [Array, undefined],
        default: [],
    }
});

const value = useModelValue(props)

const errorMessage = useErrors(props, value)

const emits = defineEmits([
    'update:error',
    'update:modelValue',
])

watch(errorMessage, () => {
    emits('update:error', errorMessage);
})
</script>

<template>
    <div>
        <label v-if="!label && !withoutLabel" class="form-input-label">
            <slot/>
        </label>

        <v-text-field
            v-if="type !== 'textarea'"
            v-model="value"
            :label="label"
            :type="type"
            :step="step"
            :min="0"
            :hide-details="hideDetails"
            :clearable="!readonly"
            variant="outlined"
            class="nifty-input"
            :disabled="disabled"
            :readonly="readonly"
            :counter="!readonly && !disabled"
            :rules="rules"
            :error-messages="errorMessage"
        />

        <v-textarea
            v-else
            clearable
            variant="outlined"
            v-model="value"
            :error-messages="error"
            counter
        />
    </div>
</template>

<style scoped>

</style>
