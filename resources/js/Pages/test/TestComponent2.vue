<script setup>
import {ref, watch} from "vue";
import TestComponent3 from "@/Pages/test/TestComponent3.vue";

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    modelValue:[Object,String],
})

const value = ref(props.modelValue);

watch(value, () => {
    emits('update:modelValue', value.value);
})

watch(() => props.modelValue, (newValue) => {
    value.value = newValue;
});
</script>

<template>
    <TestComponent3 v-model="value"><slot></slot></TestComponent3>
</template>

<style scoped>

</style>
