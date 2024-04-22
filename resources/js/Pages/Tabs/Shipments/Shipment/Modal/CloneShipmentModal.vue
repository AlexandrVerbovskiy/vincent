<script setup>
import EditShipment from "@/Pages/Tabs/Shipments/Shipment/Modal/EditShipment.vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";

const { cloneButton } = useCloneButton('Shipment')

</script>

<template>
    <EditShipment
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
