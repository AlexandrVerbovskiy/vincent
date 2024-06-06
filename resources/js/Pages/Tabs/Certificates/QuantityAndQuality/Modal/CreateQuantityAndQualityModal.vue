<script setup>
import {provide, ref} from "vue";
import EditQuantityAndQualityModal
    from "@/Pages/Tabs/Certificates/QuantityAndQuality/Modal/EditQuantityAndQualityModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Certificate of Quantity and Quality',
    headerModal:'Add New Certificate of Quantity and Quality',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'quantity.and.quality.certificate.store',
})
</script>

<template>
    <EditQuantityAndQualityModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
