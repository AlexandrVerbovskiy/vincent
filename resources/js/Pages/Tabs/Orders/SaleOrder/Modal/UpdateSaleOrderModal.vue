<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Parties/Partner/Modal/Partner/EditPartner.vue";
import EditProduct from "@/Pages/Tabs/Products/Product/Modal/EditProduct.vue";
import EditLandTransportQuote from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/Modal/EditLandTransportQuote.vue";
import EditShippingLine from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/EditShippingLineQuote.vue";
import EditSaleOrder from "@/Pages/Tabs/Orders/SaleOrder/Modal/EditSaleOrder.vue";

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
