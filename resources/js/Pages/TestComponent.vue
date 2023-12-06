<script setup>
import VInfinityAutocomplete from "@/Components/VComponent/Lists/VInfinityAutocomplete.vue";
import MainLayout from "@/Layouts/MainLayout.vue";
import {onMounted, ref, watch} from "vue";
import useModels from "@/Components/composables/models.js";

const {models, getModels} = useModels();

const model = ref([]);

watch(model, (value) => {
    console.log(value)
})

onMounted(() => {
    getModels(['Country']);
})

</script>

<template>
    <MainLayout>
        <VInfinityAutocomplete
            v-model="model"
            :api-route-name="'countries.get'"
            :items="models.countries"
            :label="'test'"
            multiple
        />
    </MainLayout>
</template>

<style scoped>

</style>
