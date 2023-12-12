<script setup>
import {ref} from "vue";

import EditShippingLineQuote from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/EditShippingLineQuote.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    },
});

const button = ref({
    title:'Update',
    headerModal:'Update Shipping Line Quote',
});
</script>

<template>
    <EditShippingLineQuote
        :item="item"
        :button="button"
        :action="'update'"
    />
</template>

<style scoped>

</style>
