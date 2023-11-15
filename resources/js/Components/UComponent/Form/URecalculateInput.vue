<script setup>
import {onMounted, ref, watch} from "vue";
import InputError from "@/Components/other/InputError.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: {
        type: Number,
    },
    defaultCurrency: {
        type: [Object, undefined],
        default: {
            code: 'USD',
            rate: 1
        },
    },
    items: {
        type: [Object, undefined],
        default: [],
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
    if (value.value && currency.value) {
        console.log(typeof currency.value.rate)
        console.log(typeof defaultCurrency.value.rate)
        console.log(typeof value.value)


        console.log(currency.value.rate)
        console.log(defaultCurrency.value.rate)
        console.log(value.value)

        let usdTotal = value.value / currency.value.rate;

        let total = usdTotal * defaultCurrency.value.rate;

        let parsedTotal = parseFloat(total.toFixed(2));

        emits('update:modelValue', parsedTotal);
    } else {
        emits('update:modelValue', null);
    }
}

watch(() => props.defaultCurrency, () => {
    defaultCurrency.value = props.defaultCurrency;
    currency.value = props.defaultCurrency;
});

watch([value, defaultCurrency, currency], () => {
    recalculateInput();
});

onMounted(() => {
    if (defaultCurrency.value){
        currency.value = defaultCurrency.value;
    }
})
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
