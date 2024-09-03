<script setup>
import {provide} from "vue";
import EditCommercialInvoice from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/EditCommercialInvoice.vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";

const { cloneButton } = useCloneButton('Commercial Invoice')

provide('routes', {
    store: 'commercial.invoice.store',
});
</script>

<template>
    <EditCommercialInvoice
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
