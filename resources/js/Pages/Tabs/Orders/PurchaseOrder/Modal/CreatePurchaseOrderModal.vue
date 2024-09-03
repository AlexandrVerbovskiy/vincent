<script setup>
import {provide, ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";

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
    title: 'Add New Purchase Order',
    headerModal:'Add New Purchase Order',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});

provide('routes', {
    store: 'purchase.order.store',
});
</script>

<template>
    <EditPurchaseOrder
        :create-from="createFrom"
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
