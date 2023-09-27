<script setup>
import InputError from "@/Components/other/InputError.vue";
import {ref, watch} from "vue";
import VueDatePicker from "@vuepic/vue-datepicker";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: {
        type: [Object, String],
        validator: (value) => {
            if (value){
                return new Date(value);
            }else {
                return new Date()
            }
        }
    },
    minDate: {
        type: [Object, String],
        default: null,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    }
});

let value = ref(props.modelValue);

const format = (value) => {
    const day = value.getDate();
    const month = value.getMonth() + 1;
    const year = value.getFullYear();

    return `${day}/${month}/${year}`;
}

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
            <slot/>
        </label>

        <vue-date-picker
            v-model="value"
            week-numbers="iso"
            teleport-center
            :min-date="props.minDate"
            :enable-time-picker="false"
            auto-apply
            :format="format"
        ></vue-date-picker>

        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
