<script setup>
import {provide} from "vue";
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditBeneficiaryModal from "@/Pages/Tabs/Certificates/Beneficiary/Modal/EditBeneficiaryModal.vue";

const { cloneButton } = useCloneButton('Beneficiary Certificate')

provide('routes', {
    store: 'beneficiary.certificate.store',
});
</script>

<template>
    <EditBeneficiaryModal
        :button="cloneButton"
        :action="'create'"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
