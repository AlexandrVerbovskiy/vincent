<script setup>
import DeleteButton from "@/Components/Table/Buttons/DeleteButton.vue";
import OperationModal from "@/Components/Table/Parts/Operation/OperationModal.vue";
import OperationItem from "@/Components/Table/Parts/Operation/OperationItem.vue";
import UPreviewDialog from "@/Components/UComponent/Dialogs/UPreviewDialog.vue";
import CloneCertificateModal from "@/Pages/Tabs/Certificates/BaseParts/CloneCertificateModal.vue";
import UpdateCertificateModal from "@/Pages/Tabs/Certificates/BaseParts/UpdateCertificateModal.vue";

const props = defineProps({
    item: {
        type: Object,
    },
    certificateType:{
        type: String,
        required: true,
    }
})
</script>

<template>
    <OperationModal>
        <OperationItem title="preview">
            <UPreviewDialog :item-id="item.id"/>
        </OperationItem>

        <OperationItem title="Clone">
            <CloneCertificateModal :certificate-type="certificateType" :item="item"/>
        </OperationItem>

        <OperationItem title="Update">
            <UpdateCertificateModal :certificate-type="certificateType" :item="item" />
        </OperationItem>

        <OperationItem title="Delete">
            <DeleteButton :id="item.id"/>
        </OperationItem>
    </OperationModal>
</template>

<style scoped>

</style>
