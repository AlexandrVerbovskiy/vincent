<script setup>
import {provide, ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";
import EditShipment from "@/Pages/Tabs/Shipments/Shipment/Modal/EditShipment.vue";

const props = defineProps({
    createFrom: {
        type: [String, null],
        default: null,
    },
    button: {
        type: Object,
    },
})

const manualButton = ref({
    title: 'Add New Shipment',
    headerModal:'Add New Shipment',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});

provide('routes', {
    store: 'shipment.store',
});
</script>

<template>
    <EditShipment
        :create-from="createFrom"
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
