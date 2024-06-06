<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditMoistureModal from "@/Pages/Tabs/Certificates/Moisture/Modal/EditMoistureModal.vue";

const { cloneButton } = useCloneButton('Certificate of Moisture')

provide('routes', {
    store: 'moisture.certificate.store',
});
</script>

<template>
    <EditMoistureModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
