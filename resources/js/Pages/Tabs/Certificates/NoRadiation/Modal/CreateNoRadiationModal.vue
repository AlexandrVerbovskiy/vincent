<script setup>
import {provide, ref} from "vue";
import EditNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/EditNoRadiationModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New No Radiation Certificate',
    headerModal:'Add New No Radiation Certificate',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'no.radiation.certificate.store',
})
</script>

<template>
    <EditNoRadiationModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
