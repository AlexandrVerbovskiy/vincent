<script setup>
import {ref} from "vue";
import EditSaleOrder from "@/Pages/Tabs/Orders/SaleOrder/Modal/EditSaleOrder.vue";

const button = ref({
    title: 'Add New Sale Order',
    headerModal:'Add New Sale Order',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});
</script>

<template>
    <EditSaleOrder
        :button="button"
        :action="'create'"
    />
</template>

<style scoped>

</style>
