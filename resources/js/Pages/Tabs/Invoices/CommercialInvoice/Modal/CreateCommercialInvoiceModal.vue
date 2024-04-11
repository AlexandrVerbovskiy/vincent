<script setup>
import {ref} from "vue";
import EditCommercialInvoice from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/EditCommercialInvoice.vue";

const button = ref({
    title: 'Add New Commercial Invoice',
    headerModal:'Add New Commercial Invoice',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});
</script>

<template>
    <EditCommercialInvoice
        :button="button"
        :action="'create'"
    />
</template>

<style scoped>

</style>
