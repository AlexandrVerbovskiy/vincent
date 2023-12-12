<script setup>
import {ref} from "vue";
import EditLandTransportQuote from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/Modal/EditLandTransportQuote.vue";

const button = ref({
    title: 'Manual Add',
    headerModal:'Add New Land Transport Quote',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});
</script>

<template>
    <EditLandTransportQuote
        :button="button"
        :action="'create'"
    >
    </EditLandTransportQuote>
</template>

<style scoped>

</style>
