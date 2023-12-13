<script setup>
import {ref} from "vue";
import EditShipment from "@/Pages/Tabs/Shipments/Shipment/Modal/EditShipment.vue";

const button = ref({
    title:'Clone',
    headerModal:'Clone Shipment',
    icon:'mdi mdi-plus-box-multiple'
});

</script>

<template>
    <EditShipment
        :button="button"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
