<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditNonWoodModal from "@/Pages/Tabs/Certificates/NonWood/Modal/EditNonWoodModal.vue";

const { cloneButton } = useCloneButton('Non Wood Certificate')

provide('routes', {
    store: 'non.wood.certificate.store',
});
</script>

<template>
    <EditNonWoodModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
