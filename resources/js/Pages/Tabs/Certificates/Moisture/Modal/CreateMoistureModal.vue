<script setup>
import {provide, ref} from "vue";
import EditMoistureModal from "@/Pages/Tabs/Certificates/Moisture/Modal/EditMoistureModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Certificate of Moisture',
    headerModal:'Add New Certificate of Moisture',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'moisture.certificate.store',
})
</script>

<template>
    <EditMoistureModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
