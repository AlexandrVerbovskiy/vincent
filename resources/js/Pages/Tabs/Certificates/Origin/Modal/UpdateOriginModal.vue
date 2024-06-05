<script setup>
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditBeneficiaryModal from "@/Pages/Tabs/Certificates/Beneficiary/Modal/EditBeneficiaryModal.vue";

const props = defineProps({
    item:{
        type: Object,
        required: true,
    }
});

const {updateButton} = useUpdateButton('Beneficiary Certificate');
</script>

<template>
    <EditBeneficiaryModal
        :item="item"
        :button="updateButton"
        :action="'update'"
    />
</template>

<style scoped>

</style>
