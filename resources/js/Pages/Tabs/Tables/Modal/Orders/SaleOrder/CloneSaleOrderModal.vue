<script setup>
import {ref} from "vue";
import EditShippingLineQuote from "@/Pages/Tabs/Tables/Modal/EditShippingLineQuote.vue";
import EditSaleOrder from "@/Pages/Tabs/Tables/Modal/EditSaleOrder.vue";

const button = ref({
    title:'Clone',
    headerModal:'Clone Sale Order',
    icon:'mdi mdi-plus-box-multiple'
});

</script>

<template>
    <EditSaleOrder
        :button="button"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
