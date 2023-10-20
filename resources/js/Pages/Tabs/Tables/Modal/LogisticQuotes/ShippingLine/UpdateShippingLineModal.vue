<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Tables/Modal/EditPartner.vue";
import EditProduct from "@/Pages/Tabs/Tables/Modal/EditProduct.vue";
import EditLandTransportQuote from "@/Pages/Tabs/Tables/Modal/EditLandTransportQuote.vue";
import EditShippingLine from "@/Pages/Tabs/Tables/Modal/EditShippingLineQuote.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    headerModal:'Update Shipping Line',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline hover-item',
});

const action = {
    method:'put',
    route:'shipping.line.quote.update',
}
</script>

<template>
    <EditShippingLine
        :item="item"
        :button="button"
        :action="action"
    ></EditShippingLine>
</template>

<style scoped>

</style>
