<script setup>
import EditShippingLineQuote from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/EditShippingLineQuote.vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";

const { cloneButton } = useCloneButton('Shipping Line Quote')
</script>

<template>
    <EditShippingLineQuote
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
