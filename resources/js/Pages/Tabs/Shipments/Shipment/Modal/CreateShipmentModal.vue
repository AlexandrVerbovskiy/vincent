<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";
import EditShipment from "@/Pages/Tabs/Shipments/Shipment/Modal/EditShipment.vue";

const button = ref({
    title: 'Add New Shipment',
    headerModal:'Add New Shipment',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});
</script>

<template>
    <EditShipment
        :button="button"
        :action="'create'"
    />
</template>

<style scoped>

</style>
