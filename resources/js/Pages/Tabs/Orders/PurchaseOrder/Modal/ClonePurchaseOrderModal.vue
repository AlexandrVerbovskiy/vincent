<script setup>
import {ref} from "vue";
import EditPurchaseOrder from "@/Pages/Tabs/Orders/PurchaseOrder/Modal/EditPurchaseOrder.vue";

const button = ref({
    title:'Clone',
    headerModal:'Clone Purchase Order',
    icon:'mdi mdi-plus-box-multiple'
});

</script>

<template>
    <EditPurchaseOrder
        :button="button"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
