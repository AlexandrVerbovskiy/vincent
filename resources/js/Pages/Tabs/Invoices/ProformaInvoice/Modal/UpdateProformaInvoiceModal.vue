<script setup>
import {ref} from "vue";
import EditProformaInvoice from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/EditProformaInvoice.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Proforma Invoice',
});
</script>

<template>
    <EditProformaInvoice
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
