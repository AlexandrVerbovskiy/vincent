<script setup>
import useUpdateButton from "@/Components/composables/buttons/update.js";
import EditCertificateModal from "@/Pages/Tabs/Certificates/BaseParts/EditCertificateModal.vue";
import useHelpers from "@/Components/composables/helpers.js";

const {capitalizeWords} = useHelpers();

const props = defineProps({
    item:{
        type: Object,
        required: true,
    },
    certificateType:{
        type: String,
        required: true,
    }
});

const {updateButton} = useUpdateButton(capitalizeWords(props.certificateType));
</script>

<template>
    <EditCertificateModal
        :item="item"
        :button="updateButton"
        :certificate-type="certificateType"
        action="update"
    />
</template>

<style scoped>

</style>
