<script setup>
import {provide, ref} from "vue";
import EditBeneficiaryModal from "@/Pages/Tabs/Certificates/Beneficiary/Modal/EditBeneficiaryModal.vue";

const props = defineProps({
    button: {
        type: Object,
    }
})

const manualButton = ref({
    title: 'Add New Beneficiary Certificate',
    headerModal:'Add New Beneficiary Certificate',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon:'demo-psi-add fs-5'
});

provide('routes', {
    store: 'beneficiary.certificate.store',
})
</script>

<template>
    <EditBeneficiaryModal
        :button="button ? button : manualButton"
        :action="'create'"
    />
</template>

<style scoped>

</style>
