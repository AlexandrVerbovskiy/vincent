<script setup>
import {ref} from "vue";
import EditShippingLineQuote from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/EditShippingLineQuote.vue";

const button = ref({
    title: 'Add New Shipping Line Quote',
    headerModal:'Add New Shipping Line Quote',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5',
});
</script>

<template>
    <EditShippingLineQuote
        :button="button"
        :action="'create'"
    >
    </EditShippingLineQuote>
</template>

<style scoped>

</style>
