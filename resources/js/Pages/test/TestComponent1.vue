<script setup>
import {ref, watch} from "vue";
import TestComponent2 from "@/Pages/test/TestComponent2.vue";
import {useForm} from "@inertiajs/vue3";

const value = ref('')

const form = useForm({
    test:'',
})

watch(value, (newValue) => {
    form.test = newValue;
})
</script>

<template>
    <div>
        <TestComponent2 v-model="value">1</TestComponent2>
        <TestComponent2 v-model="form.test">2</TestComponent2>
        <TestComponent2 v-model="form.test">3</TestComponent2>
    </div>
</template>

<style scoped>

</style>
