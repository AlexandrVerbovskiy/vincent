<script setup>
import {ref, watch} from "vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue: [Object],
});

const value = ref(props.modelValue);

const rates = ref([
    {key: 'SEA', value: 'sea'},
    {key: 'Bunker', value: 'bunker'},
    {key: 'OTHC', value: 'othc'},
    {key: 'Carrier Security Fee', value: 'carrier_security_fee'},
    { key: 'EMS SCC', value: 'ems_scc' },
    { key: 'Destination Land Freight', value: 'destination_land_freight' },
    { key: 'Document Fee', value: 'document_fee' },
    { key: 'Destination THC', value: 'destination_thc' },
    { key: 'Destination Doc Fee', value: 'destination_doc_fee' },
    { key: 'Equipment Maintenance Fee', value: 'equipment_maintenance_fee' },
    { key: 'Cleaning Charge Destination', value: 'cleaning_charge_destination' },
    { key: 'Customs Doc Fee Destination', value: 'customs_doc_fee_destination' },
    { key: 'Local Supplementary Charge Dest', value: 'local_supplementary_charge_dest' },
    { key: 'Cargo Release Fee', value: 'cargo_release_fee' },
    { key: 'Sealing Charge Destination', value: 'sealing_charge_destination' },
    { key: 'Tax Import', value: 'tax_import' },
]);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});

</script>

<template>
    <v-autocomplete
        v-model="value"
        class="nifty-autocomplete"
        variant="outlined"
        hide-details
        :items="rates"
        :item-title="'key'"
        :item-value="'value'"
        multiple
        clearable
    >
        <template v-slot:selection="data">
            <div v-if="value.length < 2">
                {{ data.item.title }}
            </div>

            <div v-else-if="data.index === 0">
                {{ `${value.length} rates selected` }}
            </div>
        </template>
    </v-autocomplete>
</template>

<style scoped>

</style>
