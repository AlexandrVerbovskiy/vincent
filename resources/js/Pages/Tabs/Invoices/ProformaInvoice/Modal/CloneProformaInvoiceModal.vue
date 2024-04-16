<script setup>
import {ref} from "vue";
import EditProformaInvoice from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/EditProformaInvoice.vue";

const button = ref({
    title:'Clone',
    headerModal:'Clone Proforma Invoice',
    icon:'mdi mdi-plus-box-multiple'
});

</script>

<template>
    <EditProformaInvoice
        :button="button"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
