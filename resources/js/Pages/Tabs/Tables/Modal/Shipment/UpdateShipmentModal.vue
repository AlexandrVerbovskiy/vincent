<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Tables/Modal/EditPurchaseOrder.vue";
import EditShipment from "@/Pages/Tabs/Tables/Modal/EditShipment.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    headerModal:'Update Shipment',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline hover-item',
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
