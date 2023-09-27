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
        type: Object,
        default: null,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    }
});

let value = ref(props.modelValue);

const format = (value) => {
    if (value[0] && value[1]){
        let startDay = value[0].getDate();
        let startMonth = value[0].getMonth() + 1;
        let startYear = value[0].getFullYear();

        let endDay = value[1].getDate();
        let endMonth = value[1].getMonth() + 1;
        let endYear = value[1].getFullYear();

        return `${startDay}/${startMonth}/${startYear} - ${endDay}/${endMonth}/${endYear}`;
    }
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
            :enable-time-picker="false"
            :format="format"
            :partial-range="false"
            range
        ></vue-date-picker>

        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
