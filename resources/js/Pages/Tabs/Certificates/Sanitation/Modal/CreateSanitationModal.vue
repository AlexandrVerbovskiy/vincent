<script setup>
import {provide, ref} from "vue";
import EditSanitationModal from "@/Pages/Tabs/Certificates/Sanitation/Modal/EditSanitationModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Sanitation Certificate',
    headerModal:'Add New Sanitation Certificate',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'sanitation.certificate.store',
})
</script>

<template>
    <EditSanitationModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
