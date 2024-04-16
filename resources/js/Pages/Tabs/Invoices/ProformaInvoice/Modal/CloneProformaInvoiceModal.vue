<script setup>
import {ref} from "vue";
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

</script>

<template>
    <EditProformaInvoice
        :item="props.item"
        :button="button"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
