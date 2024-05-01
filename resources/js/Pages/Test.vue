<script setup>
import {ref, watch} from "vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UAddableInput from "@/Components/UComponent/Form/UAddableInput.vue";

const form = ref({
    title: 'test title',
    name: null,
    surname: 'test surname',
})

const model = ref();

watch(model, () => {
    console.log(model.value)
},{deep:true})
</script>

<template>
    <UAddableInput
        v-model="model"
        :form="form"
    >
        <template #default="{ item, form }">
            <UInput class="col-sm-4" v-model="form[item].title">Title {{item}}</UInput>
            <UInput class="col-sm-4" v-model="form[item].name">Name {{ item }}</UInput>
            <UInput class="col-sm-4" v-model="form[item].surname">Surname {{ item }}</UInput>
        </template>
    </UAddableInput>
</template>

<style scoped>

</style>
