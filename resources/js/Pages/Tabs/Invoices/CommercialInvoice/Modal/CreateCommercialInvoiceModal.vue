<script setup>
import {provide, ref} from "vue";
import EditCommercialInvoice from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/EditCommercialInvoice.vue";

const props = defineProps({
    button: {
        type: Object,
    },
    createFrom: {
        type: [String, null],
        default: null,
    }
})

const manualButton = ref({
    title: 'Add New Commercial Invoice',
    headerModal:'Add New Commercial Invoice',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'commercial.invoice.store',
})
</script>

<template>
    <EditCommercialInvoice
        :create-from="createFrom"
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
