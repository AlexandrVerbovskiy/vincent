<script setup>
import {provide, ref} from "vue";
import EditProformaInvoice from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/EditProformaInvoice.vue";

const props = defineProps({
    title: {
        type: String,
        default: 'Clone',
    },
    headerModal: {
        type: String,
        default: 'Clone Proforma Invoice',
    },
    icon: {
        type: String,
        default: 'mdi mdi-plus-box-multiple',
    },
    item:{
        type: Object,
    }
})

const button = ref({
    title: props.title,
    headerModal: props.headerModal,
    icon: props.icon,
});

provide('routes', {
    store: 'proforma.invoice.store',
});
</script>

<template>
    <EditProformaInvoice
        :item="item"
        :button="button"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
