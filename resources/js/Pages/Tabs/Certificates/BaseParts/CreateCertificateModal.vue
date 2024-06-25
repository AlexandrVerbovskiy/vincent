<script setup>
import {ref} from "vue";
import EditCertificateModal from "@/Pages/Tabs/Certificates/BaseParts/EditCertificateModal.vue";
import useHelpers from "@/Components/composables/helpers.js";

const {capitalizeWords} = useHelpers();

const props = defineProps({
    certificateType: {
        type: String,
        required: true,
    },
})

const button = ref({
    title: `Add New ${capitalizeWords(props.certificateType)}`,
    headerModal: `Add New ${capitalizeWords(props.certificateType)}`,
    class: 'btn btn-primary hstack gap-2 align-self-center header-buttons',
    icon: 'demo-psi-add fs-5'
});
</script>

<template>
    <EditCertificateModal
        :certificate-type="`${certificateType}`"
        :button="button"
        action="create"
    />
</template>

<style scoped>

</style>
