<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditShippingLineModal from "@/Pages/Tabs/Certificates/ShippingLine/Modal/EditShippingLineModal.vue";

const { cloneButton } = useCloneButton('Shipping Line Certificate')

provide('routes', {
    store: 'shipping.line.certificate.store',
});
</script>

<template>
    <EditShippingLineModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
