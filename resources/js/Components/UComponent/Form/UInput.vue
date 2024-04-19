<script setup>
import {ref, watch} from "vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: [String,Number],
    placeholder: {
        type: String,
    },
    type: {
        type: [String],
        default: 'text',
    },
    step:{
        type: String,
        default: null,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    },
    hideDetails:{
        type: Boolean,
        default: false,
    },
    label:{
        type:String,
        default: '',
    },
    withoutLabel:{
        type: Boolean,
        default: false,
    },
    readonly:{
        type: Boolean,
        default: false,
    }
});

const value = ref(props.modelValue);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});
</script>

<template>
    <div>
        <label v-if="!label && !withoutLabel" class="form-input-label"> <slot/> </label>

        <v-text-field
            v-if="type !== 'textarea'"
            v-model="value"
            :label="label"
            :type="type"
            :step="step"
            :min="0"
            :hide-details="hideDetails"
            clearable
            variant="outlined"
            class="nifty-input"
            :error-messages="error"
            :disabled="readonly"
        />

        <textarea
            v-else
            class="form-control"
            style="min-height: 80%"
            v-model="value"
        >
        </textarea>
    </div>
</template>

<style scoped>

</style>
