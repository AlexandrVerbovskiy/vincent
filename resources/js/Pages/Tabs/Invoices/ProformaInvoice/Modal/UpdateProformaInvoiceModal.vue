<script setup>
import EditProformaInvoice from "@/Pages/Tabs/Invoices/ProformaInvoice/Modal/EditProformaInvoice.vue";
import useUpdateButton from "@/Components/composables/buttons/update.js";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const { updateButton } = useUpdateButton('Proforma Invoice')

</script>

<template>
    <EditProformaInvoice
        :item="item"
        :button="updateButton"
        :action="'update'"
    />
</template>

<style scoped>

</style>
