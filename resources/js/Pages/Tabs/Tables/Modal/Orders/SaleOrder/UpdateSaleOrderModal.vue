<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Tables/Modal/EditPartner.vue";
import EditProduct from "@/Pages/Tabs/Tables/Modal/EditProduct.vue";
import EditLandTransportQuote from "@/Pages/Tabs/Tables/Modal/EditLandTransportQuote.vue";
import EditShippingLine from "@/Pages/Tabs/Tables/Modal/EditShippingLineQuote.vue";
import EditSaleOrder from "@/Pages/Tabs/Tables/Modal/EditSaleOrder.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Sale Order',
});
</script>

<template>
    <EditSaleOrder
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
