<script setup>
import {ref, watch} from "vue";
import InputError from "@/Components/other/InputError.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    defaultCurrency: {
        type: [Object, undefined],
        default: {
            code: 'USD',
            rate: 1
        },
    },
    items: {
        type: [Object, Array],
        required: true,
    },
    error: {
        type: [String, undefined],
        default: undefined,
    }
})

const value = ref(props.modelValue);
const defaultCurrency = ref(props.defaultCurrency);
const currency = ref({
    code: 'USD',
    rate: 1
});

const recalculateInput = () => {
    let usdTotal = value.value * currency.value.rate;
    let defaultCurrencyTotal = defaultCurrency.value.rate * usdTotal;

    console.log(value.value)
    console.log(currency.value.rate)
    console.log(defaultCurrency.value.rate)

    console.log(usdTotal);
    console.log(defaultCurrencyTotal);

    // emits('update:modelValue', value.value);
}

watch(value, () => {
    recalculateInput();
})

watch(() => props.defaultCurrency, () => {
    defaultCurrency.value = props.defaultCurrency;
    currency.value = props.defaultCurrency;
});

watch(defaultCurrency, (newValue) => {
    console.log(newValue);
});

watch(currency, (newValue) => {
    console.log(newValue);
});

</script>

<template>
    <div>
        <label class="form-input-label">
            <slot/>
        </label>
        <div class="input-group">
            <input
                v-model="value"
                type="number"
                class="form-control"
            >
            <v-autocomplete
                style="max-width: 100px;"
                class="nifty-autocomplete recalculate-autocomplete"
                v-model="currency"
                :items="items"
                :item-title="'code'"
                variant="outlined"
                hide-details
                return-object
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
