<script setup>
import {onMounted, ref, watch} from "vue";
import InputError from "@/Components/other/InputError.vue";
import UCombobox from "@/Components/UComponent/Form/UCombobox.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: {
        type: [Object, null],
    },
    defaultCurrency: {
        type: [Object,null],
    },
    currencies: {
        type: [Object, undefined],
        default: [],
    },
    chargeUnits: {
        type: [Object, undefined],
        default: {},
    },
    error: {
        type: [String, undefined],
        default: undefined,
    }
})

const value = ref(props.modelValue);
const chargeUnit = ref('PER CONTAINER');

const defaultCurrency = ref(props.defaultCurrency);
const currency = ref({
    code: 'USD',
    rate: 1
});

const recalculateInput = () => {
    if (value.value && currency.value) {
        let usdTotal = value.value / currency.value.rate;

        let total = usdTotal * defaultCurrency.value.rate;

        let parsedTotal = {
            value: parseFloat(total.toFixed(2)),
            currency: currency.value,
            charge_unit: chargeUnit.value,
        };

        emits('update:modelValue', parsedTotal);
    } else {
        emits('update:modelValue', null);
    }
}

watch(() => props.defaultCurrency, () => {
    defaultCurrency.value = props.defaultCurrency;
    currency.value = props.defaultCurrency;
},{immediate:true});

watch([value, defaultCurrency, currency, chargeUnit], () => {
    recalculateInput();
});

onMounted(() => {
    if (props.modelValue){
        value.value = props.modelValue.value;

        if (props.modelValue.charge_unit){
            chargeUnit.value = props.modelValue.charge_unit.name;
        }
    }
    //
    if (defaultCurrency.value) {
        currency.value = defaultCurrency.value;
    }
})
</script>

<template>
    <div>
        <label class="form-input-label">
            <slot/>
        </label>
        <div class="input-group" style="width: 100%">
            <input
                style="width: 30%"
                v-model="value"
                type="number"
                class="form-control"
            >
            <v-autocomplete
                style="width: 10%"
                class="nifty-autocomplete recalculate-center"
                v-model="currency"
                :items="currencies"
                :item-title="'code'"
                variant="outlined"
                hide-details
                return-object
            />

            <!-- Charge Unit -->
            <v-combobox
                style="width: 30%"
                class="nifty-autocomplete recalculate-autocomplete"
                v-if="chargeUnits.length"
                v-model="chargeUnit"
                :items="chargeUnits"
                :item-title="'name'"
                :return-object="false"
                clearable
                hide-details
                variant="outlined"
            />
        </div>
        <InputError
            class="mt-2"
            :message="error"
        />
    </div>
</template>

<style scoped>

</style>
