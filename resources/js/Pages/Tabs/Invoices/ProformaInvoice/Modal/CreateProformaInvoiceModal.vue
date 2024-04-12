<script setup>
import {ref} from "vue";
import EditProformaInvoice from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/EditProformaInvoice.vue";

const button = ref({
    title: 'Add New Proforma Invoice',
    headerModal:'Add New Proforma Invoice',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});
</script>

<template>
    <EditProformaInvoice
        :button="button"
        :action="'create'"
    />
</template>

<style scoped>

</style>
