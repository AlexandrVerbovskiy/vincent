<script setup>
import {ref} from "vue";

import EditShippingLineQuote from "@/Pages/Tabs/Tables/Modal/EditShippingLineQuote.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    },
});

const button = ref({
    headerModal:'Update Shipping Line Quote',
    styles:'font-size: 24px;',
    classes:'mdi mdi-text-box-edit-outline hover-item',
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
