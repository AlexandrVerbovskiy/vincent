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
        <label class="form-input-label"> <slot/> </label>
        <input
            v-if="type !== 'textarea'"
            v-model="value"
            :type="type"
            :step="step"
            class="form-control"
            :placeholder="placeholder"
            :aria-label="placeholder"
        >
        <textarea
            v-else
            class="form-control"
            style="min-height: 80%"
            v-model="value"
        >
        </textarea>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
