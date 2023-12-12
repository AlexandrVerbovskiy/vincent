<script setup>
import {ref} from "vue";
import EditShippingLineQuote from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/EditShippingLineQuote.vue";

const button = ref({
    title:'Clone',
    headerModal:'Clone Shipping Line Quote',
    icon:'mdi mdi-plus-box-multiple'
});

</script>

<template>
    <EditShippingLineQuote
        :button="button"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
