<script setup>
import {ref} from "vue";
import EditPartner from "@/Pages/Tabs/Parties/Partner/Modal/Partner/EditPartner.vue";
import EditProduct from "@/Pages/Tabs/Products/Product/Modal/EditProduct.vue";
import EditLandTransportQuote from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/Modal/EditLandTransportQuote.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const button = ref({
    title:'Update',
    headerModal:'Update Land Transport Quote',
});
</script>

<template>
    <EditLandTransportQuote
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
