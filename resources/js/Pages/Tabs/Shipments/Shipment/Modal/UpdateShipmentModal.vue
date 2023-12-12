<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";
import EditShipment from "@/Pages/Tabs/Shipments/Shipment/Modal/EditShipment.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Shipment',
});
</script>

<template>
    <EditShipment
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
