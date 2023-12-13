<script setup>
import { defineProps, ref, watch } from 'vue';

const emits = defineEmits([
    'update:modelValue'
]);

const props = defineProps({
    message: String,
    modelValue: Boolean,
});

const show = ref(props.modelValue);

watch(() => props.modelValue, (newValue) => {
    show.value = newValue;

    setTimeout(() => {
        show.value = false;
    },2000);
});

watch(show, () => {
    emits('update:modelValue', show.value);
})
</script>

<template>
    <div v-if="show" class="alert alert-info form-message flesh-note" role="alert">
        <p style="margin: 0">{{ message }}</p>
    </div>
</template>

<style scoped>

</style>
