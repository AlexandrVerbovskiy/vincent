<script setup>
import useCloneButton from "@/Components/composables/buttons/clone.js";
import EditCertificateModal from "@/Pages/Tabs/Certificates/BaseParts/EditCertificateModal.vue";
import useHelpers from "@/Components/composables/helpers.js";
const {capitalizeWords} = useHelpers();

const props = defineProps({
    certificateType: {
        type: String,
        required: true,
    },
})

const { cloneButton } = useCloneButton(capitalizeWords(props.certificateType));
</script>

<template>
    <EditCertificateModal
        :certificate-type="`${certificateType}`"
        :button="cloneButton"
        action="create"
        :auto-close="false"
    />
</template>

<style scoped>

</style>
