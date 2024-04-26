<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditNoRadiationModal from "@/Pages/Tabs/Certificates/NoRadiation/Modal/EditNoRadiationModal.vue";

const { cloneButton } = useCloneButton('No Radiation Certificate')

provide('routes', {
    store: 'no.radiation.certificate.store',
});
</script>

<template>
    <EditNoRadiationModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
