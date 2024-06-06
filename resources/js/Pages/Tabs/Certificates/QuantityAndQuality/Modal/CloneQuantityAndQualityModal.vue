<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditQuantityAndQualityModal
    from "@/Pages/Tabs/Certificates/QuantityAndQuality/Modal/EditQuantityAndQualityModal.vue";

const { cloneButton } = useCloneButton('Certificate of Quantity and Quality')

provide('routes', {
    store: 'quantity.and.quality.certificate.store',
});
</script>

<template>
    <EditQuantityAndQualityModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
