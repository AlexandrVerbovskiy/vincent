<script setup>
import {ref} from "vue";
import EditShippingLineQuote from "@/Pages/Tabs/Tables/Modal/EditShippingLineQuote.vue";

const button = ref({
    headerModal:'Clone Shipping Line Quote',
    styles:'font-size: 24px;',
    classes:'mdi mdi-plus-box-multiple'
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
