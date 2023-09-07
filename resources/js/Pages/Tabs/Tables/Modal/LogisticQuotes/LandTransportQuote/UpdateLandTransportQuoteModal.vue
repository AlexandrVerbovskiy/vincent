<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Tables/Modal/EditPartner.vue";
import EditProduct from "@/Pages/Tabs/Tables/Modal/EditProduct.vue";
import EditLandTransportQuote from "@/Pages/Tabs/Tables/Modal/EditLandTransportQuote.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    headerModal:'Update Product',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline hover-item',
});

const action = {
    method:'put',
    route:'land.transport.quote.update',
}
</script>

<template>
    <EditLandTransportQuote
        :item="item"
        :button="button"
        :action="action"
    ></EditLandTransportQuote>
</template>

<style scoped>

</style>
