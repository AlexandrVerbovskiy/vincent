<script setup>
import {ref} from "vue";
import EditLandTransportQuote from "@/Pages/Tabs/Tables/Modal/EditLandTransportQuote.vue";

const button = ref({
    title: 'Manual Add',
    headerModal:'Add New Land Transport Quote',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});
</script>

<template>
    <EditLandTransportQuote
        :button="button"
        :action="'create'"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditLandTransportQuote>
</template>

<style scoped>

</style>
