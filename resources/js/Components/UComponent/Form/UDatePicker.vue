<script setup>
import InputError from "@/Components/other/InputError.vue";
import {onMounted, ref, watch} from "vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import useErrors from "@/Components/composables/errors.js";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: {
        type: [Object, String],
    },
    minDate: {
        type: [Object, String],
        default: null,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    },
    defaultDate: {
        type: [Object, Boolean],
        default: false,
    }
});

let value = ref(props.modelValue);

const errorMessage = useErrors(props,value)

const format = (date) => {
    const day = date.getDate();
    const month = date.getMonth() + 1;
    const year = date.getFullYear();

    return `${day}/${month}/${year}`;
}

const textInputOptions = {
    format: 'dd/MM/yyyy'
};

watch(value, (newValue) => {
    emits('update:modelValue', value.value);
},{immediate:true})

watch(() => props.modelValue, (newValue) => {
    if (typeof newValue == 'string') {
        value.value = new Date(newValue);
    } else {
        value.value = newValue;
    }
});

onMounted(() => {
    if (props.defaultDate) {
        value.value = props.defaultDate;
    }
});

// reference to date picker component
const dp = ref();

const selectDate = () => {
    dp.value.selectDate();
    dp.value.closeMenu();
};

const close = () => {
    dp.value.closeMenu();
};

const today = () => {
    dp.value.updateInternalModelValue(new Date());
};
</script>

<template>
    <div>
        <label class="form-input-label">
            <slot/>
        </label>

        <vue-date-picker
            v-model="value"
            :class="{ 'error-border': errorMessage }"
            week-numbers="iso"
            :min-date="props.minDate"
            :enable-time-picker="false"
            :format="format"
            :text-input="textInputOptions"
            ref="dp"
        >
            <!-- Custom buttons slot -->
            <template v-slot:action-buttons>
                <div
                    @click="today"
                    class="btn btn-success dp__action_custom_button mr-auto"
                >
                    Today
                </div>

                <div
                    @click="close"
                    class="btn btn-danger dp__action_custom_button mr-1"
                >
                    Close
                </div>

                <div
                    @click="selectDate"
                    class="btn btn-info dp__action_custom_button"
                >
                    Save
                </div>
            </template>
        </vue-date-picker>

        <InputError
            class="mt-2 error"
            :message="errorMessage"
        />
    </div>
</template>

<style scoped>

</style>
