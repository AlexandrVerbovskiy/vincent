<script setup>
import {ref, watch} from "vue";

const props = defineProps({
    loading: {
        type: Boolean,
        required: true,
    },
    models:[Object,undefined],
})

const activeLoading = ref(props.loading);

watch(() => props.models, (newValue) => {
    if (Object.keys(newValue).length) {
        activeLoading.value = false;
    }
})
</script>

<template>
    <v-card-text v-if="activeLoading" class="d-flex justify-center align-center edit-modal-body">
        <v-progress-circular
            style="color: #25476a !important;font-size: 16px !important;"
            indeterminate
            :size="128"
            :width="7"
        >
            <template v-slot:default> loading.... </template>
        </v-progress-circular>
    </v-card-text>

    <v-card-text v-else class="edit-modal-body">
        <div class="d-inline-flex row g-3 mb-4 w-100">
            <slot/>
        </div>
    </v-card-text>
</template>

<style scoped>

</style>
