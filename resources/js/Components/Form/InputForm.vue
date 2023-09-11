<script setup>
import InputError from "@/Components/other/InputError.vue";

const props = defineProps({
    errors: {
        type: String,
        required: true,
    },
    model: {
        type: Object,
        required: true,
    },
    type: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="col-sm-6">
        <label class="form-input-label">{{title}}</label>
        <input
            v-model="model"
            :type="type"
            class="form-control"
            :placeholder="title"
        >
        <InputError
            class="mt-2"
            :message="errors"
        />
    </div>
</template>

<style scoped>

</style>
