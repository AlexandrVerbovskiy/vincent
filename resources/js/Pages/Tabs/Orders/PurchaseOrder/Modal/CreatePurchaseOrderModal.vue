<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";

const button = ref({
    title: 'Add New Purchase Order',
    headerModal:'Add New Purchase Order',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});
</script>

<template>
    <EditPurchaseOrder
        :button="button"
        :action="'create'"
    />
</template>

<style scoped>

</style>
