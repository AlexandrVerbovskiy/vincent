<script setup>
import InputError from "@/Components/other/InputError.vue";
import {onMounted, ref, watch} from "vue";
import VueDatePicker from "@vuepic/vue-datepicker";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: {
        type: [Object, String],
        validator: (value) => {
            if (value) {
                return new Date(value);
            } else {
                return new Date()
            }
        },
    },
    minDate: {
        type: Object,
        default: null,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    },
    withHeader: {
        type: Boolean,
        default: false,
    }
});

let value = ref(props.modelValue);
let updatedValue = ref ([]);

const today = new Date();

const format = (value) => {
    if (value[0] && value[1]) {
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
    console.log(value)
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});

const updateValue = () =>{
    value.value = updatedValue.value;
}

const getToday = () => {
    updatedValue.value[0] = today;
    updatedValue.value[1] = today;

    updateValue();
}

const getNextSevenDays = () => {
    const nextWeek = new Date(today);
    nextWeek.setDate(today.getDate() + 7);

    updatedValue.value[0] = today;
    updatedValue.value[1] = nextWeek;

    updateValue();
}

const getPreviousSevenDays = () => {
    const previousWeek = new Date(today);
    previousWeek.setDate(today.getDate() - 7);

    updatedValue.value[0] = previousWeek;
    updatedValue.value[1] = today;

    updateValue();
}

const all = () => {
    value.value = null;
}
</script>

<template>
    <div>
        <div v-if="withHeader" class="d-flex flex-column mb-5">
            <div class="d-flex justify-content-between">
                <button @click="getPreviousSevenDays" class="btn btn-light rounded-pill"> Previous 7 days</button>
                <button @click="getToday" class="btn btn-light rounded-pill"> Today</button>
                <button @click="getNextSevenDays" class="btn btn-light rounded-pill"> Next 7 days</button>
            </div>

            <div class="d-flex justify-center mt-4">
                <button @click="all" class="btn btn-light rounded-pill w-100"> All</button>
            </div>

        </div>

        <label class="form-input-label">
            <slot/>
        </label>

        <vue-date-picker
            teleport-center
            v-model="value"
            week-numbers="iso"
            :enable-time-picker="false"
            :format="format"
            :partial-range="false"
            range
        />

        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
