<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditSanitationModal from "@/Pages/Tabs/Certificates/Sanitation/Modal/EditSanitationModal.vue";

const { cloneButton } = useCloneButton('Sanitation Certificate')

provide('routes', {
    store: 'sanitation.certificate.store',
});
</script>

<template>
    <EditSanitationModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
