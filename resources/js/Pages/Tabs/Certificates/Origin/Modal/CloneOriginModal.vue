<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditOriginModal from "@/Pages/Tabs/Certificates/Origin/Modal/EditOriginModal.vue";

const { cloneButton } = useCloneButton('Certificate of Origin')

provide('routes', {
    store: 'origin.certificate.store',
});
</script>

<template>
    <EditOriginModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
