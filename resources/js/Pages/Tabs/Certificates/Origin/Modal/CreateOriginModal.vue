<script setup>
import {provide, ref} from "vue";
import EditOriginModal from "@/Pages/Tabs/Certificates/Origin/Modal/EditOriginModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Certificate of Origin',
    headerModal:'Add New Certificate of Origin',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'origin.certificate.store',
})
</script>

<template>
    <EditOriginModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
