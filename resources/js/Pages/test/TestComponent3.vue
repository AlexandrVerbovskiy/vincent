<script setup>
import UInput from "@/Components/Form/UInput.vue";
import {ref, watch} from "vue";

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
    <UInput v-model="value"><slot></slot></UInput>
    <div>{{props.modelValue}}</div>

</template>

<style scoped>

</style>
