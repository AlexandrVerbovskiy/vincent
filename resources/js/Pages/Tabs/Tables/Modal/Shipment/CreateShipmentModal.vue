<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Tables/Modal/EditPurchaseOrder.vue";
import EditShipment from "@/Pages/Tabs/Tables/Modal/EditShipment.vue";

const button = ref({
    title: 'Add New Shipment',
    headerModal:'Add New Shipment',
    classes:'btn btn-primary hstack gap-2 align-self-center header-buttons '
});

const action = {
    method:'post',
    route:'shipment.store',
}
</script>

<template>
    <EditShipment
        :button="button"
        :action="action"
    >
        <template #button-icon>
            <i class="demo-psi-add fs-5"></i>
        </template>
    </EditShipment>
</template>

<style scoped>

</style>
