<script setup>
import {ref, provide} from "vue";
import EditProformaInvoice from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/EditProformaInvoice.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Proforma Invoice',
    headerModal: 'Add New Proforma Invoice',
    class: 'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon: 'demo-psi-add fs-5'
});

provide('routes', {
    store: 'proforma.invoice.store',
});
</script>

<template>
    <EditProformaInvoice
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
