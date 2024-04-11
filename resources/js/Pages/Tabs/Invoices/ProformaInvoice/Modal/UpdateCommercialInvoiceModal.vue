<script setup>
import {ref} from "vue";
import EditCommercialInvoice from "@/Pages/Tabs/Invoices/CommercialInvoice/Modal/EditCommercialInvoice.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Commercial Invoice',
});
</script>

<template>
    <EditCommercialInvoice
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
