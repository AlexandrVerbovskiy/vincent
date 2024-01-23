<script setup>
import InputError from "@/Components/other/InputError.vue";
import {ref, watch} from "vue";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";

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
        <label v-if="!label" class="form-input-label"> <slot/> </label>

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
