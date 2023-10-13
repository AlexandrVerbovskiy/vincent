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

const action = {
    method:'put',
    route:'shipment.update',
}
</script>

<template>
    <EditShipment
        :item="item"
        :button="button"
        :action="action"
    />
</template>

<style scoped>

</style>
