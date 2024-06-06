<script setup>
import {provide, ref} from "vue";
import EditShippingLineModal from "@/Pages/Tabs/Certificates/ShippingLine/Modal/EditShippingLineModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Shipping Line Certificate',
    headerModal:'Add New Shipping Line Certificate',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'shipping.line.certificate.store',
})
</script>

<template>
    <EditShippingLineModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
