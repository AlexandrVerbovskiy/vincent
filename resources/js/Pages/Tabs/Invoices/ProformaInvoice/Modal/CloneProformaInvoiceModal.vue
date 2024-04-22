<script setup>
import {provide} from "vue";
import EditProformaInvoice from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/EditProformaInvoice.vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";

const { cloneButton } = useCloneButton('Proforma Invoice')

provide('routes', {
    store: 'proforma.invoice.store',
});
</script>

<template>
    <EditProformaInvoice
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
